<?php
/**
 * wp-admin: Moss & Mutt menu (Overview, Bookings, Messages, Subscribers, Impact, Settings), CSV export, dashboard widget.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function mmc_cap() {
	return 'manage_woocommerce';
}

function mmc_count( $table, $where = '1=1' ) {
	global $wpdb;
	return (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . mmc_table( $table ) . ' WHERE ' . $where ); // phpcs:ignore -- internal constants only.
}

add_action( 'admin_menu', function () {
	$new    = mmc_count( 'messages', "status = 'new'" );
	$bubble = $new ? ' <span class="awaiting-mod">' . $new . '</span>' : '';
	add_menu_page( 'Moss & Mutt', 'Moss & Mutt' . $bubble, mmc_cap(), 'mmc', 'mmc_page_overview', 'dashicons-pets', 56 );
	add_submenu_page( 'mmc', __( 'Overview', 'moss-mutt-core' ), __( 'Overview', 'moss-mutt-core' ), mmc_cap(), 'mmc', 'mmc_page_overview' );
	add_submenu_page( 'mmc', __( 'Swap sessions', 'moss-mutt-core' ), __( 'Swap sessions', 'moss-mutt-core' ), mmc_cap(), 'mmc-bookings', 'mmc_page_bookings' );
	add_submenu_page( 'mmc', __( 'Messages', 'moss-mutt-core' ), __( 'Messages', 'moss-mutt-core' ) . $bubble, mmc_cap(), 'mmc-messages', 'mmc_page_messages' );
	add_submenu_page( 'mmc', __( 'Subscribers', 'moss-mutt-core' ), __( 'Subscribers', 'moss-mutt-core' ), mmc_cap(), 'mmc-subscribers', 'mmc_page_subscribers' );
	add_submenu_page( 'mmc', __( 'Rescue impact', 'moss-mutt-core' ), __( 'Rescue impact', 'moss-mutt-core' ), mmc_cap(), 'mmc-impact', 'mmc_page_impact' );
	add_submenu_page( 'mmc', __( 'Settings', 'moss-mutt-core' ), __( 'Settings', 'moss-mutt-core' ), mmc_cap(), 'mmc-settings', 'mmc_page_settings' );
} );

add_action( 'admin_head', function () {
	$s = get_current_screen();
	if ( ! $s || false === strpos( $s->id, 'mmc' ) ) return;
	echo '<style>.mmc-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;margin:16px 0}.mmc-cards div{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px}.mmc-cards strong{display:block;font-size:26px;line-height:1.2}.mmc-badge{display:inline-block;padding:2px 8px;border-radius:99px;background:#f0f0f1;font-size:12px}.mmc-badge--new,.mmc-badge--confirmed,.mmc-badge--pledged{background:#dcead8;color:#173a33}.mmc-badge--cancelled,.mmc-badge--void,.mmc-badge--unsubscribed{background:#fbeaea;color:#8a2424}.mmc-badge--donated,.mmc-badge--completed{background:#173a33;color:#fff}.mmc-inline{display:inline}.mmc-msg{white-space:pre-wrap;max-width:520px}</style>';
} );

function mmc_admin_url( $page, $args = array() ) {
	return add_query_arg( $args, admin_url( 'admin.php?page=' . $page ) );
}

function mmc_action_button( $do, $id, $label, $class = 'button button-small', $confirm = '' ) {
	return '<form class="mmc-inline" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '' ) . '>'
		. '<input type="hidden" name="action" value="mmc_admin"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="id" value="' . esc_attr( $id ) . '">'
		. wp_nonce_field( 'mmc_admin_' . $do, '_wpnonce', true, false ) . '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form> ';
}

function mmc_badge( $status ) {
	return '<span class="mmc-badge mmc-badge--' . esc_attr( $status ) . '">' . esc_html( ucfirst( str_replace( '-', ' ', $status ) ) ) . '</span>';
}

function mmc_admin_notice() {
	if ( ! empty( $_GET['mmc_done'] ) ) echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sanitize_text_field( wp_unslash( $_GET['mmc_done'] ) ) ) . '</p></div>';
}

function mmc_local_time( $gmt ) {
	return $gmt ? get_date_from_gmt( $gmt, 'M j, Y g:i a' ) : '—';
}

/* ---------- Overview ---------- */

