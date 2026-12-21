<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with dw_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['dw_form'] so the page re-renders with what was typed. */

function dw_fail($action,$message){
    $GLOBALS['dw_form']=['action'=>$action,'error'=>$message];
    return null;
}
function dw_error($action){
    $f=$GLOBALS['dw_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function dw_old($key,$default=''){
    return isset($GLOBALS['dw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function dw_old_text($key,$default=''){
    return isset($GLOBALS['dw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function dw_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

const DW_PUBLIC_ACTIONS=['signup','login','demo_book'];
add_action('template_redirect',function(){
    if(get_query_var('dw_app') && !is_user_logged_in()){
        wp_safe_redirect(dw_url('login',['next'=>dw_app_url(get_query_var('dw_app')==='dashboard'?'':get_query_var('dw_app'),(int)get_query_var('dw_id'))]));
        exit;
    }
    if(is_user_logged_in() && dw_org()){
        if(get_query_var('dw_app')==='export')dw_export();
        if(get_query_var('dw_app')==='file')dw_app_file();
    }
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['dw_action']))return;
    $action=dw_post('dw_action');
    if(!wp_verify_nonce($_POST['dw_nonce']??'','dw_form'))return dw_fail($action,'This form expired. Reload the page and try again.');
    if(in_array($action,DW_PUBLIC_ACTIONS,true)){
        $fn='dw_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return dw_fail($action,'Log in to continue.');
    if($action==='org_create')return dw_do_org_create();
    if($action==='invite_accept')return dw_do_invite_accept();
    if(!dw_org())return dw_fail($action,'You are not part of a workspace yet.');
    $fn='dw_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn))return $fn();
    return dw_fail($action,'Unknown action.');
},5);
// An upload larger than post_max_size empties $_POST entirely. Catch it so the page can say what happened.
add_action('template_redirect',function(){
    if($_SERVER['REQUEST_METHOD']==='POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH']??0)>0){
        dw_fail('record_save','That file is larger than '.dw_size_label(dw_upload_limit()).'. Save it as a smaller PDF or photo and try again.');
    }
},4);

/* Authentication */
function dw_password_ok($pass){ return strlen($pass)>=10; }
function dw_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('dw_invite_'.$token);
    $inv=$org?(dw_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function dw_join($uid,$invite,$token){
    update_user_meta($uid,'dw_org',$invite['org']);
    update_user_meta($uid,'dw_role',$invite['role']);
    $person=!empty($invite['person'])?dw_get('person',(int)$invite['person'],$invite['org']):null;
    if($person && !dw_meta($person,'user')){
        dw_set($person,'user',$uid);
        update_user_meta($uid,'dw_person',$person->ID);
    }
    $all=dw_pending_invites($invite['org']);
    unset($all[$token]);
    dw_set($invite['org'],'invites',$all);
    delete_option('dw_invite_'.$token);
    $u=get_userdata($uid);
    dw_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.DW_ROLES[$invite['role']][0].'.','admins');
}
function dw_do_signup(){
    if(dw_post('website')!=='')return dw_fail('signup','Sign-up could not be completed.');
    $name=dw_post('your_name');
    $email=sanitize_email(dw_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=dw_post('invite');
    $invite=dw_find_invite($token);
    if(mb_strlen($name)<2)return dw_fail('signup','Enter your name.');
    if(!is_email($email))return dw_fail('signup','Enter a valid work email.');
    if(email_exists($email))return dw_fail('signup','That email already has an account. Log in instead.');
    if(!dw_password_ok($pass))return dw_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return dw_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=dw_post('company');
        if(mb_strlen($company)<2)return dw_fail('signup','Enter your business name.');
        if(!isset(DW_SIZES[dw_post('team_size')]))return dw_fail('signup','Choose your team size.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'dw_member']);
    if(is_wp_error($uid))return dw_fail('signup',$uid->get_error_message());
    if($invite)dw_join($uid,$invite,$token);
    else{
        $org=dw_create_org($company,$uid,dw_post('team_size'));
        if(dw_post('plan')==='business')dw_set($org,'plan','business'); // Business sign-ups trial the plan they picked.
    }
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    dw_done(dw_app_url(),$invite?'joined':'welcome');
}
function dw_do_login(){
    $email=dw_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return dw_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,dw_app_url()):dw_app_url();
    if(user_can($signed,'manage_options') && !dw_org($signed->ID))$next=admin_url('admin.php?page=drillwren');
    wp_safe_redirect($next);
    exit;
}
function dw_do_org_create(){
    if(dw_org())return dw_fail('org_create','You already belong to a workspace.');
    $company=dw_post('company');
    if(mb_strlen($company)<2)return dw_fail('org_create','Enter your business name.');
    dw_create_org($company,get_current_user_id(),isset(DW_SIZES[dw_post('team_size')])?dw_post('team_size'):'1-10');
    dw_done(dw_app_url(),'welcome');
}
function dw_do_invite_accept(){
    $token=dw_post('invite');
    $invite=dw_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return dw_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(dw_org())return dw_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return dw_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    dw_join($u->ID,$invite,$token);
    dw_done(dw_app_url(),'joined');
}

/* People */
function dw_person_for_action($level='view',$field='person_id'){
    $p=dw_get('person',(int)dw_post($field));
    return $p && dw_can_person($p,$level)?$p:null;
}
// Who may be named manager of a person: anyone with a staff role.
function dw_valid_manager($uid,$org){ return $uid && dw_is_member_of($uid,$org) && dw_is_staff($uid); }
function dw_do_person_save(){
    $org=dw_org();
    $uid=get_current_user_id();
    $id=(int)dw_post('person_id');
    $p=$id?dw_get('person',$id):null;
    if($id && (!$p || !dw_can_person($p,'edit')))return dw_fail('person_save','You can\'t edit this person.');
    if(!$id){
        if(!dw_can('people.edit') && !dw_can('people.edit_team'))return dw_fail('person_save','Your role can\'t add people.');
        if(!dw_people_room($org))return dw_fail('person_save',DW_PLANS[dw_plan($org)]['name'].' tracks '.dw_limit($org,'people').' people. Upgrade, or mark leavers as left.');
    }
    $name=dw_post('person_name');
    $email=sanitize_email(dw_post('person_email'));
    $pos=dw_post('position');
    $site=dw_post('site');
    $start=dw_post('start_date');
    $mgr=(int)dw_post('manager');
    if(mb_strlen($name)<2)return dw_fail('person_save','Enter the person\'s full name.');
    if(dw_post('person_email')!=='' && !is_email($email))return dw_fail('person_save','That email doesn\'t look right.');
    if(!in_array($pos,dw_positions($org),true))return dw_fail('person_save','Choose a position. Add positions in Settings.');
    if(!in_array($site,dw_sites($org),true))return dw_fail('person_save','Choose a site.');
    if($start!=='' && !dw_date($start))return dw_fail('person_save','The start date isn\'t a real date.');
    if(!dw_can('people.edit'))$mgr=$uid; // managers only add to their own team
    if($mgr && !dw_valid_manager($mgr,$org))return dw_fail('person_save','The manager must be a teammate with a staff login.');
    foreach(dw_people($org,false) as $x)if($x->ID!==$id && $email!=='' && strcasecmp((string)dw_meta($x,'email'),$email)===0)return dw_fail('person_save','Someone on the roster already has '.$email.'.');
    $fields=['email'=>$email,'position'=>$pos,'site'=>$site,'start'=>$start?:dw_today(),'manager'=>$mgr,'empno'=>mb_substr(dw_post('empno'),0,20),'phone'=>mb_substr(dw_post('phone'),0,30)];
    if($p){
        $was=(string)dw_meta($p,'position');
        wp_update_post(['ID'=>$p->ID,'post_title'=>wp_slash($name)]);
        foreach($fields as $k=>$v)dw_set($p,$k,$v);
        dw_history($p,'Details updated'.($was!==$pos?'. Position changed from '.$was.' to '.$pos:''),$uid);
    }else{
        $id=dw_insert('person',$org,$name,$fields);
        if(!$id)return dw_fail('person_save','The person couldn\'t be saved. Try again.');
        $p=get_post($id);
        dw_history($p,'Added to the roster',$uid);
        $need=count(dw_requirements_for($p));
        if($need)dw_alert($org,'newhire',$name.' joined as '.$pos.' at '.$site.' and needs '.$need.' course'.($need===1?'':'s').'.','p:'.$p->ID,['person'=>$p->ID]);
    }
    dw_done(dw_app_url('person',$p->ID),$id===(int)dw_post('person_id')?'person_saved':'person_added');
}
// Paste a roster: one person per line as "Name, email, position, site, start date". Unknown positions and sites are refused.
function dw_do_person_import(){
    $org=dw_org();
    if(!dw_can('people.edit'))return dw_fail('person_import','Your role can\'t import people.');
    $lines=array_filter(array_map('trim',preg_split('/\R/',dw_post_text('roster'))));
    if(!$lines)return dw_fail('person_import','Paste at least one line.');
    if(count($lines)>200)return dw_fail('person_import','Import 200 people or fewer at a time.');
    if(count($lines)>dw_people_room($org))return dw_fail('person_import','That\'s '.count($lines).' people, and your plan has room for '.dw_people_room($org).' more.');
    $rows=[];$emails=[];
    foreach(dw_people($org,false) as $x)if(dw_meta($x,'email'))$emails[strtolower((string)dw_meta($x,'email'))]=1;
    $posmap=array_combine(array_map('strtolower',dw_positions($org)),dw_positions($org));
    $sitemap=array_combine(array_map('strtolower',dw_sites($org)),dw_sites($org));
    foreach(array_values($lines) as $i=>$line){
        $c=array_map('trim',str_getcsv($line,',','"',''));
        $n=$i+1;
        $name=sanitize_text_field($c[0]??'');
        $email=sanitize_email($c[1]??'');
        $pos=$posmap[strtolower($c[2]??'')]??null;
        $site=($c[3]??'')===''?dw_sites($org)[0]:($sitemap[strtolower($c[3])]??null);
        $start=trim($c[4]??'');
        if(mb_strlen($name)<2)return dw_fail('person_import','Line '.$n.' needs a name.');
        if(($c[1]??'')!=='' && !is_email($email))return dw_fail('person_import','Line '.$n.': "'.$c[1].'" isn\'t an email.');
        if($email && isset($emails[strtolower($email)]))return dw_fail('person_import','Line '.$n.': '.$email.' is already on the roster or listed twice.');
        if(!$pos)return dw_fail('person_import','Line '.$n.': "'.($c[2]??'').'" isn\'t one of your positions ('.implode(', ',dw_positions($org)).').');
        if(!$site)return dw_fail('person_import','Line '.$n.': "'.$c[3].'" isn\'t one of your sites.');
        if($start!=='' && !dw_date($start))return dw_fail('person_import','Line '.$n.': write the start date as YYYY-MM-DD.');
        if($email)$emails[strtolower($email)]=1;
        $rows[]=[$name,$email,$pos,$site,$start?:dw_today()];
    }
    foreach($rows as [$name,$email,$pos,$site,$start]){
        $id=dw_insert('person',$org,$name,['email'=>$email,'position'=>$pos,'site'=>$site,'start'=>$start,'manager'=>(int)dw_post('manager') && dw_valid_manager((int)dw_post('manager'),$org)?(int)dw_post('manager'):0]);
        dw_history($id,'Imported from a pasted roster',get_current_user_id());
    }
    dw_alert($org,'team',wp_get_current_user()->display_name.' imported '.count($rows).' people.','admins');
    dw_done(dw_app_url('people'),'imported');
}
function dw_do_person_leave(){
    $p=dw_person_for_action('edit');
    if(!$p)return dw_fail('person_status','You can\'t change this person.');
    $left=!dw_meta($p,'left');
    if(!$left && !dw_people_room(dw_org()))return dw_fail('person_status','Your plan has no room to bring this person back. Upgrade first.');
    if($left){
        dw_set($p,'left',dw_today());
        foreach(dw_sessions(dw_org(),true) as $s)dw_unbook($s,$p);
        dw_unset($p,'token');
    }else dw_unset($p,'left');
    dw_history($p,$left?'Marked as left. Their records are kept':'Back on the active roster',get_current_user_id());
    dw_done(dw_app_url('person',$p->ID),$left?'person_left':'person_back');
}
function dw_do_person_delete(){
    $p=dw_person_for_action('edit');
    if(!$p || !dw_can('people.edit'))return dw_fail('person_status','Only owners and compliance admins delete people.');
    if(strcasecmp(trim(dw_post('confirm_name')),dw_name($p->ID))!==0)return dw_fail('person_status','Type the person\'s name to confirm. Deleting removes every record and certificate.');
    $u=(int)dw_meta($p,'user');
    if($u && dw_is_staff($u))return dw_fail('person_status','This person has a staff login. Remove the login from Team first, or mark them as left.');
    wp_delete_post($p->ID,true);
    dw_done(dw_app_url('people'),'person_deleted');
}
// The training passport: a private link that shows a person's in-date training to a client or inspector, without an account.
function dw_do_person_passport(){
    $p=dw_person_for_action('add');
    $org=dw_org();
    if(!$p || !dw_can_person($p,'view'))return dw_fail('person_passport','You can\'t share this person\'s training.');
    if(!dw_limit($org,'passport'))return dw_fail('person_passport','Training passports are on the Team and Business plans.');
    $do=dw_post('do');
    if($do==='off'){
        dw_unset($p,'token');
        dw_history($p,'Passport link turned off',get_current_user_id());
        dw_done(dw_app_url('person',$p->ID),'pass_off');
    }
    dw_set($p,'token',dw_token(32));
    dw_history($p,$do==='relink'?'Passport link replaced. The old link no longer works':'Passport link turned on',get_current_user_id());
    dw_done(dw_app_url('person',$p->ID).'#passport',$do==='relink'?'pass_relink':'pass_on');
}
function dw_passport_person($token=null){
    $token??=(string)get_query_var('dw_pass');
    if(!preg_match('/^[A-Za-z0-9]{32}$/',$token))return null;
    $found=get_posts(['post_type'=>'dw_person','post_status'=>'private','numberposts'=>1,'meta_query'=>[['key'=>'_dw_token','value'=>$token]]]);
    $p=$found[0]??null;
    if(!$p || !hash_equals((string)dw_meta($p,'token'),$token) || dw_meta($p,'left'))return null;
    return dw_limit((int)dw_meta($p,'org'),'passport')?$p:null;
}
// Gives a roster entry its own employee login, by email invite.
function dw_do_person_invite(){
    $p=dw_person_for_action('edit');
    $org=dw_org();
    if(!$p)return dw_fail('person_invite','You can\'t invite this person.');
    if(!dw_limit($org,'self'))return dw_fail('person_invite','Employee logins are on the Team and Business plans.');
    if(dw_meta($p,'user'))return dw_fail('person_invite','This person already has a login.');
    $email=(string)dw_meta($p,'email');
    if(!is_email($email))return dw_fail('person_invite','Add an email to this person first.');
    $r=dw_create_invite($org,$email,'employee',$p->ID);
    if($r)return dw_fail('person_invite',$r);
    dw_history($p,'Invited to log in as an employee',get_current_user_id());
    dw_done(dw_app_url('person',$p->ID),'invited');
}

/* Training records */
function dw_do_record_save(){
    $org=dw_org();
    $uid=get_current_user_id();
    $p=dw_person_for_action('add');
    if(!$p)return dw_fail('record_save','You can\'t record training for this person.');
    if(dw_meta($p,'left'))return dw_fail('record_save','This person has left. Bring them back to record training.');
    $c=dw_get('course',(int)dw_post('course_id'));
    if(!$c)return dw_fail('record_save','Choose a course.');
    $done=dw_post('done_date');
    if(!dw_date($done))return dw_fail('record_save','Enter the date the training was completed.');
    if($done>dw_today())return dw_fail('record_save','The completion date can\'t be in the future.');
    $exp=dw_post('expires_date');
    if($exp===''){$exp=dw_expiry_for($c,$done);}
    elseif(!dw_date($exp))return dw_fail('record_save','The expiry date isn\'t a real date.');
    elseif($exp<=$done)return dw_fail('record_save','The expiry date has to be after the completion date.');
    if(dw_post('no_expiry')==='1')$exp='';
    $verify=dw_can_person($p,'verify');
    $need_file=dw_meta($c,'evidence')==='cert' && !$verify;
    $file=dw_store_upload('cert_file',$org,$p->ID);
    if(is_string($file))return dw_fail('record_save',$file);
    if($need_file && !$file)return dw_fail('record_save','Attach the certificate so your manager can check it.');
    $meta=['person'=>$p->ID,'course'=>$c->ID,'done'=>$done,'expires'=>$exp,'provider'=>mb_substr(dw_post('provider'),0,80),'certno'=>mb_substr(dw_post('cert_no'),0,40),'note'=>mb_substr(dw_post_text('record_note'),0,600),'by'=>$uid,'source'=>'upload','state'=>$verify?'verified':'pending'];
    if($file)$meta['file']=$file;
    if($verify){$meta['verified_by']=$uid;$meta['verified_at']=current_time('mysql');}
    $id=dw_insert('record',$org,dw_name($c->ID).' for '.dw_name($p->ID),$meta);
    if(!$id){if($file)dw_delete_file($file['file']);return dw_fail('record_save','The record couldn\'t be saved. Try again.');}
    $who=wp_get_current_user()->display_name;
    dw_history($id,$verify?'Recorded and accepted by '.$who:'Uploaded by '.$who.' for a manager to check',$uid,$verify?'verified':'submitted');
    dw_history($p,dw_name($c->ID).' completed '.dw_date_label($done).($exp?', valid to '.dw_date_label($exp):'').($verify?'':'. Waiting for a check'),$uid,$verify?'verified':'submitted');
    if(!$verify){
        dw_alert($org,'submitted',$who.' uploaded '.dw_name($c->ID).' for '.dw_name($p->ID).'. It needs checking.','p:'.$p->ID,['person'=>$p->ID,'record'=>$id]);
        $mgr=(int)dw_meta($p,'manager');
        if($mgr && $mgr!==$uid)dw_mail_user($mgr,'Check '.dw_name($c->ID).' for '.dw_name($p->ID),$who.' uploaded a certificate for '.dw_name($c->ID).'. Accept it or send it back.',dw_app_url('review'),$org);
    }
    $back=dw_post('back')==='me'?dw_app_url():dw_app_url('person',$p->ID).'#training';
    dw_done($back,$verify?'recorded':'uploaded');
}
function dw_record_for_action(){
    $r=dw_get('record',(int)dw_post('record_id'));
    $p=$r?get_post((int)dw_meta($r,'person')):null;
    return $r && $p && dw_can_person($p,'view')?[$r,$p]:[null,null];
}
function dw_do_record_verify(){
    [$r,$p]=dw_record_for_action();
    $uid=get_current_user_id();
    if(!$r || !dw_can_person($p,'verify'))return dw_fail('record_review','You can\'t check this certificate.');
    if(dw_meta($r,'state')!=='pending')return dw_fail('record_review','This record was already checked.');
    $exp=dw_post('expires_date');
    if($exp!==''){
        if(!dw_date($exp) || $exp<=(string)dw_meta($r,'done'))return dw_fail('record_review','The corrected expiry date must be after the completion date.');
        if($exp!==(string)dw_meta($r,'expires'))dw_history($r,'Expiry corrected from '.(dw_date_label(dw_meta($r,'expires'))?:'none').' to '.dw_date_label($exp),$uid);
        dw_set($r,'expires',$exp);
    }
    dw_set($r,'state','verified');
    dw_set($r,'verified_by',$uid);
    dw_set($r,'verified_at',current_time('mysql'));
    $who=wp_get_current_user()->display_name;
    dw_history($r,'Accepted by '.$who,$uid,'verified');
    dw_history($p,dw_name((int)dw_meta($r,'course')).' certificate accepted',$uid,'verified');
    dw_alert(dw_org(),'verified',$who.' accepted '.dw_record_label($r).'.','p:'.$p->ID,['person'=>$p->ID,'record'=>$r->ID]);
    $by=(int)dw_meta($r,'by');
    if($by && $by!==$uid)dw_mail_user($by,'Accepted: '.dw_name((int)dw_meta($r,'course')),$who.' accepted '.dw_record_label($r).'.',dw_app_url(),dw_org());
    dw_done(dw_post('back')==='person'?dw_app_url('person',$p->ID):dw_app_url('review'),'verified');
}
function dw_do_record_reject(){
    [$r,$p]=dw_record_for_action();
    $uid=get_current_user_id();
    if(!$r || !dw_can_person($p,'verify'))return dw_fail('record_review','You can\'t check this certificate.');
    if(dw_meta($r,'state')!=='pending')return dw_fail('record_review','This record was already checked.');
    $note=mb_substr(dw_post_text('reject_note'),0,400);
    if(mb_strlen(trim($note))<3)return dw_fail('record_review','Say what\'s wrong, such as "The certificate is for a different course".');
    dw_set($r,'state','rejected');
    dw_set($r,'reject_note',$note);
    dw_set($r,'verified_by',$uid);
    dw_set($r,'verified_at',current_time('mysql'));
    $who=wp_get_current_user()->display_name;
    dw_history($r,'Sent back by '.$who.': "'.$note.'"',$uid,'rejected');
    dw_history($p,dw_name((int)dw_meta($r,'course')).' certificate sent back: "'.$note.'"',$uid,'rejected');
    dw_alert(dw_org(),'rejected',$who.' sent back '.dw_record_label($r).': "'.$note.'"','p:'.$p->ID,['person'=>$p->ID,'record'=>$r->ID]);
    $by=(int)dw_meta($r,'by');
    if($by && $by!==$uid)dw_mail_user($by,'Sent back: '.dw_name((int)dw_meta($r,'course')),$who.' sent back '.dw_record_label($r).".\n\n\"".$note.'"',dw_app_url(),dw_org());
    dw_done(dw_post('back')==='person'?dw_app_url('person',$p->ID):dw_app_url('review'),'rejected');
}
function dw_do_record_delete(){
    [$r,$p]=dw_record_for_action();
    $uid=get_current_user_id();
    if(!$r)return dw_fail('record_review','This record no longer exists.');
    $mine=(int)dw_meta($r,'by')===$uid && dw_meta($r,'state')==='pending';
    if(!$mine && !dw_can('records.verify'))return dw_fail('record_review','Only owners and compliance admins delete accepted records.');
    dw_history($p,'Deleted the '.dw_name((int)dw_meta($r,'course')).' record from '.dw_date_label(dw_meta($r,'done')),$uid);
    wp_delete_post($r->ID,true);
    dw_done(dw_app_url('person',$p->ID).'#training','record_deleted');
}

/* Courses */
function dw_course_fields($org,&$err){
    $cat=dw_post('category');
    $renew=(int)dw_post('renew');
    $grace=(int)dw_post('grace');
    $delivery=dw_post('delivery');
    $applies=array_values(array_intersect(dw_post_list('applies'),dw_positions($org)));
    if(!in_array($cat,DW_CATEGORIES,true)){$err='Choose a category.';return [];}
    if($renew<0 || $renew>120){$err='Choose how often it must be renewed.';return [];}
    if($grace<0 || $grace>365){$err='New starters need between 0 and 365 days to complete it.';return [];}
    if(!isset(DW_DELIVERY[$delivery])){$err='Choose how the training is delivered.';return [];}
    if(dw_post('applies_all')!=='1' && !$applies){$err='Choose the positions that need this course, or "Everyone".';return [];}
    return ['category'=>$cat,'renew'=>$renew,'grace'=>$grace,'delivery'=>$delivery,'applies'=>dw_post('applies_all')==='1'?[]:$applies,
        'evidence'=>dw_post('evidence')==='cert'?'cert':'any','provider'=>mb_substr(dw_post('provider'),0,80),'hours'=>max(0,min(80,(float)dw_post('hours'))),'rule'=>mb_substr(dw_post_text('rule'),0,500),'code'=>strtoupper(mb_substr(preg_replace('/[^A-Za-z0-9]/','',dw_post('code')),0,5))];
}
function dw_do_course_save(){
    $org=dw_org();
    if(!dw_can('courses.edit'))return dw_fail('course_save','Your role can\'t change courses.');
    $id=(int)dw_post('course_id');
    $c=$id?dw_get('course',$id):null;
    if($id && !$c)return dw_fail('course_save','That course no longer exists.');
    if(!$id && !dw_course_room($org))return dw_fail('course_save','Starter includes '.dw_limit($org,'courses').' required courses. Upgrade for unlimited courses.');
    $title=dw_post('course_title');
    if(mb_strlen($title)<3)return dw_fail('course_save','Name the course, such as "Forklift operator".');
    foreach(dw_courses($org,false) as $x)if($x->ID!==$id && strcasecmp(dw_name($x->ID),$title)===0)return dw_fail('course_save','A course called '.$title.' already exists.');
    $err='';
    $f=dw_course_fields($org,$err);
    if($err)return dw_fail('course_save',$err);
    if(!$f['code'])$f['code']=strtoupper(mb_substr(preg_replace('/[^A-Za-z]/','',$title),0,3));
    if($c){
        $was=(int)dw_meta($c,'renew');
        wp_update_post(['ID'=>$c->ID,'post_title'=>wp_slash($title)]);
        foreach($f as $k=>$v)dw_set($c,$k,$v);
        dw_history($c,'Course updated'.($was!==$f['renew']?'. Renewal changed from '.strtolower(dw_renew_label($was)).' to '.strtolower(dw_renew_label($f['renew'])).'. Existing expiry dates are kept':''),get_current_user_id());
    }else{
        $id=dw_insert('course',$org,$title,$f);
        dw_history($id,'Course added',get_current_user_id());
    }
    dw_done(dw_app_url('course',$id),$c?'course_saved':'course_added');
}
function dw_do_course_library(){
    $org=dw_org();
    if(!dw_can('courses.edit'))return dw_fail('course_library','Your role can\'t add courses.');
    $keys=array_values(array_intersect(dw_post_list('library'),array_keys(DW_LIBRARY)));
    if(!$keys)return dw_fail('course_library','Tick at least one course.');
    $have=array_map(fn($x)=>strtolower(dw_name($x->ID)),dw_courses($org,false));
    $keys=array_values(array_filter($keys,fn($k)=>!in_array(strtolower(DW_LIBRARY[$k][0]),$have,true)));
    if(!$keys)return dw_fail('course_library','You already have those courses.');
    if(count($keys)>dw_course_room($org))return dw_fail('course_library','Your plan has room for '.dw_course_room($org).' more course'.(dw_course_room($org)===1?'':'s').'. Tick fewer, or upgrade.');
    foreach($keys as $k){
        [$title,$cat,$renew,$delivery,$grace,$rule]=DW_LIBRARY[$k];
        $id=dw_insert('course',$org,$title,['category'=>$cat,'renew'=>$renew,'delivery'=>$delivery,'grace'=>$grace,'rule'=>$rule,'applies'=>[],'evidence'=>'cert','code'=>strtoupper(substr(preg_replace('/[^A-Za-z]/','',$title),0,3)),'hours'=>0,'provider'=>'']);
        dw_history($id,'Added from the course library. Everyone needs it until you choose positions',get_current_user_id());
    }
    dw_done(dw_app_url('courses'),'library');
}
function dw_do_course_archive(){
    $c=dw_get('course',(int)dw_post('course_id'));
    $org=dw_org();
    if(!$c || !dw_can('courses.edit'))return dw_fail('course_save','You can\'t change this course.');
    $off=!dw_meta($c,'archived');
    if(!$off && !dw_course_room($org))return dw_fail('course_save','Your plan has no room for another course. Upgrade first.');
    if($off)dw_set($c,'archived',1);else dw_unset($c,'archived');
    dw_history($c,$off?'Archived. Nobody needs it now, and its records are kept':'Restored',get_current_user_id());
    dw_done(dw_app_url('course',$c->ID),$off?'course_archived':'course_restored');
}

/* Sessions */
function dw_do_session_save(){
    $org=dw_org();
    if(!dw_can('sessions.edit'))return dw_fail('session_save','Your role can\'t schedule sessions.');
    if(!dw_limit($org,'sessions'))return dw_fail('session_save','Training sessions are on the Team and Business plans.');
    $id=(int)dw_post('session_id');
    $s=$id?dw_get('session',$id):null;
    if($id && (!$s || dw_session_state($s)!=='open'))return dw_fail('session_save','Only an upcoming session can be edited.');
    $c=dw_get('course',(int)dw_post('course_id'));
    $date=dw_post('session_date');$time=dw_post('session_time');
    $mins=(int)dw_post('minutes');$seats=(int)dw_post('seats');
    $loc=mb_substr(dw_post('location'),0,120);
    if(!$c)return dw_fail('session_save','Choose the course this session covers.');
    if(!dw_date($date) || $date<dw_today())return dw_fail('session_save','Pick a date from today on.');
    if(!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$time))return dw_fail('session_save','Pick a start time.');
    if($date===dw_today() && $time<=dw_now()->format('H:i'))return dw_fail('session_save','That time has already passed today.');
    if($mins<15 || $mins>720)return dw_fail('session_save','Sessions run from 15 minutes to 12 hours.');
    if($seats<1 || $seats>100)return dw_fail('session_save','Offer between 1 and 100 seats.');
    if(mb_strlen($loc)<2)return dw_fail('session_save','Say where it happens, such as "Break room, Main site" or a video link.');
    if($s && $seats<count(dw_bookings($s)))return dw_fail('session_save',count(dw_bookings($s)).' people are booked. Keep at least that many seats.');
    $title=dw_name($c->ID).', '.dw_date_label($date,'M j');
    $fields=['course'=>$c->ID,'date'=>$date,'time'=>$time,'minutes'=>$mins,'seats'=>$seats,'location'=>$loc,'trainer'=>mb_substr(dw_post('trainer'),0,80),'details'=>mb_substr(dw_post_text('details'),0,600),'state'=>'open'];
    if($s){
        $moved=dw_meta($s,'date')!==$date || dw_meta($s,'time')!==$time;
        // Seats above the new count are given back before the count shrinks. Bookings sit in the lowest seats, so compact them first.
        $booked=dw_bookings($s);
        if($booked){foreach(array_keys($booked) as $n)delete_option(dw_seat_key($s,$n));$k=1;foreach($booked as $pid)dw_claim(dw_seat_key($s,$k++),$pid);}
        wp_update_post(['ID'=>$s->ID,'post_title'=>wp_slash($title)]);
        foreach($fields as $k=>$v)dw_set($s,$k,$v);
        if($moved){
            dw_unset($s,'reminded');
            foreach(dw_booked_people($s) as $pid){$p=dw_get('person',$pid);if($p){dw_alert($org,'session',dw_name($c->ID).' moved to '.dw_date_label($date,'l, M j').' at '.dw_time_label($time).'.','p:'.$pid,['session'=>$s->ID,'person'=>$pid]);dw_mail_person($p,'Moved: '.dw_name($c->ID),dw_name($c->ID).' has moved to '.dw_date_label($date,'l, F j').' at '.dw_time_label($time).', '.$loc.'.');}}
        }
        dw_history($s,'Session updated',get_current_user_id());
    }else{
        $id=dw_insert('session',$org,$title,$fields);
        dw_history($id,'Scheduled by '.wp_get_current_user()->display_name,get_current_user_id());
        dw_alert($org,'session',dw_name($c->ID).' scheduled for '.dw_date_label($date,'l, M j').' at '.dw_time_label($time).', '.$seats.' seats.','admins',['session'=>$id]);
    }
    dw_done(dw_app_url('session',$id),$s?'session_saved':'session_added');
}
function dw_session_for_action(){
    $s=dw_get('session',(int)dw_post('session_id'));
    return $s && dw_limit(dw_org(),'sessions')?$s:null;
}
function dw_do_session_book(){
    $s=dw_session_for_action();
    $p=dw_person_for_action('book');
    if(!$s || dw_session_state($s)!=='open')return dw_fail('session_book','This session is no longer taking bookings.');
    if(!$p)return dw_fail('session_book','You can\'t book this person.');
    if(dw_meta($p,'left'))return dw_fail('session_book','This person has left.');
    $c=get_post((int)dw_meta($s,'course'));
    if(!$c || !dw_course_applies($c,$p))return dw_fail('session_book',dw_name($p->ID).'\'s position doesn\'t need this course.');
    $r=dw_book($s,$p);
    if($r==='already')return dw_fail('session_book',dw_name($p->ID).' is already booked.');
    if($r==='full')return dw_fail('session_book','Every seat is taken. Ask for another session.');
    $who=wp_get_current_user()->display_name;
    dw_history($s,dw_name($p->ID).' booked by '.$who,get_current_user_id(),'booked');
    dw_history($p,'Booked on '.dw_name($s->ID),get_current_user_id(),'booked');
    dw_alert(dw_org(),'booked',dw_name($p->ID).' is booked on '.dw_name($s->ID).'.','p:'.$p->ID,['session'=>$s->ID,'person'=>$p->ID]);
    if((int)dw_meta($p,'user')!==get_current_user_id())dw_mail_person($p,'Booked: '.dw_name((int)dw_meta($s,'course')),dw_name($p->ID).' is booked on '.dw_name((int)dw_meta($s,'course')).', '.dw_date_label(dw_meta($s,'date'),'l, F j').' at '.dw_time_label(dw_meta($s,'time')).', '.dw_meta($s,'location').'.');
    $back=dw_post('back');
    dw_done($back==='me'?dw_app_url():($back==='person'?dw_app_url('person',$p->ID):dw_app_url('session',$s->ID)),'booked');
}
function dw_do_session_unbook(){
    $s=dw_session_for_action();
    $p=dw_person_for_action('book');
    if(!$s || dw_session_state($s)!=='open')return dw_fail('session_book','This session has already happened.');
    if(!$p || !in_array($p->ID,dw_booked_people($s),true))return dw_fail('session_book','That person isn\'t booked.');
    dw_unbook($s,$p);
    dw_history($s,dw_name($p->ID).'\'s seat released by '.wp_get_current_user()->display_name,get_current_user_id());
    dw_history($p,'Booking on '.dw_name($s->ID).' cancelled',get_current_user_id());
    $back=dw_post('back');
    dw_done($back==='me'?dw_app_url():dw_app_url('session',$s->ID),'unbooked');
}
// Taking attendance turns each attendee's seat into an accepted record, dated the session day.
function dw_do_session_complete(){
    $s=dw_session_for_action();
    $org=dw_org();
    $uid=get_current_user_id();
    if(!$s || !dw_can('sessions.edit'))return dw_fail('session_complete','You can\'t take attendance for this session.');
    if(in_array(dw_session_state($s),['done','cancelled'],true))return dw_fail('session_complete','Attendance was already taken.');
    if(dw_session_start($s)>dw_now())return dw_fail('session_complete','Take attendance once the session has started.');
    $booked=dw_booked_people($s);
    $came=array_values(array_intersect(array_map('intval',dw_post_list('attended')),$booked));
    $c=get_post((int)dw_meta($s,'course'));
    $done=(string)dw_meta($s,'date');
    $exp=dw_expiry_for($c,$done);
    foreach($came as $pid){
        $p=dw_get('person',$pid);
        if(!$p)continue;
        // The trainer marking attendance accepts the record, unless they're the attendee: then it waits for someone else.
        $self=(int)dw_meta($p,'user')===$uid;
        $id=dw_insert('record',$org,dw_name($c->ID).' for '.dw_name($pid),['person'=>$pid,'course'=>$c->ID,'done'=>$done,'expires'=>$exp,'provider'=>(string)dw_meta($s,'trainer'),'by'=>$uid,'source'=>'session','session'=>$s->ID,'state'=>$self?'pending':'verified']+($self?[]:['verified_by'=>$uid,'verified_at'=>current_time('mysql')]));
        dw_history($id,'Attended '.dw_name($s->ID).'. Marked by '.wp_get_current_user()->display_name,$uid,$self?'submitted':'verified');
        dw_history($p,'Attended '.dw_name($s->ID).($exp?', valid to '.dw_date_label($exp):''),$uid,'verified');
    }
    $missed=array_diff($booked,$came);
    foreach($missed as $pid)dw_history($pid,'Booked on '.dw_name($s->ID).' but didn\'t attend',$uid);
    dw_set($s,'state','done');
    dw_set($s,'attended',$came);
    dw_set($s,'missed',array_values($missed));
    dw_history($s,'Attendance taken: '.count($came).' of '.count($booked).' attended',$uid,'done');
    dw_alert($org,'completed',dw_name($s->ID).': '.count($came).' of '.count($booked).' attended and are now in date.','admins',['session'=>$s->ID]);
    dw_done(dw_app_url('session',$s->ID),'completed');
}
function dw_do_session_cancel(){
    $s=dw_session_for_action();
    if(!$s || !dw_can('sessions.edit') || dw_session_state($s)!=='open')return dw_fail('session_cancel','Only an upcoming session can be cancelled.');
    $note=mb_substr(dw_post_text('cancel_note'),0,300);
    if(dw_bookings($s) && mb_strlen(trim($note))<3)return dw_fail('session_cancel','Say why, so the people booked know. They see this note.');
    foreach(dw_booked_people($s) as $pid){
        $p=dw_get('person',$pid);
        if(!$p)continue;
        dw_alert(dw_org(),'cancelled',dw_name($s->ID).' is cancelled: "'.$note.'"','p:'.$pid,['session'=>$s->ID,'person'=>$pid]);
        dw_mail_person($p,'Cancelled: '.dw_name((int)dw_meta($s,'course')),dw_name($s->ID).' at '.dw_time_label(dw_meta($s,'time')).' is cancelled.'."\n\n\"".$note.'"');
        dw_unbook($s,$p);
    }
    dw_set($s,'state','cancelled');
    dw_set($s,'cancel_note',$note);
    dw_history($s,'Cancelled'.($note?': "'.$note.'"':''),get_current_user_id(),'cancelled');
    dw_done(dw_app_url('sessions'),'session_cancelled');
}

/* Team */
function dw_create_invite($org,$email,$role,$person=0){
    foreach(dw_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return 'That person already has a login here.';
    foreach(dw_pending_invites($org) as $i)if(strcasecmp($i['email'],$email)===0)return 'That person already has an invite.';
    if($role!=='employee' && dw_limit($org,'seats') && dw_seats_used($org)>=dw_limit($org,'seats'))return 'Your plan includes '.dw_limit($org,'seats').' staff logins, counting open invites. Upgrade to add more. Employee logins are free.';
    $existing=get_user_by('email',$email);
    if($existing && dw_org($existing->ID))return 'That email already belongs to another workspace.';
    $token=dw_token(24);
    $all=dw_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'person'=>(int)$person,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    dw_set($org,'invites',$all);
    update_option('dw_invite_'.$token,$org,false);
    $me=wp_get_current_user()->display_name;
    dw_mail($email,$me.' invited you to '.dw_name($org),$me.' invited you to '.dw_name($org).' on Drillwren as '.DW_ROLES[$role][0].'. '.($role==='employee'?'You\'ll see your training, when each certificate expires, and book sessions.':'Drillwren tracks who has done which training and warns you before anything expires.'),dw_url('signup',['invite'=>$token]),$org);
    return '';
}
function dw_do_team_invite(){
    $org=dw_org();
    if(!dw_can('team.manage'))return dw_fail('team_invite','Your role can\'t invite teammates.');
    $email=sanitize_email(dw_post('invite_email'));
    $role=dw_post('role');
    if(!is_email($email))return dw_fail('team_invite','Enter a valid email.');
    if(!isset(DW_ROLES[$role]) || $role==='employee')return dw_fail('team_invite','Choose a staff role. Invite employees from their page on the roster.');
    if($role==='owner' && dw_role()!=='owner')return dw_fail('team_invite','Only an owner can invite another owner.');
    $r=dw_create_invite($org,$email,$role);
    if($r)return dw_fail('team_invite',$r);
    dw_done(dw_app_url('team'),'invited');
}
function dw_do_invite_cancel(){
    $org=dw_org();
    if(!dw_can('team.manage'))return dw_fail('team_invite','Your role can\'t change invites.');
    $all=dw_pending_invites($org);
    $token=dw_post('token');
    if(isset($all[$token])){unset($all[$token]);dw_set($org,'invites',$all);delete_option('dw_invite_'.$token);}
    dw_done(dw_app_url('team'),'invite_cancelled');
}
function dw_owner_count($org){ return count(array_filter(dw_members($org),fn($m)=>dw_role($m->ID)==='owner')); }
function dw_do_member_role(){
    $org=dw_org();
    $uid=(int)dw_post('member');
    $role=dw_post('role');
    if(!dw_can('team.manage'))return dw_fail('team_role','Your role can\'t change roles.');
    if(!dw_is_member_of($uid,$org) || !isset(DW_ROLES[$role]))return dw_fail('team_role','Choose a teammate and a role.');
    if(dw_role()!=='owner' && ($role==='owner' || dw_role($uid)==='owner'))return dw_fail('team_role','Only an owner can change an owner\'s role or make someone an owner.');
    if(dw_role($uid)==='owner' && $role!=='owner' && dw_owner_count($org)<=1)return dw_fail('team_role','A workspace needs at least one owner. Make someone else an owner first.');
    if(dw_role($uid)==='employee' && $role!=='employee' && dw_limit($org,'seats') && dw_seats_used($org)>=dw_limit($org,'seats'))return dw_fail('team_role','A staff role uses a staff login, and all '.dw_limit($org,'seats').' are taken. Upgrade first.');
    if($role==='employee'){
        $team=dw_posts('person',$org,['fields'=>'ids','meta_query'=>[['key'=>'_dw_manager','value'=>$uid]]]);
        if($team)return dw_fail('team_role',dw_member_name($uid).' manages '.count($team).' people. Give them another manager first.');
        if(!dw_my_person($uid))return dw_fail('team_role','An employee login needs a roster entry. Add '.dw_member_name($uid).' to the roster and invite them from there.');
    }
    update_user_meta($uid,'dw_role',$role);
    dw_alert($org,'team','Your role is now '.DW_ROLES[$role][0].'.',(string)$uid);
    dw_done(dw_app_url('team'),'role');
}
function dw_do_member_remove(){
    $org=dw_org();
    $uid=(int)dw_post('member');
    if(!dw_can('team.manage'))return dw_fail('team_role','Your role can\'t remove teammates.');
    if(!dw_is_member_of($uid,$org))return dw_fail('team_role','That person isn\'t on the team.');
    if($uid===get_current_user_id())return dw_fail('team_role','You can\'t remove yourself.');
    if(dw_role($uid)==='owner' && dw_role()!=='owner')return dw_fail('team_role','Only an owner can remove an owner.');
    if(dw_role($uid)==='owner' && dw_owner_count($org)<=1)return dw_fail('team_role','A workspace needs at least one owner.');
    $name=dw_member_name($uid);
    $me=get_current_user_id();
    foreach(dw_posts('person',$org,['fields'=>'ids','meta_query'=>[['key'=>'_dw_manager','value'=>$uid]]]) as $p)dw_set($p,'manager',$me);
    if($p=dw_my_person($uid))dw_unset($p,'user');
    foreach(['dw_org','dw_role','dw_person','dw_seen_alert','dw_mute'] as $k)delete_user_meta($uid,$k);
    dw_alert($org,'team',$name.'\'s login was removed. The people they managed now report to '.wp_get_current_user()->display_name.'.','admins');
    dw_done(dw_app_url('team'),'removed');
}

/* Settings, profile and alerts */
// Reads a renameable list (sites or positions). Returns [new list, renames] or a string error.
function dw_posted_names($field,$label,$max){
    $names=dw_post_list($field);$was=dw_post_list($field.'_was');
    $out=[];$renames=[];
    foreach($names as $i=>$n){
        $n=mb_substr(trim($n),0,40);
        if($n==='')continue;
        if(in_array($n,$out,true))return 'Two '.$label.' are called '.$n.'.';
        $out[]=$n;
        if(($was[$i]??'')!=='' && $was[$i]!==$n)$renames[$was[$i]]=$n;
    }
    if(!$out)return 'Keep at least one '.rtrim($label,'s').'.';
    if($max && count($out)>$max)return 'Your plan allows '.$max.' '.$label.'. Upgrade for more.';
    return [$out,$renames];
}
function dw_do_settings_save(){
    $org=dw_org();
    if(!dw_can('settings.edit'))return dw_fail('settings_save','Your role can\'t change settings.');
    $name=dw_post('org_name');
    if(mb_strlen($name)<2)return dw_fail('settings_save','Enter the workspace name.');
    $sites=dw_posted_names('site_name','sites',dw_limit($org,'sites'));
    if(is_string($sites))return dw_fail('settings_save',$sites);
    $pos=dw_posted_names('pos_name','positions',40);
    if(is_string($pos))return dw_fail('settings_save',$pos);
    [$site_list,$site_ren]=$sites;[$pos_list,$pos_ren]=$pos;
    $people=dw_people($org,false);
    foreach($people as $p){
        $s=(string)dw_meta($p,'site');$ps=(string)dw_meta($p,'position');
        if(!isset($site_ren[$s]) && !in_array($s,$site_list,true) && !dw_meta($p,'left'))return dw_fail('settings_save','"'.$s.'" still has people on it, such as '.dw_name($p->ID).'. Move them first.');
        if(!isset($pos_ren[$ps]) && !in_array($ps,$pos_list,true) && !dw_meta($p,'left'))return dw_fail('settings_save','"'.$ps.'" is still the position of '.dw_name($p->ID).'. Change it first.');
    }
    foreach($people as $p){
        if(isset($site_ren[(string)dw_meta($p,'site')]))dw_set($p,'site',$site_ren[(string)dw_meta($p,'site')]);
        if(isset($pos_ren[(string)dw_meta($p,'position')]))dw_set($p,'position',$pos_ren[(string)dw_meta($p,'position')]);
    }
    foreach(dw_courses($org,false) as $c){
        $a=dw_course_positions($c);
        if(!$a)continue;
        $a=array_values(array_unique(array_filter(array_map(fn($x)=>$pos_ren[$x]??$x,$a),fn($x)=>in_array($x,$pos_list,true))));
        dw_set($c,'applies',$a?:[]);
    }
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($name)]);
    dw_set($org,'sites',$site_list);
    dw_set($org,'positions',$pos_list);
    dw_set($org,'address',mb_substr(dw_post_text('address'),0,300));
    if(dw_limit($org,'custom')){
        $warn=(int)dw_post('warn_days');
        if($warn<7 || $warn>120)return dw_fail('settings_save','The warning window must be between 7 and 120 days.');
        dw_set($org,'warn_days',$warn);
        if(in_array(dw_post('color'),DW_COLORS,true))dw_set($org,'color',dw_post('color'));
    }
    dw_done(dw_app_url('settings'),'settings');
}
function dw_do_profile_save(){
    $uid=get_current_user_id();
    $name=dw_post('display_name');
    if(mb_strlen($name)<2)return dw_fail('profile_save','Enter your name.');
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    if(dw_post('mute')==='1')update_user_meta($uid,'dw_mute',1);
    else delete_user_meta($uid,'dw_mute');
    dw_done(dw_app_url('settings').'#profile','profile');
}
function dw_do_alerts_read(){
    $top=dw_alerts(dw_org(),get_current_user_id(),1);
    if($top)update_user_meta(get_current_user_id(),'dw_seen_alert',$top[0]->ID);
    dw_done(dw_app_url('alerts'),'read');
}

/* Billing */
function dw_do_plan_change(){
    $org=dw_org();
    if(!dw_can('billing.manage'))return dw_fail('plan_change','Only an owner can change the plan.');
    $plan=dw_post('plan');
    $cycle=dw_post('cycle')==='year'?'year':'month';
    if(!isset(DW_PLANS[$plan]))return dw_fail('plan_change','Choose a plan.');
    if($plan===dw_plan($org) && $cycle===dw_meta($org,'cycle') && dw_meta($org,'status')!=='trialing')return dw_fail('plan_change','You are already on that plan.');
    if($why=dw_plan_fits($org,$plan))return dw_fail('plan_change',$why);
    $url=dw_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    dw_alert($org,'billing',wp_get_current_user()->display_name.' moved the workspace to '.DW_PLANS[$plan]['name'].($plan!=='starter'?', billed '.($cycle==='year'?'yearly':'monthly'):'').'.','billing');
    dw_done(dw_app_url('billing'),'plan');
}
function dw_do_plan_cancel(){
    $org=dw_org();
    if(!dw_can('billing.manage'))return dw_fail('plan_change','Only an owner can cancel.');
    if(dw_meta($org,'status')!=='active')return dw_fail('plan_change','There is no paid plan to cancel.');
    dw_set($org,'cancel_at',dw_meta($org,'period_end'));
    dw_alert($org,'billing','The '.DW_PLANS[dw_plan($org)]['name'].' plan will end on '.dw_date_label(dw_meta($org,'period_end')).'.','billing');
    dw_done(dw_app_url('billing'),'cancelled_plan');
}
function dw_do_plan_resume(){
    $org=dw_org();
    if(!dw_can('billing.manage'))return dw_fail('plan_change','Only an owner can change billing.');
    dw_unset($org,'cancel_at');
    dw_done(dw_app_url('billing'),'resumed');
}

/* CSV export and files */
function dw_csv_cell($v){
    $v=(string)$v;
    // Stop spreadsheet apps from running a cell as a formula.
    return !is_numeric($v) && preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
// The audit CSV: one row per requirement, with the record that satisfies it, plus every other record on file.
function dw_export(){
    $org=dw_org();
    if(!dw_can('data.export'))wp_die('Your role can\'t export training records.','Not allowed',403);
    if(!dw_limit($org,'csv'))wp_die('The audit CSV is on the Team and Business plans.','Upgrade needed',403);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="drillwren-training-'.dw_today().'.csv"');
    $out=fopen('php://output','w');
    fwrite($out,"\xEF\xBB\xBF");
    fputcsv($out,['person','employee_no','position','site','manager','course','required','status','completed','expires','provider','certificate_no','accepted_by','accepted_at','source'],',','"','');
    $courses=dw_courses($org);
    foreach(dw_people($org) as $p){
        foreach($courses as $c){
            if(!dw_course_applies($c,$p))continue;
            $r=dw_requirement($p,$c);
            $rec=$r['record'];
            fputcsv($out,array_map('dw_csv_cell',[dw_name($p->ID),dw_meta($p,'empno'),dw_meta($p,'position'),dw_meta($p,'site'),dw_member_name((int)dw_meta($p,'manager')),dw_name($c->ID),'yes',DW_STATES[$r['state']][0],$rec?dw_meta($rec,'done'):'',$rec?dw_meta($rec,'expires'):$r['due'],$rec?dw_meta($rec,'provider'):'',$rec?dw_meta($rec,'certno'):'',$rec?dw_member_name((int)dw_meta($rec,'verified_by')):'',$rec?substr((string)dw_meta($rec,'verified_at'),0,16):'',$rec?dw_meta($rec,'source'):'']),',','"','');
        }
    }
    fclose($out);
    exit;
}
function dw_app_file(){
    $r=dw_get('record',(int)get_query_var('dw_id'));
    $p=$r?get_post((int)dw_meta($r,'person')):null;
    if(!$r || !$p || !dw_can_person($p,'view'))wp_die('You can\'t open this file.','Not allowed',403);
    $file=dw_meta($r,'file');
    if(!is_array($file))wp_die('This file is no longer available.','Not found',404);
    dw_send_file($file);
}

/* Demo booking */
function dw_do_demo_book(){
    if(dw_post('website')!=='')return dw_fail('demo_book','The booking could not be completed.');
    // The picker posts one "date|time" value.
    [$date,$time]=array_pad(explode('|',dw_post('slot'),2),2,'');
    $name=dw_post('your_name');$email=sanitize_email(dw_post('work_email'));$company=dw_post('company');
    if(!dw_demo_ok($date,$time))return dw_fail('demo_book','Pick one of the open times.');
    if(mb_strlen($name)<2)return dw_fail('demo_book','Enter your name.');
    if(!is_email($email))return dw_fail('demo_book','Enter a valid work email.');
    if(mb_strlen($company)<2)return dw_fail('demo_book','Enter your business name.');
    $id=dw_insert('demo',0,$name.', '.$company,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>$company,'headcount'=>dw_post('headcount'),'industry'=>dw_post('industry'),'note'=>mb_substr(dw_post_text('note'),0,600)]);
    if(!$id || !dw_claim(dw_demo_key($date,$time),$id)){
        if($id)wp_delete_post($id,true);
        return dw_fail('demo_book','Someone just booked that time. Pick another one.');
    }
    $when=dw_date_label($date,'l, F j').' at '.dw_time_label($time);
    $confirmed=dw_mail($email,'Your Drillwren demo on '.$when,'Hi '.strtok($name,' ').",\n\nYou're booked for a ".DW_DEMO_MINUTES."-minute Drillwren walkthrough on ".$when.' ('.wp_timezone_string().'). We\'ll email the video link the day before. Bring your current training spreadsheet, or a list of your positions and the training each one needs, and we\'ll set it up together.');
    dw_set($id,'confirmation_mail',$confirmed?'sent':'failed');
    dw_mail(get_option('admin_email'),'Demo booked: '.$company.' on '.$when,$name.' <'.$email.'> from '.$company.' booked a demo for '.$when.'. People to track: '.(dw_post('headcount')?:'not given').'. Industry: '.(dw_post('industry')?:'not given').'.');
    wp_safe_redirect(add_query_arg(['done'=>'booked','when'=>rawurlencode($date.' '.$time)],dw_url('book-a-demo')));
    exit;
}
