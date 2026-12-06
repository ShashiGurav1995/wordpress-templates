<?php
/**
 * Template helpers: icons, brand, page lookup, occasions, bundle meta, forms.
 *
 * @package Quillbyte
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
function quillbyte_icon( $name ) {
	$paths = array(
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'     => '<path d="M6 6l12 12M18 6L6 18"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'user'      => '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20c1.4-3.6 4.2-5.4 7.5-5.4s6.1 1.8 7.5 5.4"/>',
		'bag'       => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 016 0V8"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'check'     => '<path d="M5 12.5l4.2 4.2L19 7"/>',
		'truck'     => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'box'       => '<path d="M3.5 7.5L12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5L12 12l8.5-4.5M12 12v9"/>',
		'clock'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'video'     => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10.5l5-3v9l-5-3"/>',
		'calendar'  => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'gift'      => '<rect x="3.5" y="9" width="17" height="11.5" rx="1"/><path d="M2.5 9h19M12 9v11.5M12 9c-1.5-4-6-4-6-1.5S10 9 12 9zM12 9c1.5-4 6-4 6-1.5S14 9 12 9z"/>',
		'filter'    => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'mail'      => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
		'columns'   => '<rect x="3.5" y="4" width="7" height="16" rx="1.5"/><rect x="13.5" y="4" width="7" height="16" rx="1.5"/>',
		'heart'     => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0112 7.4 4.3 4.3 0 0119.5 10c0 5.4-7.5 10-7.5 10z"/>',
		'pin'       => '<path d="M12 21s6.5-6 6.5-11a6.5 6.5 0 10-13 0c0 5 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'refresh'   => '<path d="M20 12a8 8 0 11-2.4-5.7M20 4v5h-5"/>',
		'lock'      => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 018 0v3"/>',
		'pen'       => '<path d="M4 20l1.2-4.4L15.5 5.3a2 2 0 012.8 0l.4.4a2 2 0 010 2.8L8.4 18.8z"/><path d="M13.5 7.3l3.2 3.2"/>',
		'nib'       => '<path d="M12 3l6 8-6 10-6-10z"/><path d="M12 13v8"/><rect x="10.8" y="9.3" width="2.4" height="2.4"/>',
		'play'      => '<circle cx="12" cy="12" r="8.5"/><path d="M10 8.8l5 3.2-5 3.2z"/>',
		'wave'      => '<path d="M3 12h1.5M6.5 9v6M10 6v12M13.5 8.5v7M17 10v4M20.5 12H21"/>',
		'phone'     => '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 18.5h3"/>',
		'frame'     => '<rect x="3.5" y="3.5" width="17" height="17" rx="1"/><rect x="7" y="7" width="10" height="10"/>',
		'book'      => '<path d="M4 5.5A2.5 2.5 0 016.5 3H20v15H6.5A2.5 2.5 0 004 20.5z"/><path d="M4 20.5A2.5 2.5 0 016.5 18H20v3H6.5"/>',
		'star'      => '<path d="M12 3.6l2.6 5.3 5.8.8-4.2 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.2-4.1 5.8-.8z"/>',
		'leaf'      => '<path d="M5 19c0-9 6-14 15-14 0 9-5 15-14 15"/><path d="M5 19l7-7"/>',
		'shield'    => '<path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6z"/><path d="M8.8 12l2.2 2.2 4.2-4.4"/>',
		'hand'      => '<path d="M8 12V6a1.5 1.5 0 013 0v5M11 11V4.5a1.5 1.5 0 013 0V11M14 11V6a1.5 1.5 0 013 0v7c0 4-2.5 7-6.5 7-2.6 0-4-1.2-5.3-3.2L3.8 14a1.5 1.5 0 012.5-1.6L8 14"/>',
		'cake'      => '<path d="M4 20h16v-7a2 2 0 00-2-2H6a2 2 0 00-2 2z"/><path d="M4 15.5c2 1.3 4 1.3 6 0s4-1.3 6 0 3 1.3 4 .5M12 11V8"/><path d="M12 4.5c.8 1 .8 2 0 3-.8-1-.8-2 0-3z"/>',
		'rings'     => '<circle cx="9" cy="14" r="5.5"/><circle cx="15" cy="14" r="5.5"/><path d="M10 5l2-2 2 2-2 2.5z"/>',
		'baby'      => '<circle cx="12" cy="13" r="7.5"/><circle cx="9.3" cy="12.5" r=".6"/><circle cx="14.7" cy="12.5" r=".6"/><path d="M10 16c1.2 1 2.8 1 4 0M12 5.5c0-1.5 1.5-2.5 3-2"/>',
		'cap'       => '<path d="M2.5 9.5L12 5l9.5 4.5L12 14z"/><path d="M6.5 11.5V16c3 2.2 8 2.2 11 0v-4.5M20 10.5v5"/>',
		'candle'    => '<rect x="8.5" y="10" width="7" height="11" rx="1"/><path d="M12 10V8M12 3.5c1.3 1.4 1.3 2.8 0 4-1.3-1.2-1.3-2.6 0-4z"/>',
		'sparkle'   => '<path d="M12 3c.6 4.2 2.8 6.4 7 7-4.2.6-6.4 2.8-7 7-.6-4.2-2.8-6.4-7-7 4.2-.6 6.4-2.8 7-7z"/><path d="M19 16.5c.3 1.5 1 2.2 2.5 2.5-1.5.3-2.2 1-2.5 2.5-.3-1.5-1-2.2-2.5-2.5 1.5-.3 2.2-1 2.5-2.5z"/>',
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
function quillbyte_the_icon( $name ) {
	echo quillbyte_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * The Quillbyte mark: a quill nib on a tile split diagonally into foil (what you hold) and
 * screen (what you play). The nib's breather hole is a square pixel.
 *
 * @param int  $size Pixel size.
 * @param bool $dark Draw for a dark background.
 * @return string
 */
