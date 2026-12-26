<?php
/**
 * Offers to install the companion plugin that ships inside this theme.
 *
 * @package Papertuck
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_notices',
	function () {
		if ( papertuck_portal() || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>Papertuck</strong> ' . esc_html__( 'needs its companion plugin, Care Portal Kit, for listings, booking, intake forms, reminders and messages. It ships inside this theme.', 'papertuck' ) . '</p><p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=papertuck_plugin' ), 'papertuck_plugin' ) ) . '">' . esc_html__( 'Install and activate', 'papertuck' ) . '</a></p></div>';
	}
);

add_action(
	'admin_post_papertuck_plugin',
	function () {
		if ( ! current_user_can( 'install_plugins' ) || ! current_user_can( 'activate_plugins' ) ) {
			wp_die( esc_html__( 'You cannot install plugins on this site.', 'papertuck' ) );
		}
		check_admin_referer( 'papertuck_plugin' );
		$file = 'care-portal-kit/care-portal-kit.php';
		if ( ! file_exists( WP_PLUGIN_DIR . '/' . $file ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/misc.php';
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
			$upgrader = new Plugin_Upgrader( new Automatic_Upgrader_Skin() );
			$result   = $upgrader->install( get_template_directory() . '/bundled/care-portal-kit.zip' );
			if ( is_wp_error( $result ) || ! $result ) {
				wp_die( esc_html__( 'The plugin could not be installed. Upload bundled/care-portal-kit.zip from the theme folder under Plugins > Add new.', 'papertuck' ) );
			}
			wp_clean_plugins_cache();
		}
		$active = activate_plugin( $file );
		if ( is_wp_error( $active ) ) {
			wp_die( esc_html( $active->get_error_message() ) );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=care-portal-setup' ) );
		exit;
	}
);
