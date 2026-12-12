<?php
/**
 * Order journey: studio statuses (Proof sent, In the studio, Shipped), a proof and tracking box
 * on the order screen, customer proof approval / change requests, the [pairloom_order_status]
 * lookup and a timeline on the thank-you page and in My Account.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Status labels.
 *
 * @return array
 */
function pairloom_custom_statuses() {
	return array(
		'wc-pl-proofing' => _x( 'Proof sent', 'Order status', 'pairloom-core' ),
		'wc-pl-crafting' => _x( 'In the studio', 'Order status', 'pairloom-core' ),
		'wc-pl-shipped'  => _x( 'Shipped', 'Order status', 'pairloom-core' ),
	);
}

add_action(
	'init',
	function () {
		foreach ( pairloom_custom_statuses() as $key => $label ) {
			register_post_status(
				$key,
				array(
					'label'                     => $label,
					'public'                    => false,
					'exclude_from_search'       => false,
					'show_in_admin_all_list'    => true,
					'show_in_admin_status_list' => true,
					/* translators: %s: count */
					'label_count'               => _n_noop( $label . ' <span class="count">(%s)</span>', $label . ' <span class="count">(%s)</span>', 'pairloom-core' ), // phpcs:ignore WordPress.WP.I18n
				)
			);
		}
	}
);

add_filter(
	'wc_order_statuses',
	function ( $statuses ) {
		$out = array();
		foreach ( $statuses as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'wc-processing' === $key ) {
				$out = array_merge( $out, pairloom_custom_statuses() );
			}
		}
		return $out;
	}
);

/**
 * Studio statuses count as paid (reports, downloads, "order again").
 */
add_filter(
	'woocommerce_order_is_paid_statuses',
	function ( $statuses ) {
		return array_unique( array_merge( $statuses, array( 'pl-proofing', 'pl-crafting', 'pl-shipped' ) ) );
	}
);

/**
 * Include the studio statuses in WooCommerce reports.
 */
add_filter(
	'woocommerce_reports_order_statuses',
	function ( $statuses ) {
		if ( is_array( $statuses ) ) {
			$statuses = array_unique( array_merge( $statuses, array( 'pl-proofing', 'pl-crafting', 'pl-shipped' ) ) );
		}
		return $statuses;
	}
);

/**
 * Bulk actions on the orders list (legacy and HPOS screens).
 */
