<?php
defined('ABSPATH') || exit;
/* Every form posts back to its own page with nb_action and a nonce. Success redirects with ?done=<key>;
 * a failed check leaves the error in $GLOBALS['nb_form'] so the page re-renders with what was typed.
 * Field names never reuse WordPress query vars (name, order, hour, day, year, page, s...), which would change the main query. */

function nb_fail($action,$message){
    $GLOBALS['nb_form']=['action'=>$action,'error'=>$message];
    return null;
}
function nb_error($action){
    $f=$GLOBALS['nb_form']??null;
    return $f && $f['action']===$action ? $f['error'] : '';
}
function nb_old($key,$default=''){
    return isset($GLOBALS['nb_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function nb_old_text($key,$default=''){
    return isset($GLOBALS['nb_form']) && isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : $default;
}
function nb_go($url,$key){
    wp_safe_redirect(add_query_arg('done',$key,$url));
    exit;
}
function nb_back($fallback=''){
    $r=isset($_POST['back']) && is_string($_POST['back'])?esc_url_raw(wp_unslash($_POST['back'])):'';
    $r=remove_query_arg('done',$r);
    return $r!==''?wp_validate_redirect($r,$fallback?:nb_app_url()):($fallback?:nb_app_url());
}

const NB_PUBLIC_ACTIONS=['signup','login'];
add_action('template_redirect',function(){
    $app=(string)get_query_var('nb_app');
    if($app && !is_user_logged_in()){
        $next=nb_app_url($app==='home'?'':$app,(int)get_query_var('nb_id'),array_filter(['lesson'=>(int)nb_query('lesson'),'course'=>(int)nb_query('course')]));
        wp_safe_redirect(nb_url('login',['next'=>$next]));
        exit;
    }
    if(is_user_logged_in()){
        if($app==='ics')nb_send_ics();
        if($app==='team-export')nb_team_export();
    }
    if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_POST['nb_action']))return;
    $action=nb_post('nb_action');
    if(!wp_verify_nonce($_POST['nb_nonce']??'','nb_form'))return nb_fail($action,'This form expired. Reload the page and try again.');
    if(in_array($action,NB_PUBLIC_ACTIONS,true)){$fn='nb_do_'.$action;return $fn();}
    if(!is_user_logged_in())return nb_fail($action,'Log in to continue.');
    $fn='nb_do_'.$action;
    if(preg_match('/^[a-z_]+$/',$action) && function_exists($fn))return $fn();
    return nb_fail($action,'Unknown action.');
},5);

/* Accounts */
function nb_password_ok($pass){ return strlen($pass)>=10; }
// Limit repeated failed attempts without locking a user's account across networks.
function nb_attempt_key($action){
    return 'nb_try_'.$action.'_'.md5($_SERVER['REMOTE_ADDR']??'');
}
function nb_allow_attempt($action,$limit){
    $key=nb_attempt_key($action);
    $count=(int)get_transient($key);
    if($count >= $limit)return false;
    set_transient($key,$count+1,MINUTE_IN_SECONDS);
    return true;
}
function nb_do_signup(){
    if(!nb_allow_attempt('signup',12))return nb_fail('signup','Please wait a minute before signing up again.');
    if(nb_post('website')!=='')return nb_fail('signup','Sign-up could not be completed.');
    $name=nb_post('your_name');
    $email=sanitize_email(nb_post('your_email'));
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $invite=nb_find_invite(nb_post('invite'));
    if(mb_strlen($name)<2)return nb_fail('signup','Enter your name.');
    if(!is_email($email))return nb_fail('signup','Enter a valid email address.');
    if(email_exists($email))return nb_fail('signup','That email already has an account. Log in instead.');
    if(!nb_password_ok($pass))return nb_fail('signup','Use a password of at least 10 characters.');
    if($invite && strcasecmp($invite['email'],$email)!==0)return nb_fail('signup','This invite was sent to '.$invite['email'].'. Sign up with that address.');
    $login=sanitize_user(strtolower(strstr($email,'@',true)),true)?:'learner';
    $base=$login;$i=1;
    while(username_exists($login))$login=$base.(++$i);
    $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'nb_member']);
    if(is_wp_error($uid))return nb_fail('signup',$uid->get_error_message());
    update_user_meta($uid,'nb_plan','free');
    update_user_meta($uid,'nb_goal',isset(NB_GOALS[(int)nb_post('goal')])?(int)nb_post('goal'):60);
    delete_transient(nb_attempt_key('signup'));
    $role=nb_post('role');
    if($role==='teach'){
        update_user_meta($uid,'nb_instructor',1);
        update_user_meta($uid,'nb_headline',mb_substr(nb_post('headline'),0,90));
    }
    if($invite)nb_join_team($uid,$invite);
    wp_set_current_user($uid);
    wp_set_auth_cookie($uid,true);
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    if($invite)nb_go(nb_app_url(),'joined');
    if($role==='teach')nb_go(nb_app_url('teach'),'teacher');
    if($role==='team')nb_go(nb_app_url('team'),'welcome_team');
    if(nb_post('plan')==='plus')nb_go(nb_app_url('account',0,['plan'=>'plus']).'#plan','welcome');
    nb_go($next!==''?wp_validate_redirect($next,nb_app_url()):nb_app_url(),'welcome');
}
function nb_do_login(){
    if(!nb_allow_attempt('login',15))return nb_fail('login','Please wait a minute before trying to log in again.');
    $email=nb_post('login_email');
    $pass=isset($_POST['pass']) && is_string($_POST['pass'])?wp_unslash($_POST['pass']):'';
    $user=is_email($email)?get_user_by('email',$email):get_user_by('login',$email);
    $signed=$user?wp_signon(['user_login'=>$user->user_login,'user_password'=>$pass,'remember'=>!empty($_POST['remember'])],is_ssl()):null;
    if(!$signed || is_wp_error($signed))return nb_fail('login','That email and password don\'t match an account.');
    delete_transient(nb_attempt_key('login'));
    // wp_validate_redirect() passes an empty string straight through, so fall back explicitly.
    $next=isset($_POST['next']) && is_string($_POST['next'])?esc_url_raw(wp_unslash($_POST['next'])):'';
    $next=$next!==''?wp_validate_redirect($next,nb_app_url()):nb_app_url();
    wp_safe_redirect($next);
    exit;
}
function nb_do_invite_accept(){
    $inv=nb_find_invite(nb_post('invite'));
    $u=wp_get_current_user();
    if(!$inv)return nb_fail('invite_accept','This invite has expired or was cancelled.');
    if(strcasecmp($inv['email'],$u->user_email)!==0)return nb_fail('invite_accept','This invite was sent to '.$inv['email'].'. Log in with that address to accept it.');
    if(nb_team_of($u->ID) && nb_team_of($u->ID)!==$inv['team'])return nb_fail('invite_accept','You are already on another team. Leave it in your account first.');
    nb_join_team($u->ID,$inv);
    nb_go(nb_app_url(),'joined');
}
function nb_do_profile_save(){
    $uid=get_current_user_id();
    $name=nb_post('your_name');
    if(mb_strlen($name)<2)return nb_fail('profile_save','Enter your name.');
    wp_update_user(['ID'=>$uid,'display_name'=>$name,'first_name'=>strtok($name,' ')]);
    update_user_meta($uid,'nb_headline',mb_substr(nb_post('headline'),0,90));
    update_user_meta($uid,'nb_bio',mb_substr(nb_post_text('bio'),0,800));
    $g=(int)nb_post('goal');
    if(isset(NB_GOALS[$g]))update_user_meta($uid,'nb_goal',$g);
    empty($_POST['mute'])?delete_user_meta($uid,'nb_mute'):update_user_meta($uid,'nb_mute',1);
    nb_go(nb_app_url('account'),'profile');
}
function nb_do_password_save(){
    $u=wp_get_current_user();
    $old=isset($_POST['old_pass']) && is_string($_POST['old_pass'])?wp_unslash($_POST['old_pass']):'';
    $new=isset($_POST['new_pass']) && is_string($_POST['new_pass'])?wp_unslash($_POST['new_pass']):'';
    if(!wp_check_password($old,$u->user_pass,$u->ID))return nb_fail('password_save','Your current password isn\'t right.');
    if(!nb_password_ok($new))return nb_fail('password_save','Use a new password of at least 10 characters.');
    wp_set_password($new,$u->ID);
    wp_set_current_user($u->ID);
    wp_set_auth_cookie($u->ID,true);
    nb_go(nb_app_url('account'),'password');
}
function nb_do_become_instructor(){
    $uid=get_current_user_id();
    $head=nb_post('headline');
    if(mb_strlen($head)<4)return nb_fail('become_instructor','Add a one-line headline, such as "Data analyst, 9 years in retail".');
    update_user_meta($uid,'nb_instructor',1);
    update_user_meta($uid,'nb_headline',mb_substr($head,0,90));
    nb_go(nb_app_url('teach'),'teacher');
}
function nb_do_alerts_read(){
    $a=nb_alerts(get_current_user_id(),1);
    update_user_meta(get_current_user_id(),'nb_seen_alert',$a?$a[0]->ID:0);
    nb_go(nb_app_url('alerts'),'read');
}

