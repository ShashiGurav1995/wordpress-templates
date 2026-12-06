<?php
/**
 * Template helpers: icons, brand, page lookup, catalogue defaults.
 *
 * @package Fretkeep
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stroke icon set (24px grid, original drawings).
 *
 * @param string $name Icon key.
 * @return string SVG markup.
 */
function fretkeep_icon( $name ) {
	$paths = array(
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h11"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'user'     => '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20c1.4-3.6 4.2-5.4 7.5-5.4s6.1 1.8 7.5 5.4"/>',
		'bag'      => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 016 0V8"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'chevron'  => '<path d="M9 6l6 6-6 6"/>',
		'check'    => '<path d="M5 12.5l4.2 4.2L19 7"/>',
		'star'     => '<path d="M12 3.6l2.6 5.3 5.8.8-4.2 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.2-4.1 5.8-.8z"/>',
		'truck'    => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'shield'   => '<path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6z"/><path d="M8.8 12l2.2 2.2 4.2-4.4"/>',
		'box'      => '<path d="M3.5 7.5L12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5L12 12l8.5-4.5M12 12v9"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'recycle'  => '<path d="M7.5 9.5L10 5a2.2 2.2 0 013.8 0l1.5 2.6"/><path d="M17 11l2.3 4a2.2 2.2 0 01-1.9 3.3H14"/><path d="M10 18.3H6.6a2.2 2.2 0 01-1.9-3.3l1.5-2.6"/><path d="M13.5 7.8l1.8-.2.6-1.8M15.5 20.3L14 18.3l1.2-1.6M4.6 10.4l1.6 2 2-.4"/>',
		'video'    => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10.5l5-3v9l-5-3"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'gift'     => '<rect x="3.5" y="9" width="17" height="11.5" rx="1"/><path d="M2.5 9h19M12 9v11.5M12 9c-1.5-4-6-4-6-1.5S10 9 12 9zM12 9c1.5-4 6-4 6-1.5S14 9 12 9z"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'mail'     => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
		'columns'  => '<rect x="3.5" y="4" width="7" height="16" rx="1.5"/><rect x="13.5" y="4" width="7" height="16" rx="1.5"/>',
		'heart'    => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0112 7.4 4.3 4.3 0 0119.5 10c0 5.4-7.5 10-7.5 10z"/>',
		'pin'      => '<path d="M12 21s6.5-6 6.5-11a6.5 6.5 0 10-13 0c0 5 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'refresh'  => '<path d="M20 12a8 8 0 11-2.4-5.7M20 4v5h-5"/>',
		'lock'     => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 018 0v3"/>',
		'pen'      => '<path d="M4 20l1.2-4.4L15.5 5.3a2 2 0 012.8 0l.4.4a2 2 0 010 2.8L8.4 18.8z"/><path d="M13.5 7.3l3.2 3.2"/>',
		'pick'     => '<path d="M5 6.5C5 4.5 8 3.5 12 3.5s7 1 7 3c0 5-3.5 10.5-7 14-3.5-3.5-7-9-7-14z"/>',
		'strings'  => '<path d="M4 6h16M4 10h16M4 14h16M4 18h16"/><path d="M8 4v16" stroke-dasharray="1.5 2.5"/>',
		'tuner'    => '<path d="M5 18a8 8 0 1114 0"/><path d="M12 18l3.5-7"/><circle cx="12" cy="18" r="1.4"/>',
		'wrench'   => '<path d="M14.5 4.5a4.5 4.5 0 00-5.6 5.8L3.8 15.4a1.9 1.9 0 002.7 2.7l5.1-5.1a4.5 4.5 0 005.8-5.6l-2.7 2.7-2.4-.4-.4-2.4z"/>',
		'hand'     => '<path d="M8 12V6a1.5 1.5 0 013 0v5M11 11V4.5a1.5 1.5 0 013 0V11M14 11V6a1.5 1.5 0 013 0v7c0 4-2.5 7-6.5 7-2.6 0-4-1.2-5.3-3.2L3.8 14a1.5 1.5 0 012.5-1.6L8 14"/>',
		'cable'    => '<path d="M6 3v4M10 3v4M5 7h6v3a3 3 0 01-6 0z"/><path d="M8 13v2a5 5 0 005 5h1a4 4 0 004-4V8"/><path d="M16 4h4v4h-4z"/>',
		'note'     => '<circle cx="8" cy="18" r="2.6"/><circle cx="17" cy="16" r="2.6"/><path d="M10.6 18V6l9-2v12"/><path d="M10.6 9.5l9-2"/>',
		'list'     => '<path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1"/><circle cx="4.5" cy="12" r="1"/><circle cx="4.5" cy="18" r="1"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon-' . esc_attr( $name ) . '" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Echo an icon.
 *
 * @param string $name Icon key.
 */
function fretkeep_the_icon( $name ) {
	echo fretkeep_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * The Fretkeep mark: a guitar pick whose top edge is built like the battlements of a keep,
 * with a sound hole and three strings running over it.
 *
 * @param int  $size Pixel size.
 * @param bool $dark Draw for a dark background.
 * @return string
 */
function fretkeep_logo_mark( $size = 40, $dark = false ) {
	$ink = $dark ? '#faf8f2' : '#2a1b1f';
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<path d="M8 9h6v4h4V9h12v4h4V9h6v8c0 10-7 19.5-16 27C15 36.5 8 27 8 17z" fill="#e39a2d" stroke="' . $ink . '" stroke-width="2.4" stroke-linejoin="round"/>'
		. '<circle cx="24" cy="24" r="5.4" fill="' . $ink . '"/>'
		. '<path d="M20.5 13.5v21M24 13.5v24M27.5 13.5v21" stroke="#faf8f2" stroke-width="1.3" stroke-linecap="round"/>'
		. '<path d="M17 18.5h14" stroke="' . $ink . '" stroke-width="2" stroke-linecap="round"/>'
		. '</svg>';
}

/**
 * Site brand (custom logo or mark + wordmark).
 *
 * @param bool $dark Draw for a dark background.
 */
function fretkeep_brand( $dark = false ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Fretkeep';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word">Fretkeep</span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'fretkeep' ), $site ) ),
		fretkeep_logo_mark( 42, $dark ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Strings & small parts', 'fretkeep' )
	);
}

/**
 * A photo bundled with the theme (assets/img), or '' when the file is missing.
 *
 * @param string $file   File name in assets/img.
 * @param string $alt    Alt text ('' for decorative images).
 * @param int    $width  Intrinsic width.
 * @param int    $height Intrinsic height.
 * @param string $class  Class.
 * @param bool   $lazy   Lazy-load (false for above-the-fold images).
 * @return string
 */
function fretkeep_theme_image( $file, $alt, $width, $height, $class = '', $lazy = true ) {
	$file = sanitize_file_name( $file );
	if ( ! $file || ! file_exists( FRETKEEP_DIR . '/assets/img/' . $file ) ) {
		return '';
	}
	return sprintf(
		'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" class="%5$s" decoding="async"%6$s>',
		esc_url( FRETKEEP_URI . '/assets/img/' . $file . '?v=' . FRETKEEP_VERSION ),
		esc_attr( $alt ),
		(int) $width,
		(int) $height,
		esc_attr( $class ),
		$lazy ? ' loading="lazy"' : ' fetchpriority="high"'
	);
}

/**
 * Page template map for key landing pages.
 *
 * @return array key => [template file, fallback slug]
 */
function fretkeep_page_map() {
	return array(
		'booking' => array( 'page-templates/template-booking.php', 'setup-bench' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'guitar-setup-prices' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'musician-accessories-reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare-guitar-strings' ),
		'track'   => array( 'page-templates/template-track-order.php', 'track-order' ),
		'promise' => array( '', 'fretkeep-promise' ),
	);
}

/**
 * URL of a key page, found by its template (falls back to slug).
 *
 * @param string $key Page key.
 * @return string
 */
function fretkeep_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$map = fretkeep_page_map();
	if ( ! isset( $map[ $key ] ) ) {
		return home_url( '/' );
	}
	list( $template, $slug ) = $map[ $key ];
	$url                     = '';

	if ( $template ) {
		$pages = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'       => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
				'suppress_filters' => false,
			)
		);
		if ( $pages ) {
			$url = get_permalink( $pages[0] );
		}
	}
	if ( ! $url ) {
		$page = get_page_by_path( $slug );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	}
	$cache[ $key ] = $url;
	return $url;
}

