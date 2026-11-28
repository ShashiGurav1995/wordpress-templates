<?php
/**
 * Gear spec fields: admin product tab, front-end spec table + chips, schema, admin columns.
 *
 * @package CairnwildCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Spec field registry.
 *
 * @return array meta key => [label, placeholder]
 */
function cairnwild_spec_fields() {
	return apply_filters(
		'cairnwild_spec_fields',
		array(
			'_cw_weight'   => array( __( 'Trail weight', 'cairnwild-core' ), '1.28 kg' ),
			'_cw_capacity' => array( __( 'Capacity', 'cairnwild-core' ), '2 person / 45 L / 750 ml' ),
			'_cw_temp'     => array( __( 'Temperature rating', 'cairnwild-core' ), '−7 °C comfort' ),
			'_cw_season'   => array( __( 'Seasons', 'cairnwild-core' ), '3-season' ),
			'_cw_packed'   => array( __( 'Packed size', 'cairnwild-core' ), '46 × 14 cm' ),
			'_cw_material' => array( __( 'Materials', 'cairnwild-core' ), '15D recycled ripstop nylon' ),
			'_cw_best_for' => array( __( 'Best for', 'cairnwild-core' ), 'Thru-hikes & fast-packing' ),
			'_cw_warranty' => array( __( 'Warranty', 'cairnwild-core' ), 'Lifetime repair' ),
		)
	);
}

/**
 * Collect non-empty specs for a product.
 *
 * @param WC_Product $product Product.
 * @return array label => value
 */
function cairnwild_get_specs( $product ) {
	$out = array();
	foreach ( cairnwild_spec_fields() as $key => $field ) {
		$value = $product->get_meta( $key );
		if ( '' !== $value && null !== $value ) {
			$out[ $key ] = array( $field[0], $value );
		}
	}
	return $out;
}

/* ---------------------------------------------------------------- Admin */

/**
 * Add a "Gear specs" tab to the product data box.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function cairnwild_specs_tab( $tabs ) {
	$tabs['cairnwild_specs'] = array(
		'label'    => __( 'Gear specs', 'cairnwild-core' ),
		'target'   => 'cairnwild_specs_panel',
		'class'    => array(),
		'priority' => 65,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'cairnwild_specs_tab' );

/**
 * Spec fields panel.
 */
function cairnwild_specs_panel() {
	echo '<div id="cairnwild_specs_panel" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	echo '<p class="form-field" style="margin:0;color:#646970">' . esc_html__( 'These appear in the Specs tab, under the price, on product cards and in comparison tables. Leave blank to hide.', 'cairnwild-core' ) . '</p>';
	foreach ( cairnwild_spec_fields() as $key => $field ) {
		woocommerce_wp_text_input(
			array(
				'id'          => $key,
				'label'       => $field[0],
				'placeholder' => $field[1],
			)
		);
	}
	woocommerce_wp_checkbox(
		array(
			'id'          => '_cw_guide_tested',
			'label'       => __( 'Guide tested', 'cairnwild-core' ),
			'description' => __( 'Show the "Guide tested" badge.', 'cairnwild-core' ),
		)
	);
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'cairnwild_specs_panel' );

/**
 * Save spec fields.
 *
 * @param WC_Product $product Product.
 */
