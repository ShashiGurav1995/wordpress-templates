<?php
/**
 * Repair help booking: free fit checks, guided repair video calls and local
 * fixer visit requests. [fettlebox_booking]
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Booking post type (admin only).
 */
function fettlebox_core_register_booking_cpt() {
	register_post_type(
		'fb_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Repair calls', 'fettlebox-core' ),
				'singular_name' => __( 'Repair call', 'fettlebox-core' ),
				'menu_name'     => __( 'Repair calls', 'fettlebox-core' ),
				'edit_item'     => __( 'Booking', 'fettlebox-core' ),
				'all_items'     => __( 'All bookings', 'fettlebox-core' ),
				'search_items'  => __( 'Search bookings', 'fettlebox-core' ),
				'not_found'     => __( 'No bookings yet.', 'fettlebox-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 57,
			'menu_icon'       => 'dashicons-video-alt2',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		)
	);
}
add_action( 'init', 'fettlebox_core_register_booking_cpt' );

/**
 * Booking types.
 *
 * @return array<string,array{label:string,desc:string,price:float,minutes:int,capacity:int,needs_postcode:bool}>
 */
function fettlebox_core_booking_types() {
	return apply_filters(
		'fettlebox_booking_types',
		array(
			'fit-check' => array(
				'label'          => __( 'Free part fit check', 'fettlebox-core' ),
				'desc'           => __( '15-minute video call. Show us the label and the broken part; we confirm the exact part number.', 'fettlebox-core' ),
				'price'          => 0,
				'minutes'        => 15,
				'capacity'       => 2,
				'needs_postcode' => false,
			),
			'guided'    => array(
				'label'          => __( 'Guided repair video call', 'fettlebox-core' ),
				'desc'           => __( '45 minutes with a technician who talks you through the fix, step by step. Credited back if you buy the part from us.', 'fettlebox-core' ),
				'price'          => 29,
				'minutes'        => 45,
				'capacity'       => 1,
				'needs_postcode' => false,
			),
			'fixer'     => array(
				'label'          => __( 'Local fixer visit request', 'fettlebox-core' ),
				'desc'           => __( 'Rather not do it yourself? We pass your request to an independent repairer near you, who confirms a price before visiting.', 'fettlebox-core' ),
				'price'          => 79,
				'minutes'        => 60,
				'capacity'       => 1,
				'needs_postcode' => true,
			),
		)
	);
}

/**
 * Time slots (local time).
 *
 * @return string[]
 */
function fettlebox_core_booking_slots() {
	return apply_filters( 'fettlebox_booking_slots', array( '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00', '18:30' ) );
}

/**
 * Days that take bookings (ISO-8601: 1 = Monday … 7 = Sunday).
 *
 * @return int[]
 */
function fettlebox_core_booking_workdays() {
	return apply_filters( 'fettlebox_booking_workdays', array( 1, 2, 3, 4, 5, 6 ) );
}

/**
 * Statuses.
 *
 * @return array<string,string>
 */
function fettlebox_core_booking_statuses() {
	return array(
		'pending'   => __( 'Requested', 'fettlebox-core' ),
		'confirmed' => __( 'Confirmed', 'fettlebox-core' ),
		'done'      => __( 'Completed', 'fettlebox-core' ),
		'cancelled' => __( 'Cancelled', 'fettlebox-core' ),
	);
}

/**
 * Seats taken per slot for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type key.
 * @return array<string,int>
 */
function fettlebox_core_seats_taken( $date, $type ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'fb_booking',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_fb_date',
					'value' => $date,
				),
				array(
					'key'   => '_fb_type',
					'value' => $type,
				),
				array(
					'key'     => '_fb_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = array();
	foreach ( $ids as $id ) {
		$slot           = (string) get_post_meta( $id, '_fb_slot', true );
		$taken[ $slot ] = isset( $taken[ $slot ] ) ? $taken[ $slot ] + 1 : 1;
	}
	return $taken;
}

/**
 * Slots that are full (or already past) for a date and type.
 *
 * @param string $date Y-m-d.
 * @param string $type Type.
 * @return string[]
 */
