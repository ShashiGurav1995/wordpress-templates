<?php
/**
 * Booking engine: quotes, availability, instant book and requests.
 *
 * Statuses: requested → confirmed | declined | expired; confirmed → cancelled | completed.
 * "expired" and "completed" are derived from time, see spw_booking_status().
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Number of confirmed bookings overlapping an interval.
 *
 * @param int    $space_id Space.
 * @param string $start    MySQL datetime.
 * @param string $end      MySQL datetime.
 * @param int    $exclude  Booking ID to ignore.
 * @return int
 */
function spw_overlaps( $space_id, $start, $end, $exclude = 0 ) {
	global $wpdb;
	return (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			'SELECT COUNT(*) FROM ' . spw_table( 'bookings' ) . " WHERE space_id = %d AND status = 'confirmed' AND start_at < %s AND end_at > %s AND id <> %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$space_id,
			$end,
			$start,
			$exclude
		)
	);
}

/**
 * Whether a bay is free for an interval.
 *
 * @param int    $space_id Space.
 * @param string $start    MySQL datetime.
 * @param string $end      MySQL datetime.
 * @param int    $exclude  Booking to ignore.
 * @return bool
 */
function spw_is_free( $space_id, $start, $end, $exclude = 0 ) {
	$cap = max( 1, (int) get_post_meta( $space_id, '_spw_capacity', true ) );
	return spw_overlaps( $space_id, $start, $end, $exclude ) < $cap;
}

/**
 * Serialise competing decisions on one space with a MySQL named lock.
 *
 * @param int  $space_id Space.
 * @param bool $release  Release instead of acquire.
 * @return bool
 */
function spw_lock( $space_id, $release = false ) {
	global $wpdb;
	$name = $wpdb->prefix . 'spw_space_' . (int) $space_id;
	if ( $release ) {
		return (bool) $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	return (bool) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $name ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}

/**
 * Get a booking row.
 *
 * @param int $id Booking ID.
 * @return object|null
 */
function spw_get_booking( $id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'bookings' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB
}

/**
 * Status after applying time: requests past their start expire, confirmed past their end complete.
 *
 * @param object $b Booking row.
 * @return string
 */
function spw_booking_status( $b ) {
	$now = spw_now();
	if ( 'requested' === $b->status && $b->start_at <= $now ) {
		return 'expired';
	}
	if ( 'confirmed' === $b->status && $b->end_at <= $now ) {
		return 'completed';
	}
	if ( 'confirmed' === $b->status && $b->start_at <= $now ) {
		return 'active';
	}
	return $b->status;
}

/**
 * Status labels.
 *
 * @return array<string,string>
 */
function spw_status_labels() {
	return array(
		'requested' => __( 'Awaiting host', 'spotwren' ),
		'confirmed' => __( 'Confirmed', 'spotwren' ),
		'active'    => __( 'Parked now', 'spotwren' ),
		'completed' => __( 'Completed', 'spotwren' ),
		'declined'  => __( 'Declined', 'spotwren' ),
		'expired'   => __( 'Expired', 'spotwren' ),
		'cancelled' => __( 'Cancelled', 'spotwren' ),
	);
}

/**
 * Bookings for a user.
 *
 * @param int    $user_id User.
 * @param string $as      driver|host.
 * @param int    $limit   Max rows.
 * @return object[]
 */
function spw_user_bookings( $user_id, $as = 'driver', $limit = 100 ) {
	global $wpdb;
	$col = 'host' === $as ? 'host_id' : 'driver_id';
	return (array) $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'bookings' ) . " WHERE {$col} = %d ORDER BY start_at DESC LIMIT %d", $user_id, $limit ) ); // phpcs:ignore WordPress.DB
}

/**
 * Read and validate booking input from a request array.
 *
 * @param array $src $_POST.
 * @return array{space_id:int,quote:array|WP_Error}
 */
