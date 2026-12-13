<?php
/**
 * Two-way reviews. Only the two people in a completed deal can review each other, once each.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Has this user reviewed this deal?
 *
 * @param int $deal_id Deal.
 * @param int $user_id User.
 * @return bool
 */
function boomyard_has_reviewed( $deal_id, $user_id ) {
	global $wpdb;
	return (bool) $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . boomyard_table( 'reviews' ) . ' WHERE deal_id = %d AND reviewer_id = %d', $deal_id, $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
}

/**
 * Review form inside a completed deal.
 *
 * @param int $deal_id Deal.
 * @param int $user_id Viewer.
 */
function boomyard_review_form( $deal_id, $user_id ) {
	$d = boomyard_deal( $deal_id );
	if ( ! in_array( (int) $user_id, array( $d['buyer'], $d['seller'] ), true ) ) {
		return;
	}
	if ( boomyard_has_reviewed( $deal_id, $user_id ) ) {
		echo '<p class="by-notice by-notice--info">' . esc_html__( 'Thanks, your review is saved.', 'boomyard-core' ) . '</p>';
		return;
	}
	$other = (int) $user_id === $d['buyer'] ? $d['seller'] : $d['buyer'];
	?>
	<form class="by-form by-review-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="boomyard_review">
		<input type="hidden" name="deal_id" value="<?php echo esc_attr( $deal_id ); ?>">
		<?php wp_nonce_field( 'boomyard_review_' . $deal_id, 'by_nonce' ); ?>
		<h4>
		<?php
		/* translators: %s: name */
		printf( esc_html__( 'Review %s', 'boomyard-core' ), esc_html( boomyard_member_name( $other ) ) );
		?>
		</h4>
		<fieldset class="by-rate">
			<legend class="screen-reader-text"><?php esc_html_e( 'Rating', 'boomyard-core' ); ?></legend>
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<input type="radio" id="by-rate-<?php echo esc_attr( $deal_id . '-' . $i ); ?>" name="rating" value="<?php echo esc_attr( $i ); ?>" required>
				<label for="by-rate-<?php echo esc_attr( $deal_id . '-' . $i ); ?>" title="<?php /* translators: %d: stars */ echo esc_attr( sprintf( _n( '%d star', '%d stars', $i, 'boomyard-core' ), $i ) ); ?>"><span class="screen-reader-text"><?php /* translators: %d: stars */ echo esc_html( sprintf( _n( '%d star', '%d stars', $i, 'boomyard-core' ), $i ) ); ?></span></label>
			<?php endfor; ?>
		</fieldset>
		<p class="by-field"><label for="by-rv-<?php echo esc_attr( $deal_id ); ?>"><?php esc_html_e( 'How did it go?', 'boomyard-core' ); ?></label>
			<textarea id="by-rv-<?php echo esc_attr( $deal_id ); ?>" name="body" rows="3" required minlength="10" maxlength="1500"></textarea></p>
		<button class="by-btn by-btn--primary" type="submit"><?php esc_html_e( 'Post review', 'boomyard-core' ); ?></button>
	</form>
	<?php
}

/**
 * Save a review.
 */
