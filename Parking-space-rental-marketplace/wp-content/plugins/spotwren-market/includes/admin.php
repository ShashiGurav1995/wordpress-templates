<?php
/**
 * Admin: moderation queue, settings and space details.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Open items needing a moderator.
 *
 * @return array{spaces:int,reviews:int,reports:int,verify:int}
 */
function spw_queue_counts() {
	global $wpdb;
	$verify = count(
		get_users(
			array(
				'meta_key' => 'spw_verify_requested', // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'   => 'ID',
				'number'   => 200,
			)
		)
	);
	return array(
		'spaces'  => (int) wp_count_posts( 'spw_space' )->pending,
		'reviews' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . spw_table( 'reviews' ) . " WHERE status = 'pending'" ), // phpcs:ignore WordPress.DB
		'reports' => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . spw_table( 'reports' ) . " WHERE status = 'open'" ), // phpcs:ignore WordPress.DB
		'verify'  => $verify,
	);
}

add_action(
	'admin_menu',
	function () {
		$c     = spw_queue_counts();
		$total = array_sum( $c );
		$badge = $total ? ' <span class="awaiting-mod">' . (int) $total . '</span>' : '';
		add_menu_page( __( 'Parkluma moderation', 'spotwren' ), __( 'Moderation', 'spotwren' ) . $badge, 'edit_others_posts', 'spw-moderation', 'spw_render_moderation', 'dashicons-shield', 24 );
		add_submenu_page( 'spw-moderation', __( 'Moderation queue', 'spotwren' ), __( 'Queue', 'spotwren' ), 'edit_others_posts', 'spw-moderation', 'spw_render_moderation' );
		add_submenu_page( 'spw-moderation', __( 'Bookings', 'spotwren' ), __( 'Bookings', 'spotwren' ), 'edit_others_posts', 'spw-bookings', 'spw_render_bookings' );
		add_submenu_page( 'spw-moderation', __( 'Parkluma settings', 'spotwren' ), __( 'Settings & demo', 'spotwren' ), 'manage_options', 'spw-settings', 'spw_render_settings' );
	}
);

/**
 * Moderation queue page.
 */
