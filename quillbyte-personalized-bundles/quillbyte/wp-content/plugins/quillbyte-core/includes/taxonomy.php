<?php
/**
 * Occasion taxonomy for products (qb_occasion: the moments a bundle is made for),
 * with SEO-friendly archives at /occasion/{term}/.
 *
 * @package QuillbyteCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the taxonomy.
 */
function quillbyte_core_register_taxonomy() {
	register_taxonomy(
		'qb_occasion',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Occasions', 'quillbyte-core' ),
				'singular_name' => __( 'Occasion', 'quillbyte-core' ),
				'menu_name'     => __( 'Occasions', 'quillbyte-core' ),
				'all_items'     => __( 'All occasions', 'quillbyte-core' ),
				'edit_item'     => __( 'Edit occasion', 'quillbyte-core' ),
				'add_new_item'  => __( 'Add occasion', 'quillbyte-core' ),
				'search_items'  => __( 'Search occasions', 'quillbyte-core' ),
			),
			'public'            => true,
			'hierarchical'      => true, // Checkbox UI in the product editor.
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array(
				'slug'       => 'occasion',
				'with_front' => false,
			),
		)
	);
}
add_action( 'init', 'quillbyte_core_register_taxonomy', 5 );

/**
 * Default occasion terms (slug => [name, description]).
 *
 * @return array
 */
function quillbyte_core_occasion_terms() {
	return apply_filters(
		'quillbyte_core_occasion_terms',
		array(
			'birthday'     => array( __( 'Birthday', 'quillbyte-core' ), __( 'Personalised birthday gifts with a digital twin: name prints, birthday books and engraved keepsakes that come with a recorded message, an animated card or a playlist they can keep.', 'quillbyte-core' ) ),
			'wedding'      => array( __( 'Wedding', 'quillbyte-core' ), __( 'Personalised wedding gifts and guest books that pair a printed or engraved keepsake with a digital album, vow recording or first-dance song print.', 'quillbyte-core' ) ),
			'new-baby'     => array( __( 'New baby', 'quillbyte-core' ), __( 'Personalised new baby gifts: birth prints, name storybooks and keepsake boxes with a lullaby recording or a first-year digital journal.', 'quillbyte-core' ) ),
			'anniversary'  => array( __( 'Anniversary', 'quillbyte-core' ), __( 'Personalised anniversary gifts with a story behind them: star maps of the night you met, engraved keepsakes and voice-message prints.', 'quillbyte-core' ) ),
			'graduation'   => array( __( 'Graduation', 'quillbyte-core' ), __( 'Personalised graduation gifts: engraved pens, journals and prints that come with a video message from the people who cheered them on.', 'quillbyte-core' ) ),
			'remembrance'  => array( __( 'Remembrance', 'quillbyte-core' ), __( 'Gentle personalised memorial keepsakes that hold a photo, a voice recording or a story, so a loved one can be heard as well as remembered.', 'quillbyte-core' ) ),
			'just-because' => array( __( 'Just because', 'quillbyte-core' ), __( 'Personalised gifts for no particular reason: thank-you prints, friendship books and little engraved things with a message to play.', 'quillbyte-core' ) ),
		)
	);
}
