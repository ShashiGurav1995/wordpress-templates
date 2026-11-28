<?php
/**
 * Customer "Shipped" email (HTML).
 *
 * Override by copying to yourtheme/woocommerce/emails/customer-shipped-order.php.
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

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<?php /* translators: %s: first name */ ?>
<p><?php printf( esc_html__( 'Hi %s,', 'hemkind-core' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<p><?php esc_html_e( 'Good news — your order is packed and on its way to you.', 'hemkind-core' ); ?></p>

<?php if ( $tracking ) : ?>
	<table cellspacing="0" cellpadding="0" border="0" style="width:100%;margin:0 0 24px;">
		<tr>
			<td style="padding:18px 20px;border-radius:12px;background:#DCE9F6;color:#13303A;">
				<?php /* translators: 1: carrier, 2: tracking number */ ?>
				<p style="margin:0 0 10px;"><strong><?php echo esc_html( sprintf( __( '%1$s · %2$s', 'hemkind-core' ), $tracking['carrier'], $tracking['number'] ) ); ?></strong></p>
				<?php if ( $tracking['url'] ) : ?>
					<p style="margin:0;"><a href="<?php echo esc_url( $tracking['url'] ); ?>" style="display:inline-block;padding:12px 20px;border-radius:999px;background:#13303A;color:#ffffff;font-weight:bold;text-decoration:none;"><?php esc_html_e( 'Track your parcel', 'hemkind-core' ); ?></a></p>
				<?php endif; ?>
			</td>
		</tr>
	</table>
<?php endif; ?>

<?php
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
