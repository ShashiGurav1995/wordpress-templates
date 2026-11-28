<?php
/**
 * Store-wide review hub: [benchwren_reviews per_page="12"]. Reads ?stars=1-5 and ?rp=page.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Rating counts across all approved product reviews (cached).
 *
 * @return array 1..5 => count
 */
function benchwren_core_rating_counts() {
	$cached = get_transient( 'bwc_rating_counts' );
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
		WHERE c.comment_approved = '1' AND c.comment_parent = 0
		GROUP BY cm.meta_value"
	);
	$counts = array_fill( 1, 5, 0 );
	foreach ( $rows as $r ) {
		$k = (int) $r->rating;
		if ( $k >= 1 && $k <= 5 ) {
			$counts[ $k ] = (int) $r->n;
		}
	}
	set_transient( 'bwc_rating_counts', $counts, HOUR_IN_SECONDS );
	return $counts;
}

/**
 * Clear the cache when reviews change.
 */
function benchwren_core_flush_rating_counts() {
	delete_transient( 'bwc_rating_counts' );
}
add_action( 'wp_insert_comment', 'benchwren_core_flush_rating_counts' );
add_action( 'edit_comment', 'benchwren_core_flush_rating_counts' );
add_action( 'deleted_comment', 'benchwren_core_flush_rating_counts' );
add_action( 'transition_comment_status', 'benchwren_core_flush_rating_counts' );

/**
 * Shortcode.
 *
 * @param array $atts Attributes.
 * @return string
 */
