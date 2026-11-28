<?php
/**
 * Fallback template: blog, archives and search.
 *
 * @package Brimloop
 */

get_header();
?>
<div class="container page-wrap">
	<?php brimloop_breadcrumbs(); ?>
	<header class="page-header">
		<?php if ( is_search() ) : ?>
			<p class="eyebrow"><?php esc_html_e( 'Search results', 'brimloop' ); ?></p>
			<?php /* translators: %s: search query */ ?>
			<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'brimloop' ), get_search_query() ) ); ?></h1>
		<?php elseif ( is_archive() ) : ?>
			<p class="eyebrow"><?php esc_html_e( 'Journal', 'brimloop' ); ?></p>
			<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
			<?php the_archive_description( '<div class="lede">', '</div>' ); ?>
		<?php else : ?>
			<p class="eyebrow"><?php esc_html_e( 'Journal', 'brimloop' ); ?></p>
			<h1><?php echo esc_html( is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Journal', 'brimloop' ) ); ?></h1>
			<p class="lede"><?php esc_html_e( 'Low-waste cleaning guides, refill tips and small rituals for a lighter home.', 'brimloop' ); ?></p>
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
				'prev_text' => __( 'Previous', 'brimloop' ),
				'next_text' => __( 'Next', 'brimloop' ),
			)
		);
		?>
	<?php else : ?>
		<div class="notice-card">
			<p><?php esc_html_e( 'Nothing matched. Try another search, or browse products by room.', 'brimloop' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
