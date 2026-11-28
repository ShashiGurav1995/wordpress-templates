<?php
/**
 * Catalogue data: certification + garden-type taxonomies, product admin fields, product tabs.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register product taxonomies. query_var is off so ?sl_cert[] filter params never collide with core routing.
 */
function seedlark_core_register_taxonomies() {
	register_taxonomy(
		'sl_cert',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Certifications', 'seedlark-core' ),
				'singular_name' => __( 'Certification', 'seedlark-core' ),
				'menu_name'     => __( 'Certifications', 'seedlark-core' ),
				'add_new_item'  => __( 'Add certification', 'seedlark-core' ),
				'all_items'     => __( 'All certifications', 'seedlark-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => array( 'slug' => 'certification' ),
		)
	);
	register_taxonomy(
		'sl_garden',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Garden types', 'seedlark-core' ),
				'singular_name' => __( 'Garden type', 'seedlark-core' ),
				'menu_name'     => __( 'Garden types', 'seedlark-core' ),
				'add_new_item'  => __( 'Add garden type', 'seedlark-core' ),
				'all_items'     => __( 'All garden types', 'seedlark-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => array( 'slug' => 'garden-type' ),
		)
	);
}
add_action( 'init', 'seedlark_core_register_taxonomies', 6 );

/**
 * Seasons for the "best season" field.
 *
 * @return array
 */
function seedlark_core_seasons() {
	return array(
		''         => __( 'Any season', 'seedlark-core' ),
		'spring'   => __( 'Spring', 'seedlark-core' ),
		'summer'   => __( 'Summer', 'seedlark-core' ),
		'fall'     => __( 'Fall', 'seedlark-core' ),
		'winter'   => __( 'Winter', 'seedlark-core' ),
		'all-year' => __( 'All year', 'seedlark-core' ),
	);
}

/**
 * "Seedlark" product data tab in the product editor.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function seedlark_core_product_data_tab( $tabs ) {
	$tabs['seedlark'] = array(
		'label'    => __( 'Seedlark details', 'seedlark-core' ),
		'target'   => 'seedlark_product_data',
		'class'    => array(),
		'priority' => 65,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'seedlark_core_product_data_tab' );

/**
 * Panel fields.
 */
