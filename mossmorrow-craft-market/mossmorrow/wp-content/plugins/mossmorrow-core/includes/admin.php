<?php
/**
 * wp-admin: Mossmorrow menu with Workshops, Bookings, Messages, Subscribers,
 * Maker applications and Setup, CSV exports, and a dashboard widget.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MOSSMORROW_CAP = 'manage_woocommerce';

function mossmorrow_admin_menu() {
	global $wpdb;
	$new    = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mossmorrow_table( 'messages' ) . " WHERE status = 'new'" ); // phpcs:ignore
	$apps   = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mossmorrow_table( 'applications' ) . " WHERE status = 'new'" ); // phpcs:ignore
	$bubble = $new + $apps ? ' <span class="awaiting-mod">' . ( $new + $apps ) . '</span>' : '';

	add_menu_page( 'Mossmorrow', 'Mossmorrow' . $bubble, MOSSMORROW_CAP, 'mossmorrow', 'mossmorrow_admin_overview', 'dashicons-store', 55.5 );
	add_submenu_page( 'mossmorrow', 'Overview', 'Overview', MOSSMORROW_CAP, 'mossmorrow', 'mossmorrow_admin_overview' );
	add_submenu_page( 'mossmorrow', 'Workshop sessions', 'Workshops', MOSSMORROW_CAP, 'mossmorrow-workshops', 'mossmorrow_admin_workshops' );
	add_submenu_page( 'mossmorrow', 'Workshop bookings', 'Bookings', MOSSMORROW_CAP, 'mossmorrow-bookings', 'mossmorrow_admin_bookings' );
	add_submenu_page( 'mossmorrow', 'Messages', 'Messages' . ( $new ? ' <span class="awaiting-mod">' . $new . '</span>' : '' ), MOSSMORROW_CAP, 'mossmorrow-messages', 'mossmorrow_admin_messages' );
	add_submenu_page( 'mossmorrow', 'Subscribers', 'Subscribers', MOSSMORROW_CAP, 'mossmorrow-subscribers', 'mossmorrow_admin_subscribers' );
	add_submenu_page( 'mossmorrow', 'Maker applications', 'Applications' . ( $apps ? ' <span class="awaiting-mod">' . $apps . '</span>' : '' ), MOSSMORROW_CAP, 'mossmorrow-applications', 'mossmorrow_admin_applications' );
	add_submenu_page( 'mossmorrow', 'Store setup', 'Setup', 'manage_options', 'mossmorrow-setup', 'mossmorrow_admin_setup' );
}
add_action( 'admin_menu', 'mossmorrow_admin_menu' );

function mossmorrow_admin_css() {
	$screen = get_current_screen();
	if ( ! $screen || ( false === strpos( $screen->id, 'mossmorrow' ) && 'dashboard' !== $screen->id ) ) {
		return;
	}
	echo '<style>.mm-pill{display:inline-block;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:600;background:#eee}.mm-pill--confirmed,.mm-pill--approved,.mm-pill--subscribed,.mm-pill--open,.mm-pill--replied{background:#dcefd6;color:#2d5a22}.mm-pill--pending,.mm-pill--new,.mm-pill--reviewing{background:#fbe7b7;color:#6b4c00}.mm-pill--cancelled,.mm-pill--declined,.mm-pill--unsubscribed,.mm-pill--closed{background:#f6d4cc;color:#7a2a17}.mm-pill--attended,.mm-pill--read{background:#d9e6f2;color:#1f4466}.mm-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin:16px 0}.mm-card{background:#fff;border:1px solid #dcdcde;padding:14px 16px}.mm-card b{display:block;font-size:26px;line-height:1.2}.mm-card a{text-decoration:none}.mm-filters{margin:10px 0;display:flex;gap:6px;flex-wrap:wrap;align-items:center}.mm-msg{white-space:pre-wrap;max-width:560px}.mm-seatbar{display:inline-block;width:80px;height:6px;background:#eee;vertical-align:middle;margin-right:6px}.mm-seatbar i{display:block;height:6px;background:#829b78}.mm-form-table input[type=text],.mm-form-table textarea,.mm-form-table select{width:100%;max-width:420px}</style>';
}
add_action( 'admin_head', 'mossmorrow_admin_css' );

function mossmorrow_admin_url( $page, $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => $page ), $args ), admin_url( 'admin.php' ) );
}

function mossmorrow_admin_notice() {
	if ( empty( $_GET['mm_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$msgs = array(
		'saved'    => 'Saved.',
		'deleted'  => 'Deleted.',
		'status'   => 'Status updated.',
		'setup'    => 'Store setup finished. Every step is safe to run again.',
		'closed'   => 'Session closed to new bookings.',
	);
	$key = sanitize_key( $_GET['mm_done'] ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( $msgs[ $key ] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msgs[ $key ] ) . '</p></div>';
	}
}

/* ---------- Actions (admin-post) ---------- */

