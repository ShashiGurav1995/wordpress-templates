<?php
/**
 * Template Name: Reviews — fit notes wall
 * Template Post Type: page
 *
 * SEO intent: "Weftmark reviews", "handloom kurta reviews", "Kolhapuri chappal sizing reviews".
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="wm-main wm-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="wm-landing-hero">
			<div class="wm-wrap wm-narrow-left">
				<p class="wm-eyebrow"><?php esc_html_e( 'Reviews & fit notes', 'weftmark' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="wm-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<section class="wm-section wm-section--flush">
			<div class="wm-wrap">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="wm-prose wm-narrow-left"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( shortcode_exists( 'weftmark_reviews' ) ) {
					echo do_shortcode( '[weftmark_reviews per_page="12"]' );
				}
				?>
			</div>
		</section>
		<section class="wm-section wm-section--tint">
			<div class="wm-wrap wm-narrow">
				<h2><?php esc_html_e( 'How our reviews work', 'weftmark' ); ?></h2>
				<?php
				weftmark_faq(
					array(
						__( 'Who can leave a review?', 'weftmark' )         => __( 'Anyone can, but reviews from people who bought the piece from us are marked “Verified buyer”. We never edit, hide or pay for reviews — low ratings stay up alongside our reply.', 'weftmark' ),
						__( 'What do the fit notes mean?', 'weftmark' )     => __( 'Reviewers tell us the size they bought and whether it ran small, true or large. We total those answers into the fit bar you see on each product page.', 'weftmark' ),
						__( 'Do you pass reviews on to makers?', 'weftmark' ) => __( 'Yes. Every quarter we share reviews and fit notes with each collective — that’s how the Dabu kurta got its longer sleeves.', 'weftmark' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
