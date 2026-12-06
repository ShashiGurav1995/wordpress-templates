<?php
/**
 * Order emails: brand colours, a "what happens next" box that knows about proofs, studio time,
 * gift dates and the digital half, keepsake care tips and review prompts.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply Quillbyte colours to WooCommerce emails (only where defaults are untouched).
 *
 * @param bool $force Overwrite custom values.
 */
function quillbyte_core_brand_emails( $force = false ) {
	$defaults = array(
		'woocommerce_email_base_color'            => array( '#272554', '#720eec' ),
		'woocommerce_email_background_color'      => array( '#f1eff6', '#f7f7f7' ),
		'woocommerce_email_body_background_color' => array( '#ffffff', '#ffffff' ),
		'woocommerce_email_text_color'            => array( '#272554', '#3c3c3c' ),
	);
	foreach ( $defaults as $option => $vals ) {
		$current = get_option( $option );
		if ( $force || ! $current || in_array( strtolower( (string) $current ), array( $vals[1], '#7f54b3', '#96588a', '#636363', '#8a8a8a', '#1e1e1e' ), true ) ) {
			update_option( $option, $vals[0] );
		}
	}
	if ( $force || ! get_option( 'woocommerce_email_footer_text' ) || false !== stripos( (string) get_option( 'woocommerce_email_footer_text' ), 'WooCommerce' ) ) {
		update_option( 'woocommerce_email_footer_text', __( '{site_title}: personalised keepsakes with a digital half. Reprints are free if we got it wrong.', 'quillbyte-core' ) );
	}
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function quillbyte_core_email_styles( $css ) {
	return $css . '
	.qb-email-box{background:#f1eff6;border-left:4px solid #f0b43c;padding:16px 18px;margin:0 0 20px;border-radius:0 10px 10px 0}
	.qb-email-box--digital{border-left-color:#7c8bff}
	.qb-email-box h3{margin:0 0 8px;font-size:16px}
	.qb-email-box ol,.qb-email-box ul{margin:0;padding-left:18px}
	.qb-email-box li{margin:0 0 6px}
	.qb-email-btn{display:inline-block;background:#272554;color:#ffffff !important;text-decoration:none;font-weight:bold;padding:11px 18px;border-radius:999px}';
}
add_filter( 'woocommerce_email_styles', 'quillbyte_core_email_styles' );

/**
 * Next steps for an order, in plain sentences.
 *
 * @param WC_Order $order Order.
 * @return string[]
 */
function quillbyte_core_next_steps( $order ) {
	$steps = array();
	$gifts = array();
	$days  = 0;
	foreach ( $order->get_items() as $item ) {
		$d = quillbyte_core_item_personal( $item );
		if ( ! empty( $d['qb_gift']['email'] ) ) {
			$gifts[] = $d['qb_gift'];
		}
		$p = $item->get_product();
		if ( $p && ! $p->is_virtual() ) {
			$days = max( $days, (int) get_post_meta( $p->get_parent_id() ? $p->get_parent_id() : $p->get_id(), '_qb_make_days', true ) );
		}
	}
	if ( quillbyte_core_order_has_digital( $order ) ) {
		$steps[] = __( 'The digital half: instant files are in this email and your account now. Anything we personalise by hand (voice edits, animations, slideshows) follows within 2 working days.', 'quillbyte-core' );
	}
	foreach ( $gifts as $g ) {
		/* translators: 1: email, 2: date */
		$steps[] = sprintf( __( 'Gift email: we send the digital half to %1$s at 9am on %2$s, and copy you in.', 'quillbyte-core' ), $g['email'], quillbyte_core_human_date( $g['date'] ) );
	}
	if ( quillbyte_core_order_ships( $order ) ) {
		if ( quillbyte_core_order_wants_proof( $order ) ) {
			$steps[] = __( 'Your proof: our studio emails it within 1 working day. Approve it, or ask for changes, with one click.', 'quillbyte-core' );
		}
		/* translators: %d: working days */
		$steps[] = sprintf( _n( 'In the studio: about %d working day to print, bind or engrave your piece.', 'In the studio: about %d working days to print, bind or engrave your piece.', max( 1, $days ), 'quillbyte-core' ), max( 1, $days ) );
		$steps[] = __( 'Shipped: you get an email with your tracking link.', 'quillbyte-core' );
	}
	return $steps;
}

/**
 * Add blocks before the order table.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function quillbyte_core_email_extras( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! $order instanceof WC_Order ) {
		return;
	}
	$status_url = quillbyte_core_order_link( $order );

	if ( in_array( $email->id, array( 'customer_processing_order', 'customer_on_hold_order' ), true ) ) {
		$steps = quillbyte_core_next_steps( $order );
		if ( ! $steps ) {
			return;
		}
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'What happens next', 'quillbyte-core' ) . "\n";
			foreach ( $steps as $n => $step ) {
				echo esc_html( ( $n + 1 ) . '. ' . $step ) . "\n";
			}
			echo esc_html__( 'Follow your order:', 'quillbyte-core' ) . ' ' . esc_url_raw( $status_url ) . "\n\n";
			return;
		}
		?>
		<div class="qb-email-box">
			<h3><?php esc_html_e( 'What happens next', 'quillbyte-core' ); ?></h3>
			<ol>
				<?php foreach ( $steps as $step ) : ?>
					<li><?php echo esc_html( $step ); ?></li>
				<?php endforeach; ?>
			</ol>
			<p style="margin:12px 0 0"><a class="qb-email-btn" href="<?php echo esc_url( $status_url ); ?>"><?php esc_html_e( 'Follow your order', 'quillbyte-core' ); ?></a></p>
		</div>
		<?php
		return;
	}

	if ( 'customer_completed_order' === $email->id ) {
		$links = array();
		foreach ( $order->get_items() as $item ) {
			$product = $item->get_product();
			if ( $product ) {
				$parent  = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
				$links[] = array( $parent->get_name(), get_permalink( $parent->get_id() ) . '#reviews' );
			}
		}
		$tips = array(
			__( 'Keep prints out of direct sun. Our archival inks are rated for 100 years indoors, not on a sunny windowsill.', 'quillbyte-core' ),
			__( 'The QR codes and tap tags point to your keepsake page, which we host for at least 10 years. Nothing to renew.', 'quillbyte-core' ),
			__( 'Download a copy of the digital half for your own records too. It stays in your account either way.', 'quillbyte-core' ),
		);
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Keeping it for years', 'quillbyte-core' ) . "\n";
			foreach ( $tips as $tip ) {
				echo '- ' . esc_html( $tip ) . "\n";
			}
			echo "\n";
			foreach ( $links as $l ) {
				echo esc_html__( 'Review', 'quillbyte-core' ) . ' ' . esc_html( $l[0] ) . ': ' . esc_url_raw( $l[1] ) . "\n";
			}
			return;
		}
		?>
		<div class="qb-email-box">
			<h3><?php esc_html_e( 'Keeping it for years', 'quillbyte-core' ); ?></h3>
			<ul>
				<?php foreach ( $tips as $tip ) : ?>
					<li><?php echo esc_html( $tip ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php if ( $links ) : ?>
			<div class="qb-email-box qb-email-box--digital">
				<h3><?php esc_html_e( 'How did it land? Tell the next gift-giver', 'quillbyte-core' ); ?></h3>
				<ul>
					<?php foreach ( $links as $l ) : ?>
						<?php /* translators: %s: product name */ ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( sprintf( __( 'Review %s', 'quillbyte-core' ), $l[0] ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php
	}
}
add_action( 'woocommerce_email_before_order_table', 'quillbyte_core_email_extras', 5, 4 );

/**
 * Tracking line in any customer email once an order has tracking.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 * @param WC_Email $email         Email.
 */
function quillbyte_core_email_tracking( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $order instanceof WC_Order || ( $email && 'qb_customer_shipped_order' === $email->id ) ) {
		return;
	}
	$t = quillbyte_core_tracking( $order );
	if ( ! $t ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Tracking', 'quillbyte-core' ) . ': ' . esc_html( $t['carrier'] . ' ' . $t['number'] ) . ( $t['url'] ? ' ' . esc_url_raw( $t['url'] ) : '' ) . "\n";
		return;
	}
	echo '<p><strong>' . esc_html__( 'Tracking', 'quillbyte-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ', ' . ( $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['number'] ) . '</a>' : esc_html( $t['number'] ) ) . '</p>';
}
add_action( 'woocommerce_email_order_meta', 'quillbyte_core_email_tracking', 20, 4 );

/**
 * Admin new-order email: flag proofs and gift dates so the studio can plan.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 * @param WC_Email $email         Email.
 */
function quillbyte_core_admin_email_flags( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $sent_to_admin || ! $order instanceof WC_Order || ! $email || 'new_order' !== $email->id ) {
		return;
	}
	$flags = array();
	if ( quillbyte_core_order_wants_proof( $order ) ) {
		$flags[] = __( 'Proof requested: add the proof link and set the status to “Proof sent”.', 'quillbyte-core' );
	}
	foreach ( $order->get_items() as $item ) {
		$d = quillbyte_core_item_personal( $item );
		if ( ! empty( $d['qb_gift']['date'] ) ) {
			/* translators: 1: product, 2: date */
			$flags[] = sprintf( __( 'Gift date for %1$s: %2$s. Attach personalised files before then.', 'quillbyte-core' ), $item->get_name(), quillbyte_core_human_date( $d['qb_gift']['date'] ) );
		}
	}
	if ( ! $flags ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html( implode( "\n", $flags ) ) . "\n\n";
		return;
	}
	echo '<div class="qb-email-box"><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $flags ) ) . '</li></ul></div>';
}
add_action( 'woocommerce_email_before_order_table', 'quillbyte_core_admin_email_flags', 5, 4 );
