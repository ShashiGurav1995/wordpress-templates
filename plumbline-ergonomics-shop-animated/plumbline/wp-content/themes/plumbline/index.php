<?php
/**
 * Fallback template: blog index, archives, search.
 *
 * @package Plumbline
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	$plumbline_title = single_post_title( '', false );
	$plumbline_lede  = __( 'Practical, mostly free fixes for a healthier home office — from desk heights to screen distance.', 'plumbline' );
} elseif ( is_search() ) {
	/* translators: %s: search query */
	$plumbline_title = sprintf( __( 'Results for “%s”', 'plumbline' ), get_search_query() );
	$plumbline_lede  = '';
} elseif ( is_archive() ) {
	$plumbline_title = wp_strip_all_tags( get_the_archive_title() );
	$plumbline_lede  = wp_strip_all_tags( get_the_archive_description() );
} else {
	$plumbline_title = __( 'Setup guides', 'plumbline' );
	$plumbline_lede  = '';
}
?>
<header class="page-hero">
	<div class="container">
		<?php plumbline_breadcrumbs(); ?>
		<span class="eyebrow"><?php esc_html_e( 'Journal', 'plumbline' ); ?></span>
		<h1><?php echo esc_html( $plumbline_title ); ?></h1>
		<?php if ( $plumbline_lede ) : ?>
			<p class="lede"><?php echo esc_html( $plumbline_lede ); ?></p>
		<?php endif; ?>
	</div>
</header>

<div class="container section section--tight">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post-card' );
			endwhile;
			?>
		</div>
		<div class="pagination">
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '←<span class="screen-reader-text">' . esc_html__( 'Previous', 'plumbline' ) . '</span>',
					'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next', 'plumbline' ) . '</span>→',
				)
			);
			?>
		</div>
	<?php else : ?>
		<div class="no-results-box">
			<h2><?php esc_html_e( 'Nothing here yet.', 'plumbline' ); ?></h2>
			<p class="muted"><?php esc_html_e( 'Try another search, or browse the shop.', 'plumbline' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
