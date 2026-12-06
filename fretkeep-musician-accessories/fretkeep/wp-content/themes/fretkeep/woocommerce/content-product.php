<?php
/**
 * Product card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Fretkeep
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$fretkeep_meta  = fretkeep_item_meta( $product->get_id() );
$fretkeep_terms = get_the_terms( $product->get_id(), 'product_cat' );
$fretkeep_cat   = ( $fretkeep_terms && ! is_wp_error( $fretkeep_terms ) ) ? $fretkeep_terms[0]->name : '';
$fretkeep_link  = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
?>
<li <?php wc_product_class( 'item-card', $product ); ?>>
	<div class="item-card__media">
		<a href="<?php echo esc_url( $fretkeep_link ); ?>" class="item-card__img" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<div class="item-card__badges">
			<?php
			if ( $product->is_on_sale() ) {
				woocommerce_show_product_loop_sale_flash();
			}
			if ( ! $product->is_in_stock() ) {
				echo '<span class="badge badge--muted">' . esc_html__( 'Sold out', 'fretkeep' ) . '</span>';
			}
			echo fretkeep_card_badges( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
		<label class="compare-toggle">
			<input type="checkbox" value="<?php echo esc_attr( $product->get_id() ); ?>" data-compare-id>
			<span><?php fretkeep_the_icon( 'columns' ); ?><?php esc_html_e( 'Compare', 'fretkeep' ); ?></span>
		</label>
	</div>
	<div class="item-card__body">
		<p class="item-card__eyebrow"><?php echo esc_html( $fretkeep_meta['instrument'] ? $fretkeep_meta['instrument'] : $fretkeep_cat ); ?></p>
		<h2 class="woocommerce-loop-product__title item-card__title"><a href="<?php echo esc_url( $fretkeep_link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<?php echo fretkeep_stars( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
		<?php echo fretkeep_card_meta( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="item-card__foot">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</li>
