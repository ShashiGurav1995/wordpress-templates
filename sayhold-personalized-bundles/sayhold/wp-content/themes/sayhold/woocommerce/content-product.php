<?php
/**
 * Product card in loops.
 *
 * @package Sayhold
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$sh_b       = function_exists( 'sayhold_bundle' ) ? sayhold_bundle( $product ) : null;
$sh_gallery = $product->get_gallery_image_ids();
$sh_alt     = $sh_gallery ? (int) $sh_gallery[0] : 0;
?>
<li <?php wc_product_class( 'sh-card sh-reveal', $product ); ?>>
	<div class="sh-card__media<?php echo $sh_alt ? ' has-alt' : ''; ?>">
		<a href="<?php the_permalink(); ?>" class="sh-card__imglink" tabindex="-1" aria-hidden="true">
			<?php
			echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'sh-card__img', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $sh_alt ) {
				echo wp_get_attachment_image( $sh_alt, 'woocommerce_thumbnail', false, array( 'class' => 'sh-card__img sh-card__img--alt', 'alt' => '', 'loading' => 'lazy' ) );
			}
			?>
		</a>
		<div class="sh-card__flags">
			<?php woocommerce_show_product_loop_sale_flash(); ?>
			<?php if ( $sh_b && $sh_b['lead_days'] <= 3 ) : ?>
				<span class="sh-flag sh-flag--fast"><?php sayhold_the_icon( 'bolt', 12 ); ?><?php esc_html_e( 'Made in 3 days', 'sayhold' ); ?></span>
			<?php endif; ?>
		</div>
		<?php
		if ( function_exists( 'sayhold_compare_button' ) ) {
			echo sayhold_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		?>
	</div>
	<div class="sh-card__body">
		<?php if ( $sh_b && $sh_b['studio'] ) : ?>
			<p class="sh-card__studio"><?php echo esc_html( $sh_b['studio'] ); ?></p>
		<?php endif; ?>
		<h3 class="sh-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $product->get_review_count() && function_exists( 'sayhold_stars_html' ) ) : ?>
			<p class="sh-card__rating"><?php echo sayhold_stars_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span>(<?php echo (int) $product->get_review_count(); ?>)</span></p>
		<?php endif; ?>
		<div class="sh-card__foot">
			<span class="sh-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php if ( $sh_b && $sh_b['formats'] ) : ?>
				<span class="sh-card__formats">
					<?php foreach ( $sh_b['formats'] as $sh_slug => $sh_label ) : ?>
						<span title="<?php echo esc_attr( $sh_label ); ?>"><?php sayhold_the_icon( $sh_slug, 16 ); ?><span class="screen-reader-text"><?php echo esc_html( $sh_label ); ?></span></span>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>
		</div>
	</div>
</li>
