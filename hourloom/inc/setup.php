<?php
/**
 * Appearance, Theme setup: installs the plugin, pages, menus and sample content.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Theme setup', 'hourloom' ), __( 'Theme setup', 'hourloom' ), 'install_plugins', 'cbt-setup', 'cbt_setup_page' );
	}
);

/** Point to the setup screen right after switching the theme on. */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		$current = defined( 'CBN_VERSION' ) && version_compare( CBN_VERSION, CBT_PLUGIN_VERSION, '>=' );
		if ( ( cbt_ready() && $current && get_option( 'cbt_setup_done' ) === get_template() ) || ! current_user_can( 'install_plugins' ) || ( $screen && 'appearance_page_cbt-setup' === $screen->id ) ) {
			return;
		}
		/* translators: %s: theme name. */
		echo '<div class="notice notice-info"><p>' . esc_html( sprintf( __( '%s is active. Finish the setup to get your pages, menus and learning tools.', 'hourloom' ), cbt_get( 'name' ) ) ) . ' <a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=cbt-setup' ) ) . '">' . esc_html__( 'Finish setup', 'hourloom' ) . '</a></p></div>';
	}
);

/** The setup screen. */
function cbt_setup_page() {
	$message = isset( $_GET['cbt_msg'] ) ? sanitize_key( $_GET['cbt_msg'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$texts   = array(
		'done'    => __( 'Your site is ready.', 'hourloom' ),
		'removed' => __( 'Sample content removed.', 'hourloom' ),
		'files'   => __( 'WordPress could not write the plugin files on this server. Download the plugin below, then add it under Plugins, Add plugin, Upload.', 'hourloom' ),
	);
	/* translators: %s: theme name. */
	echo '<div class="wrap"><h1>' . esc_html( sprintf( __( 'Set up %s', 'hourloom' ), cbt_get( 'name' ) ) ) . '</h1>';
	if ( isset( $texts[ $message ] ) ) {
		echo '<div class="notice notice-' . ( 'files' === $message ? 'error' : 'success' ) . '"><p>' . esc_html( $texts[ $message ] );
		echo 'done' === $message ? ' <a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'See your site', 'hourloom' ) . '</a>' : '';
		echo '</p></div>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="cbt_setup">';
	wp_nonce_field( 'cbt_setup' );
	echo '<p>' . esc_html__( 'This installs the Coursebench plugin that comes with the theme, then creates the pages and menus the design uses. Your existing pages and posts are not changed.', 'hourloom' ) . '</p>';
	echo '<p><label><input type="checkbox" name="home" value="1" checked> ' . esc_html__( 'Use the theme\'s home page as my front page', 'hourloom' ) . '</label></p>';
	/* translators: %s: theme name. */
	echo '<p><label><input type="checkbox" name="name" value="1"> ' . esc_html( sprintf( __( 'Name this site %s', 'hourloom' ), cbt_get( 'name' ) ) ) . '</label></p>';
	if ( ! get_option( 'cbn_demo' ) ) {
		echo '<p><label><input type="checkbox" name="demo" value="1" checked> ' . esc_html__( 'Add sample courses, lessons, quizzes and plans (you can remove them here later)', 'hourloom' ) . '</label></p>';
	}
	submit_button( __( 'Set up my site', 'hourloom' ) );
	echo '</form>';
	if ( get_option( 'cbn_demo' ) ) {
		echo '<hr><h2>' . esc_html__( 'Sample content', 'hourloom' ) . '</h2><p>' . esc_html__( 'Removes the sample courses, lessons, plans and instructors. Anything you added yourself stays.', 'hourloom' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="cbt_remove">';
		wp_nonce_field( 'cbt_remove' );
		submit_button( __( 'Remove sample content', 'hourloom' ), 'secondary' );
		echo '</form>';
	}
	echo '<p><a href="' . esc_url( get_template_directory_uri() . '/bundled/coursebench.zip' ) . '">' . esc_html__( 'Download the Coursebench plugin', 'hourloom' ) . '</a></p></div>';
}

/** Install or update the bundled plugin, then switch it on. */
function cbt_install_plugin() {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	$file    = 'coursebench/coursebench.php';
	$path    = WP_PLUGIN_DIR . '/' . $file;
	$current = file_exists( $path ) ? get_plugin_data( $path, false, false )['Version'] : '0';
	if ( version_compare( $current, CBT_PLUGIN_VERSION, '<' ) ) {
		if ( 'direct' !== get_filesystem_method() ) {
			return false;
		}
		$upgrader = new Plugin_Upgrader( new Automatic_Upgrader_Skin() );
		$result   = $upgrader->install( get_template_directory() . '/bundled/coursebench.zip', array( 'overwrite_package' => true ) );
		if ( ! $result || is_wp_error( $result ) ) {
			return false;
		}
		// The old version is still loaded in this request, so carry on in a new one.
		if ( is_plugin_active( $file ) ) {
			return 'again';
		}
	}
	return is_plugin_active( $file ) || ! is_wp_error( activate_plugin( $file ) );
}

add_action(
	'admin_post_cbt_setup',
	function () {
		check_admin_referer( 'cbt_setup' );
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_die( esc_html__( 'You cannot do that.', 'hourloom' ), 403 );
		}
		$done = cbt_install_plugin();
		if ( 'again' === $done && empty( $_REQUEST['again'] ) ) {
			$next = array( 'action' => 'cbt_setup', 'again' => 1, '_wpnonce' => wp_create_nonce( 'cbt_setup' ) );
			foreach ( array( 'home', 'name', 'demo' ) as $key ) {
				if ( ! empty( $_REQUEST[ $key ] ) ) {
					$next[ $key ] = 1;
				}
			}
			wp_safe_redirect( add_query_arg( $next, admin_url( 'admin-post.php' ) ) );
			exit;
		}
		if ( ! $done || ! cbt_ready() ) {
			wp_safe_redirect( admin_url( 'themes.php?page=cbt-setup&cbt_msg=files' ) );
			exit;
		}
		cbt_setup_site( ! empty( $_REQUEST['home'] ), ! empty( $_REQUEST['name'] ), ! empty( $_REQUEST['demo'] ) );
		wp_safe_redirect( admin_url( 'themes.php?page=cbt-setup&cbt_msg=done' ) );
		exit;
	}
);

add_action(
	'admin_post_cbt_remove',
	function () {
		check_admin_referer( 'cbt_remove' );
		if ( ! current_user_can( 'install_plugins' ) || ! cbt_ready() ) {
			wp_die( esc_html__( 'You cannot do that.', 'hourloom' ), 403 );
		}
		cbn_remove_demo();
		wp_safe_redirect( admin_url( 'themes.php?page=cbt-setup&cbt_msg=removed' ) );
		exit;
	}
);

/** Pages, menus, front page and sample content. */
function cbt_setup_site( $home, $name, $demo ) {
	cbn_register_types();
	$pages = cbn_install_pages();
	if ( $name ) {
		update_option( 'blogname', cbt_get( 'name' ) );
		update_option( 'blogdescription', cbt_get( 'tagline' ) );
	}
	if ( '' === get_option( 'permalink_structure' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	}
	if ( $home ) {
		$ids = get_option( 'cbt_home_pages', array() );
		foreach ( array( 'home' => __( 'Home', 'hourloom' ), 'blog' => __( 'Articles', 'hourloom' ) ) as $key => $title ) {
			if ( empty( $ids[ $key ] ) || 'publish' !== get_post_status( $ids[ $key ] ) ) {
				$ids[ $key ] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'comment_status' => 'closed' ) );
			}
		}
		update_option( 'cbt_home_pages', $ids );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['blog'] );
	}
	if ( $demo ) {
		cbn_import_demo( require get_template_directory() . '/inc/demo.php' );
	}
	$places = get_theme_mod( 'nav_menu_locations', array() );
	$ours   = get_option( 'cbt_menus', array() );
	foreach ( array( 'primary', 'footer' ) as $location ) {
		// Keep a menu the site owner made. Replace one that came from another theme in this family.
		if ( ! empty( $places[ $location ] ) && wp_get_nav_menu_object( $places[ $location ] )
			&& ( ! isset( $ours[ $places[ $location ] ] ) || get_template() === $ours[ $places[ $location ] ] ) ) {
			continue;
		}
		$title = cbt_get( 'name' ) . ' ' . $location;
		$old   = wp_get_nav_menu_object( $title );
		$menu  = $old ? $old->term_id : wp_create_nav_menu( $title );
		if ( is_wp_error( $menu ) ) {
			continue;
		}
		foreach ( $old ? array() : cbt_get( 'menu_' . $location, array() ) as $key => $label ) {
			if ( 'catalogue' === $key ) {
				$item = array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => 'cbn_course' );
			} else {
				$home_ids = get_option( 'cbt_home_pages', array() );
				$id       = isset( $pages[ $key ] ) ? $pages[ $key ] : ( isset( $home_ids[ $key ] ) ? $home_ids[ $key ] : 0 );
				if ( ! $id ) {
					continue;
				}
				$item = array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $id );
			}
			wp_update_nav_menu_item( $menu, 0, $item + array( 'menu-item-title' => $label, 'menu-item-status' => 'publish' ) );
		}
		$places[ $location ] = $menu;
		$ours[ $menu ]       = get_template();
	}
	update_option( 'cbt_menus', $ours, false );
	set_theme_mod( 'nav_menu_locations', $places );
	update_option( 'cbt_setup_done', get_template() );
	flush_rewrite_rules();
}
