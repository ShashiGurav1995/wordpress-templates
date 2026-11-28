<?php
/**
 * Seedlark theme functions.
 *
 * @package Seedlark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SEEDLARK_VERSION', '1.1.0' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus and image sizes.
 */
function seedlark_setup() {
	load_theme_textdomain( 'seedlark', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 104,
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
			'primary' => __( 'Primary menu (category bar)', 'seedlark' ),
			'footer'  => __( 'Footer — Help links', 'seedlark' ),
		)
	);

	add_image_size( 'seedlark-card', 640, 400, true );
	add_post_type_support( 'page', 'excerpt' ); // Page excerpts double as meta descriptions.
}
add_action( 'after_setup_theme', 'seedlark_setup' );

/**
 * Front-end assets.
 */
function seedlark_assets() {
	wp_enqueue_style( 'seedlark-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Manrope:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'seedlark', get_stylesheet_uri(), array( 'seedlark-fonts' ), SEEDLARK_VERSION );
	wp_enqueue_script( 'seedlark', get_template_directory_uri() . '/assets/js/theme.js', array(), SEEDLARK_VERSION, true );
	// Motion edition: animation layer (loads after the base styles/scripts, adds nothing when motion is off).
	wp_enqueue_style( 'seedlark-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'seedlark' ), SEEDLARK_VERSION );
	wp_enqueue_script( 'seedlark-motion', get_template_directory_uri() . '/assets/js/motion.js', array( 'seedlark' ), SEEDLARK_VERSION, true );
	wp_localize_script(
		'seedlark',
		'SeedlarkData',
		array(
			'compareUrl' => seedlark_page_url_by_template( 'page-templates/template-compare.php', home_url( '/compare/' ) ),
			'compareMax' => 4,
			'i18n'       => array(
				'compare'   => __( 'Compare', 'seedlark' ),
				'comparing' => __( 'Comparing', 'seedlark' ),
				'limit'     => __( 'You can compare up to 4 products.', 'seedlark' ),
				'view'      => _x( 'View', 'cursor label', 'seedlark' ),
				'read'      => _x( 'Read', 'cursor label', 'seedlark' ),
				'add'       => _x( 'Add', 'cursor label', 'seedlark' ),
			),
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'seedlark_assets' );

/**
 * Preconnect for Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function seedlark_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'seedlark_resource_hints', 10, 2 );

/**
 * Widget areas.
 */
function seedlark_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra widgets)', 'seedlark' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional widgets shown under the built-in Seedlark filters on shop and category pages.', 'seedlark' ),
			'before_widget' => '<div id="%1$s" class="sl-filter-group widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'seedlark_widgets' );

/**
 * SVG favicon fallback when no Site Icon is set.
 */
function seedlark_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/logo-mark.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#1f3b2d">' . "\n";
}
add_action( 'wp_head', 'seedlark_favicon', 2 );

/**
 * Excerpt length for cards.
 *
 * @return int
 */
function seedlark_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'seedlark_excerpt_length' );
