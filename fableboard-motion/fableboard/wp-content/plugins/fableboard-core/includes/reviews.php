<?php
/**
 * [fableboard_reviews] — approved product reviews across the whole shop.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_stars( $rating ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	return '<span class="fb-stars" role="img" aria-label="' . esc_attr( $rating . ' out of 5 stars' ) . '">' . str_repeat( '★', $rating ) . '<span class="fb-stars-off">' . str_repeat( '★', 5 - $rating ) . '</span></span>';
}

function fableboard_get_reviews( $limit = 12, $min_rating = 0 ) {
	$args = array(
		'post_type' => 'product',
		'status'    => 'approve',
		'type'      => 'review',
		'number'    => $limit,
		'orderby'   => 'comment_date_gmt',
		'order'     => 'DESC',
	);
	if ( $min_rating ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'rating',
				'value'   => $min_rating,
				'compare' => '>=',
				'type'    => 'NUMERIC',
			),
		);
	}
	return get_comments( $args );
}

function fableboard_reviews_shortcode( $atts ) {
	$atts    = shortcode_atts( array( 'limit' => 24 ), $atts );
	$reviews = fableboard_get_reviews( (int) $atts['limit'] );
	if ( ! $reviews ) {
		return '<p>No reviews yet. Bought a game from us? <a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Find it in the shop</a> and tell us what you thought.</p>';
	}
	$sum = 0;
	foreach ( $reviews as $r ) {
		$sum += (int) get_comment_meta( $r->comment_ID, 'rating', true );
	}
	$avg = round( $sum / count( $reviews ), 1 );

	$out  = '<div class="fb-review-summary"><b>' . esc_html( number_format_i18n( $avg, 1 ) ) . '</b>' . fableboard_stars( round( $avg ) ) . '<span>from ' . count( $reviews ) . ' recent reviews</span></div>';
	$out .= '<div class="fb-reviews">';
	foreach ( $reviews as $r ) {
		$rating   = (int) get_comment_meta( $r->comment_ID, 'rating', true );
		$verified = wc_review_is_from_verified_owner( $r->comment_ID );
		$out     .= '<article class="fb-review">' . fableboard_stars( $rating )
			. '<blockquote>' . wpautop( esc_html( $r->comment_content ) ) . '</blockquote>'
			. '<footer><b>' . esc_html( $r->comment_author ) . '</b>' . ( $verified ? ' <span class="fb-verified">Verified buyer</span>' : '' )
			. '<br>on <a href="' . esc_url( get_permalink( $r->comment_post_ID ) ) . '#reviews">' . esc_html( get_the_title( $r->comment_post_ID ) ) . '</a></footer></article>';
	}
	return $out . '</div>';
}
add_shortcode( 'fableboard_reviews', 'fableboard_reviews_shortcode' );
