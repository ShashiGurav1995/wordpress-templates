<?php
/**
 * Game Table bookings.
 *
 * The shop has one game table. It opens Wednesday to Sunday in 2-hour slots
 * (90 minutes of play plus reset time) and each slot can hold one active
 * booking (pending or confirmed). Requests arrive as "pending"; staff confirm
 * them from Fableboard → Bookings, which emails the customer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_booking_sessions() {
	return array(
		'open'        => array( 'Open play', 'Bring a game or borrow from our library shelf.' ),
		'guided'      => array( 'Guided pick', 'A game guide helps you choose and teaches the rules.' ),
		'celebration' => array( 'Celebration', 'Birthdays and get-togethers: we set the table and the snacks corner.' ),
	);
}

function fableboard_booking_statuses() {
	return array(
		'pending'   => 'Pending',
		'confirmed' => 'Confirmed',
		'completed' => 'Completed',
		'cancelled' => 'Cancelled',
	);
}

/** Opening slots for a Y-m-d date (empty when the table is closed that day). */
function fableboard_booking_slots_for_date( $date ) {
	$day = (int) gmdate( 'w', strtotime( $date . ' 12:00:00 UTC' ) ); // 0 = Sunday.
	if ( in_array( $day, array( 3, 4, 5 ), true ) ) {
		$slots = array( '16:00', '18:00', '20:00' );
	} elseif ( in_array( $day, array( 0, 6 ), true ) ) {
		$slots = array( '12:00', '14:00', '16:00', '18:00', '20:00' );
	} else {
		$slots = array();
	}
	return apply_filters( 'fableboard_booking_slots', $slots, $date );
}

function fableboard_booking_all_slots() {
	return array( '12:00', '14:00', '16:00', '18:00', '20:00' );
}

/** [first bookable date, last bookable date] in the site's timezone. */
function fableboard_booking_window() {
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return array( $today->modify( '+1 day' )->format( 'Y-m-d' ), $today->modify( '+60 days' )->format( 'Y-m-d' ) );
}

function fableboard_time_label( $slot ) {
	return '00:00' === $slot ? 'Time to be agreed' : date_i18n( 'g:i a', strtotime( '2000-01-01 ' . $slot ) );
}

function fableboard_date_label( $date ) {
	return date_i18n( 'l j F Y', strtotime( $date . ' 12:00:00' ) );
}

