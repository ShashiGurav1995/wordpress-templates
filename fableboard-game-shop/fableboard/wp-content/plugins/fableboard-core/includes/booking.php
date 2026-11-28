<?php
/**
 * Game Table booking requests: [fableboard_table_booking] form, slot availability,
 * notification emails and the My Account "Game Table" tab.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is the shop open for table bookings on this date (Y-m-d)?
 */
function fableboard_is_open_day( $date ) {
	$ts = strtotime( $date . ' 12:00:00' );
	return $ts && in_array( (int) gmdate( 'w', $ts ), fableboard_settings()['open_days'], true );
}

/**
 * Earliest and latest bookable dates (Y-m-d).
 */
function fableboard_booking_window() {
	$today = current_time( 'Y-m-d' );
	return array(
		gmdate( 'Y-m-d', strtotime( $today . ' +1 day' ) ),
		gmdate( 'Y-m-d', strtotime( $today . ' +' . (int) fableboard_settings()['days_ahead'] . ' days' ) ),
	);
}

/**
 * Availability for one date.
 *
 * @return array{open:bool,slots:array<int,array{slot:string,label:string,left:int}>}
 */
function fableboard_slot_availability( $date ) {
	list( $min, $max ) = fableboard_booking_window();
	$open = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date >= $min && $date <= $max && fableboard_is_open_day( $date );
	$out  = array(
		'open'  => (bool) $open,
		'slots' => array(),
	);
	if ( ! $open ) {
		return $out;
	}
	$tables = max( 1, (int) fableboard_settings()['tables'] );
	$usage  = fableboard_slot_usage( $date );
	foreach ( fableboard_booking_slots() as $slot ) {
		$out['slots'][] = array(
			'slot'  => $slot,
			'label' => fableboard_format_slot( $slot ),
			'left'  => max( 0, $tables - ( $usage[ $slot ] ?? 0 ) ),
		);
	}
	return $out;
}

/**
 * Public AJAX endpoint used by the form to grey out full slots.
 */
function fableboard_ajax_slots() {
	$date = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- read-only public data.
	wp_send_json_success( fableboard_slot_availability( $date ) );
}
add_action( 'wp_ajax_fableboard_slots', 'fableboard_ajax_slots' );
add_action( 'wp_ajax_nopriv_fableboard_slots', 'fableboard_ajax_slots' );

/**
 * The booking form shortcode.
 */
