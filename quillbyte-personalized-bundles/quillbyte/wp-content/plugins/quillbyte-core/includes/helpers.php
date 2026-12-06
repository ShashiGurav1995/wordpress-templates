<?php
/**
 * Shared helpers.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is WooCommerce active?
 *
 * @return bool
 */
function quillbyte_core_has_wc() {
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
function quillbyte_core_mail( $to, $subject, $heading, $html ) {
	if ( quillbyte_core_has_wc() && function_exists( 'WC' ) ) {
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
function quillbyte_core_rate_limited( $bucket, $max = 10, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'qbc_rl_' . $bucket . '_' . md5( $ip . wp_salt( 'nonce' ) );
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
function quillbyte_core_money( $amount ) {
	$amount = (float) $amount;
	if ( function_exists( 'wc_price' ) ) {
		return wp_strip_all_tags( wc_price( $amount, array( 'decimals' => floor( $amount ) == $amount ? 0 : 2 ) ) ); // phpcs:ignore Universal.Operators.StrictComparisons
	}
	return '$' . number_format_i18n( $amount, 2 );
}

/**
 * Split a textarea value into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function quillbyte_core_split_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * URL of a page that uses a given theme template (falls back to a slug).
 *
 * @param string $template Template file, e.g. page-templates/template-booking.php.
 * @param string $slug     Fallback slug.
 * @return string
 */
function quillbyte_core_template_url( $template, $slug ) {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $pages ) {
		return get_permalink( $pages[0] );
	}
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Store option (shared with the theme's Customizer; works without the theme too).
 *
 * @param string $key     Key without the quillbyte_ prefix.
 * @param mixed  $default Default.
 * @return mixed
 */
function quillbyte_core_opt( $key, $default ) {
	return get_theme_mod( 'quillbyte_' . $key, $default );
}
