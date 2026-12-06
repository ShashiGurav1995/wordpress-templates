<?php
/**
 * Restring Club: when an order with club items is paid, schedule a reminder email for the
 * chosen interval. The email carries a one-click reorder link (same strings, same gauge, club
 * price) and a one-click stop link. Nothing is charged automatically.
 *
 * Links are signed with the order key, so only the customer who received the email can use them.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortest club interval (weeks) on an order, or 0.
 *
 * @param WC_Order $order Order.
 * @return int
 */
function fretkeep_core_order_club_weeks( $order ) {
	$weeks = 0;
	foreach ( $order->get_items() as $item ) {
		$w = (int) $item->get_meta( '_fk_club_weeks' );
		if ( $w && ( ! $weeks || $w < $weeks ) ) {
			$weeks = $w;
		}
	}
	return $weeks;
}

/**
 * Schedule the reminder once an order is paid.
 *
 * @param int $order_id Order ID.
 */
function fretkeep_core_club_schedule( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_fk_club_scheduled' ) ) {
		return;
	}
	$weeks = fretkeep_core_order_club_weeks( $order );
	if ( ! $weeks ) {
		return;
	}
	// Remind a few days early so the new set arrives before the old one goes dull.
	$when = time() + $weeks * WEEK_IN_SECONDS - 4 * DAY_IN_SECONDS;
	wp_schedule_single_event( $when, 'fretkeep_club_reminder', array( (int) $order_id ) );
	$order->update_meta_data( '_fk_club_scheduled', 1 );
	$order->update_meta_data( '_fk_club_next', $when );
	/* translators: %s: date */
	$order->add_order_note( sprintf( __( 'Restring Club reminder scheduled for %s.', 'fretkeep-core' ), wp_date( get_option( 'date_format' ), $when ) ) );
	$order->save();
}
add_action( 'woocommerce_order_status_processing', 'fretkeep_core_club_schedule' );
add_action( 'woocommerce_order_status_completed', 'fretkeep_core_club_schedule' );

/**
 * Cancel the reminder when an order is cancelled or refunded.
 *
 * @param int $order_id Order ID.
 */
function fretkeep_core_club_unschedule( $order_id ) {
	wp_clear_scheduled_hook( 'fretkeep_club_reminder', array( (int) $order_id ) );
	$order = wc_get_order( $order_id );
	if ( $order && $order->get_meta( '_fk_club_next' ) ) {
		$order->delete_meta_data( '_fk_club_next' );
		$order->save();
	}
}
add_action( 'woocommerce_order_status_cancelled', 'fretkeep_core_club_unschedule' );
add_action( 'woocommerce_order_status_refunded', 'fretkeep_core_club_unschedule' );

/**
 * Signed club link.
 *
 * @param WC_Order $order Order.
 * @param string   $do    reorder|stop.
 * @return string
 */
function fretkeep_core_club_link( $order, $do ) {
	return add_query_arg(
		array(
			'fk_club' => $do,
			'order'   => $order->get_id(),
			'key'     => $order->get_order_key(),
		),
		home_url( '/' )
	);
}

/**
 * Send the reminder email.
 *
 * @param int $order_id Order ID.
 */
