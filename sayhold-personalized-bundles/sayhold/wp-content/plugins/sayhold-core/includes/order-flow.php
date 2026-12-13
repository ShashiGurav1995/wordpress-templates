<?php
/**
 * Order flow: studio statuses (Proof sent → In the workshop → Shipped → Delivered), proof approval,
 * order timeline, order status lookup, the "Sayhold studio" box on the order screen and links in emails.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom statuses.
 *
 * @return array wc-slug => label
 */
function sayhold_custom_statuses() {
	return array(
		'wc-sh-proof'   => _x( 'Proof sent', 'Order status', 'sayhold-core' ),
		'wc-sh-making'  => _x( 'In the workshop', 'Order status', 'sayhold-core' ),
		'wc-sh-shipped' => _x( 'Shipped', 'Order status', 'sayhold-core' ),
	);
}

add_action(
	'init',
	function () {
		foreach ( sayhold_custom_statuses() as $slug => $label ) {
			register_post_status(
				$slug,
				array(
					'label'                     => $label,
					'public'                    => false,
					'exclude_from_search'       => false,
					'show_in_admin_all_list'    => true,
					'show_in_admin_status_list' => true,
					/* translators: %s: count. */
					'label_count'               => _n_noop( $label . ' <span class="count">(%s)</span>', $label . ' <span class="count">(%s)</span>', 'sayhold-core' ), // phpcs:ignore WordPress.WP.I18n
				)
			);
		}
	}
);

add_filter(
	'wc_order_statuses',
	function ( $statuses ) {
		$out = array();
		foreach ( $statuses as $k => $v ) {
			$out[ $k ] = $v;
			if ( 'wc-processing' === $k ) {
				$out = array_merge( $out, sayhold_custom_statuses() );
			}
		}
		if ( isset( $out['wc-completed'] ) ) {
			$out['wc-completed'] = _x( 'Delivered', 'Order status', 'sayhold-core' );
		}
		return $out;
	}
);

/**
 * The studio statuses are paid statuses (reports, downloads, "my orders" totals).
 */
add_filter(
	'woocommerce_order_is_paid_statuses',
	function ( $statuses ) {
		return array_merge( $statuses, array( 'sh-proof', 'sh-making', 'sh-shipped' ) );
	}
);
add_filter(
	'woocommerce_reports_order_statuses',
	function ( $statuses ) {
		if ( is_array( $statuses ) ) {
			$statuses = array_merge( $statuses, array( 'sh-proof', 'sh-making', 'sh-shipped' ) );
		}
		return $statuses;
	}
);

/**
 * Bulk actions on both order list screens.
 *
 * @param array $actions Actions.
 * @return array
 */
function sayhold_bulk_actions( $actions ) {
	$actions['mark_sh-proof']   = __( 'Change status to Proof sent', 'sayhold-core' );
	$actions['mark_sh-making']  = __( 'Change status to In the workshop', 'sayhold-core' );
	$actions['mark_sh-shipped'] = __( 'Change status to Shipped', 'sayhold-core' );
	return $actions;
}
add_filter( 'bulk_actions-edit-shop_order', 'sayhold_bulk_actions', 30 );
add_filter( 'bulk_actions-woocommerce_page_wc-orders', 'sayhold_bulk_actions', 30 );

/**
 * Record when each status was reached (for the timeline).
 */
add_action(
	'woocommerce_order_status_changed',
	function ( $order_id, $from, $to, $order ) {
		if ( $order && ! $order->get_meta( '_sh_at_' . $to ) ) {
			$order->update_meta_data( '_sh_at_' . $to, time() );
			$order->save_meta_data();
		}
	},
	10,
	4
);

/**
 * Timeline steps.
 *
 * @return array key => [ label, description ]
 */
