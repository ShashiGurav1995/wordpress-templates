<?php
/**
 * Customer "order shipped" email (plain text).
 *
 * @package FettleboxCore
 * @var WC_Order $order
 * @var string   $email_heading
 * @var string   $additional_content
 * @var bool     $sent_to_admin
 * @var bool     $plain_text
 * @var WC_Email $email
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n";
echo esc_html( wp_strip_all_tags( $email_heading ) );
echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

/* translators: %s: customer first name */
echo sprintf( esc_html__( 'Hi %s,', 'fettlebox-core' ), esc_html( $order->get_billing_first_name() ) ) . "\n\n";
echo esc_html__( 'Good news: your parts have left our workshop. Before they arrive, have a look at the install guide for each part so you can line up the tools you need.', 'fettlebox-core' ) . "\n\n";

$tracking = fettlebox_core_tracking( $order );
if ( $tracking ) {
	echo esc_html( $tracking['carrier'] . ': ' . $tracking['number'] ) . "\n";
	if ( $tracking['url'] ) {
		echo esc_url_raw( $tracking['url'] ) . "\n";
	}
	echo "\n";
}

do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
echo "\n----------------------------------------\n\n";
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) );
	echo "\n\n----------------------------------------\n\n";
}

echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
