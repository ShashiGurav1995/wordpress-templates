<?php
/**
 * Limbary theme setup.
 *
 * @package Limbary
 */

defined( 'ABSPATH' ) || exit;

define( 'LIMBARY_VERSION', '1.0.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/portal.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'limbary', get_template_directory() . '/languages' );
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
		add_theme_support( 'care-portal', 'rehab' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'limbary' ),
				'footer'  => __( 'Footer menu', 'limbary' ),
			)
		);
		add_image_size( 'limbary-card', 720, 460, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory_uri() . '/assets/';
		wp_enqueue_style( 'limbary-fonts', $dir . 'css/fonts.css', array(), LIMBARY_VERSION );
		wp_enqueue_style( 'limbary', $dir . 'css/theme.css', array( 'limbary-fonts' ), LIMBARY_VERSION );
		wp_enqueue_script(
			'limbary',
			$dir . 'js/theme.js',
			array(),
			LIMBARY_VERSION,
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
		echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/gabarito-latin-wght-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.svg' ) . '" type="image/svg+xml"><link rel="apple-touch-icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.png' ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#dfe9ee">' . "\n";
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

/** Animated figure. The drawing is made by theme.js from the motion name. */
function limbary_figure( $motion, $band = '', $class = '', $title = '' ) {
	printf(
		'<svg class="fig %1$s" viewBox="0 0 240 200" data-motion="%2$s" data-band="%3$s" role="img" aria-label="%4$s"></svg>',
		esc_attr( $class ),
		esc_attr( $motion ),
		esc_attr( strtolower( strtok( (string) $band, ' ' ) ) ),
		/* translators: %s: exercise name */
		esc_attr( sprintf( __( 'Animated figure showing: %s', 'limbary' ), $title ) )
	);
}

/** Dose in words, for example 3 × 10, hold 5 s. */
function limbary_dose( $id ) {
	$out  = cpk_meta( $id, 'sets', 1 ) . ' × ' . cpk_meta( $id, 'reps', 10 );
	$hold = (int) cpk_meta( $id, 'hold', 0 );
	/* translators: %d: seconds */
	return $out . ( $hold ? ', ' . sprintf( __( 'hold %d s', 'limbary' ), $hold ) : '' );
}

/** Lines of a textarea field. */
function limbary_lines( $id, $key ) {
	return array_filter( array_map( 'trim', explode( "\n", cpk_meta( $id, $key ) ) ) );
}
