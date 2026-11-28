<?php
/**
 * Custom tables: newsletter subscribers and contact messages.
 *
 * Tables are created/upgraded with dbDelta and versioned by the
 * `crumbwright_core_db_version` option, so updating the plugin files is
 * enough — the schema catches up on the next admin or front-end load.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CRUMBWRIGHT_CORE_DB_VERSION', '1.0.0' );

/**
 * Table names.
 *
 * @param string $which subscribers|messages.
 * @return string
 */
function crumbwright_core_table( $which ) {
	global $wpdb;
	return $wpdb->prefix . ( 'messages' === $which ? 'cw_messages' : 'cw_subscribers' );
}

/**
 * Create or upgrade the tables, then migrate legacy option data.
 */
function crumbwright_core_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset = $wpdb->get_charset_collate();
	$subs    = crumbwright_core_table( 'subscribers' );
	$msgs    = crumbwright_core_table( 'messages' );

	dbDelta(
		"CREATE TABLE {$subs} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL,
			interest varchar(40) NOT NULL DEFAULT '',
			source varchar(40) NOT NULL DEFAULT '',
			status varchar(20) NOT NULL DEFAULT 'subscribed',
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY status (status),
			KEY interest (interest)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$msgs} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(120) NOT NULL DEFAULT '',
			email varchar(190) NOT NULL DEFAULT '',
			topic varchar(40) NOT NULL DEFAULT '',
			order_ref varchar(40) NOT NULL DEFAULT '',
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			ip_hash char(32) NOT NULL DEFAULT '',
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email),
			KEY created_at (created_at)
		) {$charset};"
	);

	// Move sign-ups that older versions stored in an option.
	$legacy = get_option( 'crumbwright_subscribers', null );
	if ( is_array( $legacy ) ) {
		foreach ( $legacy as $row ) {
			if ( ! empty( $row['email'] ) ) {
				crumbwright_core_add_subscriber( $row['email'], isset( $row['interest'] ) ? $row['interest'] : '', 'legacy', isset( $row['date'] ) ? $row['date'] : '' );
			}
		}
		delete_option( 'crumbwright_subscribers' );
	}

	update_option( 'crumbwright_core_db_version', CRUMBWRIGHT_CORE_DB_VERSION, false );
}

/**
 * Upgrade on load when the stored schema version is behind.
 */
function crumbwright_core_db_maybe_upgrade() {
	if ( get_option( 'crumbwright_core_db_version' ) !== CRUMBWRIGHT_CORE_DB_VERSION ) {
		crumbwright_core_db_install();
	}
}
add_action( 'plugins_loaded', 'crumbwright_core_db_maybe_upgrade', 5 );

/**
 * Add (or re-subscribe) a newsletter subscriber.
 *
 * @param string $email    Email.
 * @param string $interest Interest key.
 * @param string $source   Where they signed up (footer, home, checkout, legacy…).
 * @param string $date     Optional MySQL datetime (site time).
 * @return bool True when the address is new or was re-activated.
 */
function crumbwright_core_add_subscriber( $email, $interest = '', $source = '', $date = '' ) {
	global $wpdb;
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return false;
	}
	$table = crumbwright_core_table( 'subscribers' );
	$now   = $date ? $date : current_time( 'mysql' );
	$row   = $wpdb->get_row( $wpdb->prepare( "SELECT id, status, interest FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
	if ( $row ) {
		$data = array( 'updated_at' => $now );
		if ( $interest && ! $row->interest ) {
			$data['interest'] = sanitize_key( $interest );
		}
		$was_off = 'subscribed' !== $row->status;
		if ( $was_off ) {
			$data['status'] = 'subscribed';
		}
		$wpdb->update( $table, $data, array( 'id' => $row->id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $was_off;
	}
	return (bool) $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array(
			'email'      => $email,
			'interest'   => sanitize_key( $interest ),
			'source'     => sanitize_key( $source ),
			'status'     => 'subscribed',
			'created_at' => $now,
			'updated_at' => $now,
		)
	);
}

/**
 * Count subscribers.
 *
 * @param string $status Status filter ('' for all).
 * @return int
 */
function crumbwright_core_count_subscribers( $status = 'subscribed' ) {
	global $wpdb;
	$table = crumbwright_core_table( 'subscribers' );
	if ( $status ) {
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
	}
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
}

/**
 * Store a contact message.
 *
 * @param array $data name, email, topic, order_ref, message.
 * @return int Insert ID (0 on failure).
 */
function crumbwright_core_add_message( $data ) {
	global $wpdb;
	$ok = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		crumbwright_core_table( 'messages' ),
		array(
			'name'       => mb_substr( (string) $data['name'], 0, 120 ),
			'email'      => mb_substr( (string) $data['email'], 0, 190 ),
			'topic'      => sanitize_key( $data['topic'] ),
			'order_ref'  => mb_substr( (string) $data['order_ref'], 0, 40 ),
			'message'    => (string) $data['message'],
			'status'     => 'new',
			'user_id'    => get_current_user_id(),
			'ip_hash'    => crumbwright_core_ip_hash(),
			'created_at' => current_time( 'mysql' ),
		)
	);
	return $ok ? (int) $wpdb->insert_id : 0;
}

/**
 * Count messages.
 *
 * @param string $status Status ('' for all).
 * @return int
 */
function crumbwright_core_count_messages( $status = 'new' ) {
	global $wpdb;
	$table = crumbwright_core_table( 'messages' );
	if ( $status ) {
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
	}
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery
}

/**
 * Salted hash of the visitor IP (for rate limiting without storing the address).
 *
 * @return string
 */
function crumbwright_core_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return md5( wp_salt( 'nonce' ) . $ip );
}
