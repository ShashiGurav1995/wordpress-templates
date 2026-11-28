<?php
/**
 * Customer-facing WooCommerce extras:
 *  - My Account → "Subscriptions & tastings" (pause / resume / skip / cancel).
 *  - Free-shipping progress note on the cart, and hiding paid rates when free shipping applies.
 *  - Cart fragments so the header cart count updates after AJAX add-to-cart.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const HH_ACCOUNT_ENDPOINT = 'drink-plans';

function hh_account_endpoint() {
	add_rewrite_endpoint( HH_ACCOUNT_ENDPOINT, EP_ROOT | EP_PAGES );
}
add_action( 'init', 'hh_account_endpoint' );

function hh_account_query_vars( $vars ) {
	$vars[ HH_ACCOUNT_ENDPOINT ] = HH_ACCOUNT_ENDPOINT;
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'hh_account_query_vars' );

function hh_account_menu( $items ) {
	$new = array();
	foreach ( $items as $k => $label ) {
		$new[ $k ] = $label;
		if ( 'orders' === $k ) $new[ HH_ACCOUNT_ENDPOINT ] = __( 'Subscriptions & tastings', 'hearth-hollow-core' );
	}
	if ( ! isset( $new[ HH_ACCOUNT_ENDPOINT ] ) ) $new[ HH_ACCOUNT_ENDPOINT ] = __( 'Subscriptions & tastings', 'hearth-hollow-core' );
	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'hh_account_menu' );

function hh_account_title( $title ) {
	return __( 'Subscriptions & tastings', 'hearth-hollow-core' );
}
add_filter( 'woocommerce_endpoint_' . HH_ACCOUNT_ENDPOINT . '_title', 'hh_account_title' );

/** Rows owned by the current user: linked by user ID or by their account email. */
function hh_customer_rows( $type ) {
	global $wpdb;
	$u = wp_get_current_user();
	if ( ! $u->exists() ) return array();
	$order = 'bookings' === $type ? 'session_date DESC, session_time DESC' : 'id DESC';
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . hh_table( $type ) . " WHERE user_id = %d OR email = %s ORDER BY $order", $u->ID, $u->user_email ) );
}

/** Handle customer actions (POST, nonce-checked, ownership-checked). */
function hh_account_actions() {
	if ( empty( $_POST['hh_account_action'] ) || ! is_user_logged_in() ) return;
	global $wpdb;
	$action = sanitize_key( wp_unslash( $_POST['hh_account_action'] ) );
	$id     = absint( $_POST['hh_id'] ?? 0 );
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ?? '' ) ), 'hh_account_' . $id ) ) return;

	$type = 'cancel-booking' === $action ? 'bookings' : 'subscriptions';
	$row  = null;
	foreach ( hh_customer_rows( $type ) as $r ) if ( (int) $r->id === $id ) $row = $r;
	if ( ! $row ) {
		wc_add_notice( __( 'We could not find that entry on your account.', 'hearth-hollow-core' ), 'error' );
		return;
	}

	$now = current_time( 'mysql' );
	switch ( $action ) {
		case 'pause':
			if ( in_array( $row->status, array( 'active', 'pending' ), true ) ) $wpdb->update( hh_table( 'subscriptions' ), array( 'status' => 'paused', 'updated_at' => $now ), array( 'id' => $id ) );
			wc_add_notice( __( 'Subscription paused. Nothing will ship until you resume it.', 'hearth-hollow-core' ) );
			break;
		case 'resume':
			if ( 'paused' === $row->status ) {
				$next = max( (string) $row->next_delivery, wp_date( 'Y-m-d', strtotime( '+3 days' ) ) );
				$wpdb->update( hh_table( 'subscriptions' ), array( 'status' => 'active', 'next_delivery' => $next, 'updated_at' => $now ), array( 'id' => $id ) );
			}
			wc_add_notice( __( 'Welcome back! Your subscription is active again.', 'hearth-hollow-core' ) );
			break;
		case 'skip':
			if ( in_array( $row->status, array( 'active', 'pending' ), true ) && $row->next_delivery ) {
				$next = wp_date( 'Y-m-d', strtotime( $row->next_delivery . ' +' . (int) $row->frequency . ' weeks' ) );
				$wpdb->update( hh_table( 'subscriptions' ), array( 'next_delivery' => $next, 'updated_at' => $now ), array( 'id' => $id ) );
				wc_add_notice( sprintf( __( 'Skipped. Your next delivery is now %s.', 'hearth-hollow-core' ), wp_date( 'j F Y', strtotime( $next ) ) ) );
			}
			break;
		case 'cancel':
			if ( 'cancelled' !== $row->status ) $wpdb->update( hh_table( 'subscriptions' ), array( 'status' => 'cancelled', 'updated_at' => $now ), array( 'id' => $id ) );
			wc_add_notice( __( 'Subscription cancelled. You can start a new one any time.', 'hearth-hollow-core' ) );
			break;
		case 'cancel-booking':
			if ( in_array( $row->status, array( 'pending', 'confirmed' ), true ) ) $wpdb->update( hh_table( 'bookings' ), array( 'status' => 'cancelled' ), array( 'id' => $id ) );
			wc_add_notice( __( 'Tasting cancelled. The slot is free for someone else.', 'hearth-hollow-core' ) );
			break;
		default:
			return;
	}
	hh_admin_mail( sprintf( 'Customer action: %s on %s-%d', $action, 'bookings' === $type ? 'T' : 'S', $id ), '<p>' . esc_html( $row->name . ' <' . $row->email . '>' ) . '</p>' );
	wp_safe_redirect( wc_get_account_endpoint_url( HH_ACCOUNT_ENDPOINT ) );
	exit;
}
add_action( 'template_redirect', 'hh_account_actions' );

