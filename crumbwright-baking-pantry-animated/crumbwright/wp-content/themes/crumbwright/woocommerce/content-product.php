<?php
/**
 * Product card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Crumbwright
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
$crumbwright_badge   = $product->get_meta( '_cw_badge' );
$crumbwright_heat    = 'yes' === $product->get_meta( '_cw_heat' );
$crumbwright_restock = 'yes' === $product->get_meta( '_cw_restock' );
$crumbwright_spec    = array_filter( array( $product->get_meta( '_cw_keyspec' ), $product->get_meta( '_cw_size' ) ) );
$crumbwright_unit    = crumbwright_unit_price( $product );
?>
<li <?php wc_product_class( 'cw-card', $product ); ?>>
	<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="cw-card__media" tabindex="-1" aria-hidden="true">
		<?php echo crumbwright_product_media( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>
	<div class="cw-card__flags">
		<?php if ( $product->is_on_sale() ) : ?>
			<span class="cw-flag cw-flag--sale"><?php esc_html_e( 'Sale', 'crumbwright' ); ?></span>
		<?php endif; ?>
		<?php if ( $crumbwright_badge ) : ?>
			<span class="cw-flag"><?php echo esc_html( $crumbwright_badge ); ?></span>
		<?php endif; ?>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="cw-flag cw-flag--muted"><?php esc_html_e( 'Out of stock', 'crumbwright' ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( $crumbwright_heat ) : ?>
		<span class="cw-card__cool" title="<?php esc_attr_e( 'Heat-sensitive: ships with a cold pack in summer', 'crumbwright' ); ?>">
			<?php echo crumbwright_icon( 'snow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Heat-sensitive: ships with a cold pack in summer', 'crumbwright' ); ?></span>
		</span>
	<?php endif; ?>

	<div class="cw-card__body">
		<?php $crumbwright_pills = crumbwright_diet_pills( $product->get_id(), 2 ); ?>
		<?php if ( $crumbwright_pills ) : ?>
			<div class="cw-pills"><?php echo $crumbwright_pills; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

		<h2 class="woocommerce-loop-product__title cw-card__title">
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		</h2>

		<?php if ( $crumbwright_spec ) : ?>
			<p class="cw-card__spec"><?php echo esc_html( implode( ' · ', $crumbwright_spec ) ); ?></p>
		<?php endif; ?>

		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<p class="cw-card__rating">
				<?php echo function_exists( 'crumbwright_core_stars' ) ? crumbwright_core_stars( $product->get_average_rating() ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			</p>
		<?php endif; ?>

		<div class="cw-card__price">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $crumbwright_unit ) : ?>
				<?php echo wp_kses_post( $crumbwright_unit ); ?>
			<?php endif; ?>
		</div>

		<?php if ( $crumbwright_restock ) : ?>
			<p class="cw-card__restock"><?php echo crumbwright_icon( 'repeat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Restock & save 10%', 'crumbwright' ); ?></p>
		<?php endif; ?>

		<div class="cw-card__actions">
			<?php woocommerce_template_loop_add_to_cart( array( 'class' => implode( ' ', array_filter( array( 'button', 'cw-btn', 'cw-btn--small', 'product_type_' . $product->get_type(), $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '', $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '' ) ) ) ) ); ?>
			<?php echo crumbwright_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</li>