/* Enrolling and buying */
function nb_action_course($action){
    $c=nb_get_course((int)nb_post('course'));
    if(!$c || (!nb_course_live($c) && !nb_can_edit_course($c)))return nb_fail($action,'That course isn\'t available.');
    return $c;
}
function nb_do_enroll(){
    $c=nb_action_course('enroll');
    if(!$c)return null;
    $uid=get_current_user_id();
    if(!nb_can_learn($uid,$c))return nb_fail('enroll','This course is '.nb_money(nb_price($c)).'. Buy it, or start Plus to learn every course.');
    nb_enroll($uid,$c,nb_is_free($c)?'free':(nb_pass($uid)?'pass':'purchase'));
    nb_go(nb_learn_url($c),'enrolled');
}
function nb_do_buy_course(){
    $c=nb_action_course('buy_course');
    if(!$c)return null;
    $uid=get_current_user_id();
    if(nb_is_free($c))return nb_do_enroll();
    if(nb_owns($uid,$c))nb_go(nb_learn_url($c),'enrolled');
    if((int)$c->post_author===$uid)return nb_fail('buy_course','You teach this course.');
    $url=nb_buy_course($uid,$c);
    if($url){wp_redirect($url);exit;}
    nb_go(nb_learn_url($c),'bought');
}
function nb_do_refund(){
    $o=get_post((int)nb_post('order_id'));
    $uid=get_current_user_id();
    if(!$o || $o->post_type!=='nb_order' || (int)nb_meta($o,'user')!==$uid)return nb_fail('refund','That order isn\'t yours.');
    if(!nb_refundable($o))return nb_fail('refund','Refunds are open for '.NB_REFUND_DAYS.' days, before you pass '.NB_REFUND_PROGRESS.'% of the course.');
    nb_set($o,'refunded',current_time('mysql'));
    $c=nb_get_course((int)nb_meta($o,'course'));
    if($c){
        $e=nb_enrollment($uid,$c);
        if($e && !nb_pass($uid))nb_set($e,'source','refunded');
        nb_alert((int)$c->post_author,'refund','A purchase of '.nb_name($c->ID).' was refunded.',nb_app_url('earnings'));
    }
    do_action('nibloom_refunded',$o->ID);
    nb_go(nb_app_url('account'),'refunded');
}
function nb_do_plus_start(){
    $uid=get_current_user_id();
    $cycle=nb_post('cycle')==='year'?'year':'month';
    if(nb_pass($uid)==='team')return nb_fail('plus_start','Your team seat already includes everything in Plus.');
    if(nb_plus_active($uid) && get_user_meta($uid,'nb_status',true)==='active')return nb_fail('plus_start','You already have Plus.');
    $trial=nb_post('trial')==='1' && !get_user_meta($uid,'nb_trial_used',true);
    if(get_user_meta($uid,'nb_status',true)==='trialing')return nb_fail('plus_start','Your trial turns into Plus on '.nb_date_label(get_user_meta($uid,'nb_period_end',true),'M j').'. Nothing to do.');
    $url=nb_start_plus($uid,$cycle,false,$trial);
    if($url){wp_redirect($url);exit;}
    nb_go(nb_app_url('account'),$trial?'trial':'plus');
}
function nb_do_plus_cancel(){
    $uid=get_current_user_id();
    if(!nb_plus_active($uid))return nb_fail('plus_cancel','You don\'t have Plus.');
    if(get_user_meta($uid,'nb_status',true)==='trialing'){delete_user_meta($uid,'nb_trial_convert');nb_end_plus($uid);nb_go(nb_app_url('account'),'plus_ended');}
    update_user_meta($uid,'nb_cancel_at',get_user_meta($uid,'nb_period_end',true));
    do_action('nibloom_plan_changed',$uid,'plus_cancel','');
    nb_go(nb_app_url('account'),'plus_cancelled');
}
function nb_do_plus_resume(){
    $uid=get_current_user_id();
    if(!nb_plus_active($uid))return nb_fail('plus_resume','You don\'t have Plus.');
    delete_user_meta($uid,'nb_cancel_at');
    nb_go(nb_app_url('account'),'plus_resumed');
}

