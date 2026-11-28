<?php
/**
 * Cart rules that back the Pricing page:
 * - Baker's bulk pricing: 5% off 3+ of the same item, 10% off 6+ (filterable tiers).
 * - Summer cold pack: a small fee when heat-sensitive items ship in warm months.
 * Both are calculated server-side, so they work with classic and block cart/checkout.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bulk tiers, highest quantity first.
 *
 * @return array min quantity => percent off
 */
function crumbwright_core_bulk_tiers() {
	$tiers = (array) apply_filters(
		'crumbwright_bulk_tiers',
		array(
			6 => 10,
			3 => 5,
		)
	);
	krsort( $tiers, SORT_NUMERIC );
	return $tiers;
}

/**
 * Percent off for a quantity.
 *
 * @param int $qty Quantity.
 * @return float
 */
function crumbwright_core_bulk_percent( $qty ) {
	foreach ( crumbwright_core_bulk_tiers() as $min => $pct ) {
		if ( (int) $qty >= (int) $min ) {
			return (float) $pct;
		}
	}
	return 0.0;
}

/**
 * Does a product qualify for bulk pricing? Sale items and Pantry Box plans are excluded.
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function crumbwright_core_bulk_eligible( $product ) {
	$eligible = $product instanceof WC_Product
		&& ! $product->is_on_sale()
		&& 0 !== strpos( (string) $product->get_sku(), 'CW-PLAN-' );
	return (bool) apply_filters( 'crumbwright_bulk_eligible', $eligible, $product );
}

/**
 * Cold-pack fee amount.
 *
 * @return float
 */
function crumbwright_core_cold_pack_fee() {
	return (float) apply_filters( 'crumbwright_cold_pack_fee', 3.95 );
}

/**
 * Apply bulk savings and the cold-pack fee.
 *
 * @param WC_Cart $cart Cart.
 */
function crumbwright_core_cart_fees( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	$savings = 0.0;
	$heat    = false;
	foreach ( $cart->get_cart() as $item ) {
		$product = isset( $item['data'] ) ? $item['data'] : null;
		if ( ! $product instanceof WC_Product ) {
			continue;
		}
		$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
		if ( $parent && 'yes' === $parent->get_meta( '_cw_heat' ) ) {
			$heat = true;
		}
		if ( ! crumbwright_core_bulk_eligible( $product ) ) {
			continue;
		}
		$pct = crumbwright_core_bulk_percent( $item['quantity'] );
		if ( $pct > 0 ) {
			$savings += (float) $item['line_subtotal'] * $pct / 100;
		}
	}
	if ( $savings > 0 ) {
		$cart->add_fee( __( 'Baker’s bulk savings', 'crumbwright-core' ), -1 * round( $savings, wc_get_price_decimals() ), false );
	}
	if ( $heat && crumbwright_core_is_warm_season() && crumbwright_core_cold_pack_fee() > 0 ) {
		$cart->add_fee( __( 'Summer cold pack (keeps chocolate in temper)', 'crumbwright-core' ), crumbwright_core_cold_pack_fee(), false );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'crumbwright_core_cart_fees' );

/**
 * Once free shipping is unlocked, drop the paid flat rate so the free option
 * is selected automatically (kitchen-door pickup stays available).
 *
 * @param array $rates Package rates.
 * @return array
 */
function crumbwright_core_prefer_free_shipping( $rates ) {
	$has_free = false;
	foreach ( $rates as $rate ) {
		if ( 'free_shipping' === $rate->get_method_id() ) {
			$has_free = true;
			break;
		}
	}
	if ( $has_free ) {
		foreach ( $rates as $key => $rate ) {
			if ( 'flat_rate' === $rate->get_method_id() ) {
				unset( $rates[ $key ] );
			}
		}
	}
	return $rates;
}
add_filter( 'woocommerce_package_rates', 'crumbwright_core_prefer_free_shipping', 100 );

/**
 * Cart-line hint: "Add 1 more for 5% off".
 *
 * @param string $name      Item name HTML.
 * @param array  $cart_item Cart item.
 * @return string
 */
function crumbwright_core_cart_item_hint( $name, $cart_item ) {
	if ( ! is_cart() || empty( $cart_item['data'] ) || ! crumbwright_core_bulk_eligible( $cart_item['data'] ) ) {
		return $name;
	}
	$qty     = (int) $cart_item['quantity'];
	$current = crumbwright_core_bulk_percent( $qty );
	$next    = null;
	foreach ( array_reverse( crumbwright_core_bulk_tiers(), true ) as $min => $pct ) {
		if ( $qty < $min && $pct > $current ) {
			$next = array( $min, $pct );
			break;
		}
	}
	if ( $current > 0 ) {
		/* translators: %s: percent */
		$name .= '<span class="cw-line-hint is-on">' . esc_html( sprintf( __( 'Bulk price: %s%% off applied', 'crumbwright-core' ), number_format_i18n( $current ) ) ) . '</span>';
	}
	if ( $next ) {
		/* translators: 1: extra quantity, 2: percent */
		$name .= '<span class="cw-line-hint">' . esc_html( sprintf( _n( 'Add %1$d more for %2$s%% off', 'Add %1$d more for %2$s%% off', $next[0] - $qty, 'crumbwright-core' ), $next[0] - $qty, number_format_i18n( $next[1] ) ) ) . '</span>';
	}
	return $name;
}
add_filter( 'woocommerce_cart_item_name', 'crumbwright_core_cart_item_hint', 20, 2 );

/**
 * Notice in cart/checkout when a cold pack applies.
 */
function crumbwright_core_cold_pack_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || ! crumbwright_core_is_warm_season() ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		$product = isset( $item['data'] ) ? $item['data'] : null;
		$parent  = ( $product && $product->get_parent_id() ) ? wc_get_product( $product->get_parent_id() ) : $product;
		if ( $parent && 'yes' === $parent->get_meta( '_cw_heat' ) ) {
			echo '<p class="cw-notice cw-notice--cool">❄ ' . esc_html__( 'Your order has chocolate or other heat-sensitive ingredients. We’ll pack them with a compostable cold pack and ship early in the week so nothing sits in a warm depot over the weekend.', 'crumbwright-core' ) . '</p>';
			return;
		}
	}
}
add_action( 'woocommerce_before_cart_table', 'crumbwright_core_cold_pack_notice' );
add_action( 'woocommerce_review_order_before_payment', 'crumbwright_core_cold_pack_notice', 5 );
