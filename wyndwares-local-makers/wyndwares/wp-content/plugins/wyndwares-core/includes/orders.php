<?php
/**
 * Request-to-buy and workshop booking.
 *
 * Flow (like a request-to-book stay): the buyer sends a request → the maker
 * accepts (optionally with a quote for made-to-order work) or declines →
 * marks it ready → either side marks it completed → the buyer can review.
 * Buyers can cancel until the order is ready. Stock and workshop seats are
 * held when the maker accepts.
 *
 * Payment in this MVP happens between buyer and maker (on collection, bank
 * transfer or the maker's payment link) and the marketplace fee is tracked
 * per completed order. See README for adding online card payments.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Human order reference.
 *
 * @param int $order_id Order ID.
 * @return string
 */
function wynd_order_ref( $order_id ) {
	return 'WW-' . str_pad( (string) $order_id, 5, '0', STR_PAD_LEFT );
}

/**
 * Typed order data.
 *
 * @param int $order_id Order ID.
 * @return array<string,mixed>
 */
function wynd_order_data( $order_id ) {
	$status = get_post_meta( $order_id, '_wynd_status', true );
	return array(
		'id'         => (int) $order_id,
		'ref'        => wynd_order_ref( $order_id ),
		'listing'    => (int) get_post_meta( $order_id, '_wynd_listing', true ),
		'title'      => (string) get_post_meta( $order_id, '_wynd_listing_title', true ),
		'kind'       => (string) get_post_meta( $order_id, '_wynd_kind', true ),
		'buyer'      => (int) get_post_meta( $order_id, '_wynd_buyer', true ),
		'maker_user' => (int) get_post_meta( $order_id, '_wynd_maker_user', true ),
		'maker'      => (int) get_post_meta( $order_id, '_wynd_maker', true ),
		'qty'        => (int) get_post_meta( $order_id, '_wynd_qty', true ),
		'unit'       => (float) get_post_meta( $order_id, '_wynd_unit', true ),
		'fee'        => (float) get_post_meta( $order_id, '_wynd_fulfil_fee', true ),
		'total'      => (float) get_post_meta( $order_id, '_wynd_total', true ),
		'estimate'   => (bool) get_post_meta( $order_id, '_wynd_estimate', true ),
		'fulfil'     => (string) get_post_meta( $order_id, '_wynd_fulfil', true ),
		'session'    => (string) get_post_meta( $order_id, '_wynd_session', true ),
		'note'       => (string) get_post_meta( $order_id, '_wynd_note', true ),
		'address'    => (string) get_post_meta( $order_id, '_wynd_address', true ),
		'status'     => isset( wynd_order_statuses()[ $status ] ) ? $status : 'requested',
		'history'    => (array) get_post_meta( $order_id, '_wynd_history', true ),
		'reviewed'   => (bool) get_post_meta( $order_id, '_wynd_reviewed', true ),
		'date'       => get_post_field( 'post_date_gmt', $order_id ),
	);
}

/**
 * Orders for a user as buyer or maker.
 *
 * @param int    $user_id User.
 * @param string $as      buyer|maker.
 * @param array  $statuses Limit to statuses.
 * @param int    $limit   Max.
 * @return int[]
 */
