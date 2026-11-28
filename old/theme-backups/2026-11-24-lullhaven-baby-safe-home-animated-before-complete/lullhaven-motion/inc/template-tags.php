<?php
/**
 * Template helpers.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icon.
 *
 * @param string $name Icon.
 * @param int    $size Pixel size.
 * @return string
 */
function lullhaven_icon( $name, $size = 22 ) {
	$paths = array(
		'search'  => '<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/>',
		'bag'     => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
		'user'    => '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20c1.2-3.8 4-5.5 7.5-5.5s6.3 1.7 7.5 5.5"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
		'scale'   => '<path d="M12 4v16M5 20h14M6 8h12"/><path d="M6 8l-3 6h6L6 8zM18 8l-3 6h6l-3-6z"/>',
		'shield'  => '<path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
		'leaf'    => '<path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14z"/><path d="M5 19l7-7"/>',
		'truck'   => '<path d="M3 6h11v9H3zM14 9h4l3 3v3h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/>',
		'return'  => '<path d="M9 14L4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-3"/>',
		'chat'    => '<path d="M5 18l-1 3 4-1.5A8.5 8.5 0 1 0 5 18z"/>',
		'flask'   => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4a2 2 0 0 0 1.8-3l-5-9V3"/><path d="M7.5 15h9"/>',
		'heart'   => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
		'cal'     => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'filter'  => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'check'   => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'star'    => '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/>',
		'lock'    => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
		'eye'     => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="lh-ico lh-ico--%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$paths[ $name ]
	);
}

/**
 * The Lullhaven mark: a soft house holding a crescent moon and a star.
 *
 * @param int    $size Size.
 * @param string $variant 'color' | 'light'.
 * @return string
 */
function lullhaven_mark( $size = 40, $variant = 'color' ) {
	// The crescent is a moon disc partly covered by a disc in the house colour.
	$colors = 'light' === $variant
		? array( '#f6c9a8', '#173b36', '#173b36' ) // House, moon, star — for dark backgrounds.
		: array( '#24564f', '#f6c9a8', '#f7e7b0' );
	list( $house, $moon, $star ) = $colors;
	$cut = $house;
	return sprintf(
		'<svg class="lh-mark" width="%1$d" height="%1$d" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path d="M24 5.5c.9 0 1.8.3 2.5.9l14 11.6c.9.8 1.5 1.9 1.5 3.1V37a6 6 0 0 1-6 6H12a6 6 0 0 1-6-6V21.1c0-1.2.5-2.3 1.5-3.1l14-11.6c.7-.6 1.6-.9 2.5-.9z" fill="%2$s"/><circle cx="23" cy="29" r="8.5" fill="%3$s"/><circle cx="27.2" cy="25.6" r="7.2" fill="%4$s"/><path d="M33.5 15.5l1 2.4 2.4 1-2.4 1-1 2.4-1-2.4-2.4-1 2.4-1z" fill="%5$s"/></svg>',
		(int) $size,
		esc_attr( $house ),
		esc_attr( $moon ),
		esc_attr( $cut ),
		esc_attr( $star )
	);
}

/**
 * Site logo (custom logo or mark + wordmark).
 *
 * @param string $variant 'color' | 'light'.
 */
function lullhaven_logo( $variant = 'color' ) {
	if ( 'color' === $variant && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="lh-logo lh-logo--%1$s" href="%2$s" rel="home">%3$s<span class="lh-logo__word">%4$s</span></a>',
		esc_attr( $variant ),
		esc_url( home_url( '/' ) ),
		lullhaven_mark( 40, $variant ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Lullhaven' )
	);
}

/**
 * Nav menu with graceful fallback.
 *
 * @param string $location Location.
 * @param string $class    UL class.
 * @param int    $depth    Depth.
 */
function lullhaven_menu( $location, $class = 'lh-menu', $depth = 2 ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => $depth,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	// Fallback for fresh installs: product categories or pages.
	echo '<ul class="' . esc_attr( $class ) . '">';
	if ( 'primary' === $location && taxonomy_exists( 'product_cat' ) ) {
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			echo '<li class="menu-item"><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop all', 'lullhaven-motion' ) . '</a></li>';
		}
		$cats = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'number'     => 7,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! is_wp_error( $cats ) ) {
			foreach ( $cats as $cat ) {
				echo '<li class="menu-item"><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
			}
		}
	} else {
		wp_list_pages(
			array(
				'title_li' => '',
				'depth'    => 1,
				'number'   => 5,
			)
		);
	}
	echo '</ul>';
}

/**
 * Post date + reading time.
 */
function lullhaven_post_meta() {
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );
	printf(
		'<p class="lh-post-meta"><time datetime="%1$s">%2$s</time> · %3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'lullhaven-motion' ), $minutes ) )
	);
}

/**
 * Unsplash URL helper for default imagery (replace via Customizer / media library).
 *
 * @param string $id Photo ID.
 * @param int    $w  Width.
 * @param int    $h  Height.
 * @return string
 */
function lullhaven_unsplash( $id, $w = 1200, $h = 900 ) {
	return 'https://images.unsplash.com/photo-' . rawurlencode( $id ) . '?auto=format&fit=crop&w=' . (int) $w . '&h=' . (int) $h . '&q=80';
}

/**
 * Category image: term thumbnail, or a fallback photo by slug.
 *
 * @param WP_Term $term Term.
 * @param string  $size Image size.
 * @return string URL.
 */
function lullhaven_term_image_url( $term, $size = 'woocommerce_thumbnail' ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		$url = wp_get_attachment_image_url( $thumb, $size );
		if ( $url ) {
			return $url;
		}
	}
	$map = array(
		'sleep-nursery' => '1544126592-807ade215a0b',
		'feeding'       => '1491013516836-7db643ee125a',
		'bath-care'     => '1537673156864-5d2c72de7824',
		'play'          => '1515488042361-ee00e0ddd4e4',
		'babyproofing'  => '1618220179428-22790b461013',
		'clothing'      => '1622290291468-a28f7a7dc6a8',
		'bundles'       => '1510154221590-ff63e90a136f',
		'services'      => '1476703993599-0035a21b17a9',
	);
	$id  = isset( $map[ $term->slug ] ) ? $map[ $term->slug ] : '1566004100631-35d015d6a491';
	return lullhaven_unsplash( $id, 480, 480 );
}

/**
 * Breadcrumbs for non-shop pages.
 */
function lullhaven_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb(
			array(
				'wrap_before' => '<nav class="lh-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'lullhaven-motion' ) . '"><ol>',
				'wrap_after'  => '</ol></nav>',
				'before'      => '<li>',
				'after'       => '</li>',
				'delimiter'   => '',
			)
		);
		return;
	}
	echo '<nav class="lh-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'lullhaven-motion' ) . '"><ol><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'lullhaven-motion' ) . '</a></li><li>' . esc_html( wp_strip_all_tags( get_the_title() ) ) . '</li></ol></nav>';
}

/**
 * Store review stats via the companion plugin (0s when absent).
 *
 * @return array
 */
function lullhaven_review_stats() {
	return function_exists( 'lhc_store_review_stats' ) ? lhc_store_review_stats() : array(
		'avg'   => 0,
		'total' => 0,
	);
}
