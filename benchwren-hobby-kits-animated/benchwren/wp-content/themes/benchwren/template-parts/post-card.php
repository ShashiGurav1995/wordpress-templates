<?php
/**
 * Post card.
 *
 * @package Benchwren
 */

$benchwren_arts = array( 'gear', 'ship', 'mini', 'hoop', 'leather', 'jar', 'palette', 'tools' );
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'benchwren-wide' );
		} else {
			echo benchwren_kit_art( $benchwren_arts[ get_the_ID() % count( $benchwren_arts ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</a>
	<div class="post-card__body">
		<?php benchwren_posted_on(); ?>
		<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
