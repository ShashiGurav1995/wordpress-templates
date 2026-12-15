<?php
/* Form handlers. Every form posts tl_do and a tendlark nonce; handlers return a URL to redirect to, or a WP_Error to show on the same page. */
defined('ABSPATH') || exit;

add_action('template_redirect','tl_handle',5);
function tl_handle(){
    if(isset($_GET['tl_get']))tl_handle_get();
    if(($_SERVER['REQUEST_METHOD']??'')!=='POST'||empty($_POST['tl_do']))return;
    $do=preg_replace('/[^a-z_]/','',tl_post('tl_do'));
    $ajax=!empty($_POST['tl_ajax']);
    $fn='tl_do_'.$do;
    if(!function_exists($fn))return;
    if(!wp_verify_nonce($_POST['tl_nonce']??'','tendlark')){
        $r=new WP_Error('nonce','This form had expired, so nothing was saved. Please try again.');
    }else{
        $r=$fn();
    }
    if($ajax){
        is_wp_error($r)?wp_send_json_error(['message'=>$r->get_error_message()],400):wp_send_json_success(is_array($r)?$r:['redirect'=>$r]);
    }
    if(is_wp_error($r)){
        $GLOBALS['tl_notice']=$r->get_error_message();
        $GLOBALS['tl_failed']=$do;
        return;
    }
    wp_safe_redirect($r);
    exit;
}
function tl_flash($msg){
    if($uid=get_current_user_id())set_transient('tl_flash_'.$uid,$msg,120);
}
function tl_take_flash(){
    $uid=get_current_user_id();
    if(!$uid)return '';
    $m=get_transient('tl_flash_'.$uid);
    if($m)delete_transient('tl_flash_'.$uid);
    return (string)$m;
}
function tl_ip_key(){
    return substr(hash('sha256',($_SERVER['REMOTE_ADDR']??'').wp_salt('nonce')),0,20);
}
// Counts attempts per visitor; true while they are under the limit.
function tl_throttle($what,$max,$window){
    $k='tl_th_'.$what.'_'.tl_ip_key();
    $n=(int)get_transient($k);
    if($n>=$max)return false;
    set_transient($k,$n+1,$window);
    return true;
}
// A signed timestamp in public forms: bots that post instantly or replay an old page are refused.
function tl_form_time(){
    $t=time();
    return $t.'.'.substr(hash_hmac('sha256',(string)$t,wp_salt('nonce')),0,16);
}
function tl_human_check(){
    if(tl_post('website')!=='')return new WP_Error('bot','Something went wrong. Please try again.');
    [$t,$sig]=array_pad(explode('.',tl_post('tl_t')),2,'');
    if(!hash_equals(substr(hash_hmac('sha256',$t,wp_salt('nonce')),0,16),$sig))return new WP_Error('bot','This form had expired. Please try again.');
    $age=time()-(int)$t;
    if($age<3)return new WP_Error('bot','That was quick! Please check the form and send it again.');
    if($age>DAY_IN_SECONDS)return new WP_Error('bot','This form had expired. Please try again.');
    return true;
}
function tl_back($fallback=''){
    $ref=wp_get_referer();
    return $ref?:($fallback?:tl_app_url());
}
// The signed-in member and their workspace, or an error.
function tl_member(){
    $uid=get_current_user_id();
    $ws=$uid?tl_ws($uid):null;
    return $ws?[$ws,$uid]:new WP_Error('auth','Please log in to your workspace first.');
}
function tl_denied(){
    return new WP_Error('perm','Your role in this workspace can\'t do that. Ask an owner or admin.');
}
function tl_parse_time($ymd,$hm,$ws){
    if(!tl_valid_date($ymd)||!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/',$hm))return 0;
    return (new DateTimeImmutable($ymd.' '.$hm,tl_tz($ws)))->getTimestamp();
}
function tl_parse_hours($rows){
    $out=[];
    for($d=0;$d<7;$d++){
        $r=$rows[$d]??[];
        $on=!empty($r['on']);
        $from=preg_match('/^(\d\d):(\d\d)$/',$r['from']??'',$a)?$a[1]*60+$a[2]:0;
        $to=preg_match('/^(\d\d):(\d\d)$/',$r['to']??'',$b)?$b[1]*60+$b[2]:0;
        $out[$d]=($on&&$to>$from)?[(int)$from,(int)$to]:null;
    }
    return $out;
}

/* ---------- Accounts ---------- */
function tl_create_workspace($uid,$clinic,$specialty,$tz){
    $ws_id=wp_insert_post(['post_type'=>'tl_workspace','post_status'=>'publish','post_title'=>$clinic,'post_name'=>sanitize_title($clinic),'post_author'=>$uid]);
    if(is_wp_error($ws_id))return $ws_id;
    $slug=wp_unique_post_slug(sanitize_title($clinic)?:'clinic',$ws_id,'publish','tl_workspace',0);
    if(get_page_by_path($slug)||in_array($slug,['app','book','admin'],true))$slug.='-clinic';
    wp_update_post(['ID'=>$ws_id,'post_name'=>$slug]);
    foreach(['tz'=>$tz,'specialty'=>$specialty,'plan'=>'clinic','cycle'=>'month','status'=>'trialing','trial_end'=>time()+TL_TRIAL_DAYS*DAY_IN_SECONDS,
        'hours'=>tl_default_hours(),'lead'=>120,'horizon'=>30,'buffer'=>0,'cutoff'=>24,'approval'=>'0','booking_on'=>'1'] as $k=>$v)tl_set($ws_id,$k,$v);
    update_user_meta($uid,'tl_ws',$ws_id);
    update_user_meta($uid,'tl_role','owner');
    update_user_meta($uid,'tl_bookable',1);
    update_user_meta($uid,'tl_color',TL_COLORS[0]);
    foreach(TL_DEFAULT_SERVICES[$specialty]??TL_DEFAULT_SERVICES['other'] as $i=>[$title,$dur,$price]){
        $s=wp_insert_post(['post_type'=>'tl_service','post_status'=>'publish','post_parent'=>$ws_id,'post_title'=>$title,'menu_order'=>$i]);
        tl_set($s,'duration',$dur);tl_set($s,'price',$price);tl_set($s,'color',TL_COLORS[$i%count(TL_COLORS)]);tl_set($s,'online','1');
    }
    return $ws_id;
}
function tl_new_login($email){
    $base=sanitize_user(strstr($email,'@',true)?:'member',true)?:'member';
    $login=$base;$i=2;
    while(username_exists($login))$login=$base.$i++;
    return $login;
}
function tl_do_signup(){
    if(is_wp_error($h=tl_human_check()))return $h;
    if(!tl_throttle('signup',5,HOUR_IN_SECONDS))return new WP_Error('slow','Too many sign-ups from this connection. Please try again later.');
    $name=tl_post('full_name');$email=sanitize_email(tl_post('email'));$pass=(string)($_POST['pass']??'');
    $clinic=tl_post('clinic');$spec=tl_post('specialty');$tz=tl_post('tz');
    if(mb_strlen($name)<2)return new WP_Error('f','Add your full name.');
    if(!is_email($email))return new WP_Error('f','Enter a valid work email.');
    if(email_exists($email))return new WP_Error('f','That email already has a Tendlark account. Log in instead.');
    if(strlen($pass)<10)return new WP_Error('f','Use a password of at least 10 characters.');
    if(mb_strlen($clinic)<2)return new WP_Error('f','Add your clinic\'s name.');
    if(!isset(TL_SPECIALTIES[$spec]))return new WP_Error('f','Choose what kind of clinic you run.');
    if(!in_array($tz,timezone_identifiers_list(),true))return new WP_Error('f','Choose your clinic\'s timezone.');
    if(empty($_POST['agree']))return new WP_Error('f','Please agree to the terms to start your trial.');
    $uid=wp_insert_user(['user_login'=>tl_new_login($email),'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'tl_member']);
    if(is_wp_error($uid))return $uid;
    $ws=tl_create_workspace($uid,$clinic,$spec,$tz);
    if(is_wp_error($ws))return $ws;
    update_user_meta($uid,'tl_title',['physiotherapy'=>'Physiotherapist','dental'=>'Dentist','chiropractic'=>'Chiropractor','counselling'=>'Counsellor','family-practice'=>'Physician'][$spec]??'Practitioner');
    tl_alert(get_post($ws),[$uid],'welcome','Welcome to Tendlark. Your '.TL_TRIAL_DAYS.'-day trial of the Clinic plan has started.',tl_app_url('billing'));
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    return tl_app_url('dashboard',['welcome'=>1]);
}
function tl_do_login(){
    if(!tl_throttle('login',8,15*MINUTE_IN_SECONDS))return new WP_Error('slow','Too many attempts. Wait 15 minutes and try again.');
    $id=tl_post('email');
    $user=is_email($id)?get_user_by('email',$id):get_user_by('login',$id);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>(string)($_POST['pass']??''),'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed||is_wp_error($signed))return new WP_Error('login','That email and password don\'t match an account.');
    if(tl_ws($signed->ID))return tl_app_url();
    return user_can($signed,'edit_posts')||user_can($signed,'tl_support')?admin_url():tl_url();
}
function tl_invite_find($ws_id,$token){
    $ws=get_post((int)$ws_id);
    if(!$ws||$ws->post_type!=='tl_workspace'||$ws->post_status!=='publish')return [null,null,null];
    $invites=(array)tl_meta($ws,'invites',[]);
    $key=hash('sha256',$token);
    $inv=$invites[$key]??null;
    if(!$inv||$inv['created']<time()-7*DAY_IN_SECONDS)return [$ws,null,null];
    return [$ws,$inv,$key];
}
function tl_do_invite_accept(){
    [$ws,$inv,$key]=tl_invite_find(tl_post('ws'),tl_post('invite'));
    if(!$inv)return new WP_Error('inv','This invitation has expired or was withdrawn. Ask your clinic for a new one.');
    $name=tl_post('full_name');$pass=(string)($_POST['pass']??'');
    if(mb_strlen($name)<2)return new WP_Error('f','Add your full name.');
    if(strlen($pass)<10)return new WP_Error('f','Use a password of at least 10 characters.');
    if(email_exists($inv['email']))return new WP_Error('f','That email already has a Tendlark account. Ask your clinic to invite a different address.');
    if($inv['bookable'] && tl_seats_used($ws)>=TL_PLANS[tl_plan($ws)]['seats'])return new WP_Error('seat','The clinic has no practitioner seats left on its plan. Ask the owner to upgrade.');
    $uid=wp_insert_user(['user_login'=>tl_new_login($inv['email']),'user_email'=>$inv['email'],'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'tl_member']);
    if(is_wp_error($uid))return $uid;
    update_user_meta($uid,'tl_ws',$ws->ID);
    update_user_meta($uid,'tl_role',$inv['role']);
    update_user_meta($uid,'tl_bookable',$inv['bookable']?1:0);
    update_user_meta($uid,'tl_color',TL_COLORS[count(tl_members($ws))%count(TL_COLORS)]);
    $invites=(array)tl_meta($ws,'invites',[]);unset($invites[$key]);tl_set($ws->ID,'invites',$invites);
    tl_alert_roles($ws,['owner','admin'],'team',$name.' joined as '.TL_ROLES[$inv['role']].'.',tl_app_url('team'));
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    return tl_app_url('dashboard',['welcome'=>1]);
}

/* ---------- Appointments ---------- */
function tl_create_patient($ws,$name,$email,$phone,$sample=false){
    $email=strtolower(sanitize_email($email));
    if($email && ($found=tl_find_patient($ws,$email))){
        if($phone&&!tl_meta($found,'phone'))tl_set($found->ID,'phone',$phone);
        return $found->ID;
    }
    $id=wp_insert_post(['post_type'=>'tl_patient','post_status'=>'publish','post_parent'=>$ws->ID,'post_title'=>$name]);
    if(is_wp_error($id))return $id;
    tl_set($id,'email',$email);tl_set($id,'phone',$phone);
    if($sample)tl_set($id,'sample',1);
    return $id;
}
function tl_do_appt_save(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    if(!tl_can('manage_appointments'))return tl_denied();
    $editing=(int)tl_post('appt');
    if($editing){
        $a=tl_appt($editing);
        if(!$a||!tl_in_ws($a,$ws))return new WP_Error('nf','That appointment no longer exists.');
        if(!in_array(tl_meta($a,'status'),['requested','confirmed'],true))return new WP_Error('done','Only requested or confirmed appointments can be changed.');
        $before=tl_appt_view($a);
    }
    $patient=tl_post('patient');
    if($patient==='new'){
        $pname=tl_post('pt_name');
        if(mb_strlen($pname)<2)return new WP_Error('f','Add the new patient\'s name.');
        $pemail=tl_post('pt_email');
        if($pemail&&!is_email($pemail))return new WP_Error('f','That patient email doesn\'t look right.');
        $patient=tl_create_patient($ws,$pname,$pemail,tl_post('pt_phone'));
        if(is_wp_error($patient))return $patient;
    }
    $start=tl_parse_time(tl_post('appt_date'),tl_post('appt_time'),$ws);
    if(!$start)return new WP_Error('f','Choose a date and a start time.');
    $id=tl_save_appointment($ws,['service'=>tl_post('service'),'staff'=>tl_post('staff'),'patient'=>$patient,'start'=>$start,'note'=>sanitize_textarea_field(wp_unslash($_POST['note']??'')),'editing'=>$editing,'source'=>'staff']);
    if(is_wp_error($id))return $id;
    $label=get_the_title($id).', '.tl_fmt($start,$ws);
    if($editing){
        if($before['start']!==$start||$before['staff']!==(int)tl_post('staff')){
            tl_alert_booking($ws,$id,'moved','Moved: '.$label);
            tl_patient_email($id,$ws,'moved');
        }
        tl_flash('Appointment updated.');
    }else{
        tl_alert_booking($ws,$id,'booked','Booked by '.wp_get_current_user()->display_name.': '.$label);
        tl_patient_email($id,$ws,'booked');
        tl_flash('Booked: '.$label.'.');
    }
    return tl_app_url('calendar',['date'=>tl_fmt($start,$ws,'Y-m-d')]);
}
// Drag and drop on the calendar: a new time and/or practitioner for an existing appointment.
function tl_do_appt_move(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_appointments'))return tl_denied();
    $a=tl_appt(tl_post('appt'));
    if(!$a||!tl_in_ws($a,$ws))return new WP_Error('nf','That appointment no longer exists.');
    if(!in_array(tl_meta($a,'status'),['requested','confirmed'],true))return new WP_Error('done','Only requested or confirmed appointments can be moved.');
    $v=tl_appt_view($a);
    // The calendar sends a date and minutes after midnight, so days with a clock change still land on the right time.
    $min=(int)tl_post('minutes');
    $start=tl_post('appt_date')?tl_parse_time(tl_post('appt_date'),sprintf('%02d:%02d',intdiv($min,60),$min%60),$ws):(int)tl_post('start');
    if(!$start)return new WP_Error('time','That time isn\'t valid.');
    $staff=(int)tl_post('staff')?:$v['staff'];
    $id=tl_save_appointment($ws,['service'=>$v['service'],'staff'=>$staff,'patient'=>$v['patient'],'start'=>$start,'editing'=>$a->ID]);
    if(is_wp_error($id))return $id;
    tl_alert_booking($ws,$id,'moved','Moved: '.get_the_title($id).', '.tl_fmt($start,$ws));
    tl_patient_email($id,$ws,'moved');
    return ['message'=>'Moved to '.tl_fmt($start,$ws,'g:i a').' with '.get_the_author_meta('display_name',$staff).'.','start'=>$start,'staff'=>$staff];
}
function tl_do_appt_status(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    $a=tl_appt(tl_post('appt'));
    if(!$a||!tl_in_ws($a,$ws))return new WP_Error('nf','That appointment no longer exists.');
    $own=(int)tl_meta($a,'staff')===$uid;
    if(!tl_can('manage_appointments') && !($own && tl_can('update_own')))return tl_denied();
    $to=tl_post('to');
    if(is_wp_error($r=tl_set_status($a,$to,$ws)))return $r;
    $label=get_the_title($a).', '.tl_fmt(tl_meta($a,'start'),$ws);
    if($to==='cancelled'){tl_alert_booking($ws,$a->ID,'cancelled','Cancelled: '.$label);tl_patient_email($a->ID,$ws,'cancelled');}
    if($to==='confirmed')tl_patient_email($a->ID,$ws,'confirmed');
    if($to==='no_show')tl_alert_roles($ws,['owner','admin','frontdesk'],'no_show','No-show: '.$label,tl_app_url('appointments',['status'=>'no_show']));
    tl_flash(TL_STATUSES[$to].': '.$label.'.');
    return tl_back();
}

/* ---------- Patients and services ---------- */
function tl_do_patient_save(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_patients'))return tl_denied();
    $id=(int)tl_post('pid');
    $name=tl_post('pt_name');$email=strtolower(sanitize_email(tl_post('pt_email')));
    if(mb_strlen($name)<2)return new WP_Error('f','Add the patient\'s name.');
    if(tl_post('pt_email')&&!is_email($email))return new WP_Error('f','That email doesn\'t look right.');
    if($email && ($dupe=tl_find_patient($ws,$email)) && $dupe->ID!==$id)return new WP_Error('f',$dupe->post_title.' already uses that email.');
    if($id){
        $p=get_post($id);
        if(!$p||$p->post_type!=='tl_patient'||!tl_in_ws($p,$ws))return new WP_Error('nf','That patient no longer exists.');
        wp_update_post(['ID'=>$id,'post_title'=>$name]);
    }else{
        $id=wp_insert_post(['post_type'=>'tl_patient','post_status'=>'publish','post_parent'=>$ws->ID,'post_title'=>$name]);
    }
    tl_set($id,'email',$email);
    tl_set($id,'phone',tl_post('pt_phone'));
    tl_set($id,'notes',sanitize_textarea_field(wp_unslash($_POST['pt_notes']??'')));
    tl_flash('Saved '.$name.'.');
    return tl_app_url('patients',['pid'=>$id]);
}
function tl_do_patient_delete(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_patients'))return tl_denied();
    $p=get_post((int)tl_post('pid'));
    if(!$p||$p->post_type!=='tl_patient'||!tl_in_ws($p,$ws))return new WP_Error('nf','That patient no longer exists.');
    foreach(tl_appts($ws,['patient'=>$p->ID]) as $a)wp_delete_post($a->ID,true);
    wp_delete_post($p->ID,true);
    tl_flash('Deleted '.$p->post_title.' and their appointment history.');
    return tl_app_url('patients');
}
function tl_do_service_save(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_services'))return tl_denied();
    $id=(int)tl_post('sid');
    $title=tl_post('svc_title');
    $dur=(int)tl_post('svc_duration');
    $price=round((float)tl_post('svc_price'),2);
    if(mb_strlen($title)<2)return new WP_Error('f','Name the service.');
    if(!in_array($dur,TL_DURATIONS,true))return new WP_Error('f','Choose a length for the service.');
    if($price<0||$price>10000)return new WP_Error('f','Enter a price between 0 and 10,000.');
    $color=in_array(tl_post('svc_color'),TL_COLORS,true)?tl_post('svc_color'):TL_COLORS[0];
    $ids=array_map(fn($u)=>$u->ID,tl_members($ws,true));
    $staff=array_values(array_intersect(array_map('intval',(array)($_POST['svc_staff']??[])),$ids));
    if($id){
        $s=get_post($id);
        if(!$s||$s->post_type!=='tl_service'||!tl_in_ws($s,$ws))return new WP_Error('nf','That service no longer exists.');
        wp_update_post(['ID'=>$id,'post_title'=>$title,'post_content'=>sanitize_textarea_field(wp_unslash($_POST['svc_desc']??''))]);
    }else{
        $id=wp_insert_post(['post_type'=>'tl_service','post_status'=>'publish','post_parent'=>$ws->ID,'post_title'=>$title,'post_content'=>sanitize_textarea_field(wp_unslash($_POST['svc_desc']??'')),'menu_order'=>count(tl_services($ws))]);
    }
    tl_set($id,'duration',$dur);tl_set($id,'price',$price);tl_set($id,'color',$color);
    tl_set($id,'staff',count($staff)===count($ids)?[]:$staff);
    tl_set($id,'online',empty($_POST['svc_online'])?'0':'1');
    tl_flash('Saved '.$title.'. Appointments already booked keep their length and price.');
    return tl_app_url('services');
}
function tl_do_service_delete(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_services'))return tl_denied();
    $s=get_post((int)tl_post('sid'));
    if(!$s||$s->post_type!=='tl_service'||!tl_in_ws($s,$ws))return new WP_Error('nf','That service no longer exists.');
    $upcoming=get_posts(['post_type'=>'tl_appt','post_parent'=>$ws->ID,'numberposts'=>1,'fields'=>'ids','meta_query'=>[['key'=>'_tl_service','value'=>$s->ID],['key'=>'_tl_start','value'=>time(),'compare'=>'>','type'=>'NUMERIC'],['key'=>'_tl_status','value'=>['requested','confirmed'],'compare'=>'IN']]]);
    if($upcoming)return new WP_Error('busy',$s->post_title.' has upcoming appointments. Move or cancel them first, or turn off online booking for it.');
    wp_update_post(['ID'=>$s->ID,'post_status'=>'draft']); // Kept as a draft so past appointments still show its name.
    tl_flash('Removed '.$s->post_title.'.');
    return tl_app_url('services');
}

/* ---------- Team ---------- */
function tl_pending_bookable($ws){
    return count(array_filter((array)tl_meta($ws,'invites',[]),fn($i)=>$i['bookable']&&$i['created']>=time()-7*DAY_IN_SECONDS));
}
function tl_do_team_invite(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    if(!tl_can('manage_team'))return tl_denied();
    $email=strtolower(sanitize_email(tl_post('inv_email')));
    $role=tl_post('inv_role');
    $bookable=$role==='practitioner'||!empty($_POST['inv_bookable']);
    if(!is_email($email))return new WP_Error('f','Enter their email address.');
    if(!isset(TL_ROLES[$role]))return new WP_Error('f','Choose a role.');
    if($role==='owner'&&tl_role()!=='owner')return new WP_Error('f','Only an owner can invite another owner.');
    if(email_exists($email))return new WP_Error('f','That email already has a Tendlark account.');
    $plan=TL_PLANS[tl_plan($ws)];
    if($bookable && tl_seats_used($ws)+tl_pending_bookable($ws)>=$plan['seats'])return new WP_Error('seat','All '.$plan['seats'].' practitioner seat'.($plan['seats']>1?'s':'').' on the '.$plan['label'].' plan are taken or invited. Upgrade in Billing to add more.');
    if(!$bookable && tl_staff_used($ws)>=$plan['staff'])return new WP_Error('seat','All '.$plan['staff'].' staff logins on the '.$plan['label'].' plan are in use.');
    $token=wp_generate_password(32,false);
    $invites=array_filter((array)tl_meta($ws,'invites',[]),fn($i)=>$i['email']!==$email);
    $invites[hash('sha256',$token)]=['email'=>$email,'role'=>$role,'bookable'=>$bookable,'created'=>time(),'by'=>$uid];
    tl_set($ws->ID,'invites',$invites);
    $link=tl_url('invite',['ws'=>$ws->ID,'invite'=>$token]);
    $sent=tl_mail($email,'Join '.$ws->post_title.' on Tendlark',[wp_get_current_user()->display_name.' invited you to '.$ws->post_title.' on Tendlark as '.TL_ROLES[$role].'.','Set up your login (the link works for 7 days): '.$link]);
    tl_flash(($sent?'Invitation emailed to '.$email.'.':'Invitation created for '.$email.', but this site couldn\'t send email.').' You can also send them this link: '.$link);
    return tl_app_url('team');
}
function tl_do_invite_revoke(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_team'))return tl_denied();
    $invites=(array)tl_meta($ws,'invites',[]);
    unset($invites[tl_post('key')]);
    tl_set($ws->ID,'invites',$invites);
    tl_flash('Invitation withdrawn.');
    return tl_app_url('team');
}
function tl_upcoming_for($ws,$uid){
    return tl_appts($ws,['staff'=>$uid,'from'=>time(),'to'=>time()+400*DAY_IN_SECONDS,'status'=>['requested','confirmed']]);
}
function tl_do_team_update(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    if(!tl_can('manage_team'))return tl_denied();
    $member=(int)tl_post('member');
    if(!tl_member_of($member,$ws))return new WP_Error('nf','That person isn\'t in this workspace.');
    $role=tl_post('m_role');
    if(!isset(TL_ROLES[$role]))return new WP_Error('f','Choose a role.');
    $current=tl_role($member);
    if($member===$uid && $role!==$current)return new WP_Error('f','You can\'t change your own role. Ask another owner.');
    if(tl_role()!=='owner' && ($current==='owner'||$role==='owner'))return new WP_Error('f','Only an owner can change who is an owner.');
    $bookable=$role==='practitioner'||!empty($_POST['m_bookable']);
    $was=(bool)tl_umeta($member,'bookable');
    $plan=TL_PLANS[tl_plan($ws)];
    if($bookable&&!$was && tl_seats_used($ws)>=$plan['seats'])return new WP_Error('seat','No practitioner seats left on the '.$plan['label'].' plan.');
    if(!$bookable&&$was && tl_upcoming_for($ws,$member))return new WP_Error('busy',get_the_author_meta('display_name',$member).' has upcoming appointments. Move or cancel them first.');
    update_user_meta($member,'tl_role',$role);
    update_user_meta($member,'tl_bookable',$bookable?1:0);
    update_user_meta($member,'tl_title',tl_post('m_title'));
    tl_flash('Saved '.get_the_author_meta('display_name',$member).'.');
    return tl_app_url('team');
}
function tl_do_team_remove(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    if(!tl_can('manage_team'))return tl_denied();
    $member=(int)tl_post('member');
    if(!tl_member_of($member,$ws)||$member===$uid)return new WP_Error('f','You can\'t remove yourself.');
    if(tl_role($member)==='owner'&&tl_role()!=='owner')return new WP_Error('f','Only an owner can remove an owner.');
    if(user_can($member,'edit_posts'))return new WP_Error('f','This person is a site administrator. Remove them in WordPress instead.');
    if(tl_upcoming_for($ws,$member))return new WP_Error('busy','They have upcoming appointments. Move or cancel them first.');
    $name=get_the_author_meta('display_name',$member);
    require_once ABSPATH.'wp-admin/includes/user.php';
    wp_delete_user($member);
    tl_flash('Removed '.$name.' and closed their login.');
    return tl_app_url('team');
}
function tl_do_hours_save(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    $member=(int)tl_post('member')?:$uid;
    if($member!==$uid && !tl_can('manage_team'))return tl_denied();
    if(!tl_member_of($member,$ws)||!tl_umeta($member,'bookable'))return new WP_Error('f','Only people who take appointments have working hours.');
    update_user_meta($member,'tl_hours',tl_parse_hours($_POST['h']??[]));
    tl_flash('Working hours saved. Times outside the clinic\'s opening hours aren\'t bookable.');
    return tl_app_url('availability',$member!==$uid?['member'=>$member]:[]);
}

/* ---------- Settings, billing, alerts and reviews ---------- */
function tl_do_settings_save(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_settings'))return tl_denied();
    $title=tl_post('clinic_title');
    if(mb_strlen($title)<2)return new WP_Error('f','Add the clinic\'s name.');
    $slug=sanitize_title(tl_post('booking_slug'));
    if(strlen($slug)<3)return new WP_Error('f','The booking link needs at least 3 letters or numbers.');
    $clash=get_posts(['post_type'=>'tl_workspace','name'=>$slug,'post_status'=>'any','numberposts'=>1,'exclude'=>[$ws->ID],'fields'=>'ids']);
    if($clash||get_page_by_path($slug))return new WP_Error('f','Another clinic already uses that booking link.');
    $tz=tl_post('tz');
    if(!in_array($tz,timezone_identifiers_list(),true))return new WP_Error('f','Choose a timezone.');
    $hours=tl_parse_hours($_POST['h']??[]);
    if(!array_filter($hours))return new WP_Error('f','Open the clinic on at least one day.');
    wp_update_post(['ID'=>$ws->ID,'post_title'=>$title,'post_name'=>$slug]);
    tl_set($ws->ID,'tz',$tz);
    tl_set($ws->ID,'phone',tl_post('phone'));
    tl_set($ws->ID,'address',tl_post('address'));
    tl_set($ws->ID,'lead',max(0,min(2880,(int)tl_post('lead'))));
    tl_set($ws->ID,'horizon',max(7,min(90,(int)tl_post('horizon'))));
    tl_set($ws->ID,'buffer',in_array((int)tl_post('buffer'),[0,15,30],true)?(int)tl_post('buffer'):0);
    tl_set($ws->ID,'cutoff',max(0,min(72,(int)tl_post('cutoff'))));
    tl_set($ws->ID,'approval',!empty($_POST['approval'])&&TL_PLANS[tl_plan($ws)]['approval']?'1':'0');
    tl_set($ws->ID,'booking_on',empty($_POST['booking_on'])?'0':'1');
    tl_set($ws->ID,'hours',$hours);
    tl_flash('Settings saved.');
    return tl_app_url('settings');
}
function tl_do_plan_change(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_billing'))return tl_denied();
    $plan=tl_post('plan');$cycle=tl_post('cycle')==='year'?'year':'month';
    if(!isset(TL_PLANS[$plan]))return new WP_Error('f','Choose a plan.');
    $p=TL_PLANS[$plan];
    if(tl_seats_used($ws)>$p['seats'])return new WP_Error('seat','You have '.tl_seats_used($ws).' practitioners, but '.$p['label'].' allows '.$p['seats'].'. Turn off appointments for some team members first.');
    if(tl_staff_used($ws)>$p['staff'])return new WP_Error('seat','You have more staff logins than '.$p['label'].' allows.');
    // A payment plugin can send the owner to its checkout instead, then call tl_charge() from its webhook.
    $checkout=apply_filters('tendlark_checkout_url','',$ws->ID,$plan,$cycle);
    if($checkout)return $checkout;
    if(!get_option('tl_test_billing'))return new WP_Error('pay','No payment provider is connected yet. The site administrator can turn on test billing in Tendlark → Settings.');
    tl_charge($ws,$plan,$cycle);
    tl_alert_roles($ws,['owner','admin'],'billing','Plan changed to '.$p['label'].', billed '.($cycle==='year'?'yearly':'monthly').'.',tl_app_url('billing'));
    tl_flash('You\'re on '.$p['label'].'. Test mode: no card was charged.');
    return tl_app_url('billing');
}
function tl_do_plan_cancel(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws]=$m;
    if(!tl_can('manage_billing'))return tl_denied();
    if(tl_state($ws)!=='active')return new WP_Error('f','There\'s no paid plan to cancel.');
    $resume=tl_post('resume')==='1';
    tl_set($ws->ID,'cancel_at_end',$resume?'':'1');
    tl_flash($resume?'Your plan will renew as normal.':'Your plan ends on '.tl_fmt(tl_meta($ws,'period_end'),$ws,'j F Y').'. Online booking closes then.');
    return tl_app_url('billing');
}
function tl_do_alerts_read(){
    if(is_wp_error($m=tl_member()))return $m;
    global $wpdb;
    $wpdb->update(tl_tables()['alerts'],['seen'=>1],['user_id'=>get_current_user_id()],['%d'],['%d']);
    return !empty($_POST['tl_ajax'])?['ok'=>1]:tl_back();
}
function tl_do_review(){
    if(is_wp_error($m=tl_member()))return $m;
    [$ws,$uid]=$m;
    if(!in_array(tl_role(),['owner','admin'],true))return tl_denied();
    if(get_posts(['post_type'=>'tl_review','post_status'=>['publish','pending'],'numberposts'=>1,'meta_key'=>'_tl_ws','meta_value'=>$ws->ID,'fields'=>'ids']))return new WP_Error('f','Your clinic has already sent a review. Thank you!');
    $stars=(int)tl_post('stars');
    $quote=sanitize_textarea_field(wp_unslash($_POST['quote']??''));
    if($stars<1||$stars>5)return new WP_Error('f','Choose a rating.');
    if(mb_strlen($quote)<30)return new WP_Error('f','Tell other clinics a little more: at least 30 characters.');
    $id=wp_insert_post(['post_type'=>'tl_review','post_status'=>'pending','post_title'=>wp_get_current_user()->display_name,'post_content'=>mb_substr($quote,0,600),'post_author'=>$uid]);
    tl_set($id,'stars',$stars);tl_set($id,'ws',$ws->ID);tl_set($id,'clinic',$ws->post_title);
    tl_set($id,'specialty',tl_meta($ws,'specialty','other'));tl_set($id,'role',tl_post('reviewer_role')?:TL_ROLES[tl_role()]);
    tl_flash('Thanks! Your review will appear once our team has checked it.');
    return tl_app_url('settings');
}

/* ---------- Public booking ---------- */
function tl_ws_by_slug($slug){
    $hit=get_posts(['post_type'=>'tl_workspace','name'=>sanitize_title($slug),'post_status'=>'publish','numberposts'=>1]);
    return $hit[0]??null;
}
function tl_do_book(){
    $ws=tl_ws_by_slug(tl_post('clinic'));
    if(!$ws)return new WP_Error('nf','This clinic isn\'t taking online bookings.');
    if(is_wp_error($h=tl_human_check()))return $h;
    if(!tl_booking_open($ws))return new WP_Error('closed',$ws->post_title.' isn\'t taking online bookings right now. Please call them.');
    if(!tl_throttle('book',6,10*MINUTE_IN_SECONDS))return new WP_Error('slow','Too many bookings from this connection. Please wait a few minutes or call the clinic.');
    $svc=get_post((int)tl_post('svc'));
    if(!$svc||$svc->post_type!=='tl_service'||$svc->post_status!=='publish'||!tl_in_ws($svc,$ws)||tl_meta($svc,'online','1')!=='1')return new WP_Error('f','Choose a service.');
    $name=tl_post('your_name');$email=strtolower(sanitize_email(tl_post('your_email')));$phone=tl_post('your_phone');
    if(mb_strlen($name)<2)return new WP_Error('f','Add your full name.');
    if(!is_email($email))return new WP_Error('f','Add an email address so we can send your confirmation.');
    if(!preg_match('/\d{6,}/',preg_replace('/\D/','',$phone)))return new WP_Error('f','Add a phone number in case the clinic needs to reach you.');
    if(empty($_POST['consent']))return new WP_Error('f','Please agree to the clinic\'s booking terms.');
    $slot=(int)tl_post('slot');
    $ymd=tl_fmt($slot,$ws,'Y-m-d');
    $who=tl_post('who');
    if($who==='any'||$who===''){
        $map=tl_any_slots($ws,$svc,$ymd);
        if(empty($map[$slot]))return new WP_Error('taken','Sorry, that time was just taken. Please pick another.');
        // Give the time to whoever has the fewest appointments that day.
        $day=tl_day_start($ymd,$ws);
        $load=[];
        foreach($map[$slot] as $sid)$load[$sid]=count(tl_appts($ws,['staff'=>$sid,'from'=>$day,'to'=>$day+DAY_IN_SECONDS,'not_status'=>['cancelled']]));
        asort($load);
        $staff=(int)array_key_first($load);
    }else{
        $staff=(int)$who;
        if(!in_array($slot,tl_free_slots($ws,$svc,$staff,$ymd),true))return new WP_Error('taken','Sorry, that time was just taken. Please pick another.');
    }
    if(tl_over_limit($ws,$slot))return new WP_Error('limit',$ws->post_title.' can\'t take more online bookings this month. Please call them.');
    $patient=tl_create_patient($ws,$name,$email,$phone);
    if(is_wp_error($patient))return $patient;
    $status=tl_meta($ws,'approval')==='1'?'requested':'confirmed';
    $id=tl_save_appointment($ws,['service'=>$svc->ID,'staff'=>$staff,'patient'=>$patient,'start'=>$slot,'note'=>mb_substr(sanitize_textarea_field(wp_unslash($_POST['note']??'')),0,500),'status'=>$status,'source'=>'online']);
    if(is_wp_error($id))return $id->get_error_code()==='taken'?new WP_Error('taken','Sorry, that time was just taken. Please pick another.'):$id;
    tl_alert_booking($ws,$id,'booked',($status==='requested'?'Online request: ':'Online booking: ').$name.', '.$svc->post_title.', '.tl_fmt($slot,$ws));
    tl_patient_email($id,$ws,'booked');
    if(TL_PLANS[tl_plan($ws)]['bookings'] && tl_bookings_this_month($ws)===(int)floor(TL_PLANS[tl_plan($ws)]['bookings']*.8))
        tl_alert_roles($ws,['owner','admin'],'limit','You\'ve used 80% of this month\'s appointments on the '.TL_PLANS[tl_plan($ws)]['label'].' plan.',tl_app_url('billing'));
    return tl_url('book/'.$ws->post_name,['manage'=>tl_meta($id,'token'),'new'=>1]);
}
function tl_appt_by_token($token){
    if(strlen($token)!==32)return null;
    $hit=get_posts(['post_type'=>'tl_appt','post_status'=>'publish','numberposts'=>1,'meta_key'=>'_tl_token','meta_value'=>$token]);
    return $hit[0]??null;
}
function tl_do_book_cancel(){
    $a=tl_appt_by_token(tl_post('manage'));
    if(!$a)return new WP_Error('nf','We couldn\'t find that appointment.');
    $ws=get_post($a->post_parent);
    if(!in_array(tl_meta($a,'status'),['requested','confirmed'],true))return new WP_Error('f','This appointment can no longer be cancelled online.');
    $cutoff=(int)tl_meta($ws,'cutoff',24);
    if((int)tl_meta($a,'start')-$cutoff*HOUR_IN_SECONDS<time())return new WP_Error('late','It\'s less than '.$cutoff.' hours to your appointment, so please call '.$ws->post_title.(($ph=tl_meta($ws,'phone'))?' on '.$ph:'').' to cancel.');
    tl_set_status($a,'cancelled',$ws);
    tl_alert_booking($ws,$a->ID,'cancelled','Cancelled online by the patient: '.get_the_title($a).', '.tl_fmt(tl_meta($a,'start'),$ws));
    tl_patient_email($a->ID,$ws,'cancelled');
    return tl_url('book/'.$ws->post_name,['manage'=>tl_meta($a,'token')]);
}

/* ---------- Downloads ---------- */
function tl_handle_get(){
    if(tl_query('tl_get')!=='export')return;
    if(!wp_verify_nonce($_GET['_wpnonce']??'','tl_export'))wp_die('This link has expired.','Tendlark',['response'=>403]);
    $m=tl_member();
    if(is_wp_error($m)||!tl_can('export'))wp_die('Your role can\'t export appointments.','Tendlark',['response'=>403]);
    [$ws]=$m;
    if(!TL_PLANS[tl_plan($ws)]['export'])wp_die('CSV export is part of the Clinic and Group plans.','Tendlark',['response'=>403]);
    $from=tl_valid_date(tl_query('from'))?tl_query('from'):tl_shift_date(tl_today($ws),-30);
    $to=tl_valid_date(tl_query('to'))?tl_query('to'):tl_shift_date(tl_today($ws),30);
    $rows=tl_appts($ws,['from'=>tl_day_start($from,$ws),'to'=>tl_day_start(tl_shift_date($to,1),$ws)]);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="tendlark-appointments-'.$from.'-to-'.$to.'.csv"');
    $out=fopen('php://output','w');
    fputcsv($out,['Date','Start','End','Status','Service','Practitioner','Patient','Patient email','Patient phone','Price','Booked via']);
    $safe=fn($v)=>preg_match('/^[=+\-@\t\r]/',(string)$v)?"'".$v:$v; // Stops spreadsheet formula injection.
    foreach($rows as $a){
        $v=tl_appt_view($a);$p=get_post($v['patient']);
        fputcsv($out,array_map($safe,[tl_fmt($v['start'],$ws,'Y-m-d'),tl_fmt($v['start'],$ws,'H:i'),tl_fmt($v['end'],$ws,'H:i'),TL_STATUSES[$v['status']]??$v['status'],get_the_title($v['service']),get_the_author_meta('display_name',$v['staff']),$p?$p->post_title:'',$p?tl_meta($p,'email'):'',$p?tl_meta($p,'phone'):'',$v['price'],$v['source']==='online'?'Online':'Staff']));
    }
    fclose($out);
    exit;
}
