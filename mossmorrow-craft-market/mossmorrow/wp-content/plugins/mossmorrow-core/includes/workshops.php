<?php
/**
 * Workshops: dated sessions with a seat limit, and the booking form.
 *
 * [mossmorrow_workshop_form]  (also [mossmorrow_workshops]) lists upcoming
 * sessions and takes seat bookings. Bookings are confirmed straight away and
 * paid at the studio; a MySQL named lock stops two people taking the last seat.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MOSSMORROW_MAX_SEATS_PER_BOOKING = 4;

function mossmorrow_workshop( $id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'workshops' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore
}

function mossmorrow_workshop_seats_taken( $workshop_id ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COALESCE(SUM(seats),0) FROM ' . mossmorrow_table( 'bookings' ) . " WHERE workshop_id = %d AND status IN ('pending','confirmed','attended')", $workshop_id ) ); // phpcs:ignore
}

/** Upcoming open sessions, each with ->seats_left added. */
function mossmorrow_upcoming_workshops( $limit = 24 ) {
	global $wpdb;
	$w    = mossmorrow_table( 'workshops' );
	$b    = mossmorrow_table( 'bookings' );
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT w.*, w.capacity - COALESCE((SELECT SUM(b.seats) FROM $b b WHERE b.workshop_id = w.id AND b.status IN ('pending','confirmed','attended')),0) AS seats_left
			 FROM $w w WHERE w.status = 'open' AND (w.session_date > %s OR (w.session_date = %s AND w.start_time > %s))
			 ORDER BY w.session_date ASC, w.start_time ASC LIMIT %d", // phpcs:ignore
			current_time( 'Y-m-d' ),
			current_time( 'Y-m-d' ),
			current_time( 'H:i' ),
			$limit
		)
	);
	foreach ( $rows as $row ) {
		$row->seats_left = max( 0, (int) $row->seats_left );
	}
	return $rows;
}

/** Next session that still has seats (for the home page card). */
function mossmorrow_next_workshop() {
	foreach ( mossmorrow_upcoming_workshops( 12 ) as $session ) {
		if ( $session->seats_left > 0 ) {
			return $session;
		}
	}
	return null;
}

function mossmorrow_workshop_when( $session, $with_year = false ) {
	$ts = strtotime( $session->session_date . ' ' . $session->start_time );
	return date_i18n( $with_year ? 'l j F Y · g:ia' : 'D j M · g:ia', $ts );
}

function mossmorrow_workshop_length( $session ) {
	$m = (int) $session->duration_minutes;
	if ( $m % 60 === 0 ) {
		return ( $m / 60 ) . '-hour';
	}
	return floor( $m / 60 ) . 'h ' . ( $m % 60 ) . 'm';
}

function mossmorrow_money( $amount ) {
	return function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( $amount, array( 'decimals' => ( floor( $amount ) == $amount ) ? 0 : 2 ) ) ) : '$' . number_format( (float) $amount, 2 );
}

/* ---------- Form handling ---------- */

