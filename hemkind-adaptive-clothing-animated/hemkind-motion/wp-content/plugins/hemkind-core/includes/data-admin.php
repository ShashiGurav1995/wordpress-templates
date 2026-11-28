<?php
/**
 * wp-admin → Hemkind: Messages and Newsletter subscribers (custom tables), with status changes and CSV export.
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
		'new'     => __( 'New', 'hemkind-core' ),
		'replied' => __( 'Replied', 'hemkind-core' ),
		'closed'  => __( 'Closed', 'hemkind-core' ),
	);
}

/**
 * Menu.
 */
function hemkind_core_data_menu() {
	global $wpdb;
	$new    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'messages' ) . " WHERE status = 'new'" ); // phpcs:ignore WordPress.DB
	$bubble = $new ? ' <span class="awaiting-mod"><span class="pending-count">' . number_format_i18n( $new ) . '</span></span>' : '';
	add_menu_page( __( 'Hemkind', 'hemkind-core' ), __( 'Hemkind', 'hemkind-core' ) . $bubble, 'manage_woocommerce', 'hemkind-messages', 'hemkind_core_messages_page', 'dashicons-heart', 57 );
	add_submenu_page( 'hemkind-messages', __( 'Messages', 'hemkind-core' ), __( 'Messages', 'hemkind-core' ) . $bubble, 'manage_woocommerce', 'hemkind-messages', 'hemkind_core_messages_page' );
	add_submenu_page( 'hemkind-messages', __( 'Newsletter subscribers', 'hemkind-core' ), __( 'Subscribers', 'hemkind-core' ), 'manage_woocommerce', 'hemkind-subscribers', 'hemkind_core_subscribers_page' );
	add_submenu_page( 'hemkind-messages', __( 'Hemkind setup', 'hemkind-core' ), __( 'Setup', 'hemkind-core' ), 'manage_woocommerce', 'tools.php?page=hemkind-setup' );
}
add_action( 'admin_menu', 'hemkind_core_data_menu' );

/**
 * Handle message actions (status change, delete) and CSV export.
 */
