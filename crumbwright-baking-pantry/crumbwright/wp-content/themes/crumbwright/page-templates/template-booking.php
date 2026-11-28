<?php
/**
 * Template Name: Booking — classes & chef consults
 * Template Post Type: page
 *
 * SEO intent: "baking classes near me", "croissant class", "sourdough starter help", "pastry chef consultation".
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
		<section class="cw-landing-hero">
			<div class="cw-wrap cw-split">
				<div>
					<p class="cw-eyebrow"><?php esc_html_e( 'Bake Lab', 'crumbwright' ); ?></p>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="cw-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
				<ul class="cw-checklist">
					<li><?php esc_html_e( 'Small groups — never more than 8 at the bench', 'crumbwright' ); ?></li>
					<li><?php esc_html_e( 'All ingredients, aprons and take-home boxes included', 'crumbwright' ); ?></li>
					<li><?php esc_html_e( 'Free 20-minute video calls with a pastry chef', 'crumbwright' ); ?></li>
					<li><?php esc_html_e( 'Free cancellation up to 48 hours before', 'crumbwright' ); ?></li>
				</ul>
			</div>
		</section>

		<section class="cw-section">
			<div class="cw-wrap cw-landing-grid">
				<div class="cw-landing-main">
					<div class="cw-prose"><?php the_content(); ?></div>
					<?php
					if ( shortcode_exists( 'crumbwright_booking' ) ) {
						echo do_shortcode( '[crumbwright_booking]' );
					} else {
						echo '<p class="cw-notice">' . esc_html__( 'Activate the Crumbwright Core plugin to enable online booking.', 'crumbwright' ) . '</p>';
					}
					?>
				</div>
				<aside class="cw-landing-aside">
					<div class="cw-aside-card">
						<h2><?php echo crumbwright_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Where we bake', 'crumbwright' ); ?></h2>
						<p><?php esc_html_e( 'Crumbwright Kitchen, 12 Mill Lane (rear door, look for the wheat sign). Street parking and a bike rack outside.', 'crumbwright' ); ?></p>
					</div>
					<div class="cw-aside-card">
						<h2><?php echo crumbwright_icon( 'chef' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Bring', 'crumbwright' ); ?></h2>
						<p><?php esc_html_e( 'Closed-toe shoes and an appetite. For the starter clinic, bring your starter (even if it’s sulking) — we’ll diagnose it together.', 'crumbwright' ); ?></p>
					</div>
					<div class="cw-aside-card">
						<h2><?php echo crumbwright_icon( 'gift' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Gift a class', 'crumbwright' ); ?></h2>
						<p><?php esc_html_e( 'Book in someone else’s name and add a note — we’ll send them a printable card.', 'crumbwright' ); ?></p>
					</div>
				</aside>
			</div>
		</section>

		<section class="cw-section cw-section--tint">
			<div class="cw-wrap cw-narrow">
				<h2><?php esc_html_e( 'Booking questions', 'crumbwright' ); ?></h2>
				<?php
				crumbwright_faq(
					array(
						__( 'Do I need any experience for the croissant class?', 'crumbwright' )   => __( 'No. We start from the détrempe and walk through every fold. If you can roll out pastry, you can laminate.', 'crumbwright' ),
						__( 'What happens in a free chef consult?', 'crumbwright' )                => __( 'A 20-minute video call with one of our pastry chefs. Send a photo of the bake that went wrong and we’ll troubleshoot it together and suggest fixes — no sales pitch.', 'crumbwright' ),
						__( 'How do I pay for a class?', 'crumbwright' )                           => __( 'Request a seat and we’ll confirm by email within one business day with a secure payment link. Your seat is held for 48 hours.', 'crumbwright' ),
						__( 'Can I cancel or reschedule?', 'crumbwright' )                         => __( 'Yes — free of charge up to 48 hours before. After that we’ll offer a seat in a later class.', 'crumbwright' ),
						__( 'Do you run private or team classes?', 'crumbwright' )                 => __( 'Yes, for 6–10 people. Choose any class time and mention it in the notes, or book a wholesale consult to talk it through.', 'crumbwright' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
