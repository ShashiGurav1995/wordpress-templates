<?php
/**
 * Admin: the Sayhold menu (dashboard with setup and checks, settings), and links from the plugins list.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'Sayhold', 'sayhold-core' ), __( 'Sayhold', 'sayhold-core' ), 'manage_woocommerce', 'sayhold', 'sayhold_admin_page', 'dashicons-format-audio', 56 );
		add_submenu_page( 'sayhold', __( 'Sayhold dashboard', 'sayhold-core' ), __( 'Dashboard', 'sayhold-core' ), 'manage_woocommerce', 'sayhold', 'sayhold_admin_page' );
		add_submenu_page( 'sayhold', __( 'Sayhold settings', 'sayhold-core' ), __( 'Settings', 'sayhold-core' ), 'manage_woocommerce', 'sayhold-settings', 'sayhold_settings_page' );
	},
	9
);

add_filter(
	'plugin_action_links_' . plugin_basename( SAYHOLD_CORE_FILE ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=sayhold' ) ) . '">' . esc_html__( 'Setup', 'sayhold-core' ) . '</a>' );
		return $links;
	}
);

/**
 * Health checks for the dashboard.
 *
 * @return array[] Each: label, ok, fix.
 */
function sayhold_admin_checks() {
	return array(
		array( __( 'WooCommerce is active', 'sayhold-core' ), sayhold_has_wc(), __( 'Activate WooCommerce under Plugins.', 'sayhold-core' ) ),
		array( __( 'Sayhold theme is active', 'sayhold-core' ), 'sayhold' === get_template(), __( 'Activate it under Appearance → Themes.', 'sayhold-core' ) ),
		array( __( 'Pretty permalinks', 'sayhold-core' ), (bool) get_option( 'permalink_structure' ), __( 'Setup switches them to /%postname%/.', 'sayhold-core' ) ),
		array( __( 'Demo store set up', 'sayhold-core' ), (bool) get_option( 'sayhold_setup_done' ), __( 'Click "Run setup" below.', 'sayhold-core' ) ),
		array( __( 'A payment method is on', 'sayhold-core' ), sayhold_has_wc() && WC()->payment_gateways() && count( WC()->payment_gateways()->get_available_payment_gateways() ) > 0, __( 'Setup turns on bank transfer and pay on delivery. Add a card gateway before launch.', 'sayhold-core' ) ),
	);
}

/**
 * Dashboard page.
 */
