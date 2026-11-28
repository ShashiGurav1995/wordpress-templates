<?php
/**
 * Shared helpers: settings, table names, e-mail, redirects.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function hearth_hollow_core_defaults() {
	return array(
		'notify_email'     => get_option( 'admin_email' ),
		'booking_days'     => array( 2, 3, 4, 5, 6 ), // ISO weekday numbers: Tue–Sat.
		'booking_slots'    => '10:00, 11:00, 13:30, 15:00, 16:30',
		'booking_horizon'  => 21,
		'sub_discount'     => 10,
		'sub_discount_two' => 15,
		'welcome_coupon'   => 'HOLLOW10',
	);
}

function hearth_hollow_core_settings() {
	$saved = get_option( 'hearth_hollow_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), hearth_hollow_core_defaults() );
}

function hearth_hollow_core_setting( $key ) {
	$s = hearth_hollow_core_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

function hearth_hollow_core_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'hh_' . $name;
}

/** Booking time slots as an array of HH:MM strings. */
function hearth_hollow_core_booking_slots() {
	$slots = array_filter( array_map( 'trim', explode( ',', (string) hearth_hollow_core_setting( 'booking_slots' ) ) ) );
	return array_values( array_filter( $slots, function ( $s ) { return (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $s ); } ) );
}

/** Bookable dates (Y-m-d => label) from tomorrow until the horizon, on the configured weekdays. */
function hearth_hollow_core_booking_dates() {
	$days    = array_map( 'intval', (array) hearth_hollow_core_setting( 'booking_days' ) );
	$horizon = max( 1, (int) hearth_hollow_core_setting( 'booking_horizon' ) );
	$tz      = wp_timezone();
	$out     = array();
	$day     = new DateTimeImmutable( 'tomorrow', $tz );
	for ( $i = 0; $i < $horizon; $i++ ) {
		$d = $day->modify( "+{$i} day" );
		if ( in_array( (int) $d->format( 'N' ), $days, true ) ) {
			$out[ $d->format( 'Y-m-d' ) ] = wp_date( 'D j M', $d->getTimestamp(), $tz );
		}
	}
	return $out;
}

/** "Tuesday 24 November · 10:00" for a Y-m-d date in the site timezone. */
function hearth_hollow_core_format_slot( $date, $time = '' ) {
	try {
		$d = new DateTimeImmutable( $date . ' 12:00', wp_timezone() );
	} catch ( Exception $e ) {
		return $date . ( $time ? ' · ' . $time : '' );
	}
	return wp_date( 'l j F', $d->getTimestamp() ) . ( $time ? ' · ' . $time : '' );
}

/** Slots already taken (not cancelled), as "Y-m-d H:i" => true. */
function hearth_hollow_core_taken_slots() {
	global $wpdb;
	$t    = hearth_hollow_core_table( 'bookings' );
	$rows = $wpdb->get_results( "SELECT slot_date, slot_time FROM {$t} WHERE status <> 'cancelled' AND slot_date >= CURDATE()" );
	$out  = array();
	foreach ( (array) $rows as $r ) {
		$out[ $r->slot_date . ' ' . $r->slot_time ] = true;
	}
	return $out;
}

