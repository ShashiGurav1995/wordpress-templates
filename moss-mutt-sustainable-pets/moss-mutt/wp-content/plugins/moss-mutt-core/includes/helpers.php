<?php
/**
 * Shared helpers: settings, notices, redirects, rate limiting, mail.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_default_settings() {
	return array(
		'impact_percent' => 1,
		'partners'       => array(
			'mosswood-dog-rescue'  => 'Mosswood Dog Rescue',
			'whisker-haven'        => 'Whisker Haven Cat Sanctuary',
			'hollow-creek'         => 'Hollow Creek Animal Sanctuary',
			'split'                => 'Split evenly across all partners',
		),
		'session_days'   => array( 1, 2, 3, 4, 5, 6 ), // ISO-8601: 1 = Monday.
		'slots'          => array( '10:00', '10:30', '11:00', '11:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00' ),
		'horizon_days'   => 21,
		'notify_email'   => '',
		'welcome_coupon' => 'PACKFIRST10',
		'free_ship_min'  => 55,
	);
}

function mmc_settings() {
	$saved = get_option( 'mmc_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), mmc_default_settings() );
}

function mmc_setting( $key ) {
	$s = mmc_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

function mmc_partners() {
	return (array) mmc_setting( 'partners' );
}

function mmc_notify_email() {
	$e = mmc_setting( 'notify_email' );
	return is_email( $e ) ? $e : get_option( 'admin_email' );
}

function mmc_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return substr( hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) ), 0, 40 );
}

/** True when this IP already sent $max submissions to $bucket inside $window seconds (and counts this one). */
function mmc_rate_limited( $bucket, $max = 3, $window = 600 ) {
	$key  = 'mmc_rl_' . $bucket . '_' . substr( mmc_ip_hash(), 0, 16 );
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) return true;
	set_transient( $key, $hits + 1, $window );
	return false;
}

function mmc_token( $data ) {
	return substr( hash_hmac( 'sha256', (string) $data, wp_salt( 'auth' ) ), 0, 24 );
}

function mmc_token_ok( $data, $token ) {
	return is_string( $token ) && hash_equals( mmc_token( $data ), $token );
}

/** User-facing messages for every form, keyed form => code. */
function mmc_messages() {
	return array(
		'newsletter' => array(
			'subscribed' => array( 'ok', __( 'You’re in! Check your inbox for 10%% off your first order with code %s.', 'moss-mutt-core' ) ),
			'exists'     => array( 'ok', __( 'You’re already on the list — thank you. Your welcome code is %s.', 'moss-mutt-core' ) ),
			'invalid'    => array( 'err', __( 'Please enter a valid email address.', 'moss-mutt-core' ) ),
			'limited'    => array( 'err', __( 'Too many tries. Please wait a few minutes.', 'moss-mutt-core' ) ),
			'unsub'      => array( 'ok', __( 'You’ve been unsubscribed. We’ll miss you (and your pets).', 'moss-mutt-core' ) ),
		),
		'contact'    => array(
			'sent'    => array( 'ok', __( 'Thanks — your message is with the pack. We reply within one business day.', 'moss-mutt-core' ) ),
			'invalid' => array( 'err', __( 'Please add your name, a valid email and a message.', 'moss-mutt-core' ) ),
			'limited' => array( 'err', __( 'You’ve sent a few messages already. Please wait a few minutes.', 'moss-mutt-core' ) ),
		),
		'booking'    => array(
			'booked'    => array( 'ok', __( 'Booked! Your Eco Swap Session reference is %s. A confirmation is on its way to your inbox.', 'moss-mutt-core' ) ),
			'taken'     => array( 'err', __( 'Sorry, that time was just taken. Please pick another.', 'moss-mutt-core' ) ),
			'invalid'   => array( 'err', __( 'Please fill in your name, email, a date and a time.', 'moss-mutt-core' ) ),
			'limited'   => array( 'err', __( 'Too many booking attempts. Please wait a few minutes.', 'moss-mutt-core' ) ),
			'cancelled' => array( 'ok', __( 'Your session %s has been cancelled.', 'moss-mutt-core' ) ),
		),
		'pack'       => array(
			'added'   => array( 'ok', __( 'Added to your pack.', 'moss-mutt-core' ) ),
			'removed' => array( 'ok', __( 'Removed from your pack.', 'moss-mutt-core' ) ),
			'invalid' => array( 'err', __( 'Please give your pet a name.', 'moss-mutt-core' ) ),
			'full'    => array( 'err', __( 'Your pack is full (8 pets). Remove one to add another.', 'moss-mutt-core' ) ),
		),
	);
}

