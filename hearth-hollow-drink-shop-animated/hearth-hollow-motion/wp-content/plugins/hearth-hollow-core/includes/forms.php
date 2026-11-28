<?php
/**
 * Front-end forms: newsletter, tasting-table booking, subscription builder, contact.
 *
 * Every form posts to admin-post.php (works without JS) and is progressively
 * enhanced to admin-ajax.php by assets/hh-core.js. Both paths run hh_process_form().
 */
if ( ! defined( 'ABSPATH' ) ) exit;

const HH_FORM_TYPES = array( 'newsletter', 'booking', 'subscription', 'contact' );

/* ------------------------------------------------------------------ *
 * Settings
 * ------------------------------------------------------------------ */

function hh_booking_settings() {
	$defaults = array(
		'days'      => array( 2, 3, 4, 5, 6 ),              // ISO weekday: Tue–Sat.
		'times'     => array( '10:00', '11:30', '14:00', '16:00' ),
		'capacity'  => 2,                                   // Bookings per slot.
		'lead_days' => 1,
		'horizon'   => 21,
	);
	$saved = get_option( 'hearth_hollow_booking_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
}

/** Available booking slots: [ 'Y-m-d' => [ 'H:i' => remaining ] ]. */
function hh_booking_slots() {
	global $wpdb;
	$s     = hh_booking_settings();
	$tz    = wp_timezone();
	$start = new DateTimeImmutable( 'today', $tz );
	$end   = $start->modify( '+' . (int) $s['horizon'] . ' days' );

	$taken = array();
	$rows  = $wpdb->get_results( $wpdb->prepare(
		'SELECT session_date, session_time, COUNT(*) n FROM ' . hh_table( 'bookings' ) . " WHERE status IN ('pending','confirmed') AND session_date BETWEEN %s AND %s GROUP BY session_date, session_time",
		$start->format( 'Y-m-d' ),
		$end->format( 'Y-m-d' )
	) );
	foreach ( (array) $rows as $r ) {
		$taken[ $r->session_date ][ $r->session_time ] = (int) $r->n;
	}

	$slots = array();
	for ( $d = $start->modify( '+' . (int) $s['lead_days'] . ' days' ); $d <= $end; $d = $d->modify( '+1 day' ) ) {
		if ( ! in_array( (int) $d->format( 'N' ), array_map( 'intval', (array) $s['days'] ), true ) ) continue;
		$key = $d->format( 'Y-m-d' );
		foreach ( (array) $s['times'] as $t ) {
			$left = (int) $s['capacity'] - ( isset( $taken[ $key ][ $t ] ) ? $taken[ $key ][ $t ] : 0 );
			if ( $left > 0 ) $slots[ $key ][ $t ] = $left;
		}
	}
	return $slots;
}

/** Products a subscription can include, grouped by plan. */
function hh_subscription_products( $plan = 'both' ) {
	if ( ! function_exists( 'wc_get_products' ) ) return array();
	$cats = array( 'coffee' => array( 'coffee' ), 'tea' => array( 'tea', 'matcha' ), 'both' => array( 'coffee', 'tea', 'matcha' ) );
	return wc_get_products( array(
		'status'       => 'publish',
		'limit'        => -1,
		'category'     => isset( $cats[ $plan ] ) ? $cats[ $plan ] : $cats['both'],
		'stock_status' => 'instock',
		'orderby'      => 'title',
		'order'        => 'ASC',
	) );
}

function hh_subscription_quote( array $product_ids, $qty ) {
	$total = 0.0;
	foreach ( $product_ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p ) $total += (float) $p->get_price();
	}
	$discount = count( $product_ids ) >= 2 ? 15 : 10;
	return array(
		'discount' => $discount,
		'price'    => round( $total * max( 1, (int) $qty ) * ( 100 - $discount ) / 100, 2 ),
	);
}

/* ------------------------------------------------------------------ *
 * Shared helpers
 * ------------------------------------------------------------------ */

function hh_mail( $to, $subject, $heading, $html ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer = WC()->mailer();
		return $mailer->send( $to, $subject, $mailer->wrap_message( $heading, $html ), array( 'Content-Type: text/html; charset=UTF-8' ) );
	}
	return wp_mail( $to, $subject, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

function hh_admin_mail( $subject, $html ) {
	return hh_mail( get_option( 'admin_email' ), '[' . wp_specialchars_decode( get_bloginfo( 'name' ) ) . '] ' . $subject, $subject, $html );
}

function hh_rows_html( array $rows ) {
	$out = '<table cellpadding="6" style="border-collapse:collapse">';
	foreach ( $rows as $k => $v ) $out .= '<tr><th align="left" style="border-bottom:1px solid #eee">' . esc_html( $k ) . '</th><td style="border-bottom:1px solid #eee">' . nl2br( esc_html( $v ) ) . '</td></tr>';
	return $out . '</table>';
}

function hh_rate_limited( $type ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'hh_rl_' . md5( $type . '|' . $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 6 ) return true;
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );
	return false;
}

