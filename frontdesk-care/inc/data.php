<?php
/** Slots, bookings, consents, messages, reminders and ratings. Everything the REST routes and templates need. */
defined( 'ABSPATH' ) || exit;
// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL

function fdc_now() {
	return gmdate( 'Y-m-d H:i:s' );
}

function fdc_audit( $booking_id, $action, $detail = '' ) {
	global $wpdb;
	$wpdb->insert( fdc_table( 'audit' ), array( 'booking_id' => $booking_id, 'user_id' => get_current_user_id(), 'action' => $action, 'detail' => substr( $detail, 0, 190 ), 'created_at' => fdc_now() ) );
}

/* ---------- Availability ---------- */

function fdc_busy( $provider_id, $from_utc, $to_utc ) {
	global $wpdb;
	return $wpdb->get_results( $wpdb->prepare(
		'SELECT starts_at, duration FROM ' . fdc_table( 'bookings' ) . " WHERE provider_id = %d AND class_id = 0 AND slot_key IS NOT NULL AND starts_at BETWEEN %s AND %s",
		$provider_id, $from_utc, $to_utc
	) );
}

/**
 * Free appointment times.
 *
 * @return array[] One entry per day that has at least one free time: date, label, slots[{time, label, iso}].
 */
function fdc_slots( $provider_id, $from = '', $days = 14, $max = 0 ) {
	$tz    = wp_timezone();
	$now   = new DateTimeImmutable( 'now', $tz );
	$open  = $now->modify( '+' . (int) fdc_setting( 'min_notice' ) . ' hours' );
	$last  = $now->modify( '+' . (int) fdc_setting( 'horizon' ) . ' days' )->setTime( 23, 59 );
	$start = $from ? date_create_immutable( $from, $tz ) : $now;
	if ( ! $start || $start < $now ) {
		$start = $now;
	}
	$start = $start->setTime( 0, 0 );
	$end   = $start->modify( '+' . (int) $days . ' days' );
	$hours = (array) fdc_meta( $provider_id, 'hours', array() );
	$len   = max( 10, (int) fdc_meta( $provider_id, 'slot', 30 ) );
	$off   = array_filter( array_map( 'trim', explode( "\n", (string) fdc_meta( $provider_id, 'off' ) ) ) );
	$utc   = new DateTimeZone( 'UTC' );
	$busy  = array();
	foreach ( fdc_busy( $provider_id, $start->modify( '-1 day' )->setTimezone( $utc )->format( 'Y-m-d H:i:s' ), $end->setTimezone( $utc )->format( 'Y-m-d H:i:s' ) ) as $b ) {
		$t      = strtotime( $b->starts_at . ' UTC' );
		$busy[] = array( $t, $t + 60 * $b->duration );
	}
	$out   = array();
	$count = 0;
	for ( $d = $start; $d < $end && $d <= $last; $d = $d->modify( '+1 day' ) ) {
		$dow = (int) $d->format( 'N' );
		if ( empty( $hours[ $dow ] ) || in_array( $d->format( 'Y-m-d' ), $off, true ) ) {
			continue;
		}
		$slots = array();
		foreach ( $hours[ $dow ] as $pair ) {
			$t     = $d->modify( $pair[0] );
			$until = $d->modify( $pair[1] );
			for ( ; $t->modify( "+$len minutes" ) <= $until; $t = $t->modify( "+$len minutes" ) ) {
				if ( $t < $open ) {
					continue;
				}
				$a    = $t->getTimestamp();
				$z    = $a + 60 * $len;
				$free = true;
				foreach ( $busy as $b ) {
					if ( $a < $b[1] && $z > $b[0] ) {
						$free = false;
						break;
					}
				}
				if ( $free ) {
					$slots[] = array( 'time' => $t->format( 'H:i' ), 'label' => wp_date( get_option( 'time_format' ), $a ), 'iso' => $t->format( 'Y-m-d\TH:i' ) );
					++$count;
					if ( $max && $count >= $max ) {
						break 2;
					}
				}
			}
		}
		if ( $slots ) {
			$out[] = array( 'date' => $d->format( 'Y-m-d' ), 'label' => wp_date( 'D j M', $d->getTimestamp() + 43200 ), 'slots' => $slots );
		}
		if ( $max && $count >= $max ) {
			break;
		}
	}
	return $out;
}

