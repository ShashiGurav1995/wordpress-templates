<?php
/**
 * Quillbyte theme bootstrap.
 *
 * @package Quillbyte
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUILLBYTE_VERSION', '1.0.0' );
define( 'QUILLBYTE_DIR', get_template_directory() );
define( 'QUILLBYTE_URI', get_template_directory_uri() );

require_once QUILLBYTE_DIR . '/inc/customizer.php';
require_once QUILLBYTE_DIR . '/inc/template-tags.php';
require_once QUILLBYTE_DIR . '/inc/illustrations.php';
require_once QUILLBYTE_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once QUILLBYTE_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function quillbyte_setup() {
	load_theme_textdomain( 'quillbyte', QUILLBYTE_DIR . '/languages' );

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

	add_image_size( 'quillbyte-card', 640, 640, true );
	add_image_size( 'quillbyte-wide', 1200, 750, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'quillbyte' ),
			'footer-shop' => __( 'Footer: Shop', 'quillbyte' ),
			'footer-help' => __( 'Footer: Help', 'quillbyte' ),
		)
	);
}
add_action( 'after_setup_theme', 'quillbyte_setup' );

/**
 * Content width for embeds.
 */
function quillbyte_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'quillbyte_content_width', 0 );

/**
 * Widget areas.
 */
function quillbyte_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'quillbyte' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional filter widgets shown below the built-in catalogue filters.', 'quillbyte' ),
			'before_widget' => '<section id="%1$s" class="filter-group widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'quillbyte_widgets_init' );

/**
 * Front-end assets.
 */
function quillbyte_assets() {
	wp_enqueue_style(
		'quillbyte-fonts',
		'https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=Onest:wght@400;500;600;700&family=Caveat:wght@500;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'quillbyte', get_stylesheet_uri(), array( 'quillbyte-fonts' ), (string) filemtime( QUILLBYTE_DIR . '/style.css' ) );

	wp_enqueue_script( 'quillbyte', QUILLBYTE_URI . '/assets/js/theme.js', array(), (string) filemtime( QUILLBYTE_DIR . '/assets/js/theme.js' ), true );
	wp_localize_script(
		'quillbyte',
		'QuillbyteData',
		array(
			'compareUrl' => quillbyte_page_url( 'compare' ),
			'shopUrl'    => quillbyte_shop_url(),
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'i18n'       => array(
				'maxCompare'  => __( 'You can compare up to 4 bundles at a time.', 'quillbyte' ),
				'taken'       => __( 'booked', 'quillbyte' ),
				'previewName' => __( 'Their name', 'quillbyte' ),
				/* translators: %s: recipient name */
				'shopFor'     => __( 'Find a bundle for %s', 'quillbyte' ),
				'shopAny'     => __( 'Find a bundle', 'quillbyte' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'quillbyte_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function quillbyte_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'quillbyte_resource_hints', 10, 2 );

/**
 * SVG favicon when no Site Icon is set.
 */
function quillbyte_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( QUILLBYTE_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#272554">' . "\n";
}
add_action( 'wp_head', 'quillbyte_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function quillbyte_body_classes( $classes ) {
	if ( quillbyte_opt( 'announcement' ) ) {
		$classes[] = 'has-announcement';
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'quillbyte_body_classes' );

/**
 * Shorter excerpts.
 *
 * @return int
 */
function quillbyte_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'quillbyte_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function quillbyte_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'quillbyte_excerpt_more' );

/**
 * Archive titles without the "Category:" prefix.
 *
 * @param string $title Title.
 * @return string
 */
function quillbyte_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'quillbyte_archive_title' );