function fretkeep_core_club_send_reminder( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_fk_club_stopped' ) || $order->has_status( array( 'cancelled', 'refunded', 'failed' ) ) ) {
		return;
	}
	$lines = array();
	foreach ( $order->get_items() as $item ) {
		if ( ! (int) $item->get_meta( '_fk_club_weeks' ) ) {
			continue;
		}
		$choice  = $item->get_meta( '_fk_choice' );
		$lines[] = $item->get_name() . ( is_array( $choice ) && ! empty( $choice['value'] ) ? ' (' . $choice['value'] . ')' : '' ) . ' × ' . $item->get_quantity();
	}
	if ( ! $lines ) {
		return;
	}
	$name = $order->get_billing_first_name();
	$html = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s,', 'fretkeep-core' ), $name ) ) . '</p>'
		. '<p>' . esc_html__( 'Your strings are due for a change. Fresh strings stay in tune longer, sound brighter and are kinder to your fingertips.', 'fretkeep-core' ) . '</p>'
		. '<div class="fk-email-box"><h3>' . esc_html__( 'Your club set', 'fretkeep-core' ) . '</h3><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $lines ) ) . '</li></ul></div>'
		/* translators: %s: discount percent */
		. '<p>' . esc_html( sprintf( __( 'One click puts the same set and gauge in your cart at the club price (%s%% off). Check out when you are ready.', 'fretkeep-core' ), number_format_i18n( fretkeep_core_club_discount() ) ) ) . '</p>'
		. '<p><a class="fk-email-btn" href="' . esc_url( fretkeep_core_club_link( $order, 'reorder' ) ) . '">' . esc_html__( 'Reorder my strings', 'fretkeep-core' ) . '</a></p>'
		. '<p style="font-size:13px">' . esc_html__( 'Changed gauge or stopped playing for a while?', 'fretkeep-core' ) . ' <a href="' . esc_url( fretkeep_core_club_link( $order, 'stop' ) ) . '">' . esc_html__( 'Stop these reminders', 'fretkeep-core' ) . '</a></p>';

	fretkeep_core_mail(
		$order->get_billing_email(),
		/* translators: %s: site name */
		sprintf( __( 'Time for fresh strings? Your Restring Club reminder from %s', 'fretkeep-core' ), get_bloginfo( 'name' ) ),
		__( 'Time to restring', 'fretkeep-core' ),
		$html
	);
	$order->delete_meta_data( '_fk_club_next' );
	$order->add_order_note( __( 'Restring Club reminder sent.', 'fretkeep-core' ) );
	$order->save();
}
add_action( 'fretkeep_club_reminder', 'fretkeep_core_club_send_reminder' );

/**
 * Handle ?fk_club=reorder|stop&order=ID&key=KEY.
 */
function fretkeep_core_club_handle_link() {
	// phpcs:disable WordPress.Security.NonceVerification -- authorised by the secret order key.
	if ( empty( $_GET['fk_club'] ) || empty( $_GET['order'] ) || empty( $_GET['key'] ) || ! fretkeep_core_has_wc() ) {
		return;
	}
	$do  = sanitize_key( wp_unslash( $_GET['fk_club'] ) );
	$id  = absint( $_GET['order'] );
	$key = sanitize_text_field( wp_unslash( $_GET['key'] ) );
	// phpcs:enable
	$shop = wc_get_page_permalink( 'shop' );

	if ( fretkeep_core_rate_limited( 'club', 20, 600 ) ) {
		wc_add_notice( __( 'Too many attempts. Please wait a few minutes and try again.', 'fretkeep-core' ), 'error' );
		wp_safe_redirect( $shop );
		exit;
	}
	$order = wc_get_order( $id );
	if ( ! $order || $order instanceof WC_Order_Refund || ! hash_equals( $order->get_order_key(), $key ) ) {
		wc_add_notice( __( 'That link has expired or is not valid. Sign in to your account to reorder.', 'fretkeep-core' ), 'error' );
		wp_safe_redirect( $shop );
		exit;
	}

	if ( 'stop' === $do ) {
		$order->update_meta_data( '_fk_club_stopped', time() );
		$order->delete_meta_data( '_fk_club_next' );
		$order->add_order_note( __( 'Customer stopped Restring Club reminders.', 'fretkeep-core' ) );
		$order->save();
		wp_clear_scheduled_hook( 'fretkeep_club_reminder', array( $id ) );
		wc_add_notice( __( 'Done. We will not send restring reminders for this order. You can rejoin from any string set.', 'fretkeep-core' ) );
		wp_safe_redirect( $shop );
		exit;
	}

	if ( 'reorder' === $do && WC()->cart ) {
		$added = 0;
		foreach ( $order->get_items() as $item ) {
			if ( ! (int) $item->get_meta( '_fk_club_weeks' ) ) {
				continue;
			}
			$product = $item->get_product();
			if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
				continue;
			}
			if ( WC()->cart->add_to_cart( $product->get_id(), max( 1, (int) $item->get_quantity() ), 0, array(), fretkeep_core_cart_data_from_item( $item ) ) ) {
				++$added;
			}
		}
		if ( $added ) {
			wc_add_notice( __( 'Your club strings are in the cart at the club price.', 'fretkeep-core' ) );
			wp_safe_redirect( wc_get_cart_url() );
		} else {
			wc_add_notice( __( 'Those strings are out of stock right now. Have a look at similar sets.', 'fretkeep-core' ), 'notice' );
			wp_safe_redirect( $shop );
		}
		exit;
	}
}
add_action( 'template_redirect', 'fretkeep_core_club_handle_link', 5 );

