<?php
/**
 * Order status: a "Shipped" status, carrier + tracking fields, a progress tracker on
 * thank-you / view-order / tracking pages, and the [seedlark_order_status] shortcode.
 * HPOS compatible.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the wc-shipped status.
 */
function seedlark_core_register_shipped_status() {
	register_post_status(
		'wc-shipped',
		array(
			'label'                     => _x( 'Shipped', 'Order status', 'seedlark-core' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: number of orders */
			'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'seedlark-core' ),
		)
	);
}
add_action( 'init', 'seedlark_core_register_shipped_status' );

/**
 * Insert "Shipped" after "Processing".
 *
 * @param array $statuses Statuses.
 * @return array
 */
function seedlark_core_order_statuses( $statuses ) {
	$out = array();
	foreach ( $statuses as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'wc-processing' === $key ) {
			$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'seedlark-core' );
		}
	}
	if ( ! isset( $out['wc-shipped'] ) ) {
		$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'seedlark-core' );
	}
	return $out;
}
add_filter( 'wc_order_statuses', 'seedlark_core_order_statuses' );

/**
 * Shipped orders are paid orders (reports, downloads, analytics).
 *
 * @param array $statuses Statuses without prefix.
 * @return array
 */
function seedlark_core_paid_statuses( $statuses ) {
	$statuses[] = 'shipped';
	return array_unique( $statuses );
}
add_filter( 'woocommerce_order_is_paid_statuses', 'seedlark_core_paid_statuses' );
add_filter( 'woocommerce_reports_order_statuses', 'seedlark_core_paid_statuses' );

/**
 * Bulk action "Change status to shipped" (WooCommerce handles mark_* actions).
 *
 * @param array $actions Actions.
 * @return array
 */
function seedlark_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'seedlark-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'seedlark_core_bulk_shipped', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'seedlark_core_bulk_shipped', 20 );

/**
 * Carriers.
 *
 * @return array slug => array( label, tracking URL pattern )
 */
function seedlark_core_carriers() {
	return apply_filters(
		'seedlark_carriers',
		array(
			'usps'  => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'   => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex' => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'   => array( 'DHL', 'https://www.dhl.com/en/express/tracking.html?AWB=%s' ),
			'local' => array( __( 'Local delivery', 'seedlark-core' ), '' ),
		)
	);
}

/**
 * Order edit screen id (HPOS or legacy).
 *
 * @return string
 */
function seedlark_core_order_screen() {
	if ( class_exists( '\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController' ) && function_exists( 'wc_get_container' ) ) {
		$controller = wc_get_container()->get( \Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController::class );
		if ( $controller->custom_orders_table_usage_is_enabled() ) {
			return wc_get_page_screen_id( 'shop-order' );
		}
	}
	return 'shop_order';
}

/**
 * Tracking meta box.
 */
