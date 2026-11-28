<?php
/**
 * Plugin Name: Fableboard Core
 * Description: Game facts, Game Table bookings, contact messages, newsletter and reviews for Fableboard. Stores bookings, messages and subscribers in their own database tables.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 * Text Domain: fableboard
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FABLEBOARD_CORE_VERSION', '1.1.0' );
define( 'FABLEBOARD_CORE_FILE', __FILE__ );
define( 'FABLEBOARD_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'FABLEBOARD_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once FABLEBOARD_CORE_DIR . 'includes/db.php';
require_once FABLEBOARD_CORE_DIR . 'includes/helpers.php';
require_once FABLEBOARD_CORE_DIR . 'includes/game-facts.php';
require_once FABLEBOARD_CORE_DIR . 'includes/bookings.php';
require_once FABLEBOARD_CORE_DIR . 'includes/account.php';
require_once FABLEBOARD_CORE_DIR . 'includes/contact.php';
require_once FABLEBOARD_CORE_DIR . 'includes/newsletter.php';
require_once FABLEBOARD_CORE_DIR . 'includes/reviews.php';
require_once FABLEBOARD_CORE_DIR . 'includes/store.php';

if ( is_admin() ) {
	require_once FABLEBOARD_CORE_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'fableboard_core_activate' );
function fableboard_core_activate() {
	fableboard_db_install();
	fableboard_account_endpoint();
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/** Front-end styles for the plugin's forms, lists and account tab. */
function fableboard_core_assets() {
	wp_enqueue_style( 'fableboard-core', FABLEBOARD_CORE_URL . 'assets/core.css', array(), FABLEBOARD_CORE_VERSION );
	wp_register_script( 'fableboard-booking', FABLEBOARD_CORE_URL . 'assets/booking.js', array(), FABLEBOARD_CORE_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'fableboard_core_assets', 30 );
