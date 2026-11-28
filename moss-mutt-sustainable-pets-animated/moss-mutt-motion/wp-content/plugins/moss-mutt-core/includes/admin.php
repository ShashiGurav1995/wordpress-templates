<?php
/**
 * wp-admin: Moss & Mutt → Overview / Swap sessions / Messages / Subscribers /
 * Rescue impact / Settings, CSV exports and a dashboard widget.
 * Available to shop managers and administrators (manage_woocommerce).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MMC_CAP = 'manage_woocommerce';

function mmc_admin_counts() {
	global $wpdb;
	$s = mmc_table( 'swap_sessions' );
	$m = mmc_table( 'messages' );
	return array(
		'pending'  => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $s WHERE status = 'pending'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		'messages' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM $m WHERE status = 'new'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	);
}

function mmc_bubble( $n ) {
	return $n ? ' <span class="awaiting-mod count-' . (int) $n . '"><span class="pending-count">' . (int) $n . '</span></span>' : '';
}

function mmc_admin_menu() {
	$c = mmc_admin_counts();
	add_menu_page( 'Moss & Mutt', 'Moss &amp; Mutt' . mmc_bubble( $c['pending'] + $c['messages'] ), MMC_CAP, 'mmc-overview', 'mmc_admin_overview_page', 'dashicons-pets', 56 );
	add_submenu_page( 'mmc-overview', 'Moss & Mutt overview', 'Overview', MMC_CAP, 'mmc-overview', 'mmc_admin_overview_page' );
	add_submenu_page( 'mmc-overview', 'Eco Swap Sessions', 'Swap sessions' . mmc_bubble( $c['pending'] ), MMC_CAP, 'mmc-sessions', 'mmc_admin_sessions_page' );
	add_submenu_page( 'mmc-overview', 'Messages', 'Messages' . mmc_bubble( $c['messages'] ), MMC_CAP, 'mmc-messages', 'mmc_admin_messages_page' );
	add_submenu_page( 'mmc-overview', 'Subscribers', 'Subscribers', MMC_CAP, 'mmc-subscribers', 'mmc_admin_subscribers_page' );
	add_submenu_page( 'mmc-overview', 'Rescue impact', 'Rescue impact', MMC_CAP, 'mmc-impact', 'mmc_admin_impact_page' );
	add_submenu_page( 'mmc-overview', 'Moss & Mutt settings', 'Settings & setup', MMC_CAP, 'mmc-settings', 'mmc_admin_settings_page' );
}
add_action( 'admin_menu', 'mmc_admin_menu' );

function mmc_admin_styles( $hook ) {
	if ( false === strpos( $hook, 'mmc-' ) && 'index.php' !== $hook ) {
		return;
	}
	wp_add_inline_style(
		'common',
		'.mm-admin .mm-status{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;font-weight:600;background:#f0f0f1}
		.mm-status--pending,.mm-status--new,.mm-status--pledged{background:#fcf0c3;color:#6d4c00}
		.mm-status--confirmed,.mm-status--replied,.mm-status--subscribed,.mm-status--paid{background:#d7f0dc;color:#0b5c1c}
		.mm-status--cancelled,.mm-status--unsubscribed,.mm-status--void,.mm-status--no-show{background:#f6d6d6;color:#8a1f11}
		.mm-status--completed,.mm-status--read{background:#dde7f7;color:#1d3f7a}.mm-status--archived{background:#eee;color:#555}
		.mm-admin td form{display:inline}.mm-admin .mm-actions .button{margin:0 4px 4px 0}
		.mm-admin .mm-msg{white-space:pre-wrap;max-width:560px}.mm-admin .mm-past td{opacity:.65}
		.mm-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin:16px 0;max-width:1100px}
		.mm-card{background:#fff;border:1px solid #c3c4c7;border-left:4px solid #35634b;padding:12px 16px}
		.mm-card b{display:block;font-size:26px;line-height:1.2;margin-top:4px}.mm-card a{text-decoration:none}
		.mm-box{background:#fff;border:1px solid #c3c4c7;padding:4px 18px 14px;margin:14px 0;max-width:1100px}
		.mm-recs{columns:3 220px;margin:6px 0 12px}.mm-recs label{display:block;break-inside:avoid;margin:2px 0}
		.mm-dash ul{margin:0}.mm-dash li{display:flex;justify-content:space-between;gap:8px;border-bottom:1px solid #f0f0f1;padding:6px 0}'
	);
}
add_action( 'admin_enqueue_scripts', 'mmc_admin_styles' );

/* ------------------------------------------------------------- Helpers */

function mmc_admin_action_form( $action, $id, $label, $extra = array(), $class = 'button', $confirm = '' ) {
	$html = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>'
		. '<input type="hidden" name="action" value="' . esc_attr( $action ) . '"><input type="hidden" name="id" value="' . esc_attr( $id ) . '">';
	foreach ( $extra as $k => $v ) {
		$html .= '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">';
	}
	return $html . wp_nonce_field( $action . '_' . $id, '_wpnonce', true, false ) . '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function mmc_admin_check( $action, $id ) {
	if ( ! current_user_can( MMC_CAP ) ) {
		wp_die( 'You are not allowed to do that.', 403 );
	}
	check_admin_referer( $action . '_' . $id );
}

