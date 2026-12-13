<?php
/**
 * Private messages between a driver and a host about one space.
 *
 * A thread key is "s{space}-d{driver}". The participants are that driver and the space's host.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Thread key.
 *
 * @param int $space_id  Space.
 * @param int $driver_id Driver.
 * @return string
 */
function spw_thread_key( $space_id, $driver_id ) {
	return 's' . (int) $space_id . '-d' . (int) $driver_id;
}

/**
 * Parse a thread key.
 *
 * @param string $key Thread key.
 * @return array{space:int,driver:int,host:int}|null
 */
function spw_parse_thread( $key ) {
	if ( ! preg_match( '/^s(\d+)-d(\d+)$/', (string) $key, $m ) ) {
		return null;
	}
	$space = (int) $m[1];
	if ( 'spw_space' !== get_post_type( $space ) ) {
		return null;
	}
	return array( 'space' => $space, 'driver' => (int) $m[2], 'host' => (int) get_post_field( 'post_author', $space ) );
}

/**
 * Whether a user can read a thread.
 *
 * @param string $key     Thread key.
 * @param int    $user_id User.
 * @return bool
 */
function spw_can_read_thread( $key, $user_id ) {
	$t = spw_parse_thread( $key );
	return $t && ( $t['driver'] === $user_id || $t['host'] === $user_id || user_can( $user_id, 'manage_options' ) );
}

/**
 * Store a message.
 *
 * @param int    $space_id   Space.
 * @param int    $driver_id  Driver (thread owner).
 * @param int    $recipient  Recipient.
 * @param int    $sender     Sender (0 for system).
 * @param string $body       Body.
 * @param string $kind       text|system.
 * @param int    $booking_id Related booking.
 * @return int
 */
function spw_add_message( $space_id, $driver_id, $recipient, $sender, $body, $kind = 'text', $booking_id = 0 ) {
	global $wpdb;
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		spw_table( 'messages' ),
		array(
			'thread'       => spw_thread_key( $space_id, $driver_id ),
			'space_id'     => $space_id,
			'booking_id'   => $booking_id,
			'sender_id'    => $sender,
			'recipient_id' => $recipient,
			'body'         => $body,
			'kind'         => $kind,
			'created_at'   => spw_now(),
		)
	);
	$id = (int) $wpdb->insert_id;
	/**
	 * Fires after a message or booking note is stored. Used for email notifications.
	 */
	do_action( 'spotwren_message_added', $id, $space_id, $driver_id, $recipient, $sender, $body, $kind, $booking_id );
	return $id;
}

/**
 * Threads for a user, newest first.
 *
 * @param int $user_id User.
 * @return object[]
 */
function spw_user_threads( $user_id ) {
	global $wpdb;
	$t = spw_table( 'messages' );
	return (array) $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT thread, MAX(id) AS last_id, MAX(created_at) AS last_at, SUM(recipient_id = %d AND read_at IS NULL) AS unread FROM {$t} WHERE sender_id = %d OR recipient_id = %d GROUP BY thread ORDER BY last_id DESC LIMIT 60", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$user_id,
			$user_id,
			$user_id
		)
	);
}

/**
 * Messages in a thread after an ID, marking them read for the viewer.
 *
 * @param string $key     Thread.
 * @param int    $user_id Viewer.
 * @param int    $after   Last seen ID.
 * @return object[]
 */
function spw_thread_messages( $key, $user_id, $after = 0 ) {
	global $wpdb;
	$t    = spw_table( 'messages' );
	$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t} WHERE thread = %s AND id > %d ORDER BY id ASC LIMIT 300", $key, $after ) ); // phpcs:ignore WordPress.DB
	$wpdb->query( $wpdb->prepare( "UPDATE {$t} SET read_at = %s WHERE thread = %s AND recipient_id = %d AND read_at IS NULL", spw_now(), $key, $user_id ) ); // phpcs:ignore WordPress.DB
	return $rows;
}

/**
 * Unread message count.
 *
 * @param int $user_id User.
 * @return int
 */
function spw_unread_count( $user_id ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . spw_table( 'messages' ) . ' WHERE recipient_id = %d AND read_at IS NULL', $user_id ) ); // phpcs:ignore WordPress.DB
}