function hh_post( $key, $default = '' ) {
	return isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : $default; // phpcs:ignore WordPress.Security.NonceVerification
}

function hh_format_slot( $date, $time ) {
	$ts = strtotime( $date . ' ' . $time );
	return wp_date( 'l j F', $ts, new DateTimeZone( 'UTC' ) ) . ' · ' . wp_date( get_option( 'time_format' ), $ts, new DateTimeZone( 'UTC' ) );
}

/* ------------------------------------------------------------------ *
 * Processing
 * ------------------------------------------------------------------ */

/** @return array{ok:bool,message:string,errors:array,values:array} */
function hh_process_form() {
	$type = sanitize_key( hh_post( 'hh_form' ) );
	$res  = array( 'ok' => false, 'message' => '', 'errors' => array(), 'values' => array(), 'type' => $type );

	if ( ! in_array( $type, HH_FORM_TYPES, true ) ) {
		$res['message'] = __( 'Unknown form.', 'hearth-hollow-core' );
		return $res;
	}
	if ( ! wp_verify_nonce( hh_post( '_hh_nonce' ), 'hh_form_' . $type ) ) {
		$res['message'] = __( 'Your session expired. Please refresh the page and try again.', 'hearth-hollow-core' );
		return $res;
	}
	if ( '' !== trim( (string) hh_post( 'hh_website' ) ) ) { // Honeypot: pretend success.
		$res['ok']      = true;
		$res['message'] = __( 'Thank you!', 'hearth-hollow-core' );
		return $res;
	}
	if ( hh_rate_limited( $type ) ) {
		$res['message'] = __( 'That was a lot of requests in a short time. Please wait a few minutes and try again.', 'hearth-hollow-core' );
		return $res;
	}

	$fn  = 'hh_process_' . $type;
	$out = $fn();
	return array_merge( $res, $out );
}

function hh_process_newsletter() {
	global $wpdb;
	$email = sanitize_email( hh_post( 'email' ) );
	if ( ! is_email( $email ) ) {
		return array( 'errors' => array( 'email' => __( 'Please enter a valid email address.', 'hearth-hollow-core' ) ), 'message' => __( 'Please check your email address.', 'hearth-hollow-core' ), 'values' => array( 'email' => $email ) );
	}
	$now      = current_time( 'mysql' );
	$code     = get_option( 'hearth_hollow_welcome_coupon', 'WELCOME10' );
	$existing = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . hh_table( 'subscribers' ) . ' WHERE email = %s', $email ) );

	if ( $existing && 'subscribed' === $existing->status ) {
		return array( 'ok' => true, 'message' => sprintf( __( 'You are already on the list. Your welcome code is %s.', 'hearth-hollow-core' ), $code ) );
	}
	if ( $existing ) {
		$wpdb->update( hh_table( 'subscribers' ), array( 'status' => 'subscribed', 'updated_at' => $now ), array( 'id' => $existing->id ) );
	} else {
		$wpdb->insert( hh_table( 'subscribers' ), array(
			'email' => $email, 'name' => sanitize_text_field( hh_post( 'name' ) ), 'source' => sanitize_key( hh_post( 'source', 'newsletter' ) ) ?: 'newsletter',
			'status' => 'subscribed', 'coupon_code' => $code, 'created_at' => $now, 'updated_at' => $now,
		) );
	}
	hh_mail( $email, __( 'Welcome to the roastery notes', 'hearth-hollow-core' ), __( 'Good things, freshly shared', 'hearth-hollow-core' ),
		'<p>' . esc_html__( 'Thanks for joining us. Expect new arrivals, brewing tips and the odd limited lot. No daily noise, promise.', 'hearth-hollow-core' ) . '</p><p>' . sprintf( esc_html__( 'Use code %s for 10%% off your first order.', 'hearth-hollow-core' ), '<strong>' . esc_html( $code ) . '</strong>' ) . '</p>' );
	return array( 'ok' => true, 'message' => sprintf( __( 'You are in! Use code %s for 10%% off your first order.', 'hearth-hollow-core' ), $code ) );
}

