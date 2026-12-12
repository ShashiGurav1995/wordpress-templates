<?php
/**
 * Order emails: Pairloom branding for every WooCommerce email, plus four new emails that can be
 * edited under WooCommerce → Settings → Emails:
 *  - Proof ready (status "Proof sent"),
 *  - In the studio (status "In the studio"),
 *  - Shipped with tracking (status "Shipped"),
 *  - Digital half, sent to the gift recipient on the scheduled date.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Status changes that should load the mailer and fire "_notification" actions.
 */
add_filter(
	'woocommerce_email_actions',
	function ( $actions ) {
		foreach ( array( 'pl-proofing', 'pl-crafting', 'pl-shipped' ) as $status ) {
			$actions[] = 'woocommerce_order_status_' . $status;
		}
		return $actions;
	}
);

/**
 * Register the classes.
 */
add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once PAIRLOOM_CORE_DIR . 'includes/class-pl-emails.php';
		$emails['PL_Email_Proof_Ready']  = new PL_Email_Proof_Ready();
		$emails['PL_Email_Crafting']     = new PL_Email_Crafting();
		$emails['PL_Email_Shipped']      = new PL_Email_Shipped();
		$emails['PL_Email_Digital_Gift'] = new PL_Email_Digital_Gift();
		return $emails;
	}
);

/**
 * Brand colours, header image and footer for all WooCommerce emails. Runs on activation and setup.
 */
function pairloom_brand_wc_emails() {
	update_option( 'woocommerce_email_base_color', '#1e5b4a' );
	update_option( 'woocommerce_email_background_color', '#f5f0e7' );
	update_option( 'woocommerce_email_body_background_color', '#fffcf6' );
	update_option( 'woocommerce_email_text_color', '#16231f' );
	update_option( 'woocommerce_email_footer_text_color', '#5b6b64' );
	update_option( 'woocommerce_email_footer_text', __( 'Pairloom · Personalised Pairs: one to hold, one to play.', 'pairloom-core' ) . ' {site_url}' );
	update_option( 'woocommerce_email_from_name', get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Pairloom' );
	$logo = get_theme_file_uri( 'assets/img/logo-email.png' );
	if ( 'pairloom' === get_template() && file_exists( get_theme_file_path( 'assets/img/logo-email.png' ) ) ) {
		update_option( 'woocommerce_email_header_image', $logo );
	}
}

/**
 * Add the journey timeline and a status link to customer order emails.
 */
add_action(
	'woocommerce_email_after_order_table',
	function ( $order, $sent_to_admin, $plain_text, $email ) {
		if ( $sent_to_admin || ! $order instanceof WC_Order || ! isset( $email->id ) ) {
			return;
		}
		$wanted = array( 'customer_processing_order', 'customer_on_hold_order', 'pl_proof_ready', 'pl_crafting', 'pl_shipped' );
		if ( ! in_array( $email->id, $wanted, true ) ) {
			return;
		}
		$link = pairloom_order_status_link( $order );
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Track your Pair:', 'pairloom-core' ) . ' ' . esc_url_raw( $link ) . "\n";
			return;
		}
		$steps = pairloom_order_steps();
		$index = pairloom_order_step_index( $order );
		echo '<table role="presentation" cellspacing="0" cellpadding="0" style="width:100%;margin:0 0 24px;border-collapse:collapse"><tr>';
		$i = 0;
		foreach ( $steps as $step ) {
			$done  = $i <= $index;
			$color = $done ? '#1e5b4a' : '#c9c0ae';
			echo '<td style="padding:6px 4px;text-align:center;font-size:12px;line-height:1.3;color:' . esc_attr( $done ? '#16231f' : '#8a8f88' ) . '"><div style="height:4px;border-radius:2px;background:' . esc_attr( $color ) . ';margin-bottom:6px"></div>' . esc_html( $step[0] ) . '</td>';
			++$i;
		}
		echo '</tr></table>';
		echo '<p style="margin:0 0 24px"><a href="' . esc_url( $link ) . '" style="display:inline-block;background:#c8441f;color:#ffffff;text-decoration:none;font-weight:600;padding:12px 20px;border-radius:999px">' . esc_html__( 'Track your Pair', 'pairloom-core' ) . '</a></p>';
	},
	5,
	4
);
