<?php
/**
 * Reviews: store-wide rating, a reviews hub ([sayhold_reviews]) with star and category filters,
 * latest reviews for the home page, and holding reviews that contain links for moderation.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Store-wide rating: average, count and per-star counts. Cached until a review changes.
 *
 * @return array
 */
function sayhold_store_rating() {
	$cached = get_transient( 'sayhold_store_rating' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows   = $wpdb->get_results(
		"SELECT cm.meta_value AS rating, COUNT(*) AS n
		FROM {$wpdb->comments} c
		INNER JOIN {$wpdb->commentmeta} cm ON cm.comment_id = c.comment_ID AND cm.meta_key = 'rating'
		INNER JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID AND p.post_type = 'product' AND p.post_status = 'publish'
		WHERE c.comment_approved = '1' AND c.comment_type = 'review'
		GROUP BY cm.meta_value"
	);
	$counts = array_fill_keys( array( 5, 4, 3, 2, 1 ), 0 );
	$total  = 0;
	$sum    = 0;
	foreach ( $rows as $r ) {
		$star = (int) $r->rating;
		if ( $star >= 1 && $star <= 5 ) {
			$counts[ $star ] += (int) $r->n;
			$total           += (int) $r->n;
			$sum             += $star * (int) $r->n;
		}
	}
	$data = array(
		'average' => $total ? round( $sum / $total, 1 ) : 0,
		'count'   => $total,
		'counts'  => $counts,
	);
	set_transient( 'sayhold_store_rating', $data, DAY_IN_SECONDS );
	return $data;
}

/**
 * Clear the store rating cache.
 */
function sayhold_flush_rating_cache() {
	delete_transient( 'sayhold_store_rating' );
}
add_action( 'wp_insert_comment', 'sayhold_flush_rating_cache' );
add_action( 'wp_set_comment_status', 'sayhold_flush_rating_cache' );
add_action( 'edit_comment', 'sayhold_flush_rating_cache' );
add_action( 'deleted_comment', 'sayhold_flush_rating_cache' );

/**
 * Hold product reviews containing links for a moderator.
 */
add_filter(
	'pre_comment_approved',
	function ( $approved, $data ) {
		if ( ! sayhold_setting( 'review_hold_links' ) || 'spam' === $approved ) {
			return $approved;
		}
		if ( 'product' === get_post_type( $data['comment_post_ID'] ) && preg_match( '#https?://|www\.#i', $data['comment_content'] ) ) {
			return 0;
		}
		return $approved;
	},
	20,
	2
);

/**
 * Star breakdown bars. Each bar links to a filtered view when a base URL is given.
 *
 * @param array  $rating Store rating data.
 * @param string $base   Base URL for links, or empty.
 * @param int    $active Active star filter.
 * @return string
 */
function sayhold_breakdown_html( $rating, $base = '', $active = 0 ) {
	$out = '<ul class="sh-breakdown">';
	foreach ( $rating['counts'] as $star => $n ) {
		$pct   = $rating['count'] ? round( $n / $rating['count'] * 100 ) : 0;
		/* translators: %d: stars. */
		$label = sprintf( _n( '%d star', '%d stars', $star, 'sayhold-core' ), $star );
		$inner = '<span class="sh-breakdown__label">' . esc_html( $label ) . '</span><span class="sh-breakdown__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></span><span class="sh-breakdown__n">' . (int) $n . '</span>';
		$cls   = $active === $star ? ' is-active' : '';
		if ( $base && $n ) {
			$out .= '<li class="' . esc_attr( trim( $cls ) ) . '"><a href="' . esc_url( add_query_arg( 'stars', $active === $star ? false : $star, $base ) ) . '">' . $inner . '</a></li>';
		} else {
			$out .= '<li class="' . esc_attr( trim( $cls ) ) . '">' . $inner . '</li>';
		}
	}
	return $out . '</ul>';
}

/**
 * Review card.
 *
 * @param WP_Comment $c            Comment.
 * @param bool       $show_product Show the product link.
 * @return string
 */
function sayhold_review_card( $c, $show_product = true ) {
	$rating   = (int) get_comment_meta( $c->comment_ID, 'rating', true );
	$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $c->comment_ID );
	$out      = '<article class="sh-review">';
	$out     .= '<header class="sh-review__head">' . sayhold_stars_html( $rating );
	if ( $verified ) {
		$out .= '<span class="sh-review__verified">' . sayhold_icon( 'check' ) . esc_html__( 'Verified owner', 'sayhold-core' ) . '</span>';
	}
	$out .= '</header>';
	$out .= '<div class="sh-review__body">' . wpautop( esc_html( $c->comment_content ) ) . '</div>';
	$out .= '<footer class="sh-review__foot"><strong>' . esc_html( $c->comment_author ) . '</strong> · <time datetime="' . esc_attr( get_comment_date( 'c', $c ) ) . '">' . esc_html( get_comment_date( '', $c ) ) . '</time>';
	if ( $show_product ) {
		$out .= ' · <a href="' . esc_url( get_permalink( $c->comment_post_ID ) ) . '">' . esc_html( get_the_title( $c->comment_post_ID ) ) . '</a>';
	}
	return $out . '</footer></article>';
}

