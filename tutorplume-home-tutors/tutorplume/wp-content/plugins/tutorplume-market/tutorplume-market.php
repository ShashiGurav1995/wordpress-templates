<?php
/**
 * Plugin Name: Tutorplume Market
 * Description: Home tutor profiles, manual verification, private lesson requests, inbox and moderated reviews.
 * Version: 1.0.0
 * Requires PHP: 8.1
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;

const TP_SUBJECTS = ['Maths','English','Science','Languages','Music','Coding','Art','Exam prep'];
const TP_AREAS = ['Camden','Chelsea','Clapham','Greenwich','Hackney','Islington','Kensington','Richmond'];
const TP_LEVELS = ['Primary','Secondary','GCSE','A-level','Adult'];
const TP_DAYS = [1=>'Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const TP_PAGES = ['booking'=>'How it works','tutor-prices'=>'Home tutor prices','tutor-reviews'=>'Tutor reviews','saved'=>'Saved tutors','join'=>'Sign up','login'=>'Log in','account'=>'My account'];

function tp_types(){
    foreach (['tp_tutor'=>['Tutors','Tutor'],'tp_review'=>['Tutor reviews','Tutor review']] as $type=>$names) {
        $profile = $type === 'tp_tutor';
        register_post_type($type,[
            'labels'=>['name'=>$names[0],'singular_name'=>$names[1]],
            'public'=>$profile, 'show_ui'=>true, 'show_in_rest'=>false,
            'menu_icon'=>$profile?'dashicons-welcome-learn-more':'dashicons-star-filled',
            'supports'=>['title','editor'], 'rewrite'=>$profile?['slug'=>'tutor']:false,
            'capabilities'=>array_fill_keys(['create_posts','edit_posts','edit_others_posts','publish_posts','read_private_posts','edit_published_posts','delete_posts','delete_others_posts','delete_published_posts','edit_private_posts','delete_private_posts'],'manage_options'),
            'map_meta_cap'=>true,
        ]);
    }
}
add_action('init','tp_types');
register_activation_hook(__FILE__,function(){
    add_role('tp_family','Family',['read'=>true]);
    add_role('tp_teacher','Tutor',['read'=>true]);
    tp_types();
    foreach (TP_PAGES as $slug=>$title) {
        if (!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $collate=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}tp_threads (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        family bigint unsigned NOT NULL,
        teacher bigint unsigned NOT NULL,
        tutor bigint unsigned NOT NULL,
        lesson datetime DEFAULT NULL,
        price int unsigned NOT NULL,
        state varchar(20) NOT NULL,
        reserved varchar(64) DEFAULT NULL,
        reviewed tinyint NOT NULL DEFAULT 0,
        PRIMARY KEY  (id),
        UNIQUE KEY reserved (reserved),
        KEY family (family),
        KEY teacher (teacher)
    ) $collate;");
    dbDelta("CREATE TABLE {$wpdb->prefix}tp_messages (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        thread bigint unsigned NOT NULL,
        sender bigint unsigned NOT NULL,
        body text NOT NULL,
        sent datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY thread (thread)
    ) $collate;");
    flush_rewrite_rules();
});
function tp_url($page=''){
    return $page ? (get_permalink(get_page_by_path($page) ?: -1) ?: home_url('/')) : home_url('/');
}
function tp_meta($id,$key){
    return get_post_meta($id,'_tp_'.$key,true);
}
function tp_set($id,$data){
    foreach ($data as $key=>$value) update_post_meta($id,'_tp_'.$key,wp_slash($value));
}
function tp_verified($id){
    return get_post_type($id)==='tp_tutor' && get_post_status($id)==='publish' && tp_meta($id,'checked');
}
function tp_teacher(){
    return in_array('tp_teacher',wp_get_current_user()->roles,true);
}
function tp_family(){
    return in_array('tp_family',wp_get_current_user()->roles,true);
}
function tp_own(){
    return get_posts(['post_type'=>'tp_tutor','author'=>get_current_user_id(),'post_status'=>['publish','draft','pending'],'numberposts'=>1])[0]??null;
}
function tp_listings(){
    return get_posts(['post_type'=>'tp_tutor','numberposts'=>-1,'meta_key'=>'_tp_checked','meta_value'=>'1','orderby'=>'ID','order'=>'ASC']);
}
function tp_reviews($id=0){
    static $reviews;
    if(!isset($reviews)) $reviews=get_posts(['post_type'=>'tp_review','numberposts'=>-1,'post_status'=>'publish','orderby'=>'ID']);
    return array_values(array_filter($reviews,fn($r)=>$id ? (int)tp_meta($r->ID,'tutor')===$id : tp_verified(tp_meta($r->ID,'tutor'))));
}
function tp_score($id){
    $reviews=tp_reviews($id);
    $sum=array_sum(array_map(fn($r)=>(int)tp_meta($r->ID,'stars'),$reviews));
    return [count($reviews)?round($sum/count($reviews),1):0,count($reviews)];
}
function tp_slots($id){
    $days=(array)tp_meta($id,'days');
    $slots=[];
    for($n=1;$n<=28;$n++){
        $day=current_datetime()->modify("+$n days");
        if(in_array($day->format('N'),$days)) $slots[$day->format('Y-m-d')]=$day->format('D j M');
    }
    return $slots;
}
function tp_busy_times($id){
    global $wpdb;
    $teacher=(int)get_post_field('post_author',$id);
    $times=$wpdb->get_col($wpdb->prepare("SELECT lesson FROM {$wpdb->prefix}tp_threads WHERE teacher=%d AND state='confirmed' AND lesson>=%s",$teacher,current_time('mysql')));
    $busy=[];
    foreach($times as $date) $busy[substr($date,0,10)][]=(int)substr($date,11,2);
    return $busy;
}
function tp_threads($thread=0){
    global $wpdb;
    $uid=get_current_user_id();
    if(!$uid) return [];
    $sql="SELECT * FROM {$wpdb->prefix}tp_threads WHERE (family=%d OR teacher=%d)";
    if($thread) $sql.=' AND id='.(int)$thread;
    return $wpdb->get_results($wpdb->prepare($sql.' ORDER BY id DESC',$uid,$uid));
}
function tp_messages($thread){
    global $wpdb;
    if(!tp_threads($thread)) return [];
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}tp_messages WHERE thread=%d ORDER BY id",$thread));
}
add_filter('show_admin_bar',fn($show)=>tp_family()||tp_teacher()?false:$show);
add_action('admin_init',function(){
    if(!wp_doing_ajax() && (tp_family() || tp_teacher()) && ($GLOBALS['pagenow']??'')!=='admin-post.php'){
        wp_safe_redirect(tp_url('account'));exit;
    }
});
require __DIR__.'/actions.php';
require __DIR__.'/moderation.php';
if(defined('WP_CLI') && WP_CLI) require __DIR__.'/sample.php';
