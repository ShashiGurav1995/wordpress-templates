<?php
/**
 * Store behaviour tweaks.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * When an order qualifies for free shipping, hide the paid flat rate in the
 * same zone so the customer is never charged by the pre-selected option.
 * Store pickup / other method types are kept.
 */
function fableboard_hide_paid_when_free( $rates ) {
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
}
add_filter( 'woocommerce_package_rates', 'fableboard_hide_paid_when_free', 100 );

/** Gift cards are emailed, so they never need a shipping address. */
function fableboard_gift_card_note() {
	global $product;
	if ( $product && has_term( 'gift-cards', 'product_cat', $product->get_id() ) ) {
		echo '<p class="fb-small">Sent by email within one working day of payment. Redeemable online and in store, never expires.</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'fableboard_gift_card_note', 25 );
