<?php
/**
 * Fallback template: blog, archives and search.
 *
 * @package Quillbyte
 */

get_header();
?>
<div class="container page-wrap">
	<?php quillbyte_breadcrumbs(); ?>
	<header class="page-header">
		<?php if ( is_search() ) : ?>
			<?php /* translators: %s: search query */ ?>
			<h1><?php echo esc_html( sprintf( __( 'Results for “%s”', 'quillbyte' ), get_search_query() ) ); ?></h1>
		<?php elseif ( is_archive() ) : ?>
			<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
			<?php the_archive_description( '<div class="lede">', '</div>' ); ?>
		<?php else : ?>
			<h1><?php echo esc_html( is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Journal', 'quillbyte' ) ); ?></h1>
			<p class="lede"><?php esc_html_e( 'Gift ideas by occasion, wording help and stories from the studios that make our keepsakes.', 'quillbyte' ); ?></p>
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
				'prev_text' => __( 'Previous', 'quillbyte' ),
				'next_text' => __( 'Next', 'quillbyte' ),
			)
		);
		?>
	<?php else : ?>
		<div class="notice-card">
			<p><?php esc_html_e( 'Nothing matched. Try another word, or browse by occasion from the menu.', 'quillbyte' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
