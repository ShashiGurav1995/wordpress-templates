<?php
/**
 * Workshop booking: [panforge_booking].
 * Classes and sharpening drop-off slots have seat capacity; consults are one-to-one.
 * Bookings are stored as a private post type managed under "Bookings" in wp-admin.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookable services (filterable).
 *
 * @return array slug => array( label, description, price label, minutes, capacity )
 */
function panforge_core_booking_services() {
	return apply_filters(
		'panforge_booking_services',
		array(
			'sharpening'   => array( __( 'Knife sharpening drop-off', 'panforge-core' ), __( 'Whetstone-sharpened while you shop, or collect next day. Per knife.', 'panforge-core' ), '$8', 30, 10 ),
			'knife-skills' => array( __( 'Knife Skills 101', 'panforge-core' ), __( '2 hr hands-on class — grip, rock-chop, julienne, honing. Knife loaned.', 'panforge-core' ), '$65', 120, 8 ),
			'cast-iron'    => array( __( 'Cast-iron rescue clinic', 'panforge-core' ), __( '90 min — strip, re-season and cook in a rusty pan you bring', 'panforge-core' ), '$35', 90, 6 ),
			'pasta'        => array( __( 'Hand-rolled pasta workshop', 'panforge-core' ), __( '2.5 hr — pins, cutters and boards, take your pasta home', 'panforge-core' ), '$75', 150, 8 ),
			'kit-consult'  => array( __( '1-to-1 kitchen kit consult', 'panforge-core' ), __( '30 min video call — we build a starter kit around how you cook', 'panforge-core' ), __( 'Free', 'panforge-core' ), 30, 1 ),
		)
	);
}

/**
 * Time slots for a service (filterable).
 *
 * @param string $service Service slug.
 * @return string[]
 */
function panforge_core_booking_slots( $service = '' ) {
	$map = array(
		'sharpening'   => array( '09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00' ),
		'knife-skills' => array( '11:00', '18:30' ),
		'cast-iron'    => array( '14:00' ),
		'pasta'        => array( '10:30' ),
	);
	$slots = isset( $map[ $service ] ) ? $map[ $service ] : array( '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00' );
	return (array) apply_filters( 'panforge_booking_slots', $slots, $service );
}

/**
 * All distinct slots (for the form's time select).
 *
 * @return string[]
 */
function panforge_core_all_slots() {
	$all = array();
	foreach ( array_keys( panforge_core_booking_services() ) as $slug ) {
		$all = array_merge( $all, panforge_core_booking_slots( $slug ) );
	}
	$all = array_unique( $all );
	sort( $all );
	return $all;
}

/**
 * Booking statuses.
 *
 * @return array
 */
function panforge_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'panforge-core' ),
		'confirmed' => __( 'Confirmed', 'panforge-core' ),
		'completed' => __( 'Completed', 'panforge-core' ),
		'cancelled' => __( 'Cancelled', 'panforge-core' ),
	);
}

/**
 * Register the booking post type.
 */