function mmc_page_overview() {
	global $wpdb;
	$impact = mmc_impact_totals();
	$today  = wp_date( 'Y-m-d' );
	$t      = mmc_table( 'bookings' );
	$next   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE status = 'confirmed' AND session_date >= %s ORDER BY session_date, session_time LIMIT 6", $today ) );
	echo '<div class="wrap"><h1>Moss &amp; Mutt</h1>';
	echo '<div class="mmc-cards">';
	echo '<div><strong>' . esc_html( mmc_count( 'bookings', "status = 'confirmed' AND session_date >= '" . esc_sql( $today ) . "'" ) ) . '</strong>' . esc_html__( 'Upcoming swap sessions', 'moss-mutt-core' ) . '</div>';
	echo '<div><strong>' . esc_html( mmc_count( 'messages', "status = 'new'" ) ) . '</strong>' . esc_html__( 'Unread messages', 'moss-mutt-core' ) . '</div>';
	echo '<div><strong>' . esc_html( mmc_count( 'subscribers', "status = 'subscribed'" ) ) . '</strong>' . esc_html__( 'Newsletter subscribers', 'moss-mutt-core' ) . '</div>';
	echo '<div><strong>' . wp_kses_post( mmc_money( $impact['total'] ) ) . '</strong>' . esc_html__( 'Pledged to rescues', 'moss-mutt-core' ) . '</div>';
	echo '<div><strong>' . wp_kses_post( mmc_money( max( 0, $impact['total'] - $impact['offset'] - $impact['donated'] ) ) ) . '</strong>' . esc_html__( 'Still to pay out', 'moss-mutt-core' ) . '</div>';
	echo '<div><strong>' . esc_html( mmc_count( 'pets' ) ) . '</strong>' . esc_html__( 'Pets in customer packs', 'moss-mutt-core' ) . '</div>';
	echo '</div><h2>' . esc_html__( 'Next sessions', 'moss-mutt-core' ) . '</h2>';
	if ( ! $next ) echo '<p>' . esc_html__( 'Nothing booked yet.', 'moss-mutt-core' ) . '</p>';
	else {
		echo '<table class="widefat striped"><tbody>';
		foreach ( $next as $b ) echo '<tr><td><strong>' . esc_html( mmc_format_slot( $b->session_date, $b->session_time ) ) . '</strong></td><td>' . esc_html( $b->name ) . ( $b->pet_name ? ' &amp; ' . esc_html( $b->pet_name ) : '' ) . '</td><td>' . esc_html( mmc_booking_formats()[ $b->format ] ?? $b->format ) . '</td><td>' . esc_html( $b->ref ) . '</td></tr>';
		echo '</tbody></table>';
	}
	echo '<p style="margin-top:20px"><a class="button" href="' . esc_url( mmc_admin_url( 'mmc-bookings' ) ) . '">' . esc_html__( 'All sessions', 'moss-mutt-core' ) . '</a> <a class="button" href="' . esc_url( mmc_admin_url( 'mmc-settings' ) ) . '">' . esc_html__( 'Settings & store setup', 'moss-mutt-core' ) . '</a></p></div>';
}

/* ---------- Bookings ---------- */

