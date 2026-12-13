<?php
defined( 'ABSPATH' ) || exit;

/** Starter kits for a new catalog. Never overwrite an existing product. */
function lucent_core_demo_content() {
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		return;
	}
	$kits = array(
		'ceramics'  => array( 'Hand-built Clay Planter Kit', 'Pinch Pot Tableware Set' ),
		'painting'  => array( 'Gouache Still Life Kit', 'Coastal Watercolour Box' ),
		'botanical' => array( 'Pressed Garden Frame Set', 'Moss Terrarium Kit' ),
		'textiles'  => array( 'Linen Embroidery Sampler', 'Frame Loom Weaving Kit' ),
	);
	foreach ( $kits as $slug => $titles ) {
		$term = term_exists( $slug, 'product_cat' ) ?: wp_insert_term( ucfirst( $slug ), 'product_cat' );
		if ( is_wp_error( $term ) ) {
			continue;
		}
		foreach ( $titles as $index => $title ) {
			if ( get_page_by_path( sanitize_title( $title ), OBJECT, 'product' ) ) {
				continue;
			}
			$kit = new WC_Product_Simple();
			$kit->set_name( $title );
			$kit->set_regular_price( $index ? '54' : '38' );
			$kit->set_category_ids( array( $term['term_id'] ) );
			$kit->set_description( 'A guided ' . $slug . ' project with materials for one maker and illustrated instructions.' );
			$kit->save();
		}
	}
}
