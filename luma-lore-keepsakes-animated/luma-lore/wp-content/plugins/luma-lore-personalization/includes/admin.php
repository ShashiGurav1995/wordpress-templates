<?php
/**
 * wp-admin: Luma & Lore menu (Overview, Concierge, Proofs, Reminders, Subscribers,
 * Messages, Settings), row actions, CSV export and a dashboard widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function llp_cap() { return 'manage_woocommerce'; }

function llp_attention_count() {
	global $wpdb;
	return (int) $wpdb->get_var( "SELECT
		(SELECT COUNT(*) FROM " . llp_table( 'consultations' ) . " WHERE status='pending') +
		(SELECT COUNT(*) FROM " . llp_table( 'messages' ) . " WHERE status='new') +
		(SELECT COUNT(*) FROM " . llp_table( 'proofs' ) . " WHERE status IN ('queued','changes'))" );
}

add_action( 'admin_menu', function () {
	if ( get_option( 'llp_db_version' ) !== LLP_DB_VERSION ) return;
	$n      = llp_attention_count();
	$bubble = $n ? ' <span class="awaiting-mod count-' . $n . '"><span class="pending-count">' . $n . '</span></span>' : '';
	add_menu_page( 'Luma & Lore', 'Luma & Lore' . $bubble, llp_cap(), 'llp', 'llp_page_overview', 'dashicons-heart', 56 );
	add_submenu_page( 'llp', __( 'Overview', 'luma-lore-personalization' ), __( 'Overview', 'luma-lore-personalization' ), llp_cap(), 'llp', 'llp_page_overview' );
	add_submenu_page( 'llp', __( 'Concierge chats', 'luma-lore-personalization' ), __( 'Concierge chats', 'luma-lore-personalization' ), llp_cap(), 'llp-concierge', 'llp_page_concierge' );
	add_submenu_page( 'llp', __( 'Proofs', 'luma-lore-personalization' ), __( 'Proofs', 'luma-lore-personalization' ), llp_cap(), 'llp-proofs', 'llp_page_proofs' );
	add_submenu_page( 'llp', __( 'Gift reminders', 'luma-lore-personalization' ), __( 'Gift reminders', 'luma-lore-personalization' ), llp_cap(), 'llp-reminders', 'llp_page_reminders' );
	add_submenu_page( 'llp', __( 'Subscribers', 'luma-lore-personalization' ), __( 'Subscribers', 'luma-lore-personalization' ), llp_cap(), 'llp-subscribers', 'llp_page_subscribers' );
	add_submenu_page( 'llp', __( 'Messages', 'luma-lore-personalization' ), __( 'Messages', 'luma-lore-personalization' ), llp_cap(), 'llp-messages', 'llp_page_messages' );
	add_submenu_page( 'llp', __( 'Settings', 'luma-lore-personalization' ), __( 'Settings', 'luma-lore-personalization' ), llp_cap(), 'llp-settings', 'llp_page_settings' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( false !== strpos( $hook, 'llp' ) || 'index.php' === $hook ) wp_enqueue_style( 'llp-admin', LLP_URL . 'assets/admin.css', array(), LLP_VERSION );
} );

/* ------------------------------------------------------------------ Shared bits */

function llp_admin_url( $page, $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => $page ), $args ), admin_url( 'admin.php' ) );
}

function llp_action_button( $table, $id, $do, $label, $class = 'button-small', $confirm = '' ) {
	$h  = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="llp-inline"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>';
	$h .= '<input type="hidden" name="action" value="llp_admin"><input type="hidden" name="t" value="' . esc_attr( $table ) . '"><input type="hidden" name="id" value="' . esc_attr( $id ) . '"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
	$h .= wp_nonce_field( 'llp_admin', '_wpnonce', true, false ) . '<button class="button ' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
	return $h;
}

function llp_status_filter( $page, $statuses, $current ) {
	$links = array( '<a href="' . esc_url( llp_admin_url( $page ) ) . '"' . ( '' === $current ? ' class="current"' : '' ) . '>' . esc_html__( 'All', 'luma-lore-personalization' ) . '</a>' );
	foreach ( $statuses as $k => $l ) $links[] = '<a href="' . esc_url( llp_admin_url( $page, array( 'status' => $k ) ) ) . '"' . ( $current === $k ? ' class="current"' : '' ) . '>' . esc_html( $l ) . '</a>';
	echo '<ul class="subsubsub"><li>' . implode( ' | </li><li>', $links ) . '</li></ul>';
}

