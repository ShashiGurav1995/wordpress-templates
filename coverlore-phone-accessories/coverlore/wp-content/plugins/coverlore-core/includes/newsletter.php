<?php
/**
 * Newsletter capture ("The Drop List"): stores subscribers privately with a CSV export.
 * Connect a mail service via the `coverlore_new_subscriber` action.
 *
 * @package CoverloreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the subscriber post type.
 */
function coverlore_core_register_subscriber_cpt() {
	register_post_type(
		'cl_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'coverlore-core' ),
				'singular_name' => __( 'Subscriber', 'coverlore-core' ),
				'all_items'     => __( 'Subscribers', 'coverlore-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=cl_booking',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'coverlore_core_register_subscriber_cpt' );

/**
 * Handle a signup.
 */
function coverlore_core_subscribe() {
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$redirect = remove_query_arg( 'cl_news', $redirect );

	$valid_nonce = isset( $_POST['cl_news_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cl_news_nonce'] ) ), 'coverlore_subscribe' );
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! $valid_nonce || ! empty( $_POST['cl_website'] ) || ! is_email( $email ) || coverlore_core_rate_limited( 'news', 5, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'cl_news', 'invalid', $redirect ) . '#newsletter-title' );
		exit;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'cl_subscriber',
			'post_status' => 'private',
			'title'       => strtolower( $email ),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( ! $existing ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'cl_subscriber',
				'post_status' => 'private',
				'post_title'  => strtolower( $email ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_cl_source', isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '' );
			do_action( 'coverlore_new_subscriber', $email, $id );
			coverlore_core_mail(
				$email,
				/* translators: %s: site name */
				sprintf( __( 'Welcome to The Drop List · %s', 'coverlore-core' ), get_bloginfo( 'name' ) ),
				__( 'You are on the list', 'coverlore-core' ),
				'<p>' . esc_html__( 'Thanks for joining. Once or twice a month we send new prints first, phone tips and the odd studio sale. Your 10% welcome code is HELLO10.', 'coverlore-core' ) . '</p>'
			);
		}
	}
	wp_safe_redirect( add_query_arg( 'cl_news', 'ok', $redirect ) . '#newsletter-title' );
	exit;
}
add_action( 'admin_post_coverlore_subscribe', 'coverlore_core_subscribe' );
add_action( 'admin_post_nopriv_coverlore_subscribe', 'coverlore_core_subscribe' );

/**
 * Export button on the subscribers screen.
 */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		if ( 'top' !== $which || 'cl_subscriber' !== get_current_screen()->post_type ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=coverlore_export_subscribers' ), 'coverlore_export' );
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'coverlore-core' ) . '</a></div>';
	}
);

/**
 * CSV export.
 */
function coverlore_core_export_subscribers() {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'coverlore_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'coverlore-core' ) );
	}
	$ids = get_posts(
		array(
			'post_type'   => 'cl_subscriber',
			'post_status' => 'private',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=coverlore-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'subscribed', 'source' ) );
	foreach ( $ids as $id ) {
		fputcsv( $out, array( get_the_title( $id ), get_the_date( 'c', $id ), get_post_meta( $id, '_cl_source', true ) ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_coverlore_export_subscribers', 'coverlore_core_export_subscribers' );
