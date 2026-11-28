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
	$new   = crumbwright_core_count( 'messages', 'new' );
	$badge = $new ? ' <span class="awaiting-mod count-' . (int) $new . '"><span class="pending-count">' . (int) $new . '</span></span>' : '';
	add_menu_page( __( 'Crumbwright', 'crumbwright-core' ), __( 'Crumbwright', 'crumbwright-core' ) . $badge, 'manage_woocommerce', 'crumbwright-messages', 'crumbwright_core_messages_page', 'dashicons-carrot', 56 );
	add_submenu_page( 'crumbwright-messages', __( 'Customer messages', 'crumbwright-core' ), __( 'Messages', 'crumbwright-core' ) . $badge, 'manage_woocommerce', 'crumbwright-messages', 'crumbwright_core_messages_page' );
	add_submenu_page( 'crumbwright-messages', __( 'Newsletter subscribers', 'crumbwright-core' ), __( 'Subscribers', 'crumbwright-core' ), 'manage_woocommerce', 'crumbwright-subscribers', 'crumbwright_core_subscribers_page' );
	add_submenu_page( 'crumbwright-messages', __( 'Bookings', 'crumbwright-core' ), __( 'Bookings', 'crumbwright-core' ), 'edit_posts', 'edit.php?post_type=cw_booking' );
	add_submenu_page( 'crumbwright-messages', __( 'Crumbwright Setup', 'crumbwright-core' ), __( 'Setup', 'crumbwright-core' ), 'manage_options', 'tools.php?page=crumbwright-setup' );
}
add_action( 'admin_menu', 'crumbwright_core_data_menu' );

/**
 * Row actions (GET links with nonces) for both screens.
 */
