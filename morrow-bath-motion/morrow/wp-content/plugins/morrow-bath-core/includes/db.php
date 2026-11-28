<?php
/**
 * Custom database tables for Morrow Bath.
 *
 *  {prefix}morrow_consultations  Refill consultation bookings (one consultant, one booking per slot by default).
 *  {prefix}morrow_returns        "Return your empties" pouch take-back requests and the store credit they earn.
 *  {prefix}morrow_messages       Contact form messages.
 *  {prefix}morrow_subscribers    Newsletter sign-ups.
 *
 * The schema is versioned by the `morrow_db_version` option and upgraded with
 * dbDelta() on activation, or on `admin_init` when the code version is newer.
 * (Running dbDelta from a front-end request pulls in wp-admin upgrade code, so
 * it is kept out of public page loads.)
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MORROW_DB_VERSION', '1.0.0' );

function morrow_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'morrow_' . $name;
}

function morrow_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset = $wpdb->get_charset_collate();
	$consult = morrow_table( 'consultations' );
	$returns = morrow_table( 'returns' );
	$msgs    = morrow_table( 'messages' );
	$subs    = morrow_table( 'subscribers' );

	dbDelta(
		"CREATE TABLE $consult (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  reference varchar(16) NOT NULL,
  session_type varchar(20) NOT NULL DEFAULT 'reset',
  consult_date date NOT NULL,
  time_slot char(5) NOT NULL,
  duration smallint(5) unsigned NOT NULL DEFAULT 20,
  price decimal(10,2) NOT NULL DEFAULT 0.00,
  contact_mode varchar(20) NOT NULL DEFAULT 'video',
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  routine_note text NULL,
  is_gift tinyint(1) unsigned NOT NULL DEFAULT 0,
  gift_recipient varchar(120) NOT NULL DEFAULT '',
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY reference (reference),
  KEY slot (consult_date,time_slot),
  KEY status (status),
  KEY email (email),
  KEY user_id (user_id)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE $returns (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  reference varchar(16) NOT NULL,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  order_number varchar(40) NOT NULL DEFAULT '',
  pouches smallint(5) unsigned NOT NULL DEFAULT 1,
  items varchar(190) NOT NULL DEFAULT '',
  method varchar(20) NOT NULL DEFAULT 'label',
  address text NULL,
  status varchar(20) NOT NULL DEFAULT 'requested',
  credit_amount decimal(10,2) NOT NULL DEFAULT 0.00,
  coupon_code varchar(40) NOT NULL DEFAULT '',
  admin_note text NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY reference (reference),
  KEY status (status),
  KEY email (email),
  KEY user_id (user_id)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE $msgs (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  topic varchar(40) NOT NULL DEFAULT 'general',
  order_number varchar(40) NOT NULL DEFAULT '',
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  ip_hash char(32) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY status (status),
  KEY email (email)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE $subs (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL,
  first_name varchar(80) NOT NULL DEFAULT '',
  source varchar(40) NOT NULL DEFAULT 'footer',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) $charset;"
	);

	update_option( 'morrow_db_version', MORROW_DB_VERSION );
}

function morrow_db_maybe_upgrade() {
	if ( get_option( 'morrow_db_version' ) !== MORROW_DB_VERSION ) {
		morrow_db_install();
	}
}
add_action( 'admin_init', 'morrow_db_maybe_upgrade' );
