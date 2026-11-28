<?php
/**
 * Eco Swap Sessions: free 15-minute one-to-one consults.
 * One booking per slot (guarded with a MySQL named lock), slots via REST, emails with a signed cancel link.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_booking_formats() {
	return array(
		'video'  => __( 'Video call', 'moss-mutt-core' ),
		'phone'  => __( 'Phone call', 'moss-mutt-core' ),
		'studio' => __( 'In our Portland studio', 'moss-mutt-core' ),
	);
}

function mmc_booking_focuses() {
	return array(
		'walks'   => __( 'Walk & travel gear', 'moss-mutt-core' ),
		'play'    => __( 'Toys & enrichment', 'moss-mutt-core' ),
		'home'    => __( 'Beds & home', 'moss-mutt-core' ),
		'feeding' => __( 'Feeding & treats', 'moss-mutt-core' ),
		'unsure'  => __( 'Not sure yet — help me start', 'moss-mutt-core' ),
	);
}

function mmc_booking_statuses() {
	return array(
		'confirmed' => __( 'Confirmed', 'moss-mutt-core' ),
		'completed' => __( 'Completed', 'moss-mutt-core' ),
		'cancelled' => __( 'Cancelled', 'moss-mutt-core' ),
		'no-show'   => __( 'No-show', 'moss-mutt-core' ),
	);
}

/** Bookable dates (Y-m-d), starting tomorrow, on configured weekdays. */
function mmc_booking_dates() {
	$days  = array_map( 'intval', (array) mmc_setting( 'session_days' ) );
	$out   = array();
	$tz    = wp_timezone();
	$start = new DateTimeImmutable( 'tomorrow', $tz );
	for ( $i = 0; $i < (int) mmc_setting( 'horizon_days' ); $i++ ) {
		$d = $start->modify( "+$i day" );
		if ( in_array( (int) $d->format( 'N' ), $days, true ) ) $out[] = $d->format( 'Y-m-d' );
	}
	return $out;
}

function mmc_taken_slots( $date ) {
	global $wpdb;
	$t = mmc_table( 'bookings' );
	return $wpdb->get_col( $wpdb->prepare( "SELECT session_time FROM $t WHERE session_date = %s AND status <> 'cancelled'", $date ) );
}

function mmc_slots_for( $date ) {
	if ( ! in_array( $date, mmc_booking_dates(), true ) ) return array();
	$taken = mmc_taken_slots( $date );
	$out   = array();
	foreach ( (array) mmc_setting( 'slots' ) as $time ) {
		$out[] = array(
			'time'      => $time,
			'label'     => wp_date( 'g:i a', strtotime( '2000-01-01 ' . $time ), new DateTimeZone( 'UTC' ) ),
			'available' => ! in_array( $time, $taken, true ),
		);
	}
	return $out;
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'moss-mutt/v1', '/slots', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array( 'date' => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ) ),
		'callback'            => function ( WP_REST_Request $r ) {
			$date = $r->get_param( 'date' );
			return rest_ensure_response( array( 'date' => $date, 'slots' => mmc_slots_for( $date ) ) );
		},
	) );
} );

