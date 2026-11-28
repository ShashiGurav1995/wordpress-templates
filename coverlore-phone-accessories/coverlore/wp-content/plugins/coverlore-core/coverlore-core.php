<?php
/**
 * Plugin Name:       Coverlore Core
 * Plugin URI:        https://example.com/coverlore
 * Description:       Store features for the Coverlore phone-case theme: case specs & admin fields, phone-model taxonomy, phone-model and personalisation options, Case Studio design-session booking, case comparison, review hub, order tracking with a "Shipped" status and email, branded order emails, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Coverlore Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       coverlore-core
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package CoverloreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COVERLORE_CORE_VERSION', '1.0.0' );
define( 'COVERLORE_CORE_FILE', __FILE__ );
define( 'COVERLORE_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'COVERLORE_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once COVERLORE_CORE_DIR . 'includes/helpers.php';
require_once COVERLORE_CORE_DIR . 'includes/taxonomy.php';
require_once COVERLORE_CORE_DIR . 'includes/product-fields.php';
require_once COVERLORE_CORE_DIR . 'includes/case-options.php';
require_once COVERLORE_CORE_DIR . 'includes/bookings.php';
require_once COVERLORE_CORE_DIR . 'includes/compare.php';
require_once COVERLORE_CORE_DIR . 'includes/reviews.php';
require_once COVERLORE_CORE_DIR . 'includes/order-tracking.php';
require_once COVERLORE_CORE_DIR . 'includes/emails.php';
require_once COVERLORE_CORE_DIR . 'includes/newsletter.php';
require_once COVERLORE_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', COVERLORE_CORE_FILE, true );
		}
	}
);

/**
 * Once an order qualifies for free shipping, drop the paid rates so the customer is not
 * charged by default (WooCommerce pre-selects the first rate). Pickup stays available.
 */
add_filter(
	'woocommerce_package_rates',
	function ( $rates ) {
		$has_free = false;
		foreach ( $rates as $rate ) {
			if ( 'free_shipping' === $rate->get_method_id() ) {
				$has_free = true;
				break;
			}
		}
		if ( ! $has_free ) {
			return $rates;
		}
		return array_filter(
			$rates,
			function ( $rate ) {
				return in_array( $rate->get_method_id(), array( 'free_shipping', 'local_pickup', 'pickup_location' ), true );
			}
		);
	},
	100
);

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'coverlore-core', false, dirname( plugin_basename( COVERLORE_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Minimal front-end styles (the Coverlore theme styles everything; this keeps
 * shortcodes usable with other themes).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'coverlore' !== get_template() ) {
			wp_enqueue_style( 'coverlore-core', COVERLORE_CORE_URL . 'assets/core.css', array(), COVERLORE_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails once.
 */
function coverlore_core_activate() {
	coverlore_core_register_taxonomy();
	coverlore_core_register_booking_cpt();
	coverlore_core_register_subscriber_cpt();
	flush_rewrite_rules();
	coverlore_core_brand_emails();
}
register_activation_hook( __FILE__, 'coverlore_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