function hemkind_core_messages_action() {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'hemkind_message_action' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'hemkind-core' ) );
	}
	global $wpdb;
	$table = hemkind_core_table( 'messages' );
	$do    = isset( $_REQUEST['do'] ) ? sanitize_key( wp_unslash( $_REQUEST['do'] ) ) : '';
	$id    = isset( $_REQUEST['id'] ) ? absint( $_REQUEST['id'] ) : 0;

	if ( 'export' === $do ) {
		$rows = $wpdb->get_results( "SELECT id, created_at, name, email, phone, topic, order_ref, preferred_contact, status, message FROM {$table} ORDER BY id DESC", ARRAY_A ); // phpcs:ignore WordPress.DB
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=hemkind-messages-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fputcsv( $out, array( 'id', 'created_utc', 'name', 'email', 'phone', 'topic', 'order', 'reply_by', 'status', 'message' ) );
		foreach ( (array) $rows as $row ) {
			foreach ( $row as $k => $v ) {
				$row[ $k ] = preg_match( '/^[=+\-@]/', (string) $v ) ? "'" . $v : $v;
			}
			fputcsv( $out, array_values( $row ) );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
	if ( $id && 'delete' === $do ) {
		$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
		$id = 0;
	} elseif ( $id && array_key_exists( $do, hemkind_core_message_statuses() ) ) {
		$wpdb->update( $table, array( 'status' => $do ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
	}
	wp_safe_redirect( admin_url( 'admin.php?page=hemkind-messages' . ( $id ? '&view=' . $id : '' ) . '&done=1' ) );
	exit;
}
add_action( 'admin_post_hemkind_message_action', 'hemkind_core_messages_action' );

/**
 * Action URL helper.
 *
 * @param string $do Action.
 * @param int    $id Row.
 * @return string
 */
function hemkind_core_message_url( $do, $id = 0 ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=hemkind_message_action&do=' . $do . ( $id ? '&id=' . $id : '' ) ), 'hemkind_message_action' );
}

/**
 * Messages screen (list or single).
 */
function hemkind_core_messages_page() {
	global $wpdb;
	$table    = hemkind_core_table( 'messages' );
	$statuses = hemkind_core_message_statuses();
	$topics   = hemkind_core_contact_topics();
	$methods  = hemkind_core_contact_methods();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$view   = isset( $_GET['view'] ) ? absint( $_GET['view'] ) : 0;
	$filter = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
	// phpcs:enable

	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Customer messages', 'hemkind-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( hemkind_core_message_url( 'export' ) ) . '">' . esc_html__( 'Export CSV', 'hemkind-core' ) . '</a><hr class="wp-header-end">';

	if ( $view ) {
		$m = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $view ) ); // phpcs:ignore WordPress.DB
		if ( ! $m ) {
			echo '<p>' . esc_html__( 'Message not found.', 'hemkind-core' ) . '</p></div>';
			return;
		}
		echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=hemkind-messages' ) ) . '">&larr; ' . esc_html__( 'All messages', 'hemkind-core' ) . '</a></p>';
		echo '<table class="form-table" role="presentation"><tbody>';
		$rows = array(
			__( 'Received', 'hemkind-core' ) => esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $m->created_at . ' UTC' ) ) ),
			__( 'From', 'hemkind-core' )     => esc_html( $m->name ) . ' &lt;<a href="mailto:' . esc_attr( $m->email ) . '">' . esc_html( $m->email ) . '</a>&gt;' . ( $m->user_id ? ' · <a href="' . esc_url( get_edit_user_link( $m->user_id ) ) . '">' . esc_html__( 'customer account', 'hemkind-core' ) . '</a>' : '' ),
			__( 'Phone', 'hemkind-core' )    => esc_html( $m->phone ? $m->phone : '—' ),
			__( 'Topic', 'hemkind-core' )    => esc_html( isset( $topics[ $m->topic ] ) ? $topics[ $m->topic ] : $m->topic ),
			__( 'Reply by', 'hemkind-core' ) => esc_html( isset( $methods[ $m->preferred_contact ] ) ? $methods[ $m->preferred_contact ] : $m->preferred_contact ),
			__( 'Order', 'hemkind-core' )    => $m->order_ref ? ( wc_get_order( absint( $m->order_ref ) ) ? '<a href="' . esc_url( wc_get_order( absint( $m->order_ref ) )->get_edit_order_url() ) . '">#' . esc_html( $m->order_ref ) . '</a>' : esc_html( $m->order_ref ) ) : '—',
			__( 'Status', 'hemkind-core' )   => esc_html( isset( $statuses[ $m->status ] ) ? $statuses[ $m->status ] : $m->status ),
			__( 'Message', 'hemkind-core' )  => nl2br( esc_html( $m->message ) ),
		);
		foreach ( $rows as $label => $html ) {
			echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $html ) . '</td></tr>';
		}
		echo '</tbody></table><p>';
		echo '<a class="button button-primary" href="mailto:' . esc_attr( $m->email ) . '?subject=' . rawurlencode( 'Re: your message to ' . get_bloginfo( 'name' ) ) . '">' . esc_html__( 'Reply by email', 'hemkind-core' ) . '</a> ';
		foreach ( $statuses as $key => $label ) {
			if ( $key !== $m->status ) {
				/* translators: %s: status */
				echo '<a class="button" href="' . esc_url( hemkind_core_message_url( $key, (int) $m->id ) ) . '">' . esc_html( sprintf( __( 'Mark %s', 'hemkind-core' ), strtolower( $label ) ) ) . '</a> ';
			}
		}
		echo '<a class="button button-link-delete" href="' . esc_url( hemkind_core_message_url( 'delete', (int) $m->id ) ) . '" onclick="return confirm(\'' . esc_js( __( 'Delete this message permanently?', 'hemkind-core' ) ) . '\')">' . esc_html__( 'Delete', 'hemkind-core' ) . '</a></p></div>';
		return;
	}

	$per   = 30;
	$where = array_key_exists( $filter, $statuses ) ? $wpdb->prepare( 'WHERE status = %s', $filter ) : '';
	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore WordPress.DB
	$list  = $wpdb->get_results( $wpdb->prepare( "SELECT id, created_at, name, email, topic, status, LEFT(message, 120) AS excerpt FROM {$table} {$where} ORDER BY id DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ) ); // phpcs:ignore WordPress.DB

	echo '<ul class="subsubsub"><li><a href="' . esc_url( admin_url( 'admin.php?page=hemkind-messages' ) ) . '"' . ( '' === $filter ? ' class="current"' : '' ) . '>' . esc_html__( 'All', 'hemkind-core' ) . '</a></li>';
	foreach ( $statuses as $key => $label ) {
		$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $key ) ); // phpcs:ignore WordPress.DB
		echo ' | <li><a href="' . esc_url( admin_url( 'admin.php?page=hemkind-messages&status=' . $key ) ) . '"' . ( $filter === $key ? ' class="current"' : '' ) . '>' . esc_html( $label ) . ' <span class="count">(' . esc_html( number_format_i18n( $count ) ) . ')</span></a></li>';
	}
	echo '</ul><table class="widefat striped"><thead><tr><th>' . esc_html__( 'From', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Topic', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Message', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Status', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Received', 'hemkind-core' ) . '</th></tr></thead><tbody>';
	if ( ! $list ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No messages yet. The contact form is on the Contact page ([hemkind_contact]).', 'hemkind-core' ) . '</td></tr>';
	}
	foreach ( (array) $list as $m ) {
		$url = admin_url( 'admin.php?page=hemkind-messages&view=' . $m->id );
		printf(
			'<tr><td><a href="%1$s"><strong>%2$s</strong></a><br>%3$s</td><td>%4$s</td><td>%5$s</td><td>%6$s</td><td>%7$s</td></tr>',
			esc_url( $url ),
			esc_html( $m->name ),
			esc_html( $m->email ),
			esc_html( isset( $topics[ $m->topic ] ) ? $topics[ $m->topic ] : $m->topic ),
			esc_html( $m->excerpt ),
			'new' === $m->status ? '<strong style="color:#b45309">' . esc_html( $statuses['new'] ) . '</strong>' : esc_html( isset( $statuses[ $m->status ] ) ? $statuses[ $m->status ] : $m->status ),
			esc_html( wp_date( get_option( 'date_format' ), strtotime( $m->created_at . ' UTC' ) ) )
		);
	}
	echo '</tbody></table>';
	hemkind_core_admin_pager( $total, $per, $paged );
	echo '</div>';
}

