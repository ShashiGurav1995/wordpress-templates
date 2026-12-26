<?php
defined( 'ABSPATH' ) || exit;
if ( has_post_thumbnail( $args['id'] ) ) {
	echo get_the_post_thumbnail( $args['id'], empty( $args['large'] ) ? 'medium_large' : 'large', array( 'loading' => empty( $args['large'] ) ? 'lazy' : 'eager' ) );
	return;
}
$art = frw_art( lce_meta( $args['id'], 'art' ) );
echo $art ? $art : '<span class="lce-noimg" aria-hidden="true">' . esc_html( mb_substr( get_the_title( $args['id'] ), 0, 1 ) ) . '</span>'; // phpcs:ignore -- fixed SVG.
