<?php
/*
Plugin Name: Fabletwig Core
Description: Courses, assessments, learner records and family checkout for Fabletwig.
Version: 1.0
Requires PHP: 8.1
*/
defined('ABSPATH') || exit;
const FTW_PAGES=[
 'library'=>'Story Library','challenges'=>'Challenges','badges'=>'My Badges','progress'=>'Reading progress',
 'favorites'=>'Favorites','account'=>'Family account','pricing'=>'Family pricing','compare'=>'Compare plans',
 'login'=>'Family sign in','register'=>'Create a family account','read'=>'Read a story','quiz'=>'Story quiz','results'=>'Quiz results'
];

function ftw_types(){
 register_post_type('ftw_course',[
  'label'=>'Reading courses','public'=>true,'rewrite'=>['slug'=>'story'],'menu_icon'=>'dashicons-welcome-learn-more',
  'supports'=>['title','editor','author','thumbnail'],'map_meta_cap'=>true
 ]);

}
add_action('init','ftw_types');
register_activation_hook(__FILE__,function(){
 ftw_types();
 add_role('ftw_trainer','Instructor',['read'=>true,'edit_posts'=>true,'edit_published_posts'=>true,'publish_posts'=>true,'upload_files'=>true]);
 foreach(FTW_PAGES as $slug=>$title){
  if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_name'=>$slug,'post_title'=>$title,'post_status'=>'publish']);
 }
 if(!get_option('ftw_seeded')){
  foreach(require __DIR__.'/curriculum.php' as $art=>$row){
   [$title,$category,$level,$pro,$description,$lessons,$quiz]=$row;
   $id=wp_insert_post(['post_type'=>'ftw_course','post_status'=>'publish','post_title'=>$title,'post_content'=>$description,
    'meta_input'=>['_ftw'=>compact('art','category','level','pro','lessons','quiz')]]);

  }
  update_option('ftw_seeded',1);
 }
 flush_rewrite_rules();
});

function ftw_courses(){
 static $list;
 if(isset($list))return $list;
 $list=[];
 foreach(get_posts(['post_type'=>'ftw_course','posts_per_page'=>-1,'orderby'=>'ID','order'=>'ASC']) as $post){
  $d=get_post_meta($post->ID,'_ftw',true);
  if(empty($d['lessons'])||empty($d['quiz']))continue;
  $list[$post->ID]=$d+['title'=>$post->post_title,'id'=>$post->ID,'summary'=>wp_strip_all_tags($post->post_content)];
 }
 return $list;
}
function ftw_url($page='', $args=[]){
 $url=is_numeric($page)?get_permalink($page):($page?get_permalink(get_page_by_path($page)) : home_url('/'));
 return add_query_arg($args,$url?:home_url('/'));
}
function ftw_go($page='', $args=[]){
 wp_safe_redirect(ftw_url($page,$args),303);
 exit;
}
function ftw_state(){
 if(is_user_logged_in())return (array)(get_user_meta(get_current_user_id(),'_ftw_state',true)?:[]);
 [$data,$sign]=array_pad(explode('.',$_COOKIE['ftw_preview']??'',2),2,'');
 if($data && hash_equals(wp_hash($data),$sign))return (array)json_decode(base64_decode($data),true);
 $s=['week'=>wp_date('o-W'),'streak'=>3,'day'=>wp_date('Y-m-d')];
 foreach(ftw_courses() as $id=>$c){
  if($c['pro']||!in_array($c['art'],['bunny','jungle','cat'],true)) continue;
  $s['done'][$id]=array_keys($c['lessons']);
  $s['weekly'][$id]=1;
  $s['best'][$id]=100;
  $s['answers'][$id]=array_column($c['quiz'],4);
 }
 return $s;
}
function ftw_store($state){
 if(is_user_logged_in())update_user_meta(get_current_user_id(),'_ftw_state',$state);
 else{
  $data=base64_encode(wp_json_encode($state));
  setcookie('ftw_preview',$data.'.'.wp_hash($data),time()+MONTH_IN_SECONDS,COOKIEPATH,COOKIE_DOMAIN,is_ssl(),true);
 }
}
function ftw_pro(){
 return current_user_can('edit_posts')||get_user_meta(get_current_user_id(),ftw_paid_key(),true);
}
function ftw_progress($c,$s){
 $done=array_intersect(array_keys($c['lessons']),$s['done'][$c['id']]??[]);
 return (int)round(100*count($done)/count($c['lessons']));
}
function ftw_next($c,$s){
 return array_values(array_diff(array_keys($c['lessons']),$s['done'][$c['id']]??[]))[0]??0;
}
function ftw_pass($c,$s){
 return ftw_progress($c,$s)===100 && ($s['best'][$c['id']]??0)>=66;
}
function ftw_field($key){
 return sanitize_text_field(wp_unslash($_POST[$key]??''));
}
function ftw_week($s){
 return ($s['week']??'')===wp_date('o-W')?($s['weekly']??[]):[];
}
function ftw_streak($s){
 $yesterday=current_datetime()->modify('-1 day')->format('Y-m-d');
 return in_array($s['day']??'',[$yesterday,wp_date('Y-m-d')],true)?($s['streak']??0):0;
}
function ftw_touch(&$s){
 if(($s['day']??'')!==wp_date('Y-m-d')){
  $s['streak']=ftw_streak($s)+1;
  $s['day']=wp_date('Y-m-d');
 }
}
function ftw_stars($s){
 $stars=0;
 foreach(ftw_courses() as $id=>$c){
  if(ftw_progress($c,$s)===100)$stars+=30;
  if(($s['best'][$id]??0)===100)$stars+=10;
 }
 return $stars;
}
require __DIR__.'/billing.php';
if(is_admin()) require __DIR__.'/admin.php';

