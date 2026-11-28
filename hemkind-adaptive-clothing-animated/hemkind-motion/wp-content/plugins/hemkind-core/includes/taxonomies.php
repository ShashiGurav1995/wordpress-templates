<?php
/**
 * "Shop by need" and "Adaptive feature" product taxonomies.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register taxonomies.
 */
function hemkind_core_register_taxonomies() {
	register_taxonomy(
		'hk_need',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Needs', 'hemkind-core' ),
				'singular_name' => __( 'Need', 'hemkind-core' ),
				'menu_name'     => __( 'Shop by need', 'hemkind-core' ),
				'all_items'     => __( 'All needs', 'hemkind-core' ),
				'edit_item'     => __( 'Edit need', 'hemkind-core' ),
				'add_new_item'  => __( 'Add new need', 'hemkind-core' ),
				'search_items'  => __( 'Search needs', 'hemkind-core' ),
			),
			'description'       => __( 'The dressing challenge a product helps with.', 'hemkind-core' ),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'shop-by-need', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'hk_feature',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Adaptive features', 'hemkind-core' ),
				'singular_name' => __( 'Adaptive feature', 'hemkind-core' ),
				'menu_name'     => __( 'Adaptive features', 'hemkind-core' ),
				'all_items'     => __( 'All features', 'hemkind-core' ),
				'edit_item'     => __( 'Edit feature', 'hemkind-core' ),
				'add_new_item'  => __( 'Add new feature', 'hemkind-core' ),
				'search_items'  => __( 'Search features', 'hemkind-core' ),
			),
			'description'       => __( 'Closures and construction details, e.g. magnetic closures or side zips.', 'hemkind-core' ),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'adaptive-feature', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'hemkind_core_register_taxonomies', 5 );

/**
 * Default vocabulary (used by the starter-content importer).
 *
 * @return array
 */
function hemkind_core_vocabulary() {
	return array(
		'hk_need'     => array(
			'limited-dexterity'   => array( __( 'Limited hand dexterity', 'hemkind-core' ), __( 'Clothing with magnetic plackets, pull loops and one-hand closures for arthritis, tremor, stroke recovery and reduced grip strength.', 'hemkind-core' ) ),
			'seated-wear'         => array( __( 'Wheelchair & seated wear', 'hemkind-core' ), __( 'Wheelchair-friendly clothing with a higher back rise, no back pockets or rivets, and side zips for dressing while seated.', 'hemkind-core' ) ),
			'sensory-friendly'    => array( __( 'Sensory-friendly', 'hemkind-core' ), __( 'Tagless, flat-seam clothing in soft brushed fabrics for autistic people and anyone with tactile sensitivity.', 'hemkind-core' ) ),
			'recovery'            => array( __( 'Surgery & recovery', 'hemkind-core' ), __( 'Post-surgery clothing with open shoulders, drain-friendly pockets and wide openings that go on over dressings and casts.', 'hemkind-core' ) ),
			'dressing-assistance' => array( __( 'Assisted dressing', 'hemkind-core' ), __( 'Open-back and wrap styles that make dressing someone else quicker, safer and more dignified.', 'hemkind-core' ) ),
			'medical-devices'     => array( __( 'Ports, prosthetics & ostomy', 'hemkind-core' ), __( 'Discreet access openings and roomy, secure fits for ports, feeding tubes, ostomy bags, prosthetics and orthotics.', 'hemkind-core' ) ),
		),
		'hk_feature'  => array(
			'magnetic-closures' => array( __( 'Magnetic closures', 'hemkind-core' ), '' ),
			'hook-and-loop'     => array( __( 'Hook & loop', 'hemkind-core' ), '' ),
			'side-zip'          => array( __( 'Side zips', 'hemkind-core' ), '' ),
			'open-back'         => array( __( 'Open back', 'hemkind-core' ), '' ),
			'pull-on'           => array( __( 'Pull-on / elastic', 'hemkind-core' ), '' ),
			'seated-cut'        => array( __( 'Seated cut', 'hemkind-core' ), '' ),
			'tagless'           => array( __( 'Tagless & flat seams', 'hemkind-core' ), '' ),
			'one-handed'        => array( __( 'One-handed fastening', 'hemkind-core' ), '' ),
			'easy-access'       => array( __( 'Access openings', 'hemkind-core' ), '' ),
		),
		'product_cat' => array(
			'tops'          => array( __( 'Tops & shirts', 'hemkind-core' ), __( 'Adaptive shirts, tees and tops with magnetic, wrap and open-shoulder designs.', 'hemkind-core' ) ),
			'bottoms'       => array( __( 'Trousers & joggers', 'hemkind-core' ), __( 'Adaptive trousers and joggers with seated cuts, side zips and easy waistbands.', 'hemkind-core' ) ),
			'dresses-wraps' => array( __( 'Dresses & wraps', 'hemkind-core' ), __( 'Open-back and wrap dresses designed for independent and assisted dressing.', 'hemkind-core' ) ),
			'footwear'      => array( __( 'Footwear', 'hemkind-core' ), __( 'Adaptive shoes with zip-around and wide openings that work with orthotics and AFOs.', 'hemkind-core' ) ),
			'outerwear'     => array( __( 'Outerwear', 'hemkind-core' ), __( 'Coats, capes and cardigans that are easy to get on — including wheelchair rain capes.', 'hemkind-core' ) ),
			'accessories'   => array( __( 'Aids & accessories', 'hemkind-core' ), __( 'Dressing aids, button hooks, no-tie laces and wheelchair bags.', 'hemkind-core' ) ),
		),
	);
}
