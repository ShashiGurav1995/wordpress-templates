<?php
/**
 * Customer shipped order email (HTML).
 *
 * Override by copying to yourtheme/woocommerce/emails/customer-shipped-order.php.
 *
 * @package BenchwrenCore
 * @var WC_Order   $order
 * @var string     $email_heading
 * @var string     $additional_content
 * @var array|null $tracking
 * @var WC_Email   $email
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<?php /* translators: %s: customer first name */ ?>
<p><?php printf( esc_html__( 'Hi %s,', 'benchwren-core' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<p><?php esc_html_e( 'Good news: your parts have been counted (twice), packed in a plastic-free box and handed to the courier.', 'benchwren-core' ); ?></p>

<?php if ( $tracking ) : ?>
	<table cellspacing="0" cellpadding="12" style="width:100%;background:#dfe9e4;border-radius:8px;margin:0 0 18px">
		<tr>
			<td>
				<strong><?php esc_html_e( 'Tracking', 'benchwren-core' ); ?></strong><br>
				<?php echo esc_html( $tracking['carrier'] ); ?> ·
				<?php if ( $tracking['url'] ) : ?>
					<a href="<?php echo esc_url( $tracking['url'] ); ?>"><?php echo esc_html( $tracking['number'] ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $tracking['number'] ); ?>
				<?php endif; ?>
			</td>
		</tr>
	</table>
<?php endif; ?>

<?php
do_action( 'woocommerce_email_order_details', $order, false, false, $email );
do_action( 'woocommerce_email_order_meta', $order, false, false, $email );
do_action( 'woocommerce_email_customer_details', $order, false, false, $email );

if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
