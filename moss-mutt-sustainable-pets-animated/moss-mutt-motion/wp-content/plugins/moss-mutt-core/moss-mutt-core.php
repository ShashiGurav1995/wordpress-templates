<?php
/**
 * Plugin Name: Moss & Mutt Core
 * Description: Sustainability fields for products, Eco Swap Session bookings, the 1% for rescues impact ledger, contact messages and newsletter sign-ups for Moss & Mutt. Sessions, messages, subscribers and impact are stored in their own database tables.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 * Text Domain: moss-mutt-core
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMC_VERSION', '1.1.0' );
define( 'MMC_FILE', __FILE__ );
define( 'MMC_DIR', plugin_dir_path( __FILE__ ) );
define( 'MMC_URL', plugin_dir_url( __FILE__ ) );

require_once MMC_DIR . 'includes/db.php';
require_once MMC_DIR . 'includes/helpers.php';
require_once MMC_DIR . 'includes/product-fields.php';
require_once MMC_DIR . 'includes/swap-sessions.php';
require_once MMC_DIR . 'includes/account.php';
require_once MMC_DIR . 'includes/contact.php';
require_once MMC_DIR . 'includes/newsletter.php';
require_once MMC_DIR . 'includes/impact.php';
require_once MMC_DIR . 'includes/store.php';
require_once MMC_DIR . 'includes/setup.php';

if ( is_admin() ) {
	require_once MMC_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'mmc_activate' );
function mmc_activate() {
	mmc_db_install();
	mmc_account_endpoint();
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/** Front-end styles for the plugin's forms, impact meter and account tab. */
function mmc_assets() {
	wp_enqueue_style( 'moss-mutt-core', MMC_URL . 'assets/core.css', array(), MMC_VERSION );
	wp_register_script( 'moss-mutt-swap', MMC_URL . 'assets/swap.js', array(), MMC_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'mmc_assets', 30 );
