<?php
/**
 * Order status for made-to-order bundles. HPOS compatible.
 *
 * Statuses after "Processing": Proof sent → In the studio → Shipped → Completed (delivered).
 * - Proof sent emails the customer a proof link with "Approve" and "Ask for changes".
 *   Approving moves the order to In the studio and tells the shop.
 * - Shipped emails tracking.
 * - [quillbyte_order_status] lets guests look up an order (number + email) or open it from an
 *   email link (order number + order key), see the timeline, download the digital half, approve
 *   the proof and follow tracking.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom statuses: slug (without wc-) => label.
 *
 * @return array
 */
function quillbyte_core_custom_statuses() {
	return array(
		'proofing'  => _x( 'Proof sent', 'Order status', 'quillbyte-core' ),
		'in-studio' => _x( 'In the studio', 'Order status', 'quillbyte-core' ),
		'shipped'   => _x( 'Shipped', 'Order status', 'quillbyte-core' ),
	);
}

/**
 * Carriers: key => [label, tracking URL template with %s].
 *
 * @return array
 */
function quillbyte_core_carriers() {
	return apply_filters(
		'quillbyte_carriers',
		array(
			'usps'        => array( 'USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s' ),
			'ups'         => array( 'UPS', 'https://www.ups.com/track?tracknum=%s' ),
			'fedex'       => array( 'FedEx', 'https://www.fedex.com/fedextrack/?trknbr=%s' ),
			'dhl'         => array( 'DHL', 'https://www.dhl.com/global-en/home/tracking.html?tracking-id=%s' ),
			'royal-mail'  => array( 'Royal Mail', 'https://www.royalmail.com/track-your-item#/tracking-results/%s' ),
			'canada-post' => array( 'Canada Post', 'https://www.canadapost-postescanada.ca/track-reperage/en#/search?searchFor=%s' ),
			'other'       => array( __( 'Other', 'quillbyte-core' ), '' ),
		)
	);
}

/**
 * Tracking data for an order.
 *
 * @param WC_Order $order Order.
 * @return array|null
 */
function quillbyte_core_tracking( $order ) {
	$number = $order->get_meta( '_qb_tracking_number' );
	if ( ! $number ) {
		return null;
	}
	$carriers = quillbyte_core_carriers();
	$carrier  = $order->get_meta( '_qb_carrier' );
	$url      = $order->get_meta( '_qb_tracking_url' );
	if ( ! $url && isset( $carriers[ $carrier ] ) && $carriers[ $carrier ][1] ) {
		$url = sprintf( $carriers[ $carrier ][1], rawurlencode( $number ) );
	}
	return array(
		'carrier' => isset( $carriers[ $carrier ] ) ? $carriers[ $carrier ][0] : $carrier,
		'number'  => $number,
		'url'     => $url,
	);
}

/**
 * Does any line of the order ask for a proof?
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function quillbyte_core_order_wants_proof( $order ) {
	foreach ( $order->get_items() as $item ) {
		$d = quillbyte_core_item_personal( $item );
		if ( ! empty( $d['qb_proof'] ) ) {
			return true;
		}
	}
	return false;
}

/**
 * URL of the order status page for one order (works for guests: order key).
 *
 * @param WC_Order $order Order.
 * @param array    $args  Extra query args.
 * @return string
 */
function quillbyte_core_order_link( $order, $args = array() ) {
	$base = quillbyte_core_template_url( 'page-templates/template-order-status.php', 'order-status' );
	return add_query_arg(
		array_merge(
			array(
				'order' => $order->get_id(),
				'key'   => $order->get_order_key(),
			),
			$args
		),
		$base
	);
}

/* ---------------------------------------------------------------------------
 * Statuses
 * ------------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		foreach ( quillbyte_core_custom_statuses() as $slug => $label ) {
			register_post_status(
				'wc-' . $slug,
				array(
					'label'                     => $label,
					'public'                    => false,
					'exclude_from_search'       => false,
					'show_in_admin_all_list'    => true,
					'show_in_admin_status_list' => true,
					/* translators: %s: count */
					'label_count'               => _n_noop( $label . ' <span class="count">(%s)</span>', $label . ' <span class="count">(%s)</span>', 'quillbyte-core' ), // phpcs:ignore WordPress.WP.I18n
				)
			);
		}
	}
);

