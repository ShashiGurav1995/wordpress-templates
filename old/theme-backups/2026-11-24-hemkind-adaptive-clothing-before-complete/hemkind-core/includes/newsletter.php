<?php
/**
 * Minimal newsletter sign-up store with CSV export (swap for Mailchimp/Klaviyo/MailPoet any time
 * via the theme's `hemkind_newsletter_action` filter).
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Point the theme's sign-up form at admin-post.php unless something else already claimed it.
 *
 * @param string $action Current action URL.
 * @return string
 */
function hemkind_core_newsletter_action( $action ) {
	return $action ? $action : admin_url( 'admin-post.php' );
}
add_filter( 'hemkind_newsletter_action', 'hemkind_core_newsletter_action', 5 );

/**
 * Hidden fields for the theme's form.
 */
function hemkind_core_newsletter_fields() {
	echo '<input type="hidden" name="action" value="hemkind_newsletter">';
	wp_nonce_field( 'hemkind_newsletter', 'hk_news_nonce', false );
	echo '<span class="hk-hp" aria-hidden="true"><input type="text" name="hk_company" tabindex="-1" autocomplete="off"></span>';
}
add_action( 'hemkind_newsletter_fields', 'hemkind_core_newsletter_fields' );

/**
 * Store a sign-up.
 */
function hemkind_core_newsletter_submit() {
	$back = remove_query_arg( 'subscribed', wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
	if ( ! isset( $_POST['hk_news_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['hk_news_nonce'] ) ), 'hemkind_newsletter' ) || ! empty( $_POST['hk_company'] ) ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'subscribed', 'invalid', $back ) . '#newsletter' );
		exit;
	}
	$list = get_option( 'hemkind_subscribers', array() );
	$list = is_array( $list ) ? $list : array();
	if ( ! isset( $list[ strtolower( $email ) ] ) ) {
		$list[ strtolower( $email ) ] = time();
		update_option( 'hemkind_subscribers', $list, false );
		/**
		 * Fires after a new newsletter sign-up — hook your email platform here.
		 *
		 * @param string $email Email address.
		 */
		do_action( 'hemkind_newsletter_subscribed', $email );
	}
	wp_safe_redirect( add_query_arg( 'subscribed', 'yes', $back ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_hemkind_newsletter', 'hemkind_core_newsletter_submit' );
add_action( 'admin_post_hemkind_newsletter', 'hemkind_core_newsletter_submit' );

/**
 * Admin page under Users.
 */
function hemkind_core_newsletter_menu() {
	add_users_page( __( 'Newsletter sign-ups', 'hemkind-core' ), __( 'Newsletter sign-ups', 'hemkind-core' ), 'list_users', 'hemkind-subscribers', 'hemkind_core_newsletter_page' );
}
add_action( 'admin_menu', 'hemkind_core_newsletter_menu' );

/**
 * Render admin page.
 */
function hemkind_core_newsletter_page() {
	$list = get_option( 'hemkind_subscribers', array() );
	$list = is_array( $list ) ? $list : array();
	arsort( $list );
	echo '<div class="wrap"><h1>' . esc_html__( 'Newsletter sign-ups', 'hemkind-core' ) . '</h1>';
	/* translators: %s: count */
	echo '<p>' . esc_html( sprintf( _n( '%s subscriber', '%s subscribers', count( $list ), 'hemkind-core' ), number_format_i18n( count( $list ) ) ) ) . ' · <a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=hemkind_export_subscribers' ), 'hemkind_export' ) ) . '">' . esc_html__( 'Export CSV', 'hemkind-core' ) . '</a></p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Email', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Signed up', 'hemkind-core' ) . '</th></tr></thead><tbody>';
	if ( ! $list ) {
		echo '<tr><td colspan="2">' . esc_html__( 'No sign-ups yet.', 'hemkind-core' ) . '</td></tr>';
	}
	foreach ( array_slice( $list, 0, 500, true ) as $email => $time ) {
		echo '<tr><td>' . esc_html( $email ) . '</td><td>' . esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $time ) ) . '</td></tr>';
	}
	echo '</tbody></table></div>';
}

/**
 * CSV export.
 */
function hemkind_core_newsletter_export() {
	if ( ! current_user_can( 'list_users' ) || ! check_admin_referer( 'hemkind_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$list = get_option( 'hemkind_subscribers', array() );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=hemkind-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, array( 'email', 'signed_up_utc' ) );
	foreach ( (array) $list as $email => $time ) {
		$safe = preg_match( '/^[=+\-@]/', $email ) ? "'" . $email : $email; // Guard against spreadsheet formula injection.
		fputcsv( $out, array( $safe, gmdate( 'c', (int) $time ) ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_hemkind_export_subscribers', 'hemkind_core_newsletter_export' );