function mmc_admin_back( $page, $notice, $args = array() ) {
	$url = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=' . $page );
	wp_safe_redirect( add_query_arg( array_merge( array( 'mm_notice' => rawurlencode( $notice ) ), $args ), remove_query_arg( array( 'mm_notice' ), $url ) ) );
	exit;
}

function mmc_admin_notice() {
	if ( isset( $_GET['mm_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['mm_notice'] ) ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
}

function mmc_status_pill( $status, $labels ) {
	return '<span class="mm-status mm-status--' . esc_attr( $status ) . '">' . esc_html( $labels[ $status ] ?? ucfirst( $status ) ) . '</span>';
}

function mmc_admin_tabs( $page, $current, $tabs, $counts = array() ) {
	$links = array();
	foreach ( $tabs as $key => $label ) {
		$n       = isset( $counts[ $key ] ) ? ' <span class="count">(' . (int) $counts[ $key ] . ')</span>' : '';
		$links[] = '<li><a href="' . esc_url( admin_url( 'admin.php?page=' . $page . '&status=' . $key ) ) . '"' . ( $current === $key ? ' class="current"' : '' ) . '>' . esc_html( $label ) . '</a>' . $n;
	}
	echo '<ul class="subsubsub">' . implode( ' |</li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

function mmc_admin_pagination( $total, $per, $paged ) {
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

/* ============================================================ Overview */

function mmc_admin_overview_page() {
	global $wpdb;
	$s        = mmc_table( 'swap_sessions' );
	$today    = current_time( 'Y-m-d' );
	$counts   = mmc_admin_counts();
	$upcoming = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $s WHERE session_date >= %s AND status IN ('pending','confirmed') ORDER BY session_date, time_slot LIMIT 8", $today ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$subs     = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mmc_table( 'subscribers' ) . " WHERE status = 'subscribed'" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$pledged  = 0;
	foreach ( mmc_impact_totals() as $t ) {
		$pledged += $t['pledged'];
	}

	echo '<div class="wrap mm-admin"><h1>Moss &amp; Mutt</h1>';
	mmc_admin_notice();
	if ( ! get_option( 'mmc_setup_done' ) ) {
		echo '<div class="notice notice-warning"><p>The store setup has not been run yet. <a href="' . esc_url( admin_url( 'admin.php?page=mmc-settings' ) ) . '">Run it from Settings &amp; setup</a>.</p></div>';
	}
	echo '<div class="mm-cards">';
	echo '<div class="mm-card"><a href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&status=pending' ) ) . '">Sessions to confirm<b>' . (int) $counts['pending'] . '</b></a></div>';
	echo '<div class="mm-card"><a href="' . esc_url( admin_url( 'admin.php?page=mmc-messages&status=new' ) ) . '">New messages<b>' . (int) $counts['messages'] . '</b></a></div>';
	echo '<div class="mm-card"><a href="' . esc_url( admin_url( 'admin.php?page=mmc-subscribers' ) ) . '">Subscribers<b>' . (int) $subs . '</b></a></div>';
	echo '<div class="mm-card"><a href="' . esc_url( admin_url( 'admin.php?page=mmc-impact' ) ) . '">Given to rescues<b>' . wp_kses_post( wc_price( mmc_impact_total() ) ) . '</b></a></div>';
	echo '<div class="mm-card"><a href="' . esc_url( admin_url( 'admin.php?page=mmc-impact' ) ) . '">Pledged, not yet paid out<b>' . wp_kses_post( wc_price( $pledged ) ) . '</b></a></div>';
	echo '</div>';

	echo '<div class="mm-box"><h2>Upcoming swap sessions</h2>';
	if ( $upcoming ) {
		echo '<table class="widefat striped"><thead><tr><th>When</th><th>Who</th><th>Format</th><th>Status</th></tr></thead><tbody>';
		foreach ( $upcoming as $r ) {
			echo '<tr><td><a href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&action=edit&id=' . $r['id'] ) ) . '">' . esc_html( mmc_date_label( $r['session_date'] ) . ', ' . mmc_time_label( $r['time_slot'] ) ) . '</a></td><td>' . esc_html( $r['name'] . ( $r['pet_name'] ? ' & ' . $r['pet_name'] : '' ) ) . '</td><td>' . esc_html( mmc_swap_formats()[ $r['format'] ][0] ?? $r['format'] ) . '</td><td>' . mmc_status_pill( $r['status'], mmc_swap_statuses() ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tbody></table>';
	} else {
		echo '<p>No sessions booked yet. The booking form is on the <a href="' . esc_url( mmc_page_url( 'eco-swap-session' ) ) . '">Eco Swap Session</a> page.</p>';
	}
	echo '</div></div>';
}

/* ======================================================= Swap sessions */

function mmc_admin_sessions_page() {
	if ( isset( $_GET['action'], $_GET['id'] ) && 'edit' === $_GET['action'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		mmc_admin_session_edit( absint( $_GET['id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$table    = mmc_table( 'swap_sessions' );
	$statuses = mmc_swap_statuses();
	$formats  = mmc_swap_formats();
	$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'upcoming'; // phpcs:ignore WordPress.Security.NonceVerification
	$search   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged    = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per      = 30;
	$today    = current_time( 'Y-m-d' );

	$where = array( '1=1' );
	$args  = array();
	$order = 'session_date DESC, time_slot DESC';
	if ( 'upcoming' === $status ) {
		$where[] = "session_date >= %s AND status IN ('pending','confirmed')";
		$args[]  = $today;
		$order   = 'session_date ASC, time_slot ASC';
	} elseif ( isset( $statuses[ $status ] ) ) {
		$where[] = 'status = %s';
		$args[]  = $status;
	} else {
		$status = 'all';
	}
	if ( $search ) {
		$like    = '%' . $wpdb->esc_like( $search ) . '%';
		$where[] = '(name LIKE %s OR email LIKE %s OR reference LIKE %s OR pet_name LIKE %s)';
		array_push( $args, $like, $like, $like, $like );
	}
	$sql_where = implode( ' AND ', $where );
	$total     = (int) $wpdb->get_var( $args ? $wpdb->prepare( "SELECT COUNT(*) FROM $table WHERE $sql_where", $args ) : "SELECT COUNT(*) FROM $table WHERE $sql_where" ); // phpcs:ignore
	$rows      = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE $sql_where ORDER BY $order LIMIT %d OFFSET %d", array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ), ARRAY_A ); // phpcs:ignore
	$counts    = wp_list_pluck( $wpdb->get_results( "SELECT status, COUNT(*) n FROM $table GROUP BY status" ), 'n', 'status' ); // phpcs:ignore

	echo '<div class="wrap mm-admin"><h1 class="wp-heading-inline">Eco Swap Sessions</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=sessions' ), 'mmc_export' ) ) . '">Export CSV</a><hr class="wp-header-end">';
	mmc_admin_notice();
	mmc_admin_tabs(
		'mmc-sessions',
		$status,
		array(
			'upcoming' => 'Upcoming',
			'all'      => 'All',
		) + $statuses,
		$counts
	);
	echo '<form method="get" class="search-box"><input type="hidden" name="page" value="mmc-sessions"><input type="hidden" name="status" value="' . esc_attr( $status ) . '"><input type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="Name, email, pet or ref"><button class="button">Search sessions</button></form>';

	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:110px">Reference</th><th>When</th><th>Customer &amp; pet</th><th>Format &amp; focus</th><th style="width:100px">Status</th><th style="width:270px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="6">No sessions found.</td></tr>';
	}
	foreach ( $rows as $r ) {
		$past = $r['session_date'] < $today;
		echo '<tr' . ( $past ? ' class="mm-past"' : '' ) . '>';
		echo '<td><a href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&action=edit&id=' . $r['id'] ) ) . '"><strong>' . esc_html( $r['reference'] ) . '</strong></a></td>';
		echo '<td>' . esc_html( mmc_date_label( $r['session_date'] ) ) . '<br>' . esc_html( mmc_time_label( $r['time_slot'] ) ) . '</td>';
		echo '<td>' . esc_html( $r['name'] ) . '<br><a href="mailto:' . esc_attr( $r['email'] ) . '">' . esc_html( $r['email'] ) . '</a>' . ( $r['phone'] ? '<br>' . esc_html( $r['phone'] ) : '' ) . '<br><small>' . esc_html( ( $r['pet_name'] ? $r['pet_name'] . ' · ' : '' ) . ( mmc_pet_types()[ $r['pet_type'] ] ?? $r['pet_type'] ) ) . '</small></td>';
		echo '<td>' . esc_html( $formats[ $r['format'] ][0] ?? $r['format'] ) . '<br><small>' . esc_html( mmc_swap_focuses()[ $r['focus'] ] ?? $r['focus'] ) . '</small>' . ( $r['note'] ? '<br><small class="mm-msg">' . esc_html( wp_trim_words( $r['note'], 18 ) ) . '</small>' : '' ) . '</td>';
		echo '<td>' . mmc_status_pill( $r['status'], $statuses ) . '</td><td class="mm-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( 'pending' === $r['status'] ) {
			echo mmc_admin_action_form( 'mmc_session_status', $r['id'], 'Confirm', array( 'status' => 'confirmed' ), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( in_array( $r['status'], array( 'pending', 'confirmed' ), true ) ) {
			echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&action=edit&id=' . $r['id'] ) ) . '">Complete…</a>';
			echo mmc_admin_action_form( 'mmc_session_status', $r['id'], 'Cancel', array( 'status' => 'cancelled' ), 'button', 'Cancel this session and email the customer?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&action=edit&id=' . $r['id'] ) ) . '">Open</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	mmc_admin_pagination( $total, $per, $paged );
	echo '</div>';
}

function mmc_admin_session_edit( $id ) {
	$s = mmc_get_swap( $id );
	echo '<div class="wrap mm-admin"><h1>Swap session ' . esc_html( $s ? $s['reference'] : '' ) . '</h1><p><a href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions' ) ) . '">← All sessions</a></p>';
	mmc_admin_notice();
	if ( ! $s ) {
		echo '<p>Session not found.</p></div>';
		return;
	}
	echo '<div class="mm-box">' . mmc_swap_summary_html( $s ) . '<p>' . esc_html( $s['name'] ) . ' · <a href="mailto:' . esc_attr( $s['email'] ) . '">' . esc_html( $s['email'] ) . '</a>' . ( $s['phone'] ? ' · ' . esc_html( $s['phone'] ) : '' ) . '</p><p>Status: ' . mmc_status_pill( $s['status'], mmc_swap_statuses() ) . ' · booked ' . esc_html( mysql2date( 'j M Y H:i', $s['created_at'] ) ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput

	$chosen   = mmc_swap_recommendations( $s );
	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 100,
			'orderby' => 'title',
			'order'   => 'ASC',
		)
	);
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="mm-box"><input type="hidden" name="action" value="mmc_session_save"><input type="hidden" name="id" value="' . (int) $s['id'] . '">' . wp_nonce_field( 'mmc_session_save_' . $s['id'], '_wpnonce', true, false );
	echo '<h2>Advisor notes &amp; swap list</h2><p><label for="mm_admin_note"><strong>Notes for the customer</strong> (sent with the swap list when you complete the session)</label><br><textarea id="mm_admin_note" name="admin_note" rows="5" class="large-text">' . esc_textarea( (string) $s['admin_note'] ) . '</textarea></p>';
	echo '<p><strong>Recommended products</strong></p><div class="mm-recs">';
	foreach ( $products as $p ) {
		echo '<label><input type="checkbox" name="recommendations[]" value="' . (int) $p->get_id() . '"' . checked( in_array( $p->get_id(), $chosen, true ), true, false ) . '> ' . esc_html( $p->get_name() ) . '</label>';
	}
	echo '</div><p><label for="mm_status"><strong>Status</strong></label> <select id="mm_status" name="status">';
	foreach ( mmc_swap_statuses() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $s['status'], $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select> <label><input type="checkbox" name="notify" value="1" checked> Email the customer about a status change (confirmed, cancelled, or completed with the swap list)</label></p>';
	echo '<p><button class="button button-primary">Save session</button></p></form></div>';
}

function mmc_admin_session_save() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	mmc_admin_check( 'mmc_session_save', $id );
	global $wpdb;
	$recs = isset( $_POST['recommendations'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['recommendations'] ) ) : array();
	$wpdb->update(
		mmc_table( 'swap_sessions' ),
		array(
			'admin_note'      => isset( $_POST['admin_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ) ) : '',
			'recommendations' => substr( implode( ',', array_filter( $recs ) ), 0, 255 ),
			'updated_at'      => current_time( 'mysql' ),
		),
		array( 'id' => $id )
	);
	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
	$moved  = $status ? mmc_set_swap_status( $id, $status, ! empty( $_POST['notify'] ) ) : false;
	mmc_admin_back( 'mmc-sessions', $moved ? 'Session saved and marked ' . mmc_swap_statuses()[ $status ] . '.' : 'Session saved.' );
}
add_action( 'admin_post_mmc_session_save', 'mmc_admin_session_save' );

function mmc_admin_session_status() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	mmc_admin_check( 'mmc_session_status', $id );
	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
	$ok     = mmc_set_swap_status( $id, $status );
	mmc_admin_back( 'mmc-sessions', $ok ? 'Session ' . strtolower( mmc_swap_statuses()[ $status ] ) . ' and the customer was emailed.' : 'Nothing changed.' );
}
add_action( 'admin_post_mmc_session_status', 'mmc_admin_session_status' );

/* ============================================================ Messages */

function mmc_admin_messages_page() {
	global $wpdb;
	$table    = mmc_table( 'messages' );
	$statuses = mmc_message_statuses();
	$topics   = mmc_contact_topics();
	$status   = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'inbox'; // phpcs:ignore WordPress.Security.NonceVerification
	$paged    = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per      = 30;
	if ( 'inbox' === $status ) {
		$where = "status IN ('new','read','replied')";
	} elseif ( isset( $statuses[ $status ] ) ) {
		$where = $wpdb->prepare( 'status = %s', $status );
	} else {
		$status = 'all';
		$where  = '1=1';
	}
	$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE $where" ); // phpcs:ignore
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE $where ORDER BY created_at DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ), ARRAY_A ); // phpcs:ignore
	$counts = wp_list_pluck( $wpdb->get_results( "SELECT status, COUNT(*) n FROM $table GROUP BY status" ), 'n', 'status' ); // phpcs:ignore

	echo '<div class="wrap mm-admin"><h1 class="wp-heading-inline">Messages</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=messages' ), 'mmc_export' ) ) . '">Export CSV</a><hr class="wp-header-end">';
	mmc_admin_notice();
	mmc_admin_tabs(
		'mmc-messages',
		$status,
		array(
			'inbox' => 'Inbox',
			'all'   => 'All',
		) + $statuses,
		$counts
	);
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:150px">Received</th><th style="width:200px">From</th><th>Message</th><th style="width:90px">Status</th><th style="width:250px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">No messages.</td></tr>';
	}
	foreach ( $rows as $r ) {
		$reply = 'mailto:' . rawurlencode( $r['email'] ) . '?subject=' . rawurlencode( 'Re: ' . ( $topics[ $r['topic'] ] ?? 'Your message' ) );
		echo '<tr><td>' . esc_html( mysql2date( 'j M Y H:i', $r['created_at'] ) ) . '</td>';
		echo '<td><strong>' . esc_html( $r['name'] ) . '</strong><br><a href="mailto:' . esc_attr( $r['email'] ) . '">' . esc_html( $r['email'] ) . '</a></td>';
		echo '<td><strong>' . esc_html( $topics[ $r['topic'] ] ?? $r['topic'] ) . '</strong>' . ( $r['order_number'] ? ' · order ' . esc_html( $r['order_number'] ) : '' ) . '<div class="mm-msg">' . esc_html( $r['message'] ) . '</div></td>';
		echo '<td>' . mmc_status_pill( $r['status'], $statuses ) . '</td><td class="mm-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<a class="button button-primary" href="' . esc_url( $reply ) . '">Reply</a>';
		foreach ( array(
			'read'     => 'Mark read',
			'replied'  => 'Replied',
			'archived' => 'Archive',
		) as $to => $label ) {
			if ( $r['status'] !== $to ) {
				echo mmc_admin_action_form( 'mmc_message_status', $r['id'], $label, array( 'status' => $to ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo mmc_admin_action_form( 'mmc_message_delete', $r['id'], 'Delete', array(), 'button-link-delete button-link', 'Delete this message permanently?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	mmc_admin_pagination( $total, $per, $paged );
	echo '</div>';
}

function mmc_admin_message_status() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	mmc_admin_check( 'mmc_message_status', $id );
	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
	if ( isset( mmc_message_statuses()[ $status ] ) ) {
		global $wpdb;
		$wpdb->update( mmc_table( 'messages' ), array( 'status' => $status ), array( 'id' => $id ) );
	}
	mmc_admin_back( 'mmc-messages', 'Message updated.' );
}
add_action( 'admin_post_mmc_message_status', 'mmc_admin_message_status' );

function mmc_admin_message_delete() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	mmc_admin_check( 'mmc_message_delete', $id );
	global $wpdb;
	$wpdb->delete( mmc_table( 'messages' ), array( 'id' => $id ) );
	mmc_admin_back( 'mmc-messages', 'Message deleted.' );
}
add_action( 'admin_post_mmc_message_delete', 'mmc_admin_message_delete' );

/* ========================================================= Subscribers */

function mmc_admin_subscribers_page() {
	global $wpdb;
	$table  = mmc_table( 'subscribers' );
	$status = isset( $_GET['status'] ) && 'unsubscribed' === $_GET['status'] ? 'unsubscribed' : 'subscribed'; // phpcs:ignore WordPress.Security.NonceVerification
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per    = 50;
	$where  = $wpdb->prepare( 'status = %s', $status ) . ( $search ? $wpdb->prepare( ' AND email LIKE %s', '%' . $wpdb->esc_like( $search ) . '%' ) : '' );
	$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE $where" ); // phpcs:ignore
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE $where ORDER BY created_at DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ), ARRAY_A ); // phpcs:ignore
	$counts = wp_list_pluck( $wpdb->get_results( "SELECT status, COUNT(*) n FROM $table GROUP BY status" ), 'n', 'status' ); // phpcs:ignore

	echo '<div class="wrap mm-admin"><h1 class="wp-heading-inline">Newsletter subscribers</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=subscribers' ), 'mmc_export' ) ) . '">Export CSV</a><hr class="wp-header-end">';
	mmc_admin_notice();
	echo '<p>Welcome coupon shown to new subscribers: <code>' . esc_html( mmc_welcome_coupon() ) . '</code></p>';
	mmc_admin_tabs(
		'mmc-subscribers',
		$status,
		array(
			'subscribed'   => 'Subscribed',
			'unsubscribed' => 'Unsubscribed',
		),
		$counts
	);
	echo '<form method="get" class="search-box"><input type="hidden" name="page" value="mmc-subscribers"><input type="hidden" name="status" value="' . esc_attr( $status ) . '"><input type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="Email"><button class="button">Search</button></form>';
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>Email</th><th style="width:120px">Pet</th><th style="width:110px">Source</th><th style="width:160px">Joined</th><th style="width:200px">Actions</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">No subscribers.</td></tr>';
	}
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r['email'] ) . '</td><td>' . esc_html( mmc_pet_types()[ $r['pet_type'] ] ?? '—' ) . '</td><td>' . esc_html( $r['source'] ) . '</td><td>' . esc_html( mysql2date( 'j M Y', $r['created_at'] ) ) . '</td><td class="mm-actions">';
		echo 'subscribed' === $r['status']
			? mmc_admin_action_form( 'mmc_subscriber_status', $r['id'], 'Unsubscribe', array( 'status' => 'unsubscribed' ) ) // phpcs:ignore WordPress.Security.EscapeOutput
			: mmc_admin_action_form( 'mmc_subscriber_status', $r['id'], 'Resubscribe', array( 'status' => 'subscribed' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo mmc_admin_action_form( 'mmc_subscriber_delete', $r['id'], 'Delete', array(), 'button-link-delete button-link', 'Delete this subscriber permanently?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	mmc_admin_pagination( $total, $per, $paged );
	echo '</div>';
}

function mmc_admin_subscriber_status() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	mmc_admin_check( 'mmc_subscriber_status', $id );
	$status = isset( $_POST['status'] ) && 'subscribed' === $_POST['status'] ? 'subscribed' : 'unsubscribed';
	global $wpdb;
	$wpdb->update( mmc_table( 'subscribers' ), array( 'status' => $status ), array( 'id' => $id ) );
	mmc_admin_back( 'mmc-subscribers', 'Subscriber updated.' );
}
add_action( 'admin_post_mmc_subscriber_status', 'mmc_admin_subscriber_status' );

function mmc_admin_subscriber_delete() {
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	mmc_admin_check( 'mmc_subscriber_delete', $id );
	global $wpdb;
	$wpdb->delete( mmc_table( 'subscribers' ), array( 'id' => $id ) );
	mmc_admin_back( 'mmc-subscribers', 'Subscriber deleted.' );
}
add_action( 'admin_post_mmc_subscriber_delete', 'mmc_admin_subscriber_delete' );

/* ======================================================= Rescue impact */

function mmc_admin_impact_page() {
	global $wpdb;
	$table  = mmc_table( 'impact' );
	$totals = mmc_impact_totals();
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per    = 40;
	$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table" ); // phpcs:ignore
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table ORDER BY created_at DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ), ARRAY_A ); // phpcs:ignore

	echo '<div class="wrap mm-admin"><h1 class="wp-heading-inline">Rescue impact</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=impact' ), 'mmc_export' ) ) . '">Export CSV</a><hr class="wp-header-end">';
	mmc_admin_notice();
	echo '<p>' . esc_html( wc_format_localized_decimal( mmc_impact_percent() ) ) . '% of each paid order\'s item total (after discounts) is pledged to the rescue the customer chose. "Where it is needed most" is split evenly at payout. Change the rate and partners in <a href="' . esc_url( admin_url( 'admin.php?page=mmc-settings' ) ) . '">Settings</a>.</p>';
	echo '<table class="widefat striped" style="max-width:1100px"><thead><tr><th>Partner</th><th>Orders</th><th>Pledged (to pay)</th><th>Paid out</th><th>Total</th><th></th></tr></thead><tbody>';
	foreach ( $totals as $slug => $t ) {
		echo '<tr><td><strong>' . esc_html( mmc_partner_name( $slug ) ) . '</strong></td><td>' . (int) $t['orders'] . '</td><td>' . wp_kses_post( wc_price( $t['pledged'] ) ) . '</td><td>' . wp_kses_post( wc_price( $t['paid'] ) ) . '</td><td>' . wp_kses_post( wc_price( $t['pledged'] + $t['paid'] ) ) . '</td><td>';
		if ( $t['pledged'] > 0 ) {
			echo mmc_admin_action_form( 'mmc_impact_payout', $slug, 'Mark ' . wp_strip_all_tags( wc_price( $t['pledged'] ) ) . ' as paid', array(), 'button', 'Record that all pledged amounts for this partner have been paid?' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';

	echo '<h2>Ledger</h2><table class="wp-list-table widefat fixed striped" style="max-width:1100px"><thead><tr><th>Order</th><th>Date</th><th>Partner</th><th>Item total</th><th>Pledge</th><th>Status</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="6">No paid orders yet. Pledges appear here when an order moves to Processing or Completed.</td></tr>';
	}
	foreach ( $rows as $r ) {
		$order = wc_get_order( $r['order_id'] );
		echo '<tr><td>' . ( $order ? '<a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $order->get_order_number() ) . '</a>' : '#' . (int) $r['order_id'] ) . '</td><td>' . esc_html( mysql2date( 'j M Y', $r['created_at'] ) ) . '</td><td>' . esc_html( mmc_partner_name( $r['partner'] ) ) . '</td><td>' . wp_kses_post( wc_price( $r['order_total'] ) ) . '</td><td>' . wp_kses_post( wc_price( $r['amount'] ) ) . '</td><td>' . mmc_status_pill( $r['status'], array() ) . ( $r['paid_at'] ? '<br><small>' . esc_html( mysql2date( 'j M Y', $r['paid_at'] ) ) . '</small>' : '' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table>';
	mmc_admin_pagination( $total, $per, $paged );
	echo '</div>';
}

function mmc_admin_impact_payout() {
	$slug = isset( $_POST['id'] ) ? sanitize_key( wp_unslash( $_POST['id'] ) ) : '';
	mmc_admin_check( 'mmc_impact_payout', $slug );
	global $wpdb;
	$n = $wpdb->query( $wpdb->prepare( 'UPDATE ' . mmc_table( 'impact' ) . " SET status = 'paid', paid_at = %s WHERE partner = %s AND status = 'pledged'", current_time( 'mysql' ), $slug ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	mmc_admin_back( 'mmc-impact', sprintf( '%d pledges for %s marked as paid.', (int) $n, mmc_partner_name( $slug ) ) );
}
add_action( 'admin_post_mmc_impact_payout', 'mmc_admin_impact_payout' );

/* =================================================== Settings & setup */

function mmc_admin_settings_page() {
	$partners = mmc_rescue_partners();
	$opening  = (array) get_option( 'mmc_impact_opening', array() );
	$lines    = array();
	foreach ( $partners as $slug => $p ) {
		$lines[] = $slug . ' | ' . $p[0] . ' | ' . $p[1] . ' | ' . ( isset( $opening[ $slug ] ) ? $opening[ $slug ] : 0 );
	}
	echo '<div class="wrap mm-admin"><h1>Moss &amp; Mutt settings</h1>';
	mmc_admin_notice();
	$log = get_transient( 'mmc_setup_log' );
	if ( $log ) {
		delete_transient( 'mmc_setup_log' );
		echo '<div class="notice notice-info"><p><strong>Setup ran:</strong></p><ul style="list-style:disc;margin-left:20px">';
		foreach ( (array) $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul></div>';
	}
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="mm-box"><input type="hidden" name="action" value="mmc_save_settings">' . wp_nonce_field( 'mmc_save_settings_0', '_wpnonce', true, false ) . '<input type="hidden" name="id" value="0">';
	echo '<table class="form-table"><tbody>';
	echo '<tr><th><label for="mmc_impact_percent">Rescue giving (% of item total)</label></th><td><input id="mmc_impact_percent" name="mmc_impact_percent" type="number" min="0.1" max="100" step="0.1" value="' . esc_attr( mmc_impact_percent() ) . '" class="small-text"> %</td></tr>';
	echo '<tr><th><label for="mmc_partners">Rescue partners</label></th><td><textarea id="mmc_partners" name="mmc_partners" rows="6" class="large-text code">' . esc_textarea( implode( "\n", $lines ) ) . '</textarea><p class="description">One per line: <code>slug | Name | Short description | amount given before the online shop</code>. Keep a slug once orders use it.</p></td></tr>';
	echo '<tr><th><label for="mmc_swap_capacity">Swap sessions per time slot</label></th><td><input id="mmc_swap_capacity" name="mmc_swap_capacity" type="number" min="1" max="10" value="' . esc_attr( mmc_swap_capacity() ) . '" class="small-text"><p class="description">Number of advisors available at once.</p></td></tr>';
	echo '<tr><th><label for="mmc_welcome_coupon">Newsletter welcome coupon</label></th><td><input id="mmc_welcome_coupon" name="mmc_welcome_coupon" value="' . esc_attr( mmc_welcome_coupon() ) . '"> <p class="description">Must match a coupon under Marketing → Coupons.</p></td></tr>';
	echo '<tr><th><label for="mmc_free_shipping_min">Free shipping from</label></th><td>$<input id="mmc_free_shipping_min" name="mmc_free_shipping_min" type="number" min="0" step="1" value="' . esc_attr( get_option( 'mmc_free_shipping_min', 55 ) ) . '" class="small-text"><p class="description">Used by the cart progress bar. Keep it equal to the Free shipping minimum in WooCommerce → Shipping.</p></td></tr>';
	echo '<tr><th><label for="mmc_notify_email">Send notifications to</label></th><td><input id="mmc_notify_email" type="email" name="mmc_notify_email" value="' . esc_attr( get_option( 'mmc_notify_email', '' ) ) . '" class="regular-text" placeholder="' . esc_attr( get_option( 'woocommerce_email_from_address' ) ) . '"></td></tr>';
	echo '</tbody></table><p><button class="button button-primary">Save settings</button></p></form>';

	echo '<div class="mm-box"><h2>Store setup</h2><p>Creates anything missing: shipping zone and rates, payment methods, the welcome coupon, content pages (swap session, materials, impact, contact, policies), classic cart and checkout, and menus. Pages you have edited are left alone.</p>';
	echo '<p>Last run: <strong>' . esc_html( get_option( 'mmc_setup_done' ) ? mysql2date( 'j M Y H:i', get_option( 'mmc_setup_done' ) ) : 'never' ) . '</strong></p>';
	echo mmc_admin_action_form( 'mmc_run_setup', 0, 'Run store setup', array(), 'button button-secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div></div>';
}

function mmc_admin_save_settings() {
	mmc_admin_check( 'mmc_save_settings', 0 );
	$pct = isset( $_POST['mmc_impact_percent'] ) ? (float) $_POST['mmc_impact_percent'] : 1;
	update_option( 'mmc_impact_percent', $pct > 0 && $pct <= 100 ? $pct : 1 );
	update_option( 'mmc_swap_capacity', max( 1, min( 10, isset( $_POST['mmc_swap_capacity'] ) ? absint( $_POST['mmc_swap_capacity'] ) : 1 ) ) );
	update_option( 'mmc_free_shipping_min', max( 0, isset( $_POST['mmc_free_shipping_min'] ) ? (float) $_POST['mmc_free_shipping_min'] : 55 ) );
	$coupon = isset( $_POST['mmc_welcome_coupon'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_POST['mmc_welcome_coupon'] ) ) ) : '';
	if ( $coupon ) {
		update_option( 'mmc_welcome_coupon', $coupon );
	}
	$email = isset( $_POST['mmc_notify_email'] ) ? sanitize_email( wp_unslash( $_POST['mmc_notify_email'] ) ) : '';
	update_option( 'mmc_notify_email', $email );

	$partners = array();
	$opening  = array();
	$raw      = isset( $_POST['mmc_partners'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mmc_partners'] ) ) : '';
	foreach ( preg_split( '/\r?\n/', $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$slug  = sanitize_key( $parts[0] ?? '' );
		if ( $slug && ! empty( $parts[1] ) ) {
			$partners[ $slug ] = array( $parts[1], $parts[2] ?? '' );
			$opening[ $slug ]  = max( 0, (float) ( $parts[3] ?? 0 ) );
		}
	}
	if ( $partners ) {
		update_option( 'mmc_rescue_partners', $partners );
		update_option( 'mmc_impact_opening', $opening );
	}
	mmc_admin_back( 'mmc-settings', 'Settings saved.' );
}
add_action( 'admin_post_mmc_save_settings', 'mmc_admin_save_settings' );

function mmc_admin_run_setup() {
	mmc_admin_check( 'mmc_run_setup', 0 );
	set_transient( 'mmc_setup_log', mmc_setup_store(), 300 );
	mmc_admin_back( 'mmc-settings', 'Store setup finished.' );
}
add_action( 'admin_post_mmc_run_setup', 'mmc_admin_run_setup' );

/* =============================================================== Export */

function mmc_admin_export() {
	if ( ! current_user_can( MMC_CAP ) ) {
		wp_die( 'You are not allowed to do that.', 403 );
	}
	check_admin_referer( 'mmc_export' );
	$types = array(
		'sessions'    => array( 'swap_sessions', 'session_date DESC, time_slot DESC' ),
		'messages'    => array( 'messages', 'created_at DESC' ),
		'subscribers' => array( 'subscribers', 'created_at DESC' ),
		'impact'      => array( 'impact', 'created_at DESC' ),
	);
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
	if ( ! isset( $types[ $type ] ) ) {
		wp_die( 'Unknown export.' );
	}
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT * FROM ' . mmc_table( $types[ $type ][0] ) . ' ORDER BY ' . $types[ $type ][1], ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=moss-mutt-' . $type . '-' . current_time( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	if ( $rows ) {
		fputcsv( $out, array_keys( $rows[0] ) );
		foreach ( $rows as $row ) {
			// Neutralise spreadsheet formulas in user-entered text.
			fputcsv(
				$out,
				array_map(
					function ( $v ) {
						return is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v;
					},
					$row
				)
			);
		}
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	exit;
}
add_action( 'admin_post_mmc_export', 'mmc_admin_export' );

/* ==================================================== Dashboard widget */

function mmc_dashboard_widget() {
	if ( current_user_can( MMC_CAP ) ) {
		wp_add_dashboard_widget( 'mmc_dashboard', 'Moss & Mutt', 'mmc_dashboard_widget_render' );
	}
}
add_action( 'wp_dashboard_setup', 'mmc_dashboard_widget' );

function mmc_dashboard_widget_render() {
	$c = mmc_admin_counts();
	echo '<div class="mm-dash"><ul>';
	echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=mmc-sessions&status=pending' ) ) . '">Swap sessions to confirm</a><b>' . (int) $c['pending'] . '</b></li>';
	echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=mmc-messages&status=new' ) ) . '">New messages</a><b>' . (int) $c['messages'] . '</b></li>';
	echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=mmc-impact' ) ) . '">Given to rescues</a><b>' . wp_kses_post( wc_price( mmc_impact_total() ) ) . '</b></li>';
	echo '</ul></div>';
}
