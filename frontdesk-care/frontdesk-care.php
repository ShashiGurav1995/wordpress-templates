<?php
/**
 * Plugin Name:       Frontdesk Care
 * Description:       Provider directory, appointment requests, consent-aware intake, reminders, private messages, reviews and a staff workspace for health and wellness sites.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       frontdesk-care
 */

defined( 'ABSPATH' ) || exit;

define( 'FDC_VERSION', '1.0.0' );
define( 'FDC_FILE', __FILE__ );
define( 'FDC_DIR', plugin_dir_path( __FILE__ ) );
define( 'FDC_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'config', 'crypt', 'install', 'types', 'data', 'mail', 'render', 'rest', 'seo', 'privacy', 'demo' ) as $fdc_part ) {
	require_once FDC_DIR . 'inc/' . $fdc_part . '.php';
}
if ( is_admin() ) {
	require_once FDC_DIR . 'inc/admin.php';
}

register_activation_hook( __FILE__, 'fdc_activate' );
register_deactivation_hook( __FILE__, 'fdc_deactivate' );
