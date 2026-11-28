<?php
/**
 * Device taxonomy for products (cl_device: the phone models a product fits), with SEO-friendly archives at /device/{term}/.
 *
 * @package CoverloreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the taxonomy.
 */
function coverlore_core_register_taxonomy() {
	register_taxonomy(
		'cl_device',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Devices', 'coverlore-core' ),
				'singular_name' => __( 'Device', 'coverlore-core' ),
				'menu_name'     => __( 'Devices', 'coverlore-core' ),
				'all_items'     => __( 'All devices', 'coverlore-core' ),
				'edit_item'     => __( 'Edit device', 'coverlore-core' ),
				'add_new_item'  => __( 'Add device', 'coverlore-core' ),
				'search_items'  => __( 'Search devices', 'coverlore-core' ),
			),
			'public'            => true,
			'hierarchical'      => true, // Checkbox UI in the product editor.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'device',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'coverlore_core_register_taxonomy', 5 );

/**
 * Default device terms (slug => [name, description]).
 *
 * @return array
 */
function coverlore_core_device_terms() {
	return array(
		'iphone-16-pro' => array( __( 'iPhone 16 Pro', 'coverlore-core' ), __( 'iPhone 16 Pro cases, MagSafe accessories and screen protectors, cut for the camera control button and the larger camera ring.', 'coverlore-core' ) ),
		'iphone-16'     => array( __( 'iPhone 16', 'coverlore-core' ), __( 'iPhone 16 cases in slim, everyday and rugged styles, plus MagSafe wallets, grips and tempered-glass screen protectors.', 'coverlore-core' ) ),
		'galaxy-s25'    => array( __( 'Samsung Galaxy S25', 'coverlore-core' ), __( 'Samsung Galaxy S25 cases with raised camera lips, Qi2-ready magnetic rings and custom monogram designs.', 'coverlore-core' ) ),
		'pixel-9'       => array( __( 'Google Pixel 9', 'coverlore-core' ), __( 'Google Pixel 9 cases shaped around the camera bar, with clear, printed and personalised options.', 'coverlore-core' ) ),
	);
}
