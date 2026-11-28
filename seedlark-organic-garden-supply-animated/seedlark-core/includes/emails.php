<?php
/**
 * Branded WooCommerce order emails.
 * Colours are applied once by Tools → Seedlark Setup (WooCommerce → Settings → Emails stays editable).
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand email colour options.
 *
 * @return array option => value
 */
function seedlark_core_email_brand_options() {
	return array(
		'woocommerce_email_base_color'            => '#1f3b2d',
		'woocommerce_email_background_color'      => '#f3ebdd',
		'woocommerce_email_body_background_color' => '#fbf7ef',
		'woocommerce_email_text_color'            => '#1c231e',
		'woocommerce_email_footer_text_color'     => '#5d6b60',
	);
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function seedlark_core_email_styles( $css ) {
	return $css . '
		#template_header h1, h1 { font-family: Georgia, "Times New Roman", serif !important; font-weight: 600 !important; letter-spacing: -0.01em; }
		h2, h3 { font-family: Georgia, "Times New Roman", serif !important; color: #1f3b2d !important; }
		#template_container { border-radius: 14px !important; overflow: hidden; border: 1px solid #e2d9c8 !important; box-shadow: none !important; }
		a { color: #3e6b48 !important; }
		.sl-email-next { background: #e4f0d6; border-radius: 12px; padding: 16px 20px; margin: 24px 0 8px; }
		.sl-email-next ol { margin: 8px 0 0; padding-left: 18px; }
		.sl-email-tip { border-left: 4px solid #f4c76b; padding: 8px 14px; margin: 16px 0; background: #fbedc9; }
	';
}
add_filter( 'woocommerce_email_styles', 'seedlark_core_email_styles' );

/**
 * Footer text.
 *
 * @param string $text Text.
 * @return string
 */
function seedlark_core_email_footer_text( $text ) {
	/* translators: %s: site name */
	return sprintf( __( '%s — organic garden supply, shipped plastic-light. Reply to this email any time; a real grower reads it.', 'seedlark-core' ), get_bloginfo( 'name' ) );
}
add_filter( 'woocommerce_email_footer_text', 'seedlark_core_email_footer_text' );

/**
 * Seasonal tip based on the current month (northern hemisphere default; filterable).
 *
 * @return string
 */
function seedlark_core_seasonal_tip() {
	$month = (int) wp_date( 'n' );
	$tips  = array(
		'winter' => __( 'Winter is planning season: order seed early, and start onions and leeks indoors 10–12 weeks before your last frost.', 'seedlark-core' ),
		'spring' => __( 'Harden off seedlings for a week before transplanting — a few hours outdoors a day, building up to overnight.', 'seedlark-core' ),
		'summer' => __( 'Water deeply in the morning and mulch 5–8 cm thick to keep roots cool and cut watering in half.', 'seedlark-core' ),
		'fall'   => __( 'Top beds with compost and sow a cover crop now — next spring’s soil will thank you.', 'seedlark-core' ),
	);
	$season = ( $month <= 2 || 12 === $month ) ? 'winter' : ( $month <= 5 ? 'spring' : ( $month <= 8 ? 'summer' : 'fall' ) );
	return (string) apply_filters( 'seedlark_email_tip', $tips[ $season ], $season );
}

/**
 * "What happens next" + grow tip in customer order emails.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email object.
 */
function seedlark_core_email_next_steps( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! in_array( $email->id, array( 'customer_processing_order', 'customer_on_hold_order', 'customer_completed_order' ), true ) ) {
		return;
	}
	$track = seedlark_core_page_url( 'order-status' );
	if ( 'customer_completed_order' === $email->id ) {
		$heading = __( 'Grow notes', 'seedlark-core' );
		$steps   = array(
			__( 'Check your box for the planting card matched to your order.', 'seedlark-core' ),
			__( 'Seeds didn’t sprout? Our 60-day Grow Guarantee has you covered.', 'seedlark-core' ),
			__( 'In two weeks we’ll ask how it’s growing — your review helps other gardeners.', 'seedlark-core' ),
		);
	} else {
		$heading = __( 'What happens next', 'seedlark-core' );
		$steps   = array(
			__( 'We pick and pack your order within 1–2 business days.', 'seedlark-core' ),
			__( 'You’ll get a “Shipped” email with your tracking number.', 'seedlark-core' ),
			__( 'Delivery takes 3–5 business days on standard shipping.', 'seedlark-core' ),
		);
	}

	if ( $plain_text ) {
		echo "\n" . esc_html( strtoupper( $heading ) ) . "\n";
		foreach ( $steps as $i => $step ) {
			echo esc_html( ( $i + 1 ) . '. ' . $step ) . "\n";
		}
		echo "\n" . esc_html__( 'Track your order:', 'seedlark-core' ) . ' ' . esc_url_raw( $track ) . "\n";
		echo esc_html__( 'Grow tip:', 'seedlark-core' ) . ' ' . esc_html( seedlark_core_seasonal_tip() ) . "\n\n";
		return;
	}
	echo '<div class="sl-email-next"><strong>' . esc_html( $heading ) . '</strong><ol>';
	foreach ( $steps as $step ) {
		echo '<li>' . esc_html( $step ) . '</li>';
	}
	echo '</ol><p style="margin:10px 0 0"><a href="' . esc_url( $track ) . '">' . esc_html__( 'Track your order', 'seedlark-core' ) . ' →</a></p></div>';
	echo '<p class="sl-email-tip"><strong>' . esc_html__( 'Grow tip:', 'seedlark-core' ) . '</strong> ' . esc_html( seedlark_core_seasonal_tip() ) . '</p>';
}
add_action( 'woocommerce_email_after_order_table', 'seedlark_core_email_next_steps', 20, 4 );

/**
 * Show tracking in emails once the order has it.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 */
function seedlark_core_email_tracking( $order, $sent_to_admin, $plain_text ) {
	if ( ! function_exists( 'seedlark_core_tracking_html' ) ) {
		return;
	}
	$html = seedlark_core_tracking_html( $order );
	if ( ! $html ) {
		return;
	}
	if ( $plain_text ) {
		echo esc_html__( 'Tracking:', 'seedlark-core' ) . ' ' . esc_html( wp_strip_all_tags( $html ) ) . "\n";
	} else {
		echo '<p><strong>' . esc_html__( 'Tracking:', 'seedlark-core' ) . '</strong> ' . wp_kses_post( $html ) . '</p>';
	}
}
add_action( 'woocommerce_email_order_meta', 'seedlark_core_email_tracking', 20, 3 );
