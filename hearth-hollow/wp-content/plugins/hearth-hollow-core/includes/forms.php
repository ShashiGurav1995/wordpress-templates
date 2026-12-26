<?php
/**
 * Public forms: newsletter, tasting-table booking and contact.
 * Each posts to admin-post.php, is saved to its own table and redirects back (POST/redirect/GET).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------------------------------------------------------------- Newsletter */

function hearth_hollow_core_newsletter_form( $atts = array() ) {
	$atts = shortcode_atts( array( 'source' => 'website', 'button' => __( 'Join us →', 'hearth-hollow-core' ) ), $atts, 'hearth_newsletter' );
	$code = hearth_hollow_core_setting( 'welcome_coupon' );
	$html = hearth_hollow_core_notice( 'news', array(
		'ok'      => sprintf( __( 'You&rsquo;re on the list. Use code <strong>%s</strong> for 10%% off your first order.', 'hearth-hollow-core' ), esc_html( $code ) ),
		'ok-back' => sprintf( __( 'Welcome back — you&rsquo;re subscribed again. Your code is <strong>%s</strong>.', 'hearth-hollow-core' ), esc_html( $code ) ),
		'ok-dup'  => __( 'You&rsquo;re already on the list — thank you!', 'hearth-hollow-core' ),
		'email'   => __( 'Please enter a valid email address.', 'hearth-hollow-core' ),
	) );
	$html .= '<form class="email-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$html .= '<input type="hidden" name="action" value="hh_newsletter">';
	$html .= '<input type="hidden" name="source" value="' . esc_attr( $atts['source'] ) . '">';
	$html .= wp_nonce_field( 'hh_newsletter', '_hhnonce', false, false ) . hearth_hollow_core_honeypot();
	$id    = 'hh-email-' . wp_unique_id();
	$html .= '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Email address', 'hearth-hollow-core' ) . '</label>';
	$html .= '<input id="' . esc_attr( $id ) . '" name="email" type="email" autocomplete="email" placeholder="' . esc_attr__( 'Your email address', 'hearth-hollow-core' ) . '" required>';
	$html .= '<button type="submit">' . esc_html( $atts['button'] ) . '</button></form>';
	return $html;
}
add_shortcode( 'hearth_newsletter', 'hearth_hollow_core_newsletter_form' );

function hearth_hollow_core_handle_newsletter() {
	global $wpdb;
	hearth_hollow_core_guard( 'hh_newsletter', 'newsletter' );
	$email = hearth_hollow_core_post( 'email', 'email' );
	if ( ! is_email( $email ) ) hearth_hollow_core_back( 'news-email', 'newsletter' );

	$result = hearth_hollow_core_add_subscriber( $email, hearth_hollow_core_post( 'source' ) ?: 'website' );
	if ( 'new' === $result || 'back' === $result ) {
		$code = hearth_hollow_core_setting( 'welcome_coupon' );
		hearth_hollow_core_mail(
			$email,
			__( 'Welcome to Hearth & Hollow — 10% off your first order', 'hearth-hollow-core' ),
			__( 'Good things, freshly shared', 'hearth-hollow-core' ),
			'<p>' . esc_html__( 'Thanks for joining us. Expect new arrivals, brewing tips and the odd roastery story — never daily noise.', 'hearth-hollow-core' ) . '</p>'
			. '<p>' . sprintf( esc_html__( 'Your welcome code: %s (10%% off your first order).', 'hearth-hollow-core' ), '<strong>' . esc_html( $code ) . '</strong>' ) . '</p>'
			. '<p><a href="' . esc_url( home_url( '/shop/' ) ) . '">' . esc_html__( 'Browse the shelf', 'hearth-hollow-core' ) . '</a></p>'
			. '<p style="font-size:12px;color:#777"><a href="' . esc_url( hearth_hollow_core_unsubscribe_url( $email ) ) . '">' . esc_html__( 'Unsubscribe', 'hearth-hollow-core' ) . '</a></p>'
		);
	}
	hearth_hollow_core_back( 'news-' . ( 'new' === $result ? 'ok' : ( 'back' === $result ? 'ok-back' : 'ok-dup' ) ), 'newsletter' );
}
add_action( 'admin_post_hh_newsletter', 'hearth_hollow_core_handle_newsletter' );
add_action( 'admin_post_nopriv_hh_newsletter', 'hearth_hollow_core_handle_newsletter' );