function seedlark_core_product_data_panel() {
	echo '<div id="seedlark_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_seedlark_badge',
			'label'       => __( 'Card badge', 'seedlark-core' ),
			'desc_tip'    => true,
			'description' => __( 'Short label on product cards, e.g. Best seller, New, Staff pick.', 'seedlark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_seedlark_npk',
			'label'       => __( 'N-P-K ratio', 'seedlark-core' ),
			'placeholder' => '4-4-4',
			'desc_tip'    => true,
			'description' => __( 'Fertilizers and amendments only. Shown on cards and in comparisons.', 'seedlark-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_seedlark_size',
			'label'       => __( 'Pack size', 'seedlark-core' ),
			'placeholder' => '1.5 cu ft / 4 lb / 250 seeds',
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_seedlark_coverage',
			'label'       => __( 'Coverage', 'seedlark-core' ),
			'placeholder' => __( 'Feeds 100 sq ft for 8 weeks', 'seedlark-core' ),
		)
	);
	woocommerce_wp_select(
		array(
			'id'      => '_seedlark_season',
			'label'   => __( 'Best season', 'seedlark-core' ),
			'options' => seedlark_core_seasons(),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_seedlark_autoship',
			'label'       => __( 'Autoship eligible', 'seedlark-core' ),
			'description' => __( 'Show the “Autoship & save 10%” label on this product.', 'seedlark-core' ),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_textarea_input(
		array(
			'id'          => '_seedlark_grow_guide',
			'label'       => __( 'Grow guide', 'seedlark-core' ),
			'description' => __( 'How to use it: rates, timing, tips. Shown in a “Grow guide” tab. Basic HTML allowed.', 'seedlark-core' ),
			'rows'        => 6,
			'style'       => 'height:140px',
		)
	);
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'seedlark_core_product_data_panel' );

/**
 * Save panel fields.
 *
 * @param WC_Product $product Product.
 */
function seedlark_core_save_product_fields( $product ) {
	// WooCommerce verifies its own nonce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( array( '_seedlark_badge', '_seedlark_npk', '_seedlark_size', '_seedlark_coverage' ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_seedlark_season'] ) ) {
		$season = sanitize_key( wp_unslash( $_POST['_seedlark_season'] ) );
		$product->update_meta_data( '_seedlark_season', array_key_exists( $season, seedlark_core_seasons() ) ? $season : '' );
	}
	$product->update_meta_data( '_seedlark_autoship', isset( $_POST['_seedlark_autoship'] ) ? 'yes' : 'no' );
	if ( isset( $_POST['_seedlark_grow_guide'] ) ) {
		$product->update_meta_data( '_seedlark_grow_guide', wp_kses_post( wp_unslash( $_POST['_seedlark_grow_guide'] ) ) );
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'seedlark_core_save_product_fields' );

/**
 * Front-end product tabs.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function seedlark_core_product_tabs( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	if ( $product->get_meta( '_seedlark_grow_guide' ) ) {
		$tabs['seedlark_grow'] = array(
			'title'    => __( 'Grow guide', 'seedlark-core' ),
			'priority' => 15,
			'callback' => 'seedlark_core_tab_grow_guide',
		);
	}
	$tabs['seedlark_specs'] = array(
		'title'    => __( 'Specs & certifications', 'seedlark-core' ),
		'priority' => 18,
		'callback' => 'seedlark_core_tab_specs',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'seedlark_core_product_tabs' );

/**
 * Grow guide tab.
 */
function seedlark_core_tab_grow_guide() {
	global $product;
	echo '<h2>' . esc_html__( 'Grow guide', 'seedlark-core' ) . '</h2>';
	echo wp_kses_post( wpautop( $product->get_meta( '_seedlark_grow_guide' ) ) );
}

/**
 * Specs table rows for a product.
 *
 * @param WC_Product $product Product.
 * @return array label => value
 */
function seedlark_core_specs( $product ) {
	$seasons = seedlark_core_seasons();
	$season  = $product->get_meta( '_seedlark_season' );
	return array_filter(
		array(
			__( 'Certification', 'seedlark-core' ) => seedlark_core_term_list( $product->get_id(), 'sl_cert' ),
			__( 'N-P-K', 'seedlark-core' )         => $product->get_meta( '_seedlark_npk' ),
			__( 'Pack size', 'seedlark-core' )     => $product->get_meta( '_seedlark_size' ),
			__( 'Coverage', 'seedlark-core' )      => $product->get_meta( '_seedlark_coverage' ),
			__( 'Best season', 'seedlark-core' )   => ( $season && isset( $seasons[ $season ] ) ) ? $seasons[ $season ] : '',
			__( 'Garden type', 'seedlark-core' )   => seedlark_core_term_list( $product->get_id(), 'sl_garden' ),
			__( 'SKU', 'seedlark-core' )           => $product->get_sku(),
		)
	);
}

/**
 * Specs tab.
 */
function seedlark_core_tab_specs() {
	global $product;
	$specs = seedlark_core_specs( $product );
	echo '<h2>' . esc_html__( 'Specs & certifications', 'seedlark-core' ) . '</h2>';
	if ( ! $specs ) {
		echo '<p>' . esc_html__( 'Full specifications coming soon.', 'seedlark-core' ) . '</p>';
		return;
	}
	echo '<table class="woocommerce-product-attributes shop_attributes"><tbody>';
	foreach ( $specs as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Admin product list: certification dropdown filter.
 *
 * @param string $post_type Post type.
 */
function seedlark_core_admin_product_filter( $post_type ) {
	if ( 'product' !== $post_type ) {
		return;
	}
	$current = isset( $_GET['sl_cert_filter'] ) ? sanitize_title( wp_unslash( $_GET['sl_cert_filter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$terms   = get_terms( array( 'taxonomy' => 'sl_cert', 'hide_empty' => false ) );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return;
	}
	echo '<select name="sl_cert_filter"><option value="">' . esc_html__( 'Any certification', 'seedlark-core' ) . '</option>';
	foreach ( $terms as $term ) {
		echo '<option value="' . esc_attr( $term->slug ) . '"' . selected( $current, $term->slug, false ) . '>' . esc_html( $term->name ) . '</option>';
	}
	echo '</select>';
}
add_action( 'restrict_manage_posts', 'seedlark_core_admin_product_filter' );

/**
 * Apply the admin certification filter.
 *
 * @param WP_Query $query Query.
 */
function seedlark_core_admin_product_filter_query( $query ) {
	global $pagenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || 'product' !== $query->get( 'post_type' ) ) {
		return;
	}
	if ( empty( $_GET['sl_cert_filter'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$tax_query   = (array) $query->get( 'tax_query' );
	$tax_query[] = array(
		'taxonomy' => 'sl_cert',
		'field'    => 'slug',
		'terms'    => sanitize_title( wp_unslash( $_GET['sl_cert_filter'] ) ), // phpcs:ignore WordPress.Security.NonceVerification
	);
	$query->set( 'tax_query', $tax_query );
}
add_action( 'pre_get_posts', 'seedlark_core_admin_product_filter_query' );
