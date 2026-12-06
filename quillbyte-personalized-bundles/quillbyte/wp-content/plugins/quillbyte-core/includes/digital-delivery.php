<?php
/**
 * The digital half of every bundle.
 *
 * Two kinds of files reach the customer:
 * - product downloads (WooCommerce "Downloadable files"): released the moment the order is paid;
 * - personalised files the studio makes for this order (voice edit, animated card, slideshow),
 *   added in the order's "Proof, files & shipping" box and sent with the order action
 *   "Email the digital half to the customer".
 *
 * When the buyer chose "Email it to them on the day", a gift email goes to the recipient at 9am
 * (site time) on that date, through WP-Cron, with a copy to the buyer.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Personalised files attached to an order: [label, url] pairs.
 *
 * @param WC_Order $order Order.
 * @return array[]
 */
function quillbyte_core_order_files( $order ) {
	$files = array();
	foreach ( quillbyte_core_split_lines( $order->get_meta( '_qb_files' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$url   = isset( $parts[1] ) ? $parts[1] : $parts[0];
		$label = isset( $parts[1] ) ? $parts[0] : wp_basename( wp_parse_url( $url, PHP_URL_PATH ) );
		if ( wp_http_validate_url( $url ) ) {
			$files[] = array( $label ? $label : __( 'Your file', 'quillbyte-core' ), $url );
		}
	}
	return $files;
}

/**
 * Download links of an order (product downloads when permitted + personalised files).
 *
 * @param WC_Order                   $order Order.
 * @param WC_Order_Item_Product|null $only  Limit product downloads to one line.
 * @return array[] [label, url]
 */
function quillbyte_core_digital_links( $order, $only = null ) {
	$links = array();
	if ( $order->is_download_permitted() ) {
		$items = $only ? array( $only ) : $order->get_items();
		foreach ( $items as $item ) {
			if ( ! $item instanceof WC_Order_Item_Product ) {
				continue;
			}
			foreach ( $item->get_item_downloads() as $dl ) {
				$links[] = array( $dl['name'], $dl['download_url'] );
			}
		}
	}
	return array_merge( quillbyte_core_order_files( $order ), $links );
}

/**
 * Does the order include a physical half?
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function quillbyte_core_order_ships( $order ) {
	foreach ( $order->get_items() as $item ) {
		$p = $item instanceof WC_Order_Item_Product ? $item->get_product() : null;
		if ( $p && ! $p->is_virtual() ) {
			return true;
		}
	}
	return false;
}

/**
 * Does the order include a digital half?
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function quillbyte_core_order_has_digital( $order ) {
	if ( quillbyte_core_order_files( $order ) ) {
		return true;
	}
	foreach ( $order->get_items() as $item ) {
		$p = $item instanceof WC_Order_Item_Product ? $item->get_product() : null;
		if ( $p && $p->is_downloadable() ) {
			return true;
		}
	}
	return false;
}

/**
 * Timestamp for 9am site time on a date.
 *
 * @param string $ymd Y-m-d.
 * @return int
 */
function quillbyte_core_gift_time( $ymd ) {
	$d = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', $ymd . ' 09:00', wp_timezone() );
	return $d ? $d->getTimestamp() : time();
}

/**
 * Schedule (or send) gift emails once an order is paid.
 *
 * @param int $order_id Order ID.
 */
function quillbyte_core_schedule_gifts( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! $order->is_paid() ) {
		return;
	}
	foreach ( $order->get_items() as $item_id => $item ) {
		$d = quillbyte_core_item_personal( $item );
		if ( empty( $d['qb_gift']['email'] ) || 'waiting' !== $item->get_meta( '_qb_gift_status' ) ) {
			continue;
		}
		$ts = quillbyte_core_gift_time( $d['qb_gift']['date'] );
		if ( $ts <= time() + MINUTE_IN_SECONDS ) {
			quillbyte_core_send_gift( $order_id, $item_id );
			continue;
		}
		wp_schedule_single_event( $ts, 'quillbyte_core_send_gift', array( (int) $order_id, (int) $item_id ) );
		wc_update_order_item_meta( $item_id, '_qb_gift_status', 'scheduled' );
		/* translators: 1: product name, 2: email, 3: date */
		$order->add_order_note( sprintf( __( 'Gift email for %1$s scheduled to %2$s on %3$s at 9am.', 'quillbyte-core' ), $item->get_name(), $d['qb_gift']['email'], quillbyte_core_human_date( $d['qb_gift']['date'] ) ) );
	}
}
add_action( 'woocommerce_payment_complete', 'quillbyte_core_schedule_gifts', 20 );
add_action( 'woocommerce_order_status_processing', 'quillbyte_core_schedule_gifts', 20 );
add_action( 'woocommerce_order_status_completed', 'quillbyte_core_schedule_gifts', 20 );

/**
 * Send one gift email (cron callback and "send now").
 *
 * @param int  $order_id Order ID.
 * @param int  $item_id  Order item ID.
 * @param bool $force    Send again even if already sent.
 */
function quillbyte_core_send_gift( $order_id, $item_id, $force = false ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! $order->is_paid() ) {
		return;
	}
	$item = $order->get_item( $item_id );
	if ( ! $item instanceof WC_Order_Item_Product ) {
		return;
	}
	$d = quillbyte_core_item_personal( $item );
	if ( empty( $d['qb_gift']['email'] ) || ( ! $force && 'sent' === $item->get_meta( '_qb_gift_status' ) ) ) {
		return;
	}
	$from  = ! empty( $d['qb_gift']['from'] ) ? $d['qb_gift']['from'] : $order->get_billing_first_name();
	$links = quillbyte_core_digital_links( $order, $item );
	$prod  = $item->get_product();

	/* translators: %s: sender */
	$body = '<p>' . esc_html( sprintf( __( '%s made you something, and part of it lives right here.', 'quillbyte-core' ), $from ) ) . '</p>';
	if ( ! empty( $d['qb_message'] ) ) {
		$body .= '<div class="qb-email-box"><p style="font-size:17px;margin:0">' . nl2br( esc_html( $d['qb_message'] ) ) . '</p></div>';
	}
	if ( $links ) {
		$body .= '<h3>' . esc_html__( 'Open your gift', 'quillbyte-core' ) . '</h3><ul>';
		foreach ( $links as $l ) {
			$body .= '<li><a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a></li>';
		}
		$body .= '</ul>';
	} else {
		$body .= '<p>' . esc_html__( 'Your files are being finished in our studio. We will email them the moment they are ready.', 'quillbyte-core' ) . '</p>';
	}
	if ( $prod && ! $prod->is_virtual() ) {
		$body .= '<p>' . esc_html__( 'There is a physical keepsake too. It travels separately, so keep an eye on the post.', 'quillbyte-core' ) . '</p>';
	}
	/* translators: %s: sender */
	quillbyte_core_mail( $d['qb_gift']['email'], sprintf( __( 'A gift from %s', 'quillbyte-core' ), $from ), __( 'Something made for you', 'quillbyte-core' ), $body );

	/* translators: 1: email, 2: product */
	$copy = '<p>' . esc_html( sprintf( __( 'We just delivered the digital half of %2$s to %1$s. Here is what they received:', 'quillbyte-core' ), $d['qb_gift']['email'], $item->get_name() ) ) . '</p>' . $body;
	quillbyte_core_mail( $order->get_billing_email(), __( 'Your gift has been delivered', 'quillbyte-core' ), __( 'Gift delivered', 'quillbyte-core' ), $copy );

	wc_update_order_item_meta( $item_id, '_qb_gift_status', 'sent' );
	wc_update_order_item_meta( $item_id, '_qb_gift_sent', time() );
	/* translators: 1: product, 2: email */
	$order->add_order_note( sprintf( __( 'Gift email for %1$s sent to %2$s.', 'quillbyte-core' ), $item->get_name(), $d['qb_gift']['email'] ) );
}
add_action( 'quillbyte_core_send_gift', 'quillbyte_core_send_gift', 10, 2 );