/** Slots on a date already held by a pending or confirmed booking. */
function fableboard_booking_taken_slots( $date, $exclude_id = 0 ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	return $wpdb->get_col( $wpdb->prepare( "SELECT time_slot FROM $table WHERE booking_date = %s AND status IN ('pending','confirmed') AND id <> %d", $date, $exclude_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function fableboard_new_booking_reference() {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	do {
		$ref = 'FB-' . strtoupper( wp_generate_password( 6, false, false ) );
		$ref = strtr( $ref, array( 'O' => 'Q', '0' => '7', 'I' => 'K', '1' => '4', 'L' => 'M' ) );
	} while ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE reference = %s", $ref ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $ref;
}

/**
 * Validate booking input. Staff ($admin) may book outside the public window
 * and choose any slot. Returns array( $errors, $clean ).
 */
function fableboard_validate_booking( $in, $admin = false ) {
	$errors = array();
	$clean  = array(
		'name'         => sanitize_text_field( $in['name'] ?? '' ),
		'email'        => sanitize_email( $in['email'] ?? '' ),
		'phone'        => preg_replace( '/[^0-9+()\-\s.]/', '', sanitize_text_field( $in['phone'] ?? '' ) ),
		'group_size'   => (int) ( $in['group_size'] ?? 0 ),
		'booking_date' => sanitize_text_field( $in['booking_date'] ?? '' ),
		'time_slot'    => sanitize_text_field( $in['time_slot'] ?? '' ),
		'session_type' => sanitize_key( $in['session_type'] ?? 'open' ),
		'game_note'    => sanitize_textarea_field( $in['game_note'] ?? '' ),
	);

	if ( strlen( $clean['name'] ) < 2 ) {
		$errors['name'] = 'Please tell us your name.';
	}
	if ( ! is_email( $clean['email'] ) ) {
		$errors['email'] = 'Please enter a valid email address so we can confirm your table.';
	}
	if ( $clean['group_size'] < 2 || $clean['group_size'] > ( $admin ? 12 : 6 ) ) {
		$errors['group_size'] = 'The table seats 2 to 6 people.';
	}
	if ( ! isset( fableboard_booking_sessions()[ $clean['session_type'] ] ) ) {
		$clean['session_type'] = 'open';
	}
	if ( strlen( $clean['game_note'] ) > 1000 ) {
		$errors['game_note'] = 'Please keep the note under 1,000 characters.';
	}

	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $clean['booking_date'], wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $clean['booking_date'] ) {
		$errors['booking_date'] = 'Please choose a date.';
	} else {
		list( $first, $last ) = fableboard_booking_window();
		$slots                = fableboard_booking_slots_for_date( $clean['booking_date'] );
		if ( ! $admin && ( $clean['booking_date'] < $first || $clean['booking_date'] > $last ) ) {
			$errors['booking_date'] = sprintf( 'Bookings open from %1$s to %2$s.', fableboard_date_label( $first ), fableboard_date_label( $last ) );
		} elseif ( ! $admin && ! $slots ) {
			$errors['booking_date'] = 'The game table is open Wednesday to Sunday. Please choose another day.';
		} elseif ( ! in_array( $clean['time_slot'], $admin ? fableboard_booking_all_slots() : $slots, true ) ) {
			$errors['time_slot'] = $slots
				? 'Please choose one of the times we are open that day: ' . implode( ', ', array_map( 'fableboard_time_label', $slots ) ) . '.'
				: 'Please choose a time.';
		}
	}
	return array( $errors, $clean );
}

/**
 * Insert a booking. Holds a MySQL named lock while it checks the slot so two
 * people can't take the same table at the same moment.
 *
 * @return array|WP_Error The booking row.
 */
function fableboard_create_booking( $clean, $status = 'pending' ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	$lock  = 'fableboard_booking_' . $clean['booking_date'];
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );

	if ( in_array( $clean['time_slot'], fableboard_booking_taken_slots( $clean['booking_date'] ), true ) ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		return new WP_Error( 'taken', 'Sorry, that time has just been booked. Please pick another slot.' );
	}

	$now = current_time( 'mysql' );
	$ok  = $wpdb->insert(
		$table,
		array_merge(
			$clean,
			array(
				'reference'  => fableboard_new_booking_reference(),
				'status'     => $status,
				'user_id'    => get_current_user_id(),
				'created_at' => $now,
				'updated_at' => $now,
			)
		)
	);
	$id  = $wpdb->insert_id;
	$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

	if ( ! $ok ) {
		return new WP_Error( 'db', 'We could not save your booking. Please try again or call the shop.' );
	}
	$booking = fableboard_get_booking( $id );
	do_action( 'fableboard_booking_created', $booking );
	return $booking;
}

function fableboard_get_booking( $id ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function fableboard_get_booking_by_reference( $ref ) {
	global $wpdb;
	$table = fableboard_table( 'bookings' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE reference = %s", $ref ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Change a booking's status and (optionally) tell the customer. */
function fableboard_set_booking_status( $id, $status, $notify = true ) {
	global $wpdb;
	if ( ! isset( fableboard_booking_statuses()[ $status ] ) ) {
		return false;
	}
	$booking = fableboard_get_booking( $id );
	if ( ! $booking || $booking['status'] === $status ) {
		return false;
	}
	$wpdb->update(
		fableboard_table( 'bookings' ),
		array(
			'status'     => $status,
			'updated_at' => current_time( 'mysql' ),
		),
		array( 'id' => (int) $id )
	);
	$booking['status'] = $status;
	if ( $notify && in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		fableboard_booking_email_customer( $booking, $status );
	}
	do_action( 'fableboard_booking_status_changed', $booking, $status );
	return true;
}

/* ---------------------------------------------------------------- Emails */

function fableboard_booking_summary_html( $b ) {
	$sessions = fableboard_booking_sessions();
	$rows     = array(
		'Reference' => $b['reference'],
		'Date'      => fableboard_date_label( $b['booking_date'] ),
		'Time'      => fableboard_time_label( $b['time_slot'] ),
		'Session'   => $sessions[ $b['session_type'] ][0] ?? $b['session_type'],
		'Group'     => $b['group_size'] . ' people',
	);
	if ( $b['game_note'] ) {
		$rows['Note'] = $b['game_note'];
	}
	$html = '<table cellspacing="0" cellpadding="6" style="width:100%;border:1px solid #e5e5e5;margin:0 0 16px">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border:1px solid #e5e5e5;width:30%">' . esc_html( $label ) . '</th><td style="border:1px solid #e5e5e5">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

function fableboard_booking_email_customer( $b, $type ) {
	$address = get_option( 'woocommerce_store_address' ) . ', ' . get_option( 'woocommerce_store_city' );
	switch ( $type ) {
		case 'confirmed':
			$subject = 'Your Fableboard game table is confirmed (' . $b['reference'] . ')';
			$heading = 'See you at the table!';
			$intro   = '<p>Hi ' . esc_html( $b['name'] ) . ', your game table is confirmed. Please arrive five minutes early so we can get you set up. Your $10 store credit is waiting at the counter.</p>';
			break;
		case 'cancelled':
			$subject = 'Your Fableboard table booking was cancelled (' . $b['reference'] . ')';
			$heading = 'Booking cancelled';
			$intro   = '<p>Hi ' . esc_html( $b['name'] ) . ', this game table booking has been cancelled. If that is a surprise, just reply to this email and we will sort it out.</p>';
			break;
		default:
			$subject = 'We received your game table request (' . $b['reference'] . ')';
			$heading = 'Table request received';
			$intro   = '<p>Hi ' . esc_html( $b['name'] ) . ', thanks for your request! We are holding this slot for you and will email again once a game guide has confirmed it, usually within one working day.</p>';
	}
	$body = $intro . fableboard_booking_summary_html( $b ) . '<p>Fableboard · ' . esc_html( $address ) . '</p>';
	return fableboard_mail( $b['email'], $subject, $heading, $body, fableboard_store_email() );
}

function fableboard_booking_email_staff( $b ) {
	$body = '<p>A new game table request is waiting for confirmation.</p>' . fableboard_booking_summary_html( $b )
		. '<p>Contact: ' . esc_html( $b['name'] ) . ' &lt;' . esc_html( $b['email'] ) . '&gt;' . ( $b['phone'] ? ' · ' . esc_html( $b['phone'] ) : '' ) . '</p>'
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings&status=pending' ) ) . '">Review pending bookings</a></p>';
	return fableboard_mail( fableboard_store_email(), 'New game table request: ' . fableboard_date_label( $b['booking_date'] ) . ' ' . fableboard_time_label( $b['time_slot'] ), 'New table request', $body, $b['email'] );
}

/* ------------------------------------------------------- Public booking form */

function fableboard_handle_booking_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['fableboard_booking_submit'] ) ) {
		return;
	}
	if ( empty( $_POST['fableboard_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fableboard_nonce'] ) ), 'fableboard_booking' ) ) {
		fableboard_form_state( 'booking', array( 'Your session expired. Please submit the form again.' ), wp_unslash( $_POST ) );
		return;
	}
	if ( fableboard_is_spam() ) {
		fableboard_redirect_back( array( 'booking' => 'received' ), 'book' );
	}
	if ( fableboard_throttled( 'booking', 6 ) ) {
		fableboard_form_state( 'booking', array( 'Too many requests from your connection. Please wait a few minutes or call the shop.' ), wp_unslash( $_POST ) );
		return;
	}
	$input = array();
	foreach ( array( 'name', 'email', 'phone', 'group_size', 'booking_date', 'time_slot', 'session_type' ) as $key ) {
		$input[ $key ] = fableboard_post( 'fb_' . $key );
	}
	$input['game_note'] = isset( $_POST['fb_game_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fb_game_note'] ) ) : '';

	list( $errors, $clean ) = fableboard_validate_booking( $input );
	if ( ! $errors ) {
		$booking = fableboard_create_booking( $clean );
		if ( is_wp_error( $booking ) ) {
			$errors['time_slot'] = $booking->get_error_message();
		} else {
			fableboard_booking_email_customer( $booking, 'received' );
			fableboard_booking_email_staff( $booking );
			fableboard_redirect_back(
				array(
					'booking' => 'received',
					'ref'     => $booking['reference'],
				),
				'book'
			);
		}
	}
	fableboard_form_state( 'booking', array_values( $errors ), $input );
}
add_action( 'template_redirect', 'fableboard_handle_booking_post' );

