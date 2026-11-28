<?php
/**
 * Shared helpers.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is WooCommerce active?
 *
 * @return bool
 */
function benchwren_core_has_wc() {
	return class_exists( 'WooCommerce' );
}

/**
 * Send a branded HTML email (WooCommerce wrapper when available).
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Heading.
 * @param string $html    Body HTML.
 * @return bool
 */
function benchwren_core_mail( $to, $subject, $heading, $html ) {
	if ( benchwren_core_has_wc() && function_exists( 'WC' ) ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $html );
		return $mailer->send( $to, $subject, $message, "Content-Type: text/html\r\n" );
	}
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $html, $headers );
}

/**
 * Simple per-IP rate limiter.
 *
 * @param string $bucket Bucket name.
 * @param int    $max    Max hits.
 * @param int    $window Window in seconds.
 * @return bool True when the limit is exceeded.
 */
function benchwren_core_rate_limited( $bucket, $max = 10, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'bwc_rl_' . $bucket . '_' . md5( $ip . wp_salt( 'nonce' ) );
	$n   = (int) get_transient( $key );
	if ( $n >= $max ) {
		return true;
	}
	set_transient( $key, $n + 1, $window );
	return false;
}

/**
 * Money formatter (store currency when WooCommerce is active).
 *
 * @param float $amount Amount.
 * @return string Plain text.
 */
function benchwren_core_money( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return wp_strip_all_tags( wc_price( $amount, array( 'decimals' => floor( $amount ) == $amount ? 0 : 2 ) ) ); // phpcs:ignore Universal.Operators.StrictComparisons
	}
	return '$' . number_format_i18n( $amount, 2 );
}
