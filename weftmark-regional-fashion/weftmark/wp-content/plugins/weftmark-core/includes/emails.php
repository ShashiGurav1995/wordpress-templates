<?php
/**
 * Branded WooCommerce order emails: brand colours (applied by the demo importer;
 * WooCommerce → Settings → Emails stays editable), "what happens next", a seasonal
 * fabric-care tip, maker credit, tracking, and a packer note for the studio.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Brand email colour options.
 *
 * @return array option => value
 */
function weftmark_core_email_brand_options() {
	return array(
		'woocommerce_email_base_color'            => '#26305a',
		'woocommerce_email_background_color'      => '#efe7da',
		'woocommerce_email_body_background_color' => '#fbf7f0',
		'woocommerce_email_text_color'            => '#1f2333',
		'woocommerce_email_footer_text_color'     => '#6d6657',
	);
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function weftmark_core_email_styles( $css ) {
	return $css . '
		#template_header h1, h1 { font-family: Georgia, "Times New Roman", serif !important; font-weight: 600 !important; letter-spacing: -0.01em; }
		h2, h3 { font-family: Georgia, "Times New Roman", serif !important; color: #26305a !important; }
		#template_container { border-radius: 14px !important; overflow: hidden; border: 1px solid #dccfbb !important; box-shadow: none !important; }
		#template_header { background-image: repeating-linear-gradient(90deg, rgba(255,255,255,.08) 0 2px, transparent 2px 8px) !important; }
		a { color: #b8452f !important; }
		.wm-email-next { background: #e9ecf4; border-radius: 12px; padding: 16px 20px; margin: 24px 0 8px; }
		.wm-email-next ol { margin: 8px 0 0; padding-left: 18px; }
		.wm-email-tip { border-left: 4px solid #e0a63a; padding: 8px 14px; margin: 16px 0; background: #fbf1dc; }
		.wm-email-tip--studio { border-left-color: #26305a; background: #eef0f6; }
		.wm-email-maker { border: 1px dashed #b8452f; border-radius: 10px; padding: 10px 14px; margin: 16px 0; }
	';
}
add_filter( 'woocommerce_email_styles', 'weftmark_core_email_styles' );

/**
 * Footer text.
 *
 * @return string
 */
function weftmark_core_email_footer_text() {
	/* translators: %s: site name */
	return sprintf( __( '%s — regional fashion, traced to the loom. Reply to this email any time; a real person in our studio reads every one.', 'weftmark-core' ), get_bloginfo( 'name' ) );
}
add_filter( 'woocommerce_email_footer_text', 'weftmark_core_email_footer_text' );

/**
 * Fabric-care tip based on the season (filterable). Indian seasons, roughly.
 *
 * @return string
 */
function weftmark_core_care_tip() {
	$month = (int) wp_date( 'n' );
	$tips  = array(
		'winter'  => __( 'Wool and pashmina season: air your shawls in winter sun for an hour and fold them with a neem-leaf sachet — moths hate it.', 'weftmark-core' ),
		'summer'  => __( 'Summer cottons breathe best when washed in cold water and dried inside out in the shade; direct sun fades natural indigo fastest.', 'weftmark-core' ),
		'monsoon' => __( 'Monsoon humidity: never fold handloom away damp. Dry fully, then store with a muslin cloth between silk and cotton.', 'weftmark-core' ),
		'festive' => __( 'Festive silks and zari: refold along new lines every few months so the gold thread never cracks on the same crease.', 'weftmark-core' ),
	);
	if ( $month <= 2 || 12 === $month ) {
		$season = 'winter';
	} elseif ( $month <= 5 ) {
		$season = 'summer';
	} elseif ( $month <= 9 ) {
		$season = 'monsoon';
	} else {
		$season = 'festive';
	}
	return (string) apply_filters( 'weftmark_email_tip', $tips[ $season ], $season );
}

/**
 * Makers behind an order: "Woven by Pochampally Ikat Looms (Telangana)…".
 *
 * @param WC_Order $order Order.
 * @return array maker name => region
 */
function weftmark_core_order_makers( $order ) {
	$makers = array();
	foreach ( $order->get_items() as $item ) {
		$parent = weftmark_core_parent( $item->get_product() );
		if ( ! $parent ) {
			continue;
		}
		$maker = weftmark_core_term_list( $parent->get_id(), 'wm_maker' );
		if ( $maker ) {
			$makers[ $maker ] = weftmark_core_term_list( $parent->get_id(), 'wm_region' );
		}
	}
	return $makers;
}

/**
 * "What happens next", maker credit and care tip in customer order emails.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email object.
 */
function weftmark_core_email_next_steps( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! in_array( $email->id, array( 'customer_processing_order', 'customer_on_hold_order', 'customer_completed_order' ), true ) ) {
		return;
	}
	$track = weftmark_core_page_url( 'order-status' );
	if ( 'customer_completed_order' === $email->id ) {
		$heading = __( 'Wear it well', 'weftmark-core' );
		$steps   = array(
			__( 'Read the care tag before the first wash — natural dyes and handloom like cold water and shade.', 'weftmark-core' ),
			__( 'Wrong size? Exchanges are free within 30 days, and we’ll collect from your door.', 'weftmark-core' ),
			__( 'In two weeks we’ll ask how it fits — your size and fit notes help the next person choose.', 'weftmark-core' ),
		);
	} else {
		$heading = __( 'What happens next', 'weftmark-core' );
		$steps   = array(
			weftmark_core_order_has_tailoring( $order )
				? __( 'Our studio tailor adjusts your hem, then we check every seam and pack your order (3–4 working days).', 'weftmark-core' )
				: __( 'We check every seam and selvedge and pack your order within 1–2 working days.', 'weftmark-core' ),
			__( 'You’ll get a “Shipped” email with your tracking number.', 'weftmark-core' ),
			__( 'Everything travels folded in reusable muslin — keep it for storing silks.', 'weftmark-core' ),
		);
	}
	$makers = weftmark_core_order_makers( $order );

	if ( $plain_text ) {
		echo "\n" . esc_html( strtoupper( $heading ) ) . "\n";
		foreach ( $steps as $i => $step ) {
			echo esc_html( ( $i + 1 ) . '. ' . $step ) . "\n";
		}
		if ( $makers ) {
			echo "\n" . esc_html__( 'Made by:', 'weftmark-core' ) . ' ';
			$list = array();
			foreach ( $makers as $maker => $region ) {
				$list[] = $maker . ( $region ? ' (' . $region . ')' : '' );
			}
			echo esc_html( implode( ', ', $list ) ) . "\n";
		}
		echo "\n" . esc_html__( 'Track your order:', 'weftmark-core' ) . ' ' . esc_url_raw( $track ) . "\n";
		echo esc_html__( 'Care tip:', 'weftmark-core' ) . ' ' . esc_html( weftmark_core_care_tip() ) . "\n\n";
		return;
	}
	echo '<div class="wm-email-next"><strong>' . esc_html( $heading ) . '</strong><ol>';
	foreach ( $steps as $step ) {
		echo '<li>' . esc_html( $step ) . '</li>';
	}
	echo '</ol><p style="margin:10px 0 0"><a href="' . esc_url( $track ) . '">' . esc_html__( 'Track your order', 'weftmark-core' ) . ' →</a></p></div>';
	if ( $makers ) {
		echo '<p class="wm-email-maker"><strong>' . esc_html__( 'Made by hand by:', 'weftmark-core' ) . '</strong> ';
		$list = array();
		foreach ( $makers as $maker => $region ) {
			$list[] = esc_html( $maker ) . ( $region ? ' <em>(' . esc_html( $region ) . ')</em>' : '' );
		}
		echo implode( ', ', $list ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '<p class="wm-email-tip"><strong>' . esc_html__( 'Care tip:', 'weftmark-core' ) . '</strong> ' . esc_html( weftmark_core_care_tip() ) . '</p>';
}
add_action( 'woocommerce_email_after_order_table', 'weftmark_core_email_next_steps', 20, 4 );

/**
 * Show tracking in emails once the order has it.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 */
function weftmark_core_email_tracking( $order, $sent_to_admin, $plain_text ) {
	$html = weftmark_core_tracking_html( $order );
	if ( ! $html ) {
		return;
	}
	if ( $plain_text ) {
		echo esc_html__( 'Tracking:', 'weftmark-core' ) . ' ' . esc_html( wp_strip_all_tags( $html ) ) . "\n";
	} else {
		echo '<p><strong>' . esc_html__( 'Tracking:', 'weftmark-core' ) . '</strong> ' . wp_kses_post( $html ) . '</p>';
	}
}
add_action( 'woocommerce_email_order_meta', 'weftmark_core_email_tracking', 20, 3 );

/**
 * Admin new-order email: studio packer note — tailoring queue, gift wrap and gift note.
 *
 * @param WC_Order      $order         Order.
 * @param bool          $sent_to_admin Admin email.
 * @param bool          $plain_text    Plain text.
 * @param WC_Email|null $email         Email.
 */
function weftmark_core_email_packer_note( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $sent_to_admin ) {
		return;
	}
	$tailor = array();
	foreach ( $order->get_items() as $item ) {
		$text = $item->get_meta( __( 'Tailoring', 'weftmark-core' ) );
		if ( $text ) {
			$tailor[] = $item->get_name() . ' → ' . $text;
		}
	}
	$notes = array();
	if ( $tailor ) {
		$notes[] = __( 'Tailoring queue:', 'weftmark-core' ) . ' ' . implode( '; ', $tailor );
	}
	if ( 'yes' === $order->get_meta( '_wm_giftwrap' ) ) {
		$notes[] = __( 'Gift order: cloth wrap, remove price tags, no invoice in the parcel.', 'weftmark-core' );
	}
	if ( $order->get_meta( '_wm_giftnote' ) ) {
		$notes[] = __( 'Handwrite this gift note:', 'weftmark-core' ) . ' “' . $order->get_meta( '_wm_giftnote' ) . '”';
	}
	foreach ( $notes as $msg ) {
		if ( $plain_text ) {
			echo "\n" . esc_html( $msg ) . "\n";
		} else {
			echo '<p class="wm-email-tip wm-email-tip--studio">' . esc_html( $msg ) . '</p>';
		}
	}
}
add_action( 'woocommerce_email_after_order_table', 'weftmark_core_email_packer_note', 10, 4 );
