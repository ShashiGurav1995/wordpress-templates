<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with rf_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['rf_form'] so the page re-renders with what was typed. */

function rf_fail($action,$message){
    $GLOBALS['rf_form']=['action'=>$action,'error'=>$message];
    return null;
}
function rf_error($action){
    $f=$GLOBALS['rf_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function rf_old($key,$default=''){
    return isset($GLOBALS['rf_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function rf_old_text($key,$default=''){
    return isset($GLOBALS['rf_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function rf_done($url,$key){
    $hash='';
    if(($p=strpos($url,'#'))!==false){$hash=substr($url,$p);$url=substr($url,0,$p);}
    wp_safe_redirect(add_query_arg('done',$key,$url).$hash);
    exit;
}

const RF_PUBLIC_ACTIONS=['signup','login','demo_book'];
add_action('template_redirect',function(){
    if(get_query_var('rf_app') && !is_user_logged_in()){
        wp_safe_redirect(rf_url('login',['next'=>rf_app_url(get_query_var('rf_app')==='dashboard'?'':get_query_var('rf_app'),(int)get_query_var('rf_id'))]));
        exit;
    }
    if(is_user_logged_in() && rf_org() && get_query_var('rf_app')==='export')rf_export();
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['rf_action']))return;
    $action=rf_post('rf_action');
    if(!wp_verify_nonce($_POST['rf_nonce']??'','rf_form'))return rf_fail($action,'This form expired. Reload the page and try again.');
    if(in_array($action,RF_PUBLIC_ACTIONS,true)){
        $fn='rf_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return rf_fail($action,'Log in to continue.');
    if($action==='org_create')return rf_do_org_create();
    if($action==='invite_accept')return rf_do_invite_accept();
    if(!rf_org())return rf_fail($action,'You are not part of a workspace yet.');
    $fn='rf_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn))return $fn();
    return rf_fail($action,'Unknown action.');
},5);

/* Authentication */
function rf_password_ok($pass){ return strlen($pass)>=10; }
function rf_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('rf_invite_'.$token);
    $inv=$org?(rf_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function rf_join($uid,$invite,$token){
    update_user_meta($uid,'rf_org',$invite['org']);
    update_user_meta($uid,'rf_role',$invite['role']);
    $all=rf_pending_invites($invite['org']);
    unset($all[$token]);
    rf_set($invite['org'],'invites',$all);
    delete_option('rf_invite_'.$token);
    $u=get_userdata($uid);
    rf_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.RF_ROLES[$invite['role']][0].'.','admins');
}
function rf_do_signup(){
    if(rf_post('website')!=='')return rf_fail('signup','Sign-up could not be completed.');
    $name=rf_post('your_name');
    $email=sanitize_email(rf_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=rf_post('invite');
    $invite=rf_find_invite($token);
    if(mb_strlen($name)<2)return rf_fail('signup','Enter your name.');
    if(!is_email($email))return rf_fail('signup','Enter a valid work email.');
    if(email_exists($email))return rf_fail('signup','That email already has an account. Log in instead.');
    if(!rf_password_ok($pass))return rf_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return rf_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=rf_post('company');
        if(mb_strlen($company)<2)return rf_fail('signup','Enter your business name.');
        if(!isset(RF_SIZES[rf_post('team_size')]))return rf_fail('signup','Choose your team size.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'rf_member']);
    if(is_wp_error($uid))return rf_fail('signup',$uid->get_error_message());
    if($invite)rf_join($uid,$invite,$token);
    else{
        $org=rf_create_org($company,$uid,rf_post('team_size'));
        if(rf_post('plan')==='scale')rf_set($org,'plan','scale'); // Scale sign-ups trial the plan they picked.
    }
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    rf_done(rf_app_url(),$invite?'joined':'welcome');
}
function rf_do_login(){
    $email=rf_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return rf_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,rf_app_url()):rf_app_url();
    if(user_can($signed,'manage_options') && !rf_org($signed->ID))$next=admin_url('admin.php?page=replyfern');
    wp_safe_redirect($next);
    exit;
}
function rf_do_org_create(){
    if(rf_org())return rf_fail('org_create','You already belong to a workspace.');
    $company=rf_post('company');
    if(mb_strlen($company)<2)return rf_fail('org_create','Enter your business name.');
    rf_create_org($company,get_current_user_id(),isset(RF_SIZES[rf_post('team_size')])?rf_post('team_size'):'1-5');
    rf_done(rf_app_url(),'welcome');
}
function rf_do_invite_accept(){
    $token=rf_post('invite');
    $invite=rf_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return rf_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(rf_org())return rf_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return rf_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    rf_join($u->ID,$invite,$token);
    rf_done(rf_app_url(),'joined');
}

/* Conversations */
// Placeholder values for one template: each template's fields post as tvars[<template id>][].
function rf_tpl_vars($tid){
    $all=$_POST['tvars']??[];
    $v=is_array($all) && isset($all[$tid]) && is_array($all[$tid])?$all[$tid]:[];
    return array_values(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v));
}
function rf_conv_for_action($perm){
    $c=rf_get('conv',(int)rf_post('conv_id'));
    return $c && rf_can_conv($c,$perm)?$c:null;
}
function rf_conv_back($c,$key){ rf_done(rf_app_url('c',$c->ID).'#thread-end',$key); }
// Sends an approved template with its placeholders filled. Returns an error message, or ''.
function rf_send_template($conv,$tid,$vars,$uid){
    $org=(int)rf_meta($conv,'org');
    $t=rf_templates($org)[$tid]??null;
    if(!$t || $t['status']!=='approved')return 'Choose an approved template.';
    $contact=rf_conv_contact($conv);
    if($t['category']==='marketing' && $contact && rf_meta($contact,'opted_out'))return rf_name($contact->ID).' opted out of marketing messages. Send a utility template instead.';
    $need=rf_template_vars($t['body']);
    $vars=array_slice(array_map(fn($v)=>mb_substr(trim($v),0,200),$vars),0,$need);
    if(count(array_filter($vars,fn($v)=>$v!==''))<$need)return 'Fill in every placeholder in the template ('.$need.' in all).';
    $r=rf_send($conv,rf_fill_template($t['body'],$vars),$uid,['tpl'=>$t['name']]);
    if(is_wp_error($r))return 'Your WhatsApp provider refused the message: '.$r->get_error_message();
    return '';
}
function rf_do_conv_reply(){
    $c=rf_conv_for_action('reply');
    $uid=get_current_user_id();
    if(!$c)return rf_fail('conv_reply','You can\'t reply in this conversation. It may be assigned to someone else, or the contact is blocked.');
    $intent=rf_post('intent');
    if(!in_array($intent,['send','pending','resolve'],true))$intent='send';
    if(rf_post('mode')==='template'){
        if($e=rf_send_template($c,rf_post('template'),rf_tpl_vars(rf_post('template')),$uid))return rf_fail('conv_reply',$e);
    }else{
        $text=trim(mb_substr(rf_post_text('message'),0,4096));
        if($text==='')return rf_fail('conv_reply','Write a reply first.');
        if(rf_window_left($c)<=0){
            $in=rf_ts((string)rf_meta($c,'last_in'));
            return rf_fail('conv_reply',($in?'The 24-hour reply window closed '.rf_duration(time()-$in-RF_WINDOW_HOURS*HOUR_IN_SECONDS).' ago.':'This customer hasn\'t messaged you yet, so the reply window isn\'t open.').' WhatsApp only allows an approved template until they write again.');
        }
        $r=rf_send($c,$text,$uid);
        if(is_wp_error($r))return rf_fail('conv_reply','Your WhatsApp provider refused the message: '.$r->get_error_message());
        $qr=rf_post('qr');
        $org=rf_org();
        $all=rf_replies($org);
        if($qr!=='' && isset($all[$qr])){$all[$qr]['uses']=(int)($all[$qr]['uses']??0)+1;rf_set($org,'replies',$all);}
    }
    if(!rf_assignee($c))rf_assign($c,$uid,$uid);
    if($intent==='pending')rf_set_status($c,'pending',$uid);
    elseif($intent==='resolve')rf_set_status($c,'resolved',$uid);
    elseif(rf_status($c)==='resolved')rf_set_status($c,'open',$uid);
    rf_mark_seen($c,$uid);
    wp_update_post(['ID'=>$c->ID]);
    rf_conv_back($c,$intent==='resolve'?'sent_resolved':($intent==='pending'?'sent_pending':'sent'));
}
function rf_do_conv_note(){
    $c=rf_conv_for_action('note');
    $uid=get_current_user_id();
    if(!$c)return rf_fail('conv_note','You can\'t add notes here.');
    $text=trim(mb_substr(rf_post_text('note'),0,2000));
    if($text==='')return rf_fail('conv_note','Write the note first.');
    rf_add_msg($c,['dir'=>'note','text'=>$text,'by'=>$uid]);
    $org=rf_org();
    $who=rf_contact_name(rf_conv_contact($c));
    $told=[];
    foreach(rf_members($org) as $m){
        if($m->ID===$uid)continue;
        $first=strtok($m->display_name,' ');
        if($first && preg_match('/@'.preg_quote($first,'/').'\b/iu',$text)){
            $told[]=$m->ID;
            rf_alert($org,'mention',wp_get_current_user()->display_name.' mentioned you on '.$who.': "'.mb_strimwidth($text,0,90,'...').'"',(string)$m->ID,['conv'=>$c->ID]);
            rf_mail_user($m->ID,'You were mentioned on '.$who,wp_get_current_user()->display_name." wrote:\n\n\"".$text.'"',rf_app_url('c',$c->ID),$org);
        }
    }
    $to=rf_assignee($c);
    if($to && $to!==$uid && !in_array($to,$told,true))rf_alert($org,'mention',wp_get_current_user()->display_name.' left a note on '.$who.'.',(string)$to,['conv'=>$c->ID]);
    rf_conv_back($c,'noted');
}
function rf_do_conv_take(){
    $c=rf_conv_for_action('take');
    if(!$c)return rf_fail('conv_side','Someone else already took this conversation.');
    rf_assign($c,get_current_user_id(),get_current_user_id());
    rf_conv_back($c,'taken');
}
function rf_do_conv_assign(){
    $c=rf_conv_for_action('assign');
    $org=rf_org();
    if(!$c)return rf_fail('conv_side','Your role can\'t assign conversations.');
    $to=(int)rf_post('assignee');
    if($to && (!rf_is_member_of($to,$org) || !rf_can('conv.reply',$to)))return rf_fail('conv_side','Choose a teammate who can reply to customers.');
    rf_assign($c,$to,get_current_user_id());
    rf_conv_back($c,'assigned');
}
function rf_do_conv_status(){
    $c=rf_conv_for_action('status');
    $uid=get_current_user_id();
    $s=rf_post('status');
    if(!$c)return rf_fail('conv_side',rf_can_conv(rf_get('conv',(int)rf_post('conv_id')),'view')?'Only the assignee or a supervisor can change the status. Take the conversation first.':'You can\'t change this conversation.');
    if(!in_array($s,['open','pending','resolved'],true))return rf_fail('conv_side','Choose a status.');
    rf_set_status($c,$s,$uid);
    rf_conv_back($c,'status_'.$s);
}
function rf_do_conv_details(){
    $c=rf_get('conv',(int)rf_post('conv_id'));
    $org=rf_org();
    if(!$c || !rf_can_conv($c,'status'))return rf_fail('conv_side','Only the assignee or a supervisor can change these details.');
    $inbox=rf_post('inbox');
    $prio=rf_post('priority');
    if(!isset(RF_PRIORITIES[$prio]))return rf_fail('conv_side','Choose a priority.');
    if($inbox!==(string)rf_meta($c,'inbox')){
        if(!rf_can_conv($c,'assign'))return rf_fail('conv_side','Only a supervisor can move a conversation to another inbox.');
        if(!isset(rf_inboxes($org)[$inbox]))return rf_fail('conv_side','Choose an inbox.');
        rf_sys($c,wp_get_current_user()->display_name.' moved this from '.rf_meta($c,'inbox').' to '.$inbox,get_current_user_id());
        rf_set($c,'inbox',$inbox);
    }
    if($prio!==rf_priority($c)){
        rf_set($c,'priority',$prio);
        rf_sys($c,wp_get_current_user()->display_name.' set the priority to '.strtolower(RF_PRIORITIES[$prio]),get_current_user_id());
    }
    $tags=implode(', ',array_slice(array_unique(array_filter(array_map(fn($t)=>mb_strtolower(mb_substr(trim($t),0,24)),explode(',',rf_post('tags'))))),0,6));
    rf_set($c,'tags',$tags);
    rf_conv_back($c,'details');
}
function rf_do_conv_spam(){
    $c=rf_conv_for_action('delete');
    if(!$c)return rf_fail('conv_side','Your role can\'t mark spam.');
    if(rf_status($c)==='spam'){rf_set($c,'status','open');rf_sys($c,wp_get_current_user()->display_name.' took this out of spam',get_current_user_id());rf_conv_back($c,'unspam');}
    rf_set_status($c,'spam',get_current_user_id());
    rf_conv_back($c,'spam');
}
function rf_do_conv_delete(){
    $c=rf_conv_for_action('delete');
    if(!$c)return rf_fail('conv_side','Your role can\'t delete conversations.');
    if(rf_post('confirm')!=='DELETE')return rf_fail('conv_side','Type DELETE to delete the conversation and its messages for good.');
    wp_delete_post($c->ID,true);
    rf_done(rf_app_url('inbox'),'deleted');
}
// Starts a conversation from the business side. Outside a reply window only an approved template can open it.
function rf_do_conv_start(){
    $org=rf_org();
    $uid=get_current_user_id();
    if(!rf_can('conv.reply'))return rf_fail('conv_start','Your role can\'t message customers.');
    $number=rf_post('number');
    if(!rf_number($org,$number))return rf_fail('conv_start','Choose the WhatsApp number to send from. Add one under Inboxes and numbers first.');
    $contact=rf_get('contact',(int)rf_post('contact_id'));
    if(!$contact){
        $phone=rf_phone(rf_post('phone'));
        if(!$phone)return rf_fail('conv_start','Choose a contact, or enter a phone number in international format, such as +1 512 555 0123.');
        $contact=rf_contact_by_phone($org,$phone);
        if(!$contact){
            if(!rf_can('contacts.edit'))return rf_fail('conv_start','Your role can\'t add contacts.');
            $name=mb_substr(rf_post('contact_name'),0,80);
            $contact=get_post(rf_insert('contact',$org,$name?:rf_phone_label($phone),['phone'=>$phone,'created'=>current_time('mysql'),'source'=>'Added by '.wp_get_current_user()->display_name]));
        }
    }
    if(rf_meta($contact,'blocked'))return rf_fail('conv_start',rf_name($contact->ID).' is blocked. Unblock them on their contact page first.');
    $conv=rf_conv_for_contact($org,$contact->ID,$number);
    if($conv && !rf_can_conv($conv,'reply'))return rf_fail('conv_start','You already have a thread with '.rf_name($contact->ID).' and it is assigned to '.rf_member_name(rf_assignee($conv)).'.');
    if($conv && rf_window_left($conv)>0)rf_done(rf_app_url('c',$conv->ID).'#composer','window_open');
    $new=!$conv;
    if($new){
        $inbox=rf_post('inbox');
        if(!isset(rf_inboxes($org)[$inbox]))$inbox=rf_route($org,$number,'')[0];
        $conv=get_post(rf_insert('conv',$org,rf_name($contact->ID),['contact'=>$contact->ID,'number'=>$number,'inbox'=>$inbox,'assignee'=>$uid,'status'=>'pending','pending_since'=>current_time('mysql'),'priority'=>'normal','tags'=>'','msgs'=>[],'opened_at'=>current_time('mysql')]));
    }
    if($e=rf_send_template($conv,rf_post('template'),rf_tpl_vars(rf_post('template')),$uid)){
        if($new)wp_delete_post($conv->ID,true);
        return rf_fail('conv_start',$e);
    }
    if($new)rf_sys($conv,wp_get_current_user()->display_name.' started this conversation with a template',$uid);
    else{
        if(!rf_assignee($conv))rf_assign($conv,$uid,$uid);
        if(rf_status($conv)!=='pending')rf_set_status($conv,'pending',$uid);
    }
    rf_conv_back($conv,'started');
}
// Test mode: plays the customer's side of a thread.
function rf_do_conv_sim(){
    $c=rf_get('conv',(int)rf_post('conv_id'));
    if(!$c || !rf_can('inboxes.edit'))return rf_fail('conv_sim','Only owners and supervisors can use the simulator.');
    $contact=rf_conv_contact($c);
    $r=rf_receive(rf_org(),(string)rf_meta($c,'number'),rf_meta($contact,'phone'),rf_name($contact->ID),rf_post_text('sim_text'));
    if(is_string($r))return rf_fail('conv_sim',$r==='blocked'?'This contact is blocked, so their messages are dropped.':$r);
    rf_conv_back($c,'simulated');
}
function rf_do_sim_send(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('sim_send','Only owners and supervisors can use the simulator.');
    $r=rf_receive($org,rf_post('number'),rf_post('sim_phone'),rf_post('sim_name'),rf_post_text('sim_text'));
    if($r==='blocked')return rf_fail('sim_send','That contact is blocked, so the message was dropped.');
    if(is_string($r))return rf_fail('sim_send',$r);
    rf_done(rf_app_url('simulate',0,['last'=>$r]),'simulated');
}

/* Contacts */
function rf_do_contact_save(){
    $org=rf_org();
    if(!rf_can('contacts.edit'))return rf_fail('contact_save','Your role can\'t edit contacts.');
    $id=(int)rf_post('contact_id');
    $c=$id?rf_get('contact',$id):null;
    if($id && !$c)return rf_fail('contact_save','That contact no longer exists.');
    $name=mb_substr(trim(rf_post('contact_name')),0,80);
    $phone=rf_phone(rf_post('phone'));
    $email=sanitize_email(rf_post('contact_email'));
    if(mb_strlen($name)<2)return rf_fail('contact_save','Enter the contact\'s name.');
    if(!$phone)return rf_fail('contact_save','Enter the phone number in international format, such as +1 512 555 0123.');
    if(rf_post('contact_email')!=='' && !is_email($email))return rf_fail('contact_save','That email address isn\'t valid.');
    $dup=rf_contact_by_phone($org,$phone);
    if($dup && (!$c || $dup->ID!==$c->ID))return rf_fail('contact_save','That number already belongs to '.rf_name($dup->ID).'.');
    if($c && rf_meta($c,'phone')!==$phone && rf_posts('conv',$org,['fields'=>'ids','numberposts'=>1,'meta_query'=>[['key'=>'_rf_contact','value'=>$c->ID]]]))return rf_fail('contact_save','This contact already has WhatsApp conversations, so their number can\'t change. Add the new number as a new contact.');
    $tags=implode(', ',array_slice(array_unique(array_filter(array_map(fn($t)=>mb_strtolower(mb_substr(trim($t),0,24)),explode(',',rf_post('tags'))))),0,8));
    if(!$c){
        $id=rf_insert('contact',$org,$name,['phone'=>$phone,'created'=>current_time('mysql'),'source'=>'Added by '.wp_get_current_user()->display_name]);
        if(!$id)return rf_fail('contact_save','The contact couldn\'t be saved. Try again.');
    }else{
        wp_update_post(['ID'=>$id,'post_title'=>wp_slash($name)]);
        rf_set($id,'phone',$phone);
        foreach(rf_posts('conv',$org,['fields'=>'ids','meta_query'=>[['key'=>'_rf_contact','value'=>$id]]]) as $cv)wp_update_post(['ID'=>$cv,'post_title'=>wp_slash($name)]);
    }
    rf_set($id,'email',$email);
    rf_set($id,'tags',$tags);
    rf_set($id,'notes',mb_substr(rf_post_text('contact_notes'),0,1000));
    rf_done(rf_app_url('contact',$id),$c?'contact_saved':'contact_added');
}
function rf_do_contact_block(){
    $c=rf_get('contact',(int)rf_post('contact_id'));
    if(!$c || !rf_can('conv.delete'))return rf_fail('contact_manage','Your role can\'t block contacts.');
    $on=!rf_meta($c,'blocked');
    if($on)rf_set($c,'blocked',current_time('mysql'));else rf_unset($c,'blocked');
    foreach(rf_posts('conv',rf_org(),['fields'=>'ids','meta_query'=>[['key'=>'_rf_contact','value'=>$c->ID]]]) as $cv){
        rf_sys($cv,wp_get_current_user()->display_name.($on?' blocked this contact. Their new messages are dropped':' unblocked this contact'),get_current_user_id());
        if($on)rf_unset($cv,'wait_since');
    }
    rf_done(rf_app_url('contact',$c->ID),$on?'blocked':'unblocked');
}
function rf_do_contact_delete(){
    $c=rf_get('contact',(int)rf_post('contact_id'));
    if(!$c || !rf_can('conv.delete'))return rf_fail('contact_manage','Your role can\'t delete contacts.');
    if(rf_post('confirm')!=='DELETE')return rf_fail('contact_manage','Type DELETE to remove the contact and all their messages for good.');
    wp_delete_post($c->ID,true);
    rf_done(rf_app_url('contacts'),'deleted');
}

/* Quick replies and templates */
function rf_do_reply_save(){
    $org=rf_org();
    if(!rf_can('replies.edit'))return rf_fail('reply_save','Your role can\'t change quick replies.');
    $all=rf_replies($org);
    $id=rf_post('reply_id');
    if($id!=='' && !isset($all[$id]))return rf_fail('reply_save','That quick reply no longer exists.');
    if($id==='' && !rf_room($org,'replies',count($all)))return rf_fail('reply_save','Starter holds '.rf_limit($org,'replies').' quick replies. Delete one or upgrade for unlimited.');
    $short='/'.trim(preg_replace('/[^a-z0-9-]/','',strtolower(ltrim(rf_post('short'),'/'))));
    $title=mb_substr(trim(rf_post('reply_title')),0,60);
    $text=trim(mb_substr(rf_post_text('reply_text'),0,1500));
    if(strlen($short)<2 || strlen($short)>21)return rf_fail('reply_save','Give it a shortcut of letters, numbers or dashes, such as /prices.');
    if(mb_strlen($title)<2)return rf_fail('reply_save','Give it a name teammates will recognise.');
    if(mb_strlen($text)<2)return rf_fail('reply_save','Write the reply.');
    foreach($all as $k=>$r)if($k!==$id && $r['short']===$short)return rf_fail('reply_save','The shortcut '.$short.' is already used by "'.$r['title'].'".');
    if($id==='')$id=rf_next_id($org,'q');
    $all[$id]=['short'=>$short,'title'=>$title,'text'=>$text,'by'=>get_current_user_id(),'uses'=>(int)($all[$id]['uses']??0)];
    uasort($all,fn($a,$b)=>strcmp($a['short'],$b['short']));
    rf_set($org,'replies',$all);
    rf_done(rf_app_url('replies'),'reply_saved');
}
function rf_do_reply_delete(){
    $org=rf_org();
    if(!rf_can('replies.edit'))return rf_fail('reply_save','Your role can\'t change quick replies.');
    $all=rf_replies($org);
    unset($all[rf_post('reply_id')]);
    rf_set($org,'replies',$all);
    rf_done(rf_app_url('replies'),'reply_deleted');
}
function rf_do_tpl_save(){
    $org=rf_org();
    if(!rf_can('replies.edit'))return rf_fail('tpl_save','Your role can\'t change templates.');
    $all=rf_templates($org);
    $id=rf_post('tpl_id');
    if($id!=='' && !isset($all[$id]))return rf_fail('tpl_save','That template no longer exists.');
    if($id!=='' && $all[$id]['status']==='pending')return rf_fail('tpl_save','This template is waiting for approval and can\'t change until it\'s decided.');
    if($id==='' && !rf_room($org,'templates',count($all)))return rf_fail('tpl_save','Starter holds '.rf_limit($org,'templates').' templates. Delete one or upgrade for unlimited.');
    $name=trim(preg_replace('/[^a-z0-9_]/','',str_replace([' ','-'],'_',strtolower(rf_post('tpl_name')))),'_');
    $cat=rf_post('category');
    $body=trim(mb_substr(rf_post_text('body'),0,1024));
    if(strlen($name)<3)return rf_fail('tpl_save','Name the template in lowercase with underscores, such as appointment_reminder.');
    if(!isset(RF_TEMPLATE_CATS[$cat]))return rf_fail('tpl_save','Choose a category.');
    if(mb_strlen($body)<10)return rf_fail('tpl_save','Write the message. Use {{1}}, {{2}} for the parts that change.');
    $n=rf_template_vars($body);
    for($i=1;$i<=$n;$i++)if(!str_contains($body,'{{'.$i.'}}'))return rf_fail('tpl_save','Number the placeholders in order: {{1}}, then {{2}}. {{'.$i.'}} is missing.');
    if(preg_match('/^\s*\{\{\d+\}\}|\{\{\d+\}\}\s*$/',$body))return rf_fail('tpl_save','WhatsApp rejects templates that start or end with a placeholder. Add a word before or after it.');
    foreach($all as $k=>$t)if($k!==$id && $t['name']===$name)return rf_fail('tpl_save','A template called '.$name.' already exists.');
    $samples=array_slice(rf_post_list('samples'),0,$n);
    if($id==='')$id=rf_next_id($org,'t');
    $all[$id]=['name'=>$name,'category'=>$cat,'lang'=>'en','body'=>$body,'samples'=>$samples,'status'=>'draft','at'=>current_time('mysql'),'by'=>get_current_user_id(),'note'=>''];
    rf_set($org,'templates',$all);
    rf_done(rf_app_url('replies',0,['tab'=>'templates']).'#tpl-'.$id,'tpl_saved');
}
/* Templates go to WhatsApp for approval. A provider submits them by returning true (or a WP_Error) from replyfern_submit_template
 * and later calls rf_template_decided($org,$id,true|false,$note). In test mode a supervisor decides it on the Templates tab. */
function rf_template_decided($org,$id,$ok,$note=''){
    $all=rf_templates($org);
    if(!isset($all[$id]))return;
    $all[$id]['status']=$ok?'approved':'rejected';
    $all[$id]['note']=$note;
    rf_set($org,'templates',$all);
    rf_alert($org,'template','The template '.$all[$id]['name'].' was '.($ok?'approved. It can be sent now.':'rejected'.($note?': '.$note:'.')),(string)$all[$id]['by']);
}
function rf_do_tpl_submit(){
    $org=rf_org();
    if(!rf_can('replies.edit'))return rf_fail('tpl_save','Your role can\'t submit templates.');
    $all=rf_templates($org);
    $id=rf_post('tpl_id');
    if(!isset($all[$id]) || !in_array($all[$id]['status'],['draft','rejected'],true))return rf_fail('tpl_save','Only a draft or rejected template can be submitted.');
    $r=apply_filters('replyfern_submit_template',null,$org,$all[$id]);
    if(is_wp_error($r))return rf_fail('tpl_save','Your WhatsApp provider refused the template: '.$r->get_error_message());
    $all[$id]['status']='pending';
    $all[$id]['note']=$r===true?'':'test';
    rf_set($org,'templates',$all);
    rf_done(rf_app_url('replies',0,['tab'=>'templates']).'#tpl-'.$id,'tpl_submitted');
}
function rf_do_tpl_decide(){
    $org=rf_org();
    $all=rf_templates($org);
    $id=rf_post('tpl_id');
    if(!rf_can('inboxes.edit'))return rf_fail('tpl_save','Only owners and supervisors can decide templates in test mode.');
    if(!isset($all[$id]) || $all[$id]['status']!=='pending' || $all[$id]['note']!=='test')return rf_fail('tpl_save','This template isn\'t waiting for a test-mode decision.');
    $ok=rf_post('decision')==='approve';
    rf_template_decided($org,$id,$ok,$ok?'':(mb_substr(rf_post('reason'),0,200)?:'Rejected in test mode.'));
    rf_done(rf_app_url('replies',0,['tab'=>'templates']).'#tpl-'.$id,$ok?'tpl_approved':'tpl_rejected');
}
function rf_do_tpl_delete(){
    $org=rf_org();
    if(!rf_can('replies.edit'))return rf_fail('tpl_save','Your role can\'t delete templates.');
    $all=rf_templates($org);
    unset($all[rf_post('tpl_id')]);
    rf_set($org,'templates',$all);
    rf_done(rf_app_url('replies',0,['tab'=>'templates']),'tpl_deleted');
}

/* Inboxes, numbers, hours and the webhook */
function rf_do_inbox_save(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('inbox_save','Your role can\'t change inboxes.');
    $all=rf_inboxes($org);
    $was=rf_post('inbox_was');
    if($was!=='' && !isset($all[$was]))return rf_fail('inbox_save','That inbox no longer exists.');
    $name=mb_substr(trim(rf_post('inbox_name')),0,30);
    $color=rf_post('inbox_color');
    if(mb_strlen($name)<2)return rf_fail('inbox_save','Name the inbox, such as "Bookings" or "Orders".');
    if(!isset(RF_COLORS[$color]))return rf_fail('inbox_save','Choose a color.');
    if($name!==$was && isset($all[$name]))return rf_fail('inbox_save','An inbox called '.$name.' already exists.');
    if($was==='' && !rf_room($org,'inboxes',count($all)))return rf_fail('inbox_save','Starter has '.rf_limit($org,'inboxes').' inboxes. Upgrade for unlimited inboxes.');
    $auto=rf_post('auto')==='1';
    if($auto && !rf_limit($org,'auto'))return rf_fail('inbox_save','Automatic assignment is on the Scale plan.');
    $kw=implode(', ',array_slice(array_unique(array_filter(array_map(fn($k)=>mb_strtolower(mb_substr(trim($k),0,30)),explode(',',rf_post('keywords'))))),0,20));
    $entry=['color'=>$color,'about'=>mb_substr(rf_post_text('inbox_about'),0,200),'auto'=>$auto?1:0,'keywords'=>$kw];
    $out=[];
    if($was===''){$out=$all;$out[$name]=$entry;}
    else foreach($all as $k=>$v)$out[$k===$was?$name:$k]=$k===$was?$entry:$v;
    if($was!=='' && $was!==$name){
        foreach(rf_posts('conv',$org,['fields'=>'ids','meta_query'=>[['key'=>'_rf_inbox','value'=>$was]]]) as $id)rf_set($id,'inbox',$name);
        $nums=rf_numbers($org);
        foreach($nums as $k=>$n)if($n['inbox']===$was)$nums[$k]['inbox']=$name;
        rf_set($org,'numbers',$nums);
    }
    rf_set($org,'inboxes',$out);
    rf_done(rf_app_url('inboxes'),$was===''?'inbox_added':'inbox_saved');
}
function rf_do_inbox_delete(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('inbox_save','Your role can\'t change inboxes.');
    $all=rf_inboxes($org);
    $name=rf_post('inbox_was');
    if(!isset($all[$name]))return rf_fail('inbox_save','That inbox no longer exists.');
    if(count($all)<=1)return rf_fail('inbox_save','Keep at least one inbox.');
    $n=count(rf_posts('conv',$org,['fields'=>'ids','meta_query'=>[['key'=>'_rf_inbox','value'=>$name]]]));
    if($n)return rf_fail('inbox_save',$name.' still holds '.$n.' '.($n===1?'conversation':'conversations').'. Move them to another inbox first.');
    foreach(rf_numbers($org) as $num)if($num['inbox']===$name)return rf_fail('inbox_save','The number '.$num['label'].' sends new conversations to '.$name.'. Point it at another inbox first.');
    unset($all[$name]);
    rf_set($org,'inboxes',$all);
    rf_done(rf_app_url('inboxes'),'inbox_deleted');
}
function rf_do_number_save(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('number_save','Your role can\'t change numbers.');
    $all=rf_numbers($org);
    $id=rf_post('number_id');
    if($id!=='' && !isset($all[$id]))return rf_fail('number_save','That number no longer exists.');
    if($id==='' && !rf_room($org,'numbers',count($all)))return rf_fail('number_save',RF_PLANS[rf_plan($org)]['name'].' includes '.rf_limit($org,'numbers').' WhatsApp '.(rf_limit($org,'numbers')===1?'number':'numbers').'. Upgrade to add another.');
    $label=mb_substr(trim(rf_post('number_label')),0,40);
    $phone=rf_phone(rf_post('number_phone'));
    $inbox=rf_post('number_inbox');
    if(mb_strlen($label)<2)return rf_fail('number_save','Name the number, such as "Front desk" or "Downtown store".');
    if(!$phone)return rf_fail('number_save','Enter the WhatsApp Business number in international format.');
    if(!isset(rf_inboxes($org)[$inbox]))return rf_fail('number_save','Choose where new conversations go.');
    foreach($all as $k=>$n)if($k!==$id && $n['phone']===$phone)return rf_fail('number_save','That number is already connected.');
    if($id!=='' && $all[$id]['phone']!==$phone && rf_posts('conv',$org,['fields'=>'ids','numberposts'=>1,'meta_query'=>[['key'=>'_rf_number','value'=>$id]]]))return rf_fail('number_save','This number already has conversations, so it can\'t change. Add the new number separately.');
    $new=$id==='';
    if($new)$id=rf_next_id($org,'n');
    $all[$id]=['label'=>$label,'phone'=>$phone,'inbox'=>$inbox,'status'=>$all[$id]['status']??'test','added'=>$all[$id]['added']??current_time('mysql')];
    rf_set($org,'numbers',$all);
    rf_done(rf_app_url('inboxes').'#numbers',$new?'number_added':'number_saved');
}
function rf_do_number_delete(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('number_save','Your role can\'t change numbers.');
    $all=rf_numbers($org);
    $id=rf_post('number_id');
    if(!isset($all[$id]))return rf_fail('number_save','That number no longer exists.');
    $n=count(rf_posts('conv',$org,['fields'=>'ids','meta_query'=>[['key'=>'_rf_number','value'=>$id]]]));
    if($n)return rf_fail('number_save',$all[$id]['label'].' has '.$n.' '.($n===1?'conversation':'conversations').'. Delete them first, or keep the number.');
    unset($all[$id]);
    rf_set($org,'numbers',$all);
    rf_done(rf_app_url('inboxes').'#numbers','number_deleted');
}
function rf_do_hours_save(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('hours_save','Your role can\'t change business hours.');
    $days=array_values(array_intersect(array_map('intval',(array)($_POST['days']??[])),array_keys(RF_DAYS)));
    $open=rf_post('open');$close=rf_post('close');
    if(!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$open) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/',$close))return rf_fail('hours_save','Enter opening and closing times.');
    if($close<=$open)return rf_fail('hours_save','Closing time has to be after opening time.');
    $msg=trim(mb_substr(rf_post_text('away_msg'),0,600));
    $on=rf_post('away_on')==='1';
    if($on && !rf_limit($org,'hours'))return rf_fail('hours_save','Away replies are on the Growth and Scale plans.');
    if($on && mb_strlen($msg)<10)return rf_fail('hours_save','Write the away reply customers get outside your hours.');
    rf_set($org,'hours',['days'=>$days,'open'=>$open,'close'=>$close]);
    rf_set($org,'away_msg',$msg);
    rf_set($org,'away_on',$on?1:0);
    rf_done(rf_app_url('inboxes').'#hours','hours_saved');
}
function rf_do_hook_regen(){
    $org=rf_org();
    if(!rf_can('inboxes.edit'))return rf_fail('hook','Your role can\'t change the webhook.');
    if(!rf_limit($org,'hook'))return rf_fail('hook','The webhook is on the Scale plan.');
    rf_set($org,'hook_token',rf_token(32));
    rf_set($org,'hook_secret',rf_token(40));
    rf_done(rf_app_url('inboxes').'#webhook','hook_regen');
}

/* Team */
function rf_do_team_invite(){
    $org=rf_org();
    if(!rf_can('team.manage'))return rf_fail('team_invite','Your role can\'t invite teammates.');
    $email=sanitize_email(rf_post('invite_email'));
    $role=rf_post('role');
    if(!is_email($email))return rf_fail('team_invite','Enter a valid email.');
    if(!isset(RF_ROLES[$role]))return rf_fail('team_invite','Choose a role.');
    if($role==='owner' && rf_role()!=='owner')return rf_fail('team_invite','Only an owner can invite another owner.');
    foreach(rf_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return rf_fail('team_invite','That person is already on the team.');
    foreach(rf_pending_invites($org) as $i)if(strcasecmp($i['email'],$email)===0)return rf_fail('team_invite','That person already has an invite.');
    if(rf_limit($org,'seats') && rf_seats_used($org)>=rf_limit($org,'seats'))return rf_fail('team_invite','Your plan includes '.rf_limit($org,'seats').' teammates, counting open invites. Upgrade to add more.');
    $existing=get_user_by('email',$email);
    if($existing && rf_org($existing->ID))return rf_fail('team_invite','That email already belongs to another workspace.');
    $token=rf_token(24);
    $all=rf_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    rf_set($org,'invites',$all);
    update_option('rf_invite_'.$token,$org,false);
    rf_mail($email,wp_get_current_user()->display_name.' invited you to '.rf_name($org),wp_get_current_user()->display_name.' invited you to join '.rf_name($org).' on Replyfern as '.RF_ROLES[$role][0].'. Replyfern is the shared inbox where the team answers the business\'s WhatsApp messages together.',rf_url('signup',['invite'=>$token]),$org);
    rf_done(rf_app_url('team'),'invited');
}
function rf_do_invite_cancel(){
    $org=rf_org();
    if(!rf_can('team.manage'))return rf_fail('team_invite','Your role can\'t change invites.');
    $all=rf_pending_invites($org);
    $token=rf_post('token');
    if(isset($all[$token])){unset($all[$token]);rf_set($org,'invites',$all);delete_option('rf_invite_'.$token);}
    rf_done(rf_app_url('team'),'invite_cancelled');
}
function rf_owner_count($org){ return count(array_filter(rf_members($org),fn($m)=>rf_role($m->ID)==='owner')); }
function rf_do_member_role(){
    $org=rf_org();
    $uid=(int)rf_post('member');
    $role=rf_post('role');
    if(!rf_can('team.manage'))return rf_fail('team_role','Your role can\'t change roles.');
    if(!rf_is_member_of($uid,$org) || !isset(RF_ROLES[$role]))return rf_fail('team_role','Choose a teammate and a role.');
    if(rf_role()!=='owner' && ($role==='owner' || rf_role($uid)==='owner'))return rf_fail('team_role','Only an owner can change an owner\'s role or make someone an owner.');
    if(rf_role($uid)==='owner' && $role!=='owner' && rf_owner_count($org)<=1)return rf_fail('team_role','A workspace needs at least one owner. Make someone else an owner first.');
    update_user_meta($uid,'rf_role',$role);
    // A viewer can't answer customers, so their conversations go back to the queue.
    if(!in_array('conv.reply',RF_ROLES[$role][2],true))rf_release($org,$uid);
    rf_alert($org,'team','Your role is now '.RF_ROLES[$role][0].'.',(string)$uid);
    rf_done(rf_app_url('team'),'role');
}
function rf_do_member_remove(){
    $org=rf_org();
    $uid=(int)rf_post('member');
    if(!rf_can('team.manage'))return rf_fail('team_role','Your role can\'t remove teammates.');
    if(!rf_is_member_of($uid,$org))return rf_fail('team_role','That person isn\'t on the team.');
    if($uid===get_current_user_id())return rf_fail('team_role','You can\'t remove yourself.');
    if(rf_role($uid)==='owner' && rf_role()!=='owner')return rf_fail('team_role','Only an owner can remove an owner.');
    if(rf_role($uid)==='owner' && rf_owner_count($org)<=1)return rf_fail('team_role','A workspace needs at least one owner.');
    $name=rf_member_name($uid);
    rf_release($org,$uid);
    foreach(['rf_org','rf_role','rf_seen_alert','rf_mute','rf_away'] as $k)delete_user_meta($uid,$k);
    rf_alert($org,'team',$name.' was removed from the workspace. Their conversations went back to unassigned.','admins');
    rf_done(rf_app_url('team'),'removed');
}

/* Settings, profile and alerts */
function rf_do_settings_save(){
    $org=rf_org();
    if(!rf_can('settings.edit'))return rf_fail('settings_save','Your role can\'t change settings.');
    $name=rf_post('org_name');
    if(mb_strlen($name)<2)return rf_fail('settings_save','Enter the business name.');
    $sla=(int)rf_post('sla');
    if(!isset(RF_SLA_TARGETS[$sla]))return rf_fail('settings_save','Choose a first-response target.');
    $pd=(int)rf_post('pending_days');
    if(!isset(RF_PENDING_DAYS[$pd]))return rf_fail('settings_save','Choose when waiting conversations close.');
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($name)]);
    rf_set($org,'sla',$sla);
    rf_set($org,'pending_days',$pd);
    rf_set($org,'agent_scope',rf_post('agent_scope')==='mine'?'mine':'all');
    rf_set($org,'csat_on',rf_post('csat_on')==='1'?1:0);
    rf_done(rf_app_url('settings'),'settings');
}
function rf_do_profile_save(){
    $uid=get_current_user_id();
    $name=rf_post('display_name');
    if(mb_strlen($name)<2)return rf_fail('profile_save','Enter your name.');
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    if(rf_post('mute')==='1')update_user_meta($uid,'rf_mute',1);else delete_user_meta($uid,'rf_mute');
    rf_done(rf_app_url('settings').'#profile','profile');
}
function rf_do_away_toggle(){
    $uid=get_current_user_id();
    if(rf_away($uid))delete_user_meta($uid,'rf_away');else update_user_meta($uid,'rf_away',1);
    $back=isset($_POST['back']) && is_string($_POST['back'])?wp_validate_redirect(esc_url_raw(wp_unslash($_POST['back'])),rf_app_url()):rf_app_url();
    rf_done($back,rf_away($uid)?'away':'available');
}
function rf_do_alerts_read(){
    $top=rf_alerts(rf_org(),get_current_user_id(),1);
    if($top)update_user_meta(get_current_user_id(),'rf_seen_alert',$top[0]->ID);
    rf_done(rf_app_url('alerts'),'read');
}

/* Billing */
function rf_do_plan_change(){
    $org=rf_org();
    if(!rf_can('billing.manage'))return rf_fail('plan_change','Only an owner can change the plan.');
    $plan=rf_post('plan');
    $cycle=rf_post('cycle')==='year'?'year':'month';
    if(!isset(RF_PLANS[$plan]))return rf_fail('plan_change','Choose a plan.');
    if($plan===rf_plan($org) && $cycle===rf_meta($org,'cycle') && rf_meta($org,'status')!=='trialing')return rf_fail('plan_change','You are already on that plan.');
    if($why=rf_plan_fits($org,$plan))return rf_fail('plan_change',$why);
    $url=rf_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    rf_alert($org,'billing',wp_get_current_user()->display_name.' moved the workspace to '.RF_PLANS[$plan]['name'].($plan!=='starter'?', billed '.($cycle==='year'?'yearly':'monthly'):'').'.','billing');
    rf_done(rf_app_url('billing'),'plan');
}
function rf_do_plan_cancel(){
    $org=rf_org();
    if(!rf_can('billing.manage'))return rf_fail('plan_change','Only an owner can cancel.');
    if(rf_meta($org,'status')!=='active')return rf_fail('plan_change','There is no paid plan to cancel.');
    rf_set($org,'cancel_at',rf_meta($org,'period_end'));
    rf_alert($org,'billing','The '.RF_PLANS[rf_plan($org)]['name'].' plan will end on '.rf_date_label(rf_meta($org,'period_end'),'M j, Y').'.','billing');
    rf_done(rf_app_url('billing'),'cancelled_plan');
}
function rf_do_plan_resume(){
    $org=rf_org();
    if(!rf_can('billing.manage'))return rf_fail('plan_change','Only an owner can change billing.');
    rf_unset($org,'cancel_at');
    rf_done(rf_app_url('billing'),'resumed');
}

/* CSV export: conversations or contacts. */
function rf_csv_cell($v){
    $v=(string)$v;
    // Stop spreadsheet apps from running a cell as a formula.
    return !is_numeric($v) && preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function rf_csv_row($out,$row){ fputcsv($out,array_map('rf_csv_cell',$row),',','"',''); }
function rf_export(){
    $org=rf_org();
    if(!rf_limit($org,'csv'))wp_die('CSV export is on the Growth and Scale plans.','Upgrade needed',403);
    if(!rf_can('data.export'))wp_die('Your role can\'t export.','Not allowed',403);
    $what=rf_query('what')==='contacts'?'contacts':'conversations';
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="replyfern-'.$what.'-'.rf_today().'.csv"');
    $out=fopen('php://output','w');
    fwrite($out,"\xEF\xBB\xBF");
    if($what==='contacts'){
        rf_csv_row($out,['name','phone','email','tags','opted_out_of_marketing','blocked','added','source']);
        foreach(rf_posts('contact',$org,['orderby'=>'title','order'=>'ASC']) as $c)rf_csv_row($out,[rf_name($c->ID),rf_meta($c,'phone'),rf_meta($c,'email'),rf_meta($c,'tags'),rf_meta($c,'opted_out')?'Yes':'No',rf_meta($c,'blocked')?'Yes':'No',substr((string)rf_meta($c,'created'),0,10),rf_meta($c,'source')]);
    }else{
        rf_csv_row($out,['contact','phone','number','inbox','status','priority','assignee','tags','opened','last_message','messages_in','messages_out','median_first_response_seconds','rating']);
        foreach(rf_convs($org) as $c){
            $msgs=rf_msgs($c);
            $contact=rf_conv_contact($c);
            $resp=array_column(is_array(rf_meta($c,'resp'))?rf_meta($c,'resp'):[],'s');
            $num=rf_number($org,rf_meta($c,'number'));
            rf_csv_row($out,[rf_contact_name($contact),$contact?rf_meta($contact,'phone'):'',$num['label']??'',rf_meta($c,'inbox'),RF_STATUSES[rf_status($c)],RF_PRIORITIES[rf_priority($c)],rf_assignee($c)?rf_member_name(rf_assignee($c)):'',rf_meta($c,'tags'),rf_meta($c,'opened_at'),rf_meta($c,'last_at'),
                count(array_filter($msgs,fn($m)=>$m['dir']==='in')),count(array_filter($msgs,fn($m)=>$m['dir']==='out')),$resp?(int)rf_median($resp):'',rf_meta($c,'csat')]);
        }
    }
    fclose($out);
    exit;
}

/* Demo booking */
function rf_do_demo_book(){
    if(rf_post('website')!=='')return rf_fail('demo_book','The booking could not be completed.');
    // The picker posts one "date|time" value.
    [$date,$time]=array_pad(explode('|',rf_post('slot'),2),2,'');
    $name=rf_post('your_name');$email=sanitize_email(rf_post('work_email'));$company=rf_post('company');
    if(!rf_demo_ok($date,$time))return rf_fail('demo_book','Pick one of the open times.');
    if(mb_strlen($name)<2)return rf_fail('demo_book','Enter your name.');
    if(!is_email($email))return rf_fail('demo_book','Enter a valid work email.');
    if(mb_strlen($company)<2)return rf_fail('demo_book','Enter your business name.');
    $id=rf_insert('demo',0,$name.', '.$company,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>$company,'volume'=>rf_post('volume'),'note'=>mb_substr(rf_post_text('note'),0,600)]);
    if(!$id || !rf_claim(rf_demo_key($date,$time),$id)){
        if($id)wp_delete_post($id,true);
        return rf_fail('demo_book','Someone just booked that time. Pick another one.');
    }
    $when=rf_date_label($date,'l, F j').' at '.rf_time_label($time);
    $confirmed=rf_mail($email,'Your Replyfern demo on '.$when,'Hi '.strtok($name,' ').",\n\nYou're booked for a 20-minute Replyfern walkthrough on ".$when.' ('.wp_timezone_string().'). We\'ll email the video link the day before. Bring two or three real questions your customers send on WhatsApp and we\'ll set up the quick replies and inboxes for them together.');
    rf_set($id,'confirmation_mail',$confirmed?'sent':'failed');
    rf_mail(get_option('admin_email'),'Demo booked: '.$company.' on '.$when,$name.' <'.$email.'> from '.$company.' booked a demo for '.$when.'. WhatsApp messages a day: '.(rf_post('volume')?:'not given').'.');
    wp_safe_redirect(add_query_arg(['done'=>'booked','when'=>rawurlencode($date.' '.$time)],rf_url('book-a-demo')));
    exit;
}
