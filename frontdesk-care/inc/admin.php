<?php
/** Admin screens: the same workspace inside wp-admin, plus settings. */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	$hook = add_menu_page( __( 'Workspace', 'frontdesk-care' ), __( 'Workspace', 'frontdesk-care' ), 'fdc_workspace', 'frontdesk-workspace', function () {
		echo '<div class="wrap"><h1>' . esc_html__( 'Workspace', 'frontdesk-care' ) . '</h1><div class="fd fd-workspace">' . fdc_template( 'workspace' ) . '</div></div>'; // phpcs:ignore
	}, 'dashicons-heart', 25 );
	add_submenu_page( 'frontdesk-workspace', __( 'Booking settings', 'frontdesk-care' ), __( 'Settings', 'frontdesk-care' ), 'manage_options', 'frontdesk-settings', 'fdc_settings_page' );
	add_action( 'admin_print_styles-' . $hook, function () { wp_enqueue_style( 'frontdesk' ); } );
} );

/** Providers and coordinators land in the workspace after signing in. */
add_filter( 'login_redirect', function ( $to, $asked, $user ) {
	return $user instanceof WP_User && array_intersect( array( 'fdc_provider', 'fdc_coordinator' ), $user->roles ) && ( ! $asked || admin_url() === $asked ) ? fdc_page( 'workspace' ) : $to;
}, 10, 3 );

add_action( 'admin_post_fdc_settings', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You cannot change these settings.', 'frontdesk-care' ), 403 );
	}
	check_admin_referer( 'fdc_settings' );
	$p = wp_unslash( $_POST );
	$s = wp_parse_args( get_option( 'fdc_settings', array() ), fdc_default_settings() );
	foreach ( array( 'currency', 'emergency' ) as $k ) {
		$s[ $k ] = sanitize_text_field( $p[ $k ] );
	}
	$s['inbox']        = sanitize_email( $p['inbox'] );
	$s['min_notice']   = max( 0, min( 720, (int) $p['min_notice'] ) );
	$s['horizon']      = max( 7, min( 180, (int) $p['horizon'] ) );
	$s['retention']    = max( 1, min( 3650, (int) $p['retention'] ) );
	$s['reminders']    = array_values( array_filter( array_map( function ( $h ) { return (int) round( 60 * (float) $h ); }, explode( ',', $p['reminders'] ) ), function ( $m ) { return $m > 0; } ) );
	$s['auto_reviews'] = empty( $p['auto_reviews'] ) ? 0 : 1;
	$s['wipe']         = empty( $p['wipe'] ) ? 0 : 1;
	update_option( 'fdc_settings', $s );
	$edits = (array) get_option( 'fdc_consent_edits', array() );
	foreach ( fdc_consents() as $id => $c ) {
		$t = isset( $p['consent'][ $id ] ) ? trim( sanitize_textarea_field( $p['consent'][ $id ] ) ) : '';
		if ( $t && $t !== $c['text'] ) {
			$edits[ $id ] = array( 'text' => $t, 'version' => (int) $c['version'] + 1 );
		}
	}
	update_option( 'fdc_consent_edits', $edits );
	wp_safe_redirect( admin_url( 'admin.php?page=frontdesk-settings&saved=1' ) );
	exit;
} );
add_action( 'admin_post_fdc_remove_sample', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You cannot do this.', 'frontdesk-care' ), 403 );
	}
	check_admin_referer( 'fdc_remove_sample' );
	$n = fdc_remove_sample();
	wp_safe_redirect( admin_url( 'admin.php?page=frontdesk-settings&removed=' . $n ) );
	exit;
} );

