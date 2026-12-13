<?php
/**
 * Order emails. Adds five WooCommerce emails (Proof ready, In the workshop, Shipped, Say page live,
 * and Proof response for the shop), brands the built-in WooCommerce emails, and adds a review
 * prompt to the "Delivered" (completed) email. All of them are editable in
 * WooCommerce → Settings → Emails.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Let WooCommerce queue our triggers as transactional emails.
 */
add_filter(
	'woocommerce_email_actions',
	function ( $actions ) {
		return array_merge(
			$actions,
			array(
				'woocommerce_order_status_sh-proof',
				'woocommerce_order_status_sh-making',
				'woocommerce_order_status_sh-shipped',
				'sayhold_resend_proof',
				'sayhold_say_published',
				'sayhold_proof_response',
			)
		);
	}
);

add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once SAYHOLD_CORE_DIR . 'includes/class-sh-emails.php';
		$emails['SH_Email_Proof_Ready']    = new SH_Email_Proof_Ready();
		$emails['SH_Email_In_Workshop']    = new SH_Email_In_Workshop();
		$emails['SH_Email_Shipped']        = new SH_Email_Shipped();
		$emails['SH_Email_Say_Live']       = new SH_Email_Say_Live();
		$emails['SH_Email_Proof_Response'] = new SH_Email_Proof_Response();
		return $emails;
	}
);

/**
 * Brand the WooCommerce email template and retitle the completed email as "Delivered".
 */
function sayhold_brand_wc_emails() {
	update_option( 'woocommerce_email_base_color', '#b4462a' );
	update_option( 'woocommerce_email_background_color', '#f4ede3' );
	update_option( 'woocommerce_email_body_background_color', '#fffdf9' );
	update_option( 'woocommerce_email_text_color', '#2a2030' );
	update_option( 'woocommerce_email_footer_text', '{site_title} · Gifts you can hold that say something back · Hosted for life, no subscription' );
	update_option( 'woocommerce_email_from_name', get_bloginfo( 'name' ) );
	if ( 'sayhold' === get_template() ) {
		update_option( 'woocommerce_email_header_image', get_theme_file_uri( 'assets/img/logo-email.png' ) );
	}
	$completed = (array) get_option( 'woocommerce_customer_completed_order_settings', array() );
	update_option(
		'woocommerce_customer_completed_order_settings',
		array_merge(
			$completed,
			array(
				'enabled' => 'yes',
				'subject' => 'Your {site_title} order has arrived',
				'heading' => 'Delivered. Time to tap it.',
			)
		)
	);
	$processing = (array) get_option( 'woocommerce_customer_processing_order_settings', array() );
	update_option(
		'woocommerce_customer_processing_order_settings',
		array_merge(
			$processing,
			array(
				'enabled' => 'yes',
				'subject' => 'We have your {site_title} order #{order_number}',
				'heading' => 'Thank you. Your proof is next.',
			)
		)
	);
}

/**
 * Review prompt in the Delivered (completed) email.
 */
add_action(
	'woocommerce_email_after_order_table',
	function ( $order, $sent_to_admin, $plain_text, $email = null ) {
		if ( $sent_to_admin || ! $email || 'customer_completed_order' !== $email->id ) {
			return;
		}
		$links = array();
		foreach ( $order->get_items() as $item ) {
			$p = $item->get_product();
			if ( $p ) {
				$links[ $p->get_id() ] = array( $p->get_name(), get_permalink( $p->get_id() ) . '#reviews' );
			}
		}
		if ( ! $links ) {
			return;
		}
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'How did it land? Leave a review:', 'sayhold-core' ) . "\n";
			foreach ( $links as $l ) {
				echo esc_html( $l[0] ) . ': ' . esc_url_raw( $l[1] ) . "\n";
			}
			return;
		}
		echo '<h2>' . esc_html__( 'How did it land?', 'sayhold-core' ) . '</h2><p>' . esc_html__( 'A two-line review helps other people pick the right piece. Reviews from orders are marked "Verified owner".', 'sayhold-core' ) . '</p><ul>';
		foreach ( $links as $l ) {
			/* translators: %s: product name. */
			echo '<li><a href="' . esc_url( $l[1] ) . '">' . esc_html( sprintf( __( 'Review the %s', 'sayhold-core' ), $l[0] ) ) . '</a></li>';
		}
		echo '</ul>';
	},
	30,
	4
);
