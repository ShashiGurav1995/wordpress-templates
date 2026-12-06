<?php
/**
 * Plugin Name:       Fettlebox Core
 * Plugin URI:        https://example.com/fettlebox
 * Description:       Store features for the Fettlebox DIY repair-parts theme: part specs & model-number fitment, fit checker, indexable "parts for model" pages, brand / part-type / symptom taxonomies, repair video-call booking, part comparison, "did it fix it?" reviews, order tracking with a "Shipped" status and email, branded order emails with install guides, replacement reminders, repair-impact counter, newsletter and one-click demo setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Fettlebox Workshop
 * License:           GPL-2.0-or-later
 * Text Domain:       fettlebox-core
 * WC requires at least: 8.0
 * WC tested up to:   9.8
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FETTLEBOX_CORE_VERSION', '1.0.0' );
define( 'FETTLEBOX_CORE_FILE', __FILE__ );
define( 'FETTLEBOX_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'FETTLEBOX_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once FETTLEBOX_CORE_DIR . 'includes/helpers.php';
require_once FETTLEBOX_CORE_DIR . 'includes/taxonomy.php';
require_once FETTLEBOX_CORE_DIR . 'includes/product-fields.php';
require_once FETTLEBOX_CORE_DIR . 'includes/fitment.php';
require_once FETTLEBOX_CORE_DIR . 'includes/bookings.php';
require_once FETTLEBOX_CORE_DIR . 'includes/compare.php';
require_once FETTLEBOX_CORE_DIR . 'includes/reviews.php';
require_once FETTLEBOX_CORE_DIR . 'includes/order-tracking.php';
require_once FETTLEBOX_CORE_DIR . 'includes/emails.php';
require_once FETTLEBOX_CORE_DIR . 'includes/reminders.php';
require_once FETTLEBOX_CORE_DIR . 'includes/impact.php';
require_once FETTLEBOX_CORE_DIR . 'includes/newsletter.php';
require_once FETTLEBOX_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', FETTLEBOX_CORE_FILE, true );
		}
	}
);

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'fettlebox-core', false, dirname( plugin_basename( FETTLEBOX_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Minimal front-end styles. The Fettlebox theme styles everything; this keeps
 * the shortcodes usable with other themes.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'fettlebox' !== get_template() ) {
			wp_enqueue_style( 'fettlebox-core', FETTLEBOX_CORE_URL . 'assets/core.css', array(), FETTLEBOX_CORE_VERSION );
		}
	}
);

/**
 * Activation: register content types and rewrites, brand WooCommerce emails once.
 */
function fettlebox_core_activate() {
	fettlebox_core_register_taxonomies();
	fettlebox_core_register_booking_cpt();
	fettlebox_core_register_subscriber_cpt();
	fettlebox_core_model_rewrite();
	flush_rewrite_rules();
	fettlebox_core_brand_emails();
}
register_activation_hook( __FILE__, 'fettlebox_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'fettlebox_core_send_reminder' );
		flush_rewrite_rules();
	}
);
