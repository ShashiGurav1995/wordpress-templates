<?php
/**
 * Fallback and journal index.
 *
 * @package Resonest
 */

get_header();
?>
<div class="rn-wrap rn-archive">
	<?php resonest_breadcrumbs(); ?>
	<header class="rn-archive__head">
		<h1>
			<?php
			if ( is_home() ) {
				echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Journal', 'resonest' ) );
			} elseif ( is_search() ) {
				/* translators: %s: search */
				echo esc_html( sprintf( __( 'Results for “%s”', 'resonest' ), get_search_query() ) );
			} else {
				the_archive_title();
			}
			?>
		</h1>
		<?php if ( is_home() ) : ?>
			<p class="rn-archive__intro"><?php esc_html_e( 'Buying guides, price notes and care advice for used instruments, from the people who fix and sell them.', 'resonest' ); ?></p>
		<?php else : ?>
			<?php the_archive_description( '<div class="rn-archive__intro">', '</div>' ); ?>
		<?php endif; ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="rn-grid rn-grid--three">
			<?php
			while ( have_posts() ) {
				the_post();
				if ( 'rn_listing' === get_post_type() && function_exists( 'resonest_listing' ) ) {
					get_template_part( 'template-parts/listing-card', null, array( 'id' => get_the_ID() ) );
				} elseif ( 'rn_service' === get_post_type() && function_exists( 'resonest_listing' ) ) {
					get_template_part( 'template-parts/service-card', null, array( 'id' => get_the_ID() ) );
				} else {
					get_template_part( 'template-parts/post-card' );
				}
			}
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => __( 'Previous', 'resonest' ), 'next_text' => __( 'Next', 'resonest' ) ) ); ?>
	<?php else : ?>
		<div class="rn-empty">
			<h2><?php esc_html_e( 'Nothing here yet', 'resonest' ); ?></h2>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();
