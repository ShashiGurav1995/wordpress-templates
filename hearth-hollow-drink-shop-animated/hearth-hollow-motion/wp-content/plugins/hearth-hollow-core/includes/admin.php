<?php
/**
 * wp-admin screens: Hearth & Hollow → Bookings / Subscriptions / Messages / Subscribers / Settings.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function hh_admin_screens() {
	return array(
		'bookings'      => array( 'title' => __( 'Tasting bookings', 'hearth-hollow-core' ), 'menu' => __( 'Bookings', 'hearth-hollow-core' ) ),
		'subscriptions' => array( 'title' => __( 'Subscriptions', 'hearth-hollow-core' ), 'menu' => __( 'Subscriptions', 'hearth-hollow-core' ) ),
		'messages'      => array( 'title' => __( 'Messages', 'hearth-hollow-core' ), 'menu' => __( 'Messages', 'hearth-hollow-core' ) ),
		'subscribers'   => array( 'title' => __( 'Newsletter subscribers', 'hearth-hollow-core' ), 'menu' => __( 'Subscribers', 'hearth-hollow-core' ) ),
	);
}

function hh_admin_menu() {
	global $wpdb;
	$new   = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'bookings' ) . " WHERE status='pending'" ) + (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'subscriptions' ) . " WHERE status='pending'" ) + (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'messages' ) . " WHERE status='new'" );
	$badge = $new ? ' <span class="awaiting-mod">' . $new . '</span>' : '';
	add_menu_page( 'Hearth & Hollow', 'Hearth & Hollow' . $badge, 'manage_woocommerce', 'hh-bookings', 'hh_admin_page', 'dashicons-coffee', 56 );
	foreach ( hh_admin_screens() as $key => $s ) {
		add_submenu_page( 'hh-bookings', $s['title'], $s['menu'], 'manage_woocommerce', 'hh-' . $key, 'hh_admin_page' );
	}
	add_submenu_page( 'hh-bookings', __( 'Hearth & Hollow settings', 'hearth-hollow-core' ), __( 'Settings', 'hearth-hollow-core' ), 'manage_woocommerce', 'hh-settings', 'hh_admin_settings_page' );
}
add_action( 'admin_menu', 'hh_admin_menu' );

function hh_admin_current_type() {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$type = substr( $page, 3 );
	return isset( hh_admin_screens()[ $type ] ) ? $type : 'bookings';
}

/** Row actions (status change / delete) and CSV export run before any output. */
function hh_admin_actions() {
	global $wpdb;
	if ( empty( $_GET['page'] ) || 0 !== strpos( sanitize_key( wp_unslash( $_GET['page'] ) ), 'hh-' ) || ! current_user_can( 'manage_woocommerce' ) ) return; // phpcs:ignore WordPress.Security.NonceVerification
	$type = hh_admin_current_type();

	if ( isset( $_GET['hh_export'] ) ) {
		check_admin_referer( 'hh_export_' . $type );
		$rows = $wpdb->get_results( 'SELECT * FROM ' . hh_table( $type ) . ' ORDER BY id DESC', ARRAY_A );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=hearth-hollow-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );
		$fh = fopen( 'php://output', 'w' );
		if ( $rows ) fputcsv( $fh, array_keys( $rows[0] ) );
		foreach ( $rows as $r ) fputcsv( $fh, array_map( function ( $v ) { return preg_match( '/^[=+\-@]/', (string) $v ) ? "'" . $v : $v; }, $r ) );
		fclose( $fh );
		exit;
	}

	if ( empty( $_GET['hh_do'] ) || empty( $_GET['id'] ) ) return;
	$id = absint( $_GET['id'] );
	$do = sanitize_key( wp_unslash( $_GET['hh_do'] ) );
	check_admin_referer( 'hh_' . $type . '_' . $id );

	if ( 'delete' === $do ) {
		$wpdb->delete( hh_table( $type ), array( 'id' => $id ) );
		$msg = 'deleted';
	} elseif ( isset( hh_statuses( $type )[ $do ] ) ) {
		$row  = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . hh_table( $type ) . ' WHERE id = %d', $id ) );
		$data = array( 'status' => $do );
		if ( in_array( $type, array( 'subscriptions', 'subscribers' ), true ) ) $data['updated_at'] = current_time( 'mysql' );
		$wpdb->update( hh_table( $type ), $data, array( 'id' => $id ) );
		if ( $row && $row->status !== $do ) hh_notify_status_change( $type, $row, $do );
		$msg = 'updated';
	} else {
		return;
	}
	wp_safe_redirect( add_query_arg( 'hh_msg', $msg, remove_query_arg( array( 'hh_do', 'id', '_wpnonce' ) ) ) );
	exit;
}
add_action( 'admin_init', 'hh_admin_actions' );

