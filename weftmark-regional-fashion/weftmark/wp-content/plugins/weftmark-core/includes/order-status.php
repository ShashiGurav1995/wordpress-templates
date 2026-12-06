<?php
/**
 * Order status: a "Shipped" status, carrier + tracking fields, a progress tracker on
 * thank-you / view-order / tracking pages, a Shipped email and [weftmark_order_status]. HPOS compatible.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register wc-shipped.
 */
function weftmark_core_register_shipped_status() {
	register_post_status(
		'wc-shipped',
		array(
			'label'                     => _x( 'Shipped', 'Order status', 'weftmark-core' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: number of orders */
			'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'weftmark-core' ),
		)
	);
}
add_action( 'init', 'weftmark_core_register_shipped_status' );

/**
 * Insert "Shipped" after "Processing".
 *
 * @param array $statuses Statuses.
 * @return array
 */
function weftmark_core_order_statuses( $statuses ) {
	$out = array();
	foreach ( $statuses as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'wc-processing' === $key ) {
			$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'weftmark-core' );
		}
	}
	if ( ! isset( $out['wc-shipped'] ) ) {
		$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'weftmark-core' );
	}
	return $out;
}
add_filter( 'wc_order_statuses', 'weftmark_core_order_statuses' );

/**
 * Shipped orders count as paid (reports, analytics, downloads).
 *
 * @param array $statuses Statuses without prefix.
 * @return array
 */
function weftmark_core_paid_statuses( $statuses ) {
	$statuses[] = 'shipped';
	return array_values( array_unique( $statuses ) );
}
add_filter( 'woocommerce_order_is_paid_statuses', 'weftmark_core_paid_statuses' );
add_filter( 'woocommerce_reports_order_statuses', 'weftmark_core_paid_statuses' );

/**
 * Bulk action "Change status to shipped" (WooCommerce handles mark_* actions).
 *
 * @param array $actions Actions.
 * @return array
 */
function weftmark_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'weftmark-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'weftmark_core_bulk_shipped', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'weftmark_core_bulk_shipped', 20 );

/**
 * Carriers (filterable).
 *
 * @return array slug => array( label, tracking URL pattern )
 */
function weftmark_core_carriers() {
	return apply_filters(
		'weftmark_carriers',
		array(
			'delhivery' => array( 'Delhivery', 'https://www.delhivery.com/track/package/%s' ),
			'bluedart'  => array( 'Blue Dart', 'https://www.bluedart.com/tracking?trackFor=0&trackNo=%s' ),
			'indiapost' => array( 'India Post', 'https://www.indiapost.gov.in/_layouts/15/dop.portal.tracking/trackconsignment.aspx?consignmentno=%s' ),
			'dtdc'      => array( 'DTDC', 'https://www.dtdc.in/tracking.asp?strCnno=%s' ),
			'dhl'       => array( 'DHL Express (international)', 'https://www.dhl.com/in-en/home/tracking.html?tracking-id=%s' ),
			'local'     => array( __( 'Studio courier', 'weftmark-core' ), '' ),
		)
	);
}

/**
 * Order edit screen id (HPOS or legacy).
 *
 * @return string
 */
