<?php
/**
 * Order status: adds a "Shipped" status with carrier + tracking number, a visual
 * progress timeline for customers and a [lullhaven_order_status] page.
 * Works with both legacy post storage and HPOS.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/* --------------------------------------------------------------------------
 * Register "Shipped" status
 * ------------------------------------------------------------------------ */

add_action(
	'init',
	function () {
		register_post_status(
			'wc-shipped',
			array(
				'label'                     => _x( 'Shipped', 'Order status', 'lullhaven-core' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: number of orders */
				'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'lullhaven-core' ),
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
				$new['wc-shipped'] = _x( 'Shipped', 'Order status', 'lullhaven-core' );
			}
		}
		return $new;
	}
);

// Shipped orders are paid orders (reports, downloads, "order again").
add_filter(
	'woocommerce_order_is_paid_statuses',
	function ( $statuses ) {
		$statuses[] = 'shipped';
		return $statuses;
	}
);
add_filter(
	'woocommerce_reports_order_statuses',
	function ( $statuses ) {
		if ( is_array( $statuses ) && in_array( 'completed', $statuses, true ) ) {
			$statuses[] = 'shipped';
		}
		return $statuses;
	}
);
add_filter(
	'woocommerce_valid_order_statuses_for_order_again',
	function ( $statuses ) {
		$statuses[] = 'shipped';
		return $statuses;
	}
);

// Bulk action "Change status to shipped" on both order screens (WooCommerce handles mark_* actions).
foreach ( array( 'bulk_actions-edit-shop_order', 'bulk_actions-woocommerce_page_wc-orders' ) as $lhc_hook ) {
	add_filter(
		$lhc_hook,
		function ( $actions ) {
			$actions['mark_shipped'] = __( 'Change status to shipped', 'lullhaven-core' );
			return $actions;
		},
		20
	);
}

/* --------------------------------------------------------------------------
 * Tracking info meta box (legacy + HPOS)
 * ------------------------------------------------------------------------ */

/**
 * Supported carriers and their tracking URL patterns.
 *
 * @return array
 */
function lhc_carriers() {
	return apply_filters(
		'lhc_carriers',
		array(
			'usps'  => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'   => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex' => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'   => array( 'DHL', 'https://www.dhl.com/global-en/home/tracking/tracking-express.html?submit=1&tracking-id=%s' ),
			'other' => array( __( 'Other / local courier', 'lullhaven-core' ), '' ),
		)
	);
}

/**
 * Tracking data for an order.
 *
 * @param WC_Order $order Order.
 * @return array{carrier:string, number:string, url:string, label:string}
 */
function lhc_get_tracking( $order ) {
	$carrier  = (string) $order->get_meta( '_lh_carrier' );
	$number   = (string) $order->get_meta( '_lh_tracking_number' );
	$custom   = (string) $order->get_meta( '_lh_tracking_url' );
	$carriers = lhc_carriers();
	$url      = $custom;
	if ( ! $url && $number && isset( $carriers[ $carrier ] ) && $carriers[ $carrier ][1] ) {
		$url = sprintf( $carriers[ $carrier ][1], rawurlencode( $number ) );
	}
	return array(
		'carrier' => $carrier,
		'number'  => $number,
		'url'     => $url,
		'label'   => isset( $carriers[ $carrier ] ) ? $carriers[ $carrier ][0] : '',
	);
}

add_action(
	'add_meta_boxes',
	function () {
		$screen = 'shop_order';
		if ( class_exists( '\Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController' ) && function_exists( 'wc_get_container' ) ) {
			$controller = wc_get_container()->get( \Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController::class );
			if ( $controller->custom_orders_table_usage_is_enabled() ) {
				$screen = wc_get_page_screen_id( 'shop-order' );
			}
		}
		add_meta_box( 'lh_tracking', __( 'Shipment tracking', 'lullhaven-core' ), 'lhc_tracking_meta_box', $screen, 'side', 'high' );
	}
);

/**
 * Tracking meta box.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function lhc_tracking_meta_box( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	$t = lhc_get_tracking( $order );
	?>
	<p>
		<label for="lh_carrier"><?php esc_html_e( 'Carrier', 'lullhaven-core' ); ?></label><br>
		<select id="lh_carrier" name="lh_carrier" style="width:100%">
			<option value=""><?php esc_html_e( '— Select —', 'lullhaven-core' ); ?></option>
			<?php foreach ( lhc_carriers() as $key => $carrier ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $t['carrier'], $key ); ?>><?php echo esc_html( $carrier[0] ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="lh_tracking_number"><?php esc_html_e( 'Tracking number', 'lullhaven-core' ); ?></label>
		<input type="text" id="lh_tracking_number" name="lh_tracking_number" style="width:100%" value="<?php echo esc_attr( $t['number'] ); ?>">
	</p>
	<p>
		<label for="lh_tracking_url"><?php esc_html_e( 'Custom tracking URL (optional)', 'lullhaven-core' ); ?></label>
		<input type="url" id="lh_tracking_url" name="lh_tracking_url" style="width:100%" value="<?php echo esc_attr( (string) $order->get_meta( '_lh_tracking_url' ) ); ?>">
	</p>
	<p class="description"><?php esc_html_e( 'Set the order status to “Shipped” to email the customer these details.', 'lullhaven-core' ); ?></p>
	<?php
}

add_action(
	'woocommerce_process_shop_order_meta',
	function ( $order_id ) {
		// Nonce verified by WooCommerce before this action.
		$order = wc_get_order( $order_id );
		if ( ! $order || ! isset( $_POST['lh_tracking_number'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}
		$carrier = isset( $_POST['lh_carrier'] ) ? sanitize_key( wp_unslash( $_POST['lh_carrier'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->update_meta_data( '_lh_carrier', array_key_exists( $carrier, lhc_carriers() ) ? $carrier : '' );
		$order->update_meta_data( '_lh_tracking_number', sanitize_text_field( wp_unslash( $_POST['lh_tracking_number'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->update_meta_data( '_lh_tracking_url', isset( $_POST['lh_tracking_url'] ) ? esc_url_raw( wp_unslash( $_POST['lh_tracking_url'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->save_meta_data();
	},
	5 // Before WooCommerce saves status changes (priority 10+), so the shipped email includes tracking.
);

/* --------------------------------------------------------------------------
 * Customer-facing timeline
 * ------------------------------------------------------------------------ */

/**
 * Timeline markup for an order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function lhc_order_timeline( $order ) {
	$status = $order->get_status();
	$steps  = array(
		'placed'     => __( 'Order placed', 'lullhaven-core' ),
		'processing' => __( 'Packing with care', 'lullhaven-core' ),
		'shipped'    => __( 'On its way', 'lullhaven-core' ),
		'completed'  => __( 'Delivered', 'lullhaven-core' ),
	);
	$map    = array(
		'pending'    => 0,
		'on-hold'    => 0,
		'processing' => 1,
		'shipped'    => 2,
		'completed'  => 3,
	);
	$t      = lhc_get_tracking( $order );
	ob_start();

	if ( in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		echo '<div class="lh-alert lh-alert--neutral"><p>' . esc_html(
			sprintf(
				/* translators: %s: order status */
				__( 'This order is %s. Questions? Reply to your order email and a real person will help.', 'lullhaven-core' ),
				strtolower( wc_get_order_status_name( $status ) )
			)
		) . '</p></div>';
		return ob_get_clean();
	}

	$current = isset( $map[ $status ] ) ? $map[ $status ] : 0;
	?>
	<div class="lh-timeline-wrap">
		<ol class="lh-timeline" aria-label="<?php esc_attr_e( 'Order progress', 'lullhaven-core' ); ?>">
			<?php
			$i = 0;
			foreach ( $steps as $key => $label ) :
				$state = $i < $current ? 'done' : ( $i === $current ? 'current' : 'todo' );
				?>
				<li class="lh-timeline__step is-<?php echo esc_attr( $state ); ?>" <?php echo 'current' === $state ? 'aria-current="step"' : ''; ?>>
					<span class="lh-timeline__dot"><?php echo 'todo' !== $state ? lhc_icon( 'check' ) : ''; // phpcs:ignore ?></span>
					<span class="lh-timeline__label"><?php echo esc_html( $label ); ?></span>
					<?php if ( 'placed' === $key && $order->get_date_created() ) : ?>
						<span class="lh-timeline__date"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
					<?php elseif ( 'completed' === $key && $order->get_date_completed() ) : ?>
						<span class="lh-timeline__date"><?php echo esc_html( wc_format_datetime( $order->get_date_completed() ) ); ?></span>
					<?php endif; ?>
				</li>
				<?php
				$i++;
			endforeach;
			?>
		</ol>
		<?php if ( $t['number'] ) : ?>
			<p class="lh-tracking">
				<?php echo lhc_icon( 'truck' ); // phpcs:ignore ?>
				<span>
					<?php
					/* translators: 1: carrier, 2: tracking number */
					echo esc_html( sprintf( __( '%1$s tracking: %2$s', 'lullhaven-core' ), $t['label'] ? $t['label'] : __( 'Carrier', 'lullhaven-core' ), $t['number'] ) );
					?>
				</span>
				<?php if ( $t['url'] ) : ?>
					<a class="button lh-btn lh-btn--small" href="<?php echo esc_url( $t['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Track package', 'lullhaven-core' ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

