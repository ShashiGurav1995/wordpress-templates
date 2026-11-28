<?php
/**
 * Site-wide search results (product searches use the shop layout via woocommerce.php).
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="lh-container lh-page">
	<header class="lh-page__header">
		<h1 class="lh-page__title">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Results for “%s”', 'lullhaven-motion' ), esc_html( get_search_query() ) );
			?>
		</h1>
		<?php get_search_form(); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="lh-post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No matches. Try a broader word like “sheet”, “toy” or “bath”.', 'lullhaven-motion' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
