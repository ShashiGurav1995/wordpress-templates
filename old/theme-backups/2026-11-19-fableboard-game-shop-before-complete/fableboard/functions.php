<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function fableboard_setup(){add_theme_support('title-tag');add_theme_support('post-thumbnails');add_theme_support('woocommerce');add_theme_support('wc-product-gallery-zoom');add_theme_support('wc-product-gallery-lightbox');register_nav_menus(array('primary'=>__('Primary menu','fableboard')));}
add_action('after_setup_theme','fableboard_setup');
function fableboard_assets(){wp_enqueue_style('fableboard-fonts','https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap',array(),null);wp_enqueue_style('fableboard',get_stylesheet_uri(),array('fableboard-fonts'),'1.0');wp_enqueue_script('fableboard',get_template_directory_uri().'/assets/js/theme.js',array(),'1.0',true);}
add_action('wp_enqueue_scripts','fableboard_assets');
function fableboard_cart_count(){return function_exists('WC')&&WC()->cart?WC()->cart->get_cart_contents_count():0;}
function fableboard_fragments($f){$f['.cart-count']='<span class="cart-count">'.esc_html(fableboard_cart_count()).'</span>';return $f;}
add_filter('woocommerce_add_to_cart_fragments','fableboard_fragments');
function fableboard_shop_url(){return function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/');}
function fableboard_page_url($slug){$p=get_page_by_path($slug);return $p?get_permalink($p):home_url('/'.$slug.'/');}
function fableboard_cat_url($slug){$t=get_term_by('slug',$slug,'product_cat');if($t){$l=get_term_link($t);if(!is_wp_error($l))return $l;}return fableboard_shop_url();}
function fableboard_menu(){echo '<ul class="nav-menu"><li><a href="'.esc_url(fableboard_shop_url()).'">Shop games</a></li><li><a href="'.esc_url(fableboard_page_url('game-table')).'">Game Table</a></li><li><a href="'.esc_url(fableboard_page_url('stories')).'">Stories</a></li></ul>';}
function fableboard_meta(){if(is_front_page())echo '<meta name="description" content="Independent board games, memorable game nights and curious new favourites from Fableboard.">' . "\n";}
add_action('wp_head','fableboard_meta',2);
