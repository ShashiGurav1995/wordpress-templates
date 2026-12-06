<?php
/**
 * Cart rules that back the Pricing page:
 * - Build-a-kit savings: 5% off when the cart holds 3+ different tools, 10% at 5+ (filterable tiers).
 * - Engraving: a per-item fee for lines that carry engraving text.
 * - Sharp-edge notice: knives ship in a blade guard and need an adult to sign.
 * All amounts are calculated server-side, so they work with classic and block cart/checkout.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kit tiers, highest count first.
 *
 * @return array min different tools => percent off
 */
function panforge_core_bulk_tiers() {
	$tiers = (array) apply_filters(
		'panforge_kit_tiers',
		array(
			5 => 10,
			3 => 5,
		)
	);
	krsort( $tiers, SORT_NUMERIC );
	return $tiers;
}

/**
 * Percent off for a number of different tools.
 *
 * @param int $count Different eligible tools in the cart.
 * @return float
 */
function panforge_core_bulk_percent( $count ) {
	foreach ( panforge_core_bulk_tiers() as $min => $pct ) {
		if ( (int) $count >= (int) $min ) {
			return (float) $pct;
		}
	}
	return 0.0;
}

/**
 * Does a product count towards a kit? Sale items, gift cards and sharpening plans are excluded.
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function panforge_core_bulk_eligible( $product ) {
	$eligible = $product instanceof WC_Product
		&& ! $product->is_on_sale()
		&& 0 !== strpos( (string) $product->get_sku(), 'PF-PLAN-' );
	return (bool) apply_filters( 'panforge_kit_eligible', $eligible, $product );
}

/**
 * Kit state for the current cart: different eligible tools, subtotal of those lines, current and next tier.
 *
 * @param WC_Cart|null $cart Cart.
 * @return array count, subtotal, pct, next_min, next_pct
 */
function panforge_core_kit_state( $cart = null ) {
	$cart  = $cart ? $cart : ( function_exists( 'WC' ) ? WC()->cart : null );
	$state = array(
		'count'    => 0,
		'subtotal' => 0.0,
		'pct'      => 0.0,
		'next_min' => 0,
		'next_pct' => 0.0,
	);
	if ( ! $cart ) {
		return $state;
	}
	$seen = array();
	foreach ( $cart->get_cart() as $item ) {
		$product = isset( $item['data'] ) ? $item['data'] : null;
		if ( ! panforge_core_bulk_eligible( $product ) ) {
			continue;
		}
		$id                  = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$seen[ $id ]         = true;
		$state['subtotal'] += (float) $item['line_subtotal'];
	}
	$state['count'] = count( $seen );
	$state['pct']   = panforge_core_bulk_percent( $state['count'] );
	foreach ( array_reverse( panforge_core_bulk_tiers(), true ) as $min => $pct ) {
		if ( $state['count'] < $min && $pct > $state['pct'] ) {
			$state['next_min'] = (int) $min;
			$state['next_pct'] = (float) $pct;
			break;
		}
	}
	return $state;
}

/**
 * Apply kit savings and engraving fees.
 *
 * @param WC_Cart $cart Cart.
 */
function panforge_core_cart_fees( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	$kit = panforge_core_kit_state( $cart );
	if ( $kit['pct'] > 0 && $kit['subtotal'] > 0 ) {
		/* translators: %s: percent */
		$label = sprintf( __( 'Build-a-kit savings (%s%%)', 'panforge-core' ), number_format_i18n( $kit['pct'] ) );
		$cart->add_fee( $label, -1 * round( $kit['subtotal'] * $kit['pct'] / 100, wc_get_price_decimals() ), false );
	}
	$engraved = 0;
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['pf_engraving'] ) ) {
			$engraved += (int) $item['quantity'];
		}
	}
	if ( $engraved && panforge_core_engraving_fee() > 0 ) {
		/* translators: %d: number of engraved items */
		$label = sprintf( _n( 'Engraving (%d item)', 'Engraving (%d items)', $engraved, 'panforge-core' ), $engraved );
		$cart->add_fee( $label, $engraved * panforge_core_engraving_fee(), true );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'panforge_core_cart_fees' );

/**
 * Kit progress above the cart table: "Add 1 more different tool for 5% off".
 */
function panforge_core_kit_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$kit = panforge_core_kit_state();
	echo '<div class="pf-kit-meter" role="status">';
	if ( $kit['pct'] > 0 ) {
		/* translators: 1: number of tools, 2: percent */
		echo '<strong>' . esc_html( sprintf( __( 'Kit unlocked: %1$d different tools, %2$s%% off.', 'panforge-core' ), $kit['count'], number_format_i18n( $kit['pct'] ) ) ) . '</strong> ';
	}
	if ( $kit['next_min'] ) {
		$more = $kit['next_min'] - $kit['count'];
		/* translators: 1: extra tools, 2: percent */
		echo esc_html( sprintf( _n( 'Add %1$d more different tool for %2$s%% off your kit.', 'Add %1$d more different tools for %2$s%% off your kit.', $more, 'panforge-core' ), $more, number_format_i18n( $kit['next_pct'] ) ) );
		$pct = $kit['next_min'] ? min( 100, round( $kit['count'] / $kit['next_min'] * 100 ) ) : 100;
		echo '<span class="pf-kit-meter__bar" aria-hidden="true"><span style="width:' . esc_attr( $pct ) . '%"></span></span>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_cart_table', 'panforge_core_kit_notice', 5 );

/**
 * Notice in cart/checkout when sharp-edged tools are in the order.
 */
function panforge_core_blade_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( panforge_core_is_blade( isset( $item['data'] ) ? $item['data'] : null ) ) {
			echo '<p class="pf-notice pf-notice--edge">' . esc_html__( 'Your order includes a knife or other sharp-edged tool. It ships in a blade guard inside plain packaging, and the courier will ask an adult (18+) to sign for it.', 'panforge-core' ) . '</p>';
			return;
		}
	}
}
add_action( 'woocommerce_before_cart_table', 'panforge_core_blade_notice' );
add_action( 'woocommerce_review_order_before_payment', 'panforge_core_blade_notice', 5 );
