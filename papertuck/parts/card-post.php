<?php
/**
 * Article card.
 *
 * @package Papertuck
 */

?>
<article class="post-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__pic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'papertuck-card', array( 'alt' => '' ) ); ?></a>
	<?php endif; ?>
	<div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
</article>
