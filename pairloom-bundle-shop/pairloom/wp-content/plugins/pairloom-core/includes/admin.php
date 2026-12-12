<?php
/**
 * Pairloom admin menu: dashboard with health checks, one-click demo setup, sample review removal
 * and quick links. Bookings and Subscribers sit underneath it.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		$icon = 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><rect x="5" y="13" width="22" height="22" rx="5" fill="none" stroke="#a7aaad" stroke-width="4"/><circle cx="31" cy="24" r="11" fill="none" stroke="#a7aaad" stroke-width="4"/></svg>' ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		add_menu_page( __( 'Pairloom', 'pairloom-core' ), __( 'Pairloom', 'pairloom-core' ), 'manage_options', 'pairloom', 'pairloom_admin_page', $icon, 56 );
		add_submenu_page( 'pairloom', __( 'Pairloom dashboard', 'pairloom-core' ), __( 'Dashboard', 'pairloom-core' ), 'manage_options', 'pairloom', 'pairloom_admin_page', 0 );
	},
	9
);

/**
 * Health checks.
 *
 * @return array[] [ok, label, fix url]
 */
function pairloom_admin_checks() {
	$gateways = 0;
	if ( pairloom_has_wc() && WC()->payment_gateways() ) {
		foreach ( WC()->payment_gateways()->payment_gateways() as $g ) {
			if ( 'yes' === $g->enabled ) {
				++$gateways;
			}
		}
	}
	return array(
		array( pairloom_has_wc(), __( 'WooCommerce is active', 'pairloom-core' ), admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ),
		array( 'pairloom' === get_template(), __( 'Pairloom theme is active', 'pairloom-core' ), admin_url( 'themes.php' ) ),
		array( (bool) get_option( 'permalink_structure' ), __( 'Pretty permalinks are on', 'pairloom-core' ), admin_url( 'options-permalink.php' ) ),
		array( $gateways > 0, __( 'At least one payment method is enabled', 'pairloom-core' ), admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ),
		array( ! pairloom_sample_review_ids(), __( 'No sample reviews are live', 'pairloom-core' ), admin_url( 'admin.php?page=pairloom#samples' ) ),
		array( 'no' === get_option( 'woocommerce_coming_soon', 'no' ), __( 'Store is visible (not in "coming soon" mode)', 'pairloom-core' ), admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) ),
	);
}

/**
 * Page.
 */