function quillbyte_logo_mark( $size = 40, $dark = false ) {
	$ink   = $dark ? '#f1eff6' : '#272554';
	$hole  = $dark ? '#272554' : '#f1eff6';
	$clip  = wp_unique_id( 'qbm-' );
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<defs><clipPath id="' . esc_attr( $clip ) . '"><rect x="2" y="2" width="44" height="44" rx="13"/></clipPath></defs>'
		. '<g clip-path="url(#' . esc_attr( $clip ) . ')"><path d="M2 2h44L2 46z" fill="#f0b43c"/><path d="M46 2v44H2z" fill="#7c8bff"/></g>'
		. '<path d="M24 8.5l10.5 14L24 40.5l-10.5-18z" fill="' . $ink . '"/>'
		. '<path d="M24 26.5v14" stroke="' . $hole . '" stroke-width="1.8" stroke-linecap="round"/>'
		. '<rect x="21.6" y="19.8" width="4.8" height="4.8" fill="' . $hole . '"/>'
		. '</svg>';
}

/**
 * Site brand (custom logo or mark + wordmark).
 *
 * @param bool $dark Draw for a dark background.
 */
function quillbyte_brand( $dark = false ) {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Quillbyte';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word">quillbyte</span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'quillbyte' ), $site ) ),
		quillbyte_logo_mark( 40, $dark ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Keepsakes with a digital half', 'quillbyte' )
	);
}

/**
 * Page template map for key landing pages.
 *
 * @return array key => [template file, fallback slug]
 */
function quillbyte_page_map() {
	return array(
		'booking' => array( 'page-templates/template-booking.php', 'design-studio' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'personalised-gift-bundle-prices' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'personalised-gift-reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare-personalised-gift-bundles' ),
		'status'  => array( 'page-templates/template-order-status.php', 'order-status' ),
		'promise' => array( '', 'quillbyte-promise' ),
	);
}

/**
 * URL of a key page, found by its template (falls back to slug).
 *
 * @param string $key Page key.
 * @return string
 */
function quillbyte_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$map = quillbyte_page_map();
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
 * Default categories (used for navigation, illustrations and fallbacks).
 * Slugs match the categories created by Quillbyte Core's setup tool.
 *
 * @return array slug => [name, short description, art key]
 */
function quillbyte_default_categories() {
	return apply_filters(
		'quillbyte_default_categories',
		array(
			'prints-posters'     => array( __( 'Prints & posters', 'quillbyte' ), __( 'Soundwaves, star maps and portraits that play.', 'quillbyte' ), 'print' ),
			'books-journals'     => array( __( 'Books & journals', 'quillbyte' ), __( 'Storybooks and guest books with audio and video.', 'quillbyte' ), 'book' ),
			'engraved-keepsakes' => array( __( 'Engraved keepsakes', 'quillbyte' ), __( 'Wood, brass and pens with a hidden tap tag.', 'quillbyte' ), 'box' ),
			'cards-stationery'   => array( __( 'Cards & stationery', 'quillbyte' ), __( 'Letterpress cards with an animated twin.', 'quillbyte' ), 'card' ),
			'home-textiles'      => array( __( 'Home & textiles', 'quillbyte' ), __( 'Blankets, cushions and recipe boxes.', 'quillbyte' ), 'textile' ),
			'digital-only'       => array( __( 'Digital-only gifts', 'quillbyte' ), __( 'Delivered by email, today or on the day.', 'quillbyte' ), 'digital' ),
		)
	);
}

