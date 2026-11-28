<?php
/**
 * WooCommerce wrapper: shop, categories, products.
 */
get_header();
?>
<div class="wrap woo">
	<?php
	woocommerce_breadcrumb();
	woocommerce_content();
	?>
</div>
<?php
get_footer();
