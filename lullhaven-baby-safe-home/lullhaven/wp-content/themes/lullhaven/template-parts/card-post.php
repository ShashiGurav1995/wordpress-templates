<?php
/**
 * Journal post card.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'lh-post-card' ); ?>>
	<a class="lh-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'lullhaven-card', array( 'loading' => 'lazy' ) );
		} else {
			echo '<span class="lh-post-card__placeholder">' . lullhaven_mark( 56 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>
	<div class="lh-post-card__body">
		<?php lullhaven_post_meta(); ?>
		<h3 class="lh-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