function fettlebox_core_full_slots( $date, $type ) {
	$types = fettlebox_core_booking_types();
	if ( ! isset( $types[ $type ] ) ) {
		return fettlebox_core_booking_slots();
	}
	$cap   = (int) $types[ $type ]['capacity'];
	$taken = fettlebox_core_seats_taken( $date, $type );
	$full  = array();
	$now   = current_datetime();
	foreach ( fettlebox_core_booking_slots() as $slot ) {
		$at = date_create_immutable( $date . ' ' . $slot, wp_timezone() );
		if ( ( isset( $taken[ $slot ] ) && $taken[ $slot ] >= $cap ) || ( $at && $at <= $now->modify( '+2 hours' ) ) ) {
			$full[] = $slot;
		}
	}
	return $full;
}

/**
 * Is a date bookable?
 *
 * @param string $date Y-m-d.
 * @return bool
 */
function fettlebox_core_date_ok( $date ) {
	$d = date_create_immutable_from_format( '!Y-m-d', $date, wp_timezone() );
	if ( ! $d || $d->format( 'Y-m-d' ) !== $date ) {
		return false;
	}
	$today = current_datetime()->setTime( 0, 0 );
	if ( $d < $today || $d > $today->modify( '+45 days' ) ) {
		return false;
	}
	return in_array( (int) $d->format( 'N' ), fettlebox_core_booking_workdays(), true );
}

/**
 * AJAX: full slots for a date.
 */
