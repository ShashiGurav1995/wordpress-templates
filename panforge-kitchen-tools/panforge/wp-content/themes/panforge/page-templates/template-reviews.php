<?php
/**
 * Template Name: Reviews — store-wide review wall
 * Template Post Type: page
 *
 * SEO intent: "Panforge reviews", "best Japanese chef knife reviews", "carbon steel pan reviews".
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="pf-main pf-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="pf-landing-hero pf-landing-hero--center">
			<div class="pf-wrap pf-narrow">
				<p class="pf-eyebrow"><?php esc_html_e( 'Cook reviews', 'panforge' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="pf-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="pf-section">
			<div class="pf-wrap">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="pf-prose pf-narrow-left"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( shortcode_exists( 'panforge_reviews' ) ) {
					echo do_shortcode( '[panforge_reviews per_page="12"]' );
				} else {
					echo '<p class="pf-notice">' . esc_html__( 'Activate the Panforge Core plugin to show the review wall.', 'panforge' ) . '</p>';
				}
				?>
			</div>
		</section>

		<section class="pf-section pf-section--tint">
			<div class="pf-wrap pf-split">
				<div>
					<h2><?php esc_html_e( 'How we handle reviews', 'panforge' ); ?></h2>
					<ul class="pf-checklist">
						<li><?php esc_html_e( 'We publish every review — positive or not — that follows our simple guidelines.', 'panforge' ); ?></li>
						<li><?php esc_html_e( '“Verified buyer” means the reviewer bought that exact product from us.', 'panforge' ); ?></li>
						<li><?php esc_html_e( 'We never pay for reviews or offer discounts in exchange for them.', 'panforge' ); ?></li>
						<li><?php esc_html_e( 'When a lot changes (new harvest, new mill), we note it on the product page.', 'panforge' ); ?></li>
					</ul>
				</div>
				<div>
					<h2><?php esc_html_e( 'Questions', 'panforge' ); ?></h2>
					<?php
					panforge_faq(
						array(
							__( 'How do I leave a review?', 'panforge' )                => __( 'Open the product page and scroll to Reviews. We also email a link three weeks after delivery, once you’ve really cooked with it.', 'panforge' ),
							__( 'What does “First cooked:” mean?', 'panforge' )  => __( 'Reviewers can tell us the first thing they made with the tool — the quickest way to see if it suits how you cook.', 'panforge' ),
							__( 'Can I filter by department or rating?', 'panforge' ) => __( 'Yes — use the filters above the wall, or tap a bar in the rating summary.', 'panforge' ),
						)
					);
					?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
