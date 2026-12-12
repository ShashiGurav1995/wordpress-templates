<?php
/**
 * Default page.
 *
 * @package Resonest
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="rn-wrap rn-page">
		<?php resonest_breadcrumbs(); ?>
		<article <?php post_class( 'rn-article' ); ?>>
			<header class="rn-article__head"><h1><?php the_title(); ?></h1></header>
			<div class="rn-prose"><?php the_content(); ?></div>
			<?php wp_link_pages(); ?>
		</article>
	</div>
	<?php
endwhile;
get_footer();