/* Learning */
// Loads the course and lesson for a learning action and checks access. Returns [course, lesson, enrollment].
function nb_learning($action){
    $uid=get_current_user_id();
    $c=nb_get_course((int)nb_post('course'));
    $l=$c?nb_get_lesson((int)nb_post('lesson'),$c):null;
    if(!$c || !$l)return nb_fail($action,'That lesson isn\'t available.');
    if(!nb_can_learn($uid,$c))return nb_fail($action,nb_meta($l,'preview')?'Enroll to save your progress.':'This lesson is part of a paid course.');
    $e=nb_enroll($uid,$c,nb_is_free($c)?'free':(nb_owns($uid,$c)?'purchase':'pass'));
    return $e?[$c,$l,$e]:nb_fail($action,'Your enrollment couldn\'t be saved. Try again.');
}
function nb_do_lesson_done(){
    $r=nb_learning('lesson_done');
    if(!$r)return null;
    [$c,$l,$e]=$r;
    if(in_array(nb_lesson_type($l),['quiz','assignment'],true))return nb_fail('lesson_done','This lesson is completed by '.(nb_lesson_type($l)==='quiz'?'passing the quiz':'an instructor marking your work').'.');
    nb_complete_lesson($e,$l);
    $e=get_post($e->ID);
    if(nb_meta($e,'finished') && !nb_query('done'))nb_go(nb_learn_url($c,$l),'finished');
    $next=nb_next_lesson($e,$c);
    $go=nb_post('go')==='stay' || !$next || $next->ID===$l->ID?$l:$next;
    nb_go(nb_learn_url($c,$go),'lesson');
}
function nb_do_quiz_submit(){
    $r=nb_learning('quiz_submit');
    if(!$r)return null;
    [$c,$l,$e]=$r;
    if(nb_lesson_type($l)!=='quiz' || !nb_quiz($l))return nb_fail('quiz_submit','This lesson has no quiz.');
    $raw=$_POST['ans']??[];
    $ans=[];
    if(is_array($raw))foreach($raw as $i=>$v)$ans[(int)$i]=array_map('intval',is_array($v)?$v:[$v]);
    if(count(array_filter($ans))<count(nb_quiz($l)))return nb_fail('quiz_submit','Answer every question before you check.');
    $g=nb_grade_quiz($l,$ans);
    $q=(array)nb_meta($e,'quiz');
    $prev=$q[$l->ID]??['best'=>0,'tries'=>0];
    $q[$l->ID]=['best'=>max((int)$prev['best'],$g['score']),'tries'=>(int)$prev['tries']+1,'last'=>$g];
    nb_set($e,'quiz',$q);
    nb_set($e,'touched',current_time('mysql'));
    $passed=$g['score']>=nb_pass_mark($l);
    if($passed)nb_complete_lesson($e,$l);
    else nb_log_minutes(get_current_user_id(),1);
    $e=get_post($e->ID);
    nb_go(nb_learn_url($c,$l),nb_meta($e,'finished') && $passed && count(nb_done($e))===count(nb_lessons($c)) && $prev['best']<nb_pass_mark($l)?'finished':($passed?'quiz_pass':'quiz_fail'));
}
function nb_do_assignment_submit(){
    $r=nb_learning('assignment_submit');
    if(!$r)return null;
    [$c,$l,$e]=$r;
    $uid=get_current_user_id();
    if(nb_lesson_type($l)!=='assignment')return nb_fail('assignment_submit','This lesson has no assignment.');
    if(in_array($l->ID,nb_done($e),true))return nb_fail('assignment_submit','This assignment has already passed.');
    $text=mb_substr(nb_post_text('work'),0,6000);
    $link=esc_url_raw(nb_post('work_link'));
    if(mb_strlen($text)<40)return nb_fail('assignment_submit','Write at least a few sentences (40 characters or more).');
    if($link && !wp_http_validate_url($link))return nb_fail('assignment_submit','That link doesn\'t look right. Paste the full address, starting with https://.');
    $s=nb_submission($uid,$l);
    if($s && nb_meta($s,'state')==='submitted')return nb_fail('assignment_submit','Your work is waiting to be marked. You can edit it after the instructor replies.');
    $meta=['user'=>$uid,'course'=>$c->ID,'lesson'=>$l->ID,'text'=>$text,'link'=>$link,'state'=>'submitted','at'=>current_time('mysql')];
    if($s){foreach($meta as $k=>$v)nb_set($s,$k,$v);add_post_meta($s->ID,'_nb_history',['t'=>current_time('mysql'),'text'=>'Resubmitted']);}
    else nb_insert('submit',nb_name($l->ID).' by '.nb_user_name($uid),$uid,$meta);
    nb_set($e,'touched',current_time('mysql'));
    nb_log_minutes($uid,(int)nb_meta($l,'minutes'));
    nb_alert((int)$c->post_author,'submitted',nb_user_name($uid).' submitted '.nb_name($l->ID).' in '.nb_name($c->ID).'.',nb_app_url('grading'));
    nb_go(nb_learn_url($c,$l),'submitted');
}
function nb_do_note_save(){
    $r=nb_learning('note_save');
    if(!$r)return null;
    [$c,$l,$e]=$r;
    $n=(array)nb_meta($e,'notes');
    $text=mb_substr(nb_post_text('note'),0,4000);
    if($text==='')unset($n[$l->ID]);else $n[$l->ID]=$text;
    nb_set($e,'notes',$n);
    if(wp_doing_ajax() || nb_post('ajax')==='1'){wp_send_json_success(['saved'=>current_time('g:i a')]);}
    nb_go(nb_learn_url($c,$l),'note');
}
function nb_do_review_save(){
    $c=nb_action_course('review_save');
    if(!$c)return null;
    $uid=get_current_user_id();
    if(!nb_can_review($uid,$c))return nb_fail('review_save','You can review a course after finishing '.NB_REVIEW_AFTER.' lessons.');
    $rating=(int)nb_post('rating');
    $text=mb_substr(nb_post_text('review_text'),0,1500);
    if($rating<1 || $rating>5)return nb_fail('review_save','Choose from one to five stars.');
    if(mb_strlen($text)<20)return nb_fail('review_save','Say a little more: what did you use from this course?');
    $r=nb_review_of($uid,$c);
    $meta=['rating'=>$rating,'text'=>$text,'role'=>mb_substr(nb_post('reviewer_role'),0,60)?:nb_headline($uid)];
    if($r){foreach($meta as $k=>$v)nb_set($r,$k,$v);nb_set($r,'edited',current_time('mysql'));}
    elseif(nb_claim('nb_rev_'.$uid.'_'.$c->ID,1)){
        nb_insert('review',nb_user_name($uid).' on '.nb_name($c->ID),$uid,$meta+['user'=>$uid,'course'=>$c->ID]);
        nb_alert((int)$c->post_author,'review',nb_user_name($uid).' gave '.nb_name($c->ID).' '.$rating.' star'.($rating>1?'s':'').'.',nb_app_url('students',0,['course'=>$c->ID,'tab'=>'reviews']));
    }else return nb_fail('review_save','You already reviewed this course.');
    nb_refresh_stats($c);
    nb_go(nb_back(nb_learn_url($c)),'reviewed');
}
function nb_do_review_reply(){
    $r=get_post((int)nb_post('review'));
    $c=$r && $r->post_type==='nb_review'?nb_get_course((int)nb_meta($r,'course')):null;
    if(!$c || (int)$c->post_author!==get_current_user_id())return nb_fail('review_reply','You can only reply to reviews of your own courses.');
    $text=mb_substr(nb_post_text('reply'),0,800);
    if($text===''){nb_unset($r,'reply');nb_go(nb_back(),'reply');}
    if(mb_strlen($text)<5)return nb_fail('review_reply','Write a short reply.');
    nb_set($r,'reply',$text);
    nb_set($r,'reply_at',current_time('mysql'));
    nb_alert((int)nb_meta($r,'user'),'reply',nb_user_name($c->post_author).' replied to your review of '.nb_name($c->ID).'.',nb_course_url($c).'#reviews');
    nb_go(nb_back(),'reply');
}

