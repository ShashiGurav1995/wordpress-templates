<?php
/**
 * Plumbline theme bootstrap.
 *
 * @package Plumbline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PLUMBLINE_VERSION', '1.1.0' );
define( 'PLUMBLINE_DIR', get_template_directory() );
define( 'PLUMBLINE_URI', get_template_directory_uri() );

require_once PLUMBLINE_DIR . '/inc/template-tags.php';
require_once PLUMBLINE_DIR . '/inc/customizer.php';
require_once PLUMBLINE_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once PLUMBLINE_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function plumbline_setup() {
	load_theme_textdomain( 'plumbline', PLUMBLINE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 88,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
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

	add_image_size( 'plumbline-card', 640, 800, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'plumbline' ),
			'footer-shop' => __( 'Footer — Shop', 'plumbline' ),
			'footer-help' => __( 'Footer — Help', 'plumbline' ),
		)
	);
}
add_action( 'after_setup_theme', 'plumbline_setup' );

/**
 * Content width for embeds.
 */
function plumbline_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'plumbline_content_width', 0 );

/**
 * Widget areas.
 */
function plumbline_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'plumbline' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional WooCommerce filter widgets/blocks shown under the built-in catalogue filters.', 'plumbline' ),
			'before_widget' => '<section id="%1$s" class="shop-filter widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'plumbline_widgets_init' );

/**
 * Front-end assets.
 */
function plumbline_assets() {
	wp_enqueue_style(
		'plumbline-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400&family=Manrope:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'plumbline', get_stylesheet_uri(), array( 'plumbline-fonts' ), PLUMBLINE_VERSION );

	wp_enqueue_script( 'plumbline', PLUMBLINE_URI . '/assets/js/theme.js', array(), PLUMBLINE_VERSION, true );
	wp_localize_script(
		'plumbline',
		'PlumblineData',
		array(
			'compareUrl' => plumbline_page_url( 'compare' ),
			'bookingUrl' => plumbline_page_url( 'booking' ),
			'quiz'       => plumbline_quiz_targets(),
			'i18n'       => array(
				'compare'      => __( 'Compare', 'plumbline' ),
				'compareNow'   => __( 'Compare now', 'plumbline' ),
				'selected'     => __( 'selected', 'plumbline' ),
				'clear'        => __( 'Clear', 'plumbline' ),
				'maxCompare'   => __( 'You can compare up to 4 products at a time.', 'plumbline' ),
				'fitGood'      => __( 'Great fit — you sit comfortably inside the designed range.', 'plumbline' ),
				'fitEdge'      => __( 'Works, but you are near the edge of the range. A fit session can confirm.', 'plumbline' ),
				'fitOut'       => __( 'Outside the designed range — see similar options or book a free fit session.', 'plumbline' ),
				'enterHeight'  => __( 'Enter your height to check fit.', 'plumbline' ),
			),
		)
	);

	// Motion edition layer.
	wp_enqueue_style( 'plumbline-motion', PLUMBLINE_URI . '/assets/css/motion.css', array( 'plumbline' ), PLUMBLINE_VERSION );
	wp_enqueue_script( 'plumbline-motion', PLUMBLINE_URI . '/assets/js/motion.js', array( 'plumbline' ), PLUMBLINE_VERSION, true );
	wp_localize_script(
		'plumbline-motion',
		'PlumblineMotion',
		array(
			'motionOn'  => __( 'Motion: on', 'plumbline' ),
			'motionOff' => __( 'Motion: off', 'plumbline' ),
			'aligned'   => __( 'Aligned', 'plumbline' ),
			'tilted'    => __( 'Level me', 'plumbline' ),
			'view'      => __( 'View', 'plumbline' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'plumbline_assets' );

/**
 * Motion flag, printed first in <head> so initial animation states never flash.
 * Adds .pl-motion unless the visitor prefers reduced motion or switched motion off,
 * and .pl-loaded-before so the preloader only plays once per browser session.
 */
function plumbline_motion_flag() {
	echo "<script>(function(d){var off=false,seen=false;try{off=localStorage.getItem('pl-motion')==='off';seen=!!sessionStorage.getItem('pl-loaded');}catch(e){}var rm=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;if(!off&&!rm){d.documentElement.classList.add('pl-motion','pl-intro');setTimeout(function(){d.documentElement.classList.add('pl-ready');},6000);}if(seen){d.documentElement.classList.add('pl-loaded-before');}})(document);</script>\n";
}
add_action( 'wp_head', 'plumbline_motion_flag', 0 );

/**
 * Give the single-product gallery the same view-transition name as its shop card,
 * so the product image morphs between pages in supporting browsers.
 */
function plumbline_product_view_transition() {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$id = (int) get_queried_object_id();
		echo '<style>.single-product div.product .woocommerce-product-gallery{view-transition-name:pl-p-' . esc_attr( $id ) . '}</style>' . "\n";
	}
}
add_action( 'wp_head', 'plumbline_product_view_transition', 30 );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function plumbline_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'plumbline_resource_hints', 10, 2 );

/**
 * SVG favicon fallback when no Site Icon is set.
 */
function plumbline_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( PLUMBLINE_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#17181c">' . "\n";
}
add_action( 'wp_head', 'plumbline_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function plumbline_body_classes( $classes ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'plumbline_body_classes' );

/**
 * Excerpt length & more.
 */
add_filter(
	'excerpt_length',
	function () {
		return 24;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);