/** Let customers know when staff confirm/cancel a booking or activate a subscription. */
function hh_notify_status_change( $type, $row, $status ) {
	if ( 'bookings' === $type && in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
		$when = hh_format_slot( $row->session_date, $row->session_time );
		$body = 'confirmed' === $status
			? sprintf( __( 'Your tasting on %s is confirmed. %s', 'hearth-hollow-core' ), $when, 'phone' === $row->format ? __( 'We will call you at the time you chose.', 'hearth-hollow-core' ) : __( 'Find us at the roastery; the kettle will be on.', 'hearth-hollow-core' ) )
			: sprintf( __( 'Your tasting on %s has been cancelled. Reply to this email and we will find another time.', 'hearth-hollow-core' ), $when );
		hh_mail( $row->email, sprintf( __( 'Tasting T-%d %s', 'hearth-hollow-core' ), $row->id, $status ), __( 'Tasting table update', 'hearth-hollow-core' ), '<p>' . esc_html( $body ) . '</p>' );
	}
	if ( 'subscriptions' === $type && in_array( $status, array( 'active', 'paused', 'cancelled' ), true ) ) {
		hh_mail( $row->email, sprintf( __( 'Subscription S-%d is now %s', 'hearth-hollow-core' ), $row->id, $status ), __( 'Subscription update', 'hearth-hollow-core' ), '<p>' . sprintf( esc_html__( 'Your subscription S-%1$d is now %2$s. Manage it any time from your account.', 'hearth-hollow-core' ), $row->id, esc_html( $status ) ) . '</p>' );
	}
}

function hh_admin_columns( $type ) {
	switch ( $type ) {
		case 'bookings':
			return array( 'id' => 'Ref', 'when' => 'Session', 'name' => 'Guest', 'format' => 'Format', 'guests' => 'Guests', 'preferences' => 'Notes', 'status' => 'Status', 'created_at' => 'Booked' );
		case 'subscriptions':
			return array( 'id' => 'Ref', 'name' => 'Customer', 'products' => 'Drinks', 'rhythm' => 'Rhythm', 'price_per_delivery' => 'Per delivery', 'next_delivery' => 'Next delivery', 'status' => 'Status', 'created_at' => 'Created' );
		case 'messages':
			return array( 'id' => 'Ref', 'name' => 'From', 'topic' => 'Topic', 'message' => 'Message', 'status' => 'Status', 'created_at' => 'Received' );
		default:
			return array( 'id' => '#', 'email' => 'Email', 'source' => 'Source', 'coupon_code' => 'Coupon', 'status' => 'Status', 'created_at' => 'Joined' );
	}
}

function hh_admin_cell( $type, $col, $r ) {
	$prefix = array( 'bookings' => 'T-', 'subscriptions' => 'S-', 'messages' => 'M-', 'subscribers' => '' );
	switch ( $col ) {
		case 'id':
			return '<strong>' . esc_html( $prefix[ $type ] . $r->id ) . '</strong>';
		case 'when':
			return esc_html( hh_format_slot( $r->session_date, $r->session_time ) );
		case 'name':
			$extra = ! empty( $r->phone ) ? '<br>' . esc_html( $r->phone ) : '';
			return esc_html( $r->name ) . '<br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a>' . $extra;
		case 'format':
			return 'phone' === $r->format ? 'Phone' : 'In person';
		case 'products':
			return esc_html( implode( ', ', array_map( 'get_the_title', array_filter( explode( ',', $r->product_ids ) ) ) ) );
		case 'rhythm':
			return esc_html( sprintf( '%d × each, every %d weeks, %s', $r->quantity, $r->frequency, str_replace( '-', ' ', $r->grind ) ) );
		case 'price_per_delivery':
			return wp_kses_post( wc_price( $r->price_per_delivery ) ) . '<br><small>' . (int) $r->discount . '% off</small>';
		case 'topic':
			$t = hh_contact_topics();
			return esc_html( ( isset( $t[ $r->topic ] ) ? $t[ $r->topic ] : $r->topic ) . ( $r->order_number ? ' · #' . $r->order_number : '' ) );
		case 'message':
		case 'preferences':
			return '<div style="max-width:380px;white-space:pre-wrap">' . esc_html( (string) $r->$col ) . '</div>';
		case 'status':
			$labels = hh_statuses( $type );
			return '<mark class="hh-status hh-status--' . esc_attr( $r->status ) . '">' . esc_html( isset( $labels[ $r->status ] ) ? $labels[ $r->status ] : $r->status ) . '</mark>';
		case 'created_at':
			return esc_html( mysql2date( 'j M Y, H:i', $r->created_at ) );
		case 'next_delivery':
			return $r->next_delivery ? esc_html( mysql2date( 'j M Y', $r->next_delivery ) ) : '—';
		default:
			return esc_html( (string) $r->$col );
	}
}

