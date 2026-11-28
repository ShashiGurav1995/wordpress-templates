<?php
/**
 * Fit-session bookings: private post type, front-end form, availability, emails, admin.
 *
 * Shortcode: [plumbline_booking]
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register booking post type (admin-only).
 */
function plumbline_core_register_booking_type() {
	register_post_type(
		'pl_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Fit sessions', 'plumbline-core' ),
				'singular_name' => __( 'Fit session', 'plumbline-core' ),
				'menu_name'     => __( 'Fit sessions', 'plumbline-core' ),
				'edit_item'     => __( 'Fit session', 'plumbline-core' ),
				'all_items'     => __( 'All bookings', 'plumbline-core' ),
				'search_items'  => __( 'Search bookings', 'plumbline-core' ),
				'not_found'     => __( 'No bookings yet.', 'plumbline-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-calendar-alt',
			'menu_position'   => 56,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'plumbline_core_register_booking_type' );

/**
 * Booking statuses.
 *
 * @return array
 */
function plumbline_core_booking_statuses() {
	return array(
		'requested' => __( 'Requested', 'plumbline-core' ),
		'confirmed' => __( 'Confirmed', 'plumbline-core' ),
		'completed' => __( 'Completed', 'plumbline-core' ),
		'cancelled' => __( 'Cancelled', 'plumbline-core' ),
	);
}

/**
 * Session types.
 *
 * @return array
 */
function plumbline_core_session_types() {
	return array(
		'free'    => __( 'Free 20-min fit session (video)', 'plumbline-core' ),
		'indepth' => __( '45-min in-depth setup review (video)', 'plumbline-core' ),
	);
}

/**
 * Bookable time slots (H:i, store time zone).
 *
 * @return array
 */
function plumbline_core_booking_slots() {
	$slots = array( '09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30' );
	return apply_filters( 'plumbline_booking_slots', $slots );
}

/**
 * ISO weekdays that take bookings (1 = Monday … 7 = Sunday; JS uses 0 = Sunday).
 *
 * @return array
 */
function plumbline_core_booking_workdays() {
	return apply_filters( 'plumbline_booking_workdays', array( 1, 2, 3, 4, 5 ) );
}

/**
 * Taken slots for the next N days.
 *
 * @param int $days Days ahead.
 * @return array date => [slots]
 */
function plumbline_core_taken_slots( $days = 60 ) {
	$today = wp_date( 'Y-m-d' );
	$until = wp_date( 'Y-m-d', time() + $days * DAY_IN_SECONDS );
	$q     = new WP_Query(
		array(
			'post_type'      => 'pl_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'AND',
				array(
					'key'     => '_pl_date',
					'value'   => array( $today, $until ),
					'compare' => 'BETWEEN',
					'type'    => 'DATE',
				),
				array(
					'key'     => '_pl_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $q->posts as $id ) {
		$taken[ get_post_meta( $id, '_pl_date', true ) ][] = get_post_meta( $id, '_pl_slot', true );
	}
	return $taken;
}

/**
 * Focus options for the form.
 *
 * @return array
 */
function plumbline_core_focus_options() {
	$opts  = array();
	$terms = taxonomy_exists( 'body_focus' ) ? get_terms(
		array(
			'taxonomy'   => 'body_focus',
			'hide_empty' => false,
		)
	) : array();
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$opts[ $t->slug ] = $t->name;
		}
	}
	if ( ! $opts ) {
		$opts = array(
			'neck-shoulders'   => __( 'Neck & shoulders', 'plumbline-core' ),
			'lower-back'       => __( 'Lower back', 'plumbline-core' ),
			'wrists-hands'     => __( 'Wrists & hands', 'plumbline-core' ),
			'legs-circulation' => __( 'Legs & circulation', 'plumbline-core' ),
			'eyes-focus'       => __( 'Eyes & focus', 'plumbline-core' ),
		);
	}
	$opts['general'] = __( 'General setup check', 'plumbline-core' );
	return $opts;
}

/**
 * Booking form shortcode.
 *
 * @return string
 */
function plumbline_core_booking_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$status = isset( $_GET['booking'] ) ? sanitize_key( $_GET['booking'] ) : '';
	$token  = isset( $_GET['bf'] ) ? sanitize_key( $_GET['bf'] ) : '';
	// phpcs:enable
	$state  = $token ? get_transient( 'pl_booking_form_' . $token ) : false;
	$old    = ( $state && isset( $state['values'] ) ) ? $state['values'] : array();
	$errors = ( $state && isset( $state['errors'] ) ) ? $state['errors'] : array();
	if ( 'expired' === $status ) {
		$errors[] = __( 'Your form session expired. Please try again.', 'plumbline-core' );
	}
	$val    = function ( $k, $d = '' ) use ( $old ) {
		return isset( $old[ $k ] ) ? $old[ $k ] : $d;
	};

	ob_start();

	if ( 'ok' === $status && $state && ! empty( $state['done'] ) ) {
		$done = $state['done'];
		?>
		<div class="notice-inline" role="status">
			<?php
			/* translators: 1: date, 2: time */
			printf( esc_html__( 'You are booked for %1$s at %2$s. A confirmation email with your video link is on its way.', 'plumbline-core' ), esc_html( $done['date_label'] ), esc_html( $done['slot'] ) );
			?>
		</div>
		<p><a class="button button--ghost" href="<?php echo esc_url( $done['gcal'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Add to Google Calendar', 'plumbline-core' ); ?></a></p>
		<?php
		return ob_get_clean();
	}

	if ( $errors ) {
		echo '<div class="notice-inline notice-inline--error" role="alert"><ul style="margin:0;padding-left:18px">';
		foreach ( $errors as $e ) {
			echo '<li>' . esc_html( $e ) . '</li>';
		}
		echo '</ul></div>';
	}

	$tz       = wp_timezone();
	$min_date = ( new DateTimeImmutable( 'tomorrow', $tz ) )->format( 'Y-m-d' );
	$max_date = ( new DateTimeImmutable( '+45 days', $tz ) )->format( 'Y-m-d' );
	$js_days  = array_map(
		function ( $d ) {
			return 7 === (int) $d ? 0 : (int) $d;
		},
		plumbline_core_booking_workdays()
	);
	?>
	<form class="booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-booking-form data-taken="<?php echo esc_attr( wp_json_encode( plumbline_core_taken_slots() ) ); ?>" data-workdays="<?php echo esc_attr( implode( ',', $js_days ) ); ?>">
		<input type="hidden" name="action" value="plumbline_booking">
		<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'plumbline_booking', 'plumbline_booking_nonce' ); ?>
		<input type="text" name="company" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

		<div class="field">
			<label for="pl-session"><?php esc_html_e( 'Session', 'plumbline-core' ); ?></label>
			<select id="pl-session" name="session_type">
				<?php foreach ( plumbline_core_session_types() as $k => $label ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $val( 'session_type', 'free' ), $k ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="field">
			<label for="pl-date"><?php esc_html_e( 'Date', 'plumbline-core' ); ?></label>
			<input type="date" id="pl-date" name="booking_date" required min="<?php echo esc_attr( $min_date ); ?>" max="<?php echo esc_attr( $max_date ); ?>" value="<?php echo esc_attr( $val( 'booking_date' ) ); ?>">
			<small class="muted" data-date-note hidden><?php esc_html_e( 'We are closed that day — please choose a weekday.', 'plumbline-core' ); ?></small>
		</div>

		<fieldset class="field" style="border:0;padding:0;margin:0 0 16px">
			<legend style="font-weight:600;font-size:14px;margin-bottom:6px"><?php esc_html_e( 'Time', 'plumbline-core' ); ?></legend>
			<div class="slot-grid">
				<?php foreach ( plumbline_core_booking_slots() as $slot ) : ?>
					<label><input type="radio" name="booking_slot" value="<?php echo esc_attr( $slot ); ?>" required <?php checked( $val( 'booking_slot' ), $slot ); ?>><span><?php echo esc_html( $slot ); ?></span></label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<div class="field-row">
			<div class="field">
				<label for="pl-name"><?php esc_html_e( 'Your name', 'plumbline-core' ); ?></label>
				<input type="text" id="pl-name" name="name" required autocomplete="name" value="<?php echo esc_attr( $val( 'name' ) ); ?>">
			</div>
			<div class="field">
				<label for="pl-email"><?php esc_html_e( 'Email', 'plumbline-core' ); ?></label>
				<input type="email" id="pl-email" name="email" required autocomplete="email" value="<?php echo esc_attr( $val( 'email' ) ); ?>">
			</div>
		</div>

		<div class="field-row">
			<div class="field">
				<label for="pl-focus"><?php esc_html_e( 'Main concern', 'plumbline-core' ); ?></label>
				<select id="pl-focus" name="focus">
					<?php foreach ( plumbline_core_focus_options() as $k => $label ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $val( 'focus', 'general' ), $k ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="pl-height"><?php esc_html_e( 'Your height (optional)', 'plumbline-core' ); ?></label>
				<input type="text" id="pl-height" name="height" placeholder="<?php esc_attr_e( 'e.g. 172 cm or 5′8″', 'plumbline-core' ); ?>" value="<?php echo esc_attr( $val( 'height' ) ); ?>">
			</div>
		</div>

		<div class="field">
			<label for="pl-notes"><?php esc_html_e( 'Anything we should know?', 'plumbline-core' ); ?></label>
			<textarea id="pl-notes" name="notes" rows="3" placeholder="<?php esc_attr_e( 'Current desk and chair, number of screens, any discomfort…', 'plumbline-core' ); ?>"><?php echo esc_textarea( $val( 'notes' ) ); ?></textarea>
		</div>

		<label class="check" style="display:flex;gap:10px;align-items:flex-start;margin-bottom:18px;font-weight:500">
			<input type="checkbox" name="consent" value="1" required style="width:18px;height:18px;min-height:0;margin-top:3px" <?php checked( $val( 'consent' ), '1' ); ?>>
			<span><?php esc_html_e( 'I agree to be contacted about this booking. We only use your details to run the session.', 'plumbline-core' ); ?></span>
		</label>

		<button type="submit" class="button button--primary button--block"><?php esc_html_e( 'Confirm booking', 'plumbline-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'plumbline_booking', 'plumbline_core_booking_shortcode' );

/**
 * Handle booking submissions.
 */
function plumbline_core_handle_booking() {
	$return = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );

	if ( ! isset( $_POST['plumbline_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['plumbline_booking_nonce'] ), 'plumbline_booking' ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'expired', $return ) . '#book' );
		exit;
	}
	if ( ! empty( $_POST['company'] ) ) { // Honeypot.
		wp_safe_redirect( $return );
		exit;
	}

	$v = array(
		'session_type' => isset( $_POST['session_type'] ) ? sanitize_key( $_POST['session_type'] ) : 'free',
		'booking_date' => isset( $_POST['booking_date'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_date'] ) ) : '',
		'booking_slot' => isset( $_POST['booking_slot'] ) ? sanitize_text_field( wp_unslash( $_POST['booking_slot'] ) ) : '',
		'name'         => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'email'        => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'focus'        => isset( $_POST['focus'] ) ? sanitize_key( $_POST['focus'] ) : 'general',
		'height'       => isset( $_POST['height'] ) ? sanitize_text_field( wp_unslash( $_POST['height'] ) ) : '',
		'notes'        => isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '',
		'consent'      => empty( $_POST['consent'] ) ? '' : '1',
	);

	$errors = array();
	$tz     = wp_timezone();
	$date   = DateTimeImmutable::createFromFormat( '!Y-m-d', $v['booking_date'], $tz );
	if ( ! array_key_exists( $v['session_type'], plumbline_core_session_types() ) ) {
		$v['session_type'] = 'free';
	}
	if ( ! $v['name'] ) {
		$errors[] = __( 'Please tell us your name.', 'plumbline-core' );
	}
	if ( ! is_email( $v['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'plumbline-core' );
	}
	if ( ! $date ) {
		$errors[] = __( 'Please choose a date.', 'plumbline-core' );
	} else {
		$tomorrow = new DateTimeImmutable( 'tomorrow', $tz );
		$limit    = new DateTimeImmutable( '+46 days', $tz );
		if ( $date < $tomorrow || $date > $limit ) {
			$errors[] = __( 'Please choose a date between tomorrow and the next six weeks.', 'plumbline-core' );
		} elseif ( ! in_array( (int) $date->format( 'N' ), array_map( 'intval', plumbline_core_booking_workdays() ), true ) ) {
			$errors[] = __( 'We run sessions on weekdays only — please choose another date.', 'plumbline-core' );
		}
	}
	if ( ! in_array( $v['booking_slot'], plumbline_core_booking_slots(), true ) ) {
		$errors[] = __( 'Please choose a time slot.', 'plumbline-core' );
	}
	if ( ! $v['consent'] ) {
		$errors[] = __( 'Please confirm we may contact you about this booking.', 'plumbline-core' );
	}
	if ( ! $errors ) {
		$taken = plumbline_core_taken_slots();
		if ( isset( $taken[ $v['booking_date'] ] ) && in_array( $v['booking_slot'], $taken[ $v['booking_date'] ], true ) ) {
			$errors[] = __( 'Sorry — that slot was just taken. Please pick another time.', 'plumbline-core' );
		}
	}

	$token = strtolower( wp_generate_password( 16, false ) );

	if ( $errors ) {
		set_transient( 'pl_booking_form_' . $token, array( 'values' => $v, 'errors' => $errors ), 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( array( 'booking' => 'error', 'bf' => $token ), $return ) . '#book' );
		exit;
	}

	$date_label = wp_date( get_option( 'date_format' ), $date->setTime( 12, 0 )->getTimestamp(), $tz );
	$post_id    = wp_insert_post(
		array(
			'post_type'   => 'pl_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — %s %s', $v['name'], $v['booking_date'], $v['booking_slot'] ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		set_transient( 'pl_booking_form_' . $token, array( 'values' => $v, 'errors' => array( __( 'Something went wrong saving your booking. Please try again.', 'plumbline-core' ) ) ), 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( array( 'booking' => 'error', 'bf' => $token ), $return ) . '#book' );
		exit;
	}

	$meta = array(
		'_pl_name'    => $v['name'],
		'_pl_email'   => $v['email'],
		'_pl_date'    => $v['booking_date'],
		'_pl_slot'    => $v['booking_slot'],
		'_pl_type'    => $v['session_type'],
		'_pl_focus'   => $v['focus'],
		'_pl_height'  => $v['height'],
		'_pl_notes'   => $v['notes'],
		'_pl_status'  => 'requested',
		'_pl_created' => time(),
	);
	foreach ( $meta as $k => $value ) {
		update_post_meta( $post_id, $k, $value );
	}

	$gcal = plumbline_core_booking_gcal_url( $post_id );
	plumbline_core_booking_emails( $post_id, 'new' );

	set_transient(
		'pl_booking_form_' . $token,
		array(
			'done' => array(
				'date_label' => $date_label,
				'slot'       => $v['booking_slot'],
				'gcal'       => $gcal,
			),
		),
		30 * MINUTE_IN_SECONDS
	);
	wp_safe_redirect( add_query_arg( array( 'booking' => 'ok', 'bf' => $token ), $return ) . '#book' );
	exit;
}
add_action( 'admin_post_plumbline_booking', 'plumbline_core_handle_booking' );
add_action( 'admin_post_nopriv_plumbline_booking', 'plumbline_core_handle_booking' );

/**
 * Start/end DateTimes for a booking.
 *
 * @param int $post_id Booking.
 * @return array|null [start, end]
 */
function plumbline_core_booking_times( $post_id ) {
	$tz    = wp_timezone();
	$start = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', get_post_meta( $post_id, '_pl_date', true ) . ' ' . get_post_meta( $post_id, '_pl_slot', true ), $tz );
	if ( ! $start ) {
		return null;
	}
	$mins = 'indepth' === get_post_meta( $post_id, '_pl_type', true ) ? 45 : 20;
	return array( $start, $start->modify( '+' . $mins . ' minutes' ) );
}

/**
 * Google Calendar link.
 *
 * @param int $post_id Booking.
 * @return string
 */
function plumbline_core_booking_gcal_url( $post_id ) {
	$times = plumbline_core_booking_times( $post_id );
	if ( ! $times ) {
		return '';
	}
	$utc  = new DateTimeZone( 'UTC' );
	$link = get_post_meta( $post_id, '_pl_video', true );
	return add_query_arg(
		array(
			'action'  => 'TEMPLATE',
			/* translators: %s: site name */
			'text'    => rawurlencode( sprintf( __( 'Ergonomic fit session — %s', 'plumbline-core' ), get_bloginfo( 'name' ) ) ),
			'dates'   => $times[0]->setTimezone( $utc )->format( 'Ymd\THis\Z' ) . '/' . $times[1]->setTimezone( $utc )->format( 'Ymd\THis\Z' ),
			'details' => rawurlencode( $link ? $link : __( 'Your video link will be emailed before the session.', 'plumbline-core' ) ),
		),
		'https://calendar.google.com/calendar/render'
	);
}

/**
 * Send booking emails.
 *
 * @param int    $post_id Booking.
 * @param string $event   new|confirmed|cancelled.
 */
function plumbline_core_booking_emails( $post_id, $event ) {
	$name    = get_post_meta( $post_id, '_pl_name', true );
	$email   = get_post_meta( $post_id, '_pl_email', true );
	$times   = plumbline_core_booking_times( $post_id );
	$when    = $times ? wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $times[0]->getTimestamp() ) : '';
	$types   = plumbline_core_session_types();
	$type    = isset( $types[ get_post_meta( $post_id, '_pl_type', true ) ] ) ? $types[ get_post_meta( $post_id, '_pl_type', true ) ] : '';
	$video   = get_post_meta( $post_id, '_pl_video', true );
	$site    = get_bloginfo( 'name' );
	$details = '<p><strong>' . esc_html( $type ) . '</strong><br>' . esc_html( $when ) . '</p>';

	if ( 'new' === $event ) {
		/* translators: %s: site */
		$subject = sprintf( __( 'Your fit session request — %s', 'plumbline-core' ), $site );
		$heading = __( 'You are booked in', 'plumbline-core' );
		$body    = '<p>' . sprintf( /* translators: %s name */ esc_html__( 'Hi %s,', 'plumbline-core' ), esc_html( $name ) ) . '</p>'
			. '<p>' . esc_html__( 'Thanks for booking a fit session. Here are your details:', 'plumbline-core' ) . '</p>' . $details
			. '<p>' . esc_html__( 'Before the call: have a tape measure nearby and set your camera so we can see you seated side-on at your desk.', 'plumbline-core' ) . '</p>'
			. '<p><a href="' . esc_url( plumbline_core_booking_gcal_url( $post_id ) ) . '">' . esc_html__( 'Add to Google Calendar', 'plumbline-core' ) . '</a></p>';

		// Admin notification.
		$admin_body = '<p>' . esc_html__( 'New fit session booking:', 'plumbline-core' ) . '</p>' . $details
			. '<p>' . esc_html( $name ) . ' &lt;' . esc_html( $email ) . '&gt;<br>'
			. esc_html__( 'Focus:', 'plumbline-core' ) . ' ' . esc_html( get_post_meta( $post_id, '_pl_focus', true ) ) . '<br>'
			. esc_html__( 'Height:', 'plumbline-core' ) . ' ' . esc_html( get_post_meta( $post_id, '_pl_height', true ) ) . '</p>'
			. '<p>' . nl2br( esc_html( get_post_meta( $post_id, '_pl_notes', true ) ) ) . '</p>'
			. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ) . '">' . esc_html__( 'Open booking', 'plumbline-core' ) . '</a></p>';
		/* translators: %s: when */
		plumbline_core_send_mail( get_option( 'admin_email' ), sprintf( __( 'New fit session: %s', 'plumbline-core' ), $when ), __( 'New booking', 'plumbline-core' ), $admin_body, $email );
	} elseif ( 'confirmed' === $event ) {
		/* translators: %s: site */
		$subject = sprintf( __( 'Confirmed: your fit session with %s', 'plumbline-core' ), $site );
		$heading = __( 'Your session is confirmed', 'plumbline-core' );
		$body    = '<p>' . sprintf( /* translators: %s name */ esc_html__( 'Hi %s,', 'plumbline-core' ), esc_html( $name ) ) . '</p>' . $details
			. ( $video ? '<p><a href="' . esc_url( $video ) . '">' . esc_html__( 'Join the video call', 'plumbline-core' ) . '</a></p>' : '' )
			. '<p>' . esc_html__( 'See you then!', 'plumbline-core' ) . '</p>';
	} else {
		/* translators: %s: site */
		$subject = sprintf( __( 'Your fit session with %s was cancelled', 'plumbline-core' ), $site );
		$heading = __( 'Session cancelled', 'plumbline-core' );
		$body    = '<p>' . sprintf( /* translators: %s name */ esc_html__( 'Hi %s,', 'plumbline-core' ), esc_html( $name ) ) . '</p>' . $details
			. '<p>' . esc_html__( 'This session has been cancelled. You can book a new time whenever suits you:', 'plumbline-core' ) . ' <a href="' . esc_url( plumbline_core_page_url( 'booking' ) ) . '">' . esc_html__( 'choose a new slot', 'plumbline-core' ) . '</a>.</p>';
	}

	plumbline_core_send_mail( $email, $subject, $heading, $body );
}

/**
 * Send an HTML email, wrapped in the WooCommerce template when available.
 *
 * @param string $to       Recipient.
 * @param string $subject  Subject.
 * @param string $heading  Heading.
 * @param string $body     HTML body.
 * @param string $reply_to Optional reply-to.
 * @return bool
 */
function plumbline_core_send_mail( $to, $subject, $heading, $body, $reply_to = '' ) {
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer = WC()->mailer();
		return $mailer->send( $to, $subject, $mailer->wrap_message( $heading, $body ), $headers );
	}
	return wp_mail( $to, $subject, '<h1>' . esc_html( $heading ) . '</h1>' . $body, $headers );
}

/* -------------------------------------------------------------------------
 * Admin
 * ---------------------------------------------------------------------- */

/**
 * Booking list columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function plumbline_core_booking_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Customer', 'plumbline-core' ),
		'pl_when'   => __( 'Session time', 'plumbline-core' ),
		'pl_type'   => __( 'Type', 'plumbline-core' ),
		'pl_focus'  => __( 'Focus', 'plumbline-core' ),
		'pl_status' => __( 'Status', 'plumbline-core' ),
		'date'      => __( 'Booked', 'plumbline-core' ),
	);
}
add_filter( 'manage_pl_booking_posts_columns', 'plumbline_core_booking_columns' );

/**
 * Column content.
 *
 * @param string $col Column.
 * @param int    $id  Post.
 */
function plumbline_core_booking_column_content( $col, $id ) {
	switch ( $col ) {
		case 'pl_when':
			echo esc_html( get_post_meta( $id, '_pl_date', true ) . ' ' . get_post_meta( $id, '_pl_slot', true ) );
			break;
		case 'pl_type':
			echo esc_html( 'indepth' === get_post_meta( $id, '_pl_type', true ) ? '45 min' : '20 min' );
			break;
		case 'pl_focus':
			echo esc_html( get_post_meta( $id, '_pl_focus', true ) );
			break;
		case 'pl_status':
			$statuses = plumbline_core_booking_statuses();
			$s        = get_post_meta( $id, '_pl_status', true );
			echo '<mark class="order-status"><span>' . esc_html( isset( $statuses[ $s ] ) ? $statuses[ $s ] : $s ) . '</span></mark>';
			break;
	}
}
add_action( 'manage_pl_booking_posts_custom_column', 'plumbline_core_booking_column_content', 10, 2 );

/**
 * Sortable session time.
 *
 * @param array $cols Cols.
 * @return array
 */
function plumbline_core_booking_sortable( $cols ) {
	$cols['pl_when'] = 'pl_when';
	return $cols;
}
add_filter( 'manage_edit-pl_booking_sortable_columns', 'plumbline_core_booking_sortable' );

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'pl_booking' === $q->get( 'post_type' ) && 'pl_when' === $q->get( 'orderby' ) ) {
			$q->set( 'meta_key', '_pl_date' );
			$q->set( 'orderby', 'meta_value' );
		}
	}
);

/**
 * Details meta box.
 */
add_action(
	'add_meta_boxes_pl_booking',
	function () {
		add_meta_box( 'pl_booking_details', __( 'Session details', 'plumbline-core' ), 'plumbline_core_booking_metabox', 'pl_booking', 'normal', 'high' );
	}
);

/**
 * Render meta box.
 *
 * @param WP_Post $post Post.
 */
function plumbline_core_booking_metabox( $post ) {
	wp_nonce_field( 'pl_booking_admin', 'pl_booking_admin_nonce' );
	$m      = function ( $k ) use ( $post ) {
		return get_post_meta( $post->ID, $k, true );
	};
	$types  = plumbline_core_session_types();
	$rows   = array(
		__( 'Name', 'plumbline-core' )    => esc_html( $m( '_pl_name' ) ),
		__( 'Email', 'plumbline-core' )   => '<a href="mailto:' . esc_attr( $m( '_pl_email' ) ) . '">' . esc_html( $m( '_pl_email' ) ) . '</a>',
		__( 'When', 'plumbline-core' )    => esc_html( $m( '_pl_date' ) . ' ' . $m( '_pl_slot' ) ) . ' (' . esc_html( wp_timezone_string() ) . ')',
		__( 'Session', 'plumbline-core' ) => esc_html( isset( $types[ $m( '_pl_type' ) ] ) ? $types[ $m( '_pl_type' ) ] : '' ),
		__( 'Focus', 'plumbline-core' )   => esc_html( $m( '_pl_focus' ) ),
		__( 'Height', 'plumbline-core' )  => esc_html( $m( '_pl_height' ) ),
		__( 'Notes', 'plumbline-core' )   => nl2br( esc_html( $m( '_pl_notes' ) ) ),
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $rows as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . $value . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
	}
	echo '<tr><th><label for="pl_status">' . esc_html__( 'Status', 'plumbline-core' ) . '</label></th><td><select id="pl_status" name="pl_status">';
	foreach ( plumbline_core_booking_statuses() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '" ' . selected( $m( '_pl_status' ), $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer.', 'plumbline-core' ) . '</p></td></tr>';
	echo '<tr><th><label for="pl_video">' . esc_html__( 'Video link', 'plumbline-core' ) . '</label></th><td><input type="url" class="regular-text" id="pl_video" name="pl_video" value="' . esc_attr( $m( '_pl_video' ) ) . '" placeholder="https://"></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save admin changes and notify on status change.
 *
 * @param int $post_id Post.
 */
function plumbline_core_save_booking( $post_id ) {
	if ( ! isset( $_POST['pl_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['pl_booking_admin_nonce'] ), 'pl_booking_admin' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['pl_video'] ) ) {
		update_post_meta( $post_id, '_pl_video', esc_url_raw( wp_unslash( $_POST['pl_video'] ) ) );
	}
	if ( isset( $_POST['pl_status'] ) ) {
		$new = sanitize_key( $_POST['pl_status'] );
		$old = get_post_meta( $post_id, '_pl_status', true );
		if ( array_key_exists( $new, plumbline_core_booking_statuses() ) && $new !== $old ) {
			update_post_meta( $post_id, '_pl_status', $new );
			if ( in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
				plumbline_core_booking_emails( $post_id, $new );
			}
		}
	}
}
add_action( 'save_post_pl_booking', 'plumbline_core_save_booking' );
