<?php
/**
 * Customer proof ready email (HTML).
 *
 * Override by copying to yourtheme/woocommerce/emails/customer-proof-ready.php.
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

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<?php /* translators: %s: customer first name */ ?>
<p><?php printf( esc_html__( 'Hi %s,', 'quillbyte-core' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<p><?php esc_html_e( 'Our studio has laid out your keepsake. Please check every name, date and word, then approve it or tell us what to change.', 'quillbyte-core' ); ?></p>

<div class="qb-email-box">
	<?php if ( $proof_url ) : ?>
		<p style="margin:0 0 12px"><a href="<?php echo esc_url( $proof_url ); ?>"><?php esc_html_e( 'View your proof', 'quillbyte-core' ); ?></a></p>
	<?php endif; ?>
	<p style="margin:0"><a class="qb-email-btn" href="<?php echo esc_url( $status_url . '#proof' ); ?>"><?php esc_html_e( 'Approve or ask for changes', 'quillbyte-core' ); ?></a></p>
</div>

<?php
do_action( 'woocommerce_email_order_details', $order, false, false, $email );
do_action( 'woocommerce_email_customer_details', $order, false, false, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
