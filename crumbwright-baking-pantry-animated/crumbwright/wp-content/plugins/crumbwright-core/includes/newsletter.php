<?php
/**
 * Newsletter capture. Sign-ups are stored in the {prefix}cw_subscribers table
 * (see db.php), managed under Crumbwright → Subscribers and exported as CSV.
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
	if ( crumbwright_core_add_subscriber( $email, $interest, 'form' ) ) {
		do_action( 'crumbwright_newsletter_subscribed', $email, $interest );
	}
	wp_safe_redirect( add_query_arg( 'newsletter', 'thanks', $back ) . '#cw-newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_crumbwright_newsletter', 'crumbwright_core_newsletter_submit' );
add_action( 'admin_post_crumbwright_newsletter', 'crumbwright_core_newsletter_submit' );

/**
 * Opt-in checkbox on the (classic) checkout.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function crumbwright_core_checkout_optin_field( $fields ) {
	$fields['billing']['cw_newsletter'] = array(
		'type'     => 'checkbox',
		'label'    => __( 'Send me the baker’s letter — one recipe and one ingredient story, twice a month.', 'crumbwright-core' ),
		'required' => false,
		'class'    => array( 'form-row-wide', 'cw-optin' ),
		'priority' => 125,
	);
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'crumbwright_core_checkout_optin_field' );

/**
 * Save the opt-in when the order is created.
 *
 * @param WC_Order $order Order.
 * @param array    $data  Posted data.
 */
function crumbwright_core_checkout_optin_save( $order, $data ) {
	if ( empty( $data['cw_newsletter'] ) ) {
		return;
	}
	$order->update_meta_data( '_cw_newsletter', 'yes' );
	$email = $order->get_billing_email();
	if ( $email && crumbwright_core_add_subscriber( $email, '', 'checkout' ) ) {
		do_action( 'crumbwright_newsletter_subscribed', $email, '' );
	}
}
add_action( 'woocommerce_checkout_create_order', 'crumbwright_core_checkout_optin_save', 10, 2 );
