<?php
/**
 * Rentals & skills-clinic bookings with transparent pricing.
 *
 * Shortcodes: [cairnwild_rental_pricing]  pricing cards
 *             [cairnwild_booking]         request form (stores a Booking, emails shop + customer)
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bookable services. Filter `cairnwild_booking_services` to change prices or add items.
 *
 * @return array
 */
function cairnwild_booking_services() {
	return apply_filters(
		'cairnwild_booking_services',
		array(
			'tent-rental'   => array(
				'label' => __( 'Backpacking tent rental', 'cairnwild-core' ),
				'price' => 18,
				'unit'  => 'day',
				'desc'  => __( 'Ridgeline 2P ultralight tent with footprint and stakes.', 'cairnwild-core' ),
			),
			'sleep-rental'  => array(
				'label' => __( 'Pack + sleep system rental', 'cairnwild-core' ),
				'price' => 24,
				'unit'  => 'day',
				'desc'  => __( 'Fitted 45 L pack, down bag and insulated pad.', 'cairnwild-core' ),
			),
			'overnight-kit' => array(
				'label'   => __( 'Complete overnighter kit', 'cairnwild-core' ),
				'price'   => 49,
				'unit'    => 'day',
				'desc'    => __( 'Tent, pack, bag, pad, stove kit and water filter. Just add food.', 'cairnwild-core' ),
				'popular' => true,
			),
			'basics-clinic' => array(
				'label' => __( 'Backcountry basics clinic', 'cairnwild-core' ),
				'price' => 65,
				'unit'  => 'person',
				'desc'  => __( '3-hour hands-on session: camp setup, stoves, water and Leave No Trace.', 'cairnwild-core' ),
			),
			'nav-clinic'    => array(
				'label' => __( 'Map & compass clinic', 'cairnwild-core' ),
				'price' => 45,
				'unit'  => 'person',
				'desc'  => __( '2 hours in the field. Take a bearing, read contours, never get lost.', 'cairnwild-core' ),
			),
			'pack-fitting'  => array(
				'label' => __( '1:1 pack fitting', 'cairnwild-core' ),
				'price' => 0,
				'unit'  => 'session',
				'desc'  => __( '30 minutes with a guide to dial in torso length and load.', 'cairnwild-core' ),
			),
		)
	);
}

/**
 * Unit label.
 *
 * @param string $unit Unit.
 * @param bool   $qty  Use the quantity label.
 * @return string
 */
function cairnwild_unit_label( $unit, $qty = false ) {
	$labels = array(
		'day'     => array( __( '/ day', 'cairnwild-core' ), __( 'Days', 'cairnwild-core' ) ),
		'person'  => array( __( '/ person', 'cairnwild-core' ), __( 'People', 'cairnwild-core' ) ),
		'session' => array( '', __( 'People', 'cairnwild-core' ) ),
	);
	$l = isset( $labels[ $unit ] ) ? $labels[ $unit ] : array( '', __( 'Quantity', 'cairnwild-core' ) );
	return $qty ? $l[1] : $l[0];
}

/**
 * Booking statuses.
 *
 * @return array
 */
function cairnwild_booking_statuses() {
	return array(
		'pending'   => __( 'Pending review', 'cairnwild-core' ),
		'confirmed' => __( 'Confirmed', 'cairnwild-core' ),
		'completed' => __( 'Completed', 'cairnwild-core' ),
		'cancelled' => __( 'Cancelled', 'cairnwild-core' ),
	);
}

/* ---------------------------------------------------------------- Post type */

/**
 * Register private Booking post type.
 */
