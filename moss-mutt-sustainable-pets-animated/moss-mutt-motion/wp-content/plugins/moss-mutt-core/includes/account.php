<?php
/**
 * My Account → Swap sessions (with self-service cancel and saved swap lists),
 * and a "your rescue giving" note on the account dashboard.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmc_account_endpoint() {
	add_rewrite_endpoint( 'swap-sessions', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'mmc_account_endpoint' );

function mmc_account_query_vars( $vars ) {
	$vars['swap-sessions'] = 'swap-sessions';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'mmc_account_query_vars' );

function mmc_account_menu( $items ) {
	$out = array();
	foreach ( $items as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'orders' === $key ) {
			$out['swap-sessions'] = 'Swap sessions';
		}
	}
	return isset( $out['swap-sessions'] ) ? $out : array_merge( $items, array( 'swap-sessions' => 'Swap sessions' ) );
}
add_filter( 'woocommerce_account_menu_items', 'mmc_account_menu' );

add_filter(
	'woocommerce_endpoint_swap-sessions_title',
	function () {
		return 'Eco Swap Sessions';
	}
);

function mmc_user_swaps( $user ) {
	global $wpdb;
	$table = mmc_table( 'swap_sessions' );
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE user_id = %d OR email = %s ORDER BY session_date DESC, time_slot DESC LIMIT 50", $user->ID, $user->user_email ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** A session can be cancelled by its owner until 2 hours before it starts. */
function mmc_swap_cancellable( $s ) {
	if ( ! in_array( $s['status'], array( 'pending', 'confirmed' ), true ) ) {
		return false;
	}
	$start = new DateTimeImmutable( $s['session_date'] . ' ' . $s['time_slot'], wp_timezone() );
	return $start->getTimestamp() - time() > 2 * HOUR_IN_SECONDS;
}

function mmc_user_owns_swap( $s, $user ) {
	return $s && ( (int) $s['user_id'] === $user->ID || strtolower( $s['email'] ) === strtolower( $user->user_email ) );
}

function mmc_account_handle_cancel() {
	if ( empty( $_POST['mmc_cancel_swap'] ) || ! is_user_logged_in() ) {
		return;
	}
	$id = absint( $_POST['mmc_cancel_swap'] );
	if ( empty( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'mmc_cancel_' . $id ) ) {
		return;
	}
	$session = mmc_get_swap( $id );
	if ( mmc_user_owns_swap( $session, wp_get_current_user() ) && mmc_swap_cancellable( $session ) ) {
		mmc_set_swap_status( $id, 'cancelled' );
		wc_add_notice( 'Your swap session ' . $session['reference'] . ' has been cancelled.' );
	} else {
		wc_add_notice( 'That session can no longer be cancelled online. Please email us.', 'error' );
	}
	wp_safe_redirect( wc_get_account_endpoint_url( 'swap-sessions' ) );
	exit;
}
add_action( 'template_redirect', 'mmc_account_handle_cancel' );

function mmc_account_content() {
	$sessions = mmc_user_swaps( wp_get_current_user() );
	$statuses = mmc_swap_statuses();
	$formats  = mmc_swap_formats();
	$book_url = mmc_page_url( 'eco-swap-session' );

	if ( ! $sessions ) {
		echo '<div class="mm-empty"><p>You have not booked an Eco Swap Session yet. It is free, takes 15 minutes, and you leave with a personal swap list.</p><a class="button" href="' . esc_url( $book_url ) . '">Book a free session</a></div>';
		return;
	}
	echo '<table class="shop_table shop_table_responsive mm-account-sessions"><thead><tr><th>Reference</th><th>When</th><th>Format</th><th>Status</th><th><span class="screen-reader-text">Actions</span></th></tr></thead><tbody>';
	foreach ( $sessions as $s ) {
		echo '<tr>';
		echo '<td data-title="Reference">' . esc_html( $s['reference'] ) . '</td>';
		echo '<td data-title="When">' . esc_html( mmc_date_label( $s['session_date'] ) ) . '<br><small>' . esc_html( mmc_time_label( $s['time_slot'] ) ) . '</small></td>';
		echo '<td data-title="Format">' . esc_html( $formats[ $s['format'] ][0] ?? $s['format'] ) . '</td>';
		echo '<td data-title="Status"><span class="mm-status mm-status--' . esc_attr( $s['status'] ) . '">' . esc_html( $statuses[ $s['status'] ] ?? $s['status'] ) . '</span></td>';
		echo '<td>';
		if ( mmc_swap_cancellable( $s ) ) {
			echo '<form method="post" onsubmit="return confirm(\'Cancel this session?\')">' . wp_nonce_field( 'mmc_cancel_' . $s['id'], '_wpnonce', false, false ) . '<button class="button mm-link-button" name="mmc_cancel_swap" value="' . (int) $s['id'] . '">Cancel</button></form>';
		}
		echo '</td></tr>';
		$recs = 'completed' === $s['status'] ? mmc_swap_recommendations_html( $s ) : '';
		if ( $recs || ( 'completed' === $s['status'] && $s['admin_note'] ) ) {
			echo '<tr class="mm-swap-list"><td colspan="5"><strong>Your swap list</strong>' . $recs . ( $s['admin_note'] ? '<p>' . nl2br( esc_html( $s['admin_note'] ) ) . '</p>' : '' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		}
	}
	echo '</tbody></table><p><a class="button" href="' . esc_url( $book_url ) . '">Book another session</a></p>';
}
add_action( 'woocommerce_account_swap-sessions_endpoint', 'mmc_account_content' );

/** Account dashboard: how much this customer's orders have given to rescues. */
function mmc_account_dashboard_impact() {
	$user = wp_get_current_user();
	if ( ! $user->exists() ) {
		return;
	}
	$given = mmc_impact_for_customer( $user->ID );
	echo '<div class="mm-account-impact"><span class="eyebrow">Your pawprint</span>';
	if ( $given['orders'] ) {
		echo '<p>Your ' . esc_html( _n( 'order has', 'orders have', $given['orders'], 'moss-mutt-core' ) ) . ' sent <b>' . wp_kses_post( wc_price( $given['amount'] ) ) . '</b> to local rescue partners. Thank you!</p>';
	} else {
		echo '<p>Every order sends ' . esc_html( wc_format_localized_decimal( mmc_impact_percent() ) ) . '% to a local rescue you choose at checkout.</p>';
	}
	echo '</div>';
}
add_action( 'woocommerce_account_dashboard', 'mmc_account_dashboard_impact' );
