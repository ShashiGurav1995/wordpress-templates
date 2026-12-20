<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with cw_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['cw_form'] so the page re-renders with what was typed.
 * Board drag-and-drop and the live tag preview post the same way with ajax=1 and get JSON back. */

function cw_fail($action,$message){
    if(cw_post('ajax')==='1')wp_send_json(['ok'=>false,'error'=>$message],400);
    $GLOBALS['cw_form']=['action'=>$action,'error'=>$message];
    return null;
}
function cw_error($action){
    $f=$GLOBALS['cw_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function cw_old($key,$default=''){
    return isset($GLOBALS['cw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function cw_old_text($key,$default=''){
    return isset($GLOBALS['cw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function cw_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

add_action('template_redirect',function(){
    if(get_query_var('cw_app') && !is_user_logged_in()){
        wp_safe_redirect(cw_url('login',['next'=>cw_app_url(get_query_var('cw_app')==='dashboard'?'':get_query_var('cw_app'),(int)get_query_var('cw_id'))]));
        exit;
    }
    if(is_user_logged_in() && cw_org() && get_query_var('cw_app')==='export')cw_export();
    if($_SERVER['REQUEST_METHOD']!=='POST')return;
    if(get_query_var('cw_app')==='add' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH']??0)>0){
        return cw_fail('fb_import','That upload is too large. Choose a CSV file up to 2 MB.');
    }
    if(empty($_POST['cw_action']))return;
    $action=cw_post('cw_action');
    if(!wp_verify_nonce($_POST['cw_nonce']??'','cw_form'))return cw_fail($action,'This form expired. Reload the page and try again.');
    $public=['signup','login','demo_book','survey_submit'];
    if(in_array($action,$public,true)){
        $fn='cw_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return cw_fail($action,'Log in to continue.');
    if($action==='org_create')return cw_do_org_create();
    if($action==='invite_accept')return cw_do_invite_accept();
    if(!cw_org())return cw_fail($action,'You are not part of a workspace yet.');
    $fn='cw_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn) && !in_array($action,$public,true))return $fn();
    return cw_fail($action,'Unknown action.');
},5);

function cw_need($perm,$action){
    if(cw_can($perm))return true;
    cw_fail($action,'Your role can\'t do that. Ask an owner or admin.');
    $GLOBALS['cw_form']['denied']=true;
    return false;
}

/* Authentication */
function cw_password_ok($pass){ return strlen($pass)>=10; }
function cw_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('cw_invite_'.$token);
    $inv=$org?(cw_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function cw_join($uid,$invite,$token){
    update_user_meta($uid,'cw_org',$invite['org']);
    update_user_meta($uid,'cw_role',$invite['role']);
    $all=cw_pending_invites($invite['org']);
    unset($all[$token]);
    cw_set($invite['org'],'invites',$all);
    delete_option('cw_invite_'.$token);
    $u=get_userdata($uid);
    cw_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.CW_ROLES[$invite['role']][0].'.','admins');
}
function cw_lines($text,$max=20,$len=80){
    $out=[];
    foreach(preg_split('/[\r\n,]+/',(string)$text) as $l){
        $l=trim(mb_substr(trim($l),0,$len));
        if($l!=='' && !in_array($l,$out,true))$out[]=$l;
    }
    return array_slice($out,0,$max);
}
function cw_do_signup(){
    if(cw_post('website')!=='')return cw_fail('signup','Signup could not be completed.');
    $name=cw_post('your_name');
    $email=sanitize_email(cw_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=cw_post('invite');
    $invite=cw_find_invite($token);
    if(mb_strlen($name)<2)return cw_fail('signup','Enter your name.');
    if(!is_email($email))return cw_fail('signup','Enter a valid work email.');
    if(email_exists($email))return cw_fail('signup','That email already has an account. Log in instead.');
    if(!cw_password_ok($pass))return cw_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return cw_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=cw_post('company');
        $industry=cw_post('industry');
        if(mb_strlen($company)<2)return cw_fail('signup','Enter your business name.');
        if(!isset(CW_INDUSTRIES[$industry]))return cw_fail('signup','Choose your industry.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'cw_member']);
    if(is_wp_error($uid))return cw_fail('signup',$uid->get_error_message());
    if($invite)cw_join($uid,$invite,$token);
    else cw_create_org($company,$uid,$industry,['locations'=>cw_lines(cw_post('locations'),20)]);
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    cw_done(cw_app_url(),$invite?'joined':'welcome');
}
function cw_do_login(){
    $email=cw_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return cw_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,cw_app_url()):cw_app_url();
    if(user_can($signed,'manage_options') && !cw_org($signed->ID))$next=admin_url('admin.php?page=chimewell');
    wp_safe_redirect($next);
    exit;
}
function cw_do_org_create(){
    if(cw_org())return cw_fail('org_create','You already belong to a workspace.');
    $company=cw_post('company');$industry=cw_post('industry');
    if(mb_strlen($company)<2)return cw_fail('org_create','Enter your business name.');
    if(!isset(CW_INDUSTRIES[$industry]))return cw_fail('org_create','Choose your industry.');
    cw_create_org($company,get_current_user_id(),$industry);
    cw_done(cw_app_url(),'welcome');
}
function cw_do_invite_accept(){
    $token=cw_post('invite');
    $invite=cw_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return cw_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(cw_org())return cw_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return cw_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    cw_join($u->ID,$invite,$token);
    cw_done(cw_app_url(),'joined');
}

/* Feedback */
function cw_row_for_action($action){
    $row=cw_row((int)cw_post('item_id'));
    if(!$row){cw_fail($action,'That feedback no longer exists.');return null;}
    if(!cw_need('feedback.triage_own',$action))return null;
    if(!cw_can_work($row)){cw_fail($action,'This feedback is assigned to someone else. Ask an admin or analyst to reassign it.');$GLOBALS['cw_form']['denied']=true;return null;}
    return $row;
}
// Applies a status change with its timestamps and timeline entry.
function cw_set_status($row,$status,$uid){
    if(!isset(CW_STATUSES[$status]) || $row->status===$status)return false;
    $data=['status'=>$status];
    if($row->first_touch===null)$data['first_touch']=current_time('mysql');
    $data['closed_at']=$status==='closed'?current_time('mysql'):null;
    cw_update_row($row->id,$data);
    cw_log($row->id,'Moved from '.CW_STATUSES[$row->status].' to '.CW_STATUSES[$status],$uid);
    return true;
}
function cw_set_assignee($row,$assignee,$uid){
    $org=(int)$row->org;
    if($assignee && !in_array($assignee,cw_member_ids($org),true))return false;
    if((int)$row->assignee===$assignee)return false;
    $data=['assignee'=>$assignee];
    if($row->first_touch===null)$data['first_touch']=current_time('mysql');
    if($assignee && $row->status==='new')$data['status']='triaged';
    cw_update_row($row->id,$data);
    $name=$assignee?get_userdata($assignee)->display_name:'';
    cw_log($row->id,$assignee?'Assigned to '.$name:'Unassigned',$uid);
    if($assignee && $assignee!==$uid){
        $me=wp_get_current_user()->display_name;
        cw_alert($org,'assigned',$me.' assigned you feedback'.($row->cust_name?' from '.$row->cust_name:'').': "'.wp_trim_words($row->comment?:'No comment',12,'…').'"',(string)$assignee,['item'=>(int)$row->id]);
        $u=get_userdata($assignee);
        if($u && !get_user_meta($assignee,'cw_mute',true) && cw_limit($org,'email_alerts'))cw_mail($u->user_email,$me.' assigned you feedback',wp_trim_words($row->comment,40,'…'),cw_app_url('item',$row->id),$org);
    }
    return true;
}
function cw_do_fb_add(){
    if(!cw_need('feedback.add','fb_add'))return;
    $org=cw_org();
    if(!cw_room_for($org))return cw_fail('fb_add','This month\'s '.number_format(cw_limit($org,'responses')).' responses are used up. Upgrade in Billing to add more.');
    $kind=cw_post('kind','nps');
    $score=cw_post('score');
    $comment=cw_post_text('comment');
    if(!isset(CW_KINDS[$kind]))return cw_fail('fb_add','Choose a kind of feedback.');
    if($kind==='nps' && ($score==='' || !ctype_digit($score) || (int)$score>10))return cw_fail('fb_add','Pick a score from 0 to 10.');
    if($kind==='csat' && ($score==='' || !ctype_digit($score) || (int)$score<1 || (int)$score>5))return cw_fail('fb_add','Pick a score from 1 to 5.');
    if($kind==='text' && mb_strlen(trim($comment))<3)return cw_fail('fb_add','Write down what the customer said.');
    $email=sanitize_email(cw_post('cust_email'));
    if(cw_post('cust_email')!=='' && !is_email($email))return cw_fail('fb_add','That customer email doesn\'t look right.');
    $date=cw_post('received');
    $created=current_time('mysql');
    if($date!==''){
        $d=cw_date($date);
        if(!$d || $date>cw_today())return cw_fail('fb_add','The date can\'t be in the future.');
        if($date!==cw_today())$created=$date.' 12:00:00';
    }
    $id=cw_add_feedback($org,['kind'=>$kind,'score'=>$kind==='text'?null:(int)$score,'comment'=>mb_substr($comment,0,5000),'channel'=>cw_post('channel'),'location'=>cw_post('location'),
        'cust_name'=>cw_post('cust_name'),'cust_email'=>$email,'author'=>get_current_user_id(),'created'=>$created]);
    if(!$id)return cw_fail('fb_add','That feedback could not be saved. Try again.');
    if(cw_post('assign_me')==='1')cw_set_assignee(cw_row($id,$org),get_current_user_id(),get_current_user_id());
    cw_done(cw_app_url('item',$id),'added');
}
// Live preview on the add form: what sentiment and topics would this comment get?
function cw_do_analyze(){
    $org=cw_org();
    $kind=cw_post('kind','text');
    $score=cw_post('score');
    $a=cw_analyze(cw_post_text('comment'),$kind,$score===''?null:(int)$score,cw_topics($org));
    $topics=cw_topics($org);
    wp_send_json(['ok'=>true,'sentiment'=>$a['sentiment'],'polarity'=>$a['polarity'],'urgent'=>$a['urgent'],'topics'=>array_map(fn($k)=>['key'=>$k,'name'=>$topics[$k]['name'],'color'=>$topics[$k]['color']],$a['topics'])]);
}
function cw_do_fb_update(){
    $row=cw_row_for_action('fb_update');
    if(!$row)return;
    $uid=get_current_user_id();
    $status=cw_post('status',$row->status);
    $priority=cw_post('priority')==='1'?1:0;
    cw_set_status($row,$status,$uid);
    if(cw_can('feedback.triage') && isset($_POST['assignee']))cw_set_assignee(cw_row($row->id),(int)cw_post('assignee'),$uid);
    elseif(isset($_POST['assignee']) && in_array((int)cw_post('assignee'),[0,$uid],true))cw_set_assignee(cw_row($row->id),(int)cw_post('assignee'),$uid);
    if($priority!==(int)$row->priority){
        cw_update_row($row->id,['priority'=>$priority]);
        cw_log($row->id,$priority?'Marked urgent':'No longer urgent',$uid);
    }
    if(isset($_POST['topics_sent'])){
        $valid=array_keys(cw_topics((int)$row->org));
        $picked=array_values(array_intersect($valid,cw_post_list('topics')));
        $new=$picked?','.implode(',',$picked).',':'';
        if($new!==$row->topics){
            cw_update_row($row->id,['topics'=>$new]);
            $names=array_map(fn($k)=>cw_topics((int)$row->org)[$k]['name'],$picked);
            cw_log($row->id,'Topics changed to '.($names?implode(', ',$names):'none'),$uid);
        }
    }
    $sent=cw_post('sentiment');
    if(in_array($sent,['-1','0','1'],true) && (int)$sent!==(int)$row->sentiment){
        cw_update_row($row->id,['sentiment'=>(int)$sent]);
        cw_log($row->id,'Sentiment corrected to '.['-1'=>'negative','0'=>'neutral','1'=>'positive'][$sent],$uid);
    }
    cw_done(cw_app_url('item',$row->id),'updated');
}
// Board drag-and-drop: one status change, answered with JSON.
function cw_do_fb_move(){
    $row=cw_row_for_action('fb_move');
    if(!$row)return;
    $status=cw_post('status');
    if(!isset(CW_STATUSES[$status]))return cw_fail('fb_move','Unknown status.');
    cw_set_status($row,$status,get_current_user_id());
    if(cw_post('ajax')==='1')wp_send_json(['ok'=>true,'status'=>$status,'label'=>CW_STATUSES[$status]]);
    cw_done(cw_app_url('feedback',0,['view'=>'board']),'moved');
}
function cw_do_fb_bulk(){
    $org=cw_org();$uid=get_current_user_id();
    $ids=array_slice(array_filter(array_map('intval',(array)($_POST['ids']??[]))),0,200);
    $op=cw_post('bulk');
    if(!$ids)return cw_fail('fb_bulk','Tick at least one row first.');
    $n=0;$skipped=0;
    foreach($ids as $id){
        $row=cw_row($id,$org);
        if(!$row)continue;
        if($op==='delete'){
            if(!cw_can('feedback.delete'))return cw_fail('fb_bulk','Your role can\'t delete feedback.');
            global $wpdb;
            $wpdb->delete(cw_table(),['id'=>$row->id,'org'=>$org]);
            $n++;continue;
        }
        if(!cw_can_work($row)){$skipped++;continue;}
        if(str_starts_with($op,'status_') && cw_set_status($row,substr($op,7),$uid))$n++;
        if(str_starts_with($op,'assign_')){
            $to=$op==='assign_me'?$uid:(int)substr($op,7);
            if(!cw_can('feedback.triage') && !in_array($to,[0,$uid],true)){$skipped++;continue;}
            if(cw_set_assignee($row,$to,$uid))$n++;
        }
    }
    $back=isset($_POST['back']) && is_string($_POST['back'])?wp_validate_redirect(esc_url_raw(wp_unslash($_POST['back'])),cw_app_url('feedback')):cw_app_url('feedback');
    wp_safe_redirect(add_query_arg(['done'=>'bulk','n'=>$n,'skipped'=>$skipped],$back));
    exit;
}
function cw_do_fb_note(){
    $row=cw_row_for_action('fb_note');
    if(!$row)return;
    $note=cw_post_text('note');
    if(mb_strlen(trim($note))<2)return cw_fail('fb_note','Write a note first.');
    cw_log($row->id,'Note: '.mb_substr($note,0,2000),get_current_user_id());
    if($row->first_touch===null)cw_update_row($row->id,['first_touch'=>current_time('mysql')]);
    cw_done(cw_app_url('item',$row->id),'noted');
}
function cw_do_fb_reply(){
    $row=cw_row_for_action('fb_reply');
    if(!$row)return;
    if(!cw_can('customers.view'))return cw_fail('fb_reply','Your role can\'t contact customers.');
    $org=(int)$row->org;$uid=get_current_user_id();
    $text=cw_post_text('reply');
    if(mb_strlen(trim($text))<10)return cw_fail('fb_reply','Write a reply of at least a sentence.');
    $sent=false;
    if($row->cust_email!==''){
        $sign=(string)cw_oset($org,'reply_sign','')?:wp_get_current_user()->display_name.', '.cw_name($org);
        $sent=cw_mail($row->cust_email,'About your feedback',$text."\n\n".$sign,'',$org);
    }
    $data=['reply'=>mb_substr($text,0,5000)];
    if($row->first_touch===null)$data['first_touch']=current_time('mysql');
    cw_update_row($row->id,$data);
    $how=$row->cust_email===''?'Reply saved (no email on file, so contact the customer another way)':($sent?'Replied to the customer by email':'Reply saved, but the email could not be sent');
    cw_log($row->id,$how.': "'.wp_trim_words($text,24,'…').'"',$uid);
    if(cw_post('close')==='1')cw_set_status(cw_row($row->id),'closed',$uid);
    elseif($row->status==='new')cw_set_status(cw_row($row->id),'progress',$uid);
    cw_done(cw_app_url('item',$row->id),$sent?'replied':($row->cust_email===''?'reply_saved':'reply_failed'));
}
function cw_do_fb_delete(){
    if(!cw_need('feedback.delete','fb_delete'))return;
    global $wpdb;
    $row=cw_row((int)cw_post('item_id'));
    if($row)$wpdb->delete(cw_table(),['id'=>$row->id,'org'=>cw_org()]);
    cw_done(cw_app_url('feedback'),'deleted');
}
/* CSV import: date, score, comment, name, email, channel, location, kind. Headers are matched loosely. */
const CW_CSV_HEADERS=[
    'created'=>['date','created','submitted','received','time','timestamp'],
    'score'=>['score','rating','nps','csat','stars'],
    'comment'=>['comment','comments','feedback','review','text','message','response','why'],
    'cust_name'=>['name','customer','customer name','author','reviewer'],
    'cust_email'=>['email','e-mail','customer email'],
    'channel'=>['channel','source'],
    'location'=>['location','store','site','branch','shop'],
    'kind'=>['type','kind','scale'],
];
// Parse timezone-free spreadsheet values in the same timezone as the dashboard.
function cw_import_date($value){
    if($value==='')return current_time('mysql');
    $parts=date_parse($value);
    if($parts['error_count'] || $parts['warning_count'] || !$parts['year'] || !$parts['month'] || !$parts['day'])return null;
    try{
        $zone=wp_timezone();
        $date=new DateTimeImmutable($value,$zone);
        return $date->setTimezone($zone)->format('Y-m-d H:i:s');
    }catch(Exception $error){
        return null;
    }
}
function cw_do_fb_import(){
    if(!cw_need('reports.export','fb_import'))return;
    $org=cw_org();
    if(!cw_limit($org,'csv'))return cw_fail('fb_import','CSV import is on Growth and Scale. Upgrade in Billing to use it.');
    $f=$_FILES['csv']??null;
    if(!$f || ($f['error']??1)!==UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']))return cw_fail('fb_import','Choose a CSV file to import.');
    if($f['size']>2*1048576)return cw_fail('fb_import','That file is over 2 MB. Split it into smaller files.');
    $h=fopen($f['tmp_name'],'r');
    $head=fgetcsv($h,0,',','"','');
    if(!$head){fclose($h);return cw_fail('fb_import','That file is empty.');}
    $head=array_map(fn($x)=>strtolower(trim(preg_replace('/^\xEF\xBB\xBF/','',(string)$x))),$head);
    $map=[];
    foreach(CW_CSV_HEADERS as $field=>$names)foreach($head as $i=>$col)if(in_array($col,$names,true) && !isset($map[$field]))$map[$field]=$i;
    if(!isset($map['comment']) && !isset($map['score'])){fclose($h);return cw_fail('fb_import','The file needs a "comment" or a "score" column. See the column list next to the form.');}
    $default=cw_post('default_kind','csat');
    $default=isset(CW_KINDS[$default])?$default:'csat';
    $scale=isset($map['score'])?$head[$map['score']]:'';
    if(in_array($scale,['nps','csat'],true))$default=$scale;
    $channel=cw_post('channel','review');
    $month=cw_now()->format('Y-m');
    $this_month=cw_month_responses($org);
    $max=(int)cw_limit($org,'responses');
    $added=0;$skipped=0;$rows=0;
    while(($r=fgetcsv($h,0,',','"',''))!==false){
        if($r===[null])continue;
        if(++$rows>2000){$skipped++;continue;}
        $get=fn($k)=>isset($map[$k])?trim((string)($r[$map[$k]]??'')):'';
        $comment=sanitize_textarea_field($get('comment'));$score=$get('score');
        if($comment==='' && $score===''){$skipped++;continue;}
        $kind=strtolower($get('kind'));
        $kind=isset(CW_KINDS[$kind])?$kind:$default;
        if($score!=='' && !is_numeric($score)){$skipped++;continue;}
        if($score==='')$kind='text';
        if($kind==='text' && $comment===''){$skipped++;continue;}
        if($kind==='nps' && ((float)$score<0 || (float)$score>10)){$skipped++;continue;}
        if($kind==='csat' && ((float)$score<1 || (float)$score>5)){$skipped++;continue;}
        $created=cw_import_date($get('created'));
        if(!$created || $created>current_time('mysql')){$skipped++;continue;}
        if(substr($created,0,7)===$month){
            if($max && $this_month>=$max){$skipped++;continue;}
        }
        $ch=strtolower($get('channel'));
        $email=sanitize_email($get('cust_email'));
        $id=cw_add_feedback($org,['kind'=>$kind,'score'=>$kind==='text'?null:(int)round((float)$score),'comment'=>mb_substr($comment,0,5000),
            'channel'=>isset(CW_CHANNELS[$ch])?$ch:$channel,'location'=>sanitize_text_field($get('location')),'cust_name'=>sanitize_text_field($get('cust_name')),
            'cust_email'=>is_email($email)?$email:'','created'=>$created,'author'=>get_current_user_id()],false);
        if($id){$added++;if(substr($created,0,7)===$month)$this_month++;cw_log($id,'Imported from '.sanitize_file_name($f['name']),get_current_user_id());}
        else $skipped++;
    }
    fclose($h);
    if(!$added)return cw_fail('fb_import','No rows could be imported. Check that scores are numbers and dates are readable.');
    wp_safe_redirect(add_query_arg(['done'=>'imported','n'=>$added,'skipped'=>$skipped],cw_app_url('feedback')));
    exit;
}

/* Surveys */
function cw_do_survey_save(){
    if(!cw_need('surveys.manage','survey_save'))return;
    $org=cw_org();
    $id=(int)cw_post('survey_id');
    $survey=$id?cw_get('survey',$id):null;
    if($id && !$survey)return cw_fail('survey_save','That survey no longer exists.');
    $max=(int)cw_limit($org,'surveys');
    if(!$survey && $max && cw_survey_count($org)>=$max)return cw_fail('survey_save','Starter includes '.$max.' survey link. Upgrade to Growth for as many as you need.');
    $title=cw_post('survey_title');
    $kind=cw_post('kind');
    $question=cw_post('question');
    if(mb_strlen($title)<2)return cw_fail('survey_save','Give the survey a name your team will recognise.');
    if(!in_array($kind,['nps','csat'],true))return cw_fail('survey_save','Choose NPS or CSAT.');
    if(mb_strlen($question)<8)return cw_fail('survey_save','Write the question customers will see.');
    $meta=['kind'=>$kind,'question'=>mb_substr($question,0,200),'followup'=>mb_substr(cw_post('followup'),0,200)?:'What\'s the main reason for your score?',
        'thanks'=>mb_substr(cw_post_text('thanks'),0,400)?:'Thank you. Someone on our team reads every comment.',
        'location'=>cw_post('location'),'channel'=>'survey','ask_email'=>cw_post('ask_email')==='1'?1:0,'active'=>cw_post('active')==='1'?1:0];
    if($survey){
        wp_update_post(['ID'=>$survey->ID,'post_title'=>wp_slash($title)]);
        foreach($meta as $k=>$v)cw_set($survey,$k,$v);
        if(cw_post('regen')==='1')cw_set($survey,'token',cw_token(20));
        cw_done(cw_app_url('surveys',0,['edit'=>$survey->ID]),'survey_saved');
    }
    $new=cw_insert('survey',$org,$title,$meta+['token'=>cw_token(20)],['post_author'=>get_current_user_id()]);
    cw_done(cw_app_url('surveys',0,['edit'=>$new]),'survey_created');
}
function cw_do_survey_delete(){
    if(!cw_need('surveys.manage','survey_delete'))return;
    $s=cw_get('survey',(int)cw_post('survey_id'));
    if($s)wp_delete_post($s->ID,true);
    cw_done(cw_app_url('surveys'),'survey_deleted');
}

/* Topics */
function cw_do_topic_save(){
    if(!cw_need('topics.manage','topic_save'))return;
    $org=cw_org();
    $topics=cw_topics($org);
    $key=cw_post('topic_key');
    $name=cw_post('topic_name');
    $words=cw_lines(strtolower(cw_post_text('words')),60,40);
    $color=sanitize_hex_color(cw_post('color'))?:CW_TOPIC_COLORS[0];
    if(mb_strlen($name)<2)return cw_fail('topic_save','Give the topic a name.');
    if(!$words)return cw_fail('topic_save','Add at least one keyword, separated by commas.');
    if($key!=='' && !isset($topics[$key]))return cw_fail('topic_save','That topic no longer exists.');
    if($key===''){
        if(count($topics)>=40)return cw_fail('topic_save','A workspace can have up to 40 topics.');
        $n=1;
        foreach(array_keys($topics) as $k)$n=max($n,(int)substr($k,1)+1);
        $key='t'.$n;
    }
    $topics[$key]=['name'=>mb_substr($name,0,40),'color'=>$color,'words'=>$words];
    cw_set($org,'topics',$topics);
    $n=cw_retag_all($org);
    wp_safe_redirect(add_query_arg(['done'=>'topic_saved','n'=>$n],cw_app_url('topics')));
    exit;
}
function cw_do_topic_delete(){
    if(!cw_need('topics.manage','topic_delete'))return;
    global $wpdb;
    $org=cw_org();
    $topics=cw_topics($org);
    $key=cw_post('topic_key');
    if(!isset($topics[$key]))cw_done(cw_app_url('topics'),'topic_deleted');
    unset($topics[$key]);
    cw_set($org,'topics',$topics);
    $wpdb->query($wpdb->prepare('UPDATE '.cw_table()." SET topics=REPLACE(topics,%s,',') WHERE org=%d",','.$key.',',$org));
    $wpdb->query($wpdb->prepare('UPDATE '.cw_table()." SET topics='' WHERE org=%d AND topics=','",$org));
    $rules=array_values(array_filter(cw_rules($org),fn($r)=>!($r['type']==='topic_spike' && $r['topic']===$key)));
    cw_set($org,'rules',$rules);
    cw_done(cw_app_url('topics'),'topic_deleted');
}

/* Alert rules */
function cw_do_rule_save(){
    if(!cw_need('rules.manage','rule_save'))return;
    $org=cw_org();
    $rules=cw_rules($org);
    $id=cw_post('rule_id');
    $type=cw_post('rule_type');
    if(!isset(CW_RULE_TYPES[$type]))return cw_fail('rule_save','Choose what the rule watches.');
    $max=(int)cw_limit($org,'rules');
    if($id==='' && $max && count($rules)>=$max)return cw_fail('rule_save','Your plan includes '.$max.' alert rules. Upgrade for more, or edit one you have.');
    $rule=['id'=>$id?:'r'.cw_token(6),'type'=>$type,'value'=>(int)cw_post('value_'.$type,cw_post('value')),'words'=>'','topic'=>'','window'=>max(1,min(90,(int)cw_post('window',7))),'email'=>cw_post('email')==='1'?1:0,'on'=>1,'last'=>''];
    if($type==='detractor' && ($rule['value']<0 || $rule['value']>8))return cw_fail('rule_save','For low scores, pick a score from 0 to 8.');
    if($type==='keyword'){
        $w=cw_lines(strtolower(cw_post('words')),30,40);
        if(!$w)return cw_fail('rule_save','List at least one urgent word.');
        $rule['words']=implode(', ',$w);
    }
    if($type==='nps_below' && ($rule['value']<-100 || $rule['value']>100))return cw_fail('rule_save','NPS runs from -100 to 100.');
    if($type==='topic_spike'){
        $rule['topic']=cw_post('topic');
        if(!isset(cw_topics($org)[$rule['topic']]))return cw_fail('rule_save','Choose a topic to watch.');
        if($rule['value']<2)return cw_fail('rule_save','A spike needs at least 2 mentions.');
    }
    if($type==='negative_share' && ($rule['value']<5 || $rule['value']>95))return cw_fail('rule_save','Pick a share between 5% and 95%.');
    $found=false;
    foreach($rules as &$r)if($r['id']===$rule['id']){$rule['on']=$r['on'];$r=$rule;$found=true;}
    unset($r);
    if(!$found){
        if($id!=='')return cw_fail('rule_save','That rule no longer exists.');
        $rules[]=$rule;
    }
    cw_set($org,'rules',$rules);
    cw_done(cw_app_url('alerts',0,['tab'=>'rules']),'rule_saved');
}
function cw_do_rule_toggle(){
    if(!cw_need('rules.manage','rule_toggle'))return;
    $org=cw_org();
    $rules=cw_rules($org);
    foreach($rules as &$r)if($r['id']===cw_post('rule_id'))$r['on']=empty($r['on'])?1:0;
    unset($r);
    cw_set($org,'rules',$rules);
    cw_done(cw_app_url('alerts',0,['tab'=>'rules']),'rule_toggled');
}
function cw_do_rule_delete(){
    if(!cw_need('rules.manage','rule_delete'))return;
    $org=cw_org();
    cw_set($org,'rules',array_values(array_filter(cw_rules($org),fn($r)=>$r['id']!==cw_post('rule_id'))));
    cw_done(cw_app_url('alerts',0,['tab'=>'rules']),'rule_deleted');
}
function cw_do_alerts_read(){
    $ids=array_map(fn($a)=>$a->ID,cw_alerts(cw_org(),get_current_user_id(),300));
    update_user_meta(get_current_user_id(),'cw_seen_alert',max([0,...$ids]));
    if(cw_post('ajax')==='1')wp_send_json(['ok'=>true]);
    cw_done(cw_app_url('alerts'),'read');
}

/* Team */
function cw_do_invite(){
    if(!cw_need('team.manage','invite'))return;
    $org=cw_org();
    $email=sanitize_email(cw_post('invite_email'));
    $role=cw_post('role');
    if(!is_email($email))return cw_fail('invite','Enter a valid email.');
    if(!isset(CW_ROLES[$role]))return cw_fail('invite','Choose a role.');
    if($role==='owner' && cw_role()!=='owner')return cw_fail('invite','Only an owner can invite another owner.');
    $u=get_user_by('email',$email);
    if($u && cw_org($u->ID)===$org)return cw_fail('invite','They are already on the team.');
    if($u && cw_org($u->ID))return cw_fail('invite','That person already belongs to another workspace.');
    foreach(cw_pending_invites($org) as $inv)if(strcasecmp($inv['email'],$email)===0)return cw_fail('invite','An invite to that address is already waiting.');
    $max=(int)cw_limit($org,'seats');
    if($max && cw_seats_used($org)>=$max)return cw_fail('invite','Your plan includes '.$max.' teammates, counting pending invites. Upgrade in Billing to add more.');
    $token=cw_token(24);
    $all=cw_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    cw_set($org,'invites',$all);
    update_option('cw_invite_'.$token,$org,false);
    cw_mail($email,wp_get_current_user()->display_name.' invited you to Chimewell','Join '.cw_name($org).' on Chimewell as '.CW_ROLES[$role][0].' to read and act on customer feedback.',cw_url('signup',['invite'=>$token]),$org);
    cw_done(cw_app_url('team'),'invited');
}
function cw_do_invite_revoke(){
    if(!cw_need('team.manage','invite_revoke'))return;
    $org=cw_org();
    $all=cw_pending_invites($org);
    $t=cw_post('token');
    if(isset($all[$t])){unset($all[$t]);cw_set($org,'invites',$all);delete_option('cw_invite_'.$t);}
    cw_done(cw_app_url('team'),'revoked');
}
function cw_owner_count($org){ return count(array_filter(cw_members($org),fn($u)=>cw_role($u->ID)==='owner')); }
function cw_member_target($action){
    $uid=(int)cw_post('member');
    $org=cw_org();
    if(!$uid || cw_org($uid)!==$org){cw_fail($action,'That person isn\'t on this team.');return 0;}
    if(cw_role($uid)==='owner' && cw_role()!=='owner'){cw_fail($action,'Only an owner can change another owner.');return 0;}
    return $uid;
}
function cw_do_member_update(){
    if(!cw_need('team.manage','member_update'))return;
    $uid=cw_member_target('member_update');
    if(!$uid)return;
    $role=cw_post('role');
    if(!isset(CW_ROLES[$role]))return cw_fail('member_update','Choose a role.');
    if($role==='owner' && cw_role()!=='owner')return cw_fail('member_update','Only an owner can make someone an owner.');
    if(cw_role($uid)==='owner' && $role!=='owner' && cw_owner_count(cw_org())<2)return cw_fail('member_update','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'cw_role',$role);
    cw_done(cw_app_url('team'),'member');
}
function cw_do_member_remove(){
    if(!cw_need('team.manage','member_remove'))return;
    global $wpdb;
    $uid=cw_member_target('member_remove');
    if(!$uid)return;
    $org=cw_org();
    if(cw_role($uid)==='owner' && cw_owner_count($org)<2)return cw_fail('member_remove','A workspace needs at least one owner.');
    if($uid===get_current_user_id())return cw_fail('member_remove','You can\'t remove yourself. Ask another admin.');
    foreach(['cw_org','cw_role','cw_seen_alert','cw_mute'] as $k)delete_user_meta($uid,$k);
    $wpdb->update(cw_table(),['assignee'=>0],['org'=>$org,'assignee'=>$uid]);
    cw_done(cw_app_url('team'),'removed');
}
function cw_do_profile_save(){
    $uid=get_current_user_id();
    $name=cw_post('your_name');
    $email=sanitize_email(cw_post('email'));
    if(mb_strlen($name)<2)return cw_fail('profile_save','Enter your name.');
    if(!is_email($email))return cw_fail('profile_save','Enter a valid email.');
    $other=email_exists($email);
    if($other && (int)$other!==$uid)return cw_fail('profile_save','That email belongs to another account.');
    $data=['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' '),'user_email'=>$email];
    $new=isset($_POST['new_pass']) && is_string($_POST['new_pass'])?wp_unslash($_POST['new_pass']):'';
    if($new!==''){
        $cur=isset($_POST['current_pass']) && is_string($_POST['current_pass'])?wp_unslash($_POST['current_pass']):'';
        if(!wp_check_password($cur,wp_get_current_user()->user_pass,$uid))return cw_fail('profile_save','Your current password is wrong.');
        if(!cw_password_ok($new))return cw_fail('profile_save','Use a new password of at least 10 characters.');
        $data['user_pass']=$new;
    }
    $r=wp_update_user($data);
    if(is_wp_error($r))return cw_fail('profile_save',$r->get_error_message());
    update_user_meta($uid,'cw_mute',cw_post('mute')==='1'?1:0);
    if($new!==''){wp_set_current_user($uid);wp_set_auth_cookie($uid,true);}
    cw_done(cw_app_url('profile'),'profile');
}
function cw_do_settings_save(){
    if(!cw_need('settings.edit','settings_save'))return;
    $org=cw_org();
    $name=cw_post('company');
    $industry=cw_post('industry');
    if(mb_strlen($name)<2)return cw_fail('settings_save','Enter the business name.');
    if(!isset(CW_INDUSTRIES[$industry]))return cw_fail('settings_save','Choose an industry.');
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($name)]);
    cw_set($org,'industry',$industry);
    cw_set($org,'locations',cw_lines(cw_post_text('locations'),30));
    cw_set($org,'reply_sign',mb_substr(cw_post('reply_sign'),0,120));
    if(cw_limit($org,'branding'))cw_set($org,'color',sanitize_hex_color(cw_post('color'))?:'#0F6E6A');
    cw_done(cw_app_url('settings'),'settings');
}

/* Billing */
function cw_do_plan_change(){
    if(!cw_need('billing.manage','plan_change'))return;
    $org=cw_org();
    $plan=cw_post('plan');$cycle=cw_post('cycle')==='year'?'year':'month';
    if(!isset(CW_PLANS[$plan]))return cw_fail('plan_change','Choose a plan.');
    $p=CW_PLANS[$plan];
    if($p['seats'] && count(cw_members($org))>$p['seats'])return cw_fail('plan_change',$p['name'].' includes '.$p['seats'].' teammates and you have '.count(cw_members($org)).'. Remove some first.');
    if($p['surveys'] && cw_survey_count($org)>$p['surveys'])return cw_fail('plan_change',$p['name'].' includes '.$p['surveys'].' survey link. Delete the others first.');
    if($p['rules'] && count(cw_rules($org))>$p['rules'])return cw_fail('plan_change',$p['name'].' includes '.$p['rules'].' alert rules. Delete some first.');
    $url=cw_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    cw_alert($org,'billing','The workspace moved to '.$p['name'].($plan==='starter'?'':' ('.($cycle==='year'?'yearly':'monthly').')').'.','billing');
    cw_done(cw_app_url('billing'),'plan');
}
function cw_do_plan_cancel(){
    if(!cw_need('billing.manage','plan_cancel'))return;
    $org=cw_org();
    if(cw_meta($org,'status')!=='active')return cw_fail('plan_cancel','There is no paid plan to cancel.');
    cw_set($org,'cancel_at',cw_meta($org,'period_end'));
    cw_done(cw_app_url('billing'),'cancelled_plan');
}
function cw_do_plan_resume(){
    if(!cw_need('billing.manage','plan_resume'))return;
    delete_post_meta(cw_org(),'_cw_cancel_at');
    cw_done(cw_app_url('billing'),'resumed');
}

/* Demo booking (public) */
function cw_do_demo_book(){
    if(cw_post('website')!=='')return cw_fail('demo_book','Booking could not be completed.');
    $name=cw_post('your_name');$email=sanitize_email(cw_post('work_email'));$company=cw_post('company');
    $date=cw_post('demo_day');$time=cw_post('slot');
    if(mb_strlen($name)<2)return cw_fail('demo_book','Enter your name.');
    if(!is_email($email))return cw_fail('demo_book','Enter a valid work email.');
    if(mb_strlen($company)<2)return cw_fail('demo_book','Enter your business name.');
    if(!cw_demo_ok($date,$time))return cw_fail('demo_book','Pick one of the open times.');
    $id=wp_insert_post(['post_type'=>'cw_demo','post_status'=>'private','post_title'=>wp_slash($name.' – '.$company)]);
    if(!$id || is_wp_error($id))return cw_fail('demo_book','The booking could not be saved. Try again.');
    if(!cw_claim(cw_demo_key($date,$time),$id)){
        wp_delete_post($id,true);
        return cw_fail('demo_book','Someone just booked that time. Pick another.');
    }
    foreach(['date'=>$date,'time'=>$time,'email'=>$email,'company'=>$company,'size'=>cw_post('size'),'industry'=>cw_post('industry'),'notes'=>mb_substr(cw_post_text('notes'),0,1000)] as $k=>$v)cw_set($id,$k,$v);
    $when=cw_date_label($date,'l, F j').' at '.cw_time_label($time);
    $confirmed=cw_mail($email,'Your Chimewell demo on '.$when,"Hi $name,\n\nYou're booked for a 25-minute Chimewell walkthrough on $when (".wp_timezone_string()." time). We'll send the meeting link the day before. Bring a few real customer comments if you can; we'll tag them live.");
    cw_set($id,'confirmation_mail',$confirmed?'sent':'failed');
    cw_mail(get_option('admin_email'),'New demo: '.$company,"$name ($email) booked $when.\n".cw_post_text('notes'));
    wp_safe_redirect(add_query_arg(['booked'=>$date.'_'.str_replace(':','',$time)],cw_url('book-a-demo')));
    exit;
}

/* CSV export of feedback, filtered like the list. */
function cw_csv_cell($v){
    $v=(string)$v;
    // A leading =, +, - or @ would run as a formula in spreadsheet apps.
    return preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function cw_export(){
    if(!cw_can('reports.export'))wp_die('Your role can\'t export.','Not allowed',403);
    $org=cw_org();
    if(!cw_limit($org,'csv'))wp_die('CSV export is on Growth and Scale.','Upgrade to export',403);
    if(!wp_verify_nonce(cw_query('_wpnonce'),'cw_export'))wp_die('This link expired. Go back and try again.','Expired',403);
    $f=cw_list_filters();
    $topics=cw_topics($org);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="chimewell-feedback-'.cw_today().'.csv"');
    $out=fopen('php://output','w');
    fwrite($out,"\xEF\xBB\xBF");
    fputcsv($out,['id','date','kind','score','segment','sentiment','topics','channel','location','status','assignee','customer','email','comment','reply'],',','"','');
    $offset=0;
    do{
        $rows=cw_feedback($org,$f,500,$offset);
        foreach($rows as $r){
            $a=$r->assignee?get_userdata((int)$r->assignee):null;
            fputcsv($out,array_map('cw_csv_cell',[$r->id,$r->created,$r->kind,$r->score,cw_segment($r),['-1'=>'negative','0'=>'neutral','1'=>'positive'][(string)$r->sentiment],
                implode('; ',array_map(fn($k)=>$topics[$k]['name']??$k,cw_row_topics($r))),$r->channel,$r->location,$r->status,$a?$a->display_name:'',$r->cust_name,$r->cust_email,$r->comment,$r->reply]),',','"','');
        }
        $offset+=500;
    }while(count($rows)===500);
    fclose($out);
    exit;
}
// Feedback list filters from the query string, shared by the list, the board and the export.
function cw_list_filters(){
    $f=[];
    foreach(['status','sentiment','topic','channel','kind','assignee','q','from','to','location','segment'] as $k){
        $v=cw_query($k);
        if($v!=='')$f[$k]=$v;
    }
    if(($f['assignee']??'')==='me')$f['assignee']=(string)get_current_user_id();
    return $f;
}
