<?php
/**
 * Digital halves: download access for Pairloom order statuses, scheduled delivery to the gift
 * recipient (WP-Cron at 9am site time on the chosen date) and an admin "send now" action.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Downloads stay available through the studio statuses (WooCommerce only checks processing/completed).
 */
add_filter(
	'woocommerce_order_is_download_permitted',
	function ( $permitted, $order ) {
		if ( $order->has_status( array( 'pl-proofing', 'pl-crafting', 'pl-shipped' ) ) ) {
			return true;
		}
		return $permitted;
	},
	10,
	2
);

/**
 * Schedule gift emails for line items that asked for it. Idempotent.
 *
 * @param int $order_id Order ID.
 */
function pairloom_schedule_gifts( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! $order->is_paid() ) {
		return;
	}
	foreach ( $order->get_items() as $item_id => $item ) {
		$pl = pairloom_item_data( $item );
		if ( empty( $pl['delivery'] ) || 'scheduled' !== $pl['delivery'] || $item->get_meta( '_pl_gift_event' ) || $item->get_meta( '_pl_gift_sent' ) ) {
			continue;
		}
		try {
			$when = ( new DateTime( $pl['send_date'] . ' 09:00:00', wp_timezone() ) )->getTimestamp();
		} catch ( Exception $e ) {
			$when = time() + MINUTE_IN_SECONDS;
		}
		if ( $when < time() ) {
			$when = time() + MINUTE_IN_SECONDS;
		}
		wp_schedule_single_event( $when, 'pairloom_send_digital_gift', array( (int) $order_id, (int) $item_id ) );
		$item->update_meta_data( '_pl_gift_event', $when );
		$item->save();
		$order->add_order_note(
			sprintf(
				/* translators: 1: product, 2: email, 3: date */
				__( 'Digital half of "%1$s" scheduled for %2$s on %3$s.', 'pairloom-core' ),
				$item->get_name(),
				$pl['recipient_email'],
				wp_date( get_option( 'date_format' ) . ' H:i', $when )
			)
		);
	}
}
add_action( 'woocommerce_order_status_processing', 'pairloom_schedule_gifts', 20 );
add_action( 'woocommerce_order_status_completed', 'pairloom_schedule_gifts', 20 );
add_action( 'woocommerce_payment_complete', 'pairloom_schedule_gifts', 20 );

/**
 * Send one gift email now.
 *
 * @param int  $order_id Order ID.
 * @param int  $item_id  Line item ID.
 * @param bool $force    Send even if already sent.
 * @return bool
 */
function pairloom_send_digital_gift( $order_id, $item_id, $force = false ) {
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return false;
	}
	$item = $order->get_item( $item_id );
	if ( ! $item instanceof WC_Order_Item_Product ) {
		return false;
	}
	if ( $item->get_meta( '_pl_gift_sent' ) && ! $force ) {
		return false;
	}
	if ( $order->has_status( array( 'cancelled', 'refunded', 'failed' ) ) ) {
		return false;
	}
	$pl = pairloom_item_data( $item );
	if ( empty( $pl['recipient_email'] ) || ! is_email( $pl['recipient_email'] ) ) {
		return false;
	}
	$mailer = WC()->mailer();
	$emails = $mailer->get_emails();
	if ( empty( $emails['PL_Email_Digital_Gift'] ) ) {
		return false;
	}
	$sent = $emails['PL_Email_Digital_Gift']->trigger( $order, $item, $pl );
	if ( $sent ) {
		$item->update_meta_data( '_pl_gift_sent', time() );
		$item->save();
		$order->add_order_note(
			sprintf(
				/* translators: 1: product, 2: email */
				__( 'Digital half of "%1$s" emailed to %2$s.', 'pairloom-core' ),
				$item->get_name(),
				$pl['recipient_email']
			)
		);
	}
	return (bool) $sent;
}
add_action( 'pairloom_send_digital_gift', 'pairloom_send_digital_gift', 10, 2 );