add_shortcode( 'moss_swap_booking', 'mmc_booking_shortcode' );
function mmc_booking_shortcode() {
	$u     = wp_get_current_user();
	$dates = mmc_booking_dates();
	ob_start();
	?>
	<form class="mm-form mm-card mm-booking" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="book-form" data-mm-booking>
		<?php echo mmc_notice_html( 'booking' ); // phpcs:ignore ?>
		<fieldset>
			<legend><?php esc_html_e( '1. Pick a time', 'moss-mutt-core' ); ?></legend>
			<div class="mm-grid-2">
				<p><label for="mm-b-date"><?php esc_html_e( 'Day', 'moss-mutt-core' ); ?></label>
					<select id="mm-b-date" name="session_date" required>
						<option value=""><?php esc_html_e( 'Choose a day', 'moss-mutt-core' ); ?></option>
						<?php foreach ( $dates as $d ) echo '<option value="' . esc_attr( $d ) . '">' . esc_html( wp_date( 'l, M j', strtotime( $d . ' 12:00' ), new DateTimeZone( 'UTC' ) ) ) . '</option>'; ?>
					</select></p>
				<p><label for="mm-b-time"><?php esc_html_e( 'Time (Pacific)', 'moss-mutt-core' ); ?></label>
					<select id="mm-b-time" name="session_time" required>
						<option value=""><?php esc_html_e( 'Choose a day first', 'moss-mutt-core' ); ?></option>
						<?php foreach ( (array) mmc_setting( 'slots' ) as $t ) echo '<option value="' . esc_attr( $t ) . '" data-static>' . esc_html( wp_date( 'g:i a', strtotime( '2000-01-01 ' . $t ), new DateTimeZone( 'UTC' ) ) ) . '</option>'; ?>
					</select></p>
			</div>
			<div class="mm-formats" role="radiogroup" aria-label="<?php esc_attr_e( 'Session format', 'moss-mutt-core' ); ?>">
				<?php $first = true; foreach ( mmc_booking_formats() as $k => $label ) : ?>
					<label class="mm-chip"><input type="radio" name="format" value="<?php echo esc_attr( $k ); ?>" <?php checked( $first ); ?>> <span><?php echo esc_html( $label ); ?></span></label>
				<?php $first = false; endforeach; ?>
			</div>
		</fieldset>
		<fieldset>
			<legend><?php esc_html_e( '2. Tell us about your pack', 'moss-mutt-core' ); ?></legend>
			<div class="mm-grid-2">
				<p><label for="mm-b-name"><?php esc_html_e( 'Your name', 'moss-mutt-core' ); ?></label><input id="mm-b-name" name="name" required autocomplete="name" value="<?php echo esc_attr( $u->exists() ? $u->display_name : '' ); ?>"></p>
				<p><label for="mm-b-email"><?php esc_html_e( 'Email', 'moss-mutt-core' ); ?></label><input id="mm-b-email" type="email" name="email" required autocomplete="email" value="<?php echo esc_attr( $u->exists() ? $u->user_email : '' ); ?>"></p>
				<p><label for="mm-b-pet"><?php esc_html_e( 'Pet’s name', 'moss-mutt-core' ); ?></label><input id="mm-b-pet" name="pet_name" maxlength="80"></p>
				<p><label for="mm-b-type"><?php esc_html_e( 'Pet type', 'moss-mutt-core' ); ?></label><select id="mm-b-type" name="pet_type"><option value="dog"><?php esc_html_e( 'Dog', 'moss-mutt-core' ); ?></option><option value="cat"><?php esc_html_e( 'Cat', 'moss-mutt-core' ); ?></option><option value="both"><?php esc_html_e( 'Dogs & cats', 'moss-mutt-core' ); ?></option><option value="other"><?php esc_html_e( 'Other', 'moss-mutt-core' ); ?></option></select></p>
				<p><label for="mm-b-focus"><?php esc_html_e( 'What would you like to swap?', 'moss-mutt-core' ); ?></label><select id="mm-b-focus" name="focus"><?php foreach ( mmc_booking_focuses() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; ?></select></p>
				<p><label for="mm-b-phone"><?php esc_html_e( 'Phone (for phone calls)', 'moss-mutt-core' ); ?></label><input id="mm-b-phone" name="phone" type="tel" autocomplete="tel"></p>
			</div>
			<p><label for="mm-b-notes"><?php esc_html_e( 'Anything we should know? (optional)', 'moss-mutt-core' ); ?></label><textarea id="mm-b-notes" name="notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. a strong chewer, a senior cat who loves warm spots…', 'moss-mutt-core' ); ?>"></textarea></p>
		</fieldset>
		<input type="hidden" name="action" value="mmc_book">
		<input type="hidden" name="_mmnonce" value="<?php echo esc_attr( wp_create_nonce( 'mmc_book' ) ); ?>">
		<?php echo mmc_honeypot(); // phpcs:ignore ?>
		<button class="btn btn--ink" type="submit"><?php esc_html_e( 'Book my free session →', 'moss-mutt-core' ); ?></button>
		<p class="mm-small"><?php esc_html_e( 'Free, 15 minutes, no obligation. You’ll get a confirmation email with a link to cancel or reschedule.', 'moss-mutt-core' ); ?></p>
	</form>
	<?php
	return ob_get_clean();
}

function mmc_handle_booking() {
	global $wpdb;
	if ( ! mmc_form_ok( 'mmc_book' ) ) mmc_respond( 'booking', 'invalid', '', 'book-form' );
	$name  = mmc_post( 'name' );
	$email = mmc_post( 'email', 'email' );
	$date  = mmc_post( 'session_date' );
	$time  = mmc_post( 'session_time' );
	if ( ! $name || ! is_email( $email ) || ! in_array( $date, mmc_booking_dates(), true ) || ! in_array( $time, (array) mmc_setting( 'slots' ), true ) ) {
		mmc_respond( 'booking', 'invalid', '', 'book-form' );
	}
	if ( mmc_rate_limited( 'book', 4, 900 ) ) mmc_respond( 'booking', 'limited', '', 'book-form' );

	$formats  = mmc_booking_formats();
	$focuses  = mmc_booking_focuses();
	$format   = mmc_post( 'format', 'key' );
	$focus    = mmc_post( 'focus', 'key' );
	$pet_type = mmc_post( 'pet_type', 'key' );

	$lock = 'mmc_slot_' . $date . '_' . $time;
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );
	if ( in_array( $time, mmc_taken_slots( $date ), true ) ) {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		mmc_respond( 'booking', 'taken', '', 'book-form' );
	}
	$ref = 'MM-' . strtoupper( wp_generate_password( 6, false, false ) );
	$wpdb->insert( mmc_table( 'bookings' ), array(
		'ref'          => $ref,
		'user_id'      => get_current_user_id(),
		'name'         => $name,
		'email'        => $email,
		'phone'        => mmc_post( 'phone' ),
		'pet_name'     => mmc_post( 'pet_name' ),
		'pet_type'     => in_array( $pet_type, array( 'dog', 'cat', 'both', 'other' ), true ) ? $pet_type : 'dog',
		'focus'        => isset( $focuses[ $focus ] ) ? $focus : 'unsure',
		'format'       => isset( $formats[ $format ] ) ? $format : 'video',
		'session_date' => $date,
		'session_time' => $time,
		'notes'        => mmc_post( 'notes', 'textarea' ),
		'status'       => 'confirmed',
		'created_at'   => current_time( 'mysql', true ),
	) );
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );

	mmc_booking_emails( $ref );
	mmc_respond( 'booking', 'booked', $ref, 'book-form' );
}
add_action( 'admin_post_mmc_book', 'mmc_handle_booking' );
add_action( 'admin_post_nopriv_mmc_book', 'mmc_handle_booking' );

