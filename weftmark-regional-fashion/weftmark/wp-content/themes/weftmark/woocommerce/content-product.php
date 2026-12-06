<?php
/**
 * Product card in the catalogue loop.
 *
 * Overrides woocommerce/templates/content-product.php.
 *
 * @package Weftmark
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
$weftmark_badge  = $product->get_meta( '_wm_badge' );
$weftmark_hand   = 'yes' === $product->get_meta( '_wm_handmade' );
$weftmark_tryon  = function_exists( 'weftmark_core_is_tryon' ) && weftmark_core_is_tryon( $product );
$weftmark_region = function_exists( 'weftmark_core_term_list' ) ? weftmark_core_term_list( $product->get_id(), 'wm_region' ) : '';
$weftmark_maker  = function_exists( 'weftmark_core_term_list' ) ? weftmark_core_term_list( $product->get_id(), 'wm_maker' ) : '';
$weftmark_sizes  = function_exists( 'weftmark_core_size_range' ) ? weftmark_core_size_range( $product ) : '';
$weftmark_share  = (int) $product->get_meta( '_wm_share' );
?>
<li <?php wc_product_class( 'wm-card', $product ); ?>>
	<a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="wm-card__media" tabindex="-1" aria-hidden="true">
		<?php echo weftmark_product_media( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>
	<div class="wm-card__flags">
		<?php if ( $product->is_on_sale() ) : ?>
			<span class="wm-flag wm-flag--sale"><?php esc_html_e( 'Sale', 'weftmark' ); ?></span>
		<?php endif; ?>
		<?php if ( $weftmark_badge ) : ?>
			<span class="wm-flag"><?php echo esc_html( $weftmark_badge ); ?></span>
		<?php endif; ?>
		<?php if ( ! $product->is_in_stock() ) : ?>
			<span class="wm-flag wm-flag--muted"><?php esc_html_e( 'Sold out', 'weftmark' ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( $weftmark_tryon ) : ?>
		<span class="wm-card__tryon" title="<?php esc_attr_e( 'Available for free Home Try-On', 'weftmark' ); ?>">
			<?php echo weftmark_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Available for free Home Try-On', 'weftmark' ); ?></span>
		</span>
	<?php endif; ?>

	<div class="wm-card__body">
		<?php if ( $weftmark_region ) : ?>
			<p class="wm-card__region"><?php echo weftmark_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $weftmark_region ); ?></p>
		<?php endif; ?>
		<h2 class="woocommerce-loop-product__title wm-card__title">
			<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		</h2>
		<?php if ( $weftmark_maker ) : ?>
			<p class="wm-card__maker"><?php echo esc_html( $weftmark_maker ); ?></p>
		<?php endif; ?>

		<?php if ( $product->get_review_count() && wc_review_ratings_enabled() ) : ?>
			<p class="wm-card__rating">
				<?php echo function_exists( 'weftmark_core_stars' ) ? weftmark_core_stars( $product->get_average_rating() ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			</p>
		<?php endif; ?>

		<div class="wm-card__price">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $weftmark_sizes ) : ?>
				<span class="wm-card__sizes"><?php echo esc_html( $weftmark_sizes ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( $weftmark_share || $weftmark_hand ) : ?>
			<p class="wm-card__share">
				<?php echo weftmark_icon( 'hand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php
				if ( $weftmark_share ) {
					/* translators: %d: percent of price paid to makers */
					echo esc_html( sprintf( __( '%d%% to the makers', 'weftmark' ), $weftmark_share ) );
				} else {
					esc_html_e( 'Handmade', 'weftmark' );
				}
				?>
			</p>
		<?php endif; ?>

		<div class="wm-card__actions">
			<?php woocommerce_template_loop_add_to_cart( array( 'class' => implode( ' ', array_filter( array( 'button', 'wm-btn', 'wm-btn--small', 'product_type_' . $product->get_type(), $product->is_purchasable() && $product->is_in_stock() ? 'add_to_cart_button' : '', $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ? 'ajax_add_to_cart' : '' ) ) ) ) ); ?>
			<?php echo weftmark_tryon_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo weftmark_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</li>