/**
 * Status of the digital half for one line item, for the order status page and admin.
 *
 * @param WC_Order              $order Order.
 * @param WC_Order_Item_Product $item  Item.
 * @return string Empty when the product has no digital files.
 */
function pairloom_digital_status( $order, $item ) {
	$product = $item->get_product();
	if ( ! $product || ! $product->is_downloadable() ) {
		return '';
	}
	$pl   = pairloom_item_data( $item );
	$sent = (int) $item->get_meta( '_pl_gift_sent' );
	if ( ! empty( $pl['delivery'] ) && 'scheduled' === $pl['delivery'] ) {
		if ( $sent ) {
			/* translators: 1: email, 2: date */
			return sprintf( __( 'Sent to %1$s on %2$s', 'pairloom-core' ), $pl['recipient_email'], wp_date( get_option( 'date_format' ), $sent ) );
		}
		$ts = strtotime( $pl['send_date'] );
		/* translators: 1: email, 2: date */
		return sprintf( __( 'Scheduled for %1$s on %2$s', 'pairloom-core' ), $pl['recipient_email'], $ts ? date_i18n( get_option( 'date_format' ), $ts ) : $pl['send_date'] );
	}
	if ( $order->is_download_permitted() ) {
		return __( 'Ready to download', 'pairloom-core' );
	}
	return __( 'Unlocks once payment is confirmed', 'pairloom-core' );
}

/**
 * Admin: show gift status under each line item and offer "send now".
 */
add_action(
	'woocommerce_after_order_itemmeta',
	function ( $item_id, $item ) {
		if ( ! $item instanceof WC_Order_Item_Product ) {
			return;
		}
		$pl = pairloom_item_data( $item );
		if ( empty( $pl['delivery'] ) || 'scheduled' !== $pl['delivery'] ) {
			return;
		}
		$order = $item->get_order();
		echo '<p class="pl-admin-gift"><strong>' . esc_html__( 'Digital half:', 'pairloom-core' ) . '</strong> ' . esc_html( pairloom_digital_status( $order, $item ) ) . ' ';
		$url = wp_nonce_url(
			add_query_arg(
				array(
					'action'  => 'pairloom_send_gift',
					'order'   => $order->get_id(),
					'item'    => $item_id,
				),
				admin_url( 'admin-post.php' )
			),
			'pairloom_send_gift_' . $item_id
		);
		echo '<a class="button button-small" href="' . esc_url( $url ) . '">' . esc_html( $item->get_meta( '_pl_gift_sent' ) ? __( 'Resend now', 'pairloom-core' ) : __( 'Send now', 'pairloom-core' ) ) . '</a></p>';
	},
	10,
	2
);

add_action(
	'admin_post_pairloom_send_gift',
	function () {
		$order_id = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0;
		$item_id  = isset( $_GET['item'] ) ? absint( $_GET['item'] ) : 0;
		if ( ! current_user_can( 'edit_shop_orders' ) || ! check_admin_referer( 'pairloom_send_gift_' . $item_id ) ) {
			wp_die( esc_html__( 'Not allowed.', 'pairloom-core' ) );
		}
		$order = wc_get_order( $order_id );
		$ok    = pairloom_send_digital_gift( $order_id, $item_id, true );
		$back  = $order ? $order->get_edit_order_url() : admin_url();
		wp_safe_redirect( add_query_arg( 'pl_gift', $ok ? 'sent' : 'failed', $back ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( empty( $_GET['pl_gift'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$ok = 'sent' === $_GET['pl_gift']; // phpcs:ignore WordPress.Security.NonceVerification
		printf(
			'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
			$ok ? 'success' : 'error',
			esc_html( $ok ? __( 'Digital half sent to the recipient.', 'pairloom-core' ) : __( 'Could not send: check the recipient email and that the order is paid.', 'pairloom-core' ) )
		);
	}
);
