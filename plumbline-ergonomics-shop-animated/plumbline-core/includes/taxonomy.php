<?php
/**
 * "Body focus" product taxonomy — powers shop-by-need landing pages (SEO) and filters.
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register taxonomy.
 */
function plumbline_core_register_taxonomy() {
	register_taxonomy(
		'body_focus',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Body focus', 'plumbline-core' ),
				'singular_name' => __( 'Body focus', 'plumbline-core' ),
				'menu_name'     => __( 'Body focus', 'plumbline-core' ),
				'all_items'     => __( 'All focus areas', 'plumbline-core' ),
				'edit_item'     => __( 'Edit focus area', 'plumbline-core' ),
				'add_new_item'  => __( 'Add focus area', 'plumbline-core' ),
				'search_items'  => __( 'Search focus areas', 'plumbline-core' ),
			),
			'description'       => __( 'Where the customer feels discomfort — used for shop-by-need pages and filters.', 'plumbline-core' ),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => 'body_focus',
			'rewrite'           => array(
				'slug'       => 'ergonomics-for',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'plumbline_core_register_taxonomy', 5 );
