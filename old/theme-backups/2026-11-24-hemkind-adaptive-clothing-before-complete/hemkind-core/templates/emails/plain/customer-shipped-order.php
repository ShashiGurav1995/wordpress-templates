<?php
/**
 * Customer "Shipped" email (plain text).
 *
 * @package HemkindCore
 * @var WC_Order   $order
 * @var string     $email_heading
 * @var string     $additional_content
 * @var bool       $sent_to_admin
 * @var bool       $plain_text
 * @var WC_Email   $email
 * @var array|null $tracking
 */

defined( 'ABSPATH' ) || exit;

echo "=====================================================\n";
echo esc_html( wp_strip_all_tags( $email_heading ) ) . "\n";
echo "=====================================================\n\n";

/* translators: %s: first name */
echo esc_html( sprintf( __( 'Hi %s,', 'hemkind-core' ), $order->get_billing_first_name() ) ) . "\n\n";
echo esc_html__( 'Good news — your order is packed and on its way to you.', 'hemkind-core' ) . "\n\n";

if ( $tracking ) {
	/* translators: 1: carrier, 2: tracking number */
	echo esc_html( sprintf( __( '%1$s tracking number: %2$s', 'hemkind-core' ), $tracking['carrier'], $tracking['number'] ) ) . "\n";
	if ( $tracking['url'] ) {
		echo esc_html__( 'Track your parcel:', 'hemkind-core' ) . ' ' . esc_url_raw( $tracking['url'] ) . "\n";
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
