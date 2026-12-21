<?php
/*
Plugin Name: Nibloom Core
Description: A micro-course platform for working professionals: a public course catalogue, short lessons (slides, reading, video, quizzes and assignments), learner accounts with progress, streaks and certificates, instructor tools with grading and office hours, course moderation, team seats with assigned courses, reviews, and course sales and the Plus subscription in test mode, ready for a payment provider.
Version: 1.0.0
Requires PHP: 8.1
Text Domain: nibloom
*/
defined('ABSPATH') || exit;

// Topic => [name, icon, short blurb, colour]. Topics drive the catalogue filters and the /courses/topic/<slug>/ pages.
const NB_TOPICS=[
    'ai-at-work'=>['AI at work','sparkles','Use AI assistants for real work, safely, without the hype.','#6D4AFF'],
    'data'=>['Data and spreadsheets','chart-column','Pivot tables, dashboards and the numbers your job runs on.','#1C7C6B'],
    'leadership'=>['Leadership and management','users','First-time managers, one-to-ones, feedback and running a team.','#C2410C'],
    'communication'=>['Communication and writing','message-square','Emails, updates and meetings that get a decision.','#D6336C'],
    'projects'=>['Product and project management','list-checks','Scoping, planning and shipping work with other people.','#2563EB'],
    'finance'=>['Finance for non-finance people','calculator','Read a P&L, build a budget and talk to finance with confidence.','#0E7490'],
    'marketing'=>['Marketing and sales','megaphone','Customer research, positioning and conversations that sell.','#B45309'],
    'productivity'=>['Productivity and wellbeing','sun','Focus, energy and a working week you can sustain.','#4D7C0F'],
];
const NB_LEVELS=['beginner'=>'Beginner','intermediate'=>'Intermediate','advanced'=>'Advanced'];
// Lesson type => [label, icon, what it is]
const NB_TYPES=[
    'slides'=>['Slides','presentation','Short cards the learner steps through. Separate cards with a line of three dashes.'],
    'reading'=>['Reading','file-text','A short article.'],
    'video'=>['Video','circle-play','A YouTube or Vimeo video with notes underneath.'],
    'quiz'=>['Quiz','list-checks','Questions marked straight away. The learner needs the pass mark to complete it.'],
    'assignment'=>['Assignment','notebook-pen','A short task the learner submits and the instructor marks.'],
];
const NB_LENGTHS=['short'=>['Under 30 minutes',0,29],'medium'=>['30 to 60 minutes',30,60],'long'=>['Over an hour',61,100000]];
const NB_SORTS=['popular'=>'Most popular','rating'=>'Highest rated','new'=>'Newest','short'=>'Shortest first'];
// Cover patterns an instructor can pick. The colour comes from the topic.
const NB_PATTERNS=['petals'=>'Petals','grid'=>'Grid','waves'=>'Waves','rings'=>'Rings','steps'=>'Steps'];
// Plans. Prices in US dollars. "year" is the monthly price billed yearly.
const NB_PLUS=['name'=>'Plus','month'=>24,'year'=>16,'trial'=>7];
const NB_TEAM=['name'=>'Teams','month'=>14,'year'=>11,'min'=>3,'max'=>250];
const NB_PRICES=[0,9,14,19,24,29,34,39,49];
const NB_SHARE=0.7;          // instructor share of a direct course sale
const NB_MINUTE_RATE=0.04;   // paid to instructors per lesson minute completed by Plus and Teams learners
const NB_REFUND_DAYS=30;
const NB_REFUND_PROGRESS=30; // percent of a course after which a purchase can't be refunded
const NB_PASS_MARK=70;
const NB_REVIEW_AFTER=2;     // lessons a learner completes before they can review
const NB_GOALS=[30=>'30 minutes a week',60=>'1 hour a week',90=>'90 minutes a week',150=>'2.5 hours a week'];
// Office hours: short video calls with an instructor, for Plus and Teams learners.
const NB_HOUR_DAYS=14;
const NB_HOUR_LIMIT=2;       // bookings per learner per calendar month
const NB_HOUR_MINUTES=20;
const NB_HOUR_TIMES=['08:00','08:30','09:00','12:00','12:30','13:00','17:00','17:30','18:00','18:30'];
const NB_WEEKDAYS=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const NB_PAGES=[
    'courses'=>'Courses','pricing'=>'Pricing','compare'=>'Compare online learning platforms','reviews'=>'Learner reviews',
    'teams'=>'Nibloom for teams','teach'=>'Teach on Nibloom','login'=>'Log in','signup'=>'Join Nibloom'
];

