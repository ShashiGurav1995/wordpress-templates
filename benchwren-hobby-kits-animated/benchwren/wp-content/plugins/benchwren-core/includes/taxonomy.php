<?php
/**
 * Skill-level taxonomy for products (bw_skill), with SEO-friendly archives at /skill-level/{term}/.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the taxonomy.
 */
function benchwren_core_register_taxonomy() {
	register_taxonomy(
		'bw_skill',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Skill levels', 'benchwren-core' ),
				'singular_name' => __( 'Skill level', 'benchwren-core' ),
				'menu_name'     => __( 'Skill levels', 'benchwren-core' ),
				'all_items'     => __( 'All skill levels', 'benchwren-core' ),
				'edit_item'     => __( 'Edit skill level', 'benchwren-core' ),
				'add_new_item'  => __( 'Add skill level', 'benchwren-core' ),
				'search_items'  => __( 'Search skill levels', 'benchwren-core' ),
			),
			'public'            => true,
			'hierarchical'      => true, // Checkbox UI in the product editor.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'skill-level',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'benchwren_core_register_taxonomy', 5 );

/**
 * Default skill terms (slug => [name, description]).
 *
 * @return array
 */
function benchwren_core_skill_terms() {
	return array(
		'first-build'   => array( __( 'First build', 'benchwren-core' ), __( 'Hobby kits for beginners: numbered parts, picture-led steps, every tool included and a free live build-along. Most take 2–6 hours.', 'benchwren-core' ) ),
		'weekend-maker' => array( __( 'Weekend maker', 'benchwren-core' ), __( 'Intermediate hobby kits for adults with a few builds behind them: moving mechanisms, finer detail and bigger finished pieces in 6–15 hours.', 'benchwren-core' ) ),
		'master-bench'  => array( __( 'Master bench', 'benchwren-core' ), __( 'Advanced, heirloom-grade model kits with hundreds of parts, rigging and finishing work. Plan for 15 hours or more.', 'benchwren-core' ) ),
	);
}
