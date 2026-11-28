<?php
/**
 * Low-waste home consultation booking: [brimloop_booking], slot availability, admin management, emails.
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the booking post type (admin only).
 */
function brimloop_core_register_booking_cpt() {
	register_post_type(
		'bl_booking',
		array(
			'labels'          => array(
				'name'               => __( 'Consultation bookings', 'brimloop-core' ),
				'singular_name'      => __( 'Booking', 'brimloop-core' ),
				'menu_name'          => __( 'Consultations', 'brimloop-core' ),
				'all_items'          => __( 'All bookings', 'brimloop-core' ),
				'edit_item'          => __( 'Booking details', 'brimloop-core' ),
				'search_items'       => __( 'Search bookings', 'brimloop-core' ),
				'not_found'          => __( 'No bookings yet.', 'brimloop-core' ),
				'not_found_in_trash' => __( 'No bookings in the bin.', 'brimloop-core' ),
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
add_action( 'init', 'brimloop_core_register_booking_cpt' );

/**
 * Session types: key => [label, price, capacity per slot, max seats per booking].
 *
 * @return array
 */
function brimloop_core_booking_types() {
	$studio = (float) get_theme_mod( 'brimloop_session_price', 25 );
	return apply_filters(
		'brimloop_booking_types',
		array(
			'online'  => array( __( 'Free video refill-plan call (30 min)', 'brimloop-core' ), 0, 20, 2 ),
			'studio'  => array( __( 'Refill bar workshop: make your own cleaners', 'brimloop-core' ), $studio, 8, 6 ),
			'private' => array( __( 'Office, school or co-op refill setup (6+ people)', 'brimloop-core' ), 0, 1, 30 ),
		)
	);
}

/**
 * Time slots.
 *
 * @return array value => label
 */
function brimloop_core_booking_slots() {
	return apply_filters(
		'brimloop_booking_slots',
		array(
			'10:00' => __( '10:00 – 11:00', 'brimloop-core' ),
			'13:30' => __( '13:30 – 14:30', 'brimloop-core' ),
			'17:30' => __( '17:30 – 18:30', 'brimloop-core' ),
		)
	);
}

/**
 * Open weekdays (0 = Sunday … 6 = Saturday).
 *
 * @return int[]
 */
function brimloop_core_booking_workdays() {
	return array_map( 'intval', (array) apply_filters( 'brimloop_booking_workdays', array( 1, 2, 3, 4, 5, 6 ) ) );
}

/**
 * Booking statuses.
 *
 * @return array
 */
function brimloop_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'brimloop-core' ),
		'confirmed' => __( 'Confirmed', 'brimloop-core' ),
		'cancelled' => __( 'Cancelled', 'brimloop-core' ),
	);
}

/**
 * Seats already booked per slot for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type key.
 * @return array slot => seats
 */
function brimloop_core_seats_taken( $date, $type ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'bl_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_bl_date',
					'value' => $date,
				),
				array(
					'key'   => '_bl_type',
					'value' => $type,
				),
				array(
					'key'     => '_bl_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$slot           = get_post_meta( $id, '_bl_slot', true );
		$seats          = 'private' === $type ? 1 : max( 1, (int) get_post_meta( $id, '_bl_seats', true ) );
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
function brimloop_core_full_slots( $date, $type ) {
	$types = brimloop_core_booking_types();
	if ( ! isset( $types[ $type ] ) ) {
		return array();
	}
	$capacity = (int) $types[ $type ][2];
	$full     = array();
	foreach ( brimloop_core_seats_taken( $date, $type ) as $slot => $seats ) {
		if ( $seats >= $capacity ) {
			$full[] = (string) $slot;
		}
	}
	return $full;
}

/**
 * AJAX: taken slots.
 */
function brimloop_core_ajax_slots() {
	$date = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'online'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		wp_send_json_error();
	}
	wp_send_json_success( array( 'taken' => brimloop_core_full_slots( $date, $type ) ) );
}
add_action( 'wp_ajax_brimloop_slots', 'brimloop_core_ajax_slots' );
add_action( 'wp_ajax_nopriv_brimloop_slots', 'brimloop_core_ajax_slots' );

/**
 * Form state for the current request (errors + old input).
 *
 * @param array|null $set New state.
 * @return array
 */
function brimloop_core_booking_state( $set = null ) {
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
function brimloop_core_handle_booking() {
	if ( empty( $_POST['bl_booking_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bl_booking_nonce'] ) ), 'brimloop_booking' ) ) {
		brimloop_core_booking_state(
			array(
				'errors' => array( __( 'Your session expired. Please try again.', 'brimloop-core' ) ),
				'old'    => array(),
			)
		);
		return;
	}

	$types = brimloop_core_booking_types();
	$slots = brimloop_core_booking_slots();
	$in    = array(
		'name'    => isset( $_POST['bl_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bl_name'] ) ) : '',
		'email'   => isset( $_POST['bl_email'] ) ? sanitize_email( wp_unslash( $_POST['bl_email'] ) ) : '',
		'phone'   => isset( $_POST['bl_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['bl_phone'] ) ) : '',
		'type'    => isset( $_POST['bl_type'] ) ? sanitize_key( wp_unslash( $_POST['bl_type'] ) ) : '',
		'date'    => isset( $_POST['bl_date'] ) ? sanitize_text_field( wp_unslash( $_POST['bl_date'] ) ) : '',
		'slot'    => isset( $_POST['bl_slot'] ) ? sanitize_text_field( wp_unslash( $_POST['bl_slot'] ) ) : '',
		'seats'   => isset( $_POST['bl_seats'] ) ? absint( $_POST['bl_seats'] ) : 1,
		'product'     => isset( $_POST['bl_product'] ) ? absint( $_POST['bl_product'] ) : 0,
		'notes'   => isset( $_POST['bl_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bl_notes'] ) ) : '',
		'consent' => ! empty( $_POST['bl_consent'] ),
	);
	$errors = array();

	if ( ! empty( $_POST['bl_website'] ) ) {
		$errors[] = __( 'Something went wrong. Please try again.', 'brimloop-core' );
	}
	if ( brimloop_core_rate_limited( 'booking', 6, 600 ) ) {
		$errors[] = __( 'Too many booking attempts. Please wait a few minutes and try again.', 'brimloop-core' );
	}
	if ( '' === $in['name'] ) {
		$errors[] = __( 'Please enter your name.', 'brimloop-core' );
	}
	if ( ! is_email( $in['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'brimloop-core' );
	}
	if ( ! isset( $types[ $in['type'] ] ) ) {
		$errors[] = __( 'Please choose a session type.', 'brimloop-core' );
	}
	if ( ! isset( $slots[ $in['slot'] ] ) ) {
		$errors[] = __( 'Please choose a time.', 'brimloop-core' );
	}

	$tz   = wp_timezone();
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $in['date'], $tz );
	if ( ! $date || $date->format( 'Y-m-d' ) !== $in['date'] ) {
		$errors[] = __( 'Please choose a date.', 'brimloop-core' );
	} else {
		$today = new DateTimeImmutable( 'today', $tz );
		if ( $date <= $today ) {
			$errors[] = __( 'Please choose a date from tomorrow onwards.', 'brimloop-core' );
		} elseif ( $date > $today->modify( '+90 days' ) ) {
			$errors[] = __( 'We take bookings up to 90 days ahead.', 'brimloop-core' );
		} elseif ( ! in_array( (int) $date->format( 'w' ), brimloop_core_booking_workdays(), true ) ) {
			$errors[] = __( 'The refill bar is closed on that day. Please pick another date.', 'brimloop-core' );
		}
	}

	if ( isset( $types[ $in['type'] ] ) ) {
		$type = $types[ $in['type'] ];
		$min  = 'private' === $in['type'] ? 6 : 1;
		if ( $in['seats'] < $min || $in['seats'] > (int) $type[3] ) {
			/* translators: 1: minimum, 2: maximum */
			$errors[] = sprintf( __( 'Please choose between %1$d and %2$d people for this session.', 'brimloop-core' ), $min, (int) $type[3] );
		}
		if ( ! $errors ) {
			$taken = brimloop_core_seats_taken( $in['date'], $in['type'] );
			$used  = isset( $taken[ $in['slot'] ] ) ? $taken[ $in['slot'] ] : 0;
			$need  = 'private' === $in['type'] ? 1 : $in['seats'];
			if ( $used + $need > (int) $type[2] ) {
				$errors[] = __( 'Sorry, that time is now full. Please pick another time or date.', 'brimloop-core' );
			}
		}
	}

	if ( ! $in['consent'] ) {
		$errors[] = __( 'Please agree to be contacted about your booking.', 'brimloop-core' );
	}

	if ( $errors ) {
		brimloop_core_booking_state(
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
			'post_type'   => 'bl_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s · %s %s · %s', $in['name'], $in['date'], $in['slot'], $type_label ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		brimloop_core_booking_state(
			array(
				'errors' => array( __( 'We could not save your booking. Please try again or email us.', 'brimloop-core' ) ),
				'old'    => $in,
			)
		);
		return;
	}

	foreach ( array( 'name', 'email', 'phone', 'type', 'date', 'slot', 'seats', 'product', 'notes' ) as $k ) {
		update_post_meta( $post_id, '_bl_' . $k, $in[ $k ] );
	}
	update_post_meta( $post_id, '_bl_status', 'pending' );

	brimloop_core_booking_emails( $post_id, 'received' );

	// The form posts back to its own page, so use the raw referer (wp_get_referer() returns false in that case).
	$redirect = wp_validate_redirect( (string) wp_get_raw_referer(), home_url( '/' ) );
	wp_safe_redirect( add_query_arg( 'booking', 'received', remove_query_arg( 'booking', $redirect ) ) . '#book' );
	exit;
}
add_action( 'template_redirect', 'brimloop_core_handle_booking' );

/**
 * Booking summary HTML for emails.
 *
 * @param int $post_id Booking ID.
 * @return string
 */
function brimloop_core_booking_summary( $post_id ) {
	$types = brimloop_core_booking_types();
	$slots = brimloop_core_booking_slots();
	$type  = get_post_meta( $post_id, '_bl_type', true );
	$slot  = get_post_meta( $post_id, '_bl_slot', true );
	$date  = get_post_meta( $post_id, '_bl_date', true );
	$item   = (int) get_post_meta( $post_id, '_bl_product', true );
	$rows  = array(
		__( 'Session', 'brimloop-core' ) => isset( $types[ $type ] ) ? $types[ $type ][0] : $type,
		__( 'Date', 'brimloop-core' )    => $date ? wp_date( get_option( 'date_format' ), strtotime( $date . ' 12:00:00' ) ) : '',
		__( 'Time', 'brimloop-core' )    => isset( $slots[ $slot ] ) ? $slots[ $slot ] : $slot,
		__( 'People', 'brimloop-core' )  => get_post_meta( $post_id, '_bl_seats', true ),
		__( 'Product', 'brimloop-core' ) => $item ? get_the_title( $item ) : __( 'Whole-home plan', 'brimloop-core' ),
	);
	$link = get_post_meta( $post_id, '_bl_link', true );
	if ( $link ) {
		$rows[ __( 'Joining link', 'brimloop-core' ) ] = '<a href="' . esc_url( $link ) . '">' . esc_html( $link ) . '</a>';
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
function brimloop_core_booking_emails( $post_id, $event ) {
	$email   = get_post_meta( $post_id, '_bl_email', true );
	$name    = get_post_meta( $post_id, '_bl_name', true );
	$summary = brimloop_core_booking_summary( $post_id );
	$site    = get_bloginfo( 'name' );

	if ( 'received' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'brimloop-core' ), $name ) ) . '</p><p>' . esc_html__( 'Thanks for booking with Brimloop. We have your request and will confirm your time within one working day.', 'brimloop-core' ) . '</p>' . $summary . '<p>' . esc_html__( 'Before we talk: take a quick look under your sink and note the cleaners you use most. That is all the homework there is.', 'brimloop-core' ) . '</p>';
		/* translators: %s: site name */
		brimloop_core_mail( $email, sprintf( __( 'We have your consultation request · %s', 'brimloop-core' ), $site ), __( 'Booking received', 'brimloop-core' ), $body );

		$admin = '<p>' . esc_html__( 'A new consultation booking is waiting for confirmation.', 'brimloop-core' ) . '</p>' . $summary
			. '<p>' . esc_html( $name ) . ' · ' . esc_html( $email ) . ' · ' . esc_html( get_post_meta( $post_id, '_bl_phone', true ) ) . '</p>'
			. '<p>' . nl2br( esc_html( get_post_meta( $post_id, '_bl_notes', true ) ) ) . '</p>'
			. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Open booking', 'brimloop-core' ) . '</a></p>';
		brimloop_core_mail( get_option( 'admin_email' ), __( 'New consultation booking', 'brimloop-core' ), __( 'New booking', 'brimloop-core' ), $admin );
		return;
	}

	if ( 'confirmed' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'brimloop-core' ), $name ) ) . '</p><p>' . esc_html__( 'You are booked in. We are looking forward to it!', 'brimloop-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		brimloop_core_mail( $email, sprintf( __( 'Your consultation is confirmed · %s', 'brimloop-core' ), $site ), __( 'Booking confirmed', 'brimloop-core' ), $body );
	} elseif ( 'cancelled' === $event ) {
		/* translators: %s: name */
		$body = '<p>' . esc_html( sprintf( __( 'Hi %s,', 'brimloop-core' ), $name ) ) . '</p><p>' . esc_html__( 'Your consultation booking has been cancelled. If you did not ask for this, or would like a new date, just reply to this email.', 'brimloop-core' ) . '</p>' . $summary;
		/* translators: %s: site name */
		brimloop_core_mail( $email, sprintf( __( 'Your consultation was cancelled · %s', 'brimloop-core' ), $site ), __( 'Booking cancelled', 'brimloop-core' ), $body );
	}
}

