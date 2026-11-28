<?php
/**
 * wp-admin screens for the custom tables: Hemkind → Messages / Subscribers / Fit profiles,
 * with status workflow, search, pagination and CSV export.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Message statuses.
 *
 * @return array
 */
function hemkind_core_message_statuses() {
	return array(
		'new'      => __( 'New', 'hemkind-core' ),
		'read'     => __( 'Read', 'hemkind-core' ),
		'replied'  => __( 'Replied', 'hemkind-core' ),
		'archived' => __( 'Archived', 'hemkind-core' ),
	);
}

/**
 * Menu.
 */
function hemkind_core_data_menu() {
	global $wpdb;
	$new    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'messages' ) . " WHERE status = 'new'" ); // phpcs:ignore WordPress.DB
	$bubble = $new ? ' <span class="awaiting-mod count-' . $new . '"><span class="pending-count">' . number_format_i18n( $new ) . '</span></span>' : '';

	add_menu_page( __( 'Hemkind', 'hemkind-core' ), __( 'Hemkind', 'hemkind-core' ) . $bubble, 'manage_woocommerce', 'hemkind', 'hemkind_core_messages_page', 'dashicons-heart', 55.6 );
	add_submenu_page( 'hemkind', __( 'Messages', 'hemkind-core' ), __( 'Messages', 'hemkind-core' ) . $bubble, 'manage_woocommerce', 'hemkind', 'hemkind_core_messages_page' );
	add_submenu_page( 'hemkind', __( 'Newsletter subscribers', 'hemkind-core' ), __( 'Subscribers', 'hemkind-core' ), 'manage_woocommerce', 'hemkind-subscribers', 'hemkind_core_subscribers_page' );
	add_submenu_page( 'hemkind', __( 'Fit profiles', 'hemkind-core' ), __( 'Fit profiles', 'hemkind-core' ), 'manage_woocommerce', 'hemkind-fit-profiles', 'hemkind_core_fit_profiles_page' );
	add_submenu_page( 'hemkind', __( 'Store setup', 'hemkind-core' ), __( 'Store setup', 'hemkind-core' ), 'manage_woocommerce', 'tools.php?page=hemkind-setup' );
}
add_action( 'admin_menu', 'hemkind_core_data_menu' );

/**
 * Small pager.
 *
 * @param int    $total    Total rows.
 * @param int    $per_page Per page.
 * @param int    $paged    Current page.
 * @param string $base     Base URL.
 */
function hemkind_core_admin_pager( $total, $per_page, $paged, $base ) {
	$pages = (int) ceil( $total / $per_page );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput
		array(
			'base'    => add_query_arg( 'paged', '%#%', $base ),
			'format'  => '',
			'current' => $paged,
			'total'   => $pages,
		)
	) . '</div></div>';
}

/**
 * Status links (subsubsub).
 *
 * @param array  $statuses slug => label.
 * @param array  $counts   slug => count.
 * @param string $current  Current status.
 * @param string $page     Page slug.
 */
