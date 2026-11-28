<?php
/**
 * Customer shipped order email (plain text).
 *
 * @package LullhavenCore
 * @var WC_Order $order
 * @var array    $tracking
 * @var string   $email_heading
 * @var string   $additional_content
 * @var bool     $sent_to_admin
 * @var bool     $plain_text
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

echo "=================================================================\n";
echo esc_html( wp_strip_all_tags( $email_heading ) );
echo "\n=================================================================\n\n";

/* translators: %s: customer first name */
echo sprintf( esc_html__( 'Hi %s,', 'lullhaven-core' ), esc_html( $order->get_billing_first_name() ) ) . "\n\n";
/* translators: %s: order number */
echo sprintf( esc_html__( 'Your order #%s has been hand-checked, packed and is on its way to you.', 'lullhaven-core' ), esc_html( $order->get_order_number() ) ) . "\n\n";

if ( ! empty( $tracking['number'] ) ) {
	echo esc_html( ( $tracking['label'] ? $tracking['label'] : __( 'Tracking number', 'lullhaven-core' ) ) . ': ' . $tracking['number'] ) . "\n";
	if ( ! empty( $tracking['url'] ) ) {
		echo esc_url_raw( $tracking['url'] ) . "\n";
	}
	echo "\n";
}

do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );

echo "\n----------------------------------------\n\n";

do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

echo "\n\n----------------------------------------\n\n";

if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) );
	echo "\n\n----------------------------------------\n\n";
}

echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
