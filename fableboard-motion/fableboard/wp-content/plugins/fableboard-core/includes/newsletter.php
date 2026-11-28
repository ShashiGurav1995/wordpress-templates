<?php
/**
 * "Table Talk" newsletter sign-ups, saved to {prefix}fableboard_subscribers.
 * New subscribers are shown the welcome coupon code.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_welcome_coupon() {
	return apply_filters( 'fableboard_welcome_coupon', 'WELCOME10' );
}

function fableboard_subscribe( $email, $source = 'footer' ) {
	global $wpdb;
	$table = fableboard_table( 'subscribers' );
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'email', 'Please enter a valid email address.' );
	}
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM $table WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $row && 'subscribed' === $row->status ) {
		return 'already';
	}
	if ( $row ) {
		$wpdb->update( $table, array( 'status' => 'subscribed' ), array( 'id' => $row->id ) );
	} else {
		$wpdb->insert(
			$table,
			array(
				'email'      => $email,
				'source'     => sanitize_key( $source ),
				'status'     => 'subscribed',
				'created_at' => current_time( 'mysql' ),
			)
		);
	}
	return 'subscribed';
}

function fableboard_handle_subscribe() {
	if ( empty( $_POST['fableboard_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fableboard_nonce'] ) ), 'fableboard_subscribe' ) ) {
		fableboard_redirect_back( array( 'subscribed' => 'expired' ), 'newsletter' );
	}
	if ( fableboard_is_spam() ) {
		fableboard_redirect_back( array( 'subscribed' => 'yes' ), 'newsletter' );
	}
	if ( fableboard_throttled( 'subscribe', 8 ) ) {
		fableboard_redirect_back( array( 'subscribed' => 'slow' ), 'newsletter' );
	}
	$result = fableboard_subscribe( fableboard_post( 'fb_email' ), fableboard_post( 'fb_source' ) ?: 'footer' );
	if ( is_wp_error( $result ) ) {
		fableboard_redirect_back( array( 'subscribed' => 'invalid' ), 'newsletter' );
	}
	fableboard_redirect_back( array( 'subscribed' => 'subscribed' === $result ? 'yes' : 'already' ), 'newsletter' );
}
add_action( 'admin_post_nopriv_fableboard_subscribe', 'fableboard_handle_subscribe' );
add_action( 'admin_post_fableboard_subscribe', 'fableboard_handle_subscribe' );

function fableboard_newsletter_form( $source = 'footer' ) {
	$state    = isset( $_GET['subscribed'] ) ? sanitize_key( wp_unslash( $_GET['subscribed'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'yes'     => array( 'success', 'You are on the list! Use <b>' . esc_html( fableboard_welcome_coupon() ) . '</b> for 10% off your first order.' ),
		'already' => array( 'success', 'You are already subscribed. Thanks for reading!' ),
		'invalid' => array( 'error', 'That email address does not look right. Please try again.' ),
		'expired' => array( 'error', 'Your session expired. Please try again.' ),
		'slow'    => array( 'error', 'Too many sign-ups from your connection. Please try later.' ),
	);
	$out = '<div class="fb-newsletter" id="newsletter">';
	if ( isset( $messages[ $state ] ) ) {
		$out .= '<p class="fb-newsletter-msg fb-newsletter-msg--' . $messages[ $state ][0] . '" role="status">' . $messages[ $state ][1] . '</p>';
	}
	$out .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="fb-newsletter-form">'
		. '<input type="hidden" name="action" value="fableboard_subscribe"><input type="hidden" name="fb_source" value="' . esc_attr( $source ) . '">'
		. wp_nonce_field( 'fableboard_subscribe', 'fableboard_nonce', true, false ) . fableboard_honeypot_field()
		. '<label for="fb_news_email_' . esc_attr( $source ) . '" class="screen-reader-text">Email address</label>'
		. '<input id="fb_news_email_' . esc_attr( $source ) . '" type="email" name="fb_email" required placeholder="you@example.com" autocomplete="email">'
		. '<button type="submit">Join</button></form></div>';
	return $out;
}
add_shortcode(
	'fableboard_newsletter',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'source' => 'page' ), $atts );
		return fableboard_newsletter_form( sanitize_key( $atts['source'] ) );
	}
);
