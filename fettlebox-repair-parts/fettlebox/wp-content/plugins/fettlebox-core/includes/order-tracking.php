<?php
/**
 * Order status: a "Shipped" status with carrier tracking, a progress timeline in
 * My Account and a guest order lookup. [fettlebox_track_order]
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carriers and tracking URL patterns (%s = tracking number).
 *
 * @return array<string,array{label:string,url:string}>
 */
function fettlebox_core_carriers() {
	return apply_filters(
		'fettlebox_carriers',
		array(
			'usps'      => array(
				'label' => 'USPS',
				'url'   => 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s',
			),
			'ups'       => array(
				'label' => 'UPS',
				'url'   => 'https://www.ups.com/track?tracknum=%s',
			),
			'fedex'     => array(
				'label' => 'FedEx',
				'url'   => 'https://www.fedex.com/fedextrack/?trknbr=%s',
			),
			'dhl'       => array(
				'label' => 'DHL',
				'url'   => 'https://www.dhl.com/global-en/home/tracking/tracking-express.html?tracking-id=%s',
			),
			'royalmail' => array(
				'label' => 'Royal Mail',
				'url'   => 'https://www.royalmail.com/track-your-item#/tracking-results/%s',
			),
			'canadapost' => array(
				'label' => 'Canada Post',
				'url'   => 'https://www.canadapost-postescanada.ca/track-reperage/en#/search?searchFor=%s',
			),
			'other'     => array(
				'label' => __( 'Other carrier', 'fettlebox-core' ),
				'url'   => '',
			),
		)
	);
}

/**
 * Tracking details for an order.
 *
 * @param WC_Order $order Order.
 * @return array{carrier:string,number:string,url:string}|null
 */
function fettlebox_core_tracking( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return null;
	}
	$num = (string) $order->get_meta( '_fb_tracking_number' );
	if ( '' === $num ) {
		return null;
	}
	$carriers = fettlebox_core_carriers();
	$key      = (string) $order->get_meta( '_fb_tracking_carrier' );
	$c        = isset( $carriers[ $key ] ) ? $carriers[ $key ] : $carriers['other'];
	return array(
		'carrier' => $c['label'],
		'number'  => $num,
		'url'     => $c['url'] ? sprintf( $c['url'], rawurlencode( $num ) ) : '',
	);
}

/**
 * Register the status.
 */