function llp_paged_rows( $table, $where = '1=1', $args = array(), $order = 'id DESC', $per = 30 ) {
	global $wpdb;
	$paged = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
	$sqlw  = $args ? $wpdb->prepare( $where, $args ) : $where;
	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table WHERE $sqlw" );
	$rows  = $wpdb->get_results( "SELECT * FROM $table WHERE $sqlw ORDER BY $order LIMIT " . ( ( $paged - 1 ) * $per ) . ", $per" );
	return array( $rows, $total, $paged, (int) ceil( $total / $per ) );
}

function llp_pager( $pages, $paged ) {
	if ( $pages < 2 ) return;
	echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( array( 'base' => add_query_arg( 'paged', '%#%' ), 'format' => '', 'current' => $paged, 'total' => $pages ) ) . '</div></div>';
}

function llp_notice() {
	if ( isset( $_GET['llp_done'] ) ) echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['llp_done'] ) ) ) . '</p></div>';
}

function llp_header( $title, $csv = '' ) {
	echo '<div class="wrap llp-admin"><h1 class="wp-heading-inline">' . esc_html( $title ) . '</h1>';
	if ( $csv ) echo ' <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=llp_csv&t=' . $csv ), 'llp_csv' ) ) . '">' . esc_html__( 'Export CSV', 'luma-lore-personalization' ) . '</a>';
	echo '<hr class="wp-header-end">';
	llp_notice();
}

/* ------------------------------------------------------------------ Overview */

function llp_page_overview() {
	global $wpdb;
	$t     = function ( $n ) { return llp_table( $n ); };
	$today = llp_today()->format( 'Y-m-d' );
	$cards = array(
		array( __( 'Upcoming chats', 'luma-lore-personalization' ), $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t('consultations')} WHERE status IN ('pending','confirmed') AND slot_date >= %s", $today ) ), 'llp-concierge' ),
		array( __( 'Proofs to prepare', 'luma-lore-personalization' ), $wpdb->get_var( "SELECT COUNT(*) FROM {$t('proofs')} WHERE status IN ('queued','changes')" ), 'llp-proofs' ),
		array( __( 'Awaiting customers', 'luma-lore-personalization' ), $wpdb->get_var( "SELECT COUNT(*) FROM {$t('proofs')} WHERE status='sent'" ), 'llp-proofs' ),
		array( __( 'Unread messages', 'luma-lore-personalization' ), $wpdb->get_var( "SELECT COUNT(*) FROM {$t('messages')} WHERE status='new'" ), 'llp-messages' ),
		array( __( 'Subscribers', 'luma-lore-personalization' ), $wpdb->get_var( "SELECT COUNT(*) FROM {$t('subscribers')} WHERE status='subscribed'" ), 'llp-subscribers' ),
		array( __( 'Active reminders', 'luma-lore-personalization' ), $wpdb->get_var( "SELECT COUNT(*) FROM {$t('reminders')} WHERE status='active'" ), 'llp-reminders' ),
	);
	llp_header( 'Luma & Lore' );
	echo '<div class="llp-cards">';
	foreach ( $cards as $c ) echo '<a class="llp-stat" href="' . esc_url( llp_admin_url( $c[2] ) ) . '"><span>' . esc_html( $c[0] ) . '</span><strong>' . esc_html( number_format_i18n( (int) $c[1] ) ) . '</strong></a>';
	echo '</div>';

	$next = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$t('consultations')} WHERE status IN ('pending','confirmed') AND slot_date >= %s ORDER BY slot_date, slot_time LIMIT 6", $today ) );
	echo '<div class="llp-columns"><div class="llp-panel"><h2>' . esc_html__( 'Next concierge chats', 'luma-lore-personalization' ) . '</h2>';
	if ( $next ) {
		echo '<ul>';
		foreach ( $next as $b ) echo '<li><strong>' . esc_html( llp_format_date( $b->slot_date ) . ' · ' . llp_format_time( $b->slot_time ) ) . '</strong><br>' . esc_html( $b->name . ' — for ' . $b->recipient . ' (' . llp_occasion_label( $b->occasion ) . ')' ) . ' <span class="llp-pill llp-pill--' . esc_attr( $b->status ) . '">' . esc_html( $b->status ) . '</span></li>';
		echo '</ul>';
	} else {
		echo '<p>' . esc_html__( 'Nothing booked yet.', 'luma-lore-personalization' ) . '</p>';
	}
	echo '</div><div class="llp-panel"><h2>' . esc_html__( 'Store health', 'luma-lore-personalization' ) . '</h2><ul>';
	$gateways = array();
	foreach ( WC()->payment_gateways()->payment_gateways() as $g ) if ( 'yes' === $g->enabled ) $gateways[] = $g->get_title();
	$zones = count( WC_Shipping_Zones::get_zones() );
	$last  = get_option( 'llp_last_daily' );
	echo '<li>' . ( $gateways ? '✅ ' . esc_html__( 'Payments:', 'luma-lore-personalization' ) . ' ' . esc_html( implode( ', ', $gateways ) ) : '⚠️ ' . esc_html__( 'No payment method enabled', 'luma-lore-personalization' ) ) . '</li>';
	echo '<li>' . ( $zones ? '✅ ' : '⚠️ ' ) . esc_html( sprintf( _n( '%d shipping zone', '%d shipping zones', $zones, 'luma-lore-personalization' ), $zones ) ) . '</li>';
	echo '<li>' . ( get_option( 'woocommerce_terms_page_id' ) ? '✅ ' . esc_html__( 'Terms page set', 'luma-lore-personalization' ) : '⚠️ ' . esc_html__( 'No terms page', 'luma-lore-personalization' ) ) . '</li>';
	echo '<li>🕗 ' . esc_html__( 'Daily job:', 'luma-lore-personalization' ) . ' ' . ( $last ? esc_html( sprintf( '%s (%d reminders sent)', $last['time'], $last['reminders'] ) ) : esc_html__( 'not run yet', 'luma-lore-personalization' ) ) . '</li>';
	echo '</ul><p>' . llp_action_button( 'store', 0, 'setup', __( 'Re-run store setup', 'luma-lore-personalization' ), '' ) . ' ' . llp_action_button( 'store', 0, 'daily', __( 'Run daily job now', 'luma-lore-personalization' ), '' ) . '</p></div></div></div>';
}