/**
 * Subscribers screen.
 */
function hemkind_core_subscribers_page() {
	global $wpdb;
	$table = hemkind_core_table( 'subscribers' );
	// phpcs:disable WordPress.Security.NonceVerification
	if ( isset( $_POST['hk_sub_do'], $_POST['hk_sub_id'] ) && check_admin_referer( 'hemkind_sub_action' ) ) {
		$id = absint( $_POST['hk_sub_id'] );
		$do = sanitize_key( wp_unslash( $_POST['hk_sub_do'] ) );
		if ( 'delete' === $do ) {
			$wpdb->delete( $table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
		} elseif ( 'unsubscribe' === $do ) {
			$wpdb->update( $table, array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql', true ) ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
		} elseif ( 'resubscribe' === $do ) {
			$wpdb->update( $table, array( 'status' => 'subscribed', 'unsubscribed_at' => null ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB
		}
	}
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$paged  = max( 1, isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 );
	// phpcs:enable
	$per    = 50;
	$where  = $search ? $wpdb->prepare( 'WHERE email LIKE %s', '%' . $wpdb->esc_like( $search ) . '%' ) : '';
	$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} {$where}" ); // phpcs:ignore WordPress.DB
	$active = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE status = 'subscribed'" ); // phpcs:ignore WordPress.DB
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} {$where} ORDER BY id DESC LIMIT %d OFFSET %d", $per, ( $paged - 1 ) * $per ) ); // phpcs:ignore WordPress.DB

	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Newsletter subscribers', 'hemkind-core' ) . '</h1> <a class="page-title-action" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=hemkind_export_subscribers' ), 'hemkind_export' ) ) . '">' . esc_html__( 'Export CSV', 'hemkind-core' ) . '</a><hr class="wp-header-end">';
	/* translators: 1: active count, 2: welcome code */
	echo '<p>' . esc_html( sprintf( __( '%1$s active subscribers. New sign-ups receive the code %2$s by email.', 'hemkind-core' ), number_format_i18n( $active ), hemkind_core_welcome_code() ) ) . '</p>';
	echo '<form method="get"><input type="hidden" name="page" value="hemkind-subscribers"><p class="search-box"><input type="search" name="s" value="' . esc_attr( $search ) . '"> <button class="button">' . esc_html__( 'Search', 'hemkind-core' ) . '</button></p></form>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Email', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Source', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Status', 'hemkind-core' ) . '</th><th>' . esc_html__( 'Signed up', 'hemkind-core' ) . '</th><th></th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No sign-ups yet.', 'hemkind-core' ) . '</td></tr>';
	}
	foreach ( (array) $rows as $r ) {
		$toggle = 'subscribed' === $r->status ? 'unsubscribe' : 'resubscribe';
		echo '<tr><td>' . esc_html( $r->email ) . ( $r->user_id ? ' <a href="' . esc_url( get_edit_user_link( $r->user_id ) ) . '">(' . esc_html__( 'customer', 'hemkind-core' ) . ')</a>' : '' ) . '</td><td>' . esc_html( $r->source ) . '</td><td>' . esc_html( $r->status ) . '</td><td>' . esc_html( wp_date( get_option( 'date_format' ), strtotime( $r->created_at . ' UTC' ) ) ) . '</td><td><form method="post" style="display:inline">';
		wp_nonce_field( 'hemkind_sub_action' );
		echo '<input type="hidden" name="hk_sub_id" value="' . esc_attr( $r->id ) . '"><button class="button-link" name="hk_sub_do" value="' . esc_attr( $toggle ) . '">' . esc_html( 'unsubscribe' === $toggle ? __( 'Unsubscribe', 'hemkind-core' ) : __( 'Resubscribe', 'hemkind-core' ) ) . '</button> · <button class="button-link button-link-delete" name="hk_sub_do" value="delete" onclick="return confirm(\'' . esc_js( __( 'Delete permanently?', 'hemkind-core' ) ) . '\')">' . esc_html__( 'Delete', 'hemkind-core' ) . '</button></form></td></tr>';
	}
	echo '</tbody></table>';
	hemkind_core_admin_pager( $total, $per, $paged );
	echo '</div>';
}

