<?php
/**
 * Default page template (also used by WooCommerce cart, checkout and account pages).
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hemkind_is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( $hemkind_is_wc_page ? 'hk-wc-page' : 'hk-page' ); ?>>
		<header class="page-head<?php echo $hemkind_is_wc_page ? ' page-head--compact' : ''; ?>">
			<div class="wrap">
				<?php hemkind_breadcrumbs(); ?>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<?php if ( $hemkind_is_wc_page && is_checkout() && ! is_order_received_page() ) : ?>
					<ol class="checkout-steps" aria-label="<?php esc_attr_e( 'Checkout progress', 'hemkind' ); ?>">
						<li class="done"><a href="<?php echo esc_url( hemkind_wc_url( 'cart' ) ); ?>"><?php esc_html_e( 'Cart', 'hemkind' ); ?></a></li>
						<li class="current" aria-current="step"><?php esc_html_e( 'Details & payment', 'hemkind' ); ?></li>
						<li><?php esc_html_e( 'Confirmation', 'hemkind' ); ?></li>
					</ol>
				<?php endif; ?>
			</div>
		</header>
		<div class="wrap <?php echo $hemkind_is_wc_page ? 'woo-page' : 'entry-content'; ?>">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
