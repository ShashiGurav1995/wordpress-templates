<?php
/**
 * Front-end forms. Every form posts to admin-post.php (works without JS) and luma.js
 * re-sends the same fields to admin-ajax.php for an inline response.
 *
 * Shortcodes: [luma_concierge_booking] [luma_newsletter] [luma_reminder] [luma_contact]
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function llp_form_messages() {
	return array(
		'ok_concierge'  => __( 'You’re booked! We’ve emailed your confirmation — talk soon.', 'luma-lore-personalization' ),
		'ok_newsletter' => __( 'Welcome to the list! Your 10% code is %s — it works on your first order.', 'luma-lore-personalization' ),
		'dup_newsletter'=> __( 'You’re already on the list — thank you for being here.', 'luma-lore-personalization' ),
		'ok_reminder'   => __( 'Saved! We’ll send a gentle nudge before the day.', 'luma-lore-personalization' ),
		'ok_contact'    => __( 'Thank you — your note is with us. We reply within one business day.', 'luma-lore-personalization' ),
		'bad_nonce'     => __( 'That form expired. Please refresh the page and try again.', 'luma-lore-personalization' ),
		'rate'          => __( 'That’s a lot of submissions in a row — please wait a few minutes.', 'luma-lore-personalization' ),
		'bad_email'     => __( 'Please enter a valid email address.', 'luma-lore-personalization' ),
		'missing'       => __( 'Please fill in the required fields.', 'luma-lore-personalization' ),
		'bad_slot'      => __( 'Please choose an available date and time.', 'luma-lore-personalization' ),
		'taken'         => __( 'Someone just booked that time. Please pick another.', 'luma-lore-personalization' ),
		'bad_date'      => __( 'Please choose a real date.', 'luma-lore-personalization' ),
		'error'         => __( 'Something went wrong. Please try again or email hello@lumaandlore.com.', 'luma-lore-personalization' ),
	);
}

function llp_message( $code, $arg = '' ) {
	$m = llp_form_messages();
	$t = isset( $m[ $code ] ) ? $m[ $code ] : $m['error'];
	return $arg ? sprintf( $t, $arg ) : $t;
}

/** Status box for no-JS round trips (?llp_form=x&llp_code=y). */
function llp_form_status( $form ) {
	$out = '<div class="llp-status" role="status" aria-live="polite"';
	if ( isset( $_GET['llp_form'], $_GET['llp_code'] ) && $form === sanitize_key( $_GET['llp_form'] ) ) {
		$code = sanitize_key( $_GET['llp_code'] );
		$ok   = 0 === strpos( $code, 'ok_' ) || 0 === strpos( $code, 'dup_' );
		$arg  = 'ok_newsletter' === $code ? llp_setting( 'welcome_coupon' ) : '';
		$out .= ' data-state="' . ( $ok ? 'ok' : 'error' ) . '">' . esc_html( llp_message( $code, $arg ) );
	} else {
		$out .= ' hidden>';
	}
	return $out . '</div>';
}

function llp_form_open( $form, $class = '' ) {
	$html  = '<form class="llp-form ' . esc_attr( $class ) . '" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" data-llp-form="' . esc_attr( $form ) . '" novalidate>';
	$html .= '<input type="hidden" name="action" value="llp_form"><input type="hidden" name="llp_form" value="' . esc_attr( $form ) . '">';
	$html .= wp_nonce_field( 'llp_form_' . $form, '_llp_nonce', true, false );
	// Honeypot: real visitors never see or fill this.
	$html .= '<div class="llp-hp" aria-hidden="true"><label>Leave empty<input type="text" name="llp_website" tabindex="-1" autocomplete="off"></label></div>';
	return $html;
}

function llp_current_email() {
	$u = wp_get_current_user();
	return $u && $u->exists() ? $u->user_email : '';
}

function llp_current_name() {
	$u = wp_get_current_user();
	if ( ! $u || ! $u->exists() ) return '';
	$full = trim( $u->first_name . ' ' . $u->last_name );
	return $full ? $full : $u->display_name;
}

