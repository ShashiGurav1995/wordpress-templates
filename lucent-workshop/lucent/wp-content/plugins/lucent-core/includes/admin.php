<?php
/**
 * wp-admin: Lucent menu (Bookings, Workshops, Messages, Subscribers, Setup),
 * CSV exports and a dashboard widget.
 *
 * @package Lucent_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lucent_core_cap() {
	return current_user_can( 'manage_woocommerce' ) ? 'manage_woocommerce' : 'manage_options';
}

/** Counts used by the menu bubble and the dashboard widget. */
function lucent_core_admin_counts() {
	global $wpdb;
	$b = lucent_core_table( 'bookings' );
	$m = lucent_core_table( 'messages' );
	$s = lucent_core_table( 'subscribers' );
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return array(
		'pending'     => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$b} WHERE status = 'pending' AND session_date >= %s", wp_date( 'Y-m-d' ) ) ),
		'upcoming'    => (int) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(seats),0) FROM {$b} WHERE status IN ('pending','confirmed') AND session_date >= %s", wp_date( 'Y-m-d' ) ) ),
		'messages'    => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$m} WHERE status = 'new'" ),
		'subscribers' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$s} WHERE status = 'subscribed'" ),
	);
	// phpcs:enable
}

add_action( 'admin_menu', 'lucent_core_admin_menu' );
function lucent_core_admin_menu() {
	$cap    = lucent_core_cap();
	$counts = lucent_core_admin_counts();
	$todo   = $counts['pending'] + $counts['messages'];
	$bubble = $todo ? ' <span class="awaiting-mod">' . (int) $todo . '</span>' : '';

	add_menu_page( __( 'Lucent', 'lucent-core' ), __( 'Lucent', 'lucent-core' ) . $bubble, $cap, 'lucent-bookings', 'lucent_core_page_bookings', 'dashicons-art', 56 );
	add_submenu_page( 'lucent-bookings', __( 'Workshop bookings', 'lucent-core' ), __( 'Bookings', 'lucent-core' ) . ( $counts['pending'] ? ' <span class="awaiting-mod">' . (int) $counts['pending'] . '</span>' : '' ), $cap, 'lucent-bookings', 'lucent_core_page_bookings' );
	add_submenu_page( 'lucent-bookings', __( 'Workshops', 'lucent-core' ), __( 'Workshops', 'lucent-core' ), $cap, 'lucent-workshops', 'lucent_core_page_workshops' );
	add_submenu_page( 'lucent-bookings', __( 'Messages', 'lucent-core' ), __( 'Messages', 'lucent-core' ) . ( $counts['messages'] ? ' <span class="awaiting-mod">' . (int) $counts['messages'] . '</span>' : '' ), $cap, 'lucent-messages', 'lucent_core_page_messages' );
	add_submenu_page( 'lucent-bookings', __( 'Subscribers', 'lucent-core' ), __( 'Subscribers', 'lucent-core' ), $cap, 'lucent-subscribers', 'lucent_core_page_subscribers' );
	add_submenu_page( 'lucent-bookings', __( 'Store setup', 'lucent-core' ), __( 'Setup', 'lucent-core' ), 'manage_options', 'lucent-setup', 'lucent_core_page_setup' );
}

add_action( 'admin_head', static function () {
	echo '<style>.lucent-admin .lucent-pill{display:inline-block;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:600;background:#eee}.lucent-pill--pending,.lucent-pill--new{background:#fcefd6;color:#8a5300}.lucent-pill--confirmed,.lucent-pill--subscribed,.lucent-pill--replied{background:#dcefd8;color:#245b1d}.lucent-pill--cancelled,.lucent-pill--unsubscribed{background:#f6dcdc;color:#8a1f1f}.lucent-pill--attended,.lucent-pill--read{background:#e1e7f3;color:#27406e}.lucent-admin .lucent-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:12px;margin:16px 0}.lucent-admin .lucent-card{background:#fff;border:1px solid #dcdcde;padding:12px 14px}.lucent-admin .lucent-card strong{display:block;font-size:13px}.lucent-admin .lucent-bar{height:6px;background:#eee;margin-top:8px}.lucent-admin .lucent-bar span{display:block;height:6px;background:#5b6b4a}.lucent-admin .lucent-msg{white-space:pre-wrap;max-width:560px}.lucent-admin .lucent-filters{display:flex;gap:8px;align-items:center;margin:12px 0;flex-wrap:wrap}.lucent-admin td .row-actions{left:0}.lucent-check li{margin:6px 0}.lucent-check .ok:before{content:"✓ ";color:#245b1d;font-weight:700}.lucent-check .no:before{content:"• ";color:#8a5300;font-weight:700}</style>';
} );

