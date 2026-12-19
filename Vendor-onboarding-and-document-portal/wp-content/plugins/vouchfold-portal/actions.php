<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with vf_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['vf_form'] so the page re-renders with what was typed. */

function vf_fail($action,$message){
    $GLOBALS['vf_form']=['action'=>$action,'error'=>$message];
    return null;
}
function vf_error($action){
    $f=$GLOBALS['vf_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function vf_old($key,$default=''){
    return isset($GLOBALS['vf_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function vf_old_text($key,$default=''){
    return isset($GLOBALS['vf_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function vf_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

add_action('template_redirect',function(){
    if(get_query_var('vf_app') && !is_user_logged_in()){
        wp_safe_redirect(vf_url('login',['next'=>vf_app_url(get_query_var('vf_app')==='dashboard'?'':get_query_var('vf_app'),(int)get_query_var('vf_id'))]));
        exit;
    }
    if(is_user_logged_in() && vf_org()){
        if(get_query_var('vf_app')==='export')vf_export();
        if(get_query_var('vf_app')==='file')vf_app_file();
    }
    if(get_query_var('vf_portal') && get_query_var('vf_file'))vf_portal_file();
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['vf_action']))return;
    $action=vf_post('vf_action');
    if(!wp_verify_nonce($_POST['vf_nonce']??'','vf_form'))return vf_fail($action,'This form expired. Reload the page and try again.');
    $public=['signup','login','demo_book','portal_profile','portal_upload','portal_remove','portal_sign','portal_book','portal_unbook','portal_submit'];
    if(in_array($action,$public,true)){
        $fn='vf_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return vf_fail($action,'Log in to continue.');
    if($action==='org_create')return vf_do_org_create();
    if($action==='invite_accept')return vf_do_invite_accept();
    if(!vf_org())return vf_fail($action,'You are not part of a workspace yet.');
    $fn='vf_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn) && !str_starts_with($action,'portal_'))return $fn();
    return vf_fail($action,'Unknown action.');
},5);
// An upload larger than post_max_size empties $_POST entirely. Catch it so the portal can say what happened.
add_action('template_redirect',function(){
    if($_SERVER['REQUEST_METHOD']==='POST' && empty($_POST) && (int)($_SERVER['CONTENT_LENGTH']??0)>0 && get_query_var('vf_portal')){
        vf_fail('portal_upload','That file is larger than '.vf_file_size_label(vf_upload_limit()).'. Save it as a smaller PDF or photo and try again.');
    }
},4);

/* Authentication */
function vf_password_ok($pass){ return strlen($pass)>=10; }
function vf_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('vf_invite_'.$token);
    $inv=$org?(vf_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function vf_join($uid,$invite,$token){
    update_user_meta($uid,'vf_org',$invite['org']);
    update_user_meta($uid,'vf_role',$invite['role']);
    $all=vf_pending_invites($invite['org']);
    unset($all[$token]);
    vf_set($invite['org'],'invites',$all);
    delete_option('vf_invite_'.$token);
    $u=get_userdata($uid);
    vf_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.VF_ROLES[$invite['role']][0],'admins');
}
function vf_do_signup(){
    if(vf_post('website')!=='')return vf_fail('signup','Signup could not be completed.');
    $name=vf_post('your_name');
    $email=sanitize_email(vf_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=vf_post('invite');
    $invite=vf_find_invite($token);
    if(mb_strlen($name)<2)return vf_fail('signup','Enter your name.');
    if(!is_email($email))return vf_fail('signup','Enter a valid work email.');
    if(email_exists($email))return vf_fail('signup','That email already has an account. Log in instead.');
    if(!vf_password_ok($pass))return vf_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return vf_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=vf_post('company');
        $industry=vf_post('industry');
        if(mb_strlen($company)<2)return vf_fail('signup','Enter your business name.');
        if(!isset(VF_INDUSTRIES[$industry]))return vf_fail('signup','Choose your industry.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'vf_member']);
    if(is_wp_error($uid))return vf_fail('signup',$uid->get_error_message());
    if($invite)vf_join($uid,$invite,$token);
    else vf_create_org($company,$uid,$industry,['volume'=>vf_post('volume')]);
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    vf_done(vf_app_url(),$invite?'joined':'welcome');
}
function vf_do_login(){
    $email=vf_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return vf_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,vf_app_url()):vf_app_url();
    if(user_can($signed,'manage_options') && !vf_org($signed->ID))$next=admin_url('admin.php?page=vouchfold');
    wp_safe_redirect($next);
    exit;
}
function vf_do_org_create(){
    if(vf_org())return vf_fail('org_create','You already belong to a workspace.');
    $company=vf_post('company');$industry=vf_post('industry');
    if(mb_strlen($company)<2)return vf_fail('org_create','Enter your business name.');
    if(!isset(VF_INDUSTRIES[$industry]))return vf_fail('org_create','Choose your industry.');
    vf_create_org($company,get_current_user_id(),$industry);
    vf_done(vf_app_url(),'welcome');
}
function vf_do_invite_accept(){
    $token=vf_post('invite');
    $invite=vf_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return vf_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(vf_org())return vf_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return vf_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    vf_join($u->ID,$invite,$token);
    vf_done(vf_app_url(),'joined');
}

/* Vendors */
function vf_vendor_for_action(){
    $v=vf_get('vendor',(int)vf_post('vendor_id'));
    return $v && vf_can_see($v)?$v:null;
}
function vf_needs_text($vendor,$only_open=false){
    $docs=vf_current_docs($vendor);
    $lines=[];
    foreach(vf_items($vendor) as $it){
        $st=vf_doc_state($docs[$it['key']]??null);
        if($only_open && in_array($st,['uploaded','approved'],true))continue;
        $note=$st==='rejected'?' (please send a new file: '.vf_meta($docs[$it['key']],'note').')':($st==='expired'?' (expired, please upload the renewal)':'');
        $lines[]='- '.$it['label'].($it['kind']==='sign'?' (sign in the portal)':'').($it['required']?'':' (optional)').$note;
    }
    return implode("\n",$lines);
}
function vf_invite_mail($vendor,$again=false){
    $org=(int)vf_meta($vendor,'org');
    $by=get_userdata((int)$vendor->post_author);
    $msg=trim((string)vf_meta($vendor,'message'));
    $due=vf_meta($vendor,'due');
    $text='Hi '.vf_meta($vendor,'contact_name').",\n\n".($msg?$msg."\n\n":'')
        .vf_name($org).' uses a private portal to set up new vendors. It takes about ten minutes, and you can stop and come back with the same link.'
        ."\n\nWhat we need:\n".vf_needs_text($vendor,$again)
        .($due?"\n\nPlease finish by ".vf_date_label($due,'l, F j').'.':'')
        ."\n\n".($by?$by->display_name.', '.vf_name($org):vf_name($org));
    vf_mail(vf_meta($vendor,'contact_email'),($again?'Reminder: ':'').'Set up '.vf_name($vendor->ID).' as a vendor with '.vf_name($org),$text,vf_portal_url($vendor),$org);
    vf_set($vendor,'last_mail',current_time('mysql'));
}
function vf_do_vendor_invite(){
    $org=vf_org();$me=get_current_user_id();
    if(!vf_can('vendor.invite'))return vf_fail('vendor_invite','Your role can\'t invite vendors.');
    $limit=vf_limit($org,'vendors');
    if($limit && vf_vendor_count($org)>=$limit)return vf_fail('vendor_invite',VF_PLANS[vf_plan($org)]['name'].' includes up to '.$limit.' vendors. Archive vendors you no longer use, or upgrade your plan.');
    $company=mb_substr(vf_post('company'),0,100);
    $contact=mb_substr(vf_post('contact_name'),0,80);
    $email=sanitize_email(vf_post('contact_email'));
    $packets=vf_packets($org);
    $pk=vf_post('packet_key');
    $due=vf_post('due_date');
    if(mb_strlen($company)<2)return vf_fail('vendor_invite','Enter the vendor\'s company name.');
    if(mb_strlen($contact)<2)return vf_fail('vendor_invite','Enter the name of the person who will fill this in.');
    if(!is_email($email))return vf_fail('vendor_invite','Enter a valid email for the vendor contact.');
    if(!isset($packets[$pk]))return vf_fail('vendor_invite','Choose a checklist.');
    if($due!=='' && (!vf_date($due) || $due<vf_today()))return vf_fail('vendor_invite','Pick a due date that isn\'t in the past.');
    foreach(vf_posts('vendor',$org,['meta_query'=>[['key'=>'_vf_state','value'=>['archived','rejected'],'compare'=>'NOT IN']]]) as $v){
        if(strcasecmp(vf_meta($v,'contact_email'),$email)===0)return vf_fail('vendor_invite',$email.' is already the contact for '.vf_name($v->ID).'. Open that vendor instead.');
        if(strcasecmp(vf_name($v->ID),$company)===0)return vf_fail('vendor_invite',vf_name($v->ID).' is already in your vendor list.');
    }
    $terms=isset(VF_TERMS[vf_post('pay_terms')])?vf_post('pay_terms'):vf_oset($org,'terms','net30');
    $id=vf_insert('vendor',$org,$company,[
        'state'=>'invited','token'=>wp_generate_password(32,false),'contact_name'=>$contact,'contact_email'=>$email,
        'category'=>mb_substr(vf_post('category'),0,60),'packet'=>$packets[$pk]['name'],'items'=>$packets[$pk]['items'],
        'due'=>$due,'message'=>mb_substr(vf_post_text('invite_message'),0,800),'terms'=>$terms,'track1099'=>vf_post('track1099')==='1'?1:0,
        'country'=>'US','invited_at'=>current_time('mysql'),'nudges'=>0,
    ],['post_author'=>$me]);
    if(!$id)return vf_fail('vendor_invite','The vendor could not be saved. Try again.');
    $vendor=get_post($id);
    vf_history($vendor,'Invited by '.wp_get_current_user()->display_name.' with the '.$packets[$pk]['name'].' checklist',$me);
    vf_alert($org,'invited',wp_get_current_user()->display_name.' invited '.$company.' ('.$packets[$pk]['name'].')','vendor',['vendor'=>$id]);
    vf_invite_mail($vendor);
    vf_done(vf_app_url('vendor',$id),'invited');
}
function vf_can_edit_vendor($vendor){
    if(vf_can('vendor.edit'))return true;
    return vf_can('vendor.invite') && (int)$vendor->post_author===get_current_user_id() && in_array(vf_meta($vendor,'state'),VF_OPEN_STATES,true);
}
function vf_do_vendor_update(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can_edit_vendor($v))return vf_fail('vendor_update','You can\'t change this vendor.');
    $company=mb_substr(vf_post('company'),0,100);
    $contact=mb_substr(vf_post('contact_name'),0,80);
    $email=sanitize_email(vf_post('contact_email'));
    $due=vf_post('due_date');
    if(mb_strlen($company)<2 || mb_strlen($contact)<2)return vf_fail('vendor_update','Enter the company and contact names.');
    if(!is_email($email))return vf_fail('vendor_update','Enter a valid contact email.');
    if($due!=='' && !vf_date($due))return vf_fail('vendor_update','The due date doesn\'t look right.');
    $changes=[];
    if(strcasecmp(vf_meta($v,'contact_email'),$email)!==0)$changes[]='contact email to '.$email;
    if(vf_name($v->ID)!==$company)$changes[]='company name to '.$company;
    wp_update_post(['ID'=>$v->ID,'post_title'=>wp_slash($company)]);
    vf_set($v,'contact_name',$contact);
    vf_set($v,'contact_email',$email);
    vf_set($v,'category',mb_substr(vf_post('category'),0,60));
    if($due!==vf_meta($v,'due')){ vf_set($v,'due',$due); vf_set($v,'overdue_flag',0); }
    if(vf_can('vendor.edit')){
        if(isset(VF_TERMS[vf_post('pay_terms')]))vf_set($v,'terms',vf_post('pay_terms'));
        vf_set($v,'track1099',vf_post('track1099')==='1'?1:0);
    }
    vf_history($v,'Details edited by '.wp_get_current_user()->display_name.($changes?': '.implode(', ',$changes):''),get_current_user_id());
    vf_done(vf_app_url('vendor',$v->ID),'vendor_saved');
}
function vf_do_vendor_resend(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can('vendor.invite') || in_array(vf_meta($v,'state'),['rejected','archived'],true))return vf_fail('vendor_resend','You can\'t email this vendor.');
    if(get_transient('vf_resent_'.$v->ID))return vf_fail('vendor_resend','An email went to '.vf_meta($v,'contact_email').' a few minutes ago. Give them a little time.');
    set_transient('vf_resent_'.$v->ID,1,10*MINUTE_IN_SECONDS);
    vf_invite_mail($v,vf_meta($v,'state')!=='invited');
    vf_history($v,'Portal link emailed again to '.vf_meta($v,'contact_email').' by '.wp_get_current_user()->display_name,get_current_user_id());
    vf_done(vf_app_url('vendor',$v->ID),'resent');
}
function vf_do_vendor_relink(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can('vendor.edit'))return vf_fail('vendor_relink','You can\'t change this vendor\'s link.');
    vf_set($v,'token',wp_generate_password(32,false));
    vf_history($v,'New portal link created by '.wp_get_current_user()->display_name.'. The old link stopped working.',get_current_user_id());
    if(vf_post('send')==='1')vf_invite_mail($v,true);
    vf_done(vf_app_url('vendor',$v->ID),'relinked');
}
function vf_do_vendor_note(){
    $v=vf_vendor_for_action();
    $text=mb_substr(vf_post_text('note_text'),0,1000);
    if(!$v)return vf_fail('vendor_note','That vendor no longer exists.');
    if(mb_strlen(trim($text))<2)return vf_fail('vendor_note','Write a note first.');
    add_post_meta($v->ID,'_vf_event',['t'=>current_time('mysql'),'text'=>$text,'uid'=>get_current_user_id(),'who'=>'','note'=>1]);
    vf_done(vf_app_url('vendor',$v->ID,['tab'=>'activity']),'noted');
}
function vf_do_item_add(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can('vendor.edit'))return vf_fail('item_add','You can\'t change this vendor\'s checklist.');
    if(in_array(vf_meta($v,'state'),['rejected','archived'],true))return vf_fail('item_add','Reopen the vendor before asking for more documents.');
    $key=vf_post('item_type');
    $items=vf_items($v);
    if($key==='custom'){
        $label=mb_substr(vf_post('item_label'),0,60);
        if(mb_strlen($label)<3)return vf_fail('item_add','Name the document you need.');
        $key='c_'.substr(md5(strtolower($label)),0,8);
        $item=vf_item($key,vf_post('item_required')==='1',$label,vf_post('item_expires')==='1');
    }elseif(isset(VF_DOC_TYPES[$key])){
        $item=vf_item($key,vf_post('item_required')==='1');
    }else return vf_fail('item_add','Choose a document.');
    foreach($items as $it)if($it['key']===$key)return vf_fail('item_add',$item['label'].' is already on this checklist.');
    $items[]=$item;
    vf_set($v,'items',$items);
    $state=vf_meta($v,'state');
    vf_history($v,wp_get_current_user()->display_name.' asked for '.$item['label'].($item['required']?'':' (optional)'),get_current_user_id());
    if($item['required'] && $state==='submitted')vf_set($v,'state','changes');
    if($state!=='invited'){
        vf_mail(vf_meta($v,'contact_email'),vf_name(vf_org()).' needs one more document','Hi '.vf_meta($v,'contact_name').",\n\nPlease add ".$item['label'].' for '.vf_name($v->ID).' in your vendor portal.'.(vf_post_text('item_why')?"\n\n".vf_post_text('item_why'):''),vf_portal_url($v),vf_org());
    }
    vf_done(vf_app_url('vendor',$v->ID),'item_added');
}
function vf_do_item_remove(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can('vendor.edit'))return vf_fail('item_remove','You can\'t change this vendor\'s checklist.');
    $key=vf_post('item_key');
    $items=vf_items($v);
    if(count($items)<2)return vf_fail('item_remove','A checklist needs at least one item.');
    $left=array_values(array_filter($items,fn($it)=>$it['key']!==$key));
    if(count($left)===count($items))return vf_fail('item_remove','That item is not on the checklist.');
    vf_set($v,'items',$left);
    $label=current(array_filter($items,fn($it)=>$it['key']===$key))['label'];
    vf_history($v,wp_get_current_user()->display_name.' removed '.$label.' from the checklist',get_current_user_id());
    vf_done(vf_app_url('vendor',$v->ID),'item_removed');
}

/* Review */
function vf_do_doc_review(){
    $org=vf_org();$me=get_current_user_id();
    $doc=vf_get('doc',(int)vf_post('doc_id'));
    $vendor=$doc?get_post((int)vf_meta($doc,'vendor')):null;
    if(!$doc || !$vendor || !vf_can_see($vendor) || !vf_can('doc.review'))return vf_fail('doc_review','You can\'t review this document.');
    wp_cache_delete($doc->ID,'post_meta');
    if(vf_doc_state($doc)!=='uploaded')return vf_fail('doc_review','This document was already reviewed.');
    $current=vf_current_docs($vendor)[vf_meta($doc,'item')]??null;
    if(!$current || $current->ID!==$doc->ID)return vf_fail('doc_review','A newer file replaced this one. Review that instead.');
    $approve=vf_post('decision')==='approve';
    $label=vf_meta($doc,'label');
    $by=wp_get_current_user()->display_name;
    if($approve){
        $item=current(array_filter(vf_items($vendor),fn($it)=>$it['key']===vf_meta($doc,'item')));
        $exp=vf_post('expires_on');
        if($item && $item['expires']){
            if(!vf_date($exp))return vf_fail('doc_review','Enter the expiry date shown on the '.$label.'.');
            if($exp<=vf_today())return vf_fail('doc_review','That date has already passed. Reject it and ask for a current '.$label.'.');
            vf_set($doc,'expires',$exp);
            vf_set($doc,'reminded','');
        }
        vf_set($doc,'state','approved');
        vf_set($doc,'note','');
        vf_history($vendor,$label.' approved by '.$by.($item && $item['expires']?', valid until '.vf_date_label($exp,'M j, Y'):''),$me);
    }else{
        $note=mb_substr(vf_post_text('review_note'),0,400);
        if(mb_strlen(trim($note))<4)return vf_fail('doc_review','Say what\'s wrong so the vendor can fix it, for example "Our company isn\'t listed as certificate holder."');
        vf_set($doc,'state','rejected');
        vf_set($doc,'note',$note);
        vf_history($vendor,$label.' rejected by '.$by.': '.$note,$me);
        // Renewals on an approved vendor go straight back; during onboarding they are sent together with "Request changes".
        if(vf_meta($vendor,'state')==='approved')vf_mail(vf_meta($vendor,'contact_email'),'Please send a new '.$label,'Hi '.vf_meta($vendor,'contact_name').",\n\nWe couldn't accept the ".$label.' you uploaded for '.vf_name($vendor->ID).': '.$note."\n\nPlease upload a new file in your portal.",vf_portal_url($vendor),$org);
    }
    vf_set($doc,'reviewed_by',$me);
    vf_set($doc,'reviewed_at',current_time('mysql'));
    $p=vf_progress($vendor);
    if($approve && $p['all_approved'] && vf_meta($vendor,'state')==='submitted')vf_alert($org,'ready','Every document from '.vf_name($vendor->ID).' is approved. It\'s ready for final approval.','vendor',['vendor'=>$vendor->ID]);
    vf_done(vf_app_url('vendor',$vendor->ID),$approve?'doc_approved':'doc_rejected');
}
function vf_do_vendor_decide(){
    $org=vf_org();$me=get_current_user_id();
    $v=vf_vendor_for_action();
    $decision=vf_post('decision');
    $note=mb_substr(vf_post_text('decision_note'),0,800);
    if(!$v)return vf_fail('vendor_decide','That vendor no longer exists.');
    $lock='vf_lock_vendor_'.$v->ID;
    if(!vf_claim($lock,time())){
        // A lock older than 30 seconds belongs to a request that died. Clear it and try once more.
        if((int)get_option($lock)>time()-30)return vf_fail('vendor_decide','Someone else is deciding on this vendor right now. Reload in a moment.');
        delete_option($lock);
        if(!vf_claim($lock,time()))return vf_fail('vendor_decide','Someone else is deciding on this vendor right now. Reload in a moment.');
    }
    wp_cache_delete($v->ID,'post_meta');
    $state=vf_meta($v,'state');
    $by=wp_get_current_user()->display_name;
    $name=vf_name($v->ID);
    $fail=function($msg) use($lock){ delete_option($lock); return vf_fail('vendor_decide',$msg); };
    if($decision==='approve'){
        if(!vf_can_approve($v))return $fail(vf_can('vendor.approve')?'You invited this vendor, so someone else approves it. That keeps one person from adding and approving a vendor alone.':'Your role can\'t approve vendors.');
        if(!in_array($state,['submitted','changes','started'],true))return $fail('Only a vendor that has sent its details can be approved.');
        if(!vf_progress($v)['all_approved'])return $fail('Approve every required document first, and check the company details are complete.');
        vf_set($v,'state','approved');
        vf_set($v,'approved_at',current_time('mysql'));
        vf_set($v,'decided_by',$me);
        vf_history($v,'Vendor approved by '.$by.($note?': '.$note:''),$me);
        vf_alert($org,'approved',$by.' approved '.$name.'. It\'s ready for purchase orders and payments.','all',['vendor'=>$v->ID]);
        vf_mail(vf_meta($v,'contact_email'),'You\'re set up as a vendor with '.vf_name($org),'Hi '.vf_meta($v,'contact_name').",\n\nGood news: ".$name.' is approved as a vendor with '.vf_name($org).'.'.($note?"\n\n".$note:'')."\n\nKeep this link. It's where you'll upload renewals when your documents expire.",vf_portal_url($v),$org);
        $done='vendor_approved';
    }elseif($decision==='changes'){
        if(!vf_can('doc.review'))return $fail('Your role can\'t request changes.');
        if(!in_array($state,['submitted','started','changes','approved'],true))return $fail('This vendor isn\'t waiting on a review.');
        if(mb_strlen(trim($note))<5)return $fail('Write a short message to the vendor saying what to change.');
        vf_set($v,'state','changes');
        vf_set($v,'changes_note',$note);
        vf_history($v,'Changes requested by '.$by.': '.$note,$me);
        vf_alert($org,'changes',$by.' asked '.$name.' for changes','vendor',['vendor'=>$v->ID]);
        vf_mail(vf_meta($v,'contact_email'),'A few changes to your vendor setup','Hi '.vf_meta($v,'contact_name').",\n\n".$note."\n\nStill to do:\n".vf_needs_text($v,true),vf_portal_url($v),$org);
        vf_set($v,'last_mail',current_time('mysql'));
        $done='changes_sent';
    }elseif($decision==='reject'){
        if(!vf_can('vendor.approve'))return $fail('Your role can\'t reject vendors.');
        if(in_array($state,['rejected','archived'],true))return $fail('This vendor is already closed.');
        if(mb_strlen(trim($note))<5)return $fail('Give a short reason. It stays on the vendor\'s record.');
        vf_set($v,'state','rejected');
        vf_set($v,'decided_by',$me);
        vf_history($v,'Vendor rejected by '.$by.': '.$note,$me);
        vf_alert($org,'rejected',$by.' rejected '.$name,'vendor',['vendor'=>$v->ID]);
        if(vf_post('tell')==='1')vf_mail(vf_meta($v,'contact_email'),'Your vendor application with '.vf_name($org),'Hi '.vf_meta($v,'contact_name').",\n\nThank you for your time. We're not able to set up ".$name.' as a vendor right now.'."\n\n".$note,'',$org);
        $done='vendor_rejected';
    }elseif($decision==='reopen'){
        if(!vf_can('vendor.approve'))return $fail('Your role can\'t reopen vendors.');
        if(!in_array($state,['rejected','approved'],true))return $fail('This vendor is still open.');
        vf_set($v,'state','changes');
        vf_history($v,'Reopened by '.$by.($note?': '.$note:''),$me);
        $done='reopened';
    }else return $fail('Choose a decision.');
    delete_option($lock);
    vf_done(vf_app_url('vendor',$v->ID),$done);
}
function vf_do_vendor_archive(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can('vendor.delete'))return vf_fail('vendor_archive','You can\'t archive this vendor.');
    $state=vf_meta($v,'state');
    if($state==='archived'){
        $limit=vf_limit(vf_org(),'vendors');
        if($limit && vf_vendor_count(vf_org())>=$limit)return vf_fail('vendor_archive','Your plan is at its vendor limit. Archive another vendor or upgrade first.');
        vf_set($v,'state',vf_meta($v,'prev_state')?:'started');
        vf_history($v,'Restored by '.wp_get_current_user()->display_name,get_current_user_id());
        vf_done(vf_app_url('vendor',$v->ID),'restored');
    }
    vf_set($v,'prev_state',$state);
    vf_set($v,'state','archived');
    vf_history($v,'Archived by '.wp_get_current_user()->display_name.'. The portal link no longer works.',get_current_user_id());
    vf_done(vf_app_url('vendor',$v->ID),'archived');
}
function vf_do_vendor_delete(){
    $v=vf_vendor_for_action();
    if(!$v || !vf_can('vendor.delete'))return vf_fail('vendor_delete','You can\'t delete this vendor.');
    if(strcasecmp(trim(vf_post('confirm_name')),vf_name($v->ID))!==0)return vf_fail('vendor_delete','Type the vendor\'s name exactly to confirm.');
    $name=vf_name($v->ID);
    wp_delete_post($v->ID,true);
    vf_alert(vf_org(),'team',wp_get_current_user()->display_name.' deleted '.$name.' and its documents','admins');
    vf_done(vf_app_url('vendors'),'deleted');
}

