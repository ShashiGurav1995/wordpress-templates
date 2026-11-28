<?php
/**
 * Custom tables: Game Table bookings, contact messages and newsletter subscribers.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FABLEBOARD_DB_VERSION', '1.0.0' );

/**
 * Table names, keyed by short name.
 *
 * @return array<string,string>
 */
function fableboard_tables() {
	global $wpdb;
	return array(
		'bookings'    => $wpdb->prefix . 'fb_bookings',
		'messages'    => $wpdb->prefix . 'fb_messages',
		'subscribers' => $wpdb->prefix . 'fb_subscribers',
	);
}

/**
 * @param string $name bookings|messages|subscribers.
 */
function fableboard_table( $name ) {
	$t = fableboard_tables();
	return $t[ $name ];
}

/**
 * Create / upgrade tables with dbDelta. Safe to run repeatedly.
 */
function fableboard_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset = $wpdb->get_charset_collate();
	$t       = fableboard_tables();

	dbDelta(
		"CREATE TABLE {$t['bookings']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL DEFAULT '',
  email varchar(190) NOT NULL DEFAULT '',
  phone varchar(40) NOT NULL DEFAULT '',
  group_size tinyint(3) unsigned NOT NULL DEFAULT 2,
  booking_date date NOT NULL,
  time_slot varchar(5) NOT NULL DEFAULT '',
  note text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NOT NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY slot (booking_date,time_slot),
  KEY status (status),
  KEY email (email)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE {$t['messages']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  name varchar(120) NOT NULL DEFAULT '',
  email varchar(190) NOT NULL DEFAULT '',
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
		"CREATE TABLE {$t['subscribers']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL DEFAULT '',
  name varchar(120) NOT NULL DEFAULT '',
  source varchar(40) NOT NULL DEFAULT 'footer',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) $charset;"
	);

	fableboard_migrate_booking_posts();
	update_option( 'fableboard_db_version', FABLEBOARD_DB_VERSION );
}

/**
 * Run the installer when the stored schema version is behind (e.g. after a plugin update
 * copied over files without re-activation).
 */
function fableboard_db_maybe_upgrade() {
	if ( get_option( 'fableboard_db_version' ) !== FABLEBOARD_DB_VERSION ) {
		fableboard_db_install();
	}
}
add_action( 'plugins_loaded', 'fableboard_db_maybe_upgrade' );

/**
 * Version 1.0 of the plugin stored bookings as `fableboard_booking` posts. Move them into
 * the bookings table once, then delete the posts.
 */
function fableboard_migrate_booking_posts() {
	global $wpdb;
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'fableboard_booking' ) );
	foreach ( $ids as $id ) {
		$post  = get_post( $id );
		$name  = trim( preg_replace( '/\s+—\s+\d{4}-\d{2}-\d{2}.*$/u', '', $post->post_title ) );
		$group = (int) get_post_meta( $id, '_fableboard_group', true );
		$wpdb->insert(
			fableboard_table( 'bookings' ),
			array(
				'name'         => $name,
				'email'        => (string) get_post_meta( $id, '_fableboard_email', true ),
				'group_size'   => max( 1, min( 12, $group ? $group : 2 ) ),
				'booking_date' => get_date_from_gmt( $post->post_date_gmt, 'Y-m-d' ),
				'time_slot'    => '',
				'note'         => (string) $post->post_content,
				'status'       => 'pending',
				'admin_note'   => 'Imported from the old booking requests list.',
				'created_at'   => $post->post_date,
				'updated_at'   => current_time( 'mysql' ),
			)
		);
		wp_delete_post( $id, true );
	}
}

/* ------------------------------------------------------------------ *
 * Bookings
 * ------------------------------------------------------------------ */

/**
 * Booking statuses and their labels.
 */
function fableboard_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'fableboard' ),
		'confirmed' => __( 'Confirmed', 'fableboard' ),
		'completed' => __( 'Completed', 'fableboard' ),
		'cancelled' => __( 'Cancelled', 'fableboard' ),
	);
}

/**
 * @param array $data Validated booking fields.
 * @return int|false Insert ID.
 */
