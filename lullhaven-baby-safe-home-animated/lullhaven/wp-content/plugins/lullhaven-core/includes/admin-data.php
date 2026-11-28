<?php
/**
 * Admin screens for the custom tables: Lullhaven → Consults / Messages / Subscribers.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Count rows in a table with a given status.
 *
 * @param string $table  consults|messages|subscribers.
 * @param string $status Status.
 * @return int
 */
function lhc_count_status( $table, $status ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . lhc_table( $table ) . ' WHERE status = %s', $status ) ); // phpcs:ignore
}

/**
 * Menu bubble markup.
 *
 * @param int $n Count.
 * @return string
 */
function lhc_bubble( $n ) {
	return $n ? ' <span class="awaiting-mod count-' . (int) $n . '"><span class="pending-count">' . (int) $n . '</span></span>' : '';
}

add_action(
	'admin_menu',
	function () {
		$cap = lhc_wc_active() ? 'manage_woocommerce' : 'manage_options';
		add_submenu_page( 'lullhaven', __( 'Safety consults', 'lullhaven-core' ), __( 'Consults', 'lullhaven-core' ) . lhc_bubble( lhc_count_status( 'consults', 'new' ) ), $cap, 'lhc-consults', 'lhc_render_consults_page' );
		add_submenu_page( 'lullhaven', __( 'Messages', 'lullhaven-core' ), __( 'Messages', 'lullhaven-core' ) . lhc_bubble( lhc_count_status( 'messages', 'unread' ) ), $cap, 'lhc-messages', 'lhc_render_messages_page' );
		add_submenu_page( 'lullhaven', __( 'Subscribers', 'lullhaven-core' ), __( 'Subscribers', 'lullhaven-core' ), $cap, 'lhc-subscribers', 'lhc_render_subscribers_page' );
	},
	20
);

/**
 * Capability check for every data screen/handler.
 */
function lhc_data_cap_check() {
	if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lullhaven-core' ), 403 );
	}
}

/**
 * Small helpers for reading the query string.
 *
 * @param string $key     Key.
 * @param string $default Default.
 * @return string
 */
function lhc_qs( $key, $default = '' ) {
	return isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : $default; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}

/**
 * Render status tabs.
 *
 * @param string $page    Admin page slug.
 * @param array  $tabs    status => label.
 * @param string $current Current status.
 * @param string $table   Table key for counts.
 */
function lhc_status_tabs( $page, $tabs, $current, $table ) {
	echo '<ul class="subsubsub">';
	$links = array();
	foreach ( $tabs as $key => $label ) {
		$n       = '' === $key ? '' : ' <span class="count">(' . lhc_count_status( $table, $key ) . ')</span>';
		$url     = add_query_arg( array_filter( array( 'page' => $page, 'status' => $key ) ), admin_url( 'admin.php' ) );
		$links[] = '<li><a href="' . esc_url( $url ) . '"' . ( $key === $current ? ' class="current" aria-current="page"' : '' ) . '>' . esc_html( $label ) . $n . '</a>';
	}
	echo implode( ' |</li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Pagination links.
 *
 * @param int $total Rows.
 * @param int $per   Per page.
 * @param int $paged Current page.
 */
function lhc_pagination( $total, $per, $paged ) {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">';
	echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'base'    => add_query_arg( 'paged', '%#%' ),
			'format'  => '',
			'current' => $paged,
			'total'   => $pages,
		)
	);
	echo '</div></div>';
}

/**
 * Notice from a redirect.
 */
function lhc_admin_notice_from_query() {
	$msgs = array(
		'saved'    => __( 'Saved.', 'lullhaven-core' ),
		'deleted'  => __( 'Deleted.', 'lullhaven-core' ),
		'settings' => __( 'Booking rules saved.', 'lullhaven-core' ),
	);
	$key  = lhc_qs( 'lhc_done' );
	if ( isset( $msgs[ $key ] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msgs[ $key ] ) . '</p></div>';
	}
}

/**
 * GMT datetime → site-local display.
 *
 * @param string $gmt Datetime.
 * @return string
 */
function lhc_admin_date( $gmt ) {
	return $gmt ? get_date_from_gmt( $gmt, get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) : '—';
}

