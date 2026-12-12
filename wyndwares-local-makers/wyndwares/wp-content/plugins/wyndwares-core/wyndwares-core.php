<?php
/**
 * Plugin Name:       Wyndwares Core
 * Plugin URI:        https://example.com/wyndwares
 * Description:       Marketplace engine for the Wyndwares local handmade marketplace theme: buyer / maker / moderator roles, maker profiles with verification, moderated listings (ready-made, made-to-order and bookable workshops), search filters, request-to-buy and workshop booking, buyer–maker messaging, verified-purchase ratings, saved items, reports and an admin moderation queue, branded emails and one-click demo setup.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Wyndwares
 * License:           GPL-2.0-or-later
 * Text Domain:       wyndwares-core
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WYND_CORE_VERSION', '1.0.0' );
define( 'WYND_CORE_FILE', __FILE__ );
define( 'WYND_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'WYND_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once WYND_CORE_DIR . 'includes/helpers.php';
require_once WYND_CORE_DIR . 'includes/roles.php';
require_once WYND_CORE_DIR . 'includes/post-types.php';
require_once WYND_CORE_DIR . 'includes/emails.php';
require_once WYND_CORE_DIR . 'includes/accounts.php';
require_once WYND_CORE_DIR . 'includes/search.php';
require_once WYND_CORE_DIR . 'includes/listings-front.php';
require_once WYND_CORE_DIR . 'includes/orders.php';
require_once WYND_CORE_DIR . 'includes/messages.php';
require_once WYND_CORE_DIR . 'includes/reviews.php';
require_once WYND_CORE_DIR . 'includes/favourites.php';
require_once WYND_CORE_DIR . 'includes/moderation.php';
require_once WYND_CORE_DIR . 'includes/dashboard.php';
require_once WYND_CORE_DIR . 'includes/shortcodes.php';
require_once WYND_CORE_DIR . 'includes/admin.php';
require_once WYND_CORE_DIR . 'includes/setup.php';

/**
 * Text domain.
 */
add_action(
	'init',
	function () {
		load_plugin_textdomain( 'wyndwares-core', false, dirname( plugin_basename( WYND_CORE_FILE ) ) . '/languages' );
	}
);

/**
 * Front-end assets. core.js drives the plugin's own forms (request totals,
 * delivery address, listing editor, sign-up, saving) with any theme;
 * core.css is fallback styling for themes other than Wyndwares.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'wyndwares' !== get_template() ) {
			wp_enqueue_style( 'wyndwares-core', WYND_CORE_URL . 'assets/core.css', array(), WYND_CORE_VERSION );
		}
		wp_enqueue_script( 'wyndwares-core', WYND_CORE_URL . 'assets/core.js', array(), WYND_CORE_VERSION, true );
		wp_localize_script(
			'wyndwares-core',
			'WyndCore',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'saveNonce' => wp_create_nonce( 'wynd_save' ),
				'currency'  => wynd_opt( 'currency' ),
				'i18n'      => array(
					'save'   => __( 'Save', 'wyndwares-core' ),
					'unsave' => __( 'Remove from saved', 'wyndwares-core' ),
					'saved'  => __( 'Saved', 'wyndwares-core' ),
					'gone'   => __( 'Removed from saved', 'wyndwares-core' ),
					'error'  => __( 'That didn’t work. Please try again.', 'wyndwares-core' ),
				),
			)
		);
	}
);

/**
 * Activation: roles, content types, rewrites, daily housekeeping.
 */
function wynd_core_activate() {
	wynd_add_roles();
	wynd_register_content_types();
	flush_rewrite_rules();
	if ( ! wp_next_scheduled( 'wynd_daily' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'wynd_daily' );
	}
}
register_activation_hook( __FILE__, 'wynd_core_activate' );

register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'wynd_daily' );
		flush_rewrite_rules();
	}
);
