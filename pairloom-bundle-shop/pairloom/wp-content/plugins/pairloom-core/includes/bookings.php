<?php
/**
 * Free design-call booking: [pairloom_booking] form with live slot availability, booking records
 * in the admin (Pairloom → Bookings) with confirm / cancel emails, and an .ics calendar file.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Call types.
 *
 * @return array key => [label, minutes, description]
 */
function pairloom_booking_types() {
	return apply_filters(
		'pairloom_booking_types',
		array(
			'consult' => array( __( 'Design consult', 'pairloom-core' ), 15, __( 'Talk through ideas, wording and photos with a designer before you order.', 'pairloom-core' ) ),
			'voice'   => array( __( 'Voice-note session', 'pairloom-core' ), 20, __( 'We help you record a clear voice message for a sound-wave print or audio half.', 'pairloom-core' ) ),
			'team'    => array( __( 'Team and corporate gifting', 'pairloom-core' ), 30, __( 'Plan 10 or more Pairs with volume pricing and one shared proof sheet.', 'pairloom-core' ) ),
		)
	);
}

/**
 * Slot times for a date (site timezone). Mon–Sat, 10:00–16:30, closed Sundays.
 *
 * @param string $date Y-m-d.
 * @return string[] H:i
 */
function pairloom_booking_times( $date ) {
	$d = DateTime::createFromFormat( '!Y-m-d', $date, wp_timezone() );
	if ( ! $d || 7 === (int) $d->format( 'N' ) ) {
		return array();
	}
	$times = array();
	for ( $m = 10 * 60; $m <= 16 * 60 + 30; $m += 30 ) {
		$times[] = sprintf( '%02d:%02d', intdiv( $m, 60 ), $m % 60 );
	}
	return apply_filters( 'pairloom_booking_times', $times, $date );
}

/**
 * Is the date bookable (tomorrow up to 45 days ahead, open day)?
 *
 * @param string $date Y-m-d.
 * @return bool
 */
function pairloom_booking_date_ok( $date ) {
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return false;
	}
	$min = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$max = wp_date( 'Y-m-d', time() + 45 * DAY_IN_SECONDS );
	return $date >= $min && $date <= $max && pairloom_booking_times( $date );
}

/**
 * Taken times on a date.
 *
 * @param string $date Y-m-d.
 * @return string[]
 */