/**
 * Occasions (match the qb_occasion taxonomy terms from Quillbyte Core).
 *
 * @return array slug => [label, blurb, icon]
 */
function quillbyte_occasions() {
	return apply_filters(
		'quillbyte_occasions',
		array(
			'birthday'     => array( __( 'Birthday', 'quillbyte' ), __( 'Cards that sing, prints that speak.', 'quillbyte' ), 'cake' ),
			'wedding'      => array( __( 'Wedding', 'quillbyte' ), __( 'Guest books, vows and first-dance prints.', 'quillbyte' ), 'rings' ),
			'new-baby'     => array( __( 'New baby', 'quillbyte' ), __( 'Lullabies, name books and first-year journals.', 'quillbyte' ), 'baby' ),
			'anniversary'  => array( __( 'Anniversary', 'quillbyte' ), __( 'The sky on the night you met.', 'quillbyte' ), 'heart' ),
			'graduation'   => array( __( 'Graduation', 'quillbyte' ), __( 'Letters and videos from everyone who cheered.', 'quillbyte' ), 'cap' ),
			'remembrance'  => array( __( 'Remembrance', 'quillbyte' ), __( 'Keep a voice as well as a photo.', 'quillbyte' ), 'candle' ),
			'just-because' => array( __( 'Just because', 'quillbyte' ), __( 'Small things with a lot in them.', 'quillbyte' ), 'sparkle' ),
		)
	);
}

/**
 * Bundle formats (mirrors Quillbyte Core).
 *
 * @return array slug => [label, description]
 */
function quillbyte_formats() {
	if ( function_exists( 'quillbyte_core_formats' ) ) {
		return quillbyte_core_formats();
	}
	return array(
		'digital'  => array( __( 'Digital only', 'quillbyte' ), __( 'Files and a playable keepsake page, delivered by email.', 'quillbyte' ) ),
		'keepsake' => array( __( 'Keepsake bundle', 'quillbyte' ), __( 'A printed or engraved piece plus its digital twin.', 'quillbyte' ) ),
		'heirloom' => array( __( 'Heirloom bundle', 'quillbyte' ), __( 'Premium materials, a gift box and the full digital set.', 'quillbyte' ) ),
	);
}

/**
 * URL for a product category slug (shop fallback).
 *
 * @param string $slug Category slug.
 * @return string
 */
function quillbyte_category_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return quillbyte_shop_url();
}

/**
 * URL for an occasion archive (shop filter fallback).
 *
 * @param string $slug Occasion slug.
 * @return string
 */
