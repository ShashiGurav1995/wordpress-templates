<?php
/**
 * Admin screens: Fableboard → Bookings / Messages / Subscribers / Settings, plus a dashboard widget.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_admin_cap() {
	return current_user_can( 'manage_woocommerce' ) ? 'manage_woocommerce' : 'manage_options';
}

function fableboard_admin_menu() {
	$cap     = fableboard_admin_cap();
	$pending = fableboard_count_bookings( array( 'status' => 'pending' ) );
	$new     = fableboard_count_messages( 'new' );
	$bubble  = ( $pending + $new ) ? ' <span class="awaiting-mod"><span class="pending-count">' . (int) ( $pending + $new ) . '</span></span>' : '';

	add_menu_page( __( 'Fableboard', 'fableboard' ), __( 'Fableboard', 'fableboard' ) . $bubble, $cap, 'fableboard-bookings', 'fableboard_admin_bookings_page', 'dashicons-games', 56 );
	add_submenu_page( 'fableboard-bookings', __( 'Game Table bookings', 'fableboard' ), __( 'Bookings', 'fableboard' ) . ( $pending ? ' <span class="awaiting-mod">' . (int) $pending . '</span>' : '' ), $cap, 'fableboard-bookings', 'fableboard_admin_bookings_page' );
	add_submenu_page( 'fableboard-bookings', __( 'Messages', 'fableboard' ), __( 'Messages', 'fableboard' ) . ( $new ? ' <span class="awaiting-mod">' . (int) $new . '</span>' : '' ), $cap, 'fableboard-messages', 'fableboard_admin_messages_page' );
	add_submenu_page( 'fableboard-bookings', __( 'Newsletter subscribers', 'fableboard' ), __( 'Subscribers', 'fableboard' ), $cap, 'fableboard-subscribers', 'fableboard_admin_subscribers_page' );
	add_submenu_page( 'fableboard-bookings', __( 'Fableboard settings', 'fableboard' ), __( 'Settings', 'fableboard' ), 'manage_options', 'fableboard-settings', 'fableboard_admin_settings_page' );
}
add_action( 'admin_menu', 'fableboard_admin_menu' );

function fableboard_admin_styles() {
	$screen = get_current_screen();
	if ( ! $screen || ( false === strpos( $screen->id, 'fableboard' ) && 'dashboard' !== $screen->id ) ) {
		return;
	}
	echo '<style>
	.fb-admin .subsubsub{margin-bottom:8px}.fb-admin .fb-filters{display:flex;gap:8px;align-items:center;margin:8px 0 12px;flex-wrap:wrap}
	.fb-status{display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;background:#f0f0f1}
	.fb-status--pending,.fb-status--new{background:#fcf0c3;color:#6b4e00}.fb-status--confirmed,.fb-status--replied,.fb-status--subscribed{background:#d7f0dd;color:#14532d}
	.fb-status--cancelled,.fb-status--unsubscribed{background:#f8d7da;color:#842029}.fb-status--completed,.fb-status--read,.fb-status--archived{background:#e5e7eb;color:#374151}
	.fb-admin td .row-actions{left:0}.fb-admin .fb-actions-inline form{display:inline}.fb-admin .fb-actions-inline .button{margin:0 4px 4px 0}
	.fb-msg{white-space:pre-wrap;max-width:640px}.fb-card{background:#fff;border:1px solid #dcdcde;padding:16px 20px;max-width:900px;margin-top:12px}
	.fb-card table th{text-align:left;width:160px;padding:6px 10px 6px 0;vertical-align:top}.fb-dash ul{margin:0}.fb-dash li{display:flex;justify-content:space-between;border-bottom:1px solid #f0f0f1;padding:6px 0}
	.fb-stats{display:flex;gap:10px;margin-bottom:10px}.fb-stats a{flex:1;text-align:center;background:#f6f7f7;padding:8px;border-radius:4px;text-decoration:none}.fb-stats b{display:block;font-size:20px}
	</style>';
}
add_action( 'admin_head', 'fableboard_admin_styles' );

/**
 * Small nonce-protected action form.
 */
