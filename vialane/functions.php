<?php
/**
 * Vialane theme setup.
 *
 * @package Vialane
 */

defined( 'ABSPATH' ) || exit;

define( 'VIALANE_VERSION', '1.0.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/portal.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'vialane', get_template_directory() . '/languages' );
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
		add_theme_support( 'care-portal', 'labs' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'vialane' ),
				'footer'  => __( 'Footer menu', 'vialane' ),
			)
		);
		add_image_size( 'vialane-card', 720, 460, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory_uri() . '/assets/';
		wp_enqueue_style( 'vialane-fonts', $dir . 'css/fonts.css', array(), VIALANE_VERSION );
		wp_enqueue_style( 'vialane', $dir . 'css/theme.css', array( 'vialane-fonts' ), VIALANE_VERSION );
		wp_enqueue_script(
			'vialane',
			$dir . 'js/theme.js',
			array(),
			VIALANE_VERSION,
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
		echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/sofia-sans-extra-condensed-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.svg' ) . '" type="image/svg+xml"><link rel="apple-touch-icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.png' ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#0c1f33">' . "\n";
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

/** Tests with the price at each lab, for the board, the basket and test pages. */
function vialane_prices() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}
	$data = array(
		'tests' => array(),
		'labs'  => array(),
	);
	foreach ( vialane_items( 'cpk_resource', 200 ) as $t ) {
		$data['tests'][ $t->ID ] = array(
			'title' => $t->post_title,
			'url'   => get_permalink( $t ),
			'cap'   => sanitize_title( cpk_meta( $t->ID, 'cap', 'Red' ) ),
			'fast'  => (int) cpk_meta( $t->ID, 'fasting', 0 ),
			'hours' => (int) cpk_meta( $t->ID, 'report', 0 ),
			'alias' => cpk_meta( $t->ID, 'alias' ),
		);
	}
	foreach ( vialane_items( 'cpk_provider', 200 ) as $l ) {
		$data['labs'][ $l->ID ] = array(
			'title'  => $l->post_title,
			'url'    => get_permalink( $l ),
			'area'   => cpk_terms( $l->ID, 'cpk_area', true ),
			'home'   => 'Yes' === cpk_meta( $l->ID, 'home' ),
			'fee'    => (float) cpk_meta( $l->ID, 'home_fee', 0 ),
			'prices' => (object) array_map( 'floatval', (array) cpk_meta( $l->ID, 'prices', array() ) ),
			'map'    => array_map( 'floatval', explode( ',', cpk_meta( $l->ID, 'map', '50,50' ) . ',50' ) ),
		);
	}
	return $data;
}

/** Lowest price of a test across labs, or an empty string. */
function vialane_from( $id ) {
	$all = array();
	foreach ( vialane_prices()['labs'] as $lab ) {
		if ( isset( $lab['prices']->$id ) ) {
			$all[] = $lab['prices']->$id;
		}
	}
	return $all ? min( $all ) : '';
}

/** A sample tube, drawn with its cap colour. */
function vialane_tube( $cap, $class = '' ) {
	$cap = sanitize_title( $cap );
	if ( 'cup' === $cap ) {
		echo '<svg class="tubepic cap-cup ' . esc_attr( $class ) . '" viewBox="0 0 60 210" aria-hidden="true"><path class="cap" d="M3 112h54v20H3z"/><path class="glass" d="M7 132h46l-4 66a8 8 0 0 1-8 7H19a8 8 0 0 1-8-7z"/><path class="fill" d="M9.500 162h41l-2 35a6 6 0 0 1-6 6H17.500a6 6 0 0 1-6-6z"/></svg>';
		return;
	}
	echo '<svg class="tubepic cap-' . esc_attr( $cap ) . ' ' . esc_attr( $class ) . '" viewBox="0 0 60 210" aria-hidden="true"><path class="glass" d="M14 40h32v148a16 16 0 0 1-32 0z"/><path class="fill" d="M17 112h26v76a13 13 0 0 1-26 0z"/><path class="label" d="M14 66h32v40H14z"/><path class="bars" d="M20 73v26M24 73v26M29 73v26M32 73v26M37 73v26M41 73v26"/><path class="cap" d="M9 8a5 5 0 0 1 5-5h32a5 5 0 0 1 5 5v36a4 4 0 0 1-4 4H13a4 4 0 0 1-4-4z"/><path class="ribs" d="M16 14v28M22 14v28M28 14v28M34 14v28M40 14v28M46 14v28"/></svg>';
}