function spw_quote_from_request( $src ) {
	$space_id = isset( $src['space_id'] ) ? absint( $src['space_id'] ) : 0;
	$mode     = isset( $src['mode'] ) ? sanitize_key( wp_unslash( $src['mode'] ) ) : '';
	$date     = isset( $src['date'] ) ? sanitize_text_field( wp_unslash( $src['date'] ) ) : '';
	$time     = isset( $src['time'] ) ? sanitize_text_field( wp_unslash( $src['time'] ) ) : '';
	$units    = isset( $src['units'] ) ? absint( $src['units'] ) : 1;
	if ( ! $space_id || 'publish' !== get_post_status( $space_id ) || 'spw_space' !== get_post_type( $space_id ) ) {
		return array( 'space_id' => 0, 'quote' => new WP_Error( 'space', __( 'This space is not available.', 'spotwren' ) ) );
	}
	return array( 'space_id' => $space_id, 'quote' => spw_quote( $space_id, $mode, $date, $time, $units ) );
}

/**
 * AJAX: live quote with availability.
 */
function spw_ajax_quote() {
	check_ajax_referer( 'spw_ajax', 'nonce' );
	$r = spw_quote_from_request( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$q = $r['quote'];
	if ( is_wp_error( $q ) ) {
		wp_send_json_error( array( 'message' => $q->get_error_message() ) );
	}
	$s    = $q['start']->format( 'Y-m-d H:i:s' );
	$e    = $q['end']->format( 'Y-m-d H:i:s' );
	$free = spw_is_free( $r['space_id'], $s, $e );
	$cap  = max( 1, (int) get_post_meta( $r['space_id'], '_spw_capacity', true ) );
	wp_send_json_success(
		array(
			'free'      => $free,
			'left'      => max( 0, $cap - spw_overlaps( $r['space_id'], $s, $e ) ),
			'label'     => spw_interval_label( $s, $e, $q['mode'] ),
			'units'     => $q['units'],
			'rate'      => spw_money( $q['rate'] ),
			'subtotal'  => spw_money( $q['subtotal'] ),
			'fee'       => spw_money( $q['driver_fee'] ),
			'total'     => spw_money( $q['total'] ),
			'totalRaw'  => $q['total'],
			'instant'   => (bool) get_post_meta( $r['space_id'], '_spw_instant', true ),
		)
	);
}
add_action( 'wp_ajax_spw_quote', 'spw_ajax_quote' );
add_action( 'wp_ajax_nopriv_spw_quote', 'spw_ajax_quote' );

/**
 * Create a booking (checkout step).
 */
add_action(
	'admin_post_spw_book',
	function () {
		check_admin_referer( 'spw_book' );
		$r        = spw_quote_from_request( $_POST );
		$space_id = $r['space_id'];
		$q        = $r['quote'];
		$back     = $space_id ? get_permalink( $space_id ) : home_url( '/' );
		$uid      = get_current_user_id();
		if ( is_wp_error( $q ) ) {
			spw_redirect( $back, 'invalid', 'error' );
		}
		$host = (int) get_post_field( 'post_author', $space_id );
		if ( $host === $uid ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		$vehicle = isset( $_POST['vehicle'] ) ? sanitize_text_field( wp_unslash( $_POST['vehicle'] ) ) : '';
		$plate   = isset( $_POST['plate'] ) ? strtoupper( preg_replace( '/[^A-Za-z0-9 \-]/', '', sanitize_text_field( wp_unslash( $_POST['plate'] ) ) ) ) : '';
		$note    = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';
		if ( '' === $vehicle || '' === $plate || empty( $_POST['agree'] ) ) {
			spw_redirect( $back, 'invalid', 'error' );
		}
		$instant = (bool) get_post_meta( $space_id, '_spw_instant', true );
		$s       = $q['start']->format( 'Y-m-d H:i:s' );
		$e       = $q['end']->format( 'Y-m-d H:i:s' );

		if ( ! spw_lock( $space_id ) ) {
			spw_redirect( $back, 'busy', 'error' );
		}
		if ( ! spw_is_free( $space_id, $s, $e ) ) {
			spw_lock( $space_id, true );
			spw_redirect( $back, 'full', 'error' );
		}
		global $wpdb;
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			spw_table( 'bookings' ),
			array(
				'space_id'   => $space_id,
				'host_id'    => $host,
				'driver_id'  => $uid,
				'mode'       => $q['mode'],
				'units'      => $q['units'],
				'start_at'   => $s,
				'end_at'     => $e,
				'rate'       => $q['rate'],
				'subtotal'   => $q['subtotal'],
				'driver_fee' => $q['driver_fee'],
				'host_fee'   => $q['host_fee'],
				'total'      => $q['total'],
				'vehicle'    => substr( $vehicle, 0, 80 ),
				'plate'      => substr( $plate, 0, 20 ),
				'note'       => $note,
				'status'     => $instant ? 'confirmed' : 'requested',
				'instant'    => $instant ? 1 : 0,
				'created_at' => spw_now(),
				'updated_at' => spw_now(),
			)
		);
		$booking_id = (int) $wpdb->insert_id;
		spw_lock( $space_id, true );

		if ( ! $booking_id ) {
			spw_redirect( $back, 'busy', 'error' );
		}
		$label = spw_interval_label( $s, $e, $q['mode'] );
		/* translators: 1: interval, 2: total */
		$sys = $instant ? sprintf( __( 'Instant booking confirmed for %1$s. Total %2$s.', 'spotwren' ), $label, spw_money( $q['total'] ) ) : sprintf( __( 'Booking requested for %1$s. Total %2$s.', 'spotwren' ), $label, spw_money( $q['total'] ) );
		spw_add_message( $space_id, $uid, $host, $uid, $sys, 'system', $booking_id );
		if ( $note ) {
			spw_add_message( $space_id, $uid, $host, $uid, $note, 'text', $booking_id );
		}
		/**
		 * Fires after a booking is stored. Hook a payment gateway here.
		 *
		 * @param int  $booking_id Booking.
		 * @param bool $instant    Whether it was confirmed instantly.
		 */
		do_action( 'spotwren_booking_created', $booking_id, $instant );
		spw_redirect( spw_page_url( 'account', array( 'tab' => 'trips', 'booking' => $booking_id ) ), $instant ? 'booked' : 'requested' );
	}
);

/**
 * Signed-out checkout: sign in first, then return to the space.
 */
add_action(
	'admin_post_nopriv_spw_book',
	function () {
		$space_id = isset( $_POST['space_id'] ) ? absint( $_POST['space_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		wp_safe_redirect( spw_page_url( 'account', array( 'redirect_to' => rawurlencode( $space_id ? get_permalink( $space_id ) : home_url( '/' ) ) ) ) );
		exit;
	}
);

/**
 * Host accepts/declines, either side cancels.
 */
add_action(
	'admin_post_spw_booking_action',
	function () {
		$id = isset( $_POST['booking_id'] ) ? absint( $_POST['booking_id'] ) : 0;
		check_admin_referer( 'spw_booking_' . $id );
		$do   = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		$b    = spw_get_booking( $id );
		$uid  = get_current_user_id();
		$tab  = $b && (int) $b->host_id === $uid ? 'requests' : 'trips';
		$back = spw_page_url( 'account', array( 'tab' => $tab ) );
		if ( ! $b ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		$status  = spw_booking_status( $b );
		$is_host = (int) $b->host_id === $uid || current_user_can( 'manage_options' );
		$is_drv  = (int) $b->driver_id === $uid;
		global $wpdb;
		$set = function ( $new ) use ( $wpdb, $id, $uid ) {
			$wpdb->update( spw_table( 'bookings' ), array( 'status' => $new, 'updated_at' => spw_now(), 'cancelled_by' => 'cancelled' === $new ? $uid : 0 ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		};
		$notify = function ( $text ) use ( $b, $uid ) {
			$other = (int) $b->host_id === $uid ? (int) $b->driver_id : (int) $b->host_id;
			spw_add_message( (int) $b->space_id, (int) $b->driver_id, $other, $uid, $text, 'system', (int) $b->id );
		};
		if ( 'accept' === $do && $is_host && 'requested' === $status ) {
			if ( ! spw_lock( (int) $b->space_id ) ) {
				spw_redirect( $back, 'busy', 'error' );
			}
			$free = spw_is_free( (int) $b->space_id, $b->start_at, $b->end_at, $id );
			if ( $free ) {
				$set( 'confirmed' );
			}
			spw_lock( (int) $b->space_id, true );
			if ( ! $free ) {
				spw_redirect( $back, 'full', 'error' );
			}
			$notify( __( 'The host accepted this booking. Access instructions are now visible in your trips.', 'spotwren' ) );
			spw_redirect( $back, 'accepted' );
		}
		if ( 'decline' === $do && $is_host && 'requested' === $status ) {
			$set( 'declined' );
			$notify( __( 'The host declined this request.', 'spotwren' ) );
			spw_redirect( $back, 'declined' );
		}
		if ( 'cancel' === $do && ( $is_host || $is_drv ) && in_array( $status, array( 'requested', 'confirmed' ), true ) ) {
			$set( 'cancelled' );
			$late = spw_is_late_cancel( $b );
			$who  = $is_drv ? __( 'The driver', 'spotwren' ) : __( 'The host', 'spotwren' );
			/* translators: %s: who cancelled */
			$notify( sprintf( __( '%s cancelled this booking.', 'spotwren' ), $who ) . ( $late && $is_drv ? ' ' . __( 'This was inside the cancellation window.', 'spotwren' ) : '' ) );
			spw_redirect( $back, 'cancelled' );
		}
		spw_redirect( $back, 'denied', 'error' );
	}
);

/**
 * Whether canceling now falls inside the policy window.
 *
 * @param object $b Booking.
 * @return bool
 */
function spw_is_late_cancel( $b ) {
	$policy = spw_policies()[ get_post_meta( (int) $b->space_id, '_spw_cancel', true ) ] ?? spw_policies()['flexible'];
	$hours  = 'monthly' === $b->mode && $policy['hours'] >= 72 ? 168 : $policy['hours'];
	return ( strtotime( $b->start_at ) - strtotime( spw_now() ) ) < $hours * HOUR_IN_SECONDS;
}

/**
 * Spaces with no free bay on a date (used by the date filter).
 *
 * @param string $date Y-m-d.
 * @return int[]
 */
function spw_full_spaces_on( $date, $mode = '' ) {
	global $wpdb;
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return array();
	}
	// Daily and monthly searches must have a full first unit available.
	$period = in_array( $mode, array( 'daily', 'monthly' ), true );
	$start  = date_create_immutable( $date, wp_timezone() );
	if ( ! $start || $date !== $start->format( 'Y-m-d' ) ) {
		return array();
	}
	$end = $start->modify( 'monthly' === $mode ? '+1 month' : '+1 day' );
	$where = $period ? 'b.start_at < %s AND b.end_at > %s' : 'b.start_at <= %s AND b.end_at >= %s';
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			'SELECT b.space_id, COUNT(*) AS n, MAX(CAST(m.meta_value AS UNSIGNED)) AS cap FROM ' . spw_table( 'bookings' ) . " b LEFT JOIN {$wpdb->postmeta} m ON m.post_id = b.space_id AND m.meta_key = '_spw_capacity' WHERE b.status = 'confirmed' AND {$where} GROUP BY b.space_id", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$period ? $end->format( 'Y-m-d H:i:s' ) : $start->format( 'Y-m-d H:i:s' ),
			$period ? $start->format( 'Y-m-d H:i:s' ) : $end->format( 'Y-m-d H:i:s' )
		)
	);
	$out = array();
	foreach ( (array) $rows as $r ) {
		if ( (int) $r->n >= max( 1, (int) $r->cap ) ) {
			$out[] = (int) $r->space_id;
		}
	}
	return $out;
}

/**
 * Completed booking count for a space (social proof).
 *
 * @param int $space_id Space.
 * @return int
 */
function spw_completed_count( $space_id ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . spw_table( 'bookings' ) . " WHERE space_id = %d AND status = 'confirmed' AND end_at <= %s", $space_id, spw_now() ) ); // phpcs:ignore WordPress.DB
}