function wynd_user_orders( $user_id, $as = 'buyer', $statuses = array(), $limit = 50 ) {
	$meta = array(
		array(
			'key'   => 'maker' === $as ? '_wynd_maker_user' : '_wynd_buyer',
			'value' => (int) $user_id,
		),
	);
	if ( $statuses ) {
		$meta[] = array(
			'key'     => '_wynd_status',
			'value'   => $statuses,
			'compare' => 'IN',
		);
	}
	return get_posts(
		array(
			'post_type'      => 'wynd_order',
			'post_status'    => 'private',
			'posts_per_page' => $limit,
			'fields'         => 'ids',
			'meta_query'     => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/**
 * Append to an order's history.
 *
 * @param int    $order_id Order.
 * @param string $status   New status.
 * @param int    $by       User.
 * @param string $note     Note.
 */
function wynd_order_log( $order_id, $status, $by, $note = '' ) {
	$h   = (array) get_post_meta( $order_id, '_wynd_history', true );
	$h[] = array(
		't'      => time(),
		'status' => $status,
		'by'     => (int) $by,
		'note'   => $note,
	);
	update_post_meta( $order_id, '_wynd_history', $h );
}

/**
 * Create an order / booking request. Returns order ID or WP_Error.
 *
 * @param int   $buyer      Buyer user ID.
 * @param int   $listing_id Listing ID.
 * @param array $args       qty, fulfil, session, note, address.
 * @return int|WP_Error
 */
function wynd_create_order( $buyer, $listing_id, $args ) {
	if ( 'wynd_listing' !== get_post_type( $listing_id ) || 'publish' !== get_post_status( $listing_id ) ) {
		return new WP_Error( 'gone', __( 'Sorry, that listing isn’t available any more.', 'wyndwares-core' ) );
	}
	$maker_user = (int) get_post_field( 'post_author', $listing_id );
	if ( $maker_user === (int) $buyer ) {
		return new WP_Error( 'self', __( 'You can’t order from your own shop.', 'wyndwares-core' ) );
	}
	$d    = wynd_listing_data( $listing_id );
	$qty  = max( 1, min( 20, (int) $args['qty'] ) );
	$sess = '';
	$fee  = 0;
	$ful  = '';

	if ( 'workshop' === $d['kind'] ) {
		$found = null;
		foreach ( $d['sessions'] as $s ) {
			if ( $s['start'] === $args['session'] ) {
				$found = $s;
			}
		}
		if ( ! $found ) {
			return new WP_Error( 'session', __( 'Please choose one of the upcoming dates.', 'wyndwares-core' ) );
		}
		if ( $found['left'] < $qty ) {
			/* translators: %d: seats */
			return new WP_Error( 'seats', sprintf( _n( 'Only %d seat is left on that date.', 'Only %d seats are left on that date.', $found['left'], 'wyndwares-core' ), $found['left'] ) );
		}
		$sess = $found['start'];
	} else {
		$ful = in_array( $args['fulfil'], $d['fulfil'], true ) ? $args['fulfil'] : ( $d['fulfil'] ? $d['fulfil'][0] : 'pickup' );
		if ( 'delivery' === $ful ) {
			$fee = $d['delivery_fee'];
		} elseif ( 'post' === $ful ) {
			$fee = $d['post_fee'];
		}
		if ( in_array( $ful, array( 'delivery', 'post' ), true ) && strlen( trim( $args['address'] ) ) < 8 ) {
			return new WP_Error( 'address', __( 'Please add the address for delivery.', 'wyndwares-core' ) );
		}
		if ( 'product' === $d['kind'] && null !== $d['stock'] && $d['stock'] < $qty ) {
			return new WP_Error(
				'stock',
				$d['stock'] > 0
					/* translators: %d: stock */
					? sprintf( _n( 'Only %d left in stock.', 'Only %d left in stock.', $d['stock'], 'wyndwares-core' ), $d['stock'] )
					: __( 'Sorry, this has just sold out. Ask the maker if they can make another.', 'wyndwares-core' )
			);
		}
		if ( 'custom' === $d['kind'] && mb_strlen( trim( $args['note'] ) ) < 10 ) {
			return new WP_Error( 'brief', __( 'Please describe what you’d like made (size, colour, date needed…).', 'wyndwares-core' ) );
		}
	}

	$total = round( $d['price'] * $qty + $fee, 2 );
	$id    = wp_insert_post(
		array(
			'post_type'   => 'wynd_order',
			'post_status' => 'private',
			'post_author' => $buyer,
			'post_title'  => get_the_title( $listing_id ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	wp_update_post(
		array(
			'ID'         => $id,
			'post_title' => wynd_order_ref( $id ) . ' · ' . get_the_title( $listing_id ),
		)
	);
	$meta = array(
		'_wynd_listing'       => $listing_id,
		'_wynd_listing_title' => get_the_title( $listing_id ),
		'_wynd_kind'          => $d['kind'],
		'_wynd_buyer'         => (int) $buyer,
		'_wynd_maker_user'    => $maker_user,
		'_wynd_maker'         => $d['maker'],
		'_wynd_qty'           => $qty,
		'_wynd_unit'          => $d['price'],
		'_wynd_fulfil_fee'    => $fee,
		'_wynd_total'         => $total,
		'_wynd_estimate'      => 'custom' === $d['kind'] ? 1 : 0,
		'_wynd_fulfil'        => $ful,
		'_wynd_session'       => $sess,
		'_wynd_note'          => $args['note'],
		'_wynd_address'       => $args['address'],
		'_wynd_status'        => 'requested',
		'_wynd_reviewed'      => 0,
	);
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	wynd_order_log( $id, 'requested', $buyer, $args['note'] );
	return (int) $id;
}

/**
 * Change status with permission checks and side effects.
 *
 * @param int    $order_id Order.
 * @param string $to       New status.
 * @param int    $by       Acting user.
 * @param string $note     Optional note.
 * @param float  $quote    Optional final price (made-to-order accept).
 * @return true|WP_Error
 */
function wynd_set_order_status( $order_id, $to, $by, $note = '', $quote = 0.0 ) {
	$o        = wynd_order_data( $order_id );
	$is_maker = $by === $o['maker_user'];
	$is_buyer = $by === $o['buyer'];
	$is_mod   = user_can( $by, 'wynd_moderate' );
	$from     = $o['status'];

	$allowed = array(
		'accepted'  => $is_maker && 'requested' === $from,
		'declined'  => $is_maker && 'requested' === $from,
		'ready'     => $is_maker && 'accepted' === $from,
		'completed' => ( $is_maker && in_array( $from, array( 'accepted', 'ready' ), true ) ) || ( $is_buyer && 'ready' === $from ),
		'cancelled' => ( $is_buyer && in_array( $from, array( 'requested', 'accepted' ), true ) ) || ( $is_mod && ! in_array( $from, array( 'completed', 'cancelled', 'declined' ), true ) ),
	);
	if ( empty( $allowed[ $to ] ) ) {
		return new WP_Error( 'nope', __( 'That change isn’t possible for this order.', 'wyndwares-core' ) );
	}

	if ( 'accepted' === $to ) {
		$d = wynd_listing_data( $o['listing'] );
		if ( 'product' === $o['kind'] && null !== $d['stock'] ) {
			if ( $d['stock'] < $o['qty'] ) {
				return new WP_Error( 'stock', __( 'Not enough stock to accept — update your stock first.', 'wyndwares-core' ) );
			}
			update_post_meta( $o['listing'], '_wynd_stock', $d['stock'] - $o['qty'] );
		}
		if ( 'workshop' === $o['kind'] ) {
			$left = null;
			foreach ( wynd_listing_sessions( $o['listing'], false ) as $s ) {
				if ( $s['start'] === $o['session'] ) {
					$left = $s['left'];
				}
			}
			if ( null === $left || $left < $o['qty'] ) {
				return new WP_Error( 'seats', __( 'That session no longer has enough seats.', 'wyndwares-core' ) );
			}
		}
		if ( $quote > 0 ) {
			update_post_meta( $order_id, '_wynd_total', round( $quote, 2 ) );
			update_post_meta( $order_id, '_wynd_estimate', 0 );
		}
	}

	// Release held stock when an accepted order is cancelled.
	if ( 'cancelled' === $to && in_array( $from, array( 'accepted', 'ready' ), true ) && 'product' === $o['kind'] ) {
		$stock = get_post_meta( $o['listing'], '_wynd_stock', true );
		if ( '' !== $stock ) {
			update_post_meta( $o['listing'], '_wynd_stock', (int) $stock + $o['qty'] );
		}
	}

	update_post_meta( $order_id, '_wynd_status', $to );
	wynd_order_log( $order_id, $to, $by, $note );

	if ( 'completed' === $to ) {
		$plan = get_post_meta( $o['maker'], '_wynd_plan', true );
		$pct  = 'studio' === $plan ? (float) wynd_opt( 'studio_percent' ) : (float) wynd_opt( 'fee_percent' );
		update_post_meta( $order_id, '_wynd_commission', round( (float) get_post_meta( $order_id, '_wynd_total', true ) * $pct / 100, 2 ) );
		update_post_meta( $order_id, '_wynd_completed', time() );
		update_post_meta( $o['maker'], '_wynd_sales', (int) get_post_meta( $o['maker'], '_wynd_sales', true ) + 1 );
	}
	if ( 'workshop' === $o['kind'] ) {
		wynd_refresh_next_session( $o['listing'] );
	}

	wynd_order_notify( $order_id, $to, $by, $note );
	do_action( 'wynd_order_status_changed', $order_id, $to, $from, $by );
	return true;
}

/**
 * Notify the other party (email + note in the conversation).
 *
 * @param int    $order_id Order.
 * @param string $status   New status.
 * @param int    $by       Acting user.
 * @param string $note     Note.
 */
function wynd_order_notify( $order_id, $status, $by, $note ) {
	$o     = wynd_order_data( $order_id );
	$to    = $by === $o['buyer'] ? $o['maker_user'] : $o['buyer'];
	$shop  = get_the_title( $o['maker'] );
	$label = wynd_order_statuses()[ $status ];

	$lines = array(
		/* translators: 1: order ref, 2: listing */
		'requested' => sprintf( __( 'New request %1$s for “%2$s”.', 'wyndwares-core' ), $o['ref'], $o['title'] ),
		/* translators: 1: shop, 2: listing */
		'accepted'  => sprintf( __( '%1$s accepted your request for “%2$s”.', 'wyndwares-core' ), $shop, $o['title'] ),
		/* translators: 1: shop, 2: listing */
		'declined'  => sprintf( __( '%1$s couldn’t take on your request for “%2$s” this time.', 'wyndwares-core' ), $shop, $o['title'] ),
		/* translators: %s: listing */
		'ready'     => sprintf( __( '“%s” is ready.', 'wyndwares-core' ), $o['title'] ),
		/* translators: %s: listing */
		'completed' => sprintf( __( '“%s” is complete — thank you!', 'wyndwares-core' ), $o['title'] ),
		/* translators: 1: order ref, 2: listing */
		'cancelled' => sprintf( __( 'Order %1$s for “%2$s” was cancelled.', 'wyndwares-core' ), $o['ref'], $o['title'] ),
	);
	$body = $lines[ $status ];
	if ( $note ) {
		$body .= "\n\n“" . $note . '”';
	}
	if ( 'accepted' === $status && $o['maker'] ) {
		$pay = (string) get_post_meta( $o['maker'], '_wynd_payment', true );
		/* translators: %s: total */
		$body .= "\n\n" . sprintf( __( 'Total: %s', 'wyndwares-core' ), wynd_money( get_post_meta( $order_id, '_wynd_total', true ) ) );
		if ( $pay ) {
			$body .= "\n\n" . __( 'How to pay:', 'wyndwares-core' ) . ' ' . $pay;
		}
	}
	if ( 'completed' === $status && $to === $o['buyer'] ) {
		$body .= "\n\n" . __( 'If you have a moment, a short review helps other neighbours find good makers.', 'wyndwares-core' );
	}

	$thread = wynd_thread_for( $o['buyer'], $o['maker_user'], $o['listing'] );
	if ( $thread ) {
		/* translators: 1: order ref, 2: status */
		wynd_add_message( $thread, 0, sprintf( __( '%1$s · %2$s', 'wyndwares-core' ), $o['ref'], $label ) . ( $note ? ' — ' . $note : '' ) );
	}

	if ( wynd_wants_email( $to, 'orders' ) ) {
		$tab = $to === $o['maker_user'] ? 'requests' : 'orders';
		wynd_mail(
			wynd_user_email( $to ),
			/* translators: 1: ref, 2: status */
			sprintf( __( '%1$s: %2$s', 'wyndwares-core' ), $o['ref'], $label ),
			$label,
			$body,
			wynd_dashboard_url( $tab ),
			__( 'View in your dashboard', 'wyndwares-core' )
		);
	}
}

/**
 * Handle the request form on a listing page.
 */
function wynd_handle_request() {
	$listing_id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$back       = $listing_id ? get_permalink( $listing_id ) : home_url( '/' );
	if ( ! is_user_logged_in() ) {
		wp_safe_redirect( wynd_login_url( $back ) );
		exit;
	}
	check_admin_referer( 'wynd_request_' . $listing_id );
	$id = wynd_create_order(
		get_current_user_id(),
		$listing_id,
		array(
			'qty'     => absint( wynd_post_text( 'qty' ) ),
			'fulfil'  => sanitize_key( wynd_post_text( 'fulfil' ) ),
			'session' => wynd_post_text( 'session' ),
			'note'    => wynd_post_textarea( 'note' ),
			'address' => wynd_post_textarea( 'address' ),
		)
	);
	if ( is_wp_error( $id ) ) {
		wynd_flash( $id->get_error_message(), 'error' );
		wp_safe_redirect( $back . '#request' );
		exit;
	}
	wynd_order_notify( $id, 'requested', get_current_user_id(), wynd_post_textarea( 'note' ) );
	wynd_flash( __( 'Request sent! The maker usually replies within a day — you’ll get an email when they do.', 'wyndwares-core' ) );
	wp_safe_redirect( wynd_dashboard_url( 'orders', array( 'order' => $id ) ) );
	exit;
}
add_action( 'admin_post_wynd_request', 'wynd_handle_request' );
add_action( 'admin_post_nopriv_wynd_request', 'wynd_handle_request' );

/**
 * Status buttons from the dashboard.
 */
add_action(
	'admin_post_wynd_order_status',
	function () {
		$order_id = isset( $_POST['order_id'] ) ? absint( $_POST['order_id'] ) : 0;
		check_admin_referer( 'wynd_order_' . $order_id );
		if ( 'wynd_order' !== get_post_type( $order_id ) ) {
			wynd_back( wynd_dashboard_url() );
		}
		$r = wynd_set_order_status(
			$order_id,
			sanitize_key( wynd_post_text( 'to' ) ),
			get_current_user_id(),
			wynd_post_textarea( 'note' ),
			(float) wynd_post_text( 'quote' )
		);
		if ( is_wp_error( $r ) ) {
			wynd_flash( $r->get_error_message(), 'error' );
		} else {
			wynd_flash( __( 'Updated.', 'wyndwares-core' ) );
		}
		wynd_back( wynd_dashboard_url() );
	}
);

/**
 * Earnings summary for a maker.
 *
 * @param int $user_id Maker user.
 * @return array{gross:float,fees:float,count:int,month:float}
 */
function wynd_maker_earnings( $user_id ) {
	$gross = 0.0;
	$fees  = 0.0;
	$month = 0.0;
	$start = strtotime( gmdate( 'Y-m-01 00:00:00' ) );
	$ids   = wynd_user_orders( $user_id, 'maker', array( 'completed' ), -1 );
	foreach ( $ids as $id ) {
		$t      = (float) get_post_meta( $id, '_wynd_total', true );
		$gross += $t;
		$fees  += (float) get_post_meta( $id, '_wynd_commission', true );
		if ( (int) get_post_meta( $id, '_wynd_completed', true ) >= $start ) {
			$month += $t;
		}
	}
	return array(
		'gross' => $gross,
		'fees'  => $fees,
		'count' => count( $ids ),
		'month' => $month,
	);
}
