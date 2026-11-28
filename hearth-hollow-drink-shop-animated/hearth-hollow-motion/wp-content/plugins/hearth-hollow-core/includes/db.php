<?php
/**
 * Custom tables for Hearth & Hollow: newsletter subscribers, tasting bookings,
 * drink subscriptions and contact messages.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const HEARTH_HOLLOW_DB_VERSION = '1.0.0';

/** Table name helper: hh_table( 'bookings' ) => wp_hh_bookings */
function hh_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'hh_' . $name;
}

function hearth_hollow_core_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta( "CREATE TABLE " . hh_table( 'subscribers' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		email varchar(190) NOT NULL,
		name varchar(120) NOT NULL DEFAULT '',
		source varchar(40) NOT NULL DEFAULT 'newsletter',
		status varchar(20) NOT NULL DEFAULT 'subscribed',
		coupon_code varchar(40) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		updated_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY email (email),
		KEY status (status)
	) $c;" );

	dbDelta( "CREATE TABLE " . hh_table( 'bookings' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL DEFAULT 0,
		name varchar(120) NOT NULL,
		email varchar(190) NOT NULL,
		phone varchar(40) NOT NULL DEFAULT '',
		session_date date NOT NULL,
		session_time char(5) NOT NULL,
		format varchar(20) NOT NULL DEFAULT 'in-person',
		guests tinyint(3) unsigned NOT NULL DEFAULT 1,
		preferences text NULL,
		status varchar(20) NOT NULL DEFAULT 'pending',
		admin_note text NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY slot (session_date,session_time),
		KEY email (email),
		KEY status (status)
	) $c;" );

	dbDelta( "CREATE TABLE " . hh_table( 'subscriptions' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL DEFAULT 0,
		name varchar(120) NOT NULL,
		email varchar(190) NOT NULL,
		plan varchar(20) NOT NULL DEFAULT 'coffee',
		product_ids varchar(255) NOT NULL DEFAULT '',
		quantity tinyint(3) unsigned NOT NULL DEFAULT 1,
		frequency tinyint(3) unsigned NOT NULL DEFAULT 4,
		grind varchar(30) NOT NULL DEFAULT 'whole-bean',
		discount tinyint(3) unsigned NOT NULL DEFAULT 10,
		price_per_delivery decimal(10,2) NOT NULL DEFAULT 0,
		next_delivery date NULL,
		status varchar(20) NOT NULL DEFAULT 'pending',
		notes text NULL,
		created_at datetime NOT NULL,
		updated_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY email (email),
		KEY user_id (user_id),
		KEY status (status)
	) $c;" );

	dbDelta( "CREATE TABLE " . hh_table( 'messages' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		name varchar(120) NOT NULL,
		email varchar(190) NOT NULL,
		topic varchar(40) NOT NULL DEFAULT 'general',
		order_number varchar(40) NOT NULL DEFAULT '',
		message text NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'new',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY status (status)
	) $c;" );

	update_option( 'hearth_hollow_db_version', HEARTH_HOLLOW_DB_VERSION );
}

/** Create/upgrade tables whenever the stored schema version is behind. */
function hearth_hollow_core_maybe_upgrade_db() {
	if ( get_option( 'hearth_hollow_db_version' ) !== HEARTH_HOLLOW_DB_VERSION ) {
		hearth_hollow_core_install_tables();
	}
}
add_action( 'plugins_loaded', 'hearth_hollow_core_maybe_upgrade_db', 5 );

/** Status vocabularies shared by the admin screens, account page and forms. */
function hh_statuses( $type ) {
	$map = array(
		'bookings'      => array( 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled' ),
		'subscriptions' => array( 'pending' => 'Pending', 'active' => 'Active', 'paused' => 'Paused', 'cancelled' => 'Cancelled' ),
		'messages'      => array( 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied' ),
		'subscribers'   => array( 'subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed' ),
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : array();
}
