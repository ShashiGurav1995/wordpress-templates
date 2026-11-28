<?php
/**
 * Custom database tables for Morrow Bath.
 *
 *  {prefix}morrow_consultations     Refill consultation bookings (one booking per slot).
 *  {prefix}morrow_refill_reminders  "Remind me to refill" requests per product.
 *  {prefix}morrow_messages          Contact form messages.
 *  {prefix}morrow_subscribers       Newsletter sign-ups.
 *
 * The schema is versioned by the `morrow_db_version` option. The upgrade check
 * runs on admin_init (not on front-end requests) and on plugin activation.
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

	$charset   = $wpdb->get_charset_collate();
	$consults  = morrow_table( 'consultations' );
	$reminders = morrow_table( 'refill_reminders' );
	$messages  = morrow_table( 'messages' );
	$subs      = morrow_table( 'subscribers' );

	dbDelta(
		"CREATE TABLE $consults (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  reference varchar(16) NOT NULL,
  session_type varchar(20) NOT NULL DEFAULT 'routine',
  consult_date date NOT NULL,
  time_slot char(5) NOT NULL,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  contact_method varchar(20) NOT NULL DEFAULT 'video',
  routine_note text NULL,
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
		"CREATE TABLE $reminders (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  token varchar(32) NOT NULL,
  email varchar(190) NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  product_id bigint(20) unsigned NOT NULL,
  interval_days smallint(5) unsigned NOT NULL DEFAULT 45,
  next_send date NOT NULL,
  last_sent datetime NULL,
  times_sent int(10) unsigned NOT NULL DEFAULT 0,
  status varchar(20) NOT NULL DEFAULT 'active',
  source varchar(20) NOT NULL DEFAULT 'product',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY token (token),
  KEY due (status,next_send),
  KEY email (email),
  KEY user_id (user_id),
  KEY product_id (product_id)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE $messages (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  topic varchar(40) NOT NULL DEFAULT 'general',
  order_number varchar(40) NOT NULL DEFAULT '',
  message text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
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
  coupon_code varchar(40) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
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
