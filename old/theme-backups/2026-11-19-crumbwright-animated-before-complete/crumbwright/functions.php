<?php
/**
 * Crumbwright theme functions.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRUMBWRIGHT_VERSION', '1.1.0' );

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus and image sizes.
 */
function crumbwright_setup() {
	load_theme_textdomain( 'crumbwright', get_template_directory() . '/languages' );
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
			'primary' => __( 'Primary menu (category bar)', 'crumbwright' ),
			'footer'  => __( 'Footer — Help links', 'crumbwright' ),
		)
	);

	add_image_size( 'crumbwright-card', 640, 400, true );
	add_post_type_support( 'page', 'excerpt' ); // Page excerpts double as meta descriptions.
}
add_action( 'after_setup_theme', 'crumbwright_setup' );

/**
 * Content width.
 */
function crumbwright_content_width() {
	$GLOBALS['content_width'] = 1200; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
}
add_action( 'after_setup_theme', 'crumbwright_content_width', 0 );

/**
 * Front-end assets.
 */
function crumbwright_assets() {
	wp_enqueue_style( 'crumbwright-fonts', 'https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Young+Serif&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'crumbwright', get_stylesheet_uri(), array( 'crumbwright-fonts' ), CRUMBWRIGHT_VERSION );
	wp_enqueue_script( 'crumbwright', get_template_directory_uri() . '/assets/js/theme.js', array(), CRUMBWRIGHT_VERSION, true );
	wp_localize_script(
		'crumbwright',
		'CrumbwrightData',
		array(
			'compareUrl' => crumbwright_page_url_by_template( 'page-templates/template-compare.php', home_url( '/compare/' ) ),
			'compareMax' => 4,
			'i18n'       => array(
				'compare'   => __( 'Compare', 'crumbwright' ),
				'comparing' => __( 'Comparing', 'crumbwright' ),
				'compareNow'=> __( 'Compare now', 'crumbwright' ),
				'clear'     => __( 'Clear', 'crumbwright' ),
				'limit'     => __( 'You can compare up to 4 products.', 'crumbwright' ),
				'tray'      => __( 'Products selected for comparison', 'crumbwright' ),
			),
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Motion edition: the "bakehouse physics" layer. It does nothing unless the <head> gate enabled motion.
	wp_enqueue_style( 'crumbwright-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'crumbwright' ), CRUMBWRIGHT_VERSION );
	wp_enqueue_script( 'crumbwright-motion', get_template_directory_uri() . '/assets/js/motion.js', array( 'crumbwright' ), CRUMBWRIGHT_VERSION, true );
	wp_localize_script(
		'crumbwright-motion',
		'CrumbwrightMotion',
		array(
			'announce' => array(
				__( 'Price per 100 g on every ingredient — compare fairly', 'crumbwright' ),
				__( 'New harvest einkorn just milled · Croissant class seats open', 'crumbwright' ),
			),
			'i18n'     => array(
				'pause'    => __( '⏸ Pause animations', 'crumbwright' ),
				'play'     => __( '▶ Play animations', 'crumbwright' ),
				'proofing' => __( 'Proofing', 'crumbwright' ),
				'ready'    => __( 'Ready! Back to top', 'crumbwright' ),
				'toTop'    => __( 'Back to top', 'crumbwright' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'crumbwright_assets' );

/**
 * Motion gate, printed first in <head> so no content flashes before it is staged.
 * Motion runs only when the visitor has not asked for reduced motion and has not paused it.
 * A fail-safe un-hides everything if the motion script has not started within 4.5 seconds.
 */
function crumbwright_motion_head() {
	$js = "(function(d,w){var r=d.documentElement,off=false;try{off=w.localStorage.getItem('cwMotion')==='off';}catch(e){}"
		. "if(off||!w.matchMedia||w.matchMedia('(prefers-reduced-motion: reduce)').matches){return;}"
		. "r.classList.add('cw-motion','cw-armed');"
		. "try{var s=w.sessionStorage;if(!s.getItem('cwIntro')){r.classList.add('cw-intro');s.setItem('cwIntro','1');}else if(s.getItem('cwNav')){r.classList.add('cw-arriving');}s.removeItem('cwNav');}catch(e){}"
		. "setTimeout(function(){if(!w.CW_MOTION_LIVE){r.classList.remove('cw-armed','cw-intro','cw-arriving');}},4500);"
		. "})(document,window);";
	wp_print_inline_script_tag( $js, array( 'id' => 'crumbwright-motion-gate' ) );
}
add_action( 'wp_head', 'crumbwright_motion_head', 1 );

/**
 * Preconnect for Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function crumbwright_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'crumbwright_resource_hints', 10, 2 );

/**
 * Widget areas.
 */
function crumbwright_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra widgets)', 'crumbwright' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional widgets shown under the built-in Crumbwright filters on shop and category pages.', 'crumbwright' ),
			'before_widget' => '<div id="%1$s" class="cw-filter-group widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'crumbwright_widgets' );

/**
 * SVG favicon fallback when no Site Icon is set, plus theme colour.
 */
function crumbwright_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_template_directory_uri() . '/assets/img/logo-mark.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#3b241a">' . "\n";
}
add_action( 'wp_head', 'crumbwright_favicon', 2 );

/**
 * Excerpt length for cards.
 *
 * @return int
 */
function crumbwright_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'crumbwright_excerpt_length' );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function crumbwright_body_class( $classes ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'cw-no-wc';
	}
	return $classes;
}
add_filter( 'body_class', 'crumbwright_body_class' );

/**
 * Nudge to install the companion plugin.
 */
function crumbwright_admin_notice() {
	if ( function_exists( 'crumbwright_core_run_demo' ) || defined( 'CRUMBWRIGHT_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-info"><p>' . esc_html__( 'Crumbwright works best with WooCommerce and the Crumbwright Core plugin (booking, pricing, reviews, compare, order tracking and the one-click demo store).', 'crumbwright' ) . '</p></div>';
}
add_action( 'admin_notices', 'crumbwright_admin_notice' );
