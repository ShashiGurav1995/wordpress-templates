<?php
/**
 * Refill reminders.
 *
 * Shoppers can ask to be emailed when a product is likely to be running low:
 * from the product page ("Remind me to refill") or with a checkbox at
 * checkout, which creates one reminder per refillable item once the order is
 * paid. A daily cron job sends due reminders; each email has one-click
 * "snooze 2 weeks" and "stop" links keyed by a random token.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_reminder_intervals() {
	return array(
		30 => 'Every 30 days',
		45 => 'Every 45 days',
		60 => 'Every 60 days',
		90 => 'Every 90 days',
	);
}

function morrow_reminder_statuses() {
	return array(
		'active'  => 'Active',
		'paused'  => 'Paused',
		'stopped' => 'Stopped',
	);
}

/** Suggested refill interval for a product (days), or 0 when it isn't refillable. */
function morrow_product_refill_days( $product_id ) {
	$days = (int) get_post_meta( $product_id, '_morrow_refill_days', true );
	return $days > 0 ? $days : 0;
}

function morrow_reminder_get( $id ) {
	global $wpdb;
	$t = morrow_table( 'refill_reminders' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

/**
 * Create (or re-activate) a reminder for email + product. One active row per
 * email/product pair: asking again just updates the interval.
 *
 * @return array|WP_Error
 */
function morrow_reminder_create( $email, $product_id, $interval, $source = 'product', $user_id = 0 ) {
	global $wpdb;
	$t        = morrow_table( 'refill_reminders' );
	$email    = sanitize_email( $email );
	$interval = (int) $interval;
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'email', 'Please enter a valid email address.' );
	}
	$product = wc_get_product( $product_id );
	if ( ! $product || 'publish' !== $product->get_status() ) {
		return new WP_Error( 'product', 'That product is not available for reminders.' );
	}
	if ( ! isset( morrow_reminder_intervals()[ $interval ] ) ) {
		$interval = 45;
	}
	$next = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+' . $interval . ' days' )->format( 'Y-m-d' );

	$existing = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE email = %s AND product_id = %d ORDER BY id DESC LIMIT 1", $email, $product_id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $existing ) {
		$wpdb->update(
			$t,
			array(
				'interval_days' => $interval,
				'next_send'     => $next,
				'status'        => 'active',
				'user_id'       => $user_id ? $user_id : (int) $existing['user_id'],
			),
			array( 'id' => (int) $existing['id'] )
		);
		return morrow_reminder_get( (int) $existing['id'] );
	}
	$wpdb->insert(
		$t,
		array(
			'token'         => wp_generate_password( 32, false, false ),
			'email'         => $email,
			'user_id'       => (int) $user_id,
			'product_id'    => (int) $product_id,
			'interval_days' => $interval,
			'next_send'     => $next,
			'status'        => 'active',
			'source'        => sanitize_key( $source ),
			'created_at'    => current_time( 'mysql' ),
		)
	);
	return morrow_reminder_get( (int) $wpdb->insert_id );
}

/* ------------------------------------------------------- Product page form */

