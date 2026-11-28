<?php
/**
 * Template Name: Product comparison
 * Template Post Type: page
 *
 * @package Plumbline
 */

get_header();

while ( have_posts() ) :
	the_post();
	plumbline_page_hero(
		__( 'Side by side', 'plumbline' ),
		get_the_title(),
		__( 'Height ranges, weight capacity, adjustments, warranty and price — in one table. Tick “Compare” on any product card to build your own comparison.', 'plumbline' )
	);
	?>
	<section class="section section--tight">
		<div class="container">
			<?php plumbline_core_shortcode( '[plumbline_compare]' ); ?>
		</div>
	</section>

	<section class="section section--cream">
		<div class="container">
			<div class="section-head">
				<div>
					<span class="eyebrow"><?php esc_html_e( 'How to read the table', 'plumbline' ); ?></span>
					<h2><?php esc_html_e( 'Three numbers matter most.', 'plumbline' ); ?></h2>
				</div>
			</div>
			<div class="guide-grid">
				<div class="guide-card">
					<?php plumbline_the_icon( 'ruler', 'icon--lg' ); ?>
					<h3><?php esc_html_e( 'Designed-for height', 'plumbline' ); ?></h3>
					<p class="muted"><?php esc_html_e( 'Sit inside the range, not at its edge. If you are within 3 cm of either end, a fit session is worth the 20 minutes.', 'plumbline' ); ?></p>
				</div>
				<div class="guide-card">
					<?php plumbline_the_icon( 'spark', 'icon--lg' ); ?>
					<h3><?php esc_html_e( 'Adjustment points', 'plumbline' ); ?></h3>
					<p class="muted"><?php esc_html_e( 'Seat depth and lumbar height do more for comfort than tilt tension. More points help shared or multi-user desks most.', 'plumbline' ); ?></p>
				</div>
				<div class="guide-card">
					<?php plumbline_the_icon( 'shield', 'icon--lg' ); ?>
					<h3><?php esc_html_e( 'Warranty length', 'plumbline' ); ?></h3>
					<p class="muted"><?php esc_html_e( 'A long warranty is only useful with spare parts. Every Plumbline part is sold separately, for life.', 'plumbline' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section section--tight"><div class="container--narrow entry-content"><?php the_content(); ?></div></section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
