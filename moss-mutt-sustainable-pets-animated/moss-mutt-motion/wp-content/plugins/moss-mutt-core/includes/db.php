<?php
/**
 * Custom database tables for Moss & Mutt.
 *
 *  {prefix}mm_swap_sessions  Eco Swap Session bookings (15-minute one-to-one advice sessions).
 *  {prefix}mm_messages       Contact form messages.
 *  {prefix}mm_subscribers    Newsletter sign-ups.
 *  {prefix}mm_impact         1% for rescues ledger: one row per paid order.
 *
 * The schema is versioned by the `mmc_db_version` option and upgraded with
 * dbDelta() whenever the code version is newer than the stored one.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMC_DB_VERSION', '1.0.0' );

function mmc_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'mm_' . $name;
}

function mmc_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset  = $wpdb->get_charset_collate();
	$sessions = mmc_table( 'swap_sessions' );
	$messages = mmc_table( 'messages' );
	$subs     = mmc_table( 'subscribers' );
	$impact   = mmc_table( 'impact' );

	dbDelta(
		"CREATE TABLE $sessions (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  reference varchar(16) NOT NULL,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  pet_type varchar(20) NOT NULL DEFAULT 'dog',
  pet_name varchar(80) NOT NULL DEFAULT '',
  focus varchar(30) NOT NULL DEFAULT 'everything',
  format varchar(20) NOT NULL DEFAULT 'video',
  session_date date NOT NULL,
  time_slot char(5) NOT NULL,
  note text NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NULL,
  recommendations varchar(255) NOT NULL DEFAULT '',
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY reference (reference),
  KEY slot (session_date,time_slot),
  KEY status (status),
  KEY email (email),
  KEY user_id (user_id)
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
  pet_type varchar(20) NOT NULL DEFAULT '',
  source varchar(40) NOT NULL DEFAULT 'footer',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE $impact (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  order_id bigint(20) unsigned NOT NULL,
  partner varchar(40) NOT NULL,
  order_total decimal(12,2) NOT NULL DEFAULT 0,
  amount decimal(12,2) NOT NULL DEFAULT 0,
  status varchar(20) NOT NULL DEFAULT 'pledged',
  created_at datetime NOT NULL,
  paid_at datetime NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY order_id (order_id),
  KEY partner_status (partner,status)
) $charset;"
	);

	update_option( 'mmc_db_version', MMC_DB_VERSION );
}

/*
 * Version check on admin_init only: running dbDelta from a front-end request
 * pulls in the wp-admin upgrade code on every visit until it finishes.
 */
function mmc_db_maybe_upgrade() {
	if ( get_option( 'mmc_db_version' ) !== MMC_DB_VERSION ) {
		mmc_db_install();
	}
}
add_action( 'admin_init', 'mmc_db_maybe_upgrade' );
