<?php
/**
 * Plugin Name: Cairnwild Core
 * Plugin URI:  https://example.com/cairnwild
 * Description: Store features for the Cairnwild Outfitters theme: gear spec fields, side-by-side comparison, rental & clinic bookings with pricing, guest order tracking, branded order-email notes, review breakdowns, newsletter capture and one-click starter content.
 * Version:     1.0.0
 * Author:      Cairnwild Studio
 * License:     GPL-2.0-or-later
 * Text Domain: cairnwild-core
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * WC tested up to: 9.4
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CAIRNWILD_CORE_VERSION', '1.0.0' );
define( 'CAIRNWILD_CORE_FILE', __FILE__ );
define( 'CAIRNWILD_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'CAIRNWILD_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage + cart/checkout blocks.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', CAIRNWILD_CORE_FILE, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', CAIRNWILD_CORE_FILE, true );
		}
	}
);

// Custom tables (subscribers, messages, stock alerts) + helpers.
require CAIRNWILD_CORE_DIR . 'includes/db.php';
register_activation_hook( __FILE__, 'cairnwild_db_install' );

// Features that work without WooCommerce.
require CAIRNWILD_CORE_DIR . 'includes/bookings.php';
require CAIRNWILD_CORE_DIR . 'includes/newsletter.php';
require CAIRNWILD_CORE_DIR . 'includes/contact.php';
require CAIRNWILD_CORE_DIR . 'includes/setup.php';
if ( is_admin() ) {
	require CAIRNWILD_CORE_DIR . 'includes/admin.php';
}

/**
 * WooCommerce-dependent features.
 */
function cairnwild_core_load_wc() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	require CAIRNWILD_CORE_DIR . 'includes/specs.php';
	require CAIRNWILD_CORE_DIR . 'includes/compare.php';
	require CAIRNWILD_CORE_DIR . 'includes/reviews.php';
	require CAIRNWILD_CORE_DIR . 'includes/orders.php';
	require CAIRNWILD_CORE_DIR . 'includes/stock-alerts.php';
	require CAIRNWILD_CORE_DIR . 'includes/store-setup.php';
}
add_action( 'plugins_loaded', 'cairnwild_core_load_wc', 20 );

/**
 * Front-end assets.
 */
function cairnwild_core_assets() {
	wp_enqueue_style( 'cairnwild-core', CAIRNWILD_CORE_URL . 'assets/core.css', array(), CAIRNWILD_CORE_VERSION );
	wp_enqueue_script( 'cairnwild-core', CAIRNWILD_CORE_URL . 'assets/core.js', array(), CAIRNWILD_CORE_VERSION, true );
	wp_localize_script(
		'cairnwild-core',
		'cairnwildCore',
		array(
			'compareUrl' => cairnwild_core_page_url( 'compare' ),
			'max'        => 4,
			'currency'   => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$',
			'i18n'       => array(
				'add'     => __( 'Compare', 'cairnwild-core' ),
				'added'   => __( 'Comparing', 'cairnwild-core' ),
				'limit'   => __( 'You can compare up to 4 items. Remove one to add another.', 'cairnwild-core' ),
				'perDay'  => __( 'Estimated total', 'cairnwild-core' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cairnwild_core_assets' );

/**
 * URL of a page created by the setup screen.
 *
 * @param string $key Page key.
 * @return string
 */
function cairnwild_core_page_url( $key ) {
	$pages = get_option( 'cairnwild_pages', array() );
	if ( is_array( $pages ) && ! empty( $pages[ $key ] ) && get_post_status( $pages[ $key ] ) ) {
		return get_permalink( $pages[ $key ] );
	}
	$slugs = array(
		'compare'      => 'compare-gear',
		'rentals'      => 'rentals',
		'order-status' => 'order-status',
		'contact'      => 'contact',
	);
	return home_url( '/' . ( isset( $slugs[ $key ] ) ? $slugs[ $key ] : $key ) . '/' );
}

/**
 * Currency-aware price formatting that works with or without WooCommerce.
 *
 * @param float $amount Amount.
 * @return string HTML-safe price.
 */
function cairnwild_core_price( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return wc_price( $amount );
	}
	return esc_html( '$' . number_format_i18n( (float) $amount, 2 ) );
}

/**
 * Plain-text price for emails.
 *
 * @param float $amount Amount.
 * @return string
 */
function cairnwild_core_price_text( $amount ) {
	return html_entity_decode( wp_strip_all_tags( cairnwild_core_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
}
