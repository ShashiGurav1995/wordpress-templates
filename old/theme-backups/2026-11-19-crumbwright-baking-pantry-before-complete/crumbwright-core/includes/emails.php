<?php
/**
 * Branded WooCommerce order emails.
 * Colours are applied once by Tools → Crumbwright Setup (WooCommerce → Settings → Emails stays editable).
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand email colour options.
 *
 * @return array option => value
 */
function crumbwright_core_email_brand_options() {
	return array(
		'woocommerce_email_base_color'            => '#3b241a',
		'woocommerce_email_background_color'      => '#f4ead8',
		'woocommerce_email_body_background_color' => '#fffaf1',
		'woocommerce_email_text_color'            => '#2a1d16',
		'woocommerce_email_footer_text_color'     => '#7a6455',
	);
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function crumbwright_core_email_styles( $css ) {
	return $css . '
		#template_header h1, h1 { font-family: Georgia, "Times New Roman", serif !important; font-weight: 500 !important; letter-spacing: -0.01em; }
		h2, h3 { font-family: Georgia, "Times New Roman", serif !important; color: #3b241a !important; }
		#template_container { border-radius: 16px !important; overflow: hidden; border: 1px solid #ead9bd !important; box-shadow: none !important; }
		a { color: #a4552a !important; }
		.cw-email-next { background: #f7e7c4; border-radius: 12px; padding: 16px 20px; margin: 24px 0 8px; }
		.cw-email-next ol { margin: 8px 0 0; padding-left: 18px; }
		.cw-email-tip { border-left: 4px solid #d98b3a; padding: 8px 14px; margin: 16px 0; background: #fbf1df; }
	';
}
add_filter( 'woocommerce_email_styles', 'crumbwright_core_email_styles' );

/**
 * Footer text.
 *
 * @return string
 */
function crumbwright_core_email_footer_text() {
	/* translators: %s: site name */
	return sprintf( __( '%s — specialty baking ingredients, weighed and packed by bakers. Reply to this email any time; a pastry chef reads it.', 'crumbwright-core' ), get_bloginfo( 'name' ) );
}
add_filter( 'woocommerce_email_footer_text', 'crumbwright_core_email_footer_text' );

/**
 * Baking tip based on the month (filterable).
 *
 * @return string
 */
function crumbwright_core_bake_tip() {
	$month = (int) wp_date( 'n' );
	$tips  = array(
		'winter' => __( 'Cold kitchen? Proof dough in the oven with only the light on — it holds a cosy 26–28 °C.', 'crumbwright-core' ),
		'spring' => __( 'Fresh flour drinks more water than old flour. Hold back 5% of the water and add it only if the dough feels stiff.', 'crumbwright-core' ),
		'summer' => __( 'Warm day? Use cold water and cut your yeast by a third — your dough will thank you, and so will your croissants.', 'crumbwright-core' ),
		'fall'   => __( 'Toast nuts at 160 °C until they smell like praline, then cool completely before folding into batters.', 'crumbwright-core' ),
	);
	$season = ( $month <= 2 || 12 === $month ) ? 'winter' : ( $month <= 5 ? 'spring' : ( $month <= 8 ? 'summer' : 'fall' ) );
	return (string) apply_filters( 'crumbwright_email_tip', $tips[ $season ], $season );
}

/**
 * "What happens next" + baking tip in customer order emails.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email object.
 */
function crumbwright_core_email_next_steps( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! in_array( $email->id, array( 'customer_processing_order', 'customer_on_hold_order', 'customer_completed_order' ), true ) ) {
		return;
	}
	$track = crumbwright_core_page_url( 'order-status' );
	if ( 'customer_completed_order' === $email->id ) {
		$heading = __( 'Happy baking', 'crumbwright-core' );
		$steps   = array(
			__( 'Store each ingredient as printed on its label — chocolate cool, flour airtight, vanilla away from light.', 'crumbwright-core' ),
			__( 'Something not right? Our Bake-Happy Promise covers every ingredient for 30 days.', 'crumbwright-core' ),
			__( 'In two weeks we’ll ask what you baked — your review helps other bakers choose.', 'crumbwright-core' ),
		);
	} else {
		$heading = __( 'What happens next', 'crumbwright-core' );
		$steps   = array(
			__( 'We weigh, seal and pack your order within 1–2 business days.', 'crumbwright-core' ),
			__( 'You’ll get a “Shipped” email with your tracking number.', 'crumbwright-core' ),
			__( 'Chocolate travels with a cold pack May–September and ships Monday to Wednesday only.', 'crumbwright-core' ),
		);
	}

	if ( $plain_text ) {
		echo "\n" . esc_html( strtoupper( $heading ) ) . "\n";
		foreach ( $steps as $i => $step ) {
			echo esc_html( ( $i + 1 ) . '. ' . $step ) . "\n";
		}
		echo "\n" . esc_html__( 'Track your order:', 'crumbwright-core' ) . ' ' . esc_url_raw( $track ) . "\n";
		echo esc_html__( 'Baker’s tip:', 'crumbwright-core' ) . ' ' . esc_html( crumbwright_core_bake_tip() ) . "\n\n";
		return;
	}
	echo '<div class="cw-email-next"><strong>' . esc_html( $heading ) . '</strong><ol>';
	foreach ( $steps as $step ) {
		echo '<li>' . esc_html( $step ) . '</li>';
	}
	echo '</ol><p style="margin:10px 0 0"><a href="' . esc_url( $track ) . '">' . esc_html__( 'Track your order', 'crumbwright-core' ) . ' →</a></p></div>';
	echo '<p class="cw-email-tip"><strong>' . esc_html__( 'Baker’s tip:', 'crumbwright-core' ) . '</strong> ' . esc_html( crumbwright_core_bake_tip() ) . '</p>';
}
add_action( 'woocommerce_email_after_order_table', 'crumbwright_core_email_next_steps', 20, 4 );

/**
 * Show tracking in emails once the order has it.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 */
function crumbwright_core_email_tracking( $order, $sent_to_admin, $plain_text ) {
	$html = crumbwright_core_tracking_html( $order );
	if ( ! $html ) {
		return;
	}
	if ( $plain_text ) {
		echo esc_html__( 'Tracking:', 'crumbwright-core' ) . ' ' . esc_html( wp_strip_all_tags( $html ) ) . "\n";
	} else {
		echo '<p><strong>' . esc_html__( 'Tracking:', 'crumbwright-core' ) . '</strong> ' . wp_kses_post( $html ) . '</p>';
	}
}
add_action( 'woocommerce_email_order_meta', 'crumbwright_core_email_tracking', 20, 3 );

/**
 * Admin new-order email: flag heat-sensitive items so packers grab a cold pack.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email.
 */
function crumbwright_core_email_packer_note( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $sent_to_admin ) {
		return;
	}
	$heat = array();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		$parent  = ( $product && $product->get_parent_id() ) ? wc_get_product( $product->get_parent_id() ) : $product;
		if ( $parent && 'yes' === $parent->get_meta( '_cw_heat' ) ) {
			$heat[] = $item->get_name();
		}
	}
	if ( ! $heat ) {
		return;
	}
	$msg = __( 'Packer note — heat-sensitive:', 'crumbwright-core' ) . ' ' . implode( ', ', $heat );
	if ( $plain_text ) {
		echo "\n" . esc_html( $msg ) . "\n";
	} else {
		echo '<p class="cw-email-tip">❄ ' . esc_html( $msg ) . '</p>';
	}
}
add_action( 'woocommerce_email_after_order_table', 'crumbwright_core_email_packer_note', 10, 4 );
