<?php
/**
 * Default page: a title band and a readable content column.
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<header class="page-hero"><div class="wrap"><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div></header>
	<div class="wrap entry page-entry"><?php the_content(); ?></div>
	<?php
endwhile;
get_footer();
