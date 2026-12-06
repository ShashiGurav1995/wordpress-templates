<?php
/**
 * Checkout extras and repeat buying:
 * - an optional "appliance model number" field so staff can double-check fit;
 * - a one-off replacement reminder for consumables (filters, spools…);
 * - "Buy it again" on the My Account dashboard.
 *
 * Works with both the classic shortcode checkout and the Checkout block
 * (via WooCommerce's additional checkout fields API, WC 8.9+).
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Does the cart contain a consumable with a replacement interval?
 *
 * @return bool
 */
function fettlebox_core_cart_has_consumable() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( (int) get_post_meta( $item['product_id'], '_fb_replace_months', true ) > 0 ) {
			return true;
		}
	}
	return false;
}

/* Classic checkout ---------------------------------------------------- */

add_action(
	'woocommerce_after_order_notes',
	function ( $checkout ) {
		echo '<div class="fb-checkout-extra">';
		woocommerce_form_field(
			'fb_model',
			array(
				'type'        => 'text',
				'label'       => __( 'Appliance model number (optional)', 'fettlebox-core' ),
				'description' => __( 'We double-check every part against it before shipping.', 'fettlebox-core' ),
				'class'       => array( 'form-row-wide' ),
				'input_class' => array( 'fb-mono' ),
				'maxlength'   => 40,
			),
			$checkout->get_value( 'fb_model' ) ? $checkout->get_value( 'fb_model' ) : fettlebox_core_current_model()
		);
		if ( fettlebox_core_cart_has_consumable() ) {
			woocommerce_form_field(
				'fb_reminder',
				array(
					'type'  => 'checkbox',
					'label' => __( 'Email me once when it is time to replace the filter or consumable in this order.', 'fettlebox-core' ),
					'class' => array( 'form-row-wide' ),
				),
				$checkout->get_value( 'fb_reminder' )
			);
		}
		echo '</div>';
	}
);

add_action(
	'woocommerce_checkout_create_order',
	function ( $order, $data ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the checkout nonce.
		if ( ! empty( $_POST['fb_model'] ) ) {
			$order->update_meta_data( '_fb_model', substr( sanitize_text_field( wp_unslash( $_POST['fb_model'] ) ), 0, 40 ) );
		}
		if ( ! empty( $_POST['fb_reminder'] ) ) {
			$order->update_meta_data( '_fb_reminder', 'yes' );
		}
		// phpcs:enable
	},
	10,
	2
);

/* Checkout block ------------------------------------------------------ */

add_action(
	'woocommerce_init',
	function () {
		if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
			return;
		}
		woocommerce_register_additional_checkout_field(
			array(
				'id'         => 'fettlebox/model',
				'label'      => __( 'Appliance model number (optional)', 'fettlebox-core' ),
				'location'   => 'order',
				'type'       => 'text',
				'required'   => false,
				'attributes' => array(
					'autocomplete' => 'off',
					'maxLength'    => 40,
				),
			)
		);
		woocommerce_register_additional_checkout_field(
			array(
				'id'       => 'fettlebox/reminder',
				'label'    => __( 'Remind me once when filters or consumables in this order are due for replacement', 'fettlebox-core' ),
				'location' => 'order',
				'type'     => 'checkbox',
			)
		);
	}
);

/**
 * Normalise block-checkout values into the same meta the classic checkout uses.
 *
 * @param WC_Order $order Order.
 */
function fettlebox_core_normalise_block_fields( $order ) {
	$model = (string) $order->get_meta( '_wc_other/fettlebox/model' );
	if ( $model && ! $order->get_meta( '_fb_model' ) ) {
		$order->update_meta_data( '_fb_model', substr( sanitize_text_field( $model ), 0, 40 ) );
	}
	$rem = $order->get_meta( '_wc_other/fettlebox/reminder' );
	if ( $rem && '0' !== (string) $rem && ! $order->get_meta( '_fb_reminder' ) ) {
		$order->update_meta_data( '_fb_reminder', 'yes' );
	}
}
add_action( 'woocommerce_store_api_checkout_order_processed', function ( $order ) {
	fettlebox_core_normalise_block_fields( $order );
	$order->save_meta_data();
} );

/**
 * Show the model in the admin order screen.
 */
