<?php
/**
 * Template Name: Equipment pricing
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
		<?php if ( boomyard_core_active() ) : ?>
		<h2>Estimate monthly owner earnings</h2>
		<?php echo do_shortcode( '[boomyard_fee_calculator]' ); ?>
		<h2>Current rental rates</h2>
		<?php echo do_shortcode( '[boomyard_price_guide]' ); ?>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
