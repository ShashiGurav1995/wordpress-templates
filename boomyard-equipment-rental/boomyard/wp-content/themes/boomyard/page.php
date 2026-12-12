<?php
/**
 * Default page.
 *
 * @package Boomyard
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-page">
		<?php boomyard_breadcrumbs(); ?>
		<article <?php post_class( 'by-article' ); ?>>
			<header class="by-article__head"><h1><?php the_title(); ?></h1></header>
			<div class="by-prose"><?php the_content(); ?></div>
			<?php wp_link_pages(); ?>
		</article>
	</div>
	<?php
endwhile;
get_footer();
