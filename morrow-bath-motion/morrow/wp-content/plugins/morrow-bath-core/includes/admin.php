<?php
/**
 * wp-admin: Morrow menu (Overview, Consultations, Empties returns, Messages,
 * Subscribers, Settings), status updates, CSV export and a dashboard widget.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Entities managed in admin: table, statuses, columns for CSV. */
function morrow_admin_entities() {
	return array(
		'consultations' => array(
			'table'    => 'consultations',
			'title'    => __( 'Consultations', 'morrow-bath-core' ),
			'statuses' => morrow_consult_statuses(),
			'search'   => array( 'reference', 'name', 'email' ),
			'csv'      => array( 'reference', 'session_type', 'consult_date', 'time_slot', 'duration', 'price', 'contact_mode', 'name', 'email', 'phone', 'is_gift', 'gift_recipient', 'routine_note', 'status', 'admin_note', 'created_at' ),
		),
		'returns'       => array(
			'table'    => 'returns',
			'title'    => __( 'Empties returns', 'morrow-bath-core' ),
			'statuses' => morrow_return_statuses(),
			'search'   => array( 'reference', 'name', 'email', 'order_number' ),
			'csv'      => array( 'reference', 'name', 'email', 'order_number', 'pouches', 'items', 'method', 'address', 'status', 'credit_amount', 'coupon_code', 'admin_note', 'created_at' ),
		),
		'messages'      => array(
			'table'    => 'messages',
			'title'    => __( 'Messages', 'morrow-bath-core' ),
			'statuses' => morrow_message_statuses(),
			'search'   => array( 'name', 'email', 'message', 'order_number' ),
			'csv'      => array( 'name', 'email', 'topic', 'order_number', 'message', 'status', 'created_at' ),
		),
		'subscribers'   => array(
			'table'    => 'subscribers',
			'title'    => __( 'Subscribers', 'morrow-bath-core' ),
			'statuses' => morrow_subscriber_statuses(),
			'search'   => array( 'email', 'first_name' ),
			'csv'      => array( 'email', 'first_name', 'source', 'status', 'created_at' ),
		),
	);
}

function morrow_admin_counts() {
	global $wpdb;
	$c = morrow_table( 'consultations' );
	$r = morrow_table( 'returns' );
	$m = morrow_table( 'messages' );
	return array(
		'consultations' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$c} WHERE status = 'pending'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		'returns'       => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$r} WHERE status IN ('requested','received')" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		'messages'      => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$m} WHERE status = 'new'" ), // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	);
}

function morrow_bubble( $n ) {
	return $n ? ' <span class="awaiting-mod count-' . (int) $n . '"><span class="pending-count">' . (int) $n . '</span></span>' : '';
}

add_action(
	'admin_menu',
	function () {
		if ( get_option( 'morrow_db_version' ) !== MORROW_DB_VERSION ) {
			return; // Tables are created on admin_init; menus appear on the next load.
		}
		$counts = morrow_admin_counts();
		$total  = array_sum( $counts );
		$cap    = 'manage_woocommerce';
		$icon   = 'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="black" d="M10 1.5c3.2 3.3 6 6.7 6 10a6 6 0 0 1-12 0c0-3.3 2.8-6.7 6-10Zm0 3C8 6.9 6 9.3 6 11.5a4 4 0 0 0 8 0c0-2.2-2-4.6-4-7Z"/></svg>' );
		add_menu_page( 'Morrow', 'Morrow' . morrow_bubble( $total ), $cap, 'morrow', 'morrow_admin_overview', $icon, 56 );
		add_submenu_page( 'morrow', __( 'Overview', 'morrow-bath-core' ), __( 'Overview', 'morrow-bath-core' ), $cap, 'morrow', 'morrow_admin_overview' );
		add_submenu_page( 'morrow', __( 'Consultations', 'morrow-bath-core' ), __( 'Consultations', 'morrow-bath-core' ) . morrow_bubble( $counts['consultations'] ), $cap, 'morrow-consultations', 'morrow_admin_consultations' );
		add_submenu_page( 'morrow', __( 'Empties returns', 'morrow-bath-core' ), __( 'Empties returns', 'morrow-bath-core' ) . morrow_bubble( $counts['returns'] ), $cap, 'morrow-returns', 'morrow_admin_returns' );
		add_submenu_page( 'morrow', __( 'Messages', 'morrow-bath-core' ), __( 'Messages', 'morrow-bath-core' ) . morrow_bubble( $counts['messages'] ), $cap, 'morrow-messages', 'morrow_admin_messages' );
		add_submenu_page( 'morrow', __( 'Subscribers', 'morrow-bath-core' ), __( 'Subscribers', 'morrow-bath-core' ), $cap, 'morrow-subscribers', 'morrow_admin_subscribers' );
		add_submenu_page( 'morrow', __( 'Settings', 'morrow-bath-core' ), __( 'Settings', 'morrow-bath-core' ), $cap, 'morrow-settings', 'morrow_admin_settings' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( false !== strpos( (string) $hook, 'morrow' ) || 'index.php' === $hook ) {
			wp_enqueue_style( 'morrow-admin', MORROW_CORE_URL . 'assets/admin.css', array(), MORROW_CORE_VERSION );
		}
	}
);

