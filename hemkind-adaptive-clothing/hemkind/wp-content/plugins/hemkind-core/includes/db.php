<?php
/**
 * Custom database tables: newsletter subscribers, contact messages and saved fit profiles.
 *
 * Tables are created/upgraded with dbDelta whenever HEMKIND_CORE_DB_VERSION changes
 * (checked on `init`, not `plugins_loaded`, so front-end requests never load upgrade code
 * unless a schema change is actually pending).
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HEMKIND_CORE_DB_VERSION', '1.0.0' );

/**
 * Full table name.
 *
 * @param string $name subscribers|messages|fit_profiles.
 * @return string
 */
function hemkind_core_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'hk_' . $name;
}

/**
 * Create or upgrade tables.
 */
function hemkind_core_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset = $wpdb->get_charset_collate();

	$subscribers = hemkind_core_table( 'subscribers' );
	$messages    = hemkind_core_table( 'messages' );
	$profiles    = hemkind_core_table( 'fit_profiles' );

	dbDelta(
		"CREATE TABLE {$subscribers} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'subscribed',
			source varchar(40) NOT NULL DEFAULT 'footer',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			ip_hash char(32) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			unsubscribed_at datetime NULL DEFAULT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY status (status)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$messages} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(120) NOT NULL,
			email varchar(190) NOT NULL,
			phone varchar(40) NOT NULL DEFAULT '',
			topic varchar(30) NOT NULL DEFAULT 'other',
			order_ref varchar(40) NOT NULL DEFAULT '',
			reply_by varchar(20) NOT NULL DEFAULT 'email',
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			ip_hash char(32) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$profiles} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL,
			label varchar(80) NOT NULL,
			relationship varchar(20) NOT NULL DEFAULT 'self',
			needs varchar(255) NOT NULL DEFAULT '',
			features varchar(255) NOT NULL DEFAULT '',
			size_top varchar(20) NOT NULL DEFAULT '',
			size_bottom varchar(20) NOT NULL DEFAULT '',
			size_shoe varchar(20) NOT NULL DEFAULT '',
			seated tinyint(1) NOT NULL DEFAULT 0,
			notes text NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY user_id (user_id)
		) {$charset};"
	);

	hemkind_core_db_migrate_legacy();
	update_option( 'hemkind_core_db_version', HEMKIND_CORE_DB_VERSION );
}

/**
 * Move sign-ups that v1.0 stored in the `hemkind_subscribers` option into the table.
 */
function hemkind_core_db_migrate_legacy() {
	global $wpdb;
	$legacy = get_option( 'hemkind_subscribers', null );
	if ( ! is_array( $legacy ) ) {
		return;
	}
	foreach ( $legacy as $email => $time ) {
		$email = sanitize_email( $email );
		if ( ! is_email( $email ) ) {
			continue;
		}
		$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				'INSERT IGNORE INTO ' . hemkind_core_table( 'subscribers' ) . ' (email, status, source, created_at) VALUES (%s, %s, %s, %s)', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				strtolower( $email ),
				'subscribed',
				'legacy',
				gmdate( 'Y-m-d H:i:s', (int) $time )
			)
		);
	}
	// Keep a copy rather than deleting outright.
	update_option( 'hemkind_subscribers_migrated', $legacy, false );
	delete_option( 'hemkind_subscribers' );
}

/**
 * Upgrade when the schema version changes.
 */
function hemkind_core_db_maybe_upgrade() {
	if ( get_option( 'hemkind_core_db_version' ) !== HEMKIND_CORE_DB_VERSION ) {
		hemkind_core_db_install();
		update_option( 'hemkind_core_flush_rewrites', 1 );
	}
}
add_action( 'init', 'hemkind_core_db_maybe_upgrade', 1 );

/**
 * Salted hash of the visitor IP (rate limiting without storing raw IPs).
 *
 * @return string
 */
function hemkind_core_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return md5( wp_salt( 'nonce' ) . $ip );
}

/**
 * Safe redirect target for forms that post to admin-post.php from a page.
 * Uses the raw referer (wp_get_referer() returns false when it equals the request URI).
 *
 * @return string
 */
function hemkind_core_back_url() {
	$raw  = wp_get_raw_referer();
	$back = $raw ? wp_validate_redirect( $raw, home_url( '/' ) ) : home_url( '/' );
	return $back;
}
