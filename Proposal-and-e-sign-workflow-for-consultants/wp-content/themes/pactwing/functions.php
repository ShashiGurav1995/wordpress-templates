<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5',['style','script']);
});
add_filter('show_admin_bar','__return_false');
function wing_asset($name){
    return esc_url(get_template_directory_uri().'/assets/'.$name);
}
function wing_icon($name){
    static $icons;
    $icons ??= json_decode(file_get_contents(__DIR__.'/assets/icons.json'),true);
    return '<svg class="ico" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'.($icons[$name]??'').'</svg>';
}
function wing_brand(){
    return '<a class="brand" href="'.esc_url(home_url('/')).'"><img alt="" src="'.wing_asset('mark.svg').'">Pactwing</a>';
}
function wing_href($slug='',$params=[]){
    return esc_url(function_exists('pw_url') ? pw_url($slug,$params) : home_url('/'.$slug));
}
function wing_cta($text='Get started free'){
    $in=is_user_logged_in();
    return '<a class="btn" href="'.wing_href($in?'workspace':'signup').'">'.($in?'Open workspace':esc_html($text)).wing_icon('arrow-right').'</a>';
}
function wing_meta(){
    if(is_front_page())return ['Proposal and e-sign workflow for consultants','Create consulting proposals, share private signing links and track client approvals in a shared Pactwing workspace.'];
    if(is_page('pricing'))return ['Proposal software pricing for consultants','Compare monthly Pactwing plans, team seats and proposal limits for independent consultants and agencies.'];
    if(is_page('compare'))return ['Pactwing vs PDF and email proposals','Compare manual PDF proposals with an online proposal and electronic signature workflow for consulting teams.'];
    return [wp_strip_all_tags(get_the_title()),''];
}
add_filter('pre_get_document_title',fn()=>wing_meta()[0].' | Pactwing');
add_action('wp_head',function(){
    [$title,$description]=wing_meta();
    echo '<link rel="icon" href="'.wing_asset('mark.svg').'">';
    if(!$description) return;
    echo '<meta name="description" content="'.esc_attr($description).'"><meta property="og:title" content="'.esc_attr($title).' | Pactwing"><meta property="og:description" content="'.esc_attr($description).'">';
    if(is_front_page()){
        echo '<link rel="canonical" href="'.wing_href().'"><link rel="preload" href="'.wing_asset('sky.webp').'" as="image">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Pactwing','description'=>$description,'applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','url'=>home_url('/'),'offers'=>['@type'=>'Offer','price'=>0,'priceCurrency'=>'USD']],JSON_HEX_TAG).'</script>';
    }
});
add_action('wp_enqueue_scripts',function(){
    wp_enqueue_style('pactwing',get_stylesheet_uri(),[],filemtime(__DIR__.'/style.css'));
    wp_enqueue_script('pactwing',get_template_directory_uri().'/assets/site.js',[],filemtime(__DIR__.'/assets/site.js'),true);
});
function wing_form($action,$doc=null,$class=''){
    echo '<form method="post" class="'.esc_attr($class).'"><input type="hidden" name="pw_action" value="'.esc_attr($action).'">';
    echo '<input type="hidden" name="pw_nonce" value="'.esc_attr(wp_create_nonce('pw_'.$action)).'">';
    if(is_page('workspace')) echo '<input type="hidden" name="current_space" value="'.pw_space().'">';
    if($doc) echo '<input type="hidden" name="doc" value="'.(int)$doc->id.'"><input type="hidden" name="version" value="'.(int)$doc->version.'">';
}
function wing_notice(){
    $key=pw_query('notice');
    if(!preg_match('/^[a-zA-Z0-9]{24}$/',$key)) return;
    $message=get_transient('pw_note_'.$key);
    if($message){
        delete_transient('pw_note_'.$key);
        echo '<p role="status" class="notice">'.esc_html($message).'</p>';
    }
}
function wing_copy($url){
    echo '<div class="copy"><input aria-label="Private link" readonly value="'.esc_attr($url).'"><button type="button" class="btn small" data-copy>'.wing_icon('copy').'Copy link</button></div>';
}
