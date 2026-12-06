<?php
/**
 * Bookings: [weftmark_booking].
 * Studio fittings, video styling, saree draping, alterations, meet-the-maker workshops
 * and the free Home Try-On box (up to 4 pieces delivered for 5 days).
 * Sessions have seat capacity; Try-On boxes are limited per delivery window.
 * Bookings are a private post type managed under "Bookings" in wp-admin.
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookable services (filterable).
 *
 * @return array slug => array( label, description, price label, minutes, capacity )
 */
function weftmark_core_booking_services() {
	return apply_filters(
		'weftmark_booking_services',
		array(
			'home-tryon'    => array( __( 'Home Try-On box', 'weftmark-core' ), __( 'Up to 4 pieces delivered to your door. Keep them 5 days, buy what you love, we collect the rest.', 'weftmark-core' ), __( 'Free', 'weftmark-core' ), 0, 12 ),
			'studio-fit'    => array( __( 'Studio fitting & styling', 'weftmark-core' ), __( '45 min at the Weftmark studio with a stylist and our tailor. Bring a friend.', 'weftmark-core' ), __( 'Free', 'weftmark-core' ), 45, 2 ),
			'video-styling' => array( __( 'Video styling call', 'weftmark-core' ), __( '30 min one-to-one: sizes, fabrics and what to wear it with.', 'weftmark-core' ), __( 'Free', 'weftmark-core' ), 30, 1 ),
			'saree-drape'   => array( __( 'Saree draping session', 'weftmark-core' ), __( '60 min — learn three regional drapes. Fee redeemable against any saree.', 'weftmark-core' ), '₹499', 60, 4 ),
			'alterations'   => array( __( 'Alterations drop-in', 'weftmark-core' ), __( 'Hems, sleeves and blouse fitting by our studio tailor, from ₹249.', 'weftmark-core' ), __( 'From ₹249', 'weftmark-core' ), 20, 6 ),
			'maker-session' => array( __( 'Meet-the-maker workshop', 'weftmark-core' ), __( '2.5 hr — print your own stole with a visiting Ajrakh or Dabu master printer. Materials included.', 'weftmark-core' ), '₹1,800', 150, 12 ),
		)
	);
}

/**
 * Time slots for a service (filterable).
 *
 * @param string $service Service slug.
 * @return string[]
 */
function weftmark_core_booking_slots( $service = '' ) {
	$map   = array(
		'home-tryon'    => array( '09:00–13:00', '14:00–19:00' ),
		'studio-fit'    => array( '11:00', '12:00', '14:00', '15:00', '16:00', '17:00', '18:00' ),
		'video-styling' => array( '10:00', '11:00', '12:00', '16:00', '19:00', '20:00' ),
		'saree-drape'   => array( '11:30', '17:30' ),
		'alterations'   => array( '11:00', '12:00', '13:00', '15:00', '16:00', '17:00' ),
		'maker-session' => array( '10:30' ),
	);
	$slots = isset( $map[ $service ] ) ? $map[ $service ] : array( '11:00', '12:00', '14:00', '15:00', '16:00' );
	return (array) apply_filters( 'weftmark_booking_slots', $slots, $service );
}

/**
 * All distinct slots (for the no-JS time select).
 *
 * @return string[]
 */
function weftmark_core_all_slots() {
	$all = array();
	foreach ( array_keys( weftmark_core_booking_services() ) as $slug ) {
		$all = array_merge( $all, weftmark_core_booking_slots( $slug ) );
	}
	$all = array_unique( $all );
	sort( $all );
	return $all;
}

/**
 * Cities served by the Home Try-On box (filterable).
 *
 * @return string[]
 */
function weftmark_core_tryon_cities() {
	return (array) apply_filters( 'weftmark_tryon_cities', array( 'Bengaluru', 'Mumbai', 'Delhi NCR', 'Pune', 'Hyderabad', 'Chennai', 'Kolkata', 'Ahmedabad', 'Jaipur' ) );
}

/**
 * Maximum pieces in a Try-On box.
 *
 * @return int
 */
function weftmark_core_tryon_max() {
	return (int) apply_filters( 'weftmark_tryon_max', 4 );
}

/**
 * Booking statuses.
 *
 * @return array
 */
