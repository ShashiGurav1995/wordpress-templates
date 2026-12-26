<?php
/**
 * Claims helper row.
 *
 * @package Papertuck
 */

$papertuck_id   = get_the_ID();
$papertuck_open = cpk_next_open( $papertuck_id );
?>
<article class="helper">
	<div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p class="helper__role"><?php echo esc_html( cpk_meta( $papertuck_id, 'credentials' ) . ', ' . cpk_terms( $papertuck_id, 'cpk_area', true ) ); ?></p><?php cpk_sample_tag( $papertuck_id ); ?></div>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<dl><div><dt><?php esc_html_e( 'Fee', 'papertuck' ); ?></dt><dd><?php echo esc_html( cpk_money( cpk_meta( $papertuck_id, 'fee' ) ) ); ?></dd></div><div><dt><?php esc_html_e( 'Next open', 'papertuck' ); ?></dt><dd><?php echo esc_html( $papertuck_open ? cpk_when( $papertuck_open, 'D j M, ' . get_option( 'time_format' ) ) : __( 'None in two weeks', 'papertuck' ) ); ?></dd></div></dl>
</article>
