<?php
/** Rhythm Form theme functions. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function rhythm_form_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    register_nav_menus( array( 'primary' => __( 'Primary navigation', 'rhythm-form' ) ) );
}
add_action( 'after_setup_theme', 'rhythm_form_setup' );

function rhythm_form_widgets() {
    register_sidebar( array(
        'name'          => __( 'Shop filters', 'rhythm-form' ),
        'id'            => 'shop-filters',
        'description'   => __( 'Add WooCommerce filter blocks or widgets for catalogue visitors.', 'rhythm-form' ),
        'before_widget' => '<section class="shop-filter %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2>',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'rhythm_form_widgets' );

function rhythm_form_assets() {
    wp_enqueue_style( 'rhythm-form-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap', array(), null );
    wp_enqueue_style( 'rhythm-form', get_stylesheet_uri(), array( 'rhythm-form-fonts' ), '1.0.0' );
    wp_enqueue_script( 'rhythm-form', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'rhythm_form_assets' );

function rhythm_form_cart_count() {
    return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function rhythm_form_cart_fragments( $fragments ) {
    $fragments['.cart-count'] = '<span class="cart-count">' . esc_html( rhythm_form_cart_count() ) . '</span>';
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'rhythm_form_cart_fragments' );

function rhythm_form_menu_fallback() {
    echo '<ul><li><a href="' . esc_url( home_url( '/shop' ) ) . '">Shop</a></li><li><a href="' . esc_url( home_url( '/#fit' ) ) . '">Find your fit</a></li><li><a href="' . esc_url( home_url( '/#guides' ) ) . '">Guides</a></li></ul>';
}
