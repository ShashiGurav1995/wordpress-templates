<?php
defined('ABSPATH') || exit;
require __DIR__.'/icons.php';
require __DIR__.'/catalog.php';
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['style','script']);
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('bowfolk',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('bowfolk',get_template_directory_uri().'/market.js',[],filemtime(__DIR__.'/market.js'),true);
    wp_dequeue_style('wp-block-library');
});
function bow_desc(){
    if(is_singular(['bf_gift','bf_supplier'])) return wp_trim_words(wp_strip_all_tags(get_queried_object()->post_content),28);
    if(is_page('reviews')) return 'Read corporate gifting reviews from buyers and compare supplier ratings before booking.';
    if(is_page('suppliers')) return 'Explore independent corporate gift suppliers, their branding options, customer ratings and minimum orders.';
    return 'Find corporate gift suppliers on Bowfolk. Compare bulk gift pricing, minimum orders and reviews, request a quote and book gifts for clients and employees.';
}
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.esc_url(get_template_directory_uri().'/assets/bow.svg').'"><meta name="description" content="'.esc_attr(bow_desc()).'">';
    if(is_singular('bf_gift') && function_exists('bf_meta')){
        $id=get_queried_object_id();
        $schema=['@context'=>'https://schema.org','@type'=>'Product','name'=>get_the_title(),'image'=>bf_photo($id),'description'=>bow_desc(),
        'offers'=>['@type'=>'Offer','url'=>get_permalink(),'priceCurrency'=>'USD','price'=>bf_meta($id,'price'),
        'eligibleQuantity'=>['@type'=>'QuantitativeValue','minValue'=>bf_meta($id,'minimum')],
        'seller'=>['@type'=>'Organization','name'=>get_the_title((int)bf_meta($id,'shop'))]]];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});
add_filter('wp_robots',function($robots){
    if(is_page(['account','join','login','list-a-gift','saved']) || is_page('compare') && isset($_GET['items']) || bf_theme_search()) $robots['noindex']=true;
    return $robots;
});
function bf_theme_search(){return is_page('gifts') && !empty($_GET);}
// Avoid speculative requests for account, search and booking views.
add_filter('wp_speculation_rules_configuration','__return_null');
function bow_sell_url(){
    if(bf_seller()) return bow_link('list-a-gift');
    if(is_user_logged_in()) return bow_link('how-it-works').'#selling';
    return bow_link('join',['role'=>'seller']);
}
function bow_link($slug,$args=[]){return esc_url(bf_url($slug,$args));}
function bow_form($mode,$args=[]){
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="stack" '.($mode==='listing'?'enctype="multipart/form-data"':'').'>';
    foreach(['action'=>'bowfolk','mode'=>$mode]+$args as $key=>$value) echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr($value).'">';
    wp_nonce_field('bf_'.$mode);
}
function bow_rating($shop){
    $rating=bf_rating($shop);
    return $rating ? '<span class="rating">'.bow_icon('star',15).' '.$rating.' <small>('.count(bf_reviews($shop)).')</small></span>' : '<small>New supplier</small>';
}