function hh_process_booking() {
	global $wpdb;
	$v = array(
		'name'        => sanitize_text_field( hh_post( 'name' ) ),
		'email'       => sanitize_email( hh_post( 'email' ) ),
		'phone'       => sanitize_text_field( hh_post( 'phone' ) ),
		'slot'        => sanitize_text_field( hh_post( 'slot' ) ),
		'format'      => sanitize_key( hh_post( 'format', 'in-person' ) ),
		'guests'      => absint( hh_post( 'guests', 1 ) ),
		'preferences' => sanitize_textarea_field( hh_post( 'preferences' ) ),
	);
	$e = array();
	if ( '' === $v['name'] ) $e['name'] = __( 'Please tell us your name.', 'hearth-hollow-core' );
	if ( ! is_email( $v['email'] ) ) $e['email'] = __( 'Please enter a valid email address.', 'hearth-hollow-core' );
	if ( ! in_array( $v['format'], array( 'in-person', 'phone' ), true ) ) $v['format'] = 'in-person';
	if ( 'phone' === $v['format'] && strlen( preg_replace( '/\D/', '', $v['phone'] ) ) < 7 ) $e['phone'] = __( 'We need a phone number to call you.', 'hearth-hollow-core' );
	$v['guests'] = 'phone' === $v['format'] ? 1 : min( 4, max( 1, $v['guests'] ) );

	$parts = explode( ' ', $v['slot'] );
	$slots = hh_booking_slots();
	if ( 2 !== count( $parts ) || empty( $slots[ $parts[0] ][ $parts[1] ] ) ) {
		$e['slot'] = __( 'That time is no longer available. Please choose another.', 'hearth-hollow-core' );
	}
	if ( $e ) return array( 'errors' => $e, 'message' => __( 'Please check the highlighted fields.', 'hearth-hollow-core' ), 'values' => $v );

	$wpdb->insert( hh_table( 'bookings' ), array(
		'user_id' => get_current_user_id(), 'name' => $v['name'], 'email' => $v['email'], 'phone' => $v['phone'],
		'session_date' => $parts[0], 'session_time' => $parts[1], 'format' => $v['format'], 'guests' => $v['guests'],
		'preferences' => $v['preferences'], 'status' => 'pending', 'created_at' => current_time( 'mysql' ),
	) );
	$id   = (int) $wpdb->insert_id;
	$when = hh_format_slot( $parts[0], $parts[1] );
	$rows = array( 'Reference' => 'T-' . $id, 'When' => $when, 'Format' => 'phone' === $v['format'] ? 'Phone call' : 'At the roastery', 'Guests' => $v['guests'], 'Name' => $v['name'], 'Email' => $v['email'], 'Phone' => $v['phone'], 'Notes' => $v['preferences'] );

	hh_mail( $v['email'], __( 'Your tasting is requested', 'hearth-hollow-core' ), __( 'See you at the tasting table', 'hearth-hollow-core' ), '<p>' . esc_html__( 'Thanks! We have held this time for you and will confirm by email shortly.', 'hearth-hollow-core' ) . '</p>' . hh_rows_html( $rows ) );
	hh_admin_mail( sprintf( 'New tasting booking T-%d', $id ), hh_rows_html( $rows ) . '<p><a href="' . esc_url( admin_url( 'admin.php?page=hh-bookings' ) ) . '">Manage bookings</a></p>' );

	return array( 'ok' => true, 'message' => sprintf( __( 'Booked! %1$s is held for you (ref T-%2$d). We will email %3$s to confirm.', 'hearth-hollow-core' ), $when, $id, $v['email'] ) );
}