function quillbyte_occasion_url( $slug ) {
	if ( taxonomy_exists( 'qb_occasion' ) ) {
		$term = get_term_by( 'slug', $slug, 'qb_occasion' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return add_query_arg( 'occasion', $slug, quillbyte_shop_url() );
}

/**
 * Product count of an occasion.
 *
 * @param string $slug Occasion slug.
 * @return int
 */
function quillbyte_occasion_count( $slug ) {
	if ( taxonomy_exists( 'qb_occasion' ) ) {
		$term = get_term_by( 'slug', $slug, 'qb_occasion' );
		if ( $term && ! is_wp_error( $term ) ) {
			return (int) $term->count;
		}
	}
	return 0;
}

/**
 * Shop URL with a safe fallback.
 *
 * @return string
 */
function quillbyte_shop_url() {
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
function quillbyte_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * Bundle details for a product (stored by Quillbyte Core's product fields).
 *
 * @param int $product_id Product ID.
 * @return array
 */
function quillbyte_item_meta( $product_id ) {
	$occasions = array();
	if ( taxonomy_exists( 'qb_occasion' ) ) {
		$terms = get_the_terms( $product_id, 'qb_occasion' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$occasions = wp_list_pluck( $terms, 'name', 'slug' );
		}
	}
	$formats = quillbyte_formats();
	$format  = (string) get_post_meta( $product_id, '_qb_format', true );
	return array(
		'occasions'    => $occasions,
		'format'       => $format,
		'format_label' => isset( $formats[ $format ] ) ? $formats[ $format ][0] : '',
		'hold'         => (string) get_post_meta( $product_id, '_qb_hold', true ),
		'play'         => (string) get_post_meta( $product_id, '_qb_play', true ),
		'files'        => quillbyte_lines( get_post_meta( $product_id, '_qb_files', true ) ),
		'days'         => (int) get_post_meta( $product_id, '_qb_make_days', true ),
		'badge'        => (string) get_post_meta( $product_id, '_qb_badge', true ),
		'studio'       => (string) get_post_meta( $product_id, '_qb_studio', true ),
		'features'     => quillbyte_lines( get_post_meta( $product_id, '_qb_features', true ) ),
		'materials'    => quillbyte_lines( get_post_meta( $product_id, '_qb_materials', true ) ),
		'proof'        => 'yes' === get_post_meta( $product_id, '_qb_proof', true ),
		'ask_name'     => 'yes' === get_post_meta( $product_id, '_qb_ask_name', true ),
		'ask_date'     => 'yes' === get_post_meta( $product_id, '_qb_ask_date', true ),
		'ask_message'  => 'yes' === get_post_meta( $product_id, '_qb_ask_message', true ),
	);
}

/**
 * The "two halves" list (what you hold / what you play).
 *
 * @param array  $meta  Item meta from quillbyte_item_meta().
 * @param string $class Extra class.
 * @return string
 */
function quillbyte_halves( $meta, $class = '' ) {
	if ( ! $meta['hold'] && ! $meta['play'] ) {
		return '';
	}
	$out = '<dl class="halves ' . esc_attr( $class ) . '">';
	if ( $meta['hold'] ) {
		$out .= '<div class="halves__row halves__row--hold"><dt>' . esc_html__( 'You hold', 'quillbyte' ) . '</dt><dd>' . esc_html( $meta['hold'] ) . '</dd></div>';
	}
	if ( $meta['play'] ) {
		$out .= '<div class="halves__row halves__row--play"><dt>' . esc_html__( 'You play', 'quillbyte' ) . '</dt><dd>' . esc_html( $meta['play'] ) . '</dd></div>';
	}
	return $out . '</dl>';
}

/**
 * Star rating markup (decorative + text for screen readers).
 *
 * @param float $rating Rating 0–5.
 * @param int   $count  Review count (optional).
 * @return string
 */
function quillbyte_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$out    = '<span class="stars" style="--rating:' . esc_attr( $rating ) . '" aria-hidden="true"></span>';
	/* translators: %s: rating out of 5 */
	$out .= '<span class="screen-reader-text">' . esc_html( sprintf( __( 'Rated %s out of 5', 'quillbyte' ), number_format_i18n( $rating, 1 ) ) ) . '</span>';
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
function quillbyte_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Money in the store currency (plain text).
 *
 * @param float $n Amount.
 * @return string
 */
function quillbyte_money( $n ) {
	if ( function_exists( 'wc_price' ) ) {
		return wp_strip_all_tags( wc_price( $n, array( 'decimals' => floor( (float) $n ) == $n ? 0 : 2 ) ) ); // phpcs:ignore Universal.Operators.StrictComparisons
	}
	return '$' . number_format_i18n( (float) $n, floor( (float) $n ) == $n ? 0 : 2 ); // phpcs:ignore Universal.Operators.StrictComparisons
}

/**
 * Lowest price per bundle format (for the home page and pricing page).
 *
 * @return array format => float|null
 */
function quillbyte_format_from_prices() {
	$out = array();
	foreach ( array_keys( quillbyte_formats() ) as $f ) {
		$out[ $f ] = null;
	}
	if ( ! function_exists( 'wc_get_products' ) ) {
		return $out;
	}
	$cached = get_transient( 'quillbyte_format_prices' );
	if ( is_array( $cached ) ) {
		return array_merge( $out, $cached );
	}
	foreach ( array_keys( $out ) as $f ) {
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_price', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => 'meta_value_num',
				'order'          => 'ASC',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'   => '_qb_format',
						'value' => $f,
					),
				),
			)
		);
		$out[ $f ] = $ids ? (float) get_post_meta( $ids[0], '_price', true ) : null;
	}
	set_transient( 'quillbyte_format_prices', $out, HOUR_IN_SECONDS );
	return $out;
}
add_action(
	'save_post_product',
	function () {
		delete_transient( 'quillbyte_format_prices' );
	}
);

/**
 * Primary menu fallback.
 */