function morrow_reminder_form() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$days = morrow_product_refill_days( $product->get_id() );
	if ( ! $days ) {
		return;
	}
	$user  = wp_get_current_user();
	$state = morrow_form_state( 'reminder' );
	$done  = isset( $_GET['reminder'] ) && 'set' === $_GET['reminder']; // phpcs:ignore WordPress.Security.NonceVerification
	$pick  = (int) morrow_old( 'reminder', 'interval', isset( morrow_reminder_intervals()[ $days ] ) ? $days : 45 );

	echo '<div class="mb-reminder" id="refill-reminder">';
	if ( $done ) {
		echo '<div class="mb-alert mb-alert--success" role="status"><strong>Reminder set.</strong> We will email you when it is time to refill. You can change or stop it from any reminder email' . ( $user->exists() ? ' or from your account' : '' ) . '.</div>';
	}
	echo morrow_form_errors_html( 'reminder' ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<details' . ( $state['errors'] ? ' open' : '' ) . '><summary><span aria-hidden="true">↻</span> Remind me to refill <small>Usually lasts about ' . (int) $days . ' days</small></summary>';
	echo '<form method="post" class="mb-form mb-reminder-form" action="' . esc_url( get_permalink( $product->get_id() ) ) . '#refill-reminder">';
	wp_nonce_field( 'morrow_reminder', 'morrow_reminder_nonce' );
	echo morrow_honeypot_field(); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<input type="hidden" name="mb_product_id" value="' . (int) $product->get_id() . '">';
	echo '<label class="screen-reader-text" for="mb_reminder_email">Email</label><input id="mb_reminder_email" type="email" name="mb_email" required placeholder="Your email" value="' . esc_attr( morrow_old( 'reminder', 'email', $user->exists() ? $user->user_email : '' ) ) . '">';
	echo '<label class="screen-reader-text" for="mb_reminder_interval">How often</label><select id="mb_reminder_interval" name="mb_interval">';
	foreach ( morrow_reminder_intervals() as $n => $label ) {
		echo '<option value="' . (int) $n . '"' . selected( $pick, $n, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select><button type="submit" class="button" name="morrow_reminder_submit" value="1">Set reminder</button>';
	echo '</form><p class="mb-small">One short email when it is time, nothing else. Stop any time.</p></details></div>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'morrow_reminder_form' );

function morrow_handle_reminder_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['morrow_reminder_submit'] ) ) {
		return;
	}
	$input = array(
		'email'    => morrow_post( 'mb_email' ),
		'interval' => (int) morrow_post( 'mb_interval' ),
	);
	if ( empty( $_POST['morrow_reminder_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morrow_reminder_nonce'] ) ), 'morrow_reminder' ) ) {
		morrow_form_state( 'reminder', array( 'Your session expired. Please try again.' ), $input );
		return;
	}
	if ( morrow_is_spam() ) {
		morrow_redirect_back( array( 'reminder' => 'set' ), 'refill-reminder' );
	}
	if ( morrow_throttled( 'reminder', 10 ) ) {
		morrow_form_state( 'reminder', array( 'Too many requests. Please wait a few minutes.' ), $input );
		return;
	}
	$product_id = absint( morrow_post( 'mb_product_id' ) );
	if ( ! morrow_product_refill_days( $product_id ) ) {
		morrow_form_state( 'reminder', array( 'Reminders are not available for this product.' ), $input );
		return;
	}
	$r = morrow_reminder_create( $input['email'], $product_id, $input['interval'], 'product', get_current_user_id() );
	if ( is_wp_error( $r ) ) {
		morrow_form_state( 'reminder', array( $r->get_error_message() ), $input );
		return;
	}
	morrow_redirect_back( array( 'reminder' => 'set' ), 'refill-reminder' );
}
add_action( 'template_redirect', 'morrow_handle_reminder_post' );

/* ------------------------------------------------------------ Checkout opt-in */

function morrow_cart_has_refillables() {
	if ( ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( morrow_product_refill_days( $item['product_id'] ) ) {
			return true;
		}
	}
	return false;
}

function morrow_checkout_reminder_field() {
	if ( ! morrow_cart_has_refillables() ) {
		return;
	}
	echo '<p class="form-row mb-checkout-optin"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="morrow_refill_optin" value="1" checked> <span>Email me when it is time to refill these products</span></label></p>';
}
add_action( 'woocommerce_review_order_before_submit', 'morrow_checkout_reminder_field' );

