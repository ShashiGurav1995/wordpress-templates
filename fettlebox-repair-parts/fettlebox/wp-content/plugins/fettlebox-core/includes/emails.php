<?php
/**
 * Branded WooCommerce order emails: brand colours, "what happens next" with
 * install-guide links, review requests and tracking in every customer email.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Apply brand colours and footer to WooCommerce email settings.
 * Leaves choices the store owner has already changed alone unless forced.
 *
 * @param bool $force Overwrite existing values.
 */
function fettlebox_core_brand_emails( $force = false ) {
	$brand = array(
		'woocommerce_email_base_color'            => array( '#c8461a', '#720eec' ),
		'woocommerce_email_background_color'      => array( '#f6f4ef', '#f7f7f7' ),
		'woocommerce_email_body_background_color' => array( '#ffffff', '#ffffff' ),
		'woocommerce_email_text_color'            => array( '#1b1f23', '#3c3c3c' ),
	);
	foreach ( $brand as $opt => $vals ) {
		$current = get_option( $opt, '' );
		if ( $force || '' === $current || strtolower( $current ) === $vals[1] ) {
			update_option( $opt, $vals[0] );
		}
	}
	$footer = get_option( 'woocommerce_email_footer_text', '' );
	if ( $force || '' === $footer || false !== strpos( $footer, '{site_title}' ) ) {
		update_option( 'woocommerce_email_footer_text', __( '{site_title} · The right part, first time. Reply to this email for repair help.', 'fettlebox-core' ) );
	}
}

/**
 * Extra email CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function fettlebox_core_email_styles( $css ) {
	return $css . '
	.fb-box{background:#f6f4ef;border:1px solid #e3dfd6;border-radius:8px;padding:14px 16px;margin:0 0 20px}
	.fb-box h3{margin:0 0 8px;font-size:16px}
	.fb-box ol,.fb-box ul{margin:0 0 0 18px;padding:0}
	.fb-box li{margin:0 0 6px}
	.fb-btn{display:inline-block;background:#c8461a;color:#ffffff !important;text-decoration:none;font-weight:bold;padding:10px 16px;border-radius:6px}
	.fb-mono{font-family:Menlo,Consolas,monospace;font-size:13px}
	';
}
add_filter( 'woocommerce_email_styles', 'fettlebox_core_email_styles' );

/**
 * Model number the customer gave at checkout.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function fettlebox_core_order_model( $order ) {
	$m = (string) $order->get_meta( '_fb_model' );
	if ( '' === $m ) {
		$m = (string) $order->get_meta( '_wc_other/fettlebox/model' );
	}
	return $m;
}

/**
 * Content before the order table.
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin email.
 * @param bool     $plain_text    Plain text.
 * @param WC_Email $email         Email.
 */
