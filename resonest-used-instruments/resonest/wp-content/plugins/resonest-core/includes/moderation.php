<?php
/**
 * Moderation queues: listings and services awaiting review, reports, reviews, ID checks and suspensions.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Moderation screen.
 */
function resonest_moderation_page() {
	if ( ! current_user_can( 'rn_moderate' ) ) {
		return;
	}
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'queue'; // phpcs:ignore WordPress.Security.NonceVerification
	$tabs = array(
		'queue'   => __( 'Listings and services to review', 'resonest-core' ),
		'reports' => __( 'Reports', 'resonest-core' ),
		'reviews' => __( 'Reviews', 'resonest-core' ),
		'verify'  => __( 'ID checks', 'resonest-core' ),
		'disputes'=> __( 'Problems with deals', 'resonest-core' ),
	);
	?>
	<div class="wrap rn-mod">
		<h1><?php esc_html_e( 'Resonest moderation', 'resonest-core' ); ?></h1>
		<?php if ( isset( $_GET['done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Done.', 'resonest-core' ); ?></p></div>
		<?php endif; ?>
		<nav class="nav-tab-wrapper">
			<?php foreach ( $tabs as $k => $v ) : ?>
				<a class="nav-tab <?php echo $tab === $k ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=resonest&tab=' . $k ) ); ?>"><?php echo esc_html( $v ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php
		switch ( $tab ) {
			case 'reports':
				resonest_mod_reports();
				break;
			case 'reviews':
				resonest_mod_reviews();
				break;
			case 'verify':
				resonest_mod_verify();
				break;
			case 'disputes':
				resonest_mod_disputes();
				break;
			default:
				resonest_mod_queue();
		}
		?>
	</div>
	<style>
		.rn-mod-item{display:grid;grid-template-columns:120px 1fr 320px;gap:16px;background:#fff;border:1px solid #c3c4c7;padding:14px;margin:12px 0}
		.rn-mod-item img{width:120px;height:90px;object-fit:cover}
		.rn-mod-item h3{margin:0 0 6px}
		.rn-mod-item textarea{width:100%}
		.rn-mod-flags li{color:#8a2424}
		@media (max-width:960px){.rn-mod-item{grid-template-columns:1fr}}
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
function resonest_mod_url( $do, $args ) {
	return wp_nonce_url( add_query_arg( array_merge( array( 'action' => 'resonest_mod', 'do' => $do ), $args ), admin_url( 'admin-post.php' ) ), 'rn_mod_' . $do );
}

/**
 * Automatic checks that help moderators: phrases that suggest scams, missing photos, prices far from the guide.
 *
 * @param int $id Post ID.
 * @return string[]
 */
function resonest_mod_flags( $id ) {
	$flags = array();
	$text  = strtolower( get_post_field( 'post_title', $id ) . ' ' . get_post_field( 'post_content', $id ) );
	foreach ( array( 'western union', 'wire transfer', 'gift card', 'whatsapp', 'paypal friends', 'crypto', 'zelle', 'deposit first' ) as $phrase ) {
		if ( false !== strpos( $text, $phrase ) ) {
			/* translators: %s: phrase */
			$flags[] = sprintf( __( 'Mentions "%s": possible off-platform payment', 'resonest-core' ), $phrase );
		}
	}
	if ( preg_match( '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text ) || preg_match( '/(?:\+?\d[\s().-]?){8,}\d/', $text ) ) {
		$flags[] = __( 'Contains contact details', 'resonest-core' );
	}
	if ( 'rn_listing' === get_post_type( $id ) ) {
		if ( ! has_post_thumbnail( $id ) ) {
			$flags[] = __( 'No photos', 'resonest-core' );
		}
		$price = (float) get_post_meta( $id, '_rn_price', true );
		$fam   = wp_get_post_terms( $id, 'rn_family', array( 'fields' => 'ids' ) );
		foreach ( resonest_price_guide() as $row ) {
			if ( $fam && ( $row['term']->term_id === $fam[0] || term_is_ancestor_of( $row['term']->term_id, $fam[0], 'rn_family' ) ) && $row['median'] > 0 && $price > 0 && $price < $row['median'] * 0.25 ) {
				$flags[] = __( 'Price is far below similar listings', 'resonest-core' );
			}
		}
		$owner = (int) get_post_field( 'post_author', $id );
		if ( strtotime( get_userdata( $owner )->user_registered ) > time() - 2 * DAY_IN_SECONDS ) {
			$flags[] = __( 'Seller joined in the last two days', 'resonest-core' );
		}
	}
	return $flags;
}

/**
 * Pending listings and services.
 */
function resonest_mod_queue() {
	$posts = get_posts(
		array(
			'post_type'   => array( 'rn_listing', 'rn_service' ),
			'post_status' => 'pending',
			'numberposts' => 50,
			'orderby'     => 'date',
			'order'       => 'ASC',
		)
	);
	if ( ! $posts ) {
		echo '<p>' . esc_html__( 'Nothing waiting. New listings and services appear here before they go live.', 'resonest-core' ) . '</p>';
		return;
	}
	foreach ( $posts as $p ) {
		$owner = (int) $p->post_author;
		$flags = resonest_mod_flags( $p->ID );
		?>
		<div class="rn-mod-item">
			<div><?php echo get_the_post_thumbnail( $p->ID, 'thumbnail' ); ?></div>
			<div>
				<h3><a href="<?php echo esc_url( get_preview_post_link( $p ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $p->post_title ); ?></a></h3>
				<p><?php echo 'rn_listing' === $p->post_type ? esc_html( resonest_money( (float) get_post_meta( $p->ID, '_rn_price', true ) ) . ', ' . resonest_condition_label( get_post_meta( $p->ID, '_rn_condition', true ) ) ) : esc_html__( 'Pro service', 'resonest-core' ); ?>
				— <?php echo esc_html( resonest_member_name( $owner ) ); ?> (<?php echo esc_html( get_userdata( $owner )->user_email ); ?>)</p>
				<p><?php echo esc_html( wp_trim_words( $p->post_content, 50 ) ); ?></p>
				<?php if ( $flags ) : ?>
					<ul class="rn-mod-flags"><?php foreach ( $flags as $f ) { echo '<li>' . esc_html( $f ) . '</li>'; } ?></ul>
				<?php endif; ?>
				<p><a href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>"><?php esc_html_e( 'Edit in full', 'resonest-core' ); ?></a></p>
			</div>
			<div>
				<p><a class="button button-primary" href="<?php echo esc_url( resonest_mod_url( 'approve', array( 'id' => $p->ID ) ) ); ?>"><?php esc_html_e( 'Approve and publish', 'resonest-core' ); ?></a></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="resonest_mod"><input type="hidden" name="do" value="reject"><input type="hidden" name="id" value="<?php echo esc_attr( $p->ID ); ?>">
					<?php wp_nonce_field( 'rn_mod_reject' ); ?>
					<label for="rn-why-<?php echo esc_attr( $p->ID ); ?>"><?php esc_html_e( 'Ask for changes (sent to the member)', 'resonest-core' ); ?></label>
					<textarea id="rn-why-<?php echo esc_attr( $p->ID ); ?>" name="why" rows="3" required placeholder="<?php esc_attr_e( 'For example: add a photo of the serial number and describe the neck crack.', 'resonest-core' ); ?>"></textarea>
					<button class="button"><?php esc_html_e( 'Send back', 'resonest-core' ); ?></button>
				</form>
			</div>
		</div>
		<?php
	}
}

/**
 * Open reports.
 */
function resonest_mod_reports() {
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT * FROM ' . resonest_table( 'reports' ) . " WHERE status = 'open' ORDER BY id ASC LIMIT 100" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'No open reports.', 'resonest-core' ) . '</p>';
		return;
	}
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Reported', 'resonest-core' ) . '</th><th>' . esc_html__( 'Reason', 'resonest-core' ) . '</th><th>' . esc_html__( 'By', 'resonest-core' ) . '</th><th>' . esc_html__( 'Actions', 'resonest-core' ) . '</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		if ( 'member' === $r->object_type ) {
			$link  = resonest_member_url( $r->object_id );
			$label = resonest_member_name( $r->object_id );
			$owner = (int) $r->object_id;
		} else {
			$link  = get_permalink( $r->object_id );
			$label = get_the_title( $r->object_id );
			$owner = (int) get_post_field( 'post_author', $r->object_id );
		}
		echo '<tr><td><a href="' . esc_url( $link ) . '" target="_blank">' . esc_html( $label ) . '</a></td><td><strong>' . esc_html( resonest_report_reasons()[ $r->reason ] ?? $r->reason ) . '</strong><br>' . esc_html( $r->details ) . '</td><td>' . esc_html( resonest_member_name( $r->reporter_id ) ) . '<br>' . esc_html( $r->created_at ) . '</td><td>';
		echo '<a class="button" href="' . esc_url( resonest_mod_url( 'dismiss', array( 'report' => $r->id ) ) ) . '">' . esc_html__( 'Dismiss', 'resonest-core' ) . '</a> ';
		if ( 'member' !== $r->object_type ) {
			echo '<a class="button" href="' . esc_url( resonest_mod_url( 'unpublish', array( 'report' => $r->id, 'id' => $r->object_id ) ) ) . '">' . esc_html__( 'Take down', 'resonest-core' ) . '</a> ';
		}
		if ( $owner && ! user_can( $owner, 'rn_moderate' ) ) {
			echo '<a class="button button-link-delete" href="' . esc_url( resonest_mod_url( 'suspend', array( 'report' => $r->id, 'user' => $owner ) ) ) . '" onclick="return confirm(\'' . esc_js( __( 'Suspend this member and hide their listings?', 'resonest-core' ) ) . '\')">' . esc_html__( 'Suspend member', 'resonest-core' ) . '</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Reviews: pending first, then the latest approved.
 */
function resonest_mod_reviews() {
	global $wpdb;
	$rows = $wpdb->get_results( 'SELECT * FROM ' . resonest_table( 'reviews' ) . " ORDER BY (status = 'pending') DESC, id DESC LIMIT 60" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'No reviews yet.', 'resonest-core' ) . '</p>';
		return;
	}
	echo '<p class="description">' . esc_html__( 'Hide a review only if it breaks the rules (personal details, abuse, not about the deal). Do not hide reviews for being negative.', 'resonest-core' ) . '</p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Review', 'resonest-core' ) . '</th><th>' . esc_html__( 'About', 'resonest-core' ) . '</th><th>' . esc_html__( 'Status', 'resonest-core' ) . '</th><th></th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( str_repeat( '★', (int) $r->rating ) ) . ' — ' . esc_html( resonest_member_name( $r->reviewer_id ) ) . '<br>' . esc_html( wp_trim_words( $r->body, 40 ) ) . '</td><td>' . esc_html( resonest_member_name( $r->reviewee_id ) ) . '</td><td>' . esc_html( $r->status ) . '</td><td>';
		if ( 'approved' !== $r->status ) {
			echo '<a class="button button-primary" href="' . esc_url( resonest_mod_url( 'review_ok', array( 'review' => $r->id ) ) ) . '">' . esc_html__( 'Approve', 'resonest-core' ) . '</a> ';
		}
		if ( 'hidden' !== $r->status ) {
			echo '<a class="button" href="' . esc_url( resonest_mod_url( 'review_hide', array( 'review' => $r->id ) ) ) . '">' . esc_html__( 'Hide', 'resonest-core' ) . '</a>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Pending ID checks.
 */
function resonest_mod_verify() {
	$users = get_users(
		array(
			'meta_key'   => '_rn_verified', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value' => 'pending', // phpcs:ignore WordPress.DB.SlowDBQuery
			'number'     => 100,
		)
	);
	if ( ! $users ) {
		echo '<p>' . esc_html__( 'No ID checks waiting.', 'resonest-core' ) . '</p>';
		return;
	}
	echo '<p class="description">' . esc_html__( 'Call the member, check a photo ID on video, and make sure the name matches the account. Do not store copies of the ID.', 'resonest-core' ) . '</p>';
	echo '<table class="widefat striped"><tbody>';
	foreach ( $users as $u ) {
		echo '<tr><td><strong>' . esc_html( resonest_member_name( $u->ID ) ) . '</strong> (' . esc_html( $u->user_email ) . ')<br>' . esc_html( get_user_meta( $u->ID, '_rn_phone_private', true ) ) . '</td><td>' . esc_html( get_user_meta( $u->ID, '_rn_verify_requested', true ) ) . '</td><td>';
		echo '<a class="button button-primary" href="' . esc_url( resonest_mod_url( 'verify_ok', array( 'user' => $u->ID ) ) ) . '">' . esc_html__( 'Verified', 'resonest-core' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( resonest_mod_url( 'verify_no', array( 'user' => $u->ID ) ) ) . '">' . esc_html__( 'Could not verify', 'resonest-core' ) . '</a></td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Deals with a reported problem.
 */
function resonest_mod_disputes() {
	$ids = resonest_find_deals( array( array( 'key' => '_rn_status', 'value' => 'disputed' ) ) );
	if ( ! $ids ) {
		echo '<p>' . esc_html__( 'No open problems.', 'resonest-core' ) . '</p>';
		return;
	}
	echo '<table class="widefat striped"><tbody>';
	foreach ( $ids as $id ) {
		$d    = resonest_deal( $id );
		$last = end( $d['log'] );
		echo '<tr><td><a href="' . esc_url( get_edit_post_link( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></td><td>' . esc_html( resonest_money( $d['total'] ) ) . '</td><td>' . esc_html( $last['n'] ?? '' ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Moderation actions.
 */
function resonest_handle_mod() {
	global $wpdb;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$do = isset( $_REQUEST['do'] ) ? sanitize_key( $_REQUEST['do'] ) : '';
	check_admin_referer( 'rn_mod_' . $do );
	if ( ! current_user_can( 'rn_moderate' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'resonest-core' ) );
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
			delete_post_meta( $id, '_rn_reject' );
			resonest_mail(
				(int) get_post_field( 'post_author', $id ),
				/* translators: %s: title */
				sprintf( __( 'Your listing is live: %s', 'resonest-core' ), get_the_title( $id ) ),
				__( 'Your listing is live', 'resonest-core' ),
				array( __( 'Buyers can now find it, message you and send requests. Reply quickly: fast replies sell instruments.', 'resonest-core' ) ),
				array( __( 'View your listing', 'resonest-core' ), get_permalink( $id ) )
			);
			break;
		case 'reject':
			$why = isset( $_POST['why'] ) ? sanitize_textarea_field( wp_unslash( $_POST['why'] ) ) : '';
			wp_update_post( array( 'ID' => $id, 'post_status' => 'rn_rejected' ) );
			update_post_meta( $id, '_rn_reject', $why );
			resonest_mail(
				(int) get_post_field( 'post_author', $id ),
				/* translators: %s: title */
				sprintf( __( 'Changes needed: %s', 'resonest-core' ), get_the_title( $id ) ),
				__( 'Your listing needs a few changes', 'resonest-core' ),
				array( $why, __( 'Edit the listing and submit it again. We review resubmissions first.', 'resonest-core' ) ),
				array( __( 'Edit listing', 'resonest-core' ), 'rn_listing' === get_post_type( $id ) ? resonest_page_url( 'sell', array( 'listing' => $id ) ) : resonest_dashboard_url( 'services', array( 'edit' => $id ) ) )
			);
			break;
		case 'dismiss':
			$wpdb->update( resonest_table( 'reports' ), array( 'status' => 'dismissed' ), array( 'id' => $report ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$tab = 'reports';
			break;
		case 'unpublish':
			wp_update_post( array( 'ID' => $id, 'post_status' => 'rn_rejected' ) );
			update_post_meta( $id, '_rn_reject', __( 'Taken down after a report. Contact support if you think this is a mistake.', 'resonest-core' ) );
			$wpdb->update( resonest_table( 'reports' ), array( 'status' => 'actioned' ), array( 'id' => $report ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$tab = 'reports';
			break;
		case 'suspend':
			if ( $user && ! user_can( $user, 'rn_moderate' ) ) {
				update_user_meta( $user, '_rn_suspended', 1 );
				foreach ( get_posts( array( 'post_type' => array( 'rn_listing', 'rn_service' ), 'author' => $user, 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' ) ) as $pid ) {
					wp_update_post( array( 'ID' => $pid, 'post_status' => 'draft' ) );
				}
				WP_Session_Tokens::get_instance( $user )->destroy_all();
			}
			$wpdb->update( resonest_table( 'reports' ), array( 'status' => 'actioned' ), array( 'id' => $report ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$tab = 'reports';
			break;
		case 'review_ok':
		case 'review_hide':
			$wpdb->update( resonest_table( 'reviews' ), array( 'status' => 'review_ok' === $do ? 'approved' : 'hidden' ), array( 'id' => $review ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$who = (int) $wpdb->get_var( $wpdb->prepare( 'SELECT reviewee_id FROM ' . resonest_table( 'reviews' ) . ' WHERE id = %d', $review ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
			resonest_recalc_rating( $who );
			$tab = 'reviews';
			break;
		case 'verify_ok':
		case 'verify_no':
			update_user_meta( $user, '_rn_verified', 'verify_ok' === $do ? 'verified' : 'declined' );
			delete_user_meta( $user, '_rn_phone_private' );
			resonest_mail(
				$user,
				'verify_ok' === $do ? __( 'You are ID verified', 'resonest-core' ) : __( 'About your ID check', 'resonest-core' ),
				'verify_ok' === $do ? __( 'Your ID verified badge is on', 'resonest-core' ) : __( 'We could not verify your ID', 'resonest-core' ),
				array( 'verify_ok' === $do ? __( 'The badge now shows on your profile and listings.', 'resonest-core' ) : __( 'You can request another check from your dashboard at any time.', 'resonest-core' ) )
			);
			$tab = 'verify';
			break;
	}
	wp_safe_redirect( admin_url( 'admin.php?page=resonest&tab=' . $tab . '&done=1' ) );
	exit;
}
add_action( 'admin_post_resonest_mod', 'resonest_handle_mod' );

/**
 * Suspended members cannot sign in.
 */
add_filter(
	'authenticate',
	function ( $user ) {
		if ( $user instanceof WP_User && get_user_meta( $user->ID, '_rn_suspended', true ) ) {
			return new WP_Error( 'rn_suspended', __( 'This account is suspended. Contact support.', 'resonest-core' ) );
		}
		return $user;
	},
	99
);
