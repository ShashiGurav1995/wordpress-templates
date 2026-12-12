<?php
/**
 * Deals: buy now, offers (with counter-offers), play-tests, rent-to-try and pro service bookings.
 *
 * Every deal is a request the seller or pro approves. Money is held from payment until the buyer
 * confirms the instrument or the work arrived as described, or until the inspection window ends.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Deal kinds.
 *
 * @return array
 */
function resonest_deal_kinds() {
	return array(
		'buy'      => __( 'Purchase', 'resonest-core' ),
		'offer'    => __( 'Offer', 'resonest-core' ),
		'playtest' => __( 'Play-test', 'resonest-core' ),
		'rental'   => __( 'Rent-to-try', 'resonest-core' ),
		'service'  => __( 'Pro service', 'resonest-core' ),
	);
}

/**
 * Status labels. "shipped" reads differently per kind.
 *
 * @param string $status Status.
 * @param string $kind   Kind.
 * @return string
 */
function resonest_deal_status_label( $status, $kind = 'buy' ) {
	$labels = array(
		'requested' => __( 'Waiting for reply', 'resonest-core' ),
		'countered' => __( 'Counter-offer', 'resonest-core' ),
		'accepted'  => 'playtest' === $kind ? __( 'Confirmed', 'resonest-core' ) : __( 'Accepted, awaiting payment', 'resonest-core' ),
		'paid'      => __( 'Paid, money held', 'resonest-core' ),
		'shipped'   => 'rental' === $kind ? __( 'With the renter', 'resonest-core' ) : ( 'service' === $kind ? __( 'Work delivered', 'resonest-core' ) : __( 'Sent or handed over', 'resonest-core' ) ),
		'completed' => __( 'Completed', 'resonest-core' ),
		'declined'  => __( 'Declined', 'resonest-core' ),
		'cancelled' => __( 'Cancelled', 'resonest-core' ),
		'expired'   => __( 'Expired', 'resonest-core' ),
		'disputed'  => __( 'Problem reported', 'resonest-core' ),
	);
	return $labels[ $status ] ?? $status;
}

/**
 * Deal data.
 *
 * @param int $id Deal ID.
 * @return array
 */
function resonest_deal( $id ) {
	$keys = array( 'kind', 'item', 'buyer', 'seller', 'amount', 'ship', 'total', 'fee', 'date', 'slot', 'start', 'end', 'days', 'package', 'fulfil', 'note', 'status', 'tracking', 'carrier', 'shipped_at', 'paid_at', 'deposit' );
	$d    = array( 'id' => (int) $id );
	foreach ( $keys as $k ) {
		$d[ $k ] = get_post_meta( $id, '_rn_' . $k, true );
	}
	foreach ( array( 'item', 'buyer', 'seller', 'days' ) as $k ) {
		$d[ $k ] = (int) $d[ $k ];
	}
	foreach ( array( 'amount', 'ship', 'total', 'fee', 'deposit' ) as $k ) {
		$d[ $k ] = (float) $d[ $k ];
	}
	$d['log'] = (array) get_post_meta( $id, '_rn_log', true );
	return $d;
}

/**
 * Open (blocking) statuses.
 *
 * @return string[]
 */
function resonest_open_statuses() {
	return array( 'requested', 'countered', 'accepted', 'paid', 'shipped', 'disputed' );
}

/**
 * Find deals by meta.
 *
 * @param array $meta  Meta query pieces.
 * @param int   $limit Max.
 * @return int[]
 */
