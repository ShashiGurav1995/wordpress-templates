<?php
/** Two real cards from the deck: one face up, one waiting. */
defined( 'ABSPATH' ) || exit;
$id = (int) $args['id'];
if ( has_post_thumbnail( $id ) ) {
	echo get_the_post_thumbnail( $id, 'medium_large', array( 'class' => 'lce-visual', 'alt' => '' ) );
	return;
}
$c = array_values( lce_parse_cards( lce_meta( $id, 'cards' ), 3 ) );
$c = $c ? $c : array( array( 'f' => get_the_title( $id ), 'b' => '' ) );
?>
<div class="deal deal-<?php echo (int) ( cdm_subject_no( $id ) % 4 ); ?>" aria-hidden="true"><span></span><span></span><div><b><?php echo esc_html( $c[0]['f'] ); ?></b><b><?php echo esc_html( $c[0]['b'] ); ?></b></div></div>
