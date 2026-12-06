<?php
/**
 * Fallback template: journal, archives and search.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="wm-main">
	<section class="wm-landing-hero">
		<div class="wm-wrap wm-narrow">
			<p class="wm-eyebrow"><?php esc_html_e( 'The Journal', 'weftmark' ); ?></p>
			<h1>
				<?php
				if ( is_search() ) {
					/* translators: %s: search query */
					echo esc_html( sprintf( __( 'Results for “%s”', 'weftmark' ), get_search_query() ) );
				} elseif ( is_archive() ) {
					echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
				} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
					echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) );
				} else {
					esc_html_e( 'Craft guides, maker stories & care', 'weftmark' );
				}
				?>
			</h1>
			<?php if ( is_home() && get_option( 'page_for_posts' ) && has_excerpt( (int) get_option( 'page_for_posts' ) ) ) : ?>
				<p class="wm-lede"><?php echo esc_html( get_the_excerpt( (int) get_option( 'page_for_posts' ) ) ); ?></p>
			<?php elseif ( is_archive() && get_the_archive_description() ) : ?>
				<div class="wm-lede"><?php the_archive_description(); ?></div>
			<?php endif; ?>
		</div>
	</section>
	<section class="wm-section">
		<div class="wm-wrap">
			<?php if ( have_posts() ) : ?>
				<div class="wm-post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content-card' );
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'prev_text' => __( 'Newer', 'weftmark' ),
						'next_text' => __( 'Older', 'weftmark' ),
					)
				);
				?>
			<?php else : ?>
				<div class="wm-empty">
					<p><?php esc_html_e( 'Nothing found. Try another search?', 'weftmark' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
