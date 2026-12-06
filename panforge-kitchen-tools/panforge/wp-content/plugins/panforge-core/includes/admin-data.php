<?php
/**
 * Admin screens for the custom tables: Panforge → Messages / Subscribers.
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu.
 */
function panforge_core_data_menu() {
	$new    = panforge_core_count_messages( 'new' );
	$bubble = $new ? ' <span class="awaiting-mod count-' . $new . '"><span class="pending-count">' . number_format_i18n( $new ) . '</span></span>' : '';
	add_menu_page( __( 'Panforge', 'panforge-core' ), __( 'Panforge', 'panforge-core' ) . $bubble, 'manage_woocommerce', 'panforge-messages', 'panforge_core_messages_page', 'dashicons-carrot', 56 );
	add_submenu_page( 'panforge-messages', __( 'Messages', 'panforge-core' ), __( 'Messages', 'panforge-core' ) . $bubble, 'manage_woocommerce', 'panforge-messages', 'panforge_core_messages_page' );
	add_submenu_page( 'panforge-messages', __( 'Subscribers', 'panforge-core' ), __( 'Subscribers', 'panforge-core' ), 'manage_woocommerce', 'panforge-subscribers', 'panforge_core_subscribers_page' );
	add_submenu_page( 'panforge-messages', __( 'Store setup', 'panforge-core' ), __( 'Store setup', 'panforge-core' ), 'manage_options', 'tools.php?page=panforge-setup' );
}
add_action( 'admin_menu', 'panforge_core_data_menu' );

/**
 * Shared list query.
 *
 * @param string $table   Table key.
 * @param array  $search  Columns to search.
 * @param array  $status  Allowed statuses.
 * @return array rows, total, page, pages, s, status
 */
