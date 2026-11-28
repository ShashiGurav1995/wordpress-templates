<?php
/**
 * Free nursery safety consult booking.
 *
 * [lullhaven_booking] renders a request form. Requests are stored in the
 * {prefix}lh_consults table with a per-slot capacity (guarded by a MySQL lock so two
 * parents can't take the last place at once). The team gets an email, the parent gets
 * a receipt, and confirming a request in Lullhaven → Consults emails the parent.
 * Logged-in parents see and cancel their consults under My account → Safety consults.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option lists.
 *
 * @return array
 */
function lhc_booking_options() {
	return array(
		'slot'   => array(
			'morning'   => __( 'Morning (9am–12pm)', 'lullhaven-core' ),
			'afternoon' => __( 'Afternoon (12–4pm)', 'lullhaven-core' ),
			'evening'   => __( 'Evening (4–7pm)', 'lullhaven-core' ),
		),
		'format' => array(
			'video' => __( '20-min video call (free)', 'lullhaven-core' ),
			'phone' => __( '20-min phone call (free)', 'lullhaven-core' ),
		),
		'stage'  => array(
			'expecting' => __( 'Expecting', 'lullhaven-core' ),
			'newborn'   => __( 'Newborn (0–3 months)', 'lullhaven-core' ),
			'infant'    => __( 'Rolling & crawling (3–12 months)', 'lullhaven-core' ),
			'toddler'   => __( 'Walking & climbing (1–3 years)', 'lullhaven-core' ),
		),
		'focus'  => array(
			'sleep'    => __( 'Safe sleep & nursery', 'lullhaven-core' ),
			'proofing' => __( 'Babyproofing the home', 'lullhaven-core' ),
			'feeding'  => __( 'Feeding & bath', 'lullhaven-core' ),
			'registry' => __( 'Registry / what to buy', 'lullhaven-core' ),
		),
		'status' => array(
			'new'       => __( 'New request', 'lullhaven-core' ),
			'confirmed' => __( 'Confirmed', 'lullhaven-core' ),
			'completed' => __( 'Completed', 'lullhaven-core' ),
			'cancelled' => __( 'Cancelled', 'lullhaven-core' ),
		),
	);
}

/**
 * Booking rules (editable on Lullhaven → Consults).
 *
 * @return array{capacity:int,closed:int[],lead:int,horizon:int}
 */
function lhc_booking_settings() {
	$s = wp_parse_args(
		(array) get_option( 'lhc_consult_settings', array() ),
		array(
			'capacity' => 2,         // Consults per time window per day.
			'closed'   => array( 0 ), // Weekdays with no consults (0 = Sunday).
			'lead'     => 1,         // Earliest bookable day, in days from today.
			'horizon'  => 60,        // Latest bookable day, in days from today.
		)
	);
	$s['capacity'] = max( 1, (int) $s['capacity'] );
	$s['closed']   = array_map( 'intval', (array) $s['closed'] );
	$s['lead']     = max( 0, (int) $s['lead'] );
	$s['horizon']  = max( $s['lead'] + 1, (int) $s['horizon'] );
	return $s;
}

/**
 * Why a date can't be booked, or '' when it can.
 *
 * @param string $date Y-m-d.
 * @return string closed|past|far|invalid|''
 */
function lhc_booking_date_problem( $date ) {
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return 'invalid';
	}
	$tz = wp_timezone();
	$d  = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, $tz );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $date ) {
		return 'invalid';
	}
	$s     = lhc_booking_settings();
	$today = new DateTimeImmutable( 'today', $tz );
	$days  = (int) $today->diff( $d )->format( '%r%a' );
	if ( $days < $s['lead'] ) {
		return 'past';
	}
	if ( $days > $s['horizon'] ) {
		return 'far';
	}
	if ( in_array( (int) $d->format( 'w' ), $s['closed'], true ) ) {
		return 'closed';
	}
	return '';
}

/**
 * Places left per slot for a date.
 *
 * @param string $date Y-m-d.
 * @return array slot => int
 */
