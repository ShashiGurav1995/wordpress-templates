<?php
/**
 * Order status: a "Shipped" status, carrier + tracking fields, a progress tracker on
 * thank-you / view-order / tracking pages, a Shipped email and [crumbwright_order_status]. HPOS compatible.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register wc-shipped.
 */
function crumbwright_core_register_shipped_status() {
	register_post_status(
		'wc-shipped',
		array(
			'label'                     => _x( 'Shipped', 'Order status', 'crumbwright-core' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: number of orders */
			'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'crumbwright-core' ),
		)
	);
}
add_action( 'init', 'crumbwright_core_register_shipped_status' );

/**
 * Insert "Shipped" after "Processing".
 *
 * @param array $statuses Statuses.
 * @return array
 */
function crumbwright_core_order_statuses( $statuses ) {
	$out = array();
	foreach ( $statuses as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'wc-processing' === $key ) {
			$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'crumbwright-core' );
		}
	}
	if ( ! isset( $out['wc-shipped'] ) ) {
		$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'crumbwright-core' );
	}
	return $out;
}
add_filter( 'wc_order_statuses', 'crumbwright_core_order_statuses' );

/**
 * Shipped orders count as paid (reports, analytics).
 *
 * @param array $statuses Statuses without prefix.
 * @return array
 */
function crumbwright_core_paid_statuses( $statuses ) {
	$statuses[] = 'shipped';
	return array_values( array_unique( $statuses ) );
}
add_filter( 'woocommerce_order_is_paid_statuses', 'crumbwright_core_paid_statuses' );
add_filter( 'woocommerce_reports_order_statuses', 'crumbwright_core_paid_statuses' );

/**
 * Bulk action "Change status to shipped" (WooCommerce handles mark_* actions).
 *
 * @param array $actions Actions.
 * @return array
 */
function crumbwright_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'crumbwright-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'crumbwright_core_bulk_shipped', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'crumbwright_core_bulk_shipped', 20 );

/**
 * Carriers (filterable).
 *
 * @return array slug => array( label, tracking URL pattern )
 */
function crumbwright_core_carriers() {
	return apply_filters(
		'crumbwright_carriers',
		array(
			'usps'  => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'   => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex' => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'   => array( 'DHL', 'https://www.dhl.com/en/express/tracking.html?AWB=%s' ),
			'local' => array( __( 'Local courier', 'crumbwright-core' ), '' ),
		)
	);
}

/**
 * Order edit screen id (HPOS or legacy).
 *
 * @return string
 */
