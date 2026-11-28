<?php
/**
 * Benchwren theme bootstrap.
 *
 * @package Benchwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BENCHWREN_VERSION', '1.2.0' );
define( 'BENCHWREN_DIR', get_template_directory() );
define( 'BENCHWREN_URI', get_template_directory_uri() );

require_once BENCHWREN_DIR . '/inc/template-tags.php';
require_once BENCHWREN_DIR . '/inc/illustrations.php';
require_once BENCHWREN_DIR . '/inc/customizer.php';
require_once BENCHWREN_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once BENCHWREN_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function benchwren_setup() {
	load_theme_textdomain( 'benchwren', BENCHWREN_DIR . '/languages' );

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

	add_image_size( 'benchwren-card', 640, 800, true );
	add_image_size( 'benchwren-wide', 1200, 750, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'benchwren' ),
			'footer-shop' => __( 'Footer: Shop', 'benchwren' ),
			'footer-help' => __( 'Footer: Help', 'benchwren' ),
		)
	);
}
add_action( 'after_setup_theme', 'benchwren_setup' );

/**
 * Content width for embeds.
 */
function benchwren_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'benchwren_content_width', 0 );

/**
 * Widget areas.
 */
function benchwren_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'benchwren' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional filter widgets shown below the built-in catalogue filters.', 'benchwren' ),
			'before_widget' => '<section id="%1$s" class="filter-group widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'benchwren_widgets_init' );

/**
 * Front-end assets.
 */
function benchwren_assets() {
	wp_enqueue_style(
		'benchwren-fonts',
		'https://fonts.googleapis.com/css2?family=Young+Serif&family=Figtree:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'benchwren', get_stylesheet_uri(), array( 'benchwren-fonts' ), BENCHWREN_VERSION );

	wp_enqueue_script( 'benchwren', BENCHWREN_URI . '/assets/js/theme.js', array(), BENCHWREN_VERSION, true );
	wp_localize_script(
		'benchwren',
		'BenchwrenData',
		array(
			'compareUrl' => benchwren_page_url( 'compare' ),
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'quiz'       => benchwren_quiz_targets(),
			'i18n'       => array(
				'compare'    => __( 'Compare', 'benchwren' ),
				'compareNow' => __( 'Compare kits', 'benchwren' ),
				'selected'   => __( 'selected', 'benchwren' ),
				'clear'      => __( 'Clear', 'benchwren' ),
				'maxCompare' => __( 'You can compare up to 4 kits at a time.', 'benchwren' ),
				'taken'      => __( 'booked', 'benchwren' ),
				'quizNeed'   => __( 'Pick one answer for each question.', 'benchwren' ),
			),
		)
	);

	// Motion layer (animated edition).
	wp_enqueue_style( 'benchwren-motion', BENCHWREN_URI . '/assets/css/motion.css', array( 'benchwren' ), BENCHWREN_VERSION );
	wp_enqueue_script( 'benchwren-motion', BENCHWREN_URI . '/assets/js/motion.js', array( 'benchwren' ), BENCHWREN_VERSION, true );
	wp_localize_script(
		'benchwren-motion',
		'BenchwrenMotion',
		array(
			'pause'   => __( 'Pause animations', 'benchwren' ),
			'play'    => __( 'Play animations', 'benchwren' ),
			'skip'    => __( 'Skip intro', 'benchwren' ),
			'patches' => array(
				'booked' => __( 'Seat requested', 'benchwren' ),
				'joined' => __( 'You are on the list', 'benchwren' ),
				'found'  => __( 'Order found', 'benchwren' ),
				'placed' => __( 'Order placed', 'benchwren' ),
			),
			'exploded' => __( 'Exploded view', 'benchwren' ),
			'packed'   => __( 'Packed! Finding your kits…', 'benchwren' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'benchwren_assets' );

/**
 * Motion boot script: runs before paint so the intro and initial states never flash.
 * Motion is skipped for prefers-reduced-motion and when the visitor paused it.
 * If motion.js has not started within 4.5s, everything falls back to the static design.
 */
function benchwren_motion_boot() {
	?>
	<script>
	(function (d, w) {
		var h = d.documentElement, off = false, seen = false, flap = false;
		try { off = w.localStorage.getItem('bwMotion') === 'off'; } catch (e) {}
		if (off || (w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches)) { return; }
		try { seen = w.sessionStorage.getItem('bwIntro') === '1'; flap = w.sessionStorage.getItem('bwFlap') === '1'; } catch (e) {}
		h.classList.add('bw-motion');
		if (flap) { h.classList.add('bw-flaps-in'); } else if (!seen) { h.classList.add('bw-intro'); }
		w.setTimeout(function () {
			if (!h.classList.contains('bw-ready')) { h.classList.remove('bw-motion', 'bw-intro', 'bw-flaps-in'); }
		}, 4500);
	})(document, window);
	</script>
	<?php
}
add_action( 'wp_head', 'benchwren_motion_boot', 1 );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function benchwren_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'benchwren_resource_hints', 10, 2 );

/**
 * SVG favicon when no Site Icon is set.
 */
function benchwren_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( BENCHWREN_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#1d2a24">' . "\n";
}
add_action( 'wp_head', 'benchwren_favicon', 2 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function benchwren_body_classes( $classes ) {
	if ( benchwren_opt( 'announcement' ) ) {
		$classes[] = 'has-announcement';
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'benchwren_body_classes' );

/**
 * Shorter excerpts.
 *
 * @return int
 */
function benchwren_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'benchwren_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function benchwren_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'benchwren_excerpt_more' );

/**
 * Archive titles without the "Category:" prefix.
 *
 * @param string $title Title.
 * @return string
 */
function benchwren_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'benchwren_archive_title' );
