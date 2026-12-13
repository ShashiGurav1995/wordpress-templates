<?php
/**
 * Template Name: Order status — Track your order
 * Template Post Type: page
 *
 * @package Seedlark
 */

get_header();
$seedlark_account = function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'orders' ) : wp_login_url();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sl-page-hero">
		<div class="sl-container">
			<span class="sl-eyebrow"><?php esc_html_e( 'Order status', 'seedlark' ); ?></span>
			<?php the_title( '<h1>', '</h1>' ); ?>
			<p class="sl-lead">
				<?php
				echo has_excerpt()
					? esc_html( get_the_excerpt() )
					: esc_html__( 'Enter your order number and billing email to see where your organic supplies are — from packing to your porch.', 'seedlark' );
				?>
			</p>
		</div>
	</section>

	<div class="sl-container sl-split">
		<div class="sl-order-tracking-card">
			<?php if ( get_the_content() ) : ?>
				<div class="entry-content" style="margin-bottom:20px"><?php the_content(); ?></div>
			<?php endif; ?>
			<?php
			if ( shortcode_exists( 'seedlark_order_status' ) ) {
				echo do_shortcode( '[seedlark_order_status]' );
			} elseif ( shortcode_exists( 'woocommerce_order_tracking' ) ) {
				echo do_shortcode( '[woocommerce_order_tracking]' );
			}
			?>
		</div>
		<aside class="sl-aside-card">
			<h2 style="font-size:1.3rem"><?php esc_html_e( 'Signed in?', 'seedlark' ); ?></h2>
			<p><?php esc_html_e( 'See every order, download invoices and manage Autoship from your account.', 'seedlark' ); ?></p>
			<p><a class="sl-btn sl-btn--small" href="<?php echo esc_url( $seedlark_account ); ?>"><?php esc_html_e( 'View my orders', 'seedlark' ); ?></a></p>
			<h3><?php esc_html_e( 'What each status means', 'seedlark' ); ?></h3>
			<ul class="sl-checklist">
				<li><strong><?php esc_html_e( 'Received', 'seedlark' ); ?></strong> — <?php esc_html_e( 'payment confirmed.', 'seedlark' ); ?></li>
				<li><strong><?php esc_html_e( 'Packing', 'seedlark' ); ?></strong> — <?php esc_html_e( 'being picked and packed (1–2 days).', 'seedlark' ); ?></li>
				<li><strong><?php esc_html_e( 'Shipped', 'seedlark' ); ?></strong> — <?php esc_html_e( 'with the carrier; tracking number emailed.', 'seedlark' ); ?></li>
				<li><strong><?php esc_html_e( 'Delivered', 'seedlark' ); ?></strong> — <?php esc_html_e( 'time to get growing.', 'seedlark' ); ?></li>
			</ul>
		</aside>
	</div>
	<?php
endwhile;
get_footer();
