<?php
/**
 * Bake Lab booking: [crumbwright_booking].
 * Classes have seat capacity; consults and pickup slots are one-to-one or small capacity.
 * Bookings are stored as a private post type managed under "Bookings" in wp-admin.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookable services (filterable).
 *
 * @return array slug => array( label, description, price label, minutes, capacity )
 */
function crumbwright_core_booking_services() {
	return apply_filters(
		'crumbwright_booking_services',
		array(
			'ask-a-chef'       => array( __( 'Ask a pastry chef', 'crumbwright-core' ), __( '20 min video call — troubleshoot a recipe or plan a bake', 'crumbwright-core' ), __( 'Free', 'crumbwright-core' ), 20, 1 ),
			'starter-clinic'   => array( __( 'Sourdough starter clinic', 'crumbwright-core' ), __( '45 min small-group session, starter included', 'crumbwright-core' ), '$25', 45, 6 ),
			'lamination-class' => array( __( 'Croissant & lamination class', 'crumbwright-core' ), __( '3 hr hands-on class, all ingredients included', 'crumbwright-core' ), '$85', 180, 8 ),
			'wholesale'        => array( __( 'Cottage-bakery wholesale consult', 'crumbwright-core' ), __( '30 min — case pricing for home & micro bakeries', 'crumbwright-core' ), __( 'Free', 'crumbwright-core' ), 30, 1 ),
			'pickup'           => array( __( 'Pantry pickup slot', 'crumbwright-core' ), __( 'Collect a paid order from our kitchen door', 'crumbwright-core' ), __( 'Free', 'crumbwright-core' ), 15, 4 ),
		)
	);
}

/**
 * Time slots for a service (filterable).
 *
 * @param string $service Service slug.
 * @return string[]
 */
function crumbwright_core_booking_slots( $service = '' ) {
	$map = array(
		'starter-clinic'   => array( '10:00', '14:00' ),
		'lamination-class' => array( '10:00' ),
	);
	$slots = isset( $map[ $service ] ) ? $map[ $service ] : array( '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00' );
	return (array) apply_filters( 'crumbwright_booking_slots', $slots, $service );
}

/**
 * All distinct slots (for the form's time select).
 *
 * @return string[]
 */
function crumbwright_core_all_slots() {
	$all = array();
	foreach ( array_keys( crumbwright_core_booking_services() ) as $slug ) {
		$all = array_merge( $all, crumbwright_core_booking_slots( $slug ) );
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
function crumbwright_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'crumbwright-core' ),
		'confirmed' => __( 'Confirmed', 'crumbwright-core' ),
		'completed' => __( 'Completed', 'crumbwright-core' ),
		'cancelled' => __( 'Cancelled', 'crumbwright-core' ),
	);
}

/**
 * Register the booking post type.
 */
