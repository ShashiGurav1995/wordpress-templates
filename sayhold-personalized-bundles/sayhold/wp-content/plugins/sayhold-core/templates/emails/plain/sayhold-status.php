<?php
/**
 * Sayhold order flow email (plain text).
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

echo '= ' . esc_html( wp_strip_all_tags( $email_heading ) ) . " =\n\n";
if ( ! $sent_to_admin ) {
	/* translators: %s: first name. */
	echo esc_html( sprintf( __( 'Hi %s,', 'sayhold-core' ), $order->get_billing_first_name() ) ) . "\n\n";
}
echo esc_html( $intro ) . "\n\n";
if ( $extra_html ) {
	echo esc_html( wp_strip_all_tags( $extra_html ) ) . "\n\n";
}
if ( $button_url ) {
	echo esc_html( $button_text ) . ': ' . esc_url_raw( $button_url ) . "\n\n";
}
echo "----------------------------------------\n\n";
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );
if ( $additional_content ) {
	echo "\n" . esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) ) . "\n";
}
echo "\n" . wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
