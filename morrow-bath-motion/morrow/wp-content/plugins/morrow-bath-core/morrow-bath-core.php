<?php
/**
 * Plugin Name: Morrow Bath Core
 * Description: Refill consultations, the "Return your empties" pouch take-back programme, contact messages, newsletter and product facts for Morrow Bath. Stores its records in its own database tables.
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 * Requires PHP: 7.4
 * Text Domain: morrow-bath-core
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
require_once MORROW_CORE_DIR . 'includes/returns.php';
require_once MORROW_CORE_DIR . 'includes/contact.php';
require_once MORROW_CORE_DIR . 'includes/newsletter.php';
require_once MORROW_CORE_DIR . 'includes/product-facts.php';
require_once MORROW_CORE_DIR . 'includes/account.php';
require_once MORROW_CORE_DIR . 'includes/store.php';
require_once MORROW_CORE_DIR . 'includes/setup.php';

if ( is_admin() ) {
	require_once MORROW_CORE_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'morrow_core_activate' );
function morrow_core_activate() {
	morrow_db_install();
	morrow_account_endpoints();
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

/** Front-end styles and the booking-slot script. */
function morrow_core_assets() {
	wp_enqueue_style( 'morrow-core', MORROW_CORE_URL . 'assets/core.css', array(), MORROW_CORE_VERSION );
	wp_register_script( 'morrow-core', MORROW_CORE_URL . 'assets/core.js', array(), MORROW_CORE_VERSION, true );
	wp_localize_script(
		'morrow-core',
		'morrowCore',
		array(
			'slotsUrl' => esc_url_raw( rest_url( 'morrow/v1/slots' ) ),
			'i18n'     => array(
				'pickDate' => __( 'Choose a date first', 'morrow-bath-core' ),
				'loading'  => __( 'Checking times…', 'morrow-bath-core' ),
				'none'     => __( 'No times left on this day — try another date', 'morrow-bath-core' ),
				'closed'   => __( 'We don’t run consultations on this day', 'morrow-bath-core' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'morrow_core_assets', 30 );