/** Insert or re-activate a subscriber. Returns new|back|exists. */
function hearth_hollow_core_add_subscriber( $email, $source = 'website', $first_name = '' ) {
	global $wpdb;
	$t        = hearth_hollow_core_table( 'subscribers' );
	$email    = strtolower( $email );
	$now      = current_time( 'mysql' );
	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM {$t} WHERE email = %s", $email ) );
	if ( $existing ) {
		if ( 'subscribed' === $existing->status ) return 'exists';
		$wpdb->update( $t, array( 'status' => 'subscribed', 'source' => $source, 'updated_at' => $now ), array( 'id' => $existing->id ) );
		return 'back';
	}
	$wpdb->insert( $t, array(
		'email'      => $email,
		'first_name' => $first_name,
		'source'     => sanitize_key( $source ),
		'status'     => 'subscribed',
		'ip'         => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
		'created_at' => $now,
		'updated_at' => $now,
	) );
	return 'new';
}

function hearth_hollow_core_handle_unsubscribe() {
	global $wpdb;
	$email = isset( $_GET['email'] ) ? sanitize_email( rawurldecode( wp_unslash( $_GET['email'] ) ) ) : '';
	$token = isset( $_GET['token'] ) ? sanitize_text_field( wp_unslash( $_GET['token'] ) ) : '';
	$ok    = $email && hash_equals( hash_hmac( 'sha256', strtolower( $email ), wp_salt( 'auth' ) ), $token );
	if ( $ok ) {
		$wpdb->update( hearth_hollow_core_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'updated_at' => current_time( 'mysql' ) ), array( 'email' => strtolower( $email ) ) );
	}
	wp_die(
		$ok ? esc_html__( 'You have been unsubscribed from Hearth & Hollow emails. Sorry to see you go!', 'hearth-hollow-core' ) : esc_html__( 'That unsubscribe link is not valid.', 'hearth-hollow-core' ),
		esc_html__( 'Newsletter', 'hearth-hollow-core' ),
		array( 'response' => $ok ? 200 : 400, 'link_url' => home_url( '/' ), 'link_text' => __( 'Back to the shop', 'hearth-hollow-core' ) )
	);
}
add_action( 'admin_post_hh_unsubscribe', 'hearth_hollow_core_handle_unsubscribe' );
add_action( 'admin_post_nopriv_hh_unsubscribe', 'hearth_hollow_core_handle_unsubscribe' );

/* ---------------------------------------------------------------- Tasting-table booking */

function hearth_hollow_core_booking_types() {
	return array(
		'video'    => __( 'Video call (30 min)', 'hearth-hollow-core' ),
		'phone'    => __( 'Phone call (15 min)', 'hearth-hollow-core' ),
		'in_store' => __( 'At the roastery, Sacramento (45 min)', 'hearth-hollow-core' ),
	);
}

function hearth_hollow_core_brew_methods() {
	return array( 'pour-over' => 'Pour-over', 'espresso' => 'Espresso', 'french-press' => 'French press', 'drip' => 'Drip machine', 'teapot' => 'Teapot / loose leaf', 'matcha' => 'Matcha whisk', 'not-sure' => 'Not sure yet' );
}

