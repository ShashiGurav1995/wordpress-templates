<?php
/**
 * Plugin Name:       Resonest Core
 * Plugin URI:        https://example.com/resonest
 * Description:       Marketplace engine for the Resonest pre-owned instrument theme: buyer, seller and pro roles, front-end signup and dashboards, instrument listings with condition grading, pro service gigs with three packages, messaging, buy / offer / play-test / rent-to-try / service booking flows with a protected-payment hold, two-way verified reviews, reports, seller verification, admin moderation queues, branded emails and one-click demo setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Resonest
 * License:           GPL-2.0-or-later
 * Text Domain:       resonest-core
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RESONEST_CORE_VERSION', '1.0.0' );
define( 'RESONEST_CORE_DB', 3 );
define( 'RESONEST_CORE_FILE', __FILE__ );
define( 'RESONEST_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'RESONEST_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once RESONEST_CORE_DIR . 'includes/helpers.php';
require_once RESONEST_CORE_DIR . 'includes/install.php';
require_once RESONEST_CORE_DIR . 'includes/roles.php';
require_once RESONEST_CORE_DIR . 'includes/post-types.php';
require_once RESONEST_CORE_DIR . 'includes/emails.php';
require_once RESONEST_CORE_DIR . 'includes/account.php';
require_once RESONEST_CORE_DIR . 'includes/listings-front.php';
require_once RESONEST_CORE_DIR . 'includes/services.php';
require_once RESONEST_CORE_DIR . 'includes/messages.php';
require_once RESONEST_CORE_DIR . 'includes/deals.php';
require_once RESONEST_CORE_DIR . 'includes/reviews.php';
require_once RESONEST_CORE_DIR . 'includes/reports.php';
require_once RESONEST_CORE_DIR . 'includes/dashboard.php';
require_once RESONEST_CORE_DIR . 'includes/shortcodes.php';
require_once RESONEST_CORE_DIR . 'includes/admin.php';
require_once RESONEST_CORE_DIR . 'includes/moderation.php';
require_once RESONEST_CORE_DIR . 'includes/setup.php';

register_activation_hook( __FILE__, 'resonest_core_activate' );
register_deactivation_hook( __FILE__, 'resonest_core_deactivate' );

/**
 * Activation: tables, roles, post types and rewrite rules.
 */
function resonest_core_activate() {
	resonest_core_install_tables();
	resonest_core_add_roles();
	resonest_register_content_types();
	resonest_core_member_base();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'resonest_hourly' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'resonest_hourly' );
	}
}

/**
 * Deactivation: stop the scheduled job. Data and roles stay.
 */
function resonest_core_deactivate() {
	wp_clear_scheduled_hook( 'resonest_hourly' );
	flush_rewrite_rules();
}

/**
 * Upgrade tables when the schema version changes.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( (int) get_option( 'resonest_db_version' ) < RESONEST_CORE_DB ) {
			resonest_core_install_tables();
			resonest_core_add_roles();
		}
	}
);

/**
 * Front-end script for dashboards, deal forms, favourites and message polling.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'resonest-core', RESONEST_CORE_URL . 'assets/core.js', array(), RESONEST_CORE_VERSION, true );
		wp_localize_script(
			'resonest-core',
			'ResonestCore',
			array(
				'ajax'      => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'resonest_ajax' ),
				'loggedIn'  => is_user_logged_in(),
				'loginUrl'  => resonest_page_url( 'account' ),
				'currency'  => resonest_setting( 'currency' ),
				'feePct'    => (float) resonest_setting( 'fee_pct' ),
				'feeMin'    => (float) resonest_setting( 'fee_min' ),
				'proFeePct' => (float) resonest_setting( 'pro_fee_pct' ),
				'i18n'      => array(
					'saved'   => __( 'Saved', 'resonest-core' ),
					'save'    => __( 'Save', 'resonest-core' ),
					'tooMany' => __( 'You can add up to 8 photos.', 'resonest-core' ),
					'fee'     => __( 'Resonest fee', 'resonest-core' ),
					'receive' => __( 'You receive', 'resonest-core' ),
				),
			)
		);
	}
);