function fableboard_admin_action_button( $do, $id, $label, $class = 'button button-small', $confirm = '' ) {
	$onsubmit = $confirm ? ' onsubmit="return confirm(\'' . esc_js( $confirm ) . '\')"' : '';
	return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . $onsubmit . '>'
		. wp_nonce_field( 'fableboard_admin_' . $do . '_' . $id, '_wpnonce', true, false )
		. '<input type="hidden" name="action" value="fableboard_admin"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="id" value="' . (int) $id . '">'
		. '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

function fableboard_admin_notice() {
	if ( empty( $_GET['fb_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$msgs = array(
		'updated'  => __( 'Saved.', 'fableboard' ),
		'deleted'  => __( 'Deleted.', 'fableboard' ),
		'emailed'  => __( 'Saved and the customer was emailed.', 'fableboard' ),
		'setup'    => __( 'Store setup finished. Payments, shipping, pages and demo content are in place.', 'fableboard' ),
		'settings' => __( 'Settings saved.', 'fableboard' ),
		'error'    => __( 'Something went wrong. Please try again.', 'fableboard' ),
	);
	$key = sanitize_key( wp_unslash( $_GET['fb_notice'] ) ); // phpcs:ignore
	if ( isset( $msgs[ $key ] ) ) {
		printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', 'error' === $key ? 'error' : 'success', esc_html( $msgs[ $key ] ) );
	}
}

/**
 * Single handler for every admin action (admin-post.php?action=fableboard_admin).
 */
function fableboard_admin_handle() {
	if ( ! current_user_can( fableboard_admin_cap() ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'fableboard' ), 403 );
	}
	$do  = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
	$id  = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
	check_admin_referer( 'fableboard_admin_' . $do . '_' . $id );

	$back   = wp_get_referer() ? remove_query_arg( array( 'fb_notice' ), wp_get_referer() ) : admin_url( 'admin.php?page=fableboard-bookings' );
	$notice = 'updated';

	switch ( $do ) {
		case 'booking_confirmed':
		case 'booking_cancelled':
		case 'booking_completed':
		case 'booking_pending':
			$status = substr( $do, 8 );
			fableboard_update_booking( $id, array( 'status' => $status ) );
			if ( in_array( $status, array( 'confirmed', 'cancelled' ), true ) ) {
				fableboard_booking_status_email( $id, $status );
				$notice = 'emailed';
			}
			break;

		case 'booking_save':
			$data = array(
				'status'     => sanitize_key( wp_unslash( $_POST['status'] ?? 'pending' ) ),
				'admin_note' => sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ?? '' ) ),
				'group_size' => max( 1, min( 20, (int) ( $_POST['group_size'] ?? 2 ) ) ),
			);
			$date = sanitize_text_field( wp_unslash( $_POST['booking_date'] ?? '' ) );
			$slot = sanitize_text_field( wp_unslash( $_POST['time_slot'] ?? '' ) );
			if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
				$data['booking_date'] = $date;
			}
			if ( '' === $slot || preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $slot ) ) {
				$data['time_slot'] = $slot;
			}
			if ( ! array_key_exists( $data['status'], fableboard_booking_statuses() ) ) {
				$data['status'] = 'pending';
			}
			$old = fableboard_get_booking( $id );
			fableboard_update_booking( $id, $data );
			if ( ! empty( $_POST['notify'] ) && $old && in_array( $data['status'], array( 'confirmed', 'cancelled' ), true ) ) {
				fableboard_booking_status_email( $id, $data['status'] );
				$notice = 'emailed';
			}
			break;

		case 'booking_delete':
			fableboard_delete_booking( $id );
			$back   = admin_url( 'admin.php?page=fableboard-bookings' );
			$notice = 'deleted';
			break;

		case 'message_read':
		case 'message_replied':
		case 'message_archived':
		case 'message_new':
			fableboard_set_message_status( $id, substr( $do, 8 ) );
			break;

		case 'message_delete':
			fableboard_delete_message( $id );
			$notice = 'deleted';
			break;

		case 'subscriber_unsubscribed':
		case 'subscriber_subscribed':
			fableboard_set_subscriber_status( $id, substr( $do, 11 ) );
			break;

		case 'subscriber_delete':
			fableboard_delete_subscriber( $id );
			$notice = 'deleted';
			break;

		case 'subscribers_export':
			fableboard_admin_export_subscribers();
			exit;

		case 'settings_save':
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You are not allowed to do that.', 'fableboard' ), 403 );
			}
			fableboard_admin_save_settings();
			$notice = 'settings';
			break;

		case 'run_setup':
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You are not allowed to do that.', 'fableboard' ), 403 );
			}
			fableboard_core_setup_store();
			$notice = 'setup';
			break;

		default:
			$notice = 'error';
	}

	wp_safe_redirect( add_query_arg( 'fb_notice', $notice, $back ) );
	exit;
}
add_action( 'admin_post_fableboard_admin', 'fableboard_admin_handle' );