function crumbwright_core_register_booking_type() {
	register_post_type(
		'cw_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings', 'crumbwright-core' ),
				'singular_name' => __( 'Booking', 'crumbwright-core' ),
				'edit_item'     => __( 'Edit booking', 'crumbwright-core' ),
				'all_items'     => __( 'All bookings', 'crumbwright-core' ),
				'add_new_item'  => __( 'Add booking', 'crumbwright-core' ),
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
add_action( 'init', 'crumbwright_core_register_booking_type' );

/**
 * Seats already taken for a service/date/time (cancelled bookings don't count).
 *
 * @param string $service Service.
 * @param string $date    Y-m-d.
 * @param string $time    H:i.
 * @param int    $exclude Booking id to ignore.
 * @return int
 */
function crumbwright_core_seats_taken( $service, $date, $time, $exclude = 0 ) {
	$ids = get_posts(
		array(
			'post_type'      => 'cw_booking',
			'post_status'    => 'any',
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'post__not_in'   => $exclude ? array( $exclude ) : array(),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_cw_service',
					'value' => $service,
				),
				array(
					'key'   => '_cw_date',
					'value' => $date,
				),
				array(
					'key'   => '_cw_time',
					'value' => $time,
				),
				array(
					'key'     => '_cw_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = 0;
	foreach ( $ids as $id ) {
		$taken += max( 1, (int) get_post_meta( $id, '_cw_guests', true ) );
	}
	return $taken;
}

/**
 * Shortcode output.
 *
 * @return string
 */
function crumbwright_core_booking_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification
	$state    = isset( $_GET['booking'] ) ? sanitize_key( wp_unslash( $_GET['booking'] ) ) : '';
	$service  = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : 'ask-a-chef';
	// phpcs:enable
	$messages = array(
		'success' => __( 'Thank you — your booking request is in. We’ve emailed a summary, and we’ll confirm within one business day.', 'crumbwright-core' ),
		'full'    => __( 'Sorry, there aren’t enough seats left at that time. Please choose another time or date.', 'crumbwright-core' ),
		'slot'    => __( 'That time isn’t offered for the service you chose. Please pick one of the listed times.', 'crumbwright-core' ),
		'invalid' => __( 'Please check the form — a service, a future date, a time, your name and a valid email are required.', 'crumbwright-core' ),
		'expired' => __( 'Your session expired. Please submit the form again.', 'crumbwright-core' ),
	);
	$services = crumbwright_core_booking_services();
	if ( ! isset( $services[ $service ] ) ) {
		$service = (string) key( $services );
	}
	$today = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$max   = wp_date( 'Y-m-d', time() + 90 * DAY_IN_SECONDS );
	$slots = array();
	foreach ( array_keys( $services ) as $slug ) {
		$slots[ $slug ] = crumbwright_core_booking_slots( $slug );
	}

	ob_start();
	?>
	<div class="cw-booking" id="cw-booking">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="cw-notice<?php echo 'success' === $state ? ' cw-notice--ok' : ' cw-notice--error'; ?>" role="<?php echo 'success' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="" class="cw-booking__form" data-slots="<?php echo esc_attr( wp_json_encode( $slots ) ); ?>">
			<fieldset class="cw-booking__services">
				<legend><?php esc_html_e( '1. Choose a session', 'crumbwright-core' ); ?></legend>
				<?php foreach ( $services as $slug => $svc ) : ?>
					<label class="cw-service">
						<input type="radio" name="cw_service" value="<?php echo esc_attr( $slug ); ?>" data-capacity="<?php echo esc_attr( (int) $svc[4] ); ?>" <?php checked( $service, $slug ); ?> required>
						<span class="cw-service__price"><?php echo esc_html( $svc[2] ); ?></span>
						<strong><?php echo esc_html( $svc[0] ); ?></strong>
						<span><?php echo esc_html( $svc[1] ); ?></span>
						<?php if ( (int) $svc[4] > 1 ) : ?>
							<?php /* translators: %d: seats */ ?>
							<small><?php echo esc_html( sprintf( _n( 'Up to %d guest', 'Up to %d guests per session', (int) $svc[4], 'crumbwright-core' ), (int) $svc[4] ) ); ?></small>
						<?php endif; ?>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( '2. Pick a time', 'crumbwright-core' ); ?></legend>
				<div class="cw-form-grid">
					<p>
						<label for="cw-b-date"><?php esc_html_e( 'Date', 'crumbwright-core' ); ?></label>
						<input id="cw-b-date" type="date" name="cw_date" min="<?php echo esc_attr( $today ); ?>" max="<?php echo esc_attr( $max ); ?>" required>
					</p>
					<p>
						<label for="cw-b-time"><?php esc_html_e( 'Time', 'crumbwright-core' ); ?></label>
						<select id="cw-b-time" name="cw_time" required>
							<option value=""><?php esc_html_e( 'Select a time', 'crumbwright-core' ); ?></option>
							<?php foreach ( crumbwright_core_all_slots() as $slot ) : ?>
								<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( $slot ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="cw-b-guests"><?php esc_html_e( 'Guests', 'crumbwright-core' ); ?></label>
						<select id="cw-b-guests" name="cw_guests">
							<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
								<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?></option>
							<?php endfor; ?>
						</select>
					</p>
				</div>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( '3. Your details', 'crumbwright-core' ); ?></legend>
				<div class="cw-form-grid">
					<p>
						<label for="cw-b-name"><?php esc_html_e( 'Name', 'crumbwright-core' ); ?></label>
						<input id="cw-b-name" type="text" name="cw_name" autocomplete="name" required>
					</p>
					<p>
						<label for="cw-b-email"><?php esc_html_e( 'Email', 'crumbwright-core' ); ?></label>
						<input id="cw-b-email" type="email" name="cw_email" autocomplete="email" required>
					</p>
					<p>
						<label for="cw-b-phone"><?php esc_html_e( 'Phone (optional)', 'crumbwright-core' ); ?></label>
						<input id="cw-b-phone" type="tel" name="cw_phone" autocomplete="tel">
					</p>
				</div>
				<p>
					<label for="cw-b-notes"><?php esc_html_e( 'What are you baking? (optional)', 'crumbwright-core' ); ?></label>
					<textarea id="cw-b-notes" name="cw_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. My croissants leak butter in the oven; my starter smells like nail-polish remover…', 'crumbwright-core' ); ?>"></textarea>
				</p>
			</fieldset>
			<?php wp_nonce_field( 'crumbwright_booking', 'crumbwright_booking_nonce' ); ?>
			<input type="hidden" name="crumbwright_booking_submit" value="1">
			<div class="cw-hp" aria-hidden="true"><label>Website <input type="text" name="cw_website" tabindex="-1" autocomplete="off"></label></div>
			<button type="submit" class="cw-btn"><?php esc_html_e( 'Request booking', 'crumbwright-core' ); ?></button>
			<p class="cw-small"><?php esc_html_e( 'Paid classes are invoiced after we confirm your seat. Free cancellation up to 48 hours before.', 'crumbwright-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'crumbwright_booking', 'crumbwright_core_booking_shortcode' );

/**
 * Redirect back to the form with a state flag.
 *
 * @param string $state   State key.
 * @param string $service Service to keep selected.
 */
function crumbwright_core_booking_redirect( $state, $service = '' ) {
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
	wp_safe_redirect( $url . '#cw-booking' );
	exit;
}

/**
 * Handle form posts.
 */
function crumbwright_core_handle_booking() {
	if ( empty( $_POST['crumbwright_booking_submit'] ) ) {
		return;
	}
	if ( ! isset( $_POST['crumbwright_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['crumbwright_booking_nonce'] ) ), 'crumbwright_booking' ) ) {
		crumbwright_core_booking_redirect( 'expired' );
	}
	if ( ! empty( $_POST['cw_website'] ) ) { // Honeypot: pretend success.
		crumbwright_core_booking_redirect( 'success' );
	}
	$services = crumbwright_core_booking_services();
	$service  = isset( $_POST['cw_service'] ) ? sanitize_key( wp_unslash( $_POST['cw_service'] ) ) : '';
	$date     = isset( $_POST['cw_date'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_date'] ) ) : '';
	$time     = isset( $_POST['cw_time'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_time'] ) ) : '';
	$name     = isset( $_POST['cw_name'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_name'] ) ) : '';
	$email    = isset( $_POST['cw_email'] ) ? sanitize_email( wp_unslash( $_POST['cw_email'] ) ) : '';
	$phone    = isset( $_POST['cw_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['cw_phone'] ) ) : '';
	$notes    = isset( $_POST['cw_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cw_notes'] ) ) : '';
	$guests   = isset( $_POST['cw_guests'] ) ? max( 1, min( 4, absint( $_POST['cw_guests'] ) ) ) : 1;

	$date_ok = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date > wp_date( 'Y-m-d' );
	if ( ! isset( $services[ $service ] ) || ! $date_ok || ! $time || ! $name || ! is_email( $email ) ) {
		crumbwright_core_booking_redirect( 'invalid', $service );
	}
	if ( ! in_array( $time, crumbwright_core_booking_slots( $service ), true ) ) {
		crumbwright_core_booking_redirect( 'slot', $service );
	}
	$capacity = max( 1, (int) $services[ $service ][4] );
	if ( 1 === $capacity ) {
		$guests = 1;
	}
	if ( crumbwright_core_seats_taken( $service, $date, $time ) + $guests > $capacity ) {
		crumbwright_core_booking_redirect( 'full', $service );
	}

	$svc_label = $services[ $service ][0];
	$id        = wp_insert_post(
		array(
			'post_type'   => 'cw_booking',
			'post_status' => 'publish',
			/* translators: 1: service, 2: date, 3: time, 4: name */
			'post_title'  => sprintf( __( '%1$s — %2$s %3$s — %4$s', 'crumbwright-core' ), $svc_label, $date, $time, $name ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		crumbwright_core_booking_redirect( 'invalid', $service );
	}
	$meta = array(
		'_cw_service' => $service,
		'_cw_date'    => $date,
		'_cw_time'    => $time,
		'_cw_name'    => $name,
		'_cw_email'   => $email,
		'_cw_phone'   => $phone,
		'_cw_notes'   => $notes,
		'_cw_guests'  => $guests,
		'_cw_status'  => 'pending',
	);
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	$when = date_i18n( get_option( 'date_format' ), strtotime( $date ) ) . ' · ' . $time;
	$body = '<p>' . esc_html( sprintf( /* translators: %s: name */ __( 'Hi %s,', 'crumbwright-core' ), $name ) ) . '</p>'
		. '<p>' . esc_html__( 'Thanks for booking with Crumbwright. Here’s what we have:', 'crumbwright-core' ) . '</p>'
		. '<p><strong>' . esc_html( $svc_label ) . '</strong><br>' . esc_html( $when ) . '<br>'
		/* translators: %d: guests */
		. esc_html( sprintf( _n( '%d guest', '%d guests', $guests, 'crumbwright-core' ), $guests ) ) . '</p>'
		. '<p>' . esc_html__( 'This is a request — we’ll confirm by email within one business day. Need to change it? Just reply.', 'crumbwright-core' ) . '</p>';
	crumbwright_core_send_mail( $email, __( 'We’ve got your Crumbwright booking request', 'crumbwright-core' ), __( 'Booking request received', 'crumbwright-core' ), $body );

	$admin_body = '<p><strong>' . esc_html( $svc_label ) . '</strong> — ' . esc_html( $when ) . '</p>'
		. '<p>' . esc_html( $name ) . ' · ' . esc_html( $email ) . ( $phone ? ' · ' . esc_html( $phone ) : '' ) . '<br>'
		/* translators: %d: guests */
		. esc_html( sprintf( _n( '%d guest', '%d guests', $guests, 'crumbwright-core' ), $guests ) ) . '</p>'
		. ( $notes ? '<p>' . nl2br( esc_html( $notes ) ) . '</p>' : '' )
		. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Review booking', 'crumbwright-core' ) . '</a></p>';
	crumbwright_core_send_mail( get_option( 'admin_email' ), __( 'New booking request', 'crumbwright-core' ), __( 'New booking request', 'crumbwright-core' ), $admin_body );

	crumbwright_core_booking_redirect( 'success' );
}
add_action( 'template_redirect', 'crumbwright_core_handle_booking', 5 );

/**
 * Admin columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function crumbwright_core_booking_columns( $columns ) {
	return array(
		'cb'         => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'      => __( 'Booking', 'crumbwright-core' ),
		'cw_when'    => __( 'When', 'crumbwright-core' ),
		'cw_guests'  => __( 'Guests', 'crumbwright-core' ),
		'cw_contact' => __( 'Contact', 'crumbwright-core' ),
		'cw_status'  => __( 'Status', 'crumbwright-core' ),
	);
}
add_filter( 'manage_cw_booking_posts_columns', 'crumbwright_core_booking_columns' );

/**
 * Admin column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Booking id.
 */
function crumbwright_core_booking_column_value( $column, $post_id ) {
	$statuses = crumbwright_core_booking_statuses();
	switch ( $column ) {
		case 'cw_when':
			echo esc_html( get_post_meta( $post_id, '_cw_date', true ) . ' ' . get_post_meta( $post_id, '_cw_time', true ) );
			break;
		case 'cw_guests':
			echo esc_html( max( 1, (int) get_post_meta( $post_id, '_cw_guests', true ) ) );
			break;
		case 'cw_contact':
			$email = get_post_meta( $post_id, '_cw_email', true );
			echo esc_html( get_post_meta( $post_id, '_cw_name', true ) ) . '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			break;
		case 'cw_status':
			$status = get_post_meta( $post_id, '_cw_status', true );
			echo '<mark class="cw-bstatus cw-bstatus--' . esc_attr( $status ) . '">' . esc_html( isset( $statuses[ $status ] ) ? $statuses[ $status ] : $status ) . '</mark>';
			break;
	}
}
add_action( 'manage_cw_booking_posts_custom_column', 'crumbwright_core_booking_column_value', 10, 2 );

/**
 * Sort bookings by date by default in admin.
 *
 * @param WP_Query $q Query.
 */
function crumbwright_core_booking_admin_order( $q ) {
	if ( is_admin() && $q->is_main_query() && 'cw_booking' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_cw_date' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'crumbwright_core_booking_admin_order' );

/**
 * Booking details meta box.
 */
function crumbwright_core_booking_meta_box() {
	add_meta_box( 'cw-booking-details', __( 'Booking details', 'crumbwright-core' ), 'crumbwright_core_booking_meta_box_html', 'cw_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'crumbwright_core_booking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Booking.
 */
function crumbwright_core_booking_meta_box_html( $post ) {
	wp_nonce_field( 'crumbwright_booking_admin', 'crumbwright_booking_admin_nonce' );
	$services = crumbwright_core_booking_services();
	$service  = get_post_meta( $post->ID, '_cw_service', true );
	$status   = get_post_meta( $post->ID, '_cw_status', true );
	$fields   = array(
		'_cw_date'  => array( __( 'Date', 'crumbwright-core' ), 'date' ),
		'_cw_time'  => array( __( 'Time', 'crumbwright-core' ), 'text' ),
		'_cw_name'  => array( __( 'Name', 'crumbwright-core' ), 'text' ),
		'_cw_email' => array( __( 'Email', 'crumbwright-core' ), 'email' ),
		'_cw_phone' => array( __( 'Phone', 'crumbwright-core' ), 'text' ),
	);
	echo '<table class="form-table"><tbody>';
	echo '<tr><th><label for="cw_service">' . esc_html__( 'Service', 'crumbwright-core' ) . '</label></th><td><select id="cw_service" name="_cw_service">';
	foreach ( $services as $slug => $svc ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $service, $slug, false ) . '>' . esc_html( $svc[0] ) . '</option>';
	}
	echo '</select></td></tr>';
	foreach ( $fields as $key => $f ) {
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td><input class="regular-text" type="' . esc_attr( $f[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( get_post_meta( $post->ID, $key, true ) ) . '"></td></tr>';
	}
	echo '<tr><th><label for="_cw_guests">' . esc_html__( 'Guests', 'crumbwright-core' ) . '</label></th><td><input type="number" min="1" max="20" id="_cw_guests" name="_cw_guests" value="' . esc_attr( max( 1, (int) get_post_meta( $post->ID, '_cw_guests', true ) ) ) . '"></td></tr>';
	echo '<tr><th>' . esc_html__( 'Notes', 'crumbwright-core' ) . '</th><td>' . nl2br( esc_html( get_post_meta( $post->ID, '_cw_notes', true ) ) ) . '</td></tr>';
	echo '<tr><th><label for="_cw_status">' . esc_html__( 'Status', 'crumbwright-core' ) . '</label></th><td><select id="_cw_status" name="_cw_status">';
	foreach ( crumbwright_core_booking_statuses() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $status, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer.', 'crumbwright-core' ) . '</p></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save the meta box; email on Confirmed/Cancelled.
 *
 * @param int $post_id Booking id.
 */
function crumbwright_core_save_booking( $post_id ) {
	if ( ! isset( $_POST['crumbwright_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['crumbwright_booking_admin_nonce'] ) ), 'crumbwright_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$old_status = get_post_meta( $post_id, '_cw_status', true );
	$services   = crumbwright_core_booking_services();
	if ( isset( $_POST['_cw_service'] ) && isset( $services[ sanitize_key( wp_unslash( $_POST['_cw_service'] ) ) ] ) ) {
		update_post_meta( $post_id, '_cw_service', sanitize_key( wp_unslash( $_POST['_cw_service'] ) ) );
	}
	foreach ( array( '_cw_date', '_cw_time', '_cw_name', '_cw_phone' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_cw_email'] ) ) {
		update_post_meta( $post_id, '_cw_email', sanitize_email( wp_unslash( $_POST['_cw_email'] ) ) );
	}
	if ( isset( $_POST['_cw_guests'] ) ) {
		update_post_meta( $post_id, '_cw_guests', max( 1, absint( $_POST['_cw_guests'] ) ) );
	}
	$status = isset( $_POST['_cw_status'] ) ? sanitize_key( wp_unslash( $_POST['_cw_status'] ) ) : $old_status;
	if ( ! array_key_exists( $status, crumbwright_core_booking_statuses() ) ) {
		return;
	}
	update_post_meta( $post_id, '_cw_status', $status );

	if ( $status === $old_status || ! in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		return;
	}
	$email   = get_post_meta( $post_id, '_cw_email', true );
	$service = get_post_meta( $post_id, '_cw_service', true );
	$label   = isset( $services[ $service ] ) ? $services[ $service ][0] : __( 'your session', 'crumbwright-core' );
	$when    = get_post_meta( $post_id, '_cw_date', true ) . ' · ' . get_post_meta( $post_id, '_cw_time', true );
	if ( ! is_email( $email ) ) {
		return;
	}
	if ( 'confirmed' === $status ) {
		$body = '<p>' . esc_html__( 'You’re booked in! See you at the bench.', 'crumbwright-core' ) . '</p><p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p>'
			. '<p>' . esc_html__( 'For hands-on classes: bring an apron and a container to take your bakes home. Everything else is on us.', 'crumbwright-core' ) . '</p>';
		crumbwright_core_send_mail( $email, __( 'Your Crumbwright booking is confirmed', 'crumbwright-core' ), __( 'Booking confirmed', 'crumbwright-core' ), $body );
	} else {
		$body = '<p>' . esc_html__( 'Your booking has been cancelled:', 'crumbwright-core' ) . '</p><p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p>'
			. '<p><a href="' . esc_url( crumbwright_core_page_url( 'booking' ) ) . '">' . esc_html__( 'Choose a new time', 'crumbwright-core' ) . '</a></p>';
		crumbwright_core_send_mail( $email, __( 'Your Crumbwright booking was cancelled', 'crumbwright-core' ), __( 'Booking cancelled', 'crumbwright-core' ), $body );
	}
}
add_action( 'save_post_cw_booking', 'crumbwright_core_save_booking' );

/**
 * Admin status colours.
 */
function crumbwright_core_booking_admin_css() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'cw_booking' !== $screen->post_type ) {
		return;
	}
	echo '<style>.cw-bstatus{padding:3px 8px;border-radius:99px;background:#f1e7d6;color:#3b241a}.cw-bstatus--confirmed{background:#e3ecd4;color:#2f4a1d}.cw-bstatus--cancelled{background:#f6dbe1;color:#8a1f3a}.cw-bstatus--completed{background:#e5e5e5;color:#333}</style>';
}
add_action( 'admin_head', 'crumbwright_core_booking_admin_css' );
