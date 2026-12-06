<?php
/**
 * Shared helpers.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is WooCommerce loaded?
 *
 * @return bool
 */
function fettlebox_core_has_wc() {
	return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
}

/**
 * Send a branded HTML email. Uses the WooCommerce email wrapper when available.
 *
 * @param string|array $to      Recipient(s).
 * @param string       $subject Subject.
 * @param string       $heading Heading inside the email.
 * @param string       $html    Body HTML.
 * @return bool
 */
function fettlebox_core_mail( $to, $subject, $heading, $html ) {
	if ( fettlebox_core_has_wc() && function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer = WC()->mailer();
		$body   = $mailer->wrap_message( $heading, $html );
		$email  = new WC_Email();
		$body   = $email->style_inline( $body );
		return $mailer->send( $to, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
	}
	$body = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto"><h2 style="color:#1b1f23">' . esc_html( $heading ) . '</h2>' . $html . '</div>';
	return wp_mail( $to, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * Simple per-visitor rate limit backed by transients.
 *
 * @param string $bucket Bucket name.
 * @param int    $max    Attempts allowed in the window.
 * @param int    $window Window in seconds.
 * @return bool True when the visitor is over the limit.
 */
function fettlebox_core_rate_limited( $bucket, $max = 10, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'fbc_rl_' . $bucket . '_' . md5( $ip . wp_salt( 'nonce' ) );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return true;
	}
	set_transient( $key, $hit + 1, $window );
	return false;
}

/**
 * Format money with WooCommerce when available.
 *
 * @param float $amount Amount.
 * @return string Plain-text price.
 */
function fettlebox_core_money( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return wp_strip_all_tags( html_entity_decode( wc_price( $amount ), ENT_QUOTES, 'UTF-8' ) );
	}
	return '$' . number_format_i18n( (float) $amount, 2 );
}

/**
 * Normalise a model or part number for matching: upper-case, letters and digits only.
 *
 * "awt 5200-b" → "AWT5200B".
 *
 * @param string $value Raw value.
 * @return string
 */
function fettlebox_core_normalize( $value ) {
	$value = strtoupper( (string) $value );
	return (string) preg_replace( '/[^A-Z0-9]/', '', $value );
}

/**
 * Split a textarea / comma list into clean, unique values.
 *
 * @param string $raw Raw text.
 * @return string[]
 */
function fettlebox_core_split_list( $raw ) {
	$parts = preg_split( '/[\r\n,]+/', (string) $raw );
	$out   = array();
	foreach ( $parts as $p ) {
		$p = trim( wp_strip_all_tags( $p ) );
		if ( '' !== $p ) {
			$out[ strtoupper( $p ) ] = $p;
		}
	}
	return array_values( $out );
}

/**
 * The model number the visitor saved ("My model"), from the cookie set by the theme.
 *
 * @return string Display form, or empty string.
 */
function fettlebox_core_current_model() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( isset( $_GET['fb_model'] ) ) {
		$m = sanitize_text_field( wp_unslash( $_GET['fb_model'] ) );
	} elseif ( isset( $_COOKIE['fb_model'] ) ) {
		$m = sanitize_text_field( wp_unslash( $_COOKIE['fb_model'] ) );
	} else {
		$m = '';
	}
	// phpcs:enable
	$m = substr( preg_replace( '/[^A-Za-z0-9 \-\.\/]/', '', $m ), 0, 40 );
	return trim( $m );
}

/**
 * Find a published page that uses a given page template.
 *
 * @param string $template Template file, e.g. page-templates/template-booking.php.
 * @return string URL or empty.
 */
function fettlebox_core_page_by_template( $template ) {
	$ids = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $ids ? get_permalink( $ids[0] ) : '';
}
