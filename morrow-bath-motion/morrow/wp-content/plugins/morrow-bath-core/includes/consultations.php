<?php
/**
 * Refill consultations: session types, availability, the booking form
 * ([morrow_consultation]), the slots REST endpoint, emails and cancellation.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The three session types the Refill consultation page describes. */
function morrow_consult_sessions() {
	$s = morrow_settings();
	return array(
		'reset' => array(
			'label'    => __( 'Routine reset', 'morrow-bath-core' ),
			'duration' => 20,
			'price'    => (float) $s['price_reset'],
			'blurb'    => __( 'A focused chat about swaps for what you use every day, with a personalised list afterwards.', 'morrow-bath-core' ),
		),
		'shelf' => array(
			'label'    => __( 'Full shelf edit', 'morrow-bath-core' ),
			'duration' => 40,
			'price'    => (float) $s['price_shelf'],
			'blurb'    => __( 'Walk us through your bathroom cabinet and leave with a gradual plan for finishing what you have.', 'morrow-bath-core' ),
		),
		'gift'  => array(
			'label'    => __( 'Start a refill ritual (gift)', 'morrow-bath-core' ),
			'duration' => 40,
			'price'    => (float) $s['price_gift'],
			'blurb'    => __( 'A practical session for someone else, plus a starter refill set posted to them.', 'morrow-bath-core' ),
		),
	);
}

function morrow_consult_statuses() {
	return array(
		'pending'   => __( 'Requested', 'morrow-bath-core' ),
		'confirmed' => __( 'Confirmed', 'morrow-bath-core' ),
		'completed' => __( 'Completed', 'morrow-bath-core' ),
		'cancelled' => __( 'Cancelled', 'morrow-bath-core' ),
		'no_show'   => __( 'No-show', 'morrow-bath-core' ),
	);
}

function morrow_consult_modes() {
	return array(
		'video'  => __( 'Video call', 'morrow-bath-core' ),
		'phone'  => __( 'Phone call', 'morrow-bath-core' ),
		'studio' => __( 'In the Berkeley studio', 'morrow-bath-core' ),
	);
}

/** Today in the site timezone. */
function morrow_today() {
	return new DateTimeImmutable( 'today', wp_timezone() );
}

/** First and last bookable dates (Y-m-d). */
function morrow_consult_window() {
	$s     = morrow_settings();
	$first = morrow_today()->modify( '+' . max( 0, (int) $s['consult_lead'] ) . ' days' );
	$last  = morrow_today()->modify( '+' . max( 1, (int) $s['consult_horizon'] ) . ' days' );
	return array( $first->format( 'Y-m-d' ), $last->format( 'Y-m-d' ) );
}

function morrow_consult_valid_date( $date ) {
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return false;
	}
	$d = DateTimeImmutable::createFromFormat( '!Y-m-d', $date, wp_timezone() );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	list( $first, $last ) = morrow_consult_window();
	if ( $date < $first || $date > $last ) {
		return false;
	}
	return in_array( (int) $d->format( 'N' ), array_map( 'intval', (array) morrow_setting( 'consult_days' ) ), true );
}

/** Bookings that hold a slot (anything not cancelled). */
function morrow_consult_taken( $date ) {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT time_slot, COUNT(*) AS n FROM {$table} WHERE consult_date = %s AND status IN ('pending','confirmed','completed') GROUP BY time_slot", $date ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$taken = array();
	foreach ( $rows as $row ) {
		$taken[ $row->time_slot ] = (int) $row->n;
	}
	return $taken;
}

/** Slots on a date with places left: array of 'H:i' => places left. */
function morrow_consult_available( $date ) {
	if ( ! morrow_consult_valid_date( $date ) ) {
		return array();
	}
	$cap   = max( 1, (int) morrow_setting( 'consult_capacity' ) );
	$taken = morrow_consult_taken( $date );
	$out   = array();
	foreach ( (array) morrow_setting( 'consult_slots' ) as $slot ) {
		$left = $cap - ( isset( $taken[ $slot ] ) ? $taken[ $slot ] : 0 );
		if ( $left > 0 ) {
			$out[ $slot ] = $left;
		}
	}
	return $out;
}

