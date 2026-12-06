<?php
/**
 * Product taxonomies: appliance brand, part type and repair symptom.
 *
 * Product categories are used for the appliance family (Laundry, Dishwasher…).
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register taxonomies.
 */
function fettlebox_core_register_taxonomies() {
	$common = array(
		'public'            => true,
		'hierarchical'      => false,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'show_in_nav_menus' => true,
		'query_var'         => true,
	);

	register_taxonomy(
		'fb_brand',
		array( 'product' ),
		array_merge(
			$common,
			array(
				'labels'  => array(
					'name'          => __( 'Fits brands', 'fettlebox-core' ),
					'singular_name' => __( 'Fits brand', 'fettlebox-core' ),
					'menu_name'     => __( 'Brands', 'fettlebox-core' ),
					'add_new_item'  => __( 'Add brand', 'fettlebox-core' ),
					'search_items'  => __( 'Search brands', 'fettlebox-core' ),
					'all_items'     => __( 'All brands', 'fettlebox-core' ),
				),
				'rewrite' => array( 'slug' => 'brand' ),
			)
		)
	);

	register_taxonomy(
		'fb_part_type',
		array( 'product' ),
		array_merge(
			$common,
			array(
				'labels'  => array(
					'name'          => __( 'Part types', 'fettlebox-core' ),
					'singular_name' => __( 'Part type', 'fettlebox-core' ),
					'menu_name'     => __( 'Part types', 'fettlebox-core' ),
					'add_new_item'  => __( 'Add part type', 'fettlebox-core' ),
					'search_items'  => __( 'Search part types', 'fettlebox-core' ),
					'all_items'     => __( 'All part types', 'fettlebox-core' ),
				),
				'rewrite' => array( 'slug' => 'part-type' ),
			)
		)
	);

	register_taxonomy(
		'fb_symptom',
		array( 'product' ),
		array_merge(
			$common,
			array(
				'labels'  => array(
					'name'          => __( 'Symptoms fixed', 'fettlebox-core' ),
					'singular_name' => __( 'Symptom', 'fettlebox-core' ),
					'menu_name'     => __( 'Symptoms', 'fettlebox-core' ),
					'add_new_item'  => __( 'Add symptom', 'fettlebox-core' ),
					'search_items'  => __( 'Search symptoms', 'fettlebox-core' ),
					'all_items'     => __( 'All symptoms', 'fettlebox-core' ),
				),
				'rewrite' => array( 'slug' => 'symptom' ),
			)
		)
	);
}
add_action( 'init', 'fettlebox_core_register_taxonomies', 5 );

/**
 * Difficulty levels used by the "Part specs" field and filters.
 *
 * @return array<string,string>
 */
function fettlebox_core_difficulties() {
	return apply_filters(
		'fettlebox_difficulties',
		array(
			'1' => __( 'Easy', 'fettlebox-core' ),
			'2' => __( 'Moderate', 'fettlebox-core' ),
			'3' => __( 'Advanced', 'fettlebox-core' ),
		)
	);
}

/**
 * Part kinds.
 *
 * @return array<string,string>
 */
function fettlebox_core_part_kinds() {
	return apply_filters(
		'fettlebox_part_kinds',
		array(
			'oem'        => __( 'Genuine OEM', 'fettlebox-core' ),
			'compatible' => __( 'Fit-tested compatible', 'fettlebox-core' ),
			'tool'       => __( 'Tool', 'fettlebox-core' ),
		)
	);
}
