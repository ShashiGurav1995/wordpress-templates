<?php
/**
 * 1% for rescues.
 *
 * Shoppers choose a rescue partner at checkout. When an order is paid
 * (processing or completed) a pledge row is written to {prefix}mm_impact:
 * mmc_impact_percent() of the item subtotal after discounts (shipping and tax
 * excluded). Cancelled, failed or refunded orders void their pledge. Staff mark
 * pledges as paid out in Moss & Mutt → Rescue impact.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmc_default_rescue_partners() {
	return array(
		'paws-forward'       => array( 'Paws Forward Rescue', 'Fosters and rehomes senior dogs who are often overlooked.' ),
		'second-chance-cats' => array( 'Second Chance Cats', 'Neighbourhood trap-neuter-return and kitten fostering.' ),
		'trail-dogs'         => array( 'Trail Dogs Collective', 'Training, transport and vet care for rescue dogs.' ),
		'where-needed'       => array( 'Where it is needed most', 'Split evenly between all of our rescue partners.' ),
	);
}

/** slug => array( name, description ). Edited in Moss & Mutt → Settings. */
function mmc_rescue_partners() {
	$partners = get_option( 'mmc_rescue_partners' );
	if ( ! is_array( $partners ) || ! $partners ) {
		$partners = mmc_default_rescue_partners();
	}
	return apply_filters( 'mmc_rescue_partners', $partners );
}

function mmc_partner_name( $slug ) {
	$partners = mmc_rescue_partners();
	return isset( $partners[ $slug ] ) ? $partners[ $slug ][0] : ucwords( str_replace( '-', ' ', $slug ) );
}

function mmc_default_partner() {
	$partners = mmc_rescue_partners();
	return isset( $partners['where-needed'] ) ? 'where-needed' : (string) key( $partners );
}

function mmc_impact_percent() {
	$pct = (float) get_option( 'mmc_impact_percent', 1 );
	return $pct > 0 && $pct <= 100 ? $pct : 1;
}

function mmc_impact_amount_for( $base ) {
	return round( max( 0, (float) $base ) * mmc_impact_percent() / 100, 2 );
}

/** Item subtotal after discounts: what the percentage applies to. */
function mmc_order_impact_base( WC_Order $order ) {
	return max( 0, (float) $order->get_subtotal() - (float) $order->get_discount_total() );
}

/* ----------------------------------------------------------- Checkout */

function mmc_checkout_partner_field( $checkout ) {
	$partners = mmc_rescue_partners();
	if ( ! $partners ) {
		return;
	}
	$chosen = WC()->session ? WC()->session->get( 'mmc_partner', mmc_default_partner() ) : mmc_default_partner();
	echo '<div class="mm-partner-picker" id="mm-partner-picker"><h3>Where should your ' . esc_html( wc_format_localized_decimal( mmc_impact_percent() ) ) . '% go?</h3><p class="mm-small">We send part of every order to local rescues. You pick who.</p>';
	foreach ( $partners as $slug => $p ) {
		echo '<label class="mm-choice mm-choice--partner"><input type="radio" name="mm_rescue_partner" value="' . esc_attr( $slug ) . '"' . checked( $chosen, $slug, false ) . '><span><b>' . esc_html( $p[0] ) . '</b><small>' . esc_html( $p[1] ) . '</small></span></label>';
	}
	echo '</div>';
}
add_action( 'woocommerce_after_order_notes', 'mmc_checkout_partner_field', 10 );

