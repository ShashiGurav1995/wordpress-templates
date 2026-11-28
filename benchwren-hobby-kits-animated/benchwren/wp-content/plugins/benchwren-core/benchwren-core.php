<?php
/**
 * Plugin Name:       Benchwren Core
 * Plugin URI:        https://example.com/benchwren
 * Description:       Store features for the Benchwren hobby-kit theme: kit specs & admin fields, skill-level taxonomy, build-along session booking, kit comparison, review hub, order tracking with a "Shipped" status and email, branded order emails, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Benchwren Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       benchwren-core
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BENCHWREN_CORE_VERSION', '1.0.0' );
define( 'BENCHWREN_CORE_FILE', __FILE__ );
define( 'BENCHWREN_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BENCHWREN_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BENCHWREN_CORE_DIR . 'includes/helpers.php';
require_once BENCHWREN_CORE_DIR . 'includes/taxonomy.php';
require_once BENCHWREN_CORE_DIR . 'includes/product-fields.php';
require_once BENCHWREN_CORE_DIR . 'includes/bookings.php';
require_once BENCHWREN_CORE_DIR . 'includes/compare.php';
require_once BENCHWREN_CORE_DIR . 'includes/reviews.php';
require_once BENCHWREN_CORE_DIR . 'includes/order-tracking.php';
require_once BENCHWREN_CORE_DIR . 'includes/emails.php';
require_once BENCHWREN_CORE_DIR . 'includes/newsletter.php';
require_once BENCHWREN_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', BENCHWREN_CORE_FILE, true );
		}
	}
);

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'benchwren-core', false, dirname( plugin_basename( BENCHWREN_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Minimal front-end styles (the Benchwren theme styles everything; this keeps
 * shortcodes usable with other themes).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'benchwren' !== get_template() ) {
			wp_enqueue_style( 'benchwren-core', BENCHWREN_CORE_URL . 'assets/core.css', array(), BENCHWREN_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails once.
 */
function benchwren_core_activate() {
	benchwren_core_register_taxonomy();
	benchwren_core_register_booking_cpt();
	benchwren_core_register_subscriber_cpt();
	flush_rewrite_rules();
	benchwren_core_brand_emails();
}
register_activation_hook( __FILE__, 'benchwren_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