function sayhold_order_steps() {
	return array(
		'ordered'   => array( __( 'Ordered', 'sayhold-core' ), __( 'We have your order and personalisation.', 'sayhold-core' ) ),
		'proof'     => array( __( 'Proof', 'sayhold-core' ), __( 'You check the engraving and Say page before we make it.', 'sayhold-core' ) ),
		'making'    => array( __( 'In the workshop', 'sayhold-core' ), __( 'Your studio is making it and fitting the tag.', 'sayhold-core' ) ),
		'shipped'   => array( __( 'Shipped', 'sayhold-core' ), __( 'On its way, with tracking.', 'sayhold-core' ) ),
		'delivered' => array( __( 'Delivered', 'sayhold-core' ), __( 'Tap it and listen.', 'sayhold-core' ) ),
	);
}

/**
 * Current step index (0–4) for an order, or -1 when cancelled, refunded or failed.
 *
 * @param WC_Order $order Order.
 * @return int
 */
function sayhold_order_step_index( $order ) {
	$map = array(
		'pending'    => 0,
		'on-hold'    => 0,
		'processing' => 0,
		'sh-proof'   => 1,
		'sh-making'  => 2,
		'sh-shipped' => 3,
		'completed'  => 4,
	);
	$s = $order->get_status();
	return isset( $map[ $s ] ) ? $map[ $s ] : -1;
}

/**
 * Timeline markup.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function sayhold_timeline_html( $order ) {
	$idx = sayhold_order_step_index( $order );
	if ( $idx < 0 ) {
		return '<p class="sh-timeline-off">' . esc_html( wc_get_order_status_name( $order->get_status() ) ) . '</p>';
	}
	$times = array(
		'ordered'   => $order->get_date_created() ? $order->get_date_created()->getTimestamp() : 0,
		'proof'     => (int) $order->get_meta( '_sh_at_sh-proof' ),
		'making'    => (int) $order->get_meta( '_sh_at_sh-making' ),
		'shipped'   => (int) $order->get_meta( '_sh_at_sh-shipped' ),
		'delivered' => (int) $order->get_meta( '_sh_at_completed' ),
	);
	$out = '<ol class="sh-timeline" aria-label="' . esc_attr__( 'Order progress', 'sayhold-core' ) . '">';
	$i   = 0;
	foreach ( sayhold_order_steps() as $key => $step ) {
		$cls  = $i < $idx ? 'is-done' : ( $i === $idx ? 'is-current' : '' );
		$out .= '<li class="sh-timeline__step ' . $cls . '"' . ( $i === $idx ? ' aria-current="step"' : '' ) . '>';
		$out .= '<span class="sh-timeline__dot" aria-hidden="true">' . ( $i < $idx ? sayhold_icon( 'check' ) : '' ) . '</span>';
		$out .= '<span class="sh-timeline__label">' . esc_html( $step[0] ) . '</span>';
		if ( $i <= $idx && ! empty( $times[ $key ] ) ) {
			$out .= '<span class="sh-timeline__date">' . esc_html( wp_date( 'j M', $times[ $key ] ) ) . '</span>';
		}
		$out .= '</li>';
		++$i;
	}
	$out  .= '</ol>';
	$steps = array_values( sayhold_order_steps() );
	$out  .= '<p class="sh-timeline__now">' . esc_html( $steps[ $idx ][1] ) . '</p>';
	return $out;
}

/**
 * Proof page URL for an order.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function sayhold_proof_url( $order ) {
	return add_query_arg(
		array(
			'order' => $order->get_id(),
			'key'   => $order->get_order_key(),
		),
		sayhold_page_url( 'proof' )
	);
}

/**
 * Tracking link for an order, or an empty string.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function sayhold_tracking_html( $order ) {
	$num     = $order->get_meta( '_sh_tracking' );
	$carrier = $order->get_meta( '_sh_carrier' );
	if ( ! $num ) {
		return '';
	}
	$urls = array(
		'USPS'  => 'https://tools.usps.com/go/TrackConfirmAction?tLabels=%s',
		'UPS'   => 'https://www.ups.com/track?tracknum=%s',
		'FedEx' => 'https://www.fedex.com/fedextrack/?trknbr=%s',
		'DHL'   => 'https://www.dhl.com/global-en/home/tracking/tracking-express.html?tracking-id=%s',
	);
	$label = trim( $carrier . ' ' . $num );
	if ( isset( $urls[ $carrier ] ) ) {
		return '<a href="' . esc_url( sprintf( $urls[ $carrier ], rawurlencode( $num ) ) ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
	}
	return esc_html( $label );
}

/**
 * Order card: number, timeline, items and Say pages. Used by order status lookup and My account.
 *
 * @param WC_Order $order     Order.
 * @param bool     $show_edit Show Say page edit links (only for the signed-in owner).
 * @return string
 */