/* Office hours */
function nb_do_hour_book(){
    $uid=get_current_user_id();
    $iid=(int)nb_post('instructor');
    $date=nb_post('slot_date');$time=nb_post('slot_time');
    $topic=mb_substr(nb_post_text('topic'),0,400);
    $back=nb_back(nb_app_url('hours'));
    if(!nb_pass($uid))return nb_fail('hour_book','Office hours come with Plus and Teams.');
    $mine=nb_hour_instructors($uid);
    if(!isset($mine[$iid]))return nb_fail('hour_book','You can book office hours with the instructors of courses you are taking.');
    if(!nb_hour_ok($iid,$date,$time))return nb_fail('hour_book','That time isn\'t open. Pick another.');
    if(nb_hours_this_month($uid)>=NB_HOUR_LIMIT && str_starts_with($date,nb_now()->format('Y-m')))return nb_fail('hour_book','You have used your '.NB_HOUR_LIMIT.' office hours for this month.');
    if(mb_strlen($topic)<10)return nb_fail('hour_book','Say what you\'d like to talk about, so the instructor can prepare.');
    if(!nb_claim(nb_hour_key($iid,$date,$time),0))return nb_fail('hour_book','Someone just booked that time. Pick another.');
    $course=(int)nb_post('course_id');
    if(!in_array($course,$mine[$iid],true))$course=$mine[$iid][0];
    $h=nb_insert('hour','Office hours: '.nb_user_name($uid).' with '.nb_user_name($iid),$uid,['learner'=>$uid,'instructor'=>$iid,'date'=>$date,'time'=>$time,'course'=>$course,'topic'=>$topic,'state'=>'booked']);
    update_option(nb_hour_key($iid,$date,$time),$h,false);
    $when=nb_date_label($date,'l, F j').' at '.nb_time_label($time);
    nb_alert($iid,'hour',nb_user_name($uid).' booked office hours on '.$when.'.',nb_app_url('hours'));
    nb_mail_user($iid,'Office hours booked: '.$when,nb_user_name($uid).' booked '.NB_HOUR_MINUTES.' minutes about '.nb_name($course).":\n\n".$topic,nb_app_url('hours'));
    nb_mail_user($uid,'Booked: office hours '.$when,'You\'re booked with '.nb_user_name($iid).'. '.(nb_hours_setup($iid)['link']?'Join here: '.nb_hours_setup($iid)['link']:''),nb_app_url('hours'));
    nb_go(add_query_arg('booked',$h,$back),'booked');
}
function nb_do_hour_cancel(){
    $uid=get_current_user_id();
    $h=get_post((int)nb_post('hour_id'));
    if(!$h || $h->post_type!=='nb_hour' || !in_array($uid,[(int)nb_meta($h,'learner'),(int)nb_meta($h,'instructor')],true))return nb_fail('hour_cancel','That booking isn\'t yours.');
    if(nb_meta($h,'state')!=='booked')return nb_fail('hour_cancel','That booking was already cancelled.');
    $note=mb_substr(nb_post_text('cancel_note'),0,300);
    $by_instructor=$uid===(int)nb_meta($h,'instructor');
    if($by_instructor && mb_strlen($note)<5)return nb_fail('hour_cancel','Add a short note for the learner.');
    nb_set($h,'state','cancelled');
    nb_set($h,'cancel_note',$note);
    nb_set($h,'cancel_by',$uid);
    delete_option(nb_hour_key((int)nb_meta($h,'instructor'),nb_meta($h,'date'),nb_meta($h,'time')));
    $other=$by_instructor?(int)nb_meta($h,'learner'):(int)nb_meta($h,'instructor');
    $text=nb_user_name($uid).' cancelled office hours on '.nb_date_label(nb_meta($h,'date'),'M j').' at '.nb_time_label(nb_meta($h,'time')).($note?': '.$note:'.');
    nb_alert($other,'hour_cancel',$text,nb_app_url('hours'));
    nb_mail_user($other,'Cancelled: office hours',$text,nb_app_url('hours'));
    nb_go(nb_app_url('hours'),'hour_cancelled');
}
function nb_do_hours_save(){
    $uid=get_current_user_id();
    if(!nb_is_instructor($uid))return nb_fail('hours_save','Only instructors hold office hours.');
    $days=array_values(array_intersect(NB_WEEKDAYS,nb_post_list('days')));
    $times=array_values(array_intersect(NB_HOUR_TIMES,nb_post_list('times')));
    $link=esc_url_raw(nb_post('call_link'));
    if($link && !wp_http_validate_url($link))return nb_fail('hours_save','The call link should be a full address starting with https://.');
    if(($days && !$times) || ($times && !$days))return nb_fail('hours_save','Choose at least one day and one time, or clear both to pause office hours.');
    update_user_meta($uid,'nb_hours',['days'=>$days,'times'=>$times,'link'=>$link,'note'=>mb_substr(nb_post_text('hours_note'),0,300)]);
    nb_go(nb_app_url('hours'),'hours_saved');
}

