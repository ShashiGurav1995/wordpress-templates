<?php
/**
 * Journal post card.
 *
 * @package Seedlark
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'sl-post-card' ); ?>>
	<a class="sl-post-card__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'seedlark-card' );
		} else {
			$seedlark_kinds = array( 'seeds', 'soil', 'beds', 'pest', 'tools', 'fertilizer' );
			echo seedlark_illustration( $seedlark_kinds[ get_the_ID() % count( $seedlark_kinds ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>
	<div class="sl-post-card__body">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
