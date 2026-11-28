<?php
/**
 * Minimal newsletter capture. Emails are stored in the `seedlark_subscribers` option
 * and can be exported as CSV from Tools → Seedlark Setup. Swap for Mailchimp/Klaviyo later.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hidden form fields (called by the theme's newsletter form).
 */
function seedlark_core_newsletter_fields() {
	wp_nonce_field( 'seedlark_newsletter', 'seedlark_newsletter_nonce' );
	echo '<span class="sl-hp" aria-hidden="true"><input type="text" name="sl_news_company" tabindex="-1" autocomplete="off"></span>';
}

/**
 * Handle sign-ups.
 */
function seedlark_core_handle_newsletter() {
	if ( ! isset( $_POST['sl_news_email'], $_POST['seedlark_newsletter_nonce'] ) ) {
		return;
	}
	$back = remove_query_arg( 'sl_subscribed', wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['seedlark_newsletter_nonce'] ) ), 'seedlark_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'sl_subscribed', 'invalid', $back ) );
		exit;
	}
	$email = sanitize_email( wp_unslash( $_POST['sl_news_email'] ) );
	if ( ! empty( $_POST['sl_news_company'] ) ) {
		wp_safe_redirect( add_query_arg( 'sl_subscribed', 'yes', $back ) );
		exit;
	}
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'sl_subscribed', 'invalid', $back ) );
		exit;
	}
	$list = get_option( 'seedlark_subscribers', array() );
	$list = is_array( $list ) ? $list : array();
	if ( ! isset( $list[ strtolower( $email ) ] ) ) {
		$list[ strtolower( $email ) ] = gmdate( 'c' );
		update_option( 'seedlark_subscribers', $list, false );
		do_action( 'seedlark_newsletter_subscribed', $email );
	}
	wp_safe_redirect( add_query_arg( 'sl_subscribed', 'yes', $back ) );
	exit;
}
add_action( 'template_redirect', 'seedlark_core_handle_newsletter' );
