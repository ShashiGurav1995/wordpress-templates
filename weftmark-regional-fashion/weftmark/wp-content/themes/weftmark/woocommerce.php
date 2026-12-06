<?php
/**
 * WooCommerce wrapper: catalogue (with filter sidebar) and single product.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="main" class="wm-main wm-shop">
	<div class="wm-wrap">
		<?php woocommerce_breadcrumb(); ?>

		<?php if ( is_singular( 'product' ) ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				wc_get_template_part( 'content', 'single-product' );
			endwhile;
			?>
		<?php else : ?>
			<header class="wm-archive-head">
				<div>
					<?php if ( is_search() ) : ?>
						<p class="wm-eyebrow"><?php esc_html_e( 'Search results', 'weftmark' ); ?></p>
					<?php elseif ( is_tax( 'wm_region' ) ) : ?>
						<p class="wm-eyebrow"><?php esc_html_e( 'Region', 'weftmark' ); ?></p>
					<?php elseif ( is_tax( 'wm_maker' ) ) : ?>
						<p class="wm-eyebrow"><?php esc_html_e( 'Made by', 'weftmark' ); ?></p>
					<?php elseif ( is_tax( 'wm_craft' ) ) : ?>
						<p class="wm-eyebrow"><?php esc_html_e( 'Craft', 'weftmark' ); ?></p>
					<?php elseif ( is_tax( 'wm_palette' ) ) : ?>
						<p class="wm-eyebrow"><?php esc_html_e( 'Colour', 'weftmark' ); ?></p>
					<?php else : ?>
						<p class="wm-eyebrow"><?php esc_html_e( 'The curated edit', 'weftmark' ); ?></p>
					<?php endif; ?>
					<h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
				</div>
				<?php do_action( 'woocommerce_archive_description' ); ?>
			</header>

			<div class="wm-shop-layout">
				<?php get_template_part( 'template-parts/shop-filters' ); ?>

				<div class="wm-shop-main">
					<div class="wm-toolbar">
						<button type="button" class="wm-btn wm-btn--ghost wm-btn--small wm-filter-open" aria-controls="wm-filters" aria-expanded="false">
							<?php echo weftmark_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Filters', 'weftmark' ); ?>
						</button>
						<?php
						if ( woocommerce_product_loop() ) {
							do_action( 'woocommerce_before_shop_loop' ); // Notices, result count, ordering.
						}
						?>
					</div>
					<?php weftmark_active_filter_chips(); ?>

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
						<div class="wm-empty">
							<?php do_action( 'woocommerce_no_products_found' ); ?>
							<p><?php esc_html_e( 'Try removing a filter — or tell us what you’re looking for on a free video styling call and we’ll ask our makers.', 'weftmark' ); ?></p>
							<a class="wm-btn wm-btn--ghost" href="<?php echo esc_url( weftmark_booking_url( 'video-styling' ) ); ?>"><?php esc_html_e( 'Book a free styling call', 'weftmark' ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
