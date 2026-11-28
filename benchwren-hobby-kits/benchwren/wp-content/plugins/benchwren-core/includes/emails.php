<?php
/**
 * Order emails: brand colours plus "what happens next", build-along and review prompts.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply Benchwren colours to WooCommerce emails (only where defaults are untouched).
 *
 * @param bool $force Overwrite custom values.
 */
function benchwren_core_brand_emails( $force = false ) {
	$defaults = array(
		'woocommerce_email_base_color'       => array( '#2f5d50', '#720eec' ),
		'woocommerce_email_background_color' => array( '#fbf7ef', '#f7f7f7' ),
		'woocommerce_email_body_background_color' => array( '#ffffff', '#ffffff' ),
		'woocommerce_email_text_color'       => array( '#1d2a24', '#3c3c3c' ),
	);
	foreach ( $defaults as $option => $vals ) {
		$current = get_option( $option );
		if ( $force || ! $current || in_array( strtolower( (string) $current ), array( $vals[1], '#7f54b3', '#96588a', '#636363' ), true ) ) {
			update_option( $option, $vals[0] );
		}
	}
	if ( $force || ! get_option( 'woocommerce_email_footer_text' ) || false !== stripos( (string) get_option( 'woocommerce_email_footer_text' ), 'WooCommerce' ) ) {
		update_option( 'woocommerce_email_footer_text', __( '{site_title} · Numbered parts, free build-alongs and spare parts for life.', 'benchwren-core' ) );
	}
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function benchwren_core_email_styles( $css ) {
	return $css . '
	.bw-email-box{background:#f4ede0;border-radius:8px;padding:16px 18px;margin:0 0 20px}
	.bw-email-box h3{margin:0 0 8px;font-size:16px}
	.bw-email-box ol,.bw-email-box ul{margin:0;padding-left:18px}
	.bw-email-box li{margin:0 0 6px}
	.bw-email-btn{display:inline-block;background:#e0562b;color:#ffffff !important;text-decoration:none;font-weight:bold;padding:10px 18px;border-radius:99px}
	h1{font-family:Georgia,serif;font-weight:normal}';
}
add_filter( 'woocommerce_email_styles', 'benchwren_core_email_styles' );

/**
 * URL of the build-along page.
 *
 * @return string
 */
function benchwren_core_booking_url() {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => 'page-templates/template-booking.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $pages ? get_permalink( $pages[0] ) : home_url( '/build-along-sessions/' );
}

/**
 * Add blocks before the order table.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function benchwren_core_email_extras( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! $order instanceof WC_Order ) {
		return;
	}
	$book = benchwren_core_booking_url();

	if ( 'customer_processing_order' === $email->id || 'customer_on_hold_order' === $email->id ) {
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'What happens next', 'benchwren-core' ) . "\n";
			echo '1. ' . esc_html__( 'We count and pack your parts within 1–2 working days.', 'benchwren-core' ) . "\n";
			echo '2. ' . esc_html__( 'You get a shipping email with your tracking link.', 'benchwren-core' ) . "\n";
			echo '3. ' . esc_html__( 'Book your free live build-along:', 'benchwren-core' ) . ' ' . esc_url_raw( $book ) . "\n\n";
			return;
		}
		?>
		<div class="bw-email-box">
			<h3><?php esc_html_e( 'What happens next', 'benchwren-core' ); ?></h3>
			<ol>
				<li><?php esc_html_e( 'We count and pack your parts within 1–2 working days.', 'benchwren-core' ); ?></li>
				<li><?php esc_html_e( 'You get a shipping email with your tracking link.', 'benchwren-core' ); ?></li>
				<li><?php esc_html_e( 'Book your free live build-along whenever suits you.', 'benchwren-core' ); ?></li>
			</ol>
			<p style="margin:12px 0 0"><a class="bw-email-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Book a build-along', 'benchwren-core' ); ?></a></p>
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
			echo "\n" . esc_html__( 'Build tips', 'benchwren-core' ) . "\n- " . esc_html__( 'Check every parts bag against the booklet before you start.', 'benchwren-core' ) . "\n- " . esc_html__( 'Missing or broken part? Reply with the part number and we post it free.', 'benchwren-core' ) . "\n\n";
			foreach ( $links as $l ) {
				echo esc_html__( 'Review', 'benchwren-core' ) . ' ' . esc_html( $l[0] ) . ': ' . esc_url_raw( $l[1] ) . "\n";
			}
			return;
		}
		?>
		<div class="bw-email-box">
			<h3><?php esc_html_e( 'Before you start building', 'benchwren-core' ); ?></h3>
			<ul>
				<li><?php esc_html_e( 'Check every parts bag against the booklet before you start.', 'benchwren-core' ); ?></li>
				<li><?php esc_html_e( 'Work in good light and take a break at each new bag.', 'benchwren-core' ); ?></li>
				<li><?php esc_html_e( 'Missing or broken part? Reply with the part number and we post it free.', 'benchwren-core' ); ?></li>
			</ul>
			<p style="margin:12px 0 0"><a class="bw-email-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Book your free build-along', 'benchwren-core' ); ?></a></p>
		</div>
		<?php if ( $links ) : ?>
			<div class="bw-email-box">
				<h3><?php esc_html_e( 'Finished? Tell other builders how it went', 'benchwren-core' ); ?></h3>
				<ul>
					<?php foreach ( $links as $l ) : ?>
						<?php /* translators: %s: product name */ ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( sprintf( __( 'Review %s', 'benchwren-core' ), $l[0] ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php
	}
}
add_action( 'woocommerce_email_before_order_table', 'benchwren_core_email_extras', 5, 4 );

/**
 * Tracking line in any customer email once an order has tracking.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 * @param WC_Email $email         Email.
 */
function benchwren_core_email_tracking( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $order instanceof WC_Order || ( $email && 'bw_customer_shipped_order' === $email->id ) ) {
		return;
	}
	$t = benchwren_core_tracking( $order );
	if ( ! $t ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Tracking', 'benchwren-core' ) . ': ' . esc_html( $t['carrier'] . ' ' . $t['number'] ) . ( $t['url'] ? ' ' . esc_url_raw( $t['url'] ) : '' ) . "\n";
		return;
	}
	echo '<p><strong>' . esc_html__( 'Tracking', 'benchwren-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ' · ' . ( $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['number'] ) . '</a>' : esc_html( $t['number'] ) ) . '</p>';
}
add_action( 'woocommerce_email_order_meta', 'benchwren_core_email_tracking', 20, 4 );
