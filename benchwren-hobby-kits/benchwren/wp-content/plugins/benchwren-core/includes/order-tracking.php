<?php
/**
 * Order status: a "Shipped" status with tracking fields, a shipped email, tracking in
 * My Account, and a guest lookup shortcode [benchwren_track_order]. HPOS compatible.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carriers: key => [label, tracking URL template with %s].
 *
 * @return array
 */
function benchwren_core_carriers() {
	return apply_filters(
		'benchwren_carriers',
		array(
			'usps'        => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'         => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex'       => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'         => array( 'DHL', 'https://www.dhl.com/global-en/home/tracking.html?tracking-id=%s' ),
			'royal-mail'  => array( 'Royal Mail', 'https://www.royalmail.com/track-your-item#/tracking-results/%s' ),
			'canada-post' => array( 'Canada Post', 'https://www.canadapost-postescanada.ca/track-reperage/en#/search?searchFor=%s' ),
			'other'       => array( __( 'Other', 'benchwren-core' ), '' ),
		)
	);
}

/**
 * Tracking data for an order.
 *
 * @param WC_Order $order Order.
 * @return array|null
 */
function benchwren_core_tracking( $order ) {
	$number = $order->get_meta( '_bw_tracking_number' );
	if ( ! $number ) {
		return null;
	}
	$carriers = benchwren_core_carriers();
	$carrier  = $order->get_meta( '_bw_carrier' );
	$url      = $order->get_meta( '_bw_tracking_url' );
	if ( ! $url && isset( $carriers[ $carrier ] ) && $carriers[ $carrier ][1] ) {
		$url = sprintf( $carriers[ $carrier ][1], rawurlencode( $number ) );
	}
	return array(
		'carrier' => isset( $carriers[ $carrier ] ) ? $carriers[ $carrier ][0] : $carrier,
		'number'  => $number,
		'url'     => $url,
	);
}

/* ---------------------------------------------------------------------------
 * Status
 * ------------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		register_post_status(
			'wc-shipped',
			array(
				'label'                     => _x( 'Shipped', 'Order status', 'benchwren-core' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: count */
				'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'benchwren-core' ),
			)
		);
	}
);

add_filter(
	'wc_order_statuses',
	function ( $statuses ) {
		$new = array();
		foreach ( $statuses as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'wc-processing' === $key ) {
				$new['wc-shipped'] = _x( 'Shipped', 'Order status', 'benchwren-core' );
			}
		}
		return $new;
	}
);

// Shipped orders count as paid (reports, downloads, analytics).
add_filter(
	'woocommerce_order_is_paid_statuses',
	function ( $s ) {
		$s[] = 'shipped';
		return $s;
	}
);
add_filter(
	'woocommerce_reports_order_statuses',
	function ( $s ) {
		if ( is_array( $s ) ) {
			$s[] = 'shipped';
		}
		return $s;
	}
);
add_filter(
	'woocommerce_valid_order_statuses_for_order_again',
	function ( $s ) {
		$s[] = 'shipped';
		return $s;
	}
);

/**
 * Bulk action "Change status to shipped" (legacy and HPOS screens).
 *
 * @param array $actions Actions.
 * @return array
 */
function benchwren_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'benchwren-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'benchwren_core_bulk_shipped', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'benchwren_core_bulk_shipped', 20 );

/**
 * Record when an order shipped.
 *
 * @param int $order_id Order ID.
 */
function benchwren_core_mark_shipped_time( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( $order && ! $order->get_meta( '_bw_shipped_at' ) ) {
		$order->update_meta_data( '_bw_shipped_at', time() );
		$order->save_meta_data();
	}
}
add_action( 'woocommerce_order_status_shipped', 'benchwren_core_mark_shipped_time', 5 );

/* ---------------------------------------------------------------------------
 * Shipped email
 * ------------------------------------------------------------------------- */

add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once BENCHWREN_CORE_DIR . 'includes/class-bw-email-shipped.php';
		$emails['BW_Email_Customer_Shipped'] = new BW_Email_Customer_Shipped();
		return $emails;
	}
);

add_filter(
	'woocommerce_email_actions',
	function ( $actions ) {
		$actions[] = 'woocommerce_order_status_shipped';
		return $actions;
	}
);

/* ---------------------------------------------------------------------------
 * Admin: tracking box
 * ------------------------------------------------------------------------- */

/**
 * Register the meta box on both order screens.
 */
