<?php
/**
 * Fettlebox theme bootstrap.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FETTLEBOX_VERSION', '1.0.0' );
define( 'FETTLEBOX_DIR', get_template_directory() );
define( 'FETTLEBOX_URI', get_template_directory_uri() );

require_once FETTLEBOX_DIR . '/inc/template-tags.php';
require_once FETTLEBOX_DIR . '/inc/illustrations.php';
require_once FETTLEBOX_DIR . '/inc/customizer.php';
require_once FETTLEBOX_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once FETTLEBOX_DIR . '/inc/woocommerce.php';
}

/**
 * Theme supports, menus, image sizes.
 */
function fettlebox_setup() {
	load_theme_textdomain( 'fettlebox', FETTLEBOX_DIR . '/languages' );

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

	add_image_size( 'fettlebox-wide', 1200, 675, true );

	register_nav_menus(
		array(
			'primary'     => __( 'Primary navigation', 'fettlebox' ),
			'footer-shop' => __( 'Footer: Shop', 'fettlebox' ),
			'footer-help' => __( 'Footer: Help', 'fettlebox' ),
		)
	);
}
add_action( 'after_setup_theme', 'fettlebox_setup' );

/**
 * Content width for embeds.
 */
function fettlebox_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'fettlebox_content_width', 0 );

/**
 * Widget areas.
 */
function fettlebox_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters (extra)', 'fettlebox' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Optional widgets shown below the built-in part filters.', 'fettlebox' ),
			'before_widget' => '<section id="%1$s" class="filter-group widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="filter-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Repair guide sidebar', 'fettlebox' ),
			'id'            => 'blog',
			'description'   => __( 'Shown beside repair guides and blog posts.', 'fettlebox' ),
			'before_widget' => '<section id="%1$s" class="card widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'fettlebox_widgets_init' );

/**
 * Front-end assets.
 */
function fettlebox_assets() {
	wp_enqueue_style(
		'fettlebox-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..900&family=IBM+Plex+Mono:wght@400;500;600&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);
	wp_enqueue_style( 'fettlebox', get_stylesheet_uri(), array( 'fettlebox-fonts' ), FETTLEBOX_VERSION );

	wp_enqueue_script( 'fettlebox', FETTLEBOX_URI . '/assets/js/theme.js', array(), FETTLEBOX_VERSION, true );
	wp_localize_script(
		'fettlebox',
		'FettleboxData',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'fettlebox_fit' ),
			'compareUrl' => fettlebox_page_url( 'compare' ),
			'shopUrl'    => fettlebox_shop_url(),
			'cookiePath' => COOKIEPATH ? COOKIEPATH : '/',
			'freeShip'   => (float) fettlebox_opt( 'free_ship' ),
			'currency'   => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$',
			'i18n'       => array(
				'checking'    => __( 'Checking…', 'fettlebox' ),
				'needModel'   => __( 'Type the model number from the rating label first.', 'fettlebox' ),
				'seeParts'    => __( 'See the parts that fit it', 'fettlebox' ),
				'noMatch'     => __( 'No saved model matches yet. Press Enter to search all parts.', 'fettlebox' ),
				'parts'       => __( 'parts', 'fettlebox' ),
				'compare'     => __( 'Compare', 'fettlebox' ),
				'compareNow'  => __( 'Compare parts', 'fettlebox' ),
				'selected'    => __( 'selected', 'fettlebox' ),
				'clear'       => __( 'Clear', 'fettlebox' ),
				'maxCompare'  => __( 'You can compare up to 4 parts at a time.', 'fettlebox' ),
				'taken'       => __( 'booked', 'fettlebox' ),
				'closed'      => __( 'We are closed that day. Monday to Saturday only.', 'fettlebox' ),
				'error'       => __( 'That did not work. Check your connection and try again.', 'fettlebox' ),
				'repair'      => __( 'Repair it', 'fettlebox' ),
				'replace'     => __( 'Replacing makes sense', 'fettlebox' ),
				'repairWhy'   => __( 'The repair costs a fraction of a new machine and buys years of use.', 'fettlebox' ),
				'replaceWhy'  => __( 'The repair costs more than half the price of a new machine with the years this one has left. Book a free fit-check call before you decide.', 'fettlebox' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'fettlebox_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function fettlebox_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = 'https://fonts.googleapis.com';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fettlebox_resource_hints', 10, 2 );

/**
 * SVG favicon when no Site Icon is set, and theme colour.
 */
function fettlebox_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( FETTLEBOX_URI . '/assets/img/favicon.svg' ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#1b1f23">' . "\n";
}
add_action( 'wp_head', 'fettlebox_favicon', 2 );

/**
 * Default Open Graph image when the page has none of its own.
 */
function fettlebox_default_og_image() {
	if ( fettlebox_seo_plugin_active() || ( is_singular() && has_post_thumbnail() ) || has_site_icon() ) {
		return;
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		return;
	}
	echo '<meta property="og:image" content="' . esc_url( FETTLEBOX_URI . '/assets/img/og-default.jpg' ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">' . "\n";
}
add_action( 'wp_head', 'fettlebox_default_og_image', 4 );

/**
 * Body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function fettlebox_body_classes( $classes ) {
	if ( fettlebox_opt( 'announcement' ) ) {
		$classes[] = 'has-announcement';
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		$classes[] = 'no-woocommerce';
	}
	if ( fettlebox_my_model() ) {
		$classes[] = 'has-model';
	}
	return $classes;
}
add_filter( 'body_class', 'fettlebox_body_classes' );

/**
 * Shorter excerpts.
 *
 * @return int
 */
function fettlebox_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'fettlebox_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function fettlebox_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'fettlebox_excerpt_more' );

/**
 * Archive titles without the "Category:" prefix.
 *
 * @param string $title Title.
 * @return string
 */
function fettlebox_archive_title( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$title = single_term_title( '', false );
	} elseif ( is_post_type_archive() ) {
		$title = post_type_archive_title( '', false );
	}
	return $title;
}
add_filter( 'get_the_archive_title', 'fettlebox_archive_title' );

/**
 * Add an icon to primary-menu items that point at appliance categories.
 *
 * @param string   $title Title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  Args.
 * @return string
 */
function fettlebox_menu_item_icon( $title, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && 'product_cat' === $item->object ) {
		$term = get_term( (int) $item->object_id, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return fettlebox_icon( fettlebox_appliance_icon( $term ) ) . '<span>' . $title . '</span>';
		}
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'fettlebox_menu_item_icon', 10, 3 );

/**
 * Admin notice when the companion plugin or WooCommerce is missing.
 */
function fettlebox_requirements_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	$missing = array();
	if ( ! class_exists( 'WooCommerce' ) ) {
		$missing[] = 'WooCommerce';
	}
	if ( ! fettlebox_has_core() ) {
		$missing[] = 'Fettlebox Core';
	}
	if ( $missing ) {
		/* translators: %s: plugin names */
		echo '<div class="notice notice-warning"><p>' . esc_html( sprintf( __( 'The Fettlebox theme works best with these plugins active: %s.', 'fettlebox' ), implode( ', ', $missing ) ) ) . ' <a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">' . esc_html__( 'Go to Plugins', 'fettlebox' ) . '</a></p></div>';
	}
}
add_action( 'admin_notices', 'fettlebox_requirements_notice' );
