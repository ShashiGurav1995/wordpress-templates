<?php
/**
 * Part card in product loops.
 *
 * Overrides woocommerce/templates/content-product.php (WooCommerce 9.4).
 *
 * @package Fettlebox
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$fb_id    = $product->get_id();
$fb_specs = fettlebox_has_core() ? fettlebox_core_specs( $fb_id ) : array();
$fb_brand = taxonomy_exists( 'fb_brand' ) ? get_the_terms( $fb_id, 'fb_brand' ) : false;
$fb_type  = taxonomy_exists( 'fb_part_type' ) ? get_the_terms( $fb_id, 'fb_part_type' ) : false;
$fb_fixed = function_exists( 'fettlebox_core_fixed_rate' ) ? fettlebox_core_fixed_rate( $fb_id ) : null;
$fb_stock = $product->get_manage_stock() ? (int) $product->get_stock_quantity() : null;

$fb_kicker = array();
if ( $fb_brand && ! is_wp_error( $fb_brand ) ) {
	$fb_kicker[] = $fb_brand[0]->name;
}
if ( $fb_type && ! is_wp_error( $fb_type ) ) {
	$fb_kicker[] = $fb_type[0]->name;
}
?>
<li <?php wc_product_class( '', $product ); ?>>
	<article class="pcard">
		<a class="pcard__media" href="<?php echo esc_url( $product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="pcard__flags">
				<?php if ( $product->is_on_sale() ) : ?>
					<span class="pcard__flag pcard__flag--sale"><?php esc_html_e( 'Sale', 'fettlebox' ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $fb_specs['kind'] ) && 'oem' === $fb_specs['kind'] ) : ?>
					<span class="pcard__flag"><?php esc_html_e( 'Genuine OEM', 'fettlebox' ); ?></span>
				<?php endif; ?>
				<?php if ( null !== $fb_stock && $product->is_in_stock() && $fb_stock > 0 && $fb_stock <= 10 ) : ?>
					<?php /* translators: %d: stock */ ?>
					<span class="pcard__flag pcard__flag--low"><?php echo esc_html( sprintf( __( 'Only %d left', 'fettlebox' ), $fb_stock ) ); ?></span>
				<?php endif; ?>
			</span>
		</a>

		<div class="pcard__body">
			<?php if ( $fb_kicker ) : ?>
				<span class="pcard__kicker"><?php echo esc_html( implode( ', ', $fb_kicker ) ); ?></span>
			<?php endif; ?>
			<h2 class="pcard__title woocommerce-loop-product__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h2>
			<?php if ( ! empty( $fb_specs['oem'] ) ) : ?>
				<span class="pcard__part"><?php echo esc_html( $fb_specs['oem'] ); ?></span>
			<?php endif; ?>
			<?php echo fettlebox_fit_badge( $fb_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( ! empty( $fb_specs['difficulty'] ) || ! empty( $fb_specs['minutes'] ) ) : ?>
				<div class="pcard__meta">
					<?php echo fettlebox_difficulty( $fb_specs['difficulty'], $fb_specs['difficulty_lbl'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $fb_specs['minutes'] ) : ?>
						<span><?php fettlebox_the_icon( 'clock' ); ?> <?php echo esc_html( fettlebox_minutes( $fb_specs['minutes'] ) ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $product->get_review_count() ) : ?>
				<div class="pcard__rating">
					<?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span>(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
					<?php if ( $fb_fixed ) : ?>
						<?php /* translators: %d: percent */ ?>
						<span class="pcard__fixed"><?php echo esc_html( sprintf( __( '%d%% fixed it', 'fettlebox' ), $fb_fixed['pct'] ) ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="pcard__foot">
			<span class="pcard__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
		<?php if ( fettlebox_page_url( 'compare' ) ) : ?>
			<label class="pcard__compare"><input type="checkbox" class="js-compare" value="<?php echo esc_attr( $fb_id ); ?>"> <?php esc_html_e( 'Compare', 'fettlebox' ); ?></label>
		<?php endif; ?>
	</article>
</li>