function pairloom_booking_taken( $date ) {
	$ids = get_posts(
		array(
			'post_type'      => 'pl_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_plb_date',
					'value' => $date,
				),
				array(
					'key'     => '_plb_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	return array_map(
		function ( $id ) {
			return (string) get_post_meta( $id, '_plb_time', true );
		},
		$ids
	);
}

/**
 * Register the booking post type.
 */
function pairloom_register_booking_cpt() {
	register_post_type(
		'pl_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings', 'pairloom-core' ),
				'singular_name' => __( 'Booking', 'pairloom-core' ),
				'edit_item'     => __( 'Booking', 'pairloom-core' ),
				'all_items'     => __( 'Bookings', 'pairloom-core' ),
				'not_found'     => __( 'No bookings yet.', 'pairloom-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'pairloom',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'pairloom_register_booking_cpt' );

/**
 * REST: slot availability for a date.
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'pairloom/v1',
			'/slots',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'date' => array(
						'required'          => true,
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
				'callback'            => function ( WP_REST_Request $req ) {
					$date = $req->get_param( 'date' );
					if ( ! pairloom_booking_date_ok( $date ) ) {
						return array(
							'date'  => $date,
							'slots' => array(),
						);
					}
					$taken = pairloom_booking_taken( $date );
					$slots = array();
					foreach ( pairloom_booking_times( $date ) as $t ) {
						$slots[] = array(
							'time'      => $t,
							'available' => ! in_array( $t, $taken, true ),
						);
					}
					return array(
						'date'  => $date,
						'slots' => $slots,
					);
				},
			)
		);
	}
);

/**
 * Handle a booking submission.
 */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_POST['pl_booking_submit'] ) ) {
			return;
		}
		$back   = wp_get_referer() ? wp_get_referer() : pairloom_page_url( 'booking' );
		$back   = remove_query_arg( array( 'pl_booked', 'pl_berr' ), $back );
		$fail   = function ( $code ) use ( $back ) {
			set_transient( 'pl_bform_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ), wp_unslash( $_POST ), 300 ); // phpcs:ignore
			wp_safe_redirect( add_query_arg( 'pl_berr', $code, $back ) . '#book' );
			exit;
		};
		if ( ! isset( $_POST['_plbnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_plbnonce'] ) ), 'pairloom_booking' ) ) {
			$fail( 'expired' );
		}
		if ( ! empty( $_POST['pl_website'] ) ) { // Honeypot.
			wp_safe_redirect( $back );
			exit;
		}
		if ( ! pairloom_rate_ok( 'booking', 5, HOUR_IN_SECONDS ) ) {
			$fail( 'rate' );
		}
		$types = pairloom_booking_types();
		$type  = isset( $_POST['pl_type'] ) ? sanitize_key( wp_unslash( $_POST['pl_type'] ) ) : '';
		$date  = isset( $_POST['pl_date'] ) ? sanitize_text_field( wp_unslash( $_POST['pl_date'] ) ) : '';
		$time  = isset( $_POST['pl_time'] ) ? sanitize_text_field( wp_unslash( $_POST['pl_time'] ) ) : '';
		$name  = isset( $_POST['pl_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pl_name'] ) ) : '';
		$email = isset( $_POST['pl_email'] ) ? sanitize_email( wp_unslash( $_POST['pl_email'] ) ) : '';
		$occ   = isset( $_POST['pl_occasion'] ) ? sanitize_text_field( wp_unslash( $_POST['pl_occasion'] ) ) : '';
		$notes = isset( $_POST['pl_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pl_notes'] ) ) : '';

		if ( ! isset( $types[ $type ] ) || '' === $name || ! is_email( $email ) || empty( $_POST['pl_consent'] ) ) {
			$fail( 'fields' );
		}
		if ( ! pairloom_booking_date_ok( $date ) || ! in_array( $time, pairloom_booking_times( $date ), true ) ) {
			$fail( 'date' );
		}
		if ( in_array( $time, pairloom_booking_taken( $date ), true ) ) {
			$fail( 'taken' );
		}

		$token = wp_generate_password( 20, false );
		$id    = wp_insert_post(
			array(
				'post_type'   => 'pl_booking',
				'post_status' => 'publish',
				'post_title'  => sprintf( '%s · %s %s · %s', $types[ $type ][0], $date, $time, $name ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$fail( 'fields' );
		}
		$meta = array(
			'_plb_type'     => $type,
			'_plb_date'     => $date,
			'_plb_time'     => $time,
			'_plb_name'     => $name,
			'_plb_email'    => $email,
			'_plb_occasion' => mb_substr( $occ, 0, 80 ),
			'_plb_notes'    => mb_substr( $notes, 0, 1500 ),
			'_plb_status'   => 'pending',
			'_plb_token'    => $token,
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		pairloom_booking_email( $id, 'received' );
		pairloom_mail(
			get_option( 'admin_email' ),
			/* translators: %s: booking title */
			sprintf( __( 'New booking: %s', 'pairloom-core' ), get_the_title( $id ) ),
			__( 'New design-call booking', 'pairloom-core' ),
			pairloom_booking_details_html( $id ) . '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Confirm or cancel it', 'pairloom-core' ) . '</a></p>',
			array( 'Reply-To: ' . $name . ' <' . $email . '>' )
		);
		wp_safe_redirect( add_query_arg( 'pl_booked', $token, $back ) . '#book' );
		exit;
	}
);

/**
 * Booking by token.
 *
 * @param string $token Token.
 * @return int Post ID or 0.
 */
