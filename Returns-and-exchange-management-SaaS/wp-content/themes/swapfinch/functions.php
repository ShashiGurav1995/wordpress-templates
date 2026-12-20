<?php
defined('ABSPATH') || exit;
add_theme_support('title-tag');
add_theme_support('html5',['script','style']);
add_filter('show_admin_bar','__return_false');
function finch_page() {
    return is_front_page() ? 'home' : (is_page()?get_post_field('post_name',get_queried_object_id()):'');
}
function finch_url($slug='') {
    return esc_url($slug && get_page_by_path($slug)?get_permalink(get_page_by_path($slug)):home_url('/'.$slug.($slug?'/':'')));
}
function finch_asset($name) {
    return esc_url(get_theme_file_uri('assets/'.$name));
}
function finch_brand() {
    return '<a class="brand" href="'.finch_url().'"><img src="'.finch_asset('finch.svg').'" width="43" height="43" alt="">Swapfinch</a>';
}
function finch_icon($key) {
    $paths = [
      'arrow'=>'M4 12h16m-7-7 7 7-7 7',
      'up'=>'M5 19 19 5M6 5h13v13',
      'return'=>'M3 9h11a6 6 0 0 1 0 12H9M9 3 3 9l6 6',
      'exchange'=>'M2 7h19l-5-5M22 17H3l5 5',
      'check'=>'m4 12 5 5L20 6',
      'play'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M10 8l6 4-6 4Z',
      'box'=>'m12 2 10 5v10l-10 5-10-5V7Zm0 10 10-5M12 12 2 7m10 5v10M7 5l10 5',
      'clock'=>'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0M12 6v6l4 2'
    ];
    return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$paths[$key].'"/></svg>';
}
function finch_cta($class='') {
    $logged=is_user_logged_in();
    return '<a class="btn '.$class.'" href="'.finch_url($logged?'dashboard':'signup').'">'.($logged?'Open dashboard':'Get started free').finch_icon($class==='black'?'up':'arrow').'</a>';
}
add_action('template_redirect',function(){
    $page=finch_page();
    if (in_array($page,['signup','login','dashboard'])) {
        nocache_headers();
        header('Referrer-Policy: same-origin');
        if (($page==='dashboard')!==is_user_logged_in()) {
            wp_safe_redirect(finch_url(is_user_logged_in()?'dashboard':'login'));
            exit;
        }
    }
    if (is_front_page()) remove_action('wp_head','rel_canonical');
});
add_filter('pre_get_document_title',function($title){
    $titles=['home'=>'Returns and Exchange Management Software for Small Businesses','pricing'=>'Returns Software Pricing','compare'=>'Swapfinch vs. Spreadsheets for Returns Management','demo'=>'Returns and Exchanges Demo','signup'=>'Create a Workspace','login'=>'Log In','dashboard'=>'Returns Dashboard'];
    return isset($titles[finch_page()])?$titles[finch_page()].' | Swapfinch':$title;
});
add_filter('wp_robots',function($robots){
    if(in_array(finch_page(),['dashboard','signup','login']))$robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    $meta=['home'=>'Manage returns and exchanges in one workspace for your small business. Review requests, track replacements and catch delayed orders with Swapfinch.',
     'pricing'=>'Compare Swapfinch Free and Growth subscriptions for your ecommerce returns team. Start with three seats and unlimited manual requests.',
     'compare'=>'Compare Swapfinch with manual spreadsheet tracking for ecommerce returns, exchange approvals, customer records and overdue alerts.',
     'demo'=>'Explore an interactive returns dashboard with sample orders. Log a return, approve an exchange and follow it through completion.'];
    if(isset($meta[finch_page()]))echo '<meta name="description" content="'.esc_attr($meta[finch_page()]).'">';
    echo '<link rel="icon" href="'.finch_asset('finch.svg').'">';
    echo '<link rel="preload" as="font" crossorigin href="'.finch_asset('plus-jakarta-sans.woff2').'">';
    if(is_front_page()){
        echo '<link rel="canonical" href="'.finch_url().'"><link rel="preload" as="image" href="'.finch_asset('parcel.webp').'">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Swapfinch','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','url'=>home_url('/'),'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD']]).'</script>';
    }
});
add_action('wp_enqueue_scripts',function(){
    wp_dequeue_style('global-styles');
    wp_enqueue_style('swapfinch',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('finch',finch_asset('site.js'),[],filemtime(get_theme_file_path('assets/site.js')),true);
    if(!in_array(finch_page(),['dashboard','home','demo']))return;
    wp_enqueue_style('finch-app',finch_asset('app.css'),['swapfinch'],filemtime(get_theme_file_path('assets/app.css')));
    wp_enqueue_script('finch-app',finch_asset('app.js'),['finch'],filemtime(get_theme_file_path('assets/app.js')),true);
    $config=['page'=>finch_page(),'signup'=>finch_url(is_user_logged_in()?'dashboard':'signup'),'mark'=>finch_asset('finch.svg')];
    if(finch_page()==='dashboard' && function_exists('swf_current')){
        $space=swf_current();
        if(!$space && current_user_can('manage_options'))$space=swf_new_space(get_current_user_id(),'My store');
        $config+=['state'=>$space?swf_public_state($space):null,'api'=>rest_url('swapfinch/v1/workspace'),'nonce'=>wp_create_nonce('wp_rest')];
    }
    wp_add_inline_script('finch-app','window.finch='.wp_json_encode($config,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
});
