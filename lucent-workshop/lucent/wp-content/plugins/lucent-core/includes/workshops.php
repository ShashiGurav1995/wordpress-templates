<?php
/**
 * Studio workshops: schedule, seat availability, booking form and handler.
 *
 * Each workshop runs weekly on one weekday. Sessions are generated for the next
 * `weeks_ahead` weeks; each session holds `capacity` seats. Requests are stored in
 * the bookings table as "pending" and the studio confirms them in wp-admin.
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Statuses that hold a seat. */
function lucent_core_seat_statuses() {
	return array( 'pending', 'confirmed', 'attended' );
}

/** Every booking status with its label. */
function lucent_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'lucent-core' ),
		'confirmed' => __( 'Confirmed', 'lucent-core' ),
		'attended'  => __( 'Attended', 'lucent-core' ),
		'cancelled' => __( 'Cancelled', 'lucent-core' ),
	);
}

/**
 * Workshops, ordered for display.
 *
 * @param bool $active_only Only those open for booking.
 * @return object[]
 */
function lucent_core_get_workshops( $active_only = true ) {
	global $wpdb;
	$table = lucent_core_table( 'workshops' );
	$where = $active_only ? 'WHERE is_active = 1' : '';
	return (array) $wpdb->get_results( "SELECT * FROM {$table} {$where} ORDER BY sort_order ASC, id ASC" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** One workshop by id. */
function lucent_core_get_workshop( $id ) {
	global $wpdb;
	$table = lucent_core_table( 'workshops' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Plural weekday name, e.g. "Thursday evenings". */
function lucent_core_workshop_when( $w ) {
	global $wp_locale;
	$day  = $wp_locale->get_weekday( (int) $w->weekday );
	$hour = (int) substr( $w->start_time, 0, 2 );
	if ( $hour < 12 ) {
		/* translators: %s: weekday */
		return sprintf( __( '%s mornings', 'lucent-core' ), $day );
	}
	if ( $hour < 17 ) {
		/* translators: %s: weekday */
		return sprintf( __( '%s afternoons', 'lucent-core' ), $day );
	}
	/* translators: %s: weekday */
	return sprintf( __( '%s evenings', 'lucent-core' ), $day );
}

/** "90 minutes" / "2 hours". */
function lucent_core_workshop_duration( $w ) {
	$min = (int) $w->duration_min;
	if ( $min >= 60 && 0 === $min % 60 ) {
		$h = $min / 60;
		/* translators: %d: hours */
		return sprintf( _n( '%d hour', '%d hours', $h, 'lucent-core' ), $h );
	}
	/* translators: %d: minutes */
	return sprintf( __( '%d minutes', 'lucent-core' ), $min );
}

/** Formatted start time for a workshop. */
function lucent_core_workshop_time( $w ) {
	$t = DateTime::createFromFormat( 'H:i:s', $w->start_time, wp_timezone() );
	return $t ? $t->format( get_option( 'time_format', 'g:i a' ) ) : substr( $w->start_time, 0, 5 );
}

/**
 * Seats already held per session date for a workshop.
 *
 * @return array<string,int> date => seats
 */
function lucent_core_seats_taken_map( $workshop_id ) {
	global $wpdb;
	$table    = lucent_core_table( 'bookings' );
	$statuses = "'" . implode( "','", array_map( 'esc_sql', lucent_core_seat_statuses() ) ) . "'";
	$rows     = $wpdb->get_results( $wpdb->prepare( "SELECT session_date, SUM(seats) AS taken FROM {$table} WHERE workshop_id = %d AND status IN ({$statuses}) AND session_date >= %s GROUP BY session_date", $workshop_id, wp_date( 'Y-m-d' ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$map      = array();
	foreach ( $rows as $r ) {
		$map[ $r->session_date ] = (int) $r->taken;
	}
	return $map;
}

/** Seats held for one session. */
function lucent_core_seats_taken( $workshop_id, $date ) {
	global $wpdb;
	$table    = lucent_core_table( 'bookings' );
	$statuses = "'" . implode( "','", array_map( 'esc_sql', lucent_core_seat_statuses() ) ) . "'";
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(seats),0) FROM {$table} WHERE workshop_id = %d AND session_date = %s AND status IN ({$statuses})", $workshop_id, $date ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/**
 * Upcoming sessions for a workshop (from tomorrow on).
 *
 * @return array[] Each: date (Y-m-d), label, seats_left.
 */
function lucent_core_upcoming_sessions( $w ) {
	$tz    = wp_timezone();
	$day   = new DateTimeImmutable( 'tomorrow', $tz );
	$diff  = ( (int) $w->weekday - (int) $day->format( 'w' ) + 7 ) % 7;
	$first = $day->modify( "+{$diff} days" );
	$taken = lucent_core_seats_taken_map( $w->id );
	$out   = array();
	for ( $i = 0; $i < max( 1, (int) $w->weeks_ahead ); $i++ ) {
		$d     = $first->modify( '+' . ( $i * 7 ) . ' days' );
		$key   = $d->format( 'Y-m-d' );
		$out[] = array(
			'date'       => $key,
			'label'      => wp_date( 'D j M', $d->getTimestamp(), $tz ),
			'seats_left' => max( 0, (int) $w->capacity - ( $taken[ $key ] ?? 0 ) ),
		);
	}
	return $out;
}

/** Generate a unique, human-friendly booking reference. */
function lucent_core_new_ref() {
	global $wpdb;
	$table = lucent_core_table( 'bookings' );
	do {
		$ref = 'LW-' . strtoupper( substr( str_replace( array( '0', 'O', '1', 'I' ), '', wp_generate_password( 12, false ) ), 0, 5 ) );
	} while ( strlen( $ref ) < 8 || $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE ref = %s", $ref ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $ref;
}

/**
 * [lucent_workshop_list] — the workshop cards.
 */
add_shortcode( 'lucent_workshop_list', 'lucent_core_workshop_list_shortcode' );
function lucent_core_workshop_list_shortcode() {
	$workshops = lucent_core_get_workshops();
	if ( ! $workshops ) {
		return '<p>' . esc_html__( 'New workshop dates are on their way.', 'lucent-core' ) . '</p>';
	}
	ob_start();
	echo '<div class="booking-options">';
	foreach ( $workshops as $w ) {
		$sessions = lucent_core_upcoming_sessions( $w );
		$open     = array_filter( $sessions, static function ( $s ) { return $s['seats_left'] > 0; } );
		$next     = $open ? reset( $open ) : null;
		?>
		<article class="booking-option" id="workshop-<?php echo esc_attr( $w->slug ); ?>">
			<span class="eyebrow"><?php echo esc_html( lucent_core_workshop_duration( $w ) ); ?> · <?php echo esc_html( sprintf( /* translators: %d: seats */ __( 'max %d seats', 'lucent-core' ), (int) $w->capacity ) ); ?></span>
			<h2><?php echo esc_html( $w->title ); ?></h2>
			<p><?php echo esc_html( $w->summary ); ?></p>
			<?php if ( $next ) : ?>
				<span class="booking-next"><?php echo esc_html( sprintf( /* translators: 1: date, 2: seats left */ __( 'Next: %1$s · %2$d seats left', 'lucent-core' ), $next['label'], $next['seats_left'] ) ); ?></span>
			<?php else : ?>
				<span class="booking-next"><?php esc_html_e( 'All listed dates are full', 'lucent-core' ); ?></span>
			<?php endif; ?>
			<strong><?php echo esc_html( lucent_core_money( $w->price ) ); ?> · <?php echo esc_html( lucent_core_workshop_when( $w ) ); ?></strong>
			<a class="button js-lucent-pick" data-workshop="<?php echo esc_attr( $w->id ); ?>" href="<?php echo esc_url( add_query_arg( 'workshop', $w->slug ) . '#booking-form' ); ?>"><?php esc_html_e( 'Choose a date', 'lucent-core' ); ?></a>
		</article>
		<?php
	}
	echo '</div>';
	return ob_get_clean();
}

/**
 * [lucent_workshop_booking] — the booking form.
 */
add_shortcode( 'lucent_workshop_booking', 'lucent_core_booking_form_shortcode' );
function lucent_core_booking_form_shortcode() {
	$workshops = lucent_core_get_workshops();
	$selected  = 0;
	if ( ! empty( $_GET['workshop'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$slug = sanitize_title( wp_unslash( $_GET['workshop'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		foreach ( $workshops as $w ) {
			if ( $w->slug === $slug ) {
				$selected = (int) $w->id;
			}
		}
	}
	$user = wp_get_current_user();
	ob_start();
	?>
	<div class="lucent-form-wrap" id="booking-form">
		<div class="lucent-form-intro">
			<span class="eyebrow"><?php esc_html_e( 'Reserve a seat', 'lucent-core' ); ?></span>
			<h2><?php esc_html_e( 'Ready to take a seat?', 'lucent-core' ); ?></h2>
			<p><?php esc_html_e( 'Pick a session and tell us who is coming. We hold your seats straight away and confirm by email within one working day. Pay at the studio on the day, by card or cash.', 'lucent-core' ); ?></p>
			<ul class="lucent-checks">
				<li><?php esc_html_e( 'All materials and aprons included', 'lucent-core' ); ?></li>
				<li><?php esc_html_e( 'Free cancellation up to 48 hours before', 'lucent-core' ); ?></li>
				<li><?php esc_html_e( 'Step-free studio, 14 Kiln Lane', 'lucent-core' ); ?></li>
			</ul>
		</div>
		<form class="lucent-form js-lucent-booking" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php echo lucent_core_render_notice( array( 'booked', 'booking_full', 'booking_date', 'invalid', 'email', 'slow', 'expired' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( ! $workshops ) : ?>
				<p><?php esc_html_e( 'Bookings open soon.', 'lucent-core' ); ?></p>
			<?php else : ?>
			<input type="hidden" name="action" value="lucent_book">
			<?php wp_nonce_field( 'lucent_book', 'lucent_nonce' ); ?>
			<div class="lucent-field">
				<label for="lucent-workshop"><?php esc_html_e( 'Workshop', 'lucent-core' ); ?></label>
				<select id="lucent-workshop" class="js-lucent-workshop">
					<option value=""><?php esc_html_e( 'All workshops', 'lucent-core' ); ?></option>
					<?php foreach ( $workshops as $w ) : ?>
						<option value="<?php echo esc_attr( $w->id ); ?>" <?php selected( $selected, (int) $w->id ); ?>><?php echo esc_html( $w->title . ' · ' . lucent_core_money( $w->price ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="lucent-field">
				<label for="lucent-session"><?php esc_html_e( 'Date', 'lucent-core' ); ?> <span aria-hidden="true">*</span></label>
				<select id="lucent-session" name="session" class="js-lucent-session" required>
					<option value=""><?php esc_html_e( 'Choose a date', 'lucent-core' ); ?></option>
					<?php foreach ( $workshops as $w ) : ?>
						<optgroup label="<?php echo esc_attr( $w->title . ' · ' . lucent_core_workshop_time( $w ) ); ?>" data-workshop="<?php echo esc_attr( $w->id ); ?>">
							<?php foreach ( lucent_core_upcoming_sessions( $w ) as $s ) : ?>
								<option value="<?php echo esc_attr( $w->id . '|' . $s['date'] ); ?>" data-left="<?php echo esc_attr( $s['seats_left'] ); ?>" <?php disabled( $s['seats_left'] < 1 ); ?>>
									<?php
									echo esc_html(
										$s['label'] . ' · ' . ( $s['seats_left'] < 1
											? __( 'full', 'lucent-core' )
											/* translators: %d: seats left */
											: sprintf( _n( '%d seat left', '%d seats left', $s['seats_left'], 'lucent-core' ), $s['seats_left'] ) )
									);
									?>
								</option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="lucent-field lucent-field--small">
				<label for="lucent-seats"><?php esc_html_e( 'Seats', 'lucent-core' ); ?></label>
				<select id="lucent-seats" name="seats" class="js-lucent-seats">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?></option>
					<?php endfor; ?>
				</select>
			</div>
			<div class="lucent-field">
				<label for="lucent-name"><?php esc_html_e( 'Your name', 'lucent-core' ); ?> <span aria-hidden="true">*</span></label>
				<input id="lucent-name" name="name" type="text" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
			</div>
			<div class="lucent-field">
				<label for="lucent-email"><?php esc_html_e( 'Email', 'lucent-core' ); ?> <span aria-hidden="true">*</span></label>
				<input id="lucent-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
			</div>
			<div class="lucent-field">
				<label for="lucent-phone"><?php esc_html_e( 'Phone (optional)', 'lucent-core' ); ?></label>
				<input id="lucent-phone" name="phone" type="tel" maxlength="40" autocomplete="tel">
			</div>
			<div class="lucent-field lucent-field--full">
				<label for="lucent-notes"><?php esc_html_e( 'Anything we should know? (optional)', 'lucent-core' ); ?></label>
				<textarea id="lucent-notes" name="notes" rows="3" maxlength="1000" placeholder="<?php esc_attr_e( 'Access needs, allergies, celebrating something…', 'lucent-core' ); ?>"></textarea>
			</div>
			<?php echo lucent_core_honeypot(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="lucent-field--full lucent-actions">
				<span class="lucent-total js-lucent-total" aria-live="polite"></span>
				<button class="button" type="submit"><?php esc_html_e( 'Reserve my seats', 'lucent-core' ); ?></button>
			</div>
			<script type="application/json" class="js-lucent-prices"><?php echo wp_json_encode( array_combine( wp_list_pluck( $workshops, 'id' ), array_map( 'floatval', wp_list_pluck( $workshops, 'price' ) ) ) ); ?></script>
			<?php endif; ?>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Handle a booking request.
 */
add_action( 'admin_post_lucent_book', 'lucent_core_handle_booking' );
add_action( 'admin_post_nopriv_lucent_book', 'lucent_core_handle_booking' );
function lucent_core_handle_booking() {
	global $wpdb;
	$anchor = 'booking-form';

	if ( ! isset( $_POST['lucent_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lucent_nonce'] ) ), 'lucent_book' ) ) {
		lucent_core_redirect_notice( 'expired', $anchor );
	}
	if ( lucent_core_is_bot() ) {
		lucent_core_redirect_notice( 'booked', $anchor );
	}
	if ( ! lucent_core_rate_ok( 'book', 5, 600 ) ) {
		lucent_core_redirect_notice( 'slow', $anchor );
	}

	$session = isset( $_POST['session'] ) ? sanitize_text_field( wp_unslash( $_POST['session'] ) ) : '';
	$seats   = isset( $_POST['seats'] ) ? absint( $_POST['seats'] ) : 1;
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$notes   = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';

	if ( ! preg_match( '/^(\d+)\|(\d{4}-\d{2}-\d{2})$/', $session, $m ) ) {
		lucent_core_redirect_notice( 'booking_date', $anchor );
	}
	if ( '' === $name || $seats < 1 || $seats > 4 ) {
		lucent_core_redirect_notice( 'invalid', $anchor );
	}
	if ( ! is_email( $email ) ) {
		lucent_core_redirect_notice( 'email', $anchor );
	}

	$workshop = lucent_core_get_workshop( (int) $m[1] );
	$date     = $m[2];
	if ( ! $workshop || ! $workshop->is_active || ! in_array( $date, wp_list_pluck( lucent_core_upcoming_sessions( $workshop ), 'date' ), true ) ) {
		lucent_core_redirect_notice( 'booking_date', $anchor );
	}

	// Serialise bookings for this session so two people cannot take the last seat.
	$lock = 'lucent_s_' . $workshop->id . '_' . $date;
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 10)', $lock ) );
	$taken = lucent_core_seats_taken( $workshop->id, $date );
	if ( $taken + $seats > (int) $workshop->capacity ) {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		lucent_core_redirect_notice( 'booking_full', $anchor );
	}
	$ref = lucent_core_new_ref();
	$now = current_time( 'mysql' );
	$wpdb->insert(
		lucent_core_table( 'bookings' ),
		array(
			'ref'          => $ref,
			'workshop_id'  => (int) $workshop->id,
			'session_date' => $date,
			'seats'        => $seats,
			'total'        => round( (float) $workshop->price * $seats, 2 ),
			'name'         => $name,
			'email'        => $email,
			'phone'        => $phone,
			'notes'        => $notes,
			'status'       => 'pending',
			'user_id'      => get_current_user_id(),
			'ip_hash'      => lucent_core_ip_hash(),
			'created_at'   => $now,
			'updated_at'   => $now,
		),
		array( '%s', '%d', '%s', '%d', '%f', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s' )
	);
	$id = (int) $wpdb->insert_id;
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

	if ( $id ) {
		lucent_core_booking_email( $id, 'received' );
		do_action( 'lucent_core_booking_created', $id );
	}
	lucent_core_redirect_notice( 'booked', $anchor, array( 'lucent_ref' => $ref ) );
}

/** One booking joined with its workshop. */
function lucent_core_get_booking( $id ) {
	global $wpdb;
	$b = lucent_core_table( 'bookings' );
	$w = lucent_core_table( 'workshops' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT b.*, w.title AS workshop_title, w.start_time, w.duration_min FROM {$b} b LEFT JOIN {$w} w ON w.id = b.workshop_id WHERE b.id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Human date + time for a booking. */
function lucent_core_booking_when( $b ) {
	$ts = strtotime( $b->session_date . ' ' . ( $b->start_time ? $b->start_time : '00:00:00' ) );
	return wp_date( get_option( 'date_format' ), $ts, new DateTimeZone( 'UTC' ) ) . ', ' . wp_date( get_option( 'time_format' ), $ts, new DateTimeZone( 'UTC' ) );
}

/**
 * Email the guest (and the studio for new requests) about a booking.
 *
 * @param string $event received|confirmed|cancelled.
 */
function lucent_core_booking_email( $id, $event ) {
	$b = lucent_core_get_booking( $id );
	if ( ! $b ) {
		return;
	}
	$site  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$lines = array(
		/* translators: %s: name */
		sprintf( __( 'Hello %s,', 'lucent-core' ), $b->name ),
		'',
	);
	switch ( $event ) {
		case 'confirmed':
			$subject = sprintf( /* translators: 1: site, 2: ref */ __( '[%1$s] Your workshop seat is confirmed (%2$s)', 'lucent-core' ), $site, $b->ref );
			$lines[] = __( 'Good news: your seats are confirmed. We will have everything laid out for you.', 'lucent-core' );
			break;
		case 'cancelled':
			$subject = sprintf( /* translators: 1: site, 2: ref */ __( '[%1$s] Workshop booking cancelled (%2$s)', 'lucent-core' ), $site, $b->ref );
			$lines[] = __( 'Your workshop booking has been cancelled. If this was not expected, just reply to this email.', 'lucent-core' );
			break;
		default:
			$subject = sprintf( /* translators: 1: site, 2: ref */ __( '[%1$s] We have your workshop request (%2$s)', 'lucent-core' ), $site, $b->ref );
			$lines[] = __( 'Thank you for booking a seat at the Lucent table. Your seats are held and we will confirm within one working day.', 'lucent-core' );
	}
	$lines[] = '';
	$lines[] = sprintf( /* translators: %s: ref */ __( 'Reference: %s', 'lucent-core' ), $b->ref );
	$lines[] = sprintf( /* translators: %s: title */ __( 'Workshop: %s', 'lucent-core' ), $b->workshop_title );
	$lines[] = sprintf( /* translators: %s: date */ __( 'When: %s', 'lucent-core' ), lucent_core_booking_when( $b ) );
	$lines[] = sprintf( /* translators: %d: seats */ __( 'Seats: %d', 'lucent-core' ), $b->seats );
	$lines[] = sprintf( /* translators: %s: total */ __( 'To pay at the studio: %s', 'lucent-core' ), lucent_core_money( $b->total ) );
	$lines[] = '';
	$lines[] = __( 'Lucent Workshop studio, 14 Kiln Lane, Oakland CA 94607', 'lucent-core' );
	$lines[] = home_url( '/workshops/' );
	lucent_core_mail( $b->email, $subject, implode( "\n", $lines ) );

	if ( 'received' === $event ) {
		$admin = array(
			sprintf( 'New workshop request %s', $b->ref ),
			sprintf( '%s · %s · %d seat(s)', $b->workshop_title, lucent_core_booking_when( $b ), $b->seats ),
			sprintf( '%s <%s> %s', $b->name, $b->email, $b->phone ),
			$b->notes,
			'',
			admin_url( 'admin.php?page=lucent-bookings' ),
		);
		lucent_core_mail( get_option( 'admin_email' ), sprintf( '[%s] New workshop request %s', $site, $b->ref ), implode( "\n", $admin ) );
	}
}

/**
 * Change a booking's status (admin or the guest's own cancel).
 */
function lucent_core_set_booking_status( $id, $status, $notify = true ) {
	global $wpdb;
	if ( ! array_key_exists( $status, lucent_core_booking_statuses() ) ) {
		return false;
	}
	$old = lucent_core_get_booking( $id );
	if ( ! $old || $old->status === $status ) {
		return false;
	}
	$wpdb->update( lucent_core_table( 'bookings' ), array( 'status' => $status, 'updated_at' => current_time( 'mysql' ) ), array( 'id' => (int) $id ), array( '%s', '%s' ), array( '%d' ) );
	if ( $notify && in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		lucent_core_booking_email( $id, $status );
	}
	return true;
}
