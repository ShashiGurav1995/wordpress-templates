<?php
/**
 * Boomyard theme setup.
 *
 * @package Boomyard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOOMYARD_VERSION', '1.1.0' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/search.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/customizer.php';

/**
 * Theme supports, menus and image sizes.
 */
add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'boomyard', get_template_directory() . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'custom-logo', array( 'height' => 48, 'width' => 200, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		register_nav_menus(
			array(
				'primary'     => __( 'Primary', 'boomyard' ),
				'footer_buy'  => __( 'Footer: buy', 'boomyard' ),
				'footer_sell' => __( 'Footer: sell', 'boomyard' ),
				'footer_help' => __( 'Footer: help', 'boomyard' ),
			)
		);
		add_image_size( 'by-card', 600, 450, true );
		add_image_size( 'by-large', 1200, 900, true );
		add_image_size( 'by-wide', 1400, 860, true );
	}
);

/**
 * Styles and scripts.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'boomyard-fonts', 'https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,100..900;1,100,400&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'boomyard', get_stylesheet_uri(), array(), BOOMYARD_VERSION );
		wp_enqueue_style( 'boomyard-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'boomyard' ), BOOMYARD_VERSION );
		wp_enqueue_script( 'boomyard', get_template_directory_uri() . '/assets/js/theme.js', array(), BOOMYARD_VERSION, true );
		wp_enqueue_script( 'boomyard-motion', get_template_directory_uri() . '/assets/js/motion.js', array( 'boomyard' ), BOOMYARD_VERSION, true );
		wp_localize_script(
			'boomyard',
			'BoomyardTheme',
			array(
				'compareUrl' => function_exists( 'boomyard_page_url' ) ? boomyard_page_url( 'compare' ) : home_url( '/' ),
				'i18n'       => array(
					'compare'  => __( 'Compare', 'boomyard' ),
					'compareN' => __( 'Compare %d instruments', 'boomyard' ),
					'clear'    => __( 'Clear', 'boomyard' ),
					'max'      => __( 'You can compare up to 4 instruments.', 'boomyard' ),
				),
			)
		);
		if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Preconnect to Google Fonts.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $type ) {
		if ( 'preconnect' === $type ) {
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

/**
 * Favicon when no site icon is set.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		}
		echo '<meta name="theme-color" content="#0e3a33">' . "\n";
	},
	2
);

/**
 * Motion switch. Runs before first paint so animated elements never flash:
 * adds by-motion unless the visitor prefers reduced motion, and by-intro-on
 * on the first page of a visit so the tuning intro plays once.
 */
add_action(
	'wp_head',
	function () {
		echo "<script>(function(d){try{if(window.matchMedia('(prefers-reduced-motion: reduce)').matches){return;}d.classList.add('by-motion');if(!sessionStorage.getItem('byIntro')){d.classList.add('by-intro-on');d.style.setProperty('--by-start','1250ms');}}catch(e){}})(document.documentElement);</script>\n";
		echo "<style>.by-intro{display:none}.by-intro-on .by-intro{display:grid}</style>\n";
	},
	1
);

/**
 * The tuning intro: the mark draws itself, then the curtain lifts.
 */
add_action(
	'wp_body_open',
	function () {
		if ( is_admin() || is_customize_preview() ) {
			return;
		}
		$word = strtolower( get_bloginfo( 'name' ) );
		echo '<div class="by-intro" aria-hidden="true"><div>' . boomyard_mark( 110 ) . '<span class="by-intro__word"><span>' . esc_html( $word ) . '</span></span></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	1
);

/**
 * Body classes.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page_template( 'page-templates/template-app.php' ) ) {
			$classes[] = 'is-app';
		}
		return $classes;
	}
);

/**
 * Excerpt length and more text.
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
 * Show a notice in wp-admin when the companion plugin is missing.
 */
add_action(
	'admin_notices',
	function () {
		if ( ! function_exists( 'boomyard_listing' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'The Boomyard theme needs the Boomyard Core plugin for listings, accounts, deals and messages. Activate it in Plugins.', 'boomyard' ) . '</p></div>';
		}
	}
);