/* Teaching */
function nb_require_instructor($action){
    if(!nb_is_instructor())return nb_fail($action,'Turn on teaching in your account first.');
    return true;
}
function nb_do_course_save(){
    if(!nb_require_instructor('course_save'))return null;
    $uid=get_current_user_id();
    $id=(int)nb_post('course');
    $c=$id?nb_get_course($id):null;
    if($id && !nb_can_edit_course($c))return nb_fail('course_save','You can\'t edit that course.');
    $title=nb_post('course_title');
    $sub=nb_post('subtitle');
    $topic=nb_post('topic');
    $price=(float)nb_post('price');
    if(mb_strlen($title)<6 || mb_strlen($title)>80)return nb_fail('course_save','Give the course a title of 6 to 80 characters.');
    if(!isset(NB_TOPICS[$topic]))return nb_fail('course_save','Choose a topic.');
    if(!isset(NB_LEVELS[nb_post('level')]))return nb_fail('course_save','Choose a level.');
    if(!in_array($price,array_map('floatval',NB_PRICES),true))return nb_fail('course_save','Choose a price from the list.');
    $outcomes=array_slice(array_values(array_filter(array_map(fn($l)=>mb_substr(trim($l,"-* \t"),0,120),explode("\n",nb_post_text('outcomes'))))),0,6);
    $meta=['subtitle'=>mb_substr($sub,0,140),'topic'=>$topic,'level'=>nb_post('level'),'price'=>$price,'outcomes'=>$outcomes,
        'audience'=>mb_substr(nb_post('audience'),0,160),'about'=>mb_substr(nb_post_text('about'),0,5000),'pattern'=>isset(NB_PATTERNS[nb_post('pattern')])?nb_post('pattern'):'petals'];
    if($c){
        wp_update_post(['ID'=>$c->ID,'post_title'=>wp_slash($title)]);
        foreach($meta as $k=>$v)nb_set($c,$k,$v);
        nb_go(nb_app_url('course',$c->ID),'course_saved');
    }
    $new=wp_insert_post(['post_type'=>'nb_course','post_status'=>'draft','post_title'=>wp_slash($title),'post_name'=>sanitize_title($title),'post_author'=>$uid],true);
    if(is_wp_error($new))return nb_fail('course_save','The course couldn\'t be saved.');
    foreach($meta as $k=>$v)nb_set($new,$k,$v);
    nb_go(nb_app_url('course',$new),'course_added');
}
function nb_edit_course_from_post($action){
    $c=nb_get_course((int)nb_post('course'));
    if(!$c || !nb_can_edit_course($c))return nb_fail($action,'You can\'t edit that course.');
    return $c;
}
// What a course still needs before it can go to review.
function nb_course_gaps($c){
    $gaps=[];
    $ls=nb_lessons($c);
    if(count($ls)<3)$gaps[]='At least three lessons';
    if(count(nb_outcomes($c))<2)$gaps[]='Two or more things learners will be able to do';
    if(mb_strlen((string)nb_meta($c,'subtitle'))<10)$gaps[]='A subtitle';
    if(!array_filter($ls,fn($l)=>nb_meta($l,'preview')))$gaps[]='One free preview lesson';
    foreach($ls as $l)if(nb_lesson_type($l)==='quiz' && !nb_quiz($l))$gaps[]='Questions in the quiz "'.nb_name($l->ID).'"';
    return $gaps;
}
function nb_do_course_submit(){
    $c=nb_edit_course_from_post('course_submit');
    if(!$c)return null;
    if($c->post_status!=='draft')return nb_fail('course_submit','This course is already '.($c->post_status==='pending'?'waiting for review':'published').'.');
    if($g=nb_course_gaps($c))return nb_fail('course_submit','Before review, add: '.strtolower(implode('; ',$g)).'.');
    wp_update_post(['ID'=>$c->ID,'post_status'=>'pending']);
    nb_unset($c,'review_note');
    foreach(get_users(['meta_key'=>'nb_moderator','meta_value'=>1,'fields'=>'ID']) as $m)nb_alert((int)$m,'review_queue',nb_user_name($c->post_author).' sent '.nb_name($c->ID).' for review.',nb_app_url('moderate'));
    nb_go(nb_app_url('course',$c->ID),'submitted_review');
}
function nb_do_course_withdraw(){
    $c=nb_edit_course_from_post('course_withdraw');
    if(!$c)return null;
    if($c->post_status==='publish' && nb_learner_count($c))return nb_fail('course_withdraw','Learners are enrolled. The course stays published so they keep their access.');
    wp_update_post(['ID'=>$c->ID,'post_status'=>'draft']);
    nb_go(nb_app_url('course',$c->ID),'withdrawn');
}
function nb_do_course_delete(){
    $c=nb_edit_course_from_post('course_delete');
    if(!$c)return null;
    if(nb_learner_count($c) || nb_find('order',['course'=>$c->ID],['fields'=>'ids','numberposts'=>1]))return nb_fail('course_delete','This course has learners or sales, so it can\'t be deleted.');
    if(nb_post('confirm')!=='delete')return nb_fail('course_delete','Type delete to confirm.');
    wp_delete_post($c->ID,true);
    nb_go(nb_app_url('teach'),'course_deleted');
}
function nb_do_lesson_save(){
    $c=nb_edit_course_from_post('lesson_save');
    if(!$c)return null;
    $id=(int)nb_post('lesson');
    $l=$id?nb_get_lesson($id,$c):null;
    if($id && !$l)return nb_fail('lesson_save','That lesson isn\'t in this course.');
    $title=nb_post('lesson_title');
    $type=nb_post('ltype');
    $min=(int)nb_post('minutes');
    if(mb_strlen($title)<3)return nb_fail('lesson_save','Give the lesson a title.');
    if(!isset(NB_TYPES[$type]))return nb_fail('lesson_save','Choose a lesson type.');
    if($min<1 || $min>30)return nb_fail('lesson_save','Micro-lessons run 1 to 30 minutes.');
    $body=mb_substr(nb_post_text('body'),0,20000);
    $video=nb_post('video_url');
    if($type==='video' && !nb_video_embed($video))return nb_fail('lesson_save','Paste a YouTube or Vimeo link for a video lesson.');
    if(in_array($type,['slides','reading','assignment'],true) && mb_strlen($body)<30)return nb_fail('lesson_save',$type==='assignment'?'Describe the task: what to do and what good work looks like.':'Add the lesson text.');
    $quiz=[];
    if($type==='quiz'){
        foreach((array)($_POST['qq']??[]) as $i=>$qtext){
            $qtext=is_string($qtext)?sanitize_text_field(wp_unslash($qtext)):'';
            if($qtext==='')continue;
            $opts=[];$ok=[];
            $raw=isset($_POST['qo'][$i]) && is_string($_POST['qo'][$i])?sanitize_textarea_field(wp_unslash($_POST['qo'][$i])):'';
            foreach(array_filter(array_map('trim',explode("\n",$raw))) as $line){
                if(str_starts_with($line,'*')){$ok[]=count($opts);$line=ltrim($line,'* ');}
                $opts[]=mb_substr($line,0,200);
            }
            if(count($opts)<2 || !$ok)return nb_fail('lesson_save','Question '.(count($quiz)+1).' needs at least two answers, with the right one starting with *.');
            $why=isset($_POST['qw'][$i]) && is_string($_POST['qw'][$i])?sanitize_text_field(wp_unslash($_POST['qw'][$i])):'';
            $quiz[]=['q'=>mb_substr($qtext,0,300),'opts'=>array_slice($opts,0,6),'ok'=>$ok,'why'=>mb_substr($why,0,400)];
        }
        if(!$quiz)return nb_fail('lesson_save','Add at least one question.');
    }
    $meta=['type'=>$type,'minutes'=>$min,'section'=>mb_substr(nb_post('section'),0,60),'preview'=>!empty($_POST['preview'])?1:0,'video'=>$type==='video'?esc_url_raw($video):'','quiz'=>$quiz,'pass'=>max(50,min(100,(int)nb_post('pass_mark',(string)NB_PASS_MARK)))];
    if($l){
        wp_update_post(['ID'=>$l->ID,'post_title'=>wp_slash($title),'post_content'=>wp_slash($body)]);
        foreach($meta as $k=>$v)nb_set($l,$k,$v);
    }else{
        $n=count(nb_lessons($c));
        $lid=nb_insert('lesson',$title,$c->post_author,$meta+['course'=>$c->ID,'order'=>$n+1],['post_content'=>wp_slash($body)]);
        $l=get_post($lid);
    }
    unset($GLOBALS['nb_lessons']);
    nb_go(nb_app_url('course',$c->ID).'#lesson-'.$l->ID,$id?'lesson_saved':'lesson_added');
}
function nb_do_lesson_move(){
    $c=nb_edit_course_from_post('lesson_move');
    if(!$c)return null;
    $ls=nb_lessons($c);
    $ids=array_map(fn($l)=>$l->ID,$ls);
    $i=array_search((int)nb_post('lesson'),$ids,true);
    $dir=nb_post('dir')==='up'?-1:1;
    if($i===false || !isset($ids[$i+$dir]))nb_go(nb_app_url('course',$c->ID),'lesson_moved');
    [$ids[$i],$ids[$i+$dir]]=[$ids[$i+$dir],$ids[$i]];
    foreach($ids as $n=>$lid)nb_set($lid,'order',$n+1);
    unset($GLOBALS['nb_lessons']);
    nb_go(nb_app_url('course',$c->ID).'#lesson-'.(int)nb_post('lesson'),'lesson_moved');
}
function nb_do_lesson_delete(){
    $c=nb_edit_course_from_post('lesson_delete');
    if(!$c)return null;
    $l=nb_get_lesson((int)nb_post('lesson'),$c);
    if(!$l)return nb_fail('lesson_delete','That lesson isn\'t in this course.');
    if(nb_course_live($c) && count(nb_lessons($c))<=3)return nb_fail('lesson_delete','A published course needs at least three lessons.');
    foreach(nb_find('submit',['lesson'=>$l->ID],['fields'=>'ids']) as $s)wp_delete_post($s,true);
    wp_delete_post($l->ID,true);
    unset($GLOBALS['nb_lessons']);
    foreach(nb_lessons($c) as $n=>$x)nb_set($x,'order',$n+1);
    nb_go(nb_app_url('course',$c->ID),'lesson_deleted');
}
function nb_do_grade(){
    $s=get_post((int)nb_post('submission'));
    $c=$s && $s->post_type==='nb_submit'?nb_get_course((int)nb_meta($s,'course')):null;
    if(!$c || !nb_can_edit_course($c))return nb_fail('grade','You can only mark work in your own courses.');
    if(nb_meta($s,'state')!=='submitted')return nb_fail('grade','This work was already marked.');
    $verdict=nb_post('verdict');
    $fb=mb_substr(nb_post_text('feedback'),0,2000);
    if(!in_array($verdict,['passed','revise'],true))return nb_fail('grade','Choose Pass or Needs another try.');
    if(mb_strlen($fb)<15)return nb_fail('grade','Write a sentence or two of feedback. Learners read it closely.');
    nb_set($s,'state',$verdict);
    nb_set($s,'feedback',$fb);
    nb_set($s,'graded_by',get_current_user_id());
    nb_set($s,'graded_at',current_time('mysql'));
    $uid=(int)nb_meta($s,'user');
    $l=nb_get_lesson((int)nb_meta($s,'lesson'),$c);
    if($verdict==='passed' && $l && ($e=nb_enrollment($uid,$c))){
        $done=nb_done($e);
        if(!in_array($l->ID,$done,true)){$done[]=$l->ID;nb_set($e,'done',$done);nb_check_finish($e);}
    }
    $text=nb_user_name(get_current_user_id()).' marked your '.nb_name((int)nb_meta($s,'lesson')).': '.($verdict==='passed'?'passed.':'needs another try.');
    nb_alert($uid,$verdict==='passed'?'graded':'revise',$text,nb_learn_url($c,(int)nb_meta($s,'lesson')));
    nb_mail_user($uid,$verdict==='passed'?'Passed: '.nb_name((int)nb_meta($s,'lesson')):'Feedback on your assignment',$text."\n\n".$fb,nb_learn_url($c,(int)nb_meta($s,'lesson')));
    nb_go(nb_app_url('grading'),'graded');
}

