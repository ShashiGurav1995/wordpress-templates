<?php
/**
 * Newsletter capture ("The Loom Letter"). Sign-ups are stored in the {prefix}wm_subscribers
 * table (see db.php) and managed under Weftmark → Subscribers.
 * Connect an email service with the `weftmark_newsletter_subscribed` action.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle the form (admin-post, works for guests and logged-in users).
 */
function weftmark_core_newsletter_submit() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'newsletter', $back );
	if ( ! isset( $_POST['weftmark_nl_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['weftmark_nl_nonce'] ) ), 'weftmark_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'expired', $back ) . '#wm-newsletter' );
		exit;
	}
	if ( ! empty( $_POST['wm_company'] ) ) { // Honeypot.
		wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#wm-newsletter' );
		exit;
	}
	$email = isset( $_POST['wm_email'] ) ? sanitize_email( wp_unslash( $_POST['wm_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', $back ) . '#wm-newsletter' );
		exit;
	}
	$interest = isset( $_POST['wm_interest'] ) ? sanitize_key( wp_unslash( $_POST['wm_interest'] ) ) : '';
	$source   = isset( $_POST['wm_source'] ) ? sanitize_key( wp_unslash( $_POST['wm_source'] ) ) : 'site';
	if ( weftmark_core_add_subscriber( $email, $interest, $source ) ) {
		do_action( 'weftmark_newsletter_subscribed', $email, $interest );
	}
	wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#wm-newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_weftmark_newsletter', 'weftmark_core_newsletter_submit' );
add_action( 'admin_post_weftmark_newsletter', 'weftmark_core_newsletter_submit' );
