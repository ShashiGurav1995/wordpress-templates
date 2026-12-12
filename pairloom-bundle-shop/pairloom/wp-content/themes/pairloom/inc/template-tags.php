<?php
/**
 * Template helpers: logo, icons, breadcrumbs, section headings, product helpers.
 *
 * @package Pairloom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Pairloom mark: a square (the keepsake) and a circle (the digital half) meeting in a warm lens.
 *
 * @param string $class Extra class.
 * @return string
 */
function pairloom_mark_svg( $class = '' ) {
	$id = wp_unique_id( 'plm' );
	return '<svg class="pl-mark ' . esc_attr( $class ) . '" viewBox="0 0 42 32" width="42" height="32" aria-hidden="true" focusable="false">'
		. '<defs><clipPath id="' . $id . '"><rect x="3" y="4" width="24" height="24" rx="6"/></clipPath></defs>'
		. '<circle cx="27" cy="16" r="12" fill="#e2552d" clip-path="url(#' . $id . ')"/>'
		. '<rect x="3" y="4" width="24" height="24" rx="6" fill="none" stroke="currentColor" stroke-width="3.4"/>'
		. '<circle cx="27" cy="16" r="12" fill="none" stroke="#3557d6" stroke-width="3.4"/>'
		. '</svg>';
}

/**
 * Site logo (custom logo if set).
 */
