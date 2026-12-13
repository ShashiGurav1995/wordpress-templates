<?php
/**
 * Template Name: Customer reviews
 * Template Post Type: page
 *
 * @package Plumbline
 */

get_header();

while ( have_posts() ) :
	the_post();
	plumbline_page_hero(
		__( 'Verified reviews', 'plumbline' ),
		get_the_title(),
		__( 'Every review comes from a real order and is published whether it is one star or five. Filter by rating to see how each product holds up after months of use.', 'plumbline' )
	);
	?>
	<section class="section section--tight">
		<div class="container">
			<?php plumbline_core_shortcode( '[plumbline_reviews per_page="12"]' ); ?>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section section--tight"><div class="container--narrow entry-content"><?php the_content(); ?></div></section>
	<?php endif; ?>

	<section class="section section--tight">
		<div class="container">
			<div class="band">
				<div class="band__copy">
					<span class="eyebrow"><?php esc_html_e( 'Still deciding?', 'plumbline' ); ?></span>
					<h2><?php esc_html_e( 'Reviews tell you what worked for them. A fit session tells you what works for you.', 'plumbline' ); ?></h2>
					<a class="button button--light" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free fit session', 'plumbline' ); ?></a>
				</div>
				<div class="band__visual"><?php echo plumbline_illustration( 'session' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
