<?php
/**
 * Newsletter sign-ups saved to {prefix}mm_subscribers. New subscribers are
 * shown the welcome coupon (10% off a first order). A signed link lets anyone
 * unsubscribe without logging in.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmc_welcome_coupon() {
	$code = get_option( 'mmc_welcome_coupon', 'WELCOME10' );
	return apply_filters( 'mmc_welcome_coupon', $code ? $code : 'WELCOME10' );
}

function mmc_subscribe( $email, $source = 'footer', $pet_type = '' ) {
	global $wpdb;
	$table = mmc_table( 'subscribers' );
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'email', 'Please enter a valid email address.' );
	}
	$pet_type = isset( mmc_pet_types()[ $pet_type ] ) ? $pet_type : '';
	$row      = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM $table WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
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
				'pet_type'   => $pet_type,
				'source'     => sanitize_key( $source ),
				'status'     => 'subscribed',
				'created_at' => current_time( 'mysql' ),
			)
		);
	}
	return 'subscribed';
}

function mmc_unsubscribe_token( $email ) {
	return substr( hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) ), 0, 20 );
}

function mmc_unsubscribe_url( $email ) {
	return add_query_arg(
		array(
			'action' => 'mmc_unsubscribe',
			'e'      => rawurlencode( strtolower( $email ) ),
			't'      => mmc_unsubscribe_token( $email ),
		),
		admin_url( 'admin-post.php' )
	);
}

function mmc_handle_unsubscribe() {
	$email = isset( $_GET['e'] ) ? sanitize_email( wp_unslash( $_GET['e'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$token = isset( $_GET['t'] ) ? sanitize_text_field( wp_unslash( $_GET['t'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $email && hash_equals( mmc_unsubscribe_token( $email ), $token ) ) {
		global $wpdb;
		$wpdb->update( mmc_table( 'subscribers' ), array( 'status' => 'unsubscribed' ), array( 'email' => strtolower( $email ) ) );
		wp_die( '<h1>You are unsubscribed</h1><p>We will not email ' . esc_html( $email ) . ' again. <a href="' . esc_url( home_url( '/' ) ) . '">Back to Moss &amp; Mutt</a></p>', 'Unsubscribed', array( 'response' => 200 ) );
	}
	wp_die( 'That unsubscribe link is not valid.', 'Unsubscribe', array( 'response' => 400 ) );
}
add_action( 'admin_post_nopriv_mmc_unsubscribe', 'mmc_handle_unsubscribe' );
add_action( 'admin_post_mmc_unsubscribe', 'mmc_handle_unsubscribe' );

function mmc_handle_subscribe() {
	if ( empty( $_POST['mmc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmc_nonce'] ) ), 'mmc_subscribe' ) ) {
		mmc_redirect_back( array( 'subscribed' => 'expired' ), 'newsletter' );
	}
	if ( mmc_is_spam() ) {
		mmc_redirect_back( array( 'subscribed' => 'yes' ), 'newsletter' );
	}
	if ( mmc_throttled( 'subscribe', 8 ) ) {
		mmc_redirect_back( array( 'subscribed' => 'slow' ), 'newsletter' );
	}
	$email  = mmc_post( 'mm_email' );
	$result = mmc_subscribe( $email, mmc_post( 'mm_source' ) ? mmc_post( 'mm_source' ) : 'footer', sanitize_key( mmc_post( 'mm_pet_type' ) ) );
	if ( is_wp_error( $result ) ) {
		mmc_redirect_back( array( 'subscribed' => 'invalid' ), 'newsletter' );
	}
	if ( 'subscribed' === $result ) {
		$body = '<p>Thanks for joining the pack! Here is 10% off your first order:</p><p style="font-size:22px"><b>' . esc_html( mmc_welcome_coupon() ) . '</b></p>'
			. '<p>We only write when we have something useful to say: new materials, care tips and rescue news.</p>'
			. '<p style="font-size:12px"><a href="' . esc_url( mmc_unsubscribe_url( $email ) ) . '">Unsubscribe</a></p>';
		mmc_mail( $email, 'Welcome to Moss & Mutt: 10% off inside', 'Welcome to the pack', $body );
	}
	mmc_redirect_back( array( 'subscribed' => 'subscribed' === $result ? 'yes' : 'already' ), 'newsletter' );
}
add_action( 'admin_post_nopriv_mmc_subscribe', 'mmc_handle_subscribe' );
add_action( 'admin_post_mmc_subscribe', 'mmc_handle_subscribe' );

/** Status line shown above the form after a sign-up redirect. */
function mmc_newsletter_message() {
	$state    = isset( $_GET['subscribed'] ) ? sanitize_key( wp_unslash( $_GET['subscribed'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'yes'     => array( 'success', 'You are in! Use <b>' . esc_html( mmc_welcome_coupon() ) . '</b> for 10% off your first order.' ),
		'already' => array( 'success', 'You are already on the list. Thanks for reading!' ),
		'invalid' => array( 'error', 'That email address does not look right. Please try again.' ),
		'expired' => array( 'error', 'Your session expired. Please try again.' ),
		'slow'    => array( 'error', 'Too many sign-ups from your connection. Please try later.' ),
	);
	if ( ! isset( $messages[ $state ] ) ) {
		return '';
	}
	return '<p class="mm-newsletter-msg mm-newsletter-msg--' . $messages[ $state ][0] . '" role="status">' . $messages[ $state ][1] . '</p>';
}

/**
 * The sign-up form. $style "line" matches the theme's underlined email field
 * (home page newsletter band); "box" is a standalone form for pages.
 */
function mmc_newsletter_form( $source = 'footer', $style = 'line' ) {
	$id   = 'mm-email-' . sanitize_html_class( $source );
	$out  = mmc_newsletter_message();
	$out .= '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="email-form mm-newsletter-form mm-newsletter-form--' . esc_attr( $style ) . '">'
		. '<input type="hidden" name="action" value="mmc_subscribe"><input type="hidden" name="mm_source" value="' . esc_attr( $source ) . '">'
		. wp_nonce_field( 'mmc_subscribe', 'mmc_nonce', true, false ) . mmc_honeypot_field()
		. '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">Email address</label>'
		. '<input id="' . esc_attr( $id ) . '" type="email" name="mm_email" placeholder="Your email address" required autocomplete="email">'
		. '<label class="screen-reader-text" for="' . esc_attr( $id ) . '-pet">Your pet</label>'
		. '<select id="' . esc_attr( $id ) . '-pet" name="mm_pet_type" class="mm-pet-select"><option value="">Pet?</option>';
	foreach ( mmc_pet_types() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</option>';
	}
	$out .= '</select><button type="submit">Sign me up →</button></form>';
	return $out;
}
add_shortcode(
	'moss_newsletter',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'source' => 'page' ), $atts );
		return '<div class="mm-newsletter-box" id="newsletter">' . mmc_newsletter_form( sanitize_key( $atts['source'] ), 'box' ) . '</div>';
	}
);

/** Checkout opt-in (classic checkout). */
function mmc_checkout_optin( $checkout ) {
	echo '<p class="form-row mm-checkout-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="mm_newsletter" value="1"> <span>Send me care tips, new materials and rescue news (no more than twice a month).</span></label></p>';
}
add_action( 'woocommerce_after_order_notes', 'mmc_checkout_optin', 20 );

function mmc_checkout_optin_save( $order ) {
	if ( ! empty( $_POST['mm_newsletter'] ) && $order->get_billing_email() ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verified the checkout nonce.
		mmc_subscribe( $order->get_billing_email(), 'checkout' );
	}
}
add_action( 'woocommerce_checkout_order_created', 'mmc_checkout_optin_save' );
