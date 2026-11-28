<?php
/**
 * Refill consultations.
 *
 * One refill advisor takes video or phone calls Tuesday to Saturday. Each slot
 * holds one active booking (pending or confirmed). Requests arrive as
 * "pending"; staff confirm them from Morrow → Consultations, which emails the
 * customer. Nothing is charged online: paid sessions are settled on the call
 * and returned as store credit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** key => [ title, minutes, price label, description ] */
function morrow_consult_sessions() {
	return array(
		'routine' => array( 'Routine reset', 20, 'Free', 'A focused chat about swaps for what you use every day, with a personalised list afterwards.' ),
		'shelf'   => array( 'Full shelf edit', 40, '$25 · returned as store credit', 'Take us through your bathroom cabinet and we will plan a gradual, no-waste switch.' ),
		'gift'    => array( 'Start a refill ritual', 40, '$25 · giftable', 'A practical session for someone who wants an easier, lighter bathroom routine.' ),
	);
}

function morrow_consult_statuses() {
	return array(
		'pending'   => 'Pending',
		'confirmed' => 'Confirmed',
		'completed' => 'Completed',
		'cancelled' => 'Cancelled',
	);
}

function morrow_consult_methods() {
	return array(
		'video' => 'Video call',
		'phone' => 'Phone call',
	);
}

function morrow_consult_all_slots() {
	return array( '10:00', '11:00', '13:00', '14:00', '15:00', '16:00' );
}

/** Slots offered on a Y-m-d date (empty on closed days: Sunday and Monday). */
function morrow_consult_slots_for_date( $date ) {
	$day   = (int) gmdate( 'w', strtotime( $date . ' 12:00:00 UTC' ) ); // 0 = Sunday.
	$slots = array();
	if ( $day >= 2 && $day <= 5 ) {
		$slots = morrow_consult_all_slots();
	} elseif ( 6 === $day ) {
		$slots = array( '10:00', '11:00', '13:00' );
	}
	return apply_filters( 'morrow_consult_slots', $slots, $date );
}

/** [first bookable date, last bookable date] in the site timezone. */
function morrow_consult_window() {
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return array( $today->modify( '+1 day' )->format( 'Y-m-d' ), $today->modify( '+45 days' )->format( 'Y-m-d' ) );
}

