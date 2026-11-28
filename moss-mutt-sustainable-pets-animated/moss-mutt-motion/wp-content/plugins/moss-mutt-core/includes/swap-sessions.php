<?php
/**
 * Eco Swap Sessions: free 15-minute one-to-one advice sessions.
 *
 * Sessions run Tuesday to Saturday in 30-minute slots (15 minutes of advice
 * plus notes time). Each slot holds up to `mmc_swap_capacity` active sessions
 * (one per advisor; default 1). Requests arrive as "pending"; staff confirm
 * them in Moss & Mutt → Swap sessions, which emails the customer. After the
 * session, staff pick recommended products and mark it completed, which sends
 * the customer their swap list.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmc_swap_formats() {
	return array(
		'video'    => array( 'Video call', 'We send a private link. Bring the gear you want to replace on camera.' ),
		'phone'    => array( 'Phone call', 'A quick chat. We call the number you leave below.' ),
		'in-store' => array( 'In the shop', 'Visit our Fern Street shop and try materials in hand.' ),
	);
}

function mmc_swap_focuses() {
	return array(
		'everything' => 'A bit of everything',
		'walks'      => 'Walks & travel',
		'play'       => 'Toys & play',
		'rest'       => 'Beds & rest',
		'feeding'    => 'Bowls & feeding',
		'grooming'   => 'Grooming & clean-up',
	);
}

function mmc_swap_statuses() {
	return array(
		'pending'   => 'Pending',
		'confirmed' => 'Confirmed',
		'completed' => 'Completed',
		'no-show'   => 'No-show',
		'cancelled' => 'Cancelled',
	);
}

function mmc_swap_capacity() {
	return max( 1, (int) get_option( 'mmc_swap_capacity', 1 ) );
}

/** Slots for a Y-m-d date (empty when there are no sessions that day). */
function mmc_swap_slots_for_date( $date ) {
	$day = (int) gmdate( 'w', strtotime( $date . ' 12:00:00 UTC' ) ); // 0 = Sunday.
	if ( $day >= 2 && $day <= 5 ) {
		$slots = array( '10:00', '10:30', '11:00', '11:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30' );
	} elseif ( 6 === $day ) {
		$slots = array( '10:00', '10:30', '11:00', '11:30', '12:00', '12:30' );
	} else {
		$slots = array();
	}
	return apply_filters( 'mmc_swap_slots', $slots, $date );
}

