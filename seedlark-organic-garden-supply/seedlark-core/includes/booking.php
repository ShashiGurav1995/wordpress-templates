<?php
/**
 * Garden consult / soil test / pickup booking: [seedlark_booking].
 * Bookings are stored as a private post type managed under "Bookings" in wp-admin.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookable services (filterable).
 *
 * @return array slug => array( label, description, price label, minutes )
 */
function seedlark_core_booking_services() {
	return apply_filters(
		'seedlark_booking_services',
		array(
			'planning-call' => array( __( 'Garden planning call', 'seedlark-core' ), __( '20 min video/phone with a grower', 'seedlark-core' ), __( 'Free', 'seedlark-core' ), 20 ),
			'soil-test'     => array( __( 'Soil test + amendment plan', 'seedlark-core' ), __( 'Kit mailed to you, results in ~10 days', 'seedlark-core' ), '$29', 15 ),
			'bed-design'    => array( __( 'Raised-bed design session', 'seedlark-core' ), __( '45 min layout & planting map', 'seedlark-core' ), '$59', 45 ),
			'pickup'        => array( __( 'Curbside pickup slot', 'seedlark-core' ), __( 'Collect a paid order locally', 'seedlark-core' ), __( 'Free', 'seedlark-core' ), 15 ),
		)
	);
}

/**
 * Time slots (filterable).
 *
 * @return string[]
 */
function seedlark_core_booking_slots() {
	return apply_filters( 'seedlark_booking_slots', array( '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00' ) );
}

/**
 * Booking statuses.
 *
 * @return array
 */
function seedlark_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'seedlark-core' ),
		'confirmed' => __( 'Confirmed', 'seedlark-core' ),
		'completed' => __( 'Completed', 'seedlark-core' ),
		'cancelled' => __( 'Cancelled', 'seedlark-core' ),
	);
}

/**
 * Register the booking post type.
 */