function llp_options_html( $opts, $selected = '' ) {
	$h = '';
	foreach ( $opts as $v => $label ) $h .= '<option value="' . esc_attr( $v ) . '"' . selected( $selected, (string) $v, false ) . '>' . esc_html( $label ) . '</option>';
	return $h;
}

/* ---------------------------------------------------------------- Concierge booking */

function llp_sc_concierge() {
	$dates = llp_concierge_dates();
	$first = '';
	foreach ( $dates as $d ) { if ( llp_free_times( $d ) ) { $first = $d; break; } }
	$times = $first ? llp_free_times( $first ) : array();
	$tlist = array( '' => __( 'Choose a time', 'luma-lore-personalization' ) );
	foreach ( $times as $t ) $tlist[ $t ] = llp_format_time( $t );
	$budgets = array( 'under-40' => 'Under $40', '40-75' => '$40–$75', '75-150' => '$75–$150', '150-plus' => '$150+', 'unsure' => __( 'Not sure yet', 'luma-lore-personalization' ) );

	ob_start();
	echo llp_form_open( 'concierge', 'llp-card llp-concierge' ); ?>
		<div class="llp-grid">
			<p class="llp-field"><label for="llp-c-name"><?php esc_html_e( 'Your name', 'luma-lore-personalization' ); ?> *</label><input id="llp-c-name" name="name" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( llp_current_name() ); ?>"></p>
			<p class="llp-field"><label for="llp-c-email"><?php esc_html_e( 'Email', 'luma-lore-personalization' ); ?> *</label><input id="llp-c-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( llp_current_email() ); ?>"></p>
			<p class="llp-field"><label for="llp-c-recipient"><?php esc_html_e( 'Who is the gift for?', 'luma-lore-personalization' ); ?> *</label><input id="llp-c-recipient" name="recipient" required maxlength="120" placeholder="<?php esc_attr_e( 'My sister, a new grandma…', 'luma-lore-personalization' ); ?>"></p>
			<p class="llp-field"><label for="llp-c-occasion"><?php esc_html_e( 'The occasion', 'luma-lore-personalization' ); ?></label><select id="llp-c-occasion" name="occasion"><?php echo llp_options_html( llp_occasions(), 'birthday' ); ?></select></p>
			<p class="llp-field"><label for="llp-c-budget"><?php esc_html_e( 'Budget', 'luma-lore-personalization' ); ?></label><select id="llp-c-budget" name="budget"><?php echo llp_options_html( $budgets, '40-75' ); ?></select></p>
			<p class="llp-field"><label for="llp-c-phone"><?php esc_html_e( 'Phone (for phone chats)', 'luma-lore-personalization' ); ?></label><input id="llp-c-phone" name="phone" type="tel" maxlength="40" autocomplete="tel"></p>
		</div>
		<fieldset class="llp-field llp-choice"><legend><?php esc_html_e( 'How should we chat?', 'luma-lore-personalization' ); ?></legend>
			<label><input type="radio" name="contact_method" value="video" checked> <?php esc_html_e( 'Video call', 'luma-lore-personalization' ); ?></label>
			<label><input type="radio" name="contact_method" value="phone"> <?php esc_html_e( 'Phone call', 'luma-lore-personalization' ); ?></label>
		</fieldset>
		<div class="llp-grid">
			<p class="llp-field"><label for="llp-c-date"><?php esc_html_e( 'Date', 'luma-lore-personalization' ); ?> *</label><input id="llp-c-date" name="slot_date" type="date" required value="<?php echo esc_attr( $first ); ?>" min="<?php echo esc_attr( reset( $dates ) ); ?>" max="<?php echo esc_attr( end( $dates ) ); ?>" data-days="<?php echo esc_attr( implode( ',', (array) llp_setting( 'concierge_days' ) ) ); ?>"></p>
			<p class="llp-field"><label for="llp-c-time"><?php esc_html_e( 'Time (15 minutes)', 'luma-lore-personalization' ); ?> *</label><select id="llp-c-time" name="slot_time" required data-slots-url="<?php echo esc_url( rest_url( 'luma/v1/slots' ) ); ?>"><?php echo llp_options_html( $tlist ); ?></select></p>
		</div>
		<p class="llp-field"><label for="llp-c-notes"><?php esc_html_e( 'Tell us a little about them', 'luma-lore-personalization' ); ?></label><textarea id="llp-c-notes" name="notes" rows="4" maxlength="1500" placeholder="<?php esc_attr_e( 'What they love, a story you want to capture, a date that matters…', 'luma-lore-personalization' ); ?>"></textarea></p>
		<p class="llp-actions"><button class="button button--dark" type="submit"><?php esc_html_e( 'Book my free chat →', 'luma-lore-personalization' ); ?></button><small><?php printf( esc_html__( 'Times shown in %s. Free, no obligation.', 'luma-lore-personalization' ), esc_html( wp_timezone_string() ) ); ?></small></p>
		<?php echo llp_form_status( 'concierge' ); ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'luma_concierge_booking', 'llp_sc_concierge' );