/* ------------------------------------------------------------------ *
 * Bookings
 * ------------------------------------------------------------------ */

function fableboard_admin_bookings_page() {
	$labels = fableboard_booking_statuses();
	echo '<div class="wrap fb-admin"><h1 class="wp-heading-inline">' . esc_html__( 'Game Table bookings', 'fableboard' ) . '</h1>';
	$page = get_page_by_path( 'game-table' );
	if ( $page ) {
		echo ' <a class="page-title-action" href="' . esc_url( get_permalink( $page ) ) . '" target="_blank">' . esc_html__( 'View booking page', 'fableboard' ) . '</a>';
	}
	echo '<hr class="wp-header-end">';
	fableboard_admin_notice();

	// Single booking view.
	if ( ! empty( $_GET['booking'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		fableboard_admin_booking_detail( (int) $_GET['booking'] ); // phpcs:ignore
		echo '</div>';
		return;
	}

	$today = current_time( 'Y-m-d' );
	$views = array(
		'upcoming'  => array( __( 'Upcoming', 'fableboard' ), array( 'from' => $today, 'status' => array( 'pending', 'confirmed' ) ) ),
		'pending'   => array( __( 'Needs reply', 'fableboard' ), array( 'status' => 'pending' ) ),
		'confirmed' => array( __( 'Confirmed', 'fableboard' ), array( 'status' => 'confirmed' ) ),
		'past'      => array( __( 'Past', 'fableboard' ), array( 'to' => gmdate( 'Y-m-d', strtotime( $today . ' -1 day' ) ), 'order' => 'DESC' ) ),
		'cancelled' => array( __( 'Cancelled', 'fableboard' ), array( 'status' => 'cancelled', 'order' => 'DESC' ) ),
		'all'       => array( __( 'All', 'fableboard' ), array( 'order' => 'DESC' ) ),
	);
	$view   = isset( $_GET['view'] ) && isset( $views[ $_GET['view'] ] ) ? sanitize_key( $_GET['view'] ) : 'upcoming'; // phpcs:ignore
	$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore
	$paged  = max( 1, (int) ( $_GET['paged'] ?? 1 ) ); // phpcs:ignore
	$per    = 25;

	echo '<ul class="subsubsub">';
	$links = array();
	foreach ( $views as $key => $v ) {
		$links[] = sprintf( '<li><a href="%s"%s>%s <span class="count">(%d)</span></a>', esc_url( admin_url( 'admin.php?page=fableboard-bookings&view=' . $key ) ), $key === $view ? ' class="current"' : '', esc_html( $v[0] ), fableboard_count_bookings( $v[1] ) );
	}
	echo implode( ' | </li>', $links ) . '</li></ul>'; // phpcs:ignore

	echo '<form class="fb-filters" method="get"><input type="hidden" name="page" value="fableboard-bookings"><input type="hidden" name="view" value="' . esc_attr( $view ) . '">'
		. '<input type="search" name="s" value="' . esc_attr( $search ) . '" placeholder="' . esc_attr__( 'Name, email or phone', 'fableboard' ) . '"><button class="button">' . esc_html__( 'Search', 'fableboard' ) . '</button></form>';

	$args           = $views[ $view ][1];
	$args['search'] = $search;
	$total          = fableboard_count_bookings( $args );
	$rows           = fableboard_get_bookings( array_merge( $args, array( 'limit' => $per, 'offset' => ( $paged - 1 ) * $per ) ) );

	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:90px">' . esc_html__( 'Ref', 'fableboard' ) . '</th><th>' . esc_html__( 'When', 'fableboard' ) . '</th><th>' . esc_html__( 'Guest', 'fableboard' ) . '</th><th style="width:70px">' . esc_html__( 'Group', 'fableboard' ) . '</th><th>' . esc_html__( 'Wants to play', 'fableboard' ) . '</th><th style="width:100px">' . esc_html__( 'Status', 'fableboard' ) . '</th><th style="width:230px">' . esc_html__( 'Actions', 'fableboard' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="7">' . esc_html__( 'No bookings here yet.', 'fableboard' ) . '</td></tr>';
	}
	foreach ( $rows as $b ) {
		$detail = admin_url( 'admin.php?page=fableboard-bookings&booking=' . $b->id );
		echo '<tr><td><a href="' . esc_url( $detail ) . '"><strong>' . esc_html( fableboard_booking_ref( $b->id ) ) . '</strong></a></td>';
		echo '<td>' . esc_html( fableboard_format_date( $b->booking_date ) ) . '<br><small>' . esc_html( fableboard_format_slot( $b->time_slot ) ) . '</small></td>';
		echo '<td>' . esc_html( $b->name ) . '<br><small><a href="mailto:' . esc_attr( $b->email ) . '">' . esc_html( $b->email ) . '</a>' . ( $b->phone ? ' · ' . esc_html( $b->phone ) : '' ) . '</small></td>';
		echo '<td>' . (int) $b->group_size . '</td><td>' . esc_html( wp_trim_words( $b->note, 14 ) ) . '</td>';
		echo '<td><span class="fb-status fb-status--' . esc_attr( $b->status ) . '">' . esc_html( $labels[ $b->status ] ?? $b->status ) . '</span></td><td class="fb-actions-inline">';
		if ( 'pending' === $b->status ) {
			echo fableboard_admin_action_button( 'booking_confirmed', $b->id, __( 'Confirm', 'fableboard' ), 'button button-small button-primary' ); // phpcs:ignore
		}
		if ( in_array( $b->status, array( 'pending', 'confirmed' ), true ) ) {
			echo fableboard_admin_action_button( 'booking_cancelled', $b->id, __( 'Cancel', 'fableboard' ), 'button button-small', __( 'Cancel this booking and email the guest?', 'fableboard' ) ); // phpcs:ignore
		}
		if ( 'confirmed' === $b->status ) {
			echo fableboard_admin_action_button( 'booking_completed', $b->id, __( 'Mark played', 'fableboard' ) ); // phpcs:ignore
		}
		echo '<a class="button button-small" href="' . esc_url( $detail ) . '">' . esc_html__( 'Edit', 'fableboard' ) . '</a></td></tr>';
	}
	echo '</tbody></table>';
	fableboard_admin_pagination( $total, $per, $paged );
	echo '</div>';
}

function fableboard_admin_pagination( $total, $per, $paged ) {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links( // phpcs:ignore
		array(
			'base'    => add_query_arg( 'paged', '%#%' ),
			'format'  => '',
			'current' => $paged,
			'total'   => $pages,
		)
	) . '</div></div>';
}

function fableboard_admin_booking_detail( $id ) {
	$b = fableboard_get_booking( $id );
	echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-bookings' ) ) . '">&larr; ' . esc_html__( 'All bookings', 'fableboard' ) . '</a></p>';
	if ( ! $b ) {
		echo '<p>' . esc_html__( 'Booking not found.', 'fableboard' ) . '</p>';
		return;
	}
	$usage = fableboard_slot_usage( $b->booking_date );
	$cap   = (int) fableboard_settings()['tables'];

	echo '<div class="fb-card"><h2>' . esc_html( fableboard_booking_ref( $b->id ) . ' — ' . $b->name ) . '</h2><table>';
	foreach ( fableboard_booking_rows( $b ) as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( (string) $value ) ) . '</td></tr>';
	}
	echo '<tr><th>' . esc_html__( 'Requested', 'fableboard' ) . '</th><td>' . esc_html( mysql2date( 'D j M Y, g:i a', $b->created_at ) ) . '</td></tr>';
	/* translators: 1: used, 2: capacity */
	echo '<tr><th>' . esc_html__( 'Slot usage', 'fableboard' ) . '</th><td>' . esc_html( sprintf( __( '%1$d of %2$d tables requested for this time', 'fableboard' ), $usage[ $b->time_slot ] ?? 0, $cap ) ) . '</td></tr></table></div>';

	$slots = fableboard_booking_slots();
	if ( $b->time_slot && ! in_array( $b->time_slot, $slots, true ) ) {
		$slots[] = $b->time_slot;
	}
	echo '<div class="fb-card"><h2>' . esc_html__( 'Update booking', 'fableboard' ) . '</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'fableboard_admin_booking_save_' . $b->id );
	echo '<input type="hidden" name="action" value="fableboard_admin"><input type="hidden" name="do" value="booking_save"><input type="hidden" name="id" value="' . (int) $b->id . '"><table class="form-table">';
	echo '<tr><th><label for="fb-status">' . esc_html__( 'Status', 'fableboard' ) . '</label></th><td><select id="fb-status" name="status">';
	foreach ( fableboard_booking_statuses() as $key => $label ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $b->status, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select> <label><input type="checkbox" name="notify" value="1" checked> ' . esc_html__( 'Email the guest when confirming or cancelling', 'fableboard' ) . '</label></td></tr>';
	echo '<tr><th><label for="fb-bdate">' . esc_html__( 'Date', 'fableboard' ) . '</label></th><td><input type="date" id="fb-bdate" name="booking_date" value="' . esc_attr( $b->booking_date ) . '"></td></tr>';
	echo '<tr><th><label for="fb-bslot">' . esc_html__( 'Time', 'fableboard' ) . '</label></th><td><select id="fb-bslot" name="time_slot"><option value="">' . esc_html__( 'To confirm', 'fableboard' ) . '</option>';
	foreach ( $slots as $slot ) {
		echo '<option value="' . esc_attr( $slot ) . '"' . selected( $b->time_slot, $slot, false ) . '>' . esc_html( fableboard_format_slot( $slot ) ) . '</option>';
	}
	echo '</select></td></tr>';
	echo '<tr><th><label for="fb-bgroup">' . esc_html__( 'Group size', 'fableboard' ) . '</label></th><td><input type="number" min="1" max="20" id="fb-bgroup" name="group_size" value="' . (int) $b->group_size . '" class="small-text"></td></tr>';
	echo '<tr><th><label for="fb-bnote">' . esc_html__( 'Note to guest', 'fableboard' ) . '</label></th><td><textarea id="fb-bnote" name="admin_note" rows="3" class="large-text" placeholder="' . esc_attr__( 'Included in the confirmation or cancellation email.', 'fableboard' ) . '">' . esc_textarea( $b->admin_note ) . '</textarea></td></tr>';
	echo '</table>';
	submit_button( __( 'Save booking', 'fableboard' ) );
	echo '</form>';
	echo fableboard_admin_action_button( 'booking_delete', $b->id, __( 'Delete booking permanently', 'fableboard' ), 'button-link button-link-delete', __( 'Delete this booking? This cannot be undone.', 'fableboard' ) ); // phpcs:ignore
	echo '</div>';
}

/* ------------------------------------------------------------------ *
 * Messages
 * ------------------------------------------------------------------ */

function fableboard_admin_messages_page() {
	$statuses = array(
		''         => __( 'All', 'fableboard' ),
		'new'      => __( 'New', 'fableboard' ),
		'read'     => __( 'Read', 'fableboard' ),
		'replied'  => __( 'Replied', 'fableboard' ),
		'archived' => __( 'Archived', 'fableboard' ),
	);
	$status = isset( $_GET['status'] ) && isset( $statuses[ $_GET['status'] ] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore
	$paged  = max( 1, (int) ( $_GET['paged'] ?? 1 ) ); // phpcs:ignore
	$per    = 25;
	$topics = fableboard_message_topics();

	echo '<div class="wrap fb-admin"><h1>' . esc_html__( 'Messages', 'fableboard' ) . '</h1>';
	fableboard_admin_notice();
	echo '<ul class="subsubsub">';
	$links = array();
	foreach ( $statuses as $key => $label ) {
		$links[] = sprintf( '<li><a href="%s"%s>%s <span class="count">(%d)</span></a>', esc_url( admin_url( 'admin.php?page=fableboard-messages' . ( $key ? '&status=' . $key : '' ) ) ), $key === $status ? ' class="current"' : '', esc_html( $label ), fableboard_count_messages( $key ) );
	}
	echo implode( ' | </li>', $links ) . '</li></ul><br class="clear">'; // phpcs:ignore

	$rows = fableboard_get_messages( $status, $per, ( $paged - 1 ) * $per );
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:170px">' . esc_html__( 'From', 'fableboard' ) . '</th><th style="width:160px">' . esc_html__( 'Topic', 'fableboard' ) . '</th><th>' . esc_html__( 'Message', 'fableboard' ) . '</th><th style="width:90px">' . esc_html__( 'Status', 'fableboard' ) . '</th><th style="width:220px">' . esc_html__( 'Actions', 'fableboard' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No messages.', 'fableboard' ) . '</td></tr>';
	}
	foreach ( $rows as $m ) {
		$reply = 'mailto:' . rawurlencode( $m->email ) . '?subject=' . rawurlencode( 'Re: your message to ' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
		echo '<tr><td><strong>' . esc_html( $m->name ) . '</strong><br><small>' . esc_html( $m->email ) . '<br>' . esc_html( mysql2date( 'j M Y, g:i a', $m->created_at ) ) . '</small></td>';
		echo '<td>' . esc_html( $topics[ $m->topic ] ?? $m->topic ) . ( $m->order_number ? '<br><small>' . esc_html__( 'Order', 'fableboard' ) . ' #' . esc_html( ltrim( $m->order_number, '#' ) ) . '</small>' : '' ) . '</td>';
		echo '<td><div class="fb-msg">' . esc_html( $m->message ) . '</div></td>';
		echo '<td><span class="fb-status fb-status--' . esc_attr( $m->status ) . '">' . esc_html( $statuses[ $m->status ] ?? $m->status ) . '</span></td><td class="fb-actions-inline">';
		echo '<a class="button button-small button-primary" href="' . esc_url( $reply ) . '">' . esc_html__( 'Reply', 'fableboard' ) . '</a>';
		if ( 'new' === $m->status ) {
			echo fableboard_admin_action_button( 'message_read', $m->id, __( 'Mark read', 'fableboard' ) ); // phpcs:ignore
		}
		if ( 'replied' !== $m->status ) {
			echo fableboard_admin_action_button( 'message_replied', $m->id, __( 'Replied', 'fableboard' ) ); // phpcs:ignore
		}
		if ( 'archived' !== $m->status ) {
			echo fableboard_admin_action_button( 'message_archived', $m->id, __( 'Archive', 'fableboard' ) ); // phpcs:ignore
		}
		echo fableboard_admin_action_button( 'message_delete', $m->id, __( 'Delete', 'fableboard' ), 'button-link button-link-delete', __( 'Delete this message?', 'fableboard' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	fableboard_admin_pagination( fableboard_count_messages( $status ), $per, $paged );
	echo '</div>';
}

/* ------------------------------------------------------------------ *
 * Subscribers
 * ------------------------------------------------------------------ */

function fableboard_admin_subscribers_page() {
	$paged = max( 1, (int) ( $_GET['paged'] ?? 1 ) ); // phpcs:ignore
	$per   = 50;
	$rows  = fableboard_get_subscribers( '', $per, ( $paged - 1 ) * $per );
	$total = fableboard_count_subscribers( 'subscribed' ) + fableboard_count_subscribers( 'unsubscribed' );

	echo '<div class="wrap fb-admin"><h1 class="wp-heading-inline">' . esc_html__( 'Newsletter subscribers', 'fableboard' ) . '</h1> ';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline">';
	wp_nonce_field( 'fableboard_admin_subscribers_export_0' );
	echo '<input type="hidden" name="action" value="fableboard_admin"><input type="hidden" name="do" value="subscribers_export"><input type="hidden" name="id" value="0"><button class="page-title-action">' . esc_html__( 'Export CSV', 'fableboard' ) . '</button></form><hr class="wp-header-end">';
	fableboard_admin_notice();
	/* translators: 1: subscribed count, 2: coupon */
	echo '<p>' . esc_html( sprintf( __( '%1$d active subscribers. New subscribers are sent the %2$s welcome coupon.', 'fableboard' ), fableboard_count_subscribers( 'subscribed' ), fableboard_settings()['welcome_coupon'] ) ) . '</p>';
	echo '<table class="wp-list-table widefat fixed striped"><thead><tr><th>' . esc_html__( 'Email', 'fableboard' ) . '</th><th>' . esc_html__( 'Signed up', 'fableboard' ) . '</th><th>' . esc_html__( 'Source', 'fableboard' ) . '</th><th>' . esc_html__( 'Status', 'fableboard' ) . '</th><th>' . esc_html__( 'Actions', 'fableboard' ) . '</th></tr></thead><tbody>';
	if ( ! $rows ) {
		echo '<tr><td colspan="5">' . esc_html__( 'No subscribers yet.', 'fableboard' ) . '</td></tr>';
	}
	foreach ( $rows as $s ) {
		echo '<tr><td>' . esc_html( $s->email ) . '</td><td>' . esc_html( mysql2date( 'j M Y', $s->created_at ) ) . '</td><td>' . esc_html( $s->source ) . '</td>';
		echo '<td><span class="fb-status fb-status--' . esc_attr( $s->status ) . '">' . esc_html( ucfirst( $s->status ) ) . '</span></td><td class="fb-actions-inline">';
		echo 'subscribed' === $s->status
			? fableboard_admin_action_button( 'subscriber_unsubscribed', $s->id, __( 'Unsubscribe', 'fableboard' ) ) // phpcs:ignore
			: fableboard_admin_action_button( 'subscriber_subscribed', $s->id, __( 'Resubscribe', 'fableboard' ) ); // phpcs:ignore
		echo fableboard_admin_action_button( 'subscriber_delete', $s->id, __( 'Delete', 'fableboard' ), 'button-link button-link-delete', __( 'Delete this subscriber?', 'fableboard' ) ); // phpcs:ignore
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	fableboard_admin_pagination( $total, $per, $paged );
	echo '</div>';
}

function fableboard_admin_export_subscribers() {
	global $wpdb;
	$table = fableboard_table( 'subscribers' );
	$rows  = $wpdb->get_results( "SELECT email, name, source, status, created_at FROM $table ORDER BY created_at ASC", ARRAY_A ); // phpcs:ignore
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=fableboard-subscribers-' . current_time( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'name', 'source', 'status', 'created_at' ) );
	foreach ( $rows as $row ) {
		// Neutralise spreadsheet formulas.
		$row = array_map( static fn( $v ) => preg_match( '/^[=+\-@]/', (string) $v ) ? "'" . $v : $v, $row );
		fputcsv( $out, $row );
	}
	fclose( $out ); // phpcs:ignore
}

/* ------------------------------------------------------------------ *
 * Settings
 * ------------------------------------------------------------------ */

function fableboard_admin_save_settings() {
	$days = array_map( 'intval', (array) ( $_POST['open_days'] ?? array() ) ); // phpcs:ignore -- nonce checked in handler.
	$days = array_values( array_intersect( $days, range( 0, 6 ) ) );
	$slots = array_filter( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_POST['slots'] ?? '' ) ) ) ) );
	$slots = array_filter( $slots, static fn( $s ) => (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $s ) );
	$min   = max( 1, (int) ( $_POST['min_group'] ?? 2 ) );
	$email = sanitize_email( wp_unslash( $_POST['notify_email'] ?? '' ) );

	update_option(
		'fableboard_settings',
		array(
			'tables'         => max( 1, min( 20, (int) ( $_POST['tables'] ?? 2 ) ) ),
			'slots'          => $slots ? implode( ',', $slots ) : '12:00,14:00,16:00,18:00',
			'open_days'      => $days ? $days : array( 3, 4, 5, 6, 0 ),
			'days_ahead'     => max( 1, min( 365, (int) ( $_POST['days_ahead'] ?? 60 ) ) ),
			'min_group'      => $min,
			'max_group'      => max( $min, (int) ( $_POST['max_group'] ?? 6 ) ),
			'notify_email'   => is_email( $email ) ? $email : get_option( 'admin_email' ),
			'welcome_coupon' => strtoupper( preg_replace( '/[^A-Za-z0-9_-]/', '', wp_unslash( $_POST['welcome_coupon'] ?? 'FIRSTGAME10' ) ) ),
		)
	);
}

function fableboard_admin_settings_page() {
	$s    = fableboard_settings();
	$days = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 0 => 'Sun' );
	echo '<div class="wrap fb-admin"><h1>' . esc_html__( 'Fableboard settings', 'fableboard' ) . '</h1>';
	fableboard_admin_notice();
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'fableboard_admin_settings_save_0' );
	echo '<input type="hidden" name="action" value="fableboard_admin"><input type="hidden" name="do" value="settings_save"><input type="hidden" name="id" value="0">';
	echo '<h2>' . esc_html__( 'Game Table', 'fableboard' ) . '</h2><table class="form-table">';
	echo '<tr><th><label for="fbs-tables">' . esc_html__( 'Tables per time slot', 'fableboard' ) . '</label></th><td><input id="fbs-tables" type="number" min="1" max="20" name="tables" value="' . (int) $s['tables'] . '" class="small-text"></td></tr>';
	echo '<tr><th><label for="fbs-slots">' . esc_html__( 'Session start times', 'fableboard' ) . '</label></th><td><input id="fbs-slots" name="slots" value="' . esc_attr( $s['slots'] ) . '" class="regular-text"><p class="description">' . esc_html__( '24-hour times, comma separated. Each session is 90 minutes.', 'fableboard' ) . '</p></td></tr>';
	echo '<tr><th>' . esc_html__( 'Open days', 'fableboard' ) . '</th><td>';
	foreach ( $days as $n => $label ) {
		echo '<label style="margin-right:12px"><input type="checkbox" name="open_days[]" value="' . (int) $n . '"' . checked( in_array( $n, $s['open_days'], true ), true, false ) . '> ' . esc_html( $label ) . '</label>';
	}
	echo '</td></tr>';
	echo '<tr><th><label for="fbs-ahead">' . esc_html__( 'Bookable days ahead', 'fableboard' ) . '</label></th><td><input id="fbs-ahead" type="number" min="1" max="365" name="days_ahead" value="' . (int) $s['days_ahead'] . '" class="small-text"></td></tr>';
	echo '<tr><th>' . esc_html__( 'Group size', 'fableboard' ) . '</th><td><input type="number" min="1" name="min_group" value="' . (int) $s['min_group'] . '" class="small-text" aria-label="Minimum"> – <input type="number" min="1" name="max_group" value="' . (int) $s['max_group'] . '" class="small-text" aria-label="Maximum"></td></tr>';
	echo '</table><h2>' . esc_html__( 'Notifications & newsletter', 'fableboard' ) . '</h2><table class="form-table">';
	echo '<tr><th><label for="fbs-email">' . esc_html__( 'Send booking and contact emails to', 'fableboard' ) . '</label></th><td><input id="fbs-email" type="email" name="notify_email" value="' . esc_attr( $s['notify_email'] ) . '" class="regular-text"></td></tr>';
	echo '<tr><th><label for="fbs-coupon">' . esc_html__( 'Welcome coupon code', 'fableboard' ) . '</label></th><td><input id="fbs-coupon" name="welcome_coupon" value="' . esc_attr( $s['welcome_coupon'] ) . '" class="regular-text"><p class="description">' . esc_html__( 'Shown to new subscribers. Create or edit the coupon under Marketing → Coupons.', 'fableboard' ) . '</p></td></tr>';
	echo '</table>';
	submit_button();
	echo '</form>';

	echo '<hr><h2>' . esc_html__( 'Store setup', 'fableboard' ) . '</h2><p>' . esc_html__( 'Enables Cash on delivery and Bank transfer, creates US / Canada / international shipping zones, publishes the policy pages, adds product artwork, sample reviews and the welcome coupon. Safe to run again; existing settings are kept.', 'fableboard' ) . '</p>';
	echo fableboard_admin_action_button( 'run_setup', 0, __( 'Run store setup', 'fableboard' ), 'button button-secondary' ); // phpcs:ignore
	echo '</div>';
}

