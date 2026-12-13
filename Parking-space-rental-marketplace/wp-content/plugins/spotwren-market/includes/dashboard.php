<?php
/**
 * [spotwren_account] — driver and host dashboard.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dashboard tabs available to a user.
 *
 * @param int $uid User.
 * @return array<string,string>
 */
function spw_account_tabs( $uid ) {
	$tabs = array(
		'overview' => __( 'Overview', 'spotwren' ),
		'trips'    => __( 'My bookings', 'spotwren' ),
	);
	if ( spw_is_host( $uid ) ) {
		$tabs['requests'] = __( 'Host bookings', 'spotwren' );
		$tabs['spaces']   = __( 'My spaces', 'spotwren' );
		$tabs['reviews']  = __( 'Reviews', 'spotwren' );
	}
	$tabs['messages'] = __( 'Messages', 'spotwren' );
	$tabs['profile']  = __( 'Profile', 'spotwren' );
	return $tabs;
}

add_shortcode(
	'spotwren_account',
	function () {
		if ( ! is_user_logged_in() ) {
			return spw_login_form();
		}
		$uid  = get_current_user_id();
		$tabs = spw_account_tabs( $uid );
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'overview'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'space' === $tab && spw_is_host( $uid ) ) {
			$active = 'spaces';
		} else {
			$tab    = isset( $tabs[ $tab ] ) ? $tab : 'overview';
			$active = $tab;
		}
		$unread = spw_unread_count( $uid );
		ob_start();
		?>
		<div class="spw-account">
			<nav class="spw-account__nav" aria-label="<?php esc_attr_e( 'Account', 'spotwren' ); ?>">
				<div class="spw-account__me">
					<?php echo get_avatar( $uid, 56 ); ?>
					<div><strong><?php echo esc_html( wp_get_current_user()->display_name ); ?></strong>
						<span class="spw-muted"><?php echo spw_is_host( $uid ) ? esc_html__( 'Driver & host', 'spotwren' ) : esc_html__( 'Driver', 'spotwren' ); ?><?php echo spw_is_verified( $uid ) ? ' · ' . esc_html__( 'Verified', 'spotwren' ) : ''; ?></span></div>
				</div>
				<ul>
					<?php foreach ( $tabs as $k => $label ) : ?>
						<li><a href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => $k ) ) ); ?>" <?php echo $k === $active ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?><?php echo 'messages' === $k && $unread ? ' <span class="spw-badge" data-unread>' . (int) $unread . '</span>' : ''; ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Sign out', 'spotwren' ); ?></a></li>
				</ul>
			</nav>
			<div class="spw-account__main">
				<?php echo spw_notice(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php
				$fn = 'spw_tab_' . str_replace( '-', '_', $tab );
				if ( function_exists( $fn ) ) {
					echo $fn( $uid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
);

/**
 * Overview tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_overview( $uid ) {
	$trips    = spw_user_bookings( $uid, 'driver', 50 );
	$upcoming = array_filter( $trips, fn( $b ) => in_array( spw_booking_status( $b ), array( 'confirmed', 'active', 'requested' ), true ) );
	$host     = spw_is_host( $uid );
	$incoming = $host ? array_filter( spw_user_bookings( $uid, 'host', 100 ), fn( $b ) => 'requested' === spw_booking_status( $b ) ) : array();
	$earned   = 0;
	if ( $host ) {
		foreach ( spw_user_bookings( $uid, 'host', 500 ) as $b ) {
			if ( 'completed' === spw_booking_status( $b ) ) {
				$earned += (float) $b->subtotal - (float) $b->host_fee;
			}
		}
	}
	ob_start();
	?>
	<h2><?php /* translators: %s: first name */ printf( esc_html__( 'Hi %s', 'spotwren' ), esc_html( wp_get_current_user()->first_name ? wp_get_current_user()->first_name : wp_get_current_user()->display_name ) ); ?></h2>
	<div class="spw-stats">
		<div class="spw-stat"><span class="spw-stat__n" data-count="<?php echo (int) count( $upcoming ); ?>"><?php echo (int) count( $upcoming ); ?></span><span><?php esc_html_e( 'Upcoming bookings', 'spotwren' ); ?></span></div>
		<div class="spw-stat"><span class="spw-stat__n" data-count="<?php echo (int) spw_unread_count( $uid ); ?>"><?php echo (int) spw_unread_count( $uid ); ?></span><span><?php esc_html_e( 'Unread messages', 'spotwren' ); ?></span></div>
		<?php if ( $host ) : ?>
			<div class="spw-stat"><span class="spw-stat__n"><?php echo (int) count( $incoming ); ?></span><span><?php esc_html_e( 'Requests to answer', 'spotwren' ); ?></span></div>
			<div class="spw-stat"><span class="spw-stat__n"><?php echo esc_html( spw_money( $earned ) ); ?></span><span><?php esc_html_e( 'Earned from completed bookings', 'spotwren' ); ?></span></div>
		<?php endif; ?>
	</div>
	<?php if ( $incoming ) : ?>
		<h3><?php esc_html_e( 'Waiting for your answer', 'spotwren' ); ?></h3>
		<?php
		foreach ( array_slice( $incoming, 0, 3 ) as $b ) {
			echo spw_booking_card( $b, 'host' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	<?php endif; ?>
	<h3><?php esc_html_e( 'Your next bookings', 'spotwren' ); ?></h3>
	<?php if ( $upcoming ) : ?>
		<?php
		foreach ( array_slice( array_reverse( $upcoming ), 0, 3 ) as $b ) {
			echo spw_booking_card( $b, 'driver' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	<?php else : ?>
		<div class="spw-empty"><p><?php esc_html_e( 'No upcoming bookings.', 'spotwren' ); ?></p><a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'spw_space' ) ); ?>"><?php esc_html_e( 'Find parking', 'spotwren' ); ?></a></div>
	<?php endif; ?>
	<?php if ( ! $host ) : ?>
		<div class="spw-cta-card">
			<div><h3><?php esc_html_e( 'Have an empty driveway or garage?', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Turn on hosting to list it. Your driver bookings stay in the same account.', 'spotwren' ); ?></p></div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="spw_become_host"><?php wp_nonce_field( 'spw_become_host' ); ?><button class="btn btn--accent"><?php esc_html_e( 'Start hosting', 'spotwren' ); ?></button></form>
		</div>
	<?php endif; ?>
	<?php
	return ob_get_clean();
}

/**
 * One booking card.
 *
 * @param object $b  Booking.
 * @param string $as driver|host.
 * @return string
 */
function spw_booking_card( $b, $as ) {
	$status = spw_booking_status( $b );
	$labels = spw_status_labels();
	$other  = get_userdata( 'host' === $as ? (int) $b->driver_id : (int) $b->host_id );
	$thread = spw_thread_key( (int) $b->space_id, (int) $b->driver_id );
	$focus  = isset( $_GET['booking'] ) && (int) $_GET['booking'] === (int) $b->id; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$review = 'driver' === $as && 'completed' === $status ? spw_booking_review( (int) $b->id ) : null;
	ob_start();
	?>
	<article class="spw-booking spw-booking--<?php echo esc_attr( $status ); ?> <?php echo $focus ? 'is-focus' : ''; ?>" id="booking-<?php echo (int) $b->id; ?>" data-reveal>
		<a class="spw-booking__img" href="<?php echo esc_url( get_permalink( (int) $b->space_id ) ); ?>"><?php echo get_the_post_thumbnail( (int) $b->space_id, 'thumbnail' ); ?></a>
		<div class="spw-booking__body">
			<div class="spw-booking__top">
				<span class="spw-status spw-status--<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $labels[ $status ] ?? $status ); ?></span>
				<span class="spw-muted">#SW<?php echo (int) $b->id; ?> · <?php echo esc_html( spw_modes()[ $b->mode ]['label'] ?? '' ); ?><?php echo $b->instant ? ' · ' . esc_html__( 'Instant', 'spotwren' ) : ''; ?></span>
			</div>
			<h4><a href="<?php echo esc_url( get_permalink( (int) $b->space_id ) ); ?>"><?php echo esc_html( get_the_title( (int) $b->space_id ) ); ?></a></h4>
			<p class="spw-booking__when"><?php echo esc_html( spw_interval_label( $b->start_at, $b->end_at, $b->mode ) ); ?></p>
			<p class="spw-muted"><?php echo esc_html( $b->vehicle . ' · ' . $b->plate ); ?> · <?php echo 'host' === $as ? esc_html__( 'Driver', 'spotwren' ) : esc_html__( 'Host', 'spotwren' ); ?>: <?php echo esc_html( $other ? $other->display_name : '—' ); ?></p>
			<?php if ( 'driver' === $as && in_array( $status, array( 'confirmed', 'active' ), true ) ) : ?>
				<div class="spw-access">
					<strong><?php esc_html_e( 'Address', 'spotwren' ); ?></strong> <?php echo esc_html( get_post_meta( (int) $b->space_id, '_spw_address', true ) ); ?>
					<?php $ins = get_post_meta( (int) $b->space_id, '_spw_instructions', true ); ?>
					<?php if ( $ins ) : ?>
						<br><strong><?php esc_html_e( 'Access', 'spotwren' ); ?></strong> <?php echo esc_html( $ins ); ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<div class="spw-booking__side">
			<?php if ( 'host' === $as ) : ?>
				<strong class="spw-booking__price"><?php echo esc_html( spw_money( (float) $b->subtotal - (float) $b->host_fee ) ); ?></strong>
				<span class="spw-muted"><?php esc_html_e( 'your payout', 'spotwren' ); ?></span>
			<?php else : ?>
				<strong class="spw-booking__price"><?php echo esc_html( spw_money( $b->total ) ); ?></strong>
				<span class="spw-muted"><?php esc_html_e( 'total', 'spotwren' ); ?></span>
			<?php endif; ?>
			<div class="spw-booking__actions">
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => 'messages', 'thread' => $thread ) ) ); ?>"><?php esc_html_e( 'Message', 'spotwren' ); ?></a>
				<?php if ( 'host' === $as && 'requested' === $status ) : ?>
					<?php echo spw_booking_button( $b, 'accept', __( 'Accept', 'spotwren' ), 'btn--primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo spw_booking_button( $b, 'decline', __( 'Decline', 'spotwren' ), 'btn--ghost' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php elseif ( in_array( $status, array( 'requested', 'confirmed' ), true ) ) : ?>
					<?php
					$warn = 'driver' === $as && spw_is_late_cancel( $b ) ? __( 'This is inside the cancellation window and may not be refunded. Cancel anyway?', 'spotwren' ) : __( 'Cancel this booking?', 'spotwren' );
					echo spw_booking_button( $b, 'cancel', __( 'Cancel', 'spotwren' ), 'btn--ghost', $warn ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( 'driver' === $as && 'completed' === $status && ! $review ) : ?>
			<form class="spw-review-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="spw_review"><input type="hidden" name="booking_id" value="<?php echo (int) $b->id; ?>">
				<?php wp_nonce_field( 'spw_review_' . (int) $b->id ); ?>
				<fieldset class="spw-rate"><legend><?php esc_html_e( 'How was the space?', 'spotwren' ); ?></legend>
					<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
						<input type="radio" id="r<?php echo (int) $b->id . '-' . $i; ?>" name="rating" value="<?php echo (int) $i; ?>" required><label for="r<?php echo (int) $b->id . '-' . $i; ?>" title="<?php echo (int) $i; ?>">★</label>
					<?php endfor; ?>
				</fieldset>
				<p class="spw-field"><label for="ra<?php echo (int) $b->id; ?>"><?php esc_html_e( 'Ease of access', 'spotwren' ); ?></label>
					<select id="ra<?php echo (int) $b->id; ?>" name="access_rating"><option value="5"><?php esc_html_e( 'Easy to find and enter', 'spotwren' ); ?></option><option value="4"><?php esc_html_e( 'Mostly easy', 'spotwren' ); ?></option><option value="3"><?php esc_html_e( 'Took some effort', 'spotwren' ); ?></option><option value="2"><?php esc_html_e( 'Hard', 'spotwren' ); ?></option></select></p>
				<p class="spw-field"><label for="rb<?php echo (int) $b->id; ?>"><?php esc_html_e( 'Your review', 'spotwren' ); ?></label><textarea id="rb<?php echo (int) $b->id; ?>" name="body" rows="3" minlength="20" maxlength="1500" required></textarea></p>
				<button class="btn btn--primary btn--sm"><?php esc_html_e( 'Submit review', 'spotwren' ); ?></button>
			</form>
		<?php elseif ( $review ) : ?>
			<p class="spw-booking__reviewed spw-muted"><?php echo 'approved' === $review->status ? esc_html__( 'Your review is published.', 'spotwren' ) : ( 'pending' === $review->status ? esc_html__( 'Your review is waiting for moderation.', 'spotwren' ) : esc_html__( 'Your review was not published.', 'spotwren' ) ); ?></p>
		<?php endif; ?>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * Small POST button for booking actions.
 *
 * @param object $b       Booking.
 * @param string $do      Action.
 * @param string $label   Label.
 * @param string $class   Class.
 * @param string $confirm Confirm text.
 * @return string
 */
function spw_booking_button( $b, $do, $label, $class, $confirm = '' ) {
	return '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $confirm ? ' data-confirm="' . esc_attr( $confirm ) . '"' : '' ) . '>'
		. '<input type="hidden" name="action" value="spw_booking_action"><input type="hidden" name="do" value="' . esc_attr( $do ) . '"><input type="hidden" name="booking_id" value="' . (int) $b->id . '">'
		. wp_nonce_field( 'spw_booking_' . (int) $b->id, '_wpnonce', true, false )
		. '<button class="btn btn--sm ' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></form>';
}

/**
 * Driver bookings tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_trips( $uid ) {
	$rows = spw_user_bookings( $uid, 'driver' );
	$out  = '<h2>' . esc_html__( 'My bookings', 'spotwren' ) . '</h2>';
	if ( ! $rows ) {
		return $out . '<div class="spw-empty"><p>' . esc_html__( 'You have not booked a space yet.', 'spotwren' ) . '</p><a class="btn btn--primary" href="' . esc_url( get_post_type_archive_link( 'spw_space' ) ) . '">' . esc_html__( 'Find parking', 'spotwren' ) . '</a></div>';
	}
	foreach ( $rows as $b ) {
		$out .= spw_booking_card( $b, 'driver' );
	}
	return $out;
}

/**
 * Host bookings tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_requests( $uid ) {
	$rows = spw_user_bookings( $uid, 'host' );
	$out  = '<h2>' . esc_html__( 'Bookings at your spaces', 'spotwren' ) . '</h2>';
	if ( ! $rows ) {
		return $out . '<div class="spw-empty"><p>' . esc_html__( 'No bookings yet. Live spaces with clear photos and an instant-book option get booked first.', 'spotwren' ) . '</p></div>';
	}
	usort( $rows, fn( $a, $b ) => ( 'requested' === spw_booking_status( $b ) ) <=> ( 'requested' === spw_booking_status( $a ) ) );
	foreach ( $rows as $b ) {
		$out .= spw_booking_card( $b, 'host' );
	}
	return $out;
}

/**
 * Host spaces tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_spaces( $uid ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'spw_space',
			'author'         => $uid,
			'post_status'    => array( 'publish', 'pending', 'draft' ),
			'posts_per_page' => 50,
		)
	);
	ob_start();
	?>
	<div class="spw-head-row"><h2><?php esc_html_e( 'My spaces', 'spotwren' ); ?></h2><a class="btn btn--primary" href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => 'space' ) ) ); ?>"><?php esc_html_e( 'Add a space', 'spotwren' ); ?></a></div>
	<?php if ( ! $q->have_posts() ) : ?>
		<div class="spw-empty"><p><?php esc_html_e( 'List your first driveway, garage or bay. It takes about five minutes.', 'spotwren' ); ?></p></div>
	<?php endif; ?>
	<div class="spw-my-spaces">
		<?php
		foreach ( $q->posts as $p ) :
			$st    = get_post_status( $p );
			$note  = get_post_meta( $p->ID, '_spw_mod_note', true );
			$label = 'publish' === $st ? __( 'Live', 'spotwren' ) : ( 'pending' === $st ? __( 'In review', 'spotwren' ) : ( $note ? __( 'Changes requested', 'spotwren' ) : __( 'Paused', 'spotwren' ) ) );
			$price = spw_headline_price( $p->ID );
			?>
			<article class="spw-my-space" data-reveal>
				<?php echo get_the_post_thumbnail( $p->ID, 'thumbnail' ); ?>
				<div>
					<span class="spw-status spw-status--<?php echo esc_attr( $st ); ?>"><?php echo esc_html( $label ); ?></span>
					<h4><?php echo 'publish' === $st ? '<a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' : esc_html( get_the_title( $p ) ); ?></h4>
					<p class="spw-muted"><?php echo $price ? esc_html( spw_money( $price['amount'] ) . ' / ' . $price['unit'] ) : ''; ?> · <?php /* translators: %d: count */ printf( esc_html( _n( '%d review', '%d reviews', (int) get_post_meta( $p->ID, '_spw_reviews', true ), 'spotwren' ) ), (int) get_post_meta( $p->ID, '_spw_reviews', true ) ); ?></p>
					<?php if ( $note && 'draft' === $st ) : ?><p class="spw-mod-note"><?php echo esc_html( $note ); ?></p><?php endif; ?>
				</div>
				<div class="spw-my-space__actions">
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => 'space', 'id' => $p->ID ) ) ); ?>"><?php esc_html_e( 'Edit', 'spotwren' ); ?></a>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="spw_toggle_space"><input type="hidden" name="space_id" value="<?php echo (int) $p->ID; ?>"><?php wp_nonce_field( 'spw_toggle_space_' . $p->ID ); ?><button class="btn btn--ghost btn--sm"><?php echo 'draft' === $st ? esc_html__( 'Resubmit', 'spotwren' ) : esc_html__( 'Pause', 'spotwren' ); ?></button></form>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Add/edit space tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_space( $uid ) {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! spw_is_host( $uid ) ) {
		return '';
	}
	return '<h2>' . ( $id ? esc_html__( 'Edit space', 'spotwren' ) : esc_html__( 'List a space', 'spotwren' ) ) . '</h2>' . spw_space_form( $id );
}

