<?php
/**
 * Plugin Name: Lucent Core
 * Description: Workshop bookings, contact messages, the Lucent letter (newsletter) and store setup for the Lucent Workshop theme. Stores its data in custom tables.
 * Version: 1.0.0
 * Author: Lucent Workshop Studio
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: lucent-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUCENT_CORE_VERSION', '1.0.0' );
define( 'LUCENT_CORE_DB_VERSION', '1.0.0' );
define( 'LUCENT_CORE_FILE', __FILE__ );
define( 'LUCENT_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'LUCENT_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once LUCENT_CORE_DIR . 'includes/helpers.php';
require_once LUCENT_CORE_DIR . 'includes/db.php';
require_once LUCENT_CORE_DIR . 'includes/workshops.php';
require_once LUCENT_CORE_DIR . 'includes/forms.php';
require_once LUCENT_CORE_DIR . 'includes/account.php';
require_once LUCENT_CORE_DIR . 'includes/store.php';
require_once LUCENT_CORE_DIR . 'includes/store-setup.php';
require_once LUCENT_CORE_DIR . 'includes/demo-content.php';

if ( is_admin() ) {
	require_once LUCENT_CORE_DIR . 'includes/admin.php';
}

register_activation_hook( __FILE__, 'lucent_core_activate' );
function lucent_core_activate() {
	lucent_core_install_tables();
	lucent_core_seed_workshops();
	lucent_core_register_account_endpoint();
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

add_action( 'wp_enqueue_scripts', 'lucent_core_assets' );
function lucent_core_assets() {
	wp_enqueue_style( 'lucent-core', LUCENT_CORE_URL . 'assets/lucent-core.css', array(), LUCENT_CORE_VERSION );
	wp_enqueue_script( 'lucent-core', LUCENT_CORE_URL . 'assets/lucent-core.js', array(), LUCENT_CORE_VERSION, true );
	wp_localize_script(
		'lucent-core',
		'lucentCore',
		array(
			'sessionsUrl' => esc_url_raw( rest_url( 'lucent/v1/sessions' ) ),
			'i18n'        => array(
				'loading'  => __( 'Loading dates…', 'lucent-core' ),
				'choose'   => __( 'Choose a date', 'lucent-core' ),
				'full'     => __( 'full', 'lucent-core' ),
				'left'     => __( '%d seats left', 'lucent-core' ),
				'one'      => __( '1 seat left', 'lucent-core' ),
				'none'     => __( 'No upcoming dates. Please check back soon.', 'lucent-core' ),
				'error'    => __( 'Could not load dates. Please refresh and try again.', 'lucent-core' ),
			),
		)
	);
}