/* ------------------------------------------------------------------ Concierge */

function llp_concierge_statuses() {
	return array( 'pending' => __( 'Pending', 'luma-lore-personalization' ), 'confirmed' => __( 'Confirmed', 'luma-lore-personalization' ), 'done' => __( 'Done', 'luma-lore-personalization' ), 'cancelled' => __( 'Cancelled', 'luma-lore-personalization' ), 'no-show' => __( 'No-show', 'luma-lore-personalization' ) );
}

function llp_page_concierge() {
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	$where  = $status ? 'status=%s' : '1=1';
	list( $rows, $total, $paged, $pages ) = llp_paged_rows( llp_table( 'consultations' ), $where, $status ? array( $status ) : array(), 'slot_date DESC, slot_time DESC' );
	llp_header( __( 'Concierge chats', 'luma-lore-personalization' ), 'consultations' );
	llp_status_filter( 'llp-concierge', llp_concierge_statuses(), $status );
	echo '<table class="widefat striped llp-list"><thead><tr><th>When</th><th>Customer</th><th>Gift</th><th>Notes</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No bookings yet.', 'luma-lore-personalization' ) . '</td></tr>';
	foreach ( $rows as $b ) {
		echo '<tr><td><strong>' . esc_html( llp_format_date( $b->slot_date ) ) . '</strong><br>' . esc_html( llp_format_time( $b->slot_time ) . ' · ' . $b->contact_method ) . '</td>';
		echo '<td>' . esc_html( $b->name ) . '<br><a href="mailto:' . esc_attr( $b->email ) . '">' . esc_html( $b->email ) . '</a>' . ( $b->phone ? '<br>' . esc_html( $b->phone ) : '' ) . '</td>';
		echo '<td>' . esc_html( $b->recipient ) . '<br><small>' . esc_html( llp_occasion_label( $b->occasion ) . ' · ' . $b->budget ) . '</small></td>';
		echo '<td class="llp-notes">' . nl2br( esc_html( $b->notes ) ) . '</td>';
		echo '<td><span class="llp-pill llp-pill--' . esc_attr( $b->status ) . '">' . esc_html( $b->status ) . '</span></td><td>';
		if ( 'pending' === $b->status ) echo llp_action_button( 'consultations', $b->id, 'confirm', __( 'Confirm & email', 'luma-lore-personalization' ), 'button-small button-primary' );
		if ( in_array( $b->status, array( 'pending', 'confirmed' ), true ) ) {
			echo llp_action_button( 'consultations', $b->id, 'done', __( 'Mark done', 'luma-lore-personalization' ) );
			echo llp_action_button( 'consultations', $b->id, 'no-show', __( 'No-show', 'luma-lore-personalization' ) );
			echo llp_action_button( 'consultations', $b->id, 'cancel', __( 'Cancel', 'luma-lore-personalization' ), 'button-small', __( 'Cancel this booking and email the customer?', 'luma-lore-personalization' ) );
		}
		echo llp_action_button( 'consultations', $b->id, 'delete', __( 'Delete', 'luma-lore-personalization' ), 'button-small button-link-delete', __( 'Delete permanently?', 'luma-lore-personalization' ) );
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	llp_pager( $pages, $paged );
	echo '</div>';
}