function fableboard_booking_form() {
	wp_enqueue_script( 'fableboard-booking' );
	wp_localize_script(
		'fableboard-booking',
		'fableboardBooking',
		array(
			'slotsUrl' => esc_url_raw( rest_url( 'fableboard/v1/slots' ) ),
		)
	);

	$out = '<div class="fb-booking" id="book">';

	// Success panel after the redirect.
	if ( isset( $_GET['booking'] ) && 'received' === $_GET['booking'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ref     = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$booking = $ref ? fableboard_get_booking_by_reference( $ref ) : null;
		$out    .= '<div class="fb-alert fb-alert--success" role="status"><strong>Thanks! Your table request has been received.</strong> ';
		if ( $booking ) {
			$out .= 'We are holding <b>' . esc_html( fableboard_date_label( $booking['booking_date'] ) . ' at ' . fableboard_time_label( $booking['time_slot'] ) ) . '</b> for you (reference <b>' . esc_html( $booking['reference'] ) . '</b>). ';
		}
		$out .= 'A game guide will email you to confirm, usually within one working day.</div>';
	}

	list( $first, $last ) = fableboard_booking_window();
	$user                 = wp_get_current_user();
	$name                 = fableboard_old( 'booking', 'name', $user->exists() ? $user->display_name : '' );
	$email                = fableboard_old( 'booking', 'email', $user->exists() ? $user->user_email : '' );
	$date                 = fableboard_old( 'booking', 'booking_date' );
	$slot                 = fableboard_old( 'booking', 'time_slot' );
	$group                = (int) fableboard_old( 'booking', 'group_size', 4 );
	$session              = fableboard_old( 'booking', 'session_type', 'open' );

	$out .= fableboard_form_errors_html( 'booking' );
	$out .= '<form method="post" class="fb-form fb-booking-form" novalidate>';
	$out .= wp_nonce_field( 'fableboard_booking', 'fableboard_nonce', true, false ) . fableboard_honeypot_field();

	$out .= '<fieldset class="fb-sessions"><legend>What kind of table?</legend>';
	foreach ( fableboard_booking_sessions() as $key => $info ) {
		$out .= '<label class="fb-choice"><input type="radio" name="fb_session_type" value="' . esc_attr( $key ) . '"' . checked( $session, $key, false ) . '><span><b>' . esc_html( $info[0] ) . '</b><small>' . esc_html( $info[1] ) . '</small></span></label>';
	}
	$out .= '</fieldset>';

	$out .= '<div class="fb-grid">';
	$out .= '<p><label for="fb_booking_date">Date</label><input id="fb_booking_date" type="date" name="fb_booking_date" required min="' . esc_attr( $first ) . '" max="' . esc_attr( $last ) . '" value="' . esc_attr( $date ) . '"><small class="fb-hint" id="fb-date-hint">Open Wednesday to Sunday.</small></p>';
	$out .= '<p><label for="fb_time_slot">Time</label><select id="fb_time_slot" name="fb_time_slot" required><option value="">Choose a time</option>';
	foreach ( fableboard_booking_all_slots() as $s ) {
		$out .= '<option value="' . esc_attr( $s ) . '"' . selected( $slot, $s, false ) . '>' . esc_html( fableboard_time_label( $s ) ) . '</option>';
	}
	$out .= '</select><small class="fb-hint">Weekdays from 4 pm, weekends from noon.</small></p>';
	$out .= '<p><label for="fb_group_size">Group size</label><select id="fb_group_size" name="fb_group_size">';
	for ( $i = 2; $i <= 6; $i++ ) {
		$out .= '<option value="' . $i . '"' . selected( $group, $i, false ) . '>' . $i . ' people</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="fb_name">Name</label><input id="fb_name" name="fb_name" required autocomplete="name" value="' . esc_attr( $name ) . '"></p>';
	$out .= '<p><label for="fb_email">Email</label><input id="fb_email" type="email" name="fb_email" required autocomplete="email" value="' . esc_attr( $email ) . '"></p>';
	$out .= '<p><label for="fb_phone">Phone <span class="fb-optional">(optional)</span></label><input id="fb_phone" type="tel" name="fb_phone" autocomplete="tel" value="' . esc_attr( fableboard_old( 'booking', 'phone' ) ) . '"></p>';
	$out .= '</div>';
	$out .= '<p><label for="fb_game_note">What would you like to play? <span class="fb-optional">(optional)</span></label><textarea id="fb_game_note" name="fb_game_note" rows="3" maxlength="1000" placeholder="A game you love, the vibe you want, a birthday, anything we should know">' . esc_textarea( fableboard_old( 'booking', 'game_note' ) ) . '</textarea></p>';
	$out .= '<button type="submit" class="button" name="fableboard_booking_submit" value="1">Request this table</button>';
	$out .= '<p class="fb-small">90 minutes of play · includes a $10 store credit · free to cancel up to 24 hours before.</p>';
	$out .= '</form></div>';
	return $out;
}
add_shortcode( 'fableboard_table_booking', 'fableboard_booking_form' );

/* ------------------------------------------------------ Availability (REST) */

function fableboard_rest_routes() {
	register_rest_route(
		'fableboard/v1',
		'/slots',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'args'                => array(
				'date' => array(
					'required'          => true,
					'validate_callback' => function ( $v ) {
						return (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v );
					},
				),
			),
			'callback'            => 'fableboard_rest_slots',
		)
	);
}
add_action( 'rest_api_init', 'fableboard_rest_routes' );

function fableboard_rest_slots( WP_REST_Request $request ) {
	$date                 = $request['date'];
	list( $first, $last ) = fableboard_booking_window();
	$in_window            = $date >= $first && $date <= $last;
	$slots                = $in_window ? fableboard_booking_slots_for_date( $date ) : array();
	$taken                = $slots ? fableboard_booking_taken_slots( $date ) : array();
	$list                 = array();
	foreach ( $slots as $s ) {
		$list[] = array(
			'time'      => $s,
			'label'     => fableboard_time_label( $s ),
			'available' => ! in_array( $s, $taken, true ),
		);
	}
	$message = '';
	if ( ! $in_window ) {
		$message = 'Bookings are open for the next 60 days, starting tomorrow.';
	} elseif ( ! $slots ) {
		$message = 'The table is closed on Mondays and Tuesdays.';
	} elseif ( count( $taken ) >= count( $slots ) ) {
		$message = 'That day is fully booked. Try another day.';
	}
	$response = rest_ensure_response(
		array(
			'date'    => $date,
			'open'    => (bool) $slots,
			'slots'   => $list,
			'message' => $message,
		)
	);
	$response->header( 'Cache-Control', 'no-store' );
	return $response;
}