function fableboard_insert_booking( array $data ) {
	global $wpdb;
	$now = current_time( 'mysql' );
	$ok  = $wpdb->insert(
		fableboard_table( 'bookings' ),
		array(
			'name'         => $data['name'],
			'email'        => $data['email'],
			'phone'        => $data['phone'],
			'group_size'   => (int) $data['group_size'],
			'booking_date' => $data['booking_date'],
			'time_slot'    => $data['time_slot'],
			'note'         => $data['note'],
			'status'       => 'pending',
			'admin_note'   => '',
			'user_id'      => get_current_user_id(),
			'created_at'   => $now,
			'updated_at'   => $now,
		),
		array( '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s' )
	);
	return $ok ? (int) $wpdb->insert_id : false;
}

function fableboard_get_booking( $id ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ) );
}

/**
 * @param array $args status, from (Y-m-d), to, search, orderby, order, limit, offset.
 */
function fableboard_get_bookings( array $args = array() ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	list( $where, $params ) = fableboard_booking_where( $args );

	$orderby = in_array( $args['orderby'] ?? '', array( 'created_at', 'booking_date', 'name', 'status' ), true ) ? $args['orderby'] : 'booking_date';
	$order   = 'DESC' === strtoupper( $args['order'] ?? 'ASC' ) ? 'DESC' : 'ASC';
	$limit   = max( 1, (int) ( $args['limit'] ?? 50 ) );
	$offset  = max( 0, (int) ( $args['offset'] ?? 0 ) );

	$sql = "SELECT * FROM $table $where ORDER BY $orderby $order, time_slot $order, id $order LIMIT %d OFFSET %d";
	return $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $params, array( $limit, $offset ) ) ) );
}