/**
 * Default categories (used for home navigation, illustrations and fallbacks).
 * Slugs match the categories created by Fretkeep Core's setup tool.
 *
 * @return array slug => [name, short description, art key]
 */
function fretkeep_default_categories() {
	return apply_filters(
		'fretkeep_default_categories',
		array(
			'strings'      => array( __( 'Strings', 'fretkeep' ), __( 'Electric, acoustic, bass and uke, every common gauge.', 'fretkeep' ), 'strings' ),
			'picks'        => array( __( 'Picks', 'fretkeep' ), __( 'From 0.46 mm to hand-cut bone.', 'fretkeep' ), 'pick' ),
			'capos-slides' => array( __( 'Capos & slides', 'fretkeep' ), __( 'Change key in a second.', 'fretkeep' ), 'capo' ),
			'straps'       => array( __( 'Straps & strap locks', 'fretkeep' ), __( 'Hand-stamped leather and padded bass straps.', 'fretkeep' ), 'strap' ),
			'tuners'       => array( __( 'Tuners & metronomes', 'fretkeep' ), __( 'In tune, in time.', 'fretkeep' ), 'tuner' ),
			'cables-power' => array( __( 'Cables & pedal power', 'fretkeep' ), __( 'Quiet signal, no hum.', 'fretkeep' ), 'cable' ),
			'care-tools'   => array( __( 'Care & setup tools', 'fretkeep' ), __( 'Restring and adjust at home.', 'fretkeep' ), 'care' ),
			'stands-bags'  => array( __( 'Stands & gig bags', 'fretkeep' ), __( 'Home to stage and back.', 'fretkeep' ), 'bag' ),
		)
	);
}