/* ------------------------------------------------------------------ Proofs */

function llp_page_proofs() {
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	$order  = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0;
	$where  = array( '1=1' );
	$args   = array();
	if ( $status ) { $where[] = 'status=%s'; $args[] = $status; }
	if ( $order ) { $where[] = 'order_id=%d'; $args[] = $order; }
	list( $rows, $total, $paged, $pages ) = llp_paged_rows( llp_table( 'proofs' ), implode( ' AND ', $where ), $args, "FIELD(status,'changes','queued','sent','approved','made'), id DESC" );
	llp_header( __( 'Proofs', 'luma-lore-personalization' ) );
	echo '<p class="description">' . esc_html__( 'Each personalized order line gets a proof. Send it, the customer approves or asks for changes, then mark it made.', 'luma-lore-personalization' ) . '</p>';
	llp_status_filter( 'llp-proofs', llp_proof_statuses(), $status );
	echo '<table class="widefat striped llp-list"><thead><tr><th>Order</th><th>Keepsake</th><th>Personalization</th><th>Customer note</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No proofs yet — they are created when a personalized order is placed.', 'luma-lore-personalization' ) . '</td></tr>';
	foreach ( $rows as $p ) {
		$o = wc_get_order( $p->order_id );
		echo '<tr><td><a href="' . esc_url( $o ? $o->get_edit_order_url() : '#' ) . '">#' . esc_html( $o ? $o->get_order_number() : $p->order_id ) . '</a><br><small>' . esc_html( $o ? $o->get_formatted_billing_full_name() : '' ) . '</small></td>';
		echo '<td>' . esc_html( $p->product_name ) . '</td><td><strong>' . esc_html( $p->text ) . '</strong>' . ( $p->studio_note ? '<br><small>Studio: ' . esc_html( $p->studio_note ) . '</small>' : '' ) . '</td>';
		echo '<td class="llp-notes">' . nl2br( esc_html( $p->customer_note ) ) . '</td>';
		echo '<td><span class="llp-pill llp-pill--' . esc_attr( $p->status ) . '">' . esc_html( llp_proof_label( $p->status ) ) . '</span><br><small>' . esc_html( $p->updated_at ) . '</small></td><td>';
		if ( in_array( $p->status, array( 'queued', 'changes', 'sent' ), true ) ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="llp-proof-send"><input type="hidden" name="action" value="llp_admin"><input type="hidden" name="t" value="proofs"><input type="hidden" name="do" value="send"><input type="hidden" name="id" value="' . esc_attr( $p->id ) . '">' . wp_nonce_field( 'llp_admin', '_wpnonce', true, false );
			echo '<input type="text" name="text" value="' . esc_attr( $p->text ) . '" aria-label="Proof text"><input type="text" name="studio_note" placeholder="' . esc_attr__( 'Note to customer (optional)', 'luma-lore-personalization' ) . '"><button class="button button-small button-primary">' . esc_html( 'sent' === $p->status ? __( 'Re-send proof', 'luma-lore-personalization' ) : __( 'Send proof', 'luma-lore-personalization' ) ) . '</button></form>';
		}
		if ( 'sent' === $p->status ) echo llp_action_button( 'proofs', $p->id, 'approved', __( 'Approved by phone', 'luma-lore-personalization' ) );
		if ( 'approved' === $p->status ) echo llp_action_button( 'proofs', $p->id, 'made', __( 'Mark made', 'luma-lore-personalization' ), 'button-small button-primary' );
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	llp_pager( $pages, $paged );
	echo '</div>';
}