function pairloom_bulk_actions( $actions ) {
	$actions['mark_pl-proofing'] = __( 'Change status to proof sent', 'pairloom-core' );
	$actions['mark_pl-crafting'] = __( 'Change status to in the studio', 'pairloom-core' );
	$actions['mark_pl-shipped']  = __( 'Change status to shipped', 'pairloom-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'pairloom_bulk_actions', 20 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'pairloom_bulk_actions', 20 );

/**
 * Admin colours for the status pills.
 */
add_action(
	'admin_head',
	function () {
		echo '<style>.order-status.status-pl-proofing{background:#e4ebff;color:#2a45a8}.order-status.status-pl-crafting{background:#fbe3d9;color:#9a3412}.order-status.status-pl-shipped{background:#dcefe7;color:#1e5b4a}</style>';
	}
);

/**
 * Proof & shipping meta box.
 */
add_action(
	'add_meta_boxes',
	function () {
		$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
		add_meta_box( 'pairloom-studio', __( 'Proof and shipping', 'pairloom-core' ), 'pairloom_studio_meta_box', $screen, 'side', 'high' );
	}
);

/**
 * Render the meta box.
 *
 * @param WP_Post|WC_Order $post_or_order Object.
 */
function pairloom_studio_meta_box( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'pairloom_studio', 'pairloom_studio_nonce' );
	$fields = array(
		'_pl_proof_url'    => __( 'Proof link (image or PDF)', 'pairloom-core' ),
		'_pl_carrier'      => __( 'Carrier', 'pairloom-core' ),
		'_pl_tracking'     => __( 'Tracking number', 'pairloom-core' ),
		'_pl_tracking_url' => __( 'Tracking link', 'pairloom-core' ),
	);
	foreach ( $fields as $key => $label ) {
		printf(
			'<p><label for="%1$s" style="display:block;font-weight:600;margin-bottom:3px">%2$s</label><input type="%4$s" id="%1$s" name="%1$s" value="%3$s" class="widefat"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $order->get_meta( $key ) ),
			false !== strpos( $key, 'url' ) ? 'url' : 'text'
		);
	}
	$approved = $order->get_meta( '_pl_proof_approved' );
	if ( $approved ) {
		/* translators: %s: date */
		echo '<p style="color:#1e5b4a">' . esc_html( sprintf( __( 'Proof approved by the customer on %s.', 'pairloom-core' ), wp_date( get_option( 'date_format' ) . ' H:i', (int) $approved ) ) ) . '</p>';
	}
	echo '<p class="description">' . esc_html__( 'Add the proof link, then set the status to "Proof sent" to email it. Add tracking, then set "Shipped".', 'pairloom-core' ) . '</p>';
}

add_action(
	'woocommerce_process_shop_order_meta',
	function ( $order_id ) {
		if ( empty( $_POST['pairloom_studio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pairloom_studio_nonce'] ) ), 'pairloom_studio' ) ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		foreach ( array( '_pl_proof_url', '_pl_tracking_url' ) as $key ) {
			$order->update_meta_data( $key, isset( $_POST[ $key ] ) ? esc_url_raw( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
		foreach ( array( '_pl_carrier', '_pl_tracking' ) as $key ) {
			$order->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
		$order->save_meta_data();
	},
	5
);

/**
 * Does any item in the order need a proof?
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function pairloom_order_needs_proof( $order ) {
	foreach ( $order->get_items() as $item ) {
		$b = pairloom_bundle( $item->get_product_id() );
		if ( $b && $b['proof'] && pairloom_needs_personalising( $item->get_product_id() ) ) {
			return true;
		}
	}
	return false;
}

/**
 * A lookup link that opens the order on the status page without typing details.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function pairloom_order_status_link( $order ) {
	return add_query_arg(
		array(
			'pl_order' => $order->get_id(),
			'pl_key'   => $order->get_order_key(),
		),
		pairloom_page_url( 'order_status' )
	);
}

/**
 * Customer actions from the status page: approve proof / request changes.
 */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_POST['pl_proof_action'] ) || ! pairloom_has_wc() ) {
			return;
		}
		$order_id = isset( $_POST['pl_order'] ) ? absint( $_POST['pl_order'] ) : 0;
		$key      = isset( $_POST['pl_key'] ) ? sanitize_text_field( wp_unslash( $_POST['pl_key'] ) ) : '';
		if ( ! isset( $_POST['_plnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_plnonce'] ) ), 'pairloom_proof_' . $order_id ) ) {
			wc_add_notice( __( 'That link has expired. Please try again.', 'pairloom-core' ), 'error' );
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order || ! hash_equals( $order->get_order_key(), $key ) || ! $order->has_status( 'pl-proofing' ) ) {
			wc_add_notice( __( 'This proof can no longer be changed. Contact us if you need help.', 'pairloom-core' ), 'error' );
			return;
		}
		$action = sanitize_key( wp_unslash( $_POST['pl_proof_action'] ) );
		if ( 'approve' === $action ) {
			$order->update_meta_data( '_pl_proof_approved', time() );
			$order->save();
			$order->update_status( 'pl-crafting', __( 'Proof approved by the customer.', 'pairloom-core' ) );
			wc_add_notice( __( 'Thank you! Your proof is approved and your Pair is now in the studio.', 'pairloom-core' ), 'success' );
		} elseif ( 'changes' === $action ) {
			$msg = isset( $_POST['pl_changes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pl_changes'] ) ) : '';
			if ( '' === trim( $msg ) ) {
				wc_add_notice( __( 'Tell us what you would like to change.', 'pairloom-core' ), 'error' );
				return;
			}
			$order->add_order_note( __( 'Customer asked for proof changes:', 'pairloom-core' ) . "\n" . $msg, 0, false );
			pairloom_mail(
				get_option( 'admin_email' ),
				/* translators: %s: order number */
				sprintf( __( 'Proof changes requested on order #%s', 'pairloom-core' ), $order->get_order_number() ),
				__( 'Proof changes requested', 'pairloom-core' ),
				'<p>' . nl2br( esc_html( $msg ) ) . '</p><p><a href="' . esc_url( $order->get_edit_order_url() ) . '">' . esc_html__( 'Open the order', 'pairloom-core' ) . '</a></p>'
			);
			wc_add_notice( __( 'Got it. A designer will send a revised proof, usually within one business day.', 'pairloom-core' ), 'success' );
		}
		wp_safe_redirect( pairloom_order_status_link( $order ) );
		exit;
	}
);

