<?php
/**
 * Newsletter capture. Sign-ups are stored in an option and exported from Tools → Crumbwright Setup.
 * Connect an ESP with the `crumbwright_newsletter_subscribed` action.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle the form (admin-post, works for guests and logged-in users).
 */
function crumbwright_core_newsletter_submit() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'newsletter', $back );
	if ( ! isset( $_POST['crumbwright_nl_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['crumbwright_nl_nonce'] ) ), 'crumbwright_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'expired', $back ) . '#cw-newsletter' );
		exit;
	}
	if ( ! empty( $_POST['cw_company'] ) ) { // Honeypot.
		wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#cw-newsletter' );
		exit;
	}
	$email = isset( $_POST['cw_email'] ) ? sanitize_email( wp_unslash( $_POST['cw_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', $back ) . '#cw-newsletter' );
		exit;
	}
	$interest = isset( $_POST['cw_interest'] ) ? sanitize_key( wp_unslash( $_POST['cw_interest'] ) ) : '';
	$list     = get_option( 'crumbwright_subscribers', array() );
	$list     = is_array( $list ) ? $list : array();
	$key      = strtolower( $email );
	if ( ! isset( $list[ $key ] ) ) {
		$list[ $key ] = array(
			'email'    => $email,
			'interest' => $interest,
			'date'     => current_time( 'mysql' ),
		);
		update_option( 'crumbwright_subscribers', $list, false );
		do_action( 'crumbwright_newsletter_subscribed', $email, $interest );
	}
	wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#cw-newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_crumbwright_newsletter', 'crumbwright_core_newsletter_submit' );
add_action( 'admin_post_crumbwright_newsletter', 'crumbwright_core_newsletter_submit' );
