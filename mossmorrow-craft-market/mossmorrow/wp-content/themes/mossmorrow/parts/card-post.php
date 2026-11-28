<?php
/**
 * Story card used by the blog index, archives and search.
 */
$cats = get_the_category();
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'mossmorrow-story', array( 'alt' => '' ) ); } else { echo '<i class="object"></i>'; } ?></a>
	<div class="post-card__body">
		<span class="tag"><?php echo esc_html( $cats ? $cats[0]->name : ( 'page' === get_post_type() ? 'Page' : 'Story' ) ); ?> · <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="link" href="<?php the_permalink(); ?>">Read the story →</a>
	</div>
</article>