function mmc_checkout_save_partner( $order, $data ) {
	$slug = isset( $_POST['mm_rescue_partner'] ) ? sanitize_key( wp_unslash( $_POST['mm_rescue_partner'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verified the checkout nonce.
	if ( ! isset( mmc_rescue_partners()[ $slug ] ) ) {
		$slug = mmc_default_partner();
	}
	$order->update_meta_data( '_mmc_rescue_partner', $slug );
	if ( WC()->session ) {
		WC()->session->set( 'mmc_partner', $slug );
	}
}
add_action( 'woocommerce_checkout_create_order', 'mmc_checkout_save_partner', 10, 2 );

/* ------------------------------------------------------------- Ledger */

function mmc_impact_record( $order ) {
	global $wpdb;
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! $order || $order instanceof WC_Order_Refund ) {
		return;
	}
	$table   = mmc_table( 'impact' );
	$partner = $order->get_meta( '_mmc_rescue_partner' );
	if ( ! $partner ) {
		$partner = mmc_default_partner();
		$order->update_meta_data( '_mmc_rescue_partner', $partner );
		$order->save_meta_data();
	}
	$base   = mmc_order_impact_base( $order );
	$amount = mmc_impact_amount_for( $base );
	$row    = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM $table WHERE order_id = %d", $order->get_id() ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $row && 'paid' === $row->status ) {
		return; // Already sent to the partner; never rewrite history.
	}
	$data = array(
		'order_id'    => $order->get_id(),
		'partner'     => $partner,
		'order_total' => $base,
		'amount'      => $amount,
		'status'      => 'pledged',
	);
	if ( $row ) {
		$wpdb->update( $table, $data, array( 'id' => $row->id ) );
	} else {
		$wpdb->insert( $table, $data + array( 'created_at' => current_time( 'mysql' ) ) );
	}
}

function mmc_impact_void( $order_id ) {
	global $wpdb;
	$wpdb->query( $wpdb->prepare( 'UPDATE ' . mmc_table( 'impact' ) . " SET status = 'void' WHERE order_id = %d AND status = 'pledged'", $order_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function mmc_impact_on_status( $order_id, $from, $to, $order ) {
	if ( in_array( $to, array( 'processing', 'completed' ), true ) ) {
		mmc_impact_record( $order );
	} elseif ( in_array( $to, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		mmc_impact_void( $order_id );
	}
}
add_action( 'woocommerce_order_status_changed', 'mmc_impact_on_status', 10, 4 );

/** Partial refunds lower the pledge to match what was kept. */
function mmc_impact_on_refund( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( $order && in_array( $order->get_status(), array( 'processing', 'completed' ), true ) ) {
		global $wpdb;
		$base = max( 0, mmc_order_impact_base( $order ) - (float) $order->get_total_refunded() );
		$wpdb->update(
			mmc_table( 'impact' ),
			array(
				'order_total' => $base,
				'amount'      => mmc_impact_amount_for( $base ),
			),
			array(
				'order_id' => $order_id,
				'status'   => 'pledged',
			)
		);
	}
}
add_action( 'woocommerce_order_refunded', 'mmc_impact_on_refund' );

function mmc_impact_for_order( $order_id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mmc_table( 'impact' ) . ' WHERE order_id = %d', $order_id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** partner => array( pledged, paid, orders ), plus each partner's opening amount. */
function mmc_impact_totals() {
	global $wpdb;
	$rows    = $wpdb->get_results( 'SELECT partner, status, SUM(amount) amount, COUNT(*) n FROM ' . mmc_table( 'impact' ) . " WHERE status IN ('pledged','paid') GROUP BY partner, status" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$opening = (array) get_option( 'mmc_impact_opening', array() );
	$totals  = array();
	foreach ( array_keys( mmc_rescue_partners() ) as $slug ) {
		$totals[ $slug ] = array(
			'pledged' => 0.0,
			'paid'    => (float) ( $opening[ $slug ] ?? 0 ),
			'orders'  => 0,
		);
	}
	foreach ( $rows as $r ) {
		if ( ! isset( $totals[ $r->partner ] ) ) {
			$totals[ $r->partner ] = array(
				'pledged' => 0.0,
				'paid'    => 0.0,
				'orders'  => 0,
			);
		}
		$totals[ $r->partner ][ $r->status ] += (float) $r->amount;
		$totals[ $r->partner ]['orders']     += (int) $r->n;
	}
	return $totals;
}

function mmc_impact_total() {
	$sum = 0;
	foreach ( mmc_impact_totals() as $t ) {
		$sum += $t['pledged'] + $t['paid'];
	}
	return round( $sum, 2 );
}

function mmc_impact_for_customer( $user_id ) {
	global $wpdb;
	$ids = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'limit'       => -1,
			'return'      => 'ids',
		)
	);
	if ( ! $ids ) {
		return array(
			'amount' => 0,
			'orders' => 0,
		);
	}
	$in  = implode( ',', array_map( 'absint', $ids ) );
	$row = $wpdb->get_row( 'SELECT SUM(amount) amount, COUNT(*) n FROM ' . mmc_table( 'impact' ) . " WHERE status IN ('pledged','paid') AND order_id IN ($in)" ); // phpcs:ignore WordPress.DB.PreparedSQL
	return array(
		'amount' => (float) $row->amount,
		'orders' => (int) $row->n,
	);
}

/* ----------------------------------------------------------- Display */

function mmc_cart_impact_note() {
	if ( ! WC()->cart ) {
		return;
	}
	$base = max( 0, (float) WC()->cart->get_subtotal() - (float) WC()->cart->get_discount_total() );
	echo '<p class="mm-cart-impact"><span aria-hidden="true">♥</span> ' . wp_kses_post( sprintf( '%1$s of this order goes to a local rescue you choose at checkout.', wc_price( mmc_impact_amount_for( $base ) ) ) ) . '</p>';
}
add_action( 'woocommerce_proceed_to_checkout', 'mmc_cart_impact_note', 5 );

function mmc_order_impact_line( $order ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! $order ) {
		return '';
	}
	$partner = $order->get_meta( '_mmc_rescue_partner' );
	$partner = $partner ? $partner : mmc_default_partner();
	$amount  = mmc_impact_amount_for( mmc_order_impact_base( $order ) );
	return sprintf( '%1$s from this order is going to %2$s.', wc_price( $amount ), esc_html( mmc_partner_name( $partner ) ) );
}

function mmc_thankyou_impact( $order_id ) {
	if ( $order_id ) {
		echo '<div class="moss-impact mm-thanks-impact"><strong>Good choices multiply</strong>' . wp_kses_post( mmc_order_impact_line( $order_id ) ) . ' Thank you for shopping with the pack.</div>';
	}
}
add_action( 'woocommerce_thankyou', 'mmc_thankyou_impact', 5 );

function mmc_email_impact( $order, $sent_to_admin, $plain_text ) {
	if ( $sent_to_admin ) {
		return;
	}
	$line = wp_strip_all_tags( html_entity_decode( mmc_order_impact_line( $order ) ) );
	echo $plain_text ? "\n" . esc_html( $line ) . "\n" : '<p style="margin:16px 0;padding:12px;background:#dcead8;border-radius:8px">' . esc_html( $line ) . '</p>';
}
add_action( 'woocommerce_email_after_order_table', 'mmc_email_impact', 10, 3 );

function mmc_admin_order_partner( $order ) {
	$partner = $order->get_meta( '_mmc_rescue_partner' );
	$row     = mmc_impact_for_order( $order->get_id() );
	echo '<p class="form-field form-field-wide"><strong>Rescue partner:</strong><br>' . esc_html( $partner ? mmc_partner_name( $partner ) : '—' );
	if ( $row ) {
		echo '<br>' . wp_kses_post( wc_price( $row['amount'] ) ) . ' · ' . esc_html( ucfirst( $row['status'] ) );
	}
	echo '</p>';
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'mmc_admin_order_partner' );

/** [moss_impact] — running total and a card per rescue partner. */
function mmc_impact_shortcode() {
	$totals   = mmc_impact_totals();
	$partners = mmc_rescue_partners();
	$grand    = mmc_impact_total();
	$max      = 0;
	foreach ( $totals as $t ) {
		$max = max( $max, $t['pledged'] + $t['paid'] );
	}
	$out  = '<div class="mm-impact-board">';
	$out .= '<div class="mm-impact-total"><span class="eyebrow">Given so far</span><b>' . wp_kses_post( wc_price( $grand ) ) . '</b><span>' . esc_html( wc_format_localized_decimal( mmc_impact_percent() ) ) . '% of every order, to the rescue each customer picks.</span></div>';
	$out .= '<div class="mm-impact-partners">';
	foreach ( $partners as $slug => $p ) {
		$t    = $totals[ $slug ] ?? array(
			'pledged' => 0,
			'paid'    => 0,
			'orders'  => 0,
		);
		$sum  = $t['pledged'] + $t['paid'];
		$pct  = $max > 0 ? max( 3, round( $sum / $max * 100 ) ) : 3;
		$out .= '<article class="mm-impact-partner"><h3>' . esc_html( $p[0] ) . '</h3><p>' . esc_html( $p[1] ) . '</p>'
			. '<div class="mm-meter" role="img" aria-label="' . esc_attr( wp_strip_all_tags( wc_price( $sum ) ) ) . '"><span style="width:' . (int) $pct . '%"></span></div>'
			. '<p class="mm-impact-figure">' . wp_kses_post( wc_price( $sum ) ) . ' <small>from ' . (int) $t['orders'] . ' ' . esc_html( _n( 'order', 'orders', (int) $t['orders'], 'moss-mutt-core' ) ) . '</small></p></article>';
	}
	$out .= '</div></div>';
	return $out;
}
add_shortcode( 'moss_impact', 'mmc_impact_shortcode' );
