<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function spine_subject_setup() {
  add_theme_support( 'title-tag' ); add_theme_support( 'post-thumbnails' ); add_theme_support( 'automatic-feed-links' );
  add_theme_support( 'woocommerce' ); add_theme_support( 'wc-product-gallery-zoom' ); add_theme_support( 'wc-product-gallery-lightbox' );
  register_nav_menus( array( 'primary' => __( 'Primary menu', 'spine-subject' ), 'footer_shop' => __( 'Footer shop menu', 'spine-subject' ), 'footer_help' => __( 'Footer help menu', 'spine-subject' ) ) );
}
add_action( 'after_setup_theme', 'spine_subject_setup' );
function spine_subject_assets() {
  wp_enqueue_style( 'spine-subject-fonts', 'https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700&display=swap', array(), null );
  wp_enqueue_style( 'spine-subject', get_stylesheet_uri(), array( 'spine-subject-fonts' ), '1.0.0' );
  wp_enqueue_script( 'spine-subject', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'spine_subject_assets' );
function spine_subject_cart_count() { return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0; }
function spine_subject_cart_fragment( $fragments ) { $fragments['.cart-count'] = '<span class="cart-count">' . esc_html( spine_subject_cart_count() ) . '</span>'; return $fragments; }
add_filter( 'woocommerce_add_to_cart_fragments', 'spine_subject_cart_fragment' );
function spine_subject_primary_fallback() { echo '<ul class="primary-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Browse books</a></li><li><a href="' . esc_url( home_url( '/product-category/history/' ) ) . '">By subject</a></li><li><a href="' . esc_url( home_url( '/shop/?orderby=date' ) ) . '">New arrivals</a></li><li><a href="' . esc_url( home_url( '/book-sourcing/' ) ) . '">Book sourcing</a></li></ul>'; }
function spine_subject_footer_fallback() { echo '<ul class="footer-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">All books</a></li><li><a href="' . esc_url( home_url( '/product-category/fiction/' ) ) . '">Fiction</a></li><li><a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact us</a></li></ul>'; }
function spine_subject_nav_class( $args ) { if ( isset( $args['theme_location'] ) && 'primary' === $args['theme_location'] ) { $args['menu_class'] = 'primary-menu'; } return $args; }
add_filter( 'wp_nav_menu_args', 'spine_subject_nav_class' );