function cairnwild_specs_save( $product ) {
	// Nonce is verified by WooCommerce before this hook runs.
	foreach ( array_keys( cairnwild_spec_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$product->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	$product->update_meta_data( '_cw_guide_tested', isset( $_POST['_cw_guide_tested'] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
}
add_action( 'woocommerce_admin_process_product_object', 'cairnwild_specs_save' );

/**
 * Admin product list columns: weight + capacity at a glance.
 *
 * @param array $cols Columns.
 * @return array
 */
function cairnwild_admin_columns( $cols ) {
	$new = array();
	foreach ( $cols as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'price' === $key ) {
			$new['cw_specs'] = __( 'Weight / capacity', 'cairnwild-core' );
		}
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'cairnwild_admin_columns', 20 );

/**
 * Render admin column.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function cairnwild_admin_column_value( $col, $post_id ) {
	if ( 'cw_specs' !== $col ) {
		return;
	}
	$w = get_post_meta( $post_id, '_cw_weight', true );
	$c = get_post_meta( $post_id, '_cw_capacity', true );
	$line = implode( ' · ', array_filter( array( $w, $c ) ) );
	echo esc_html( $line ? $line : '—' );
}
add_action( 'manage_product_posts_custom_column', 'cairnwild_admin_column_value', 10, 2 );

/* ---------------------------------------------------------------- Front end */

/**
 * Two key specs as a compact line (cards + under price).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function cairnwild_spec_line( $product ) {
	$parts = array_filter( array( $product->get_meta( '_cw_weight' ), $product->get_meta( '_cw_capacity' ), $product->get_meta( '_cw_temp' ) ) );
	return implode( ' · ', array_slice( $parts, 0, 2 ) );
}

/**
 * Loop card: spec line + "guide tested" badge.
 */
function cairnwild_loop_specs() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$line = cairnwild_spec_line( $product );
	if ( $line ) {
		echo '<p class="cw-card__meta">' . esc_html( $line ) . '</p>';
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'cairnwild_loop_specs', 7 );

/**
 * Guide-tested badge on cards.
 */
function cairnwild_loop_badge() {
	global $product;
	if ( $product && 'yes' === $product->get_meta( '_cw_guide_tested' ) ) {
		echo '<span class="cw-badge-tested">' . esc_html__( 'Guide tested', 'cairnwild-core' ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'cairnwild_loop_badge', 11 );

/**
 * Spec chips under the price on product pages.
 */
function cairnwild_single_chips() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$specs = cairnwild_get_specs( $product );
	$show  = array_intersect_key( $specs, array_flip( array( '_cw_weight', '_cw_capacity', '_cw_temp', '_cw_season' ) ) );
	if ( 'yes' === $product->get_meta( '_cw_guide_tested' ) ) {
		echo '<p class="cw-tested">' . esc_html__( '✓ Guide tested: 30+ trail nights before listing', 'cairnwild-core' ) . '</p>';
	}
	if ( ! $show ) {
		return;
	}
	echo '<ul class="cw-spec-chips">';
	foreach ( $show as $spec ) {
		printf( '<li><span>%s</span><strong>%s</strong></li>', esc_html( $spec[0] ), esc_html( $spec[1] ) );
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'cairnwild_single_chips', 15 );

/**
 * Specs tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function cairnwild_specs_product_tab( $tabs ) {
	global $product;
	if ( $product && cairnwild_get_specs( $product ) ) {
		$tabs['cw_specs'] = array(
			'title'    => __( 'Specs', 'cairnwild-core' ),
			'priority' => 15,
			'callback' => 'cairnwild_specs_tab_content',
		);
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'cairnwild_specs_product_tab' );

/**
 * Specs tab content.
 */
function cairnwild_specs_tab_content() {
	global $product;
	echo '<h2>' . esc_html__( 'Technical specs', 'cairnwild-core' ) . '</h2><table class="woocommerce-product-attributes shop_attributes cw-spec-table"><tbody>';
	foreach ( cairnwild_get_specs( $product ) as $spec ) {
		printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $spec[0] ), esc_html( $spec[1] ) );
	}
	if ( $product->has_dimensions() ) {
		printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html__( 'Shipping dimensions', 'cairnwild-core' ), esc_html( wc_format_dimensions( $product->get_dimensions( false ) ) ) );
	}
	echo '</tbody></table>';
	printf( '<p class="cw-compare-hint">%s <a href="%s">%s</a></p>', esc_html__( 'Weighing this against something else?', 'cairnwild-core' ), esc_url( cairnwild_core_page_url( 'compare' ) . '?ids=' . $product->get_id() ), esc_html__( 'Open it in the comparison table →', 'cairnwild-core' ) );
}

/**
 * Add specs to WooCommerce Product structured data (SEO rich results).
 *
 * @param array      $markup  Schema.
 * @param WC_Product $product Product.
 * @return array
 */
function cairnwild_specs_schema( $markup, $product ) {
	$props = array();
	foreach ( cairnwild_get_specs( $product ) as $key => $spec ) {
		if ( '_cw_weight' === $key ) {
			continue;
		}
		$props[] = array(
			'@type' => 'PropertyValue',
			'name'  => $spec[0],
			'value' => $spec[1],
		);
	}
	if ( $props ) {
		$markup['additionalProperty'] = $props;
	}
	$weight = $product->get_meta( '_cw_weight' );
	if ( $weight && preg_match( '/([\d.,]+)\s*(kg|g|lb|oz)/i', $weight, $m ) ) {
		$units            = array( 'kg' => 'KGM', 'g' => 'GRM', 'lb' => 'LBR', 'oz' => 'ONZ' );
		$markup['weight'] = array(
			'@type'    => 'QuantitativeValue',
			'value'    => (float) str_replace( ',', '.', $m[1] ),
			'unitCode' => $units[ strtolower( $m[2] ) ],
		);
	}
	$markup['brand'] = isset( $markup['brand'] ) ? $markup['brand'] : array(
		'@type' => 'Brand',
		'name'  => get_bloginfo( 'name' ),
	);
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'cairnwild_specs_schema', 10, 2 );

/**
 * Convert a weight string to grams for comparisons.
 *
 * @param string $str Weight string.
 * @return float|null
 */
function cairnwild_weight_to_grams( $str ) {
	if ( ! preg_match( '/([\d.,]+)\s*(kg|g|lb|oz)/i', (string) $str, $m ) ) {
		return null;
	}
	$v   = (float) str_replace( ',', '.', $m[1] );
	$mul = array( 'kg' => 1000, 'g' => 1, 'lb' => 453.592, 'oz' => 28.3495 );
	return $v * $mul[ strtolower( $m[2] ) ];
}