add_action('template_redirect',function(){
 if(!is_page(array_keys(FTW_PAGES))&&!is_front_page()&&!is_singular('ftw_course'))return;
 nocache_headers();
 if(isset($_GET['ftw_session']) && is_user_logged_in())ftw_verify();
 if(empty($_POST['ftw_action']))return;
 check_admin_referer('ftw_action');
 $action=ftw_field('ftw_action');
 $s=ftw_state();
 $uid=get_current_user_id();
 if(in_array($action,['login','register'],true) && !$uid){
  $email=sanitize_email(ftw_field('email'));
  $password=wp_unslash($_POST['password']??'');
  if($action==='register'){
   $name=ftw_field('ftw_name');
   if(!is_email($email)||strlen($password)<10||!$name||!ftw_field('adult'))ftw_go('register',['msg'=>'invalid']);
   $uid=wp_insert_user(['user_login'=>'learner_'.wp_generate_password(14,false),'display_name'=>$name,'role'=>'subscriber','user_email'=>$email,'user_pass'=>$password]);
   if(is_wp_error($uid))ftw_go('register',['msg'=>'taken']);
   wp_set_auth_cookie($uid,true);
  }else{
   $user=wp_signon(['user_login'=>$email,'user_password'=>$password,'remember'=>true],is_ssl());
   if(is_wp_error($user))ftw_go('login',['msg'=>'wrong']);
  }
  ftw_go(in_array(ftw_field('next'),['pricing'],true)?ftw_field('next'):'');
 }
 if($action==='profile'&&$uid){
  if(!ftw_field('ftw_name'))ftw_go('account',['msg'=>'invalid']);
  wp_update_user(['ID'=>$uid,'display_name'=>ftw_field('ftw_name')]);
  ftw_go('account',['msg'=>'updated']);
 }
 if($action==='pay'&&$uid&&!ftw_pro()){
  if(!wp_check_password(wp_unslash($_POST['password']??''),wp_get_current_user()->user_pass,$uid))ftw_go('pricing',['msg'=>'wrong']);
  ftw_checkout();
 }
 $id=absint(ftw_field('course'));
 $c=ftw_courses()[$id]??null;
 if(!$c)ftw_go('library');
 if($action==='save'){
  if(!empty($s['saved'][$id]))unset($s['saved'][$id]);else $s['saved'][$id]=1;
  ftw_store($s);
  if(wp_doing_ajax()||isset($_POST['async']))wp_send_json_success(!empty($s['saved'][$id]));
  wp_safe_redirect(wp_get_referer()?:ftw_url('favorites'));exit;
 }
 if($c['pro']&&!ftw_pro())ftw_go('pricing');
 if($action==='complete'){
  $n=absint(ftw_field('lesson'));
  if(!isset($c['lessons'][$n]))ftw_go($id);
  if(!in_array($n,$s['done'][$id]??[],true)) $s['done'][$id][]=$n;
  ftw_touch($s);
  $s['last']=$id;
  $complete=ftw_progress($c,$s)===100;
  $week=ftw_week($s);
  $s['pages'][$id][$n]=wp_date('o-W');
  if(count(array_intersect_key(array_filter($s['pages'][$id],fn($v)=>$v===wp_date('o-W')),$c['lessons']))===count($c['lessons'])){
   $week[$id]=1;
   $s['weekly']=$week;
   $s['week']=wp_date('o-W');
   if(count($week)>=5)$s['forest']=true;
  }
  ftw_store($s);
  if($complete && $n===count($c['lessons'])-1)ftw_go('quiz',['course'=>$id]);
  ftw_go('read',['course'=>$id,'step'=>isset($c['lessons'][$n+1])?$n+1:ftw_next($c,$s)]);
 }
 if($action==='grade'){
  if(ftw_progress($c,$s)!==100)ftw_go('read',['course'=>$id]);
  $score=0;$answers=[];
  foreach($c['quiz'] as $k=>$q){
   $choice=absint($_POST['q'][$k]??0);
   if(!in_array($choice,[1,2,3],true))ftw_go('quiz',['course'=>$id,'msg'=>'missing']);
   $answers[]=$choice;
   if($q[4]===$choice)$score++;
  }
  $pct=(int)round(100*$score/count($answers));
  ftw_touch($s);
  $s['best'][$id]=max($pct,$s['best'][$id]??0);
  $s['answers'][$id]=$answers;
  ftw_store($s);
  ftw_go('results',['course'=>$id]);
 }
 ftw_go();
});
