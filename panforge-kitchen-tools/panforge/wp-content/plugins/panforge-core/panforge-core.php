<?php
/**
 * Plugin Name:       Panforge Core
 * Plugin URI:        https://example.com/panforge
 * Description:       Store features for the Panforge specialty kitchen tools theme: material & maker catalogue data, tool product fields (key spec, made in, size, weight, care, heat & oven, warranty, induction, sharp edge, engraving), catalogue filters, build-a-kit savings and engraving fees, sharpening & class booking with seat capacity, Keep Sharp sharpening plans, a verified-review wall, product comparison, a "Shipped" order status with tracking and progress, branded order emails, SEO meta/schema, newsletter and contact-message tables with admin screens, a store-setup step and a one-click demo store.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * Author:            Panforge Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       panforge-core
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PANFORGE_CORE_VERSION', '1.0.0' );
define( 'PANFORGE_CORE_FILE', __FILE__ );
define( 'PANFORGE_CORE_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce HPOS and Cart/Checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', PANFORGE_CORE_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', PANFORGE_CORE_FILE, true );
		}
	}
);

require PANFORGE_CORE_DIR . 'includes/helpers.php';
require PANFORGE_CORE_DIR . 'includes/db.php';
require PANFORGE_CORE_DIR . 'includes/catalog.php';
require PANFORGE_CORE_DIR . 'includes/filters.php';
require PANFORGE_CORE_DIR . 'includes/cart-rules.php';
require PANFORGE_CORE_DIR . 'includes/booking.php';
require PANFORGE_CORE_DIR . 'includes/reviews.php';
require PANFORGE_CORE_DIR . 'includes/compare.php';
require PANFORGE_CORE_DIR . 'includes/plans.php';
require PANFORGE_CORE_DIR . 'includes/order-status.php';
require PANFORGE_CORE_DIR . 'includes/emails.php';
require PANFORGE_CORE_DIR . 'includes/seo.php';
require PANFORGE_CORE_DIR . 'includes/newsletter.php';
require PANFORGE_CORE_DIR . 'includes/contact.php';
require PANFORGE_CORE_DIR . 'includes/store-setup.php';
if ( is_admin() ) {
	require PANFORGE_CORE_DIR . 'includes/demo-content.php';
	require PANFORGE_CORE_DIR . 'includes/admin.php';
	require PANFORGE_CORE_DIR . 'includes/admin-data.php';
}

/**
 * Activation: register content types, then flush permalinks.
 */
function panforge_core_activate() {
	panforge_core_db_install();
	panforge_core_register_taxonomies();
	panforge_core_register_booking_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'panforge_core_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
