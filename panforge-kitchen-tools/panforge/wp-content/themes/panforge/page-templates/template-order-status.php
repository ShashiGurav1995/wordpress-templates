<?php
/**
 * Template Name: Order status — guest tracking
 * Template Post Type: page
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
				<p class="pf-eyebrow"><?php esc_html_e( 'Order status', 'panforge' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="pf-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="pf-section">
			<div class="pf-wrap pf-narrow">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div class="pf-prose"><?php the_content(); ?></div>
				<?php endif; ?>
				<div class="pf-track-card">
					<?php
					if ( shortcode_exists( 'panforge_order_status' ) ) {
						echo do_shortcode( '[panforge_order_status]' );
					} elseif ( shortcode_exists( 'woocommerce_order_tracking' ) ) {
						echo do_shortcode( '[woocommerce_order_tracking]' );
					}
					?>
				</div>
				<?php if ( is_user_logged_in() && function_exists( 'wc_get_account_endpoint_url' ) ) : ?>
					<p class="pf-center"><a class="pf-link-arrow" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'See all your orders', 'panforge' ); ?> <?php echo panforge_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></p>
				<?php endif; ?>

				<ol class="pf-progress pf-progress--explain" aria-label="<?php esc_attr_e( 'What each stage means', 'panforge' ); ?>">
					<li class="is-done"><span><strong><?php esc_html_e( 'Order received', 'panforge' ); ?></strong> <?php esc_html_e( 'Payment confirmed.', 'panforge' ); ?></span></li>
					<li class="is-done"><span><strong><?php esc_html_e( 'Edge-checked & packed', 'panforge' ); ?></strong> <?php esc_html_e( 'Every edge inspected; usually within 1–2 business days.', 'panforge' ); ?></span></li>
					<li class="is-done"><span><strong><?php esc_html_e( 'Shipped', 'panforge' ); ?></strong> <?php esc_html_e( 'You get an email with tracking.', 'panforge' ); ?></span></li>
					<li class="is-done"><span><strong><?php esc_html_e( 'On your counter', 'panforge' ); ?></strong> <?php esc_html_e( 'Happy cooking!', 'panforge' ); ?></span></li>
				</ol>

				<h2><?php esc_html_e( 'Delivery questions', 'panforge' ); ?></h2>
				<?php
				panforge_faq(
					array(
						__( 'Where is my order number?', 'panforge' )              => __( 'In the subject line of your confirmation email, e.g. “Order #1042”.', 'panforge' ),
						__( 'Why does my knife need a signature?', 'panforge' )    => __( 'Bladed items ship with an adult-signature service so they’re never left on a doorstep or handed to a minor. Not home? The courier leaves a card to rebook or collect.', 'panforge' ),
						__( 'Why did my order arrive in two boxes?', 'panforge' )  => __( 'Heavy cast iron and baking steels ship double-boxed on their own, so they can’t dent lighter tools in transit. Both boxes share the same tracking page.', 'panforge' ),
						__( 'My order arrived damaged.', 'panforge' )              => __( 'Sorry! Reply to your order email with a photo and we’ll send a replacement straight away under our Forged-for-Life Promise.', 'panforge' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
