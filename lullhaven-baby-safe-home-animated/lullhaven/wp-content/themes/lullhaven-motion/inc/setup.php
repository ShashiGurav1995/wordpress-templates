<?php
/**
 * Theme setup: supports, menus, widget areas, image sizes, plugin bridges.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports and menus.
 */
function lullhaven_setup() {
	load_theme_textdomain( 'lullhaven-motion', LULLHAVEN_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/editor.css' ) );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 280,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_post_type_support( 'page', 'excerpt' ); // Excerpts power landing-page heroes and meta descriptions.

	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => __( 'Ink', 'lullhaven-motion' ),
				'slug'  => 'ink',
				'color' => '#1d2f2e',
			),
			array(
				'name'  => __( 'Haven teal', 'lullhaven-motion' ),
				'slug'  => 'teal',
				'color' => '#24564f',
			),
			array(
				'name'  => __( 'Sage mist', 'lullhaven-motion' ),
				'slug'  => 'sage',
				'color' => '#e3eee7',
			),
			array(
				'name'  => __( 'Cream', 'lullhaven-motion' ),
				'slug'  => 'cream',
				'color' => '#fbf7f0',
			),
			array(
				'name'  => __( 'Peach', 'lullhaven-motion' ),
				'slug'  => 'peach',
				'color' => '#f6c9a8',
			),
			array(
				'name'  => __( 'Clay', 'lullhaven-motion' ),
				'slug'  => 'clay',
				'color' => '#b94f31',
			),
		)
	);

	register_nav_menus(
		array(
			'primary'        => __( 'Primary (categories)', 'lullhaven-motion' ),
			'utility'        => __( 'Utility links (header right)', 'lullhaven-motion' ),
			'footer_shop'    => __( 'Footer — Shop', 'lullhaven-motion' ),
			'footer_help'    => __( 'Footer — Help', 'lullhaven-motion' ),
			'footer_company' => __( 'Footer — Company', 'lullhaven-motion' ),
		)
	);

	add_image_size( 'lullhaven-card', 720, 480, true );
	add_image_size( 'lullhaven-hero', 1600, 1200, true );
}
add_action( 'after_setup_theme', 'lullhaven_setup' );

/**
 * Content width.
 */
function lullhaven_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'lullhaven_content_width', 760 ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}
add_action( 'after_setup_theme', 'lullhaven_content_width', 0 );

/**
 * Widget areas.
 */
function lullhaven_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (fallback)', 'lullhaven-motion' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Used on shop pages only when the Lullhaven Core plugin is not active.', 'lullhaven-motion' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Journal sidebar', 'lullhaven-motion' ),
			'id'            => 'journal',
			'description'   => __( 'Shown beside single journal posts.', 'lullhaven-motion' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'lullhaven_widgets_init' );

/**
 * Give Lullhaven Core the theme's email logo and default share image.
 */
add_filter(
	'lhc_email_logo_url',
	function () {
		return LULLHAVEN_URI . '/assets/images/logo-email.png';
	}
);
add_filter(
	'lhc_schema_logo',
	function () {
		return LULLHAVEN_URI . '/assets/images/logo-email.png';
	}
);
add_filter(
	'lhc_home_description',
	function () {
		return lullhaven_mod( 'lh_seo_home_description' );
	}
);
add_filter(
	'lhc_default_share_image',
	function ( $image ) {
		return $image ? $image : LULLHAVEN_URI . '/assets/images/og-default.jpg';
	}
);

/**
 * SVG favicon fallback when no Site Icon is set.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( LULLHAVEN_URI . '/assets/images/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
		}
		echo '<meta name="theme-color" content="#24564f">' . "\n";
	},
	2
);

/**
 * Admin notice recommending the companion plugin.
 */
add_action(
	'admin_notices',
	function () {
		if ( function_exists( 'lhc_render_filters' ) || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->id, array( 'themes', 'dashboard' ), true ) ) {
			echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__( 'Lullhaven works best with WooCommerce and the bundled Lullhaven Core plugin (safety filters, compare, booking, shipped status, reviews and demo store). Upload lullhaven-core from the theme package under Plugins → Add New.', 'lullhaven-motion' ) . '</p></div>';
		}
	}
);

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function lullhaven_body_classes( $classes ) {
	if ( is_page_template( 'templates/landing.php' ) ) {
		$classes[] = 'is-landing';
	}
	if ( ! is_singular() ) {
		$classes[] = 'is-listing';
	}
	return $classes;
}
add_filter( 'body_class', 'lullhaven_body_classes' );

/**
 * Shorter, friendlier excerpts.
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