/**
 * [brimloop_booking] shortcode.
 *
 * @return string
 */
function brimloop_core_booking_shortcode() {
	$types  = brimloop_core_booking_types();
	$slots  = brimloop_core_booking_slots();
	$state  = brimloop_core_booking_state();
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
			'product'     => isset( $_GET['product'] ) ? absint( $_GET['product'] ) : 0, // phpcs:ignore WordPress.Security.NonceVerification
			'notes'   => '',
			'consent' => false,
		)
	);
	$tz     = wp_timezone();
	$min    = ( new DateTimeImmutable( 'tomorrow', $tz ) )->format( 'Y-m-d' );
	$max    = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+90 days' )->format( 'Y-m-d' );
	$days   = array();
	$labels = array( __( 'Sun', 'brimloop-core' ), __( 'Mon', 'brimloop-core' ), __( 'Tue', 'brimloop-core' ), __( 'Wed', 'brimloop-core' ), __( 'Thu', 'brimloop-core' ), __( 'Fri', 'brimloop-core' ), __( 'Sat', 'brimloop-core' ) );
	foreach ( brimloop_core_booking_workdays() as $d ) {
		$days[] = $labels[ $d ];
	}
	$items = brimloop_core_has_wc() ? wc_get_products(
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
		<div class="bl-alert bl-alert--ok" role="status"><?php esc_html_e( 'Thank you! Your booking request is in. We have emailed you a summary and will confirm within one working day.', 'brimloop-core' ); ?></div>
		<?php
	endif;
	if ( $state['errors'] ) :
		?>
		<div class="bl-alert bl-alert--error" role="alert">
			<div><?php esc_html_e( 'Please check the form:', 'brimloop-core' ); ?>
				<ul><?php foreach ( $state['errors'] as $e ) : ?><li><?php echo esc_html( $e ); ?></li><?php endforeach; ?></ul>
			</div>
		</div>
		<?php
	endif;
	?>
	<form class="bl-form" method="post" action="#book" data-booking-form
		data-workdays="<?php echo esc_attr( implode( ',', brimloop_core_booking_workdays() ) ); ?>"
		data-closed-msg="<?php /* translators: %s: open days */ echo esc_attr( sprintf( __( 'Sessions run on %s. Please pick one of those days.', 'brimloop-core' ), implode( ', ', $days ) ) ); ?>">
		<?php wp_nonce_field( 'brimloop_booking', 'bl_booking_nonce' ); ?>
		<span class="hp-field" aria-hidden="true"><label>Website<input type="text" name="bl_website" tabindex="-1" autocomplete="off"></label></span>
		<div class="bl-form__grid">
			<p class="field field--full">
				<label for="bl_type"><?php esc_html_e( 'Session type', 'brimloop-core' ); ?></label>
				<select id="bl_type" name="bl_type" required>
					<?php foreach ( $types as $key => $t ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $old['type'], $key ); ?>>
							<?php echo esc_html( $t[0] . ( $t[1] > 0 ? ' · ' . brimloop_core_money( $t[1] ) . ' ' . __( 'per person', 'brimloop-core' ) : '' ) ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="bl_date"><?php esc_html_e( 'Date', 'brimloop-core' ); ?></label>
				<input id="bl_date" type="date" name="bl_date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $old['date'] ); ?>">
				<?php /* translators: %s: days */ ?>
				<small><?php echo esc_html( sprintf( __( 'Open %s', 'brimloop-core' ), implode( ', ', $days ) ) ); ?></small>
				<small class="form-note form-note--error" data-booking-note hidden></small>
			</p>
			<p class="field">
				<label for="bl_slot"><?php esc_html_e( 'Time', 'brimloop-core' ); ?></label>
				<select id="bl_slot" name="bl_slot" required>
					<option value=""><?php esc_html_e( 'Choose a time', 'brimloop-core' ); ?></option>
					<?php foreach ( $slots as $value => $label ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $old['slot'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p class="field">
				<label for="bl_name"><?php esc_html_e( 'Your name', 'brimloop-core' ); ?></label>
				<input id="bl_name" type="text" name="bl_name" required autocomplete="name" value="<?php echo esc_attr( $old['name'] ); ?>">
			</p>
			<p class="field">
				<label for="bl_email"><?php esc_html_e( 'Email', 'brimloop-core' ); ?></label>
				<input id="bl_email" type="email" name="bl_email" required autocomplete="email" value="<?php echo esc_attr( $old['email'] ); ?>">
			</p>
			<p class="field">
				<label for="bl_phone"><?php esc_html_e( 'Phone (optional)', 'brimloop-core' ); ?></label>
				<input id="bl_phone" type="tel" name="bl_phone" autocomplete="tel" value="<?php echo esc_attr( $old['phone'] ); ?>">
			</p>
			<p class="field">
				<label for="bl_seats"><?php esc_html_e( 'People', 'brimloop-core' ); ?></label>
				<input id="bl_seats" type="number" name="bl_seats" min="1" max="30" required value="<?php echo esc_attr( $old['seats'] ); ?>">
				<small><?php esc_html_e( 'Video call: up to 2 · Workshop: up to 6 · Setup: 6 to 30', 'brimloop-core' ); ?></small>
			</p>
			<?php if ( $items ) : ?>
				<p class="field field--full">
					<label for="bl_product"><?php esc_html_e( 'Which product are you curious about?', 'brimloop-core' ); ?></label>
					<select id="bl_product" name="bl_product">
						<option value="0"><?php esc_html_e( 'Not sure yet / help me plan a whole-home switch', 'brimloop-core' ); ?></option>
						<?php foreach ( $items as $item ) : ?>
							<option value="<?php echo esc_attr( $item->get_id() ); ?>" <?php selected( (int) $old['product'], $item->get_id() ); ?>><?php echo esc_html( $item->get_name() ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			<?php endif; ?>
			<p class="field field--full">
				<label for="bl_notes"><?php esc_html_e( 'Anything we should know? (optional)', 'brimloop-core' ); ?></label>
				<textarea id="bl_notes" name="bl_notes" rows="3"><?php echo esc_textarea( $old['notes'] ); ?></textarea>
			</p>
		</div>
		<label class="consent"><input type="checkbox" name="bl_consent" value="1" required <?php checked( $old['consent'] ); ?>><span><?php esc_html_e( 'I agree to be contacted by email about this booking.', 'brimloop-core' ); ?></span></label>
		<p><button class="button button--accent button--lg" type="submit"><?php esc_html_e( 'Request my time', 'brimloop-core' ); ?></button></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'brimloop_booking', 'brimloop_core_booking_shortcode' );

/* ---------------------------------------------------------------------------
 * Admin
 * ------------------------------------------------------------------------- */

/**
 * Meta box.
 */
function brimloop_core_booking_metabox() {
	add_meta_box( 'bl_booking_details', __( 'Booking', 'brimloop-core' ), 'brimloop_core_booking_metabox_html', 'bl_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'brimloop_core_booking_metabox' );

/**
 * Meta box HTML.
 *
 * @param WP_Post $post Post.
 */
function brimloop_core_booking_metabox_html( $post ) {
	wp_nonce_field( 'bl_booking_admin', 'bl_booking_admin_nonce' );
	$status = get_post_meta( $post->ID, '_bl_status', true );
	echo brimloop_core_booking_summary( $post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><strong>' . esc_html__( 'Customer', 'brimloop-core' ) . ':</strong> ' . esc_html( get_post_meta( $post->ID, '_bl_name', true ) ) . ' · <a href="mailto:' . esc_attr( get_post_meta( $post->ID, '_bl_email', true ) ) . '">' . esc_html( get_post_meta( $post->ID, '_bl_email', true ) ) . '</a> · ' . esc_html( get_post_meta( $post->ID, '_bl_phone', true ) ) . '</p>';
	$notes = get_post_meta( $post->ID, '_bl_notes', true );
	if ( $notes ) {
		echo '<p><strong>' . esc_html__( 'Notes', 'brimloop-core' ) . ':</strong><br>' . nl2br( esc_html( $notes ) ) . '</p>';
	}
	echo '<hr><p><label for="bl_status"><strong>' . esc_html__( 'Status', 'brimloop-core' ) . '</strong></label><br><select id="bl_status" name="bl_status">';
	foreach ( brimloop_core_booking_statuses() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $status, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="bl_link"><strong>' . esc_html__( 'Video call link (refill-plan calls)', 'brimloop-core' ) . '</strong></label><br><input type="url" class="widefat" id="bl_link" name="bl_link" value="' . esc_attr( get_post_meta( $post->ID, '_bl_link', true ) ) . '"></p>';
	echo '<p class="description">' . esc_html__( 'Changing the status to Confirmed or Cancelled emails the customer automatically.', 'brimloop-core' ) . '</p>';
}

/**
 * Save admin changes and notify on status change.
 *
 * @param int $post_id Post ID.
 */
function brimloop_core_booking_save( $post_id ) {
	if ( ! isset( $_POST['bl_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bl_booking_admin_nonce'] ) ), 'bl_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['bl_link'] ) ) {
		update_post_meta( $post_id, '_bl_link', esc_url_raw( wp_unslash( $_POST['bl_link'] ) ) );
	}
	$new = isset( $_POST['bl_status'] ) ? sanitize_key( wp_unslash( $_POST['bl_status'] ) ) : '';
	$old = get_post_meta( $post_id, '_bl_status', true );
	if ( $new && $new !== $old && isset( brimloop_core_booking_statuses()[ $new ] ) ) {
		update_post_meta( $post_id, '_bl_status', $new );
		if ( in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
			brimloop_core_booking_emails( $post_id, $new );
		}
	}
}
add_action( 'save_post_bl_booking', 'brimloop_core_booking_save' );

/**
 * List columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function brimloop_core_booking_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Booking', 'brimloop-core' ),
		'bl_when'   => __( 'Session date', 'brimloop-core' ),
		'bl_type'   => __( 'Type', 'brimloop-core' ),
		'bl_seats'  => __( 'People', 'brimloop-core' ),
		'bl_status' => __( 'Status', 'brimloop-core' ),
		'date'      => __( 'Requested', 'brimloop-core' ),
	);
}
add_filter( 'manage_bl_booking_posts_columns', 'brimloop_core_booking_columns' );

/**
 * Render columns.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function brimloop_core_booking_column( $col, $post_id ) {
	$types = brimloop_core_booking_types();
	switch ( $col ) {
		case 'bl_when':
			echo esc_html( get_post_meta( $post_id, '_bl_date', true ) . ' ' . get_post_meta( $post_id, '_bl_slot', true ) );
			break;
		case 'bl_type':
			$t = get_post_meta( $post_id, '_bl_type', true );
			echo esc_html( isset( $types[ $t ] ) ? $types[ $t ][0] : $t );
			break;
		case 'bl_seats':
			echo esc_html( get_post_meta( $post_id, '_bl_seats', true ) );
			break;
		case 'bl_status':
			$s      = get_post_meta( $post_id, '_bl_status', true );
			$labels = brimloop_core_booking_statuses();
			$colors = array(
				'pending'   => '#c9a24a',
				'confirmed' => '#2f7a4f',
				'cancelled' => '#b3261e',
			);
			printf( '<span style="display:inline-block;padding:2px 8px;border-radius:99px;color:#fff;background:%1$s">%2$s</span>', esc_attr( isset( $colors[ $s ] ) ? $colors[ $s ] : '#777' ), esc_html( isset( $labels[ $s ] ) ? $labels[ $s ] : $s ) );
			break;
	}
}
add_action( 'manage_bl_booking_posts_custom_column', 'brimloop_core_booking_column', 10, 2 );

add_filter(
	'manage_edit-bl_booking_sortable_columns',
	function ( $cols ) {
		$cols['bl_when'] = 'bl_when';
		return $cols;
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'bl_booking' === $q->get( 'post_type' ) && 'bl_when' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_bl_date' );
			$q->set( 'orderby', 'meta_value' );
		}
	}
);