function lhc_booking_availability( $date ) {
	global $wpdb;
	$s    = lhc_booking_settings();
	$left = array();
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			'SELECT slot, COUNT(*) n FROM ' . lhc_table( 'consults' ) . " WHERE consult_date = %s AND status <> 'cancelled' GROUP BY slot", // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$date
		),
		OBJECT_K
	);
	foreach ( array_keys( lhc_booking_options()['slot'] ) as $slot ) {
		$taken         = isset( $rows[ $slot ] ) ? (int) $rows[ $slot ]->n : 0;
		$left[ $slot ] = max( 0, $s['capacity'] - $taken );
	}
	return $left;
}

/**
 * REST: GET /wp-json/lullhaven/v1/consult-availability?date=YYYY-MM-DD
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'lullhaven/v1',
			'/consult-availability',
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
					$date    = $req->get_param( 'date' );
					$problem = lhc_booking_date_problem( $date );
					$labels  = lhc_booking_options()['slot'];
					$slots   = array();
					$left    = $problem ? array_fill_keys( array_keys( $labels ), 0 ) : lhc_booking_availability( $date );
					foreach ( $labels as $key => $label ) {
						$slots[] = array(
							'slot'  => $key,
							'label' => $label,
							'left'  => $left[ $key ],
						);
					}
					return rest_ensure_response(
						array(
							'date'    => $date,
							'open'    => '' === $problem && array_sum( $left ) > 0,
							'problem' => $problem,
							'slots'   => $slots,
						)
					);
				},
			)
		);
	}
);

/**
 * Front-end script for live slot availability.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_register_script( 'lullhaven-booking', LHC_URL . 'assets/booking.js', array(), LHC_VERSION, true );
		wp_localize_script(
			'lullhaven-booking',
			'lhcBooking',
			array(
				'api'  => esc_url_raw( rest_url( 'lullhaven/v1/consult-availability' ) ),
				'i18n' => array(
					'checking' => __( 'Checking availability…', 'lullhaven-core' ),
					'closed'   => __( 'We don’t run consults on that day — please pick another date.', 'lullhaven-core' ),
					'full'     => __( 'That day is fully booked — please pick another date.', 'lullhaven-core' ),
					'left'     => __( '%d left', 'lullhaven-core' ),
					'none'     => __( 'Full', 'lullhaven-core' ),
					'open'     => __( 'Good news — places are available that day.', 'lullhaven-core' ),
				),
			)
		);
	}
);

/**
 * Shortcode: [lullhaven_booking]
 *
 * @return string
 */
