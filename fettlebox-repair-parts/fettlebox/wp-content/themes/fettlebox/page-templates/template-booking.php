<?php
/**
 * Template Name: Repair call booking
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fb_faqs = array(
	array( __( 'What do I need for the call?', 'fettlebox' ), __( 'A phone or laptop with a camera, the model number from the rating label, and if possible the appliance pulled out so we can see the problem area.', 'fettlebox' ) ),
	array( __( 'Is the fit check really free?', 'fettlebox' ), __( 'Yes. Fifteen minutes to confirm the exact part number before you buy, with no obligation to order from us.', 'fettlebox' ) ),
	array( __( 'What if the guided call does not fix it?', 'fettlebox' ), __( 'If the technician cannot get you to a working repair, the call is free. The fee is also credited back when you buy the part from us.', 'fettlebox' ) ),
	array( __( 'Who are the local fixers?', 'fettlebox' ), __( 'Independent repairers near you. They confirm the price before they visit and you pay them directly.', 'fettlebox' ) ),
);
add_action(
	'wp_head',
	function () use ( $fb_faqs ) {
		fettlebox_faq_schema( $fb_faqs );
	},
	30
);

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head page-head--grid">
		<div class="wrap">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php echo esc_html( has_excerpt() ? get_the_excerpt() : __( 'Show us the label and the broken part on video. We confirm the part, or talk you through the fix.', 'fettlebox' ) ); ?></p>
		</div>
	</header>

	<div class="wrap booking-layout">
		<div>
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content" style="margin-bottom:24px"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php
			if ( shortcode_exists( 'fettlebox_booking' ) ) {
				echo do_shortcode( '[fettlebox_booking]' );
			} else {
				echo '<p class="fb-empty">' . esc_html__( 'Activate the Fettlebox Core plugin to take bookings.', 'fettlebox' ) . '</p>';
			}
			?>
		</div>
		<aside>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large' ); ?>
			<?php endif; ?>
			<div class="card">
				<h3><?php esc_html_e( 'What happens next', 'fettlebox' ); ?></h3>
				<ol style="margin:0;padding-left:1.2em;display:grid;gap:8px">
					<li><?php esc_html_e( 'You get an email with your request straight away.', 'fettlebox' ); ?></li>
					<li><?php esc_html_e( 'A technician confirms within one working day and sends the video link.', 'fettlebox' ); ?></li>
					<li><?php esc_html_e( 'On the call, show the label and the fault. We confirm the part or fix it together.', 'fettlebox' ); ?></li>
				</ol>
			</div>
			<div class="card card--ink">
				<h3><?php esc_html_e( 'Prefer to talk now?', 'fettlebox' ); ?></h3>
				<p style="margin:0 0 6px"><?php echo esc_html( fettlebox_opt( 'phone' ) ); ?></p>
				<p class="mb-0" style="color:#c9d1d8"><?php echo esc_html( fettlebox_opt( 'hours' ) ); ?></p>
			</div>
		</aside>
	</div>

	<section class="section section--blue">
		<div class="wrap wrap--narrow">
			<h2><?php esc_html_e( 'Questions about repair calls', 'fettlebox' ); ?></h2>
			<div class="faq">
				<?php foreach ( $fb_faqs as $fb_f ) : ?>
					<details><summary><?php echo esc_html( $fb_f[0] ); ?></summary><div><?php echo esc_html( $fb_f[1] ); ?></div></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
