<?php
/**
 * Ergonomic product data: admin fields, product tab, admin list column.
 *
 * @package PlumblineCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field schema. Meta keys are read by the theme (fit checker, cards) and the compare table.
 *
 * @return array
 */
function plumbline_core_fields() {
	return array(
		'_pl_fit_min_cm'     => array( 'label' => __( 'Designed for users from (cm)', 'plumbline-core' ), 'type' => 'number', 'desc' => __( 'Smallest user height this product suits. Powers the fit checker.', 'plumbline-core' ) ),
		'_pl_fit_max_cm'     => array( 'label' => __( 'Designed for users up to (cm)', 'plumbline-core' ), 'type' => 'number' ),
		'_pl_height_range'   => array( 'label' => __( 'Adjustable height range', 'plumbline-core' ), 'type' => 'text', 'placeholder' => '64–129 cm' ),
		'_pl_capacity'       => array( 'label' => __( 'Weight capacity', 'plumbline-core' ), 'type' => 'text', 'placeholder' => '136 kg / 300 lb' ),
		'_pl_adjustments'    => array( 'label' => __( 'Adjustment points', 'plumbline-core' ), 'type' => 'number' ),
		'_pl_dimensions'     => array( 'label' => __( 'Dimensions', 'plumbline-core' ), 'type' => 'text', 'placeholder' => 'W 68 × D 66 × H 104–124 cm' ),
		'_pl_materials'      => array( 'label' => __( 'Materials', 'plumbline-core' ), 'type' => 'text' ),
		'_pl_assembly_min'   => array( 'label' => __( 'Assembly time (minutes)', 'plumbline-core' ), 'type' => 'number' ),
		'_pl_warranty_years' => array( 'label' => __( 'Warranty (years)', 'plumbline-core' ), 'type' => 'number' ),
		'_pl_trial_nights'   => array( 'label' => __( 'Home trial (nights)', 'plumbline-core' ), 'type' => 'number', 'desc' => __( 'Leave empty for standard 30-day returns.', 'plumbline-core' ) ),
		'_pl_best_for'       => array( 'label' => __( 'Best for', 'plumbline-core' ), 'type' => 'text', 'placeholder' => __( 'All-day focused work', 'plumbline-core' ) ),
		'_pl_badge'          => array( 'label' => __( 'Card badge', 'plumbline-core' ), 'type' => 'text', 'placeholder' => __( 'New, Editor’s pick…', 'plumbline-core' ) ),
		'_pl_illustration'   => array(
			'label'   => __( 'Fallback illustration', 'plumbline-core' ),
			'type'    => 'select',
			'desc'    => __( 'Shown when the product has no photo.', 'plumbline-core' ),
			'options' => array(
				''         => __( 'Automatic (from category)', 'plumbline-core' ),
				'chair'    => __( 'Chair', 'plumbline-core' ),
				'desk'     => __( 'Standing desk', 'plumbline-core' ),
				'arm'      => __( 'Monitor arm', 'plumbline-core' ),
				'keyboard' => __( 'Keyboard', 'plumbline-core' ),
				'mouse'    => __( 'Mouse', 'plumbline-core' ),
				'footrest' => __( 'Footrest', 'plumbline-core' ),
				'mat'      => __( 'Standing mat', 'plumbline-core' ),
				'lamp'     => __( 'Lamp', 'plumbline-core' ),
				'stand'    => __( 'Laptop stand', 'plumbline-core' ),
				'cushion'  => __( 'Cushion', 'plumbline-core' ),
			),
		),
	);
}

/**
 * Add "Ergonomics" tab to the product data panel.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function plumbline_core_product_data_tab( $tabs ) {
	$tabs['plumbline_ergonomics'] = array(
		'label'    => __( 'Ergonomics', 'plumbline-core' ),
		'target'   => 'plumbline_ergonomics_data',
		'class'    => array(),
		'priority' => 25,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'plumbline_core_product_data_tab' );

/**
 * Tab panel.
 */
function plumbline_core_product_data_panel() {
	echo '<div id="plumbline_ergonomics_data" class="panel woocommerce_options_panel hidden">';
	echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Ergonomic specs appear in the “Ergonomic specs” tab, product cards, the fit checker and the comparison table.', 'plumbline-core' ) . '</strong></p></div><div class="options_group">';
	foreach ( plumbline_core_fields() as $key => $field ) {
		$args = array(
			'id'          => $key,
			'label'       => $field['label'],
			'desc_tip'    => ! empty( $field['desc'] ),
			'description' => isset( $field['desc'] ) ? $field['desc'] : '',
			'placeholder' => isset( $field['placeholder'] ) ? $field['placeholder'] : '',
		);
		if ( 'select' === $field['type'] ) {
			$args['options'] = $field['options'];
			woocommerce_wp_select( $args );
		} else {
			$args['type'] = $field['type'];
			if ( 'number' === $field['type'] ) {
				$args['custom_attributes'] = array(
					'min'  => '0',
					'step' => '1',
				);
			}
			woocommerce_wp_text_input( $args );
		}
	}
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'plumbline_core_product_data_panel' );

/**
 * Save fields (nonce verified by WooCommerce before this hook fires).
 *
 * @param WC_Product $product Product.
 */
