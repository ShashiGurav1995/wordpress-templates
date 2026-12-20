<?php
/**
 * Bookings: rentals (with instant book), long-term quotes with counter-quotes, yard inspections
 * and operator or site service bookings.
 *
 * A booking is a request the owner or pro approves, unless the owner turned on instant book.
 * Money is held from payment until the machine comes back (the deposit is released once the owner
 * confirms it returned in the same condition) or until the renter confirms the work is done.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Booking kinds.
 *
 * @return array
 */
function boomyard_deal_kinds() {
	return array(
		'rental'  => __( 'Rental', 'boomyard-core' ),
		'quote'   => __( 'Long-term quote', 'boomyard-core' ),
		'viewing' => __( 'Yard inspection', 'boomyard-core' ),
		'service' => __( 'Operator or service', 'boomyard-core' ),
	);
}

/**
 * Kinds that put a machine on hire for a date range.
 *
 * @return string[]
 */
function boomyard_hire_kinds() {
	return array( 'rental', 'quote' );
}

/**
 * Status labels. "shipped" means on hire for rentals and work done for services.
 *
 * @param string $status Status.
 * @param string $kind   Kind.
 * @return string
 */
function boomyard_deal_status_label( $status, $kind = 'rental' ) {
	$hire   = in_array( $kind, boomyard_hire_kinds(), true );
	$labels = array(
		'requested' => __( 'Waiting for the owner', 'boomyard-core' ),
		'countered' => __( 'Counter-quote', 'boomyard-core' ),
		'accepted'  => 'viewing' === $kind ? __( 'Inspection confirmed', 'boomyard-core' ) : __( 'Confirmed, awaiting payment', 'boomyard-core' ),
		'paid'      => __( 'Paid, held by Boomyard', 'boomyard-core' ),
		'shipped'   => $hire ? __( 'On hire', 'boomyard-core' ) : __( 'Work done', 'boomyard-core' ),
		'completed' => $hire ? __( 'Returned, deposit released', 'boomyard-core' ) : __( 'Completed', 'boomyard-core' ),
		'declined'  => __( 'Declined', 'boomyard-core' ),
		'cancelled' => __( 'Cancelled', 'boomyard-core' ),
		'expired'   => __( 'Expired', 'boomyard-core' ),
		'disputed'  => $hire ? __( 'Damage or breakdown reported', 'boomyard-core' ) : __( 'Problem reported', 'boomyard-core' ),
	);
	return $labels[ $status ] ?? $status;
}

/**
 * Booking data.
 *
 * @param int $id Booking ID.
 * @return array
 */
function boomyard_deal( $id ) {
	$keys = array( 'kind', 'item', 'buyer', 'seller', 'amount', 'list_total', 'delivery', 'operator', 'protection', 'protection_plan', 'total', 'fee', 'date', 'slot', 'start', 'end', 'days', 'rate_label', 'package', 'fulfil', 'site', 'note', 'status', 'shipped_at', 'paid_at', 'deposit', 'instant' );
	$d    = array( 'id' => (int) $id );
	foreach ( $keys as $k ) {
		$d[ $k ] = get_post_meta( $id, '_by_' . $k, true );
	}
	foreach ( array( 'item', 'buyer', 'seller', 'days' ) as $k ) {
		$d[ $k ] = (int) $d[ $k ];
	}
	foreach ( array( 'amount', 'list_total', 'delivery', 'operator', 'protection', 'total', 'fee', 'deposit' ) as $k ) {
		$d[ $k ] = (float) $d[ $k ];
	}
	$d['log'] = (array) get_post_meta( $id, '_by_log', true );
	return $d;
}

/**
 * Open (blocking) statuses.
 *
 * @return string[]
 */
function boomyard_open_statuses() {
	return array( 'requested', 'countered', 'accepted', 'paid', 'shipped', 'disputed' );
}

/**
 * Find bookings by meta.
 *
 * @param array $meta  Meta query pieces.
 * @param int   $limit Max.
 * @return int[]
 */
function boomyard_find_deals( $meta, $limit = 200 ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'by_deal',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return array_map( 'intval', $q->posts );
}

/**
 * Is an inspection slot free?
 *
 * @param int    $listing Listing ID.
 * @param string $date    Y-m-d.
 * @param string $slot    H:i.
 * @return bool
 */
function boomyard_slot_free( $listing, $date, $slot ) {
	return ! boomyard_find_deals(
		array(
			array( 'key' => '_by_item', 'value' => $listing ),
			array( 'key' => '_by_kind', 'value' => 'viewing' ),
			array( 'key' => '_by_date', 'value' => $date ),
			array( 'key' => '_by_slot', 'value' => $slot ),
			array( 'key' => '_by_status', 'value' => array( 'requested', 'accepted' ), 'compare' => 'IN' ),
		),
		1
	);
}

/**
 * Taken inspection slots for a listing, as "Y-m-d H:i" strings.
 *
 * @param int $listing Listing ID.
 * @return string[]
 */
function boomyard_taken_slots( $listing ) {
	$out = array();
	foreach ( boomyard_find_deals(
		array(
			array( 'key' => '_by_item', 'value' => $listing ),
			array( 'key' => '_by_kind', 'value' => 'viewing' ),
			array( 'key' => '_by_status', 'value' => array( 'requested', 'accepted' ), 'compare' => 'IN' ),
		)
	) as $id ) {
		$out[] = get_post_meta( $id, '_by_date', true ) . ' ' . get_post_meta( $id, '_by_slot', true );
	}
	return $out;
}

/**
 * Hire periods already booked, as [start, end] pairs.
 *
 * @param int $listing Listing ID.
 * @return array
 */
function boomyard_booked_ranges( $listing ) {
	$out = array();
	foreach ( boomyard_find_deals(
		array(
			array( 'key' => '_by_item', 'value' => $listing ),
			array( 'key' => '_by_kind', 'value' => boomyard_hire_kinds(), 'compare' => 'IN' ),
			array( 'key' => '_by_status', 'value' => array( 'accepted', 'paid', 'shipped', 'disputed' ), 'compare' => 'IN' ),
		)
	) as $id ) {
		$out[] = array( get_post_meta( $id, '_by_start', true ), get_post_meta( $id, '_by_end', true ) );
	}
	return $out;
}