/** First few free times, cached briefly because directory pages ask for many providers at once. */
function fdc_next_slots( $provider_id, $n = 3 ) {
	$key  = 'fdc_next_' . $provider_id . '_' . $n;
	$flat = get_transient( $key );
	if ( false === $flat ) {
		$flat = array();
		foreach ( fdc_slots( $provider_id, '', 21, $n ) as $day ) {
			foreach ( $day['slots'] as $s ) {
				$s['day'] = $day['label'];
				$flat[]   = $s;
			}
		}
		$flat = array_slice( $flat, 0, $n );
		set_transient( $key, $flat, 120 );
	}
	return $flat;
}
function fdc_forget_slots( $provider_id ) {
	for ( $i = 1; $i <= 6; $i++ ) {
		delete_transient( 'fdc_next_' . $provider_id . '_' . $i );
	}
}
add_action( 'save_post_fdc_provider', 'fdc_forget_slots', 99 );

/** Next dates of a weekly class with the places left on each. */
function fdc_class_dates( $class_id, $n = 3 ) {
	global $wpdb;
	$tz   = wp_timezone();
	$now  = new DateTimeImmutable( 'now', $tz );
	$day  = (int) fdc_meta( $class_id, 'day', 1 );
	$time = fdc_meta( $class_id, 'time', '18:00' );
	$cap  = (int) fdc_meta( $class_id, 'capacity', 10 );
	$step = max( 1, (int) fdc_meta( $class_id, 'weeks', 1 ) );
	$d    = $now->modify( '+' . ( ( $day - (int) $now->format( 'N' ) + 7 ) % 7 ) . ' days' )->modify( $time );
	if ( $d < $now->modify( '+' . (int) fdc_setting( 'min_notice' ) . ' hours' ) ) {
		$d = $d->modify( '+7 days' );
	}
	$out = array();
	for ( $i = 0; $i < $n; $i++ ) {
		$utc  = $d->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
		$used = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COALESCE(SUM(seats),0) FROM ' . fdc_table( 'bookings' ) . " WHERE class_id = %d AND starts_at = %s AND status IN ('requested','confirmed','completed')", $class_id, $utc ) );
		$out[] = array(
			'iso'   => $d->format( 'Y-m-d\TH:i' ),
			'date'  => $d->format( 'Y-m-d' ),
			'label' => wp_date( 'D j M', $d->getTimestamp() ),
			'time'  => wp_date( get_option( 'time_format' ), $d->getTimestamp() ),
			'left'  => max( 0, $cap - $used ),
			'cap'   => $cap,
		);
		// A course of several weeks starts again when the previous run ends; drop-ins repeat weekly.
		$d = $d->modify( '+' . ( 7 * $step ) . ' days' );
	}
	return $out;
}

/* ---------- Bookings ---------- */

function fdc_booking( $id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'bookings' ) . ' WHERE id = %d', $id ) );
}

function fdc_booking_by_token( $ref, $token ) {
	global $wpdb;
	$b = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'bookings' ) . ' WHERE ref = %s', $ref ) );
	return $b && hash_equals( $b->token_hash, hash( 'sha256', (string) $token ) ) ? $b : null;
}

/** Eight easy-to-read characters: no 0/O, 1/I. */
function fdc_new_ref() {
	$abc = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$ref = '';
	for ( $i = 0; $i < 8; $i++ ) {
		$ref .= $abc[ random_int( 0, 31 ) ];
	}
	return $ref;
}
/** The private link is derived from the site key, so it can go in later emails without being stored. */
function fdc_token( $ref ) {
	return substr( hash_hmac( 'sha256', 'manage|' . $ref, fdc_key() ), 0, 40 );
}
/** The secret sits after the #, so it never reaches server logs or referrer headers. */
function fdc_manage_url( $booking ) {
	return fdc_page( 'my-booking' ) . '#' . $booking->ref . '.' . fdc_token( $booking->ref );
}