function hemkind_core_admin_status_links( $statuses, $counts, $current, $page ) {
	$links = array( '<a href="' . esc_url( admin_url( 'admin.php?page=' . $page ) ) . '"' . ( '' === $current ? ' class="current"' : '' ) . '>' . esc_html__( 'All', 'hemkind-core' ) . ' <span class="count">(' . (int) array_sum( $counts ) . ')</span></a>' );
	foreach ( $statuses as $slug => $label ) {
		$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=' . $page . '&status=' . $slug ) ) . '"' . ( $current === $slug ? ' class="current"' : '' ) . '>' . esc_html( $label ) . ' <span class="count">(' . (int) ( isset( $counts[ $slug ] ) ? $counts[ $slug ] : 0 ) . ')</span></a>';
	}
	echo '<ul class="subsubsub"><li>' . implode( ' | </li><li>', $links ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* ------------------------------------------------------------------------
 * Messages
 * --------------------------------------------------------------------- */

/**
 * Messages screen (list + single view).
 */
function hemkind_core_messages_page() {
	global $wpdb;
	$table    = hemkind_core_table( 'messages' );
	$statuses = hemkind_core_message_statuses();
	$topics   = hemkind_core_contact_topics();
	$replies  = hemkind_core_contact_reply_options();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$view   = isset( $_GET['view'] ) ? absint( $_GET['view'] ) : 0;
	$status = isset( $_GET['status'] ) && isset( $statuses[ $_GET['status'] ] ) ? sanitize_key( $_GET['status'] ) : '';
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
	$done   = isset( $_GET['done'] ) ? sanitize_key( $_GET['done'] ) : '';
	// phpcs:enable

	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Messages', 'hemkind-core' ) . '</h1>';
	echo ' <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=hemkind_export_messages' ), 'hemkind_export_messages' ) ) . '">' . esc_html__( 'Export CSV', 'hemkind-core' ) . '</a><hr class="wp-header-end">';
	if ( $done ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( 'deleted' === $done ? __( 'Message deleted.', 'hemkind-core' ) : __( 'Message updated.', 'hemkind-core' ) ) . '</p></div>';
	}

	if ( $view ) {
		$msg = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $view ) ); // phpcs:ignore WordPress.DB
		if ( ! $msg ) {
			echo '<p>' . esc_html__( 'Message not found.', 'hemkind-core' ) . '</p></div>';
			return;
		}
		if ( 'new' === $msg->status ) {
			$wpdb->update( $table, array( 'status' => 'read' ), array( 'id' => $msg->id ) ); // phpcs:ignore WordPress.DB
			$msg->status = 'read';
		}
		$order = ( $msg->order_ref && function_exists( 'wc_get_order' ) ) ? wc_get_order( absint( $msg->order_ref ) ) : false;
		echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=hemkind' ) ) . '">&larr; ' . esc_html__( 'All messages', 'hemkind-core' ) . '</a></p>';
		echo '<div class="card" style="max-width:820px">';
		echo '<h2>' . esc_html( isset( $topics[ $msg->topic ] ) ? $topics[ $msg->topic ] : $msg->topic ) . '</h2>';
		echo '<table class="form-table" role="presentation"><tbody>';
		$rows = array(
			__( 'From', 'hemkind-core' )          => esc_html( $msg->name ) . ' &lt;<a href="mailto:' . esc_attr( $msg->email ) . '">' . esc_html( $msg->email ) . '</a>&gt;',
			__( 'Phone', 'hemkind-core' )         => $msg->phone ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $msg->phone ) ) . '">' . esc_html( $msg->phone ) . '</a>' : '—',
			__( 'Reply by', 'hemkind-core' )      => esc_html( isset( $replies[ $msg->reply_by ] ) ? $replies[ $msg->reply_by ] : $msg->reply_by ),
			__( 'Order', 'hemkind-core' )         => $order ? '<a href="' . esc_url( $order->get_edit_order_url() ) . '">#' . esc_html( $order->get_order_number() ) . '</a>' : ( $msg->order_ref ? esc_html( $msg->order_ref ) : '—' ),
			__( 'Customer account', 'hemkind-core' ) => $msg->user_id ? '<a href="' . esc_url( get_edit_user_link( $msg->user_id ) ) . '">' . esc_html__( 'View user', 'hemkind-core' ) . '</a>' : esc_html__( 'Guest', 'hemkind-core' ),
			__( 'Received', 'hemkind-core' )      => esc_html( get_date_from_gmt( $msg->created_at, get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ),
		);
		foreach ( $rows as $label => $value ) {
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $value . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tbody></table>';
		echo '<blockquote style="margin:1em 0;padding:1em 1.25em;background:#f6f7f7;border-left:4px solid #13303A;white-space:pre-wrap">' . esc_html( $msg->message ) . '</blockquote>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">';
		echo '<input type="hidden" name="action" value="hemkind_message_status"><input type="hidden" name="id" value="' . (int) $msg->id . '">';
		wp_nonce_field( 'hemkind_message_' . $msg->id );
		echo '<label for="hk-msg-status">' . esc_html__( 'Status', 'hemkind-core' ) . '</label> <select id="hk-msg-status" name="status">';
		foreach ( $statuses as $slug => $label ) {
			echo '<option value="' . esc_attr( $slug ) . '"' . selected( $msg->status, $slug, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select> ';
		submit_button( __( 'Update', 'hemkind-core' ), 'primary', 'submit', false );
		echo ' <a class="button" href="mailto:' . esc_attr( $msg->email ) . '?subject=' . rawurlencode( 'Re: ' . ( isset( $topics[ $msg->topic ] ) ? $topics[ $msg->topic ] : '' ) ) . '">' . esc_html__( 'Reply by email', 'hemkind-core' ) . '</a>';
		echo ' <button type="submit" name="delete" value="1" class="button-link button-link-delete" onclick="return confirm(\'' . esc_js( __( 'Delete this message permanently?', 'hemkind-core' ) ) . '\')">' . esc_html__( 'Delete', 'hemkind-core' ) . '</button>';
		echo '</form></div></div>';
		return;
	}

	$counts = $wpdb->get_results( "SELECT status, COUNT(*) n FROM {$table} GROUP BY status", OBJECT_K ); // phpcs:ignore WordPress.DB
	hemkind_core_admin_status_links( $statuses, wp_list_pluck( $counts, 'n' ), $status, 'hemkind' );

	$where = 'WHERE 1=1';
	$args  = array();
	if ( $status ) {
		$where .= ' AND status = %s';
		$args[] = $status;
	}
	if ( $search ) {
		$like   = '%' . $wpdb->esc_like( $search ) . '%';
		$where .= ' AND (name LIKE %s OR email LIKE %s OR message LIKE %s OR order_ref LIKE %s)';
		array_push( $args, $like, $like, $like, $like );
	}
	$per   = 30;
	$total = (int) $wpdb->get_var( $args ? $wpdb->prepare( "SELECT COUNT(*) FROM {$table} {$where}", $args ) : "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore WordPress.DB
	$sql   = "SELECT * FROM {$table} {$where} ORDER BY created_at DESC LIMIT %d OFFSET %d";
	$rows  = $wpdb->get_results( $wpdb->prepare( $sql, array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ) ); // phpcs:ignore WordPress.DB

	echo '<form method="get" style="float:right;margin:8px 0"><input type="hidden" name="page" value="hemkind">' . ( $status ? '<input type="hidden" name="status" value="' . esc_attr( $status ) . '">' : '' ) . '<input type="search" name="s" value="' . esc_attr( $search ) . '"> ';
	submit_button( __( 'Search messages', 'hemkind-core' ), '', '', false );
	echo '</form>';

	echo '<table class="widefat striped" style="clear:both"><thead><tr><th>' . esc_html__( 'From', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Topic', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Message', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Reply by', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Status', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Received', 'hemkind-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="6">' . esc_html__( 'No messages yet. They arrive from the Contact page form.', 'hemkind-core' ) . '</td></tr>';
	}
	foreach ( $rows as $row ) {
		$url = admin_url( 'admin.php?page=hemkind&view=' . $row->id );
		printf(
			'<tr%1$s><td><a href="%2$s"><strong>%3$s</strong></a><br><span class="description">%4$s</span></td><td>%5$s</td><td><a href="%2$s">%6$s</a></td><td>%7$s</td><td>%8$s</td><td>%9$s</td></tr>',
			'new' === $row->status ? ' style="font-weight:600"' : '',
			esc_url( $url ),
			esc_html( $row->name ),
			esc_html( $row->email ),
			esc_html( isset( $topics[ $row->topic ] ) ? $topics[ $row->topic ] : $row->topic ),
			esc_html( wp_trim_words( $row->message, 14 ) ),
			esc_html( isset( $replies[ $row->reply_by ] ) ? $replies[ $row->reply_by ] : $row->reply_by ),
			esc_html( isset( $statuses[ $row->status ] ) ? $statuses[ $row->status ] : $row->status ),
			esc_html( get_date_from_gmt( $row->created_at, get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) )
		);
	}
	echo '</tbody></table>';
	hemkind_core_admin_pager( $total, $per, $paged, remove_query_arg( 'paged' ) );
	echo '</div>';
}

/**
 * Update / delete a message.
 */
function hemkind_core_message_status() {
	global $wpdb;
	$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	if ( ! current_user_can( 'manage_woocommerce' ) || ! $id || ! check_admin_referer( 'hemkind_message_' . $id ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$table = hemkind_core_table( 'messages' );
	if ( ! empty( $_POST['delete'] ) ) {
		$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
		wp_safe_redirect( admin_url( 'admin.php?page=hemkind&done=deleted' ) );
		exit;
	}
	$status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
	if ( isset( hemkind_core_message_statuses()[ $status ] ) ) {
		$wpdb->update( $table, array( 'status' => $status ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( admin_url( 'admin.php?page=hemkind&view=' . $id . '&done=updated' ) );
	exit;
}
add_action( 'admin_post_hemkind_message_status', 'hemkind_core_message_status' );

/**
 * Stream a CSV with formula-injection guarding.
 *
 * @param string $filename Filename.
 * @param array  $header   Header row.
 * @param array  $rows     Rows (arrays).
 */
function hemkind_core_send_csv( $filename, $header, $rows ) {
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=' . $filename );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fputcsv( $out, $header );
	foreach ( $rows as $row ) {
		$row = array_map(
			function ( $cell ) {
				$cell = (string) $cell;
				return preg_match( '/^[=+\-@\t\r]/', $cell ) ? "'" . $cell : $cell;
			},
			(array) $row
		);
		fputcsv( $out, $row );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}

/**
 * Export messages.
 */
function hemkind_core_export_messages() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'hemkind_export_messages' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$rows = $wpdb->get_results( 'SELECT id, created_at, name, email, phone, topic, order_ref, reply_by, status, message FROM ' . hemkind_core_table( 'messages' ) . ' ORDER BY created_at DESC', ARRAY_A ); // phpcs:ignore WordPress.DB
	hemkind_core_send_csv( 'hemkind-messages-' . gmdate( 'Y-m-d' ) . '.csv', array( 'id', 'received_utc', 'name', 'email', 'phone', 'topic', 'order', 'reply_by', 'status', 'message' ), $rows );
}
add_action( 'admin_post_hemkind_export_messages', 'hemkind_core_export_messages' );

/* ------------------------------------------------------------------------
 * Subscribers
 * --------------------------------------------------------------------- */

/**
 * Subscribers screen.
 */
function hemkind_core_subscribers_page() {
	global $wpdb;
	$table    = hemkind_core_table( 'subscribers' );
	$statuses = array(
		'subscribed'   => __( 'Subscribed', 'hemkind-core' ),
		'unsubscribed' => __( 'Unsubscribed', 'hemkind-core' ),
	);
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$status = isset( $_GET['status'] ) && isset( $statuses[ $_GET['status'] ] ) ? sanitize_key( $_GET['status'] ) : '';
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
	// phpcs:enable

	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Newsletter subscribers', 'hemkind-core' ) . '</h1>';
	echo ' <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=hemkind_export_subscribers' ), 'hemkind_export' ) ) . '">' . esc_html__( 'Export subscribed (CSV)', 'hemkind-core' ) . '</a><hr class="wp-header-end">';
	/* translators: %s: coupon code */
	echo '<p class="description">' . esc_html( sprintf( __( 'New sign-ups get a welcome email with the first-order code %s. Every email carries a one-click unsubscribe link.', 'hemkind-core' ), hemkind_core_welcome_code() ) ) . '</p>';

	$counts = $wpdb->get_results( "SELECT status, COUNT(*) n FROM {$table} GROUP BY status", OBJECT_K ); // phpcs:ignore WordPress.DB
	hemkind_core_admin_status_links( $statuses, wp_list_pluck( $counts, 'n' ), $status, 'hemkind-subscribers' );

	$where = 'WHERE 1=1';
	$args  = array();
	if ( $status ) {
		$where .= ' AND status = %s';
		$args[] = $status;
	}
	if ( $search ) {
		$where .= ' AND email LIKE %s';
		$args[] = '%' . $wpdb->esc_like( $search ) . '%';
	}
	$per   = 50;
	$total = (int) $wpdb->get_var( $args ? $wpdb->prepare( "SELECT COUNT(*) FROM {$table} {$where}", $args ) : "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore WordPress.DB
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} {$where} ORDER BY created_at DESC LIMIT %d OFFSET %d", array_merge( $args, array( $per, ( $paged - 1 ) * $per ) ) ) ); // phpcs:ignore WordPress.DB

	echo '<form method="get" style="float:right;margin:8px 0"><input type="hidden" name="page" value="hemkind-subscribers"><input type="search" name="s" value="' . esc_attr( $search ) . '"> ';
	submit_button( __( 'Search', 'hemkind-core' ), '', '', false );
	echo '</form>';
	echo '<table class="widefat striped" style="clear:both"><thead><tr><th>' . esc_html__( 'Email', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Status', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Source', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Signed up', 'hemkind-core' ) . '</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No sign-ups yet.', 'hemkind-core' ) . '</td></tr>';
	}
	foreach ( $rows as $row ) {
		$act = 'subscribed' === $row->status ? 'unsubscribe' : 'delete';
		printf(
			'<tr><td>%1$s%2$s</td><td>%3$s</td><td>%4$s</td><td>%5$s</td><td><a class="%6$s" href="%7$s">%8$s</a></td></tr>',
			esc_html( $row->email ),
			$row->user_id ? ' <a href="' . esc_url( get_edit_user_link( $row->user_id ) ) . '" class="description">(' . esc_html__( 'customer', 'hemkind-core' ) . ')</a>' : '',
			esc_html( isset( $statuses[ $row->status ] ) ? $statuses[ $row->status ] : $row->status ),
			esc_html( ucfirst( $row->source ) ),
			esc_html( get_date_from_gmt( $row->created_at, get_option( 'date_format' ) ) ),
			'delete' === $act ? 'button-link-delete' : '',
			esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=hemkind_subscriber_' . $act . '&id=' . $row->id ), 'hemkind_subscriber_' . $row->id ) ),
			esc_html( 'delete' === $act ? __( 'Delete', 'hemkind-core' ) : __( 'Unsubscribe', 'hemkind-core' ) )
		);
	}
	echo '</tbody></table>';
	hemkind_core_admin_pager( $total, $per, $paged, remove_query_arg( 'paged' ) );
	echo '</div>';
}

/**
 * Unsubscribe / delete from admin.
 */
function hemkind_core_subscriber_admin_action() {
	global $wpdb;
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! current_user_can( 'manage_woocommerce' ) || ! $id || ! check_admin_referer( 'hemkind_subscriber_' . $id ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$table = hemkind_core_table( 'subscribers' );
	if ( 'admin_post_hemkind_subscriber_delete' === current_action() ) {
		$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
	} else {
		$wpdb->update( $table, array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql', true ) ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( admin_url( 'admin.php?page=hemkind-subscribers' ) );
	exit;
}
add_action( 'admin_post_hemkind_subscriber_unsubscribe', 'hemkind_core_subscriber_admin_action' );
add_action( 'admin_post_hemkind_subscriber_delete', 'hemkind_core_subscriber_admin_action' );

/**
 * CSV export of active subscribers.
 */
function hemkind_core_newsletter_export() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'hemkind_export' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	$rows = $wpdb->get_results( 'SELECT email, source, created_at FROM ' . hemkind_core_table( 'subscribers' ) . " WHERE status = 'subscribed' ORDER BY created_at DESC", ARRAY_A ); // phpcs:ignore WordPress.DB
	hemkind_core_send_csv( 'hemkind-subscribers-' . gmdate( 'Y-m-d' ) . '.csv', array( 'email', 'source', 'signed_up_utc' ), $rows );
}
add_action( 'admin_post_hemkind_export_subscribers', 'hemkind_core_newsletter_export' );

/* ------------------------------------------------------------------------
 * Fit profiles
 * --------------------------------------------------------------------- */

/**
 * Fit profiles screen (read-only overview for the fit team).
 */
function hemkind_core_fit_profiles_page() {
	global $wpdb;
	$table = hemkind_core_table( 'fit_profiles' );
	$paged = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$per   = 40;
	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT f.*, u.display_name, u.user_email FROM {$table} f LEFT JOIN {$wpdb->users} u ON u.ID = f.user_id ORDER BY f.updated_at DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ) ); // phpcs:ignore WordPress.DB
	$needs = get_terms( array( 'taxonomy' => 'hk_need', 'hide_empty' => false, 'fields' => 'id=>slug' ) );
	$names = get_terms( array( 'taxonomy' => 'hk_need', 'hide_empty' => false, 'fields' => 'id=>name' ) );
	$map   = ( is_wp_error( $needs ) || is_wp_error( $names ) ) ? array() : array_combine( array_values( $needs ), array_values( $names ) );
	$rels  = hemkind_core_fit_relationships();

	echo '<div class="wrap"><h1>' . esc_html__( 'Fit profiles', 'hemkind-core' ) . '</h1>';
	echo '<p class="description">' . esc_html__( 'Profiles customers save under My Account → Fit profiles. Use them to prepare for fit calls and to see which needs your customers shop for.', 'hemkind-core' ) . '</p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Profile', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Account', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Needs', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Sizes (top / bottom / shoe)', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Seated', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Notes', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Updated', 'hemkind-core' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="7">' . esc_html__( 'No fit profiles yet.', 'hemkind-core' ) . '</td></tr>';
	}
	foreach ( $rows as $row ) {
		$labels = array();
		foreach ( array_filter( explode( ',', $row->needs ) ) as $slug ) {
			$labels[] = isset( $map[ $slug ] ) ? $map[ $slug ] : $slug;
		}
		printf(
			'<tr><td><strong>%1$s</strong><br><span class="description">%2$s</span></td><td><a href="%3$s">%4$s</a><br><span class="description">%5$s</span></td><td>%6$s</td><td>%7$s</td><td>%8$s</td><td>%9$s</td><td>%10$s</td></tr>',
			esc_html( $row->label ),
			esc_html( isset( $rels[ $row->relationship ] ) ? $rels[ $row->relationship ] : '' ),
			esc_url( get_edit_user_link( $row->user_id ) ),
			esc_html( $row->display_name ? $row->display_name : '#' . $row->user_id ),
			esc_html( $row->user_email ),
			esc_html( implode( ', ', $labels ) ),
			esc_html( implode( ' / ', array( $row->size_top ? strtoupper( $row->size_top ) : '–', $row->size_bottom ? strtoupper( $row->size_bottom ) : '–', $row->size_shoe ? strtoupper( $row->size_shoe ) : '–' ) ) ),
			$row->seated ? '✓' : '',
			esc_html( wp_trim_words( (string) $row->notes, 12 ) ),
			esc_html( get_date_from_gmt( $row->updated_at, get_option( 'date_format' ) ) )
		);
	}
	echo '</tbody></table>';
	hemkind_core_admin_pager( $total, $per, $paged, remove_query_arg( 'paged' ) );
	echo '</div>';
}

/**
 * Add the new data to the existing dashboard widget.
 */
function hemkind_core_dashboard_data_counts() {
	global $wpdb;
	$new  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'messages' ) . " WHERE status = 'new'" ); // phpcs:ignore WordPress.DB
	$subs = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'subscribers' ) . " WHERE status = 'subscribed'" ); // phpcs:ignore WordPress.DB
	$fit  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'fit_profiles' ) ); // phpcs:ignore WordPress.DB
	echo '<p style="margin-top:12px;padding-top:10px;border-top:1px solid #eee">';
	/* translators: 1: new messages, 2: subscribers, 3: fit profiles */
	echo wp_kses_post( sprintf( __( '<a href="%1$s">%2$d new messages</a> · <a href="%3$s">%4$d subscribers</a> · <a href="%5$s">%6$d fit profiles</a>', 'hemkind-core' ), esc_url( admin_url( 'admin.php?page=hemkind&status=new' ) ), $new, esc_url( admin_url( 'admin.php?page=hemkind-subscribers' ) ), $subs, esc_url( admin_url( 'admin.php?page=hemkind-fit-profiles' ) ), $fit ) );
	echo '</p>';
}
add_action( 'hemkind_core_dashboard_widget_after', 'hemkind_core_dashboard_data_counts' );
