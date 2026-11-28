<?php
/**
 * Storefront rules that run on every request.
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Once free shipping qualifies, hide the paid flat rate so it is not pre-selected.
 * Local pickup stays available.
 */
add_filter( 'woocommerce_package_rates', 'lucent_core_hide_paid_when_free', 100 );
function lucent_core_hide_paid_when_free( $rates ) {
	$has_free = false;
	foreach ( $rates as $rate ) {
		if ( 'free_shipping' === $rate->method_id ) {
			$has_free = true;
			break;
		}
	}
	if ( ! $has_free ) {
		return $rates;
	}
	foreach ( $rates as $id => $rate ) {
		if ( 'flat_rate' === $rate->method_id ) {
			unset( $rates[ $id ] );
		}
	}
	return $rates;
}

/**
 * Free-shipping progress note on the classic cart (threshold from the zone settings).
 */
function lucent_core_free_shipping_min() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return 0;
	}
	foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
		foreach ( $zone['shipping_methods'] as $method ) {
			if ( 'free_shipping' === $method->id && 'yes' === $method->enabled ) {
				return (float) $method->get_option( 'min_amount', 0 );
			}
		}
	}
	return 0;
}

add_action( 'woocommerce_before_cart_table', 'lucent_core_free_shipping_bar' );
add_action( 'woocommerce_review_order_before_payment', 'lucent_core_free_shipping_bar' );
function lucent_core_free_shipping_bar() {
	if ( ! WC()->cart ) {
		return;
	}
	$min = lucent_core_free_shipping_min();
	if ( $min <= 0 ) {
		return;
	}
	$total = (float) WC()->cart->get_displayed_subtotal();
	$pct   = min( 100, round( $total / $min * 100 ) );
	echo '<div class="lucent-freeship"><div class="lucent-freeship__text">';
	if ( $total >= $min ) {
		esc_html_e( 'Your order ships free.', 'lucent-core' );
	} else {
		/* translators: %s: amount */
		echo esc_html( sprintf( __( 'You are %s away from free shipping.', 'lucent-core' ), lucent_core_money( $min - $total ) ) );
	}
	echo '</div><div class="lucent-freeship__track"><span style="width:' . esc_attr( $pct ) . '%"></span></div></div>';
}

/**
 * Newsletter opt-in on the classic checkout.
 */
add_action( 'woocommerce_review_order_before_submit', 'lucent_core_checkout_optin' );
function lucent_core_checkout_optin() {
	echo '<p class="form-row lucent-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="lucent_letter" value="1"> <span>' . esc_html__( 'Send me the Lucent letter: one email a month with new kits and workshop dates.', 'lucent-core' ) . '</span></label></p>';
}

add_action( 'woocommerce_checkout_order_processed', 'lucent_core_checkout_subscribe', 10, 3 );
function lucent_core_checkout_subscribe( $order_id, $posted, $order ) {
	if ( empty( $_POST['lucent_letter'] ) || ! $order ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$email = $order->get_billing_email();
	if ( is_email( $email ) ) {
		lucent_core_subscribe( $email, 'checkout', trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ) );
		$order->add_order_note( __( 'Customer joined the Lucent letter at checkout.', 'lucent-core' ) );
	}
}

/**
 * Gift cards are virtual; mention delivery on the product page.
 */
add_action( 'woocommerce_single_product_summary', 'lucent_core_gift_card_note', 25 );
function lucent_core_gift_card_note() {
	global $product;
	if ( $product && has_term( 'gift-cards', 'product_cat', $product->get_id() ) ) {
		echo '<p class="lucent-small lucent-giftnote">' . esc_html__( 'Delivered by email with a printable card as soon as your order is confirmed. Redeemable on kits and workshops, never expires.', 'lucent-core' ) . '</p>';
	}
}

/**
 * Skill level + time shown under the add-to-cart button, from product meta.
 */
add_action( 'woocommerce_single_product_summary', 'lucent_core_kit_facts', 35 );
function lucent_core_kit_facts() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$level = $product->get_meta( '_lucent_level' );
	$time  = $product->get_meta( '_lucent_time' );
	$box   = $product->get_meta( '_lucent_inside' );
	if ( ! $level && ! $time && ! $box ) {
		return;
	}
	echo '<dl class="lucent-kit-facts">';
	if ( $level ) {
		echo '<div><dt>' . esc_html__( 'Level', 'lucent-core' ) . '</dt><dd>' . esc_html( $level ) . '</dd></div>';
	}
	if ( $time ) {
		echo '<div><dt>' . esc_html__( 'Making time', 'lucent-core' ) . '</dt><dd>' . esc_html( $time ) . '</dd></div>';
	}
	if ( $box ) {
		echo '<div class="lucent-kit-facts__wide"><dt>' . esc_html__( 'In the box', 'lucent-core' ) . '</dt><dd>' . esc_html( $box ) . '</dd></div>';
	}
	echo '</dl>';
}

/**
 * Store-wide review summary for the home page (average + latest reviews).
 *
 * @return array{average:float,count:int,latest:WP_Comment[]}
 */
function lucent_core_review_summary( $latest = 2 ) {
	$cached = get_transient( 'lucent_review_summary_' . $latest );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	global $wpdb;
	$row = $wpdb->get_row( "SELECT COUNT(*) AS n, AVG(CAST(m.meta_value AS DECIMAL(3,2))) AS avg FROM {$wpdb->comments} c JOIN {$wpdb->commentmeta} m ON m.comment_id = c.comment_ID AND m.meta_key = 'rating' JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID AND p.post_type = 'product' AND p.post_status = 'publish' WHERE c.comment_approved = '1' AND c.comment_type = 'review'" );
	$ids = get_comments(
		array(
			'type'       => 'review',
			'status'     => 'approve',
			'post_type'  => 'product',
			'number'     => $latest,
			'fields'     => 'ids',
			'meta_query' => array( array( 'key' => 'rating', 'value' => 5, 'compare' => '>=', 'type' => 'NUMERIC' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$out = array(
		'average' => $row ? round( (float) $row->avg, 1 ) : 0,
		'count'   => $row ? (int) $row->n : 0,
		'latest'  => array_map( 'intval', $ids ),
	);
	set_transient( 'lucent_review_summary_' . $latest, $out, HOUR_IN_SECONDS );
	return $out;
}

add_action( 'comment_post', 'lucent_core_flush_review_summary' );
add_action( 'wp_set_comment_status', 'lucent_core_flush_review_summary' );
function lucent_core_flush_review_summary() {
	delete_transient( 'lucent_review_summary_2' );
}
