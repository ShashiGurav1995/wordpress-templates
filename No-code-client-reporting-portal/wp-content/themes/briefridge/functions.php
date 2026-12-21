<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/portal.php';

function ridge_pages() {
    return [
        'demo'=>'Interactive demo', 'pricing'=>'Pricing', 'compare'=>'Client portal vs spreadsheets',
        'signup'=>'Create your workspace', 'login'=>'Log in', 'dashboard'=>'Dashboard', 'report'=>'Client report'
    ];
}
function ridge_page() {
    if (is_front_page()) return 'home';
    return is_page() ? get_post_field('post_name',get_queried_object_id()) : 'other';
}
function ridge_url($slug='') {
    $page = $slug ? get_page_by_path($slug) : null;
    return $page ? get_permalink($page) : home_url('/');
}
function ridge_asset($name) {
    return get_template_directory_uri().'/assets/'.$name;
}
function ridge_icon($name) {
    echo '<svg class="ico" aria-hidden="true"><use href="'.esc_url(ridge_asset('icons.svg').'#'.$name).'"/></svg>';
}
add_action('after_setup_theme',function(){
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
    add_theme_support('post-thumbnails');
});
add_action('after_switch_theme',function() {
    ridge_install();
    foreach (ridge_pages() as $slug=>$title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_title'=>$title,'post_type'=>'page','post_name'=>$slug,'post_status'=>'publish',
                'comment_status'=>'closed','post_author'=>get_current_user_id() ?: 1]);
        }
    }
    flush_rewrite_rules();
});
add_filter('show_admin_bar',fn($show)=>current_user_can('manage_options') && $show);
add_action('template_redirect',function(){
    $slug=ridge_page();
    if (in_array($slug,['report','login','signup','dashboard'],true)) {
        nocache_headers();
        header('Referrer-Policy: no-referrer');
        add_filter('wp_robots','wp_robots_no_robots');
    }
    if ($slug==='dashboard' && !is_user_logged_in()) {
        wp_safe_redirect(ridge_url('login')); exit;
    }
    if (is_user_logged_in() && in_array($slug,['login','signup'],true) && empty($_GET['invite'])) {
        wp_safe_redirect(ridge_url('dashboard')); exit;
    }
});
function ridge_seo() {
    return [
        'home'=>['No-Code Client Reporting Portal | Briefridge','Build branded client reports without code. Turn your key metrics into dashboards, publish updates and share one read-only link with each client.'],
        'demo'=>['Try the Client Reporting Dashboard | Briefridge','Explore an interactive client dashboard. Switch reports, compare date ranges and try a no-code report builder with sample data.'],
        'pricing'=>['No-Code Client Reporting Portal Pricing | Briefridge','Compare monthly and yearly reporting plans for small businesses and agencies. Start free with three reports and two team seats.'],
        'compare'=>['Client Reporting Portal vs Spreadsheets | Briefridge','Compare spreadsheets and a no-code reporting portal for client updates, permissions, charts and version control.']
    ][ridge_page()] ?? null;
}
add_filter('pre_get_document_title',fn($title)=>ridge_seo()[0] ?? $title);
add_action('wp_head',function(){
    echo '<link rel="icon" href="'.esc_url(ridge_asset('mark.svg')).'">';
    if (!$meta=ridge_seo()) return;
    echo '<meta name="description" content="'.esc_attr($meta[1]).'"><meta property="og:title" content="'.esc_attr($meta[0]).'"><meta property="og:description" content="'.esc_attr($meta[1]).'"><meta property="og:image" content="'.esc_url(ridge_asset('alpine.webp')).'">';
    if (is_front_page()) {
        if (!is_singular()) echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode([
            '@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Briefridge',
            'applicationCategory'=>'BusinessApplication','description'=>$meta[1],'operatingSystem'=>'Web',
            'url'=>home_url('/'),'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD']
        ]).'</script>';
    }
});
add_action('wp_enqueue_scripts',function(){
    $slug = ridge_page();
    $dir=__DIR__.'/assets/';
    foreach (['site','dashboard'] as $css) {
        wp_enqueue_style('ridge-'.$css,ridge_asset($css.'.css'),[],filemtime($dir.$css.'.css'));
    }
    wp_enqueue_script('ridge',ridge_asset('site.js'),[],filemtime($dir.'site.js'),true);
    $config=['page'=>$slug,'plans'=>ridge_plans(),'assets'=>ridge_asset(''),'home'=>home_url('/'),'logged'=>is_user_logged_in()];
    foreach (ridge_pages() as $key=>$title) $config['routes'][$key]=ridge_url($key);
    if (in_array($slug,['signup','dashboard','login','report'],true)) {
        $config['nonce']=wp_create_nonce('ridge');
        $config['endpoint']=admin_url('admin-ajax.php');
    }
    wp_add_inline_script('ridge','const RIDGE='.wp_json_encode($config,JSON_HEX_TAG).';','before');
    if (in_array($slug,['home','demo','dashboard','report'],true)) {
        wp_enqueue_script('ridge-app',ridge_asset('dashboard.js'),['ridge'],filemtime($dir.'dashboard.js'),true);
    }
});
