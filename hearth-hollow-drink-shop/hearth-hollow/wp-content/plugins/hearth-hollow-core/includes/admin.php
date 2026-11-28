<?php
/**
 * Admin: Hearth & Hollow menu with Overview, Bookings, Subscriptions, Messages, Subscribers and Settings.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function hearth_hollow_core_admin_menu() {
	$cap = 'manage_woocommerce';
	$new = hearth_hollow_core_counts();
	$badge = $new['attention'] ? ' <span class="awaiting-mod">' . (int) $new['attention'] . '</span>' : '';
	add_menu_page( 'Hearth & Hollow', 'Hearth & Hollow' . $badge, $cap, 'hearth-hollow', 'hearth_hollow_core_page_overview', 'dashicons-coffee', 56 );
	add_submenu_page( 'hearth-hollow', __( 'Overview', 'hearth-hollow-core' ), __( 'Overview', 'hearth-hollow-core' ), $cap, 'hearth-hollow', 'hearth_hollow_core_page_overview' );
	add_submenu_page( 'hearth-hollow', __( 'Tasting bookings', 'hearth-hollow-core' ), __( 'Bookings', 'hearth-hollow-core' ), $cap, 'hh-bookings', 'hearth_hollow_core_page_bookings' );
	add_submenu_page( 'hearth-hollow', __( 'Subscriptions', 'hearth-hollow-core' ), __( 'Subscriptions', 'hearth-hollow-core' ), $cap, 'hh-subscriptions', 'hearth_hollow_core_page_subscriptions' );
	add_submenu_page( 'hearth-hollow', __( 'Messages', 'hearth-hollow-core' ), __( 'Messages', 'hearth-hollow-core' ), $cap, 'hh-messages', 'hearth_hollow_core_page_messages' );
	add_submenu_page( 'hearth-hollow', __( 'Newsletter subscribers', 'hearth-hollow-core' ), __( 'Subscribers', 'hearth-hollow-core' ), $cap, 'hh-subscribers', 'hearth_hollow_core_page_subscribers' );
	add_submenu_page( 'hearth-hollow', __( 'Settings', 'hearth-hollow-core' ), __( 'Settings', 'hearth-hollow-core' ), $cap, 'hh-settings', 'hearth_hollow_core_page_settings' );
}
add_action( 'admin_menu', 'hearth_hollow_core_admin_menu' );

function hearth_hollow_core_counts() {
	global $wpdb;
	static $c = null;
	if ( null !== $c ) return $c;
	$c = array(
		'bookings_pending' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hearth_hollow_core_table( 'bookings' ) . " WHERE status = 'pending'" ),
		'bookings_upcoming' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hearth_hollow_core_table( 'bookings' ) . " WHERE status IN ('pending','confirmed') AND slot_date >= CURDATE()" ),
		'subs_active'      => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hearth_hollow_core_table( 'subscriptions' ) . " WHERE status = 'active'" ),
		'subs_due'         => count( hearth_hollow_core_due_subscriptions() ),
		'messages_new'     => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hearth_hollow_core_table( 'messages' ) . " WHERE status = 'new'" ),
		'subscribers'      => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hearth_hollow_core_table( 'subscribers' ) . " WHERE status = 'subscribed'" ),
	);
	$c['attention'] = $c['bookings_pending'] + $c['messages_new'] + $c['subs_due'];
	return $c;
}

function hearth_hollow_core_admin_css() {
	$screen = get_current_screen();
	if ( ! $screen || ( false === strpos( $screen->id, 'hearth-hollow' ) && false === strpos( $screen->id, 'hh-' ) && 'dashboard' !== $screen->id ) ) return;
	echo '<style>
	.hh-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin:18px 0}
	.hh-card{background:#fff;border:1px solid #dcdcde;border-radius:6px;padding:16px;text-decoration:none;color:#1d2327}
	.hh-card strong{display:block;font-size:28px;line-height:1.1;color:#b85a37}.hh-card span{color:#646970}
	.hh-status{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;background:#f0f0f1}
	.hh-status--pending,.hh-status--new{background:#fcf0e3;color:#8a4b14}.hh-status--confirmed,.hh-status--active,.hh-status--subscribed,.hh-status--replied{background:#e7f5ea;color:#1a6a2e}
	.hh-status--cancelled,.hh-status--unsubscribed{background:#fbeaea;color:#8a1f11}.hh-status--paused,.hh-status--archived,.hh-status--completed,.hh-status--read{background:#f0f0f1;color:#50575e}
	.hh-table td{vertical-align:top}.hh-table .row-actions{position:static;color:#646970}.hh-actions form{display:inline}.hh-actions .button{margin:0 4px 4px 0}
	.hh-msg{white-space:pre-wrap;max-width:560px}.hh-filter{margin:12px 0}.hh-filter a{margin-right:10px}.hh-filter a.current{font-weight:600;color:#000}
	.hh-section{background:#fff;border:1px solid #dcdcde;border-radius:6px;padding:4px 16px 12px;margin-bottom:18px}
	</style>';
}
add_action( 'admin_head', 'hearth_hollow_core_admin_css' );

/** Admin action URL helper (row actions are POSTed from small forms). */
function hearth_hollow_core_admin_button( $entity, $id, $op, $label, $primary = false, $confirm = '' ) {
	$onsubmit = $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '';
	return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . $onsubmit . '>'
		. '<input type="hidden" name="action" value="hh_admin"><input type="hidden" name="entity" value="' . esc_attr( $entity ) . '">'
		. '<input type="hidden" name="id" value="' . esc_attr( $id ) . '"><input type="hidden" name="op" value="' . esc_attr( $op ) . '">'
		. wp_nonce_field( 'hh_admin', '_wpnonce', true, false )
		. '<button type="submit" class="button' . ( $primary ? ' button-primary' : '' ) . ' button-small">' . esc_html( $label ) . '</button></form>';
}

