<?php
/**
 * Template Name: Reviews hub
 *
 * @package Boomyard
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-page by-landing">
		<?php boomyard_breadcrumbs(); ?>
		<header class="by-landing__head">
			<h1><?php the_title(); ?></h1>
			<div class="by-landing__intro"><?php the_content(); ?></div>
		</header>
		<?php echo function_exists( 'boomyard_listing' ) ? do_shortcode( '[boomyard_reviews]' ) : ''; ?>
	</div>
	<?php
endwhile;
get_footer();
