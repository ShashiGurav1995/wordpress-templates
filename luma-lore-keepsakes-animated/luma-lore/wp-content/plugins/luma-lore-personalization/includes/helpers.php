<?php
/**
 * Shared helpers: settings, rate limiting, redirects, schedule maths.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function llp_default_settings() {
	return array(
		'notify_email'     => get_option( 'admin_email' ),
		'concierge_days'   => array( 1, 2, 3, 4, 5 ),              // ISO weekday numbers, Mon=1.
		'concierge_times'  => array( '10:00', '10:30', '11:00', '11:30', '13:30', '14:00', '14:30', '15:00', '15:30' ),
		'concierge_lead'   => 1,                                   // Earliest booking is tomorrow.
		'concierge_window' => 30,                                  // Bookable days ahead.
		'welcome_coupon'   => 'HELLO10',
		'reminder_default' => 14,
	);
}

function llp_settings() {
	$saved = get_option( 'llp_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), llp_default_settings() );
}

function llp_setting( $key ) {
	$s = llp_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

function llp_notify_email() {
	$email = llp_setting( 'notify_email' );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

function llp_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/** Returns true when the visitor is still under $max submissions of $bucket in $window seconds. */
function llp_rate_ok( $bucket, $max = 5, $window = 600 ) {
	$key  = 'llp_rl_' . $bucket . '_' . substr( llp_ip_hash(), 0, 20 );
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) return false;
	set_transient( $key, $hits + 1, $window );
	return true;
}

/**
 * Where to send a no-JS form submission back to. wp_get_referer() returns false when a
 * form posts to its own page, so use the raw referer and validate it.
 */
function llp_back_url( $fallback = '' ) {
	$ref = wp_get_raw_referer();
	$url = $ref ? wp_validate_redirect( $ref, '' ) : '';
	if ( ! $url ) $url = $fallback ? $fallback : home_url( '/' );
	return remove_query_arg( array( 'llp_form', 'llp_code' ), $url );
}

function llp_token() {
	return wp_generate_password( 32, false, false );
}

function llp_now() {
	return current_time( 'mysql' );
}

function llp_today() {
	return current_datetime()->setTime( 0, 0 );
}

/** All dates a concierge chat can be booked on, as Y-m-d strings. */
function llp_concierge_dates() {
	$days   = array_map( 'intval', (array) llp_setting( 'concierge_days' ) );
	$lead   = max( 0, (int) llp_setting( 'concierge_lead' ) );
	$window = max( 1, (int) llp_setting( 'concierge_window' ) );
	$out    = array();
	$d      = llp_today()->modify( '+' . $lead . ' day' );
	for ( $i = 0; $i < $window; $i++ ) {
		if ( in_array( (int) $d->format( 'N' ), $days, true ) ) $out[] = $d->format( 'Y-m-d' );
		$d = $d->modify( '+1 day' );
	}
	return $out;
}

function llp_concierge_times() {
	$times = array_filter( array_map( 'trim', (array) llp_setting( 'concierge_times' ) ), function ( $t ) {
		return (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $t );
	} );
	sort( $times );
	return array_values( $times );
}

/** Times still free on a date (empty when the date is not bookable). */
function llp_free_times( $date ) {
	global $wpdb;
	if ( ! in_array( $date, llp_concierge_dates(), true ) ) return array();
	$taken = $wpdb->get_col( $wpdb->prepare(
		"SELECT DATE_FORMAT(slot_time,'%%H:%%i') FROM " . llp_table( 'consultations' ) . " WHERE slot_date = %s AND status IN ('pending','confirmed')",
		$date
	) );
	return array_values( array_diff( llp_concierge_times(), $taken ) );
}

function llp_format_time( $hm ) {
	$t = DateTime::createFromFormat( 'H:i', substr( $hm, 0, 5 ), wp_timezone() );
	return $t ? $t->format( get_option( 'time_format', 'g:i a' ) ) : $hm;
}

function llp_format_date( $ymd ) {
	$t = strtotime( $ymd );
	return $t ? date_i18n( 'l, F j, Y', $t ) : $ymd;
}

function llp_occasions() {
	return array(
		'birthday'    => __( 'Birthday', 'luma-lore-personalization' ),
		'anniversary' => __( 'Wedding or anniversary', 'luma-lore-personalization' ),
		'new-baby'    => __( 'New baby', 'luma-lore-personalization' ),
		'graduation'  => __( 'Graduation or new job', 'luma-lore-personalization' ),
		'memorial'    => __( 'Sympathy or memorial', 'luma-lore-personalization' ),
		'holiday'     => __( 'Holiday', 'luma-lore-personalization' ),
		'just-because'=> __( 'Just because', 'luma-lore-personalization' ),
		'other'       => __( 'Something else', 'luma-lore-personalization' ),
	);
}

function llp_occasion_label( $key ) {
	$o = llp_occasions();
	return isset( $o[ $key ] ) ? $o[ $key ] : ucfirst( (string) $key );
}

/** Branded plain wrapper for outgoing mail. */
function llp_mail( $to, $subject, $body_lines, $reply_to = '' ) {
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $reply_to && is_email( $reply_to ) ) $headers[] = 'Reply-To: ' . $reply_to;
	$body = implode( "\n", (array) $body_lines ) . "\n\n— Luma & Lore\n" . home_url( '/' );
	return wp_mail( $to, wp_specialchars_decode( $subject ), $body, $headers );
}

function llp_page_url( $slug, $fallback = '/' ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : home_url( $fallback );
}
