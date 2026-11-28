<?php
/**
 * Admin: Tools → Seedlark Setup, the "Store pulse" dashboard widget and a setup nudge.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the setup page.
 */
function seedlark_core_admin_menu() {
	add_management_page( __( 'Seedlark Setup', 'seedlark-core' ), __( 'Seedlark Setup', 'seedlark-core' ), 'manage_options', 'seedlark-setup', 'seedlark_core_setup_page' );
}
add_action( 'admin_menu', 'seedlark_core_admin_menu' );

/**
 * Setup page.
 */
function seedlark_core_setup_page() {
	$log         = get_transient( 'seedlark_setup_log' );
	$subscribers = get_option( 'seedlark_subscribers', array() );
	$theme_ok    = 'seedlark' === get_template();
	$wc_ok       = class_exists( 'WooCommerce' );
	$imported    = get_option( 'seedlark_demo_imported' );
	delete_transient( 'seedlark_setup_log' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Seedlark Setup', 'seedlark-core' ); ?></h1>
		<?php if ( $log ) : ?>
			<div class="notice notice-success"><ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Checklist', 'seedlark-core' ); ?></h2>
		<ul>
			<li><?php echo $wc_ok ? '✅' : '❌'; ?> <?php esc_html_e( 'WooCommerce active', 'seedlark-core' ); ?></li>
			<li><?php echo $theme_ok ? '✅' : '⚠️'; ?> <?php esc_html_e( 'Seedlark theme active', 'seedlark-core' ); ?></li>
			<li><?php echo $imported ? '✅' : '⬜'; ?> <?php esc_html_e( 'Demo store created', 'seedlark-core' ); ?></li>
			<li><?php echo ( $wc_ok && 'yes' === get_option( 'woocommerce_calc_taxes' ) ) ? '✅' : '⬜'; ?> <?php esc_html_e( 'Taxes configured (WooCommerce → Settings → Tax)', 'seedlark-core' ); ?></li>
			<li>⬜ <?php esc_html_e( 'Payments: enable WooPayments, Stripe or PayPal under WooCommerce → Settings → Payments', 'seedlark-core' ); ?></li>
			<li>⬜ <?php esc_html_e( 'Shipping: add zones, a $6.95 flat rate, Free shipping (min. $49) and Local pickup', 'seedlark-core' ); ?></li>
		</ul>

		<h2><?php esc_html_e( 'Demo store', 'seedlark-core' ); ?></h2>
		<p><?php esc_html_e( 'Creates departments, certifications, garden types, 22 organic products with specs and grow guides, Autoship plan products, sample reviews, the Booking / Pricing / Reviews / Compare / Track Order pages, three journal posts, menus and reading settings. Existing items (matched by SKU or slug) are left alone, so it is safe to run again.', 'seedlark-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="seedlark_import_demo">
			<?php wp_nonce_field( 'seedlark_import_demo' ); ?>
			<?php submit_button( $imported ? __( 'Run demo setup again', 'seedlark-core' ) : __( 'Create demo store', 'seedlark-core' ), 'primary', 'submit', false, $wc_ok ? array() : array( 'disabled' => 'disabled' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Order emails', 'seedlark-core' ); ?></h2>
		<p><?php esc_html_e( 'Apply the Seedlark palette to WooCommerce email colours. You can still fine-tune them under WooCommerce → Settings → Emails.', 'seedlark-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="seedlark_email_brand">
			<?php wp_nonce_field( 'seedlark_email_brand' ); ?>
			<?php submit_button( __( 'Apply email branding', 'seedlark-core' ), 'secondary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Newsletter subscribers', 'seedlark-core' ); ?></h2>
		<?php /* translators: %d: number of subscribers */ ?>
		<p><?php echo esc_html( sprintf( _n( '%d subscriber', '%d subscribers', count( (array) $subscribers ), 'seedlark-core' ), count( (array) $subscribers ) ) ); ?></p>
		<?php if ( $subscribers ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="seedlark_export_subscribers">
				<?php wp_nonce_field( 'seedlark_export_subscribers' ); ?>
				<?php submit_button( __( 'Download CSV', 'seedlark-core' ), 'secondary', 'submit', false ); ?>
			</form>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Shortcodes', 'seedlark-core' ); ?></h2>
		<table class="widefat striped" style="max-width:900px">
			<tbody>
				<tr><td><code>[seedlark_booking]</code></td><td><?php esc_html_e( 'Consult / soil test / pickup booking form. Bookings appear under “Bookings”.', 'seedlark-core' ); ?></td></tr>
				<tr><td><code>[seedlark_plans]</code></td><td><?php esc_html_e( 'Autoship plan pricing grid with monthly / season toggle.', 'seedlark-core' ); ?></td></tr>
				<tr><td><code>[seedlark_reviews limit="12" rating="0" category="" summary="yes"]</code></td><td><?php esc_html_e( 'Store-wide review wall.', 'seedlark-core' ); ?></td></tr>
				<tr><td><code>[seedlark_compare ids="" category="organic-fertilizers"]</code></td><td><?php esc_html_e( 'Comparison table (shopper picks override).', 'seedlark-core' ); ?></td></tr>
				<tr><td><code>[seedlark_order_status]</code></td><td><?php esc_html_e( 'Guest order lookup with progress tracker.', 'seedlark-core' ); ?></td></tr>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Handle demo import.
 */
function seedlark_core_handle_import() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'seedlark-core' ) );
	}
	check_admin_referer( 'seedlark_import_demo' );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	set_transient( 'seedlark_setup_log', seedlark_core_run_demo_import(), 120 );
	wp_safe_redirect( admin_url( 'tools.php?page=seedlark-setup' ) );
	exit;
}
add_action( 'admin_post_seedlark_import_demo', 'seedlark_core_handle_import' );

/**
 * Handle email branding.
 */
function seedlark_core_handle_email_brand() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'seedlark-core' ) );
	}
	check_admin_referer( 'seedlark_email_brand' );
	seedlark_core_apply_email_branding();
	set_transient( 'seedlark_setup_log', array( __( 'Email branding applied.', 'seedlark-core' ) ), 120 );
	wp_safe_redirect( admin_url( 'tools.php?page=seedlark-setup' ) );
	exit;
}
add_action( 'admin_post_seedlark_email_brand', 'seedlark_core_handle_email_brand' );

