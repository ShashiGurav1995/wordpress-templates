<?php
/**
 * Order emails: brand colours plus "what happens next", refill tips and review prompts.
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply Brimloop colours to WooCommerce emails (only where defaults are untouched).
 *
 * @param bool $force Overwrite custom values.
 */
function brimloop_core_brand_emails( $force = false ) {
	$defaults = array(
		'woocommerce_email_base_color'       => array( '#235848', '#720eec' ),
		'woocommerce_email_background_color' => array( '#f7f4ec', '#f7f7f7' ),
		'woocommerce_email_body_background_color' => array( '#ffffff', '#ffffff' ),
		'woocommerce_email_text_color'       => array( '#173b36', '#3c3c3c' ),
	);
	foreach ( $defaults as $option => $vals ) {
		$current = get_option( $option );
		if ( $force || ! $current || in_array( strtolower( (string) $current ), array( $vals[1], '#7f54b3', '#96588a', '#636363' ), true ) ) {
			update_option( $option, $vals[0] );
		}
	}
	if ( $force || ! get_option( 'woocommerce_email_footer_text' ) || false !== stripos( (string) get_option( 'woocommerce_email_footer_text' ), 'WooCommerce' ) ) {
		update_option( 'woocommerce_email_footer_text', __( '{site_title} · Bottles for life, refills that ship plastic-free, pouches back free.', 'brimloop-core' ) );
	}
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function brimloop_core_email_styles( $css ) {
	return $css . '
	.bl-email-box{background:#eef3e4;border-radius:8px;padding:16px 18px;margin:0 0 20px}
	.bl-email-box h3{margin:0 0 8px;font-size:16px}
	.bl-email-box ol,.bl-email-box ul{margin:0;padding-left:18px}
	.bl-email-box li{margin:0 0 6px}
	.bl-email-btn{display:inline-block;background:#d7ff7a;color:#173b36 !important;text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:99px}
	h1{font-family:Georgia,serif;font-weight:normal}';
}
add_filter( 'woocommerce_email_styles', 'brimloop_core_email_styles' );

/**
 * URL of the consultation page.
 *
 * @return string
 */
function brimloop_core_booking_url() {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => 'page-templates/template-booking.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $pages ? get_permalink( $pages[0] ) : home_url( '/refill-consultation/' );
}

/**
 * Add blocks before the order table.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function brimloop_core_email_extras( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! $order instanceof WC_Order ) {
		return;
	}
	$book = brimloop_core_booking_url();

	if ( 'customer_processing_order' === $email->id || 'customer_on_hold_order' === $email->id ) {
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'What happens next', 'brimloop-core' ) . "\n";
			echo '1. ' . esc_html__( 'We pack your order by hand within 1–2 working days, in paper and card only.', 'brimloop-core' ) . "\n";
			echo '2. ' . esc_html__( 'You get a shipping email with your tracking link.', 'brimloop-core' ) . "\n";
			echo '3. ' . esc_html__( 'Want help planning refills for the whole home? Book a free call:', 'brimloop-core' ) . ' ' . esc_url_raw( $book ) . "\n\n";
			return;
		}
		?>
		<div class="bl-email-box">
			<h3><?php esc_html_e( 'What happens next', 'brimloop-core' ); ?></h3>
			<ol>
				<li><?php esc_html_e( 'We pack your order by hand within 1–2 working days, in paper and card only.', 'brimloop-core' ); ?></li>
				<li><?php esc_html_e( 'You get a shipping email with your tracking link.', 'brimloop-core' ); ?></li>
				<li><?php esc_html_e( 'Want a refill plan for the whole home? Book a free 30-minute call.', 'brimloop-core' ); ?></li>
			</ol>
			<p style="margin:12px 0 0"><a class="bl-email-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Book a free refill-plan call', 'brimloop-core' ); ?></a></p>
		</div>
		<?php
		return;
	}

	if ( 'customer_completed_order' === $email->id ) {
		$links = array();
		foreach ( $order->get_items() as $item ) {
			$product = $item->get_product();
			if ( $product ) {
				$parent  = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
				$links[] = array( $parent->get_name(), get_permalink( $parent->get_id() ) . '#reviews' );
			}
		}
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Refill tips', 'brimloop-core' ) . "\n- " . esc_html__( 'Keep your forever bottle: refills pour straight in, no funnel needed.', 'brimloop-core' ) . "\n- " . esc_html__( 'Empty pouches? Pop them in the free return mailer and we reuse or recycle them.', 'brimloop-core' ) . "\n\n";
			foreach ( $links as $l ) {
				echo esc_html__( 'Review', 'brimloop-core' ) . ' ' . esc_html( $l[0] ) . ': ' . esc_url_raw( $l[1] ) . "\n";
			}
			return;
		}
		?>
		<div class="bl-email-box">
			<h3><?php esc_html_e( 'Getting the most from your refills', 'brimloop-core' ); ?></h3>
			<ul>
				<li><?php esc_html_e( 'Keep your forever bottle: refills pour straight in, no funnel needed.', 'brimloop-core' ); ?></li>
				<li><?php esc_html_e( 'Shake concentrates gently after mixing, then label the bottle with the date.', 'brimloop-core' ); ?></li>
				<li><?php esc_html_e( 'Empty pouches? Pop them in the free return mailer and we reuse or recycle them.', 'brimloop-core' ); ?></li>
			</ul>
			<p style="margin:12px 0 0"><a class="bl-email-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Plan your next refill', 'brimloop-core' ); ?></a></p>
		</div>
		<?php if ( $links ) : ?>
			<div class="bl-email-box">
				<h3><?php esc_html_e( 'Loving it? Tell other customers how it cleans', 'brimloop-core' ); ?></h3>
				<ul>
					<?php foreach ( $links as $l ) : ?>
						<?php /* translators: %s: product name */ ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( sprintf( __( 'Review %s', 'brimloop-core' ), $l[0] ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php
	}
}
add_action( 'woocommerce_email_before_order_table', 'brimloop_core_email_extras', 5, 4 );

/**
 * Tracking line in any customer email once an order has tracking.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 * @param WC_Email $email         Email.
 */
function brimloop_core_email_tracking( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $order instanceof WC_Order || ( $email && 'bl_customer_shipped_order' === $email->id ) ) {
		return;
	}
	$t = brimloop_core_tracking( $order );
	if ( ! $t ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Tracking', 'brimloop-core' ) . ': ' . esc_html( $t['carrier'] . ' ' . $t['number'] ) . ( $t['url'] ? ' ' . esc_url_raw( $t['url'] ) : '' ) . "\n";
		return;
	}
	echo '<p><strong>' . esc_html__( 'Tracking', 'brimloop-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ' · ' . ( $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['number'] ) . '</a>' : esc_html( $t['number'] ) ) . '</p>';
}
add_action( 'woocommerce_email_order_meta', 'brimloop_core_email_tracking', 20, 4 );
