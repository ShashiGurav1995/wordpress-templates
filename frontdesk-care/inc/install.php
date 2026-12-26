<?php
defined( 'ABSPATH' ) || exit;

function fdc_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'fdc_' . $name;
}

function fdc_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();
	$b = fdc_table( 'bookings' );
	$i = fdc_table( 'intake' );
	$n = fdc_table( 'consents' );
	$m = fdc_table( 'messages' );
	$r = fdc_table( 'reminders' );
	$a = fdc_table( 'audit' );

	dbDelta( "CREATE TABLE $b (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  ref varchar(12) NOT NULL,
  token_hash char(64) NOT NULL,
  provider_id bigint(20) unsigned NOT NULL DEFAULT 0,
  class_id bigint(20) unsigned NOT NULL DEFAULT 0,
  service_id bigint(20) unsigned NOT NULL DEFAULT 0,
  starts_at datetime NOT NULL,
  duration smallint(5) unsigned NOT NULL DEFAULT 30,
  slot_key varchar(64) DEFAULT NULL,
  seats smallint(5) unsigned NOT NULL DEFAULT 1,
  mode varchar(20) NOT NULL DEFAULT '',
  name varchar(190) NOT NULL DEFAULT '',
  email varchar(190) NOT NULL DEFAULT '',
  phone varchar(60) NOT NULL DEFAULT '',
  for_whom varchar(40) NOT NULL DEFAULT '',
  status varchar(20) NOT NULL DEFAULT 'requested',
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  is_sample tinyint(1) NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY ref (ref),
  UNIQUE KEY slot_key (slot_key),
  KEY provider_start (provider_id,starts_at),
  KEY class_start (class_id,starts_at),
  KEY status (status)
) $c;" );
	dbDelta( "CREATE TABLE $i (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  booking_id bigint(20) unsigned NOT NULL,
  payload longtext NOT NULL,
  created_at datetime NOT NULL,
  purge_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY booking_id (booking_id),
  KEY purge_at (purge_at)
) $c;" );
	dbDelta( "CREATE TABLE $n (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  booking_id bigint(20) unsigned NOT NULL,
  purpose varchar(40) NOT NULL,
  version smallint(5) unsigned NOT NULL DEFAULT 1,
  wording text NOT NULL,
  granted tinyint(1) NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY booking_id (booking_id)
) $c;" );
	dbDelta( "CREATE TABLE $m (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  booking_id bigint(20) unsigned NOT NULL,
  sender varchar(10) NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  body longtext NOT NULL,
  created_at datetime NOT NULL,
  read_at datetime DEFAULT NULL,
  PRIMARY KEY  (id),
  KEY booking_id (booking_id)
) $c;" );
	dbDelta( "CREATE TABLE $r (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  booking_id bigint(20) unsigned NOT NULL,
  minutes int(10) unsigned NOT NULL,
  due_at datetime NOT NULL,
  status varchar(12) NOT NULL DEFAULT 'waiting',
  sent_at datetime DEFAULT NULL,
  PRIMARY KEY  (id),
  KEY due (status,due_at),
  KEY booking_id (booking_id)
) $c;" );
	dbDelta( "CREATE TABLE $a (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  booking_id bigint(20) unsigned NOT NULL DEFAULT 0,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  action varchar(60) NOT NULL,
  detail varchar(190) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY booking_id (booking_id)
) $c;" );
	update_option( 'fdc_db', FDC_VERSION );
}

function fdc_install_roles() {
	add_role( 'fdc_provider', __( 'Care provider', 'frontdesk-care' ), array( 'read' => true, 'fdc_workspace' => true ) );
	add_role( 'fdc_coordinator', __( 'Care coordinator', 'frontdesk-care' ), array( 'read' => true, 'upload_files' => true, 'fdc_workspace' => true, 'fdc_all_bookings' => true, 'fdc_moderate' => true ) );
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( array( 'fdc_workspace', 'fdc_all_bookings', 'fdc_moderate', 'fdc_settings' ) as $cap ) {
			$admin->add_cap( $cap );
		}
	}
}

function fdc_activate() {
	fdc_install_tables();
	fdc_install_roles();
	fdc_register_types();
	flush_rewrite_rules();
	fdc_schedule_cron();
}

function fdc_schedule_cron() {
	if ( ! wp_next_scheduled( 'fdc_tick' ) ) {
		wp_schedule_event( time() + 60, 'fdc_five_minutes', 'fdc_tick' );
	}
	if ( ! wp_next_scheduled( 'fdc_daily' ) ) {
		wp_schedule_event( time() + 600, 'daily', 'fdc_daily' );
	}
}

function fdc_deactivate() {
	wp_clear_scheduled_hook( 'fdc_tick' );
	wp_clear_scheduled_hook( 'fdc_daily' );
	flush_rewrite_rules();
}

add_filter( 'cron_schedules', function ( $s ) { // phpcs:ignore WordPress.WP.CronInterval
	$s['fdc_five_minutes'] = array( 'interval' => 300, 'display' => 'Every five minutes' );
	return $s;
} );

add_action( 'init', function () {
	if ( get_option( 'fdc_db' ) !== FDC_VERSION ) {
		fdc_install_tables();
		fdc_install_roles();
	}
	fdc_schedule_cron();
}, 20 );

/** Intake answers are deleted once the retention period after the visit has passed. */
add_action( 'fdc_daily', function () {
	global $wpdb;
	$n = $wpdb->query( $wpdb->prepare( 'DELETE FROM ' . fdc_table( 'intake' ) . ' WHERE purge_at < %s', gmdate( 'Y-m-d H:i:s' ) ) ); // phpcs:ignore WordPress.DB
	if ( $n ) {
		fdc_audit( 0, 'intake_purged', $n . ' record(s)' );
	}
} );
