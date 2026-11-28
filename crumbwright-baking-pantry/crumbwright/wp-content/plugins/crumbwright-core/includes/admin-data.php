<?php
/**
 * Admin screens for the custom tables: Crumbwright → Messages / Subscribers.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu.
 */
function crumbwright_core_data_menu() {
	$new    = crumbwright_core_count_messages( 'new' );
	$bubble = $new ? ' <span class="awaiting-mod count-' . $new . '"><span class="pending-count">' . number_format_i18n( $new ) . '</span></span>' : '';
	add_menu_page( __( 'Crumbwright', 'crumbwright-core' ), __( 'Crumbwright', 'crumbwright-core' ) . $bubble, 'manage_woocommerce', 'crumbwright-messages', 'crumbwright_core_messages_page', 'dashicons-carrot', 56 );
	add_submenu_page( 'crumbwright-messages', __( 'Messages', 'crumbwright-core' ), __( 'Messages', 'crumbwright-core' ) . $bubble, 'manage_woocommerce', 'crumbwright-messages', 'crumbwright_core_messages_page' );
	add_submenu_page( 'crumbwright-messages', __( 'Subscribers', 'crumbwright-core' ), __( 'Subscribers', 'crumbwright-core' ), 'manage_woocommerce', 'crumbwright-subscribers', 'crumbwright_core_subscribers_page' );
	add_submenu_page( 'crumbwright-messages', __( 'Store setup', 'crumbwright-core' ), __( 'Store setup', 'crumbwright-core' ), 'manage_options', 'tools.php?page=crumbwright-setup' );
}
add_action( 'admin_menu', 'crumbwright_core_data_menu' );

/**
 * Shared list query.
 *
 * @param string $table   Table key.
 * @param array  $search  Columns to search.
 * @param array  $status  Allowed statuses.
 * @return array rows, total, page, pages, s, status
 */
function crumbwright_core_data_query( $table, $search, $status ) {
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification
	$s      = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$st     = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
	$page   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	// phpcs:enable
	$st     = in_array( $st, $status, true ) ? $st : '';
	$name   = crumbwright_core_table( $table );
	$where  = array( '1=1' );
	$params = array();
	if ( $st ) {
		$where[]  = 'status = %s';
		$params[] = $st;
	}
	if ( '' !== $s ) {
		$like  = '%' . $wpdb->esc_like( $s ) . '%';
		$parts = array();
		foreach ( $search as $col ) {
			$parts[]  = "{$col} LIKE %s";
			$params[] = $like;
		}
		$where[] = '(' . implode( ' OR ', $parts ) . ')';
	}
	$sql_where = implode( ' AND ', $where );
	$per       = 25;
	$count_sql = "SELECT COUNT(*) FROM {$name} WHERE {$sql_where}";
	$total     = (int) ( $params ? $wpdb->get_var( $wpdb->prepare( $count_sql, $params ) ) : $wpdb->get_var( $count_sql ) ); // phpcs:ignore WordPress.DB
	$rows_sql  = "SELECT * FROM {$name} WHERE {$sql_where} ORDER BY id DESC LIMIT %d OFFSET %d";
	$rows      = $wpdb->get_results( $wpdb->prepare( $rows_sql, array_merge( $params, array( $per, ( $page - 1 ) * $per ) ) ) ); // phpcs:ignore WordPress.DB
	return array(
		'rows'   => $rows,
		'total'  => $total,
		'page'   => $page,
		'pages'  => max( 1, (int) ceil( $total / $per ) ),
		's'      => $s,
		'status' => $st,
	);
}

/**
 * Status links + search box.
 *
 * @param string $slug     Admin page slug.
 * @param array  $statuses status => label.
 * @param array  $q        Query result.
 * @param string $count_fn Count function.
 */
