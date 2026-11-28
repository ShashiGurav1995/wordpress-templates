<?php
/**
 * Product card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Coverlore
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$coverlore_meta  = coverlore_item_meta( $product->get_id() );
$coverlore_terms = get_the_terms( $product->get_id(), 'product_cat' );
$coverlore_cat   = ( $coverlore_terms && ! is_wp_error( $coverlore_terms ) ) ? $coverlore_terms[0]->name : '';
$coverlore_link  = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
?>
<li <?php wc_product_class( 'item-card', $product ); ?>>
	<div class="item-card__media">
		<a href="<?php echo esc_url( $coverlore_link ); ?>" class="item-card__img" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<div class="item-card__badges">
			<?php
			if ( $product->is_on_sale() ) {
				woocommerce_show_product_loop_sale_flash();
			}
			if ( ! $product->is_in_stock() ) {
				echo '<span class="badge badge--muted">' . esc_html__( 'Sold out', 'coverlore' ) . '</span>';
			}
			echo coverlore_card_badges( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
		<label class="compare-toggle">
			<input type="checkbox" value="<?php echo esc_attr( $product->get_id() ); ?>" data-compare-id>
			<span><?php coverlore_the_icon( 'columns' ); ?><?php esc_html_e( 'Compare', 'coverlore' ); ?></span>
		</label>
	</div>
	<div class="item-card__body">
		<p class="item-card__eyebrow"><?php echo esc_html( $coverlore_meta['style_label'] ? $coverlore_cat . ' · ' . $coverlore_meta['style_label'] : $coverlore_cat ); ?></p>
		<h2 class="woocommerce-loop-product__title item-card__title"><a href="<?php echo esc_url( $coverlore_link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<?php echo coverlore_stars( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
		<?php echo coverlore_card_meta( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="item-card__foot">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</li>
