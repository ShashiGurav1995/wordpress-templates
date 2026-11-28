<?php
/**
 * wp-admin: Fableboard → Bookings / Messages / Subscribers, plus a dashboard widget.
 * Available to shop managers and administrators (manage_woocommerce).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const FABLEBOARD_CAP = 'manage_woocommerce';

function fableboard_admin_counts() {
	global $wpdb;
	$b = fableboard_table( 'bookings' );
	$m = fableboard_table( 'messages' );
	return array(
		'pending'  => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $b WHERE status = 'pending'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		'messages' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $m WHERE status = 'new'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	);
}

function fableboard_bubble( $n ) {
	return $n ? ' <span class="awaiting-mod count-' . $n . '"><span class="pending-count">' . $n . '</span></span>' : '';
}

function fableboard_admin_menu() {
	$c = fableboard_admin_counts();
	add_menu_page( 'Fableboard', 'Fableboard' . fableboard_bubble( $c['pending'] + $c['messages'] ), FABLEBOARD_CAP, 'fableboard-bookings', 'fableboard_admin_bookings_page', 'dashicons-calendar-alt', 56 );
	add_submenu_page( 'fableboard-bookings', 'Game Table bookings', 'Bookings' . fableboard_bubble( $c['pending'] ), FABLEBOARD_CAP, 'fableboard-bookings', 'fableboard_admin_bookings_page' );
	add_submenu_page( 'fableboard-bookings', 'Messages', 'Messages' . fableboard_bubble( $c['messages'] ), FABLEBOARD_CAP, 'fableboard-messages', 'fableboard_admin_messages_page' );
	add_submenu_page( 'fableboard-bookings', 'Subscribers', 'Subscribers', FABLEBOARD_CAP, 'fableboard-subscribers', 'fableboard_admin_subscribers_page' );
}
add_action( 'admin_menu', 'fableboard_admin_menu' );

function fableboard_admin_styles( $hook ) {
	if ( false === strpos( $hook, 'fableboard' ) && 'index.php' !== $hook ) {
		return;
	}
	wp_add_inline_style(
		'common',
		'.fb-admin .fb-status{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;font-weight:600;background:#f0f0f1}
		.fb-status--pending,.fb-status--new{background:#fcf0c3;color:#6d4c00}.fb-status--confirmed,.fb-status--replied,.fb-status--subscribed{background:#d7f0dc;color:#0b5c1c}
		.fb-status--cancelled,.fb-status--unsubscribed{background:#f6d6d6;color:#8a1f11}.fb-status--completed,.fb-status--read{background:#dde7f7;color:#1d3f7a}
		.fb-admin td form{display:inline}.fb-admin .fb-actions .button{margin:0 4px 4px 0}.fb-admin details summary{cursor:pointer}
		.fb-admin .fb-msg{white-space:pre-wrap;max-width:560px}.fb-admin .fb-past td{opacity:.65}
		.fb-admin .fb-addbox{background:#fff;border:1px solid #c3c4c7;padding:4px 16px 12px;margin:12px 0;max-width:900px}
		.fb-dash ul{margin:0}.fb-dash li{display:flex;justify-content:space-between;gap:8px;border-bottom:1px solid #f0f0f1;padding:6px 0}'
	);
}
add_action( 'admin_enqueue_scripts', 'fableboard_admin_styles' );

function fableboard_admin_action_form( $action, $id, $label, $extra = array(), $class = 'button', $confirm = '' ) {
	$html = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>'
		. '<input type="hidden" name="action" value="' . esc_attr( $action ) . '"><input type="hidden" name="id" value="' . (int) $id . '">';
	foreach ( $extra as $k => $v ) {
		$html .= '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
	}
	return $html . wp_nonce_field( $action . '_' . $id, '_wpnonce', true, false ) . '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function fableboard_admin_check( $action, $id ) {
	if ( ! current_user_can( FABLEBOARD_CAP ) ) {
		wp_die( 'You are not allowed to do that.', 403 );
	}
	check_admin_referer( $action . '_' . $id );
}

function fableboard_admin_back( $page, $notice, $args = array() ) {
	$url = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=' . $page );
	wp_safe_redirect( add_query_arg( array_merge( array( 'fb_notice' => rawurlencode( $notice ) ), $args ), remove_query_arg( array( 'fb_notice', 'action', 'id' ), $url ) ) );
	exit;
}

function fableboard_admin_notice() {
	if ( isset( $_GET['fb_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['fb_notice'] ) ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
}

/* ================================================================ Bookings */

