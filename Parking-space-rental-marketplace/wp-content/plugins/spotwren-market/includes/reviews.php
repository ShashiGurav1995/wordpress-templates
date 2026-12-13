<?php
/**
 * Reviews from completed bookings, moderated before publication.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Review for a booking, if any.
 *
 * @param int $booking_id Booking.
 * @return object|null
 */
function spw_booking_review( $booking_id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'reviews' ) . ' WHERE booking_id = %d', $booking_id ) ); // phpcs:ignore WordPress.DB
}

/**
 * Approved reviews.
 *
 * @param array $args space_id, host_id, limit, offset.
 * @return object[]
 */
function spw_reviews( $args = array() ) {
	global $wpdb;
	$args  = wp_parse_args( $args, array( 'space_id' => 0, 'host_id' => 0, 'limit' => 20, 'offset' => 0, 'status' => 'approved' ) );
	$where = $wpdb->prepare( 'status = %s', $args['status'] );
	if ( $args['space_id'] ) {
		$where .= $wpdb->prepare( ' AND space_id = %d', $args['space_id'] );
	}
	if ( $args['host_id'] ) {
		$where .= $wpdb->prepare( ' AND host_id = %d', $args['host_id'] );
	}
	return (array) $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'reviews' ) . " WHERE {$where} ORDER BY created_at DESC LIMIT %d OFFSET %d", $args['limit'], $args['offset'] ) ); // phpcs:ignore WordPress.DB
}

/**
 * Site-wide approved review totals and distribution.
 *
 * @return array{avg:float,count:int,dist:array<int,int>}
 */
function spw_review_totals() {
	global $wpdb;
	$rows = (array) $wpdb->get_results( 'SELECT rating, COUNT(*) AS n FROM ' . spw_table( 'reviews' ) . " WHERE status = 'approved' GROUP BY rating" ); // phpcs:ignore WordPress.DB
	$dist = array( 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 );
	$sum  = 0;
	$n    = 0;
	foreach ( $rows as $r ) {
		$dist[ (int) $r->rating ] = (int) $r->n;
		$sum                     += (int) $r->rating * (int) $r->n;
		$n                       += (int) $r->n;
	}
	return array( 'avg' => $n ? round( $sum / $n, 2 ) : 0, 'count' => $n, 'dist' => $dist );
}

/**
 * Recalculate cached aggregates for a space and its host.
 *
 * @param int $space_id Space.
 */
function spw_recalc_ratings( $space_id ) {
	global $wpdb;
	$t   = spw_table( 'reviews' );
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT AVG(rating) a, COUNT(*) n FROM {$t} WHERE space_id = %d AND status = 'approved'", $space_id ) ); // phpcs:ignore WordPress.DB
	update_post_meta( $space_id, '_spw_rating', $row && $row->n ? round( (float) $row->a, 2 ) : 0 );
	update_post_meta( $space_id, '_spw_reviews', $row ? (int) $row->n : 0 );
	$host = (int) get_post_field( 'post_author', $space_id );
	$h    = $wpdb->get_row( $wpdb->prepare( "SELECT AVG(rating) a, COUNT(*) n FROM {$t} WHERE host_id = %d AND status = 'approved'", $host ) ); // phpcs:ignore WordPress.DB
	update_user_meta( $host, 'spw_rating', $h && $h->n ? round( (float) $h->a, 2 ) : 0 );
	update_user_meta( $host, 'spw_review_count', $h ? (int) $h->n : 0 );
}

/**
 * Set review status (moderation).
 *
 * @param int    $id     Review.
 * @param string $status approved|rejected|pending.
 */
