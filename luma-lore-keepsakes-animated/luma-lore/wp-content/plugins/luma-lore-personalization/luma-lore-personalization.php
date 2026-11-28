<?php
/**
 * Plugin Name: Luma & Lore Personalization
 * Description: Made-to-order personalization with proof approvals, Gift Concierge bookings, gift reminders, newsletter, contact messages and reviews for the Luma & Lore store.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 * Text Domain: luma-lore-personalization
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'LLP_VERSION', '1.1.0' );
define( 'LLP_FILE', __FILE__ );
define( 'LLP_DIR', plugin_dir_path( __FILE__ ) );
define( 'LLP_URL', plugin_dir_url( __FILE__ ) );

require_once LLP_DIR . 'includes/helpers.php';
require_once LLP_DIR . 'includes/db.php';
require_once LLP_DIR . 'includes/personalization.php';

/* Everything else talks to WooCommerce, so wait for it. */
add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) return;
	foreach ( array( 'forms', 'proofs', 'account', 'reviews', 'cron', 'store-setup', 'admin' ) as $file ) {
		require_once LLP_DIR . 'includes/' . $file . '.php';
	}
}, 5 );

register_activation_hook( __FILE__, function () {
	require_once LLP_DIR . 'includes/db.php';
	llp_install_tables();
	if ( false === get_option( 'llp_settings', false ) ) add_option( 'llp_settings', llp_default_settings() );
	update_option( 'llp_flush_rewrite', 1 );
} );

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'llp_daily' );
} );

add_action( 'init', function () {
	if ( get_option( 'llp_flush_rewrite' ) ) {
		delete_option( 'llp_flush_rewrite' );
		flush_rewrite_rules( false );
	}
}, 99 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'luma-lore-personalization', LLP_URL . 'assets/luma.css', array(), LLP_VERSION );
	wp_enqueue_script( 'luma-lore-personalization', LLP_URL . 'assets/luma.js', array(), LLP_VERSION, true );
	wp_localize_script( 'luma-lore-personalization', 'LLP', array(
		'ajax' => admin_url( 'admin-ajax.php' ),
		'i18n' => array(
			'error'   => __( 'Something went wrong. Please try again or email hello@lumaandlore.com.', 'luma-lore-personalization' ),
			'missing' => __( 'Please fill in the required fields.', 'luma-lore-personalization' ),
			'choose'  => __( 'Choose a time', 'luma-lore-personalization' ),
			'full'    => __( 'Fully booked — try another day', 'luma-lore-personalization' ),
			'closed'  => __( 'We’re closed that day', 'luma-lore-personalization' ),
		),
	) );
}, 15 );
