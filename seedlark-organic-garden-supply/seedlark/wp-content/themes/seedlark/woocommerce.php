<?php
/**
 * WooCommerce wrapper: shop/category archives get the filter sidebar; product pages get the full-width layout.
 *
 * @package Seedlark
 */

get_header();
$seedlark_is_archive = is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) );
?>
<div class="sl-container sl-shop<?php echo $seedlark_is_archive ? ' sl-shop--archive' : ''; ?>">
	<?php woocommerce_breadcrumb(); ?>
	<?php if ( $seedlark_is_archive ) : ?>
		<div class="sl-shop__layout">
			<?php get_template_part( 'template-parts/shop-filters' ); ?>
			<div class="sl-shop__main">
				<button type="button" class="sl-btn sl-btn--ghost sl-btn--small sl-filter-toggle" aria-controls="sl-filters" aria-expanded="false">
					<?php echo seedlark_icon( 'filter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'Filters', 'seedlark' ); ?>
				</button>
				<?php seedlark_active_filter_chips(); ?>
				<?php woocommerce_content(); ?>
			</div>
		</div>
	<?php else : ?>
		<?php woocommerce_content(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
