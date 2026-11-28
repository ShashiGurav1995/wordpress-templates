<?php
/**
 * Template Name: Full width (no title)
 * Template Post Type: page, post
 *
 * A blank canvas for pages built entirely with blocks.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="lh-full entry-content">
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();