/**
 * Is a hire period free?
 *
 * @param int    $listing Listing ID.
 * @param string $start   Y-m-d.
 * @param string $end     Y-m-d.
 * @return bool
 */
function boomyard_range_free( $listing, $start, $end ) {
	foreach ( boomyard_booked_ranges( $listing ) as $r ) {
		if ( $start <= $r[1] && $end >= $r[0] ) {
			return false;
		}
	}
	return true;
}

/**
 * Listings booked on any day between two dates (for the availability filter).
 *
 * @param string $start Y-m-d.
 * @param string $end   Y-m-d.
 * @return int[]
 */
function boomyard_busy_listings( $start, $end ) {
	$ids = array();
	foreach ( boomyard_find_deals(
		array(
			array( 'key' => '_by_kind', 'value' => boomyard_hire_kinds(), 'compare' => 'IN' ),
			array( 'key' => '_by_status', 'value' => array( 'accepted', 'paid', 'shipped', 'disputed' ), 'compare' => 'IN' ),
			array( 'key' => '_by_start', 'value' => $end, 'compare' => '<=', 'type' => 'DATE' ),
			array( 'key' => '_by_end', 'value' => $start, 'compare' => '>=', 'type' => 'DATE' ),
		),
		1000
	) as $id ) {
		$ids[] = (int) get_post_meta( $id, '_by_item', true );
	}
	return array_values( array_unique( $ids ) );
}

/**
 * Validate a Y-m-d date between tomorrow and N days ahead.
 *
 * @param string $date Date.
 * @param int    $max  Max days ahead.
 * @return bool
 */
function boomyard_valid_future_date( $date, $max = 60 ) {
	$d = DateTime::createFromFormat( '!Y-m-d', (string) $date, wp_timezone() );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	$today = new DateTime( 'today', wp_timezone() );
	$diff  = (int) $today->diff( $d )->format( '%r%a' );
	return $diff >= 1 && $diff <= $max;
}

/**
 * Days in an inclusive date range.
 *
 * @param string $start Y-m-d.
 * @param string $end   Y-m-d.
 * @return int
 */
function boomyard_days_between( $start, $end ) {
	return (int) round( ( strtotime( $end ) - strtotime( $start ) ) / DAY_IN_SECONDS ) + 1;
}

/**
 * Create a booking request from a listing or service page.
 */
