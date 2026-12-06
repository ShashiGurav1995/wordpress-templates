<?php
/**
 * Customer "order shipped" email (HTML).
 *
 * Override by copying to yourtheme/woocommerce/emails/customer-shipped-order.php.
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

do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php /* translators: %s: customer first name */ ?>
<p><?php printf( esc_html__( 'Hi %s,', 'fettlebox-core' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<p><?php esc_html_e( 'Good news: your parts have left our workshop. Before they arrive, have a look at the install guide for each part so you can line up the tools you need.', 'fettlebox-core' ); ?></p>

<?php
$tracking = fettlebox_core_tracking( $order );
if ( $tracking ) :
	?>
	<p style="background:#f6f4ef;border:1px solid #e3dfd6;border-radius:8px;padding:12px 14px">
		<strong><?php echo esc_html( $tracking['carrier'] ); ?></strong> · <?php echo esc_html( $tracking['number'] ); ?>
		<?php if ( $tracking['url'] ) : ?>
			<br><a href="<?php echo esc_url( $tracking['url'] ); ?>"><?php esc_html_e( 'Track your parcel', 'fettlebox-core' ); ?></a>
		<?php endif; ?>
	</p>
<?php endif; ?>

<?php
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