/* ------------------------------------------------------------------ *
 * Dashboard widget
 * ------------------------------------------------------------------ */

function fableboard_dashboard_widget_register() {
	if ( current_user_can( fableboard_admin_cap() ) ) {
		wp_add_dashboard_widget( 'fableboard_dashboard', __( 'Fableboard — Game Table & inbox', 'fableboard' ), 'fableboard_dashboard_widget' );
	}
}
add_action( 'wp_dashboard_setup', 'fableboard_dashboard_widget_register' );

function fableboard_dashboard_widget() {
	$today    = current_time( 'Y-m-d' );
	$upcoming = fableboard_get_bookings(
		array(
			'from'   => $today,
			'status' => array( 'pending', 'confirmed' ),
			'limit'  => 6,
		)
	);
	$labels   = fableboard_booking_statuses();
	echo '<div class="fb-dash"><div class="fb-stats">';
	printf( '<a href="%s"><b>%d</b>%s</a>', esc_url( admin_url( 'admin.php?page=fableboard-bookings&view=pending' ) ), (int) fableboard_count_bookings( array( 'status' => 'pending' ) ), esc_html__( 'to confirm', 'fableboard' ) );
	printf( '<a href="%s"><b>%d</b>%s</a>', esc_url( admin_url( 'admin.php?page=fableboard-messages&status=new' ) ), (int) fableboard_count_messages( 'new' ), esc_html__( 'new messages', 'fableboard' ) );
	printf( '<a href="%s"><b>%d</b>%s</a>', esc_url( admin_url( 'admin.php?page=fableboard-subscribers' ) ), (int) fableboard_count_subscribers( 'subscribed' ), esc_html__( 'subscribers', 'fableboard' ) );
	echo '</div><h3>' . esc_html__( 'Upcoming tables', 'fableboard' ) . '</h3><ul>';
	if ( ! $upcoming ) {
		echo '<li>' . esc_html__( 'Nothing booked yet.', 'fableboard' ) . '</li>';
	}
	foreach ( $upcoming as $b ) {
		printf(
			'<li><a href="%s">%s · %s — %s (%d)</a><span class="fb-status fb-status--%s">%s</span></li>',
			esc_url( admin_url( 'admin.php?page=fableboard-bookings&booking=' . $b->id ) ),
			esc_html( fableboard_format_date( $b->booking_date ) ),
			esc_html( fableboard_format_slot( $b->time_slot ) ),
			esc_html( $b->name ),
			(int) $b->group_size,
			esc_attr( $b->status ),
			esc_html( $labels[ $b->status ] ?? $b->status )
		);
	}
	echo '</ul></div>';
}