function seedlark_core_tracking_meta_box() {
	add_meta_box( 'seedlark-tracking', __( 'Shipment tracking', 'seedlark-core' ), 'seedlark_core_tracking_meta_box_html', seedlark_core_order_screen(), 'side', 'high' );
}
add_action( 'add_meta_boxes', 'seedlark_core_tracking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post|WC_Order $post_or_order Object.
 */
function seedlark_core_tracking_meta_box_html( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'seedlark_tracking', 'seedlark_tracking_nonce' );
	$carrier = $order->get_meta( '_seedlark_carrier' );
	echo '<p><label for="seedlark_carrier">' . esc_html__( 'Carrier', 'seedlark-core' ) . '</label><br><select id="seedlark_carrier" name="seedlark_carrier" style="width:100%"><option value="">—</option>';
	foreach ( seedlark_core_carriers() as $slug => $c ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $carrier, $slug, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="seedlark_tracking">' . esc_html__( 'Tracking number', 'seedlark-core' ) . '</label><br><input type="text" id="seedlark_tracking" name="seedlark_tracking" style="width:100%" value="' . esc_attr( $order->get_meta( '_seedlark_tracking' ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Set the order to “Shipped” to email the customer these details.', 'seedlark-core' ) . '</p>';
}

/**
 * Save tracking fields.
 *
 * @param int           $order_id Order id.
 * @param WC_Order|null $order    Order (HPOS passes it).
 */
function seedlark_core_save_tracking( $order_id, $order = null ) {
	if ( ! isset( $_POST['seedlark_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['seedlark_tracking_nonce'] ) ), 'seedlark_tracking' ) ) {
		return;
	}
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$carrier = isset( $_POST['seedlark_carrier'] ) ? sanitize_key( wp_unslash( $_POST['seedlark_carrier'] ) ) : '';
	$order->update_meta_data( '_seedlark_carrier', array_key_exists( $carrier, seedlark_core_carriers() ) ? $carrier : '' );
	$order->update_meta_data( '_seedlark_tracking', isset( $_POST['seedlark_tracking'] ) ? sanitize_text_field( wp_unslash( $_POST['seedlark_tracking'] ) ) : '' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'seedlark_core_save_tracking', 5, 2 );

/**
 * Tracking link HTML for an order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function seedlark_core_tracking_html( $order ) {
	$number   = $order->get_meta( '_seedlark_tracking' );
	$carriers = seedlark_core_carriers();
	$carrier  = $order->get_meta( '_seedlark_carrier' );
	if ( ! $number && ! $carrier ) {
		return '';
	}
	$label = isset( $carriers[ $carrier ] ) ? $carriers[ $carrier ][0] : __( 'Carrier', 'seedlark-core' );
	$url   = ( $number && isset( $carriers[ $carrier ] ) && $carriers[ $carrier ][1] ) ? sprintf( $carriers[ $carrier ][1], rawurlencode( $number ) ) : '';
	$html  = '<strong>' . esc_html( $label ) . '</strong>';
	if ( $number ) {
		$html .= ' · ' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $number ) . '</a>' : esc_html( $number ) );
	}
	return $html;
}

/**
 * Progress tracker above order details (thank-you, My Account → view order, order tracking).
 *
 * @param WC_Order $order Order.
 */
function seedlark_core_order_progress( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$status = $order->get_status();
	if ( in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		/* translators: %s: order status */
		echo '<p class="sl-notice sl-notice--error">' . esc_html( sprintf( __( 'This order is %s. Questions? Just reply to your order email.', 'seedlark-core' ), wc_get_order_status_name( $status ) ) ) . '</p>';
		return;
	}
	$map   = array(
		'pending'    => 0,
		'on-hold'    => 0,
		'processing' => 1,
		'shipped'    => 2,
		'completed'  => 3,
	);
	$index = isset( $map[ $status ] ) ? $map[ $status ] : 0;
	$steps = array( __( 'Received', 'seedlark-core' ), __( 'Packing', 'seedlark-core' ), __( 'Shipped', 'seedlark-core' ), __( 'Delivered', 'seedlark-core' ) );
	echo '<ol class="sl-progress" aria-label="' . esc_attr__( 'Order progress', 'seedlark-core' ) . '">';
	foreach ( $steps as $i => $label ) {
		$class = $i <= $index ? 'is-done' : '';
		$class .= $i === $index ? ' is-current' : '';
		echo '<li class="' . esc_attr( trim( $class ) ) . '"' . ( $i === $index ? ' aria-current="step"' : '' ) . '>' . esc_html( $label ) . '</li>';
	}
	echo '</ol>';
	$tracking = seedlark_core_tracking_html( $order );
	if ( $tracking ) {
		echo '<p class="sl-tracking-meta">' . esc_html__( 'Tracking:', 'seedlark-core' ) . ' ' . wp_kses_post( $tracking ) . '</p>';
	}
}
add_action( 'woocommerce_order_details_before_order_table', 'seedlark_core_order_progress' );

/**
 * Email the customer when an order is marked Shipped.
 *
 * @param int      $order_id Order id.
 * @param WC_Order $order    Order.
 */
function seedlark_core_email_shipped( $order_id, $order = null ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order || ! $order->get_billing_email() ) {
		return;
	}
	$items = '';
	foreach ( $order->get_items() as $item ) {
		$items .= '<li>' . esc_html( $item->get_name() ) . ' × ' . (int) $item->get_quantity() . '</li>';
	}
	$tracking = seedlark_core_tracking_html( $order );
	$body     = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s,', 'seedlark-core' ), $order->get_billing_first_name() ) ) . '</p>'
		. '<p>' . esc_html( sprintf( /* translators: %s: order number */ __( 'Good news — order #%s is on its way to your garden.', 'seedlark-core' ), $order->get_order_number() ) ) . '</p>'
		. ( $tracking ? '<p>' . esc_html__( 'Tracking:', 'seedlark-core' ) . ' ' . $tracking . '</p>' : '' )
		. '<ul>' . $items . '</ul>'
		. '<p><a href="' . esc_url( $order->get_view_order_url() ) . '">' . esc_html__( 'View your order', 'seedlark-core' ) . '</a> · <a href="' . esc_url( seedlark_core_page_url( 'order-status' ) ) . '">' . esc_html__( 'Track without signing in', 'seedlark-core' ) . '</a></p>'
		. '<p>' . esc_html__( 'Tip: store soils and feeds somewhere dry and seeds somewhere cool until planting day.', 'seedlark-core' ) . '</p>';
	seedlark_core_send_mail(
		$order->get_billing_email(),
		/* translators: %s: order number */
		sprintf( __( 'Your Seedlark order #%s has shipped', 'seedlark-core' ), $order->get_order_number() ),
		__( 'Your order is on its way', 'seedlark-core' ),
		$body
	);
	$order->add_order_note( __( 'Shipped email sent to customer.', 'seedlark-core' ) );
}
add_action( 'woocommerce_order_status_shipped', 'seedlark_core_email_shipped', 10, 2 );

/**
 * [seedlark_order_status] — guest order lookup with progress tracker.
 *
 * @return string
 */
function seedlark_core_order_status_shortcode() {
	if ( ! shortcode_exists( 'woocommerce_order_tracking' ) ) {
		return '';
	}
	$intro = '<p>' . esc_html__( 'Find your order number in your confirmation email. Use the same email address you checked out with.', 'seedlark-core' ) . '</p>';
	return $intro . do_shortcode( '[woocommerce_order_tracking]' );
}
add_shortcode( 'seedlark_order_status', 'seedlark_core_order_status_shortcode' );

/**
 * Admin order list colour for Shipped.
 */
function seedlark_core_shipped_admin_css() {
	echo '<style>.order-status.status-shipped{background:#e4f0d6;color:#1f3b2d}</style>';
}
add_action( 'admin_head', 'seedlark_core_shipped_admin_css' );
