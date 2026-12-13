<?php
/**
 * Seedlark product card for catalogue loops.
 *
 * Override of woocommerce/templates/content-product.php.
 *
 * @package Seedlark
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$seedlark_badge    = $product->get_meta( '_seedlark_badge' );
$seedlark_npk      = $product->get_meta( '_seedlark_npk' );
$seedlark_size     = $product->get_meta( '_seedlark_size' );
$seedlark_autoship = 'yes' === $product->get_meta( '_seedlark_autoship' );
$seedlark_meta     = array_filter( array( $seedlark_npk ? 'NPK ' . $seedlark_npk : '', $seedlark_size ) );
?>
<li <?php wc_product_class( 'sl-card', $product ); ?>>
	<div class="sl-card__media">
		<a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
			<?php
			if ( $product->get_image_id() ) {
				echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo seedlark_illustration( seedlark_product_kind( $product ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</a>
		<div class="sl-card__badges">
			<?php if ( $product->is_on_sale() ) : ?>
				<?php echo apply_filters( 'woocommerce_sale_flash', '<span class="onsale">' . esc_html__( 'Sale', 'seedlark' ) . '</span>', get_post( $product->get_id() ), $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
			<?php if ( $seedlark_badge ) : ?>
				<span class="sl-badge"><?php echo esc_html( $seedlark_badge ); ?></span>
			<?php endif; ?>
		</div>
		<?php echo seedlark_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>

	<div class="sl-card__body">
		<?php $seedlark_pills = seedlark_cert_pills( $product->get_id(), 2 ); ?>
		<?php if ( $seedlark_pills ) : ?>
			<div class="sl-card__certs"><?php echo $seedlark_pills; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>

		<h3 class="sl-card__title woocommerce-loop-product__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>

		<div class="sl-card__rating">
			<?php if ( $product->get_rating_count() ) : ?>
				<?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			<?php else : ?>
				<span><?php esc_html_e( 'New this season', 'seedlark' ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( $seedlark_meta ) : ?>
			<p class="sl-card__meta"><?php echo esc_html( implode( ' · ', $seedlark_meta ) ); ?></p>
		<?php endif; ?>

		<span class="price"><?php echo $product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>

		<?php if ( $seedlark_autoship ) : ?>
			<span class="sl-card__autoship"><?php esc_html_e( '↻ Autoship & save 10%', 'seedlark' ); ?></span>
		<?php endif; ?>

		<div class="sl-card__foot">
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
</li>
