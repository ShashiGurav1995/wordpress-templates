<?php
/**
 * Build-along session booking: [benchwren_booking], slot availability, admin management, emails.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the booking post type (admin only).
 */
function benchwren_core_register_booking_cpt() {
	register_post_type(
		'bw_booking',
		array(
			'labels'          => array(
				'name'               => __( 'Build-along bookings', 'benchwren-core' ),
				'singular_name'      => __( 'Booking', 'benchwren-core' ),
				'menu_name'          => __( 'Build-alongs', 'benchwren-core' ),
				'all_items'          => __( 'All bookings', 'benchwren-core' ),
				'edit_item'          => __( 'Booking details', 'benchwren-core' ),
				'search_items'       => __( 'Search bookings', 'benchwren-core' ),
				'not_found'          => __( 'No bookings yet.', 'benchwren-core' ),
				'not_found_in_trash' => __( 'No bookings in the bin.', 'benchwren-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 56,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'benchwren_core_register_booking_cpt' );

/**
 * Session types: key => [label, price, capacity per slot, max seats per booking].
 *
 * @return array
 */
function benchwren_core_booking_types() {
	$studio = (float) get_theme_mod( 'benchwren_session_price', 35 );
	return apply_filters(
		'benchwren_booking_types',
		array(
			'online'  => array( __( 'Online build-along (free with your kit)', 'benchwren-core' ), 0, 20, 2 ),
			'studio'  => array( __( 'Studio bench night', 'benchwren-core' ), $studio, 8, 6 ),
			'private' => array( __( 'Private group workshop (6+ people)', 'benchwren-core' ), 0, 1, 30 ),
		)
	);
}

/**
 * Time slots.
 *
 * @return array value => label
 */
function benchwren_core_booking_slots() {
	return apply_filters(
		'benchwren_booking_slots',
		array(
			'10:30' => __( '10:30 – 13:00', 'benchwren-core' ),
			'14:00' => __( '14:00 – 16:30', 'benchwren-core' ),
			'18:30' => __( '18:30 – 21:00', 'benchwren-core' ),
		)
	);
}

/**
 * Open weekdays (0 = Sunday … 6 = Saturday).
 *
 * @return int[]
 */
function benchwren_core_booking_workdays() {
	return array_map( 'intval', (array) apply_filters( 'benchwren_booking_workdays', array( 2, 3, 4, 5, 6 ) ) );
}

/**
 * Booking statuses.
 *
 * @return array
 */
function benchwren_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'benchwren-core' ),
		'confirmed' => __( 'Confirmed', 'benchwren-core' ),
		'cancelled' => __( 'Cancelled', 'benchwren-core' ),
	);
}

/**
 * Seats already booked per slot for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type key.
 * @return array slot => seats
 */
function benchwren_core_seats_taken( $date, $type ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'bw_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_bw_date',
					'value' => $date,
				),
				array(
					'key'   => '_bw_type',
					'value' => $type,
				),
				array(
					'key'     => '_bw_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$slot           = get_post_meta( $id, '_bw_slot', true );
		$seats          = 'private' === $type ? 1 : max( 1, (int) get_post_meta( $id, '_bw_seats', true ) );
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
function benchwren_core_full_slots( $date, $type ) {
	$types = benchwren_core_booking_types();
	if ( ! isset( $types[ $type ] ) ) {
		return array();
	}
	$capacity = (int) $types[ $type ][2];
	$full     = array();
	foreach ( benchwren_core_seats_taken( $date, $type ) as $slot => $seats ) {
		if ( $seats >= $capacity ) {
			$full[] = (string) $slot;
		}
	}
	return $full;
}

/**
 * AJAX: taken slots.
 */
function benchwren_core_ajax_slots() {
	$date = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'online'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		wp_send_json_error();
	}
	wp_send_json_success( array( 'taken' => benchwren_core_full_slots( $date, $type ) ) );
}
add_action( 'wp_ajax_benchwren_slots', 'benchwren_core_ajax_slots' );
add_action( 'wp_ajax_nopriv_benchwren_slots', 'benchwren_core_ajax_slots' );

/**
 * Form state for the current request (errors + old input).
 *
 * @param array|null $set New state.
 * @return array
 */
function benchwren_core_booking_state( $set = null ) {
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
function benchwren_core_handle_booking() {
	if ( empty( $_POST['bw_booking_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bw_booking_nonce'] ) ), 'benchwren_booking' ) ) {
		benchwren_core_booking_state(
			array(
				'errors' => array( __( 'Your session expired. Please try again.', 'benchwren-core' ) ),
				'old'    => array(),
			)
		);
		return;
	}

	$types = benchwren_core_booking_types();
	$slots = benchwren_core_booking_slots();
	$in    = array(
		'name'    => isset( $_POST['bw_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_name'] ) ) : '',
		'email'   => isset( $_POST['bw_email'] ) ? sanitize_email( wp_unslash( $_POST['bw_email'] ) ) : '',
		'phone'   => isset( $_POST['bw_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_phone'] ) ) : '',
		'type'    => isset( $_POST['bw_type'] ) ? sanitize_key( wp_unslash( $_POST['bw_type'] ) ) : '',
		'date'    => isset( $_POST['bw_date'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_date'] ) ) : '',
		'slot'    => isset( $_POST['bw_slot'] ) ? sanitize_text_field( wp_unslash( $_POST['bw_slot'] ) ) : '',
		'seats'   => isset( $_POST['bw_seats'] ) ? absint( $_POST['bw_seats'] ) : 1,
		'kit'     => isset( $_POST['bw_kit'] ) ? absint( $_POST['bw_kit'] ) : 0,
		'notes'   => isset( $_POST['bw_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bw_notes'] ) ) : '',
		'consent' => ! empty( $_POST['bw_consent'] ),
	);
	$errors = array();

	if ( ! empty( $_POST['bw_website'] ) ) {
		$errors[] = __( 'Something went wrong. Please try again.', 'benchwren-core' );
	}
	if ( benchwren_core_rate_limited( 'booking', 6, 600 ) ) {
		$errors[] = __( 'Too many booking attempts. Please wait a few minutes and try again.', 'benchwren-core' );
	}
	if ( '' === $in['name'] ) {
		$errors[] = __( 'Please enter your name.', 'benchwren-core' );
	}
	if ( ! is_email( $in['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'benchwren-core' );
	}
	if ( ! isset( $types[ $in['type'] ] ) ) {
		$errors[] = __( 'Please choose a session type.', 'benchwren-core' );
	}
	if ( ! isset( $slots[ $in['slot'] ] ) ) {
		$errors[] = __( 'Please choose a time.', 'benchwren-core' );
	}

	$tz   = wp_timezone();
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $in['date'], $tz );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $in['date'] ) {
		$errors[] = __( 'Please choose a date.', 'benchwren-core' );
	} else {
		$today = new DateTimeImmutable( 'today', $tz );
		if ( $date <= $today ) {
			$errors[] = __( 'Please choose a date from tomorrow onwards.', 'benchwren-core' );
		} elseif ( $date > $today->modify( '+90 days' ) ) {
			$errors[] = __( 'We take bookings up to 90 days ahead.', 'benchwren-core' );
		} elseif ( ! in_array( (int) $date->format( 'w' ), benchwren_core_booking_workdays(), true ) ) {
			$errors[] = __( 'The studio is closed on that day. Please pick another date.', 'benchwren-core' );
		}
	}

	if ( isset( $types[ $in['type'] ] ) ) {
		$type = $types[ $in['type'] ];
		$min  = 'private' === $in['type'] ? 6 : 1;
		if ( $in['seats'] < $min || $in['seats'] > (int) $type[3] ) {
			/* translators: 1: minimum, 2: maximum */
			$errors[] = sprintf( __( 'Please choose between %1$d and %2$d people for this session.', 'benchwren-core' ), $min, (int) $type[3] );
		}
		if ( ! $errors ) {
			$taken = benchwren_core_seats_taken( $in['date'], $in['type'] );
			$used  = isset( $taken[ $in['slot'] ] ) ? $taken[ $in['slot'] ] : 0;
			$need  = 'private' === $in['type'] ? 1 : $in['seats'];
			if ( $used + $need > (int) $type[2] ) {
				$errors[] = __( 'Sorry, that time is now full. Please pick another time or date.', 'benchwren-core' );
			}
		}
	}

	if ( ! $in['consent'] ) {
		$errors[] = __( 'Please agree to be contacted about your booking.', 'benchwren-core' );
	}

	if ( $errors ) {
		benchwren_core_booking_state(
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
			'post_type'   => 'bw_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s · %s %s · %s', $in['name'], $in['date'], $in['slot'], $type_label ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		benchwren_core_booking_state(
			array(
				'errors' => array( __( 'We could not save your booking. Please try again or email us.', 'benchwren-core' ) ),
				'old'    => $in,
			)
		);
		return;
	}

	foreach ( array( 'name', 'email', 'phone', 'type', 'date', 'slot', 'seats', 'kit', 'notes' ) as $k ) {
		update_post_meta( $post_id, '_bw_' . $k, $in[ $k ] );
	}
	update_post_meta( $post_id, '_bw_status', 'pending' );

	benchwren_core_booking_emails( $post_id, 'received' );

	// The form posts back to its own page, so use the raw referer (wp_get_referer() returns false in that case).
	$redirect = wp_validate_redirect( (string) wp_get_raw_referer(), home_url( '/' ) );
	wp_safe_redirect( add_query_arg( 'booking', 'received', remove_query_arg( 'booking', $redirect ) ) . '#book' );
	exit;
}
add_action( 'template_redirect', 'benchwren_core_handle_booking' );

/**
 * Booking summary HTML for emails.
 *
 * @param int $post_id Booking ID.
 * @return string
 */
function benchwren_core_booking_summary( $post_id ) {
	$types = benchwren_core_booking_types();
	$slots = benchwren_core_booking_slots();
	$type  = get_post_meta( $post_id, '_bw_type', true );
	$slot  = get_post_meta( $post_id, '_bw_slot', true );
	$date  = get_post_meta( $post_id, '_bw_date', true );
	$kit   = (int) get_post_meta( $post_id, '_bw_kit', true );
	$rows  = array(
		__( 'Session', 'benchwren-core' ) => isset( $types[ $type ] ) ? $types[ $type ][0] : $type,
		__( 'Date', 'benchwren-core' )    => $date ? wp_date( get_option( 'date_format' ), strtotime( $date . ' 12:00:00' ) ) : '',
		__( 'Time', 'benchwren-core' )    => isset( $slots[ $slot ] ) ? $slots[ $slot ] : $slot,
		__( 'People', 'benchwren-core' )  => get_post_meta( $post_id, '_bw_seats', true ),
		__( 'Kit', 'benchwren-core' )     => $kit ? get_the_title( $kit ) : __( 'Not chosen yet', 'benchwren-core' ),
	);
	$link = get_post_meta( $post_id, '_bw_link', true );
	if ( $link ) {
		$rows[ __( 'Joining link', 'benchwren-core' ) ] = '<a href="' . esc_url( $link ) . '">' . esc_html( $link ) . '</a>';
	}
	$html = '<table cellpadding="8" cellspacing="0" style="width:100%;border:1px solid #e4dac8;border-collapse:collapse;margin:12px 0">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border-bottom:1px solid #e4dac8;width:35%">' . esc_html( $label ) . '</th><td style="border-bottom:1px solid #e4dac8">' . ( 0 === strpos( (string) $value, '<a ' ) ? $value : esc_html( (string) $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/**
 * Send booking emails.
 *
 * @param int    $post_id Booking ID.
 * @param string $event   received|confirmed|cancelled.
 */
function benchwren_core_booking_emails( $post_id, $event ) {
	$email   = get_post_meta( $post_id, '_bw_email', true );
	$name    = get_post_meta( $post_id, '_bw_name', true );
	$summary = benchwren_core_booking_summary( $post_id );
	$site    = get_bloginfo( 'name' );

	if ( 'received' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'benchwren-core' ), $name ) ) . '</p><p>' . esc_html__( 'Thanks for booking a build-along. We have your request and will confirm your seat within one working day.', 'benchwren-core' ) . '</p>' . $summary . '<p>' . esc_html__( 'Before the session: unbox your kit, check the parts bags against the booklet and set up a well-lit table.', 'benchwren-core' ) . '</p>';
		/* translators: %s: site name */
		benchwren_core_mail( $email, sprintf( __( 'We have your build-along request · %s', 'benchwren-core' ), $site ), __( 'Booking received', 'benchwren-core' ), $body );

		$admin = '<p>' . esc_html__( 'A new build-along booking is waiting for confirmation.', 'benchwren-core' ) . '</p>' . $summary
			. '<p>' . esc_html( $name ) . ' · ' . esc_html( $email ) . ' · ' . esc_html( get_post_meta( $post_id, '_bw_phone', true ) ) . '</p>'
			. '<p>' . nl2br( esc_html( get_post_meta( $post_id, '_bw_notes', true ) ) ) . '</p>'
			. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Open booking', 'benchwren-core' ) . '</a></p>';
		benchwren_core_mail( get_option( 'admin_email' ), __( 'New build-along booking', 'benchwren-core' ), __( 'New booking', 'benchwren-core' ), $admin );
		return;
	}

	if ( 'confirmed' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'benchwren-core' ), $name ) ) . '</p><p>' . esc_html__( 'Your seat is confirmed. See you at the bench!', 'benchwren-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		benchwren_core_mail( $email, sprintf( __( 'Your build-along is confirmed · %s', 'benchwren-core' ), $site ), __( 'Seat confirmed', 'benchwren-core' ), $body );
	} elseif ( 'cancelled' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'benchwren-core' ), $name ) ) . '</p><p>' . esc_html__( 'Your build-along booking has been cancelled. If you did not ask for this, or would like a new date, just reply to this email.', 'benchwren-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		benchwren_core_mail( $email, sprintf( __( 'Your build-along was cancelled · %s', 'benchwren-core' ), $site ), __( 'Booking cancelled', 'benchwren-core' ), $body );
	}
}