function mossmorrow_workshop_submit() {
	if ( empty( $_POST['mossmorrow_submit'] ) || 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) { // phpcs:ignore
		return;
	}
	if ( empty( $_POST['mossmorrow_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mossmorrow_nonce'] ) ), 'mossmorrow_workshop' ) ) {
		mossmorrow_form_state( 'workshop', array( 'Your session expired. Please try again.' ), $_POST ); // phpcs:ignore
		return;
	}
	if ( mossmorrow_is_spam() ) {
		mossmorrow_redirect_back( array( 'workshop' => 'received' ), 'book' );
	}

	$values = array(
		'session' => absint( mossmorrow_post( 'mossmorrow_session' ) ),
		'seats'   => max( 1, absint( mossmorrow_post( 'mossmorrow_seats' ) ) ),
		'name'    => mossmorrow_post( 'mossmorrow_name' ),
		'email'   => sanitize_email( mossmorrow_post( 'mossmorrow_email' ) ),
		'phone'   => mossmorrow_post( 'mossmorrow_phone' ),
		'note'    => mossmorrow_post_textarea( 'mossmorrow_note' ),
	);
	$errors  = array();
	$session = $values['session'] ? mossmorrow_workshop( $values['session'] ) : null;

	if ( ! $session || 'open' !== $session->status || strtotime( $session->session_date . ' ' . $session->start_time ) <= current_time( 'timestamp' ) ) {
		$errors[] = 'Please choose an upcoming workshop session.';
	}
	if ( $values['seats'] > MOSSMORROW_MAX_SEATS_PER_BOOKING ) {
		$errors[] = 'You can book up to ' . MOSSMORROW_MAX_SEATS_PER_BOOKING . ' seats at a time. Contact us for larger groups.';
	}
	if ( strlen( $values['name'] ) < 2 ) {
		$errors[] = 'Please tell us your name.';
	}
	if ( ! is_email( $values['email'] ) ) {
		$errors[] = 'Please enter a valid email address.';
	}
	if ( ! $errors && mossmorrow_throttled( 'workshop', 6, 900 ) ) {
		$errors[] = 'That is a lot of bookings in a short time. Please wait a few minutes or contact us.';
	}
	if ( $errors ) {
		mossmorrow_form_state( 'workshop', $errors, $values );
		return;
	}

	global $wpdb;
	$lock = 'mm_workshop_' . $session->id;
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );
	$left = (int) $session->capacity - mossmorrow_workshop_seats_taken( $session->id );
	if ( $left < $values['seats'] ) {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		mossmorrow_form_state( 'workshop', array( $left > 0 ? sprintf( 'Only %d seat%s left in that session.', $left, 1 === $left ? '' : 's' ) : 'Sorry, that session has just filled up. Please pick another date.' ), $values );
		return;
	}
	$now = current_time( 'mysql' );
	$ref = mossmorrow_new_reference();
	$wpdb->insert(
		mossmorrow_table( 'bookings' ),
		array(
			'reference'   => $ref,
			'workshop_id' => $session->id,
			'name'        => $values['name'],
			'email'       => $values['email'],
			'phone'       => $values['phone'],
			'seats'       => $values['seats'],
			'note'        => $values['note'],
			'status'      => 'confirmed',
			'user_id'     => get_current_user_id(),
			'created_at'  => $now,
			'updated_at'  => $now,
		)
	);
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

	mossmorrow_workshop_emails( $ref );
	mossmorrow_redirect_back( array( 'workshop' => 'received', 'ref' => $ref ), 'book' );
}
add_action( 'template_redirect', 'mossmorrow_workshop_submit' );

function mossmorrow_booking_by_ref( $ref ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'bookings' ) . ' WHERE reference = %s', $ref ) ); // phpcs:ignore
}

function mossmorrow_workshop_emails( $ref ) {
	$booking = mossmorrow_booking_by_ref( $ref );
	$session = $booking ? mossmorrow_workshop( $booking->workshop_id ) : null;
	if ( ! $booking || ! $session ) {
		return;
	}
	$total = mossmorrow_money( $session->price * $booking->seats );
	$rows  = '<table cellspacing="0" cellpadding="6" style="width:100%;border:1px solid #e1d9cd">'
		. '<tr><th align="left">Workshop</th><td>' . esc_html( $session->title ) . '</td></tr>'
		. '<tr><th align="left">When</th><td>' . esc_html( mossmorrow_workshop_when( $session, true ) ) . ' (' . esc_html( mossmorrow_workshop_length( $session ) ) . ')</td></tr>'
		. '<tr><th align="left">Where</th><td>' . esc_html( $session->location ) . '</td></tr>'
		. '<tr><th align="left">Seats</th><td>' . (int) $booking->seats . '</td></tr>'
		. '<tr><th align="left">Pay at the studio</th><td>' . esc_html( $total ) . '</td></tr>'
		. '<tr><th align="left">Reference</th><td><strong>' . esc_html( $booking->reference ) . '</strong></td></tr></table>';

	mossmorrow_mail(
		$booking->email,
		'Your Mossmorrow workshop is booked (' . $booking->reference . ')',
		'See you at the table',
		'<p>Hi ' . esc_html( $booking->name ) . ',</p><p>Your seat' . ( $booking->seats > 1 ? 's are' : ' is' ) . ' saved. All materials and aprons are included — just bring yourself (and maybe a friend).</p>' . $rows . '<p>Need to change plans? Reply to this email or cancel from your account at least 48 hours before the session.</p>',
		mossmorrow_store_email()
	);
	mossmorrow_mail(
		mossmorrow_store_email(),
		'New workshop booking: ' . $session->title . ' (' . $booking->reference . ')',
		'New workshop booking',
		'<p><strong>' . esc_html( $booking->name ) . '</strong> &lt;' . esc_html( $booking->email ) . '&gt; ' . esc_html( $booking->phone ) . '</p>' . $rows . ( $booking->note ? '<p>Note: ' . nl2br( esc_html( $booking->note ) ) . '</p>' : '' ),
		$booking->email
	);
}

