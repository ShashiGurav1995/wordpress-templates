<?php
/**
 * Store-wide review wall: [seedlark_reviews limit="12" rating="0" category="" summary="yes"].
 * Built on native WooCommerce product reviews (verified-owner flag included).
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Store-wide average rating + count (cached).
 *
 * @return array{count:int,average:float}
 */
function seedlark_core_review_stats() {
	$stats = get_transient( 'seedlark_review_stats' );
	if ( is_array( $stats ) ) {
		return $stats;
	}
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$row   = $wpdb->get_row(
		"SELECT COUNT(*) AS total, AVG(CAST(cm.meta_value AS DECIMAL(3,2))) AS average
		FROM {$wpdb->comments} c
		INNER JOIN {$wpdb->commentmeta} cm ON cm.comment_id = c.comment_ID AND cm.meta_key = 'rating'
		INNER JOIN {$wpdb->posts} p ON p.ID = c.comment_post_ID AND p.post_type = 'product'
		WHERE c.comment_approved = '1' AND c.comment_type = 'review' AND cm.meta_value > 0"
	);
	$stats = array(
		'count'   => $row ? (int) $row->total : 0,
		'average' => $row ? round( (float) $row->average, 1 ) : 0.0,
	);
	set_transient( 'seedlark_review_stats', $stats, HOUR_IN_SECONDS );
	return $stats;
}

/**
 * Bust the stats cache when reviews change.
 */
function seedlark_core_flush_review_stats() {
	delete_transient( 'seedlark_review_stats' );
}
add_action( 'wp_insert_comment', 'seedlark_core_flush_review_stats' );
add_action( 'wp_set_comment_status', 'seedlark_core_flush_review_stats' );
add_action( 'edit_comment', 'seedlark_core_flush_review_stats' );
add_action( 'deleted_comment', 'seedlark_core_flush_review_stats' );

/**
 * Shortcode.
 *
 * @param array $atts Attributes.
 * @return string
 */
function seedlark_core_reviews_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'limit'    => 12,
			'rating'   => 0,
			'category' => '',
			'summary'  => 'yes',
		),
		$atts,
		'seedlark_reviews'
	);

	$args = array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => max( 1, min( 60, (int) $atts['limit'] ) ),
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	);
	$rating = (int) $atts['rating'];
	if ( $rating >= 1 && $rating <= 5 ) {
		$args['meta_query'] = array( array( 'key' => 'rating', 'value' => $rating, 'type' => 'NUMERIC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	if ( $atts['category'] ) {
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => 500,
				'fields'         => 'ids',
				'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => sanitize_title( $atts['category'] ) ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$args['post__in'] = $ids ? $ids : array( 0 );
	}
	$reviews = get_comments( $args );

	ob_start();
	if ( 'yes' === $atts['summary'] ) {
		$stats = seedlark_core_review_stats();
		if ( $stats['count'] ) {
			echo '<div class="sl-review-summary"><span class="sl-review-summary__score">' . esc_html( number_format_i18n( $stats['average'], 1 ) ) . '</span><div>'
				. seedlark_core_stars( $stats['average'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				/* translators: %s: number of reviews */
				. '<div>' . esc_html( sprintf( _n( 'Based on %s product review', 'Based on %s product reviews', $stats['count'], 'seedlark-core' ), number_format_i18n( $stats['count'] ) ) ) . '</div></div></div>';
		}
	}
	if ( ! $reviews ) {
		echo '<p class="sl-notice">' . esc_html__( 'No reviews match yet — be the first to review a product you’ve grown with.', 'seedlark-core' ) . '</p>';
		return ob_get_clean();
	}
	echo '<div class="sl-reviews">';
	foreach ( $reviews as $review ) {
		$stars    = (int) get_comment_meta( $review->comment_ID, 'rating', true );
		$verified = function_exists( 'wc_review_is_from_verified_owner' ) && wc_review_is_from_verified_owner( $review->comment_ID );
		echo '<figure class="sl-review">';
		echo $stars ? seedlark_core_stars( $stars ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<a class="sl-review__product" href="' . esc_url( get_permalink( $review->comment_post_ID ) ) . '">' . esc_html( get_the_title( $review->comment_post_ID ) ) . '</a>';
		echo '<blockquote>' . esc_html( wp_trim_words( $review->comment_content, 60 ) ) . '</blockquote>';
		echo '<footer><span><strong>' . esc_html( $review->comment_author ) . '</strong> · ' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $review->comment_date ) ) ) . '</span>';
		if ( $verified ) {
			echo '<span class="sl-review__verified">✓ ' . esc_html__( 'Verified buyer', 'seedlark-core' ) . '</span>';
		}
		echo '</footer></figure>';
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'seedlark_reviews', 'seedlark_core_reviews_shortcode' );
