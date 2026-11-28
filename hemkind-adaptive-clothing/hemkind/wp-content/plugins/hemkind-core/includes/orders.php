<?php
/**
 * Order status & tracking: "Shipped" status, carrier tracking fields, customer-facing tracking,
 * and an "Order for" checkout field (classic + block checkout).
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------------
 * "Shipped" order status
 * --------------------------------------------------------------------- */

/**
 * Register the post status.
 */
function hemkind_core_register_shipped_status() {
	register_post_status(
		'wc-shipped',
		array(
			'label'                     => _x( 'Shipped', 'Order status', 'hemkind-core' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: count */
			'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'hemkind-core' ),
		)
	);
}
add_action( 'init', 'hemkind_core_register_shipped_status' );

/**
 * Insert "Shipped" after "Processing".
 *
 * @param array $statuses Statuses.
 * @return array
 */
function hemkind_core_order_statuses( $statuses ) {
	$out = array();
	foreach ( $statuses as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'wc-processing' === $key ) {
			$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'hemkind-core' );
		}
	}
	return $out;
}
add_filter( 'wc_order_statuses', 'hemkind_core_order_statuses' );

/**
 * Treat shipped orders as paid (downloads, reports, "order again").
 *
 * @param array $statuses Statuses (without wc- prefix).
 * @return array
 */
function hemkind_core_paid_statuses( $statuses ) {
	$statuses[] = 'shipped';
	return array_unique( $statuses );
}
add_filter( 'woocommerce_order_is_paid_statuses', 'hemkind_core_paid_statuses' );
add_filter( 'woocommerce_reports_order_statuses', 'hemkind_core_paid_statuses' );
add_filter( 'woocommerce_valid_order_statuses_for_order_again', 'hemkind_core_paid_statuses' );

/**
 * Bulk action "Change status to shipped" on both legacy and HPOS order screens.
 *
 * @param array $actions Actions.
 * @return array
 */
function hemkind_core_bulk_ship( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'hemkind-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'hemkind_core_bulk_ship', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'hemkind_core_bulk_ship', 20 );

/* ------------------------------------------------------------------------
 * Tracking
 * --------------------------------------------------------------------- */

/**
 * Carriers and tracking URL patterns.
 *
 * @return array key => [label, url pattern]
 */
function hemkind_core_carriers() {
	return apply_filters(
		'hemkind_carriers',
		array(
			'usps'        => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'         => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex'       => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'         => array( 'DHL Express', 'https://www.dhl.com/global-en/home/tracking/tracking-express.html?submit=1&tracking-id=%s' ),
			'royal-mail'  => array( 'Royal Mail', 'https://www.royalmail.com/track-your-item#/tracking-results/%s' ),
			'canada-post' => array( 'Canada Post', 'https://www.canadapost-postescanada.ca/track-reperage/en#/search?searchFor=%s' ),
			'auspost'     => array( 'Australia Post', 'https://auspost.com.au/mypost/track/details/%s' ),
			'other'       => array( __( 'Other carrier', 'hemkind-core' ), '' ),
		)
	);
}

/**
 * Tracking data for an order.
 *
 * @param WC_Order $order Order.
 * @return array|null carrier, number, url
 */
function hemkind_core_get_tracking( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return null;
	}
	$number = $order->get_meta( '_hk_tracking_number' );
	if ( ! $number ) {
		return null;
	}
	$key      = $order->get_meta( '_hk_carrier' );
	$carriers = hemkind_core_carriers();
	$label    = isset( $carriers[ $key ] ) ? $carriers[ $key ][0] : __( 'Carrier', 'hemkind-core' );
	$url      = $order->get_meta( '_hk_tracking_url' );
	if ( ! $url && isset( $carriers[ $key ] ) && $carriers[ $key ][1] ) {
		$url = sprintf( $carriers[ $key ][1], rawurlencode( $number ) );
	}
	return array(
		'carrier' => $label,
		'number'  => $number,
		'url'     => $url,
	);
}

/**
 * Tracking fields in the order edit screen (works with HPOS and legacy storage).
 *
 * @param WC_Order $order Order.
 */
