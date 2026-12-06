<?php
/**
 * Product card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Panforge
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
$panforge_badge   = $product->get_meta( '_pf_badge' );
$panforge_induct  = 'yes' === $product->get_meta( '_pf_induction' );
$panforge_sharpen = 'yes' === $product->get_meta( '_pf_sharpen' );
$panforge_spec    = $product->get_meta( '_pf_keyspec' );
$panforge_weight  = panforge_weight( $product );
$panforge_maker   = function_exists( 'panforge_core_term_list' ) ? panforge_core_term_list( $product->get_id(), 'pf_maker' ) : '';
?>
<li <?php wc_product_class( 'pf-card', $product ); ?>>
	<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="pf-card__media" tabindex="-1" aria-hidden="true">
		<?php echo panforge_product_media( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>
	<div class="pf-card__flags">
		<?php if ( $product->is_on_sale() ) : ?>
			<span class="pf-flag pf-flag--sale"><?php esc_html_e( 'Sale', 'panforge' ); ?></span>
		<?php endif; ?>
		<?php if ( $panforge_badge ) : ?>
			<span class="pf-flag"><?php echo esc_html( $panforge_badge ); ?></span>
		<?php endif; ?>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="pf-flag pf-flag--muted"><?php esc_html_e( 'Out of stock', 'panforge' ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( $panforge_induct ) : ?>
		<span class="pf-card__cool" title="<?php esc_attr_e( 'Induction-ready', 'panforge' ); ?>">
			<?php echo panforge_icon( 'induction' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Induction-ready', 'panforge' ); ?></span>
		</span>
	<?php endif; ?>

	<div class="pf-card__body">
		<?php $panforge_pills = panforge_diet_pills( $product->get_id(), 2 ); ?>
		<?php if ( $panforge_pills ) : ?>
			<div class="pf-pills"><?php echo $panforge_pills; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

		<?php if ( $panforge_maker ) : ?>
			<p class="pf-card__maker"><?php echo esc_html( $panforge_maker ); ?></p>
		<?php endif; ?>
		<h2 class="woocommerce-loop-product__title pf-card__title">
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		</h2>

		<?php if ( $panforge_spec ) : ?>
			<p class="pf-card__spec"><?php echo esc_html( $panforge_spec ); ?></p>
		<?php endif; ?>

		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<p class="pf-card__rating">
				<?php echo function_exists( 'panforge_core_stars' ) ? panforge_core_stars( $product->get_average_rating() ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			</p>
		<?php endif; ?>

		<div class="pf-card__price">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $panforge_weight ) : ?>
				<?php echo wp_kses_post( $panforge_weight ); ?>
			<?php endif; ?>
		</div>

		<?php if ( $panforge_sharpen ) : ?>
			<p class="pf-card__restock"><?php echo panforge_icon( 'repeat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Free sharpening for life', 'panforge' ); ?></p>
		<?php endif; ?>

		<div class="pf-card__actions">
			<?php woocommerce_template_loop_add_to_cart( array( 'class' => implode( ' ', array_filter( array( 'button', 'pf-btn', 'pf-btn--small', 'product_type_' . $product->get_type(), $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '', $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '' ) ) ) ) ); ?>
			<?php echo panforge_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</li>