function crumbwright_core_order_screen() {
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
function crumbwright_core_tracking_meta_box() {
	add_meta_box( 'crumbwright-tracking', __( 'Shipment tracking', 'crumbwright-core' ), 'crumbwright_core_tracking_meta_box_html', crumbwright_core_order_screen(), 'side', 'high' );
}
add_action( 'add_meta_boxes', 'crumbwright_core_tracking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post|WC_Order $post_or_order Object.
 */
function crumbwright_core_tracking_meta_box_html( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'crumbwright_tracking', 'crumbwright_tracking_nonce' );
	$carrier = $order->get_meta( '_cw_carrier' );
	echo '<p><label for="crumbwright_carrier">' . esc_html__( 'Carrier', 'crumbwright-core' ) . '</label><br><select id="crumbwright_carrier" name="crumbwright_carrier" style="width:100%"><option value="">—</option>';
	foreach ( crumbwright_core_carriers() as $slug => $c ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $carrier, $slug, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="crumbwright_tracking">' . esc_html__( 'Tracking number', 'crumbwright-core' ) . '</label><br><input type="text" id="crumbwright_tracking" name="crumbwright_tracking" style="width:100%" value="' . esc_attr( $order->get_meta( '_cw_tracking' ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Set the order to “Shipped” to email the customer these details.', 'crumbwright-core' ) . '</p>';
}

/**
 * Save tracking fields (runs before the status change so the Shipped email includes them).
 *
 * @param int           $order_id Order id.
 * @param WC_Order|null $order    Order (HPOS passes it).
 */
function crumbwright_core_save_tracking( $order_id, $order = null ) {
	if ( ! isset( $_POST['crumbwright_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['crumbwright_tracking_nonce'] ) ), 'crumbwright_tracking' ) ) {
		return;
	}
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$carrier = isset( $_POST['crumbwright_carrier'] ) ? sanitize_key( wp_unslash( $_POST['crumbwright_carrier'] ) ) : '';
	$order->update_meta_data( '_cw_carrier', array_key_exists( $carrier, crumbwright_core_carriers() ) ? $carrier : '' );
	$order->update_meta_data( '_cw_tracking', isset( $_POST['crumbwright_tracking'] ) ? sanitize_text_field( wp_unslash( $_POST['crumbwright_tracking'] ) ) : '' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'crumbwright_core_save_tracking', 5, 2 );

/**
 * Tracking HTML for an order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function crumbwright_core_tracking_html( $order ) {
	$number   = $order->get_meta( '_cw_tracking' );
	$carrier  = $order->get_meta( '_cw_carrier' );
	$carriers = crumbwright_core_carriers();
	if ( ! $number && ! $carrier ) {
		return '';
	}
	$label = isset( $carriers[ $carrier ] ) ? $carriers[ $carrier ][0] : __( 'Carrier', 'crumbwright-core' );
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
function crumbwright_core_order_progress( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$status = $order->get_status();
	if ( in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		/* translators: %s: order status */
		echo '<p class="cw-notice cw-notice--error">' . esc_html( sprintf( __( 'This order is %s. Questions? Just reply to your order email.', 'crumbwright-core' ), wc_get_order_status_name( $status ) ) ) . '</p>';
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
	$steps = array(
		__( 'Order received', 'crumbwright-core' ),
		__( 'Weighed & packed', 'crumbwright-core' ),
		__( 'Shipped', 'crumbwright-core' ),
		__( 'In your kitchen', 'crumbwright-core' ),
	);
	echo '<ol class="cw-progress" aria-label="' . esc_attr__( 'Order progress', 'crumbwright-core' ) . '">';
	foreach ( $steps as $i => $label ) {
		$class  = $i <= $index ? 'is-done' : '';
		$class .= $i === $index ? ' is-current' : '';
		echo '<li class="' . esc_attr( trim( $class ) ) . '"' . ( $i === $index ? ' aria-current="step"' : '' ) . '><span>' . esc_html( $label ) . '</span></li>';
	}
	echo '</ol>';
	$tracking = crumbwright_core_tracking_html( $order );
	if ( $tracking ) {
		echo '<p class="cw-tracking-meta">' . esc_html__( 'Tracking:', 'crumbwright-core' ) . ' ' . wp_kses_post( $tracking ) . '</p>';
	}
}
add_action( 'woocommerce_order_details_before_order_table', 'crumbwright_core_order_progress' );

/**
 * Email the customer when an order is marked Shipped.
 *
 * @param int           $order_id Order id.
 * @param WC_Order|null $order    Order.
 */
function crumbwright_core_email_shipped( $order_id, $order = null ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order || ! $order->get_billing_email() ) {
		return;
	}
	$items = '';
	$heat  = false;
	foreach ( $order->get_items() as $item ) {
		$items  .= '<li>' . esc_html( $item->get_name() ) . ' × ' . (int) $item->get_quantity() . '</li>';
		$product = $item->get_product();
		if ( $product ) {
			$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
			$heat   = $heat || ( $parent && 'yes' === $parent->get_meta( '_cw_heat' ) );
		}
	}
	$tracking = crumbwright_core_tracking_html( $order );
	$body     = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s,', 'crumbwright-core' ), $order->get_billing_first_name() ) ) . '</p>'
		. '<p>' . esc_html( sprintf( /* translators: %s: order number */ __( 'Order #%s has left our kitchen and is on its way to yours.', 'crumbwright-core' ), $order->get_order_number() ) ) . '</p>'
		. ( $tracking ? '<p>' . esc_html__( 'Tracking:', 'crumbwright-core' ) . ' ' . $tracking . '</p>' : '' )
		. '<ul>' . $items . '</ul>'
		. ( $heat ? '<p class="cw-email-tip"><strong>❄ ' . esc_html__( 'Chocolate on board.', 'crumbwright-core' ) . '</strong> ' . esc_html__( 'Please bring your parcel inside soon after delivery and let chocolate rest at room temperature before opening, so it doesn’t bloom.', 'crumbwright-core' ) . '</p>' : '' )
		. '<p><a href="' . esc_url( $order->get_view_order_url() ) . '">' . esc_html__( 'View your order', 'crumbwright-core' ) . '</a> · <a href="' . esc_url( crumbwright_core_page_url( 'order-status' ) ) . '">' . esc_html__( 'Track without signing in', 'crumbwright-core' ) . '</a></p>';
	crumbwright_core_send_mail(
		$order->get_billing_email(),
		/* translators: %s: order number */
		sprintf( __( 'Your Crumbwright order #%s has shipped', 'crumbwright-core' ), $order->get_order_number() ),
		__( 'Your ingredients are on the way', 'crumbwright-core' ),
		$body
	);
	$order->add_order_note( __( 'Shipped email sent to customer.', 'crumbwright-core' ) );
}
add_action( 'woocommerce_order_status_shipped', 'crumbwright_core_email_shipped', 10, 2 );

/**
 * [crumbwright_order_status] — guest order lookup.
 *
 * @return string
 */
function crumbwright_core_order_status_shortcode() {
	if ( ! shortcode_exists( 'woocommerce_order_tracking' ) ) {
		return '';
	}
	$intro = '<p>' . esc_html__( 'Your order number is in your confirmation email. Use the same email address you checked out with.', 'crumbwright-core' ) . '</p>';
	return '<div class="cw-order-lookup">' . $intro . do_shortcode( '[woocommerce_order_tracking]' ) . '</div>';
}
add_shortcode( 'crumbwright_order_status', 'crumbwright_core_order_status_shortcode' );

/**
 * Admin order list colour for Shipped.
 */
function crumbwright_core_shipped_admin_css() {
	echo '<style>.order-status.status-shipped{background:#f3e3c3;color:#3b241a}</style>';
}
add_action( 'admin_head', 'crumbwright_core_shipped_admin_css' );