/** @return array{booking:object,token:string}|WP_Error */
function fdc_create_booking( $in ) {
	global $wpdb;
	$tz       = wp_timezone();
	$class_id = isset( $in['class_id'] ) ? (int) $in['class_id'] : 0;
	$provider = $class_id ? (int) fdc_meta( $class_id, 'provider', 0 ) : (int) $in['provider_id'];
	if ( 'publish' !== get_post_status( $provider ) || 'fdc_provider' !== get_post_type( $provider ) ) {
		return new WP_Error( 'provider', __( 'This listing is not taking bookings right now.', 'frontdesk-care' ), array( 'status' => 400 ) );
	}
	$when = date_create_immutable( (string) $in['when'], $tz );
	if ( ! $when ) {
		return new WP_Error( 'when', __( 'Choose a date and time.', 'frontdesk-care' ), array( 'status' => 400 ) );
	}
	$seats = 1;
	$slot  = null;
	if ( $class_id ) {
		$seats = max( 1, min( 4, (int) $in['seats'] ) );
		$match = null;
		foreach ( fdc_class_dates( $class_id, 8 ) as $d ) {
			if ( $d['iso'] === $when->format( 'Y-m-d\TH:i' ) ) {
				$match = $d;
			}
		}
		if ( ! $match || 'publish' !== get_post_status( $class_id ) ) {
			return new WP_Error( 'when', __( 'That date is no longer on the timetable. Choose another.', 'frontdesk-care' ), array( 'status' => 409 ) );
		}
		if ( $match['left'] < $seats ) {
			return new WP_Error( 'full', __( 'There are not enough places left on that date. Choose another.', 'frontdesk-care' ), array( 'status' => 409 ) );
		}
		$duration = (int) fdc_meta( $class_id, 'minutes', 60 );
	} else {
		$ok = false;
		foreach ( fdc_slots( $provider, $when->format( 'Y-m-d' ), 1 ) as $d ) {
			foreach ( $d['slots'] as $s ) {
				$ok = $ok || $s['iso'] === $when->format( 'Y-m-d\TH:i' );
			}
		}
		if ( ! $ok ) {
			return new WP_Error( 'taken', __( 'Someone just took that time. Choose another.', 'frontdesk-care' ), array( 'status' => 409 ) );
		}
		$duration = max( 10, (int) fdc_meta( $provider, 'slot', 30 ) );
		$slot     = 'p' . $provider . '-' . $when->getTimestamp();
	}
	$ref   = fdc_new_ref();
	$token = fdc_token( $ref );
	$utc   = $when->setTimezone( new DateTimeZone( 'UTC' ) )->format( 'Y-m-d H:i:s' );
	$row   = array(
		'ref'         => $ref,
		'token_hash'  => hash( 'sha256', $token ),
		'provider_id' => $provider,
		'class_id'    => $class_id,
		'service_id'  => (int) $in['service_id'],
		'starts_at'   => $utc,
		'duration'    => $duration,
		'slot_key'    => $slot,
		'seats'       => $seats,
		'mode'        => $in['mode'],
		'name'        => $in['name'],
		'email'       => $in['email'],
		'phone'       => $in['phone'],
		'for_whom'    => $in['for_whom'],
		'status'      => 'requested',
		'user_id'     => get_current_user_id(),
		'is_sample'   => empty( $in['sample'] ) ? 0 : 1,
		'created_at'  => fdc_now(),
		'updated_at'  => fdc_now(),
	);
	// slot_key is UNIQUE, so two people pressing the button at the same moment cannot both get the time.
	$quiet = $wpdb->suppress_errors( true );
	$done  = $wpdb->insert( fdc_table( 'bookings' ), $row );
	$wpdb->suppress_errors( $quiet );
	if ( ! $done ) {
		return new WP_Error( 'taken', __( 'Someone just took that time. Choose another.', 'frontdesk-care' ), array( 'status' => 409 ) );
	}
	$id = (int) $wpdb->insert_id;
	if ( $class_id ) {
		// Count again up to this row: if a simultaneous booking filled the class, the later one steps back.
		$used = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COALESCE(SUM(seats),0) FROM ' . fdc_table( 'bookings' ) . " WHERE class_id = %d AND starts_at = %s AND id <= %d AND status IN ('requested','confirmed','completed')", $class_id, $utc, $id ) );
		if ( $used > (int) fdc_meta( $class_id, 'capacity', 10 ) ) {
			$wpdb->delete( fdc_table( 'bookings' ), array( 'id' => $id ) );
			return new WP_Error( 'full', __( 'The last places were just taken. Choose another date.', 'frontdesk-care' ), array( 'status' => 409 ) );
		}
	}
	fdc_forget_slots( $provider );
	return array( 'booking' => fdc_booking( $id ), 'token' => $token );
}