function lhc_booking_shortcode() {
	wp_enqueue_script( 'lullhaven-booking' );
	$opts   = lhc_booking_options();
	$set    = lhc_booking_settings();
	$status = isset( $_GET['lh_booking'] ) ? sanitize_key( wp_unslash( $_GET['lh_booking'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$min    = wp_date( 'Y-m-d', strtotime( '+' . $set['lead'] . ' day' ) );
	$max    = wp_date( 'Y-m-d', strtotime( '+' . $set['horizon'] . ' days' ) );
	$user   = wp_get_current_user();
	$errors = array(
		'error'  => __( 'Please check the highlighted fields — we need your name, a valid email, a date and a time window.', 'lullhaven-core' ),
		'full'   => __( 'Sorry — someone just took the last place in that time window. Please choose another window or date.', 'lullhaven-core' ),
		'closed' => __( 'We don’t run consults on that day. Please choose another date.', 'lullhaven-core' ),
		'busy'   => __( 'You already have a consult request for that day — we’ll be in touch soon.', 'lullhaven-core' ),
		'slow'   => __( 'Too many requests from this device — please try again in a few minutes.', 'lullhaven-core' ),
	);
	$closed = array_map(
		function ( $d ) {
			return $GLOBALS['wp_locale']->get_weekday( $d );
		},
		$set['closed']
	);
	ob_start();
	?>
	<div class="lh-booking" id="book">
		<?php if ( 'sent' === $status ) : ?>
			<div class="lh-alert lh-alert--success" role="status">
				<?php echo lhc_icon( 'check' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( 'Request received — thank you!', 'lullhaven-core' ); ?></strong>
					<p><?php esc_html_e( 'We’ve emailed you a copy. A Lullhaven safety specialist will confirm your time within one business day.', 'lullhaven-core' ); ?></p>
					<?php if ( $user->exists() && function_exists( 'wc_get_account_endpoint_url' ) ) : ?>
						<p><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'safety-consults' ) ); ?>"><?php esc_html_e( 'See your consults in My account', 'lullhaven-core' ); ?></a></p>
					<?php endif; ?>
				</div>
			</div>
		<?php elseif ( isset( $errors[ $status ] ) ) : ?>
			<div class="lh-alert lh-alert--error" role="alert">
				<p><?php echo esc_html( $errors[ $status ] ); ?></p>
			</div>
		<?php endif; ?>

		<form class="lh-form lh-booking__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="lh_book_consult">
			<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'lh_book_consult', 'lh_booking_nonce' ); ?>
			<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_website" tabindex="-1" autocomplete="off"></label></p>

			<div class="lh-form__grid">
				<p class="lh-field">
					<label for="lh_name"><?php esc_html_e( 'Your name', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_name" name="lh_name" type="text" required autocomplete="name" maxlength="190" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_email"><?php esc_html_e( 'Email', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_email" name="lh_email" type="email" required autocomplete="email" maxlength="190" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_phone"><?php esc_html_e( 'Phone (optional)', 'lullhaven-core' ); ?></label>
					<input id="lh_phone" name="lh_phone" type="tel" autocomplete="tel" maxlength="50">
				</p>
				<p class="lh-field">
					<label for="lh_stage"><?php esc_html_e( 'Where are you on the journey?', 'lullhaven-core' ); ?></label>
					<select id="lh_stage" name="lh_stage">
						<?php foreach ( $opts['stage'] as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p class="lh-field">
					<label for="lh_date"><?php esc_html_e( 'Preferred date', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_date" name="lh_date" type="date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" aria-describedby="lh_date_help">
					<small id="lh_date_help" class="lh-field__help" aria-live="polite">
						<?php
						if ( $closed ) {
							/* translators: %s: list of weekdays */
							echo esc_html( sprintf( __( 'Consults run every day except %s.', 'lullhaven-core' ), implode( ', ', $closed ) ) );
						}
						?>
					</small>
				</p>
				<p class="lh-field">
					<label for="lh_slot"><?php esc_html_e( 'Time window', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<select id="lh_slot" name="lh_slot" required>
						<?php foreach ( $opts['slot'] as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>" data-label="<?php echo esc_attr( $label ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			</div>

			<fieldset class="lh-field lh-field--options">
				<legend><?php esc_html_e( 'How should we meet?', 'lullhaven-core' ); ?></legend>
				<?php foreach ( $opts['format'] as $value => $label ) : ?>
					<label class="lh-option-card"><input type="radio" name="lh_format" value="<?php echo esc_attr( $value ); ?>" <?php checked( 'video', $value ); ?>><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="lh-field lh-field--options">
				<legend><?php esc_html_e( 'What would you like help with?', 'lullhaven-core' ); ?></legend>
				<?php foreach ( $opts['focus'] as $value => $label ) : ?>
					<label class="lh-option-card"><input type="checkbox" name="lh_focus[]" value="<?php echo esc_attr( $value ); ?>"><span><?php echo esc_html( $label ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>

			<p class="lh-field">
				<label for="lh_notes"><?php esc_html_e( 'Anything we should know? (rooms, stairs, pets, products you’re considering)', 'lullhaven-core' ); ?></label>
				<textarea id="lh_notes" name="lh_notes" rows="4" maxlength="2000"></textarea>
			</p>

			<p class="lh-field lh-field--consent">
				<label class="lh-check"><input type="checkbox" name="lh_consent" value="1" required><span><?php esc_html_e( 'I agree to be contacted about this consult. We never share your details.', 'lullhaven-core' ); ?></span></label>
			</p>

			<button type="submit" class="button lh-btn lh-btn--primary lh-btn--lg"><?php echo lhc_icon( 'cal' ); // phpcs:ignore ?><?php esc_html_e( 'Request my free consult', 'lullhaven-core' ); ?></button>
			<p class="lh-form__note"><?php esc_html_e( 'Consults offer general product-safety guidance and are not a substitute for advice from your pediatrician.', 'lullhaven-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'lullhaven_booking', 'lhc_booking_shortcode' );

/**
 * Handle the booking form.
 */
function lhc_handle_booking() {
	global $wpdb;
	$redirect = isset( $_POST['redirect'] ) ? esc_url_raw( wp_unslash( $_POST['redirect'] ) ) : home_url( '/' );
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$back     = function ( $state ) use ( $redirect ) {
		wp_safe_redirect( add_query_arg( 'lh_booking', $state, $redirect ) . '#book' );
		exit;
	};

	if ( ! isset( $_POST['lh_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_booking_nonce'] ) ), 'lh_book_consult' ) ) {
		$back( 'error' );
	}
	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['lh_website'] ) ) {
		$back( 'sent' );
	}
	if ( lhc_rate_limited( 'booking', 5, 600 ) ) {
		$back( 'slow' );
	}

	$opts  = lhc_booking_options();
	$pick  = function ( $key, $list, $fallback ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return isset( $list[ $v ] ) ? $v : $fallback;
	};
	$name  = isset( $_POST['lh_name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['lh_name'] ) ), 0, 190 ) : '';
	$email = isset( $_POST['lh_email'] ) ? sanitize_email( wp_unslash( $_POST['lh_email'] ) ) : '';
	$phone = isset( $_POST['lh_phone'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['lh_phone'] ) ), 0, 50 ) : '';
	$date  = isset( $_POST['lh_date'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_date'] ) ) : '';
	$notes = isset( $_POST['lh_notes'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['lh_notes'] ) ), 0, 2000 ) : '';
	$focus = isset( $_POST['lh_focus'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['lh_focus'] ) ), array_keys( $opts['focus'] ) ) ) : array();
	$slot  = $pick( 'lh_slot', $opts['slot'], '' );
	$fmt   = $pick( 'lh_format', $opts['format'], 'video' );
	$stage = $pick( 'lh_stage', $opts['stage'], 'expecting' );

	$problem = lhc_booking_date_problem( $date );
	if ( 'closed' === $problem ) {
		$back( 'closed' );
	}
	if ( '' === $name || ! is_email( $email ) || $problem || '' === $slot || empty( $_POST['lh_consent'] ) ) {
		$back( 'error' );
	}

	$table = lhc_table( 'consults' );
	// One open request per email per day.
	$dupe = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE email = %s AND consult_date = %s AND status <> 'cancelled'", $email, $date ) ); // phpcs:ignore
	if ( $dupe ) {
		$back( 'busy' );
	}

	// Serialise the capacity check + insert for this date/slot.
	$lock = 'lhc_consult_' . md5( get_current_blog_id() . $date . $slot );
	if ( ! $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 10)', $lock ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$back( 'full' );
	}
	$left = lhc_booking_availability( $date );
	if ( empty( $left[ $slot ] ) ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$back( 'full' );
	}
	$now = current_time( 'mysql', true );
	$ok  = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$table,
		array(
			'user_id'      => get_current_user_id(),
			'name'         => $name,
			'email'        => $email,
			'phone'        => $phone,
			'consult_date' => $date,
			'slot'         => $slot,
			'format'       => $fmt,
			'stage'        => $stage,
			'focus'        => implode( ',', $focus ),
			'notes'        => $notes,
			'status'       => 'new',
			'created_at'   => $now,
			'updated_at'   => $now,
		)
	);
	$id = (int) $wpdb->insert_id;
	$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( ! $ok || ! $id ) {
		$back( 'error' );
	}

	$row     = lhc_get_consult( $id );
	$summary = lhc_booking_summary_html( $row );

	lhc_send_mail(
		get_option( 'admin_email' ),
		/* translators: %s: customer name */
		sprintf( __( 'New safety consult request from %s', 'lullhaven-core' ), $name ),
		__( 'New consult request', 'lullhaven-core' ),
		$summary . '<p><a href="' . esc_url( lhc_consult_admin_url( $id ) ) . '">' . esc_html__( 'Open in dashboard to confirm', 'lullhaven-core' ) . '</a></p>'
	);
	lhc_send_mail(
		$email,
		/* translators: %s: site name */
		sprintf( __( 'We got your safety consult request — %s', 'lullhaven-core' ), get_bloginfo( 'name' ) ),
		__( 'Your consult request', 'lullhaven-core' ),
		/* translators: %s: customer first name */
		'<p>' . esc_html( sprintf( __( 'Hi %s, thanks for reaching out! Here’s what you requested. We’ll confirm the exact time within one business day.', 'lullhaven-core' ), strtok( $name, ' ' ) ) ) . '</p>' . $summary
	);

	/**
	 * Fires after a consult request is stored.
	 *
	 * @param int   $id  Row ID.
	 * @param array $row Row data.
	 */
	do_action( 'lhc_consult_booked', $id, $row );
	$back( 'sent' );
}
add_action( 'admin_post_lh_book_consult', 'lhc_handle_booking' );
add_action( 'admin_post_nopriv_lh_book_consult', 'lhc_handle_booking' );

/**
 * Fetch one consult row.
 *
 * @param int $id Row ID.
 * @return array|null
 */
function lhc_get_consult( $id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . lhc_table( 'consults' ) . ' WHERE id = %d', $id ), ARRAY_A ); // phpcs:ignore
}

/**
 * Admin URL for one consult.
 *
 * @param int $id Row ID.
 * @return string
 */
function lhc_consult_admin_url( $id = 0 ) {
	$args = array( 'page' => 'lhc-consults' );
	if ( $id ) {
		$args['consult'] = (int) $id;
	}
	return add_query_arg( $args, admin_url( 'admin.php' ) );
}

/**
 * Human label for an option value.
 *
 * @param string $group Option group.
 * @param string $key   Value.
 * @return string
 */
function lhc_booking_label( $group, $key ) {
	$opts = lhc_booking_options();
	return isset( $opts[ $group ][ $key ] ) ? $opts[ $group ][ $key ] : (string) $key;
}

/**
 * Booking details table (email + admin + account).
 *
 * @param array $row Consult row.
 * @return string
 */
function lhc_booking_summary_html( $row ) {
	if ( ! $row ) {
		return '';
	}
	$focus = array_map(
		function ( $f ) {
			return lhc_booking_label( 'focus', $f );
		},
		array_filter( explode( ',', (string) $row['focus'] ) )
	);
	$rows  = array(
		__( 'Name', 'lullhaven-core' )        => $row['name'],
		__( 'Email', 'lullhaven-core' )       => $row['email'],
		__( 'Phone', 'lullhaven-core' )       => $row['phone'],
		__( 'Date', 'lullhaven-core' )        => date_i18n( get_option( 'date_format' ), strtotime( $row['consult_date'] ) ),
		__( 'Time window', 'lullhaven-core' ) => lhc_booking_label( 'slot', $row['slot'] ),
		__( 'Format', 'lullhaven-core' )      => lhc_booking_label( 'format', $row['format'] ),
		__( 'Stage', 'lullhaven-core' )       => lhc_booking_label( 'stage', $row['stage'] ),
		__( 'Help with', 'lullhaven-core' )   => implode( ', ', $focus ),
		__( 'Notes', 'lullhaven-core' )       => $row['notes'],
	);
	$html  = '<table cellspacing="0" cellpadding="6" style="width:100%;border-collapse:collapse;border:1px solid #e7e0d4">';
	foreach ( $rows as $k => $v ) {
		if ( '' === (string) $v ) {
			continue;
		}
		$html .= '<tr><th style="text-align:left;border:1px solid #e7e0d4;width:35%">' . esc_html( $k ) . '</th><td style="border:1px solid #e7e0d4">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/**
 * Status pill.
 *
 * @param string $status Status key.
 * @return string
 */
function lhc_consult_status_pill( $status ) {
	$colors = array(
		'new'       => '#d9694a',
		'confirmed' => '#24564f',
		'completed' => '#5e6b69',
		'cancelled' => '#999',
	);
	return sprintf(
		'<span class="lh-pill" style="display:inline-block;padding:2px 10px;border-radius:99px;color:#fff;font-size:12px;font-weight:700;background:%s">%s</span>',
		esc_attr( isset( $colors[ $status ] ) ? $colors[ $status ] : '#999' ),
		esc_html( lhc_booking_label( 'status', $status ) )
	);
}

/**
 * Change a consult's status, emailing the parent where it matters.
 *
 * @param int    $id     Row ID.
 * @param string $status New status.
 * @param array  $extra  Optional confirmed_time / meeting_link / admin_note.
 * @return bool
 */
function lhc_update_consult( $id, $status, $extra = array() ) {
	global $wpdb;
	$row = lhc_get_consult( $id );
	if ( ! $row || ! isset( lhc_booking_options()['status'][ $status ] ) ) {
		return false;
	}
	$data = array_merge(
		array_intersect_key( $extra, array_flip( array( 'confirmed_time', 'meeting_link', 'admin_note' ) ) ),
		array(
			'status'     => $status,
			'updated_at' => current_time( 'mysql', true ),
		)
	);
	$wpdb->update( lhc_table( 'consults' ), $data, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$new = lhc_get_consult( $id );

	if ( 'confirmed' === $status && 'confirmed' !== $row['status'] ) {
		$body = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s, your free nursery safety consult is confirmed.', 'lullhaven-core' ), strtok( $new['name'], ' ' ) ) ) . '</p>';
		if ( $new['confirmed_time'] ) {
			$body .= '<p style="font-size:18px"><strong>' . esc_html( $new['confirmed_time'] ) . '</strong></p>';
		}
		if ( $new['meeting_link'] ) {
			$body .= '<p>' . ( wp_http_validate_url( $new['meeting_link'] ) ? '<a href="' . esc_url( $new['meeting_link'] ) . '">' . esc_html__( 'Join the call', 'lullhaven-core' ) . '</a>' : esc_html( $new['meeting_link'] ) ) . '</p>';
		}
		$body .= '<p>' . esc_html__( 'Tip: have your phone camera ready to show us the nursery, stairs and any furniture you’d like checked.', 'lullhaven-core' ) . '</p>';
		$body .= lhc_booking_summary_html( $new );
		lhc_send_mail( $new['email'], __( 'Your safety consult is confirmed', 'lullhaven-core' ), __( 'You’re booked in!', 'lullhaven-core' ), $body );
	} elseif ( 'cancelled' === $status && 'cancelled' !== $row['status'] ) {
		lhc_send_mail(
			$new['email'],
			__( 'Your safety consult was cancelled', 'lullhaven-core' ),
			__( 'Consult cancelled', 'lullhaven-core' ),
			'<p>' . esc_html__( 'Your consult request below has been cancelled. You’re welcome to book a new time whenever suits you.', 'lullhaven-core' ) . '</p>' . lhc_booking_summary_html( $new ) . '<p><a href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Book a new time', 'lullhaven-core' ) . '</a></p>'
		);
	}
	return true;
}

/* --------------------------------------------------------------------------
 * My account → Safety consults
 * ------------------------------------------------------------------------ */

add_action(
	'init',
	function () {
		add_rewrite_endpoint( 'safety-consults', EP_ROOT | EP_PAGES );
	}
);

add_filter(
	'woocommerce_get_query_vars',
	function ( $vars ) {
		$vars['safety-consults'] = 'safety-consults';
		return $vars;
	}
);

add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$out = array();
		foreach ( $items as $key => $label ) {
			if ( 'customer-logout' === $key ) {
				$out['safety-consults'] = __( 'Safety consults', 'lullhaven-core' );
			}
			$out[ $key ] = $label;
		}
		if ( ! isset( $out['safety-consults'] ) ) {
			$out['safety-consults'] = __( 'Safety consults', 'lullhaven-core' );
		}
		return $out;
	}
);

add_filter(
	'woocommerce_endpoint_safety-consults_title',
	function () {
		return __( 'Safety consults', 'lullhaven-core' );
	}
);

/**
 * Consults owned by a user (by account or by their email).
 *
 * @param WP_User $user User.
 * @return array
 */
function lhc_user_consults( $user ) {
	global $wpdb;
	return $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare( 'SELECT * FROM ' . lhc_table( 'consults' ) . ' WHERE user_id = %d OR email = %s ORDER BY consult_date DESC, id DESC LIMIT 50', $user->ID, $user->user_email ), // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		ARRAY_A
	);
}

add_action(
	'woocommerce_account_safety-consults_endpoint',
	function () {
		$user  = wp_get_current_user();
		$rows  = lhc_user_consults( $user );
		$state = isset( $_GET['lh_consult'] ) ? sanitize_key( wp_unslash( $_GET['lh_consult'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'cancelled' === $state ) {
			wc_print_notice( __( 'Your consult was cancelled.', 'lullhaven-core' ), 'success' );
		}
		echo '<p>' . esc_html__( 'Free 20-minute video or phone calls with a Lullhaven safety specialist.', 'lullhaven-core' ) . ' <a class="button" href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Book a consult', 'lullhaven-core' ) . '</a></p>';
		if ( ! $rows ) {
			echo '<p class="lh-empty">' . esc_html__( 'You haven’t booked a consult yet.', 'lullhaven-core' ) . '</p>';
			return;
		}
		$today = wp_date( 'Y-m-d' );
		echo '<table class="shop_table shop_table_responsive lh-consults-table"><thead><tr>';
		foreach ( array( __( 'Date', 'lullhaven-core' ), __( 'Time', 'lullhaven-core' ), __( 'Format', 'lullhaven-core' ), __( 'Status', 'lullhaven-core' ), '' ) as $h ) {
			echo '<th>' . esc_html( $h ) . '</th>';
		}
		echo '</tr></thead><tbody>';
		foreach ( $rows as $r ) {
			$time = $r['confirmed_time'] ? $r['confirmed_time'] : lhc_booking_label( 'slot', $r['slot'] );
			echo '<tr>';
			echo '<td data-title="' . esc_attr__( 'Date', 'lullhaven-core' ) . '">' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $r['consult_date'] ) ) ) . '</td>';
			echo '<td data-title="' . esc_attr__( 'Time', 'lullhaven-core' ) . '">' . esc_html( $time );
			if ( 'confirmed' === $r['status'] && $r['meeting_link'] && wp_http_validate_url( $r['meeting_link'] ) ) {
				echo '<br><a href="' . esc_url( $r['meeting_link'] ) . '">' . esc_html__( 'Join the call', 'lullhaven-core' ) . '</a>';
			}
			echo '</td>';
			echo '<td data-title="' . esc_attr__( 'Format', 'lullhaven-core' ) . '">' . esc_html( lhc_booking_label( 'format', $r['format'] ) ) . '</td>';
			echo '<td data-title="' . esc_attr__( 'Status', 'lullhaven-core' ) . '">' . lhc_consult_status_pill( $r['status'] ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<td>';
			if ( in_array( $r['status'], array( 'new', 'confirmed' ), true ) && $r['consult_date'] >= $today ) {
				echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="return confirm(\'' . esc_js( __( 'Cancel this consult?', 'lullhaven-core' ) ) . '\');">';
				echo '<input type="hidden" name="action" value="lh_cancel_consult"><input type="hidden" name="consult" value="' . esc_attr( $r['id'] ) . '">';
				wp_nonce_field( 'lh_cancel_consult_' . $r['id'] );
				echo '<button type="submit" class="button lh-btn--ghost">' . esc_html__( 'Cancel', 'lullhaven-core' ) . '</button></form>';
			}
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}
);

add_action(
	'admin_post_lh_cancel_consult',
	function () {
		$id   = isset( $_POST['consult'] ) ? absint( $_POST['consult'] ) : 0;
		$user = wp_get_current_user();
		$row  = $id ? lhc_get_consult( $id ) : null;
		check_admin_referer( 'lh_cancel_consult_' . $id );
		if ( ! $row || ! $user->exists() || ( (int) $row['user_id'] !== $user->ID && strtolower( $row['email'] ) !== strtolower( $user->user_email ) ) ) {
			wp_die( esc_html__( 'That consult could not be found.', 'lullhaven-core' ), 403 );
		}
		if ( in_array( $row['status'], array( 'new', 'confirmed' ), true ) ) {
			lhc_update_consult( $id, 'cancelled', array( 'admin_note' => trim( $row['admin_note'] . "\n" . __( 'Cancelled by the parent from My account.', 'lullhaven-core' ) ) ) );
		}
		wp_safe_redirect( add_query_arg( 'lh_consult', 'cancelled', wc_get_account_endpoint_url( 'safety-consults' ) ) );
		exit;
	}
);