function mossmorrow_admin_guard( $nonce_action ) {
	if ( ! current_user_can( MOSSMORROW_CAP ) ) {
		wp_die( 'Sorry, you are not allowed to do that.', 403 );
	}
	check_admin_referer( $nonce_action );
}

function mossmorrow_admin_save_workshop() {
	mossmorrow_admin_guard( 'mm_save_workshop' );
	global $wpdb;
	$id   = absint( mossmorrow_post( 'id' ) );
	$data = array(
		'title'            => mossmorrow_post( 'title' ),
		'craft'            => array_key_exists( mossmorrow_post( 'craft' ), mossmorrow_crafts() ) ? mossmorrow_post( 'craft' ) : 'other',
		'maker_id'         => absint( mossmorrow_post( 'maker_id' ) ),
		'session_date'     => preg_match( '/^\d{4}-\d{2}-\d{2}$/', mossmorrow_post( 'session_date' ) ) ? mossmorrow_post( 'session_date' ) : current_time( 'Y-m-d' ),
		'start_time'       => preg_match( '/^\d{2}:\d{2}$/', mossmorrow_post( 'start_time' ) ) ? mossmorrow_post( 'start_time' ) : '10:00',
		'duration_minutes' => max( 15, absint( mossmorrow_post( 'duration_minutes' ) ) ),
		'price'            => max( 0, (float) mossmorrow_post( 'price' ) ),
		'capacity'         => max( 1, absint( mossmorrow_post( 'capacity' ) ) ),
		'location'         => mossmorrow_post( 'location' ),
		'description'      => mossmorrow_post_textarea( 'description' ),
		'status'           => 'closed' === mossmorrow_post( 'status' ) ? 'closed' : 'open',
	);
	if ( '' === $data['title'] ) {
		$data['title'] = 'Workshop';
	}
	if ( $id ) {
		$wpdb->update( mossmorrow_table( 'workshops' ), $data, array( 'id' => $id ) );
	} else {
		$wpdb->insert( mossmorrow_table( 'workshops' ), $data + array( 'created_at' => current_time( 'mysql' ) ) );
	}
	wp_safe_redirect( mossmorrow_admin_url( 'mossmorrow-workshops', array( 'mm_done' => 'saved' ) ) );
	exit;
}
add_action( 'admin_post_mm_save_workshop', 'mossmorrow_admin_save_workshop' );

