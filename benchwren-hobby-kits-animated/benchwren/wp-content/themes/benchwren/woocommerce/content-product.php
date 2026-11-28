<?php
/**
 * Product card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Benchwren
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$benchwren_meta  = benchwren_kit_meta( $product->get_id() );
$benchwren_terms = get_the_terms( $product->get_id(), 'product_cat' );
$benchwren_cat   = ( $benchwren_terms && ! is_wp_error( $benchwren_terms ) ) ? $benchwren_terms[0]->name : '';
$benchwren_link  = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
?>
<li <?php wc_product_class( 'kit-card', $product ); ?>>
	<div class="kit-card__media" data-bw-size="<?php echo esc_attr( $benchwren_meta['size'] ); ?>" data-bw-pieces="<?php echo esc_attr( $benchwren_meta['pieces'] ); ?>">
		<a href="<?php echo esc_url( $benchwren_link ); ?>" class="kit-card__img" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<div class="kit-card__badges">
			<?php
			if ( $product->is_on_sale() ) {
				woocommerce_show_product_loop_sale_flash();
			}
			if ( ! $product->is_in_stock() ) {
				echo '<span class="badge badge--muted">' . esc_html__( 'Sold out', 'benchwren' ) . '</span>';
			}
			echo benchwren_skill_badge( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
		<label class="compare-toggle">
			<input type="checkbox" value="<?php echo esc_attr( $product->get_id() ); ?>" data-compare-id>
			<span><?php benchwren_the_icon( 'columns' ); ?><?php esc_html_e( 'Compare', 'benchwren' ); ?></span>
		</label>
	</div>
	<div class="kit-card__body">
		<p class="kit-card__eyebrow"><?php echo esc_html( $benchwren_meta['designer'] ? $benchwren_meta['designer'] : $benchwren_cat ); ?></p>
		<h2 class="woocommerce-loop-product__title kit-card__title"><a href="<?php echo esc_url( $benchwren_link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<?php echo benchwren_stars( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
		<?php echo benchwren_card_meta( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="kit-card__foot">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</li>
