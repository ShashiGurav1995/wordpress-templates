<?php
/**
 * Template Name: Order status — guest tracking
 * Template Post Type: page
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
				<p class="cw-eyebrow"><?php esc_html_e( 'Order status', 'crumbwright' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="cw-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="cw-section">
			<div class="cw-wrap cw-narrow">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="cw-prose"><?php the_content(); ?></div>
				<?php endif; ?>
				<div class="cw-track-card">
					<?php
					if ( shortcode_exists( 'crumbwright_order_status' ) ) {
						echo do_shortcode( '[crumbwright_order_status]' );
					} elseif ( shortcode_exists( 'woocommerce_order_tracking' ) ) {
						echo do_shortcode( '[woocommerce_order_tracking]' );
					}
					?>
				</div>
				<?php if ( is_user_logged_in() && function_exists( 'wc_get_account_endpoint_url' ) ) : ?>
					<p class="cw-center"><a class="cw-link-arrow" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'See all your orders', 'crumbwright' ); ?> <?php echo crumbwright_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
				<?php endif; ?>

				<ol class="cw-progress cw-progress--explain" aria-label="<?php esc_attr_e( 'What each stage means', 'crumbwright' ); ?>">
					<li class="is-done"><span><strong><?php esc_html_e( 'Order received', 'crumbwright' ); ?></strong> <?php esc_html_e( 'Payment confirmed.', 'crumbwright' ); ?></span></li>
					<li class="is-done"><span><strong><?php esc_html_e( 'Weighed & packed', 'crumbwright' ); ?></strong> <?php esc_html_e( 'Usually within 1–2 business days.', 'crumbwright' ); ?></span></li>
					<li class="is-done"><span><strong><?php esc_html_e( 'Shipped', 'crumbwright' ); ?></strong> <?php esc_html_e( 'You get an email with tracking.', 'crumbwright' ); ?></span></li>
					<li class="is-done"><span><strong><?php esc_html_e( 'In your kitchen', 'crumbwright' ); ?></strong> <?php esc_html_e( 'Happy baking!', 'crumbwright' ); ?></span></li>
				</ol>

				<h2><?php esc_html_e( 'Delivery questions', 'crumbwright' ); ?></h2>
				<?php
				crumbwright_faq(
					array(
						__( 'Where is my order number?', 'crumbwright' )              => __( 'In the subject line of your confirmation email, e.g. “Order #1042”.', 'crumbwright' ),
						__( 'Why hasn’t my chocolate shipped yet?', 'crumbwright' )   => __( 'From May to September we ship heat-sensitive items Monday to Wednesday only, so they never sit in a warm depot over the weekend.', 'crumbwright' ),
						__( 'My order arrived damaged or bloomed.', 'crumbwright' )  => __( 'Sorry! Reply to your order email with a photo within 30 days and we’ll replace or refund it under our Bake-Happy Promise.', 'crumbwright' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