function spw_render_moderation() {
	global $wpdb;
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'spaces'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$c    = spw_queue_counts();
	$tabs = array(
		'spaces'  => __( 'Spaces', 'spotwren' ),
		'reviews' => __( 'Reviews', 'spotwren' ),
		'reports' => __( 'Reports', 'spotwren' ),
		'verify'  => __( 'Host verification', 'spotwren' ),
	);
	$url  = admin_url( 'admin.php?page=spw-moderation' );
	?>
	<div class="wrap spw-admin">
		<h1><?php esc_html_e( 'Moderation queue', 'spotwren' ); ?></h1>
		<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'spotwren' ); ?></p></div>
		<?php endif; ?>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $k => $label ) : ?>
				<a class="nav-tab <?php echo $k === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'tab', $k, $url ) ); ?>"><?php echo esc_html( $label ); ?> <span class="count">(<?php echo (int) $c[ $k ]; ?>)</span></a>
			<?php endforeach; ?>
		</nav>
		<?php
		if ( 'spaces' === $tab ) {
			$q = get_posts( array( 'post_type' => 'spw_space', 'post_status' => 'pending', 'numberposts' => 50 ) );
			echo '<p>' . esc_html__( 'Check the photos, price and that the host can plausibly control the space. Approving publishes it. Requesting changes moves it to draft with your note for the host.', 'spotwren' ) . '</p>';
			if ( ! $q ) {
				echo '<p><em>' . esc_html__( 'Nothing waiting.', 'spotwren' ) . '</em></p>';
			}
			foreach ( $q as $p ) {
				$host  = get_userdata( (int) $p->post_author );
				$area  = spw_space_area( $p->ID );
				$rates = spw_rates( $p->ID );
				?>
				<div class="spw-mod-card">
					<div class="spw-mod-card__img"><?php echo get_the_post_thumbnail( $p->ID, 'medium' ); ?></div>
					<div>
						<h2><?php echo esc_html( get_the_title( $p ) ); ?></h2>
						<p><strong><?php esc_html_e( 'Host', 'spotwren' ); ?>:</strong> <?php echo esc_html( $host ? $host->display_name . ' <' . $host->user_email . '>' : '—' ); ?> <?php echo $host && spw_is_verified( $host->ID ) ? '✔ ' . esc_html__( 'verified', 'spotwren' ) : ''; ?></p>
						<p><strong><?php esc_html_e( 'Where', 'spotwren' ); ?>:</strong> <?php echo esc_html( ( $area ? $area->name . ' · ' : '' ) . get_post_meta( $p->ID, '_spw_cross', true ) . ' · ' . get_post_meta( $p->ID, '_spw_address', true ) ); ?></p>
						<p><strong><?php esc_html_e( 'Rates', 'spotwren' ); ?>:</strong> <?php echo esc_html( implode( ' · ', array_map( fn( $m, $v ) => spw_modes()[ $m ]['label'] . ' ' . spw_money( $v ), array_keys( $rates ), $rates ) ) ); ?></p>
						<p><?php echo esc_html( wp_trim_words( $p->post_content, 60 ) ); ?></p>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="spw-mod-actions">
							<input type="hidden" name="action" value="spw_moderate_space"><input type="hidden" name="id" value="<?php echo (int) $p->ID; ?>"><?php wp_nonce_field( 'spw_mod_space_' . $p->ID ); ?>
							<button class="button button-primary" name="do" value="approve"><?php esc_html_e( 'Approve and publish', 'spotwren' ); ?></button>
							<input type="text" name="note" class="regular-text" placeholder="<?php esc_attr_e( 'Note to host (required to request changes)', 'spotwren' ); ?>">
							<button class="button" name="do" value="reject"><?php esc_html_e( 'Request changes', 'spotwren' ); ?></button>
							<a class="button-link" href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>"><?php esc_html_e( 'Open in editor', 'spotwren' ); ?></a>
						</form>
					</div>
				</div>
				<?php
			}
		} elseif ( 'reviews' === $tab ) {
			$rows = spw_reviews( array( 'status' => 'pending', 'limit' => 50 ) );
			if ( ! $rows ) {
				echo '<p><em>' . esc_html__( 'Nothing waiting.', 'spotwren' ) . '</em></p>';
			}
			echo '<table class="widefat striped"><tbody>';
			foreach ( $rows as $r ) {
				$d = get_userdata( (int) $r->driver_id );
				echo '<tr><td style="width:22%"><strong>' . esc_html( get_the_title( (int) $r->space_id ) ) . '</strong><br>' . esc_html( ( $d ? $d->display_name : '' ) . ' · ' . $r->rating . '★ · booking #SW' . $r->booking_id ) . '</td><td>' . esc_html( $r->body ) . '</td><td style="width:220px">'
					. spw_admin_button( 'spw_moderate_review', $r->id, 'approve', __( 'Publish', 'spotwren' ), 'button-primary' )
					. spw_admin_button( 'spw_moderate_review', $r->id, 'reject', __( 'Reject', 'spotwren' ), '' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</tbody></table>';
		} elseif ( 'reports' === $tab ) {
			$rows = $wpdb->get_results( 'SELECT * FROM ' . spw_table( 'reports' ) . " WHERE status = 'open' ORDER BY id DESC LIMIT 100" ); // phpcs:ignore WordPress.DB
			if ( ! $rows ) {
				echo '<p><em>' . esc_html__( 'No open reports.', 'spotwren' ) . '</em></p>';
			}
			echo '<table class="widefat striped"><tbody>';
			foreach ( (array) $rows as $r ) {
				$target = 'space' === $r->object_type ? '<a href="' . esc_url( get_permalink( (int) $r->object_id ) ) . '">' . esc_html( get_the_title( (int) $r->object_id ) ) . '</a>' : esc_html__( 'Review', 'spotwren' ) . ' #' . (int) $r->object_id;
				echo '<tr><td style="width:24%">' . $target . '<br><small>' . esc_html( $r->created_at ) . '</small></td><td><strong>' . esc_html( spw_report_reasons()[ $r->reason ] ?? $r->reason ) . '</strong><br>' . esc_html( $r->details ) . '</td><td style="width:260px">' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					. spw_admin_button( 'spw_moderate_report', $r->id, 'resolve', __( 'Resolve', 'spotwren' ), '' )
					. spw_admin_button( 'spw_moderate_report', $r->id, 'takedown', 'space' === $r->object_type ? __( 'Take listing down', 'spotwren' ) : __( 'Hide review', 'spotwren' ), 'button-primary' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</tbody></table>';
		} else {
			$users = get_users( array( 'meta_key' => 'spw_verify_requested', 'number' => 100 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			echo '<p>' . esc_html__( 'Contact each host by email, confirm their identity and that they control the space (deed, lease or building permission) outside the site, then mark them verified. Do not collect documents through listings.', 'spotwren' ) . '</p>';
			if ( ! $users ) {
				echo '<p><em>' . esc_html__( 'No requests.', 'spotwren' ) . '</em></p>';
			}
			echo '<table class="widefat striped"><tbody>';
			foreach ( $users as $u ) {
				echo '<tr><td><strong>' . esc_html( $u->display_name ) . '</strong> &lt;' . esc_html( $u->user_email ) . '&gt; ' . esc_html( get_user_meta( $u->ID, 'spw_phone', true ) ) . '<br><small>' . esc_html__( 'Requested', 'spotwren' ) . ' ' . esc_html( get_user_meta( $u->ID, 'spw_verify_requested', true ) ) . '</small></td><td style="width:260px">'
					. spw_admin_button( 'spw_moderate_host', $u->ID, 'verify', __( 'Mark verified', 'spotwren' ), 'button-primary' )
					. spw_admin_button( 'spw_moderate_host', $u->ID, 'dismiss', __( 'Dismiss', 'spotwren' ), '' ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</tbody></table>';
		}
		?>
	</div>
	<?php
}

/**
 * Inline admin action button.
 *
 * @param string $action Hook.
 * @param int    $id     Object.
 * @param string $do     Verb.
 * @param string $label  Label.
 * @param string $class  Button class.
 * @return string
 */
function spw_admin_button( $action, $id, $do, $label, $class ) {
	return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:2px">'
		. '<input type="hidden" name="action" value="' . esc_attr( $action ) . '"><input type="hidden" name="id" value="' . (int) $id . '"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">'
		. wp_nonce_field( $action . '_' . $id, '_wpnonce', true, false )
		. '<button class="button ' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

/**
 * Back to the queue.
 *
 * @param string $tab Tab.
 */
function spw_back_to_queue( $tab ) {
	wp_safe_redirect( admin_url( 'admin.php?page=spw-moderation&done=1&tab=' . $tab ) );
	exit;
}

add_action(
	'admin_post_spw_moderate_space',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'spw_mod_space_' . $id );
		if ( ! current_user_can( 'edit_others_posts' ) || 'spw_space' !== get_post_type( $id ) ) {
			wp_die( esc_html__( 'Not allowed.', 'spotwren' ) );
		}
		$do   = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		$note = isset( $_POST['note'] ) ? sanitize_text_field( wp_unslash( $_POST['note'] ) ) : '';
		if ( 'approve' === $do ) {
			delete_post_meta( $id, '_spw_mod_note' );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
			update_post_meta( $id, '_spw_approved_by', get_current_user_id() );
		} elseif ( 'reject' === $do ) {
			update_post_meta( $id, '_spw_mod_note', $note ? $note : __( 'Please review the photos and details and resubmit.', 'spotwren' ) );
			wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
		}
		spw_back_to_queue( 'spaces' );
	}
);

add_action(
	'admin_post_spw_moderate_review',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'spw_moderate_review_' . $id );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'spotwren' ) );
		}
		spw_set_review_status( $id, isset( $_POST['do'] ) && 'approve' === $_POST['do'] ? 'approved' : 'rejected' );
		spw_back_to_queue( 'reviews' );
	}
);

add_action(
	'admin_post_spw_moderate_report',
	function () {
		global $wpdb;
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'spw_moderate_report_' . $id );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'spotwren' ) );
		}
		$r = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'reports' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB
		if ( $r && isset( $_POST['do'] ) && 'takedown' === $_POST['do'] ) {
			if ( 'space' === $r->object_type ) {
				update_post_meta( (int) $r->object_id, '_spw_mod_note', __( 'Taken down after a report. Contact the moderators to discuss.', 'spotwren' ) );
				wp_update_post( array( 'ID' => (int) $r->object_id, 'post_status' => 'draft' ) );
			} else {
				spw_set_review_status( (int) $r->object_id, 'rejected' );
			}
		}
		$wpdb->update( spw_table( 'reports' ), array( 'status' => 'resolved' ), array( 'object_type' => $r ? $r->object_type : '', 'object_id' => $r ? $r->object_id : 0 ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		spw_back_to_queue( 'reports' );
	}
);

