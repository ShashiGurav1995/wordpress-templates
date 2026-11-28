<?php
/**
 * Product card used on the home page and landing pages.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hemkind_product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $hemkind_product instanceof WC_Product ) {
	return;
}
$hemkind_details = function_exists( 'hemkind_core_get_details' ) ? hemkind_core_get_details( $hemkind_product->get_id() ) : array();
$hemkind_badge   = ! empty( $hemkind_details['badge'] ) ? $hemkind_details['badge'] : ( $hemkind_product->is_on_sale() ? __( 'Sale', 'hemkind' ) : '' );
$hemkind_link    = $hemkind_product->get_permalink();
$hemkind_can_buy = $hemkind_product->is_purchasable() && $hemkind_product->is_in_stock();
$hemkind_classes = array( 'button', 'button--small', 'product_type_' . $hemkind_product->get_type() );
if ( $hemkind_can_buy ) {
	$hemkind_classes[] = 'add_to_cart_button';
	if ( $hemkind_product->supports( 'ajax_add_to_cart' ) ) {
		$hemkind_classes[] = 'ajax_add_to_cart';
	}
}
?>
<article class="hk-card">
	<a class="hk-card-media" href="<?php echo esc_url( $hemkind_link ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo $hemkind_product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $hemkind_badge ) : ?><span class="hk-badge"><?php echo esc_html( $hemkind_badge ); ?></span><?php endif; ?>
	</a>
	<div class="hk-card-body">
		<h3 class="hk-card-title"><a href="<?php echo esc_url( $hemkind_link ); ?>"><?php echo esc_html( $hemkind_product->get_name() ); ?></a></h3>
		<?php hemkind_feature_chips( $hemkind_product ); ?>
		<?php if ( $hemkind_product->get_review_count() ) : ?>
			<p class="hk-card-rating"><?php echo hemkind_stars( $hemkind_product->get_average_rating(), $hemkind_product->get_review_count() ); // phpcs:ignore ?></p>
		<?php endif; ?>
		<div class="hk-card-foot">
			<span class="price"><?php echo wp_kses_post( $hemkind_product->get_price_html() ); ?></span>
			<a href="<?php echo esc_url( $hemkind_product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $hemkind_product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $hemkind_product->get_sku() ); ?>" class="<?php echo esc_attr( implode( ' ', $hemkind_classes ) ); ?>" aria-label="<?php echo esc_attr( $hemkind_product->add_to_cart_description() ); ?>" rel="nofollow"><?php echo esc_html( $hemkind_product->add_to_cart_text() ); ?></a>
		</div>
		<?php hemkind_compare_button( $hemkind_product ); ?>
	</div>
</article>