/**
 * Export subscribers as CSV.
 */
function seedlark_core_handle_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'seedlark-core' ) );
	}
	check_admin_referer( 'seedlark_export_subscribers' );
	$list = (array) get_option( 'seedlark_subscribers', array() );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=seedlark-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'subscribed_at' ) );
	foreach ( $list as $email => $date ) {
		fputcsv( $out, array( $email, $date ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_seedlark_export_subscribers', 'seedlark_core_handle_export' );

/**
 * Nudge to run setup.
 */
function seedlark_core_setup_notice() {
	if ( get_option( 'seedlark_demo_imported' ) || ! current_user_can( 'manage_options' ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'tools_page_seedlark-setup' === $screen->id ) {
		return;
	}
	echo '<div class="notice notice-info"><p><strong>Seedlark:</strong> ' . esc_html__( 'Create the demo organic store (products, pages, menus) in one click.', 'seedlark-core' ) . ' <a class="button button-primary" href="' . esc_url( admin_url( 'tools.php?page=seedlark-setup' ) ) . '">' . esc_html__( 'Open Seedlark Setup', 'seedlark-core' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'seedlark_core_setup_notice' );

/**
 * Dashboard widget.
 */
function seedlark_core_dashboard_widget() {
	if ( current_user_can( 'edit_shop_orders' ) || current_user_can( 'manage_options' ) ) {
		wp_add_dashboard_widget( 'seedlark_pulse', __( 'Seedlark store pulse', 'seedlark-core' ), 'seedlark_core_dashboard_widget_html' );
	}
}
add_action( 'wp_dashboard_setup', 'seedlark_core_dashboard_widget' );

/**
 * Widget markup.
 */
function seedlark_core_dashboard_widget_html() {
	$hpos       = function_exists( 'seedlark_core_order_screen' ) && 'shop_order' !== seedlark_core_order_screen();
	$orders_url = $hpos ? admin_url( 'admin.php?page=wc-orders' ) : admin_url( 'edit.php?post_type=shop_order' );
	$status_arg = $hpos ? 'status' : 'post_status';
	$processing = function_exists( 'wc_orders_count' ) ? wc_orders_count( 'processing' ) : 0;
	$shipped    = function_exists( 'wc_orders_count' ) ? wc_orders_count( 'shipped' ) : 0;
	$pending    = count(
		get_posts(
			array(
				'post_type'      => 'sl_booking',
				'posts_per_page' => 50,
				'fields'         => 'ids',
				'meta_key'       => '_sl_status', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 'pending', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		)
	);
	$threshold  = (int) get_option( 'woocommerce_notify_low_stock_amount', 5 );
	$low        = function_exists( 'wc_get_products' ) ? wc_get_products(
		array(
			'limit'    => 30,
			'orderby'  => 'meta_value_num',
			'meta_key' => '_stock', // phpcs:ignore WordPress.DB.SlowDBQuery
			'order'    => 'ASC',
			'status'   => 'publish',
		)
	) : array();
	$low        = array_slice(
		array_filter(
			$low,
			static function ( $p ) {
				return $p->managing_stock();
			}
		),
		0,
		6
	);
	?>
	<ul style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:0 0 12px">
		<li style="background:#e4f0d6;padding:10px;border-radius:8px"><strong style="font-size:20px;display:block"><?php echo esc_html( $processing ); ?></strong><a href="<?php echo esc_url( add_query_arg( $status_arg, 'wc-processing', $orders_url ) ); ?>"><?php esc_html_e( 'To pack', 'seedlark-core' ); ?></a></li>
		<li style="background:#fbedc9;padding:10px;border-radius:8px"><strong style="font-size:20px;display:block"><?php echo esc_html( $shipped ); ?></strong><a href="<?php echo esc_url( add_query_arg( $status_arg, 'wc-shipped', $orders_url ) ); ?>"><?php esc_html_e( 'In transit', 'seedlark-core' ); ?></a></li>
		<li style="background:#f3ebdd;padding:10px;border-radius:8px"><strong style="font-size:20px;display:block"><?php echo esc_html( $pending ); ?></strong><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=sl_booking' ) ); ?>"><?php esc_html_e( 'Bookings to confirm', 'seedlark-core' ); ?></a></li>
	</ul>
	<h4><?php esc_html_e( 'Lowest stock', 'seedlark-core' ); ?></h4>
	<?php if ( $low ) : ?>
		<table class="widefat striped"><tbody>
			<?php foreach ( $low as $p ) : ?>
				<?php $qty = (int) $p->get_stock_quantity(); ?>
				<tr>
					<td><a href="<?php echo esc_url( get_edit_post_link( $p->get_id() ) ); ?>"><?php echo esc_html( $p->get_name() ); ?></a></td>
					<td style="text-align:right;<?php echo $qty <= $threshold ? 'color:#b32d2e;font-weight:700' : ''; ?>"><?php echo esc_html( $qty ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody></table>
	<?php else : ?>
		<p><?php esc_html_e( 'No stock-managed products yet.', 'seedlark-core' ); ?></p>
	<?php endif; ?>
	<p><a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=product' ) ); ?>"><?php esc_html_e( 'Add product', 'seedlark-core' ); ?></a> <a class="button" href="<?php echo esc_url( admin_url( 'tools.php?page=seedlark-setup' ) ); ?>"><?php esc_html_e( 'Seedlark Setup', 'seedlark-core' ); ?></a></p>
	<?php
}
