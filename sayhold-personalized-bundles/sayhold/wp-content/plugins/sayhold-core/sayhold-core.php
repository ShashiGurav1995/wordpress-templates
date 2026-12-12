<?php
/**
 * Plugin Name:       Sayhold Core
 * Plugin URI:        https://sayhold.example/
 * Description:       Store features for the Sayhold theme, a shop for personalised digital-physical bundles: an object to hold with a tap tag that plays a Say page (video, voice note, playlist, photo story or timed letters). Adds bundle fields to the product editor, occasion and format filters, a three-step personaliser with live preview, Say pages with edit links and timed reveals, proof approval and studio order statuses with branded order emails, order status lookup, recording-session booking, product comparison, a reviews hub, team and wedding volume pricing, and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Sayhold
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sayhold-core
 * WC requires at least: 8.0
 * WC tested up to:   11.3
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAYHOLD_CORE_VERSION', '1.0.0' );
define( 'SAYHOLD_CORE_FILE', __FILE__ );
define( 'SAYHOLD_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'SAYHOLD_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once SAYHOLD_CORE_DIR . 'includes/helpers.php';
require_once SAYHOLD_CORE_DIR . 'includes/taxonomy.php';
require_once SAYHOLD_CORE_DIR . 'includes/product-fields.php';
require_once SAYHOLD_CORE_DIR . 'includes/personalise.php';
require_once SAYHOLD_CORE_DIR . 'includes/say-pages.php';
require_once SAYHOLD_CORE_DIR . 'includes/order-flow.php';
require_once SAYHOLD_CORE_DIR . 'includes/emails.php';
require_once SAYHOLD_CORE_DIR . 'includes/bookings.php';
require_once SAYHOLD_CORE_DIR . 'includes/compare.php';
require_once SAYHOLD_CORE_DIR . 'includes/reviews.php';
require_once SAYHOLD_CORE_DIR . 'includes/admin.php';
require_once SAYHOLD_CORE_DIR . 'includes/setup.php';

/**
 * Declare compatibility with WooCommerce custom order tables (HPOS).
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', SAYHOLD_CORE_FILE, true );
		}
	}
);

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'sayhold-core', false, dirname( plugin_basename( SAYHOLD_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Component styles (personaliser, preview, Say pages, timeline, booking, compare, reviews) and the
 * shared front-end script. The theme sets the tokens and layout; under another theme the components
 * fall back to their built-in colours.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'sayhold-core', SAYHOLD_CORE_URL . 'assets/core.css', array(), SAYHOLD_CORE_VERSION );
		wp_register_script( 'sayhold-core', SAYHOLD_CORE_URL . 'assets/core.js', array(), SAYHOLD_CORE_VERSION, true );
		wp_localize_script(
			'sayhold-core',
			'sayholdCore',
			array(
				'currency'    => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : '$',
				'compareUrl'  => sayhold_page_url( 'compare' ),
				'compareMax'  => 3,
				'i18n'        => array(
					'compare'     => __( 'Compare', 'sayhold-core' ),
					'compareFull' => __( 'You can compare up to 3 pieces.', 'sayhold-core' ),
					'noTimes'     => __( 'No times left on this day. Try another date.', 'sayhold-core' ),
					'compareNow'  => __( 'Compare now', 'sayhold-core' ),
					'clear'       => __( 'Clear', 'sayhold-core' ),
					'remove'      => __( 'Remove', 'sayhold-core' ),
					'tray'        => __( 'Pieces to compare', 'sayhold-core' ),
				),
			)
		);
		wp_enqueue_script( 'sayhold-core' );
	}
);

/**
 * Activation: register content types, add rewrite rules, schedule the reveal check.
 */
function sayhold_core_activate() {
	sayhold_register_taxonomies();
	sayhold_register_say_cpt();
	sayhold_register_booking_cpt();
	sayhold_say_rewrite();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'sayhold_hourly' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'sayhold_hourly' );
	}
}
register_activation_hook( __FILE__, 'sayhold_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'sayhold_hourly' );
		flush_rewrite_rules();
	}
);