function weftmark_core_order_screen() {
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
function weftmark_core_tracking_meta_box() {
	add_meta_box( 'weftmark-tracking', __( 'Shipment tracking', 'weftmark-core' ), 'weftmark_core_tracking_meta_box_html', weftmark_core_order_screen(), 'side', 'high' );
}
add_action( 'add_meta_boxes', 'weftmark_core_tracking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post|WC_Order $post_or_order Object.
 */
function weftmark_core_tracking_meta_box_html( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'weftmark_tracking', 'weftmark_tracking_nonce' );
	$carrier = $order->get_meta( '_wm_carrier' );
	echo '<p><label for="weftmark_carrier">' . esc_html__( 'Carrier', 'weftmark-core' ) . '</label><br><select id="weftmark_carrier" name="weftmark_carrier" style="width:100%"><option value="">—</option>';
	foreach ( weftmark_core_carriers() as $slug => $c ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $carrier, $slug, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="weftmark_tracking">' . esc_html__( 'Tracking / AWB number', 'weftmark-core' ) . '</label><br><input type="text" id="weftmark_tracking" name="weftmark_tracking" style="width:100%" value="' . esc_attr( $order->get_meta( '_wm_tracking' ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Set the order to “Shipped” to email the customer these details.', 'weftmark-core' ) . '</p>';
}

/**
 * Save tracking fields (runs before the status change so the Shipped email includes them).
 *
 * @param int           $order_id Order id.
 * @param WC_Order|null $order    Order (HPOS passes it).
 */
function weftmark_core_save_tracking( $order_id, $order = null ) {
	if ( ! isset( $_POST['weftmark_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['weftmark_tracking_nonce'] ) ), 'weftmark_tracking' ) ) {
		return;
	}
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$carrier = isset( $_POST['weftmark_carrier'] ) ? sanitize_key( wp_unslash( $_POST['weftmark_carrier'] ) ) : '';
	$order->update_meta_data( '_wm_carrier', array_key_exists( $carrier, weftmark_core_carriers() ) ? $carrier : '' );
	$order->update_meta_data( '_wm_tracking', isset( $_POST['weftmark_tracking'] ) ? sanitize_text_field( wp_unslash( $_POST['weftmark_tracking'] ) ) : '' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'weftmark_core_save_tracking', 5, 2 );

/**
 * Tracking HTML for an order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function weftmark_core_tracking_html( $order ) {
	$number   = $order->get_meta( '_wm_tracking' );
	$carrier  = $order->get_meta( '_wm_carrier' );
	$carriers = weftmark_core_carriers();
	if ( ! $number && ! $carrier ) {
		return '';
	}
	$label = isset( $carriers[ $carrier ] ) ? $carriers[ $carrier ][0] : __( 'Carrier', 'weftmark-core' );
	$url   = ( $number && isset( $carriers[ $carrier ] ) && $carriers[ $carrier ][1] ) ? sprintf( $carriers[ $carrier ][1], rawurlencode( $number ) ) : '';
	$html  = '<strong>' . esc_html( $label ) . '</strong>';
	if ( $number ) {
		$html .= ' · ' . ( $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $number ) . '</a>' : esc_html( $number ) );
	}
	return $html;
}

/**
 * Does the order include tailoring?
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function weftmark_core_order_has_tailoring( $order ) {
	foreach ( $order->get_items() as $item ) {
		if ( $item->get_meta( __( 'Tailoring', 'weftmark-core' ) ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Progress tracker above order details (thank-you, My Account → view order, order tracking).
 *
 * @param WC_Order $order Order.
 */
function weftmark_core_order_progress( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$status = $order->get_status();
	if ( in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		/* translators: %s: order status */
		echo '<p class="wm-notice wm-notice--error">' . esc_html( sprintf( __( 'This order is %s. Questions? Just reply to your order email.', 'weftmark-core' ), wc_get_order_status_name( $status ) ) ) . '</p>';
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
		__( 'Order placed', 'weftmark-core' ),
		weftmark_core_order_has_tailoring( $order ) ? __( 'Tailored, checked & packed', 'weftmark-core' ) : __( 'Hand-checked & packed', 'weftmark-core' ),
		__( 'Shipped', 'weftmark-core' ),
		__( 'Delivered', 'weftmark-core' ),
	);
	echo '<ol class="wm-progress" aria-label="' . esc_attr__( 'Order progress', 'weftmark-core' ) . '">';
	foreach ( $steps as $i => $label ) {
		$class  = $i <= $index ? 'is-done' : '';
		$class .= $i === $index ? ' is-current' : '';
		echo '<li class="' . esc_attr( trim( $class ) ) . '"' . ( $i === $index ? ' aria-current="step"' : '' ) . '><span>' . esc_html( $label ) . '</span></li>';
	}
	echo '</ol>';
	$tracking = weftmark_core_tracking_html( $order );
	if ( $tracking ) {
		echo '<p class="wm-tracking-meta">' . esc_html__( 'Tracking:', 'weftmark-core' ) . ' ' . wp_kses_post( $tracking ) . '</p>';
	}
}
add_action( 'woocommerce_order_details_before_order_table', 'weftmark_core_order_progress' );

/**
 * Email the customer when an order is marked Shipped.
 *
 * @param int           $order_id Order id.
 * @param WC_Order|null $order    Order.
 */
function weftmark_core_email_shipped( $order_id, $order = null ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order || ! $order->get_billing_email() ) {
		return;
	}
	$items   = '';
	$natural = false;
	foreach ( $order->get_items() as $item ) {
		$items  .= '<li>' . esc_html( $item->get_name() ) . ' × ' . (int) $item->get_quantity() . '</li>';
		$parent  = weftmark_core_parent( $item->get_product() );
		$natural = $natural || ( $parent && 'natural' === $parent->get_meta( '_wm_care' ) );
	}
	$tracking = weftmark_core_tracking_html( $order );
	$body     = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s,', 'weftmark-core' ), $order->get_billing_first_name() ) ) . '</p>'
		. '<p>' . esc_html( sprintf( /* translators: %s: order number */ __( 'Order #%s has left our studio, folded in muslin and on its way to you.', 'weftmark-core' ), $order->get_order_number() ) ) . '</p>'
		. ( $tracking ? '<p>' . esc_html__( 'Tracking:', 'weftmark-core' ) . ' ' . $tracking . '</p>' : '' )
		. '<ul>' . $items . '</ul>'
		. ( $natural ? '<p class="wm-email-tip"><strong>' . esc_html__( 'Natural dyes inside.', 'weftmark-core' ) . '</strong> ' . esc_html__( 'Wash the first three times on its own in cold water with a mild soap, and dry in the shade. Indigo and madder settle and soften with every wash.', 'weftmark-core' ) . '</p>' : '' )
		. '<p><a href="' . esc_url( $order->get_view_order_url() ) . '">' . esc_html__( 'View your order', 'weftmark-core' ) . '</a> · <a href="' . esc_url( weftmark_core_page_url( 'order-status' ) ) . '">' . esc_html__( 'Track without signing in', 'weftmark-core' ) . '</a></p>';
	weftmark_core_send_mail(
		$order->get_billing_email(),
		/* translators: %s: order number */
		sprintf( __( 'Your Weftmark order #%s has shipped', 'weftmark-core' ), $order->get_order_number() ),
		__( 'Your order is on its way', 'weftmark-core' ),
		$body
	);
	$order->add_order_note( __( 'Shipped email sent to customer.', 'weftmark-core' ) );
}
add_action( 'woocommerce_order_status_shipped', 'weftmark_core_email_shipped', 10, 2 );

/**
 * [weftmark_order_status] — guest order lookup.
 *
 * @return string
 */
function weftmark_core_order_status_shortcode() {
	if ( ! shortcode_exists( 'woocommerce_order_tracking' ) ) {
		return '';
	}
	$intro = '<p>' . esc_html__( 'Your order number is in your confirmation email. Use the same email address you checked out with.', 'weftmark-core' ) . '</p>';
	return '<div class="wm-order-lookup">' . $intro . do_shortcode( '[woocommerce_order_tracking]' ) . '</div>';
}
add_shortcode( 'weftmark_order_status', 'weftmark_core_order_status_shortcode' );

/**
 * Admin order list colour for Shipped.
 */
function weftmark_core_shipped_admin_css() {
	echo '<style>.order-status.status-shipped{background:#dfe4f2;color:#26305a}</style>';
}
add_action( 'admin_head', 'weftmark_core_shipped_admin_css' );