/* Checklists */
function vf_do_packet_save(){
    $org=vf_org();
    if(!vf_can('packet.edit'))return vf_fail('packet_save','Your role can\'t change checklists.');
    $packets=vf_packets($org);
    $key=vf_post('packet_key');
    if($key!=='' && !isset($packets[$key]))return vf_fail('packet_save','That checklist no longer exists.');
    $limit=vf_limit($org,'packets');
    if($key==='' && $limit && count($packets)>=$limit)return vf_fail('packet_save',VF_PLANS[vf_plan($org)]['name'].' includes '.$limit.' checklist. Upgrade to Growth for as many as you need.');
    $label=mb_substr(vf_post('packet_name'),0,50);
    if(mb_strlen($label)<3)return vf_fail('packet_save','Name the checklist.');
    foreach($packets as $k=>$p)if($k!==$key && strcasecmp($p['name'],$label)===0)return vf_fail('packet_save','There\'s already a checklist called '.$label.'.');
    $on=vf_post_list('item_on');$req=vf_post_list('item_req');
    $items=[];
    foreach(array_keys(VF_DOC_TYPES) as $t)if(in_array($t,$on,true))$items[]=vf_item($t,in_array($t,$req,true));
    $labels=vf_post_list('custom_label');$exp=vf_post_list('custom_exp');$creq=vf_post_list('custom_req');
    foreach(array_slice($labels,0,3,true) as $i=>$l){
        $l=mb_substr(trim($l),0,60);
        if(mb_strlen($l)<3)continue;
        $items[]=vf_item('c_'.substr(md5(strtolower($l)),0,8),in_array((string)$i,$creq,true),$l,in_array((string)$i,$exp,true));
    }
    if(!$items)return vf_fail('packet_save','Pick at least one document or agreement.');
    if(!array_filter($items,fn($i)=>$i['required']))return vf_fail('packet_save','Make at least one item required.');
    if($key===''){
        $key=sanitize_key(str_replace(' ','-',strtolower($label)))?:'checklist';
        $base=$key;$i=1;
        while(isset($packets[$key]))$key=$base.'-'.(++$i);
    }
    $packets[$key]=['name'=>$label,'desc'=>mb_substr(vf_post('packet_desc'),0,120),'items'=>$items];
    vf_set($org,'packets',$packets);
    vf_done(vf_app_url('checklists'),'packet_saved');
}
function vf_do_packet_delete(){
    $org=vf_org();
    $key=vf_post('packet_key');
    $packets=vf_packets($org);
    if(!vf_can('packet.edit') || !isset($packets[$key]))return vf_fail('packet_delete','You can\'t remove this checklist.');
    if(count($packets)<2)return vf_fail('packet_delete','Keep at least one checklist.');
    unset($packets[$key]);
    vf_set($org,'packets',$packets);
    vf_done(vf_app_url('checklists'),'packet_deleted');
}

