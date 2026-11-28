<?php
/**
 * Catalogue data: Dietary + Bake type taxonomies, baker product fields, product tabs and admin list tools.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register product taxonomies. query_var is off so ?cw_diet[] filter params never collide with core routing.
 */
function crumbwright_core_register_taxonomies() {
	register_taxonomy(
		'cw_diet',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Dietary', 'crumbwright-core' ),
				'singular_name' => __( 'Dietary label', 'crumbwright-core' ),
				'menu_name'     => __( 'Dietary labels', 'crumbwright-core' ),
				'add_new_item'  => __( 'Add dietary label', 'crumbwright-core' ),
				'all_items'     => __( 'All dietary labels', 'crumbwright-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => array( 'slug' => 'dietary' ),
		)
	);
	register_taxonomy(
		'cw_bake',
		array( 'product' ),
		array(
			'labels'            => array(
				'name'          => __( 'Bake types', 'crumbwright-core' ),
				'singular_name' => __( 'Bake type', 'crumbwright-core' ),
				'menu_name'     => __( 'Bake types', 'crumbwright-core' ),
				'add_new_item'  => __( 'Add bake type', 'crumbwright-core' ),
				'all_items'     => __( 'All bake types', 'crumbwright-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => array( 'slug' => 'bake' ),
		)
	);
}
add_action( 'init', 'crumbwright_core_register_taxonomies', 6 );

/**
 * Text fields saved by the product panel.
 *
 * @return string[]
 */
function crumbwright_core_text_fields() {
	return array( '_cw_badge', '_cw_origin', '_cw_size', '_cw_keyspec', '_cw_shelf', '_cw_allergens' );
}

/**
 * "Crumbwright" product data tab in the product editor.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function crumbwright_core_product_data_tab( $tabs ) {
	$tabs['crumbwright'] = array(
		'label'    => __( 'Baker details', 'crumbwright-core' ),
		'target'   => 'crumbwright_product_data',
		'class'    => array(),
		'priority' => 65,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'crumbwright_core_product_data_tab' );

/**
 * Panel fields.
 */
function crumbwright_core_product_data_panel() {
	echo '<div id="crumbwright_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	woocommerce_wp_text_input(
		array(
			'id'          => '_cw_badge',
			'label'       => __( 'Card badge', 'crumbwright-core' ),
			'desc_tip'    => true,
			'description' => __( 'Short label on product cards, e.g. Best seller, New harvest, Chef’s pick.', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_cw_keyspec',
			'label'       => __( 'Key spec', 'crumbwright-core' ),
			'placeholder' => __( '13% protein · 70% cacao · 250 bloom', 'crumbwright-core' ),
			'desc_tip'    => true,
			'description' => __( 'The one number a baker checks first. Shown on cards and in comparisons.', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_cw_origin',
			'label'       => __( 'Origin / producer', 'crumbwright-core' ),
			'placeholder' => __( 'Sambava, Madagascar', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_cw_size',
			'label'       => __( 'Pack size (label)', 'crumbwright-core' ),
			'placeholder' => __( '1 kg bag', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'                => '_cw_net_grams',
			'label'             => __( 'Net quantity (g or ml)', 'crumbwright-core' ),
			'type'              => 'number',
			'custom_attributes' => array(
				'min'  => '0',
				'step' => 'any',
			),
			'desc_tip'          => true,
			'description'       => __( 'Used to show price per 100 g / 100 ml on cards and in comparisons.', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_select(
		array(
			'id'      => '_cw_unit',
			'label'   => __( 'Unit', 'crumbwright-core' ),
			'options' => array(
				'g'  => __( 'Grams (solids)', 'crumbwright-core' ),
				'ml' => __( 'Millilitres (liquids)', 'crumbwright-core' ),
			),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_select(
		array(
			'id'      => '_cw_storage',
			'label'   => __( 'Storage', 'crumbwright-core' ),
			'options' => crumbwright_core_storage_options(),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_cw_shelf',
			'label'       => __( 'Shelf life', 'crumbwright-core' ),
			'placeholder' => __( '12 months unopened', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_text_input(
		array(
			'id'          => '_cw_allergens',
			'label'       => __( 'Allergens', 'crumbwright-core' ),
			'placeholder' => __( 'Contains: milk. Packed in a facility that handles tree nuts.', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_cw_heat',
			'label'       => __( 'Heat-sensitive', 'crumbwright-core' ),
			'description' => __( 'Chocolate, cocoa butter, fresh yeast… Ships with a cold pack in warm months and shows a snowflake on cards.', 'crumbwright-core' ),
		)
	);
	woocommerce_wp_checkbox(
		array(
			'id'          => '_cw_restock',
			'label'       => __( 'Pantry Restock eligible', 'crumbwright-core' ),
			'description' => __( 'Show the “Restock & save 10%” label on this product.', 'crumbwright-core' ),
		)
	);
	echo '</div><div class="options_group">';
	woocommerce_wp_textarea_input(
		array(
			'id'          => '_cw_notes',
			'label'       => __( 'Baker’s notes', 'crumbwright-core' ),
			'description' => __( 'How to use it: ratios, temperatures, swaps. Shown in a “Baker’s notes” tab. Basic HTML allowed.', 'crumbwright-core' ),
			'rows'        => 6,
			'style'       => 'height:140px',
		)
	);
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'crumbwright_core_product_data_panel' );

/**
 * Save panel fields.
 *
 * @param WC_Product $product Product.
 */
function crumbwright_core_save_product_fields( $product ) {
	// WooCommerce verifies its own nonce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( crumbwright_core_text_fields() as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	if ( isset( $_POST['_cw_net_grams'] ) ) {
		$grams = (float) wc_format_decimal( sanitize_text_field( wp_unslash( $_POST['_cw_net_grams'] ) ) );
		$product->update_meta_data( '_cw_net_grams', $grams > 0 ? $grams : '' );
	}
	if ( isset( $_POST['_cw_unit'] ) ) {
		$product->update_meta_data( '_cw_unit', 'ml' === sanitize_key( wp_unslash( $_POST['_cw_unit'] ) ) ? 'ml' : 'g' );
	}
	if ( isset( $_POST['_cw_storage'] ) ) {
		$storage = sanitize_key( wp_unslash( $_POST['_cw_storage'] ) );
		$product->update_meta_data( '_cw_storage', array_key_exists( $storage, crumbwright_core_storage_options() ) ? $storage : '' );
	}
	$product->update_meta_data( '_cw_heat', isset( $_POST['_cw_heat'] ) ? 'yes' : 'no' );
	$product->update_meta_data( '_cw_restock', isset( $_POST['_cw_restock'] ) ? 'yes' : 'no' );
	if ( isset( $_POST['_cw_notes'] ) ) {
		$product->update_meta_data( '_cw_notes', wp_kses_post( wp_unslash( $_POST['_cw_notes'] ) ) );
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'crumbwright_core_save_product_fields' );

/**
 * Front-end product tabs.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function crumbwright_core_product_tabs( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	if ( $product->get_meta( '_cw_notes' ) ) {
		$tabs['cw_notes'] = array(
			'title'    => __( 'Baker’s notes', 'crumbwright-core' ),
			'priority' => 15,
			'callback' => 'crumbwright_core_tab_notes',
		);
	}
	$tabs['cw_specs'] = array(
		'title'    => __( 'Specs & allergens', 'crumbwright-core' ),
		'priority' => 18,
		'callback' => 'crumbwright_core_tab_specs',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'crumbwright_core_product_tabs' );

/**
 * Baker's notes tab.
 */
function crumbwright_core_tab_notes() {
	global $product;
	echo '<h2>' . esc_html__( 'Baker’s notes', 'crumbwright-core' ) . '</h2>';
	echo wp_kses_post( wpautop( $product->get_meta( '_cw_notes' ) ) );
}

/**
 * Spec rows for a product.
 *
 * @param WC_Product $product Product.
 * @return array label => value
 */
function crumbwright_core_specs( $product ) {
	$storage_opts = crumbwright_core_storage_options();
	$storage      = $product->get_meta( '_cw_storage' );
	return array_filter(
		array(
			__( 'Key spec', 'crumbwright-core' )   => $product->get_meta( '_cw_keyspec' ),
			__( 'Origin', 'crumbwright-core' )     => $product->get_meta( '_cw_origin' ),
			__( 'Pack size', 'crumbwright-core' )  => $product->get_meta( '_cw_size' ),
			__( 'Unit price', 'crumbwright-core' ) => wp_strip_all_tags( html_entity_decode( crumbwright_core_unit_price( $product ) ) ),
			__( 'Dietary', 'crumbwright-core' )    => crumbwright_core_term_list( $product->get_id(), 'cw_diet' ),
			__( 'Best for', 'crumbwright-core' )   => crumbwright_core_term_list( $product->get_id(), 'cw_bake' ),
			__( 'Storage', 'crumbwright-core' )    => ( $storage && isset( $storage_opts[ $storage ] ) ) ? $storage_opts[ $storage ] : '',
			__( 'Shelf life', 'crumbwright-core' ) => $product->get_meta( '_cw_shelf' ),
			__( 'Allergens', 'crumbwright-core' )  => $product->get_meta( '_cw_allergens' ),
			__( 'Shipping', 'crumbwright-core' )   => 'yes' === $product->get_meta( '_cw_heat' ) ? __( 'Heat-sensitive — ships with a cold pack May–September', 'crumbwright-core' ) : '',
			__( 'SKU', 'crumbwright-core' )        => $product->get_sku(),
		)
	);
}

/**
 * Specs tab.
 */
function crumbwright_core_tab_specs() {
	global $product;
	$specs = crumbwright_core_specs( $product );
	echo '<h2>' . esc_html__( 'Specs & allergens', 'crumbwright-core' ) . '</h2>';
	if ( ! $specs ) {
		echo '<p>' . esc_html__( 'Full specifications coming soon.', 'crumbwright-core' ) . '</p>';
		return;
	}
	echo '<table class="woocommerce-product-attributes shop_attributes"><tbody>';
	foreach ( $specs as $label => $value ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="cw-small">' . esc_html__( 'Always check the pack label for the latest allergen information — lots can change between harvests.', 'crumbwright-core' ) . '</p>';
}

/**
 * Admin product list: dietary dropdown filter.
 *
 * @param string $post_type Post type.
 */
function crumbwright_core_admin_product_filter( $post_type ) {
	if ( 'product' !== $post_type ) {
		return;
	}
	$current = isset( $_GET['cw_diet_filter'] ) ? sanitize_title( wp_unslash( $_GET['cw_diet_filter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$terms   = get_terms(
		array(
			'taxonomy'   => 'cw_diet',
			'hide_empty' => false,
		)
	);
	if ( ! $terms || is_wp_error( $terms ) ) {
		return;
	}
	echo '<select name="cw_diet_filter"><option value="">' . esc_html__( 'Any dietary label', 'crumbwright-core' ) . '</option>';
	foreach ( $terms as $term ) {
		echo '<option value="' . esc_attr( $term->slug ) . '"' . selected( $current, $term->slug, false ) . '>' . esc_html( $term->name ) . '</option>';
	}
	echo '</select>';
	$heat = ! empty( $_GET['cw_heat_filter'] ); // phpcs:ignore WordPress.Security.NonceVerification
	echo '<label style="margin:0 8px;line-height:30px"><input type="checkbox" name="cw_heat_filter" value="1"' . checked( $heat, true, false ) . '> ' . esc_html__( 'Heat-sensitive only', 'crumbwright-core' ) . '</label>';
}
add_action( 'restrict_manage_posts', 'crumbwright_core_admin_product_filter' );

/**
 * Apply the admin filters.
 *
 * @param WP_Query $query Query.
 */
function crumbwright_core_admin_product_filter_query( $query ) {
	global $pagenow;
	if ( ! is_admin() || 'edit.php' !== $pagenow || ! $query->is_main_query() || 'product' !== $query->get( 'post_type' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['cw_diet_filter'] ) ) {
		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array(
			'taxonomy' => 'cw_diet',
			'field'    => 'slug',
			'terms'    => sanitize_title( wp_unslash( $_GET['cw_diet_filter'] ) ),
		);
		$query->set( 'tax_query', $tax_query );
	}
	if ( ! empty( $_GET['cw_heat_filter'] ) ) {
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_cw_heat',
			'value' => 'yes',
		);
		$query->set( 'meta_query', $meta_query );
	}
	// phpcs:enable
}
add_action( 'pre_get_posts', 'crumbwright_core_admin_product_filter_query' );

/**
 * Admin product list: "Key spec" column.
 *
 * @param array $columns Columns.
 * @return array
 */
function crumbwright_core_product_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'name' === $key ) {
			$out['cw_keyspec'] = __( 'Key spec / unit price', 'crumbwright-core' );
		}
	}
	return $out;
}
add_filter( 'manage_edit-product_columns', 'crumbwright_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $column  Column.
 * @param int    $post_id Product id.
 */
function crumbwright_core_product_column_value( $column, $post_id ) {
	if ( 'cw_keyspec' !== $column ) {
		return;
	}
	$product = wc_get_product( $post_id );
	if ( ! $product ) {
		return;
	}
	$spec = $product->get_meta( '_cw_keyspec' );
	echo $spec ? esc_html( $spec ) : '—';
	$unit = crumbwright_core_unit_price( $product );
	if ( $unit ) {
		echo '<br><small>' . wp_kses_post( $unit ) . '</small>';
	}
	if ( 'yes' === $product->get_meta( '_cw_heat' ) ) {
		echo ' <span title="' . esc_attr__( 'Heat-sensitive', 'crumbwright-core' ) . '">❄</span>';
	}
}
add_action( 'manage_product_posts_custom_column', 'crumbwright_core_product_column_value', 10, 2 );