function sayhold_order_card_html( $order, $show_edit = false ) {
	$say_ids = sayhold_order_say_ids( $order );
	ob_start();
	?>
	<section class="sh-ordercard">
		<header class="sh-ordercard__head">
			<div>
				<p class="sh-eyebrow">
					<?php
					/* translators: %s: order number. */
					echo esc_html( sprintf( __( 'Order #%s', 'sayhold-core' ), $order->get_order_number() ) );
					?>
				</p>
				<h2><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></h2>
			</div>
			<p class="sh-ordercard__meta">
				<?php echo esc_html( $order->get_date_created() ? wc_format_datetime( $order->get_date_created() ) : '' ); ?> ·
				<?php echo wp_kses_post( $order->get_formatted_order_total() ); ?>
			</p>
		</header>
		<?php echo sayhold_timeline_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( 'sh-proof' === $order->get_status() ) : ?>
			<p class="sh-ordercard__cta"><a class="sh-btn" href="<?php echo esc_url( sayhold_proof_url( $order ) ); ?>"><?php esc_html_e( 'Check and approve your proof', 'sayhold-core' ); ?></a></p>
		<?php endif; ?>
		<?php
		$track = sayhold_tracking_html( $order );
		if ( $track ) :
			?>
			<p class="sh-ordercard__track"><?php echo sayhold_icon( 'truck' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Tracking:', 'sayhold-core' ); ?> <?php echo $track; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endif; ?>
		<ul class="sh-ordercard__items">
			<?php foreach ( $order->get_items() as $item_id => $item ) : ?>
				<?php
				$sh  = sayhold_item_data( $item );
				$sid = isset( $say_ids[ $item_id ] ) ? $say_ids[ $item_id ] : 0;
				?>
				<li>
					<strong><?php echo esc_html( $item->get_name() ); ?> × <?php echo esc_html( $item->get_quantity() ); ?></strong>
					<?php if ( $sh ) : ?>
						<span class="sh-ordercard__pers">
							<?php
							$bits = array();
							foreach ( sayhold_describe( $sh ) as $row ) {
								$bits[] = $row[0] . ': ' . $row[1];
							}
							echo esc_html( implode( ' · ', $bits ) );
							?>
						</span>
					<?php endif; ?>
					<?php if ( $sid ) : ?>
						<?php $st = sayhold_say_state( $sid ); ?>
						<span class="sh-ordercard__say">
							<span class="sh-badge sh-badge--<?php echo esc_attr( $st ); ?>"><?php echo esc_html( sayhold_say_state_label( $st ) ); ?></span>
							<a href="<?php echo esc_url( sayhold_say_url( $sid ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open Say page', 'sayhold-core' ); ?></a>
							<?php if ( $show_edit ) : ?>
								· <a href="<?php echo esc_url( sayhold_say_edit_url( $sid ) ); ?>"><?php esc_html_e( 'Edit it', 'sayhold-core' ); ?></a>
							<?php endif; ?>
						</span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( ! $show_edit && $say_ids ) : ?>
			<p class="sh-hint"><?php esc_html_e( 'Your private edit links are in your order emails and in My account → Say pages.', 'sayhold-core' ); ?></p>
		<?php endif; ?>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * [sayhold_order_status] — look up an order by number and billing email.
 */
add_shortcode(
	'sayhold_order_status',
	function () {
		if ( ! sayhold_has_wc() ) {
			return '';
		}
		$out   = '';
		$num   = isset( $_POST['sh_order'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_order'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$email = isset( $_POST['sh_email'] ) ? sanitize_email( wp_unslash( $_POST['sh_email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$error = '';
		$found = null;
		if ( $num || $email ) {
			if ( ! isset( $_POST['sh_status_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sh_status_nonce'] ) ), 'sh_status' ) ) {
				$error = __( 'That form expired. Please try again.', 'sayhold-core' );
			} elseif ( ! sayhold_rate_ok( 'status', 10, 600 ) ) {
				$error = __( 'Too many tries. Please wait a few minutes.', 'sayhold-core' );
			} else {
				$order = wc_get_order( absint( ltrim( $num, '#' ) ) );
				if ( $order && $email && 0 === strcasecmp( $order->get_billing_email(), $email ) ) {
					$found = $order;
				} else {
					$error = __( 'We could not find an order with that number and email. Check both and try again.', 'sayhold-core' );
				}
			}
		}
		$out .= '<form class="sh-lookup" method="post">';
		$out .= wp_nonce_field( 'sh_status', 'sh_status_nonce', true, false );
		$out .= '<div class="sh-lookup__field"><label for="sh_order">' . esc_html__( 'Order number', 'sayhold-core' ) . '</label><input id="sh_order" name="sh_order" type="text" inputmode="numeric" required value="' . esc_attr( $num ) . '" placeholder="1042"></div>';
		$out .= '<div class="sh-lookup__field"><label for="sh_email">' . esc_html__( 'Billing email', 'sayhold-core' ) . '</label><input id="sh_email" name="sh_email" type="email" required value="' . esc_attr( $email ) . '" placeholder="you@example.com"></div>';
		$out .= '<button type="submit" class="sh-btn">' . esc_html__( 'Find my order', 'sayhold-core' ) . '</button>';
		$out .= '</form>';
		if ( $error ) {
			$out .= '<p class="sh-notice sh-notice--warn" role="alert">' . esc_html( $error ) . '</p>';
		}
		if ( $found ) {
			$owner = is_user_logged_in() && (int) $found->get_customer_id() === get_current_user_id();
			$out  .= sayhold_order_card_html( $found, $owner );
		} elseif ( is_user_logged_in() && ! $num ) {
			$recent = wc_get_orders(
				array(
					'customer_id' => get_current_user_id(),
					'limit'       => 3,
				)
			);
			if ( $recent ) {
				$out .= '<h2 class="sh-lookup__recent">' . esc_html__( 'Your recent orders', 'sayhold-core' ) . '</h2>';
				foreach ( $recent as $o ) {
					$out .= sayhold_order_card_html( $o, true );
				}
			}
		}
		return $out;
	}
);

/**
 * [sayhold_proof] — the proof approval page (?order=ID&key=ORDER_KEY).
 */
add_shortcode(
	'sayhold_proof',
	function () {
		if ( ! sayhold_has_wc() ) {
			return '';
		}
		$oid   = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		$key   = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$order = $oid ? wc_get_order( $oid ) : null;
		if ( ! $order || ! $key || ! hash_equals( $order->get_order_key(), $key ) ) {
			return '<p class="sh-notice">' . esc_html__( 'Open this page from the link in your proof email. You can also find your order on the order status page.', 'sayhold-core' ) . ' <a href="' . esc_url( sayhold_page_url( 'order-status' ) ) . '">' . esc_html__( 'Order status', 'sayhold-core' ) . '</a></p>';
		}
		$msg = '';
		if ( isset( $_POST['sh_proof_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sh_proof_nonce'] ) ), 'sh_proof_' . $order->get_id() ) ) {
			if ( 'sh-proof' === $order->get_status() && ! empty( $_POST['sh_approve'] ) ) {
				$order->update_meta_data( '_sh_proof_approved', time() );
				$order->delete_meta_data( '_sh_proof_changes' );
				$order->save();
				$order->update_status( 'sh-making', __( 'Customer approved the proof.', 'sayhold-core' ) );
				foreach ( sayhold_order_say_ids( $order ) as $sid ) {
					if ( get_post_meta( $sid, '_sh_link', true ) ) {
						sayhold_publish_say( $sid );
					}
				}
				do_action( 'sayhold_proof_response', $order->get_id(), 'approved', '' );
				$msg = __( 'Thank you. Your proof is approved and your piece is going into the workshop.', 'sayhold-core' );
			} elseif ( 'sh-proof' === $order->get_status() && ! empty( $_POST['sh_changes'] ) ) {
				$note = isset( $_POST['sh_change_note'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['sh_change_note'] ) ), 0, 1000 ) : '';
				if ( '' === trim( $note ) ) {
					$msg = __( 'Please tell us what to change.', 'sayhold-core' );
				} else {
					$order->update_meta_data( '_sh_proof_changes', $note );
					$order->save();
					/* translators: %s: customer note. */
					$order->add_order_note( sprintf( __( 'Customer asked for proof changes: %s', 'sayhold-core' ), $note ) );
					do_action( 'sayhold_proof_response', $order->get_id(), 'changes', $note );
					$msg = __( 'Got it. We will send a new proof, usually within one working day.', 'sayhold-core' );
				}
			}
			$order = wc_get_order( $order->get_id() );
		}
		ob_start();
		?>
		<div class="sh-proof">
			<?php if ( $msg ) : ?>
				<p class="sh-notice" role="status"><?php echo esc_html( $msg ); ?></p>
			<?php endif; ?>
			<?php echo sayhold_timeline_html( $order ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $order->get_meta( '_sh_proof_note' ) ) : ?>
				<div class="sh-proof__note"><strong><?php esc_html_e( 'From the studio:', 'sayhold-core' ); ?></strong> <?php echo esc_html( $order->get_meta( '_sh_proof_note' ) ); ?></div>
			<?php endif; ?>
			<?php
			$says = sayhold_order_say_ids( $order );
			foreach ( $order->get_items() as $item_id => $item ) :
				$sh = sayhold_item_data( $item );
				if ( ! $sh ) {
					continue;
				}
				$sid = isset( $says[ $item_id ] ) ? $says[ $item_id ] : 0;
				?>
				<article class="sh-proof__item">
					<h2><?php echo esc_html( $item->get_name() ); ?></h2>
					<?php
					echo sayhold_preview_markup( // phpcs:ignore WordPress.Security.EscapeOutput
						$item->get_product(),
						array(
							'shape'   => $sh['shape'],
							'line1'   => isset( $sh['lines'][0] ) ? $sh['lines'][0] : '',
							'line2'   => isset( $sh['lines'][1] ) ? $sh['lines'][1] : '',
							'for'     => $sh['for'],
							'from'    => $sh['from'],
							'format'  => $sh['format'],
							'message' => $sid ? get_post_meta( $sid, '_sh_message', true ) : $sh['message'],
							'code'    => $sid ? sayhold_pretty_code( get_post_meta( $sid, '_sh_code', true ) ) : '',
						)
					);
					?>
					<dl class="sh-proof__spec">
						<?php foreach ( sayhold_describe( $sh ) as $row ) : ?>
							<dt><?php echo esc_html( $row[0] ); ?></dt><dd><?php echo esc_html( $row[1] ); ?></dd>
						<?php endforeach; ?>
					</dl>
					<?php if ( $sid ) : ?>
						<p><a href="<?php echo esc_url( sayhold_say_edit_url( $sid ) ); ?>"><?php esc_html_e( 'Edit the Say page (recording, note, reveal date)', 'sayhold-core' ); ?></a></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
			<?php if ( 'sh-proof' === $order->get_status() ) : ?>
				<form method="post" class="sh-proof__actions">
					<?php wp_nonce_field( 'sh_proof_' . $order->get_id(), 'sh_proof_nonce' ); ?>
					<button type="submit" name="sh_approve" value="1" class="sh-btn"><?php esc_html_e( 'Approve and make it', 'sayhold-core' ); ?></button>
					<details class="sh-proof__changes">
						<summary class="sh-btn sh-btn--ghost"><?php esc_html_e( 'Request a change', 'sayhold-core' ); ?></summary>
						<label for="sh_change_note"><?php esc_html_e( 'What should we change?', 'sayhold-core' ); ?></label>
						<textarea id="sh_change_note" name="sh_change_note" rows="3"></textarea>
						<button type="submit" name="sh_changes" value="1" class="sh-btn sh-btn--ghost"><?php esc_html_e( 'Send change request', 'sayhold-core' ); ?></button>
					</details>
				</form>
			<?php elseif ( sayhold_order_step_index( $order ) > 1 ) : ?>
				<p class="sh-notice"><?php esc_html_e( 'This proof is approved. Spelling is locked in, but you can still change the recording on the Say page at any time.', 'sayhold-core' ); ?></p>
			<?php else : ?>
				<p class="sh-notice"><?php esc_html_e( 'Your proof is being prepared. We email you as soon as it is ready, usually within one working day.', 'sayhold-core' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}
);

