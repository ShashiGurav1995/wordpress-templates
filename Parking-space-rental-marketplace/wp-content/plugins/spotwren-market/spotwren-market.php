<?php
/**
 * Plugin Name:       Parkluma Market
 * Description:       Parking space rental marketplace engine for the Parkluma theme: driver and host roles, front-end signup and account dashboard, space listings with hourly, daily and monthly rates, availability by bay count, instant book and request-to-book, enquiries and private messaging, moderated reviews, listing reports, host verification, an admin moderation queue and a demo catalog.
 * Version:           2.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Parkluma
 * License:           GPL-2.0-or-later
 * Text Domain:       spotwren
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPW_VERSION', '2.0.0' );
define( 'SPW_DB', 1 );
define( 'SPW_FILE', __FILE__ );
define( 'SPW_DIR', plugin_dir_path( __FILE__ ) );
define( 'SPW_URL', plugin_dir_url( __FILE__ ) );

require_once SPW_DIR . 'includes/helpers.php';
require_once SPW_DIR . 'includes/install.php';
require_once SPW_DIR . 'includes/roles.php';
require_once SPW_DIR . 'includes/post-types.php';
require_once SPW_DIR . 'includes/account.php';
require_once SPW_DIR . 'includes/spaces-front.php';
require_once SPW_DIR . 'includes/bookings.php';
require_once SPW_DIR . 'includes/messages.php';
require_once SPW_DIR . 'includes/reviews.php';
require_once SPW_DIR . 'includes/reports.php';
require_once SPW_DIR . 'includes/dashboard.php';
require_once SPW_DIR . 'includes/admin.php';
require_once SPW_DIR . 'includes/sample.php';
require_once SPW_DIR . 'includes/notifications.php';

register_activation_hook( __FILE__, 'spw_activate' );
register_deactivation_hook( __FILE__, 'spw_deactivate' );

/**
 * Activation: tables, roles, content types, pages and rewrite rules.
 */
function spw_activate() {
	// Activation can run after init, before the host profile base has been set.
	global $wp_rewrite;
	$wp_rewrite->author_base = 'host';
	spw_install_tables();
	spw_add_roles();
	spw_register_content_types();
	spw_seed_terms();
	spw_create_pages();
	flush_rewrite_rules();
}

/**
 * Deactivation keeps data and roles; only rewrite rules are refreshed.
 */
function spw_deactivate() {
	flush_rewrite_rules();
}

add_action(
	'plugins_loaded',
	function () {
		if ( (int) get_option( 'spw_db_version' ) < SPW_DB ) {
			spw_install_tables();
			spw_add_roles();
		}
	}
);

/**
 * Front-end script: booking panel, favorites, compare tray, inbox.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'spotwren-market', SPW_URL . 'assets/core.js', array(), SPW_VERSION, true );
		wp_localize_script(
			'spotwren-market',
			'SpotwrenMarket',
			array(
				'ajax'       => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'spw_ajax' ),
				'loggedIn'   => is_user_logged_in(),
				'loginUrl'   => spw_page_url( 'account' ),
				'joinUrl'    => spw_page_url( 'join' ),
				'savedUrl'   => spw_page_url( 'saved' ),
				'compareUrl' => spw_page_url( 'compare' ),
				'currency'   => spw_setting( 'currency' ),
				'feePct'     => (float) spw_setting( 'driver_fee_pct' ),
				'feeMin'     => (float) spw_setting( 'driver_fee_min' ),
				'hostPct'    => (float) spw_setting( 'host_fee_pct' ),
				'i18n'       => array(
					'hour'      => __( 'hour', 'spotwren' ),
					'hours'     => __( 'hours', 'spotwren' ),
					'day'       => __( 'day', 'spotwren' ),
					'days'      => __( 'days', 'spotwren' ),
					'month'     => __( 'month', 'spotwren' ),
					'months'    => __( 'months', 'spotwren' ),
					'fee'       => __( 'Service fee', 'spotwren' ),
					'checking'  => __( 'Checking availability…', 'spotwren' ),
					'error'     => __( 'Something went wrong. Please try again.', 'spotwren' ),
					'sending'   => __( 'Sending…', 'spotwren' ),
					'saved'     => __( 'Saved', 'spotwren' ),
					'save'      => __( 'Save', 'spotwren' ),
					'compare'   => __( 'Compare', 'spotwren' ),
					'compareN'  => __( 'Compare %d spaces', 'spotwren' ),
					'maxCmp'    => __( 'Compare up to 3 spaces at a time.', 'spotwren' ),
					'earn'      => __( 'You keep', 'spotwren' ),
				),
			)
		);
	}
);
