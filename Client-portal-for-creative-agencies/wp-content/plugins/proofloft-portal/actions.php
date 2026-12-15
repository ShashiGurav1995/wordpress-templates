<?php
defined('ABSPATH') || exit;

/* Every form posts pfl_do plus a nonce named after it. Errors re-render the page with sticky values; success redirects (post/redirect/get). */
const PFL_ACTIONS=['signup','login','invite_accept','proof_save','proof_version','proof_send','proof_review','proof_comment','proof_archive','proof_restore','proof_delete',
    'project_save','project_status','project_delete','client_save','client_delete','team_invite','invite_revoke','team_role','team_remove',
    'plan_change','plan_cancel','plan_resume','settings_save','profile_save','alerts_read','review_submit','demo_book','demo_cancel'];
const PFL_PUBLIC_ACTIONS=['signup','login','invite_accept','demo_book','demo_cancel'];

add_action('template_redirect','pfl_handle',5);
function pfl_handle(){
    if($_SERVER['REQUEST_METHOD']!=='POST'){ pfl_handle_get(); return; }
    $do=pfl_post('pfl_do');
    if(!in_array($do,PFL_ACTIONS,true))return;
    if(!wp_verify_nonce($_POST['_pfl']??'','pfl_'.$do)){ pfl_error('That form expired. Please try again.'); return; }
    if(!in_array($do,PFL_PUBLIC_ACTIONS,true)&&!pfl_ws()&&$do!=='review_submit'){ wp_safe_redirect(pfl_url('login')); exit; }
    call_user_func('pfl_do_'.$do);
}

/* ---------- Feedback ---------- */
function pfl_error($msg){ $GLOBALS['pfl_error']=$msg; }
function pfl_form_error(){ return $GLOBALS['pfl_error']??''; }
function pfl_old($key,$default=''){ return isset($_POST[$key])?wp_unslash((string)$_POST[$key]):$default; }
function pfl_flash($msg,$tone='ok'){ if(get_current_user_id())update_user_meta(get_current_user_id(),'pfl_flash',[$msg,$tone]); }
function pfl_take_flash(){
    $uid=get_current_user_id(); if(!$uid)return null;
    $f=get_user_meta($uid,'pfl_flash',true);
    if($f)delete_user_meta($uid,'pfl_flash');
    return $f?:null;
}
function pfl_go($url,$msg='',$tone='ok'){ if($msg)pfl_flash($msg,$tone); wp_safe_redirect($url); exit; }
function pfl_denied(){ pfl_go(pfl_app_url(),'Your role doesn\'t allow that. Ask an owner or account manager.','warn'); }
function pfl_need($perm){ if(!pfl_can($perm))pfl_denied(); }
function pfl_need_writable($ws,$back){ if(!pfl_writable($ws))pfl_go($back,'Your plan has run out, so the workspace is read-only. An owner can pick a plan under Billing.','warn'); }

/* ---------- Abuse protection ---------- */
function pfl_ip_key(){ return md5(($_SERVER['REMOTE_ADDR']??'').wp_salt('nonce')); }
function pfl_throttle($what,$max,$window){
    $k='pfl_t_'.$what.'_'.pfl_ip_key();
    $n=(int)get_transient($k);
    if($n>=$max)return false;
    set_transient($k,$n+1,$window);
    return true;
}
/** Hidden field with a signed render time; real people take more than 2 seconds to fill a form. */
function pfl_form_time(){ $t=time(); return $t.'.'.substr(hash_hmac('sha256',(string)$t,wp_salt('nonce')),0,12); }
function pfl_human_check(){
    if(!empty($_POST['website']))return false; // honeypot
    [$t,$sig]=array_pad(explode('.',(string)($_POST['_pfl_t']??'')),2,'');
    return $sig&&hash_equals(substr(hash_hmac('sha256',(string)$t,wp_salt('nonce')),0,12),$sig)&&time()-(int)$t>=2&&time()-(int)$t<DAY_IN_SECONDS;
}

