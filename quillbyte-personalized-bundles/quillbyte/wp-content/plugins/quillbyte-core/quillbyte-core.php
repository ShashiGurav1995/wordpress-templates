<?php
/**
 * Plugin Name:       Quillbyte Core
 * Plugin URI:        https://example.com/quillbyte
 * Description:       Store features for the Quillbyte personalised bundles theme: bundle details and admin fields, occasion taxonomy, personalisation on product pages (name, date, message, style, gift wrap, proof), digital companions delivered now or on a chosen date, proof approval and production order statuses with emails, design-call booking, bundle comparison, review hub, order status lookup, branded order emails, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Quillbyte
 * License:           GPL-2.0-or-later
 * Text Domain:       quillbyte-core
 * WC requires at least: 8.0
 * WC tested up to:   9.8
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUILLBYTE_CORE_VERSION', '1.0.0' );
define( 'QUILLBYTE_CORE_FILE', __FILE__ );
define( 'QUILLBYTE_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'QUILLBYTE_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once QUILLBYTE_CORE_DIR . 'includes/helpers.php';
require_once QUILLBYTE_CORE_DIR . 'includes/taxonomy.php';
require_once QUILLBYTE_CORE_DIR . 'includes/product-fields.php';
require_once QUILLBYTE_CORE_DIR . 'includes/personalise.php';
require_once QUILLBYTE_CORE_DIR . 'includes/digital-delivery.php';
require_once QUILLBYTE_CORE_DIR . 'includes/order-status.php';
require_once QUILLBYTE_CORE_DIR . 'includes/bookings.php';
require_once QUILLBYTE_CORE_DIR . 'includes/compare.php';
require_once QUILLBYTE_CORE_DIR . 'includes/reviews.php';
require_once QUILLBYTE_CORE_DIR . 'includes/emails.php';
require_once QUILLBYTE_CORE_DIR . 'includes/newsletter.php';
require_once QUILLBYTE_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', QUILLBYTE_CORE_FILE, true );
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
		load_plugin_textdomain( 'quillbyte-core', false, dirname( plugin_basename( QUILLBYTE_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Minimal front-end styles (the Quillbyte theme styles everything; this keeps
 * shortcodes usable with other themes).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'quillbyte' !== get_template() ) {
			wp_enqueue_style( 'quillbyte-core', QUILLBYTE_CORE_URL . 'assets/core.css', array(), QUILLBYTE_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails once.
 */
function quillbyte_core_activate() {
	quillbyte_core_register_taxonomy();
	quillbyte_core_register_booking_cpt();
	quillbyte_core_register_subscriber_cpt();
	flush_rewrite_rules();
	if ( function_exists( 'quillbyte_core_brand_emails' ) ) {
		quillbyte_core_brand_emails();
	}
}
register_activation_hook( __FILE__, 'quillbyte_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'quillbyte_core_send_gift' );
		flush_rewrite_rules();
	}
);
