<?php
/**
 * Custom database tables for Cairnwild Core.
 *
 *   {prefix}cw_subscribers   Trail Mail newsletter list (replaces the old `cairnwild_subscribers` option).
 *   {prefix}cw_messages      Contact-form inbox.
 *   {prefix}cw_stock_alerts  "Email me when it's back" requests for out-of-stock gear.
 *
 * Tables are created/upgraded with dbDelta() on activation and whenever
 * CAIRNWILD_DB_VERSION changes, so updating the plugin files is enough.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CAIRNWILD_DB_VERSION', '1.0.0' );

/**
 * Full table name.
 *
 * @param string $name subscribers|messages|stock_alerts.
 * @return string
 */
function cairnwild_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'cw_' . $name;
}

/**
 * Create or upgrade tables.
 */
function cairnwild_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset = $wpdb->get_charset_collate();
	$subs    = cairnwild_table( 'subscribers' );
	$msgs    = cairnwild_table( 'messages' );
	$alerts  = cairnwild_table( 'stock_alerts' );

	// dbDelta is picky: two spaces after PRIMARY KEY, one field per line, no backticks.
	dbDelta(
		"CREATE TABLE {$subs} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		email varchar(190) NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'subscribed',
		source varchar(40) NOT NULL DEFAULT 'footer',
		token char(32) NOT NULL,
		created_at datetime NOT NULL,
		unsubscribed_at datetime NULL DEFAULT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY email (email),
		UNIQUE KEY token (token),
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
		message text NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'new',
		ip_hash char(64) NOT NULL DEFAULT '',
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY status (status),
		KEY email (email),
		KEY created_at (created_at)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$alerts} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		product_id bigint(20) unsigned NOT NULL,
		email varchar(190) NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'waiting',
		created_at datetime NOT NULL,
		notified_at datetime NULL DEFAULT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY product_email (product_id,email),
		KEY status (status)
		) {$charset};"
	);

	cairnwild_db_migrate_option_subscribers();
	update_option( 'cairnwild_db_version', CAIRNWILD_DB_VERSION, true );
}

/**
 * One-time move of subscribers stored in the legacy option into the table.
 */
function cairnwild_db_migrate_option_subscribers() {
	$legacy = get_option( 'cairnwild_subscribers', null );
	if ( ! is_array( $legacy ) ) {
		return;
	}
	foreach ( $legacy as $row ) {
		if ( ! empty( $row['email'] ) ) {
			cairnwild_add_subscriber( $row['email'], 'legacy', isset( $row['date'] ) ? $row['date'] : null );
		}
	}
	update_option( 'cairnwild_subscribers_migrated', $legacy, false );
	delete_option( 'cairnwild_subscribers' );
}

/**
 * Upgrade on version change (covers file-copy updates where activation never fires).
 */
function cairnwild_db_maybe_upgrade() {
	if ( get_option( 'cairnwild_db_version' ) !== CAIRNWILD_DB_VERSION ) {
		cairnwild_db_install();
	}
}
add_action( 'plugins_loaded', 'cairnwild_db_maybe_upgrade', 5 );

/* ------------------------------------------------------------ Subscribers */

/**
 * Add (or re-subscribe) an email.
 *
 * @param string      $email  Email.
 * @param string      $source Where they signed up.
 * @param string|null $date   MySQL datetime, defaults to now.
 * @return array{id:int,new:bool,token:string}|false
 */
function cairnwild_add_subscriber( $email, $source = 'footer', $date = null ) {
	global $wpdb;
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return false;
	}
	$table = cairnwild_table( 'subscribers' );
	$row   = $wpdb->get_row( $wpdb->prepare( "SELECT id, status, token FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

	if ( $row ) {
		if ( 'subscribed' !== $row->status ) {
			$wpdb->update( $table, array( 'status' => 'subscribed', 'unsubscribed_at' => null ), array( 'id' => $row->id ) );
			return array( 'id' => (int) $row->id, 'new' => true, 'token' => $row->token );
		}
		return array( 'id' => (int) $row->id, 'new' => false, 'token' => $row->token );
	}

	$token = wp_generate_password( 32, false, false );
	$ok    = $wpdb->insert(
		$table,
		array(
			'email'      => $email,
			'status'     => 'subscribed',
			'source'     => substr( sanitize_key( $source ), 0, 40 ),
			'token'      => $token,
			'created_at' => $date ? $date : current_time( 'mysql' ),
		)
	);
	return $ok ? array( 'id' => (int) $wpdb->insert_id, 'new' => true, 'token' => $token ) : false;
}

/**
 * Count rows in a table, optionally by status.
 *
 * @param string $name   Table key.
 * @param string $status Optional status.
 * @return int
 */
function cairnwild_db_count( $name, $status = '' ) {
	global $wpdb;
	$table = cairnwild_table( $name );
	if ( $status ) {
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/**
 * Salted hash of the visitor IP (for rate limiting without storing raw IPs).
 *
 * @return string
 */
function cairnwild_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/**
 * Simple per-visitor throttle. Returns true when the action is allowed.
 *
 * @param string $action Action key.
 * @param int    $max    Max hits per window.
 * @param int    $window Seconds.
 * @return bool
 */
function cairnwild_throttle( $action, $max = 5, $window = 600 ) {
	$key  = 'cw_rl_' . $action . '_' . substr( cairnwild_ip_hash(), 0, 20 );
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) {
		return false;
	}
	set_transient( $key, $hits + 1, $window );
	return true;
}