function benchwren_core_reviews_shortcode( $atts ) {
	if ( ! benchwren_core_has_wc() ) {
		return '';
	}
	$atts     = shortcode_atts( array( 'per_page' => 12 ), $atts, 'benchwren_reviews' );
	$per_page = max( 1, min( 48, (int) $atts['per_page'] ) );
	// phpcs:disable WordPress.Security.NonceVerification
	$stars = isset( $_GET['stars'] ) ? max( 0, min( 5, absint( $_GET['stars'] ) ) ) : 0;
	$page  = isset( $_GET['rp'] ) ? max( 1, absint( $_GET['rp'] ) ) : 1;
	// phpcs:enable

	$counts = benchwren_core_rating_counts();
	$total  = array_sum( $counts );
	$avg    = 0;
	if ( $total ) {
		foreach ( $counts as $k => $n ) {
			$avg += $k * $n;
		}
		$avg = $avg / $total;
	}

	$args = array(
		'post_type' => 'product',
		'status'    => 'approve',
		'parent'    => 0,
		'number'    => $per_page,
		'offset'    => ( $page - 1 ) * $per_page,
		'meta_key'  => 'rating', // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( $stars ) {
		$args['meta_value'] = $stars; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$reviews  = get_comments( $args );
	$filtered = $stars ? $counts[ $stars ] : $total;
	$pages    = (int) ceil( $filtered / $per_page );
	$base     = remove_query_arg( array( 'stars', 'rp' ) );

	ob_start();
	?>
	<div class="bw-reviews" id="reviews-hub">
		<?php if ( $total ) : ?>
			<div class="bw-reviews-summary">
				<div class="bw-reviews-avg">
					<strong><?php echo esc_html( number_format_i18n( $avg, 1 ) ); ?></strong>
					<span class="stars" style="--rating:<?php echo esc_attr( round( $avg, 2 ) ); ?>" aria-hidden="true"></span>
					<?php /* translators: 1: average, 2: count */ ?>
					<span><?php echo esc_html( sprintf( _n( '%1$s out of 5 from %2$s review', '%1$s out of 5 from %2$s reviews', $total, 'benchwren-core' ), number_format_i18n( $avg, 1 ), number_format_i18n( $total ) ) ); ?></span>
				</div>
				<ul class="bw-bars">
					<?php for ( $s = 5; $s >= 1; $s-- ) : ?>
						<?php $pct = $total ? round( $counts[ $s ] / $total * 100 ) : 0; ?>
						<li>
							<?php /* translators: %d: stars */ ?>
							<a class="<?php echo $stars === $s ? 'is-active' : ''; ?>" href="<?php echo esc_url( $stars === $s ? $base : add_query_arg( 'stars', $s, $base ) ); ?>#reviews-hub" aria-label="<?php echo esc_attr( sprintf( __( 'Show %d-star reviews', 'benchwren-core' ), $s ) ); ?>">
								<span><?php echo esc_html( $s ); ?> ★</span>
								<span class="bw-bar"><span style="width:<?php echo esc_attr( $pct ); ?>%"></span></span>
								<span><?php echo esc_html( number_format_i18n( $counts[ $s ] ) ); ?></span>
							</a>
						</li>
					<?php endfor; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if ( $stars ) : ?>
			<p class="chip-row active-chips">
				<?php /* translators: %d: stars */ ?>
				<a class="chip chip--remove" href="<?php echo esc_url( $base ); ?>#reviews-hub"><?php echo esc_html( sprintf( __( '%d-star reviews', 'benchwren-core' ), $stars ) ); ?> ✕</a>
			</p>
		<?php endif; ?>

		<?php if ( $reviews ) : ?>
			<div class="bw-review-list">
				<?php
				foreach ( $reviews as $review ) :
					$rating   = (int) get_comment_meta( $review->comment_ID, 'rating', true );
					$verified = wc_review_is_from_verified_owner( $review->comment_ID );
					$reply    = get_comments(
						array(
							'parent' => $review->comment_ID,
							'status' => 'approve',
							'number' => 1,
						)
					);
					?>
					<article class="review-card">
						<div class="review-card__meta">
							<span class="rating"><span class="stars" style="--rating:<?php echo esc_attr( $rating ); ?>" aria-hidden="true"></span><span class="screen-reader-text"><?php /* translators: %d: rating */ echo esc_html( sprintf( __( 'Rated %d out of 5', 'benchwren-core' ), $rating ) ); ?></span></span>
							<?php if ( $verified ) : ?>
								<span class="verified">&#10003; <?php esc_html_e( 'Verified buyer', 'benchwren-core' ); ?></span>
							<?php endif; ?>
							<time datetime="<?php echo esc_attr( get_comment_date( 'c', $review ) ); ?>"><?php echo esc_html( get_comment_date( '', $review ) ); ?></time>
						</div>
						<h3><a href="<?php echo esc_url( get_permalink( $review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $review->comment_post_ID ) ); ?></a></h3>
						<blockquote><?php echo wp_kses_post( wpautop( $review->comment_content ) ); ?></blockquote>
						<p class="review-card__author"><strong><?php echo esc_html( $review->comment_author ); ?></strong></p>
						<?php if ( $reply ) : ?>
							<div class="bw-review-reply"><strong><?php esc_html_e( 'Reply from the studio', 'benchwren-core' ); ?></strong><?php echo wp_kses_post( wpautop( $reply[0]->comment_content ) ); ?></div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>

			<?php if ( $pages > 1 ) : ?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Reviews pages', 'benchwren-core' ); ?>">
					<div class="nav-links">
						<?php
						echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput
							array(
								'base'      => esc_url_raw( add_query_arg( 'rp', '%#%', $stars ? add_query_arg( 'stars', $stars, $base ) : $base ) ) . '#reviews-hub',
								'format'    => '',
								'current'   => $page,
								'total'     => $pages,
								'prev_text' => __( 'Previous', 'benchwren-core' ),
								'next_text' => __( 'Next', 'benchwren-core' ),
							)
						);
						?>
					</div>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<div class="notice-card"><p><?php esc_html_e( 'No reviews here yet. Built one of our kits? We would love to hear how it went.', 'benchwren-core' ); ?></p><p><a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Find your kit', 'benchwren-core' ); ?></a></p></div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'benchwren_reviews', 'benchwren_core_reviews_shortcode' );
