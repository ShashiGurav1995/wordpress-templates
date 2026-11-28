<?php
/**
 * Plugin Name:       Seedlark Core
 * Plugin URI:        https://example.com/seedlark
 * Description:       Store features for the Seedlark organic garden supply theme: certification & garden-type catalogue data, product admin fields, catalogue filters, garden-consult booking, plans & pricing, verified-review wall, product comparison, a "Shipped" order status with tracking and progress, branded order emails, SEO meta/schema, newsletter capture and a one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * Author:            Seedlark Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       seedlark-core
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SEEDLARK_CORE_VERSION', '1.0.0' );
define( 'SEEDLARK_CORE_FILE', __FILE__ );
define( 'SEEDLARK_CORE_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce HPOS and Cart/Checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', SEEDLARK_CORE_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', SEEDLARK_CORE_FILE, true );
		}
	}
);

require SEEDLARK_CORE_DIR . 'includes/helpers.php';
require SEEDLARK_CORE_DIR . 'includes/catalog.php';
require SEEDLARK_CORE_DIR . 'includes/filters.php';
require SEEDLARK_CORE_DIR . 'includes/booking.php';
require SEEDLARK_CORE_DIR . 'includes/reviews.php';
require SEEDLARK_CORE_DIR . 'includes/compare.php';
require SEEDLARK_CORE_DIR . 'includes/plans.php';
require SEEDLARK_CORE_DIR . 'includes/order-status.php';
require SEEDLARK_CORE_DIR . 'includes/emails.php';
require SEEDLARK_CORE_DIR . 'includes/seo.php';
require SEEDLARK_CORE_DIR . 'includes/newsletter.php';
if ( is_admin() ) {
	require SEEDLARK_CORE_DIR . 'includes/demo-content.php';
	require SEEDLARK_CORE_DIR . 'includes/admin.php';
}

/**
 * Activation: register content types then flush permalinks.
 */
function seedlark_core_activate() {
	seedlark_core_register_taxonomies();
	seedlark_core_register_booking_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'seedlark_core_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