/* Moderation */
function nb_mod_course($action){
    if(!nb_is_moderator())return nb_fail($action,'Only moderators review courses.');
    $c=nb_get_course((int)nb_post('course'));
    return $c?:nb_fail($action,'That course no longer exists.');
}
function nb_do_course_approve(){
    $c=nb_mod_course('course_approve');
    if(!$c)return null;
    if($c->post_status!=='pending')return nb_fail('course_approve','This course isn\'t waiting for review.');
    if($g=nb_course_gaps($c))return nb_fail('course_approve','Still missing: '.strtolower(implode('; ',$g)).'.');
    wp_update_post(['ID'=>$c->ID,'post_status'=>'publish','post_date'=>current_time('mysql'),'post_date_gmt'=>current_time('mysql',true)]);
    nb_set($c,'approved_by',get_current_user_id());
    nb_unset($c,'review_note');
    nb_refresh_stats($c);
    nb_alert((int)$c->post_author,'approved',nb_name($c->ID).' is live in the catalogue.',nb_course_url($c));
    nb_mail_user((int)$c->post_author,'Published: '.nb_name($c->ID),'Your course passed review and is live in the Nibloom catalogue.',nb_course_url($c));
    nb_go(nb_app_url('moderate'),'approved');
}
function nb_do_course_return(){
    $c=nb_mod_course('course_return');
    if(!$c)return null;
    $note=mb_substr(nb_post_text('review_note'),0,1200);
    if(mb_strlen($note)<15)return nb_fail('course_return','Tell the instructor what to change.');
    if($c->post_status==='publish' && nb_learner_count($c))return nb_fail('course_return','Learners are enrolled in this course. Contact the instructor instead of unpublishing it.');
    wp_update_post(['ID'=>$c->ID,'post_status'=>'draft']);
    nb_set($c,'review_note',$note);
    nb_alert((int)$c->post_author,'returned',nb_name($c->ID).' needs changes before it can be published.',nb_app_url('course',$c->ID));
    nb_mail_user((int)$c->post_author,'Changes needed: '.nb_name($c->ID),$note,nb_app_url('course',$c->ID));
    nb_go(nb_app_url('moderate'),'returned');
}
function nb_do_course_feature(){
    $c=nb_mod_course('course_feature');
    if(!$c)return null;
    nb_meta($c,'featured')?nb_unset($c,'featured'):nb_set($c,'featured',1);
    nb_go(nb_app_url('moderate',0,['tab'=>'live']),'featured');
}
function nb_do_review_hide(){
    if(!nb_is_moderator())return nb_fail('review_hide','Only moderators hide reviews.');
    $r=get_post((int)nb_post('review'));
    if(!$r || $r->post_type!=='nb_review')return nb_fail('review_hide','That review no longer exists.');
    if(nb_meta($r,'hidden'))nb_unset($r,'hidden');
    else{
        $why=nb_post('hide_reason');
        if(mb_strlen($why)<4)return nb_fail('review_hide','Give a reason, such as "Off-topic" or "Personal details".');
        nb_set($r,'hidden',$why);
    }
    nb_refresh_stats((int)nb_meta($r,'course'));
    nb_go(nb_app_url('moderate',0,['tab'=>'reviews']),'review_moderated');
}