/**
 * Simple pager.
 *
 * @param int $total Rows.
 * @param int $per   Per page.
 * @param int $paged Current page.
 */
function hemkind_core_admin_pager( $total, $per, $paged ) {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post(
		paginate_links(
			array(
				'base'    => add_query_arg( 'paged', '%#%' ),
				'format'  => '',
				'current' => $paged,
				'total'   => $pages,
			)
		)
	) . '</div></div>';
}

/**
 * Add messages/subscribers to the existing dashboard widget.
 */
function hemkind_core_dashboard_data_rows() {
	global $wpdb;
	$new  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'messages' ) . " WHERE status = 'new'" ); // phpcs:ignore WordPress.DB
	$subs = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . hemkind_core_table( 'subscribers' ) . " WHERE status = 'subscribed'" ); // phpcs:ignore WordPress.DB
	printf( '<ul><li><a href="%s"><strong>%s</strong> %s</a></li><li><a href="%s"><strong>%s</strong> %s</a></li></ul>', esc_url( admin_url( 'admin.php?page=hemkind-messages&status=new' ) ), esc_html( number_format_i18n( $new ) ), esc_html__( 'new customer messages', 'hemkind-core' ), esc_url( admin_url( 'admin.php?page=hemkind-subscribers' ) ), esc_html( number_format_i18n( $subs ) ), esc_html__( 'newsletter subscribers', 'hemkind-core' ) );
}

/**
 * Register a small second widget.
 */
function hemkind_core_dashboard_data_widget() {
	wp_add_dashboard_widget( 'hemkind_inbox', __( 'Hemkind inbox', 'hemkind-core' ), 'hemkind_core_dashboard_data_rows' );
}
add_action( 'wp_dashboard_setup', 'hemkind_core_dashboard_data_widget' );
