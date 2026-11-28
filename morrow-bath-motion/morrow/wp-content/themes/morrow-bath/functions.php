<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_bath_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'morrow-bath' ),
			'footer'  => __( 'Footer menu', 'morrow-bath' ),
		)
	);
}
add_action( 'after_setup_theme', 'morrow_bath_setup' );

function morrow_bath_assets() {
	wp_enqueue_style( 'morrow-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&display=swap', array(), null );
	wp_enqueue_style( 'morrow-bath', get_stylesheet_uri(), array( 'morrow-fonts' ), '1.1.0' );
	wp_enqueue_style( 'morrow-bath-layout', get_template_directory_uri() . '/assets/css/layout.css', array( 'morrow-bath' ), '1.1.0' );
	wp_enqueue_script( 'morrow-bath', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.1.0', true );
}
add_action( 'wp_enqueue_scripts', 'morrow_bath_assets' );

function morrow_bath_register_sidebars() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters', 'morrow-bath' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Add WooCommerce price, category, and attribute filter blocks or widgets here.', 'morrow-bath' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'morrow_bath_register_sidebars' );

function morrow_bath_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function morrow_bath_fragments( $fragments ) {
	$fragments['.cart-count'] = '<span class="cart-count">' . esc_html( morrow_bath_cart_count() ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'morrow_bath_fragments' );

function morrow_bath_menu_fallback() {
	echo '<ul class="primary-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop</a></li><li><a href="' . esc_url( home_url( '/product-category/hair/' ) ) . '">Hair</a></li><li><a href="' . esc_url( home_url( '/product-category/body/' ) ) . '">Body</a></li><li><a href="' . esc_url( home_url( '/refill-consultation/' ) ) . '">Refill help</a></li></ul>';
}
