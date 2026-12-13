<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','gallery','caption']);
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('rovebolt',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('rovebolt',get_theme_file_uri('rent.js'),[],filemtime(get_theme_file_path('rent.js')),true);
});
function rv_asset($file){return esc_url(get_theme_file_uri('assets/'.$file));}
function rv_link($slug=''){return esc_url(rb_url($slug));}
function rv_arg($key){return is_string($_GET[$key]??null)?sanitize_text_field(wp_unslash($_GET[$key])):'';}
function rv_img($id){
    if(has_post_thumbnail($id)) return esc_url(get_the_post_thumbnail_url($id,'large'));
    return rv_asset(get_post_type($id)==='rb_gear' && rb_meta($id,'sample')?(int)rb_meta($id,'sample').'.webp':'bolt.svg');
}
function rv_info(){
    if(!function_exists('rb_types')) return [];
    $id=get_queried_object_id();
    if(is_front_page()) return ['Sports equipment rental marketplace in Denver','Rent local mountain bikes, tents, water sports equipment, skis and more. Compare daily rates and request pickup dates near Denver.'];
    if(is_singular('rb_gear')) return [get_the_title($id).' rental in '.rb_meta($id,'area').' · $'.rb_meta($id,'price').' per day',wp_trim_words(get_post_field('post_content',$id),25)];
    if(is_singular('rb_shop')) return [get_the_title($id).' | Sports gear owner',wp_trim_words(get_post_field('post_content',$id),25)];
    if(is_page()) return match(get_post_field('post_name',$id)){
        'booking'=>['Book sports equipment rentals in Denver','Find gear, choose dates, contact an owner and arrange a local pickup and return.'],
        'rental-prices'=>['Compare sports equipment rental prices near Denver','Compare daily rates, pickup locations and rental gear condition across the Denver area.'],
        'rental-reviews'=>['Sports equipment rental reviews in Denver','Read reviews after completed rentals and find local gear owners.'],
        default=>[get_the_title($id),'Rovebolt sports equipment rental marketplace']
    };
    return [];
}
add_filter('pre_get_document_title',function($old){$s=rv_info();return $s?esc_html($s[0].' | Rovebolt'):$old;});
add_filter('wp_robots',function($r){
    if(is_page(['join','account','login','saved']) || (is_front_page() && !empty($_GET)) || (is_singular(['rb_shop','rb_gear']) && rb_meta(get_queried_object_id(),'sample'))) $r['noindex']=true;
    return $r;
});
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.rv_asset('bolt.svg').'">';
    $info=rv_info();
    if(!$info) return;
    echo '<meta name="description" content="'.esc_attr($info[1]).'">';
    $id=get_queried_object_id();
    if(is_singular('rb_gear') && !rb_meta($id,'sample')){
        $schema=['@context'=>'https://schema.org','@type'=>'Product','image'=>rv_img($id),'name'=>get_the_title($id),'description'=>$info[1],
        'offers'=>['@type'=>'Offer','url'=>get_permalink($id),'businessFunction'=>'http://purl.org/goodrelations/v1#LeaseOut','priceCurrency'=>'USD','price'=>rb_meta($id,'price'),'description'=>'Daily rental']];
        [$rating,$count]=rb_score($id);
        if($count) $schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});
add_action('template_redirect',function(){
    if(!function_exists('rb_types')) return;
    if(is_page('account') && !is_user_logged_in()) rb_go(rb_url('login'));
    if(is_page(['join','login']) && is_user_logged_in()) rb_go(rb_url('account'));
    if(is_page(['join','login','account']) || is_front_page() || is_singular('rb_gear')) nocache_headers();
});
require __DIR__.'/icons.php';
require __DIR__.'/ui.php';
