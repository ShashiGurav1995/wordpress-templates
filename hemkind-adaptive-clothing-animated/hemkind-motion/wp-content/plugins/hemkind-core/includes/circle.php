<?php
/**
 * Hemkind Circle — the free membership promised on the Pricing page:
 * signed-in customers get 10% off full-price items and free Standard delivery on every order.
 * Also: Standard delivery is hidden once free delivery applies (Express stays available).
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Circle discount rate (0.10 = 10%).
 *
 * @return float
 */
function hemkind_core_circle_rate() {
	return (float) apply_filters( 'hemkind_circle_discount', 0.10 );
}

/**
 * Is the current shopper a Circle member? (Any signed-in customer account.)
 *
 * @return bool
 */
function hemkind_core_is_circle_member() {
	return (bool) apply_filters( 'hemkind_is_circle_member', is_user_logged_in() );
}

/**
 * 10% off full-price (not on sale) items, as a negative cart fee. Not combined with coupons.
 *
 * @param WC_Cart $cart Cart.
 */
function hemkind_core_circle_discount( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! hemkind_core_is_circle_member() || $cart->get_applied_coupons() ) {
		return;
	}
	$base = 0.0;
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['data'] ) && ! $item['data']->is_on_sale() ) {
			$base += (float) $item['line_subtotal'];
		}
	}
	if ( $base <= 0 ) {
		return;
	}
	$cart->add_fee( __( 'Hemkind Circle: 10% off full-price items', 'hemkind-core' ), -1 * round( $base * hemkind_core_circle_rate(), wc_get_price_decimals() ), false );
}
add_action( 'woocommerce_cart_calculate_fees', 'hemkind_core_circle_discount' );

/**
 * Members always qualify for free delivery.
 *
 * @param bool $available Available.
 * @return bool
 */
function hemkind_core_circle_free_shipping( $available ) {
	return $available || hemkind_core_is_circle_member();
}
add_filter( 'woocommerce_shipping_free_shipping_is_available', 'hemkind_core_circle_free_shipping', 20 );

/**
 * When free delivery is available, drop the paid Standard rate so it isn't pre-selected.
 *
 * @param array $rates Rates.
 * @return array
 */
function hemkind_core_hide_standard_when_free( $rates ) {
	$has_free = false;
	foreach ( $rates as $rate ) {
		if ( 'free_shipping' === $rate->get_method_id() ) {
			$has_free = true;
			break;
		}
	}
	if ( ! $has_free ) {
		return $rates;
	}
	$standard_ids = array_map( 'intval', (array) get_option( 'hemkind_standard_rate_ids', array() ) );
	foreach ( $rates as $key => $rate ) {
		if ( 'flat_rate' !== $rate->get_method_id() ) {
			continue;
		}
		if ( in_array( (int) $rate->get_instance_id(), $standard_ids, true ) || 0 === stripos( $rate->get_label(), 'Standard' ) ) {
			unset( $rates[ $key ] );
		}
	}
	return $rates;
}
add_filter( 'woocommerce_package_rates', 'hemkind_core_hide_standard_when_free', 100 );

/**
 * Nudge guests on the cart page.
 */
function hemkind_core_circle_cart_nudge() {
	if ( hemkind_core_is_circle_member() ) {
		echo '<p class="hk-circle-note hk-circle-note--member">' . esc_html__( 'Hemkind Circle: you get 10% off full-price items and free delivery on this order.', 'hemkind-core' ) . '</p>';
		return;
	}
	printf(
		'<p class="hk-circle-note">%s <a href="%s">%s</a></p>',
		esc_html__( 'Members save 10% on full-price items and get free delivery on every order.', 'hemkind-core' ),
		esc_url( wc_get_page_permalink( 'myaccount' ) ),
		esc_html__( 'Sign in or create a free account', 'hemkind-core' )
	);
}
add_action( 'woocommerce_before_cart_table', 'hemkind_core_circle_cart_nudge' );