function fettlebox_core_email_extras( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( ! $order instanceof WC_Order || ! $email ) {
		return;
	}
	$model = fettlebox_core_order_model( $order );

	if ( $sent_to_admin ) {
		if ( $model ) {
			/* translators: %s: model */
			$line = sprintf( __( 'Customer\'s appliance model: %s. Check fit before packing.', 'fettlebox-core' ), strtoupper( $model ) );
			echo $plain_text ? esc_html( $line ) . "\n\n" : '<p class="fb-box"><strong>' . esc_html( $line ) . '</strong></p>';
		}
		return;
	}

	$guides = array();
	$review = array();
	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();
		if ( ! $product ) {
			continue;
		}
		$pid   = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$specs = fettlebox_core_specs( $pid );
		if ( $specs['steps'] ) {
			$guides[] = array(
				'name' => $item->get_name(),
				'url'  => get_permalink( $pid ) . '#tab-title-fettlebox_install',
				'time' => $specs['minutes'],
				'tool' => $specs['tools'],
			);
		}
		$review[] = array(
			'name' => $item->get_name(),
			'url'  => get_permalink( $pid ) . '#reviews',
		);
	}
	$book = function_exists( 'fettlebox_core_page_by_template' ) ? fettlebox_core_page_by_template( 'page-templates/template-booking.php' ) : '';

	if ( 'customer_processing_order' === $email->id || 'customer_on_hold_order' === $email->id ) {
		if ( $plain_text ) {
			echo esc_html__( 'WHAT HAPPENS NEXT', 'fettlebox-core' ) . "\n";
			echo esc_html__( '1. We pick and pack your parts (same day for orders before 3pm).', 'fettlebox-core' ) . "\n";
			echo esc_html__( '2. You get a shipping email with tracking.', 'fettlebox-core' ) . "\n";
			echo esc_html__( '3. Fix it, with the install guide and free help if you get stuck.', 'fettlebox-core' ) . "\n\n";
			foreach ( $guides as $g ) {
				echo esc_html( $g['name'] ) . ': ' . esc_url_raw( $g['url'] ) . "\n";
			}
			echo "\n";
			return;
		}
		?>
		<div class="fb-box">
			<h3><?php esc_html_e( 'What happens next', 'fettlebox-core' ); ?></h3>
			<ol>
				<li><?php esc_html_e( 'We pick and pack your parts (same day for orders placed before 3pm).', 'fettlebox-core' ); ?></li>
				<li><?php esc_html_e( 'You get a shipping email with your tracking link.', 'fettlebox-core' ); ?></li>
				<li><?php esc_html_e( 'You fix it, with the install guide below and free help if you get stuck.', 'fettlebox-core' ); ?></li>
			</ol>
			<?php if ( $model ) : ?>
				<?php /* translators: %s: model */ ?>
				<p class="fb-mono"><?php echo esc_html( sprintf( __( 'We will double-check every part against model %s before it ships.', 'fettlebox-core' ), strtoupper( $model ) ) ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $guides ) : ?>
			<div class="fb-box">
				<h3><?php esc_html_e( 'Get ready: your install guides', 'fettlebox-core' ); ?></h3>
				<ul>
					<?php foreach ( $guides as $g ) : ?>
						<li>
							<a href="<?php echo esc_url( $g['url'] ); ?>"><?php echo esc_html( $g['name'] ); ?></a>
							<?php if ( $g['time'] ) : ?>
								<?php /* translators: %d: minutes */ ?>
								· <?php echo esc_html( sprintf( __( 'about %d min', 'fettlebox-core' ), $g['time'] ) ); ?>
							<?php endif; ?>
							<?php if ( $g['tool'] ) : ?>
								<br><small><?php echo esc_html( __( 'Tools:', 'fettlebox-core' ) . ' ' . implode( ', ', $g['tool'] ) ); ?></small>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( $book ) : ?>
					<p style="margin:12px 0 0"><a class="fb-btn" href="<?php echo esc_url( $book ); ?>"><?php esc_html_e( 'Book a free fit-check call', 'fettlebox-core' ); ?></a></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php
	} elseif ( 'customer_completed_order' === $email->id ) {
		if ( $plain_text ) {
			echo esc_html__( 'HOW DID THE REPAIR GO?', 'fettlebox-core' ) . "\n";
			foreach ( $review as $r ) {
				echo esc_html( $r['name'] ) . ': ' . esc_url_raw( $r['url'] ) . "\n";
			}
			echo "\n";
			return;
		}
		?>
		<div class="fb-box">
			<h3><?php esc_html_e( 'How did the repair go?', 'fettlebox-core' ); ?></h3>
			<p><?php esc_html_e( 'Tell other fixers whether the part solved it. Your answer to "Did it fix it?" helps the next person choose the right part.', 'fettlebox-core' ); ?></p>
			<ul>
				<?php foreach ( $review as $r ) : ?>
					<li><a href="<?php echo esc_url( $r['url'] ); ?>"><?php /* translators: %s: product */ echo esc_html( sprintf( __( 'Review %s', 'fettlebox-core' ), $r['name'] ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( 'yes' === $order->get_meta( '_fb_reminder' ) ) : ?>
				<p><small><?php esc_html_e( 'You asked for a replacement reminder: we will email you once when your filter or consumable is due.', 'fettlebox-core' ); ?></small></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
add_action( 'woocommerce_email_before_order_table', 'fettlebox_core_email_extras', 5, 4 );

/**
 * Tracking in customer emails (the shipped email shows it in its own body).
 *
 * @param WC_Order $order         Order.
 * @param bool     $sent_to_admin Admin.
 * @param bool     $plain_text    Plain.
 * @param WC_Email $email         Email.
 */
function fettlebox_core_email_tracking( $order, $sent_to_admin, $plain_text, $email = null ) {
	if ( $sent_to_admin || ! $order instanceof WC_Order || ( $email && 'fettlebox_customer_shipped' === $email->id ) ) {
		return;
	}
	$t = fettlebox_core_tracking( $order );
	if ( ! $t ) {
		return;
	}
	if ( $plain_text ) {
		echo esc_html( __( 'Tracking:', 'fettlebox-core' ) . ' ' . $t['carrier'] . ' ' . $t['number'] ) . ( $t['url'] ? ' ' . esc_url_raw( $t['url'] ) : '' ) . "\n\n";
		return;
	}
	echo '<p class="fb-box"><strong>' . esc_html__( 'Tracking:', 'fettlebox-core' ) . '</strong> ' . esc_html( $t['carrier'] ) . ' <span class="fb-mono">' . esc_html( $t['number'] ) . '</span>';
	if ( $t['url'] ) {
		echo ' · <a href="' . esc_url( $t['url'] ) . '">' . esc_html__( 'Track parcel', 'fettlebox-core' ) . '</a>';
	}
	echo '</p>';
}
add_action( 'woocommerce_email_order_meta', 'fettlebox_core_email_tracking', 20, 4 );
