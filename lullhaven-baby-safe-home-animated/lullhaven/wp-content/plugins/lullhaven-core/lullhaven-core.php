<?php
/**
 * Plugin Name:       Lullhaven Core
 * Plugin URI:        https://example.com/lullhaven
 * Description:       Store features for the Lullhaven baby-safe home theme: safety passport fields, safety-standard filters, product comparison, safety-consult booking, shipped order status + email, parent reviews, SEO schema and a one-click demo store.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Lullhaven
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lullhaven-core
 * WC requires at least: 8.0
 * WC tested up to:   10.3
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

define( 'LHC_VERSION', '1.0.0' );
define( 'LHC_FILE', __FILE__ );
define( 'LHC_DIR', plugin_dir_path( __FILE__ ) );
define( 'LHC_URL', plugin_dir_url( __FILE__ ) );

require_once LHC_DIR . 'includes/helpers.php';
require_once LHC_DIR . 'includes/db.php';
require_once LHC_DIR . 'includes/taxonomies.php';
require_once LHC_DIR . 'includes/product-safety.php';
require_once LHC_DIR . 'includes/filters.php';
require_once LHC_DIR . 'includes/compare.php';
require_once LHC_DIR . 'includes/reviews.php';
require_once LHC_DIR . 'includes/booking.php';
require_once LHC_DIR . 'includes/newsletter.php';
require_once LHC_DIR . 'includes/order-status.php';
require_once LHC_DIR . 'includes/emails.php';
require_once LHC_DIR . 'includes/content-shortcodes.php';
require_once LHC_DIR . 'includes/seo.php';
require_once LHC_DIR . 'includes/contact.php';
require_once LHC_DIR . 'includes/store-setup.php';
if ( is_admin() ) {
	require_once LHC_DIR . 'includes/admin-data.php';
}
require_once LHC_DIR . 'includes/admin.php';
require_once LHC_DIR . 'includes/demo-content.php';

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage and cart/checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', LHC_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', LHC_FILE, true );
		}
	}
);

/**
 * Activation: register taxonomies/post types first so rewrite rules include them.
 */
function lhc_activate() {
	lhc_register_taxonomies();
	lhc_db_install();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'lhc_activate' );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'lullhaven-core', false, dirname( plugin_basename( LHC_FILE ) ) . '/languages' );
	}
);

/**
 * Notice when WooCommerce is missing.
 */
add_action(
	'admin_notices',
	function () {
		if ( class_exists( 'WooCommerce' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Lullhaven Core needs WooCommerce for the catalogue, cart, checkout, payments, order emails and reviews. Please install and activate WooCommerce.', 'lullhaven-core' ) . '</p></div>';
	}
);

/**
 * Front-end assets for plugin components (styled further by the theme).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'lullhaven-core', LHC_URL . 'assets/core.css', array(), LHC_VERSION );
	}
);
