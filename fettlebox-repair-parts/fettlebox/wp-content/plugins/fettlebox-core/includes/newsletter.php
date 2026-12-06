<?php
/**
 * Newsletter capture (stored locally, exportable as CSV).
 * Hook `fettlebox_new_subscriber` to forward signups to Mailchimp, Klaviyo etc.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Subscriber post type.
 */
function fettlebox_core_register_subscriber_cpt() {
	register_post_type(
		'fb_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'fettlebox-core' ),
				'singular_name' => __( 'Subscriber', 'fettlebox-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=fb_booking',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		)
	);
}
add_action( 'init', 'fettlebox_core_register_subscriber_cpt' );

/**
 * Handle a signup.
 */
function fettlebox_core_subscribe() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'subscribed', 'sub_error' ), $back );
	if ( ! isset( $_POST['_fbsub'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_fbsub'] ) ), 'fettlebox_subscribe' ) ) {
		wp_safe_redirect( add_query_arg( 'sub_error', 'expired', $back ) . '#newsletter' );
		exit;
	}
	if ( ! empty( $_POST['fb_website'] ) ) { // Honeypot.
		wp_safe_redirect( add_query_arg( 'subscribed', '1', $back ) . '#newsletter' );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'sub_error', 'email', $back ) . '#newsletter' );
		exit;
	}
	if ( fettlebox_core_rate_limited( 'subscribe', 5, HOUR_IN_SECONDS ) ) {
		wp_safe_redirect( add_query_arg( 'sub_error', 'limit', $back ) . '#newsletter' );
		exit;
	}
	$exists = get_posts(
		array(
			'post_type'      => 'fb_subscriber',
			'post_status'    => 'any',
			'title'          => $email,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! $exists ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'fb_subscriber',
				'post_status' => 'publish',
				'post_title'  => $email,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$source = isset( $_POST['source'] ) ? sanitize_key( wp_unslash( $_POST['source'] ) ) : '';
			update_post_meta( $id, '_fb_source', $source );
			do_action( 'fettlebox_new_subscriber', $email, $source );
		}
	}
	wp_safe_redirect( add_query_arg( 'subscribed', '1', $back ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_fettlebox_subscribe', 'fettlebox_core_subscribe' );
add_action( 'admin_post_nopriv_fettlebox_subscribe', 'fettlebox_core_subscribe' );

/**
 * Export button on the subscriber list.
 */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		global $typenow;
		if ( 'fb_subscriber' === $typenow && 'top' === $which && current_user_can( 'manage_options' ) ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=fettlebox_export_subscribers' ), 'fettlebox_export' );
			echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'fettlebox-core' ) . '</a></div>';
		}
	}
);

/**
 * CSV export.
 */
function fettlebox_core_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'fettlebox_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'fettlebox-core' ) );
	}
	$ids = get_posts(
		array(
			'post_type'      => 'fb_subscriber',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=fettlebox-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'source', 'date' ) );
	foreach ( $ids as $id ) {
		// Prefix cells that start with formula characters so spreadsheets do not execute them.
		$row = array( get_the_title( $id ), get_post_meta( $id, '_fb_source', true ), get_the_date( 'c', $id ) );
		$row = array_map(
			function ( $v ) {
				return preg_match( '/^[=+\-@\t\r]/', (string) $v ) ? "'" . $v : $v;
			},
			$row
		);
		fputcsv( $out, $row );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_fettlebox_export_subscribers', 'fettlebox_core_export_subscribers' );
