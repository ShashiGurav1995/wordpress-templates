<?php
/**
 * Cairnwild Outfitters theme functions.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CAIRNWILD_VERSION', '1.1.1' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/brand-nav.php';
require get_template_directory() . '/inc/motion.php';

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Theme setup.
 */
function cairnwild_setup() {
	load_theme_textdomain( 'cairnwild', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 52,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 2,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'    => __( 'Category bar (header)', 'cairnwild' ),
			'footer_shop' => __( 'Footer: Shop', 'cairnwild' ),
			'footer_help' => __( 'Footer: Help', 'cairnwild' ),
			'footer_about' => __( 'Footer: Company', 'cairnwild' ),
		)
	);
}
add_action( 'after_setup_theme', 'cairnwild_setup' );

/**
 * Widget areas.
 */
function cairnwild_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters', 'cairnwild' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional. Add WooCommerce filter widgets/blocks here to replace the built-in filters on shop and category pages.', 'cairnwild' ),
			'before_widget' => '<div id="%1$s" class="filter-block widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'cairnwild_widgets' );

/**
 * Front-end assets.
 */
function cairnwild_assets() {
	wp_enqueue_style( 'cairnwild-fonts', 'https://fonts.googleapis.com/css2?family=Archivo:wght@500;700;800;900&family=Inter:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'cairnwild', get_stylesheet_uri(), array( 'cairnwild-fonts' ), CAIRNWILD_VERSION );

	wp_enqueue_script( 'cairnwild', get_template_directory_uri() . '/assets/js/theme.js', array(), CAIRNWILD_VERSION, true );

	if ( class_exists( 'WooCommerce' ) ) {
		// Keeps the header count and the slide-out cart fresh on every page.
		wp_enqueue_script( 'wc-cart-fragments' );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'cairnwild_assets' );

/**
 * Preconnect to font + image hosts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function cairnwild_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://images.unsplash.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'cairnwild_resource_hints', 10, 2 );

/**
 * Favicon fallback (the cairn mark) until a Site Icon is set.
 */
function cairnwild_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#1e3a2f">' . "\n";
}
add_action( 'wp_head', 'cairnwild_favicon', 3 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function cairnwild_body_classes( $classes ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'cairnwild_body_classes' );

/**
 * Newsletter feedback flag (handled by Cairnwild Core).
 *
 * @return bool
 */
function cairnwild_newsletter_enabled() {
	return (bool) has_action( 'admin_post_nopriv_cairnwild_subscribe' );
}

/**
 * Excerpt length for cards.
 *
 * @return int
 */
function cairnwild_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'cairnwild_excerpt_length' );
