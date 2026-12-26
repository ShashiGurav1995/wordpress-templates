<?php
/**
 * Eligibility page: date check on top, editable rules below.
 *
 * @package Nearvein
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'parts/page-head' );
	?>
	<div class="when when--page"><div class="wrap"><?php get_template_part( 'parts/datecheck' ); ?></div></div>
	<div class="wrap page-body"><div class="prose"><?php the_content(); ?></div><p><a class="btn" href="<?php echo esc_url( nearvein_url( 'book' ) ); ?>"><?php nearvein_e( 'hero_cta' ); ?></a></p></div>
	<?php
endwhile;
get_footer();