/**
 * The six strings of the home-page fretboard: category slug => gauge in thousandths of an inch.
 * Low E to high E of a standard 10–46 set, so the thickest string is the first category.
 *
 * @return array
 */
function fretkeep_string_rack() {
	return apply_filters(
		'fretkeep_string_rack',
		array(
			'strings'      => 46,
			'picks'        => 36,
			'capos-slides' => 26,
			'straps'       => 17,
			'tuners'       => 13,
			'cables-power' => 10,
		)
	);
}

/**
 * Instruments (match the fk_instrument taxonomy terms from Fretkeep Core).
 *
 * @return array slug => [label, blurb, art key]
 */
function fretkeep_instruments() {
	return apply_filters(
		'fretkeep_instruments',
		array(
			'electric-guitar' => array( __( 'Electric guitar', 'fretkeep' ), __( 'Nickel strings, cables, pedal power, strap locks.', 'fretkeep' ), 'electric' ),
			'acoustic-guitar' => array( __( 'Acoustic guitar', 'fretkeep' ), __( 'Coated bronze strings, capos, slides, fretboard care.', 'fretkeep' ), 'acoustic' ),
			'bass'            => array( __( 'Bass', 'fretkeep' ), __( '4- and 5-string sets, wide straps, heavy picks.', 'fretkeep' ), 'bass' ),
			'ukulele'         => array( __( 'Ukulele', 'fretkeep' ), __( 'Fluorocarbon strings, felt picks, clip-on tuners.', 'fretkeep' ), 'ukulele' ),
		)
	);
}

/**
 * Gear types (mirrors Fretkeep Core).
 *
 * @return array slug => label
 */
function fretkeep_kinds() {
	if ( function_exists( 'fretkeep_core_kinds' ) ) {
		return fretkeep_core_kinds();
	}
	return array(
		'strings' => __( 'Strings', 'fretkeep' ),
		'picks'   => __( 'Picks', 'fretkeep' ),
		'capo'    => __( 'Capo', 'fretkeep' ),
		'slide'   => __( 'Slide', 'fretkeep' ),
		'strap'   => __( 'Strap or strap lock', 'fretkeep' ),
		'tuner'   => __( 'Tuner or metronome', 'fretkeep' ),
		'cable'   => __( 'Cable', 'fretkeep' ),
		'power'   => __( 'Pedal power', 'fretkeep' ),
		'care'    => __( 'Care or setup tool', 'fretkeep' ),
		'stand'   => __( 'Stand or hanger', 'fretkeep' ),
		'bag'     => __( 'Gig bag or case', 'fretkeep' ),
		'bundle'  => __( 'Bundle', 'fretkeep' ),
	);
}

/**
 * Player lists: short, curated kits put together by working players and teachers
 * (product SKUs from the demo store; unknown SKUs are skipped).
 *
 * @return array[] Each: title, by, blurb, skus.
 */
