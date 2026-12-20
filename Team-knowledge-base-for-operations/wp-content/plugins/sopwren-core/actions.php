<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with sw_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['sw_form'] so the page re-renders with what was typed. */

function sw_fail($action,$message){
    $GLOBALS['sw_form']=['action'=>$action,'error'=>$message];
    return null;
}
function sw_error($action){
    $f=$GLOBALS['sw_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function sw_old($key,$default=''){
    return isset($GLOBALS['sw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function sw_old_text($key,$default=''){
    return isset($GLOBALS['sw_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function sw_done($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}

const SW_PUBLIC_ACTIONS=['signup','login','demo_book'];
add_action('template_redirect',function(){
    if(get_query_var('sw_app') && !is_user_logged_in()){
        wp_safe_redirect(sw_url('login',['next'=>sw_app_url(get_query_var('sw_app')==='dashboard'?'':get_query_var('sw_app'),(int)get_query_var('sw_id'))]));
        exit;
    }
    if(is_user_logged_in() && sw_org() && get_query_var('sw_app')==='export')sw_export();
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['sw_action']))return;
    $action=sw_post('sw_action');
    if(!wp_verify_nonce($_POST['sw_nonce']??'','sw_form'))return sw_fail($action,'This form expired. Reload the page and try again.');
    if(in_array($action,SW_PUBLIC_ACTIONS,true)){
        $fn='sw_do_'.$action;
        return $fn();
    }
    if(!is_user_logged_in())return sw_fail($action,'Log in to continue.');
    if($action==='org_create')return sw_do_org_create();
    if($action==='invite_accept')return sw_do_invite_accept();
    if(!sw_org())return sw_fail($action,'You are not part of a workspace yet.');
    $fn='sw_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn))return $fn();
    return sw_fail($action,'Unknown action.');
},5);

/* Authentication */
function sw_password_ok($pass){ return strlen($pass)>=10; }
function sw_find_invite($token){
    if(!$token || !preg_match('/^[A-Za-z0-9]{24}$/',$token))return null;
    $org=(int)get_option('sw_invite_'.$token);
    $inv=$org?(sw_pending_invites($org)[$token]??null):null;
    return $inv?['org'=>$org]+$inv:null;
}
function sw_join($uid,$invite,$token){
    update_user_meta($uid,'sw_org',$invite['org']);
    update_user_meta($uid,'sw_role',$invite['role']);
    $all=sw_pending_invites($invite['org']);
    unset($all[$token]);
    sw_set($invite['org'],'invites',$all);
    delete_option('sw_invite_'.$token);
    $u=get_userdata($uid);
    sw_alert($invite['org'],'team',$u->display_name.' joined the workspace as '.SW_ROLES[$invite['role']][0].'.','admins');
}
function sw_do_signup(){
    if(sw_post('website')!=='')return sw_fail('signup','Sign-up could not be completed.');
    $name=sw_post('your_name');
    $email=sanitize_email(sw_post('work_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $token=sw_post('invite');
    $invite=sw_find_invite($token);
    if(mb_strlen($name)<2)return sw_fail('signup','Enter your name.');
    if(!is_email($email))return sw_fail('signup','Enter a valid work email.');
    if(email_exists($email))return sw_fail('signup','That email already has an account. Log in instead.');
    if(!sw_password_ok($pass))return sw_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return sw_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    if(!$invite){
        $company=sw_post('company');
        if(mb_strlen($company)<2)return sw_fail('signup','Enter your business name.');
        if(!isset(SW_SIZES[sw_post('team_size')]))return sw_fail('signup','Choose your team size.');
    }
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'member';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'sw_member']);
    if(is_wp_error($uid))return sw_fail('signup',$uid->get_error_message());
    if($invite)sw_join($uid,$invite,$token);
    else{
        $org=sw_create_org($company,$uid,sw_post('team_size'));
        if(sw_post('plan')==='business')sw_set($org,'plan','business'); // Business sign-ups trial the plan they picked.
    }
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    sw_done(sw_app_url(),$invite?'joined':'welcome');
}
function sw_do_login(){
    $email=sw_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return sw_fail('login','That email and password don\'t match an account.');
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,sw_app_url()):sw_app_url();
    if(user_can($signed,'manage_options') && !sw_org($signed->ID))$next=admin_url('admin.php?page=sopwren');
    wp_safe_redirect($next);
    exit;
}
function sw_do_org_create(){
    if(sw_org())return sw_fail('org_create','You already belong to a workspace.');
    $company=sw_post('company');
    if(mb_strlen($company)<2)return sw_fail('org_create','Enter your business name.');
    sw_create_org($company,get_current_user_id(),isset(SW_SIZES[sw_post('team_size')])?sw_post('team_size'):'1-10');
    sw_done(sw_app_url(),'welcome');
}
function sw_do_invite_accept(){
    $token=sw_post('invite');
    $invite=sw_find_invite($token);
    $u=wp_get_current_user();
    if(!$invite)return sw_fail('invite_accept','This invite is no longer valid. Ask for a new one.');
    if(sw_org())return sw_fail('invite_accept','You already belong to a workspace.');
    if(strcasecmp($invite['email'],$u->user_email)!==0)return sw_fail('invite_accept','This invite was sent to '.$invite['email'].'.');
    sw_join($u->ID,$invite,$token);
    sw_done(sw_app_url(),'joined');
}

/* Documents */
function sw_doc_for_action($perm='read'){
    $d=sw_get('doc',(int)sw_post('doc_id'));
    return $d && sw_can_doc($d,$perm)?$d:null;
}
// Reads the editor's fields into a content array. Blank steps are dropped.
function sw_posted_content(&$error){
    $title=mb_substr(trim(sw_post('doc_title')),0,140);
    if(mb_strlen($title)<3){$error='Give the document a title people will search for, such as "Closing the kitchen".';return null;}
    $steps=[];
    $warn=array_map('intval',(array)($_POST['step_warn']??[]));
    foreach(sw_post_list('step_text') as $i=>$t){
        $t=mb_substr(trim($t),0,1000);
        if($t==='')continue;
        $steps[]=['t'=>$t,'w'=>in_array($i,$warn,true)?1:0];
    }
    if(count($steps)>SW_MAX_STEPS){$error='Keep a document to '.SW_MAX_STEPS.' steps. Split a longer one in two.';return null;}
    $tags=implode(', ',array_slice(array_filter(array_map(fn($t)=>mb_substr(trim($t),0,30),explode(',',sw_post('tags')))),0,8));
    return ['v'=>0,'title'=>$title,'summary'=>mb_substr(sw_post_text('summary'),0,600),'when'=>mb_substr(sw_post_text('when_text'),0,300),'steps'=>$steps,'tags'=>$tags];
}
// Document settings that aren't part of a version: space, type, owner, review interval and required reading.
function sw_save_doc_settings($doc,$org,$is_new){
    $uid=get_current_user_id();
    $space=sw_post('space');
    if(!isset(sw_spaces($org)[$space]))return 'Choose a space.';
    $type=sw_post('doc_type');
    if(!isset(SW_TYPES[$type]))return 'Choose what kind of document this is.';
    sw_set($doc,'space',$space);
    sw_set($doc,'type',$type);
    if(sw_can('doc.edit')){
        $interval=(int)sw_post('interval');
        if(!isset(SW_INTERVALS[$interval]))return 'Choose how often this document is reviewed.';
        $owner=(int)sw_post('doc_owner');
        if(!$owner || !sw_is_member_of($owner,$org) || !sw_can('doc.edit',$owner))return 'Choose an owner who can edit documents. They get the review reminders.';
        if((int)sw_meta($doc,'interval')!==$interval && sw_live($doc)){
            $base=sw_date(substr((string)sw_meta($doc,'reviewed_at'),0,10))?:sw_now();
            sw_set($doc,'review_due',$base->modify('+'.$interval.' days')->format('Y-m-d'));
            sw_unset($doc,'due_notified');
        }
        sw_set($doc,'interval',$interval);
        sw_set($doc,'owner',$owner);
    }elseif($is_new){
        sw_set($doc,'interval',(int)sw_oset($org,'interval',180));
        $lead=(int)(sw_spaces($org)[$space]['lead']??0);
        sw_set($doc,'owner',$lead && sw_is_member_of($lead,$org)?$lead:0);
    }
    if(sw_can('reads.assign')){
        $on=sw_post('reads_on')==='1';
        if($on && !sw_limit($org,'reads'))return 'Read-and-sign is on the Team and Business plans.';
        $readers=[];
        if(sw_post('audience')==='some'){
            $readers=array_values(array_filter(array_map('intval',(array)($_POST['readers']??[])),fn($id)=>sw_is_member_of($id,$org)));
            if($on && !$readers)return 'Choose who has to read it, or pick "Everyone".';
        }
        $was=(bool)sw_meta($doc,'reads_on');
        if($on)sw_set($doc,'reads_on',1);else sw_unset($doc,'reads_on');
        sw_set($doc,'readers',$readers);
        if($on && !$was && sw_live($doc)){
            if(!(int)sw_meta($doc,'ack_v'))sw_set($doc,'ack_v',sw_version($doc));
            sw_history($doc,'Made required reading'.($readers?' for '.count($readers).' people':' for everyone'),$uid);
            foreach(sw_audience(get_post($doc->ID)) as $r)if($r!==$uid && !sw_acked($doc,$r))sw_alert($org,'read',sw_name($doc->ID).' is now required reading. Read it and sign that you have.',(string)$r,['doc'=>$doc->ID]);
        }
    }
    return '';
}
function sw_do_doc_save(){
    $org=sw_org();
    $uid=get_current_user_id();
    $id=(int)sw_post('doc_id');
    $doc=$id?sw_get('doc',$id):null;
    $intent=sw_post('intent');
    if(!in_array($intent,['draft','review','publish'],true))$intent='draft';
    if($id){
        if(!$doc || !sw_can_doc($doc,'edit'))return sw_fail('doc_save',$doc && sw_work_state($doc)==='review'?'This document is in review. Pull it back before editing.':'You can\'t edit this document.');
    }else{
        if(!sw_can('doc.create'))return sw_fail('doc_save','Your role can\'t create documents.');
        if(!sw_doc_room($org))return sw_fail('doc_save','Starter holds '.sw_limit($org,'docs').' documents. Archive one or upgrade for unlimited documents.');
    }
    $err='';
    $content=sw_posted_content($err);
    if($err)return sw_fail('doc_save',$err);
    if($intent!=='draft' && !$content['steps'] && $content['summary']==='')return sw_fail('doc_save','Add a summary or at least one step before sending it on.');
    if($intent==='publish' && !sw_can_publish_direct($org,$uid))return sw_fail('doc_save','This workspace asks for a review before publishing. Send it for review instead.');
    $note=mb_substr(sw_post_text('change_note'),0,300);
    if(!$doc){
        $id=sw_insert('doc',$org,$content['title'],['author'=>$uid,'created'=>current_time('mysql'),'views'=>0]);
        if(!$id)return sw_fail('doc_save','The document couldn\'t be saved. Try again.');
        $doc=get_post($id);
        if($e=sw_save_doc_settings($doc,$org,true)){wp_delete_post($id,true);return sw_fail('doc_save',$e);}
        sw_history($doc,'Started as a draft',$uid);
    }else{
        if($e=sw_save_doc_settings($doc,$org,false))return sw_fail('doc_save',$e);
        if(!sw_work($doc))sw_history($doc,sw_live($doc)?'Started version '.(sw_version($doc)+1):'Edited the draft',$uid);
    }
    if(!sw_meta($doc,'work_by'))sw_set($doc,'work_by',$uid);
    sw_set($doc,'work',$content);
    sw_set($doc,'work_note',$note);
    if(!sw_live($doc))wp_update_post(['ID'=>$doc->ID,'post_title'=>wp_slash($content['title']),'post_content'=>wp_slash(sw_plain($content))]);
    $doc=get_post($doc->ID);
    if($intent==='publish'){
        sw_publish($doc,$uid,sw_post('reask')==='1');
        sw_done(sw_app_url('doc',$doc->ID),'published');
    }
    if($intent==='review'){
        $why=sw_send_for_review($doc,(int)sw_post('reviewer'));
        if($why)return sw_fail('doc_save',$why);
        sw_done(sw_app_url('doc',$doc->ID),'submitted');
    }
    sw_set($doc,'work_state',sw_work_state($doc)==='changes'?'changes':'draft');
    sw_done(sw_app_url('doc',$doc->ID),'saved');
}
// Publishing without a review: when the workspace allows it, or for an owner nobody else can review.
function sw_can_publish_direct($org,$uid){
    if(!sw_can('doc.publish',$uid))return false;
    if(!sw_oset($org,'review_required',1))return true;
    return !array_filter(sw_members($org),fn($m)=>$m->ID!==(int)$uid && sw_can('doc.review',$m->ID));
}
function sw_send_for_review($doc,$asked){
    $org=(int)sw_meta($doc,'org');
    $uid=get_current_user_id();
    $by=(int)sw_meta($doc,'work_by')?:$uid;
    if($asked && ($asked===$by || !sw_is_member_of($asked,$org) || !sw_can('doc.review',$asked)))return 'Choose a reviewer who can review documents, other than the author.';
    sw_set($doc,'reviewer',$asked?:sw_default_reviewer($org,(string)sw_meta($doc,'space'),$by));
    sw_set($doc,'work_state','review');
    sw_set($doc,'submitted_at',current_time('mysql'));
    sw_unset($doc,'review_note');
    $doc=get_post($doc->ID);
    $revs=sw_reviewers($doc);
    if(!$revs){
        sw_set($doc,'work_state','draft');
        return 'Nobody else in the workspace can review documents yet. Ask an owner to make someone an editor.';
    }
    $title=sw_name($doc->ID);
    $work=sw_work($doc);
    if($work && $work['title']!==$title)$title=$work['title'];
    sw_history($doc,'Sent for review'.((int)sw_meta($doc,'reviewer')?' to '.sw_member_name((int)sw_meta($doc,'reviewer')):''),$uid,'submitted');
    $to=(int)sw_meta($doc,'reviewer')?[(int)sw_meta($doc,'reviewer')]:array_slice($revs,0,6);
    foreach($to as $r){
        if($r===$uid)continue;
        sw_alert($org,'review',sw_member_name($by).' sent '.$title.' for review.',(string)$r,['doc'=>$doc->ID]);
        sw_mail_user($r,'Review requested: '.$title,sw_member_name($by).' asked you to review '.$title.'.'.(sw_meta($doc,'work_note')?"\n\nWhat changed: ".sw_meta($doc,'work_note'):''),sw_app_url('doc',$doc->ID),$org);
    }
    return '';
}
function sw_do_doc_submit(){
    $doc=sw_doc_for_action('edit');
    if(!$doc || !sw_work($doc) || !in_array(sw_work_state($doc),['draft','changes'],true))return sw_fail('doc_work','There is no draft to send for review.');
    if($why=sw_send_for_review($doc,(int)sw_post('reviewer')))return sw_fail('doc_work',$why);
    sw_done(sw_app_url('doc',$doc->ID),'submitted');
}
function sw_do_doc_withdraw(){
    $doc=sw_get('doc',(int)sw_post('doc_id'));
    $uid=get_current_user_id();
    if(!$doc || sw_work_state($doc)!=='review' || ((int)sw_meta($doc,'work_by')!==$uid && !sw_can('doc.edit')))return sw_fail('doc_work','Only the author can pull back a document in review.');
    sw_set($doc,'work_state','draft');
    sw_history($doc,'Pulled back from review',$uid);
    sw_done(sw_app_url('doc',$doc->ID),'withdrawn');
}
function sw_do_doc_approve(){
    $doc=sw_doc_for_action('review');
    if(!$doc)return sw_fail('doc_review','This document isn\'t waiting for your review.');
    $note=mb_substr(sw_post_text('review_note'),0,600);
    if($note!=='')sw_history($doc,'Review note: "'.$note.'"',get_current_user_id(),'note');
    sw_publish($doc,get_current_user_id(),sw_post('reask')==='1');
    sw_done(sw_app_url('doc',$doc->ID),'published');
}
function sw_do_doc_return(){
    $doc=sw_doc_for_action('review');
    $uid=get_current_user_id();
    if(!$doc)return sw_fail('doc_review','This document isn\'t waiting for your review.');
    $note=mb_substr(sw_post_text('review_note'),0,600);
    if(mb_strlen(trim($note))<3)return sw_fail('doc_review','Say what needs to change.');
    sw_set($doc,'work_state','changes');
    sw_set($doc,'review_note',['text'=>$note,'by'=>$uid,'at'=>current_time('mysql')]);
    sw_history($doc,'Asked for changes: "'.$note.'"',$uid,'returned');
    $by=(int)sw_meta($doc,'work_by');
    $title=(sw_work($doc)['title']??'')?:sw_name($doc->ID);
    sw_alert(sw_org(),'changes',wp_get_current_user()->display_name.' asked for changes to '.$title.': "'.$note.'"',(string)$by,['doc'=>$doc->ID]);
    sw_mail_user($by,'Changes requested: '.$title,wp_get_current_user()->display_name." asked for changes.\n\n\"".$note.'"',sw_app_url('doc',$doc->ID),sw_org());
    sw_done(sw_app_url('doc',$doc->ID),'returned');
}
// Throws away the working copy. A document that was never published goes with it.
function sw_do_doc_discard(){
    $doc=sw_get('doc',(int)sw_post('doc_id'));
    $uid=get_current_user_id();
    if(!$doc || !sw_work($doc))return sw_fail('doc_work','There is no draft to discard.');
    if((int)sw_meta($doc,'work_by')!==$uid && !sw_can('doc.edit'))return sw_fail('doc_work','Only the author or an editor can discard this draft.');
    if(sw_work_state($doc)==='review' && (int)sw_meta($doc,'work_by')!==$uid)return sw_fail('doc_work','Ask for changes instead. The author pulls back their own review.');
    if(!sw_live($doc)){
        wp_delete_post($doc->ID,true);
        sw_done(sw_app_url('docs'),'deleted');
    }
    foreach(['work','work_state','work_note','work_by','reviewer','review_note'] as $k)sw_unset($doc,$k);
    sw_history($doc,'Discarded the draft of version '.(sw_version($doc)+1),$uid);
    sw_done(sw_app_url('doc',$doc->ID),'discarded');
}
// "Still correct": a review that changes nothing moves the next review date on.
function sw_do_doc_confirm(){
    $doc=sw_get('doc',(int)sw_post('doc_id'));
    $uid=get_current_user_id();
    if(!$doc || !sw_live($doc) || sw_meta($doc,'archived') || !sw_can('doc.edit'))return sw_fail('doc_work','You can\'t confirm this document.');
    if(sw_open_flags($doc))return sw_fail('doc_work','Someone flagged this document as out of date. Resolve the flag or publish a new version first.');
    $interval=(int)sw_meta($doc,'interval')?:180;
    sw_set($doc,'review_due',sw_now()->modify('+'.$interval.' days')->format('Y-m-d'));
    sw_set($doc,'reviewed_at',current_time('mysql'));
    sw_unset($doc,'due_notified');
    sw_history($doc,'Reviewed and confirmed still correct. Next review '.sw_date_label(sw_meta($doc,'review_due'),'M j, Y'),$uid,'confirmed');
    sw_done(sw_app_url('doc',$doc->ID),'confirmed');
}
function sw_do_doc_ack(){
    $doc=sw_doc_for_action('read');
    $uid=get_current_user_id();
    if(!$doc || !sw_reads_on($doc) || !in_array($uid,sw_audience($doc),true))return sw_fail('doc_ack','This document isn\'t on your reading list.');
    if(sw_acked($doc,$uid))return sw_fail('doc_ack','You already signed this version.');
    if(sw_post('understood')!=='1')return sw_fail('doc_ack','Tick the box to confirm you read and understood it.');
    $acks=sw_acks($doc);
    $acks[$uid]=['v'=>sw_version($doc),'at'=>current_time('mysql')];
    sw_set($doc,'acks',$acks);
    $s=sw_read_stats(get_post($doc->ID));
    if($s['done']===$s['total'] && $s['total']>1){
        $owner=(int)sw_meta($doc,'owner');
        if($owner)sw_alert(sw_org(),'signed','Everyone has read and signed '.sw_name($doc->ID).' version '.sw_version($doc).'.',(string)$owner,['doc'=>$doc->ID]);
    }
    sw_done(sw_app_url('doc',$doc->ID),'signed');
}
function sw_do_doc_flag(){
    $doc=sw_doc_for_action('read');
    $uid=get_current_user_id();
    if(!$doc || !sw_live($doc) || sw_meta($doc,'archived'))return sw_fail('doc_flag','You can\'t flag this document.');
    $note=mb_substr(sw_post_text('flag_note'),0,500);
    if(mb_strlen(trim($note))<5)return sw_fail('doc_flag','Say what\'s out of date, so the owner knows what to fix.');
    foreach(sw_open_flags($doc) as $f)if((int)$f['uid']===$uid)return sw_fail('doc_flag','You already flagged this document. The owner will see it.');
    $flags=sw_flags($doc);
    $flags[]=['uid'=>$uid,'at'=>current_time('mysql'),'note'=>$note,'open'=>1];
    sw_set($doc,'flags',$flags);
    sw_history($doc,'Flagged as out of date: "'.$note.'"',$uid,'flagged');
    $owner=(int)sw_meta($doc,'owner');
    sw_alert(sw_org(),'flag',wp_get_current_user()->display_name.' flagged '.sw_name($doc->ID).' as out of date: "'.$note.'"',$owner?(string)$owner:'editors',['doc'=>$doc->ID]);
    sw_mail_user($owner,'Flagged as out of date: '.sw_name($doc->ID),wp_get_current_user()->display_name." says:\n\n\"".$note.'"',sw_app_url('doc',$doc->ID),sw_org());
    sw_done(sw_app_url('doc',$doc->ID),'flagged');
}
function sw_do_flag_resolve(){
    $doc=sw_get('doc',(int)sw_post('doc_id'));
    if(!$doc || !sw_can('doc.edit'))return sw_fail('doc_flag','You can\'t resolve flags.');
    $flags=sw_flags($doc);
    $i=(int)sw_post('flag');
    if(empty($flags[$i]['open']))return sw_fail('doc_flag','That flag is already closed.');
    $note=mb_substr(sw_post_text('resolve_note'),0,300);
    $flags[$i]['open']=0;$flags[$i]['closed_by']=get_current_user_id();$flags[$i]['reply']=$note;
    sw_set($doc,'flags',$flags);
    sw_history($doc,'Closed a flag from '.sw_member_name((int)$flags[$i]['uid']).' without changes'.($note?': "'.$note.'"':''),get_current_user_id());
    if((int)$flags[$i]['uid']!==get_current_user_id())sw_alert(sw_org(),'flag',wp_get_current_user()->display_name.' closed your flag on '.sw_name($doc->ID).($note?': "'.$note.'"':'.'),(string)$flags[$i]['uid'],['doc'=>$doc->ID]);
    sw_done(sw_app_url('doc',$doc->ID),'flag_closed');
}
function sw_do_doc_archive(){
    $doc=sw_doc_for_action('archive');
    if(!$doc || sw_meta($doc,'archived'))return sw_fail('doc_manage','You can\'t archive this document.');
    if(sw_work_state($doc)==='review')return sw_fail('doc_manage','This document is in review. Finish or pull back the review first.');
    sw_set($doc,'archived',current_time('mysql'));
    sw_unset($doc,'share_on');
    sw_history($doc,'Archived. It no longer shows in the library or on reading lists',get_current_user_id(),'archived');
    sw_done(sw_app_url('doc',$doc->ID),'archived');
}
function sw_do_doc_restore(){
    $doc=sw_doc_for_action('archive');
    if(!$doc || !sw_meta($doc,'archived'))return sw_fail('doc_manage','This document isn\'t archived.');
    if(!sw_doc_room(sw_org()))return sw_fail('doc_manage','Starter holds '.sw_limit(sw_org(),'docs').' documents. Archive another one or upgrade first.');
    sw_unset($doc,'archived');
    sw_history($doc,'Restored from the archive',get_current_user_id());
    sw_done(sw_app_url('doc',$doc->ID),'restored');
}
function sw_do_doc_delete(){
    $doc=sw_get('doc',(int)sw_post('doc_id'));
    if(!$doc || !sw_meta($doc,'archived') || !sw_can('doc.archive'))return sw_fail('doc_manage','Archive a document before deleting it.');
    if(sw_post('confirm_title')!==sw_name($doc->ID))return sw_fail('doc_manage','Type the document\'s title exactly to delete it for good.');
    wp_delete_post($doc->ID,true);
    sw_done(sw_app_url('docs',0,['state'=>'archived']),'deleted');
}
function sw_do_doc_share(){
    $doc=sw_doc_for_action('archive');
    $org=sw_org();
    if(!$doc)return sw_fail('doc_share','Your role can\'t share documents.');
    if(!sw_live($doc) || sw_meta($doc,'archived'))return sw_fail('doc_share','Only a published document can be shared.');
    if(!sw_limit($org,'share'))return sw_fail('doc_share','Share links are on the Business plan.');
    $new=sw_post('relink')==='1' || !sw_meta($doc,'token');
    if($new)sw_set($doc,'token',sw_token(32));
    sw_set($doc,'share_on',1);
    sw_history($doc,$new && sw_post('relink')==='1'?'Replaced the share link. The old link no longer works':'Turned on the share link',get_current_user_id(),'shared');
    sw_done(sw_app_url('doc',$doc->ID).'#share',sw_post('relink')==='1'?'relinked':'shared');
}
function sw_do_doc_unshare(){
    $doc=sw_doc_for_action('archive');
    if(!$doc)return sw_fail('doc_share','You can\'t change sharing for this document.');
    sw_unset($doc,'share_on');
    sw_history($doc,'Turned off the share link',get_current_user_id());
    sw_done(sw_app_url('doc',$doc->ID).'#share','unshared');
}
function sw_do_doc_copy(){
    $doc=sw_doc_for_action('read');
    $org=sw_org();
    if(!$doc || !sw_can('doc.create'))return sw_fail('doc_manage','You can\'t copy this document.');
    if(!sw_doc_room($org))return sw_fail('doc_manage','Starter holds '.sw_limit($org,'docs').' documents. Archive one or upgrade first.');
    $c=sw_shown($doc);
    $work=['v'=>0,'title'=>'Copy of '.$c['title'],'summary'=>$c['summary'],'when'=>$c['when'],'steps'=>$c['steps'],'tags'=>$c['tags']??''];
    $uid=get_current_user_id();
    $space=(string)sw_meta($doc,'space');
    $owner=sw_can('doc.edit')?$uid:(int)(sw_spaces($org)[$space]['lead']??0);
    $id=sw_insert('doc',$org,$work['title'],['author'=>$uid,'work_by'=>$uid,'work'=>$work,'work_state'=>'draft','space'=>$space,'type'=>sw_type($doc),'interval'=>(int)sw_meta($doc,'interval')?:180,'owner'=>$owner,'created'=>current_time('mysql'),'views'=>0],['post_content'=>wp_slash(sw_plain($work))]);
    sw_history($id,'Copied from '.sw_name($doc->ID),$uid);
    sw_done(sw_app_url('edit',$id),'copied');
}
function sw_do_doc_comment(){
    $doc=sw_doc_for_action('read');
    $note=sw_post_text('comment');
    if(!$doc)return sw_fail('doc_comment','You can\'t comment on this document.');
    if(mb_strlen(trim($note))<1)return sw_fail('doc_comment','Write a comment first.');
    $uid=get_current_user_id();
    sw_history($doc,mb_substr($note,0,1000),$uid,'note');
    $notify=array_unique(array_filter([(int)sw_meta($doc,'owner'),(int)sw_meta($doc,'work_by')]));
    foreach($notify as $to)if($to!==$uid)sw_alert(sw_org(),'comment',wp_get_current_user()->display_name.' commented on '.sw_name($doc->ID).'.',(string)$to,['doc'=>$doc->ID]);
    sw_done(sw_app_url('doc',$doc->ID).'#activity','commented');
}
// Reminds everyone who hasn't signed yet. Once a day per document.
function sw_do_doc_remind(){
    $doc=sw_doc_for_action('read');
    $org=sw_org();
    if(!$doc || !sw_can('reads.assign') || !sw_reads_on($doc))return sw_fail('doc_reads','You can\'t send reminders for this document.');
    if(!sw_limit($org,'remind'))return sw_fail('doc_reads','Reminders are on the Team and Business plans.');
    if(get_transient('sw_reminded_'.$doc->ID))return sw_fail('doc_reads','A reminder already went out today.');
    $n=0;
    foreach(sw_audience($doc) as $uid){
        if(sw_acked($doc,$uid))continue;
        sw_alert($org,'read',wp_get_current_user()->display_name.' asked you to read and sign '.sw_name($doc->ID).'.',(string)$uid,['doc'=>$doc->ID]);
        sw_mail_user($uid,'Please read: '.sw_name($doc->ID),wp_get_current_user()->display_name.' asked you to read and sign '.sw_name($doc->ID).'.',sw_app_url('doc',$doc->ID),$org);
        $n++;
    }
    if(!$n)return sw_fail('doc_reads','Everyone has already signed.');
    set_transient('sw_reminded_'.$doc->ID,1,DAY_IN_SECONDS);
    sw_history($doc,'Reminded '.$n.' '.($n===1?'person':'people').' to read and sign',get_current_user_id());
    sw_done(sw_app_url('doc',$doc->ID).'#reads','reminded');
}

/* Spaces */
function sw_do_space_save(){
    $org=sw_org();
    if(!sw_can('spaces.edit'))return sw_fail('space_save','Your role can\'t change spaces.');
    $spaces=sw_spaces($org);
    $was=sw_post('space_was');
    if($was!=='' && !isset($spaces[$was]))return sw_fail('space_save','That space no longer exists.');
    $name=mb_substr(trim(sw_post('space_name')),0,40);
    $color=sw_post('space_color');
    $lead=(int)sw_post('space_lead');
    if(mb_strlen($name)<2)return sw_fail('space_save','Name the space, such as "Kitchen" or "Warehouse".');
    if(!isset(SW_TABS[$color]))return sw_fail('space_save','Choose a tab color.');
    if($lead && (!sw_is_member_of($lead,$org) || !sw_can('doc.review',$lead)))return sw_fail('space_save','The lead reviews changes in this space, so choose someone who can review documents.');
    if($name!==$was && isset($spaces[$name]))return sw_fail('space_save','A space called '.$name.' already exists.');
    if($was==='' && sw_limit($org,'spaces') && count($spaces)>=sw_limit($org,'spaces'))return sw_fail('space_save','Starter has '.sw_limit($org,'spaces').' spaces. Upgrade for unlimited spaces.');
    $entry=['color'=>$color,'lead'=>$lead,'about'=>mb_substr(sw_post_text('space_about'),0,200)];
    $out=[];
    if($was===''){$out=$spaces;$out[$name]=$entry;}
    else foreach($spaces as $k=>$v)$out[$k===$was?$name:$k]=$k===$was?$entry:$v;
    if($was!=='' && $was!==$name)foreach(sw_docs($org,['fields'=>'ids','meta_query'=>[['key'=>'_sw_space','value'=>$was]]]) as $id)sw_set($id,'space',$name);
    sw_set($org,'spaces',$out);
    sw_done(sw_app_url('spaces'),$was===''?'space_added':'space_saved');
}
function sw_do_space_delete(){
    $org=sw_org();
    if(!sw_can('spaces.edit'))return sw_fail('space_save','Your role can\'t change spaces.');
    $spaces=sw_spaces($org);
    $name=sw_post('space_was');
    if(!isset($spaces[$name]))return sw_fail('space_save','That space no longer exists.');
    if(count($spaces)<=1)return sw_fail('space_save','Keep at least one space.');
    $n=count(sw_docs($org,['fields'=>'ids','meta_query'=>[['key'=>'_sw_space','value'=>$name]]]));
    if($n)return sw_fail('space_save',$name.' still holds '.$n.' '.($n===1?'document':'documents').', archived ones included. Move them first.');
    unset($spaces[$name]);
    sw_set($org,'spaces',$spaces);
    sw_done(sw_app_url('spaces'),'space_deleted');
}

/* Team */
function sw_do_team_invite(){
    $org=sw_org();
    if(!sw_can('team.manage'))return sw_fail('team_invite','Your role can\'t invite teammates.');
    $email=sanitize_email(sw_post('invite_email'));
    $role=sw_post('role');
    if(!is_email($email))return sw_fail('team_invite','Enter a valid email.');
    if(!isset(SW_ROLES[$role]))return sw_fail('team_invite','Choose a role.');
    if($role==='owner' && sw_role()!=='owner')return sw_fail('team_invite','Only an owner can invite another owner.');
    foreach(sw_members($org) as $m)if(strcasecmp($m->user_email,$email)===0)return sw_fail('team_invite','That person is already on the team.');
    foreach(sw_pending_invites($org) as $i)if(strcasecmp($i['email'],$email)===0)return sw_fail('team_invite','That person already has an invite.');
    if(sw_limit($org,'seats') && sw_seats_used($org)>=sw_limit($org,'seats'))return sw_fail('team_invite','Your plan includes '.sw_limit($org,'seats').' teammates, counting open invites. Upgrade to add more.');
    $existing=get_user_by('email',$email);
    if($existing && sw_org($existing->ID))return sw_fail('team_invite','That email already belongs to another workspace.');
    $token=sw_token(24);
    $all=sw_pending_invites($org);
    $all[$token]=['email'=>$email,'role'=>$role,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    sw_set($org,'invites',$all);
    update_option('sw_invite_'.$token,$org,false);
    sw_mail($email,wp_get_current_user()->display_name.' invited you to '.sw_name($org),wp_get_current_user()->display_name.' invited you to join '.sw_name($org).' on Sopwren as '.SW_ROLES[$role][0].'. Sopwren is where the team keeps its procedures, checklists and policies, and signs off the ones that matter.',sw_url('signup',['invite'=>$token]),$org);
    sw_done(sw_app_url('team'),'invited');
}
function sw_do_invite_cancel(){
    $org=sw_org();
    if(!sw_can('team.manage'))return sw_fail('team_invite','Your role can\'t change invites.');
    $all=sw_pending_invites($org);
    $token=sw_post('token');
    if(isset($all[$token])){unset($all[$token]);sw_set($org,'invites',$all);delete_option('sw_invite_'.$token);}
    sw_done(sw_app_url('team'),'invite_cancelled');
}
function sw_owner_count($org){ return count(array_filter(sw_members($org),fn($m)=>sw_role($m->ID)==='owner')); }
// A space lead reviews changes and a document owner edits it, so those people keep the rights that go with it.
function sw_role_blockers($org,$uid,$role){
    $out=[];
    $perms=SW_ROLES[$role][2];
    if(!in_array('doc.review',$perms,true))foreach(sw_spaces($org) as $n=>$s)if((int)$s['lead']===(int)$uid)$out[]='lead of '.$n;
    if(!in_array('doc.edit',$perms,true)){
        $n=count(sw_docs($org,['fields'=>'ids','meta_query'=>[['key'=>'_sw_owner','value'=>(int)$uid]]]));
        if($n)$out[]='owner of '.$n.' '.($n===1?'document':'documents');
    }
    return $out;
}
function sw_do_member_role(){
    $org=sw_org();
    $uid=(int)sw_post('member');
    $role=sw_post('role');
    if(!sw_can('team.manage'))return sw_fail('team_role','Your role can\'t change roles.');
    if(!sw_is_member_of($uid,$org) || !isset(SW_ROLES[$role]))return sw_fail('team_role','Choose a teammate and a role.');
    if(sw_role()!=='owner' && ($role==='owner' || sw_role($uid)==='owner'))return sw_fail('team_role','Only an owner can change an owner\'s role or make someone an owner.');
    if(sw_role($uid)==='owner' && $role!=='owner' && sw_owner_count($org)<=1)return sw_fail('team_role','A workspace needs at least one owner. Make someone else an owner first.');
    if($b=sw_role_blockers($org,$uid,$role))return sw_fail('team_role',sw_member_name($uid).' is '.implode(' and ',$b).'. Hand that over first, because a '.SW_ROLES[$role][0].' can\'t do it.');
    update_user_meta($uid,'sw_role',$role);
    sw_alert($org,'team','Your role is now '.SW_ROLES[$role][0].'.',(string)$uid);
    sw_done(sw_app_url('team'),'role');
}
function sw_do_member_remove(){
    $org=sw_org();
    $uid=(int)sw_post('member');
    if(!sw_can('team.manage'))return sw_fail('team_role','Your role can\'t remove teammates.');
    if(!sw_is_member_of($uid,$org))return sw_fail('team_role','That person isn\'t on the team.');
    if($uid===get_current_user_id())return sw_fail('team_role','You can\'t remove yourself.');
    if(sw_role($uid)==='owner' && sw_role()!=='owner')return sw_fail('team_role','Only an owner can remove an owner.');
    if(sw_role($uid)==='owner' && sw_owner_count($org)<=1)return sw_fail('team_role','A workspace needs at least one owner.');
    $name=sw_member_name($uid);
    sw_reassign($org,$uid,get_current_user_id());
    foreach(['sw_org','sw_role','sw_seen_alert','sw_mute'] as $k)delete_user_meta($uid,$k);
    sw_alert($org,'team',$name.' was removed from the workspace. Their documents now belong to '.wp_get_current_user()->display_name.'.','admins');
    sw_done(sw_app_url('team'),'removed');
}

/* Settings, profile and alerts */
function sw_do_settings_save(){
    $org=sw_org();
    if(!sw_can('settings.edit'))return sw_fail('settings_save','Your role can\'t change settings.');
    $name=sw_post('org_name');
    if(mb_strlen($name)<2)return sw_fail('settings_save','Enter the workspace name.');
    $interval=(int)sw_post('interval');
    if(!isset(SW_INTERVALS[$interval]))return sw_fail('settings_save','Choose a default review interval.');
    wp_update_post(['ID'=>$org,'post_title'=>wp_slash($name)]);
    sw_set($org,'interval',$interval);
    sw_set($org,'review_required',sw_post('review_required')==='1'?1:0);
    if(sw_limit($org,'brand') && in_array(sw_post('color'),SW_COLORS,true))sw_set($org,'color',sw_post('color'));
    sw_done(sw_app_url('settings'),'settings');
}
function sw_do_profile_save(){
    $uid=get_current_user_id();
    $name=sw_post('display_name');
    if(mb_strlen($name)<2)return sw_fail('profile_save','Enter your name.');
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    if(sw_post('mute')==='1')update_user_meta($uid,'sw_mute',1);
    else delete_user_meta($uid,'sw_mute');
    sw_done(sw_app_url('settings').'#profile','profile');
}
function sw_do_alerts_read(){
    $top=sw_alerts(sw_org(),get_current_user_id(),1);
    if($top)update_user_meta(get_current_user_id(),'sw_seen_alert',$top[0]->ID);
    sw_done(sw_app_url('alerts'),'read');
}

/* Billing */
function sw_do_plan_change(){
    $org=sw_org();
    if(!sw_can('billing.manage'))return sw_fail('plan_change','Only an owner can change the plan.');
    $plan=sw_post('plan');
    $cycle=sw_post('cycle')==='year'?'year':'month';
    if(!isset(SW_PLANS[$plan]))return sw_fail('plan_change','Choose a plan.');
    if($plan===sw_plan($org) && $cycle===sw_meta($org,'cycle') && sw_meta($org,'status')!=='trialing')return sw_fail('plan_change','You are already on that plan.');
    if($why=sw_plan_fits($org,$plan))return sw_fail('plan_change',$why);
    $url=sw_change_plan($org,$plan,$cycle);
    if($url){wp_redirect($url);exit;}
    sw_alert($org,'billing',wp_get_current_user()->display_name.' moved the workspace to '.SW_PLANS[$plan]['name'].($plan!=='starter'?', billed '.($cycle==='year'?'yearly':'monthly'):'').'.','billing');
    sw_done(sw_app_url('billing'),'plan');
}
function sw_do_plan_cancel(){
    $org=sw_org();
    if(!sw_can('billing.manage'))return sw_fail('plan_change','Only an owner can cancel.');
    if(sw_meta($org,'status')!=='active')return sw_fail('plan_change','There is no paid plan to cancel.');
    sw_set($org,'cancel_at',sw_meta($org,'period_end'));
    sw_alert($org,'billing','The '.SW_PLANS[sw_plan($org)]['name'].' plan will end on '.sw_date_label(sw_meta($org,'period_end'),'M j, Y').'.','billing');
    sw_done(sw_app_url('billing'),'cancelled_plan');
}
function sw_do_plan_resume(){
    $org=sw_org();
    if(!sw_can('billing.manage'))return sw_fail('plan_change','Only an owner can change billing.');
    sw_unset($org,'cancel_at');
    sw_done(sw_app_url('billing'),'resumed');
}

/* CSV export: the document register, or one document's read report. */
function sw_csv_cell($v){
    $v=(string)$v;
    // Stop spreadsheet apps from running a cell as a formula.
    return !is_numeric($v) && preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v;
}
function sw_csv_row($out,$row){ fputcsv($out,array_map('sw_csv_cell',$row),',','"',''); }
function sw_export(){
    $org=sw_org();
    if(!sw_limit($org,'csv'))wp_die('CSV export is on the Team and Business plans.','Upgrade needed',403);
    $doc=sw_query('doc')!==''?sw_get('doc',(int)sw_query('doc')):null;
    if(sw_query('doc')!==''){
        if(!$doc || !sw_can('reads.view') || !sw_can_doc($doc,'read'))wp_die('You can\'t export this read report.','Not allowed',403);
    }elseif(!sw_can('data.export'))wp_die('Your role can\'t export the document register.','Not allowed',403);
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="sopwren-'.($doc?'read-report-'.$doc->ID:'documents').'-'.sw_today().'.csv"');
    $out=fopen('php://output','w');
    fwrite($out,"\xEF\xBB\xBF");
    if($doc){
        $v=sw_version($doc);
        sw_csv_row($out,['document','version','person','role','status','signed_version','signed_at']);
        foreach(sw_audience($doc) as $uid){
            $a=sw_acks($doc)[$uid]??null;
            sw_csv_row($out,[sw_name($doc->ID),$v,sw_member_name($uid),SW_ROLES[sw_role($uid)][0],sw_acked($doc,$uid)?'Signed':'Not signed',$a?$a['v']:'',$a?$a['at']:'']);
        }
    }else{
        sw_csv_row($out,['title','space','type','status','version','owner','last_published','next_review','required_reading','signed','open_flags','tags']);
        foreach(sw_docs($org) as $d){
            $l=sw_live($d);
            $s=sw_reads_on($d)?sw_read_stats($d):null;
            sw_csv_row($out,[sw_name($d->ID),sw_meta($d,'space'),SW_TYPES[sw_type($d)][0],SW_STATES[sw_state($d)],sw_version($d),sw_member_name((int)sw_meta($d,'owner')),$l?substr((string)$l['at'],0,10):'',sw_meta($d,'review_due'),$s?'Yes':'No',$s?$s['done'].' of '.$s['total']:'',count(sw_open_flags($d)),$l['tags']??'']);
        }
    }
    fclose($out);
    exit;
}

/* The public share page: no account, only the 32-character link, and only on Business. */
function sw_share_doc($token=null){
    $token??=(string)get_query_var('sw_share');
    if(!preg_match('/^[A-Za-z0-9]{32}$/',$token))return null;
    $found=get_posts(['post_type'=>'sw_doc','post_status'=>'private','numberposts'=>1,'meta_query'=>[['key'=>'_sw_token','value'=>$token]]]);
    $d=$found[0]??null;
    if(!$d || !hash_equals((string)sw_meta($d,'token'),$token) || !sw_meta($d,'share_on') || sw_meta($d,'archived') || !sw_live($d))return null;
    return sw_limit((int)sw_meta($d,'org'),'share')?$d:null;
}

/* Demo booking */
function sw_do_demo_book(){
    if(sw_post('website')!=='')return sw_fail('demo_book','The booking could not be completed.');
    // The picker posts one "date|time" value.
    [$date,$time]=array_pad(explode('|',sw_post('slot'),2),2,'');
    $name=sw_post('your_name');$email=sanitize_email(sw_post('work_email'));$company=sw_post('company');
    if(!sw_demo_ok($date,$time))return sw_fail('demo_book','Pick one of the open times.');
    if(mb_strlen($name)<2)return sw_fail('demo_book','Enter your name.');
    if(!is_email($email))return sw_fail('demo_book','Enter a valid work email.');
    if(mb_strlen($company)<2)return sw_fail('demo_book','Enter your business name.');
    $id=sw_insert('demo',0,$name.', '.$company,['date'=>$date,'time'=>$time,'email'=>$email,'company'=>$company,'where'=>sw_post('docs_now'),'note'=>mb_substr(sw_post_text('note'),0,600)]);
    if(!$id || !sw_claim(sw_demo_key($date,$time),$id)){
        if($id)wp_delete_post($id,true);
        return sw_fail('demo_book','Someone just booked that time. Pick another one.');
    }
    $when=sw_date_label($date,'l, F j').' at '.sw_time_label($time);
    $confirmed=sw_mail($email,'Your Sopwren demo on '.$when,'Hi '.strtok($name,' ').",\n\nYou're booked for a 25-minute Sopwren walkthrough on ".$when.' ('.wp_timezone_string().'). We\'ll email the video link the day before. Bring one procedure you use today, from a binder, a shared drive or someone\'s head, and we\'ll set it up together.');
    sw_set($id,'confirmation_mail',$confirmed?'sent':'failed');
    sw_mail(get_option('admin_email'),'Demo booked: '.$company.' on '.$when,$name.' <'.$email.'> from '.$company.' booked a demo for '.$when.'. Procedures live in: '.(sw_post('docs_now')?:'not given').'.');
    wp_safe_redirect(add_query_arg(['done'=>'booked','when'=>rawurlencode($date.' '.$time)],sw_url('book-a-demo')));
    exit;
}