function hearth_hollow_core_admin_notice() {
	if ( empty( $_GET['hh_done'] ) ) return;
	$msg = sanitize_text_field( wp_unslash( $_GET['hh_done'] ) );
	$err = ! empty( $_GET['hh_error'] );
	echo '<div class="notice ' . ( $err ? 'notice-error' : 'notice-success' ) . ' is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
}

function hearth_hollow_core_filter_links( $page, $statuses, $current, $table ) {
	global $wpdb;
	$counts = $wpdb->get_results( "SELECT status, COUNT(*) n FROM {$table} GROUP BY status", OBJECT_K );
	$total  = array_sum( array_map( function ( $r ) { return (int) $r->n; }, $counts ) );
	echo '<div class="hh-filter"><a href="' . esc_url( admin_url( 'admin.php?page=' . $page ) ) . '" class="' . ( '' === $current ? 'current' : '' ) . '">' . esc_html__( 'All', 'hearth-hollow-core' ) . ' (' . (int) $total . ')</a>';
	foreach ( $statuses as $s ) {
		$n = isset( $counts[ $s ] ) ? (int) $counts[ $s ]->n : 0;
		echo '<a href="' . esc_url( admin_url( 'admin.php?page=' . $page . '&status=' . $s ) ) . '" class="' . ( $current === $s ? 'current' : '' ) . '">' . esc_html( hearth_hollow_core_status_label( $s ) ) . ' (' . $n . ')</a>';
	}
	echo '</div>';
}

function hearth_hollow_core_current_status( $allowed ) {
	$s = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
	return in_array( $s, $allowed, true ) ? $s : '';
}

function hearth_hollow_core_paged_rows( $table, $where, $args, $order ) {
	global $wpdb;
	$per   = 30;
	$paged = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$sql   = "FROM {$table} WHERE {$where}";
	$total = (int) ( $args ? $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) {$sql}", $args ) ) : $wpdb->get_var( "SELECT COUNT(*) {$sql}" ) );
	$q     = "SELECT * {$sql} ORDER BY {$order} LIMIT " . $per . ' OFFSET ' . ( ( $paged - 1 ) * $per );
	$rows  = $args ? $wpdb->get_results( $wpdb->prepare( $q, $args ) ) : $wpdb->get_results( $q );
	return array( $rows, $total, $per, $paged );
}

function hearth_hollow_core_pagination( $total, $per, $paged ) {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) return;
	echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( array( 'base' => add_query_arg( 'paged', '%#%' ), 'format' => '', 'current' => $paged, 'total' => $pages ) ) . '</div></div>'; // phpcs:ignore
}

function hearth_hollow_core_search_box( $page, $placeholder ) {
	$s = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	echo '<form method="get" style="float:right;margin-top:-38px"><input type="hidden" name="page" value="' . esc_attr( $page ) . '"><input type="search" name="s" value="' . esc_attr( $s ) . '" placeholder="' . esc_attr( $placeholder ) . '"> <button class="button">' . esc_html__( 'Search', 'hearth-hollow-core' ) . '</button></form>';
	return $s;
}

/* ---------------------------------------------------------------- Overview */

