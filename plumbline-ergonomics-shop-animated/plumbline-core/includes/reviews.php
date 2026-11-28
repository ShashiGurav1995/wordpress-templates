<?php
/**
 * Store-wide review hub.
 *
 * Shortcode: [plumbline_reviews per_page="12"]  (URL params: ?stars=5&rpage=2)
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Aggregate rating across all approved product reviews (cached).
 *
 * @return array average, count, dist[1..5]
 */
function plumbline_core_review_stats() {
	$stats = get_transient( 'plumbline_review_stats' );
	if ( is_array( $stats ) ) {
		return $stats;
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows  = $wpdb->get_results(
		"SELECT CAST(cm.meta_value AS UNSIGNED) AS rating, COUNT(*) AS total
		FROM {$wpdb->comments} c
		INNER JOIN {$wpdb->commentmeta} cm ON cm.comment_id = c.comment_ID AND cm.meta_key = 'rating'
		INNER JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID AND p.post_type = 'product' AND p.post_status = 'publish'
		WHERE c.comment_approved = '1' AND cm.meta_value > 0
		GROUP BY rating"
	);
	$dist  = array_fill( 1, 5, 0 );
	$sum   = 0;
	$count = 0;
	foreach ( (array) $rows as $row ) {
		$r = (int) $row->rating;
		if ( $r >= 1 && $r <= 5 ) {
			$dist[ $r ] = (int) $row->total;
			$sum       += $r * (int) $row->total;
			$count     += (int) $row->total;
		}
	}
	$stats = array(
		'average' => $count ? round( $sum / $count, 2 ) : 0,
		'count'   => $count,
		'dist'    => $dist,
	);
	set_transient( 'plumbline_review_stats', $stats, 12 * HOUR_IN_SECONDS );
	return $stats;
}

/**
 * Bust cache on review changes.
 */
function plumbline_core_flush_review_stats() {
	delete_transient( 'plumbline_review_stats' );
}
add_action( 'comment_post', 'plumbline_core_flush_review_stats' );
add_action( 'edit_comment', 'plumbline_core_flush_review_stats' );
add_action( 'wp_set_comment_status', 'plumbline_core_flush_review_stats' );
add_action( 'deleted_comment', 'plumbline_core_flush_review_stats' );

/**
 * Shortcode callback.
 *
 * @param array $atts Attributes.
 * @return string
 */
function plumbline_core_reviews_shortcode( $atts ) {
	$atts     = shortcode_atts( array( 'per_page' => 12 ), $atts, 'plumbline_reviews' );
	$per_page = max( 3, min( 48, (int) $atts['per_page'] ) );
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$stars = isset( $_GET['stars'] ) ? absint( $_GET['stars'] ) : 0;
	$page  = isset( $_GET['rpage'] ) ? max( 1, absint( $_GET['rpage'] ) ) : 1;
	// phpcs:enable
	$stars = ( $stars >= 1 && $stars <= 5 ) ? $stars : 0;
	$stats = plumbline_core_review_stats();

	$args = array(
		'post_type'   => 'product',
		'post_status' => 'publish',
		'status'      => 'approve',
		'type'        => 'review',
		'number'      => $per_page,
		'offset'      => ( $page - 1 ) * $per_page,
		'orderby'     => 'comment_date_gmt',
		'order'       => 'DESC',
	);
	if ( $stars ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'   => 'rating',
				'value' => $stars,
				'type'  => 'NUMERIC',
			),
		);
	}
	$reviews     = get_comments( $args );
	$total       = $stars ? $stats['dist'][ $stars ] : $stats['count'];
	$total_pages = (int) ceil( $total / $per_page );

	ob_start();
	?>
	<div class="reviews-hub">
		<div class="section-head">
			<div class="review-summary">
				<span class="big"><?php echo esc_html( number_format_i18n( $stats['average'], 1 ) ); ?></span>
				<span>
					<?php echo plumbline_core_stars( $stats['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><br>
					<?php
					/* translators: %s: count */
					printf( esc_html( _n( 'Based on %s review', 'Based on %s reviews', $stats['count'], 'plumbline-core' ) ), esc_html( number_format_i18n( $stats['count'] ) ) );
					?>
				</span>
			</div>
			<div class="rating-bars" role="list" aria-label="<?php esc_attr_e( 'Filter by rating', 'plumbline-core' ); ?>">
				<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
					<?php $pct = $stats['count'] ? round( $stats['dist'][ $i ] / $stats['count'] * 100 ) : 0; ?>
					<a role="listitem" class="rating-bar<?php echo $stars === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'stars', $i, remove_query_arg( 'rpage' ) ) ); ?>"<?php echo $stars === $i ? ' aria-current="true"' : ''; ?>>
						<span><?php echo esc_html( $i ); ?> ★</span>
						<span class="track"><span class="fill" style="width:<?php echo esc_attr( $pct ); ?>%"></span></span>
						<span><?php echo esc_html( $stats['dist'][ $i ] ); ?></span>
					</a>
				<?php endfor; ?>
				<?php if ( $stars ) : ?>
					<a class="text-link" href="<?php echo esc_url( remove_query_arg( array( 'stars', 'rpage' ) ) ); ?>"><?php esc_html_e( 'Show all ratings', 'plumbline-core' ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $reviews ) : ?>
			<div class="review-grid">
				<?php foreach ( $reviews as $review ) : ?>
					<?php $rating = (int) get_comment_meta( $review->comment_ID, 'rating', true ); ?>
					<article class="review-card">
						<?php echo plumbline_core_stars( $rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><?php echo esc_html( $review->comment_content ); ?></blockquote>
						<a class="on-product" href="<?php echo esc_url( get_permalink( $review->comment_post_ID ) ); ?>#reviews"><?php echo esc_html( get_the_title( $review->comment_post_ID ) ); ?></a>
						<footer>
							<span><strong><?php echo esc_html( $review->comment_author ); ?></strong><br><?php echo esc_html( get_comment_date( '', $review ) ); ?></span>
							<?php if ( get_comment_meta( $review->comment_ID, 'verified', true ) ) : ?>
								<span class="verified">✓ <?php esc_html_e( 'Verified buyer', 'plumbline-core' ); ?></span>
							<?php endif; ?>
						</footer>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( $total_pages > 1 ) : ?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'Reviews pages', 'plumbline-core' ); ?>">
					<div class="nav-links">
					<?php
					echo wp_kses_post(
						paginate_links(
							array(
								'base'      => esc_url_raw( add_query_arg( 'rpage', '%#%' ) ),
								'format'    => '',
								'current'   => $page,
								'total'     => $total_pages,
								'prev_text' => '←',
								'next_text' => '→',
							)
						)
					);
					?>
					</div>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<div class="no-results-box"><p><?php esc_html_e( 'No reviews to show yet.', 'plumbline-core' ); ?></p></div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'plumbline_reviews', 'plumbline_core_reviews_shortcode' );