function fableboard_booking_form() {
	$s    = fableboard_settings();
	$form = 'booking';

	if ( isset( $_GET['booking'] ) && 'received' === $_GET['booking'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$ref = isset( $_GET['ref'] ) ? sanitize_text_field( wp_unslash( $_GET['ref'] ) ) : ''; // phpcs:ignore
		return '<div class="fb-alert fb-alert--success fableboard-booking-received" id="booking" role="status"><strong>' . esc_html__( 'Thanks! Your table request is in.', 'fableboard' ) . '</strong> '
			. ( $ref ? sprintf( esc_html__( 'Your reference is %s.', 'fableboard' ), '<b>' . esc_html( $ref ) . '</b>' ) . ' ' : '' )
			. esc_html__( 'We have emailed you a copy and a game guide will confirm your time within one business day.', 'fableboard' )
			. ' <a href="' . esc_url( remove_query_arg( array( 'booking', 'ref' ) ) ) . '#booking">' . esc_html__( 'Make another request', 'fableboard' ) . '</a></div>';
	}

	wp_enqueue_script( 'fableboard-forms', FABLEBOARD_CORE_URL . 'assets/forms.js', array(), FABLEBOARD_CORE_VERSION, true );
	wp_localize_script(
		'fableboard-forms',
		'fableboardForms',
		array(
			'ajax'     => admin_url( 'admin-ajax.php' ),
			'closed'   => __( 'We are closed for tables that day (open Wed–Sun).', 'fableboard' ),
			'full'     => __( 'full', 'fableboard' ),
			'left'     => __( '%d table(s) left', 'fableboard' ),
			'allFull'  => __( 'Every slot is booked that day. Please pick another date.', 'fableboard' ),
			'loading'  => __( 'Checking availability…', 'fableboard' ),
		)
	);

	list( $min, $max ) = fableboard_booking_window();
	$user              = wp_get_current_user();
	$date              = fableboard_form_value( $form, 'booking_date' );
	$avail             = $date ? fableboard_slot_availability( $date ) : null;
	$chosen_slot       = fableboard_form_value( $form, 'time_slot' );
	$group             = (int) fableboard_form_value( $form, 'group_size', 4 );

	$slots_html = '<option value="">' . esc_html__( 'Choose a time', 'fableboard' ) . '</option>';
	foreach ( fableboard_booking_slots() as $slot ) {
		$left     = null;
		$disabled = false;
		if ( $avail ) {
			foreach ( $avail['slots'] as $a ) {
				if ( $a['slot'] === $slot ) {
					$left = $a['left'];
				}
			}
			$disabled = ! $avail['open'] || 0 === $left;
		}
		$slots_html .= sprintf(
			'<option value="%1$s"%2$s%3$s>%4$s%5$s</option>',
			esc_attr( $slot ),
			selected( $chosen_slot, $slot, false ),
			disabled( $disabled, true, false ),
			esc_html( fableboard_format_slot( $slot ) ),
			0 === $left ? ' — ' . esc_html__( 'full', 'fableboard' ) : ''
		);
	}

	$group_html = '';
	for ( $i = (int) $s['min_group']; $i <= (int) $s['max_group']; $i++ ) {
		$group_html .= sprintf( '<option value="%1$d"%2$s>%1$d %3$s</option>', $i, selected( $group, $i, false ), esc_html__( 'people', 'fableboard' ) );
	}

	ob_start();
	?>
	<form method="post" class="fableboard-booking fb-form" id="booking" novalidate>
		<?php echo fableboard_form_error_html( $form ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
		<?php wp_nonce_field( 'fableboard_booking', 'fableboard_nonce' ); ?>
		<input type="hidden" name="fableboard_submit" value="1">
		<div class="fb-grid">
			<p class="fb-field"><label for="fb-name"><?php esc_html_e( 'Name', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<input id="fb-name" name="fableboard_name" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( fableboard_form_value( $form, 'name', $user->exists() ? $user->display_name : '' ) ); ?>"></p>
			<p class="fb-field"><label for="fb-email"><?php esc_html_e( 'Email', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<input id="fb-email" type="email" name="fableboard_email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( fableboard_form_value( $form, 'email', $user->exists() ? $user->user_email : '' ) ); ?>"></p>
			<p class="fb-field"><label for="fb-phone"><?php esc_html_e( 'Phone (optional)', 'fableboard' ); ?></label>
				<input id="fb-phone" type="tel" name="fableboard_phone" maxlength="40" autocomplete="tel" value="<?php echo esc_attr( fableboard_form_value( $form, 'phone' ) ); ?>"></p>
			<p class="fb-field"><label for="fb-group"><?php esc_html_e( 'Group size', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<select id="fb-group" name="fableboard_group" required><?php echo $group_html; // phpcs:ignore -- built from escaped parts. ?></select></p>
			<p class="fb-field"><label for="fb-date"><?php esc_html_e( 'Date', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<input id="fb-date" type="date" name="fableboard_date" required min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $date ); ?>" aria-describedby="fb-date-help">
				<small id="fb-date-help" class="fb-help" aria-live="polite"><?php esc_html_e( 'Tables run Wednesday to Sunday.', 'fableboard' ); ?></small></p>
			<p class="fb-field"><label for="fb-slot"><?php esc_html_e( 'Time', 'fableboard' ); ?> <span aria-hidden="true">*</span></label>
				<select id="fb-slot" name="fableboard_slot" required><?php echo $slots_html; // phpcs:ignore -- built from escaped parts. ?></select></p>
		</div>
		<p class="fb-field"><label for="fb-note"><?php esc_html_e( 'What would you like to play? (optional)', 'fableboard' ); ?></label>
			<textarea id="fb-note" name="fableboard_note" rows="4" maxlength="1000" placeholder="<?php esc_attr_e( 'A game you own, one from our shelves, or “surprise us”.', 'fableboard' ); ?>"><?php echo esc_textarea( fableboard_form_value( $form, 'note' ) ); ?></textarea></p>
		<?php echo fableboard_honeypot_html(); // phpcs:ignore ?>
		<p class="fb-actions"><button type="submit" class="button"><?php esc_html_e( 'Request table', 'fableboard' ); ?></button>
			<small><?php esc_html_e( '90 minutes · $10 store credit included · we confirm by email', 'fableboard' ); ?></small></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fableboard_table_booking', 'fableboard_booking_form' );

/**
 * Validate and save a booking request (runs before the page renders).
 */
function fableboard_submit_booking() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['fableboard_submit'] ) ) { // phpcs:ignore
		return;
	}
	$nonce = isset( $_POST['fableboard_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fableboard_nonce'] ) ) : ''; // phpcs:ignore
	$s     = fableboard_settings();

	$values = array(
		'name'         => fableboard_post( 'fableboard_name' ),
		'email'        => fableboard_post( 'fableboard_email', 'email' ),
		'phone'        => fableboard_post( 'fableboard_phone' ),
		'group_size'   => fableboard_post( 'fableboard_group', 'int' ),
		'booking_date' => fableboard_post( 'fableboard_date' ),
		'time_slot'    => fableboard_post( 'fableboard_slot' ),
		'note'         => fableboard_post( 'fableboard_note', 'textarea' ),
	);
	$errors = array();

	if ( ! wp_verify_nonce( $nonce, 'fableboard_booking' ) ) {
		$errors[] = __( 'Your session expired. Please submit the form again.', 'fableboard' );
	}
	if ( fableboard_is_spam() ) {
		return; // Silently drop bots.
	}
	if ( '' === $values['name'] ) {
		$errors[] = __( 'Please tell us your name.', 'fableboard' );
	}
	if ( ! is_email( $values['email'] ) ) {
		$errors[] = __( 'Please enter a valid email address.', 'fableboard' );
	}
	if ( '' !== $values['phone'] && ! preg_match( '/^[0-9+().\-\s]{6,40}$/', $values['phone'] ) ) {
		$errors[] = __( 'Please enter a valid phone number, or leave it blank.', 'fableboard' );
	}
	if ( $values['group_size'] < (int) $s['min_group'] || $values['group_size'] > (int) $s['max_group'] ) {
		/* translators: 1: min, 2: max */
		$errors[] = sprintf( __( 'Game tables seat %1$d–%2$d people.', 'fableboard' ), $s['min_group'], $s['max_group'] );
	}

	list( $min, $max ) = fableboard_booking_window();
	$date_ok           = (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $values['booking_date'] ) && checkdate( (int) substr( $values['booking_date'], 5, 2 ), (int) substr( $values['booking_date'], 8, 2 ), (int) substr( $values['booking_date'], 0, 4 ) );
	if ( ! $date_ok ) {
		$errors[] = __( 'Please choose a date.', 'fableboard' );
	} elseif ( $values['booking_date'] < $min || $values['booking_date'] > $max ) {
		/* translators: %d: days */
		$errors[] = sprintf( __( 'Tables can be booked from tomorrow up to %d days ahead.', 'fableboard' ), $s['days_ahead'] );
	} elseif ( ! fableboard_is_open_day( $values['booking_date'] ) ) {
		$errors[] = __( 'Game tables run Wednesday to Sunday. Please choose another day.', 'fableboard' );
	}

	if ( ! in_array( $values['time_slot'], fableboard_booking_slots(), true ) ) {
		$errors[] = __( 'Please choose a time.', 'fableboard' );
	} elseif ( $date_ok && ! $errors ) {
		$usage = fableboard_slot_usage( $values['booking_date'] );
		if ( ( $usage[ $values['time_slot'] ] ?? 0 ) >= max( 1, (int) $s['tables'] ) ) {
			$errors[] = __( 'Sorry, that time has just been booked. Please pick another slot.', 'fableboard' );
		}
	}
	if ( mb_strlen( $values['name'] ) > 120 || mb_strlen( $values['note'] ) > 1000 ) {
		$errors[] = __( 'Some answers are too long.', 'fableboard' );
	}
	if ( ! $errors && ! fableboard_throttle( 'booking', 5, 600 ) ) {
		$errors[] = __( 'Too many requests from your connection. Please try again in a few minutes.', 'fableboard' );
	}

	if ( $errors ) {
		fableboard_form_set( 'booking', $errors, $values );
		return;
	}

	$id = fableboard_insert_booking( $values );
	if ( ! $id ) {
		fableboard_form_set( 'booking', array( __( 'We could not save your request. Please try again or email us.', 'fableboard' ) ), $values );
		return;
	}

	fableboard_booking_emails_new( $id );
	$url = add_query_arg(
		array(
			'booking' => 'received',
			'ref'     => fableboard_booking_ref( $id ),
		),
		fableboard_form_return_url()
	);
	wp_safe_redirect( $url . '#booking' );
	exit;
}
add_action( 'template_redirect', 'fableboard_submit_booking' );

function fableboard_booking_ref( $id ) {
	return 'FB-' . str_pad( (string) (int) $id, 4, '0', STR_PAD_LEFT );
}

/**
 * Detail rows for a booking, used in emails and the admin.
 */
function fableboard_booking_rows( $b ) {
	return array(
		__( 'Reference', 'fableboard' )  => fableboard_booking_ref( $b->id ),
		__( 'Date', 'fableboard' )       => fableboard_format_date( $b->booking_date ),
		__( 'Time', 'fableboard' )       => fableboard_format_slot( $b->time_slot ),
		__( 'Group size', 'fableboard' ) => $b->group_size,
		__( 'Name', 'fableboard' )       => $b->name,
		__( 'Email', 'fableboard' )      => $b->email,
		__( 'Phone', 'fableboard' )      => $b->phone ? $b->phone : '—',
		__( 'Wants to play', 'fableboard' ) => $b->note ? $b->note : '—',
	);
}

/**
 * Notify the shop and send the customer a receipt.
 */
function fableboard_booking_emails_new( $id ) {
	$b = fableboard_get_booking( $id );
	if ( ! $b ) {
		return;
	}
	$rows  = fableboard_mail_rows( fableboard_booking_rows( $b ) );
	$admin = admin_url( 'admin.php?page=fableboard-bookings&booking=' . $b->id );

	fableboard_mail(
		fableboard_settings()['notify_email'],
		sprintf( '[%s] New Game Table request %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), fableboard_booking_ref( $b->id ) ),
		__( 'New Game Table request', 'fableboard' ),
		$rows . '<p><a href="' . esc_url( $admin ) . '">' . esc_html__( 'Confirm or decline it in the dashboard', 'fableboard' ) . '</a></p>',
		array( 'Reply-To: ' . $b->name . ' <' . $b->email . '>' )
	);

	fableboard_mail(
		$b->email,
		sprintf( __( 'We received your Game Table request (%s)', 'fableboard' ), fableboard_booking_ref( $b->id ) ),
		__( 'Your table request is in', 'fableboard' ),
		'<p>' . sprintf( esc_html__( 'Hi %s,', 'fableboard' ), esc_html( $b->name ) ) . '</p><p>' . esc_html__( 'Thanks for asking for a Game Table. A game guide will confirm your time within one business day. Here is what you sent us:', 'fableboard' ) . '</p>' . $rows
	);
}

/**
 * Email the customer when the shop confirms or cancels a booking.
 */
function fableboard_booking_status_email( $id, $status ) {
	$b = fableboard_get_booking( $id );
	if ( ! $b || ! in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		return;
	}
	$rows = fableboard_mail_rows( fableboard_booking_rows( $b ) );
	if ( 'confirmed' === $status ) {
		$heading = __( 'Your Game Table is booked', 'fableboard' );
		$intro   = __( 'Good news: your table is confirmed. We will have it set up and a game guide ready. Your $10 store credit is waiting at the counter.', 'fableboard' );
	} else {
		$heading = __( 'About your Game Table request', 'fableboard' );
		$intro   = __( 'Sorry, we could not keep this table for you. Reply to this email and we will find another time that works.', 'fableboard' );
	}
	$note = $b->admin_note ? '<p><strong>' . esc_html__( 'Note from the shop:', 'fableboard' ) . '</strong> ' . nl2br( esc_html( $b->admin_note ) ) . '</p>' : '';
	fableboard_mail(
		$b->email,
		$heading . ' (' . fableboard_booking_ref( $b->id ) . ')',
		$heading,
		'<p>' . sprintf( esc_html__( 'Hi %s,', 'fableboard' ), esc_html( $b->name ) ) . '</p><p>' . esc_html( $intro ) . '</p>' . $note . $rows
	);
}

/* ------------------------------------------------------------------ *
 * My Account → Game Table tab
 * ------------------------------------------------------------------ */

function fableboard_account_endpoint() {
	add_rewrite_endpoint( 'game-table-bookings', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'fableboard_account_endpoint' );

function fableboard_account_query_vars( $vars ) {
	$vars['game-table-bookings'] = 'game-table-bookings';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'fableboard_account_query_vars' );

function fableboard_account_menu( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'orders' === $key ) {
			$new['game-table-bookings'] = __( 'Game Table bookings', 'fableboard' );
		}
	}
	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'fableboard_account_menu' );

function fableboard_account_endpoint_title( $title ) {
	return __( 'Game Table bookings', 'fableboard' );
}
add_filter( 'woocommerce_endpoint_game-table-bookings_title', 'fableboard_account_endpoint_title' );

function fableboard_account_bookings() {
	global $wpdb;
	$user  = wp_get_current_user();
	$table = fableboard_table( 'bookings' );
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE user_id = %d OR email = %s ORDER BY booking_date DESC, time_slot DESC LIMIT 50", $user->ID, $user->user_email ) );
	$page  = get_page_by_path( 'game-table' );
	$book  = $page ? get_permalink( $page ) : home_url( '/' );
	$labels = fableboard_booking_statuses();

	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'You have not requested a Game Table yet.', 'fableboard' ) . ' <a class="text-link" href="' . esc_url( $book ) . '">' . esc_html__( 'Book a table →', 'fableboard' ) . '</a></p>';
		return;
	}
	echo '<table class="shop_table shop_table_responsive fb-account-bookings"><thead><tr><th>' . esc_html__( 'Reference', 'fableboard' ) . '</th><th>' . esc_html__( 'Date', 'fableboard' ) . '</th><th>' . esc_html__( 'Time', 'fableboard' ) . '</th><th>' . esc_html__( 'Group', 'fableboard' ) . '</th><th>' . esc_html__( 'Status', 'fableboard' ) . '</th></tr></thead><tbody>';
	foreach ( $rows as $b ) {
		printf(
			'<tr><td data-title="%6$s">%1$s</td><td data-title="%7$s">%2$s</td><td data-title="%8$s">%3$s</td><td data-title="%9$s">%4$d</td><td data-title="%10$s"><span class="fb-status fb-status--%11$s">%5$s</span></td></tr>',
			esc_html( fableboard_booking_ref( $b->id ) ),
			esc_html( fableboard_format_date( $b->booking_date ) ),
			esc_html( fableboard_format_slot( $b->time_slot ) ),
			(int) $b->group_size,
			esc_html( $labels[ $b->status ] ?? $b->status ),
			esc_attr__( 'Reference', 'fableboard' ),
			esc_attr__( 'Date', 'fableboard' ),
			esc_attr__( 'Time', 'fableboard' ),
			esc_attr__( 'Group', 'fableboard' ),
			esc_attr__( 'Status', 'fableboard' ),
			esc_attr( $b->status )
		);
	}
	echo '</tbody></table><p><a class="button" href="' . esc_url( $book ) . '">' . esc_html__( 'Request another table', 'fableboard' ) . '</a></p>';
}
add_action( 'woocommerce_account_game-table-bookings_endpoint', 'fableboard_account_bookings' );
