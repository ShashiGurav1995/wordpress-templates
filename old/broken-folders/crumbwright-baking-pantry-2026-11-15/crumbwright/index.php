<?php
/**
 * Fallback template: journal and archives.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="cw-main">
	<div class="cw-wrap">
		<header class="cw-page-head">
			<p class="cw-eyebrow"><?php esc_html_e( 'From the test kitchen', 'crumbwright' ); ?></p>
			<h1>
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_search() ) {
					/* translators: %s: search query */
					printf( esc_html__( 'Results for “%s”', 'crumbwright' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					the_archive_title();
				} else {
					esc_html_e( 'Journal', 'crumbwright' );
				}
				?>
			</h1>
			<?php the_archive_description( '<div class="cw-lede">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="cw-post-grid">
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
					'prev_text' => __( 'Newer', 'crumbwright' ),
					'next_text' => __( 'Older', 'crumbwright' ),
				)
			);
			?>
		<?php else : ?>
			<div class="cw-empty">
				<p><?php esc_html_e( 'Nothing here yet. Try a search?', 'crumbwright' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
