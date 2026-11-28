<?php
/**
 * Branded WooCommerce order emails + newsletter capture.
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extra email CSS (WooCommerce inlines it).
 *
 * @param string $css CSS.
 * @return string
 */
function plumbline_core_email_styles( $css ) {
	$css .= '
		#template_header { border-radius: 14px 14px 0 0; }
		#template_header h1 { font-family: Georgia, "Times New Roman", serif; font-weight: 600; letter-spacing: -0.01em; }
		#template_container { border-radius: 14px !important; border: 1px solid #e3dacb !important; box-shadow: none !important; }
		h2 { font-family: Georgia, "Times New Roman", serif; color: #17181c; }
		a { color: #2c49d6; }
		.pl-email-box { background: #f5efe4; border-radius: 12px; padding: 18px 20px; margin: 0 0 24px; }
		.pl-email-box h3 { margin: 0 0 8px; font-family: Georgia, serif; color: #17181c; }
		.pl-email-box ol, .pl-email-box ul { margin: 0; padding-left: 18px; }
		.pl-email-cta { display: inline-block; background: #2c49d6; color: #ffffff !important; text-decoration: none; padding: 12px 20px; border-radius: 999px; font-weight: bold; }
	';
	return $css;
}
add_filter( 'woocommerce_email_styles', 'plumbline_core_email_styles' );

/**
 * Footer text.
 *
 * @param string $text Text.
 * @return string
 */
function plumbline_core_email_footer( $text ) {
	/* translators: %s: site name */
	return sprintf( __( '%s — work aligned. Questions? Just reply to this email.', 'plumbline-core' ), get_bloginfo( 'name' ) );
}
add_filter( 'woocommerce_email_footer_text', 'plumbline_core_email_footer' );

/**
 * Contextual blocks after the order table in customer emails.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email?
 * @param bool     $plain_text    Plain text?
 * @param WC_Email $email         Email object.
 */
function plumbline_core_email_after_order( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email ) {
		return;
	}
	$track_url   = add_query_arg( 'order', $order->get_order_number(), plumbline_core_page_url( 'track' ) );
	$booking_url = plumbline_core_page_url( 'booking' );

	if ( $plain_text ) {
		if ( 'customer_processing_order' === $email->id ) {
			echo "\n" . esc_html__( 'What happens next: we pack and check your order within 1–2 working days, then email tracking details.', 'plumbline-core' ) . "\n";
			echo esc_html__( 'Track your order:', 'plumbline-core' ) . ' ' . esc_url_raw( $track_url ) . "\n";
		}
		if ( 'customer_completed_order' === $email->id ) {
			echo "\n" . esc_html__( 'Book a free setup call:', 'plumbline-core' ) . ' ' . esc_url_raw( $booking_url ) . "\n";
		}
		return;
	}

	if ( 'customer_processing_order' === $email->id || 'customer_on_hold_order' === $email->id ) {
		?>
		<div class="pl-email-box">
			<h3><?php esc_html_e( 'What happens next', 'plumbline-core' ); ?></h3>
			<ol>
				<li><?php esc_html_e( 'We pack and quality-check your order within 1–2 working days.', 'plumbline-core' ); ?></li>
				<li><?php esc_html_e( 'You get a “shipped” email with tracking.', 'plumbline-core' ); ?></li>
				<li><?php esc_html_e( 'Your home trial starts the day it arrives.', 'plumbline-core' ); ?></li>
			</ol>
			<p style="margin:14px 0 0"><a class="pl-email-cta" href="<?php echo esc_url( $track_url ); ?>"><?php esc_html_e( 'Track your order', 'plumbline-core' ); ?></a></p>
		</div>
		<?php
	}

	if ( 'customer_completed_order' === $email->id ) {
		$review_links = array();
		foreach ( $order->get_items() as $item ) {
			$review_links[] = '<a href="' . esc_url( get_permalink( $item->get_product_id() ) . '#reviews' ) . '">' . esc_html( $item->get_name() ) . '</a>';
		}
		?>
		<div class="pl-email-box">
			<h3><?php esc_html_e( 'Set it up right in 10 minutes', 'plumbline-core' ); ?></h3>
			<ul>
				<li><?php esc_html_e( 'Seat: feet flat, knees just below hips.', 'plumbline-core' ); ?></li>
				<li><?php esc_html_e( 'Desk: elbows at about 90°, shoulders relaxed.', 'plumbline-core' ); ?></li>
				<li><?php esc_html_e( 'Screen: top edge at or slightly below eye level, an arm’s length away.', 'plumbline-core' ); ?></li>
			</ul>
			<p style="margin:14px 0 0"><a class="pl-email-cta" href="<?php echo esc_url( $booking_url ); ?>"><?php esc_html_e( 'Book a free setup call', 'plumbline-core' ); ?></a></p>
		</div>
		<?php if ( $review_links ) : ?>
			<p><?php esc_html_e( 'After a couple of weeks, tell other people how it is going:', 'plumbline-core' ); ?> <?php echo wp_kses_post( implode( ', ', $review_links ) ); ?></p>
		<?php endif; ?>
		<?php
	}

	$tracking = plumbline_core_tracking_html( $order );
	if ( $tracking && in_array( $email->id, array( 'customer_completed_order', 'customer_invoice', 'customer_note' ), true ) ) {
		echo '<div class="pl-email-box">' . wp_kses_post( $tracking ) . '</div>';
	}
}
add_action( 'woocommerce_email_after_order_table', 'plumbline_core_email_after_order', 20, 4 );

/* -------------------------------------------------------------------------
 * Newsletter capture (simple list, exportable as CSV from Tools → Plumbline setup)
 * ---------------------------------------------------------------------- */

/**
 * Handle sign-ups.
 */
function plumbline_core_handle_newsletter() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'newsletter', $back );

	if ( ! isset( $_POST['plumbline_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['plumbline_newsletter_nonce'] ), 'plumbline_newsletter' ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	if ( ! empty( $_POST['company'] ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'ok', $back ) . '#newsletter' );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	$list = get_option( 'plumbline_subscribers', array() );
	if ( ! isset( $list[ strtolower( $email ) ] ) ) {
		$list[ strtolower( $email ) ] = time();
		update_option( 'plumbline_subscribers', $list, false );
	}
	wp_safe_redirect( add_query_arg( 'newsletter', 'ok', $back ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_plumbline_newsletter', 'plumbline_core_handle_newsletter' );
add_action( 'admin_post_nopriv_plumbline_newsletter', 'plumbline_core_handle_newsletter' );