function hearth_hollow_core_page_overview() {
	global $wpdb;
	$c = hearth_hollow_core_counts();
	echo '<div class="wrap"><h1>' . esc_html__( 'Hearth & Hollow', 'hearth-hollow-core' ) . '</h1>';
	hearth_hollow_core_admin_notice();
	echo '<div class="hh-cards">';
	$cards = array(
		array( 'hh-bookings&status=pending', $c['bookings_pending'], __( 'bookings to confirm', 'hearth-hollow-core' ) ),
		array( 'hh-bookings', $c['bookings_upcoming'], __( 'upcoming tastings', 'hearth-hollow-core' ) ),
		array( 'hh-subscriptions&status=active', $c['subs_active'], __( 'active subscriptions', 'hearth-hollow-core' ) ),
		array( 'hh-subscriptions&due=1', $c['subs_due'], __( 'deliveries due', 'hearth-hollow-core' ) ),
		array( 'hh-messages&status=new', $c['messages_new'], __( 'new messages', 'hearth-hollow-core' ) ),
		array( 'hh-subscribers', $c['subscribers'], __( 'newsletter subscribers', 'hearth-hollow-core' ) ),
	);
	foreach ( $cards as $card ) {
		echo '<a class="hh-card" href="' . esc_url( admin_url( 'admin.php?page=' . $card[0] ) ) . '"><strong>' . (int) $card[1] . '</strong><span>' . esc_html( $card[2] ) . '</span></a>';
	}
	echo '</div>';

	$due = hearth_hollow_core_due_subscriptions();
	echo '<div class="hh-section"><h2>' . esc_html__( 'Deliveries due', 'hearth-hollow-core' ) . '</h2>';
	if ( $due ) {
		echo '<p>' . esc_html( sprintf( _n( '%d subscription is due. Creating renewals makes a "Pending payment" order for each and emails the customer a payment link.', '%d subscriptions are due. Creating renewals makes a "Pending payment" order for each and emails the customer a payment link.', count( $due ), 'hearth-hollow-core' ), count( $due ) ) ) . '</p>';
		echo hearth_hollow_core_admin_button( 'subscription', 0, 'renew_all', __( 'Create all due renewal orders', 'hearth-hollow-core' ), true ); // phpcs:ignore
	} else {
		echo '<p>' . esc_html__( 'Nothing due today.', 'hearth-hollow-core' ) . '</p>';
	}
	echo '</div>';

	$upcoming = $wpdb->get_results( 'SELECT * FROM ' . hearth_hollow_core_table( 'bookings' ) . " WHERE status IN ('pending','confirmed') AND slot_date >= CURDATE() ORDER BY slot_date, slot_time LIMIT 8" );
	echo '<div class="hh-section"><h2>' . esc_html__( 'Next tastings', 'hearth-hollow-core' ) . '</h2>';
	if ( $upcoming ) {
		echo '<table class="widefat striped"><tbody>';
		foreach ( $upcoming as $b ) {
			echo '<tr><td>' . esc_html( hearth_hollow_core_format_slot( $b->slot_date, $b->slot_time ) ) . '</td><td>' . esc_html( $b->name ) . '</td><td>' . esc_html( hearth_hollow_core_booking_types()[ $b->session_type ] ?? $b->session_type ) . '</td><td><span class="hh-status hh-status--' . esc_attr( $b->status ) . '">' . esc_html( hearth_hollow_core_status_label( $b->status ) ) . '</span></td></tr>';
		}
		echo '</tbody></table>';
	} else {
		echo '<p>' . esc_html__( 'No upcoming tastings.', 'hearth-hollow-core' ) . '</p>';
	}
	echo '</div>';

	$links = array();
	foreach ( array( 'tasting-table' => __( 'Tasting Table', 'hearth-hollow-core' ), 'subscriptions' => __( 'Subscriptions', 'hearth-hollow-core' ), 'contact' => __( 'Contact', 'hearth-hollow-core' ) ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p ) $links[] = '<a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank">' . esc_html( $label ) . '</a>';
	}
	echo '<p>' . esc_html__( 'Public pages:', 'hearth-hollow-core' ) . ' ' . implode( ' · ', $links ) . '</p></div>'; // phpcs:ignore
}

/* ---------------------------------------------------------------- Bookings */