/**
 * Message HTML.
 *
 * @param object $m       Row.
 * @param int    $user_id Viewer.
 * @return string
 */
function spw_message_html( $m, $user_id ) {
	$time = wp_date( 'j M, g:i a', strtotime( $m->created_at ), new DateTimeZone( 'UTC' ) );
	if ( 'system' === $m->kind ) {
		return '<li class="spw-msg spw-msg--system" data-id="' . (int) $m->id . '"><span>' . esc_html( $m->body ) . '</span><time>' . esc_html( $time ) . '</time></li>';
	}
	$mine = (int) $m->sender_id === $user_id;
	$who  = get_userdata( (int) $m->sender_id );
	return '<li class="spw-msg ' . ( $mine ? 'spw-msg--mine' : '' ) . '" data-id="' . (int) $m->id . '">'
		. ( $mine ? '' : get_avatar( (int) $m->sender_id, 32, '', '', array( 'class' => 'spw-msg__avatar' ) ) )
		. '<div><p>' . nl2br( esc_html( $m->body ) ) . '</p><time>' . esc_html( ( $who ? $who->display_name . ' · ' : '' ) . $time ) . '</time></div></li>';
}

/**
 * AJAX: send in a thread, or start one from a space (enquiry).
 */
add_action(
	'wp_ajax_spw_send',
	function () {
		check_ajax_referer( 'spw_ajax', 'nonce' );
		$uid  = get_current_user_id();
		$body = isset( $_POST['body'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['body'] ) ) ) : '';
		$key  = isset( $_POST['thread'] ) ? sanitize_text_field( wp_unslash( $_POST['thread'] ) ) : '';
		if ( '' === $body || strlen( $body ) > 2000 ) {
			wp_send_json_error( array( 'message' => __( 'Write a message of up to 2,000 characters.', 'spotwren' ) ) );
		}
		if ( ! $key && ! empty( $_POST['space_id'] ) ) {
			$space = absint( $_POST['space_id'] );
			if ( 'publish' !== get_post_status( $space ) || (int) get_post_field( 'post_author', $space ) === $uid ) {
				wp_send_json_error( array( 'message' => __( 'You cannot message about this space.', 'spotwren' ) ) );
			}
			$key = spw_thread_key( $space, $uid );
		}
		$t = spw_parse_thread( $key );
		if ( ! $t || ! spw_can_read_thread( $key, $uid ) ) {
			wp_send_json_error( array( 'message' => __( 'Conversation not found.', 'spotwren' ) ) );
		}
		$recent = get_transient( 'spw_rate_' . $uid );
		if ( $recent && (int) $recent >= 20 ) {
			wp_send_json_error( array( 'message' => __( 'You are sending messages too quickly. Wait a minute.', 'spotwren' ) ) );
		}
		set_transient( 'spw_rate_' . $uid, (int) $recent + 1, MINUTE_IN_SECONDS );
		$to  = $uid === $t['host'] ? $t['driver'] : $t['host'];
		$mid = spw_add_message( $t['space'], $t['driver'], $to, $uid, $body );
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'messages' ) . ' WHERE id = %d', $mid ) ); // phpcs:ignore WordPress.DB
		wp_send_json_success(
			array(
				'html'   => spw_message_html( $row, $uid ),
				'thread' => $key,
				'url'    => spw_page_url( 'account', array( 'tab' => 'messages', 'thread' => $key ) ),
			)
		);
	}
);

/**
 * AJAX: poll a thread for new messages.
 */
add_action(
	'wp_ajax_spw_poll',
	function () {
		check_ajax_referer( 'spw_ajax', 'nonce' );
		$uid   = get_current_user_id();
		$key   = isset( $_POST['thread'] ) ? sanitize_text_field( wp_unslash( $_POST['thread'] ) ) : '';
		$after = isset( $_POST['after'] ) ? absint( $_POST['after'] ) : 0;
		if ( ! spw_can_read_thread( $key, $uid ) ) {
			wp_send_json_error();
		}
		$html = '';
		foreach ( spw_thread_messages( $key, $uid, $after ) as $m ) {
			$html .= spw_message_html( $m, $uid );
		}
		wp_send_json_success( array( 'html' => $html, 'unread' => spw_unread_count( $uid ) ) );
	}
);