function morrow_consult_taken_slots( $date, $exclude_id = 0 ) {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	return $wpdb->get_col( $wpdb->prepare( "SELECT time_slot FROM $table WHERE consult_date = %s AND status IN ('pending','confirmed') AND id <> %d", $date, $exclude_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function morrow_new_consult_reference() {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	do {
		$ref = 'MB-' . strtoupper( wp_generate_password( 6, false, false ) );
		$ref = strtr( $ref, array( 'O' => 'Q', '0' => '7', 'I' => 'K', '1' => '4', 'L' => 'M' ) );
	} while ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE reference = %s", $ref ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $ref;
}

/**
 * Validate consultation input. Staff ($admin) may book outside the public
 * window and use any slot. Returns array( $errors, $clean ).
 */
function morrow_validate_consult( $in, $admin = false ) {
	$errors = array();
	$clean  = array(
		'session_type'   => sanitize_key( $in['session_type'] ?? 'routine' ),
		'consult_date'   => sanitize_text_field( $in['consult_date'] ?? '' ),
		'time_slot'      => sanitize_text_field( $in['time_slot'] ?? '' ),
		'name'           => sanitize_text_field( $in['name'] ?? '' ),
		'email'          => sanitize_email( $in['email'] ?? '' ),
		'phone'          => preg_replace( '/[^0-9+()\-\s.]/', '', sanitize_text_field( $in['phone'] ?? '' ) ),
		'contact_method' => sanitize_key( $in['contact_method'] ?? 'video' ),
		'routine_note'   => sanitize_textarea_field( $in['routine_note'] ?? '' ),
	);

	if ( ! isset( morrow_consult_sessions()[ $clean['session_type'] ] ) ) {
		$clean['session_type'] = 'routine';
	}
	if ( ! isset( morrow_consult_methods()[ $clean['contact_method'] ] ) ) {
		$clean['contact_method'] = 'video';
	}
	if ( strlen( $clean['name'] ) < 2 ) {
		$errors['name'] = 'Please tell us your name.';
	}
	if ( ! is_email( $clean['email'] ) ) {
		$errors['email'] = 'Please enter a valid email address so we can confirm your call.';
	}
	if ( 'phone' === $clean['contact_method'] && strlen( preg_replace( '/\D/', '', $clean['phone'] ) ) < 7 ) {
		$errors['phone'] = 'Please add a phone number for a phone call, or choose a video call.';
	}
	if ( strlen( $clean['routine_note'] ) > 1500 ) {
		$errors['routine_note'] = 'Please keep the note under 1,500 characters.';
	}

	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $clean['consult_date'], wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $clean['consult_date'] ) {
		$errors['consult_date'] = 'Please choose a date.';
	} else {
		list( $first, $last ) = morrow_consult_window();
		$slots                = morrow_consult_slots_for_date( $clean['consult_date'] );
		if ( ! $admin && ( $clean['consult_date'] < $first || $clean['consult_date'] > $last ) ) {
			$errors['consult_date'] = sprintf( 'Consultations can be booked from %1$s to %2$s.', morrow_date_label( $first ), morrow_date_label( $last ) );
		} elseif ( ! $admin && ! $slots ) {
			$errors['consult_date'] = 'Consultations run Tuesday to Saturday. Please choose another day.';
		} elseif ( ! in_array( $clean['time_slot'], $admin ? morrow_consult_all_slots() : $slots, true ) ) {
			$errors['time_slot'] = $slots
				? 'Please choose one of the times offered that day: ' . implode( ', ', array_map( 'morrow_time_label', $slots ) ) . '.'
				: 'Please choose a time.';
		}
	}
	return array( $errors, $clean );
}

/**
 * Insert a consultation. Holds a MySQL named lock while it checks the slot so
 * two people can't book the same call at the same moment.
 *
 * @return array|WP_Error The booking row.
 */
function morrow_create_consult( $clean, $status = 'pending' ) {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	$lock  = 'morrow_consult_' . $clean['consult_date'];
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );

	if ( in_array( $clean['time_slot'], morrow_consult_taken_slots( $clean['consult_date'] ), true ) ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		return new WP_Error( 'taken', 'Sorry, that time has just been booked. Please pick another slot.' );
	}

	$now = current_time( 'mysql' );
	$ok  = $wpdb->insert(
		$table,
		array_merge(
			$clean,
			array(
				'reference'  => morrow_new_consult_reference(),
				'status'     => $status,
				'user_id'    => get_current_user_id(),
				'created_at' => $now,
				'updated_at' => $now,
			)
		)
	);
	$id = $wpdb->insert_id;
	$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

	if ( ! $ok ) {
		return new WP_Error( 'db', 'We could not save your booking. Please try again or email us.' );
	}
	$consult = morrow_get_consult( $id );
	do_action( 'morrow_consult_created', $consult );
	return $consult;
}

function morrow_get_consult( $id ) {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function morrow_get_consult_by_reference( $ref ) {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE reference = %s", $ref ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Change a booking's status and optionally email the customer. */
function morrow_set_consult_status( $id, $status, $notify = true ) {
	global $wpdb;
	if ( ! isset( morrow_consult_statuses()[ $status ] ) ) {
		return false;
	}
	$consult = morrow_get_consult( $id );
	if ( ! $consult || $consult['status'] === $status ) {
		return false;
	}
	$wpdb->update(
		morrow_table( 'consultations' ),
		array(
			'status'     => $status,
			'updated_at' => current_time( 'mysql' ),
		),
		array( 'id' => (int) $id )
	);
	$consult['status'] = $status;
	if ( $notify && in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		morrow_consult_email_customer( $consult, $status );
	}
	do_action( 'morrow_consult_status_changed', $consult, $status );
	return true;
}

/* ------------------------------------------------------------------ Emails */

function morrow_consult_summary_html( $c ) {
	$sessions = morrow_consult_sessions();
	$methods  = morrow_consult_methods();
	$session  = $sessions[ $c['session_type'] ] ?? array( $c['session_type'], 20, '', '' );
	$rows     = array(
		'Reference' => $c['reference'],
		'Session'   => $session[0] . ' (' . $session[1] . ' min · ' . $session[2] . ')',
		'Date'      => morrow_date_label( $c['consult_date'] ),
		'Time'      => morrow_time_label( $c['time_slot'] ),
		'How'       => $methods[ $c['contact_method'] ] ?? $c['contact_method'],
	);
	if ( $c['routine_note'] ) {
		$rows['Your routine'] = $c['routine_note'];
	}
	return morrow_email_table( $rows );
}

function morrow_consult_email_customer( $c, $type ) {
	switch ( $type ) {
		case 'confirmed':
			$subject = 'Your Morrow refill consultation is confirmed (' . $c['reference'] . ')';
			$heading = 'See you soon';
			$intro   = '<p>Hi ' . esc_html( $c['name'] ) . ', your refill consultation is confirmed. '
				. ( 'video' === $c['contact_method'] ? 'We will email a video link on the morning of your call.' : 'Your advisor will ring the number you gave us.' )
				. ' It helps to have the products you use most within reach.</p>';
			break;
		case 'cancelled':
			$subject = 'Your Morrow consultation was cancelled (' . $c['reference'] . ')';
			$heading = 'Consultation cancelled';
			$intro   = '<p>Hi ' . esc_html( $c['name'] ) . ', this consultation has been cancelled. If that is a surprise, reply to this email and we will find a new time.</p>';
			break;
		default:
			$subject = 'We received your consultation request (' . $c['reference'] . ')';
			$heading = 'Request received';
			$intro   = '<p>Hi ' . esc_html( $c['name'] ) . ', thank you! We are holding this time for you and will email again once your refill advisor has confirmed it, usually within one working day.</p>';
	}
	$manage = '<p>You can see your bookings any time under <a href="' . esc_url( wc_get_account_endpoint_url( 'refills' ) ) . '">My account → Refills &amp; consultations</a>.</p>';
	return morrow_mail( $c['email'], $subject, $heading, $intro . morrow_consult_summary_html( $c ) . $manage, morrow_store_email() );
}

function morrow_consult_email_staff( $c ) {
	$body = '<p>A new refill consultation request is waiting for confirmation.</p>' . morrow_consult_summary_html( $c )
		. '<p>Contact: ' . esc_html( $c['name'] ) . ' &lt;' . esc_html( $c['email'] ) . '&gt;' . ( $c['phone'] ? ' · ' . esc_html( $c['phone'] ) : '' ) . '</p>'
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=morrow-consultations&status=pending' ) ) . '">Review pending consultations</a></p>';
	return morrow_mail( morrow_store_email(), 'New consultation: ' . morrow_date_label( $c['consult_date'] ) . ' ' . morrow_time_label( $c['time_slot'] ), 'New consultation request', $body, $c['email'] );
}

/* ------------------------------------------------------- Public booking form */

function morrow_handle_consult_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['morrow_consult_submit'] ) ) {
		return;
	}
	if ( empty( $_POST['morrow_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morrow_nonce'] ) ), 'morrow_consult' ) ) {
		morrow_form_state( 'consult', array( 'Your session expired. Please submit the form again.' ), wp_unslash( $_POST ) );
		return;
	}
	if ( morrow_is_spam() ) {
		morrow_redirect_back( array( 'consult' => 'received' ), 'book' );
	}
	if ( morrow_throttled( 'consult', 6 ) ) {
		morrow_form_state( 'consult', array( 'Too many requests from your connection. Please wait a few minutes and try again.' ), wp_unslash( $_POST ) );
		return;
	}
	$input = array();
	foreach ( array( 'session_type', 'consult_date', 'time_slot', 'name', 'email', 'phone', 'contact_method' ) as $key ) {
		$input[ $key ] = morrow_post( 'mb_' . $key );
	}
	$input['routine_note'] = isset( $_POST['mb_routine_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mb_routine_note'] ) ) : '';

	list( $errors, $clean ) = morrow_validate_consult( $input );
	if ( ! $errors ) {
		$consult = morrow_create_consult( $clean );
		if ( is_wp_error( $consult ) ) {
			$errors['time_slot'] = $consult->get_error_message();
		} else {
			morrow_consult_email_customer( $consult, 'received' );
			morrow_consult_email_staff( $consult );
			morrow_redirect_back(
				array(
					'consult' => 'received',
					'ref'     => $consult['reference'],
				),
				'book'
			);
		}
	}
	morrow_form_state( 'consult', array_values( $errors ), $input );
}
add_action( 'template_redirect', 'morrow_handle_consult_post' );

