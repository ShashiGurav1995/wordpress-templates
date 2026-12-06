<?php
/**
 * Fallback template: journal and archives.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="pf-main">
	<div class="pf-wrap">
		<header class="pf-page-head">
			<p class="pf-eyebrow"><?php esc_html_e( 'From the test kitchen', 'panforge' ); ?></p>
			<h1>
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_search() ) {
					/* translators: %s: search query */
					printf( esc_html__( 'Results for “%s”', 'panforge' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					the_archive_title();
				} else {
					esc_html_e( 'Journal', 'panforge' );
				}
				?>
			</h1>
			<?php the_archive_description( '<div class="pf-lede">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="pf-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => __( 'Newer', 'panforge' ),
					'next_text' => __( 'Older', 'panforge' ),
				)
			);
			?>
		<?php else : ?>
			<div class="pf-empty">
				<p><?php esc_html_e( 'Nothing here yet. Try a search?', 'panforge' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
