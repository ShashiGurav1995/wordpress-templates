<?php
/** A brief is a sticky note: the first line of the job, in marker pen. */
defined( 'ABSPATH' ) || exit;
$id = (int) $args['id'];
if ( has_post_thumbnail( $id ) ) {
	echo get_the_post_thumbnail( $id, 'medium_large', array( 'class' => 'lce-visual', 'alt' => '' ) );
	return;
}
$o = lce_lines( $id, 'outcomes' );
echo '<div class="note note-' . (int) ( frw_subject_no( $id ) % 4 ) . '" aria-hidden="true"><b>' . esc_html( $o ? $o[0] : get_the_title( $id ) ) . '</b></div>';
