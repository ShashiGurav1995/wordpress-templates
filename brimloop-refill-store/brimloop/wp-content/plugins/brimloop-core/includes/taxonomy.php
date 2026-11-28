<?php
/**
 * Scent taxonomy for products (bl_scent), with SEO-friendly archives at /scent/{term}/.
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the taxonomy.
 */
function brimloop_core_register_taxonomy() {
	register_taxonomy(
		'bl_scent',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Scents', 'brimloop-core' ),
				'singular_name' => __( 'Scent', 'brimloop-core' ),
				'menu_name'     => __( 'Scents', 'brimloop-core' ),
				'all_items'     => __( 'All scents', 'brimloop-core' ),
				'edit_item'     => __( 'Edit scent', 'brimloop-core' ),
				'add_new_item'  => __( 'Add scent', 'brimloop-core' ),
				'search_items'  => __( 'Search scents', 'brimloop-core' ),
			),
			'public'            => true,
			'hierarchical'      => true, // Checkbox UI in the product editor.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'scent',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'brimloop_core_register_taxonomy', 5 );

/**
 * Default scent terms (slug => [name, description]).
 *
 * @return array
 */
function brimloop_core_scent_terms() {
	return array(
		'lemon-leaf'      => array( __( 'Lemon leaf', 'brimloop-core' ), __( 'Bright, green and zesty refillable cleaners scented with lemon peel and lemon-leaf essential oils. Our kitchen favourite.', 'brimloop-core' ) ),
		'mint-mineral'    => array( __( 'Mint & mineral', 'brimloop-core' ), __( 'Cool spearmint with a clean mineral note. Plant-based bathroom and glass cleaners that leave rooms smelling fresh, not perfumed.', 'brimloop-core' ) ),
		'bergamot-garden' => array( __( 'Bergamot garden', 'brimloop-core' ), __( 'Soft bergamot, eucalyptus and a little lavender. Calm, herby refills for dishes, laundry and hand washing.', 'brimloop-core' ) ),
		'fragrance-free'  => array( __( 'Fragrance-free', 'brimloop-core' ), __( 'Unscented refillable cleaning products with no added fragrance or essential oils. Kind to sensitive noses, babies and pets.', 'brimloop-core' ) ),
	);
}