function hh_account_button( $id, $action, $label, $class = '' ) {
	return '<form method="post" class="hh-inline-form"><input type="hidden" name="hh_id" value="' . (int) $id . '"><input type="hidden" name="hh_account_action" value="' . esc_attr( $action ) . '">' . wp_nonce_field( 'hh_account_' . $id, '_wpnonce', false, false ) . '<button type="submit" class="button ' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function hh_account_content() {
	$subs     = hh_customer_rows( 'subscriptions' );
	$bookings = hh_customer_rows( 'bookings' );
	$labels   = hh_statuses( 'subscriptions' );
	echo '<h2>' . esc_html__( 'Your subscriptions', 'hearth-hollow-core' ) . '</h2>';
	if ( ! $subs ) {
		echo '<p>' . esc_html__( 'No subscriptions yet.', 'hearth-hollow-core' ) . ' <a href="' . esc_url( home_url( '/subscriptions/' ) ) . '">' . esc_html__( 'Build one →', 'hearth-hollow-core' ) . '</a></p>';
	}
	foreach ( $subs as $s ) {
		$names = implode( ', ', array_map( 'get_the_title', array_filter( explode( ',', $s->product_ids ) ) ) );
		echo '<div class="hh-plan hh-plan--' . esc_attr( $s->status ) . '"><div class="hh-plan__head"><strong>S-' . (int) $s->id . '</strong><mark>' . esc_html( $labels[ $s->status ] ?? $s->status ) . '</mark></div>';
		echo '<p>' . esc_html( $names ) . '</p><p class="hh-plan__meta">' . esc_html( sprintf( __( '%1$d bag(s) of each · every %2$d weeks · %3$s', 'hearth-hollow-core' ), $s->quantity, $s->frequency, str_replace( '-', ' ', $s->grind ) ) ) . ' · ' . wp_kses_post( wc_price( $s->price_per_delivery ) ) . '</p>';
		if ( 'cancelled' !== $s->status && $s->next_delivery ) echo '<p class="hh-plan__meta">' . esc_html( sprintf( __( 'Next delivery: %s', 'hearth-hollow-core' ), wp_date( 'j F Y', strtotime( $s->next_delivery ) ) ) ) . '</p>';
		echo '<div class="hh-plan__actions">';
		if ( in_array( $s->status, array( 'active', 'pending' ), true ) ) echo hh_account_button( $s->id, 'skip', __( 'Skip next', 'hearth-hollow-core' ) ) . hh_account_button( $s->id, 'pause', __( 'Pause', 'hearth-hollow-core' ) ); // phpcs:ignore
		if ( 'paused' === $s->status ) echo hh_account_button( $s->id, 'resume', __( 'Resume', 'hearth-hollow-core' ) ); // phpcs:ignore
		if ( 'cancelled' !== $s->status ) echo hh_account_button( $s->id, 'cancel', __( 'Cancel', 'hearth-hollow-core' ), 'hh-button--quiet' ); // phpcs:ignore
		echo '</div></div>';
	}

	echo '<h2 style="margin-top:36px">' . esc_html__( 'Your tastings', 'hearth-hollow-core' ) . '</h2>';
	if ( ! $bookings ) {
		echo '<p>' . esc_html__( 'No tastings booked.', 'hearth-hollow-core' ) . ' <a href="' . esc_url( home_url( '/tasting-table/' ) ) . '">' . esc_html__( 'Book a free tasting →', 'hearth-hollow-core' ) . '</a></p>';
		return;
	}
	$blabels = hh_statuses( 'bookings' );
	echo '<table class="shop_table shop_table_responsive"><thead><tr><th>' . esc_html__( 'Ref', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'When', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Format', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Status', 'hearth-hollow-core' ) . '</th><th></th></tr></thead><tbody>';
	foreach ( $bookings as $b ) {
		$future = strtotime( $b->session_date . ' ' . $b->session_time ) > current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp
		echo '<tr><td data-title="Ref">T-' . (int) $b->id . '</td><td data-title="When">' . esc_html( hh_format_slot( $b->session_date, $b->session_time ) ) . '</td><td data-title="Format">' . esc_html( 'phone' === $b->format ? __( 'Phone', 'hearth-hollow-core' ) : __( 'At the roastery', 'hearth-hollow-core' ) ) . '</td><td data-title="Status">' . esc_html( $blabels[ $b->status ] ?? $b->status ) . '</td><td>';
		if ( $future && in_array( $b->status, array( 'pending', 'confirmed' ), true ) ) echo hh_account_button( $b->id, 'cancel-booking', __( 'Cancel', 'hearth-hollow-core' ), 'hh-button--quiet' ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}
add_action( 'woocommerce_account_' . HH_ACCOUNT_ENDPOINT . '_endpoint', 'hh_account_content' );

/* ------------------------------------------------------------------ *
 * Cart & shipping
 * ------------------------------------------------------------------ */

/** Minimum for free shipping, read from the first enabled free_shipping method (falls back to $45). */
function hh_free_shipping_min() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) return 45;
	foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
		foreach ( $zone['shipping_methods'] as $m ) {
			if ( 'free_shipping' === $m->id && 'yes' === $m->enabled && (float) $m->get_option( 'min_amount' ) > 0 ) return (float) $m->get_option( 'min_amount' );
		}
	}
	return 45;
}

