<?php
/**
 * Product card within loops.
 *
 * Override of woocommerce/templates/content-product.php.
 *
 * @package Plumbline
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( '', $product ); ?>>
	<?php plumbline_product_card( $product ); ?>
</li>
