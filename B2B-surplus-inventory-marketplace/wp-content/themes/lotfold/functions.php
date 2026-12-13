<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('lotfold',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('lotfold',get_theme_file_uri('market.js'),[],filemtime(__DIR__.'/market.js'),true);
    wp_dequeue_style('global-styles');
});
if(!defined('LF_PAGES')) return;

require_once __DIR__.'/components.php';
add_filter('pre_get_document_title',function($title){
    if(is_front_page())return 'Lotfold | B2B Surplus Inventory Marketplace';
    if(is_page('sellers') && lf_seller(absint(lf_get('seller'))) && absint(lf_get('seller')))return lf_company(absint(lf_get('seller'))).' | Wholesale lots & reviews | Lotfold';
    if(is_page(['booking','pricing','compare','reviews']))return get_the_title().' | B2B Surplus Inventory Marketplace | Lotfold';
    return $title;
});
add_action('wp_head',function(){
    $descriptions=[
        'pricing'=>'Compare wholesale unit prices, retail discounts and full lot costs for surplus inventory.',
        'reviews'=>'Read buyer reviews of independent wholesale surplus sellers and explore their available inventory.',
        'booking'=>'Learn how to reserve wholesale lots, confirm availability and arrange collection with a seller.',
        'compare'=>'Compare B2B surplus lots by condition, price per unit, location and seller rating.',
    ];
    $text=$descriptions[get_post_field('post_name',get_queried_object_id())] ?? 'Find and reserve bulk surplus inventory from independent sellers. Browse electronics, clothing, home goods and more on Lotfold.';
    if(is_singular('lf_lot')){
        $p=get_queried_object();
        $text=wp_trim_words($p->post_content,30);
        $data=['@context'=>'https://schema.org','@type'=>'Product','name'=>$p->post_title,'description'=>$text,'image'=>lf_image($p->ID),
            'offers'=>['@type'=>'Offer','url'=>get_permalink(),'priceCurrency'=>'USD','price'=>round((float)lf_meta($p->ID,'price')*(int)lf_meta($p->ID,'units'),2),
            'availability'=>'https://schema.org/'.(lf_available($p->ID)?'InStock':'OutOfStock'),'seller'=>['@type'=>'Organization','name'=>lf_company($p->post_author)]]];
        if(!lf_meta($p->ID,'sample')) echo '<script type="application/ld+json">'.wp_json_encode($data, JSON_HEX_TAG).'</script>';
    }
    echo '<meta name="description" content="'.esc_attr($text).'">';
});
add_filter('get_canonical_url',function($url){
    $seller=absint(lf_get('seller'));
    if(is_page('sellers') && $seller && lf_seller($seller))return lf_url('sellers',['seller'=>$seller]);
    return $url;
});
add_filter('wp_robots',function($rules){
    if(is_page(['account','saved','sign-up','log-in','sell']) || lf_meta(get_queried_object_id(),'sample')){
        $rules['noindex']=true;
    }
    return $rules;
});
add_action('template_redirect',function(){
    if(is_page('account') && !is_user_logged_in()) lf_redirect(lf_url('log-in'));
    if(is_page(['log-in','sign-up']) && is_user_logged_in()) lf_redirect(lf_url('account'));
    if(is_page(['account','sell','log-in','sign-up']) || is_singular('lf_lot'))nocache_headers();
});
