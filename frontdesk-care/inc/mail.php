<?php
/** Emails never carry health details or message text: only that something is waiting, and a private link. */
defined( 'ABSPATH' ) || exit;

function fdc_mail_colour() {
	$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );
	foreach ( (array) $palette as $c ) {
		if ( isset( $c['slug'] ) && 'primary' === $c['slug'] ) {
			return $c['color'];
		}
	}
	return '#1f4b5f';
}

function fdc_send( $to, $subject, $lines, $button = array() ) {
	if ( ! is_email( $to ) ) {
		return false;
	}
	$name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$html = '<div style="font:16px/1.55 -apple-system,Segoe UI,Helvetica,Arial,sans-serif;color:#1c2430;max-width:560px;margin:0 auto;padding:32px 20px"><p style="font-weight:700;font-size:18px;margin:0 0 24px">' . esc_html( $name ) . '</p>';
	foreach ( $lines as $l ) {
		$html .= '<p style="margin:0 0 14px">' . esc_html( $l ) . '</p>';
	}
	if ( $button ) {
		$html .= '<p style="margin:26px 0"><a href="' . esc_url( $button[1] ) . '" style="background:' . esc_attr( fdc_mail_colour() ) . ';color:#fff;text-decoration:none;padding:13px 22px;border-radius:8px;display:inline-block;font-weight:600">' . esc_html( $button[0] ) . '</a></p>';
	}
	/* translators: %s: emergency phone number */
	$html .= '<p style="font-size:13px;color:#5a6472;margin-top:32px">' . esc_html( sprintf( __( 'This inbox is not watched for emergencies. If you need urgent help, call %s.', 'frontdesk-care' ), fdc_setting( 'emergency' ) ) ) . '</p></div>';
	return wp_mail( $to, $subject, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

function fdc_staff_inbox( $booking ) {
	$user = get_userdata( (int) fdc_meta( $booking->provider_id, 'user', 0 ) );
	if ( $user ) {
		return $user->user_email;
	}
	$inbox = fdc_setting( 'inbox' );
	return $inbox ? $inbox : get_option( 'admin_email' );
}

function fdc_booking_line( $b ) {
	$what = $b->class_id ? get_the_title( $b->class_id ) : get_the_title( $b->provider_id );
	return html_entity_decode( $what, ENT_QUOTES ) . ', ' . fdc_when( $b->starts_at, 'l j F Y, ' . get_option( 'time_format' ) );
}

function fdc_notify( $event, $b ) {
	if ( $b->is_sample ) {
		return;
	}
	$visit  = fdc_profile( 'visit' );
	$line   = fdc_booking_line( $b );
	$manage = array( __( 'View or change it', 'frontdesk-care' ), fdc_manage_url( $b ) );
	/* translators: %s: first name */
	$hello  = sprintf( __( 'Hello %s,', 'frontdesk-care' ), strtok( $b->name, ' ' ) );
	switch ( $event ) {
		case 'requested':
			/* translators: %s: booking reference */
			fdc_send( $b->email, sprintf( __( 'Request received (%s)', 'frontdesk-care' ), $b->ref ), array( $hello, __( 'Your request has been sent. The time is held for you until they reply.', 'frontdesk-care' ), $line ), $manage );
			fdc_send( fdc_staff_inbox( $b ), __( 'New booking request', 'frontdesk-care' ), array( $line, __( 'Sign in to the workspace to confirm it or suggest another time.', 'frontdesk-care' ) ), array( __( 'Open workspace', 'frontdesk-care' ), fdc_page( 'workspace' ) ) );
			break;
		case 'confirmed':
			/* translators: %s: appointment or class */
			fdc_send( $b->email, sprintf( __( 'Your %s is confirmed', 'frontdesk-care' ), $visit ), array( $hello, __( 'You are confirmed for:', 'frontdesk-care' ), $line ), $manage );
			break;
		case 'declined':
			/* translators: %s: appointment or class */
			fdc_send( $b->email, sprintf( __( 'About your %s request', 'frontdesk-care' ), $visit ), array( $hello, __( 'They cannot take this request at the time you asked for:', 'frontdesk-care' ), $line, __( 'There may be a message for you with other options.', 'frontdesk-care' ) ), array( __( 'See the reply', 'frontdesk-care' ), $manage[1] ) );
			break;
		case 'cancelled':
			fdc_send( $b->email, __( 'Booking cancelled', 'frontdesk-care' ), array( $hello, __( 'This booking has been cancelled:', 'frontdesk-care' ), $line ), $manage );
			fdc_send( fdc_staff_inbox( $b ), __( 'Booking cancelled', 'frontdesk-care' ), array( $line ), array( __( 'Open workspace', 'frontdesk-care' ), fdc_page( 'workspace' ) ) );
			break;
		case 'completed':
			fdc_send( $b->email, __( 'How did it go?', 'frontdesk-care' ), array( $hello, __( 'If you have a minute, leave a review. Only people with a completed booking can.', 'frontdesk-care' ), $line ), array( __( 'Leave a review', 'frontdesk-care' ), $manage[1] ) );
			break;
		case 'message_staff':
			fdc_send( $b->email, __( 'You have a new message', 'frontdesk-care' ), array( $hello, __( 'There is a message about your booking. For your privacy we do not include it in this email.', 'frontdesk-care' ) ), array( __( 'Read message', 'frontdesk-care' ), $manage[1] ) );
			break;
		case 'message_guest':
			/* translators: %s: booking reference */
			fdc_send( fdc_staff_inbox( $b ), sprintf( __( 'New message on %s', 'frontdesk-care' ), $b->ref ), array( __( 'Someone replied in the workspace.', 'frontdesk-care' ) ), array( __( 'Open workspace', 'frontdesk-care' ), fdc_page( 'workspace' ) ) );
			break;
	}
}

/** Sends due reminders. Consent and status are checked again at the moment of sending. */
function fdc_send_due_reminders() {
	global $wpdb;
	$t = fdc_table( 'reminders' );
	// phpcs:disable WordPress.DB
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE status = 'waiting' AND due_at <= %s ORDER BY due_at ASC LIMIT 50", fdc_now() ) ) as $r ) {
		// Claim the row first so two overlapping cron runs cannot send it twice.
		if ( ! $wpdb->update( $t, array( 'status' => 'sending' ), array( 'id' => $r->id, 'status' => 'waiting' ) ) ) {
			continue;
		}
		$b  = fdc_booking( $r->booking_id );
		$ok = $b && in_array( $b->status, array( 'requested', 'confirmed' ), true ) && fdc_has_consent( $b->id, 'reminders' ) && strtotime( $b->starts_at . ' UTC' ) > time();
		$status = 'stopped';
		if ( $ok ) {
			/* translators: 1: appointment or class 2: time */
			$subject = sprintf( __( 'Reminder: your %1$s is %2$s', 'frontdesk-care' ), fdc_profile( 'visit' ), fdc_when( $b->starts_at, 'l, ' . get_option( 'time_format' ) ) );
			$sent    = $b->is_sample || fdc_send( $b->email, $subject, array( fdc_booking_line( $b ), __( 'If you cannot make it, please let them know so someone else can have the time.', 'frontdesk-care' ) ), array( __( 'View or change it', 'frontdesk-care' ), fdc_manage_url( $b ) ) );
			$status  = $sent ? 'sent' : 'failed';
			/** Connect a text-message service here: receives the booking and a message without health details. */
			do_action( 'fdc_reminder', $b, $subject );
			fdc_audit( $b->id, 'reminder_' . $status, fdc_minutes_label( $r->minutes ) );
		}
		$wpdb->update( $t, array( 'status' => $status, 'sent_at' => fdc_now() ), array( 'id' => $r->id ) );
	}
	// phpcs:enable
}
add_action( 'fdc_tick', 'fdc_send_due_reminders' );
