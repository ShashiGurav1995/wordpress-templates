<?php
/**
 * Bundle card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Quillbyte
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$quillbyte_meta  = quillbyte_item_meta( $product->get_id() );
$quillbyte_link  = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
$quillbyte_ready = quillbyte_ready_text( $quillbyte_meta );
?>
<li <?php wc_product_class( 'item-card', $product ); ?>>
	<div class="item-card__media">
		<a href="<?php echo esc_url( $quillbyte_link ); ?>" class="item-card__img" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<div class="item-card__badges">
			<?php
			if ( $product->is_on_sale() ) {
				woocommerce_show_product_loop_sale_flash();
			}
			if ( ! $product->is_in_stock() ) {
				echo '<span class="badge badge--muted">' . esc_html__( 'Paused', 'quillbyte' ) . '</span>';
			}
			echo quillbyte_card_badges( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
		<label class="compare-toggle">
			<input type="checkbox" value="<?php echo esc_attr( $product->get_id() ); ?>" data-compare-id data-compare-name="<?php echo esc_attr( $product->get_name() ); ?>">
			<span><?php quillbyte_the_icon( 'columns' ); ?><?php esc_html_e( 'Compare', 'quillbyte' ); ?></span>
		</label>
	</div>
	<div class="item-card__body">
		<h2 class="woocommerce-loop-product__title item-card__title"><a href="<?php echo esc_url( $quillbyte_link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<?php echo quillbyte_stars( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
		<?php echo quillbyte_halves( $quillbyte_meta, 'halves--card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $quillbyte_ready ) : ?>
			<p class="item-card__ready"><?php quillbyte_the_icon( 'clock' ); ?><?php echo esc_html( $quillbyte_ready ); ?></p>
		<?php endif; ?>
		<div class="item-card__foot">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</li>
