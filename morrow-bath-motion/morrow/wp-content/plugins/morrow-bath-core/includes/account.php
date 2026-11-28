<?php
/**
 * My account tabs: "Consultations" and "Empties returns".
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_account_endpoints() {
	add_rewrite_endpoint( 'consultations', EP_ROOT | EP_PAGES );
	add_rewrite_endpoint( 'empties', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'morrow_account_endpoints' );

add_filter(
	'woocommerce_get_query_vars',
	function ( $vars ) {
		$vars['consultations'] = 'consultations';
		$vars['empties']       = 'empties';
		return $vars;
	}
);

add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$out = array();
		foreach ( $items as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'orders' === $key ) {
				$out['consultations'] = __( 'Consultations', 'morrow-bath-core' );
				$out['empties']       = __( 'Empties returns', 'morrow-bath-core' );
			}
		}
		return $out;
	}
);

add_filter(
	'woocommerce_endpoint_consultations_title',
	function () {
		return __( 'Refill consultations', 'morrow-bath-core' );
	}
);
add_filter(
	'woocommerce_endpoint_empties_title',
	function () {
		return __( 'Empties returns', 'morrow-bath-core' );
	}
);

/** Rows for the current user, matched by user ID or account email. */
function morrow_account_rows( $table, $order_by ) {
	global $wpdb;
	$user = wp_get_current_user();
	if ( ! $user->exists() ) {
		return array();
	}
	$table = morrow_table( $table );
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE user_id = %d OR email = %s ORDER BY {$order_by} LIMIT 100", $user->ID, $user->user_email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

add_action(
	'woocommerce_account_consultations_endpoint',
	function () {
		if ( isset( $_GET['mb_cancelled'] ) ) {
			wc_print_notice( $_GET['mb_cancelled'] ? __( 'Your consultation was cancelled.', 'morrow-bath-core' ) : __( 'That consultation can’t be cancelled online — please contact us.', 'morrow-bath-core' ), $_GET['mb_cancelled'] ? 'success' : 'error' );
		}
		$rows     = morrow_account_rows( 'consultations', 'consult_date DESC, time_slot DESC' );
		$sessions = morrow_consult_sessions();
		$modes    = morrow_consult_modes();
		$today    = morrow_today()->format( 'Y-m-d' );
		if ( ! $rows ) {
			echo '<div class="mb-empty"><p>' . esc_html__( 'You haven’t booked a refill consultation yet.', 'morrow-bath-core' ) . '</p><a class="button" href="' . esc_url( morrow_page_url( 'refill-consultation' ) ) . '">' . esc_html__( 'Book a consultation', 'morrow-bath-core' ) . '</a></div>';
			return;
		}
		echo '<table class="shop_table shop_table_responsive mb-account-table"><thead><tr><th>' . esc_html__( 'When', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Session', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Status', 'morrow-bath-core' ) . '</th><th></th></tr></thead><tbody>';
		foreach ( $rows as $r ) {
			$can_cancel = in_array( $r->status, array( 'pending', 'confirmed' ), true ) && $r->consult_date >= $today;
			echo '<tr>';
			echo '<td data-title="' . esc_attr__( 'When', 'morrow-bath-core' ) . '"><b>' . esc_html( morrow_date_label( $r->consult_date ) ) . '</b><br>' . esc_html( morrow_slot_label( $r->time_slot ) ) . ' · ' . esc_html( isset( $modes[ $r->contact_mode ] ) ? $modes[ $r->contact_mode ] : $r->contact_mode ) . '</td>';
			echo '<td data-title="' . esc_attr__( 'Session', 'morrow-bath-core' ) . '">' . esc_html( isset( $sessions[ $r->session_type ] ) ? $sessions[ $r->session_type ]['label'] : $r->session_type ) . '<br><small>' . esc_html( $r->reference ) . ' · ' . esc_html( morrow_money( $r->price ) ) . '</small></td>';
			echo '<td data-title="' . esc_attr__( 'Status', 'morrow-bath-core' ) . '">' . morrow_status_pill( $r->status, morrow_consult_statuses() ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<td>';
			if ( $can_cancel ) {
				echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="return confirm(\'' . esc_js( __( 'Cancel this consultation?', 'morrow-bath-core' ) ) . '\')">';
				wp_nonce_field( 'morrow_consult_cancel_' . $r->id );
				echo '<input type="hidden" name="action" value="morrow_consult_cancel"><input type="hidden" name="id" value="' . (int) $r->id . '"><button class="button mb-button-quiet" type="submit">' . esc_html__( 'Cancel', 'morrow-bath-core' ) . '</button></form>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table><p><a class="button" href="' . esc_url( morrow_page_url( 'refill-consultation' ) ) . '">' . esc_html__( 'Book another', 'morrow-bath-core' ) . '</a></p>';
	}
);

add_action(
	'woocommerce_account_empties_endpoint',
	function () {
		$rows = morrow_account_rows( 'returns', 'created_at DESC' );
		if ( ! $rows ) {
			echo '<div class="mb-empty"><p>' . esc_html__( 'No empties returns yet. Send back used pouches, pumps and tins and we’ll turn them into store credit.', 'morrow-bath-core' ) . '</p><a class="button" href="' . esc_url( morrow_page_url( 'return-your-empties' ) ) . '">' . esc_html__( 'Start a return', 'morrow-bath-core' ) . '</a></div>';
			return;
		}
		echo '<table class="shop_table shop_table_responsive mb-account-table"><thead><tr><th>' . esc_html__( 'Return', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Empties', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Status', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Credit', 'morrow-bath-core' ) . '</th></tr></thead><tbody>';
		foreach ( $rows as $r ) {
			echo '<tr><td data-title="' . esc_attr__( 'Return', 'morrow-bath-core' ) . '"><b>' . esc_html( $r->reference ) . '</b><br><small>' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $r->created_at ) ) ) . '</small></td>';
			echo '<td data-title="' . esc_attr__( 'Empties', 'morrow-bath-core' ) . '">' . (int) $r->pouches . '</td>';
			echo '<td data-title="' . esc_attr__( 'Status', 'morrow-bath-core' ) . '">' . morrow_status_pill( $r->status, morrow_return_statuses() ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<td data-title="' . esc_attr__( 'Credit', 'morrow-bath-core' ) . '">' . ( $r->coupon_code ? '<code>' . esc_html( strtoupper( $r->coupon_code ) ) . '</code><br><small>' . esc_html( morrow_money( $r->credit_amount ) ) . '</small>' : '—' ) . '</td></tr>';
		}
		echo '</tbody></table><p><a class="button" href="' . esc_url( morrow_page_url( 'return-your-empties' ) ) . '">' . esc_html__( 'Send more empties', 'morrow-bath-core' ) . '</a></p>';
	}
);
