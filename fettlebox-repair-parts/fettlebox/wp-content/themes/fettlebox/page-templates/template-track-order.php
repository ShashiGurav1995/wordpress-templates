<?php
/**
 * Template Name: Track order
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
		<div class="wrap wrap--narrow">
			<?php fettlebox_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
			<p class="lede"><?php esc_html_e( 'Enter the order number from your confirmation email and the email you ordered with.', 'fettlebox' ); ?></p>
		</div>
	</header>
	<div class="wrap wrap--narrow stack" style="padding-bottom:72px">
		<?php if ( get_the_content() ) : ?>
			<div class="entry-content"><?php the_content(); ?></div>
		<?php endif; ?>
		<?php echo shortcode_exists( 'fettlebox_track_order' ) ? do_shortcode( '[fettlebox_track_order]' ) : ''; ?>
		<?php if ( is_user_logged_in() && function_exists( 'wc_get_account_endpoint_url' ) ) : ?>
			<p><a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'See all your orders in your account', 'fettlebox' ); ?></a></p>
		<?php endif; ?>
		<div class="card">
			<h3><?php esc_html_e( 'Part arrived and it does not fit?', 'fettlebox' ); ?></h3>
			<p class="mb-0"><?php esc_html_e( 'Do not force it. Reply to your shipping email with a photo of the rating label and we will sort out the right part under the fit guarantee.', 'fettlebox' ); ?></p>
		</div>
	</div>
	<?php
endwhile;
get_footer();
