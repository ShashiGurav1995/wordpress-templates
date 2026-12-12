<?php
/**
 * Plugin Name:       Pairloom Core
 * Plugin URI:        https://pairloom.example/
 * Description:       Store features for the Pairloom theme, a shop for personalised digital-physical gift bundles ("Pairs"). Adds bundle fields in the product editor, occasion / recipient / digital-format filters, a personaliser on product pages (name, date, message, style, gift wrap, rush), digital halves sent now or scheduled to the recipient, proof approval and studio order statuses with branded emails, order status lookup, design-call booking, bundle comparison, a reviews hub, team volume discounts, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Pairloom
 * License:           GPL-2.0-or-later
 * Text Domain:       pairloom-core
 * WC requires at least: 8.0
 * WC tested up to:   11.3
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PAIRLOOM_CORE_VERSION', '1.0.0' );
define( 'PAIRLOOM_CORE_FILE', __FILE__ );
define( 'PAIRLOOM_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'PAIRLOOM_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once PAIRLOOM_CORE_DIR . 'includes/helpers.php';
require_once PAIRLOOM_CORE_DIR . 'includes/taxonomy.php';
require_once PAIRLOOM_CORE_DIR . 'includes/product-fields.php';
require_once PAIRLOOM_CORE_DIR . 'includes/personalise.php';
require_once PAIRLOOM_CORE_DIR . 'includes/digital-delivery.php';
require_once PAIRLOOM_CORE_DIR . 'includes/order-status.php';
require_once PAIRLOOM_CORE_DIR . 'includes/emails.php';
require_once PAIRLOOM_CORE_DIR . 'includes/bookings.php';
require_once PAIRLOOM_CORE_DIR . 'includes/compare.php';
require_once PAIRLOOM_CORE_DIR . 'includes/reviews.php';
require_once PAIRLOOM_CORE_DIR . 'includes/newsletter.php';
require_once PAIRLOOM_CORE_DIR . 'includes/faq.php';
require_once PAIRLOOM_CORE_DIR . 'includes/admin.php';
require_once PAIRLOOM_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', PAIRLOOM_CORE_FILE, true );
		}
	}
);

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'pairloom-core', false, dirname( plugin_basename( PAIRLOOM_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Basic styles for the shortcodes when another theme is active. The Pairloom theme styles everything itself.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'pairloom' !== get_template() ) {
			wp_enqueue_style( 'pairloom-core', PAIRLOOM_CORE_URL . 'assets/core.css', array(), PAIRLOOM_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails.
 */
function pairloom_core_activate() {
	pairloom_register_taxonomies();
	pairloom_register_booking_cpt();
	pairloom_register_subscriber_cpt();
	flush_rewrite_rules();
	if ( function_exists( 'pairloom_brand_wc_emails' ) ) {
		pairloom_brand_wc_emails();
	}
}
register_activation_hook( __FILE__, 'pairloom_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'pairloom_send_digital_gift' );
		flush_rewrite_rules();
	}
);