/**
 * Timeline markup.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function pairloom_timeline_html( $order ) {
	$index = pairloom_order_step_index( $order );
	if ( $index < 0 ) {
		/* translators: %s: status */
		return '<p class="pl-timeline-off">' . esc_html( sprintf( __( 'This order is %s.', 'pairloom-core' ), strtolower( wc_get_order_status_name( $order->get_status() ) ) ) ) . '</p>';
	}
	$steps = pairloom_order_steps();
	if ( ! pairloom_order_needs_proof( $order ) ) {
		unset( $steps['proof'] );
		if ( $index >= 1 ) {
			--$index;
		}
	}
	$html = '<ol class="pl-timeline">';
	$i    = 0;
	foreach ( $steps as $key => $step ) {
		$state = $i < $index ? 'done' : ( $i === $index ? 'current' : 'todo' );
		if ( 'completed' === $order->get_status() ) {
			$state = 'done';
		}
		$html .= sprintf(
			'<li class="pl-timeline__step is-%1$s"%4$s><span class="pl-timeline__dot" aria-hidden="true"></span><strong>%2$s</strong><span>%3$s</span></li>',
			esc_attr( $state ),
			esc_html( $step[0] ),
			esc_html( $step[1] ),
			'current' === $state ? ' aria-current="step"' : ''
		);
		++$i;
	}
	$html .= '</ol>';
	return $html;
}