/* Team */
function vf_do_invite(){
    $org=vf_org();
    if(!vf_can('team.manage'))return vf_fail('invite','Your role can\'t invite teammates.');
    $email=sanitize_email(vf_post('invite_email'));
    $role=vf_post('invite_role');
    if(!is_email($email))return vf_fail('invite','Enter a valid email.');
    if(!isset(VF_ROLES[$role]) || ($role==='owner' && vf_role()!=='owner'))return vf_fail('invite','Choose a role you are allowed to give.');
    foreach(vf_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return vf_fail('invite','That person is already on the team.');
    foreach(vf_pending_invites($org) as $inv)if(strcasecmp($inv['email'],$email)===0)return vf_fail('invite','That person already has an invite.');
    if(vf_seats_used($org)>=vf_limit($org,'seats'))return vf_fail('invite',VF_PLANS[vf_plan($org)]['name'].' includes '.vf_limit($org,'seats').' teammates. Upgrade your plan to add more.');
    $token=wp_generate_password(24,false);
    $all=vf_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'date'=>current_time('mysql')];
    vf_set($org,'invites',$all);
    add_option('vf_invite_'.$token,$org,'',false);
    vf_mail($email,wp_get_current_user()->display_name.' invited you to '.vf_name($org).' on Vouchfold',
        "You've been invited to join ".vf_name($org).' on Vouchfold as '.VF_ROLES[$role][0].".\n\nAccept the invite here:",vf_url('signup',['invite'=>$token]));
    vf_done(vf_app_url('team'),'invited_member');
}
function vf_do_invite_revoke(){
    $org=vf_org();
    $token=vf_post('invite');
    $all=vf_pending_invites($org);
    if(!vf_can('team.manage') || !isset($all[$token]))return vf_fail('invite_revoke','That invite no longer exists.');
    unset($all[$token]);
    vf_set($org,'invites',$all);
    delete_option('vf_invite_'.$token);
    vf_done(vf_app_url('team'),'revoked');
}
function vf_owner_count($org){ return count(array_filter(vf_members($org),fn($u)=>vf_role($u->ID)==='owner')); }
function vf_member_target(){
    $org=vf_org();
    $uid=(int)vf_post('member');
    if(!vf_can('team.manage') || !$uid || vf_org($uid)!==$org)return null;
    // Only an owner can change another owner.
    if(vf_role($uid)==='owner' && vf_role()!=='owner')return null;
    return $uid;
}
function vf_do_member_update(){
    $uid=vf_member_target();
    $role=vf_post('member_role');
    if(!$uid || !isset(VF_ROLES[$role]) || ($role==='owner' && vf_role()!=='owner'))return vf_fail('member_update','You can\'t give that role.');
    if(vf_role($uid)==='owner' && $role!=='owner' && vf_owner_count(vf_org())<2)return vf_fail('member_update','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'vf_role',$role);
    vf_done(vf_app_url('team'),'member');
}
function vf_do_member_remove(){
    $uid=vf_member_target();
    if(!$uid || $uid===get_current_user_id())return vf_fail('member_remove','You can\'t remove this person.');
    if(vf_role($uid)==='owner' && vf_owner_count(vf_org())<2)return vf_fail('member_remove','A workspace needs at least one owner.');
    // Their vendors stay in the workspace and move to the person removing them.
    foreach(vf_posts('vendor',vf_org(),['author'=>$uid,'fields'=>'ids']) as $id)wp_update_post(['ID'=>$id,'post_author'=>get_current_user_id()]);
    foreach(['vf_org','vf_role','vf_seen_alert','vf_mute'] as $k)delete_user_meta($uid,$k);
    vf_done(vf_app_url('team'),'removed');
}

/* Profile and settings */
function vf_do_profile_save(){
    $me=get_current_user_id();
    $name=mb_substr(vf_post('display'),0,60);
    if(mb_strlen($name)<2)return vf_fail('profile_save','Enter your name.');
    wp_update_user(['ID'=>$me,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    update_user_meta($me,'vf_mute',vf_post('emails')==='1'?0:1);
    vf_done(vf_app_url('profile'),'profile');
}
function vf_do_settings_save(){
    $org=vf_org();
    if(!vf_can('settings.edit'))return vf_fail('settings_save','Your role can\'t change settings.');
    $company=mb_substr(vf_post('company'),0,80);
    $industry=vf_post('industry');
    if(mb_strlen($company)<2)return vf_fail('settings_save','Enter the business name.');
    if(!isset(VF_INDUSTRIES[$industry]))return vf_fail('settings_save','Choose your industry.');
    $cats=array_values(array_unique(array_filter(array_map(fn($t)=>mb_substr(trim($t),0,40),explode("\n",vf_post_text('categories'))))));
    $days=array_values(array_intersect(VF_DAYS,vf_post_list('kick_days')));
    $times=array_values(array_intersect(VF_KICK_TIMES,vf_post_list('kick_times')));
    $kick=vf_post('kick_on')==='1';
    if($kick && (!$days || !$times))return vf_fail('settings_save','Pick at least one day and one time for kickoff calls, or turn them off.');
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($company)]);
    foreach(['industry'=>$industry,'city'=>mb_substr(vf_post('city'),0,60),'remind_days'=>(int)vf_num(vf_post('remind_days'),7,90),'nudge'=>vf_post('nudge')==='1'?1:0,
        'kick_on'=>$kick?1:0,'kick_len'=>in_array((int)vf_post('kick_len'),[15,30,45],true)?(int)vf_post('kick_len'):30,'kick_days'=>$days,'kick_times'=>$times,
        'categories'=>array_slice($cats,0,30),'terms'=>isset(VF_TERMS[vf_post('pay_terms')])?vf_post('pay_terms'):'net30'] as $k=>$v)vf_set($org,$k,$v);
    if(vf_limit($org,'branding')){
        $color=in_array(vf_post('color'),VF_COLORS,true)?vf_post('color'):VF_COLORS[0];
        vf_set($org,'color',$color);
        vf_set($org,'welcome',mb_substr(vf_post_text('welcome'),0,400));
    }
    vf_done(vf_app_url('settings'),'settings');
}

/* Billing */
function vf_do_plan_change(){
    $org=vf_org();
    if(!vf_can('billing.manage'))return vf_fail('plan_change','Only an owner can change the plan.');
    $plan=vf_post('plan');$cycle=vf_post('cycle')==='year'?'year':'month';
    if(!isset(VF_PLANS[$plan]))return vf_fail('plan_change','Choose a plan.');
    $p=VF_PLANS[$plan];
    if(vf_seats_used($org)>$p['seats'])return vf_fail('plan_change',$p['name'].' allows '.$p['seats'].' teammates. Remove people or invites first.');
    if($p['vendors'] && vf_vendor_count($org)>$p['vendors'])return vf_fail('plan_change',$p['name'].' allows '.$p['vendors'].' vendors and you have '.vf_vendor_count($org).'. Archive some first.');
    if($p['packets'] && count(vf_packets($org))>$p['packets'])return vf_fail('plan_change',$p['name'].' allows '.$p['packets'].' checklist. Remove the others on the Checklists page first.');
    $url=vf_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    vf_alert($org,'billing','Plan changed to '.$p['name'].($plan!=='starter'?', billed '.($cycle==='year'?'yearly':'monthly'):'').' by '.wp_get_current_user()->display_name,'billing');
    vf_done(vf_app_url('billing'),'plan');
}
function vf_do_plan_cancel(){
    $org=vf_org();
    if(!vf_can('billing.manage') || vf_plan($org)==='starter')return vf_fail('plan_cancel','There is no paid plan to cancel.');
    $end=vf_meta($org,'status')==='trialing'?vf_meta($org,'trial_ends'):vf_meta($org,'period_end');
    vf_set($org,'cancel_at',$end?:vf_today());
    vf_alert($org,'billing','Plan set to cancel on '.vf_date_label($end,'M j, Y').' by '.wp_get_current_user()->display_name,'billing');
    vf_done(vf_app_url('billing'),'cancelled_plan');
}
function vf_do_plan_resume(){
    $org=vf_org();
    if(!vf_can('billing.manage'))return vf_fail('plan_resume','Only an owner can change the plan.');
    delete_post_meta($org,'_vf_cancel_at');
    vf_done(vf_app_url('billing'),'resumed');
}
function vf_do_alerts_read(){
    $a=vf_alerts(vf_org(),get_current_user_id(),1);
    if($a)update_user_meta(get_current_user_id(),'vf_seen_alert',$a[0]->ID);
    vf_done(vf_app_url('alerts'),'read');
}

/* Demo bookings from the marketing site */
function vf_do_demo_book(){
    if(vf_post('website')!=='')return vf_fail('demo_book','Booking could not be completed.');
    $date=vf_post('demo_date');$time=vf_post('demo_time');
    $name=vf_post('your_name');$email=sanitize_email(vf_post('work_email'));
    if(!vf_demo_ok($date,$time))return vf_fail('demo_book','Pick a day and a time from the calendar.');
    if(mb_strlen($name)<2)return vf_fail('demo_book','Enter your name.');
    if(!is_email($email))return vf_fail('demo_book','Enter a valid work email.');
    $key='vf_demo_'.$date.'_'.str_replace(':','',$time);
    if(!vf_claim($key,-1))return vf_fail('demo_book','Someone just booked that time. Pick another slot.');
    $id=vf_insert('demo',0,$name.', '.$date.' '.$time,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>mb_substr(vf_post('company'),0,80),
        'industry'=>isset(VF_INDUSTRIES[vf_post('industry')])?vf_post('industry'):'','volume'=>vf_post('volume'),'note'=>mb_substr(vf_post_text('demo_note'),0,600)]);
    update_option($key,$id,false);
    $when=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    vf_mail($email,'Your demo is booked',"Hi $name,\n\nYour 25-minute Vouchfold walkthrough is booked for ".$when->format('l, F j \a\t g:i a T').".\nBring the list of documents you collect from vendors today, and we'll build your first checklist together.");
    wp_mail(get_option('admin_email'),'New Vouchfold demo booking',"$name ($email) booked ".$when->format('D M j g:i a').'.');
    vf_done(vf_url('book-a-demo',['when'=>$date.' '.$time]),'booked');
}