function crumbwright_core_data_actions() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( empty( $_GET['cw_do'] ) || empty( $_GET['page'] ) || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$page = sanitize_key( wp_unslash( $_GET['page'] ) );
	$do   = sanitize_key( wp_unslash( $_GET['cw_do'] ) );
	$id   = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	// phpcs:enable
	if ( ! in_array( $page, array( 'crumbwright-messages', 'crumbwright-subscribers' ), true ) || ! $id ) {
		return;
	}
	check_admin_referer( 'cw_data_' . $do . '_' . $id );
	global $wpdb;
	if ( 'crumbwright-messages' === $page ) {
		$table = crumbwright_core_table( 'messages' );
		$map   = array(
			'read'    => 'read',
			'replied' => 'replied',
			'unread'  => 'new',
		);
		if ( isset( $map[ $do ] ) ) {
			$wpdb->update( $table, array( 'status' => $map[ $do ] ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		} elseif ( 'delete' === $do ) {
			$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	} else {
		$table = crumbwright_core_table( 'subscribers' );
		if ( 'unsubscribe' === $do || 'resubscribe' === $do ) {
			$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$table,
				array(
					'status'     => 'unsubscribe' === $do ? 'unsubscribed' : 'subscribed',
					'updated_at' => current_time( 'mysql' ),
				),
				array( 'id' => $id )
			);
		} elseif ( 'delete' === $do ) {
			$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		}
	}
	wp_safe_redirect( remove_query_arg( array( 'cw_do', 'id', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'crumbwright_core_data_actions' );

/**
 * Nonced action link.
 *
 * @param string $page  Page slug.
 * @param string $do    Action.
 * @param int    $id    Row id.
 * @param string $label Label.
 * @param string $extra Extra attributes.
 * @return string
 */
function crumbwright_core_data_link( $page, $do, $id, $label, $extra = '' ) {
	$url = wp_nonce_url(
		add_query_arg(
			array(
				'page'  => $page,
				'cw_do' => $do,
				'id'    => $id,
			),
			admin_url( 'admin.php' )
		),
		'cw_data_' . $do . '_' . $id
	);
	return '<a href="' . esc_url( $url ) . '"' . $extra . '>' . esc_html( $label ) . '</a>';
}

/**
 * Status filter links.
 *
 * @param string $page    Page slug.
 * @param string $which   Table key.
 * @param array  $labels  status => label.
 * @param string $current Current status.
 */
function crumbwright_core_status_links( $page, $which, $labels, $current ) {
	$links = array();
	$all   = crumbwright_core_count( $which );
	/* translators: %d: count */
	$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=' . $page ) ) . '"' . ( '' === $current ? ' class="current"' : '' ) . '>' . esc_html( sprintf( __( 'All (%d)', 'crumbwright-core' ), $all ) ) . '</a>';
	foreach ( $labels as $key => $label ) {
		$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=' . $page . '&status=' . $key ) ) . '"' . ( $current === $key ? ' class="current"' : '' ) . '>' . esc_html( $label ) . ' (' . (int) crumbwright_core_count( $which, $key ) . ')</a>';
	}
	echo '<ul class="subsubsub"><li>' . implode( ' | </li><li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Messages inbox.
 */
function crumbwright_core_messages_page() {
	global $wpdb;
	$labels = array(
		'new'     => __( 'Unread', 'crumbwright-core' ),
		'read'    => __( 'Read', 'crumbwright-core' ),
		'replied' => __( 'Replied', 'crumbwright-core' ),
	);
	$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$status = isset( $labels[ $status ] ) ? $status : '';
	$paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$per    = 20;
	$table  = crumbwright_core_table( 'messages' );
	$where  = $status ? $wpdb->prepare( 'WHERE status = %s', $status ) : '';
	$rows   = $wpdb->get_results( "SELECT * FROM {$table} {$where} ORDER BY created_at DESC LIMIT " . (int) $per . " OFFSET " . (int) ( ( $paged - 1 ) * $per ) ); // phpcs:ignore WordPress.DB
	$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore WordPress.DB
	$topics = crumbwright_core_contact_topics();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Customer messages', 'crumbwright-core' ); ?></h1>
		<p><?php esc_html_e( 'Everything sent through the Contact page form. Reply by email, then mark the message as replied.', 'crumbwright-core' ); ?></p>
		<?php crumbwright_core_status_links( 'crumbwright-messages', 'messages', $labels, $status ); ?>
		<table class="widefat striped" style="clear:both">
			<thead><tr>
				<th style="width:150px"><?php esc_html_e( 'Received', 'crumbwright-core' ); ?></th>
				<th style="width:200px"><?php esc_html_e( 'From', 'crumbwright-core' ); ?></th>
				<th style="width:170px"><?php esc_html_e( 'Topic', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Message', 'crumbwright-core' ); ?></th>
				<th style="width:90px"><?php esc_html_e( 'Status', 'crumbwright-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No messages yet.', 'crumbwright-core' ); ?></td></tr>
			<?php endif; ?>
			<?php
			foreach ( $rows as $m ) :
				$order_link = '';
				if ( $m->order_ref && function_exists( 'wc_get_order' ) ) {
					$order = wc_get_order( absint( ltrim( $m->order_ref, '#' ) ) );
					if ( $order ) {
						$order_link = ' · <a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $order->get_order_number() ) . '</a>';
					}
				}
				$subject = rawurlencode( 'Re: ' . ( isset( $topics[ $m->topic ] ) ? $topics[ $m->topic ] : $m->topic ) );
				?>
				<tr<?php echo 'new' === $m->status ? ' style="font-weight:600"' : ''; ?>>
					<td><?php echo esc_html( mysql2date( get_option( 'date_format' ) . ' H:i', $m->created_at ) ); ?></td>
					<td><?php echo esc_html( $m->name ); ?><br><a href="mailto:<?php echo esc_attr( $m->email ); ?>?subject=<?php echo esc_attr( $subject ); ?>"><?php echo esc_html( $m->email ); ?></a></td>
					<td><?php echo esc_html( isset( $topics[ $m->topic ] ) ? $topics[ $m->topic ] : $m->topic ); ?><?php echo $m->order_ref ? ( $order_link ? $order_link : ' · ' . esc_html( $m->order_ref ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
					<td style="font-weight:400">
						<?php echo nl2br( esc_html( $m->message ) ); ?>
						<div class="row-actions visible">
							<?php
							$acts = array();
							if ( 'new' === $m->status ) {
								$acts[] = crumbwright_core_data_link( 'crumbwright-messages', 'read', $m->id, __( 'Mark read', 'crumbwright-core' ) );
							} else {
								$acts[] = crumbwright_core_data_link( 'crumbwright-messages', 'unread', $m->id, __( 'Mark unread', 'crumbwright-core' ) );
							}
							if ( 'replied' !== $m->status ) {
								$acts[] = crumbwright_core_data_link( 'crumbwright-messages', 'replied', $m->id, __( 'Mark replied', 'crumbwright-core' ) );
							}
							$acts[] = '<span class="trash">' . crumbwright_core_data_link( 'crumbwright-messages', 'delete', $m->id, __( 'Delete', 'crumbwright-core' ), ' onclick="return confirm(\'' . esc_js( __( 'Delete this message?', 'crumbwright-core' ) ) . '\')"' ) . '</span>';
							echo implode( ' | ', $acts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					</td>
					<td><?php echo esc_html( isset( $labels[ $m->status ] ) ? $labels[ $m->status ] : $m->status ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php crumbwright_core_pager( $total, $per, $paged ); ?>
	</div>
	<?php
}

/**
 * Simple pager.
 *
 * @param int $total Total rows.
 * @param int $per   Per page.
 * @param int $paged Current page.
 */
function crumbwright_core_pager( $total, $per, $paged ) {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'base'    => add_query_arg( 'paged', '%#%' ),
			'format'  => '',
			'current' => $paged,
			'total'   => $pages,
		)
	) . '</div></div>';
}

/**
 * Subscribers screen (with manual add).
 */
function crumbwright_core_subscribers_page() {
	global $wpdb;
	$notice = '';
	if ( isset( $_POST['cw_add_sub'] ) && check_admin_referer( 'cw_add_sub' ) ) {
		$email = isset( $_POST['cw_sub_email'] ) ? sanitize_email( wp_unslash( $_POST['cw_sub_email'] ) ) : '';
		if ( is_email( $email ) ) {
			crumbwright_core_add_subscriber( $email, '', 'admin' );
			$notice = __( 'Subscriber saved.', 'crumbwright-core' );
		} else {
			$notice = __( 'That email address is not valid.', 'crumbwright-core' );
		}
	}
	$labels = array(
		'subscribed'   => __( 'Subscribed', 'crumbwright-core' ),
		'unsubscribed' => __( 'Unsubscribed', 'crumbwright-core' ),
	);
	$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$status = isset( $labels[ $status ] ) ? $status : '';
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
	$per    = 50;
	$table  = crumbwright_core_table( 'subscribers' );
	$conds  = array();
	if ( $status ) {
		$conds[] = $wpdb->prepare( 'status = %s', $status );
	}
	if ( $search ) {
		$conds[] = $wpdb->prepare( 'email LIKE %s', '%' . $wpdb->esc_like( $search ) . '%' );
	}
	$where = $conds ? 'WHERE ' . implode( ' AND ', $conds ) : '';
	$rows  = $wpdb->get_results( "SELECT * FROM {$table} {$where} ORDER BY created_at DESC LIMIT " . (int) $per . " OFFSET " . (int) ( ( $paged - 1 ) * $per ) ); // phpcs:ignore WordPress.DB
	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore WordPress.DB
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Newsletter subscribers', 'crumbwright-core' ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=crumbwright_export_subscribers' ), 'crumbwright_export' ) ); ?>"><?php esc_html_e( 'Export CSV', 'crumbwright-core' ); ?></a>
		<hr class="wp-header-end">
		<?php if ( $notice ) : ?>
			<div class="notice notice-info is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<form method="post" style="margin:12px 0">
			<?php wp_nonce_field( 'cw_add_sub' ); ?>
			<label for="cw-sub-email" class="screen-reader-text"><?php esc_html_e( 'Email', 'crumbwright-core' ); ?></label>
			<input id="cw-sub-email" type="email" name="cw_sub_email" placeholder="baker@example.com" required>
			<button class="button" name="cw_add_sub" value="1"><?php esc_html_e( 'Add subscriber', 'crumbwright-core' ); ?></button>
		</form>
		<?php crumbwright_core_status_links( 'crumbwright-subscribers', 'subscribers', $labels, $status ); ?>
		<form method="get" style="float:right">
			<input type="hidden" name="page" value="crumbwright-subscribers">
			<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search email', 'crumbwright-core' ); ?>">
			<button class="button"><?php esc_html_e( 'Search', 'crumbwright-core' ); ?></button>
		</form>
		<table class="widefat striped" style="clear:both">
			<thead><tr>
				<th><?php esc_html_e( 'Email', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Bakes mostly', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Source', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Status', 'crumbwright-core' ); ?></th>
				<th><?php esc_html_e( 'Joined', 'crumbwright-core' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( ! $rows ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No subscribers found.', 'crumbwright-core' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $rows as $r ) : ?>
				<tr>
					<td>
						<strong><?php echo esc_html( $r->email ); ?></strong>
						<div class="row-actions visible">
							<?php
							echo 'subscribed' === $r->status // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								? crumbwright_core_data_link( 'crumbwright-subscribers', 'unsubscribe', $r->id, __( 'Unsubscribe', 'crumbwright-core' ) )
								: crumbwright_core_data_link( 'crumbwright-subscribers', 'resubscribe', $r->id, __( 'Resubscribe', 'crumbwright-core' ) );
							echo ' | <span class="trash">' . crumbwright_core_data_link( 'crumbwright-subscribers', 'delete', $r->id, __( 'Delete', 'crumbwright-core' ), ' onclick="return confirm(\'' . esc_js( __( 'Delete this subscriber?', 'crumbwright-core' ) ) . '\')"' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					</td>
					<td><?php echo esc_html( $r->interest ? $r->interest : '—' ); ?></td>
					<td><?php echo esc_html( $r->source ); ?></td>
					<td><?php echo esc_html( isset( $labels[ $r->status ] ) ? $labels[ $r->status ] : $r->status ); ?></td>
					<td><?php echo esc_html( mysql2date( get_option( 'date_format' ), $r->created_at ) ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php crumbwright_core_pager( $total, $per, $paged ); ?>
	</div>
	<?php
}
