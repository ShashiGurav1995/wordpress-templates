<?php
/**
 * Price comparison page.
 *
 * @package Vialane
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-head' );
	?>
	<div class="wrap page-body page-body--wide"><?php vialane_portal() ? get_template_part( 'parts/basket' ) : null; ?><div class="prose"><?php the_content(); ?></div></div>
	<?php
endwhile;
get_footer();
