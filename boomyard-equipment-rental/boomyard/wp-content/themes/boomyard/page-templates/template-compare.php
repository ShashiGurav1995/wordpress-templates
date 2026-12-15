<?php
/**
 * Template Name: Compare machines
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
				<h2 id="by-cmp-faq"><?php esc_html_e( 'Comparing equipment rentals', 'boomyard' ); ?></h2>
				<?php
				boomyard_faq(
					array(
						array( __( 'How do I add machines to compare?', 'boomyard' ), __( 'Tick Compare on any listing card or listing page. A tray appears at the bottom of the screen; when you have two to four machines, choose Compare.', 'boomyard' ) ),
						array( __( 'What matters most when comparing?', 'boomyard' ), __( 'Check operating hours, condition, transport and deposit as well as the rate for the full rental period.', 'boomyard' ) ),
					)
				);
				?>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;
get_footer();