function plumbline_core_save_product_fields( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( plumbline_core_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = wp_unslash( $_POST[ $key ] );
		$value = 'number' === $field['type'] ? ( '' === $value ? '' : absint( $value ) ) : sanitize_text_field( $value );
		if ( '' === $value ) {
			$product->delete_meta_data( $key );
		} else {
			$product->update_meta_data( $key, $value );
		}
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'plumbline_core_save_product_fields' );

/**
 * Convert cm to feet/inches.
 *
 * @param int $cm Centimetres.
 * @return string
 */
function plumbline_core_cm_to_ft( $cm ) {
	$inches = round( $cm / 2.54 );
	return floor( $inches / 12 ) . '′' . ( $inches % 12 ) . '″';
}

/**
 * Display-ready spec rows for a product.
 *
 * @param int $product_id Product id.
 * @return array label => value
 */
function plumbline_core_spec_rows( $product_id ) {
	$m    = function ( $key ) use ( $product_id ) {
		return get_post_meta( $product_id, $key, true );
	};
	$rows = array();
	if ( $m( '_pl_fit_min_cm' ) && $m( '_pl_fit_max_cm' ) ) {
		$rows[ __( 'Designed for', 'plumbline-core' ) ] = sprintf( '%1$d–%2$d cm (%3$s–%4$s)', $m( '_pl_fit_min_cm' ), $m( '_pl_fit_max_cm' ), plumbline_core_cm_to_ft( $m( '_pl_fit_min_cm' ) ), plumbline_core_cm_to_ft( $m( '_pl_fit_max_cm' ) ) );
	}
	$simple = array(
		'_pl_height_range' => __( 'Height range', 'plumbline-core' ),
		'_pl_capacity'     => __( 'Weight capacity', 'plumbline-core' ),
		'_pl_adjustments'  => __( 'Adjustment points', 'plumbline-core' ),
		'_pl_dimensions'   => __( 'Dimensions', 'plumbline-core' ),
		'_pl_materials'    => __( 'Materials', 'plumbline-core' ),
	);
	foreach ( $simple as $key => $label ) {
		if ( '' !== (string) $m( $key ) ) {
			$rows[ $label ] = $m( $key );
		}
	}
	if ( $m( '_pl_assembly_min' ) ) {
		/* translators: %d minutes */
		$rows[ __( 'Assembly', 'plumbline-core' ) ] = sprintf( __( 'About %d minutes, tools included', 'plumbline-core' ), $m( '_pl_assembly_min' ) );
	}
	if ( $m( '_pl_warranty_years' ) ) {
		/* translators: %d years */
		$rows[ __( 'Warranty', 'plumbline-core' ) ] = sprintf( _n( '%d year', '%d years', (int) $m( '_pl_warranty_years' ), 'plumbline-core' ), $m( '_pl_warranty_years' ) );
	}
	if ( $m( '_pl_trial_nights' ) ) {
		/* translators: %d nights */
		$rows[ __( 'Home trial', 'plumbline-core' ) ] = sprintf( __( '%d nights, free pickup', 'plumbline-core' ), $m( '_pl_trial_nights' ) );
	}
	if ( $m( '_pl_best_for' ) ) {
		$rows[ __( 'Best for', 'plumbline-core' ) ] = $m( '_pl_best_for' );
	}
	return apply_filters( 'plumbline_core_spec_rows', $rows, $product_id );
}

/**
 * Front-end "Ergonomic specs" tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function plumbline_core_specs_tab( $tabs ) {
	global $product;
	if ( $product && plumbline_core_spec_rows( $product->get_id() ) ) {
		$tabs['plumbline_specs'] = array(
			'title'    => __( 'Ergonomic specs', 'plumbline-core' ),
			'priority' => 15,
			'callback' => 'plumbline_core_specs_tab_content',
		);
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'plumbline_core_specs_tab' );

/**
 * Specs tab content.
 */
function plumbline_core_specs_tab_content() {
	global $product;
	echo '<h2>' . esc_html__( 'Ergonomic specs', 'plumbline-core' ) . '</h2><table class="spec-table"><tbody>';
	foreach ( plumbline_core_spec_rows( $product->get_id() ) as $label => $value ) {
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p class="muted">' . sprintf(
		/* translators: %s: link */
		esc_html__( 'Unsure how these numbers apply to you? %s', 'plumbline-core' ),
		'<a href="' . esc_url( plumbline_core_page_url( 'booking' ) ) . '">' . esc_html__( 'Book a free fit session.', 'plumbline-core' ) . '</a>'
	) . '</p>';
}

/**
 * Admin products list: fit range column.
 *
 * @param array $cols Columns.
 * @return array
 */
function plumbline_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'price' === $key ) {
			$new['pl_fit'] = __( 'Fit range', 'plumbline-core' );
		}
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'plumbline_core_product_columns', 20 );

/**
 * Column content.
 *
 * @param string $col     Column.
 * @param int    $post_id Product.
 */
function plumbline_core_product_column_content( $col, $post_id ) {
	if ( 'pl_fit' !== $col ) {
		return;
	}
	$min = get_post_meta( $post_id, '_pl_fit_min_cm', true );
	$max = get_post_meta( $post_id, '_pl_fit_max_cm', true );
	echo ( $min && $max ) ? esc_html( $min . '–' . $max . ' cm' ) : '<span aria-hidden="true">—</span>';
}
add_action( 'manage_product_posts_custom_column', 'plumbline_core_product_column_content', 10, 2 );
