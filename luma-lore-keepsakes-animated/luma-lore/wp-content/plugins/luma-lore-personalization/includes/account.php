<?php
/**
 * My Account tabs: Proofs, Concierge chats, Gift reminders.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function llp_account_endpoints() {
	return array(
		'keepsake-proofs' => __( 'Proofs', 'luma-lore-personalization' ),
		'concierge-chats' => __( 'Concierge chats', 'luma-lore-personalization' ),
		'gift-reminders'  => __( 'Gift reminders', 'luma-lore-personalization' ),
	);
}

add_filter( 'woocommerce_get_query_vars', function ( $vars ) {
	foreach ( array_keys( llp_account_endpoints() ) as $ep ) $vars[ $ep ] = $ep;
	return $vars;
} );

/* WooCommerce registers its query vars as rewrite endpoints itself. Endpoint names must not match a page slug, or the root rule swallows that page. */

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$out = array();
	foreach ( $items as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'orders' === $k ) $out = array_merge( $out, llp_account_endpoints() );
	}
	if ( ! isset( $out['keepsake-proofs'] ) ) $out = array_merge( $out, llp_account_endpoints() );
	return $out;
} );

foreach ( llp_account_endpoints() as $ep => $title ) {
	add_filter( 'woocommerce_endpoint_' . $ep . '_title', function () use ( $title ) { return $title; } );
}

function llp_user_order_ids( $user_id ) {
	return wc_get_orders( array( 'customer_id' => $user_id, 'limit' => 100, 'return' => 'ids', 'status' => array_keys( wc_get_order_statuses() ) ) );
}

add_action( 'woocommerce_account_keepsake-proofs_endpoint', function () {
	global $wpdb;
	$ids = llp_user_order_ids( get_current_user_id() );
	foreach ( $ids as $id ) llp_proofs_sync_order( $id ); // Catch orders created before this feature existed.
	$rows = $ids ? $wpdb->get_results( 'SELECT * FROM ' . llp_table( 'proofs' ) . ' WHERE order_id IN (' . implode( ',', array_map( 'intval', $ids ) ) . ') ORDER BY id DESC' ) : array();
	echo '<p class="llp-muted">' . esc_html__( 'Every personalized piece gets a proof before it is made. Approve it or ask for a change here.', 'luma-lore-personalization' ) . '</p>';
	if ( ! $rows ) { echo '<div class="woocommerce-info">' . esc_html__( 'No proofs yet — they appear here after you order a personalized keepsake.', 'luma-lore-personalization' ) . '</div>'; return; }
	echo '<table class="shop_table shop_table_responsive llp-table"><thead><tr><th>' . esc_html__( 'Order', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Keepsake', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Text', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Status', 'luma-lore-personalization' ) . '</th><th></th></tr></thead><tbody>';
	foreach ( $rows as $p ) {
		$order = wc_get_order( $p->order_id );
		echo '<tr><td data-title="Order"><a href="' . esc_url( $order ? $order->get_view_order_url() : '#' ) . '">#' . esc_html( $order ? $order->get_order_number() : $p->order_id ) . '</a></td><td data-title="Keepsake">' . esc_html( $p->product_name ) . '</td><td data-title="Text">“' . esc_html( $p->text ) . '”</td><td data-title="Status"><span class="llp-pill llp-pill--' . esc_attr( $p->status ) . '">' . esc_html( llp_proof_label( $p->status ) ) . '</span></td><td>';
		if ( 'sent' === $p->status ) echo '<a class="button" href="' . esc_url( llp_proof_url( $p ) ) . '">' . esc_html__( 'Review', 'luma-lore-personalization' ) . '</a>';
		echo '</td></tr>';
	}
	echo '</tbody></table>';
} );

add_action( 'woocommerce_account_concierge-chats_endpoint', function () {
	global $wpdb;
	$u    = wp_get_current_user();
	$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . llp_table( 'consultations' ) . ' WHERE user_id=%d OR email=%s ORDER BY slot_date DESC, slot_time DESC LIMIT 50', $u->ID, $u->user_email ) );
	if ( isset( $_GET['llp_cancelled'] ) ) echo '<div class="woocommerce-message">' . esc_html__( 'Your chat was cancelled.', 'luma-lore-personalization' ) . '</div>';
	echo '<p><a class="button" href="' . esc_url( llp_page_url( 'gift-concierge', '/gift-concierge/' ) . '#book' ) . '">' . esc_html__( 'Book a new chat', 'luma-lore-personalization' ) . '</a></p>';
	if ( ! $rows ) { echo '<div class="woocommerce-info">' . esc_html__( 'You haven’t booked a Gift Concierge chat yet.', 'luma-lore-personalization' ) . '</div>'; return; }
	$today = llp_today()->format( 'Y-m-d' );
	echo '<table class="shop_table shop_table_responsive llp-table"><thead><tr><th>' . esc_html__( 'When', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'For', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'How', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Status', 'luma-lore-personalization' ) . '</th><th></th></tr></thead><tbody>';
	foreach ( $rows as $b ) {
		echo '<tr><td data-title="When">' . esc_html( llp_format_date( $b->slot_date ) . ', ' . llp_format_time( $b->slot_time ) ) . '</td><td data-title="For">' . esc_html( $b->recipient . ' · ' . llp_occasion_label( $b->occasion ) ) . '</td><td data-title="How">' . esc_html( ucfirst( $b->contact_method ) ) . '</td><td data-title="Status"><span class="llp-pill llp-pill--' . esc_attr( $b->status ) . '">' . esc_html( ucfirst( $b->status ) ) . '</span></td><td>';
		if ( in_array( $b->status, array( 'pending', 'confirmed' ), true ) && $b->slot_date >= $today ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="return confirm(\'' . esc_js( __( 'Cancel this chat?', 'luma-lore-personalization' ) ) . '\')"><input type="hidden" name="action" value="llp_account_cancel"><input type="hidden" name="id" value="' . esc_attr( $b->id ) . '">' . wp_nonce_field( 'llp_cancel_' . $b->id, '_wpnonce', true, false ) . '<button class="button" type="submit">' . esc_html__( 'Cancel', 'luma-lore-personalization' ) . '</button></form>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
} );

add_action( 'admin_post_llp_account_cancel', function () {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	check_admin_referer( 'llp_cancel_' . $id );
	$u = wp_get_current_user();
	$b = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . llp_table( 'consultations' ) . ' WHERE id=%d', $id ) );
	if ( $b && ( (int) $b->user_id === $u->ID || strtolower( $b->email ) === strtolower( $u->user_email ) ) ) {
		$wpdb->update( llp_table( 'consultations' ), array( 'status' => 'cancelled' ), array( 'id' => $id ) );
		llp_mail( llp_notify_email(), sprintf( 'Concierge chat cancelled: %s, %s %s', $b->name, $b->slot_date, substr( $b->slot_time, 0, 5 ) ), array( 'The customer cancelled from My Account.' ) );
	}
	wp_safe_redirect( add_query_arg( 'llp_cancelled', 1, wc_get_account_endpoint_url( 'concierge-chats' ) ) );
	exit;
} );

