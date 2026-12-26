<?php
/**
 * One-screen set-up: installs the bundled booking plugin, then builds the starter site.
 *
 * @package nestweeks
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_theme_page( __( 'Set up Nestweeks', 'nestweeks' ), __( 'Set up Nestweeks', 'nestweeks' ), 'manage_options', 'nestweeks-setup', 'nestweeks_setup_page' );
} );

add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( get_option( 'nestweeks_ready' ) || ! current_user_can( 'manage_options' ) || ( $screen && 'appearance_page_nestweeks-setup' === $screen->id ) ) {
		return;
	}
	echo '<div class="notice notice-info"><p><strong>Nestweeks</strong> ' . esc_html__( 'is active. Set-up adds the pages, menus and booking tools in about a minute.', 'nestweeks' ) . ' <a class="button button-primary" href="' . esc_url( admin_url( 'themes.php?page=nestweeks-setup' ) ) . '">' . esc_html__( 'Set up Nestweeks', 'nestweeks' ) . '</a></p></div>';
} );

function nestweeks_plugin_file() {
	return 'frontdesk-care/frontdesk-care.php';
}

function nestweeks_setup_page() {
	$done = get_option( 'nestweeks_ready' );
	$err  = isset( $_GET['error'] ) ? sanitize_text_field( wp_unslash( $_GET['error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap" style="max-width:760px"><h1>' . esc_html__( 'Set up Nestweeks', 'nestweeks' ) . '</h1>';
	if ( $err ) {
		echo '<div class="notice notice-error"><p>' . esc_html( $err ) . '</p></div>';
	}
	if ( $done && defined( 'FDC_VERSION' ) ) {
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( /* translators: 1: pages 2: listings 3: articles 4: photos */ __( 'Your site is ready: %1$d pages, %2$d sample listings and classes, %3$d articles, %4$d stock photos added.', 'nestweeks' ), $done['pages'], $done['listings'], $done['articles'], $done['photos'] ) ) . '</p></div><p><a class="button button-primary" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'View your site', 'nestweeks' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'site-editor.php' ) ) . '">' . esc_html__( 'Change colours and layout', 'nestweeks' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'admin.php?page=frontdesk-settings' ) ) . '">' . esc_html__( 'Booking settings', 'nestweeks' ) . '</a></p><hr><h2>' . esc_html__( 'Run it again', 'nestweeks' ) . '</h2><p>' . esc_html__( 'Pages and listings that already exist are left alone.', 'nestweeks' ) . '</p>';
	}
	$zone = wp_timezone_string();
	$pick = 0 === strpos( $zone, 'Asia/Kol' ) || 0 === strpos( $zone, 'Asia/Cal' ) ? 'in' : ( 'Europe/London' === $zone ? 'uk' : ( 0 === strpos( $zone, 'Europe/' ) ? 'eu' : 'us' ) );
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="nestweeks_setup">';
	wp_nonce_field( 'nestweeks_setup' );
	echo '<table class="form-table"><tr><th><label for="region">' . esc_html__( 'Where you work', 'nestweeks' ) . '</label></th><td><select name="region" id="region">';
	foreach ( array( 'us' => 'United States ($)', 'uk' => 'United Kingdom (£)', 'eu' => 'European Union (€)', 'in' => 'India (₹)' ) as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $pick, $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Sets the currency, emergency number, sample cities and sample prices. You can change all of them later.', 'nestweeks' ) . '</p></td></tr><tr><th>' . esc_html__( 'Add', 'nestweeks' ) . '</th><td><label style="display:block;margin-bottom:10px"><input type="checkbox" name="title" value="1" checked> ' . esc_html__( 'Use the name Nestweeks and its tagline as the site title', 'nestweeks' ) . '</label><label style="display:block;margin-bottom:10px"><input type="checkbox" name="sample" value="1" checked> ' . esc_html__( 'Sample listings, reviews and bookings, clearly tagged, so you can see everything working', 'nestweeks' ) . '</label><label style="display:block"><input type="checkbox" name="photos" value="1"> ' . esc_html__( 'Extra stock photos from Pexels. Your server downloads them to your media library; the theme already has photos without this.', 'nestweeks' ) . '</label></td></tr></table>';
	submit_button( $done ? __( 'Run set-up again', 'nestweeks' ) : __( 'Set up my site', 'nestweeks' ) );
	echo '</form></div>';
}

/** Step 1: make sure the booking plugin is there and active. Step 2 runs in a fresh request with it loaded. */
add_action( 'admin_post_nestweeks_setup', function () {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'activate_plugins' ) ) {
		wp_die( esc_html__( 'Only an administrator can run set-up.', 'nestweeks' ), 403 );
	}
	check_admin_referer( 'nestweeks_setup' );
	$opt  = array(
		'region' => isset( $_POST['region'] ) ? sanitize_key( $_POST['region'] ) : 'us',
		'title'  => ! empty( $_POST['title'] ),
		'sample' => ! empty( $_POST['sample'] ),
		'photos' => ! empty( $_POST['photos'] ),
	);
	$back = function ( $msg ) {
		wp_safe_redirect( add_query_arg( 'error', rawurlencode( $msg ), admin_url( 'themes.php?page=nestweeks-setup' ) ) );
		exit;
	};
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$file = nestweeks_plugin_file();
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . $file ) ) {
		if ( ! current_user_can( 'install_plugins' ) || ! WP_Filesystem() ) {
			$back( __( 'WordPress cannot write to the plugins folder. Upload frontdesk-care.zip under Plugins, Add New, then run set-up again.', 'nestweeks' ) );
		}
		$r = unzip_file( get_theme_file_path( 'bundled/frontdesk-care.zip' ), WP_PLUGIN_DIR );
		if ( is_wp_error( $r ) ) {
			$back( $r->get_error_message() );
		}
		wp_clean_plugins_cache();
	}
	if ( ! is_plugin_active( $file ) ) {
		$r = activate_plugin( $file );
		if ( is_wp_error( $r ) ) {
			$back( $r->get_error_message() );
		}
	}
	set_transient( 'nestweeks_setup_opt', $opt, 600 );
	wp_safe_redirect( add_query_arg( array( 'action' => 'nestweeks_build', '_wpnonce' => wp_create_nonce( 'nestweeks_build' ) ), admin_url( 'admin-post.php' ) ) );
	exit;
} );

add_action( 'admin_post_nestweeks_build', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Only an administrator can run set-up.', 'nestweeks' ), 403 );
	}
	check_admin_referer( 'nestweeks_build' );
	$opt = get_transient( 'nestweeks_setup_opt' );
	if ( ! $opt || ! function_exists( 'fdc_import_site' ) ) {
		wp_safe_redirect( admin_url( 'themes.php?page=nestweeks-setup' ) );
		exit;
	}
	delete_transient( 'nestweeks_setup_opt' );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	nestweeks_build( $opt );
	wp_safe_redirect( admin_url( 'themes.php?page=nestweeks-setup' ) );
	exit;
} );

function nestweeks_build( $opt ) {
	$dir  = get_theme_file_path( 'demo' );
	$site = json_decode( file_get_contents( $dir . '/site.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$done = fdc_import_site( $site, $dir, $opt );
	update_option( 'nestweeks_ready', $done );
	flush_rewrite_rules();
	return $done;
}