function hh_process_subscription() {
	global $wpdb;
	$v = array(
		'name'        => sanitize_text_field( hh_post( 'name' ) ),
		'email'       => sanitize_email( hh_post( 'email' ) ),
		'plan'        => sanitize_key( hh_post( 'plan', 'coffee' ) ),
		'product_ids' => array_values( array_unique( array_filter( array_map( 'absint', (array) hh_post( 'product_ids', array() ) ) ) ) ),
		'quantity'    => absint( hh_post( 'quantity', 1 ) ),
		'frequency'   => absint( hh_post( 'frequency', 4 ) ),
		'grind'       => sanitize_key( hh_post( 'grind', 'whole-bean' ) ),
		'notes'       => sanitize_textarea_field( hh_post( 'notes' ) ),
	);
	$e = array();
	if ( ! in_array( $v['plan'], array( 'coffee', 'tea', 'both' ), true ) ) $v['plan'] = 'both';
	if ( ! in_array( $v['frequency'], array( 2, 4, 6 ), true ) ) $v['frequency'] = 4;
	if ( ! in_array( $v['grind'], array( 'whole-bean', 'filter', 'espresso', 'french-press' ), true ) ) $v['grind'] = 'whole-bean';
	$v['quantity'] = min( 3, max( 1, $v['quantity'] ) );

	$allowed          = array_map( function ( $p ) { return $p->get_id(); }, hh_subscription_products( $v['plan'] ) );
	$v['product_ids'] = array_values( array_intersect( $v['product_ids'], $allowed ) );
	if ( '' === $v['name'] ) $e['name'] = __( 'Please tell us your name.', 'hearth-hollow-core' );
	if ( ! is_email( $v['email'] ) ) $e['email'] = __( 'Please enter a valid email address.', 'hearth-hollow-core' );
	if ( ! $v['product_ids'] ) $e['product_ids'] = __( 'Pick at least one coffee or tea.', 'hearth-hollow-core' );
	if ( count( $v['product_ids'] ) > 3 ) $e['product_ids'] = __( 'Choose up to three favorites per delivery.', 'hearth-hollow-core' );
	if ( $e ) return array( 'errors' => $e, 'message' => __( 'Please check the highlighted fields.', 'hearth-hollow-core' ), 'values' => $v );

	$quote = hh_subscription_quote( $v['product_ids'], $v['quantity'] );
	$now   = current_time( 'mysql' );
	$next  = wp_date( 'Y-m-d', strtotime( '+3 days' ) );
	$wpdb->insert( hh_table( 'subscriptions' ), array(
		'user_id' => get_current_user_id(), 'name' => $v['name'], 'email' => $v['email'], 'plan' => $v['plan'],
		'product_ids' => implode( ',', $v['product_ids'] ), 'quantity' => $v['quantity'], 'frequency' => $v['frequency'],
		'grind' => $v['grind'], 'discount' => $quote['discount'], 'price_per_delivery' => $quote['price'],
		'next_delivery' => $next, 'status' => 'pending', 'notes' => $v['notes'], 'created_at' => $now, 'updated_at' => $now,
	) );
	$id    = (int) $wpdb->insert_id;
	$names = implode( ', ', array_map( function ( $pid ) { return get_the_title( $pid ); }, $v['product_ids'] ) );
	$price = html_entity_decode( wp_strip_all_tags( wc_price( $quote['price'] ) ) );
	$rows  = array( 'Reference' => 'S-' . $id, 'Drinks' => $names, 'Bags of each' => $v['quantity'], 'Every' => $v['frequency'] . ' weeks', 'Grind' => ucwords( str_replace( '-', ' ', $v['grind'] ) ), 'Per delivery' => $price . ' (' . $quote['discount'] . '% off)', 'First delivery' => wp_date( 'j F Y', strtotime( $next ) ), 'Name' => $v['name'], 'Email' => $v['email'], 'Notes' => $v['notes'] );

	hh_mail( $v['email'], __( 'Your Hearth & Hollow subscription', 'hearth-hollow-core' ), __( 'Your regular, on your rhythm', 'hearth-hollow-core' ), '<p>' . esc_html__( 'Thanks! Here is your subscription. We will email to confirm payment before the first bag ships, and you can pause, skip or cancel from your account any time.', 'hearth-hollow-core' ) . '</p>' . hh_rows_html( $rows ) );
	hh_admin_mail( sprintf( 'New subscription S-%d', $id ), hh_rows_html( $rows ) . '<p><a href="' . esc_url( admin_url( 'admin.php?page=hh-subscriptions' ) ) . '">Manage subscriptions</a></p>' );

	return array( 'ok' => true, 'message' => sprintf( __( 'Subscription S-%1$d saved: %2$s every %3$d weeks for %4$s per delivery. We will email %5$s to confirm.', 'hearth-hollow-core' ), $id, $names, $v['frequency'], $price, $v['email'] ) );
}

function hh_process_contact() {
	global $wpdb;
	$topics = hh_contact_topics();
	$v      = array(
		'name'         => sanitize_text_field( hh_post( 'name' ) ),
		'email'        => sanitize_email( hh_post( 'email' ) ),
		'topic'        => sanitize_key( hh_post( 'topic', 'general' ) ),
		'order_number' => sanitize_text_field( hh_post( 'order_number' ) ),
		'message'      => sanitize_textarea_field( hh_post( 'message' ) ),
	);
	$e = array();
	if ( ! isset( $topics[ $v['topic'] ] ) ) $v['topic'] = 'general';
	if ( '' === $v['name'] ) $e['name'] = __( 'Please tell us your name.', 'hearth-hollow-core' );
	if ( ! is_email( $v['email'] ) ) $e['email'] = __( 'Please enter a valid email address.', 'hearth-hollow-core' );
	if ( strlen( $v['message'] ) < 10 ) $e['message'] = __( 'A few more words, please.', 'hearth-hollow-core' );
	if ( $e ) return array( 'errors' => $e, 'message' => __( 'Please check the highlighted fields.', 'hearth-hollow-core' ), 'values' => $v );

	$wpdb->insert( hh_table( 'messages' ), array(
		'name' => $v['name'], 'email' => $v['email'], 'topic' => $v['topic'], 'order_number' => $v['order_number'],
		'message' => $v['message'], 'status' => 'new', 'created_at' => current_time( 'mysql' ),
	) );
	$id = (int) $wpdb->insert_id;
	hh_admin_mail( sprintf( 'New message M-%d: %s', $id, $topics[ $v['topic'] ] ), hh_rows_html( array( 'From' => $v['name'] . ' <' . $v['email'] . '>', 'Topic' => $topics[ $v['topic'] ], 'Order' => $v['order_number'], 'Message' => $v['message'] ) ) );
	return array( 'ok' => true, 'message' => sprintf( __( 'Thanks, %s. Your note is with us and we reply within one working day.', 'hearth-hollow-core' ), $v['name'] ) );
}