function morrow_checkout_save_optin( $order ) {
	if ( ! empty( $_POST['morrow_refill_optin'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$order->update_meta_data( '_morrow_refill_optin', 'yes' );
	}
}
add_action( 'woocommerce_checkout_create_order', 'morrow_checkout_save_optin' );

/** Once an opted-in order is paid (processing/completed), create its reminders. */
function morrow_order_create_reminders( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || 'yes' !== $order->get_meta( '_morrow_refill_optin' ) || $order->get_meta( '_morrow_reminders_created' ) ) {
		return;
	}
	$made = 0;
	foreach ( $order->get_items() as $item ) {
		$days = morrow_product_refill_days( $item->get_product_id() );
		if ( $days ) {
			$r = morrow_reminder_create( $order->get_billing_email(), $item->get_product_id(), $days, 'order', $order->get_customer_id() );
			if ( ! is_wp_error( $r ) ) {
				++$made;
			}
		}
	}
	$order->update_meta_data( '_morrow_reminders_created', $made );
	$order->save();
	if ( $made ) {
		$order->add_order_note( sprintf( 'Created %d refill reminder(s) for the customer.', $made ) );
	}
}
add_action( 'woocommerce_order_status_processing', 'morrow_order_create_reminders' );
add_action( 'woocommerce_order_status_completed', 'morrow_order_create_reminders' );

/* ------------------------------------------------------------------ Sending */

function morrow_reminder_links( $r ) {
	$base = home_url( '/' );
	return array(
		'snooze' => add_query_arg( array( 'morrow_reminder' => $r['token'], 'do' => 'snooze' ), $base ),
		'stop'   => add_query_arg( array( 'morrow_reminder' => $r['token'], 'do' => 'stop' ), $base ),
	);
}

function morrow_reminder_send( $r ) {
	$product = wc_get_product( $r['product_id'] );
	if ( ! $product ) {
		return false;
	}
	$links = morrow_reminder_links( $r );
	$add   = add_query_arg( 'add-to-cart', $product->get_id(), wc_get_cart_url() );
	$body  = '<p>Hello! It has been about ' . (int) $r['interval_days'] . ' days, so your <b>' . esc_html( $product->get_name() ) . '</b> may be running low.</p>'
		. '<p><a href="' . esc_url( $add ) . '" style="display:inline-block;background:#18423c;color:#fff;padding:12px 18px;text-decoration:none;font-weight:bold">Add a refill to my bag</a></p>'
		. '<p>Currently ' . wp_kses_post( $product->get_price_html() ) . ' · <a href="' . esc_url( get_permalink( $product->get_id() ) ) . '">View product</a></p>'
		. '<p style="font-size:12px;color:#666">Still plenty left? <a href="' . esc_url( $links['snooze'] ) . '">Remind me in 2 weeks</a> · <a href="' . esc_url( $links['stop'] ) . '">Stop these reminders</a></p>';
	return morrow_mail( $r['email'], 'Time to refill your ' . $product->get_name() . '?', 'Running low?', $body, morrow_store_email() );
}

/** Daily cron: send due reminders and move each one to its next date. */
function morrow_send_due_reminders() {
	global $wpdb;
	$t     = morrow_table( 'refill_reminders' );
	$today = current_time( 'Y-m-d' );
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE status = 'active' AND next_send <= %s ORDER BY next_send ASC LIMIT 200", $today ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$sent  = 0;
	foreach ( $rows as $r ) {
		morrow_reminder_send( $r );
		$next = ( new DateTimeImmutable( $today, wp_timezone() ) )->modify( '+' . (int) $r['interval_days'] . ' days' )->format( 'Y-m-d' );
		$wpdb->update(
			$t,
			array(
				'last_sent'  => current_time( 'mysql' ),
				'times_sent' => (int) $r['times_sent'] + 1,
				'next_send'  => $next,
			),
			array( 'id' => (int) $r['id'] )
		);
		++$sent;
	}
	update_option( 'morrow_reminders_last_run', array( 'time' => current_time( 'mysql' ), 'sent' => $sent ), false );
	return $sent;
}
add_action( 'morrow_send_refill_reminders', 'morrow_send_due_reminders' );

/** Re-schedule the cron event if it went missing (e.g. after a migration). */
function morrow_reminder_ensure_cron() {
	if ( ! wp_next_scheduled( 'morrow_send_refill_reminders' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 09:00' ), 'daily', 'morrow_send_refill_reminders' );
	}
}
add_action( 'admin_init', 'morrow_reminder_ensure_cron' );

/* ------------------------------------------------- One-click email links */

function morrow_handle_reminder_link() {
	if ( empty( $_GET['morrow_reminder'] ) || empty( $_GET['do'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$t     = morrow_table( 'refill_reminders' );
	$token = preg_replace( '/[^A-Za-z0-9]/', '', sanitize_text_field( wp_unslash( $_GET['morrow_reminder'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$do    = sanitize_key( wp_unslash( $_GET['do'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$r     = $token ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE token = %s", $token ), ARRAY_A ) : null; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$note  = 'invalid';
	if ( $r && 'stop' === $do ) {
		$wpdb->update( $t, array( 'status' => 'stopped' ), array( 'id' => (int) $r['id'] ) );
		$note = 'stopped';
	} elseif ( $r && 'snooze' === $do ) {
		$next = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+14 days' )->format( 'Y-m-d' );
		$wpdb->update( $t, array( 'next_send' => $next, 'status' => 'active' ), array( 'id' => (int) $r['id'] ) );
		$note = 'snoozed';
	}
	wp_safe_redirect( add_query_arg( 'mb_notice', 'reminder-' . $note, home_url( '/' ) ) );
	exit;
}
add_action( 'template_redirect', 'morrow_handle_reminder_link', 5 );

/** Small site-wide banner for one-click actions (reminder links, newsletter). */
function morrow_notice_banner() {
	if ( empty( $_GET['mb_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$messages = array(
		'reminder-stopped' => 'Done: that refill reminder has been stopped.',
		'reminder-snoozed' => 'Got it: we will remind you again in two weeks.',
		'reminder-invalid' => 'That reminder link has expired or was already used.',
		'unsubscribed'     => 'You have been unsubscribed from Morrow notes.',
		'unsub-invalid'    => 'That unsubscribe link is not valid.',
	);
	$key = sanitize_key( wp_unslash( $_GET['mb_notice'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( $messages[ $key ] ) ) {
		echo '<div class="mb-banner" role="status"><div class="wrap">' . esc_html( $messages[ $key ] ) . '</div></div>';
	}
}
add_action( 'wp_body_open', 'morrow_notice_banner' );