/**
 * Cancel scheduled gifts when an order is cancelled or refunded.
 *
 * @param int $order_id Order ID.
 */
function quillbyte_core_unschedule_gifts( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	foreach ( $order->get_items() as $item_id => $item ) {
		if ( 'scheduled' === $item->get_meta( '_qb_gift_status' ) ) {
			wp_clear_scheduled_hook( 'quillbyte_core_send_gift', array( (int) $order_id, (int) $item_id ) );
			wc_update_order_item_meta( $item_id, '_qb_gift_status', 'cancelled' );
		}
	}
}
add_action( 'woocommerce_order_status_cancelled', 'quillbyte_core_unschedule_gifts' );
add_action( 'woocommerce_order_status_refunded', 'quillbyte_core_unschedule_gifts' );

/**
 * Gift delivery status for display: [label, state].
 *
 * @param WC_Order_Item_Product $item Item.
 * @return array|null
 */
function quillbyte_core_gift_state( $item ) {
	$d = quillbyte_core_item_personal( $item );
	if ( empty( $d['qb_gift']['email'] ) ) {
		return null;
	}
	$status = $item->get_meta( '_qb_gift_status' );
	if ( 'sent' === $status ) {
		/* translators: 1: email, 2: date */
		return array( sprintf( __( 'Delivered to %1$s on %2$s', 'quillbyte-core' ), $d['qb_gift']['email'], wp_date( get_option( 'date_format' ), (int) $item->get_meta( '_qb_gift_sent' ) ) ), 'done' );
	}
	if ( 'cancelled' === $status ) {
		return array( __( 'Gift email cancelled', 'quillbyte-core' ), 'off' );
	}
	/* translators: 1: email, 2: date */
	return array( sprintf( __( 'Goes to %1$s at 9am on %2$s', 'quillbyte-core' ), $d['qb_gift']['email'], quillbyte_core_human_date( $d['qb_gift']['date'] ) ), 'waiting' );
}