function boomyard_handle_review() {
	global $wpdb;
	$uid     = get_current_user_id();
	$deal_id = isset( $_POST['deal_id'] ) ? absint( $_POST['deal_id'] ) : 0;
	if ( ! $uid || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_review_' . $deal_id ) ) {
		boomyard_back();
	}
	$d = boomyard_deal( $deal_id );
	if ( 'completed' !== $d['status'] || ! in_array( $uid, array( $d['buyer'], $d['seller'] ), true ) || boomyard_has_reviewed( $deal_id, $uid ) ) {
		boomyard_notice( __( 'You can review each completed booking once.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$rating = isset( $_POST['rating'] ) ? min( 5, max( 1, absint( $_POST['rating'] ) ) ) : 0;
	$body   = isset( $_POST['body'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['body'] ) ), 0, 1500 ) : '';
	if ( ! $rating || mb_strlen( $body ) < 10 ) {
		boomyard_notice( __( 'Choose a star rating and write a sentence or two.', 'boomyard-core' ), 'error' );
		boomyard_back();
	}
	$isbuyer = $uid === $d['buyer'];
	$role    = $isbuyer ? ( 'service' === $d['kind'] ? 'pro' : 'seller' ) : 'buyer';
	$status  = boomyard_setting( 'moderate_reviews' ) ? 'pending' : 'approved';
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		boomyard_table( 'reviews' ),
		array(
			'deal_id'     => $deal_id,
			'object_id'   => $d['item'],
			'reviewer_id' => $uid,
			'reviewee_id' => $isbuyer ? $d['seller'] : $d['buyer'],
			'role'        => $role,
			'rating'      => $rating,
			'body'        => $body,
			'status'      => $status,
			'created_at'  => current_time( 'mysql', true ),
		)
	);
	boomyard_recalc_rating( $isbuyer ? $d['seller'] : $d['buyer'] );
	boomyard_mail(
		$isbuyer ? $d['seller'] : $d['buyer'],
		__( 'You have a new review', 'boomyard-core' ),
		/* translators: %s: name */
		sprintf( __( '%s reviewed you', 'boomyard-core' ), boomyard_member_name( $uid ) ),
		array( str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ), $body ),
		array( __( 'See your reviews', 'boomyard-core' ), boomyard_dashboard_url( 'reviews' ) )
	);
	boomyard_notice( 'pending' === $status ? __( 'Thanks. Your review will appear after a quick check.', 'boomyard-core' ) : __( 'Thanks for your review.', 'boomyard-core' ) );
	boomyard_back();
}
add_action( 'admin_post_boomyard_review', 'boomyard_handle_review' );

/**
 * Reply to a review you received (once).
 */
