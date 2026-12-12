<?php
/**
 * Digital half sent to the gift recipient (plain text).
 *
 * @package PairloomCore
 * @var WC_Order_Item_Product $item
 * @var array                 $pl
 * @var string                $sender
 * @var array                 $downloads
 * @var string                $email_heading
 * @var string                $additional_content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "=================================================\n";
echo esc_html( wp_strip_all_tags( $email_heading ) );
echo "\n=================================================\n\n";

$hello = ! empty( $pl['recipient_name'] ) ? $pl['recipient_name'] : __( 'there', 'pairloom-core' );
/* translators: 1: recipient name, 2: sender, 3: product */
echo esc_html( sprintf( __( 'Hi %1$s, %2$s picked today to send you the digital half of "%3$s".', 'pairloom-core' ), $hello, $sender, $item ? $item->get_name() : '' ) ) . "\n\n";

if ( ! empty( $pl['message'] ) ) {
	echo '"' . esc_html( $pl['message'] ) . '"' . "\n-- " . esc_html( $sender ) . "\n\n";
}

foreach ( $downloads as $dl ) {
	echo esc_html( $dl['name'] ) . ': ' . esc_url_raw( $dl['url'] ) . "\n";
}

echo "\n";
if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) ) . "\n\n";
}
echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) );
