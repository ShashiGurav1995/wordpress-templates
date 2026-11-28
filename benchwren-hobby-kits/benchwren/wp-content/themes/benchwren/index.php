<?php
/**
 * Fallback template: blog, archives and search.
 *
 * @package Benchwren
 */

get_header();
?>
<div class="container page-wrap">
	<?php benchwren_breadcrumbs(); ?>
	<header class="page-header">
		<?php if ( is_search() ) : ?>
			<p class="eyebrow"><?php esc_html_e( 'Search results', 'benchwren' ); ?></p>
			<?php /* translators: %s: search query */ ?>
			<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'benchwren' ), get_search_query() ) ); ?></h1>
		<?php elseif ( is_archive() ) : ?>
			<p class="eyebrow"><?php esc_html_e( 'Build notes', 'benchwren' ); ?></p>
			<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
			<?php the_archive_description( '<div class="lede">', '</div>' ); ?>
		<?php else : ?>
			<p class="eyebrow"><?php esc_html_e( 'Journal', 'benchwren' ); ?></p>
			<h1><?php echo esc_html( is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Build notes', 'benchwren' ) ); ?></h1>
			<p class="lede"><?php esc_html_e( 'Guides, tool tips and stories from the studios that design our kits.', 'benchwren' ); ?></p>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post-card' );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'benchwren' ),
				'next_text' => __( 'Next', 'benchwren' ),
			)
		);
		?>
	<?php else : ?>
		<div class="notice-card">
			<p><?php esc_html_e( 'Nothing matched. Try another search, or browse kits by craft.', 'benchwren' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