function spw_set_review_status( $id, $status ) {
	global $wpdb;
	$r = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'reviews' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB
	if ( ! $r ) {
		return;
	}
	$wpdb->update( spw_table( 'reviews' ), array( 'status' => $status ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	spw_recalc_ratings( (int) $r->space_id );
}

/**
 * Driver submits a review for a completed booking.
 */
add_action(
	'admin_post_spw_review',
	function () {
		$bid = isset( $_POST['booking_id'] ) ? absint( $_POST['booking_id'] ) : 0;
		check_admin_referer( 'spw_review_' . $bid );
		$back = spw_page_url( 'account', array( 'tab' => 'trips' ) );
		$b    = spw_get_booking( $bid );
		if ( ! $b || (int) $b->driver_id !== get_current_user_id() || 'completed' !== spw_booking_status( $b ) || spw_booking_review( $bid ) ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		$rating = isset( $_POST['rating'] ) ? max( 1, min( 5, absint( $_POST['rating'] ) ) ) : 0;
		$access = isset( $_POST['access_rating'] ) ? max( 0, min( 5, absint( $_POST['access_rating'] ) ) ) : 0;
		$body   = isset( $_POST['body'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['body'] ) ) ) : '';
		if ( ! $rating || mb_strlen( $body ) < 20 ) {
			spw_redirect( $back, 'invalid', 'error' );
		}
		global $wpdb;
		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			spw_table( 'reviews' ),
			array(
				'booking_id'    => $bid,
				'space_id'      => (int) $b->space_id,
				'host_id'       => (int) $b->host_id,
				'driver_id'     => (int) $b->driver_id,
				'rating'        => $rating,
				'access_rating' => $access,
				'body'          => mb_substr( $body, 0, 1500 ),
				'status'        => 'pending',
				'created_at'    => spw_now(),
			)
		);
		spw_redirect( $back, 'reviewed' );
	}
);

/**
 * Host replies publicly to a review of their space.
 */
add_action(
	'admin_post_spw_review_reply',
	function () {
		$rid = isset( $_POST['review_id'] ) ? absint( $_POST['review_id'] ) : 0;
		check_admin_referer( 'spw_reply_' . $rid );
		global $wpdb;
		$r    = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . spw_table( 'reviews' ) . ' WHERE id = %d', $rid ) ); // phpcs:ignore WordPress.DB
		$back = spw_page_url( 'account', array( 'tab' => 'reviews' ) );
		if ( ! $r || (int) $r->host_id !== get_current_user_id() || $r->reply ) {
			spw_redirect( $back, 'denied', 'error' );
		}
		$reply = isset( $_POST['reply'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['reply'] ) ) ) : '';
		if ( '' === $reply ) {
			spw_redirect( $back, 'invalid', 'error' );
		}
		$wpdb->update( spw_table( 'reviews' ), array( 'reply' => mb_substr( $reply, 0, 800 ) ), array( 'id' => $rid ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		spw_redirect( $back, 'replied' );
	}
);

/**
 * Review HTML.
 *
 * @param object $r          Review row.
 * @param bool   $show_space Include the space name.
 * @return string
 */
function spw_review_html( $r, $show_space = false ) {
	$driver = get_userdata( (int) $r->driver_id );
	$host   = get_userdata( (int) $r->host_id );
	$name   = $driver ? $driver->display_name : __( 'Driver', 'spotwren' );
	ob_start();
	?>
	<article class="spw-review" data-reveal>
		<header class="spw-review__head">
			<?php echo get_avatar( (int) $r->driver_id, 44, '', '', array( 'class' => 'spw-review__avatar' ) ); ?>
			<div>
				<strong><?php echo esc_html( $name ); ?></strong>
				<span class="spw-muted"><?php echo esc_html( wp_date( 'F Y', strtotime( $r->created_at ) ) ); ?> · <?php esc_html_e( 'Verified booking', 'spotwren' ); ?></span>
			</div>
			<?php echo spw_stars( (float) $r->rating ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</header>
		<?php if ( $show_space ) : ?>
			<p class="spw-review__space"><a href="<?php echo esc_url( get_permalink( (int) $r->space_id ) ); ?>"><?php echo esc_html( get_the_title( (int) $r->space_id ) ); ?></a></p>
		<?php endif; ?>
		<p><?php echo esc_html( $r->body ); ?></p>
		<?php if ( $r->reply ) : ?>
			<blockquote class="spw-review__reply"><strong><?php /* translators: %s: host name */ printf( esc_html__( 'Reply from %s', 'spotwren' ), esc_html( $host ? $host->display_name : __( 'the host', 'spotwren' ) ) ); ?></strong><p><?php echo esc_html( $r->reply ); ?></p></blockquote>
		<?php endif; ?>
		<button type="button" class="spw-link spw-report-btn" data-report="review" data-id="<?php echo (int) $r->id; ?>"><?php esc_html_e( 'Report', 'spotwren' ); ?></button>
	</article>
	<?php
	return ob_get_clean();
}
