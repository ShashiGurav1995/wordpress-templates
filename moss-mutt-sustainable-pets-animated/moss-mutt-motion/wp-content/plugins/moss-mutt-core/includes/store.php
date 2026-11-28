<?php
/**
 * Small storefront rules.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Once free shipping qualifies, don't offer (or pre-select) the paid flat rate. */
function mmc_hide_paid_when_free( $rates ) {
	$free = array_filter(
		$rates,
		function ( $rate ) {
			return 'free_shipping' === $rate->get_method_id();
		}
	);
	if ( ! $free ) {
		return $rates;
	}
	return array_filter(
		$rates,
		function ( $rate ) {
			return 'flat_rate' !== $rate->get_method_id();
		}
	);
}
add_filter( 'woocommerce_package_rates', 'mmc_hide_paid_when_free', 100 );

/** How far the cart is from free shipping (0 when it already qualifies). */
function mmc_free_shipping_gap() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0;
	}
	$min = (float) get_option( 'mmc_free_shipping_min', 55 );
	return max( 0, $min - (float) WC()->cart->get_displayed_subtotal() );
}

/** Free-shipping progress bar above the cart table and in the mini order review. */
function mmc_free_shipping_bar() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$min = (float) get_option( 'mmc_free_shipping_min', 55 );
	$gap = mmc_free_shipping_gap();
	$pct = $min > 0 ? min( 100, round( ( $min - $gap ) / $min * 100 ) ) : 100;
	echo '<div class="mm-ship-bar"><p>';
	if ( $gap > 0 ) {
		echo wp_kses_post( sprintf( 'You are %s away from free carbon-neutral shipping.', '<b>' . wc_price( $gap ) . '</b>' ) );
	} else {
		echo '<b>Your order ships free</b>, carbon-neutral and plastic-light.';
	}
	echo '</p><div class="mm-meter"><span style="width:' . (int) $pct . '%"></span></div></div>';
}
add_action( 'woocommerce_before_cart_table', 'mmc_free_shipping_bar' );
add_action( 'woocommerce_checkout_before_customer_details', 'mmc_free_shipping_bar' );

/** Empty cart: point people somewhere useful. */
function mmc_empty_cart_extras() {
	echo '<div class="mm-empty-cart"><p>Not sure where to start? Book a free 15-minute Eco Swap Session and we will help you pick.</p><a class="button" href="' . esc_url( mmc_page_url( 'eco-swap-session' ) ) . '">Book a free session</a></div>';
}
add_action( 'woocommerce_cart_is_empty', 'mmc_empty_cart_extras', 20 );
