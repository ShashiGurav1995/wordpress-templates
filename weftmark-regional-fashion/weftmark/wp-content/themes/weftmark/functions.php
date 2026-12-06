<?php
/**
 * Weftmark theme functions.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WEFTMARK_VERSION', '1.0.0' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus and image sizes.
 */
function weftmark_setup() {
	load_theme_textdomain( 'weftmark', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 480,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_columns' => 3,
				'default_rows'    => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu (category bar)', 'weftmark' ),
			'footer'  => __( 'Footer — Help links', 'weftmark' ),
		)
	);

	add_image_size( 'weftmark-card', 640, 420, true );
	add_post_type_support( 'page', 'excerpt' ); // Page excerpts double as meta descriptions.
}
add_action( 'after_setup_theme', 'weftmark_setup' );

/**
 * Portrait (4:5) catalogue thumbnails suit clothing.
 *
 * @param array $size Size.
 * @return array
 */
function weftmark_thumbnail_size( $size ) {
	return array(
		'width'  => 480,
		'height' => 600,
		'crop'   => 1,
	);
}
add_filter( 'woocommerce_get_image_size_thumbnail', 'weftmark_thumbnail_size' );

/**
 * Content width.
 */
function weftmark_content_width() {
	$GLOBALS['content_width'] = 1200; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
}
add_action( 'after_setup_theme', 'weftmark_content_width', 0 );

/**
 * Front-end assets.
 */
function weftmark_assets() {
	wp_enqueue_style( 'weftmark-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400&family=Hanken+Grotesk:ital,wght@0,400;0,500;0,600;0,700;1,400&family=DM+Mono:wght@400;500&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'weftmark', get_stylesheet_uri(), array( 'weftmark-fonts' ), WEFTMARK_VERSION );
	wp_enqueue_script( 'weftmark', get_template_directory_uri() . '/assets/js/theme.js', array(), WEFTMARK_VERSION, true );
	wp_localize_script(
		'weftmark',
		'WeftmarkData',
		array(
			'compareUrl' => weftmark_page_url_by_template( 'page-templates/template-compare.php', home_url( '/compare/' ) ),
			'bookingUrl' => weftmark_booking_url(),
			'compareMax' => 4,
			'tryonMax'   => function_exists( 'weftmark_core_tryon_max' ) ? weftmark_core_tryon_max() : 4,
			'i18n'       => array(
				'compare'    => __( 'Compare', 'weftmark' ),
				'comparing'  => __( 'Comparing', 'weftmark' ),
				'compareNow' => __( 'Compare now', 'weftmark' ),
				'clear'      => __( 'Clear', 'weftmark' ),
				'limit'      => __( 'You can compare up to 4 pieces.', 'weftmark' ),
				'tray'       => __( 'Pieces selected for comparison', 'weftmark' ),
				'tryon'      => __( 'Try at home', 'weftmark' ),
				'tryonAdded' => __( 'In your Try-On box', 'weftmark' ),
				'tryonBox'   => __( 'Home Try-On box', 'weftmark' ),
				'tryonBook'  => __( 'Book delivery', 'weftmark' ),
				'tryonLimit' => __( 'A Try-On box holds up to 4 pieces.', 'weftmark' ),
				'tryonSaved' => __( 'You have %d piece(s) saved for Home Try-On.', 'weftmark' ),
				'tryonUse'   => __( 'Use my saved pieces', 'weftmark' ),
				'full'       => __( 'full', 'weftmark' ),
			),
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'weftmark_assets' );

/**
 * Preconnect for Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function weftmark_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'weftmark_resource_hints', 10, 2 );

/**
 * Widget areas.
 */
function weftmark_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra widgets)', 'weftmark' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional widgets shown under the built-in Weftmark filters on shop and category pages.', 'weftmark' ),
			'before_widget' => '<div id="%1$s" class="wm-filter-group widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'weftmark_widgets' );

/**
 * SVG favicon fallback when no Site Icon is set, plus theme colour.
 */
function weftmark_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/logo-mark.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#26305a">' . "\n";
}
add_action( 'wp_head', 'weftmark_favicon', 2 );

/**
 * Excerpt length for cards.
 *
 * @return int
 */
function weftmark_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'weftmark_excerpt_length' );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function weftmark_body_class( $classes ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'wm-no-wc';
	}
	return $classes;
}
add_filter( 'body_class', 'weftmark_body_class' );

/**
 * Nudge to install the companion plugin.
 */
function weftmark_admin_notice() {
	if ( defined( 'WEFTMARK_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-info"><p>' . esc_html__( 'Weftmark works best with WooCommerce and the Weftmark Core plugin (regions & makers, Home Try-On and fitting bookings, membership pricing, fit reviews, compare, order tracking and the one-click demo store).', 'weftmark' ) . '</p></div>';
}
add_action( 'admin_notices', 'weftmark_admin_notice' );