/** Send a branded e-mail through the WooCommerce mailer when available. */
function hearth_hollow_core_mail( $to, $subject, $heading, $html_body ) {
	if ( ! $to || ! is_email( $to ) ) return false;
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer = WC()->mailer();
		return $mailer->send( $to, $subject, $mailer->wrap_message( $heading, $html_body ) );
	}
	return wp_mail( $to, $subject, $html_body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

function hearth_hollow_core_notify_admin( $subject, $rows ) {
	$body = '<table cellpadding="6" style="border-collapse:collapse">';
	foreach ( $rows as $label => $value ) {
		$body .= '<tr><th align="left" style="border-bottom:1px solid #eee">' . esc_html( $label ) . '</th><td style="border-bottom:1px solid #eee">' . nl2br( esc_html( (string) $value ) ) . '</td></tr>';
	}
	$body .= '</table>';
	return hearth_hollow_core_mail( hearth_hollow_core_setting( 'notify_email' ), '[Hearth & Hollow] ' . $subject, $subject, $body );
}

/** Redirect back to the form's page with a status flag and anchor. */
function hearth_hollow_core_back( $status, $anchor = '', $extra = array() ) {
	$url = wp_get_referer();
	if ( ! $url ) $url = home_url( '/' );
	$url = remove_query_arg( array( 'hh', 'hh_err' ), $url );
	$url = preg_replace( '/#.*$/', '', $url );
	$url = add_query_arg( array_merge( array( 'hh' => $status ), $extra ), $url );
	wp_safe_redirect( $url . ( $anchor ? '#' . $anchor : '' ) );
	exit;
}

/** Common request guard for public forms: nonce + honeypot. */
function hearth_hollow_core_guard( $nonce_action, $anchor ) {
	if ( ! isset( $_POST['_hhnonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_hhnonce'] ) ), $nonce_action ) ) {
		hearth_hollow_core_back( 'expired', $anchor );
	}
	if ( ! empty( $_POST['hh_website'] ) ) { // Honeypot: silently pretend success to bots.
		hearth_hollow_core_back( 'ok', $anchor );
	}
}

function hearth_hollow_core_post( $key, $type = 'text' ) {
	if ( ! isset( $_POST[ $key ] ) ) return '';
	$v = wp_unslash( $_POST[ $key ] );
	if ( is_array( $v ) ) return array_map( 'sanitize_text_field', $v );
	switch ( $type ) {
		case 'email':    return sanitize_email( $v );
		case 'textarea': return sanitize_textarea_field( $v );
		case 'int':      return absint( $v );
		default:         return sanitize_text_field( $v );
	}
}

function hearth_hollow_core_honeypot() {
	return '<div class="hh-hp" aria-hidden="true"><label>Website <input type="text" name="hh_website" tabindex="-1" autocomplete="off"></label></div>';
}

/** Status notice for a form, based on ?hh= in the URL. */
function hearth_hollow_core_notice( $form, $messages ) {
	if ( empty( $_GET['hh'] ) ) return '';
	$code = sanitize_key( wp_unslash( $_GET['hh'] ) );
	if ( 'expired' === $code ) {
		return '<div class="hh-notice hh-notice--error" role="alert">' . esc_html__( 'Your session expired before the form was sent. Please try again.', 'hearth-hollow-core' ) . '</div>';
	}
	if ( 0 !== strpos( $code, $form . '-' ) ) return '';
	$key = substr( $code, strlen( $form ) + 1 );
	if ( ! isset( $messages[ $key ] ) ) return '';
	$is_ok = 0 === strpos( $key, 'ok' );
	return '<div class="hh-notice ' . ( $is_ok ? 'hh-notice--ok' : 'hh-notice--error' ) . '" role="' . ( $is_ok ? 'status' : 'alert' ) . '">' . wp_kses_post( $messages[ $key ] ) . '</div>';
}

function hearth_hollow_core_unsubscribe_url( $email ) {
	return add_query_arg( array(
		'action' => 'hh_unsubscribe',
		'email'  => rawurlencode( $email ),
		'token'  => hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) ),
	), admin_url( 'admin-post.php' ) );
}

function hearth_hollow_core_status_label( $status ) {
	$labels = array(
		'pending'    => __( 'Pending', 'hearth-hollow-core' ),
		'confirmed'  => __( 'Confirmed', 'hearth-hollow-core' ),
		'completed'  => __( 'Completed', 'hearth-hollow-core' ),
		'cancelled'  => __( 'Cancelled', 'hearth-hollow-core' ),
		'active'     => __( 'Active', 'hearth-hollow-core' ),
		'paused'     => __( 'Paused', 'hearth-hollow-core' ),
		'new'        => __( 'New', 'hearth-hollow-core' ),
		'read'       => __( 'Read', 'hearth-hollow-core' ),
		'replied'    => __( 'Replied', 'hearth-hollow-core' ),
		'archived'   => __( 'Archived', 'hearth-hollow-core' ),
		'subscribed' => __( 'Subscribed', 'hearth-hollow-core' ),
		'unsubscribed' => __( 'Unsubscribed', 'hearth-hollow-core' ),
	);
	return isset( $labels[ $status ] ) ? $labels[ $status ] : ucfirst( $status );
}
