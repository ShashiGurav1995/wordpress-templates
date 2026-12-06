<?php
/**
 * Newsletter capture ("The Setlist"): stores subscribers privately with a CSV export.
 * Connect a mail service via the `fretkeep_new_subscriber` action.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the subscriber post type.
 */
function fretkeep_core_register_subscriber_cpt() {
	register_post_type(
		'fk_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'fretkeep-core' ),
				'singular_name' => __( 'Subscriber', 'fretkeep-core' ),
				'all_items'     => __( 'Subscribers', 'fretkeep-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=fk_booking',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fretkeep_core_register_subscriber_cpt' );

/**
 * Handle a signup.
 */
function fretkeep_core_subscribe() {
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$redirect = remove_query_arg( 'fk_news', $redirect );

	$valid_nonce = isset( $_POST['fk_news_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fk_news_nonce'] ) ), 'fretkeep_subscribe' );
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! $valid_nonce || ! empty( $_POST['fk_website'] ) || ! is_email( $email ) || fretkeep_core_rate_limited( 'news', 5, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'fk_news', 'invalid', $redirect ) . '#newsletter-title' );
		exit;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'fk_subscriber',
			'post_status' => 'private',
			'title'       => strtolower( $email ),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( ! $existing ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'fk_subscriber',
				'post_status' => 'private',
				'post_title'  => strtolower( $email ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_fk_source', isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '' );
			do_action( 'fretkeep_new_subscriber', $email, $id );
			fretkeep_core_mail(
				$email,
				/* translators: %s: site name */
				sprintf( __( 'Welcome to the Setlist from %s', 'fretkeep-core' ), get_bloginfo( 'name' ) ),
				__( 'You are on the list', 'fretkeep-core' ),
				'<p>' . esc_html__( 'Thanks for joining. Twice a month we send string and setup tips, new gear from independent makers and the odd bench sale. Your 10% welcome code is FIRSTSET.', 'fretkeep-core' ) . '</p>'
			);
		}
	}
	wp_safe_redirect( add_query_arg( 'fk_news', 'ok', $redirect ) . '#newsletter-title' );
	exit;
}
add_action( 'admin_post_fretkeep_subscribe', 'fretkeep_core_subscribe' );
add_action( 'admin_post_nopriv_fretkeep_subscribe', 'fretkeep_core_subscribe' );

/**
 * Export button on the subscribers screen.
 */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		if ( 'top' !== $which || 'fk_subscriber' !== get_current_screen()->post_type ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=fretkeep_export_subscribers' ), 'fretkeep_export' );
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'fretkeep-core' ) . '</a></div>';
	}
);

/**
 * CSV export.
 */
function fretkeep_core_export_subscribers() {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'fretkeep_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'fretkeep-core' ) );
	}
	$ids = get_posts(
		array(
			'post_type'   => 'fk_subscriber',
			'post_status' => 'private',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=fretkeep-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'subscribed', 'source' ) );
	foreach ( $ids as $id ) {
		fputcsv( $out, array( get_the_title( $id ), get_the_date( 'c', $id ), get_post_meta( $id, '_fk_source', true ) ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_fretkeep_export_subscribers', 'fretkeep_core_export_subscribers' );
