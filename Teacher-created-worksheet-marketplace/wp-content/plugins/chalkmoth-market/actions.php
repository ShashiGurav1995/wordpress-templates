<?php
defined('ABSPATH') || exit;
/*
 * Every front-end form posts a cm_action field and a nonce made for that action. Errors go to $cm_error and the
 * theme shows them; successful actions redirect with ?done=<key> so a refresh can't post twice.
 */
function cm_form($action,$extra=''){
    echo '<input type="hidden" name="cm_action" value="'.esc_attr($action).'">';
    wp_nonce_field('cm_'.$action,'_cm_nonce');
    echo $extra;
}
function cm_done($key,$url=''){
    wp_safe_redirect(add_query_arg('done',$key,$url?:remove_query_arg(['done'],wp_get_referer()?:home_url('/'))));exit;
}
function cm_fail($message){global $cm_error;$cm_error=$message;return null;}

add_action('template_redirect',function(){
    if($_SERVER['REQUEST_METHOD']!=='POST'||empty($_POST['cm_action']))return;
    $action=sanitize_key(cm_post('cm_action'));
    if(!wp_verify_nonce(cm_post('_cm_nonce'),'cm_'.$action))return cm_fail('This form expired. Check your entries and send it again.');
    $fn='cm_do_'.$action;
    $public=['login','signup','sheet'];
    if(!function_exists($fn))return;
    if(!in_array($action,$public,true)&&!is_user_logged_in())return cm_fail('Log in to do that.');
    $fn();
},5);

