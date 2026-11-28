<?php
/**
 * Small WooCommerce rules for the store.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * When free shipping qualifies, drop the paid flat rate so it isn't
 * pre-selected (local pickup stays).
 */
add_filter(
	'woocommerce_package_rates',
	function ( $rates ) {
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
		foreach ( $rates as $id => $rate ) {
			if ( 'flat_rate' === $rate->get_method_id() ) {
				unset( $rates[ $id ] );
			}
		}
		return $rates;
	},
	100
);

/** Cart notice: how far to free shipping. */
function morrow_free_shipping_threshold() {
	return (float) apply_filters( 'morrow_free_shipping_threshold', 50 );
}

add_action(
	'woocommerce_before_cart_table',
	'morrow_free_shipping_bar'
);
add_action(
	'woocommerce_checkout_before_customer_details',
	'morrow_free_shipping_bar'
);
function morrow_free_shipping_bar() {
	if ( ! WC()->cart ) {
		return;
	}
	$threshold = morrow_free_shipping_threshold();
	$subtotal  = (float) WC()->cart->get_displayed_subtotal();
	$left      = max( 0, $threshold - $subtotal );
	$pct       = $threshold > 0 ? min( 100, round( $subtotal / $threshold * 100 ) ) : 100;
	echo '<div class="mb-ship-bar"><p>';
	if ( $left > 0 ) {
		/* translators: %s amount */
		echo wp_kses_post( sprintf( __( 'You’re <b>%s</b> away from free US shipping.', 'morrow-bath-core' ), wc_price( $left ) ) );
	} else {
		echo esc_html__( 'Your order ships free in the US.', 'morrow-bath-core' );
	}
	echo '</p><span class="mb-ship-track"><span style="width:' . (int) $pct . '%"></span></span></div>';
}

/** Short "Refill" badge in the shop loop for refill-category products. */
add_action(
	'woocommerce_before_shop_loop_item_title',
	function () {
		global $product;
		if ( $product && has_term( 'refills', 'product_cat', $product->get_id() ) && ! $product->is_on_sale() ) {
			echo '<span class="mb-loop-badge">' . esc_html__( 'Refill', 'morrow-bath-core' ) . '</span>';
		}
	},
	9
);
