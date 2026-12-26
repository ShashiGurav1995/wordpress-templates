<?php
/**
 * Checklist card: a coloured form copy.
 *
 * @package Papertuck
 */

$papertuck_id     = get_the_ID();
$papertuck_papers = papertuck_papers( $papertuck_id );
?>
<article class="form-card copy-<?php echo esc_attr( strtolower( cpk_meta( $papertuck_id, 'copy', 'canary' ) ) ); ?>">
	<p class="form-card__when"><?php echo esc_html( cpk_terms( $papertuck_id, 'cpk_topic', true ) ); ?></p>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<ul><?php foreach ( array_slice( $papertuck_papers, 0, 3 ) as $papertuck_p ) : ?><li><?php echo esc_html( $papertuck_p[0] ); ?></li><?php endforeach; ?></ul>
	<p class="form-card__n"><?php /* translators: %d: number */ echo esc_html( sprintf( __( '%d papers in all', 'papertuck' ), count( $papertuck_papers ) ) ); ?></p>
</article>
