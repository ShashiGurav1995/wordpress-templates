<?php
/**
 * Branded WooCommerce order emails.
 * Colours are applied once by Tools → Panforge Setup (WooCommerce → Settings → Emails stays editable).
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand email colour options.
 *
 * @return array option => value
 */
function panforge_core_email_brand_options() {
	return array(
		'woocommerce_email_base_color'            => '#22201d',
		'woocommerce_email_background_color'      => '#efe8dc',
		'woocommerce_email_body_background_color' => '#fbf8f2',
		'woocommerce_email_text_color'            => '#22201d',
		'woocommerce_email_footer_text_color'     => '#6b655c',
	);
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function panforge_core_email_styles( $css ) {
	return $css . '
		#template_header h1, h1 { font-family: "Helvetica Neue", Arial, sans-serif !important; font-weight: 800 !important; letter-spacing: -0.02em; }
		h2, h3 { font-family: "Helvetica Neue", Arial, sans-serif !important; color: #22201d !important; }
		#template_container { border-radius: 16px !important; overflow: hidden; border: 1px solid #ddd3c3 !important; box-shadow: none !important; }
		a { color: #b8572b !important; }
		.pf-email-next { background: #e9efe6; border-radius: 12px; padding: 16px 20px; margin: 24px 0 8px; }
		.pf-email-next ol { margin: 8px 0 0; padding-left: 18px; }
		.pf-email-tip { border-left: 4px solid #b8572b; padding: 8px 14px; margin: 16px 0; background: #f8ece3; }
		.pf-email-tip--edge { border-left-color: #22201d; background: #f1eee9; }
	';
}
add_filter( 'woocommerce_email_styles', 'panforge_core_email_styles' );

/**
 * Footer text.
 *
 * @return string
 */
function panforge_core_email_footer_text() {
	/* translators: %s: site name */
	return sprintf( __( '%s — specialty kitchen tools, tested and packed by cooks. Reply to this email any time; someone who sharpens knives for a living reads it.', 'panforge-core' ), get_bloginfo( 'name' ) );
}
add_filter( 'woocommerce_email_footer_text', 'panforge_core_email_footer_text' );

/**
 * Tool-care tip based on the month (filterable).
 *
 * @return string
 */
function panforge_core_care_tip() {
	$month = (int) wp_date( 'n' );
	$tips  = array(
		'winter' => __( 'Winter braise season: preheat cast iron for 5 minutes on medium before it meets the oven — even heat, no hot spots.', 'panforge-core' ),
		'spring' => __( 'Spring clean: rub wooden boards and spoons with food-safe oil, leave overnight, buff in the morning. They’ll stop drinking water.', 'panforge-core' ),
		'summer' => __( 'Tomato season: a sharp knife slides through skins without pressure. If you have to saw, it’s time to hone — 5 strokes a side.', 'panforge-core' ),
		'fall'   => __( 'Carbon steel turning blue-grey? That’s patina, and it protects the blade. Wipe dry after every use and it only gets better.', 'panforge-core' ),
	);
	$season = ( $month <= 2 || 12 === $month ) ? 'winter' : ( $month <= 5 ? 'spring' : ( $month <= 8 ? 'summer' : 'fall' ) );
	return (string) apply_filters( 'panforge_email_tip', $tips[ $season ], $season );
}

/**
 * "What happens next" + care tip in customer order emails.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email object.
 */
function panforge_core_email_next_steps( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! in_array( $email->id, array( 'customer_processing_order', 'customer_on_hold_order', 'customer_completed_order' ), true ) ) {
		return;
	}
	$track = panforge_core_page_url( 'order-status' );
	if ( 'customer_completed_order' === $email->id ) {
		$heading = __( 'Happy cooking', 'panforge-core' );
		$steps   = array(
			__( 'Read the care card in the box before first use — carbon steel and cast iron need a quick seasoning, everything else is ready to go.', 'panforge-core' ),
			__( 'Something not right? Our Forged-for-Life Promise covers 60-day returns and free sharpening on every knife we sell.', 'panforge-core' ),
			__( 'In three weeks we’ll ask what you cooked first — your review helps other cooks choose.', 'panforge-core' ),
		);
	} else {
		$heading = __( 'What happens next', 'panforge-core' );
		$steps   = array(
			__( 'We inspect every edge and pack your order within 1–2 business days.', 'panforge-core' ),
			__( 'You’ll get a “Shipped” email with your tracking number.', 'panforge-core' ),
			__( 'Knives travel in a blade guard; the courier will ask an adult (18+) to sign.', 'panforge-core' ),
		);
	}

	if ( $plain_text ) {
		echo "\n" . esc_html( strtoupper( $heading ) ) . "\n";
		foreach ( $steps as $i => $step ) {
			echo esc_html( ( $i + 1 ) . '. ' . $step ) . "\n";
		}
		echo "\n" . esc_html__( 'Track your order:', 'panforge-core' ) . ' ' . esc_url_raw( $track ) . "\n";
		echo esc_html__( 'Care tip:', 'panforge-core' ) . ' ' . esc_html( panforge_core_care_tip() ) . "\n\n";
		return;
	}
	echo '<div class="pf-email-next"><strong>' . esc_html( $heading ) . '</strong><ol>';
	foreach ( $steps as $step ) {
		echo '<li>' . esc_html( $step ) . '</li>';
	}
	echo '</ol><p style="margin:10px 0 0"><a href="' . esc_url( $track ) . '">' . esc_html__( 'Track your order', 'panforge-core' ) . ' →</a></p></div>';
	echo '<p class="pf-email-tip"><strong>' . esc_html__( 'Care tip:', 'panforge-core' ) . '</strong> ' . esc_html( panforge_core_care_tip() ) . '</p>';
}
add_action( 'woocommerce_email_after_order_table', 'panforge_core_email_next_steps', 20, 4 );

/**
 * Show tracking in emails once the order has it.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 */
function panforge_core_email_tracking( $order, $sent_to_admin, $plain_text ) {
	$html = panforge_core_tracking_html( $order );
	if ( ! $html ) {
		return;
	}
	if ( $plain_text ) {
		echo esc_html__( 'Tracking:', 'panforge-core' ) . ' ' . esc_html( wp_strip_all_tags( $html ) ) . "\n";
	} else {
		echo '<p><strong>' . esc_html__( 'Tracking:', 'panforge-core' ) . '</strong> ' . wp_kses_post( $html ) . '</p>';
	}
}
add_action( 'woocommerce_email_order_meta', 'panforge_core_email_tracking', 20, 3 );

/**
 * Admin new-order email: packer note for sharp-edged tools (blade guard + adult signature) and engraving jobs.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email.
 */
function panforge_core_email_packer_note( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $sent_to_admin ) {
		return;
	}
	$blades  = array();
	$engrave = array();
	foreach ( $order->get_items() as $item ) {
		if ( panforge_core_is_blade( $item->get_product() ) ) {
			$blades[] = $item->get_name();
		}
		$text = $item->get_meta( __( 'Engraving', 'panforge-core' ) );
		if ( $text ) {
			$engrave[] = $item->get_name() . ' → “' . $text . '”';
		}
	}
	$notes = array();
	if ( $blades ) {
		$notes[] = __( 'Packer note — sharp edge (blade guard, adult-signature service):', 'panforge-core' ) . ' ' . implode( ', ', $blades );
	}
	if ( $engrave ) {
		$notes[] = __( 'Engraving queue:', 'panforge-core' ) . ' ' . implode( '; ', $engrave );
	}
	foreach ( $notes as $msg ) {
		if ( $plain_text ) {
			echo "\n" . esc_html( $msg ) . "\n";
		} else {
			echo '<p class="pf-email-tip pf-email-tip--edge">' . esc_html( $msg ) . '</p>';
		}
	}
}
add_action( 'woocommerce_email_after_order_table', 'panforge_core_email_packer_note', 10, 4 );