/* ------------------------------------------------------------------ Reminders / Subscribers / Messages */

function llp_page_reminders() {
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	list( $rows, $total, $paged, $pages ) = llp_paged_rows( llp_table( 'reminders' ), $status ? 'status=%s' : '1=1', $status ? array( $status ) : array(), 'occ_month, occ_day' );
	llp_header( __( 'Gift reminders', 'luma-lore-personalization' ), 'reminders' );
	llp_status_filter( 'llp-reminders', array( 'active' => 'Active', 'stopped' => 'Stopped' ), $status );
	echo '<table class="widefat striped llp-list"><thead><tr><th>Date</th><th>For</th><th>Customer</th><th>Nudge</th><th>Last sent</th><th>Status</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="7">' . esc_html__( 'No reminders yet.', 'luma-lore-personalization' ) . '</td></tr>';
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( date_i18n( 'F j', mktime( 0, 0, 0, $r->occ_month, $r->occ_day, 2024 ) ) ) . '</td><td>' . esc_html( $r->recipient . ' · ' . llp_occasion_label( $r->occasion ) ) . '</td><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( $r->days_before ) . ' days</td><td>' . esc_html( $r->last_sent ?: '—' ) . '</td><td><span class="llp-pill llp-pill--' . esc_attr( $r->status ) . '">' . esc_html( $r->status ) . '</span></td><td>';
		echo 'active' === $r->status ? llp_action_button( 'reminders', $r->id, 'stop', __( 'Stop', 'luma-lore-personalization' ) ) : llp_action_button( 'reminders', $r->id, 'activate', __( 'Re-activate', 'luma-lore-personalization' ) );
		echo llp_action_button( 'reminders', $r->id, 'delete', __( 'Delete', 'luma-lore-personalization' ), 'button-small button-link-delete', __( 'Delete permanently?', 'luma-lore-personalization' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
	llp_pager( $pages, $paged );
	echo '</div>';
}

function llp_page_subscribers() {
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	list( $rows, $total, $paged, $pages ) = llp_paged_rows( llp_table( 'subscribers' ), $status ? 'status=%s' : '1=1', $status ? array( $status ) : array() );
	llp_header( __( 'Subscribers', 'luma-lore-personalization' ), 'subscribers' );
	llp_status_filter( 'llp-subscribers', array( 'subscribed' => 'Subscribed', 'unsubscribed' => 'Unsubscribed' ), $status );
	echo '<table class="widefat striped llp-list"><thead><tr><th>Email</th><th>Source</th><th>Joined</th><th>Coupon</th><th>Status</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No subscribers yet.', 'luma-lore-personalization' ) . '</td></tr>';
	foreach ( $rows as $s ) {
		echo '<tr><td>' . esc_html( $s->email ) . '</td><td>' . esc_html( $s->source ) . '</td><td>' . esc_html( $s->created_at ) . '</td><td><code>' . esc_html( $s->coupon ) . '</code></td><td><span class="llp-pill llp-pill--' . esc_attr( $s->status ) . '">' . esc_html( $s->status ) . '</span></td><td>';
		if ( 'subscribed' === $s->status ) echo llp_action_button( 'subscribers', $s->id, 'unsubscribe', __( 'Unsubscribe', 'luma-lore-personalization' ) );
		echo llp_action_button( 'subscribers', $s->id, 'delete', __( 'Delete', 'luma-lore-personalization' ), 'button-small button-link-delete', __( 'Delete permanently?', 'luma-lore-personalization' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
	llp_pager( $pages, $paged );
	echo '</div>';
}

function llp_page_messages() {
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	list( $rows, $total, $paged, $pages ) = llp_paged_rows( llp_table( 'messages' ), $status ? 'status=%s' : '1=1', $status ? array( $status ) : array() );
	$topics = llp_contact_topics();
	llp_header( __( 'Messages', 'luma-lore-personalization' ), 'messages' );
	llp_status_filter( 'llp-messages', array( 'new' => 'New', 'read' => 'Read', 'replied' => 'Replied' ), $status );
	echo '<table class="widefat striped llp-list"><thead><tr><th>From</th><th>Topic</th><th>Message</th><th>Received</th><th>Status</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No messages yet.', 'luma-lore-personalization' ) . '</td></tr>';
	foreach ( $rows as $m ) {
		$reply = 'mailto:' . rawurlencode( $m->email ) . '?subject=' . rawurlencode( 'Re: your message to Luma & Lore' );
		echo '<tr class="' . ( 'new' === $m->status ? 'llp-unread' : '' ) . '"><td>' . esc_html( $m->name ) . '<br><a href="mailto:' . esc_attr( $m->email ) . '">' . esc_html( $m->email ) . '</a></td><td>' . esc_html( isset( $topics[ $m->topic ] ) ? $topics[ $m->topic ] : $m->topic ) . ( $m->order_ref ? '<br><small>Order ' . esc_html( $m->order_ref ) . '</small>' : '' ) . '</td><td class="llp-notes">' . nl2br( esc_html( $m->message ) ) . '</td><td>' . esc_html( $m->created_at ) . '</td><td><span class="llp-pill llp-pill--' . esc_attr( $m->status ) . '">' . esc_html( $m->status ) . '</span></td><td>';
		echo '<a class="button button-small" href="' . esc_url( $reply ) . '">' . esc_html__( 'Reply', 'luma-lore-personalization' ) . '</a> ';
		if ( 'new' === $m->status ) echo llp_action_button( 'messages', $m->id, 'read', __( 'Mark read', 'luma-lore-personalization' ) );
		if ( 'replied' !== $m->status ) echo llp_action_button( 'messages', $m->id, 'replied', __( 'Mark replied', 'luma-lore-personalization' ) );
		echo llp_action_button( 'messages', $m->id, 'delete', __( 'Delete', 'luma-lore-personalization' ), 'button-small button-link-delete', __( 'Delete permanently?', 'luma-lore-personalization' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
	llp_pager( $pages, $paged );
	echo '</div>';
}

/* ------------------------------------------------------------------ Settings */

function llp_page_settings() {
	$s    = llp_settings();
	$days = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun' );
	llp_header( __( 'Luma & Lore settings', 'luma-lore-personalization' ) );
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="llp_save_settings">' . wp_nonce_field( 'llp_settings', '_wpnonce', true, false ) . '<table class="form-table">';
	echo '<tr><th><label for="notify_email">Notification email</label></th><td><input class="regular-text" type="email" id="notify_email" name="notify_email" value="' . esc_attr( $s['notify_email'] ) . '"><p class="description">New bookings, messages and proof replies go here.</p></td></tr>';
	echo '<tr><th>Concierge days</th><td>';
	foreach ( $days as $n => $l ) echo '<label style="margin-right:12px"><input type="checkbox" name="concierge_days[]" value="' . esc_attr( $n ) . '" ' . checked( in_array( $n, array_map( 'intval', $s['concierge_days'] ), true ), true, false ) . '> ' . esc_html( $l ) . '</label>';
	echo '</td></tr>';
	echo '<tr><th><label for="concierge_times">Concierge times</label></th><td><input class="large-text" id="concierge_times" name="concierge_times" value="' . esc_attr( implode( ', ', $s['concierge_times'] ) ) . '"><p class="description">24-hour times, comma separated. Each slot is one 15-minute chat.</p></td></tr>';
	echo '<tr><th><label for="concierge_lead">Earliest booking</label></th><td><input type="number" min="0" max="14" id="concierge_lead" name="concierge_lead" value="' . esc_attr( $s['concierge_lead'] ) . '"> days from today</td></tr>';
	echo '<tr><th><label for="concierge_window">Booking window</label></th><td><input type="number" min="7" max="120" id="concierge_window" name="concierge_window" value="' . esc_attr( $s['concierge_window'] ) . '"> days</td></tr>';
	echo '<tr><th><label for="welcome_coupon">Newsletter welcome coupon</label></th><td><input id="welcome_coupon" name="welcome_coupon" value="' . esc_attr( $s['welcome_coupon'] ) . '"><p class="description">Shown after signup. Create it under Marketing → Coupons (store setup creates HELLO10).</p></td></tr>';
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

add_action( 'admin_post_llp_save_settings', function () {
	if ( ! current_user_can( llp_cap() ) ) wp_die( 'Not allowed' );
	check_admin_referer( 'llp_settings' );
	$times = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_POST['concierge_times'] ?? '' ) ) ) ) );
	$s     = array(
		'notify_email'     => sanitize_email( wp_unslash( $_POST['notify_email'] ?? '' ) ),
		'concierge_days'   => array_values( array_intersect( array_map( 'intval', (array) ( $_POST['concierge_days'] ?? array() ) ), range( 1, 7 ) ) ),
		'concierge_times'  => array_values( array_filter( $times, function ( $t ) { return preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $t ); } ) ),
		'concierge_lead'   => min( 14, absint( $_POST['concierge_lead'] ?? 1 ) ),
		'concierge_window' => max( 7, min( 120, absint( $_POST['concierge_window'] ?? 30 ) ) ),
		'welcome_coupon'   => strtoupper( sanitize_text_field( wp_unslash( $_POST['welcome_coupon'] ?? 'HELLO10' ) ) ),
	);
	update_option( 'llp_settings', array_merge( llp_settings(), $s ) );
	wp_safe_redirect( llp_admin_url( 'llp-settings', array( 'llp_done' => 'Settings saved.' ) ) );
	exit;
} );

/* ------------------------------------------------------------------ Row actions */

add_action( 'admin_post_llp_admin', function () {
	global $wpdb;
	if ( ! current_user_can( llp_cap() ) ) wp_die( 'Not allowed' );
	check_admin_referer( 'llp_admin' );
	$t   = sanitize_key( $_POST['t'] ?? '' );
	$id  = absint( $_POST['id'] ?? 0 );
	$do  = sanitize_key( $_POST['do'] ?? '' );
	$msg = __( 'Updated.', 'luma-lore-personalization' );
	$map = array( 'consultations' => 'llp-concierge', 'proofs' => 'llp-proofs', 'reminders' => 'llp-reminders', 'subscribers' => 'llp-subscribers', 'messages' => 'llp-messages', 'store' => 'llp' );
	if ( ! isset( $map[ $t ] ) ) wp_die( 'Unknown table' );

	if ( 'store' === $t ) {
		if ( 'setup' === $do ) { llp_setup_store(); $msg = __( 'Store setup re-run.', 'luma-lore-personalization' ); }
		if ( 'daily' === $do ) { $n = llp_run_daily(); $msg = sprintf( __( 'Daily job ran: %d reminder(s) sent.', 'luma-lore-personalization' ), $n ); }
	} elseif ( 'delete' === $do ) {
		$wpdb->delete( llp_table( $t ), array( 'id' => $id ) );
		$msg = __( 'Deleted.', 'luma-lore-personalization' );
	} elseif ( 'consultations' === $t ) {
		$b   = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . llp_table( 'consultations' ) . ' WHERE id=%d', $id ) );
		$new = array( 'confirm' => 'confirmed', 'done' => 'done', 'cancel' => 'cancelled', 'no-show' => 'no-show' );
		if ( $b && isset( $new[ $do ] ) ) {
			$wpdb->update( llp_table( 'consultations' ), array( 'status' => $new[ $do ] ), array( 'id' => $id ) );
			$when = llp_format_date( $b->slot_date ) . ' at ' . llp_format_time( $b->slot_time );
			if ( 'confirm' === $do ) llp_mail( $b->email, __( 'Confirmed: your Gift Concierge chat', 'luma-lore-personalization' ), array( "Hi {$b->name},", '', "Your chat on $when is confirmed. " . ( 'phone' === $b->contact_method ? 'We will call you then.' : 'Your video link will arrive that morning.' ) ) );
			if ( 'cancel' === $do ) llp_mail( $b->email, __( 'Your Gift Concierge chat was cancelled', 'luma-lore-personalization' ), array( "Hi {$b->name},", '', "We had to cancel your chat on $when — sorry! Book a new time any time: " . llp_page_url( 'gift-concierge', '/gift-concierge/' ) ) );
		}
	} elseif ( 'proofs' === $t ) {
		if ( 'send' === $do ) {
			llp_proof_send( $id, sanitize_text_field( wp_unslash( $_POST['studio_note'] ?? '' ) ), sanitize_text_field( wp_unslash( $_POST['text'] ?? '' ) ) );
			$msg = __( 'Proof sent to the customer.', 'luma-lore-personalization' );
		} elseif ( in_array( $do, array( 'approved', 'made', 'queued' ), true ) ) {
			llp_proof_set_status( $id, $do );
		}
	} elseif ( 'reminders' === $t && in_array( $do, array( 'stop', 'activate' ), true ) ) {
		$wpdb->update( llp_table( 'reminders' ), array( 'status' => 'stop' === $do ? 'stopped' : 'active' ), array( 'id' => $id ) );
	} elseif ( 'subscribers' === $t && 'unsubscribe' === $do ) {
		$wpdb->update( llp_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => llp_now() ), array( 'id' => $id ) );
	} elseif ( 'messages' === $t && in_array( $do, array( 'read', 'replied' ), true ) ) {
		$wpdb->update( llp_table( 'messages' ), array( 'status' => $do ), array( 'id' => $id ) );
	}
	$back = wp_get_raw_referer();
	$back = $back ? wp_validate_redirect( $back, llp_admin_url( $map[ $t ] ) ) : llp_admin_url( $map[ $t ] );
	wp_safe_redirect( add_query_arg( 'llp_done', rawurlencode( $msg ), remove_query_arg( 'llp_done', $back ) ) );
	exit;
} );