function llp_rest_slots( WP_REST_Request $r ) {
	$date  = sanitize_text_field( (string) $r->get_param( 'date' ) );
	$times = array();
	foreach ( llp_free_times( $date ) as $t ) $times[] = array( 'value' => $t, 'label' => llp_format_time( $t ) );
	return rest_ensure_response( array( 'date' => $date, 'bookable' => in_array( $date, llp_concierge_dates(), true ), 'times' => $times ) );
}
add_action( 'rest_api_init', function () {
	register_rest_route( 'luma/v1', '/slots', array( 'methods' => 'GET', 'callback' => 'llp_rest_slots', 'permission_callback' => '__return_true', 'args' => array( 'date' => array( 'required' => true ) ) ) );
} );

/* ---------------------------------------------------------------- Newsletter */

function llp_sc_newsletter( $atts ) {
	$a = shortcode_atts( array( 'source' => 'footer', 'button' => __( 'Sign me up →', 'luma-lore-personalization' ), 'style' => 'line' ), $atts );
	$id = 'llp-n-' . wp_unique_id();
	$html  = llp_form_open( 'newsletter', 'email-form llp-newsletter llp-newsletter--' . sanitize_html_class( $a['style'] ) );
	$html .= '<input type="hidden" name="source" value="' . esc_attr( $a['source'] ) . '">';
	$html .= '<label class="screen-reader-text" for="' . esc_attr( $id ) . '">' . esc_html__( 'Email address', 'luma-lore-personalization' ) . '</label>';
	$html .= '<input id="' . esc_attr( $id ) . '" name="email" type="email" placeholder="' . esc_attr__( 'Your email address', 'luma-lore-personalization' ) . '" required autocomplete="email" value="' . esc_attr( llp_current_email() ) . '">';
	$html .= '<button type="submit">' . esc_html( $a['button'] ) . '</button>';
	$html .= llp_form_status( 'newsletter' ) . '</form>';
	return $html;
}
add_shortcode( 'luma_newsletter', 'llp_sc_newsletter' );

/* ---------------------------------------------------------------- Gift reminders */

function llp_month_options() {
	$m = array( '' => __( 'Month', 'luma-lore-personalization' ) );
	for ( $i = 1; $i <= 12; $i++ ) $m[ $i ] = date_i18n( 'F', mktime( 0, 0, 0, $i, 1, 2024 ) );
	return $m;
}

