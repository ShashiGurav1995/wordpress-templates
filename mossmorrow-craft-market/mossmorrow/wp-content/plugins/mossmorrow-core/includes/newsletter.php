<?php
/**
 * "The Making Letter" newsletter: footer/checkout sign-ups stored in
 * {prefix}mm_subscribers, a welcome code, and a signed unsubscribe link.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MOSSMORROW_WELCOME_CODE = 'MADENEARBY10';

function mossmorrow_subscribe( $email, $source = 'footer' ) {
	global $wpdb;
	$table    = mossmorrow_table( 'subscribers' );
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE email = %s", $email ) ); // phpcs:ignore
	if ( $existing ) {
		if ( 'subscribed' !== $existing->status ) {
			$wpdb->update( $table, array( 'status' => 'subscribed' ), array( 'id' => $existing->id ) );
		}
		return 'existing';
	}
	$wpdb->insert( $table, array( 'email' => $email, 'source' => $source, 'status' => 'subscribed', 'created_at' => current_time( 'mysql' ) ) );
	return 'new';
}

function mossmorrow_unsubscribe_url( $email ) {
	return add_query_arg( array( 'mm_unsub' => rawurlencode( $email ), 'sig' => hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) ) ), home_url( '/' ) );
}

function mossmorrow_newsletter_submit() {
	if ( ! isset( $_POST['mm_nl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mm_nl_nonce'] ) ), 'mm_newsletter' ) ) {
		mossmorrow_redirect_back( array( 'subscribed' => 'error' ), 'newsletter' );
	}
	$email = sanitize_email( mossmorrow_post( 'mm_nl_email' ) );
	if ( mossmorrow_is_spam() ) {
		mossmorrow_redirect_back( array( 'subscribed' => 'yes' ), 'newsletter' );
	}
	if ( ! is_email( $email ) || mossmorrow_throttled( 'newsletter', 5, 600 ) ) {
		mossmorrow_redirect_back( array( 'subscribed' => 'error' ), 'newsletter' );
	}
	if ( 'new' === mossmorrow_subscribe( $email, 'footer' ) ) {
		mossmorrow_mail(
			$email,
			'Welcome to The Making Letter',
			'Hello from Mossmorrow',
			'<p>Thanks for joining The Making Letter — one short note a month with new work, studio visits and workshop dates before they sell out.</p><p>Here’s 10% off your first order: <strong style="font-size:18px">' . MOSSMORROW_WELCOME_CODE . '</strong></p><p style="font-size:12px;color:#777">Changed your mind? <a href="' . esc_url( mossmorrow_unsubscribe_url( $email ) ) . '">Unsubscribe</a>.</p>'
		);
	}
	mossmorrow_redirect_back( array( 'subscribed' => 'yes' ), 'newsletter' );
}
add_action( 'admin_post_nopriv_mm_newsletter', 'mossmorrow_newsletter_submit' );
add_action( 'admin_post_mm_newsletter', 'mossmorrow_newsletter_submit' );

function mossmorrow_newsletter_unsubscribe() {
	if ( empty( $_GET['mm_unsub'] ) || empty( $_GET['sig'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$email = sanitize_email( rawurldecode( wp_unslash( $_GET['mm_unsub'] ) ) ); // phpcs:ignore
	$sig   = sanitize_text_field( wp_unslash( $_GET['sig'] ) ); // phpcs:ignore
	if ( $email && hash_equals( hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) ), $sig ) ) {
		global $wpdb;
		$wpdb->update( mossmorrow_table( 'subscribers' ), array( 'status' => 'unsubscribed' ), array( 'email' => $email ) );
		wp_safe_redirect( add_query_arg( 'subscribed', 'removed', home_url( '/' ) ) . '#newsletter' );
		exit;
	}
}
add_action( 'template_redirect', 'mossmorrow_newsletter_unsubscribe' );

/** Newsletter form markup (used by the theme footer). */
function mossmorrow_newsletter_form() {
	$state = isset( $_GET['subscribed'] ) ? sanitize_key( $_GET['subscribed'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$msg   = '';
	if ( 'yes' === $state ) {
		$msg = '<p class="mm-nl-msg is-ok" role="status">You’re in! Use <strong>' . MOSSMORROW_WELCOME_CODE . '</strong> for 10% off your first order.</p>';
	} elseif ( 'error' === $state ) {
		$msg = '<p class="mm-nl-msg is-err" role="alert">Please enter a valid email address.</p>';
	} elseif ( 'removed' === $state ) {
		$msg = '<p class="mm-nl-msg" role="status">You’ve been unsubscribed. We’ll miss you.</p>';
	}
	return '<form class="mm-nl" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mm_newsletter">' . wp_nonce_field( 'mm_newsletter', 'mm_nl_nonce', true, false ) . mossmorrow_honeypot_field()
		. '<label class="screen-reader-text" for="mm-nl-email">Email address</label><input id="mm-nl-email" type="email" name="mm_nl_email" placeholder="you@example.com" required><button type="submit">Join</button></form>' . $msg;
}

/* Checkout opt-in. */
function mossmorrow_checkout_optin_field( $fields ) {
	$fields['billing']['mm_newsletter'] = array(
		'type'     => 'checkbox',
		'label'    => 'Send me The Making Letter (new work and workshop dates, monthly)',
		'required' => false,
		'class'    => array( 'form-row-wide' ),
		'priority' => 125,
	);
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'mossmorrow_checkout_optin_field' );

function mossmorrow_checkout_optin_save( $order ) {
	if ( ! empty( $_POST['mm_newsletter'] ) && is_email( $order->get_billing_email() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		mossmorrow_subscribe( $order->get_billing_email(), 'checkout' );
	}
}
add_action( 'woocommerce_checkout_order_created', 'mossmorrow_checkout_optin_save' );
