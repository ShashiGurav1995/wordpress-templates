<?php
/**
 * "1% for the pack": customers pick a rescue partner at checkout; paid orders write a pledge row to wp_mm_impact,
 * cancelled/refunded orders void it, and admins mark pledges as donated when they pay partners out.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_impact_percent_label() {
	return rtrim( rtrim( number_format( (float) mmc_setting( 'impact_percent' ), 2 ), '0' ), '.' ) . '%';
}

// Classic checkout: partner picker + newsletter opt-in.
add_action( 'woocommerce_after_order_notes', 'mmc_checkout_fields' );
function mmc_checkout_fields( $checkout ) {
	echo '<div class="mm-checkout-impact"><h3>' . esc_html( sprintf( __( 'Where should your %s go?', 'moss-mutt-core' ), mmc_impact_percent_label() ) ) . '</h3>';
	woocommerce_form_field( 'mm_rescue_partner', array(
		'type'    => 'select',
		'label'   => __( 'Rescue partner', 'moss-mutt-core' ),
		'options' => mmc_partners(),
		'default' => 'split',
		'class'   => array( 'form-row-wide' ),
	), $checkout->get_value( 'mm_rescue_partner' ) );
	woocommerce_form_field( 'mm_newsletter', array(
		'type'  => 'checkbox',
		'label' => __( 'Send me pet-parent notes and new finds (no fluff, easy to unsubscribe).', 'moss-mutt-core' ),
		'class' => array( 'form-row-wide' ),
	), 0 );
	echo '</div>';
}

add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	$partners = mmc_partners();
	$p        = isset( $_POST['mm_rescue_partner'] ) ? sanitize_key( wp_unslash( $_POST['mm_rescue_partner'] ) ) : 'split'; // phpcs:ignore -- WC verified the checkout nonce.
	$order->update_meta_data( '_mm_rescue_partner', isset( $partners[ $p ] ) ? $p : 'split' );
	if ( ! empty( $_POST['mm_newsletter'] ) ) $order->update_meta_data( '_mm_newsletter_optin', 'yes' ); // phpcs:ignore
} );

// Block checkout / Store API orders get the default partner.
add_action( 'woocommerce_store_api_checkout_update_order_meta', function ( $order ) {
	if ( ! $order->get_meta( '_mm_rescue_partner' ) ) $order->update_meta_data( '_mm_rescue_partner', 'split' );
} );

function mmc_impact_amount( $order ) {
	$base = (float) $order->get_subtotal() - (float) $order->get_total_discount();
	return round( max( 0, $base ) * (float) mmc_setting( 'impact_percent' ) / 100, 2 );
}

function mmc_impact_record( $order_id ) {
	global $wpdb;
	$order = wc_get_order( $order_id );
	if ( ! $order ) return;
	$partner = $order->get_meta( '_mm_rescue_partner' ) ?: 'split';
	$amount  = mmc_impact_amount( $order );
	$t       = mmc_table( 'impact' );
	$wpdb->query( $wpdb->prepare(
		"INSERT INTO $t (order_id, partner, amount, currency, status, created_at) VALUES (%d, %s, %f, %s, 'pledged', %s)
		 ON DUPLICATE KEY UPDATE partner = VALUES(partner), amount = VALUES(amount), status = IF(status = 'donated', 'donated', 'pledged')",
		$order_id, $partner, $amount, $order->get_currency(), current_time( 'mysql', true )
	) );
	delete_transient( 'mmc_impact_totals' );
	if ( 'yes' === $order->get_meta( '_mm_newsletter_optin' ) && ! $order->get_meta( '_mm_newsletter_done' ) ) {
		mmc_subscribe( $order->get_billing_email(), 'checkout', $order->get_formatted_billing_full_name() );
		$order->update_meta_data( '_mm_newsletter_done', 'yes' );
		$order->save();
	}
}
add_action( 'woocommerce_order_status_processing', 'mmc_impact_record' );
add_action( 'woocommerce_order_status_completed', 'mmc_impact_record' );

function mmc_impact_void( $order_id ) {
	global $wpdb;
	$wpdb->update( mmc_table( 'impact' ), array( 'status' => 'void' ), array( 'order_id' => $order_id, 'status' => 'pledged' ) );
	delete_transient( 'mmc_impact_totals' );
}
foreach ( array( 'cancelled', 'refunded', 'failed' ) as $mmc_status ) {
	add_action( 'woocommerce_order_status_' . $mmc_status, 'mmc_impact_void' );
}
add_action( 'woocommerce_delete_order', 'mmc_impact_void' );
add_action( 'woocommerce_trash_order', 'mmc_impact_void' );

/** Totals: ['total' => float, 'orders' => int, 'donated' => float, 'partners' => [slug => float]]. */
function mmc_impact_totals() {
	$cached = get_transient( 'mmc_impact_totals' );
	if ( is_array( $cached ) ) return $cached;
	global $wpdb;
	$t    = mmc_table( 'impact' );
	$rows = $wpdb->get_results( "SELECT partner, status, SUM(amount) amt, COUNT(*) n FROM $t WHERE status IN ('pledged','donated') GROUP BY partner, status" );
	$out  = array( 'total' => 0.0, 'orders' => 0, 'donated' => 0.0, 'partners' => array() );
	$real = array_diff_key( mmc_partners(), array( 'split' => 1 ) );
	foreach ( $real as $slug => $name ) $out['partners'][ $slug ] = 0.0;
	foreach ( (array) $rows as $r ) {
		$amt            = (float) $r->amt;
		$out['total']  += $amt;
		$out['orders'] += (int) $r->n;
		if ( 'donated' === $r->status ) $out['donated'] += $amt;
		if ( 'split' === $r->partner || ! isset( $out['partners'][ $r->partner ] ) ) {
			$share = $real ? $amt / count( $real ) : 0;
			foreach ( $real as $slug => $n ) $out['partners'][ $slug ] += $share;
		} else {
			$out['partners'][ $r->partner ] += $amt;
		}
	}
	$out['offset'] = (float) get_option( 'mmc_impact_offset', 0 ); // Giving before the ledger existed.
	$out['total'] += $out['offset'];
	set_transient( 'mmc_impact_totals', $out, HOUR_IN_SECONDS );
	return $out;
}

