<?php
/**
 * Order emails: registers the "Order shipped" email and adds a track-your-order
 * button and product care tips to customer order emails.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'woocommerce_email_classes',
	function ( $emails ) {
		require_once LHC_DIR . 'includes/class-lhc-email-shipped.php';
		if ( ! isset( $emails['LHC_Email_Customer_Shipped_Order'] ) ) {
			$emails['LHC_Email_Customer_Shipped_Order'] = new LHC_Email_Customer_Shipped_Order();
		}
		return $emails;
	}
);

// Let WooCommerce fire the *_notification variant of the shipped status hook.
add_filter(
	'woocommerce_email_actions',
	function ( $actions ) {
		$actions[] = 'woocommerce_order_status_shipped';
		return $actions;
	}
);

/**
 * Brand email colours (applied by the setup screen; kept here for reuse).
 *
 * @return array
 */
function lhc_email_brand_options() {
	return array(
		'woocommerce_email_base_color'       => '#24564f',
		'woocommerce_email_background_color' => '#fbf7f0',
		'woocommerce_email_body_background_color' => '#ffffff',
		'woocommerce_email_text_color'       => '#1d2f2e',
		'woocommerce_email_footer_text'      => '{site_title} · Baby-safe home goods, tested before they touch tiny hands.',
	);
}

/**
 * Customer emails: order status button + care tips.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email object.
 */
function lhc_email_after_order_table( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $order instanceof WC_Order ) {
		return;
	}
	$skip = array( 'customer_reset_password', 'customer_new_account', 'customer_refunded_order' );
	if ( $email && in_array( $email->id, $skip, true ) ) {
		return;
	}

	$status_url = $order->get_customer_id() ? $order->get_view_order_url() : lhc_order_status_page_url();

	// Collect care tips from purchased products (max 6).
	$tips = array();
	foreach ( $order->get_items() as $item ) {
		$product_id = $item->get_product_id();
		if ( ! $product_id ) {
			continue;
		}
		$care = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $product_id, '_lh_care', true ) ) ) );
		if ( $care ) {
			$tips[ $item->get_name() ] = array_slice( $care, 0, 2 );
		}
		if ( count( $tips ) >= 6 ) {
			break;
		}
	}

	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Check your order status:', 'lullhaven-core' ) . ' ' . esc_url_raw( $status_url ) . "\n";
		if ( $tips && ! in_array( $order->get_status(), array( 'pending', 'failed', 'cancelled' ), true ) ) {
			echo "\n" . esc_html__( 'Care & safe-use tips', 'lullhaven-core' ) . "\n";
			foreach ( $tips as $name => $lines ) {
				echo esc_html( $name ) . ': ' . esc_html( implode( ' ', $lines ) ) . "\n";
			}
		}
		return;
	}
	?>
	<div style="margin:0 0 28px;text-align:center">
		<a href="<?php echo esc_url( $status_url ); ?>" style="display:inline-block;background:#24564f;color:#ffffff;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:bold"><?php esc_html_e( 'Check order status', 'lullhaven-core' ); ?></a>
	</div>
	<?php if ( $tips && ! in_array( $order->get_status(), array( 'pending', 'failed', 'cancelled' ), true ) ) : ?>
		<div style="margin:0 0 28px;padding:16px 18px;background:#fcebdd;border-radius:8px">
			<h3 style="margin:0 0 8px"><?php esc_html_e( 'Care & safe-use tips for your order', 'lullhaven-core' ); ?></h3>
			<?php foreach ( $tips as $name => $lines ) : ?>
				<p style="margin:0 0 8px"><strong><?php echo esc_html( $name ); ?>:</strong> <?php echo esc_html( implode( ' ', $lines ) ); ?></p>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php
}
add_action( 'woocommerce_email_after_order_table', 'lhc_email_after_order_table', 20, 4 );

/**
 * Softer, rounder email styling to match the storefront.
 */
add_filter(
	'woocommerce_email_styles',
	function ( $css ) {
		return $css . '
			#template_container { border-radius: 14px !important; overflow: hidden; border: 1px solid #e7e0d4 !important; box-shadow: none !important; }
			#template_header { border-radius: 14px 14px 0 0 !important; }
			#template_header h1 { font-family: Georgia, "Times New Roman", serif; font-weight: 600; letter-spacing: -0.01em; }
			h2, h3 { font-family: Georgia, "Times New Roman", serif !important; }
			.td { border-color: #e7e0d4 !important; }
		';
	}
);
