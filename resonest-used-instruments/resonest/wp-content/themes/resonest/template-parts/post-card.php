<?php
/**
 * Journal post card.
 *
 * @package Resonest
 */

?>
<article <?php post_class( 'rn-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="rn-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'rn-card', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></a>
	<?php endif; ?>
	<div class="rn-post-card__body">
		<h3 class="rn-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="rn-post-card__date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<div class="rn-post-card__excerpt"><?php the_excerpt(); ?></div>
	</div>
</article>
