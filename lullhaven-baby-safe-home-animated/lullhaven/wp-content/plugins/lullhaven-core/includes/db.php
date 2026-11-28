<?php
/**
 * Custom tables for Lullhaven Core.
 *
 * - {prefix}lh_consults    Free safety-consult bookings (one row per request).
 * - {prefix}lh_subscribers Newsletter list with unsubscribe tokens.
 * - {prefix}lh_messages    Contact-form inbox.
 *
 * Schema changes bump LHC_DB_VERSION; the upgrade runs on `init` (not plugins_loaded,
 * which would pull wp-admin upgrade code into every front-end request too early).
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

define( 'LHC_DB_VERSION', '1.0.0' );

/**
 * Table name helper.
 *
 * @param string $name consults|subscribers|messages.
 * @return string
 */
function lhc_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'lh_' . $name;
}

/**
 * Create / update the tables.
 */
function lhc_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$charset = $wpdb->get_charset_collate();

	dbDelta(
		'CREATE TABLE ' . lhc_table( 'consults' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			name varchar(190) NOT NULL DEFAULT '',
			email varchar(190) NOT NULL DEFAULT '',
			phone varchar(50) NOT NULL DEFAULT '',
			consult_date date NOT NULL,
			slot varchar(20) NOT NULL DEFAULT '',
			format varchar(20) NOT NULL DEFAULT 'video',
			stage varchar(20) NOT NULL DEFAULT '',
			focus varchar(255) NOT NULL DEFAULT '',
			notes text NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			confirmed_time varchar(120) NOT NULL DEFAULT '',
			meeting_link varchar(255) NOT NULL DEFAULT '',
			admin_note text NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY date_slot (consult_date,slot),
			KEY email (email),
			KEY user_id (user_id),
			KEY status (status)
		) $charset;"
	);

	dbDelta(
		'CREATE TABLE ' . lhc_table( 'subscribers' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			email varchar(190) NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'subscribed',
			source varchar(40) NOT NULL DEFAULT '',
			token char(32) NOT NULL DEFAULT '',
			ip_hash char(32) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			unsubscribed_at datetime NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY token (token),
			KEY status (status)
		) $charset;"
	);

	dbDelta(
		'CREATE TABLE ' . lhc_table( 'messages' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			name varchar(190) NOT NULL DEFAULT '',
			email varchar(190) NOT NULL DEFAULT '',
			topic varchar(20) NOT NULL DEFAULT 'other',
			order_ref varchar(40) NOT NULL DEFAULT '',
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'unread',
			ip_hash char(32) NOT NULL DEFAULT '',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email)
		) $charset;"
	);

	lhc_db_migrate_legacy_posts();
	update_option( 'lhc_db_version', LHC_DB_VERSION, false );
	update_option( 'lhc_flush_rewrites', 1, false );
}

/**
 * Version check — runs late on init so endpoints are registered before a rewrite flush.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'lhc_db_version' ) !== LHC_DB_VERSION ) {
			lhc_db_install();
		}
		if ( get_option( 'lhc_flush_rewrites' ) ) {
			delete_option( 'lhc_flush_rewrites' );
			flush_rewrite_rules( false );
		}
	},
	99
);

/**
 * Move any requests/subscribers stored by v1.0 (private post types) into the tables.
 */
