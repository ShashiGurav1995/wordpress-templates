<?php
/**
 * Order status: "Shipped" status, tracking details on orders, guest order lookup.
 *
 * Shortcode: [plumbline_track_order]
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Custom "Shipped" order status
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		register_post_status(
			'wc-shipped',
			array(
				'label'                     => _x( 'Shipped', 'Order status', 'plumbline-core' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: count */
				'label_count'               => _n_noop( 'Shipped <span class="count">(%s)</span>', 'Shipped <span class="count">(%s)</span>', 'plumbline-core' ),
			)
		);
	}
);

/**
 * Insert "Shipped" after "Processing".
 *
 * @param array $statuses Statuses.
 * @return array
 */
function plumbline_core_order_statuses( $statuses ) {
	$new = array();
	foreach ( $statuses as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'wc-processing' === $key ) {
			$new['wc-shipped'] = _x( 'Shipped', 'Order status', 'plumbline-core' );
		}
	}
	return $new;
}
add_filter( 'wc_order_statuses', 'plumbline_core_order_statuses' );

/**
 * Shipped orders count as paid & are still "in progress" for reports.
 *
 * @param array $statuses Statuses.
 * @return array
 */
function plumbline_core_paid_statuses( $statuses ) {
	$statuses[] = 'shipped';
	return $statuses;
}
add_filter( 'woocommerce_order_is_paid_statuses', 'plumbline_core_paid_statuses' );
add_filter( 'woocommerce_reports_order_statuses', 'plumbline_core_paid_statuses' );

/**
 * Bulk action "Change status to shipped" (WooCommerce handles mark_* actions).
 *
 * @param array $actions Actions.
 * @return array
 */
function plumbline_core_bulk_shipped( $actions ) {
	$actions['mark_shipped'] = __( 'Change status to shipped', 'plumbline-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'plumbline_core_bulk_shipped', 30 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'plumbline_core_bulk_shipped', 30 );

/**
 * Email the customer when an order is marked shipped.
 *
 * @param int      $order_id Order id.
 * @param WC_Order $order    Order.
 */
function plumbline_core_order_shipped_email( $order_id, $order = null ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order_id );
	if ( ! $order || ! $order->get_billing_email() ) {
		return;
	}
	$tracking = plumbline_core_tracking_html( $order );
	/* translators: %s: first name */
	$body  = '<p>' . sprintf( esc_html__( 'Hi %s,', 'plumbline-core' ), esc_html( $order->get_billing_first_name() ) ) . '</p>';
	/* translators: %s: order number */
	$body .= '<p>' . sprintf( esc_html__( 'Good news — order #%s has left our workshop and is on its way.', 'plumbline-core' ), esc_html( $order->get_order_number() ) ) . '</p>';
	$body .= $tracking;
	$body .= '<p>' . esc_html__( 'While you wait: clear a little space, and keep the packaging for the first few days of your home trial.', 'plumbline-core' ) . '</p>';
	$body .= '<p><a href="' . esc_url( add_query_arg( array( 'order' => $order->get_order_number() ), plumbline_core_page_url( 'track' ) ) ) . '">' . esc_html__( 'Track your order', 'plumbline-core' ) . '</a></p>';
	/* translators: 1: site, 2: order number */
	$subject = sprintf( __( '[%1$s] Order #%2$s has shipped', 'plumbline-core' ), get_bloginfo( 'name' ), $order->get_order_number() );
	plumbline_core_send_mail( $order->get_billing_email(), $subject, __( 'Your order is on its way', 'plumbline-core' ), $body );
	$order->add_order_note( __( 'Shipped notification emailed to customer.', 'plumbline-core' ) );
}
add_action( 'woocommerce_order_status_shipped', 'plumbline_core_order_shipped_email', 10, 2 );

/* -------------------------------------------------------------------------
 * Tracking details on the order (HPOS-compatible)
 * ---------------------------------------------------------------------- */

/**
 * Meta box on order screens.
 */
function plumbline_core_tracking_metabox() {
	$screens = array( 'shop_order' );
	if ( function_exists( 'wc_get_page_screen_id' ) ) {
		$screens[] = wc_get_page_screen_id( 'shop-order' );
	}
	foreach ( array_unique( $screens ) as $screen ) {
		add_meta_box( 'plumbline_tracking', __( 'Shipment tracking', 'plumbline-core' ), 'plumbline_core_tracking_metabox_html', $screen, 'side', 'default' );
	}
}
add_action( 'add_meta_boxes', 'plumbline_core_tracking_metabox' );

/**
 * Meta box markup.
 *
 * @param WP_Post|WC_Order $object Post or order.
 */
function plumbline_core_tracking_metabox_html( $object ) {
	$order = $object instanceof WC_Order ? $object : wc_get_order( $object->ID );
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'plumbline_tracking', 'plumbline_tracking_nonce' );
	$fields = array(
		'_pl_carrier'      => __( 'Carrier', 'plumbline-core' ),
		'_pl_tracking'     => __( 'Tracking number', 'plumbline-core' ),
		'_pl_tracking_url' => __( 'Tracking URL', 'plumbline-core' ),
	);
	foreach ( $fields as $key => $label ) {
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="%4$s" id="%1$s" name="%1$s" value="%3$s" style="width:100%%"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $order->get_meta( $key ) ),
			'_pl_tracking_url' === $key ? 'url' : 'text'
		);
	}
	echo '<p class="description">' . esc_html__( 'Set the order to “Shipped” to email these details to the customer.', 'plumbline-core' ) . '</p>';
}