function panforge_core_register_booking_type() {
	register_post_type(
		'pf_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings', 'panforge-core' ),
				'singular_name' => __( 'Booking', 'panforge-core' ),
				'edit_item'     => __( 'Edit booking', 'panforge-core' ),
				'all_items'     => __( 'All bookings', 'panforge-core' ),
				'add_new_item'  => __( 'Add booking', 'panforge-core' ),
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
add_action( 'init', 'panforge_core_register_booking_type' );

/**
 * Seats already taken for a service/date/time (cancelled bookings don't count).
 *
 * @param string $service Service.
 * @param string $date    Y-m-d.
 * @param string $time    H:i.
 * @param int    $exclude Booking id to ignore.
 * @return int
 */
function panforge_core_seats_taken( $service, $date, $time, $exclude = 0 ) {
	$ids = get_posts(
		array(
			'post_type'      => 'pf_booking',
			'post_status'    => 'any',
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'post__not_in'   => $exclude ? array( $exclude ) : array(),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_pf_service',
					'value' => $service,
				),
				array(
					'key'   => '_pf_date',
					'value' => $date,
				),
				array(
					'key'   => '_pf_time',
					'value' => $time,
				),
				array(
					'key'     => '_pf_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = 0;
	foreach ( $ids as $id ) {
		$taken += max( 1, (int) get_post_meta( $id, '_pf_guests', true ) );
	}
	return $taken;
}

/**
 * Shortcode output.
 *
 * @return string
 */
function panforge_core_booking_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification
	$state    = isset( $_GET['booking'] ) ? sanitize_key( wp_unslash( $_GET['booking'] ) ) : '';
	$service  = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : 'sharpening';
	// phpcs:enable
	$messages = array(
		'success' => __( 'Thank you — your booking request is in. We’ve emailed a summary, and we’ll confirm within one business day.', 'panforge-core' ),
		'full'    => __( 'Sorry, there aren’t enough seats left at that time. Please choose another time or date.', 'panforge-core' ),
		'slot'    => __( 'That time isn’t offered for the service you chose. Please pick one of the listed times.', 'panforge-core' ),
		'invalid' => __( 'Please check the form — a service, a future date, a time, your name and a valid email are required.', 'panforge-core' ),
		'expired' => __( 'Your session expired. Please submit the form again.', 'panforge-core' ),
	);
	$services = panforge_core_booking_services();
	if ( ! isset( $services[ $service ] ) ) {
		$service = (string) key( $services );
	}
	$today = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$max   = wp_date( 'Y-m-d', time() + 90 * DAY_IN_SECONDS );
	$slots = array();
	foreach ( array_keys( $services ) as $slug ) {
		$slots[ $slug ] = panforge_core_booking_slots( $slug );
	}

	ob_start();
	?>
	<div class="pf-booking" id="pf-booking">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="pf-notice<?php echo 'success' === $state ? ' pf-notice--ok' : ' pf-notice--error'; ?>" role="<?php echo 'success' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="" class="pf-booking__form" data-slots="<?php echo esc_attr( wp_json_encode( $slots ) ); ?>">
			<fieldset class="pf-booking__services">
				<legend><?php esc_html_e( '1. Choose a session', 'panforge-core' ); ?></legend>
				<?php foreach ( $services as $slug => $svc ) : ?>
					<label class="pf-service">
						<input type="radio" name="pf_service" value="<?php echo esc_attr( $slug ); ?>" data-capacity="<?php echo esc_attr( (int) $svc[4] ); ?>" <?php checked( $service, $slug ); ?> required>
						<span class="pf-service__price"><?php echo esc_html( $svc[2] ); ?></span>
						<strong><?php echo esc_html( $svc[0] ); ?></strong>
						<span><?php echo esc_html( $svc[1] ); ?></span>
						<?php if ( (int) $svc[4] > 1 ) : ?>
							<?php /* translators: %d: seats */ ?>
							<small><?php echo esc_html( sprintf( _n( 'Up to %d guest', 'Up to %d guests per session', (int) $svc[4], 'panforge-core' ), (int) $svc[4] ) ); ?></small>
						<?php endif; ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( '2. Pick a time', 'panforge-core' ); ?></legend>
				<div class="pf-form-grid">
					<p>
						<label for="pf-b-date"><?php esc_html_e( 'Date', 'panforge-core' ); ?></label>
						<input id="pf-b-date" type="date" name="pf_date" min="<?php echo esc_attr( $today ); ?>" max="<?php echo esc_attr( $max ); ?>" required>
					</p>
					<p>
						<label for="pf-b-time"><?php esc_html_e( 'Time', 'panforge-core' ); ?></label>
						<select id="pf-b-time" name="pf_time" required>
							<option value=""><?php esc_html_e( 'Select a time', 'panforge-core' ); ?></option>
							<?php foreach ( panforge_core_all_slots() as $slot ) : ?>
								<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( $slot ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="pf-b-guests"><?php esc_html_e( 'Guests', 'panforge-core' ); ?></label>
						<select id="pf-b-guests" name="pf_guests">
							<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
								<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?></option>
							<?php endfor; ?>
						</select>
					</p>
				</div>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( '3. Your details', 'panforge-core' ); ?></legend>
				<div class="pf-form-grid">
					<p>
						<label for="pf-b-name"><?php esc_html_e( 'Name', 'panforge-core' ); ?></label>
						<input id="pf-b-name" type="text" name="pf_name" autocomplete="name" required>
					</p>
					<p>
						<label for="pf-b-email"><?php esc_html_e( 'Email', 'panforge-core' ); ?></label>
						<input id="pf-b-email" type="email" name="pf_email" autocomplete="email" required>
					</p>
					<p>
						<label for="pf-b-phone"><?php esc_html_e( 'Phone (optional)', 'panforge-core' ); ?></label>
						<input id="pf-b-phone" type="tel" name="pf_phone" autocomplete="tel">
					</p>
				</div>
				<p>
					<label for="pf-b-notes"><?php esc_html_e( 'What do you cook most / what are you bringing? (optional)', 'panforge-core' ); ?></label>
					<textarea id="pf-b-notes" name="pf_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. 3 German knives and a chipped santoku; left-handed; vegetarian for the pasta class…', 'panforge-core' ); ?>"></textarea>
				</p>
			</fieldset>
			<?php wp_nonce_field( 'panforge_booking', 'panforge_booking_nonce' ); ?>
			<input type="hidden" name="panforge_booking_submit" value="1">
			<div class="pf-hp" aria-hidden="true"><label>Website <input type="text" name="pf_website" tabindex="-1" autocomplete="off"></label></div>
			<button type="submit" class="pf-btn"><?php esc_html_e( 'Request booking', 'panforge-core' ); ?></button>
			<p class="pf-small"><?php esc_html_e( 'Paid classes are invoiced after we confirm your seat. Free cancellation up to 48 hours before.', 'panforge-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'panforge_booking', 'panforge_core_booking_shortcode' );

/**
 * Redirect back to the form with a state flag.
 *
 * @param string $state   State key.
 * @param string $service Service to keep selected.
 */
function panforge_core_booking_redirect( $state, $service = '' ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$url = remove_query_arg( array( 'booking', 'service' ), $url );
	$url = add_query_arg(
		array_filter(
			array(
				'booking' => $state,
				'service' => $service,
			)
		),
		$url
	);
	wp_safe_redirect( $url . '#pf-booking' );
	exit;
}

/**
 * Handle form posts.
 */
function panforge_core_handle_booking() {
	if ( empty( $_POST['panforge_booking_submit'] ) ) {
		return;
	}
	if ( ! isset( $_POST['panforge_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['panforge_booking_nonce'] ) ), 'panforge_booking' ) ) {
		panforge_core_booking_redirect( 'expired' );
	}
	if ( ! empty( $_POST['pf_website'] ) ) { // Honeypot: pretend success.
		panforge_core_booking_redirect( 'success' );
	}
	$services = panforge_core_booking_services();
	$service  = isset( $_POST['pf_service'] ) ? sanitize_key( wp_unslash( $_POST['pf_service'] ) ) : '';
	$date     = isset( $_POST['pf_date'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_date'] ) ) : '';
	$time     = isset( $_POST['pf_time'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_time'] ) ) : '';
	$name     = isset( $_POST['pf_name'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_name'] ) ) : '';
	$email    = isset( $_POST['pf_email'] ) ? sanitize_email( wp_unslash( $_POST['pf_email'] ) ) : '';
	$phone    = isset( $_POST['pf_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['pf_phone'] ) ) : '';
	$notes    = isset( $_POST['pf_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pf_notes'] ) ) : '';
	$guests   = isset( $_POST['pf_guests'] ) ? max( 1, min( 4, absint( $_POST['pf_guests'] ) ) ) : 1;

	$date_ok = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date > wp_date( 'Y-m-d' );
	if ( ! isset( $services[ $service ] ) || ! $date_ok || ! $time || ! $name || ! is_email( $email ) ) {
		panforge_core_booking_redirect( 'invalid', $service );
	}
	if ( ! in_array( $time, panforge_core_booking_slots( $service ), true ) ) {
		panforge_core_booking_redirect( 'slot', $service );
	}
	$capacity = max( 1, (int) $services[ $service ][4] );
	if ( 1 === $capacity ) {
		$guests = 1;
	}
	if ( panforge_core_seats_taken( $service, $date, $time ) + $guests > $capacity ) {
		panforge_core_booking_redirect( 'full', $service );
	}

	$svc_label = $services[ $service ][0];
	$id        = wp_insert_post(
		array(
			'post_type'   => 'pf_booking',
			'post_status' => 'publish',
			/* translators: 1: service, 2: date, 3: time, 4: name */
			'post_title'  => sprintf( __( '%1$s — %2$s %3$s — %4$s', 'panforge-core' ), $svc_label, $date, $time, $name ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		panforge_core_booking_redirect( 'invalid', $service );
	}
	$meta = array(
		'_pf_service' => $service,
		'_pf_date'    => $date,
		'_pf_time'    => $time,
		'_pf_name'    => $name,
		'_pf_email'   => $email,
		'_pf_phone'   => $phone,
		'_pf_notes'   => $notes,
		'_pf_guests'  => $guests,
		'_pf_status'  => 'pending',
	);
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	$when = date_i18n( get_option( 'date_format' ), strtotime( $date ) ) . ' · ' . $time;
	$body = '<p>' . esc_html( sprintf( /* translators: %s: name */ __( 'Hi %s,', 'panforge-core' ), $name ) ) . '</p>'
		. '<p>' . esc_html__( 'Thanks for booking with Panforge. Here’s what we have:', 'panforge-core' ) . '</p>'
		. '<p><strong>' . esc_html( $svc_label ) . '</strong><br>' . esc_html( $when ) . '<br>'
		/* translators: %d: guests */
		. esc_html( sprintf( _n( '%d guest', '%d guests', $guests, 'panforge-core' ), $guests ) ) . '</p>'
		. '<p>' . esc_html__( 'This is a request — we’ll confirm by email within one business day. Need to change it? Just reply.', 'panforge-core' ) . '</p>';
	panforge_core_send_mail( $email, __( 'We’ve got your Panforge booking request', 'panforge-core' ), __( 'Booking request received', 'panforge-core' ), $body );

	$admin_body = '<p><strong>' . esc_html( $svc_label ) . '</strong> — ' . esc_html( $when ) . '</p>'
		. '<p>' . esc_html( $name ) . ' · ' . esc_html( $email ) . ( $phone ? ' · ' . esc_html( $phone ) : '' ) . '<br>'
		/* translators: %d: guests */
		. esc_html( sprintf( _n( '%d guest', '%d guests', $guests, 'panforge-core' ), $guests ) ) . '</p>'
		. ( $notes ? '<p>' . nl2br( esc_html( $notes ) ) . '</p>' : '' )
		. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Review booking', 'panforge-core' ) . '</a></p>';
	panforge_core_send_mail( get_option( 'admin_email' ), __( 'New booking request', 'panforge-core' ), __( 'New booking request', 'panforge-core' ), $admin_body );

	panforge_core_booking_redirect( 'success' );
}
add_action( 'template_redirect', 'panforge_core_handle_booking', 5 );

/**
 * Admin columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function panforge_core_booking_columns( $columns ) {
	return array(
		'cb'         => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'      => __( 'Booking', 'panforge-core' ),
		'pf_when'    => __( 'When', 'panforge-core' ),
		'pf_guests'  => __( 'Guests', 'panforge-core' ),
		'pf_contact' => __( 'Contact', 'panforge-core' ),
		'pf_status'  => __( 'Status', 'panforge-core' ),
	);
}
add_filter( 'manage_pf_booking_posts_columns', 'panforge_core_booking_columns' );

/**
 * Admin column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Booking id.
 */
function panforge_core_booking_column_value( $column, $post_id ) {
	$statuses = panforge_core_booking_statuses();
	switch ( $column ) {
		case 'pf_when':
			echo esc_html( get_post_meta( $post_id, '_pf_date', true ) . ' ' . get_post_meta( $post_id, '_pf_time', true ) );
			break;
		case 'pf_guests':
			echo esc_html( max( 1, (int) get_post_meta( $post_id, '_pf_guests', true ) ) );
			break;
		case 'pf_contact':
			$email = get_post_meta( $post_id, '_pf_email', true );
			echo esc_html( get_post_meta( $post_id, '_pf_name', true ) ) . '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			break;
		case 'pf_status':
			$status = get_post_meta( $post_id, '_pf_status', true );
			echo '<mark class="pf-bstatus pf-bstatus--' . esc_attr( $status ) . '">' . esc_html( isset( $statuses[ $status ] ) ? $statuses[ $status ] : $status ) . '</mark>';
			break;
	}
}
add_action( 'manage_pf_booking_posts_custom_column', 'panforge_core_booking_column_value', 10, 2 );

/**
 * Sort bookings by date by default in admin.
 *
 * @param WP_Query $q Query.
 */
function panforge_core_booking_admin_order( $q ) {
	if ( is_admin() && $q->is_main_query() && 'pf_booking' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_pf_date' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'panforge_core_booking_admin_order' );

/**
 * Booking details meta box.
 */
function panforge_core_booking_meta_box() {
	add_meta_box( 'pf-booking-details', __( 'Booking details', 'panforge-core' ), 'panforge_core_booking_meta_box_html', 'pf_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'panforge_core_booking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Booking.
 */
function panforge_core_booking_meta_box_html( $post ) {
	wp_nonce_field( 'panforge_booking_admin', 'panforge_booking_admin_nonce' );
	$services = panforge_core_booking_services();
	$service  = get_post_meta( $post->ID, '_pf_service', true );
	$status   = get_post_meta( $post->ID, '_pf_status', true );
	$fields   = array(
		'_pf_date'  => array( __( 'Date', 'panforge-core' ), 'date' ),
		'_pf_time'  => array( __( 'Time', 'panforge-core' ), 'text' ),
		'_pf_name'  => array( __( 'Name', 'panforge-core' ), 'text' ),
		'_pf_email' => array( __( 'Email', 'panforge-core' ), 'email' ),
		'_pf_phone' => array( __( 'Phone', 'panforge-core' ), 'text' ),
	);
	echo '<table class="form-table"><tbody>';
	echo '<tr><th><label for="pf_service">' . esc_html__( 'Service', 'panforge-core' ) . '</label></th><td><select id="pf_service" name="_pf_service">';
	foreach ( $services as $slug => $svc ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $service, $slug, false ) . '>' . esc_html( $svc[0] ) . '</option>';
	}
	echo '</select></td></tr>';
	foreach ( $fields as $key => $f ) {
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td><input class="regular-text" type="' . esc_attr( $f[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( get_post_meta( $post->ID, $key, true ) ) . '"></td></tr>';
	}
	echo '<tr><th><label for="_pf_guests">' . esc_html__( 'Guests', 'panforge-core' ) . '</label></th><td><input type="number" min="1" max="20" id="_pf_guests" name="_pf_guests" value="' . esc_attr( max( 1, (int) get_post_meta( $post->ID, '_pf_guests', true ) ) ) . '"></td></tr>';
	echo '<tr><th>' . esc_html__( 'Notes', 'panforge-core' ) . '</th><td>' . nl2br( esc_html( get_post_meta( $post->ID, '_pf_notes', true ) ) ) . '</td></tr>';
	echo '<tr><th><label for="_pf_status">' . esc_html__( 'Status', 'panforge-core' ) . '</label></th><td><select id="_pf_status" name="_pf_status">';
	foreach ( panforge_core_booking_statuses() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $status, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer.', 'panforge-core' ) . '</p></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save the meta box; email on Confirmed/Cancelled.
 *
 * @param int $post_id Booking id.
 */
function panforge_core_save_booking( $post_id ) {
	if ( ! isset( $_POST['panforge_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['panforge_booking_admin_nonce'] ) ), 'panforge_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$old_status = get_post_meta( $post_id, '_pf_status', true );
	$services   = panforge_core_booking_services();
	if ( isset( $_POST['_pf_service'] ) && isset( $services[ sanitize_key( wp_unslash( $_POST['_pf_service'] ) ) ] ) ) {
		update_post_meta( $post_id, '_pf_service', sanitize_key( wp_unslash( $_POST['_pf_service'] ) ) );
	}
	foreach ( array( '_pf_date', '_pf_time', '_pf_name', '_pf_phone' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_pf_email'] ) ) {
		update_post_meta( $post_id, '_pf_email', sanitize_email( wp_unslash( $_POST['_pf_email'] ) ) );
	}
	if ( isset( $_POST['_pf_guests'] ) ) {
		update_post_meta( $post_id, '_pf_guests', max( 1, absint( $_POST['_pf_guests'] ) ) );
	}
	$status = isset( $_POST['_pf_status'] ) ? sanitize_key( wp_unslash( $_POST['_pf_status'] ) ) : $old_status;
	if ( ! array_key_exists( $status, panforge_core_booking_statuses() ) ) {
		return;
	}
	update_post_meta( $post_id, '_pf_status', $status );

	if ( $status === $old_status || ! in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		return;
	}
	$email   = get_post_meta( $post_id, '_pf_email', true );
	$service = get_post_meta( $post_id, '_pf_service', true );
	$label   = isset( $services[ $service ] ) ? $services[ $service ][0] : __( 'your session', 'panforge-core' );
	$when    = get_post_meta( $post_id, '_pf_date', true ) . ' · ' . get_post_meta( $post_id, '_pf_time', true );
	if ( ! is_email( $email ) ) {
		return;
	}
	if ( 'confirmed' === $status ) {
		$body = '<p>' . esc_html__( 'You’re booked in! See you at the bench.', 'panforge-core' ) . '</p><p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p>'
			. '<p>' . esc_html__( 'For classes: wear closed shoes and bring an apron. For sharpening: wrap each knife in a tea towel or blade guard — please don’t carry them loose.', 'panforge-core' ) . '</p>';
		panforge_core_send_mail( $email, __( 'Your Panforge booking is confirmed', 'panforge-core' ), __( 'Booking confirmed', 'panforge-core' ), $body );
	} else {
		$body = '<p>' . esc_html__( 'Your booking has been cancelled:', 'panforge-core' ) . '</p><p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p>'
			. '<p><a href="' . esc_url( panforge_core_page_url( 'booking' ) ) . '">' . esc_html__( 'Choose a new time', 'panforge-core' ) . '</a></p>';
		panforge_core_send_mail( $email, __( 'Your Panforge booking was cancelled', 'panforge-core' ), __( 'Booking cancelled', 'panforge-core' ), $body );
	}
}
add_action( 'save_post_pf_booking', 'panforge_core_save_booking' );

/**
 * Admin status colours.
 */
function panforge_core_booking_admin_css() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'pf_booking' !== $screen->post_type ) {
		return;
	}
	echo '<style>.pf-bstatus{padding:3px 8px;border-radius:99px;background:#f1e7d6;color:#3b241a}.pf-bstatus--confirmed{background:#e3ecd4;color:#2f4a1d}.pf-bstatus--cancelled{background:#f6dbe1;color:#8a1f3a}.pf-bstatus--completed{background:#e5e5e5;color:#333}</style>';
}
add_action( 'admin_head', 'panforge_core_booking_admin_css' );
