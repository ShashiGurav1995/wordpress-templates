<?php
/**
 * Template Name: Order status
 *
 * Guest order lookup, proof approval and digital downloads (noindex).
 *
 * @package Quillbyte
 */

get_header();
?>
<div class="container page-wrap">
	<?php quillbyte_breadcrumbs(); ?>
	<header class="page-header">
		<h1><?php the_title(); ?></h1>
		<p class="lede"><?php esc_html_e( 'Enter your order number and the email you used at checkout to see where your bundle is, approve your proof and open the digital half.', 'quillbyte' ); ?></p>
	</header>

	<div class="status-panel">
		<?php quillbyte_render_feature( 'quillbyte_order_status' ); ?>
	</div>

	<?php if ( class_exists( 'WooCommerce' ) && ! is_user_logged_in() ) : ?>
		<p class="center-note"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Sign in to see all your orders', 'quillbyte' ); ?></a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
