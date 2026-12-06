<?php
/**
 * Newsletter capture. Sign-ups are stored in the {prefix}pf_subscribers table (see db.php) and managed under Panforge → Subscribers.
 * Connect an ESP with the `panforge_newsletter_subscribed` action.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle the form (admin-post, works for guests and logged-in users).
 */
function panforge_core_newsletter_submit() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'newsletter', $back );
	if ( ! isset( $_POST['panforge_nl_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['panforge_nl_nonce'] ) ), 'panforge_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'expired', $back ) . '#pf-newsletter' );
		exit;
	}
	if ( ! empty( $_POST['pf_company'] ) ) { // Honeypot.
		wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#pf-newsletter' );
		exit;
	}
	$email = isset( $_POST['pf_email'] ) ? sanitize_email( wp_unslash( $_POST['pf_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', $back ) . '#pf-newsletter' );
		exit;
	}
	$interest = isset( $_POST['pf_interest'] ) ? sanitize_key( wp_unslash( $_POST['pf_interest'] ) ) : '';
	$source   = isset( $_POST['pf_source'] ) ? sanitize_key( wp_unslash( $_POST['pf_source'] ) ) : 'site';
	if ( panforge_core_add_subscriber( $email, $interest, $source ) ) {
		do_action( 'panforge_newsletter_subscribed', $email, $interest );
	}
	wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#pf-newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_panforge_newsletter', 'panforge_core_newsletter_submit' );
add_action( 'admin_post_panforge_newsletter', 'panforge_core_newsletter_submit' );
