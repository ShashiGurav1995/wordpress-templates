<?php
/**
 * Fretkeep theme bootstrap.
 *
 * @package Fretkeep
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FRETKEEP_VERSION', '1.0.0' );
define( 'FRETKEEP_DIR', get_template_directory() );
define( 'FRETKEEP_URI', get_template_directory_uri() );

require_once FRETKEEP_DIR . '/inc/template-tags.php';
require_once FRETKEEP_DIR . '/inc/illustrations.php';
require_once FRETKEEP_DIR . '/inc/customizer.php';
require_once FRETKEEP_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once FRETKEEP_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function fretkeep_setup() {
	load_theme_textdomain( 'fretkeep', FRETKEEP_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 640,
			'single_image_width'    => 1000,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'fretkeep-card', 640, 640, true );
	add_image_size( 'fretkeep-wide', 1200, 750, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'fretkeep' ),
			'footer-shop' => __( 'Footer: Shop', 'fretkeep' ),
			'footer-help' => __( 'Footer: Help', 'fretkeep' ),
		)
	);
}
add_action( 'after_setup_theme', 'fretkeep_setup' );

/**
 * Content width for embeds.
 */
function fretkeep_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'fretkeep_content_width', 0 );

/**
 * Widget areas.
 */
function fretkeep_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'fretkeep' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional filter widgets shown below the built-in catalogue filters.', 'fretkeep' ),
			'before_widget' => '<section id="%1$s" class="filter-group widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'fretkeep_widgets_init' );

/**
 * Front-end assets.
 */
function fretkeep_assets() {
	wp_enqueue_style(
		'fretkeep-fonts',
		'https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@600;700;800;900&family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'fretkeep', get_stylesheet_uri(), array( 'fretkeep-fonts' ), (string) filemtime( FRETKEEP_DIR . '/style.css' ) );

	wp_enqueue_script( 'fretkeep', FRETKEEP_URI . '/assets/js/theme.js', array(), (string) filemtime( FRETKEEP_DIR . '/assets/js/theme.js' ), true );
	wp_localize_script(
		'fretkeep',
		'FretkeepData',
		array(
			'compareUrl' => fretkeep_page_url( 'compare' ),
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'i18n'       => array(
				'compare'    => __( 'Compare', 'fretkeep' ),
				'compareNow' => __( 'Compare products', 'fretkeep' ),
				'selected'   => __( 'selected', 'fretkeep' ),
				'clear'      => __( 'Clear', 'fretkeep' ),
				'maxCompare' => __( 'You can compare up to 4 products at a time.', 'fretkeep' ),
				'taken'      => __( 'booked', 'fretkeep' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fretkeep_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function fretkeep_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fretkeep_resource_hints', 10, 2 );

/**
 * SVG favicon when no Site Icon is set.
 */
function fretkeep_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( FRETKEEP_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#3b2228">' . "\n";
}
add_action( 'wp_head', 'fretkeep_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function fretkeep_body_classes( $classes ) {
	if ( fretkeep_opt( 'announcement' ) ) {
		$classes[] = 'has-announcement';
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'fretkeep_body_classes' );

/**
 * Shorter excerpts.
 *
 * @return int
 */
function fretkeep_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'fretkeep_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function fretkeep_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'fretkeep_excerpt_more' );

/**
 * Archive titles without the "Category:" prefix.
 *
 * @param string $title Title.
 * @return string
 */
function fretkeep_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'fretkeep_archive_title' );