function mmc_get_booking( $ref ) {
	global $wpdb;
	$t = mmc_table( 'bookings' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE ref = %s", $ref ) );
}

function mmc_booking_cancel_url( $ref ) {
	return add_query_arg( array( 'mm_cancel' => $ref, 't' => mmc_token( 'cancel|' . $ref ) ), home_url( '/' ) );
}

function mmc_booking_emails( $ref ) {
	$b = mmc_get_booking( $ref );
	if ( ! $b ) return;
	$formats = mmc_booking_formats();
	$when    = mmc_format_slot( $b->session_date, $b->session_time );
	$details = '<table cellpadding="6" style="border-collapse:collapse">'
		. '<tr><td><strong>' . esc_html__( 'Reference', 'moss-mutt-core' ) . '</strong></td><td>' . esc_html( $b->ref ) . '</td></tr>'
		. '<tr><td><strong>' . esc_html__( 'When', 'moss-mutt-core' ) . '</strong></td><td>' . esc_html( $when ) . ' (Pacific)</td></tr>'
		. '<tr><td><strong>' . esc_html__( 'Format', 'moss-mutt-core' ) . '</strong></td><td>' . esc_html( $formats[ $b->format ] ?? $b->format ) . '</td></tr>'
		. ( $b->pet_name ? '<tr><td><strong>' . esc_html__( 'Pet', 'moss-mutt-core' ) . '</strong></td><td>' . esc_html( $b->pet_name ) . '</td></tr>' : '' )
		. '</table>';
	$customer = '<p>' . esc_html( sprintf( __( 'Hi %s, your free Eco Swap Session is booked. We’ll come prepared with a few longer-lasting swaps that suit your pet, routine and budget.', 'moss-mutt-core' ), $b->name ) ) . '</p>' . $details
		. '<p>' . ( 'video' === $b->format ? esc_html__( 'We’ll email a video link an hour before.', 'moss-mutt-core' ) : ( 'phone' === $b->format ? esc_html__( 'We’ll call the number you gave us.', 'moss-mutt-core' ) : esc_html__( 'Find us at 2140 SE Division St, Portland — dogs welcome!', 'moss-mutt-core' ) ) ) . '</p>'
		. '<p><a href="' . esc_url( mmc_booking_cancel_url( $b->ref ) ) . '">' . esc_html__( 'Can’t make it? Cancel this session', 'moss-mutt-core' ) . '</a></p>';
	mmc_mail( $b->email, sprintf( __( 'Your Eco Swap Session — %s', 'moss-mutt-core' ), $when ), __( 'You’re booked in', 'moss-mutt-core' ), $customer );
	$admin = '<p>' . esc_html( $b->name ) . ' &lt;' . esc_html( $b->email ) . '&gt; ' . esc_html( $b->phone ) . '</p>' . $details . ( $b->notes ? '<p>' . nl2br( esc_html( $b->notes ) ) . '</p>' : '' )
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=mmc-bookings' ) ) . '">' . esc_html__( 'View bookings', 'moss-mutt-core' ) . '</a></p>';
	mmc_mail( mmc_notify_email(), sprintf( __( 'New Eco Swap Session %1$s — %2$s', 'moss-mutt-core' ), $b->ref, $when ), __( 'New booking', 'moss-mutt-core' ), $admin );
}

function mmc_cancel_booking( $ref ) {
	global $wpdb;
	return (bool) $wpdb->update( mmc_table( 'bookings' ), array( 'status' => 'cancelled' ), array( 'ref' => $ref, 'status' => 'confirmed' ) );
}

// Signed cancel link from the confirmation email.
add_action( 'template_redirect', function () {
	if ( empty( $_GET['mm_cancel'] ) || empty( $_GET['t'] ) ) return;
	$ref = sanitize_text_field( wp_unslash( $_GET['mm_cancel'] ) );
	if ( ! mmc_token_ok( 'cancel|' . $ref, sanitize_text_field( wp_unslash( $_GET['t'] ) ) ) ) return;
	mmc_cancel_booking( $ref );
	$page = get_page_by_path( 'eco-swap-session' );
	wp_safe_redirect( add_query_arg( array( 'mm_form' => 'booking', 'mm_notice' => 'cancelled', 'mm_arg' => $ref ), $page ? get_permalink( $page ) : home_url( '/' ) ) . '#book-form' );
	exit;
} );

// Cancel from My Account.
add_action( 'admin_post_mmc_cancel_booking', function () {
	$ref = mmc_post( 'ref' );
	if ( ! wp_verify_nonce( mmc_post( '_mmnonce' ), 'mmc_cancel_' . $ref ) ) wp_die( esc_html__( 'Link expired.', 'moss-mutt-core' ) );
	$b = mmc_get_booking( $ref );
	$u = wp_get_current_user();
	if ( $b && ( (int) $b->user_id === $u->ID || strtolower( $b->email ) === strtolower( $u->user_email ) ) ) mmc_cancel_booking( $ref );
	mmc_respond( 'booking', 'cancelled', $ref );
} );