function fableboard_count_bookings( array $args = array() ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	list( $where, $params ) = fableboard_booking_where( $args );
	$sql = "SELECT COUNT(*) FROM $table $where";
	return (int) ( $params ? $wpdb->get_var( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_var( $sql ) );
}

/**
 * Build a WHERE clause for booking queries.
 *
 * @return array{0:string,1:array}
 */
function fableboard_booking_where( array $args ) {
	global $wpdb;
	$clauses = array();
	$params  = array();
	if ( ! empty( $args['status'] ) ) {
		$statuses  = (array) $args['status'];
		$clauses[] = 'status IN (' . implode( ',', array_fill( 0, count( $statuses ), '%s' ) ) . ')';
		$params    = array_merge( $params, $statuses );
	}
	if ( ! empty( $args['from'] ) ) {
		$clauses[] = 'booking_date >= %s';
		$params[]  = $args['from'];
	}
	if ( ! empty( $args['to'] ) ) {
		$clauses[] = 'booking_date <= %s';
		$params[]  = $args['to'];
	}
	if ( ! empty( $args['search'] ) ) {
		$like      = '%' . $wpdb->esc_like( $args['search'] ) . '%';
		$clauses[] = '(name LIKE %s OR email LIKE %s OR phone LIKE %s)';
		array_push( $params, $like, $like, $like );
	}
	return array( $clauses ? 'WHERE ' . implode( ' AND ', $clauses ) : '', $params );
}

function fableboard_update_booking( $id, array $data ) {
	global $wpdb;
	$allowed = array_intersect_key( $data, array_flip( array( 'status', 'admin_note', 'booking_date', 'time_slot', 'group_size' ) ) );
	if ( ! $allowed ) {
		return false;
	}
	$allowed['updated_at'] = current_time( 'mysql' );
	return false !== $wpdb->update( fableboard_table( 'bookings' ), $allowed, array( 'id' => (int) $id ) );
}

function fableboard_delete_booking( $id ) {
	global $wpdb;
	return (bool) $wpdb->delete( fableboard_table( 'bookings' ), array( 'id' => (int) $id ), array( '%d' ) );
}

/**
 * Number of active (pending or confirmed) bookings per time slot on a date.
 *
 * @return array<string,int> slot => count.
 */
function fableboard_slot_usage( $date ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	$rows  = $wpdb->get_results(
		$wpdb->prepare( "SELECT time_slot, COUNT(*) AS n FROM $table WHERE booking_date = %s AND status IN ('pending','confirmed') GROUP BY time_slot", $date )
	);
	$usage = array();
	foreach ( $rows as $row ) {
		$usage[ $row->time_slot ] = (int) $row->n;
	}
	return $usage;
}

/* ------------------------------------------------------------------ *
 * Contact messages
 * ------------------------------------------------------------------ */

function fableboard_message_topics() {
	return array(
		'game-advice' => __( 'Help me pick a game', 'fableboard' ),
		'order'       => __( 'An order I placed', 'fableboard' ),
		'table'       => __( 'A Game Table booking', 'fableboard' ),
		'missing'     => __( 'Missing or damaged pieces', 'fableboard' ),
		'general'     => __( 'Something else', 'fableboard' ),
	);
}

function fableboard_insert_message( array $data ) {
	global $wpdb;
	$ok = $wpdb->insert(
		fableboard_table( 'messages' ),
		array(
			'name'         => $data['name'],
			'email'        => $data['email'],
			'topic'        => $data['topic'],
			'order_number' => $data['order_number'],
			'message'      => $data['message'],
			'status'       => 'new',
			'created_at'   => current_time( 'mysql' ),
		)
	);
	return $ok ? (int) $wpdb->insert_id : false;
}

function fableboard_get_messages( $status = '', $limit = 50, $offset = 0 ) {
	global $wpdb;
	$table = fableboard_table( 'messages' );
	if ( $status ) {
		return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE status = %s ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d", $status, $limit, $offset ) );
	}
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d", $limit, $offset ) );
}

function fableboard_count_messages( $status = '' ) {
	global $wpdb;
	$table = fableboard_table( 'messages' );
	if ( $status ) {
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE status = %s", $status ) );
	}
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table" );
}

function fableboard_set_message_status( $id, $status ) {
	global $wpdb;
	if ( ! in_array( $status, array( 'new', 'read', 'replied', 'archived' ), true ) ) {
		return false;
	}
	return false !== $wpdb->update( fableboard_table( 'messages' ), array( 'status' => $status ), array( 'id' => (int) $id ) );
}

function fableboard_delete_message( $id ) {
	global $wpdb;
	return (bool) $wpdb->delete( fableboard_table( 'messages' ), array( 'id' => (int) $id ), array( '%d' ) );
}

/* ------------------------------------------------------------------ *
 * Newsletter subscribers
 * ------------------------------------------------------------------ */

/**
 * Add or re-activate a subscriber.
 *
 * @return string 'new' | 'existing' | 'resubscribed' | 'error'
 */
function fableboard_add_subscriber( $email, $name = '', $source = 'footer' ) {
	global $wpdb;
	$table    = fableboard_table( 'subscribers' );
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM $table WHERE email = %s", $email ) );
	if ( $existing ) {
		if ( 'subscribed' === $existing->status ) {
			return 'existing';
		}
		$wpdb->update( $table, array( 'status' => 'subscribed' ), array( 'id' => $existing->id ) );
		return 'resubscribed';
	}
	$ok = $wpdb->insert(
		$table,
		array(
			'email'      => $email,
			'name'       => $name,
			'source'     => $source,
			'status'     => 'subscribed',
			'created_at' => current_time( 'mysql' ),
		)
	);
	return $ok ? 'new' : 'error';
}

function fableboard_get_subscribers( $status = '', $limit = 100, $offset = 0 ) {
	global $wpdb;
	$table = fableboard_table( 'subscribers' );
	if ( $status ) {
		return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE status = %s ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d", $status, $limit, $offset ) );
	}
	return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d", $limit, $offset ) );
}

function fableboard_count_subscribers( $status = 'subscribed' ) {
	global $wpdb;
	$table = fableboard_table( 'subscribers' );
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE status = %s", $status ) );
}

function fableboard_set_subscriber_status( $id, $status ) {
	global $wpdb;
	if ( ! in_array( $status, array( 'subscribed', 'unsubscribed' ), true ) ) {
		return false;
	}
	return false !== $wpdb->update( fableboard_table( 'subscribers' ), array( 'status' => $status ), array( 'id' => (int) $id ) );
}

function fableboard_delete_subscriber( $id ) {
	global $wpdb;
	return (bool) $wpdb->delete( fableboard_table( 'subscribers' ), array( 'id' => (int) $id ), array( '%d' ) );
}
