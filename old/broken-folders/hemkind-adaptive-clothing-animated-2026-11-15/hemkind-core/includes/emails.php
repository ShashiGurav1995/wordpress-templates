<?php
/**
 * Order emails: "Shipped" email (editable in WooCommerce → Settings → Emails),
 * a branded help panel in customer emails, and order-for details.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Let WooCommerce fire `woocommerce_order_status_shipped_notification`.
 *
 * @param array $actions Email actions.
 * @return array
 */
function hemkind_core_email_actions( $actions ) {
	$actions[] = 'woocommerce_order_status_shipped';
	return $actions;
}
add_filter( 'woocommerce_email_actions', 'hemkind_core_email_actions' );

/**
 * Register the Shipped email class.
 *
 * @param array $emails Email classes.
 * @return array
 */
function hemkind_core_email_classes( $emails ) {
	require_once HEMKIND_CORE_DIR . 'includes/class-hk-email-customer-shipped.php';
	$emails['HK_Email_Customer_Shipped'] = new HK_Email_Customer_Shipped();
	return $emails;
}
add_filter( 'woocommerce_email_classes', 'hemkind_core_email_classes' );

/**
 * Help panel after the order table in customer emails.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function hemkind_core_email_help( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! in_array( $email->id, array( 'customer_processing_order', 'customer_on_hold_order', 'customer_completed_order', 'hk_customer_shipped_order' ), true ) ) {
		return;
	}
	$days    = (int) get_theme_mod( 'hemkind_return_days', 60 );
	$booking = function_exists( 'hemkind_url' ) ? hemkind_url( 'booking' ) : home_url( '/fit-consultation/' );
	$track   = function_exists( 'hemkind_url' ) ? hemkind_url( 'track' ) : home_url( '/track-order/' );

	if ( $plain_text ) {
		echo "\n----------------------------------------\n";
		echo esc_html__( 'Need a hand?', 'hemkind-core' ) . "\n";
		/* translators: %d: days */
		echo esc_html( sprintf( __( 'Try everything at home — returns are free for %d days.', 'hemkind-core' ), $days ) ) . "\n";
		echo esc_html__( 'Free fit consultation:', 'hemkind-core' ) . ' ' . esc_url_raw( $booking ) . "\n";
		echo esc_html__( 'Track your order:', 'hemkind-core' ) . ' ' . esc_url_raw( $track ) . "\n";
		echo "----------------------------------------\n\n";
		return;
	}
	?>
	<div style="margin:0 0 32px;padding:20px 22px;border-radius:12px;background:#D6E8DC;color:#13303A;">
		<p style="margin:0 0 8px;font-size:16px;font-weight:bold;"><?php esc_html_e( 'Need a hand?', 'hemkind-core' ); ?></p>
		<?php /* translators: %d: days */ ?>
		<p style="margin:0 0 12px;"><?php echo esc_html( sprintf( __( 'Try everything through your real routine. If it isn’t easier, returns are free for %d days.', 'hemkind-core' ), $days ) ); ?></p>
		<p style="margin:0;">
			<a href="<?php echo esc_url( $booking ); ?>" style="color:#13303A;font-weight:bold;"><?php esc_html_e( 'Book a free fit consultation', 'hemkind-core' ); ?></a>
			&nbsp;·&nbsp;
			<a href="<?php echo esc_url( $track ); ?>" style="color:#13303A;font-weight:bold;"><?php esc_html_e( 'Track your order', 'hemkind-core' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'woocommerce_email_after_order_table', 'hemkind_core_email_help', 20, 4 );

/**
 * Add "Order for" to email order meta.
 *
 * @param array    $fields        Fields.
 * @param bool     $sent_to_admin Admin.
 * @param WC_Order $order         Order.
 * @return array
 */
function hemkind_core_email_meta( $fields, $sent_to_admin, $order ) {
	$label = hemkind_core_order_for_label( $order );
	if ( $label && $order->get_meta( '_hk_order_for' ) ) {
		$fields['hk_order_for'] = array(
			'label' => __( 'Order for', 'hemkind-core' ),
			'value' => $label,
		);
	}
	return $fields;
}
add_filter( 'woocommerce_email_order_meta_fields', 'hemkind_core_email_meta', 10, 3 );

/**
 * Brand typography in all WooCommerce emails.
 *
 * @param string $css CSS.
 * @return string
 */
function hemkind_core_email_styles( $css ) {
	return $css . '
		#template_header h1 { font-family: Georgia, "Times New Roman", serif; font-weight: 600; letter-spacing: -0.02em; }
		#body_content_inner, #body_content td { font-family: "Atkinson Hyperlegible", Verdana, Arial, sans-serif; font-size: 16px; line-height: 1.6; }
		#template_container { border-radius: 16px !important; overflow: hidden; }
		.td { border-color: #DDD3C4 !important; }
		a { color: #13303A; }
	';
}
add_filter( 'woocommerce_email_styles', 'hemkind_core_email_styles' );