/* ---------------------------------------------------------------------------
 * Order actions (admin)
 * ------------------------------------------------------------------------- */

add_filter(
	'woocommerce_order_actions',
	function ( $actions, $order = null ) {
		$actions['qb_send_digital'] = __( 'Email the digital half to the customer', 'quillbyte-core' );
		if ( $order instanceof WC_Order ) {
			foreach ( $order->get_items() as $item ) {
				$d = quillbyte_core_item_personal( $item );
				if ( ! empty( $d['qb_gift']['email'] ) ) {
					$actions['qb_send_gifts_now'] = __( 'Send gift emails to recipients now', 'quillbyte-core' );
					break;
				}
			}
		}
		return $actions;
	},
	10,
	2
);

/**
 * Order action: email the digital half to the customer.
 *
 * @param WC_Order $order Order.
 */
function quillbyte_core_action_send_digital( $order ) {
	$links = quillbyte_core_digital_links( $order );
	if ( ! $links ) {
		$order->add_order_note( __( 'No digital files to send yet: add personalised files or wait for payment.', 'quillbyte-core' ) );
		return;
	}
	/* translators: %s: first name */
	$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'quillbyte-core' ), $order->get_billing_first_name() ) ) . '</p><p>' . esc_html__( 'The digital half of your order is ready. Download it below, or any time from your account.', 'quillbyte-core' ) . '</p><ul>';
	foreach ( $links as $l ) {
		$body .= '<li><a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a></li>';
	}
	$body .= '</ul>';
	if ( quillbyte_core_order_ships( $order ) ) {
		$body .= '<p>' . esc_html__( 'The physical half follows separately. We will email you when it ships.', 'quillbyte-core' ) . '</p>';
	}
	/* translators: %s: order number */
	quillbyte_core_mail( $order->get_billing_email(), sprintf( __( 'Your digital half is ready (order #%s)', 'quillbyte-core' ), $order->get_order_number() ), __( 'Your files are ready', 'quillbyte-core' ), $body );
	$order->update_meta_data( '_qb_digital_sent', time() );
	$order->save_meta_data();
	$order->add_order_note( __( 'Digital half emailed to the customer.', 'quillbyte-core' ) );
}
add_action( 'woocommerce_order_action_qb_send_digital', 'quillbyte_core_action_send_digital' );

add_action(
	'woocommerce_order_action_qb_send_gifts_now',
	function ( $order ) {
		foreach ( $order->get_items() as $item_id => $item ) {
			$d = quillbyte_core_item_personal( $item );
			if ( ! empty( $d['qb_gift']['email'] ) ) {
				wp_clear_scheduled_hook( 'quillbyte_core_send_gift', array( (int) $order->get_id(), (int) $item_id ) );
				quillbyte_core_send_gift( $order->get_id(), $item_id, true );
			}
		}
	}
);