/* ---------- Auth ---------- */
function pfl_new_login($email){
    $base=sanitize_user(strstr($email,'@',true),true)?:'member';
    $login=$base; $i=2;
    while(username_exists($login))$login=$base.$i++;
    return $login;
}
function pfl_create_workspace($uid,$agency,$plan){
    $ws=wp_insert_post(['post_type'=>'pfl_workspace','post_status'=>'publish','post_title'=>$agency,'post_author'=>$uid]);
    pfl_set($ws,'plan',isset(PFL_PLANS[$plan])?$plan:'studio');
    pfl_set($ws,'cycle','month');
    pfl_set($ws,'status','trialing');
    pfl_set($ws,'trial_ends',time()+PFL_TRIAL_DAYS*DAY_IN_SECONDS);
    pfl_set($ws,'color',PFL_COLORS[0]);
    pfl_set($ws,'ws',$ws);
    update_user_meta($uid,'pfl_ws',$ws);
    update_user_meta($uid,'pfl_role','owner');
    return $ws;
}
function pfl_do_signup(){
    if(is_user_logged_in()&&pfl_ws())pfl_go(pfl_app_url());
    $agency=pfl_post('f_agency'); $name=pfl_post('your_name'); $email=sanitize_email(pfl_post('email')); $pass=(string)wp_unslash($_POST['password']??'');
    if(!pfl_human_check())return pfl_error('Please take a moment and send the form again.');
    if(!pfl_throttle('signup',6,HOUR_IN_SECONDS))return pfl_error('Too many sign-ups from this network. Try again in an hour.');
    if(mb_strlen($agency)<2)return pfl_error('Add your agency or studio name.');
    if(mb_strlen($name)<2)return pfl_error('Add your name.');
    if(!is_email($email))return pfl_error('That email address doesn\'t look right.');
    if(email_exists($email))return pfl_error('That email already has a login. Log in instead, or use a different address.');
    if(strlen($pass)<10)return pfl_error('Use a password of at least 10 characters.');
    $uid=wp_insert_user(['user_login'=>pfl_new_login($email),'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'pfl_member']);
    if(is_wp_error($uid))return pfl_error($uid->get_error_message());
    $ws=pfl_create_workspace($uid,mb_substr($agency,0,80),pfl_post('plan','studio'));
    pfl_log($ws,0,'joined',sprintf('%s created the workspace',$name),0,0,$uid);
    wp_set_current_user($uid); wp_set_auth_cookie($uid,true);
    pfl_go(pfl_app_url('',['welcome'=>1]),sprintf('Welcome to Proofloft. Your %d-day trial of %s has started.',PFL_TRIAL_DAYS,PFL_PLANS[pfl_plan(get_post($ws))]['label']));
}
function pfl_do_login(){
    if(!pfl_throttle('login',10,15*MINUTE_IN_SECONDS))return pfl_error('Too many attempts. Wait 15 minutes and try again.');
    $email=pfl_post('email'); $pass=(string)wp_unslash($_POST['password']??'');
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed||is_wp_error($signed))return pfl_error('That email and password don\'t match.');
    wp_set_current_user($signed->ID);
    $to=wp_validate_redirect(pfl_post('redirect_to'),'');
    if(!$to)$to=pfl_ws($signed->ID)?pfl_app_url():(user_can($signed,'edit_posts')?admin_url():pfl_url());
    wp_safe_redirect($to); exit;
}
function pfl_invite_find($ws_id,$token){
    $ws=get_post((int)$ws_id);
    if(!$ws||$ws->post_type!=='pfl_workspace'||!$token)return [null,null];
    foreach(pfl_invites($ws) as $k=>$inv){ if(hash_equals((string)$k,(string)$token))return [$ws,$inv]; }
    return [$ws,null];
}
function pfl_do_invite_accept(){
    [$ws,$inv]=pfl_invite_find(pfl_post('ws'),pfl_post('token'));
    if(!$inv)return pfl_error('This invitation has expired or was withdrawn. Ask for a new one.');
    $name=pfl_post('your_name'); $pass=(string)wp_unslash($_POST['password']??'');
    $existing=get_user_by('email',$inv['email']);
    if($existing){
        if(get_current_user_id()!==$existing->ID)return pfl_error('This email already has a login. Log in first, then open the invitation link again.');
        if(pfl_ws($existing->ID)&&!pfl_member_of($existing->ID,$ws))return pfl_error('Your login already belongs to another workspace. Use a different email for this one.');
        $uid=$existing->ID;
    }else{
        if(mb_strlen($name)<2)return pfl_error('Add your name.');
        if(strlen($pass)<10)return pfl_error('Use a password of at least 10 characters.');
        $uid=wp_insert_user(['user_login'=>pfl_new_login($inv['email']),'user_email'=>$inv['email'],'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'pfl_member']);
        if(is_wp_error($uid))return pfl_error($uid->get_error_message());
    }
    if($inv['role']!=='client'&&!pfl_member_of($uid,$ws)&&pfl_seats_used($ws)>=pfl_plan_info($ws)['seats'])return pfl_error('This workspace has used all its seats. Ask the owner to upgrade, then try again.');
    update_user_meta($uid,'pfl_ws',$ws->ID);
    update_user_meta($uid,'pfl_role',$inv['role']);
    update_user_meta($uid,'pfl_client',$inv['role']==='client'?(int)$inv['client']:0);
    $all=(array)pfl_meta($ws,'invites',[]); unset($all[pfl_post('token')]); pfl_set($ws->ID,'invites',$all);
    $who=pfl_user_name($uid);
    pfl_log($ws,0,'joined',sprintf('%s joined as %s',$who,PFL_ROLES[$inv['role']]),0,0,$uid);
    wp_set_current_user($uid); wp_set_auth_cookie($uid,true);
    pfl_alert($ws,pfl_members($ws,['owner','manager']),'team',sprintf('%s accepted your invitation and joined as %s',$who,PFL_ROLES[$inv['role']]),pfl_app_url('team'));
    pfl_go(pfl_app_url(),sprintf('You\'re in. Welcome to %s.',$ws->post_title));
}

/* ---------- Files ---------- */
/** Validates and moves an upload into the private folder. Returns null when nothing was sent, a string on error. */
function pfl_take_upload($field){
    $f=$_FILES[$field]??null;
    if(!$f||($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return null;
    if($f['error']!==UPLOAD_ERR_OK||!is_uploaded_file($f['tmp_name']))return 'The upload didn\'t arrive. Try a smaller file.';
    if($f['size']>PFL_MAX_UPLOAD*MB_IN_BYTES)return sprintf('Files can be up to %d MB. Share a link for bigger files.',PFL_MAX_UPLOAD);
    $check=wp_check_filetype_and_ext($f['tmp_name'],$f['name'],PFL_MIMES);
    if(!$check['type'])return 'Upload a JPG, PNG, GIF, WebP, PDF or MP4 file.';
    $safe=sanitize_file_name(wp_basename($check['proper_filename']?:$f['name']));
    $stored=bin2hex(random_bytes(10)).'-'.$safe;
    if(!move_uploaded_file($f['tmp_name'],pfl_private_dir().'/'.$stored))return 'The file couldn\'t be saved. Try again.';
    return ['file'=>$stored,'mime'=>$check['type'],'fname'=>$safe,'size'=>(int)$f['size']];
}
/** Builds a version record from the form: an uploaded file or a link. */
function pfl_version_from_form($n){
    $up=pfl_take_upload('asset');
    if(is_string($up))return $up;
    $link=esc_url_raw(pfl_post('asset_link'));
    if(!$up&&!$link)return 'Attach a file or paste a link to the work.';
    if($link&&!preg_match('#^https?://#i',$link))return 'Links need to start with https://';
    return ['n'=>$n,'by'=>get_current_user_id(),'at'=>time(),'note'=>mb_substr(pfl_post_text('version_note'),0,500),'link'=>$up?'':$link]+($up?:[]);
}

/* ---------- Proofs ---------- */
function pfl_load_proof($id,$need_see=true){
    $p=get_post((int)$id);
    if(!$p||$p->post_type!=='pfl_proof'||!pfl_in_ws($p,pfl_ws())||($need_see&&!pfl_can_see_proof($p)))pfl_go(pfl_app_url('proofs'),'That proof isn\'t available.','warn');
    return $p;
}
function pfl_send_for_review($ws,$p,$version){
    pfl_set($p->ID,'status','in_review');
    pfl_set($p->ID,'sent',time());
    pfl_log($ws,$p->ID,'status','sent version '.$version.' for review',$version);
    pfl_alert($ws,pfl_proof_clients($p),'review',sprintf('"%s" v%d is ready for your review',$p->post_title,$version),pfl_app_url('proof',['id'=>$p->ID]));
}
function pfl_do_proof_save(){
    pfl_need('edit_proofs');
    $ws=pfl_ws(); $id=(int)pfl_post('proof_id');
    $back=$id?pfl_app_url('proof',['id'=>$id]):pfl_app_url('proofs');
    pfl_need_writable($ws,$back);
    $title=mb_substr(pfl_post('item_title'),0,120);
    $project=get_post((int)pfl_post('project'));
    if(mb_strlen($title)<2)return pfl_error('Give the proof a title your client will recognise.');
    if(!$project||$project->post_type!=='pfl_project'||!pfl_in_ws($project,$ws))return pfl_error('Choose a project.');
    $kind=array_key_exists(pfl_post('kind'),PFL_KINDS)?pfl_post('kind'):'design';
    $due=pfl_post('due'); $due_ts=$due&&preg_match('/^\d{4}-\d{2}-\d{2}$/',$due)?(int)(new DateTime($due.' 17:00',wp_timezone()))->getTimestamp():0;
    $assignee=(int)pfl_post('assignee');
    if($assignee&&(!pfl_member_of($assignee,$ws)||pfl_role($assignee)==='client'))$assignee=0;
    $brief=mb_substr(pfl_post_text('brief'),0,4000);
    if($id){
        $p=pfl_load_proof($id);
        wp_update_post(['ID'=>$id,'post_title'=>$title,'post_content'=>$brief]);
        pfl_set($id,'project',$project->ID); pfl_set($id,'kind',$kind); pfl_set($id,'due',$due_ts); pfl_set($id,'assignee',$assignee);
        pfl_go(pfl_app_url('proof',['id'=>$id]),'Proof details saved.');
    }
    $v=pfl_version_from_form(1);
    if(is_string($v))return pfl_error($v);
    $id=wp_insert_post(['post_type'=>'pfl_proof','post_status'=>'publish','post_title'=>$title,'post_content'=>$brief,'post_author'=>get_current_user_id()]);
    foreach(['ws'=>$ws->ID,'project'=>$project->ID,'kind'=>$kind,'due'=>$due_ts,'assignee'=>$assignee?:get_current_user_id(),'status'=>'draft','versions'=>[$v]] as $k=>$val)pfl_set($id,$k,$val);
    $p=get_post($id);
    pfl_log($ws,$id,'created','created this proof',1,1);
    if(!empty($_POST['send_now']))pfl_send_for_review($ws,$p,1);
    pfl_go(pfl_app_url('proof',['id'=>$id]),!empty($_POST['send_now'])?'Proof created and sent to the client.':'Proof saved as a draft. Only your team can see it.');
}
function pfl_do_proof_version(){
    pfl_need('edit_proofs');
    $ws=pfl_ws(); $p=pfl_load_proof(pfl_post('proof_id'));
    $back=pfl_app_url('proof',['id'=>$p->ID]);
    pfl_need_writable($ws,$back);
    if(pfl_proof_status($p)==='archived')pfl_go($back,'Restore the proof before adding a version.','warn');
    $versions=pfl_versions($p); $n=count($versions)+1;
    $v=pfl_version_from_form($n);
    if(is_string($v))pfl_go($back,$v,'warn');
    $versions[]=$v; pfl_set($p->ID,'versions',$versions);
    pfl_log($ws,$p->ID,'version','uploaded version '.$n.($v['note']?': '.$v['note']:''),$n,empty($_POST['send_now'])?1:0);
    if(!empty($_POST['send_now']))pfl_send_for_review($ws,$p,$n);
    else pfl_set($p->ID,'status','draft');
    pfl_go(pfl_app_url('proof',['id'=>$p->ID,'v'=>$n]),!empty($_POST['send_now'])?"Version $n is with the client.":"Version $n saved as a draft.");
}
function pfl_do_proof_send(){
    pfl_need('edit_proofs');
    $ws=pfl_ws(); $p=pfl_load_proof(pfl_post('proof_id'));
    pfl_need_writable($ws,pfl_app_url('proof',['id'=>$p->ID]));
    if(!in_array(pfl_proof_status($p),['draft','changes'],true))pfl_go(pfl_app_url('proof',['id'=>$p->ID]),'Only drafts can be sent for review.','warn');
    pfl_send_for_review($ws,$p,count(pfl_versions($p)));
    pfl_go(pfl_app_url('proof',['id'=>$p->ID]),'Sent. The client has an alert and an email.');
}
function pfl_do_proof_review(){
    pfl_need('review_proofs');
    $ws=pfl_ws(); $p=pfl_load_proof(pfl_post('proof_id'));
    $back=pfl_app_url('proof',['id'=>$p->ID]);
    if(pfl_proof_status($p)!=='in_review')pfl_go($back,'This proof isn\'t waiting for a review any more.','warn');
    $decision=pfl_post('decision'); $note=mb_substr(pfl_post_text('feedback'),0,2000);
    $n=count(pfl_versions($p)); $me=pfl_user_name(get_current_user_id());
    $on_behalf=pfl_role()!=='client'?' (recorded for the client)':'';
    if($decision==='approve'){
        pfl_set($p->ID,'status','approved'); pfl_set($p->ID,'approved',time()); pfl_set($p->ID,'approved_by',get_current_user_id());
        pfl_log($ws,$p->ID,'approved','approved version '.$n.$on_behalf.($note?': '.$note:''),$n);
        pfl_alert($ws,pfl_proof_team($p),'approved',sprintf('%s approved "%s" v%d',$me,$p->post_title,$n),$back);
        pfl_go(pfl_app_url('proof',['id'=>$p->ID,'stamp'=>1]),'Approved. The team has been told.');
    }
    if($decision==='changes'){
        if(mb_strlen($note)<3)pfl_go($back,'Say what should change, so the team knows what to do next.','warn');
        pfl_set($p->ID,'status','changes');
        pfl_log($ws,$p->ID,'changes','asked for changes to version '.$n.$on_behalf.': '.$note,$n);
        pfl_alert($ws,pfl_proof_team($p),'changes',sprintf('%s asked for changes to "%s"',$me,$p->post_title),$back);
        pfl_go($back,'Changes requested. The team has your notes.');
    }
    pfl_go($back);
}
function pfl_do_proof_comment(){
    pfl_need('comment');
    $ws=pfl_ws(); $p=pfl_load_proof(pfl_post('proof_id'));
    $body=mb_substr(pfl_post_text('comment'),0,2000);
    $back=pfl_app_url('proof',['id'=>$p->ID,'v'=>(int)pfl_post('version')]).'#thread';
    if(mb_strlen($body)<1)pfl_go($back,'Write a comment first.','warn');
    $internal=!empty($_POST['internal'])&&pfl_role()!=='client';
    $pin='';
    if(pfl_post('pin_x')!==''&&pfl_post('pin_y')!==''){
        $x=max(0,min(100,(float)pfl_post('pin_x'))); $y=max(0,min(100,(float)pfl_post('pin_y')));
        $pin=round($x,1).','.round($y,1);
    }
    $n=max(1,min(count(pfl_versions($p)),(int)pfl_post('version')));
    pfl_log($ws,$p->ID,'comment',$body,$n,$internal,null,$pin);
    $to=pfl_proof_team($p);
    if(!$internal)$to=array_merge($to,pfl_proof_clients($p));
    pfl_alert($ws,$to,'comment',sprintf('%s commented on "%s"',pfl_user_name(get_current_user_id()),$p->post_title),pfl_app_url('proof',['id'=>$p->ID]));
    pfl_go($back,$internal?'Internal note added. Clients can\'t see it.':'Comment posted.');
}
function pfl_do_proof_archive(){
    pfl_need('delete_proofs');
    $p=pfl_load_proof(pfl_post('proof_id'));
    pfl_set($p->ID,'prev_status',pfl_proof_status($p)); pfl_set($p->ID,'status','archived');
    pfl_log(pfl_ws(),$p->ID,'status','archived this proof',0,1);
    pfl_go(pfl_app_url('proofs'),'Proof archived. Find it under the Archived filter.');
}
function pfl_do_proof_restore(){
    pfl_need('delete_proofs');
    $p=pfl_load_proof(pfl_post('proof_id'));
    $prev=pfl_meta($p,'prev_status','draft');
    pfl_set($p->ID,'status',$prev==='archived'?'draft':$prev);
    pfl_log(pfl_ws(),$p->ID,'status','restored this proof',0,1);
    pfl_go(pfl_app_url('proof',['id'=>$p->ID]),'Proof restored.');
}
function pfl_do_proof_delete(){
    pfl_need('delete_proofs');
    $p=pfl_load_proof(pfl_post('proof_id'));
    if(pfl_proof_status($p)!=='archived')pfl_go(pfl_app_url('proof',['id'=>$p->ID]),'Archive a proof before deleting it.','warn');
    wp_delete_post($p->ID,true);
    pfl_go(pfl_app_url('proofs',['status'=>'archived']),'Proof and its files deleted.');
}

/* ---------- Projects and clients ---------- */
function pfl_load_owned($id,$type,$back){
    $p=get_post((int)$id);
    if(!$p||$p->post_type!==$type||!pfl_in_ws($p,pfl_ws()))pfl_go($back,'That item isn\'t available.','warn');
    return $p;
}
function pfl_do_project_save(){
    pfl_need('manage_projects');
    $ws=pfl_ws(); $back=pfl_app_url('projects');
    pfl_need_writable($ws,$back);
    $id=(int)pfl_post('project_id'); $title=mb_substr(pfl_post('item_title'),0,100);
    $client=get_post((int)pfl_post('client'));
    if(mb_strlen($title)<2)return pfl_error('Name the project.');
    if(!$client||$client->post_type!=='pfl_client'||!pfl_in_ws($client,$ws))return pfl_error('Choose the client company this project is for.');
    $color=in_array(pfl_post('color'),PFL_COLORS,true)?pfl_post('color'):PFL_COLORS[1];
    if($id){ pfl_load_owned($id,'pfl_project',$back); wp_update_post(['ID'=>$id,'post_title'=>$title]); }
    else{ $id=wp_insert_post(['post_type'=>'pfl_project','post_status'=>'publish','post_title'=>$title,'post_author'=>get_current_user_id()]); pfl_set($id,'ws',$ws->ID); pfl_set($id,'state','active'); }
    pfl_set($id,'client',$client->ID); pfl_set($id,'color',$color);
    pfl_go(pfl_app_url('proofs',['project'=>$id]),'Project saved.');
}
function pfl_do_project_status(){
    pfl_need('manage_projects');
    $p=pfl_load_owned(pfl_post('project_id'),'pfl_project',pfl_app_url('projects'));
    $wrap=pfl_meta($p,'state','active')==='active';
    pfl_set($p->ID,'state',$wrap?'wrapped':'active');
    pfl_go(pfl_app_url('projects'),$wrap?'Project wrapped. Its proofs stay readable.':'Project reopened.');
}
function pfl_do_project_delete(){
    pfl_need('manage_projects');
    $ws=pfl_ws(); $p=pfl_load_owned(pfl_post('project_id'),'pfl_project',pfl_app_url('projects'));
    if(pfl_proofs($ws,['projects'=>[$p->ID],'limit'=>1]))pfl_go(pfl_app_url('projects'),'Delete or move this project\'s proofs first, or wrap the project instead.','warn');
    wp_delete_post($p->ID,true);
    pfl_go(pfl_app_url('projects'),'Project deleted.');
}
function pfl_do_client_save(){
    pfl_need('manage_clients');
    $ws=pfl_ws(); $back=pfl_app_url('clients');
    pfl_need_writable($ws,$back);
    $id=(int)pfl_post('client_id'); $name=mb_substr(pfl_post('company'),0,100);
    if(mb_strlen($name)<2)return pfl_error('Add the client company name.');
    if(!$id&&!pfl_limit_ok($ws,'clients'))return pfl_error(sprintf('Your %s plan includes %d client companies. Upgrade under Billing to add more.',pfl_plan_info($ws)['label'],pfl_plan_info($ws)['clients']));
    if($id){ pfl_load_owned($id,'pfl_client',$back); wp_update_post(['ID'=>$id,'post_title'=>$name]); }
    else{ $id=wp_insert_post(['post_type'=>'pfl_client','post_status'=>'publish','post_title'=>$name,'post_author'=>get_current_user_id()]); pfl_set($id,'ws',$ws->ID); }
    pfl_set($id,'site',esc_url_raw(pfl_post('site')));
    pfl_go($back,'Client saved. Invite their contacts from Team.');
}
function pfl_do_client_delete(){
    pfl_need('manage_clients');
    $ws=pfl_ws(); $c=pfl_load_owned(pfl_post('client_id'),'pfl_client',pfl_app_url('clients'));
    if(pfl_projects($ws,$c->ID))pfl_go(pfl_app_url('clients'),'This client still has projects. Delete those first.','warn');
    foreach(pfl_members($ws,['client']) as $u){ if(pfl_user_client($u)===$c->ID)pfl_go(pfl_app_url('clients'),'Remove this client\'s people from Team first.','warn'); }
    wp_delete_post($c->ID,true);
    pfl_go(pfl_app_url('clients'),'Client deleted.');
}

/* ---------- Team ---------- */
function pfl_do_team_invite(){
    pfl_need('manage_team');
    $ws=pfl_ws(); $back=pfl_app_url('team');
    pfl_need_writable($ws,$back);
    $email=sanitize_email(pfl_post('email')); $role=pfl_post('role'); $client=(int)pfl_post('client');
    if(!is_email($email))return pfl_error('That email address doesn\'t look right.');
    if(!isset(PFL_ROLES[$role]))return pfl_error('Choose a role.');
    if($role==='owner'&&pfl_role()!=='owner')return pfl_error('Only an owner can invite another owner.');
    if($role==='client'){ $c=get_post($client); if(!$c||$c->post_type!=='pfl_client'||!pfl_in_ws($c,$ws))return pfl_error('Choose which client company they belong to.'); }
    else $client=0;
    $u=get_user_by('email',$email);
    if($u&&pfl_member_of($u->ID,$ws))return pfl_error('That person is already in this workspace.');
    if($u&&pfl_ws($u->ID))return pfl_error('That email already belongs to another Proofloft workspace.');
    if($role!=='client'&&!pfl_limit_ok($ws,'seats'))return pfl_error(sprintf('Your %s plan has %d agency seats and they\'re all taken or invited. Clients are always free.',pfl_plan_info($ws)['label'],pfl_plan_info($ws)['seats']));
    $all=(array)pfl_meta($ws,'invites',[]);
    foreach($all as $k=>$inv){ if(($inv['email']??'')===$email)unset($all[$k]); }
    $token=wp_generate_password(32,false);
    $all[$token]=['email'=>$email,'role'=>$role,'client'=>$client,'by'=>get_current_user_id(),'at'=>time()];
    pfl_set($ws->ID,'invites',$all);
    $link=pfl_url('invite',['ws'=>(string)$ws->ID,'token'=>$token]);
    $sent=pfl_is_sample($ws)?false:wp_mail($email,sprintf('%s invited you to %s on Proofloft',pfl_user_name(get_current_user_id()),$ws->post_title),"Open this link to join as ".PFL_ROLES[$role].":\n\n$link\n\nThe link works for 14 days.");
    update_user_meta(get_current_user_id(),'pfl_last_invite',$link);
    pfl_go($back,$sent?"Invitation emailed to $email.":"Invitation created. Email isn't set up here, so copy the link below and send it yourself.");
}
function pfl_do_invite_revoke(){
    pfl_need('manage_team');
    $ws=pfl_ws(); $all=(array)pfl_meta($ws,'invites',[]);
    unset($all[pfl_post('token')]); pfl_set($ws->ID,'invites',$all);
    pfl_go(pfl_app_url('team'),'Invitation withdrawn.');
}
function pfl_owner_count($ws){ return count(pfl_members($ws,['owner'])); }
function pfl_guard_member($uid){
    $ws=pfl_ws();
    if(!pfl_member_of($uid,$ws))pfl_go(pfl_app_url('team'),'That person isn\'t in this workspace.','warn');
    if(pfl_role($uid)==='owner'&&pfl_role()!=='owner')pfl_go(pfl_app_url('team'),'Only an owner can change another owner.','warn');
    return $ws;
}
function pfl_do_team_role(){
    pfl_need('manage_team');
    $uid=(int)pfl_post('member'); $ws=pfl_guard_member($uid);
    $role=pfl_post('role'); $client=(int)pfl_post('client');
    if(!isset(PFL_ROLES[$role]))pfl_go(pfl_app_url('team'));
    if($role==='owner'&&pfl_role()!=='owner')pfl_go(pfl_app_url('team'),'Only an owner can make someone an owner.','warn');
    if(pfl_role($uid)==='owner'&&$role!=='owner'&&pfl_owner_count($ws)<2)pfl_go(pfl_app_url('team'),'A workspace needs at least one owner. Make someone else an owner first.','warn');
    if(pfl_role($uid)==='client'&&$role!=='client'&&pfl_seats_used($ws)>=pfl_plan_info($ws)['seats'])pfl_go(pfl_app_url('team'),'All agency seats are taken. Upgrade to move a client onto the team.','warn');
    if($role==='client'){ $c=get_post($client); if(!$c||$c->post_type!=='pfl_client'||!pfl_in_ws($c,$ws))pfl_go(pfl_app_url('team'),'Choose which client company they belong to.','warn'); }
    update_user_meta($uid,'pfl_role',$role);
    update_user_meta($uid,'pfl_client',$role==='client'?$client:0);
    pfl_go(pfl_app_url('team'),sprintf('%s is now %s.',pfl_user_name($uid),PFL_ROLES[$role]));
}
function pfl_do_team_remove(){
    pfl_need('manage_team');
    $uid=(int)pfl_post('member'); $ws=pfl_guard_member($uid);
    if($uid===get_current_user_id())pfl_go(pfl_app_url('team'),'You can\'t remove yourself. Ask another owner.','warn');
    if(pfl_role($uid)==='owner'&&pfl_owner_count($ws)<2)pfl_go(pfl_app_url('team'),'A workspace needs at least one owner.','warn');
    foreach(['pfl_ws','pfl_role','pfl_client'] as $k)delete_user_meta($uid,$k);
    foreach(pfl_proofs($ws,['assignee'=>$uid]) as $p)pfl_set($p->ID,'assignee',0);
    pfl_go(pfl_app_url('team'),sprintf('%s no longer has access. Their comments stay on the proofs.',pfl_user_name($uid)));
}

/* ---------- Billing ---------- */
function pfl_do_plan_change(){
    pfl_need('manage_billing');
    $ws=pfl_ws(); $plan=pfl_post('plan'); $cycle=pfl_post('cycle')==='year'?'year':'month';
    $back=pfl_app_url('billing');
    if(!isset(PFL_PLANS[$plan]))pfl_go($back);
    $info=PFL_PLANS[$plan];
    if(pfl_seats_used($ws)>$info['seats'])pfl_go($back,sprintf('%s has %d agency seats and you use %d. Remove people first.',$info['label'],$info['seats'],pfl_seats_used($ws)),'warn');
    if($info['clients']&&count(pfl_clients($ws))>$info['clients'])pfl_go($back,sprintf('%s includes %d client companies and you have %d.',$info['label'],$info['clients'],count(pfl_clients($ws))),'warn');
    $checkout=pfl_checkout_url($ws,$plan,$cycle);
    if($checkout){ wp_redirect($checkout); exit; } // A payment provider takes over and confirms through its webhook.
    pfl_set($ws->ID,'plan',$plan); pfl_set($ws->ID,'cycle',$cycle); pfl_set($ws->ID,'status','active');
    pfl_set($ws->ID,'renews',strtotime($cycle==='year'?'+1 year':'+1 month'));
    pfl_add_invoice($ws,$plan,$cycle,'Subscription started or changed');
    do_action('pfl_subscription_changed',$ws,$plan,$cycle);
    pfl_log($ws,0,'billing',sprintf('switched to %s, billed %sly',$info['label'],$cycle),0,1);
    pfl_go($back,sprintf('You\'re on %s, billed %sly.%s',$info['label'],$cycle,pfl_test_billing()?' Test mode: no card was charged.':''));
}
function pfl_do_plan_cancel(){
    pfl_need('manage_billing');
    $ws=pfl_ws();
    if(pfl_sub_status($ws)!=='active')pfl_go(pfl_app_url('billing'));
    pfl_set($ws->ID,'status','cancelled');
    do_action('pfl_subscription_changed',$ws,pfl_plan($ws),'cancel');
    pfl_go(pfl_app_url('billing'),sprintf('Cancelled. Everything works until %s, then the workspace becomes read-only.',pfl_date(pfl_meta($ws,'renews'),'j F Y')));
}
function pfl_do_plan_resume(){
    pfl_need('manage_billing');
    $ws=pfl_ws();
    if(pfl_sub_status($ws)!=='cancelled')pfl_go(pfl_app_url('billing'));
    pfl_set($ws->ID,'status','active');
    pfl_go(pfl_app_url('billing'),'Your subscription will renew as normal.');
}

/* ---------- Settings ---------- */
function pfl_do_settings_save(){
    pfl_need('manage_settings');
    $ws=pfl_ws(); $name=mb_substr(pfl_post('f_agency'),0,80);
    if(mb_strlen($name)<2)return pfl_error('Add the workspace name.');
    wp_update_post(['ID'=>$ws->ID,'post_title'=>$name]);
    if(pfl_plan_info($ws)['brand']&&in_array(pfl_post('color'),PFL_COLORS,true))pfl_set($ws->ID,'color',pfl_post('color'));
    pfl_set($ws->ID,'welcome',mb_substr(pfl_post_text('welcome'),0,300));
    pfl_go(pfl_app_url('settings'),'Workspace settings saved.');
}
function pfl_do_profile_save(){
    $uid=get_current_user_id(); $name=pfl_post('your_name');
    if(mb_strlen($name)<2)return pfl_error('Add your name.');
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    update_user_meta($uid,'pfl_mail',empty($_POST['mail'])?'0':'1');
    update_user_meta($uid,'pfl_title',mb_substr(pfl_post('job_title'),0,60));
    pfl_go(pfl_app_url('settings'),'Your profile is saved.');
}
function pfl_do_alerts_read(){
    global $wpdb;
    $wpdb->update(pfl_tables()['alerts'],['seen'=>1],['user_id'=>get_current_user_id()]);
    pfl_go(pfl_app_url('alerts'),'All caught up.');
}

/* ---------- Public: reviews and demo calls ---------- */
function pfl_do_review_submit(){
    $uid=get_current_user_id(); $back=pfl_url('reviews');
    if(!$uid||!pfl_ws())return pfl_error('Only people using a Proofloft workspace can review it.');
    if(get_posts(['post_type'=>'pfl_review','post_status'=>['publish','pending'],'author'=>$uid,'numberposts'=>1,'fields'=>'ids']))return pfl_error('You\'ve already sent a review. Thank you.');
    $rating=max(1,min(5,(int)pfl_post('rating'))); $body=mb_substr(pfl_post_text('review_body'),0,1200); $headline=mb_substr(pfl_post('headline'),0,90);
    if(mb_strlen($body)<30)return pfl_error('Write a little more: at least a couple of sentences.');
    $id=wp_insert_post(['post_type'=>'pfl_review','post_status'=>'pending','post_title'=>$headline?:'Review','post_content'=>$body,'post_author'=>$uid]);
    pfl_set($id,'rating',$rating); pfl_set($id,'agency',pfl_ws()->post_title); pfl_set($id,'role',PFL_ROLES[pfl_role()]);
    pfl_go($back.'#write','Thanks. Your review appears once our team has checked it.');
}
/** Bookable demo slots: the next 8 weekdays, four times a day, in the site's timezone. */
function pfl_demo_slots(){
    $out=[]; $tz=wp_timezone(); $day=new DateTimeImmutable('tomorrow',$tz);
    while(count($out)<8){
        if((int)$day->format('N')<6){
            $times=[];
            foreach(['10:00','11:30','14:00','15:30'] as $t){
                $ts=$day->setTime(...array_map('intval',explode(':',$t)))->getTimestamp();
                $times[$ts]=get_option('pfl_slot_'.$ts)!==false;
            }
            $out[$day->format('Y-m-d')]=$times;
        }
        $day=$day->modify('+1 day');
    }
    return $out;
}
function pfl_do_demo_book(){
    if(!pfl_human_check())return pfl_error('Please take a moment and send the form again.');
    if(!pfl_throttle('demo',5,HOUR_IN_SECONDS))return pfl_error('Too many bookings from this network. Try again later.');
    $slot=(int)pfl_post('slot'); $name=pfl_post('your_name'); $email=sanitize_email(pfl_post('email')); $agency=pfl_post('f_agency'); $size=pfl_post('team_size');
    $valid=false;
    foreach(pfl_demo_slots() as $times){ if(array_key_exists($slot,$times))$valid=true; }
    if(!$valid||$slot<time())return pfl_error('Pick one of the times shown.');
    if(mb_strlen($name)<2)return pfl_error('Add your name.');
    if(!is_email($email))return pfl_error('That email address doesn\'t look right.');
    // add_option only succeeds once per key, so two people can't take the same slot.
    if(!add_option('pfl_slot_'.$slot,'held','','no'))return pfl_error('Someone just booked that time. Please pick another.');
    $token=wp_generate_password(24,false);
    $id=wp_insert_post(['post_type'=>'pfl_demo','post_status'=>'publish','post_title'=>$name.' · '.$agency,'post_content'=>mb_substr(pfl_post_text('notes'),0,800)]);
    foreach(['slot'=>$slot,'email'=>$email,'agency'=>mb_substr($agency,0,80),'size'=>mb_substr($size,0,20),'token'=>$token,'state'=>'booked'] as $k=>$v)pfl_set($id,$k,$v);
    update_option('pfl_slot_'.$slot,$id,false);
    $when=wp_date('l j F, g:i a T',$slot);
    wp_mail($email,'Your Proofloft demo: '.$when,"Thanks, $name. We'll call you at $when.\n\nNeed to cancel? ".pfl_url('demo',['booked'=>$token]));
    wp_mail(get_option('admin_email'),'New Proofloft demo: '.$when,"$name ($email) from $agency, team of $size.");
    wp_safe_redirect(pfl_url('demo',['booked'=>$token])); exit;
}
function pfl_demo_by_token($token){
    if(strlen($token)<20)return null;
    $p=get_posts(['post_type'=>'pfl_demo','post_status'=>'publish','meta_key'=>'_pfl_token','meta_value'=>$token,'numberposts'=>1]);
    return $p[0]??null;
}
function pfl_do_demo_cancel(){
    $d=pfl_demo_by_token(pfl_post('token'));
    if(!$d||pfl_meta($d,'state')!=='booked')return pfl_error('That booking can\'t be found.');
    pfl_set($d->ID,'state','cancelled');
    delete_option('pfl_slot_'.(int)pfl_meta($d,'slot'));
    wp_safe_redirect(pfl_url('demo',['cancelled'=>1])); exit;
}

/* ---------- GET: files, alert clicks, CSV export ---------- */
function pfl_handle_get(){
    if(!is_page('app'))return;
    if(!is_user_logged_in()){
        $here=set_url_scheme('http://'.($_SERVER['HTTP_HOST']??'localhost').wp_unslash($_SERVER['REQUEST_URI']??'/'));
        wp_safe_redirect(pfl_url('login',['redirect_to'=>esc_url_raw($here)])); exit;
    }
    if(!pfl_ws())return;
    if(isset($_GET['asset']))pfl_serve_asset();
    if(pfl_query('view')==='alerts'&&($open=(int)pfl_query('open'))){
        global $wpdb; $t=pfl_tables()['alerts'];
        $a=$wpdb->get_row($wpdb->prepare("SELECT * FROM $t WHERE id=%d AND user_id=%d",$open,get_current_user_id()));
        if($a){ $wpdb->update($t,['seen'=>1],['id'=>$a->id]); wp_safe_redirect($a->url?:pfl_app_url('alerts')); exit; }
    }
    if(pfl_query('view')==='export'){
        if(!wp_verify_nonce(pfl_query('_wpnonce'),'pfl_export'))pfl_go(pfl_app_url());
        pfl_need('export');
        $ws=pfl_ws();
        if(!pfl_plan_info($ws)['export'])pfl_go(pfl_app_url('billing'),'CSV export comes with Studio and Agency.','warn');
        nocache_headers();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="proofloft-approvals-'.wp_date('Y-m-d').'.csv"');
        $out=fopen('php://output','w');
        fputcsv($out,['Proof','Project','Client','Version','Status','Approved by','Approved at','Due']);
        foreach(pfl_proofs($ws) as $p){
            $proj=get_post(pfl_meta($p,'project')); $cl=$proj?get_post(pfl_meta($proj,'client')):null;
            $row=[$p->post_title,$proj?->post_title,$cl?->post_title,count(pfl_versions($p)),PFL_STATUSES[pfl_proof_status($p)],pfl_meta($p,'approved_by')?pfl_user_name(pfl_meta($p,'approved_by')):'',pfl_date(pfl_meta($p,'approved',0),'Y-m-d H:i'),pfl_date(pfl_meta($p,'due',0),'Y-m-d')];
            fputcsv($out,array_map(fn($c)=>preg_match('/^[=+\-@]/',(string)$c)?"'".$c:$c,$row)); // no spreadsheet formulas
        }
        exit;
    }
}
function pfl_serve_asset(){
    $p=get_post((int)$_GET['asset']);
    if(!pfl_can_see_proof($p)){ status_header(404); exit; }
    $n=(int)($_GET['v']??0);
    $v=null; foreach(pfl_versions($p) as $row){ if((int)$row['n']===$n)$v=$row; }
    if(!$v||empty($v['file'])){ status_header(404); exit; }
    $path=pfl_private_dir().'/'.basename($v['file']);
    if(!is_file($path)&&!empty($v['sample']))$path=WP_PLUGIN_DIR.'/proofloft-portal/sample-files/'.basename($v['file']);
    if(!is_file($path)){ status_header(404); exit; }
    nocache_headers();
    header('Content-Type: '.$v['mime']);
    header('Content-Length: '.filesize($path));
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: '.(isset($_GET['download'])?'attachment':'inline').'; filename="'.rawurlencode($v['fname']??'proof').'"');
    readfile($path); exit;
}
