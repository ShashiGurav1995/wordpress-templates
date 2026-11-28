<?php
/**
 * WooCommerce wrapper: catalogue (with filter sidebar) and single product.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="cw-main cw-shop">
	<div class="cw-wrap">
		<?php woocommerce_breadcrumb(); ?>

		<?php if ( is_singular( 'product' ) ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				wc_get_template_part( 'content', 'single-product' );
			endwhile;
			?>
		<?php else : ?>
			<header class="cw-archive-head">
				<div>
					<?php if ( is_search() ) : ?>
						<p class="cw-eyebrow"><?php esc_html_e( 'Search results', 'crumbwright' ); ?></p>
					<?php elseif ( is_tax( 'cw_bake' ) ) : ?>
						<p class="cw-eyebrow"><?php esc_html_e( 'Ingredients for', 'crumbwright' ); ?></p>
					<?php elseif ( is_tax( 'cw_diet' ) ) : ?>
						<p class="cw-eyebrow"><?php esc_html_e( 'Dietary', 'crumbwright' ); ?></p>
					<?php else : ?>
						<p class="cw-eyebrow"><?php esc_html_e( 'The pantry', 'crumbwright' ); ?></p>
					<?php endif; ?>
					<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
				</div>
				<?php do_action( 'woocommerce_archive_description' ); ?>
			</header>

			<div class="cw-shop-layout">
				<?php get_template_part( 'template-parts/shop-filters' ); ?>

				<div class="cw-shop-main">
					<div class="cw-toolbar">
						<button type="button" class="cw-btn cw-btn--ghost cw-btn--small cw-filter-open" aria-controls="cw-filters" aria-expanded="false">
							<?php echo crumbwright_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Filters', 'crumbwright' ); ?>
						</button>
						<?php
						if ( woocommerce_product_loop() ) {
							do_action( 'woocommerce_before_shop_loop' ); // Notices, result count, ordering.
						}
						?>
					</div>
					<?php crumbwright_active_filter_chips(); ?>

					<?php if ( woocommerce_product_loop() ) : ?>
						<?php
						woocommerce_product_loop_start();
						if ( wc_get_loop_prop( 'total' ) ) {
							while ( have_posts() ) {
								the_post();
								do_action( 'woocommerce_shop_loop' );
								wc_get_template_part( 'content', 'product' );
							}
						}
						woocommerce_product_loop_end();
						do_action( 'woocommerce_after_shop_loop' );
						?>
					<?php else : ?>
						<div class="cw-empty">
							<?php do_action( 'woocommerce_no_products_found' ); ?>
							<p><?php esc_html_e( 'Try removing a filter, or ask us — if a pastry kitchen uses it, we can probably source it.', 'crumbwright' ); ?></p>
							<a class="cw-btn cw-btn--ghost" href="<?php echo esc_url( crumbwright_page_url_by_template( 'page-templates/template-booking.php' ) ); ?>"><?php esc_html_e( 'Ask a pastry chef', 'crumbwright' ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