function fdc_set_status( $booking, $status, $by = 'staff' ) {
	global $wpdb;
	$active = in_array( $status, array( 'requested', 'confirmed', 'completed' ), true );
	$wpdb->update( fdc_table( 'bookings' ), array( 'status' => $status, 'updated_at' => fdc_now(), 'slot_key' => $active ? $booking->slot_key : null ), array( 'id' => $booking->id ) );
	if ( ! in_array( $status, array( 'requested', 'confirmed' ), true ) ) {
		$wpdb->update( fdc_table( 'reminders' ), array( 'status' => 'stopped' ), array( 'booking_id' => $booking->id, 'status' => 'waiting' ) );
	}
	fdc_audit( $booking->id, 'status_' . $status, $by );
	fdc_forget_slots( $booking->provider_id );
	return fdc_booking( $booking->id );
}

/* ---------- Consent ---------- */

/** Consent is a ledger: every yes, no and change of mind is a new row with the exact wording shown. */
function fdc_record_consent( $booking_id, $purpose, $granted ) {
	global $wpdb;
	$all = fdc_consents();
	if ( ! isset( $all[ $purpose ] ) ) {
		return false;
	}
	$wpdb->insert( fdc_table( 'consents' ), array( 'booking_id' => $booking_id, 'purpose' => $purpose, 'version' => $all[ $purpose ]['version'], 'wording' => $all[ $purpose ]['text'], 'granted' => $granted ? 1 : 0, 'created_at' => fdc_now() ) );
	return true;
}
function fdc_consent_state( $booking_id ) {
	global $wpdb;
	$state = array();
	foreach ( $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'consents' ) . ' WHERE booking_id = %d ORDER BY id ASC', $booking_id ) ) as $r ) {
		$state[ $r->purpose ] = $r;
	}
	return $state;
}
function fdc_has_consent( $booking_id, $purpose ) {
	$s = fdc_consent_state( $booking_id );
	return isset( $s[ $purpose ] ) && (int) $s[ $purpose ]->granted;
}
function fdc_change_consent( $booking, $purpose, $granted ) {
	global $wpdb;
	if ( ! fdc_record_consent( $booking->id, $purpose, $granted ) ) {
		return false;
	}
	fdc_audit( $booking->id, $granted ? 'consent_given' : 'consent_withdrawn', $purpose );
	if ( ! $granted && 'health' === $purpose ) {
		$wpdb->delete( fdc_table( 'intake' ), array( 'booking_id' => $booking->id ) );
	}
	if ( 'reminders' === $purpose ) {
		$granted ? fdc_plan_reminders( $booking, (array) fdc_setting( 'reminders' ) ) : $wpdb->update( fdc_table( 'reminders' ), array( 'status' => 'stopped' ), array( 'booking_id' => $booking->id, 'status' => 'waiting' ) );
	}
	return true;
}

/* ---------- Intake ---------- */

function fdc_save_intake( $booking, $answers ) {
	global $wpdb;
	$clean = array();
	foreach ( (array) fdc_profile( 'intake' ) as $q ) {
		if ( ! isset( $answers[ $q['id'] ] ) || '' === $answers[ $q['id'] ] || array() === $answers[ $q['id'] ] ) {
			continue;
		}
		$v                 = $answers[ $q['id'] ];
		$clean[ $q['id'] ] = is_array( $v ) ? array_map( 'sanitize_text_field', $v ) : sanitize_textarea_field( $v );
	}
	$wpdb->delete( fdc_table( 'intake' ), array( 'booking_id' => $booking->id ) );
	if ( ! $clean ) {
		return;
	}
	$purge = strtotime( $booking->starts_at . ' UTC' ) + DAY_IN_SECONDS * max( 1, (int) fdc_setting( 'retention' ) );
	$wpdb->insert( fdc_table( 'intake' ), array( 'booking_id' => $booking->id, 'payload' => fdc_encrypt( wp_json_encode( $clean ) ), 'created_at' => fdc_now(), 'purge_at' => gmdate( 'Y-m-d H:i:s', $purge ) ) );
}
function fdc_read_intake( $booking_id ) {
	global $wpdb;
	if ( ! fdc_has_consent( $booking_id, 'health' ) ) {
		return array();
	}
	$p = $wpdb->get_var( $wpdb->prepare( 'SELECT payload FROM ' . fdc_table( 'intake' ) . ' WHERE booking_id = %d', $booking_id ) );
	$a = $p ? json_decode( fdc_decrypt( $p ), true ) : array();
	$out = array();
	foreach ( (array) fdc_profile( 'intake' ) as $q ) {
		if ( ! empty( $a[ $q['id'] ] ) ) {
			$out[] = array( 'label' => $q['label'], 'answer' => is_array( $a[ $q['id'] ] ) ? implode( ', ', $a[ $q['id'] ] ) : $a[ $q['id'] ] );
		}
	}
	return $out;
}

