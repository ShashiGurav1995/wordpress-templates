<?php
/**
 * Plugin Name:       Crumbwright Core
 * Plugin URI:        https://example.com/crumbwright
 * Description:       Store features for the Crumbwright specialty baking pantry theme: dietary & bake-type catalogue data, baker product fields (origin, key spec, unit price, storage, allergens, heat-sensitive), catalogue filters, bulk "baker's dozen" pricing and summer cold-pack fees, class & consult booking with seat capacity, Pantry Box plans, a verified-review wall, product comparison, a "Shipped" order status with tracking and progress, branded order emails, SEO meta/schema, newsletter and contact-message tables with admin screens, a store-setup step and a one-click demo store.
 * Version:           1.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * Author:            Crumbwright Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       crumbwright-core
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRUMBWRIGHT_CORE_VERSION', '1.1.0' );
define( 'CRUMBWRIGHT_CORE_FILE', __FILE__ );
define( 'CRUMBWRIGHT_CORE_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce HPOS and Cart/Checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', CRUMBWRIGHT_CORE_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', CRUMBWRIGHT_CORE_FILE, true );
		}
	}
);

require CRUMBWRIGHT_CORE_DIR . 'includes/helpers.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/db.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/catalog.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/filters.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/cart-rules.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/booking.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/reviews.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/compare.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/plans.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/order-status.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/emails.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/seo.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/newsletter.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/contact.php';
require CRUMBWRIGHT_CORE_DIR . 'includes/store-setup.php';
if ( is_admin() ) {
	require CRUMBWRIGHT_CORE_DIR . 'includes/demo-content.php';
	require CRUMBWRIGHT_CORE_DIR . 'includes/admin.php';
	require CRUMBWRIGHT_CORE_DIR . 'includes/admin-data.php';
}

/**
 * Activation: register content types, then flush permalinks.
 */
function crumbwright_core_activate() {
	crumbwright_core_db_install();
	crumbwright_core_register_taxonomies();
	crumbwright_core_register_booking_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'crumbwright_core_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
