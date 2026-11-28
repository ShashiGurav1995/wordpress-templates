<?php
/**
 * Template Name: Reviews — store-wide review wall
 * Template Post Type: page
 *
 * SEO intent: "Crumbwright reviews", "best couverture chocolate for baking reviews", "almond flour for macarons reviews".
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="cw-main cw-landing">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="cw-landing-hero cw-landing-hero--center">
			<div class="cw-wrap cw-narrow">
				<p class="cw-eyebrow"><?php esc_html_e( 'Baker reviews', 'crumbwright' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="cw-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="cw-section">
			<div class="cw-wrap">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="cw-prose cw-narrow-left"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( shortcode_exists( 'crumbwright_reviews' ) ) {
					echo do_shortcode( '[crumbwright_reviews per_page="12"]' );
				} else {
					echo '<p class="cw-notice">' . esc_html__( 'Activate the Crumbwright Core plugin to show the review wall.', 'crumbwright' ) . '</p>';
				}
				?>
			</div>
		</section>

		<section class="cw-section cw-section--tint">
			<div class="cw-wrap cw-split">
				<div>
					<h2><?php esc_html_e( 'How we handle reviews', 'crumbwright' ); ?></h2>
					<ul class="cw-checklist">
						<li><?php esc_html_e( 'We publish every review — positive or not — that follows our simple guidelines.', 'crumbwright' ); ?></li>
						<li><?php esc_html_e( '“Verified buyer” means the reviewer bought that exact product from us.', 'crumbwright' ); ?></li>
						<li><?php esc_html_e( 'We never pay for reviews or offer discounts in exchange for them.', 'crumbwright' ); ?></li>
						<li><?php esc_html_e( 'When a lot changes (new harvest, new mill), we note it on the product page.', 'crumbwright' ); ?></li>
					</ul>
				</div>
				<div>
					<h2><?php esc_html_e( 'Questions', 'crumbwright' ); ?></h2>
					<?php
					crumbwright_faq(
						array(
							__( 'How do I leave a review?', 'crumbwright' )                => __( 'Open the product page and scroll to Reviews. We also email a link two weeks after delivery, once you’ve had time to bake.', 'crumbwright' ),
							__( 'What does “Baked:” on a review mean?', 'crumbwright' )  => __( 'Reviewers can tell us what they made with the ingredient — the quickest way to see if it suits your bake.', 'crumbwright' ),
							__( 'Can I filter by department or rating?', 'crumbwright' ) => __( 'Yes — use the filters above the wall, or tap a bar in the rating summary.', 'crumbwright' ),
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