function boomyard_handle_deal_request() {
	$uid = get_current_user_id();
	if ( ! $uid ) {
		boomyard_notice( __( 'Sign in to book. Your dates were not saved.', 'boomyard-core' ), 'error' );
		wp_safe_redirect( boomyard_page_url( 'account', array( 'redirect_to' => wp_get_referer() ) ) );
		exit;
	}
	if ( ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_deal' ) ) {
		boomyard_notice( __( 'The form expired. Please try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	if ( ! boomyard_rate_ok( 'deal', 15, HOUR_IN_SECONDS ) ) {
		boomyard_notice( __( 'You have sent a lot of requests in the last hour. Try again later.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$kind = isset( $_POST['kind'] ) ? sanitize_key( $_POST['kind'] ) : '';
	$item = isset( $_POST['item'] ) ? absint( $_POST['item'] ) : 0;
	$note = isset( $_POST['note'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['note'] ) ), 0, 1000 ) : '';
	$post = get_post( $item );
	$fail = static function ( $msg ) {
		boomyard_notice( $msg, 'error' );
		boomyard_back();
	};

	if ( ! $post || 'publish' !== $post->post_status || ! isset( boomyard_deal_kinds()[ $kind ] ) ) {
		$fail( __( 'That listing is no longer available.', 'boomyard-core' ) );
	}
	$seller = (int) $post->post_author;
	if ( $seller === $uid ) {
		$fail( __( 'This is your own listing.', 'boomyard-core' ) );
	}
	if ( get_user_meta( $uid, '_by_suspended', true ) ) {
		$fail( __( 'Your account is suspended. Contact support.', 'boomyard-core' ) );
	}

	$meta    = array(
		'kind'   => $kind,
		'item'   => $item,
		'buyer'  => $uid,
		'seller' => $seller,
		'note'   => $note,
		'status' => 'requested',
	);
	$instant = false;

	if ( 'service' === $kind ) {
		if ( 'by_service' !== $post->post_type ) {
			$fail( __( 'That service is no longer available.', 'boomyard-core' ) );
		}
		$tier = isset( $_POST['package'] ) ? sanitize_key( $_POST['package'] ) : 'basic';
		$s    = boomyard_service( $item );
		if ( empty( $s['packages'][ $tier ]['price'] ) ) {
			$fail( __( 'Choose a package.', 'boomyard-core' ) );
		}
		$date = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
		if ( ! boomyard_valid_future_date( $date, 120 ) ) {
			$fail( __( 'Choose a start date from tomorrow onwards.', 'boomyard-core' ) );
		}
		$site = isset( $_POST['site'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['site'] ) ), 0, 120 ) : '';
		$meta += array(
			'package' => $tier,
			'amount'  => $s['packages'][ $tier ]['price'],
			'total'   => $s['packages'][ $tier ]['price'],
			'date'    => $date,
			'site'    => $site,
		);
		$title = $s['packages'][ $tier ]['name'] . ': ' . $post->post_title;
	} else {
		if ( 'by_listing' !== $post->post_type ) {
			$fail( __( 'That listing is no longer available.', 'boomyard-core' ) );
		}
		$l = boomyard_listing( $item );
		if ( $l['paused'] ) {
			$fail( __( 'The owner has paused this listing for now.', 'boomyard-core' ) );
		}

		if ( 'viewing' === $kind ) {
			if ( ! $l['viewing'] ) {
				$fail( __( 'This owner does not offer yard inspections.', 'boomyard-core' ) );
			}
			$date = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
			$slot = isset( $_POST['slot'] ) ? sanitize_text_field( wp_unslash( $_POST['slot'] ) ) : '';
			if ( ! boomyard_valid_future_date( $date, 45 ) || ! isset( boomyard_slots()[ $slot ] ) ) {
				$fail( __( 'Choose a day from tomorrow onwards and a time.', 'boomyard-core' ) );
			}
			if ( ! boomyard_slot_free( $item, $date, $slot ) ) {
				$fail( __( 'That time was just taken. Choose another.', 'boomyard-core' ) );
			}
			$meta += array(
				'date'   => $date,
				'slot'   => $slot,
				'amount' => 0,
				'total'  => 0,
			);
			$title = __( 'Yard inspection', 'boomyard-core' );
		} else {
			// Rentals and quotes share dates, delivery and protection.
			$start = isset( $_POST['start'] ) ? sanitize_text_field( wp_unslash( $_POST['start'] ) ) : '';
			if ( 'quote' === $kind ) {
				if ( ! $l['quotes'] ) {
					$fail( __( 'This owner is not taking long-term quotes.', 'boomyard-core' ) );
				}
				$weeks = isset( $_POST['weeks'] ) ? absint( $_POST['weeks'] ) : 0;
				if ( $weeks < 4 || $weeks > 52 ) {
					$fail( __( 'Long-term quotes run from 4 to 52 weeks.', 'boomyard-core' ) );
				}
				$first = DateTimeImmutable::createFromFormat( '!Y-m-d', $start, wp_timezone() );
				$end = $first ? $first->modify( '+' . ( $weeks * 7 - 1 ) . ' days' )->format( 'Y-m-d' ) : '';
			} else {
				$end = isset( $_POST['end'] ) ? sanitize_text_field( wp_unslash( $_POST['end'] ) ) : '';
			}
			if ( ! boomyard_valid_future_date( $start, 180 ) || ! boomyard_valid_future_date( $end, 180 + 52 * 7 ) || $end < $start ) {
				$fail( __( 'Choose a start day from tomorrow and an end day after it.', 'boomyard-core' ) );
			}
			$days = boomyard_days_between( $start, $end );
			if ( 'rental' === $kind && $days > (int) boomyard_setting( 'max_days' ) ) {
				/* translators: %d: days */
				$fail( sprintf( __( 'Book up to %d days at a time, or ask for a long-term quote.', 'boomyard-core' ), (int) boomyard_setting( 'max_days' ) ) );
			}
			if ( $days < $l['min_days'] ) {
				/* translators: %d: days */
				$fail( sprintf( _n( 'The minimum hire for this machine is %d day.', 'The minimum hire for this machine is %d days.', $l['min_days'], 'boomyard-core' ), $l['min_days'] ) );
			}
			if ( ! boomyard_range_free( $item, $start, $end ) ) {
				$fail( __( 'Those days overlap another booking. Choose different days.', 'boomyard-core' ) );
			}
			$delivery = 'delivery' === $l['fulfil'] || ( 'both' === $l['fulfil'] && isset( $_POST['fulfil'] ) && 'delivery' === $_POST['fulfil'] );
			$site     = isset( $_POST['site'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['site'] ) ), 0, 120 ) : '';
			if ( $delivery && '' === $site ) {
				$fail( __( 'Add the site town or postcode so the owner can confirm delivery.', 'boomyard-core' ) );
			}
			$plan  = isset( $_POST['protection'] ) && 'own' === $_POST['protection'] ? 'own' : 'standard';
			$quote = boomyard_rental_quote(
				$l,
				$days,
				array(
					'delivery'   => $delivery,
					'operator'   => ! empty( $_POST['operator'] ),
					'protection' => $plan,
				)
			);
			$meta += array(
				'start'           => $start,
				'end'             => $end,
				'days'            => $days,
				'fulfil'          => $delivery ? 'delivery' : 'pickup',
				'site'            => $site,
				'delivery'        => $quote['delivery'],
				'operator'        => $quote['operator'],
				'protection_plan' => $plan,
				'deposit'         => $quote['deposit'],
			);
			if ( 'quote' === $kind ) {
				$amount = isset( $_POST['amount'] ) ? round( (float) $_POST['amount'], 2 ) : 0;
				if ( $amount <= 0 || $amount >= $quote['rate'] ) {
					/* translators: %s: list price */
					$fail( sprintf( __( 'Propose less than the listed machine price for that period (%s). To pay the listed price, book it directly.', 'boomyard-core' ), boomyard_money( $quote['rate'] ) ) );
				}
				$protection = 'own' === $plan ? 0 : round( $amount * (float) boomyard_setting( 'protection_pct' ) / 100, 2 );
				$meta      += array(
					'amount'     => $amount,
					'list_total' => $quote['rate'],
					'protection' => $protection,
					'total'      => round( $amount + $quote['operator'] + $quote['delivery'] + $protection + $quote['deposit'], 2 ),
				);
				/* translators: %d: weeks */
				$title = sprintf( __( '%d-week quote', 'boomyard-core' ), $weeks );
			} else {
				$meta   += array(
					'amount'     => $quote['rate'],
					'rate_label' => $quote['rate_label'],
					'protection' => $quote['protection'],
					'total'      => $quote['total'],
				);
				$instant = (bool) $l['instant'];
				$title   = __( 'Rental', 'boomyard-core' );
			}
		}
		$title .= ': ' . $post->post_title;
	}

	// One open request of the same kind per renter and item.
	$dupe = boomyard_find_deals(
		array(
			array( 'key' => '_by_item', 'value' => $item ),
			array( 'key' => '_by_buyer', 'value' => $uid ),
			array( 'key' => '_by_kind', 'value' => in_array( $kind, boomyard_hire_kinds(), true ) ? boomyard_hire_kinds() : array( $kind ), 'compare' => 'IN' ),
			array( 'key' => '_by_status', 'value' => array( 'requested', 'countered' ), 'compare' => 'IN' ),
		),
		1
	);
	if ( $dupe ) {
		boomyard_notice( __( 'You already have a request waiting for this machine. Open it to follow up.', 'boomyard-core' ), 'info' );
		wp_safe_redirect( boomyard_dashboard_url( 'deals', array( 'deal' => $dupe[0] ) ) );
		exit;
	}

	$deal_id = wp_insert_post(
		array(
			'post_type'   => 'by_deal',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_author' => $uid,
		),
		true
	);
	if ( is_wp_error( $deal_id ) ) {
		$fail( $deal_id->get_error_message() );
	}
	foreach ( $meta as $k => $v ) {
		update_post_meta( $deal_id, '_by_' . $k, $v );
	}
	boomyard_deal_log( $deal_id, 'requested', $uid, $note );
	boomyard_deal_event( $deal_id, boomyard_deal_event_text( $deal_id, 'requested' ), $uid );
	if ( $note ) {
		boomyard_send_message( $uid, $seller, $item, $note, $deal_id );
	}
	do_action( 'boomyard_deal_created', $deal_id, $kind );

	if ( $instant ) {
		// Instant book: the owner pre-approved these dates.
		update_post_meta( $deal_id, '_by_instant', 1 );
		boomyard_deal_set_status( $deal_id, 'accepted', 0, __( 'Instant book', 'boomyard-core' ) );
		boomyard_notice( __( 'Booked instantly. Pay now to lock in your dates; the owner has been told.', 'boomyard-core' ) );
	} else {
		boomyard_deal_notify( $deal_id, $seller, 'requested' );
		boomyard_notice( boomyard_deal_event_text( $deal_id, 'requested_buyer' ) );
	}
	wp_safe_redirect( boomyard_dashboard_url( 'deals', array( 'deal' => $deal_id ) ) );
	exit;
}
add_action( 'admin_post_boomyard_deal', 'boomyard_handle_deal_request' );
add_action( 'admin_post_nopriv_boomyard_deal', 'boomyard_handle_deal_request' );

/**
 * Append to a booking's history.
 *
 * @param int    $deal_id Booking.
 * @param string $status  New status.
 * @param int    $actor   User.
 * @param string $text    Note.
 */
function boomyard_deal_log( $deal_id, $status, $actor, $text = '' ) {
	$log   = (array) get_post_meta( $deal_id, '_by_log', true );
	$log[] = array(
		't' => current_time( 'mysql', true ),
		's' => $status,
		'a' => (int) $actor,
		'n' => $text,
	);
	update_post_meta( $deal_id, '_by_log', $log );
}

/**
 * Plain-language text for a booking event.
 *
 * @param int    $deal_id Booking.
 * @param string $event   Event.
 * @return string
 */
function boomyard_deal_event_text( $deal_id, $event ) {
	$d     = boomyard_deal( $deal_id );
	$item  = get_the_title( $d['item'] );
	$buyer = boomyard_member_name( $d['buyer'] );
	$range = $d['start'] ? date_i18n( 'j M', strtotime( $d['start'] ) ) . ' – ' . date_i18n( 'j M', strtotime( $d['end'] ) ) : '';
	$hire  = in_array( $d['kind'], boomyard_hire_kinds(), true );
	switch ( $event ) {
		case 'requested':
			switch ( $d['kind'] ) {
				case 'rental':
					/* translators: 1: renter, 2: item, 3: dates, 4: total */
					return sprintf( __( '%1$s asked to hire %2$s for %3$s (%4$s).', 'boomyard-core' ), $buyer, $item, $range, boomyard_money( $d['amount'] ) );
				case 'quote':
					/* translators: 1: renter, 2: amount, 3: item, 4: dates */
					return sprintf( __( '%1$s proposed %2$s to hire %3$s for %4$s.', 'boomyard-core' ), $buyer, boomyard_money( $d['amount'] ), $item, $range );
				case 'viewing':
					/* translators: 1: renter, 2: item, 3: date, 4: time */
					return sprintf( __( '%1$s asked to inspect %2$s at your yard on %3$s at %4$s.', 'boomyard-core' ), $buyer, $item, date_i18n( 'l j F', strtotime( $d['date'] ) ), boomyard_slots()[ $d['slot'] ] ?? $d['slot'] );
				case 'service':
					/* translators: 1: renter, 2: item, 3: date */
					return sprintf( __( '%1$s booked %2$s starting %3$s.', 'boomyard-core' ), $buyer, $item, date_i18n( 'l j F', strtotime( $d['date'] ) ) );
			}
			break;
		case 'requested_buyer':
			return 'viewing' === $d['kind']
				? __( 'Inspection requested. The owner will confirm or suggest another time.', 'boomyard-core' )
				/* translators: %d: hours */
				: sprintf( __( 'Request sent. Nothing is charged until the owner accepts, usually within %d hours.', 'boomyard-core' ), (int) boomyard_setting( 'request_hours' ) );
		case 'accepted':
			if ( 'viewing' === $d['kind'] ) {
				/* translators: %s: item */
				return sprintf( __( 'Inspection confirmed for %s. The owner will message you the yard address.', 'boomyard-core' ), $item );
			}
			/* translators: 1: item, 2: amount */
			return sprintf( __( 'Confirmed: %1$s. Pay %2$s to lock in the dates. Boomyard holds it until the job is done.', 'boomyard-core' ), $item, boomyard_money( $d['total'] ) );
		case 'countered':
			/* translators: 1: amount, 2: item */
			return sprintf( __( 'The owner countered with %1$s for %2$s.', 'boomyard-core' ), boomyard_money( $d['amount'] ), $item );
		case 'declined':
			/* translators: %s: item */
			return sprintf( __( 'Declined: %s.', 'boomyard-core' ), $item );
		case 'cancelled':
			/* translators: %s: item */
			return sprintf( __( 'Cancelled: %s.', 'boomyard-core' ), $item );
		case 'paid':
			/* translators: 1: amount, 2: item */
			return sprintf( __( 'Payment of %1$s received and held for %2$s.', 'boomyard-core' ), boomyard_money( $d['total'] ), $item );
		case 'shipped':
			if ( $hire ) {
				return 'delivery' === $d['fulfil']
					? __( 'Delivered to site and on hire. Walk round it with the driver and photograph any marks.', 'boomyard-core' )
					: __( 'Collected from the yard and on hire. Photograph any marks before you start work.', 'boomyard-core' );
			}
			return __( 'The pro marked the work as done. Check it and confirm.', 'boomyard-core' );
		case 'completed':
			return $hire
				? __( 'Returned in the same condition. The deposit is released and the owner is paid. You can now review each other.', 'boomyard-core' )
				: __( 'Completed. Payment released to the pro. You can now review each other.', 'boomyard-core' );
		case 'disputed':
			return __( 'A problem was reported. Boomyard support will contact both of you within one working day. The payment and deposit stay held.', 'boomyard-core' );
		case 'expired':
			return __( 'This request expired without a reply.', 'boomyard-core' );
	}
	return '';
}

/**
 * Post a booking event into the item thread.
 *
 * @param int    $deal_id Booking.
 * @param string $text    Text.
 * @param int    $actor   Who caused it.
 */
function boomyard_deal_event( $deal_id, $text, $actor ) {
	$d     = boomyard_deal( $deal_id );
	$other = (int) $actor === $d['buyer'] ? $d['seller'] : $d['buyer'];
	boomyard_send_message( (int) $actor ? (int) $actor : $d['seller'], $other, $d['item'], $text, $deal_id, 'event' );
}

/**
 * Email a party about a booking change.
 *
 * @param int    $deal_id Booking.
 * @param int    $to      User.
 * @param string $event   Event.
 */
function boomyard_deal_notify( $deal_id, $to, $event ) {
	$prefs = (array) get_user_meta( $to, '_by_notify', true );
	if ( isset( $prefs['deals'] ) && ! $prefs['deals'] ) {
		return;
	}
	$text = boomyard_deal_event_text( $deal_id, $event );
	boomyard_mail(
		$to,
		/* translators: %s: booking title */
		sprintf( __( 'Update: %s', 'boomyard-core' ), get_the_title( $deal_id ) ),
		boomyard_deal_status_label( get_post_meta( $deal_id, '_by_status', true ), get_post_meta( $deal_id, '_by_kind', true ) ),
		array( $text ),
		array( __( 'Open the booking', 'boomyard-core' ), boomyard_dashboard_url( 'deals', array( 'deal' => $deal_id ) ) )
	);
}

/**
 * Which actions can this user take on this booking right now?
 *
 * @param int $deal_id Booking.
 * @param int $user_id User.
 * @return array action => label.
 */
function boomyard_deal_actions( $deal_id, $user_id ) {
	$d        = boomyard_deal( $deal_id );
	$isbuyer  = $d['buyer'] === (int) $user_id;
	$isseller = $d['seller'] === (int) $user_id;
	$hire     = in_array( $d['kind'], boomyard_hire_kinds(), true );
	$a        = array();
	switch ( $d['status'] ) {
		case 'requested':
			if ( $isseller ) {
				$a['accept'] = 'viewing' === $d['kind'] ? __( 'Confirm inspection', 'boomyard-core' ) : __( 'Accept booking', 'boomyard-core' );
				if ( 'quote' === $d['kind'] ) {
					$a['accept']  = __( 'Accept quote', 'boomyard-core' );
					$a['counter'] = __( 'Counter-quote', 'boomyard-core' );
				}
				$a['decline'] = __( 'Decline', 'boomyard-core' );
			}
			if ( $isbuyer ) {
				$a['cancel'] = __( 'Withdraw request', 'boomyard-core' );
			}
			break;
		case 'countered':
			if ( $isbuyer ) {
				$a['accept_counter'] = __( 'Accept counter-quote', 'boomyard-core' );
				$a['decline']        = __( 'Decline', 'boomyard-core' );
			}
			if ( $isseller ) {
				$a['cancel'] = __( 'Withdraw counter-quote', 'boomyard-core' );
			}
			break;
		case 'accepted':
			if ( 'viewing' === $d['kind'] ) {
				if ( $isbuyer || $isseller ) {
					$a['complete'] = __( 'Mark inspection done', 'boomyard-core' );
					$a['cancel']   = __( 'Cancel inspection', 'boomyard-core' );
				}
			} else {
				if ( $isbuyer ) {
					/* translators: %s: amount */
					$a['pay'] = sprintf( __( 'Pay %s', 'boomyard-core' ), boomyard_money( $d['total'] ) );
				}
				if ( $isbuyer || $isseller ) {
					$a['cancel'] = __( 'Cancel', 'boomyard-core' );
				}
			}
			break;
		case 'paid':
			if ( $isseller ) {
				$a['ship'] = $hire
					? ( 'delivery' === $d['fulfil'] ? __( 'Mark delivered to site', 'boomyard-core' ) : __( 'Mark collected from the yard', 'boomyard-core' ) )
					: __( 'Mark work done', 'boomyard-core' );
			}
			break;
		case 'shipped':
			if ( $hire ) {
				if ( $isseller ) {
					$a['complete'] = __( 'Confirm returned in the same condition', 'boomyard-core' );
					$a['problem']  = __( 'Report damage', 'boomyard-core' );
				}
				if ( $isbuyer ) {
					$a['problem'] = __( 'Report a breakdown', 'boomyard-core' );
				}
			} elseif ( $isbuyer ) {
				$a['complete'] = __( 'Confirm the work is done', 'boomyard-core' );
				$a['problem']  = __( 'Report a problem', 'boomyard-core' );
			}
			break;
	}
	return apply_filters( 'boomyard_deal_actions', $a, $deal_id, $user_id );
}

/**
 * Change a booking's status and tell the other side.
 *
 * @param int    $deal_id Booking.
 * @param string $status  New status.
 * @param int    $actor   User (0 for the system).
 * @param string $note    Note.
 */
function boomyard_deal_set_status( $deal_id, $status, $actor, $note = '' ) {
	$d = boomyard_deal( $deal_id );
	update_post_meta( $deal_id, '_by_status', $status );
	boomyard_deal_log( $deal_id, $status, $actor, $note );

	if ( 'accepted' === $status && 'viewing' !== $d['kind'] ) {
		// Commission is on the hire (machine plus operator) or the service package, never on delivery, protection or the deposit.
		$base = 'service' === $d['kind'] ? $d['amount'] : $d['amount'] + $d['operator'];
		update_post_meta( $deal_id, '_by_fee', boomyard_fee_for( $base, $d['kind'] ) );
	}
	if ( 'paid' === $status ) {
		update_post_meta( $deal_id, '_by_paid_at', current_time( 'mysql', true ) );
	}
	if ( 'shipped' === $status ) {
		update_post_meta( $deal_id, '_by_shipped_at', current_time( 'mysql', true ) );
	}
	if ( 'completed' === $status && 'viewing' !== $d['kind'] ) {
		update_user_meta( $d['seller'], '_by_sales', (int) get_user_meta( $d['seller'], '_by_sales', true ) + 1 );
		if ( in_array( $d['kind'], boomyard_hire_kinds(), true ) ) {
			update_post_meta( $d['item'], '_by_hires', (int) get_post_meta( $d['item'], '_by_hires', true ) + 1 );
		}
	}

	boomyard_deal_event( $deal_id, boomyard_deal_event_text( $deal_id, $status ), $actor );
	$targets = $actor ? array( (int) $actor === $d['buyer'] ? $d['seller'] : $d['buyer'] ) : array( $d['buyer'], $d['seller'] );
	foreach ( $targets as $to ) {
		boomyard_deal_notify( $deal_id, $to, $status );
	}
	if ( 'disputed' === $status ) {
		foreach ( boomyard_moderator_emails() as $email ) {
			boomyard_mail(
				$email,
				/* translators: %s: booking */
				sprintf( __( 'Problem reported: %s', 'boomyard-core' ), get_the_title( $deal_id ) ),
				__( 'A booking needs support', 'boomyard-core' ),
				array( $note ),
				array( __( 'Open the booking', 'boomyard-core' ), admin_url( 'post.php?post=' . $deal_id . '&action=edit' ) )
			);
		}
	}
	do_action( 'boomyard_deal_status', $deal_id, $status, $actor );
}

/**
 * Handle a booking action button from the dashboard.
 */
function boomyard_handle_deal_action() {
	$uid     = get_current_user_id();
	$deal_id = isset( $_POST['deal_id'] ) ? absint( $_POST['deal_id'] ) : 0;
	if ( ! $uid || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_deal_action_' . $deal_id ) ) {
		boomyard_notice( __( 'The form expired. Please try again.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$do      = isset( $_POST['by_do'] ) ? sanitize_key( $_POST['by_do'] ) : '';
	$allowed = boomyard_deal_actions( $deal_id, $uid );
	if ( ! isset( $allowed[ $do ] ) ) {
		boomyard_notice( __( 'That step is not available any more. The booking may have changed; check its latest status.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$d    = boomyard_deal( $deal_id );
	$note = isset( $_POST['note'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['note'] ) ), 0, 1000 ) : '';
	$hire = in_array( $d['kind'], boomyard_hire_kinds(), true );

	switch ( $do ) {
		case 'accept':
		case 'accept_counter':
			if ( $hire && ! boomyard_range_free( $d['item'], $d['start'], $d['end'] ) ) {
				boomyard_notice( __( 'Those days now overlap another confirmed booking. Decline this request or agree other dates in messages.', 'boomyard-core' ), 'error' );
				boomyard_back();
			}
			boomyard_deal_set_status( $deal_id, 'accepted', $uid, $note );
			boomyard_notice( 'accept_counter' === $do ? __( 'Counter-quote accepted. Pay to lock in the dates.', 'boomyard-core' ) : __( 'Accepted. We told the renter.', 'boomyard-core' ) );
			break;
		case 'counter':
			$amount = isset( $_POST['amount'] ) ? round( (float) $_POST['amount'], 2 ) : 0;
			if ( $amount <= $d['amount'] || $amount > $d['list_total'] ) {
				/* translators: 1: proposal, 2: list price */
				boomyard_notice( sprintf( __( 'Counter with an amount between %1$s and %2$s.', 'boomyard-core' ), boomyard_money( $d['amount'] ), boomyard_money( $d['list_total'] ) ), 'error' );
				boomyard_back();
			}
			$protection = 'own' === $d['protection_plan'] ? 0 : round( $amount * (float) boomyard_setting( 'protection_pct' ) / 100, 2 );
			update_post_meta( $deal_id, '_by_amount', $amount );
			update_post_meta( $deal_id, '_by_protection', $protection );
			update_post_meta( $deal_id, '_by_total', round( $amount + $d['operator'] + $d['delivery'] + $protection + $d['deposit'], 2 ) );
			boomyard_deal_set_status( $deal_id, 'countered', $uid, $note );
			boomyard_notice( __( 'Counter-quote sent.', 'boomyard-core' ) );
			break;
		case 'decline':
		case 'cancel':
			boomyard_deal_set_status( $deal_id, 'decline' === $do ? 'declined' : 'cancelled', $uid, $note );
			boomyard_notice( 'decline' === $do ? __( 'Declined. We let them know.', 'boomyard-core' ) : __( 'Cancelled. We let them know.', 'boomyard-core' ) );
			break;
		case 'pay':
			$url = apply_filters( 'boomyard_payment_url', '', $deal_id, $d );
			if ( $url ) {
				wp_redirect( $url ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- gateway URL.
				exit;
			}
			if ( ! apply_filters( 'boomyard_test_payments', (bool) get_option( 'boomyard_test_payments', 1 ) ) ) {
				boomyard_notice( boomyard_setting( 'payment_note' ), 'info' );
				boomyard_back();
			}
			update_post_meta( $deal_id, '_by_payment_method', 'test' );
			boomyard_deal_set_status( $deal_id, 'paid', $uid, __( 'Test payment', 'boomyard-core' ) );
			boomyard_notice( $hire ? __( 'Payment received and held. Your dates are locked in.', 'boomyard-core' ) : __( 'Payment received and held. The pro has been told.', 'boomyard-core' ) );
			break;
		case 'ship':
			boomyard_deal_set_status( $deal_id, 'shipped', $uid, $note );
			boomyard_notice( __( 'Marked. We told the other person.', 'boomyard-core' ) );
			break;
		case 'complete':
			boomyard_deal_set_status( $deal_id, 'completed', $uid, $note );
			boomyard_notice( __( 'Completed. Leave a review to help other contractors.', 'boomyard-core' ) );
			break;
		case 'problem':
			if ( mb_strlen( $note ) < 10 ) {
				boomyard_notice( __( 'Describe the problem in a sentence or two, with what you saw and when, so support can help.', 'boomyard-core' ), 'error' );
				boomyard_back();
			}
			boomyard_deal_set_status( $deal_id, 'disputed', $uid, $note );
			boomyard_notice( __( 'Reported. The payment and deposit stay held while support looks into it.', 'boomyard-core' ), 'info' );
			break;
	}
	wp_safe_redirect( boomyard_dashboard_url( 'deals', array( 'deal' => $deal_id ) ) );
	exit;
}
add_action( 'admin_post_boomyard_deal_action', 'boomyard_handle_deal_action' );

/**
 * Hourly: expire unanswered requests, release deposits after the return window and close finished services.
 */
function boomyard_hourly() {
	$req_hours = (int) boomyard_setting( 'request_hours' );
	foreach ( boomyard_find_deals( array( array( 'key' => '_by_status', 'value' => array( 'requested', 'countered' ), 'compare' => 'IN' ) ) ) as $id ) {
		if ( strtotime( get_post_field( 'post_modified_gmt', $id ) . ' UTC' ) < time() - $req_hours * HOUR_IN_SECONDS ) {
			$log  = (array) get_post_meta( $id, '_by_log', true );
			$last = $log ? end( $log ) : null;
			if ( $last && strtotime( $last['t'] . ' UTC' ) > time() - $req_hours * HOUR_IN_SECONDS ) {
				continue;
			}
			boomyard_deal_set_status( $id, 'expired', 0 );
		}
	}
	$hours = (int) boomyard_setting( 'return_hours' );
	foreach ( boomyard_find_deals( array( array( 'key' => '_by_status', 'value' => 'shipped' ) ) ) as $id ) {
		$d = boomyard_deal( $id );
		if ( in_array( $d['kind'], boomyard_hire_kinds(), true ) ) {
			// The owner has the return window after the last hire day to report damage.
			$due = strtotime( $d['end'] . ' 23:59:59' ) + $hours * HOUR_IN_SECONDS;
			if ( $d['end'] && $due < time() ) {
				boomyard_deal_set_status( $id, 'completed', 0, __( 'Closed automatically: no damage was reported in the return window, so the deposit is released.', 'boomyard-core' ) );
			}
		} elseif ( $d['shipped_at'] && strtotime( $d['shipped_at'] . ' UTC' ) < time() - ( 2 * DAY_IN_SECONDS + $hours * HOUR_IN_SECONDS ) ) {
			boomyard_deal_set_status( $id, 'completed', 0, __( 'Completed automatically after the check window.', 'boomyard-core' ) );
		}
	}
}
add_action( 'boomyard_hourly', 'boomyard_hourly' );

/**
 * Render one booking as a card with history and the actions this user can take.
 *
 * @param int  $deal_id Booking.
 * @param int  $user_id Viewer.
 * @param bool $full    Show history and forms.
 */
function boomyard_render_deal( $deal_id, $user_id, $full = false ) {
	$d       = boomyard_deal( $deal_id );
	$isbuyer = $d['buyer'] === (int) $user_id;
	$other   = $isbuyer ? $d['seller'] : $d['buyer'];
	$item    = get_post( $d['item'] );
	$actions = boomyard_deal_actions( $deal_id, $user_id );
	$url     = boomyard_dashboard_url( 'deals', array( 'deal' => $deal_id ) );
	$hire    = in_array( $d['kind'], boomyard_hire_kinds(), true );
	?>
	<article class="by-deal by-deal--<?php echo esc_attr( $d['status'] ); ?><?php echo $full ? ' by-deal--full' : ''; ?>">
		<div class="by-deal__thumb"><?php echo $item ? get_the_post_thumbnail( $item, 'thumbnail' ) : ''; ?></div>
		<div class="by-deal__main">
			<p class="by-deal__kind"><?php echo esc_html( boomyard_deal_kinds()[ $d['kind'] ] ?? '' ); ?><?php if ( $d['instant'] ) : ?> <span class="by-instant"><?php esc_html_e( 'Instant book', 'boomyard-core' ); ?></span><?php endif; ?> <span class="by-status by-status--<?php echo esc_attr( $d['status'] ); ?>"><?php echo esc_html( boomyard_deal_status_label( $d['status'], $d['kind'] ) ); ?></span></p>
			<h3 class="by-deal__title"><?php if ( $full ) { echo esc_html( $item ? $item->post_title : get_the_title( $deal_id ) ); } else { ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $item ? $item->post_title : get_the_title( $deal_id ) ); ?></a><?php } ?></h3>
			<p class="by-deal__who">
				<?php
				/* translators: %s: member name */
				printf( esc_html( $isbuyer ? __( 'With %s', 'boomyard-core' ) : __( 'From %s', 'boomyard-core' ) ), '<a href="' . esc_url( boomyard_member_url( $other ) ) . '">' . esc_html( boomyard_member_name( $other ) ) . '</a>' );
				?>
			</p>
			<dl class="by-deal__facts">
				<?php if ( $d['start'] ) : ?>
					<div><dt><?php esc_html_e( 'Dates', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( date_i18n( 'D j M', strtotime( $d['start'] ) ) . ' – ' . date_i18n( 'D j M', strtotime( $d['end'] ) ) ); ?> <span class="by-muted">(<?php /* translators: %d: days */ echo esc_html( sprintf( _n( '%d day', '%d days', $d['days'], 'boomyard-core' ), $d['days'] ) ); ?>)</span></dd></div>
				<?php endif; ?>
				<?php if ( $d['date'] ) : ?>
					<div><dt><?php echo 'viewing' === $d['kind'] ? esc_html__( 'Inspection', 'boomyard-core' ) : esc_html__( 'Starts', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( date_i18n( 'D j M', strtotime( $d['date'] ) ) . ( $d['slot'] ? ', ' . ( boomyard_slots()[ $d['slot'] ] ?? $d['slot'] ) : '' ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['package'] ) : ?>
					<div><dt><?php esc_html_e( 'Package', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( boomyard_service( $d['item'] )['packages'][ $d['package'] ]['name'] ?? $d['package'] ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $hire ) : ?>
					<div><dt><?php esc_html_e( 'Hire', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( boomyard_money( $d['amount'] ) ); ?><?php if ( $d['rate_label'] ) : ?> <span class="by-muted">(<?php echo esc_html( $d['rate_label'] ); ?>)</span><?php endif; ?></dd></div>
					<div><dt><?php esc_html_e( 'Handover', 'boomyard-core' ); ?></dt><dd><?php echo 'delivery' === $d['fulfil'] ? esc_html( sprintf( /* translators: %s: site */ __( 'Delivered to %s', 'boomyard-core' ), $d['site'] ) ) : esc_html__( 'Yard pickup', 'boomyard-core' ); ?></dd></div>
					<?php if ( $d['operator'] > 0 ) : ?><div><dt><?php esc_html_e( 'Operator', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( boomyard_money( $d['operator'] ) ); ?></dd></div><?php endif; ?>
					<div><dt><?php esc_html_e( 'Protection', 'boomyard-core' ); ?></dt><dd><?php echo 'own' === $d['protection_plan'] ? esc_html__( 'Own insurance', 'boomyard-core' ) : esc_html( boomyard_money( $d['protection'] ) ); ?></dd></div>
					<?php if ( $d['deposit'] > 0 ) : ?><div><dt><?php esc_html_e( 'Deposit', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( boomyard_money( $d['deposit'] ) ); ?></dd></div><?php endif; ?>
				<?php elseif ( $d['site'] ) : ?>
					<div><dt><?php esc_html_e( 'Site', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( $d['site'] ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['total'] > 0 ) : ?>
					<div class="by-deal__total"><dt><?php esc_html_e( 'Total', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( boomyard_money( $d['total'] ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( ! $isbuyer && $d['fee'] > 0 ) : ?>
					<div><dt><?php esc_html_e( 'You receive', 'boomyard-core' ); ?></dt><dd><?php echo esc_html( boomyard_money( ( 'service' === $d['kind'] ? $d['amount'] : $d['amount'] + $d['operator'] + $d['delivery'] ) - $d['fee'], true ) ); ?></dd></div>
				<?php endif; ?>
			</dl>

			<?php if ( $full && $actions ) : ?>
				<div class="by-deal__actions">
					<?php foreach ( $actions as $do => $label ) : ?>
						<?php
						$needs_form = in_array( $do, array( 'counter', 'problem', 'decline' ), true );
						$primary    = in_array( $do, array( 'accept', 'accept_counter', 'pay', 'complete', 'ship' ), true );
						?>
						<?php if ( $needs_form ) : ?>
							<details class="by-deal__more">
								<summary class="by-btn<?php echo 'problem' === $do ? ' by-btn--ghost' : ''; ?>"><?php echo esc_html( $label ); ?></summary>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="by-form">
									<input type="hidden" name="action" value="boomyard_deal_action">
									<input type="hidden" name="deal_id" value="<?php echo esc_attr( $deal_id ); ?>">
									<input type="hidden" name="by_do" value="<?php echo esc_attr( $do ); ?>">
									<?php wp_nonce_field( 'boomyard_deal_action_' . $deal_id, 'by_nonce' ); ?>
									<?php if ( 'counter' === $do ) : ?>
										<p class="by-field"><label><?php esc_html_e( 'Your counter-quote for the whole period', 'boomyard-core' ); ?><span class="by-input-money"><span><?php echo esc_html( boomyard_setting( 'currency' ) ); ?></span><input type="number" name="amount" min="<?php echo esc_attr( (int) $d['amount'] + 1 ); ?>" max="<?php echo esc_attr( (int) $d['list_total'] ); ?>" step="1" required></span></label>
											<span class="by-help"><?php /* translators: %s: list price */ echo esc_html( sprintf( __( 'Listed price for these dates: %s.', 'boomyard-core' ), boomyard_money( $d['list_total'] ) ) ); ?></span></p>
									<?php endif; ?>
									<p class="by-field"><label><?php echo 'problem' === $do ? esc_html__( 'What happened? Include photos in messages.', 'boomyard-core' ) : esc_html__( 'Note (optional)', 'boomyard-core' ); ?><textarea name="note" rows="2" maxlength="1000" <?php echo 'problem' === $do ? 'required' : ''; ?>></textarea></label></p>
									<button type="submit" class="by-btn by-btn--primary"><?php echo esc_html( $label ); ?></button>
								</form>
							</details>
						<?php else : ?>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<input type="hidden" name="action" value="boomyard_deal_action">
								<input type="hidden" name="deal_id" value="<?php echo esc_attr( $deal_id ); ?>">
								<input type="hidden" name="by_do" value="<?php echo esc_attr( $do ); ?>">
								<?php wp_nonce_field( 'boomyard_deal_action_' . $deal_id, 'by_nonce' ); ?>
								<button type="submit" class="by-btn<?php echo $primary ? ' by-btn--primary' : ''; ?>"><?php echo esc_html( $label ); ?></button>
							</form>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
				<?php if ( isset( $actions['pay'] ) ) : ?>
					<p class="by-help"><?php echo esc_html( boomyard_setting( 'payment_note' ) ); ?></p>
				<?php endif; ?>
			<?php elseif ( ! $full && $actions ) : ?>
				<p><a class="by-btn by-btn--small" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Respond', 'boomyard-core' ); ?></a></p>
			<?php endif; ?>

			<?php if ( $full && 'completed' === $d['status'] && 'viewing' !== $d['kind'] ) : ?>
				<?php boomyard_review_form( $deal_id, $user_id ); ?>
			<?php endif; ?>

			<?php if ( $full ) : ?>
				<ol class="by-timeline">
					<?php foreach ( array_reverse( $d['log'] ) as $entry ) : ?>
						<li><strong><?php echo esc_html( boomyard_deal_status_label( $entry['s'], $d['kind'] ) ); ?></strong> <span class="by-muted"><?php echo esc_html( boomyard_ago( $entry['t'] ) ); ?></span><?php echo ! empty( $entry['n'] ) ? '<br>' . esc_html( $entry['n'] ) : ''; ?></li>
					<?php endforeach; ?>
				</ol>
				<p><a href="<?php echo esc_url( boomyard_dashboard_url( 'messages', array( 'thread' => boomyard_thread_key( $d['item'], $d['buyer'], $d['seller'] ) ) ) ); ?>"><?php esc_html_e( 'Open the conversation', 'boomyard-core' ); ?></a></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
}