add_filter(
	'wc_order_statuses',
	function ( $statuses ) {
		$new = array();
		foreach ( $statuses as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'wc-processing' === $key ) {
				foreach ( quillbyte_core_custom_statuses() as $slug => $l ) {
					$new[ 'wc-' . $slug ] = $l;
				}
			}
		}
		return $new;
	}
);

/**
 * Append our statuses to a list of slugs.
 *
 * @param array $s Statuses.
 * @return array
 */
function quillbyte_core_add_paid_statuses( $s ) {
	if ( ! is_array( $s ) ) {
		return $s;
	}
	return array_values( array_unique( array_merge( $s, array_keys( quillbyte_core_custom_statuses() ) ) ) );
}
// Custom statuses count as paid: reports, analytics, "Order again".
add_filter( 'woocommerce_order_is_paid_statuses', 'quillbyte_core_add_paid_statuses' );
add_filter( 'woocommerce_reports_order_statuses', 'quillbyte_core_add_paid_statuses' );
add_filter( 'woocommerce_valid_order_statuses_for_order_again', 'quillbyte_core_add_paid_statuses' );
add_filter( 'woocommerce_analytics_actionable_statuses', 'quillbyte_core_add_paid_statuses' );

/**
 * Downloads stay available while an order moves through the studio.
 *
 * @param bool     $permitted Permitted.
 * @param WC_Order $order     Order.
 * @return bool
 */
function quillbyte_core_download_permitted( $permitted, $order ) {
	if ( $order instanceof WC_Order && $order->has_status( array_keys( quillbyte_core_custom_statuses() ) ) ) {
		return true;
	}
	return $permitted;
}
add_filter( 'woocommerce_order_is_download_permitted', 'quillbyte_core_download_permitted', 10, 2 );

/**
 * Remember when each stage happened.
 */
foreach ( array( 'proofing', 'in-studio', 'shipped' ) as $quillbyte_core_stage ) {
	add_action(
		'woocommerce_order_status_' . $quillbyte_core_stage,
		function ( $order_id ) use ( $quillbyte_core_stage ) {
			$order = wc_get_order( $order_id );
			if ( $order ) {
				$order->update_meta_data( '_qb_at_' . $quillbyte_core_stage, time() );
				$order->save_meta_data();
			}
		},
		5
	);
}

/* ---------------------------------------------------------------------------
 * Emails
 * ------------------------------------------------------------------------- */

add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once QUILLBYTE_CORE_DIR . 'includes/class-qb-emails.php';
		$emails['QB_Email_Proof_Ready']      = new QB_Email_Proof_Ready();
		$emails['QB_Email_Customer_Shipped'] = new QB_Email_Customer_Shipped();
		return $emails;
	}
);

add_filter(
	'woocommerce_email_actions',
	function ( $actions ) {
		$actions[] = 'woocommerce_order_status_proofing';
		$actions[] = 'woocommerce_order_status_shipped';
		return $actions;
	}
);

/* ---------------------------------------------------------------------------
 * Admin: proof, files and tracking box
 * ------------------------------------------------------------------------- */

/**
 * Register the meta box on both order screens.
 */