function mossmorrow_admin_row_action() {
	$table  = isset( $_GET['table'] ) ? sanitize_key( $_GET['table'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$do     = isset( $_GET['do'] ) ? sanitize_key( $_GET['do'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	mossmorrow_admin_guard( 'mm_row_' . $table . '_' . $id );
	$allowed = array(
		'workshops'    => array( 'page' => 'mossmorrow-workshops', 'status' => array( 'open', 'closed' ) ),
		'bookings'     => array( 'page' => 'mossmorrow-bookings', 'status' => array( 'pending', 'confirmed', 'attended', 'cancelled' ) ),
		'messages'     => array( 'page' => 'mossmorrow-messages', 'status' => array( 'new', 'read', 'replied' ) ),
		'subscribers'  => array( 'page' => 'mossmorrow-subscribers', 'status' => array( 'subscribed', 'unsubscribed' ) ),
		'applications' => array( 'page' => 'mossmorrow-applications', 'status' => array( 'new', 'reviewing', 'approved', 'declined' ) ),
	);
	if ( ! isset( $allowed[ $table ] ) || ! $id ) {
		wp_die( 'Unknown item.' );
	}
	global $wpdb;
	$done = 'status';
	if ( 'delete' === $do ) {
		$wpdb->delete( mossmorrow_table( $table ), array( 'id' => $id ) );
		$done = 'deleted';
	} elseif ( in_array( $do, $allowed[ $table ]['status'], true ) ) {
		$data = array( 'status' => $do );
		if ( 'bookings' === $table ) {
			$data['updated_at'] = current_time( 'mysql' );
		}
		$wpdb->update( mossmorrow_table( $table ), $data, array( 'id' => $id ) );
		if ( 'bookings' === $table && 'cancelled' === $do ) {
			mossmorrow_admin_booking_cancel_email( $id );
		}
	}
	$back = wp_get_referer() ? wp_get_referer() : mossmorrow_admin_url( $allowed[ $table ]['page'] );
	wp_safe_redirect( add_query_arg( 'mm_done', $done, remove_query_arg( array( 'mm_done', 'view' ), $back ) ) );
	exit;
}
add_action( 'admin_post_mm_row', 'mossmorrow_admin_row_action' );

function mossmorrow_admin_booking_cancel_email( $id ) {
	global $wpdb;
	$booking = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'bookings' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore
	$session = $booking ? mossmorrow_workshop( $booking->workshop_id ) : null;
	if ( $booking && $session ) {
		mossmorrow_mail( $booking->email, 'Your Mossmorrow workshop booking was cancelled', 'Booking cancelled', '<p>Hi ' . esc_html( $booking->name ) . ',</p><p>Your booking ' . esc_html( $booking->reference ) . ' for ' . esc_html( $session->title ) . ' on ' . esc_html( mossmorrow_workshop_when( $session, true ) ) . ' has been cancelled. Reply to this email if that’s unexpected and we’ll sort it out.</p>', mossmorrow_store_email() );
	}
}

function mossmorrow_admin_save_note() {
	mossmorrow_admin_guard( 'mm_note' );
	global $wpdb;
	$table = 'applications' === mossmorrow_post( 'table' ) ? 'applications' : 'bookings';
	$data  = array( 'admin_note' => mossmorrow_post_textarea( 'admin_note' ) );
	if ( 'bookings' === $table ) {
		$data['updated_at'] = current_time( 'mysql' );
	}
	$wpdb->update( mossmorrow_table( $table ), $data, array( 'id' => absint( mossmorrow_post( 'id' ) ) ) );
	wp_safe_redirect( add_query_arg( 'mm_done', 'saved', wp_get_referer() ) );
	exit;
}
add_action( 'admin_post_mm_note', 'mossmorrow_admin_save_note' );

function mossmorrow_admin_csv() {
	$table = isset( $_GET['table'] ) ? sanitize_key( $_GET['table'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	mossmorrow_admin_guard( 'mm_csv_' . $table );
	global $wpdb;
	$queries = array(
		'bookings'     => 'SELECT b.reference, w.title AS workshop, w.session_date, w.start_time, b.seats, b.name, b.email, b.phone, b.status, b.note, b.admin_note, b.created_at FROM ' . mossmorrow_table( 'bookings' ) . ' b LEFT JOIN ' . mossmorrow_table( 'workshops' ) . ' w ON w.id = b.workshop_id ORDER BY w.session_date DESC, b.created_at DESC',
		'messages'     => 'SELECT id, created_at, name, email, topic, order_number, status, message FROM ' . mossmorrow_table( 'messages' ) . ' ORDER BY id DESC',
		'subscribers'  => 'SELECT email, source, status, created_at FROM ' . mossmorrow_table( 'subscribers' ) . ' ORDER BY id DESC',
		'applications' => 'SELECT id, created_at, studio, name, email, craft, location, website, status, about, admin_note FROM ' . mossmorrow_table( 'applications' ) . ' ORDER BY id DESC',
	);
	if ( ! isset( $queries[ $table ] ) ) {
		wp_die( 'Unknown export.' );
	}
	$rows = $wpdb->get_results( $queries[ $table ], ARRAY_A ); // phpcs:ignore
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=mossmorrow-' . $table . '-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	if ( $rows ) {
		fputcsv( $out, array_keys( $rows[0] ) );
		foreach ( $rows as $row ) {
			// Neutralise spreadsheet formulas in user-entered text.
			fputcsv( $out, array_map( function ( $v ) {
				return is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v;
			}, $row ) );
		}
	}
	fclose( $out );
	exit;
}
add_action( 'admin_post_mm_csv', 'mossmorrow_admin_csv' );

function mossmorrow_admin_run_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sorry, you are not allowed to do that.', 403 );
	}
	check_admin_referer( 'mm_setup' );
	@set_time_limit( 300 ); // phpcs:ignore
	mossmorrow_core_setup_store( array( 'demo' => ! empty( $_POST['demo'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	wp_safe_redirect( mossmorrow_admin_url( 'mossmorrow-setup', array( 'mm_done' => 'setup' ) ) );
	exit;
}
add_action( 'admin_post_mm_setup', 'mossmorrow_admin_run_setup' );

/* ---------- Small render helpers ---------- */

function mossmorrow_row_link( $table, $id, $do, $label, $confirm = '' ) {
	$url = wp_nonce_url( add_query_arg( array( 'action' => 'mm_row', 'table' => $table, 'id' => $id, 'do' => $do ), admin_url( 'admin-post.php' ) ), 'mm_row_' . $table . '_' . $id );
	return '<a href="' . esc_url( $url ) . '"' . ( $confirm ? ' onclick="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . ( 'delete' === $do ? ' class="submitdelete" style="color:#b32d2e"' : '' ) . '>' . esc_html( $label ) . '</a>';
}

function mossmorrow_csv_button( $table ) {
	$url = wp_nonce_url( add_query_arg( array( 'action' => 'mm_csv', 'table' => $table ), admin_url( 'admin-post.php' ) ), 'mm_csv_' . $table );
	return '<a class="page-title-action" href="' . esc_url( $url ) . '">Export CSV</a>';
}

function mossmorrow_status_filters( $page, $statuses, $table ) {
	global $wpdb;
	$current = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$counts  = $wpdb->get_results( 'SELECT status, COUNT(*) n FROM ' . mossmorrow_table( $table ) . ' GROUP BY status', OBJECT_K ); // phpcs:ignore
	$links   = array( '<a href="' . esc_url( mossmorrow_admin_url( $page ) ) . '"' . ( '' === $current ? ' class="current"' : '' ) . '>All</a>' );
	foreach ( $statuses as $s ) {
		$n       = isset( $counts[ $s ] ) ? (int) $counts[ $s ]->n : 0;
		$links[] = '<a href="' . esc_url( mossmorrow_admin_url( $page, array( 'status' => $s ) ) ) . '"' . ( $s === $current ? ' class="current"' : '' ) . '>' . esc_html( ucfirst( $s ) ) . ' <span class="count">(' . $n . ')</span></a>';
	}
	echo '<ul class="subsubsub"><li>' . implode( ' | </li><li>', $links ) . '</li></ul><br class="clear">'; // phpcs:ignore WordPress.Security.EscapeOutput
	return in_array( $current, $statuses, true ) ? $current : '';
}

/* ---------- Screens ---------- */

function mossmorrow_admin_overview() {
	global $wpdb;
	$c = function ( $table, $where = '1=1' ) use ( $wpdb ) {
		return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mossmorrow_table( $table ) . ' WHERE ' . $where ); // phpcs:ignore
	};
	$upcoming = mossmorrow_upcoming_workshops( 6 );
	echo '<div class="wrap"><h1>Mossmorrow</h1>';
	echo '<div class="mm-cards">';
	$cards = array(
		array( 'Upcoming sessions', count( mossmorrow_upcoming_workshops( 200 ) ), 'mossmorrow-workshops' ),
		array( 'Confirmed bookings', $c( 'bookings', "status = 'confirmed'" ), 'mossmorrow-bookings' ),
		array( 'New messages', $c( 'messages', "status = 'new'" ), 'mossmorrow-messages' ),
		array( 'Subscribers', $c( 'subscribers', "status = 'subscribed'" ), 'mossmorrow-subscribers' ),
		array( 'New maker applications', $c( 'applications', "status = 'new'" ), 'mossmorrow-applications' ),
		array( 'Maker profiles', (int) wp_count_posts( 'mossmorrow_maker' )->publish, '' ),
	);
	foreach ( $cards as $card ) {
		$url = $card[2] ? mossmorrow_admin_url( $card[2] ) : admin_url( 'edit.php?post_type=mossmorrow_maker' );
		echo '<div class="mm-card"><a href="' . esc_url( $url ) . '"><b>' . (int) $card[1] . '</b>' . esc_html( $card[0] ) . '</a></div>';
	}
	echo '</div><h2>Next workshops</h2>';
	mossmorrow_admin_sessions_table( $upcoming, true );
	echo '</div>';
}

function mossmorrow_admin_sessions_table( $sessions, $compact = false ) {
	if ( ! $sessions ) {
		echo '<p>No sessions yet. <a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-workshops', array( 'edit' => 'new' ) ) ) . '">Add one</a>.</p>';
		return;
	}
	echo '<table class="widefat striped"><thead><tr><th>When</th><th>Workshop</th><th>Seats</th><th>Price</th><th>Status</th>' . ( $compact ? '' : '<th></th>' ) . '</tr></thead><tbody>';
	foreach ( $sessions as $s ) {
		$taken = isset( $s->seats_left ) ? $s->capacity - $s->seats_left : mossmorrow_workshop_seats_taken( $s->id );
		$pct   = $s->capacity ? min( 100, round( $taken / $s->capacity * 100 ) ) : 0;
		echo '<tr><td>' . esc_html( mossmorrow_workshop_when( $s, true ) ) . '</td><td><strong><a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-workshops', array( 'edit' => $s->id ) ) ) . '">' . esc_html( $s->title ) . '</a></strong>' . ( $s->maker_id ? '<br><small>with ' . esc_html( get_the_title( $s->maker_id ) ) . '</small>' : '' ) . '</td>';
		echo '<td><span class="mm-seatbar"><i style="width:' . (int) $pct . '%"></i></span><a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-bookings', array( 'workshop' => $s->id ) ) ) . '">' . (int) $taken . ' / ' . (int) $s->capacity . '</a></td>';
		echo '<td>' . esc_html( mossmorrow_money( $s->price ) ) . '</td><td>' . mossmorrow_status_pill( $s->status ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( ! $compact ) {
			echo '<td>' . mossmorrow_row_link( 'workshops', $s->id, 'open' === $s->status ? 'closed' : 'open', 'open' === $s->status ? 'Close' : 'Reopen' ) . ' · ' . mossmorrow_row_link( 'workshops', $s->id, 'delete', 'Delete', 'Delete this session? Its bookings stay in the Bookings list.' ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tr>';
	}
	echo '</tbody></table>';
}

function mossmorrow_admin_workshops() {
	global $wpdb;
	$edit = isset( $_GET['edit'] ) ? sanitize_key( $_GET['edit'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $edit ) {
		mossmorrow_admin_workshop_form( 'new' === $edit ? null : mossmorrow_workshop( absint( $edit ) ) );
		return;
	}
	$past = ! empty( $_GET['past'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'workshops' ) . ' WHERE session_date ' . ( $past ? '<' : '>=' ) . ' %s ORDER BY session_date ' . ( $past ? 'DESC' : 'ASC' ) . ', start_time ASC LIMIT 200', current_time( 'Y-m-d' ) ) ); // phpcs:ignore
	echo '<div class="wrap"><h1 class="wp-heading-inline">Workshop sessions</h1><a class="page-title-action" href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-workshops', array( 'edit' => 'new' ) ) ) . '">Add session</a><hr class="wp-header-end">';
	mossmorrow_admin_notice();
	echo '<ul class="subsubsub"><li><a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-workshops' ) ) . '"' . ( $past ? '' : ' class="current"' ) . '>Upcoming</a> | </li><li><a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-workshops', array( 'past' => 1 ) ) ) . '"' . ( $past ? ' class="current"' : '' ) . '>Past</a></li></ul><br class="clear">';
	mossmorrow_admin_sessions_table( $rows );
	echo '<p class="description">The public list and booking form appear wherever the <code>[mossmorrow_workshop_form]</code> shortcode is placed (the Workshops page).</p></div>';
}

