<?php
defined('ABSPATH') || exit;
add_theme_support('title-tag');
add_theme_support('html5',['script','style']);
add_filter('show_admin_bar','__return_false');
function grove_page() {
    return is_front_page() ? 'home' : (is_page() ? get_post_field('post_name',get_queried_object_id()) : '');
}
function grove_link($slug='') {
    return esc_url($slug && get_page_by_path($slug) ? get_permalink(get_page_by_path($slug)) : home_url('/'.$slug.($slug?'/':'')));
}
function grove_logo() {
    return '<a class="brand" href="'.grove_link().'"><img alt="" width="40" height="40" src="'.esc_url(get_theme_file_uri('assets/mark.svg')).'">Floatgrove</a>';
}
add_action('template_redirect',function(){
    $page = grove_page();
    if (in_array($page,['signup','login','dashboard'])) {
        nocache_headers();
        header('Referrer-Policy: same-origin');
        if ($page==='dashboard' && !is_user_logged_in()) {
            wp_safe_redirect(grove_link('login'));
            exit;
        }
        if ($page!=='dashboard' && is_user_logged_in()) {
            wp_safe_redirect(grove_link('dashboard'));
            exit;
        }
    }
    if ($page==='home') remove_action('wp_head','rel_canonical');
});
add_filter('pre_get_document_title', function($title){
    $pages = ['home'=>'Small Business Cash Flow Dashboard','pricing'=>'Cash Flow Dashboard Pricing',
        'compare'=>'Cash Flow Dashboard vs. Spreadsheets','demo'=>'Interactive Cash Flow Dashboard Demo',
        'signup'=>'Create your workspace','login'=>'Log in','dashboard'=>'Dashboard'];
    return isset($pages[grove_page()]) ? $pages[grove_page()].' | Floatgrove' : $title;
});
add_filter('wp_robots',function($robots){
    if (in_array(grove_page(),['dashboard','signup','login'])) $robots['noindex']=true;
    return $robots;
});
add_action('wp_head',function(){
    $meta = ['home'=>'Track income and expenses, forecast your cash balance and spot overdue invoices with Floatgrove, a small business cash flow dashboard.',
        'pricing'=>'Compare free and Growth plans for managing small business cash flow with your team.',
        'compare'=>'Compare spreadsheets with Floatgrove for tracking payments, sharing forecasts and monitoring overdue invoices.',
        'demo'=>'Try the Floatgrove dashboard with sample transactions, alerts and a 30-day cash flow forecast.'];
    if (isset($meta[grove_page()])) echo '<meta name="description" content="'.esc_attr($meta[grove_page()]).'">';
    echo '<link rel="icon" href="'.esc_url(get_theme_file_uri('assets/mark.svg')).'">';
    if (is_front_page()) {
        echo '<link rel="canonical" href="'.grove_link().'"><link rel="preload" as="image" href="'.esc_url(get_theme_file_uri('assets/valley.webp')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@type'=>'WebApplication','name'=>'Floatgrove','applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web','url'=>home_url('/'),'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD']]).'</script>';
    }
});
add_action('wp_enqueue_scripts',function(){
    wp_dequeue_style('global-styles');
    wp_enqueue_style('floatgrove',get_stylesheet_uri(),[],filemtime(get_stylesheet_directory().'/style.css'));
    wp_enqueue_script('grove',get_theme_file_uri('assets/site.js'),[],filemtime(get_theme_file_path('assets/site.js')),true);
    if (!in_array(grove_page(),['home','dashboard','demo'])) return;
    wp_enqueue_script('ledger',get_theme_file_uri('assets/ledger.js'),['grove'],filemtime(get_theme_file_path('assets/ledger.js')),true);
    $live = grove_page()==='dashboard';
    $data = ['page'=>grove_page(),'today'=>current_time('Y-m-d'),'signup'=>grove_link(is_user_logged_in()?'dashboard':'signup'),'mark'=>get_theme_file_uri('assets/mark.svg'),'demo'=>grove_link('demo')];
    if ($live && function_exists('fg_current')) {
        $space = fg_current();
        if (!$space && current_user_can('manage_options')) $space = fg_new_space(get_current_user_id(),get_bloginfo('name'));
        $data += ['state'=>$space ? fg_public_state($space) : null,'api'=>rest_url('floatgrove/v1/workspace'),'nonce'=>wp_create_nonce('wp_rest')];
    }
    wp_add_inline_script('ledger','window.grove = '.wp_json_encode($data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).';','before');
});