function hh_admin_page() {
	global $wpdb;
	$type    = hh_admin_current_type();
	$screens = hh_admin_screens();
	$labels  = hh_statuses( $type );
	$status  = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$search  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged   = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification
	$per     = 25;

	$where = array( '1=1' );
	$args  = array();
	if ( isset( $labels[ $status ] ) ) { $where[] = 'status = %s'; $args[] = $status; }
	if ( '' !== $search ) {
		$like    = '%' . $wpdb->esc_like( $search ) . '%';
		$where[] = 'subscribers' === $type ? 'email LIKE %s' : '(name LIKE %s OR email LIKE %s)';
		$args[]  = $like;
		if ( 'subscribers' !== $type ) $args[] = $like;
	}
	$sql_where = implode( ' AND ', $where );
	$order     = 'bookings' === $type ? 'session_date >= CURDATE() DESC, session_date ASC, session_time ASC' : 'id DESC';
	$total     = (int) $wpdb->get_var( $args ? $wpdb->prepare( 'SELECT COUNT(*) FROM ' . hh_table( $type ) . " WHERE $sql_where", $args ) : 'SELECT COUNT(*) FROM ' . hh_table( $type ) . " WHERE $sql_where" );
	$query     = 'SELECT * FROM ' . hh_table( $type ) . " WHERE $sql_where ORDER BY $order LIMIT %d OFFSET %d";
	$rows      = $wpdb->get_results( $wpdb->prepare( $query, array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ) );
	$counts    = $wpdb->get_results( 'SELECT status, COUNT(*) n FROM ' . hh_table( $type ) . ' GROUP BY status', OBJECT_K );
	$base      = admin_url( 'admin.php?page=hh-' . $type );
	$cols      = hh_admin_columns( $type );
	?>
	<div class="wrap hh-admin">
		<h1 class="wp-heading-inline"><?php echo esc_html( $screens[ $type ]['title'] ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'hh_export', 1, $base ), 'hh_export_' . $type ) ); ?>"><?php esc_html_e( 'Export CSV', 'hearth-hollow-core' ); ?></a>
		<hr class="wp-header-end">
		<?php if ( isset( $_GET['hh_msg'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p><?php echo 'deleted' === $_GET['hh_msg'] ? esc_html__( 'Entry deleted.', 'hearth-hollow-core' ) : esc_html__( 'Status updated.', 'hearth-hollow-core' ); // phpcs:ignore ?></p></div>
		<?php endif; ?>
		<ul class="subsubsub">
			<li><a href="<?php echo esc_url( $base ); ?>" class="<?php echo '' === $status ? 'current' : ''; ?>"><?php esc_html_e( 'All', 'hearth-hollow-core' ); ?> <span class="count">(<?php echo (int) array_sum( wp_list_pluck( $counts, 'n' ) ); ?>)</span></a></li>
			<?php foreach ( $labels as $k => $label ) : ?>
				<li>| <a href="<?php echo esc_url( add_query_arg( 'status', $k, $base ) ); ?>" class="<?php echo $status === $k ? 'current' : ''; ?>"><?php echo esc_html( $label ); ?> <span class="count">(<?php echo isset( $counts[ $k ] ) ? (int) $counts[ $k ]->n : 0; ?>)</span></a></li>
			<?php endforeach; ?>
		</ul>
		<form method="get" class="search-form" style="float:right;margin:8px 0">
			<input type="hidden" name="page" value="hh-<?php echo esc_attr( $type ); ?>">
			<?php if ( $status ) : ?><input type="hidden" name="status" value="<?php echo esc_attr( $status ); ?>"><?php endif; ?>
			<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Name or email', 'hearth-hollow-core' ); ?>">
			<button class="button"><?php esc_html_e( 'Search', 'hearth-hollow-core' ); ?></button>
		</form>
		<table class="wp-list-table widefat fixed striped" style="clear:both">
			<thead><tr><?php foreach ( $cols as $c ) echo '<th>' . esc_html( $c ) . '</th>'; ?></tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="<?php echo count( $cols ); ?>"><?php esc_html_e( 'Nothing here yet.', 'hearth-hollow-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $r ) : ?>
				<tr>
				<?php $i = 0; foreach ( array_keys( $cols ) as $col ) : ?>
					<td><?php echo hh_admin_cell( $type, $col, $r ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( 0 === $i++ ) : ?>
						<div class="row-actions visible">
						<?php
						$links = array();
						foreach ( $labels as $k => $label ) {
							if ( $k === $r->status ) continue;
							$links[] = '<a href="' . esc_url( wp_nonce_url( add_query_arg( array( 'hh_do' => $k, 'id' => $r->id ) ), 'hh_' . $type . '_' . $r->id ) ) . '">' . esc_html( $label ) . '</a>';
						}
						$links[] = '<span class="trash"><a onclick="return confirm(\'Delete this entry?\')" href="' . esc_url( wp_nonce_url( add_query_arg( array( 'hh_do' => 'delete', 'id' => $r->id ) ), 'hh_' . $type . '_' . $r->id ) ) . '">' . esc_html__( 'Delete', 'hearth-hollow-core' ) . '</a></span>';
						echo implode( ' | ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput
						?>
						</div>
					<?php endif; ?>
					</td>
				<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php
		$pages = (int) ceil( $total / $per );
		if ( $pages > 1 ) {
			echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( array( 'base' => add_query_arg( 'paged', '%#%' ), 'format' => '', 'current' => $paged, 'total' => $pages ) ) . '</div></div>'; // phpcs:ignore
		}
		?>
	</div>
	<style>.hh-status{padding:3px 8px;border-radius:3px;background:#e5e5e5;font-size:12px}.hh-status--pending,.hh-status--new{background:#f8dda7;color:#94660c}.hh-status--confirmed,.hh-status--active,.hh-status--subscribed,.hh-status--replied{background:#c6e1c6;color:#2c4700}.hh-status--cancelled,.hh-status--unsubscribed{background:#eba3a3;color:#761919}.hh-status--paused{background:#c8d7e1;color:#2e4453}</style>
	<?php
}

function hh_admin_settings_page() {
	if ( isset( $_POST['hh_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hh_settings_nonce'] ) ), 'hh_settings' ) ) {
		$times = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_POST['times'] ?? '' ) ) ) ), function ( $t ) { return (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $t ); } );
		update_option( 'hearth_hollow_booking_settings', array(
			'days'      => array_map( 'intval', (array) ( $_POST['days'] ?? array() ) ),
			'times'     => array_values( $times ),
			'capacity'  => max( 1, absint( $_POST['capacity'] ?? 2 ) ),
			'lead_days' => absint( $_POST['lead_days'] ?? 1 ),
			'horizon'   => min( 90, max( 7, absint( $_POST['horizon'] ?? 21 ) ) ),
		) );
		update_option( 'hearth_hollow_welcome_coupon', strtoupper( sanitize_text_field( wp_unslash( $_POST['coupon'] ?? 'WELCOME10' ) ) ) );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved.', 'hearth-hollow-core' ) . '</p></div>';
	}
	if ( isset( $_POST['hh_setup_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hh_setup_nonce'] ) ), 'hh_setup' ) ) {
		$log = hearth_hollow_core_setup_store();
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Store setup finished:', 'hearth-hollow-core' ) . '</p><ul style="list-style:disc;margin-left:20px">';
		foreach ( $log as $line ) echo '<li>' . esc_html( $line ) . '</li>';
		echo '</ul></div>';
	}
	$s    = hh_booking_settings();
	$days = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Hearth & Hollow settings', 'hearth-hollow-core' ); ?></h1>
		<form method="post">
			<?php wp_nonce_field( 'hh_settings', 'hh_settings_nonce' ); ?>
			<h2><?php esc_html_e( 'Tasting table', 'hearth-hollow-core' ); ?></h2>
			<table class="form-table">
				<tr><th><?php esc_html_e( 'Open days', 'hearth-hollow-core' ); ?></th><td><?php foreach ( $days as $n => $label ) : ?><label style="margin-right:12px"><input type="checkbox" name="days[]" value="<?php echo (int) $n; ?>" <?php checked( in_array( $n, array_map( 'intval', $s['days'] ), true ) ); ?>> <?php echo esc_html( $label ); ?></label><?php endforeach; ?></td></tr>
				<tr><th><label for="hh-times"><?php esc_html_e( 'Session times', 'hearth-hollow-core' ); ?></label></th><td><input id="hh-times" class="regular-text" name="times" value="<?php echo esc_attr( implode( ', ', $s['times'] ) ); ?>"><p class="description"><?php esc_html_e( '24-hour times, comma separated.', 'hearth-hollow-core' ); ?></p></td></tr>
				<tr><th><label for="hh-cap"><?php esc_html_e( 'Bookings per session', 'hearth-hollow-core' ); ?></label></th><td><input id="hh-cap" type="number" min="1" name="capacity" value="<?php echo (int) $s['capacity']; ?>"></td></tr>
				<tr><th><label for="hh-lead"><?php esc_html_e( 'Earliest booking (days ahead)', 'hearth-hollow-core' ); ?></label></th><td><input id="hh-lead" type="number" min="0" name="lead_days" value="<?php echo (int) $s['lead_days']; ?>"></td></tr>
				<tr><th><label for="hh-hor"><?php esc_html_e( 'Booking window (days)', 'hearth-hollow-core' ); ?></label></th><td><input id="hh-hor" type="number" min="7" max="90" name="horizon" value="<?php echo (int) $s['horizon']; ?>"></td></tr>
			</table>
			<h2><?php esc_html_e( 'Newsletter', 'hearth-hollow-core' ); ?></h2>
			<table class="form-table"><tr><th><label for="hh-coupon"><?php esc_html_e( 'Welcome coupon code', 'hearth-hollow-core' ); ?></label></th><td><input id="hh-coupon" name="coupon" value="<?php echo esc_attr( get_option( 'hearth_hollow_welcome_coupon', 'WELCOME10' ) ); ?>"><p class="description"><?php esc_html_e( 'Shown to new subscribers. Create it under Marketing → Coupons.', 'hearth-hollow-core' ); ?></p></td></tr></table>
			<?php submit_button(); ?>
		</form>
		<hr>
		<h2><?php esc_html_e( 'Store setup', 'hearth-hollow-core' ); ?></h2>
		<p><?php esc_html_e( 'Re-applies payment methods, shipping zones, store pages, menus, the welcome coupon and starter reviews. Safe to run again: existing items are kept.', 'hearth-hollow-core' ); ?></p>
		<form method="post"><?php wp_nonce_field( 'hh_setup', 'hh_setup_nonce' ); submit_button( __( 'Run store setup', 'hearth-hollow-core' ), 'secondary' ); ?></form>
	</div>
	<?php
}

