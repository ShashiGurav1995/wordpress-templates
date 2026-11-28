<?php
/**
 * Plugin Name: Morrow Bath Core
 * Description: Refill consultations, refill reminders, contact messages, newsletter and product refill details for the Morrow Bath store. Stores its records in custom database tables.
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 * Text Domain: morrow-bath
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MORROW_CORE_VERSION', '1.0.0' );
define( 'MORROW_CORE_FILE', __FILE__ );
define( 'MORROW_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MORROW_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once MORROW_CORE_DIR . 'includes/db.php';
require_once MORROW_CORE_DIR . 'includes/helpers.php';
require_once MORROW_CORE_DIR . 'includes/consultations.php';
require_once MORROW_CORE_DIR . 'includes/reminders.php';
require_once MORROW_CORE_DIR . 'includes/contact.php';
require_once MORROW_CORE_DIR . 'includes/newsletter.php';
require_once MORROW_CORE_DIR . 'includes/product-details.php';
require_once MORROW_CORE_DIR . 'includes/account.php';
require_once MORROW_CORE_DIR . 'includes/store.php';
require_once MORROW_CORE_DIR . 'includes/store-setup.php';

if ( is_admin() ) {
	require_once MORROW_CORE_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'morrow_core_activate' );
function morrow_core_activate() {
	morrow_db_install();
	morrow_account_endpoints();
	if ( ! wp_next_scheduled( 'morrow_send_refill_reminders' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 09:00' ), 'daily', 'morrow_send_refill_reminders' );
	}
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'morrow_core_deactivate' );
function morrow_core_deactivate() {
	wp_clear_scheduled_hook( 'morrow_send_refill_reminders' );
	flush_rewrite_rules();
}

/** Front-end styles and scripts for the plugin's forms and account tab. */
function morrow_core_assets() {
	wp_enqueue_style( 'morrow-core', MORROW_CORE_URL . 'assets/core.css', array(), MORROW_CORE_VERSION );
	wp_register_script( 'morrow-consult', MORROW_CORE_URL . 'assets/consult.js', array(), MORROW_CORE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'morrow_core_assets', 30 );
