<?php
/*
Plugin Name: Rifflark Core
Description: Music courses, lesson reservations, payments, learner accounts and practice tracking for Rifflark.
Version: 1.0.0
Requires PHP: 8.1
License: GPL-2.0-or-later
*/
defined('ABSPATH') || exit;

function rl_pages(){
    return [
        'teachers'=>'Find a teacher','courses'=>'Music courses','pricing'=>'Lesson pricing',
        'reviews'=>'Student reviews','book'=>'Book a live lesson','studio'=>'My studio',
        'practice'=>'Practice room','login'=>'Log in','join'=>'Get started'
    ];
}
function rl_url($slug='', $args=[]){
    $page = $slug ? get_page_by_path($slug) : null;
    return add_query_arg($args, $page ? get_permalink($page) : home_url('/'));
}
function rl_courses(){
    return get_posts(['post_type'=>'rl_course','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
}
function rl_course($id){
    $p = get_post(absint($id));
    return $p && $p->post_type==='rl_course' && $p->post_status==='publish' ? $p : null;
}
function rl_data($id){
    return (array)get_post_meta($id,'_rl_data',true) + [
        'teacher'=>'','instrument'=>'Guitar','image'=>0,'level'=>'Beginner','rate'=>35,'style'=>'',
        'hours'=>'10,14,18','days'=>'1,2,3,4,5','owner'=>0,'room'=>'','score'=>'','review'=>'','by'=>'',
        'step1'=>'','step2'=>'','step3'=>'','question'=>'','a'=>'','b'=>'','c'=>'','answer'=>'a'
    ];
}
function rl_instruments(){
    return ['Guitar','Piano','Singing','Drums','Violin','Saxophone'];
}
function rl_register(){
    register_post_type('rl_course',[
        'labels'=>['name'=>'Music courses','singular_name'=>'Music course','add_new_item'=>'Add music course','edit_item'=>'Edit music course'],
        'public'=>true,'rewrite'=>['slug'=>'lesson','with_front'=>false],'menu_icon'=>'dashicons-format-audio',
        'supports'=>['title','editor','thumbnail'],'capability_type'=>['rl_course','rl_courses'],'map_meta_cap'=>true
    ]);
}
add_action('init','rl_register');
function rl_table(){
    global $wpdb;
    return $wpdb->prefix.'rl_sessions';
}
function rl_install(){
    global $wpdb;
    rl_register();
    $caps=['read'=>true,'edit_rl_courses'=>true,'edit_published_rl_courses'=>true];
    add_role('rl_instructor','Music instructor',$caps);
    $admin=get_role('administrator');
    foreach (array_keys($caps+array_fill_keys(['edit_others_rl_courses','publish_rl_courses','read_private_rl_courses','edit_private_rl_courses','delete_rl_courses','delete_others_rl_courses','delete_private_rl_courses','delete_published_rl_courses'],true)) as $cap) $admin->add_cap($cap);
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $table=rl_table();
    dbDelta("CREATE TABLE $table (
        id bigint unsigned NOT NULL AUTO_INCREMENT,
        course bigint unsigned NOT NULL,
        tutor varchar(64) NOT NULL,
        learner bigint unsigned NOT NULL,
        starts bigint unsigned NOT NULL,
        price int unsigned NOT NULL,
        state varchar(20) NOT NULL,
        checkout varchar(255) NOT NULL DEFAULT '',
        PRIMARY KEY  (id),
        UNIQUE KEY tutor_time (tutor,starts),
        UNIQUE KEY learner_time (learner,starts)
    ) ".$wpdb->get_charset_collate().";");
    foreach(rl_pages() as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_type'=>'page','post_status'=>'publish','comment_status'=>'closed']);
    }
    if(!get_option('rl_seeded') && !rl_courses()){
        require __DIR__.'/catalog.php';
        update_option('rl_seeded',1);
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__,'rl_install');
require_once __DIR__.'/admin.php';
require_once __DIR__.'/booking.php';
require_once __DIR__.'/actions.php';
