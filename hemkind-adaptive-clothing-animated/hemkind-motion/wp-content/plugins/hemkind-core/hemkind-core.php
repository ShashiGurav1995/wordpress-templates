<?php
/**
 * Plugin Name:       Hemkind Core
 * Plugin URI:        https://example.com/hemkind
 * Description:       Store features for the Hemkind adaptive clothing theme: shop-by-need and adaptive-feature taxonomies, adaptive product details, reviewer role and dressing-ease review fields, fit-consultation bookings, a "Shipped" order status with tracking emails, branded order emails, newsletter sign-ups and a one-click starter catalogue.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Hemkind Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       hemkind-core
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HEMKIND_CORE_VERSION', '1.1.0' );
define( 'HEMKIND_CORE_FILE', __FILE__ );
define( 'HEMKIND_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'HEMKIND_CORE_URL', plugin_dir_url( __FILE__ ) );

require HEMKIND_CORE_DIR . 'includes/db.php';
require HEMKIND_CORE_DIR . 'includes/taxonomies.php';
require HEMKIND_CORE_DIR . 'includes/booking.php';
require HEMKIND_CORE_DIR . 'includes/newsletter.php';
require HEMKIND_CORE_DIR . 'includes/contact.php';

/**
 * Load WooCommerce-dependent modules.
 */
function hemkind_core_load() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action(
			'admin_notices',
			function () {
				echo '<div class="notice notice-warning"><p>' . esc_html__( 'Hemkind Core needs WooCommerce to be installed and active.', 'hemkind-core' ) . '</p></div>';
			}
		);
		return;
	}
	require HEMKIND_CORE_DIR . 'includes/product-fields.php';
	require HEMKIND_CORE_DIR . 'includes/admin.php';
	require HEMKIND_CORE_DIR . 'includes/reviews.php';
	require HEMKIND_CORE_DIR . 'includes/orders.php';
	require HEMKIND_CORE_DIR . 'includes/emails.php';
	require HEMKIND_CORE_DIR . 'includes/setup.php';
	require HEMKIND_CORE_DIR . 'includes/store-setup.php';
	require HEMKIND_CORE_DIR . 'includes/circle.php';
	require HEMKIND_CORE_DIR . 'includes/account.php';
	require HEMKIND_CORE_DIR . 'includes/data-admin.php';
}
add_action( 'plugins_loaded', 'hemkind_core_load', 20 );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage and cart/checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

/**
 * Activation: register taxonomies/post types, then flush rewrites so archive URLs work immediately.
 */
function hemkind_core_activate() {
	hemkind_core_db_install();
	hemkind_core_register_taxonomies();
	hemkind_core_register_booking_type();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'hemkind_core_activate' );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/**
 * Settings link on the Plugins screen.
 */
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'tools.php?page=hemkind-setup' ) ) . '">' . esc_html__( 'Setup', 'hemkind-core' ) . '</a>' );
		return $links;
	}
);