/* ---------- Accounts ---------- */
function cm_do_login(){
    $email=sanitize_email(cm_post('cm_email'));
    $pass=isset($_POST['cm_password'])&&is_string($_POST['cm_password'])?wp_unslash($_POST['cm_password']):'';
    if(!$email||!$pass)return cm_fail('Enter your email address and password.');
    $user=get_user_by('email',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>true],is_ssl()):null;
    if(!$signed||is_wp_error($signed))return cm_fail('That email and password don’t match an account. Check them, or reset your password.');
    wp_safe_redirect(wp_validate_redirect(cm_post('redirect_to')?:(cm_is_teacher($signed->ID)?cm_url('studio'):cm_url('desk')),cm_url('desk')));exit;
}
function cm_do_signup(){
    $name=sanitize_text_field(cm_post('cm_name'));
    $email=sanitize_email(cm_post('cm_email'));
    $pass=isset($_POST['cm_password'])&&is_string($_POST['cm_password'])?wp_unslash($_POST['cm_password']):'';
    if(!$name||mb_strlen($name)>60)return cm_fail('Enter your name, up to 60 characters.');
    if(!is_email($email))return cm_fail('Enter a valid email address.');
    if(strlen($pass)<8)return cm_fail('Use a password of at least 8 characters.');
    if(email_exists($email))return cm_fail('An account already uses this email. Log in instead.');
    $id=wp_insert_user(['user_login'=>'member_'.strtolower(wp_generate_password(12,false)),'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'subscriber']);
    if(is_wp_error($id))return cm_fail('The account could not be created. Try again.');
    update_user_meta($id,'_cm_role',cm_post('cm_role')==='teacher'?'teacher':'learner');
    wp_signon(['user_login'=>get_userdata($id)->user_login,'user_password'=>$pass,'remember'=>true],is_ssl());
    $next=cm_post('cm_role')==='teacher'?cm_url('teach'):cm_url('desk');
    wp_safe_redirect(add_query_arg('done','welcome',wp_validate_redirect(cm_post('redirect_to')?:$next,$next)));exit;
}

/* ---------- Learning ---------- */
function cm_do_sheet(){
    global $cm_attempt;
    $sheet=absint(cm_post('cm_sheet_id'));
    if(!cm_sheet_open($sheet))return cm_fail('This worksheet is not available to you.');
    $qs=cm_questions($sheet);
    $answers=[];
    foreach($qs as $i=>$q){
        $raw=isset($_POST['cm_answer'][$i])&&is_string($_POST['cm_answer'][$i])?wp_unslash($_POST['cm_answer'][$i]):'';
        $answers[$i]=$q['t']==='response'?mb_substr(sanitize_textarea_field($raw),0,4000):mb_substr(sanitize_text_field($raw),0,200);
    }
    [$marks,$right,$auto]=cm_grade($sheet,$answers);
    $written=array_keys(array_filter($marks,fn($m)=>$m==='p'));
    foreach($written as $i)if(mb_strlen(trim($answers[$i]))<3)return cm_fail('Write an answer for every written question before you hand in.');
    $passed=$auto?$right/$auto>=CM_PASS_MARK:true;
    $attempt=['marks'=>$marks,'given'=>$answers,'right'=>$right,'auto'=>$auto,'passed'=>$passed,'at'=>time()];
    if(!is_user_logged_in()){$cm_attempt=$attempt;return;} // Guests see their marks once; nothing is stored.
    $uid=get_current_user_id();
    $prog=cm_progress($uid);
    $prev=$prog[$sheet]??[];
    $attempt['passed']=$passed||!empty($prev['passed']);
    $attempt['best']=max($right,(int)($prev['best']??0));
    $attempt['tries']=(int)($prev['tries']??0)+1;
    $prog[$sheet]=$attempt;
    update_user_meta($uid,'_cm_progress',$prog);
    $unit=wp_get_post_parent_id($sheet);
    if(cm_live_unit($unit)&&!cm_price($unit)&&!in_array($unit,cm_enrolled($uid),true))update_user_meta($uid,'_cm_enrolled',array_merge(cm_enrolled($uid),[$unit]));
    if($written){
        $text=implode("\n\n",array_map(fn($i)=>'Q: '.$qs[$i]['q']."\nA: ".$answers[$i],$written));
        $existing=get_posts(['post_type'=>'cm_submission','post_parent'=>$sheet,'author'=>$uid,'post_status'=>'publish','numberposts'=>1,'fields'=>'ids']);
        $data=['post_type'=>'cm_submission','post_parent'=>$sheet,'post_author'=>$uid,'post_status'=>'publish','post_title'=>get_the_title($sheet).' by '.cm_name($uid),'post_content'=>$text];
        $sid=$existing?wp_update_post(['ID'=>$existing[0]]+$data):wp_insert_post($data);
        if($sid){update_post_meta($sid,'_cm_state','waiting');update_post_meta($sid,'_cm_unit',$unit);update_post_meta($sid,'_cm_teacher',get_post_field('post_author',$unit));delete_post_meta($sid,'_cm_feedback');}
    }
    cm_done($passed?'passed':'tried',get_permalink($sheet).'#result');
}
function cm_do_enroll(){
    $unit=absint(cm_post('cm_unit_id'));
    if(!cm_live_unit($unit)||cm_price($unit))return cm_fail('Only free units can be added this way.');
    $uid=get_current_user_id();
    if(!in_array($unit,cm_enrolled($uid),true))update_user_meta($uid,'_cm_enrolled',array_merge(cm_enrolled($uid),[$unit]));
    cm_done('enrolled',get_permalink($unit));
}
function cm_do_review(){
    $unit=absint(cm_post('cm_unit_id'));$uid=get_current_user_id();
    if(!cm_live_unit($unit))return cm_fail('This unit is not available.');
    if((int)get_post_field('post_author',$unit)===$uid)return cm_fail('Teachers can’t review their own units.');
    $done=array_filter(cm_sheets($unit),fn($s)=>cm_sheet_done($s->ID,$uid));
    if(!cm_can_open($unit,$uid)||!$done)return cm_fail('Complete at least one worksheet in this unit before you review it.');
    $stars=absint(cm_post('cm_stars'));
    $text=sanitize_textarea_field(cm_post('cm_review'));
    if($stars<1||$stars>5)return cm_fail('Choose a rating from 1 to 5 stars.');
    if(mb_strlen($text)<20||mb_strlen($text)>1200)return cm_fail('Write between 20 and 1,200 characters about how the unit worked for you.');
    if(!cm_claim('cm_rev_'.$unit.'_'.$uid,1))return cm_fail('You have already reviewed this unit.');
    $id=wp_insert_post(['post_type'=>'cm_review','post_parent'=>$unit,'post_author'=>$uid,'post_status'=>'publish','post_title'=>'Review of '.get_the_title($unit),'post_content'=>$text]);
    if(!$id){delete_option('cm_rev_'.$unit.'_'.$uid);return cm_fail('The review could not be saved. Try again.');}
    update_post_meta($id,'_cm_stars',$stars);
    update_post_meta($id,'_cm_role',sanitize_text_field(mb_substr(cm_post('cm_reviewer'),0,40)));
    cm_update_rating($unit);
    cm_done('reviewed',get_permalink($unit).'#reviews');
}

/* ---------- Sessions ---------- */
function cm_do_book(){
    $teacher=absint(cm_post('cm_teacher_id'));$ts=absint(cm_post('cm_start'));$uid=get_current_user_id();
    if(!cm_is_teacher($teacher))return cm_fail('This teacher is not taking bookings.');
    if($teacher===$uid)return cm_fail('You can’t book a session with yourself.');
    if(!in_array($ts,cm_slots($teacher),true))return cm_fail('That time is no longer offered. Pick another time.');
    $note=sanitize_textarea_field(mb_substr(cm_post('cm_note'),0,600));
    $b=wp_insert_post(['post_type'=>'cm_booking','post_author'=>$uid,'post_status'=>'publish','post_title'=>'Session with '.cm_name($teacher),'post_content'=>$note]);
    if(!$b)return cm_fail('The booking could not be saved. Try again.');
    foreach(['teacher'=>$teacher,'start'=>$ts,'state'=>'held','held_at'=>time(),'amount'=>cm_rate($teacher)] as $k=>$v)update_post_meta($b,'_cm_'.$k,$v);
    if(!cm_take_slot($teacher,$ts,$b)){wp_delete_post($b,true);return cm_fail('Someone booked that time a moment ago. Pick another time.');}
    wp_safe_redirect(add_query_arg('item','session-'.$b,cm_url('checkout')));exit;
}
function cm_do_cancel(){
    $b=absint(cm_post('cm_booking'));$uid=get_current_user_id();
    if(get_post_type($b)!=='cm_booking')return cm_fail('Booking not found.');
    $teacher=(int)cm_meta($b,'teacher');
    if((int)get_post_field('post_author',$b)!==$uid&&$teacher!==$uid&&!cm_can_moderate())return cm_fail('You can only cancel your own sessions.');
    $state=cm_meta($b,'state');
    if(!in_array($state,['held','confirmed'],true))return cm_fail('This session is already cancelled.');
    if($state==='confirmed'&&$teacher!==$uid&&(int)cm_meta($b,'start')<time()+DAY_IN_SECONDS)return cm_fail('Sessions starting within 24 hours can only be cancelled by the teacher.');
    update_post_meta($b,'_cm_state','cancelled');
    update_post_meta($b,'_cm_cancelled_by',$uid);
    cm_release_slot($b);
    cm_done('cancelled');
}

/* ---------- Teachers ---------- */
function cm_do_apply(){
    $uid=get_current_user_id();
    if(cm_is_teacher($uid))cm_done('teacher',cm_url('studio'));
    $headline=sanitize_text_field(mb_substr(cm_post('cm_headline'),0,90));
    $bio=sanitize_textarea_field(mb_substr(cm_post('cm_bio'),0,1500));
    $subjects=sanitize_text_field(mb_substr(cm_post('cm_subjects'),0,120));
    if(mb_strlen($headline)<8||mb_strlen($bio)<60||!$subjects)return cm_fail('Add a headline, the subjects you teach and a bio of at least 60 characters.');
    update_user_meta($uid,'_cm_headline',$headline);
    update_user_meta($uid,'_cm_bio',$bio);
    update_user_meta($uid,'_cm_subjects',$subjects);
    update_user_meta($uid,'_cm_apply',['state'=>'waiting','at'=>time()]);
    cm_done('applied',cm_url('teach'));
}
function cm_teacher_only(){
    if(!cm_is_teacher())return cm_fail('Only approved teachers can use the studio.')??false;
    return true;
}
function cm_do_unit(){
    if(!cm_teacher_only())return;
    $uid=get_current_user_id();$id=absint(cm_post('cm_unit_id'));
    if($id&&(get_post_type($id)!=='cm_unit'||!current_user_can('edit_post',$id)))return cm_fail('You can only edit your own units.');
    $heading=sanitize_text_field(mb_substr(cm_post('cm_heading'),0,90));
    $intro=sanitize_text_field(mb_substr(cm_post('cm_intro'),0,220));
    $about=wp_kses_post(mb_substr(cm_post('cm_about'),0,6000));
    $price=(int)round(100*(float)cm_post('cm_price'));
    $subject=absint(cm_post('cm_subject_id'));$grade=absint(cm_post('cm_grade_id'));
    if(mb_strlen($heading)<4)return cm_fail('Give the unit a title of at least 4 characters.');
    if(mb_strlen($intro)<20)return cm_fail('Write a one-line summary of at least 20 characters.');
    if($price!==0&&($price<100||$price>5000))return cm_fail('Set a price between $1 and $50, or 0 for a free unit.');
    if(!term_exists($subject,'cm_subject')||!term_exists($grade,'cm_grade'))return cm_fail('Choose a subject and a grade band.');
    $data=['post_type'=>'cm_unit','post_title'=>$heading,'post_content'=>$about,'post_excerpt'=>$intro];
    $id=$id?wp_update_post(['ID'=>$id]+$data):wp_insert_post($data+['post_author'=>$uid,'post_status'=>'draft']);
    if(!$id||is_wp_error($id))return cm_fail('The unit could not be saved. Try again.');
    update_post_meta($id,'_cm_price',$price);
    update_post_meta($id,'_cm_intro',$intro);
    wp_set_object_terms($id,[$subject],'cm_subject');
    wp_set_object_terms($id,[$grade],'cm_grade');
    if(cm_post('cm_send')&&get_post_status($id)==='draft'){
        if(!cm_sheets($id,'any'))return cm_fail('Add at least one worksheet before you send the unit for review.');
        wp_update_post(['ID'=>$id,'post_status'=>'pending']);
        cm_done('sent',add_query_arg('unit',$id,cm_url('studio')));
    }
    cm_done('saved',add_query_arg('unit',$id,cm_url('studio')));
}
function cm_do_sheet_save(){
    if(!cm_teacher_only())return;
    $unit=absint(cm_post('cm_unit_id'));$id=absint(cm_post('cm_sheet_id'));
    if(get_post_type($unit)!=='cm_unit'||!current_user_can('edit_post',$unit))return cm_fail('You can only add worksheets to your own units.');
    if($id&&((int)wp_get_post_parent_id($id)!==$unit||!current_user_can('edit_post',$id)))return cm_fail('You can only edit your own worksheets.');
    $heading=sanitize_text_field(mb_substr(cm_post('cm_heading'),0,90));
    $body=wp_kses_post(mb_substr(cm_post('cm_body'),0,12000));
    $questions=cm_post('cm_questions');
    $parsed=cm_parse_questions($questions);
    $minutes=absint(cm_post('cm_minutes'));
    if(mb_strlen($heading)<3)return cm_fail('Give the worksheet a title.');
    if(!$parsed)return cm_fail('Add at least one question. Start each question with ?, then add choices with * and + or an answer with =.');
    if($minutes<1||$minutes>120)return cm_fail('Set a time between 1 and 120 minutes.');
    $status=get_post_status($unit)==='publish'?'publish':'draft';
    $data=['post_type'=>'cm_sheet','post_parent'=>$unit,'post_title'=>$heading,'post_content'=>$body];
    if(!$id)$data+=['post_author'=>get_current_user_id(),'post_status'=>$status,'menu_order'=>count(cm_sheets($unit,'any'))+1];
    $id=$id?wp_update_post(['ID'=>$id]+$data):wp_insert_post($data);
    if(!$id||is_wp_error($id))return cm_fail('The worksheet could not be saved. Try again.');
    cm_save_questions($id,$questions);
    update_post_meta($id,'_cm_minutes',$minutes);
    cm_post('cm_preview')?update_post_meta($id,'_cm_preview',1):delete_post_meta($id,'_cm_preview');
    cm_done('sheet',add_query_arg('unit',$unit,cm_url('studio')).'#sheets');
}
function cm_do_sheet_delete(){
    if(!cm_teacher_only())return;
    $id=absint(cm_post('cm_sheet_id'));$unit=wp_get_post_parent_id($id);
    if(get_post_type($id)!=='cm_sheet'||!current_user_can('delete_post',$id))return cm_fail('You can only remove your own worksheets.');
    wp_trash_post($id);
    cm_done('removed',add_query_arg('unit',$unit,cm_url('studio')).'#sheets');
}
function cm_do_grade(){
    $id=absint(cm_post('cm_submission'));$uid=get_current_user_id();
    if(get_post_type($id)!=='cm_submission'||((int)cm_meta($id,'teacher')!==$uid&&!cm_can_moderate()))return cm_fail('You can only review answers to your own worksheets.');
    $feedback=sanitize_textarea_field(mb_substr(cm_post('cm_feedback'),0,2000));
    $verdict=cm_post('cm_verdict')==='redo'?'redo':'good';
    if(mb_strlen($feedback)<5)return cm_fail('Write a short note for the learner.');
    update_post_meta($id,'_cm_feedback',$feedback);
    update_post_meta($id,'_cm_state',$verdict);
    update_post_meta($id,'_cm_marked_at',time());
    cm_done('marked',cm_url('studio').'?tab=marking');
}
function cm_do_hours(){
    if(!cm_teacher_only())return;
    $uid=get_current_user_id();
    $days=array_values(array_intersect(array_map('intval',(array)($_POST['cm_days']??[])),range(1,7)));
    $hours=array_values(array_intersect(array_map('intval',(array)($_POST['cm_hours']??[])),range(7,21)));
    $rate=(int)round(100*(float)cm_post('cm_rate'));
    if($rate!==0&&($rate<500||$rate>15000))return cm_fail('Set a session price between $5 and $150, or 0 to stop taking bookings.');
    update_user_meta($uid,'_cm_hours',['days'=>$days,'hours'=>$hours]);
    update_user_meta($uid,'_cm_rate',$rate);
    cm_done('hours',cm_url('studio').'?tab=sessions');
}
function cm_do_profile(){
    if(!cm_teacher_only())return;
    $uid=get_current_user_id();
    $headline=sanitize_text_field(mb_substr(cm_post('cm_headline'),0,90));
    $bio=sanitize_textarea_field(mb_substr(cm_post('cm_bio'),0,1500));
    if(mb_strlen($headline)<8||mb_strlen($bio)<60)return cm_fail('Add a headline and a bio of at least 60 characters.');
    update_user_meta($uid,'_cm_headline',$headline);
    update_user_meta($uid,'_cm_bio',$bio);
    update_user_meta($uid,'_cm_subjects',sanitize_text_field(mb_substr(cm_post('cm_subjects'),0,120)));
    cm_done('profile',cm_url('studio').'?tab=profile');
}