function quillbyte_menu_fallback() {
	$items = array(
		quillbyte_shop_url()            => __( 'Shop bundles', 'quillbyte' ),
		quillbyte_page_url( 'booking' ) => __( 'Design Studio', 'quillbyte' ),
		quillbyte_page_url( 'pricing' ) => __( 'Pricing', 'quillbyte' ),
		quillbyte_page_url( 'compare' ) => __( 'Compare', 'quillbyte' ),
		quillbyte_page_url( 'reviews' ) => __( 'Reviews', 'quillbyte' ),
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
function quillbyte_footer_help_fallback() {
	$items = array(
		quillbyte_page_url( 'status' )  => __( 'Order status', 'quillbyte' ),
		quillbyte_page_url( 'promise' ) => __( 'Proofs & reprints', 'quillbyte' ),
		quillbyte_page_url( 'booking' ) => __( 'Book a design call', 'quillbyte' ),
		quillbyte_page_url( 'pricing' ) => __( 'Pricing', 'quillbyte' ),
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
function quillbyte_footer_shop_fallback() {
	echo '<ul class="menu">';
	foreach ( quillbyte_default_categories() as $slug => $cat ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( quillbyte_category_url( $slug ) ), esc_html( $cat[0] ) );
	}
	echo '</ul>';
}

/**
 * Render a Quillbyte Core shortcode, or a notice when the plugin is missing.
 *
 * @param string $tag  Shortcode tag.
 * @param string $atts Attributes string.
 */
function quillbyte_render_feature( $tag, $atts = '' ) {
	if ( shortcode_exists( $tag ) ) {
		echo do_shortcode( '[' . $tag . ( $atts ? ' ' . $atts : '' ) . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<div class="notice-card">' . esc_html__( 'Activate the Quillbyte Core plugin (and WooCommerce) to switch this feature on.', 'quillbyte' ) . '</div>';
}

/**
 * Newsletter form (posts to Quillbyte Core when active).
 *
 * @param string $context Where the form appears.
 */
function quillbyte_newsletter_form( $context = 'section' ) {
	$status = isset( $_GET['qb_news'] ) ? sanitize_key( wp_unslash( $_GET['qb_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="newsletter-form newsletter-form--<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="quillbyte_subscribe">
		<?php wp_nonce_field( 'quillbyte_subscribe', 'qb_news_nonce' ); ?>
		<input type="hidden" name="redirect" value="<?php echo esc_url( remove_query_arg( 'qb_news', quillbyte_current_url() ) ); ?>">
		<label class="screen-reader-text" for="qb-news-<?php echo esc_attr( $context ); ?>"><?php esc_html_e( 'Email address', 'quillbyte' ); ?></label>
		<span class="hp-field" aria-hidden="true"><input type="text" name="qb_website" tabindex="-1" autocomplete="off"></span>
		<input id="qb-news-<?php echo esc_attr( $context ); ?>" type="email" name="email" required placeholder="<?php esc_attr_e( 'Your email address', 'quillbyte' ); ?>" autocomplete="email">
		<button class="button button--accent" type="submit"><?php esc_html_e( 'Subscribe', 'quillbyte' ); ?></button>
	</form>
	<?php if ( 'ok' === $status ) : ?>
		<p class="form-note form-note--ok" role="status"><?php esc_html_e( 'Subscribed. Your 10% welcome code is on its way.', 'quillbyte' ); ?></p>
	<?php elseif ( 'invalid' === $status ) : ?>
		<p class="form-note form-note--error" role="alert"><?php esc_html_e( 'That email address did not look right. Check it and try again.', 'quillbyte' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Absolute URL of the current request.
 *
 * @return string
 */
function quillbyte_current_url() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return set_url_scheme( 'http://' . $host . $uri );
}

/**
 * Post meta line.
 */
function quillbyte_posted_on() {
	printf(
		'<p class="entry-meta"><time datetime="%1$s">%2$s</time>, %3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( __( '%d min read', 'quillbyte' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ) )
	);
}

/**
 * FAQ list markup.
 *
 * @param array  $faqs  [question, answer] pairs.
 * @param string $title Heading.
 */
function quillbyte_faq_block( $faqs, $title ) {
	?>
	<section class="faq" aria-labelledby="faq-title">
		<h2 id="faq-title"><?php echo esc_html( $title ); ?></h2>
		<?php foreach ( $faqs as $faq ) : ?>
			<details>
				<summary><?php echo esc_html( $faq[0] ); ?></summary>
				<p><?php echo esc_html( $faq[1] ); ?></p>
			</details>
		<?php endforeach; ?>
	</section>
	<?php
}

/**
 * Page content (if any) under a landing template.
 */
function quillbyte_page_content() {
	while ( have_posts() ) {
		the_post();
		if ( get_the_content() ) {
			echo '<div class="entry-content">';
			the_content();
			echo '</div>';
		}
	}
}
