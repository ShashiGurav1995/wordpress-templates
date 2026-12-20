<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with lw_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['lw_form'] so the page re-renders with what was typed. */

function lw_fail($action,$message){
    $GLOBALS['lw_form']=['action'=>$action,'error'=>$message];
    return null;
}
function lw_error($action){
    $f=$GLOBALS['lw_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function lw_old($key,$default=''){
    return isset($GLOBALS['lw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function lw_old_text($key,$default=''){
    return isset($GLOBALS['lw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function lw_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

add_action('template_redirect',function(){
    if(get_query_var('lw_app') && !is_user_logged_in()){
        wp_safe_redirect(lw_url('login',['next'=>lw_app_url(get_query_var('lw_app')==='dashboard'?'':get_query_var('lw_app'),(int)get_query_var('lw_id'))]));
        exit;
    }
    if(is_user_logged_in() && lw_org()){
        if(get_query_var('lw_app')==='export')lw_export();
        if(get_query_var('lw_app')==='file')lw_app_file();
    }
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['lw_action']))return;
    $action=lw_post('lw_action');
    if(!wp_verify_nonce($_POST['lw_nonce']??'','lw_form'))return lw_fail($action,'This form expired. Reload the page and try again.');
    if(in_array($action,['signup','login','demo_book','renew_submit'],true)){
        $fn='lw_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return lw_fail($action,'Log in to continue.');
    if($action==='org_create')return lw_do_org_create();
    if($action==='invite_accept')return lw_do_invite_accept();
    if(!lw_org())return lw_fail($action,'You are not part of a workspace yet.');
    $fn='lw_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn) && $action!=='renew_submit')return $fn();
    return lw_fail($action,'Unknown action.');
},5);
// An upload larger than post_max_size empties $_POST entirely. Catch it so the page can say what happened.
add_action('template_redirect',function(){
    if($_SERVER['REQUEST_METHOD']==='POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH']??0)>0){
        if(get_query_var('lw_app')==='import')return lw_fail('import_csv','Keep the CSV under 1 MB.');
        lw_fail(get_query_var('lw_renew')?'renew_submit':'doc_save','That file is larger than '.lw_size_label(lw_upload_limit()).'. Save it as a smaller PDF or photo and try again.');
    }
},4);

/* Authentication */
function lw_password_ok($pass){ return strlen($pass)>=10; }
function lw_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('lw_invite_'.$token);
    $inv=$org?(lw_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function lw_join($uid,$invite,$token){
    update_user_meta($uid,'lw_org',$invite['org']);
    update_user_meta($uid,'lw_role',$invite['role']);
    $all=lw_pending_invites($invite['org']);
    unset($all[$token]);
    lw_set($invite['org'],'invites',$all);
    delete_option('lw_invite_'.$token);
    $u=get_userdata($uid);
    lw_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.LW_ROLES[$invite['role']][0].'.','admins');
}
function lw_do_signup(){
    if(lw_post('website')!=='')return lw_fail('signup','Signup could not be completed.');
    $name=lw_post('your_name');
    $email=sanitize_email(lw_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=lw_post('invite');
    $invite=lw_find_invite($token);
    if(mb_strlen($name)<2)return lw_fail('signup','Enter your name.');
    if(!is_email($email))return lw_fail('signup','Enter a valid work email.');
    if(email_exists($email))return lw_fail('signup','That email already has an account. Log in instead.');
    if(!lw_password_ok($pass))return lw_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return lw_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=lw_post('company');
        if(mb_strlen($company)<2)return lw_fail('signup','Enter your business name.');
        if(!isset(LW_SIZES[lw_post('team_size')]))return lw_fail('signup','Choose your team size.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'lw_member']);
    if(is_wp_error($uid))return lw_fail('signup',$uid->get_error_message());
    if($invite)lw_join($uid,$invite,$token);
    else{
        $org=lw_create_org($company,$uid,lw_post('team_size'));
        $plan=lw_post('plan');
        if(isset(LW_PLANS[$plan]) && $plan==='business'){
            // Business sign-ups trial the plan they picked.
            lw_set($org,'plan','business');
        }
    }
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    lw_done(lw_app_url(),$invite?'joined':'welcome');
}
function lw_do_login(){
    $email=lw_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return lw_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,lw_app_url()):lw_app_url();
    if(user_can($signed,'manage_options') && !lw_org($signed->ID))$next=admin_url('admin.php?page=lapsewren');
    wp_safe_redirect($next);
    exit;
}
function lw_do_org_create(){
    if(lw_org())return lw_fail('org_create','You already belong to a workspace.');
    $company=lw_post('company');
    if(mb_strlen($company)<2)return lw_fail('org_create','Enter your business name.');
    lw_create_org($company,get_current_user_id(),isset(LW_SIZES[lw_post('team_size')])?lw_post('team_size'):'1-10');
    lw_done(lw_app_url(),'welcome');
}
function lw_do_invite_accept(){
    $token=lw_post('invite');
    $invite=lw_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return lw_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(lw_org())return lw_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return lw_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    lw_join($u->ID,$invite,$token);
    lw_done(lw_app_url(),'joined');
}

/* Documents */
function lw_doc_for_action($perm='doc.view'){
    $d=lw_get('doc',(int)lw_post('doc_id'));
    return $d && lw_can_doc($d,$perm)?$d:null;
}
function lw_is_member_of($uid,$org){ return $uid && lw_org((int)$uid)===(int)$org; }
function lw_do_doc_save(){
    $org=lw_org();
    $uid=get_current_user_id();
    $id=(int)lw_post('doc_id');
    $doc=$id?lw_get('doc',$id):null;
    if($id && (!$doc || !lw_can_doc($doc,'doc.edit')))return lw_fail('doc_save','You can\'t edit this document.');
    if(!$id && !lw_can('doc.create'))return lw_fail('doc_save','Your role can\'t add documents.');
    if(!$id && lw_limit($org,'docs') && lw_doc_count($org)>=lw_limit($org,'docs'))return lw_fail('doc_save','Your plan includes '.lw_limit($org,'docs').' documents. Archive old ones or upgrade to add more.');
    $title=lw_post('item_title');
    $type=lw_post('doc_type');
    $cat=lw_post('category');
    $expires=lw_post('expires');
    $issued=lw_post('issued');
    $holder_email=sanitize_email(lw_post('holder_email'));
    $owner=(int)lw_post('owner',$uid);
    if(mb_strlen($title)<2)return lw_fail('doc_save','Give the document a name, such as "General liability policy" or "Dana Ruiz: CPR certificate".');
    if(!isset(LW_TYPES[$type]))return lw_fail('doc_save','Choose a document type.');
    if(!in_array($cat,lw_categories($org),true))return lw_fail('doc_save','Choose a category.');
    if(!lw_date($expires))return lw_fail('doc_save','Enter the expiry date.');
    if($issued!=='' && (!lw_date($issued) || $issued>$expires))return lw_fail('doc_save','The issue date must be a real date before the expiry date.');
    if(lw_post('holder_email')!=='' && !is_email($holder_email))return lw_fail('doc_save','The holder\'s email doesn\'t look right.');
    if(!lw_is_member_of($owner,$org))return lw_fail('doc_save','Choose an owner from your team.');
    $fields=['type'=>$type,'category'=>$cat,'expires'=>$expires,'issued'=>$issued,'holder_name'=>lw_post('holder_name'),'holder_email'=>$holder_email,'owner'=>$owner,'ref'=>lw_post('ref_no'),'notes'=>lw_post_text('notes')];
    if($doc){
        $changed=[];
        if(lw_name($doc->ID)!==$title)$changed[]='name';
        foreach(['expires'=>'expiry date','owner'=>'owner','holder_name'=>'holder','category'=>'category','type'=>'type'] as $k=>$label)if((string)lw_meta($doc,$k)!==(string)$fields[$k])$changed[]=$label;
        if((string)lw_meta($doc,'expires')!==$expires){
            lw_unset($doc,'sent');
            lw_unset($doc,'expired_flag');
        }
        wp_update_post(['ID'=>$doc->ID,'post_title'=>wp_slash($title)]);
        foreach($fields as $k=>$v)lw_set($doc,$k,$v);
        if((int)lw_meta($doc,'owner')!==$uid && in_array('owner',$changed,true))lw_alert($org,'assigned',wp_get_current_user()->display_name.' made you the owner of '.$title.'.',(string)$owner,['doc'=>$doc->ID]);
        lw_history($doc,'Edited'.($changed?': '.implode(', ',$changed):''),$uid);
    }else{
        $id=lw_insert('doc',$org,$title,$fields+['state'=>'active']);
        if(!$id)return lw_fail('doc_save','The document couldn\'t be saved. Try again.');
        $doc=get_post($id);
        lw_history($doc,'Added, expiring '.lw_date_label($expires,'M j, Y'),$uid);
        if($owner!==$uid)lw_alert($org,'assigned',wp_get_current_user()->display_name.' added '.$title.' and made you its owner.',(string)$owner,['doc'=>$id]);
    }
    if(!empty($_POST['remove_file']) && is_array(lw_meta($doc,'file'))){
        lw_delete_file(lw_meta($doc,'file')['file']??'');
        lw_unset($doc,'file');
        lw_history($doc,'File removed',$uid);
    }
    $file=lw_store_upload('doc_file',$org,$doc->ID);
    if(is_string($file)){
        // The details are already saved, so go to the saved record rather than re-showing a form that would add it twice.
        set_transient('lw_upload_error_'.$uid,$file,5*MINUTE_IN_SECONDS);
        lw_done(lw_app_url('edit',$doc->ID),'file_failed');
    }
    if($file){
        $old=lw_meta($doc,'file');
        if(is_array($old))lw_delete_file($old['file']??'');
        lw_set($doc,'file',$file+['at'=>current_time('mysql')]);
        lw_history($doc,'Attached '.$file['name'],$uid);
    }
    lw_sweep_org($org,true);
    lw_done(lw_app_url('doc',$doc->ID),$id===(int)lw_post('doc_id')?'saved':'added');
}
function lw_do_doc_renew_start(){
    $doc=lw_doc_for_action('doc.renew');
    if(!$doc)return lw_fail('doc_renew_start','You can\'t renew this document.');
    $to=(int)lw_post('assignee');
    $due=lw_post('due');
    if(!lw_is_member_of($to,lw_org()))return lw_fail('doc_renew_start','Choose who will handle the renewal.');
    if($due!=='' && (!lw_date($due) || $due<lw_today()))return lw_fail('doc_renew_start','Pick a due date from today on.');
    lw_set($doc,'renewal',['to'=>$to,'due'=>$due,'note'=>lw_post_text('renew_note'),'by'=>get_current_user_id(),'at'=>current_time('mysql')]);
    lw_set($doc,'state','renewing');
    lw_history($doc,'Renewal started, assigned to '.lw_member_name($to).($due?', due '.lw_date_label($due):''),get_current_user_id());
    if($to!==get_current_user_id())lw_alert(lw_org(),'assigned',wp_get_current_user()->display_name.' asked you to renew '.lw_name($doc->ID).($due?' by '.lw_date_label($due):'').'.',(string)$to,['doc'=>$doc->ID]);
    if($to!==get_current_user_id() && ($u=get_userdata($to)) && !get_user_meta($to,'lw_mute',true))lw_mail($u->user_email,'Please renew '.lw_name($doc->ID),wp_get_current_user()->display_name.' assigned you the renewal of '.lw_name($doc->ID).($due?', due '.lw_date_label($due,'F j'):'').'.',lw_app_url('doc',$doc->ID),lw_org());
    lw_done(lw_app_url('doc',$doc->ID),'renewing');
}
function lw_do_doc_renew_cancel(){
    $doc=lw_doc_for_action('doc.renew');
    if(!$doc)return lw_fail('doc_renew_cancel','You can\'t change this renewal.');
    lw_unset($doc,'renewal');
    lw_set($doc,'state','active');
    lw_history($doc,'Renewal stopped',get_current_user_id());
    lw_done(lw_app_url('doc',$doc->ID),'stopped');
}
// Records the renewed document: the old dates and file become a version, the reminder cycle starts again.
function lw_do_doc_renew_done(){
    $doc=lw_doc_for_action('doc.renew');
    $org=lw_org();
    if(!$doc)return lw_fail('doc_renew_done','You can\'t renew this document.');
    $exp=lw_post('new_expires');
    $issued=lw_post('new_issued');
    if(!lw_date($exp) || $exp<=lw_today())return lw_fail('doc_renew_done','Enter the new expiry date. It must be after today.');
    if($issued!=='' && (!lw_date($issued) || $issued>$exp))return lw_fail('doc_renew_done','The new issue date must be before the new expiry date.');
    $sub=lw_meta($doc,'submission');
    $file=null;
    if(lw_post('use_sub')==='1' && is_array($sub) && !empty($sub['file']))$file=$sub['file'];
    else{
        $file=lw_store_upload('renew_file',$org,$doc->ID);
        if(is_string($file))return lw_fail('doc_renew_done',$file);
    }
    $versions=lw_versions($doc);
    array_unshift($versions,['issued'=>(string)lw_meta($doc,'issued'),'expires'=>(string)lw_meta($doc,'expires'),'file'=>is_array(lw_meta($doc,'file'))?lw_meta($doc,'file'):null,'replaced'=>lw_today(),'by'=>get_current_user_id()]);
    lw_set($doc,'versions',array_slice($versions,0,20));
    lw_set($doc,'expires',$exp);
    lw_set($doc,'issued',$issued);
    // The old file stays with the old version; the renewed record starts with the new file, or none.
    if($file)lw_set($doc,'file',$file+['at'=>current_time('mysql')]);
    else lw_unset($doc,'file');
    if(is_array($sub) && !empty($sub['file']) && (!$file || ($file['file']??'')!==$sub['file']['file']))lw_delete_file($sub['file']['file']);
    foreach(['sent','expired_flag','renewal','snooze','submission','token'] as $k)lw_unset($doc,$k);
    lw_set($doc,'state','active');
    lw_history($doc,'Renewed until '.lw_date_label($exp,'M j, Y'),get_current_user_id(),'renewed');
    lw_alert($org,'renewed',wp_get_current_user()->display_name.' renewed '.lw_name($doc->ID).' until '.lw_date_label($exp,'M j, Y').'.','doc',['doc'=>$doc->ID]);
    lw_done(lw_app_url('doc',$doc->ID),'renewed');
}
function lw_do_doc_link(){
    $doc=lw_doc_for_action('doc.renew');
    $org=lw_org();
    if(!$doc)return lw_fail('doc_link','You can\'t send holder links for this document.');
    if(!lw_limit($org,'holder'))return lw_fail('doc_link','Holder upload links are on the Team and Business plans.');
    lw_set($doc,'token',lw_token(32));
    lw_history($doc,'Holder upload link created',get_current_user_id());
    $sent=false;
    if(lw_post('send')==='1' && is_email((string)lw_meta($doc,'holder_email'))){
        $sent=lw_mail((string)lw_meta($doc,'holder_email'),'Please upload your renewed '.lw_name($doc->ID),'Hi '.(lw_meta($doc,'holder_name')?:'there').",\n\n".lw_name($org).' keeps a copy of your '.lw_name($doc->ID).', which '.(lw_days_until(lw_meta($doc,'expires'))<0?'expired':'expires').' on '.lw_date_label(lw_meta($doc,'expires'),'F j, Y').'. When you have the renewed copy, upload it here. No account is needed:',lw_renew_url($doc),$org);
        if($sent)lw_history($doc,'Link emailed to '.lw_meta($doc,'holder_email'),get_current_user_id());
    }
    lw_done(lw_app_url('doc',$doc->ID),$sent?'link_sent':'link');
}
function lw_do_doc_link_off(){
    $doc=lw_doc_for_action('doc.renew');
    if(!$doc)return lw_fail('doc_link_off','You can\'t change this link.');
    lw_unset($doc,'token');
    lw_history($doc,'Holder upload link turned off',get_current_user_id());
    lw_done(lw_app_url('doc',$doc->ID),'link_off');
}
function lw_do_doc_sub_reject(){
    $doc=lw_doc_for_action('doc.renew');
    if(!$doc)return lw_fail('doc_sub_reject','You can\'t review this upload.');
    $sub=lw_meta($doc,'submission');
    if(!is_array($sub))return lw_fail('doc_sub_reject','There is no upload to review.');
    lw_delete_file($sub['file']['file']??'');
    lw_unset($doc,'submission');
    $note=lw_post_text('reject_note');
    lw_history($doc,'Holder\'s upload sent back'.($note?': '.$note:''),get_current_user_id());
    if(is_email((string)lw_meta($doc,'holder_email')) && lw_meta($doc,'token'))lw_mail((string)lw_meta($doc,'holder_email'),'Please upload your '.lw_name($doc->ID).' again','Hi '.(lw_meta($doc,'holder_name')?:'there').",\n\n".lw_name(lw_org()).' couldn\'t use the file you sent.'.($note?"\n\n".$note:'')."\n\nYou can upload a new one with the same link:",lw_renew_url($doc),lw_org());
    lw_done(lw_app_url('doc',$doc->ID),'sent_back');
}
function lw_do_doc_snooze(){
    $doc=lw_doc_for_action('doc.renew');
    if(!$doc)return lw_fail('doc_snooze','You can\'t pause reminders for this document.');
    $until=lw_post('until');
    if($until===''){
        lw_unset($doc,'snooze');
        lw_history($doc,'Reminders turned back on',get_current_user_id());
        lw_done(lw_app_url('doc',$doc->ID),'unsnoozed');
    }
    if(!lw_date($until) || $until<=lw_today())return lw_fail('doc_snooze','Pick a date after today.');
    lw_set($doc,'snooze',$until);
    lw_history($doc,'Reminders paused until '.lw_date_label($until,'M j'),get_current_user_id());
    lw_done(lw_app_url('doc',$doc->ID),'snoozed');
}
function lw_do_doc_note(){
    $doc=lw_doc_for_action('doc.view');
    $note=lw_post_text('note');
    if(!$doc)return lw_fail('doc_note','You can\'t comment on this document.');
    if(mb_strlen(trim($note))<1)return lw_fail('doc_note','Write a note first.');
    lw_history($doc,mb_substr($note,0,1000),get_current_user_id(),'note');
    lw_done(lw_app_url('doc',$doc->ID).'#activity','noted');
}
function lw_do_doc_archive(){
    $doc=lw_doc_for_action('doc.delete');
    if(!$doc)return lw_fail('doc_archive','Your role can\'t archive documents.');
    lw_set($doc,'state','archived');
    lw_unset($doc,'token');
    lw_history($doc,'Archived',get_current_user_id());
    lw_done(lw_app_url('documents'),'archived');
}
function lw_do_doc_restore(){
    $doc=lw_doc_for_action('doc.delete');
    $org=lw_org();
    if(!$doc)return lw_fail('doc_restore','Your role can\'t restore documents.');
    if(lw_limit($org,'docs') && lw_doc_count($org)>=lw_limit($org,'docs'))return lw_fail('doc_restore','Your plan is full. Archive another document or upgrade first.');
    lw_set($doc,'state',is_array(lw_meta($doc,'renewal'))?'renewing':'active');
    lw_history($doc,'Restored',get_current_user_id());
    lw_done(lw_app_url('doc',$doc->ID),'restored');
}
function lw_do_doc_delete(){
    $doc=lw_doc_for_action('doc.delete');
    if(!$doc)return lw_fail('doc_delete','Your role can\'t delete documents.');
    if(lw_post('confirm')!=='delete')return lw_fail('doc_delete','Type delete to confirm.');
    wp_delete_post($doc->ID,true);
    lw_done(lw_app_url('documents'),'deleted');
}

/* The holder's upload page: no account, only the 32-character link. */
function lw_renew_doc($token=null){
    $token??=(string)get_query_var('lw_renew');
    if(!preg_match('/^[A-Za-z0-9]{32}$/',$token))return null;
    $found=get_posts(['post_type'=>'lw_doc','post_status'=>'private','numberposts'=>1,'meta_query'=>[['key'=>'_lw_token','value'=>$token]]]);
    $doc=$found[0]??null;
    if(!$doc || lw_meta($doc,'state')==='archived' || !hash_equals((string)lw_meta($doc,'token'),$token))return null;
    return lw_limit((int)lw_meta($doc,'org'),'holder')?$doc:null;
}
function lw_do_renew_submit(){
    $doc=lw_renew_doc();
    if(!$doc)return lw_fail('renew_submit','This link has been turned off. Ask for a new one.');
    $org=(int)lw_meta($doc,'org');
    $key='lw_rl_'.md5((string)lw_meta($doc,'token'));
    $count=(int)get_transient($key);
    if($count>=10)return lw_fail('renew_submit','Too many uploads from this link in the last hour. Try again later.');
    $exp=lw_post('new_expires');
    $issued=lw_post('new_issued');
    if(!lw_date($exp) || $exp<=lw_today())return lw_fail('renew_submit','Enter the expiry date printed on the renewed document. It must be after today.');
    if($issued!=='' && (!lw_date($issued) || $issued>$exp))return lw_fail('renew_submit','The issue date must be before the expiry date.');
    if(empty($_FILES['renew_file']) || ($_FILES['renew_file']['error']??4)===UPLOAD_ERR_NO_FILE)return lw_fail('renew_submit','Choose the file to upload: a PDF, or a photo of the document.');
    set_transient($key,$count+1,HOUR_IN_SECONDS);
    $file=lw_store_upload('renew_file',$org,$doc->ID);
    if(!is_array($file))return lw_fail('renew_submit',is_string($file)?$file:'Choose a file to upload.');
    $old=lw_meta($doc,'submission');
    if(is_array($old))lw_delete_file($old['file']['file']??'');
    lw_set($doc,'submission',['file'=>$file,'expires'=>$exp,'issued'=>$issued,'note'=>mb_substr(lw_post_text('holder_note'),0,600),'at'=>current_time('mysql')]);
    $who=lw_meta($doc,'holder_name')?:'The holder';
    lw_history($doc,$who.' uploaded a renewed copy, expiring '.lw_date_label($exp,'M j, Y'),0,'upload');
    lw_alert($org,'upload',$who.' uploaded a renewed '.lw_name($doc->ID).'. Check it and record the renewal.','doc',['doc'=>$doc->ID]);
    $owner=get_userdata((int)lw_meta($doc,'owner'));
    if($owner && !get_user_meta($owner->ID,'lw_mute',true))lw_mail($owner->user_email,$who.' sent a renewed '.lw_name($doc->ID),$who.' uploaded a renewed copy of '.lw_name($doc->ID).', expiring '.lw_date_label($exp,'F j, Y').'. Check the file and record the renewal:',lw_app_url('doc',$doc->ID),$org);
    lw_done(lw_renew_url($doc),'sent');
}

/* Reminder rules */
const LW_RULE_DAYS=[180,120,90,60,45,30,14,7,3,1,0];
function lw_do_rule_save(){
    $org=lw_org();
    if(!lw_can('rules.edit'))return lw_fail('rule_save','Your role can\'t change reminder rules.');
    $rules=lw_rules($org);
    $id=lw_post('rule_id');
    if($id!=='' && !isset($rules[$id]))return lw_fail('rule_save','That rule no longer exists.');
    $scope=lw_post('scope');
    $match='';
    if($scope==='type'){$match=lw_post('match_type');if(!isset(LW_TYPES[$match]))return lw_fail('rule_save','Choose a document type.');}
    elseif($scope==='cat'){$match=lw_post('match_cat');if(!in_array($match,lw_categories($org),true))return lw_fail('rule_save','Choose a category.');}
    else $scope='all';
    $days=array_map('intval',lw_post_list('days'));
    $custom=lw_post('custom_days');
    if($custom!==''){
        if(!ctype_digit($custom) || (int)$custom>730)return lw_fail('rule_save','Custom days must be a whole number from 0 to 730.');
        $days[]=(int)$custom;
    }
    $days=array_values(array_unique(array_filter($days,fn($d)=>$d>=0 && $d<=730)));
    rsort($days);
    if(!$days)return lw_fail('rule_save','Pick at least one day to send the reminder.');
    if(count($days)>6)return lw_fail('rule_save','Use six reminder days or fewer in one rule.');
    $to=array_values(array_intersect(lw_post_list('to'),array_keys(LW_RECIPIENTS)));
    if(!$to)return lw_fail('rule_save','Choose who gets the reminder.');
    if(!lw_limit($org,'holder') && array_intersect($to,['holder','emails']))return lw_fail('rule_save','Reminders to holders and extra emails are on the Team and Business plans.');
    $emails=[];
    foreach(preg_split('/[\s,;]+/',lw_post('emails'),-1,PREG_SPLIT_NO_EMPTY) as $e){
        if(!is_email($e))return lw_fail('rule_save','"'.$e.'" isn\'t a valid email.');
        $emails[]=$e;
    }
    if(in_array('emails',$to,true) && !$emails)return lw_fail('rule_save','Add at least one extra email, or untick "extra emails".');
    $on=$id!==''?(int)$rules[$id]['on']:1;
    $active=count(array_filter($rules,fn($r)=>!empty($r['on']) && $r['id']!==$id));
    if($on && lw_limit($org,'rules') && $active>=lw_limit($org,'rules'))return lw_fail('rule_save','Your plan includes '.lw_limit($org,'rules').' reminder rules. Turn one off or upgrade for unlimited rules.');
    $id=$id!==''?$id:'r'.strtolower(lw_token(6));
    $rules[$id]=['id'=>$id,'scope'=>$scope,'match'=>$match,'days'=>$days,'to'=>$to,'emails'=>implode(', ',array_slice($emails,0,10)),'on'=>$on];
    lw_set($org,'rules',$rules);
    lw_done(lw_app_url('rules'),'rule_saved');
}
function lw_do_rule_toggle(){
    $org=lw_org();
    if(!lw_can('rules.edit'))return lw_fail('rule_save','Your role can\'t change reminder rules.');
    $rules=lw_rules($org);
    $id=lw_post('rule_id');
    if(!isset($rules[$id]))return lw_fail('rule_save','That rule no longer exists.');
    $turn_on=empty($rules[$id]['on']);
    if($turn_on && lw_limit($org,'rules') && count(array_filter($rules,fn($r)=>!empty($r['on'])))>=lw_limit($org,'rules'))return lw_fail('rule_save','Your plan includes '.lw_limit($org,'rules').' active reminder rules. Turn another off or upgrade.');
    if($turn_on && !lw_limit($org,'holder') && array_intersect($rules[$id]['to'],['holder','emails']))return lw_fail('rule_save','This rule reminds holders or extra emails, which is on the Team and Business plans.');
    $rules[$id]['on']=$turn_on?1:0;
    lw_set($org,'rules',$rules);
    lw_done(lw_app_url('rules'),$turn_on?'rule_on':'rule_off');
}
function lw_do_rule_delete(){
    $org=lw_org();
    if(!lw_can('rules.edit'))return lw_fail('rule_save','Your role can\'t change reminder rules.');
    $rules=lw_rules($org);
    unset($rules[lw_post('rule_id')]);
    lw_set($org,'rules',$rules);
    lw_done(lw_app_url('rules'),'rule_deleted');
}

/* Team */
function lw_do_team_invite(){
    $org=lw_org();
    if(!lw_can('team.manage'))return lw_fail('team_invite','Your role can\'t invite teammates.');
    $email=sanitize_email(lw_post('invite_email'));
    $role=lw_post('role');
    if(!is_email($email))return lw_fail('team_invite','Enter a valid email.');
    if(!isset(LW_ROLES[$role]))return lw_fail('team_invite','Choose a role.');
    if($role==='owner' && lw_role()!=='owner')return lw_fail('team_invite','Only an owner can invite another owner.');
    foreach(lw_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return lw_fail('team_invite','That person is already on the team.');
    foreach(lw_pending_invites($org) as $i)if(strcasecmp($i['email'],$email)===0)return lw_fail('team_invite','That person already has an invite.');
    if(lw_limit($org,'seats') && lw_seats_used($org)>=lw_limit($org,'seats'))return lw_fail('team_invite','Your plan includes '.lw_limit($org,'seats').' teammates, counting open invites. Upgrade to add more.');
    $existing=get_user_by('email',$email);
    if($existing && lw_org($existing->ID))return lw_fail('team_invite','That email already belongs to another workspace.');
    $token=lw_token(24);
    $all=lw_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    lw_set($org,'invites',$all);
    update_option('lw_invite_'.$token,$org,false);
    lw_mail($email,wp_get_current_user()->display_name.' invited you to '.lw_name($org),wp_get_current_user()->display_name.' invited you to join '.lw_name($org).' on Lapsewren as '.LW_ROLES[$role][0].'. Lapsewren keeps track of when licenses, insurance and certificates expire, and reminds the right people in time.',lw_url('signup',['invite'=>$token]),$org);
    lw_done(lw_app_url('team'),'invited');
}
function lw_do_invite_cancel(){
    $org=lw_org();
    if(!lw_can('team.manage'))return lw_fail('team_invite','Your role can\'t change invites.');
    $all=lw_pending_invites($org);
    $token=lw_post('token');
    if(isset($all[$token])){unset($all[$token]);lw_set($org,'invites',$all);delete_option('lw_invite_'.$token);}
    lw_done(lw_app_url('team'),'invite_cancelled');
}
function lw_owner_count($org){ return count(array_filter(lw_members($org),fn($m)=>lw_role($m->ID)==='owner')); }
function lw_do_member_role(){
    $org=lw_org();
    $uid=(int)lw_post('member');
    $role=lw_post('role');
    if(!lw_can('team.manage'))return lw_fail('team_role','Your role can\'t change roles.');
    if(!lw_is_member_of($uid,$org) || !isset(LW_ROLES[$role]))return lw_fail('team_role','Choose a teammate and a role.');
    if(lw_role()!=='owner' && ($role==='owner' || lw_role($uid)==='owner'))return lw_fail('team_role','Only an owner can change an owner\'s role or make someone an owner.');
    if(lw_role($uid)==='owner' && $role!=='owner' && lw_owner_count($org)<=1)return lw_fail('team_role','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'lw_role',$role);
    lw_alert($org,'team','Your role is now '.LW_ROLES[$role][0].'.',(string)$uid);
    lw_done(lw_app_url('team'),'role');
}
function lw_do_member_remove(){
    $org=lw_org();
    $uid=(int)lw_post('member');
    if(!lw_can('team.manage'))return lw_fail('team_role','Your role can\'t remove teammates.');
    if(!lw_is_member_of($uid,$org))return lw_fail('team_role','That person isn\'t on the team.');
    if($uid===get_current_user_id())return lw_fail('team_role','You can\'t remove yourself.');
    if(lw_role($uid)==='owner' && lw_role()!=='owner')return lw_fail('team_role','Only an owner can remove an owner.');
    if(lw_role($uid)==='owner' && lw_owner_count($org)<=1)return lw_fail('team_role','A workspace needs at least one owner.');
    $name=lw_member_name($uid);
    foreach(lw_posts('doc',$org,['fields'=>'ids','meta_query'=>[['key'=>'_lw_owner','value'=>$uid]]]) as $d)lw_set($d,'owner',get_current_user_id());
    foreach(['lw_org','lw_role','lw_seen_alert','lw_mute'] as $k)delete_user_meta($uid,$k);
    lw_alert($org,'team',$name.' was removed from the workspace. Their documents now belong to '.wp_get_current_user()->display_name.'.','admins');
    lw_done(lw_app_url('team'),'removed');
}

/* Settings, profile and alerts */
function lw_do_settings_save(){
    $org=lw_org();
    if(!lw_can('settings.edit'))return lw_fail('settings_save','Your role can\'t change settings.');
    $name=lw_post('org_name');
    if(mb_strlen($name)<2)return lw_fail('settings_save','Enter the workspace name.');
    $cats=array_values(array_unique(array_filter(array_map(fn($c)=>mb_substr(trim(sanitize_text_field($c)),0,40),explode("\n",lw_post_text('categories'))),'strlen')));
    if(count($cats)<1 || count($cats)>20)return lw_fail('settings_save','Keep between 1 and 20 categories, one per line.');
    foreach(lw_posts('doc',$org) as $d)if(!in_array(lw_meta($d,'category'),$cats,true))return lw_fail('settings_save','"'.lw_meta($d,'category').'" is still used by '.lw_name($d->ID).'. Move those documents before removing the category.');
    $color=lw_post('color');
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($name)]);
    lw_set($org,'categories',$cats);
    lw_set($org,'digest',lw_post('digest')==='1'?1:0);
    if(lw_limit($org,'brand')){
        if(in_array($color,LW_COLORS,true))lw_set($org,'color',$color);
        lw_set($org,'note',mb_substr(lw_post_text('note'),0,300));
    }
    lw_done(lw_app_url('settings'),'settings');
}
function lw_do_profile_save(){
    $name=lw_post('display_name');
    if(mb_strlen($name)<2)return lw_fail('profile_save','Enter your name.');
    wp_update_user(['ID'=>get_current_user_id(),'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    if(lw_post('mute')==='1')update_user_meta(get_current_user_id(),'lw_mute',1);
    else delete_user_meta(get_current_user_id(),'lw_mute');
    lw_done(lw_app_url('settings'),'profile');
}
function lw_do_alerts_read(){
    $top=lw_alerts(lw_org(),get_current_user_id(),1);
    if($top)update_user_meta(get_current_user_id(),'lw_seen_alert',$top[0]->ID);
    lw_done(lw_app_url('alerts'),'read');
}

/* Billing */
function lw_do_plan_change(){
    $org=lw_org();
    if(!lw_can('billing.manage'))return lw_fail('plan_change','Only an owner can change the plan.');
    $plan=lw_post('plan');
    $cycle=lw_post('cycle')==='year'?'year':'month';
    if(!isset(LW_PLANS[$plan]))return lw_fail('plan_change','Choose a plan.');
    if($plan===lw_plan($org) && $cycle===lw_meta($org,'cycle') && lw_meta($org,'status')!=='trialing')return lw_fail('plan_change','You are already on that plan.');
    if($why=lw_plan_fits($org,$plan))return lw_fail('plan_change',$why);
    $url=lw_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    lw_alert($org,'billing',wp_get_current_user()->display_name.' moved the workspace to '.LW_PLANS[$plan]['name'].($plan!=='free'?', billed '.($cycle==='year'?'yearly':'monthly'):'').'.','billing');
    lw_done(lw_app_url('billing'),'plan');
}
function lw_do_plan_cancel(){
    $org=lw_org();
    if(!lw_can('billing.manage'))return lw_fail('plan_change','Only an owner can cancel.');
    if(lw_meta($org,'status')!=='active')return lw_fail('plan_change','There is no paid plan to cancel.');
    lw_set($org,'cancel_at',lw_meta($org,'period_end'));
    lw_alert($org,'billing','The '.LW_PLANS[lw_plan($org)]['name'].' plan will end on '.lw_date_label(lw_meta($org,'period_end'),'M j, Y').'.','billing');
    lw_done(lw_app_url('billing'),'cancelled');
}
function lw_do_plan_resume(){
    $org=lw_org();
    if(!lw_can('billing.manage'))return lw_fail('plan_change','Only an owner can change billing.');
    lw_unset($org,'cancel_at');
    lw_done(lw_app_url('billing'),'resumed');
}

/* CSV import and export */
const LW_CSV_COLUMNS=['title'=>['title','document','name','document name'],'type'=>['type','document type'],'category'=>['category','department','group'],
    'holder_name'=>['holder','holder name','employee','person','vehicle','asset'],'holder_email'=>['holder email','email'],'expires'=>['expires','expiry','expiry date','expiration','expiration date','expires on'],
    'issued'=>['issued','issue date','issued on'],'ref'=>['reference','ref','number','license number','policy number'],'owner_email'=>['owner','owner email']];
function lw_csv_rows($text){
    $text=preg_replace('/^\xEF\xBB\xBF/','',str_replace(["\r\n","\r"],"\n",$text));
    $rows=[];
    $h=fopen('php://memory','r+');
    fwrite($h,$text);
    rewind($h);
    while(($r=fgetcsv($h,0,',','"',''))!==false){
        if($r===[null] || !array_filter($r,fn($c)=>trim((string)$c)!==''))continue;
        $rows[]=array_map(fn($c)=>trim((string)$c),$r);
    }
    fclose($h);
    return $rows;
}
function lw_match_type($v){
    $v=mb_strtolower(trim($v));
    foreach(LW_TYPES as $k=>$t)if($v===$k || $v===mb_strtolower($t[0]))return $k;
    foreach(LW_TYPES as $k=>$t)if($v!=='' && str_contains(mb_strtolower($t[0]),$v))return $k;
    return 'other';
}
function lw_do_import_csv(){
    $org=lw_org();
    if(!lw_can('data.export') || !lw_can('doc.create'))return lw_fail('import_csv','Your role can\'t import documents.');
    if(!lw_limit($org,'csv'))return lw_fail('import_csv','CSV import is on the Team and Business plans.');
    $text='';
    $f=$_FILES['csv_file']??null;
    if(is_array($f) && ($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
        if(in_array($f['error'],[UPLOAD_ERR_INI_SIZE,UPLOAD_ERR_FORM_SIZE],true) || $f['size']>1048576)return lw_fail('import_csv','Keep the CSV under 1 MB.');
        if($f['error']!==UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']))return lw_fail('import_csv','The CSV upload failed. Choose the file again or paste the rows below.');
        $text=(string)file_get_contents($f['tmp_name']);
    }else $text=isset($_POST['csv_text']) && is_string($_POST['csv_text'])?wp_unslash($_POST['csv_text']):'';
    if(strlen($text)>1048576)return lw_fail('import_csv','Keep the CSV under 1 MB.');
    if(!mb_check_encoding($text,'UTF-8'))$text=mb_convert_encoding($text,'UTF-8','Windows-1252');
    $rows=lw_csv_rows($text);
    if(count($rows)<2)return lw_fail('import_csv','Add a header row and at least one document.');
    if(count($rows)>501)return lw_fail('import_csv','Split the CSV into files of up to 500 documents each. Nothing has been imported.');
    $map=[];
    foreach($rows[0] as $i=>$h){
        $h=str_replace('_',' ',mb_strtolower(trim($h)));
        foreach(LW_CSV_COLUMNS as $key=>$names)if(in_array($h,$names,true) && !isset($map[$key]))$map[$key]=$i;
    }
    if(!isset($map['title'],$map['expires']))return lw_fail('import_csv','The header row needs at least a "title" and an "expires" column.');
    $cats=lw_categories($org);
    $members=[];
    foreach(lw_members($org) as $m)$members[strtolower($m->user_email)]=$m->ID;
    $room=lw_limit($org,'docs')?max(0,lw_limit($org,'docs')-lw_doc_count($org)):PHP_INT_MAX;
    $added=0;$skipped=[];
    foreach(array_slice($rows,1) as $n=>$r){
        $line=$n+2;
        $get=fn($k)=>isset($map[$k])?sanitize_text_field($r[$map[$k]]??''):'';
        $title=mb_substr($get('title'),0,140);
        $exp=lw_parse_date($get('expires'));
        if(mb_strlen($title)<2){$skipped[]='Row '.$line.': no title';continue;}
        if(!$exp){$skipped[]='Row '.$line.' ('.$title.'): expiry date "'.$get('expires').'" isn\'t a date';continue;}
        if($added>=$room){$skipped[]='Row '.$line.': your plan is full';continue;}
        $type=lw_match_type($get('type'));
        $cat=$get('category');
        $found='';
        foreach($cats as $c)if(strcasecmp($c,$cat)===0)$found=$c;
        if(!$found)$found=in_array(LW_TYPES[$type][2],$cats,true)?LW_TYPES[$type][2]:$cats[0];
        $issued=lw_parse_date($get('issued'));
        if($get('issued')!=='' && (!$issued || $issued>$exp)){$skipped[]='Row '.$line.': the issue date must be a valid date on or before expiry.';continue;}
        $he=sanitize_email($get('holder_email'));
        $owner=$members[strtolower($get('owner_email'))]??get_current_user_id();
        $id=lw_insert('doc',$org,$title,['type'=>$type,'category'=>$found,'expires'=>$exp,'issued'=>$issued,'holder_name'=>mb_substr($get('holder_name'),0,100),'holder_email'=>is_email($he)?$he:'','owner'=>$owner,'ref'=>mb_substr($get('ref'),0,60),'notes'=>'','state'=>'active']);
        if($id){$added++;lw_history($id,'Imported from CSV',get_current_user_id());}
        else $skipped[]='Row '.$line.': could not save the document';
    }
    set_transient('lw_import_'.get_current_user_id(),['added'=>$added,'skipped'=>$skipped],HOUR_IN_SECONDS);
    if($added)lw_alert($org,'import',wp_get_current_user()->display_name.' imported '.$added.' '.($added===1?'document':'documents').' from a CSV.','doc');
    lw_sweep_org($org,true);
    lw_done(lw_app_url('import'),'imported');
}
function lw_csv_cell($v){
    $v=(string)$v;
    // Stop spreadsheet apps from running a cell as a formula.
    return !is_numeric($v) && preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function lw_export(){
    $org=lw_org();
    if(!lw_can('data.export'))wp_die('Your role can\'t export documents.','Not allowed',403);
    if(!lw_limit($org,'csv'))wp_die('CSV export is on the Team and Business plans.','Upgrade needed',403);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="lapsewren-documents-'.lw_today().'.csv"');
    $out=fopen('php://output','w');
    fwrite($out,"\xEF\xBB\xBF");
    fputcsv($out,['title','type','category','holder_name','holder_email','owner_email','reference','issued','expires','days_left','status','renewal'],',','"','');
    foreach(lw_sort_by_expiry(lw_posts('doc',$org)) as $d){
        $owner=get_userdata((int)lw_meta($d,'owner'));
        $days=lw_days_until(lw_meta($d,'expires'));
        fputcsv($out,array_map('lw_csv_cell',[lw_name($d->ID),lw_type_label(lw_type($d)),lw_meta($d,'category'),lw_meta($d,'holder_name'),lw_meta($d,'holder_email'),$owner?$owner->user_email:'',lw_meta($d,'ref'),lw_meta($d,'issued'),lw_meta($d,'expires'),$days,LW_STATUS[lw_status($d)],lw_meta($d,'state')==='renewing'?'In progress':'']),',','"','');
    }
    fclose($out);
    exit;
}
// Files: the current copy (v=current), the holder's upload (v=sub) or an earlier version (v=0,1,...).
function lw_app_file(){
    $doc=lw_get('doc',(int)get_query_var('lw_id'));
    if(!$doc || !lw_can_doc($doc,'doc.view'))wp_die('You can\'t open this file.','Not allowed',403);
    $v=lw_query('v','current');
    if($v==='current')$file=lw_meta($doc,'file');
    elseif($v==='sub')$file=(lw_meta($doc,'submission')['file']??null);
    else $file=ctype_digit($v)?(lw_versions($doc)[(int)$v]['file']??null):null;
    if(!is_array($file))wp_die('This file is no longer available.','Not found',404);
    lw_send_file($file);
}

/* Demo booking */
function lw_do_demo_book(){
    if(lw_post('website')!=='')return lw_fail('demo_book','The booking could not be completed.');
    // The picker posts one "date|time" value; date and time can also come separately.
    [$date,$time]=lw_post('slot')!==''?array_pad(explode('|',lw_post('slot'),2),2,''):[lw_post('date'),lw_post('time')];
    $name=lw_post('your_name');$email=sanitize_email(lw_post('work_email'));$company=lw_post('company');
    if(!lw_demo_ok($date,$time))return lw_fail('demo_book','Pick one of the open times.');
    if(mb_strlen($name)<2)return lw_fail('demo_book','Enter your name.');
    if(!is_email($email))return lw_fail('demo_book','Enter a valid work email.');
    if(mb_strlen($company)<2)return lw_fail('demo_book','Enter your business name.');
    $id=lw_insert('demo',0,$name.', '.$company,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>$company,'docs'=>lw_post('docs_count'),'note'=>mb_substr(lw_post_text('note'),0,600)]);
    if(!$id || !lw_claim(lw_demo_key($date,$time),$id)){
        if($id)wp_delete_post($id,true);
        return lw_fail('demo_book','Someone just booked that time. Pick another one.');
    }
    $when=lw_date_label($date,'l, F j').' at '.lw_time_label($time);
    $confirmed=lw_mail($email,'Your Lapsewren demo on '.$when,'Hi '.strtok($name,' ').",\n\nYou're booked for a 25-minute Lapsewren walkthrough on ".$when.' ('.wp_timezone_string().'). We\'ll email the video link the day before. Bring a list of the documents you track today, and we\'ll set up your first reminders together.');
    lw_set($id,'confirmation_mail',$confirmed?'sent':'failed');
    lw_mail(get_option('admin_email'),'Demo booked: '.$company.' on '.$when,$name.' <'.$email.'> from '.$company.' booked a demo for '.$when.'. Documents tracked: '.(lw_post('docs_count')?:'not given').'.');
    wp_safe_redirect(add_query_arg(['done'=>'booked','when'=>rawurlencode($date.' '.$time)],lw_url('book-a-demo')));
    exit;
}
