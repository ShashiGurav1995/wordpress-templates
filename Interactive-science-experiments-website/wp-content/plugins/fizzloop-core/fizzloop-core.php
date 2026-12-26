<?php
/*
Plugin Name: Fizzloop Core
Description: Interactive science courses, experiments, quizzes, accounts, progress and optional Stripe access for Fizzloop.
Version: 1.0.0
Requires PHP: 8.1
License: GPL-2.0-or-later
*/
defined('ABSPATH') || exit;

function fz_pages(){
    return ['experiments'=>'Experiments','courses'=>'Courses','teachers'=>'For teachers','pricing'=>'Pricing',
        'compare'=>'Compare plans','join'=>'Get started','login'=>'Log in','dashboard'=>'My lab'];
}
function fz_models(){
    return ['volcano'=>'Fizzing volcano','circuit'=>'Simple circuit','orbit'=>'Circular orbit','prism'=>'Light spectrum','launch'=>'Projectile motion','swing'=>'Pendulum'];
}
function fz_url($slug='',$args=[]){
    $page=$slug?get_page_by_path($slug):null;
    return add_query_arg($args,$page?get_permalink($page):home_url('/'));
}
function fz_labs(){
    return get_posts(['post_type'=>'fz_lab','post_status'=>'publish','numberposts'=>-1,'orderby'=>['menu_order'=>'ASC','ID'=>'ASC']]);
}
function fz_get($id){
    $p=$id?get_post(absint($id)):null;
    return $p && $p->post_type==='fz_lab' && $p->post_status==='publish'?$p:null;
}
function fz_data($id){
    $meta=get_post_meta($id,'_fz_lab',true);
    $defaults=['model'=>'volcano','subject'=>'Chemistry','path'=>'Matter and light','level'=>'Beginner','minutes'=>5,'prompt'=>'','concept'=>''];
    foreach(['','plus_'] as $prefix){
        foreach(['question','a','b','c','correct','hint'] as $key) $defaults[$prefix.$key]=$key==='correct'?'a':'';
    }
    return (is_array($meta)?$meta:[])+$defaults;
}
function fz_register(){
    register_post_type('fz_lab',[
        'labels'=>['name'=>'Science labs','singular_name'=>'Experiment','add_new_item'=>'Add experiment','edit_item'=>'Edit experiment'],
        'public'=>true,'rewrite'=>['slug'=>'experiment','with_front'=>false],'menu_icon'=>'dashicons-welcome-learn-more',
        'supports'=>['title','editor','thumbnail','page-attributes'],'capability_type'=>['fz_lab','fz_labs'],'map_meta_cap'=>true
    ]);
}
add_action('init','fz_register');
function fz_install(){
    fz_register();
    $caps=['read'=>true,'edit_fz_labs'=>true,'edit_published_fz_labs'=>true];
    add_role('fz_teacher','Science instructor',$caps);
    $admin=get_role('administrator');
    foreach(array_merge(array_keys($caps),['edit_others_fz_labs','publish_fz_labs','read_private_fz_labs','edit_private_fz_labs','delete_fz_labs','delete_others_fz_labs','delete_private_fz_labs','delete_published_fz_labs']) as $cap) $admin->add_cap($cap);
    foreach(fz_pages() as $slug=>$title){
        if(!get_page_by_path($slug)) wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_type'=>'page','post_status'=>'publish','comment_status'=>'closed']);
    }
    if(!get_option('fz_seeded') && !fz_labs()){
        require __DIR__.'/sample.php';
        update_option('fz_seeded',true);
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__,'fz_install');
require_once __DIR__.'/admin.php';
require_once __DIR__.'/payments.php';
require_once __DIR__.'/learn.php';
