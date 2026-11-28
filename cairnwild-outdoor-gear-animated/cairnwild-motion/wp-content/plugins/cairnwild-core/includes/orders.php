<?php
/**
 * Orders: tracking fields, guest order-status lookup, order-email touches.
 *
 * Shortcode: [cairnwild_order_status]
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------- Admin tracking fields (HPOS-safe) */

/**
 * Tracking fields on the order edit screen.
 *
 * @param WC_Order $order Order.
 */
function cairnwild_order_tracking_fields( $order ) {
	wp_nonce_field( 'cairnwild_tracking', 'cairnwild_tracking_nonce' );
	?>
	<div class="cw-tracking-admin" style="clear:both;padding-top:12px">
		<h3><?php esc_html_e( 'Shipment tracking', 'cairnwild-core' ); ?></h3>
		<p class="form-field form-field-wide">
			<label for="_cw_carrier"><?php esc_html_e( 'Carrier', 'cairnwild-core' ); ?></label>
			<input type="text" id="_cw_carrier" name="_cw_carrier" value="<?php echo esc_attr( $order->get_meta( '_cw_carrier' ) ); ?>" placeholder="UPS, USPS, DHL…">
		</p>
		<p class="form-field form-field-wide">
			<label for="_cw_tracking"><?php esc_html_e( 'Tracking number', 'cairnwild-core' ); ?></label>
			<input type="text" id="_cw_tracking" name="_cw_tracking" value="<?php echo esc_attr( $order->get_meta( '_cw_tracking' ) ); ?>">
		</p>
		<p class="form-field form-field-wide">
			<label for="_cw_tracking_url"><?php esc_html_e( 'Tracking link (optional)', 'cairnwild-core' ); ?></label>
			<input type="url" id="_cw_tracking_url" name="_cw_tracking_url" value="<?php echo esc_attr( $order->get_meta( '_cw_tracking_url' ) ); ?>">
		</p>
	</div>
	<?php
}
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'cairnwild_order_tracking_fields' );

/**
 * Save tracking fields.
 *
 * @param int $order_id Order id.
 */
