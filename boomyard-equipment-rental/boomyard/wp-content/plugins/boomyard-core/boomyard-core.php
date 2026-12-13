<?php
/**
 * Plugin Name:       Boomyard Core
 * Plugin URI:        https://example.com/boomyard
 * Description:       Marketplace engine for the Boomyard construction equipment rental theme: renter, owner and operator roles, front-end signup and dashboards, equipment listings with day, week and month rates, condition grades and hour meters, operator and site service gigs with three packages, messaging, rental (with instant book), long-term quote, yard inspection and service booking flows with a protected-payment hold, deposits and damage protection, two-way verified reviews, reports, owner verification, admin moderation queues, branded emails and one-click demo setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Boomyard
 * License:           GPL-2.0-or-later
 * Text Domain:       boomyard-core
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOOMYARD_CORE_VERSION', '1.0.0' );
define( 'BOOMYARD_CORE_DB', 3 );
define( 'BOOMYARD_CORE_FILE', __FILE__ );
define( 'BOOMYARD_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BOOMYARD_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BOOMYARD_CORE_DIR . 'includes/helpers.php';
require_once BOOMYARD_CORE_DIR . 'includes/install.php';
require_once BOOMYARD_CORE_DIR . 'includes/roles.php';
require_once BOOMYARD_CORE_DIR . 'includes/post-types.php';
require_once BOOMYARD_CORE_DIR . 'includes/emails.php';
require_once BOOMYARD_CORE_DIR . 'includes/account.php';
require_once BOOMYARD_CORE_DIR . 'includes/listings-front.php';
require_once BOOMYARD_CORE_DIR . 'includes/services.php';
require_once BOOMYARD_CORE_DIR . 'includes/messages.php';
require_once BOOMYARD_CORE_DIR . 'includes/deals.php';
require_once BOOMYARD_CORE_DIR . 'includes/reviews.php';
require_once BOOMYARD_CORE_DIR . 'includes/reports.php';
require_once BOOMYARD_CORE_DIR . 'includes/dashboard.php';
require_once BOOMYARD_CORE_DIR . 'includes/shortcodes.php';
require_once BOOMYARD_CORE_DIR . 'includes/admin.php';
require_once BOOMYARD_CORE_DIR . 'includes/moderation.php';
require_once BOOMYARD_CORE_DIR . 'includes/setup.php';

register_activation_hook( __FILE__, 'boomyard_core_activate' );
register_deactivation_hook( __FILE__, 'boomyard_core_deactivate' );

/**
 * Activation: tables, roles, post types and rewrite rules.
 */
function boomyard_core_activate() {
	boomyard_core_install_tables();
	boomyard_core_add_roles();
	boomyard_register_content_types();
	boomyard_core_member_base();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'boomyard_hourly' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'boomyard_hourly' );
	}
}

/**
 * Deactivation: stop the scheduled job. Data and roles stay.
 */
function boomyard_core_deactivate() {
	wp_clear_scheduled_hook( 'boomyard_hourly' );
	flush_rewrite_rules();
}

/**
 * Upgrade tables when the schema version changes.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( (int) get_option( 'boomyard_db_version' ) < BOOMYARD_CORE_DB ) {
			boomyard_core_install_tables();
			boomyard_core_add_roles();
		}
	}
);

/**
 * Front-end script for dashboards, deal forms, favourites and message polling.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script( 'boomyard-core', BOOMYARD_CORE_URL . 'assets/core.js', array(), BOOMYARD_CORE_VERSION, true );
		wp_localize_script(
			'boomyard-core',
			'BoomyardCore',
			array(
				'ajax'      => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'boomyard_ajax' ),
				'loggedIn'  => is_user_logged_in(),
				'loginUrl'  => boomyard_page_url( 'account' ),
				'currency'  => boomyard_setting( 'currency' ),
				'feePct'    => (float) boomyard_setting( 'fee_pct' ),
				'feeMin'    => (float) boomyard_setting( 'fee_min' ),
				'proFeePct' => (float) boomyard_setting( 'pro_fee_pct' ),
				'i18n'      => array(
					'saved'   => __( 'Saved', 'boomyard-core' ),
					'save'    => __( 'Save', 'boomyard-core' ),
					'tooMany'    => __( 'Too many photos for one listing.', 'boomyard-core' ),
					'fee'        => __( 'Boomyard commission', 'boomyard-core' ),
					'receive'    => __( 'You receive', 'boomyard-core' ),
					'dayHire'    => __( 'One day on hire', 'boomyard-core' ),
					'monthHire'  => __( 'Hire a month', 'boomyard-core' ),
					'day'        => __( 'day', 'boomyard-core' ),
					'days'       => __( 'days', 'boomyard-core' ),
					'week'       => __( 'week', 'boomyard-core' ),
					'weeks'      => __( 'weeks', 'boomyard-core' ),
					'month'      => __( 'month', 'boomyard-core' ),
					'months'     => __( 'months', 'boomyard-core' ),
					'weekRate'   => __( 'week rate', 'boomyard-core' ),
					'weekRates'  => __( 'week rates', 'boomyard-core' ),
					'monthRate'  => __( '4-week rate', 'boomyard-core' ),
					'monthRates' => __( '4-week rates', 'boomyard-core' ),
					'perDay'     => __( 'a day', 'boomyard-core' ),
					'free'       => __( 'Free', 'boomyard-core' ),
					'ownCover'   => __( 'Own insurance', 'boomyard-core' ),
					'below'      => __( 'below the listed price', 'boomyard-core' ),
					'clash'      => __( 'Those days overlap another booking. Choose different days.', 'boomyard-core' ),
					/* translators: %d: days */
					'minDays'    => __( 'The minimum hire for this machine is %d days.', 'boomyard-core' ),
					/* translators: %d: days */
					'tooLong'    => __( 'Book up to %d days at a time, or ask for a long-term quote.', 'boomyard-core' ),
				),
			)
		);
	}
);