function seedlark_core_register_booking_type() {
	register_post_type(
		'sl_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings', 'seedlark-core' ),
				'singular_name' => __( 'Booking', 'seedlark-core' ),
				'edit_item'     => __( 'Edit booking', 'seedlark-core' ),
				'all_items'     => __( 'All bookings', 'seedlark-core' ),
				'add_new_item'  => __( 'Add booking', 'seedlark-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 56,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'seedlark_core_register_booking_type' );

/**
 * Hidden fields for the booking form.
 */
function seedlark_core_booking_form_hidden() {
	wp_nonce_field( 'seedlark_booking', 'seedlark_booking_nonce' );
	echo '<input type="hidden" name="seedlark_booking_submit" value="1">';
	echo '<div class="sl-hp" aria-hidden="true"><label>Website <input type="text" name="sl_website" tabindex="-1" autocomplete="off"></label></div>';
}

/**
 * Shortcode output.
 *
 * @return string
 */
function seedlark_core_booking_shortcode() {
	$state    = isset( $_GET['booking'] ) ? sanitize_key( wp_unslash( $_GET['booking'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$messages = array(
		'success' => __( 'Thanks — your booking request is in. We’ve emailed a confirmation and a grower will be in touch within one business day.', 'seedlark-core' ),
		'taken'   => __( 'Sorry, that time was just taken. Please choose another slot.', 'seedlark-core' ),
		'invalid' => __( 'Please check the form — a valid service, future date, time, name and email are required.', 'seedlark-core' ),
		'expired' => __( 'Your session expired. Please submit the form again.', 'seedlark-core' ),
	);
	$today    = wp_date( 'Y-m-d' );
	$max      = wp_date( 'Y-m-d', time() + 90 * DAY_IN_SECONDS );
	$service  = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : 'planning-call'; // phpcs:ignore WordPress.Security.NonceVerification

	ob_start();
	?>
	<div class="sl-booking" id="sl-booking">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="sl-notice<?php echo 'success' === $state ? '' : ' sl-notice--error'; ?>" role="<?php echo 'success' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="">
			<fieldset class="sl-booking__services">
				<legend><?php esc_html_e( 'Choose a service', 'seedlark-core' ); ?></legend>
				<?php foreach ( seedlark_core_booking_services() as $slug => $svc ) : ?>
					<label class="sl-service">
						<input type="radio" name="sl_service" value="<?php echo esc_attr( $slug ); ?>" <?php checked( $service, $slug ); ?> required>
						<em><?php echo esc_html( $svc[2] ); ?></em>
						<strong><?php echo esc_html( $svc[0] ); ?></strong>
						<span><?php echo esc_html( $svc[1] ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<div class="sl-form-grid">
				<div>
					<label for="sl-b-date"><?php esc_html_e( 'Date', 'seedlark-core' ); ?></label>
					<input id="sl-b-date" type="date" name="sl_date" min="<?php echo esc_attr( $today ); ?>" max="<?php echo esc_attr( $max ); ?>" required>
				</div>
				<div>
					<label for="sl-b-time"><?php esc_html_e( 'Time', 'seedlark-core' ); ?></label>
					<select id="sl-b-time" name="sl_time" required>
						<option value=""><?php esc_html_e( 'Select a time', 'seedlark-core' ); ?></option>
						<?php foreach ( seedlark_core_booking_slots() as $slot ) : ?>
							<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( date_i18n( get_option( 'time_format' ), strtotime( '2000-01-01 ' . $slot ) ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div>
					<label for="sl-b-name"><?php esc_html_e( 'Your name', 'seedlark-core' ); ?></label>
					<input id="sl-b-name" type="text" name="sl_name" autocomplete="name" required>
				</div>
				<div>
					<label for="sl-b-email"><?php esc_html_e( 'Email', 'seedlark-core' ); ?></label>
					<input id="sl-b-email" type="email" name="sl_email" autocomplete="email" required>
				</div>
				<div>
					<label for="sl-b-phone"><?php esc_html_e( 'Phone (optional)', 'seedlark-core' ); ?></label>
					<input id="sl-b-phone" type="tel" name="sl_phone" autocomplete="tel">
				</div>
				<div>
					<label for="sl-b-zone"><?php esc_html_e( 'ZIP or growing zone', 'seedlark-core' ); ?></label>
					<input id="sl-b-zone" type="text" name="sl_zone" placeholder="<?php esc_attr_e( 'e.g. 97214 or Zone 8b', 'seedlark-core' ); ?>">
				</div>
				<div class="sl-full">
					<label for="sl-b-notes"><?php esc_html_e( 'Tell us about your garden', 'seedlark-core' ); ?></label>
					<textarea id="sl-b-notes" name="sl_notes" rows="4" placeholder="<?php esc_attr_e( 'Bed sizes, sun, what you want to grow, problems you’re seeing…', 'seedlark-core' ); ?>"></textarea>
				</div>
				<div class="sl-full">
					<?php seedlark_core_booking_form_hidden(); ?>
					<button type="submit" class="sl-btn"><?php esc_html_e( 'Request booking', 'seedlark-core' ); ?></button>
				</div>
			</div>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'seedlark_booking', 'seedlark_core_booking_shortcode' );

/**
 * Handle submissions (POST → redirect → GET).
 */
function seedlark_core_handle_booking() {
	if ( empty( $_POST['seedlark_booking_submit'] ) ) {
		return;
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'booking' ), $back );
	$go   = static function ( $state ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'booking', $state, $back ) . '#sl-booking' );
		exit;
	};

	if ( ! isset( $_POST['seedlark_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['seedlark_booking_nonce'] ) ), 'seedlark_booking' ) ) {
		$go( 'expired' );
	}
	if ( ! empty( $_POST['sl_website'] ) ) { // Honeypot: pretend success.
		$go( 'success' );
	}

	$services = seedlark_core_booking_services();
	$service  = isset( $_POST['sl_service'] ) ? sanitize_key( wp_unslash( $_POST['sl_service'] ) ) : '';
	$date     = isset( $_POST['sl_date'] ) ? sanitize_text_field( wp_unslash( $_POST['sl_date'] ) ) : '';
	$time     = isset( $_POST['sl_time'] ) ? sanitize_text_field( wp_unslash( $_POST['sl_time'] ) ) : '';
	$name     = isset( $_POST['sl_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sl_name'] ) ) : '';
	$email    = isset( $_POST['sl_email'] ) ? sanitize_email( wp_unslash( $_POST['sl_email'] ) ) : '';
	$phone    = isset( $_POST['sl_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['sl_phone'] ) ) : '';
	$zone     = isset( $_POST['sl_zone'] ) ? sanitize_text_field( wp_unslash( $_POST['sl_zone'] ) ) : '';
	$notes    = isset( $_POST['sl_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sl_notes'] ) ) : '';

	$valid_date = (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date >= wp_date( 'Y-m-d' );
	if ( ! isset( $services[ $service ] ) || ! $valid_date || ! in_array( $time, seedlark_core_booking_slots(), true ) || ! $name || ! is_email( $email ) ) {
		$go( 'invalid' );
	}

	$clash = get_posts(
		array(
			'post_type'      => 'sl_booking',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_sl_date', 'value' => $date ),
				array( 'key' => '_sl_time', 'value' => $time ),
				array( 'key' => '_sl_status', 'value' => 'cancelled', 'compare' => '!=' ),
			),
		)
	);
	if ( $clash ) {
		$go( 'taken' );
	}

	$booking_id = wp_insert_post(
		array(
			'post_type'   => 'sl_booking',
			'post_status' => 'publish',
			'post_title'  => sprintf( '%s — %s — %s %s', $services[ $service ][0], $name, $date, $time ),
			'meta_input'  => array(
				'_sl_service' => $service,
				'_sl_date'    => $date,
				'_sl_time'    => $time,
				'_sl_name'    => $name,
				'_sl_email'   => $email,
				'_sl_phone'   => $phone,
				'_sl_zone'    => $zone,
				'_sl_notes'   => $notes,
				'_sl_status'  => 'pending',
			),
		),
		true
	);
	if ( is_wp_error( $booking_id ) ) {
		$go( 'invalid' );
	}

	$when    = date_i18n( get_option( 'date_format' ), strtotime( $date ) ) . ' · ' . date_i18n( get_option( 'time_format' ), strtotime( '2000-01-01 ' . $time ) );
	$summary = '<table cellpadding="6" style="border-collapse:collapse;width:100%">'
		. '<tr><th align="left">' . esc_html__( 'Service', 'seedlark-core' ) . '</th><td>' . esc_html( $services[ $service ][0] ) . ' (' . esc_html( $services[ $service ][2] ) . ')</td></tr>'
		. '<tr><th align="left">' . esc_html__( 'When', 'seedlark-core' ) . '</th><td>' . esc_html( $when ) . '</td></tr>'
		. '<tr><th align="left">' . esc_html__( 'Name', 'seedlark-core' ) . '</th><td>' . esc_html( $name ) . '</td></tr>'
		. ( $zone ? '<tr><th align="left">' . esc_html__( 'Zone', 'seedlark-core' ) . '</th><td>' . esc_html( $zone ) . '</td></tr>' : '' )
		. ( $notes ? '<tr><th align="left">' . esc_html__( 'Notes', 'seedlark-core' ) . '</th><td>' . nl2br( esc_html( $notes ) ) . '</td></tr>' : '' )
		. '</table>';

	seedlark_core_send_mail(
		$email,
		/* translators: %s: site name */
		sprintf( __( 'We received your booking request — %s', 'seedlark-core' ), get_bloginfo( 'name' ) ),
		__( 'Booking request received', 'seedlark-core' ),
		'<p>' . esc_html( sprintf( /* translators: %s: customer name */ __( 'Hi %s,', 'seedlark-core' ), $name ) ) . '</p><p>' . esc_html__( 'Thanks for booking with us. Here are the details — we’ll confirm within one business day.', 'seedlark-core' ) . '</p>' . $summary
	);
	seedlark_core_send_mail(
		get_option( 'admin_email' ),
		/* translators: 1: service, 2: date/time */
		sprintf( __( 'New booking: %1$s on %2$s', 'seedlark-core' ), $services[ $service ][0], $when ),
		__( 'New booking request', 'seedlark-core' ),
		$summary . '<p>' . esc_html( $email ) . ( $phone ? ' · ' . esc_html( $phone ) : '' ) . '</p><p><a href="' . esc_url( admin_url( 'post.php?post=' . $booking_id . '&action=edit' ) ) . '">' . esc_html__( 'Manage booking', 'seedlark-core' ) . '</a></p>'
	);

	$go( 'success' );
}
add_action( 'template_redirect', 'seedlark_core_handle_booking' );

/**
 * Booking details meta box.
 */
function seedlark_core_booking_meta_box() {
	add_meta_box( 'sl-booking-details', __( 'Booking details', 'seedlark-core' ), 'seedlark_core_booking_meta_box_html', 'sl_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'seedlark_core_booking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function seedlark_core_booking_meta_box_html( $post ) {
	wp_nonce_field( 'seedlark_booking_admin', 'seedlark_booking_admin_nonce' );
	$services = seedlark_core_booking_services();
	$fields   = array(
		'_sl_service' => __( 'Service', 'seedlark-core' ),
		'_sl_date'    => __( 'Date (YYYY-MM-DD)', 'seedlark-core' ),
		'_sl_time'    => __( 'Time (HH:MM)', 'seedlark-core' ),
		'_sl_name'    => __( 'Name', 'seedlark-core' ),
		'_sl_email'   => __( 'Email', 'seedlark-core' ),
		'_sl_phone'   => __( 'Phone', 'seedlark-core' ),
		'_sl_zone'    => __( 'ZIP / zone', 'seedlark-core' ),
	);
	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $label ) {
		$val = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( '_sl_service' === $key ) {
			echo '<select id="_sl_service" name="_sl_service">';
			foreach ( $services as $slug => $svc ) {
				echo '<option value="' . esc_attr( $slug ) . '"' . selected( $val, $slug, false ) . '>' . esc_html( $svc[0] ) . '</option>';
			}
			echo '</select>';
		} else {
			echo '<input class="regular-text" type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '">';
		}
		echo '</td></tr>';
	}
	echo '<tr><th><label for="_sl_status">' . esc_html__( 'Status', 'seedlark-core' ) . '</label></th><td><select id="_sl_status" name="_sl_status">';
	$current = get_post_meta( $post->ID, '_sl_status', true );
	foreach ( seedlark_core_booking_statuses() as $slug => $label ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $current, $slug, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer.', 'seedlark-core' ) . '</p></td></tr>';
	echo '<tr><th><label for="_sl_notes">' . esc_html__( 'Customer notes', 'seedlark-core' ) . '</label></th><td><textarea class="large-text" rows="5" id="_sl_notes" name="_sl_notes">' . esc_textarea( get_post_meta( $post->ID, '_sl_notes', true ) ) . '</textarea></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save booking edits; email the customer on confirm/cancel.
 *
 * @param int $post_id Post.
 */
function seedlark_core_save_booking( $post_id ) {
	if ( ! isset( $_POST['seedlark_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['seedlark_booking_admin_nonce'] ) ), 'seedlark_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$old_status = get_post_meta( $post_id, '_sl_status', true );
	foreach ( array( '_sl_service', '_sl_date', '_sl_time', '_sl_name', '_sl_phone', '_sl_zone' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_sl_email'] ) ) {
		update_post_meta( $post_id, '_sl_email', sanitize_email( wp_unslash( $_POST['_sl_email'] ) ) );
	}
	if ( isset( $_POST['_sl_notes'] ) ) {
		update_post_meta( $post_id, '_sl_notes', sanitize_textarea_field( wp_unslash( $_POST['_sl_notes'] ) ) );
	}
	$new_status = isset( $_POST['_sl_status'] ) ? sanitize_key( wp_unslash( $_POST['_sl_status'] ) ) : $old_status;
	if ( ! array_key_exists( $new_status, seedlark_core_booking_statuses() ) ) {
		$new_status = 'pending';
	}
	update_post_meta( $post_id, '_sl_status', $new_status );

	if ( $new_status !== $old_status && in_array( $new_status, array( 'confirmed', 'cancelled' ), true ) ) {
		$email    = get_post_meta( $post_id, '_sl_email', true );
		$services = seedlark_core_booking_services();
		$service  = get_post_meta( $post_id, '_sl_service', true );
		$label    = isset( $services[ $service ] ) ? $services[ $service ][0] : '';
		$date     = get_post_meta( $post_id, '_sl_date', true );
		$time     = get_post_meta( $post_id, '_sl_time', true );
		$when     = date_i18n( get_option( 'date_format' ), strtotime( $date ) ) . ' · ' . date_i18n( get_option( 'time_format' ), strtotime( '2000-01-01 ' . $time ) );
		if ( is_email( $email ) ) {
			$confirmed = 'confirmed' === $new_status;
			seedlark_core_send_mail(
				$email,
				$confirmed ? __( 'Your booking is confirmed', 'seedlark-core' ) : __( 'Your booking was cancelled', 'seedlark-core' ),
				$confirmed ? __( 'See you soon!', 'seedlark-core' ) : __( 'Booking cancelled', 'seedlark-core' ),
				'<p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p><p>'
				. ( $confirmed
					? esc_html__( 'We’ll send joining details (or pickup directions) the day before. Reply to this email if you need to reschedule.', 'seedlark-core' )
					: esc_html__( 'If this is unexpected, reply to this email or book a new time on our website.', 'seedlark-core' ) )
				. '</p><p><a href="' . esc_url( seedlark_core_page_url( 'booking' ) ) . '">' . esc_html__( 'Manage or book another time', 'seedlark-core' ) . '</a></p>'
			);
		}
	}
}
add_action( 'save_post_sl_booking', 'seedlark_core_save_booking' );

/**
 * Admin list columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function seedlark_core_booking_columns( $cols ) {
	return array(
		'cb'         => $cols['cb'],
		'title'      => __( 'Booking', 'seedlark-core' ),
		'sl_when'    => __( 'When', 'seedlark-core' ),
		'sl_contact' => __( 'Contact', 'seedlark-core' ),
		'sl_status'  => __( 'Status', 'seedlark-core' ),
		'date'       => __( 'Requested', 'seedlark-core' ),
	);
}
add_filter( 'manage_sl_booking_posts_columns', 'seedlark_core_booking_columns' );

/**
 * Column values.
 *
 * @param string $col     Column.
 * @param int    $post_id Post.
 */
function seedlark_core_booking_column_values( $col, $post_id ) {
	if ( 'sl_when' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_sl_date', true ) . ' ' . get_post_meta( $post_id, '_sl_time', true ) );
	} elseif ( 'sl_contact' === $col ) {
		$email = get_post_meta( $post_id, '_sl_email', true );
		echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a><br>' . esc_html( get_post_meta( $post_id, '_sl_phone', true ) );
	} elseif ( 'sl_status' === $col ) {
		$statuses = seedlark_core_booking_statuses();
		$status   = get_post_meta( $post_id, '_sl_status', true );
		echo '<strong>' . esc_html( isset( $statuses[ $status ] ) ? $statuses[ $status ] : $status ) . '</strong>';
	}
}
add_action( 'manage_sl_booking_posts_custom_column', 'seedlark_core_booking_column_values', 10, 2 );
