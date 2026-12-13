<?php
/**
 * Plugin Name: Batchfolk Market
 * Description: Independent maker profiles, product listings, pickup requests and moderated reviews.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

function bf_types() {
    foreach (['bf_maker'=>['Makers','Maker','maker','store'], 'bf_food'=>['Foods','Food','food','carrot'], 'bf_order'=>['Pickup requests','Request',false,'email']] as $type=>$data) {
        [$plural,$one,$slug,$icon] = $data;
        register_post_type($type, [
            'labels'=>['name'=>$plural,'singular_name'=>$one,'add_new_item'=>"Add $one",'edit_item'=>"Edit $one"],
            'public'=>(bool)$slug,'show_ui'=>true,'menu_icon'=>'dashicons-'.$icon,
            'rewrite'=>$slug ? ['slug'=>$slug] : false,
            'supports'=>$slug ? ['title','editor','thumbnail','author'] : ['title'],
            'capabilities'=>['edit_posts'=>'manage_options','create_posts'=>$slug?'manage_options':'do_not_allow'],
            'map_meta_cap'=>true,
        ]);
    }
}
add_action('init','bf_types');

function bf_categories() {
    return ['Bakery','Jams & Spreads','Cheese','Chocolate','Honey','Oils & Vinegars','Snacks & Nuts','Coffee & Tea'];
}
function bf_meta($id,$key) { return get_post_meta($id,'_bf_'.$key,true); }
function bf_store($id,$values) {
    foreach ($values as $key=>$value) update_post_meta($id,'_bf_'.$key,wp_slash($value));
}
function bf_live($id,$type='bf_food') {
    return $id && get_post_type($id)===$type && get_post_status($id)==='publish'
        && ($type!=='bf_food' || bf_live((int)bf_meta($id,'maker'),'bf_maker'));
}
function bf_posts($type='bf_food',$args=[]) {
    $items=get_posts($args+['post_type'=>$type,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'DESC']);
    return $type==='bf_food' && !isset($args['post_status']) ? array_values(array_filter($items,fn($p)=>bf_live($p->ID))) : $items;
}
function bf_rating($id) {
    $stars=array_map(fn($c)=>(int)get_comment_meta($c->comment_ID,'bf_stars',true),bf_reviews($id));
    return $stars ? round(array_sum($stars)/count($stars),1) : 0;
}
function bf_reviews($id) {
    return get_comments(['post_id'=>$id,'status'=>'approve','meta_key'=>'bf_stars']);
}
function bf_activate() {
    add_role('bf_buyer','Buyer',['read'=>true]);
    add_role('bf_seller','Maker',['read'=>true]);
    bf_types();
    foreach (['shop'=>'Shop the market','makers'=>'Our makers','account'=>'My account','saved'=>'Saved foods','bag'=>'Your bag','compare'=>'Compare prices & reviews','our-story'=>'Our story'] as $slug=>$title) {
        if (!get_page_by_path($slug)) wp_insert_post(['post_title'=>$title,'post_name'=>$slug,'post_status'=>'publish','post_type'=>'page','comment_status'=>'closed']);
    }
    flush_rewrite_rules();
}
register_activation_hook(__FILE__,'bf_activate');
add_action('template_redirect',function(){
    if (is_singular('bf_food') && !bf_live(get_queried_object_id()) && !current_user_can('manage_options')) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
});
add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
require_once __DIR__.'/actions.php';
require_once __DIR__.'/moderation.php';
