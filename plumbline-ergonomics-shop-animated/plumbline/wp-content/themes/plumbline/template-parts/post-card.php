<?php
/**
 * Post card for guide/journal listings.
 *
 * @package Plumbline
 */

$plumbline_keys = array( 'desk', 'chair', 'arm', 'keyboard', 'lamp', 'footrest' );
$plumbline_key  = $plumbline_keys[ get_the_ID() % count( $plumbline_keys ) ];
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<div class="illustration-frame illustration-frame--<?php echo esc_attr( ( get_the_ID() % 2 ) ? 'sage' : 'brass' ); ?>"><?php echo plumbline_illustration( $plumbline_key ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<?php endif; ?>
	</a>
	<span class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ); ?> <?php esc_html_e( 'min read', 'plumbline' ); ?></span>
	<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	<p class="muted"><?php echo esc_html( get_the_excerpt() ); ?></p>
</article>
