<?php
/**
 * Article.
 *
 * @package Papertuck
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-head', null, array( 'up' => array( __( 'All articles', 'papertuck' ), get_permalink( (int) get_option( 'page_for_posts' ) ) ) ) );
	?>
	<article class="wrap page-body">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="page-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>
		<p class="article-date"><?php /* translators: %s: date */ printf( esc_html__( 'Updated %s', 'papertuck' ), esc_html( get_the_modified_date() ) ); ?></p>
		<div class="prose"><?php the_content(); ?></div>
		<?php wp_link_pages(); ?>
		<?php
		if ( comments_open() && get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;
get_footer();
