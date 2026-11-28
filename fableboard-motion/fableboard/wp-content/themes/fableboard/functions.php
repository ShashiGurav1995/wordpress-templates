<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array( 'primary' => __( 'Primary menu', 'fableboard' ) ) );
}
add_action( 'after_setup_theme', 'fableboard_setup' );

function fableboard_assets() {
	wp_enqueue_style( 'fableboard-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap', array(), null );
	wp_enqueue_style( 'fableboard', get_template_directory_uri() . '/style.css', array( 'fableboard-fonts' ), '1.1.0' );
	wp_enqueue_script( 'fableboard', get_template_directory_uri() . '/assets/js/theme.js', array(), '1.1.0', true );
}
add_action( 'wp_enqueue_scripts', 'fableboard_assets' );

function fableboard_cart_count() {
	return function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
}

function fableboard_fragments( $f ) {
	$f['.cart-count'] = '<span class="cart-count">' . esc_html( fableboard_cart_count() ) . '</span>';
	return $f;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'fableboard_fragments' );

/** Fallback when no menu is assigned to the Primary location. */
function fableboard_menu() {
	echo '<ul class="nav-menu"><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Shop games</a></li><li><a href="' . esc_url( home_url( '/game-table/' ) ) . '">Game Table</a></li><li><a href="' . esc_url( home_url( '/stories/' ) ) . '">Stories</a></li><li><a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact</a></li></ul>';
}

/**
 * Primary navigation. menu_class must not be "menu": that class is the
 * hamburger button, which is hidden on desktop.
 */
function fableboard_nav() {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'nav-menu',
			'depth'          => 1,
			'fallback_cb'    => 'fableboard_menu',
		)
	);
}

function fableboard_meta() {
	if ( is_front_page() ) {
		echo '<meta name="description" content="Independent board games, memorable game nights and curious new favourites from Fableboard.">' . "\n";
	}
}
add_action( 'wp_head', 'fableboard_meta', 2 );

/** URL of a published page by slug, falling back to /slug/. */
function fableboard_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function fableboard_cat_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	$link = $term ? get_term_link( $term ) : '';
	return $link && ! is_wp_error( $link ) ? $link : home_url( '/product-category/' . $slug . '/' );
}

/** Stories (blog) index: the posts page when one is set. */
function fableboard_stories_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/stories/' );
}

/**
 * Games for the front page: staff picks (featured) first, then best sellers,
 * then the newest. Gift cards are left out.
 */
function fableboard_front_games( $limit = 4 ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$exclude = array();
	$gift    = get_term_by( 'slug', 'gift-cards', 'product_cat' );
	if ( $gift ) {
		$exclude = get_objects_in_term( $gift->term_id, 'product_cat' );
	}
	$games = wc_get_products(
		array(
			'limit'    => $limit,
			'status'   => 'publish',
			'featured' => true,
			'exclude'  => $exclude,
			'orderby'  => 'menu_order',
			'order'    => 'ASC',
		)
	);
	if ( count( $games ) < $limit ) {
		$have  = array_map( fn( $p ) => $p->get_id(), $games );
		$games = array_merge(
			$games,
			wc_get_products(
				array(
					'limit'    => $limit - count( $games ),
					'status'   => 'publish',
					'exclude'  => array_merge( $exclude, $have ),
					'meta_key' => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery
					'orderby'  => array(
						'meta_value_num' => 'DESC',
						'date'           => 'DESC',
					),
				)
			)
		);
	}
	return $games;
}

/** Players · time line under product names (from Fableboard Core). */
function fableboard_game_line( $product ) {
	if ( function_exists( 'fableboard_game_meta_line' ) ) {
		$line = fableboard_game_meta_line( $product->get_id() );
		if ( $line ) {
			return $line;
		}
	}
	return wp_strip_all_tags( $product->get_short_description() ) ? wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 7 ) : 'Independent tabletop favourite';
}

/** Product search form used in the header and on empty search pages. */
function fableboard_search_form( $id = 'site-search-input' ) {
	$q = get_search_query();
	return '<form role="search" method="get" class="fb-search" action="' . esc_url( home_url( '/' ) ) . '">'
		. '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">Search games</label>'
		. '<input id="' . esc_attr( $id ) . '" type="search" name="s" value="' . esc_attr( $q ) . '" placeholder="Search games, e.g. co-op or family" required>'
		. '<input type="hidden" name="post_type" value="product"><button type="submit">Search</button></form>';
}

/* Stories: comments off, shorter excerpts. */
add_filter( 'excerpt_length', fn() => 26 );
add_filter( 'excerpt_more', fn() => '…' );
add_filter( 'comments_open', fn( $open, $post_id ) => 'post' === get_post_type( $post_id ) ? false : $open, 10, 2 );

/** Make the page title match the visible heading on the posts page. */
function fableboard_archive_heading() {
	if ( is_home() ) {
		return array( 'From the game room', get_the_title( (int) get_option( 'page_for_posts' ) ) ?: 'Stories' );
	}
	if ( is_search() ) {
		return array( 'Search', 'Results for “' . get_search_query() . '”' );
	}
	if ( is_category() || is_tag() ) {
		return array( 'Stories about', single_term_title( '', false ) );
	}
	if ( is_author() ) {
		return array( 'Stories by', get_the_author() );
	}
	return array( 'Stories', get_the_archive_title() );
}

/* WooCommerce: four columns, related products in fours. */
add_filter( 'loop_shop_columns', fn() => 4 );
add_filter( 'loop_shop_per_page', fn() => 16 );
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);
