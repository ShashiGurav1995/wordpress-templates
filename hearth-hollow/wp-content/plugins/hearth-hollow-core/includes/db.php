<?php
/**
 * Custom tables for bookings, subscriptions, newsletter subscribers and contact messages.
 * Versioned with the `hearth_hollow_db_version` option and upgraded with dbDelta.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'HEARTH_HOLLOW_DB_VERSION', '1.0.0' );

function hearth_hollow_core_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	$subscribers = hearth_hollow_core_table( 'subscribers' );
	$bookings    = hearth_hollow_core_table( 'bookings' );
	$subs        = hearth_hollow_core_table( 'subscriptions' );
	$messages    = hearth_hollow_core_table( 'messages' );

	dbDelta( "CREATE TABLE {$subscribers} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL,
  first_name varchar(100) NOT NULL DEFAULT '',
  source varchar(40) NOT NULL DEFAULT 'website',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  ip varchar(45) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) {$c};" );

	dbDelta( "CREATE TABLE {$bookings} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  session_type varchar(20) NOT NULL DEFAULT 'video',
  slot_date date NOT NULL,
  slot_time varchar(5) NOT NULL,
  brew_method varchar(40) NOT NULL DEFAULT '',
  interests varchar(255) NOT NULL DEFAULT '',
  notes text NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY slot (slot_date,slot_time),
  KEY status (status),
  KEY email (email)
) {$c};" );

	dbDelta( "CREATE TABLE {$subs} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  customer_id bigint(20) unsigned NOT NULL DEFAULT 0,
  email varchar(190) NOT NULL,
  name varchar(120) NOT NULL DEFAULT '',
  order_id bigint(20) unsigned NOT NULL DEFAULT 0,
  last_order_id bigint(20) unsigned NOT NULL DEFAULT 0,
  product_id bigint(20) unsigned NOT NULL,
  quantity int(10) unsigned NOT NULL DEFAULT 1,
  frequency_weeks tinyint(3) unsigned NOT NULL DEFAULT 4,
  grind varchar(30) NOT NULL DEFAULT '',
  discount_pct decimal(5,2) NOT NULL DEFAULT 0,
  status varchar(20) NOT NULL DEFAULT 'active',
  next_ship_date date NULL,
  renewals int(10) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY customer_id (customer_id),
  KEY email (email),
  KEY status (status),
  KEY next_ship_date (next_ship_date)
) {$c};" );

	dbDelta( "CREATE TABLE {$messages} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  topic varchar(40) NOT NULL DEFAULT 'general',
  order_ref varchar(40) NOT NULL DEFAULT '',
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY status (status),
  KEY email (email)
) {$c};" );

	update_option( 'hearth_hollow_db_version', HEARTH_HOLLOW_DB_VERSION );
}

/** Upgrade tables when the code version moves ahead of the stored version. */
function hearth_hollow_core_maybe_upgrade() {
	if ( get_option( 'hearth_hollow_db_version' ) !== HEARTH_HOLLOW_DB_VERSION ) {
		hearth_hollow_core_install_tables();
	}
}
add_action( 'init', 'hearth_hollow_core_maybe_upgrade', 5 );
