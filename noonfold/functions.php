<?php
/**
 * Noonfold theme setup.
 *
 * @package Noonfold
 */

defined( 'ABSPATH' ) || exit;

define( 'NOONFOLD_VERSION', '1.0.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/portal.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'noonfold', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 320,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'care-portal', 'wellness' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'noonfold' ),
				'footer'  => __( 'Footer menu', 'noonfold' ),
			)
		);
		add_image_size( 'noonfold-card', 720, 460, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory_uri() . '/assets/';
		wp_enqueue_style( 'noonfold-fonts', $dir . 'css/fonts.css', array(), NOONFOLD_VERSION );
		wp_enqueue_style( 'noonfold', $dir . 'css/theme.css', array( 'noonfold-fonts' ), NOONFOLD_VERSION );
		wp_enqueue_script(
			'noonfold',
			$dir . 'js/theme.js',
			array(),
			NOONFOLD_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
);

add_action(
	'wp_head',
	function () {
		echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/bricolage-grotesque-latin-wdth-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.svg' ) . '" type="image/svg+xml"><link rel="apple-touch-icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.png' ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#ebe5fb">' . "\n";
	},
	2
);

add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'no-js';
		return $classes;
	}
);

add_action(
	'wp_body_open',
	function () {
		echo '<script>document.body.classList.replace("no-js","js")</script>';
	},
	1
);