function hearth_hollow_core_page_bookings() {
	$t        = hearth_hollow_core_table( 'bookings' );
	$statuses = array( 'pending', 'confirmed', 'completed', 'cancelled' );
	$status   = hearth_hollow_core_current_status( $statuses );
	echo '<div class="wrap"><h1>' . esc_html__( 'Tasting bookings', 'hearth-hollow-core' ) . '</h1>';
	hearth_hollow_core_admin_notice();
	hearth_hollow_core_filter_links( 'hh-bookings', $statuses, $status, $t );
	$s     = hearth_hollow_core_search_box( 'hh-bookings', __( 'Name or email', 'hearth-hollow-core' ) );
	$where = '1=1';
	$args  = array();
	if ( $status ) { $where .= ' AND status = %s'; $args[] = $status; }
	if ( $s ) { $where .= ' AND ( name LIKE %s OR email LIKE %s )'; $args[] = '%' . $GLOBALS['wpdb']->esc_like( $s ) . '%'; $args[] = end( $args ); }
	list( $rows, $total, $per, $paged ) = hearth_hollow_core_paged_rows( $t, $where, $args, "slot_date >= CURDATE() DESC, CASE WHEN slot_date >= CURDATE() THEN slot_date END ASC, slot_date DESC, slot_time" );
	echo '<table class="widefat striped hh-table"><thead><tr><th>' . esc_html__( 'When', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Guest', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Details', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Status', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Actions', 'hearth-hollow-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="5">' . esc_html__( 'No bookings yet.', 'hearth-hollow-core' ) . '</td></tr>';
	foreach ( $rows as $b ) {
		echo '<tr><td><strong>' . esc_html( hearth_hollow_core_format_slot( $b->slot_date, $b->slot_time ) ) . '</strong><br><small>' . esc_html( hearth_hollow_core_booking_types()[ $b->session_type ] ?? $b->session_type ) . '</small></td>';
		echo '<td>' . esc_html( $b->name ) . '<br><a href="mailto:' . esc_attr( $b->email ) . '">' . esc_html( $b->email ) . '</a>' . ( $b->phone ? '<br>' . esc_html( $b->phone ) : '' ) . '</td>';
		echo '<td>' . esc_html__( 'Brews with:', 'hearth-hollow-core' ) . ' ' . esc_html( hearth_hollow_core_brew_methods()[ $b->brew_method ] ?? $b->brew_method ) . ( $b->interests ? '<br>' . esc_html__( 'Curious about:', 'hearth-hollow-core' ) . ' ' . esc_html( str_replace( ',', ', ', $b->interests ) ) : '' ) . ( $b->notes ? '<div class="hh-msg"><em>' . esc_html( $b->notes ) . '</em></div>' : '' ) . '<br><small>' . esc_html( sprintf( __( 'Booked %s', 'hearth-hollow-core' ), mysql2date( 'j M Y H:i', $b->created_at ) ) ) . '</small></td>';
		echo '<td><span class="hh-status hh-status--' . esc_attr( $b->status ) . '">' . esc_html( hearth_hollow_core_status_label( $b->status ) ) . '</span></td><td class="hh-actions">';
		if ( 'pending' === $b->status ) echo hearth_hollow_core_admin_button( 'booking', $b->id, 'confirmed', __( 'Confirm & email', 'hearth-hollow-core' ), true ); // phpcs:ignore
		if ( in_array( $b->status, array( 'pending', 'confirmed' ), true ) ) {
			echo hearth_hollow_core_admin_button( 'booking', $b->id, 'completed', __( 'Mark done', 'hearth-hollow-core' ) ); // phpcs:ignore
			echo hearth_hollow_core_admin_button( 'booking', $b->id, 'cancelled', __( 'Cancel & email', 'hearth-hollow-core' ), false, __( 'Cancel this booking and email the guest?', 'hearth-hollow-core' ) ); // phpcs:ignore
		}
		echo hearth_hollow_core_admin_button( 'booking', $b->id, 'delete', __( 'Delete', 'hearth-hollow-core' ), false, __( 'Delete this booking permanently?', 'hearth-hollow-core' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	hearth_hollow_core_pagination( $total, $per, $paged );
	echo '</div>';
}

/* ---------------------------------------------------------------- Subscriptions */

function hearth_hollow_core_page_subscriptions() {
	$t        = hearth_hollow_core_table( 'subscriptions' );
	$statuses = array( 'active', 'paused', 'cancelled' );
	$status   = hearth_hollow_core_current_status( $statuses );
	$due_only = ! empty( $_GET['due'] );
	echo '<div class="wrap"><h1>' . esc_html__( 'Subscriptions', 'hearth-hollow-core' ) . '</h1>';
	hearth_hollow_core_admin_notice();
	hearth_hollow_core_filter_links( 'hh-subscriptions', $statuses, $status, $t );
	$s     = hearth_hollow_core_search_box( 'hh-subscriptions', __( 'Customer email', 'hearth-hollow-core' ) );
	$where = '1=1';
	$args  = array();
	if ( $status ) { $where .= ' AND status = %s'; $args[] = $status; }
	if ( $due_only ) { $where .= " AND status = 'active' AND next_ship_date <= %s"; $args[] = current_time( 'Y-m-d' ); }
	if ( $s ) { $where .= ' AND ( email LIKE %s OR name LIKE %s )'; $args[] = '%' . $GLOBALS['wpdb']->esc_like( $s ) . '%'; $args[] = end( $args ); }
	list( $rows, $total, $per, $paged ) = hearth_hollow_core_paged_rows( $t, $where, $args, "FIELD(status,'active','paused','cancelled'), next_ship_date" );
	echo '<table class="widefat striped hh-table"><thead><tr><th>#</th><th>' . esc_html__( 'Customer', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Drink', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Rhythm', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Next delivery', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Orders', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Status', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Actions', 'hearth-hollow-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="8">' . esc_html__( 'No subscriptions yet. Customers start them from the Subscriptions page.', 'hearth-hollow-core' ) . '</td></tr>';
	$today = current_time( 'Y-m-d' );
	foreach ( $rows as $r ) {
		$p = wc_get_product( $r->product_id );
		echo '<tr><td>' . (int) $r->id . '</td>';
		echo '<td>' . esc_html( $r->name ) . '<br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a>' . ( $r->customer_id ? '<br><a href="' . esc_url( get_edit_user_link( $r->customer_id ) ) . '">' . esc_html__( 'Account', 'hearth-hollow-core' ) . '</a>' : '<br><small>' . esc_html__( 'Guest', 'hearth-hollow-core' ) . '</small>' ) . '</td>';
		echo '<td>' . esc_html( $r->quantity . ' × ' . ( $p ? $p->get_name() : '#' . $r->product_id ) ) . '<br><small>' . esc_html( (float) $r->discount_pct . '% off' . ( $r->grind ? ' · ' . ( hearth_hollow_core_grinds()[ $r->grind ] ?? $r->grind ) : '' ) ) . '</small></td>';
		echo '<td>' . esc_html( hearth_hollow_core_frequencies()[ (int) $r->frequency_weeks ] ?? $r->frequency_weeks . ' weeks' ) . '</td>';
		echo '<td>' . ( 'active' === $r->status ? esc_html( hearth_hollow_core_format_slot( $r->next_ship_date ) ) . ( $r->next_ship_date <= $today ? ' <span class="hh-status hh-status--pending">' . esc_html__( 'Due', 'hearth-hollow-core' ) . '</span>' : '' ) : '—' ) . '</td>';
		$o1 = wc_get_order( $r->order_id );
		$ol = $r->last_order_id && $r->last_order_id !== $r->order_id ? wc_get_order( $r->last_order_id ) : null;
		echo '<td>' . ( $o1 ? '<a href="' . esc_url( $o1->get_edit_order_url() ) . '">#' . esc_html( $o1->get_order_number() ) . '</a>' : '—' ) . ( $ol ? '<br>' . esc_html__( 'Latest', 'hearth-hollow-core' ) . ' <a href="' . esc_url( $ol->get_edit_order_url() ) . '">#' . esc_html( $ol->get_order_number() ) . '</a> (' . esc_html( wc_get_order_status_name( $ol->get_status() ) ) . ')' : '' ) . '<br><small>' . esc_html( sprintf( _n( '%d renewal', '%d renewals', (int) $r->renewals, 'hearth-hollow-core' ), (int) $r->renewals ) ) . '</small></td>';
		echo '<td><span class="hh-status hh-status--' . esc_attr( $r->status ) . '">' . esc_html( hearth_hollow_core_status_label( $r->status ) ) . '</span></td><td class="hh-actions">';
		if ( 'active' === $r->status ) {
			echo hearth_hollow_core_admin_button( 'subscription', $r->id, 'renew', __( 'Create renewal order', 'hearth-hollow-core' ), true ); // phpcs:ignore
			echo hearth_hollow_core_admin_button( 'subscription', $r->id, 'skip', __( 'Skip next', 'hearth-hollow-core' ) ); // phpcs:ignore
			echo hearth_hollow_core_admin_button( 'subscription', $r->id, 'pause', __( 'Pause', 'hearth-hollow-core' ) ); // phpcs:ignore
		}
		if ( 'paused' === $r->status ) echo hearth_hollow_core_admin_button( 'subscription', $r->id, 'resume', __( 'Resume', 'hearth-hollow-core' ) ); // phpcs:ignore
		if ( 'cancelled' !== $r->status ) echo hearth_hollow_core_admin_button( 'subscription', $r->id, 'cancel', __( 'Cancel', 'hearth-hollow-core' ), false, __( 'Cancel this subscription?', 'hearth-hollow-core' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	hearth_hollow_core_pagination( $total, $per, $paged );
	echo '</div>';
}

/* ---------------------------------------------------------------- Messages */

function hearth_hollow_core_page_messages() {
	$t        = hearth_hollow_core_table( 'messages' );
	$statuses = array( 'new', 'read', 'replied', 'archived' );
	$status   = hearth_hollow_core_current_status( $statuses );
	echo '<div class="wrap"><h1>' . esc_html__( 'Messages', 'hearth-hollow-core' ) . '</h1>';
	hearth_hollow_core_admin_notice();
	hearth_hollow_core_filter_links( 'hh-messages', $statuses, $status, $t );
	$s     = hearth_hollow_core_search_box( 'hh-messages', __( 'Name, email or text', 'hearth-hollow-core' ) );
	$where = $status ? 'status = %s' : "status <> 'archived'";
	$args  = $status ? array( $status ) : array();
	if ( $s ) { $where .= ' AND ( name LIKE %s OR email LIKE %s OR message LIKE %s )'; $like = '%' . $GLOBALS['wpdb']->esc_like( $s ) . '%'; array_push( $args, $like, $like, $like ); }
	list( $rows, $total, $per, $paged ) = hearth_hollow_core_paged_rows( $t, $where, $args, "status = 'new' DESC, created_at DESC" );
	echo '<table class="widefat striped hh-table"><thead><tr><th>' . esc_html__( 'From', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Message', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Status', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Actions', 'hearth-hollow-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="4">' . esc_html__( 'No messages.', 'hearth-hollow-core' ) . '</td></tr>';
	foreach ( $rows as $m ) {
		$order_link = '';
		if ( $m->order_ref && ctype_digit( $m->order_ref ) && ( $o = wc_get_order( (int) $m->order_ref ) ) ) $order_link = ' · <a href="' . esc_url( $o->get_edit_order_url() ) . '">' . esc_html__( 'Order', 'hearth-hollow-core' ) . ' #' . esc_html( $o->get_order_number() ) . '</a>';
		elseif ( $m->order_ref ) $order_link = ' · ' . esc_html__( 'Order ref:', 'hearth-hollow-core' ) . ' ' . esc_html( $m->order_ref );
		$reply = 'mailto:' . rawurlencode( $m->email ) . '?subject=' . rawurlencode( 'Re: ' . ( hearth_hollow_core_contact_topics()[ $m->topic ] ?? 'Your message' ) . ' — Hearth & Hollow' );
		echo '<tr><td><strong>' . esc_html( $m->name ) . '</strong><br><a href="mailto:' . esc_attr( $m->email ) . '">' . esc_html( $m->email ) . '</a><br><small>' . esc_html( mysql2date( 'j M Y H:i', $m->created_at ) ) . '</small></td>';
		echo '<td><strong>' . esc_html( hearth_hollow_core_contact_topics()[ $m->topic ] ?? $m->topic ) . '</strong>' . $order_link . '<div class="hh-msg">' . esc_html( $m->message ) . '</div></td>'; // phpcs:ignore
		echo '<td><span class="hh-status hh-status--' . esc_attr( $m->status ) . '">' . esc_html( hearth_hollow_core_status_label( $m->status ) ) . '</span></td><td class="hh-actions">';
		echo '<a class="button button-primary button-small" href="' . esc_url( $reply ) . '">' . esc_html__( 'Reply', 'hearth-hollow-core' ) . '</a> ';
		if ( 'new' === $m->status ) echo hearth_hollow_core_admin_button( 'message', $m->id, 'read', __( 'Mark read', 'hearth-hollow-core' ) ); // phpcs:ignore
		if ( 'replied' !== $m->status ) echo hearth_hollow_core_admin_button( 'message', $m->id, 'replied', __( 'Mark replied', 'hearth-hollow-core' ) ); // phpcs:ignore
		if ( 'archived' !== $m->status ) echo hearth_hollow_core_admin_button( 'message', $m->id, 'archived', __( 'Archive', 'hearth-hollow-core' ) ); // phpcs:ignore
		echo hearth_hollow_core_admin_button( 'message', $m->id, 'delete', __( 'Delete', 'hearth-hollow-core' ), false, __( 'Delete this message permanently?', 'hearth-hollow-core' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	hearth_hollow_core_pagination( $total, $per, $paged );
	echo '</div>';
}

/* ---------------------------------------------------------------- Subscribers */

function hearth_hollow_core_page_subscribers() {
	$t        = hearth_hollow_core_table( 'subscribers' );
	$statuses = array( 'subscribed', 'unsubscribed' );
	$status   = hearth_hollow_core_current_status( $statuses );
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Newsletter subscribers', 'hearth-hollow-core' ) . '</h1> ';
	echo '<a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=hh_export_subscribers' ), 'hh_export' ) ) . '">' . esc_html__( 'Export CSV', 'hearth-hollow-core' ) . '</a><hr class="wp-header-end">';
	hearth_hollow_core_admin_notice();
	hearth_hollow_core_filter_links( 'hh-subscribers', $statuses, $status, $t );
	$s     = hearth_hollow_core_search_box( 'hh-subscribers', __( 'Email', 'hearth-hollow-core' ) );
	$where = '1=1';
	$args  = array();
	if ( $status ) { $where .= ' AND status = %s'; $args[] = $status; }
	if ( $s ) { $where .= ' AND email LIKE %s'; $args[] = '%' . $GLOBALS['wpdb']->esc_like( $s ) . '%'; }
	list( $rows, $total, $per, $paged ) = hearth_hollow_core_paged_rows( $t, $where, $args, 'created_at DESC' );
	echo '<table class="widefat striped hh-table"><thead><tr><th>' . esc_html__( 'Email', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Name', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Source', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Joined', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Status', 'hearth-hollow-core' ) . '</th><th>' . esc_html__( 'Actions', 'hearth-hollow-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No subscribers yet.', 'hearth-hollow-core' ) . '</td></tr>';
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( $r->first_name ) . '</td><td>' . esc_html( $r->source ) . '</td><td>' . esc_html( mysql2date( 'j M Y', $r->created_at ) ) . '</td>';
		echo '<td><span class="hh-status hh-status--' . esc_attr( $r->status ) . '">' . esc_html( hearth_hollow_core_status_label( $r->status ) ) . '</span></td><td class="hh-actions">';
		echo 'subscribed' === $r->status ? hearth_hollow_core_admin_button( 'subscriber', $r->id, 'unsubscribed', __( 'Unsubscribe', 'hearth-hollow-core' ) ) : hearth_hollow_core_admin_button( 'subscriber', $r->id, 'subscribed', __( 'Resubscribe', 'hearth-hollow-core' ) ); // phpcs:ignore
		echo hearth_hollow_core_admin_button( 'subscriber', $r->id, 'delete', __( 'Delete', 'hearth-hollow-core' ), false, __( 'Delete this subscriber permanently?', 'hearth-hollow-core' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	hearth_hollow_core_pagination( $total, $per, $paged );
	echo '</div>';
}

function hearth_hollow_core_export_subscribers() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'hh_export' ) ) wp_die( 'Not allowed' );
	$rows = $wpdb->get_results( 'SELECT email, first_name, source, status, created_at FROM ' . hearth_hollow_core_table( 'subscribers' ) . ' ORDER BY created_at', ARRAY_A );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=hearth-hollow-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'first_name', 'source', 'status', 'joined' ) );
	foreach ( $rows as $r ) {
		// Neutralise spreadsheet formula injection.
		fputcsv( $out, array_map( function ( $v ) { return preg_match( '/^[=+\-@]/', (string) $v ) ? "'" . $v : $v; }, $r ) );
	}
	fclose( $out );
	exit;
}
add_action( 'admin_post_hh_export_subscribers', 'hearth_hollow_core_export_subscribers' );

/* ---------------------------------------------------------------- Admin actions */

function hearth_hollow_core_handle_admin_action() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Not allowed' );
	check_admin_referer( 'hh_admin' );
	$entity = isset( $_POST['entity'] ) ? sanitize_key( wp_unslash( $_POST['entity'] ) ) : '';
	$id     = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$op     = isset( $_POST['op'] ) ? sanitize_key( wp_unslash( $_POST['op'] ) ) : '';
	$now    = current_time( 'mysql' );
	$msg    = __( 'Updated.', 'hearth-hollow-core' );
	$error  = false;
	$map    = array( 'booking' => 'bookings', 'subscription' => 'subscriptions', 'message' => 'messages', 'subscriber' => 'subscribers' );
	if ( ! isset( $map[ $entity ] ) ) wp_die( 'Unknown entity' );
	$t = hearth_hollow_core_table( $map[ $entity ] );

	if ( 'subscription' === $entity && 'renew_all' === $op ) {
		$ok = 0; $fail = array();
		foreach ( hearth_hollow_core_due_subscriptions() as $sub ) {
			$r = hearth_hollow_core_create_renewal( $sub->id );
			if ( is_wp_error( $r ) ) $fail[] = '#' . $sub->id . ': ' . $r->get_error_message(); else $ok++;
		}
		$msg   = sprintf( __( '%d renewal orders created.', 'hearth-hollow-core' ), $ok ) . ( $fail ? ' ' . implode( ' ', $fail ) : '' );
		$error = (bool) $fail;
	} elseif ( 'delete' === $op ) {
		$wpdb->delete( $t, array( 'id' => $id ) );
		$msg = __( 'Deleted.', 'hearth-hollow-core' );
	} elseif ( 'booking' === $entity && in_array( $op, array( 'confirmed', 'completed', 'cancelled' ), true ) ) {
		$b = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t} WHERE id = %d", $id ) );
		if ( $b ) {
			$wpdb->update( $t, array( 'status' => $op, 'updated_at' => $now ), array( 'id' => $id ) );
			$when = hearth_hollow_core_format_slot( $b->slot_date, $b->slot_time );
			if ( 'confirmed' === $op ) {
				hearth_hollow_core_mail( $b->email, __( 'Your tasting is confirmed', 'hearth-hollow-core' ), __( 'It’s a date', 'hearth-hollow-core' ), '<p>' . sprintf( esc_html__( 'Hi %1$s, your tasting on %2$s is confirmed. We’ll be in touch the day before.', 'hearth-hollow-core' ), esc_html( $b->name ), '<strong>' . esc_html( $when ) . '</strong>' ) . '</p>' );
				$msg = __( 'Booking confirmed and guest emailed.', 'hearth-hollow-core' );
			} elseif ( 'cancelled' === $op ) {
				hearth_hollow_core_mail( $b->email, __( 'Your tasting has been cancelled', 'hearth-hollow-core' ), __( 'A change of plans', 'hearth-hollow-core' ), '<p>' . sprintf( esc_html__( 'Hi %1$s, we’re sorry — we had to cancel your tasting on %2$s. Book another time any day at %3$s.', 'hearth-hollow-core' ), esc_html( $b->name ), esc_html( $when ), '<a href="' . esc_url( home_url( '/tasting-table/' ) ) . '">' . esc_html__( 'the Tasting Table', 'hearth-hollow-core' ) . '</a>' ) . '</p>' );
				$msg = __( 'Booking cancelled and guest emailed. The slot is free again.', 'hearth-hollow-core' );
			}
		}
	} elseif ( 'subscription' === $entity ) {
		$sub = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$t} WHERE id = %d", $id ) );
		if ( $sub && 'renew' === $op ) {
			$r = hearth_hollow_core_create_renewal( $id );
			if ( is_wp_error( $r ) ) { $msg = $r->get_error_message(); $error = true; }
			else $msg = sprintf( __( 'Renewal order #%s created and payment link emailed.', 'hearth-hollow-core' ), $r->get_order_number() );
		} elseif ( ! $sub || ! hearth_hollow_core_change_subscription( $sub, $op ) ) {
			$msg = __( 'That change could not be made.', 'hearth-hollow-core' ); $error = true;
		}
	} elseif ( 'message' === $entity && in_array( $op, array( 'read', 'replied', 'archived' ), true ) ) {
		$wpdb->update( $t, array( 'status' => $op, 'updated_at' => $now ), array( 'id' => $id ) );
	} elseif ( 'subscriber' === $entity && in_array( $op, array( 'subscribed', 'unsubscribed' ), true ) ) {
		$wpdb->update( $t, array( 'status' => $op, 'updated_at' => $now ), array( 'id' => $id ) );
	}

	$back = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=hearth-hollow' );
	$back = remove_query_arg( array( 'hh_done', 'hh_error' ), $back );
	wp_safe_redirect( add_query_arg( array_filter( array( 'hh_done' => rawurlencode( $msg ), 'hh_error' => $error ? 1 : 0 ) ), $back ) );
	exit;
}
add_action( 'admin_post_hh_admin', 'hearth_hollow_core_handle_admin_action' );

/* ---------------------------------------------------------------- Settings */

function hearth_hollow_core_page_settings() {
	$s    = hearth_hollow_core_settings();
	$days = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun' );
	echo '<div class="wrap"><h1>' . esc_html__( 'Hearth & Hollow settings', 'hearth-hollow-core' ) . '</h1>';
	hearth_hollow_core_admin_notice();
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="hh_save_settings">';
	wp_nonce_field( 'hh_settings' );
	echo '<table class="form-table" role="presentation">';
	echo '<tr><th><label for="hh-notify">' . esc_html__( 'Send notifications to', 'hearth-hollow-core' ) . '</label></th><td><input id="hh-notify" class="regular-text" type="email" name="notify_email" value="' . esc_attr( $s['notify_email'] ) . '"><p class="description">' . esc_html__( 'New bookings, messages and customer subscription changes.', 'hearth-hollow-core' ) . '</p></td></tr>';
	echo '<tr><th>' . esc_html__( 'Tasting days', 'hearth-hollow-core' ) . '</th><td>';
	foreach ( $days as $n => $l ) echo '<label style="margin-right:12px"><input type="checkbox" name="booking_days[]" value="' . (int) $n . '"' . checked( in_array( $n, array_map( 'intval', (array) $s['booking_days'] ), true ), true, false ) . '> ' . esc_html( $l ) . '</label>';
	echo '</td></tr>';
	echo '<tr><th><label for="hh-slots">' . esc_html__( 'Tasting times', 'hearth-hollow-core' ) . '</label></th><td><input id="hh-slots" class="regular-text" name="booking_slots" value="' . esc_attr( $s['booking_slots'] ) . '"><p class="description">' . esc_html__( '24-hour HH:MM, comma separated.', 'hearth-hollow-core' ) . '</p></td></tr>';
	echo '<tr><th><label for="hh-horizon">' . esc_html__( 'Bookable days ahead', 'hearth-hollow-core' ) . '</label></th><td><input id="hh-horizon" type="number" min="1" max="90" name="booking_horizon" value="' . esc_attr( $s['booking_horizon'] ) . '"></td></tr>';
	echo '<tr><th><label for="hh-d1">' . esc_html__( 'Subscription discount (1 bag)', 'hearth-hollow-core' ) . '</label></th><td><input id="hh-d1" type="number" min="0" max="50" step="0.5" name="sub_discount" value="' . esc_attr( $s['sub_discount'] ) . '"> %</td></tr>';
	echo '<tr><th><label for="hh-d2">' . esc_html__( 'Subscription discount (2+ bags)', 'hearth-hollow-core' ) . '</label></th><td><input id="hh-d2" type="number" min="0" max="50" step="0.5" name="sub_discount_two" value="' . esc_attr( $s['sub_discount_two'] ) . '"> %</td></tr>';
	echo '<tr><th><label for="hh-coupon">' . esc_html__( 'Newsletter welcome coupon', 'hearth-hollow-core' ) . '</label></th><td><input id="hh-coupon" name="welcome_coupon" value="' . esc_attr( $s['welcome_coupon'] ) . '"><p class="description">' . esc_html__( 'Shown after signing up; only valid on a customer’s first order. Create it under Marketing → Coupons.', 'hearth-hollow-core' ) . '</p></td></tr>';
	echo '</table>';
	submit_button();
	echo '</form>';
	echo '<hr><h2>' . esc_html__( 'Store setup', 'hearth-hollow-core' ) . '</h2><p>' . esc_html__( 'Re-runs the idempotent setup: legal & help pages, booking/subscription shortcodes, welcome coupon, account options, subscribable products and permalinks. Existing content is not overwritten.', 'hearth-hollow-core' ) . '</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="hh_run_setup">';
	wp_nonce_field( 'hh_setup' );
	submit_button( __( 'Run store setup', 'hearth-hollow-core' ), 'secondary' );
	echo '</form></div>';
}

function hearth_hollow_core_save_settings() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Not allowed' );
	check_admin_referer( 'hh_settings' );
	$days = isset( $_POST['booking_days'] ) ? array_values( array_intersect( array_map( 'absint', (array) wp_unslash( $_POST['booking_days'] ) ), range( 1, 7 ) ) ) : array();
	$new  = array(
		'notify_email'     => is_email( wp_unslash( $_POST['notify_email'] ?? '' ) ) ? sanitize_email( wp_unslash( $_POST['notify_email'] ) ) : get_option( 'admin_email' ),
		'booking_days'     => $days,
		'booking_slots'    => sanitize_text_field( wp_unslash( $_POST['booking_slots'] ?? '' ) ),
		'booking_horizon'  => min( 90, max( 1, absint( $_POST['booking_horizon'] ?? 21 ) ) ),
		'sub_discount'     => min( 50, max( 0, (float) ( $_POST['sub_discount'] ?? 10 ) ) ),
		'sub_discount_two' => min( 50, max( 0, (float) ( $_POST['sub_discount_two'] ?? 15 ) ) ),
		'welcome_coupon'   => wc_format_coupon_code( wp_unslash( $_POST['welcome_coupon'] ?? 'HOLLOW10' ) ),
	);
	update_option( 'hearth_hollow_settings', $new );
	wp_safe_redirect( add_query_arg( 'hh_done', rawurlencode( __( 'Settings saved.', 'hearth-hollow-core' ) ), admin_url( 'admin.php?page=hh-settings' ) ) );
	exit;
}
add_action( 'admin_post_hh_save_settings', 'hearth_hollow_core_save_settings' );

function hearth_hollow_core_handle_setup() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Not allowed' );
	check_admin_referer( 'hh_setup' );
	$log = hearth_hollow_core_setup_store();
	wp_safe_redirect( add_query_arg( 'hh_done', rawurlencode( sprintf( __( 'Store setup finished: %s', 'hearth-hollow-core' ), implode( '; ', $log ) ?: __( 'nothing to change', 'hearth-hollow-core' ) ) ), admin_url( 'admin.php?page=hh-settings' ) ) );
	exit;
}
add_action( 'admin_post_hh_run_setup', 'hearth_hollow_core_handle_setup' );

/* ---------------------------------------------------------------- Dashboard widget + order list hint */

add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) return;
	wp_add_dashboard_widget( 'hearth_hollow_widget', 'Hearth & Hollow', function () {
		$c = hearth_hollow_core_counts();
		echo '<div class="hh-cards" style="margin:0">';
		foreach ( array( array( 'hh-bookings&status=pending', $c['bookings_pending'], __( 'bookings to confirm', 'hearth-hollow-core' ) ), array( 'hh-subscriptions&due=1', $c['subs_due'], __( 'deliveries due', 'hearth-hollow-core' ) ), array( 'hh-messages&status=new', $c['messages_new'], __( 'new messages', 'hearth-hollow-core' ) ) ) as $card ) {
			echo '<a class="hh-card" href="' . esc_url( admin_url( 'admin.php?page=' . $card[0] ) ) . '"><strong>' . (int) $card[1] . '</strong><span>' . esc_html( $card[2] ) . '</span></a>';
		}
		echo '</div>';
	} );
} );