function pairloom_booking_by_token( $token ) {
	if ( ! $token || strlen( $token ) < 10 ) {
		return 0;
	}
	$ids = get_posts(
		array(
			'post_type'      => 'pl_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_plb_token', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $token, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? (int) $ids[0] : 0;
}

/**
 * Details table.
 *
 * @param int $id Booking ID.
 * @return string
 */
function pairloom_booking_details_html( $id ) {
	$types = pairloom_booking_types();
	$type  = get_post_meta( $id, '_plb_type', true );
	$ts    = strtotime( get_post_meta( $id, '_plb_date', true ) . ' ' . get_post_meta( $id, '_plb_time', true ) );
	$rows  = array(
		__( 'Call', 'pairloom-core' )     => isset( $types[ $type ] ) ? $types[ $type ][0] . ' (' . $types[ $type ][1] . ' min)' : $type,
		__( 'When', 'pairloom-core' )     => $ts ? date_i18n( 'l j F Y, H:i', $ts ) . ' (' . wp_timezone_string() . ')' : '',
		__( 'Name', 'pairloom-core' )     => get_post_meta( $id, '_plb_name', true ),
		__( 'Email', 'pairloom-core' )    => get_post_meta( $id, '_plb_email', true ),
		__( 'Occasion', 'pairloom-core' ) => get_post_meta( $id, '_plb_occasion', true ),
		__( 'Notes', 'pairloom-core' )    => get_post_meta( $id, '_plb_notes', true ),
	);
	$html = '<table cellspacing="0" cellpadding="6" style="width:100%;border-collapse:collapse;margin:0 0 20px">';
	foreach ( $rows as $label => $value ) {
		if ( '' === (string) $value ) {
			continue;
		}
		$html .= '<tr><th style="text-align:left;vertical-align:top;border-bottom:1px solid #e5dccb;width:30%">' . esc_html( $label ) . '</th><td style="border-bottom:1px solid #e5dccb">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/**
 * Customer emails.
 *
 * @param int    $id   Booking ID.
 * @param string $kind received|confirmed|cancelled.
 */
function pairloom_booking_email( $id, $kind ) {
	$email = get_post_meta( $id, '_plb_email', true );
	$name  = get_post_meta( $id, '_plb_name', true );
	if ( ! is_email( $email ) ) {
		return;
	}
	$copy = array(
		'received'  => array( __( 'We got your booking request', 'pairloom-core' ), __( 'Thanks for booking a call. A designer will confirm your slot within one business day.', 'pairloom-core' ) ),
		'confirmed' => array( __( 'Your design call is confirmed', 'pairloom-core' ), __( 'See you then! We will call or send a video link to this email address a few minutes before.', 'pairloom-core' ) ),
		'cancelled' => array( __( 'Your design call was cancelled', 'pairloom-core' ), __( 'Your call has been cancelled. Book another time whenever suits you.', 'pairloom-core' ) ),
	);
	if ( ! isset( $copy[ $kind ] ) ) {
		return;
	}
	$token = get_post_meta( $id, '_plb_token', true );
	$body  = '<p>' . esc_html( sprintf( /* translators: %s: name */ __( 'Hi %s,', 'pairloom-core' ), $name ) ) . '</p><p>' . esc_html( $copy[ $kind ][1] ) . '</p>' . pairloom_booking_details_html( $id );
	if ( 'cancelled' !== $kind ) {
		$body .= '<p><a href="' . esc_url( add_query_arg( 'pl_ics', $token, home_url( '/' ) ) ) . '">' . esc_html__( 'Add it to your calendar', 'pairloom-core' ) . '</a></p>';
	} else {
		$body .= '<p><a href="' . esc_url( pairloom_page_url( 'booking' ) ) . '">' . esc_html__( 'Choose a new time', 'pairloom-core' ) . '</a></p>';
	}
	pairloom_mail( $email, $copy[ $kind ][0], $copy[ $kind ][0], $body );
}

/**
 * Calendar file.
 */
add_action(
	'template_redirect',
	function () {
		if ( empty( $_GET['pl_ics'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$id = pairloom_booking_by_token( sanitize_text_field( wp_unslash( $_GET['pl_ics'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! $id ) {
			wp_die( esc_html__( 'Booking not found.', 'pairloom-core' ), '', array( 'response' => 404 ) );
		}
		$types = pairloom_booking_types();
		$type  = get_post_meta( $id, '_plb_type', true );
		$mins  = isset( $types[ $type ] ) ? (int) $types[ $type ][1] : 15;
		$start = new DateTime( get_post_meta( $id, '_plb_date', true ) . ' ' . get_post_meta( $id, '_plb_time', true ), wp_timezone() );
		$start->setTimezone( new DateTimeZone( 'UTC' ) );
		$end = clone $start;
		$end->modify( '+' . $mins . ' minutes' );
		$esc = function ( $s ) {
			return preg_replace( '/([,;\\\\])/', '\\\\$1', str_replace( "\n", '\\n', $s ) );
		};
		$lines = array(
			'BEGIN:VCALENDAR',
			'VERSION:2.0',
			'PRODID:-//Pairloom//Booking//EN',
			'BEGIN:VEVENT',
			'UID:pl-booking-' . $id . '@' . wp_parse_url( home_url(), PHP_URL_HOST ),
			'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ),
			'DTSTART:' . $start->format( 'Ymd\THis\Z' ),
			'DTEND:' . $end->format( 'Ymd\THis\Z' ),
			'SUMMARY:' . $esc( get_bloginfo( 'name' ) . ': ' . ( isset( $types[ $type ] ) ? $types[ $type ][0] : __( 'Design call', 'pairloom-core' ) ) ),
			'DESCRIPTION:' . $esc( __( 'We will call or email a video link a few minutes before.', 'pairloom-core' ) ),
			'END:VEVENT',
			'END:VCALENDAR',
		);
		nocache_headers();
		header( 'Content-Type: text/calendar; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="pairloom-call.ics"' );
		echo implode( "\r\n", $lines ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}
);

/**
 * [pairloom_booking] shortcode.
 *
 * @return string
 */
function pairloom_booking_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification
	$types = pairloom_booking_types();
	ob_start();
	echo '<div class="pl-booking" id="book">';

	if ( ! empty( $_GET['pl_booked'] ) ) {
		$id = pairloom_booking_by_token( sanitize_text_field( wp_unslash( $_GET['pl_booked'] ) ) );
		if ( $id ) {
			echo '<div class="pl-booking-done" role="status"><h3>' . esc_html__( 'You are booked in', 'pairloom-core' ) . '</h3>';
			echo '<p>' . esc_html__( 'We have emailed you the details. A designer confirms every slot within one business day.', 'pairloom-core' ) . '</p>';
			echo pairloom_booking_details_html( $id ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<p><a class="button" href="' . esc_url( add_query_arg( 'pl_ics', get_post_meta( $id, '_plb_token', true ), home_url( '/' ) ) ) . '">' . esc_html__( 'Add to calendar', 'pairloom-core' ) . '</a></p></div>';
			echo '</div>';
			return ob_get_clean();
		}
	}

	$errors = array(
		'expired' => __( 'The form expired. Please try again.', 'pairloom-core' ),
		'rate'    => __( 'Too many bookings from this connection. Please try again later or email us.', 'pairloom-core' ),
		'fields'  => __( 'Please fill in your name, a valid email, the call type and tick the consent box.', 'pairloom-core' ),
		'date'    => __( 'Please choose an open day and time.', 'pairloom-core' ),
		'taken'   => __( 'Someone just took that slot. Please pick another time.', 'pairloom-core' ),
	);
	$err  = isset( $_GET['pl_berr'] ) ? sanitize_key( wp_unslash( $_GET['pl_berr'] ) ) : '';
	$prev = array();
	if ( $err ) {
		$key  = 'pl_bform_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
		$prev = (array) get_transient( $key );
		delete_transient( $key );
	}
	$val = function ( $k, $d = '' ) use ( $prev ) {
		return isset( $prev[ $k ] ) ? sanitize_text_field( (string) $prev[ $k ] ) : $d;
	};
	// phpcs:enable
	if ( $err && isset( $errors[ $err ] ) ) {
		echo '<p class="pl-error" role="alert">' . esc_html( $errors[ $err ] ) . '</p>';
	}
	$min  = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$max  = wp_date( 'Y-m-d', time() + 45 * DAY_IN_SECONDS );
	$want = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$want = isset( $types[ $want ] ) ? $want : '';
	?>
	<form method="post" class="pl-booking-form" data-pl-booking data-rest="<?php echo esc_url( rest_url( 'pairloom/v1/slots' ) ); ?>">
		<?php wp_nonce_field( 'pairloom_booking', '_plbnonce' ); ?>
		<fieldset class="pl-fieldset">
			<legend><?php esc_html_e( '1. What kind of call?', 'pairloom-core' ); ?></legend>
			<div class="pl-types">
				<?php
				$first = true;
				foreach ( $types as $key => $t ) :
					$picked  = $val( 'pl_type', $want );
					$checked = $picked ? $picked === $key : $first;
					$first   = false;
					?>
					<label class="pl-type">
						<input type="radio" name="pl_type" value="<?php echo esc_attr( $key ); ?>" <?php checked( $checked ); ?> required>
						<span><strong><?php echo esc_html( $t[0] ); ?></strong> <em><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min · free', 'pairloom-core' ), $t[1] ) ); ?></em><small><?php echo esc_html( $t[2] ); ?></small></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>
		<fieldset class="pl-fieldset">
			<legend><?php esc_html_e( '2. Pick a time', 'pairloom-core' ); ?></legend>
			<div class="pl-grid-2">
				<p class="pl-field">
					<label for="plb_date"><?php esc_html_e( 'Date', 'pairloom-core' ); ?></label>
					<input type="date" id="plb_date" name="pl_date" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $val( 'pl_date' ) ); ?>" required>
					<small><?php esc_html_e( 'Monday to Saturday. Closed Sundays.', 'pairloom-core' ); ?></small>
				</p>
				<p class="pl-field">
					<label for="plb_time"><?php esc_html_e( 'Time', 'pairloom-core' ); ?> <small>(<?php echo esc_html( wp_timezone_string() ); ?>)</small></label>
					<select id="plb_time" name="pl_time" required data-selected="<?php echo esc_attr( $val( 'pl_time' ) ); ?>">
						<option value=""><?php esc_html_e( 'Choose a date first', 'pairloom-core' ); ?></option>
					</select>
				</p>
			</div>
		</fieldset>
		<fieldset class="pl-fieldset">
			<legend><?php esc_html_e( '3. About you', 'pairloom-core' ); ?></legend>
			<div class="pl-grid-2">
				<p class="pl-field"><label for="plb_name"><?php esc_html_e( 'Name', 'pairloom-core' ); ?></label><input type="text" id="plb_name" name="pl_name" required maxlength="80" autocomplete="name" value="<?php echo esc_attr( $val( 'pl_name' ) ); ?>"></p>
				<p class="pl-field"><label for="plb_email"><?php esc_html_e( 'Email', 'pairloom-core' ); ?></label><input type="email" id="plb_email" name="pl_email" required maxlength="120" autocomplete="email" value="<?php echo esc_attr( $val( 'pl_email' ) ); ?>"></p>
			</div>
			<p class="pl-field"><label for="plb_occasion"><?php esc_html_e( 'Occasion (optional)', 'pairloom-core' ); ?></label><input type="text" id="plb_occasion" name="pl_occasion" maxlength="80" placeholder="<?php esc_attr_e( 'e.g. 10th anniversary, team thank-you', 'pairloom-core' ); ?>" value="<?php echo esc_attr( $val( 'pl_occasion' ) ); ?>"></p>
			<p class="pl-field"><label for="plb_notes"><?php esc_html_e( 'Anything we should know? (optional)', 'pairloom-core' ); ?></label><textarea id="plb_notes" name="pl_notes" rows="3" maxlength="1500"></textarea></p>
			<p class="pl-hp" aria-hidden="true"><label>Website <input type="text" name="pl_website" tabindex="-1" autocomplete="off"></label></p>
			<label class="pl-option pl-option--check"><input type="checkbox" name="pl_consent" value="1" required> <span><?php esc_html_e( 'You can email me about this booking. Nothing else.', 'pairloom-core' ); ?></span></label>
		</fieldset>
		<p><button type="submit" name="pl_booking_submit" value="1" class="button alt"><?php esc_html_e( 'Request this slot', 'pairloom-core' ); ?></button></p>
	</form>
	<?php
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'pairloom_booking', 'pairloom_booking_shortcode' );

/**
 * Admin list columns.
 */
add_filter(
	'manage_pl_booking_posts_columns',
	function () {
		return array(
			'cb'         => '<input type="checkbox">',
			'title'      => __( 'Booking', 'pairloom-core' ),
			'plb_when'   => __( 'When', 'pairloom-core' ),
			'plb_email'  => __( 'Email', 'pairloom-core' ),
			'plb_status' => __( 'Status', 'pairloom-core' ),
		);
	}
);

add_action(
	'manage_pl_booking_posts_custom_column',
	function ( $col, $id ) {
		if ( 'plb_when' === $col ) {
			echo esc_html( get_post_meta( $id, '_plb_date', true ) . ' ' . get_post_meta( $id, '_plb_time', true ) );
		} elseif ( 'plb_email' === $col ) {
			echo '<a href="mailto:' . esc_attr( get_post_meta( $id, '_plb_email', true ) ) . '">' . esc_html( get_post_meta( $id, '_plb_email', true ) ) . '</a>';
		} elseif ( 'plb_status' === $col ) {
			$s      = get_post_meta( $id, '_plb_status', true );
			$colors = array(
				'pending'   => '#9a3412',
				'confirmed' => '#1e5b4a',
				'cancelled' => '#777',
			);
			echo '<strong style="color:' . esc_attr( isset( $colors[ $s ] ) ? $colors[ $s ] : '#333' ) . '">' . esc_html( ucfirst( $s ) ) . '</strong>';
		}
	},
	10,
	2
);

/**
 * Booking meta box: details and status.
 */
add_action(
	'add_meta_boxes_pl_booking',
	function () {
		remove_meta_box( 'submitdiv', 'pl_booking', 'side' );
		add_meta_box(
			'plb-details',
			__( 'Booking details', 'pairloom-core' ),
			function ( $post ) {
				echo pairloom_booking_details_html( $post->ID ); // phpcs:ignore WordPress.Security.EscapeOutput
			},
			'pl_booking',
			'normal',
			'high'
		);
		add_meta_box(
			'plb-status',
			__( 'Status', 'pairloom-core' ),
			function ( $post ) {
				wp_nonce_field( 'plb_status', 'plb_status_nonce' );
				$s = get_post_meta( $post->ID, '_plb_status', true );
				echo '<p><select name="plb_status" class="widefat">';
				foreach ( array(
					'pending'   => __( 'Pending', 'pairloom-core' ),
					'confirmed' => __( 'Confirmed', 'pairloom-core' ),
					'cancelled' => __( 'Cancelled', 'pairloom-core' ),
				) as $k => $l ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $s, $k, false ) . '>' . esc_html( $l ) . '</option>';
				}
				echo '</select></p><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer.', 'pairloom-core' ) . '</p>';
				submit_button( __( 'Save', 'pairloom-core' ), 'primary', 'save', false );
			},
			'pl_booking',
			'side',
			'high'
		);
	}
);

add_action(
	'save_post_pl_booking',
	function ( $post_id ) {
		if ( ! isset( $_POST['plb_status_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['plb_status_nonce'] ) ), 'plb_status' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$new = isset( $_POST['plb_status'] ) ? sanitize_key( wp_unslash( $_POST['plb_status'] ) ) : '';
		$old = get_post_meta( $post_id, '_plb_status', true );
		if ( in_array( $new, array( 'pending', 'confirmed', 'cancelled' ), true ) && $new !== $old ) {
			update_post_meta( $post_id, '_plb_status', $new );
			if ( 'pending' !== $new ) {
				pairloom_booking_email( $post_id, $new );
			}
		}
	}
);
