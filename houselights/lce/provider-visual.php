<?php
defined( 'ABSPATH' ) || exit;
if ( has_post_thumbnail( $args['id'] ) ) {
	echo get_the_post_thumbnail( $args['id'], 'medium', array( 'alt' => '' ) );
} else {
	echo '<span class="spot">' . hsl_figure( lce_term( $args['id'], 'subject', 'slug' ) ) . '</span>'; // phpcs:ignore -- fixed SVG.
}
