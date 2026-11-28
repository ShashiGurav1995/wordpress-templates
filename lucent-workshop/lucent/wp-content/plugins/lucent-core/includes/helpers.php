<?php
/**
 * Shared helpers: table names, redirects, notices, rate limiting.
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full table name for one of the plugin's tables.
 *
 * @param string $name workshops|bookings|messages|subscribers.
 */
function lucent_core_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'lucent_' . $name;
}

/**
 * Where a front-end form should send the visitor back to.
 *
 * wp_get_referer() returns false when a form posts to its own page, so the raw
 * referer is validated instead. Falls back to $fallback, then the home page.
 */
function lucent_core_back_url( $fallback = '' ) {
	$raw = wp_get_raw_referer();
	$url = $raw ? wp_validate_redirect( $raw, '' ) : '';
	if ( ! $url ) {
		$url = $fallback ? $fallback : home_url( '/' );
	}
	return remove_query_arg( array( 'lucent_notice', 'lucent_ref' ), $url );
}

/**
 * Redirect back with a notice code (and optional anchor).
 */
function lucent_core_redirect_notice( $code, $anchor = '', $extra = array() ) {
	$url = add_query_arg( array_merge( array( 'lucent_notice' => $code ), $extra ), lucent_core_back_url() );
	if ( $anchor ) {
		$url .= '#' . $anchor;
	}
	wp_safe_redirect( $url );
	exit;
}

/**
 * Human messages for notice codes, grouped by form.
 */
function lucent_core_notice_messages() {
	return array(
		'booked'        => array( 'success', __( 'Your seat request is in. We have emailed your booking reference and will confirm within one working day.', 'lucent-core' ) ),
		'booking_full'  => array( 'error', __( 'Sorry, that session no longer has enough seats. Please choose another date.', 'lucent-core' ) ),
		'booking_date'  => array( 'error', __( 'Please choose one of the listed workshop dates.', 'lucent-core' ) ),
		'booking_cancelled' => array( 'success', __( 'Your booking has been cancelled. We hope to see you at the table another time.', 'lucent-core' ) ),
		'subscribed'    => array( 'success', __( 'Welcome to the Lucent letter. Your 10% code is LETTER10.', 'lucent-core' ) ),
		'already'       => array( 'success', __( 'You are already on the list. Thank you for making with us.', 'lucent-core' ) ),
		'unsubscribed'  => array( 'success', __( 'You have been unsubscribed from the Lucent letter.', 'lucent-core' ) ),
		'sent'          => array( 'success', __( 'Thank you. Your message is with the studio and we will reply within two working days.', 'lucent-core' ) ),
		'invalid'       => array( 'error', __( 'Please check the highlighted details and try again.', 'lucent-core' ) ),
		'email'         => array( 'error', __( 'Please enter a valid email address.', 'lucent-core' ) ),
		'slow'          => array( 'error', __( 'You have sent a few requests in a row. Please wait a few minutes and try again.', 'lucent-core' ) ),
		'expired'       => array( 'error', __( 'Your session expired. Please submit the form again.', 'lucent-core' ) ),
	);
}

/**
 * Render the notice for the current request if it belongs to the given form.
 *
 * @param string[] $codes Codes this form may show.
 */
function lucent_core_render_notice( $codes ) {
	if ( empty( $_GET['lucent_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return '';
	}
	$code = sanitize_key( wp_unslash( $_GET['lucent_notice'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! in_array( $code, $codes, true ) ) {
		return '';
	}
	$all = lucent_core_notice_messages();
	if ( ! isset( $all[ $code ] ) ) {
		return '';
	}
	$text = $all[ $code ][1];
	if ( 'booked' === $code && ! empty( $_GET['lucent_ref'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		/* translators: %s: booking reference */
		$text .= ' ' . sprintf( __( 'Reference: %s.', 'lucent-core' ), sanitize_text_field( wp_unslash( $_GET['lucent_ref'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	return '<div class="lucent-notice lucent-notice--' . esc_attr( $all[ $code ][0] ) . '" role="status">' . esc_html( $text ) . '</div>';
}

/**
 * Hashed client IP (never stored raw).
 */
function lucent_core_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/**
 * Simple rate limit: at most $max actions per $window seconds per IP and bucket.
 *
 * @return bool True when the request is allowed.
 */
function lucent_core_rate_ok( $bucket, $max = 4, $window = 600 ) {
	$key   = 'lucent_rl_' . $bucket . '_' . substr( lucent_core_ip_hash(), 0, 20 );
	$count = (int) get_transient( $key );
	if ( $count >= $max ) {
		return false;
	}
	set_transient( $key, $count + 1, $window );
	return true;
}

/**
 * True when the honeypot field was filled (a bot).
 */
function lucent_core_is_bot() {
	return ! empty( $_POST['lucent_website'] ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Honeypot field markup, hidden from people.
 */
function lucent_core_honeypot() {
	return '<p class="lucent-hp" aria-hidden="true"><label>Website <input type="text" name="lucent_website" tabindex="-1" autocomplete="off"></label></p>';
}

/**
 * Send a plain-text email, wrapped so local mail failures never break a form.
 */
function lucent_core_mail( $to, $subject, $body ) {
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	try {
		return (bool) wp_mail( $to, $subject, $body, $headers );
	} catch ( \Throwable $e ) {
		return false;
	}
}

/**
 * Format a price without WooCommerce markup.
 */
function lucent_core_money( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
	}
	return '$' . number_format_i18n( (float) $amount, 2 );
}