function cairnwild_order_tracking_save( $order_id ) {
	if ( ! isset( $_POST['cairnwild_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_tracking_nonce'] ), 'cairnwild_tracking' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_shop_orders' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$order->update_meta_data( '_cw_carrier', isset( $_POST['_cw_carrier'] ) ? sanitize_text_field( wp_unslash( $_POST['_cw_carrier'] ) ) : '' );
	$order->update_meta_data( '_cw_tracking', isset( $_POST['_cw_tracking'] ) ? sanitize_text_field( wp_unslash( $_POST['_cw_tracking'] ) ) : '' );
	$order->update_meta_data( '_cw_tracking_url', isset( $_POST['_cw_tracking_url'] ) ? esc_url_raw( wp_unslash( $_POST['_cw_tracking_url'] ) ) : '' );
	$order->save();
}
add_action( 'woocommerce_process_shop_order_meta', 'cairnwild_order_tracking_save', 50 );

/**
 * Tracking HTML block.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function cairnwild_tracking_html( $order ) {
	$number = $order->get_meta( '_cw_tracking' );
	if ( ! $number ) {
		return '';
	}
	$carrier = $order->get_meta( '_cw_carrier' );
	$url     = $order->get_meta( '_cw_tracking_url' );
	$label   = trim( $carrier . ' ' . $number );
	$value   = $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>' : esc_html( $label );
	return '<p class="cw-tracking"><strong>' . esc_html__( 'Tracking:', 'cairnwild-core' ) . '</strong> ' . $value . '</p>';
}

/**
 * Show tracking on the customer's My Account → View order / thank-you page.
 *
 * @param WC_Order $order Order.
 */
function cairnwild_order_details_tracking( $order ) {
	echo cairnwild_tracking_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_order_details_after_order_table', 'cairnwild_order_details_tracking' );

/* ---------------------------------------------------------------- Guest order lookup */

/**
 * Map WooCommerce status to a 3-step journey.
 *
 * @param string $status Status without wc- prefix.
 * @return array [step 0-3, headline]
 */
function cairnwild_order_journey( $status ) {
	switch ( $status ) {
		case 'processing':
			return array( 2, __( 'We are packing your kit.', 'cairnwild-core' ) );
		case 'completed':
			return array( 3, __( 'Your gear is on the trail to you.', 'cairnwild-core' ) );
		case 'on-hold':
			return array( 1, __( 'Order received, awaiting payment confirmation.', 'cairnwild-core' ) );
		case 'pending':
			return array( 1, __( 'Order received, awaiting payment.', 'cairnwild-core' ) );
		case 'cancelled':
			return array( 0, __( 'This order was cancelled.', 'cairnwild-core' ) );
		case 'refunded':
			return array( 0, __( 'This order was refunded.', 'cairnwild-core' ) );
		case 'failed':
			return array( 0, __( 'Payment failed. Please try again or contact us.', 'cairnwild-core' ) );
		default:
			return array( 1, wc_get_order_status_name( $status ) );
	}
}

/**
 * Order status shortcode.
 *
 * @return string
 */
function cairnwild_order_status_shortcode() {
	$order   = null;
	$error   = '';
	$number  = '';
	$email   = '';
	$posted  = isset( $_POST['cairnwild_order_lookup'] );

	if ( $posted ) {
		if ( ! isset( $_POST['cairnwild_order_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_order_nonce'] ), 'cairnwild_order_lookup' ) ) {
			$error = __( 'Your session expired. Please try again.', 'cairnwild-core' );
		} else {
			$number = isset( $_POST['order_number'] ) ? sanitize_text_field( wp_unslash( $_POST['order_number'] ) ) : '';
			$email  = isset( $_POST['order_email'] ) ? sanitize_email( wp_unslash( $_POST['order_email'] ) ) : '';

			// Simple brute-force guard: 10 lookups per IP per 10 minutes.
			$ip_key = 'cw_lookup_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x' );
			$tries  = (int) get_transient( $ip_key );
			if ( $tries >= 10 ) {
				$error = __( 'Too many attempts. Please wait a few minutes and try again.', 'cairnwild-core' );
			} else {
				set_transient( $ip_key, $tries + 1, 10 * MINUTE_IN_SECONDS );
				$order_id = absint( apply_filters( 'cairnwild_lookup_order_id', ltrim( $number, '#' ), $number ) );
				$found    = $order_id ? wc_get_order( $order_id ) : false;
				if ( $found && ! is_a( $found, 'WC_Order_Refund' ) && $email && strtolower( $found->get_billing_email() ) === strtolower( $email ) ) {
					$order = $found;
				} else {
					$error = __( 'We could not find an order matching that number and email. Check your confirmation email and try again.', 'cairnwild-core' );
				}
			}
		}
	}

	ob_start();
	?>
	<div class="cw-order-status">
		<form class="cw-form cw-order-form" method="post" action="">
			<?php wp_nonce_field( 'cairnwild_order_lookup', 'cairnwild_order_nonce' ); ?>
			<input type="hidden" name="cairnwild_order_lookup" value="1">
			<p>
				<label for="cw-order-number"><?php esc_html_e( 'Order number', 'cairnwild-core' ); ?></label>
				<input id="cw-order-number" name="order_number" type="text" inputmode="numeric" required value="<?php echo esc_attr( $number ); ?>" placeholder="#1042">
			</p>
			<p>
				<label for="cw-order-email"><?php esc_html_e( 'Billing email', 'cairnwild-core' ); ?></label>
				<input id="cw-order-email" name="order_email" type="email" required value="<?php echo esc_attr( $email ); ?>" autocomplete="email">
			</p>
			<p><button class="button alt" type="submit"><?php esc_html_e( 'Track order', 'cairnwild-core' ); ?></button></p>
			<?php if ( is_user_logged_in() ) : ?>
				<p class="cw-form__note"><?php esc_html_e( 'Signed in?', 'cairnwild-core' ); ?> <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'See all your orders', 'cairnwild-core' ); ?></a></p>
			<?php endif; ?>
		</form>

		<?php if ( $error ) : ?>
			<div class="woocommerce-error" role="alert"><?php echo esc_html( $error ); ?></div>
		<?php endif; ?>

		<?php
		if ( $order ) :
			list( $step, $headline ) = cairnwild_order_journey( $order->get_status() );
			$steps                   = array(
				1 => __( 'Order placed', 'cairnwild-core' ),
				2 => __( 'Packing', 'cairnwild-core' ),
				3 => __( 'Shipped', 'cairnwild-core' ),
			);
			?>
			<section class="cw-order-result" aria-live="polite">
				<header>
					<?php /* translators: %s: order number */ ?>
					<p class="cw-order-result__num"><?php echo esc_html( sprintf( __( 'Order #%s', 'cairnwild-core' ), $order->get_order_number() ) ); ?> · <?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></p>
					<h2><?php echo esc_html( $headline ); ?></h2>
				</header>
				<?php if ( $step > 0 ) : ?>
					<ol class="cw-timeline">
						<?php foreach ( $steps as $n => $label ) : ?>
							<li class="<?php echo esc_attr( $n <= $step ? 'is-done' : '' ); ?>"><span><?php echo absint( $n ); ?></span><?php echo esc_html( $label ); ?></li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
				<?php echo cairnwild_tracking_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<ul class="cw-order-items">
					<?php foreach ( $order->get_items() as $item ) : ?>
						<li><span><?php echo esc_html( $item->get_name() ); ?> × <?php echo absint( $item->get_quantity() ); ?></span><strong><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></strong></li>
					<?php endforeach; ?>
					<li class="cw-order-total"><span><?php esc_html_e( 'Total', 'cairnwild-core' ); ?></span><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
				</ul>
			</section>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cairnwild_order_status', 'cairnwild_order_status_shortcode' );

