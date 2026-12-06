<?php
/**
 * Newsletter capture ("The Keepsake Letter"): stores subscribers privately with a CSV export.
 * Connect a mail service via the `quillbyte_new_subscriber` action.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the subscriber post type.
 */
function quillbyte_core_register_subscriber_cpt() {
	register_post_type(
		'qb_subscriber',
		array(
			'labels'          => array(
				'name'          => __( 'Subscribers', 'quillbyte-core' ),
				'singular_name' => __( 'Subscriber', 'quillbyte-core' ),
				'all_items'     => __( 'Subscribers', 'quillbyte-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=qb_booking',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'quillbyte_core_register_subscriber_cpt' );

/**
 * Handle a signup.
 */
function quillbyte_core_subscribe() {
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$redirect = remove_query_arg( 'qb_news', $redirect );

	$valid_nonce = isset( $_POST['qb_news_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qb_news_nonce'] ) ), 'quillbyte_subscribe' );
	$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

	if ( ! $valid_nonce || ! empty( $_POST['qb_website'] ) || ! is_email( $email ) || quillbyte_core_rate_limited( 'news', 5, 600 ) ) {
		wp_safe_redirect( add_query_arg( 'qb_news', 'invalid', $redirect ) . '#newsletter' );
		exit;
	}

	$existing = get_posts(
		array(
			'post_type'   => 'qb_subscriber',
			'post_status' => 'private',
			'title'       => strtolower( $email ),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( ! $existing ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'qb_subscriber',
				'post_status' => 'private',
				'post_title'  => strtolower( $email ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_qb_source', isset( $_SERVER['HTTP_REFERER'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ) : '' );
			do_action( 'quillbyte_new_subscriber', $email, $id );
			quillbyte_core_mail(
				$email,
				/* translators: %s: site name */
				sprintf( __( 'Welcome to the Keepsake Letter from %s', 'quillbyte-core' ), get_bloginfo( 'name' ) ),
				__( 'You are on the list', 'quillbyte-core' ),
				'<p>' . esc_html__( 'Thanks for joining. Once a month we send gift ideas by occasion, new bundles from our partner studios and reminders before the big dates. Your 10% welcome code is FIRSTNOTE.', 'quillbyte-core' ) . '</p>'
			);
		}
	}
	wp_safe_redirect( add_query_arg( 'qb_news', 'ok', $redirect ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_quillbyte_subscribe', 'quillbyte_core_subscribe' );
add_action( 'admin_post_nopriv_quillbyte_subscribe', 'quillbyte_core_subscribe' );

/**
 * Export button on the subscribers screen.
 */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		if ( 'top' !== $which || 'qb_subscriber' !== get_current_screen()->post_type ) {
			return;
		}
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=quillbyte_export_subscribers' ), 'quillbyte_export' );
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'quillbyte-core' ) . '</a></div>';
	}
);

/**
 * CSV export.
 */
function quillbyte_core_export_subscribers() {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'quillbyte_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'quillbyte-core' ) );
	}
	$ids = get_posts(
		array(
			'post_type'   => 'qb_subscriber',
			'post_status' => 'private',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=quillbyte-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'subscribed', 'source' ) );
	foreach ( $ids as $id ) {
		fputcsv( $out, array( get_the_title( $id ), get_the_date( 'c', $id ), get_post_meta( $id, '_qb_source', true ) ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_quillbyte_export_subscribers', 'quillbyte_core_export_subscribers' );
