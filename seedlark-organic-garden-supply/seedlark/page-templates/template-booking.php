<?php
/**
 * Template Name: Booking — Garden consult & pickup
 * Template Post Type: page
 *
 * SEO angle: "organic garden consultation", "soil test near me", "organic garden supplies pickup".
 *
 * @package Seedlark
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sl-page-hero">
		<div class="sl-container">
			<span class="sl-eyebrow"><?php esc_html_e( 'Book a grower', 'seedlark' ); ?></span>
			<?php the_title( '<h1>', '</h1>' ); ?>
			<p class="sl-lead">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Talk to a Seedlark grower about your beds, get a soil test read-out, or reserve a curbside pickup slot for your organic supplies.', 'seedlark' );
				?>
			</p>
			<div class="sl-page-hero__meta">
				<span>✓ <?php esc_html_e( '20-minute planning calls are free', 'seedlark' ); ?></span>
				<span>✓ <?php esc_html_e( 'Confirmation by email', 'seedlark' ); ?></span>
				<span>✓ <?php esc_html_e( 'Reschedule any time', 'seedlark' ); ?></span>
			</div>
		</div>
	</section>

	<div class="sl-container sl-split">
		<div>
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content" style="margin-bottom:24px"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php
			if ( shortcode_exists( 'seedlark_booking' ) ) {
				echo do_shortcode( '[seedlark_booking]' );
			} elseif ( current_user_can( 'activate_plugins' ) ) {
				echo '<p class="sl-notice sl-notice--error">' . esc_html__( 'Activate the Seedlark Core plugin to enable bookings.', 'seedlark' ) . '</p>';
			}
			?>
		</div>
		<aside class="sl-aside-card">
			<h2 style="font-size:1.3rem"><?php esc_html_e( 'What to expect', 'seedlark' ); ?></h2>
			<ul class="sl-checklist">
				<li><?php esc_html_e( 'A grower reviews your notes before the call.', 'seedlark' ); ?></li>
				<li><?php esc_html_e( 'You get a written plan: soil, feed and planting dates for your zone.', 'seedlark' ); ?></li>
				<li><?php esc_html_e( 'A shopping list you can buy in one click — or not. No hard sell.', 'seedlark' ); ?></li>
				<li><?php esc_html_e( 'Soil-test bookings include a prepaid return mailer.', 'seedlark' ); ?></li>
			</ul>
			<p style="font-size:.9rem;color:var(--sl-muted)"><?php esc_html_e( 'Paid services are credited back as store credit on orders over $75 within 30 days.', 'seedlark' ); ?></p>
		</aside>
	</div>
	<?php
endwhile;

seedlark_faq(
	array(
		array( __( 'Is the garden planning consult really free?', 'seedlark' ), __( 'Yes. The 20-minute video call is free with no purchase required. We offer it because a good plan saves you from buying things you don’t need.', 'seedlark' ) ),
		array( __( 'How does the soil test work?', 'seedlark' ), __( 'Book the soil test, and we mail a kit with a prepaid return envelope. Results arrive in about 10 days with an organic amendment plan matched to your pH and nutrient levels.', 'seedlark' ) ),
		array( __( 'Can I pick up my organic supplies instead of shipping?', 'seedlark' ), __( 'Yes. Choose “Local pickup” at checkout, then book a curbside slot here. Bulky soils and compost are often cheaper to collect.', 'seedlark' ) ),
		array( __( 'How do I reschedule or cancel?', 'seedlark' ), __( 'Reply to your confirmation email with a new time, or book a new slot and we’ll release the old one. There’s no fee for changes.', 'seedlark' ) ),
	),
	__( 'Booking questions', 'seedlark' )
);
get_footer();
