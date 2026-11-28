<?php
/**
 * Brand & navigation polish: trail-patch logo styles, icon chips in the
 * category strip, and the mobile menu cards.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the brand/nav stylesheet and script after the theme (and motion) styles.
 */
function cairnwild_brand_nav_assets() {
	$dir  = get_template_directory();
	$uri  = get_template_directory_uri();
	$deps = array( 'cairnwild' );
	if ( wp_style_is( 'cairnwild-motion', 'enqueued' ) || wp_style_is( 'cairnwild-motion', 'registered' ) ) {
		$deps[] = 'cairnwild-motion';
	}
	wp_enqueue_style( 'cairnwild-brand-nav', $uri . '/assets/css/brand-nav.css', $deps, (string) filemtime( $dir . '/assets/css/brand-nav.css' ) );
	wp_enqueue_script( 'cairnwild-brand-nav', $uri . '/assets/js/brand-nav.js', array(), (string) filemtime( $dir . '/assets/js/brand-nav.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'cairnwild_brand_nav_assets', 30 );

/**
 * Small outdoor icons for the category strip (24px grid, stroke).
 *
 * @param string $key Category slug or nav key.
 * @return string SVG markup.
 */
function cairnwild_nav_icon( $key ) {
	$alias = array(
		'tents-shelter'       => 'tent',
		'backpacks'           => 'pack',
		'sleep-systems'       => 'moon',
		'camp-kitchen'        => 'flame',
		'lighting-navigation' => 'compass',
		'hammocks'            => 'hammock',
		'climbing'            => 'carabiner',
		'paddle'              => 'wave',
	);
	$key   = isset( $alias[ $key ] ) ? $alias[ $key ] : $key;
	$paths = array(
		'tent'      => '<path d="M3 20 12 4l9 16Z"/><path d="M12 4v16M9 20l3-6 3 6"/>',
		'pack'      => '<path d="M7 8a5 5 0 0110 0v11a1.5 1.5 0 01-1.5 1.5h-7A1.5 1.5 0 017 19Z"/><path d="M9.5 3.5h5M7 12h10M10 15h4"/>',
		'moon'      => '<path d="M19.5 14.5A7.5 7.5 0 019.5 4.5a7.5 7.5 0 1010 10Z"/><path d="M16 4.5v3M14.5 6h3"/>',
		'flame'     => '<path d="M12 21a6 6 0 006-6c0-4.5-6-11-6-11s-1 3.5-3.5 6A6 6 0 0012 21Z"/><path d="M12 21a2.5 2.5 0 002.5-2.5c0-2-2.5-4.5-2.5-4.5s-2.5 2.5-2.5 4.5A2.5 2.5 0 0012 21Z"/>',
		'compass'   => '<circle cx="12" cy="12" r="8.5"/><path d="m15.5 8.5-2 5-5 2 2-5Z"/>',
		'hammock'   => '<path d="M3 5v15M21 5v15M3 8c3 7 15 7 18 0"/><path d="M3 8c4 3 14 3 18 0"/>',
		'carabiner' => '<path d="M9 4h4a5 5 0 015 5v6a5 5 0 01-5 5h-2a5 5 0 01-5-5V7a3 3 0 013-3Z"/><path d="M14 8v6"/>',
		'wave'      => '<path d="M3 9c2.5 0 2.5-2 5-2s2.5 2 5 2 2.5-2 5-2 3 2 3 2M3 14c2.5 0 2.5-2 5-2s2.5 2 5 2 2.5-2 5-2 3 2 3 2M3 19c2.5 0 2.5-2 5-2s2.5 2 5 2 2.5-2 5-2 3 2 3 2"/>',
		'deals'     => '<path d="M3.5 12.2V4.5a1 1 0 011-1h7.7l8.3 8.3a1.4 1.4 0 010 2l-6.7 6.7a1.4 1.4 0 01-2 0Z"/><circle cx="8" cy="8" r="1.6"/>',
		'rentals'   => '<circle cx="8" cy="15" r="4.5"/><path d="m11.2 11.8 8.3-8.3M16.5 6.5l2.5 2.5M14 9l2 2"/>',
		'compare'   => '<path d="M12 4v16M5 20h14M6 8h12M6 8l-3 6a3 3 0 006 0ZM18 8l-3 6a3 3 0 006 0Z"/>',
		'mountain'  => '<path d="m3 19 6.5-11 4 6.5L16 11l5 8Z"/>',
	);
	$d = isset( $paths[ $key ] ) ? $paths[ $key ] : $paths['mountain'];
	return '<svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
}

/**
 * If a real "primary" menu is assigned later, give its items the same icon chips.
 *
 * @param string   $title Menu item title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @param int      $depth Depth.
 * @return string
 */
function cairnwild_brand_nav_item_title( $title, $item, $args, $depth ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || $depth > 0 || false !== strpos( $title, 'nav-ico' ) ) {
		return $title;
	}
	$key = 'mountain';
	if ( 'taxonomy' === $item->type && 'product_cat' === $item->object ) {
		$term = get_term( (int) $item->object_id, 'product_cat' );
		$key  = ( $term && ! is_wp_error( $term ) ) ? $term->slug : $key;
	} else {
		$hay = strtolower( $item->url . ' ' . wp_strip_all_tags( $title ) );
		foreach ( array( 'sale|deal' => 'deals', 'rent|clinic' => 'rentals', 'compare' => 'compare', 'tent' => 'tent', 'pack' => 'pack', 'sleep' => 'moon', 'kitchen|stove' => 'flame', 'light|navig' => 'compass', 'hammock' => 'hammock', 'climb' => 'carabiner', 'paddle|water' => 'wave' ) as $re => $k ) {
			if ( preg_match( '/' . $re . '/', $hay ) ) {
				$key = $k;
				break;
			}
		}
	}
	return '<span class="nav-ico" aria-hidden="true">' . cairnwild_nav_icon( $key ) . '</span><span class="nav-label">' . $title . '</span>';
}
add_filter( 'nav_menu_item_title', 'cairnwild_brand_nav_item_title', 10, 4 );
