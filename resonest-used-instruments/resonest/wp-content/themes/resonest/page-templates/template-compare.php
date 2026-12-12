<?php
/**
 * Template Name: Compare instruments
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
		<?php if ( function_exists( 'resonest_listing' ) ) : ?>
			<?php echo do_shortcode( '[resonest_compare]' ); ?>
			<section class="rn-section" aria-labelledby="rn-cmp-faq">
				<h2 id="rn-cmp-faq"><?php esc_html_e( 'Comparing used instruments', 'resonest' ); ?></h2>
				<?php
				resonest_faq(
					array(
						array( __( 'How do I add instruments to compare?', 'resonest' ), __( 'Tick Compare on any listing card or listing page. A tray appears at the bottom of the screen; when you have two to four instruments, choose Compare.', 'resonest' ) ),
						array( __( 'What matters most when comparing?', 'resonest' ), __( 'Condition and known issues first, then what is included and whether you can try it. A cheaper instrument that needs a fret level can cost more in the end.', 'resonest' ) ),
					)
				);
				?>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
