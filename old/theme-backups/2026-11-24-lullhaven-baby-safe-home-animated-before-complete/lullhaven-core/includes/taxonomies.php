<?php
/**
 * Product taxonomies that power filtering and SEO landing pages:
 * Age range, Safety standards and Free-from claims.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Taxonomy definitions (slug => args).
 *
 * @return array
 */
function lhc_taxonomy_definitions() {
	return array(
		'lh_age'      => array(
			'singular' => __( 'Age range', 'lullhaven-core' ),
			'plural'   => __( 'Age ranges', 'lullhaven-core' ),
			'rewrite'  => 'age',
			'param'    => 'f_age',
			'logic'    => 'IN',
		),
		'lh_standard' => array(
			'singular' => __( 'Safety standard', 'lullhaven-core' ),
			'plural'   => __( 'Safety standards', 'lullhaven-core' ),
			'rewrite'  => 'safety-standard',
			'param'    => 'f_std',
			'logic'    => 'AND',
		),
		'lh_free'     => array(
			'singular' => __( 'Free from', 'lullhaven-core' ),
			'plural'   => __( 'Free from', 'lullhaven-core' ),
			'rewrite'  => 'free-from',
			'param'    => 'f_free',
			'logic'    => 'AND',
		),
	);
}

/**
 * Register taxonomies on the product post type.
 */
function lhc_register_taxonomies() {
	foreach ( lhc_taxonomy_definitions() as $taxonomy => $def ) {
		register_taxonomy(
			$taxonomy,
			array( 'product' ),
			array(
				'labels'            => array(
					'name'          => $def['plural'],
					'singular_name' => $def['singular'],
					'menu_name'     => $def['plural'],
					/* translators: %s: taxonomy singular name */
					'add_new_item'  => sprintf( __( 'Add new %s', 'lullhaven-core' ), strtolower( $def['singular'] ) ),
					/* translators: %s: taxonomy plural name */
					'search_items'  => sprintf( __( 'Search %s', 'lullhaven-core' ), strtolower( $def['plural'] ) ),
					/* translators: %s: taxonomy plural name */
					'all_items'     => sprintf( __( 'All %s', 'lullhaven-core' ), strtolower( $def['plural'] ) ),
				),
				'public'            => true,
				'hierarchical'      => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'show_in_nav_menus' => true,
				// Checkbox UI keeps term names consistent; core's checkbox sanitizer converts IDs.
				'meta_box_cb'       => 'post_categories_meta_box',
				'rewrite'           => array(
					'slug'       => $def['rewrite'],
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'lhc_register_taxonomies', 5 );

/**
 * Default terms with SEO-friendly descriptions (also used by the demo installer).
 *
 * @return array
 */
function lhc_default_terms() {
	return array(
		'lh_age'      => array(
			'newborn'    => array( 'Newborn (0–3 months)', 'Gentle, breathable essentials for the fourth trimester — chosen for safe sleep, sensitive skin and easy washing.' ),
			'3-6-months' => array( '3–6 months', 'Products for rolling, reaching and first tastes, checked for small parts and safe materials.' ),
			'6-12-months' => array( '6–12 months', 'Sitters, crawlers and first-foods gear: babyproofing, feeding sets and mouth-safe toys.' ),
			'12-24-months' => array( '12–24 months', 'Toddler-tough picks for cruisers and climbers, tested against tip-overs, pinches and paint chips.' ),
			'2-years-plus' => array( '2 years +', 'Play and home products for curious preschoolers, still held to children’s-product safety rules.' ),
		),
		'lh_standard' => array(
			'greenguard-gold' => array( 'GREENGUARD Gold', 'GREENGUARD Gold certification (UL) limits chemical emissions (VOCs) from products used indoors, with stricter criteria designed for sensitive people such as babies. Common for mattresses, furniture and paints.' ),
			'jpma-certified'  => array( 'JPMA Certified', 'The Juvenile Products Manufacturers Association certification program verifies juvenile products — cribs, gates, high chairs and more — against the relevant ASTM safety standards through independent testing.' ),
			'astm-f963'       => array( 'ASTM F963', 'ASTM F963 is the U.S. toy safety standard, covering mechanical and physical hazards such as small parts and sharp edges, plus limits for heavy metals in surface coatings.' ),
			'cpsia-compliant' => array( 'CPSIA compliant', 'Products meeting the Consumer Product Safety Improvement Act: third-party tested for lead and restricted phthalates, and issued a Children’s Product Certificate.' ),
			'oeko-tex-100'    => array( 'OEKO-TEX Standard 100', 'OEKO-TEX® STANDARD 100 tests every component of a textile for harmful substances. Product Class I is the strictest class, intended for baby articles.' ),
			'gots-organic'    => array( 'GOTS organic', 'The Global Organic Textile Standard requires certified organic fibres plus environmental and social criteria across processing, from spinning to finished product.' ),
			'fsc-wood'        => array( 'FSC-certified wood', 'Wood from responsibly managed forests certified by the Forest Stewardship Council, tracked through the supply chain.' ),
			'ewg-verified'    => array( 'EWG Verified', 'Personal care products that avoid the Environmental Working Group’s ingredients of concern and disclose full ingredient lists.' ),
		),
		'lh_free'     => array(
			'bpa'             => array( 'BPA', 'Products made without bisphenol A (BPA).' ),
			'phthalates'      => array( 'Phthalates', 'Products made without phthalate plasticisers.' ),
			'pvc'             => array( 'PVC / vinyl', 'Products made without PVC (vinyl).' ),
			'lead'            => array( 'Lead', 'Products and finishes tested to be free from added lead.' ),
			'flame-retardants' => array( 'Chemical flame retardants', 'Products made without added chemical flame retardants.' ),
			'formaldehyde'    => array( 'Formaldehyde', 'Products made without added formaldehyde or formaldehyde-releasing finishes.' ),
			'fragrance'       => array( 'Synthetic fragrance', 'Fragrance-free formulas — no synthetic perfume.' ),
			'parabens'        => array( 'Parabens', 'Formulas made without paraben preservatives.' ),
		),
	);
}

/**
 * Ensure default terms exist.
 */
function lhc_install_default_terms() {
	foreach ( lhc_default_terms() as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $term ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term(
					$term[0],
					$taxonomy,
					array(
						'slug'        => $slug,
						'description' => $term[1],
					)
				);
			}
		}
	}
}
