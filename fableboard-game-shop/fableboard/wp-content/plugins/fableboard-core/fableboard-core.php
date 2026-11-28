<?php
/**
 * Plugin Name: Fableboard Core
 * Description: Game facts, Game Table bookings, contact messages, newsletter sign-ups and store setup for the Fableboard theme.
 * Version: 1.1.0
 * Requires PHP: 7.4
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
require_once FABLEBOARD_CORE_DIR . 'includes/products.php';
require_once FABLEBOARD_CORE_DIR . 'includes/booking.php';
require_once FABLEBOARD_CORE_DIR . 'includes/contact.php';
require_once FABLEBOARD_CORE_DIR . 'includes/newsletter.php';
require_once FABLEBOARD_CORE_DIR . 'includes/store-setup.php';

if ( is_admin() ) {
	require_once FABLEBOARD_CORE_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'fableboard_core_activate' );

/**
 * Create or upgrade the custom tables on activation.
 */
function fableboard_core_activate() {
	fableboard_db_install();
}
