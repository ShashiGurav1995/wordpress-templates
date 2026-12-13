<?php
/**
 * Sayhold theme setup.
 *
 * @package Sayhold
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAYHOLD_THEME_VERSION', '1.0.0' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/seo.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'sayhold', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 40,
				'width'       => 160,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 900,
				'product_grid'          => array(
					'default_columns' => 3,
					'min_columns'     => 2,
					'max_columns'     => 4,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		add_image_size( 'sayhold-card', 720, 540, true );
		add_image_size( 'sayhold-wide', 1400, 700, true );
		register_nav_menus(
			array(
				'primary'      => __( 'Main menu', 'sayhold' ),
				'footer_shop'  => __( 'Footer: shop', 'sayhold' ),
				'footer_help'  => __( 'Footer: help', 'sayhold' ),
				'footer_about' => __( 'Footer: about', 'sayhold' ),
			)
		);
	}
);

/**
 * Content width for embeds.
 */
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 760;
	},
	0
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'sayhold-fonts', 'https://fonts.googleapis.com/css2?family=Gloock&family=Martian+Mono:wght@400;500&family=Schibsted+Grotesk:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		$deps = array( 'sayhold-fonts' );
		if ( wp_style_is( 'sayhold-core', 'registered' ) || wp_style_is( 'sayhold-core', 'enqueued' ) ) {
			$deps[] = 'sayhold-core';
		}
		wp_enqueue_style( 'sayhold', get_stylesheet_uri(), $deps, SAYHOLD_THEME_VERSION );
		wp_enqueue_script( 'sayhold', get_template_directory_uri() . '/assets/js/theme.js', array(), SAYHOLD_THEME_VERSION, true );
		wp_localize_script(
			'sayhold',
			'sayholdTheme',
			array(
				'currency' => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : '$',
				'free'     => __( 'Free', 'sayhold' ),
			)
		);
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! is_singular( 'product' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	},
	20
);

/**
 * Preconnect to the font host.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}
		return $urls;
	},
	10,
	2
);

/**
 * SVG favicon when no site icon is set.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		}
		echo '<meta name="theme-color" content="#3b2440">' . "\n";
	},
	2
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( sayhold_mod( 'announcement' ) ) {
			$classes[] = 'has-announcement';
		}
		if ( ! class_exists( 'WooCommerce' ) ) {
			$classes[] = 'no-wc';
		}
		return $classes;
	}
);

add_filter(
	'excerpt_length',
	function () {
		return 24;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * The Say page template loads the theme logo; give it the theme fonts too.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( get_query_var( 'sh_say_code' ) ) {
			wp_dequeue_script( 'sayhold' );
		}
	},
	30
);