/* --------------------------------------------------------------------------
 * Consults
 * ------------------------------------------------------------------------ */

/**
 * Consults screen.
 */
function lhc_render_consults_page() {
	global $wpdb;
	lhc_data_cap_check();
	$id = absint( lhc_qs( 'consult' ) );
	echo '<div class="wrap">';
	if ( $id ) {
		lhc_render_consult_detail( $id );
		echo '</div>';
		return;
	}

	$status = lhc_qs( 'status' );
	$when   = lhc_qs( 'when', 'upcoming' );
	$opts   = lhc_booking_options();
	$where  = array( '1=1' );
	$args   = array();
	if ( isset( $opts['status'][ $status ] ) ) {
		$where[] = 'status = %s';
		$args[]  = $status;
	}
	if ( 'upcoming' === $when ) {
		$where[] = 'consult_date >= %s';
		$args[]  = wp_date( 'Y-m-d' );
	} elseif ( 'past' === $when ) {
		$where[] = 'consult_date < %s';
		$args[]  = wp_date( 'Y-m-d' );
	}
	$per   = 30;
	$paged = max( 1, absint( lhc_qs( 'paged', '1' ) ) );
	$sql   = ' FROM ' . lhc_table( 'consults' ) . ' WHERE ' . implode( ' AND ', $where );
	$order = 'past' === $when ? 'consult_date DESC' : 'consult_date ASC';
	$total = (int) ( $args ? $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*)' . $sql, $args ) ) : $wpdb->get_var( 'SELECT COUNT(*)' . $sql ) ); // phpcs:ignore
	$query = 'SELECT *' . $sql . " ORDER BY $order, FIELD(slot,'morning','afternoon','evening'), id LIMIT %d OFFSET %d";
	$rows  = $wpdb->get_results( $wpdb->prepare( $query, array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ), ARRAY_A ); // phpcs:ignore

	$export = wp_nonce_url( admin_url( 'admin-post.php?action=lhc_export&type=consults' ), 'lhc_export' );
	echo '<h1 class="wp-heading-inline">' . esc_html__( 'Safety consults', 'lullhaven-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( $export ) . '">' . esc_html__( 'Export CSV', 'lullhaven-core' ) . '</a> <a class="page-title-action" href="' . esc_url( lhc_booking_page_url() ) . '" target="_blank">' . esc_html__( 'View booking page', 'lullhaven-core' ) . '</a><hr class="wp-header-end">';
	lhc_admin_notice_from_query();
	lhc_status_tabs( 'lhc-consults', array( '' => __( 'All', 'lullhaven-core' ) ) + $opts['status'], $status, 'consults' );

	echo '<form method="get" style="float:right;margin:6px 0"><input type="hidden" name="page" value="lhc-consults">';
	if ( $status ) {
		echo '<input type="hidden" name="status" value="' . esc_attr( $status ) . '">';
	}
	echo '<select name="when" onchange="this.form.submit()">';
	foreach ( array( 'upcoming' => __( 'Upcoming', 'lullhaven-core' ), 'past' => __( 'Past', 'lullhaven-core' ), 'all' => __( 'Any date', 'lullhaven-core' ) ) as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $when, $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></form>';

	echo '<table class="widefat striped" style="clear:both"><thead><tr><th>' . esc_html__( 'When', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Parent', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Format', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Stage / help with', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Status', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Requested', 'lullhaven-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="6">' . esc_html__( 'No consult requests here yet.', 'lullhaven-core' ) . '</td></tr>';
	}
	foreach ( $rows as $r ) {
		$focus = implode( ', ', array_map( function ( $f ) { return lhc_booking_label( 'focus', $f ); }, array_filter( explode( ',', $r['focus'] ) ) ) ); // phpcs:ignore
		echo '<tr>';
		echo '<td><a href="' . esc_url( lhc_consult_admin_url( $r['id'] ) ) . '"><strong>' . esc_html( date_i18n( 'D j M Y', strtotime( $r['consult_date'] ) ) ) . '</strong></a><br>' . esc_html( $r['confirmed_time'] ? $r['confirmed_time'] : lhc_booking_label( 'slot', $r['slot'] ) ) . '</td>';
		echo '<td>' . esc_html( $r['name'] ) . '<br><a href="mailto:' . esc_attr( $r['email'] ) . '">' . esc_html( $r['email'] ) . '</a>' . ( $r['phone'] ? '<br>' . esc_html( $r['phone'] ) : '' ) . '</td>';
		echo '<td>' . esc_html( lhc_booking_label( 'format', $r['format'] ) ) . '</td>';
		echo '<td>' . esc_html( lhc_booking_label( 'stage', $r['stage'] ) ) . ( $focus ? '<br><small>' . esc_html( $focus ) . '</small>' : '' ) . '</td>';
		echo '<td>' . lhc_consult_status_pill( $r['status'] ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<td>' . esc_html( lhc_admin_date( $r['created_at'] ) ) . '</td>';
		echo '</tr>';
	}
	echo '</tbody></table>';
	lhc_pagination( $total, $per, $paged );

	// Booking rules.
	$s = lhc_booking_settings();
	echo '<h2 style="margin-top:32px">' . esc_html__( 'Booking rules', 'lullhaven-core' ) . '</h2>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="lhc_consult_settings">';
	wp_nonce_field( 'lhc_consult_settings' );
	echo '<table class="form-table"><tr><th><label for="lhc_cap">' . esc_html__( 'Consults per time window', 'lullhaven-core' ) . '</label></th><td><input type="number" min="1" max="50" id="lhc_cap" name="capacity" value="' . esc_attr( $s['capacity'] ) . '" class="small-text"> <p class="description">' . esc_html__( 'How many parents can book the same morning / afternoon / evening window on one day.', 'lullhaven-core' ) . '</p></td></tr>';
	echo '<tr><th>' . esc_html__( 'Closed on', 'lullhaven-core' ) . '</th><td>';
	for ( $d = 0; $d < 7; $d++ ) {
		echo '<label style="margin-right:12px"><input type="checkbox" name="closed[]" value="' . esc_attr( $d ) . '"' . checked( in_array( $d, $s['closed'], true ), true, false ) . '> ' . esc_html( $GLOBALS['wp_locale']->get_weekday( $d ) ) . '</label>';
	}
	echo '</td></tr>';
	echo '<tr><th><label for="lhc_lead">' . esc_html__( 'Bookable window', 'lullhaven-core' ) . '</label></th><td>' . esc_html__( 'From', 'lullhaven-core' ) . ' <input type="number" min="0" max="30" id="lhc_lead" name="lead" value="' . esc_attr( $s['lead'] ) . '" class="small-text"> ' . esc_html__( 'to', 'lullhaven-core' ) . ' <input type="number" min="1" max="365" name="horizon" value="' . esc_attr( $s['horizon'] ) . '" class="small-text"> ' . esc_html__( 'days from today', 'lullhaven-core' ) . '</td></tr></table>';
	submit_button( __( 'Save booking rules', 'lullhaven-core' ) );
	echo '</form>';
}

/**
 * One consult.
 *
 * @param int $id Row ID.
 */
function lhc_render_consult_detail( $id ) {
	$r = lhc_get_consult( $id );
	echo '<p><a href="' . esc_url( lhc_consult_admin_url() ) . '">&larr; ' . esc_html__( 'All consults', 'lullhaven-core' ) . '</a></p>';
	if ( ! $r ) {
		echo '<p>' . esc_html__( 'Consult not found.', 'lullhaven-core' ) . '</p>';
		return;
	}
	/* translators: 1: name, 2: date */
	echo '<h1>' . esc_html( sprintf( __( 'Consult: %1$s — %2$s', 'lullhaven-core' ), $r['name'], date_i18n( get_option( 'date_format' ), strtotime( $r['consult_date'] ) ) ) ) . ' ' . lhc_consult_status_pill( $r['status'] ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	lhc_admin_notice_from_query();
	echo '<div style="display:grid;grid-template-columns:minmax(0,2fr) minmax(280px,1fr);gap:24px;max-width:1100px;align-items:start">';
	echo '<div class="card" style="max-width:none">' . lhc_booking_summary_html( $r ) . '<p class="description">' . esc_html( sprintf( /* translators: %s: datetime */ __( 'Requested %s', 'lullhaven-core' ), lhc_admin_date( $r['created_at'] ) ) ) . ( $r['user_id'] ? ' · <a href="' . esc_url( get_edit_user_link( $r['user_id'] ) ) . '">' . esc_html__( 'Customer account', 'lullhaven-core' ) . '</a>' : '' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	echo '<form class="card" style="max-width:none" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="lhc_consult_save"><input type="hidden" name="consult" value="' . esc_attr( $id ) . '">';
	wp_nonce_field( 'lhc_consult_save_' . $id );
	echo '<h2>' . esc_html__( 'Status', 'lullhaven-core' ) . '</h2><p><select name="status" style="width:100%">';
	foreach ( lhc_booking_options()['status'] as $k => $l ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $r['status'], $k, false ) . '>' . esc_html( $l ) . '</option>';
	}
	echo '</select></p>';
	echo '<p><label for="lhc_ct"><strong>' . esc_html__( 'Confirmed time (sent to parent)', 'lullhaven-core' ) . '</strong></label><input type="text" id="lhc_ct" name="confirmed_time" style="width:100%" placeholder="Tue 14 Jan, 10:30am" value="' . esc_attr( $r['confirmed_time'] ) . '"></p>';
	echo '<p><label for="lhc_ml"><strong>' . esc_html__( 'Video link / phone note', 'lullhaven-core' ) . '</strong></label><input type="text" id="lhc_ml" name="meeting_link" style="width:100%" value="' . esc_attr( $r['meeting_link'] ) . '"></p>';
	echo '<p><label for="lhc_an"><strong>' . esc_html__( 'Internal note', 'lullhaven-core' ) . '</strong></label><textarea id="lhc_an" name="admin_note" rows="4" style="width:100%">' . esc_textarea( $r['admin_note'] ) . '</textarea></p>';
	echo '<p class="description">' . esc_html__( 'Changing the status to Confirmed emails the parent the time and link; Cancelled emails them a cancellation.', 'lullhaven-core' ) . '</p>';
	submit_button( __( 'Save consult', 'lullhaven-core' ), 'primary', 'submit', false );
	echo '</form></div>';
}

add_action(
	'admin_post_lhc_consult_save',
	function () {
		lhc_data_cap_check();
		$id = isset( $_POST['consult'] ) ? absint( $_POST['consult'] ) : 0;
		check_admin_referer( 'lhc_consult_save_' . $id );
		$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : 'new';
		lhc_update_consult(
			$id,
			$status,
			array(
				'confirmed_time' => isset( $_POST['confirmed_time'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['confirmed_time'] ) ), 0, 120 ) : '',
				'meeting_link'   => isset( $_POST['meeting_link'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['meeting_link'] ) ), 0, 255 ) : '',
				'admin_note'     => isset( $_POST['admin_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ) ) : '',
			)
		);
		wp_safe_redirect( add_query_arg( 'lhc_done', 'saved', lhc_consult_admin_url( $id ) ) );
		exit;
	}
);

add_action(
	'admin_post_lhc_consult_settings',
	function () {
		lhc_data_cap_check();
		check_admin_referer( 'lhc_consult_settings' );
		$closed = isset( $_POST['closed'] ) ? array_values( array_filter( array_map( 'absint', (array) wp_unslash( $_POST['closed'] ) ), function ( $d ) { return $d <= 6; } ) ) : array(); // phpcs:ignore
		update_option(
			'lhc_consult_settings',
			array(
				'capacity' => isset( $_POST['capacity'] ) ? min( 50, max( 1, absint( $_POST['capacity'] ) ) ) : 2,
				'closed'   => count( $closed ) >= 7 ? array( 0 ) : $closed,
				'lead'     => isset( $_POST['lead'] ) ? min( 30, absint( $_POST['lead'] ) ) : 1,
				'horizon'  => isset( $_POST['horizon'] ) ? min( 365, max( 1, absint( $_POST['horizon'] ) ) ) : 60,
			),
			false
		);
		wp_safe_redirect( add_query_arg( 'lhc_done', 'settings', lhc_consult_admin_url() ) );
		exit;
	}
);

/* --------------------------------------------------------------------------
 * Messages
 * ------------------------------------------------------------------------ */

/**
 * Messages screen.
 */
function lhc_render_messages_page() {
	global $wpdb;
	lhc_data_cap_check();
	$table  = lhc_table( 'messages' );
	$tabs   = array(
		''        => __( 'All', 'lullhaven-core' ),
		'unread'  => __( 'Unread', 'lullhaven-core' ),
		'read'    => __( 'Read', 'lullhaven-core' ),
		'replied' => __( 'Replied', 'lullhaven-core' ),
	);
	$topics = lhc_contact_topics();
	echo '<div class="wrap">';

	$id = absint( lhc_qs( 'message' ) );
	if ( $id ) {
		$m = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ), ARRAY_A ); // phpcs:ignore
		echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=lhc-messages' ) ) . '">&larr; ' . esc_html__( 'All messages', 'lullhaven-core' ) . '</a></p>';
		if ( ! $m ) {
			echo '<p>' . esc_html__( 'Message not found.', 'lullhaven-core' ) . '</p></div>';
			return;
		}
		if ( 'unread' === $m['status'] ) {
			$wpdb->update( $table, array( 'status' => 'read' ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$m['status'] = 'read';
		}
		$reply = 'mailto:' . rawurlencode( $m['email'] ) . '?subject=' . rawurlencode( 'Re: ' . ( isset( $topics[ $m['topic'] ] ) ? $topics[ $m['topic'] ] : '' ) );
		echo '<h1>' . esc_html( $m['name'] ) . ' <small style="font-weight:400">&lt;' . esc_html( $m['email'] ) . '&gt;</small></h1>';
		lhc_admin_notice_from_query();
		echo '<div class="card" style="max-width:820px"><p><strong>' . esc_html( isset( $topics[ $m['topic'] ] ) ? $topics[ $m['topic'] ] : $m['topic'] ) . '</strong>';
		if ( $m['order_ref'] ) {
			$order = function_exists( 'wc_get_order' ) ? wc_get_order( absint( $m['order_ref'] ) ) : false;
			echo ' · ' . esc_html__( 'Order', 'lullhaven-core' ) . ' ' . ( $order ? '<a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $m['order_ref'] ) . '</a>' : '#' . esc_html( $m['order_ref'] ) );
		}
		echo ' · ' . esc_html( lhc_admin_date( $m['created_at'] ) ) . '</p><div style="white-space:pre-wrap;font-size:14px;line-height:1.6">' . esc_html( $m['message'] ) . '</div></div>';
		echo '<p><a class="button button-primary" href="' . esc_url( $reply ) . '">' . esc_html__( 'Reply by email', 'lullhaven-core' ) . '</a> ';
		foreach ( array( 'replied' => __( 'Mark replied', 'lullhaven-core' ), 'unread' => __( 'Mark unread', 'lullhaven-core' ), 'delete' => __( 'Delete', 'lullhaven-core' ) ) as $act => $label ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=lhc_message_action&do=' . $act . '&message=' . $id ), 'lhc_message_' . $id );
			echo '<a class="button' . ( 'delete' === $act ? ' button-link-delete' : '' ) . '" href="' . esc_url( $url ) . '"' . ( 'delete' === $act ? ' onclick="return confirm(\'' . esc_js( __( 'Delete this message?', 'lullhaven-core' ) ) . '\')"' : '' ) . '>' . esc_html( $label ) . '</a> ';
		}
		echo '</p></div>';
		return;
	}

	$status = lhc_qs( 'status' );
	$per    = 30;
	$paged  = max( 1, absint( lhc_qs( 'paged', '1' ) ) );
	if ( isset( $tabs[ $status ] ) && '' !== $status ) {
		$total = lhc_count_status( 'messages', $status );
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table WHERE status = %s ORDER BY id DESC LIMIT %d OFFSET %d", $status, $per, ( $paged - 1 ) * $per ), ARRAY_A ); // phpcs:ignore
	} else {
		$status = '';
		$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table" ); // phpcs:ignore
		$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ), ARRAY_A ); // phpcs:ignore
	}
	$export = wp_nonce_url( admin_url( 'admin-post.php?action=lhc_export&type=messages' ), 'lhc_export' );
	echo '<h1 class="wp-heading-inline">' . esc_html__( 'Messages', 'lullhaven-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( $export ) . '">' . esc_html__( 'Export CSV', 'lullhaven-core' ) . '</a><hr class="wp-header-end">';
	lhc_admin_notice_from_query();
	lhc_status_tabs( 'lhc-messages', $tabs, $status, 'messages' );
	echo '<table class="widefat striped" style="clear:both"><thead><tr><th>' . esc_html__( 'From', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Topic', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Message', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Received', 'lullhaven-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="4">' . esc_html__( 'No messages yet.', 'lullhaven-core' ) . '</td></tr>';
	}
	foreach ( $rows as $m ) {
		$url  = admin_url( 'admin.php?page=lhc-messages&message=' . $m['id'] );
		$bold = 'unread' === $m['status'];
		echo '<tr><td>' . ( $bold ? '<strong>' : '' ) . '<a href="' . esc_url( $url ) . '">' . esc_html( $m['name'] ) . '</a>' . ( $bold ? '</strong>' : '' ) . '<br><small>' . esc_html( $m['email'] ) . '</small></td>';
		echo '<td>' . ( 'safety' === $m['topic'] ? '<span style="color:#b32d2e;font-weight:700">' : '' ) . esc_html( isset( $topics[ $m['topic'] ] ) ? $topics[ $m['topic'] ] : $m['topic'] ) . ( 'safety' === $m['topic'] ? '</span>' : '' ) . ( $m['order_ref'] ? '<br><small>#' . esc_html( $m['order_ref'] ) . '</small>' : '' ) . '</td>';
		echo '<td>' . esc_html( wp_trim_words( $m['message'], 18 ) ) . '</td>';
		echo '<td>' . esc_html( lhc_admin_date( $m['created_at'] ) ) . '<br><small>' . esc_html( ucfirst( $m['status'] ) ) . '</small></td></tr>';
	}
	echo '</tbody></table>';
	lhc_pagination( $total, $per, $paged );
	echo '</div>';
}

add_action(
	'admin_post_lhc_message_action',
	function () {
		global $wpdb;
		lhc_data_cap_check();
		$id = isset( $_GET['message'] ) ? absint( $_GET['message'] ) : 0;
		check_admin_referer( 'lhc_message_' . $id );
		$do    = isset( $_GET['do'] ) ? sanitize_key( wp_unslash( $_GET['do'] ) ) : '';
		$table = lhc_table( 'messages' );
		if ( 'delete' === $do ) {
			$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			wp_safe_redirect( admin_url( 'admin.php?page=lhc-messages&lhc_done=deleted' ) );
			exit;
		}
		if ( in_array( $do, array( 'replied', 'unread', 'read' ), true ) ) {
			$wpdb->update( $table, array( 'status' => $do ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
		$target = 'unread' === $do ? admin_url( 'admin.php?page=lhc-messages&lhc_done=saved' ) : admin_url( 'admin.php?page=lhc-messages&lhc_done=saved&message=' . $id );
		wp_safe_redirect( $target );
		exit;
	}
);

/* --------------------------------------------------------------------------
 * Subscribers
 * ------------------------------------------------------------------------ */

/**
 * Subscribers screen.
 */
function lhc_render_subscribers_page() {
	global $wpdb;
	lhc_data_cap_check();
	$table  = lhc_table( 'subscribers' );
	$status = lhc_qs( 'status' );
	$search = lhc_qs( 's' );
	$per    = 50;
	$paged  = max( 1, absint( lhc_qs( 'paged', '1' ) ) );
	$where  = array( '1=1' );
	$args   = array();
	if ( in_array( $status, array( 'subscribed', 'unsubscribed' ), true ) ) {
		$where[] = 'status = %s';
		$args[]  = $status;
	} else {
		$status = '';
	}
	if ( '' !== $search ) {
		$where[] = 'email LIKE %s';
		$args[]  = '%' . $wpdb->esc_like( $search ) . '%';
	}
	$sql   = " FROM $table WHERE " . implode( ' AND ', $where );
	$total = (int) ( $args ? $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*)' . $sql, $args ) ) : $wpdb->get_var( 'SELECT COUNT(*)' . $sql ) ); // phpcs:ignore
	$rows  = $wpdb->get_results( $wpdb->prepare( 'SELECT *' . $sql . ' ORDER BY id DESC LIMIT %d OFFSET %d', array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ), ARRAY_A ); // phpcs:ignore

	$export = wp_nonce_url( admin_url( 'admin-post.php?action=lhc_export&type=subscribers' ), 'lhc_export' );
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Newsletter subscribers', 'lullhaven-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( $export ) . '">' . esc_html__( 'Export subscribed (CSV)', 'lullhaven-core' ) . '</a><hr class="wp-header-end">';
	lhc_admin_notice_from_query();
	lhc_status_tabs(
		'lhc-subscribers',
		array(
			''             => __( 'All', 'lullhaven-core' ),
			'subscribed'   => __( 'Subscribed', 'lullhaven-core' ),
			'unsubscribed' => __( 'Unsubscribed', 'lullhaven-core' ),
		),
		$status,
		'subscribers'
	);
	echo '<form method="get" class="search-box" style="margin:6px 0"><input type="hidden" name="page" value="lhc-subscribers"><input type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="' . esc_attr__( 'Search email', 'lullhaven-core' ) . '"> <button class="button">' . esc_html__( 'Search', 'lullhaven-core' ) . '</button></form>';
	echo '<table class="widefat striped" style="clear:both"><thead><tr><th>' . esc_html__( 'Email', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Status', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Source', 'lullhaven-core' ) . '</th><th>' . esc_html__( 'Joined', 'lullhaven-core' ) . '</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No subscribers yet.', 'lullhaven-core' ) . '</td></tr>';
	}
	foreach ( $rows as $r ) {
		$del = wp_nonce_url( admin_url( 'admin-post.php?action=lhc_subscriber_delete&id=' . $r['id'] ), 'lhc_subscriber_delete_' . $r['id'] );
		echo '<tr><td>' . esc_html( $r['email'] ) . '</td><td>' . esc_html( ucfirst( $r['status'] ) ) . ( $r['unsubscribed_at'] ? '<br><small>' . esc_html( lhc_admin_date( $r['unsubscribed_at'] ) ) . '</small>' : '' ) . '</td><td>' . esc_html( $r['source'] ) . '</td><td>' . esc_html( lhc_admin_date( $r['created_at'] ) ) . '</td>';
		echo '<td><a class="button-link-delete" href="' . esc_url( $del ) . '" onclick="return confirm(\'' . esc_js( __( 'Delete this subscriber permanently?', 'lullhaven-core' ) ) . '\')">' . esc_html__( 'Delete', 'lullhaven-core' ) . '</a></td></tr>';
	}
	echo '</tbody></table>';
	lhc_pagination( $total, $per, $paged );
	echo '</div>';
}

add_action(
	'admin_post_lhc_subscriber_delete',
	function () {
		global $wpdb;
		lhc_data_cap_check();
		$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
		check_admin_referer( 'lhc_subscriber_delete_' . $id );
		$wpdb->delete( lhc_table( 'subscribers' ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( admin_url( 'admin.php?page=lhc-subscribers&lhc_done=deleted' ) );
		exit;
	}
);

/* --------------------------------------------------------------------------
 * CSV export
 * ------------------------------------------------------------------------ */

add_action(
	'admin_post_lhc_export',
	function () {
		global $wpdb;
		lhc_data_cap_check();
		check_admin_referer( 'lhc_export' );
		$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
		$defs = array(
			'consults'    => array( 'id,name,email,phone,consult_date,slot,format,stage,focus,status,confirmed_time,meeting_link,notes,created_at', 'consult_date DESC' ),
			'messages'    => array( 'id,name,email,topic,order_ref,status,message,created_at', 'id DESC' ),
			'subscribers' => array( 'email,source,created_at', 'id DESC' ),
		);
		if ( ! isset( $defs[ $type ] ) ) {
			wp_die( esc_html__( 'Unknown export.', 'lullhaven-core' ) );
		}
		$where = 'subscribers' === $type ? " WHERE status = 'subscribed'" : '';
		$rows  = $wpdb->get_results( 'SELECT ' . $defs[ $type ][0] . ' FROM ' . lhc_table( $type ) . $where . ' ORDER BY ' . $defs[ $type ][1], ARRAY_A ); // phpcs:ignore
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=lullhaven-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, explode( ',', $defs[ $type ][0] ) );
		foreach ( $rows as $row ) {
			// Neutralise spreadsheet formulas in user-supplied cells.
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
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		exit;
	}
);
