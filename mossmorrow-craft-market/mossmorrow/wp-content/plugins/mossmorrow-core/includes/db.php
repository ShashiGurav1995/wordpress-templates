<?php
/**
 * Custom database tables for Mossmorrow.
 *
 *  {prefix}mm_workshops     Workshop sessions (a dated class with a price and a seat limit).
 *  {prefix}mm_bookings      Seat bookings for a workshop session.
 *  {prefix}mm_messages      Contact form messages.
 *  {prefix}mm_subscribers   Newsletter ("The Making Letter") sign-ups.
 *  {prefix}mm_applications  "Sell with us" maker applications.
 *
 * The schema is versioned by the `mossmorrow_db_version` option and upgraded
 * with dbDelta() whenever the code version is newer than the stored one.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOSSMORROW_DB_VERSION', '1.0.0' );

function mossmorrow_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'mm_' . $name;
}

function mossmorrow_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset = $wpdb->get_charset_collate();
	$t       = array(
		'workshops'    => mossmorrow_table( 'workshops' ),
		'bookings'     => mossmorrow_table( 'bookings' ),
		'messages'     => mossmorrow_table( 'messages' ),
		'subscribers'  => mossmorrow_table( 'subscribers' ),
		'applications' => mossmorrow_table( 'applications' ),
	);

	dbDelta(
		"CREATE TABLE {$t['workshops']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  title varchar(160) NOT NULL,
  craft varchar(40) NOT NULL DEFAULT 'clay',
  maker_id bigint(20) unsigned NOT NULL DEFAULT 0,
  session_date date NOT NULL,
  start_time char(5) NOT NULL,
  duration_minutes smallint(5) unsigned NOT NULL DEFAULT 120,
  price decimal(10,2) NOT NULL DEFAULT 0.00,
  capacity smallint(5) unsigned NOT NULL DEFAULT 8,
  location varchar(160) NOT NULL DEFAULT '',
  description text NULL,
  status varchar(20) NOT NULL DEFAULT 'open',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY session_date (session_date),
  KEY status (status)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE {$t['bookings']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  reference varchar(16) NOT NULL,
  workshop_id bigint(20) unsigned NOT NULL DEFAULT 0,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  seats tinyint(3) unsigned NOT NULL DEFAULT 1,
  note text NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY reference (reference),
  KEY workshop_id (workshop_id),
  KEY status (status),
  KEY email (email),
  KEY user_id (user_id)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE {$t['messages']} (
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
		"CREATE TABLE {$t['subscribers']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  email varchar(190) NOT NULL,
  source varchar(40) NOT NULL DEFAULT 'footer',
  status varchar(20) NOT NULL DEFAULT 'subscribed',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY email (email),
  KEY status (status)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE {$t['applications']} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  studio varchar(160) NOT NULL,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  craft varchar(40) NOT NULL DEFAULT 'other',
  location varchar(160) NOT NULL DEFAULT '',
  website varchar(255) NOT NULL DEFAULT '',
  about text NOT NULL,
  status varchar(20) NOT NULL DEFAULT 'new',
  admin_note text NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY status (status),
  KEY email (email)
) $charset;"
	);

	mossmorrow_db_migrate_legacy_bookings();
	update_option( 'mossmorrow_db_version', MOSSMORROW_DB_VERSION );
}

/**
 * Version 1.0.0 stored workshop requests as `mossmorrow_booking` posts with a
 * free-text "workshop choice". Move any into the bookings table as pending
 * requests with no session yet, and trash the posts.
 */
function mossmorrow_db_migrate_legacy_bookings() {
	global $wpdb;
	$posts = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_title, post_content, post_date FROM {$wpdb->posts} WHERE post_type = %s AND post_status <> 'trash'", 'mossmorrow_booking' ) );
	foreach ( $posts as $post ) {
		$name = trim( preg_replace( '/\s+—\s+\d{4}-\d{2}-\d{2}.*$/u', '', $post->post_title ) );
		$wpdb->insert(
			mossmorrow_table( 'bookings' ),
			array(
				'reference'  => mossmorrow_new_reference(),
				'workshop_id'=> 0,
				'name'       => $name ? $name : 'Guest',
				'email'      => (string) get_post_meta( $post->ID, '_mossmorrow_email', true ),
				'seats'      => 1,
				'note'       => 'Requested: ' . $post->post_content,
				'status'     => 'pending',
				'admin_note' => 'Imported from the old workshop request form (no session was chosen).',
				'created_at' => $post->post_date,
				'updated_at' => current_time( 'mysql' ),
			)
		);
		wp_trash_post( $post->ID );
	}
}

function mossmorrow_db_maybe_upgrade() {
	if ( get_option( 'mossmorrow_db_version' ) !== MOSSMORROW_DB_VERSION ) {
		mossmorrow_db_install();
	}
}
add_action( 'admin_init', 'mossmorrow_db_maybe_upgrade' );

/** Short, readable booking reference such as MM-7KQ2PX. */
function mossmorrow_new_reference() {
	global $wpdb;
	$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	do {
		$ref = 'MM-';
		for ( $i = 0; $i < 6; $i++ ) {
			$ref .= $alphabet[ random_int( 0, strlen( $alphabet ) - 1 ) ];
		}
		$exists = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . mossmorrow_table( 'bookings' ) . ' WHERE reference = %s', $ref ) ); // phpcs:ignore
	} while ( $exists );
	return $ref;
}
