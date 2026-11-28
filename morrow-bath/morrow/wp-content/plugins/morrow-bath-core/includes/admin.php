<?php
/**
 * wp-admin: Morrow → Consultations / Refill reminders / Messages / Subscribers
 * / Store setup, plus a dashboard widget. For shop managers and admins.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MORROW_CAP = 'manage_woocommerce';

function morrow_admin_counts() {
	global $wpdb;
	$c = morrow_table( 'consultations' );
	$m = morrow_table( 'messages' );
	return array(
		'pending'  => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $c WHERE status = 'pending'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		'messages' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $m WHERE status = 'new'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	);
}

function morrow_bubble( $n ) {
	return $n ? ' <span class="awaiting-mod count-' . (int) $n . '"><span class="pending-count">' . (int) $n . '</span></span>' : '';
}

function morrow_admin_menu() {
	$c = morrow_admin_counts();
	add_menu_page( 'Morrow', 'Morrow' . morrow_bubble( $c['pending'] + $c['messages'] ), MORROW_CAP, 'morrow-consultations', 'morrow_admin_consultations_page', 'dashicons-image-rotate', 56 );
	add_submenu_page( 'morrow-consultations', 'Refill consultations', 'Consultations' . morrow_bubble( $c['pending'] ), MORROW_CAP, 'morrow-consultations', 'morrow_admin_consultations_page' );
	add_submenu_page( 'morrow-consultations', 'Refill reminders', 'Refill reminders', MORROW_CAP, 'morrow-reminders', 'morrow_admin_reminders_page' );
	add_submenu_page( 'morrow-consultations', 'Messages', 'Messages' . morrow_bubble( $c['messages'] ), MORROW_CAP, 'morrow-messages', 'morrow_admin_messages_page' );
	add_submenu_page( 'morrow-consultations', 'Subscribers', 'Subscribers', MORROW_CAP, 'morrow-subscribers', 'morrow_admin_subscribers_page' );
	add_submenu_page( 'morrow-consultations', 'Store setup', 'Store setup', 'manage_options', 'morrow-setup', 'morrow_admin_setup_page' );
}
add_action( 'admin_menu', 'morrow_admin_menu' );

function morrow_admin_styles( $hook ) {
	if ( false === strpos( $hook, 'morrow' ) && 'index.php' !== $hook ) {
		return;
	}
	wp_add_inline_style(
		'common',
		'.mb-admin .mb-status{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;font-weight:600;background:#f0f0f1}
		.mb-status--pending,.mb-status--new,.mb-status--paused{background:#fcf0c3;color:#6d4c00}
		.mb-status--confirmed,.mb-status--replied,.mb-status--subscribed,.mb-status--active{background:#d7f0dc;color:#0b5c1c}
		.mb-status--cancelled,.mb-status--unsubscribed,.mb-status--stopped{background:#f6d6d6;color:#8a1f11}
		.mb-status--completed,.mb-status--read{background:#dde7f7;color:#1d3f7a}
		.mb-admin td form{display:inline}.mb-admin .mb-actions .button{margin:0 4px 4px 0}
		.mb-admin .mb-msg{white-space:pre-wrap;max-width:560px}.mb-admin .mb-muted{color:#646970}
		.mb-admin .mb-box{background:#fff;border:1px solid #c3c4c7;padding:4px 16px 12px;margin:12px 0;max-width:960px}
		.mb-admin .mb-box .mb-row{display:flex;flex-wrap:wrap;gap:12px}.mb-admin .mb-box label{display:block;font-weight:600;margin:8px 0 3px}
		.mb-dash ul{margin:0}.mb-dash li{display:flex;justify-content:space-between;gap:8px;border-bottom:1px solid #f0f0f1;padding:6px 0}
		.mb-dash .mb-kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:10px}.mb-dash .mb-kpis div{background:#f6f7f7;padding:8px;text-align:center}.mb-dash .mb-kpis b{display:block;font-size:20px}'
	);
}
add_action( 'admin_enqueue_scripts', 'morrow_admin_styles' );

/* ------------------------------------------------------------ Shared bits */