function fdc_settings_page() {
	$s = wp_parse_args( get_option( 'fdc_settings', array() ), fdc_default_settings() );
	$row = function ( $label, $html, $help = '' ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $html . ( $help ? '<p class="description">' . esc_html( $help ) . '</p>' : '' ) . '</td></tr>'; // phpcs:ignore
	};
	$in = function ( $k, $type = 'text' ) use ( $s ) { return '<input class="regular-text" type="' . $type . '" name="' . $k . '" value="' . esc_attr( $s[ $k ] ) . '">'; };
	echo '<div class="wrap"><h1>' . esc_html__( 'Booking settings', 'frontdesk-care' ) . '</h1>';
	if ( isset( $_GET['saved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved.', 'frontdesk-care' ) . '</p></div>';
	}
	if ( isset( $_GET['removed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( /* translators: %d: items */ __( 'Removed %d sample items.', 'frontdesk-care' ), absint( $_GET['removed'] ) ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( ! defined( 'FDC_KEY' ) || ! FDC_KEY ) {
		echo '<div class="notice notice-warning"><p>' . wp_kses( __( 'Before you take real bookings, add a line to <code>wp-config.php</code>: <code>define( \'FDC_KEY\', \'a long random string\' );</code> It keeps stored health answers readable if your WordPress salts ever change. Back it up somewhere safe.', 'frontdesk-care' ), array( 'code' => array() ) ) . '</p></div>';
	}
	if ( ! is_ssl() ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'This site is not using HTTPS. Turn it on before you take real bookings.', 'frontdesk-care' ) . '</p></div>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fdc_settings">';
	wp_nonce_field( 'fdc_settings' );
	echo '<table class="form-table">';
	$row( __( 'Currency sign', 'frontdesk-care' ), $in( 'currency' ) );
	$row( __( 'Emergency number', 'frontdesk-care' ), $in( 'emergency' ), __( 'Shown on the booking form and in every email.', 'frontdesk-care' ) );
	$row( __( 'Email for new requests', 'frontdesk-care' ), $in( 'inbox', 'email' ), __( 'Used when a listing is not linked to a user. Blank means the site admin email.', 'frontdesk-care' ) );
	$row( __( 'Shortest notice (hours)', 'frontdesk-care' ), $in( 'min_notice', 'number' ) );
	$row( __( 'How far ahead people can book (days)', 'frontdesk-care' ), $in( 'horizon', 'number' ) );
	$row( __( 'Reminders (hours before)', 'frontdesk-care' ), '<input class="regular-text" name="reminders" value="' . esc_attr( implode( ', ', array_map( function ( $m ) { return $m / 60; }, (array) $s['reminders'] ) ) ) . '">', __( 'Separate with commas. People choose which of these they want.', 'frontdesk-care' ) );
	$row( __( 'Delete health answers after (days)', 'frontdesk-care' ), $in( 'retention', 'number' ), __( 'Counted from the visit. Check what the law where you work asks for.', 'frontdesk-care' ) );
	$row( __( 'Reviews', 'frontdesk-care' ), '<label><input type="checkbox" name="auto_reviews" value="1"' . checked( $s['auto_reviews'], 1, false ) . '> ' . esc_html__( 'Publish without checking first', 'frontdesk-care' ) . '</label>' );
	echo '</table><h2>' . esc_html__( 'Consent wording', 'frontdesk-care' ) . '</h2><p>' . esc_html__( 'Changing the wording starts a new version. People who already agreed keep a record of the version they saw.', 'frontdesk-care' ) . '</p><table class="form-table">';
	foreach ( fdc_consents() as $id => $c ) {
		$row( $c['label'] . ' (v' . $c['version'] . ')', '<textarea class="large-text" rows="3" name="consent[' . esc_attr( $id ) . ']">' . esc_textarea( $c['text'] ) . '</textarea>' );
	}
	echo '</table><h2>' . esc_html__( 'If you uninstall', 'frontdesk-care' ) . '</h2><p><label><input type="checkbox" name="wipe" value="1"' . checked( ! empty( $s['wipe'] ), true, false ) . '> ' . esc_html__( 'Delete all bookings, answers and messages when the plugin is deleted', 'frontdesk-care' ) . '</label></p>';
	submit_button( __( 'Save settings', 'frontdesk-care' ) );
	echo '</form><hr><h2>' . esc_html__( 'Sample content', 'frontdesk-care' ) . '</h2><p>' . esc_html__( 'Deletes sample listings and classes, with every review and booking made with them. Your pages, articles, services and cities stay.', 'frontdesk-care' ) . '</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fdc_remove_sample">';
	wp_nonce_field( 'fdc_remove_sample' );
	submit_button( __( 'Remove sample content', 'frontdesk-care' ), 'delete', 'submit', false );
	echo '</form></div>';
}