function sayhold_admin_page() {
	$msg = isset( $_GET['sh_msg'] ) ? sanitize_key( wp_unslash( $_GET['sh_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$msgs = array(
		'setup'   => __( 'Setup finished. Visit the site to see the store.', 'sayhold-core' ),
		'samples' => __( 'Sample reviews, orders, Say pages and sessions were removed.', 'sayhold-core' ),
		'nowc'    => __( 'Activate WooCommerce first.', 'sayhold-core' ),
	);
	$rating = sayhold_store_rating();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sayhold', 'sayhold-core' ); ?></h1>
		<?php if ( $msg && isset( $msgs[ $msg ] ) ) : ?>
			<div class="notice <?php echo 'nowc' === $msg ? 'notice-error' : 'notice-success'; ?> is-dismissible"><p><?php echo esc_html( $msgs[ $msg ] ); ?></p></div>
		<?php endif; ?>
		<p style="max-width:720px"><?php esc_html_e( 'Personalised digital-physical bundles: every sale is a piece the studio makes and ships, plus a Say page its tap tag opens. Use this screen to set up the demo store and check what is missing before launch.', 'sayhold-core' ); ?></p>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;max-width:1100px">
			<div class="card" style="max-width:none">
				<h2><?php esc_html_e( 'Checks', 'sayhold-core' ); ?></h2>
				<ul>
					<?php foreach ( sayhold_admin_checks() as $c ) : ?>
						<li style="margin:6px 0"><span class="dashicons <?php echo $c[1] ? 'dashicons-yes-alt' : 'dashicons-warning'; ?>" style="color:<?php echo $c[1] ? '#2e7d32' : '#b4462a'; ?>"></span> <?php echo esc_html( $c[0] ); ?><?php echo $c[1] ? '' : ' — <em>' . esc_html( $c[2] ) . '</em>'; ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="card" style="max-width:none">
				<h2><?php esc_html_e( 'Demo store setup', 'sayhold-core' ); ?></h2>
				<p><?php esc_html_e( 'Creates categories, occasions, Say formats, 17 products with photos, all pages (home, shop, pricing, booking, reviews, compare, order status, proof, journal), menus, shipping, payments and a first-order coupon. Running it again skips anything that already exists.', 'sayhold-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'sayhold_setup' ); ?>
					<input type="hidden" name="action" value="sayhold_setup">
					<p><label><input type="checkbox" name="with_samples" value="1" checked> <?php esc_html_e( 'Add sample reviews, orders (in every status) and Say pages so the design can be previewed', 'sayhold-core' ); ?></label></p>
					<p><button class="button button-primary button-hero"><?php esc_html_e( 'Run setup', 'sayhold-core' ); ?></button></p>
				</form>
			</div>

			<div class="card" style="max-width:none">
				<h2><?php esc_html_e( 'Before launch', 'sayhold-core' ); ?></h2>
				<p>
					<?php
					/* translators: 1: reviews, 2: average. */
					echo esc_html( sprintf( __( 'The store shows %1$d reviews averaging %2$s.', 'sayhold-core' ), $rating['count'], number_format_i18n( $rating['average'], 1 ) ) );
					?>
				</p>
				<p><?php esc_html_e( 'Sample reviews and orders are only for previewing. Publishing invented reviews misleads customers and is illegal in many countries. Remove them before you open the store.', 'sayhold-core' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all sample reviews, orders, Say pages and sessions?', 'sayhold-core' ) ); ?>');">
					<?php wp_nonce_field( 'sayhold_remove_samples' ); ?>
					<input type="hidden" name="action" value="sayhold_remove_samples">
					<p><button class="button"><?php esc_html_e( 'Remove sample data', 'sayhold-core' ); ?></button></p>
				</form>
				<p><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ); ?>"><?php esc_html_e( 'Payments', 'sayhold-core' ); ?></a> · <a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings&tab=email' ) ); ?>"><?php esc_html_e( 'Emails', 'sayhold-core' ); ?></a> · <a href="<?php echo esc_url( admin_url( 'admin.php?page=sayhold-settings' ) ); ?>"><?php esc_html_e( 'Sayhold settings', 'sayhold-core' ); ?></a></p>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Settings fields.
 *
 * @return array key => [ label, type, help ]
 */
function sayhold_settings_fields() {
	return array(
		'wrap_price'        => array( __( 'Gift wrap price', 'sayhold-core' ), 'number', '' ),
		'rush_price'        => array( __( 'Rush making price', 'sayhold-core' ), 'number', '' ),
		'rush_days'         => array( __( 'Rush saves (business days)', 'sayhold-core' ), 'number', '' ),
		'session_price'     => array( __( 'Video recording session price', 'sayhold-core' ), 'number', '' ),
		'session_free_over' => array( __( 'Session free on pieces from', 'sayhold-core' ), 'number', __( 'Unit price at which the recording session add-on is free. 0 turns this off.', 'sayhold-core' ) ),
		'free_ship_over'    => array( __( 'Free shipping from (for the progress bar)', 'sayhold-core' ), 'number', __( 'Match the minimum on your free shipping method.', 'sayhold-core' ) ),
		'volume_tiers'      => array( __( 'Team & wedding pricing', 'sayhold-core' ), 'textarea', __( 'One tier per line as "minimum pieces | percent off", for example "10 | 10".', 'sayhold-core' ) ),
		'studio_email'      => array( __( 'Studio email', 'sayhold-core' ), 'email', __( 'Gets proof responses and session bookings.', 'sayhold-core' ) ),
		'booking_days'      => array( __( 'Sessions bookable ahead (days)', 'sayhold-core' ), 'number', '' ),
		'booking_open'      => array( __( 'Sessions from (HH:MM)', 'sayhold-core' ), 'text', '' ),
		'booking_close'     => array( __( 'Sessions until (HH:MM)', 'sayhold-core' ), 'text', '' ),
		'booking_weekdays'  => array( __( 'Session days', 'sayhold-core' ), 'text', __( 'ISO weekday numbers, comma separated (1 = Monday, 7 = Sunday).', 'sayhold-core' ) ),
		'review_hold_links' => array( __( 'Hold reviews that contain links', 'sayhold-core' ), 'checkbox', '' ),
	);
}

/**
 * Settings page.
 */
function sayhold_settings_page() {
	if ( isset( $_POST['sayhold_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sayhold_settings_nonce'] ) ), 'sayhold_settings' ) && current_user_can( 'manage_woocommerce' ) ) {
		$save = array();
		foreach ( sayhold_settings_fields() as $key => $f ) {
			$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			switch ( $f[1] ) {
				case 'number':
					$save[ $key ] = (string) max( 0, (float) $raw );
					break;
				case 'email':
					$save[ $key ] = sanitize_email( $raw );
					break;
				case 'textarea':
					$save[ $key ] = sanitize_textarea_field( $raw );
					break;
				case 'checkbox':
					$save[ $key ] = $raw ? 1 : '0';
					break;
				default:
					$save[ $key ] = sanitize_text_field( $raw );
			}
		}
		update_option( 'sayhold_settings', $save );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'sayhold-core' ) . '</p></div>';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sayhold settings', 'sayhold-core' ); ?></h1>
		<form method="post">
			<?php wp_nonce_field( 'sayhold_settings', 'sayhold_settings_nonce' ); ?>
			<table class="form-table" role="presentation"><tbody>
				<?php foreach ( sayhold_settings_fields() as $key => $f ) : ?>
					<tr>
						<th scope="row"><label for="sh-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
						<td>
							<?php
							$val = sayhold_setting( $key );
							if ( 'textarea' === $f[1] ) {
								echo '<textarea id="sh-' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="3" class="regular-text">' . esc_textarea( $val ) . '</textarea>';
							} elseif ( 'checkbox' === $f[1] ) {
								echo '<input id="sh-' . esc_attr( $key ) . '" type="checkbox" name="' . esc_attr( $key ) . '" value="1" ' . checked( (bool) (int) $val, true, false ) . '>';
							} else {
								echo '<input id="sh-' . esc_attr( $key ) . '" type="' . esc_attr( 'number' === $f[1] ? 'number' : ( 'email' === $f[1] ? 'email' : 'text' ) ) . '" step="any" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" class="regular-text">';
							}
							if ( $f[2] ) {
								echo '<p class="description">' . esc_html( $f[2] ) . '</p>';
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody></table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
