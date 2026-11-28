<?php
/**
 * Newsletter capture ("The Refill Note"): stores subscribers privately with a CSV export.
 * Connect a mail service via the `brimloop_new_subscriber` action.
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the subscriber post type.
 */
function brimloop_core_register_subscriber_cpt() {
	register_post_type(
		'bl_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'brimloop-core' ),
				'singular_name' => __( 'Subscriber', 'brimloop-core' ),
				'all_items'     => __( 'Subscribers', 'brimloop-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=bl_booking',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'brimloop_core_register_subscriber_cpt' );

/**
 * Handle a signup.
 */
function brimloop_core_subscribe() {
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$redirect = remove_query_arg( 'bl_news', $redirect );

	$valid_nonce = isset( $_POST['bl_news_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bl_news_nonce'] ) ), 'brimloop_subscribe' );
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! $valid_nonce || ! empty( $_POST['bl_website'] ) || ! is_email( $email ) || brimloop_core_rate_limited( 'news', 5, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'bl_news', 'invalid', $redirect ) . '#newsletter-title' );
		exit;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'bl_subscriber',
			'post_status' => 'private',
			'title'       => strtolower( $email ),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( ! $existing ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'bl_subscriber',
				'post_status' => 'private',
				'post_title'  => strtolower( $email ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_bl_source', isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '' );
			do_action( 'brimloop_new_subscriber', $email, $id );
			brimloop_core_mail(
				$email,
				/* translators: %s: site name */
				sprintf( __( 'Welcome to The Refill Note · %s', 'brimloop-core' ), get_bloginfo( 'name' ) ),
				__( 'You are on the list', 'brimloop-core' ),
				'<p>' . esc_html__( 'Thanks for joining. Once or twice a month we send refill reminders, low-waste cleaning tips and new scents. Your 15% welcome code is HELLO15.', 'brimloop-core' ) . '</p>'
			);
		}
	}
	wp_safe_redirect( add_query_arg( 'bl_news', 'ok', $redirect ) . '#newsletter-title' );
	exit;
}
add_action( 'admin_post_brimloop_subscribe', 'brimloop_core_subscribe' );
add_action( 'admin_post_nopriv_brimloop_subscribe', 'brimloop_core_subscribe' );

/**
 * Export button on the subscribers screen.
 */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		if ( 'top' !== $which || 'bl_subscriber' !== get_current_screen()->post_type ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=brimloop_export_subscribers' ), 'brimloop_export' );
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'brimloop-core' ) . '</a></div>';
	}
);

/**
 * CSV export.
 */
function brimloop_core_export_subscribers() {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'brimloop_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'brimloop-core' ) );
	}
	$ids = get_posts(
		array(
			'post_type'   => 'bl_subscriber',
			'post_status' => 'private',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=brimloop-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'subscribed', 'source' ) );
	foreach ( $ids as $id ) {
		fputcsv( $out, array( get_the_title( $id ), get_the_date( 'c', $id ), get_post_meta( $id, '_bl_source', true ) ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_brimloop_export_subscribers', 'brimloop_core_export_subscribers' );