function fettlebox_core_ajax_slots() {
	$date = isset( $_GET['date'] ) ? sanitize_text_field( wp_unslash( $_GET['date'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! fettlebox_core_date_ok( $date ) ) {
		wp_send_json_success(
			array(
				'closed' => true,
				'full'   => fettlebox_core_booking_slots(),
			)
		);
	}
	wp_send_json_success(
		array(
			'closed' => false,
			'full'   => fettlebox_core_full_slots( $date, $type ),
		)
	);
}
add_action( 'wp_ajax_fettlebox_slots', 'fettlebox_core_ajax_slots' );
add_action( 'wp_ajax_nopriv_fettlebox_slots', 'fettlebox_core_ajax_slots' );

/**
 * Request-scoped form state (errors, old values, success).
 *
 * @param array|null $set New state.
 * @return array
 */
function fettlebox_core_booking_state( $set = null ) {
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
 * Handle a booking submission.
 */
function fettlebox_core_handle_booking() {
	if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['fettlebox_booking'] ) ) { // phpcs:ignore WordPress.Security
		return;
	}
	$errors = array();
	if ( ! isset( $_POST['_fbnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_fbnonce'] ) ), 'fettlebox_booking' ) ) {
		$errors[] = __( 'Your session expired. Please try again.', 'fettlebox-core' );
	}
	$old = array();
	foreach ( array( 'type', 'date', 'slot', 'name', 'email', 'phone', 'appliance', 'model', 'postcode' ) as $k ) {
		$old[ $k ] = isset( $_POST[ 'fb_' . $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'fb_' . $k ] ) ) : '';
	}
	$old['issue'] = isset( $_POST['fb_issue'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fb_issue'] ) ) : '';
	$old['email'] = sanitize_email( $old['email'] );

	// Honeypot: bots fill every field.
	if ( ! empty( $_POST['fb_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'fb_booked', '1', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	$types = fettlebox_core_booking_types();
	if ( ! isset( $types[ $old['type'] ] ) ) {
		$errors[] = __( 'Choose the kind of help you need.', 'fettlebox-core' );
	}
	if ( ! fettlebox_core_date_ok( $old['date'] ) ) {
		$errors[] = __( 'Choose an open day in the next six weeks (Monday to Saturday).', 'fettlebox-core' );
	}
	if ( ! in_array( $old['slot'], fettlebox_core_booking_slots(), true ) ) {
		$errors[] = __( 'Choose a time.', 'fettlebox-core' );
	} elseif ( ! $errors && in_array( $old['slot'], fettlebox_core_full_slots( $old['date'], $old['type'] ), true ) ) {
		$errors[] = __( 'Sorry, that time has just been taken. Please pick another.', 'fettlebox-core' );
	}
	if ( '' === $old['name'] ) {
		$errors[] = __( 'Tell us your name.', 'fettlebox-core' );
	}
	if ( ! is_email( $old['email'] ) ) {
		$errors[] = __( 'Enter a valid email address so we can send the call link.', 'fettlebox-core' );
	}
	if ( isset( $types[ $old['type'] ] ) && $types[ $old['type'] ]['needs_postcode'] && '' === $old['postcode'] ) {
		$errors[] = __( 'Add your ZIP or postcode so we can find a fixer near you.', 'fettlebox-core' );
	}
	if ( empty( $_POST['fb_consent'] ) ) {
		$errors[] = __( 'Please agree to be contacted about this booking.', 'fettlebox-core' );
	}
	if ( ! $errors && fettlebox_core_rate_limited( 'booking', 5, 15 * MINUTE_IN_SECONDS ) ) {
		$errors[] = __( 'Too many booking attempts. Please wait a few minutes.', 'fettlebox-core' );
	}

	if ( $errors ) {
		fettlebox_core_booking_state(
			array(
				'errors' => $errors,
				'old'    => $old,
			)
		);
		return;
	}

	$type = $types[ $old['type'] ];
	$id   = wp_insert_post(
		array(
			'post_type'   => 'fb_booking',
			'post_status' => 'publish',
			/* translators: 1: type, 2: name, 3: date, 4: time */
			'post_title'  => sprintf( __( '%1$s – %2$s – %3$s %4$s', 'fettlebox-core' ), $type['label'], $old['name'], $old['date'], $old['slot'] ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		fettlebox_core_booking_state(
			array(
				'errors' => array( __( 'We could not save your booking. Please try again or email us.', 'fettlebox-core' ) ),
				'old'    => $old,
			)
		);
		return;
	}
	foreach ( $old as $k => $v ) {
		update_post_meta( $id, '_fb_' . $k, $v );
	}
	update_post_meta( $id, '_fb_status', 'pending' );
	update_post_meta( $id, '_fb_key', wp_generate_password( 20, false ) );

	fettlebox_core_booking_emails( $id, 'new' );

	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'fb_booked', '1', remove_query_arg( 'fb_booked', $back ) ) . '#book' );
	exit;
}
add_action( 'template_redirect', 'fettlebox_core_handle_booking' );

/**
 * Booking summary HTML (emails and admin).
 *
 * @param int $id Booking ID.
 * @return string
 */
function fettlebox_core_booking_summary( $id ) {
	$types = fettlebox_core_booking_types();
	$type  = get_post_meta( $id, '_fb_type', true );
	$date  = get_post_meta( $id, '_fb_date', true );
	$d     = date_create_immutable( $date, wp_timezone() );
	$rows  = array(
		__( 'Help', 'fettlebox-core' )      => isset( $types[ $type ] ) ? $types[ $type ]['label'] : $type,
		__( 'When', 'fettlebox-core' )      => ( $d ? wp_date( 'l j F Y', $d->getTimestamp() ) : $date ) . ', ' . get_post_meta( $id, '_fb_slot', true ),
		__( 'Price', 'fettlebox-core' )     => isset( $types[ $type ] ) ? ( $types[ $type ]['price'] > 0 ? fettlebox_core_money( $types[ $type ]['price'] ) : __( 'Free', 'fettlebox-core' ) ) : '',
		__( 'Name', 'fettlebox-core' )      => get_post_meta( $id, '_fb_name', true ),
		__( 'Email', 'fettlebox-core' )     => get_post_meta( $id, '_fb_email', true ),
		__( 'Phone', 'fettlebox-core' )     => get_post_meta( $id, '_fb_phone', true ),
		__( 'Appliance', 'fettlebox-core' ) => get_post_meta( $id, '_fb_appliance', true ),
		__( 'Model', 'fettlebox-core' )     => get_post_meta( $id, '_fb_model', true ),
		__( 'ZIP / postcode', 'fettlebox-core' ) => get_post_meta( $id, '_fb_postcode', true ),
		__( 'Problem', 'fettlebox-core' )   => get_post_meta( $id, '_fb_issue', true ),
	);
	$link = get_post_meta( $id, '_fb_link', true );
	if ( $link ) {
		$rows[ __( 'Video link', 'fettlebox-core' ) ] = '<a href="' . esc_url( $link ) . '">' . esc_html( $link ) . '</a>';
	}
	$html = '<table cellpadding="6" cellspacing="0" style="width:100%;border-collapse:collapse">';
	foreach ( $rows as $k => $v ) {
		if ( '' === (string) $v ) {
			continue;
		}
		$v     = 0 === strpos( (string) $v, '<a ' ) ? $v : nl2br( esc_html( $v ) );
		$html .= '<tr><th style="text-align:left;border-bottom:1px solid #e3dfd6;width:34%">' . esc_html( $k ) . '</th><td style="border-bottom:1px solid #e3dfd6">' . $v . '</td></tr>';
	}
	return $html . '</table>';
}

/**
 * Send booking emails.
 *
 * @param int    $id    Booking ID.
 * @param string $event new|confirmed|cancelled.
 */
function fettlebox_core_booking_emails( $id, $event ) {
	$to      = get_post_meta( $id, '_fb_email', true );
	$name    = get_post_meta( $id, '_fb_name', true );
	$summary = fettlebox_core_booking_summary( $id );
	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	if ( 'new' === $event ) {
		/* translators: %s: customer name */
		$intro = '<p>' . esc_html( sprintf( __( 'Hi %s, thanks for booking. We have your request and will confirm it (with the video link) within one working day.', 'fettlebox-core' ), $name ) ) . '</p><p>' . esc_html__( 'Before the call: find the model number on your appliance\'s rating label and, if you can, take a photo of the broken part.', 'fettlebox-core' ) . '</p>';
		/* translators: %s: site name */
		fettlebox_core_mail( $to, sprintf( __( '[%s] We have your repair-call request', 'fettlebox-core' ), $site ), __( 'Request received', 'fettlebox-core' ), $intro . $summary );
		$admin = '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Open the booking', 'fettlebox-core' ) . '</a></p>';
		/* translators: %s: site name */
		fettlebox_core_mail( get_option( 'admin_email' ), sprintf( __( '[%s] New repair-call booking', 'fettlebox-core' ), $site ), __( 'New booking', 'fettlebox-core' ), $summary . $admin );
	} elseif ( 'confirmed' === $event ) {
		/* translators: %s: customer name */
		$intro = '<p>' . esc_html( sprintf( __( 'Hi %s, your repair call is confirmed. See you then!', 'fettlebox-core' ), $name ) ) . '</p>';
		/* translators: %s: site name */
		fettlebox_core_mail( $to, sprintf( __( '[%s] Your repair call is confirmed', 'fettlebox-core' ), $site ), __( 'Confirmed', 'fettlebox-core' ), $intro . $summary );
	} elseif ( 'cancelled' === $event ) {
		/* translators: %s: customer name */
		$intro = '<p>' . esc_html( sprintf( __( 'Hi %s, sorry, we have had to cancel this booking. Reply to this email and we will find another time.', 'fettlebox-core' ), $name ) ) . '</p>';
		/* translators: %s: site name */
		fettlebox_core_mail( $to, sprintf( __( '[%s] Your repair call was cancelled', 'fettlebox-core' ), $site ), __( 'Booking cancelled', 'fettlebox-core' ), $intro . $summary );
	}
}

/**
 * [fettlebox_booking] shortcode.
 *
 * @return string
 */
function fettlebox_core_booking_shortcode() {
	$state = fettlebox_core_booking_state();
	$old   = wp_parse_args(
		$state['old'],
		array(
			'type'      => isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'fit-check', // phpcs:ignore WordPress.Security.NonceVerification
			'date'      => '',
			'slot'      => '',
			'name'      => '',
			'email'     => '',
			'phone'     => '',
			'appliance' => '',
			'model'     => fettlebox_core_current_model(),
			'postcode'  => '',
			'issue'     => '',
		)
	);
	$types = fettlebox_core_booking_types();
	$today = current_datetime();
	$min   = $today->modify( '+1 day' )->format( 'Y-m-d' );
	$max   = $today->modify( '+45 days' )->format( 'Y-m-d' );
	$cats  = taxonomy_exists( 'product_cat' ) ? get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'exclude'    => (int) get_option( 'default_product_cat' ),
		)
	) : array();

	ob_start();
	?>
	<div class="fb-booking" id="book" data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-workdays="<?php echo esc_attr( implode( ',', fettlebox_core_booking_workdays() ) ); ?>">
		<?php if ( isset( $_GET['fb_booked'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="fb-notice fb-notice--ok" role="status">
				<strong><?php esc_html_e( 'Booked! Check your inbox.', 'fettlebox-core' ); ?></strong>
				<?php esc_html_e( 'We have emailed you a summary and will confirm with your video link within one working day.', 'fettlebox-core' ); ?>
			</div>
		<?php endif; ?>
		<?php if ( $state['errors'] ) : ?>
			<div class="fb-notice fb-notice--error" role="alert" tabindex="-1">
				<strong><?php esc_html_e( 'Please check the form:', 'fettlebox-core' ); ?></strong>
				<ul><?php foreach ( $state['errors'] as $e ) : ?><li><?php echo esc_html( $e ); ?></li><?php endforeach; ?></ul>
			</div>
		<?php endif; ?>

		<form method="post" class="fb-form" novalidate>
			<?php wp_nonce_field( 'fettlebox_booking', '_fbnonce' ); ?>
			<input type="hidden" name="fettlebox_booking" value="1">
			<div class="fb-hp" aria-hidden="true"><label>Website <input type="text" name="fb_website" tabindex="-1" autocomplete="off"></label></div>

			<fieldset class="fb-types">
				<legend><?php esc_html_e( '1. What help do you need?', 'fettlebox-core' ); ?></legend>
				<?php foreach ( $types as $key => $t ) : ?>
					<label class="fb-type">
						<input type="radio" name="fb_type" value="<?php echo esc_attr( $key ); ?>" data-postcode="<?php echo $t['needs_postcode'] ? '1' : '0'; ?>" <?php checked( $old['type'], $key ); ?> required>
						<span class="fb-type__body">
							<span class="fb-type__head">
								<strong><?php echo esc_html( $t['label'] ); ?></strong>
								<span class="fb-type__price"><?php echo $t['price'] > 0 ? esc_html( ( 'fixer' === $key ? __( 'from ', 'fettlebox-core' ) : '' ) . fettlebox_core_money( $t['price'] ) ) : esc_html__( 'Free', 'fettlebox-core' ); ?></span>
							</span>
							<span class="fb-type__desc"><?php echo esc_html( $t['desc'] ); ?></span>
							<?php /* translators: %d: minutes */ ?>
							<span class="fb-type__meta"><?php echo esc_html( sprintf( __( '%d min', 'fettlebox-core' ), $t['minutes'] ) ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( '2. Pick a time', 'fettlebox-core' ); ?></legend>
				<div class="fb-row">
					<p class="fb-field">
						<label for="fb_date"><?php esc_html_e( 'Day', 'fettlebox-core' ); ?></label>
						<input type="date" id="fb_date" name="fb_date" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" value="<?php echo esc_attr( $old['date'] ); ?>" required>
						<small class="fb-help" data-closed-msg="<?php esc_attr_e( 'We are closed that day. Monday to Saturday only.', 'fettlebox-core' ); ?>"><?php esc_html_e( 'Monday to Saturday.', 'fettlebox-core' ); ?></small>
					</p>
				</div>
				<div class="fb-slots" role="radiogroup" aria-label="<?php esc_attr_e( 'Time', 'fettlebox-core' ); ?>">
					<?php foreach ( fettlebox_core_booking_slots() as $slot ) : ?>
						<label class="fb-slot"><input type="radio" name="fb_slot" value="<?php echo esc_attr( $slot ); ?>" <?php checked( $old['slot'], $slot ); ?>><span><?php echo esc_html( $slot ); ?></span></label>
					<?php endforeach; ?>
				</div>
				<?php /* translators: %s: timezone */ ?>
				<small class="fb-help"><?php echo esc_html( sprintf( __( 'Times are %s.', 'fettlebox-core' ), wp_timezone_string() ) ); ?></small>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( '3. About the repair', 'fettlebox-core' ); ?></legend>
				<div class="fb-row">
					<p class="fb-field">
						<label for="fb_appliance"><?php esc_html_e( 'Appliance', 'fettlebox-core' ); ?></label>
						<select id="fb_appliance" name="fb_appliance">
							<option value=""><?php esc_html_e( 'Choose…', 'fettlebox-core' ); ?></option>
							<?php if ( ! is_wp_error( $cats ) ) : foreach ( $cats as $c ) : ?>
								<option <?php selected( $old['appliance'], $c->name ); ?>><?php echo esc_html( $c->name ); ?></option>
							<?php endforeach; endif; ?>
							<option <?php selected( $old['appliance'], __( 'Something else', 'fettlebox-core' ) ); ?>><?php esc_html_e( 'Something else', 'fettlebox-core' ); ?></option>
						</select>
					</p>
					<p class="fb-field">
						<label for="fb_model"><?php esc_html_e( 'Model number', 'fettlebox-core' ); ?> <span class="fb-opt"><?php esc_html_e( '(if you have it)', 'fettlebox-core' ); ?></span></label>
						<input type="text" id="fb_model" name="fb_model" value="<?php echo esc_attr( $old['model'] ); ?>" maxlength="40" class="fb-mono">
					</p>
				</div>
				<p class="fb-field">
					<label for="fb_issue"><?php esc_html_e( 'What is going wrong?', 'fettlebox-core' ); ?></label>
					<textarea id="fb_issue" name="fb_issue" rows="3" maxlength="1500" placeholder="<?php esc_attr_e( 'e.g. Drum turns slowly and there is a burning smell after a few minutes.', 'fettlebox-core' ); ?>"><?php echo esc_textarea( $old['issue'] ); ?></textarea>
				</p>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( '4. Your details', 'fettlebox-core' ); ?></legend>
				<div class="fb-row">
					<p class="fb-field"><label for="fb_name"><?php esc_html_e( 'Name', 'fettlebox-core' ); ?></label><input type="text" id="fb_name" name="fb_name" value="<?php echo esc_attr( $old['name'] ); ?>" autocomplete="name" required></p>
					<p class="fb-field"><label for="fb_email"><?php esc_html_e( 'Email', 'fettlebox-core' ); ?></label><input type="email" id="fb_email" name="fb_email" value="<?php echo esc_attr( $old['email'] ); ?>" autocomplete="email" required></p>
				</div>
				<div class="fb-row">
					<p class="fb-field"><label for="fb_phone"><?php esc_html_e( 'Phone', 'fettlebox-core' ); ?> <span class="fb-opt"><?php esc_html_e( '(optional)', 'fettlebox-core' ); ?></span></label><input type="tel" id="fb_phone" name="fb_phone" value="<?php echo esc_attr( $old['phone'] ); ?>" autocomplete="tel"></p>
					<p class="fb-field fb-postcode"><label for="fb_postcode"><?php esc_html_e( 'ZIP / postcode', 'fettlebox-core' ); ?></label><input type="text" id="fb_postcode" name="fb_postcode" value="<?php echo esc_attr( $old['postcode'] ); ?>" autocomplete="postal-code"></p>
				</div>
				<label class="fb-check"><input type="checkbox" name="fb_consent" value="1" required> <?php esc_html_e( 'I agree to be contacted by email about this booking.', 'fettlebox-core' ); ?></label>
			</fieldset>

			<button type="submit" class="button fb-submit"><?php esc_html_e( 'Request my call', 'fettlebox-core' ); ?></button>
			<p class="fb-help"><?php esc_html_e( 'Paid calls are invoiced only after we confirm. Cancel free of charge up to 2 hours before.', 'fettlebox-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'fettlebox_booking', 'fettlebox_core_booking_shortcode' );

/* -------------------------------------------------------------------------
 * Admin.
 * ---------------------------------------------------------------------- */

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'fettlebox_booking', __( 'Booking', 'fettlebox-core' ), 'fettlebox_core_booking_metabox', 'fb_booking', 'normal', 'high' );
	}
);

/**
 * Booking metabox.
 *
 * @param WP_Post $post Post.
 */
function fettlebox_core_booking_metabox( $post ) {
	wp_nonce_field( 'fettlebox_booking_admin', '_fbadmin' );
	$status = get_post_meta( $post->ID, '_fb_status', true );
	echo wp_kses_post( fettlebox_core_booking_summary( $post->ID ) );
	?>
	<p style="margin-top:16px">
		<label for="fb_status"><strong><?php esc_html_e( 'Status', 'fettlebox-core' ); ?></strong></label><br>
		<select name="fb_status" id="fb_status">
			<?php foreach ( fettlebox_core_booking_statuses() as $k => $label ) : ?>
				<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $status, $k ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
		<span class="description"><?php esc_html_e( 'Changing to Confirmed or Cancelled emails the customer.', 'fettlebox-core' ); ?></span>
	</p>
	<p>
		<label for="fb_link"><strong><?php esc_html_e( 'Video call link', 'fettlebox-core' ); ?></strong></label><br>
		<input type="url" class="widefat" name="fb_link" id="fb_link" value="<?php echo esc_attr( get_post_meta( $post->ID, '_fb_link', true ) ); ?>" placeholder="https://">
	</p>
	<p>
		<label for="fb_note"><strong><?php esc_html_e( 'Internal note', 'fettlebox-core' ); ?></strong></label><br>
		<textarea class="widefat" rows="3" name="fb_note" id="fb_note"><?php echo esc_textarea( get_post_meta( $post->ID, '_fb_note', true ) ); ?></textarea>
	</p>
	<?php
}

/**
 * Save the metabox.
 *
 * @param int $post_id Post ID.
 */
function fettlebox_core_booking_save( $post_id ) {
	if ( ! isset( $_POST['_fbadmin'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_fbadmin'] ) ), 'fettlebox_booking_admin' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	update_post_meta( $post_id, '_fb_link', isset( $_POST['fb_link'] ) ? esc_url_raw( wp_unslash( $_POST['fb_link'] ) ) : '' );
	update_post_meta( $post_id, '_fb_note', isset( $_POST['fb_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fb_note'] ) ) : '' );
	$new = isset( $_POST['fb_status'] ) ? sanitize_key( wp_unslash( $_POST['fb_status'] ) ) : '';
	$old = get_post_meta( $post_id, '_fb_status', true );
	if ( array_key_exists( $new, fettlebox_core_booking_statuses() ) && $new !== $old ) {
		update_post_meta( $post_id, '_fb_status', $new );
		if ( in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
			fettlebox_core_booking_emails( $post_id, $new );
		}
	}
}
add_action( 'save_post_fb_booking', 'fettlebox_core_booking_save' );

add_filter(
	'manage_fb_booking_posts_columns',
	function ( $cols ) {
		return array(
			'cb'        => isset( $cols['cb'] ) ? $cols['cb'] : '',
			'title'     => __( 'Booking', 'fettlebox-core' ),
			'fb_when'   => __( 'When', 'fettlebox-core' ),
			'fb_model'  => __( 'Model', 'fettlebox-core' ),
			'fb_status' => __( 'Status', 'fettlebox-core' ),
			'date'      => __( 'Requested', 'fettlebox-core' ),
		);
	}
);

add_action(
	'manage_fb_booking_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'fb_when' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_fb_date', true ) . ' ' . get_post_meta( $post_id, '_fb_slot', true ) );
		} elseif ( 'fb_model' === $col ) {
			echo '<code>' . esc_html( get_post_meta( $post_id, '_fb_model', true ) ) . '</code>';
		} elseif ( 'fb_status' === $col ) {
			$s = fettlebox_core_booking_statuses();
			$k = get_post_meta( $post_id, '_fb_status', true );
			echo esc_html( isset( $s[ $k ] ) ? $s[ $k ] : $k );
		}
	},
	10,
	2
);