/* ---------- Messages ---------- */

function fdc_add_message( $booking, $sender, $body ) {
	global $wpdb;
	$wpdb->insert( fdc_table( 'messages' ), array( 'booking_id' => $booking->id, 'sender' => $sender, 'user_id' => get_current_user_id(), 'body' => fdc_encrypt( $body ), 'created_at' => fdc_now() ) );
	fdc_audit( $booking->id, 'message_' . $sender );
}
function fdc_messages( $booking_id, $reader = '' ) {
	global $wpdb;
	if ( $reader ) {
		$wpdb->query( $wpdb->prepare( 'UPDATE ' . fdc_table( 'messages' ) . ' SET read_at = %s WHERE booking_id = %d AND sender <> %s AND read_at IS NULL', fdc_now(), $booking_id, $reader ) );
	}
	return array_map( function ( $m ) {
		return array( 'from' => $m->sender, 'body' => fdc_decrypt( $m->body ), 'when' => fdc_when( $m->created_at ), 'read' => (bool) $m->read_at );
	}, $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'messages' ) . ' WHERE booking_id = %d ORDER BY id ASC', $booking_id ) ) );
}

function fdc_when( $utc, $format = '' ) {
	return wp_date( $format ? $format : 'D j M, ' . get_option( 'time_format' ), strtotime( $utc . ' UTC' ) );
}
function fdc_minutes_label( $m ) {
	if ( $m >= 1440 ) {
		$d = round( $m / 1440 );
		/* translators: %d: number of days */
		return sprintf( _n( '%d day before', '%d days before', $d, 'frontdesk-care' ), $d );
	}
	$h = round( $m / 60 );
	/* translators: %d: number of hours */
	return sprintf( _n( '%d hour before', '%d hours before', $h, 'frontdesk-care' ), $h );
}

/* ---------- Reminders ---------- */

function fdc_plan_reminders( $booking, $minutes ) {
	global $wpdb;
	$t = fdc_table( 'reminders' );
	$wpdb->delete( $t, array( 'booking_id' => $booking->id, 'status' => 'waiting' ) );
	$start = strtotime( $booking->starts_at . ' UTC' );
	foreach ( array_unique( array_map( 'intval', $minutes ) ) as $m ) {
		$due = $start - 60 * $m;
		if ( $m > 0 && $due > time() ) {
			$wpdb->insert( $t, array( 'booking_id' => $booking->id, 'minutes' => $m, 'due_at' => gmdate( 'Y-m-d H:i:s', $due ), 'status' => 'waiting' ) );
		}
	}
}
function fdc_reminders( $booking_id ) {
	global $wpdb;
	return array_map( function ( $r ) {
		return array( 'label' => fdc_minutes_label( $r->minutes ), 'when' => fdc_when( $r->due_at ), 'status' => $r->status );
	}, $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . fdc_table( 'reminders' ) . ' WHERE booking_id = %d ORDER BY due_at ASC', $booking_id ) ) );
}

/* ---------- Reviews ---------- */