/**
 * Timeline at the top of My account → View order.
 */
add_action(
	'woocommerce_view_order',
	function ( $order_id ) {
		$order = wc_get_order( $order_id );
		if ( $order ) {
			echo sayhold_order_card_html( $order, true ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	},
	5
);

/**
 * Studio box on the order edit screen (legacy and HPOS).
 */
add_action(
	'add_meta_boxes',
	function () {
		$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
		add_meta_box( 'sayhold_studio', __( 'Sayhold studio', 'sayhold-core' ), 'sayhold_studio_box', $screen, 'side', 'high' );
	}
);

/**
 * Render the studio box.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function sayhold_studio_box( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'sayhold_studio', 'sayhold_studio_nonce' );
	$status  = $order->get_status();
	$changes = $order->get_meta( '_sh_proof_changes' );
	echo '<p><strong>' . esc_html__( 'Step:', 'sayhold-core' ) . '</strong> ' . esc_html( wc_get_order_status_name( $status ) ) . '</p>';
	if ( $changes ) {
		echo '<p style="background:#fcf0e8;padding:8px;border-left:3px solid #b4462a"><strong>' . esc_html__( 'Change request:', 'sayhold-core' ) . '</strong><br>' . esc_html( $changes ) . '</p>';
	}
	echo '<p><label for="sh_proof_note"><strong>' . esc_html__( 'Note on the proof page', 'sayhold-core' ) . '</strong></label><textarea id="sh_proof_note" name="sh_proof_note" rows="3" style="width:100%">' . esc_textarea( $order->get_meta( '_sh_proof_note' ) ) . '</textarea></p>';
	echo '<p><label for="sh_carrier"><strong>' . esc_html__( 'Carrier', 'sayhold-core' ) . '</strong></label><select id="sh_carrier" name="sh_carrier" style="width:100%">';
	foreach ( array( '', 'USPS', 'UPS', 'FedEx', 'DHL', 'Other' ) as $c ) {
		printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $c ), selected( $order->get_meta( '_sh_carrier' ), $c, false ), esc_html( $c ? $c : '—' ) );
	}
	echo '</select></p>';
	echo '<p><label for="sh_tracking"><strong>' . esc_html__( 'Tracking number', 'sayhold-core' ) . '</strong></label><input type="text" id="sh_tracking" name="sh_tracking" style="width:100%" value="' . esc_attr( $order->get_meta( '_sh_tracking' ) ) . '"></p>';
	echo '<p style="display:flex;flex-wrap:wrap;gap:6px">';
	$buttons = array(
		'proof'   => __( 'Send proof', 'sayhold-core' ),
		'making'  => __( 'Mark in workshop', 'sayhold-core' ),
		'shipped' => __( 'Mark shipped', 'sayhold-core' ),
		'done'    => __( 'Mark delivered', 'sayhold-core' ),
	);
	foreach ( $buttons as $k => $label ) {
		printf( '<button type="submit" class="button%1$s" name="sh_action" value="%2$s">%3$s</button>', 'proof' === $k && in_array( $status, array( 'processing', 'on-hold' ), true ) ? ' button-primary' : '', esc_attr( $k ), esc_html( $label ) );
	}
	echo '</p><p class="description">' . esc_html__( 'Each step emails the customer. Proof sends them a link to approve or request changes.', 'sayhold-core' ) . '</p>';
	$says = sayhold_order_say_ids( $order );
	if ( $says ) {
		echo '<hr><p><strong>' . esc_html__( 'Say pages', 'sayhold-core' ) . '</strong></p><ul>';
		foreach ( $says as $sid ) {
			echo '<li><code>' . esc_html( sayhold_pretty_code( get_post_meta( $sid, '_sh_code', true ) ) ) . '</code> ' . esc_html( sayhold_say_state_label( sayhold_say_state( $sid ) ) ) . '<br><a href="' . esc_url( sayhold_say_url( $sid ) ) . '" target="_blank">' . esc_html__( 'Public', 'sayhold-core' ) . '</a> · <a href="' . esc_url( get_edit_post_link( $sid ) ) . '">' . esc_html__( 'Details', 'sayhold-core' ) . '</a></li>';
		}
		echo '</ul><p class="description">' . esc_html__( 'Program each tag with its public link.', 'sayhold-core' ) . '</p>';
	}
	echo '<p><a href="' . esc_url( sayhold_proof_url( $order ) ) . '" target="_blank">' . esc_html__( 'Open the customer proof page', 'sayhold-core' ) . '</a></p>';
}

add_action(
	'woocommerce_process_shop_order_meta',
	function ( $order_id ) {
		if ( ! isset( $_POST['sayhold_studio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sayhold_studio_nonce'] ) ), 'sayhold_studio' ) ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		$order->update_meta_data( '_sh_proof_note', isset( $_POST['sh_proof_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sh_proof_note'] ) ) : '' );
		$order->update_meta_data( '_sh_carrier', isset( $_POST['sh_carrier'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_carrier'] ) ) : '' );
		$order->update_meta_data( '_sh_tracking', isset( $_POST['sh_tracking'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_tracking'] ) ) : '' );
		$order->save();
		$action = isset( $_POST['sh_action'] ) ? sanitize_key( wp_unslash( $_POST['sh_action'] ) ) : '';
		$map    = array(
			'proof'   => 'sh-proof',
			'making'  => 'sh-making',
			'shipped' => 'sh-shipped',
			'done'    => 'completed',
		);
		if ( isset( $map[ $action ] ) ) {
			if ( 'proof' === $action ) {
				$order->delete_meta_data( '_sh_proof_changes' );
				$order->save();
				// Re-sending a proof from the same status still emails the customer.
				if ( 'sh-proof' === $order->get_status() ) {
					do_action( 'sayhold_resend_proof', $order->get_id() );
				}
			}
			// Prevent the order form's own status field from overriding the button.
			$_POST['order_status'] = 'wc-' . $map[ $action ];
			$order->update_status( $map[ $action ], __( 'Updated from the Sayhold studio box.', 'sayhold-core' ), true );
		}
	},
	50
);

/**
 * Proof link and Say page edit links in customer emails.
 */
add_action(
	'woocommerce_email_after_order_table',
	function ( $order, $sent_to_admin, $plain_text ) {
		if ( $sent_to_admin || ! $order instanceof WC_Order ) {
			return;
		}
		$says = sayhold_order_say_ids( $order );
		if ( ! $says ) {
			return;
		}
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Your Say pages', 'sayhold-core' ) . "\n";
			foreach ( $says as $sid ) {
				echo esc_html( get_post_meta( $sid, '_sh_for', true ) ) . ': ' . esc_url_raw( sayhold_say_edit_url( $sid ) ) . "\n";
			}
			return;
		}
		echo '<h2>' . esc_html__( 'Your Say pages', 'sayhold-core' ) . '</h2>';
		echo '<p>' . esc_html__( 'Add or change the recording any time from these private links. Keep them to yourself: the tag opens the public version.', 'sayhold-core' ) . '</p><ul>';
		foreach ( $says as $sid ) {
			/* translators: %s: recipient. */
			echo '<li><a href="' . esc_url( sayhold_say_edit_url( $sid ) ) . '">' . esc_html( sprintf( __( 'Say page for %s', 'sayhold-core' ), get_post_meta( $sid, '_sh_for', true ) ) ) . '</a> (' . esc_html( sayhold_pretty_code( get_post_meta( $sid, '_sh_code', true ) ) ) . ')</li>';
		}
		echo '</ul>';
	},
	20,
	3
);