function llp_sc_reminder( $atts = array() ) {
	$a    = shortcode_atts( array( 'title' => '' ), $atts );
	$days = array( '' => __( 'Day', 'luma-lore-personalization' ) );
	for ( $i = 1; $i <= 31; $i++ ) $days[ $i ] = $i;
	$lead = array( 7 => __( '1 week before', 'luma-lore-personalization' ), 14 => __( '2 weeks before', 'luma-lore-personalization' ), 21 => __( '3 weeks before', 'luma-lore-personalization' ), 30 => __( 'A month before', 'luma-lore-personalization' ) );
	ob_start();
	echo llp_form_open( 'reminder', 'llp-card llp-reminder' );
	if ( $a['title'] ) echo '<h3 class="llp-card__title">' . esc_html( $a['title'] ) . '</h3>'; ?>
		<div class="llp-grid">
			<p class="llp-field"><label for="llp-r-recipient"><?php esc_html_e( 'Who is it for?', 'luma-lore-personalization' ); ?> *</label><input id="llp-r-recipient" name="recipient" required maxlength="120" placeholder="<?php esc_attr_e( 'Mum, Sam & Priya…', 'luma-lore-personalization' ); ?>"></p>
			<p class="llp-field"><label for="llp-r-occasion"><?php esc_html_e( 'Occasion', 'luma-lore-personalization' ); ?></label><select id="llp-r-occasion" name="occasion"><?php echo llp_options_html( llp_occasions(), 'birthday' ); ?></select></p>
			<p class="llp-field"><label for="llp-r-month"><?php esc_html_e( 'Month', 'luma-lore-personalization' ); ?> *</label><select id="llp-r-month" name="occ_month" required><?php echo llp_options_html( llp_month_options() ); ?></select></p>
			<p class="llp-field"><label for="llp-r-day"><?php esc_html_e( 'Day', 'luma-lore-personalization' ); ?> *</label><select id="llp-r-day" name="occ_day" required><?php echo llp_options_html( $days ); ?></select></p>
			<p class="llp-field"><label for="llp-r-lead"><?php esc_html_e( 'Remind me', 'luma-lore-personalization' ); ?></label><select id="llp-r-lead" name="days_before"><?php echo llp_options_html( $lead, (string) llp_setting( 'reminder_default' ) ); ?></select></p>
			<p class="llp-field"><label for="llp-r-email"><?php esc_html_e( 'Your email', 'luma-lore-personalization' ); ?> *</label><input id="llp-r-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( llp_current_email() ); ?>"></p>
		</div>
		<p class="llp-actions"><button class="button button--dark" type="submit"><?php esc_html_e( 'Remind me →', 'luma-lore-personalization' ); ?></button><small><?php esc_html_e( 'One email per occasion, every year. Unsubscribe in one click.', 'luma-lore-personalization' ); ?></small></p>
		<?php echo llp_form_status( 'reminder' ); ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'luma_reminder', 'llp_sc_reminder' );

/* ---------------------------------------------------------------- Contact */

function llp_contact_topics() {
	return array(
		'order'           => __( 'A question about my order', 'luma-lore-personalization' ),
		'personalization' => __( 'Help with personalization', 'luma-lore-personalization' ),
		'corporate'       => __( 'Corporate or bulk gifting', 'luma-lore-personalization' ),
		'press'           => __( 'Press & collaborations', 'luma-lore-personalization' ),
		'other'           => __( 'Something else', 'luma-lore-personalization' ),
	);
}

function llp_sc_contact() {
	ob_start();
	echo llp_form_open( 'contact', 'llp-card llp-contact' ); ?>
		<div class="llp-grid">
			<p class="llp-field"><label for="llp-m-name"><?php esc_html_e( 'Your name', 'luma-lore-personalization' ); ?> *</label><input id="llp-m-name" name="name" required maxlength="120" autocomplete="name" value="<?php echo esc_attr( llp_current_name() ); ?>"></p>
			<p class="llp-field"><label for="llp-m-email"><?php esc_html_e( 'Email', 'luma-lore-personalization' ); ?> *</label><input id="llp-m-email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( llp_current_email() ); ?>"></p>
			<p class="llp-field"><label for="llp-m-topic"><?php esc_html_e( 'Topic', 'luma-lore-personalization' ); ?></label><select id="llp-m-topic" name="topic"><?php echo llp_options_html( llp_contact_topics() ); ?></select></p>
			<p class="llp-field"><label for="llp-m-order"><?php esc_html_e( 'Order number (optional)', 'luma-lore-personalization' ); ?></label><input id="llp-m-order" name="order_ref" maxlength="40" inputmode="numeric"></p>
		</div>
		<p class="llp-field"><label for="llp-m-message"><?php esc_html_e( 'Message', 'luma-lore-personalization' ); ?> *</label><textarea id="llp-m-message" name="message" rows="6" required maxlength="4000"></textarea></p>
		<p class="llp-actions"><button class="button button--dark" type="submit"><?php esc_html_e( 'Send message →', 'luma-lore-personalization' ); ?></button></p>
		<?php echo llp_form_status( 'contact' ); ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'luma_contact', 'llp_sc_contact' );