/** Run a nonce-protected admin action from a GET link and redirect back. */
function lucent_core_admin_link( $page, $action, $id, $label, $extra_class = '' ) {
	$url = wp_nonce_url( add_query_arg( array( 'page' => $page, 'lucent_action' => $action, 'id' => $id ), admin_url( 'admin.php' ) ), 'lucent_' . $action . '_' . $id );
	return '<a class="' . esc_attr( $extra_class ) . '" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}

add_action( 'admin_init', 'lucent_core_admin_actions' );
function lucent_core_admin_actions() {
	if ( empty( $_GET['lucent_action'] ) || empty( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	global $wpdb;
	$action = sanitize_key( $_GET['lucent_action'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$page   = sanitize_key( $_GET['page'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$id     = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	check_admin_referer( 'lucent_' . $action . '_' . $id );
	if ( ! current_user_can( lucent_core_cap() ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lucent-core' ) );
	}
	$msg = 'done';
	switch ( $action ) {
		case 'confirm':
		case 'cancel':
		case 'attended':
		case 'pending':
			$map = array( 'confirm' => 'confirmed', 'cancel' => 'cancelled', 'attended' => 'attended', 'pending' => 'pending' );
			if ( in_array( $map[ $action ], array( 'confirmed', 'pending' ), true ) ) {
				$b = lucent_core_get_booking( $id );
				$w = $b ? lucent_core_get_workshop( $b->workshop_id ) : null;
				if ( $b && 'cancelled' === $b->status && $w && lucent_core_seats_taken( $b->workshop_id, $b->session_date ) + $b->seats > $w->capacity ) {
					$msg = 'full';
					break;
				}
			}
			lucent_core_set_booking_status( $id, $map[ $action ] );
			break;
		case 'delete_booking':
			$wpdb->delete( lucent_core_table( 'bookings' ), array( 'id' => $id ), array( '%d' ) );
			break;
		case 'read':
		case 'replied':
		case 'new':
			$wpdb->update( lucent_core_table( 'messages' ), array( 'status' => $action ), array( 'id' => $id ), array( '%s' ), array( '%d' ) );
			break;
		case 'delete_message':
			$wpdb->delete( lucent_core_table( 'messages' ), array( 'id' => $id ), array( '%d' ) );
			break;
		case 'unsubscribe':
			$wpdb->update( lucent_core_table( 'subscribers' ), array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql' ) ), array( 'id' => $id ) );
			break;
		case 'resubscribe':
			$wpdb->update( lucent_core_table( 'subscribers' ), array( 'status' => 'subscribed', 'unsubscribed_at' => null ), array( 'id' => $id ) );
			break;
		case 'delete_subscriber':
			$wpdb->delete( lucent_core_table( 'subscribers' ), array( 'id' => $id ), array( '%d' ) );
			break;
		case 'toggle_workshop':
			$wpdb->query( $wpdb->prepare( 'UPDATE ' . lucent_core_table( 'workshops' ) . ' SET is_active = 1 - is_active WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			break;
	}
	$back = remove_query_arg( array( 'lucent_action', 'id', '_wpnonce' ), wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=' . $page ) );
	wp_safe_redirect( add_query_arg( 'lucent_msg', $msg, $back ) );
	exit;
}

function lucent_core_admin_notice() {
	if ( empty( $_GET['lucent_msg'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$m = sanitize_key( $_GET['lucent_msg'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$t = array(
		'done'  => array( 'success', __( 'Updated.', 'lucent-core' ) ),
		'saved' => array( 'success', __( 'Workshop saved.', 'lucent-core' ) ),
		'full'  => array( 'error', __( 'That session no longer has enough free seats to restore this booking.', 'lucent-core' ) ),
		'setup' => array( 'success', __( 'Store setup finished. Every step is safe to run again.', 'lucent-core' ) ),
	);
	if ( isset( $t[ $m ] ) ) {
		echo '<div class="notice notice-' . esc_attr( $t[ $m ][0] ) . ' is-dismissible"><p>' . esc_html( $t[ $m ][1] ) . '</p></div>';
	}
}

function lucent_core_pill( $status, $labels = array() ) {
	return '<span class="lucent-pill lucent-pill--' . esc_attr( $status ) . '">' . esc_html( $labels[ $status ] ?? ucfirst( $status ) ) . '</span>';
}

function lucent_core_export_link( $what, $args = array() ) {
	$url = wp_nonce_url( add_query_arg( array_merge( array( 'action' => 'lucent_export', 'what' => $what ), $args ), admin_url( 'admin-post.php' ) ), 'lucent_export' );
	return '<a class="page-title-action" href="' . esc_url( $url ) . '">' . esc_html__( 'Export CSV', 'lucent-core' ) . '</a>';
}

/* ---------------------------------------------------------------- Bookings */

function lucent_core_page_bookings() {
	global $wpdb;
	$b         = lucent_core_table( 'bookings' );
	$w         = lucent_core_table( 'workshops' );
	$labels    = lucent_core_booking_statuses();
	$status    = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$workshop  = isset( $_GET['workshop'] ) ? absint( $_GET['workshop'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$when      = isset( $_GET['when'] ) ? sanitize_key( $_GET['when'] ) : 'upcoming'; // phpcs:ignore WordPress.Security.NonceVerification
	$search    = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$today     = wp_date( 'Y-m-d' );
	$where     = array( '1=1' );
	$params    = array();
	if ( $status && isset( $labels[ $status ] ) ) {
		$where[]  = 'b.status = %s';
		$params[] = $status;
	}
	if ( $workshop ) {
		$where[]  = 'b.workshop_id = %d';
		$params[] = $workshop;
	}
	if ( 'upcoming' === $when ) {
		$where[]  = 'b.session_date >= %s';
		$params[] = $today;
	} elseif ( 'past' === $when ) {
		$where[]  = 'b.session_date < %s';
		$params[] = $today;
	}
	if ( '' !== $search ) {
		$like     = '%' . $wpdb->esc_like( $search ) . '%';
		$where[]  = '(b.ref LIKE %s OR b.name LIKE %s OR b.email LIKE %s)';
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
	}
	$order = 'past' === $when ? 'DESC' : 'ASC';
	$sql   = "SELECT b.*, w.title AS workshop_title, w.start_time FROM {$b} b LEFT JOIN {$w} w ON w.id = b.workshop_id WHERE " . implode( ' AND ', $where ) . " ORDER BY b.session_date {$order}, w.start_time ASC, b.id ASC LIMIT 500";
	$rows  = $wpdb->get_results( $params ? $wpdb->prepare( $sql, $params ) : $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	$all   = lucent_core_get_workshops( false );
	?>
	<div class="wrap lucent-admin">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Workshop bookings', 'lucent-core' ); ?></h1>
		<?php echo lucent_core_export_link( 'bookings', array( 'status' => $status, 'workshop' => $workshop, 'when' => $when ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<hr class="wp-header-end">
		<?php lucent_core_admin_notice(); ?>

		<h2><?php esc_html_e( 'Next sessions', 'lucent-core' ); ?></h2>
		<div class="lucent-cards">
			<?php
			foreach ( lucent_core_get_workshops() as $ws ) :
				foreach ( array_slice( lucent_core_upcoming_sessions( $ws ), 0, 2 ) as $s ) :
					$taken = (int) $ws->capacity - $s['seats_left'];
					?>
					<div class="lucent-card">
						<strong><?php echo esc_html( $ws->title ); ?></strong>
						<?php echo esc_html( $s['label'] . ' · ' . lucent_core_workshop_time( $ws ) ); ?><br>
						<?php echo esc_html( sprintf( /* translators: 1: taken, 2: capacity */ __( '%1$d of %2$d seats held', 'lucent-core' ), $taken, $ws->capacity ) ); ?>
						<div class="lucent-bar"><span style="width:<?php echo esc_attr( $ws->capacity ? round( $taken / $ws->capacity * 100 ) : 0 ); ?>%"></span></div>
					</div>
					<?php
				endforeach;
			endforeach;
			?>
		</div>

		<form class="lucent-filters" method="get">
			<input type="hidden" name="page" value="lucent-bookings">
			<select name="when">
				<option value="upcoming" <?php selected( $when, 'upcoming' ); ?>><?php esc_html_e( 'Upcoming', 'lucent-core' ); ?></option>
				<option value="past" <?php selected( $when, 'past' ); ?>><?php esc_html_e( 'Past', 'lucent-core' ); ?></option>
				<option value="all" <?php selected( $when, 'all' ); ?>><?php esc_html_e( 'All dates', 'lucent-core' ); ?></option>
			</select>
			<select name="status">
				<option value=""><?php esc_html_e( 'Any status', 'lucent-core' ); ?></option>
				<?php foreach ( $labels as $k => $l ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $status, $k ); ?>><?php echo esc_html( $l ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="workshop">
				<option value="0"><?php esc_html_e( 'All workshops', 'lucent-core' ); ?></option>
				<?php foreach ( $all as $ws ) : ?>
					<option value="<?php echo esc_attr( $ws->id ); ?>" <?php selected( $workshop, (int) $ws->id ); ?>><?php echo esc_html( $ws->title ); ?></option>
				<?php endforeach; ?>
			</select>
			<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Ref, name or email', 'lucent-core' ); ?>">
			<button class="button"><?php esc_html_e( 'Filter', 'lucent-core' ); ?></button>
		</form>

		<table class="widefat striped">
			<thead><tr>
				<th><?php esc_html_e( 'Ref', 'lucent-core' ); ?></th>
				<th><?php esc_html_e( 'Session', 'lucent-core' ); ?></th>
				<th><?php esc_html_e( 'Guest', 'lucent-core' ); ?></th>
				<th><?php esc_html_e( 'Seats', 'lucent-core' ); ?></th>
				<th><?php esc_html_e( 'Notes', 'lucent-core' ); ?></th>
				<th><?php esc_html_e( 'Status', 'lucent-core' ); ?></th>
				<th><?php esc_html_e( 'Requested', 'lucent-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="7"><?php esc_html_e( 'No bookings match.', 'lucent-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $r ) : ?>
				<tr>
					<td><strong><?php echo esc_html( $r->ref ); ?></strong>
						<div class="row-actions">
							<?php
							$acts = array();
							if ( 'pending' === $r->status ) {
								$acts[] = lucent_core_admin_link( 'lucent-bookings', 'confirm', $r->id, __( 'Confirm', 'lucent-core' ) );
							}
							if ( 'confirmed' === $r->status ) {
								$acts[] = lucent_core_admin_link( 'lucent-bookings', 'attended', $r->id, __( 'Mark attended', 'lucent-core' ) );
							}
							if ( in_array( $r->status, array( 'pending', 'confirmed' ), true ) ) {
								$acts[] = '<span class="trash">' . lucent_core_admin_link( 'lucent-bookings', 'cancel', $r->id, __( 'Cancel', 'lucent-core' ) ) . '</span>';
							}
							if ( 'cancelled' === $r->status ) {
								$acts[] = lucent_core_admin_link( 'lucent-bookings', 'pending', $r->id, __( 'Restore', 'lucent-core' ) );
								$acts[] = '<span class="trash">' . lucent_core_admin_link( 'lucent-bookings', 'delete_booking', $r->id, __( 'Delete', 'lucent-core' ) ) . '</span>';
							}
							echo implode( ' | ', $acts ); // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</div>
					</td>
					<td><?php echo esc_html( $r->workshop_title ); ?><br><small><?php echo esc_html( lucent_core_booking_when( $r ) ); ?></small></td>
					<td><?php echo esc_html( $r->name ); ?><br><a href="mailto:<?php echo esc_attr( $r->email ); ?>"><?php echo esc_html( $r->email ); ?></a><?php echo $r->phone ? '<br>' . esc_html( $r->phone ) : ''; ?></td>
					<td><?php echo esc_html( $r->seats ); ?><br><small><?php echo esc_html( lucent_core_money( $r->total ) ); ?></small></td>
					<td><?php echo esc_html( wp_trim_words( $r->notes, 18 ) ); ?></td>
					<td><?php echo lucent_core_pill( $r->status, $labels ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
					<td><small><?php echo esc_html( mysql2date( 'M j, H:i', $r->created_at ) ); ?></small></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<p class="description"><?php esc_html_e( 'Confirming or cancelling emails the guest. Cancelled seats go straight back on sale.', 'lucent-core' ); ?></p>
	</div>
	<?php
}

/* --------------------------------------------------------------- Workshops */

add_action( 'admin_post_lucent_save_workshop', 'lucent_core_save_workshop' );
function lucent_core_save_workshop() {
	check_admin_referer( 'lucent_save_workshop' );
	if ( ! current_user_can( lucent_core_cap() ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lucent-core' ) );
	}
	global $wpdb;
	$id    = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$title = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	$time  = isset( $_POST['start_time'] ) ? sanitize_text_field( wp_unslash( $_POST['start_time'] ) ) : '18:30';
	if ( ! preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $time ) ) {
		$time = '18:30';
	}
	$data = array(
		'title'        => $title ? $title : __( 'Untitled workshop', 'lucent-core' ),
		'summary'      => isset( $_POST['summary'] ) ? sanitize_textarea_field( wp_unslash( $_POST['summary'] ) ) : '',
		'price'        => isset( $_POST['price'] ) ? max( 0, (float) $_POST['price'] ) : 0,
		'weekday'      => isset( $_POST['weekday'] ) ? min( 6, absint( $_POST['weekday'] ) ) : 4,
		'start_time'   => $time . ':00',
		'duration_min' => isset( $_POST['duration_min'] ) ? max( 15, absint( $_POST['duration_min'] ) ) : 90,
		'capacity'     => isset( $_POST['capacity'] ) ? max( 1, min( 60, absint( $_POST['capacity'] ) ) ) : 8,
		'weeks_ahead'  => isset( $_POST['weeks_ahead'] ) ? max( 1, min( 26, absint( $_POST['weeks_ahead'] ) ) ) : 8,
		'sort_order'   => isset( $_POST['sort_order'] ) ? (int) $_POST['sort_order'] : 0,
		'is_active'    => empty( $_POST['is_active'] ) ? 0 : 1,
	);
	$table = lucent_core_table( 'workshops' );
	if ( $id ) {
		$wpdb->update( $table, $data, array( 'id' => $id ) );
	} else {
		$slug = sanitize_title( $data['title'] );
		$base = $slug;
		$n    = 2;
		while ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE slug = %s", $slug ) ) ) { // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$slug = $base . '-' . $n++;
		}
		$wpdb->insert( $table, array_merge( $data, array( 'slug' => $slug, 'created_at' => current_time( 'mysql' ) ) ) );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=lucent-workshops&lucent_msg=saved' ) );
	exit;
}

function lucent_core_page_workshops() {
	global $wp_locale;
	$edit_id = isset( $_GET['edit'] ) ? absint( $_GET['edit'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$adding  = isset( $_GET['add'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$ws      = $edit_id ? lucent_core_get_workshop( $edit_id ) : null;
	?>
	<div class="wrap lucent-admin">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Workshops', 'lucent-core' ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( admin_url( 'admin.php?page=lucent-workshops&add=1' ) ); ?>"><?php esc_html_e( 'Add workshop', 'lucent-core' ); ?></a>
		<hr class="wp-header-end">
		<?php lucent_core_admin_notice(); ?>
		<?php if ( $ws || $adding ) : ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="lucent_save_workshop">
				<input type="hidden" name="id" value="<?php echo esc_attr( $ws ? $ws->id : 0 ); ?>">
				<?php wp_nonce_field( 'lucent_save_workshop' ); ?>
				<table class="form-table" role="presentation">
					<tr><th><label for="lw-title"><?php esc_html_e( 'Title', 'lucent-core' ); ?></label></th><td><input class="regular-text" id="lw-title" name="title" required value="<?php echo esc_attr( $ws ? $ws->title : '' ); ?>"></td></tr>
					<tr><th><label for="lw-summary"><?php esc_html_e( 'Summary', 'lucent-core' ); ?></label></th><td><textarea class="large-text" rows="3" id="lw-summary" name="summary"><?php echo esc_textarea( $ws ? $ws->summary : '' ); ?></textarea></td></tr>
					<tr><th><label for="lw-price"><?php esc_html_e( 'Price per seat', 'lucent-core' ); ?></label></th><td><input type="number" step="0.01" min="0" id="lw-price" name="price" value="<?php echo esc_attr( $ws ? $ws->price : '60' ); ?>"></td></tr>
					<tr><th><label for="lw-weekday"><?php esc_html_e( 'Runs every', 'lucent-core' ); ?></label></th><td>
						<select id="lw-weekday" name="weekday"><?php for ( $d = 0; $d < 7; $d++ ) : ?><option value="<?php echo esc_attr( $d ); ?>" <?php selected( $ws ? (int) $ws->weekday : 4, $d ); ?>><?php echo esc_html( $wp_locale->get_weekday( $d ) ); ?></option><?php endfor; ?></select>
						<?php esc_html_e( 'at', 'lucent-core' ); ?> <input type="time" name="start_time" value="<?php echo esc_attr( $ws ? substr( $ws->start_time, 0, 5 ) : '18:30' ); ?>">
					</td></tr>
					<tr><th><label for="lw-duration"><?php esc_html_e( 'Length (minutes)', 'lucent-core' ); ?></label></th><td><input type="number" min="15" step="15" id="lw-duration" name="duration_min" value="<?php echo esc_attr( $ws ? $ws->duration_min : 90 ); ?>"></td></tr>
					<tr><th><label for="lw-capacity"><?php esc_html_e( 'Seats per session', 'lucent-core' ); ?></label></th><td><input type="number" min="1" max="60" id="lw-capacity" name="capacity" value="<?php echo esc_attr( $ws ? $ws->capacity : 8 ); ?>"></td></tr>
					<tr><th><label for="lw-weeks"><?php esc_html_e( 'Bookable weeks ahead', 'lucent-core' ); ?></label></th><td><input type="number" min="1" max="26" id="lw-weeks" name="weeks_ahead" value="<?php echo esc_attr( $ws ? $ws->weeks_ahead : 8 ); ?>"></td></tr>
					<tr><th><label for="lw-sort"><?php esc_html_e( 'Display order', 'lucent-core' ); ?></label></th><td><input type="number" id="lw-sort" name="sort_order" value="<?php echo esc_attr( $ws ? $ws->sort_order : 10 ); ?>"></td></tr>
					<tr><th><?php esc_html_e( 'Open for booking', 'lucent-core' ); ?></th><td><label><input type="checkbox" name="is_active" value="1" <?php checked( $ws ? (int) $ws->is_active : 1, 1 ); ?>> <?php esc_html_e( 'Show on the Workshops page', 'lucent-core' ); ?></label></td></tr>
				</table>
				<?php submit_button( $ws ? __( 'Save workshop', 'lucent-core' ) : __( 'Add workshop', 'lucent-core' ) ); ?>
			</form>
		<?php endif; ?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Workshop', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Schedule', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Price', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Seats', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Status', 'lucent-core' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( lucent_core_get_workshops( false ) as $w ) : ?>
				<tr>
					<td><strong><a href="<?php echo esc_url( admin_url( 'admin.php?page=lucent-workshops&edit=' . $w->id ) ); ?>"><?php echo esc_html( $w->title ); ?></a></strong>
						<div class="row-actions"><a href="<?php echo esc_url( admin_url( 'admin.php?page=lucent-workshops&edit=' . $w->id ) ); ?>"><?php esc_html_e( 'Edit', 'lucent-core' ); ?></a> | <?php echo lucent_core_admin_link( 'lucent-workshops', 'toggle_workshop', $w->id, $w->is_active ? __( 'Pause bookings', 'lucent-core' ) : __( 'Open bookings', 'lucent-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> | <a href="<?php echo esc_url( admin_url( 'admin.php?page=lucent-bookings&workshop=' . $w->id ) ); ?>"><?php esc_html_e( 'Bookings', 'lucent-core' ); ?></a></div>
					</td>
					<td><?php echo esc_html( lucent_core_workshop_when( $w ) . ', ' . lucent_core_workshop_time( $w ) . ' · ' . lucent_core_workshop_duration( $w ) ); ?></td>
					<td><?php echo esc_html( lucent_core_money( $w->price ) ); ?></td>
					<td><?php echo esc_html( $w->capacity ); ?></td>
					<td><?php echo lucent_core_pill( $w->is_active ? 'confirmed' : 'cancelled', array( 'confirmed' => __( 'Open', 'lucent-core' ), 'cancelled' => __( 'Paused', 'lucent-core' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/* ---------------------------------------------------------------- Messages */

function lucent_core_page_messages() {
	global $wpdb;
	$table  = lucent_core_table( 'messages' );
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$rows   = $status
		? $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE status = %s ORDER BY id DESC LIMIT 300", $status ) ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		: $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC LIMIT 300" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$topics = lucent_core_contact_topics();
	$labels = array( 'new' => __( 'New', 'lucent-core' ), 'read' => __( 'Read', 'lucent-core' ), 'replied' => __( 'Replied', 'lucent-core' ) );
	?>
	<div class="wrap lucent-admin">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Messages', 'lucent-core' ); ?></h1>
		<?php echo lucent_core_export_link( 'messages' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<hr class="wp-header-end">
		<?php lucent_core_admin_notice(); ?>
		<ul class="subsubsub">
			<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=lucent-messages' ) ); ?>" <?php echo '' === $status ? 'class="current"' : ''; ?>><?php esc_html_e( 'All', 'lucent-core' ); ?></a> |</li>
			<?php foreach ( $labels as $k => $l ) : ?>
				<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=lucent-messages&status=' . $k ) ); ?>" <?php echo $status === $k ? 'class="current"' : ''; ?>><?php echo esc_html( $l ); ?></a><?php echo 'replied' !== $k ? ' |' : ''; ?></li>
			<?php endforeach; ?>
		</ul>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'From', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Topic', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Message', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Status', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Received', 'lucent-core' ); ?></th></tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No messages yet.', 'lucent-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $r ) : ?>
				<tr>
					<td><strong><?php echo esc_html( $r->name ); ?></strong><br><a href="<?php echo esc_url( 'mailto:' . $r->email . '?subject=' . rawurlencode( 'Re: your message to Lucent Workshop' ) ); ?>"><?php echo esc_html( $r->email ); ?></a>
						<div class="row-actions">
							<?php
							$acts = array();
							foreach ( array( 'read', 'replied', 'new' ) as $s ) {
								if ( $s !== $r->status ) {
									/* translators: %s: status */
									$acts[] = lucent_core_admin_link( 'lucent-messages', $s, $r->id, sprintf( __( 'Mark %s', 'lucent-core' ), strtolower( $labels[ $s ] ) ) );
								}
							}
							$acts[] = '<span class="trash">' . lucent_core_admin_link( 'lucent-messages', 'delete_message', $r->id, __( 'Delete', 'lucent-core' ) ) . '</span>';
							echo implode( ' | ', $acts ); // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</div>
					</td>
					<td><?php echo esc_html( $topics[ $r->topic ] ?? $r->topic ); ?><?php echo $r->order_number ? '<br><small>' . esc_html__( 'Order', 'lucent-core' ) . ' #' . esc_html( $r->order_number ) . '</small>' : ''; ?></td>
					<td><div class="lucent-msg"><?php echo esc_html( $r->message ); ?></div></td>
					<td><?php echo lucent_core_pill( $r->status, $labels ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
					<td><small><?php echo esc_html( mysql2date( 'M j, Y H:i', $r->created_at ) ); ?></small></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/* ------------------------------------------------------------- Subscribers */

function lucent_core_page_subscribers() {
	global $wpdb;
	$table  = lucent_core_table( 'subscribers' );
	$rows   = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC LIMIT 1000" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$counts = lucent_core_admin_counts();
	$labels = array( 'subscribed' => __( 'Subscribed', 'lucent-core' ), 'unsubscribed' => __( 'Unsubscribed', 'lucent-core' ) );
	?>
	<div class="wrap lucent-admin">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Lucent letter subscribers', 'lucent-core' ); ?></h1>
		<?php echo lucent_core_export_link( 'subscribers' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<hr class="wp-header-end">
		<?php lucent_core_admin_notice(); ?>
		<p><?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d active subscriber.', '%d active subscribers.', $counts['subscribers'], 'lucent-core' ), $counts['subscribers'] ) ); ?> <?php esc_html_e( 'New subscribers receive the LETTER10 code by email.', 'lucent-core' ); ?></p>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Email', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Name', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Source', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Status', 'lucent-core' ); ?></th><th><?php esc_html_e( 'Joined', 'lucent-core' ); ?></th></tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No subscribers yet.', 'lucent-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $r ) : ?>
				<tr>
					<td><strong><?php echo esc_html( $r->email ); ?></strong>
						<div class="row-actions">
							<?php
							echo 'subscribed' === $r->status
								? lucent_core_admin_link( 'lucent-subscribers', 'unsubscribe', $r->id, __( 'Unsubscribe', 'lucent-core' ) ) // phpcs:ignore WordPress.Security.EscapeOutput
								: lucent_core_admin_link( 'lucent-subscribers', 'resubscribe', $r->id, __( 'Resubscribe', 'lucent-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
							echo ' | <span class="trash">' . lucent_core_admin_link( 'lucent-subscribers', 'delete_subscriber', $r->id, __( 'Delete', 'lucent-core' ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
							?>
						</div>
					</td>
					<td><?php echo esc_html( $r->name ); ?></td>
					<td><?php echo esc_html( $r->source ); ?></td>
					<td><?php echo lucent_core_pill( $r->status, $labels ); // phpcs:ignore WordPress.Security.EscapeOutput ?></td>
					<td><small><?php echo esc_html( mysql2date( 'M j, Y', $r->created_at ) ); ?></small></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/* ----------------------------------------------------------------- Exports */

add_action( 'admin_post_lucent_export', 'lucent_core_export_csv' );
function lucent_core_export_csv() {
	check_admin_referer( 'lucent_export' );
	if ( ! current_user_can( lucent_core_cap() ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lucent-core' ) );
	}
	global $wpdb;
	$what = isset( $_GET['what'] ) ? sanitize_key( $_GET['what'] ) : '';
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	switch ( $what ) {
		case 'bookings':
			$b    = lucent_core_table( 'bookings' );
			$w    = lucent_core_table( 'workshops' );
			$rows = $wpdb->get_results( "SELECT b.ref, w.title AS workshop, b.session_date, w.start_time, b.seats, b.total, b.status, b.name, b.email, b.phone, b.notes, b.created_at FROM {$b} b LEFT JOIN {$w} w ON w.id = b.workshop_id ORDER BY b.session_date, b.id", ARRAY_A );
			break;
		case 'messages':
			$rows = $wpdb->get_results( 'SELECT id, created_at, name, email, topic, order_number, status, message FROM ' . lucent_core_table( 'messages' ) . ' ORDER BY id DESC', ARRAY_A );
			break;
		case 'subscribers':
			$rows = $wpdb->get_results( 'SELECT email, name, status, source, created_at, unsubscribed_at FROM ' . lucent_core_table( 'subscribers' ) . ' ORDER BY id', ARRAY_A );
			break;
		default:
			wp_die( esc_html__( 'Unknown export.', 'lucent-core' ) );
	}
	// phpcs:enable
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=lucent-' . $what . '-' . wp_date( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	if ( $rows ) {
		fputcsv( $out, array_keys( $rows[0] ) );
		foreach ( $rows as $row ) {
			// Neutralise spreadsheet formulas in user-supplied text.
			fputcsv( $out, array_map( static function ( $v ) { return is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v; }, $row ) );
		}
	}
	fclose( $out );
	exit;
}

/* ------------------------------------------------------------------- Setup */

function lucent_core_setup_checks() {
	$gw      = function_exists( 'WC' ) ? WC()->payment_gateways()->get_available_payment_gateways() : array();
	$zones   = class_exists( 'WC_Shipping_Zones' ) ? WC_Shipping_Zones::get_zones() : array();
	$terms   = (int) get_option( 'woocommerce_terms_page_id' );
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	$cart    = get_post( (int) get_option( 'woocommerce_cart_page_id' ) );
	return array(
		__( 'Payment method enabled', 'lucent-core' )            => ! empty( $gw ),
		__( 'Shipping zones configured', 'lucent-core' )         => ! empty( $zones ),
		__( 'Terms page published', 'lucent-core' )             => $terms && 'publish' === get_post_status( $terms ),
		__( 'Privacy policy published', 'lucent-core' )          => $privacy && 'publish' === get_post_status( $privacy ),
		__( 'Classic cart (theme styling)', 'lucent-core' )      => $cart && false !== strpos( $cart->post_content, '[woocommerce_cart]' ),
		__( 'Store address set', 'lucent-core' )                 => '' !== get_option( 'woocommerce_store_address', '' ),
		__( 'Workshops in the database', 'lucent-core' )         => (bool) lucent_core_get_workshops( false ),
		__( 'Product photos', 'lucent-core' )                    => (bool) get_option( 'lucent_core_demo_images' ),
		__( 'Newsletter coupon LETTER10', 'lucent-core' )        => function_exists( 'wc_get_coupon_id_by_code' ) && wc_get_coupon_id_by_code( 'letter10' ),
	);
}

add_action( 'admin_post_lucent_run_setup', static function () {
	check_admin_referer( 'lucent_run_setup' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lucent-core' ) );
	}
	lucent_core_setup_store();
	if ( ! empty( $_POST['with_content'] ) ) {
		lucent_core_demo_content();
	}
	wp_safe_redirect( admin_url( 'admin.php?page=lucent-setup&lucent_msg=setup' ) );
	exit;
} );

function lucent_core_page_setup() {
	?>
	<div class="wrap lucent-admin">
		<h1><?php esc_html_e( 'Lucent store setup', 'lucent-core' ); ?></h1>
		<?php lucent_core_admin_notice(); ?>
		<ul class="lucent-check">
			<?php foreach ( lucent_core_setup_checks() as $label => $ok ) : ?>
				<li class="<?php echo $ok ? 'ok' : 'no'; ?>"><?php echo esc_html( $label ); ?></li>
			<?php endforeach; ?>
		</ul>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="lucent_run_setup">
			<?php wp_nonce_field( 'lucent_run_setup' ); ?>
			<p><?php esc_html_e( 'Configures payments (cash on delivery, bank transfer), US and worldwide shipping, legal pages, menus, classic cart and checkout, and the newsletter coupon. Existing settings you changed are kept where possible.', 'lucent-core' ); ?></p>
			<p><label><input type="checkbox" name="with_content" value="1"> <?php esc_html_e( 'Also add starter content: product photos, kit details, reviews, gift cards and journal images (skips anything already there).', 'lucent-core' ); ?></label></p>
			<?php submit_button( __( 'Run setup', 'lucent-core' ) ); ?>
		</form>
	</div>
	<?php
}

/* --------------------------------------------------------- Dashboard widget */

add_action( 'wp_dashboard_setup', static function () {
	if ( ! current_user_can( lucent_core_cap() ) ) {
		return;
	}
	wp_add_dashboard_widget( 'lucent_studio', __( 'Lucent studio', 'lucent-core' ), static function () {
		$c = lucent_core_admin_counts();
		echo '<ul>';
		echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=lucent-bookings&status=pending' ) ) . '">' . esc_html( sprintf( /* translators: %d */ _n( '%d booking waiting for confirmation', '%d bookings waiting for confirmation', $c['pending'], 'lucent-core' ), $c['pending'] ) ) . '</a></li>';
		echo '<li>' . esc_html( sprintf( /* translators: %d */ _n( '%d seat booked in upcoming sessions', '%d seats booked in upcoming sessions', $c['upcoming'], 'lucent-core' ), $c['upcoming'] ) ) . '</li>';
		echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=lucent-messages&status=new' ) ) . '">' . esc_html( sprintf( /* translators: %d */ _n( '%d new message', '%d new messages', $c['messages'], 'lucent-core' ), $c['messages'] ) ) . '</a></li>';
		echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=lucent-subscribers' ) ) . '">' . esc_html( sprintf( /* translators: %d */ _n( '%d newsletter subscriber', '%d newsletter subscribers', $c['subscribers'], 'lucent-core' ), $c['subscribers'] ) ) . '</a></li>';
		echo '</ul>';
	} );
} );
