<?php
/** The first question in the set, as you'd hear it. */
defined( 'ABSPATH' ) || exit;
$id = (int) $args['id'];
if ( has_post_thumbnail( $id ) ) {
	echo get_the_post_thumbnail( $id, 'medium_large', array( 'class' => 'lce-visual', 'alt' => '' ) );
	return;
}
$q = lce_questions( $id );
echo '<div class="cue cue-' . (int) ( wmc_subject_no( $id ) % 4 ) . '" aria-hidden="true"><b>' . esc_html( $q ? $q[0]['q'] : get_the_title( $id ) ) . '</b></div>';