add_action(
	'admin_post_spw_moderate_host',
	function () {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_admin_referer( 'spw_moderate_host_' . $id );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'spotwren' ) );
		}
		if ( isset( $_POST['do'] ) && 'verify' === $_POST['do'] ) {
			update_user_meta( $id, 'spw_verified', 1 );
			update_user_meta( $id, 'spw_verified_by', get_current_user_id() );
		}
		delete_user_meta( $id, 'spw_verify_requested' );
		spw_back_to_queue( 'verify' );
	}
);

/**
 * Bookings overview for operators.
 */
function spw_render_bookings() {
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT * FROM ' . spw_table( 'bookings' ) . ' ORDER BY id DESC LIMIT 200' ); // phpcs:ignore WordPress.DB
	$sum  = array( 'gmv' => 0, 'fees' => 0 );
	echo '<div class="wrap"><h1>' . esc_html__( 'Bookings', 'spotwren' ) . '</h1><table class="widefat striped"><thead><tr><th>#</th><th>' . esc_html__( 'Space', 'spotwren' ) . '</th><th>' . esc_html__( 'Driver', 'spotwren' ) . '</th><th>' . esc_html__( 'When', 'spotwren' ) . '</th><th>' . esc_html__( 'Status', 'spotwren' ) . '</th><th>' . esc_html__( 'Total', 'spotwren' ) . '</th><th>' . esc_html__( 'Platform fees', 'spotwren' ) . '</th></tr></thead><tbody>';
	foreach ( (array) $rows as $b ) {
		$st = spw_booking_status( $b );
		$d  = get_userdata( (int) $b->driver_id );
		if ( in_array( $st, array( 'confirmed', 'active', 'completed' ), true ) ) {
			$sum['gmv']  += (float) $b->total;
			$sum['fees'] += (float) $b->driver_fee + (float) $b->host_fee;
		}
		echo '<tr><td>SW' . (int) $b->id . '</td><td>' . esc_html( get_the_title( (int) $b->space_id ) ) . '</td><td>' . esc_html( $d ? $d->display_name : '' ) . '</td><td>' . esc_html( spw_interval_label( $b->start_at, $b->end_at, $b->mode ) ) . '</td><td>' . esc_html( spw_status_labels()[ $st ] ?? $st ) . '</td><td>' . esc_html( spw_money( $b->total ) ) . '</td><td>' . esc_html( spw_money( (float) $b->driver_fee + (float) $b->host_fee ) ) . '</td></tr>';
	}
	echo '</tbody></table><p><strong>' . esc_html__( 'Booked value', 'spotwren' ) . ':</strong> ' . esc_html( spw_money( $sum['gmv'] ) ) . ' · <strong>' . esc_html__( 'Platform fees', 'spotwren' ) . ':</strong> ' . esc_html( spw_money( $sum['fees'] ) ) . '</p></div>';
}

