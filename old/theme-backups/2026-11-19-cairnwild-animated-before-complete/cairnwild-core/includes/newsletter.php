<?php
/**
 * Minimal newsletter capture (stores emails; export CSV from Cairnwild → Setup).
 * Swap for Mailchimp/Klaviyo/etc. later by hooking `cairnwild_new_subscriber`.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle subscribe form.
 */
function cairnwild_handle_subscribe() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	if ( ! isset( $_POST['cairnwild_nl_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_nl_nonce'] ), 'cairnwild_subscribe' ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( empty( $_POST['website'] ) && is_email( $email ) ) {
		$list = get_option( 'cairnwild_subscribers', array() );
		$list = is_array( $list ) ? $list : array();
		$key  = strtolower( $email );
		if ( ! isset( $list[ $key ] ) ) {
			$list[ $key ] = array(
				'email' => $email,
				'date'  => current_time( 'mysql' ),
			);
			update_option( 'cairnwild_subscribers', $list, false );
			do_action( 'cairnwild_new_subscriber', $email );
		}
	}
	wp_safe_redirect( add_query_arg( 'subscribed', '1', remove_query_arg( 'subscribed', $back ) ) . '#cw-newsletter-title' );
	exit;
}
add_action( 'admin_post_cairnwild_subscribe', 'cairnwild_handle_subscribe' );
add_action( 'admin_post_nopriv_cairnwild_subscribe', 'cairnwild_handle_subscribe' );

/**
 * CSV export.
 */
function cairnwild_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'cairnwild_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'cairnwild-core' ) );
	}
	$list = get_option( 'cairnwild_subscribers', array() );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=cairnwild-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'subscribed_at' ) );
	foreach ( (array) $list as $row ) {
		fputcsv( $out, array( $row['email'], $row['date'] ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_cairnwild_export_subscribers', 'cairnwild_export_subscribers' );
