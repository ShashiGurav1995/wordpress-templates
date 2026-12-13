<?php
/**
 * Fallback template — the Grow Journal listing and post archives.
 *
 * @package Seedlark
 */

get_header();
?>
<section class="sl-page-hero">
	<div class="sl-container">
		<span class="sl-eyebrow"><?php esc_html_e( 'Grow journal', 'seedlark' ); ?></span>
		<?php if ( is_archive() ) : ?>
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description( '<div class="sl-lead">', '</div>' ); ?>
		<?php elseif ( is_search() ) : ?>
			<?php /* translators: %s: search query */ ?>
			<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'seedlark' ), get_search_query() ) ); ?></h1>
		<?php else : ?>
			<h1><?php echo ( is_home() && ! is_front_page() ) ? esc_html( single_post_title( '', false ) ) : esc_html__( 'Guides from the garden', 'seedlark' ); ?></h1>
			<p class="sl-lead"><?php esc_html_e( 'Seasonal how-tos, organic product comparisons and planting calendars from the Seedlark growers.', 'seedlark' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<div class="sl-container sl-archive-grid">
	<?php if ( have_posts() ) : ?>
		<div class="sl-posts">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>
		<?php seedlark_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing planted here yet. Try a broader word like “compost”, “tomato” or “neem”.', 'seedlark' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
