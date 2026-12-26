<?php
/**
 * Nearvein theme setup.
 *
 * @package Nearvein
 */

defined( 'ABSPATH' ) || exit;

define( 'NEARVEIN_VERSION', '1.0.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/portal.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'nearvein', get_template_directory() . '/languages' );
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
		add_theme_support( 'care-portal', 'blood' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/editor.css' ) );
		register_nav_menus(
			array(
				'primary' => __( 'Main menu', 'nearvein' ),
				'footer'  => __( 'Footer menu', 'nearvein' ),
			)
		);
		add_image_size( 'nearvein-card', 720, 460, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$dir = get_template_directory_uri() . '/assets/';
		wp_enqueue_style( 'nearvein-fonts', $dir . 'css/fonts.css', array(), NEARVEIN_VERSION );
		wp_enqueue_style( 'nearvein', $dir . 'css/theme.css', array( 'nearvein-fonts' ), NEARVEIN_VERSION );
		wp_enqueue_script(
			'nearvein',
			$dir . 'js/theme.js',
			array(),
			NEARVEIN_VERSION,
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
		echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/archivo-latin-wdth-normal.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.svg' ) . '" type="image/svg+xml"><link rel="apple-touch-icon" href="' . esc_url( get_template_directory_uri() . '/assets/brand/icon.png' ) . '">' . "\n";
		}
		echo '<meta name="theme-color" content="#c60f2b">' . "\n";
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

/** Needs that are still open, soonest first. */
function nearvein_needs( $kind = 'Need', $limit = 6 ) {
	return get_posts(
		array(
			'post_type'      => 'cpk_resource',
			'posts_per_page' => $limit,
			'meta_key'       => '_cpk_date', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_cpk_kind',
					'value' => $kind,
				),
				array(
					'key'     => '_cpk_date',
					'value'   => current_time( 'Y-m-d' ),
					'compare' => '>=',
				),
			),
		)
	);
}