/* --------------------------------------------------------- data access */

function morrow_admin_query( $entity, $args = array() ) {
	global $wpdb;
	$cfg   = morrow_admin_entities()[ $entity ];
	$table = morrow_table( $cfg['table'] );
	$where = array( '1=1' );
	$vals  = array();
	if ( ! empty( $args['status'] ) && isset( $cfg['statuses'][ $args['status'] ] ) ) {
		$where[] = 'status = %s';
		$vals[]  = $args['status'];
	}
	if ( ! empty( $args['s'] ) ) {
		$like = array();
		foreach ( $cfg['search'] as $col ) {
			$like[] = "$col LIKE %s";
			$vals[] = '%' . $wpdb->esc_like( $args['s'] ) . '%';
		}
		$where[] = '(' . implode( ' OR ', $like ) . ')';
	}
	if ( ! empty( $args['when'] ) && 'consultations' === $entity ) {
		$where[] = 'upcoming' === $args['when'] ? 'consult_date >= %s' : 'consult_date < %s';
		$vals[]  = morrow_today()->format( 'Y-m-d' );
	}
	$order = isset( $args['order'] ) ? $args['order'] : 'id DESC';
	$limit = isset( $args['limit'] ) ? (int) $args['limit'] : 30;
	$off   = isset( $args['offset'] ) ? (int) $args['offset'] : 0;
	$sqlw  = implode( ' AND ', $where );
	$count = "SELECT COUNT(*) FROM {$table} WHERE {$sqlw}";
	$rows  = "SELECT * FROM {$table} WHERE {$sqlw} ORDER BY {$order}" . ( $limit > 0 ? " LIMIT {$off}, {$limit}" : '' );
	// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared
	return array(
		'total' => (int) ( $vals ? $wpdb->get_var( $wpdb->prepare( $count, $vals ) ) : $wpdb->get_var( $count ) ),
		'rows'  => $vals ? $wpdb->get_results( $wpdb->prepare( $rows, $vals ) ) : $wpdb->get_results( $rows ),
	);
	// phpcs:enable
}

function morrow_admin_request() {
	return array(
		'status' => isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '',
		's'      => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
		'when'   => isset( $_GET['when'] ) ? sanitize_key( wp_unslash( $_GET['when'] ) ) : '',
		'paged'  => max( 1, isset( $_GET['paged'] ) ? (int) $_GET['paged'] : 1 ),
	);
}

/* ---------------------------------------------------------- page chrome */

