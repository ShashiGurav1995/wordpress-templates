<?php
/* A journal/search result card. */
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<article <?php post_class( 'journal-card post-card' ); ?>>
	<a class="journal-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); else : ?><span class="post-card__placeholder"><i class="brand-mark"></i></span><?php endif; ?>
	</a>
	<div class="journal-copy">
		<span class="eyebrow"><?php echo esc_html( 'product' === get_post_type() ? __( 'Keepsake', 'luma-lore' ) : ( get_the_category() ? get_the_category()[0]->name : get_the_date() ) ); ?></span>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( 'product' !== get_post_type() ) : ?><p class="post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p><?php endif; ?>
	</div>
</article>