function mmc_page_bookings() {
	global $wpdb;
	$status   = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : 'upcoming';
	$t        = mmc_table( 'bookings' );
	$today    = wp_date( 'Y-m-d' );
	$statuses = mmc_booking_statuses();
	if ( 'upcoming' === $status ) $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE status = 'confirmed' AND session_date >= %s ORDER BY session_date, session_time LIMIT 200", $today ) );
	elseif ( isset( $statuses[ $status ] ) ) $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE status = %s ORDER BY session_date DESC, session_time DESC LIMIT 200", $status ) );
	else $rows = $wpdb->get_results( "SELECT * FROM $t ORDER BY session_date DESC, session_time DESC LIMIT 200" );
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Eco Swap Sessions', 'moss-mutt-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=bookings' ), 'mmc_export' ) ) . '">' . esc_html__( 'Export CSV', 'moss-mutt-core' ) . '</a>';
	mmc_admin_notice();
	echo '<ul class="subsubsub">';
	$links = array( 'upcoming' => __( 'Upcoming', 'moss-mutt-core' ) ) + $statuses + array( 'all' => __( 'All', 'moss-mutt-core' ) );
	$i     = 0;
	foreach ( $links as $k => $l ) echo ( $i++ ? ' | ' : '' ) . '<li><a href="' . esc_url( mmc_admin_url( 'mmc-bookings', array( 'status' => $k ) ) ) . '"' . ( $k === $status ? ' class="current"' : '' ) . '>' . esc_html( $l ) . '</a></li>';
	echo '</ul><table class="widefat striped"><thead><tr><th>' . esc_html__( 'When', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Customer', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Pet / focus', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Format', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Status', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Actions', 'moss-mutt-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No sessions here.', 'moss-mutt-core' ) . '</td></tr>';
	foreach ( (array) $rows as $b ) {
		echo '<tr><td><strong>' . esc_html( mmc_format_slot( $b->session_date, $b->session_time ) ) . '</strong><br><code>' . esc_html( $b->ref ) . '</code></td>';
		echo '<td>' . esc_html( $b->name ) . '<br><a href="mailto:' . esc_attr( $b->email ) . '">' . esc_html( $b->email ) . '</a>' . ( $b->phone ? '<br>' . esc_html( $b->phone ) : '' ) . '</td>';
		echo '<td>' . esc_html( trim( $b->pet_name . ' (' . $b->pet_type . ')' ) ) . '<br><small>' . esc_html( mmc_booking_focuses()[ $b->focus ] ?? $b->focus ) . '</small>' . ( $b->notes ? '<div class="mmc-msg"><small>' . esc_html( $b->notes ) . '</small></div>' : '' ) . '</td>';
		echo '<td>' . esc_html( mmc_booking_formats()[ $b->format ] ?? $b->format ) . '</td><td>' . mmc_badge( $b->status ) . '</td><td>'; // phpcs:ignore
		foreach ( $statuses as $k => $l ) if ( $k !== $b->status ) echo mmc_action_button( 'booking_' . $k, $b->id, $l ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}

/* ---------- Messages ---------- */

function mmc_page_messages() {
	global $wpdb;
	$t      = mmc_table( 'messages' );
	$rows   = $wpdb->get_results( "SELECT * FROM $t ORDER BY status = 'new' DESC, created_at DESC LIMIT 200" );
	$topics = mmc_contact_topics();
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Messages', 'moss-mutt-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=messages' ), 'mmc_export' ) ) . '">' . esc_html__( 'Export CSV', 'moss-mutt-core' ) . '</a>';
	mmc_admin_notice();
	echo '<table class="widefat striped" style="margin-top:12px"><thead><tr><th>' . esc_html__( 'From', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Message', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Received', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Status', 'moss-mutt-core' ) . '</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="5">' . esc_html__( 'Inbox zero. Nice.', 'moss-mutt-core' ) . '</td></tr>';
	foreach ( (array) $rows as $m ) {
		$reply = 'mailto:' . rawurlencode( $m->email ) . '?subject=' . rawurlencode( 'Re: ' . ( $topics[ $m->topic ] ?? 'Your message' ) );
		echo '<tr><td><strong>' . esc_html( $m->name ) . '</strong><br><a href="mailto:' . esc_attr( $m->email ) . '">' . esc_html( $m->email ) . '</a></td>';
		echo '<td><strong>' . esc_html( $topics[ $m->topic ] ?? $m->topic ) . '</strong>' . ( $m->order_number ? ' · ' . esc_html__( 'Order', 'moss-mutt-core' ) . ' #' . esc_html( $m->order_number ) : '' ) . '<div class="mmc-msg">' . esc_html( $m->message ) . '</div></td>';
		echo '<td>' . esc_html( mmc_local_time( $m->created_at ) ) . '</td><td>' . mmc_badge( $m->status ) . '</td><td>'; // phpcs:ignore
		echo '<a class="button button-small button-primary" href="' . esc_url( $reply ) . '">' . esc_html__( 'Reply', 'moss-mutt-core' ) . '</a> ';
		if ( 'new' === $m->status ) echo mmc_action_button( 'message_read', $m->id, __( 'Mark read', 'moss-mutt-core' ) ); // phpcs:ignore
		if ( 'replied' !== $m->status ) echo mmc_action_button( 'message_replied', $m->id, __( 'Mark replied', 'moss-mutt-core' ) ); // phpcs:ignore
		echo mmc_action_button( 'message_delete', $m->id, __( 'Delete', 'moss-mutt-core' ), 'button button-small button-link-delete', __( 'Delete this message?', 'moss-mutt-core' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}

/* ---------- Subscribers ---------- */

function mmc_page_subscribers() {
	global $wpdb;
	$t    = mmc_table( 'subscribers' );
	$rows = $wpdb->get_results( "SELECT * FROM $t ORDER BY created_at DESC LIMIT 500" );
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Newsletter subscribers', 'moss-mutt-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=subscribers' ), 'mmc_export' ) ) . '">' . esc_html__( 'Export CSV', 'moss-mutt-core' ) . '</a>';
	mmc_admin_notice();
	echo '<p>' . esc_html( sprintf( __( '%1$d subscribed · welcome code %2$s', 'moss-mutt-core' ), mmc_count( 'subscribers', "status = 'subscribed'" ), mmc_setting( 'welcome_coupon' ) ) ) . '</p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Email', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Name', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Source', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Joined', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Status', 'moss-mutt-core' ) . '</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="6">' . esc_html__( 'No subscribers yet.', 'moss-mutt-core' ) . '</td></tr>';
	foreach ( (array) $rows as $s ) {
		echo '<tr><td>' . esc_html( $s->email ) . '</td><td>' . esc_html( $s->name ) . '</td><td>' . esc_html( $s->source ) . '</td><td>' . esc_html( mmc_local_time( $s->created_at ) ) . '</td><td>' . mmc_badge( $s->status ) . '</td><td>'; // phpcs:ignore
		if ( 'subscribed' === $s->status ) echo mmc_action_button( 'sub_unsubscribe', $s->id, __( 'Unsubscribe', 'moss-mutt-core' ) ); // phpcs:ignore
		echo mmc_action_button( 'sub_delete', $s->id, __( 'Delete', 'moss-mutt-core' ), 'button button-small button-link-delete', __( 'Delete this subscriber permanently?', 'moss-mutt-core' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}

/* ---------- Impact ---------- */

function mmc_page_impact() {
	global $wpdb;
	$totals   = mmc_impact_totals();
	$partners = mmc_partners();
	$t        = mmc_table( 'impact' );
	$rows     = $wpdb->get_results( "SELECT * FROM $t ORDER BY created_at DESC LIMIT 200" );
	$owed     = (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount),0) FROM $t WHERE status = 'pledged'" );
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Rescue impact ledger', 'moss-mutt-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mmc_export&type=impact' ), 'mmc_export' ) ) . '">' . esc_html__( 'Export CSV', 'moss-mutt-core' ) . '</a>';
	mmc_admin_notice();
	echo '<p>' . esc_html( sprintf( __( 'Paid orders pledge %s of their product subtotal (after discounts) to the partner chosen at checkout. Cancelled or refunded orders are voided automatically.', 'moss-mutt-core' ), mmc_impact_percent_label() ) ) . '</p>';
	echo '<div class="mmc-cards"><div><strong>' . wp_kses_post( mmc_money( $totals['total'] ) ) . '</strong>' . esc_html__( 'Total shown on the site', 'moss-mutt-core' ) . '</div><div><strong>' . wp_kses_post( mmc_money( $owed ) ) . '</strong>' . esc_html__( 'Pledged, not yet paid out', 'moss-mutt-core' ) . '</div><div><strong>' . wp_kses_post( mmc_money( $totals['donated'] ) ) . '</strong>' . esc_html__( 'Paid out to partners', 'moss-mutt-core' ) . '</div>';
	foreach ( $totals['partners'] as $slug => $amt ) echo '<div><strong>' . wp_kses_post( mmc_money( $amt ) ) . '</strong>' . esc_html( $partners[ $slug ] ?? $slug ) . '</div>';
	echo '</div>';
	if ( $owed > 0 ) echo '<p>' . mmc_action_button( 'impact_payout', 0, sprintf( __( 'Record payout of all pledged (%s)', 'moss-mutt-core' ), wp_strip_all_tags( mmc_money( $owed ) ) ), 'button button-primary', __( 'Mark every pledged row as donated today?', 'moss-mutt-core' ) ) . '</p>'; // phpcs:ignore
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Order', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Partner', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Amount', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Status', 'moss-mutt-core' ) . '</th><th>' . esc_html__( 'Recorded', 'moss-mutt-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) echo '<tr><td colspan="5">' . esc_html__( 'No paid orders yet.', 'moss-mutt-core' ) . '</td></tr>';
	foreach ( (array) $rows as $r ) {
		$order = wc_get_order( $r->order_id );
		$link  = $order ? '<a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $order->get_order_number() ) . '</a>' : '#' . esc_html( $r->order_id );
		echo '<tr><td>' . $link . '</td><td>' . esc_html( $partners[ $r->partner ] ?? $r->partner ) . '</td><td>' . wp_kses_post( mmc_money( $r->amount ) ) . '</td><td>' . mmc_badge( $r->status ) . ( $r->donated_at ? ' <small>' . esc_html( mmc_local_time( $r->donated_at ) ) . '</small>' : '' ) . '</td><td>' . esc_html( mmc_local_time( $r->created_at ) ) . '</td></tr>'; // phpcs:ignore
	}
	echo '</tbody></table></div>';
}

/* ---------- Settings ---------- */

function mmc_page_settings() {
	$s        = mmc_settings();
	$partners = '';
	foreach ( $s['partners'] as $k => $v ) $partners .= $k . ' | ' . $v . "\n";
	$days = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun' );
	echo '<div class="wrap"><h1>' . esc_html__( 'Moss & Mutt settings', 'moss-mutt-core' ) . '</h1>';
	mmc_admin_notice();
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="mmc_save_settings"><?php wp_nonce_field( 'mmc_save_settings' ); ?>
		<table class="form-table" role="presentation">
			<tr><th><label for="impact_percent"><?php esc_html_e( 'Rescue giving (% of subtotal)', 'moss-mutt-core' ); ?></label></th><td><input id="impact_percent" name="impact_percent" type="number" step="0.1" min="0" max="20" value="<?php echo esc_attr( $s['impact_percent'] ); ?>" class="small-text"></td></tr>
			<tr><th><label for="partners"><?php esc_html_e( 'Rescue partners', 'moss-mutt-core' ); ?></label></th><td><textarea id="partners" name="partners" rows="5" class="large-text code"><?php echo esc_textarea( trim( $partners ) ); ?></textarea><p class="description"><?php esc_html_e( 'One per line: slug | Name. Keep a "split" line to let customers spread their gift across everyone.', 'moss-mutt-core' ); ?></p></td></tr>
			<tr><th><label for="impact_offset"><?php esc_html_e( 'Giving before this ledger ($)', 'moss-mutt-core' ); ?></label></th><td><input id="impact_offset" name="impact_offset" type="number" step="0.01" min="0" value="<?php echo esc_attr( get_option( 'mmc_impact_offset', 0 ) ); ?>" class="regular-text"><p class="description"><?php esc_html_e( 'Added to the public total so historic donations still count.', 'moss-mutt-core' ); ?></p></td></tr>
			<tr><th><?php esc_html_e( 'Session days', 'moss-mutt-core' ); ?></th><td><?php foreach ( $days as $n => $l ) echo '<label style="margin-right:12px"><input type="checkbox" name="session_days[]" value="' . esc_attr( $n ) . '" ' . checked( in_array( $n, array_map( 'intval', $s['session_days'] ), true ), true, false ) . '> ' . esc_html( $l ) . '</label>'; ?></td></tr>
			<tr><th><label for="slots"><?php esc_html_e( 'Session start times', 'moss-mutt-core' ); ?></label></th><td><input id="slots" name="slots" class="large-text" value="<?php echo esc_attr( implode( ', ', $s['slots'] ) ); ?>"><p class="description"><?php esc_html_e( '24-hour HH:MM, comma separated. One booking per time.', 'moss-mutt-core' ); ?></p></td></tr>
			<tr><th><label for="horizon_days"><?php esc_html_e( 'Book up to (days ahead)', 'moss-mutt-core' ); ?></label></th><td><input id="horizon_days" name="horizon_days" type="number" min="1" max="90" value="<?php echo esc_attr( $s['horizon_days'] ); ?>" class="small-text"></td></tr>
			<tr><th><label for="free_ship_min"><?php esc_html_e( 'Free-shipping threshold shown in cart ($)', 'moss-mutt-core' ); ?></label></th><td><input id="free_ship_min" name="free_ship_min" type="number" min="0" step="1" value="<?php echo esc_attr( $s['free_ship_min'] ); ?>" class="small-text"><p class="description"><?php esc_html_e( 'Keep in sync with the Free shipping method minimum in WooCommerce → Settings → Shipping.', 'moss-mutt-core' ); ?></p></td></tr>
			<tr><th><label for="welcome_coupon"><?php esc_html_e( 'Newsletter welcome coupon', 'moss-mutt-core' ); ?></label></th><td><input id="welcome_coupon" name="welcome_coupon" class="regular-text" value="<?php echo esc_attr( $s['welcome_coupon'] ); ?>"></td></tr>
			<tr><th><label for="notify_email"><?php esc_html_e( 'Notification email', 'moss-mutt-core' ); ?></label></th><td><input id="notify_email" name="notify_email" type="email" class="regular-text" value="<?php echo esc_attr( $s['notify_email'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>"></td></tr>
		</table>
		<?php submit_button(); ?>
	</form>
	<hr><h2><?php esc_html_e( 'Store setup', 'moss-mutt-core' ); ?></h2>
	<p><?php esc_html_e( 'Creates anything missing: categories, starter products, pages, journal posts, menus, shipping, payments and the welcome coupon. Safe to run again — existing content is left alone.', 'moss-mutt-core' ); ?></p>
	<?php
	echo mmc_action_button( 'run_setup', 0, __( 'Run store setup', 'moss-mutt-core' ), 'button button-secondary' ); // phpcs:ignore
	echo '</div>';
}

add_action( 'admin_post_mmc_save_settings', function () {
	if ( ! current_user_can( mmc_cap() ) || ! check_admin_referer( 'mmc_save_settings' ) ) wp_die( 'Forbidden' );
	$partners = array();
	foreach ( preg_split( '/\r?\n/', mmc_post( 'partners', 'textarea' ) ) as $line ) {
		$bits = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $bits ) && $bits[0] && $bits[1] ) $partners[ sanitize_key( $bits[0] ) ] = sanitize_text_field( $bits[1] );
	}
	$slots = array();
	foreach ( explode( ',', mmc_post( 'slots' ) ) as $sl ) {
		$sl = trim( $sl );
		if ( preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $sl ) ) $slots[] = $sl;
	}
	sort( $slots );
	$days = isset( $_POST['session_days'] ) ? array_values( array_intersect( array_map( 'intval', (array) $_POST['session_days'] ), range( 1, 7 ) ) ) : array();
	$d    = mmc_default_settings();
	update_option( 'mmc_settings', array(
		'impact_percent' => max( 0, min( 20, (float) mmc_post( 'impact_percent' ) ) ),
		'partners'       => $partners ?: $d['partners'],
		'session_days'   => $days ?: $d['session_days'],
		'slots'          => $slots ?: $d['slots'],
		'horizon_days'   => max( 1, min( 90, absint( mmc_post( 'horizon_days' ) ) ) ),
		'notify_email'   => mmc_post( 'notify_email', 'email' ),
		'welcome_coupon' => strtoupper( preg_replace( '/[^A-Za-z0-9_-]/', '', mmc_post( 'welcome_coupon' ) ) ) ?: $d['welcome_coupon'],
		'free_ship_min'  => max( 0, (float) mmc_post( 'free_ship_min' ) ),
	) );
	update_option( 'mmc_impact_offset', max( 0, round( (float) mmc_post( 'impact_offset' ), 2 ) ) );
	delete_transient( 'mmc_impact_totals' );
	wp_safe_redirect( mmc_admin_url( 'mmc-settings', array( 'mmc_done' => __( 'Settings saved.', 'moss-mutt-core' ) ) ) );
	exit;
} );

/* ---------- Row actions ---------- */

add_action( 'admin_post_mmc_admin', function () {
	global $wpdb;
	$do = mmc_post( 'do', 'key' );
	if ( ! current_user_can( mmc_cap() ) || ! check_admin_referer( 'mmc_admin_' . $do ) ) wp_die( 'Forbidden' );
	$id   = absint( mmc_post( 'id' ) );
	$page = 'mmc';
	$msg  = __( 'Done.', 'moss-mutt-core' );
	if ( 0 === strpos( $do, 'booking_' ) ) {
		$status = substr( $do, 8 );
		if ( isset( mmc_booking_statuses()[ $status ] ) ) $wpdb->update( mmc_table( 'bookings' ), array( 'status' => $status ), array( 'id' => $id ) );
		$page = 'mmc-bookings';
		$msg  = __( 'Session updated.', 'moss-mutt-core' );
	} elseif ( in_array( $do, array( 'message_read', 'message_replied' ), true ) ) {
		$wpdb->update( mmc_table( 'messages' ), array( 'status' => substr( $do, 8 ) ), array( 'id' => $id ) );
		$page = 'mmc-messages';
	} elseif ( 'message_delete' === $do ) {
		$wpdb->delete( mmc_table( 'messages' ), array( 'id' => $id ) );
		$page = 'mmc-messages';
		$msg  = __( 'Message deleted.', 'moss-mutt-core' );
	} elseif ( 'sub_unsubscribe' === $do ) {
		$wpdb->update( mmc_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'updated_at' => current_time( 'mysql', true ) ), array( 'id' => $id ) );
		$page = 'mmc-subscribers';
	} elseif ( 'sub_delete' === $do ) {
		$wpdb->delete( mmc_table( 'subscribers' ), array( 'id' => $id ) );
		$page = 'mmc-subscribers';
		$msg  = __( 'Subscriber deleted.', 'moss-mutt-core' );
	} elseif ( 'impact_payout' === $do ) {
		$n = $wpdb->query( $wpdb->prepare( 'UPDATE ' . mmc_table( 'impact' ) . " SET status = 'donated', donated_at = %s WHERE status = 'pledged'", current_time( 'mysql', true ) ) );
		delete_transient( 'mmc_impact_totals' );
		$page = 'mmc-impact';
		$msg  = sprintf( __( 'Payout recorded for %d orders.', 'moss-mutt-core' ), $n );
	} elseif ( 'run_setup' === $do ) {
		$log  = mmc_setup_store();
		$page = 'mmc-settings';
		$msg  = __( 'Store setup finished: ', 'moss-mutt-core' ) . implode( '; ', array_slice( $log, 0, 12 ) );
	}
	wp_safe_redirect( mmc_admin_url( $page, array( 'mmc_done' => $msg ) ) );
	exit;
} );

/* ---------- CSV export ---------- */

add_action( 'admin_post_mmc_export', function () {
	global $wpdb;
	if ( ! current_user_can( mmc_cap() ) || ! check_admin_referer( 'mmc_export' ) ) wp_die( 'Forbidden' );
	$type = isset( $_GET['type'] ) ? sanitize_key( $_GET['type'] ) : '';
	$cols = array(
		'bookings'    => 'ref,name,email,phone,pet_name,pet_type,focus,format,session_date,session_time,status,notes,created_at',
		'messages'    => 'name,email,topic,order_number,message,status,created_at',
		'subscribers' => 'email,name,source,status,created_at',
		'impact'      => 'order_id,partner,amount,currency,status,created_at,donated_at',
	);
	if ( ! isset( $cols[ $type ] ) ) wp_die( 'Unknown export' );
	$rows = $wpdb->get_results( 'SELECT ' . $cols[ $type ] . ' FROM ' . mmc_table( $type ) . ' ORDER BY id DESC', ARRAY_A ); // phpcs:ignore -- whitelisted.
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=moss-mutt-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, explode( ',', $cols[ $type ] ) );
	foreach ( $rows as $r ) {
		// Neutralise spreadsheet formulas in user-supplied text.
		fputcsv( $out, array_map( function ( $v ) { return is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v; }, $r ) );
	}
	fclose( $out );
	exit;
} );

/* ---------- Dashboard widget ---------- */

add_action( 'wp_dashboard_setup', function () {
	if ( ! current_user_can( mmc_cap() ) ) return;
	wp_add_dashboard_widget( 'mmc_dashboard', 'Moss & Mutt', function () {
		$impact = mmc_impact_totals();
		$today  = wp_date( 'Y-m-d' );
		echo '<ul>';
		echo '<li><a href="' . esc_url( mmc_admin_url( 'mmc-bookings' ) ) . '">' . esc_html( sprintf( __( '%d upcoming swap sessions', 'moss-mutt-core' ), mmc_count( 'bookings', "status = 'confirmed' AND session_date >= '" . esc_sql( $today ) . "'" ) ) ) . '</a></li>';
		echo '<li><a href="' . esc_url( mmc_admin_url( 'mmc-messages' ) ) . '">' . esc_html( sprintf( __( '%d unread messages', 'moss-mutt-core' ), mmc_count( 'messages', "status = 'new'" ) ) ) . '</a></li>';
		echo '<li><a href="' . esc_url( mmc_admin_url( 'mmc-subscribers' ) ) . '">' . esc_html( sprintf( __( '%d subscribers', 'moss-mutt-core' ), mmc_count( 'subscribers', "status = 'subscribed'" ) ) ) . '</a></li>';
		echo '<li><a href="' . esc_url( mmc_admin_url( 'mmc-impact' ) ) . '">' . wp_kses_post( sprintf( __( '%s pledged to rescues', 'moss-mutt-core' ), mmc_money( $impact['total'] ) ) ) . '</a></li>';
		echo '</ul>';
	} );
} );
