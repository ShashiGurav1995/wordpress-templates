<?php
/**
 * Reviews: [mossmorrow_reviews] wall of approved product reviews, plus a
 * helper the home page uses for its pull quote.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mossmorrow_get_reviews( $limit = 12, $min_rating = 1 ) {
	return get_comments(
		array(
			'post_type'  => 'product',
			'status'     => 'approve',
			'type'       => 'review',
			'number'     => $limit,
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => 'rating', 'value' => (int) $min_rating, 'compare' => '>=', 'type' => 'NUMERIC' ),
			),
		)
	);
}

function mossmorrow_stars( $rating ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	return '<span class="mm-stars" role="img" aria-label="' . esc_attr( $rating . ' out of 5 stars' ) . '">' . str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating ) . '</span>';
}

/** One featured 5-star review for the home page quote band. */
function mossmorrow_featured_review() {
	$reviews = mossmorrow_get_reviews( 10, 5 );
	if ( ! $reviews ) {
		return null;
	}
	usort( $reviews, function ( $a, $b ) {
		return strlen( $a->comment_content ) <=> strlen( $b->comment_content );
	} );
	return $reviews[0];
}

function mossmorrow_reviews_shortcode( $atts ) {
	$atts    = shortcode_atts( array( 'limit' => 24 ), $atts, 'mossmorrow_reviews' );
	$reviews = mossmorrow_get_reviews( (int) $atts['limit'] );
	if ( ! $reviews ) {
		return '<p class="mm-empty">No reviews yet — be the first to tell us about your piece.</p>';
	}
	global $wpdb;
	$avg   = (float) $wpdb->get_var( "SELECT AVG(meta_value) FROM {$wpdb->commentmeta} cm JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id WHERE cm.meta_key = 'rating' AND c.comment_approved = '1'" ); // phpcs:ignore
	$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->commentmeta} cm JOIN {$wpdb->comments} c ON c.comment_ID = cm.comment_id WHERE cm.meta_key = 'rating' AND c.comment_approved = '1'" ); // phpcs:ignore
	$html  = '<div class="mm-reviews-summary"><strong>' . esc_html( number_format( $avg, 1 ) ) . '</strong>' . mossmorrow_stars( round( $avg ) ) . '<span>from ' . (int) $count . ' verified reviews</span></div><div class="mm-review-wall">';
	foreach ( $reviews as $review ) {
		$rating = (int) get_comment_meta( $review->comment_ID, 'rating', true );
		$html  .= '<figure class="mm-review">' . mossmorrow_stars( $rating ) . '<blockquote>' . esc_html( $review->comment_content ) . '</blockquote><figcaption><strong>' . esc_html( $review->comment_author ) . '</strong> on <a href="' . esc_url( get_permalink( $review->comment_post_ID ) ) . '">' . esc_html( get_the_title( $review->comment_post_ID ) ) . '</a></figcaption></figure>';
	}
	return $html . '</div>';
}
add_shortcode( 'mossmorrow_reviews', 'mossmorrow_reviews_shortcode' );
