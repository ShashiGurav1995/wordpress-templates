<?php
/**
 * Free nursery safety consult booking.
 *
 * [lullhaven_booking] renders a request form. Requests are stored in the
 * {prefix}lh_consults table. Each date + time window has a capacity (default 2), full
 * windows are disabled live via a REST endpoint, and a MySQL named lock stops two
 * parents grabbing the last place at once. The team gets an email, the parent gets a
 * receipt with a private "manage" link (view / cancel), and logged-in parents see their
 * consults under My Account → Safety consults. Status changes made in
 * Lullhaven → Safety consults email the parent.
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
 * Booking settings (editable under Lullhaven → Safety consults → Settings).
 *
 * @return array{capacity:int,closed:int[],lead_days:int,horizon:int}
 */
function lhc_booking_settings() {
	$s = wp_parse_args(
		(array) get_option( 'lhc_booking_settings', array() ),
		array(
			'capacity'  => 2,
			'closed'    => array(), // ISO weekday numbers 1 (Mon) … 7 (Sun).
			'lead_days' => 1,
			'horizon'   => 60,
		)
	);
	$s['capacity']  = max( 1, (int) $s['capacity'] );
	$s['closed']    = array_map( 'intval', (array) $s['closed'] );
	$s['lead_days'] = max( 0, (int) $s['lead_days'] );
	$s['horizon']   = max( 7, (int) $s['horizon'] );
	return $s;
}

/**
 * Is a date bookable at all (range + open weekday)?
 *
 * @param string $date Y-m-d.
 * @return bool
 */
function lhc_booking_date_open( $date ) {
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return false;
	}
	$s   = lhc_booking_settings();
	$tz  = wp_timezone();
	$day = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, $tz );
	if ( ! $day || $day->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	$today = new DateTimeImmutable( 'today', $tz );
	$min   = $today->modify( '+' . $s['lead_days'] . ' days' );
	$max   = $today->modify( '+' . $s['horizon'] . ' days' );
	if ( $day < $min || $day > $max ) {
		return false;
	}
	return ! in_array( (int) $day->format( 'N' ), $s['closed'], true );
}

/**
 * Remaining places per time window on a date.
 *
 * @param string $date Y-m-d.
 * @return array slot => remaining (0 when closed/full).
 */
function lhc_consult_availability( $date ) {
	global $wpdb;
	$opts = lhc_booking_options();
	$out  = array_fill_keys( array_keys( $opts['slot'] ), 0 );
	if ( ! lhc_db_ready() || ! lhc_booking_date_open( $date ) ) {
		return $out;
	}
	$cap   = lhc_booking_settings()['capacity'];
	$taken = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			'SELECT slot, COUNT(*) AS n FROM ' . lhc_table( 'consults' ) . " WHERE consult_date = %s AND status IN ('new','confirmed') GROUP BY slot", // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$date
		),
		OBJECT_K
	);
	foreach ( $out as $slot => $n ) {
		$out[ $slot ] = max( 0, $cap - ( isset( $taken[ $slot ] ) ? (int) $taken[ $slot ]->n : 0 ) );
	}
	return $out;
}

/**
 * REST: GET lullhaven/v1/consult-slots?date=YYYY-MM-DD
 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'lullhaven/v1',
			'/consult-slots',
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
					$date = (string) $req->get_param( 'date' );
					return rest_ensure_response(
						array(
							'date'  => $date,
							'open'  => lhc_booking_date_open( $date ),
							'slots' => lhc_consult_availability( $date ),
						)
					);
				},
			)
		);
	}
);

/**
 * Fetch one consult row.
 *
 * @param string $field id|token.
 * @param mixed  $value Value.
 * @return object|null
 */
function lhc_get_consult( $field, $value ) {
	global $wpdb;
	if ( ! lhc_db_ready() || ! in_array( $field, array( 'id', 'token' ), true ) ) {
		return null;
	}
	$fmt = 'id' === $field ? '%d' : '%s';
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . lhc_table( 'consults' ) . " WHERE {$field} = {$fmt}", $value ) ); // phpcs:ignore
}

