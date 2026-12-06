<?php
/**
 * Journal card.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'pf-post-card' ); ?>>
	<a class="pf-post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'panforge-card', array( 'alt' => '' ) );
		} else {
			$panforge_kinds = array( 'knife', 'skillet', 'stone', 'board', 'pin', 'kettle' );
			echo panforge_illustration( $panforge_kinds[ get_the_ID() % count( $panforge_kinds ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</a>
	<div class="pf-post-card__body">
		<?php panforge_posted_on(); ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<a class="pf-link-arrow" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read', 'panforge' ); ?> <?php echo panforge_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"> <?php the_title(); ?></span></a>
	</div>
</article>