/**
 * Save tracking (runs before status change emails, so details are included).
 *
 * @param int $order_id Order id.
 */
function plumbline_core_save_tracking( $order_id ) {
	if ( ! isset( $_POST['plumbline_tracking_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['plumbline_tracking_nonce'] ), 'plumbline_tracking' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	foreach ( array( '_pl_carrier', '_pl_tracking' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$order->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_pl_tracking_url'] ) ) {
		$order->update_meta_data( '_pl_tracking_url', esc_url_raw( wp_unslash( $_POST['_pl_tracking_url'] ) ) );
	}
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'plumbline_core_save_tracking', 5 );

/**
 * Tracking HTML block for emails / lookup.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function plumbline_core_tracking_html( $order ) {
	$number = $order->get_meta( '_pl_tracking' );
	if ( ! $number ) {
		return '';
	}
	$carrier = $order->get_meta( '_pl_carrier' );
	$url     = $order->get_meta( '_pl_tracking_url' );
	$html    = '<p><strong>' . esc_html__( 'Tracking:', 'plumbline-core' ) . '</strong> ' . esc_html( trim( $carrier . ' ' . $number ) );
	if ( $url ) {
		$html .= '<br><a href="' . esc_url( $url ) . '">' . esc_html__( 'Follow your parcel', 'plumbline-core' ) . '</a>';
	}
	return $html . '</p>';
}

/* -------------------------------------------------------------------------
 * Guest order lookup
 * ---------------------------------------------------------------------- */

/**
 * Timeline stage for a status.
 *
 * @param string $status Status without wc- prefix.
 * @return int 0–3, or -1 for cancelled/failed/refunded.
 */
function plumbline_core_order_stage( $status ) {
	$map = array(
		'pending'    => 0,
		'on-hold'    => 0,
		'processing' => 1,
		'shipped'    => 2,
		'completed'  => 3,
	);
	return isset( $map[ $status ] ) ? $map[ $status ] : -1;
}

/**
 * Shortcode callback.
 *
 * @return string
 */
