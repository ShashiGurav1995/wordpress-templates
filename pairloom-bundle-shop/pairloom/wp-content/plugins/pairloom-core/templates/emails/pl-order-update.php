<?php
/**
 * Pairloom order update email (proof ready, in the studio, shipped).
 *
 * Override by copying to yourtheme/woocommerce/emails/pl-order-update.php.
 *
 * @package PairloomCore
 * @var WC_Order $order
 * @var string   $email_heading
 * @var string   $intro
 * @var string   $extra
 * @var string   $additional_content
 * @var bool     $sent_to_admin
 * @var bool     $plain_text
 * @var WC_Email $email
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_email_header', $email_heading, $email );

echo wp_kses_post( wpautop( wptexturize( $intro ) ) );

if ( $extra ) {
	echo wp_kses_post( $extra );
}

do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