/* ---------------------------------------------------------------- Shared handler */

function llp_field( $key, $max = 190 ) {
	$v = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	return function_exists( 'mb_substr' ) ? mb_substr( $v, 0, $max ) : substr( $v, 0, $max );
}

function llp_textarea( $key, $max = 4000 ) {
	$v = isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';
	return function_exists( 'mb_substr' ) ? mb_substr( $v, 0, $max ) : substr( $v, 0, $max );
}

function llp_handle_form() {
	$form    = isset( $_POST['llp_form'] ) ? sanitize_key( $_POST['llp_form'] ) : '';
	$allowed = array( 'concierge', 'newsletter', 'reminder', 'contact' );
	$result  = array( 'code' => 'error' );

	if ( ! in_array( $form, $allowed, true ) ) {
		$result = array( 'code' => 'error' );
	} elseif ( ! isset( $_POST['_llp_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_llp_nonce'] ) ), 'llp_form_' . $form ) ) {
		$result = array( 'code' => 'bad_nonce' );
	} elseif ( ! empty( $_POST['llp_website'] ) ) {
		$result = array( 'code' => 'ok_' . $form ); // Pretend success to bots, store nothing.
		if ( 'newsletter' === $form ) $result['arg'] = llp_setting( 'welcome_coupon' );
	} elseif ( ! llp_rate_ok( $form, 'newsletter' === $form ? 8 : 5 ) ) {
		$result = array( 'code' => 'rate' );
	} else {
		$result = call_user_func( 'llp_process_' . $form );
	}

	$code = $result['code'];
	$arg  = isset( $result['arg'] ) ? $result['arg'] : '';
	$ok   = 0 === strpos( $code, 'ok_' ) || 0 === strpos( $code, 'dup_' );

	if ( wp_doing_ajax() ) {
		wp_send_json( array( 'success' => $ok, 'code' => $code, 'message' => llp_message( $code, $arg ) ), $ok ? 200 : 400 );
	}
	$anchor = isset( $_POST['llp_anchor'] ) ? '#' . sanitize_html_class( wp_unslash( $_POST['llp_anchor'] ) ) : '';
	wp_safe_redirect( add_query_arg( array( 'llp_form' => $form, 'llp_code' => $code ), llp_back_url() ) . $anchor );
	exit;
}
add_action( 'admin_post_llp_form', 'llp_handle_form' );
add_action( 'admin_post_nopriv_llp_form', 'llp_handle_form' );
add_action( 'wp_ajax_llp_form', 'llp_handle_form' );
add_action( 'wp_ajax_nopriv_llp_form', 'llp_handle_form' );

