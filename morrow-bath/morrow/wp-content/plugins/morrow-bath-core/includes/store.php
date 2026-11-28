<?php
/**
 * Small WooCommerce behaviour tweaks for Morrow Bath.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Hide paid rates once free shipping qualifies, so the free rate is chosen. */
function morrow_hide_paid_when_free( $rates ) {
	$free = array();
	foreach ( $rates as $id => $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			$free[ $id ] = $rate;
		}
	}
	if ( ! $free ) {
		return $rates;
	}
	foreach ( $rates as $id => $rate ) {
		if ( 'local_pickup' === $rate->method_id ) {
			$free[ $id ] = $rate;
		}
	}
	return $free;
}
add_filter( 'woocommerce_package_rates', 'morrow_hide_paid_when_free', 100 );

/** Free-shipping threshold from the first US free_shipping method (fallback $50). */
function morrow_free_shipping_min() {
	static $min = null;
	if ( null !== $min ) {
		return $min;
	}
	$min = 50.0;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
			foreach ( $zone['shipping_methods'] as $method ) {
				if ( 'free_shipping' === $method->id && 'yes' === $method->enabled && (float) $method->min_amount > 0 ) {
					$min = (float) $method->min_amount;
					return $min;
				}
			}
		}
	}
	return $min;
}

/** "You're $X away from free shipping" bar on the classic cart and checkout. */
function morrow_free_shipping_bar() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$min   = morrow_free_shipping_min();
	$total = (float) WC()->cart->get_displayed_subtotal() - (float) WC()->cart->get_discount_total();
	$pct   = max( 0, min( 100, round( $total / $min * 100 ) ) );
	echo '<div class="mb-freeship" role="status"><p>';
	if ( $total >= $min ) {
		echo '<b>Your order ships free.</b> Thank you for choosing refills.';
	} else {
		echo 'You are <b>' . wp_kses_post( wc_price( $min - $total ) ) . '</b> away from free US shipping.';
	}
	echo '</p><span class="mb-freeship-bar"><i style="width:' . (int) $pct . '%"></i></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'morrow_free_shipping_bar' );
add_action( 'woocommerce_before_checkout_form', 'morrow_free_shipping_bar', 5 );

/** Reassurance note under the cart totals. */
function morrow_cart_note() {
	echo '<p class="mb-cart-note">Send your empties back with any order and we refill or recycle them. <a href="' . esc_url( morrow_page_url( 'shipping-returns' ) ) . '">Shipping &amp; returns</a></p>';
}
add_action( 'woocommerce_after_cart_totals', 'morrow_cart_note' );
