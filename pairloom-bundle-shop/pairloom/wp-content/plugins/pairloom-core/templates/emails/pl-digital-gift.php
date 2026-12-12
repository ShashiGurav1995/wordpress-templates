<?php
/**
 * Digital half sent to the gift recipient. No prices or addresses.
 *
 * Override by copying to yourtheme/woocommerce/emails/pl-digital-gift.php.
 *
 * @package PairloomCore
 * @var WC_Order              $order
 * @var WC_Order_Item_Product $item
 * @var array                 $pl
 * @var string                $sender
 * @var array                 $downloads
 * @var string                $email_heading
 * @var string                $additional_content
 * @var WC_Email              $email
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_email_header', $email_heading, $email );

$hello = ! empty( $pl['recipient_name'] ) ? $pl['recipient_name'] : __( 'there', 'pairloom-core' );
?>
<p>
	<?php
	/* translators: 1: recipient name, 2: sender, 3: product */
	echo esc_html( sprintf( __( 'Hi %1$s, %2$s picked today to send you the digital half of "%3$s".', 'pairloom-core' ), $hello, $sender, $item ? $item->get_name() : '' ) );
	?>
</p>

<?php if ( ! empty( $pl['message'] ) ) : ?>
	<blockquote style="margin:0 0 24px;padding:16px 20px;border-left:4px solid #e2552d;background:#f5f0e7;font-size:17px;line-height:1.5;font-style:italic">
		<?php echo nl2br( esc_html( $pl['message'] ) ); ?>
		<br><span style="font-style:normal;font-size:13px;color:#5b6b64">&mdash; <?php echo esc_html( $sender ); ?></span>
	</blockquote>
<?php endif; ?>

<?php if ( $downloads ) : ?>
	<p style="margin:0 0 8px"><strong><?php esc_html_e( 'Open your gift', 'pairloom-core' ); ?></strong></p>
	<?php foreach ( $downloads as $dl ) : ?>
		<p style="margin:0 0 12px"><a href="<?php echo esc_url( $dl['url'] ); ?>" style="display:inline-block;background:#3557d6;color:#ffffff;text-decoration:none;font-weight:600;padding:12px 20px;border-radius:999px"><?php echo esc_html( $dl['name'] ); ?></a></p>
	<?php endforeach; ?>
<?php endif; ?>

<?php
if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
