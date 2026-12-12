<?php
/**
 * Custom tables: messages, reviews and reports.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Table name helper.
 *
 * @param string $name messages|reviews|reports.
 * @return string
 */
function boomyard_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'by_' . $name;
}

/**
 * Create or upgrade the tables.
 */
function boomyard_core_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta(
		'CREATE TABLE ' . boomyard_table( 'messages' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			thread varchar(64) NOT NULL,
			object_id bigint(20) unsigned NOT NULL DEFAULT 0,
			deal_id bigint(20) unsigned NOT NULL DEFAULT 0,
			sender_id bigint(20) unsigned NOT NULL,
			recipient_id bigint(20) unsigned NOT NULL,
			body text NOT NULL,
			kind varchar(20) NOT NULL DEFAULT 'text',
			created_at datetime NOT NULL,
			read_at datetime DEFAULT NULL,
			PRIMARY KEY  (id),
			KEY thread (thread),
			KEY recipient_unread (recipient_id, read_at),
			KEY sender_id (sender_id)
		) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . boomyard_table( 'reviews' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			deal_id bigint(20) unsigned NOT NULL DEFAULT 0,
			object_id bigint(20) unsigned NOT NULL DEFAULT 0,
			reviewer_id bigint(20) unsigned NOT NULL,
			reviewee_id bigint(20) unsigned NOT NULL,
			role varchar(20) NOT NULL DEFAULT 'seller',
			rating tinyint(1) unsigned NOT NULL,
			body text NOT NULL,
			reply text NULL,
			status varchar(20) NOT NULL DEFAULT 'approved',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY reviewee_status (reviewee_id, status),
			KEY deal_id (deal_id),
			KEY status (status)
		) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . boomyard_table( 'reports' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			object_type varchar(20) NOT NULL,
			object_id bigint(20) unsigned NOT NULL,
			reporter_id bigint(20) unsigned NOT NULL DEFAULT 0,
			reason varchar(40) NOT NULL,
			details text NULL,
			status varchar(20) NOT NULL DEFAULT 'open',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY object (object_type, object_id)
		) $c;"
	);

	update_option( 'boomyard_db_version', BOOMYARD_CORE_DB );
}
