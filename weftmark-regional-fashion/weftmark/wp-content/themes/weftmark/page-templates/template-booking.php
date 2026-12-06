<?php
/**
 * Template Name: Booking — Home Try-On, fittings & workshops
 * Template Post Type: page
 *
 * SEO intent: "try clothes at home India", "saree draping class Bengaluru", "handloom store fitting appointment".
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
				<p class="wm-eyebrow"><?php esc_html_e( 'Try it on, properly', 'weftmark' ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="wm-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="wm-section wm-section--flush">
			<div class="wm-wrap wm-booking-layout">
				<div class="wm-booking-main">
					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="wm-prose"><?php the_content(); ?></div>
					<?php endif; ?>
					<?php
					if ( shortcode_exists( 'weftmark_booking' ) ) {
						echo do_shortcode( '[weftmark_booking]' );
					} else {
						echo '<p class="wm-notice">' . esc_html__( 'Activate the Weftmark Core plugin to enable bookings.', 'weftmark' ) . '</p>';
					}
					?>
				</div>
				<aside class="wm-booking-aside">
					<div class="wm-aside-card">
						<h2><?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'How Home Try-On works', 'weftmark' ); ?></h2>
						<ol class="wm-mini-steps">
							<li><?php esc_html_e( 'Add up to 4 pieces with the house icon (“Try at home”).', 'weftmark' ); ?></li>
							<li><?php esc_html_e( 'Pick a morning or evening delivery window.', 'weftmark' ); ?></li>
							<li><?php esc_html_e( 'Keep them 5 days. Pay by UPI or cash for what you keep.', 'weftmark' ); ?></li>
							<li><?php esc_html_e( 'Our courier collects the rest. No fee, no deposit.', 'weftmark' ); ?></li>
						</ol>
						<a class="wm-link-arrow" href="<?php echo esc_url( add_query_arg( 'tryon', 1, weftmark_shop_url() ) ); ?>"><?php esc_html_e( 'Browse Try-On pieces', 'weftmark' ); ?> <?php echo weftmark_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					</div>
					<div class="wm-aside-card">
						<h2><?php echo weftmark_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'The studio', 'weftmark' ); ?></h2>
						<p><?php esc_html_e( '14 Weavers Lane, HAL 2nd Stage, Indiranagar, Bengaluru 560038 — two minutes from Indiranagar metro.', 'weftmark' ); ?></p>
						<p class="wm-small"><?php echo esc_html( weftmark_mod( 'weftmark_hours' ) ); ?></p>
					</div>
				</aside>
			</div>
		</section>

		<section class="wm-section wm-section--tint">
			<div class="wm-wrap wm-narrow">
				<h2><?php esc_html_e( 'Booking questions', 'weftmark' ); ?></h2>
				<?php
				weftmark_faq(
					array(
						__( 'Is Home Try-On really free?', 'weftmark' )               => __( 'Yes. Delivery, five days at home and collection are free in Bengaluru, Mumbai, Delhi NCR, Pune, Hyderabad, Chennai, Kolkata, Ahmedabad and Jaipur. You pay only for the pieces you keep.', 'weftmark' ),
						__( 'Can I try two sizes of the same piece?', 'weftmark' )     => __( 'Yes — tell us in the notes and we’ll pack both sizes. It still counts as one of your four pieces.', 'weftmark' ),
						__( 'What happens at a studio fitting?', 'weftmark' )          => __( 'Forty-five minutes with a stylist and our tailor. We pull pieces in your size, pin hems to your height and can alter on the spot for pieces you buy.', 'weftmark' ),
						__( 'Do I need to buy anything after a draping session?', 'weftmark' ) => __( 'No. The ₹499 fee is redeemable against any saree within 30 days, but the session stands on its own.', 'weftmark' ),
						__( 'How do I change or cancel a booking?', 'weftmark' )       => __( 'Reply to your confirmation email or call the studio at least a day before. There is never a cancellation fee.', 'weftmark' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
