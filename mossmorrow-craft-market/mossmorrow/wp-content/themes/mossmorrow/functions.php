<?php
/**
 * Mossmorrow theme setup.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOSSMORROW_THEME_VERSION', '1.1.0' );

function mossmorrow_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 900, 'product_grid' => array( 'default_columns' => 4, 'default_rows' => 3 ) ) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_image_size( 'mossmorrow-story', 1200, 780, true );
	register_nav_menus(
		array(
			'primary'         => __( 'Primary menu', 'mossmorrow' ),
			'footer_shop'     => __( 'Footer: Shop', 'mossmorrow' ),
			'footer_discover' => __( 'Footer: Discover', 'mossmorrow' ),
			'footer_help'     => __( 'Footer: Help', 'mossmorrow' ),
		)
	);
}
add_action( 'after_setup_theme', 'mossmorrow_setup' );

function mossmorrow_assets() {
	wp_enqueue_style( 'mossmorrow-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap', array(), null );
	wp_enqueue_style( 'mossmorrow', get_template_directory_uri() . '/style.css', array( 'mossmorrow-fonts' ), MOSSMORROW_THEME_VERSION );
	wp_enqueue_style( 'mossmorrow-components', get_template_directory_uri() . '/assets/css/components.css', array( 'mossmorrow' ), MOSSMORROW_THEME_VERSION );
	wp_enqueue_script( 'mossmorrow', get_template_directory_uri() . '/assets/js/theme.js', array(), MOSSMORROW_THEME_VERSION, true );
	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'mossmorrow_assets' );

function mossmorrow_preconnect( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'mossmorrow_preconnect', 10, 2 );

/* ---------- Cart count ---------- */

function mossmorrow_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function mossmorrow_frag( $f ) {
	$f['.cart-count'] = '<span class="count cart-count">' . esc_html( mossmorrow_count() ) . '</span>';
	return $f;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'mossmorrow_frag' );

/* ---------- URLs & menus ---------- */

function mossmorrow_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
}

function mossmorrow_cat_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $term ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return mossmorrow_shop_url();
}

function mossmorrow_url( $slug ) {
	if ( 'makers' === $slug ) {
		$link = get_post_type_archive_link( 'mossmorrow_maker' );
		return $link ? $link : home_url( '/makers/' );
	}
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Primary menu fallback (before a menu is assigned). Absolute URLs so it works on every page. */
function mossmorrow_menu() {
	echo '<ul class="nav-menu"><li><a href="' . esc_url( mossmorrow_shop_url() ) . '">Shop handmade</a></li><li><a href="' . esc_url( mossmorrow_url( 'makers' ) ) . '">Makers</a></li><li><a href="' . esc_url( mossmorrow_url( 'workshops' ) ) . '">Workshops</a></li><li><a href="' . esc_url( mossmorrow_url( 'stories' ) ) . '">Stories</a></li></ul>';
}

/** Footer column: assigned menu, else a sensible list of links. */
function mossmorrow_footer_menu( $location, $fallback ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'menu_class' => 'foot-menu', 'depth' => 1 ) );
		return;
	}
	echo '<ul class="foot-menu">';
	foreach ( $fallback as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/* ---------- Head ---------- */

function mossmorrow_meta() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = 'Local makers, handmade decor and meaningful objects for a home with a story.';
	} elseif ( is_singular() && has_excerpt() ) {
		$desc = get_the_excerpt();
	} elseif ( is_tax( 'product_cat' ) || is_category() ) {
		$desc = term_description();
	}
	$desc = wp_strip_all_tags( (string) $desc );
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 30, '…' ) ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#3a3026">' . "\n";
}
add_action( 'wp_head', 'mossmorrow_meta', 2 );

function mossmorrow_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'mossmorrow_excerpt_length' );

function mossmorrow_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'mossmorrow_excerpt_more' );

/** Archive titles without the "Category:" prefix. */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/* ---------- WooCommerce ---------- */

function mossmorrow_wc_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'mossmorrow_wc_columns' );

function mossmorrow_wc_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'mossmorrow_wc_per_page' );

function mossmorrow_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'mossmorrow_related_args' );

function mossmorrow_breadcrumb_defaults( $d ) {
	$d['delimiter']   = '<span aria-hidden="true"> / </span>';
	$d['wrap_before'] = '<nav class="woocommerce-breadcrumb crumbs" aria-label="Breadcrumb">';
	return $d;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'mossmorrow_breadcrumb_defaults' );

/** Sale flash in the brand voice. */
function mossmorrow_sale_flash() {
	return '<span class="onsale">Makers’ pick</span>';
}
add_filter( 'woocommerce_sale_flash', 'mossmorrow_sale_flash' );

/** Home-page products: featured first, newest to fill the gaps. */
function mossmorrow_home_products( $limit = 4 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$items = wc_get_products( array( 'limit' => $limit, 'status' => 'publish', 'featured' => true, 'visibility' => 'catalog', 'orderby' => 'date', 'order' => 'DESC' ) );
	if ( count( $items ) < $limit ) {
		$exclude = array_map( function ( $p ) { return $p->get_id(); }, $items );
		$items   = array_merge( $items, wc_get_products( array( 'limit' => $limit - count( $items ), 'status' => 'publish', 'visibility' => 'catalog', 'exclude' => $exclude, 'orderby' => 'date', 'order' => 'DESC' ) ) );
	}
	return $items;
}

/** "Hand-thrown · By Etta Clay" line for product cards. */
function mossmorrow_product_byline( $product ) {
	$maker    = function_exists( 'mossmorrow_product_maker' ) ? mossmorrow_product_maker( $product->get_id() ) : null;
	$material = get_post_meta( $product->get_id(), '_mossmorrow_material', true );
	$parts    = array_filter( array( $material ? wp_trim_words( $material, 3, '' ) : '', $maker ? 'By ' . $maker['name'] : '' ) );
	return $parts ? implode( ' · ', $parts ) : 'Made by a local independent studio';
}

/** Body class for pages that should use the narrow reading column. */
function mossmorrow_body_class( $classes ) {
	if ( is_page() && ! ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
		$classes[] = 'mm-page';
	}
	return $classes;
}
add_filter( 'body_class', 'mossmorrow_body_class' );

/** Payment methods the store has switched on, for the footer. */
function mossmorrow_enabled_gateways() {
	if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
		return array();
	}
	$names = array();
	foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
		if ( 'yes' === $gateway->enabled ) {
			$names[] = $gateway->get_title();
		}
	}
	return $names;
}
