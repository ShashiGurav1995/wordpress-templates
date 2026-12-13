<?php
/**
 * Plugin Name: Rovebolt Market
 * Description: Local gear rentals, owner profiles, booking calendar, inbox and moderated reviews.
 * Version: 1.0.0
 * Requires PHP: 8.1
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
const RB_SPORTS=['Cycling','Water sports','Camping','Racket sports','Snow sports','Golf','Climbing','Fitness'];
const RB_AREAS=['Denver','Boulder','Golden','Lakewood','Aurora','Littleton'];
const RB_CONDITIONS=['Like new','Excellent','Good','Fair'];
const RB_PAGES=['booking'=>'How it works','rental-prices'=>'Compare rental prices','rental-reviews'=>'Rental reviews','saved'=>'Saved gear','join'=>'Sign up','login'=>'Log in','account'=>'My account'];

function rb_types(){
    foreach(['rb_shop'=>['Gear owners','Gear owner','owner'],'rb_gear'=>['Gear listings','Gear listing','gear'],'rb_review'=>['Rental reviews','Rental review',false]] as $type=>[$plural,$single,$slug]){
        register_post_type($type,[
            'labels'=>['name'=>$plural,'singular_name'=>$single],
            'public'=>(bool)$slug,'show_ui'=>true,'show_in_rest'=>false,
            'menu_icon'=>['rb_shop'=>'dashicons-store','rb_gear'=>'dashicons-buddicons-activity','rb_review'=>'dashicons-star-filled'][$type],
            'supports'=>['title','editor'],'rewrite'=>$slug?['slug'=>$slug]:false,
            'capabilities'=>array_fill_keys(['create_posts','edit_posts','edit_others_posts','publish_posts','read_private_posts','edit_published_posts','delete_posts','delete_others_posts','delete_published_posts','edit_private_posts','delete_private_posts'],'manage_options'),
            'map_meta_cap'=>true,
        ]);
    }
}
add_action('init','rb_types');
register_activation_hook(__FILE__,function(){
    add_role('rb_renter','Renter',['read'=>true]);
    add_role('rb_owner','Equipment owner',['read'=>true]);
    rb_types();
    foreach(RB_PAGES as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title]);
    }
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $collate=$wpdb->get_charset_collate();
    dbDelta("CREATE TABLE {$wpdb->prefix}rb_threads (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        renter bigint unsigned NOT NULL,
        owner bigint unsigned NOT NULL,
        gear bigint unsigned NOT NULL,
        pickup date DEFAULT NULL,
        return_on date DEFAULT NULL,
        price int unsigned NOT NULL,
        state varchar(20) NOT NULL,
        reviewed tinyint NOT NULL DEFAULT 0,
        PRIMARY KEY  (id),
        KEY renter (renter),
        KEY owner (owner)
    ) ENGINE=InnoDB $collate;");
    dbDelta("CREATE TABLE {$wpdb->prefix}rb_calendar (
        gear bigint unsigned NOT NULL,
        booked_day date NOT NULL,
        thread bigint unsigned NOT NULL,
        PRIMARY KEY  (gear,booked_day),
        KEY thread (thread)
    ) ENGINE=InnoDB $collate;");
    dbDelta("CREATE TABLE {$wpdb->prefix}rb_messages (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        thread bigint unsigned NOT NULL,
        sender bigint unsigned NOT NULL,
        body text NOT NULL,
        sent datetime NOT NULL,
        PRIMARY KEY  (id),
        KEY thread (thread)
    ) ENGINE=InnoDB $collate;");
    flush_rewrite_rules();
});
function rb_url($page=''){
    return $page ? (get_permalink(get_page_by_path($page) ?: -1) ?: home_url('/')) : home_url('/');
}
function rb_meta($id,$key){
    return get_post_meta($id,'_rb_'.$key,true);
}
function rb_set($id,$data){
    foreach ($data as $key=>$value) update_post_meta($id,'_rb_'.$key,wp_slash($value));
}

function rb_live($id){
    $shop=(int)rb_meta($id,'shop');
    return $id && $shop && get_post_type($id)==='rb_gear' && get_post_status($id)==='publish'
        && get_post_type($shop)==='rb_shop' && get_post_status($shop)==='publish'
        && get_post_field('post_author',$shop)===get_post_field('post_author',$id);
}
function rb_owner(){
    return in_array('rb_owner',wp_get_current_user()->roles,true);
}
function rb_renter(){
    return in_array('rb_renter',wp_get_current_user()->roles,true);
}

function rb_own($type='rb_shop'){
    return get_posts(['post_type'=>$type,'author'=>get_current_user_id(),'post_status'=>['publish','draft','pending'],'numberposts'=>-1]);
}
function rb_listings($shop=0){
    $all=get_posts(['post_type'=>'rb_gear','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
    return array_values(array_filter($all,fn($p)=>rb_live($p->ID) && (!$shop || (int)rb_meta($p->ID,'shop')===$shop)));
}
function rb_reviews($id=0){
    static $reviews;
    if(!isset($reviews)) $reviews=get_posts(['post_type'=>'rb_review','numberposts'=>-1,'post_status'=>'publish','orderby'=>'ID']);
    return array_values(array_filter($reviews,fn($r)=>$id ? (int)rb_meta($r->ID,'gear')===$id : rb_live(rb_meta($r->ID,'gear'))));
}
function rb_score($id){
    $reviews=rb_reviews($id);
    $sum=array_sum(array_map(fn($r)=>(int)rb_meta($r->ID,'stars'),$reviews));
    return [count($reviews)?round($sum/count($reviews),1):0,count($reviews)];
}

function rb_dates($start,$end){
    $a=DateTimeImmutable::createFromFormat('!Y-m-d',$start,wp_timezone());
    $b=DateTimeImmutable::createFromFormat('!Y-m-d',$end,wp_timezone());
    if(!$a || !$b || $a->format('Y-m-d')!==$start || $b->format('Y-m-d')!==$end || $b<$a || $a->diff($b)->days>=30) return [];
    $days=[];
    for($d=$a;$d<=$b;$d=$d->modify('+1 day')) $days[]=$d->format('Y-m-d');
    return $days;
}
function rb_busy($gear){
    global $wpdb;
    static $days;
    if(!isset($days)){
        $days=[];
        $rows=$wpdb->get_results($wpdb->prepare("SELECT gear, booked_day FROM {$wpdb->prefix}rb_calendar WHERE booked_day >= %s",current_time('Y-m-d')));
        foreach($rows as $row) $days[$row->gear][]=$row->booked_day;
    }
    return $days[$gear]??[];
}
function rb_last_date(){return current_datetime()->modify('+180 days')->format('Y-m-d');}
function rb_threads($thread=0){
    global $wpdb;
    $uid=get_current_user_id();
    if(!$uid) return [];
    $sql="SELECT * FROM {$wpdb->prefix}rb_threads WHERE (renter=%d OR owner=%d)";
    if($thread) $sql.=' AND id='.(int)$thread;
    return $wpdb->get_results($wpdb->prepare($sql.' ORDER BY id DESC',$uid,$uid));
}
function rb_messages($thread){
    global $wpdb;
    if(!rb_threads($thread)) return [];
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM {$wpdb->prefix}rb_messages WHERE thread=%d ORDER BY id",$thread));
}
add_filter('show_admin_bar',fn($show)=>rb_renter()||rb_owner()?false:$show);
add_action('admin_init',function(){
    if(!wp_doing_ajax() && (rb_renter() || rb_owner()) && ($GLOBALS['pagenow']??'')!=='admin-post.php'){
        wp_safe_redirect(rb_url('account'));exit;
    }
});
require __DIR__.'/actions.php';
require __DIR__.'/moderation.php';
if(defined('WP_CLI') && WP_CLI) require __DIR__.'/sample.php';
