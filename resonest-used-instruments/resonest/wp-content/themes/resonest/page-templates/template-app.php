<?php
/**
 * Template Name: Resonest app (account, dashboard, sell)
 *
 * @package Resonest
 */

get_header();
$rn_pages = (array) get_option( 'resonest_pages', array() );
$rn_dash  = ! empty( $rn_pages['dashboard'] ) && (int) $rn_pages['dashboard'] === get_queried_object_id();
while ( have_posts() ) :
	the_post();
	?>
	<div class="rn-wrap rn-app<?php echo $rn_dash ? ' rn-app--dash' : ''; ?>">
		<?php if ( ! $rn_dash ) : ?>
			<header class="rn-app__head"><h1><?php the_title(); ?></h1></header>
		<?php endif; ?>
		<?php the_content(); ?>
	</div>
	<?php
endwhile;
get_footer();