add_shortcode( 'moss_impact', function () {
	$t        = mmc_impact_totals();
	$partners = mmc_partners();
	ob_start();
	?>
	<div class="mm-impact-board">
		<div class="mm-impact-stats">
			<div><strong><?php echo wp_kses_post( mmc_money( $t['total'] ) ); ?></strong><span><?php esc_html_e( 'given to rescues so far', 'moss-mutt-core' ); ?></span></div>
			<div><strong><?php echo esc_html( number_format_i18n( $t['orders'] ) ); ?></strong><span><?php esc_html_e( 'orders that chipped in', 'moss-mutt-core' ); ?></span></div>
			<div><strong><?php echo esc_html( mmc_impact_percent_label() ); ?></strong><span><?php esc_html_e( 'of every order, every time', 'moss-mutt-core' ); ?></span></div>
		</div>
		<ul class="mm-partner-list">
			<?php foreach ( $t['partners'] as $slug => $amt ) : ?>
				<li><span><?php echo esc_html( $partners[ $slug ] ?? $slug ); ?></span><strong><?php echo wp_kses_post( mmc_money( $amt ) ); ?></strong></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return ob_get_clean();
} );

// Show the partner on the thank-you page, emails and the admin order screen.
function mmc_order_impact_line( $order ) {
	$partners = mmc_partners();
	$p        = $order->get_meta( '_mm_rescue_partner' );
	if ( ! $p ) return '';
	return sprintf(
		/* translators: 1: amount, 2: partner name */
		__( 'This order sends %1$s to %2$s. Thank you for being part of the pack.', 'moss-mutt-core' ),
		wp_strip_all_tags( mmc_money( mmc_impact_amount( $order ) ) ),
		$partners[ $p ] ?? $p
	);
}
add_action( 'woocommerce_thankyou', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( $order && ( $line = mmc_order_impact_line( $order ) ) ) echo '<p class="moss-impact"><strong>' . esc_html__( '1% for the pack', 'moss-mutt-core' ) . '</strong>' . esc_html( $line ) . '</p>';
}, 5 );
add_action( 'woocommerce_email_after_order_table', function ( $order, $sent_to_admin, $plain_text ) {
	$line = mmc_order_impact_line( $order );
	if ( ! $line ) return;
	echo $plain_text ? "\n" . esc_html( $line ) . "\n" : '<p style="background:#dcead8;padding:12px;border-radius:8px">' . esc_html( $line ) . '</p>';
}, 10, 3 );
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	$partners = mmc_partners();
	$p        = $order->get_meta( '_mm_rescue_partner' );
	if ( $p ) echo '<p><strong>' . esc_html__( 'Rescue partner:', 'moss-mutt-core' ) . '</strong> ' . esc_html( $partners[ $p ] ?? $p ) . ' (' . wp_kses_post( mmc_money( mmc_impact_amount( $order ) ) ) . ')</p>';
} );
