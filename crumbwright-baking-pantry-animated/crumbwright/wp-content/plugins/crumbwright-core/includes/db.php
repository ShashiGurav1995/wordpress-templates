<?php
/**
 * Custom database tables: newsletter subscribers and customer messages.
 *
 * Tables are created/updated with dbDelta whenever `crumbwright_db_version`
 * differs from CRUMBWRIGHT_CORE_DB_VERSION, so an existing install upgrades
 * on the next request without needing re-activation.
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
 * Create or upgrade the tables.
 */
function crumbwright_core_install_db() {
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
			source varchar(40) NOT NULL DEFAULT 'form',
			status varchar(20) NOT NULL DEFAULT 'subscribed',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			updated_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			UNIQUE KEY email (email),
			KEY status (status),
			KEY created_at (created_at)
		) {$charset};"
	);

	dbDelta(
		"CREATE TABLE {$msgs} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(120) NOT NULL DEFAULT '',
			email varchar(190) NOT NULL,
			topic varchar(40) NOT NULL DEFAULT 'general',
			order_ref varchar(40) NOT NULL DEFAULT '',
			message text NOT NULL,
			status varchar(20) NOT NULL DEFAULT 'new',
			user_id bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
			PRIMARY KEY  (id),
			KEY status (status),
			KEY email (email),
			KEY created_at (created_at)
		) {$charset};"
	);

	crumbwright_core_migrate_subscriber_option();
	update_option( 'crumbwright_db_version', CRUMBWRIGHT_CORE_DB_VERSION, false );
}

/**
 * Move sign-ups from the legacy `crumbwright_subscribers` option into the table.
 * The option is kept (renamed) as a backup rather than deleted.
 */
function crumbwright_core_migrate_subscriber_option() {
	global $wpdb;
	$legacy = get_option( 'crumbwright_subscribers', null );
	if ( ! is_array( $legacy ) ) {
		return;
	}
	foreach ( $legacy as $row ) {
		if ( empty( $row['email'] ) || ! is_email( $row['email'] ) ) {
			continue;
		}
		$date = ! empty( $row['date'] ) ? $row['date'] : current_time( 'mysql' );
		$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				'INSERT IGNORE INTO ' . crumbwright_core_table( 'subscribers' ) . ' (email, interest, source, status, created_at, updated_at) VALUES (%s, %s, %s, %s, %s, %s)', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				strtolower( $row['email'] ),
				isset( $row['interest'] ) ? $row['interest'] : '',
				'legacy',
				'subscribed',
				$date,
				$date
			)
		);
	}
	update_option( 'crumbwright_subscribers_migrated', $legacy, false );
	delete_option( 'crumbwright_subscribers' );
}

/**
 * Upgrade check on every load (cheap: one autoloaded option).
 */
function crumbwright_core_maybe_install_db() {
	if ( get_option( 'crumbwright_db_version' ) !== CRUMBWRIGHT_CORE_DB_VERSION ) {
		crumbwright_core_install_db();
	}
}
add_action( 'plugins_loaded', 'crumbwright_core_maybe_install_db', 5 );

/**
 * Add (or re-subscribe) an email.
 *
 * @param string $email    Email.
 * @param string $interest Interest key.
 * @param string $source   Where it came from (form, checkout, legacy).
 * @return bool True when this is a new subscriber.
 */
function crumbwright_core_add_subscriber( $email, $interest = '', $source = 'form' ) {
	global $wpdb;
	$table = crumbwright_core_table( 'subscribers' );
	$email = strtolower( sanitize_email( $email ) );
	if ( ! is_email( $email ) ) {
		return false;
	}
	$now      = current_time( 'mysql' );
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$table} WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB
	if ( $existing ) {
		$data = array(
			'status'     => 'subscribed',
			'updated_at' => $now,
		);
		if ( $interest ) {
			$data['interest'] = $interest;
		}
		$wpdb->update( $table, $data, array( 'id' => $existing->id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return 'subscribed' !== $existing->status;
	}
	$user = get_user_by( 'email', $email );
	return (bool) $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array(
			'email'      => $email,
			'interest'   => substr( sanitize_key( $interest ), 0, 40 ),
			'source'     => substr( sanitize_key( $source ), 0, 40 ),
			'status'     => 'subscribed',
			'user_id'    => $user ? $user->ID : 0,
			'created_at' => $now,
			'updated_at' => $now,
		)
	);
}

/**
 * Subscriber rows.
 *
 * @param string $status subscribed|unsubscribed|'' for all.
 * @param int    $limit  0 = no limit.
 * @return array
 */
function crumbwright_core_get_subscribers( $status = 'subscribed', $limit = 0 ) {
	global $wpdb;
	$table = crumbwright_core_table( 'subscribers' );
	$sql   = "SELECT * FROM {$table}";
	if ( $status ) {
		$sql .= $wpdb->prepare( ' WHERE status = %s', $status );
	}
	$sql .= ' ORDER BY created_at DESC';
	if ( $limit ) {
		$sql .= $wpdb->prepare( ' LIMIT %d', $limit );
	}
	return $wpdb->get_results( $sql, ARRAY_A ); // phpcs:ignore WordPress.DB
}

/**
 * Count rows.
 *
 * @param string $which  subscribers|messages.
 * @param string $status Status filter or ''.
 * @return int
 */
function crumbwright_core_count( $which, $status = '' ) {
	global $wpdb;
	$table = crumbwright_core_table( $which );
	if ( $status ) {
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $status ) ); // phpcs:ignore WordPress.DB
	}
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB
}

/**
 * Contact topics.
 *
 * @return array
 */
function crumbwright_core_contact_topics() {
	return array(
		'order'     => __( 'An order I placed', 'crumbwright-core' ),
		'promise'   => __( 'Bake-Happy Promise (replace / refund)', 'crumbwright-core' ),
		'product'   => __( 'An ingredient question', 'crumbwright-core' ),
		'wholesale' => __( 'Wholesale & bakery accounts', 'crumbwright-core' ),
		'general'   => __( 'Something else', 'crumbwright-core' ),
	);
}

/**
 * Save a contact message.
 *
 * @param array $data name, email, topic, order_ref, message.
 * @return int Insert id (0 on failure).
 */
function crumbwright_core_add_message( $data ) {
	global $wpdb;
	$topics = crumbwright_core_contact_topics();
	$ok     = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		crumbwright_core_table( 'messages' ),
		array(
			'name'       => substr( sanitize_text_field( $data['name'] ), 0, 120 ),
			'email'      => strtolower( sanitize_email( $data['email'] ) ),
			'topic'      => isset( $topics[ $data['topic'] ] ) ? $data['topic'] : 'general',
			'order_ref'  => substr( preg_replace( '/[^0-9A-Za-z\-#]/', '', (string) $data['order_ref'] ), 0, 40 ),
			'message'    => sanitize_textarea_field( $data['message'] ),
			'status'     => 'new',
			'user_id'    => get_current_user_id(),
			'created_at' => current_time( 'mysql' ),
		)
	);
	return $ok ? (int) $wpdb->insert_id : 0;
}
