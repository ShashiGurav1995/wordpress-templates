<?php
/**
 * Coverlore theme bootstrap.
 *
 * @package Coverlore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COVERLORE_VERSION', '1.0.0' );
define( 'COVERLORE_DIR', get_template_directory() );
define( 'COVERLORE_URI', get_template_directory_uri() );

require_once COVERLORE_DIR . '/inc/template-tags.php';
require_once COVERLORE_DIR . '/inc/illustrations.php';
require_once COVERLORE_DIR . '/inc/customizer.php';
require_once COVERLORE_DIR . '/inc/seo.php';
require_once COVERLORE_DIR . '/inc/brand-nav.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once COVERLORE_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function coverlore_setup() {
	load_theme_textdomain( 'coverlore', COVERLORE_DIR . '/languages' );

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

	add_image_size( 'coverlore-card', 640, 800, true );
	add_image_size( 'coverlore-wide', 1200, 750, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'coverlore' ),
			'footer-shop' => __( 'Footer: Shop', 'coverlore' ),
			'footer-help' => __( 'Footer: Help', 'coverlore' ),
		)
	);
}
add_action( 'after_setup_theme', 'coverlore_setup' );

/**
 * Content width for embeds.
 */
function coverlore_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'coverlore_content_width', 0 );

/**
 * Widget areas.
 */
function coverlore_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'coverlore' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional filter widgets shown below the built-in catalogue filters.', 'coverlore' ),
			'before_widget' => '<section id="%1$s" class="filter-group widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'coverlore_widgets_init' );

/**
 * Front-end assets.
 */
function coverlore_assets() {
	wp_enqueue_style(
		'coverlore-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'coverlore', get_stylesheet_uri(), array( 'coverlore-fonts' ), COVERLORE_VERSION );

	wp_enqueue_script( 'coverlore', COVERLORE_URI . '/assets/js/theme.js', array(), COVERLORE_VERSION, true );
	wp_localize_script(
		'coverlore',
		'CoverloreData',
		array(
			'compareUrl' => coverlore_page_url( 'compare' ),
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'quiz'       => coverlore_quiz_targets(),
			'i18n'       => array(
				'compare'    => __( 'Compare', 'coverlore' ),
				'compareNow' => __( 'Compare products', 'coverlore' ),
				'selected'   => __( 'selected', 'coverlore' ),
				'clear'      => __( 'Clear', 'coverlore' ),
				'maxCompare' => __( 'You can compare up to 4 products at a time.', 'coverlore' ),
				'taken'      => __( 'booked', 'coverlore' ),
				'quizNeed'   => __( 'Pick one answer for each question.', 'coverlore' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'coverlore_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function coverlore_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'coverlore_resource_hints', 10, 2 );

/**
 * SVG favicon when no Site Icon is set.
 */
function coverlore_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( COVERLORE_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#173b36">' . "\n";
}
add_action( 'wp_head', 'coverlore_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function coverlore_body_classes( $classes ) {
	if ( coverlore_opt( 'announcement' ) ) {
		$classes[] = 'has-announcement';
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'coverlore_body_classes' );

/**
 * Shorter excerpts.
 *
 * @return int
 */
function coverlore_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'coverlore_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function coverlore_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'coverlore_excerpt_more' );

/**
 * Archive titles without the "Category:" prefix.
 *
 * @param string $title Title.
 * @return string
 */
function coverlore_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'coverlore_archive_title' );