function hemkind_core_admin_tracking_fields( $order ) {
	$carrier = $order->get_meta( '_hk_carrier' );
	echo '<div class="hk-admin-tracking" style="clear:both;padding-top:12px"><h3>' . esc_html__( 'Shipment tracking', 'hemkind-core' ) . '</h3>';
	wp_nonce_field( 'hk_tracking', 'hk_tracking_nonce' );
	echo '<p class="form-field form-field-wide"><label for="hk_carrier">' . esc_html__( 'Carrier', 'hemkind-core' ) . '</label><select id="hk_carrier" name="hk_carrier" style="width:100%"><option value="">—</option>';
	foreach ( hemkind_core_carriers() as $key => $c ) {
		echo '<option value="' . esc_attr( $key ) . '" ' . selected( $carrier, $key, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p class="form-field form-field-wide"><label for="hk_tracking_number">' . esc_html__( 'Tracking number', 'hemkind-core' ) . '</label><input type="text" id="hk_tracking_number" name="hk_tracking_number" value="' . esc_attr( $order->get_meta( '_hk_tracking_number' ) ) . '" style="width:100%"></p>';
	echo '<p class="form-field form-field-wide"><label for="hk_tracking_url">' . esc_html__( 'Custom tracking URL (optional)', 'hemkind-core' ) . '</label><input type="url" id="hk_tracking_url" name="hk_tracking_url" value="' . esc_attr( $order->get_meta( '_hk_tracking_url' ) ) . '" style="width:100%"></p>';
	echo '<p class="description">' . esc_html__( 'Save tracking, then set the status to “Shipped” to email the customer their tracking link.', 'hemkind-core' ) . '</p></div>';
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'hemkind_core_admin_tracking_fields' );

/**
 * Save tracking fields.
 *
 * @param int $order_id Order ID.
 */
function hemkind_core_save_tracking( $order_id ) {
	if ( ! isset( $_POST['hk_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_tracking_nonce'] ) ), 'hk_tracking' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$carrier = isset( $_POST['hk_carrier'] ) ? sanitize_key( wp_unslash( $_POST['hk_carrier'] ) ) : '';
	$order->update_meta_data( '_hk_carrier', array_key_exists( $carrier, hemkind_core_carriers() ) ? $carrier : '' );
	$order->update_meta_data( '_hk_tracking_number', isset( $_POST['hk_tracking_number'] ) ? sanitize_text_field( wp_unslash( $_POST['hk_tracking_number'] ) ) : '' );
	$order->update_meta_data( '_hk_tracking_url', isset( $_POST['hk_tracking_url'] ) ? esc_url_raw( wp_unslash( $_POST['hk_tracking_url'] ) ) : '' );
	$order->save();
}
add_action( 'woocommerce_process_shop_order_meta', 'hemkind_core_save_tracking', 5 );

/**
 * Show tracking on My Account → View order, order-received and order-tracking pages.
 *
 * @param WC_Order $order Order.
 */
function hemkind_core_customer_tracking( $order ) {
	$tracking = hemkind_core_get_tracking( $order );
	if ( ! $tracking ) {
		return;
	}
	echo '<section class="hk-tracking"><h2>' . esc_html__( 'Tracking', 'hemkind-core' ) . '</h2><p>';
	/* translators: 1: carrier, 2: number */
	echo esc_html( sprintf( __( '%1$s tracking number: %2$s', 'hemkind-core' ), $tracking['carrier'], $tracking['number'] ) );
	echo '</p>';
	if ( $tracking['url'] ) {
		echo '<p><a class="button" href="' . esc_url( $tracking['url'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'Track your parcel', 'hemkind-core' ) . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'hemkind-core' ) . '</span></a></p>';
	}
	echo '</section>';
}
add_action( 'woocommerce_order_details_after_order_table', 'hemkind_core_customer_tracking' );

/* ------------------------------------------------------------------------
 * "Who is this order for?" checkout field
 * --------------------------------------------------------------------- */

/**
 * Options.
 *
 * @return array
 */
function hemkind_core_order_for_options() {
	return array(
		'self'    => __( 'Me', 'hemkind-core' ),
		'someone' => __( 'Someone I care for', 'hemkind-core' ),
		'gift'    => __( 'A gift', 'hemkind-core' ),
		'client'  => __( 'A client / patient', 'hemkind-core' ),
	);
}

/**
 * Block checkout (WooCommerce 8.9+): register an additional order field.
 */
function hemkind_core_register_block_field() {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	$options = array();
	foreach ( hemkind_core_order_for_options() as $value => $label ) {
		$options[] = array(
			'value' => $value,
			'label' => $label,
		);
	}
	woocommerce_register_additional_checkout_field(
		array(
			'id'       => 'hemkind/order-for',
			'label'    => __( 'Who is this order for?', 'hemkind-core' ),
			'location' => 'order',
			'type'     => 'select',
			'required' => false,
			'options'  => $options,
		)
	);
}
add_action( 'woocommerce_init', 'hemkind_core_register_block_field' );

/**
 * Classic checkout field.
 *
 * @param WC_Checkout $checkout Checkout.
 */
function hemkind_core_classic_field( $checkout ) {
	woocommerce_form_field(
		'hk_order_for',
		array(
			'type'    => 'select',
			'label'   => __( 'Who is this order for?', 'hemkind-core' ),
			'class'   => array( 'form-row-wide' ),
			'options' => hemkind_core_order_for_options(),
		),
		$checkout->get_value( 'hk_order_for' )
	);
}
add_action( 'woocommerce_after_order_notes', 'hemkind_core_classic_field' );

/**
 * Save classic field.
 *
 * @param WC_Order $order Order.
 */
function hemkind_core_save_classic_field( $order ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checkout nonce verified by WooCommerce.
	$value = isset( $_POST['hk_order_for'] ) ? sanitize_key( wp_unslash( $_POST['hk_order_for'] ) ) : '';
	if ( array_key_exists( $value, hemkind_core_order_for_options() ) ) {
		$order->update_meta_data( '_hk_order_for', $value );
	}
}
add_action( 'woocommerce_checkout_create_order', 'hemkind_core_save_classic_field' );

/**
 * "Order for" label for an order (classic or block field).
 *
 * @param WC_Order $order Order.
 * @return string
 */
function hemkind_core_order_for_label( $order ) {
	$value = $order->get_meta( '_hk_order_for' );
	if ( ! $value ) {
		$value = $order->get_meta( '_wc_other/hemkind/order-for' );
	}
	$options = hemkind_core_order_for_options();
	return isset( $options[ $value ] ) ? $options[ $value ] : '';
}

/**
 * Show the classic field value in admin (block fields render automatically).
 *
 * @param WC_Order $order Order.
 */
function hemkind_core_admin_order_for( $order ) {
	$label = $order->get_meta( '_hk_order_for' ) ? hemkind_core_order_for_label( $order ) : '';
	if ( $label ) {
		echo '<p><strong>' . esc_html__( 'Order for:', 'hemkind-core' ) . '</strong> ' . esc_html( $label ) . '</p>';
	}
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'hemkind_core_admin_order_for' );