add_action(
	'woocommerce_view_order',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( $order ) {
			echo lhc_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	},
	5
);

add_action(
	'woocommerce_thankyou',
	function ( $order_id ) {
		$order = $order_id ? wc_get_order( $order_id ) : false;
		if ( ! $order || $order->has_status( 'failed' ) ) {
			return;
		}
		echo '<section class="lh-thankyou-next"><h2>' . esc_html__( 'What happens next', 'lullhaven-core' ) . '</h2>';
		echo lhc_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<p>' . esc_html__( 'We hand-check every order before it ships and email you tracking as soon as it’s on its way.', 'lullhaven-core' ) . '</p></section>';
	},
	5
);

// Note: WooCommerce's order-tracking result template also fires woocommerce_view_order,
// so the timeline above appears there too — no separate woocommerce_track_order hook needed.

/**
 * Shortcode: [lullhaven_order_status]
 * Logged-in customers see recent orders with progress; guests get the order + email lookup form.
 *
 * @return string
 */
function lhc_order_status_shortcode() {
	if ( ! lhc_wc_active() ) {
		return '';
	}
	ob_start();
	echo '<div class="lh-order-status">';
	if ( is_user_logged_in() ) {
		$orders = wc_get_orders(
			array(
				'customer_id' => get_current_user_id(),
				'limit'       => 5,
				'orderby'     => 'date',
				'order'       => 'DESC',
			)
		);
		if ( $orders ) {
			echo '<h2>' . esc_html__( 'Your recent orders', 'lullhaven-core' ) . '</h2>';
			foreach ( $orders as $order ) {
				echo '<article class="lh-order-card">';
				echo '<header class="lh-order-card__head"><h3>';
				/* translators: %s: order number */
				echo esc_html( sprintf( __( 'Order #%s', 'lullhaven-core' ), $order->get_order_number() ) );
				echo '</h3><span class="lh-status-pill lh-status-pill--' . esc_attr( $order->get_status() ) . '">' . esc_html( wc_get_order_status_name( $order->get_status() ) ) . '</span>';
				echo '<a href="' . esc_url( $order->get_view_order_url() ) . '">' . esc_html__( 'View details', 'lullhaven-core' ) . '</a></header>';
				echo lhc_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</article>';
			}
			echo '<h2 class="lh-order-status__lookup">' . esc_html__( 'Look up another order', 'lullhaven-core' ) . '</h2>';
		}
	}
	echo do_shortcode( '[woocommerce_order_tracking]' );
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'lullhaven_order_status', 'lhc_order_status_shortcode' );
