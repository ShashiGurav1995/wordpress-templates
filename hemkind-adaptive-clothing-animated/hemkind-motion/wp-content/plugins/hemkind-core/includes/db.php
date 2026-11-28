<?php
/**
 * Custom database tables: newsletter subscribers and contact messages.
 *
 * Created with dbDelta and versioned by the `hemkind_db_version` option, so an upgrade only runs when
 * the schema below changes. The old `hemkind_subscribers` option (email => timestamp) is migrated once.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HEMKIND_CORE_DB_VERSION', '1.0.0' );

/**
 * Table names.
 *
 * @param string $key subscribers|messages.
 * @return string
 */
function hemkind_core_table( $key ) {
	global $wpdb;
	return $wpdb->prefix . 'hk_' . $key;
}

/**
 * Create or upgrade the tables.
 */
function hemkind_core_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset = $wpdb->get_charset_collate();
	$subs    = hemkind_core_table( 'subscribers' );
	$msgs    = hemkind_core_table( 'messages' );

	dbDelta(
		"CREATE TABLE {$subs} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			source varchar(40) NOT NULL DEFAULT 'footer',
			status varchar(20) NOT NULL DEFAULT 'subscribed',
			coupon varchar(40) NOT NULL DEFAULT '',
			ip_hash char(64) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			unsubscribed_at datetime NULL DEFAULT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY status (status)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$msgs} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(120) NOT NULL,
			email varchar(190) NOT NULL,
			phone varchar(40) NOT NULL DEFAULT '',
			topic varchar(40) NOT NULL DEFAULT 'general',
			order_ref varchar(40) NOT NULL DEFAULT '',
			preferred_contact varchar(20) NOT NULL DEFAULT 'email',
			message text NOT NULL,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			status varchar(20) NOT NULL DEFAULT 'new',
			ip_hash char(64) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email)
		) {$charset};"
	);

	hemkind_core_db_migrate_subscribers();
	update_option( 'hemkind_db_version', HEMKIND_CORE_DB_VERSION );
}

/**
 * Move the legacy option list into the table (once).
 */
function hemkind_core_db_migrate_subscribers() {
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
				'INSERT IGNORE INTO ' . hemkind_core_table( 'subscribers' ) . ' (email, source, status, created_at) VALUES (%s, %s, %s, %s)', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				strtolower( $email ),
				'legacy',
				'subscribed',
				gmdate( 'Y-m-d H:i:s', (int) $time )
			)
		);
	}
	update_option( 'hemkind_subscribers_migrated', $legacy, false );
	delete_option( 'hemkind_subscribers' );
}

/**
 * Run the installer when the stored version is behind (on `init`, which is cheap when up to date).
 */
function hemkind_core_db_maybe_upgrade() {
	if ( get_option( 'hemkind_db_version' ) !== HEMKIND_CORE_DB_VERSION ) {
		hemkind_core_db_install();
	}
}
add_action( 'init', 'hemkind_core_db_maybe_upgrade', 1 );

/**
 * Privacy-friendly hash of the visitor IP (used for rate limiting and abuse checks only).
 *
 * @return string
 */
function hemkind_core_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/**
 * Safe "back" URL for forms that post to admin-post.php.
 * wp_get_referer() returns false when the referer equals the current URL, so use the raw referer.
 *
 * @param string $fallback Fallback URL.
 * @return string
 */
function hemkind_core_back_url( $fallback = '' ) {
	$raw  = wp_get_raw_referer();
	$back = $raw ? wp_validate_redirect( $raw, '' ) : '';
	return $back ? $back : ( $fallback ? $fallback : home_url( '/' ) );
}
