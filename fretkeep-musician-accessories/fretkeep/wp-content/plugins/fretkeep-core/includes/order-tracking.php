<?php
/**
 * Order status: a "Shipped" status with tracking fields, a shipped email, tracking in
 * My Account, and a guest lookup shortcode [fretkeep_track_order]. HPOS compatible.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carriers: key => [label, tracking URL template with %s].
 *
 * @return array
 */
function fretkeep_core_carriers() {
	return apply_filters(
		'fretkeep_carriers',
		array(
			'usps'        => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'         => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex'       => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'         => array( 'DHL', 'https://www.dhl.com/global-en/home/tracking.html?tracking-id=%s' ),
			'royal-mail'  => array( 'Royal Mail', 'https://www.royalmail.com/track-your-item#/tracking-results/%s' ),
			'canada-post' => array( 'Canada Post', 'https://www.canadapost-postescanada.ca/track-reperage/en#/search?searchFor=%s' ),
			'other'       => array( __( 'Other', 'fretkeep-core' ), '' ),
		)
	);
}

/**
 * Tracking data for an order.
 *
 * @param WC_Order $order Order.
 * @return array|null
 */
function fretkeep_core_tracking( $order ) {
	$number = $order->get_meta( '_fk_tracking_number' );
	if ( ! $number ) {
		return null;
	}
	$carriers = fretkeep_core_carriers();
	$carrier  = $order->get_meta( '_fk_carrier' );
	$url      = $order->get_meta( '_fk_tracking_url' );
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
				'label'                     => _x( 'Shipped', 'Order status', 'fretkeep-core' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: count */
				'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'fretkeep-core' ),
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
				$new['wc-shipped'] = _x( 'Shipped', 'Order status', 'fretkeep-core' );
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
function fretkeep_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'fretkeep-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'fretkeep_core_bulk_shipped', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'fretkeep_core_bulk_shipped', 20 );

/**
 * Record when an order shipped.
 *
 * @param int $order_id Order ID.
 */
function fretkeep_core_mark_shipped_time( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( $order && ! $order->get_meta( '_fk_shipped_at' ) ) {
		$order->update_meta_data( '_fk_shipped_at', time() );
		$order->save_meta_data();
	}
}
add_action( 'woocommerce_order_status_shipped', 'fretkeep_core_mark_shipped_time', 5 );

/* ---------------------------------------------------------------------------
 * Shipped email
 * ------------------------------------------------------------------------- */

add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once FRETKEEP_CORE_DIR . 'includes/class-fk-email-shipped.php';
		$emails['FK_Email_Customer_Shipped'] = new FK_Email_Customer_Shipped();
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
function fretkeep_core_tracking_metabox() {
	$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
	add_meta_box( 'fk_tracking', __( 'Shipment tracking', 'fretkeep-core' ), 'fretkeep_core_tracking_metabox_html', $screen, 'side', 'high' );
}
add_action( 'add_meta_boxes', 'fretkeep_core_tracking_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function fretkeep_core_tracking_metabox_html( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'fk_tracking', 'fk_tracking_nonce' );
	$carrier = $order->get_meta( '_fk_carrier' );
	echo '<p><label for="fk_carrier">' . esc_html__( 'Carrier', 'fretkeep-core' ) . '</label><select id="fk_carrier" name="fk_carrier" class="widefat"><option value="">—</option>';
	foreach ( fretkeep_core_carriers() as $k => $c ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $carrier, $k, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="fk_tracking_number">' . esc_html__( 'Tracking number', 'fretkeep-core' ) . '</label><input type="text" class="widefat" id="fk_tracking_number" name="fk_tracking_number" value="' . esc_attr( $order->get_meta( '_fk_tracking_number' ) ) . '"></p>';
	echo '<p><label for="fk_tracking_url">' . esc_html__( 'Custom tracking URL (optional)', 'fretkeep-core' ) . '</label><input type="url" class="widefat" id="fk_tracking_url" name="fk_tracking_url" value="' . esc_attr( $order->get_meta( '_fk_tracking_url' ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Save tracking, then set the order status to “Shipped” to email the customer.', 'fretkeep-core' ) . '</p>';
}

/**
 * Save tracking (runs before the status change in the same request).
 *
 * @param int $order_id Order ID.
 */
function fretkeep_core_tracking_save( $order_id ) {
	if ( ! isset( $_POST['fk_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fk_tracking_nonce'] ) ), 'fk_tracking' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || ! current_user_can( 'edit_shop_orders' ) ) {
		return;
	}
	$order->update_meta_data( '_fk_carrier', isset( $_POST['fk_carrier'] ) ? sanitize_key( wp_unslash( $_POST['fk_carrier'] ) ) : '' );
	$order->update_meta_data( '_fk_tracking_number', isset( $_POST['fk_tracking_number'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_tracking_number'] ) ) : '' );
	$order->update_meta_data( '_fk_tracking_url', isset( $_POST['fk_tracking_url'] ) ? esc_url_raw( wp_unslash( $_POST['fk_tracking_url'] ) ) : '' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'fretkeep_core_tracking_save', 5 );

/* ---------------------------------------------------------------------------
 * Customer views
 * ------------------------------------------------------------------------- */

/**
 * Status steps for an order.
 *
 * @param WC_Order $order Order.
 * @return array [steps, current index (-1 when cancelled/failed)]
 */
function fretkeep_core_order_steps( $order ) {
	$fmt     = get_option( 'date_format' );
	$created = $order->get_date_created();
	$paid    = $order->get_date_paid();
	$shipped = (int) $order->get_meta( '_fk_shipped_at' );
	$done    = $order->get_date_completed();
	$steps   = array(
		array( __( 'Order placed', 'fretkeep-core' ), $created ? wc_format_datetime( $created, $fmt ) : '' ),
		array( __( 'Packing', 'fretkeep-core' ), $paid ? wc_format_datetime( $paid, $fmt ) : '' ),
		array( __( 'Shipped', 'fretkeep-core' ), $shipped ? wp_date( $fmt, $shipped ) : '' ),
		array( __( 'Delivered', 'fretkeep-core' ), $done ? wc_format_datetime( $done, $fmt ) : '' ),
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
function fretkeep_core_order_timeline( $order ) {
	list( $steps, $current ) = fretkeep_core_order_steps( $order );
	ob_start();
	if ( $current < 0 ) {
		/* translators: %s: status */
		echo '<div class="fk-alert fk-alert--error">' . esc_html( sprintf( __( 'This order is %s. Questions? Reply to your order email and we will help.', 'fretkeep-core' ), strtolower( wc_get_order_status_name( $order->get_status() ) ) ) ) . '</div>';
	} else {
		echo '<ol class="fk-timeline">';
		foreach ( $steps as $i => $step ) {
			$class = $i < $current || 3 === $current ? 'is-done' : ( $i === $current ? 'is-current' : '' );
			echo '<li class="' . esc_attr( $class ) . '"' . ( $i === $current ? ' aria-current="step"' : '' ) . '><strong>' . esc_html( $step[0] ) . '</strong>' . ( $step[1] && $i <= $current ? '<small>' . esc_html( $step[1] ) . '</small>' : '' ) . '</li>';
		}
		echo '</ol>';
	}
	$t = fretkeep_core_tracking( $order );
	if ( $t ) {
		echo '<div class="fk-tracking-box"><strong>' . esc_html__( 'Tracking', 'fretkeep-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ' · ';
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
function fretkeep_core_account_timeline( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	echo '<section class="fk-track-result"><h2>' . esc_html__( 'Order progress', 'fretkeep-core' ) . '</h2>' . fretkeep_core_order_timeline( $order ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_order_details_before_order_table', 'fretkeep_core_account_timeline' );

/**
 * [fretkeep_track_order] shortcode.
 *
 * @return string
 */
function fretkeep_core_track_shortcode() {
	if ( ! fretkeep_core_has_wc() ) {
		return '';
	}
	$number = '';
	$email  = '';
	$error  = '';
	$order  = null;

	if ( isset( $_POST['fk_track_nonce'] ) ) {
		$number = isset( $_POST['fk_order'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_order'] ) ) : '';
		$email  = isset( $_POST['fk_email'] ) ? sanitize_email( wp_unslash( $_POST['fk_email'] ) ) : '';
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fk_track_nonce'] ) ), 'fretkeep_track' ) ) {
			$error = __( 'Your session expired. Please try again.', 'fretkeep-core' );
		} elseif ( fretkeep_core_rate_limited( 'track', 10, 600 ) ) {
			$error = __( 'Too many lookups. Please wait a few minutes and try again.', 'fretkeep-core' );
		} else {
			$id    = absint( ltrim( $number, '#' ) );
			$found = $id ? wc_get_order( $id ) : null;
			if ( $found && ! ( $found instanceof WC_Order_Refund ) && $email && 0 === strcasecmp( $found->get_billing_email(), $email ) ) {
				$order = $found;
			} else {
				$error = __( 'We could not find an order with that number and email. Check your order confirmation email and try again.', 'fretkeep-core' );
			}
		}
	}

	ob_start();
	?>
	<form class="fk-form fk-track-form" method="post">
		<?php wp_nonce_field( 'fretkeep_track', 'fk_track_nonce' ); ?>
		<p class="field">
			<label for="fk_order"><?php esc_html_e( 'Order number', 'fretkeep-core' ); ?></label>
			<input id="fk_order" name="fk_order" type="text" inputmode="numeric" required placeholder="1042" value="<?php echo esc_attr( $number ); ?>">
		</p>
		<p class="field">
			<label for="fk_track_email"><?php esc_html_e( 'Billing email', 'fretkeep-core' ); ?></label>
			<input id="fk_track_email" name="fk_email" type="email" required autocomplete="email" value="<?php echo esc_attr( $email ); ?>">
		</p>
		<p class="field"><button class="button button--accent" type="submit"><?php esc_html_e( 'Track order', 'fretkeep-core' ); ?></button></p>
	</form>
	<?php
	if ( $error ) {
		echo '<div class="fk-alert fk-alert--error" role="alert" style="margin-top:1.25rem">' . esc_html( $error ) . '</div>';
	}
	if ( $order ) {
		?>
		<section class="fk-track-result" aria-live="polite">
			<div class="fk-track-head">
				<?php /* translators: %s: order number */ ?>
				<h2><?php echo esc_html( sprintf( __( 'Order #%s', 'fretkeep-core' ), $order->get_order_number() ) ); ?></h2>
				<span class="badge"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span>
			</div>
			<?php echo fretkeep_core_order_timeline( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<ul class="fk-track-items">
				<?php foreach ( $order->get_items() as $item ) : ?>
					<li><span><?php echo esc_html( $item->get_name() ); ?> × <?php echo esc_html( $item->get_quantity() ); ?></span><span><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span></li>
				<?php endforeach; ?>
				<li><strong><?php esc_html_e( 'Total', 'fretkeep-core' ); ?></strong><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
			</ul>
		</section>
		<?php
	}
	return ob_get_clean();
}
add_shortcode( 'fretkeep_track_order', 'fretkeep_core_track_shortcode' );
