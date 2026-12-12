<?php
/**
 * Recording sessions: book a video call with the studio to record or polish a Say page.
 * [sayhold_booking] shows the form with open slots; bookings are stored as a private post type,
 * confirmed by email with a cancel link, and managed under Sayhold → Sessions.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Session types.
 *
 * @return array slug => [ label, minutes, price, description ]
 */
function sayhold_session_types() {
	return array(
		'voice'   => array( __( 'Voice note coaching', 'sayhold-core' ), 20, 0, __( 'We help you plan what to say, record it with you over a call, and clean up the audio.', 'sayhold-core' ) ),
		'video'   => array( __( 'Video message recording', 'sayhold-core' ), 30, (float) sayhold_setting( 'session_price' ), __( 'A guided video call: framing, light and a couple of takes. We edit the best one onto your Say page.', 'sayhold-core' ) ),
		'wedding' => array( __( 'Guest voice book setup', 'sayhold-core' ), 30, 0, __( 'For the Guest Voice Book: we agree how guests will leave their messages, send your table card and walk through the day with you.', 'sayhold-core' ) ),
	);
}

/**
 * Start times (H:i) for a date, before removing taken slots.
 *
 * @param string $date Y-m-d.
 * @return string[]
 */
function sayhold_session_times( $date ) {
	$open  = strtotime( $date . ' ' . sayhold_setting( 'booking_open' ) );
	$close = strtotime( $date . ' ' . sayhold_setting( 'booking_close' ) );
	$out   = array();
	for ( $t = $open; $t && $close && $t + 30 * MINUTE_IN_SECONDS <= $close; $t += 30 * MINUTE_IN_SECONDS ) {
		$out[] = gmdate( 'H:i', $t );
	}
	return $out;
}

/**
 * Is a date bookable (weekday open, tomorrow or later, inside the window)?
 *
 * @param string $date Y-m-d.
 * @return bool
 */
function sayhold_session_date_ok( $date ) {
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return false;
	}
	$days  = array_map( 'intval', explode( ',', sayhold_setting( 'booking_weekdays' ) ) );
	$ts    = strtotime( $date . ' 12:00:00' );
	$today = strtotime( wp_date( 'Y-m-d' ) . ' 12:00:00' );
	$max   = $today + (int) sayhold_setting( 'booking_days' ) * DAY_IN_SECONDS;
	return $ts > $today && $ts <= $max && in_array( (int) gmdate( 'N', $ts ), $days, true );
}

/**
 * Taken start times for a date.
 *
 * @param string $date Y-m-d.
 * @return string[]
 */
function sayhold_session_taken( $date ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'sh_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_sh_date',
					'value' => $date,
				),
				array(
					'key'     => '_sh_state',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$taken[] = get_post_meta( $id, '_sh_time', true );
	}
	return $taken;
}

/**
 * Open slots for the booking window: [ 'Y-m-d' => [ 'H:i', ... ] ].
 *
 * @return array
 */
function sayhold_session_open_slots() {
	$out   = array();
	$today = current_time( 'timestamp' );
	$days  = (int) sayhold_setting( 'booking_days' );
	for ( $i = 1; $i <= $days; $i++ ) {
		$date = wp_date( 'Y-m-d', $today + $i * DAY_IN_SECONDS );
		if ( ! sayhold_session_date_ok( $date ) ) {
			continue;
		}
		$free = array_values( array_diff( sayhold_session_times( $date ), sayhold_session_taken( $date ) ) );
		if ( $free ) {
			$out[ $date ] = $free;
		}
	}
	return $out;
}

/**
 * Register the booking post type.
 */