function llp_process_concierge() {
	global $wpdb;
	$name  = llp_field( 'name', 120 );
	$email = sanitize_email( llp_field( 'email' ) );
	$rec   = llp_field( 'recipient', 120 );
	$date  = llp_field( 'slot_date', 10 );
	$time  = llp_field( 'slot_time', 5 );
	if ( ! $name || ! $rec ) return array( 'code' => 'missing' );
	if ( ! is_email( $email ) ) return array( 'code' => 'bad_email' );
	if ( ! in_array( $date, llp_concierge_dates(), true ) || ! in_array( $time, llp_concierge_times(), true ) ) return array( 'code' => 'bad_slot' );

	$occ    = llp_field( 'occasion', 40 );
	$method = 'phone' === llp_field( 'contact_method', 10 ) ? 'phone' : 'video';
	$budget = llp_field( 'budget', 30 );
	$table  = llp_table( 'consultations' );

	// Serialise bookings for this slot so two visitors can't take the same time.
	$lock = 'llp_slot_' . md5( $date . $time );
	$wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 5)', $lock ) );
	$taken = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE slot_date=%s AND slot_time=%s AND status IN ('pending','confirmed')", $date, $time . ':00' ) );
	if ( $taken ) {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		return array( 'code' => 'taken' );
	}
	$token = llp_token();
	$ok    = $wpdb->insert( $table, array(
		'created_at'     => llp_now(),
		'user_id'        => get_current_user_id(),
		'name'           => $name,
		'email'          => $email,
		'phone'          => llp_field( 'phone', 40 ),
		'recipient'      => $rec,
		'occasion'       => array_key_exists( $occ, llp_occasions() ) ? $occ : 'other',
		'budget'         => $budget,
		'contact_method' => $method,
		'slot_date'      => $date,
		'slot_time'      => $time . ':00',
		'notes'          => llp_textarea( 'notes', 1500 ),
		'status'         => 'pending',
		'admin_note'     => '',
		'token'          => $token,
	) );
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	if ( ! $ok ) return array( 'code' => 'error' );

	$when = llp_format_date( $date ) . ' at ' . llp_format_time( $time );
	llp_mail( $email, __( 'Your Gift Concierge chat is booked', 'luma-lore-personalization' ), array(
		sprintf( 'Hi %s,', $name ),
		'',
		sprintf( 'Your free 15-minute Gift Concierge %s chat is booked for %s.', 'phone' === $method ? 'phone' : 'video', $when ),
		sprintf( 'We will come ready with a few ideas for %s.', $rec ),
		'phone' === $method ? 'We will call the number you gave us.' : 'We will email your video link the morning of your chat.',
		'',
		'Need to change it? Reply to this email, or manage it from your account: ' . wc_get_account_endpoint_url( 'concierge-chats' ),
	) );
	llp_mail( llp_notify_email(), sprintf( 'New concierge booking: %s, %s', $name, $when ), array(
		"Name: $name", "Email: $email", 'Phone: ' . llp_field( 'phone', 40 ), "For: $rec", 'Occasion: ' . llp_occasion_label( $occ ), "Budget: $budget", "Method: $method", "When: $when", '', llp_textarea( 'notes', 1500 ), '', admin_url( 'admin.php?page=llp-concierge' ),
	), $email );
	return array( 'code' => 'ok_concierge' );
}

function llp_process_newsletter() {
	global $wpdb;
	$email = sanitize_email( llp_field( 'email' ) );
	if ( ! is_email( $email ) ) return array( 'code' => 'bad_email' );
	$table  = llp_table( 'subscribers' );
	$coupon = llp_setting( 'welcome_coupon' );
	$row    = $wpdb->get_row( $wpdb->prepare( "SELECT id,status FROM $table WHERE email=%s", $email ) );
	if ( $row && 'subscribed' === $row->status ) return array( 'code' => 'dup_newsletter' );
	if ( $row ) {
		$wpdb->update( $table, array( 'status' => 'subscribed', 'unsubscribed_at' => null ), array( 'id' => $row->id ) );
	} else {
		$wpdb->insert( $table, array( 'created_at' => llp_now(), 'email' => $email, 'name' => llp_field( 'name', 120 ), 'source' => llp_field( 'source', 40 ) ?: 'site', 'status' => 'subscribed', 'coupon' => $coupon ) );
	}
	llp_mail( $email, __( 'Welcome to Luma & Lore — here’s 10% off', 'luma-lore-personalization' ), array(
		'Thank you for joining us.',
		'',
		sprintf( 'Use code %s at checkout for 10%% off your first order.', $coupon ),
		'We send gift reminders and new keepsakes — only when it is useful.',
		'',
		'Unsubscribe any time: ' . llp_unsubscribe_url( $email ),
	) );
	return array( 'code' => 'ok_newsletter', 'arg' => $coupon );
}

