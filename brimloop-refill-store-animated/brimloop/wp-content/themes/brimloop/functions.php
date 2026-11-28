<?php
/**
 * Brimloop theme bootstrap.
 *
 * @package Brimloop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRIMLOOP_VERSION', '1.1.0' );
define( 'BRIMLOOP_DIR', get_template_directory() );
define( 'BRIMLOOP_URI', get_template_directory_uri() );

require_once BRIMLOOP_DIR . '/inc/template-tags.php';
require_once BRIMLOOP_DIR . '/inc/illustrations.php';
require_once BRIMLOOP_DIR . '/inc/customizer.php';
require_once BRIMLOOP_DIR . '/inc/seo.php';
require_once BRIMLOOP_DIR . '/inc/brand-nav.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once BRIMLOOP_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function brimloop_setup() {
	load_theme_textdomain( 'brimloop', BRIMLOOP_DIR . '/languages' );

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

	add_image_size( 'brimloop-card', 640, 800, true );
	add_image_size( 'brimloop-wide', 1200, 750, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'brimloop' ),
			'footer-shop' => __( 'Footer: Shop', 'brimloop' ),
			'footer-help' => __( 'Footer: Help', 'brimloop' ),
		)
	);
}
add_action( 'after_setup_theme', 'brimloop_setup' );

/**
 * Content width for embeds.
 */
function brimloop_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'brimloop_content_width', 0 );

/**
 * Widget areas.
 */
function brimloop_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'brimloop' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional filter widgets shown below the built-in catalogue filters.', 'brimloop' ),
			'before_widget' => '<section id="%1$s" class="filter-group widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'brimloop_widgets_init' );

/**
 * Front-end assets.
 */
function brimloop_assets() {
	wp_enqueue_style(
		'brimloop-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'brimloop', get_stylesheet_uri(), array( 'brimloop-fonts' ), BRIMLOOP_VERSION );

	wp_enqueue_script( 'brimloop', BRIMLOOP_URI . '/assets/js/theme.js', array(), BRIMLOOP_VERSION, true );
	wp_localize_script(
		'brimloop',
		'BrimloopData',
		array(
			'compareUrl' => brimloop_page_url( 'compare' ),
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'quiz'       => brimloop_quiz_targets(),
			'i18n'       => array(
				'compare'    => __( 'Compare', 'brimloop' ),
				'compareNow' => __( 'Compare products', 'brimloop' ),
				'selected'   => __( 'selected', 'brimloop' ),
				'clear'      => __( 'Clear', 'brimloop' ),
				'maxCompare' => __( 'You can compare up to 4 products at a time.', 'brimloop' ),
				'taken'      => __( 'booked', 'brimloop' ),
				'quizNeed'   => __( 'Pick one answer for each question.', 'brimloop' ),
			),
		)
	);

	// Motion layer (animated edition).
	wp_enqueue_style( 'brimloop-motion', BRIMLOOP_URI . '/assets/css/motion.css', array( 'brimloop' ), BRIMLOOP_VERSION );
	wp_enqueue_script( 'brimloop-motion', BRIMLOOP_URI . '/assets/js/motion.js', array( 'brimloop' ), BRIMLOOP_VERSION, true );
	wp_localize_script(
		'brimloop-motion',
		'BrimloopMotion',
		array(
			'pause'  => __( 'Pause animations', 'brimloop' ),
			'play'   => __( 'Play animations', 'brimloop' ),
			'skip'   => __( 'Skip intro', 'brimloop' ),
			'mixing' => __( 'Mixing your refills…', 'brimloop' ),
			'done'   => array(
				'booked' => __( 'Request sent', 'brimloop' ),
				'joined' => __( 'You are on the list', 'brimloop' ),
				'found'  => __( 'Order found', 'brimloop' ),
				'added'  => __( 'Added to your bag', 'brimloop' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'brimloop_assets' );

/**
 * Motion boot script: runs before paint so the intro and initial states never flash.
 * Motion is skipped for prefers-reduced-motion and when the visitor paused it.
 * If motion.js has not started 4.5s in (or shortly after the page finishes loading on a slow
 * connection, 10.5s at most), everything falls back to the static design.
 */
function brimloop_motion_boot() {
	?>
	<script>
	(function (d, w) {
		var h = d.documentElement, off = false, seen = false, pour = false;
		try { off = w.localStorage.getItem('blMotion') === 'off'; } catch (e) {}
		if (off || (w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches)) { return; }
		try { seen = w.sessionStorage.getItem('blIntro') === '1'; pour = w.sessionStorage.getItem('blPour') === '1'; } catch (e) {}
		h.classList.add('bl-motion');
		if (pour) { h.classList.add('bl-pour-in'); } else if (!seen) { h.classList.add('bl-intro'); }
		function fail() { if (!h.classList.contains('bl-ready')) { h.classList.remove('bl-motion', 'bl-intro', 'bl-pour-in'); } }
		w.setTimeout(function () {
			if (d.readyState === 'complete') { fail(); return; }
			w.addEventListener('load', function () { w.setTimeout(fail, 400); });
			w.setTimeout(fail, 6000);
		}, 4500);
	})(document, window);
	</script>
	<?php
}
add_action( 'wp_head', 'brimloop_motion_boot', 1 );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function brimloop_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'brimloop_resource_hints', 10, 2 );

/**
 * SVG favicon when no Site Icon is set.
 */
function brimloop_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( BRIMLOOP_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#173b36">' . "\n";
}
add_action( 'wp_head', 'brimloop_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function brimloop_body_classes( $classes ) {
	if ( brimloop_opt( 'announcement' ) ) {
		$classes[] = 'has-announcement';
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'brimloop_body_classes' );

/**
 * Shorter excerpts.
 *
 * @return int
 */
function brimloop_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'brimloop_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function brimloop_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'brimloop_excerpt_more' );

/**
 * Archive titles without the "Category:" prefix.
 *
 * @param string $title Title.
 * @return string
 */
function brimloop_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'brimloop_archive_title' );
