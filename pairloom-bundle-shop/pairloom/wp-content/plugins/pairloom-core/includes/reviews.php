<?php
/**
 * Reviews: a store-wide [pairloom_reviews] hub with star filter and pagination, a rating
 * breakdown above product reviews, and helpers for the theme.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Store-wide rating stats from approved product reviews.
 *
 * @return array{average: float, count: int, counts: array}
 */
function pairloom_store_rating() {
	$cached = get_transient( 'pl_store_rating' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$rows   = $wpdb->get_results(
		"SELECT cm.meta_value AS r, COUNT(*) AS n
		FROM {$wpdb->commentmeta} cm
		INNER JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id
		INNER JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID
		WHERE cm.meta_key = 'rating' AND c.comment_approved = '1' AND p.post_type = 'product' AND p.post_status = 'publish' AND cm.meta_value > 0
		GROUP BY cm.meta_value"
	);
	$counts = array_fill_keys( array( 5, 4, 3, 2, 1 ), 0 );
	$total  = 0;
	$sum    = 0;
	foreach ( (array) $rows as $row ) {
		$r = (int) $row->r;
		if ( isset( $counts[ $r ] ) ) {
			$counts[ $r ] = (int) $row->n;
			$total       += (int) $row->n;
			$sum         += $r * (int) $row->n;
		}
	}
	$data = array(
		'average' => $total ? round( $sum / $total, 1 ) : 0,
		'count'   => $total,
		'counts'  => $counts,
	);
	set_transient( 'pl_store_rating', $data, HOUR_IN_SECONDS );
	return $data;
}

/**
 * Clear the cache when reviews change.
 */
function pairloom_flush_rating_cache() {
	delete_transient( 'pl_store_rating' );
}
add_action( 'comment_post', 'pairloom_flush_rating_cache' );
add_action( 'wp_set_comment_status', 'pairloom_flush_rating_cache' );
add_action( 'edit_comment', 'pairloom_flush_rating_cache' );
add_action( 'deleted_comment', 'pairloom_flush_rating_cache' );

/**
 * Stars markup (decorative; pair it with text for screen readers).
 *
 * @param float $rating Rating.
 * @return string
 */
function pairloom_stars_html( $rating ) {
	$pct = max( 0, min( 100, ( (float) $rating / 5 ) * 100 ) );
	return '<span class="pl-stars" aria-hidden="true"><span class="pl-stars__fill" style="width:' . esc_attr( $pct ) . '%"></span></span>';
}

/**
 * Breakdown bars.
 *
 * @param array  $counts  rating => count.
 * @param int    $total   Total.
 * @param string $base    Base URL for star filter links ('' for none).
 * @return string
 */
function pairloom_breakdown_html( $counts, $total, $base = '' ) {
	$html = '<ul class="pl-breakdown">';
	foreach ( array( 5, 4, 3, 2, 1 ) as $r ) {
		$n     = isset( $counts[ $r ] ) ? (int) $counts[ $r ] : 0;
		$pct   = $total ? round( $n / $total * 100 ) : 0;
		/* translators: %d: stars */
		$label = sprintf( _n( '%d star', '%d stars', $r, 'pairloom-core' ), $r );
		$inner = '<span class="pl-breakdown__label">' . esc_html( $label ) . '</span><span class="pl-breakdown__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></span><span class="pl-breakdown__n">' . esc_html( $n ) . '</span>';
		$html .= '<li>' . ( $base && $n ? '<a href="' . esc_url( add_query_arg( 'stars', $r, $base ) ) . '">' . $inner . '</a>' : $inner ) . '</li>';
	}
	return $html . '</ul>';
}

/**
 * [pairloom_reviews] hub.
 *
 * @param array $atts per_page.
 * @return string
 */
function pairloom_reviews_shortcode( $atts ) {
	if ( ! pairloom_has_wc() ) {
		return '';
	}
	$atts  = shortcode_atts( array( 'per_page' => 10 ), $atts );
	$per   = max( 1, absint( $atts['per_page'] ) );
	// phpcs:disable WordPress.Security.NonceVerification
	$stars = isset( $_GET['stars'] ) ? absint( $_GET['stars'] ) : 0;
	$paged = isset( $_GET['rpage'] ) ? max( 1, absint( $_GET['rpage'] ) ) : 1;
	// phpcs:enable
	$stats = pairloom_store_rating();
	$base  = get_permalink();

	$args = array(
		'status'    => 'approve',
		'type'      => 'review',
		'post_type' => 'product',
		'number'    => $per,
		'offset'    => ( $paged - 1 ) * $per,
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	);
	if ( $stars >= 1 && $stars <= 5 ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'   => 'rating',
				'value' => $stars,
			),
		);
	}
	$reviews = get_comments( $args );
	$total   = $stars ? ( isset( $stats['counts'][ $stars ] ) ? $stats['counts'][ $stars ] : 0 ) : $stats['count'];
	$pages   = max( 1, (int) ceil( $total / $per ) );

	ob_start();
	?>
	<div class="pl-reviews-hub">
		<aside class="pl-reviews-summary">
			<p class="pl-reviews-summary__avg"><strong><?php echo esc_html( number_format_i18n( $stats['average'], 1 ) ); ?></strong> / 5</p>
			<?php echo pairloom_stars_html( $stats['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p>
				<?php
				/* translators: %s: count */
				echo esc_html( sprintf( _n( 'from %s review', 'from %s reviews', $stats['count'], 'pairloom-core' ), number_format_i18n( $stats['count'] ) ) );
				?>
			</p>
			<?php echo pairloom_breakdown_html( $stats['counts'], $stats['count'], $base ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $stars ) : ?>
				<p><a href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'Show all reviews', 'pairloom-core' ); ?></a></p>
			<?php endif; ?>
		</aside>
		<div class="pl-reviews-list">
			<?php if ( ! $reviews ) : ?>
				<p><?php esc_html_e( 'No reviews here yet.', 'pairloom-core' ); ?></p>
			<?php endif; ?>
			<?php
			foreach ( $reviews as $c ) :
				$product  = wc_get_product( $c->comment_post_ID );
				$rating   = (int) get_comment_meta( $c->comment_ID, 'rating', true );
				$verified = wc_review_is_from_verified_owner( $c->comment_ID );
				?>
				<article class="pl-review">
					<header>
						<?php echo pairloom_stars_html( $rating ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="screen-reader-text">
							<?php
							/* translators: %d: rating */
							echo esc_html( sprintf( __( 'Rated %d out of 5', 'pairloom-core' ), $rating ) );
							?>
						</span>
						<strong><?php echo esc_html( $c->comment_author ); ?></strong>
						<?php if ( $verified ) : ?>
							<span class="pl-verified"><?php esc_html_e( 'Verified buyer', 'pairloom-core' ); ?></span>
						<?php endif; ?>
						<time datetime="<?php echo esc_attr( get_comment_date( 'c', $c ) ); ?>"><?php echo esc_html( get_comment_date( '', $c ) ); ?></time>
					</header>
					<div class="pl-review__body"><?php echo wp_kses_post( wpautop( $c->comment_content ) ); ?></div>
					<?php if ( $product ) : ?>
						<a class="pl-review__product" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo wp_kses_post( $product->get_image( 'woocommerce_gallery_thumbnail' ) ); ?><span><?php echo esc_html( $product->get_name() ); ?></span></a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
			<?php if ( $pages > 1 ) : ?>
				<nav class="pl-pager" aria-label="<?php esc_attr_e( 'More reviews', 'pairloom-core' ); ?>">
					<?php
					for ( $i = 1; $i <= $pages; $i++ ) {
						$url = add_query_arg( array_filter( array( 'rpage' => $i > 1 ? $i : null, 'stars' => $stars ? $stars : null ) ), $base );
						if ( $i === $paged ) {
							echo '<span aria-current="page">' . esc_html( $i ) . '</span>';
						} else {
							echo '<a href="' . esc_url( $url ) . '">' . esc_html( $i ) . '</a>';
						}
					}
					?>
				</nav>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'pairloom_reviews', 'pairloom_reviews_shortcode' );

/**
 * Rating breakdown above the product reviews.
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		if ( isset( $tabs['reviews'] ) ) {
			$tabs['reviews']['callback'] = function () {
				global $product;
				if ( $product && $product->get_review_count() ) {
					echo '<div class="pl-product-breakdown">';
					echo '<p class="pl-product-breakdown__avg"><strong>' . esc_html( number_format_i18n( (float) $product->get_average_rating(), 1 ) ) . '</strong> / 5</p>';
					echo pairloom_stars_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput
					echo pairloom_breakdown_html( $product->get_rating_counts(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput
					echo '</div>';
				}
				comments_template();
			};
		}
		return $tabs;
	},
	20
);