function pairloom_admin_page() {
	$done    = get_option( 'pairloom_setup_done' );
	$samples = pairloom_sample_review_ids();
	$msg     = isset( $_GET['pl_msg'] ) ? sanitize_key( wp_unslash( $_GET['pl_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$notices = array(
		'setup'   => array( 'success', __( 'Done. Your demo store is ready: visit the site to have a look.', 'pairloom-core' ) ),
		'reviews' => array( 'success', __( 'Sample reviews removed.', 'pairloom-core' ) ),
		'nowc'    => array( 'error', __( 'Install and activate WooCommerce first, then run setup again.', 'pairloom-core' ) ),
	);
	?>
	<div class="wrap pl-admin">
		<h1><?php esc_html_e( 'Pairloom', 'pairloom-core' ); ?></h1>
		<?php if ( isset( $notices[ $msg ] ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notices[ $msg ][0] ); ?> is-dismissible"><p><?php echo esc_html( $notices[ $msg ][1] ); ?></p></div>
		<?php endif; ?>
		<style>.pl-admin .card{max-width:820px}.pl-admin .pl-checks li{margin:.3em 0}.pl-admin .pl-ok{color:#1e5b4a}.pl-admin .pl-bad{color:#b32d2e}.pl-admin code{font-size:12px}</style>

		<div class="card">
			<h2><?php esc_html_e( 'Store health', 'pairloom-core' ); ?></h2>
			<ul class="pl-checks">
				<?php foreach ( pairloom_admin_checks() as $c ) : ?>
					<li>
						<?php if ( $c[0] ) : ?>
							<span class="pl-ok dashicons dashicons-yes-alt" aria-hidden="true"></span> <?php echo esc_html( $c[1] ); ?>
						<?php else : ?>
							<span class="pl-bad dashicons dashicons-warning" aria-hidden="true"></span> <strong><?php echo esc_html( $c[1] ); ?>:</strong> <?php esc_html_e( 'no', 'pairloom-core' ); ?> &middot; <a href="<?php echo esc_url( $c[2] ); ?>"><?php esc_html_e( 'Fix', 'pairloom-core' ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'Create the demo store', 'pairloom-core' ); ?></h2>
			<p><?php esc_html_e( 'Creates 6 categories, 8 occasions, 6 recipient groups, 6 digital formats and 16 personalised Pairs with photos and sample digital files; the home, how it works, pricing, booking, reviews, compare, order status, FAQ, shipping, about and terms pages; 3 journal posts; menus; US and international shipping with free shipping over $75; bank transfer and pay-on-delivery payments; the FIRSTPAIR welcome coupon; branded emails; and optional sample reviews.', 'pairloom-core' ); ?></p>
			<p><?php esc_html_e( 'Safe to run again: items with the same slug or SKU are left alone.', 'pairloom-core' ); ?></p>
			<?php if ( $done ) : ?>
				<p><em>
					<?php
					/* translators: %s: date */
					echo esc_html( sprintf( __( 'Last run: %s', 'pairloom-core' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $done ) ) );
					?>
				</em></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="pairloom_setup">
				<?php wp_nonce_field( 'pairloom_setup' ); ?>
				<p><label><input type="checkbox" name="with_reviews" value="1" checked> <?php esc_html_e( 'Add sample reviews (for previewing the design only)', 'pairloom-core' ); ?></label></p>
				<?php submit_button( __( 'Run setup', 'pairloom-core' ), 'primary', 'submit', false ); ?>
			</form>
		</div>

		<div class="card" id="samples">
			<h2><?php esc_html_e( 'Remove sample reviews', 'pairloom-core' ); ?></h2>
			<p>
				<?php
				/* translators: %d: count */
				echo esc_html( sprintf( _n( '%d sample review is live.', '%d sample reviews are live.', count( $samples ), 'pairloom-core' ), count( $samples ) ) );
				?>
				<strong><?php esc_html_e( 'Remove them before launch: invented reviews mislead customers and break consumer-protection law in many countries.', 'pairloom-core' ); ?></strong>
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="pairloom_remove_samples">
				<?php wp_nonce_field( 'pairloom_remove_samples' ); ?>
				<?php submit_button( __( 'Remove sample reviews', 'pairloom-core' ), 'secondary', 'submit', false, $samples ? array() : array( 'disabled' => 'disabled' ) ); ?>
			</form>
		</div>

		<div class="card">
			<h2><?php esc_html_e( 'Running the shop', 'pairloom-core' ); ?></h2>
			<ul>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=product' ) ); ?>"><?php esc_html_e( 'Products', 'pairloom-core' ); ?></a> &middot; <?php esc_html_e( 'fill in the "Pair contents" tab for what is in the box, what is digital and what customers personalise.', 'pairloom-core' ); ?></li>
				<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-orders' ) ); ?>"><?php esc_html_e( 'Orders', 'pairloom-core' ); ?></a> &middot; <?php esc_html_e( 'Processing → Proof sent → In the studio → Shipped → Completed. Each step emails the customer.', 'pairloom-core' ); ?></li>
				<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=pl_booking' ) ); ?>"><?php esc_html_e( 'Bookings', 'pairloom-core' ); ?></a> &middot; <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=pl_subscriber' ) ); ?>"><?php esc_html_e( 'Subscribers', 'pairloom-core' ); ?></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=email' ) ); ?>"><?php esc_html_e( 'Email settings', 'pairloom-core' ); ?></a> &middot; <a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ); ?>"><?php esc_html_e( 'Payments', 'pairloom-core' ); ?></a> &middot; <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Customise the theme', 'pairloom-core' ); ?></a></li>
			</ul>
			<p><?php esc_html_e( 'Shortcodes:', 'pairloom-core' ); ?> <code>[pairloom_order_status]</code> <code>[pairloom_booking]</code> <code>[pairloom_compare]</code> <code>[pairloom_reviews]</code> <code>[pairloom_faq]</code> <code>[pairloom_newsletter]</code></p>
		</div>
	</div>
	<?php
}

/**
 * Nudge towards setup and sample-review removal.
 */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! current_user_can( 'manage_options' ) || ( $screen && 'toplevel_page_pairloom' === $screen->id ) ) {
			return;
		}
		$url = admin_url( 'admin.php?page=pairloom' );
		if ( ! get_option( 'pairloom_setup_done' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Pairloom Core is active.', 'pairloom-core' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Run the one-click demo setup', 'pairloom-core' ) . '</a></p></div>';
		} elseif ( pairloom_sample_review_ids() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Your store still shows Pairloom sample reviews.', 'pairloom-core' ) . ' <a href="' . esc_url( $url . '#samples' ) . '">' . esc_html__( 'Remove them before launch', 'pairloom-core' ) . '</a></p></div>';
		}
	}
);
