<?php
/**
 * Setup Bench booking: [fretkeep_booking] for restrings, full setups and free video gear consults,
 * with slot availability, admin management and emails.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the booking post type (admin only).
 */
function fretkeep_core_register_booking_cpt() {
	register_post_type(
		'fk_booking',
		array(
			'labels'          => array(
				'name'               => __( 'Setup Bench bookings', 'fretkeep-core' ),
				'singular_name'      => __( 'Booking', 'fretkeep-core' ),
				'menu_name'          => __( 'Setup Bench', 'fretkeep-core' ),
				'all_items'          => __( 'All bookings', 'fretkeep-core' ),
				'edit_item'          => __( 'Booking details', 'fretkeep-core' ),
				'search_items'       => __( 'Search bookings', 'fretkeep-core' ),
				'not_found'          => __( 'No bookings yet.', 'fretkeep-core' ),
				'not_found_in_trash' => __( 'No bookings in the bin.', 'fretkeep-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 56,
			'menu_icon'       => 'dashicons-hammer',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fretkeep_core_register_booking_cpt' );

/**
 * Service types: key => [label, price, instruments per slot, max instruments per booking].
 *
 * @return array
 */
function fretkeep_core_booking_types() {
	$restring = (float) get_theme_mod( 'fretkeep_restring_price', 20 );
	$setup    = (float) get_theme_mod( 'fretkeep_setup_price', 65 );
	return apply_filters(
		'fretkeep_booking_types',
		array(
			'consult'  => array( __( 'Free video gear consult (15 min)', 'fretkeep-core' ), 0, 1, 1 ),
			'restring' => array( __( 'Restring and clean while you wait (strings extra)', 'fretkeep-core' ), $restring, 3, 3 ),
			'setup'    => array( __( 'Full setup: action, intonation, neck relief and fret polish', 'fretkeep-core' ), $setup, 4, 3 ),
		)
	);
}

/**
 * Time slots.
 *
 * @return array value => label
 */
function fretkeep_core_booking_slots() {
	return apply_filters(
		'fretkeep_booking_slots',
		array(
			'11:00' => __( '11:00 – 12:00', 'fretkeep-core' ),
			'14:00' => __( '14:00 – 15:00', 'fretkeep-core' ),
			'17:30' => __( '17:30 – 18:30', 'fretkeep-core' ),
		)
	);
}

/**
 * Open weekdays (0 = Sunday … 6 = Saturday).
 *
 * @return int[]
 */
function fretkeep_core_booking_workdays() {
	return array_map( 'intval', (array) apply_filters( 'fretkeep_booking_workdays', array( 2, 3, 4, 5, 6 ) ) );
}

/**
 * Booking statuses.
 *
 * @return array
 */
function fretkeep_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'fretkeep-core' ),
		'confirmed' => __( 'Confirmed', 'fretkeep-core' ),
		'cancelled' => __( 'Cancelled', 'fretkeep-core' ),
	);
}

/**
 * Seats already booked per slot for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type key.
 * @return array slot => seats
 */
function fretkeep_core_seats_taken( $date, $type ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'fk_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_fk_date',
					'value' => $date,
				),
				array(
					'key'   => '_fk_type',
					'value' => $type,
				),
				array(
					'key'     => '_fk_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$slot           = get_post_meta( $id, '_fk_slot', true );
		$seats          = max( 1, (int) get_post_meta( $id, '_fk_seats', true ) );
		$taken[ $slot ] = ( isset( $taken[ $slot ] ) ? $taken[ $slot ] : 0 ) + $seats;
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
function fretkeep_core_full_slots( $date, $type ) {
	$types = fretkeep_core_booking_types();
	if ( ! isset( $types[ $type ] ) ) {
		return array();
	}
	$capacity = (int) $types[ $type ][2];
	$full     = array();
	foreach ( fretkeep_core_seats_taken( $date, $type ) as $slot => $seats ) {
		if ( $seats >= $capacity ) {
			$full[] = (string) $slot;
		}
	}
	return $full;
}

/**
 * AJAX: taken slots.
 */
function fretkeep_core_ajax_slots() {
	$date = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'consult'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		wp_send_json_error();
	}
	wp_send_json_success( array( 'taken' => fretkeep_core_full_slots( $date, $type ) ) );
}
add_action( 'wp_ajax_fretkeep_slots', 'fretkeep_core_ajax_slots' );
add_action( 'wp_ajax_nopriv_fretkeep_slots', 'fretkeep_core_ajax_slots' );

/**
 * Form state for the current request (errors + old input).
 *
 * @param array|null $set New state.
 * @return array
 */
function fretkeep_core_booking_state( $set = null ) {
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
function fretkeep_core_handle_booking() {
	if ( empty( $_POST['fk_booking_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fk_booking_nonce'] ) ), 'fretkeep_booking' ) ) {
		fretkeep_core_booking_state(
			array(
				'errors' => array( __( 'Your session expired. Please try again.', 'fretkeep-core' ) ),
				'old'    => array(),
			)
		);
		return;
	}

	$types = fretkeep_core_booking_types();
	$slots = fretkeep_core_booking_slots();
	$in    = array(
		'name'    => isset( $_POST['fk_name'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_name'] ) ) : '',
		'email'   => isset( $_POST['fk_email'] ) ? sanitize_email( wp_unslash( $_POST['fk_email'] ) ) : '',
		'phone'   => isset( $_POST['fk_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_phone'] ) ) : '',
		'type'    => isset( $_POST['fk_type'] ) ? sanitize_key( wp_unslash( $_POST['fk_type'] ) ) : '',
		'date'    => isset( $_POST['fk_date'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_date'] ) ) : '',
		'slot'    => isset( $_POST['fk_slot'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_slot'] ) ) : '',
		'seats'   => isset( $_POST['fk_seats'] ) ? absint( $_POST['fk_seats'] ) : 1,
		'instrument' => isset( $_POST['fk_instrument'] ) ? sanitize_title( wp_unslash( $_POST['fk_instrument'] ) ) : '',
		'model'   => isset( $_POST['fk_model'] ) ? sanitize_text_field( wp_unslash( $_POST['fk_model'] ) ) : '',
		'notes'   => isset( $_POST['fk_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fk_notes'] ) ) : '',
		'consent' => ! empty( $_POST['fk_consent'] ),
	);
	$errors = array();

	if ( ! empty( $_POST['fk_website'] ) ) {
		$errors[] = __( 'Something went wrong. Please try again.', 'fretkeep-core' );
	}
	if ( fretkeep_core_rate_limited( 'booking', 6, 600 ) ) {
		$errors[] = __( 'Too many booking attempts. Please wait a few minutes and try again.', 'fretkeep-core' );
	}
	if ( '' === $in['name'] ) {
		$errors[] = __( 'Please enter your name.', 'fretkeep-core' );
	}
	if ( ! is_email( $in['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'fretkeep-core' );
	}
	if ( ! isset( $types[ $in['type'] ] ) ) {
		$errors[] = __( 'Please choose a service.', 'fretkeep-core' );
	}
	if ( ! isset( $slots[ $in['slot'] ] ) ) {
		$errors[] = __( 'Please choose a time.', 'fretkeep-core' );
	}

	$tz   = wp_timezone();
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $in['date'], $tz );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $in['date'] ) {
		$errors[] = __( 'Please choose a date.', 'fretkeep-core' );
	} else {
		$today = new DateTimeImmutable( 'today', $tz );
		if ( $date <= $today ) {
			$errors[] = __( 'Please choose a date from tomorrow onwards.', 'fretkeep-core' );
		} elseif ( $date > $today->modify( '+90 days' ) ) {
			$errors[] = __( 'We take bookings up to 90 days ahead.', 'fretkeep-core' );
		} elseif ( ! in_array( (int) $date->format( 'w' ), fretkeep_core_booking_workdays(), true ) ) {
			$errors[] = __( 'The Setup Bench is closed on that day. Please pick another date.', 'fretkeep-core' );
		}
	}

	if ( isset( $types[ $in['type'] ] ) ) {
		$type = $types[ $in['type'] ];
		$min  = 1;
		if ( $in['seats'] < $min || $in['seats'] > (int) $type[3] ) {
			/* translators: 1: minimum, 2: maximum */
			$errors[] = sprintf( __( 'Please choose between %1$d and %2$d instruments for this service.', 'fretkeep-core' ), $min, (int) $type[3] );
		}
		if ( ! $errors ) {
			$taken = fretkeep_core_seats_taken( $in['date'], $in['type'] );
			$used  = isset( $taken[ $in['slot'] ] ) ? $taken[ $in['slot'] ] : 0;
			$need  = $in['seats'];
			if ( $used + $need > (int) $type[2] ) {
				$errors[] = __( 'Sorry, that time is now full. Please pick another time or date.', 'fretkeep-core' );
			}
		}
	}

	if ( '' !== $in['instrument'] && ! array_key_exists( $in['instrument'], fretkeep_core_instrument_terms() ) ) {
		$in['instrument'] = '';
	}
	if ( ! $in['consent'] ) {
		$errors[] = __( 'Please agree to be contacted about your booking.', 'fretkeep-core' );
	}

	if ( $errors ) {
		fretkeep_core_booking_state(
			array(
				'errors' => $errors,
				'old'    => $in,
			)
		);
		return;
	}

	$type_label = $types[ $in['type'] ][0];
	$post_id    = wp_insert_post(
		array(
			'post_type'   => 'fk_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s, %s %s, %s', $in['name'], $in['date'], $in['slot'], $type_label ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		fretkeep_core_booking_state(
			array(
				'errors' => array( __( 'We could not save your booking. Please try again or email us.', 'fretkeep-core' ) ),
				'old'    => $in,
			)
		);
		return;
	}

	foreach ( array( 'name', 'email', 'phone', 'type', 'date', 'slot', 'seats', 'instrument', 'model', 'notes' ) as $k ) {
		update_post_meta( $post_id, '_fk_' . $k, $in[ $k ] );
	}
	update_post_meta( $post_id, '_fk_status', 'pending' );

	fretkeep_core_booking_emails( $post_id, 'received' );

	// The form posts back to its own page, so use the raw referer (wp_get_referer() returns false in that case).
	$redirect = wp_validate_redirect( (string) wp_get_raw_referer(), home_url( '/' ) );
	wp_safe_redirect( add_query_arg( 'booking', 'received', remove_query_arg( 'booking', $redirect ) ) . '#book' );
	exit;
}
add_action( 'template_redirect', 'fretkeep_core_handle_booking' );

/**
 * Booking summary HTML for emails.
 *
 * @param int $post_id Booking ID.
 * @return string
 */
function fretkeep_core_booking_summary( $post_id ) {
	$types = fretkeep_core_booking_types();
	$slots = fretkeep_core_booking_slots();
	$type  = get_post_meta( $post_id, '_fk_type', true );
	$slot  = get_post_meta( $post_id, '_fk_slot', true );
	$date  = get_post_meta( $post_id, '_fk_date', true );
	$inst  = (string) get_post_meta( $post_id, '_fk_instrument', true );
	$terms = fretkeep_core_instrument_terms();
	$model = (string) get_post_meta( $post_id, '_fk_model', true );
	$rows  = array(
		__( 'Service', 'fretkeep-core' ) => isset( $types[ $type ] ) ? $types[ $type ][0] : $type,
		__( 'Date', 'fretkeep-core' )    => $date ? wp_date( get_option( 'date_format' ), strtotime( $date . ' 12:00:00' ) ) : '',
		__( 'Time', 'fretkeep-core' )    => isset( $slots[ $slot ] ) ? $slots[ $slot ] : $slot,
		__( 'Instruments', 'fretkeep-core' ) => get_post_meta( $post_id, '_fk_seats', true ),
		__( 'Instrument', 'fretkeep-core' )  => trim( ( isset( $terms[ $inst ] ) ? $terms[ $inst ][0] : __( 'Not given', 'fretkeep-core' ) ) . ( $model ? ', ' . $model : '' ) ),
	);
	$link = get_post_meta( $post_id, '_fk_link', true );
	if ( $link ) {
		$rows[ __( 'Joining link', 'fretkeep-core' ) ] = '<a href="' . esc_url( $link ) . '">' . esc_html( $link ) . '</a>';
	}
	$html = '<table cellpadding="8" cellspacing="0" style="width:100%;border:1px solid #d5ddd6;border-collapse:collapse;margin:12px 0">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border-bottom:1px solid #d5ddd6;width:35%">' . esc_html( $label ) . '</th><td style="border-bottom:1px solid #d5ddd6">' . ( 0 === strpos( (string) $value, '<a ' ) ? $value : esc_html( (string) $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/**
 * Send booking emails.
 *
 * @param int    $post_id Booking ID.
 * @param string $event   received|confirmed|cancelled.
 */
function fretkeep_core_booking_emails( $post_id, $event ) {
	$email   = get_post_meta( $post_id, '_fk_email', true );
	$name    = get_post_meta( $post_id, '_fk_name', true );
	$summary = fretkeep_core_booking_summary( $post_id );
	$site    = get_bloginfo( 'name' );

	if ( 'received' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'fretkeep-core' ), $name ) ) . '</p><p>' . esc_html__( 'Thanks for booking the Fretkeep Setup Bench. We have your request and will confirm your time within one working day.', 'fretkeep-core' ) . '</p>' . $summary . '<p>' . esc_html__( 'Before you come: note the string gauge you use now and anything that bugs you (buzzing, high action, tuning drift). For a video consult, have the instrument within reach.', 'fretkeep-core' ) . '</p>';
		/* translators: %s: site name */
		fretkeep_core_mail( $email, sprintf( __( 'We have your Setup Bench request, %s', 'fretkeep-core' ), $site ), __( 'Booking received', 'fretkeep-core' ), $body );

		$admin = '<p>' . esc_html__( 'A new Setup Bench booking is waiting for confirmation.', 'fretkeep-core' ) . '</p>' . $summary
			. '<p>' . esc_html( $name ) . ', ' . esc_html( $email ) . ', ' . esc_html( get_post_meta( $post_id, '_fk_phone', true ) ) . '</p>'
			. '<p>' . nl2br( esc_html( get_post_meta( $post_id, '_fk_notes', true ) ) ) . '</p>'
			. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Open booking', 'fretkeep-core' ) . '</a></p>';
		fretkeep_core_mail( get_option( 'admin_email' ), __( 'New Setup Bench booking', 'fretkeep-core' ), __( 'New booking', 'fretkeep-core' ), $admin );
		return;
	}

	if ( 'confirmed' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'fretkeep-core' ), $name ) ) . '</p><p>' . esc_html__( 'You are booked in. Bring the instrument in its case or bag, and we will take it from there.', 'fretkeep-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		fretkeep_core_mail( $email, sprintf( __( 'Your Setup Bench booking is confirmed, %s', 'fretkeep-core' ), $site ), __( 'Booking confirmed', 'fretkeep-core' ), $body );
	} elseif ( 'cancelled' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'fretkeep-core' ), $name ) ) . '</p><p>' . esc_html__( 'Your Setup Bench booking has been cancelled. If you did not ask for this, or would like a new date, just reply to this email.', 'fretkeep-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		fretkeep_core_mail( $email, sprintf( __( 'Your Setup Bench booking was cancelled, %s', 'fretkeep-core' ), $site ), __( 'Booking cancelled', 'fretkeep-core' ), $body );
	}
}

/**
 * [fretkeep_booking] shortcode.
 *
 * @return string
 */
function fretkeep_core_booking_shortcode() {
	$types  = fretkeep_core_booking_types();
	$slots  = fretkeep_core_booking_slots();
	$state  = fretkeep_core_booking_state();
	$old    = wp_parse_args(
		$state['old'],
		array(
			'name'    => '',
			'email'   => '',
			'phone'   => '',
			'type'    => isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : 'consult', // phpcs:ignore WordPress.Security.NonceVerification
			'date'    => '',
			'slot'    => '',
			'seats'   => 1,
			'instrument' => isset( $_GET['instrument'] ) ? sanitize_title( wp_unslash( $_GET['instrument'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
			'model'   => '',
			'notes'   => '',
			'consent' => false,
		)
	);
	$tz     = wp_timezone();
	$min    = ( new DateTimeImmutable( 'tomorrow', $tz ) )->format( 'Y-m-d' );
	$max    = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+90 days' )->format( 'Y-m-d' );
	$days   = array();
	$labels = array( __( 'Sun', 'fretkeep-core' ), __( 'Mon', 'fretkeep-core' ), __( 'Tue', 'fretkeep-core' ), __( 'Wed', 'fretkeep-core' ), __( 'Thu', 'fretkeep-core' ), __( 'Fri', 'fretkeep-core' ), __( 'Sat', 'fretkeep-core' ) );
	foreach ( fretkeep_core_booking_workdays() as $d ) {
		$days[] = $labels[ $d ];
	}
	$instruments = fretkeep_core_instrument_terms();

	ob_start();
	if ( isset( $_GET['booking'] ) && 'received' === $_GET['booking'] ) : // phpcs:ignore WordPress.Security.NonceVerification
		?>
		<div class="fk-alert fk-alert--ok" role="status"><?php esc_html_e( 'Thanks, your booking request is in. We have emailed you a summary and will confirm within one working day.', 'fretkeep-core' ); ?></div>
		<?php
	endif;
	if ( $state['errors'] ) :
		?>
		<div class="fk-alert fk-alert--error" role="alert">
			<div><?php esc_html_e( 'Please check the form:', 'fretkeep-core' ); ?>
				<ul><?php foreach ( $state['errors'] as $e ) : ?><li><?php echo esc_html( $e ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
		<?php
	endif;
	?>
	<form class="fk-form" method="post" action="#book" data-booking-form
		data-workdays="<?php echo esc_attr( implode( ',', fretkeep_core_booking_workdays() ) ); ?>"
		data-closed-msg="<?php /* translators: %s: open days */ echo esc_attr( sprintf( __( 'The bench is open on %s. Please pick one of those days.', 'fretkeep-core' ), implode( ', ', $days ) ) ); ?>">
		<?php wp_nonce_field( 'fretkeep_booking', 'fk_booking_nonce' ); ?>
		<span class="hp-field" aria-hidden="true"><label>Website<input type="text" name="fk_website" tabindex="-1" autocomplete="off"></label></span>
		<div class="fk-form__grid">
			<p class="field field--full">
				<label for="fk_type"><?php esc_html_e( 'Service', 'fretkeep-core' ); ?></label>
				<select id="fk_type" name="fk_type" required>
					<?php foreach ( $types as $key => $t ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $old['type'], $key ); ?>>
							<?php echo esc_html( $t[0] . ( $t[1] > 0 ? ', ' . fretkeep_core_money( $t[1] ) . ' ' . __( 'per instrument', 'fretkeep-core' ) : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="fk_date"><?php esc_html_e( 'Date', 'fretkeep-core' ); ?></label>
				<input id="fk_date" type="date" name="fk_date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $old['date'] ); ?>">
				<?php /* translators: %s: days */ ?>
				<small><?php echo esc_html( sprintf( __( 'Open %s', 'fretkeep-core' ), implode( ', ', $days ) ) ); ?></small>
				<small class="form-note form-note--error" data-booking-note hidden></small>
			</p>
			<p class="field">
				<label for="fk_slot"><?php esc_html_e( 'Time', 'fretkeep-core' ); ?></label>
				<select id="fk_slot" name="fk_slot" required>
					<option value=""><?php esc_html_e( 'Choose a time', 'fretkeep-core' ); ?></option>
					<?php foreach ( $slots as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $old['slot'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="fk_name"><?php esc_html_e( 'Your name', 'fretkeep-core' ); ?></label>
				<input id="fk_name" type="text" name="fk_name" required autocomplete="name" value="<?php echo esc_attr( $old['name'] ); ?>">
			</p>
			<p class="field">
				<label for="fk_email"><?php esc_html_e( 'Email', 'fretkeep-core' ); ?></label>
				<input id="fk_email" type="email" name="fk_email" required autocomplete="email" value="<?php echo esc_attr( $old['email'] ); ?>">
			</p>
			<p class="field">
				<label for="fk_phone"><?php esc_html_e( 'Phone (optional)', 'fretkeep-core' ); ?></label>
				<input id="fk_phone" type="tel" name="fk_phone" autocomplete="tel" value="<?php echo esc_attr( $old['phone'] ); ?>">
			</p>
			<p class="field">
				<label for="fk_seats"><?php esc_html_e( 'How many instruments?', 'fretkeep-core' ); ?></label>
				<input id="fk_seats" type="number" name="fk_seats" min="1" max="3" required value="<?php echo esc_attr( $old['seats'] ); ?>">
				<small><?php esc_html_e( 'Up to 3 per booking. Video consults cover one instrument.', 'fretkeep-core' ); ?></small>
			</p>
			<p class="field">
				<label for="fk_instrument"><?php esc_html_e( 'Instrument', 'fretkeep-core' ); ?></label>
				<select id="fk_instrument" name="fk_instrument">
					<option value=""><?php esc_html_e( 'Choose one', 'fretkeep-core' ); ?></option>
					<?php foreach ( $instruments as $slug => $term ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $old['instrument'], $slug ); ?>><?php echo esc_html( $term[0] ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="fk_model"><?php esc_html_e( 'Make and model (optional)', 'fretkeep-core' ); ?></label>
				<input id="fk_model" type="text" name="fk_model" maxlength="80" value="<?php echo esc_attr( $old['model'] ); ?>" placeholder="<?php esc_attr_e( 'For example, 2019 offset with a tremolo', 'fretkeep-core' ); ?>">
			</p>
			<p class="field field--full">
				<label for="fk_notes"><?php esc_html_e( 'What would you like us to look at? (optional)', 'fretkeep-core' ); ?></label>
				<textarea id="fk_notes" name="fk_notes" rows="3"><?php echo esc_textarea( $old['notes'] ); ?></textarea>
			</p>
		</div>
		<label class="consent"><input type="checkbox" name="fk_consent" value="1" required <?php checked( $old['consent'] ); ?>><span><?php esc_html_e( 'I agree to be contacted by email about this booking.', 'fretkeep-core' ); ?></span></label>
		<p><button class="button button--accent button--lg" type="submit"><?php esc_html_e( 'Request this time', 'fretkeep-core' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fretkeep_booking', 'fretkeep_core_booking_shortcode' );

/* ---------------------------------------------------------------------------
 * Admin
 * ------------------------------------------------------------------------- */

/**
 * Meta box.
 */
function fretkeep_core_booking_metabox() {
	add_meta_box( 'fk_booking_details', __( 'Booking', 'fretkeep-core' ), 'fretkeep_core_booking_metabox_html', 'fk_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fretkeep_core_booking_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post $post Post.
 */
function fretkeep_core_booking_metabox_html( $post ) {
	wp_nonce_field( 'fk_booking_admin', 'fk_booking_admin_nonce' );
	$status = get_post_meta( $post->ID, '_fk_status', true );
	echo fretkeep_core_booking_summary( $post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><strong>' . esc_html__( 'Customer', 'fretkeep-core' ) . ':</strong> ' . esc_html( get_post_meta( $post->ID, '_fk_name', true ) ) . ', <a href="mailto:' . esc_attr( get_post_meta( $post->ID, '_fk_email', true ) ) . '">' . esc_html( get_post_meta( $post->ID, '_fk_email', true ) ) . '</a>, ' . esc_html( get_post_meta( $post->ID, '_fk_phone', true ) ) . '</p>';
	$notes = get_post_meta( $post->ID, '_fk_notes', true );
	if ( $notes ) {
		echo '<p><strong>' . esc_html__( 'Notes', 'fretkeep-core' ) . ':</strong><br>' . nl2br( esc_html( $notes ) ) . '</p>';
	}
	echo '<hr><p><label for="fk_status"><strong>' . esc_html__( 'Status', 'fretkeep-core' ) . '</strong></label><br><select id="fk_status" name="fk_status">';
	foreach ( fretkeep_core_booking_statuses() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $status, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="fk_link"><strong>' . esc_html__( 'Video call link (gear consults)', 'fretkeep-core' ) . '</strong></label><br><input type="url" class="widefat" id="fk_link" name="fk_link" value="' . esc_attr( get_post_meta( $post->ID, '_fk_link', true ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Changing the status to Confirmed or Cancelled emails the customer automatically.', 'fretkeep-core' ) . '</p>';
}

/**
 * Save admin changes and notify on status change.
 *
 * @param int $post_id Post ID.
 */
function fretkeep_core_booking_save( $post_id ) {
	if ( ! isset( $_POST['fk_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fk_booking_admin_nonce'] ) ), 'fk_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['fk_link'] ) ) {
		update_post_meta( $post_id, '_fk_link', esc_url_raw( wp_unslash( $_POST['fk_link'] ) ) );
	}
	$new = isset( $_POST['fk_status'] ) ? sanitize_key( wp_unslash( $_POST['fk_status'] ) ) : '';
	$old = get_post_meta( $post_id, '_fk_status', true );
	if ( $new && $new !== $old && isset( fretkeep_core_booking_statuses()[ $new ] ) ) {
		update_post_meta( $post_id, '_fk_status', $new );
		if ( in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
			fretkeep_core_booking_emails( $post_id, $new );
		}
	}
}
add_action( 'save_post_cl_booking', 'fretkeep_core_booking_save' );

/**
 * List columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function fretkeep_core_booking_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Booking', 'fretkeep-core' ),
		'fk_when'   => __( 'Bench date', 'fretkeep-core' ),
		'fk_type'   => __( 'Service', 'fretkeep-core' ),
		'fk_seats'  => __( 'Instruments', 'fretkeep-core' ),
		'fk_status' => __( 'Status', 'fretkeep-core' ),
		'date'      => __( 'Requested', 'fretkeep-core' ),
	);
}
add_filter( 'manage_cl_booking_posts_columns', 'fretkeep_core_booking_columns' );

/**
 * Render columns.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function fretkeep_core_booking_column( $col, $post_id ) {
	$types = fretkeep_core_booking_types();
	switch ( $col ) {
		case 'fk_when':
			echo esc_html( get_post_meta( $post_id, '_fk_date', true ) . ' ' . get_post_meta( $post_id, '_fk_slot', true ) );
			break;
		case 'fk_type':
			$t = get_post_meta( $post_id, '_fk_type', true );
			echo esc_html( isset( $types[ $t ] ) ? $types[ $t ][0] : $t );
			break;
		case 'fk_seats':
			echo esc_html( get_post_meta( $post_id, '_fk_seats', true ) );
			break;
		case 'fk_status':
			$s      = get_post_meta( $post_id, '_fk_status', true );
			$labels = fretkeep_core_booking_statuses();
			$colors = array(
				'pending'   => '#c9a24a',
				'confirmed' => '#2f7a4f',
				'cancelled' => '#b3261e',
			);
			printf( '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;background:%1$s">%2$s</span>', esc_attr( isset( $colors[ $s ] ) ? $colors[ $s ] : '#777' ), esc_html( isset( $labels[ $s ] ) ? $labels[ $s ] : $s ) );
			break;
	}
}
add_action( 'manage_cl_booking_posts_custom_column', 'fretkeep_core_booking_column', 10, 2 );

add_filter(
	'manage_edit-fk_booking_sortable_columns',
	function ( $cols ) {
		$cols['fk_when'] = 'fk_when';
		return $cols;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'fk_booking' === $q->get( 'post_type' ) && 'fk_when' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_fk_date' );
			$q->set( 'orderby', 'meta_value' );
		}
	}
);