/**
 * Host reviews tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_reviews( $uid ) {
	$rows = array_merge( spw_reviews( array( 'host_id' => $uid, 'limit' => 50 ) ), spw_reviews( array( 'host_id' => $uid, 'limit' => 50, 'status' => 'pending' ) ) );
	$r    = spw_host_rating( $uid );
	ob_start();
	?>
	<h2><?php esc_html_e( 'Reviews of your spaces', 'spotwren' ); ?></h2>
	<p class="spw-muted"><?php echo $r['count'] ? spw_stars( $r['avg'] ) . ' ' . esc_html( number_format_i18n( $r['avg'], 2 ) . ' · ' . sprintf( /* translators: %d: count */ _n( '%d published review', '%d published reviews', $r['count'], 'spotwren' ), $r['count'] ) ) : esc_html__( 'No published reviews yet.', 'spotwren' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php foreach ( $rows as $rv ) : ?>
		<div class="spw-review-wrap">
			<?php if ( 'pending' === $rv->status ) : ?><span class="spw-status spw-status--pending"><?php esc_html_e( 'In moderation', 'spotwren' ); ?></span><?php endif; ?>
			<?php echo spw_review_html( $rv, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( 'approved' === $rv->status && ! $rv->reply ) : ?>
				<form class="spw-reply-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="spw_review_reply"><input type="hidden" name="review_id" value="<?php echo (int) $rv->id; ?>"><?php wp_nonce_field( 'spw_reply_' . $rv->id ); ?>
					<label class="screen-reader-text" for="rp<?php echo (int) $rv->id; ?>"><?php esc_html_e( 'Public reply', 'spotwren' ); ?></label>
					<textarea id="rp<?php echo (int) $rv->id; ?>" name="reply" rows="2" maxlength="800" placeholder="<?php esc_attr_e( 'Write a public reply…', 'spotwren' ); ?>" required></textarea>
					<button class="btn btn--ghost btn--sm"><?php esc_html_e( 'Reply', 'spotwren' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
	<?php
	return ob_get_clean();
}

/**
 * Messages tab: thread list and open thread.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_messages( $uid ) {
	$threads = spw_user_threads( $uid );
	$open    = isset( $_GET['thread'] ) ? sanitize_text_field( wp_unslash( $_GET['thread'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! $open && $threads ) {
		$open = $threads[0]->thread;
	}
	$can = $open && spw_can_read_thread( $open, $uid );
	ob_start();
	?>
	<h2><?php esc_html_e( 'Messages', 'spotwren' ); ?></h2>
	<p class="spw-muted"><?php esc_html_e( 'Keep conversations and payments on Spotwren. Never share card details in messages.', 'spotwren' ); ?></p>
	<div class="spw-inbox">
		<ul class="spw-threads">
			<?php if ( ! $threads ) : ?>
				<li class="spw-muted"><?php esc_html_e( 'No conversations yet. Ask a host a question from any space page.', 'spotwren' ); ?></li>
			<?php endif; ?>
			<?php
			foreach ( $threads as $t ) :
				$p = spw_parse_thread( $t->thread );
				if ( ! $p ) {
					continue;
				}
				$other = get_userdata( $uid === $p['host'] ? $p['driver'] : $p['host'] );
				?>
				<li><a href="<?php echo esc_url( spw_page_url( 'account', array( 'tab' => 'messages', 'thread' => $t->thread ) ) ); ?>" <?php echo $t->thread === $open ? 'aria-current="true"' : ''; ?>>
					<?php echo get_avatar( $other ? $other->ID : 0, 40 ); ?>
					<span><strong><?php echo esc_html( $other ? $other->display_name : '—' ); ?></strong><small><?php echo esc_html( get_the_title( $p['space'] ) ); ?></small></span>
					<?php if ( (int) $t->unread ) : ?><span class="spw-badge"><?php echo (int) $t->unread; ?></span><?php endif; ?>
				</a></li>
			<?php endforeach; ?>
		</ul>
		<div class="spw-thread">
			<?php if ( $can ) : ?>
				<?php $p = spw_parse_thread( $open ); ?>
				<header class="spw-thread__head"><a href="<?php echo esc_url( get_permalink( $p['space'] ) ); ?>"><?php echo esc_html( get_the_title( $p['space'] ) ); ?></a></header>
				<ol class="spw-thread__list" data-thread="<?php echo esc_attr( $open ); ?>" aria-live="polite">
					<?php
					foreach ( spw_thread_messages( $open, $uid ) as $m ) {
						echo spw_message_html( $m, $uid ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</ol>
				<form class="spw-thread__form" data-thread="<?php echo esc_attr( $open ); ?>">
					<label class="screen-reader-text" for="spw-reply"><?php esc_html_e( 'Message', 'spotwren' ); ?></label>
					<textarea id="spw-reply" name="body" rows="2" maxlength="2000" required placeholder="<?php esc_attr_e( 'Write a message…', 'spotwren' ); ?>"></textarea>
					<button class="btn btn--primary"><?php esc_html_e( 'Send', 'spotwren' ); ?></button>
				</form>
			<?php else : ?>
				<p class="spw-muted spw-center"><?php esc_html_e( 'Select a conversation.', 'spotwren' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Profile tab.
 *
 * @param int $uid User.
 * @return string
 */
function spw_tab_profile( $uid ) {
	$u = get_userdata( $uid );
	ob_start();
	?>
	<h2><?php esc_html_e( 'Profile', 'spotwren' ); ?></h2>
	<form class="spw-profile" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="spw_profile"><?php wp_nonce_field( 'spw_profile' ); ?>
		<div class="spw-grid-2">
			<p class="spw-field"><label for="pf-name"><?php esc_html_e( 'Public name', 'spotwren' ); ?></label><input id="pf-name" name="display_name" maxlength="50" value="<?php echo esc_attr( $u->display_name ); ?>"></p>
			<p class="spw-field"><label for="pf-phone"><?php esc_html_e( 'Phone', 'spotwren' ); ?> <span class="spw-opt"><?php esc_html_e( 'private, for moderators', 'spotwren' ); ?></span></label><input id="pf-phone" name="phone" type="tel" maxlength="24" value="<?php echo esc_attr( get_user_meta( $uid, 'spw_phone', true ) ); ?>"></p>
		</div>
		<p class="spw-field"><label for="pf-bio"><?php esc_html_e( 'About you', 'spotwren' ); ?></label><textarea id="pf-bio" name="bio" rows="4" maxlength="600"><?php echo esc_textarea( $u->description ); ?></textarea></p>
		<?php if ( spw_is_host( $uid ) ) : ?>
			<p class="spw-field"><label for="pf-resp"><?php esc_html_e( 'Typical response time', 'spotwren' ); ?></label>
				<select id="pf-resp" name="response">
					<?php foreach ( array( 'hour' => __( 'Within an hour', 'spotwren' ), 'few' => __( 'Within a few hours', 'spotwren' ), 'day' => __( 'Within a day', 'spotwren' ) ) as $k => $l ) : ?>
						<option value="<?php echo esc_attr( $k ); ?>" <?php selected( get_user_meta( $uid, 'spw_response', true ), $k ); ?>><?php echo esc_html( $l ); ?></option>
					<?php endforeach; ?>
				</select></p>
		<?php endif; ?>
		<p class="spw-field"><label for="pf-avatar"><?php esc_html_e( 'Profile photo', 'spotwren' ); ?></label><input id="pf-avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"></p>
		<button class="btn btn--primary"><?php esc_html_e( 'Save profile', 'spotwren' ); ?></button>
		<?php if ( spw_is_host( $uid ) ) : ?>
			<a class="btn btn--ghost" href="<?php echo esc_url( get_author_posts_url( $uid ) ); ?>"><?php esc_html_e( 'View public profile', 'spotwren' ); ?></a>
		<?php endif; ?>
	</form>
	<?php if ( spw_is_host( $uid ) ) : ?>
		<div class="spw-cta-card">
			<?php if ( spw_is_verified( $uid ) ) : ?>
				<div><h3><?php esc_html_e( 'Verified host', 'spotwren' ); ?></h3><p><?php esc_html_e( 'A moderator confirmed your identity and right to rent your space.', 'spotwren' ); ?></p></div>
			<?php elseif ( get_user_meta( $uid, 'spw_verify_requested', true ) ) : ?>
				<div><h3><?php esc_html_e( 'Verification requested', 'spotwren' ); ?></h3><p><?php esc_html_e( 'A moderator will email you to arrange the check. Never upload ID documents to listings.', 'spotwren' ); ?></p></div>
			<?php else : ?>
				<div><h3><?php esc_html_e( 'Get the verified badge', 'spotwren' ); ?></h3><p><?php esc_html_e( 'Verified hosts appear first and can earn the Top host badge. A moderator contacts you by email.', 'spotwren' ); ?></p></div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="spw_request_verify"><?php wp_nonce_field( 'spw_request_verify' ); ?><button class="btn btn--accent"><?php esc_html_e( 'Request verification', 'spotwren' ); ?></button></form>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php
	return ob_get_clean();
}