/**
 * Settings and demo page.
 */
function spw_render_settings() {
	$fields = array(
		'currency'       => __( 'Currency symbol', 'spotwren' ),
		'currency_code'  => __( 'Currency code (ISO 4217)', 'spotwren' ),
		'city'           => __( 'City', 'spotwren' ),
		'driver_fee_pct' => __( 'Driver service fee, %', 'spotwren' ),
		'driver_fee_min' => __( 'Minimum driver fee', 'spotwren' ),
		'host_fee_pct'   => __( 'Host commission, %', 'spotwren' ),
		'max_hours'      => __( 'Longest hourly booking (hours)', 'spotwren' ),
		'max_days'       => __( 'Longest daily booking (days)', 'spotwren' ),
		'max_months'     => __( 'Longest monthly booking (months)', 'spotwren' ),
		'book_ahead'     => __( 'Booking window (days ahead)', 'spotwren' ),
	);
	$demo   = count( get_posts( array( 'post_type' => 'spw_space', 'post_status' => 'any', 'meta_key' => '_spw_demo', 'fields' => 'ids', 'numberposts' => -1 ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Parkluma settings', 'spotwren' ); ?></h1>
		<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'spotwren' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="spw_save_settings"><?php wp_nonce_field( 'spw_save_settings' ); ?>
			<table class="form-table">
				<?php foreach ( $fields as $k => $label ) : ?>
					<tr><th><label for="spw-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></label></th><td><input id="spw-<?php echo esc_attr( $k ); ?>" name="spw[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( spw_setting( $k ) ); ?>" class="regular-text"></td></tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Demo catalog', 'spotwren' ); ?></h2>
		<p><?php /* translators: %d: count */ printf( esc_html__( '%d demo spaces are installed. Demo hosts are fictional and their inboxes are not monitored. Remove them before launch.', 'spotwren' ), (int) $demo ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline"><input type="hidden" name="action" value="spw_demo"><input type="hidden" name="do" value="load"><?php wp_nonce_field( 'spw_demo' ); ?><button class="button button-primary"><?php esc_html_e( 'Load demo', 'spotwren' ); ?></button></form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all demo spaces, hosts, bookings and reviews?', 'spotwren' ) ); ?>')"><input type="hidden" name="action" value="spw_demo"><input type="hidden" name="do" value="remove"><?php wp_nonce_field( 'spw_demo' ); ?><button class="button"><?php esc_html_e( 'Remove demo', 'spotwren' ); ?></button></form>
	</div>
	<?php
}

add_action(
	'admin_post_spw_save_settings',
	function () {
		check_admin_referer( 'spw_save_settings' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'spotwren' ) );
		}
		$in  = isset( $_POST['spw'] ) ? (array) wp_unslash( $_POST['spw'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$out = array();
		foreach ( array( 'currency', 'currency_code', 'city' ) as $k ) {
			$out[ $k ] = sanitize_text_field( $in[ $k ] ?? '' );
		}
		foreach ( array( 'driver_fee_pct', 'driver_fee_min', 'host_fee_pct' ) as $k ) {
			$out[ $k ] = max( 0, min( 50, (float) ( $in[ $k ] ?? 0 ) ) );
		}
		foreach ( array( 'max_hours' => 24, 'max_days' => 31, 'max_months' => 12, 'book_ahead' => 365 ) as $k => $max ) {
			$out[ $k ] = max( 1, min( $max, absint( $in[ $k ] ?? 1 ) ) );
		}
		update_option( 'spw_settings', $out );
		wp_safe_redirect( admin_url( 'admin.php?page=spw-settings&done=1' ) );
		exit;
	}
);

/**
 * Details metabox on the space editor.
 */
add_action(
	'add_meta_boxes_spw_space',
	function () {
		add_meta_box( 'spw-details', __( 'Space details', 'spotwren' ), 'spw_render_metabox', 'spw_space', 'normal', 'high' );
	}
);

/**
 * Render metabox.
 *
 * @param WP_Post $post Post.
 */
function spw_render_metabox( $post ) {
	wp_nonce_field( 'spw_meta', 'spw_meta_nonce' );
	$text = array(
		'_spw_hourly'       => __( 'Hourly rate', 'spotwren' ),
		'_spw_daily'        => __( 'Daily rate', 'spotwren' ),
		'_spw_monthly'      => __( 'Monthly rate', 'spotwren' ),
		'_spw_capacity'     => __( 'Bays', 'spotwren' ),
		'_spw_access'       => __( 'Access hours', 'spotwren' ),
		'_spw_cross'        => __( 'Public location', 'spotwren' ),
		'_spw_address'      => __( 'Exact address (private)', 'spotwren' ),
		'_spw_lat'          => __( 'Latitude', 'spotwren' ),
		'_spw_lng'          => __( 'Longitude', 'spotwren' ),
	);
	echo '<table class="form-table">';
	foreach ( $text as $k => $label ) {
		echo '<tr><th><label for="' . esc_attr( $k ) . '">' . esc_html( $label ) . '</label></th><td><input id="' . esc_attr( $k ) . '" name="' . esc_attr( $k ) . '" value="' . esc_attr( get_post_meta( $post->ID, $k, true ) ) . '" class="regular-text"></td></tr>';
	}
	echo '<tr><th>' . esc_html__( 'Access instructions (private)', 'spotwren' ) . '</th><td><textarea name="_spw_instructions" rows="3" class="large-text">' . esc_textarea( get_post_meta( $post->ID, '_spw_instructions', true ) ) . '</textarea></td></tr>';
	echo '<tr><th>' . esc_html__( 'Instant book', 'spotwren' ) . '</th><td><label><input type="checkbox" name="_spw_instant" value="1" ' . checked( (bool) get_post_meta( $post->ID, '_spw_instant', true ), true, false ) . '> ' . esc_html__( 'Confirm free bookings automatically', 'spotwren' ) . '</label></td></tr>';
	echo '<tr><th>' . esc_html__( 'Moderator note', 'spotwren' ) . '</th><td><input name="_spw_mod_note" value="' . esc_attr( get_post_meta( $post->ID, '_spw_mod_note', true ) ) . '" class="large-text"></td></tr>';
	echo '</table>';
}

add_action(
	'save_post_spw_space',
	function ( $id ) {
		if ( ! isset( $_POST['spw_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['spw_meta_nonce'] ) ), 'spw_meta' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		foreach ( array( '_spw_hourly', '_spw_daily', '_spw_monthly', '_spw_lat', '_spw_lng' ) as $k ) {
			update_post_meta( $id, $k, isset( $_POST[ $k ] ) ? (float) $_POST[ $k ] : 0 );
		}
		update_post_meta( $id, '_spw_capacity', isset( $_POST['_spw_capacity'] ) ? max( 1, absint( $_POST['_spw_capacity'] ) ) : 1 );
		foreach ( array( '_spw_access', '_spw_cross', '_spw_address', '_spw_mod_note' ) as $k ) {
			update_post_meta( $id, $k, isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '' );
		}
		update_post_meta( $id, '_spw_instructions', isset( $_POST['_spw_instructions'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_spw_instructions'] ) ) : '' );
		update_post_meta( $id, '_spw_instant', empty( $_POST['_spw_instant'] ) ? 0 : 1 );
	}
);

/**
 * List columns.
 */
add_filter(
	'manage_spw_space_posts_columns',
	function ( $cols ) {
		$cols['spw_price'] = __( 'Rates', 'spotwren' );
		$cols['spw_host']  = __( 'Host', 'spotwren' );
		$cols['spw_score'] = __( 'Rating', 'spotwren' );
		return $cols;
	}
);
add_action(
	'manage_spw_space_posts_custom_column',
	function ( $col, $id ) {
		if ( 'spw_price' === $col ) {
			$r = spw_rates( $id );
			echo esc_html( implode( ' · ', array_map( fn( $m, $v ) => spw_money( $v ) . '/' . spw_modes()[ $m ]['unit'], array_keys( $r ), $r ) ) );
		} elseif ( 'spw_host' === $col ) {
			$u = get_userdata( (int) get_post_field( 'post_author', $id ) );
			echo esc_html( $u ? $u->display_name : '' ) . ( $u && spw_is_verified( $u->ID ) ? ' ✔' : '' );
		} elseif ( 'spw_score' === $col ) {
			$n = (int) get_post_meta( $id, '_spw_reviews', true );
			echo $n ? esc_html( number_format_i18n( (float) get_post_meta( $id, '_spw_rating', true ), 1 ) . ' (' . $n . ')' ) : '—';
		}
	},
	10,
	2
);

add_action(
	'admin_head',
	function () {
		echo '<style>.spw-mod-card{display:grid;grid-template-columns:220px 1fr;gap:20px;background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:16px;margin:16px 0}.spw-mod-card img{width:100%;height:auto;border-radius:6px}.spw-mod-card h2{margin-top:0}.spw-mod-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}</style>';
	}
);
