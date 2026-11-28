<?php
/**
 * Custom tables. Versioned by the `mmc_db_version` option; dbDelta only runs when the version changes.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'mm_' . $name;
}

function mmc_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta( "CREATE TABLE " . mmc_table( 'subscribers' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		email varchar(190) NOT NULL,
		name varchar(120) NOT NULL DEFAULT '',
		source varchar(40) NOT NULL DEFAULT 'site',
		status varchar(20) NOT NULL DEFAULT 'subscribed',
		ip_hash varchar(40) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		updated_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY email (email),
		KEY status (status)
	) $c;" );

	dbDelta( "CREATE TABLE " . mmc_table( 'messages' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		name varchar(120) NOT NULL,
		email varchar(190) NOT NULL,
		topic varchar(60) NOT NULL DEFAULT '',
		order_number varchar(40) NOT NULL DEFAULT '',
		message text NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'new',
		ip_hash varchar(40) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY status (status)
	) $c;" );

	dbDelta( "CREATE TABLE " . mmc_table( 'bookings' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		ref varchar(16) NOT NULL,
		user_id bigint(20) unsigned NOT NULL DEFAULT 0,
		name varchar(120) NOT NULL,
		email varchar(190) NOT NULL,
		phone varchar(40) NOT NULL DEFAULT '',
		pet_name varchar(80) NOT NULL DEFAULT '',
		pet_type varchar(20) NOT NULL DEFAULT '',
		focus varchar(40) NOT NULL DEFAULT '',
		format varchar(20) NOT NULL DEFAULT 'video',
		session_date date NOT NULL,
		session_time varchar(5) NOT NULL,
		notes text NULL,
		status varchar(20) NOT NULL DEFAULT 'confirmed',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY ref (ref),
		KEY slot (session_date,session_time),
		KEY email (email),
		KEY user_id (user_id)
	) $c;" );

	dbDelta( "CREATE TABLE " . mmc_table( 'impact' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		order_id bigint(20) unsigned NOT NULL,
		partner varchar(60) NOT NULL,
		amount decimal(10,2) NOT NULL DEFAULT 0,
		currency varchar(3) NOT NULL DEFAULT 'USD',
		status varchar(20) NOT NULL DEFAULT 'pledged',
		created_at datetime NOT NULL,
		donated_at datetime NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY order_id (order_id),
		KEY partner (partner),
		KEY status (status)
	) $c;" );

	dbDelta( "CREATE TABLE " . mmc_table( 'pets' ) . " (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		user_id bigint(20) unsigned NOT NULL,
		name varchar(80) NOT NULL,
		species varchar(20) NOT NULL DEFAULT 'dog',
		size varchar(20) NOT NULL DEFAULT '',
		birthday date NULL,
		notes varchar(255) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY user_id (user_id)
	) $c;" );

	update_option( 'mmc_db_version', MMC_DB_VERSION );
}

// Upgrade check on init (not plugins_loaded) so WooCommerce and rewrite are ready.
add_action( 'init', function () {
	if ( get_option( 'mmc_db_version' ) !== MMC_DB_VERSION ) {
		mmc_install_tables();
	}
}, 5 );