/**
 * Full order card used on the status page.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function pairloom_order_card_html( $order ) {
	ob_start();
	?>
	<section class="pl-order-card" aria-labelledby="pl-order-title">
		<header class="pl-order-card__head">
			<div>
				<p class="pl-eyebrow"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></p>
				<h2 id="pl-order-title">
					<?php
					/* translators: %s: order number */
					printf( esc_html__( 'Order #%s', 'pairloom-core' ), esc_html( $order->get_order_number() ) );
					?>
				</h2>
			</div>
			<span class="pl-status pl-status--<?php echo esc_attr( $order->get_status() ); ?>"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span>
		</header>

		<?php echo pairloom_timeline_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<?php if ( $order->has_status( 'pl-proofing' ) ) : ?>
			<div class="pl-proof-box">
				<h3><?php esc_html_e( 'Your proof is ready', 'pairloom-core' ); ?></h3>
				<?php if ( $order->get_meta( '_pl_proof_url' ) ) : ?>
					<p><a class="button" href="<?php echo esc_url( $order->get_meta( '_pl_proof_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View your proof', 'pairloom-core' ); ?></a></p>
				<?php endif; ?>
				<form method="post" class="pl-proof-form">
					<?php wp_nonce_field( 'pairloom_proof_' . $order->get_id(), '_plnonce' ); ?>
					<input type="hidden" name="pl_order" value="<?php echo esc_attr( $order->get_id() ); ?>">
					<input type="hidden" name="pl_key" value="<?php echo esc_attr( $order->get_order_key() ); ?>">
					<button type="submit" name="pl_proof_action" value="approve" class="button alt"><?php esc_html_e( 'Approve and start production', 'pairloom-core' ); ?></button>
				</form>
				<details class="pl-changes">
					<summary><?php esc_html_e( 'Request changes instead', 'pairloom-core' ); ?></summary>
					<form method="post">
						<?php wp_nonce_field( 'pairloom_proof_' . $order->get_id(), '_plnonce' ); ?>
						<input type="hidden" name="pl_order" value="<?php echo esc_attr( $order->get_id() ); ?>">
						<input type="hidden" name="pl_key" value="<?php echo esc_attr( $order->get_order_key() ); ?>">
						<label for="pl_changes"><?php esc_html_e( 'What should we change?', 'pairloom-core' ); ?></label>
						<textarea id="pl_changes" name="pl_changes" rows="3" maxlength="1000" required></textarea>
						<button type="submit" name="pl_proof_action" value="changes" class="button"><?php esc_html_e( 'Send to the designer', 'pairloom-core' ); ?></button>
					</form>
				</details>
			</div>
		<?php endif; ?>

		<?php if ( $order->get_meta( '_pl_tracking' ) ) : ?>
			<p class="pl-tracking">
				<?php echo esc_html( trim( $order->get_meta( '_pl_carrier' ) . ' ' . __( 'tracking:', 'pairloom-core' ) ) ); ?>
				<?php if ( $order->get_meta( '_pl_tracking_url' ) ) : ?>
					<a href="<?php echo esc_url( $order->get_meta( '_pl_tracking_url' ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $order->get_meta( '_pl_tracking' ) ); ?></a>
				<?php else : ?>
					<strong><?php echo esc_html( $order->get_meta( '_pl_tracking' ) ); ?></strong>
				<?php endif; ?>
			</p>
		<?php endif; ?>

		<ul class="pl-order-items">
			<?php
			foreach ( $order->get_items() as $item ) :
				$product = $item->get_product();
				$digital = pairloom_digital_status( $order, $item );
				?>
				<li>
					<?php
					if ( $product ) {
						echo wp_kses_post( $product->get_image( 'woocommerce_gallery_thumbnail' ) );
					}
					?>
					<div>
						<strong><?php echo esc_html( $item->get_name() ); ?> &times; <?php echo esc_html( $item->get_quantity() ); ?></strong>
						<?php foreach ( pairloom_describe( pairloom_item_data( $item ) ) as $row ) : ?>
							<span class="pl-meta"><?php echo esc_html( $row[0] ); ?>: <?php echo esc_html( $row[1] ); ?></span>
						<?php endforeach; ?>
						<?php if ( $digital ) : ?>
							<span class="pl-digital-state"><?php esc_html_e( 'Digital half:', 'pairloom-core' ); ?> <?php echo esc_html( $digital ); ?></span>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php if ( $order->is_download_permitted() && $order->get_downloadable_items() ) : ?>
			<div class="pl-downloads">
				<h3><?php esc_html_e( 'Your digital halves', 'pairloom-core' ); ?></h3>
				<ul>
					<?php foreach ( $order->get_downloadable_items() as $dl ) : ?>
						<li><a href="<?php echo esc_url( $dl['download_url'] ); ?>"><?php echo esc_html( $dl['download_name'] ); ?></a> <small><?php echo esc_html( $dl['product_name'] ); ?></small></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * [pairloom_order_status] shortcode.
 *
 * @return string
 */
