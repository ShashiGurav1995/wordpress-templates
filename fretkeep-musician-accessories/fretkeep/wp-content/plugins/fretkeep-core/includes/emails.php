<?php
/**
 * Order emails: brand colours plus "what happens next", string-care tips and review prompts.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply Fretkeep colours to WooCommerce emails (only where defaults are untouched).
 *
 * @param bool $force Overwrite custom values.
 */
function fretkeep_core_brand_emails( $force = false ) {
	$defaults = array(
		'woocommerce_email_base_color'            => array( '#3b2228', '#720eec' ),
		'woocommerce_email_background_color'      => array( '#edf3ee', '#f7f7f7' ),
		'woocommerce_email_body_background_color' => array( '#ffffff', '#ffffff' ),
		'woocommerce_email_text_color'            => array( '#2a1b1f', '#3c3c3c' ),
	);
	foreach ( $defaults as $option => $vals ) {
		$current = get_option( $option );
		if ( $force || ! $current || in_array( strtolower( (string) $current ), array( $vals[1], '#7f54b3', '#96588a', '#636363' ), true ) ) {
			update_option( $option, $vals[0] );
		}
	}
	if ( $force || ! get_option( 'woocommerce_email_footer_text' ) || false !== stripos( (string) get_option( 'woocommerce_email_footer_text' ), 'WooCommerce' ) ) {
		update_option( 'woocommerce_email_footer_text', __( '{site_title}: strings, picks and the small parts that keep you playing. 60-day returns, even on opened string sets.', 'fretkeep-core' ) );
	}
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function fretkeep_core_email_styles( $css ) {
	return $css . '
	.fk-email-box{background:#e6efe7;border-left:4px solid #e39a2d;padding:16px 18px;margin:0 0 20px}
	.fk-email-box h3{margin:0 0 8px;font-size:16px}
	.fk-email-box ol,.fk-email-box ul{margin:0;padding-left:18px}
	.fk-email-box li{margin:0 0 6px}
	.fk-email-btn{display:inline-block;background:#e39a2d;color:#2a1b1f !important;text-decoration:none;font-weight:bold;padding:11px 18px;border-radius:4px}
	h1{font-family:"Arial Narrow",Arial,sans-serif;font-weight:bold}';
}
add_filter( 'woocommerce_email_styles', 'fretkeep_core_email_styles' );

/**
 * URL of the Setup Bench page.
 *
 * @return string
 */
function fretkeep_core_booking_url() {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => 'page-templates/template-booking.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $pages ? get_permalink( $pages[0] ) : home_url( '/setup-bench/' );
}

/**
 * Add blocks before the order table.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function fretkeep_core_email_extras( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $email || ! $order instanceof WC_Order ) {
		return;
	}
	$book = fretkeep_core_booking_url();
	$club = function_exists( 'fretkeep_core_order_club_weeks' ) ? fretkeep_core_order_club_weeks( $order ) : 0;

	if ( 'customer_processing_order' === $email->id || 'customer_on_hold_order' === $email->id ) {
		$steps = array(
			__( 'We pack your order within 1 working day. Engraved picks and stamped straps take 3.', 'fretkeep-core' ),
			__( 'You get a shipping email with your tracking link.', 'fretkeep-core' ),
		);
		if ( $club ) {
			/* translators: %d: weeks */
			$steps[] = sprintf( __( 'You are in the Restring Club: in about %d weeks we email a one-click reorder link at the club price. Nothing is charged automatically.', 'fretkeep-core' ), $club );
		} else {
			$steps[] = __( 'Not sure about fitting new strings? A 15-minute video gear consult is free.', 'fretkeep-core' );
		}
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'What happens next', 'fretkeep-core' ) . "\n";
			foreach ( $steps as $n => $step ) {
				echo esc_html( ( $n + 1 ) . '. ' . $step ) . "\n";
			}
			echo esc_html__( 'Setup Bench:', 'fretkeep-core' ) . ' ' . esc_url_raw( $book ) . "\n\n";
			return;
		}
		?>
		<div class="fk-email-box">
			<h3><?php esc_html_e( 'What happens next', 'fretkeep-core' ); ?></h3>
			<ol>
				<?php foreach ( $steps as $step ) : ?>
					<li><?php echo esc_html( $step ); ?></li>
				<?php endforeach; ?>
			</ol>
			<p style="margin:12px 0 0"><a class="fk-email-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Book the Setup Bench', 'fretkeep-core' ); ?></a></p>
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
		$tips = array(
			__( 'Wipe your strings with a dry cloth after you play. Sweat is what kills them.', 'fretkeep-core' ),
			__( 'Stretch new strings gently and retune two or three times. They settle within a day.', 'fretkeep-core' ),
			__( 'Post old strings back in any envelope and we recycle the metal.', 'fretkeep-core' ),
		);
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Making your gear last', 'fretkeep-core' ) . "\n";
			foreach ( $tips as $tip ) {
				echo '- ' . esc_html( $tip ) . "\n";
			}
			echo "\n";
			foreach ( $links as $l ) {
				echo esc_html__( 'Review', 'fretkeep-core' ) . ' ' . esc_html( $l[0] ) . ': ' . esc_url_raw( $l[1] ) . "\n";
			}
			return;
		}
		?>
		<div class="fk-email-box">
			<h3><?php esc_html_e( 'Making your gear last', 'fretkeep-core' ); ?></h3>
			<ul>
				<?php foreach ( $tips as $tip ) : ?>
					<li><?php echo esc_html( $tip ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p style="margin:12px 0 0"><a class="fk-email-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Book a setup', 'fretkeep-core' ); ?></a></p>
		</div>
		<?php if ( $links ) : ?>
			<div class="fk-email-box">
				<h3><?php esc_html_e( 'How does it play? Tell other musicians', 'fretkeep-core' ); ?></h3>
				<ul>
					<?php foreach ( $links as $l ) : ?>
						<?php /* translators: %s: product name */ ?>
						<li><a href="<?php echo esc_url( $l[1] ); ?>"><?php echo esc_html( sprintf( __( 'Review %s', 'fretkeep-core' ), $l[0] ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
		<?php
	}
}
add_action( 'woocommerce_email_before_order_table', 'fretkeep_core_email_extras', 5, 4 );

/**
 * Tracking line in any customer email once an order has tracking.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 * @param WC_Email $email         Email.
 */
function fretkeep_core_email_tracking( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $order instanceof WC_Order || ( $email && 'fk_customer_shipped_order' === $email->id ) ) {
		return;
	}
	$t = fretkeep_core_tracking( $order );
	if ( ! $t ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Tracking', 'fretkeep-core' ) . ': ' . esc_html( $t['carrier'] . ' ' . $t['number'] ) . ( $t['url'] ? ' ' . esc_url_raw( $t['url'] ) : '' ) . "\n";
		return;
	}
	echo '<p><strong>' . esc_html__( 'Tracking', 'fretkeep-core' ) . ':</strong> ' . esc_html( $t['carrier'] ) . ', ' . ( $t['url'] ? '<a href="' . esc_url( $t['url'] ) . '">' . esc_html( $t['number'] ) . '</a>' : esc_html( $t['number'] ) ) . '</p>';
}
add_action( 'woocommerce_email_order_meta', 'fretkeep_core_email_tracking', 20, 4 );