function weftmark_core_booking_statuses() {
	return array(
		'pending'   => __( 'Pending', 'weftmark-core' ),
		'confirmed' => __( 'Confirmed', 'weftmark-core' ),
		'completed' => __( 'Completed', 'weftmark-core' ),
		'cancelled' => __( 'Cancelled', 'weftmark-core' ),
	);
}

/**
 * Register the booking post type.
 */
function weftmark_core_register_booking_type() {
	register_post_type(
		'wm_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings', 'weftmark-core' ),
				'singular_name' => __( 'Booking', 'weftmark-core' ),
				'edit_item'     => __( 'Edit booking', 'weftmark-core' ),
				'all_items'     => __( 'All bookings', 'weftmark-core' ),
				'add_new_item'  => __( 'Add booking', 'weftmark-core' ),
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
add_action( 'init', 'weftmark_core_register_booking_type' );

/**
 * Seats (or Try-On boxes) already taken for a service/date/slot. Cancelled bookings don't count.
 *
 * @param string $service Service.
 * @param string $date    Y-m-d.
 * @param string $time    Slot.
 * @param int    $exclude Booking id to ignore.
 * @return int
 */
function weftmark_core_seats_taken( $service, $date, $time, $exclude = 0 ) {
	$ids = get_posts(
		array(
			'post_type'      => 'wm_booking',
			'post_status'    => 'any',
			'posts_per_page' => 200,
			'fields'         => 'ids',
			'post__not_in'   => $exclude ? array( $exclude ) : array(),
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_wm_service',
					'value' => $service,
				),
				array(
					'key'   => '_wm_date',
					'value' => $date,
				),
				array(
					'key'   => '_wm_time',
					'value' => $time,
				),
				array(
					'key'     => '_wm_status',
					'value'   => 'cancelled',
					'compare' => '!=',
				),
			),
		)
	);
	$taken = 0;
	foreach ( $ids as $id ) {
		$taken += max( 1, (int) get_post_meta( $id, '_wm_guests', true ) );
	}
	return $taken;
}

/**
 * Parse a list of product ids for the Try-On box, keeping only eligible, visible pieces.
 *
 * @param string|array $raw Comma list or array of ids.
 * @return WC_Product[]
 */
function weftmark_core_tryon_products( $raw ) {
	$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
	$out = array();
	foreach ( array_unique( array_filter( array_map( 'absint', $raw ) ) ) as $id ) {
		$p = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
		if ( $p && 'publish' === $p->get_status() && $p->is_visible() && weftmark_core_is_tryon( $p ) && $p->is_in_stock() ) {
			$out[] = $p;
		}
		if ( count( $out ) >= weftmark_core_tryon_max() ) {
			break;
		}
	}
	return $out;
}

/**
 * Shortcode output.
 *
 * @return string
 */
