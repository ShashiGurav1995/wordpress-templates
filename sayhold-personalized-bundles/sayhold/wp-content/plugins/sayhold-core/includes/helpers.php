<?php
/**
 * Shared helpers: settings, page lookups, bundle data, dates, mail and icons.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is WooCommerce active?
 *
 * @return bool
 */
function sayhold_has_wc() {
	return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
}

/**
 * Default settings.
 *
 * @return array
 */
function sayhold_default_settings() {
	return array(
		'wrap_price'        => 6,
		'rush_price'        => 12,
		'rush_days'         => 3,
		'session_price'     => 15,
		'session_free_over' => 80,
		'free_ship_over'    => 75,
		'volume_tiers'      => "10|10\n25|15",
		'studio_email'      => get_option( 'admin_email' ),
		'booking_days'      => 30,
		'booking_open'      => '10:00',
		'booking_close'     => '17:00',
		'booking_weekdays'  => '1,2,3,4,5,6',
		'review_hold_links' => 1,
	);
}

/**
 * One setting, falling back to its default.
 *
 * @param string $key Key.
 * @return mixed
 */
function sayhold_setting( $key ) {
	$saved    = (array) get_option( 'sayhold_settings', array() );
	$defaults = sayhold_default_settings();
	if ( isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Split a textarea into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function sayhold_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/**
 * URL of a page created by setup, by key. Falls back to the home URL.
 *
 * @param string $key Key such as pricing, booking, reviews, compare, order-status, proof.
 * @return string
 */
function sayhold_page_url( $key ) {
	$pages = (array) get_option( 'sayhold_pages', array() );
	if ( ! empty( $pages[ $key ] ) && 'publish' === get_post_status( $pages[ $key ] ) ) {
		return get_permalink( $pages[ $key ] );
	}
	return home_url( '/' . $key . '/' );
}

/**
 * Page ID created by setup, by key.
 *
 * @param string $key Key.
 * @return int
 */
function sayhold_page_id( $key ) {
	$pages = (array) get_option( 'sayhold_pages', array() );
	return empty( $pages[ $key ] ) ? 0 : (int) $pages[ $key ];
}

/**
 * Preview shapes the live preview can draw.
 *
 * @return array slug => label
 */
function sayhold_preview_shapes() {
	return array(
		'board'    => __( 'Square board / plaque', 'sayhold-core' ),
		'disc'     => __( 'Round disc / coaster', 'sayhold-core' ),
		'dish'     => __( 'Ceramic dish', 'sayhold-core' ),
		'stone'    => __( 'Stone', 'sayhold-core' ),
		'book'     => __( 'Book / album cover', 'sayhold-core' ),
		'box'      => __( 'Box lid', 'sayhold-core' ),
		'tag'      => __( 'Tag / key fob / bookmark', 'sayhold-core' ),
		'ornament' => __( 'Ornament', 'sayhold-core' ),
		'print'    => __( 'Framed print', 'sayhold-core' ),
		'card'     => __( 'Card / postcard', 'sayhold-core' ),
	);
}

/**
 * Parse "Name | +price" finish lines.
 *
 * @param string $raw Raw textarea.
 * @return array[] Each: name, price.
 */
function sayhold_parse_finishes( $raw ) {
	$out = array();
	foreach ( sayhold_lines( $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$out[] = array(
			'name'  => sanitize_text_field( $parts[0] ),
			'price' => isset( $parts[1] ) ? max( 0, (float) str_replace( array( '+', '$', '£', '€' ), '', $parts[1] ) ) : 0,
		);
	}
	return $out;
}

/**
 * All bundle data for a product, with defaults.
 *
 * @param WC_Product|int $product Product or ID.
 * @return array
 */
function sayhold_bundle( $product ) {
	$id = is_object( $product ) ? $product->get_id() : (int) $product;
	if ( $id && 'product_variation' === get_post_type( $id ) ) {
		$id = (int) wp_get_post_parent_id( $id );
	}
	$get = function ( $key, $default = '' ) use ( $id ) {
		$v = get_post_meta( $id, '_sh_' . $key, true );
		return ( '' === $v || false === $v ) ? $default : $v;
	};
	$formats = array();
	$terms   = get_the_terms( $id, 'sh_format' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$formats[ $t->slug ] = $t->name;
		}
	}
	return array(
		'enabled'       => 'no' !== $get( 'enabled', 'yes' ),
		'material'      => $get( 'material' ),
		'studio'        => $get( 'studio' ),
		'studio_place'  => $get( 'studio_place' ),
		'size'          => $get( 'size' ),
		'lead_days'     => max( 1, (int) $get( 'lead_days', 5 ) ),
		'engrave_lines' => max( 0, min( 3, (int) $get( 'engrave_lines', 2 ) ) ),
		'engrave_chars' => max( 6, (int) $get( 'engrave_chars', 22 ) ),
		'finishes'      => sayhold_parse_finishes( $get( 'finishes' ) ),
		'say_minutes'   => max( 1, (int) $get( 'say_minutes', 3 ) ),
		'inbox'         => sayhold_lines( $get( 'inbox' ) ),
		'indigital'     => sayhold_lines( $get( 'indigital' ) ),
		'eco'           => $get( 'eco' ),
		'shape'         => $get( 'shape', 'board' ),
		'tag'           => $get( 'tag', 'nfc' ),
		'formats'       => $formats,
	);
}

/**
 * Add business days (Mon–Fri) to today.
 *
 * @param int $days Days.
 * @return int Timestamp.
 */
function sayhold_business_days_from_now( $days ) {
	$ts = current_time( 'timestamp' );
	$n  = 0;
	while ( $n < $days ) {
		$ts += DAY_IN_SECONDS;
		if ( (int) wp_date( 'N', $ts ) < 6 ) {
			++$n;
		}
	}
	return $ts;
}

/**
 * "Ships by Tue 15 Dec" label.
 *
 * @param int $lead_days Production days.
 * @return string
 */
function sayhold_ship_by_label( $lead_days ) {
	return wp_date( 'D j M', sayhold_business_days_from_now( (int) $lead_days ) );
}

/**
 * Plain price string without HTML.
 *
 * @param float $amount Amount.
 * @return string
 */
function sayhold_money( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ) );
	}
	return '$' . number_format_i18n( (float) $amount, 2 );
}

