<?php
/**
 * Design Studio booking: [quillbyte_booking] for free design calls, voice recording sessions
 * and group-gift planning calls, with slot availability, admin management and emails.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the booking post type (admin only).
 */
function quillbyte_core_register_booking_cpt() {
	register_post_type(
		'qb_booking',
		array(
			'labels'          => array(
				'name'               => __( 'Design Studio bookings', 'quillbyte-core' ),
				'singular_name'      => __( 'Booking', 'quillbyte-core' ),
				'menu_name'          => __( 'Design Studio', 'quillbyte-core' ),
				'all_items'          => __( 'All bookings', 'quillbyte-core' ),
				'edit_item'          => __( 'Booking details', 'quillbyte-core' ),
				'search_items'       => __( 'Search bookings', 'quillbyte-core' ),
				'not_found'          => __( 'No bookings yet.', 'quillbyte-core' ),
				'not_found_in_trash' => __( 'No bookings in the bin.', 'quillbyte-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 56,
			'menu_icon'       => 'dashicons-art',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'quillbyte_core_register_booking_cpt' );

/**
 * Session types: key => [label, price, bookings per slot, length].
 *
 * @return array
 */
function quillbyte_core_booking_types() {
	return apply_filters(
		'quillbyte_booking_types',
		array(
			'design' => array( __( 'Free design call', 'quillbyte-core' ), 0, 2, __( '20 minutes', 'quillbyte-core' ) ),
			'voice'  => array( __( 'Voice recording session', 'quillbyte-core' ), (float) quillbyte_core_opt( 'voice_price', 25 ), 1, __( '30 minutes', 'quillbyte-core' ) ),
			'group'  => array( __( 'Group gift planning call', 'quillbyte-core' ), 0, 1, __( '30 minutes', 'quillbyte-core' ) ),
		)
	);
}

/**
 * Where the session happens.
 *
 * @return array
 */
function quillbyte_core_booking_places() {
	return array(
		'video'  => __( 'Video call', 'quillbyte-core' ),
		'studio' => __( 'At the studio', 'quillbyte-core' ),
	);
}

/**
 * Time slots.
 *
 * @return array value => label
 */
function quillbyte_core_booking_slots() {
	return apply_filters(
		'quillbyte_booking_slots',
		array(
			'10:00' => __( '10:00 – 10:30', 'quillbyte-core' ),
			'12:30' => __( '12:30 – 13:00', 'quillbyte-core' ),
			'15:00' => __( '15:00 – 15:30', 'quillbyte-core' ),
			'18:30' => __( '18:30 – 19:00', 'quillbyte-core' ),
		)
	);
}

/**
 * Open weekdays (0 = Sunday … 6 = Saturday).
 *
 * @return int[]
 */
function quillbyte_core_booking_workdays() {
	return array_map( 'intval', (array) apply_filters( 'quillbyte_booking_workdays', array( 1, 2, 3, 4, 5, 6 ) ) );
}

/**
 * Booking statuses.
 *
 * @return array
 */
function quillbyte_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'quillbyte-core' ),
		'confirmed' => __( 'Confirmed', 'quillbyte-core' ),
		'cancelled' => __( 'Cancelled', 'quillbyte-core' ),
	);
}

/**
 * Bookings already made per slot for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type key.
 * @return array slot => count
 */
function quillbyte_core_slots_taken( $date, $type ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'qb_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_qb_date',
					'value' => $date,
				),
				array(
					'key'   => '_qb_type',
					'value' => $type,
				),
				array(
					'key'     => '_qb_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$slot           = get_post_meta( $id, '_qb_slot', true );
		$taken[ $slot ] = ( isset( $taken[ $slot ] ) ? $taken[ $slot ] : 0 ) + 1;
	}
	return $taken;
}

/**
 * Full slots for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type key.
 * @return string[]
 */
function quillbyte_core_full_slots( $date, $type ) {
	$types = quillbyte_core_booking_types();
	if ( ! isset( $types[ $type ] ) ) {
		return array();
	}
	$full = array();
	foreach ( quillbyte_core_slots_taken( $date, $type ) as $slot => $count ) {
		if ( $count >= (int) $types[ $type ][2] ) {
			$full[] = (string) $slot;
		}
	}
	return $full;
}

