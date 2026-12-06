<?php
/**
 * Template Name: Order status — track without signing in
 * Template Post Type: page
 *
 * SEO intent: "Weftmark order tracking", "track my order".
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
		<section class="wm-landing-hero wm-landing-hero--center">
			<div class="wm-wrap wm-narrow">
				<p class="wm-eyebrow"><?php esc_html_e( 'Order status', 'weftmark' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="wm-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<section class="wm-section wm-section--flush">
			<div class="wm-wrap wm-narrow">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="wm-prose"><?php the_content(); ?></div>
				<?php endif; ?>
				<?php
				if ( shortcode_exists( 'weftmark_order_status' ) ) {
					echo do_shortcode( '[weftmark_order_status]' );
				} elseif ( shortcode_exists( 'woocommerce_order_tracking' ) ) {
					echo do_shortcode( '[woocommerce_order_tracking]' );
				}
				?>
			</div>
		</section>
		<section class="wm-section wm-section--tint">
			<div class="wm-wrap wm-narrow">
				<h2><?php esc_html_e( 'What each step means', 'weftmark' ); ?></h2>
				<ol class="wm-status-legend">
					<li><strong><?php esc_html_e( 'Order placed', 'weftmark' ); ?></strong> <?php esc_html_e( 'We have your order and payment (or your cash-on-delivery choice).', 'weftmark' ); ?></li>
					<li><strong><?php esc_html_e( 'Hand-checked & packed', 'weftmark' ); ?></strong> <?php esc_html_e( 'Every piece is inspected for weaving flaws, steamed and folded in muslin. Hem-tailored pieces are altered first — allow 2 extra days.', 'weftmark' ); ?></li>
					<li><strong><?php esc_html_e( 'Shipped', 'weftmark' ); ?></strong> <?php esc_html_e( 'You’ll get an email with the courier and tracking number.', 'weftmark' ); ?></li>
					<li><strong><?php esc_html_e( 'Delivered', 'weftmark' ); ?></strong> <?php esc_html_e( 'Your 15-day Fair Fit exchange window starts.', 'weftmark' ); ?></li>
				</ol>
				<?php
				weftmark_faq(
					array(
						__( 'Where do I find my order number?', 'weftmark' )   => __( 'It’s in the subject line of your order confirmation email, e.g. “Your Weftmark order #1042”.', 'weftmark' ),
						__( 'My order hasn’t moved in days.', 'weftmark' )     => __( 'Handwoven pieces occasionally need an extra quality pass. If nothing has changed in three working days, write to us from the Contact page with your order number and we’ll check personally.', 'weftmark' ),
						__( 'How do I exchange a size?', 'weftmark' )          => __( 'Within 15 days of delivery, request an exchange from My Account or the Contact page. We collect the old piece and send the new size free.', 'weftmark' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
