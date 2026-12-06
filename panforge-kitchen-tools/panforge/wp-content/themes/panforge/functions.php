<?php
/**
 * Panforge theme functions.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PANFORGE_VERSION', '1.0.0' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus and image sizes.
 */
function panforge_setup() {
	load_theme_textdomain( 'panforge', get_template_directory() . '/languages' );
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
			'thumbnail_image_width' => 500,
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
			'primary' => __( 'Primary menu (category bar)', 'panforge' ),
			'footer'  => __( 'Footer — Help links', 'panforge' ),
		)
	);

	add_image_size( 'panforge-card', 640, 400, true );
	add_post_type_support( 'page', 'excerpt' ); // Page excerpts double as meta descriptions.
}
add_action( 'after_setup_theme', 'panforge_setup' );

/**
 * Content width.
 */
function panforge_content_width() {
	$GLOBALS['content_width'] = 1200; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
}
add_action( 'after_setup_theme', 'panforge_content_width', 0 );

/**
 * Front-end assets.
 */
function panforge_assets() {
	wp_enqueue_style( 'panforge-fonts', 'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=IBM+Plex+Mono:wght@400;500&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'panforge', get_stylesheet_uri(), array( 'panforge-fonts' ), PANFORGE_VERSION );
	wp_enqueue_script( 'panforge', get_template_directory_uri() . '/assets/js/theme.js', array(), PANFORGE_VERSION, true );
	wp_localize_script(
		'panforge',
		'PanforgeData',
		array(
			'compareUrl' => panforge_page_url_by_template( 'page-templates/template-compare.php', home_url( '/compare/' ) ),
			'compareMax' => 4,
			'i18n'       => array(
				'compare'   => __( 'Compare', 'panforge' ),
				'comparing' => __( 'Comparing', 'panforge' ),
				'compareNow'=> __( 'Compare now', 'panforge' ),
				'clear'     => __( 'Clear', 'panforge' ),
				'limit'     => __( 'You can compare up to 4 products.', 'panforge' ),
				'tray'      => __( 'Products selected for comparison', 'panforge' ),
			),
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'panforge_assets' );

/**
 * Preconnect for Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function panforge_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'panforge_resource_hints', 10, 2 );

/**
 * Widget areas.
 */
function panforge_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra widgets)', 'panforge' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional widgets shown under the built-in Panforge filters on shop and category pages.', 'panforge' ),
			'before_widget' => '<div id="%1$s" class="pf-filter-group widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'panforge_widgets' );

/**
 * SVG favicon fallback when no Site Icon is set, plus theme colour.
 */
function panforge_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/logo-mark.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#22201d">' . "\n";
}
add_action( 'wp_head', 'panforge_favicon', 2 );

/**
 * Excerpt length for cards.
 *
 * @return int
 */
function panforge_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'panforge_excerpt_length' );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function panforge_body_class( $classes ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'pf-no-wc';
	}
	return $classes;
}
add_filter( 'body_class', 'panforge_body_class' );

/**
 * Nudge to install the companion plugin.
 */
function panforge_admin_notice() {
	if ( function_exists( 'panforge_core_run_demo' ) || defined( 'PANFORGE_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-info"><p>' . esc_html__( 'Panforge works best with WooCommerce and the Panforge Core plugin (booking, pricing, reviews, compare, order tracking and the one-click demo store).', 'panforge' ) . '</p></div>';
}
add_action( 'admin_notices', 'panforge_admin_notice' );
