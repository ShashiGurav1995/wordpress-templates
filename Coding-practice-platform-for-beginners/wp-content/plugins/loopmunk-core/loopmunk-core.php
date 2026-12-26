<?php
/**
 * Plugin Name: Loopmunk Core
 * Description: Courses, exercises, quizzes, learner records, instructor tools and Plus purchases for Loopmunk.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;
require_once __DIR__.'/admin.php';
require_once __DIR__.'/billing.php';

function lm_register(){
    foreach (['course'=>'Courses','lesson'=>'Lessons'] as $kind=>$label) {
        register_post_type('lm_'.$kind,[
            'labels'=>['name'=>$label,'singular_name'=>ucfirst($kind),'add_new_item'=>'New '.$kind,'edit_item'=>'Edit '.$kind],
            'show_in_menu'=>true, 'menu_icon'=>$kind==='course'?'dashicons-welcome-learn-more':'dashicons-editor-code',
            'public'=>true,'exclude_from_search'=>true,'rewrite'=>['slug'=>strtolower($label),'with_front'=>false],
            'supports'=>['title','author'],'capability_type'=>['lm_'.$kind,'lm_'.$kind.'s'],'map_meta_cap'=>true,
        ]);
    }
}
add_action('init','lm_register');
register_activation_hook(__FILE__,function(){
    lm_register();
    add_role('lm_instructor','Instructor',['read'=>true]);
    foreach (['administrator','lm_instructor'] as $role){
        $r=get_role($role);
        foreach(['lm_courses','lm_lessons'] as $type){
            foreach(['edit','publish','delete','edit_published','delete_published','edit_others','delete_others','read_private','edit_private','delete_private'] as $action){
                if($role==='administrator'||!str_contains($action,'others')) $r->add_cap($action.'_'.$type);
            }
        }
    }
    foreach(['courses'=>'Courses','practice'=>'Practice','pricing'=>'Pricing','progress'=>'My learning','login'=>'Log in','signup'=>'Get started','instructors'=>'For instructors','checkout'=>'Checkout'] as $slug=>$title){
        if(!get_page_by_path($slug))wp_insert_post(['post_type'=>'page','post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish']);
    }
    if(!get_option('lm_seeded')){
        require __DIR__.'/curriculum.php';
        update_option('lm_seeded',1);
    }
    flush_rewrite_rules();
});
function lm_url($slug=''){return home_url('/'.trim($slug,'/').($slug?'/':''));}
function lm_field($id,$key){return (string)get_post_meta($id,'_lm_'.$key,true);}
function lm_courses(){
    static $all;
    return $all ??= get_posts(['post_type'=>'lm_course','numberposts'=>-1,'orderby'=>'menu_order ID','order'=>'ASC']);
}
function lm_lessons($cid){
    static $units=[];
    return $units[$cid] ??= get_posts(['post_type'=>'lm_lesson','post_parent'=>$cid,'numberposts'=>-1,'orderby'=>'menu_order ID','order'=>'ASC']);
}
function lm_valid_course($cid){
    return get_post_type($cid)==='lm_course' && get_post_status($cid)==='publish';
}
function lm_access($cid){
    return lm_valid_course($cid) && (!lm_field($cid,'plus') || lm_plus() || current_user_can('edit_post',$cid));
}
function lm_records($key='done',$uid=0){
    $uid=$uid?:get_current_user_id();
    if($uid)return array_map('intval',(array)(get_user_meta($uid,'_lm_'.$key,true)?:[]));
    if($key!=='done'||!isset($_COOKIE['lm_guest']))return [];
    return (array)(get_transient('lm_'.md5(sanitize_text_field(wp_unslash($_COOKIE['lm_guest']))))?:[]);
}
function lm_complete($id){
    $done=lm_records();
    if(in_array($id,$done,true))return;
    $done[]=$id;
    if(is_user_logged_in()){
        update_user_meta(get_current_user_id(),'_lm_done',$done);
    }else{
        $token=isset($_COOKIE['lm_guest'])?sanitize_text_field(wp_unslash($_COOKIE['lm_guest'])):wp_generate_password(40,false);
        set_transient('lm_'.md5($token),$done,DAY_IN_SECONDS);
        setcookie('lm_guest',$token,time()+DAY_IN_SECONDS,COOKIEPATH,COOKIE_DOMAIN,is_ssl(),true);
    }
}
function lm_merge_guest($login,$user){
    if(empty($_COOKIE['lm_guest']))return;
    $key='lm_'.md5(sanitize_text_field(wp_unslash($_COOKIE['lm_guest'])));
    $done=(array)(get_transient($key)?:[]);
    if($done)update_user_meta($user->ID,'_lm_done',array_values(array_unique(array_merge(lm_records('done',$user->ID),$done))));
    delete_transient($key);
    setcookie('lm_guest','',time()-3600,COOKIEPATH,COOKIE_DOMAIN,is_ssl(),true);
}
add_action('wp_login','lm_merge_guest',10,2);
function lm_post($name){
    return isset($_POST[$name]) && is_string($_POST[$name]) ? trim(wp_unslash($_POST[$name])) : '';
}
function lm_mark(){
    check_ajax_referer('lm_actions','nonce');
    $lesson=get_post(absint(lm_post('lesson')));
    if(!$lesson || $lesson->post_type!=='lm_lesson'||$lesson->post_status!=='publish'||!lm_access($lesson->post_parent)){
        wp_send_json_error('This lesson is unavailable. Please refresh the page.',403);
    }
    $answer=lm_post('answer');
    $solutions=array_filter(array_map('trim',explode('|',lm_field($lesson->ID,'answer'))),'strlen');
    if(!$solutions)wp_send_json_error('The instructor has not added an answer yet.');
    $correct=in_array($answer,$solutions,true);
    if($correct)lm_complete($lesson->ID);
    wp_send_json_success(['correct'=>$correct,'message'=>$correct?lm_field($lesson->ID,'result'):lm_field($lesson->ID,'hint')]);
}
add_action('wp_ajax_lm_mark','lm_mark');
add_action('wp_ajax_nopriv_lm_mark','lm_mark');
add_action('wp_ajax_lm_save',function(){
    check_ajax_referer('lm_actions','nonce');
    $id=absint(lm_post('course'));
    if(!lm_valid_course($id))wp_send_json_error('Course unavailable.');
    $list=lm_records('saved');
    $add=!in_array($id,$list,true);
    if($add)$list[]=$id;
    else $list=array_values(array_diff($list,[$id]));
    update_user_meta(get_current_user_id(),'_lm_saved',$list);
    wp_send_json_success($add);
});
function lm_auth(){
    if(!is_page(['login','signup']) || is_user_logged_in() || $_SERVER['REQUEST_METHOD']!=='POST')return;
    check_admin_referer('lm_account');
    global $lm_error;
    $email=sanitize_email(lm_post('lm_email'));
    $pass=isset($_POST['lm_password'])&&is_string($_POST['lm_password'])?wp_unslash($_POST['lm_password']):'';
    if(!is_email($email)||!$pass){$lm_error='Enter your email and password.';return;}
    if(is_page('signup')){
        $name=sanitize_text_field(lm_post('lm_name'));
        if(!$name||strlen($pass)<8){$lm_error='Enter your name and a password of at least eight characters.';return;}
        $id=wp_insert_user(['user_login'=>'learner_'.wp_generate_password(14,false),'role'=>'subscriber','user_email'=>$email,'display_name'=>$name,'user_pass'=>$pass]);
        if(is_wp_error($id)){$lm_error='Could not create this account. If you already have one, log in instead.';return;}
    }
    $user=wp_signon(['user_login'=>$email,'user_password'=>$pass,'remember'=>true],is_ssl());
    if(is_wp_error($user)){$lm_error='Check your email and password and try again.';return;}
    $save=absint(lm_post('save'));
    if($save && lm_valid_course($save)){
        $saved=lm_records('saved',$user->ID);
        $saved[]=$save;
        update_user_meta($user->ID,'_lm_saved',array_unique($saved));
    }
    $target=wp_validate_redirect(lm_post('redirect_to'),lm_url('progress'));
    wp_safe_redirect($target);exit;
}
add_action('template_redirect','lm_auth');
add_filter('show_admin_bar',fn($show)=>current_user_can('edit_lm_courses')?$show:false);
add_action('template_redirect',function(){
    if(is_user_logged_in()||isset($_COOKIE['lm_guest'])||is_page(['progress','login','signup','checkout'])||is_singular('lm_lesson'))nocache_headers();
});