function sayhold_register_booking_cpt() {
	register_post_type(
		'sh_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Recording sessions', 'sayhold-core' ),
				'singular_name' => __( 'Recording session', 'sayhold-core' ),
				'menu_name'     => __( 'Sessions', 'sayhold-core' ),
				'edit_item'     => __( 'Session', 'sayhold-core' ),
				'not_found'     => __( 'No sessions booked yet.', 'sayhold-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'sayhold',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'sayhold_register_booking_cpt' );

/**
 * Booking by cancel token.
 *
 * @param string $token Token.
 * @return int
 */
function sayhold_booking_by_token( $token ) {
	if ( strlen( $token ) < 16 ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'sh_booking',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_sh_token', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $token, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Human date and time for a booking.
 *
 * @param int $id Booking.
 * @return string
 */
function sayhold_booking_when( $id ) {
	$ts = strtotime( get_post_meta( $id, '_sh_date', true ) . ' ' . get_post_meta( $id, '_sh_time', true ) );
	return wp_date( 'l j F, g:i a', $ts, wp_timezone() ) . ' (' . wp_timezone_string() . ')';
}

/**
 * Google Calendar link for a booking.
 *
 * @param int $id Booking.
 * @return string
 */
function sayhold_booking_calendar_url( $id ) {
	$types = sayhold_session_types();
	$type  = get_post_meta( $id, '_sh_type', true );
	$mins  = isset( $types[ $type ] ) ? $types[ $type ][1] : 30;
	$start = new DateTime( get_post_meta( $id, '_sh_date', true ) . ' ' . get_post_meta( $id, '_sh_time', true ), wp_timezone() );
	$end   = clone $start;
	$end->modify( '+' . $mins . ' minutes' );
	$start->setTimezone( new DateTimeZone( 'UTC' ) );
	$end->setTimezone( new DateTimeZone( 'UTC' ) );
	return add_query_arg(
		array(
			'action'  => 'TEMPLATE',
			/* translators: %s: site name. */
			'text'    => rawurlencode( sprintf( __( '%s recording session', 'sayhold-core' ), get_bloginfo( 'name' ) ) ),
			'dates'   => $start->format( 'Ymd\THis\Z' ) . '/' . $end->format( 'Ymd\THis\Z' ),
			'details' => rawurlencode( __( 'We will email the call link an hour before.', 'sayhold-core' ) ),
		),
		'https://calendar.google.com/calendar/render'
	);
}

/**
 * Email the customer and the studio about a booking.
 *
 * @param int    $id   Booking.
 * @param string $kind confirmed|cancelled.
 */
function sayhold_booking_email( $id, $kind ) {
	$types  = sayhold_session_types();
	$type   = get_post_meta( $id, '_sh_type', true );
	$label  = isset( $types[ $type ] ) ? $types[ $type ][0] : $type;
	$email  = get_post_meta( $id, '_sh_email', true );
	$name   = get_post_meta( $id, '_sh_name', true );
	$when   = sayhold_booking_when( $id );
	$cancel = add_query_arg( 'sh_cancel', get_post_meta( $id, '_sh_token', true ), sayhold_page_url( 'booking' ) );
	if ( 'confirmed' === $kind ) {
		/* translators: 1: name, 2: session type, 3: date and time. */
		$html  = '<p>' . esc_html( sprintf( __( 'Hi %1$s, your %2$s is booked for %3$s.', 'sayhold-core' ), $name, $label, $when ) ) . '</p>';
		$html .= '<p>' . esc_html__( 'We email the video call link an hour before. Have your phone or laptop charged and somewhere quiet to sit. If you already ordered, have your order number to hand.', 'sayhold-core' ) . '</p>';
		$html .= '<p><a href="' . esc_url( sayhold_booking_calendar_url( $id ) ) . '">' . esc_html__( 'Add to Google Calendar', 'sayhold-core' ) . '</a> · <a href="' . esc_url( $cancel ) . '">' . esc_html__( 'Cancel this session', 'sayhold-core' ) . '</a></p>';
		sayhold_mail( $email, __( 'Your recording session is booked', 'sayhold-core' ), __( 'See you on the call', 'sayhold-core' ), $html );
		$admin  = '<p>' . esc_html( $label . ' — ' . $when ) . '</p><p>' . esc_html( $name . ' <' . $email . '>' ) . '</p>';
		$order  = get_post_meta( $id, '_sh_order', true );
		$notes  = get_post_meta( $id, '_sh_notes', true );
		$admin .= $order ? '<p>' . esc_html__( 'Order:', 'sayhold-core' ) . ' #' . esc_html( $order ) . '</p>' : '';
		$admin .= $notes ? '<p>' . esc_html__( 'Notes:', 'sayhold-core' ) . ' ' . esc_html( $notes ) . '</p>' : '';
		$admin .= '<p><a href="' . esc_url( admin_url( 'post.php?action=edit&post=' . $id ) ) . '">' . esc_html__( 'Open the booking', 'sayhold-core' ) . '</a></p>';
		sayhold_mail( sayhold_setting( 'studio_email' ), __( 'New recording session booked', 'sayhold-core' ), __( 'New session', 'sayhold-core' ), $admin );
	} else {
		/* translators: 1: session type, 2: date and time. */
		$html = '<p>' . esc_html( sprintf( __( 'Your %1$s on %2$s is cancelled.', 'sayhold-core' ), $label, $when ) ) . '</p><p><a href="' . esc_url( sayhold_page_url( 'booking' ) ) . '">' . esc_html__( 'Book another time', 'sayhold-core' ) . '</a></p>';
		sayhold_mail( $email, __( 'Your recording session is cancelled', 'sayhold-core' ), __( 'Session cancelled', 'sayhold-core' ), $html );
		sayhold_mail( sayhold_setting( 'studio_email' ), __( 'Recording session cancelled', 'sayhold-core' ), __( 'Session cancelled', 'sayhold-core' ), '<p>' . esc_html( $label . ' — ' . $when . ' — ' . get_post_meta( $id, '_sh_name', true ) ) . '</p>' );
	}
}

/**
 * [sayhold_booking] — the booking form.
 */
add_shortcode(
	'sayhold_booking',
	function () {
		$types  = sayhold_session_types();
		$notice = '';
		$done   = 0;

		// Cancel via emailed link.
		if ( ! empty( $_GET['sh_cancel'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$bid = sayhold_booking_by_token( sanitize_text_field( wp_unslash( $_GET['sh_cancel'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( $bid && 'cancelled' !== get_post_meta( $bid, '_sh_state', true ) ) {
				if ( isset( $_POST['sh_cancel_confirm'], $_POST['sh_cancel_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sh_cancel_nonce'] ) ), 'sh_cancel_' . $bid ) ) {
					update_post_meta( $bid, '_sh_state', 'cancelled' );
					sayhold_booking_email( $bid, 'cancelled' );
					return '<p class="sh-notice" role="status">' . esc_html__( 'Your session is cancelled. The time is free for someone else.', 'sayhold-core' ) . '</p>';
				}
				return '<form method="post" class="sh-booking sh-booking--cancel"><p>' . esc_html( sprintf( /* translators: %s: date. */ __( 'Cancel your session on %s?', 'sayhold-core' ), sayhold_booking_when( $bid ) ) ) . '</p>' . wp_nonce_field( 'sh_cancel_' . $bid, 'sh_cancel_nonce', true, false ) . '<button type="submit" name="sh_cancel_confirm" value="1" class="sh-btn">' . esc_html__( 'Yes, cancel it', 'sayhold-core' ) . '</button></form>';
			}
			$notice = __( 'That session was already cancelled or the link is not valid.', 'sayhold-core' );
		}

		// New booking.
		if ( isset( $_POST['sh_book_nonce'] ) ) {
			$ok    = wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sh_book_nonce'] ) ), 'sh_book' );
			$type  = isset( $_POST['sh_type'] ) ? sanitize_key( wp_unslash( $_POST['sh_type'] ) ) : '';
			$date  = isset( $_POST['sh_date'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_date'] ) ) : '';
			$time  = isset( $_POST['sh_time'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_time'] ) ) : '';
			$name  = isset( $_POST['sh_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_name'] ) ) : '';
			$email = isset( $_POST['sh_email'] ) ? sanitize_email( wp_unslash( $_POST['sh_email'] ) ) : '';
			$order = isset( $_POST['sh_order'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_order'] ) ) : '';
			$notes = isset( $_POST['sh_notes'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['sh_notes'] ) ), 0, 600 ) : '';
			$trap  = isset( $_POST['sh_website'] ) ? sanitize_text_field( wp_unslash( $_POST['sh_website'] ) ) : '';
			if ( ! $ok ) {
				$notice = __( 'That form expired. Please try again.', 'sayhold-core' );
			} elseif ( '' !== $trap ) {
				$done = -1; // Bot: pretend success.
			} elseif ( ! sayhold_rate_ok( 'book', 5, 3600 ) ) {
				$notice = __( 'Too many bookings from this connection. Please email us instead.', 'sayhold-core' );
			} elseif ( ! isset( $types[ $type ] ) || ! $name || ! is_email( $email ) ) {
				$notice = __( 'Please choose a session and add your name and email.', 'sayhold-core' );
			} elseif ( ! sayhold_session_date_ok( $date ) || ! in_array( $time, sayhold_session_times( $date ), true ) ) {
				$notice = __( 'Please choose one of the open times.', 'sayhold-core' );
			} elseif ( in_array( $time, sayhold_session_taken( $date ), true ) ) {
				$notice = __( 'Someone just booked that time. Please pick another.', 'sayhold-core' );
			} else {
				$done = wp_insert_post(
					array(
						'post_type'   => 'sh_booking',
						'post_status' => 'publish',
						'post_title'  => $types[ $type ][0] . ' — ' . $name . ' — ' . $date . ' ' . $time,
					)
				);
				if ( $done && ! is_wp_error( $done ) ) {
					foreach ( array(
						'_sh_type'  => $type,
						'_sh_date'  => $date,
						'_sh_time'  => $time,
						'_sh_name'  => $name,
						'_sh_email' => $email,
						'_sh_order' => ltrim( $order, '#' ),
						'_sh_notes' => $notes,
						'_sh_state' => 'confirmed',
						'_sh_token' => wp_generate_password( 24, false ),
					) as $k => $v ) {
						update_post_meta( $done, $k, $v );
					}
					sayhold_booking_email( $done, 'confirmed' );
				} else {
					$done   = 0;
					$notice = __( 'Something went wrong. Please try again.', 'sayhold-core' );
				}
			}
		}

		if ( $done ) {
			$out = '<div class="sh-booking sh-booking--done" role="status"><h3>' . esc_html__( 'You are booked in', 'sayhold-core' ) . '</h3>';
			if ( $done > 0 ) {
				/* translators: %s: date and time. */
				$out .= '<p>' . esc_html( sprintf( __( 'See you on %s. A confirmation with a calendar link is on its way to your inbox.', 'sayhold-core' ), sayhold_booking_when( $done ) ) ) . '</p>';
				$out .= '<p><a class="sh-btn sh-btn--ghost" href="' . esc_url( sayhold_booking_calendar_url( $done ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Add to Google Calendar', 'sayhold-core' ) . '</a></p>';
			}
			return $out . '</div>';
		}

		$slots = sayhold_session_open_slots();
		$sel   = isset( $_GET['session'] ) && isset( $types[ sanitize_key( wp_unslash( $_GET['session'] ) ) ] ) ? sanitize_key( wp_unslash( $_GET['session'] ) ) : 'voice'; // phpcs:ignore WordPress.Security.NonceVerification
		ob_start();
		?>
		<form class="sh-booking" method="post" data-sh-booking data-slots="<?php echo esc_attr( wp_json_encode( $slots ) ); ?>">
			<?php if ( $notice ) : ?>
				<p class="sh-notice sh-notice--warn" role="alert"><?php echo esc_html( $notice ); ?></p>
			<?php endif; ?>
			<?php wp_nonce_field( 'sh_book', 'sh_book_nonce' ); ?>
			<fieldset class="sh-booking__types">
				<legend><?php esc_html_e( '1. Choose a session', 'sayhold-core' ); ?></legend>
				<?php foreach ( $types as $slug => $t ) : ?>
					<label class="sh-booking__type">
						<input type="radio" name="sh_type" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $sel, $slug ); ?>>
						<span>
							<strong><?php echo esc_html( $t[0] ); ?></strong>
							<em>
								<?php
								/* translators: %d: minutes. */
								echo esc_html( sprintf( __( '%d min', 'sayhold-core' ), $t[1] ) ) . ' · ' . ( $t[2] > 0 ? esc_html( sayhold_money( $t[2] ) ) . ' ' . esc_html__( '(free with pieces over', 'sayhold-core' ) . ' ' . esc_html( sayhold_money( sayhold_setting( 'session_free_over' ) ) ) . ')' : esc_html__( 'Free', 'sayhold-core' ) );
								?>
							</em>
							<small><?php echo esc_html( $t[3] ); ?></small>
						</span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<fieldset class="sh-booking__when">
				<legend><?php esc_html_e( '2. Pick a time', 'sayhold-core' ); ?></legend>
				<?php if ( ! $slots ) : ?>
					<p><?php esc_html_e( 'No times are open right now. Email us and we will fit you in.', 'sayhold-core' ); ?></p>
				<?php else : ?>
					<div class="sh-booking__dates" role="radiogroup" aria-label="<?php esc_attr_e( 'Date', 'sayhold-core' ); ?>">
						<?php
						$n = 0;
						foreach ( $slots as $date => $times ) :
							$ts = strtotime( $date . ' 12:00:00' );
							?>
							<label class="sh-date">
								<input type="radio" name="sh_date" value="<?php echo esc_attr( $date ); ?>" <?php checked( 0 === $n ); ?> required>
								<span><small><?php echo esc_html( wp_date( 'D', $ts ) ); ?></small><strong><?php echo esc_html( wp_date( 'j', $ts ) ); ?></strong><small><?php echo esc_html( wp_date( 'M', $ts ) ); ?></small></span>
							</label>
							<?php
							++$n;
						endforeach;
						?>
					</div>
					<div class="sh-booking__times" data-sh-times role="radiogroup" aria-label="<?php esc_attr_e( 'Time', 'sayhold-core' ); ?>">
						<?php foreach ( reset( $slots ) as $i => $time ) : ?>
							<label class="sh-time"><input type="radio" name="sh_time" value="<?php echo esc_attr( $time ); ?>" required <?php checked( 0 === $i ); ?>><span><?php echo esc_html( wp_date( 'g:i a', strtotime( '2000-01-01 ' . $time ) ) ); ?></span></label>
						<?php endforeach; ?>
					</div>
					<p class="sh-hint">
						<?php
						/* translators: %s: timezone. */
						echo esc_html( sprintf( __( 'Times shown in %s.', 'sayhold-core' ), wp_timezone_string() ) );
						?>
					</p>
				<?php endif; ?>
			</fieldset>
			<fieldset class="sh-booking__you">
				<legend><?php esc_html_e( '3. Your details', 'sayhold-core' ); ?></legend>
				<div class="sh-field-row">
					<p><label for="sh_bname"><?php esc_html_e( 'Name', 'sayhold-core' ); ?></label><input id="sh_bname" name="sh_name" type="text" required autocomplete="name"></p>
					<p><label for="sh_bemail"><?php esc_html_e( 'Email', 'sayhold-core' ); ?></label><input id="sh_bemail" name="sh_email" type="email" required autocomplete="email"></p>
				</div>
				<p><label for="sh_border"><?php esc_html_e( 'Order number (if you have one)', 'sayhold-core' ); ?></label><input id="sh_border" name="sh_order" type="text" inputmode="numeric"></p>
				<p><label for="sh_bnotes"><?php esc_html_e( 'Who is it for, and anything we should know?', 'sayhold-core' ); ?></label><textarea id="sh_bnotes" name="sh_notes" rows="3" maxlength="600"></textarea></p>
				<p class="sh-hp" aria-hidden="true"><label for="sh_website">Website</label><input id="sh_website" name="sh_website" type="text" tabindex="-1" autocomplete="off"></p>
			</fieldset>
			<button type="submit" class="sh-btn sh-btn--lg"><?php esc_html_e( 'Book the session', 'sayhold-core' ); ?></button>
		</form>
		<?php
		return ob_get_clean();
	}
);

/**
 * Admin: columns and a status box for sessions.
 */
add_filter(
	'manage_sh_booking_posts_columns',
	function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => __( 'Session', 'sayhold-core' ),
			'sh_when'  => __( 'When', 'sayhold-core' ),
			'sh_email' => __( 'Email', 'sayhold-core' ),
			'sh_state' => __( 'Status', 'sayhold-core' ),
		);
	}
);
add_action(
	'manage_sh_booking_posts_custom_column',
	function ( $col, $id ) {
		if ( 'sh_when' === $col ) {
			echo esc_html( get_post_meta( $id, '_sh_date', true ) . ' ' . get_post_meta( $id, '_sh_time', true ) );
		} elseif ( 'sh_email' === $col ) {
			echo esc_html( get_post_meta( $id, '_sh_email', true ) );
		} elseif ( 'sh_state' === $col ) {
			echo esc_html( ucfirst( get_post_meta( $id, '_sh_state', true ) ) );
		}
	},
	10,
	2
);
add_action(
	'add_meta_boxes_sh_booking',
	function () {
		add_meta_box(
			'sayhold_booking',
			__( 'Session details', 'sayhold-core' ),
			function ( $post ) {
				$types = sayhold_session_types();
				$type  = get_post_meta( $post->ID, '_sh_type', true );
				wp_nonce_field( 'sayhold_booking_admin', 'sayhold_booking_nonce' );
				echo '<table class="form-table"><tbody>';
				echo '<tr><th>' . esc_html__( 'Type', 'sayhold-core' ) . '</th><td>' . esc_html( isset( $types[ $type ] ) ? $types[ $type ][0] : $type ) . '</td></tr>';
				echo '<tr><th>' . esc_html__( 'When', 'sayhold-core' ) . '</th><td>' . esc_html( sayhold_booking_when( $post->ID ) ) . '</td></tr>';
				foreach ( array(
					'_sh_name'  => __( 'Name', 'sayhold-core' ),
					'_sh_email' => __( 'Email', 'sayhold-core' ),
					'_sh_order' => __( 'Order', 'sayhold-core' ),
					'_sh_notes' => __( 'Notes', 'sayhold-core' ),
				) as $k => $label ) {
					echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( get_post_meta( $post->ID, $k, true ) ) . '</td></tr>';
				}
				$state = get_post_meta( $post->ID, '_sh_state', true );
				echo '<tr><th><label for="sh_state">' . esc_html__( 'Status', 'sayhold-core' ) . '</label></th><td><select id="sh_state" name="sh_state">';
				foreach ( array(
					'confirmed' => __( 'Confirmed', 'sayhold-core' ),
					'done'      => __( 'Done', 'sayhold-core' ),
					'no-show'   => __( 'No-show', 'sayhold-core' ),
					'cancelled' => __( 'Cancelled (emails the customer)', 'sayhold-core' ),
				) as $k => $label ) {
					printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $k ), selected( $state, $k, false ), esc_html( $label ) );
				}
				echo '</select></td></tr></tbody></table>';
			},
			'sh_booking',
			'normal',
			'high'
		);
	}
);
add_action(
	'save_post_sh_booking',
	function ( $post_id ) {
		if ( ! isset( $_POST['sayhold_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sayhold_booking_nonce'] ) ), 'sayhold_booking_admin' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$new = isset( $_POST['sh_state'] ) ? sanitize_key( wp_unslash( $_POST['sh_state'] ) ) : '';
		$old = get_post_meta( $post_id, '_sh_state', true );
		if ( in_array( $new, array( 'confirmed', 'done', 'no-show', 'cancelled' ), true ) && $new !== $old ) {
			update_post_meta( $post_id, '_sh_state', $new );
			if ( 'cancelled' === $new ) {
				sayhold_booking_email( $post_id, 'cancelled' );
			}
		}
	}
);