function hearth_hollow_core_booking_form() {
	$dates = hearth_hollow_core_booking_dates();
	$slots = hearth_hollow_core_booking_slots();
	$taken = hearth_hollow_core_taken_slots();
	$user  = wp_get_current_user();

	$html  = hearth_hollow_core_notice( 'book', array(
		'ok'    => __( '<strong>You&rsquo;re booked in.</strong> We&rsquo;ve emailed your confirmation and will be in touch the day before with a link or a call.', 'hearth-hollow-core' ),
		'taken' => __( 'Sorry — someone just booked that time. Please choose another slot.', 'hearth-hollow-core' ),
		'slot'  => __( 'Please choose one of the available times.', 'hearth-hollow-core' ),
		'email' => __( 'Please enter your name and a valid email address.', 'hearth-hollow-core' ),
		'phone' => __( 'Please add a phone number so we can call you.', 'hearth-hollow-core' ),
	) );
	if ( ! $dates || ! $slots ) {
		return $html . '<p class="hearth-note">' . esc_html__( 'Bookings are paused right now — email hello@hearthandhollow.com and we will find you a time.', 'hearth-hollow-core' ) . '</p>';
	}

	ob_start();
	?>
	<form class="hh-form hh-booking" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="hh_booking">
		<?php wp_nonce_field( 'hh_booking', '_hhnonce', false ); echo hearth_hollow_core_honeypot(); // phpcs:ignore ?>
		<fieldset class="hh-fieldset">
			<legend><?php esc_html_e( '1. How would you like to taste?', 'hearth-hollow-core' ); ?></legend>
			<div class="hh-choices">
				<?php $first = true; foreach ( hearth_hollow_core_booking_types() as $k => $label ) : ?>
					<label class="hh-choice"><input type="radio" name="session_type" value="<?php echo esc_attr( $k ); ?>" <?php checked( $first ); ?> required><span><?php echo esc_html( $label ); ?></span></label>
				<?php $first = false; endforeach; ?>
			</div>
		</fieldset>
		<fieldset class="hh-fieldset">
			<legend><?php esc_html_e( '2. Pick a time', 'hearth-hollow-core' ); ?></legend>
			<div class="hh-slots">
				<?php foreach ( $dates as $date => $label ) : ?>
					<div class="hh-day"><div class="hh-day-label"><?php echo esc_html( $label ); ?></div>
						<?php foreach ( $slots as $time ) : $is_taken = isset( $taken[ $date . ' ' . $time ] ); ?>
							<label class="hh-slot<?php echo $is_taken ? ' is-taken' : ''; ?>"><input type="radio" name="slot" value="<?php echo esc_attr( $date . ' ' . $time ); ?>" <?php disabled( $is_taken ); ?> required><span><?php echo esc_html( $time ); ?></span></label>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="hh-help"><?php echo esc_html( sprintf( __( 'Times are shown in roastery time (%s). Greyed-out times are already booked.', 'hearth-hollow-core' ), str_replace( '_', ' ', wp_timezone_string() ) ) ); ?></p>
		</fieldset>
		<fieldset class="hh-fieldset">
			<legend><?php esc_html_e( '3. About you', 'hearth-hollow-core' ); ?></legend>
			<div class="hh-grid">
				<p><label for="hh-b-name"><?php esc_html_e( 'Name', 'hearth-hollow-core' ); ?></label><input id="hh-b-name" name="name" type="text" autocomplete="name" value="<?php echo esc_attr( $user->display_name ); ?>" required></p>
				<p><label for="hh-b-email"><?php esc_html_e( 'Email', 'hearth-hollow-core' ); ?></label><input id="hh-b-email" name="email" type="email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" required></p>
				<p><label for="hh-b-phone"><?php esc_html_e( 'Phone (needed for phone calls)', 'hearth-hollow-core' ); ?></label><input id="hh-b-phone" name="phone" type="tel" autocomplete="tel"></p>
				<p><label for="hh-b-brew"><?php esc_html_e( 'How do you usually brew?', 'hearth-hollow-core' ); ?></label><select id="hh-b-brew" name="brew_method"><?php foreach ( hearth_hollow_core_brew_methods() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; ?></select></p>
			</div>
			<p class="hh-check-row"><span><?php esc_html_e( 'I am curious about:', 'hearth-hollow-core' ); ?></span>
				<?php foreach ( array( 'coffee' => 'Coffee', 'tea' => 'Tea', 'matcha' => 'Matcha', 'gifts' => 'Gifting', 'subscription' => 'A subscription' ) as $k => $l ) : ?>
					<label><input type="checkbox" name="interests[]" value="<?php echo esc_attr( $k ); ?>"> <?php echo esc_html( $l ); ?></label>
				<?php endforeach; ?>
			</p>
			<p><label for="hh-b-notes"><?php esc_html_e( 'Anything we should know? (optional)', 'hearth-hollow-core' ); ?></label><textarea id="hh-b-notes" name="notes" rows="3" maxlength="1000" placeholder="<?php esc_attr_e( 'Flavours you love, ones you avoid, your grinder…', 'hearth-hollow-core' ); ?>"></textarea></p>
			<p class="hh-check-row"><label><input type="checkbox" name="newsletter" value="1"> <?php esc_html_e( 'Send me roastery notes and 10% off my first order', 'hearth-hollow-core' ); ?></label></p>
		</fieldset>
		<button class="button button--dark" type="submit"><?php esc_html_e( 'Book my tasting →', 'hearth-hollow-core' ); ?></button>
	</form>
	<?php
	return $html . ob_get_clean();
}
add_shortcode( 'hearth_tasting_booking', 'hearth_hollow_core_booking_form' );

function hearth_hollow_core_handle_booking() {
	global $wpdb;
	hearth_hollow_core_guard( 'hh_booking', 'book' );
	$name  = hearth_hollow_core_post( 'name' );
	$email = hearth_hollow_core_post( 'email', 'email' );
	$phone = hearth_hollow_core_post( 'phone' );
	$type  = sanitize_key( hearth_hollow_core_post( 'session_type' ) );
	$slot  = hearth_hollow_core_post( 'slot' );
	$brew  = sanitize_key( hearth_hollow_core_post( 'brew_method' ) );
	$ints  = array_intersect( (array) hearth_hollow_core_post( 'interests' ), array( 'coffee', 'tea', 'matcha', 'gifts', 'subscription' ) );
	$notes = mb_substr( hearth_hollow_core_post( 'notes', 'textarea' ), 0, 1000 );

	if ( ! $name || ! is_email( $email ) ) hearth_hollow_core_back( 'book-email', 'book' );
	if ( ! isset( hearth_hollow_core_booking_types()[ $type ] ) ) $type = 'video';
	if ( 'phone' === $type && strlen( preg_replace( '/\D/', '', $phone ) ) < 7 ) hearth_hollow_core_back( 'book-phone', 'book' );
	if ( ! isset( hearth_hollow_core_brew_methods()[ $brew ] ) ) $brew = 'not-sure';

	$parts = explode( ' ', $slot );
	if ( 2 !== count( $parts ) || ! isset( hearth_hollow_core_booking_dates()[ $parts[0] ] ) || ! in_array( $parts[1], hearth_hollow_core_booking_slots(), true ) ) {
		hearth_hollow_core_back( 'book-slot', 'book' );
	}
	list( $date, $time ) = $parts;

	$t = hearth_hollow_core_table( 'bookings' );
	// Lock the slot check + insert so two people cannot take the same time.
	$wpdb->query( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', 'hh_booking_' . $date . $time ) );
	$taken = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t} WHERE slot_date = %s AND slot_time = %s AND status <> 'cancelled'", $date, $time ) );
	if ( $taken ) {
		$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', 'hh_booking_' . $date . $time ) );
		hearth_hollow_core_back( 'book-taken', 'book' );
	}
	$now = current_time( 'mysql' );
	$wpdb->insert( $t, array(
		'name' => $name, 'email' => strtolower( $email ), 'phone' => $phone, 'session_type' => $type,
		'slot_date' => $date, 'slot_time' => $time, 'brew_method' => $brew, 'interests' => implode( ',', $ints ),
		'notes' => $notes, 'status' => 'pending', 'created_at' => $now, 'updated_at' => $now,
	) );
	$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', 'hh_booking_' . $date . $time ) );

	if ( hearth_hollow_core_post( 'newsletter' ) ) hearth_hollow_core_add_subscriber( $email, 'booking', $name );

	$when = hearth_hollow_core_format_slot( $date, $time );
	hearth_hollow_core_mail( $email, __( 'Your Hearth & Hollow tasting is booked', 'hearth-hollow-core' ), __( 'See you at the tasting table', 'hearth-hollow-core' ),
		'<p>' . sprintf( esc_html__( 'Hi %s,', 'hearth-hollow-core' ), esc_html( $name ) ) . '</p>'
		. '<p>' . esc_html__( 'Thanks for booking a tasting. Here are the details:', 'hearth-hollow-core' ) . '</p>'
		. '<p><strong>' . esc_html( $when ) . '</strong><br>' . esc_html( hearth_hollow_core_booking_types()[ $type ] ) . '</p>'
		. '<p>' . esc_html__( 'Need to change it? Just reply to this email.', 'hearth-hollow-core' ) . '</p>' );
	hearth_hollow_core_notify_admin( 'New tasting booking', array(
		'When' => $when, 'Type' => hearth_hollow_core_booking_types()[ $type ], 'Name' => $name, 'Email' => $email,
		'Phone' => $phone, 'Brews with' => hearth_hollow_core_brew_methods()[ $brew ], 'Interests' => implode( ', ', $ints ), 'Notes' => $notes,
	) );
	hearth_hollow_core_back( 'book-ok', 'book' );
}
add_action( 'admin_post_hh_booking', 'hearth_hollow_core_handle_booking' );
add_action( 'admin_post_nopriv_hh_booking', 'hearth_hollow_core_handle_booking' );

/* ---------------------------------------------------------------- Contact */

function hearth_hollow_core_contact_topics() {
	return array(
		'general'       => __( 'General question', 'hearth-hollow-core' ),
		'order'         => __( 'An order I placed', 'hearth-hollow-core' ),
		'subscription'  => __( 'My subscription', 'hearth-hollow-core' ),
		'brewing'       => __( 'Brewing help', 'hearth-hollow-core' ),
		'wholesale'     => __( 'Wholesale & cafés', 'hearth-hollow-core' ),
		'gifts'         => __( 'Corporate gifts', 'hearth-hollow-core' ),
	);
}

function hearth_hollow_core_contact_form() {
	$user = wp_get_current_user();
	$html = hearth_hollow_core_notice( 'contact', array(
		'ok'    => __( '<strong>Thanks — your message is with us.</strong> We reply within one working day.', 'hearth-hollow-core' ),
		'email' => __( 'Please add your name, a valid email and a message.', 'hearth-hollow-core' ),
	) );
	ob_start();
	?>
	<form class="hh-form hh-contact" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="hh_contact">
		<?php wp_nonce_field( 'hh_contact', '_hhnonce', false ); echo hearth_hollow_core_honeypot(); // phpcs:ignore ?>
		<div class="hh-grid">
			<p><label for="hh-c-name"><?php esc_html_e( 'Name', 'hearth-hollow-core' ); ?></label><input id="hh-c-name" name="name" type="text" autocomplete="name" value="<?php echo esc_attr( $user->display_name ); ?>" required></p>
			<p><label for="hh-c-email"><?php esc_html_e( 'Email', 'hearth-hollow-core' ); ?></label><input id="hh-c-email" name="email" type="email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" required></p>
			<p><label for="hh-c-topic"><?php esc_html_e( 'Topic', 'hearth-hollow-core' ); ?></label><select id="hh-c-topic" name="topic"><?php foreach ( hearth_hollow_core_contact_topics() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>'; ?></select></p>
			<p><label for="hh-c-order"><?php esc_html_e( 'Order number (optional)', 'hearth-hollow-core' ); ?></label><input id="hh-c-order" name="order_ref" type="text" inputmode="numeric" maxlength="40"></p>
		</div>
		<p><label for="hh-c-msg"><?php esc_html_e( 'Message', 'hearth-hollow-core' ); ?></label><textarea id="hh-c-msg" name="message" rows="6" maxlength="3000" required></textarea></p>
		<button class="button button--dark" type="submit"><?php esc_html_e( 'Send message →', 'hearth-hollow-core' ); ?></button>
	</form>
	<?php
	return $html . ob_get_clean();
}
add_shortcode( 'hearth_contact', 'hearth_hollow_core_contact_form' );

function hearth_hollow_core_handle_contact() {
	global $wpdb;
	hearth_hollow_core_guard( 'hh_contact', 'contact' );
	$name    = hearth_hollow_core_post( 'name' );
	$email   = hearth_hollow_core_post( 'email', 'email' );
	$topic   = sanitize_key( hearth_hollow_core_post( 'topic' ) );
	$order   = mb_substr( hearth_hollow_core_post( 'order_ref' ), 0, 40 );
	$message = mb_substr( hearth_hollow_core_post( 'message', 'textarea' ), 0, 3000 );
	if ( ! $name || ! is_email( $email ) || ! $message ) hearth_hollow_core_back( 'contact-email', 'contact' );
	if ( ! isset( hearth_hollow_core_contact_topics()[ $topic ] ) ) $topic = 'general';
	$now = current_time( 'mysql' );
	$wpdb->insert( hearth_hollow_core_table( 'messages' ), array(
		'name' => $name, 'email' => strtolower( $email ), 'topic' => $topic, 'order_ref' => $order,
		'message' => $message, 'status' => 'new', 'created_at' => $now, 'updated_at' => $now,
	) );
	hearth_hollow_core_notify_admin( 'New message: ' . hearth_hollow_core_contact_topics()[ $topic ], array(
		'Name' => $name, 'Email' => $email, 'Order' => $order, 'Message' => $message,
	) );
	hearth_hollow_core_back( 'contact-ok', 'contact' );
}
add_action( 'admin_post_hh_contact', 'hearth_hollow_core_handle_contact' );
add_action( 'admin_post_nopriv_hh_contact', 'hearth_hollow_core_handle_contact' );

/* ---------------------------------------------------------------- Welcome coupon: first order only */

function hearth_hollow_core_first_order_coupon( $valid, $coupon ) {
	if ( ! $valid || strtolower( $coupon->get_code() ) !== strtolower( (string) hearth_hollow_core_setting( 'welcome_coupon' ) ) ) return $valid;
	$email = function_exists( 'WC' ) && WC()->customer ? WC()->customer->get_billing_email() : '';
	if ( ! $email && is_user_logged_in() ) $email = wp_get_current_user()->user_email;
	if ( ! $email ) return $valid;
	$orders = wc_get_orders( array( 'billing_email' => $email, 'status' => array( 'wc-processing', 'wc-completed', 'wc-on-hold' ), 'limit' => 1, 'return' => 'ids' ) );
	if ( $orders ) {
		throw new Exception( esc_html__( 'This welcome code is for your first order only.', 'hearth-hollow-core' ) );
	}
	return $valid;
}
add_filter( 'woocommerce_coupon_is_valid', 'hearth_hollow_core_first_order_coupon', 10, 2 );