function hh_contact_topics() {
	return array( 'general' => __( 'General question', 'hearth-hollow-core' ), 'order' => __( 'An order', 'hearth-hollow-core' ), 'brewing' => __( 'Brewing help', 'hearth-hollow-core' ), 'wholesale' => __( 'Wholesale & cafés', 'hearth-hollow-core' ) );
}

/* ------------------------------------------------------------------ *
 * Endpoints
 * ------------------------------------------------------------------ */

function hh_handle_post() {
	$res   = hh_process_form();
	$token = wp_generate_password( 12, false );
	set_transient( 'hh_res_' . $token, $res, 10 * MINUTE_IN_SECONDS );
	$back = wp_get_referer() ?: home_url( '/' );
	$back = remove_query_arg( 'hh_result', strtok( $back, '#' ) );
	wp_safe_redirect( add_query_arg( 'hh_result', $token, $back ) . '#hh-' . $res['type'] );
	exit;
}
add_action( 'admin_post_hh_form', 'hh_handle_post' );
add_action( 'admin_post_nopriv_hh_form', 'hh_handle_post' );

function hh_handle_ajax() {
	$res = hh_process_form();
	unset( $res['values'] );
	if ( $res['ok'] ) wp_send_json_success( $res );
	wp_send_json_error( $res, 200 );
}
add_action( 'wp_ajax_hh_form', 'hh_handle_ajax' );
add_action( 'wp_ajax_nopriv_hh_form', 'hh_handle_ajax' );

