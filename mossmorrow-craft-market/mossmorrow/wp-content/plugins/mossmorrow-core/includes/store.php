<?php
/**
 * Store behaviour: free-shipping progress, hiding paid rates once free
 * shipping qualifies, and a gentle gift note field at checkout.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Free-shipping threshold read from the US zone's free_shipping method. */
function mossmorrow_free_shipping_min() {
	$cached = wp_cache_get( 'mm_free_min', 'mossmorrow' );
	if ( false !== $cached ) {
		return (float) $cached;
	}
	$min = 0;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
			foreach ( $zone['shipping_methods'] as $method ) {
				if ( 'free_shipping' === $method->id && 'yes' === $method->enabled && in_array( $method->requires, array( 'min_amount', 'either' ), true ) ) {
					$min = (float) $method->min_amount;
					break 2;
				}
			}
		}
	}
	wp_cache_set( 'mm_free_min', $min, 'mossmorrow' );
	return $min;
}

function mossmorrow_free_shipping_bar() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$min = mossmorrow_free_shipping_min();
	if ( $min <= 0 ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = $min - $subtotal;
	$pct      = min( 100, round( $subtotal / $min * 100 ) );
	$text     = $left > 0 ? sprintf( 'You’re %s away from free US shipping.', wp_strip_all_tags( wc_price( $left ) ) ) : 'Your order ships free — thank you for supporting local makers.';
	echo '<div class="mm-ship-bar"><p>' . esc_html( $text ) . '</p><span><i style="width:' . (int) $pct . '%"></i></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'mossmorrow_free_shipping_bar' );
add_action( 'woocommerce_before_checkout_form', 'mossmorrow_free_shipping_bar', 5 );

/** When free shipping is available, don't also offer (or pre-select) paid flat rates. */
function mossmorrow_hide_paid_when_free( $rates ) {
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
add_filter( 'woocommerce_package_rates', 'mossmorrow_hide_paid_when_free', 100 );

/** Gift note at checkout, saved on the order and shown to the store team. */
function mossmorrow_gift_note_field( $fields ) {
	$fields['order']['mm_gift_note'] = array(
		'type'        => 'textarea',
		'label'       => 'Gift note (optional)',
		'placeholder' => 'We’ll handwrite it on a card made by one of our paper makers.',
		'required'    => false,
		'class'       => array( 'form-row-wide' ),
		'priority'    => 20,
	);
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'mossmorrow_gift_note_field' );

function mossmorrow_gift_note_save( $order ) {
	$note = isset( $_POST['mm_gift_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mm_gift_note'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $note ) {
		$order->update_meta_data( '_mm_gift_note', $note );
		$order->save();
	}
}
add_action( 'woocommerce_checkout_order_created', 'mossmorrow_gift_note_save' );

function mossmorrow_gift_note_admin( $order ) {
	$note = $order->get_meta( '_mm_gift_note' );
	if ( $note ) {
		echo '<p><strong>Gift note:</strong><br>' . nl2br( esc_html( $note ) ) . '</p>';
	}
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'mossmorrow_gift_note_admin' );

function mossmorrow_gift_note_email( $order, $sent_to_admin ) {
	$note = $order->get_meta( '_mm_gift_note' );
	if ( $note ) {
		echo '<p><strong>Gift note:</strong> ' . esc_html( $note ) . '</p>';
	}
}
add_action( 'woocommerce_email_after_order_table', 'mossmorrow_gift_note_email', 10, 2 );

/* ---------- Gift cards ---------- */

/**
 * When an order containing the gift card product is paid (processing or
 * completed), create one fixed-amount coupon per card and email the codes.
 */
function mossmorrow_issue_gift_cards( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_mm_gift_codes' ) ) {
		return;
	}
	$codes = array();
	foreach ( $order->get_items() as $item ) {
		$product_id = $item->get_product_id();
		if ( 'yes' !== get_post_meta( $product_id, '_mm_gift_card', true ) ) {
			continue;
		}
		$amount = (float) $order->get_item_subtotal( $item, false, false );
		for ( $i = 0; $i < $item->get_quantity(); $i++ ) {
			do {
				$code = 'GIFT-' . strtoupper( wp_generate_password( 4, false ) ) . '-' . strtoupper( wp_generate_password( 4, false ) );
			} while ( wc_get_coupon_id_by_code( $code ) );
			$coupon = new WC_Coupon();
			$coupon->set_code( $code );
			$coupon->set_discount_type( 'fixed_cart' );
			$coupon->set_amount( $amount );
			$coupon->set_usage_limit( 1 );
			$coupon->set_description( 'Gift card from order #' . $order->get_order_number() );
			$coupon->save();
			$codes[] = array( 'code' => $code, 'amount' => $amount );
		}
	}
	if ( ! $codes ) {
		return;
	}
	$order->update_meta_data( '_mm_gift_codes', $codes );
	$order->add_order_note( 'Gift card codes issued: ' . implode( ', ', wp_list_pluck( $codes, 'code' ) ) );
	$order->save();
	$list = '';
	foreach ( $codes as $c ) {
		$list .= '<p style="font-size:20px;letter-spacing:.06em"><strong>' . esc_html( $c['code'] ) . '</strong> — ' . wp_strip_all_tags( wc_price( $c['amount'] ) ) . '</p>';
	}
	mossmorrow_mail( $order->get_billing_email(), 'Your Mossmorrow gift card', 'Your gift card is ready', '<p>Thank you for your order #' . esc_html( $order->get_order_number() ) . '. Here is your gift card code — forward this email or write it in a card:</p>' . $list . '<p>Codes work on anything at ' . esc_html( home_url( '/' ) ) . ' and never expire.</p>' );
}
add_action( 'woocommerce_order_status_processing', 'mossmorrow_issue_gift_cards' );
add_action( 'woocommerce_order_status_completed', 'mossmorrow_issue_gift_cards' );

/** Show issued gift card codes on the order screen and the customer's order view. */
function mossmorrow_show_gift_codes( $order ) {
	$codes = $order->get_meta( '_mm_gift_codes' );
	if ( $codes ) {
		echo '<section class="mm-gift-codes"><h2>Gift card codes</h2><ul>';
		foreach ( $codes as $c ) {
			echo '<li><code>' . esc_html( $c['code'] ) . '</code> — ' . wp_kses_post( wc_price( $c['amount'] ) ) . '</li>';
		}
		echo '</ul></section>';
	}
}
add_action( 'woocommerce_order_details_after_order_table', 'mossmorrow_show_gift_codes' );
add_action( 'woocommerce_admin_order_data_after_billing_address', 'mossmorrow_show_gift_codes' );
