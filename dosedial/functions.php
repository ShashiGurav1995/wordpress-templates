<?php
/**
 * Dosedial theme setup.
 *
 * @package Dosedial
 */

defined( 'ABSPATH' ) || exit;

/** Tell the Carekit plugin what this site is about. */
add_filter(
	'carekit_config',
	function () {
		static $config = null;
		if ( null === $config ) {
			$config = require get_template_directory() . '/inc/carekit-config.php';
		}
		return $config;
	}
);

add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'style.css' );
		register_block_pattern_category( 'dosedial', array( 'label' => 'Dosedial' ) );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'dosedial', get_stylesheet_uri(), array(), $v );
		wp_enqueue_script( 'dosedial', get_theme_file_uri( 'assets/motion.js' ), array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
	},
	20
);

/** Marks the page as scripted before it paints, so nothing is hidden without JavaScript. */
add_action(
	'wp_head',
	function () {
		wp_print_inline_script_tag( 'document.documentElement.classList.add("js");' );
	},
	1
);

/** Offer to install the bundled plugin that powers booking, messages and tools. */
add_action(
	'admin_notices',
	function () {
		if ( defined( 'CAREKIT_VERSION' ) || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-info"><p>' . esc_html__( 'Dosedial needs its Carekit plugin for profiles, booking and messages. It comes with the theme.', 'dosedial' ) . ' <a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dosedial_plugin' ), 'dosedial_plugin' ) ) . '">' . esc_html__( 'Install Carekit', 'dosedial' ) . '</a></p></div>';
	}
);

add_action(
	'admin_post_dosedial_plugin',
	function () {
		if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
			wp_die( esc_html__( 'You do not have access to this.', 'dosedial' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'dosedial_plugin' );
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		if ( ! file_exists( WP_PLUGIN_DIR . '/carekit/carekit.php' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			$upgrader = new Plugin_Upgrader( new Automatic_Upgrader_Skin() );
			$result   = $upgrader->install( get_template_directory() . '/plugins/carekit.zip' );
			if ( is_wp_error( $result ) || ! $result ) {
				wp_die( esc_html__( 'WordPress could not copy the plugin. Upload plugins/carekit.zip from the theme folder under Plugins, Add new.', 'dosedial' ) );
			}
		}
		$active = activate_plugin( 'carekit/carekit.php' );
		if ( is_wp_error( $active ) ) {
			wp_die( esc_html( $active->get_error_message() ) );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=carekit' ) );
		exit;
	}
);
