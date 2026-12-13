<?php
/**
 * Plugin Name: Roomivy Market
 * Description: Student room and roommate listings, host verification, viewing and reservation requests, private inbox, reports and moderated reviews.
 * Version: 2.0.0
 * Requires PHP: 8.1
 * License: GPL-2.0-or-later
 * Text Domain: bunkfern
 */
defined('ABSPATH') || exit;

const BF_AREAS = ['Allston','Brighton','Fenway','Mission Hill','Back Bay','Cambridgeport','Somerville','Jamaica Plain'];
const BF_CAMPUSES = ['Boston University','Northeastern','Harvard','MIT','Tufts','Emerson','Berklee','Simmons'];
const BF_TYPES = ['Private room','Ensuite room','Shared room','Studio sublet'];
const BF_TERMS = ['Fall semester','Spring semester','Summer sublet','Academic year','12-month lease'];
const BF_HABITS = ['quiet'=>'Quiet study','early'=>'Early riser','night'=>'Night owl','social'=>'Social home','tidy'=>'Very tidy','pets'=>'Pet friendly','veggie'=>'Veggie kitchen','smokefree'=>'Smoke-free'];
const BF_PERKS = ['furnished'=>'Furnished','bills'=>'Utilities included','wifi'=>'Fast Wi-Fi','laundry'=>'In-unit laundry','desk'=>'Desk & chair','ac'=>'Air conditioning','bike'=>'Bike storage','transit'=>'Near a T stop'];
const BF_DAYS = [1=>'Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
const BF_REASONS = ['inaccurate'=>'Photos or details look inaccurate','scam'=>'Asked to pay outside a viewing or before seeing the room','unsafe'=>'Unsafe or discriminatory behaviour','unavailable'=>'Room is no longer available','other'=>'Something else'];
const BF_PAGES = ['roommates'=>'Find roommates','how-it-works'=>'How booking works','room-prices'=>'Student room prices in Boston','room-reviews'=>'Room and host reviews','compare'=>'Compare rooms and neighborhoods','saved'=>'Saved rooms','join'=>'Sign up','login'=>'Log in','account'=>'My account'];

function bf_types(){
    $admin=array_fill_keys(['create_posts','edit_posts','edit_others_posts','publish_posts','read_private_posts','edit_published_posts','delete_posts','delete_others_posts','delete_published_posts','edit_private_posts','delete_private_posts'],'manage_options');
    register_post_type('bf_room',[
        'labels'=>['name'=>'Rooms','singular_name'=>'Room','menu_name'=>'Roomivy rooms','all_items'=>'All rooms','edit_item'=>'Review room'],
        'public'=>true,'show_ui'=>true,'show_in_rest'=>false,'menu_icon'=>'dashicons-admin-home','menu_position'=>25,
        'supports'=>['title','editor','thumbnail'],'rewrite'=>['slug'=>'room','with_front'=>false],
        'has_archive'=>false,'capabilities'=>$admin,'map_meta_cap'=>true,
    ]);
    register_post_type('bf_review',[
        'labels'=>['name'=>'Room reviews','singular_name'=>'Room review'],
        'public'=>false,'show_ui'=>true,'show_in_menu'=>'edit.php?post_type=bf_room',
        'supports'=>['title','editor'],'capabilities'=>$admin,'map_meta_cap'=>true,
    ]);
    register_post_type('bf_intro',[
        'labels'=>['name'=>'Roommate introductions','singular_name'=>'Roommate introduction','edit_item'=>'Review roommate introduction'],
        'public'=>false,'show_ui'=>true,'show_in_menu'=>'edit.php?post_type=bf_room',
        'supports'=>['title','editor'],'capabilities'=>array_merge($admin,['create_posts'=>'do_not_allow']),'map_meta_cap'=>true,
    ]);
    register_post_type('bf_report',[
        'labels'=>['name'=>'Listing reports','singular_name'=>'Listing report'],
        'public'=>false,'show_ui'=>true,'show_in_menu'=>'edit.php?post_type=bf_room',
        'supports'=>['title','editor'],'capabilities'=>array_merge($admin,['create_posts'=>'do_not_allow']),'map_meta_cap'=>true,
    ]);
}
add_action('init','bf_types');

// Add the directory to existing installations without modifying other pages.
add_action('init',function(){
    if(get_option('bf_directory_installed')) return;
    if(get_page_by_path('roommates') || wp_insert_post([
        'post_type'=>'page','post_status'=>'publish','post_name'=>'roommates','post_title'=>BF_PAGES['roommates'],
    ])) update_option('bf_directory_installed',1);
},15);

function bf_intro($uid){
    return get_posts(['post_type'=>'bf_intro','author'=>(int)$uid,'post_status'=>['publish','pending','draft'],'numberposts'=>1])[0]??null;
}
function bf_intro_live($id){
    return $id && get_post_type($id)==='bf_intro' && get_post_status($id)==='publish'
        && bf_is('student',(int)get_post_field('post_author',$id));
}
add_action('init',function(){ $GLOBALS['wp_rewrite']->author_base='host'; });

register_activation_hook(__FILE__,function(){
    add_role('bf_student','Student',['read'=>true]);
    add_role('bf_host','Host',['read'=>true]);
    bf_types();
    foreach(BF_PAGES as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $collate=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}bf_threads (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        student bigint unsigned NOT NULL,
        host bigint unsigned NOT NULL,
        room bigint unsigned NOT NULL,
        kind varchar(12) NOT NULL,
        slot datetime DEFAULT NULL,
        months tinyint unsigned NOT NULL DEFAULT 0,
        format varchar(12) NOT NULL DEFAULT '',
        rent int unsigned NOT NULL,
        deposit int unsigned NOT NULL,
        state varchar(20) NOT NULL,
        reserved varchar(64) DEFAULT NULL,
        reviewed tinyint NOT NULL DEFAULT 0,
        created datetime NOT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY reserved (reserved),
        KEY student (student),
        KEY host (host),
        KEY room (room)
    ) $collate;");
    dbDelta("CREATE TABLE {$wpdb->prefix}bf_messages (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        thread bigint unsigned NOT NULL,
        sender bigint unsigned NOT NULL,
        body text NOT NULL,
        sent datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY thread (thread)
    ) $collate;");
    $GLOBALS['wp_rewrite']->author_base='host';
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__,'flush_rewrite_rules');

function bf_url($page=''){
    if(!$page) return home_url('/');
    $p=get_page_by_path($page);
    return $p ? get_permalink($p) : home_url('/');
}
function bf_meta($id,$key){ return get_post_meta($id,'_bf_'.$key,true); }
function bf_set($id,$data){ foreach($data as $k=>$v) update_post_meta($id,'_bf_'.$k,wp_slash($v)); }
function bf_umeta($uid,$key){ return get_user_meta($uid,'bf_'.$key,true); }
function bf_is($role,$uid=0){
    $user=$uid?get_userdata($uid):wp_get_current_user();
    return $user && in_array('bf_'.$role,(array)$user->roles,true);
}
function bf_verified($id){
    return $id && get_post_type($id)==='bf_room' && get_post_status($id)==='publish' && bf_meta($id,'checked');
}
function bf_own_rooms($uid=0){
    return get_posts(['post_type'=>'bf_room','author'=>$uid?:get_current_user_id(),'post_status'=>['publish','pending','draft'],'numberposts'=>5,'orderby'=>'ID','order'=>'ASC']);
}
function bf_listings($host=0){
    $args=['post_type'=>'bf_room','numberposts'=>-1,'meta_key'=>'_bf_checked','meta_value'=>'1','orderby'=>'ID','order'=>'ASC'];
    if($host) $args['author']=$host;
    return get_posts($args);
}
/** Rooms with an accepted or ongoing reservation, keyed by room id. */
function bf_taken($id){
    static $map;
    if(!isset($map)){
        global $wpdb;
        $map=array_flip(array_map('intval',$wpdb->get_col("SELECT room FROM {$wpdb->prefix}bf_threads WHERE reserved LIKE 'room-%'")));
    }
    return isset($map[(int)$id]);
}
function bf_reviews($room=0,$host=0){
    static $all;
    if(!isset($all)) $all=get_posts(['post_type'=>'bf_review','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC']);
    return array_values(array_filter($all,function($r)use($room,$host){
        $rid=(int)bf_meta($r->ID,'room');
        if($room) return $rid===(int)$room;
        if($host) return bf_verified($rid) && (int)get_post_field('post_author',$rid)===(int)$host;
        return bf_verified($rid);
    }));
}
function bf_score_of($reviews){
    $n=count($reviews);
    if(!$n) return [0,0,0,0];
    $avg=fn($k)=>round(array_sum(array_map(fn($r)=>(int)bf_meta($r->ID,$k),$reviews))/$n,1);
    return [$avg('stars'),$n,$avg('accuracy'),$avg('communication')];
}
function bf_score($room){ return bf_score_of(bf_reviews($room)); }
function bf_host_score($uid){ return bf_score_of(bf_reviews(0,$uid)); }

function bf_view_slots($id){
    $days=array_map('intval',(array)bf_meta($id,'days'));
    $out=[];
    for($n=1;$n<=21;$n++){
        $d=current_datetime()->modify("+$n days");
        if(in_array((int)$d->format('N'),$days,true)) $out[$d->format('Y-m-d')]=$d->format('D j M');
    }
    return $out;
}
function bf_busy($id){
    global $wpdb;
    $host=(int)get_post_field('post_author',$id);
    $rows=$wpdb->get_col($wpdb->prepare("SELECT slot FROM {$wpdb->prefix}bf_threads WHERE host=%d AND kind='viewing' AND reserved IS NOT NULL AND slot>=%s",$host,current_time('mysql')));
    $busy=[];
    foreach($rows as $s) $busy[substr($s,0,10)][]=(int)substr($s,11,2);
    return $busy;
}
function bf_threads($thread=0){
    global $wpdb;
    $uid=get_current_user_id();
    if(!$uid) return [];
    $sql="SELECT * FROM {$wpdb->prefix}bf_threads WHERE (student=%d OR host=%d)";
    $args=[$uid,$uid];
    if($thread){ $sql.=' AND id=%d'; $args[]=(int)$thread; }
    return $wpdb->get_results($wpdb->prepare($sql.' ORDER BY id DESC',...$args));
}
function bf_messages($thread){
    global $wpdb;
    if(!bf_threads($thread)) return [];
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}bf_messages WHERE thread=%d ORDER BY id",$thread));
}
function bf_gallery($id){
    return array_values(array_filter(array_map('intval',(array)bf_meta($id,'gallery'))));
}

add_filter('show_admin_bar',fn($show)=>bf_is('student')||bf_is('host')?false:$show);
add_action('admin_init',function(){
    if(!wp_doing_ajax() && (bf_is('student') || bf_is('host')) && ($GLOBALS['pagenow']??'')!=='admin-post.php'){
        wp_safe_redirect(bf_url('account'));
        exit;
    }
});
require __DIR__.'/actions.php';
require __DIR__.'/moderation.php';
if(defined('WP_CLI') && WP_CLI) require __DIR__.'/sample.php';