add_action(
	'init',
	function () {
		register_post_status(
			'wc-shipped',
			array(
				'label'                     => _x( 'Shipped', 'Order status', 'fettlebox-core' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: count */
				'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'fettlebox-core' ),
			)
		);
	}
);

add_filter(
	'wc_order_statuses',
	function ( $statuses ) {
		$out = array();
		foreach ( $statuses as $k => $v ) {
			$out[ $k ] = $v;
			if ( 'wc-processing' === $k ) {
				$out['wc-shipped'] = _x( 'Shipped', 'Order status', 'fettlebox-core' );
			}
		}
		return $out;
	}
);

// Shipped orders are paid orders for reports, downloads and analytics.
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
 * "Change status to shipped" bulk action (WooCommerce handles mark_* itself).
 *
 * @param array $actions Actions.
 * @return array
 */
function fettlebox_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'fettlebox-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'fettlebox_core_bulk_shipped', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'fettlebox_core_bulk_shipped', 20 );

/**
 * Remember when it shipped.
 *
 * @param int $order_id Order ID.
 */
function fettlebox_core_mark_shipped_time( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( $order && ! $order->get_meta( '_fb_shipped_at' ) ) {
		$order->update_meta_data( '_fb_shipped_at', time() );
		$order->save_meta_data();
	}
}
add_action( 'woocommerce_order_status_shipped', 'fettlebox_core_mark_shipped_time', 5 );

/**
 * Register the email and its trigger action.
 */
add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once FETTLEBOX_CORE_DIR . 'includes/class-fettlebox-email-shipped.php';
		$emails['Fettlebox_Email_Shipped'] = new Fettlebox_Email_Shipped();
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

/**
 * Tracking metabox (legacy and HPOS order screens).
 */
add_action(
	'add_meta_boxes',
	function () {
		$screens = array( 'shop_order' );
		if ( function_exists( 'wc_get_page_screen_id' ) ) {
			$screens[] = wc_get_page_screen_id( 'shop-order' );
		}
		foreach ( array_unique( $screens ) as $screen ) {
			add_meta_box( 'fettlebox_tracking', __( 'Shipment tracking', 'fettlebox-core' ), 'fettlebox_core_tracking_metabox', $screen, 'side', 'high' );
		}
	}
);

/**
 * Metabox HTML.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function fettlebox_core_tracking_metabox( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	if ( ! $order ) {
		return;
	}
	$carrier = (string) $order->get_meta( '_fb_tracking_carrier' );
	?>
	<p>
		<label for="fb_tracking_carrier"><?php esc_html_e( 'Carrier', 'fettlebox-core' ); ?></label><br>
		<select name="fb_tracking_carrier" id="fb_tracking_carrier" style="width:100%">
			<?php foreach ( fettlebox_core_carriers() as $k => $c ) : ?>
				<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $carrier, $k ); ?>><?php echo esc_html( $c['label'] ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="fb_tracking_number"><?php esc_html_e( 'Tracking number', 'fettlebox-core' ); ?></label><br>
		<input type="text" name="fb_tracking_number" id="fb_tracking_number" value="<?php echo esc_attr( $order->get_meta( '_fb_tracking_number' ) ); ?>" style="width:100%">
	</p>
	<p class="description"><?php esc_html_e( 'Save the number, then set the status to Shipped: the customer gets a "your parts have shipped" email with the tracking link.', 'fettlebox-core' ); ?></p>
	<?php
}

/**
 * Save tracking (runs before WooCommerce saves the status, so the email has it).
 *
 * @param int $order_id Order ID.
 */
function fettlebox_core_tracking_save( $order_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified by WooCommerce.
	if ( ! isset( $_POST['fb_tracking_number'] ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$order->update_meta_data( '_fb_tracking_number', sanitize_text_field( wp_unslash( $_POST['fb_tracking_number'] ) ) );
	$carrier = isset( $_POST['fb_tracking_carrier'] ) ? sanitize_key( wp_unslash( $_POST['fb_tracking_carrier'] ) ) : 'other';
	// phpcs:enable
	$order->update_meta_data( '_fb_tracking_carrier', array_key_exists( $carrier, fettlebox_core_carriers() ) ? $carrier : 'other' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'fettlebox_core_tracking_save', 5 );

/**
 * Timeline steps with state.
 *
 * @param WC_Order $order Order.
 * @return array<int,array{label:string,state:string,date:string}>
 */
function fettlebox_core_order_steps( $order ) {
	$status = $order->get_status();
	$map    = array(
		'pending'    => 0,
		'on-hold'    => 0,
		'processing' => 1,
		'shipped'    => 2,
		'completed'  => 3,
	);
	$at     = isset( $map[ $status ] ) ? $map[ $status ] : -1;
	$dates  = array(
		$order->get_date_created(),
		$order->get_date_paid(),
		$order->get_meta( '_fb_shipped_at' ) ? new WC_DateTime( '@' . (int) $order->get_meta( '_fb_shipped_at' ) ) : null,
		$order->get_date_completed(),
	);
	$labels = array(
		__( 'Order placed', 'fettlebox-core' ),
		__( 'Picked & packed', 'fettlebox-core' ),
		__( 'Shipped', 'fettlebox-core' ),
		__( 'Delivered', 'fettlebox-core' ),
	);
	$steps  = array();
	foreach ( $labels as $i => $label ) {
		$steps[] = array(
			'label' => $label,
			'state' => $i < $at ? 'done' : ( $i === $at ? 'current' : 'todo' ),
			'date'  => ( $i <= $at && $dates[ $i ] ) ? wc_format_datetime( $dates[ $i ] ) : '',
		);
	}
	return $steps;
}

/**
 * Timeline HTML.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function fettlebox_core_order_timeline( $order ) {
	$status = $order->get_status();
	ob_start();
	echo '<div class="fb-timeline-wrap">';
	if ( in_array( $status, array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		/* translators: %s: status */
		echo '<p class="fb-notice fb-notice--error">' . esc_html( sprintf( __( 'This order is %s.', 'fettlebox-core' ), wc_get_order_status_name( $status ) ) ) . '</p>';
	} else {
		echo '<ol class="fb-timeline">';
		foreach ( fettlebox_core_order_steps( $order ) as $s ) {
			printf(
				'<li class="is-%1$s"%4$s><span class="fb-timeline__dot" aria-hidden="true"></span><span class="fb-timeline__label">%2$s</span><span class="fb-timeline__date">%3$s</span></li>',
				esc_attr( $s['state'] ),
				esc_html( $s['label'] ),
				esc_html( $s['date'] ),
				'current' === $s['state'] ? ' aria-current="step"' : ''
			);
		}
		echo '</ol>';
	}
	$t = fettlebox_core_tracking( $order );
	if ( $t ) {
		echo '<p class="fb-tracking">' . esc_html( $t['carrier'] ) . ' <code>' . esc_html( $t['number'] ) . '</code>';
		if ( $t['url'] ) {
			echo ' <a class="button" href="' . esc_url( $t['url'] ) . '" target="_blank" rel="noopener">' . esc_html__( 'Track parcel', 'fettlebox-core' ) . '</a>';
		}
		echo '</p>';
	}
	echo '</div>';
	return ob_get_clean();
}

add_action(
	'woocommerce_order_details_before_order_table',
	function ( $order ) {
		echo fettlebox_core_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

/**
 * [fettlebox_track_order] guest lookup by order number + billing email.
 *
 * @return string
 */
function fettlebox_core_track_shortcode() {
	if ( ! fettlebox_core_has_wc() ) {
		return '';
	}
	$result = '';
	$error  = '';
	$num    = '';
	$email  = '';
	if ( isset( $_POST['fb_track'] ) ) {
		$num   = isset( $_POST['fb_order'] ) ? sanitize_text_field( wp_unslash( $_POST['fb_order'] ) ) : '';
		$email = isset( $_POST['fb_email'] ) ? sanitize_email( wp_unslash( $_POST['fb_email'] ) ) : '';
		if ( ! isset( $_POST['_fbtrack'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_fbtrack'] ) ), 'fettlebox_track' ) ) {
			$error = __( 'Your session expired. Please try again.', 'fettlebox-core' );
		} elseif ( fettlebox_core_rate_limited( 'track', 10, 10 * MINUTE_IN_SECONDS ) ) {
			$error = __( 'Too many attempts. Please wait ten minutes and try again.', 'fettlebox-core' );
		} else {
			$order = wc_get_order( absint( ltrim( $num, '#' ) ) );
			if ( $order && ! $order instanceof WC_Order_Refund && $email && 0 === strcasecmp( $order->get_billing_email(), $email ) ) {
				ob_start();
				?>
				<div class="fb-track-result">
					<?php /* translators: 1: order number, 2: date */ ?>
					<h3><?php echo esc_html( sprintf( __( 'Order #%1$s · placed %2$s', 'fettlebox-core' ), $order->get_order_number(), wc_format_datetime( $order->get_date_created() ) ) ); ?></h3>
					<?php echo fettlebox_core_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<ul class="fb-track-items">
						<?php foreach ( $order->get_items() as $item ) : ?>
							<li><?php echo esc_html( $item->get_name() ); ?> <span>× <?php echo esc_html( $item->get_quantity() ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php
				$result = ob_get_clean();
			} else {
				$error = __( 'We could not find an order with that number and email. Check your confirmation email and try again.', 'fettlebox-core' );
			}
		}
	}
	ob_start();
	?>
	<div class="fb-track">
		<form method="post" class="fb-form fb-track__form">
			<?php wp_nonce_field( 'fettlebox_track', '_fbtrack' ); ?>
			<input type="hidden" name="fb_track" value="1">
			<div class="fb-row">
				<p class="fb-field"><label for="fb_order"><?php esc_html_e( 'Order number', 'fettlebox-core' ); ?></label><input type="text" id="fb_order" name="fb_order" value="<?php echo esc_attr( $num ); ?>" inputmode="numeric" required class="fb-mono"></p>
				<p class="fb-field"><label for="fb_track_email"><?php esc_html_e( 'Billing email', 'fettlebox-core' ); ?></label><input type="email" id="fb_track_email" name="fb_email" value="<?php echo esc_attr( $email ); ?>" autocomplete="email" required></p>
			</div>
			<button type="submit" class="button"><?php esc_html_e( 'Track order', 'fettlebox-core' ); ?></button>
		</form>
		<?php if ( $error ) : ?>
			<p class="fb-notice fb-notice--error" role="alert"><?php echo esc_html( $error ); ?></p>
		<?php endif; ?>
		<?php echo $result; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fettlebox_track_order', 'fettlebox_core_track_shortcode' );
