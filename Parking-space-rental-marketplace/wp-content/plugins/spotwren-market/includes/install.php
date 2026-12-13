<?php
/**
 * Tables, pages and reference terms.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Table name.
 *
 * @param string $name bookings|messages|reviews|reports.
 * @return string
 */
function spw_table( $name ) {
	global $wpdb;
	return $wpdb->prefix . 'spw_' . $name;
}

/**
 * Create or upgrade tables.
 */
function spw_install_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta(
		'CREATE TABLE ' . spw_table( 'bookings' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			space_id bigint(20) unsigned NOT NULL,
			host_id bigint(20) unsigned NOT NULL,
			driver_id bigint(20) unsigned NOT NULL,
			mode varchar(10) NOT NULL,
			units smallint(5) unsigned NOT NULL DEFAULT 1,
			start_at datetime NOT NULL,
			end_at datetime NOT NULL,
			rate decimal(10,2) NOT NULL DEFAULT 0,
			subtotal decimal(10,2) NOT NULL DEFAULT 0,
			driver_fee decimal(10,2) NOT NULL DEFAULT 0,
			host_fee decimal(10,2) NOT NULL DEFAULT 0,
			total decimal(10,2) NOT NULL DEFAULT 0,
			vehicle varchar(80) NOT NULL DEFAULT '',
			plate varchar(20) NOT NULL DEFAULT '',
			note text NULL,
			status varchar(20) NOT NULL DEFAULT 'requested',
			instant tinyint(1) unsigned NOT NULL DEFAULT 0,
			cancelled_by bigint(20) unsigned NOT NULL DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY space_time (space_id, start_at, end_at),
			KEY driver_id (driver_id),
			KEY host_id (host_id),
			KEY status (status)
		) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . spw_table( 'messages' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			thread varchar(40) NOT NULL,
			space_id bigint(20) unsigned NOT NULL DEFAULT 0,
			booking_id bigint(20) unsigned NOT NULL DEFAULT 0,
			sender_id bigint(20) unsigned NOT NULL DEFAULT 0,
			recipient_id bigint(20) unsigned NOT NULL,
			body text NOT NULL,
			kind varchar(12) NOT NULL DEFAULT 'text',
			created_at datetime NOT NULL,
			read_at datetime DEFAULT NULL,
			PRIMARY KEY  (id),
			KEY thread (thread),
			KEY recipient_unread (recipient_id, read_at),
			KEY sender_id (sender_id)
		) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . spw_table( 'reviews' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			booking_id bigint(20) unsigned NOT NULL DEFAULT 0,
			space_id bigint(20) unsigned NOT NULL,
			host_id bigint(20) unsigned NOT NULL,
			driver_id bigint(20) unsigned NOT NULL,
			rating tinyint(1) unsigned NOT NULL,
			access_rating tinyint(1) unsigned NOT NULL DEFAULT 0,
			body text NOT NULL,
			reply text NULL,
			status varchar(12) NOT NULL DEFAULT 'pending',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY booking_id (booking_id),
			KEY space_status (space_id, status),
			KEY host_status (host_id, status)
		) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . spw_table( 'reports' ) . " (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			object_type varchar(12) NOT NULL,
			object_id bigint(20) unsigned NOT NULL,
			reporter_id bigint(20) unsigned NOT NULL DEFAULT 0,
			reason varchar(30) NOT NULL,
			details text NULL,
			status varchar(12) NOT NULL DEFAULT 'open',
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY object (object_type, object_id)
		) $c;"
	);

	update_option( 'spw_db_version', SPW_DB );
}

/**
 * Seed area, type and feature terms.
 */
function spw_seed_terms() {
	foreach ( spw_areas() as $slug => $a ) {
		if ( ! term_exists( $slug, 'spw_area' ) ) {
			wp_insert_term( $a['name'], 'spw_area', array( 'slug' => $slug, 'description' => $a['blurb'] ) );
		}
	}
	foreach ( spw_types() as $slug => $name ) {
		if ( ! term_exists( $slug, 'spw_type' ) ) {
			wp_insert_term( $name, 'spw_type', array( 'slug' => $slug ) );
		}
	}
	foreach ( spw_features() as $slug => $name ) {
		if ( ! term_exists( $slug, 'spw_feature' ) ) {
			wp_insert_term( $name, 'spw_feature', array( 'slug' => $slug ) );
		}
	}
}

/**
 * Create the plugin pages once; existing pages are kept.
 */
function spw_create_pages() {
	foreach ( spw_pages() as $key => $p ) {
		$id = (int) get_option( 'spw_page_' . $key );
		if ( $id && get_post( $id ) && 'trash' !== get_post_status( $id ) ) {
			continue;
		}
		$existing = get_page_by_path( $p['slug'] );
		if ( $existing ) {
			$id = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $p['title'],
					'post_name'    => $p['slug'],
					'post_content' => $p['content'] ?? '',
					'comment_status' => 'closed',
				)
			);
		}
		if ( $id && ! is_wp_error( $id ) ) {
			update_option( 'spw_page_' . $key, (int) $id );
			if ( ! empty( $p['template'] ) ) {
				update_post_meta( $id, '_wp_page_template', $p['template'] );
			}
		}
	}
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) get_option( 'spw_page_home' ) );
		update_option( 'page_for_posts', (int) get_option( 'spw_page_journal' ) );
	}
	$terms = (int) get_option( 'spw_page_terms' );
	if ( $terms && '' === get_post_field( 'post_content', $terms ) ) {
		wp_update_post(
			array(
				'ID'           => $terms,
				'post_content' => spw_default_rules(),
			)
		);
	}
}

/**
 * Starter marketplace rules text for operators to edit.
 *
 * @return string
 */
function spw_default_rules() {
	return '<!-- wp:paragraph --><p>' . esc_html__( 'These starter rules describe how Parkluma works. Replace them with terms reviewed for your city before taking real bookings.', 'spotwren' ) . '</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Hosts', 'spotwren' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:list --><ul><li>' . esc_html__( 'List only spaces you own or have written permission to rent out, and follow your building, HOA and city rules.', 'spotwren' ) . '</li><li>' . esc_html__( 'Describe the space accurately, including height limits, access hours and the largest vehicle it fits.', 'spotwren' ) . '</li><li>' . esc_html__( 'Keep the bay clear for confirmed bookings. Repeated no-shows lead to removal.', 'spotwren' ) . '</li></ul><!-- /wp:list -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Drivers', 'spotwren' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:list --><ul><li>' . esc_html__( 'Park only in the booked bay, inside the booked times, with the vehicle and plate given at booking.', 'spotwren' ) . '</li><li>' . esc_html__( 'Overstays may be charged at the host’s rate. Never block driveways, garages or alleys of neighbors.', 'spotwren' ) . '</li></ul><!-- /wp:list -->'
		. '<!-- wp:heading --><h2>' . esc_html__( 'Moderation', 'spotwren' ) . '</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>' . esc_html__( 'Every new listing and every edit is reviewed before it is public. Reviews come only from completed bookings and are moderated. Anyone can report a listing or review.', 'spotwren' ) . '</p><!-- /wp:paragraph -->';
}