function mossmorrow_admin_workshop_form( $s ) {
	$v = $s ? (array) $s : array( 'id' => 0, 'title' => '', 'craft' => 'clay', 'maker_id' => 0, 'session_date' => gmdate( 'Y-m-d', strtotime( '+7 days', current_time( 'timestamp' ) ) ), 'start_time' => '10:00', 'duration_minutes' => 120, 'price' => 48, 'capacity' => 8, 'location' => get_option( 'mossmorrow_studio_address', 'The Mossmorrow Studio' ), 'description' => '', 'status' => 'open' );
	$makers = get_posts( array( 'post_type' => 'mossmorrow_maker', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	echo '<div class="wrap"><h1>' . ( $s ? 'Edit session' : 'Add session' ) . '</h1><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mm_save_workshop"><input type="hidden" name="id" value="' . (int) $v['id'] . '">';
	wp_nonce_field( 'mm_save_workshop' );
	echo '<table class="form-table mm-form-table">';
	echo '<tr><th><label for="t">Title</label></th><td><input type="text" id="t" name="title" required value="' . esc_attr( $v['title'] ) . '"></td></tr>';
	echo '<tr><th>Craft</th><td><select name="craft">';
	foreach ( mossmorrow_crafts() as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $v['craft'], $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></td></tr><tr><th>Led by</th><td><select name="maker_id"><option value="0">— Mossmorrow team —</option>';
	foreach ( $makers as $m ) {
		echo '<option value="' . (int) $m->ID . '"' . selected( (int) $v['maker_id'], $m->ID, false ) . '>' . esc_html( $m->post_title ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th>Date &amp; start</th><td><input type="date" name="session_date" required value="' . esc_attr( $v['session_date'] ) . '"> <input type="time" name="start_time" required value="' . esc_attr( $v['start_time'] ) . '"></td></tr>';
	echo '<tr><th>Length (minutes)</th><td><input type="number" min="15" step="15" name="duration_minutes" value="' . (int) $v['duration_minutes'] . '"></td></tr>';
	echo '<tr><th>Price per seat</th><td><input type="number" min="0" step="0.01" name="price" value="' . esc_attr( $v['price'] ) . '"></td></tr>';
	echo '<tr><th>Seats</th><td><input type="number" min="1" name="capacity" value="' . (int) $v['capacity'] . '">' . ( $s ? ' <span class="description">' . (int) mossmorrow_workshop_seats_taken( $s->id ) . ' already booked</span>' : '' ) . '</td></tr>';
	echo '<tr><th>Location</th><td><input type="text" name="location" value="' . esc_attr( $v['location'] ) . '"></td></tr>';
	echo '<tr><th>Description</th><td><textarea name="description" rows="4">' . esc_textarea( (string) $v['description'] ) . '</textarea></td></tr>';
	echo '<tr><th>Status</th><td><select name="status"><option value="open"' . selected( $v['status'], 'open', false ) . '>Open for booking</option><option value="closed"' . selected( $v['status'], 'closed', false ) . '>Closed</option></select></td></tr>';
	echo '</table>';
	submit_button( $s ? 'Save session' : 'Add session' );
	echo '</form><p><a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-workshops' ) ) . '">← All sessions</a></p></div>';
}

function mossmorrow_admin_bookings() {
	global $wpdb;
	echo '<div class="wrap"><h1 class="wp-heading-inline">Workshop bookings</h1>' . mossmorrow_csv_button( 'bookings' ) . '<hr class="wp-header-end">'; // phpcs:ignore WordPress.Security.EscapeOutput
	mossmorrow_admin_notice();
	$status   = mossmorrow_status_filters( 'mossmorrow-bookings', array( 'confirmed', 'pending', 'attended', 'cancelled' ), 'bookings' );
	$workshop = isset( $_GET['workshop'] ) ? absint( $_GET['workshop'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$where    = array( '1=1' );
	$args     = array();
	if ( $status ) {
		$where[] = 'b.status = %s';
		$args[]  = $status;
	}
	if ( $workshop ) {
		$where[] = 'b.workshop_id = %d';
		$args[]  = $workshop;
		$ws      = mossmorrow_workshop( $workshop );
		if ( $ws ) {
			echo '<p><strong>Showing bookings for:</strong> ' . esc_html( $ws->title . ' — ' . mossmorrow_workshop_when( $ws, true ) ) . ' · <a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-bookings' ) ) . '">show all</a></p>';
		}
	}
	if ( $search ) {
		$where[] = '(b.name LIKE %s OR b.email LIKE %s OR b.reference LIKE %s)';
		$like    = '%' . $wpdb->esc_like( $search ) . '%';
		array_push( $args, $like, $like, $like );
	}
	$sql  = 'SELECT b.*, w.title, w.session_date, w.start_time FROM ' . mossmorrow_table( 'bookings' ) . ' b LEFT JOIN ' . mossmorrow_table( 'workshops' ) . ' w ON w.id = b.workshop_id WHERE ' . implode( ' AND ', $where ) . ' ORDER BY b.created_at DESC LIMIT 300';
	$rows = $wpdb->get_results( $args ? $wpdb->prepare( $sql, $args ) : $sql ); // phpcs:ignore
	echo '<form class="mm-filters" method="get"><input type="hidden" name="page" value="mossmorrow-bookings"><input type="search" name="s" placeholder="Name, email or reference" value="' . esc_attr( $search ) . '"><button class="button">Search</button></form>';
	if ( ! $rows ) {
		echo '<p>No bookings found.</p></div>';
		return;
	}
	echo '<table class="widefat striped"><thead><tr><th>Reference</th><th>Guest</th><th>Workshop</th><th>Seats</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td><strong>' . esc_html( $r->reference ) . '</strong><br><small>' . esc_html( mysql2date( 'j M Y H:i', $r->created_at ) ) . '</small></td>';
		echo '<td>' . esc_html( $r->name ) . '<br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a>' . ( $r->phone ? '<br>' . esc_html( $r->phone ) : '' ) . '</td>';
		echo '<td>' . ( $r->title ? esc_html( $r->title ) . '<br><small>' . esc_html( mossmorrow_workshop_when( $r, true ) ) . '</small>' : '<em>No session chosen</em>' ) . '</td>';
		echo '<td>' . (int) $r->seats . '</td><td>' . mossmorrow_status_pill( $r->status ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<td>' . ( $r->note ? '<div class="mm-msg"><em>' . esc_html( $r->note ) . '</em></div>' : '' );
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mm_note"><input type="hidden" name="table" value="bookings"><input type="hidden" name="id" value="' . (int) $r->id . '">' . wp_nonce_field( 'mm_note', '_wpnonce', true, false ) . '<textarea name="admin_note" rows="2" placeholder="Private note">' . esc_textarea( (string) $r->admin_note ) . '</textarea><br><button class="button button-small">Save note</button></form></td><td>';
		$acts = array();
		foreach ( array( 'confirmed' => 'Confirm', 'attended' => 'Mark attended', 'cancelled' => 'Cancel' ) as $s => $label ) {
			if ( $r->status !== $s ) {
				$acts[] = mossmorrow_row_link( 'bookings', $r->id, $s, $label, 'cancelled' === $s ? 'Cancel this booking and email the guest?' : '' );
			}
		}
		$acts[] = mossmorrow_row_link( 'bookings', $r->id, 'delete', 'Delete', 'Delete this booking permanently?' );
		echo implode( '<br>', $acts ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table></div>';
}

function mossmorrow_admin_messages() {
	global $wpdb;
	echo '<div class="wrap"><h1 class="wp-heading-inline">Messages</h1>' . mossmorrow_csv_button( 'messages' ) . '<hr class="wp-header-end">'; // phpcs:ignore WordPress.Security.EscapeOutput
	mossmorrow_admin_notice();
	$status = mossmorrow_status_filters( 'mossmorrow-messages', array( 'new', 'read', 'replied' ), 'messages' );
	$rows   = $status ? $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'messages' ) . ' WHERE status = %s ORDER BY id DESC LIMIT 200', $status ) ) : $wpdb->get_results( 'SELECT * FROM ' . mossmorrow_table( 'messages' ) . ' ORDER BY id DESC LIMIT 200' ); // phpcs:ignore
	if ( ! $rows ) {
		echo '<p>No messages.</p></div>';
		return;
	}
	$topics = mossmorrow_contact_topics();
	echo '<table class="widefat striped"><thead><tr><th>From</th><th>Topic</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		$reply = 'mailto:' . rawurlencode( $r->email ) . '?subject=' . rawurlencode( 'Re: your message to Mossmorrow' );
		echo '<tr><td><strong>' . esc_html( $r->name ) . '</strong><br>' . esc_html( $r->email ) . '<br><small>' . esc_html( mysql2date( 'j M Y H:i', $r->created_at ) ) . '</small></td>';
		echo '<td>' . esc_html( isset( $topics[ $r->topic ] ) ? $topics[ $r->topic ] : $r->topic ) . ( $r->order_number ? '<br><small>Order ' . esc_html( $r->order_number ) . '</small>' : '' ) . '</td>';
		echo '<td><div class="mm-msg">' . esc_html( $r->message ) . '</div></td><td>' . mossmorrow_status_pill( $r->status ) . '</td><td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<a href="' . esc_url( $reply ) . '">Reply by email</a><br>';
		foreach ( array( 'read' => 'Mark read', 'replied' => 'Mark replied', 'new' => 'Mark new' ) as $s => $label ) {
			if ( $r->status !== $s ) {
				echo mossmorrow_row_link( 'messages', $r->id, $s, $label ) . '<br>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo mossmorrow_row_link( 'messages', $r->id, 'delete', 'Delete', 'Delete this message?' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table></div>';
}

function mossmorrow_admin_subscribers() {
	global $wpdb;
	echo '<div class="wrap"><h1 class="wp-heading-inline">Newsletter subscribers</h1>' . mossmorrow_csv_button( 'subscribers' ) . '<hr class="wp-header-end">'; // phpcs:ignore WordPress.Security.EscapeOutput
	mossmorrow_admin_notice();
	$status = mossmorrow_status_filters( 'mossmorrow-subscribers', array( 'subscribed', 'unsubscribed' ), 'subscribers' );
	$rows   = $status ? $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'subscribers' ) . ' WHERE status = %s ORDER BY id DESC LIMIT 500', $status ) ) : $wpdb->get_results( 'SELECT * FROM ' . mossmorrow_table( 'subscribers' ) . ' ORDER BY id DESC LIMIT 500' ); // phpcs:ignore
	if ( ! $rows ) {
		echo '<p>No subscribers yet. The sign-up form is in the site footer and at checkout.</p></div>';
		return;
	}
	echo '<table class="widefat striped"><thead><tr><th>Email</th><th>Source</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( ucfirst( $r->source ) ) . '</td><td>' . esc_html( mysql2date( 'j M Y', $r->created_at ) ) . '</td><td>' . mossmorrow_status_pill( $r->status ) . '</td><td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo mossmorrow_row_link( 'subscribers', $r->id, 'subscribed' === $r->status ? 'unsubscribed' : 'subscribed', 'subscribed' === $r->status ? 'Unsubscribe' : 'Resubscribe' ) . ' · ' . mossmorrow_row_link( 'subscribers', $r->id, 'delete', 'Delete', 'Delete this subscriber?' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table><p class="description">Welcome code sent to new subscribers: <code>' . esc_html( MOSSMORROW_WELCOME_CODE ) . '</code> (WooCommerce → Marketing → Coupons).</p></div>';
}

function mossmorrow_admin_applications() {
	global $wpdb;
	echo '<div class="wrap"><h1 class="wp-heading-inline">Maker applications</h1>' . mossmorrow_csv_button( 'applications' ) . '<hr class="wp-header-end">'; // phpcs:ignore WordPress.Security.EscapeOutput
	mossmorrow_admin_notice();
	$status = mossmorrow_status_filters( 'mossmorrow-applications', array( 'new', 'reviewing', 'approved', 'declined' ), 'applications' );
	$rows   = $status ? $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . mossmorrow_table( 'applications' ) . ' WHERE status = %s ORDER BY id DESC LIMIT 200', $status ) ) : $wpdb->get_results( 'SELECT * FROM ' . mossmorrow_table( 'applications' ) . ' ORDER BY id DESC LIMIT 200' ); // phpcs:ignore
	if ( ! $rows ) {
		echo '<p>No applications yet. The form lives on the Sell with us page.</p></div>';
		return;
	}
	$crafts = mossmorrow_crafts();
	echo '<table class="widefat striped"><thead><tr><th>Studio</th><th>Craft &amp; place</th><th>About</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td><strong>' . esc_html( $r->studio ) . '</strong><br>' . esc_html( $r->name ) . '<br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a>' . ( $r->website ? '<br><a href="' . esc_url( $r->website ) . '" target="_blank" rel="noopener">' . esc_html( preg_replace( '#^https?://#', '', $r->website ) ) . '</a>' : '' ) . '</td>';
		echo '<td>' . esc_html( isset( $crafts[ $r->craft ] ) ? $crafts[ $r->craft ] : $r->craft ) . '<br><small>' . esc_html( $r->location ) . '</small><br><small>' . esc_html( mysql2date( 'j M Y', $r->created_at ) ) . '</small></td>';
		echo '<td><div class="mm-msg">' . esc_html( $r->about ) . '</div><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mm_note"><input type="hidden" name="table" value="applications"><input type="hidden" name="id" value="' . (int) $r->id . '">' . wp_nonce_field( 'mm_note', '_wpnonce', true, false ) . '<textarea name="admin_note" rows="2" placeholder="Curation notes">' . esc_textarea( (string) $r->admin_note ) . '</textarea><br><button class="button button-small">Save note</button></form></td>';
		echo '<td>' . mossmorrow_status_pill( $r->status ) . '</td><td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( array( 'reviewing' => 'Reviewing', 'approved' => 'Approve', 'declined' => 'Decline' ) as $s => $label ) {
			if ( $r->status !== $s ) {
				echo mossmorrow_row_link( 'applications', $r->id, $s, $label ) . '<br>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		if ( 'approved' === $r->status ) {
			echo '<a href="' . esc_url( admin_url( 'post-new.php?post_type=mossmorrow_maker&post_title=' . rawurlencode( $r->studio ) ) ) . '">Create maker profile</a><br>';
		}
		echo mossmorrow_row_link( 'applications', $r->id, 'delete', 'Delete', 'Delete this application?' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table></div>';
}

function mossmorrow_admin_setup() {
	echo '<div class="wrap"><h1>Mossmorrow store setup</h1>';
	mossmorrow_admin_notice();
	$status = mossmorrow_setup_status();
	echo '<table class="widefat striped" style="max-width:720px"><tbody>';
	foreach ( $status as $label => $ok ) {
		echo '<tr><td>' . esc_html( $label ) . '</td><td>' . ( $ok ? '<span class="mm-pill mm-pill--confirmed">Done</span>' : '<span class="mm-pill mm-pill--pending">Not yet</span>' ) . '</td></tr>';
	}
	echo '</tbody></table><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin-top:16px"><input type="hidden" name="action" value="mm_setup">';
	wp_nonce_field( 'mm_setup' );
	echo '<p><label><input type="checkbox" name="demo" value="1"> Also add the starter catalogue (makers, products, workshops, stories and reviews) where it is missing</label></p>';
	submit_button( 'Run setup', 'primary', 'submit', false );
	echo '<p class="description">Creates what is missing: pages, menus, payment methods (cash on delivery and bank transfer), US/Canada shipping, the welcome coupon and store options. Nothing you have edited is overwritten.</p></form></div>';
}

/* ---------- Dashboard widget ---------- */

function mossmorrow_dashboard_widget() {
	if ( current_user_can( MOSSMORROW_CAP ) ) {
		wp_add_dashboard_widget( 'mossmorrow_glance', 'Mossmorrow at a glance', 'mossmorrow_dashboard_widget_html' );
	}
}
add_action( 'wp_dashboard_setup', 'mossmorrow_dashboard_widget' );

function mossmorrow_dashboard_widget_html() {
	global $wpdb;
	$new  = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mossmorrow_table( 'messages' ) . " WHERE status = 'new'" ); // phpcs:ignore
	$apps = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mossmorrow_table( 'applications' ) . " WHERE status = 'new'" ); // phpcs:ignore
	$next = mossmorrow_upcoming_workshops( 3 );
	echo '<p><a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-messages', array( 'status' => 'new' ) ) ) . '">' . (int) $new . ' new message' . ( 1 === $new ? '' : 's' ) . '</a> · <a href="' . esc_url( mossmorrow_admin_url( 'mossmorrow-applications', array( 'status' => 'new' ) ) ) . '">' . (int) $apps . ' new maker application' . ( 1 === $apps ? '' : 's' ) . '</a></p>';
	if ( $next ) {
		echo '<p><strong>Next workshops</strong></p><ul>';
		foreach ( $next as $s ) {
			echo '<li>' . esc_html( mossmorrow_workshop_when( $s ) . ' — ' . $s->title ) . ' <em>(' . (int) ( $s->capacity - $s->seats_left ) . '/' . (int) $s->capacity . ' booked)</em></li>';
		}
		echo '</ul>';
	}
}
