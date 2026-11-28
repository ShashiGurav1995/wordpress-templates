<?php get_header(); ?>
<section class="woo-page">
	<div class="wrap">
		<?php if ( ( is_shop() || is_product_category() || is_product_tag() ) && is_active_sidebar( 'shop-filters' ) ) : ?>
			<div class="shop-layout">
				<aside class="shop-filters" aria-label="<?php esc_attr_e( 'Filter products', 'morrow-bath' ); ?>">
					<?php dynamic_sidebar( 'shop-filters' ); ?>
				</aside>
				<div class="shop-results">
					<?php woocommerce_content(); ?>
				</div>
			</div>
		<?php else : ?>
			<?php woocommerce_content(); ?>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
