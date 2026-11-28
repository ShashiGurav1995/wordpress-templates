<?php
/**
 * Journal card.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'cw-post-card' ); ?>>
	<a class="cw-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'crumbwright-card', array( 'alt' => '' ) );
		} else {
			$crumbwright_kinds = array( 'bar', 'tin', 'sack', 'bottle', 'jar', 'pouch' );
			echo crumbwright_illustration( $crumbwright_kinds[ get_the_ID() % count( $crumbwright_kinds ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>
	<div class="cw-post-card__body">
		<?php crumbwright_posted_on(); ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<a class="cw-link-arrow" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read', 'crumbwright' ); ?> <?php echo crumbwright_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"> <?php the_title(); ?></span></a>
	</div>
</article>