/**
 * Private manage URL for a consult (works for guests).
 *
 * @param object $row Consult row.
 * @return string
 */
function lhc_consult_manage_url( $row ) {
	return add_query_arg( 'lh_consult', $row->token, lhc_booking_page_url() ) . '#book';
}

/**
 * Shortcode: [lullhaven_booking]
 *
 * @return string
 */
function lhc_booking_shortcode() {
	$opts = lhc_booking_options();
	$set  = lhc_booking_settings();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$status = isset( $_GET['lh_booking'] ) ? sanitize_key( wp_unslash( $_GET['lh_booking'] ) ) : '';
	$token  = isset( $_GET['lh_consult'] ) ? sanitize_key( wp_unslash( $_GET['lh_consult'] ) ) : '';
	// phpcs:enable
	$tz   = wp_timezone();
	$min  = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+' . $set['lead_days'] . ' days' )->format( 'Y-m-d' );
	$max  = ( new DateTimeImmutable( 'today', $tz ) )->modify( '+' . $set['horizon'] . ' days' )->format( 'Y-m-d' );
	$user = wp_get_current_user();

	wp_enqueue_script( 'lullhaven-forms', LHC_URL . 'assets/forms.js', array(), LHC_VERSION, true );
	wp_localize_script(
		'lullhaven-forms',
		'lhcForms',
		array(
			'slotsUrl' => esc_url_raw( rest_url( 'lullhaven/v1/consult-slots' ) ),
			'i18n'     => array(
				'full'   => __( 'full', 'lullhaven-core' ),
				/* translators: %d: places left */
				'left'   => __( '%d left', 'lullhaven-core' ),
				'closed' => __( 'We don’t hold consults on that day — please pick another date.', 'lullhaven-core' ),
				'none'   => __( 'That day is fully booked — please pick another date.', 'lullhaven-core' ),
			),
		)
	);

	$row = $token ? lhc_get_consult( 'token', $token ) : null;

	ob_start();
	?>
	<div class="lh-booking" id="book">
		<?php if ( $row ) : ?>
			<?php echo lhc_consult_manage_panel( $row, $status ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php elseif ( 'sent' === $status ) : ?>
			<div class="lh-alert lh-alert--success" role="status">
				<?php echo lhc_icon( 'check' ); // phpcs:ignore ?>
				<div>
					<strong><?php esc_html_e( 'Request received — thank you!', 'lullhaven-core' ); ?></strong>
					<p><?php esc_html_e( 'We’ve emailed you a copy. A Lullhaven safety specialist will confirm your time within one business day.', 'lullhaven-core' ); ?></p>
				</div>
			</div>
		<?php elseif ( 'full' === $status ) : ?>
			<div class="lh-alert lh-alert--error" role="alert"><p><?php esc_html_e( 'Sorry — someone just took the last place in that time window. Please choose another window or date.', 'lullhaven-core' ); ?></p></div>
		<?php elseif ( 'slow' === $status ) : ?>
			<div class="lh-alert lh-alert--error" role="alert"><p><?php esc_html_e( 'You’ve sent a few requests in a short time. Please wait a few minutes and try again, or email us.', 'lullhaven-core' ); ?></p></div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="lh-alert lh-alert--error" role="alert">
				<p><?php esc_html_e( 'Please check the highlighted fields — we need your name, a valid email, a date and a time window.', 'lullhaven-core' ); ?></p>
			</div>
		<?php elseif ( 'nolink' === $status ) : ?>
			<div class="lh-alert lh-alert--error" role="alert"><p><?php esc_html_e( 'That consult link is no longer valid. You can book a new consult below.', 'lullhaven-core' ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $row ) : ?>
		<form class="lh-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-lh-booking>
			<input type="hidden" name="action" value="lh_book_consult">
			<input type="hidden" name="lh_return" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'lh_book_consult', 'lh_booking_nonce' ); ?>
			<p class="lh-hp" aria-hidden="true"><label>Leave empty<input type="text" name="lh_website" tabindex="-1" autocomplete="off"></label></p>

			<div class="lh-form__grid">
				<p class="lh-field">
					<label for="lh_name"><?php esc_html_e( 'Your name', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_name" name="lh_name" type="text" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_email"><?php esc_html_e( 'Email', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<input id="lh_email" name="lh_email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
				</p>
				<p class="lh-field">
					<label for="lh_phone"><?php esc_html_e( 'Phone (optional)', 'lullhaven-core' ); ?></label>
					<input id="lh_phone" name="lh_phone" type="tel" maxlength="40" autocomplete="tel">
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
					<input id="lh_date" name="lh_date" type="date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" aria-describedby="lh_date_note">
					<small id="lh_date_note" class="lh-field__note" data-lh-date-note aria-live="polite"></small>
				</p>
				<p class="lh-field">
					<label for="lh_slot"><?php esc_html_e( 'Time window', 'lullhaven-core' ); ?> <span aria-hidden="true">*</span></label>
					<select id="lh_slot" name="lh_slot" required data-lh-slot>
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
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'lullhaven_booking', 'lhc_booking_shortcode' );

/**
 * "Your consult" panel shown via the private manage link.
 *
 * @param object $row    Consult row.
 * @param string $status Flash state.
 * @return string
 */
function lhc_consult_manage_panel( $row, $status ) {
	$opts       = lhc_booking_options();
	$cancelable = in_array( $row->status, array( 'new', 'confirmed' ), true ) && $row->consult_date >= wp_date( 'Y-m-d' );
	ob_start();
	if ( 'sent' === $status ) {
		echo '<div class="lh-alert lh-alert--success" role="status">' . lhc_icon( 'check' ) . '<div><strong>' . esc_html__( 'Request received — thank you!', 'lullhaven-core' ) . '</strong><p>' . esc_html__( 'We’ve emailed you a copy with this link. A safety specialist will confirm your time within one business day.', 'lullhaven-core' ) . '</p></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} elseif ( 'cancelled' === $status ) {
		echo '<div class="lh-alert lh-alert--neutral" role="status"><p>' . esc_html__( 'Your consult has been cancelled. You’re welcome to book again any time.', 'lullhaven-core' ) . '</p></div>';
	}
	?>
	<div class="lh-consult-card">
		<p class="lh-consult-card__status lh-status lh-status--<?php echo esc_attr( $row->status ); ?>"><?php echo esc_html( isset( $opts['status'][ $row->status ] ) ? $opts['status'][ $row->status ] : $row->status ); ?></p>
		<h3><?php esc_html_e( 'Your free safety consult', 'lullhaven-core' ); ?></h3>
		<?php echo lhc_booking_summary_html( $row ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( 'confirmed' === $row->status && $row->meeting_link ) : ?>
			<p><?php echo wp_http_validate_url( $row->meeting_link ) ? '<a class="button lh-btn lh-btn--primary" href="' . esc_url( $row->meeting_link ) . '">' . esc_html__( 'Join the call', 'lullhaven-core' ) . '</a>' : esc_html( $row->meeting_link ); ?></p>
		<?php endif; ?>
		<div class="lh-consult-card__actions">
			<?php if ( $cancelable ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Cancel this consult?', 'lullhaven-core' ) ); ?>');">
					<input type="hidden" name="action" value="lh_cancel_consult">
					<input type="hidden" name="token" value="<?php echo esc_attr( $row->token ); ?>">
					<button type="submit" class="button lh-btn lh-btn--ghost"><?php esc_html_e( 'Cancel this consult', 'lullhaven-core' ); ?></button>
				</form>
			<?php endif; ?>
			<a class="button lh-btn" href="<?php echo esc_url( lhc_booking_page_url() ); ?>#book"><?php esc_html_e( 'Book another consult', 'lullhaven-core' ); ?></a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Handle the booking form.
 */
function lhc_handle_booking() {
	global $wpdb;
	$redirect = lhc_form_return_url();
	$back     = function ( $state, $token = '' ) use ( $redirect ) {
		$url = add_query_arg( 'lh_booking', $state, remove_query_arg( array( 'lh_booking', 'lh_consult' ), $redirect ) );
		if ( $token ) {
			$url = add_query_arg( 'lh_consult', $token, $url );
		}
		wp_safe_redirect( $url . '#book' );
		exit;
	};

	if ( ! isset( $_POST['lh_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['lh_booking_nonce'] ) ), 'lh_book_consult' ) ) {
		$back( 'error' );
	}
	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['lh_website'] ) ) {
		$back( 'sent' );
	}
	if ( ! lhc_db_ready() ) {
		$back( 'error' );
	}

	$opts  = lhc_booking_options();
	$pick  = function ( $key, $list, $fallback ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return isset( $list[ $v ] ) ? $v : $fallback;
	};
	$name  = isset( $_POST['lh_name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['lh_name'] ) ), 0, 120 ) : '';
	$email = isset( $_POST['lh_email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['lh_email'] ) ) ) : '';
	$phone = isset( $_POST['lh_phone'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['lh_phone'] ) ), 0, 40 ) : '';
	$date  = isset( $_POST['lh_date'] ) ? sanitize_text_field( wp_unslash( $_POST['lh_date'] ) ) : '';
	$notes = isset( $_POST['lh_notes'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['lh_notes'] ) ), 0, 2000 ) : '';
	$focus = isset( $_POST['lh_focus'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['lh_focus'] ) ), array_keys( $opts['focus'] ) ) ) : array();
	$slot  = $pick( 'lh_slot', $opts['slot'], '' );
	$fmt   = $pick( 'lh_format', $opts['format'], 'video' );
	$stage = $pick( 'lh_stage', $opts['stage'], 'expecting' );

	if ( '' === $name || ! is_email( $email ) || ! lhc_booking_date_open( $date ) || '' === $slot || empty( $_POST['lh_consent'] ) ) {
		$back( 'error' );
	}
	if ( lhc_rate_limited( 'consult', 4, 900 ) ) {
		$back( 'slow' );
	}

	// Serialise bookings for this date+window so two requests can't both take the last place.
	$lock = 'lhc_consult_' . md5( $date . $slot );
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$avail = lhc_consult_availability( $date );
	if ( empty( $avail[ $slot ] ) ) {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$back( 'full' );
	}
	$now   = current_time( 'mysql', true );
	$token = wp_generate_password( 32, false );
	$ok    = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		lhc_table( 'consults' ),
		array(
			'token'        => $token,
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
			'admin_note'   => '',
			'ip_hash'      => lhc_ip_hash(),
			'created_at'   => $now,
			'updated_at'   => $now,
		)
	);
	$id    = (int) $wpdb->insert_id;
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( ! $ok ) {
		$back( 'error' );
	}

	$row     = lhc_get_consult( 'id', $id );
	$summary = lhc_booking_summary_html( $row );

	lhc_send_mail(
		get_option( 'admin_email' ),
		/* translators: %s: customer name */
		sprintf( __( 'New safety consult request from %s', 'lullhaven-core' ), $name ),
		__( 'New consult request', 'lullhaven-core' ),
		$summary . '<p><a href="' . esc_url( admin_url( 'admin.php?page=lullhaven-consults&view=' . $id ) ) . '">' . esc_html__( 'Open in dashboard to confirm', 'lullhaven-core' ) . '</a></p>'
	);
	lhc_send_mail(
		$email,
		/* translators: %s: site name */
		sprintf( __( 'We got your safety consult request — %s', 'lullhaven-core' ), get_bloginfo( 'name' ) ),
		__( 'Your consult request', 'lullhaven-core' ),
		/* translators: %s: customer first name */
		'<p>' . esc_html( sprintf( __( 'Hi %s, thanks for reaching out! Here’s what you requested. We’ll confirm the exact time within one business day.', 'lullhaven-core' ), strtok( $name, ' ' ) ) ) . '</p>' . $summary
		. '<p><a href="' . esc_url( lhc_consult_manage_url( $row ) ) . '">' . esc_html__( 'View or cancel your consult', 'lullhaven-core' ) . '</a></p>'
	);

	/**
	 * Fires after a consult request is stored.
	 *
	 * @param object $row Consult row.
	 */
	do_action( 'lhc_consult_booked', $row );

	$back( 'sent', $token );
}
add_action( 'admin_post_lh_book_consult', 'lhc_handle_booking' );
add_action( 'admin_post_nopriv_lh_book_consult', 'lhc_handle_booking' );

/**
 * Parent cancels via their private link (or from My Account).
 */
function lhc_handle_cancel_consult() {
	$token = isset( $_POST['token'] ) ? sanitize_key( wp_unslash( $_POST['token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the 32-char token is the capability.
	$row   = $token ? lhc_get_consult( 'token', $token ) : null;
	$url   = lhc_booking_page_url();
	if ( ! $row ) {
		wp_safe_redirect( add_query_arg( 'lh_booking', 'nolink', $url ) . '#book' );
		exit;
	}
	if ( in_array( $row->status, array( 'new', 'confirmed' ), true ) ) {
		lhc_update_consult_status( $row, 'cancelled', array(), 'customer' );
	}
	$return = wp_get_raw_referer();
	if ( $return && false !== strpos( $return, 'safety-consults' ) ) {
		wp_safe_redirect( $return );
		exit;
	}
	wp_safe_redirect( add_query_arg( array( 'lh_consult' => $row->token, 'lh_booking' => 'cancelled' ), $url ) . '#book' );
	exit;
}
add_action( 'admin_post_lh_cancel_consult', 'lhc_handle_cancel_consult' );
add_action( 'admin_post_nopriv_lh_cancel_consult', 'lhc_handle_cancel_consult' );

/**
 * Change a consult's status (and optional fields) and send the matching email.
 *
 * @param object $row    Consult row (before the change).
 * @param string $status New status.
 * @param array  $fields Extra columns: confirmed_time, meeting_link, admin_note.
 * @param string $by     admin|customer.
 * @return bool
 */
function lhc_update_consult_status( $row, $status, $fields = array(), $by = 'admin' ) {
	global $wpdb;
	$opts = lhc_booking_options();
	if ( ! isset( $opts['status'][ $status ] ) ) {
		return false;
	}
	$data = array_merge(
		array_intersect_key( $fields, array_flip( array( 'confirmed_time', 'meeting_link', 'admin_note' ) ) ),
		array(
			'status'     => $status,
			'updated_at' => current_time( 'mysql', true ),
		)
	);
	$wpdb->update( lhc_table( 'consults' ), $data, array( 'id' => $row->id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$new = lhc_get_consult( 'id', $row->id );

	if ( $status === $row->status ) {
		return true;
	}
	$first = strtok( $new->name, ' ' );
	if ( 'confirmed' === $status ) {
		$body = '<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s, your free nursery safety consult is confirmed.', 'lullhaven-core' ), $first ) ) . '</p>';
		if ( $new->confirmed_time ) {
			$body .= '<p style="font-size:18px"><strong>' . esc_html( $new->confirmed_time ) . '</strong></p>';
		}
		if ( $new->meeting_link ) {
			$body .= '<p>' . ( wp_http_validate_url( $new->meeting_link ) ? '<a href="' . esc_url( $new->meeting_link ) . '">' . esc_html__( 'Join the call', 'lullhaven-core' ) . '</a>' : esc_html( $new->meeting_link ) ) . '</p>';
		}
		$body .= '<p>' . esc_html__( 'Tip: have your phone camera ready to show us the nursery, stairs and any furniture you’d like checked.', 'lullhaven-core' ) . '</p>';
		$body .= lhc_booking_summary_html( $new );
		$body .= '<p><a href="' . esc_url( lhc_consult_manage_url( $new ) ) . '">' . esc_html__( 'Need to cancel? Manage your consult', 'lullhaven-core' ) . '</a></p>';
		lhc_send_mail( $new->email, __( 'Your safety consult is confirmed', 'lullhaven-core' ), __( 'You’re booked in!', 'lullhaven-core' ), $body );
	} elseif ( 'cancelled' === $status && 'customer' === $by ) {
		lhc_send_mail(
			get_option( 'admin_email' ),
			/* translators: %s: customer name */
			sprintf( __( 'Consult cancelled by %s', 'lullhaven-core' ), $new->name ),
			__( 'Consult cancelled', 'lullhaven-core' ),
			lhc_booking_summary_html( $new )
		);
	} elseif ( 'cancelled' === $status ) {
		lhc_send_mail(
			$new->email,
			__( 'Your safety consult has been cancelled', 'lullhaven-core' ),
			__( 'Consult cancelled', 'lullhaven-core' ),
			'<p>' . esc_html( sprintf( /* translators: %s: first name */ __( 'Hi %s, we’ve had to cancel this consult. Please book a new time that suits you — we’re sorry for the change.', 'lullhaven-core' ), $first ) ) . '</p>' . lhc_booking_summary_html( $new )
			. '<p><a href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Book a new time', 'lullhaven-core' ) . '</a></p>'
		);
	}
	do_action( 'lhc_consult_status_changed', $new, $row->status, $by );
	return true;
}

/**
 * Booking details table (email, manage page and admin).
 *
 * @param object|int $row Consult row or ID.
 * @return string
 */
function lhc_booking_summary_html( $row ) {
	if ( is_numeric( $row ) ) {
		$row = lhc_get_consult( 'id', (int) $row );
	}
	if ( ! $row ) {
		return '';
	}
	$opts  = lhc_booking_options();
	$label = function ( $group, $key ) use ( $opts ) {
		return isset( $opts[ $group ][ $key ] ) ? $opts[ $group ][ $key ] : $key;
	};
	$focus = array_filter( explode( ',', (string) $row->focus ) );
	$focus = array_map(
		function ( $f ) use ( $label ) {
			return $label( 'focus', $f );
		},
		$focus
	);
	$rows  = array(
		__( 'Name', 'lullhaven-core' )           => $row->name,
		__( 'Email', 'lullhaven-core' )          => $row->email,
		__( 'Phone', 'lullhaven-core' )          => $row->phone,
		__( 'Date', 'lullhaven-core' )           => $row->consult_date ? date_i18n( get_option( 'date_format' ), strtotime( $row->consult_date ) ) : '',
		__( 'Time window', 'lullhaven-core' )    => $label( 'slot', $row->slot ),
		__( 'Confirmed time', 'lullhaven-core' ) => $row->confirmed_time,
		__( 'Format', 'lullhaven-core' )         => $label( 'format', $row->format ),
		__( 'Stage', 'lullhaven-core' )          => $label( 'stage', $row->stage ),
		__( 'Help with', 'lullhaven-core' )      => implode( ', ', $focus ),
		__( 'Notes', 'lullhaven-core' )          => $row->notes,
	);
	$html = '<table class="lh-summary" cellspacing="0" cellpadding="6" style="width:100%;border-collapse:collapse;border:1px solid #e7e0d4">';
	foreach ( $rows as $k => $v ) {
		if ( '' === (string) $v ) {
			continue;
		}
		$html .= '<tr><th style="text-align:left;border:1px solid #e7e0d4;width:35%">' . esc_html( $k ) . '</th><td style="border:1px solid #e7e0d4">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	}
	return $html . '</table>';
}

/* --------------------------------------------------------------------------
 * My Account → Safety consults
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
		$new = array();
		foreach ( $items as $key => $label ) {
			if ( 'customer-logout' === $key ) {
				$new['safety-consults'] = __( 'Safety consults', 'lullhaven-core' );
			}
			$new[ $key ] = $label;
		}
		return $new;
	}
);

add_filter(
	'woocommerce_endpoint_safety-consults_title',
	function () {
		return __( 'Safety consults', 'lullhaven-core' );
	}
);

add_action(
	'woocommerce_account_safety-consults_endpoint',
	function () {
		global $wpdb;
		$user = wp_get_current_user();
		$opts = lhc_booking_options();
		$rows = lhc_db_ready() ? $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				'SELECT * FROM ' . lhc_table( 'consults' ) . ' WHERE user_id = %d OR email = %s ORDER BY consult_date DESC, id DESC LIMIT 50', // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				$user->ID,
				strtolower( $user->user_email )
			)
		) : array();
		if ( ! $rows ) {
			echo '<div class="lh-empty"><p>' . esc_html__( 'You haven’t booked a free nursery safety consult yet.', 'lullhaven-core' ) . '</p><p><a class="button lh-btn lh-btn--primary" href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Book a free consult', 'lullhaven-core' ) . '</a></p></div>';
			return;
		}
		echo '<table class="woocommerce-orders-table shop_table shop_table_responsive lh-account-table"><thead><tr><th>' . esc_html__( 'Date', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Time', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Format', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Status', 'lullhaven-core' ) . '</th><th><span class="screen-reader-text">' . esc_html__( 'Actions', 'lullhaven-core' ) . '</span></th></tr></thead><tbody>';
		foreach ( $rows as $r ) {
			$time = $r->confirmed_time ? $r->confirmed_time : ( isset( $opts['slot'][ $r->slot ] ) ? $opts['slot'][ $r->slot ] : $r->slot );
			echo '<tr>';
			echo '<td data-title="' . esc_attr__( 'Date', 'lullhaven-core' ) . '">' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $r->consult_date ) ) ) . '</td>';
			echo '<td data-title="' . esc_attr__( 'Time', 'lullhaven-core' ) . '">' . esc_html( $time ) . '</td>';
			echo '<td data-title="' . esc_attr__( 'Format', 'lullhaven-core' ) . '">' . esc_html( isset( $opts['format'][ $r->format ] ) ? $opts['format'][ $r->format ] : $r->format ) . '</td>';
			echo '<td data-title="' . esc_attr__( 'Status', 'lullhaven-core' ) . '"><span class="lh-status lh-status--' . esc_attr( $r->status ) . '">' . esc_html( isset( $opts['status'][ $r->status ] ) ? $opts['status'][ $r->status ] : $r->status ) . '</span></td>';
			echo '<td><a class="button" href="' . esc_url( lhc_consult_manage_url( $r ) ) . '">' . esc_html__( 'View', 'lullhaven-core' ) . '</a></td>';
			echo '</tr>';
		}
		echo '</tbody></table>';
		echo '<p><a class="button lh-btn lh-btn--primary" href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Book another consult', 'lullhaven-core' ) . '</a></p>';
	}
);

/**
 * Link guest consults to the account when a parent registers with the same email.
 */
add_action(
	'user_register',
	function ( $user_id ) {
		global $wpdb;
		$user = get_userdata( $user_id );
		if ( $user && lhc_db_ready() ) {
			$wpdb->update( lhc_table( 'consults' ), array( 'user_id' => $user_id ), array( 'email' => strtolower( $user->user_email ), 'user_id' => 0 ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->update( lhc_table( 'subscribers' ), array( 'user_id' => $user_id ), array( 'email' => strtolower( $user->user_email ), 'user_id' => 0 ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	}
);