function hh_free_shipping_note() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) return;
	$min   = hh_free_shipping_min();
	$total = (float) WC()->cart->get_displayed_subtotal();
	$left  = $min - $total;
	$pct   = min( 100, round( $total / $min * 100 ) );
	echo '<div class="hh-freeship"><p>' . ( $left > 0
		? sprintf( esc_html__( 'You are %s away from free shipping.', 'hearth-hollow-core' ), wp_kses_post( wc_price( $left ) ) )
		: esc_html__( 'Your order ships free. Enjoy!', 'hearth-hollow-core' ) ) . '</p><span class="hh-freeship__bar"><i style="width:' . (int) $pct . '%"></i></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'hh_free_shipping_note' );
add_action( 'woocommerce_checkout_before_customer_details', 'hh_free_shipping_note' );

/** When free shipping qualifies, only offer it (plus local pickup). */
function hh_hide_paid_rates_when_free( $rates ) {
	$keep = array();
	foreach ( $rates as $id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) $keep[ $id ] = $rate;
	}
	if ( ! $keep ) return $rates;
	foreach ( $rates as $id => $rate ) {
		if ( in_array( $rate->method_id, array( 'local_pickup', 'pickup_location' ), true ) ) $keep[ $id ] = $rate;
	}
	return $keep;
}
add_filter( 'woocommerce_package_rates', 'hh_hide_paid_rates_when_free', 100 );

/** WooCommerce no longer loads cart fragments everywhere; the header count needs them. */
function hh_cart_fragments_script() {
	if ( function_exists( 'is_woocommerce' ) ) wp_enqueue_script( 'wc-cart-fragments' );
}
add_action( 'wp_enqueue_scripts', 'hh_cart_fragments_script', 30 );
