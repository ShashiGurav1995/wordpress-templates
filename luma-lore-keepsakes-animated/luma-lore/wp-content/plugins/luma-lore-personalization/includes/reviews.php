<?php
/**
 * Review helpers: [luma_reviews] wall + a data source for the home page "kind words".
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function llp_get_reviews( $limit = 3, $min_rating = 4 ) {
	$comments = get_comments( array(
		'post_type'  => 'product',
		'status'     => 'approve',
		'type'       => 'review',
		'number'     => $limit,
		'meta_query' => array( array( 'key' => 'rating', 'value' => $min_rating, 'compare' => '>=', 'type' => 'NUMERIC' ) ),
	) );
	$out = array();
	foreach ( $comments as $c ) {
		$out[] = array(
			'text'     => $c->comment_content,
			'author'   => $c->comment_author,
			'rating'   => (int) get_comment_meta( $c->comment_ID, 'rating', true ),
			'verified' => (bool) get_comment_meta( $c->comment_ID, 'verified', true ),
			'product'  => get_the_title( $c->comment_post_ID ),
			'url'      => get_permalink( $c->comment_post_ID ) . '#reviews',
			'date'     => $c->comment_date,
		);
	}
	return $out;
}

function llp_stars( $n ) {
	$n = max( 0, min( 5, (int) $n ) );
	return '<span class="stars" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %d out of 5', 'luma-lore-personalization' ), $n ) ) . '">' . str_repeat( '★', $n ) . str_repeat( '☆', 5 - $n ) . '</span>';
}

function llp_sc_reviews( $atts ) {
	global $wpdb;
	$a       = shortcode_atts( array( 'limit' => 24 ), $atts );
	$reviews = llp_get_reviews( (int) $a['limit'], 1 );
	$stats   = $wpdb->get_row( "SELECT COUNT(*) n, AVG(m.meta_value) avg FROM {$wpdb->comments} c JOIN {$wpdb->commentmeta} m ON m.comment_id=c.comment_ID AND m.meta_key='rating' JOIN {$wpdb->posts} p ON p.ID=c.comment_post_ID AND p.post_type='product' WHERE c.comment_approved='1'" );
	ob_start();
	if ( $stats && $stats->n ) {
		echo '<div class="llp-review-summary">' . llp_stars( round( $stats->avg ) ) . ' <strong>' . esc_html( number_format_i18n( $stats->avg, 1 ) ) . '</strong> ' . esc_html( sprintf( _n( 'from %d review', 'from %d reviews', $stats->n, 'luma-lore-personalization' ), $stats->n ) ) . '</div>';
	}
	if ( ! $reviews ) { echo '<p>' . esc_html__( 'Reviews are on their way.', 'luma-lore-personalization' ) . '</p>'; return ob_get_clean(); }
	echo '<div class="reviews llp-review-wall">';
	foreach ( $reviews as $r ) {
		echo '<article class="review">' . llp_stars( $r['rating'] ) . '<blockquote>&ldquo;' . esc_html( $r['text'] ) . '&rdquo;</blockquote><cite>' . esc_html( $r['author'] ) . ( $r['verified'] ? ' · ' . esc_html__( 'Verified buyer', 'luma-lore-personalization' ) : '' ) . '</cite><a class="llp-review-product" href="' . esc_url( $r['url'] ) . '">' . esc_html( $r['product'] ) . ' &rarr;</a></article>';
	}
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'luma_reviews', 'llp_sc_reviews' );
