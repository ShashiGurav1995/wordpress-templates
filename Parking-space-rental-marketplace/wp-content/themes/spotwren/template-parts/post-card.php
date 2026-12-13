<?php
/**
 * Journal card.
 *
 * @package Spotwren
 */

?>
<article class="card post-card" data-reveal>
	<div class="card__media"><?php the_post_thumbnail( 'spw-card', array( 'loading' => 'lazy' ) ); ?></div>
	<div class="card__body">
		<div class="card__meta"><span><?php echo esc_html( get_the_date() ); ?></span><span><?php echo esc_html( wp_strip_all_tags( get_the_category_list( ', ' ) ) ); ?></span></div>
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="muted" style="margin:0"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
