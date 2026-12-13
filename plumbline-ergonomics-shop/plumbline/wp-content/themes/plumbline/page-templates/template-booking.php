<?php
/**
 * Template Name: Fit session booking
 * Template Post Type: page
 *
 * @package Plumbline
 */

get_header();

while ( have_posts() ) :
	the_post();
	plumbline_page_hero(
		__( 'Free · 20 minutes · on video', 'plumbline' ),
		get_the_title(),
		__( 'A Plumbline setup specialist reviews your desk, chair and screen on a short video call — then sends a written plan. Free tweaks first; products only if you need them.', 'plumbline' )
	);
	?>
	<div class="container template-grid">
		<div>
			<span class="eyebrow"><?php esc_html_e( 'How it works', 'plumbline' ); ?></span>
			<h2><?php esc_html_e( 'What happens on the call', 'plumbline' ); ?></h2>
			<ol class="steps-list">
				<li><span><strong><?php esc_html_e( 'Quick context', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'How many hours you work, where you feel discomfort, what you already own.', 'plumbline' ); ?></span></span></li>
				<li><span><strong><?php esc_html_e( 'Show us your setup', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Prop your phone or laptop to the side; we check elbow, eye and seat heights against your measurements.', 'plumbline' ); ?></span></span></li>
				<li><span><strong><?php esc_html_e( 'Free fixes, live', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Most people leave with a better setup before buying anything.', 'plumbline' ); ?></span></span></li>
				<li><span><strong><?php esc_html_e( 'Your written plan', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Within one working day: your target heights, plus any products sized to you.', 'plumbline' ); ?></span></span></li>
			</ol>

			<div class="service-list" style="grid-template-columns:1fr 1fr">
				<div class="service">
					<strong><?php esc_html_e( 'Fit session', 'plumbline' ); ?></strong>
					<div class="amount"><?php esc_html_e( 'Free', 'plumbline' ); ?></div>
					<p class="muted"><?php esc_html_e( '20 minutes. Ideal before your first purchase.', 'plumbline' ); ?></p>
				</div>
				<div class="service">
					<strong><?php esc_html_e( 'In-depth setup review', 'plumbline' ); ?></strong>
					<div class="amount"><?php echo esc_html( plumbline_opt( 'consult_price' ) ? ( function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : '$' ) . plumbline_opt( 'consult_price' ) : __( 'Free', 'plumbline' ) ); ?></div>
					<p class="muted"><?php esc_html_e( '45 minutes, multi-person or complex setups. Fee credited against any order.', 'plumbline' ); ?></p>
				</div>
			</div>

			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content" style="margin-top:32px"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>

		<div class="panel" id="book">
			<h2><?php esc_html_e( 'Pick a time', 'plumbline' ); ?></h2>
			<p class="muted"><?php esc_html_e( 'All times are shown in the store’s local time zone. You will get a confirmation email with a video link.', 'plumbline' ); ?></p>
			<?php plumbline_core_shortcode( '[plumbline_booking]' ); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