function weftmark_core_booking_shortcode() {
	// phpcs:disable WordPress.Security.NonceVerification
	$state   = isset( $_GET['booking'] ) ? sanitize_key( wp_unslash( $_GET['booking'] ) ) : '';
	$service = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : '';
	$tryon   = isset( $_GET['tryon'] ) ? weftmark_core_tryon_products( sanitize_text_field( wp_unslash( $_GET['tryon'] ) ) ) : array();
	// phpcs:enable
	if ( ! $service ) {
		$service = $tryon ? 'home-tryon' : 'studio-fit';
	}
	$messages = array(
		'success' => __( 'Thank you — your request is in. We’ve emailed a summary and will confirm within one working day.', 'weftmark-core' ),
		'full'    => __( 'Sorry, that slot is fully booked. Please choose another time or date.', 'weftmark-core' ),
		'slot'    => __( 'That time isn’t offered for the service you chose. Please pick one of the listed times.', 'weftmark-core' ),
		'invalid' => __( 'Please check the form — a service, a future date, a time, your name and a valid email are required.', 'weftmark-core' ),
		'tryon'   => __( 'For a Try-On box please add 1–4 eligible pieces, your city, address and phone number.', 'weftmark-core' ),
		'expired' => __( 'Your session expired. Please submit the form again.', 'weftmark-core' ),
	);
	$services = weftmark_core_booking_services();
	if ( ! isset( $services[ $service ] ) ) {
		$service = (string) key( $services );
	}
	$today = wp_date( 'Y-m-d', time() + DAY_IN_SECONDS );
	$max   = wp_date( 'Y-m-d', time() + 60 * DAY_IN_SECONDS );
	$slots = array();
	foreach ( array_keys( $services ) as $slug ) {
		$slots[ $slug ] = weftmark_core_booking_slots( $slug );
	}
	$user = wp_get_current_user();

	ob_start();
	?>
	<div class="wm-booking" id="wm-booking">
		<?php if ( isset( $messages[ $state ] ) ) : ?>
			<p class="wm-notice<?php echo 'success' === $state ? ' wm-notice--ok' : ' wm-notice--error'; ?>" role="<?php echo 'success' === $state ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $state ] ); ?></p>
		<?php endif; ?>
		<form method="post" action="" class="wm-booking__form" data-slots="<?php echo esc_attr( wp_json_encode( $slots ) ); ?>">
			<fieldset class="wm-booking__services">
				<legend><?php esc_html_e( '1. What would you like?', 'weftmark-core' ); ?></legend>
				<?php foreach ( $services as $slug => $svc ) : ?>
					<label class="wm-service">
						<input type="radio" name="wm_service" value="<?php echo esc_attr( $slug ); ?>" data-capacity="<?php echo esc_attr( (int) $svc[4] ); ?>" <?php checked( $service, $slug ); ?> required>
						<span class="wm-service__price"><?php echo esc_html( $svc[2] ); ?></span>
						<strong><?php echo esc_html( $svc[0] ); ?></strong>
						<span><?php echo esc_html( $svc[1] ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>

			<fieldset class="wm-tryon-fields" data-wm-for="home-tryon">
				<legend><?php esc_html_e( 'Your Try-On box', 'weftmark-core' ); ?></legend>
				<div class="wm-tryon-picks" data-wm-tryon-picks>
					<?php if ( $tryon ) : ?>
						<ul class="wm-mini-cards">
							<?php foreach ( $tryon as $p ) : ?>
								<li>
									<input type="hidden" name="wm_items[]" value="<?php echo esc_attr( $p->get_id() ); ?>">
									<span class="wm-mini-cards__media"><?php echo weftmark_core_product_media( $p ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<a href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php echo esc_html( $p->get_name() ); ?></a>
									<span><?php echo wp_kses_post( $p->get_price_html() ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="wm-small" data-wm-tryon-empty>
							<?php
							/* translators: %s: shop URL */
							echo wp_kses_post( sprintf( __( 'Your box is empty. Tap “Try at home” on up to four pieces marked with the house icon in <a href="%s">the shop</a>, then come back here.', 'weftmark-core' ), esc_url( add_query_arg( 'tryon', 1, wc_get_page_permalink( 'shop' ) ) ) ) );
							?>
						</p>
					<?php endif; ?>
				</div>
				<div class="wm-form-grid">
					<p>
						<label for="wm-b-size"><?php esc_html_e( 'Your usual size', 'weftmark-core' ); ?></label>
						<select id="wm-b-size" name="wm_size">
							<?php foreach ( array( '', 'XS', 'S', 'M', 'L', 'XL', 'XXL' ) as $size ) : ?>
								<option value="<?php echo esc_attr( $size ); ?>"><?php echo esc_html( $size ? $size : __( 'Send what fits the pieces', 'weftmark-core' ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p>
						<label for="wm-b-city"><?php esc_html_e( 'City', 'weftmark-core' ); ?></label>
						<select id="wm-b-city" name="wm_city">
							<option value=""><?php esc_html_e( 'Choose your city', 'weftmark-core' ); ?></option>
							<?php foreach ( weftmark_core_tryon_cities() as $city ) : ?>
								<option value="<?php echo esc_attr( $city ); ?>"><?php echo esc_html( $city ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
				</div>
				<p>
					<label for="wm-b-address"><?php esc_html_e( 'Delivery address & PIN code', 'weftmark-core' ); ?></label>
					<textarea id="wm-b-address" name="wm_address" rows="3" autocomplete="street-address"></textarea>
				</p>
			</fieldset>

			<fieldset>
				<legend data-wm-label-default="<?php esc_attr_e( '2. Pick a time', 'weftmark-core' ); ?>" data-wm-label-tryon="<?php esc_attr_e( '2. Pick a delivery day', 'weftmark-core' ); ?>"><?php echo esc_html( 'home-tryon' === $service ? __( '2. Pick a delivery day', 'weftmark-core' ) : __( '2. Pick a time', 'weftmark-core' ) ); ?></legend>
				<div class="wm-form-grid">
					<p>
						<label for="wm-b-date"><?php esc_html_e( 'Date', 'weftmark-core' ); ?></label>
						<input id="wm-b-date" type="date" name="wm_date" min="<?php echo esc_attr( $today ); ?>" max="<?php echo esc_attr( $max ); ?>" required>
					</p>
					<p>
						<label for="wm-b-time"><?php esc_html_e( 'Time', 'weftmark-core' ); ?></label>
						<select id="wm-b-time" name="wm_time" required>
							<option value=""><?php esc_html_e( 'Select a time', 'weftmark-core' ); ?></option>
							<?php foreach ( weftmark_core_all_slots() as $slot ) : ?>
								<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( $slot ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p data-wm-guests>
						<label for="wm-b-guests"><?php esc_html_e( 'People', 'weftmark-core' ); ?></label>
						<select id="wm-b-guests" name="wm_guests">
							<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
								<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $i ); ?></option>
							<?php endfor; ?>
						</select>
					</p>
				</div>
			</fieldset>

			<fieldset>
				<legend><?php esc_html_e( '3. Your details', 'weftmark-core' ); ?></legend>
				<div class="wm-form-grid">
					<p>
						<label for="wm-b-name"><?php esc_html_e( 'Name', 'weftmark-core' ); ?></label>
						<input id="wm-b-name" type="text" name="wm_name" autocomplete="name" value="<?php echo esc_attr( $user->exists() ? $user->display_name : '' ); ?>" required>
					</p>
					<p>
						<label for="wm-b-email"><?php esc_html_e( 'Email', 'weftmark-core' ); ?></label>
						<input id="wm-b-email" type="email" name="wm_email" autocomplete="email" value="<?php echo esc_attr( $user->exists() ? $user->user_email : '' ); ?>" required>
					</p>
					<p>
						<label for="wm-b-phone"><?php esc_html_e( 'Phone (needed for Try-On)', 'weftmark-core' ); ?></label>
						<input id="wm-b-phone" type="tel" name="wm_phone" autocomplete="tel">
					</p>
				</div>
				<p>
					<label for="wm-b-notes"><?php esc_html_e( 'Occasion, sizes or anything we should know (optional)', 'weftmark-core' ); ?></label>
					<textarea id="wm-b-notes" name="wm_notes" rows="3" placeholder="<?php esc_attr_e( 'e.g. Sister’s wedding in March; usually M on top, L for trousers; love indigo, not keen on pink…', 'weftmark-core' ); ?>"></textarea>
				</p>
			</fieldset>
			<?php wp_nonce_field( 'weftmark_booking', 'weftmark_booking_nonce' ); ?>
			<input type="hidden" name="weftmark_booking_submit" value="1">
			<div class="wm-hp" aria-hidden="true"><label>Website <input type="text" name="wm_website" tabindex="-1" autocomplete="off"></label></div>
			<button type="submit" class="wm-btn"><?php esc_html_e( 'Request booking', 'weftmark-core' ); ?></button>
			<p class="wm-small"><?php esc_html_e( 'Free to change or cancel up to 24 hours before. Try-On boxes are free: no deposit, no obligation — you only pay for what you keep.', 'weftmark-core' ); ?></p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'weftmark_booking', 'weftmark_core_booking_shortcode' );

/**
 * Redirect back to the form with a state flag.
 *
 * @param string $state   State key.
 * @param string $service Service to keep selected.
 */
function weftmark_core_booking_redirect( $state, $service = '' ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$url = remove_query_arg( array( 'booking', 'service' ), $url );
	if ( 'success' === $state ) {
		$url = remove_query_arg( 'tryon', $url );
	}
	$url = add_query_arg(
		array_filter(
			array(
				'booking' => $state,
				'service' => $service,
			)
		),
		$url
	);
	wp_safe_redirect( $url . '#wm-booking' );
	exit;
}

/**
 * Handle form posts.
 */
function weftmark_core_handle_booking() {
	if ( empty( $_POST['weftmark_booking_submit'] ) ) {
		return;
	}
	if ( ! isset( $_POST['weftmark_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['weftmark_booking_nonce'] ) ), 'weftmark_booking' ) ) {
		weftmark_core_booking_redirect( 'expired' );
	}
	if ( ! empty( $_POST['wm_website'] ) ) { // Honeypot: pretend success.
		weftmark_core_booking_redirect( 'success' );
	}
	$services = weftmark_core_booking_services();
	$service  = isset( $_POST['wm_service'] ) ? sanitize_key( wp_unslash( $_POST['wm_service'] ) ) : '';
	$date     = isset( $_POST['wm_date'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_date'] ) ) : '';
	$time     = isset( $_POST['wm_time'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_time'] ) ) : '';
	$name     = isset( $_POST['wm_name'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_name'] ) ) : '';
	$email    = isset( $_POST['wm_email'] ) ? sanitize_email( wp_unslash( $_POST['wm_email'] ) ) : '';
	$phone    = isset( $_POST['wm_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_phone'] ) ) : '';
	$notes    = isset( $_POST['wm_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['wm_notes'] ) ) : '';
	$guests   = isset( $_POST['wm_guests'] ) ? max( 1, min( 4, absint( $_POST['wm_guests'] ) ) ) : 1;

	$date_ok = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date > wp_date( 'Y-m-d' );
	if ( ! isset( $services[ $service ] ) || ! $date_ok || ! $time || ! $name || ! is_email( $email ) ) {
		weftmark_core_booking_redirect( 'invalid', $service );
	}
	if ( ! in_array( $time, weftmark_core_booking_slots( $service ), true ) ) {
		weftmark_core_booking_redirect( 'slot', $service );
	}

	$items   = array();
	$city    = '';
	$address = '';
	$size    = '';
	if ( 'home-tryon' === $service ) {
		$raw     = isset( $_POST['wm_items'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['wm_items'] ) ) : array();
		$items   = weftmark_core_tryon_products( $raw );
		$city    = isset( $_POST['wm_city'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_city'] ) ) : '';
		$address = isset( $_POST['wm_address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['wm_address'] ) ) : '';
		$size    = isset( $_POST['wm_size'] ) ? sanitize_text_field( wp_unslash( $_POST['wm_size'] ) ) : '';
		if ( ! $items || ! in_array( $city, weftmark_core_tryon_cities(), true ) || mb_strlen( $address ) < 10 || strlen( preg_replace( '/\D/', '', $phone ) ) < 10 ) {
			weftmark_core_booking_redirect( 'tryon', $service );
		}
		$guests = 1; // One box per request.
	}

	$capacity = max( 1, (int) $services[ $service ][4] );
	if ( 1 === $capacity ) {
		$guests = 1;
	}
	if ( weftmark_core_seats_taken( $service, $date, $time ) + $guests > $capacity ) {
		weftmark_core_booking_redirect( 'full', $service );
	}

	$svc_label = $services[ $service ][0];
	$id        = wp_insert_post(
		array(
			'post_type'   => 'wm_booking',
			'post_status' => 'publish',
			/* translators: 1: service, 2: date, 3: time, 4: name */
			'post_title'  => sprintf( __( '%1$s — %2$s %3$s — %4$s', 'weftmark-core' ), $svc_label, $date, $time, $name ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		weftmark_core_booking_redirect( 'invalid', $service );
	}
	$item_ids = array();
	foreach ( $items as $p ) {
		$item_ids[] = $p->get_id();
	}
	$meta = array(
		'_wm_service' => $service,
		'_wm_date'    => $date,
		'_wm_time'    => $time,
		'_wm_name'    => $name,
		'_wm_email'   => $email,
		'_wm_phone'   => $phone,
		'_wm_notes'   => $notes,
		'_wm_guests'  => $guests,
		'_wm_items'   => $item_ids,
		'_wm_city'    => $city,
		'_wm_address' => $address,
		'_wm_size'    => $size,
		'_wm_status'  => 'pending',
	);
	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	$when       = date_i18n( get_option( 'date_format' ), strtotime( $date ) ) . ' · ' . $time;
	$items_html = '';
	if ( $items ) {
		$items_html = '<ul>';
		foreach ( $items as $p ) {
			$items_html .= '<li>' . esc_html( $p->get_name() ) . '</li>';
		}
		$items_html .= '</ul>';
	}
	if ( 'home-tryon' === $service ) {
		$intro = __( 'Your Try-On box request is in. Here’s what we’ll pack:', 'weftmark-core' );
		$next  = __( 'We’ll confirm by email within one working day. The courier brings the box in your window; keep it 5 days, then book a free pickup for anything you’re returning — you’re only charged for what you keep.', 'weftmark-core' );
	} else {
		$intro = __( 'Thanks for booking with Weftmark. Here’s what we have:', 'weftmark-core' );
		$next  = __( 'This is a request — we’ll confirm by email within one working day. Need to change it? Just reply.', 'weftmark-core' );
	}
	$body = '<p>' . esc_html( sprintf( /* translators: %s: name */ __( 'Hi %s,', 'weftmark-core' ), $name ) ) . '</p>'
		. '<p>' . esc_html( $intro ) . '</p>'
		. '<p><strong>' . esc_html( $svc_label ) . '</strong><br>' . esc_html( $when ) . ( $city ? '<br>' . esc_html( $city ) : '' ) . '</p>'
		. $items_html
		. '<p>' . esc_html( $next ) . '</p>';
	weftmark_core_send_mail( $email, __( 'We’ve got your Weftmark booking request', 'weftmark-core' ), __( 'Booking request received', 'weftmark-core' ), $body );

	$admin_body = '<p><strong>' . esc_html( $svc_label ) . '</strong> — ' . esc_html( $when ) . '</p>'
		. '<p>' . esc_html( $name ) . ' · ' . esc_html( $email ) . ( $phone ? ' · ' . esc_html( $phone ) : '' ) . '<br>'
		/* translators: %d: people */
		. esc_html( sprintf( _n( '%d person', '%d people', $guests, 'weftmark-core' ), $guests ) ) . '</p>'
		. ( $items_html ? '<p><strong>' . esc_html__( 'Pack for Try-On', 'weftmark-core' ) . '</strong>' . ( $size ? ' (' . esc_html__( 'usual size', 'weftmark-core' ) . ' ' . esc_html( $size ) . ')' : '' ) . '</p>' . $items_html . '<p>' . esc_html( $city ) . '<br>' . nl2br( esc_html( $address ) ) . '</p>' : '' )
		. ( $notes ? '<p>' . nl2br( esc_html( $notes ) ) . '</p>' : '' )
		. '<p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Review booking', 'weftmark-core' ) . '</a></p>';
	weftmark_core_send_mail( get_option( 'admin_email' ), __( 'New booking request', 'weftmark-core' ) . ': ' . $svc_label, __( 'New booking request', 'weftmark-core' ), $admin_body );

	weftmark_core_booking_redirect( 'success' );
}
add_action( 'template_redirect', 'weftmark_core_handle_booking', 5 );

/**
 * Admin columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function weftmark_core_booking_columns( $columns ) {
	return array(
		'cb'         => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'      => __( 'Booking', 'weftmark-core' ),
		'wm_when'    => __( 'When', 'weftmark-core' ),
		'wm_guests'  => __( 'People / pieces', 'weftmark-core' ),
		'wm_contact' => __( 'Contact', 'weftmark-core' ),
		'wm_status'  => __( 'Status', 'weftmark-core' ),
	);
}
add_filter( 'manage_wm_booking_posts_columns', 'weftmark_core_booking_columns' );

/**
 * Admin column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Booking id.
 */
function weftmark_core_booking_column_value( $column, $post_id ) {
	$statuses = weftmark_core_booking_statuses();
	switch ( $column ) {
		case 'wm_when':
			echo esc_html( get_post_meta( $post_id, '_wm_date', true ) . ' ' . get_post_meta( $post_id, '_wm_time', true ) );
			break;
		case 'wm_guests':
			$items = (array) get_post_meta( $post_id, '_wm_items', true );
			$items = array_filter( $items );
			if ( $items ) {
				/* translators: %d: pieces */
				echo esc_html( sprintf( _n( '%d piece', '%d pieces', count( $items ), 'weftmark-core' ), count( $items ) ) );
			} else {
				echo esc_html( max( 1, (int) get_post_meta( $post_id, '_wm_guests', true ) ) );
			}
			break;
		case 'wm_contact':
			$email = get_post_meta( $post_id, '_wm_email', true );
			echo esc_html( get_post_meta( $post_id, '_wm_name', true ) ) . '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
			break;
		case 'wm_status':
			$status = get_post_meta( $post_id, '_wm_status', true );
			echo '<mark class="wm-bstatus wm-bstatus--' . esc_attr( $status ) . '">' . esc_html( isset( $statuses[ $status ] ) ? $statuses[ $status ] : $status ) . '</mark>';
			break;
	}
}
add_action( 'manage_wm_booking_posts_custom_column', 'weftmark_core_booking_column_value', 10, 2 );

/**
 * Sort bookings by date by default in admin.
 *
 * @param WP_Query $q Query.
 */
function weftmark_core_booking_admin_order( $q ) {
	if ( is_admin() && $q->is_main_query() && 'wm_booking' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', '_wm_date' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'DESC' );
	}
}
add_action( 'pre_get_posts', 'weftmark_core_booking_admin_order' );

/**
 * Booking details meta box.
 */
function weftmark_core_booking_meta_box() {
	add_meta_box( 'wm-booking-details', __( 'Booking details', 'weftmark-core' ), 'weftmark_core_booking_meta_box_html', 'wm_booking', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'weftmark_core_booking_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Booking.
 */
function weftmark_core_booking_meta_box_html( $post ) {
	wp_nonce_field( 'weftmark_booking_admin', 'weftmark_booking_admin_nonce' );
	$services = weftmark_core_booking_services();
	$service  = get_post_meta( $post->ID, '_wm_service', true );
	$status   = get_post_meta( $post->ID, '_wm_status', true );
	$fields   = array(
		'_wm_date'  => array( __( 'Date', 'weftmark-core' ), 'date' ),
		'_wm_time'  => array( __( 'Time / window', 'weftmark-core' ), 'text' ),
		'_wm_name'  => array( __( 'Name', 'weftmark-core' ), 'text' ),
		'_wm_email' => array( __( 'Email', 'weftmark-core' ), 'email' ),
		'_wm_phone' => array( __( 'Phone', 'weftmark-core' ), 'text' ),
	);
	echo '<table class="form-table"><tbody>';
	echo '<tr><th><label for="wm_service">' . esc_html__( 'Service', 'weftmark-core' ) . '</label></th><td><select id="wm_service" name="_wm_service">';
	foreach ( $services as $slug => $svc ) {
		echo '<option value="' . esc_attr( $slug ) . '"' . selected( $service, $slug, false ) . '>' . esc_html( $svc[0] ) . '</option>';
	}
	echo '</select></td></tr>';
	foreach ( $fields as $key => $f ) {
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td><input class="regular-text" type="' . esc_attr( $f[1] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( get_post_meta( $post->ID, $key, true ) ) . '"></td></tr>';
	}
	echo '<tr><th><label for="_wm_guests">' . esc_html__( 'People', 'weftmark-core' ) . '</label></th><td><input type="number" min="1" max="20" id="_wm_guests" name="_wm_guests" value="' . esc_attr( max( 1, (int) get_post_meta( $post->ID, '_wm_guests', true ) ) ) . '"></td></tr>';
	$items = array_filter( (array) get_post_meta( $post->ID, '_wm_items', true ) );
	if ( $items ) {
		echo '<tr><th>' . esc_html__( 'Try-On pieces', 'weftmark-core' ) . '</th><td><ul style="margin:0">';
		foreach ( $items as $pid ) {
			$p = function_exists( 'wc_get_product' ) ? wc_get_product( $pid ) : null;
			if ( $p ) {
				echo '<li><a href="' . esc_url( get_edit_post_link( $pid ) ) . '">' . esc_html( $p->get_name() ) . '</a> · ' . esc_html( $p->get_sku() ) . ' · ' . esc_html( sprintf( /* translators: %d: stock */ __( '%d in stock', 'weftmark-core' ), (int) $p->get_stock_quantity() ) ) . '</li>';
			}
		}
		echo '</ul>';
		$size = get_post_meta( $post->ID, '_wm_size', true );
		echo '<p>' . esc_html__( 'Usual size:', 'weftmark-core' ) . ' <strong>' . esc_html( $size ? $size : '—' ) . '</strong></p>';
		echo '<p><strong>' . esc_html( get_post_meta( $post->ID, '_wm_city', true ) ) . '</strong><br>' . nl2br( esc_html( get_post_meta( $post->ID, '_wm_address', true ) ) ) . '</p></td></tr>';
	}
	echo '<tr><th>' . esc_html__( 'Notes', 'weftmark-core' ) . '</th><td>' . nl2br( esc_html( get_post_meta( $post->ID, '_wm_notes', true ) ) ) . '</td></tr>';
	echo '<tr><th><label for="_wm_status">' . esc_html__( 'Status', 'weftmark-core' ) . '</label></th><td><select id="_wm_status" name="_wm_status">';
	foreach ( weftmark_core_booking_statuses() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $status, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer.', 'weftmark-core' ) . '</p></td></tr>';
	echo '</tbody></table>';
}

/**
 * Save the meta box; email on Confirmed/Cancelled.
 *
 * @param int $post_id Booking id.
 */
function weftmark_core_save_booking( $post_id ) {
	if ( ! isset( $_POST['weftmark_booking_admin_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['weftmark_booking_admin_nonce'] ) ), 'weftmark_booking_admin' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$old_status = get_post_meta( $post_id, '_wm_status', true );
	$services   = weftmark_core_booking_services();
	if ( isset( $_POST['_wm_service'] ) && isset( $services[ sanitize_key( wp_unslash( $_POST['_wm_service'] ) ) ] ) ) {
		update_post_meta( $post_id, '_wm_service', sanitize_key( wp_unslash( $_POST['_wm_service'] ) ) );
	}
	foreach ( array( '_wm_date', '_wm_time', '_wm_name', '_wm_phone' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_wm_email'] ) ) {
		update_post_meta( $post_id, '_wm_email', sanitize_email( wp_unslash( $_POST['_wm_email'] ) ) );
	}
	if ( isset( $_POST['_wm_guests'] ) ) {
		update_post_meta( $post_id, '_wm_guests', max( 1, absint( $_POST['_wm_guests'] ) ) );
	}
	$status = isset( $_POST['_wm_status'] ) ? sanitize_key( wp_unslash( $_POST['_wm_status'] ) ) : $old_status;
	if ( ! array_key_exists( $status, weftmark_core_booking_statuses() ) ) {
		return;
	}
	update_post_meta( $post_id, '_wm_status', $status );

	if ( $status === $old_status || ! in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		return;
	}
	$email   = get_post_meta( $post_id, '_wm_email', true );
	$service = get_post_meta( $post_id, '_wm_service', true );
	$label   = isset( $services[ $service ] ) ? $services[ $service ][0] : __( 'your booking', 'weftmark-core' );
	$when    = get_post_meta( $post_id, '_wm_date', true ) . ' · ' . get_post_meta( $post_id, '_wm_time', true );
	if ( ! is_email( $email ) ) {
		return;
	}
	if ( 'confirmed' === $status ) {
		$tip  = 'home-tryon' === $service
			? __( 'The courier will call before arriving. Try everything on in daylight, keep the tags on anything you might return, and reply to this email to book the free pickup.', 'weftmark-core' )
			: __( 'The studio is at 14 Weavers Lane, Indiranagar — ring the brass bell. Wear or bring the shoes you’d pair with your outfit so we can pin hems at the right length.', 'weftmark-core' );
		$body = '<p>' . esc_html__( 'You’re booked in!', 'weftmark-core' ) . '</p><p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p><p>' . esc_html( $tip ) . '</p>';
		weftmark_core_send_mail( $email, __( 'Your Weftmark booking is confirmed', 'weftmark-core' ), __( 'Booking confirmed', 'weftmark-core' ), $body );
	} else {
		$body = '<p>' . esc_html__( 'Your booking has been cancelled:', 'weftmark-core' ) . '</p><p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $when ) . '</p>'
			. '<p><a href="' . esc_url( weftmark_core_page_url( 'booking' ) ) . '">' . esc_html__( 'Choose a new time', 'weftmark-core' ) . '</a></p>';
		weftmark_core_send_mail( $email, __( 'Your Weftmark booking was cancelled', 'weftmark-core' ), __( 'Booking cancelled', 'weftmark-core' ), $body );
	}
}
add_action( 'save_post_wm_booking', 'weftmark_core_save_booking' );

/**
 * Admin status colours.
 */
function weftmark_core_booking_admin_css() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'wm_booking' !== $screen->post_type ) {
		return;
	}
	echo '<style>.wm-bstatus{padding:3px 8px;border-radius:99px;background:#f3e9d6;color:#3a2a14}.wm-bstatus--confirmed{background:#dfe8f3;color:#26305a}.wm-bstatus--cancelled{background:#f6dcd6;color:#8a2b1a}.wm-bstatus--completed{background:#e5e5e5;color:#333}</style>';
}
add_action( 'admin_head', 'weftmark_core_booking_admin_css' );
