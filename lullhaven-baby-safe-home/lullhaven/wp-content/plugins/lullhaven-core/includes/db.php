<?php
/**
 * Custom database tables for Lullhaven Core.
 *
 *  - {prefix}lh_consults    Free nursery safety consult bookings.
 *  - {prefix}lh_subscribers Newsletter subscribers (double as the welcome-coupon list).
 *  - {prefix}lh_messages    Contact-form messages.
 *
 * Tables are created/updated with dbDelta and versioned by the `lhc_db_version` option.
 * Older installs stored consults and subscribers as private post types; those rows are
 * migrated once into the new tables.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

define( 'LHC_DB_VERSION', '1.0.0' );

/**
 * Full table name.
 *
 * @param string $name consults|subscribers|messages.
 * @return string
 */
function lhc_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'lh_' . $name;
}

/**
 * Create or upgrade the tables.
 */
function lhc_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset = $wpdb->get_charset_collate();

	$consults    = lhc_table( 'consults' );
	$subscribers = lhc_table( 'subscribers' );
	$messages    = lhc_table( 'messages' );

	dbDelta(
		"CREATE TABLE {$consults} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			token char(32) NOT NULL DEFAULT '',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			name varchar(120) NOT NULL DEFAULT '',
			email varchar(190) NOT NULL DEFAULT '',
			phone varchar(40) NOT NULL DEFAULT '',
			consult_date date NOT NULL,
			slot varchar(20) NOT NULL DEFAULT '',
			format varchar(20) NOT NULL DEFAULT 'video',
			stage varchar(20) NOT NULL DEFAULT '',
			focus varchar(190) NOT NULL DEFAULT '',
			notes text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			confirmed_time varchar(120) NOT NULL DEFAULT '',
			meeting_link varchar(255) NOT NULL DEFAULT '',
			admin_note text NOT NULL,
			ip_hash char(64) NOT NULL DEFAULT '',
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			UNIQUE KEY token (token),
			KEY slot_lookup (consult_date,slot,status),
			KEY email (email),
			KEY user_id (user_id),
			KEY status (status)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$subscribers} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL DEFAULT '',
			status varchar(20) NOT NULL DEFAULT 'subscribed',
			source varchar(40) NOT NULL DEFAULT '',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			ip_hash char(64) NOT NULL DEFAULT '',
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			unsubscribed_at datetime DEFAULT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY status (status)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$messages} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			name varchar(120) NOT NULL DEFAULT '',
			email varchar(190) NOT NULL DEFAULT '',
			topic varchar(30) NOT NULL DEFAULT '',
			order_ref varchar(40) NOT NULL DEFAULT '',
			product_id bigint(20) unsigned NOT NULL DEFAULT 0,
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			admin_note text NOT NULL,
			ip_hash char(64) NOT NULL DEFAULT '',
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email),
			KEY created_at (created_at)
		) {$charset};"
	);

	lhc_db_migrate_legacy();
	update_option( 'lhc_db_version', LHC_DB_VERSION, false );
}

/**
 * Move consults/subscribers that older versions stored as post types into the tables.
 * Safe to run repeatedly: migrated posts are deleted afterwards.
 */
function lhc_db_migrate_legacy() {
	global $wpdb;

	$consult_ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'lh_consult'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $consult_ids as $pid ) {
		$m    = function ( $k ) use ( $pid ) {
			return (string) get_post_meta( $pid, '_lh_' . $k, true );
		};
		$post = get_post( $pid );
		$date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $m( 'date' ) ) ? $m( 'date' ) : substr( $post->post_date, 0, 10 );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			lhc_table( 'consults' ),
			array(
				'token'          => wp_generate_password( 32, false ),
				'name'           => $m( 'name' ),
				'email'          => $m( 'email' ),
				'phone'          => $m( 'phone' ),
				'consult_date'   => $date,
				'slot'           => $m( 'slot' ),
				'format'         => $m( 'format' ) ? $m( 'format' ) : 'video',
				'stage'          => $m( 'stage' ),
				'focus'          => implode( ',', (array) get_post_meta( $pid, '_lh_focus', true ) ),
				'notes'          => $m( 'notes' ),
				'status'         => $m( 'status' ) ? $m( 'status' ) : 'new',
				'confirmed_time' => $m( 'confirmed_time' ),
				'meeting_link'   => $m( 'meeting_link' ),
				'admin_note'     => '',
				'created_at'     => $post->post_date_gmt,
				'updated_at'     => $post->post_modified_gmt,
			)
		);
		wp_delete_post( $pid, true );
	}

	$sub_rows = $wpdb->get_results( "SELECT ID, post_title, post_date_gmt FROM {$wpdb->posts} WHERE post_type = 'lh_subscriber'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $sub_rows as $row ) {
		$email = sanitize_email( $row->post_title );
		if ( is_email( $email ) ) {
			$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$wpdb->prepare(
					'INSERT IGNORE INTO ' . lhc_table( 'subscribers' ) . ' (email, status, source, created_at) VALUES (%s, %s, %s, %s)', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					strtolower( $email ),
					'subscribed',
					'legacy',
					$row->post_date_gmt
				)
			);
		}
		wp_delete_post( $row->ID, true );
	}
}

/**
 * Upgrade check. Runs on admin_init (cheap option compare) so a front-end request
 * never pulls in the upgrade API.
 */
add_action(
	'admin_init',
	function () {
		if ( get_option( 'lhc_db_version' ) !== LHC_DB_VERSION ) {
			lhc_db_install();
		}
	}
);

/**
 * Do the tables exist? (Front-end handlers bail gracefully if not.)
 *
 * @return bool
 */
function lhc_db_ready() {
	return (bool) get_option( 'lhc_db_version' );
}

/**
 * Privacy-friendly visitor fingerprint for rate limiting (never stores the raw IP).
 *
 * @return string
 */
function lhc_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
}

/**
 * Simple per-visitor rate limit.
 *
 * @param string $bucket Action name.
 * @param int    $max    Allowed hits per window.
 * @param int    $window Seconds.
 * @return bool True when the visitor is over the limit.
 */
function lhc_rate_limited( $bucket, $max = 3, $window = 600 ) {
	$key  = 'lhc_rl_' . $bucket . '_' . substr( lhc_ip_hash(), 0, 20 );
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) {
		return true;
	}
	set_transient( $key, $hits + 1, $window );
	return false;
}

/**
 * Safe redirect target for front-end forms. wp_get_referer() returns false when a form
 * posts back to its own page, so prefer an explicit field, then the raw referer.
 *
 * @return string
 */
function lhc_form_return_url() {
	$url = '';
	if ( ! empty( $_POST['lh_return'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$url = esc_url_raw( wp_unslash( $_POST['lh_return'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	} elseif ( wp_get_raw_referer() ) {
		$url = wp_get_raw_referer();
	}
	return wp_validate_redirect( $url, home_url( '/' ) );
}