/**
 * Show the club status on the customer's order view.
 *
 * @param WC_Order $order Order.
 */
function fretkeep_core_club_order_view( $order ) {
	if ( ! $order instanceof WC_Order || ! fretkeep_core_order_club_weeks( $order ) ) {
		return;
	}
	$next = (int) $order->get_meta( '_fk_club_next' );
	echo '<section class="fk-club-status"><h2>' . esc_html__( 'Restring Club', 'fretkeep-core' ) . '</h2>';
	if ( $order->get_meta( '_fk_club_stopped' ) ) {
		echo '<p>' . esc_html__( 'Reminders for this order are stopped.', 'fretkeep-core' ) . '</p>';
	} elseif ( $next ) {
		/* translators: %s: date */
		echo '<p>' . esc_html( sprintf( __( 'We will email a one-click reorder link on %s.', 'fretkeep-core' ), wp_date( get_option( 'date_format' ), $next ) ) ) . '</p>';
		echo '<p><a class="button button--ghost button--sm" href="' . esc_url( fretkeep_core_club_link( $order, 'reorder' ) ) . '">' . esc_html__( 'Reorder now', 'fretkeep-core' ) . '</a> <a class="text-link" href="' . esc_url( fretkeep_core_club_link( $order, 'stop' ) ) . '">' . esc_html__( 'Stop reminders', 'fretkeep-core' ) . '</a></p>';
	} else {
		echo '<p><a class="button button--ghost button--sm" href="' . esc_url( fretkeep_core_club_link( $order, 'reorder' ) ) . '">' . esc_html__( 'Reorder at the club price', 'fretkeep-core' ) . '</a></p>';
	}
	echo '</section>';
}
add_action( 'woocommerce_order_details_after_order_table', 'fretkeep_core_club_order_view', 20 );

/**
 * Show the club status in the admin order screen.
 *
 * @param WC_Order $order Order.
 */
function fretkeep_core_club_admin_view( $order ) {
	if ( ! fretkeep_core_order_club_weeks( $order ) ) {
		return;
	}
	$next = (int) $order->get_meta( '_fk_club_next' );
	echo '<p class="form-field form-field-wide"><strong>' . esc_html__( 'Restring Club', 'fretkeep-core' ) . ':</strong><br>';
	if ( $order->get_meta( '_fk_club_stopped' ) ) {
		esc_html_e( 'Customer stopped reminders', 'fretkeep-core' );
	} elseif ( $next ) {
		/* translators: %s: date */
		echo esc_html( sprintf( __( 'Reminder on %s', 'fretkeep-core' ), wp_date( get_option( 'date_format' ), $next ) ) );
	} else {
		esc_html_e( 'Reminder sent or not yet scheduled (it is scheduled when the order is paid)', 'fretkeep-core' );
	}
	echo '</p>';
}
add_action( 'woocommerce_admin_order_data_after_order_details', 'fretkeep_core_club_admin_view' );
