<?php
/**
 * My Account → "Workshops" tab listing the customer's seat bookings.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mossmorrow_account_endpoint() {
	add_rewrite_endpoint( 'workshops', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'mossmorrow_account_endpoint' );

function mossmorrow_account_query_vars( $vars ) {
	$vars['workshops'] = 'workshops';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'mossmorrow_account_query_vars' );

function mossmorrow_account_menu( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'orders' === $key ) {
			$new['workshops'] = 'Workshops';
		}
	}
	if ( ! isset( $new['workshops'] ) ) {
		$new['workshops'] = 'Workshops';
	}
	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'mossmorrow_account_menu' );

function mossmorrow_account_title( $title ) {
	return 'Your workshops';
}
add_filter( 'woocommerce_endpoint_workshops_title', 'mossmorrow_account_title' );

function mossmorrow_account_bookings( $user ) {
	global $wpdb;
	$b = mossmorrow_table( 'bookings' );
	$w = mossmorrow_table( 'workshops' );
	return $wpdb->get_results(
		$wpdb->prepare(
			"SELECT b.*, w.title, w.session_date, w.start_time, w.duration_minutes, w.price, w.location FROM $b b LEFT JOIN $w w ON w.id = b.workshop_id
			 WHERE b.user_id = %d OR b.email = %s ORDER BY w.session_date DESC, b.created_at DESC LIMIT 50", // phpcs:ignore
			$user->ID,
			$user->user_email
		)
	);
}

function mossmorrow_account_content() {
	$bookings = mossmorrow_account_bookings( wp_get_current_user() );
	$book_url = mossmorrow_page_url( 'workshops' );
	if ( ! $bookings ) {
		echo '<div class="mm-account-empty"><p>You haven’t booked a workshop yet.</p><a class="button" href="' . esc_url( $book_url ) . '">See upcoming workshops</a></div>';
		return;
	}
	echo '<table class="shop_table shop_table_responsive mm-account-table"><thead><tr><th>Workshop</th><th>When</th><th>Seats</th><th>Status</th><th></th></tr></thead><tbody>';
	foreach ( $bookings as $row ) {
		$when = $row->session_date ? mossmorrow_workshop_when( $row, true ) : 'To be arranged';
		echo '<tr><td data-title="Workshop"><strong>' . esc_html( $row->title ? $row->title : 'Workshop request' ) . '</strong><br><small>' . esc_html( $row->reference ) . '</small></td>';
		echo '<td data-title="When">' . esc_html( $when ) . '</td><td data-title="Seats">' . (int) $row->seats . '</td><td data-title="Status">' . mossmorrow_status_pill( $row->status ) . '</td><td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( mossmorrow_booking_cancellable( $row ) ) {
			$url = wp_nonce_url( add_query_arg( 'mm_cancel', $row->reference, wc_get_account_endpoint_url( 'workshops' ) ), 'mm_cancel_' . $row->reference );
			echo '<a class="button mm-cancel" href="' . esc_url( $url ) . '" onclick="return confirm(\'Cancel this booking?\')">Cancel</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table><p><a href="' . esc_url( $book_url ) . '">Book another workshop →</a></p>';
}
add_action( 'woocommerce_account_workshops_endpoint', 'mossmorrow_account_content' );
