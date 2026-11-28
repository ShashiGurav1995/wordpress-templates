<?php
/**
 * Storefront behaviour: free-shipping progress and paid-rate hiding.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_free_ship_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) return;
	$min   = (float) mmc_setting( 'free_ship_min' );
	$total = (float) WC()->cart->get_displayed_subtotal() - (float) WC()->cart->get_discount_total();
	$left  = $min - $total;
	$pct   = $min > 0 ? min( 100, max( 0, $total / $min * 100 ) ) : 100;
	echo '<div class="mm-freeship" role="status"><p>';
	if ( $left > 0 ) {
		/* translators: %s: amount left */
		printf( esc_html__( 'You’re %s away from free carbon-neutral shipping.', 'moss-mutt-core' ), wp_kses_post( wc_price( $left ) ) );
	} else {
		esc_html_e( 'Nice — your order ships free and carbon-neutral.', 'moss-mutt-core' );
	}
	echo '</p><span class="mm-freeship-bar"><i style="width:' . esc_attr( round( $pct ) ) . '%"></i></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'mmc_free_ship_notice' );
add_action( 'woocommerce_before_checkout_form', 'mmc_free_ship_notice', 5 );

// When free shipping qualifies, hide paid rates (keep local pickup).
add_filter( 'woocommerce_package_rates', function ( $rates ) {
	$free = array_filter( $rates, function ( $r ) { return 'free_shipping' === $r->get_method_id(); } );
	if ( ! $free ) return $rates;
	return array_filter( $rates, function ( $r ) { return 'flat_rate' !== $r->get_method_id(); } );
}, 100 );
