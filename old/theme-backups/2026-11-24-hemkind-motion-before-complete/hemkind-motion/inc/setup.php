<?php
/**
 * Theme supports, menus, widget areas and assets.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and menus.
 */
function hemkind_setup() {
	load_theme_textdomain( 'hemkind', HEMKIND_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 200,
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
				'default_columns' => 3,
				'default_rows'    => 4,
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
			'primary' => __( 'Primary navigation', 'hemkind' ),
			'footer'  => __( 'Footer help links', 'hemkind' ),
		)
	);
}
add_action( 'after_setup_theme', 'hemkind_setup' );

/**
 * Widget areas.
 */
function hemkind_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Extra shop filters', 'hemkind' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional WooCommerce filter blocks shown below the built-in adaptive filters.', 'hemkind' ),
			'before_widget' => '<section class="hk-filter-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="hk-filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'hemkind_widgets' );

/**
 * Front-end styles and scripts.
 */
function hemkind_assets() {
	wp_enqueue_style(
		'hemkind-fonts',
		'https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'hemkind', HEMKIND_URI . '/style.css', array( 'hemkind-fonts' ), HEMKIND_VERSION );

	wp_enqueue_script( 'hemkind', HEMKIND_URI . '/assets/js/theme.js', array(), HEMKIND_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script(
		'hemkind',
		'hemkindData',
		array(
			'compareUrl' => hemkind_url( 'compare' ),
			'maxCompare' => 4,
			'i18n'       => array(
				'compare'      => __( 'Compare', 'hemkind' ),
				'added'        => __( 'Added to compare', 'hemkind' ),
				'compareNow'   => __( 'Compare now', 'hemkind' ),
				'clear'        => __( 'Clear', 'hemkind' ),
				'maxReached'   => __( 'You can compare up to 4 items.', 'hemkind' ),
				'selected'     => __( 'selected', 'hemkind' ),
				'closeFilters' => __( 'Close filters', 'hemkind' ),
			),
		)
	);

	if ( is_front_page() && wp_script_is( 'wc-add-to-cart', 'registered' ) ) {
		wp_enqueue_script( 'wc-add-to-cart' );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'hemkind_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function hemkind_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'hemkind_resource_hints', 10, 2 );

/**
 * Apply saved accessibility preferences before first paint (prevents a flash of default sizing).
 */
function hemkind_a11y_boot() {
	$js = "(function(d){var c=d.documentElement.classList,p={};try{p=JSON.parse(localStorage.getItem('hemkindA11y')||'{}');if(p.text)c.add('hk-text-'+p.text);if(p.contrast)c.add('hk-contrast');if(p.motion)c.add('hk-reduce-motion');if(p.links)c.add('hk-underline');}catch(e){}if(!p.motion&&!(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches))c.add('hk-motion');})(document);";
	wp_print_inline_script_tag( $js );
}
add_action( 'wp_head', 'hemkind_a11y_boot', 1 );

/**
 * SVG favicon fallback when no Site Icon is set.
 */
function hemkind_favicon() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( HEMKIND_URI . '/assets/img/favicon.svg' ) );
	}
}
add_action( 'wp_head', 'hemkind_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function hemkind_body_classes( $classes ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'hk-no-wc';
	}
	if ( is_page_template() ) {
		$classes[] = 'hk-landing';
	}
	return $classes;
}
add_filter( 'body_class', 'hemkind_body_classes' );

/**
 * Shorter excerpts for cards.
 *
 * @return int
 */
function hemkind_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'hemkind_excerpt_length' );