/** Result of a non-JS submission for the given form type, if any. */
function hh_flash( $type ) {
	static $res = null;
	if ( null === $res ) {
		$token = isset( $_GET['hh_result'] ) ? sanitize_key( wp_unslash( $_GET['hh_result'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$res   = $token ? get_transient( 'hh_res_' . $token ) : false;
	}
	return ( $res && $res['type'] === $type ) ? $res : null;
}

/* ------------------------------------------------------------------ *
 * Rendering
 * ------------------------------------------------------------------ */

function hh_form_open( $type, $class = 'hh-form' ) {
	$out  = '<form id="hh-' . esc_attr( $type ) . '" class="' . esc_attr( $class ) . '" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" data-hh-form="' . esc_attr( $type ) . '" novalidate>';
	$out .= '<input type="hidden" name="action" value="hh_form"><input type="hidden" name="hh_form" value="' . esc_attr( $type ) . '">';
	$out .= '<input type="hidden" name="_hh_nonce" value="' . esc_attr( wp_create_nonce( 'hh_form_' . $type ) ) . '">';
	$out .= '<div class="hh-hp" aria-hidden="true"><label>Website <input type="text" name="hh_website" tabindex="-1" autocomplete="off"></label></div>';
	return $out;
}

function hh_form_message( $flash ) {
	$cls = $flash ? ( $flash['ok'] ? ' is-ok' : ' is-error' ) : '';
	$msg = $flash ? esc_html( $flash['message'] ) : '';
	return '<p class="hh-form-msg' . $cls . '" role="status" aria-live="polite">' . $msg . '</p>';
}

function hh_field_error( $flash, $key ) {
	return ( $flash && ! empty( $flash['errors'][ $key ] ) ) ? '<span class="hh-error">' . esc_html( $flash['errors'][ $key ] ) . '</span>' : '<span class="hh-error" hidden></span>';
}

function hh_val( $flash, $key, $default = '' ) {
	if ( $flash && ! $flash['ok'] && isset( $flash['values'][ $key ] ) ) return $flash['values'][ $key ];
	return $default;
}

function hh_current_user_defaults() {
	$u = wp_get_current_user();
	return array( 'name' => $u->exists() ? $u->display_name : '', 'email' => $u->exists() ? $u->user_email : '' );
}

/** [hearth_newsletter] — styled by the theme's .email-form rules. */
function hh_sc_newsletter( $atts ) {
	$atts  = shortcode_atts( array( 'source' => 'newsletter', 'button' => __( 'Join us →', 'hearth-hollow-core' ) ), $atts );
	$flash = hh_flash( 'newsletter' );
	$out   = hh_form_open( 'newsletter', 'email-form hh-form hh-form--newsletter' );
	$out  .= '<input type="hidden" name="source" value="' . esc_attr( sanitize_key( $atts['source'] ) ) . '">';
	$out  .= '<label class="screen-reader-text" for="hearth-email">' . esc_html__( 'Email address', 'hearth-hollow-core' ) . '</label>';
	$out  .= '<input id="hearth-email" name="email" type="email" autocomplete="email" placeholder="' . esc_attr__( 'Your email address', 'hearth-hollow-core' ) . '" value="' . esc_attr( hh_val( $flash, 'email' ) ) . '" required>';
	$out  .= '<button type="submit">' . esc_html( $atts['button'] ) . '</button></form>';
	return $out . str_replace( 'hh-form-msg', 'hh-form-msg hh-form-msg--newsletter', hh_form_message( $flash ) );
}
add_shortcode( 'hearth_newsletter', 'hh_sc_newsletter' );

/** [hearth_tasting_booking] */
function hh_sc_booking() {
	$flash = hh_flash( 'booking' );
	$d     = hh_current_user_defaults();
	$slots = hh_booking_slots();
	$sel   = hh_val( $flash, 'slot' );
	$fmt   = hh_val( $flash, 'format', 'in-person' );

	$out  = hh_form_open( 'booking' );
	$out .= hh_form_message( $flash );
	if ( ! $slots ) {
		return $out . '<p>' . esc_html__( 'Every tasting slot for the next few weeks is taken. Please email us and we will find a time.', 'hearth-hollow-core' ) . '</p></form>';
	}
	$out .= '<fieldset class="hh-choice"><legend>' . esc_html__( 'How would you like to taste?', 'hearth-hollow-core' ) . '</legend>';
	foreach ( array( 'in-person' => __( 'At the roastery', 'hearth-hollow-core' ), 'phone' => __( 'Over the phone', 'hearth-hollow-core' ) ) as $k => $label ) {
		$out .= '<label class="hh-pill"><input type="radio" name="format" value="' . esc_attr( $k ) . '"' . checked( $fmt, $k, false ) . '><span>' . esc_html( $label ) . '</span></label>';
	}
	$out .= '</fieldset><div class="hh-grid">';
	$out .= '<label class="hh-field hh-span-2">' . esc_html__( 'Date & time', 'hearth-hollow-core' ) . '<select name="slot" required><option value="">' . esc_html__( 'Choose a time…', 'hearth-hollow-core' ) . '</option>';
	foreach ( $slots as $date => $times ) {
		$out .= '<optgroup label="' . esc_attr( wp_date( 'l j F', strtotime( $date . ' 12:00' ) ) ) . '">';
		foreach ( $times as $t => $left ) {
			$val  = $date . ' ' . $t;
			$out .= '<option value="' . esc_attr( $val ) . '"' . selected( $sel, $val, false ) . '>' . esc_html( wp_date( 'D j M', strtotime( $date . ' 12:00' ) ) . ' · ' . date_i18n( get_option( 'time_format' ), strtotime( '2000-01-01 ' . $t ) ) . ( 1 === $left ? ' (last spot)' : '' ) ) . '</option>';
		}
		$out .= '</optgroup>';
	}
	$out .= '</select>' . hh_field_error( $flash, 'slot' ) . '</label>';
	$out .= '<label class="hh-field">' . esc_html__( 'Name', 'hearth-hollow-core' ) . '<input name="name" autocomplete="name" required value="' . esc_attr( hh_val( $flash, 'name', $d['name'] ) ) . '">' . hh_field_error( $flash, 'name' ) . '</label>';
	$out .= '<label class="hh-field">' . esc_html__( 'Email', 'hearth-hollow-core' ) . '<input name="email" type="email" autocomplete="email" required value="' . esc_attr( hh_val( $flash, 'email', $d['email'] ) ) . '">' . hh_field_error( $flash, 'email' ) . '</label>';
	$out .= '<label class="hh-field">' . esc_html__( 'Phone', 'hearth-hollow-core' ) . ' <small>' . esc_html__( '(needed for phone tastings)', 'hearth-hollow-core' ) . '</small><input name="phone" type="tel" autocomplete="tel" value="' . esc_attr( hh_val( $flash, 'phone' ) ) . '">' . hh_field_error( $flash, 'phone' ) . '</label>';
	$out .= '<label class="hh-field">' . esc_html__( 'Guests', 'hearth-hollow-core' ) . '<select name="guests">';
	for ( $i = 1; $i <= 4; $i++ ) $out .= '<option' . selected( (int) hh_val( $flash, 'guests', 1 ), $i, false ) . '>' . $i . '</option>';
	$out .= '</select></label>';
	$out .= '<label class="hh-field hh-span-2">' . esc_html__( 'What do you usually drink, and how do you brew it?', 'hearth-hollow-core' ) . '<textarea name="preferences" rows="3" placeholder="' . esc_attr__( 'e.g. Flat whites at home, AeroPress at work, love anything chocolatey', 'hearth-hollow-core' ) . '">' . esc_textarea( hh_val( $flash, 'preferences' ) ) . '</textarea></label>';
	$out .= '</div><button class="button button--dark hh-submit" type="submit">' . esc_html__( 'Reserve my tasting →', 'hearth-hollow-core' ) . '</button></form>';
	return $out;
}
add_shortcode( 'hearth_tasting_booking', 'hh_sc_booking' );

/** [hearth_subscription_builder] */
function hh_sc_subscription() {
	if ( ! function_exists( 'wc_get_products' ) ) return '';
	$flash    = hh_flash( 'subscription' );
	$d        = hh_current_user_defaults();
	$plan     = hh_val( $flash, 'plan', 'coffee' );
	$picked   = array_map( 'intval', (array) hh_val( $flash, 'product_ids', array() ) );
	$products = hh_subscription_products( 'both' );

	$out  = hh_form_open( 'subscription', 'hh-form hh-form--subscription' );
	$out .= hh_form_message( $flash );
	$out .= '<fieldset class="hh-choice"><legend><span class="hh-step">1</span>' . esc_html__( 'What goes in the box?', 'hearth-hollow-core' ) . '</legend>';
	foreach ( array( 'coffee' => __( 'Coffee', 'hearth-hollow-core' ), 'tea' => __( 'Tea & matcha', 'hearth-hollow-core' ), 'both' => __( 'A little of both', 'hearth-hollow-core' ) ) as $k => $label ) {
		$out .= '<label class="hh-pill"><input type="radio" name="plan" value="' . esc_attr( $k ) . '"' . checked( $plan, $k, false ) . '><span>' . esc_html( $label ) . '</span></label>';
	}
	$out .= '</fieldset>';
	$out .= '<fieldset class="hh-products"><legend><span class="hh-step">2</span>' . esc_html__( 'Pick up to three favorites', 'hearth-hollow-core' ) . '</legend><div class="hh-product-grid">';
	foreach ( $products as $p ) {
		$cats  = wp_get_post_terms( $p->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
		$group = in_array( 'coffee', $cats, true ) ? 'coffee' : 'tea';
		$out  .= '<label class="hh-product" data-group="' . esc_attr( $group ) . '"><input type="checkbox" name="product_ids[]" value="' . esc_attr( $p->get_id() ) . '" data-price="' . esc_attr( wc_get_price_to_display( $p ) ) . '"' . checked( in_array( $p->get_id(), $picked, true ), true, false ) . '>'
			. '<span class="hh-product__img">' . $p->get_image( 'thumbnail' ) . '</span><span class="hh-product__body"><strong>' . esc_html( $p->get_name() ) . '</strong><small>' . esc_html( get_post_meta( $p->get_id(), '_hearth_notes', true ) ) . '</small><em>' . wp_kses_post( wc_price( wc_get_price_to_display( $p ) ) ) . '</em></span></label>';
	}
	$out .= '</div>' . hh_field_error( $flash, 'product_ids' ) . '</fieldset>';
	$out .= '<fieldset><legend><span class="hh-step">3</span>' . esc_html__( 'Your rhythm', 'hearth-hollow-core' ) . '</legend><div class="hh-grid">';
	$out .= '<label class="hh-field">' . esc_html__( 'Bags of each', 'hearth-hollow-core' ) . '<select name="quantity">';
	for ( $i = 1; $i <= 3; $i++ ) $out .= '<option' . selected( (int) hh_val( $flash, 'quantity', 1 ), $i, false ) . '>' . $i . '</option>';
	$out .= '</select></label><label class="hh-field">' . esc_html__( 'Deliver every', 'hearth-hollow-core' ) . '<select name="frequency">';
	foreach ( array( 2, 4, 6 ) as $w ) $out .= '<option value="' . $w . '"' . selected( (int) hh_val( $flash, 'frequency', 4 ), $w, false ) . '>' . sprintf( esc_html__( '%d weeks', 'hearth-hollow-core' ), $w ) . '</option>';
	$out .= '</select></label><label class="hh-field hh-grind">' . esc_html__( 'Coffee grind', 'hearth-hollow-core' ) . '<select name="grind">';
	foreach ( array( 'whole-bean' => 'Whole bean', 'filter' => 'Filter / pour-over', 'espresso' => 'Espresso', 'french-press' => 'French press' ) as $k => $label ) $out .= '<option value="' . esc_attr( $k ) . '"' . selected( hh_val( $flash, 'grind', 'whole-bean' ), $k, false ) . '>' . esc_html( $label ) . '</option>';
	$out .= '</select></label></div></fieldset>';
	$out .= '<fieldset><legend><span class="hh-step">4</span>' . esc_html__( 'Where should we send it?', 'hearth-hollow-core' ) . '</legend><div class="hh-grid">';
	$out .= '<label class="hh-field">' . esc_html__( 'Name', 'hearth-hollow-core' ) . '<input name="name" autocomplete="name" required value="' . esc_attr( hh_val( $flash, 'name', $d['name'] ) ) . '">' . hh_field_error( $flash, 'name' ) . '</label>';
	$out .= '<label class="hh-field">' . esc_html__( 'Email', 'hearth-hollow-core' ) . '<input name="email" type="email" autocomplete="email" required value="' . esc_attr( hh_val( $flash, 'email', $d['email'] ) ) . '">' . hh_field_error( $flash, 'email' ) . '</label>';
	$out .= '<label class="hh-field hh-span-2">' . esc_html__( 'Anything we should know?', 'hearth-hollow-core' ) . '<textarea name="notes" rows="2">' . esc_textarea( hh_val( $flash, 'notes' ) ) . '</textarea></label></div></fieldset>';
	$out .= '<div class="hh-quote" aria-live="polite" data-currency="' . esc_attr( html_entity_decode( get_woocommerce_currency_symbol() ) ) . '"><span>' . esc_html__( 'Per delivery', 'hearth-hollow-core' ) . '</span><strong class="hh-quote__price">—</strong><small class="hh-quote__note">' . esc_html__( '10% off one favorite, 15% off two or more.', 'hearth-hollow-core' ) . '</small></div>';
	$out .= '<button class="button button--dark hh-submit" type="submit">' . esc_html__( 'Start my subscription →', 'hearth-hollow-core' ) . '</button></form>';
	return $out;
}
add_shortcode( 'hearth_subscription_builder', 'hh_sc_subscription' );

/** [hearth_contact] */
function hh_sc_contact() {
	$flash = hh_flash( 'contact' );
	$d     = hh_current_user_defaults();
	$out   = hh_form_open( 'contact' ) . hh_form_message( $flash ) . '<div class="hh-grid">';
	$out  .= '<label class="hh-field">' . esc_html__( 'Name', 'hearth-hollow-core' ) . '<input name="name" autocomplete="name" required value="' . esc_attr( hh_val( $flash, 'name', $d['name'] ) ) . '">' . hh_field_error( $flash, 'name' ) . '</label>';
	$out  .= '<label class="hh-field">' . esc_html__( 'Email', 'hearth-hollow-core' ) . '<input name="email" type="email" autocomplete="email" required value="' . esc_attr( hh_val( $flash, 'email', $d['email'] ) ) . '">' . hh_field_error( $flash, 'email' ) . '</label>';
	$out  .= '<label class="hh-field">' . esc_html__( 'Topic', 'hearth-hollow-core' ) . '<select name="topic">';
	foreach ( hh_contact_topics() as $k => $label ) $out .= '<option value="' . esc_attr( $k ) . '"' . selected( hh_val( $flash, 'topic', 'general' ), $k, false ) . '>' . esc_html( $label ) . '</option>';
	$out  .= '</select></label><label class="hh-field">' . esc_html__( 'Order number', 'hearth-hollow-core' ) . ' <small>' . esc_html__( '(optional)', 'hearth-hollow-core' ) . '</small><input name="order_number" value="' . esc_attr( hh_val( $flash, 'order_number' ) ) . '"></label>';
	$out  .= '<label class="hh-field hh-span-2">' . esc_html__( 'Message', 'hearth-hollow-core' ) . '<textarea name="message" rows="5" required>' . esc_textarea( hh_val( $flash, 'message' ) ) . '</textarea>' . hh_field_error( $flash, 'message' ) . '</label>';
	$out  .= '</div><button class="button button--dark hh-submit" type="submit">' . esc_html__( 'Send message →', 'hearth-hollow-core' ) . '</button></form>';
	return $out;
}
add_shortcode( 'hearth_contact', 'hh_sc_contact' );

function hh_core_assets() {
	$base = plugin_dir_url( HEARTH_HOLLOW_CORE_FILE ) . 'assets/';
	$ver  = HEARTH_HOLLOW_CORE_VERSION;
	wp_enqueue_style( 'hearth-hollow-core', $base . 'hh-core.css', array(), $ver );
	wp_enqueue_script( 'hearth-hollow-core', $base . 'hh-core.js', array(), $ver, true );
	wp_localize_script( 'hearth-hollow-core', 'hhCore', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'sending' => __( 'Sending…', 'hearth-hollow-core' ),
		'failed'  => __( 'Something went wrong. Please try again.', 'hearth-hollow-core' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'hh_core_assets' );
