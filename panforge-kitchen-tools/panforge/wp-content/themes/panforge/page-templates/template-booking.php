<?php
/**
 * Template Name: Booking — sharpening & classes
 * Template Post Type: page
 *
 * SEO intent: "knife sharpening near me", "knife skills class", "cast iron restoration", "pasta making class".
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
		<section class="pf-landing-hero">
			<div class="pf-wrap pf-split">
				<div>
					<p class="pf-eyebrow"><?php esc_html_e( 'The workshop', 'panforge' ); ?></p>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="pf-lede"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
				<ul class="pf-checklist">
					<li><?php esc_html_e( 'Whetstone sharpening by hand — never a grinding wheel', 'panforge' ); ?></li>
					<li><?php esc_html_e( 'Small classes — never more than 8 at the bench', 'panforge' ); ?></li>
					<li><?php esc_html_e( 'Knives, boards and pans provided in every class', 'panforge' ); ?></li>
					<li><?php esc_html_e( 'Free cancellation up to 48 hours before', 'panforge' ); ?></li>
				</ul>
			</div>
		</section>

		<section class="pf-section">
			<div class="pf-wrap pf-landing-grid">
				<div class="pf-landing-main">
					<div class="pf-prose"><?php the_content(); ?></div>
					<?php
					if ( shortcode_exists( 'panforge_booking' ) ) {
						echo do_shortcode( '[panforge_booking]' );
					} else {
						echo '<p class="pf-notice">' . esc_html__( 'Activate the Panforge Core plugin to enable online booking.', 'panforge' ) . '</p>';
					}
					?>
				</div>
				<aside class="pf-landing-aside">
					<div class="pf-aside-card">
						<h2><?php echo panforge_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Where we sharpen', 'panforge' ); ?></h2>
						<p><?php esc_html_e( 'Panforge Workshop, 40 Foundry Row (look for the copper pan sign). Street parking and a bike rack outside.', 'panforge' ); ?></p>
					</div>
					<div class="pf-aside-card">
						<h2><?php echo panforge_icon( 'chef' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Bring', 'panforge' ); ?></h2>
						<p><?php esc_html_e( 'Closed-toe shoes for classes. For sharpening, wrap each knife in a tea towel or blade guard. For the cast-iron clinic, bring your rustiest pan — the worse, the better.', 'panforge' ); ?></p>
					</div>
					<div class="pf-aside-card">
						<h2><?php echo panforge_icon( 'gift' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Gift a class or a sharpening', 'panforge' ); ?></h2>
						<p><?php esc_html_e( 'Book in someone else’s name and add a note — we’ll send them a printable card.', 'panforge' ); ?></p>
					</div>
				</aside>
			</div>
		</section>

		<section class="pf-section pf-section--tint">
			<div class="pf-wrap pf-narrow">
				<h2><?php esc_html_e( 'Booking questions', 'panforge' ); ?></h2>
				<?php
				panforge_faq(
					array(
						__( 'How much does knife sharpening cost?', 'panforge' )               => __( '$8 per knife on whetstones, $15 for chip or broken-tip repair. Every knife bought from Panforge is sharpened free for life. Serrated bread knives are included.', 'panforge' ),
						__( 'How long does sharpening take?', 'panforge' )                     => __( 'Drop-off slots are 30 minutes for up to 3 knives — browse or grab a coffee and they’re ready. Bigger batches are ready the next working day.', 'panforge' ),
						__( 'Do I need experience for Knife Skills 101?', 'panforge' )         => __( 'No. We start with how to hold the knife and finish with julienne and chiffonade. Bring your own knife if you want us to sharpen it in the break.', 'panforge' ),
						__( 'Can you save a badly rusted cast-iron pan?', 'panforge' )         => __( 'Almost always. Unless it’s cracked or warped, the clinic strips it back to bare iron and builds new seasoning — you cook in it before you leave.', 'panforge' ),
						__( 'Can I cancel or reschedule?', 'panforge' )                         => __( 'Yes — free of charge up to 48 hours before. After that we’ll offer a seat in a later class.', 'panforge' ),
					)
				);
				?>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
