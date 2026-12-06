<?php
/**
 * Cart rules that back the Pricing page:
 * - Wardrobe savings: 5% off with 3+ different pieces, 10% with 5+ (filterable tiers).
 * - Hem tailoring: a per-item fee for lines that carry a tailoring choice.
 * - Gift wrap: optional reusable block-printed cloth wrap + gift note at checkout.
 * - Maker meter: how much of this cart goes straight to the artisans.
 * Amounts are calculated server-side, so they hold for any cart/checkout.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wardrobe tiers, highest count first.
 *
 * @return array min different pieces => percent off
 */
function weftmark_core_bundle_tiers() {
	$tiers = (array) apply_filters(
		'weftmark_wardrobe_tiers',
		array(
			5 => 10,
			3 => 5,
		)
	);
	krsort( $tiers, SORT_NUMERIC );
	return $tiers;
}

/**
 * Percent off for a number of different pieces.
 *
 * @param int $count Different eligible pieces.
 * @return float
 */
function weftmark_core_bundle_percent( $count ) {
	foreach ( weftmark_core_bundle_tiers() as $min => $pct ) {
		if ( (int) $count >= (int) $min ) {
			return (float) $pct;
		}
	}
	return 0.0;
}

/**
 * Does a product count towards wardrobe savings? Sale items and Circle memberships are excluded.
 *
 * @param WC_Product|null $product Product.
 * @return bool
 */
function weftmark_core_bundle_eligible( $product ) {
	$eligible = $product instanceof WC_Product
		&& ! $product->is_on_sale()
		&& 0 !== strpos( (string) $product->get_sku(), 'WM-PLAN-' );
	return (bool) apply_filters( 'weftmark_wardrobe_eligible', $eligible, $product );
}

/**
 * Wardrobe state for the current cart.
 *
 * @param WC_Cart|null $cart Cart.
 * @return array count, subtotal, pct, next_min, next_pct
 */
function weftmark_core_bundle_state( $cart = null ) {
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
		if ( ! weftmark_core_bundle_eligible( $product ) ) {
			continue;
		}
		// Two sizes of the same kurta are one design: count parents.
		$id                  = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$seen[ $id ]         = true;
		$state['subtotal'] += (float) $item['line_subtotal'];
	}
	$state['count'] = count( $seen );
	$state['pct']   = weftmark_core_bundle_percent( $state['count'] );
	foreach ( array_reverse( weftmark_core_bundle_tiers(), true ) as $min => $pct ) {
		if ( $state['count'] < $min && $pct > $state['pct'] ) {
			$state['next_min'] = (int) $min;
			$state['next_pct'] = (float) $pct;
			break;
		}
	}
	return $state;
}

/**
 * Gift wrap price (filterable).
 *
 * @return float
 */
function weftmark_core_giftwrap_fee() {
	return (float) apply_filters( 'weftmark_giftwrap_fee', 149 );
}

/**
 * Apply wardrobe savings, tailoring and gift-wrap fees.
 *
 * @param WC_Cart $cart Cart.
 */
function weftmark_core_cart_fees( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}
	$bundle = weftmark_core_bundle_state( $cart );
	if ( $bundle['pct'] > 0 && $bundle['subtotal'] > 0 ) {
		/* translators: %s: percent */
		$label = sprintf( __( 'Wardrobe savings (%s%%)', 'weftmark-core' ), number_format_i18n( $bundle['pct'] ) );
		$cart->add_fee( $label, -1 * round( $bundle['subtotal'] * $bundle['pct'] / 100, wc_get_price_decimals() ), false );
	}
	$tailored = 0;
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['wm_tailor'] ) ) {
			$tailored += (int) $item['quantity'];
		}
	}
	if ( $tailored && weftmark_core_tailor_fee() > 0 ) {
		/* translators: %d: number of tailored pieces */
		$label = sprintf( _n( 'Hem tailoring (%d piece)', 'Hem tailoring (%d pieces)', $tailored, 'weftmark-core' ), $tailored );
		$cart->add_fee( $label, $tailored * weftmark_core_tailor_fee(), true );
	}
	if ( WC()->session && 'yes' === WC()->session->get( 'wm_giftwrap' ) && weftmark_core_giftwrap_fee() > 0 ) {
		$cart->add_fee( __( 'Cloth gift wrap', 'weftmark-core' ), weftmark_core_giftwrap_fee(), true );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'weftmark_core_cart_fees' );

/**
 * Wardrobe progress above the cart table.
 */
function weftmark_core_bundle_notice() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$bundle = weftmark_core_bundle_state();
	if ( ! $bundle['pct'] && ! $bundle['next_min'] ) {
		return;
	}
	echo '<div class="wm-meter" role="status">';
	if ( $bundle['pct'] > 0 ) {
		/* translators: 1: number of pieces, 2: percent */
		echo '<strong>' . esc_html( sprintf( __( 'Wardrobe unlocked: %1$d different pieces, %2$s%% off.', 'weftmark-core' ), $bundle['count'], number_format_i18n( $bundle['pct'] ) ) ) . '</strong> ';
	}
	if ( $bundle['next_min'] ) {
		$more = $bundle['next_min'] - $bundle['count'];
		/* translators: 1: extra pieces, 2: percent */
		echo esc_html( sprintf( _n( 'Add %1$d more different piece for %2$s%% off.', 'Add %1$d more different pieces for %2$s%% off.', $more, 'weftmark-core' ), $more, number_format_i18n( $bundle['next_pct'] ) ) );
		$pct = min( 100, round( $bundle['count'] / $bundle['next_min'] * 100 ) );
		echo '<span class="wm-meter__bar" aria-hidden="true"><span style="width:' . esc_attr( $pct ) . '%"></span></span>';
	}
	echo '</div>';
}
add_action( 'woocommerce_before_cart_table', 'weftmark_core_bundle_notice', 5 );

