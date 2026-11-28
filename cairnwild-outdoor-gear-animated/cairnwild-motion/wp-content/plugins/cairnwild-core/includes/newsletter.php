<?php
/**
 * Trail Mail newsletter: capture into {prefix}cw_subscribers, welcome email with a
 * first-order code, one-click unsubscribe and CSV export (Cairnwild → Subscribers).
 * Connect Mailchimp/Klaviyo/etc. later by hooking `cairnwild_new_subscriber`.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Welcome coupon code (10% off a first order). Creates the WooCommerce coupon on demand.
 *
 * @return string Empty when WooCommerce is not active.
 */
function cairnwild_welcome_coupon_code() {
	if ( ! class_exists( 'WC_Coupon' ) ) {
		return '';
	}
	$code = apply_filters( 'cairnwild_welcome_coupon', 'TRAILMAIL10' );
	if ( ! wc_get_coupon_id_by_code( $code ) ) {
		$coupon = new WC_Coupon();
		$coupon->set_code( $code );
		$coupon->set_description( __( 'Trail Mail welcome: 10% off a first order. Created by Cairnwild Core.', 'cairnwild-core' ) );
		$coupon->set_discount_type( 'percent' );
		$coupon->set_amount( 10 );
		$coupon->set_individual_use( true );
		$coupon->set_usage_limit_per_user( 1 );
		$coupon->set_exclude_sale_items( true );
		$coupon->save();
	}
	return $code;
}

/**
 * Unsubscribe URL for a token.
 *
 * @param string $token Token.
 * @return string
 */
function cairnwild_unsubscribe_url( $token ) {
	return add_query_arg( 'cw_unsubscribe', rawurlencode( $token ), home_url( '/' ) );
}

/**
 * Send the welcome email.
 *
 * @param string $email Email.
 * @param string $token Unsubscribe token.
 */
function cairnwild_send_welcome( $email, $token ) {
	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$code = cairnwild_welcome_coupon_code();
	$body = __( 'Welcome to Trail Mail!', 'cairnwild-core' ) . "\n\n"
		. __( 'Every other week: kit lists, trail reports from our guides and first dibs on restocks. No spam, ever.', 'cairnwild-core' ) . "\n\n";
	if ( $code ) {
		/* translators: %s: coupon code */
		$body .= sprintf( __( 'Your 10%% welcome code: %s (one use, applies to full-price gear at checkout).', 'cairnwild-core' ), $code ) . "\n";
		$body .= function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) . "\n\n" : "\n";
	}
	/* translators: %s: URL */
	$body .= sprintf( __( 'Changed your mind? Unsubscribe in one click: %s', 'cairnwild-core' ), cairnwild_unsubscribe_url( $token ) ) . "\n\n" . $site;
	/* translators: %s: site */
	wp_mail( $email, sprintf( __( 'Welcome to Trail Mail – %s', 'cairnwild-core' ), $site ), $body );
}

/**
 * Handle subscribe form.
 */
function cairnwild_handle_subscribe() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'subscribed', 'cw_unsubscribed' ), $back );
	if ( ! isset( $_POST['cairnwild_nl_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_nl_nonce'] ), 'cairnwild_subscribe' ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( empty( $_POST['website'] ) && is_email( $email ) && cairnwild_throttle( 'nl', 6, 600 ) ) {
		$res = cairnwild_add_subscriber( $email, isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : 'footer' );
		if ( $res && $res['new'] ) {
			cairnwild_send_welcome( $email, $res['token'] );
			do_action( 'cairnwild_new_subscriber', $email );
		}
	}
	wp_safe_redirect( add_query_arg( 'subscribed', '1', $back ) . '#cw-newsletter-title' );
	exit;
}
add_action( 'admin_post_cairnwild_subscribe', 'cairnwild_handle_subscribe' );
add_action( 'admin_post_nopriv_cairnwild_subscribe', 'cairnwild_handle_subscribe' );

/**
 * One-click unsubscribe (?cw_unsubscribe=token).
 */
function cairnwild_handle_unsubscribe() {
	if ( empty( $_GET['cw_unsubscribe'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$token = preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['cw_unsubscribe'] ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	if ( 32 === strlen( $token ) ) {
		$wpdb->update(
			cairnwild_table( 'subscribers' ),
			array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql' ) ),
			array( 'token' => $token, 'status' => 'subscribed' )
		);
	}
	wp_safe_redirect( add_query_arg( 'cw_unsubscribed', '1', home_url( '/' ) ) . '#cw-newsletter-title' );
	exit;
}
add_action( 'template_redirect', 'cairnwild_handle_unsubscribe', 1 );

/**
 * CSV export of the list.
 */
function cairnwild_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'cairnwild_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'cairnwild-core' ) );
	}
	global $wpdb;
	$table = cairnwild_table( 'subscribers' );
	$rows  = $wpdb->get_results( "SELECT email, status, source, created_at, unsubscribed_at FROM {$table} ORDER BY created_at DESC", ARRAY_N ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=cairnwild-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'status', 'source', 'subscribed_at', 'unsubscribed_at' ) );
	foreach ( $rows as $row ) {
		fputcsv( $out, $row );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_cairnwild_export_subscribers', 'cairnwild_export_subscribers' );
