<?php
/**
 * Settings, form state and email helpers shared by the front-end forms.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin settings merged over defaults.
 */
function fableboard_settings() {
	$defaults = array(
		'tables'         => 2,                                 // Tables that can be booked per slot.
		'slots'          => '12:00,14:00,16:00,18:00',         // 90-minute sessions.
		'open_days'      => array( 3, 4, 5, 6, 0 ),            // Wed–Sun (PHP `w`: 0 = Sunday).
		'days_ahead'     => 60,
		'min_group'      => 2,
		'max_group'      => 6,
		'notify_email'   => get_option( 'admin_email' ),
		'welcome_coupon' => 'FIRSTGAME10',
	);
	$saved = get_option( 'fableboard_settings', array() );
	$s     = wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	$s['open_days'] = array_map( 'intval', (array) $s['open_days'] );
	return $s;
}

/**
 * Configured booking slots as an array of HH:MM strings.
 */
function fableboard_booking_slots() {
	$slots = array_filter( array_map( 'trim', explode( ',', (string) fableboard_settings()['slots'] ) ) );
	$slots = array_values( array_filter( $slots, static fn( $s ) => (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $s ) ) );
	sort( $slots );
	return $slots;
}

function fableboard_format_slot( $slot ) {
	if ( ! $slot ) {
		return __( 'Time to confirm', 'fableboard' );
	}
	$ts = strtotime( '2000-01-01 ' . $slot );
	return $ts ? date_i18n( get_option( 'time_format', 'g:i a' ), $ts ) : $slot;
}

function fableboard_format_date( $date ) {
	$ts = strtotime( $date . ' 12:00:00' );
	return $ts ? date_i18n( 'D j M Y', $ts ) : $date;
}

/* ------------------------------------------------------------------ *
 * Form state (errors + sticky values for re-rendering after a failed POST)
 * ------------------------------------------------------------------ */

function fableboard_form_set( $form, array $errors, array $values ) {
	$GLOBALS['fableboard_forms'][ $form ] = array(
		'errors' => $errors,
		'values' => $values,
	);
}

function fableboard_form_errors( $form ) {
	return $GLOBALS['fableboard_forms'][ $form ]['errors'] ?? array();
}

function fableboard_form_value( $form, $key, $default = '' ) {
	return $GLOBALS['fableboard_forms'][ $form ]['values'][ $key ] ?? $default;
}

/**
 * Render an error summary for a form (focusable for screen readers).
 */
function fableboard_form_error_html( $form ) {
	$errors = fableboard_form_errors( $form );
	if ( ! $errors ) {
		return '';
	}
	$html = '<div class="fb-alert fb-alert--error" role="alert" tabindex="-1"><strong>' . esc_html__( 'Please check the form:', 'fableboard' ) . '</strong><ul>';
	foreach ( $errors as $error ) {
		$html .= '<li>' . esc_html( $error ) . '</li>';
	}
	return $html . '</ul></div>';
}

/**
 * Read a POSTed text field.
 */
function fableboard_post( $key, $type = 'text' ) {
	if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- callers verify nonces.
		return '';
	}
	$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore
	if ( is_array( $raw ) ) {
		return '';
	}
	switch ( $type ) {
		case 'email':
			return sanitize_email( $raw );
		case 'textarea':
			return sanitize_textarea_field( $raw );
		case 'int':
			return (int) $raw;
		default:
			return sanitize_text_field( $raw );
	}
}

/**
 * Basic per-IP throttle for public forms.
 *
 * @return bool True when the request is allowed.
 */
function fableboard_throttle( $form, $max = 5, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'fb_throttle_' . $form . '_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return false;
	}
	set_transient( $key, $hit + 1, $window );
	return true;
}

/**
 * True when the honeypot field was filled in (bots).
 */
function fableboard_is_spam() {
	return '' !== fableboard_post( 'fb_website' );
}

function fableboard_honeypot_html() {
	return '<p class="fb-hp" aria-hidden="true"><label>Website<input type="text" name="fb_website" tabindex="-1" autocomplete="off"></label></p>';
}

/**
 * Current URL without our result query args, for redirects back to the form page.
 */
function fableboard_form_return_url( array $remove = array() ) {
	$id  = get_queried_object_id();
	$url = $id ? get_permalink( $id ) : ( wp_get_raw_referer() ? wp_get_raw_referer() : home_url( '/' ) );
	return remove_query_arg( array_merge( array( 'booking', 'ref', 'contact', 'subscribed' ), $remove ), $url );
}

/* ------------------------------------------------------------------ *
 * Email
 * ------------------------------------------------------------------ */

/**
 * Send an HTML email using the WooCommerce email wrapper when available, so the
 * message matches the store's order emails.
 *
 * @param string|array $to
 * @param string       $subject
 * @param string       $heading
 * @param string       $body_html Inner HTML (already escaped).
 * @param array        $headers   Extra headers (e.g. Reply-To).
 */
function fableboard_mail( $to, $subject, $heading, $body_html, array $headers = array() ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body_html );
		return $mailer->send( $to, $subject, $message, array_merge( array( 'Content-Type: text/html; charset=UTF-8' ), $headers ) );
	}
	$headers[] = 'Content-Type: text/html; charset=UTF-8';
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body_html, $headers );
}

/**
 * Render label/value rows as a simple HTML table for emails.
 */
function fableboard_mail_rows( array $rows ) {
	$html = '<table cellspacing="0" cellpadding="6" style="width:100%;border:1px solid #e5e5e5;border-collapse:collapse">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border:1px solid #e5e5e5;width:35%">' . esc_html( $label ) . '</th><td style="border:1px solid #e5e5e5">' . nl2br( esc_html( (string) $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}
