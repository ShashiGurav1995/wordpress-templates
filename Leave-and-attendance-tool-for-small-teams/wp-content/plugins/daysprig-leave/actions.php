<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with ds_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['ds_form'] so the page re-renders with what was typed. */

function ds_fail($action,$message){
    $GLOBALS['ds_form']=['action'=>$action,'error'=>$message];
    return null;
}
function ds_error($action){
    $f=$GLOBALS['ds_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function ds_old($key,$default=''){
    return isset($GLOBALS['ds_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function ds_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

add_action('template_redirect',function(){
    if(get_query_var('ds_app') && !is_user_logged_in()){
        wp_safe_redirect(ds_url('login',['next'=>ds_app_url(get_query_var('ds_app')==='dashboard'?'':get_query_var('ds_app'))]));
        exit;
    }
    if(get_query_var('ds_app')==='export' && is_user_logged_in() && ds_org())ds_export();
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['ds_action']))return;
    $action=ds_post('ds_action');
    if(!wp_verify_nonce($_POST['ds_nonce']??'','ds_form'))return ds_fail($action,'This form expired. Reload the page and try again.');
    $public=['signup','login','demo_book','kiosk_punch'];
    if(in_array($action,$public,true)){
        $fn='ds_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return ds_fail($action,'Log in to continue.');
    if($action==='org_create')return ds_do_org_create();
    if($action==='invite_accept')return ds_do_invite_accept();
    if(!ds_org())return ds_fail($action,'You are not part of a workspace yet.');
    $fn='ds_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn) && !in_array($action,$public,true))return $fn();
    return ds_fail($action,'Unknown action.');
},5);

/* Authentication */
function ds_password_ok($pass){ return strlen($pass)>=10; }
function ds_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('ds_invite_'.$token);
    $inv=$org?(ds_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function ds_join($uid,$invite,$token){
    update_user_meta($uid,'ds_org',$invite['org']);
    update_user_meta($uid,'ds_role',$invite['role']);
    update_user_meta($uid,'ds_team',in_array($invite['team']??'',ds_teams($invite['org']),true)?$invite['team']:ds_teams($invite['org'])[0]);
    $all=ds_pending_invites($invite['org']);
    unset($all[$token]);
    ds_set($invite['org'],'invites',$all);
    delete_option('ds_invite_'.$token);
    $u=get_userdata($uid);
    ds_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.DS_ROLES[$invite['role']][0],'admins');
}
function ds_do_signup(){
    if(ds_post('website')!=='')return ds_fail('signup','Signup could not be completed.');
    $name=ds_post('your_name');
    $email=sanitize_email(ds_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=ds_post('invite');
    $invite=ds_find_invite($token);
    if(mb_strlen($name)<2)return ds_fail('signup','Enter your name.');
    if(!is_email($email))return ds_fail('signup','Enter a valid work email.');
    if(email_exists($email))return ds_fail('signup','That email already has an account. Log in instead.');
    if(!ds_password_ok($pass))return ds_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return ds_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=ds_post('company');
        $industry=ds_post('industry');
        if(mb_strlen($company)<2)return ds_fail('signup','Enter your business name.');
        if(!isset(DS_INDUSTRIES[$industry]))return ds_fail('signup','Choose what kind of business you run.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'ds_member']);
    if(is_wp_error($uid))return ds_fail('signup',$uid->get_error_message());
    if($invite)ds_join($uid,$invite,$token);
    else ds_create_org($company,$uid,$industry,['team_size'=>ds_post('team_size')]);
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    ds_done(ds_app_url(),$invite?'joined':'welcome');
}
function ds_do_login(){
    $email=ds_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return ds_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,ds_app_url()):ds_app_url();
    if(user_can($signed,'manage_options') && !ds_org($signed->ID))$next=admin_url('admin.php?page=daysprig');
    wp_safe_redirect($next);
    exit;
}
function ds_do_org_create(){
    if(ds_org())return ds_fail('org_create','You already belong to a workspace.');
    $company=ds_post('company');$industry=ds_post('industry');
    if(mb_strlen($company)<2)return ds_fail('org_create','Enter your business name.');
    if(!isset(DS_INDUSTRIES[$industry]))return ds_fail('org_create','Choose what kind of business you run.');
    ds_create_org($company,get_current_user_id(),$industry);
    ds_done(ds_app_url(),'welcome');
}
function ds_do_invite_accept(){
    $token=ds_post('invite');
    $invite=ds_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return ds_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(ds_org())return ds_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return ds_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    ds_join($u->ID,$invite,$token);
    ds_done(ds_app_url(),'joined');
}

/* Leave requests */
function ds_leave_for_action(){
    return ds_get('leave',(int)ds_post('leave_id'));
}
function ds_overlap($org,$uid,$start,$end,$except=0){
    foreach(ds_off_between($org,$start,$end,['approved','pending']) as $l){
        if((int)$l->post_author===(int)$uid && $l->ID!==(int)$except)return $l;
    }
    return null;
}
function ds_do_leave_save(){
    $org=ds_org();$me=get_current_user_id();
    $id=(int)ds_post('leave_id');
    $leave=$id?ds_get('leave',$id):null;
    if($id && !$leave)return ds_fail('leave_save','That request no longer exists.');
    if($leave && ((int)$leave->post_author!==$me || ds_meta($leave,'state')!=='pending'))return ds_fail('leave_save','Only a pending request of your own can be edited. Cancel it and ask again instead.');
    if(!ds_can('leave.request'))return ds_fail('leave_save','Your role can\'t request leave.');
    // Approvers can log leave for someone who called in.
    $for=$leave?(int)$leave->post_author:((int)ds_post('for_member')?:$me);
    if($for!==$me && !ds_can_approve_for($for))return ds_fail('leave_save','You can only log leave for people you approve.');
    $type=ds_post('leave_type');
    $t=ds_type($org,$type);
    $start=ds_post('from_date');$end=ds_post('to_date')?:$start;
    $half=in_array(ds_post('half_day'),['am','pm'],true)?ds_post('half_day'):'';
    $note=mb_substr(ds_post_text('leave_note'),0,500);
    if(!$t)return ds_fail('leave_save','Choose a leave type.');
    $s=ds_date($start);$e=ds_date($end);
    if(!$s || !$e)return ds_fail('leave_save','Pick the first and last day.');
    if($e<$s)return ds_fail('leave_save','The last day is before the first day.');
    if($s->format('Y')!==$e->format('Y'))return ds_fail('leave_save','A request can\'t run into a new year. Split it into two requests.');
    $today=ds_now()->setTime(0,0);
    if($s<$today->modify('-60 days'))return ds_fail('leave_save','Leave more than 60 days in the past can\'t be added. Ask an admin to adjust the balance instead.');
    if($e>$today->modify('+400 days'))return ds_fail('leave_save','That\'s too far ahead to book.');
    if($start!==$end)$half='';
    $days=ds_leave_days($org,$start,$end,$half);
    if($days<=0)return ds_fail('leave_save','Those dates are all days off or holidays, so there\'s nothing to request.');
    $clash=ds_overlap($org,$for,$start,$end,$leave?$leave->ID:0);
    if($clash)return ds_fail('leave_save',($for===$me?'You already have':get_userdata($for)->display_name.' already has').' '.strtolower(DS_STATES[ds_meta($clash,'state')]).' leave on '.ds_range_label(ds_meta($clash,'start'),ds_meta($clash,'end')).'.');
    $lock=ds_lock('leave_'.$for);
    if(!$lock)return ds_fail('leave_save','Another change to this balance is being saved. Try again in a moment.');
    $year=(int)$s->format('Y');
    $bal=ds_balance($org,$for,$type,$year);
    $mine=$leave && ds_meta($leave,'type')===$type?(float)ds_meta($leave,'days'):0;
    if($bal['limited'] && $days>$bal['available']+$mine+0.001){
        ds_unlock($lock);
        return ds_fail('leave_save','That\'s '.ds_days_label($days).' of '.$t['label'].', but only '.ds_days_label(max(0,$bal['available']+$mine)).' '.($for===$me?'are':'is').' left to book this year.');
    }
    $auto=!$t['approval'] || ($for!==$me);
    $who=get_userdata($for)->display_name;
    $meta=['type'=>$type,'start'=>$start,'end'=>$end,'half'=>$half,'days'=>$days,'note'=>$note,'year'=>$year];
    if($leave){
        foreach($meta as $k=>$v)ds_set($leave,$k,$v);
        wp_update_post(['ID'=>$leave->ID,'post_title'=>wp_slash($who.', '.$t['label'].', '.$start)]);
        ds_history($leave,'Changed to '.ds_days_label($days).' of '.$t['label'].', '.ds_range_label($start,$end,$half),$me);
        ds_unlock($lock);
        ds_alert($org,'requested',$who.' changed their '.$t['label'].' request to '.ds_range_label($start,$end,$half).' ('.ds_days_label($days).')','approvers',['member'=>$for,'leave'=>$leave->ID]);
        ds_done(ds_app_url('leave',$leave->ID),'updated');
    }
    $id=ds_insert('leave',$org,$who.', '.$t['label'].', '.$start,$meta+['state'=>$auto?'approved':'pending'],['post_author'=>$for]);
    ds_unlock($lock);
    if(!$id)return ds_fail('leave_save','The request could not be saved. Try again.');
    $range=ds_range_label($start,$end,$half);
    if($for!==$me){
        ds_set($id,'decided_by',$me);ds_set($id,'decided_at',current_time('mysql'));
        ds_history($id,'Logged by '.wp_get_current_user()->display_name.' and approved',$me);
        ds_alert($org,'approved',wp_get_current_user()->display_name.' logged '.ds_days_label($days).' of '.$t['label'].' for you: '.$range,$for,['leave'=>$id]);
    }elseif($auto){
        ds_set($id,'decided_at',current_time('mysql'));
        ds_history($id,'Requested and approved automatically ('.$t['label'].' leave doesn\'t need approval)',$me);
        ds_alert($org,'logged',$who.' is off: '.ds_days_label($days).' of '.$t['label'].', '.$range,'approvers',['member'=>$for,'leave'=>$id]);
    }else{
        ds_history($id,'Requested by '.$who,$me);
        $msg=$who.' asked for '.ds_days_label($days).' of '.$t['label'].': '.$range;
        ds_alert($org,'requested',$msg,'approvers',['member'=>$for,'leave'=>$id]);
        foreach(ds_approvers_for($for) as $a)ds_mail($a->user_email,'Leave request from '.$who,$msg.($note?"\n\nNote: ".$note:''),ds_app_url('leave',$id));
    }
    ds_done(ds_app_url('leave',$id),$auto?($for!==$me?'logged':'booked'):'requested');
}
function ds_do_leave_decide(){
    $org=ds_org();$me=get_current_user_id();
    $leave=ds_leave_for_action();
    if(!$leave || !ds_can_approve_for((int)$leave->post_author))return ds_fail('leave_decide','You can\'t decide on this request.');
    $approve=ds_post('decision')==='approve';
    $reason=mb_substr(ds_post_text('decision_note'),0,400);
    $author=(int)$leave->post_author;
    $lock=ds_lock('leave_'.$author);
    if(!$lock)return ds_fail('leave_decide','Another change to this balance is being saved. Try again in a moment.');
    wp_cache_delete($leave->ID,'post_meta');
    if(ds_meta($leave,'state')!=='pending'){ ds_unlock($lock); return ds_fail('leave_decide','This request was already '.strtolower(DS_STATES[ds_meta($leave,'state')]??'changed').'.'); }
    $t=ds_type($org,ds_meta($leave,'type'));
    if($approve){
        $bal=ds_balance($org,$author,ds_meta($leave,'type'),(int)ds_meta($leave,'year'));
        // The request itself is counted as pending, so it fits if what's left covers it.
        if($bal['limited'] && (float)ds_meta($leave,'days')>$bal['left']+0.001){ ds_unlock($lock); return ds_fail('leave_decide','Approving this would put '.get_userdata($author)->display_name.' over their '.($t['label']??'leave').' allowance. Adjust their balance on the Team page first.'); }
        $clash=ds_coverage_clash($org,$leave);
        if($clash && ds_post('override')!=='1'){
            ds_unlock($lock);
            $days=implode(', ',array_map(fn($d)=>ds_date_label($d,'D M j'),array_slice(array_keys($clash),0,4)));
            return ds_fail('leave_decide','Your coverage rule allows '.(int)ds_oset($org,'max_off').' people off at once, and that limit is already reached on '.$days.'. Tick "Approve anyway" to go ahead.');
        }
    }elseif(mb_strlen($reason)<3){
        ds_unlock($lock);
        return ds_fail('leave_decide','Say briefly why, so they can pick other dates.');
    }
    ds_set($leave,'state',$approve?'approved':'declined');
    ds_set($leave,'decided_by',$me);
    ds_set($leave,'decided_at',current_time('mysql'));
    ds_set($leave,'reason',$reason);
    ds_unlock($lock);
    $by=wp_get_current_user()->display_name;
    $range=ds_range_label(ds_meta($leave,'start'),ds_meta($leave,'end'),ds_meta($leave,'half'));
    ds_history($leave,($approve?'Approved':'Declined').' by '.$by.($reason?': '.$reason:''),$me);
    $msg=$by.' '.($approve?'approved':'declined').' your '.($t['label']??'leave').' request for '.$range.($reason?'. "'.$reason.'"':'');
    ds_alert($org,$approve?'approved':'declined',$msg,$author,['leave'=>$leave->ID]);
    ds_mail(get_userdata($author)->user_email,'Leave '.($approve?'approved':'declined'),$msg,ds_app_url('leave',$leave->ID));
    ds_done(wp_get_referer() && str_contains(wp_get_referer(),'/leave/'.$leave->ID)?ds_app_url('leave',$leave->ID):ds_app_url('leave',0,['tab'=>'approvals']),$approve?'approved':'declined');
}
function ds_do_leave_cancel(){
    $org=ds_org();$me=get_current_user_id();
    $leave=ds_leave_for_action();
    if(!$leave)return ds_fail('leave_cancel','That request no longer exists.');
    $own=(int)$leave->post_author===$me;
    $state=ds_meta($leave,'state');
    if(!$own && !ds_can_approve_for((int)$leave->post_author))return ds_fail('leave_cancel','You can\'t cancel this request.');
    if(!in_array($state,['pending','approved'],true))return ds_fail('leave_cancel','Only pending or approved leave can be cancelled.');
    if($own && $state==='approved' && ds_meta($leave,'start')<=ds_now()->format('Y-m-d') && !ds_can_approve_for($me))return ds_fail('leave_cancel','This leave has already started. Ask your manager to change it.');
    ds_set($leave,'state','cancelled');
    $by=wp_get_current_user()->display_name;
    ds_history($leave,'Cancelled by '.$by,$me);
    $t=ds_type($org,ds_meta($leave,'type'));
    $range=ds_range_label(ds_meta($leave,'start'),ds_meta($leave,'end'),ds_meta($leave,'half'));
    if($own && $state==='approved')ds_alert($org,'cancelled',$by.' cancelled approved '.($t['label']??'leave').' for '.$range,'approvers',['member'=>$me,'leave'=>$leave->ID]);
    if(!$own)ds_alert($org,'cancelled',$by.' cancelled your '.($t['label']??'leave').' for '.$range,(int)$leave->post_author,['leave'=>$leave->ID]);
    ds_done(ds_app_url('leave',$leave->ID),'cancelled');
}
function ds_do_leave_delete(){
    $leave=ds_leave_for_action();
    $me=get_current_user_id();
    $ok=$leave && (ds_can('leave.approve_any') || ((int)$leave->post_author===$me && in_array(ds_meta($leave,'state'),['pending','cancelled','declined'],true)));
    if(!$ok)return ds_fail('leave_delete','You can\'t delete this request.');
    wp_delete_post($leave->ID,true);
    ds_done(ds_app_url('leave'),'deleted');
}

/* Attendance */
function ds_do_clock(){
    if(!ds_can('clock'))return ds_fail('clock','Your role can\'t clock in.');
    $r=ds_clock(ds_org(),get_current_user_id());
    if(!empty($r['error']))return ds_fail('clock',$r['error']);
    $back=ds_post('back')==='attendance'?ds_app_url('attendance'):ds_app_url();
    ds_done($back,$r['state']==='out'?'clocked_out':(!empty($r['resumed'])?'resumed':'clocked_in'));
}
function ds_do_day_save(){
    $org=ds_org();$me=get_current_user_id();
    if(!ds_can('attendance.edit'))return ds_fail('day_save','Your role can\'t change timesheets.');
    $id=(int)ds_post('day_id');
    $day=$id?ds_get('day',$id):null;
    if($id && !$day)return ds_fail('day_save','That timesheet entry no longer exists.');
    $member=$day?(int)$day->post_author:(int)ds_post('member');
    $date=$day?ds_meta($day,'date'):ds_post('work_date');
    if(ds_org($member)!==$org)return ds_fail('day_save','Choose someone on the team.');
    if(!ds_date($date) || $date>ds_now()->format('Y-m-d'))return ds_fail('day_save','Pick a date that isn\'t in the future.');
    $in=ds_post('time_in');$out=ds_post('time_out');
    $break=(int)ds_num(ds_post('break_min'),0,600);
    if(ds_minutes($in)===null)return ds_fail('day_save','Enter the clock-in time.');
    if($out!=='' && ds_minutes($out)===null)return ds_fail('day_save','The clock-out time doesn\'t look right.');
    if($out==='' && $date!==ds_now()->format('Y-m-d'))return ds_fail('day_save','Add a clock-out time for a past day.');
    if($out!=='' && ds_minutes($out)<=ds_minutes($in))return ds_fail('day_save','Clock-out has to be after clock-in.');
    if($out!=='' && $break>=ds_minutes($out)-ds_minutes($in))return ds_fail('day_save','The break is longer than the shift.');
    $day??=ds_day_record($org,$member,$date);
    $meta=['date'=>$date,'in'=>$in,'out'=>$out,'break'=>$break,'late'=>ds_is_late($org,$date,$in)?1:0,'note'=>mb_substr(ds_post_text('day_note'),0,300),'edited_by'=>$me,'auto_out'=>0];
    if($day){
        foreach($meta as $k=>$v)ds_set($day,$k,$v);
        ds_history($day,'Edited by '.wp_get_current_user()->display_name,$me);
    }else{
        $id=ds_insert('day',$org,get_userdata($member)->display_name.', '.$date,$meta+['source'=>'edit'],['post_author'=>$member]);
        ds_history($id,'Added by '.wp_get_current_user()->display_name,$me);
    }
    if($member!==$me)ds_alert($org,'timesheet',wp_get_current_user()->display_name.' updated your timesheet for '.ds_date_label($date,'D, M j').': '.ds_time_label($in).' to '.($out?ds_time_label($out):'now'),$member,['link'=>'attendance']);
    ds_done(ds_app_url('attendance',0,['member'=>$member,'wk'=>$date]),'day_saved');
}
function ds_do_day_delete(){
    $day=ds_get('day',(int)ds_post('day_id'));
    if(!$day || !ds_can('attendance.edit'))return ds_fail('day_delete','You can\'t delete this entry.');
    $member=(int)$day->post_author;$date=ds_meta($day,'date');
    wp_delete_post($day->ID,true);
    ds_done(ds_app_url('attendance',0,['member'=>$member,'wk'=>$date]),'day_deleted');
}

/* Kiosk: a shared tablet where people clock in with a 4-digit PIN. */
function ds_org_by_kiosk($token){
    if(!preg_match('/^[A-Za-z0-9]{32}$/',(string)$token))return 0;
    $o=get_posts(['post_type'=>'ds_org','post_status'=>'private','numberposts'=>1,'fields'=>'ids','meta_key'=>'_ds_kiosk','meta_value'=>$token]);
    return $o?(int)$o[0]:0;
}
function ds_pin_owner($org,$pin,$except=0){
    foreach(ds_members($org) as $m){
        if($m->ID===(int)$except)continue;
        $hash=get_user_meta($m->ID,'ds_pin',true);
        if($hash && wp_check_password($pin,$hash,$m->ID))return $m;
    }
    return null;
}
function ds_do_kiosk_punch(){
    $org=ds_org_by_kiosk(get_query_var('ds_kiosk'));
    if(!$org || !ds_limit($org,'kiosk'))return ds_fail('kiosk_punch','This kiosk link is no longer active.');
    $key='ds_kiosk_fail_'.$org;
    if((int)get_transient($key)>=8)return ds_fail('kiosk_punch','Too many wrong PINs. The kiosk is paused for ten minutes.');
    $pin=ds_post('pin');
    $m=preg_match('/^\d{4}$/',$pin)?ds_pin_owner($org,$pin):null;
    if(!$m){
        set_transient($key,(int)get_transient($key)+1,10*MINUTE_IN_SECONDS);
        return ds_fail('kiosk_punch','That PIN doesn\'t match anyone on the team.');
    }
    if(!ds_can('clock',$m->ID))return ds_fail('kiosk_punch','Your role can\'t clock in.');
    $r=ds_clock($org,$m->ID,'kiosk');
    if(!empty($r['error']))return ds_fail('kiosk_punch',$r['error']);
    $k=wp_generate_password(16,false);
    set_transient('ds_kiosk_msg_'.$k,['org'=>$org,'who'=>$m->display_name,'state'=>$r['state'],'at'=>$r['at'],'late'=>!empty($r['late']),'worked'=>$r['worked']??0,'resumed'=>!empty($r['resumed'])],60);
    wp_safe_redirect(add_query_arg('done',$k,home_url('/kiosk/'.get_query_var('ds_kiosk').'/')));
    exit;
}

/* Policies */
function ds_do_type_save(){
    $org=ds_org();
    if(!ds_can('policy.edit'))return ds_fail('type_save','Your role can\'t change leave types.');
    $types=ds_types($org);
    $key=ds_post('type_key');
    if($key!=='' && !isset($types[$key]))return ds_fail('type_save','That leave type no longer exists.');
    if($key==='' && ds_limit($org,'types') && count($types)>=ds_limit($org,'types'))return ds_fail('type_save','Sprout includes '.ds_limit($org,'types').' leave types. Upgrade to Team for as many as you need.');
    $label=mb_substr(ds_post('type_label'),0,40);
    if(mb_strlen($label)<2)return ds_fail('type_save','Name the leave type.');
    foreach($types as $k=>$t)if($k!==$key && strcasecmp($t['label'],$label)===0)return ds_fail('type_save','There\'s already a type called '.$label.'.');
    $color=isset(DS_COLORS[ds_post('type_color')])?ds_post('type_color'):'slate';
    $icon=in_array(ds_post('type_icon'),DS_TYPE_ICONS,true)?ds_post('type_icon'):'sun';
    $row=['label'=>$label,'color'=>$color,'days'=>ds_num(ds_post('type_days'),0,60),'paid'=>ds_post('type_paid')==='1','approval'=>ds_post('type_approval')==='1','icon'=>$icon];
    if($key===''){
        $key=sanitize_key(str_replace(' ','-',strtolower($label)))?:'type';
        $base=$key;$i=1;
        while(isset($types[$key]))$key=$base.'-'.(++$i);
    }
    $types[$key]=$row;
    ds_set($org,'types',$types);
    ds_done(ds_app_url('policies'),'type_saved');
}
function ds_do_type_delete(){
    $org=ds_org();
    $key=ds_post('type_key');
    $types=ds_types($org);
    if(!ds_can('policy.edit') || !isset($types[$key]))return ds_fail('type_delete','You can\'t remove this leave type.');
    if(count($types)<2)return ds_fail('type_delete','Keep at least one leave type.');
    if(ds_posts('leave',$org,['fields'=>'ids','numberposts'=>1,'meta_query'=>[['key'=>'_ds_type','value'=>$key]]]))return ds_fail('type_delete',$types[$key]['label'].' has requests on file, so it can\'t be removed. Set its allowance to 0 instead.');
    unset($types[$key]);
    ds_set($org,'types',$types);
    ds_done(ds_app_url('policies'),'type_deleted');
}
function ds_do_policy_save(){
    $org=ds_org();
    if(!ds_can('policy.edit'))return ds_fail('policy_save','Your role can\'t change policies.');
    $days=array_values(array_intersect(DS_DAYS,ds_post_list('work_days')));
    if(!$days)return ds_fail('policy_save','Pick at least one work day.');
    $start=ds_post('start_time');$end=ds_post('end_time');
    if(ds_minutes($start)===null || ds_minutes($end)===null || ds_minutes($end)<=ds_minutes($start))return ds_fail('policy_save','Set a start time before the end time.');
    foreach(['work_days'=>$days,'start_time'=>$start,'end_time'=>$end,'grace'=>(int)ds_num(ds_post('grace'),0,120),'max_off'=>(int)ds_num(ds_post('max_off'),0,100),'carry_cap'=>ds_num(ds_post('carry_cap'),0,30)] as $k=>$v)ds_set($org,$k,$v);
    ds_done(ds_app_url('policies'),'policy_saved');
}
function ds_do_holiday_add(){
    $org=ds_org();
    if(!ds_can('policy.edit'))return ds_fail('holiday_add','Your role can\'t change holidays.');
    $date=ds_post('holiday_date');$label=mb_substr(ds_post('holiday_label'),0,60);
    if(!ds_date($date))return ds_fail('holiday_add','Pick a date.');
    if(mb_strlen($label)<2)return ds_fail('holiday_add','Name the holiday.');
    $h=array_values(array_filter(ds_holidays($org),fn($x)=>$x['date']!==$date));
    $h[]=['date'=>$date,'name'=>$label];
    ds_set($org,'holidays',$h);
    ds_done(ds_app_url('policies',0,['tab'=>'holidays']),'holiday_saved');
}
function ds_do_holiday_delete(){
    $org=ds_org();
    if(!ds_can('policy.edit'))return ds_fail('holiday_delete','Your role can\'t change holidays.');
    $date=ds_post('holiday_date');
    ds_set($org,'holidays',array_values(array_filter(ds_holidays($org),fn($x)=>$x['date']!==$date)));
    ds_done(ds_app_url('policies',0,['tab'=>'holidays']),'holiday_deleted');
}
function ds_do_holidays_seed(){
    $org=ds_org();
    if(!ds_can('policy.edit'))return ds_fail('holidays_seed','Your role can\'t change holidays.');
    $y=(int)ds_post('seed_year');
    if($y<2020 || $y>2100)return ds_fail('holidays_seed','Pick a year.');
    $have=ds_holiday_map($org);
    $h=ds_holidays($org);
    foreach(ds_federal_holidays($y) as $f)if(!isset($have[$f['date']]))$h[]=['date'=>$f['date'],'name'=>$f['name']];
    ds_set($org,'holidays',$h);
    ds_done(ds_app_url('policies',0,['tab'=>'holidays']),'holidays_seeded');
}

/* Team */
function ds_do_invite(){
    $org=ds_org();
    if(!ds_can('team.manage'))return ds_fail('invite','Your role can\'t invite people.');
    $email=sanitize_email(ds_post('invite_email'));
    $role=ds_post('invite_role');
    $team=ds_post('invite_team');
    if(!is_email($email))return ds_fail('invite','Enter a valid email.');
    if(!isset(DS_ROLES[$role]) || ($role==='owner' && ds_role()!=='owner'))return ds_fail('invite','Choose a role you are allowed to give.');
    if(!in_array($team,ds_teams($org),true))$team=ds_teams($org)[0];
    foreach(ds_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return ds_fail('invite','That person is already on the team.');
    foreach(ds_pending_invites($org) as $inv)if(strcasecmp($inv['email'],$email)===0)return ds_fail('invite','That person already has an invite.');
    if(ds_seats_used($org)>=ds_limit($org,'people'))return ds_fail('invite',DS_PLANS[ds_plan($org)]['name'].' includes up to '.ds_limit($org,'people').' people. Upgrade your plan to add more.');
    $token=wp_generate_password(24,false);
    $all=ds_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'team'=>$team,'by'=>get_current_user_id(),'date'=>current_time('mysql')];
    ds_set($org,'invites',$all);
    add_option('ds_invite_'.$token,$org,'',false);
    ds_mail($email,wp_get_current_user()->display_name.' invited you to '.ds_name($org),
        "You've been invited to join ".ds_name($org).' on Dayglint as '.DS_ROLES[$role][0].". You'll be able to request time off and clock in from your phone.\n\nAccept the invite here:",ds_url('signup',['invite'=>$token]));
    ds_done(ds_app_url('team'),'invited');
}
function ds_do_invite_revoke(){
    $org=ds_org();
    $token=ds_post('invite');
    $all=ds_pending_invites($org);
    if(!ds_can('team.manage') || !isset($all[$token]))return ds_fail('invite_revoke','That invite no longer exists.');
    unset($all[$token]);
    ds_set($org,'invites',$all);
    delete_option('ds_invite_'.$token);
    ds_done(ds_app_url('team'),'revoked');
}
function ds_owner_count($org){ return count(array_filter(ds_members($org),fn($u)=>ds_role($u->ID)==='owner')); }
function ds_member_target(){
    $org=ds_org();
    $uid=(int)ds_post('member');
    if(!ds_can('team.manage') || !$uid || ds_org($uid)!==$org)return null;
    // Only an owner can change another owner.
    if(ds_role($uid)==='owner' && ds_role()!=='owner')return null;
    return $uid;
}
function ds_do_member_update(){
    $uid=ds_member_target();
    $role=ds_post('member_role');$team=ds_post('member_team');
    if(!$uid || !isset(DS_ROLES[$role]) || ($role==='owner' && ds_role()!=='owner'))return ds_fail('member_update','You can\'t give that role.');
    if(!in_array($team,ds_teams(ds_org()),true))return ds_fail('member_update','Choose one of your teams.');
    if(ds_role($uid)==='owner' && $role!=='owner' && ds_owner_count(ds_org())<2)return ds_fail('member_update','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'ds_role',$role);
    update_user_meta($uid,'ds_team',$team);
    ds_done(ds_app_url('team'),'member');
}
function ds_do_member_remove(){
    $uid=ds_member_target();
    if(!$uid || $uid===get_current_user_id())return ds_fail('member_remove','You can\'t remove this person.');
    if(ds_role($uid)==='owner' && ds_owner_count(ds_org())<2)return ds_fail('member_remove','A workspace needs at least one owner.');
    foreach(['ds_org','ds_role','ds_team','ds_pin','ds_adjust','ds_seen_alert'] as $k)delete_user_meta($uid,$k);
    ds_done(ds_app_url('team'),'removed');
}
function ds_do_adjust_save(){
    $org=ds_org();
    if(!ds_can('policy.edit'))return ds_fail('adjust_save','Your role can\'t change balances.');
    $uid=(int)ds_post('member');$type=ds_post('adj_type');$yr=(int)ds_post('adj_year');
    if(ds_org($uid)!==$org || !ds_type($org,$type) || $yr<2020 || $yr>2100)return ds_fail('adjust_save','Choose a person, a leave type and a year.');
    $a=get_user_meta($uid,'ds_adjust',true);
    $a=is_array($a)?$a:[];
    $a[$yr][$type]=ds_num(ds_post('adj_days'),-60,60);
    update_user_meta($uid,'ds_adjust',$a);
    ds_done(ds_app_url('team',0,['member'=>$uid]),'adjusted');
}

/* Profile and settings */
function ds_do_profile_save(){
    $org=ds_org();$me=get_current_user_id();
    $name=mb_substr(ds_post('display'),0,60);
    if(mb_strlen($name)<2)return ds_fail('profile_save','Enter your name.');
    $pin=ds_post('pin');
    if($pin!==''){
        if(!preg_match('/^\d{4}$/',$pin))return ds_fail('profile_save','A PIN is four digits.');
        if(in_array($pin,['0000','1111','1234','2222','4321','9999'],true))return ds_fail('profile_save','Pick a PIN that\'s harder to guess.');
        if(ds_pin_owner($org,$pin,$me))return ds_fail('profile_save','Someone on your team already uses that PIN. Pick another.');
        update_user_meta($me,'ds_pin',wp_hash_password($pin));
    }
    wp_update_user(['ID'=>$me,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    ds_done(ds_app_url('profile'),'profile');
}
function ds_do_settings_save(){
    $org=ds_org();
    if(!ds_can('settings.edit'))return ds_fail('settings_save','Your role can\'t change settings.');
    $company=mb_substr(ds_post('company'),0,80);
    $industry=ds_post('industry');
    if(mb_strlen($company)<2)return ds_fail('settings_save','Enter the business name.');
    if(!isset(DS_INDUSTRIES[$industry]))return ds_fail('settings_save','Choose what kind of business you run.');
    $teams=array_values(array_unique(array_filter(array_map(fn($t)=>mb_substr(trim($t),0,40),explode("\n",ds_post_text('teams'))))));
    if(!$teams)return ds_fail('settings_save','List at least one team.');
    $teams=array_slice($teams,0,20);
    // People on a team that was removed move to the first team.
    foreach(ds_members($org) as $m)if(!in_array(ds_team_of($m->ID),$teams,true))update_user_meta($m->ID,'ds_team',$teams[0]);
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($company)]);
    ds_set($org,'industry',$industry);
    ds_set($org,'teams',$teams);
    ds_set($org,'city',mb_substr(ds_post('city'),0,60));
    ds_done(ds_app_url('settings'),'settings');
}
function ds_do_kiosk_reset(){
    $org=ds_org();
    if(!ds_can('settings.edit'))return ds_fail('kiosk_reset','Your role can\'t change the kiosk.');
    ds_set($org,'kiosk',wp_generate_password(32,false));
    ds_done(ds_app_url('settings'),'kiosk');
}

/* Billing */
function ds_do_plan_change(){
    $org=ds_org();
    if(!ds_can('billing.manage'))return ds_fail('plan_change','Only an owner can change the plan.');
    $plan=ds_post('plan');$cycle=ds_post('cycle')==='year'?'year':'month';
    if(!isset(DS_PLANS[$plan]))return ds_fail('plan_change','Choose a plan.');
    $p=DS_PLANS[$plan];
    if(ds_seats_used($org)>$p['people'])return ds_fail('plan_change',$p['name'].' allows up to '.$p['people'].' people. Remove people or invites first.');
    if($p['types'] && count(ds_types($org))>$p['types'])return ds_fail('plan_change',$p['name'].' allows '.$p['types'].' leave types. Remove some on the Policies page first.');
    $url=ds_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    ds_alert($org,'billing','Plan changed to '.$p['name'].($plan!=='sprout'?', billed '.($cycle==='year'?'yearly':'monthly'):'').' by '.wp_get_current_user()->display_name,'billing');
    ds_done(ds_app_url('billing'),'plan');
}
function ds_do_plan_cancel(){
    $org=ds_org();
    if(!ds_can('billing.manage') || ds_plan($org)==='sprout')return ds_fail('plan_cancel','There is no paid plan to cancel.');
    $end=ds_meta($org,'status')==='trialing'?ds_meta($org,'trial_ends'):ds_meta($org,'period_end');
    ds_set($org,'cancel_at',$end?:ds_now()->format('Y-m-d'));
    ds_alert($org,'billing','Plan set to cancel on '.ds_date_label($end,'M j, Y').' by '.wp_get_current_user()->display_name,'billing');
    ds_done(ds_app_url('billing'),'cancelled_plan');
}
function ds_do_plan_resume(){
    $org=ds_org();
    if(!ds_can('billing.manage'))return ds_fail('plan_resume','Only an owner can change the plan.');
    delete_post_meta($org,'_ds_cancel_at');
    ds_done(ds_app_url('billing'),'plan_resumed');
}
function ds_do_alerts_read(){
    $a=ds_alerts(ds_org(),get_current_user_id(),1);
    if($a)update_user_meta(get_current_user_id(),'ds_seen_alert',$a[0]->ID);
    ds_done(ds_app_url('alerts'),'read');
}

/* Demo bookings from the marketing site */
function ds_do_demo_book(){
    if(ds_post('website')!=='')return ds_fail('demo_book','Booking could not be completed.');
    $date=ds_post('demo_date');$time=ds_post('demo_time');
    $name=ds_post('your_name');$email=sanitize_email(ds_post('work_email'));
    if(!ds_demo_ok($date,$time))return ds_fail('demo_book','Pick a day and a time from the calendar.');
    if(mb_strlen($name)<2)return ds_fail('demo_book','Enter your name.');
    if(!is_email($email))return ds_fail('demo_book','Enter a valid work email.');
    $key='ds_demo_'.$date.'_'.str_replace(':','',$time);
    if(!add_option($key,-1,'',false))return ds_fail('demo_book','Someone just booked that time. Pick another slot.');
    $id=ds_insert('demo',0,$name.', '.$date.' '.$time,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>mb_substr(ds_post('company'),0,80),
        'industry'=>isset(DS_INDUSTRIES[ds_post('industry')])?ds_post('industry'):'','team'=>ds_post('team_size'),'note'=>mb_substr(ds_post_text('demo_note'),0,600)]);
    update_option($key,$id,false);
    $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    ds_mail($email,'Your demo is booked',"Hi $name,\n\nYour 20-minute Dayglint walkthrough is booked for ".$when->format('l, F j \a\t g:i a T').".\nBring your current leave policy, or a photo of the wall calendar, and we'll set it up together.");
    wp_mail(get_option('admin_email'),'New Dayglint demo booking',"$name ($email) booked ".$when->format('D M j g:i a').'.');
    ds_done(ds_url('book-a-demo',['when'=>$date.' '.$time]),'booked');
}

/* CSV export of timesheets or leave, for payroll. */
function ds_csv_cell($v){
    $v=(string)$v;
    // Stops spreadsheet apps treating a cell as a formula.
    return preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function ds_export(){
    $org=ds_org();
    if(!wp_verify_nonce(ds_query('_wpnonce'),'ds_export') || !ds_can('reports.export'))wp_die('You can\'t export from this workspace.',403);
    if(!ds_limit($org,'export'))wp_die('Exports are part of the Team and Grove plans.',403);
    $what=ds_query('what')==='leave'?'leave':'attendance';
    $from=ds_date(ds_query('from'))?ds_query('from'):ds_now()->modify('first day of this month')->format('Y-m-d');
    $to=ds_date(ds_query('to'))?ds_query('to'):ds_now()->format('Y-m-d');
    $rows=[];
    if($what==='attendance'){
        $rows[]=['Date','Person','Team','Clock in','Clock out','Break (min)','Hours','Late','Note'];
        $days=ds_posts('day',$org,['orderby'=>'meta_value','meta_key'=>'_ds_date','order'=>'ASC','meta_query'=>[['key'=>'_ds_date','value'=>[$from,$to],'compare'=>'BETWEEN']]]);
        foreach($days as $d){
            $u=get_userdata($d->post_author);
            $rows[]=[ds_meta($d,'date'),$u?$u->display_name:'',ds_team_of($d->post_author),ds_meta($d,'in'),ds_meta($d,'out'),(int)ds_meta($d,'break'),round(ds_worked($d)/60,2),ds_meta($d,'late')?'yes':'',ds_meta($d,'note')];
        }
    }else{
        $rows[]=['Person','Team','Type','Paid','First day','Last day','Days','Status','Decided by'];
        foreach(ds_off_between($org,$from,$to,array_keys(DS_STATES)) as $l){
            $u=get_userdata($l->post_author);$t=ds_type($org,ds_meta($l,'type'));$by=get_userdata((int)ds_meta($l,'decided_by'));
            $rows[]=[$u?$u->display_name:'',ds_team_of($l->post_author),$t['label']??ds_meta($l,'type'),!empty($t['paid'])?'yes':'no',ds_meta($l,'start'),ds_meta($l,'end'),ds_meta($l,'days'),DS_STATES[ds_meta($l,'state')]??'',$by?$by->display_name:''];
        }
    }
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="dayglint-'.$what.'-'.$from.'-to-'.$to.'.csv"');
    $out=fopen('php://output','w');
    foreach($rows as $r)fputcsv($out,array_map('ds_csv_cell',$r),',','"','');
    fclose($out);
    exit;
}