/* ---------------------------------------------------------------- Order emails */

/**
 * Friendly status note + tracking + lookup link at the top of customer order emails.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email object.
 */
function cairnwild_email_note( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! is_a( $order, 'WC_Order' ) ) {
		return;
	}
	$notes = array(
		'customer_processing_order' => __( 'Thanks for gearing up with us! Our team is checking and packing your kit now. Orders placed before 2 pm ship the same business day.', 'cairnwild-core' ),
		'customer_completed_order'  => __( 'Your gear has left our workshop and is on the trail to you. Before your first trip, pitch, pack or fire it up at home once so there are no surprises at the trailhead.', 'cairnwild-core' ),
		'customer_on_hold_order'    => __( 'We have your order and will start packing as soon as payment is confirmed.', 'cairnwild-core' ),
		'customer_refunded_order'   => __( 'Your refund is on its way. If something did not work for you, reply to this email; our guides love to help find the right fit.', 'cairnwild-core' ),
	);
	if ( ! isset( $notes[ $email->id ] ) ) {
		return;
	}
	$status_url = cairnwild_core_page_url( 'order-status' );
	$tracking   = trim( $order->get_meta( '_cw_carrier' ) . ' ' . $order->get_meta( '_cw_tracking' ) );

	if ( $plain_text ) {
		echo "\n" . esc_html( $notes[ $email->id ] ) . "\n";
		if ( $tracking ) {
			echo esc_html__( 'Tracking:', 'cairnwild-core' ) . ' ' . esc_html( $tracking ) . "\n";
		}
		echo esc_html__( 'Track your order:', 'cairnwild-core' ) . ' ' . esc_url( $status_url ) . "\n\n";
		return;
	}
	echo '<div style="background:#f3ede1;border-left:4px solid #e2622b;border-radius:8px;padding:16px 18px;margin:0 0 24px;color:#1b211e">';
	echo '<p style="margin:0 0 8px">' . esc_html( $notes[ $email->id ] ) . '</p>';
	if ( $tracking ) {
		echo '<p style="margin:0 0 8px"><strong>' . esc_html__( 'Tracking:', 'cairnwild-core' ) . '</strong> ' . esc_html( $tracking ) . '</p>';
	}
	echo '<p style="margin:0"><a href="' . esc_url( $status_url ) . '" style="color:#1e3a2f;font-weight:bold">' . esc_html__( 'Track your order →', 'cairnwild-core' ) . '</a></p>';
	echo '</div>';
}
add_action( 'woocommerce_email_before_order_table', 'cairnwild_email_note', 5, 4 );

/**
 * Review request block in completed-order emails (fuels product reviews).
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function cairnwild_email_review_ask( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || 'customer_completed_order' !== $email->id ) {
		return;
	}
	$links = array();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		if ( $product ) {
			$links[ $product->get_name() ] = get_permalink( $product->get_parent_id() ? $product->get_parent_id() : $product->get_id() ) . '#reviews';
		}
	}
	if ( ! $links ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Back from your trip? Leave a quick review:', 'cairnwild-core' ) . "\n";
		foreach ( $links as $name => $url ) {
			echo '- ' . esc_html( $name ) . ': ' . esc_url( $url ) . "\n";
		}
		return;
	}
	echo '<h2>' . esc_html__( 'Back from your trip?', 'cairnwild-core' ) . '</h2><p>' . esc_html__( 'Honest reviews help other hikers choose well. Tell us how it went:', 'cairnwild-core' ) . '</p><ul>';
	foreach ( $links as $name => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></li>';
	}
	echo '</ul>';
}
add_action( 'woocommerce_email_after_order_table', 'cairnwild_email_review_ask', 20, 4 );