function mmc_swap_all_slots() {
	return array( '10:00', '10:30', '11:00', '11:30', '12:00', '12:30', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30' );
}

/** [first bookable date, last bookable date] in the site's timezone. */
function mmc_swap_window() {
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	return array( $today->modify( '+1 day' )->format( 'Y-m-d' ), $today->modify( '+45 days' )->format( 'Y-m-d' ) );
}

/** slot => number of active (pending or confirmed) sessions on a date. */
function mmc_swap_slot_load( $date, $exclude_id = 0 ) {
	global $wpdb;
	$table = mmc_table( 'swap_sessions' );
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT time_slot, COUNT(*) n FROM $table WHERE session_date = %s AND status IN ('pending','confirmed') AND id <> %d GROUP BY time_slot", $date, $exclude_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$load  = array();
	foreach ( $rows as $r ) {
		$load[ $r->time_slot ] = (int) $r->n;
	}
	return $load;
}

function mmc_swap_slot_full( $date, $slot, $exclude_id = 0 ) {
	$load = mmc_swap_slot_load( $date, $exclude_id );
	return isset( $load[ $slot ] ) && $load[ $slot ] >= mmc_swap_capacity();
}

function mmc_new_swap_reference() {
	global $wpdb;
	$table = mmc_table( 'swap_sessions' );
	do {
		$ref = 'MM-' . strtoupper( wp_generate_password( 6, false, false ) );
		$ref = strtr( $ref, array( 'O' => 'Q', '0' => '7', 'I' => 'K', '1' => '4', 'L' => 'M' ) );
	} while ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE reference = %s", $ref ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $ref;
}

/**
 * Validate session input. Staff ($admin) may book outside the public window
 * and any slot. Returns array( $errors, $clean ).
 */
function mmc_validate_swap( $in, $admin = false ) {
	$errors = array();
	$clean  = array(
		'name'         => sanitize_text_field( $in['name'] ?? '' ),
		'email'        => sanitize_email( $in['email'] ?? '' ),
		'phone'        => preg_replace( '/[^0-9+()\-\s.]/', '', sanitize_text_field( $in['phone'] ?? '' ) ),
		'pet_type'     => sanitize_key( $in['pet_type'] ?? 'dog' ),
		'pet_name'     => sanitize_text_field( $in['pet_name'] ?? '' ),
		'focus'        => sanitize_key( $in['focus'] ?? 'everything' ),
		'format'       => sanitize_key( $in['format'] ?? 'video' ),
		'session_date' => sanitize_text_field( $in['session_date'] ?? '' ),
		'time_slot'    => sanitize_text_field( $in['time_slot'] ?? '' ),
		'note'         => sanitize_textarea_field( $in['note'] ?? '' ),
	);

	if ( strlen( $clean['name'] ) < 2 ) {
		$errors['name'] = 'Please tell us your name.';
	}
	if ( ! is_email( $clean['email'] ) ) {
		$errors['email'] = 'Please enter a valid email address so we can confirm your session.';
	}
	if ( ! isset( mmc_pet_types()[ $clean['pet_type'] ] ) ) {
		$clean['pet_type'] = 'dog';
	}
	if ( ! isset( mmc_swap_focuses()[ $clean['focus'] ] ) ) {
		$clean['focus'] = 'everything';
	}
	if ( ! isset( mmc_swap_formats()[ $clean['format'] ] ) ) {
		$clean['format'] = 'video';
	}
	if ( 'phone' === $clean['format'] && strlen( preg_replace( '/\D/', '', $clean['phone'] ) ) < 7 ) {
		$errors['phone'] = 'Please leave a phone number for a phone session.';
	}
	$clean['pet_name'] = mb_substr( $clean['pet_name'], 0, 80 );
	if ( strlen( $clean['note'] ) > 1000 ) {
		$errors['note'] = 'Please keep the note under 1,000 characters.';
	}

	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $clean['session_date'], wp_timezone() );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $clean['session_date'] ) {
		$errors['session_date'] = 'Please choose a date.';
	} else {
		list( $first, $last ) = mmc_swap_window();
		$slots                = mmc_swap_slots_for_date( $clean['session_date'] );
		if ( ! $admin && ( $clean['session_date'] < $first || $clean['session_date'] > $last ) ) {
			$errors['session_date'] = sprintf( 'Sessions can be booked from %1$s to %2$s.', mmc_date_label( $first ), mmc_date_label( $last ) );
		} elseif ( ! $admin && ! $slots ) {
			$errors['session_date'] = 'Swap sessions run Tuesday to Saturday. Please choose another day.';
		} elseif ( ! in_array( $clean['time_slot'], $admin ? mmc_swap_all_slots() : $slots, true ) ) {
			$errors['time_slot'] = $slots
				? 'Please choose one of the times available that day: ' . implode( ', ', array_map( 'mmc_time_label', $slots ) ) . '.'
				: 'Please choose a time.';
		}
	}
	return array( $errors, $clean );
}

/**
 * Insert a session. Holds a MySQL named lock while it checks the slot so two
 * people can't take the last place at the same moment.
 *
 * @return array|WP_Error The session row.
 */