function panforge_core_data_query( $table, $search, $status ) {
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification
	$s      = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$st     = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
	$page   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	// phpcs:enable
	$st     = in_array( $st, $status, true ) ? $st : '';
	$name   = panforge_core_table( $table );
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
function panforge_core_data_toolbar( $slug, $statuses, $q, $count_fn ) {
	$base  = admin_url( 'admin.php?page=' . $slug );
	$links = array( '<a href="' . esc_url( $base ) . '"' . ( '' === $q['status'] ? ' class="current"' : '' ) . '>' . esc_html__( 'All', 'panforge-core' ) . ' <span class="count">(' . (int) call_user_func( $count_fn, '' ) . ')</span></a>' );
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
		<?php submit_button( __( 'Search', 'panforge-core' ), '', '', false ); ?>
	</form>
	<br class="clear">
	<?php
}

/**
 * Pagination links.
 *
 * @param array $q Query result.
 */
function panforge_core_data_pagination( $q ) {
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
function panforge_core_data_action_url( $what, $id, $table ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=panforge_data&table=' . $table . '&do=' . $what . '&id=' . (int) $id ), 'panforge_data_' . $table . '_' . (int) $id );
}

/**
 * Messages page.
 */
function panforge_core_messages_page() {
	$statuses = array(
		'new'      => __( 'New', 'panforge-core' ),
		'read'     => __( 'Read', 'panforge-core' ),
		'replied'  => __( 'Replied', 'panforge-core' ),
		'archived' => __( 'Archived', 'panforge-core' ),
	);
	$q        = panforge_core_data_query( 'messages', array( 'name', 'email', 'message', 'order_ref' ), array_keys( $statuses ) );
	$topics   = panforge_core_contact_topics();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Messages', 'panforge-core' ); ?></h1>
		<?php panforge_core_data_notice(); ?>
		<?php panforge_core_data_toolbar( 'panforge-messages', $statuses, $q, 'panforge_core_count_messages' ); ?>
		<table class="widefat striped pf-data">
			<thead><tr>
				<th style="width:150px"><?php esc_html_e( 'Received', 'panforge-core' ); ?></th>
				<th style="width:220px"><?php esc_html_e( 'From', 'panforge-core' ); ?></th>
				<th><?php esc_html_e( 'Message', 'panforge-core' ); ?></th>
				<th style="width:90px"><?php esc_html_e( 'Status', 'panforge-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $q['rows'] ) : ?>
				<tr><td colspan="4"><?php esc_html_e( 'No messages yet. They arrive from the Contact page form.', 'panforge-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $q['rows'] as $row ) : ?>
				<?php
				$reply = 'mailto:' . rawurlencode( $row->email ) . '?subject=' . rawurlencode( 'Re: ' . ( isset( $topics[ $row->topic ] ) ? $topics[ $row->topic ] : $row->topic ) . ' — Panforge' );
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
							<a href="<?php echo esc_url( $reply ); ?>"><?php esc_html_e( 'Reply by email', 'panforge-core' ); ?></a>
							<?php foreach ( array( 'read', 'replied', 'archived' ) as $to ) : ?>
								<?php if ( $to !== $row->status ) : ?>
									| <a href="<?php echo esc_url( panforge_core_data_action_url( $to, $row->id, 'messages' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: status */ __( 'Mark %s', 'panforge-core' ), strtolower( $statuses[ $to ] ) ) ); ?></a>
								<?php endif; ?>
							<?php endforeach; ?>
							| <span class="trash"><a href="<?php echo esc_url( panforge_core_data_action_url( 'delete', $row->id, 'messages' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this message permanently?', 'panforge-core' ) ); ?>')"><?php esc_html_e( 'Delete', 'panforge-core' ); ?></a></span>
						</div>
					</td>
					<td><?php echo esc_html( isset( $statuses[ $row->status ] ) ? $statuses[ $row->status ] : $row->status ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php panforge_core_data_pagination( $q ); ?>
	</div>
	<?php
}

/**
 * Subscribers page.
 */
function panforge_core_subscribers_page() {
	$statuses = array(
		'subscribed'   => __( 'Subscribed', 'panforge-core' ),
		'unsubscribed' => __( 'Unsubscribed', 'panforge-core' ),
	);
	$q        = panforge_core_data_query( 'subscribers', array( 'email', 'interest' ), array_keys( $statuses ) );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Newsletter subscribers', 'panforge-core' ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=panforge_export_subscribers' ), 'panforge_export' ) ); ?>"><?php esc_html_e( 'Download CSV', 'panforge-core' ); ?></a>
		<hr class="wp-header-end">
		<?php panforge_core_data_notice(); ?>
		<?php panforge_core_data_toolbar( 'panforge-subscribers', $statuses, $q, 'panforge_core_count_subscribers' ); ?>
		<table class="widefat striped pf-data">
			<thead><tr>
				<th><?php esc_html_e( 'Email', 'panforge-core' ); ?></th>
				<th><?php esc_html_e( 'Cooks mostly', 'panforge-core' ); ?></th>
				<th><?php esc_html_e( 'Signed up from', 'panforge-core' ); ?></th>
				<th><?php esc_html_e( 'Date', 'panforge-core' ); ?></th>
				<th><?php esc_html_e( 'Status', 'panforge-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $q['rows'] ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No subscribers yet. Sign-ups come from the home page and footer newsletter forms.', 'panforge-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $q['rows'] as $row ) : ?>
				<tr>
					<td>
						<a href="<?php echo esc_url( 'mailto:' . $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a>
						<div class="row-actions">
							<?php if ( 'subscribed' === $row->status ) : ?>
								<a href="<?php echo esc_url( panforge_core_data_action_url( 'unsubscribed', $row->id, 'subscribers' ) ); ?>"><?php esc_html_e( 'Unsubscribe', 'panforge-core' ); ?></a>
							<?php else : ?>
								<a href="<?php echo esc_url( panforge_core_data_action_url( 'subscribed', $row->id, 'subscribers' ) ); ?>"><?php esc_html_e( 'Re-subscribe', 'panforge-core' ); ?></a>
							<?php endif; ?>
							| <span class="trash"><a href="<?php echo esc_url( panforge_core_data_action_url( 'delete', $row->id, 'subscribers' ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Delete this subscriber permanently?', 'panforge-core' ) ); ?>')"><?php esc_html_e( 'Delete', 'panforge-core' ); ?></a></span>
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
		<?php panforge_core_data_pagination( $q ); ?>
	</div>
	<?php
}

/**
 * "Updated" notice after a row action.
 */
function panforge_core_data_notice() {
	if ( isset( $_GET['pf_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Updated.', 'panforge-core' ) . '</p></div>';
	}
}

/**
 * Row actions handler.
 */
function panforge_core_data_action() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'panforge-core' ) );
	}
	$table = isset( $_GET['table'] ) && 'subscribers' === $_GET['table'] ? 'subscribers' : 'messages';
	$id    = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	$do    = isset( $_GET['do'] ) ? sanitize_key( wp_unslash( $_GET['do'] ) ) : '';
	check_admin_referer( 'panforge_data_' . $table . '_' . $id );
	$allowed = 'messages' === $table ? array( 'new', 'read', 'replied', 'archived' ) : array( 'subscribed', 'unsubscribed' );
	$name    = panforge_core_table( $table );
	if ( 'delete' === $do ) {
		$wpdb->delete( $name, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	} elseif ( in_array( $do, $allowed, true ) ) {
		$data = array( 'status' => $do );
		if ( 'subscribers' === $table ) {
			$data['updated_at'] = current_time( 'mysql' );
		}
		$wpdb->update( $name, $data, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	$back = wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=panforge-' . $table );
	wp_safe_redirect( add_query_arg( 'pf_done', 1, $back ) );
	exit;
}
add_action( 'admin_post_panforge_data', 'panforge_core_data_action' );