function hh_dashboard_widget() {
	global $wpdb;
	$upcoming = $wpdb->get_results( 'SELECT * FROM ' . hh_table( 'bookings' ) . " WHERE status IN ('pending','confirmed') AND session_date >= CURDATE() ORDER BY session_date, session_time LIMIT 5" );
	$stats    = array(
		__( 'Pending bookings', 'hearth-hollow-core' )     => array( (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'bookings' ) . " WHERE status='pending'" ), 'hh-bookings' ),
		__( 'Active subscriptions', 'hearth-hollow-core' ) => array( (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'subscriptions' ) . " WHERE status='active'" ), 'hh-subscriptions' ),
		__( 'New messages', 'hearth-hollow-core' )         => array( (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'messages' ) . " WHERE status='new'" ), 'hh-messages' ),
		__( 'Subscribers', 'hearth-hollow-core' )          => array( (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . hh_table( 'subscribers' ) . " WHERE status='subscribed'" ), 'hh-subscribers' ),
	);
	echo '<ul style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:0 0 12px">';
	foreach ( $stats as $label => $s ) echo '<li style="background:#f6f7f7;padding:10px;margin:0"><a href="' . esc_url( admin_url( 'admin.php?page=' . $s[1] ) ) . '" style="text-decoration:none"><strong style="font-size:20px;display:block">' . (int) $s[0] . '</strong>' . esc_html( $label ) . '</a></li>';
	echo '</ul><h3 style="margin:0 0 6px">' . esc_html__( 'Upcoming tastings', 'hearth-hollow-core' ) . '</h3>';
	if ( ! $upcoming ) echo '<p>' . esc_html__( 'No tastings booked yet.', 'hearth-hollow-core' ) . '</p>';
	foreach ( $upcoming as $b ) echo '<p style="margin:4px 0">' . esc_html( hh_format_slot( $b->session_date, $b->session_time ) . ' · ' . $b->name . ' (' . $b->status . ')' ) . '</p>';
}
function hh_register_dashboard_widget() {
	if ( current_user_can( 'manage_woocommerce' ) ) wp_add_dashboard_widget( 'hh_dashboard', 'Hearth & Hollow', 'hh_dashboard_widget' );
}
add_action( 'wp_dashboard_setup', 'hh_register_dashboard_widget' );