/**
 * [benchwren_booking] shortcode.
 *
 * @return string
 */
function benchwren_core_booking_shortcode() {
	$types  = benchwren_core_booking_types();
	$slots  = benchwren_core_booking_slots();
	$state  = benchwren_core_booking_state();
	$old    = wp_parse_args(
		$state['old'],
		array(
			'name'    => '',
			'email'   => '',
			'phone'   => '',
			'type'    => isset( $_GET['session'] ) ? sanitize_key( wp_unslash( $_GET['session'] ) ) : 'online', // phpcs:ignore WordPress.Security.NonceVerification
			'date'    => '',
			'slot'    => '',
			'seats'   => 1,
			'kit'     => isset( $_GET['kit'] ) ? absint( $_GET['kit'] ) : 0, // phpcs:ignore WordPress.Security.NonceVerification
			'notes'   => '',
			'consent' => false,
		)
	);
	$tz     = wp_timezone();
	$min    = ( new DateTimeImmutable( 'tomorrow', $tz ) )->format( 'Y-m-d' );
	$max    = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+90 days' )->format( 'Y-m-d' );
	$days   = array();
	$labels = array( __( 'Sun', 'benchwren-core' ), __( 'Mon', 'benchwren-core' ), __( 'Tue', 'benchwren-core' ), __( 'Wed', 'benchwren-core' ), __( 'Thu', 'benchwren-core' ), __( 'Fri', 'benchwren-core' ), __( 'Sat', 'benchwren-core' ) );
	foreach ( benchwren_core_booking_workdays() as $d ) {
		$days[] = $labels[ $d ];
	}
	$kits = benchwren_core_has_wc() ? wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 60,
			'orderby' => 'title',
			'order'   => 'ASC',
			'return'  => 'objects',
			'type'    => array( 'simple', 'variable' ),
		)
	) : array();

	ob_start();
	if ( isset( $_GET['booking'] ) && 'received' === $_GET['booking'] ) : // phpcs:ignore WordPress.Security.NonceVerification
		?>
		<div class="bw-alert bw-alert--ok" role="status"><?php esc_html_e( 'Thank you! Your booking request is in. We have emailed you a summary and will confirm your seat within one working day.', 'benchwren-core' ); ?></div>
		<?php
	endif;
	if ( $state['errors'] ) :
		?>
		<div class="bw-alert bw-alert--error" role="alert">
			<div><?php esc_html_e( 'Please check the form:', 'benchwren-core' ); ?>
				<ul><?php foreach ( $state['errors'] as $e ) : ?><li><?php echo esc_html( $e ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
		<?php
	endif;
	?>
	<form class="bw-form" method="post" action="#book" data-booking-form
		data-workdays="<?php echo esc_attr( implode( ',', benchwren_core_booking_workdays() ) ); ?>"
		data-closed-msg="<?php /* translators: %s: open days */ echo esc_attr( sprintf( __( 'Sessions run on %s. Please pick one of those days.', 'benchwren-core' ), implode( ', ', $days ) ) ); ?>">
		<?php wp_nonce_field( 'benchwren_booking', 'bw_booking_nonce' ); ?>
		<span class="hp-field" aria-hidden="true"><label>Website<input type="text" name="bw_website" tabindex="-1" autocomplete="off"></label></span>
		<div class="bw-form__grid">
			<p class="field field--full">
				<label for="bw_type"><?php esc_html_e( 'Session type', 'benchwren-core' ); ?></label>
				<select id="bw_type" name="bw_type" required>
					<?php foreach ( $types as $key => $t ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $old['type'], $key ); ?>>
							<?php echo esc_html( $t[0] . ( $t[1] > 0 ? ' · ' . benchwren_core_money( $t[1] ) . ' ' . __( 'per seat', 'benchwren-core' ) : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="bw_date"><?php esc_html_e( 'Date', 'benchwren-core' ); ?></label>
				<input id="bw_date" type="date" name="bw_date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $old['date'] ); ?>">
				<?php /* translators: %s: days */ ?>
				<small><?php echo esc_html( sprintf( __( 'Open %s', 'benchwren-core' ), implode( ', ', $days ) ) ); ?></small>
				<small class="form-note form-note--error" data-booking-note hidden></small>
			</p>
			<p class="field">
				<label for="bw_slot"><?php esc_html_e( 'Time', 'benchwren-core' ); ?></label>
				<select id="bw_slot" name="bw_slot" required>
					<option value=""><?php esc_html_e( 'Choose a time', 'benchwren-core' ); ?></option>
					<?php foreach ( $slots as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $old['slot'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="bw_name"><?php esc_html_e( 'Your name', 'benchwren-core' ); ?></label>
				<input id="bw_name" type="text" name="bw_name" required autocomplete="name" value="<?php echo esc_attr( $old['name'] ); ?>">
			</p>
			<p class="field">
				<label for="bw_email"><?php esc_html_e( 'Email', 'benchwren-core' ); ?></label>
				<input id="bw_email" type="email" name="bw_email" required autocomplete="email" value="<?php echo esc_attr( $old['email'] ); ?>">
			</p>
			<p class="field">
				<label for="bw_phone"><?php esc_html_e( 'Phone (optional)', 'benchwren-core' ); ?></label>
				<input id="bw_phone" type="tel" name="bw_phone" autocomplete="tel" value="<?php echo esc_attr( $old['phone'] ); ?>">
			</p>
			<p class="field">
				<label for="bw_seats"><?php esc_html_e( 'People', 'benchwren-core' ); ?></label>
				<input id="bw_seats" type="number" name="bw_seats" min="1" max="30" required value="<?php echo esc_attr( $old['seats'] ); ?>">
				<small><?php esc_html_e( 'Online: up to 2 · Studio: up to 6 · Private: 6 to 30', 'benchwren-core' ); ?></small>
			</p>
			<?php if ( $kits ) : ?>
				<p class="field field--full">
					<label for="bw_kit"><?php esc_html_e( 'Which kit are you building?', 'benchwren-core' ); ?></label>
					<select id="bw_kit" name="bw_kit">
						<option value="0"><?php esc_html_e( 'Not sure yet / help me choose', 'benchwren-core' ); ?></option>
						<?php foreach ( $kits as $kit ) : ?>
							<option value="<?php echo esc_attr( $kit->get_id() ); ?>" <?php selected( (int) $old['kit'], $kit->get_id() ); ?>><?php echo esc_html( $kit->get_name() ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			<?php endif; ?>
			<p class="field field--full">
				<label for="bw_notes"><?php esc_html_e( 'Anything we should know? (optional)', 'benchwren-core' ); ?></label>
				<textarea id="bw_notes" name="bw_notes" rows="3"><?php echo esc_textarea( $old['notes'] ); ?></textarea>
			</p>
		</div>
		<label class="consent"><input type="checkbox" name="bw_consent" value="1" required <?php checked( $old['consent'] ); ?>><span><?php esc_html_e( 'I agree to be contacted by email about this booking.', 'benchwren-core' ); ?></span></label>
		<p><button class="button button--accent button--lg" type="submit"><?php esc_html_e( 'Request my seat', 'benchwren-core' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'benchwren_booking', 'benchwren_core_booking_shortcode' );

/* ---------------------------------------------------------------------------
 * Admin
 * ------------------------------------------------------------------------- */

/**
 * Meta box.
 */
function benchwren_core_booking_metabox() {
	add_meta_box( 'bw_booking_details', __( 'Booking', 'benchwren-core' ), 'benchwren_core_booking_metabox_html', 'bw_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'benchwren_core_booking_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post $post Post.
 */
function benchwren_core_booking_metabox_html( $post ) {
	wp_nonce_field( 'bw_booking_admin', 'bw_booking_admin_nonce' );
	$status = get_post_meta( $post->ID, '_bw_status', true );
	echo benchwren_core_booking_summary( $post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><strong>' . esc_html__( 'Customer', 'benchwren-core' ) . ':</strong> ' . esc_html( get_post_meta( $post->ID, '_bw_name', true ) ) . ' · <a href="mailto:' . esc_attr( get_post_meta( $post->ID, '_bw_email', true ) ) . '">' . esc_html( get_post_meta( $post->ID, '_bw_email', true ) ) . '</a> · ' . esc_html( get_post_meta( $post->ID, '_bw_phone', true ) ) . '</p>';
	$notes = get_post_meta( $post->ID, '_bw_notes', true );
	if ( $notes ) {
		echo '<p><strong>' . esc_html__( 'Notes', 'benchwren-core' ) . ':</strong><br>' . nl2br( esc_html( $notes ) ) . '</p>';
	}
	echo '<hr><p><label for="bw_status"><strong>' . esc_html__( 'Status', 'benchwren-core' ) . '</strong></label><br><select id="bw_status" name="bw_status">';
	foreach ( benchwren_core_booking_statuses() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $status, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="bw_link"><strong>' . esc_html__( 'Video joining link (online sessions)', 'benchwren-core' ) . '</strong></label><br><input type="url" class="widefat" id="bw_link" name="bw_link" value="' . esc_attr( get_post_meta( $post->ID, '_bw_link', true ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Changing the status to Confirmed or Cancelled emails the customer automatically.', 'benchwren-core' ) . '</p>';
}

/**
 * Save admin changes and notify on status change.
 *
 * @param int $post_id Post ID.
 */
function benchwren_core_booking_save( $post_id ) {
	if ( ! isset( $_POST['bw_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bw_booking_admin_nonce'] ) ), 'bw_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['bw_link'] ) ) {
		update_post_meta( $post_id, '_bw_link', esc_url_raw( wp_unslash( $_POST['bw_link'] ) ) );
	}
	$new = isset( $_POST['bw_status'] ) ? sanitize_key( wp_unslash( $_POST['bw_status'] ) ) : '';
	$old = get_post_meta( $post_id, '_bw_status', true );
	if ( $new && $new !== $old && isset( benchwren_core_booking_statuses()[ $new ] ) ) {
		update_post_meta( $post_id, '_bw_status', $new );
		if ( in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
			benchwren_core_booking_emails( $post_id, $new );
		}
	}
}
add_action( 'save_post_bw_booking', 'benchwren_core_booking_save' );

/**
 * List columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function benchwren_core_booking_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Booking', 'benchwren-core' ),
		'bw_when'   => __( 'Session date', 'benchwren-core' ),
		'bw_type'   => __( 'Type', 'benchwren-core' ),
		'bw_seats'  => __( 'People', 'benchwren-core' ),
		'bw_status' => __( 'Status', 'benchwren-core' ),
		'date'      => __( 'Requested', 'benchwren-core' ),
	);
}
add_filter( 'manage_bw_booking_posts_columns', 'benchwren_core_booking_columns' );

/**
 * Render columns.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function benchwren_core_booking_column( $col, $post_id ) {
	$types = benchwren_core_booking_types();
	switch ( $col ) {
		case 'bw_when':
			echo esc_html( get_post_meta( $post_id, '_bw_date', true ) . ' ' . get_post_meta( $post_id, '_bw_slot', true ) );
			break;
		case 'bw_type':
			$t = get_post_meta( $post_id, '_bw_type', true );
			echo esc_html( isset( $types[ $t ] ) ? $types[ $t ][0] : $t );
			break;
		case 'bw_seats':
			echo esc_html( get_post_meta( $post_id, '_bw_seats', true ) );
			break;
		case 'bw_status':
			$s      = get_post_meta( $post_id, '_bw_status', true );
			$labels = benchwren_core_booking_statuses();
			$colors = array(
				'pending'   => '#c9a24a',
				'confirmed' => '#2f7a4f',
				'cancelled' => '#b3261e',
			);
			printf( '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;background:%1$s">%2$s</span>', esc_attr( isset( $colors[ $s ] ) ? $colors[ $s ] : '#777' ), esc_html( isset( $labels[ $s ] ) ? $labels[ $s ] : $s ) );
			break;
	}
}
add_action( 'manage_bw_booking_posts_custom_column', 'benchwren_core_booking_column', 10, 2 );

add_filter(
	'manage_edit-bw_booking_sortable_columns',
	function ( $cols ) {
		$cols['bw_when'] = 'bw_when';
		return $cols;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'bw_booking' === $q->get( 'post_type' ) && 'bw_when' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_bw_date' );
			$q->set( 'orderby', 'meta_value' );
		}
	}
);
