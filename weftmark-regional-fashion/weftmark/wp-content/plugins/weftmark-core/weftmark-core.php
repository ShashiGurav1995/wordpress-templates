<?php
/**
 * Plugin Name:       Weftmark Core
 * Plugin URI:        https://example.com/weftmark
 * Description:       Store features for the Weftmark curated regional fashion theme: Region, Maker, Craft and Colour catalogue data, garment fields (fabric, craft, fit, hand-work days, maker's share, care, size guide), catalogue filters incl. size, a transparent "where your money goes" price breakdown, wardrobe savings, hem tailoring and gift wrap, Home Try-On and studio styling bookings, Weftmark Circle membership, a fit-aware review wall, product comparison, a "Shipped" order status with tracking and progress, branded order emails, SEO meta/schema, newsletter and contact-message tables with admin screens, a store-setup step and a one-click demo store.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * Author:            Weftmark Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       weftmark-core
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WEFTMARK_CORE_VERSION', '1.0.0' );
define( 'WEFTMARK_CORE_FILE', __FILE__ );
define( 'WEFTMARK_CORE_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce HPOS and Cart/Checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WEFTMARK_CORE_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', WEFTMARK_CORE_FILE, true );
		}
	}
);

require WEFTMARK_CORE_DIR . 'includes/helpers.php';
require WEFTMARK_CORE_DIR . 'includes/db.php';
require WEFTMARK_CORE_DIR . 'includes/catalog.php';
require WEFTMARK_CORE_DIR . 'includes/filters.php';
require WEFTMARK_CORE_DIR . 'includes/cart-rules.php';
require WEFTMARK_CORE_DIR . 'includes/booking.php';
require WEFTMARK_CORE_DIR . 'includes/reviews.php';
require WEFTMARK_CORE_DIR . 'includes/compare.php';
require WEFTMARK_CORE_DIR . 'includes/plans.php';
require WEFTMARK_CORE_DIR . 'includes/order-status.php';
require WEFTMARK_CORE_DIR . 'includes/emails.php';
require WEFTMARK_CORE_DIR . 'includes/seo.php';
require WEFTMARK_CORE_DIR . 'includes/newsletter.php';
require WEFTMARK_CORE_DIR . 'includes/contact.php';
require WEFTMARK_CORE_DIR . 'includes/store-setup.php';
if ( is_admin() ) {
	require WEFTMARK_CORE_DIR . 'includes/demo-content.php';
	require WEFTMARK_CORE_DIR . 'includes/admin.php';
	require WEFTMARK_CORE_DIR . 'includes/admin-data.php';
}

/**
 * Activation: tables and content types, then flush permalinks.
 */
function weftmark_core_activate() {
	weftmark_core_db_install();
	weftmark_core_register_taxonomies();
	weftmark_core_register_booking_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'weftmark_core_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
