<?php
/**
 * Moderation queues: listings and services awaiting review, reports, reviews, ID checks and suspensions.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Moderation screen.
 */
function boomyard_moderation_page() {
	if ( ! current_user_can( 'by_moderate' ) ) {
		return;
	}
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'queue'; // phpcs:ignore WordPress.Security.NonceVerification
	$tabs = array(
		'queue'   => __( 'Listings and services to review', 'boomyard-core' ),
		'reports' => __( 'Reports', 'boomyard-core' ),
		'reviews' => __( 'Reviews', 'boomyard-core' ),
		'verify'  => __( 'ID checks', 'boomyard-core' ),
		'disputes'=> __( 'Problems with bookings', 'boomyard-core' ),
	);
	?>
	<div class="wrap by-mod">
		<h1><?php esc_html_e( 'Boomyard moderation', 'boomyard-core' ); ?></h1>
		<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Done.', 'boomyard-core' ); ?></p></div>
		<?php endif; ?>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $k => $v ) : ?>
				<a class="nav-tab <?php echo $tab === $k ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=boomyard&tab=' . $k ) ); ?>"><?php echo esc_html( $v ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php
		switch ( $tab ) {
			case 'reports':
				boomyard_mod_reports();
				break;
			case 'reviews':
				boomyard_mod_reviews();
				break;
			case 'verify':
				boomyard_mod_verify();
				break;
			case 'disputes':
				boomyard_mod_disputes();
				break;
			default:
				boomyard_mod_queue();
		}
		?>
	</div>
	<style>
		.by-mod-item{display:grid;grid-template-columns:120px 1fr 320px;gap:16px;background:#fff;border:1px solid #c3c4c7;padding:14px;margin:12px 0}
		.by-mod-item img{width:120px;height:90px;object-fit:cover}
		.by-mod-item h3{margin:0 0 6px}
		.by-mod-item textarea{width:100%}
		.by-mod-flags li{color:#8a2424}
		@media (max-width:960px){.by-mod-item{grid-template-columns:1fr}}
	</style>
	<?php
}

/**
 * Admin action URL.
 *
 * @param string $do   Action.
 * @param array  $args Args.
 * @return string
 */
function boomyard_mod_url( $do, $args ) {
	return wp_nonce_url( add_query_arg( array_merge( array( 'action' => 'boomyard_mod', 'do' => $do ), $args ), admin_url( 'admin-post.php' ) ), 'by_mod_' . $do );
}

/**
 * Automatic checks that help moderators: phrases that suggest scams, missing photos, prices far from the guide.
 *
 * @param int $id Post ID.
 * @return string[]
 */
function boomyard_mod_flags( $id ) {
	$flags = array();
	$text  = strtolower( get_post_field( 'post_title', $id ) . ' ' . get_post_field( 'post_content', $id ) );
	foreach ( array( 'western union', 'wire transfer', 'gift card', 'whatsapp', 'paypal friends', 'crypto', 'zelle', 'deposit first' ) as $phrase ) {
		if ( false !== strpos( $text, $phrase ) ) {
			/* translators: %s: phrase */
			$flags[] = sprintf( __( 'Mentions "%s": possible off-platform payment', 'boomyard-core' ), $phrase );
		}
	}
	if ( preg_match( '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text ) || preg_match( '/(?:\+?\d[\s().-]?){8,}\d/', $text ) ) {
		$flags[] = __( 'Contains contact details', 'boomyard-core' );
	}
	if ( 'by_listing' === get_post_type( $id ) ) {
		if ( ! has_post_thumbnail( $id ) ) {
			$flags[] = __( 'No photos', 'boomyard-core' );
		}
		$price = (float) get_post_meta( $id, '_by_price', true );
		$fam   = wp_get_post_terms( $id, 'by_category', array( 'fields' => 'ids' ) );
		foreach ( boomyard_price_guide() as $row ) {
			if ( $fam && ( $row['term']->term_id === $fam[0] || term_is_ancestor_of( $row['term']->term_id, $fam[0], 'by_category' ) ) && $row['median'] > 0 && $price > 0 && $price < $row['median'] * 0.25 ) {
				$flags[] = __( 'Price is far below similar listings', 'boomyard-core' );
			}
		}
		$owner = (int) get_post_field( 'post_author', $id );
		if ( strtotime( get_userdata( $owner )->user_registered ) > time() - 2 * DAY_IN_SECONDS ) {
			$flags[] = __( 'Owner joined in the last two days', 'boomyard-core' );
		}
	}
	return $flags;
}

/**
 * Pending listings and services.
 */
function boomyard_mod_queue() {
	$posts = get_posts(
		array(
			'post_type'   => array( 'by_listing', 'by_service' ),
			'post_status' => 'pending',
			'numberposts' => 50,
			'orderby'     => 'date',
			'order'       => 'ASC',
		)
	);
	if ( ! $posts ) {
		echo '<p>' . esc_html__( 'Nothing waiting. New listings and services appear here before they go live.', 'boomyard-core' ) . '</p>';
		return;
	}
	foreach ( $posts as $p ) {
		$owner = (int) $p->post_author;
		$flags = boomyard_mod_flags( $p->ID );
		?>
		<div class="by-mod-item">
			<div><?php echo get_the_post_thumbnail( $p->ID, 'thumbnail' ); ?></div>
			<div>
				<h3><a href="<?php echo esc_url( get_preview_post_link( $p ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $p->post_title ); ?></a></h3>
				<p><?php echo 'by_listing' === $p->post_type ? esc_html( boomyard_money( (float) get_post_meta( $p->ID, '_by_price', true ) ) . ', ' . boomyard_condition_label( get_post_meta( $p->ID, '_by_condition', true ) ) ) : esc_html__( 'Pro service', 'boomyard-core' ); ?>
				— <?php echo esc_html( boomyard_member_name( $owner ) ); ?> (<?php echo esc_html( get_userdata( $owner )->user_email ); ?>)</p>
				<p><?php echo esc_html( wp_trim_words( $p->post_content, 50 ) ); ?></p>
				<?php if ( $flags ) : ?>
					<ul class="by-mod-flags"><?php foreach ( $flags as $f ) { echo '<li>' . esc_html( $f ) . '</li>'; } ?></ul>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>"><?php esc_html_e( 'Edit in full', 'boomyard-core' ); ?></a></p>
			</div>
			<div>
				<p><a class="button button-primary" href="<?php echo esc_url( boomyard_mod_url( 'approve', array( 'id' => $p->ID ) ) ); ?>"><?php esc_html_e( 'Approve and publish', 'boomyard-core' ); ?></a></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="boomyard_mod"><input type="hidden" name="do" value="reject"><input type="hidden" name="id" value="<?php echo esc_attr( $p->ID ); ?>">
					<?php wp_nonce_field( 'by_mod_reject' ); ?>
					<label for="by-why-<?php echo esc_attr( $p->ID ); ?>"><?php esc_html_e( 'Ask for changes (sent to the member)', 'boomyard-core' ); ?></label>
					<textarea id="by-why-<?php echo esc_attr( $p->ID ); ?>" name="why" rows="3" required placeholder="<?php esc_attr_e( 'For example: add a photo of the hour meter and the serial plate, and describe the hydraulic leak.', 'boomyard-core' ); ?>"></textarea>
					<button class="button"><?php esc_html_e( 'Send back', 'boomyard-core' ); ?></button>
				</form>
			</div>
		</div>
		<?php
	}
}

/**
 * Open reports.
 */
function boomyard_mod_reports() {
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT * FROM ' . boomyard_table( 'reports' ) . " WHERE status = 'open' ORDER BY id ASC LIMIT 100" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'No open reports.', 'boomyard-core' ) . '</p>';
		return;
	}
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Reported', 'boomyard-core' ) . '</th><th>' . esc_html__( 'Reason', 'boomyard-core' ) . '</th><th>' . esc_html__( 'By', 'boomyard-core' ) . '</th><th>' . esc_html__( 'Actions', 'boomyard-core' ) . '</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		if ( 'member' === $r->object_type ) {
			$link  = boomyard_member_url( $r->object_id );
			$label = boomyard_member_name( $r->object_id );
			$owner = (int) $r->object_id;
		} else {
			$link  = get_permalink( $r->object_id );
			$label = get_the_title( $r->object_id );
			$owner = (int) get_post_field( 'post_author', $r->object_id );
		}
		echo '<tr><td><a href="' . esc_url( $link ) . '" target="_blank">' . esc_html( $label ) . '</a></td><td><strong>' . esc_html( boomyard_report_reasons()[ $r->reason ] ?? $r->reason ) . '</strong><br>' . esc_html( $r->details ) . '</td><td>' . esc_html( boomyard_member_name( $r->reporter_id ) ) . '<br>' . esc_html( $r->created_at ) . '</td><td>';
		echo '<a class="button" href="' . esc_url( boomyard_mod_url( 'dismiss', array( 'report' => $r->id ) ) ) . '">' . esc_html__( 'Dismiss', 'boomyard-core' ) . '</a> ';
		if ( 'member' !== $r->object_type ) {
			echo '<a class="button" href="' . esc_url( boomyard_mod_url( 'unpublish', array( 'report' => $r->id, 'id' => $r->object_id ) ) ) . '">' . esc_html__( 'Take down', 'boomyard-core' ) . '</a> ';
		}
		if ( $owner && ! user_can( $owner, 'by_moderate' ) ) {
			echo '<a class="button button-link-delete" href="' . esc_url( boomyard_mod_url( 'suspend', array( 'report' => $r->id, 'user' => $owner ) ) ) . '" onclick="return confirm(\'' . esc_js( __( 'Suspend this member and hide their listings?', 'boomyard-core' ) ) . '\')">' . esc_html__( 'Suspend member', 'boomyard-core' ) . '</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Reviews: pending first, then the latest approved.
 */
function boomyard_mod_reviews() {
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT * FROM ' . boomyard_table( 'reviews' ) . " ORDER BY (status = 'pending') DESC, id DESC LIMIT 60" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'No reviews yet.', 'boomyard-core' ) . '</p>';
		return;
	}
	echo '<p class="description">' . esc_html__( 'Hide a review only if it breaks the rules (personal details, abuse, not about the hire). Do not hide reviews for being negative.', 'boomyard-core' ) . '</p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Review', 'boomyard-core' ) . '</th><th>' . esc_html__( 'About', 'boomyard-core' ) . '</th><th>' . esc_html__( 'Status', 'boomyard-core' ) . '</th><th></th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( str_repeat( '★', (int) $r->rating ) ) . ' — ' . esc_html( boomyard_member_name( $r->reviewer_id ) ) . '<br>' . esc_html( wp_trim_words( $r->body, 40 ) ) . '</td><td>' . esc_html( boomyard_member_name( $r->reviewee_id ) ) . '</td><td>' . esc_html( $r->status ) . '</td><td>';
		if ( 'approved' !== $r->status ) {
			echo '<a class="button button-primary" href="' . esc_url( boomyard_mod_url( 'review_ok', array( 'review' => $r->id ) ) ) . '">' . esc_html__( 'Approve', 'boomyard-core' ) . '</a> ';
		}
		if ( 'hidden' !== $r->status ) {
			echo '<a class="button" href="' . esc_url( boomyard_mod_url( 'review_hide', array( 'review' => $r->id ) ) ) . '">' . esc_html__( 'Hide', 'boomyard-core' ) . '</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Pending ID checks.
 */
function boomyard_mod_verify() {
	$users = get_users(
		array(
			'meta_key'   => '_by_verified', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => 'pending', // phpcs:ignore WordPress.DB.SlowDBQuery
			'number'     => 100,
		)
	);
	if ( ! $users ) {
		echo '<p>' . esc_html__( 'No ID checks waiting.', 'boomyard-core' ) . '</p>';
		return;
	}
	echo '<p class="description">' . esc_html__( 'Call the member, check a photo ID on video, and make sure the name matches the account. Do not store copies of the ID.', 'boomyard-core' ) . '</p>';
	echo '<table class="widefat striped"><tbody>';
	foreach ( $users as $u ) {
		echo '<tr><td><strong>' . esc_html( boomyard_member_name( $u->ID ) ) . '</strong> (' . esc_html( $u->user_email ) . ')<br>' . esc_html( get_user_meta( $u->ID, '_by_phone_private', true ) ) . '</td><td>' . esc_html( get_user_meta( $u->ID, '_by_verify_requested', true ) ) . '</td><td>';
		echo '<a class="button button-primary" href="' . esc_url( boomyard_mod_url( 'verify_ok', array( 'user' => $u->ID ) ) ) . '">' . esc_html__( 'Verified', 'boomyard-core' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( boomyard_mod_url( 'verify_no', array( 'user' => $u->ID ) ) ) . '">' . esc_html__( 'Could not verify', 'boomyard-core' ) . '</a></td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Deals with a reported problem.
 */
function boomyard_mod_disputes() {
	$ids = boomyard_find_deals( array( array( 'key' => '_by_status', 'value' => 'disputed' ) ) );
	if ( ! $ids ) {
		echo '<p>' . esc_html__( 'No open problems.', 'boomyard-core' ) . '</p>';
		return;
	}
	echo '<table class="widefat striped"><tbody>';
	foreach ( $ids as $id ) {
		$d    = boomyard_deal( $id );
		$last = end( $d['log'] );
		echo '<tr><td><a href="' . esc_url( get_edit_post_link( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></td><td>' . esc_html( boomyard_money( $d['total'] ) ) . '</td><td>' . esc_html( $last['n'] ?? '' ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Moderation actions.
 */
function boomyard_handle_mod() {
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$do = isset( $_REQUEST['do'] ) ? sanitize_key( $_REQUEST['do'] ) : '';
	check_admin_referer( 'by_mod_' . $do );
	if ( ! current_user_can( 'by_moderate' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'boomyard-core' ) );
	}
	$id     = isset( $_REQUEST['id'] ) ? absint( $_REQUEST['id'] ) : 0;
	$report = isset( $_REQUEST['report'] ) ? absint( $_REQUEST['report'] ) : 0;
	$user   = isset( $_REQUEST['user'] ) ? absint( $_REQUEST['user'] ) : 0;
	$review = isset( $_REQUEST['review'] ) ? absint( $_REQUEST['review'] ) : 0;
	// phpcs:enable
	$tab = 'queue';

	switch ( $do ) {
		case 'approve':
			wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
			delete_post_meta( $id, '_by_reject' );
			boomyard_mail(
				(int) get_post_field( 'post_author', $id ),
				/* translators: %s: title */
				sprintf( __( 'Your listing is live: %s', 'boomyard-core' ), get_the_title( $id ) ),
				__( 'Your listing is live', 'boomyard-core' ),
				array( __( 'Contractors can now find it, message you and book it. Reply quickly: fast replies win hires.', 'boomyard-core' ) ),
				array( __( 'View your listing', 'boomyard-core' ), get_permalink( $id ) )
			);
			break;
		case 'reject':
			$why = isset( $_POST['why'] ) ? sanitize_textarea_field( wp_unslash( $_POST['why'] ) ) : '';
			wp_update_post( array( 'ID' => $id, 'post_status' => 'by_rejected' ) );
			update_post_meta( $id, '_by_reject', $why );
			boomyard_mail(
				(int) get_post_field( 'post_author', $id ),
				/* translators: %s: title */
				sprintf( __( 'Changes needed: %s', 'boomyard-core' ), get_the_title( $id ) ),
				__( 'Your listing needs a few changes', 'boomyard-core' ),
				array( $why, __( 'Edit the listing and submit it again. We review resubmissions first.', 'boomyard-core' ) ),
				array( __( 'Edit listing', 'boomyard-core' ), 'by_listing' === get_post_type( $id ) ? boomyard_page_url( 'sell', array( 'listing' => $id ) ) : boomyard_dashboard_url( 'services', array( 'edit' => $id ) ) )
			);
			break;
		case 'dismiss':
			$wpdb->update( boomyard_table( 'reports' ), array( 'status' => 'dismissed' ), array( 'id' => $report ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$tab = 'reports';
			break;
		case 'unpublish':
			wp_update_post( array( 'ID' => $id, 'post_status' => 'by_rejected' ) );
			update_post_meta( $id, '_by_reject', __( 'Taken down after a report. Contact support if you think this is a mistake.', 'boomyard-core' ) );
			$wpdb->update( boomyard_table( 'reports' ), array( 'status' => 'actioned' ), array( 'id' => $report ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$tab = 'reports';
			break;
		case 'suspend':
			if ( $user && ! user_can( $user, 'by_moderate' ) ) {
				update_user_meta( $user, '_by_suspended', 1 );
				foreach ( get_posts( array( 'post_type' => array( 'by_listing', 'by_service' ), 'author' => $user, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' ) ) as $pid ) {
					wp_update_post( array( 'ID' => $pid, 'post_status' => 'draft' ) );
				}
				WP_Session_Tokens::get_instance( $user )->destroy_all();
			}
			$wpdb->update( boomyard_table( 'reports' ), array( 'status' => 'actioned' ), array( 'id' => $report ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$tab = 'reports';
			break;
		case 'review_ok':
		case 'review_hide':
			$wpdb->update( boomyard_table( 'reviews' ), array( 'status' => 'review_ok' === $do ? 'approved' : 'hidden' ), array( 'id' => $review ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$who = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT reviewee_id FROM ' . boomyard_table( 'reviews' ) . ' WHERE id = %d', $review ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
			boomyard_recalc_rating( $who );
			$tab = 'reviews';
			break;
		case 'verify_ok':
		case 'verify_no':
			update_user_meta( $user, '_by_verified', 'verify_ok' === $do ? 'verified' : 'declined' );
			delete_user_meta( $user, '_by_phone_private' );
			boomyard_mail(
				$user,
				'verify_ok' === $do ? __( 'You are ID verified', 'boomyard-core' ) : __( 'About your ID check', 'boomyard-core' ),
				'verify_ok' === $do ? __( 'Your ID verified badge is on', 'boomyard-core' ) : __( 'We could not verify your ID', 'boomyard-core' ),
				array( 'verify_ok' === $do ? __( 'The badge now shows on your profile and listings.', 'boomyard-core' ) : __( 'You can request another check from your dashboard at any time.', 'boomyard-core' ) )
			);
			$tab = 'verify';
			break;
	}
	wp_safe_redirect( admin_url( 'admin.php?page=boomyard&tab=' . $tab . '&done=1' ) );
	exit;
}
add_action( 'admin_post_boomyard_mod', 'boomyard_handle_mod' );

/**
 * Suspended members cannot sign in.
 */
add_filter(
	'authenticate',
	function ( $user ) {
		if ( $user instanceof WP_User && get_user_meta( $user->ID, '_by_suspended', true ) ) {
			return new WP_Error( 'by_suspended', __( 'This account is suspended. Contact support.', 'boomyard-core' ) );
		}
		return $user;
	},
	99
);
