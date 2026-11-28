<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * The parent registers its stylesheet as 'luma-lore' with get_stylesheet_uri(), which under a
 * child theme points at the child's style.css. Re-point that handle at the parent stylesheet so
 * the parent CSS loads once and the motion CSS loads once, after it.
 */
function luma_lore_motion_assets() {
	$parent = wp_get_theme( get_template() );
	wp_deregister_style( 'luma-lore' );
	wp_enqueue_style( 'luma-lore', get_template_directory_uri() . '/style.css', array( 'luma-lore-fonts' ), $parent->get( 'Version' ) );
	wp_enqueue_style( 'luma-lore-motion', get_stylesheet_uri(), array( 'luma-lore' ), '1.1.0' );
	wp_enqueue_script( 'luma-lore-motion', get_stylesheet_directory_uri() . '/assets/js/motion.js', array(), '1.1.0', true );
}
add_action( 'wp_enqueue_scripts', 'luma_lore_motion_assets', 20 );

/** Product search on the shop / category pages (the header search icon links to the shop). */
function luma_lore_motion_shop_search() {
	if ( is_shop() || is_product_taxonomy() || is_search() ) {
		echo '<div class="luma-shop-search">';
		get_product_search_form();
		echo '</div>';
	}
}
add_action( 'woocommerce_before_shop_loop', 'luma_lore_motion_shop_search', 5 );
add_action( 'woocommerce_no_products_found', 'luma_lore_motion_shop_search', 5 );
