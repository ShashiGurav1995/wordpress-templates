<?php
/**
 * Template Name: Compare instruments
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
		<?php if ( function_exists( 'boomyard_listing' ) ) : ?>
			<?php echo do_shortcode( '[boomyard_compare]' ); ?>
			<section class="by-section" aria-labelledby="by-cmp-faq">
				<h2 id="by-cmp-faq"><?php esc_html_e( 'Comparing used instruments', 'boomyard' ); ?></h2>
				<?php
				boomyard_faq(
					array(
						array( __( 'How do I add instruments to compare?', 'boomyard' ), __( 'Tick Compare on any listing card or listing page. A tray appears at the bottom of the screen; when you have two to four instruments, choose Compare.', 'boomyard' ) ),
						array( __( 'What matters most when comparing?', 'boomyard' ), __( 'Condition and known issues first, then what is included and whether you can try it. A cheaper instrument that needs a fret level can cost more in the end.', 'boomyard' ) ),
					)
				);
				?>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
