<?php
/**
 * Post card.
 *
 * @package Coverlore
 */

$coverlore_arts = array( 'case', 'custom', 'clear', 'rugged', 'wallet', 'strap', 'charger', 'screen' );
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'coverlore-wide' );
		} else {
			echo coverlore_art( $coverlore_arts[ get_the_ID() % count( $coverlore_arts ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</a>
	<div class="post-card__body">
		<?php coverlore_posted_on(); ?>
		<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