function pairloom_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name = get_bloginfo( 'name' );
	$word = 'Pairloom' === $name ? 'pair<em>loom</em>' : esc_html( $name );
	printf(
		'<a class="pl-logo" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="pl-logo__word">%4$s</span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'pairloom' ), $name ) ),
		pairloom_mark_svg(), // phpcs:ignore WordPress.Security.EscapeOutput
		$word // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/**
 * Inline SVG icon.
 *
 * @param string $name Icon.
 * @param int    $size Size in px.
 * @return string
 */
function pairloom_icon( $name, $size = 20 ) {
	$paths = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'bag'       => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'     => '<path d="m5 12.5 4.5 4.5L19 7"/>',
		'play'      => '<path d="M8 5.5v13l11-6.5-11-6.5Z"/>',
		'box'       => '<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5v-9Z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
		'spark'     => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M18 6l-2.5 2.5M8.5 15.5 6 18"/>',
		'truck'     => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
		'calendar'  => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'gift'      => '<rect x="3.5" y="9" width="17" height="11" rx="1.5"/><path d="M3 9h18M12 9v11M12 9c-2-4-6-4-6-1.5S10 9 12 9Zm0 0c2-4 6-4 6-1.5S14 9 12 9Z"/>',
		'filter'    => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'compare'   => '<path d="M8 4v16M16 4v16M4 8h4M16 16h4"/>',
		'heart'     => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10Z"/>',
		'mail'      => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'leaf'      => '<path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14Zm0 0 7-7"/>',
		'refresh'   => '<path d="M20 11a8 8 0 0 0-14.5-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.5 4.5L20 16m0 4v-4h-4"/>',
		'lock'      => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
		'chev'      => '<path d="m6 9 6 6 6-6"/>',
		'qr'        => '<path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 14h2v2h-2zM14 18h2v2h-2zM18 18h2v2h-2z"/>',
		'wave'      => '<path d="M3 12h2M7 8v8M11 5v14M15 9v6M19 7v10M21 12h0"/>',
		'pen'       => '<path d="M4 20h4L19 9l-4-4L4 16v4ZM14 6l4 4"/>',
		'quote'     => '<path d="M9 7H5v6h4v4H5M19 7h-4v6h4v4h-4"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".8" fill="currentColor"/>',
		'pinterest' => '<circle cx="12" cy="12" r="9"/><path d="M10.5 20 12.5 11M10 13.5c-1-2 .3-5 3-5 2.4 0 3.5 1.8 3 4-.4 1.9-1.8 3-3 3-1 0-1.6-.6-1.5-1.5"/>',
		'tiktok'    => '<path d="M14 4v11a3.5 3.5 0 1 1-3.5-3.5M14 4c.5 2.5 2.5 4 5 4"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="pl-icon pl-icon--' . esc_attr( $name ) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Echo an icon.
 *
 * @param string $name Icon.
 * @param int    $size Size.
 */
function pairloom_the_icon( $name, $size = 20 ) {
	echo pairloom_icon( $name, $size ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Section heading block.
 *
 * @param string $eyebrow Small label.
 * @param string $title   Title.
 * @param string $text    Intro.
 * @param string $link    Optional link URL.
 * @param string $label   Link label.
 * @param string $id      Heading ID.
 */
function pairloom_section_head( $eyebrow, $title, $text = '', $link = '', $label = '', $id = '' ) {
	echo '<div class="pl-section-head">';
	echo '<div>';
	if ( $eyebrow ) {
		echo '<p class="pl-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h2 class="pl-h2"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '>' . wp_kses( $title, array( 'em' => array() ) ) . '</h2>';
	if ( $text ) {
		echo '<p class="pl-lede">' . esc_html( $text ) . '</p>';
	}
	echo '</div>';
	if ( $link ) {
		echo '<a class="pl-link-arrow" href="' . esc_url( $link ) . '">' . esc_html( $label ) . ' ' . pairloom_icon( 'arrow', 18 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * Breadcrumbs for pages and posts (WooCommerce pages use woocommerce_breadcrumb()).
 */
function pairloom_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb(
			array(
				'wrap_before' => '<nav class="pl-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'pairloom' ) . '"><ol>',
				'wrap_after'  => '</ol></nav>',
				'before'      => '<li>',
				'after'       => '</li>',
				'delimiter'   => '',
				'home'        => _x( 'Home', 'breadcrumb', 'pairloom' ),
			)
		);
		return;
	}
	echo '<nav class="pl-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'pairloom' ) . '"><ol><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'pairloom' ) . '</a></li><li>' . esc_html( wp_strip_all_tags( get_the_title() ) ) . '</li></ol></nav>';
}

/**
 * Posted-on line.
 */
function pairloom_posted_on() {
	printf(
		'<time datetime="%1$s">%2$s</time> · %3$s',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( _n( '%d min read', '%d min read', pairloom_reading_time(), 'pairloom' ), pairloom_reading_time() ) )
	);
}

/**
 * Reading time.
 *
 * @return int
 */
function pairloom_reading_time() {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Format chips for a product (digital formats).
 *
 * @param int $product_id Product.
 * @param int $max        Max chips.
 * @return string
 */
function pairloom_format_chips( $product_id, $max = 2 ) {
	$terms = get_the_terms( $product_id, 'pl_format' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$out = '';
	foreach ( array_slice( $terms, 0, $max ) as $t ) {
		$icon = in_array( $t->slug, array( 'video', 'audio' ), true ) ? 'play' : ( 'web-page' === $t->slug ? 'qr' : 'spark' );
		$out .= '<span class="pl-chip-digital">' . pairloom_icon( $icon, 12 ) . esc_html( $t->name ) . '</span>';
	}
	return $out;
}

/**
 * Store rating (from the plugin) or a neutral fallback.
 *
 * @return array
 */
function pairloom_rating_summary() {
	if ( function_exists( 'pairloom_store_rating' ) ) {
		return pairloom_store_rating();
	}
	return array(
		'average' => 0,
		'count'   => 0,
		'counts'  => array(),
	);
}

/**
 * Stars (decorative).
 *
 * @param float $rating Rating.
 * @return string
 */
function pairloom_stars( $rating ) {
	if ( function_exists( 'pairloom_stars_html' ) ) {
		return pairloom_stars_html( $rating );
	}
	return '';
}

/**
 * Image URL in the theme.
 *
 * @param string $file File in assets/img.
 * @return string
 */
function pairloom_img( $file ) {
	return PAIRLOOM_URI . '/assets/img/' . $file;
}
