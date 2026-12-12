<?php
/**
 * Post card.
 *
 * @package Pairloom
 */

?>
<article <?php post_class( 'pl-post pl-reveal' ); ?>>
	<a class="pl-post__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'pairloom-card', array( 'alt' => '' ) );
		} else {
			echo '<span class="pl-post__ph">' . pairloom_mark_svg() . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</a>
	<div class="pl-post__body">
		<p class="pl-meta"><?php pairloom_posted_on(); ?></p>
		<h3 class="pl-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