function crumbwright_core_data_toolbar( $slug, $statuses, $q, $count_fn ) {
	$base  = admin_url( 'admin.php?page=' . $slug );
	$links = array( '<a href="' . esc_url( $base ) . '"' . ( '' === $q['status'] ? ' class="current"' : '' ) . '>' . esc_html__( 'All', 'crumbwright-core' ) . ' <span class="count">(' . (int) call_user_func( $count_fn, '' ) . ')</span></a>' );
	foreach ( $statuses as $key => $label ) {
		$links[] = '<a href="' . esc_url( add_query_arg( 'status', $key, $base ) ) . '"' . ( $key === $q['status'] ? ' class="current"' : '' ) . '>' . esc_html( $label ) . ' <span class="count">(' . (int) call_user_func( $count_fn, $key ) . ')</span></a>';
	}
	echo '<ul class="subsubsub"><li>' . implode( ' | </li><li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form method="get" class="search-form" style="float:right;margin:8px 0">
		<input type="hidden" name="page" value="<?php echo esc_attr( $slug ); ?>">
		<?php if ( $q['status'] ) : ?>
			<input type="hidden" name="status" value="<?php echo esc_attr( $q['status'] ); ?>">
		<?php endif; ?>
		<input type="search" name="s" value="<?php echo esc_attr( $q['s'] ); ?>">
		<?php submit_button( __( 'Search', 'crumbwright-core' ), '', '', false ); ?>
	</form>
	<br class="clear">
	<?php
}

/**
 * Pagination links.
 *
 * @param array $q Query result.
 */
function crumbwright_core_data_pagination( $q ) {
	if ( $q['pages'] < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">';
	echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'base'    => add_query_arg( 'paged', '%#%' ),
			'format'  => '',
			'current' => $q['page'],
			'total'   => $q['pages'],
		)
	);
	echo '</div></div>';
}

/**
 * Row action URL.
 *
 * @param string $what   Action.
 * @param int    $id     Row id.
 * @param string $table  Table key.
 * @return string
 */
function crumbwright_core_data_action_url( $what, $id, $table ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=crumbwright_data&table=' . $table . '&do=' . $what . '&id=' . (int) $id ), 'crumbwright_data_' . $table . '_' . (int) $id );
}

/**
 * Messages page.
 */
