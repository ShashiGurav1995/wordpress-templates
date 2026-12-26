<?php
defined('ABSPATH') || exit;
require_once __DIR__ . '/service.php';

function dl_pages() {
    return [
        'pricing' => 'Pricing',
        'compare' => 'Digital menus vs paper menus',
        'demo' => 'Interactive demo',
        'signup' => 'Create your workspace',
        'login' => 'Log in',
        'dashboard' => 'Dashboard',
        'menu' => 'Restaurant menu',
    ];
}
function dl_url($slug = '') {
    $page = $slug ? get_page_by_path($slug) : null;
    return $page ? get_permalink($page) : home_url('/');
}
function dl_asset($file) {
    return get_template_directory_uri().'/assets/'.$file;
}
function dl_page() {
    return is_front_page() ? 'home' : (is_page() ? get_post_field('post_name',get_queried_object_id()) : 'other');
}
add_action('after_switch_theme', function () {
    dl_install();
    foreach (dl_pages() as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,
                'post_name'=>$slug,'comment_status'=>'closed','post_author'=>get_current_user_id() ?: 1]);
        }
    }
    flush_rewrite_rules();
});
add_action('after_setup_theme',function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
});
add_filter('show_admin_bar', fn($show) => current_user_can('manage_options') && $show);
add_action('template_redirect',function () {
    $p = dl_page();
    if (in_array($p,['dashboard','signup','login','menu'],true)) {
        nocache_headers();
        header('Referrer-Policy: same-origin');
        add_filter('wp_robots','wp_robots_no_robots');
    }
    if ($p === 'dashboard' && !is_user_logged_in()) {
        wp_safe_redirect(dl_url('login')); exit;
    }
    if (in_array($p,['login','signup'],true) && is_user_logged_in() && empty($_GET['invite'])) {
        wp_safe_redirect(dl_url('dashboard')); exit;
    }
});
add_filter('pre_get_document_title',function ($old) {
    return match(dl_page()) {
        'home' => 'Dishlark | Digital Menus & Order Management for Restaurants',
        'pricing' => 'Digital Menu & Order Management Pricing | Dishlark',
        'compare' => 'QR Code Menus vs Paper Menus for Restaurants | Dishlark',
        'demo' => 'Try a QR Menu & Kitchen Order Demo | Dishlark',
        default => $old,
    };
});
add_action('wp_head',function () {
    $desc = [
        'home'=>'Create a digital menu, accept table orders and manage kitchen tickets with Dishlark, a digital menu and order management SaaS for restaurants and cafés.',
        'pricing'=>'Compare Dishlark plans for restaurant QR menus, live orders and team access. Start free and choose monthly or yearly billing.',
        'compare'=>'Compare QR and paper menus for availability updates, table orders, kitchen communication and printing costs.',
        'demo'=>'Try a restaurant QR menu, place a sample order and see how kitchen staff can track it from new to served.',
    ][dl_page()] ?? '';
    if ($desc) {
        echo '<meta name="description" content="'.esc_attr($desc).'"><meta property="og:description" content="'.esc_attr($desc).'">';
        echo '<meta property="og:title" content="'.esc_attr(wp_get_document_title()).'"><meta property="og:image" content="'.esc_url(dl_asset('rigatoni.webp')).'">';
    }
    if (is_front_page()) {
        echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">';
        echo '<script type="application/ld+json">'.wp_json_encode([
            '@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>'Dishlark',
            'url'=>home_url('/'),'applicationCategory'=>'BusinessApplication','operatingSystem'=>'Web',
            'description'=>$desc,'offers'=>['@type'=>'Offer','price'=>0,'priceCurrency'=>'USD']
        ]).'</script>';
    }
    echo '<link rel="icon" href="'.esc_url(dl_asset('mark.svg')).'">';
});
add_action('wp_enqueue_scripts', function () {
    $p = dl_page();
    $assets = __DIR__.'/assets/';
    wp_enqueue_style('dishlark',dl_asset('site.css'),[],filemtime($assets.'site.css'));
    if (in_array($p,['home','dashboard'],true)) {
        wp_enqueue_script('qr',dl_asset('qrcode.js'),[],'2.0.4',true);
    }
    wp_enqueue_script('dishlark',dl_asset('site.js'),[],filemtime($assets.'site.js'),true);
    $routes = array_map('dl_url',array_combine(array_keys(dl_pages()),array_keys(dl_pages())));
    $config = ['routes'=>$routes,'assets'=>dl_asset(''),'page'=>$p];
    if (in_array($p,['dashboard','menu','signup','login','demo','pricing'],true)) {
        wp_enqueue_style('dl-workspace',dl_asset('workspace.css'),['dishlark'],filemtime($assets.'workspace.css'));
        $config += ['endpoint'=>admin_url('admin-ajax.php'),'nonce'=>wp_create_nonce('dishlark'),
            'plans'=>dl_plans(),'loggedIn'=>is_user_logged_in()];
    }
    wp_add_inline_script('dishlark','const DL = '.wp_json_encode($config,JSON_HEX_TAG).';','before');
    if (in_array($p,['dashboard','menu','signup','login','demo','pricing'],true)) {
        wp_enqueue_script('dishlark-app',dl_asset('app.js'),['dishlark'],filemtime($assets.'app.js'),true);
    }
});
