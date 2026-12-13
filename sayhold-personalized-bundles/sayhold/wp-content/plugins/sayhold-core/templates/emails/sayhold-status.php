<?php
/**
 * Sayhold order flow email (HTML). Override in a theme at woocommerce/emails/sayhold-status.php.
 *
 * @package SayholdCore
 * @var WC_Order $order
 * @var string   $email_heading
 * @var string   $intro
 * @var string   $button_url
 * @var string   $button_text
 * @var string   $extra_html
 * @var string   $additional_content
 * @var bool     $sent_to_admin
 * @var bool     $plain_text
 * @var WC_Email $email
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_email_header', $email_heading, $email );

if ( ! $sent_to_admin ) {
	/* translators: %s: first name. */
	echo '<p>' . esc_html( sprintf( __( 'Hi %s,', 'sayhold-core' ), $order->get_billing_first_name() ) ) . '</p>';
}
echo '<p>' . esc_html( $intro ) . '</p>';

if ( $extra_html ) {
	echo wp_kses_post( $extra_html );
}

if ( $button_url ) {
	echo '<p style="margin:24px 0"><a href="' . esc_url( $button_url ) . '" style="display:inline-block;padding:13px 24px;background:#b4462a;color:#ffffff;border-radius:999px;text-decoration:none;font-weight:600">' . esc_html( $button_text ) . '</a></p>';
}

do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
