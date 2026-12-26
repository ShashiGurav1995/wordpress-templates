<?php
/**
 * Plugin Name: Hearth & Hollow Core
 * Description: Store features for Hearth & Hollow — product origin/brew fields, tasting-table bookings, drink subscriptions, newsletter, contact messages and the admin screens to manage them.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 * Text Domain: hearth-hollow-core
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'HEARTH_HOLLOW_CORE_VERSION', '1.1.0' );
define( 'HEARTH_HOLLOW_CORE_FILE', __FILE__ );
define( 'HEARTH_HOLLOW_CORE_DIR', plugin_dir_path( __FILE__ ) );

require_once HEARTH_HOLLOW_CORE_DIR . 'includes/helpers.php';
require_once HEARTH_HOLLOW_CORE_DIR . 'includes/db.php';
require_once HEARTH_HOLLOW_CORE_DIR . 'includes/product-fields.php';
require_once HEARTH_HOLLOW_CORE_DIR . 'includes/forms.php';
require_once HEARTH_HOLLOW_CORE_DIR . 'includes/subscriptions.php';
require_once HEARTH_HOLLOW_CORE_DIR . 'includes/setup.php';
if ( is_admin() ) {
	require_once HEARTH_HOLLOW_CORE_DIR . 'includes/admin.php';
}

function hearth_hollow_core_activate() {
	hearth_hollow_core_install_tables();
	hearth_hollow_core_register_endpoints();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'hearth_hollow_core_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
