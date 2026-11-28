<?php
/**
 * Plugin Name: Moss & Mutt Core
 * Description: Store engine for Moss & Mutt: sustainability product fields, Eco Swap Session bookings, the 1% rescue-impact ledger, newsletter, contact inbox, "My pack" pet profiles and store setup.
 * Version: 1.1.0
 * Requires PHP: 7.4
 * Text Domain: moss-mutt-core
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MMC_VERSION', '1.1.0' );
define( 'MMC_DB_VERSION', '1.1.0' );
define( 'MMC_FILE', __FILE__ );
define( 'MMC_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMC_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'helpers', 'db', 'product-fields', 'forms', 'booking', 'impact', 'store', 'account', 'admin', 'store-setup' ) as $mmc_file ) {
	require_once MMC_DIR . 'includes/' . $mmc_file . '.php';
}
unset( $mmc_file );

register_activation_hook( __FILE__, 'mmc_activate' );
function mmc_activate() {
	mmc_install_tables();
	mmc_register_endpoints();
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

add_action( 'wp_enqueue_scripts', 'mmc_assets' );
function mmc_assets() {
	wp_enqueue_style( 'moss-mutt-core', MMC_URL . 'assets/mmc.css', array(), MMC_VERSION );
	wp_enqueue_script( 'moss-mutt-core', MMC_URL . 'assets/mmc.js', array(), MMC_VERSION, true );
	wp_localize_script( 'moss-mutt-core', 'MMC', array(
		'ajax'    => admin_url( 'admin-ajax.php' ),
		'slots'   => rest_url( 'moss-mutt/v1/slots' ),
		'loading' => __( 'Checking times…', 'moss-mutt-core' ),
		'none'    => __( 'No times left on this day. Try another date.', 'moss-mutt-core' ),
		'pick'    => __( 'Choose a time', 'moss-mutt-core' ),
		'error'   => __( 'Something went wrong. Please try again.', 'moss-mutt-core' ),
	) );
}