function benchwren_core_tracking_metabox() {
	$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
	add_meta_box( 'bw_tracking', __( 'Shipment tracking', 'benchwren-core' ), 'benchwren_core_tracking_metabox_html', $screen, 'side', 'high' );
}
add_action( 'add_meta_boxes', 'benchwren_core_tracking_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function benchwren_core_tracking_metabox_html( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'bw_tracking', 'bw_tracking_nonce' );
	$carrier = $order->get_meta( '_bw_carrier' );
	echo '<p><label for="bw_carrier">' . esc_html__( 'Carrier', 'benchwren-core' ) . '</label><select id="bw_carrier" name="bw_carrier" class="widefat"><option value="">—</option>';
	foreach ( benchwren_core_carriers() as $k => $c ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $carrier, $k, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="bw_tracking_number">' . esc_html__( 'Tracking number', 'benchwren-core' ) . '</label><input type="text" class="widefat" id="bw_tracking_number" name="bw_tracking_number" value="' . esc_attr( $order->get_meta( '_bw_tracking_number' ) ) . '"></p>';
	echo '<p><label for="bw_tracking_url">' . esc_html__( 'Custom tracking URL (optional)', 'benchwren-core' ) . '</label><input type="url" class="widefat" id="bw_tracking_url" name="bw_tracking_url" value="' . esc_attr( $order->get_meta( '_bw_tracking_url' ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Save tracking, then set the order status to “Shipped” to email the customer.', 'benchwren-core' ) . '</p>';
}

/**
 * Save tracking (runs before the status change in the same request).
 *
 * @param int $order_id Order ID.
 */
function benchwren_core_tracking_save( $order_id ) {
	if ( ! isset( $_POST['bw_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bw_tracking_nonce'] ) ), 'bw_tracking' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || ! current_user_can( 'edit_shop_orders' ) ) {
		return;
	}
	$order->update_meta_data( '_bw_carrier', isset( $_POST['bw_carrier'] ) ? sanitize_key( wp_unslash( $_POST['bw_carrier'] ) ) : '' );
	$order->update_meta_data( '_bw_tracking_number', isset( $_POST['bw_tracking_number'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_tracking_number'] ) ) : '' );
	$order->update_meta_data( '_bw_tracking_url', isset( $_POST['bw_tracking_url'] ) ? esc_url_raw( wp_unslash( $_POST['bw_tracking_url'] ) ) : '' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'benchwren_core_tracking_save', 5 );

/* ---------------------------------------------------------------------------
 * Customer views
 * ------------------------------------------------------------------------- */

/**
 * Status steps for an order.
 *
 * @param WC_Order $order Order.
 * @return array [steps, current index (-1 when cancelled/failed)]
 */
function benchwren_core_order_steps( $order ) {
	$fmt     = get_option( 'date_format' );
	$created = $order->get_date_created();
	$paid    = $order->get_date_paid();
	$shipped = (int) $order->get_meta( '_bw_shipped_at' );
	$done    = $order->get_date_completed();
	$steps   = array(
		array( __( 'Order placed', 'benchwren-core' ), $created ? wc_format_datetime( $created, $fmt ) : '' ),
		array( __( 'Packing your kit', 'benchwren-core' ), $paid ? wc_format_datetime( $paid, $fmt ) : '' ),
		array( __( 'Shipped', 'benchwren-core' ), $shipped ? wp_date( $fmt, $shipped ) : '' ),
		array( __( 'Delivered', 'benchwren-core' ), $done ? wc_format_datetime( $done, $fmt ) : '' ),
	);
	$map     = array(
		'pending'    => 0,
		'on-hold'    => 0,
		'processing' => 1,
		'shipped'    => 2,
		'completed'  => 3,
	);
	$status  = $order->get_status();
	return array( $steps, isset( $map[ $status ] ) ? $map[ $status ] : -1 );
}

/**
 * Timeline + tracking HTML.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function benchwren_core_order_timeline( $order ) {
	list( $steps, $current ) = benchwren_core_order_steps( $order );
	ob_start();
	if ( $current < 0 ) {
		/* translators: %s: status */
		echo '<div class="bw-alert bw-alert--error">' . esc_html( sprintf( __( 'This order is %s. Questions? Reply to your order email and we will help.', 'benchwren-core' ), strtolower( wc_get_order_status_name( $order->get_status() ) ) ) ) . '</div>';
	} else {
		echo '<ol class="bw-timeline">';
		foreach ( $steps as $i => $step ) {
			$class = $i < $current || 3 === $current ? 'is-done' : ( $i === $current ? 'is-current' : '' );
			echo '<li class="' . esc_attr( $class ) . '"' . ( $i === $current ? ' aria-current="step"' : '' ) . '><strong>' . esc_html( $step[0] ) . '</strong>' . ( $step[1] && $i <= $current ? '<small>' . esc_html( $step[1] ) . '</small>' : '' ) . '</li>';
		}
		echo '</ol>';
	}
	$t = benchwren_core_tracking( $order );
	if ( $t ) {
		echo '<div class="bw-tracking-box"><strong>' . esc_html__( 'Tracking', 'benchwren-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ' · ';
		echo $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $t['number'] ) . '</a>' : esc_html( $t['number'] );
		echo '</div>';
	}
	return ob_get_clean();
}

/**
 * Timeline on My Account → View order and the thank-you page.
 *
 * @param WC_Order $order Order.
 */
function benchwren_core_account_timeline( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	echo '<section class="bw-track-result"><h2>' . esc_html__( 'Order progress', 'benchwren-core' ) . '</h2>' . benchwren_core_order_timeline( $order ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_order_details_before_order_table', 'benchwren_core_account_timeline' );

/**
 * [benchwren_track_order] shortcode.
 *
 * @return string
 */
function benchwren_core_track_shortcode() {
	if ( ! benchwren_core_has_wc() ) {
		return '';
	}
	$number = '';
	$email  = '';
	$error  = '';
	$order  = null;

	if ( isset( $_POST['bw_track_nonce'] ) ) {
		$number = isset( $_POST['bw_order'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_order'] ) ) : '';
		$email  = isset( $_POST['bw_email'] ) ? sanitize_email( wp_unslash( $_POST['bw_email'] ) ) : '';
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bw_track_nonce'] ) ), 'benchwren_track' ) ) {
			$error = __( 'Your session expired. Please try again.', 'benchwren-core' );
		} elseif ( benchwren_core_rate_limited( 'track', 10, 600 ) ) {
			$error = __( 'Too many lookups. Please wait a few minutes and try again.', 'benchwren-core' );
		} else {
			$id    = absint( ltrim( $number, '#' ) );
			$found = $id ? wc_get_order( $id ) : null;
			if ( $found && ! ( $found instanceof WC_Order_Refund ) && $email && 0 === strcasecmp( $found->get_billing_email(), $email ) ) {
				$order = $found;
			} else {
				$error = __( 'We could not find an order with that number and email. Check your order confirmation email and try again.', 'benchwren-core' );
			}
		}
	}

	ob_start();
	?>
	<form class="bw-form bw-track-form" method="post">
		<?php wp_nonce_field( 'benchwren_track', 'bw_track_nonce' ); ?>
		<p class="field">
			<label for="bw_order"><?php esc_html_e( 'Order number', 'benchwren-core' ); ?></label>
			<input id="bw_order" name="bw_order" type="text" inputmode="numeric" required placeholder="1042" value="<?php echo esc_attr( $number ); ?>">
		</p>
		<p class="field">
			<label for="bw_track_email"><?php esc_html_e( 'Billing email', 'benchwren-core' ); ?></label>
			<input id="bw_track_email" name="bw_email" type="email" required autocomplete="email" value="<?php echo esc_attr( $email ); ?>">
		</p>
		<p class="field"><button class="button button--accent" type="submit"><?php esc_html_e( 'Track order', 'benchwren-core' ); ?></button></p>
	</form>
	<?php
	if ( $error ) {
		echo '<div class="bw-alert bw-alert--error" role="alert" style="margin-top:1.25rem">' . esc_html( $error ) . '</div>';
	}
	if ( $order ) {
		?>
		<section class="bw-track-result" aria-live="polite">
			<div class="bw-track-head">
				<?php /* translators: %s: order number */ ?>
				<h2><?php echo esc_html( sprintf( __( 'Order #%s', 'benchwren-core' ), $order->get_order_number() ) ); ?></h2>
				<span class="badge"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span>
			</div>
			<?php echo benchwren_core_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<ul class="bw-track-items">
				<?php foreach ( $order->get_items() as $item ) : ?>
					<li><span><?php echo esc_html( $item->get_name() ); ?> × <?php echo esc_html( $item->get_quantity() ); ?></span><span><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span></li>
				<?php endforeach; ?>
				<li><strong><?php esc_html_e( 'Total', 'benchwren-core' ); ?></strong><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
			</ul>
		</section>
		<?php
	}
	return ob_get_clean();
}
add_shortcode( 'benchwren_track_order', 'benchwren_core_track_shortcode' );
