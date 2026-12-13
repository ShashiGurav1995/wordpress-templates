<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['script','style','search-form','gallery','caption']);
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('plume',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('plume',get_theme_file_uri('market.js'),[],filemtime(get_theme_file_path('market.js')),true);
});
function pl_asset($file){ return esc_url(get_theme_file_uri('assets/'.$file)); }
function pl_link($slug=''){ return esc_url(tp_url($slug)); }
function pl_arg($k){return isset($_GET[$k]) && is_string($_GET[$k]) ? sanitize_text_field(wp_unslash($_GET[$k])):'';}
function pl_img($id){
    if(has_post_thumbnail($id)) return esc_url(get_the_post_thumbnail_url($id,'large'));
    $sample=(int)tp_meta($id,'sample');
    return pl_asset($sample ? $sample.'.webp':'mark.svg');
}
function pl_info(){
    if(!function_exists('tp_types')) return [];
    $title='Verified home tutor marketplace in London';
    $desc='Compare home tutor prices, read family reviews and book one-to-one lessons with verified tutors in London.';
    if(is_singular('tp_tutor')){
        $id=get_queried_object_id();
        $title=get_the_title($id).' – '.tp_meta($id,'subject').' home tutor in '.tp_meta($id,'area');
        $desc='Book '.get_the_title($id).' for £'.tp_meta($id,'price').' per hour. '.wp_trim_words(get_post_field('post_content',$id),18);
    }elseif(is_page()){
        [$title,$desc]=match(get_post_field('post_name',get_queried_object_id())){
            'booking'=>['Book a verified home tutor in London','Learn how tutor verification, lesson requests, payment and reviews work on Tutorplume.'],
            'tutor-prices'=>['Compare London home tutor prices','Compare hourly rates, subjects and experience for private home tutors in London.'],
            'tutor-reviews'=>['Home tutor reviews in London','Read lesson reviews from families and compare verified private tutors in London.'],
            default=>[get_the_title(),get_bloginfo('description')]
        };
    }elseif(!is_front_page()) return [];
    return [$title,$desc];
}
add_filter('pre_get_document_title',function($v){$i=pl_info();return $i?esc_html($i[0].' | Tutorplume'):$v;});
add_filter('wp_robots',function($rules){
    if(is_page(['account','join','login','saved']) || pl_arg('subject') || pl_arg('area') || pl_arg('q') || (is_singular('tp_tutor') && tp_meta(get_queried_object_id(),'sample'))) $rules['noindex']=true;
    return $rules;
});
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.pl_asset('mark.svg').'">';
    $i=pl_info();
    if(!$i) return;
    echo '<meta name="description" content="'.esc_attr($i[1]).'">';
    if(is_singular('tp_tutor') && !tp_meta(get_queried_object_id(),'sample')){
        $id=get_queried_object_id();
        $schema=['@context'=>'https://schema.org','@type'=>'Service','name'=>$i[0],'description'=>$i[1],'url'=>get_permalink(),'areaServed'=>tp_meta($id,'area').', London','provider'=>['@type'=>'Person','name'=>get_the_title()],'offers'=>['@type'=>'Offer','priceCurrency'=>'GBP','price'=>tp_meta($id,'price'),'description'=>'One-hour home lesson']];
        [$rating,$count]=tp_score($id);
        if($count) $schema['aggregateRating']=['@type'=>'AggregateRating','ratingValue'=>$rating,'reviewCount'=>$count];
        echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_HEX_TAG).'</script>';
    }
});
add_action('template_redirect',function(){
    if(!function_exists('tp_types')) return;
    if(is_page('account') && !is_user_logged_in()) tp_go(tp_url('login'));
    if(is_page(['join','login']) && is_user_logged_in()) tp_go(tp_url('account'));
    if(is_page(['join','login','account']) || is_singular('tp_tutor')) nocache_headers();
});
require __DIR__.'/icons.php';
require __DIR__.'/ui.php';
