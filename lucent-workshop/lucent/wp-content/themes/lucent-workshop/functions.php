<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function lucent_workshop_setup() {
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'automatic-feed-links' );
  add_theme_support( 'woocommerce' );
  add_theme_support( 'wc-product-gallery-zoom' );
  add_theme_support( 'wc-product-gallery-lightbox' );
  add_theme_support( 'wc-product-gallery-slider' );
  register_nav_menus( array(
    'primary' => __( 'Primary menu', 'lucent-workshop' ),
    'footer_shop' => __( 'Footer shop menu', 'lucent-workshop' ),
    'footer_help' => __( 'Footer help menu', 'lucent-workshop' ),
  ) );
}
add_action( 'after_setup_theme', 'lucent_workshop_setup' );

function lucent_workshop_assets() {
  wp_enqueue_style( 'lucent-workshop-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap', array(), null );
  wp_enqueue_style( 'lucent-workshop', get_stylesheet_uri(), array( 'lucent-workshop-fonts' ), '1.0.0' );
  wp_enqueue_script( 'lucent-workshop', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'lucent_workshop_assets' );

function lucent_workshop_cart_count() {
  return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function lucent_workshop_cart_fragment( $fragments ) {
  $fragments['.cart-count'] = '<span class="cart-count">' . esc_html( lucent_workshop_cart_count() ) . '</span>';
  return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'lucent_workshop_cart_fragment' );

function lucent_workshop_primary_fallback() {
  echo '<ul class="primary-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop kits</a></li><li><a href="' . esc_url( home_url( '/product-category/ceramics/' ) ) . '">Ceramics</a></li><li><a href="' . esc_url( home_url( '/product-category/painting/' ) ) . '">Art + paint</a></li><li><a href="' . esc_url( home_url( '/workshops/' ) ) . '">Workshops</a></li></ul>';
}

function lucent_workshop_footer_fallback( $args = array() ) {
  if ( 'footer_help' === ( $args['theme_location'] ?? '' ) ) {
    echo '<ul class="footer-menu">';
    foreach ( array( 'shipping-returns' => 'Shipping and returns', 'order-tracking' => 'Track an order', 'faq' => 'Common questions' ) as $slug => $label ) {
      echo '<li><a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $label ) . '</a></li>';
    }
    echo '</ul>';
    return;
  }
  echo '<ul class="footer-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">All kits</a></li><li><a href="' . esc_url( home_url( '/product-category/new/' ) ) . '">New arrivals</a></li><li><a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact us</a></li></ul>';
}

function lucent_workshop_add_class_to_primary( $args ) {
  if ( isset( $args['theme_location'] ) && 'primary' === $args['theme_location'] ) {
    $args['menu_class'] = 'primary-menu';
  }
  return $args;
}
add_filter( 'wp_nav_menu_args', 'lucent_workshop_add_class_to_primary' );