add_action(
	'woocommerce_admin_order_data_after_shipping_address',
	function ( $order ) {
		$m = fettlebox_core_order_model( $order );
		if ( $m ) {
			echo '<p><strong>' . esc_html__( 'Appliance model:', 'fettlebox-core' ) . '</strong> <code>' . esc_html( strtoupper( $m ) ) . '</code></p>';
		}
		if ( 'yes' === $order->get_meta( '_fb_reminder' ) ) {
			echo '<p>' . esc_html__( 'Customer asked for a replacement reminder.', 'fettlebox-core' ) . '</p>';
		}
	}
);

/* Reminders ----------------------------------------------------------- */

/**
 * Schedule reminders when an order completes.
 *
 * @param int $order_id Order ID.
 */
function fettlebox_core_schedule_reminders( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || 'yes' !== $order->get_meta( '_fb_reminder' ) || $order->get_meta( '_fb_reminders_scheduled' ) ) {
		return;
	}
	foreach ( $order->get_items() as $item ) {
		$pid    = $item->get_product_id();
		$months = (int) get_post_meta( $pid, '_fb_replace_months', true );
		if ( $months > 0 ) {
			wp_schedule_single_event( time() + $months * 30 * DAY_IN_SECONDS, 'fettlebox_core_send_reminder', array( (int) $order_id, (int) $pid ) );
		}
	}
	$order->update_meta_data( '_fb_reminders_scheduled', time() );
	$order->save_meta_data();
}
add_action( 'woocommerce_order_status_completed', 'fettlebox_core_schedule_reminders' );

/**
 * Send one reminder.
 *
 * @param int $order_id   Order.
 * @param int $product_id Product.
 */
function fettlebox_core_send_reminder( $order_id, $product_id ) {
	$order   = wc_get_order( $order_id );
	$product = wc_get_product( $product_id );
	if ( ! $order || ! $product || in_array( $order->get_status(), array( 'refunded', 'cancelled' ), true ) ) {
		return;
	}
	$reorder = add_query_arg( 'add-to-cart', $product->get_id(), wc_get_cart_url() );
	/* translators: 1: first name, 2: product name */
	$html  = '<p>' . esc_html( sprintf( __( 'Hi %1$s, it has been a while since you fitted your %2$s. The maker recommends replacing it about now to keep things running well.', 'fettlebox-core' ), $order->get_billing_first_name(), $product->get_name() ) ) . '</p>';
	$html .= '<p><a class="fb-btn" href="' . esc_url( $reorder ) . '">' . esc_html__( 'Reorder in one click', 'fettlebox-core' ) . '</a></p>';
	$html .= '<p><small>' . esc_html__( 'You asked for this reminder at checkout. It is the only one we will send for this order.', 'fettlebox-core' ) . '</small></p>';
	/* translators: %s: product */
	fettlebox_core_mail( $order->get_billing_email(), sprintf( __( 'Time to replace your %s', 'fettlebox-core' ), $product->get_name() ), __( 'Replacement reminder', 'fettlebox-core' ), $html );
}
add_action( 'fettlebox_core_send_reminder', 'fettlebox_core_send_reminder', 10, 2 );

/* Buy it again -------------------------------------------------------- */

add_action(
	'woocommerce_account_dashboard',
	function () {
		$orders = wc_get_orders(
			array(
				'customer_id' => get_current_user_id(),
				'limit'       => 10,
				'status'      => array( 'wc-processing', 'wc-shipped', 'wc-completed' ),
			)
		);
		$ids    = array();
		foreach ( $orders as $o ) {
			foreach ( $o->get_items() as $item ) {
				$ids[ $item->get_product_id() ] = true;
			}
		}
		$products = array_filter( array_map( 'wc_get_product', array_slice( array_keys( $ids ), 0, 6 ) ) );
		if ( ! $products ) {
			return;
		}
		echo '<section class="fb-again"><h2>' . esc_html__( 'Buy it again', 'fettlebox-core' ) . '</h2><ul class="fb-again__list">';
		foreach ( $products as $p ) {
			echo '<li><a href="' . esc_url( $p->get_permalink() ) . '">' . $p->get_image( 'woocommerce_gallery_thumbnail' ) . '<span>' . esc_html( $p->get_name() ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $p->is_purchasable() && $p->is_in_stock() && $p->is_type( 'simple' ) ) {
				echo '<a class="button add_to_cart_button ajax_add_to_cart" data-product_id="' . esc_attr( $p->get_id() ) . '" data-quantity="1" href="' . esc_url( $p->add_to_cart_url() ) . '" rel="nofollow">' . esc_html__( 'Add to cart', 'fettlebox-core' ) . '</a>';
			}
			echo '</li>';
		}
		echo '</ul></section>';
	}
);
