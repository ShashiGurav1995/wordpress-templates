<?php
defined('ABSPATH') || exit;

function rv_asset($name) {
    return esc_url(get_template_directory_uri().'/assets/'.$name);
}
function rv_icon($name, $size=18) {
    static $icons;
    $icons ??= json_decode(file_get_contents(__DIR__.'/assets/icons.json'), true);
    return '<svg class="icon i-'.esc_attr($name).'" width="'.(int)$size.'" height="'.(int)$size.'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true">'.($icons[$name] ?? '').'</svg>';
}
function rv_logo() {
    return '<a class="logo" href="'.esc_url(home_url('/')).'"><img width="38" height="38" src="'.rv_asset('mark.svg').'" alt="">Replyvale</a>';
}
function rv_url($path='', $args=[]) {
    return esc_url(add_query_arg($args, home_url('/'.($path ? $path.'/' : ''))));
}
function rv_cta($label='Get started free') {
    $signed=is_user_logged_in();
    return '<a class="btn" href="'.rv_url($signed?'workspace':'signup').'">'.($signed?'Open workspace':esc_html($label)).rv_icon('arrow-right',19).'</a>';
}
function rv_stars($n) {
    return '<span class="stars" aria-label="'.intval($n).' out of 5 stars">'.str_repeat(rv_icon('star',15),intval($n)).'<span>'.str_repeat(rv_icon('star',15),5-intval($n)).'</span></span>';
}
function rv_pages() {
    return [
        'pricing'=>['Pricing','Compare free and paid review response plans, seat limits and billing options for your business.'],
        'reviews'=>['Customer review response examples','Explore example replies to positive and negative reviews for restaurants, retail shops and service businesses.'],
        'compare'=>['Replyvale vs spreadsheets','Compare a shared review inbox with a spreadsheet for review assignments, alerts and approvals.'],
        'book-a-demo'=>['Book a demo','Request a personal walkthrough of the Replyvale review response management platform.'],
        'signup'=>['Create an account','Create a free review workspace.'],
        'login'=>['Log in','Sign in to Replyvale.'],
        'workspace'=>['Workspace','Your review response dashboard.']
    ];
}
add_action('after_switch_theme', function(){
    foreach(rv_pages() as $slug=>[$name]) {
        if(!get_page_by_path($slug)) wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$name]);
    }
});
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
    add_theme_support('post-thumbnails');
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('replyvale',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('replyvale',rv_asset('site.js'),[],filemtime(__DIR__.'/assets/site.js'),true);
    if(is_page(['workspace','login','signup'])) {
        wp_enqueue_style('replyvale-app',rv_asset('app.css'),['replyvale'],filemtime(__DIR__.'/assets/app.css'));
    }
});
add_filter('pre_get_document_title',function($title){
    if(is_front_page()) return 'Review Response Management Platform for Small Teams | Replyvale';
    if(is_page() && isset(rv_pages()[get_post_field('post_name')])) return rv_pages()[get_post_field('post_name')][0].' | Replyvale';
    return $title;
});
add_action('wp_head',function(){
    $desc=rv_pages()[get_post_field('post_name')][1]??'Replyvale is a review response management platform for small businesses. Collect reviews, assign replies and approve drafts in one shared inbox.';
    echo '<link rel="icon" href="'.rv_asset('mark.svg').'"><meta name="description" content="'.esc_attr($desc).'"><meta property="og:image" content="'.rv_asset('og.webp').'"><meta property="og:title" content="'.esc_attr(wp_get_document_title()).'">';
    if(is_front_page()){
        echo '<link rel="canonical" href="'.rv_url().'"><link rel="preload" href="'.rv_asset('valley.webp').'" as="image">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','name'=>'Replyvale','description'=>$desc,'url'=>home_url('/'),'offers'=>['@type'=>'Offer','price'=>0,'priceCurrency'=>'USD']]).'</script>';
    }
    if(is_page(['workspace','signup','login'])) echo '<meta name="robots" content="noindex,nofollow"><meta name="referrer" content="same-origin">';
});
add_filter('show_admin_bar',function($show){return is_admin() && $show;});

function rv_error(){
    if(!empty($GLOBALS['vale_error'])) echo '<p class="notice error" role="alert">'.esc_html($GLOBALS['vale_error']).'</p>';
}