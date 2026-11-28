<?php
/**
 * Template Name: Track order
 *
 * Guest order lookup (noindex).
 *
 * @package Benchwren
 */

get_header();
?>
<div class="container page-wrap">
	<?php benchwren_breadcrumbs(); ?>
	<header class="page-header">
		<p class="eyebrow"><?php esc_html_e( 'Order status', 'benchwren' ); ?></p>
		<h1><?php the_title(); ?></h1>
		<p class="lede"><?php esc_html_e( 'Enter your order number and the email you used at checkout. Signed-in customers can also see every order in their account.', 'benchwren' ); ?></p>
	</header>

	<div class="track-panel">
		<?php benchwren_render_feature( 'benchwren_track_order' ); ?>
	</div>

	<?php if ( class_exists( 'WooCommerce' ) && ! is_user_logged_in() ) : ?>
		<p class="center-note"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Sign in to see all your orders', 'benchwren' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
