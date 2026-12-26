<?php
/**
 * Lab card.
 *
 * @package Vialane
 */

$vialane_id   = get_the_ID();
$vialane_open = cpk_next_open( $vialane_id );
$vialane_home = 'Yes' === cpk_meta( $vialane_id, 'home' );
$vialane_fee  = cpk_meta( $vialane_id, 'home_fee', 0 );
?>
<article class="lab">
	<a class="lab__pic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'vialane-card', array( 'alt' => '' ) ); ?></a>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="lab__where"><?php echo esc_html( cpk_terms( $vialane_id, 'cpk_area', true ) . '. ' . cpk_terms( $vialane_id, 'cpk_specialty' ) ); ?></p>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<ul><li><?php echo $vialane_open ? esc_html( sprintf( /* translators: %s: time */ __( 'Next slot %s', 'vialane' ), cpk_when( $vialane_open, 'D j M, ' . get_option( 'time_format' ) ) ) ) : esc_html__( 'No open slots for two weeks', 'vialane' ); ?></li><li><?php echo $vialane_home ? esc_html( (float) $vialane_fee > 0 ? sprintf( /* translators: %s: price */ __( 'Home collection %s', 'vialane' ), cpk_money( $vialane_fee ) ) : __( 'Free home collection', 'vialane' ) ) : esc_html__( 'Visits only', 'vialane' ); ?></li></ul>
	<?php cpk_sample_tag( $vialane_id ); ?>
</article>
