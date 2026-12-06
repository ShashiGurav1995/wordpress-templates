<?php
/**
 * Instrument taxonomy for products (fk_instrument: the instruments a product is made for),
 * with SEO-friendly archives at /instrument/{term}/.
 *
 * @package FretkeepCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the taxonomy.
 */
function fretkeep_core_register_taxonomy() {
	register_taxonomy(
		'fk_instrument',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Instruments', 'fretkeep-core' ),
				'singular_name' => __( 'Instrument', 'fretkeep-core' ),
				'menu_name'     => __( 'Instruments', 'fretkeep-core' ),
				'all_items'     => __( 'All instruments', 'fretkeep-core' ),
				'edit_item'     => __( 'Edit instrument', 'fretkeep-core' ),
				'add_new_item'  => __( 'Add instrument', 'fretkeep-core' ),
				'search_items'  => __( 'Search instruments', 'fretkeep-core' ),
			),
			'public'            => true,
			'hierarchical'      => true, // Checkbox UI in the product editor.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'instrument',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'fretkeep_core_register_taxonomy', 5 );

/**
 * Default instrument terms (slug => [name, description]).
 *
 * @return array
 */
function fretkeep_core_instrument_terms() {
	return array(
		'electric-guitar' => array( __( 'Electric guitar', 'fretkeep-core' ), __( 'Electric guitar strings in every common gauge, picks, cables, pedal power, strap locks and setup tools for six-string players.', 'fretkeep-core' ) ),
		'acoustic-guitar' => array( __( 'Acoustic guitar', 'fretkeep-core' ), __( 'Coated phosphor bronze acoustic guitar strings, capos, slides, fretboard care and padded gig bags for steel-string players.', 'fretkeep-core' ) ),
		'bass'            => array( __( 'Bass', 'fretkeep-core' ), __( 'Bass guitar strings for 4- and 5-string basses, wide padded straps, cables and tuners built for low notes.', 'fretkeep-core' ) ),
		'ukulele'         => array( __( 'Ukulele', 'fretkeep-core' ), __( 'Fluorocarbon ukulele strings for soprano, concert and tenor ukes, plus felt picks, clip-on tuners and soft cases.', 'fretkeep-core' ) ),
	);
}