/**
 * Rupees in the cart that go to the artisans.
 *
 * @return float
 */
function weftmark_core_cart_maker_total() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return 0.0;
	}
	$total = 0.0;
	foreach ( WC()->cart->get_cart() as $item ) {
		$parent = weftmark_core_parent( isset( $item['data'] ) ? $item['data'] : null );
		$share  = $parent ? (float) $parent->get_meta( '_wm_share' ) : 0;
		$total += (float) $item['line_total'] * $share / 100;
	}
	return round( $total );
}

/**
 * "₹X of this order goes to the makers" — cart and checkout.
 */
function weftmark_core_maker_meter() {
	$amount = weftmark_core_cart_maker_total();
	if ( $amount <= 0 ) {
		return;
	}
	/* translators: %s: amount */
	echo '<p class="wm-notice wm-notice--maker">' . wp_kses_post( sprintf( __( '<strong>%s</strong> of this order goes straight to the weavers, printers and embroiderers who made it.', 'weftmark-core' ), wc_price( $amount, array( 'decimals' => 0 ) ) ) ) . '</p>';
}
add_action( 'woocommerce_before_cart_totals', 'weftmark_core_maker_meter' );
add_action( 'woocommerce_review_order_before_payment', 'weftmark_core_maker_meter', 4 );

/**
 * Gift wrap + note fields (classic checkout, after the order notes).
 *
 * @param WC_Checkout $checkout Checkout.
 */
function weftmark_core_giftwrap_field( $checkout ) {
	$on = WC()->session && 'yes' === WC()->session->get( 'wm_giftwrap' );
	echo '<div class="wm-giftwrap" id="wm-giftwrap"><h3>' . esc_html__( 'Make it a gift', 'weftmark-core' ) . '</h3>';
	echo '<p class="form-row"><label class="checkbox"><input type="checkbox" class="input-checkbox" name="wm_giftwrap" id="wm_giftwrap" value="yes"' . checked( $on, true, false ) . '> ';
	/* translators: %s: price */
	echo wp_kses_post( sprintf( __( 'Wrap it in a reusable block-printed cloth (+%s) and leave out the prices', 'weftmark-core' ), wc_price( weftmark_core_giftwrap_fee(), array( 'decimals' => 0 ) ) ) ) . '</label></p>';
	woocommerce_form_field(
		'wm_giftnote',
		array(
			'type'              => 'textarea',
			'label'             => __( 'Gift note (optional, handwritten by our team)', 'weftmark-core' ),
			'maxlength'         => 240,
			'custom_attributes' => array( 'maxlength' => 240 ),
		),
		$checkout->get_value( 'wm_giftnote' )
	);
	echo '</div>';
}
add_action( 'woocommerce_after_order_notes', 'weftmark_core_giftwrap_field' );

/**
 * Remember the gift-wrap choice when the order review refreshes.
 *
 * @param string $post_data Serialized checkout form.
 */
function weftmark_core_giftwrap_session( $post_data ) {
	parse_str( (string) $post_data, $data );
	if ( WC()->session ) {
		WC()->session->set( 'wm_giftwrap', ! empty( $data['wm_giftwrap'] ) ? 'yes' : 'no' );
	}
}
add_action( 'woocommerce_checkout_update_order_review', 'weftmark_core_giftwrap_session' );

/**
 * Final submit: trust the posted checkbox over the session, then save wrap + note on the order.
 *
 * @param WC_Order $order Order.
 * @param array    $data  Posted data.
 */
function weftmark_core_giftwrap_order( $order, $data ) {
	// WooCommerce verifies the checkout nonce before this hook.
	// phpcs:disable WordPress.Security.NonceVerification
	$wrap = ! empty( $_POST['wm_giftwrap'] );
	$note = isset( $_POST['wm_giftnote'] ) ? sanitize_textarea_field( wp_unslash( $_POST['wm_giftnote'] ) ) : '';
	// phpcs:enable
	if ( $wrap ) {
		$order->update_meta_data( '_wm_giftwrap', 'yes' );
	}
	if ( '' !== $note ) {
		$order->update_meta_data( '_wm_giftnote', mb_substr( $note, 0, 240 ) );
	}
}
add_action( 'woocommerce_checkout_create_order', 'weftmark_core_giftwrap_order', 10, 2 );

/**
 * Clear the gift-wrap choice after an order so the next cart starts fresh.
 */
function weftmark_core_giftwrap_reset() {
	if ( WC()->session ) {
		WC()->session->set( 'wm_giftwrap', 'no' );
	}
}
add_action( 'woocommerce_thankyou', 'weftmark_core_giftwrap_reset' );

/**
 * Show gift details in the admin order screen.
 *
 * @param WC_Order $order Order.
 */
function weftmark_core_giftwrap_admin( $order ) {
	if ( 'yes' !== $order->get_meta( '_wm_giftwrap' ) && ! $order->get_meta( '_wm_giftnote' ) ) {
		return;
	}
	echo '<p class="form-field form-field-wide"><strong>' . esc_html__( 'Gift:', 'weftmark-core' ) . '</strong> ';
	echo 'yes' === $order->get_meta( '_wm_giftwrap' ) ? esc_html__( 'cloth wrap, no prices', 'weftmark-core' ) : esc_html__( 'note only', 'weftmark-core' );
	if ( $order->get_meta( '_wm_giftnote' ) ) {
		echo '<br><em>“' . esc_html( $order->get_meta( '_wm_giftnote' ) ) . '”</em>';
	}
	echo '</p>';
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'weftmark_core_giftwrap_admin' );
