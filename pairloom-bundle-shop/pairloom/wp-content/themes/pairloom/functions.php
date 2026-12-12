<?php
/**
 * Pairloom theme setup.
 *
 * @package Pairloom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PAIRLOOM_VERSION', '1.0.0' );
define( 'PAIRLOOM_DIR', get_template_directory() );
define( 'PAIRLOOM_URI', get_template_directory_uri() );

require PAIRLOOM_DIR . '/inc/template-tags.php';
require PAIRLOOM_DIR . '/inc/customizer.php';
require PAIRLOOM_DIR . '/inc/seo.php';
if ( class_exists( 'WooCommerce' ) ) {
	require PAIRLOOM_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'pairloom', PAIRLOOM_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 64,
				'width'       => 220,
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
		add_theme_support(
			'editor-color-palette',
			array(
				array(
					'name'  => __( 'Ink', 'pairloom' ),
					'slug'  => 'ink',
					'color' => '#16231f',
				),
				array(
					'name'  => __( 'Spruce', 'pairloom' ),
					'slug'  => 'spruce',
					'color' => '#1e5b4a',
				),
				array(
					'name'  => __( 'Persimmon', 'pairloom' ),
					'slug'  => 'persimmon',
					'color' => '#c8441f',
				),
				array(
					'name'  => __( 'Cobalt', 'pairloom' ),
					'slug'  => 'cobalt',
					'color' => '#3557d6',
				),
				array(
					'name'  => __( 'Paper', 'pairloom' ),
					'slug'  => 'paper',
					'color' => '#f5f0e7',
				),
			)
		);
		add_image_size( 'pairloom-card', 720, 540, true );
		register_nav_menus(
			array(
				'primary'        => __( 'Primary', 'pairloom' ),
				'footer-shop'    => __( 'Footer: shop', 'pairloom' ),
				'footer-help'    => __( 'Footer: help', 'pairloom' ),
				'footer-company' => __( 'Footer: company', 'pairloom' ),
			)
		);
		add_post_type_support( 'page', 'excerpt' );
	}
);

/**
 * Content width.
 */
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 760;
	},
	0
);

/**
 * Google Fonts URL.
 *
 * @return string
 */
function pairloom_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap';
}

/**
 * Styles and scripts.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'pairloom-fonts', pairloom_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'pairloom', get_stylesheet_uri(), array( 'pairloom-fonts' ), (string) filemtime( PAIRLOOM_DIR . '/style.css' ) );
		wp_enqueue_script( 'pairloom', PAIRLOOM_URI . '/assets/js/theme.js', array(), (string) filemtime( PAIRLOOM_DIR . '/assets/js/theme.js' ), true );
		wp_localize_script(
			'pairloom',
			'pairloomData',
			array(
				'compareUrl' => function_exists( 'pairloom_page_url' ) ? pairloom_page_url( 'compare' ) : '',
				'i18n'       => array(
					'compare'     => __( 'Compare', 'pairloom' ),
					'compareN'    => __( 'Compare %d Pairs', 'pairloom' ),
					'clear'       => __( 'Clear', 'pairloom' ),
					'remove'      => __( 'Remove %s', 'pairloom' ),
					'max'         => __( 'You can compare up to 3 Pairs.', 'pairloom' ),
					'added'       => __( '%s added to compare.', 'pairloom' ),
					'chooseDate'  => __( 'Choose a date first', 'pairloom' ),
					'chooseTime'  => __( 'Choose a time', 'pairloom' ),
					'noSlots'     => __( 'No times left that day', 'pairloom' ),
					'closed'      => __( 'Closed that day', 'pairloom' ),
					'loading'     => __( 'Loading times…', 'pairloom' ),
					'taken'       => __( '(taken)', 'pairloom' ),
					'shipsBy'     => __( 'Order today, ships by %s', 'pairloom' ),
				),
			)
		);
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! is_singular( 'product' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Preconnect to font hosts.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}
		return $urls;
	},
	10,
	2
);

/**
 * Favicon fallback when no Site Icon is set.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( PAIRLOOM_URI . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		}
		echo '<meta name="theme-color" content="#1e5b4a">' . "\n";
	},
	2
);

/**
 * Body classes.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page_template() ) {
			$classes[] = 'pl-has-template';
		}
		if ( get_theme_mod( 'pairloom_announcement', pairloom_default( 'announcement' ) ) ) {
			$classes[] = 'pl-has-announcement';
		}
		return $classes;
	}
);

/**
 * Excerpt length and "more".
 */
add_filter(
	'excerpt_length',
	function () {
		return 26;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Footer widget area (optional).
 */
add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => __( 'Blog sidebar', 'pairloom' ),
				'id'            => 'sidebar-blog',
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
);

/**
 * Flag JS support before first paint (scroll-reveal styles depend on it).
 */
add_action(
	'wp_head',
	function () {
		echo "<script>document.documentElement.className+=' pl-js';</script>\n";
	},
	1
);
