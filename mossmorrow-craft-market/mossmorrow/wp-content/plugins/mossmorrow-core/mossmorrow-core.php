<?php
/**
 * Plugin Name: Mossmorrow Core
 * Description: Makers directory, workshop sessions and bookings, maker applications, contact messages, newsletter and reviews for Mossmorrow Market. Bookings, messages, subscribers and applications live in their own database tables.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 * Text Domain: mossmorrow
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOSSMORROW_CORE_VERSION', '1.1.0' );
define( 'MOSSMORROW_CORE_FILE', __FILE__ );
define( 'MOSSMORROW_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MOSSMORROW_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once MOSSMORROW_CORE_DIR . 'includes/db.php';
require_once MOSSMORROW_CORE_DIR . 'includes/helpers.php';
require_once MOSSMORROW_CORE_DIR . 'includes/makers.php';
require_once MOSSMORROW_CORE_DIR . 'includes/workshops.php';
require_once MOSSMORROW_CORE_DIR . 'includes/account.php';
require_once MOSSMORROW_CORE_DIR . 'includes/contact.php';
require_once MOSSMORROW_CORE_DIR . 'includes/newsletter.php';
require_once MOSSMORROW_CORE_DIR . 'includes/sell.php';
require_once MOSSMORROW_CORE_DIR . 'includes/reviews.php';
require_once MOSSMORROW_CORE_DIR . 'includes/store.php';
require_once MOSSMORROW_CORE_DIR . 'includes/store-setup.php';

if ( is_admin() ) {
	require_once MOSSMORROW_CORE_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'mossmorrow_core_activate' );
function mossmorrow_core_activate() {
	mossmorrow_db_install();
	mossmorrow_register_makers();
	mossmorrow_account_endpoint();
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/** Front-end styles and scripts for the plugin's forms, lists and account tab. */
function mossmorrow_core_assets() {
	wp_enqueue_style( 'mossmorrow-core', MOSSMORROW_CORE_URL . 'assets/core.css', array(), MOSSMORROW_CORE_VERSION );
	wp_register_script( 'mossmorrow-workshops', MOSSMORROW_CORE_URL . 'assets/workshops.js', array(), MOSSMORROW_CORE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'mossmorrow_core_assets', 30 );
