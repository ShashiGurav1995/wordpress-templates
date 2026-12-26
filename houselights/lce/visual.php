<?php
/** A playbill, set from the class itself. */
defined( 'ABSPATH' ) || exit;
$id = (int) $args['id'];
if ( has_post_thumbnail( $id ) ) {
	echo get_the_post_thumbnail( $id, 'medium_large', array( 'class' => 'lce-visual', 'alt' => '' ) );
	return;
}
$prov = (int) lce_meta( $id, 'provider', 0 );
?>
<div class="bill bill-<?php echo (int) ( hsl_subject_no( $id ) % 5 ); ?>" aria-hidden="true"><i></i><small><?php echo esc_html( lce_term( $id, 'subject' ) ); ?></small><b><?php echo esc_html( get_the_title( $id ) ); ?></b><span><?php echo esc_html( $prov ? get_the_title( $prov ) : '' ); ?></span></div>