/**
 * Latest approved product reviews.
 *
 * @param int $limit   How many.
 * @param int $min     Minimum stars.
 * @return WP_Comment[]
 */
function sayhold_latest_reviews( $limit = 3, $min = 4 ) {
	return get_comments(
		array(
			'type'       => 'review',
			'status'     => 'approve',
			'post_type'  => 'product',
			'number'     => $limit,
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'rating',
					'value'   => $min,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}

/**
 * [sayhold_reviews per_page="10"] — the reviews hub.
 */
add_shortcode(
	'sayhold_reviews',
	function ( $atts ) {
		$atts   = shortcode_atts( array( 'per_page' => 10 ), $atts );
		$stars  = isset( $_GET['stars'] ) ? absint( $_GET['stars'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		$cat    = isset( $_GET['piece'] ) ? sanitize_title( wp_unslash( $_GET['piece'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$page   = isset( $_GET['rpage'] ) ? max( 1, absint( $_GET['rpage'] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification
		$per    = max( 1, (int) $atts['per_page'] );
		$base   = add_query_arg(
			array_filter(
				array(
					'stars' => $stars ? $stars : null,
					'piece' => $cat ? $cat : null,
				)
			),
			get_permalink()
		);
		$rating = sayhold_store_rating();

		$args = array(
			'type'      => 'review',
			'status'    => 'approve',
			'post_type' => 'product',
		);
		if ( $stars >= 1 && $stars <= 5 ) {
			$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => 'rating',
					'value' => $stars,
				),
			);
		}
		if ( $cat ) {
			$pids             = get_posts(
				array(
					'post_type'      => 'product',
					'posts_per_page' => 200,
					'fields'         => 'ids',
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'slug',
							'terms'    => $cat,
						),
					),
				)
			);
			$args['post__in'] = $pids ? $pids : array( 0 );
		}
		$total   = (int) get_comments( array_merge( $args, array( 'count' => true ) ) );
		$reviews = get_comments(
			array_merge(
				$args,
				array(
					'number' => $per,
					'offset' => ( $page - 1 ) * $per,
				)
			)
		);
		$cats    = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);

		ob_start();
		?>
		<div class="sh-reviewhub">
			<aside class="sh-reviewhub__summary">
				<p class="sh-reviewhub__avg"><?php echo esc_html( number_format_i18n( $rating['average'], 1 ) ); ?><small>/5</small></p>
				<?php echo sayhold_stars_html( $rating['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<p class="sh-reviewhub__count">
					<?php
					/* translators: %s: number of reviews. */
					echo esc_html( sprintf( _n( 'From %s review', 'From %s reviews', $rating['count'], 'sayhold-core' ), number_format_i18n( $rating['count'] ) ) );
					?>
				</p>
				<?php echo sayhold_breakdown_html( $rating, $base, $stars ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<p class="sh-hint"><?php esc_html_e( 'Reviews come from customers. "Verified owner" means the reviewer bought the piece from us. We publish every review except spam and those with personal details or links.', 'sayhold-core' ); ?></p>
			</aside>
			<div class="sh-reviewhub__list">
				<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
					<nav class="sh-chips" aria-label="<?php esc_attr_e( 'Filter reviews by piece', 'sayhold-core' ); ?>">
						<a class="sh-chip<?php echo $cat ? '' : ' is-active'; ?>" href="<?php echo esc_url( remove_query_arg( 'piece', $base ) ); ?>"><?php esc_html_e( 'All pieces', 'sayhold-core' ); ?></a>
						<?php foreach ( $cats as $t ) : ?>
							<a class="sh-chip<?php echo $cat === $t->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'piece', $t->slug, $base ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
				<?php if ( $stars ) : ?>
					<p class="sh-filter-note">
						<?php
						/* translators: %d: stars. */
						echo esc_html( sprintf( _n( 'Showing %d-star reviews.', 'Showing %d-star reviews.', $stars, 'sayhold-core' ), $stars ) );
						?>
						<a href="<?php echo esc_url( remove_query_arg( 'stars', $base ) ); ?>"><?php esc_html_e( 'Show all', 'sayhold-core' ); ?></a>
					</p>
				<?php endif; ?>
				<?php
				if ( ! $reviews ) {
					echo '<p>' . esc_html__( 'No reviews match these filters yet.', 'sayhold-core' ) . '</p>';
				}
				foreach ( $reviews as $c ) {
					echo sayhold_review_card( $c ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				$pages = (int) ceil( $total / $per );
				if ( $pages > 1 ) {
					echo '<nav class="sh-pager" aria-label="' . esc_attr__( 'Review pages', 'sayhold-core' ) . '">';
					for ( $i = 1; $i <= $pages; $i++ ) {
						if ( $i === $page ) {
							echo '<span class="sh-pager__item is-current" aria-current="page">' . (int) $i . '</span>';
						} else {
							echo '<a class="sh-pager__item" href="' . esc_url( add_query_arg( 'rpage', $i, $base ) ) . '">' . (int) $i . '</a>';
						}
					}
					echo '</nav>';
				}
				?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
);
