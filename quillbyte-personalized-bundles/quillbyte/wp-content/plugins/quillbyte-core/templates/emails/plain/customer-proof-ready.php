<?php
/**
 * Customer proof ready email (plain text).
 *
 * @package QuillbyteCore
 * @var WC_Order $order
 * @var string   $email_heading
 * @var string   $additional_content
 * @var string   $proof_url
 * @var string   $status_url
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

echo "=================================\n";
echo esc_html( wp_strip_all_tags( $email_heading ) ) . "\n";
echo "=================================\n\n";

/* translators: %s: customer first name */
echo sprintf( esc_html__( 'Hi %s,', 'quillbyte-core' ), esc_html( $order->get_billing_first_name() ) ) . "\n\n";
echo esc_html__( 'Our studio has laid out your keepsake. Please check every name, date and word, then approve it or tell us what to change.', 'quillbyte-core' ) . "\n\n";

if ( $proof_url ) {
	echo esc_html__( 'View your proof:', 'quillbyte-core' ) . ' ' . esc_url_raw( $proof_url ) . "\n";
}
echo esc_html__( 'Approve or ask for changes:', 'quillbyte-core' ) . ' ' . esc_url_raw( $status_url ) . "\n\n";

do_action( 'woocommerce_email_order_details', $order, false, true, $email );
echo "\n----------------------------------------\n\n";
do_action( 'woocommerce_email_customer_details', $order, false, true, $email );
echo "\n----------------------------------------\n\n";

if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) );
	echo "\n\n----------------------------------------\n\n";
}

echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
