<?php
/**
 * Moderation: reports from the community and the admin review queue for
 * new makers, pending listings, reports and held reviews.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Report form markup (collapsed <details>).
 *
 * @param int    $target_id   Post or comment ID.
 * @param string $target_type listing|maker|review|thread.
 * @return string
 */
function wynd_report_form( $target_id, $target_type ) {
	ob_start();
	?>
	<details class="wynd-report">
		<summary><?php esc_html_e( 'Report this', 'wyndwares-core' ); ?></summary>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="wynd-form">
			<input type="hidden" name="action" value="wynd_report">
			<input type="hidden" name="target" value="<?php echo esc_attr( $target_id ); ?>">
			<input type="hidden" name="type" value="<?php echo esc_attr( $target_type ); ?>">
			<?php wp_nonce_field( 'wynd_report' ); ?>
			<?php echo wynd_bot_fields(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="wynd-field"><label for="wynd-rr-<?php echo esc_attr( $target_id ); ?>"><?php esc_html_e( 'What’s wrong?', 'wyndwares-core' ); ?></label>
				<select id="wynd-rr-<?php echo esc_attr( $target_id ); ?>" name="reason">
					<?php foreach ( wynd_report_reasons() as $k => $l ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $l ); ?></option>
					<?php endforeach; ?>
				</select></p>
			<p class="wynd-field"><label for="wynd-rd-<?php echo esc_attr( $target_id ); ?>"><?php esc_html_e( 'Details (optional)', 'wyndwares-core' ); ?></label><textarea id="wynd-rd-<?php echo esc_attr( $target_id ); ?>" name="details" rows="3"></textarea></p>
			<p><button class="wynd-btn wynd-btn--ghost wynd-btn--small" type="submit"><?php esc_html_e( 'Send report', 'wyndwares-core' ); ?></button></p>
			<p class="wynd-small"><?php esc_html_e( 'Reports are private. Our team reviews every one.', 'wyndwares-core' ); ?></p>
		</form>
	</details>
	<?php
	return ob_get_clean();
}

/**
 * Handle a report.
 */
function wynd_handle_report() {
	check_admin_referer( 'wynd_report' );
	$type   = sanitize_key( wynd_post_text( 'type' ) );
	$target = absint( wynd_post_text( 'target' ) );
	$reason = sanitize_key( wynd_post_text( 'reason' ) );
	if ( ! wynd_bot_check() || ! in_array( $type, array( 'listing', 'maker', 'review', 'thread' ), true ) || ! $target ) {
		wynd_back();
	}
	if ( 'thread' === $type && ! wynd_thread_member( $target, get_current_user_id() ) ) {
		wynd_back();
	}
	$reason = isset( wynd_report_reasons()[ $reason ] ) ? $reason : 'other';
	$label  = 'review' === $type ? __( 'Review', 'wyndwares-core' ) . ' #' . $target : get_the_title( $target );
	$id     = wp_insert_post(
		array(
			'post_type'   => 'wynd_report',
			'post_status' => 'private',
			'post_title'  => wynd_report_reasons()[ $reason ] . ' — ' . $label,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wynd_target', $target );
		update_post_meta( $id, '_wynd_target_type', $type );
		update_post_meta( $id, '_wynd_reason', $reason );
		update_post_meta( $id, '_wynd_details', wynd_post_textarea( 'details' ) );
		update_post_meta( $id, '_wynd_reporter', get_current_user_id() );
		update_post_meta( $id, '_wynd_open', 1 );
		wynd_mail(
			wynd_moderation_email(),
			__( 'New report', 'wyndwares-core' ),
			wynd_report_reasons()[ $reason ],
			$label . "\n\n" . wynd_post_textarea( 'details' ),
			wynd_mod_url( 'reports' ),
			__( 'Open moderation queue', 'wyndwares-core' )
		);
	}
	wynd_flash( __( 'Thanks — our team will take a look.', 'wyndwares-core' ) );
	wynd_back();
}
add_action( 'admin_post_wynd_report', 'wynd_handle_report' );
add_action( 'admin_post_nopriv_wynd_report', 'wynd_handle_report' );

/**
 * Queue counts.
 *
 * @return array{makers:int,listings:int,reports:int,reviews:int,total:int}
 */
function wynd_queue_counts() {
	$makers   = (int) wp_count_posts( 'wynd_maker' )->pending;
	$listings = (int) wp_count_posts( 'wynd_listing' )->pending;
	$reports  = count(
		get_posts(
			array(
				'post_type'      => 'wynd_report',
				'post_status'    => 'private',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_wynd_open', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 1, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		)
	);
	$reviews  = (int) get_comments(
		array(
			'type'   => 'wynd_review',
			'status' => 'hold',
			'count'  => true,
		)
	);
	return array(
		'makers'   => $makers,
		'listings' => $listings,
		'reports'  => $reports,
		'reviews'  => $reviews,
		'total'    => $makers + $listings + $reports + $reviews,
	);
}

/**
 * Moderation menu with a count bubble.
 */
add_action(
	'admin_menu',
	function () {
		$n     = wynd_can_moderate() ? wynd_queue_counts()['total'] : 0;
		$title = __( 'Moderation', 'wyndwares-core' ) . ( $n ? ' <span class="awaiting-mod">' . (int) $n . '</span>' : '' );
		add_submenu_page( 'edit.php?post_type=wynd_listing', __( 'Moderation queue', 'wyndwares-core' ), $title, 'wynd_moderate', 'wynd-moderation', 'wynd_moderation_page', 0 );
	}
);

/**
 * URL of the moderation queue.
 *
 * @param string $anchor Section (makers|listings|reports|reviews).
 * @param array  $args   Query args.
 * @return string
 */
function wynd_mod_url( $anchor = '', $args = array() ) {
	$url = add_query_arg( array_merge( array( 'post_type' => 'wynd_listing', 'page' => 'wynd-moderation' ), $args ), admin_url( 'edit.php' ) );
	return $anchor ? $url . '#' . $anchor : $url;
}

/**
 * Small action form.
 *
 * @param string $do     Action.
 * @param int    $id     Target ID.
 * @param string $label  Button label.
 * @param string $class  Button class.
 * @param bool   $reason Show a reason field.
 * @return string
 */
function wynd_mod_button( $do, $id, $label, $class = 'button', $reason = false ) {
	$out  = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="wynd-mod-form">';
	$out .= '<input type="hidden" name="action" value="wynd_mod"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="id" value="' . esc_attr( $id ) . '">';
	$out .= wp_nonce_field( 'wynd_mod', '_wpnonce', true, false );
	if ( $reason ) {
		$out .= '<input type="text" name="reason" placeholder="' . esc_attr__( 'Reason shown to the maker', 'wyndwares-core' ) . '" class="regular-text"> ';
	}
	$out .= '<button class="' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
	return $out;
}

/**
 * Render the queue.
 */
function wynd_moderation_page() {
	if ( ! wynd_can_moderate() ) {
		return;
	}
	$c = wynd_queue_counts();
	?>
	<div class="wrap wynd-mod">
		<h1><?php esc_html_e( 'Moderation queue', 'wyndwares-core' ); ?></h1>
		<?php if ( isset( $_GET['wynd_done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Done.', 'wyndwares-core' ); ?></p></div>
		<?php endif; ?>
		<p class="wynd-mod__nav">
			<a href="#makers"><?php /* translators: %d: count */ printf( esc_html__( 'New makers (%d)', 'wyndwares-core' ), (int) $c['makers'] ); ?></a> ·
			<a href="#listings"><?php /* translators: %d: count */ printf( esc_html__( 'Listings (%d)', 'wyndwares-core' ), (int) $c['listings'] ); ?></a> ·
			<a href="#reports"><?php /* translators: %d: count */ printf( esc_html__( 'Reports (%d)', 'wyndwares-core' ), (int) $c['reports'] ); ?></a> ·
			<a href="#reviews"><?php /* translators: %d: count */ printf( esc_html__( 'Held reviews (%d)', 'wyndwares-core' ), (int) $c['reviews'] ); ?></a>
		</p>

		<h2 id="makers"><?php esc_html_e( 'Makers waiting for approval', 'wyndwares-core' ); ?></h2>
		<p class="description"><?php /* translators: %s: city */ echo esc_html( sprintf( __( 'Check each applicant makes what they sell and is local to %s (a quick video call or studio visit is ideal). “Approve & verify” adds the verified badge and lets their listings publish without review.', 'wyndwares-core' ), wynd_city() ) ); ?></p>
		<?php
		$makers = get_posts(
			array(
				'post_type'      => 'wynd_maker',
				'post_status'    => 'pending',
				'posts_per_page' => 50,
			)
		);
		if ( ! $makers ) {
			echo '<p><em>' . esc_html__( 'Nothing waiting.', 'wyndwares-core' ) . '</em></p>';
		}
		foreach ( $makers as $m ) :
			$u = get_userdata( $m->post_author );
			?>
			<div class="wynd-mod__card">
				<h3><?php echo esc_html( get_the_title( $m ) ); ?> <small><?php echo esc_html( $u ? $u->display_name . ' · ' . $u->user_email : '' ); ?></small></h3>
				<p><?php echo esc_html( wp_strip_all_tags( get_the_term_list( $m->ID, 'wynd_craft', '', ', ' ) ) ); ?> · <?php echo esc_html( wp_strip_all_tags( get_the_term_list( $m->ID, 'wynd_area', '', ', ' ) ) ); ?> · <?php echo esc_html( wynd_ago( $m->post_date_gmt ) ); ?></p>
				<blockquote><?php echo esc_html( wp_trim_words( $m->post_content, 80 ) ); ?></blockquote>
				<div class="wynd-mod__actions">
					<?php
					echo wynd_mod_button( 'maker_verify', $m->ID, __( 'Approve & verify', 'wyndwares-core' ), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
					echo wynd_mod_button( 'maker_approve', $m->ID, __( 'Approve', 'wyndwares-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					echo wynd_mod_button( 'maker_decline', $m->ID, __( 'Decline', 'wyndwares-core' ), 'button', true ); // phpcs:ignore WordPress.Security.EscapeOutput
					?>
					<a class="button-link" href="<?php echo esc_url( get_edit_post_link( $m->ID ) ); ?>"><?php esc_html_e( 'Edit profile', 'wyndwares-core' ); ?></a>
				</div>
			</div>
		<?php endforeach; ?>

		<h2 id="listings"><?php esc_html_e( 'Listings waiting for review', 'wyndwares-core' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Approve if it’s handmade by the maker, honestly described and photographed, and allowed under the marketplace rules.', 'wyndwares-core' ); ?></p>
		<?php
		$listings = get_posts(
			array(
				'post_type'      => 'wynd_listing',
				'post_status'    => 'pending',
				'posts_per_page' => 50,
			)
		);
		if ( ! $listings ) {
			echo '<p><em>' . esc_html__( 'Nothing waiting.', 'wyndwares-core' ) . '</em></p>';
		}
		foreach ( $listings as $l ) :
			$maker = wynd_listing_maker( $l->ID );
			$kind  = wynd_listing_data( $l->ID )['kind'];
			?>
			<div class="wynd-mod__card wynd-mod__card--media">
				<?php echo get_the_post_thumbnail( $l->ID, 'thumbnail' ); ?>
				<div>
					<h3><?php echo esc_html( get_the_title( $l ) ); ?> <small><?php echo esc_html( wynd_kinds()[ $kind ] . ' · ' . wp_strip_all_tags( wynd_price_label( $l->ID ) ) ); ?></small></h3>
					<p><?php echo esc_html( $maker ? get_the_title( $maker ) : '—' ); ?><?php echo ( $maker && 'publish' !== get_post_status( $maker ) ) ? ' · <strong>' . esc_html__( 'maker not yet approved', 'wyndwares-core' ) . '</strong>' : ''; ?> · <?php echo esc_html( wynd_ago( $l->post_modified_gmt ) ); ?></p>
					<blockquote><?php echo esc_html( wp_trim_words( $l->post_content, 60 ) ); ?></blockquote>
					<div class="wynd-mod__actions">
						<?php
						echo wynd_mod_button( 'listing_approve', $l->ID, __( 'Approve', 'wyndwares-core' ), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
						echo wynd_mod_button( 'listing_reject', $l->ID, __( 'Send back', 'wyndwares-core' ), 'button', true ); // phpcs:ignore WordPress.Security.EscapeOutput
						?>
						<a class="button-link" href="<?php echo esc_url( get_preview_post_link( $l ) ); ?>" target="_blank"><?php esc_html_e( 'Preview', 'wyndwares-core' ); ?></a>
						<a class="button-link" href="<?php echo esc_url( get_edit_post_link( $l->ID ) ); ?>"><?php esc_html_e( 'Edit', 'wyndwares-core' ); ?></a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

		<h2 id="reports"><?php esc_html_e( 'Open reports', 'wyndwares-core' ); ?></h2>
		<?php
		$reports = get_posts(
			array(
				'post_type'      => 'wynd_report',
				'post_status'    => 'private',
				'posts_per_page' => 50,
				'meta_key'       => '_wynd_open', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 1, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( ! $reports ) {
			echo '<p><em>' . esc_html__( 'No open reports.', 'wyndwares-core' ) . '</em></p>';
		}
		foreach ( $reports as $r ) :
			$type   = get_post_meta( $r->ID, '_wynd_target_type', true );
			$target = (int) get_post_meta( $r->ID, '_wynd_target', true );
			$rep    = get_userdata( (int) get_post_meta( $r->ID, '_wynd_reporter', true ) );
			if ( 'review' === $type ) {
				$rc   = get_comment( $target );
				$link = $rc ? get_permalink( $rc->comment_post_ID ) . '#review-' . $target : '';
				$what = $rc ? '“' . wp_trim_words( $rc->comment_content, 30 ) . '”' : __( '(deleted review)', 'wyndwares-core' );
			} elseif ( 'thread' === $type ) {
				$link = wynd_dashboard_url( 'messages', array( 'thread' => $target ) );
				$what = get_the_title( $target );
			} else {
				$link = get_permalink( $target );
				$what = get_the_title( $target );
			}
			?>
			<div class="wynd-mod__card">
				<h3><?php echo esc_html( wynd_report_reasons()[ get_post_meta( $r->ID, '_wynd_reason', true ) ] ?? '' ); ?> <small><?php echo esc_html( ucfirst( $type ) . ' · ' . wynd_ago( $r->post_date_gmt ) . ' · ' . ( $rep ? $rep->display_name : __( 'Guest', 'wyndwares-core' ) ) ); ?></small></h3>
				<p><a href="<?php echo esc_url( $link ); ?>" target="_blank"><?php echo esc_html( $what ); ?></a></p>
				<?php if ( get_post_meta( $r->ID, '_wynd_details', true ) ) : ?>
					<blockquote><?php echo esc_html( get_post_meta( $r->ID, '_wynd_details', true ) ); ?></blockquote>
				<?php endif; ?>
				<div class="wynd-mod__actions">
					<?php
					if ( 'thread' !== $type ) {
						echo wynd_mod_button( 'report_hide', $r->ID, __( 'Hide content & resolve', 'wyndwares-core' ), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					echo wynd_mod_button( 'report_resolve', $r->ID, __( 'Resolve — no action', 'wyndwares-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					?>
				</div>
			</div>
		<?php endforeach; ?>

		<h2 id="reviews"><?php esc_html_e( 'Reviews held for checking', 'wyndwares-core' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Reviews containing links, or all reviews when “hold reviews” is on in Settings.', 'wyndwares-core' ); ?></p>
		<?php
		$held = get_comments(
			array(
				'type'   => 'wynd_review',
				'status' => 'hold',
				'number' => 50,
			)
		);
		if ( ! $held ) {
			echo '<p><em>' . esc_html__( 'Nothing held.', 'wyndwares-core' ) . '</em></p>';
		}
		foreach ( $held as $h ) :
			?>
			<div class="wynd-mod__card">
				<h3><?php echo esc_html( get_the_title( $h->comment_post_ID ) ); ?> <small><?php echo esc_html( str_repeat( '★', (int) get_comment_meta( $h->comment_ID, 'rating', true ) ) . ' · ' . $h->comment_author ); ?></small></h3>
				<blockquote><?php echo esc_html( $h->comment_content ); ?></blockquote>
				<div class="wynd-mod__actions">
					<?php
					echo wynd_mod_button( 'review_approve', $h->comment_ID, __( 'Publish', 'wyndwares-core' ), 'button button-primary' ); // phpcs:ignore WordPress.Security.EscapeOutput
					echo wynd_mod_button( 'review_delete', $h->comment_ID, __( 'Delete', 'wyndwares-core' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Moderation actions.
 */
add_action(
	'admin_post_wynd_mod',
	function () {
		if ( ! wynd_can_moderate() ) {
			wp_die( esc_html__( 'Not allowed.', 'wyndwares-core' ), 403 );
		}
		check_admin_referer( 'wynd_mod' );
		$do     = sanitize_key( wynd_post_text( 'do' ) );
		$id     = absint( wynd_post_text( 'id' ) );
		$reason = wynd_post_text( 'reason' );
		$me     = get_current_user_id();

		switch ( $do ) {
			case 'maker_verify':
			case 'maker_approve':
				if ( 'wynd_maker' !== get_post_type( $id ) ) {
					break;
				}
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
				delete_post_meta( $id, '_wynd_rejected' );
				if ( 'maker_verify' === $do ) {
					wynd_set_verified( $id, true );
				}
				$owner = (int) get_post_field( 'post_author', $id );
				wynd_mail(
					wynd_user_email( $owner ),
					__( 'Your shop is approved', 'wyndwares-core' ),
					__( 'Welcome to the lane!', 'wyndwares-core' ),
					__( "Your maker profile is live. Add or finish your listings — each new listing is checked by our team before it appears (verified makers publish straight away).\n\nTip: shops with at least three listings and clear photos get far more enquiries.", 'wyndwares-core' ),
					wynd_dashboard_url( 'listings' ),
					__( 'Add a listing', 'wyndwares-core' )
				);
				break;

			case 'maker_decline':
				if ( 'wynd_maker' !== get_post_type( $id ) ) {
					break;
				}
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'draft',
					)
				);
				update_post_meta( $id, '_wynd_rejected', $reason ? $reason : __( 'We couldn’t confirm the shop meets the marketplace rules.', 'wyndwares-core' ) );
				wynd_mail(
					wynd_user_email( (int) get_post_field( 'post_author', $id ) ),
					__( 'About your maker application', 'wyndwares-core' ),
					__( 'We can’t approve your shop yet', 'wyndwares-core' ),
					( $reason ? $reason . "\n\n" : '' ) . __( 'You’re welcome to update your profile and reply to this email — we’re happy to take another look.', 'wyndwares-core' ),
					wynd_dashboard_url( 'profile' ),
					__( 'Update profile', 'wyndwares-core' )
				);
				break;

			case 'listing_approve':
				if ( 'wynd_listing' === get_post_type( $id ) ) {
					wp_update_post(
						array(
							'ID'          => $id,
							'post_status' => 'publish',
						)
					);
					delete_post_meta( $id, '_wynd_rejected' );
					wynd_mail(
						wynd_user_email( (int) get_post_field( 'post_author', $id ) ),
						__( 'Your listing is live', 'wyndwares-core' ),
						/* translators: %s: listing */
						sprintf( __( '“%s” is live', 'wyndwares-core' ), get_the_title( $id ) ),
						__( 'Neighbours can now find it, save it and send requests.', 'wyndwares-core' ),
						get_permalink( $id ),
						__( 'View listing', 'wyndwares-core' )
					);
				}
				break;

			case 'listing_reject':
				if ( 'wynd_listing' === get_post_type( $id ) ) {
					wp_update_post(
						array(
							'ID'          => $id,
							'post_status' => 'draft',
						)
					);
					$why = $reason ? $reason : __( 'Please check it follows the listing guidelines.', 'wyndwares-core' );
					update_post_meta( $id, '_wynd_rejected', $why );
					wynd_mail(
						wynd_user_email( (int) get_post_field( 'post_author', $id ) ),
						__( 'Your listing needs a change', 'wyndwares-core' ),
						/* translators: %s: listing */
						sprintf( __( '“%s” needs a change', 'wyndwares-core' ), get_the_title( $id ) ),
						$why . "\n\n" . __( 'Edit it from your dashboard and submit it again.', 'wyndwares-core' ),
						wynd_dashboard_url( 'listings' ),
						__( 'Edit listing', 'wyndwares-core' )
					);
				}
				break;

			case 'report_hide':
			case 'report_resolve':
				if ( 'wynd_report' !== get_post_type( $id ) ) {
					break;
				}
				if ( 'report_hide' === $do ) {
					$type   = get_post_meta( $id, '_wynd_target_type', true );
					$target = (int) get_post_meta( $id, '_wynd_target', true );
					if ( 'review' === $type ) {
						wp_set_comment_status( $target, 'hold' );
					} elseif ( in_array( get_post_type( $target ), array( 'wynd_listing', 'wynd_maker' ), true ) ) {
						wp_update_post(
							array(
								'ID'          => $target,
								'post_status' => 'draft',
							)
						);
						update_post_meta( $target, '_wynd_rejected', __( 'Hidden after a community report. Contact us if you think this is a mistake.', 'wyndwares-core' ) );
					}
				}
				update_post_meta( $id, '_wynd_open', 0 );
				update_post_meta( $id, '_wynd_resolved_by', $me );
				break;

			case 'review_approve':
				wp_set_comment_status( $id, 'approve' );
				break;

			case 'review_delete':
				$c = get_comment( $id );
				if ( $c && 'wynd_review' === $c->comment_type ) {
					$order = (int) get_comment_meta( $id, '_wynd_order', true );
					wp_delete_comment( $id, true );
					if ( $order ) {
						update_post_meta( $order, '_wynd_reviewed', 0 );
					}
				}
				break;

			case 'verify':
			case 'unverify':
				if ( 'wynd_maker' === get_post_type( $id ) ) {
					wynd_set_verified( $id, 'verify' === $do );
				}
				wp_safe_redirect( admin_url( 'edit.php?post_type=wynd_maker&wynd_done=1' ) );
				exit;
		}
		wp_safe_redirect( wynd_mod_url( '', array( 'wynd_done' => 1 ) ) );
		exit;
	}
);

/**
 * Set / clear the verified badge; publish pending listings when verifying.
 *
 * @param int  $maker_id Maker.
 * @param bool $on       Verified.
 */
function wynd_set_verified( $maker_id, $on ) {
	update_post_meta( $maker_id, '_wynd_verified', $on ? 1 : 0 );
	if ( $on ) {
		update_post_meta( $maker_id, '_wynd_verified_on', time() );
		if ( wynd_opt( 'auto_publish' ) ) {
			$pending = get_posts(
				array(
					'post_type'      => 'wynd_listing',
					'post_status'    => 'pending',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'author'         => (int) get_post_field( 'post_author', $maker_id ),
				)
			);
			foreach ( $pending as $lid ) {
				wp_update_post(
					array(
						'ID'          => $lid,
						'post_status' => 'publish',
					)
				);
			}
		}
	}
	wynd_sync_maker_listings( $maker_id );
}