function crumbwright_core_messages_page() {
	$statuses = array(
		'new'      => __( 'New', 'crumbwright-core' ),
		'read'     => __( 'Read', 'crumbwright-core' ),
		'replied'  => __( 'Replied', 'crumbwright-core' ),
		'archived' => __( 'Archived', 'crumbwright-core' ),
	);
	$q        = crumbwright_core_data_query( 'messages', array( 'name', 'email', 'message', 'order_ref' ), array_keys( $statuses ) );
	$topics   = crumbwright_core_contact_topics();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Messages', 'crumbwright-core' ); ?></h1>
		<?php crumbwright_core_data_notice(); ?>
		<?php crumbwright_core_data_toolbar( 'crumbwright-messages', $statuses, $q, 'crumbwright_core_count_messages' ); ?>
		<table class="widefat striped cw-data">
			<thead><tr>
				<th style="width:150px"><?php esc_html_e( 'Received', 'crumbwright-core' ); ?></th>
				<th style="width:220px"><?php esc_html_e( 'From', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Message', 'crumbwright-core' ); ?></th>
				<th style="width:90px"><?php esc_html_e( 'Status', 'crumbwright-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $q['rows'] ) : ?>
				<tr><td colspan="4"><?php esc_html_e( 'No messages yet. They arrive from the Contact page form.', 'crumbwright-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $q['rows'] as $row ) : ?>
				<?php
				$reply = 'mailto:' . rawurlencode( $row->email ) . '?subject=' . rawurlencode( 'Re: ' . ( isset( $topics[ $row->topic ] ) ? $topics[ $row->topic ] : $row->topic ) . ' — Crumbwright' );
				$order = $row->order_ref && function_exists( 'wc_get_order' ) ? wc_get_order( absint( $row->order_ref ) ) : false;
				?>
				<tr<?php echo 'new' === $row->status ? ' style="font-weight:600"' : ''; ?>>
					<td><?php echo esc_html( mysql2date( 'M j, Y g:i a', $row->created_at ) ); ?></td>
					<td><?php echo esc_html( $row->name ); ?><br><a href="<?php echo esc_url( 'mailto:' . $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
					<td>
						<strong><?php echo esc_html( isset( $topics[ $row->topic ] ) ? $topics[ $row->topic ] : $row->topic ); ?></strong>
						<?php if ( $row->order_ref ) : ?>
							· <?php echo $order ? '<a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $row->order_ref ) . '</a>' : '#' . esc_html( $row->order_ref ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<div style="font-weight:400;white-space:pre-wrap;margin:4px 0"><?php echo esc_html( $row->message ); ?></div>
						<div class="row-actions visible">
							<a href="<?php echo esc_url( $reply ); ?>"><?php esc_html_e( 'Reply by email', 'crumbwright-core' ); ?></a>
							<?php foreach ( array( 'read', 'replied', 'archived' ) as $to ) : ?>
								<?php if ( $to !== $row->status ) : ?>
									| <a href="<?php echo esc_url( crumbwright_core_data_action_url( $to, $row->id, 'messages' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: status */ __( 'Mark %s', 'crumbwright-core' ), strtolower( $statuses[ $to ] ) ) ); ?></a>
								<?php endif; ?>
							<?php endforeach; ?>
							| <span class="trash"><a href="<?php echo esc_url( crumbwright_core_data_action_url( 'delete', $row->id, 'messages' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this message permanently?', 'crumbwright-core' ) ); ?>')"><?php esc_html_e( 'Delete', 'crumbwright-core' ); ?></a></span>
						</div>
					</td>
					<td><?php echo esc_html( isset( $statuses[ $row->status ] ) ? $statuses[ $row->status ] : $row->status ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php crumbwright_core_data_pagination( $q ); ?>
	</div>
	<?php
}

/**
 * Subscribers page.
 */
function crumbwright_core_subscribers_page() {
	$statuses = array(
		'subscribed'   => __( 'Subscribed', 'crumbwright-core' ),
		'unsubscribed' => __( 'Unsubscribed', 'crumbwright-core' ),
	);
	$q        = crumbwright_core_data_query( 'subscribers', array( 'email', 'interest' ), array_keys( $statuses ) );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Newsletter subscribers', 'crumbwright-core' ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=crumbwright_export_subscribers' ), 'crumbwright_export' ) ); ?>"><?php esc_html_e( 'Download CSV', 'crumbwright-core' ); ?></a>
		<hr class="wp-header-end">
		<?php crumbwright_core_data_notice(); ?>
		<?php crumbwright_core_data_toolbar( 'crumbwright-subscribers', $statuses, $q, 'crumbwright_core_count_subscribers' ); ?>
		<table class="widefat striped cw-data">
			<thead><tr>
				<th><?php esc_html_e( 'Email', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Bakes mostly', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Signed up from', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Date', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Status', 'crumbwright-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $q['rows'] ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No subscribers yet. Sign-ups come from the home page and footer newsletter forms.', 'crumbwright-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $q['rows'] as $row ) : ?>
				<tr>
					<td>
						<a href="<?php echo esc_url( 'mailto:' . $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a>
						<div class="row-actions">
							<?php if ( 'subscribed' === $row->status ) : ?>
								<a href="<?php echo esc_url( crumbwright_core_data_action_url( 'unsubscribed', $row->id, 'subscribers' ) ); ?>"><?php esc_html_e( 'Unsubscribe', 'crumbwright-core' ); ?></a>
							<?php else : ?>
								<a href="<?php echo esc_url( crumbwright_core_data_action_url( 'subscribed', $row->id, 'subscribers' ) ); ?>"><?php esc_html_e( 'Re-subscribe', 'crumbwright-core' ); ?></a>
							<?php endif; ?>
							| <span class="trash"><a href="<?php echo esc_url( crumbwright_core_data_action_url( 'delete', $row->id, 'subscribers' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this subscriber permanently?', 'crumbwright-core' ) ); ?>')"><?php esc_html_e( 'Delete', 'crumbwright-core' ); ?></a></span>
						</div>
					</td>
					<td><?php echo esc_html( $row->interest ? $row->interest : '—' ); ?></td>
					<td><?php echo esc_html( $row->source ? $row->source : '—' ); ?></td>
					<td><?php echo esc_html( mysql2date( 'M j, Y', $row->created_at ) ); ?></td>
					<td><?php echo esc_html( isset( $statuses[ $row->status ] ) ? $statuses[ $row->status ] : $row->status ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php crumbwright_core_data_pagination( $q ); ?>
	</div>
	<?php
}

/**
 * "Updated" notice after a row action.
 */
function crumbwright_core_data_notice() {
	if ( isset( $_GET['cw_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Updated.', 'crumbwright-core' ) . '</p></div>';
	}
}

/**
 * Row actions handler.
 */
function crumbwright_core_data_action() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'crumbwright-core' ) );
	}
	$table = isset( $_GET['table'] ) && 'subscribers' === $_GET['table'] ? 'subscribers' : 'messages';
	$id    = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	$do    = isset( $_GET['do'] ) ? sanitize_key( wp_unslash( $_GET['do'] ) ) : '';
	check_admin_referer( 'crumbwright_data_' . $table . '_' . $id );
	$allowed = 'messages' === $table ? array( 'new', 'read', 'replied', 'archived' ) : array( 'subscribed', 'unsubscribed' );
	$name    = crumbwright_core_table( $table );
	if ( 'delete' === $do ) {
		$wpdb->delete( $name, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	} elseif ( in_array( $do, $allowed, true ) ) {
		$data = array( 'status' => $do );
		if ( 'subscribers' === $table ) {
			$data['updated_at'] = current_time( 'mysql' );
		}
		$wpdb->update( $name, $data, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	$back = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=crumbwright-' . $table );
	wp_safe_redirect( add_query_arg( 'cw_done', 1, $back ) );
	exit;
}
add_action( 'admin_post_crumbwright_data', 'crumbwright_core_data_action' );