/* Teams */
function nb_my_team($action,$manager=true){
    $uid=get_current_user_id();
    $t=nb_team_of($uid);
    if(!$t)return nb_fail($action,'You aren\'t on a team.');
    if($manager && !nb_is_team_manager($uid))return nb_fail($action,'Only team managers can do that.');
    return get_post($t);
}
function nb_do_team_create(){
    $uid=get_current_user_id();
    if(nb_team_of($uid))return nb_fail('team_create','You are already on a team.');
    $name=nb_post('team_name');
    $seats=(int)nb_post('seats');
    $cycle=nb_post('cycle')==='year'?'year':'month';
    if(mb_strlen($name)<2)return nb_fail('team_create','Enter your team or company name.');
    if($seats<NB_TEAM['min'] || $seats>NB_TEAM['max'])return nb_fail('team_create','Teams start at '.NB_TEAM['min'].' seats and go up to '.NB_TEAM['max'].'.');
    $url=nb_create_team($uid,$name,$seats,$cycle);
    if($url){wp_redirect($url);exit;}
    nb_go(nb_app_url('team'),'team_created');
}
function nb_do_team_invite(){
    $t=nb_my_team('team_invite');
    if(!$t)return null;
    if(!nb_team_active($t))return nb_fail('team_invite','Your Teams plan has ended. Restart it to invite people.');
    $emails=array_values(array_unique(array_filter(array_map(fn($e)=>sanitize_email(trim($e)),preg_split('/[\s,;]+/',nb_post_text('emails'))))));
    if(!$emails)return nb_fail('team_invite','Enter one or more email addresses.');
    $bad=array_filter($emails,fn($e)=>!is_email($e));
    if($bad)return nb_fail('team_invite','Check these addresses: '.implode(', ',$bad).'.');
    $room=(int)nb_meta($t,'seats')-nb_team_used($t->ID);
    if(count($emails)>$room)return nb_fail('team_invite','You have '.$room.' free seat'.($room===1?'':'s').'. Add seats in Billing first.');
    $inv=nb_team_invites($t->ID);
    $members=array_map(fn($u)=>strtolower($u->user_email),nb_team_members($t->ID));
    $sent=0;
    foreach($emails as $e){
        if(in_array(strtolower($e),$members,true) || in_array(strtolower($e),array_map(fn($i)=>strtolower($i['email']),$inv),true))continue;
        $other=get_user_by('email',$e);
        if($other && nb_team_of($other->ID))return nb_fail('team_invite',$e.' is already on another team.');
        $tok=nb_token(24);
        $inv[$tok]=['email'=>$e,'at'=>current_time('mysql'),'by'=>get_current_user_id()];
        update_option('nb_invite_'.$tok,$t->ID,false);
        $link=$other?nb_url('login',['invite'=>$tok]):nb_url('signup',['invite'=>$tok]);
        nb_mail($e,nb_user_name(get_current_user_id()).' invited you to '.nb_name($t->ID),'You have a Nibloom Teams seat: every course, office hours and certificates. Accept here:',$link);
        if($other)nb_alert($other->ID,'team','You were invited to join '.nb_name($t->ID).'.',nb_url('login',['invite'=>$tok]));
        $sent++;
    }
    nb_set($t,'invites',$inv);
    nb_go(nb_app_url('team'),$sent?'invited':'nothing_new');
}
function nb_do_invite_cancel(){
    $t=nb_my_team('invite_cancel');
    if(!$t)return null;
    $tok=nb_post('token');
    $inv=nb_team_invites($t->ID);
    if(!isset($inv[$tok]))return nb_fail('invite_cancel','That invite was already used or cancelled.');
    unset($inv[$tok]);
    nb_set($t,'invites',$inv);
    delete_option('nb_invite_'.$tok);
    nb_go(nb_app_url('team'),'invite_cancelled');
}
function nb_do_member_remove(){
    $t=nb_my_team('member_remove');
    if(!$t)return null;
    $mid=(int)nb_post('member');
    if(nb_team_of($mid)!==$t->ID)return nb_fail('member_remove','That person isn\'t on your team.');
    if($mid===(int)nb_meta($t,'owner'))return nb_fail('member_remove','The team owner can\'t be removed.');
    delete_user_meta($mid,'nb_team');
    nb_set($t,'managers',array_values(array_diff(array_map('intval',(array)nb_meta($t,'managers')),[$mid])));
    nb_alert($mid,'team','You were removed from '.nb_name($t->ID).'. Your progress and certificates stay with you.',nb_app_url());
    nb_go(nb_app_url('team'),'member_removed');
}
function nb_do_member_manager(){
    $t=nb_my_team('member_manager');
    if(!$t)return null;
    $mid=(int)nb_post('member');
    if(nb_team_of($mid)!==$t->ID)return nb_fail('member_manager','That person isn\'t on your team.');
    if($mid===(int)nb_meta($t,'owner'))return nb_fail('member_manager','The owner is always a manager.');
    $m=array_map('intval',(array)nb_meta($t,'managers'));
    $m=in_array($mid,$m,true)?array_values(array_diff($m,[$mid])):array_merge($m,[$mid]);
    nb_set($t,'managers',$m);
    nb_go(nb_app_url('team'),'role');
}
function nb_do_team_assign(){
    $t=nb_my_team('team_assign');
    if(!$t)return null;
    $c=nb_get_course((int)nb_post('course'));
    if(!$c || !nb_course_live($c))return nb_fail('team_assign','Choose a published course.');
    $due=nb_post('due');
    if(!nb_date($due) || nb_days_until($due)<1)return nb_fail('team_assign','Choose a due date after today.');
    $who=nb_post('who');
    $users='all';
    if($who!=='all'){
        $ids=array_map('intval',nb_post_list('members'));
        $valid=array_map(fn($u)=>$u->ID,nb_team_members($t->ID));
        $users=array_values(array_intersect($ids,$valid));
        if(!$users)return nb_fail('team_assign','Choose who should take it, or assign it to everyone.');
    }
    $a=nb_team_assignments($t->ID);
    $a['a'.dechex(time()).wp_rand(10,99)]=['course'=>$c->ID,'due'=>$due,'users'=>$users,'by'=>get_current_user_id(),'at'=>current_time('mysql')];
    nb_set($t,'assign',$a);
    foreach(nb_team_members($t->ID) as $m){
        if($users!=='all' && !in_array($m->ID,$users,true))continue;
        nb_alert($m->ID,'assigned',nb_name($t->ID).' assigned you '.nb_name($c->ID).', due '.nb_date_label($due,'M j').'.',nb_learn_url($c));
        nb_mail_user($m->ID,'New course: '.nb_name($c->ID),nb_user_name(get_current_user_id()).' assigned you '.nb_name($c->ID).' ('.nb_minutes_label(nb_course_minutes($c)).'), due '.nb_date_label($due,'l, F j').'.',nb_learn_url($c));
    }
    nb_go(nb_app_url('team',0,['tab'=>'assign']),'assigned');
}
function nb_do_assign_remove(){
    $t=nb_my_team('assign_remove');
    if(!$t)return null;
    $a=nb_team_assignments($t->ID);
    unset($a[nb_post('assign')]);
    nb_set($t,'assign',$a);
    nb_go(nb_app_url('team',0,['tab'=>'assign']),'unassigned');
}
function nb_do_team_seats(){
    $t=nb_my_team('team_seats');
    if(!$t)return null;
    if((int)nb_meta($t,'owner')!==get_current_user_id())return nb_fail('team_seats','Only the team owner changes billing.');
    $seats=(int)nb_post('seats');
    $cycle=nb_post('cycle')==='year'?'year':'month';
    if($seats<NB_TEAM['min'] || $seats>NB_TEAM['max'])return nb_fail('team_seats','Choose '.NB_TEAM['min'].' to '.NB_TEAM['max'].' seats.');
    if($seats<nb_team_used($t->ID))return nb_fail('team_seats',nb_team_used($t->ID).' seats are taken or invited. Remove people or cancel invites first.');
    $url=nb_checkout('team_seats',['team'=>$t->ID,'seats'=>$seats,'cycle'=>$cycle],get_current_user_id());
    if($url){wp_redirect($url);exit;}
    $was=(int)nb_meta($t,'seats');
    nb_set($t,'seats',$seats);
    nb_set($t,'cycle',$cycle);
    if(!nb_team_active($t)){nb_set($t,'status','active');nb_set($t,'period_end',nb_now()->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));}
    nb_unset($t,'cancel_at');
    if($seats>$was || !nb_meta($t,'period_end'))nb_order(get_current_user_id(),'team',nb_team_charge(max(1,$seats-$was),$cycle),nb_name($t->ID).': '.($seats-$was).' more seats',['team'=>$t->ID,'seats'=>$seats,'cycle'=>$cycle]);
    do_action('nibloom_team_changed',$t->ID);
    nb_go(nb_app_url('team',0,['tab'=>'billing']),'seats');
}
function nb_do_team_cancel(){
    $t=nb_my_team('team_cancel');
    if(!$t)return null;
    if((int)nb_meta($t,'owner')!==get_current_user_id())return nb_fail('team_cancel','Only the team owner changes billing.');
    nb_meta($t,'cancel_at')?nb_unset($t,'cancel_at'):nb_set($t,'cancel_at',nb_meta($t,'period_end'));
    nb_go(nb_app_url('team',0,['tab'=>'billing']),nb_meta($t,'cancel_at')?'team_cancelled':'team_resumed');
}
function nb_do_team_leave(){
    $t=nb_my_team('team_leave',false);
    if(!$t)return null;
    $uid=get_current_user_id();
    if($uid===(int)nb_meta($t,'owner'))return nb_fail('team_leave','The owner can\'t leave the team. Cancel the plan instead.');
    delete_user_meta($uid,'nb_team');
    nb_set($t,'managers',array_values(array_diff(array_map('intval',(array)nb_meta($t,'managers')),[$uid])));
    foreach((array)nb_meta($t,'managers') as $m)nb_alert((int)$m,'team',nb_user_name($uid).' left '.nb_name($t->ID).'.',nb_app_url('team'));
    nb_go(nb_app_url('account'),'left_team');
}

