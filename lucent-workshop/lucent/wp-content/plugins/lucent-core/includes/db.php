<?php
/**
 * Custom tables: workshops, bookings, messages, subscribers.
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create or upgrade the plugin tables with dbDelta.
 */
function lucent_core_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset     = $wpdb->get_charset_collate();
	$workshops   = lucent_core_table( 'workshops' );
	$bookings    = lucent_core_table( 'bookings' );
	$messages    = lucent_core_table( 'messages' );
	$subscribers = lucent_core_table( 'subscribers' );

	dbDelta(
		"CREATE TABLE {$workshops} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  slug varchar(80) NOT NULL,
  title varchar(160) NOT NULL,
  summary text NOT NULL,
  price decimal(10,2) NOT NULL DEFAULT 0.00,
  weekday tinyint(1) unsigned NOT NULL DEFAULT 4,
  start_time time NOT NULL DEFAULT '18:30:00',
  duration_min smallint(5) unsigned NOT NULL DEFAULT 90,
  capacity smallint(5) unsigned NOT NULL DEFAULT 8,
  weeks_ahead tinyint(3) unsigned NOT NULL DEFAULT 8,
  sort_order smallint(5) NOT NULL DEFAULT 0,
  is_active tinyint(1) unsigned NOT NULL DEFAULT 1,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY slug (slug)
) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$bookings} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  ref varchar(16) NOT NULL,
  workshop_id bigint(20) unsigned NOT NULL,
  session_date date NOT NULL,
  seats tinyint(3) unsigned NOT NULL DEFAULT 1,
  total decimal(10,2) NOT NULL DEFAULT 0.00,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  notes text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  ip_hash char(64) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY ref (ref),
  KEY workshop_session (workshop_id,session_date),
  KEY email (email),
  KEY user_id (user_id),
  KEY status (status)
) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$messages} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  topic varchar(40) NOT NULL DEFAULT 'general',
  order_number varchar(40) NOT NULL DEFAULT '',
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  ip_hash char(64) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY status (status),
  KEY email (email)
) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$subscribers} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL,
  name varchar(120) NOT NULL DEFAULT '',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  source varchar(40) NOT NULL DEFAULT 'home',
  token char(32) NOT NULL,
  created_at datetime NOT NULL,
  unsubscribed_at datetime DEFAULT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) {$charset};"
	);

	update_option( 'lucent_core_db_version', LUCENT_CORE_DB_VERSION, false );
}

/**
 * Upgrade tables when the stored schema version is behind. Runs on init (not
 * plugins_loaded) and only when needed, so normal requests stay light.
 */
add_action( 'init', 'lucent_core_maybe_upgrade_db', 5 );
function lucent_core_maybe_upgrade_db() {
	if ( get_option( 'lucent_core_db_version' ) === LUCENT_CORE_DB_VERSION ) {
		return;
	}
	lucent_core_install_tables();
	lucent_core_seed_workshops();
}

/**
 * Insert the three studio workshops the theme describes, if the table is empty.
 */
function lucent_core_seed_workshops() {
	global $wpdb;
	$table = lucent_core_table( 'workshops' );
	if ( (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ) > 0 ) { // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return;
	}
	$now  = current_time( 'mysql' );
	$rows = array(
		array( 'clay-after-hours', 'Clay after hours', 'Hand-build a pair of small candleholders with a local ceramicist. Beginner hands are especially welcome.', 78, 4, '18:30:00', 90, 1 ),
		array( 'paint-in-layers', 'Paint in layers', 'Explore colour, light and loose still-life painting with a thoughtfully prepared palette waiting at your seat.', 64, 6, '10:00:00', 120, 2 ),
		array( 'garden-on-paper', 'Garden on paper', 'Build a pressed-flower composition and learn the small details that make it feel entirely your own.', 58, 0, '14:00:00', 90, 3 ),
	);
	foreach ( $rows as $r ) {
		$wpdb->insert(
			$table,
			array(
				'slug'         => $r[0],
				'title'        => $r[1],
				'summary'      => $r[2],
				'price'        => $r[3],
				'weekday'      => $r[4],
				'start_time'   => $r[5],
				'duration_min' => $r[6],
				'capacity'     => 8,
				'weeks_ahead'  => 8,
				'sort_order'   => $r[7],
				'is_active'    => 1,
				'created_at'   => $now,
			),
			array( '%s', '%s', '%s', '%f', '%d', '%s', '%d', '%d', '%d', '%d', '%d', '%s' )
		);
	}
}
