<?php
if(!defined('ABSPATH'))exit;
function orrisi_setup(){add_theme_support('title-tag');add_theme_support('post-thumbnails');add_theme_support('woocommerce');add_theme_support('wc-product-gallery-zoom');register_nav_menus(array('primary'=>__('Primary menu','orrisi')));}
add_action('after_setup_theme','orrisi_setup');
function orrisi_assets(){wp_enqueue_style('orrisi-fonts','https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap',array(),null);wp_enqueue_style('orrisi',get_stylesheet_uri(),array('orrisi-fonts'),'1.0');wp_enqueue_script('orrisi',get_template_directory_uri().'/assets/theme.js',array(),'1.0',true);}add_action('wp_enqueue_scripts','orrisi_assets');
function orrisi_count(){return function_exists('WC')&&WC()->cart?WC()->cart->get_cart_contents_count():0;}function orrisi_frag($f){$f['.cart-count']='<span class="cart-count">'.esc_html(orrisi_count()).'</span>';return $f;}add_filter('woocommerce_add_to_cart_fragments','orrisi_frag');
function orrisi_menu() {
    echo '<ul>';
    foreach (array('/shop/' => 'Shop ingredients', '/#ethos' => 'Our standards', '/#journal' => 'Journal') as $path => $label) {
        echo '<li><a href="' . esc_url(home_url($path)) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}
function orrisi_page_url( $slug ) {
    $page = get_page_by_path( $slug );
    return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

function orrisi_meta(){if(is_front_page())echo '<meta name="description" content="Ethical skincare ingredients with clear sourcing, considered formulas and honest skin support.">' . "\n";}add_action('wp_head','orrisi_meta',2);
