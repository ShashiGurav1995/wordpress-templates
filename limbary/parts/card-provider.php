<?php
/**
 * Physiotherapist card.
 *
 * @package Limbary
 */

$limbary_id   = get_the_ID();
$limbary_open = cpk_next_open( $limbary_id );
?>
<article class="physio">
	<a class="physio__pic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'limbary-card', array( 'alt' => '' ) ); ?></a>
	<div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="physio__role"><?php echo esc_html( cpk_terms( $limbary_id, 'cpk_specialty' ) . '. ' . cpk_terms( $limbary_id, 'cpk_area' ) ); ?></p>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<p class="physio__foot"><span><?php echo esc_html( strtolower( cpk_meta( $limbary_id, 'visit' ) ) === 'clinic' ? __( 'At the clinic', 'limbary' ) : cpk_meta( $limbary_id, 'visit' ) ); ?>, <?php echo esc_html( cpk_money( cpk_meta( $limbary_id, 'fee' ) ) ); ?></span> <span><?php echo $limbary_open ? esc_html( sprintf( /* translators: %s: time */ __( 'Next open %s', 'limbary' ), cpk_when( $limbary_open, 'D j M, ' . get_option( 'time_format' ) ) ) ) : esc_html__( 'Fully booked', 'limbary' ); ?></span></p>
		<?php cpk_sample_tag( $limbary_id ); ?>
	</div>
</article>
