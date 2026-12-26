<?php
/*
Plugin Name: Skilvane Core
Description: Courses, assessments, learner records and Pro checkout for Skilvane.
Version: 1.0
Requires PHP: 8.1
*/
defined('ABSPATH') || exit;
const SV_PAGES = [
 'catalog'=>'Course catalog','learning'=>'My learning','assessments'=>'Assessments',
 'progress'=>'My progress','saved'=>'Saved courses','certificates'=>'Certificates',
 'account'=>'Account settings','help'=>'Help center','pricing'=>'Pricing','booking'=>'Book a team demo',
 'compare'=>'Compare plans','login'=>'Sign in','register'=>'Create account',
 'lesson'=>'Lesson viewer','quiz'=>'Skill assessment','results'=>'Assessment results'
];

function sv_types(){
 register_post_type('sv_course',[
  'label'=>'Courses','public'=>true,'rewrite'=>['slug'=>'course'],'menu_icon'=>'dashicons-welcome-learn-more',
  'supports'=>['title','editor','author'],'map_meta_cap'=>true
 ]);
 register_post_type('sv_request',[
  'label'=>'Demo requests','public'=>false,'show_ui'=>true,'menu_icon'=>'dashicons-calendar-alt',
  'supports'=>['title','editor'],'capabilities'=>['create_posts'=>'do_not_allow','edit_posts'=>'manage_options',
   'edit_others_posts'=>'manage_options','read_private_posts'=>'manage_options','edit_private_posts'=>'manage_options',
   'delete_private_posts'=>'manage_options'],'map_meta_cap'=>true
 ]);
}
add_action('init','sv_types');
register_activation_hook(__FILE__,function(){
 sv_types();
 add_role('sv_trainer','Instructor',['read'=>true,'edit_posts'=>true,'edit_published_posts'=>true,'publish_posts'=>true]);
 foreach(SV_PAGES as $slug=>$title){
  if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_name'=>$slug,'post_title'=>$title,'post_status'=>'publish']);
 }
 if(!get_option('sv_seeded')){
  foreach(require __DIR__.'/curriculum.php' as $art=>$row){
   [$title,$category,$level,$pro,$description,$lessons,$quiz]=$row;
   $id=wp_insert_post(['post_type'=>'sv_course','post_status'=>'publish','post_title'=>$title,'post_content'=>$description,
    'meta_input'=>['_sv'=>compact('art','category','level','pro','lessons','quiz')]]);
   if($art==='analytics')update_option('sv_first',$id);
  }
  update_option('sv_seeded',1);
 }
 flush_rewrite_rules();
});

function sv_courses(){
 static $list;
 if(isset($list))return $list;
 $list=[];
 foreach(get_posts(['post_type'=>'sv_course','posts_per_page'=>-1,'orderby'=>'ID','order'=>'ASC']) as $post){
  $d=get_post_meta($post->ID,'_sv',true);
  if(empty($d['lessons'])||empty($d['quiz']))continue;
  $list[$post->ID]=$d+['title'=>$post->post_title,'id'=>$post->ID,'summary'=>wp_strip_all_tags($post->post_content)];
 }
 return $list;
}
function sv_url($page='', $args=[]){
 $url=is_numeric($page)?get_permalink($page):($page?get_permalink(get_page_by_path($page)) : home_url('/'));
 return add_query_arg($args,$url?:home_url('/'));
}
function sv_go($page='', $args=[]){
 wp_safe_redirect(sv_url($page,$args),303);
 exit;
}
function sv_state(){
 if(is_user_logged_in())return (array)(get_user_meta(get_current_user_id(),'_sv_state',true)?:[]);
 [$data,$sign]=array_pad(explode('.',$_COOKIE['sv_preview']??'',2),2,'');
 if($data && hash_equals(wp_hash($data),$sign))return (array)json_decode(base64_decode($data),true);
 $first=get_option('sv_first');
 return ['done'=>[$first=>range(0,5)],'last'=>$first,'week'=>wp_date('o-W'),'count'=>3];
}
function sv_store($state){
 if(is_user_logged_in())update_user_meta(get_current_user_id(),'_sv_state',$state);
 else{
  $data=base64_encode(wp_json_encode($state));
  setcookie('sv_preview',$data.'.'.wp_hash($data),time()+MONTH_IN_SECONDS,COOKIEPATH,COOKIE_DOMAIN,is_ssl(),true);
 }
}
function sv_pro(){
 return current_user_can('edit_posts')||get_user_meta(get_current_user_id(),sv_paid_key(),true);
}
function sv_progress($c,$s){
 $done=array_intersect(array_keys($c['lessons']),$s['done'][$c['id']]??[]);
 return (int)round(100*count($done)/count($c['lessons']));
}
function sv_next($c,$s){
 return array_values(array_diff(array_keys($c['lessons']),$s['done'][$c['id']]??[]))[0]??0;
}
function sv_pass($c,$s){
 return sv_progress($c,$s)===100 && ($s['best'][$c['id']]??0)>=66;
}
function sv_field($key){
 return sanitize_text_field(wp_unslash($_POST[$key]??''));
}
function sv_count($s){
 return ($s['week']??'')===wp_date('o-W')?($s['count']??0):0;
}
require __DIR__.'/billing.php';
if(is_admin()) require __DIR__.'/admin.php';

