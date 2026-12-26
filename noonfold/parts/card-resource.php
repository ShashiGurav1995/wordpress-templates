<?php
/**
 * Programme card with its minutes.
 *
 * @package Noonfold
 */

$noonfold_id = get_the_ID();
?>
<article class="prog">
	<a class="prog__pic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'noonfold-card', array( 'alt' => '' ) ); ?><span class="prog__min"><strong><?php echo esc_html( cpk_meta( $noonfold_id, 'minutes' ) ); ?></strong> min</span></a>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<p class="prog__meta"><?php echo esc_html( cpk_terms( $noonfold_id, 'cpk_topic', true ) . ', ' . strtolower( cpk_meta( $noonfold_id, 'format' ) ) . ', usually ' . cpk_meta( $noonfold_id, 'hour' ) ); ?></p>
</article>