function mmc_message( $form, $code, $arg = '' ) {
	$all = mmc_messages();
	if ( empty( $all[ $form ][ $code ] ) ) return null;
	list( $type, $text ) = $all[ $form ][ $code ];
	return array( 'type' => $type, 'text' => sprintf( $text, $arg ) );
}

/** Notice for the form named $form, read from the redirect query string. */
function mmc_notice_html( $form ) {
	if ( empty( $_GET['mm_form'] ) || $form !== $_GET['mm_form'] || empty( $_GET['mm_notice'] ) ) return '';
	$arg = isset( $_GET['mm_arg'] ) ? sanitize_text_field( wp_unslash( $_GET['mm_arg'] ) ) : '';
	$m   = mmc_message( $form, sanitize_key( $_GET['mm_notice'] ), $arg );
	if ( ! $m ) return '';
	return '<p class="mm-notice mm-notice--' . esc_attr( $m['type'] ) . '" role="status">' . esc_html( $m['text'] ) . '</p>';
}

/**
 * Finish a form submission: JSON for AJAX, otherwise redirect back to the page the form was on.
 * Uses the raw referer because wp_get_referer() is false when a form posts from the page it returns to.
 */
function mmc_respond( $form, $code, $arg = '', $anchor = '' ) {
	$m = mmc_message( $form, $code, $arg );
	if ( wp_doing_ajax() ) {
		wp_send_json( array( 'ok' => $m && 'ok' === $m['type'], 'code' => $code, 'message' => $m ? $m['text'] : '' ) );
	}
	$ref = wp_get_raw_referer();
	$url = $ref ? wp_validate_redirect( $ref, home_url( '/' ) ) : home_url( '/' );
	$url = preg_replace( '/#.*$/', '', $url );
	$url = remove_query_arg( array( 'mm_form', 'mm_notice', 'mm_arg' ), $url );
	$url = add_query_arg( array_filter( array( 'mm_form' => $form, 'mm_notice' => $code, 'mm_arg' => $arg ) ), $url );
	wp_safe_redirect( $url . ( $anchor ? '#' . $anchor : '' ) );
	exit;
}

/** Common checks for public forms: nonce + honeypot. Returns false if the request should be dropped. */
function mmc_form_ok( $nonce_action ) {
	if ( ! isset( $_POST['_mmnonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_mmnonce'] ), $nonce_action ) ) return false;
	if ( ! empty( $_POST['mm_website'] ) ) return false; // honeypot.
	return true;
}

function mmc_honeypot() {
	return '<p class="mm-hp" aria-hidden="true"><label>Website <input type="text" name="mm_website" tabindex="-1" autocomplete="off"></label></p>';
}

function mmc_post( $key, $type = 'text' ) {
	if ( ! isset( $_POST[ $key ] ) ) return '';
	$v = wp_unslash( $_POST[ $key ] );
	switch ( $type ) {
		case 'email':
			return sanitize_email( $v );
		case 'textarea':
			return sanitize_textarea_field( $v );
		case 'key':
			return sanitize_key( $v );
		default:
			return sanitize_text_field( $v );
	}
}

/** Branded HTML email using WooCommerce's mailer when available. */
function mmc_mail( $to, $subject, $heading, $body_html ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer = WC()->mailer();
		$html   = $mailer->wrap_message( $heading, $body_html );
		return $mailer->send( $to, $subject, $html );
	}
	return wp_mail( $to, $subject, $body_html, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

function mmc_money( $amount ) {
	return function_exists( 'wc_price' ) ? wc_price( $amount ) : '$' . number_format_i18n( (float) $amount, 2 );
}

function mmc_format_slot( $date, $time ) {
	$ts = strtotime( $date . ' ' . $time );
	return $ts ? wp_date( 'l, F j · g:i a', $ts, new DateTimeZone( 'UTC' ) ) : $date . ' ' . $time;
}