function morrow_slot_label( $slot ) {
	$t = DateTimeImmutable::createFromFormat( 'H:i', $slot, wp_timezone() );
	return $t ? $t->format( get_option( 'time_format', 'g:i a' ) ) : $slot;
}

function morrow_date_label( $date ) {
	$ts = strtotime( $date . ' 12:00:00' );
	return $ts ? date_i18n( 'l j F Y', $ts ) : $date;
}

/* ------------------------------------------------------------------ REST */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'morrow/v1',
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
					$date  = $req->get_param( 'date' );
					$open  = morrow_consult_valid_date( $date );
					$slots = array();
					foreach ( morrow_consult_available( $date ) as $slot => $left ) {
						$slots[] = array(
							'value' => $slot,
							'label' => morrow_slot_label( $slot ),
							'left'  => $left,
						);
					}
					$res = new WP_REST_Response(
						array(
							'date'  => $date,
							'open'  => $open,
							'slots' => $slots,
						)
					);
					$res->header( 'Cache-Control', 'no-store' );
					return $res;
				},
			)
		);
	}
);

/* ------------------------------------------------------------- shortcode */

add_shortcode( 'morrow_consultation', 'morrow_consult_shortcode' );
function morrow_consult_shortcode() {
	wp_enqueue_script( 'morrow-core' );
	$sessions = morrow_consult_sessions();
	$modes    = morrow_consult_modes();
	$chosen   = isset( $_GET['session'] ) ? sanitize_key( wp_unslash( $_GET['session'] ) ) : 'reset';
	$chosen   = isset( $sessions[ $chosen ] ) ? $chosen : 'reset';
	$user     = wp_get_current_user();
	list( $first, $last ) = morrow_consult_window();
	$days     = array_map( 'intval', (array) morrow_setting( 'consult_days' ) );
	$day_names = array();
	foreach ( $days as $n ) {
		$day_names[] = date_i18n( 'D', strtotime( 'Sunday +' . $n . ' days' ) );
	}

	ob_start();
	echo morrow_form_notice( 'consult' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form class="mb-form mb-consult-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-open-days="<?php echo esc_attr( implode( ',', $days ) ); ?>">
		<?php echo morrow_form_fields( 'morrow_consult' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<fieldset class="mb-sessions">
			<legend><?php esc_html_e( '1. Choose a session', 'morrow-bath-core' ); ?></legend>
			<?php foreach ( $sessions as $key => $s ) : ?>
				<label class="mb-session">
					<input type="radio" name="session_type" value="<?php echo esc_attr( $key ); ?>" <?php checked( $chosen, $key ); ?> required>
					<span>
						<b><?php echo esc_html( $s['label'] ); ?></b>
						<small><?php echo esc_html( sprintf( /* translators: %d minutes */ __( '%d min', 'morrow-bath-core' ), $s['duration'] ) ); ?> · <?php echo esc_html( morrow_money( $s['price'] ) ); ?></small>
					</span>
				</label>
			<?php endforeach; ?>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( '2. Pick a time', 'morrow-bath-core' ); ?></legend>
			<div class="mb-row">
				<label><?php esc_html_e( 'Date', 'morrow-bath-core' ); ?>
					<input type="date" name="consult_date" min="<?php echo esc_attr( $first ); ?>" max="<?php echo esc_attr( $last ); ?>" required>
				</label>
				<label><?php esc_html_e( 'Time', 'morrow-bath-core' ); ?>
					<select name="time_slot" required>
						<option value=""><?php esc_html_e( 'Choose a date first', 'morrow-bath-core' ); ?></option>
						<?php foreach ( (array) morrow_setting( 'consult_slots' ) as $slot ) : ?>
							<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( morrow_slot_label( $slot ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</div>
			<p class="mb-hint mb-slot-hint" aria-live="polite"><?php echo esc_html( sprintf( /* translators: 1: weekdays, 2: timezone */ __( 'Sessions run %1$s. Times are %2$s.', 'morrow-bath-core' ), implode( ', ', $day_names ), wp_timezone_string() ) ); ?></p>
			<div class="mb-row">
				<label><?php esc_html_e( 'How should we meet?', 'morrow-bath-core' ); ?>
					<select name="contact_mode">
						<?php foreach ( $modes as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</div>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( '3. About you', 'morrow-bath-core' ); ?></legend>
			<div class="mb-row">
				<label><?php esc_html_e( 'Name', 'morrow-bath-core' ); ?>
					<input type="text" name="name" maxlength="120" autocomplete="name" required value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>">
				</label>
				<label><?php esc_html_e( 'Email', 'morrow-bath-core' ); ?>
					<input type="email" name="email" maxlength="190" autocomplete="email" required value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>">
				</label>
			</div>
			<div class="mb-row">
				<label><?php esc_html_e( 'Phone (for phone calls)', 'morrow-bath-core' ); ?>
					<input type="tel" name="phone" maxlength="40" autocomplete="tel">
				</label>
				<label class="mb-gift-field"><?php esc_html_e( 'Gift for (name)', 'morrow-bath-core' ); ?>
					<input type="text" name="gift_recipient" maxlength="120">
				</label>
			</div>
			<label><?php esc_html_e( 'What do you use now, and what would you like to change?', 'morrow-bath-core' ); ?>
				<textarea name="routine_note" rows="4" maxlength="2000" placeholder="<?php esc_attr_e( 'e.g. Two people, hard water, lots of bottled shampoo and a drawer of samples…', 'morrow-bath-core' ); ?>"></textarea>
			</label>
		</fieldset>
		<p class="mb-hint"><?php esc_html_e( 'No payment is taken online. We confirm every booking by email within one working day, with payment details for paid sessions.', 'morrow-bath-core' ); ?></p>
		<button class="button" type="submit"><?php esc_html_e( 'Request this time', 'morrow-bath-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

add_filter(
	'morrow_form_messages',
	function ( $messages, $form, $ref ) {
		if ( 'consult' !== $form ) {
			return $messages;
		}
		return array(
			'ok'      => sprintf( /* translators: %s reference */ __( '<strong>Thank you — your time is held.</strong> Your reference is <b>%s</b>. We’ve emailed the details and will confirm within one working day.', 'morrow-bath-core' ), esc_html( $ref ) ),
			'missing' => __( 'Please fill in your name, a valid email, a session, a date and a time.', 'morrow-bath-core' ),
			'date'    => __( 'That date isn’t available for consultations. Please choose another day.', 'morrow-bath-core' ),
			'taken'   => __( 'Sorry — someone just booked that time. Please pick another slot.', 'morrow-bath-core' ),
			'busy'    => __( 'You’ve sent a few requests in a short time. Please wait a few minutes and try again.', 'morrow-bath-core' ),
			'invalid' => __( 'Your session expired. Please submit the form again.', 'morrow-bath-core' ),
		);
	},
	10,
	3
);

/* --------------------------------------------------------------- handler */

add_action( 'admin_post_morrow_consult', 'morrow_consult_handle' );
add_action( 'admin_post_nopriv_morrow_consult', 'morrow_consult_handle' );
function morrow_consult_handle() {
	$fail = function ( $code ) {
		morrow_redirect_back(
			array(
				'mb_form'   => 'consult',
				'mb_status' => 'error',
				'mb_err'    => $code,
			),
			'book'
		);
	};
	if ( ! morrow_form_valid( 'morrow_consult' ) ) {
		$fail( 'invalid' );
	}

	$sessions = morrow_consult_sessions();
	$modes    = morrow_consult_modes();
	$session  = morrow_post( 'session_type', 'key' );
	$date     = morrow_post( 'consult_date' );
	$slot     = morrow_post( 'time_slot' );
	$name     = morrow_post( 'name' );
	$email    = morrow_post( 'email', 'email' );
	$mode     = morrow_post( 'contact_mode', 'key' );

	if ( ! isset( $sessions[ $session ] ) || ! $name || ! is_email( $email ) || ! $date || ! in_array( $slot, (array) morrow_setting( 'consult_slots' ), true ) ) {
		$fail( 'missing' );
	}
	if ( ! morrow_consult_valid_date( $date ) ) {
		$fail( 'date' );
	}
	if ( morrow_rate_limited( 'consult', 4, 900 ) ) {
		$fail( 'busy' );
	}
	$mode = isset( $modes[ $mode ] ) ? $mode : 'video';

	global $wpdb;
	$table = morrow_table( 'consultations' );
	$lock  = 'morrow_slot_' . $date . '_' . $slot;

	// Serialise bookings for one slot so two people can't take the last place at once.
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 10)', $lock ) );
	$available = morrow_consult_available( $date );
	if ( ! isset( $available[ $slot ] ) ) {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		$fail( 'taken' );
	}
	$now  = current_time( 'mysql' );
	$ref  = morrow_new_reference( 'MC', $table );
	$gift = morrow_post( 'gift_recipient' );
	$row  = array(
		'reference'      => $ref,
		'session_type'   => $session,
		'consult_date'   => $date,
		'time_slot'      => $slot,
		'duration'       => $sessions[ $session ]['duration'],
		'price'          => $sessions[ $session ]['price'],
		'contact_mode'   => $mode,
		'name'           => $name,
		'email'          => $email,
		'phone'          => morrow_post( 'phone' ),
		'routine_note'   => morrow_post( 'routine_note', 'textarea' ),
		'is_gift'        => ( 'gift' === $session || '' !== $gift ) ? 1 : 0,
		'gift_recipient' => $gift,
		'status'         => 'pending',
		'user_id'        => get_current_user_id(),
		'created_at'     => $now,
		'updated_at'     => $now,
	);
	$wpdb->insert( $table, $row );
	$id = (int) $wpdb->insert_id;
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

	if ( $id ) {
		morrow_consult_emails( $id, 'new' );
	}

	morrow_redirect_back(
		array(
			'mb_form'   => 'consult',
			'mb_status' => 'ok',
			'mb_ref'    => $ref,
		),
		'book'
	);
}

function morrow_consult_get( $id ) {
	global $wpdb;
	$table = morrow_table( 'consultations' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/** Emails for a booking event: new | confirmed | cancelled. */
function morrow_consult_emails( $id, $event ) {
	$b = morrow_consult_get( $id );
	if ( ! $b ) {
		return;
	}
	$sessions = morrow_consult_sessions();
	$modes    = morrow_consult_modes();
	$details  = morrow_mail_table(
		array(
			__( 'Reference', 'morrow-bath-core' ) => $b->reference,
			__( 'Session', 'morrow-bath-core' )   => isset( $sessions[ $b->session_type ] ) ? $sessions[ $b->session_type ]['label'] : $b->session_type,
			__( 'When', 'morrow-bath-core' )      => morrow_date_label( $b->consult_date ) . ', ' . morrow_slot_label( $b->time_slot ) . ' (' . $b->duration . ' min)',
			__( 'How', 'morrow-bath-core' )       => isset( $modes[ $b->contact_mode ] ) ? $modes[ $b->contact_mode ] : $b->contact_mode,
			__( 'Price', 'morrow-bath-core' )     => morrow_money( $b->price ),
		)
	);
	$account = function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'consultations' ) : home_url( '/' );

	if ( 'new' === $event ) {
		morrow_mail(
			$b->email,
			sprintf( __( 'We’ve held your refill consultation (%s)', 'morrow-bath-core' ), $b->reference ),
			__( 'Your time is held', 'morrow-bath-core' ),
			'<p>' . sprintf( esc_html__( 'Hi %s, thanks for booking a refill consultation. We’ll confirm within one working day.', 'morrow-bath-core' ), esc_html( $b->name ) ) . '</p>' . $details
			. ( $b->user_id ? '<p><a href="' . esc_url( $account ) . '">' . esc_html__( 'See or cancel it in your account', 'morrow-bath-core' ) . '</a></p>' : '' )
		);
		morrow_mail(
			morrow_notify_email(),
			sprintf( '[Morrow] New consultation request %s', $b->reference ),
			__( 'New consultation request', 'morrow-bath-core' ),
			$details . morrow_mail_table(
				array(
					'Name'   => $b->name,
					'Email'  => $b->email,
					'Phone'  => $b->phone,
					'Gift'   => $b->is_gift ? ( $b->gift_recipient ? $b->gift_recipient : 'Yes' ) : 'No',
					'Note'   => (string) $b->routine_note,
				)
			) . '<p><a href="' . esc_url( admin_url( 'admin.php?page=morrow-consultations' ) ) . '">Open in Morrow → Consultations</a></p>',
			$b->email
		);
	} elseif ( 'confirmed' === $event ) {
		$pay = (float) $b->price > 0
			? '<p>' . esc_html__( 'Payment: please pay by bank transfer before the session or by card at the start of the call. We’ll send the details in a separate email.', 'morrow-bath-core' ) . '</p>'
			: '';
		morrow_mail(
			$b->email,
			sprintf( __( 'Confirmed: your refill consultation on %s', 'morrow-bath-core' ), morrow_date_label( $b->consult_date ) ),
			__( 'You’re booked in', 'morrow-bath-core' ),
			'<p>' . sprintf( esc_html__( 'Hi %s, your consultation is confirmed.', 'morrow-bath-core' ), esc_html( $b->name ) ) . '</p>' . $details . $pay
		);
	} elseif ( 'cancelled' === $event ) {
		morrow_mail(
			$b->email,
			sprintf( __( 'Cancelled: refill consultation %s', 'morrow-bath-core' ), $b->reference ),
			__( 'Your consultation was cancelled', 'morrow-bath-core' ),
			'<p>' . esc_html__( 'This consultation has been cancelled. You’re welcome to book another time whenever suits.', 'morrow-bath-core' ) . '</p>' . $details
			. '<p><a href="' . esc_url( morrow_page_url( 'refill-consultation' ) ) . '">' . esc_html__( 'Book again', 'morrow-bath-core' ) . '</a></p>'
		);
		morrow_mail( morrow_notify_email(), sprintf( '[Morrow] Consultation %s cancelled', $b->reference ), 'Consultation cancelled', $details );
	}
}

/** Change a booking's status and send the matching email. */
function morrow_consult_set_status( $id, $status, $note = null ) {
	global $wpdb;
	if ( ! isset( morrow_consult_statuses()[ $status ] ) ) {
		return false;
	}
	$before = morrow_consult_get( $id );
	if ( ! $before ) {
		return false;
	}
	$data = array(
		'status'     => $status,
		'updated_at' => current_time( 'mysql' ),
	);
	if ( null !== $note ) {
		$data['admin_note'] = $note;
	}
	$wpdb->update( morrow_table( 'consultations' ), $data, array( 'id' => $id ) );
	if ( $before->status !== $status && in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		morrow_consult_emails( $id, $status );
	}
	return true;
}

/* ------------------------------------------------ customer cancellation */

add_action( 'admin_post_morrow_consult_cancel', 'morrow_consult_customer_cancel' );
function morrow_consult_customer_cancel() {
	$id = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
	check_admin_referer( 'morrow_consult_cancel_' . $id );
	$b = morrow_consult_get( $id );
	$u = wp_get_current_user();
	$ok = $b && $u->exists() && ( (int) $b->user_id === $u->ID || strtolower( $b->email ) === strtolower( $u->user_email ) )
		&& in_array( $b->status, array( 'pending', 'confirmed' ), true )
		&& $b->consult_date >= morrow_today()->format( 'Y-m-d' );
	if ( $ok ) {
		morrow_consult_set_status( $id, 'cancelled', trim( (string) $b->admin_note . "\nCancelled by the customer from My account." ) );
	}
	$url = function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'consultations' ) : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'mb_cancelled', $ok ? 1 : 0, $url ) );
	exit;
}
