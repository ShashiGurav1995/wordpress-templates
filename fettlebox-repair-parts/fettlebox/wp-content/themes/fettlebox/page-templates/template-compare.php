<?php
/**
 * Template Name: Compare parts
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head page-head--grid">
		<div class="wrap">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Price, warranty, difficulty and how often each part fixed the problem, side by side.', 'fettlebox' ) ); ?></p>
		</div>
	</header>
	<div class="wrap" id="compare" style="padding-bottom:56px">
		<?php echo shortcode_exists( 'fettlebox_compare' ) ? do_shortcode( '[fettlebox_compare]' ) : ''; ?>
		<p class="muted" style="margin-top:14px"><?php esc_html_e( 'Tick "Compare" on up to four parts anywhere in the catalogue to build your own comparison.', 'fettlebox' ); ?></p>
	</div>
	<section class="section section--blue">
		<div class="wrap">
			<div class="promise-grid">
				<div class="card">
					<?php fettlebox_the_icon( 'shield' ); ?>
					<h3><?php esc_html_e( 'Genuine OEM', 'fettlebox' ); ?></h3>
					<p class="mb-0"><?php esc_html_e( 'Made for the appliance maker. Exactly what came out of the factory, usually at a higher price.', 'fettlebox' ); ?></p>
				</div>
				<div class="card">
					<?php fettlebox_the_icon( 'check' ); ?>
					<h3><?php esc_html_e( 'Fit-tested compatible', 'fettlebox' ); ?></h3>
					<p class="mb-0"><?php esc_html_e( 'Same dimensions and fittings, checked on the listed models in our workshop. Often a longer warranty.', 'fettlebox' ); ?></p>
				</div>
				<div class="card">
					<?php fettlebox_the_icon( 'star' ); ?>
					<h3><?php esc_html_e( 'Fixed-it rate', 'fettlebox' ); ?></h3>
					<p class="mb-0"><?php esc_html_e( 'The share of reviewers who said the part solved their problem. Only counted from real answers.', 'fettlebox' ); ?></p>
				</div>
			</div>
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content" style="margin-top:32px"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
