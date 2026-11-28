<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function fableboard_setup(){add_theme_support('title-tag');add_theme_support('post-thumbnails');add_theme_support('woocommerce');add_theme_support('wc-product-gallery-zoom');add_theme_support('wc-product-gallery-lightbox');register_nav_menus(array('primary'=>__('Primary menu','fableboard')));}
add_action('after_setup_theme','fableboard_setup');
function fableboard_assets(){wp_enqueue_style('fableboard-fonts','https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap',array(),null);wp_enqueue_style('fableboard',get_stylesheet_uri(),array('fableboard-fonts'),'1.0');wp_enqueue_script('fableboard',get_template_directory_uri().'/assets/js/theme.js',array(),'1.0',true);}
add_action('wp_enqueue_scripts','fableboard_assets');
function fableboard_cart_count(){return function_exists('WC')&&WC()->cart?WC()->cart->get_cart_contents_count():0;}
function fableboard_fragments($f){$f['.cart-count']='<span class="cart-count">'.esc_html(fableboard_cart_count()).'</span>';return $f;}
add_filter('woocommerce_add_to_cart_fragments','fableboard_fragments');
function fableboard_menu(){echo '<ul><li><a href="'.esc_url(home_url('/shop/')).'">Shop games</a></li><li><a href="'.esc_url(home_url('/#club')).'">Game Night</a></li><li><a href="'.esc_url(home_url('/#stories')).'">Stories</a></li></ul>';}
function fableboard_meta(){if(is_front_page())echo '<meta name="description" content="Independent board games, memorable game nights and curious new favourites from Fableboard.">' . "\n";}
add_action('wp_head','fableboard_meta',2);
