<?php
/**
 * Customer shipped order email (plain text).
 *
 * @package QuillbyteCore
 * @var WC_Order   $order
 * @var string     $email_heading
 * @var string     $additional_content
 * @var array|null $tracking
 * @var string     $status_url
 * @var WC_Email   $email
 */

defined( 'ABSPATH' ) || exit;

echo "=================================\n";
echo esc_html( wp_strip_all_tags( $email_heading ) ) . "\n";
echo "=================================\n\n";

/* translators: %s: customer first name */
echo sprintf( esc_html__( 'Hi %s,', 'quillbyte-core' ), esc_html( $order->get_billing_first_name() ) ) . "\n\n";
echo esc_html__( 'Your keepsake has left the studio, wrapped in recycled paper and packed in a plastic-free box.', 'quillbyte-core' ) . "\n\n";

if ( $tracking ) {
	echo esc_html__( 'Tracking', 'quillbyte-core' ) . ': ' . esc_html( $tracking['carrier'] ) . ' ' . esc_html( $tracking['number'] ) . "\n";
	if ( $tracking['url'] ) {
		echo esc_url_raw( $tracking['url'] ) . "\n";
	}
	echo "\n";
}
echo esc_html__( 'Order status:', 'quillbyte-core' ) . ' ' . esc_url_raw( $status_url ) . "\n\n";

do_action( 'woocommerce_email_order_details', $order, false, true, $email );
echo "\n----------------------------------------\n\n";
do_action( 'woocommerce_email_order_meta', $order, false, true, $email );
do_action( 'woocommerce_email_customer_details', $order, false, true, $email );
echo "\n----------------------------------------\n\n";

if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) );
	echo "\n\n----------------------------------------\n\n";
}

echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
