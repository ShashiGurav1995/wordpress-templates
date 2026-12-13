<?php
/**
 * Plugin Name: Rovefold Market
 * Description: Independent seller profiles, moderated resale listings, conversations, reservations and verified reviews.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;

const RF_PAGES = [
    'shop'=>'Shop resale fashion','sellers'=>'Independent sellers','account'=>'Your account',
    'inbox'=>'Messages','saved'=>'Saved pieces','sell'=>'Sell a piece','join'=>'Create an account',
    'login'=>'Log in','pricing'=>'Resale pricing and fees','reviews'=>'Seller reviews',
    'booking'=>'Booking a reservation','compare'=>'Compare resale pieces',
];
const RF_CATEGORIES = ['Outerwear','Tops','Denim','Dresses','Bottoms','Bags','Shoes','Accessories'];
const RF_FITS = ['Women','Men','Unisex'];
const RF_WEAR = ['Like new','Excellent','Very good','Good','Fair'];

function rf_register() {
    foreach (['piece'=>'Listings','closet'=>'Seller profiles','rating'=>'Seller reviews','thread'=>'Reservations'] as $slug=>$name) {
        $public = in_array($slug,['piece','closet']);
        register_post_type('rf_'.$slug, [
            'label'=>$name, 'public'=>$public, 'show_ui'=>true,
            'show_in_menu'=>'rovefold', 'show_in_rest'=>false, 'rewrite'=>$public ? ['slug'=>$slug] : false,
            'supports'=>['title','editor','thumbnail'], 'capabilities'=>array_fill_keys(
                ['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts',
                'read_private_posts','delete_posts','delete_private_posts','delete_published_posts',
                'delete_others_posts','edit_private_posts','edit_published_posts','create_posts'],'manage_options'
            ), 'map_meta_cap'=>false
        ]);
    }
}
add_action('init','rf_register');
register_activation_hook(__FILE__,function() {
    add_role('rf_buyer','Buyer',['read'=>true]);
    add_role('rf_seller','Seller',['read'=>true]);
    rf_register();
    foreach (RF_PAGES as $slug=>$title) {
        $page = get_page_by_path($slug);
        if (!$page) {
            $id = wp_insert_post(['post_type'=>'page','post_name'=>$slug,'post_title'=>$title,'post_status'=>'publish']);
        } else $id = $page->ID;
        update_option('rf_page_'.$slug,$id);
    }
    flush_rewrite_rules();
});
add_filter('show_admin_bar',function($show){return current_user_can('manage_options') && $show;});
function rf_url($page='', $args=[]) {
    $url = $page ? get_permalink(get_option('rf_page_'.$page)) : home_url('/');
    return $args ? add_query_arg($args,$url) : $url;
}
function rf_meta($id,$key) {return get_post_meta($id,'_rf_'.$key,true);}
function rf_set($id,$key,$value) {update_post_meta($id,'_rf_'.$key,wp_slash($value));}
function rf_posts($type,$args=[]) {
    return get_posts($args+['post_type'=>'rf_'.$type,'numberposts'=>-1,'post_status'=>'publish','orderby'=>'ID','order'=>'DESC']);
}
function rf_insert($type,$title,$body,$meta,$status='pending',$user=0) {
    $id=wp_insert_post(wp_slash(['post_type'=>'rf_'.$type,'post_title'=>$title,'post_content'=>$body,
        'post_author'=>$user ?: get_current_user_id(), 'post_status'=>$status]),true);
    if (is_wp_error($id)) rf_error($id->get_error_message());
    foreach ($meta as $key=>$value) rf_set($id,$key,$value);
    return $id;
}
function rf_my_closet() {
    return (int)get_user_meta(get_current_user_id(),'_rf_closet',true);
}
function rf_available($id) {
    return get_post_type($id)==='rf_piece' && get_post_status($id)==='publish' &&
        get_post_status((int)rf_meta($id,'closet'))==='publish' && !rf_meta($id,'hold');
}
function rf_catalog() {
    return array_values(array_filter(rf_posts('piece'),fn($p)=>rf_available($p->ID)));
}
function rf_reviews($closet=0) {
    return rf_posts('rating',$closet ? ['meta_key'=>'_rf_closet','meta_value'=>$closet] : []);
}
function rf_rating($closet) {
    $reviews=rf_reviews($closet);
    if (!$reviews) return 'New seller';
    return '★ '.number_format(array_sum(array_map(fn($r)=>(int)rf_meta($r->ID,'stars'),$reviews))/count($reviews),1).' ('.count($reviews).')';
}
function rf_photo($id) {
    $file=rf_meta($id,'demo');
    return $file ? get_theme_file_uri('assets/'.$file) : get_the_post_thumbnail_url($id,'large');
}
function rf_error($message) {
    wp_die(esc_html($message),'Rovefold',['back_link'=>true,'response'=>400]);
}
function rf_go($url,$notice='') {
    wp_safe_redirect($notice ? add_query_arg('notice',$notice,$url) : $url,303);
    exit;
}
function rf_input($key,$default='') {
    $val=$_POST[$key] ?? $default;
    return is_string($val) ? trim(sanitize_textarea_field(wp_unslash($val))) : '';
}
function rf_required($key,$max=1500) {
    $value=rf_input($key);
    if ($value==='' || strlen($value)>$max) rf_error('Check the length of the '.$key.' field.');
    return $value;
}
function rf_choice($key,$options) {
    $value=rf_input($key);
    if (!in_array($value,$options,true)) rf_error('Select a valid '.$key.'.');
    return $value;
}
function rf_seller($uid) {
    $shop=rf_insert('closet',rf_required('store',70),rf_required('bio',600),['city'=>rf_required('city',70)],'pending',$uid);
    update_user_meta($uid,'_rf_closet',$shop);
    (new WP_User($uid))->add_role('rf_seller');
}
require_once __DIR__.'/actions.php';
require_once __DIR__.'/admin.php';
