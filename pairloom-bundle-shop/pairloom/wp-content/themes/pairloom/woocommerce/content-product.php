<?php
/**
 * Product card in loops.
 *
 * @package Pairloom
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$pl_gallery = $product->get_gallery_image_ids();
$pl_alt_img = $pl_gallery ? $pl_gallery[0] : 0;
$pl_bundle  = function_exists( 'pairloom_bundle' ) ? pairloom_bundle( $product ) : null;
$pl_img_url = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_gallery_thumbnail' );
?>
<li <?php wc_product_class( 'pl-card pl-reveal', $product ); ?>>
	<div class="pl-card__media<?php echo $pl_alt_img ? ' has-alt' : ''; ?>">
		<a href="<?php the_permalink(); ?>" class="pl-card__imglink" tabindex="-1" aria-hidden="true">
			<?php
			echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'pl-card__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $pl_alt_img ) {
				echo wp_get_attachment_image( $pl_alt_img, 'woocommerce_thumbnail', false, array( 'class' => 'pl-card__img pl-card__img--alt', 'alt' => '', 'loading' => 'lazy' ) );
			}
			?>
		</a>
		<?php woocommerce_show_product_loop_sale_flash(); ?>
		<?php if ( $pl_bundle && (int) $pl_bundle['lead_days'] <= 3 ) : ?>
			<span class="pl-card__badge"><?php pairloom_the_icon( 'truck', 12 ); ?><?php esc_html_e( 'Ships fast', 'pairloom' ); ?></span>
		<?php endif; ?>
		<label class="pl-compare-toggle">
			<input type="checkbox" data-id="<?php echo esc_attr( $product->get_id() ); ?>" data-name="<?php echo esc_attr( $product->get_name() ); ?>" data-img="<?php echo esc_url( (string) $pl_img_url ); ?>">
			<span><?php esc_html_e( 'Compare', 'pairloom' ); ?></span>
		</label>
	</div>
	<div class="pl-card__body">
		<div class="pl-card__chips"><?php echo pairloom_format_chips( $product->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<h3 class="pl-card__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<?php if ( $pl_bundle && $pl_bundle['physical'] ) : ?>
			<p class="pl-card__pair">
				<span><?php pairloom_the_icon( 'box', 13 ); ?><?php echo esc_html( $pl_bundle['physical'][0] ); ?></span>
				<?php if ( $pl_bundle['digital'] ) : ?>
					<span class="is-digital"><?php pairloom_the_icon( 'spark', 13 ); ?><?php echo esc_html( $pl_bundle['digital'][0] ); ?></span>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<div class="pl-card__meta">
			<span class="pl-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $product->get_review_count() ) : ?>
				<span class="pl-card__rating" title="<?php echo esc_attr( sprintf( /* translators: %s: rating */ __( 'Rated %s out of 5', 'pairloom' ), $product->get_average_rating() ) ); ?>">
					<?php echo pairloom_stars( (float) $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span>(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
				</span>
			<?php endif; ?>
		</div>
		<div class="pl-card__cta"><?php woocommerce_template_loop_add_to_cart(); ?></div>
	</div>
</li>