function plumbline_core_track_order_shortcode() {
	if ( ! function_exists( 'wc_get_order' ) ) {
		return '';
	}
	$order   = null;
	$error   = '';
	$number  = '';
	$email   = '';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$prefill = isset( $_GET['order'] ) ? sanitize_text_field( wp_unslash( $_GET['order'] ) ) : '';

	if ( isset( $_POST['plumbline_track_nonce'] ) ) {
		if ( ! wp_verify_nonce( sanitize_key( $_POST['plumbline_track_nonce'] ), 'plumbline_track' ) ) {
			$error = __( 'Your session expired — please try again.', 'plumbline-core' );
		} else {
			$number = isset( $_POST['order_number'] ) ? sanitize_text_field( wp_unslash( $_POST['order_number'] ) ) : '';
			$email  = isset( $_POST['order_email'] ) ? sanitize_email( wp_unslash( $_POST['order_email'] ) ) : '';
			$ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
			$key    = 'pl_track_' . md5( $ip );
			$tries  = (int) get_transient( $key );

			if ( $tries >= 10 ) {
				$error = __( 'Too many attempts. Please wait a few minutes and try again.', 'plumbline-core' );
			} else {
				set_transient( $key, $tries + 1, 10 * MINUTE_IN_SECONDS );
				$order_id = apply_filters( 'woocommerce_shortcode_order_tracking_order_id', absint( ltrim( $number, '#' ) ) );
				$found    = $order_id ? wc_get_order( $order_id ) : null;
				if ( $found && $email && strtolower( $found->get_billing_email() ) === strtolower( $email ) ) {
					$order = $found;
				} else {
					$error = __( 'We could not find an order with that number and email. Check your confirmation email and try again.', 'plumbline-core' );
				}
			}
		}
	}

	ob_start();
	if ( $error ) {
		echo '<div class="notice-inline notice-inline--error" role="alert">' . esc_html( $error ) . '</div>';
	}

	if ( $order ) {
		$status = $order->get_status();
		$stage  = plumbline_core_order_stage( $status );
		$steps  = array(
			__( 'Order received', 'plumbline-core' ),
			__( 'Being prepared', 'plumbline-core' ),
			__( 'Shipped', 'plumbline-core' ),
			__( 'Delivered', 'plumbline-core' ),
		);
		?>
		<div class="track-result" role="status">
			<h2>
			<?php
			/* translators: %s: order number */
			printf( esc_html__( 'Order #%s', 'plumbline-core' ), esc_html( $order->get_order_number() ) );
			?>
			</h2>
			<?php if ( $stage >= 0 ) : ?>
				<ol class="track-timeline">
					<?php foreach ( $steps as $i => $label ) : ?>
						<li class="<?php echo esc_attr( trim( ( $i <= $stage ? 'is-done' : '' ) . ( $i === $stage ? ' is-current' : '' ) ) ); ?>"<?php echo $i === $stage ? ' aria-current="step"' : ''; ?>><?php echo esc_html( $label ); ?></li>
					<?php endforeach; ?>
				</ol>
			<?php else : ?>
				<p class="notice-inline notice-inline--error">
				<?php
				/* translators: %s: status */
				printf( esc_html__( 'This order is %s. If that is unexpected, reply to your confirmation email and we will help.', 'plumbline-core' ), esc_html( strtolower( wc_get_order_status_name( $status ) ) ) );
				?>
				</p>
			<?php endif; ?>

			<div class="track-meta">
				<div><span class="muted"><?php esc_html_e( 'Placed', 'plumbline-core' ); ?></span><strong><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong></div>
				<div><span class="muted"><?php esc_html_e( 'Status', 'plumbline-core' ); ?></span><strong><?php echo esc_html( wc_get_order_status_name( $status ) ); ?></strong></div>
				<div><span class="muted"><?php esc_html_e( 'Total', 'plumbline-core' ); ?></span><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></div>
			</div>
			<?php echo wp_kses_post( plumbline_core_tracking_html( $order ) ); ?>

			<h3><?php esc_html_e( 'Items', 'plumbline-core' ); ?></h3>
			<ul class="track-items">
				<?php foreach ( $order->get_items() as $item ) : ?>
					<li><span><?php echo esc_html( $item->get_name() ); ?> × <?php echo esc_html( $item->get_quantity() ); ?></span><span><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<p><a class="button button--ghost button--sm" href="<?php echo esc_url( get_permalink() ); ?>"><?php esc_html_e( 'Track another order', 'plumbline-core' ); ?></a></p>
		</div>
		<?php
		return ob_get_clean();
	}
	?>
	<form class="track-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'plumbline_track', 'plumbline_track_nonce' ); ?>
		<div class="field">
			<label for="pl-order-number"><?php esc_html_e( 'Order number', 'plumbline-core' ); ?></label>
			<input type="text" id="pl-order-number" name="order_number" required inputmode="numeric" placeholder="<?php esc_attr_e( 'e.g. 1042', 'plumbline-core' ); ?>" value="<?php echo esc_attr( $number ? $number : $prefill ); ?>">
		</div>
		<div class="field">
			<label for="pl-order-email"><?php esc_html_e( 'Billing email', 'plumbline-core' ); ?></label>
			<input type="email" id="pl-order-email" name="order_email" required autocomplete="email" value="<?php echo esc_attr( $email ); ?>">
		</div>
		<button type="submit" class="button button--primary button--block"><?php esc_html_e( 'Track order', 'plumbline-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'plumbline_track_order', 'plumbline_core_track_order_shortcode' );
