<?php
/**
 * Repair impact counter: kilograms of appliance kept out of landfill, counted
 * from real completed orders only (no seeded numbers).
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Estimated kg kept in use by an order.
 *
 * @param WC_Order $order Order.
 * @return float
 */
function fettlebox_core_order_impact( $order ) {
	$kg = 0.0;
	foreach ( $order->get_items() as $item ) {
		$kg += (float) get_post_meta( $item->get_product_id(), '_fb_saved_kg', true ) * max( 1, (int) $item->get_quantity() );
	}
	return round( $kg, 1 );
}

/**
 * Add a completed order to the counter (once).
 *
 * @param int $order_id Order.
 */
function fettlebox_core_count_impact( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_fb_impact_counted' ) ) {
		return;
	}
	$kg = fettlebox_core_order_impact( $order );
	$t  = fettlebox_core_impact();
	update_option(
		'fettlebox_core_impact',
		array(
			'kg'      => $t['kg'] + $kg,
			'repairs' => $t['repairs'] + 1,
		),
		false
	);
	$order->update_meta_data( '_fb_impact_counted', $kg );
	$order->save_meta_data();
}
add_action( 'woocommerce_order_status_completed', 'fettlebox_core_count_impact' );

/**
 * Totals.
 *
 * @return array{kg:float,repairs:int}
 */
function fettlebox_core_impact() {
	$t = get_option( 'fettlebox_core_impact', array() );
	return array(
		'kg'      => isset( $t['kg'] ) ? (float) $t['kg'] : 0.0,
		'repairs' => isset( $t['repairs'] ) ? (int) $t['repairs'] : 0,
	);
}

/**
 * Average landfill saving per part across the catalogue (for the "per repair" message).
 *
 * @return float
 */
function fettlebox_core_average_saving() {
	$avg = get_transient( 'fettlebox_core_avg_saving' );
	if ( false === $avg ) {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$avg = (float) $wpdb->get_var( "SELECT AVG(CAST(meta_value AS DECIMAL(10,2))) FROM {$wpdb->postmeta} WHERE meta_key = '_fb_saved_kg' AND meta_value > 0" );
		set_transient( 'fettlebox_core_avg_saving', $avg, DAY_IN_SECONDS );
	}
	return round( (float) $avg, 0 );
}

/**
 * [fettlebox_impact] – counter for any page.
 *
 * @return string
 */
add_shortcode(
	'fettlebox_impact',
	function () {
		$t = fettlebox_core_impact();
		if ( $t['repairs'] < 1 ) {
			/* translators: %s: kg */
			return '<p class="fb-impact">' . esc_html( sprintf( __( 'Each repair keeps about %s kg of appliance out of landfill.', 'fettlebox-core' ), number_format_i18n( fettlebox_core_average_saving() ) ) ) . '</p>';
		}
		/* translators: 1: kg, 2: repairs */
		return '<p class="fb-impact">' . esc_html( sprintf( __( '%1$s kg kept out of landfill across %2$s repairs so far.', 'fettlebox-core' ), number_format_i18n( $t['kg'] ), number_format_i18n( $t['repairs'] ) ) ) . '</p>';
	}
);