/* ------------------------------------------------------------------ CSV export */

add_action( 'admin_post_llp_csv', function () {
	global $wpdb;
	if ( ! current_user_can( llp_cap() ) ) wp_die( 'Not allowed' );
	check_admin_referer( 'llp_csv' );
	$t = sanitize_key( $_GET['t'] ?? '' );
	if ( ! in_array( $t, array( 'consultations', 'reminders', 'subscribers', 'messages' ), true ) ) wp_die( 'Unknown table' );
	$rows = $wpdb->get_results( 'SELECT * FROM ' . llp_table( $t ) . ' ORDER BY id', ARRAY_A );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=luma-' . $t . '-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	if ( $rows ) {
		$skip = array( 'token', 'ip_hash' );
		fputcsv( $out, array_values( array_diff( array_keys( $rows[0] ), $skip ) ) );
		foreach ( $rows as $r ) {
			foreach ( $skip as $k ) unset( $r[ $k ] );
			// Neutralise spreadsheet formula injection.
			fputcsv( $out, array_map( function ( $v ) { return is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v; }, $r ) );
		}
	}
	fclose( $out );
	exit;
} );

/* ------------------------------------------------------------------ Dashboard widget */

add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( llp_cap() ) || get_option( 'llp_db_version' ) !== LLP_DB_VERSION ) return;
	wp_add_dashboard_widget( 'llp_dashboard', 'Luma & Lore — today', function () {
		global $wpdb;
		$today = llp_today()->format( 'Y-m-d' );
		$chats = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM " . llp_table( 'consultations' ) . " WHERE slot_date=%s AND status IN ('pending','confirmed') ORDER BY slot_time", $today ) );
		echo '<p><strong>' . esc_html( sprintf( _n( '%d concierge chat today', '%d concierge chats today', count( $chats ), 'luma-lore-personalization' ), count( $chats ) ) ) . '</strong></p>';
		if ( $chats ) { echo '<ul>'; foreach ( $chats as $c ) echo '<li>' . esc_html( llp_format_time( $c->slot_time ) . ' — ' . $c->name . ' (for ' . $c->recipient . ')' ) . '</li>'; echo '</ul>'; }
		echo '<p>' . esc_html( sprintf( __( '%d item(s) need attention.', 'luma-lore-personalization' ), llp_attention_count() ) ) . ' <a href="' . esc_url( llp_admin_url( 'llp' ) ) . '">' . esc_html__( 'Open Luma & Lore →', 'luma-lore-personalization' ) . '</a></p>';
	} );
} );