function morrow_consult_form() {
	wp_enqueue_script( 'morrow-consult' );
	wp_localize_script(
		'morrow-consult',
		'morrowConsult',
		array(
			'slotsUrl' => esc_url_raw( rest_url( 'morrow/v1/slots' ) ),
		)
	);

	$out = '<div class="mb-consult" id="book-form">';

	if ( isset( $_GET['consult'] ) && 'received' === $_GET['consult'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ref     = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$consult = $ref ? morrow_get_consult_by_reference( $ref ) : null;
		$out    .= '<div class="mb-alert mb-alert--success" role="status"><strong>Thank you! Your consultation request is in.</strong> ';
		if ( $consult ) {
			$out .= 'We are holding <b>' . esc_html( morrow_date_label( $consult['consult_date'] ) . ' at ' . morrow_time_label( $consult['time_slot'] ) ) . '</b> for you (reference <b>' . esc_html( $consult['reference'] ) . '</b>). ';
		}
		$out .= 'Your refill advisor will email to confirm, usually within one working day.</div>';
	}

	list( $first, $last ) = morrow_consult_window();
	$user                 = wp_get_current_user();
	$requested            = isset( $_GET['session'] ) ? sanitize_key( wp_unslash( $_GET['session'] ) ) : 'routine'; // phpcs:ignore WordPress.Security.NonceVerification
	$session              = morrow_old( 'consult', 'session_type', isset( morrow_consult_sessions()[ $requested ] ) ? $requested : 'routine' );
	$method               = morrow_old( 'consult', 'contact_method', 'video' );
	$slot                 = morrow_old( 'consult', 'time_slot' );

	$out .= morrow_form_errors_html( 'consult' );
	$out .= '<form method="post" class="mb-form mb-consult-form" novalidate>';
	$out .= wp_nonce_field( 'morrow_consult', 'morrow_nonce', true, false ) . morrow_honeypot_field();

	$out .= '<fieldset class="mb-choices"><legend>Choose a session</legend>';
	foreach ( morrow_consult_sessions() as $key => $info ) {
		$out .= '<label class="mb-choice"><input type="radio" name="mb_session_type" value="' . esc_attr( $key ) . '"' . checked( $session, $key, false ) . '><span><b>' . esc_html( $info[0] ) . '</b><small>' . esc_html( $info[1] . ' min · ' . $info[2] ) . '</small></span></label>';
	}
	$out .= '</fieldset>';

	$out .= '<div class="mb-grid">';
	$out .= '<p><label for="mb_consult_date">Date</label><input id="mb_consult_date" type="date" name="mb_consult_date" required min="' . esc_attr( $first ) . '" max="' . esc_attr( $last ) . '" value="' . esc_attr( morrow_old( 'consult', 'consult_date' ) ) . '"><small class="mb-hint" id="mb-date-hint">Tuesday to Saturday.</small></p>';
	$out .= '<p><label for="mb_time_slot">Time</label><select id="mb_time_slot" name="mb_time_slot" required><option value="">Choose a time</option>';
	foreach ( morrow_consult_all_slots() as $s ) {
		$out .= '<option value="' . esc_attr( $s ) . '"' . selected( $slot, $s, false ) . '>' . esc_html( morrow_time_label( $s ) ) . '</option>';
	}
	$out .= '</select><small class="mb-hint">Times are shown in store time (' . esc_html( wp_timezone_string() ) . ').</small></p>';
	$out .= '<p><label for="mb_contact_method">How should we talk?</label><select id="mb_contact_method" name="mb_contact_method">';
	foreach ( morrow_consult_methods() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( $method, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="mb_name">Name</label><input id="mb_name" name="mb_name" required autocomplete="name" value="' . esc_attr( morrow_old( 'consult', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$out .= '<p><label for="mb_email">Email</label><input id="mb_email" type="email" name="mb_email" required autocomplete="email" value="' . esc_attr( morrow_old( 'consult', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$out .= '<p><label for="mb_phone">Phone <span class="mb-optional">(needed for phone calls)</span></label><input id="mb_phone" type="tel" name="mb_phone" autocomplete="tel" value="' . esc_attr( morrow_old( 'consult', 'phone' ) ) . '"></p>';
	$out .= '</div>';
	$out .= '<p><label for="mb_routine_note">What is on your shelf right now? <span class="mb-optional">(optional)</span></label><textarea id="mb_routine_note" name="mb_routine_note" rows="3" maxlength="1500" placeholder="Products you use, skin or hair needs, what you would like to swap first">' . esc_textarea( morrow_old( 'consult', 'routine_note' ) ) . '</textarea></p>';
	$out .= '<button type="submit" class="button" name="morrow_consult_submit" value="1">Request this time</button>';
	$out .= '<p class="mb-small">Nothing to pay now · free to reschedule up to 24 hours before.</p>';
	$out .= '</form></div>';
	return $out;
}
add_shortcode( 'morrow_consultation', 'morrow_consult_form' );

/* ------------------------------------------------------ Availability (REST) */

function morrow_rest_routes() {
	register_rest_route(
		'morrow/v1',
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
			'callback'            => 'morrow_rest_slots',
		)
	);
}
add_action( 'rest_api_init', 'morrow_rest_routes' );

function morrow_rest_slots( WP_REST_Request $request ) {
	$date                 = $request['date'];
	list( $first, $last ) = morrow_consult_window();
	$in_window            = $date >= $first && $date <= $last;
	$slots                = $in_window ? morrow_consult_slots_for_date( $date ) : array();
	$taken                = $slots ? morrow_consult_taken_slots( $date ) : array();
	$list                 = array();
	foreach ( $slots as $s ) {
		$list[] = array(
			'time'      => $s,
			'label'     => morrow_time_label( $s ),
			'available' => ! in_array( $s, $taken, true ),
		);
	}
	$message = '';
	if ( ! $in_window ) {
		$message = 'Consultations can be booked for the next 45 days, starting tomorrow.';
	} elseif ( ! $slots ) {
		$message = 'We do not take calls on Sundays or Mondays.';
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