/* Downloads */
function nb_send_ics(){
    $h=get_post((int)get_query_var('nb_id'));
    $uid=get_current_user_id();
    if(!$h || $h->post_type!=='nb_hour' || !in_array($uid,[(int)nb_meta($h,'learner'),(int)nb_meta($h,'instructor')],true))wp_die('That booking isn\'t yours.','Not found',404);
    $start=nb_hour_start($h)->setTimezone(new DateTimeZone('UTC'));
    $end=$start->modify('+'.NB_HOUR_MINUTES.' minutes');
    $link=nb_hours_setup((int)nb_meta($h,'instructor'))['link'];
    $esc=fn($s)=>str_replace(["\\",",",";","\n"],["\\\\","\\,","\\;","\\n"],(string)$s);
    $ics="BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Nibloom//Office hours//EN\r\nBEGIN:VEVENT\r\nUID:nibloom-hour-".$h->ID.'@'.wp_parse_url(home_url(),PHP_URL_HOST)."\r\nDTSTAMP:".gmdate('Ymd\THis\Z')."\r\nDTSTART:".$start->format('Ymd\THis\Z')."\r\nDTEND:".$end->format('Ymd\THis\Z')
        ."\r\nSUMMARY:".$esc('Nibloom office hours: '.nb_user_name((int)nb_meta($h,'learner')).' and '.nb_user_name((int)nb_meta($h,'instructor')))
        ."\r\nDESCRIPTION:".$esc(nb_name((int)nb_meta($h,'course'))."\n".nb_meta($h,'topic').($link?"\n".$link:''))
        .($link?"\r\nURL:".$esc($link):'')."\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";
    nocache_headers();
    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="nibloom-office-hours.ics"');
    echo $ics;
    exit;
}
function nb_team_export(){
    $uid=get_current_user_id();
    $t=nb_team_of($uid);
    if(!$t || !nb_is_team_manager($uid))wp_die('Only team managers can export progress.','Not allowed',403);
    $cell=function($v){ $v=(string)$v; return preg_match('/^[=+\-@\t\r]/',$v)?"'".$v:$v; }; // no spreadsheet formulas
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.sanitize_file_name(nb_name($t).'-progress-'.nb_today()).'.csv"');
    $out=fopen('php://output','w');
    fputcsv($out,['Name','Email','Course','Assigned','Due','Progress %','Status','Finished','Certificate']);
    foreach(nb_team_members($t) as $m){
        $rows=[];
        foreach(nb_assigned_to($t,$m->ID) as $a)$rows[(int)$a['course']]=$a;
        foreach(nb_enrollments($m->ID) as $e)$rows[(int)nb_meta($e,'course')]??=null;
        foreach($rows as $cid=>$a){
            $e=nb_enrollment($m->ID,$cid);
            $p=nb_progress($e,nb_get_course($cid));
            $status=$e && nb_meta($e,'finished')?'Finished':($a && nb_days_until($a['due'])<0?'Overdue':($e?'In progress':'Not started'));
            fputcsv($out,array_map($cell,[$m->display_name,$m->user_email,nb_name($cid),$a?'Yes':'No',$a?$a['due']:'',$p,$status,$e?substr((string)nb_meta($e,'finished'),0,10):'',$e && nb_meta($e,'cert')?nb_cert_url(nb_meta($e,'cert')):'']));
        }
    }
    fclose($out);
    exit;
}