/**
 * AJAX: full slots.
 */
function quillbyte_core_ajax_slots() {
	$date = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'design'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		wp_send_json_error();
	}
	wp_send_json_success( array( 'taken' => quillbyte_core_full_slots( $date, $type ) ) );
}
add_action( 'wp_ajax_quillbyte_slots', 'quillbyte_core_ajax_slots' );
add_action( 'wp_ajax_nopriv_quillbyte_slots', 'quillbyte_core_ajax_slots' );

/**
 * Form state for the current request (errors + old input).
 *
 * @param array|null $set New state.
 * @return array
 */
function quillbyte_core_booking_state( $set = null ) {
	static $state = array(
		'errors' => array(),
		'old'    => array(),
	);
	if ( null !== $set ) {
		$state = $set;
	}
	return $state;
}

/**
 * Handle a booking submission (POST → validate → save → redirect).
 */
function quillbyte_core_handle_booking() {
	if ( empty( $_POST['qb_booking_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qb_booking_nonce'] ) ), 'quillbyte_booking' ) ) {
		quillbyte_core_booking_state(
			array(
				'errors' => array( __( 'Your session expired. Please try again.', 'quillbyte-core' ) ),
				'old'    => array(),
			)
		);
		return;
	}

	$types = quillbyte_core_booking_types();
	$slots = quillbyte_core_booking_slots();
	$in    = array(
		'name'     => isset( $_POST['qb_name'] ) ? sanitize_text_field( wp_unslash( $_POST['qb_name'] ) ) : '',
		'email'    => isset( $_POST['qb_email'] ) ? sanitize_email( wp_unslash( $_POST['qb_email'] ) ) : '',
		'phone'    => isset( $_POST['qb_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['qb_phone'] ) ) : '',
		'type'     => isset( $_POST['qb_type'] ) ? sanitize_key( wp_unslash( $_POST['qb_type'] ) ) : '',
		'place'    => isset( $_POST['qb_place'] ) ? sanitize_key( wp_unslash( $_POST['qb_place'] ) ) : 'video',
		'date'     => isset( $_POST['qb_date'] ) ? sanitize_text_field( wp_unslash( $_POST['qb_date'] ) ) : '',
		'slot'     => isset( $_POST['qb_slot'] ) ? sanitize_text_field( wp_unslash( $_POST['qb_slot'] ) ) : '',
		'occasion' => isset( $_POST['qb_occasion'] ) ? sanitize_title( wp_unslash( $_POST['qb_occasion'] ) ) : '',
		'notes'    => isset( $_POST['qb_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['qb_notes'] ) ) : '',
		'consent'  => ! empty( $_POST['qb_consent'] ),
	);
	$errors = array();

	if ( ! empty( $_POST['qb_website'] ) ) {
		$errors[] = __( 'Something went wrong. Please try again.', 'quillbyte-core' );
	}
	if ( quillbyte_core_rate_limited( 'booking', 6, 600 ) ) {
		$errors[] = __( 'Too many booking attempts. Please wait a few minutes and try again.', 'quillbyte-core' );
	}
	if ( '' === $in['name'] ) {
		$errors[] = __( 'Please enter your name.', 'quillbyte-core' );
	}
	if ( ! is_email( $in['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'quillbyte-core' );
	}
	if ( ! isset( $types[ $in['type'] ] ) ) {
		$errors[] = __( 'Please choose a session.', 'quillbyte-core' );
	}
	if ( ! isset( $slots[ $in['slot'] ] ) ) {
		$errors[] = __( 'Please choose a time.', 'quillbyte-core' );
	}
	if ( ! isset( quillbyte_core_booking_places()[ $in['place'] ] ) ) {
		$in['place'] = 'video';
	}

	$tz   = wp_timezone();
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $in['date'], $tz );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $in['date'] ) {
		$errors[] = __( 'Please choose a date.', 'quillbyte-core' );
	} else {
		$today = new DateTimeImmutable( 'today', $tz );
		if ( $date <= $today ) {
			$errors[] = __( 'Please choose a date from tomorrow onwards.', 'quillbyte-core' );
		} elseif ( $date > $today->modify( '+60 days' ) ) {
			$errors[] = __( 'We take bookings up to 60 days ahead.', 'quillbyte-core' );
		} elseif ( ! in_array( (int) $date->format( 'w' ), quillbyte_core_booking_workdays(), true ) ) {
			$errors[] = __( 'The studio is closed on that day. Please pick another date.', 'quillbyte-core' );
		}
	}

	if ( ! $errors ) {
		$taken = quillbyte_core_slots_taken( $in['date'], $in['type'] );
		if ( ( isset( $taken[ $in['slot'] ] ) ? $taken[ $in['slot'] ] : 0 ) >= (int) $types[ $in['type'] ][2] ) {
			$errors[] = __( 'That time was just taken. Please pick another time or date.', 'quillbyte-core' );
		}
	}

	if ( '' !== $in['occasion'] && ! array_key_exists( $in['occasion'], quillbyte_core_occasion_terms() ) ) {
		$in['occasion'] = '';
	}
	if ( ! $in['consent'] ) {
		$errors[] = __( 'Please agree to be contacted about your booking.', 'quillbyte-core' );
	}

	if ( $errors ) {
		quillbyte_core_booking_state(
			array(
				'errors' => $errors,
				'old'    => $in,
			)
		);
		return;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'qb_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s, %s %s, %s', $in['name'], $in['date'], $in['slot'], $types[ $in['type'] ][0] ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		quillbyte_core_booking_state(
			array(
				'errors' => array( __( 'We could not save your booking. Please try again or email us.', 'quillbyte-core' ) ),
				'old'    => $in,
			)
		);
		return;
	}

	foreach ( array( 'name', 'email', 'phone', 'type', 'place', 'date', 'slot', 'occasion', 'notes' ) as $k ) {
		update_post_meta( $post_id, '_qb_' . $k, $in[ $k ] );
	}
	update_post_meta( $post_id, '_qb_status', 'pending' );

	quillbyte_core_booking_emails( $post_id, 'received' );

	// The form posts back to its own page, so use the raw referer (wp_get_referer() returns false in that case).
	$redirect = wp_validate_redirect( (string) wp_get_raw_referer(), home_url( '/' ) );
	wp_safe_redirect( add_query_arg( 'booking', 'received', remove_query_arg( 'booking', $redirect ) ) . '#book' );
	exit;
}
add_action( 'template_redirect', 'quillbyte_core_handle_booking' );

/**
 * Booking summary HTML for emails and the admin screen.
 *
 * @param int $post_id Booking ID.
 * @return string
 */
function quillbyte_core_booking_summary( $post_id ) {
	$types  = quillbyte_core_booking_types();
	$slots  = quillbyte_core_booking_slots();
	$places = quillbyte_core_booking_places();
	$occ    = quillbyte_core_occasion_terms();
	$type   = get_post_meta( $post_id, '_qb_type', true );
	$slot   = get_post_meta( $post_id, '_qb_slot', true );
	$date   = get_post_meta( $post_id, '_qb_date', true );
	$place  = get_post_meta( $post_id, '_qb_place', true );
	$o      = (string) get_post_meta( $post_id, '_qb_occasion', true );
	$rows   = array(
		__( 'Session', 'quillbyte-core' )  => isset( $types[ $type ] ) ? $types[ $type ][0] . ', ' . $types[ $type ][3] : $type,
		__( 'Date', 'quillbyte-core' )     => $date ? wp_date( get_option( 'date_format' ), strtotime( $date . ' 12:00:00' ) ) : '',
		__( 'Time', 'quillbyte-core' )     => isset( $slots[ $slot ] ) ? $slots[ $slot ] : $slot,
		__( 'Where', 'quillbyte-core' )    => isset( $places[ $place ] ) ? $places[ $place ] : $place,
		__( 'Occasion', 'quillbyte-core' ) => isset( $occ[ $o ] ) ? $occ[ $o ][0] : __( 'Not given', 'quillbyte-core' ),
	);
	if ( isset( $types[ $type ] ) && $types[ $type ][1] > 0 ) {
		$rows[ __( 'Price', 'quillbyte-core' ) ] = quillbyte_core_money( $types[ $type ][1] ) . ' ' . __( '(paid at the session)', 'quillbyte-core' );
	}
	$link = get_post_meta( $post_id, '_qb_link', true );
	if ( $link ) {
		$rows[ __( 'Joining link', 'quillbyte-core' ) ] = '<a href="' . esc_url( $link ) . '">' . esc_html( $link ) . '</a>';
	}
	$html = '<table cellpadding="8" cellspacing="0" style="width:100%;border:1px solid #d9d6e8;border-collapse:collapse;margin:12px 0">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border-bottom:1px solid #d9d6e8;width:35%">' . esc_html( $label ) . '</th><td style="border-bottom:1px solid #d9d6e8">' . ( 0 === strpos( (string) $value, '<a ' ) ? $value : esc_html( (string) $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/**
 * Send booking emails.
 *
 * @param int    $post_id Booking ID.
 * @param string $event   received|confirmed|cancelled.
 */
function quillbyte_core_booking_emails( $post_id, $event ) {
	$email   = get_post_meta( $post_id, '_qb_email', true );
	$name    = get_post_meta( $post_id, '_qb_name', true );
	$summary = quillbyte_core_booking_summary( $post_id );
	$site    = get_bloginfo( 'name' );
	/* translators: %s: name */
	$hi = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'quillbyte-core' ), $name ) ) . '</p>';

	if ( 'received' === $event ) {
		$body = $hi . '<p>' . esc_html__( 'Thanks for booking the Design Studio. We have your request and will confirm your time within one working day.', 'quillbyte-core' ) . '</p>' . $summary . '<p>' . esc_html__( 'To get the most from it: gather a few photos, the names and dates that matter, and any words you would like to use. For a voice session, find a quiet room.', 'quillbyte-core' ) . '</p>';
		/* translators: %s: site name */
		quillbyte_core_mail( $email, sprintf( __( 'We have your Design Studio request, from %s', 'quillbyte-core' ), $site ), __( 'Booking received', 'quillbyte-core' ), $body );

		$admin = '<p>' . esc_html__( 'A new Design Studio booking is waiting for confirmation.', 'quillbyte-core' ) . '</p>' . $summary
			. '<p>' . esc_html( $name ) . ', ' . esc_html( $email ) . ', ' . esc_html( get_post_meta( $post_id, '_qb_phone', true ) ) . '</p>'
			. '<p>' . nl2br( esc_html( get_post_meta( $post_id, '_qb_notes', true ) ) ) . '</p>'
			. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Open booking', 'quillbyte-core' ) . '</a></p>';
		quillbyte_core_mail( get_option( 'admin_email' ), __( 'New Design Studio booking', 'quillbyte-core' ), __( 'New booking', 'quillbyte-core' ), $admin );
		return;
	}

	if ( 'confirmed' === $event ) {
		$body = $hi . '<p>' . esc_html__( 'You are booked in. If it is a video call, the joining link is below; for a studio visit, ring the bell marked Quillbyte.', 'quillbyte-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		quillbyte_core_mail( $email, sprintf( __( 'Your Design Studio booking is confirmed, from %s', 'quillbyte-core' ), $site ), __( 'Booking confirmed', 'quillbyte-core' ), $body );
	} elseif ( 'cancelled' === $event ) {
		$body = $hi . '<p>' . esc_html__( 'Your Design Studio booking has been cancelled. If you did not ask for this, or would like a new time, reply to this email.', 'quillbyte-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		quillbyte_core_mail( $email, sprintf( __( 'Your Design Studio booking was cancelled, from %s', 'quillbyte-core' ), $site ), __( 'Booking cancelled', 'quillbyte-core' ), $body );
	}
}

/**
 * [quillbyte_booking] shortcode.
 *
 * @return string
 */
function quillbyte_core_booking_shortcode() {
	$types  = quillbyte_core_booking_types();
	$slots  = quillbyte_core_booking_slots();
	$state  = quillbyte_core_booking_state();
	$old    = wp_parse_args(
		$state['old'],
		array(
			'name'     => '',
			'email'    => '',
			'phone'    => '',
			'type'     => isset( $_GET['session'] ) ? sanitize_key( wp_unslash( $_GET['session'] ) ) : 'design', // phpcs:ignore WordPress.Security.NonceVerification
			'place'    => 'video',
			'date'     => '',
			'slot'     => '',
			'occasion' => isset( $_GET['occasion'] ) ? sanitize_title( wp_unslash( $_GET['occasion'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
			'notes'    => '',
			'consent'  => false,
		)
	);
	$tz     = wp_timezone();
	$min    = ( new DateTimeImmutable( 'tomorrow', $tz ) )->format( 'Y-m-d' );
	$max    = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+60 days' )->format( 'Y-m-d' );
	$days   = array();
	$labels = array( __( 'Sun', 'quillbyte-core' ), __( 'Mon', 'quillbyte-core' ), __( 'Tue', 'quillbyte-core' ), __( 'Wed', 'quillbyte-core' ), __( 'Thu', 'quillbyte-core' ), __( 'Fri', 'quillbyte-core' ), __( 'Sat', 'quillbyte-core' ) );
	foreach ( quillbyte_core_booking_workdays() as $d ) {
		$days[] = $labels[ $d ];
	}

	ob_start();
	if ( isset( $_GET['booking'] ) && 'received' === $_GET['booking'] ) : // phpcs:ignore WordPress.Security.NonceVerification
		?>
		<div class="qb-alert qb-alert--ok" role="status"><?php esc_html_e( 'Booking requested. We have emailed you a summary and will confirm within one working day.', 'quillbyte-core' ); ?></div>
		<?php
	endif;
	if ( $state['errors'] ) :
		?>
		<div class="qb-alert qb-alert--error" role="alert">
			<div><?php esc_html_e( 'Please check the form:', 'quillbyte-core' ); ?>
				<ul><?php foreach ( $state['errors'] as $e ) : ?><li><?php echo esc_html( $e ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
		<?php
	endif;
	?>
	<form class="qb-form" method="post" action="#book" data-booking-form
		data-workdays="<?php echo esc_attr( implode( ',', quillbyte_core_booking_workdays() ) ); ?>"
		data-closed-msg="<?php /* translators: %s: open days */ echo esc_attr( sprintf( __( 'The studio is open %s. Please pick one of those days.', 'quillbyte-core' ), implode( ', ', $days ) ) ); ?>">
		<?php wp_nonce_field( 'quillbyte_booking', 'qb_booking_nonce' ); ?>
		<span class="hp-field" aria-hidden="true"><label>Website<input type="text" name="qb_website" tabindex="-1" autocomplete="off"></label></span>
		<div class="qb-form__grid">
			<p class="field field--full">
				<label for="qb_type"><?php esc_html_e( 'Session', 'quillbyte-core' ); ?></label>
				<select id="qb_type" name="qb_type" required>
					<?php foreach ( $types as $key => $t ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $old['type'], $key ); ?>>
							<?php echo esc_html( $t[0] . ', ' . $t[3] . ', ' . ( $t[1] > 0 ? quillbyte_core_money( $t[1] ) : __( 'free', 'quillbyte-core' ) ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="qb_date"><?php esc_html_e( 'Date', 'quillbyte-core' ); ?></label>
				<input id="qb_date" type="date" name="qb_date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $old['date'] ); ?>">
				<?php /* translators: %s: days */ ?>
				<small><?php echo esc_html( sprintf( __( 'Open %s', 'quillbyte-core' ), implode( ', ', $days ) ) ); ?></small>
				<small class="form-note form-note--error" data-booking-note hidden></small>
			</p>
			<p class="field">
				<label for="qb_slot"><?php esc_html_e( 'Time', 'quillbyte-core' ); ?></label>
				<select id="qb_slot" name="qb_slot" required>
					<option value=""><?php esc_html_e( 'Choose a time', 'quillbyte-core' ); ?></option>
					<?php foreach ( $slots as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $old['slot'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<fieldset class="field field--full qb-place">
				<legend><?php esc_html_e( 'Where', 'quillbyte-core' ); ?></legend>
				<?php foreach ( quillbyte_core_booking_places() as $key => $label ) : ?>
					<label class="qb-check"><input type="radio" name="qb_place" value="<?php echo esc_attr( $key ); ?>" <?php checked( $old['place'], $key ); ?>><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>
			<p class="field">
				<label for="qb_bname"><?php esc_html_e( 'Your name', 'quillbyte-core' ); ?></label>
				<input id="qb_bname" type="text" name="qb_name" required autocomplete="name" value="<?php echo esc_attr( $old['name'] ); ?>">
			</p>
			<p class="field">
				<label for="qb_bemail"><?php esc_html_e( 'Email', 'quillbyte-core' ); ?></label>
				<input id="qb_bemail" type="email" name="qb_email" required autocomplete="email" value="<?php echo esc_attr( $old['email'] ); ?>">
			</p>
			<p class="field">
				<label for="qb_phone"><?php esc_html_e( 'Phone (optional)', 'quillbyte-core' ); ?></label>
				<input id="qb_phone" type="tel" name="qb_phone" autocomplete="tel" value="<?php echo esc_attr( $old['phone'] ); ?>">
			</p>
			<p class="field">
				<label for="qb_occasion"><?php esc_html_e( 'Occasion', 'quillbyte-core' ); ?></label>
				<select id="qb_occasion" name="qb_occasion">
					<option value=""><?php esc_html_e( 'Choose one', 'quillbyte-core' ); ?></option>
					<?php foreach ( quillbyte_core_occasion_terms() as $slug => $term ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $old['occasion'], $slug ); ?>><?php echo esc_html( $term[0] ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field field--full">
				<label for="qb_notes"><?php esc_html_e( 'Who is it for, and what are you thinking? (optional)', 'quillbyte-core' ); ?></label>
				<textarea id="qb_notes" name="qb_notes" rows="3" placeholder="<?php esc_attr_e( 'For example: a book for Dad’s 70th with stories from all five grandchildren.', 'quillbyte-core' ); ?>"><?php echo esc_textarea( $old['notes'] ); ?></textarea>
			</p>
		</div>
		<label class="consent"><input type="checkbox" name="qb_consent" value="1" required <?php checked( $old['consent'] ); ?>><span><?php esc_html_e( 'I agree to be contacted by email about this booking.', 'quillbyte-core' ); ?></span></label>
		<p><button class="button button--accent button--lg" type="submit"><?php esc_html_e( 'Request this time', 'quillbyte-core' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'quillbyte_booking', 'quillbyte_core_booking_shortcode' );

/* ---------------------------------------------------------------------------
 * Admin
 * ------------------------------------------------------------------------- */

/**
 * Meta box.
 */
function quillbyte_core_booking_metabox() {
	add_meta_box( 'qb_booking_details', __( 'Booking', 'quillbyte-core' ), 'quillbyte_core_booking_metabox_html', 'qb_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'quillbyte_core_booking_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post $post Post.
 */
function quillbyte_core_booking_metabox_html( $post ) {
	wp_nonce_field( 'qb_booking_admin', 'qb_booking_admin_nonce' );
	$status = get_post_meta( $post->ID, '_qb_status', true );
	echo quillbyte_core_booking_summary( $post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput
	$email = get_post_meta( $post->ID, '_qb_email', true );
	echo '<p><strong>' . esc_html__( 'Customer', 'quillbyte-core' ) . ':</strong> ' . esc_html( get_post_meta( $post->ID, '_qb_name', true ) ) . ', <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>, ' . esc_html( get_post_meta( $post->ID, '_qb_phone', true ) ) . '</p>';
	$notes = get_post_meta( $post->ID, '_qb_notes', true );
	if ( $notes ) {
		echo '<p><strong>' . esc_html__( 'Notes', 'quillbyte-core' ) . ':</strong><br>' . nl2br( esc_html( $notes ) ) . '</p>';
	}
	echo '<hr><p><label for="qb_status"><strong>' . esc_html__( 'Status', 'quillbyte-core' ) . '</strong></label><br><select id="qb_status" name="qb_status">';
	foreach ( quillbyte_core_booking_statuses() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $status, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="qb_link"><strong>' . esc_html__( 'Video call link', 'quillbyte-core' ) . '</strong></label><br><input type="url" class="widefat" id="qb_link" name="qb_link" value="' . esc_attr( get_post_meta( $post->ID, '_qb_link', true ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Changing the status to Confirmed or Cancelled emails the customer automatically. Add the video link before confirming.', 'quillbyte-core' ) . '</p>';
}

/**
 * Save admin changes and notify on status change.
 *
 * @param int $post_id Post ID.
 */
function quillbyte_core_booking_save( $post_id ) {
	if ( ! isset( $_POST['qb_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qb_booking_admin_nonce'] ) ), 'qb_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['qb_link'] ) ) {
		update_post_meta( $post_id, '_qb_link', esc_url_raw( wp_unslash( $_POST['qb_link'] ) ) );
	}
	$new = isset( $_POST['qb_status'] ) ? sanitize_key( wp_unslash( $_POST['qb_status'] ) ) : '';
	$old = get_post_meta( $post_id, '_qb_status', true );
	if ( $new && $new !== $old && isset( quillbyte_core_booking_statuses()[ $new ] ) ) {
		update_post_meta( $post_id, '_qb_status', $new );
		if ( in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
			quillbyte_core_booking_emails( $post_id, $new );
		}
	}
}
add_action( 'save_post_qb_booking', 'quillbyte_core_booking_save' );

/**
 * List columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function quillbyte_core_booking_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Booking', 'quillbyte-core' ),
		'qb_when'   => __( 'Session date', 'quillbyte-core' ),
		'qb_type'   => __( 'Session', 'quillbyte-core' ),
		'qb_place'  => __( 'Where', 'quillbyte-core' ),
		'qb_status' => __( 'Status', 'quillbyte-core' ),
		'date'      => __( 'Requested', 'quillbyte-core' ),
	);
}
add_filter( 'manage_qb_booking_posts_columns', 'quillbyte_core_booking_columns' );

/**
 * Render columns.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function quillbyte_core_booking_column( $col, $post_id ) {
	$types = quillbyte_core_booking_types();
	switch ( $col ) {
		case 'qb_when':
			echo esc_html( get_post_meta( $post_id, '_qb_date', true ) . ' ' . get_post_meta( $post_id, '_qb_slot', true ) );
			break;
		case 'qb_type':
			$t = get_post_meta( $post_id, '_qb_type', true );
			echo esc_html( isset( $types[ $t ] ) ? $types[ $t ][0] : $t );
			break;
		case 'qb_place':
			$p      = get_post_meta( $post_id, '_qb_place', true );
			$places = quillbyte_core_booking_places();
			echo esc_html( isset( $places[ $p ] ) ? $places[ $p ] : $p );
			break;
		case 'qb_status':
			$s      = get_post_meta( $post_id, '_qb_status', true );
			$labels = quillbyte_core_booking_statuses();
			$colors = array(
				'pending'   => '#b07d12',
				'confirmed' => '#2f8a6b',
				'cancelled' => '#b3261e',
			);
			printf( '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;background:%1$s">%2$s</span>', esc_attr( isset( $colors[ $s ] ) ? $colors[ $s ] : '#777' ), esc_html( isset( $labels[ $s ] ) ? $labels[ $s ] : $s ) );
			break;
	}
}
add_action( 'manage_qb_booking_posts_custom_column', 'quillbyte_core_booking_column', 10, 2 );

add_filter(
	'manage_edit-qb_booking_sortable_columns',
	function ( $cols ) {
		$cols['qb_when'] = 'qb_when';
		return $cols;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'qb_booking' === $q->get( 'post_type' ) && 'qb_when' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_qb_date' );
			$q->set( 'orderby', 'meta_value' );
		}
	}
);