function mmc_create_swap( $clean, $status = 'pending' ) {
	global $wpdb;
	$lock = 'mmc_swap_' . $clean['session_date'];
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );

	if ( mmc_swap_slot_full( $clean['session_date'], $clean['time_slot'] ) ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		return new WP_Error( 'taken', 'Sorry, that time has just been taken. Please pick another slot.' );
	}

	$now = current_time( 'mysql' );
	$ok  = $wpdb->insert(
		mmc_table( 'swap_sessions' ),
		array_merge(
			$clean,
			array(
				'reference'  => mmc_new_swap_reference(),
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
		return new WP_Error( 'db', 'We could not save your session. Please try again or email us.' );
	}
	$session = mmc_get_swap( $id );
	do_action( 'mmc_swap_created', $session );
	return $session;
}

function mmc_get_swap( $id ) {
	global $wpdb;
	$table = mmc_table( 'swap_sessions' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function mmc_get_swap_by_reference( $ref ) {
	global $wpdb;
	$table = mmc_table( 'swap_sessions' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE reference = %s", $ref ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Product IDs recommended after a session. */
function mmc_swap_recommendations( $session ) {
	return array_values( array_filter( array_map( 'absint', explode( ',', (string) $session['recommendations'] ) ) ) );
}

/** Change a session's status and (optionally) tell the customer. */
function mmc_set_swap_status( $id, $status, $notify = true ) {
	global $wpdb;
	if ( ! isset( mmc_swap_statuses()[ $status ] ) ) {
		return false;
	}
	$session = mmc_get_swap( $id );
	if ( ! $session || $session['status'] === $status ) {
		return false;
	}
	$wpdb->update(
		mmc_table( 'swap_sessions' ),
		array(
			'status'     => $status,
			'updated_at' => current_time( 'mysql' ),
		),
		array( 'id' => (int) $id )
	);
	$session['status'] = $status;
	if ( $notify && in_array( $status, array( 'confirmed', 'cancelled', 'completed' ), true ) ) {
		mmc_swap_email_customer( $session, $status );
	}
	do_action( 'mmc_swap_status_changed', $session, $status );
	return true;
}

/* ---------------------------------------------------------------- Emails */

function mmc_swap_summary_html( $s ) {
	$formats = mmc_swap_formats();
	$rows    = array(
		'Reference' => $s['reference'],
		'Date'      => mmc_date_label( $s['session_date'] ),
		'Time'      => mmc_time_label( $s['time_slot'] ) . ' (15 minutes)',
		'Format'    => $formats[ $s['format'] ][0] ?? $s['format'],
		'Pet'       => trim( ( $s['pet_name'] ? $s['pet_name'] . ', ' : '' ) . ( mmc_pet_types()[ $s['pet_type'] ] ?? $s['pet_type'] ) ),
		'Focus'     => mmc_swap_focuses()[ $s['focus'] ] ?? $s['focus'],
	);
	if ( $s['note'] ) {
		$rows['Note'] = $s['note'];
	}
	$html = '<table cellspacing="0" cellpadding="6" style="width:100%;border:1px solid #e5e5e5;margin:0 0 16px">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border:1px solid #e5e5e5;width:30%">' . esc_html( $label ) . '</th><td style="border:1px solid #e5e5e5">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

function mmc_swap_recommendations_html( $s ) {
	$html = '';
	foreach ( mmc_swap_recommendations( $s ) as $pid ) {
		$product = wc_get_product( $pid );
		if ( $product && 'publish' === $product->get_status() ) {
			$html .= '<li><a href="' . esc_url( $product->get_permalink() ) . '">' . esc_html( $product->get_name() ) . '</a> · ' . wp_kses_post( $product->get_price_html() ) . '</li>';
		}
	}
	return $html ? '<ul>' . $html . '</ul>' : '';
}

function mmc_swap_email_customer( $s, $type ) {
	$where = 'in-store' === $s['format']
		? 'Find us at ' . esc_html( get_option( 'woocommerce_store_address' ) . ', ' . get_option( 'woocommerce_store_city' ) ) . '.'
		: ( 'phone' === $s['format'] ? 'We will call you on ' . esc_html( $s['phone'] ) . '.' : 'We will email your video link an hour before.' );
	switch ( $type ) {
		case 'confirmed':
			$subject = 'Your Eco Swap Session is confirmed (' . $s['reference'] . ')';
			$heading = 'See you soon!';
			$intro   = '<p>Hi ' . esc_html( $s['name'] ) . ', your free swap session is booked in. ' . $where . ' Have a look at the gear you would most like to replace before we start.</p>';
			break;
		case 'cancelled':
			$subject = 'Your Eco Swap Session was cancelled (' . $s['reference'] . ')';
			$heading = 'Session cancelled';
			$intro   = '<p>Hi ' . esc_html( $s['name'] ) . ', this swap session has been cancelled. If that is a surprise, reply to this email and we will find you a new time.</p>';
			break;
		case 'completed':
			$recs    = mmc_swap_recommendations_html( $s );
			$subject = 'Your swap list from Moss & Mutt';
			$heading = 'Your swap list';
			$intro   = '<p>Hi ' . esc_html( $s['name'] ) . ', thanks for chatting with us' . ( $s['pet_name'] ? ' about ' . esc_html( $s['pet_name'] ) : '' ) . '. Here is what we talked about.</p>'
				. ( $recs ? '<h3>Recommended swaps</h3>' . $recs : '' )
				. ( $s['admin_note'] ? '<h3>Notes from your advisor</h3><p>' . nl2br( esc_html( $s['admin_note'] ) ) . '</p>' : '' )
				. '<p>Your list is also saved in your account under "Swap sessions".</p>';
			break;
		default:
			$subject = 'We received your Eco Swap Session request (' . $s['reference'] . ')';
			$heading = 'Request received';
			$intro   = '<p>Hi ' . esc_html( $s['name'] ) . ', thanks for booking! We are holding this time for you and will confirm it within one working day.</p>';
	}
	$body = $intro . ( 'completed' === $type ? '' : mmc_swap_summary_html( $s ) ) . '<p>Moss &amp; Mutt · Good for pets, lighter on the planet.</p>';
	return mmc_mail( $s['email'], $subject, $heading, $body, mmc_store_email() );
}

function mmc_swap_email_staff( $s ) {
	$body = '<p>A new Eco Swap Session request is waiting for confirmation.</p>' . mmc_swap_summary_html( $s )
		. '<p>Contact: ' . esc_html( $s['name'] ) . ' &lt;' . esc_html( $s['email'] ) . '&gt;' . ( $s['phone'] ? ' · ' . esc_html( $s['phone'] ) : '' ) . '</p>'
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&status=pending' ) ) . '">Review pending sessions</a></p>';
	return mmc_mail( mmc_store_email(), 'New swap session: ' . mmc_date_label( $s['session_date'] ) . ' ' . mmc_time_label( $s['time_slot'] ), 'New swap session request', $body, $s['email'] );
}

/* ------------------------------------------------------- Public booking form */

function mmc_handle_swap_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['mmc_swap_submit'] ) ) {
		return;
	}
	$input = array();
	foreach ( array( 'name', 'email', 'phone', 'pet_type', 'pet_name', 'focus', 'format', 'session_date', 'time_slot' ) as $key ) {
		$input[ $key ] = mmc_post( 'mm_' . $key );
	}
	$input['note'] = isset( $_POST['mm_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mm_note'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification

	if ( empty( $_POST['mmc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmc_nonce'] ) ), 'mmc_swap' ) ) {
		mmc_form_state( 'swap', array( 'Your session expired. Please submit the form again.' ), $input );
		return;
	}
	if ( mmc_is_spam() ) {
		mmc_redirect_back( array( 'swap' => 'received' ), 'book' );
	}
	if ( mmc_throttled( 'swap', 6 ) ) {
		mmc_form_state( 'swap', array( 'Too many requests from your connection. Please wait a few minutes.' ), $input );
		return;
	}

	list( $errors, $clean ) = mmc_validate_swap( $input );
	if ( ! $errors ) {
		$session = mmc_create_swap( $clean );
		if ( is_wp_error( $session ) ) {
			$errors['time_slot'] = $session->get_error_message();
		} else {
			mmc_swap_email_customer( $session, 'received' );
			mmc_swap_email_staff( $session );
			mmc_redirect_back(
				array(
					'swap' => 'received',
					'ref'  => $session['reference'],
				),
				'book'
			);
		}
	}
	mmc_form_state( 'swap', array_values( $errors ), $input );
}
add_action( 'template_redirect', 'mmc_handle_swap_post' );

function mmc_swap_form() {
	wp_enqueue_script( 'moss-mutt-swap' );
	wp_localize_script( 'moss-mutt-swap', 'mmcSwap', array( 'slotsUrl' => esc_url_raw( rest_url( 'moss-mutt/v1/slots' ) ) ) );

	$out = '<div class="mm-swap" id="book">';

	if ( isset( $_GET['swap'] ) && 'received' === $_GET['swap'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ref     = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$session = $ref ? mmc_get_swap_by_reference( $ref ) : null;
		$out    .= '<div class="mm-alert mm-alert--success" role="status"><strong>Thanks! Your swap session request is in.</strong> ';
		if ( $session ) {
			$out .= 'We are holding <b>' . esc_html( mmc_date_label( $session['session_date'] ) . ' at ' . mmc_time_label( $session['time_slot'] ) ) . '</b> for you (reference <b>' . esc_html( $session['reference'] ) . '</b>). ';
		}
		$out .= 'We will email you to confirm within one working day.</div>';
	}

	list( $first, $last ) = mmc_swap_window();
	$user                 = wp_get_current_user();
	$format               = mmc_old( 'swap', 'format', 'video' );
	$pet                  = mmc_old( 'swap', 'pet_type', 'dog' );
	$focus                = mmc_old( 'swap', 'focus', 'everything' );
	$slot                 = mmc_old( 'swap', 'time_slot' );

	$out .= mmc_form_errors_html( 'swap' );
	$out .= '<form method="post" class="mm-form mm-swap-form" novalidate>';
	$out .= wp_nonce_field( 'mmc_swap', 'mmc_nonce', true, false ) . mmc_honeypot_field();

	$out .= '<fieldset class="mm-choices"><legend>How would you like to meet?</legend>';
	foreach ( mmc_swap_formats() as $key => $info ) {
		$out .= '<label class="mm-choice"><input type="radio" name="mm_format" value="' . esc_attr( $key ) . '"' . checked( $format, $key, false ) . '><span><b>' . esc_html( $info[0] ) . '</b><small>' . esc_html( $info[1] ) . '</small></span></label>';
	}
	$out .= '</fieldset>';

	$out .= '<div class="mm-grid">';
	$out .= '<p><label for="mm_session_date">Date</label><input id="mm_session_date" type="date" name="mm_session_date" required min="' . esc_attr( $first ) . '" max="' . esc_attr( $last ) . '" value="' . esc_attr( mmc_old( 'swap', 'session_date' ) ) . '"><small class="mm-hint" id="mm-date-hint">Tuesday to Saturday.</small></p>';
	$out .= '<p><label for="mm_time_slot">Time</label><select id="mm_time_slot" name="mm_time_slot" required><option value="">Choose a time</option>';
	foreach ( mmc_swap_all_slots() as $s ) {
		$out .= '<option value="' . esc_attr( $s ) . '"' . selected( $slot, $s, false ) . '>' . esc_html( mmc_time_label( $s ) ) . '</option>';
	}
	$out .= '</select><small class="mm-hint">Weekdays 10–5, Saturdays 10–1.</small></p>';
	$out .= '<p><label for="mm_focus">What should we focus on?</label><select id="mm_focus" name="mm_focus">';
	foreach ( mmc_swap_focuses() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( $focus, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="mm_pet_type">Your pet</label><select id="mm_pet_type" name="mm_pet_type">';
	foreach ( mmc_pet_types() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( $pet, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="mm_pet_name">Their name <span class="mm-optional">(optional)</span></label><input id="mm_pet_name" name="mm_pet_name" maxlength="80" value="' . esc_attr( mmc_old( 'swap', 'pet_name' ) ) . '"></p>';
	$out .= '<p><label for="mm_name">Your name</label><input id="mm_name" name="mm_name" required autocomplete="name" value="' . esc_attr( mmc_old( 'swap', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$out .= '<p><label for="mm_email">Email</label><input id="mm_email" type="email" name="mm_email" required autocomplete="email" value="' . esc_attr( mmc_old( 'swap', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$out .= '<p><label for="mm_phone">Phone <span class="mm-optional">(needed for phone calls)</span></label><input id="mm_phone" type="tel" name="mm_phone" autocomplete="tel" value="' . esc_attr( mmc_old( 'swap', 'phone' ) ) . '"></p>';
	$out .= '</div>';
	$out .= '<p><label for="mm_note">Anything we should know? <span class="mm-optional">(optional)</span></label><textarea id="mm_note" name="mm_note" rows="3" maxlength="1000" placeholder="Age, size, chewing habits, allergies, the thing that keeps breaking…">' . esc_textarea( mmc_old( 'swap', 'note' ) ) . '</textarea></p>';
	$out .= '<button type="submit" class="button" name="mmc_swap_submit" value="1">Request my free session</button>';
	$out .= '<p class="mm-small">Free, 15 minutes, no obligation. Cancel any time from your account or by replying to your confirmation email.</p>';
	$out .= '</form></div>';
	return $out;
}
add_shortcode( 'moss_swap_session', 'mmc_swap_form' );

/* ------------------------------------------------------ Availability (REST) */

function mmc_rest_routes() {
	register_rest_route(
		'moss-mutt/v1',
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
			'callback'            => 'mmc_rest_slots',
		)
	);
}
add_action( 'rest_api_init', 'mmc_rest_routes' );

function mmc_rest_slots( WP_REST_Request $request ) {
	$date                 = $request['date'];
	list( $first, $last ) = mmc_swap_window();
	$in_window            = $date >= $first && $date <= $last;
	$slots                = $in_window ? mmc_swap_slots_for_date( $date ) : array();
	$load                 = $slots ? mmc_swap_slot_load( $date ) : array();
	$cap                  = mmc_swap_capacity();
	$list                 = array();
	$free                 = 0;
	foreach ( $slots as $s ) {
		$available = ( $load[ $s ] ?? 0 ) < $cap;
		$free     += $available ? 1 : 0;
		$list[]    = array(
			'time'      => $s,
			'label'     => mmc_time_label( $s ),
			'available' => $available,
		);
	}
	$message = '';
	if ( ! $in_window ) {
		$message = 'Sessions can be booked for the next 45 days, starting tomorrow.';
	} elseif ( ! $slots ) {
		$message = 'No sessions on Sundays and Mondays.';
	} elseif ( ! $free ) {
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