function pairloom_order_status_shortcode() {
	if ( ! pairloom_has_wc() ) {
		return '';
	}
	$order = null;
	$error = '';

	// Direct link from an email: ?pl_order=ID&pl_key=wc_order_xxx.
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['pl_order'] ) && ! empty( $_GET['pl_key'] ) ) {
		$maybe = wc_get_order( absint( $_GET['pl_order'] ) );
		if ( $maybe && hash_equals( $maybe->get_order_key(), sanitize_text_field( wp_unslash( $_GET['pl_key'] ) ) ) ) {
			$order = $maybe;
		} else {
			$error = __( 'We could not open that order link. Try looking it up below.', 'pairloom-core' );
		}
	} elseif ( isset( $_POST['pl_lookup'] ) ) {
		$number = isset( $_POST['pl_number'] ) ? absint( preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['pl_number'] ) ) ) ) : 0;
		$email  = isset( $_POST['pl_email'] ) ? sanitize_email( wp_unslash( $_POST['pl_email'] ) ) : '';
		if ( ! isset( $_POST['_pllookup'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_pllookup'] ) ), 'pairloom_lookup' ) ) {
			$error = __( 'The form expired. Please try again.', 'pairloom-core' );
		} elseif ( ! pairloom_rate_ok( 'lookup', 10, 600 ) ) {
			$error = __( 'Too many attempts. Please wait a few minutes and try again.', 'pairloom-core' );
		} else {
			$maybe = $number ? wc_get_order( $number ) : null;
			if ( $maybe && ! ( $maybe instanceof WC_Order_Refund ) && $email && 0 === strcasecmp( $maybe->get_billing_email(), $email ) ) {
				$order = $maybe;
			} else {
				$error = __( 'We could not find an order with that number and email. Check your confirmation email and try again.', 'pairloom-core' );
			}
		}
	}
	// phpcs:enable

	ob_start();
	echo '<div class="pl-order-status">';
	if ( function_exists( 'wc_print_notices' ) && WC()->session ) {
		wc_print_notices();
	}
	if ( $order ) {
		echo pairloom_order_card_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<p class="pl-lookup-again"><a href="' . esc_url( pairloom_page_url( 'order_status' ) ) . '">' . esc_html__( 'Look up another order', 'pairloom-core' ) . '</a></p>';
	} else {
		if ( $error ) {
			echo '<p class="pl-error" role="alert">' . esc_html( $error ) . '</p>';
		}
		?>
		<form method="post" class="pl-lookup" action="<?php echo esc_url( pairloom_page_url( 'order_status' ) ); ?>">
			<?php wp_nonce_field( 'pairloom_lookup', '_pllookup' ); ?>
			<p class="pl-field">
				<label for="pl_number"><?php esc_html_e( 'Order number', 'pairloom-core' ); ?></label>
				<input type="text" inputmode="numeric" id="pl_number" name="pl_number" required placeholder="1042" autocomplete="off">
			</p>
			<p class="pl-field">
				<label for="pl_email"><?php esc_html_e( 'Email used at checkout', 'pairloom-core' ); ?></label>
				<input type="email" id="pl_email" name="pl_email" required autocomplete="email">
			</p>
			<p><button type="submit" name="pl_lookup" value="1" class="button alt"><?php esc_html_e( 'Track my Pair', 'pairloom-core' ); ?></button></p>
		</form>
		<?php
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'pairloom_order_status', 'pairloom_order_status_shortcode' );

/**
 * Timeline on the thank-you page and the My Account order view.
 */
function pairloom_account_timeline( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	echo '<section class="pl-account-timeline"><h2>' . esc_html__( 'Where your Pair is', 'pairloom-core' ) . '</h2>';
	echo pairloom_timeline_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><a href="' . esc_url( pairloom_order_status_link( $order ) ) . '">' . esc_html__( 'Open the live status page', 'pairloom-core' ) . '</a></p></section>';
}
add_action( 'woocommerce_thankyou', 'pairloom_account_timeline', 5 );
add_action( 'woocommerce_view_order', 'pairloom_account_timeline', 5 );
