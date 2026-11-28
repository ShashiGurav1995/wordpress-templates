<?php
/**
 * Custom tables. Versioned by the llp_db_version option; dbDelta runs on activation and
 * whenever the stored version is behind (checked on init, not plugins_loaded).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'LLP_DB_VERSION', '1.0.0' );

function llp_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'luma_' . $name;
}

function llp_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta( "CREATE TABLE " . llp_table( 'consultations' ) . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  created_at datetime NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  recipient varchar(120) NOT NULL DEFAULT '',
  occasion varchar(40) NOT NULL DEFAULT '',
  budget varchar(30) NOT NULL DEFAULT '',
  contact_method varchar(20) NOT NULL DEFAULT 'video',
  slot_date date NOT NULL,
  slot_time time NOT NULL,
  notes text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NOT NULL,
  token char(32) NOT NULL,
  PRIMARY KEY  (id),
  KEY slot (slot_date,slot_time),
  KEY email (email),
  KEY status (status)
) $c;" );

	dbDelta( "CREATE TABLE " . llp_table( 'proofs' ) . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  order_id bigint(20) unsigned NOT NULL,
  item_id bigint(20) unsigned NOT NULL,
  product_id bigint(20) unsigned NOT NULL DEFAULT 0,
  product_name varchar(200) NOT NULL DEFAULT '',
  text varchar(500) NOT NULL DEFAULT '',
  status varchar(20) NOT NULL DEFAULT 'queued',
  studio_note text NOT NULL,
  customer_note text NOT NULL,
  token char(32) NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY item_id (item_id),
  KEY order_id (order_id),
  KEY status (status)
) $c;" );

	dbDelta( "CREATE TABLE " . llp_table( 'reminders' ) . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  created_at datetime NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  email varchar(190) NOT NULL,
  name varchar(120) NOT NULL DEFAULT '',
  recipient varchar(120) NOT NULL,
  occasion varchar(40) NOT NULL DEFAULT '',
  occ_month tinyint(2) unsigned NOT NULL,
  occ_day tinyint(2) unsigned NOT NULL,
  days_before smallint(5) unsigned NOT NULL DEFAULT 14,
  last_sent date DEFAULT NULL,
  status varchar(20) NOT NULL DEFAULT 'active',
  token char(32) NOT NULL,
  PRIMARY KEY  (id),
  KEY email (email),
  KEY occ (occ_month,occ_day),
  KEY status (status)
) $c;" );

	dbDelta( "CREATE TABLE " . llp_table( 'subscribers' ) . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  created_at datetime NOT NULL,
  email varchar(190) NOT NULL,
  name varchar(120) NOT NULL DEFAULT '',
  source varchar(40) NOT NULL DEFAULT '',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  coupon varchar(40) NOT NULL DEFAULT '',
  unsubscribed_at datetime DEFAULT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) $c;" );

	dbDelta( "CREATE TABLE " . llp_table( 'messages' ) . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  created_at datetime NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  topic varchar(40) NOT NULL DEFAULT '',
  order_ref varchar(40) NOT NULL DEFAULT '',
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  ip_hash char(64) NOT NULL DEFAULT '',
  PRIMARY KEY  (id),
  KEY status (status),
  KEY email (email)
) $c;" );

	update_option( 'llp_db_version', LLP_DB_VERSION, false );
}

function llp_maybe_upgrade_db() {
	if ( get_option( 'llp_db_version' ) !== LLP_DB_VERSION ) llp_install_tables();
}
add_action( 'init', 'llp_maybe_upgrade_db', 5 );
