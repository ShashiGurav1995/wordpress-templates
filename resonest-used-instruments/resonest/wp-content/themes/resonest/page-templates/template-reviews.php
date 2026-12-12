<?php
/**
 * Template Name: Reviews hub
 *
 * @package Resonest
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="rn-wrap rn-page rn-landing">
		<?php resonest_breadcrumbs(); ?>
		<header class="rn-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="rn-landing__intro"><?php the_content(); ?></div>
		</header>
		<?php echo function_exists( 'resonest_listing' ) ? do_shortcode( '[resonest_reviews]' ) : ''; ?>
	</div>
	<?php
endwhile;
get_footer();
