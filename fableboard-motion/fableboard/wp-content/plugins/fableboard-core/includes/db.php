<?php
/**
 * Custom database tables for Fableboard.
 *
 *  {prefix}fableboard_bookings     Game Table reservations (one table, one booking per slot).
 *  {prefix}fableboard_messages     Contact form messages.
 *  {prefix}fableboard_subscribers  Newsletter ("Table Talk") sign-ups.
 *
 * The schema is versioned by the `fableboard_db_version` option and upgraded
 * with dbDelta() whenever the code version is newer than the stored one.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FABLEBOARD_DB_VERSION', '1.0.0' );

function fableboard_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'fableboard_' . $name;
}

function fableboard_db_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset  = $wpdb->get_charset_collate();
	$bookings = fableboard_table( 'bookings' );
	$messages = fableboard_table( 'messages' );
	$subs     = fableboard_table( 'subscribers' );

	dbDelta(
		"CREATE TABLE $bookings (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  reference varchar(16) NOT NULL,
  name varchar(120) NOT NULL,
  email varchar(190) NOT NULL,
  phone varchar(40) NOT NULL DEFAULT '',
  group_size tinyint(3) unsigned NOT NULL DEFAULT 2,
  booking_date date NOT NULL,
  time_slot char(5) NOT NULL,
  session_type varchar(20) NOT NULL DEFAULT 'open',
  game_note text NULL,
  status varchar(20) NOT NULL DEFAULT 'pending',
  admin_note text NULL,
  user_id bigint(20) unsigned NOT NULL DEFAULT 0,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY reference (reference),
  KEY slot (booking_date,time_slot),
  KEY status (status),
  KEY email (email),
  KEY user_id (user_id)
) $charset;"
	);

	dbDelta(
		"CREATE TABLE $messages (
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
		"CREATE TABLE $subs (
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

	fableboard_db_migrate_legacy_bookings();
	update_option( 'fableboard_db_version', FABLEBOARD_DB_VERSION );
}

/**
 * Version 1.0.0 of the plugin stored booking requests as `fableboard_booking`
 * posts. Move any that exist into the bookings table (as pending requests with
 * no date yet) and trash the posts.
 */
function fableboard_db_migrate_legacy_bookings() {
	global $wpdb;
	$posts = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_title, post_content, post_date FROM {$wpdb->posts} WHERE post_type = %s AND post_status <> 'trash'", 'fableboard_booking' ) );
	foreach ( $posts as $post ) {
		$name = trim( preg_replace( '/\s+—\s+\d{4}-\d{2}-\d{2}.*$/u', '', $post->post_title ) );
		$wpdb->insert(
			fableboard_table( 'bookings' ),
			array(
				'reference'    => fableboard_new_booking_reference(),
				'name'         => $name ? $name : 'Guest',
				'email'        => (string) get_post_meta( $post->ID, '_fableboard_email', true ),
				'group_size'   => max( 1, (int) get_post_meta( $post->ID, '_fableboard_group', true ) ),
				'booking_date' => substr( $post->post_date, 0, 10 ),
				'time_slot'    => '00:00',
				'game_note'    => $post->post_content,
				'status'       => 'pending',
				'admin_note'   => 'Imported from the old booking requests (no date or time was asked for).',
				'created_at'   => $post->post_date,
				'updated_at'   => current_time( 'mysql' ),
			)
		);
		wp_trash_post( $post->ID );
	}
}

function fableboard_db_maybe_upgrade() {
	if ( get_option( 'fableboard_db_version' ) !== FABLEBOARD_DB_VERSION ) {
		fableboard_db_install();
	}
}
add_action( 'plugins_loaded', 'fableboard_db_maybe_upgrade' );
