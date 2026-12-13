<?php
/**
 * Parkluma theme setup.
 *
 * @package Spotwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPOTWREN_VERSION', '2.0.0' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/search.php';
require_once get_template_directory() . '/inc/seo.php';

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'spotwren', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		register_nav_menus(
			array(
				'primary' => __( 'Primary', 'spotwren' ),
				'footer'  => __( 'Footer: company', 'spotwren' ),
			)
		);
		add_image_size( 'spw-card', 640, 480, true );
		add_image_size( 'spw-wide', 1400, 700, true );
	}
);

/**
 * The theme needs the marketplace plugin; show a notice if it is missing.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! function_exists( 'spw_setting' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Parkluma needs the Parkluma Market plugin. Install and activate it to enable listings, booking and accounts.', 'spotwren' ) . '</p></div>';
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'spotwren', get_stylesheet_uri(), array(), SPOTWREN_VERSION );
		wp_enqueue_style( 'spotwren-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'spotwren' ), SPOTWREN_VERSION );
		wp_enqueue_script( 'spotwren', get_template_directory_uri() . '/assets/js/theme.js', array(), SPOTWREN_VERSION, true );
		wp_enqueue_script( 'spotwren-motion', get_template_directory_uri() . '/assets/js/motion.js', array( 'spotwren' ), SPOTWREN_VERSION, true );
		wp_localize_script(
			'spotwren',
			'SpotwrenTheme',
			array(
				'hostPct'  => function_exists( 'spw_setting' ) ? (float) spw_setting( 'host_fee_pct' ) : 15,
				'currency' => function_exists( 'spw_setting' ) ? spw_setting( 'currency' ) : '$',
			)
		);
	}
);

// Keep existing installations and their saved page IDs compatible with the new brand.
add_filter( 'option_blogname', static fn( $name ) => 'Spotwren' === $name ? 'Parkluma' : $name );
add_filter( 'the_title', static fn( $title ) => 'Join Spotwren' === $title ? 'Join Parkluma' : $title );
add_filter( 'the_content', static function ( $content ) {
	if ( is_singular( array( 'post', 'page' ) ) && in_the_loop() ) {
		$content = str_replace( 'Spotwren', 'Parkluma', $content );
		$content = str_replace( 'href="/parking-prices/"', 'href="' . esc_url( home_url( '/parking-prices/' ) ) . '"', $content );
	}
	return $content;
}, 8 );

add_action(
	'wp_head',
	function () {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '">' . "\n";
		echo '<meta name="theme-color" content="#1956ed">' . "\n";
		// Marks the page as script-enabled before paint, so reveal states never hide content without JS.
		echo "<script>document.documentElement.classList.add('js');if(!matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('motion')}</script>\n";
	},
	2
);

add_filter( 'excerpt_length', fn() => 24 );
add_filter( 'excerpt_more', fn() => '…' );

/**
 * Spaces archive shows 12 per page.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && ( $q->is_post_type_archive( 'spw_space' ) || $q->is_tax( array( 'spw_area', 'spw_type' ) ) ) ) {
			$q->set( 'posts_per_page', 12 );
		}
	},
	5
);

/**
 * Fallback primary menu.
 */
function spotwren_fallback_menu() {
	if ( ! function_exists( 'spw_page_url' ) ) {
		return;
	}
	$items = array(
		get_post_type_archive_link( 'spw_space' ) => __( 'Find parking', 'spotwren' ),
		spw_page_url( 'how' )                      => __( 'How it works', 'spotwren' ),
		spw_page_url( 'pricing' )                  => __( 'Pricing', 'spotwren' ),
		spw_page_url( 'reviews' )                  => __( 'Reviews', 'spotwren' ),
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		$here    = strtok( spotwren_current_url(), '?' );
		$current = ( is_front_page() && get_post_type_archive_link( 'spw_space' ) === $url ) || untrailingslashit( $url ) === untrailingslashit( $here ) || ( is_post_type_archive( 'spw_space' ) && get_post_type_archive_link( 'spw_space' ) === $url );
		echo '<li><a href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