function cairnwild_register_booking_cpt() {
	register_post_type(
		'cw_booking',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings', 'cairnwild-core' ),
				'singular_name' => __( 'Booking', 'cairnwild-core' ),
				'edit_item'     => __( 'Booking details', 'cairnwild-core' ),
				'all_items'     => __( 'All bookings', 'cairnwild-core' ),
				'search_items'  => __( 'Search bookings', 'cairnwild-core' ),
				'not_found'     => __( 'No bookings yet.', 'cairnwild-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 56,
			'menu_icon'       => 'dashicons-calendar-alt',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'cairnwild_register_booking_cpt' );

/* ---------------------------------------------------------------- Front end */

/**
 * Pricing cards shortcode.
 *
 * @return string
 */
function cairnwild_pricing_shortcode() {
	ob_start();
	echo '<div class="cw-pricing">';
	foreach ( cairnwild_booking_services() as $key => $s ) {
		$price = $s['price'] > 0 ? cairnwild_core_price( $s['price'] ) . ' <small>' . esc_html( cairnwild_unit_label( $s['unit'] ) ) . '</small>' : esc_html__( 'Free', 'cairnwild-core' );
		printf(
			'<article class="cw-price-card%1$s">%2$s<h3>%3$s</h3><p class="cw-price-card__price">%4$s</p><p>%5$s</p><a class="button" href="%6$s">%7$s</a></article>',
			! empty( $s['popular'] ) ? ' is-popular' : '',
			! empty( $s['popular'] ) ? '<span class="cw-price-card__flag">' . esc_html__( 'Most booked', 'cairnwild-core' ) . '</span>' : '',
			esc_html( $s['label'] ),
			wp_kses_post( $price ),
			esc_html( $s['desc'] ),
			esc_url( add_query_arg( 'service', $key ) . '#cw-booking' ),
			esc_html__( 'Book this', 'cairnwild-core' )
		);
	}
	echo '</div>';
	echo '<p class="cw-pricing__note">' . esc_html__( 'Rent-to-own: buy the same item within 30 days and we credit your full rental fee. Damage waiver included; normal wear is on us.', 'cairnwild-core' ) . '</p>';
	return ob_get_clean();
}
add_shortcode( 'cairnwild_rental_pricing', 'cairnwild_pricing_shortcode' );

/**
 * Booking form shortcode.
 *
 * @return string
 */
function cairnwild_booking_shortcode() {
	$services = cairnwild_booking_services();
	$selected = isset( $_GET['service'] ) ? sanitize_key( wp_unslash( $_GET['service'] ) ) : 'overnight-kit'; // phpcs:ignore WordPress.Security.NonceVerification
	$status   = isset( $_GET['booking'] ) ? sanitize_key( wp_unslash( $_GET['booking'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$min_date = wp_date( 'Y-m-d', strtotime( '+1 day' ) );

	ob_start();
	?>
	<section class="cw-booking" id="cw-booking">
		<?php if ( 'received' === $status ) : ?>
			<div class="woocommerce-message" role="status"><?php esc_html_e( 'Request received! We have emailed you a summary and will confirm availability within one business day.', 'cairnwild-core' ); ?></div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="woocommerce-error" role="alert"><?php esc_html_e( 'Please check the form: name, a valid email, a service and a future date are required.', 'cairnwild-core' ); ?></div>
		<?php endif; ?>

		<form class="cw-form cw-booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-cw-booking>
			<input type="hidden" name="action" value="cairnwild_booking">
			<input type="hidden" name="return" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'cairnwild_booking', 'cairnwild_booking_nonce' ); ?>
			<div class="cw-form__grid">
				<p class="cw-span-2">
					<label for="cw-service"><?php esc_html_e( 'What would you like to book?', 'cairnwild-core' ); ?></label>
					<select id="cw-service" name="service" required>
						<?php foreach ( $services as $key => $s ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" data-price="<?php echo esc_attr( $s['price'] ); ?>" data-unit="<?php echo esc_attr( cairnwild_unit_label( $s['unit'], true ) ); ?>" <?php selected( $selected, $key ); ?>>
								<?php echo esc_html( $s['label'] . ( $s['price'] > 0 ? ' — ' . cairnwild_core_price_text( $s['price'] ) . ' ' . cairnwild_unit_label( $s['unit'] ) : '' ) ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</p>
				<p>
					<label for="cw-date"><?php esc_html_e( 'Start date', 'cairnwild-core' ); ?></label>
					<input id="cw-date" type="date" name="date" min="<?php echo esc_attr( $min_date ); ?>" required>
				</p>
				<p>
					<label for="cw-qty" data-cw-qty-label><?php esc_html_e( 'Days', 'cairnwild-core' ); ?></label>
					<input id="cw-qty" type="number" name="qty" min="1" max="21" value="2" required>
				</p>
				<p>
					<label for="cw-name"><?php esc_html_e( 'Full name', 'cairnwild-core' ); ?></label>
					<input id="cw-name" type="text" name="name" required autocomplete="name">
				</p>
				<p>
					<label for="cw-email"><?php esc_html_e( 'Email', 'cairnwild-core' ); ?></label>
					<input id="cw-email" type="email" name="email" required autocomplete="email">
				</p>
				<p>
					<label for="cw-phone"><?php esc_html_e( 'Phone (optional)', 'cairnwild-core' ); ?></label>
					<input id="cw-phone" type="tel" name="phone" autocomplete="tel">
				</p>
				<p>
					<label for="cw-trip"><?php esc_html_e( 'Where are you headed? (optional)', 'cairnwild-core' ); ?></label>
					<input id="cw-trip" type="text" name="trip" placeholder="<?php esc_attr_e( 'e.g. 2 nights, Lost Lake loop', 'cairnwild-core' ); ?>">
				</p>
				<p class="cw-span-2">
					<label for="cw-notes"><?php esc_html_e( 'Notes: sizes, experience level, questions', 'cairnwild-core' ); ?></label>
					<textarea id="cw-notes" name="notes" rows="3"></textarea>
				</p>
				<p class="cw-hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			</div>
			<div class="cw-booking-form__foot">
				<p class="cw-estimate" aria-live="polite"><span><?php esc_html_e( 'Estimated total', 'cairnwild-core' ); ?></span> <strong data-cw-estimate>—</strong></p>
				<button class="button alt" type="submit"><?php esc_html_e( 'Request booking', 'cairnwild-core' ); ?></button>
			</div>
			<p class="cw-form__note"><?php esc_html_e( 'No payment now. We confirm availability by email, then you pay at pickup.', 'cairnwild-core' ); ?></p>
		</form>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cairnwild_booking', 'cairnwild_booking_shortcode' );

/**
 * Handle booking submissions (PRG).
 */
function cairnwild_handle_booking() {
	$return = isset( $_POST['return'] ) ? esc_url_raw( wp_unslash( $_POST['return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );

	if ( ! isset( $_POST['cairnwild_booking_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_booking_nonce'] ), 'cairnwild_booking' ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $return ) . '#cw-booking' );
		exit;
	}
	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'received', $return ) . '#cw-booking' );
		exit;
	}

	$services = cairnwild_booking_services();
	$service  = isset( $_POST['service'] ) ? sanitize_key( wp_unslash( $_POST['service'] ) ) : '';
	$name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$trip     = isset( $_POST['trip'] ) ? sanitize_text_field( wp_unslash( $_POST['trip'] ) ) : '';
	$notes    = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';
	$date     = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
	$qty      = isset( $_POST['qty'] ) ? min( 21, max( 1, absint( $_POST['qty'] ) ) ) : 1;

	$valid_date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) && $date > wp_date( 'Y-m-d' );
	if ( ! $name || ! is_email( $email ) || ! isset( $services[ $service ] ) || ! $valid_date ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $return ) . '#cw-booking' );
		exit;
	}

	$s     = $services[ $service ];
	$total = (float) $s['price'] * $qty;

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'cw_booking',
			'post_status' => 'publish',
			/* translators: 1: service 2: name 3: date */
			'post_title'  => sprintf( __( '%1$s – %2$s (%3$s)', 'cairnwild-core' ), $s['label'], $name, $date ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_safe_redirect( add_query_arg( 'booking', 'error', $return ) . '#cw-booking' );
		exit;
	}

	$meta = array(
		'_cw_service' => $service,
		'_cw_name'    => $name,
		'_cw_email'   => $email,
		'_cw_phone'   => $phone,
		'_cw_trip'    => $trip,
		'_cw_notes'   => $notes,
		'_cw_date'    => $date,
		'_cw_qty'     => $qty,
		'_cw_total'   => $total,
		'_cw_status'  => 'pending',
	);
	foreach ( $meta as $k => $v ) {
		update_post_meta( $post_id, $k, $v );
	}

	$summary = cairnwild_booking_summary_text( $post_id );
	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	// Shop notification.
	wp_mail(
		get_option( 'admin_email' ),
		/* translators: %s: service */
		sprintf( __( 'New booking request: %s', 'cairnwild-core' ), $s['label'] ),
		$summary . "\n\n" . admin_url( 'post.php?post=' . $post_id . '&action=edit' ),
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);
	// Customer acknowledgement.
	wp_mail(
		$email,
		/* translators: %s: site name */
		sprintf( __( 'We received your booking request – %s', 'cairnwild-core' ), $site ),
		/* translators: %s: customer name */
		sprintf( __( 'Hi %s,', 'cairnwild-core' ), $name ) . "\n\n" . __( 'Thanks for your request. Here is what we have; we will confirm availability within one business day.', 'cairnwild-core' ) . "\n\n" . $summary . "\n\n" . $site
	);

	wp_safe_redirect( add_query_arg( 'booking', 'received', $return ) . '#cw-booking' );
	exit;
}
add_action( 'admin_post_cairnwild_booking', 'cairnwild_handle_booking' );
add_action( 'admin_post_nopriv_cairnwild_booking', 'cairnwild_handle_booking' );

/**
 * Plain-text booking summary.
 *
 * @param int $post_id Booking id.
 * @return string
 */
function cairnwild_booking_summary_text( $post_id ) {
	$services = cairnwild_booking_services();
	$service  = get_post_meta( $post_id, '_cw_service', true );
	$s        = isset( $services[ $service ] ) ? $services[ $service ] : array( 'label' => $service, 'unit' => '' );
	$lines    = array(
		__( 'Service', 'cairnwild-core' )   => $s['label'],
		__( 'Start date', 'cairnwild-core' ) => get_post_meta( $post_id, '_cw_date', true ),
		cairnwild_unit_label( $s['unit'], true ) => get_post_meta( $post_id, '_cw_qty', true ),
		__( 'Estimated total', 'cairnwild-core' ) => cairnwild_core_price_text( get_post_meta( $post_id, '_cw_total', true ) ),
		__( 'Name', 'cairnwild-core' )       => get_post_meta( $post_id, '_cw_name', true ),
		__( 'Email', 'cairnwild-core' )      => get_post_meta( $post_id, '_cw_email', true ),
		__( 'Phone', 'cairnwild-core' )      => get_post_meta( $post_id, '_cw_phone', true ),
		__( 'Trip', 'cairnwild-core' )       => get_post_meta( $post_id, '_cw_trip', true ),
		__( 'Notes', 'cairnwild-core' )      => get_post_meta( $post_id, '_cw_notes', true ),
	);
	$out = '';
	foreach ( $lines as $label => $value ) {
		if ( '' !== (string) $value ) {
			$out .= $label . ': ' . $value . "\n";
		}
	}
	return trim( $out );
}

/* ---------------------------------------------------------------- Admin */

/**
 * List columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function cairnwild_booking_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Booking', 'cairnwild-core' ),
		'cw_date'   => __( 'Start date', 'cairnwild-core' ),
		'cw_qty'    => __( 'Qty', 'cairnwild-core' ),
		'cw_total'  => __( 'Estimate', 'cairnwild-core' ),
		'cw_status' => __( 'Status', 'cairnwild-core' ),
		'date'      => __( 'Requested', 'cairnwild-core' ),
	);
}
add_filter( 'manage_cw_booking_posts_columns', 'cairnwild_booking_columns' );

/**
 * Column values.
 *
 * @param string $col     Column.
 * @param int    $post_id Post.
 */
function cairnwild_booking_column_value( $col, $post_id ) {
	switch ( $col ) {
		case 'cw_date':
			echo esc_html( get_post_meta( $post_id, '_cw_date', true ) );
			break;
		case 'cw_qty':
			echo absint( get_post_meta( $post_id, '_cw_qty', true ) );
			break;
		case 'cw_total':
			echo wp_kses_post( cairnwild_core_price( get_post_meta( $post_id, '_cw_total', true ) ) );
			break;
		case 'cw_status':
			$statuses = cairnwild_booking_statuses();
			$st       = get_post_meta( $post_id, '_cw_status', true );
			$colors   = array( 'pending' => '#b26200', 'confirmed' => '#1e7a3c', 'completed' => '#555', 'cancelled' => '#b32d2e' );
			printf( '<strong style="color:%s">%s</strong>', esc_attr( isset( $colors[ $st ] ) ? $colors[ $st ] : '#555' ), esc_html( isset( $statuses[ $st ] ) ? $statuses[ $st ] : $st ) );
			break;
	}
}
add_action( 'manage_cw_booking_posts_custom_column', 'cairnwild_booking_column_value', 10, 2 );

/**
 * Details meta box.
 */
function cairnwild_booking_meta_boxes() {
	add_meta_box( 'cw_booking_details', __( 'Request', 'cairnwild-core' ), 'cairnwild_booking_details_box', 'cw_booking', 'normal', 'high' );
	add_meta_box( 'cw_booking_status', __( 'Status', 'cairnwild-core' ), 'cairnwild_booking_status_box', 'cw_booking', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'cairnwild_booking_meta_boxes' );

/**
 * Details box.
 *
 * @param WP_Post $post Post.
 */
function cairnwild_booking_details_box( $post ) {
	echo '<pre style="white-space:pre-wrap;font:14px/1.7 -apple-system,BlinkMacSystemFont,sans-serif;margin:0">' . esc_html( cairnwild_booking_summary_text( $post->ID ) ) . '</pre>';
	$email = get_post_meta( $post->ID, '_cw_email', true );
	if ( $email ) {
		printf( '<p><a class="button" href="mailto:%s">%s</a></p>', esc_attr( $email ), esc_html__( 'Email customer', 'cairnwild-core' ) );
	}
}

/**
 * Status box.
 *
 * @param WP_Post $post Post.
 */
function cairnwild_booking_status_box( $post ) {
	wp_nonce_field( 'cairnwild_booking_status', 'cairnwild_booking_status_nonce' );
	$current = get_post_meta( $post->ID, '_cw_status', true );
	echo '<select name="_cw_status" style="width:100%">';
	foreach ( cairnwild_booking_statuses() as $key => $label ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select><p class="description">' . esc_html__( 'Changing to Confirmed or Cancelled emails the customer automatically.', 'cairnwild-core' ) . '</p>';
}

/**
 * Save status + notify customer on change.
 *
 * @param int $post_id Post.
 */
function cairnwild_booking_save_status( $post_id ) {
	if ( ! isset( $_POST['cairnwild_booking_status_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cairnwild_booking_status_nonce'] ), 'cairnwild_booking_status' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || ! isset( $_POST['_cw_status'] ) ) {
		return;
	}
	$new = sanitize_key( wp_unslash( $_POST['_cw_status'] ) );
	if ( ! array_key_exists( $new, cairnwild_booking_statuses() ) ) {
		return;
	}
	$old = get_post_meta( $post_id, '_cw_status', true );
	update_post_meta( $post_id, '_cw_status', $new );

	if ( $old !== $new && in_array( $new, array( 'confirmed', 'cancelled' ), true ) ) {
		$email = get_post_meta( $post_id, '_cw_email', true );
		$name  = get_post_meta( $post_id, '_cw_name', true );
		$site  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		if ( is_email( $email ) ) {
			$subject = 'confirmed' === $new
				/* translators: %s site */
				? sprintf( __( 'Your booking is confirmed – %s', 'cairnwild-core' ), $site )
				/* translators: %s site */
				: sprintf( __( 'Your booking was cancelled – %s', 'cairnwild-core' ), $site );
			$intro   = 'confirmed' === $new
				? __( 'Good news: your booking is confirmed. Bring a photo ID to pickup. Gear is ready from 9 am on your start date.', 'cairnwild-core' )
				: __( 'Unfortunately we had to cancel this booking. Reply to this email and we will help find another date.', 'cairnwild-core' );
			/* translators: %s name */
			wp_mail( $email, $subject, sprintf( __( 'Hi %s,', 'cairnwild-core' ), $name ) . "\n\n" . $intro . "\n\n" . cairnwild_booking_summary_text( $post_id ) . "\n\n" . $site );
		}
	}
}
add_action( 'save_post_cw_booking', 'cairnwild_booking_save_status' );