function fableboard_admin_bookings_page() {
	if ( isset( $_GET['action'], $_GET['id'] ) && 'edit' === $_GET['action'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		fableboard_admin_booking_edit( absint( $_GET['id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$table    = fableboard_table( 'bookings' );
	$statuses = fableboard_booking_statuses();
	$sessions = fableboard_booking_sessions();
	$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'upcoming'; // phpcs:ignore WordPress.Security.NonceVerification
	$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged    = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per      = 30;
	$today    = current_time( 'Y-m-d' );

	$where = array( '1=1' );
	$args  = array();
	$order = 'booking_date DESC, time_slot DESC';
	if ( 'upcoming' === $status ) {
		$where[] = "booking_date >= %s AND status IN ('pending','confirmed')";
		$args[]  = $today;
		$order   = 'booking_date ASC, time_slot ASC';
	} elseif ( isset( $statuses[ $status ] ) ) {
		$where[] = 'status = %s';
		$args[]  = $status;
	} else {
		$status = 'all';
	}
	if ( $search ) {
		$like    = '%' . $wpdb->esc_like( $search ) . '%';
		$where[] = '(name LIKE %s OR email LIKE %s OR reference LIKE %s OR phone LIKE %s)';
		array_push( $args, $like, $like, $like, $like );
	}
	$sql_where = implode( ' AND ', $where );
	$total     = (int) $wpdb->get_var( $args ? $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE $sql_where", $args ) : "SELECT COUNT(*) FROM $table WHERE $sql_where" ); // phpcs:ignore
	$rows      = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE $sql_where ORDER BY $order LIMIT %d OFFSET %d", array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ), ARRAY_A ); // phpcs:ignore

	$counts = $wpdb->get_results( "SELECT status, COUNT(*) n FROM $table GROUP BY status", OBJECT_K ); // phpcs:ignore
	$tabs   = array(
		'upcoming' => 'Upcoming',
		'all'      => 'All',
	) + $statuses;

	echo '<div class="wrap fb-admin"><h1 class="wp-heading-inline">Game Table bookings</h1> <a href="#fb-add" class="page-title-action" onclick="document.getElementById(\'fb-add\').open=true">Add booking</a><hr class="wp-header-end">';
	fableboard_admin_notice();

	echo '<ul class="subsubsub">';
	$links = array();
	foreach ( $tabs as $key => $label ) {
		$n       = isset( $counts[ $key ] ) ? ' <span class="count">(' . (int) $counts[ $key ]->n . ')</span>' : '';
		$links[] = '<li><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings&status=' . $key ) ) . '"' . ( $status === $key ? ' class="current"' : '' ) . '>' . esc_html( $label ) . '</a>' . $n;
	}
	echo implode( ' |</li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput

	echo '<form method="get" class="search-box"><input type="hidden" name="page" value="fableboard-bookings"><input type="hidden" name="status" value="' . esc_attr( $status ) . '"><input type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="Name, email, phone or ref"><button class="button">Search bookings</button></form>';

	fableboard_admin_booking_add_form();

	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:110px">Reference</th><th>When</th><th>Guest</th><th style="width:60px">Group</th><th>Session &amp; note</th><th style="width:100px">Status</th><th style="width:250px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="7">No bookings found.</td></tr>';
	}
	foreach ( $rows as $b ) {
		$past = $b['booking_date'] < $today;
		echo '<tr' . ( $past ? ' class="fb-past"' : '' ) . '>';
		echo '<td><strong><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings&action=edit&id=' . $b['id'] ) ) . '">' . esc_html( $b['reference'] ) . '</a></strong><br><small>' . esc_html( mysql2date( 'j M, g:i a', $b['created_at'] ) ) . '</small></td>';
		echo '<td><strong>' . esc_html( date_i18n( 'D j M Y', strtotime( $b['booking_date'] ) ) ) . '</strong><br>' . esc_html( fableboard_time_label( $b['time_slot'] ) ) . '</td>';
		echo '<td>' . esc_html( $b['name'] ) . '<br><a href="mailto:' . esc_attr( $b['email'] ) . '">' . esc_html( $b['email'] ) . '</a>' . ( $b['phone'] ? '<br>' . esc_html( $b['phone'] ) : '' ) . '</td>';
		echo '<td>' . (int) $b['group_size'] . '</td>';
		echo '<td>' . esc_html( $sessions[ $b['session_type'] ][0] ?? $b['session_type'] ) . ( $b['game_note'] ? '<br><small>' . esc_html( wp_trim_words( $b['game_note'], 18 ) ) . '</small>' : '' ) . ( $b['admin_note'] ? '<br><small><em>Staff: ' . esc_html( wp_trim_words( $b['admin_note'], 14 ) ) . '</em></small>' : '' ) . '</td>';
		echo '<td><span class="fb-status fb-status--' . esc_attr( $b['status'] ) . '">' . esc_html( $statuses[ $b['status'] ] ?? $b['status'] ) . '</span></td>';
		echo '<td class="fb-actions">';
		if ( 'pending' === $b['status'] ) {
			echo fableboard_admin_action_form( 'fableboard_booking_status', $b['id'], 'Confirm', array( 'status' => 'confirmed' ), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( 'confirmed' === $b['status'] ) {
			echo fableboard_admin_action_form( 'fableboard_booking_status', $b['id'], 'Mark completed', array( 'status' => 'completed' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( in_array( $b['status'], array( 'pending', 'confirmed' ), true ) ) {
			echo fableboard_admin_action_form( 'fableboard_booking_status', $b['id'], 'Cancel', array( 'status' => 'cancelled' ), 'button', 'Cancel this booking and email the guest?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings&action=edit&id=' . $b['id'] ) ) . '">Edit</a>';
		echo '</td></tr>';
	}
	echo '</tbody></table>';

	$pages = (int) ceil( $total / $per );
	if ( $pages > 1 ) {
		echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'base'    => add_query_arg( 'paged', '%#%' ),
				'current' => $paged,
				'total'   => $pages,
			)
		) . '</div></div>';
	}
	echo '<p class="description">Requests from the website arrive as <b>Pending</b> and hold their slot. Confirming or cancelling emails the guest. The table has one booking per slot: Wed–Fri 4, 6 and 8 pm; Sat–Sun noon to 8 pm.</p></div>';
}

function fableboard_admin_booking_fields( $b ) {
	$sessions = fableboard_booking_sessions();
	echo '<table class="form-table" role="presentation">';
	echo '<tr><th><label for="fb_a_date">Date &amp; time</label></th><td><input type="date" id="fb_a_date" name="booking_date" required value="' . esc_attr( $b['booking_date'] ) . '"> <select name="time_slot">';
	foreach ( fableboard_booking_all_slots() as $s ) {
		echo '<option value="' . esc_attr( $s ) . '"' . selected( $b['time_slot'], $s, false ) . '>' . esc_html( fableboard_time_label( $s ) ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th><label for="fb_a_name">Name</label></th><td><input class="regular-text" id="fb_a_name" name="name" required value="' . esc_attr( $b['name'] ) . '"></td></tr>';
	echo '<tr><th><label for="fb_a_email">Email</label></th><td><input class="regular-text" type="email" id="fb_a_email" name="email" required value="' . esc_attr( $b['email'] ) . '"></td></tr>';
	echo '<tr><th><label for="fb_a_phone">Phone</label></th><td><input class="regular-text" id="fb_a_phone" name="phone" value="' . esc_attr( $b['phone'] ) . '"></td></tr>';
	echo '<tr><th><label for="fb_a_group">Group size</label></th><td><input type="number" min="2" max="12" id="fb_a_group" name="group_size" value="' . (int) $b['group_size'] . '"></td></tr>';
	echo '<tr><th><label for="fb_a_session">Session</label></th><td><select id="fb_a_session" name="session_type">';
	foreach ( $sessions as $k => $s ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $b['session_type'], $k, false ) . '>' . esc_html( $s[0] ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th><label for="fb_a_note">Guest note</label></th><td><textarea class="large-text" rows="3" id="fb_a_note" name="game_note">' . esc_textarea( $b['game_note'] ) . '</textarea></td></tr>';
	echo '<tr><th><label for="fb_a_admin">Staff note</label></th><td><textarea class="large-text" rows="2" id="fb_a_admin" name="admin_note">' . esc_textarea( $b['admin_note'] ?? '' ) . '</textarea><p class="description">Only visible to staff.</p></td></tr>';
	echo '</table>';
}

function fableboard_admin_booking_add_form() {
	$blank = array(
		'booking_date' => '',
		'time_slot'    => '16:00',
		'name'         => '',
		'email'        => '',
		'phone'        => '',
		'group_size'   => 4,
		'session_type' => 'open',
		'game_note'    => '',
		'admin_note'   => '',
	);
	echo '<details id="fb-add" class="fb-addbox"><summary><strong>Add a booking</strong> (phone or walk-in)</summary>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fableboard_booking_save"><input type="hidden" name="id" value="0">' . wp_nonce_field( 'fableboard_booking_save_0', '_wpnonce', true, false ); // phpcs:ignore WordPress.Security.EscapeOutput
	fableboard_admin_booking_fields( $blank );
	echo '<p><label><input type="checkbox" name="notify" value="1" checked> Email the guest a confirmation</label></p>';
	submit_button( 'Add confirmed booking', 'primary', 'submit', false );
	echo '</form></details>';
}

function fableboard_admin_booking_edit( $id ) {
	$b = fableboard_get_booking( $id );
	echo '<div class="wrap fb-admin"><h1>Edit booking ' . esc_html( $b ? $b['reference'] : '' ) . '</h1>';
	fableboard_admin_notice();
	if ( ! $b ) {
		echo '<p>Booking not found.</p></div>';
		return;
	}
	$statuses = fableboard_booking_statuses();
	echo '<p>Status: <span class="fb-status fb-status--' . esc_attr( $b['status'] ) . '">' . esc_html( $statuses[ $b['status'] ] ) . '</span> · requested ' . esc_html( mysql2date( 'j M Y, g:i a', $b['created_at'] ) ) . ( $b['user_id'] ? ' by customer #' . (int) $b['user_id'] : '' ) . '</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fableboard_booking_save"><input type="hidden" name="id" value="' . (int) $id . '">' . wp_nonce_field( 'fableboard_booking_save_' . $id, '_wpnonce', true, false ); // phpcs:ignore WordPress.Security.EscapeOutput
	fableboard_admin_booking_fields( $b );
	echo '<table class="form-table"><tr><th><label for="fb_a_status">Status</label></th><td><select id="fb_a_status" name="status">';
	foreach ( $statuses as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $b['status'], $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select> <label><input type="checkbox" name="notify" value="1" checked> Email the guest if it becomes confirmed or cancelled</label></td></tr></table>';
	submit_button( 'Save booking', 'primary', 'submit', false );
	echo ' <a class="button" href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings' ) ) . '">Back to bookings</a></form>';
	echo '<hr><p>' . fableboard_admin_action_form( 'fableboard_booking_delete', $id, 'Delete booking permanently', array(), 'button button-link-delete', 'Delete this booking permanently?' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

function fableboard_admin_booking_status() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_booking_status', $id );
	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
	$b      = fableboard_get_booking( $id );
	if ( $b && in_array( $status, array( 'confirmed', 'pending' ), true ) && in_array( $b['time_slot'], fableboard_booking_taken_slots( $b['booking_date'], $id ), true ) ) {
		fableboard_admin_back( 'fableboard-bookings', 'That slot is already held by another booking. Move this one to a free time first.' );
	}
	fableboard_set_booking_status( $id, $status );
	fableboard_admin_back( 'fableboard-bookings', 'Booking ' . ( $b ? $b['reference'] : '' ) . ' marked ' . strtolower( fableboard_booking_statuses()[ $status ] ?? $status ) . '.' );
}
add_action( 'admin_post_fableboard_booking_status', 'fableboard_admin_booking_status' );

function fableboard_admin_booking_save() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_booking_save', $id );
	$input = array();
	foreach ( array( 'name', 'email', 'phone', 'group_size', 'booking_date', 'time_slot', 'session_type', 'game_note' ) as $key ) {
		$input[ $key ] = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidationSanitization -- sanitized in fableboard_validate_booking().
	}
	list( $errors, $clean ) = fableboard_validate_booking( $input, true );
	if ( $errors ) {
		fableboard_admin_back( 'fableboard-bookings', 'Not saved: ' . implode( ' ', $errors ) );
	}
	$clean['admin_note'] = isset( $_POST['admin_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ) ) : '';
	$notify              = ! empty( $_POST['notify'] );

	if ( ! $id ) {
		$booking = fableboard_create_booking( $clean, 'confirmed' );
		if ( is_wp_error( $booking ) ) {
			fableboard_admin_back( 'fableboard-bookings', 'Not saved: ' . $booking->get_error_message() );
		}
		if ( $notify ) {
			fableboard_booking_email_customer( $booking, 'confirmed' );
		}
		fableboard_admin_back( 'fableboard-bookings', 'Booking ' . $booking['reference'] . ' added.' );
	}

	$current = fableboard_get_booking( $id );
	$status  = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : $current['status'];
	if ( in_array( $status, array( 'pending', 'confirmed' ), true ) && in_array( $clean['time_slot'], fableboard_booking_taken_slots( $clean['booking_date'], $id ), true ) ) {
		fableboard_admin_back( 'fableboard-bookings', 'Not saved: that slot is already held by another booking.', array( 'action' => 'edit', 'id' => $id ) );
	}
	$clean['updated_at'] = current_time( 'mysql' );
	$wpdb->update( fableboard_table( 'bookings' ), $clean, array( 'id' => $id ) );
	fableboard_set_booking_status( $id, $status, $notify );
	wp_safe_redirect( admin_url( 'admin.php?page=fableboard-bookings&action=edit&id=' . $id . '&fb_notice=' . rawurlencode( 'Booking saved.' ) ) );
	exit;
}
add_action( 'admin_post_fableboard_booking_save', 'fableboard_admin_booking_save' );

function fableboard_admin_booking_delete() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_booking_delete', $id );
	$wpdb->delete( fableboard_table( 'bookings' ), array( 'id' => $id ) );
	wp_safe_redirect( admin_url( 'admin.php?page=fableboard-bookings&fb_notice=' . rawurlencode( 'Booking deleted.' ) ) );
	exit;
}
add_action( 'admin_post_fableboard_booking_delete', 'fableboard_admin_booking_delete' );

/* ================================================================ Messages */

function fableboard_admin_messages_page() {
	global $wpdb;
	$table    = fableboard_table( 'messages' );
	$statuses = fableboard_contact_message_statuses();
	$topics   = fableboard_contact_topics();
	$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'inbox'; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'inbox' === $status ) {
		$rows = $wpdb->get_results( "SELECT * FROM $table WHERE status <> 'archived' ORDER BY status = 'new' DESC, created_at DESC LIMIT 200", ARRAY_A ); // phpcs:ignore
	} else {
		$status = isset( $statuses[ $status ] ) ? $status : 'archived';
		$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE status = %s ORDER BY created_at DESC LIMIT 200", $status ), ARRAY_A ); // phpcs:ignore
	}

	echo '<div class="wrap fb-admin"><h1>Messages</h1>';
	fableboard_admin_notice();
	echo '<ul class="subsubsub"><li><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-messages' ) ) . '"' . ( 'inbox' === $status ? ' class="current"' : '' ) . '>Inbox</a> |</li><li><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-messages&status=archived' ) ) . '"' . ( 'archived' === $status ? ' class="current"' : '' ) . '>Archived</a></li></ul>';
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:150px">Received</th><th style="width:200px">From</th><th>Message</th><th style="width:90px">Status</th><th style="width:240px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">No messages.</td></tr>';
	}
	foreach ( $rows as $m ) {
		$reply = 'mailto:' . $m['email'] . '?subject=' . rawurlencode( 'Re: ' . ( $topics[ $m['topic'] ] ?? 'your message' ) . ' — Fableboard' );
		echo '<tr><td>' . esc_html( mysql2date( 'j M Y, g:i a', $m['created_at'] ) ) . '</td>';
		echo '<td><strong>' . esc_html( $m['name'] ) . '</strong><br><a href="mailto:' . esc_attr( $m['email'] ) . '">' . esc_html( $m['email'] ) . '</a></td>';
		echo '<td><b>' . esc_html( $topics[ $m['topic'] ] ?? $m['topic'] ) . '</b>' . ( $m['order_number'] ? ' · order ' . esc_html( $m['order_number'] ) : '' ) . '<details><summary>' . esc_html( wp_trim_words( $m['message'], 14 ) ) . '</summary><div class="fb-msg">' . esc_html( $m['message'] ) . '</div></details></td>';
		echo '<td><span class="fb-status fb-status--' . esc_attr( $m['status'] ) . '">' . esc_html( $statuses[ $m['status'] ] ?? $m['status'] ) . '</span></td>';
		echo '<td class="fb-actions"><a class="button button-primary" href="' . esc_url( $reply ) . '">Reply</a>';
		foreach ( array( 'read', 'replied', 'archived' ) as $s ) {
			if ( $m['status'] !== $s ) {
				echo fableboard_admin_action_form( 'fableboard_message_status', $m['id'], 'archived' === $s ? 'Archive' : 'Mark ' . strtolower( $statuses[ $s ] ), array( 'status' => $s ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo fableboard_admin_action_form( 'fableboard_message_delete', $m['id'], 'Delete', array(), 'button button-link-delete', 'Delete this message?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table><p class="description">Messages come from the contact form on the Contact page.</p></div>';
}

function fableboard_admin_message_status() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_message_status', $id );
	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
	if ( isset( fableboard_contact_message_statuses()[ $status ] ) ) {
		$wpdb->update( fableboard_table( 'messages' ), array( 'status' => $status ), array( 'id' => $id ) );
	}
	fableboard_admin_back( 'fableboard-messages', 'Message updated.' );
}
add_action( 'admin_post_fableboard_message_status', 'fableboard_admin_message_status' );

function fableboard_admin_message_delete() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_message_delete', $id );
	$wpdb->delete( fableboard_table( 'messages' ), array( 'id' => $id ) );
	fableboard_admin_back( 'fableboard-messages', 'Message deleted.' );
}
add_action( 'admin_post_fableboard_message_delete', 'fableboard_admin_message_delete' );

/* ============================================================= Subscribers */

function fableboard_admin_subscribers_page() {
	global $wpdb;
	$table = fableboard_table( 'subscribers' );
	$rows  = $wpdb->get_results( "SELECT * FROM $table ORDER BY created_at DESC LIMIT 500", ARRAY_A ); // phpcs:ignore
	$live  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE status = 'subscribed'" ); // phpcs:ignore

	echo '<div class="wrap fb-admin"><h1 class="wp-heading-inline">Table Talk subscribers</h1> ';
	echo '<a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=fableboard_subscribers_csv' ), 'fableboard_subscribers_csv' ) ) . '">Export CSV</a><hr class="wp-header-end">';
	fableboard_admin_notice();
	echo '<p>' . (int) $live . ' active subscribers. New subscribers are shown the <code>' . esc_html( fableboard_welcome_coupon() ) . '</code> coupon (10% off a first order).</p>';
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>Email</th><th>Joined</th><th>Source</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">No subscribers yet. The sign-up form is in the site footer.</td></tr>';
	}
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r['email'] ) . '</td><td>' . esc_html( mysql2date( 'j M Y', $r['created_at'] ) ) . '</td><td>' . esc_html( $r['source'] ) . '</td>';
		echo '<td><span class="fb-status fb-status--' . esc_attr( $r['status'] ) . '">' . esc_html( ucfirst( $r['status'] ) ) . '</span></td><td class="fb-actions">';
		echo fableboard_admin_action_form( 'fableboard_subscriber_toggle', $r['id'], 'subscribed' === $r['status'] ? 'Unsubscribe' : 'Resubscribe' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo fableboard_admin_action_form( 'fableboard_subscriber_delete', $r['id'], 'Delete', array(), 'button button-link-delete', 'Delete this subscriber?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}

function fableboard_admin_subscriber_toggle() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_subscriber_toggle', $id );
	$table = fableboard_table( 'subscribers' );
	$wpdb->query( $wpdb->prepare( "UPDATE $table SET status = IF(status = 'subscribed', 'unsubscribed', 'subscribed') WHERE id = %d", $id ) ); // phpcs:ignore
	fableboard_admin_back( 'fableboard-subscribers', 'Subscriber updated.' );
}
add_action( 'admin_post_fableboard_subscriber_toggle', 'fableboard_admin_subscriber_toggle' );

function fableboard_admin_subscriber_delete() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	fableboard_admin_check( 'fableboard_subscriber_delete', $id );
	$wpdb->delete( fableboard_table( 'subscribers' ), array( 'id' => $id ) );
	fableboard_admin_back( 'fableboard-subscribers', 'Subscriber deleted.' );
}
add_action( 'admin_post_fableboard_subscriber_delete', 'fableboard_admin_subscriber_delete' );

function fableboard_admin_subscribers_csv() {
	if ( ! current_user_can( FABLEBOARD_CAP ) ) {
		wp_die( 'You are not allowed to do that.', 403 );
	}
	check_admin_referer( 'fableboard_subscribers_csv' );
	global $wpdb;
	$table = fableboard_table( 'subscribers' );
	$rows  = $wpdb->get_results( "SELECT email, status, source, created_at FROM $table ORDER BY created_at", ARRAY_A ); // phpcs:ignore
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=fableboard-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'status', 'source', 'joined' ) );
	foreach ( $rows as $r ) {
		fputcsv( $out, $r );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}
add_action( 'admin_post_fableboard_subscribers_csv', 'fableboard_admin_subscribers_csv' );

/* ======================================================== Dashboard widget */

function fableboard_dashboard_widget() {
	global $wpdb;
	$table    = fableboard_table( 'bookings' );
	$upcoming = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE booking_date >= %s AND status IN ('pending','confirmed') ORDER BY booking_date, time_slot LIMIT 6", current_time( 'Y-m-d' ) ), ARRAY_A ); // phpcs:ignore
	$c        = fableboard_admin_counts();
	$statuses = fableboard_booking_statuses();
	echo '<div class="fb-admin fb-dash"><p><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings&status=pending' ) ) . '"><b>' . (int) $c['pending'] . '</b> bookings to confirm</a> · <a href="' . esc_url( admin_url( 'admin.php?page=fableboard-messages' ) ) . '"><b>' . (int) $c['messages'] . '</b> new messages</a></p>';
	if ( $upcoming ) {
		echo '<ul>';
		foreach ( $upcoming as $b ) {
			echo '<li><span>' . esc_html( date_i18n( 'D j M', strtotime( $b['booking_date'] ) ) . ' · ' . fableboard_time_label( $b['time_slot'] ) ) . ' — ' . esc_html( $b['name'] ) . ' (' . (int) $b['group_size'] . ')</span><span class="fb-status fb-status--' . esc_attr( $b['status'] ) . '">' . esc_html( $statuses[ $b['status'] ] ) . '</span></li>';
		}
		echo '</ul>';
	} else {
		echo '<p>No upcoming table bookings.</p>';
	}
	echo '</div>';
}

function fableboard_register_dashboard_widget() {
	if ( current_user_can( FABLEBOARD_CAP ) ) {
		wp_add_dashboard_widget( 'fableboard_bookings', 'Fableboard Game Table', 'fableboard_dashboard_widget' );
	}
}
add_action( 'wp_dashboard_setup', 'fableboard_register_dashboard_widget' );