function morrow_admin_action_form( $action, $id, $label, $extra = array(), $class = 'button', $confirm = '' ) {
	$html = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>'
		. '<input type="hidden" name="action" value="' . esc_attr( $action ) . '"><input type="hidden" name="id" value="' . (int) $id . '">';
	foreach ( $extra as $k => $v ) {
		$html .= '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
	}
	return $html . wp_nonce_field( $action . '_' . $id, '_wpnonce', true, false ) . '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function morrow_admin_check( $action, $id ) {
	if ( ! current_user_can( MORROW_CAP ) ) {
		wp_die( 'You are not allowed to do that.', 403 );
	}
	check_admin_referer( $action . '_' . $id );
}

function morrow_admin_back( $page, $notice ) {
	$url = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=' . $page );
	wp_safe_redirect( add_query_arg( 'mb_notice', rawurlencode( $notice ), remove_query_arg( array( 'mb_notice' ), $url ) ) );
	exit;
}

function morrow_admin_notice() {
	if ( isset( $_GET['mb_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['mb_notice'] ) ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
}

function morrow_status_pill( $status, $labels ) {
	return '<span class="mb-status mb-status--' . esc_attr( $status ) . '">' . esc_html( $labels[ $status ] ?? ucfirst( $status ) ) . '</span>';
}

/**
 * Filter tabs + search + paging for one of our tables.
 *
 * @param array $cfg table, page, tabs (key => [label, where-sql]), search (cols), order, per.
 * @return array [ rows, total, status, search, paged ]
 */
function morrow_admin_query( $cfg ) {
	global $wpdb;
	$t      = morrow_table( $cfg['table'] );
	$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : array_key_first( $cfg['tabs'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$status = isset( $cfg['tabs'][ $status ] ) ? $status : array_key_first( $cfg['tabs'] );
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per    = $cfg['per'] ?? 30;
	$where  = array( $cfg['tabs'][ $status ][1] );
	$args   = array();
	if ( $search ) {
		$like = '%' . $wpdb->esc_like( $search ) . '%';
		$or   = array();
		foreach ( $cfg['search'] as $col ) {
			$or[]   = "$col LIKE %s";
			$args[] = $like;
		}
		$where[] = '(' . implode( ' OR ', $or ) . ')';
	}
	$w     = implode( ' AND ', $where );
	$total = (int) $wpdb->get_var( $args ? $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE $w", $args ) : "SELECT COUNT(*) FROM $t WHERE $w" ); // phpcs:ignore
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE $w ORDER BY {$cfg['order']} LIMIT %d OFFSET %d", array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ), ARRAY_A ); // phpcs:ignore
	return array( $rows, $total, $status, $search, $paged, $per );
}

function morrow_admin_tabs_and_search( $cfg, $status, $search ) {
	global $wpdb;
	$t     = morrow_table( $cfg['table'] );
	$links = array();
	foreach ( $cfg['tabs'] as $key => $tab ) {
		$n       = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t WHERE {$tab[1]}" ); // phpcs:ignore
		$links[] = '<li><a href="' . esc_url( admin_url( 'admin.php?page=' . $cfg['page'] . '&status=' . $key ) ) . '"' . ( $status === $key ? ' class="current"' : '' ) . '>' . esc_html( $tab[0] ) . '</a> <span class="count">(' . $n . ')</span>';
	}
	echo '<ul class="subsubsub">' . implode( ' |</li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<form method="get" class="search-box"><input type="hidden" name="page" value="' . esc_attr( $cfg['page'] ) . '"><input type="hidden" name="status" value="' . esc_attr( $status ) . '"><input type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="Search"><button class="button">Search</button> ';
	echo '<a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=morrow_export&table=' . $cfg['table'] . '&status=' . $status ), 'morrow_export_' . $cfg['table'] ) ) . '">Export CSV</a></form>';
}

function morrow_admin_pagination( $cfg, $total, $paged, $per ) {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput
		array(
			'base'    => add_query_arg( 'paged', '%#%' ),
			'format'  => '',
			'current' => $paged,
			'total'   => $pages,
		)
	) . '</div></div>';
}

/* ============================================================ Consultations */

function morrow_admin_consult_cfg() {
	$today = esc_sql( current_time( 'Y-m-d' ) );
	return array(
		'table'  => 'consultations',
		'page'   => 'morrow-consultations',
		'tabs'   => array(
			'upcoming'  => array( 'Upcoming', "consult_date >= '$today' AND status IN ('pending','confirmed')" ),
			'pending'   => array( 'Pending', "status = 'pending'" ),
			'confirmed' => array( 'Confirmed', "status = 'confirmed'" ),
			'completed' => array( 'Completed', "status = 'completed'" ),
			'cancelled' => array( 'Cancelled', "status = 'cancelled'" ),
			'all'       => array( 'All', '1=1' ),
		),
		'search' => array( 'name', 'email', 'reference', 'phone' ),
		'order'  => 'consult_date ASC, time_slot ASC',
	);
}

function morrow_admin_consultations_page() {
	$cfg = morrow_admin_consult_cfg();
	list( $rows, $total, $status, $search, $paged, $per ) = morrow_admin_query( $cfg );
	$sessions = morrow_consult_sessions();
	$methods  = morrow_consult_methods();
	$statuses = morrow_consult_statuses();

	echo '<div class="wrap mb-admin"><h1 class="wp-heading-inline">Refill consultations</h1> <a href="#mb-add" class="page-title-action" onclick="document.getElementById(\'mb-add\').open=true">Add booking</a><hr class="wp-header-end">';
	morrow_admin_notice();
	morrow_admin_tabs_and_search( $cfg, $status, $search );

	// Staff booking form (phone / walk-in requests).
	echo '<details id="mb-add" class="mb-box"><summary><b>Add a consultation for a customer</b></summary><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="morrow_consult_add">' . wp_nonce_field( 'morrow_consult_add_0', '_wpnonce', true, false ) . '<div class="mb-row">'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><label>Session</label><select name="session_type">';
	foreach ( $sessions as $k => $s ) {
		echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $s[0] ) . '</option>';
	}
	echo '</select></p><p><label>Date</label><input type="date" name="consult_date" required></p><p><label>Time</label><select name="time_slot">';
	foreach ( morrow_consult_all_slots() as $s ) {
		echo '<option value="' . esc_attr( $s ) . '">' . esc_html( morrow_time_label( $s ) ) . '</option>';
	}
	echo '</select></p><p><label>How</label><select name="contact_method">';
	foreach ( $methods as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>';
	}
	echo '</select></p></div><div class="mb-row"><p><label>Name</label><input name="name" required></p><p><label>Email</label><input type="email" name="email" required></p><p><label>Phone</label><input name="phone"></p></div>';
	echo '<p><label>Note</label><textarea name="routine_note" rows="2" cols="70"></textarea></p><p><label><input type="checkbox" name="notify" value="1" checked> Email the customer a confirmation</label></p><p><button class="button button-primary">Add confirmed booking</button></p></form></details>';

	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:105px">Reference</th><th>When</th><th>Customer</th><th>Session</th><th>Routine note</th><th style="width:95px">Status</th><th style="width:270px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="7">No consultations here yet.</td></tr>';
	}
	foreach ( $rows as $r ) {
		echo '<tr><td><b>' . esc_html( $r['reference'] ) . '</b><br><span class="mb-muted">' . esc_html( mysql2date( 'M j, H:i', $r['created_at'] ) ) . '</span></td>';
		echo '<td>' . esc_html( morrow_date_label( $r['consult_date'] ) ) . '<br><b>' . esc_html( morrow_time_label( $r['time_slot'] ) ) . '</b></td>';
		echo '<td>' . esc_html( $r['name'] ) . '<br><a href="mailto:' . esc_attr( $r['email'] ) . '">' . esc_html( $r['email'] ) . '</a>' . ( $r['phone'] ? '<br>' . esc_html( $r['phone'] ) : '' ) . '</td>';
		echo '<td>' . esc_html( $sessions[ $r['session_type'] ][0] ?? $r['session_type'] ) . '<br><span class="mb-muted">' . esc_html( $methods[ $r['contact_method'] ] ?? '' ) . '</span></td>';
		echo '<td><div class="mb-msg">' . esc_html( wp_trim_words( (string) $r['routine_note'], 30 ) ) . '</div></td>';
		echo '<td>' . morrow_status_pill( $r['status'], $statuses ) . '</td><td class="mb-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( array( 'confirmed' => 'Confirm', 'completed' => 'Complete', 'cancelled' => 'Cancel' ) as $to => $label ) {
			if ( $r['status'] !== $to && ! ( 'completed' === $r['status'] && 'cancelled' === $to ) ) {
				echo morrow_admin_action_form( 'morrow_consult_status', $r['id'], $label, array( 'status' => $to ), 'confirmed' === $to ? 'button button-primary' : 'button', 'cancelled' === $to ? 'Cancel this consultation and email the customer?' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo morrow_admin_action_form( 'morrow_consult_delete', $r['id'], 'Delete', array(), 'button-link-delete', 'Delete this booking permanently?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $cfg, $total, $paged, $per );
	echo '</div>';
}

add_action(
	'admin_post_morrow_consult_status',
	function () {
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_consult_status', $id );
		$status = sanitize_key( wp_unslash( $_POST['status'] ?? '' ) );
		$ok     = morrow_set_consult_status( $id, $status );
		morrow_admin_back( 'morrow-consultations', $ok ? 'Consultation marked ' . $status . ( in_array( $status, array( 'confirmed', 'cancelled' ), true ) ? ' and the customer was emailed.' : '.' ) : 'Nothing changed.' );
	}
);

add_action(
	'admin_post_morrow_consult_delete',
	function () {
		global $wpdb;
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_consult_delete', $id );
		$wpdb->delete( morrow_table( 'consultations' ), array( 'id' => $id ) );
		morrow_admin_back( 'morrow-consultations', 'Booking deleted.' );
	}
);

add_action(
	'admin_post_morrow_consult_add',
	function () {
		morrow_admin_check( 'morrow_consult_add', 0 );
		$in = array();
		foreach ( array( 'session_type', 'consult_date', 'time_slot', 'name', 'email', 'phone', 'contact_method', 'routine_note' ) as $k ) {
			$in[ $k ] = isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised in morrow_validate_consult().
		}
		list( $errors, $clean ) = morrow_validate_consult( $in, true );
		if ( $errors ) {
			morrow_admin_back( 'morrow-consultations', 'Not added: ' . implode( ' ', $errors ) );
		}
		$c = morrow_create_consult( $clean, 'confirmed' );
		if ( is_wp_error( $c ) ) {
			morrow_admin_back( 'morrow-consultations', 'Not added: ' . $c->get_error_message() );
		}
		if ( ! empty( $_POST['notify'] ) ) {
			morrow_consult_email_customer( $c, 'confirmed' );
		}
		morrow_admin_back( 'morrow-consultations', 'Consultation ' . $c['reference'] . ' added.' );
	}
);

/* ========================================================= Refill reminders */

function morrow_admin_reminder_cfg() {
	$today = esc_sql( current_time( 'Y-m-d' ) );
	return array(
		'table'  => 'refill_reminders',
		'page'   => 'morrow-reminders',
		'tabs'   => array(
			'active'  => array( 'Active', "status = 'active'" ),
			'due'     => array( 'Due now', "status = 'active' AND next_send <= '$today'" ),
			'paused'  => array( 'Paused', "status = 'paused'" ),
			'stopped' => array( 'Stopped', "status = 'stopped'" ),
			'all'     => array( 'All', '1=1' ),
		),
		'search' => array( 'email' ),
		'order'  => 'next_send ASC, id ASC',
	);
}

function morrow_admin_reminders_page() {
	$cfg = morrow_admin_reminder_cfg();
	list( $rows, $total, $status, $search, $paged, $per ) = morrow_admin_query( $cfg );
	$last = get_option( 'morrow_reminders_last_run' );
	$next = wp_next_scheduled( 'morrow_send_refill_reminders' );

	echo '<div class="wrap mb-admin"><h1 class="wp-heading-inline">Refill reminders</h1><hr class="wp-header-end">';
	morrow_admin_notice();
	echo '<p class="mb-muted">Reminder emails go out daily' . ( $next ? ' (next run ' . esc_html( get_date_from_gmt( gmdate( 'Y-m-d H:i:s', $next ), 'M j, g:i a' ) ) . ')' : '' ) . '.'
		. ( $last ? ' Last run ' . esc_html( mysql2date( 'M j, g:i a', $last['time'] ) ) . ': ' . (int) $last['sent'] . ' sent.' : '' ) . '</p>';
	echo '<p>' . morrow_admin_action_form( 'morrow_reminders_run', 0, 'Send due reminders now', array(), 'button button-secondary' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	morrow_admin_tabs_and_search( $cfg, $status, $search );

	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>Customer</th><th>Product</th><th style="width:90px">Every</th><th>Next email</th><th style="width:90px">Sent</th><th style="width:80px">Source</th><th style="width:90px">Status</th><th style="width:200px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="8">No reminders here.</td></tr>';
	}
	foreach ( $rows as $r ) {
		$product = wc_get_product( $r['product_id'] );
		echo '<tr><td><a href="mailto:' . esc_attr( $r['email'] ) . '">' . esc_html( $r['email'] ) . '</a>' . ( $r['user_id'] ? '<br><a class="mb-muted" href="' . esc_url( get_edit_user_link( $r['user_id'] ) ) . '">Customer #' . (int) $r['user_id'] . '</a>' : '' ) . '</td>';
		echo '<td>' . ( $product ? '<a href="' . esc_url( get_edit_post_link( $product->get_id() ) ) . '">' . esc_html( $product->get_name() ) . '</a>' : '<em>Deleted product</em>' ) . '</td>';
		echo '<td>' . (int) $r['interval_days'] . ' days</td><td>' . esc_html( morrow_date_label( $r['next_send'] ) ) . '</td>';
		echo '<td>' . (int) $r['times_sent'] . ( $r['last_sent'] ? '<br><span class="mb-muted">' . esc_html( mysql2date( 'M j', $r['last_sent'] ) ) . '</span>' : '' ) . '</td>';
		echo '<td>' . esc_html( ucfirst( $r['source'] ) ) . '</td><td>' . morrow_status_pill( $r['status'], morrow_reminder_statuses() ) . '</td><td class="mb-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( 'active' === $r['status'] ) {
			echo morrow_admin_action_form( 'morrow_reminder_send', $r['id'], 'Send now' ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo morrow_admin_action_form( 'morrow_reminder_status', $r['id'], 'Pause', array( 'status' => 'paused' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			echo morrow_admin_action_form( 'morrow_reminder_status', $r['id'], 'Activate', array( 'status' => 'active' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( 'stopped' !== $r['status'] ) {
			echo morrow_admin_action_form( 'morrow_reminder_status', $r['id'], 'Stop', array( 'status' => 'stopped' ), 'button-link-delete' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $cfg, $total, $paged, $per );
	echo '</div>';
}

add_action(
	'admin_post_morrow_reminders_run',
	function () {
		morrow_admin_check( 'morrow_reminders_run', 0 );
		$n = morrow_send_due_reminders();
		morrow_admin_back( 'morrow-reminders', sprintf( '%d reminder email(s) sent.', $n ) );
	}
);

add_action(
	'admin_post_morrow_reminder_send',
	function () {
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_reminder_send', $id );
		$r = morrow_reminder_get( $id );
		if ( $r ) {
			morrow_reminder_send( $r );
			global $wpdb;
			$wpdb->update(
				morrow_table( 'refill_reminders' ),
				array(
					'last_sent'  => current_time( 'mysql' ),
					'times_sent' => (int) $r['times_sent'] + 1,
				),
				array( 'id' => $id )
			);
		}
		morrow_admin_back( 'morrow-reminders', $r ? 'Reminder emailed to ' . $r['email'] . '.' : 'Reminder not found.' );
	}
);

add_action(
	'admin_post_morrow_reminder_status',
	function () {
		global $wpdb;
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_reminder_status', $id );
		$status = sanitize_key( wp_unslash( $_POST['status'] ?? '' ) );
		if ( isset( morrow_reminder_statuses()[ $status ] ) ) {
			$data = array( 'status' => $status );
			$r    = morrow_reminder_get( $id );
			if ( 'active' === $status && $r && $r['next_send'] < current_time( 'Y-m-d' ) ) {
				$data['next_send'] = ( new DateTimeImmutable( 'today', wp_timezone() ) )->modify( '+' . (int) $r['interval_days'] . ' days' )->format( 'Y-m-d' );
			}
			$wpdb->update( morrow_table( 'refill_reminders' ), $data, array( 'id' => $id ) );
		}
		morrow_admin_back( 'morrow-reminders', 'Reminder updated.' );
	}
);

/* ================================================================ Messages */

function morrow_admin_messages_page() {
	$cfg = array(
		'table'  => 'messages',
		'page'   => 'morrow-messages',
		'tabs'   => array(
			'new'     => array( 'New', "status = 'new'" ),
			'read'    => array( 'Read', "status = 'read'" ),
			'replied' => array( 'Replied', "status = 'replied'" ),
			'all'     => array( 'All', '1=1' ),
		),
		'search' => array( 'name', 'email', 'message', 'order_number' ),
		'order'  => 'created_at DESC',
	);
	list( $rows, $total, $status, $search, $paged, $per ) = morrow_admin_query( $cfg );
	$topics = morrow_contact_topics();
	echo '<div class="wrap mb-admin"><h1>Messages</h1>';
	morrow_admin_notice();
	morrow_admin_tabs_and_search( $cfg, $status, $search );
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:130px">Received</th><th style="width:210px">From</th><th style="width:160px">Topic</th><th>Message</th><th style="width:85px">Status</th><th style="width:230px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="6">No messages here.</td></tr>';
	}
	foreach ( $rows as $r ) {
		$reply = 'mailto:' . rawurlencode( $r['email'] ) . '?subject=' . rawurlencode( 'Re: your message to Morrow Bath' );
		echo '<tr><td>' . esc_html( mysql2date( 'M j, Y g:i a', $r['created_at'] ) ) . '</td><td>' . esc_html( $r['name'] ) . '<br><a href="' . esc_url( $reply ) . '">' . esc_html( $r['email'] ) . '</a></td>';
		echo '<td>' . esc_html( $topics[ $r['topic'] ] ?? $r['topic'] ) . ( $r['order_number'] ? '<br><span class="mb-muted">Order ' . esc_html( $r['order_number'] ) . '</span>' : '' ) . '</td>';
		echo '<td><div class="mb-msg">' . esc_html( $r['message'] ) . '</div></td><td>' . morrow_status_pill( $r['status'], array( 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied' ) ) . '</td><td class="mb-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( array( 'read' => 'Mark read', 'replied' => 'Mark replied' ) as $to => $label ) {
			if ( $r['status'] !== $to ) {
				echo morrow_admin_action_form( 'morrow_message_status', $r['id'], $label, array( 'status' => $to ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo morrow_admin_action_form( 'morrow_message_delete', $r['id'], 'Delete', array(), 'button-link-delete', 'Delete this message?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $cfg, $total, $paged, $per );
	echo '</div>';
}

add_action(
	'admin_post_morrow_message_status',
	function () {
		global $wpdb;
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_message_status', $id );
		$status = sanitize_key( wp_unslash( $_POST['status'] ?? '' ) );
		if ( in_array( $status, array( 'new', 'read', 'replied' ), true ) ) {
			$wpdb->update( morrow_table( 'messages' ), array( 'status' => $status ), array( 'id' => $id ) );
		}
		morrow_admin_back( 'morrow-messages', 'Message updated.' );
	}
);

add_action(
	'admin_post_morrow_message_delete',
	function () {
		global $wpdb;
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_message_delete', $id );
		$wpdb->delete( morrow_table( 'messages' ), array( 'id' => $id ) );
		morrow_admin_back( 'morrow-messages', 'Message deleted.' );
	}
);

/* ============================================================= Subscribers */

function morrow_admin_subscribers_page() {
	$cfg = array(
		'table'  => 'subscribers',
		'page'   => 'morrow-subscribers',
		'tabs'   => array(
			'subscribed'   => array( 'Subscribed', "status = 'subscribed'" ),
			'unsubscribed' => array( 'Unsubscribed', "status = 'unsubscribed'" ),
			'all'          => array( 'All', '1=1' ),
		),
		'search' => array( 'email', 'first_name' ),
		'order'  => 'created_at DESC',
		'per'    => 50,
	);
	list( $rows, $total, $status, $search, $paged, $per ) = morrow_admin_query( $cfg );
	echo '<div class="wrap mb-admin"><h1>Newsletter subscribers</h1>';
	morrow_admin_notice();
	echo '<p class="mb-muted">New subscribers are emailed the welcome code <code>' . esc_html( MORROW_WELCOME_COUPON ) . '</code>. Export the list as CSV to import it into your email tool.</p>';
	morrow_admin_tabs_and_search( $cfg, $status, $search );
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>Email</th><th>Name</th><th>Source</th><th>Joined</th><th>Status</th><th style="width:200px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="6">No subscribers here.</td></tr>';
	}
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r['email'] ) . '</td><td>' . esc_html( $r['first_name'] ) . '</td><td>' . esc_html( ucfirst( $r['source'] ) ) . '</td><td>' . esc_html( mysql2date( 'M j, Y', $r['created_at'] ) ) . '</td>';
		echo '<td>' . morrow_status_pill( $r['status'], array( 'subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed' ) ) . '</td><td class="mb-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( 'subscribed' === $r['status'] ) {
			echo morrow_admin_action_form( 'morrow_subscriber_status', $r['id'], 'Unsubscribe', array( 'status' => 'unsubscribed' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo morrow_admin_action_form( 'morrow_subscriber_delete', $r['id'], 'Delete', array(), 'button-link-delete', 'Delete this subscriber (GDPR erase)?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $cfg, $total, $paged, $per );
	echo '</div>';
}

add_action(
	'admin_post_morrow_subscriber_status',
	function () {
		global $wpdb;
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_subscriber_status', $id );
		$wpdb->update( morrow_table( 'subscribers' ), array( 'status' => 'unsubscribed' ), array( 'id' => $id ) );
		morrow_admin_back( 'morrow-subscribers', 'Subscriber unsubscribed.' );
	}
);

add_action(
	'admin_post_morrow_subscriber_delete',
	function () {
		global $wpdb;
		$id = absint( $_POST['id'] ?? 0 );
		morrow_admin_check( 'morrow_subscriber_delete', $id );
		$wpdb->delete( morrow_table( 'subscribers' ), array( 'id' => $id ) );
		morrow_admin_back( 'morrow-subscribers', 'Subscriber deleted.' );
	}
);

/* ================================================================ CSV export */

add_action(
	'admin_post_morrow_export',
	function () {
		$table   = sanitize_key( wp_unslash( $_GET['table'] ?? '' ) );
		$allowed = array( 'consultations', 'refill_reminders', 'messages', 'subscribers' );
		if ( ! in_array( $table, $allowed, true ) || ! current_user_can( MORROW_CAP ) ) {
			wp_die( 'Not allowed.', 403 );
		}
		check_admin_referer( 'morrow_export_' . $table );
		global $wpdb;
		$t    = morrow_table( $table );
		$rows = $wpdb->get_results( "SELECT * FROM $t ORDER BY id ASC", ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=morrow-' . str_replace( '_', '-', $table ) . '-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // Excel-friendly UTF-8 BOM.
		if ( $rows ) {
			unset( $rows[0]['token'] );
			fputcsv( $out, array_keys( $rows[0] ) );
			foreach ( $rows as $row ) {
				unset( $row['token'] );
				// Neutralise spreadsheet formulas in user-supplied text.
				$row = array_map(
					function ( $v ) {
						return is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v;
					},
					$row
				);
				fputcsv( $out, $row );
			}
		}
		fclose( $out );
		exit;
	}
);

/* ============================================================== Store setup */

function morrow_admin_setup_page() {
	echo '<div class="wrap mb-admin"><h1>Morrow store setup</h1>';
	morrow_admin_notice();
	echo '<div class="mb-box"><p>Creates or repairs everything the theme expects: shop categories (hair, body, face, refills), the starter catalogue with refill details, store pages (Refill consultation, Contact, Shipping &amp; returns, Terms, Privacy, Journal), menus, shipping zones, payment methods and the welcome coupon.</p>';
	echo '<p>It is safe to run more than once: existing items are kept and only missing ones are added.</p>';
	echo morrow_admin_action_form( 'morrow_run_setup', 0, 'Run store setup', array(), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div>';
	$log = get_option( 'morrow_setup_log' );
	if ( $log ) {
		echo '<h2>Last run</h2><pre style="background:#fff;border:1px solid #c3c4c7;padding:12px;max-width:960px;white-space:pre-wrap">' . esc_html( implode( "\n", (array) $log ) ) . '</pre>';
	}
	echo '</div>';
}

add_action(
	'admin_post_morrow_run_setup',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.', 403 );
		}
		check_admin_referer( 'morrow_run_setup_0' );
		$log = morrow_core_setup_store();
		morrow_admin_back( 'morrow-setup', 'Store setup finished (' . count( $log ) . ' steps).' );
	}
);

/* ========================================================= Dashboard widget */

function morrow_dashboard_widget() {
	global $wpdb;
	$c     = morrow_table( 'consultations' );
	$today = current_time( 'Y-m-d' );
	$k     = array(
		'Pending'     => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $c WHERE status = 'pending'" ), // phpcs:ignore
		'Messages'    => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . morrow_table( 'messages' ) . " WHERE status = 'new'" ), // phpcs:ignore
		'Reminders'   => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . morrow_table( 'refill_reminders' ) . " WHERE status = 'active'" ), // phpcs:ignore
		'Subscribers' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . morrow_table( 'subscribers' ) . " WHERE status = 'subscribed'" ), // phpcs:ignore
	);
	echo '<div class="mb-dash"><div class="mb-kpis">';
	foreach ( $k as $label => $n ) {
		echo '<div><b>' . (int) $n . '</b>' . esc_html( $label ) . '</div>';
	}
	echo '</div><h3>Next consultations</h3>';
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $c WHERE consult_date >= %s AND status IN ('pending','confirmed') ORDER BY consult_date, time_slot LIMIT 5", $today ), ARRAY_A ); // phpcs:ignore
	if ( ! $rows ) {
		echo '<p>No upcoming consultations.</p>';
	} else {
		echo '<ul>';
		foreach ( $rows as $r ) {
			echo '<li><span>' . esc_html( mysql2date( 'D M j', $r['consult_date'] ) . ' · ' . morrow_time_label( $r['time_slot'] ) . ' · ' . $r['name'] ) . '</span>' . morrow_status_pill( $r['status'], morrow_consult_statuses() ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
	}
	echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=morrow-consultations' ) ) . '">All consultations →</a></p></div>';
}

add_action(
	'wp_dashboard_setup',
	function () {
		if ( current_user_can( MORROW_CAP ) ) {
			wp_add_dashboard_widget( 'morrow_dashboard', 'Morrow Bath at a glance', 'morrow_dashboard_widget' );
		}
	}
);