function resonest_find_deals( $meta, $limit = 200 ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'rn_deal',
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
 * Is a play-test slot free?
 *
 * @param int    $listing Listing ID.
 * @param string $date    Y-m-d.
 * @param string $slot    H:i.
 * @return bool
 */
function resonest_slot_free( $listing, $date, $slot ) {
	return ! resonest_find_deals(
		array(
			array( 'key' => '_rn_item', 'value' => $listing ),
			array( 'key' => '_rn_kind', 'value' => 'playtest' ),
			array( 'key' => '_rn_date', 'value' => $date ),
			array( 'key' => '_rn_slot', 'value' => $slot ),
			array( 'key' => '_rn_status', 'value' => array( 'requested', 'accepted' ), 'compare' => 'IN' ),
		),
		1
	);
}

/**
 * Taken play-test slots for a listing, as "Y-m-d H:i" strings (for the booking calendar).
 *
 * @param int $listing Listing ID.
 * @return string[]
 */
function resonest_taken_slots( $listing ) {
	$out = array();
	foreach ( resonest_find_deals(
		array(
			array( 'key' => '_rn_item', 'value' => $listing ),
			array( 'key' => '_rn_kind', 'value' => 'playtest' ),
			array( 'key' => '_rn_status', 'value' => array( 'requested', 'accepted' ), 'compare' => 'IN' ),
		)
	) as $id ) {
		$out[] = get_post_meta( $id, '_rn_date', true ) . ' ' . get_post_meta( $id, '_rn_slot', true );
	}
	return $out;
}

/**
 * Rental periods already booked, as [start, end] pairs.
 *
 * @param int $listing Listing ID.
 * @return array
 */
function resonest_booked_ranges( $listing ) {
	$out = array();
	foreach ( resonest_find_deals(
		array(
			array( 'key' => '_rn_item', 'value' => $listing ),
			array( 'key' => '_rn_kind', 'value' => 'rental' ),
			array( 'key' => '_rn_status', 'value' => array( 'accepted', 'paid', 'shipped' ), 'compare' => 'IN' ),
		)
	) as $id ) {
		$out[] = array( get_post_meta( $id, '_rn_start', true ), get_post_meta( $id, '_rn_end', true ) );
	}
	return $out;
}

/**
 * Is a rental period free?
 *
 * @param int    $listing Listing ID.
 * @param string $start   Y-m-d.
 * @param string $end     Y-m-d.
 * @return bool
 */
function resonest_range_free( $listing, $start, $end ) {
	foreach ( resonest_booked_ranges( $listing ) as $r ) {
		if ( $start <= $r[1] && $end >= $r[0] ) {
			return false;
		}
	}
	return true;
}

/**
 * Validate a Y-m-d date between tomorrow and N days ahead.
 *
 * @param string $date Date.
 * @param int    $max  Max days ahead.
 * @return bool
 */
function resonest_valid_future_date( $date, $max = 60 ) {
	$d = DateTime::createFromFormat( '!Y-m-d', (string) $date, wp_timezone() );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	$today = new DateTime( 'today', wp_timezone() );
	$diff  = (int) $today->diff( $d )->format( '%r%a' );
	return $diff >= 1 && $diff <= $max;
}

/**
 * Create a deal request from a listing or service page.
 */
function resonest_handle_deal_request() {
	$uid = get_current_user_id();
	if ( ! $uid ) {
		resonest_notice( __( 'Sign in to continue. Your choice was not saved.', 'resonest-core' ), 'error' );
		wp_safe_redirect( resonest_page_url( 'account', array( 'redirect_to' => wp_get_referer() ) ) );
		exit;
	}
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_deal' ) ) {
		resonest_notice( __( 'The form expired. Please try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( ! resonest_rate_ok( 'deal', 15, HOUR_IN_SECONDS ) ) {
		resonest_notice( __( 'You have sent a lot of requests in the last hour. Try again later.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$kind = isset( $_POST['kind'] ) ? sanitize_key( $_POST['kind'] ) : '';
	$item = isset( $_POST['item'] ) ? absint( $_POST['item'] ) : 0;
	$note = isset( $_POST['note'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['note'] ) ), 0, 1000 ) : '';
	$post = get_post( $item );
	$fail = static function ( $msg ) {
		resonest_notice( $msg, 'error' );
		resonest_back();
	};

	if ( ! $post || 'publish' !== $post->post_status || ! isset( resonest_deal_kinds()[ $kind ] ) ) {
		$fail( __( 'That item is no longer available.', 'resonest-core' ) );
	}
	$seller = (int) $post->post_author;
	if ( $seller === $uid ) {
		$fail( __( 'This is your own listing.', 'resonest-core' ) );
	}
	if ( get_user_meta( $uid, '_rn_suspended', true ) ) {
		$fail( __( 'Your account is suspended. Contact support.', 'resonest-core' ) );
	}

	$meta = array(
		'kind'   => $kind,
		'item'   => $item,
		'buyer'  => $uid,
		'seller' => $seller,
		'note'   => $note,
		'status' => 'requested',
	);

	if ( 'service' === $kind ) {
		if ( 'rn_service' !== $post->post_type ) {
			$fail( __( 'That service is no longer available.', 'resonest-core' ) );
		}
		$tier = isset( $_POST['package'] ) ? sanitize_key( $_POST['package'] ) : 'basic';
		$s    = resonest_service( $item );
		if ( empty( $s['packages'][ $tier ]['price'] ) ) {
			$fail( __( 'Choose a package.', 'resonest-core' ) );
		}
		$date = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
		if ( ! resonest_valid_future_date( $date, 90 ) ) {
			$fail( __( 'Choose a date from tomorrow onwards.', 'resonest-core' ) );
		}
		$meta += array(
			'package' => $tier,
			'amount'  => $s['packages'][ $tier ]['price'],
			'total'   => $s['packages'][ $tier ]['price'],
			'date'    => $date,
		);
		$title = $s['packages'][ $tier ]['name'] . ': ' . $post->post_title;
	} else {
		if ( 'rn_listing' !== $post->post_type ) {
			$fail( __( 'That listing is no longer available.', 'resonest-core' ) );
		}
		$l = resonest_listing( $item );
		if ( $l['sold'] ) {
			$fail( __( 'This instrument has sold.', 'resonest-core' ) );
		}
		if ( in_array( $kind, array( 'buy', 'offer' ), true ) && get_post_meta( $item, '_rn_reserved', true ) ) {
			$fail( __( 'This instrument is reserved for another buyer. Save it, and we will show it again if the sale falls through.', 'resonest-core' ) );
		}
		$fulfil = isset( $_POST['fulfil'] ) && 'pickup' === $_POST['fulfil'] ? 'pickup' : 'ship';
		if ( 'ship' === $l['fulfil'] ) {
			$fulfil = 'ship';
		} elseif ( 'pickup' === $l['fulfil'] ) {
			$fulfil = 'pickup';
		}
		$ship = 'ship' === $fulfil ? $l['ship_cost'] : 0;

		switch ( $kind ) {
			case 'buy':
				$meta += array(
					'amount' => $l['price'],
					'ship'   => $ship,
					'total'  => $l['price'] + $ship,
					'fulfil' => $fulfil,
				);
				$title = __( 'Purchase', 'resonest-core' );
				break;
			case 'offer':
				$amount = isset( $_POST['amount'] ) ? round( (float) $_POST['amount'], 2 ) : 0;
				if ( ! $l['offers'] ) {
					$fail( __( 'This seller is not taking offers.', 'resonest-core' ) );
				}
				if ( $amount <= 0 || $amount >= $l['price'] ) {
					$fail( __( 'Offer less than the asking price. To pay the full price, use Buy now.', 'resonest-core' ) );
				}
				if ( $l['min_offer'] && $amount < $l['min_offer'] ) {
					/* translators: %s: minimum */
					$fail( sprintf( __( 'The seller does not consider offers under %s.', 'resonest-core' ), resonest_money( $l['min_offer'] ) ) );
				}
				$meta += array(
					'amount' => $amount,
					'ship'   => $ship,
					'total'  => $amount + $ship,
					'fulfil' => $fulfil,
				);
				$title = __( 'Offer', 'resonest-core' );
				break;
			case 'playtest':
				if ( ! $l['playtest'] ) {
					$fail( __( 'This seller does not offer play-tests.', 'resonest-core' ) );
				}
				$date = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
				$slot = isset( $_POST['slot'] ) ? sanitize_text_field( wp_unslash( $_POST['slot'] ) ) : '';
				if ( ! resonest_valid_future_date( $date, 45 ) || ! isset( resonest_slots()[ $slot ] ) ) {
					$fail( __( 'Choose a day from tomorrow onwards and a time.', 'resonest-core' ) );
				}
				if ( ! resonest_slot_free( $item, $date, $slot ) ) {
					$fail( __( 'That time was just taken. Choose another.', 'resonest-core' ) );
				}
				$meta += array(
					'date'   => $date,
					'slot'   => $slot,
					'amount' => 0,
					'total'  => 0,
				);
				$title = __( 'Play-test', 'resonest-core' );
				break;
			case 'rental':
				if ( ! $l['rental'] || $l['rent_day'] <= 0 ) {
					$fail( __( 'This instrument is not available to rent.', 'resonest-core' ) );
				}
				$start = isset( $_POST['start'] ) ? sanitize_text_field( wp_unslash( $_POST['start'] ) ) : '';
				$end   = isset( $_POST['end'] ) ? sanitize_text_field( wp_unslash( $_POST['end'] ) ) : '';
				if ( ! resonest_valid_future_date( $start, 60 ) || ! resonest_valid_future_date( $end, 75 ) || $end < $start ) {
					$fail( __( 'Choose a start day from tomorrow and an end day after it.', 'resonest-core' ) );
				}
				$days = (int) ( ( strtotime( $end ) - strtotime( $start ) ) / DAY_IN_SECONDS ) + 1;
				if ( $days > 14 ) {
					$fail( __( 'Rent-to-try lasts up to 14 days.', 'resonest-core' ) );
				}
				if ( ! resonest_range_free( $item, $start, $end ) ) {
					$fail( __( 'Those days overlap another rental. Choose different days.', 'resonest-core' ) );
				}
				$rent  = $days * $l['rent_day'];
				$meta += array(
					'start'   => $start,
					'end'     => $end,
					'days'    => $days,
					'amount'  => $rent,
					'deposit' => $l['deposit'],
					'total'   => $rent + $l['deposit'],
					'fulfil'  => 'pickup',
				);
				$title = __( 'Rent-to-try', 'resonest-core' );
				break;
		}
		$title .= ': ' . $post->post_title;
	}

	// One open request of the same kind per buyer and item.
	$dupe = resonest_find_deals(
		array(
			array( 'key' => '_rn_item', 'value' => $item ),
			array( 'key' => '_rn_buyer', 'value' => $uid ),
			array( 'key' => '_rn_kind', 'value' => 'offer' === $kind ? array( 'offer', 'buy' ) : array( $kind ), 'compare' => 'IN' ),
			array( 'key' => '_rn_status', 'value' => array( 'requested', 'countered' ), 'compare' => 'IN' ),
		),
		1
	);
	if ( $dupe ) {
		resonest_notice( __( 'You already have a request waiting for this. Open it to follow up.', 'resonest-core' ), 'info' );
		wp_safe_redirect( resonest_dashboard_url( 'deals', array( 'deal' => $dupe[0] ) ) );
		exit;
	}

	$deal_id = wp_insert_post(
		array(
			'post_type'   => 'rn_deal',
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
		update_post_meta( $deal_id, '_rn_' . $k, $v );
	}
	resonest_deal_log( $deal_id, 'requested', $uid, $note );
	resonest_deal_event( $deal_id, resonest_deal_event_text( $deal_id, 'requested' ), $uid );
	if ( $note ) {
		resonest_send_message( $uid, $seller, $item, $note, $deal_id );
	}
	resonest_deal_notify( $deal_id, $seller, 'requested' );
	do_action( 'resonest_deal_created', $deal_id, $kind );

	resonest_notice( resonest_deal_event_text( $deal_id, 'requested_buyer' ) );
	wp_safe_redirect( resonest_dashboard_url( 'deals', array( 'deal' => $deal_id ) ) );
	exit;
}
add_action( 'admin_post_resonest_deal', 'resonest_handle_deal_request' );
add_action( 'admin_post_nopriv_resonest_deal', 'resonest_handle_deal_request' );

/**
 * Append to a deal's history.
 *
 * @param int    $deal_id Deal.
 * @param string $status  New status.
 * @param int    $actor   User.
 * @param string $text    Note.
 */
function resonest_deal_log( $deal_id, $status, $actor, $text = '' ) {
	$log   = (array) get_post_meta( $deal_id, '_rn_log', true );
	$log[] = array(
		't' => current_time( 'mysql', true ),
		's' => $status,
		'a' => (int) $actor,
		'n' => $text,
	);
	update_post_meta( $deal_id, '_rn_log', $log );
}

/**
 * Plain-language text for a deal event.
 *
 * @param int    $deal_id Deal.
 * @param string $event   Event.
 * @return string
 */
function resonest_deal_event_text( $deal_id, $event ) {
	$d     = resonest_deal( $deal_id );
	$item  = get_the_title( $d['item'] );
	$buyer = resonest_member_name( $d['buyer'] );
	switch ( $event ) {
		case 'requested':
			switch ( $d['kind'] ) {
				case 'buy':
					/* translators: 1: buyer, 2: item, 3: amount */
					return sprintf( __( '%1$s wants to buy %2$s for %3$s.', 'resonest-core' ), $buyer, $item, resonest_money( $d['total'] ) );
				case 'offer':
					/* translators: 1: buyer, 2: amount, 3: item */
					return sprintf( __( '%1$s offered %2$s for %3$s.', 'resonest-core' ), $buyer, resonest_money( $d['amount'] ), $item );
				case 'playtest':
					/* translators: 1: buyer, 2: item, 3: date, 4: time */
					return sprintf( __( '%1$s asked to play-test %2$s on %3$s at %4$s.', 'resonest-core' ), $buyer, $item, date_i18n( 'l j F', strtotime( $d['date'] ) ), resonest_slots()[ $d['slot'] ] ?? $d['slot'] );
				case 'rental':
					/* translators: 1: buyer, 2: item, 3: start, 4: end */
					return sprintf( __( '%1$s asked to rent %2$s from %3$s to %4$s.', 'resonest-core' ), $buyer, $item, date_i18n( 'j M', strtotime( $d['start'] ) ), date_i18n( 'j M', strtotime( $d['end'] ) ) );
				case 'service':
					/* translators: 1: buyer, 2: item, 3: date */
					return sprintf( __( '%1$s booked %2$s for %3$s.', 'resonest-core' ), $buyer, $item, date_i18n( 'l j F', strtotime( $d['date'] ) ) );
			}
			break;
		case 'requested_buyer':
			return 'playtest' === $d['kind']
				? __( 'Play-test requested. The seller will confirm or suggest another time.', 'resonest-core' )
				: __( 'Request sent. Nothing is charged until the other person accepts.', 'resonest-core' );
		case 'accepted':
			return 'playtest' === $d['kind']
				/* translators: %s: item */
				? sprintf( __( 'Play-test confirmed for %s. The seller will message you the exact meeting place.', 'resonest-core' ), $item )
				/* translators: 1: item, 2: amount */
				: sprintf( __( 'Accepted: %1$s. Pay %2$s to continue. The money is held until you confirm everything is as described.', 'resonest-core' ), $item, resonest_money( $d['total'] ) );
		case 'countered':
			/* translators: 1: amount, 2: item */
			return sprintf( __( 'The seller countered with %1$s for %2$s.', 'resonest-core' ), resonest_money( $d['amount'] ), $item );
		case 'declined':
			/* translators: %s: item */
			return sprintf( __( 'Declined: %s.', 'resonest-core' ), $item );
		case 'cancelled':
			/* translators: %s: item */
			return sprintf( __( 'Cancelled: %s.', 'resonest-core' ), $item );
		case 'paid':
			/* translators: 1: amount, 2: item */
			return sprintf( __( 'Payment of %1$s received and held for %2$s.', 'resonest-core' ), resonest_money( $d['total'] ), $item );
		case 'shipped':
			if ( 'rental' === $d['kind'] ) {
				return __( 'Instrument handed over. Enjoy the rental.', 'resonest-core' );
			}
			if ( 'service' === $d['kind'] ) {
				return __( 'The pro marked the work as done. Check it and confirm.', 'resonest-core' );
			}
			$track = $d['tracking'] ? ' ' . sprintf( /* translators: 1: carrier, 2: number */ __( 'Tracking: %1$s %2$s.', 'resonest-core' ), $d['carrier'], $d['tracking'] ) : '';
			/* translators: %d: hours */
			return __( 'Sent or handed over.', 'resonest-core' ) . $track . ' ' . sprintf( __( 'The buyer has %d hours after delivery to check it.', 'resonest-core' ), (int) resonest_setting( 'inspection_hours' ) );
		case 'completed':
			return 'rental' === $d['kind']
				? __( 'Rental finished and returned. The deposit is released.', 'resonest-core' )
				: __( 'Completed. Payment released to the seller. You can now leave each other a review.', 'resonest-core' );
		case 'disputed':
			return __( 'A problem was reported. Resonest support will contact both of you within one working day. The payment stays held.', 'resonest-core' );
		case 'expired':
			return __( 'This request expired without a reply.', 'resonest-core' );
	}
	return '';
}

/**
 * Post a deal event into the item thread.
 *
 * @param int    $deal_id Deal.
 * @param string $text    Text.
 * @param int    $actor   Who caused it.
 */
function resonest_deal_event( $deal_id, $text, $actor ) {
	$d     = resonest_deal( $deal_id );
	$other = (int) $actor === $d['buyer'] ? $d['seller'] : $d['buyer'];
	resonest_send_message( (int) $actor ? (int) $actor : $d['seller'], $other, $d['item'], $text, $deal_id, 'event' );
}

/**
 * Email a party about a deal change.
 *
 * @param int    $deal_id Deal.
 * @param int    $to      User.
 * @param string $event   Event.
 */
function resonest_deal_notify( $deal_id, $to, $event ) {
	$prefs = (array) get_user_meta( $to, '_rn_notify', true );
	if ( isset( $prefs['deals'] ) && ! $prefs['deals'] ) {
		return;
	}
	$text = resonest_deal_event_text( $deal_id, $event );
	resonest_mail(
		$to,
		/* translators: %s: deal title */
		sprintf( __( 'Update: %s', 'resonest-core' ), get_the_title( $deal_id ) ),
		resonest_deal_status_label( get_post_meta( $deal_id, '_rn_status', true ), get_post_meta( $deal_id, '_rn_kind', true ) ),
		array( $text ),
		array( __( 'Open the deal', 'resonest-core' ), resonest_dashboard_url( 'deals', array( 'deal' => $deal_id ) ) )
	);
}

/**
 * Which actions can this user take on this deal right now?
 *
 * @param int $deal_id Deal.
 * @param int $user_id User.
 * @return array action => label.
 */
function resonest_deal_actions( $deal_id, $user_id ) {
	$d        = resonest_deal( $deal_id );
	$isbuyer  = $d['buyer'] === (int) $user_id;
	$isseller = $d['seller'] === (int) $user_id;
	$a        = array();
	switch ( $d['status'] ) {
		case 'requested':
			if ( $isseller ) {
				$a['accept']  = 'playtest' === $d['kind'] ? __( 'Confirm play-test', 'resonest-core' ) : __( 'Accept', 'resonest-core' );
				if ( 'offer' === $d['kind'] ) {
					$a['counter'] = __( 'Counter-offer', 'resonest-core' );
				}
				$a['decline'] = __( 'Decline', 'resonest-core' );
			}
			if ( $isbuyer ) {
				$a['cancel'] = __( 'Withdraw request', 'resonest-core' );
			}
			break;
		case 'countered':
			if ( $isbuyer ) {
				$a['accept_counter'] = __( 'Accept counter-offer', 'resonest-core' );
				$a['decline']        = __( 'Decline', 'resonest-core' );
			}
			if ( $isseller ) {
				$a['cancel'] = __( 'Withdraw counter-offer', 'resonest-core' );
			}
			break;
		case 'accepted':
			if ( 'playtest' === $d['kind'] ) {
				if ( $isbuyer || $isseller ) {
					$a['complete'] = __( 'Mark play-test done', 'resonest-core' );
					$a['cancel']   = __( 'Cancel play-test', 'resonest-core' );
				}
			} else {
				if ( $isbuyer ) {
					/* translators: %s: amount */
					$a['pay'] = sprintf( __( 'Pay %s', 'resonest-core' ), resonest_money( $d['total'] ) );
				}
				if ( $isbuyer || $isseller ) {
					$a['cancel'] = __( 'Cancel', 'resonest-core' );
				}
			}
			break;
		case 'paid':
			if ( $isseller ) {
				$a['ship'] = 'rental' === $d['kind'] ? __( 'Mark handed over', 'resonest-core' ) : ( 'service' === $d['kind'] ? __( 'Mark work done', 'resonest-core' ) : __( 'Mark sent or handed over', 'resonest-core' ) );
			}
			break;
		case 'shipped':
			if ( 'rental' === $d['kind'] ) {
				if ( $isseller ) {
					$a['complete'] = __( 'Confirm returned in the same condition', 'resonest-core' );
					$a['problem']  = __( 'Report damage', 'resonest-core' );
				}
			} elseif ( $isbuyer ) {
				$a['complete'] = 'service' === $d['kind'] ? __( 'Confirm the work is done', 'resonest-core' ) : __( 'Confirm it arrived as described', 'resonest-core' );
				$a['problem']  = __( 'Report a problem', 'resonest-core' );
			}
			break;
	}
	return apply_filters( 'resonest_deal_actions', $a, $deal_id, $user_id );
}

/**
 * Change a deal's status and tell the other side.
 *
 * @param int    $deal_id Deal.
 * @param string $status  New status.
 * @param int    $actor   User (0 for the system).
 * @param string $note    Note.
 */
function resonest_deal_set_status( $deal_id, $status, $actor, $note = '' ) {
	$d = resonest_deal( $deal_id );
	update_post_meta( $deal_id, '_rn_status', $status );
	resonest_deal_log( $deal_id, $status, $actor, $note );

	$buys = in_array( $d['kind'], array( 'buy', 'offer' ), true );
	if ( $buys && 'accepted' === $status ) {
		update_post_meta( $d['item'], '_rn_reserved', $deal_id );
		update_post_meta( $deal_id, '_rn_fee', resonest_fee_for( $d['amount'], $d['kind'] ) );
	}
	if ( 'service' === $d['kind'] && 'accepted' === $status ) {
		update_post_meta( $deal_id, '_rn_fee', resonest_fee_for( $d['amount'], 'service' ) );
	}
	if ( 'rental' === $d['kind'] && 'accepted' === $status ) {
		update_post_meta( $deal_id, '_rn_fee', resonest_fee_for( $d['amount'], 'rental' ) );
	}
	if ( $buys && in_array( $status, array( 'cancelled', 'declined', 'expired' ), true ) && (int) get_post_meta( $d['item'], '_rn_reserved', true ) === (int) $deal_id ) {
		delete_post_meta( $d['item'], '_rn_reserved' );
	}
	if ( $buys && 'completed' === $status ) {
		update_post_meta( $d['item'], '_rn_sold', 1 );
		update_post_meta( $d['item'], '_rn_sold_price', $d['amount'] );
		update_post_meta( $d['item'], '_rn_sold_at', current_time( 'mysql', true ) );
		delete_post_meta( $d['item'], '_rn_reserved' );
	}
	if ( 'paid' === $status ) {
		update_post_meta( $deal_id, '_rn_paid_at', current_time( 'mysql', true ) );
	}
	if ( 'shipped' === $status ) {
		update_post_meta( $deal_id, '_rn_shipped_at', current_time( 'mysql', true ) );
	}
	if ( 'completed' === $status ) {
		update_user_meta( $d['seller'], '_rn_sales', (int) get_user_meta( $d['seller'], '_rn_sales', true ) + ( 'playtest' === $d['kind'] ? 0 : 1 ) );
	}

	resonest_deal_event( $deal_id, resonest_deal_event_text( $deal_id, $status ), $actor );
	$targets = $actor ? array( (int) $actor === $d['buyer'] ? $d['seller'] : $d['buyer'] ) : array( $d['buyer'], $d['seller'] );
	foreach ( $targets as $to ) {
		resonest_deal_notify( $deal_id, $to, $status );
	}
	if ( 'disputed' === $status ) {
		foreach ( resonest_moderator_emails() as $email ) {
			resonest_mail(
				$email,
				/* translators: %s: deal */
				sprintf( __( 'Problem reported: %s', 'resonest-core' ), get_the_title( $deal_id ) ),
				__( 'A deal needs support', 'resonest-core' ),
				array( $note ),
				array( __( 'Open the deal', 'resonest-core' ), admin_url( 'post.php?post=' . $deal_id . '&action=edit' ) )
			);
		}
	}
	do_action( 'resonest_deal_status', $deal_id, $status, $actor );
}

/**
 * Handle a deal action button from the dashboard.
 */
function resonest_handle_deal_action() {
	$uid     = get_current_user_id();
	$deal_id = isset( $_POST['deal_id'] ) ? absint( $_POST['deal_id'] ) : 0;
	if ( ! $uid || ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_deal_action_' . $deal_id ) ) {
		resonest_notice( __( 'The form expired. Please try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$do      = isset( $_POST['rn_do'] ) ? sanitize_key( $_POST['rn_do'] ) : '';
	$allowed = resonest_deal_actions( $deal_id, $uid );
	if ( ! isset( $allowed[ $do ] ) ) {
		resonest_notice( __( 'That step is not available any more. The deal may have changed; check its latest status.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$d    = resonest_deal( $deal_id );
	$note = isset( $_POST['note'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['note'] ) ), 0, 1000 ) : '';

	switch ( $do ) {
		case 'accept':
			if ( in_array( $d['kind'], array( 'buy', 'offer' ), true ) ) {
				$res = (int) get_post_meta( $d['item'], '_rn_reserved', true );
				if ( $res && $res !== $deal_id ) {
					resonest_notice( __( 'You already accepted another buyer for this instrument. Cancel that deal first.', 'resonest-core' ), 'error' );
					resonest_back();
				}
			}
			if ( 'rental' === $d['kind'] && ! resonest_range_free( $d['item'], $d['start'], $d['end'] ) ) {
				resonest_notice( __( 'Those days now overlap a rental you accepted. Decline this request or ask for other days.', 'resonest-core' ), 'error' );
				resonest_back();
			}
			resonest_deal_set_status( $deal_id, 'accepted', $uid, $note );
			resonest_notice( __( 'Accepted. We told the other person.', 'resonest-core' ) );
			break;
		case 'counter':
			$amount = isset( $_POST['amount'] ) ? round( (float) $_POST['amount'], 2 ) : 0;
			$price  = (float) get_post_meta( $d['item'], '_rn_price', true );
			if ( $amount <= $d['amount'] || $amount > $price ) {
				/* translators: 1: offer, 2: price */
				resonest_notice( sprintf( __( 'Counter with an amount between %1$s and %2$s.', 'resonest-core' ), resonest_money( $d['amount'] ), resonest_money( $price ) ), 'error' );
				resonest_back();
			}
			update_post_meta( $deal_id, '_rn_amount', $amount );
			update_post_meta( $deal_id, '_rn_total', $amount + $d['ship'] );
			resonest_deal_set_status( $deal_id, 'countered', $uid, $note );
			resonest_notice( __( 'Counter-offer sent.', 'resonest-core' ) );
			break;
		case 'accept_counter':
			if ( get_post_meta( $d['item'], '_rn_reserved', true ) ) {
				resonest_notice( __( 'This instrument was reserved for someone else in the meantime.', 'resonest-core' ), 'error' );
				resonest_back();
			}
			resonest_deal_set_status( $deal_id, 'accepted', $uid, $note );
			resonest_notice( __( 'Counter-offer accepted. Pay to complete the purchase.', 'resonest-core' ) );
			break;
		case 'decline':
		case 'cancel':
			resonest_deal_set_status( $deal_id, 'decline' === $do ? 'declined' : 'cancelled', $uid, $note );
			resonest_notice( 'decline' === $do ? __( 'Declined. We let them know.', 'resonest-core' ) : __( 'Cancelled. We let them know.', 'resonest-core' ) );
			break;
		case 'pay':
			$url = apply_filters( 'resonest_payment_url', '', $deal_id, $d );
			if ( $url ) {
				wp_redirect( $url ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- gateway URL.
				exit;
			}
			if ( ! apply_filters( 'resonest_test_payments', (bool) get_option( 'resonest_test_payments', 1 ) ) ) {
				resonest_notice( resonest_setting( 'payment_note' ), 'info' );
				resonest_back();
			}
			update_post_meta( $deal_id, '_rn_payment_method', 'test' );
			resonest_deal_set_status( $deal_id, 'paid', $uid, __( 'Test payment', 'resonest-core' ) );
			resonest_notice( __( 'Payment received and held. The seller has been asked to send or hand over the instrument.', 'resonest-core' ) );
			break;
		case 'ship':
			$carrier  = isset( $_POST['carrier'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['carrier'] ) ), 0, 40 ) : '';
			$tracking = isset( $_POST['tracking'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['tracking'] ) ), 0, 60 ) : '';
			update_post_meta( $deal_id, '_rn_carrier', $carrier );
			update_post_meta( $deal_id, '_rn_tracking', $tracking );
			resonest_deal_set_status( $deal_id, 'shipped', $uid, $note );
			resonest_notice( __( 'Marked as done. We told the other person.', 'resonest-core' ) );
			break;
		case 'complete':
			resonest_deal_set_status( $deal_id, 'completed', $uid, $note );
			resonest_notice( __( 'Completed. Leave a review to help other players.', 'resonest-core' ) );
			break;
		case 'problem':
			if ( mb_strlen( $note ) < 10 ) {
				resonest_notice( __( 'Describe the problem in a sentence or two so support can help.', 'resonest-core' ), 'error' );
				resonest_back();
			}
			resonest_deal_set_status( $deal_id, 'disputed', $uid, $note );
			resonest_notice( __( 'Problem reported. The payment stays held while support looks into it.', 'resonest-core' ), 'info' );
			break;
	}
	wp_safe_redirect( resonest_dashboard_url( 'deals', array( 'deal' => $deal_id ) ) );
	exit;
}
add_action( 'admin_post_resonest_deal_action', 'resonest_handle_deal_action' );

/**
 * Hourly: expire unanswered requests and complete deliveries after the inspection window.
 */
function resonest_hourly() {
	$req_hours = (int) resonest_setting( 'request_hours' );
	foreach ( resonest_find_deals( array( array( 'key' => '_rn_status', 'value' => array( 'requested', 'countered' ), 'compare' => 'IN' ) ) ) as $id ) {
		if ( strtotime( get_post_field( 'post_modified_gmt', $id ) . ' UTC' ) < time() - $req_hours * HOUR_IN_SECONDS ) {
			$log  = (array) get_post_meta( $id, '_rn_log', true );
			$last = $log ? end( $log ) : null;
			if ( $last && strtotime( $last['t'] . ' UTC' ) > time() - $req_hours * HOUR_IN_SECONDS ) {
				continue;
			}
			resonest_deal_set_status( $id, 'expired', 0 );
		}
	}
	$hours = (int) resonest_setting( 'inspection_hours' );
	foreach ( resonest_find_deals(
		array(
			array( 'key' => '_rn_status', 'value' => 'shipped' ),
			array( 'key' => '_rn_kind', 'value' => array( 'buy', 'offer', 'service' ), 'compare' => 'IN' ),
		)
	) as $id ) {
		$at = get_post_meta( $id, '_rn_shipped_at', true );
		// Allow five days for delivery, then the inspection window.
		if ( $at && strtotime( $at . ' UTC' ) < time() - ( 5 * DAY_IN_SECONDS + $hours * HOUR_IN_SECONDS ) ) {
			resonest_deal_set_status( $id, 'completed', 0, __( 'Completed automatically after the inspection window.', 'resonest-core' ) );
		}
	}
}
add_action( 'resonest_hourly', 'resonest_hourly' );

/**
 * Render one deal as a card with history and the actions this user can take.
 *
 * @param int  $deal_id Deal.
 * @param int  $user_id Viewer.
 * @param bool $full    Show history and forms.
 */
function resonest_render_deal( $deal_id, $user_id, $full = false ) {
	$d       = resonest_deal( $deal_id );
	$isbuyer = $d['buyer'] === (int) $user_id;
	$other   = $isbuyer ? $d['seller'] : $d['buyer'];
	$item    = get_post( $d['item'] );
	$actions = resonest_deal_actions( $deal_id, $user_id );
	$url     = resonest_dashboard_url( 'deals', array( 'deal' => $deal_id ) );
	?>
	<article class="rn-deal rn-deal--<?php echo esc_attr( $d['status'] ); ?><?php echo $full ? ' rn-deal--full' : ''; ?>">
		<div class="rn-deal__thumb"><?php echo $item ? get_the_post_thumbnail( $item, 'thumbnail' ) : ''; ?></div>
		<div class="rn-deal__main">
			<p class="rn-deal__kind"><?php echo esc_html( resonest_deal_kinds()[ $d['kind'] ] ?? '' ); ?> <span class="rn-status rn-status--<?php echo esc_attr( $d['status'] ); ?>"><?php echo esc_html( resonest_deal_status_label( $d['status'], $d['kind'] ) ); ?></span></p>
			<h3 class="rn-deal__title"><?php if ( $full ) { echo esc_html( $item ? $item->post_title : get_the_title( $deal_id ) ); } else { ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $item ? $item->post_title : get_the_title( $deal_id ) ); ?></a><?php } ?></h3>
			<p class="rn-deal__who">
				<?php
				/* translators: %s: member name */
				printf( esc_html( $isbuyer ? __( 'With %s', 'resonest-core' ) : __( 'From %s', 'resonest-core' ) ), '<a href="' . esc_url( resonest_member_url( $other ) ) . '">' . esc_html( resonest_member_name( $other ) ) . '</a>' );
				?>
			</p>
			<dl class="rn-deal__facts">
				<?php if ( $d['total'] > 0 ) : ?>
					<div><dt><?php esc_html_e( 'Total', 'resonest-core' ); ?></dt><dd><?php echo esc_html( resonest_money( $d['total'] ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['date'] ) : ?>
					<div><dt><?php esc_html_e( 'Date', 'resonest-core' ); ?></dt><dd><?php echo esc_html( date_i18n( 'D j M', strtotime( $d['date'] ) ) . ( $d['slot'] ? ', ' . ( resonest_slots()[ $d['slot'] ] ?? $d['slot'] ) : '' ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['start'] ) : ?>
					<div><dt><?php esc_html_e( 'Dates', 'resonest-core' ); ?></dt><dd><?php echo esc_html( date_i18n( 'j M', strtotime( $d['start'] ) ) . ' – ' . date_i18n( 'j M', strtotime( $d['end'] ) ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['package'] ) : ?>
					<div><dt><?php esc_html_e( 'Package', 'resonest-core' ); ?></dt><dd><?php echo esc_html( resonest_service( $d['item'] )['packages'][ $d['package'] ]['name'] ?? $d['package'] ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['fulfil'] && in_array( $d['kind'], array( 'buy', 'offer' ), true ) ) : ?>
					<div><dt><?php esc_html_e( 'Delivery', 'resonest-core' ); ?></dt><dd><?php echo 'pickup' === $d['fulfil'] ? esc_html__( 'Local pickup', 'resonest-core' ) : esc_html__( 'Shipping', 'resonest-core' ); ?></dd></div>
				<?php endif; ?>
				<?php if ( ! $isbuyer && $d['fee'] > 0 ) : ?>
					<div><dt><?php esc_html_e( 'You receive', 'resonest-core' ); ?></dt><dd><?php echo esc_html( resonest_money( $d['amount'] - $d['fee'], true ) ); ?></dd></div>
				<?php endif; ?>
				<?php if ( $d['tracking'] ) : ?>
					<div><dt><?php esc_html_e( 'Tracking', 'resonest-core' ); ?></dt><dd><?php echo esc_html( trim( $d['carrier'] . ' ' . $d['tracking'] ) ); ?></dd></div>
				<?php endif; ?>
			</dl>

			<?php if ( $full && $actions ) : ?>
				<div class="rn-deal__actions">
					<?php foreach ( $actions as $do => $label ) : ?>
						<?php
						$needs_form = in_array( $do, array( 'counter', 'ship', 'problem', 'decline' ), true );
						$primary    = in_array( $do, array( 'accept', 'accept_counter', 'pay', 'complete' ), true );
						?>
						<?php if ( $needs_form ) : ?>
							<details class="rn-deal__more">
								<summary class="rn-btn<?php echo 'problem' === $do ? ' rn-btn--ghost' : ''; ?>"><?php echo esc_html( $label ); ?></summary>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="rn-form">
									<input type="hidden" name="action" value="resonest_deal_action">
									<input type="hidden" name="deal_id" value="<?php echo esc_attr( $deal_id ); ?>">
									<input type="hidden" name="rn_do" value="<?php echo esc_attr( $do ); ?>">
									<?php wp_nonce_field( 'resonest_deal_action_' . $deal_id, 'rn_nonce' ); ?>
									<?php if ( 'counter' === $do ) : ?>
										<p class="rn-field"><label><?php esc_html_e( 'Your counter-offer', 'resonest-core' ); ?><span class="rn-input-money"><span><?php echo esc_html( resonest_setting( 'currency' ) ); ?></span><input type="number" name="amount" min="<?php echo esc_attr( (int) $d['amount'] + 1 ); ?>" step="1" required></span></label></p>
									<?php elseif ( 'ship' === $do && in_array( $d['kind'], array( 'buy', 'offer' ), true ) && 'ship' === $d['fulfil'] ) : ?>
										<div class="rn-grid-2">
											<p class="rn-field"><label><?php esc_html_e( 'Carrier', 'resonest-core' ); ?><input type="text" name="carrier" maxlength="40"></label></p>
											<p class="rn-field"><label><?php esc_html_e( 'Tracking number', 'resonest-core' ); ?><input type="text" name="tracking" maxlength="60"></label></p>
										</div>
									<?php endif; ?>
									<p class="rn-field"><label><?php echo 'problem' === $do ? esc_html__( 'What went wrong?', 'resonest-core' ) : esc_html__( 'Note (optional)', 'resonest-core' ); ?><textarea name="note" rows="2" maxlength="1000" <?php echo 'problem' === $do ? 'required' : ''; ?>></textarea></label></p>
									<button type="submit" class="rn-btn rn-btn--primary"><?php echo esc_html( $label ); ?></button>
								</form>
							</details>
						<?php else : ?>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<input type="hidden" name="action" value="resonest_deal_action">
								<input type="hidden" name="deal_id" value="<?php echo esc_attr( $deal_id ); ?>">
								<input type="hidden" name="rn_do" value="<?php echo esc_attr( $do ); ?>">
								<?php wp_nonce_field( 'resonest_deal_action_' . $deal_id, 'rn_nonce' ); ?>
								<button type="submit" class="rn-btn<?php echo $primary ? ' rn-btn--primary' : ''; ?>"><?php echo esc_html( $label ); ?></button>
							</form>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
				<?php if ( isset( $actions['pay'] ) ) : ?>
					<p class="rn-help"><?php echo esc_html( resonest_setting( 'payment_note' ) ); ?></p>
				<?php endif; ?>
			<?php elseif ( ! $full && $actions ) : ?>
				<p><a class="rn-btn rn-btn--small" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Respond', 'resonest-core' ); ?></a></p>
			<?php endif; ?>

			<?php if ( $full && 'completed' === $d['status'] && 'playtest' !== $d['kind'] ) : ?>
				<?php resonest_review_form( $deal_id, $user_id ); ?>
			<?php endif; ?>

			<?php if ( $full ) : ?>
				<ol class="rn-timeline">
					<?php foreach ( array_reverse( $d['log'] ) as $entry ) : ?>
						<li><strong><?php echo esc_html( resonest_deal_status_label( $entry['s'], $d['kind'] ) ); ?></strong> <span class="rn-muted"><?php echo esc_html( resonest_ago( $entry['t'] ) ); ?></span><?php echo ! empty( $entry['n'] ) ? '<br>' . esc_html( $entry['n'] ) : ''; ?></li>
					<?php endforeach; ?>
				</ol>
				<p><a href="<?php echo esc_url( resonest_dashboard_url( 'messages', array( 'thread' => resonest_thread_key( $d['item'], $d['buyer'], $d['seller'] ) ) ) ); ?>"><?php esc_html_e( 'Open the conversation', 'resonest-core' ); ?></a></p>
			<?php endif; ?>
		</div>
	</article>
	<?php
}