/**
 * Simple rate limit per visitor IP.
 *
 * @param string $bucket Bucket name.
 * @param int    $max    Max hits.
 * @param int    $window Seconds.
 * @return bool True when allowed.
 */
function sayhold_rate_ok( $bucket, $max = 8, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	$key = 'sh_rl_' . md5( $bucket . '|' . $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return false;
	}
	set_transient( $key, $hit + 1, $window );
	return true;
}

/**
 * Send an email wrapped in the WooCommerce email template when available.
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Heading inside the email.
 * @param string $html    Body HTML.
 * @return bool
 */
function sayhold_mail( $to, $subject, $heading, $html ) {
	if ( ! is_email( $to ) ) {
		return false;
	}
	if ( sayhold_has_wc() && function_exists( 'WC' ) ) {
		$mailer = WC()->mailer();
		$body   = $mailer->wrap_message( $heading, $html );
		return $mailer->send( $to, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * Inline SVG icons for formats and UI.
 *
 * @param string $name Icon name.
 * @return string SVG markup.
 */
function sayhold_icon( $name ) {
	$paths = array(
		'video-message' => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10l5-3v10l-5-3z"/>',
		'voice-note'    => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
		'playlist'      => '<path d="M4 6h11M4 11h11M4 16h7"/><circle cx="17" cy="17" r="3"/><path d="M20 17V5l2 1"/>',
		'photo-story'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-8 8"/>',
		'timed-letters' => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 8l9 6 9-6"/>',
		'tap'           => '<circle cx="12" cy="12" r="2.2"/><path d="M8.5 8.5a5 5 0 0 0 0 7M15.5 8.5a5 5 0 0 1 0 7M5.6 5.6a9 9 0 0 0 0 12.8M18.4 5.6a9 9 0 0 1 0 12.8"/>',
		'check'         => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'truck'         => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'leaf'          => '<path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19l7-7"/>',
		'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'heart'         => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
		'star'          => '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/>',
		'eye'           => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'infinity'      => '<path d="M7 9c-2 0-3.5 1.4-3.5 3S5 15 7 15c3.5 0 6.5-6 10-6 2 0 3.5 1.4 3.5 3S19 15 17 15c-3.5 0-6.5-6-10-6z"/>',
		'gift'          => '<rect x="3" y="9" width="18" height="12" rx="1"/><path d="M3 13h18M12 9v12M12 9c-2-4-6-4-6-1.5S9 9 12 9zm0 0c2-4 6-4 6-1.5S15 9 12 9z"/>',
		'bolt'          => '<path d="M13 3L5 13h6l-1 8 8-10h-6z"/>',
		'mic'           => '<rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/>',
	);
	$p = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['tap'];
	return '<svg class="sh-ico sh-ico--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Star rating markup.
 *
 * @param float $rating Rating 0–5.
 * @return string
 */
function sayhold_stars_html( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	/* translators: %s: rating out of five. */
	$label = sprintf( __( 'Rated %s out of 5', 'sayhold-core' ), number_format_i18n( $rating, 1 ) );
	return '<span class="sh-stars" style="--sh-rating:' . esc_attr( $rating ) . '" role="img" aria-label="' . esc_attr( $label ) . '"><span aria-hidden="true">★★★★★</span></span>';
}

/**
 * The Say page label for a format slug.
 *
 * @param string $slug Format slug.
 * @return string
 */
function sayhold_format_label( $slug ) {
	$term = get_term_by( 'slug', $slug, 'sh_format' );
	if ( $term && ! is_wp_error( $term ) ) {
		return $term->name;
	}
	return ucwords( str_replace( '-', ' ', (string) $slug ) );
}

/**
 * Volume tiers: [ [min_qty, percent], ... ] sorted by min qty.
 *
 * @return array
 */
function sayhold_volume_tiers() {
	$tiers = array();
	foreach ( sayhold_lines( sayhold_setting( 'volume_tiers' ) ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( count( $p ) >= 2 && (int) $p[0] > 1 && (float) $p[1] > 0 ) {
			$tiers[] = array( (int) $p[0], min( 50, (float) $p[1] ) );
		}
	}
	usort(
		$tiers,
		function ( $a, $b ) {
			return $a[0] - $b[0];
		}
	);
	return $tiers;
}
