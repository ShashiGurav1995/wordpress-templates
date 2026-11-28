<?php
/**
 * Plugin Name:       Brimloop Core
 * Plugin URI:        https://example.com/brimloop
 * Description:       Store features for the Brimloop refill theme: refill specs & admin fields, scent taxonomy, low-waste home consultation booking, refill comparison, review hub, order tracking with a "Shipped" status and email, branded order emails, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Brimloop Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       brimloop-core
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BRIMLOOP_CORE_VERSION', '1.0.0' );
define( 'BRIMLOOP_CORE_FILE', __FILE__ );
define( 'BRIMLOOP_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BRIMLOOP_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BRIMLOOP_CORE_DIR . 'includes/helpers.php';
require_once BRIMLOOP_CORE_DIR . 'includes/taxonomy.php';
require_once BRIMLOOP_CORE_DIR . 'includes/product-fields.php';
require_once BRIMLOOP_CORE_DIR . 'includes/bookings.php';
require_once BRIMLOOP_CORE_DIR . 'includes/compare.php';
require_once BRIMLOOP_CORE_DIR . 'includes/reviews.php';
require_once BRIMLOOP_CORE_DIR . 'includes/order-tracking.php';
require_once BRIMLOOP_CORE_DIR . 'includes/emails.php';
require_once BRIMLOOP_CORE_DIR . 'includes/newsletter.php';
require_once BRIMLOOP_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', BRIMLOOP_CORE_FILE, true );
		}
	}
);

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'brimloop-core', false, dirname( plugin_basename( BRIMLOOP_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Minimal front-end styles (the Brimloop theme styles everything; this keeps
 * shortcodes usable with other themes).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'brimloop' !== get_template() ) {
			wp_enqueue_style( 'brimloop-core', BRIMLOOP_CORE_URL . 'assets/core.css', array(), BRIMLOOP_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails once.
 */
function brimloop_core_activate() {
	brimloop_core_register_taxonomy();
	brimloop_core_register_booking_cpt();
	brimloop_core_register_subscriber_cpt();
	flush_rewrite_rules();
	brimloop_core_brand_emails();
}
register_activation_hook( __FILE__, 'brimloop_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