function fretkeep_player_lists() {
	return apply_filters(
		'fretkeep_player_lists',
		array(
			array(
				'title' => __( 'The first-gig bag', 'fretkeep' ),
				'by'    => __( 'Picked by Tess, who plays three wedding sets a weekend', 'fretkeep' ),
				'blurb' => __( 'Everything that saves a show when something goes wrong.', 'fretkeep' ),
				'skus'  => array( 'FK-SR-001', 'FK-TN-001', 'FK-CB-001', 'FK-ST-003', 'FK-PK-001' ),
			),
			array(
				'title' => __( 'Your first ukulele term', 'fretkeep' ),
				'by'    => __( 'Picked by Mr. Adeyemi, music teacher', 'fretkeep' ),
				'blurb' => __( 'What I ask every new uke student to bring to lesson one.', 'fretkeep' ),
				'skus'  => array( 'FK-SR-004', 'FK-PK-004', 'FK-TN-001', 'FK-TN-002' ),
			),
			array(
				'title' => __( 'Restring and setup at home', 'fretkeep' ),
				'by'    => __( 'Picked by the Setup Bench', 'fretkeep' ),
				'blurb' => __( 'The tools we use on the bench, sized for a kitchen table.', 'fretkeep' ),
				'skus'  => array( 'FK-CR-002', 'FK-CR-001', 'FK-CR-003', 'FK-SR-002' ),
			),
		)
	);
}

/**
 * URL for a product category slug (shop fallback).
 *
 * @param string $slug Category slug.
 * @return string
 */
function fretkeep_category_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return fretkeep_shop_url();
}

/**
 * Product count of a category slug.
 *
 * @param string $slug Category slug.
 * @return int
 */
function fretkeep_category_count( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return (int) $term->count;
		}
	}
	return 0;
}

/**
 * URL for an instrument archive (shop filter fallback).
 *
 * @param string $slug Instrument slug.
 * @return string
 */
