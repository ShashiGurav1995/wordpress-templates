<?php
/**
 * Newsletter ("Morrow notes"): sign-ups stored in {prefix}morrow_subscribers.
 * New subscribers get the FIRSTREFILL10 welcome code by email. Unsubscribe
 * links are signed with an HMAC so they can't be forged for other addresses.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MORROW_WELCOME_COUPON', 'FIRSTREFILL10' );

function morrow_unsub_sig( $email ) {
	return hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) . 'morrow-unsub' );
}

function morrow_unsub_url( $email ) {
	return add_query_arg(
		array(
			'morrow_unsub' => rawurlencode( $email ),
			'sig'          => morrow_unsub_sig( $email ),
		),
		home_url( '/' )
	);
}

/** Add or re-activate a subscriber. Returns 'new', 'back' or 'exists'. */
function morrow_subscribe( $email, $source = 'footer', $first_name = '' ) {
	global $wpdb;
	$t        = morrow_table( 'subscribers' );
	$email    = strtolower( sanitize_email( $email ) );
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE email = %s", $email ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $existing && 'subscribed' === $existing['status'] ) {
		return 'exists';
	}
	if ( $existing ) {
		$wpdb->update( $t, array( 'status' => 'subscribed', 'source' => sanitize_key( $source ) ), array( 'id' => (int) $existing['id'] ) );
		return 'back';
	}
	$wpdb->insert(
		$t,
		array(
			'email'       => $email,
			'first_name'  => sanitize_text_field( $first_name ),
			'source'      => sanitize_key( $source ),
			'status'      => 'subscribed',
			'coupon_code' => MORROW_WELCOME_COUPON,
			'created_at'  => current_time( 'mysql' ),
		)
	);
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$body = '<p>Welcome to Morrow notes: one short email a month with refill tips, new formulas and the occasional quiet sale.</p>'
		. '<p>Here is 10% off your first order:</p><p style="font-size:22px;font-weight:bold;letter-spacing:2px">' . esc_html( MORROW_WELCOME_COUPON ) . '</p>'
		. '<p><a href="' . esc_url( $shop ) . '">Start with one good swap</a></p>'
		. '<p style="font-size:12px;color:#666"><a href="' . esc_url( morrow_unsub_url( $email ) ) . '">Unsubscribe</a></p>';
	morrow_mail( $email, 'Welcome to Morrow — here is 10% off', 'Welcome to Morrow notes', $body );
	return 'new';
}

function morrow_handle_newsletter_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['morrow_newsletter_submit'] ) ) {
		return;
	}
	if ( empty( $_POST['morrow_nl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morrow_nl_nonce'] ) ), 'morrow_newsletter' ) ) {
		morrow_redirect_back( array( 'subscribed' => 'expired' ), 'newsletter' );
	}
	if ( morrow_is_spam() ) {
		morrow_redirect_back( array( 'subscribed' => 'new' ), 'newsletter' );
	}
	if ( morrow_throttled( 'newsletter', 5 ) ) {
		morrow_redirect_back( array( 'subscribed' => 'slow' ), 'newsletter' );
	}
	$email = morrow_post( 'mb_nl_email' );
	if ( ! is_email( $email ) ) {
		morrow_redirect_back( array( 'subscribed' => 'invalid' ), 'newsletter' );
	}
	$result = morrow_subscribe( $email, sanitize_key( morrow_post( 'mb_nl_source' ) ? morrow_post( 'mb_nl_source' ) : 'footer' ) );
	morrow_redirect_back( array( 'subscribed' => $result ), 'newsletter' );
}
add_action( 'template_redirect', 'morrow_handle_newsletter_post' );

function morrow_handle_unsubscribe() {
	if ( empty( $_GET['morrow_unsub'] ) || empty( $_GET['sig'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$email = strtolower( sanitize_email( rawurldecode( wp_unslash( $_GET['morrow_unsub'] ) ) ) ); // phpcs:ignore
	$sig   = sanitize_text_field( wp_unslash( $_GET['sig'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$ok    = $email && hash_equals( morrow_unsub_sig( $email ), $sig );
	if ( $ok ) {
		global $wpdb;
		$wpdb->update( morrow_table( 'subscribers' ), array( 'status' => 'unsubscribed' ), array( 'email' => $email ) );
	}
	wp_safe_redirect( add_query_arg( 'mb_notice', $ok ? 'unsubscribed' : 'unsub-invalid', home_url( '/' ) ) );
	exit;
}
add_action( 'template_redirect', 'morrow_handle_unsubscribe', 5 );

/** Newsletter form markup; used by the theme's home section and the shortcode. */
function morrow_newsletter_form( $source = 'footer' ) {
	$messages = array(
		'new'     => array( 'ok', 'Welcome! Your 10% code is on its way to your inbox.' ),
		'back'    => array( 'ok', 'Welcome back, you are subscribed again.' ),
		'exists'  => array( 'ok', 'You are already on the list. Thank you!' ),
		'invalid' => array( 'error', 'Please enter a valid email address.' ),
		'slow'    => array( 'error', 'Too many attempts. Please try again in a few minutes.' ),
		'expired' => array( 'error', 'The form expired. Please try again.' ),
	);
	$state = isset( $_GET['subscribed'] ) ? sanitize_key( wp_unslash( $_GET['subscribed'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$out   = '<form method="post" class="mb-newsletter-form" action="#newsletter">';
	$out  .= wp_nonce_field( 'morrow_newsletter', 'morrow_nl_nonce', true, false ) . morrow_honeypot_field();
	$out  .= '<input type="hidden" name="mb_nl_source" value="' . esc_attr( $source ) . '">';
	$out  .= '<label class="screen-reader-text" for="mb_nl_email_' . esc_attr( $source ) . '">Email address</label>';
	$out  .= '<input id="mb_nl_email_' . esc_attr( $source ) . '" type="email" name="mb_nl_email" required placeholder="Your email address" autocomplete="email">';
	$out  .= '<button type="submit" name="morrow_newsletter_submit" value="1">Sign up</button>';
	if ( isset( $messages[ $state ] ) ) {
		$out .= '<small class="mb-nl-msg mb-nl-msg--' . esc_attr( $messages[ $state ][0] ) . '" role="status">' . esc_html( $messages[ $state ][1] ) . '</small>';
	} else {
		$out .= '<small>One email a month · 10% off your first order · unsubscribe any time.</small>';
	}
	return $out . '</form>';
}
add_shortcode(
	'morrow_newsletter',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'source' => 'page' ), $atts );
		return '<div class="mb-newsletter-inline" id="newsletter">' . morrow_newsletter_form( sanitize_key( $atts['source'] ) ) . '</div>';
	}
);

/** Opt-in at checkout (classic checkout). */
function morrow_checkout_newsletter_field() {
	echo '<p class="form-row mb-checkout-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="morrow_newsletter_optin" value="1"> <span>Send me Morrow notes (refill tips, once a month)</span></label></p>';
}
add_action( 'woocommerce_review_order_before_submit', 'morrow_checkout_newsletter_field', 12 );

function morrow_checkout_newsletter_save( $order_id, $data, $order ) {
	if ( ! empty( $_POST['morrow_newsletter_optin'] ) && is_email( $order->get_billing_email() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		morrow_subscribe( $order->get_billing_email(), 'checkout', $order->get_billing_first_name() );
	}
}
add_action( 'woocommerce_checkout_order_processed', 'morrow_checkout_newsletter_save', 10, 3 );