/* ---------- Shortcode ---------- */

function mossmorrow_form() {
	wp_enqueue_script( 'mossmorrow-workshops' );
	$sessions = mossmorrow_upcoming_workshops();
	$crafts   = mossmorrow_crafts();
	$html     = '<div class="mm-workshops">';

	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['workshop'] ) && 'received' === $_GET['workshop'] ) {
		$booking = isset( $_GET['ref'] ) ? mossmorrow_booking_by_ref( sanitize_text_field( wp_unslash( $_GET['ref'] ) ) ) : null;
		$session = $booking ? mossmorrow_workshop( $booking->workshop_id ) : null;
		if ( $booking && $session ) {
			$html .= mossmorrow_notice_html( '<strong>You’re booked!</strong> ' . esc_html( $session->title ) . ' · ' . esc_html( mossmorrow_workshop_when( $session ) ) . ' · ' . (int) $booking->seats . ' seat' . ( $booking->seats > 1 ? 's' : '' ) . '. Your reference is <strong>' . esc_html( $booking->reference ) . '</strong> — a confirmation is on its way to your inbox.' );
		} else {
			$html .= mossmorrow_notice_html( '<strong>Thank you!</strong> Your request has been received.' );
		}
	}
	// phpcs:enable

	if ( ! $sessions ) {
		return $html . '<p class="mm-empty">New workshop dates are being planned. Join the newsletter in the footer and we’ll tell you first.</p></div>';
	}

	$html .= '<div class="mm-session-grid">';
	foreach ( $sessions as $s ) {
		$full  = $s->seats_left < 1;
		$maker = $s->maker_id ? get_the_title( $s->maker_id ) : '';
		$html .= '<article class="mm-session' . ( $full ? ' is-full' : '' ) . '">';
		$html .= '<div class="mm-session__date"><b>' . esc_html( date_i18n( 'j', strtotime( $s->session_date ) ) ) . '</b><span>' . esc_html( date_i18n( 'M', strtotime( $s->session_date ) ) ) . '</span></div>';
		$html .= '<div class="mm-session__body"><small>' . esc_html( isset( $crafts[ $s->craft ] ) ? $crafts[ $s->craft ] : $s->craft ) . '</small><h3>' . esc_html( $s->title ) . '</h3>';
		$html .= '<p>' . esc_html( mossmorrow_workshop_when( $s ) ) . ' · ' . esc_html( mossmorrow_workshop_length( $s ) ) . ( $maker ? ' · with ' . esc_html( $maker ) : '' ) . '</p>';
		if ( $s->description ) {
			$html .= '<p class="mm-session__desc">' . esc_html( $s->description ) . '</p>';
		}
		$html .= '</div><div class="mm-session__side"><strong>' . esc_html( mossmorrow_money( $s->price ) ) . '</strong>';
		$html .= '<span class="mm-seats">' . ( $full ? 'Fully booked' : esc_html( $s->seats_left . ' of ' . $s->capacity . ' seats left' ) ) . '</span>';
		if ( ! $full ) {
			$html .= '<a class="mm-btn mm-btn--small" href="#book" data-mm-session="' . (int) $s->id . '">Book a seat</a>';
		}
		$html .= '</div></article>';
	}
	$html .= '</div>';

	$selected = (int) mossmorrow_old( 'workshop', 'session', isset( $_GET['session'] ) ? absint( $_GET['session'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification
	$user     = wp_get_current_user();
	$html    .= '<form method="post" class="mossmorrow-workshop mm-form" id="book"><h3>Book your seat</h3>' . mossmorrow_form_errors_html( 'workshop' );
	$html    .= wp_nonce_field( 'mossmorrow_workshop', 'mossmorrow_nonce', true, false ) . mossmorrow_honeypot_field();
	$html    .= '<p class="mm-field mm-field--wide"><label for="mm-session">Session</label><select id="mm-session" name="mossmorrow_session" required><option value="">Choose a date…</option>';
	foreach ( $sessions as $s ) {
		if ( $s->seats_left < 1 ) {
			continue;
		}
		$html .= '<option value="' . (int) $s->id . '" data-left="' . (int) min( $s->seats_left, MOSSMORROW_MAX_SEATS_PER_BOOKING ) . '" data-price="' . esc_attr( $s->price ) . '"' . selected( $selected, (int) $s->id, false ) . '>' . esc_html( $s->title . ' — ' . mossmorrow_workshop_when( $s ) . ' — ' . mossmorrow_money( $s->price ) ) . '</option>';
	}
	$html .= '</select></p>';
	$seats = (int) mossmorrow_old( 'workshop', 'seats', 1 );
	$html .= '<p class="mm-field"><label for="mm-seats">Seats</label><select id="mm-seats" name="mossmorrow_seats">';
	for ( $i = 1; $i <= MOSSMORROW_MAX_SEATS_PER_BOOKING; $i++ ) {
		$html .= '<option value="' . $i . '"' . selected( $seats, $i, false ) . '>' . $i . '</option>';
	}
	$html .= '</select></p>';
	$html .= '<p class="mm-field"><label for="mm-total">Pay at the studio</label><output id="mm-total" class="mm-total">—</output></p>';
	$html .= '<p class="mm-field"><label for="mm-name">Name</label><input id="mm-name" required name="mossmorrow_name" autocomplete="name" value="' . esc_attr( mossmorrow_old( 'workshop', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$html .= '<p class="mm-field"><label for="mm-email">Email</label><input id="mm-email" required type="email" name="mossmorrow_email" autocomplete="email" value="' . esc_attr( mossmorrow_old( 'workshop', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$html .= '<p class="mm-field"><label for="mm-phone">Phone <small>(optional)</small></label><input id="mm-phone" type="tel" name="mossmorrow_phone" autocomplete="tel" value="' . esc_attr( mossmorrow_old( 'workshop', 'phone' ) ) . '"></p>';
	$html .= '<p class="mm-field mm-field--wide"><label for="mm-note">Anything we should know? <small>(optional)</small></label><textarea id="mm-note" name="mossmorrow_note" rows="3" placeholder="Access needs, celebrating something, first time on a wheel…">' . esc_textarea( mossmorrow_old( 'workshop', 'note' ) ) . '</textarea></p>';
	$html .= '<p class="mm-field--wide"><button class="mm-btn" name="mossmorrow_submit" value="1">Book my seat</button> <small class="mm-fineprint">No payment now — pay at the studio. Free cancellation up to 48 hours before.</small></p></form>';

	return $html . '</div>';
}
add_shortcode( 'mossmorrow_workshop_form', 'mossmorrow_form' );
add_shortcode( 'mossmorrow_workshops', 'mossmorrow_form' );

/** Customers cancel their own booking from My Account (48h+ before the session). */
function mossmorrow_cancel_booking() {
	if ( empty( $_GET['mm_cancel'] ) || ! is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$ref = sanitize_text_field( wp_unslash( $_GET['mm_cancel'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'mm_cancel_' . $ref ) ) {
		return;
	}
	$booking = mossmorrow_booking_by_ref( $ref );
	$user    = wp_get_current_user();
	if ( $booking && ( (int) $booking->user_id === $user->ID || strtolower( $booking->email ) === strtolower( $user->user_email ) ) && mossmorrow_booking_cancellable( $booking ) ) {
		global $wpdb;
		$wpdb->update( mossmorrow_table( 'bookings' ), array( 'status' => 'cancelled', 'updated_at' => current_time( 'mysql' ), 'admin_note' => trim( $booking->admin_note . "\nCancelled by the customer from My Account." ) ), array( 'id' => $booking->id ) );
		mossmorrow_mail( mossmorrow_store_email(), 'Workshop booking cancelled (' . $booking->reference . ')', 'Booking cancelled', '<p>' . esc_html( $booking->name ) . ' cancelled booking ' . esc_html( $booking->reference ) . ' (' . (int) $booking->seats . ' seats).</p>' );
		wc_add_notice( 'Your booking ' . $booking->reference . ' has been cancelled.' );
	}
	wp_safe_redirect( wc_get_account_endpoint_url( 'workshops' ) );
	exit;
}
add_action( 'template_redirect', 'mossmorrow_cancel_booking' );

function mossmorrow_booking_cancellable( $booking ) {
	if ( ! in_array( $booking->status, array( 'pending', 'confirmed' ), true ) ) {
		return false;
	}
	$session = mossmorrow_workshop( $booking->workshop_id );
	return $session && strtotime( $session->session_date . ' ' . $session->start_time ) - current_time( 'timestamp' ) > 48 * HOUR_IN_SECONDS;
}