function fretkeep_instrument_url( $slug ) {
	if ( taxonomy_exists( 'fk_instrument' ) ) {
		$term = get_term_by( 'slug', $slug, 'fk_instrument' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return add_query_arg( 'instrument', $slug, fretkeep_shop_url() );
}

/**
 * Shop URL with a safe fallback.
 *
 * @return string
 */
function fretkeep_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * Split a textarea value into lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function fretkeep_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * Gear specs for a product (stored by Fretkeep Core's product fields).
 *
 * @param int $product_id Product ID.
 * @return array
 */
function fretkeep_item_meta( $product_id ) {
	$instruments = array();
	$label       = '';
	if ( taxonomy_exists( 'fk_instrument' ) ) {
		$terms = get_the_terms( $product_id, 'fk_instrument' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$instruments = wp_list_pluck( $terms, 'name', 'slug' );
			$label       = count( $terms ) >= 4 ? __( 'Any instrument', 'fretkeep' ) : implode( ', ', $instruments );
		}
	}
	$kinds = fretkeep_kinds();
	$kind  = (string) get_post_meta( $product_id, '_fk_kind', true );
	return array(
		'instruments'  => $instruments,
		'instrument'   => $label,
		'kind'         => $kind,
		'kind_label'   => isset( $kinds[ $kind ] ) ? $kinds[ $kind ] : '',
		'spec'         => (string) get_post_meta( $product_id, '_fk_spec', true ),
		'badge'        => (string) get_post_meta( $product_id, '_fk_badge', true ),
		'maker'        => (string) get_post_meta( $product_id, '_fk_maker', true ),
		'choice_label' => (string) get_post_meta( $product_id, '_fk_choice_label', true ),
		'choices'      => fretkeep_lines( get_post_meta( $product_id, '_fk_choices', true ) ),
		'features'     => fretkeep_lines( get_post_meta( $product_id, '_fk_features', true ) ),
		'materials'    => fretkeep_lines( get_post_meta( $product_id, '_fk_materials', true ) ),
		'custom'       => 'yes' === get_post_meta( $product_id, '_fk_custom', true ),
		'club'         => 'yes' === get_post_meta( $product_id, '_fk_club', true ),
	);
}

/**
 * Star rating markup (decorative + text for screen readers).
 *
 * @param float $rating Rating 0–5.
 * @param int   $count  Review count (optional).
 * @return string
 */
function fretkeep_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$out    = '<span class="stars" style="--rating:' . esc_attr( $rating ) . '" aria-hidden="true"></span>';
	/* translators: %s: rating out of 5 */
	$out .= '<span class="screen-reader-text">' . esc_html( sprintf( __( 'Rated %s out of 5', 'fretkeep' ), number_format_i18n( $rating, 1 ) ) ) . '</span>';
	if ( $count ) {
		$out .= '<span class="stars-count">(' . esc_html( number_format_i18n( $count ) ) . ')</span>';
	}
	return '<span class="rating">' . $out . '</span>';
}

/**
 * Cart item count.
 *
 * @return int
 */
function fretkeep_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Primary menu fallback.
 */
function fretkeep_menu_fallback() {
	$items = array(
		fretkeep_shop_url()            => __( 'Shop', 'fretkeep' ),
		fretkeep_page_url( 'booking' ) => __( 'Setup Bench', 'fretkeep' ),
		fretkeep_page_url( 'pricing' ) => __( 'Prices', 'fretkeep' ),
		fretkeep_page_url( 'compare' ) => __( 'Compare', 'fretkeep' ),
		fretkeep_page_url( 'reviews' ) => __( 'Reviews', 'fretkeep' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer menu fallback (help).
 */
function fretkeep_footer_help_fallback() {
	$items = array(
		fretkeep_page_url( 'track' )   => __( 'Track your order', 'fretkeep' ),
		fretkeep_page_url( 'promise' ) => __( 'Returns & repairs', 'fretkeep' ),
		fretkeep_page_url( 'booking' ) => __( 'Book a setup', 'fretkeep' ),
		fretkeep_page_url( 'pricing' ) => __( 'Restring Club', 'fretkeep' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer menu fallback (shop).
 */
function fretkeep_footer_shop_fallback() {
	echo '<ul class="menu">';
	foreach ( fretkeep_default_categories() as $slug => $cat ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( fretkeep_category_url( $slug ) ), esc_html( $cat[0] ) );
	}
	echo '</ul>';
}

function fretkeep_render_feature( $tag, $atts = '' ) {
	if ( shortcode_exists( $tag ) ) {
		echo do_shortcode( '[' . $tag . ( $atts ? ' ' . $atts : '' ) . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<div class="notice-card">' . esc_html__( 'Activate the Fretkeep Core plugin (and WooCommerce) to switch this feature on.', 'fretkeep' ) . '</div>';
}

/**
 * Newsletter form (posts to Fretkeep Core when active).
 *
 * @param string $context Where the form appears.
 */
function fretkeep_newsletter_form( $context = 'section' ) {
	$action = admin_url( 'admin-post.php' );
	$status = isset( $_GET['fk_news'] ) ? sanitize_key( wp_unslash( $_GET['fk_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="newsletter-form newsletter-form--<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( $action ); ?>">
		<input type="hidden" name="action" value="fretkeep_subscribe">
		<?php wp_nonce_field( 'fretkeep_subscribe', 'fk_news_nonce' ); ?>
		<input type="hidden" name="redirect" value="<?php echo esc_url( remove_query_arg( 'fk_news', fretkeep_current_url() ) ); ?>">
		<label class="screen-reader-text" for="fk-news-<?php echo esc_attr( $context ); ?>"><?php esc_html_e( 'Email address', 'fretkeep' ); ?></label>
		<span class="hp-field" aria-hidden="true"><input type="text" name="fk_website" tabindex="-1" autocomplete="off"></span>
		<input id="fk-news-<?php echo esc_attr( $context ); ?>" type="email" name="email" required placeholder="<?php esc_attr_e( 'Your email address', 'fretkeep' ); ?>" autocomplete="email">
		<button class="button button--accent" type="submit"><?php esc_html_e( 'Join the Setlist', 'fretkeep' ); ?></button>
	</form>
	<?php if ( 'ok' === $status ) : ?>
		<p class="form-note form-note--ok" role="status"><?php esc_html_e( 'You are on the Setlist. Your 10% welcome code is on its way.', 'fretkeep' ); ?></p>
	<?php elseif ( 'invalid' === $status ) : ?>
		<p class="form-note form-note--error" role="alert"><?php esc_html_e( 'That email address did not look right. Please try again.', 'fretkeep' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Absolute URL of the current request.
 *
 * @return string
 */
function fretkeep_current_url() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return set_url_scheme( 'http://' . $host . $uri );
}

/**
 * Post meta line.
 */
function fretkeep_posted_on() {
	printf(
		'<p class="entry-meta"><time datetime="%1$s">%2$s</time>, %3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( __( '%d min read', 'fretkeep' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ) )
	);
}
