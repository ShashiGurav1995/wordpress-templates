<?php
/**
 * Template Name: Boomyard app (account, dashboard, sell)
 *
 * @package Boomyard
 */

get_header();
$by_pages = (array) get_option( 'boomyard_pages', array() );
$by_dash  = ! empty( $by_pages['dashboard'] ) && (int) $by_pages['dashboard'] === get_queried_object_id();
while ( have_posts() ) :
	the_post();
	?>
	<div class="by-wrap by-app<?php echo $by_dash ? ' by-app--dash' : ''; ?>">
		<?php if ( ! $by_dash ) : ?>
			<header class="by-app__head"><h1><?php the_title(); ?></h1></header>
		<?php endif; ?>
		<?php the_content(); ?>
	</div>
	<?php
endwhile;
get_footer();