/* Files and exports for signed-in team members */
function vf_app_file(){
    $doc=vf_get('doc',(int)get_query_var('vf_id'));
    $vendor=$doc?get_post((int)vf_meta($doc,'vendor')):null;
    if(!$doc || !$vendor || !vf_can_see($vendor) || vf_meta($doc,'kind')==='sign')wp_die('You can\'t open this file.','Not allowed',403);
    vf_send_file($doc);
}
function vf_csv_cell($v){
    $v=(string)$v;
    // Stops spreadsheet apps treating a cell as a formula.
    return preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function vf_export(){
    $org=vf_org();
    if(!wp_verify_nonce(vf_query('_wpnonce'),'vf_export') || !vf_can('reports.export'))wp_die('You can\'t export from this workspace.','Not allowed',403);
    if(!vf_limit($org,'export'))wp_die('Exports are part of the Growth and Scale plans.','Upgrade needed',403);
    $what=vf_query('what')==='documents'?'documents':'vendors';
    $rows=[];
    if($what==='vendors'){
        // Columns line up with the vendor import in common accounting software.
        $rows[]=['Vendor','Company','Contact','Email','Phone','Street','City','State','ZIP','Country','Tax ID type','Tax ID (last 4)','Track 1099','Terms','Bank','Routing number','Account (last 4)','Remittance email','Category','Status','Approved on','Checklist'];
        $states=vf_query('state')==='all'?array_keys(VF_STATES):['approved'];
        foreach(vf_posts('vendor',$org,['orderby'=>'title','order'=>'ASC','meta_query'=>[['key'=>'_vf_state','value'=>$states,'compare'=>'IN']]]) as $v){
            $rows[]=[vf_meta($v,'dba')?:vf_name($v->ID),vf_meta($v,'legal_name')?:vf_name($v->ID),vf_meta($v,'contact_name'),vf_meta($v,'contact_email'),vf_meta($v,'phone'),
                trim(vf_meta($v,'address1').' '.vf_meta($v,'address2')),vf_meta($v,'city'),vf_meta($v,'addr_state'),vf_meta($v,'zip'),vf_meta($v,'country'),
                strtoupper((string)vf_meta($v,'tax_kind')),vf_meta($v,'tax_last4')?'xxx'.vf_meta($v,'tax_last4'):'',vf_meta($v,'track1099')?'Yes':'No',VF_TERMS[vf_meta($v,'terms')]??'',
                vf_meta($v,'bank_name'),vf_meta($v,'routing'),vf_meta($v,'acct_last4')?'x'.vf_meta($v,'acct_last4'):'',vf_meta($v,'remit_email'),vf_meta($v,'category'),
                VF_STATES[vf_meta($v,'state')]??'',vf_meta($v,'approved_at')?substr(vf_meta($v,'approved_at'),0,10):'',vf_meta($v,'packet')];
        }
    }else{
        $rows[]=['Vendor','Document','Status','File','Uploaded','Expires','Days left','Reviewed by','Note'];
        foreach(vf_posts('vendor',$org,['orderby'=>'title','order'=>'ASC','meta_query'=>[['key'=>'_vf_state','value'=>'archived','compare'=>'!=']]]) as $v){
            $docs=vf_current_docs($v);
            foreach(vf_items($v) as $it){
                $d=$docs[$it['key']]??null;
                $by=$d?get_userdata((int)vf_meta($d,'reviewed_by')):null;
                $exp=$d?vf_meta($d,'expires'):'';
                $rows[]=[vf_name($v->ID),$it['label'],VF_DOC_STATES[vf_doc_state($d)]??'',$d?vf_meta($d,'filename'):'',$d?substr($d->post_date,0,10):'',$exp,$exp!==''?vf_days_until($exp):'',$by?$by->display_name:'',$d?vf_meta($d,'note'):''];
            }
        }
    }
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="vouchfold-'.$what.'-'.vf_today().'.csv"');
    $out=fopen('php://output','w');
    foreach($rows as $r)fputcsv($out,array_map('vf_csv_cell',$r),',','"','');
    fclose($out);
    exit;
}
