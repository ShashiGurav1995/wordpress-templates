<?php
/**
 * Product taxonomies: occasion, recipient and digital format. Each one is a shop filter
 * and has its own archive page (good long-tail landing pages for search).
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Taxonomy definitions.
 *
 * @return array slug => [singular, plural, rewrite base]
 */
function pairloom_taxonomies() {
	return array(
		'pl_occasion'  => array( __( 'Occasion', 'pairloom-core' ), __( 'Occasions', 'pairloom-core' ), 'occasion' ),
		'pl_recipient' => array( __( 'Recipient', 'pairloom-core' ), __( 'Recipients', 'pairloom-core' ), 'gifts-for' ),
		'pl_format'    => array( __( 'Digital format', 'pairloom-core' ), __( 'Digital formats', 'pairloom-core' ), 'digital-format' ),
	);
}

/**
 * Register the taxonomies on products.
 */
function pairloom_register_taxonomies() {
	foreach ( pairloom_taxonomies() as $tax => $def ) {
		register_taxonomy(
			$tax,
			array( 'product' ),
			array(
				'labels'            => array(
					'name'          => $def[1],
					'singular_name' => $def[0],
					/* translators: %s: taxonomy name */
					'search_items'  => sprintf( __( 'Search %s', 'pairloom-core' ), $def[1] ),
					/* translators: %s: taxonomy name */
					'all_items'     => sprintf( __( 'All %s', 'pairloom-core' ), $def[1] ),
					/* translators: %s: taxonomy name */
					'edit_item'     => sprintf( __( 'Edit %s', 'pairloom-core' ), $def[0] ),
					/* translators: %s: taxonomy name */
					'add_new_item'  => sprintf( __( 'Add new %s', 'pairloom-core' ), strtolower( $def[0] ) ),
					'menu_name'     => $def[1],
				),
				'public'            => true,
				'hierarchical'      => false,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'meta_box_cb'       => 'post_categories_meta_box',
				'rewrite'           => array(
					'slug'       => $def[2],
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'pairloom_register_taxonomies', 5 );

/*
 * Note: WooCommerce treats every taxonomy attached to products as a product taxonomy, so these
 * archives use archive-product.php and the main product query without extra code.
 */
