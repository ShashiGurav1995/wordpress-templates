<?php
/**
 * Brand & navigation polish: logo lockup styles, nav rail with sliding pill,
 * icon-labelled menu items, and the mobile drawer cards.
 *
 * @package Benchwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the brand/nav stylesheet and script after the theme (and motion) styles.
 */
function benchwren_brand_nav_assets() {
	$dir  = get_template_directory();
	$uri  = get_template_directory_uri();
	$deps = array( 'benchwren' );
	if ( wp_style_is( 'benchwren-motion', 'enqueued' ) || wp_style_is( 'benchwren-motion', 'registered' ) ) {
		$deps[] = 'benchwren-motion';
	}
	wp_enqueue_style( 'benchwren-brand-nav', $uri . '/assets/css/brand-nav.css', $deps, (string) filemtime( $dir . '/assets/css/brand-nav.css' ) );
	wp_enqueue_script( 'benchwren-brand-nav', $uri . '/assets/js/brand-nav.js', array(), (string) filemtime( $dir . '/assets/js/brand-nav.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'benchwren_brand_nav_assets', 30 );

/**
 * Pick an icon for a menu item from its URL path and label.
 *
 * @param string $url   Item URL.
 * @param string $label Item label.
 * @return string Icon key.
 */
function benchwren_brand_nav_icon_for( $url, $label ) {
	$path = (string) wp_parse_url( $url, PHP_URL_PATH ) . ' ' . (string) wp_parse_url( $url, PHP_URL_QUERY );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $base && 0 === strpos( $path, $base ) ) {
		$path = substr( $path, strlen( $base ) );
	}
	$hay = strtolower( $path . ' ' . $label );
	$map = array(
		'build-along|booking|session' => 'video',
		'pricing|price|club' => 'tag',
		'compare' => 'columns',
		'review' => 'star',
		'build-notes|notes|blog|journal' => 'notes',
		'track' => 'truck',
		'promise' => 'shield',
		'shop|kits' => 'bag',
	);
	foreach ( $map as $pattern => $icon ) {
		if ( preg_match( '/' . $pattern . '/', $hay ) ) {
			return $icon;
		}
	}
	return 'spark';
}

/**
 * Icon markup: a few nav-only drawings, then the theme's own set.
 *
 * @param string $name Icon key.
 * @return string
 */
function benchwren_brand_nav_icon( $name ) {
	$extra = array(
		'tag'   => '<path d="M3.5 12.2V4.5a1 1 0 011-1h7.7l8.3 8.3a1.4 1.4 0 010 2l-6.7 6.7a1.4 1.4 0 01-2 0z"/><circle cx="8" cy="8" r="1.6"/>',
		'notes' => '<path d="M6 3.5h9l3.5 3.5v13.5H6z"/><path d="M15 3.5V7h3.5M9 11h6M9 14.5h6M9 18h3.5"/>',
	);
	if ( isset( $extra[ $name ] ) ) {
		return '<svg class="icon icon-' . esc_attr( $name ) . '" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $extra[ $name ] . '</svg>';
	}
	return benchwren_icon( $name );
}

/**
 * Wrap top-level primary-menu labels in an icon + label pair.
 *
 * @param string   $title Menu item title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @param int      $depth Depth.
 * @return string
 */
function benchwren_brand_nav_item_title( $title, $item, $args, $depth ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || $depth > 0 || false !== strpos( $title, 'nav-ico' ) ) {
		return $title;
	}
	$icon = benchwren_brand_nav_icon( benchwren_brand_nav_icon_for( $item->url, wp_strip_all_tags( $title ) ) );
	return '<span class="nav-ico" aria-hidden="true">' . $icon . '</span><span class="nav-label">' . $title . '</span>';
}
add_filter( 'nav_menu_item_title', 'benchwren_brand_nav_item_title', 10, 4 );
