<?php
/**
 * Customer shipped order email (HTML).
 *
 * Override by copying to yourtheme/woocommerce/emails/customer-shipped-order.php.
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

do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<p>
	<?php
	/* translators: %s: customer first name */
	printf( esc_html__( 'Hi %s,', 'lullhaven-core' ), esc_html( $order->get_billing_first_name() ) );
	?>
</p>
<p>
	<?php
	/* translators: %s: order number */
	printf( esc_html__( 'Your order #%s has been hand-checked, packed and is on its way to you.', 'lullhaven-core' ), esc_html( $order->get_order_number() ) );
	?>
</p>

<?php if ( ! empty( $tracking['number'] ) ) : ?>
	<table cellspacing="0" cellpadding="12" border="0" style="width:100%;margin:0 0 24px;background:#eef4f0;border-radius:8px">
		<tr>
			<td>
				<p style="margin:0 0 4px;font-size:13px;text-transform:uppercase;letter-spacing:.06em;color:#5e6b69"><?php echo esc_html( $tracking['label'] ? $tracking['label'] : __( 'Tracking number', 'lullhaven-core' ) ); ?></p>
				<p style="margin:0 0 12px;font-size:20px;font-weight:bold;color:#1d2f2e"><?php echo esc_html( $tracking['number'] ); ?></p>
				<?php if ( ! empty( $tracking['url'] ) ) : ?>
					<a href="<?php echo esc_url( $tracking['url'] ); ?>" style="display:inline-block;background:#24564f;color:#ffffff;padding:10px 18px;border-radius:999px;text-decoration:none;font-weight:bold"><?php esc_html_e( 'Track your package', 'lullhaven-core' ); ?></a>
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