add_action( 'woocommerce_account_gift-reminders_endpoint', function () {
	global $wpdb;
	$u    = wp_get_current_user();
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM " . llp_table( 'reminders' ) . " WHERE (user_id=%d OR email=%s) AND status='active' ORDER BY occ_month, occ_day", $u->ID, $u->user_email ) );
	echo '<p class="llp-muted">' . esc_html__( 'We’ll email you ahead of each date with a few gift ideas — once a year, per occasion.', 'luma-lore-personalization' ) . '</p>';
	if ( $rows ) {
		echo '<table class="shop_table shop_table_responsive llp-table"><thead><tr><th>' . esc_html__( 'For', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Occasion', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Date', 'luma-lore-personalization' ) . '</th><th>' . esc_html__( 'Nudge', 'luma-lore-personalization' ) . '</th><th></th></tr></thead><tbody>';
		foreach ( $rows as $r ) {
			echo '<tr><td data-title="For">' . esc_html( $r->recipient ) . '</td><td data-title="Occasion">' . esc_html( llp_occasion_label( $r->occasion ) ) . '</td><td data-title="Date">' . esc_html( date_i18n( 'F j', mktime( 0, 0, 0, $r->occ_month, $r->occ_day, 2024 ) ) ) . '</td><td data-title="Nudge">' . esc_html( sprintf( _n( '%d day before', '%d days before', $r->days_before, 'luma-lore-personalization' ), $r->days_before ) ) . '</td><td><a class="button" href="' . esc_url( add_query_arg( 'llp_stop_reminder', $r->token, wc_get_account_endpoint_url( 'gift-reminders' ) ) ) . '">' . esc_html__( 'Remove', 'luma-lore-personalization' ) . '</a></td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '<h3>' . esc_html__( 'Add a date', 'luma-lore-personalization' ) . '</h3>';
	echo do_shortcode( '[luma_reminder]' );
} );
