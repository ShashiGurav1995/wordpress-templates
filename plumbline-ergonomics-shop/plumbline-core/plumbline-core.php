<?php
/**
 * Plugin Name:       Plumbline Core
 * Plugin URI:        https://example.com/plumbline
 * Description:       Store features for the Plumbline ergonomics theme: ergonomic product specs & admin fields, body-focus taxonomy, fit-session booking, product comparison, review hub, order tracking with a "Shipped" status, branded order emails, newsletter capture and one-click demo store setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Plumbline Studio
 * License:           GPL-2.0-or-later
 * Text Domain:       plumbline-core
 * WC requires at least: 8.0
 * WC tested up to:   9.4
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PLUMBLINE_CORE_VERSION', '1.0.0' );
define( 'PLUMBLINE_CORE_FILE', __FILE__ );
define( 'PLUMBLINE_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once PLUMBLINE_CORE_DIR . 'includes/taxonomy.php';
require_once PLUMBLINE_CORE_DIR . 'includes/product-fields.php';
require_once PLUMBLINE_CORE_DIR . 'includes/bookings.php';
require_once PLUMBLINE_CORE_DIR . 'includes/compare.php';
require_once PLUMBLINE_CORE_DIR . 'includes/reviews.php';
require_once PLUMBLINE_CORE_DIR . 'includes/order-tracking.php';
require_once PLUMBLINE_CORE_DIR . 'includes/emails.php';
require_once PLUMBLINE_CORE_DIR . 'includes/setup.php';

/**
 * Declare WooCommerce HPOS (custom order tables) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', PLUMBLINE_CORE_FILE, true );
		}
	}
);

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'plumbline-core', false, dirname( plugin_basename( PLUMBLINE_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Activation: register content types, flush rewrites, brand WooCommerce emails once.
 */
function plumbline_core_activate() {
	plumbline_core_register_taxonomy();
	plumbline_core_register_booking_type();
	flush_rewrite_rules();

	if ( ! get_option( 'plumbline_core_email_branded' ) ) {
		update_option( 'woocommerce_email_base_color', '#2c49d6' );
		update_option( 'woocommerce_email_background_color', '#f5efe4' );
		update_option( 'woocommerce_email_body_background_color', '#fffcf6' );
		update_option( 'woocommerce_email_text_color', '#17181c' );
		update_option( 'plumbline_core_email_branded', 1 );
	}
}
register_activation_hook( __FILE__, 'plumbline_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		flush_rewrite_rules();
	}
);

/**
 * Admin notice when WooCommerce is missing.
 */
add_action(
	'admin_notices',
	function () {
		if ( class_exists( 'WooCommerce' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Plumbline Core works best with WooCommerce. Install and activate WooCommerce to enable the catalogue, cart, checkout, payments and order emails.', 'plumbline-core' ) . '</p></div>';
	}
);

/**
 * Small front-end stylesheet for plugin output when the Plumbline theme is not active.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'plumbline' !== get_template() ) {
			wp_enqueue_style( 'plumbline-core', plugins_url( 'assets/core.css', PLUMBLINE_CORE_FILE ), array(), PLUMBLINE_CORE_VERSION );
		}
	}
);

/**
 * Product media helper that prefers the theme's illustrated fallback.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_core_product_media( $product ) {
	if ( function_exists( 'plumbline_product_media' ) ) {
		return plumbline_product_media( $product );
	}
	return $product->get_image( 'woocommerce_thumbnail' );
}

/**
 * Star markup helper.
 *
 * @param float $rating Rating.
 * @return string
 */
function plumbline_core_stars( $rating ) {
	if ( function_exists( 'plumbline_stars' ) ) {
		return plumbline_stars( $rating );
	}
	return '<span aria-label="' . esc_attr( sprintf( /* translators: %s rating */ __( 'Rated %s out of 5', 'plumbline-core' ), number_format_i18n( $rating, 1 ) ) ) . '">' . esc_html( str_repeat( '★', (int) round( $rating ) ) . str_repeat( '☆', 5 - (int) round( $rating ) ) ) . '</span>';
}

/**
 * Page URL helper (theme function when available).
 *
 * @param string $key Key.
 * @return string
 */
function plumbline_core_page_url( $key ) {
	if ( function_exists( 'plumbline_page_url' ) ) {
		return plumbline_page_url( $key );
	}
	$pages = get_option( 'plumbline_pages', array() );
	return ! empty( $pages[ $key ] ) ? get_permalink( $pages[ $key ] ) : home_url( '/' );
}
