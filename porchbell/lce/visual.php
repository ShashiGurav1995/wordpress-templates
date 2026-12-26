<?php
defined( 'ABSPATH' ) || exit;
$id = (int) $args['id'];
if ( has_post_thumbnail( $id ) ) {
	echo get_the_post_thumbnail( $id, 'medium_large', array( 'class' => 'lce-visual', 'alt' => '' ) );
	return;
}
echo '<div class="mat mat-' . (int) ( pbl_subject_no( $id ) % 4 ) . '">' . pbl_thing( lce_term( $id, 'subject', 'slug' ) ) . '</div>'; // phpcs:ignore -- fixed SVG.
