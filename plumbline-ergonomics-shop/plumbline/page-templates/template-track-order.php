<?php
/**
 * Template Name: Track order
 * Template Post Type: page
 *
 * @package Plumbline
 */

get_header();

while ( have_posts() ) :
	the_post();
	plumbline_page_hero(
		__( 'Order status', 'plumbline' ),
		get_the_title(),
		__( 'Enter your order number and the email you used at checkout. Signed-in customers can also see every order in their account.', 'plumbline' )
	);
	?>
	<div class="container template-grid">
		<div class="panel">
			<?php plumbline_core_shortcode( '[plumbline_track_order]' ); ?>
		</div>
		<div>
			<span class="eyebrow"><?php esc_html_e( 'What the stages mean', 'plumbline' ); ?></span>
			<h2><?php esc_html_e( 'From click to comfortable.', 'plumbline' ); ?></h2>
			<ol class="steps-list">
				<li><span><strong><?php esc_html_e( 'Order received', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Payment confirmed. You get an email straight away.', 'plumbline' ); ?></span></span></li>
				<li><span><strong><?php esc_html_e( 'Being prepared', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Packed and quality-checked, usually within 1–2 working days.', 'plumbline' ); ?></span></span></li>
				<li><span><strong><?php esc_html_e( 'Shipped', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Carrier and tracking number appear here and in your email.', 'plumbline' ); ?></span></span></li>
				<li><span><strong><?php esc_html_e( 'Delivered & set up', 'plumbline' ); ?></strong><span class="muted"><?php esc_html_e( 'Your home trial starts. Book a free setup call any time.', 'plumbline' ); ?></span></span></li>
			</ol>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<p><a class="button button--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Sign in to see all orders', 'plumbline' ); ?></a></p>
			<?php endif; ?>
			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="entry-content"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
