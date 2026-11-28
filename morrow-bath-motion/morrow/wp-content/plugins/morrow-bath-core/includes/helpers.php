<?php
/**
 * Shared helpers: settings, references, form notices, redirects, rate limits and mail.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Default settings, editable under Morrow → Settings. */
function morrow_default_settings() {
	return array(
		'consult_days'     => array( 2, 3, 4, 5, 6 ), // ISO weekday numbers, Tue–Sat.
		'consult_slots'    => array( '10:00', '11:00', '13:00', '14:00', '15:30', '16:30' ),
		'consult_capacity' => 1,
		'consult_lead'     => 1,   // Days of notice needed.
		'consult_horizon'  => 42,  // How many days ahead people can book.
		'price_reset'      => 0,
		'price_shelf'      => 25,
		'price_gift'       => 35,
		'pouch_credit'     => 1.00,
		'notify_email'     => '',
		'studio_address'   => '418 Alder Street, Berkeley, CA 94710',
	);
}

function morrow_settings() {
	$saved = get_option( 'morrow_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), morrow_default_settings() );
}

function morrow_setting( $key ) {
	$s = morrow_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

/** Where staff notifications go. */
function morrow_notify_email() {
	$email = morrow_setting( 'notify_email' );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

/** Short unique reference such as MC-7KQ2XP for the given table column. */
function morrow_new_reference( $prefix, $table ) {
	global $wpdb;
	$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	do {
		$code = '';
		for ( $i = 0; $i < 6; $i++ ) {
			$code .= $alphabet[ wp_rand( 0, strlen( $alphabet ) - 1 ) ];
		}
		$ref    = $prefix . '-' . $code;
		$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE reference = %s", $ref ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	} while ( $exists );
	return $ref;
}

function morrow_money( $amount ) {
	$amount = (float) $amount;
	if ( $amount <= 0 ) {
		return __( 'Free', 'morrow-bath-core' );
	}
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $amount ) ) : '$' . number_format( $amount, 2 );
}

/**
 * Redirect back to the page a form was posted from, with query args.
 *
 * wp_get_referer() returns false when the form posts to its own URL (the
 * referer equals REQUEST_URI), which would send people to the home page, so
 * read the raw referer and validate it instead.
 */
function morrow_redirect_back( $args = array(), $anchor = '' ) {
	$back = wp_get_raw_referer();
	$back = $back ? wp_validate_redirect( $back, home_url( '/' ) ) : home_url( '/' );
	$back = remove_query_arg( array( 'mb_form', 'mb_status', 'mb_ref', 'mb_code', 'mb_err' ), $back );
	$back = preg_replace( '/#.*$/', '', $back );
	wp_safe_redirect( add_query_arg( $args, $back ) . ( $anchor ? '#' . $anchor : '' ) );
	exit;
}

/** Notice for the given form, read from the redirect query args. */
function morrow_form_notice( $form ) {
	if ( empty( $_GET['mb_form'] ) || $form !== sanitize_key( wp_unslash( $_GET['mb_form'] ) ) ) {
		return '';
	}
	$status = isset( $_GET['mb_status'] ) ? sanitize_key( wp_unslash( $_GET['mb_status'] ) ) : '';
	$err    = isset( $_GET['mb_err'] ) ? sanitize_text_field( wp_unslash( $_GET['mb_err'] ) ) : '';
	$ref    = isset( $_GET['mb_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['mb_ref'] ) ) : '';
	$code   = isset( $_GET['mb_code'] ) ? sanitize_text_field( wp_unslash( $_GET['mb_code'] ) ) : '';

	$messages = apply_filters( 'morrow_form_messages', array(), $form, $ref, $code );
	if ( 'ok' === $status && isset( $messages['ok'] ) ) {
		return '<div class="mb-notice mb-notice-ok" role="status">' . wp_kses_post( $messages['ok'] ) . '</div>';
	}
	if ( 'error' === $status ) {
		$text = isset( $messages[ $err ] ) ? $messages[ $err ] : __( 'Something went wrong. Please check the form and try again.', 'morrow-bath-core' );
		return '<div class="mb-notice mb-notice-error" role="alert">' . wp_kses_post( $text ) . '</div>';
	}
	return '';
}

/** Honeypot field + nonce + action shared by every public form. */
function morrow_form_fields( $action ) {
	$out  = wp_nonce_field( $action, '_mb_nonce', true, false );
	$out .= '<input type="hidden" name="action" value="' . esc_attr( $action ) . '">';
	$out .= '<div class="mb-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="mb_website" tabindex="-1" autocomplete="off"></label></div>';
	return $out;
}

/** True when the request passes nonce + honeypot checks. */
function morrow_form_valid( $action ) {
	if ( ! isset( $_POST['_mb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_mb_nonce'] ) ), $action ) ) {
		return false;
	}
	return empty( $_POST['mb_website'] );
}

/** Simple per-IP rate limit: $max submissions per $window seconds per bucket. */
function morrow_rate_limited( $bucket, $max = 3, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
	$key = 'mb_rl_' . $bucket . '_' . md5( $ip . wp_salt( 'nonce' ) );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return true;
	}
	set_transient( $key, $hit + 1, $window );
	return false;
}

function morrow_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return md5( $ip . wp_salt( 'nonce' ) );
}

function morrow_post( $key, $type = 'text' ) {
	if ( ! isset( $_POST[ $key ] ) ) {
		return '';
	}
	$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	switch ( $type ) {
		case 'email':
			return sanitize_email( $raw );
		case 'textarea':
			return sanitize_textarea_field( $raw );
		case 'key':
			return sanitize_key( $raw );
		case 'int':
			return (int) $raw;
		default:
			return sanitize_text_field( $raw );
	}
}

/**
 * Send a plain, branded email. Uses WooCommerce's mailer wrapper when available
 * so it matches order emails.
 */
function morrow_mail( $to, $subject, $heading, $body_html, $reply_to = '' ) {
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$message = WC()->mailer()->wrap_message( $heading, $body_html );
		return WC()->mailer()->send( $to, $subject, $message, $headers );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body_html, $headers );
}

/** Two-column details table for emails. */
function morrow_mail_table( $rows ) {
	$html = '<table cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;margin:12px 0">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border-bottom:1px solid #e5e5e5;width:38%">' . esc_html( $label ) . '</th><td style="border-bottom:1px solid #e5e5e5">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/** Page URL by slug, with a fallback. */
function morrow_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return $fallback ? $fallback : home_url( '/' . $slug . '/' );
}

/** Status label with a coloured pill class. */
function morrow_status_pill( $status, $labels ) {
	$label = isset( $labels[ $status ] ) ? $labels[ $status ] : ucfirst( $status );
	return '<span class="mb-pill mb-pill-' . esc_attr( $status ) . '">' . esc_html( $label ) . '</span>';
}