function lhc_db_migrate_legacy_posts() {
	global $wpdb;
	$now = current_time( 'mysql', true );

	$consults = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'lh_consult'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $consults as $pid ) {
		$m    = function ( $k ) use ( $pid ) {
			return (string) get_post_meta( $pid, '_lh_' . $k, true );
		};
		$date = $m( 'date' );
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			lhc_table( 'consults' ),
			array(
				'name'           => $m( 'name' ),
				'email'          => $m( 'email' ),
				'phone'          => $m( 'phone' ),
				'consult_date'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : gmdate( 'Y-m-d' ),
				'slot'           => $m( 'slot' ),
				'format'         => $m( 'format' ),
				'stage'          => $m( 'stage' ),
				'focus'          => implode( ',', (array) get_post_meta( $pid, '_lh_focus', true ) ),
				'notes'          => $m( 'notes' ),
				'status'         => $m( 'status' ) ? $m( 'status' ) : 'new',
				'confirmed_time' => $m( 'confirmed_time' ),
				'meeting_link'   => $m( 'meeting_link' ),
				'created_at'     => get_post_field( 'post_date_gmt', $pid ),
				'updated_at'     => $now,
			)
		);
		wp_delete_post( $pid, true );
	}

	$subs = $wpdb->get_results( "SELECT ID, post_title, post_date_gmt FROM {$wpdb->posts} WHERE post_type = 'lh_subscriber'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $subs as $s ) {
		if ( is_email( $s->post_title ) ) {
			$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$wpdb->prepare(
					'INSERT IGNORE INTO ' . lhc_table( 'subscribers' ) . ' (email, status, source, token, created_at) VALUES (%s, %s, %s, %s, %s)', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					strtolower( $s->post_title ),
					'subscribed',
					'legacy',
					wp_generate_password( 32, false ),
					$s->post_date_gmt
				)
			);
		}
		wp_delete_post( $s->ID, true );
	}
}

/**
 * Privacy-friendly visitor fingerprint for rate limiting (never stores the raw IP).
 *
 * @return string
 */
function lhc_ip_hash() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return md5( $ip . wp_salt( 'nonce' ) );
}

/**
 * Simple sliding rate limit: max $max hits per $window seconds per visitor and bucket.
 *
 * @param string $bucket Name.
 * @param int    $max    Allowed hits.
 * @param int    $window Seconds.
 * @return bool True when the visitor is over the limit.
 */
function lhc_rate_limited( $bucket, $max = 3, $window = 600 ) {
	$key  = 'lhc_rl_' . $bucket . '_' . lhc_ip_hash();
	$hits = (int) get_transient( $key );
	if ( $hits >= $max ) {
		return true;
	}
	set_transient( $key, $hits + 1, $window );
	return false;
}

/**
 * Remove every row a person's email owns (WP privacy eraser) and export it (exporter).
 */
add_filter(
	'wp_privacy_personal_data_exporters',
	function ( $exporters ) {
		$exporters['lullhaven-core'] = array(
			'exporter_friendly_name' => __( 'Lullhaven consults, messages & newsletter', 'lullhaven-core' ),
			'callback'               => function ( $email ) {
				global $wpdb;
				$data = array();
				foreach ( array( 'consults', 'messages', 'subscribers' ) as $t ) {
					$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . lhc_table( $t ) . ' WHERE email = %s', $email ), ARRAY_A ); // phpcs:ignore
					foreach ( $rows as $row ) {
						unset( $row['ip_hash'], $row['token'] );
						$item = array();
						foreach ( $row as $k => $v ) {
							$item[] = array(
								'name'  => $k,
								'value' => (string) $v,
							);
						}
						$data[] = array(
							'group_id'    => 'lullhaven-' . $t,
							'group_label' => 'Lullhaven ' . $t,
							'item_id'     => $t . '-' . $row['id'],
							'data'        => $item,
						);
					}
				}
				return array(
					'data' => $data,
					'done' => true,
				);
			},
		);
		return $exporters;
	}
);

add_filter(
	'wp_privacy_personal_data_erasers',
	function ( $erasers ) {
		$erasers['lullhaven-core'] = array(
			'eraser_friendly_name' => __( 'Lullhaven consults, messages & newsletter', 'lullhaven-core' ),
			'callback'             => function ( $email ) {
				global $wpdb;
				$n = 0;
				foreach ( array( 'consults', 'messages', 'subscribers' ) as $t ) {
					$n += (int) $wpdb->delete( lhc_table( $t ), array( 'email' => $email ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				}
				return array(
					'items_removed'  => $n > 0,
					'items_retained' => false,
					'messages'       => array(),
					'done'           => true,
				);
			},
		);
		return $erasers;
	}
);
