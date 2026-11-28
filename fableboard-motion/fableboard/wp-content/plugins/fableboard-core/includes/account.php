<?php
/**
 * My Account → Game Table: a customer's bookings, with self-service cancel.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_account_endpoint() {
	add_rewrite_endpoint( 'game-table-bookings', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'fableboard_account_endpoint' );

function fableboard_account_query_vars( $vars ) {
	$vars['game-table-bookings'] = 'game-table-bookings';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'fableboard_account_query_vars' );

function fableboard_account_menu( $items ) {
	$out = array();
	foreach ( $items as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'orders' === $key ) {
			$out['game-table-bookings'] = 'Game Table';
		}
	}
	return isset( $out['game-table-bookings'] ) ? $out : array_merge( $items, array( 'game-table-bookings' => 'Game Table' ) );
}
add_filter( 'woocommerce_account_menu_items', 'fableboard_account_menu' );

function fableboard_account_title( $title ) {
	return 'Game Table bookings';
}
add_filter( 'woocommerce_endpoint_game-table-bookings_title', 'fableboard_account_title' );

function fableboard_user_bookings( $user ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE user_id = %d OR email = %s ORDER BY booking_date DESC, time_slot DESC LIMIT 50", $user->ID, $user->user_email ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** A booking can be cancelled by its owner until 24 hours before it starts. */
function fableboard_booking_cancellable( $b ) {
	if ( ! in_array( $b['status'], array( 'pending', 'confirmed' ), true ) ) {
		return false;
	}
	$start = new DateTimeImmutable( $b['booking_date'] . ' ' . $b['time_slot'], wp_timezone() );
	return $start->getTimestamp() - time() > DAY_IN_SECONDS;
}

function fableboard_account_handle_cancel() {
	if ( empty( $_POST['fableboard_cancel_booking'] ) || ! is_user_logged_in() ) {
		return;
	}
	$id = absint( $_POST['fableboard_cancel_booking'] );
	if ( empty( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'fableboard_cancel_' . $id ) ) {
		return;
	}
	$user    = wp_get_current_user();
	$booking = fableboard_get_booking( $id );
	if ( $booking && ( (int) $booking['user_id'] === $user->ID || strtolower( $booking['email'] ) === strtolower( $user->user_email ) ) && fableboard_booking_cancellable( $booking ) ) {
		fableboard_set_booking_status( $id, 'cancelled' );
		wc_add_notice( 'Your booking ' . $booking['reference'] . ' has been cancelled.' );
	} else {
		wc_add_notice( 'That booking can no longer be cancelled online. Please contact the shop.', 'error' );
	}
	wp_safe_redirect( wc_get_account_endpoint_url( 'game-table-bookings' ) );
	exit;
}
add_action( 'template_redirect', 'fableboard_account_handle_cancel' );

function fableboard_account_content() {
	$bookings = fableboard_user_bookings( wp_get_current_user() );
	$statuses = fableboard_booking_statuses();
	$sessions = fableboard_booking_sessions();
	$book_url = fableboard_page_url( 'game-table' );

	if ( ! $bookings ) {
		echo '<div class="fb-empty"><p>You have no game table bookings yet.</p><a class="button" href="' . esc_url( $book_url ) . '">Book the game table</a></div>';
		return;
	}
	echo '<table class="shop_table shop_table_responsive fb-account-bookings"><thead><tr><th>Reference</th><th>When</th><th>Session</th><th>Group</th><th>Status</th><th><span class="screen-reader-text">Actions</span></th></tr></thead><tbody>';
	foreach ( $bookings as $b ) {
		echo '<tr>';
		echo '<td data-title="Reference">' . esc_html( $b['reference'] ) . '</td>';
		echo '<td data-title="When">' . esc_html( fableboard_date_label( $b['booking_date'] ) ) . '<br><small>' . esc_html( fableboard_time_label( $b['time_slot'] ) ) . '</small></td>';
		echo '<td data-title="Session">' . esc_html( $sessions[ $b['session_type'] ][0] ?? $b['session_type'] ) . '</td>';
		echo '<td data-title="Group">' . (int) $b['group_size'] . '</td>';
		echo '<td data-title="Status"><span class="fb-status fb-status--' . esc_attr( $b['status'] ) . '">' . esc_html( $statuses[ $b['status'] ] ?? $b['status'] ) . '</span></td>';
		echo '<td>';
		if ( fableboard_booking_cancellable( $b ) ) {
			echo '<form method="post" onsubmit="return confirm(\'Cancel this booking?\')">' . wp_nonce_field( 'fableboard_cancel_' . $b['id'], '_wpnonce', false, false ) . '<button class="button fb-link-button" name="fableboard_cancel_booking" value="' . (int) $b['id'] . '">Cancel</button></form>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table><p><a class="button" href="' . esc_url( $book_url ) . '">Book another table</a></p>';
}
add_action( 'woocommerce_account_game-table-bookings_endpoint', 'fableboard_account_content' );