function quillbyte_core_order_metabox() {
	$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
	add_meta_box( 'qb_order_studio', __( 'Proof, files & shipping', 'quillbyte-core' ), 'quillbyte_core_order_metabox_html', $screen, 'side', 'high' );
}
add_action( 'add_meta_boxes', 'quillbyte_core_order_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function quillbyte_core_order_metabox_html( $post_or_order ) {
	$order = ( $post_or_order instanceof WP_Post ) ? wc_get_order( $post_or_order->ID ) : $post_or_order;
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'qb_order_studio', 'qb_order_studio_nonce' );
	$carrier = $order->get_meta( '_qb_carrier' );
	$changes = $order->get_meta( '_qb_proof_changes' );

	echo '<p><strong>' . esc_html__( '1. Proof', 'quillbyte-core' ) . '</strong>';
	echo $order->get_meta( '_qb_proof_approved' ) ? ' <span style="color:#2f8a6b">&#10003; ' . esc_html__( 'approved', 'quillbyte-core' ) . '</span>' : ( quillbyte_core_order_wants_proof( $order ) ? ' <span style="color:#996800">' . esc_html__( 'customer asked for one', 'quillbyte-core' ) . '</span>' : '' );
	echo '</p>';
	echo '<p><label for="qb_proof_url">' . esc_html__( 'Proof link (image or PDF)', 'quillbyte-core' ) . '</label><input type="url" class="widefat" id="qb_proof_url" name="qb_proof_url" value="' . esc_attr( $order->get_meta( '_qb_proof_url' ) ) . '"></p>';
	if ( $changes ) {
		echo '<p style="background:#fcf9e8;padding:6px 8px"><strong>' . esc_html__( 'Changes requested:', 'quillbyte-core' ) . '</strong><br>' . nl2br( esc_html( $changes ) ) . '</p>';
	}
	echo '<p class="description">' . esc_html__( 'Save the link, then set the status to “Proof sent” to email it with Approve and Ask for changes buttons.', 'quillbyte-core' ) . '</p><hr>';

	echo '<p><strong>' . esc_html__( '2. Personalised digital files', 'quillbyte-core' ) . '</strong></p>';
	echo '<p><label for="qb_files" class="screen-reader-text">' . esc_html__( 'Files', 'quillbyte-core' ) . '</label><textarea class="widefat" rows="4" id="qb_files" name="qb_files" placeholder="Voice message | https://…/message.mp3">' . esc_textarea( $order->get_meta( '_qb_files' ) ) . '</textarea></p>';
	echo '<p class="description">' . esc_html__( 'One per line: Label | URL (upload to the Media Library first). Then use the order action “Email the digital half to the customer”. Scheduled gift emails include these files too.', 'quillbyte-core' ) . '</p><hr>';

	echo '<p><strong>' . esc_html__( '3. Shipping', 'quillbyte-core' ) . '</strong></p>';
	echo '<p><label for="qb_carrier">' . esc_html__( 'Carrier', 'quillbyte-core' ) . '</label><select id="qb_carrier" name="qb_carrier" class="widefat"><option value="">—</option>';
	foreach ( quillbyte_core_carriers() as $k => $c ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $carrier, $k, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="qb_tracking_number">' . esc_html__( 'Tracking number', 'quillbyte-core' ) . '</label><input type="text" class="widefat" id="qb_tracking_number" name="qb_tracking_number" value="' . esc_attr( $order->get_meta( '_qb_tracking_number' ) ) . '"></p>';
	echo '<p><label for="qb_tracking_url">' . esc_html__( 'Custom tracking URL (optional)', 'quillbyte-core' ) . '</label><input type="url" class="widefat" id="qb_tracking_url" name="qb_tracking_url" value="' . esc_attr( $order->get_meta( '_qb_tracking_url' ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Save tracking, then set the status to “Shipped” to email the customer.', 'quillbyte-core' ) . '</p>';
}

/**
 * Save the box (runs before the status change in the same request).
 *
 * @param int $order_id Order ID.
 */
function quillbyte_core_order_metabox_save( $order_id ) {
	if ( ! isset( $_POST['qb_order_studio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qb_order_studio_nonce'] ) ), 'qb_order_studio' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || ! current_user_can( 'edit_shop_orders' ) ) {
		return;
	}
	$order->update_meta_data( '_qb_proof_url', isset( $_POST['qb_proof_url'] ) ? esc_url_raw( wp_unslash( $_POST['qb_proof_url'] ) ) : '' );
	$order->update_meta_data( '_qb_files', isset( $_POST['qb_files'] ) ? sanitize_textarea_field( wp_unslash( $_POST['qb_files'] ) ) : '' );
	$order->update_meta_data( '_qb_carrier', isset( $_POST['qb_carrier'] ) ? sanitize_key( wp_unslash( $_POST['qb_carrier'] ) ) : '' );
	$order->update_meta_data( '_qb_tracking_number', isset( $_POST['qb_tracking_number'] ) ? sanitize_text_field( wp_unslash( $_POST['qb_tracking_number'] ) ) : '' );
	$order->update_meta_data( '_qb_tracking_url', isset( $_POST['qb_tracking_url'] ) ? esc_url_raw( wp_unslash( $_POST['qb_tracking_url'] ) ) : '' );
	$order->save_meta_data();
}
add_action( 'woocommerce_process_shop_order_meta', 'quillbyte_core_order_metabox_save', 5 );

/* ---------------------------------------------------------------------------
 * Proof approval (customer)
 * ------------------------------------------------------------------------- */

/**
 * Order from ?order=&key= in the request, when the key matches.
 *
 * @param array $src Source (GET or POST, unslashed).
 * @return WC_Order|null
 */
function quillbyte_core_order_from_key( $src ) {
	$id  = isset( $src['order'] ) ? absint( $src['order'] ) : 0;
	$key = isset( $src['key'] ) ? wc_clean( $src['key'] ) : '';
	if ( ! $id || ! $key ) {
		return null;
	}
	$order = wc_get_order( $id );
	if ( ! $order || $order instanceof WC_Order_Refund || ! hash_equals( $order->get_order_key(), $key ) ) {
		return null;
	}
	return $order;
}

/**
 * Handle Approve / Ask for changes (POST from the order status page).
 */
function quillbyte_core_handle_proof() {
	if ( empty( $_POST['qb_proof_action'] ) || empty( $_POST['qb_proof_nonce'] ) ) {
		return;
	}
	$post  = wp_unslash( $_POST );
	$order = quillbyte_core_order_from_key( $post );
	if ( ! $order || ! wp_verify_nonce( sanitize_text_field( $post['qb_proof_nonce'] ), 'qb_proof_' . $order->get_id() ) ) {
		wp_die( esc_html__( 'This proof link has expired. Open the latest email from us, or contact us and we will help.', 'quillbyte-core' ), '', array( 'response' => 403 ) );
	}
	$action = sanitize_key( $post['qb_proof_action'] );
	$back   = quillbyte_core_order_link( $order );

	if ( ! $order->has_status( 'proofing' ) ) {
		wp_safe_redirect( add_query_arg( 'proof', 'closed', $back ) . '#order-result' );
		exit;
	}
	$admin_link = $order->get_edit_order_url();

	if ( 'approve' === $action ) {
		$order->update_meta_data( '_qb_proof_approved', time() );
		$order->delete_meta_data( '_qb_proof_changes' );
		$order->save_meta_data();
		$order->update_status( 'in-studio', __( 'Proof approved by the customer.', 'quillbyte-core' ) );
		/* translators: %s: order number */
		quillbyte_core_mail( get_option( 'admin_email' ), sprintf( __( 'Proof approved: order #%s', 'quillbyte-core' ), $order->get_order_number() ), __( 'Proof approved', 'quillbyte-core' ), '<p>' . esc_html__( 'The customer approved the proof. The order is now In the studio.', 'quillbyte-core' ) . '</p><p><a href="' . esc_url( $admin_link ) . '">' . esc_html__( 'Open the order', 'quillbyte-core' ) . '</a></p>' );
		wp_safe_redirect( add_query_arg( 'proof', 'approved', $back ) . '#order-result' );
		exit;
	}

	if ( 'changes' === $action ) {
		$text = isset( $post['qb_changes'] ) ? trim( sanitize_textarea_field( $post['qb_changes'] ) ) : '';
		if ( '' === $text ) {
			wp_safe_redirect( add_query_arg( 'proof', 'empty', $back ) . '#order-result' );
			exit;
		}
		$text = function_exists( 'mb_substr' ) ? mb_substr( $text, 0, 1000 ) : substr( $text, 0, 1000 );
		$order->update_meta_data( '_qb_proof_changes', $text );
		$order->save_meta_data();
		/* translators: %s: requested changes */
		$order->add_order_note( sprintf( __( 'Customer asked for proof changes: %s', 'quillbyte-core' ), $text ) );
		/* translators: %s: order number */
		quillbyte_core_mail( get_option( 'admin_email' ), sprintf( __( 'Proof changes requested: order #%s', 'quillbyte-core' ), $order->get_order_number() ), __( 'Changes requested', 'quillbyte-core' ), '<p>' . nl2br( esc_html( $text ) ) . '</p><p><a href="' . esc_url( $admin_link ) . '">' . esc_html__( 'Open the order', 'quillbyte-core' ) . '</a></p>' );
		wp_safe_redirect( add_query_arg( 'proof', 'changes', $back ) . '#order-result' );
		exit;
	}
}
add_action( 'template_redirect', 'quillbyte_core_handle_proof' );

/* ---------------------------------------------------------------------------
 * Customer views
 * ------------------------------------------------------------------------- */

/**
 * Status steps for an order.
 *
 * @param WC_Order $order Order.
 * @return array [steps (label, date, key), current index (-1 when cancelled/failed)]
 */
function quillbyte_core_order_steps( $order ) {
	$fmt     = get_option( 'date_format' );
	$created = $order->get_date_created();
	$paid    = $order->get_date_paid();
	$done    = $order->get_date_completed();
	$ships   = quillbyte_core_order_ships( $order );
	$proof   = $ships && ( quillbyte_core_order_wants_proof( $order ) || $order->get_meta( '_qb_at_proofing' ) );
	$at      = static function ( $key ) use ( $order, $fmt ) {
		$t = (int) $order->get_meta( '_qb_at_' . $key );
		return $t ? wp_date( $fmt, $t ) : '';
	};

	$steps   = array();
	$steps[] = array( __( 'Ordered', 'quillbyte-core' ), $created ? wc_format_datetime( $created, $fmt ) : '', 'ordered' );
	$steps[] = array( quillbyte_core_order_has_digital( $order ) ? __( 'Digital half ready', 'quillbyte-core' ) : __( 'Paid', 'quillbyte-core' ), $paid ? wc_format_datetime( $paid, $fmt ) : '', 'paid' );
	if ( $proof ) {
		$approved = (int) $order->get_meta( '_qb_proof_approved' );
		$steps[]  = array( __( 'Proof approved', 'quillbyte-core' ), $approved ? wp_date( $fmt, $approved ) : '', 'proofing' );
	}
	if ( $ships ) {
		$steps[] = array( __( 'In the studio', 'quillbyte-core' ), $at( 'in-studio' ), 'in-studio' );
		$steps[] = array( __( 'Shipped', 'quillbyte-core' ), $at( 'shipped' ), 'shipped' );
		$steps[] = array( __( 'Delivered', 'quillbyte-core' ), $done ? wc_format_datetime( $done, $fmt ) : '', 'completed' );
	} else {
		$steps[] = array( __( 'Complete', 'quillbyte-core' ), $done ? wc_format_datetime( $done, $fmt ) : '', 'completed' );
	}

	$keys   = wp_list_pluck( $steps, 2 );
	$status = $order->get_status();
	$map    = array(
		'pending'    => 'ordered',
		'on-hold'    => 'ordered',
		'processing' => 'paid',
		'proofing'   => $proof ? 'proofing' : 'paid',
		'in-studio'  => 'in-studio',
		'shipped'    => 'shipped',
		'completed'  => 'completed',
	);
	if ( ! isset( $map[ $status ] ) ) {
		return array( $steps, -1 );
	}
	$i = array_search( $map[ $status ], $keys, true );
	// "Proof sent" is the step being worked on: everything before it is done.
	return array( $steps, false === $i ? 1 : (int) $i );
}

/**
 * Timeline + digital half + proof + tracking HTML.
 *
 * @param WC_Order $order    Order.
 * @param bool     $can_act  Show proof buttons (viewer proved they own the order).
 * @return string
 */
function quillbyte_core_order_timeline( $order, $can_act = false ) {
	list( $steps, $current ) = quillbyte_core_order_steps( $order );
	ob_start();
	if ( $current < 0 ) {
		/* translators: %s: status */
		echo '<div class="qb-alert qb-alert--error">' . esc_html( sprintf( __( 'This order is %s. Questions? Reply to your order email and we will help.', 'quillbyte-core' ), strtolower( wc_get_order_status_name( $order->get_status() ) ) ) ) . '</div>';
	} else {
		echo '<ol class="qb-timeline">';
		$complete = $order->has_status( 'completed' );
		foreach ( $steps as $i => $step ) {
			// The current step is reached for milestones (ordered, paid, shipped) and in progress for work stages.
			$reached = $i < $current || $complete || ( $i === $current && in_array( $step[2], array( 'ordered', 'paid', 'shipped', 'completed' ), true ) );
			$class   = trim( ( $reached ? 'is-done ' : '' ) . ( $i === $current && ! $complete ? 'is-current' : '' ) );
			echo '<li class="' . esc_attr( $class ) . '"' . ( $i === $current ? ' aria-current="step"' : '' ) . '><strong>' . esc_html( $step[0] ) . '</strong>' . ( $step[1] && $i <= $current ? '<small>' . esc_html( $step[1] ) . '</small>' : '' ) . '</li>';
		}
		echo '</ol>';
	}

	// Proof.
	$proof_url = $order->get_meta( '_qb_proof_url' );
	if ( $order->has_status( 'proofing' ) && $proof_url ) {
		echo '<section class="qb-panel qb-panel--proof" id="proof"><h3>' . esc_html__( 'Your proof is ready', 'quillbyte-core' ) . '</h3>';
		echo '<p>' . esc_html__( 'Check names, dates and spelling carefully. We make it exactly as shown once you approve.', 'quillbyte-core' ) . '</p>';
		echo '<p><a class="button button--ghost" href="' . esc_url( $proof_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'View the proof', 'quillbyte-core' ) . '</a></p>';
		if ( $can_act ) {
			$hidden = '<input type="hidden" name="order" value="' . (int) $order->get_id() . '"><input type="hidden" name="key" value="' . esc_attr( $order->get_order_key() ) . '">' . wp_nonce_field( 'qb_proof_' . $order->get_id(), 'qb_proof_nonce', true, false );
			echo '<form method="post" class="qb-proof-approve">' . $hidden . '<input type="hidden" name="qb_proof_action" value="approve"><button class="button button--accent" type="submit">' . esc_html__( 'Approve and make it', 'quillbyte-core' ) . '</button></form>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<details class="qb-proof-changes"><summary>' . esc_html__( 'Ask for changes', 'quillbyte-core' ) . '</summary><form method="post">' . $hidden . '<input type="hidden" name="qb_proof_action" value="changes"><label for="qb_changes">' . esc_html__( 'What should we change?', 'quillbyte-core' ) . '</label><textarea id="qb_changes" name="qb_changes" rows="3" required maxlength="1000"></textarea><button class="button button--ghost" type="submit">' . esc_html__( 'Send changes', 'quillbyte-core' ) . '</button></form></details>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</section>';
	}

	// Digital half.
	if ( $order->is_paid() && quillbyte_core_order_has_digital( $order ) ) {
		$links = quillbyte_core_digital_links( $order );
		$gifts = array();
		foreach ( $order->get_items() as $item ) {
			$g = quillbyte_core_gift_state( $item );
			if ( $g ) {
				$gifts[] = array( $item->get_name(), $g );
			}
		}
		echo '<section class="qb-panel qb-panel--digital"><h3>' . esc_html__( 'The digital half', 'quillbyte-core' ) . '</h3>';
		if ( $links ) {
			echo '<ul class="qb-files">';
			foreach ( $links as $l ) {
				echo '<li><a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a></li>';
			}
			echo '</ul>';
		} else {
			echo '<p>' . esc_html__( 'Your personalised files are being made. We email them the moment they are ready.', 'quillbyte-core' ) . '</p>';
		}
		foreach ( $gifts as $g ) {
			echo '<p class="qb-gift-state qb-gift-state--' . esc_attr( $g[1][1] ) . '"><strong>' . esc_html( $g[0] ) . ':</strong> ' . esc_html( $g[1][0] ) . '</p>';
		}
		echo '</section>';
	}

	$t = quillbyte_core_tracking( $order );
	if ( $t ) {
		echo '<div class="qb-tracking-box"><strong>' . esc_html__( 'Tracking', 'quillbyte-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ', ';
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
function quillbyte_core_account_timeline( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$can = is_user_logged_in() && (int) $order->get_customer_id() === get_current_user_id();
	echo '<section class="qb-track-result"><h2>' . esc_html__( 'Order progress', 'quillbyte-core' ) . '</h2>' . quillbyte_core_order_timeline( $order, $can ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_order_details_before_order_table', 'quillbyte_core_account_timeline' );

/**
 * [quillbyte_order_status] shortcode.
 *
 * @return string
 */
function quillbyte_core_order_status_shortcode() {
	if ( ! quillbyte_core_has_wc() ) {
		return '';
	}
	$number  = '';
	$email   = '';
	$error   = '';
	$order   = null;
	$can_act = false;

	// Opened from an email link (order + key).
	$from_key = quillbyte_core_order_from_key( wp_unslash( $_GET ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( $from_key ) {
		$order   = $from_key;
		$can_act = true;
	}

	if ( isset( $_POST['qb_track_nonce'] ) ) {
		$number = isset( $_POST['qb_order'] ) ? sanitize_text_field( wp_unslash( $_POST['qb_order'] ) ) : '';
		$email  = isset( $_POST['qb_email'] ) ? sanitize_email( wp_unslash( $_POST['qb_email'] ) ) : '';
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qb_track_nonce'] ) ), 'quillbyte_track' ) ) {
			$error = __( 'Your session expired. Please try again.', 'quillbyte-core' );
		} elseif ( quillbyte_core_rate_limited( 'track', 10, 600 ) ) {
			$error = __( 'Too many lookups. Please wait a few minutes and try again.', 'quillbyte-core' );
		} else {
			$id    = absint( ltrim( $number, '#' ) );
			$found = $id ? wc_get_order( $id ) : null;
			if ( $found && ! ( $found instanceof WC_Order_Refund ) && $email && 0 === strcasecmp( $found->get_billing_email(), $email ) ) {
				$order   = $found;
				$can_act = true;
			} else {
				$order = null;
				$error = __( 'We could not find an order with that number and email. Check your order confirmation email and try again.', 'quillbyte-core' );
			}
		}
	}

	$notice = isset( $_GET['proof'] ) ? sanitize_key( wp_unslash( $_GET['proof'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$notes  = array(
		'approved' => array( 'ok', __( 'Thank you, proof approved. Your order is now in the studio.', 'quillbyte-core' ) ),
		'changes'  => array( 'ok', __( 'Got it. We will update the proof and email you a new one, usually within one working day.', 'quillbyte-core' ) ),
		'empty'    => array( 'error', __( 'Tell us what to change, then send it again.', 'quillbyte-core' ) ),
		'closed'   => array( 'error', __( 'This proof is no longer waiting for approval.', 'quillbyte-core' ) ),
	);

	ob_start();
	?>
	<form class="qb-form qb-track-form" method="post" action="<?php echo esc_url( remove_query_arg( array( 'order', 'key', 'proof' ) ) ); ?>">
		<?php wp_nonce_field( 'quillbyte_track', 'qb_track_nonce' ); ?>
		<p class="field">
			<label for="qb_order"><?php esc_html_e( 'Order number', 'quillbyte-core' ); ?></label>
			<input id="qb_order" name="qb_order" type="text" inputmode="numeric" required placeholder="1042" value="<?php echo esc_attr( $number ); ?>">
		</p>
		<p class="field">
			<label for="qb_track_email"><?php esc_html_e( 'Billing email', 'quillbyte-core' ); ?></label>
			<input id="qb_track_email" name="qb_email" type="email" required autocomplete="email" value="<?php echo esc_attr( $email ); ?>">
		</p>
		<p class="field"><button class="button button--accent" type="submit"><?php esc_html_e( 'Find my order', 'quillbyte-core' ); ?></button></p>
	</form>
	<?php
	if ( $error ) {
		echo '<div class="qb-alert qb-alert--error" role="alert">' . esc_html( $error ) . '</div>';
	}
	if ( $order ) {
		?>
		<section class="qb-track-result" id="order-result" aria-live="polite">
			<?php if ( isset( $notes[ $notice ] ) ) : ?>
				<div class="qb-alert qb-alert--<?php echo esc_attr( $notes[ $notice ][0] ); ?>" role="status"><?php echo esc_html( $notes[ $notice ][1] ); ?></div>
			<?php endif; ?>
			<div class="qb-track-head">
				<?php /* translators: %s: order number */ ?>
				<h2><?php echo esc_html( sprintf( __( 'Order #%s', 'quillbyte-core' ), $order->get_order_number() ) ); ?></h2>
				<span class="badge"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span>
			</div>
			<?php echo quillbyte_core_order_timeline( $order, $can_act ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<ul class="qb-track-items">
				<?php foreach ( $order->get_items() as $item ) : ?>
					<li>
						<span>
							<?php echo esc_html( $item->get_name() ); ?> × <?php echo esc_html( $item->get_quantity() ); ?>
							<?php
							$quillbyte_core_d = quillbyte_core_item_personal( $item );
							if ( ! empty( $quillbyte_core_d['qb_name'] ) ) {
								/* translators: %s: name */
								echo '<small>' . esc_html( sprintf( __( 'For %s', 'quillbyte-core' ), $quillbyte_core_d['qb_name'] ) ) . '</small>';
							}
							?>
						</span>
						<span><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span>
					</li>
				<?php endforeach; ?>
				<li><strong><?php esc_html_e( 'Total', 'quillbyte-core' ); ?></strong><strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></li>
			</ul>
		</section>
		<?php
	}
	return ob_get_clean();
}
add_shortcode( 'quillbyte_order_status', 'quillbyte_core_order_status_shortcode' );