function llp_process_reminder() {
	global $wpdb;
	$email = sanitize_email( llp_field( 'email' ) );
	$rec   = llp_field( 'recipient', 120 );
	$m     = (int) llp_field( 'occ_month', 2 );
	$d     = (int) llp_field( 'occ_day', 2 );
	if ( ! $rec || ! $m || ! $d ) return array( 'code' => 'missing' );
	if ( ! is_email( $email ) ) return array( 'code' => 'bad_email' );
	if ( ! checkdate( $m, $d, 2024 ) ) return array( 'code' => 'bad_date' ); // 2024 is a leap year, so Feb 29 is allowed.
	$before = (int) llp_field( 'days_before', 3 );
	if ( ! in_array( $before, array( 7, 14, 21, 30 ), true ) ) $before = 14;
	$occ = llp_field( 'occasion', 40 );
	$wpdb->insert( llp_table( 'reminders' ), array(
		'created_at'  => llp_now(),
		'user_id'     => get_current_user_id(),
		'email'       => $email,
		'name'        => llp_current_name(),
		'recipient'   => $rec,
		'occasion'    => array_key_exists( $occ, llp_occasions() ) ? $occ : 'other',
		'occ_month'   => $m,
		'occ_day'     => $d,
		'days_before' => $before,
		'status'      => 'active',
		'token'       => llp_token(),
	) );
	return array( 'code' => $wpdb->insert_id ? 'ok_reminder' : 'error' );
}

function llp_process_contact() {
	global $wpdb;
	$name  = llp_field( 'name', 120 );
	$email = sanitize_email( llp_field( 'email' ) );
	$msg   = llp_textarea( 'message' );
	if ( ! $name || ! $msg ) return array( 'code' => 'missing' );
	if ( ! is_email( $email ) ) return array( 'code' => 'bad_email' );
	$topic = llp_field( 'topic', 40 );
	if ( ! array_key_exists( $topic, llp_contact_topics() ) ) $topic = 'other';
	$wpdb->insert( llp_table( 'messages' ), array(
		'created_at' => llp_now(),
		'user_id'    => get_current_user_id(),
		'name'       => $name,
		'email'      => $email,
		'topic'      => $topic,
		'order_ref'  => llp_field( 'order_ref', 40 ),
		'message'    => $msg,
		'status'     => 'new',
		'ip_hash'    => llp_ip_hash(),
	) );
	if ( ! $wpdb->insert_id ) return array( 'code' => 'error' );
	$topics = llp_contact_topics();
	llp_mail( llp_notify_email(), sprintf( 'New message from %s: %s', $name, $topics[ $topic ] ), array( "From: $name <$email>", 'Order: ' . llp_field( 'order_ref', 40 ), '', $msg, '', admin_url( 'admin.php?page=llp-messages' ) ), $email );
	return array( 'code' => 'ok_contact' );
}

/* ---------------------------------------------------------------- Unsubscribe links */

function llp_sig( $value ) {
	return substr( hash_hmac( 'sha256', strtolower( $value ), wp_salt( 'auth' ) ), 0, 24 );
}

function llp_unsubscribe_url( $email ) {
	return add_query_arg( array( 'llp_unsub' => rawurlencode( $email ), 'sig' => llp_sig( $email ) ), home_url( '/' ) );
}

function llp_handle_unsubscribe() {
	global $wpdb;
	if ( isset( $_GET['llp_unsub'], $_GET['sig'] ) ) {
		$email = sanitize_email( rawurldecode( wp_unslash( $_GET['llp_unsub'] ) ) );
		if ( $email && hash_equals( llp_sig( $email ), sanitize_text_field( wp_unslash( $_GET['sig'] ) ) ) ) {
			$wpdb->update( llp_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => llp_now() ), array( 'email' => $email ) );
			$GLOBALS['llp_flash'] = __( 'You’ve been unsubscribed. We’re sorry to see you go.', 'luma-lore-personalization' );
		}
	}
	if ( isset( $_GET['llp_stop_reminder'] ) ) {
		$token = preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['llp_stop_reminder'] ) );
		if ( 32 === strlen( $token ) && $wpdb->update( llp_table( 'reminders' ), array( 'status' => 'stopped' ), array( 'token' => $token ) ) ) {
			$GLOBALS['llp_flash'] = __( 'That reminder is switched off.', 'luma-lore-personalization' );
		}
	}
}
add_action( 'template_redirect', 'llp_handle_unsubscribe' );

function llp_print_flash() {
	if ( ! empty( $GLOBALS['llp_flash'] ) ) echo '<div class="llp-flash" role="status">' . esc_html( $GLOBALS['llp_flash'] ) . '</div>';
}
add_action( 'wp_body_open', 'llp_print_flash', 20 );
