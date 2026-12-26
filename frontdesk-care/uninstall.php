<?php
/** Only removes data when an admin has asked for it (Settings, Delete everything on uninstall). */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
$s = (array) get_option( 'fdc_settings', array() );
if ( empty( $s['wipe'] ) ) {
	return;
}
global $wpdb;
foreach ( array( 'bookings', 'intake', 'consents', 'messages', 'reminders', 'audit' ) as $t ) {
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}fdc_{$t}" ); // phpcs:ignore WordPress.DB
}
foreach ( array( 'fdc_settings', 'fdc_profile', 'fdc_pages', 'fdc_db', 'fdc_consent_edits', 'fdc_sample' ) as $o ) {
	delete_option( $o );
}
remove_role( 'fdc_provider' );
remove_role( 'fdc_coordinator' );