function nb_register(){
    $hidden=['public'=>false,'show_ui'=>true,'show_in_menu'=>'nibloom','show_in_rest'=>false,'supports'=>['title','author'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true,'delete_with_user'=>true];
    register_post_type('nb_course',['label'=>'Courses','public'=>true,'publicly_queryable'=>true,'exclude_from_search'=>true,'show_ui'=>true,'show_in_menu'=>'nibloom','show_in_rest'=>false,'has_archive'=>false,
        'rewrite'=>['slug'=>'courses','with_front'=>false,'feeds'=>false,'pages'=>false],'supports'=>['title','author'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true,'delete_with_user'=>true]);
    register_post_type('nb_lesson',['label'=>'Lessons','delete_with_user'=>false]+$hidden);
    register_post_type('nb_enroll',['label'=>'Enrollments']+$hidden);
    register_post_type('nb_submit',['label'=>'Assignment submissions']+$hidden);
    register_post_type('nb_review',['label'=>'Reviews']+$hidden);
    register_post_type('nb_order',['label'=>'Orders','delete_with_user'=>false]+$hidden);
    register_post_type('nb_hour',['label'=>'Office hours']+$hidden);
    register_post_type('nb_team',['label'=>'Teams','delete_with_user'=>false]+$hidden);
    register_post_type('nb_alert',['label'=>'Notifications']+$hidden);
    add_rewrite_rule('^courses/topic/([a-z-]+)/?$','index.php?pagename=courses&nb_topic=$matches[1]','top');
    add_rewrite_rule('^app/?$','index.php?nb_app=home','top');
    add_rewrite_rule('^app/([a-z-]+)/?$','index.php?nb_app=$matches[1]','top');
    add_rewrite_rule('^app/([a-z-]+)/([0-9]+)/?$','index.php?nb_app=$matches[1]&nb_id=$matches[2]','top');
    add_rewrite_rule('^certificate/([A-Za-z0-9]{12})/?$','index.php?nb_cert=$matches[1]','top');
}
add_action('init','nb_register');
add_filter('query_vars',fn($v)=>array_merge($v,['nb_app','nb_id','nb_cert','nb_topic']));

register_activation_hook(__FILE__,function(){
    nb_register();
    add_role('nb_member','Nibloom member',['read'=>true]);
    foreach(NB_PAGES as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    if(!wp_next_scheduled('nb_hourly'))wp_schedule_event(time()+300,'hourly','nb_hourly');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,function(){
    wp_clear_scheduled_hook('nb_hourly');
    flush_rewrite_rules();
});

// Members learn and teach in the app, never in wp-admin.
add_filter('show_admin_bar',fn($show)=>$show && current_user_can('manage_options'));
add_action('admin_init',function(){
    if(wp_doing_ajax() || current_user_can('edit_posts'))return;
    if(str_ends_with($_SERVER['SCRIPT_NAME']??'','admin-post.php'))return;
    wp_safe_redirect(nb_app_url());
    exit;
});
add_filter('login_redirect',fn($to,$req,$user)=>($user instanceof WP_User && !user_can($user,'edit_posts'))?nb_app_url():$to,10,3);

/* URLs and request helpers */
function nb_clean_args($args){ return urlencode_deep(array_filter($args,fn($v)=>$v!=='' && $v!==null && $v!==0)); }
function nb_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg(nb_clean_args($args),$page?get_permalink($page):home_url('/'));
}
function nb_app_url($view='',$id=0,$args=[]){
    $path='/app/'.($view && $view!=='home'?$view.'/':'').($id?(int)$id.'/':'');
    return add_query_arg(nb_clean_args($args),home_url($path));
}
function nb_topic_url($slug){ return home_url('/courses/topic/'.$slug.'/'); }
function nb_course_url($course){ return get_permalink($course); }
function nb_learn_url($course,$lesson=0){ return nb_app_url('learn',is_object($course)?$course->ID:(int)$course,['lesson'=>is_object($lesson)?$lesson->ID:(int)$lesson]); }
function nb_cert_url($code){ return home_url('/certificate/'.$code.'/'); }
function nb_query($key,$default=''){
    return isset($_GET[$key]) && is_string($_GET[$key]) ? sanitize_text_field(wp_unslash($_GET[$key])) : $default;
}
function nb_post($key,$default=''){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : $default;
}
function nb_post_text($key){
    return isset($_POST[$key]) && is_string($_POST[$key]) ? sanitize_textarea_field(wp_unslash($_POST[$key])) : '';
}
function nb_post_list($key){
    $v=$_POST[$key]??[];
    return is_array($v)?array_values(array_map(fn($x)=>is_string($x)?sanitize_text_field(wp_unslash($x)):'',$v)):[];
}
function nb_token($len=32){ return wp_generate_password($len,false,false); }

/* Storage */
function nb_meta($post,$key){ return get_post_meta(is_object($post)?$post->ID:$post,'_nb_'.$key,true); }
function nb_set($post,$key,$value){
    $id=is_object($post)?$post->ID:(int)$post;
    update_post_meta($id,'_nb_'.$key,is_string($value)?wp_slash($value):$value);
    if(get_post_type($id)==='nb_lesson')unset($GLOBALS['nb_lessons']);
}
function nb_unset($post,$key){ delete_post_meta(is_object($post)?$post->ID:$post,'_nb_'.$key); }
function nb_insert($type,$title,$author,$meta=[],$args=[]){
    $id=wp_insert_post($args+['post_type'=>'nb_'.$type,'post_status'=>'private','post_title'=>wp_slash($title),'post_author'=>(int)$author],true);
    if(is_wp_error($id))return 0;
    foreach($meta as $k=>$v)nb_set($id,$k,$v);
    if($type==='lesson')unset($GLOBALS['nb_lessons']);
    return $id;
}
function nb_find($type,$meta,$args=[]){
    $mq=[];
    foreach($meta as $k=>$v)$mq[]=['key'=>'_nb_'.$k,'value'=>$v];
    return get_posts($args+['post_type'=>'nb_'.$type,'post_status'=>'any','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC','meta_query'=>$mq]);
}
// Raw title: get_the_title() would prefix private posts with "Private:". Plain text; escape on output.
function nb_name($id){ return html_entity_decode((string)get_post_field('post_title',$id,'raw'),ENT_QUOTES|ENT_HTML5,'UTF-8'); }
function nb_user_name($uid){ $u=$uid?get_userdata((int)$uid):null; return $u?$u->display_name:'Former member'; }
function nb_first_name($uid){ return strtok(nb_user_name($uid),' '); }

/* Slot claims. add_option() isn't safe for a claim: it runs INSERT ... ON DUPLICATE KEY UPDATE,
 * so two requests at the same moment would both succeed. INSERT IGNORE reports one affected row only to the request that wins. */
function nb_claim($key,$value){
    global $wpdb;
    $won=$wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name,option_value,autoload) VALUES (%s,%s,'off')",$key,maybe_serialize($value)))===1;
    wp_cache_delete($key,'options');
    wp_cache_delete('notoptions','options');
    return $won;
}

/* Dates */
function nb_now(){ return new DateTimeImmutable('now',wp_timezone()); }
function nb_today(){ return nb_now()->format('Y-m-d'); }
function nb_date($input){
    if(!is_string($input) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$input))return null;
    $d=DateTimeImmutable::createFromFormat('!Y-m-d',$input,wp_timezone());
    return $d && $d->format('Y-m-d')===$input?$d:null;
}
function nb_date_label($date,$fmt='M j, Y'){
    $d=nb_date(substr((string)$date,0,10));
    return $d?$d->format($fmt):'';
}
function nb_days_until($date){
    $d=nb_date(substr((string)$date,0,10));
    return $d?(int)nb_now()->setTime(0,0)->diff($d)->format('%r%a'):null;
}
function nb_ago($mysql){
    $t=strtotime(get_gmt_from_date($mysql).' UTC');
    return $t?human_time_diff($t,time()).' ago':'';
}
function nb_when($days){
    if($days===null)return '';
    if($days===0)return 'today';
    if($days===1)return 'tomorrow';
    if($days===-1)return 'yesterday';
    return $days>0?'in '.$days.' days':abs($days).' days ago';
}
function nb_money($n){
    $n=(float)$n;
    return '$'.number_format($n,floor($n)!=$n?2:0);
}
function nb_time_label($hm){
    $d=DateTimeImmutable::createFromFormat('H:i',(string)$hm,wp_timezone());
    return $d?$d->format('g:i a'):'';
}
function nb_minutes_label($m){
    $m=(int)$m;
    if($m<60)return $m.' min';
    return intdiv($m,60).' hr'.($m%60?' '.($m%60).' min':'');
}

/* People and roles. Everyone is a learner. Instructors teach; moderators review courses and reviews.
 * Team managers buy seats and assign courses; team members learn on a seat. */
function nb_is_instructor($uid=0){ $uid=$uid?:get_current_user_id(); return $uid && (bool)get_user_meta($uid,'nb_instructor',true); }
function nb_is_moderator($uid=0){ $uid=$uid?:get_current_user_id(); return $uid && (user_can($uid,'manage_options') || (bool)get_user_meta($uid,'nb_moderator',true)); }
function nb_headline($uid){ return (string)get_user_meta($uid,'nb_headline',true); }

/* Courses */
function nb_topic($course){ $t=nb_meta($course,'topic'); return isset(NB_TOPICS[$t])?$t:'productivity'; }
function nb_level($course){ $l=nb_meta($course,'level'); return isset(NB_LEVELS[$l])?$l:'beginner'; }
function nb_price($course){ return (float)nb_meta($course,'price'); }
function nb_is_free($course){ return nb_price($course)<=0; }
function nb_is_sample($post){ return (bool)nb_meta($post,'sample'); }
function nb_outcomes($course){ $o=nb_meta($course,'outcomes'); return is_array($o)?array_values(array_filter($o)):[]; }
function nb_lessons($course){
    $cid=is_object($course)?$course->ID:(int)$course;
    if(isset($GLOBALS['nb_lessons'][$cid]))return $GLOBALS['nb_lessons'][$cid];
    $l=get_posts(['post_type'=>'nb_lesson','post_status'=>'private','numberposts'=>-1,'meta_key'=>'_nb_order','orderby'=>'meta_value_num','order'=>'ASC','meta_query'=>[['key'=>'_nb_course','value'=>$cid]]]);
    return $GLOBALS['nb_lessons'][$cid]=$l;
}
function nb_lesson_type($lesson){ $t=nb_meta($lesson,'type'); return isset(NB_TYPES[$t])?$t:'reading'; }
function nb_course_minutes($course){ return array_sum(array_map(fn($l)=>(int)nb_meta($l,'minutes'),nb_lessons($course))); }
function nb_course_of($lesson){ $c=get_post((int)nb_meta($lesson,'course')); return $c && $c->post_type==='nb_course'?$c:null; }
function nb_get_course($id){ $c=$id?get_post((int)$id):null; return $c && $c->post_type==='nb_course'?$c:null; }
function nb_get_lesson($id,$course=null){
    $l=$id?get_post((int)$id):null;
    if(!$l || $l->post_type!=='nb_lesson')return null;
    return !$course || (int)nb_meta($l,'course')===(int)(is_object($course)?$course->ID:$course)?$l:null;
}
function nb_public_courses($args=[]){
    return get_posts($args+['post_type'=>'nb_course','post_status'=>'publish','numberposts'=>-1,'orderby'=>'date','order'=>'DESC']);
}
function nb_instructor_courses($uid,$status=['publish','pending','draft']){
    return get_posts(['post_type'=>'nb_course','post_status'=>$status,'author'=>(int)$uid,'numberposts'=>-1,'orderby'=>'modified','order'=>'DESC']);
}
function nb_can_edit_course($course,$uid=0){
    $uid=$uid?:get_current_user_id();
    return $course && $uid && ((int)$course->post_author===(int)$uid && nb_is_instructor($uid) || nb_is_moderator($uid));
}
function nb_course_live($course){ return $course && $course->post_status==='publish'; }
// Ratings, learner counts and completion are cached on the course and refreshed whenever an enrollment or review changes.
function nb_refresh_stats($course){
    $cid=is_object($course)?$course->ID:(int)$course;
    $revs=array_filter(nb_find('review',['course'=>$cid]),fn($r)=>!nb_meta($r,'hidden'));
    $stars=array_map(fn($r)=>(int)nb_meta($r,'rating'),$revs);
    $enr=nb_find('enroll',['course'=>$cid],['fields'=>'ids']);
    $fin=count(array_filter($enr,fn($e)=>(bool)nb_meta($e,'finished')));
    nb_set($cid,'rating',$stars?round(array_sum($stars)/count($stars),2):0);
    nb_set($cid,'reviews',count($stars));
    nb_set($cid,'learners',count($enr));
    nb_set($cid,'finished',$fin);
}
function nb_rating($course){ return (float)nb_meta($course,'rating'); }
function nb_review_count($course){ return (int)nb_meta($course,'reviews'); }
function nb_learner_count($course){ return (int)nb_meta($course,'learners'); }
function nb_completion_rate($course){ $n=nb_learner_count($course); return $n?(int)round((int)nb_meta($course,'finished')/$n*100):0; }

/* Plans and access. Plus is personal; a team seat gives the same access while the team is active. */
function nb_plus_active($uid){
    $st=get_user_meta($uid,'nb_status',true);
    return get_user_meta($uid,'nb_plan',true)==='plus' && in_array($st,['active','trialing'],true);
}
function nb_team_of($uid){
    $t=(int)get_user_meta($uid,'nb_team',true);
    return $t && get_post_type($t)==='nb_team'?$t:0;
}
function nb_team_active($team){ return $team && in_array(nb_meta($team,'status'),['active','trialing'],true); }
function nb_is_team_manager($uid=0){
    $uid=$uid?:get_current_user_id();
    $t=nb_team_of($uid);
    return $t && in_array((int)$uid,array_map('intval',(array)nb_meta($t,'managers')),true);
}
// '' (none), 'plus' or 'team'
function nb_pass($uid=0){
    $uid=$uid?:get_current_user_id();
    if(!$uid)return '';
    if(nb_team_active(nb_team_of($uid)))return 'team';
    return nb_plus_active($uid)?'plus':'';
}
function nb_owns($uid,$course){
    $cid=is_object($course)?$course->ID:(int)$course;
    foreach(nb_find('order',['user'=>(int)$uid,'kind'=>'course','course'=>$cid]) as $o)if(!nb_meta($o,'refunded'))return $o;
    return null;
}
function nb_can_learn($uid,$course){
    if(!$uid || !$course)return false;
    if(nb_can_edit_course($course,$uid))return true;
    if(!nb_course_live($course))return false;
    return nb_is_free($course) || nb_owns($uid,$course) || nb_pass($uid);
}
function nb_lesson_open($uid,$lesson,$course){
    if(nb_meta($lesson,'preview') && (nb_course_live($course) || nb_can_edit_course($course,$uid)))return true;
    return nb_can_learn($uid,$course);
}
// Why the learner has access, for the label on their course card.
function nb_access_label($uid,$course){
    if(nb_is_free($course))return 'Free course';
    if(nb_owns($uid,$course))return 'Purchased';
    $p=nb_pass($uid);
    return $p==='team'?'On your team seat':($p==='plus'?'Included with Plus':'');
}

/* Enrollment and progress. One enrollment per learner and course, claimed with INSERT IGNORE. */
function nb_enr_key($uid,$cid){ return 'nb_enr_'.(int)$uid.'_'.(int)$cid; }
function nb_enrollment($uid,$course){
    $cid=is_object($course)?$course->ID:(int)$course;
    $id=(int)get_option(nb_enr_key($uid,$cid));
    $e=$id?get_post($id):null;
    return $e && $e->post_type==='nb_enroll'?$e:null;
}
function nb_enroll($uid,$course,$source='free'){
    $cid=$course->ID;
    if($e=nb_enrollment($uid,$cid))return $e;
    if(!nb_claim(nb_enr_key($uid,$cid),0)){
        $e=nb_enrollment($uid,$cid);
        return $e;
    }
    $id=nb_insert('enroll',nb_user_name($uid).' in '.nb_name($cid),$uid,['user'=>(int)$uid,'course'=>$cid,'source'=>$source,'done'=>[],'started'=>current_time('mysql')]);
    update_option(nb_enr_key($uid,$cid),$id,false);
    nb_refresh_stats($cid);
    if((int)$course->post_author!==(int)$uid)nb_alert((int)$course->post_author,'enrolled',nb_user_name($uid).' enrolled in '.nb_name($cid).'.',nb_app_url('students',0,['course'=>$cid]));
    return get_post($id);
}
function nb_enrollments($uid){
    $e=nb_find('enroll',['user'=>(int)$uid]);
    $e=array_values(array_filter($e,fn($x)=>nb_get_course((int)nb_meta($x,'course'))));
    usort($e,fn($a,$b)=>strcmp((string)nb_meta($b,'touched')?:$b->post_date,(string)nb_meta($a,'touched')?:$a->post_date));
    return $e;
}
function nb_done($enr){ $d=$enr?nb_meta($enr,'done'):[]; return is_array($d)?array_map('intval',$d):[]; }
function nb_progress($enr,$course=null){
    if(!$enr)return 0;
    $course??=nb_get_course((int)nb_meta($enr,'course'));
    $ids=array_map(fn($l)=>$l->ID,nb_lessons($course));
    if(!$ids)return 0;
    return (int)floor(count(array_intersect($ids,nb_done($enr)))/count($ids)*100);
}
function nb_next_lesson($enr,$course){
    $done=nb_done($enr);
    foreach(nb_lessons($course) as $l)if(!in_array($l->ID,$done,true))return $l;
    return nb_lessons($course)[0]??null;
}
// done, todo, failed (quiz below the pass mark), submitted or revise (assignment)
function nb_lesson_state($enr,$lesson){
    if($enr && in_array($lesson->ID,nb_done($enr),true))return 'done';
    $t=nb_lesson_type($lesson);
    if($enr && $t==='quiz'){
        $q=(array)nb_meta($enr,'quiz');
        if(isset($q[$lesson->ID]))return 'failed';
    }
    if($enr && $t==='assignment'){
        $s=nb_submission((int)nb_meta($enr,'user'),$lesson);
        if($s)return nb_meta($s,'state')==='revise'?'revise':'submitted';
    }
    return 'todo';
}
function nb_complete_lesson($enr,$lesson){
    $done=nb_done($enr);
    if(in_array($lesson->ID,$done,true))return false;
    $done[]=$lesson->ID;
    nb_set($enr,'done',$done);
    nb_set($enr,'touched',current_time('mysql'));
    $uid=(int)nb_meta($enr,'user');
    $min=(int)nb_meta($lesson,'minutes');
    nb_log_minutes($uid,$min);
    // Minutes learned on a pass in a paid course count towards the instructor's Plus and Teams earnings.
    $course=nb_get_course((int)nb_meta($enr,'course'));
    if($course && !nb_is_free($course) && !nb_owns($uid,$course) && nb_pass($uid)){
        $m=(array)nb_meta($enr,'pass_minutes');
        $k=nb_now()->format('Y-m');
        $m[$k]=($m[$k]??0)+$min;
        nb_set($enr,'pass_minutes',$m);
    }
    nb_check_finish($enr);
    return true;
}
function nb_check_finish($enr){
    if(nb_meta($enr,'finished'))return;
    $course=nb_get_course((int)nb_meta($enr,'course'));
    if(!$course || nb_progress($enr,$course)<100)return;
    $code='';
    for($i=0;$i<5 && !$code;$i++){
        $try=strtoupper(nb_token(12));
        if(nb_claim('nb_cert_'.$try,$enr->ID))$code=$try;
    }
    nb_set($enr,'finished',current_time('mysql'));
    nb_set($enr,'cert',$code);
    nb_refresh_stats($course);
    $uid=(int)nb_meta($enr,'user');
    nb_alert($uid,'certificate','You finished '.nb_name($course->ID).'. Your certificate is ready.',nb_app_url('certificates'));
    nb_alert((int)$course->post_author,'finished',nb_user_name($uid).' finished '.nb_name($course->ID).'.',nb_app_url('students',0,['course'=>$course->ID]));
    nb_mail_user($uid,'Certificate: '.nb_name($course->ID),'Well done. You finished '.nb_name($course->ID).'. Share or download your certificate here:',$code?nb_cert_url($code):nb_app_url('certificates'));
}
function nb_cert_enrollment($code){
    if(!preg_match('/^[A-Za-z0-9]{12}$/',(string)$code))return null;
    $id=(int)get_option('nb_cert_'.strtoupper($code));
    $e=$id?get_post($id):null;
    return $e && $e->post_type==='nb_enroll' && nb_meta($e,'cert')===strtoupper($code)?$e:null;
}

/* Streaks and weekly goals. Minutes are logged against the day the learner finished a lesson, in the site's time zone. */
function nb_days($uid){ $d=get_user_meta($uid,'nb_days',true); return is_array($d)?$d:[]; }
function nb_log_minutes($uid,$min,$day=''){
    $d=nb_days($uid);
    $day=$day?:nb_today();
    $d[$day]=($d[$day]??0)+max(1,(int)$min);
    ksort($d);
    update_user_meta($uid,'nb_days',array_slice($d,-180,null,true));
}
function nb_streak($uid){
    $d=nb_days($uid);
    $day=nb_now()->setTime(0,0);
    if(empty($d[$day->format('Y-m-d')]))$day=$day->modify('-1 day'); // today isn't over yet
    $n=0;
    while(!empty($d[$day->format('Y-m-d')])){$n++;$day=$day->modify('-1 day');}
    return $n;
}
function nb_week($uid){
    $d=nb_days($uid);
    $start=nb_now()->setTime(0,0)->modify('monday this week');
    $out=[];
    for($i=0;$i<7;$i++){$k=$start->modify('+'.$i.' days')->format('Y-m-d');$out[$k]=(int)($d[$k]??0);}
    return $out;
}
function nb_goal($uid){ $g=(int)get_user_meta($uid,'nb_goal',true); return isset(NB_GOALS[$g])?$g:60; }

/* Quizzes. Questions: [q, opts[], ok[] (indices of right answers), why]. Marked on the server. */
function nb_quiz($lesson){ $q=nb_meta($lesson,'quiz'); return is_array($q)?array_values($q):[]; }
function nb_pass_mark($lesson){ $p=(int)nb_meta($lesson,'pass'); return $p>=10 && $p<=100?$p:NB_PASS_MARK; }
function nb_grade_quiz($lesson,$answers){
    $qs=nb_quiz($lesson);
    $per=[];$right=0;
    foreach($qs as $i=>$q){
        $given=array_values(array_unique(array_map('intval',(array)($answers[$i]??[]))));
        sort($given);
        $ok=array_map('intval',(array)$q['ok']);
        sort($ok);
        $per[$i]=['given'=>$given,'right'=>$given===$ok];
        if($given===$ok)$right++;
    }
    $total=count($qs);
    return ['score'=>$total?(int)round($right/$total*100):0,'right'=>$right,'total'=>$total,'per'=>$per,'at'=>current_time('mysql')];
}

/* Assignments */
function nb_submission($uid,$lesson){
    $s=nb_find('submit',['user'=>(int)$uid,'lesson'=>$lesson->ID],['numberposts'=>1]);
    return $s[0]??null;
}
function nb_grading_queue($uid){
    $mine=array_map(fn($c)=>$c->ID,nb_instructor_courses($uid,['publish','pending','draft']));
    if(!$mine)return [];
    return array_values(array_filter(nb_find('submit',['state'=>'submitted'],['order'=>'ASC']),fn($s)=>in_array((int)nb_meta($s,'course'),$mine,true)));
}

/* Reviews */
function nb_review_of($uid,$course){
    $r=nb_find('review',['user'=>(int)$uid,'course'=>is_object($course)?$course->ID:(int)$course],['numberposts'=>1]);
    return $r[0]??null;
}
function nb_can_review($uid,$course){
    if(!$uid || (int)$course->post_author===(int)$uid)return false;
    $e=nb_enrollment($uid,$course);
    return $e && (nb_meta($e,'finished') || count(nb_done($e))>=NB_REVIEW_AFTER);
}
function nb_course_reviews($course,$visible=true){
    $r=nb_find('review',['course'=>is_object($course)?$course->ID:(int)$course]);
    return $visible?array_values(array_filter($r,fn($x)=>!nb_meta($x,'hidden'))):$r;
}
function nb_star_breakdown($course){
    $n=array_fill_keys([5,4,3,2,1],0);
    foreach(nb_course_reviews($course) as $r){$s=(int)nb_meta($r,'rating');if(isset($n[$s]))$n[$s]++;}
    return $n;
}

/* Orders, Plus and Teams billing. A payment provider takes over checkout by returning a URL from the
 * nibloom_checkout_url filter. Without one everything runs in test mode: the change applies at once and the order
 * is marked "Paid (test mode)". The provider's webhook calls the same functions with $paid=true. */
function nb_order($uid,$kind,$amount,$label,$extra=[],$paid=false){
    $id=nb_insert('order',$label,$uid,['user'=>(int)$uid,'kind'=>$kind,'amount'=>round((float)$amount,2),'status'=>$paid?'Paid':'Paid (test mode)']+$extra);
    nb_set($id,'number','NB-'.nb_now()->format('y').'-'.str_pad((string)$id,5,'0',STR_PAD_LEFT));
    return $id;
}
function nb_orders($uid){ return nb_find('order',['user'=>(int)$uid]); }
function nb_checkout($kind,$args,$uid){ return (string)apply_filters('nibloom_checkout_url','',$kind,$args,$uid); }
function nb_buy_course($uid,$course,$paid=false){
    if(!$paid && ($url=nb_checkout('course',['course'=>$course->ID],$uid)))return $url;
    $amount=nb_price($course);
    nb_order($uid,'course',$amount,nb_name($course->ID),['course'=>$course->ID,'instructor'=>(int)$course->post_author,'share'=>round($amount*NB_SHARE,2)],$paid);
    $e=nb_enroll($uid,$course,'purchase');
    if($e && nb_meta($e,'source')!=='purchase')nb_set($e,'source','purchase');
    nb_alert((int)$course->post_author,'sale','New sale: '.nb_name($course->ID).', '.nb_money($amount*NB_SHARE).' to you.',nb_app_url('earnings'));
    do_action('nibloom_course_bought',$uid,$course->ID);
    return '';
}
function nb_refundable($order){
    if(nb_meta($order,'kind')!=='course' || nb_meta($order,'refunded'))return false;
    if(nb_days_until(substr($order->post_date,0,10))< -NB_REFUND_DAYS)return false;
    $e=nb_enrollment((int)nb_meta($order,'user'),(int)nb_meta($order,'course'));
    return !$e || (nb_progress($e)<NB_REFUND_PROGRESS && !nb_meta($e,'finished'));
}
function nb_plus_price($cycle){ return (float)NB_PLUS[$cycle==='year'?'year':'month']; }
function nb_plus_charge($cycle){ return $cycle==='year'?NB_PLUS['year']*12:NB_PLUS['month']; }
function nb_team_charge($seats,$cycle){ return (int)$seats*($cycle==='year'?NB_TEAM['year']*12:NB_TEAM['month']); }
function nb_start_plus($uid,$cycle,$paid=false,$trial=false){
    if(!$paid && !$trial && ($url=nb_checkout('plus',['cycle'=>$cycle],$uid)))return $url;
    $now=nb_now();
    update_user_meta($uid,'nb_plan','plus');
    update_user_meta($uid,'nb_cycle',$cycle);
    delete_user_meta($uid,'nb_cancel_at');
    if($trial){
        update_user_meta($uid,'nb_status','trialing');
        update_user_meta($uid,'nb_trial_used',1);
        update_user_meta($uid,'nb_trial_convert',1); // turns into Plus at the end unless cancelled
        update_user_meta($uid,'nb_period_end',$now->modify('+'.NB_PLUS['trial'].' days')->format('Y-m-d'));
    }else{
        update_user_meta($uid,'nb_status','active');
        update_user_meta($uid,'nb_period_end',$now->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
        nb_order($uid,'plus',nb_plus_charge($cycle),'Nibloom Plus, '.($cycle==='year'?'yearly':'monthly'),['cycle'=>$cycle],$paid);
    }
    do_action('nibloom_plan_changed',$uid,'plus',$cycle);
    return '';
}
function nb_end_plus($uid){
    update_user_meta($uid,'nb_plan','free');
    update_user_meta($uid,'nb_status','free');
    delete_user_meta($uid,'nb_cancel_at');
    delete_user_meta($uid,'nb_period_end');
    do_action('nibloom_plan_changed',$uid,'free','');
}
function nb_plan_label($uid){
    $p=nb_pass($uid);
    if($p==='team')return 'Teams seat, '.nb_name(nb_team_of($uid));
    if($p!=='plus')return 'Free';
    $st=get_user_meta($uid,'nb_status',true);
    $end=nb_date_label(get_user_meta($uid,'nb_period_end',true),'M j');
    if($st==='trialing')return 'Plus trial, ends '.$end;
    if(get_user_meta($uid,'nb_cancel_at',true))return 'Plus, ends '.$end;
    return 'Plus, renews '.$end;
}

/* Teams: a manager buys seats, invites people by email and assigns courses with a due date. */
function nb_team_members($team){
    return get_users(['meta_key'=>'nb_team','meta_value'=>(int)$team,'orderby'=>'display_name','order'=>'ASC']);
}
function nb_team_invites($team){ $i=nb_meta($team,'invites'); return is_array($i)?$i:[]; }
function nb_team_used($team){ return count(nb_team_members($team))+count(nb_team_invites($team)); }
function nb_team_assignments($team){ $a=nb_meta($team,'assign'); return is_array($a)?$a:[]; }
function nb_assigned_to($team,$uid){
    return array_filter(nb_team_assignments($team),fn($a)=>$a['users']==='all' || in_array((int)$uid,array_map('intval',(array)$a['users']),true));
}
function nb_create_team($uid,$name,$seats,$cycle,$paid=false){
    if(!$paid && ($url=nb_checkout('team',['seats'=>$seats,'cycle'=>$cycle,'name'=>$name],$uid)))return $url;
    $team=nb_insert('team',$name,$uid,['owner'=>(int)$uid,'managers'=>[(int)$uid],'seats'=>(int)$seats,'cycle'=>$cycle,'status'=>'active','invites'=>[],'assign'=>[],
        'period_end'=>nb_now()->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d')]);
    update_user_meta($uid,'nb_team',$team);
    nb_order($uid,'team',nb_team_charge($seats,$cycle),$name.': '.$seats.' Teams seats, '.($cycle==='year'?'yearly':'monthly'),['team'=>$team,'seats'=>(int)$seats,'cycle'=>$cycle],$paid);
    // A manager with their own Plus doesn't pay twice: Plus is cancelled at the end of its period.
    if(nb_plus_active($uid) && get_user_meta($uid,'nb_status',true)==='active')update_user_meta($uid,'nb_cancel_at',get_user_meta($uid,'nb_period_end',true));
    elseif(nb_plus_active($uid))nb_end_plus($uid);
    do_action('nibloom_team_changed',$team);
    return '';
}
function nb_find_invite($token){
    if(!preg_match('/^[A-Za-z0-9]{24}$/',(string)$token))return null;
    $team=(int)get_option('nb_invite_'.$token);
    $inv=$team?(nb_team_invites($team)[$token]??null):null;
    return $inv?['team'=>$team,'token'=>$token]+$inv:null;
}
function nb_join_team($uid,$invite){
    update_user_meta($uid,'nb_team',$invite['team']);
    $all=nb_team_invites($invite['team']);
    unset($all[$invite['token']]);
    nb_set($invite['team'],'invites',$all);
    delete_option('nb_invite_'.$invite['token']);
    foreach(nb_meta($invite['team'],'managers') as $m)nb_alert((int)$m,'team',nb_user_name($uid).' joined '.nb_name($invite['team']).'.',nb_app_url('team'));
}

/* Office hours. An instructor's weekly times become slots for the next NB_HOUR_DAYS days. Each slot is one option row
 * claimed with INSERT IGNORE, so two learners booking the same time at once can't both get it. */
function nb_hours_setup($iid){
    $h=get_user_meta($iid,'nb_hours',true);
    return (is_array($h)?$h:[])+['days'=>[],'times'=>[],'link'=>'','note'=>''];
}
function nb_hour_key($iid,$date,$time){ return 'nb_oh_'.(int)$iid.'_'.str_replace('-','',$date).'_'.str_replace(':','',$time); }
function nb_hour_ok($iid,$date,$time){
    $h=nb_hours_setup($iid);
    $d=nb_date($date);
    if(!$d || !in_array($time,(array)$h['times'],true) || !in_array($d->format('D'),(array)$h['days'],true))return false;
    $start=DateTimeImmutable::createFromFormat('Y-m-d H:i',$date.' '.$time,wp_timezone());
    return $start>nb_now()->modify('+3 hours') && $start<=nb_now()->modify('+'.NB_HOUR_DAYS.' days');
}
function nb_hour_slots($iid){
    $out=[];
    $d=nb_now()->setTime(0,0);
    for($i=0;$i<=NB_HOUR_DAYS;$i++){
        $ymd=$d->modify('+'.$i.' days')->format('Y-m-d');
        $times=array_values(array_filter((array)nb_hours_setup($iid)['times'],fn($t)=>nb_hour_ok($iid,$ymd,$t) && !get_option(nb_hour_key($iid,$ymd,$t))));
        sort($times);
        if($times)$out[$ymd]=$times;
    }
    return $out;
}
function nb_hour_start($h){ return DateTimeImmutable::createFromFormat('Y-m-d H:i',nb_meta($h,'date').' '.nb_meta($h,'time'),wp_timezone()) ?: nb_now(); }
function nb_hours_for($uid,$as='learner',$upcoming=true){
    $h=nb_find('hour',[$as=>(int)$uid]);
    $h=array_values(array_filter($h,fn($x)=>!$upcoming || (nb_meta($x,'state')==='booked' && nb_hour_start($x)>nb_now()->modify('-'.NB_HOUR_MINUTES.' minutes'))));
    usort($h,fn($a,$b)=>nb_hour_start($a)<=>nb_hour_start($b));
    return $h;
}
function nb_hours_this_month($uid){
    $m=nb_now()->format('Y-m');
    return count(array_filter(nb_find('hour',['learner'=>(int)$uid]),fn($h)=>nb_meta($h,'state')!=='cancelled' && str_starts_with((string)nb_meta($h,'date'),$m)));
}
// Instructors whose courses this learner is enrolled in and who have office hours set up.
function nb_hour_instructors($uid){
    $out=[];
    foreach(nb_enrollments($uid) as $e){
        $c=nb_get_course((int)nb_meta($e,'course'));
        if(!$c)continue;
        $iid=(int)$c->post_author;
        if($iid!==(int)$uid && nb_hours_setup($iid)['times'])$out[$iid][]=$c->ID;
    }
    return $out;
}

/* Notifications */
function nb_alert($uid,$kind,$text,$link=''){
    if(!$uid)return 0;
    return nb_insert('alert',$text,$uid,['user'=>(int)$uid,'kind'=>$kind,'link'=>$link]);
}
function nb_alerts($uid,$limit=40){ return nb_find('alert',['user'=>(int)$uid],['numberposts'=>$limit]); }
function nb_unread($uid){
    $seen=(int)get_user_meta($uid,'nb_seen_alert',true);
    return count(array_filter(nb_alerts($uid,99),fn($a)=>$a->ID>$seen));
}
function nb_mail($to,$subject,$text,$link=''){
    if(!$to || !is_email($to) || str_ends_with($to,'.invalid'))return false;
    return wp_mail($to,'[Nibloom] '.$subject,$text.($link?"\n\n".$link:'')."\n\n--\nNibloom micro-courses");
}
function nb_mail_user($uid,$subject,$text,$link=''){
    $u=get_userdata((int)$uid);
    if(!$u || get_user_meta($u->ID,'nb_mute',true))return false;
    return nb_mail($u->user_email,$subject,$text,$link);
}

/* Earnings: 70% of each direct sale, plus a rate per lesson minute that Plus and Teams learners complete. */
function nb_earnings($iid,$month=''){
    $sales=array_filter(nb_find('order',['kind'=>'course','instructor'=>(int)$iid]),fn($o)=>!nb_meta($o,'refunded') && (!$month || str_starts_with($o->post_date,$month)));
    $minutes=0;
    foreach(nb_instructor_courses($iid,['publish']) as $c)foreach(nb_find('enroll',['course'=>$c->ID]) as $e){
        foreach((array)nb_meta($e,'pass_minutes') as $k=>$m)if(!$month || $k===$month)$minutes+=(int)$m;
    }
    $direct=array_sum(array_map(fn($o)=>(float)nb_meta($o,'share'),$sales));
    return ['sales'=>array_values($sales),'direct'=>round($direct,2),'minutes'=>$minutes,'pass'=>round($minutes*NB_MINUTE_RATE,2),'total'=>round($direct+$minutes*NB_MINUTE_RATE,2)];
}

/* Simple lesson text: paragraphs, "## " headings, "- " bullets, "1. " steps, **bold** and "> " tips.
 * Instructors aren't trusted with HTML, so everything is escaped before these few tags are added. */
function nb_format($text){
    $text=str_replace("\r",'',trim((string)$text));
    if($text==='')return '';
    $out='';
    foreach(preg_split('/\n{2,}/',$text) as $block){
        $lines=explode("\n",trim($block));
        $inline=fn($s)=>preg_replace('/\*\*(.+?)\*\*/u','<strong>$1</strong>',esc_html($s));
        if(preg_match('/^##\s+/',$lines[0]) && count($lines)===1){$out.='<h3>'.$inline(preg_replace('/^##\s+/','',$lines[0])).'</h3>';continue;}
        if(count(array_filter($lines,fn($l)=>preg_match('/^[-*]\s+/',$l)))===count($lines)){
            $out.='<ul>'.implode('',array_map(fn($l)=>'<li>'.$inline(preg_replace('/^[-*]\s+/','',$l)).'</li>',$lines)).'</ul>';continue;
        }
        if(count(array_filter($lines,fn($l)=>preg_match('/^\d+[.)]\s+/',$l)))===count($lines)){
            $out.='<ol>'.implode('',array_map(fn($l)=>'<li>'.$inline(preg_replace('/^\d+[.)]\s+/','',$l)).'</li>',$lines)).'</ol>';continue;
        }
        if(preg_match('/^>\s?/',$lines[0])){$out.='<aside class="tip">'.implode('<br>',array_map(fn($l)=>$inline(preg_replace('/^>\s?/','',$l)),$lines)).'</aside>';continue;}
        $out.='<p>'.implode('<br>',array_map($inline,$lines)).'</p>';
    }
    return $out;
}
function nb_slides($lesson){
    $parts=preg_split('/\n\s*---\s*\n/',str_replace("\r",'',(string)get_post_field('post_content',$lesson->ID,'raw')));
    return array_values(array_filter(array_map('trim',$parts),fn($p)=>$p!==''));
}
// YouTube and Vimeo links become privacy-friendly embed URLs. Anything else is refused.
function nb_video_embed($url){
    $url=trim((string)$url);
    if(preg_match('~^https?://(?:www\.)?(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})~',$url,$m))return 'https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0';
    if(preg_match('~^https?://(?:www\.|player\.)?vimeo\.com/(?:video/)?(\d{6,12})~',$url,$m))return 'https://player.vimeo.com/video/'.$m[1].'?dnt=1';
    return '';
}

/* The sweep: renews or ends Plus and team periods, reminds people about tomorrow's office hours, and warns team members
 * once when an assigned course is due within three days. Runs hourly and on app screens. */
function nb_sweep($force=false){
    if(!$force && get_transient('nb_swept'))return;
    set_transient('nb_swept',1,5*MINUTE_IN_SECONDS);
    $today=nb_today();
    foreach(get_users(['meta_key'=>'nb_plan','meta_value'=>'plus','fields'=>'ID']) as $uid){
        $end=(string)get_user_meta($uid,'nb_period_end',true);
        if(!$end || $end>$today)continue;
        $st=get_user_meta($uid,'nb_status',true);
        if(get_user_meta($uid,'nb_cancel_at',true) || $st==='trialing' && !get_user_meta($uid,'nb_trial_convert',true)){
            nb_end_plus($uid);
            nb_alert($uid,'billing',$st==='trialing'?'Your Plus trial ended. Free courses and everything you bought stay open.':'Your Plus subscription ended. Free courses and everything you bought stay open.',nb_app_url('account'));
            continue;
        }
        $cycle=get_user_meta($uid,'nb_cycle',true)==='year'?'year':'month';
        update_user_meta($uid,'nb_status','active');
        update_user_meta($uid,'nb_period_end',nb_date($end)->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
        nb_order($uid,'plus',nb_plus_charge($cycle),'Nibloom Plus renewal, '.($cycle==='year'?'yearly':'monthly'),['cycle'=>$cycle]);
    }
    foreach(get_posts(['post_type'=>'nb_team','post_status'=>'private','numberposts'=>-1]) as $t){
        $end=(string)nb_meta($t,'period_end');
        if(nb_meta($t,'status')==='active' && $end && $end<=$today){
            if(nb_meta($t,'cancel_at')){
                nb_set($t,'status','ended');
                foreach((array)nb_meta($t,'managers') as $m)nb_alert((int)$m,'billing','The Teams plan for '.nb_name($t->ID).' ended. Members keep their progress and certificates.',nb_app_url('team'));
            }else{
                $cycle=nb_meta($t,'cycle')==='year'?'year':'month';
                nb_set($t,'period_end',nb_date($end)->modify($cycle==='year'?'+1 year':'+1 month')->format('Y-m-d'));
                nb_order((int)nb_meta($t,'owner'),'team',nb_team_charge((int)nb_meta($t,'seats'),$cycle),nb_name($t->ID).': Teams renewal',['team'=>$t->ID,'seats'=>(int)nb_meta($t,'seats'),'cycle'=>$cycle]);
            }
        }
        if(!nb_team_active($t))continue;
        foreach(nb_team_members($t->ID) as $m){
            $flags=(array)get_user_meta($m->ID,'nb_due_flags',true);
            foreach(nb_assigned_to($t->ID,$m->ID) as $aid=>$a){
                $days=nb_days_until($a['due']);
                $e=nb_enrollment($m->ID,(int)$a['course']);
                if($days===null || $days<0 || $days>3 || ($e && nb_meta($e,'finished')) || isset($flags[$aid]))continue;
                $flags[$aid]=1;
                $text=nb_name((int)$a['course']).' is due '.nb_when($days).' for '.nb_name($t->ID).'.';
                nb_alert($m->ID,'due',$text,nb_learn_url((int)$a['course']));
                nb_mail_user($m->ID,'Due soon: '.nb_name((int)$a['course']),$text,nb_learn_url((int)$a['course']));
            }
            update_user_meta($m->ID,'nb_due_flags',$flags);
        }
    }
    foreach(nb_find('hour',['state'=>'booked']) as $h){
        if(nb_meta($h,'reminded') || nb_days_until((string)nb_meta($h,'date'))!==1)continue;
        nb_set($h,'reminded',1);
        $text='Office hours tomorrow at '.nb_time_label(nb_meta($h,'time')).': '.nb_user_name((int)nb_meta($h,'learner')).' with '.nb_user_name((int)nb_meta($h,'instructor')).'.';
        foreach(['learner','instructor'] as $k){
            nb_alert((int)nb_meta($h,$k),'hour',$text,nb_app_url('hours'));
            nb_mail_user((int)nb_meta($h,$k),'Tomorrow: office hours',$text,nb_app_url('hours'));
        }
    }
}
add_action('nb_hourly',fn()=>nb_sweep(true));

/* Sitemaps: marketing pages, published courses that aren't sample data, and topic pages. */
add_filter('wp_sitemaps_add_provider',fn($provider,$name)=>$name==='users'?false:$provider,10,2);
add_filter('wp_sitemaps_post_types',fn($types)=>array_intersect_key($types,['page'=>1,'nb_course'=>1]));
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if($type==='page')$args['post__not_in']=array_filter(array_map(fn($s)=>get_page_by_path($s)?->ID,['login','signup']));
    if($type==='nb_course')$args['meta_query']=[['key'=>'_nb_sample','compare'=>'NOT EXISTS']];
    return $args;
},10,2);
add_filter('wp_sitemaps_taxonomies','__return_empty_array');
add_action('init',function(){
    if(!class_exists('WP_Sitemaps_Provider'))return;
    $p=new class extends WP_Sitemaps_Provider{
        public function __construct(){ $this->name='topics'; $this->object_type='topics'; }
        public function get_url_list($page_num,$object_subtype=''){ return array_map(fn($s)=>['loc'=>nb_topic_url($s)],array_keys(NB_TOPICS)); }
        public function get_max_num_pages($object_subtype=''){ return 1; }
    };
    wp_register_sitemap_provider('topics',$p);
},20);

/* Cleanup: deleting a course removes its lessons, enrollments, reviews and submissions; an enrollment frees its claim
 * and certificate code; a booking frees its slot. WordPress deletes a member's own records (delete_with_user). */
add_action('before_delete_post',function($id){
    $type=get_post_type($id);
    if($type==='nb_course'){
        foreach(['lesson','enroll','review','submit'] as $t)foreach(nb_find($t,['course'=>$id],['fields'=>'ids']) as $child)wp_delete_post($child,true);
    }
    if($type==='nb_enroll'){
        $key=nb_enr_key((int)nb_meta($id,'user'),(int)nb_meta($id,'course'));
        if((int)get_option($key)===(int)$id)delete_option($key);
        if($c=nb_meta($id,'cert'))delete_option('nb_cert_'.$c);
    }
    if($type==='nb_review')delete_option('nb_rev_'.(int)nb_meta($id,'user').'_'.(int)nb_meta($id,'course'));
    if($type==='nb_hour'){
        $key=nb_hour_key((int)nb_meta($id,'instructor'),nb_meta($id,'date'),nb_meta($id,'time'));
        if((int)get_option($key)===(int)$id)delete_option($key);
    }
    if($type==='nb_team'){
        foreach(nb_team_members($id) as $u)delete_user_meta($u->ID,'nb_team');
        foreach(array_keys(nb_team_invites($id)) as $tok)delete_option('nb_invite_'.$tok);
    }
},5);
add_action('deleted_post',function($id,$post){
    if($post && in_array($post->post_type,['nb_enroll','nb_review'],true))nb_refresh_stats((int)get_post_meta($id,'_nb_course',true));
},10,2);
add_action('delete_user',function($uid){
    foreach(nb_find('hour',['instructor'=>(int)$uid],['fields'=>'ids']) as $h)wp_delete_post($h,true);
    $team=nb_team_of($uid);
    if($team){
        $mgr=array_values(array_diff(array_map('intval',(array)nb_meta($team,'managers')),[(int)$uid]));
        nb_set($team,'managers',$mgr);
        if((int)nb_meta($team,'owner')===(int)$uid)nb_set($team,'owner',$mgr[0]??0);
    }
});

require __DIR__.'/actions.php';
if(is_admin() || defined('NB_INSTALLING')){
    require __DIR__.'/admin.php';
    require __DIR__.'/sample.php';
}