function morrow_admin_header( $entity, $req, $extra_filters = '' ) {
	$cfg  = morrow_admin_entities()[ $entity ];
	$page = 'morrow-' . $entity;
	echo '<div class="wrap morrow-admin"><h1 class="wp-heading-inline">' . esc_html( $cfg['title'] ) . '</h1>';
	echo ' <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=morrow_export&entity=' . $entity ), 'morrow_export_' . $entity ) ) . '">' . esc_html__( 'Export CSV', 'morrow-bath-core' ) . '</a><hr class="wp-header-end">';
	if ( isset( $_GET['updated'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Saved.', 'morrow-bath-core' ) . '</p></div>';
	}
	echo '<ul class="subsubsub">';
	$links = array( '' => __( 'All', 'morrow-bath-core' ) ) + $cfg['statuses'];
	$i     = 0;
	foreach ( $links as $key => $label ) {
		$url = add_query_arg( array_filter( array( 'page' => $page, 'status' => $key, 'when' => $req['when'] ) ), admin_url( 'admin.php' ) );
		echo '<li>' . ( $i++ ? ' | ' : '' ) . '<a href="' . esc_url( $url ) . '"' . ( $req['status'] === $key ? ' class="current"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
	echo '<form class="morrow-search" method="get"><input type="hidden" name="page" value="' . esc_attr( $page ) . '">';
	if ( $req['status'] ) {
		echo '<input type="hidden" name="status" value="' . esc_attr( $req['status'] ) . '">';
	}
	echo $extra_filters; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<input type="search" name="s" value="' . esc_attr( $req['s'] ) . '" placeholder="' . esc_attr__( 'Search…', 'morrow-bath-core' ) . '"> <button class="button">' . esc_html__( 'Filter', 'morrow-bath-core' ) . '</button></form>';
}

function morrow_admin_pagination( $total, $paged, $per = 30 ) {
	$pages = (int) ceil( $total / $per );
	echo '<div class="tablenav bottom"><div class="tablenav-pages"><span class="displaying-num">' . esc_html( sprintf( _n( '%s item', '%s items', $total, 'morrow-bath-core' ), number_format_i18n( $total ) ) ) . '</span>';
	if ( $pages > 1 ) {
		echo ' ' . paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			array(
				'base'    => add_query_arg( 'paged', '%#%' ),
				'format'  => '',
				'current' => $paged,
				'total'   => $pages,
			)
		);
	}
	echo '</div></div>';
}

/** Inline status + note form for one row. */
function morrow_admin_status_form( $entity, $row, $statuses, $with_note = true ) {
	$out  = '<form class="morrow-row-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= wp_nonce_field( 'morrow_admin_update', '_wpnonce', true, false );
	$out .= '<input type="hidden" name="action" value="morrow_admin_update"><input type="hidden" name="entity" value="' . esc_attr( $entity ) . '"><input type="hidden" name="id" value="' . (int) $row->id . '">';
	$out .= '<select name="status">';
	foreach ( $statuses as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( $row->status, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select>';
	if ( $with_note ) {
		$out .= '<textarea name="admin_note" rows="2" placeholder="' . esc_attr__( 'Private note', 'morrow-bath-core' ) . '">' . esc_textarea( (string) $row->admin_note ) . '</textarea>';
	}
	$out .= '<button class="button button-small">' . esc_html__( 'Update', 'morrow-bath-core' ) . '</button></form>';
	return $out;
}

/* --------------------------------------------------------------- pages */

function morrow_admin_overview() {
	global $wpdb;
	$counts   = morrow_admin_counts();
	$c        = morrow_table( 'consultations' );
	$today    = morrow_today()->format( 'Y-m-d' );
	$upcoming = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$c} WHERE consult_date >= %s AND status IN ('pending','confirmed') ORDER BY consult_date, time_slot LIMIT 8", $today ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$subs     = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . morrow_table( 'subscribers' ) . " WHERE status = 'subscribed'" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	$credit   = (float) $wpdb->get_var( 'SELECT COALESCE(SUM(credit_amount),0) FROM ' . morrow_table( 'returns' ) . " WHERE status = 'credited'" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	$empties  = (int) $wpdb->get_var( 'SELECT COALESCE(SUM(pouches),0) FROM ' . morrow_table( 'returns' ) . " WHERE status IN ('received','credited')" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	$sessions = morrow_consult_sessions();
	?>
	<div class="wrap morrow-admin">
		<h1><?php esc_html_e( 'Morrow overview', 'morrow-bath-core' ); ?></h1>
		<div class="morrow-cards">
			<a class="morrow-card" href="<?php echo esc_url( admin_url( 'admin.php?page=morrow-consultations&status=pending' ) ); ?>"><b><?php echo (int) $counts['consultations']; ?></b><span><?php esc_html_e( 'consultations to confirm', 'morrow-bath-core' ); ?></span></a>
			<a class="morrow-card" href="<?php echo esc_url( admin_url( 'admin.php?page=morrow-returns' ) ); ?>"><b><?php echo (int) $counts['returns']; ?></b><span><?php esc_html_e( 'empties returns to action', 'morrow-bath-core' ); ?></span></a>
			<a class="morrow-card" href="<?php echo esc_url( admin_url( 'admin.php?page=morrow-messages&status=new' ) ); ?>"><b><?php echo (int) $counts['messages']; ?></b><span><?php esc_html_e( 'new messages', 'morrow-bath-core' ); ?></span></a>
			<a class="morrow-card" href="<?php echo esc_url( admin_url( 'admin.php?page=morrow-subscribers' ) ); ?>"><b><?php echo (int) $subs; ?></b><span><?php esc_html_e( 'newsletter subscribers', 'morrow-bath-core' ); ?></span></a>
			<div class="morrow-card"><b><?php echo (int) $empties; ?></b><span><?php echo esc_html( sprintf( __( 'empties back in the loop · %s credit issued', 'morrow-bath-core' ), morrow_money( $credit ) ) ); ?></span></div>
		</div>
		<h2><?php esc_html_e( 'Coming up', 'morrow-bath-core' ); ?></h2>
		<?php if ( $upcoming ) : ?>
			<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'When', 'morrow-bath-core' ); ?></th><th><?php esc_html_e( 'Who', 'morrow-bath-core' ); ?></th><th><?php esc_html_e( 'Session', 'morrow-bath-core' ); ?></th><th><?php esc_html_e( 'Status', 'morrow-bath-core' ); ?></th></tr></thead><tbody>
			<?php foreach ( $upcoming as $b ) : ?>
				<tr><td><?php echo esc_html( morrow_date_label( $b->consult_date ) . ' · ' . morrow_slot_label( $b->time_slot ) ); ?></td><td><?php echo esc_html( $b->name ); ?><br><small><?php echo esc_html( $b->email ); ?></small></td><td><?php echo esc_html( isset( $sessions[ $b->session_type ] ) ? $sessions[ $b->session_type ]['label'] : $b->session_type ); ?></td><td><?php echo morrow_status_pill( $b->status, morrow_consult_statuses() ); // phpcs:ignore ?></td></tr>
			<?php endforeach; ?>
			</tbody></table>
		<?php else : ?>
			<p><?php esc_html_e( 'No upcoming consultations.', 'morrow-bath-core' ); ?></p>
		<?php endif; ?>
		<p class="description"><?php esc_html_e( 'Records live in their own tables: wp_morrow_consultations, wp_morrow_returns, wp_morrow_messages and wp_morrow_subscribers.', 'morrow-bath-core' ); ?></p>
	</div>
	<?php
}

function morrow_admin_consultations() {
	$req  = morrow_admin_request();
	$when = '<select name="when"><option value="">' . esc_html__( 'Any date', 'morrow-bath-core' ) . '</option><option value="upcoming"' . selected( $req['when'], 'upcoming', false ) . '>' . esc_html__( 'Upcoming', 'morrow-bath-core' ) . '</option><option value="past"' . selected( $req['when'], 'past', false ) . '>' . esc_html__( 'Past', 'morrow-bath-core' ) . '</option></select> ';
	morrow_admin_header( 'consultations', $req, $when );
	$q        = morrow_admin_query(
		'consultations',
		array_merge(
			$req,
			array(
				'order'  => 'upcoming' === $req['when'] ? 'consult_date ASC, time_slot ASC' : 'consult_date DESC, time_slot DESC',
				'offset' => ( $req['paged'] - 1 ) * 30,
			)
		)
	);
	$sessions = morrow_consult_sessions();
	$modes    = morrow_consult_modes();
	echo '<table class="widefat striped morrow-table"><thead><tr><th>' . esc_html__( 'When', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Customer', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Session', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Their note', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Status', 'morrow-bath-core' ) . '</th></tr></thead><tbody>';
	if ( ! $q['rows'] ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No consultations found.', 'morrow-bath-core' ) . '</td></tr>';
	}
	foreach ( $q['rows'] as $r ) {
		echo '<tr><td><b>' . esc_html( morrow_date_label( $r->consult_date ) ) . '</b><br>' . esc_html( morrow_slot_label( $r->time_slot ) . ' · ' . $r->duration . ' min' ) . '<br><code>' . esc_html( $r->reference ) . '</code></td>';
		echo '<td>' . esc_html( $r->name ) . '<br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a>' . ( $r->phone ? '<br>' . esc_html( $r->phone ) : '' ) . '</td>';
		echo '<td>' . esc_html( isset( $sessions[ $r->session_type ] ) ? $sessions[ $r->session_type ]['label'] : $r->session_type ) . '<br><small>' . esc_html( morrow_money( $r->price ) . ' · ' . ( isset( $modes[ $r->contact_mode ] ) ? $modes[ $r->contact_mode ] : $r->contact_mode ) ) . '</small>' . ( $r->is_gift ? '<br><span class="mb-pill mb-pill-gift">' . esc_html( 'Gift' . ( $r->gift_recipient ? ' for ' . $r->gift_recipient : '' ) ) . '</span>' : '' ) . '</td>';
		echo '<td class="morrow-note">' . esc_html( wp_trim_words( (string) $r->routine_note, 40 ) ) . '</td>';
		echo '<td>' . morrow_admin_status_form( 'consultations', $r, morrow_consult_statuses() ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $q['total'], $req['paged'] );
	echo '<p class="description">' . esc_html__( 'Changing a booking to Confirmed or Cancelled emails the customer.', 'morrow-bath-core' ) . '</p></div>';
}

function morrow_admin_returns() {
	$req = morrow_admin_request();
	morrow_admin_header( 'returns', $req );
	$q       = morrow_admin_query( 'returns', array_merge( $req, array( 'offset' => ( $req['paged'] - 1 ) * 30 ) ) );
	$methods = morrow_return_methods();
	echo '<table class="widefat striped morrow-table"><thead><tr><th>' . esc_html__( 'Return', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Customer', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Empties', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Method', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Credit', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Status', 'morrow-bath-core' ) . '</th></tr></thead><tbody>';
	if ( ! $q['rows'] ) {
		echo '<tr><td colspan="6">' . esc_html__( 'No returns found.', 'morrow-bath-core' ) . '</td></tr>';
	}
	foreach ( $q['rows'] as $r ) {
		$order_link = '';
		if ( $r->order_number && function_exists( 'wc_get_order' ) ) {
			$order      = wc_get_order( (int) $r->order_number );
			$order_link = $order ? '<br><a href="' . esc_url( $order->get_edit_order_url() ) . '">' . esc_html( sprintf( __( 'Order #%s', 'morrow-bath-core' ), $order->get_order_number() ) ) . '</a>' : '<br><small>' . esc_html( sprintf( __( 'Order #%s (not found)', 'morrow-bath-core' ), $r->order_number ) ) . '</small>';
		}
		echo '<tr><td><code>' . esc_html( $r->reference ) . '</code><br><small>' . esc_html( date_i18n( 'j M Y', strtotime( $r->created_at ) ) ) . '</small>' . $order_link . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<td>' . esc_html( $r->name ) . '<br><a href="mailto:' . esc_attr( $r->email ) . '">' . esc_html( $r->email ) . '</a></td>';
		echo '<td><b>' . (int) $r->pouches . '</b><br><small>' . esc_html( str_replace( ',', ', ', $r->items ) ) . '</small></td>';
		echo '<td>' . esc_html( isset( $methods[ $r->method ] ) ? $methods[ $r->method ] : $r->method ) . ( $r->address ? '<br><small class="morrow-note">' . nl2br( esc_html( $r->address ) ) . '</small>' : '' ) . '</td>';
		echo '<td>' . ( $r->coupon_code ? '<code>' . esc_html( strtoupper( $r->coupon_code ) ) . '</code><br>' . esc_html( morrow_money( $r->credit_amount ) ) : esc_html( sprintf( __( '%s when credited', 'morrow-bath-core' ), morrow_money( $r->pouches * (float) morrow_setting( 'pouch_credit' ) ) ) ) ) . '</td>';
		echo '<td>' . morrow_admin_status_form( 'returns', $r, morrow_return_statuses() ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $q['total'], $req['paged'] );
	echo '<p class="description">' . esc_html__( 'Marking a return Credited creates a single-use coupon for the customer’s email and sends it to them.', 'morrow-bath-core' ) . '</p></div>';
}

function morrow_admin_messages() {
	$req = morrow_admin_request();
	morrow_admin_header( 'messages', $req );
	$q      = morrow_admin_query( 'messages', array_merge( $req, array( 'offset' => ( $req['paged'] - 1 ) * 30 ) ) );
	$topics = morrow_contact_topics();
	echo '<table class="widefat striped morrow-table"><thead><tr><th>' . esc_html__( 'From', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Message', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Received', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Status', 'morrow-bath-core' ) . '</th></tr></thead><tbody>';
	if ( ! $q['rows'] ) {
		echo '<tr><td colspan="4">' . esc_html__( 'No messages found.', 'morrow-bath-core' ) . '</td></tr>';
	}
	foreach ( $q['rows'] as $r ) {
		$reply = 'mailto:' . rawurlencode( $r->email ) . '?subject=' . rawurlencode( 'Re: your message to Morrow Bath' );
		echo '<tr' . ( 'new' === $r->status ? ' class="morrow-unread"' : '' ) . '><td><b>' . esc_html( $r->name ) . '</b><br><a href="' . esc_attr( $reply ) . '">' . esc_html( $r->email ) . '</a></td>';
		echo '<td><span class="mb-pill">' . esc_html( isset( $topics[ $r->topic ] ) ? $topics[ $r->topic ] : $r->topic ) . '</span>' . ( $r->order_number ? ' <small>' . esc_html( sprintf( __( 'Order #%s', 'morrow-bath-core' ), $r->order_number ) ) . '</small>' : '' ) . '<div class="morrow-message">' . nl2br( esc_html( $r->message ) ) . '</div></td>';
		echo '<td>' . esc_html( date_i18n( 'j M Y, H:i', strtotime( $r->created_at ) ) ) . '</td>';
		echo '<td>' . morrow_admin_status_form( 'messages', $r, morrow_message_statuses(), false ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $q['total'], $req['paged'] );
	echo '</div>';
}

function morrow_admin_subscribers() {
	$req = morrow_admin_request();
	morrow_admin_header( 'subscribers', $req );
	$q = morrow_admin_query( 'subscribers', array_merge( $req, array( 'offset' => ( $req['paged'] - 1 ) * 30 ) ) );
	echo '<table class="widefat striped morrow-table"><thead><tr><th>' . esc_html__( 'Email', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Name', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Source', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Joined', 'morrow-bath-core' ) . '</th><th>' . esc_html__( 'Status', 'morrow-bath-core' ) . '</th></tr></thead><tbody>';
	if ( ! $q['rows'] ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No subscribers yet.', 'morrow-bath-core' ) . '</td></tr>';
	}
	foreach ( $q['rows'] as $r ) {
		echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( $r->first_name ) . '</td><td>' . esc_html( $r->source ) . '</td><td>' . esc_html( date_i18n( 'j M Y', strtotime( $r->created_at ) ) ) . '</td>';
		echo '<td>' . morrow_admin_status_form( 'subscribers', $r, morrow_subscriber_statuses(), false ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</tbody></table>';
	morrow_admin_pagination( $q['total'], $req['paged'] );
	echo '</div>';
}

function morrow_admin_settings() {
	$s        = morrow_settings();
	$weekdays = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun' );
	?>
	<div class="wrap morrow-admin">
		<h1><?php esc_html_e( 'Morrow settings', 'morrow-bath-core' ); ?></h1>
		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'morrow-bath-core' ); ?></p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['setup'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Store setup finished. Existing content was kept; only missing pieces were added.', 'morrow-bath-core' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'morrow_settings' ); ?>
			<input type="hidden" name="action" value="morrow_settings">
			<h2><?php esc_html_e( 'Refill consultations', 'morrow-bath-core' ); ?></h2>
			<table class="form-table">
				<tr><th><?php esc_html_e( 'Days', 'morrow-bath-core' ); ?></th><td>
					<?php foreach ( $weekdays as $n => $label ) : ?>
						<label style="margin-right:12px"><input type="checkbox" name="consult_days[]" value="<?php echo (int) $n; ?>" <?php checked( in_array( $n, array_map( 'intval', $s['consult_days'] ), true ) ); ?>> <?php echo esc_html( $label ); ?></label>
					<?php endforeach; ?>
				</td></tr>
				<tr><th><label for="mb-slots"><?php esc_html_e( 'Start times', 'morrow-bath-core' ); ?></label></th><td><input id="mb-slots" class="regular-text" name="consult_slots" value="<?php echo esc_attr( implode( ', ', $s['consult_slots'] ) ); ?>"><p class="description"><?php esc_html_e( '24-hour times, comma separated (e.g. 10:00, 11:00, 13:30).', 'morrow-bath-core' ); ?></p></td></tr>
				<tr><th><label for="mb-cap"><?php esc_html_e( 'Bookings per time', 'morrow-bath-core' ); ?></label></th><td><input id="mb-cap" type="number" min="1" max="10" name="consult_capacity" value="<?php echo (int) $s['consult_capacity']; ?>"> <span class="description"><?php esc_html_e( 'How many consultants work at once.', 'morrow-bath-core' ); ?></span></td></tr>
				<tr><th><?php esc_html_e( 'Booking window', 'morrow-bath-core' ); ?></th><td><?php esc_html_e( 'From', 'morrow-bath-core' ); ?> <input type="number" min="0" max="30" name="consult_lead" value="<?php echo (int) $s['consult_lead']; ?>" style="width:70px"> <?php esc_html_e( 'to', 'morrow-bath-core' ); ?> <input type="number" min="1" max="365" name="consult_horizon" value="<?php echo (int) $s['consult_horizon']; ?>" style="width:70px"> <?php esc_html_e( 'days ahead', 'morrow-bath-core' ); ?></td></tr>
				<tr><th><?php esc_html_e( 'Prices', 'morrow-bath-core' ); ?></th><td>
					<?php foreach ( array( 'price_reset' => 'Routine reset', 'price_shelf' => 'Full shelf edit', 'price_gift' => 'Gift session' ) as $key => $label ) : ?>
						<label style="margin-right:14px"><?php echo esc_html( $label ); ?> $<input type="number" min="0" step="0.01" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $s[ $key ] ); ?>" style="width:80px"></label>
					<?php endforeach; ?>
					<p class="description"><?php esc_html_e( '0 shows as “Free”.', 'morrow-bath-core' ); ?></p>
				</td></tr>
			</table>
			<h2><?php esc_html_e( 'Empties returns', 'morrow-bath-core' ); ?></h2>
			<table class="form-table">
				<tr><th><label for="mb-credit"><?php esc_html_e( 'Store credit per empty', 'morrow-bath-core' ); ?></label></th><td>$<input id="mb-credit" type="number" min="0" step="0.05" name="pouch_credit" value="<?php echo esc_attr( $s['pouch_credit'] ); ?>" style="width:80px"></td></tr>
				<tr><th><label for="mb-studio"><?php esc_html_e( 'Studio drop-off address', 'morrow-bath-core' ); ?></label></th><td><input id="mb-studio" class="regular-text" name="studio_address" value="<?php echo esc_attr( $s['studio_address'] ); ?>"></td></tr>
			</table>
			<h2><?php esc_html_e( 'Notifications', 'morrow-bath-core' ); ?></h2>
			<table class="form-table">
				<tr><th><label for="mb-notify"><?php esc_html_e( 'Send staff emails to', 'morrow-bath-core' ); ?></label></th><td><input id="mb-notify" type="email" class="regular-text" name="notify_email" value="<?php echo esc_attr( $s['notify_email'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr>
		<h2><?php esc_html_e( 'Store setup', 'morrow-bath-core' ); ?></h2>
		<p><?php esc_html_e( 'Creates anything missing: categories, starter products with artwork, pages, menus, journal posts, shipping zones, payment methods and the WELCOME10 coupon. Existing content is never overwritten.', 'morrow-bath-core' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'morrow_run_setup' ); ?>
			<input type="hidden" name="action" value="morrow_run_setup">
			<?php submit_button( __( 'Run store setup', 'morrow-bath-core' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/* ------------------------------------------------------------- handlers */

add_action(
	'admin_post_morrow_admin_update',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'morrow-bath-core' ), 403 );
		}
		check_admin_referer( 'morrow_admin_update' );
		$entity = isset( $_POST['entity'] ) ? sanitize_key( wp_unslash( $_POST['entity'] ) ) : '';
		$id     = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
		$note   = isset( $_POST['admin_note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ) ) : null;
		$ents   = morrow_admin_entities();
		if ( ! isset( $ents[ $entity ] ) || ! isset( $ents[ $entity ]['statuses'][ $status ] ) ) {
			wp_die( esc_html__( 'Unknown record.', 'morrow-bath-core' ), 400 );
		}
		if ( 'consultations' === $entity ) {
			morrow_consult_set_status( $id, $status, $note );
		} elseif ( 'returns' === $entity ) {
			morrow_return_set_status( $id, $status, $note );
		} else {
			global $wpdb;
			$data = array( 'status' => $status );
			if ( 'subscribers' === $entity ) {
				$data['updated_at'] = current_time( 'mysql' );
			}
			$wpdb->update( morrow_table( $ents[ $entity ]['table'] ), $data, array( 'id' => $id ) );
		}
		$back = wp_get_raw_referer();
		wp_safe_redirect( add_query_arg( 'updated', 1, $back ? $back : admin_url( 'admin.php?page=morrow-' . $entity ) ) );
		exit;
	}
);

add_action(
	'admin_post_morrow_export',
	function () {
		$entity = isset( $_GET['entity'] ) ? sanitize_key( wp_unslash( $_GET['entity'] ) ) : '';
		$ents   = morrow_admin_entities();
		if ( ! current_user_can( 'manage_woocommerce' ) || ! isset( $ents[ $entity ] ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'morrow-bath-core' ), 403 );
		}
		check_admin_referer( 'morrow_export_' . $entity );
		$q = morrow_admin_query( $entity, array( 'limit' => 0, 'order' => 'id ASC' ) );
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=morrow-' . $entity . '-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out  = fopen( 'php://output', 'w' );
		$cols = $ents[ $entity ]['csv'];
		fputcsv( $out, $cols );
		foreach ( $q['rows'] as $row ) {
			$line = array();
			foreach ( $cols as $col ) {
				$val = isset( $row->$col ) ? (string) $row->$col : '';
				// Neutralise spreadsheet formulas.
				$line[] = preg_match( '/^[=+\-@]/', $val ) ? "'" . $val : $val;
			}
			fputcsv( $out, $line );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		exit;
	}
);

add_action(
	'admin_post_morrow_settings',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'morrow-bath-core' ), 403 );
		}
		check_admin_referer( 'morrow_settings' );
		$d     = morrow_default_settings();
		$days  = isset( $_POST['consult_days'] ) ? array_values( array_filter( array_map( 'intval', (array) wp_unslash( $_POST['consult_days'] ) ), function ( $n ) { return $n >= 1 && $n <= 7; } ) ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$slots = array();
		foreach ( explode( ',', isset( $_POST['consult_slots'] ) ? sanitize_text_field( wp_unslash( $_POST['consult_slots'] ) ) : '' ) as $slot ) {
			$slot = trim( $slot );
			if ( preg_match( '/^([01]?\d|2[0-3]):([0-5]\d)$/', $slot, $m ) ) {
				$slots[] = sprintf( '%02d:%02d', $m[1], $m[2] );
			}
		}
		sort( $slots );
		$num = function ( $key, $min, $max ) use ( $d ) {
			$v = isset( $_POST[ $key ] ) ? (float) $_POST[ $key ] : $d[ $key ]; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return max( $min, min( $max, $v ) );
		};
		update_option(
			'morrow_settings',
			array(
				'consult_days'     => $days ? $days : $d['consult_days'],
				'consult_slots'    => $slots ? array_values( array_unique( $slots ) ) : $d['consult_slots'],
				'consult_capacity' => (int) $num( 'consult_capacity', 1, 10 ),
				'consult_lead'     => (int) $num( 'consult_lead', 0, 30 ),
				'consult_horizon'  => (int) $num( 'consult_horizon', 1, 365 ),
				'price_reset'      => round( $num( 'price_reset', 0, 10000 ), 2 ),
				'price_shelf'      => round( $num( 'price_shelf', 0, 10000 ), 2 ),
				'price_gift'       => round( $num( 'price_gift', 0, 10000 ), 2 ),
				'pouch_credit'     => round( $num( 'pouch_credit', 0, 100 ), 2 ),
				'notify_email'     => isset( $_POST['notify_email'] ) ? sanitize_email( wp_unslash( $_POST['notify_email'] ) ) : '',
				'studio_address'   => isset( $_POST['studio_address'] ) ? sanitize_text_field( wp_unslash( $_POST['studio_address'] ) ) : $d['studio_address'],
			)
		);
		wp_safe_redirect( admin_url( 'admin.php?page=morrow-settings&updated=1' ) );
		exit;
	}
);

add_action(
	'admin_post_morrow_run_setup',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'morrow-bath-core' ), 403 );
		}
		check_admin_referer( 'morrow_run_setup' );
		morrow_core_setup_store();
		wp_safe_redirect( admin_url( 'admin.php?page=morrow-settings&setup=1' ) );
		exit;
	}
);

/* --------------------------------------------------------- dashboard */

add_action(
	'wp_dashboard_setup',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) || get_option( 'morrow_db_version' ) !== MORROW_DB_VERSION ) {
			return;
		}
		wp_add_dashboard_widget(
			'morrow_dashboard',
			__( 'Morrow — to do', 'morrow-bath-core' ),
			function () {
				$c = morrow_admin_counts();
				echo '<ul class="morrow-dash">';
				echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=morrow-consultations&status=pending' ) ) . '"><b>' . (int) $c['consultations'] . '</b> ' . esc_html__( 'consultations to confirm', 'morrow-bath-core' ) . '</a></li>';
				echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=morrow-returns' ) ) . '"><b>' . (int) $c['returns'] . '</b> ' . esc_html__( 'empties returns to action', 'morrow-bath-core' ) . '</a></li>';
				echo '<li><a href="' . esc_url( admin_url( 'admin.php?page=morrow-messages&status=new' ) ) . '"><b>' . (int) $c['messages'] . '</b> ' . esc_html__( 'new messages', 'morrow-bath-core' ) . '</a></li>';
				echo '</ul>';
			}
		);
	}
);
