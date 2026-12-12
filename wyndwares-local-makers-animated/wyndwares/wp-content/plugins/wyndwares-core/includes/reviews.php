<?php
/**
 * Verified-purchase reviews.
 *
 * Only a buyer with a completed order can review it, once. Reviews are
 * comments of type "wynd_review" on the listing, with rating, order and
 * maker meta. Makers can post one public reply. Averages are cached on the
 * listing and the maker profile.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reviews query.
 *
 * @param array $args listing|maker|limit|offset|min.
 * @return WP_Comment[]
 */
function wynd_get_reviews( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'listing' => 0,
			'maker'   => 0,
			'limit'   => 10,
			'offset'  => 0,
			'min'     => 0,
			'craft'   => '',
		)
	);
	$q    = array(
		'type'    => 'wynd_review',
		'status'  => 'approve',
		'number'  => $args['limit'],
		'offset'  => $args['offset'],
		'orderby' => 'comment_date_gmt',
		'order'   => 'DESC',
	);
	$meta = array();
	if ( $args['listing'] ) {
		$q['post_id'] = (int) $args['listing'];
	}
	if ( $args['maker'] ) {
		$meta[] = array(
			'key'   => '_wynd_maker',
			'value' => (int) $args['maker'],
		);
	}
	if ( $args['min'] ) {
		$meta[] = array(
			'key'     => 'rating',
			'value'   => (int) $args['min'],
			'compare' => '>=',
			'type'    => 'NUMERIC',
		);
	}
	if ( $args['craft'] ) {
		$ids = get_posts(
			array(
				'post_type'      => 'wynd_listing',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'wynd_craft',
						'field'    => 'slug',
						'terms'    => $args['craft'],
					),
				),
			)
		);
		$q['post__in'] = $ids ? $ids : array( 0 );
	}
	if ( $meta ) {
		$q['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	return get_comments( $q );
}

/**
 * Recalculate cached averages for a listing and its maker.
 *
 * @param int $listing_id Listing.
 */
function wynd_recount_ratings( $listing_id ) {
	$calc = static function ( $comments ) {
		$sum = 0;
		$n   = 0;
		foreach ( $comments as $c ) {
			$r = (int) get_comment_meta( $c->comment_ID, 'rating', true );
			if ( $r ) {
				$sum += $r;
				++$n;
			}
		}
		return array( $n ? round( $sum / $n, 2 ) : 0, $n );
	};
	list( $avg, $n ) = $calc(
		wynd_get_reviews(
			array(
				'listing' => $listing_id,
				'limit'   => 0,
			)
		)
	);
	update_post_meta( $listing_id, '_wynd_rating_avg', $avg );
	update_post_meta( $listing_id, '_wynd_rating_count', $n );

	$maker = wynd_listing_maker( $listing_id );
	if ( $maker ) {
		list( $mavg, $mn ) = $calc(
			wynd_get_reviews(
				array(
					'maker' => $maker,
					'limit' => 0,
				)
			)
		);
		update_post_meta( $maker, '_wynd_rating_avg', $mavg );
		update_post_meta( $maker, '_wynd_rating_count', $mn );
	}
	delete_transient( 'wynd_review_totals' );
}

/**
 * Site-wide review totals + distribution (cached).
 *
 * @return array{avg:float,count:int,dist:array<int,int>}
 */
function wynd_review_totals() {
	$t = get_transient( 'wynd_review_totals' );
	if ( is_array( $t ) ) {
		return $t;
	}
	$dist = array_fill( 1, 5, 0 );
	$sum  = 0;
	$n    = 0;
	foreach ( wynd_get_reviews( array( 'limit' => 0 ) ) as $c ) {
		$r = (int) get_comment_meta( $c->comment_ID, 'rating', true );
		if ( $r >= 1 && $r <= 5 ) {
			++$dist[ $r ];
			$sum += $r;
			++$n;
		}
	}
	$t = array(
		'avg'   => $n ? round( $sum / $n, 2 ) : 0,
		'count' => $n,
		'dist'  => $dist,
	);
	set_transient( 'wynd_review_totals', $t, HOUR_IN_SECONDS );
	return $t;
}

/**
 * Leave a review for a completed order.
 */
add_action(
	'admin_post_wynd_review',
	function () {
		$order_id = isset( $_POST['order_id'] ) ? absint( $_POST['order_id'] ) : 0;
		check_admin_referer( 'wynd_review_' . $order_id );
		$me = get_current_user_id();
		$o  = wynd_order_data( $order_id );
		if ( 'wynd_order' !== get_post_type( $order_id ) || $o['buyer'] !== $me || 'completed' !== $o['status'] || $o['reviewed'] ) {
			wynd_flash( __( 'You can review an order once it’s completed.', 'wyndwares-core' ), 'error' );
			wynd_back( wynd_dashboard_url( 'orders' ) );
		}
		$rating = min( 5, max( 1, absint( wynd_post_text( 'rating' ) ) ) );
		$text   = wynd_post_textarea( 'review' );
		if ( mb_strlen( $text ) < 10 ) {
			wynd_flash( __( 'Please write a sentence or two about your experience.', 'wyndwares-core' ), 'error' );
			wynd_back( wynd_dashboard_url( 'orders' ) );
		}
		$u     = wp_get_current_user();
		$held  = wynd_opt( 'hold_reviews' ) || preg_match( '#https?://|www\.#i', $text );
		$cid   = wp_insert_comment(
			array(
				'comment_post_ID'      => $o['listing'],
				'comment_content'      => mb_substr( $text, 0, 2000 ),
				'comment_type'         => 'wynd_review',
				'user_id'              => $me,
				'comment_author'       => $u->display_name,
				'comment_author_email' => $u->user_email,
				'comment_approved'     => $held ? 0 : 1,
			)
		);
		if ( ! $cid ) {
			wynd_back( wynd_dashboard_url( 'orders' ) );
		}
		add_comment_meta( $cid, 'rating', $rating );
		add_comment_meta( $cid, '_wynd_order', $order_id );
		add_comment_meta( $cid, '_wynd_maker', $o['maker'] );
		add_comment_meta( $cid, 'verified', 1 );
		update_post_meta( $order_id, '_wynd_reviewed', 1 );
		wynd_recount_ratings( $o['listing'] );

		if ( wynd_wants_email( $o['maker_user'], 'orders' ) ) {
			wynd_mail(
				wynd_user_email( $o['maker_user'] ),
				/* translators: %d: stars */
				sprintf( __( 'New %d-star review', 'wyndwares-core' ), $rating ),
				__( 'You have a new review', 'wyndwares-core' ),
				'“' . $text . '”' . "\n\n" . __( 'You can post a public reply from your dashboard.', 'wyndwares-core' ),
				wynd_dashboard_url( 'reviews' ),
				__( 'See review', 'wyndwares-core' )
			);
		}
		wynd_flash( $held ? __( 'Thanks! Your review will appear once our team has checked it.', 'wyndwares-core' ) : __( 'Thanks for your review!', 'wyndwares-core' ) );
		wynd_back( wynd_dashboard_url( 'orders' ) );
	}
);

/**
 * Maker's public reply to a review.
 */
add_action(
	'admin_post_wynd_review_reply',
	function () {
		$cid = isset( $_POST['review_id'] ) ? absint( $_POST['review_id'] ) : 0;
		check_admin_referer( 'wynd_reply_' . $cid );
		$c = get_comment( $cid );
		if ( ! $c || 'wynd_review' !== $c->comment_type || (int) get_post_field( 'post_author', $c->comment_post_ID ) !== get_current_user_id() ) {
			wynd_back( wynd_dashboard_url( 'reviews' ) );
		}
		$reply = mb_substr( wynd_post_textarea( 'reply' ), 0, 1200 );
		if ( $reply ) {
			update_comment_meta( $cid, '_wynd_reply', $reply );
		} else {
			delete_comment_meta( $cid, '_wynd_reply' );
		}
		wynd_flash( __( 'Reply saved.', 'wyndwares-core' ) );
		wynd_back( wynd_dashboard_url( 'reviews' ) );
	}
);

/**
 * Keep averages right when moderators approve / unapprove / delete reviews.
 */
$wynd_recount_from_comment = static function ( $comment ) {
	$c = get_comment( $comment );
	if ( $c && 'wynd_review' === $c->comment_type ) {
		wynd_recount_ratings( (int) $c->comment_post_ID );
	}
};
add_action( 'wp_set_comment_status', $wynd_recount_from_comment );
add_action( 'deleted_comment', static function ( $id, $c ) {
	if ( $c && 'wynd_review' === $c->comment_type ) {
		wynd_recount_ratings( (int) $c->comment_post_ID );
	}
}, 10, 2 );

/**
 * Review markup (used by listing pages, maker pages and the reviews page).
 *
 * @param WP_Comment $c          Review.
 * @param bool       $show_item  Show the listing it's about.
 * @return string
 */
function wynd_review_html( $c, $show_item = false ) {
	$rating = (int) get_comment_meta( $c->comment_ID, 'rating', true );
	$reply  = (string) get_comment_meta( $c->comment_ID, '_wynd_reply', true );
	$maker  = (int) get_comment_meta( $c->comment_ID, '_wynd_maker', true );
	$name   = $c->comment_author;
	$parts  = preg_split( '/\s+/', trim( $name ) );
	$short  = $parts[0] . ( isset( $parts[1] ) ? ' ' . mb_substr( $parts[1], 0, 1 ) . '.' : '' );
	ob_start();
	?>
	<article class="wynd-review" id="review-<?php echo esc_attr( $c->comment_ID ); ?>">
		<header class="wynd-review__head">
			<span class="wynd-avatar wynd-avatar--small wynd-avatar--initials" style="--hue:<?php echo esc_attr( absint( crc32( $name ) ) % 360 ); ?>" aria-hidden="true"><?php echo esc_html( wynd_initials( $name ) ); ?></span>
			<div>
				<strong><?php echo esc_html( $short ); ?></strong>
				<?php if ( get_comment_meta( $c->comment_ID, 'verified', true ) ) : ?>
					<span class="wynd-tag wynd-tag--ok"><?php esc_html_e( 'Verified order', 'wyndwares-core' ); ?></span>
				<?php endif; ?>
				<div class="wynd-review__meta"><?php echo wynd_stars( $rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <time datetime="<?php echo esc_attr( mysql2date( 'c', $c->comment_date_gmt ) ); ?>"><?php echo esc_html( mysql2date( get_option( 'date_format' ), $c->comment_date ) ); ?></time></div>
			</div>
		</header>
		<?php if ( $show_item ) : ?>
			<p class="wynd-review__item"><a href="<?php echo esc_url( get_permalink( $c->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $c->comment_post_ID ) ); ?></a><?php if ( $maker ) : ?> · <a href="<?php echo esc_url( get_permalink( $maker ) ); ?>"><?php echo esc_html( get_the_title( $maker ) ); ?></a><?php endif; ?></p>
		<?php endif; ?>
		<div class="wynd-review__body"><?php echo wp_kses_post( wpautop( esc_html( $c->comment_content ) ) ); ?></div>
		<?php if ( $reply ) : ?>
			<div class="wynd-review__reply"><strong><?php /* translators: %s: shop */ echo esc_html( sprintf( __( 'Reply from %s', 'wyndwares-core' ), $maker ? get_the_title( $maker ) : __( 'the maker', 'wyndwares-core' ) ) ); ?></strong><?php echo wp_kses_post( wpautop( esc_html( $reply ) ) ); ?></div>
		<?php endif; ?>
	</article>
	<?php
	return ob_get_clean();
}