/** Rating summary. Sample reviews are counted for display on a demo site but flagged, and never reach search engines. */
function fdc_rating( $provider_id = 0 ) {
	$key = 'fdc_rating_' . $provider_id;
	$r   = get_transient( $key );
	if ( false !== $r ) {
		return $r;
	}
	$args = array( 'post_type' => 'fdc_review', 'post_status' => 'publish', 'numberposts' => 2000, 'fields' => 'ids' );
	if ( $provider_id ) {
		$args['meta_query'] = array( array( 'key' => '_fdc_provider', 'value' => $provider_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$r = array( 'avg' => 0, 'count' => 0, 'real' => 0, 'real_avg' => 0, 'stars' => array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 ) );
	$sum = $real = 0;
	foreach ( get_posts( $args ) as $id ) {
		$s = max( 1, min( 5, (int) fdc_meta( $id, 'rating', 5 ) ) );
		++$r['count'];
		++$r['stars'][ $s ];
		$sum += $s;
		if ( ! fdc_meta( $id, 'sample', 0 ) ) {
			++$r['real'];
			$real += $s;
		}
	}
	$r['avg']      = $r['count'] ? round( $sum / $r['count'], 1 ) : 0;
	$r['real_avg'] = $r['real'] ? round( $real / $r['real'], 1 ) : 0;
	set_transient( $key, $r, HOUR_IN_SECONDS );
	if ( $provider_id ) {
		update_post_meta( $provider_id, '_fdc_rating_cache', $r['avg'] );
	}
	return $r;
}
add_action( 'save_post_fdc_review', function ( $id ) {
	delete_transient( 'fdc_rating_0' );
	delete_transient( 'fdc_rating_' . (int) fdc_meta( $id, 'provider', 0 ) );
}, 99 );
add_action( 'updated_post_meta', function ( $mid, $id, $key ) {
	if ( '_fdc_rating' === $key ) {
		delete_transient( 'fdc_rating_0' );
		delete_transient( 'fdc_rating_' . (int) fdc_meta( $id, 'provider', 0 ) );
	}
}, 10, 3 );
function fdc_reviews( $provider_id = 0, $n = 6, $offset = 0 ) {
	$args = array( 'post_type' => 'fdc_review', 'post_status' => 'publish', 'numberposts' => $n, 'offset' => $offset );
	if ( $provider_id ) {
		$args['meta_query'] = array( array( 'key' => '_fdc_provider', 'value' => $provider_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_posts( $args );
}

/* ---------- Directory ---------- */

function fdc_directory_args( $in, $per = 12 ) {
	$args = array( 'post_type' => 'fdc_provider', 'post_status' => 'publish', 'posts_per_page' => $per, 'paged' => max( 1, isset( $in['pg'] ) ? (int) $in['pg'] : 1 ), 'tax_query' => array(), 'meta_query' => array() ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( array( 'service' => 'fdc_service', 'city' => 'fdc_city' ) as $k => $tax ) {
		if ( ! empty( $in[ $k ] ) ) {
			$args['tax_query'][] = array( 'taxonomy' => $tax, 'field' => 'slug', 'terms' => sanitize_title( $in[ $k ] ) );
		}
	}
	if ( ! empty( $in['mode'] ) ) {
		$args['meta_query'][] = array( 'key' => '_fdc_modes', 'value' => '"' . sanitize_key( $in['mode'] ) . '"', 'compare' => 'LIKE' );
	}
	if ( ! empty( $in['max'] ) ) {
		$args['meta_query'][] = array( 'key' => '_fdc_price', 'value' => (float) $in['max'], 'compare' => '<=', 'type' => 'NUMERIC' );
	}
	if ( ! empty( $in['q'] ) ) {
		$args['s'] = sanitize_text_field( $in['q'] );
	}
	$sort = isset( $in['sort'] ) ? $in['sort'] : '';
	if ( 'price' === $sort ) {
		$args += array( 'meta_key' => '_fdc_price', 'orderby' => 'meta_value_num', 'order' => 'ASC' ); // phpcs:ignore WordPress.DB.SlowDBQuery
	} elseif ( 'rating' === $sort ) {
		$args += array( 'meta_key' => '_fdc_rating_cache', 'orderby' => 'meta_value_num', 'order' => 'DESC' ); // phpcs:ignore WordPress.DB.SlowDBQuery
	} else {
		$args += array( 'orderby' => 'menu_order title', 'order' => 'ASC' );
	}
	return $args;
}
