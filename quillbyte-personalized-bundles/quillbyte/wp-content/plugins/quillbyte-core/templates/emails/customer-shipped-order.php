<?php
/**
 * Customer shipped order email (HTML).
 *
 * Override by copying to yourtheme/woocommerce/emails/customer-shipped-order.php.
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

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<?php /* translators: %s: customer first name */ ?>
<p><?php printf( esc_html__( 'Hi %s,', 'quillbyte-core' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<p><?php esc_html_e( 'Your keepsake has left the studio, wrapped in recycled paper and packed in a plastic-free box.', 'quillbyte-core' ); ?></p>

<?php if ( $tracking ) : ?>
	<div class="qb-email-box">
		<strong><?php esc_html_e( 'Tracking', 'quillbyte-core' ); ?></strong><br>
		<?php echo esc_html( $tracking['carrier'] ); ?>,
		<?php if ( $tracking['url'] ) : ?>
			<a href="<?php echo esc_url( $tracking['url'] ); ?>"><?php echo esc_html( $tracking['number'] ); ?></a>
		<?php else : ?>
			<?php echo esc_html( $tracking['number'] ); ?>
		<?php endif; ?>
	</div>
<?php endif; ?>

<p><a href="<?php echo esc_url( $status_url ); ?>"><?php esc_html_e( 'See your order status', 'quillbyte-core' ); ?></a></p>

<?php
do_action( 'woocommerce_email_order_details', $order, false, false, $email );
do_action( 'woocommerce_email_order_meta', $order, false, false, $email );
do_action( 'woocommerce_email_customer_details', $order, false, false, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
