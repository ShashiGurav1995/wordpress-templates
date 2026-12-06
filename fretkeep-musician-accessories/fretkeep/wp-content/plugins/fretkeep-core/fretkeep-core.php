<?php
/**
 * Plugin Name:       Fretkeep Core
 * Plugin URI:        https://example.com/fretkeep
 * Description:       Store features for the Fretkeep musician-accessories theme: gear specs and admin fields, instrument taxonomy, gauge/size choices and engraving on product pages, the Restring Club (reorder reminders at a club price), Setup Bench booking, gear comparison, review hub, order tracking with a "Shipped" status and email, branded order emails, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Fretkeep
 * License:           GPL-2.0-or-later
 * Text Domain:       fretkeep-core
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FRETKEEP_CORE_VERSION', '1.0.0' );
define( 'FRETKEEP_CORE_FILE', __FILE__ );
define( 'FRETKEEP_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'FRETKEEP_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once FRETKEEP_CORE_DIR . 'includes/helpers.php';
require_once FRETKEEP_CORE_DIR . 'includes/taxonomy.php';
require_once FRETKEEP_CORE_DIR . 'includes/product-fields.php';
require_once FRETKEEP_CORE_DIR . 'includes/gear-options.php';
require_once FRETKEEP_CORE_DIR . 'includes/restring-club.php';
require_once FRETKEEP_CORE_DIR . 'includes/bookings.php';
require_once FRETKEEP_CORE_DIR . 'includes/compare.php';
require_once FRETKEEP_CORE_DIR . 'includes/reviews.php';
require_once FRETKEEP_CORE_DIR . 'includes/order-tracking.php';
require_once FRETKEEP_CORE_DIR . 'includes/emails.php';
require_once FRETKEEP_CORE_DIR . 'includes/newsletter.php';
require_once FRETKEEP_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', FRETKEEP_CORE_FILE, true );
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
		load_plugin_textdomain( 'fretkeep-core', false, dirname( plugin_basename( FRETKEEP_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Minimal front-end styles (the Fretkeep theme styles everything; this keeps
 * shortcodes usable with other themes).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'fretkeep' !== get_template() ) {
			wp_enqueue_style( 'fretkeep-core', FRETKEEP_CORE_URL . 'assets/core.css', array(), FRETKEEP_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails once.
 */
function fretkeep_core_activate() {
	fretkeep_core_register_taxonomy();
	fretkeep_core_register_booking_cpt();
	fretkeep_core_register_subscriber_cpt();
	flush_rewrite_rules();
	fretkeep_core_brand_emails();
}
register_activation_hook( __FILE__, 'fretkeep_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);