function boomyard_handle_review_reply() {
	global $wpdb;
	$uid = get_current_user_id();
	$id  = isset( $_POST['review_id'] ) ? absint( $_POST['review_id'] ) : 0;
	if ( ! $uid || ! isset( $_POST['by_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['by_nonce'] ) ), 'boomyard_reply_' . $id ) ) {
		boomyard_back();
	}
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . boomyard_table( 'reviews' ) . ' WHERE id = %d', $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	if ( ! $row || (int) $row->reviewee_id !== $uid || $row->reply ) {
		boomyard_back();
	}
	$reply = isset( $_POST['reply'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['reply'] ) ), 0, 800 ) : '';
	if ( $reply ) {
		$wpdb->update( boomyard_table( 'reviews' ), array( 'reply' => $reply ), array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		boomyard_notice( __( 'Reply posted.', 'boomyard-core' ) );
	}
	boomyard_back();
}
add_action( 'admin_post_boomyard_review_reply', 'boomyard_handle_review_reply' );

/**
 * Recalculate a member's average rating from approved reviews.
 *
 * @param int $user_id Member.
 */
function boomyard_recalc_rating( $user_id ) {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT AVG(rating) a, COUNT(*) c FROM ' . boomyard_table( 'reviews' ) . " WHERE reviewee_id = %d AND status = 'approved'", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	update_user_meta( $user_id, '_by_rating_avg', $row ? round( (float) $row->a, 2 ) : 0 );
	update_user_meta( $user_id, '_by_rating_count', $row ? (int) $row->c : 0 );
}

/**
 * Query approved reviews.
 *
 * @param array $args reviewee, role, stars, per_page, page.
 * @return array rows, total.
 */
function boomyard_get_reviews( $args = array() ) {
	global $wpdb;
	$args  = wp_parse_args(
		$args,
		array(
			'reviewee' => 0,
			'role'     => '',
			'stars'    => 0,
			'per_page' => 10,
			'page'     => 1,
			'status'   => 'approved',
		)
	);
	$where = array( $wpdb->prepare( 'status = %s', $args['status'] ) );
	if ( $args['reviewee'] ) {
		$where[] = $wpdb->prepare( 'reviewee_id = %d', $args['reviewee'] );
	}
	if ( $args['role'] ) {
		$roles   = (array) $args['role'];
		$where[] = "role IN ('" . implode( "','", array_map( 'esc_sql', $roles ) ) . "')";
	}
	if ( $args['stars'] ) {
		$where[] = $wpdb->prepare( 'rating = %d', $args['stars'] );
	}
	$sql    = ' FROM ' . boomyard_table( 'reviews' ) . ' WHERE ' . implode( ' AND ', $where );
	$offset = max( 0, ( (int) $args['page'] - 1 ) * (int) $args['per_page'] );
	// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
	return array(
		'rows'  => $wpdb->get_results( 'SELECT *' . $sql . $wpdb->prepare( ' ORDER BY created_at DESC LIMIT %d OFFSET %d', $args['per_page'], $offset ) ),
		'total' => (int) $wpdb->get_var( 'SELECT COUNT(*)' . $sql ),
	);
	// phpcs:enable
}

/**
 * Star breakdown (count per star) of approved reviews.
 *
 * @param int    $reviewee Member or 0 for all.
 * @param string $role     Role filter.
 * @return array star => count.
 */
function boomyard_star_breakdown( $reviewee = 0, $role = '' ) {
	global $wpdb;
	$where = "status = 'approved'";
	if ( $reviewee ) {
		$where .= $wpdb->prepare( ' AND reviewee_id = %d', $reviewee );
	}
	if ( $role ) {
		$where .= " AND role IN ('" . implode( "','", array_map( 'esc_sql', (array) $role ) ) . "')";
	}
	$out = array_fill_keys( array( 5, 4, 3, 2, 1 ), 0 );
	foreach ( $wpdb->get_results( 'SELECT rating, COUNT(*) c FROM ' . boomyard_table( 'reviews' ) . " WHERE $where GROUP BY rating" ) as $r ) { // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$out[ (int) $r->rating ] = (int) $r->c;
	}
	return $out;
}

/**
 * Render a review.
 *
 * @param object $r          Review row.
 * @param bool   $show_about Show who was reviewed.
 */
function boomyard_render_review( $r, $show_about = false ) {
	$roles = array(
		'seller' => __( 'as an owner', 'boomyard-core' ),
		'pro'    => __( 'as an operator', 'boomyard-core' ),
		'buyer'  => __( 'as a renter', 'boomyard-core' ),
	);
	?>
	<article class="by-review">
		<header class="by-review__head">
			<?php echo get_avatar( (int) $r->reviewer_id, 40, '', '', array( 'class' => 'by-avatar' ) ); ?>
			<div>
				<p class="by-review__who"><strong><?php echo esc_html( boomyard_member_name( $r->reviewer_id ) ); ?></strong>
				<?php if ( $show_about ) : ?>
					<span class="by-muted"><?php esc_html_e( 'about', 'boomyard-core' ); ?> <a href="<?php echo esc_url( boomyard_member_url( $r->reviewee_id ) ); ?>"><?php echo esc_html( boomyard_member_name( $r->reviewee_id ) ); ?></a> <?php echo esc_html( $roles[ $r->role ] ?? '' ); ?></span>
				<?php endif; ?>
				</p>
				<p class="by-review__meta"><?php echo boomyard_stars( $r->rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span class="by-muted"><?php echo esc_html( boomyard_ago( $r->created_at ) ); ?></span></p>
			</div>
		</header>
		<div class="by-review__body"><?php echo wpautop( esc_html( $r->body ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php if ( $r->object_id && get_post_status( $r->object_id ) ) : ?>
			<p class="by-review__item"><?php esc_html_e( 'Booking:', 'boomyard-core' ); ?> <a href="<?php echo esc_url( get_permalink( $r->object_id ) ); ?>"><?php echo esc_html( get_the_title( $r->object_id ) ); ?></a></p>
		<?php endif; ?>
		<?php if ( $r->reply ) : ?>
			<blockquote class="by-review__reply"><strong><?php /* translators: %s: name */ printf( esc_html__( 'Reply from %s', 'boomyard-core' ), esc_html( boomyard_member_name( $r->reviewee_id ) ) ); ?></strong><?php echo wpautop( esc_html( $r->reply ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></blockquote>
		<?php endif; ?>
	</article>
	<?php
}