add_action('template_redirect',function(){
 if(!is_page(array_keys(SV_PAGES))&&!is_front_page()&&!is_singular('sv_course'))return;
 nocache_headers();
 if(isset($_GET['sv_session']) && is_user_logged_in())sv_verify();
 if(empty($_POST['sv_action']))return;
 check_admin_referer('sv_action');
 $action=sv_field('sv_action');
 $s=sv_state();
 $uid=get_current_user_id();
 if(in_array($action,['login','register'],true) && !$uid){
  $email=sanitize_email(sv_field('email'));
  $password=wp_unslash($_POST['password']??'');
  if($action==='register'){
   $name=sv_field('sv_name');
   if(!is_email($email)||strlen($password)<10||!$name)sv_go('register',['msg'=>'invalid']);
   $uid=wp_insert_user(['user_login'=>'learner_'.wp_generate_password(14,false),'display_name'=>$name,'role'=>'subscriber','user_email'=>$email,'user_pass'=>$password]);
   if(is_wp_error($uid))sv_go('register',['msg'=>'taken']);
   wp_set_auth_cookie($uid,true);
  }else{
   $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
   if(is_wp_error($user))sv_go('login',['msg'=>'wrong']);
  }
  sv_go(in_array(sv_field('next'),['pricing','booking'],true)?sv_field('next'):'');
 }
 if($action==='profile'&&$uid){
  if(!sv_field('sv_name'))sv_go('account',['msg'=>'invalid']);
  wp_update_user(['ID'=>$uid,'display_name'=>sv_field('sv_name')]);
  $s['goal']=min(30,max(1,absint(sv_field('goal'))));
  sv_store($s);sv_go('account',['msg'=>'updated']);
 }
 if($action==='book'&&$uid){
  $date=sv_field('date');
  if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||!wp_checkdate((int)substr($date,5,2),(int)substr($date,8), (int)substr($date,0,4),$date)||$date<=wp_date('Y-m-d')||!sv_field('company'))sv_go('booking',['msg'=>'date']);
  $email=wp_get_current_user()->user_email;
  $request=wp_insert_post(['post_type'=>'sv_request','post_status'=>'private','post_title'=>$date.' — '.sv_field('company'),
   'post_content'=>"Contact: $email\nPreferred date: $date\nTeam size: ".absint(sv_field('size'))."\n".sv_field('note')]);
  if(!$request)sv_go('booking',['msg'=>'error']);
  update_user_meta($uid,'_sv_requested',$date);
  sv_go('booking',['msg'=>'booked']);
 }
 if($action==='pay'&&$uid&&!sv_pro())sv_checkout();
 $id=absint(sv_field('course'));
 $c=sv_courses()[$id]??null;
 if(!$c)sv_go('catalog');
 if($action==='save'){
  if(!empty($s['saved'][$id]))unset($s['saved'][$id]);else $s['saved'][$id]=1;
  sv_store($s);
  if(wp_doing_ajax()||isset($_POST['async']))wp_send_json_success(!empty($s['saved'][$id]));
  wp_safe_redirect(wp_get_referer()?:sv_url('saved'));exit;
 }
 if($c['pro']&&!sv_pro())sv_go('pricing');
 if($action==='complete'){
  $n=absint(sv_field('lesson'));
  if(!isset($c['lessons'][$n]))sv_go($id);
  if(!in_array($n,$s['done'][$id]??[],true)){
   $s['done'][$id][]=$n;
   $s['count']=sv_count($s)+1;$s['week']=wp_date('o-W');
  }
  $s['last']=$id;sv_store($s);
  if(sv_progress($c,$s)===100)sv_go('quiz',['course'=>$id]);
  sv_go('lesson',['course'=>$id,'step'=>sv_next($c,$s)]);
 }
 if($action==='grade'){
  $score=0;$answers=[];
  foreach($c['quiz'] as $k=>$q){
   $choice=absint($_POST['q'][$k]??0);
   if(!in_array($choice,[1,2,3],true))sv_go('quiz',['course'=>$id,'msg'=>'missing']);
   $answers[]=$choice;
   if($q[4]===$choice)$score++;
  }
  $pct=(int)round(100*$score/count($answers));
  $s['best'][$id]=max($pct,$s['best'][$id]??0);
  $s['answers'][$id]=$answers;
  sv_store($s);
  sv_go('results',['course'=>$id]);
 }
 sv_go();
});
