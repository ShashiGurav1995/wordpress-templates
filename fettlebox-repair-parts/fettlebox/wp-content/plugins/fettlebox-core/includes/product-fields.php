<?php
/**
 * Admin product management: the "Part specs" tab in Product data, list columns
 * and filters.
 *
 * All values are plain post meta, so the WooCommerce CSV importer can fill them
 * with "Meta: _fb_models" style columns.
 *
 * @package FettleboxCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions.
 *
 * @return array<string,array>
 */
function fettlebox_core_part_fields() {
	return array(
		'_fb_oem_part'       => array(
			'type'  => 'text',
			'label' => __( 'OEM part number', 'fettlebox-core' ),
			'desc'  => __( 'The manufacturer number printed on the part. Shown on the product page and searchable.', 'fettlebox-core' ),
		),
		'_fb_replaces'       => array(
			'type'  => 'textarea',
			'label' => __( 'Replaces part numbers', 'fettlebox-core' ),
			'desc'  => __( 'Older or cross-reference numbers this part supersedes. One per line or comma separated. Searchable.', 'fettlebox-core' ),
		),
		'_fb_models'         => array(
			'type'  => 'textarea',
			'label' => __( 'Fits model numbers', 'fettlebox-core' ),
			'desc'  => __( 'Every appliance model this part is confirmed to fit. One per line. Powers the fit checker, "Fits my model" filter and /parts-for/{model}/ pages.', 'fettlebox-core' ),
		),
		'_fb_universal'      => array(
			'type'  => 'checkbox',
			'label' => __( 'Universal fit', 'fettlebox-core' ),
			'desc'  => __( 'Fits most models (tools, universal valves). The fit checker will say "Universal".', 'fettlebox-core' ),
		),
		'_fb_kind'           => array(
			'type'    => 'select',
			'label'   => __( 'Part kind', 'fettlebox-core' ),
			'options' => fettlebox_core_part_kinds(),
		),
		'_fb_difficulty'     => array(
			'type'    => 'select',
			'label'   => __( 'Repair difficulty', 'fettlebox-core' ),
			'options' => fettlebox_core_difficulties(),
		),
		'_fb_minutes'        => array(
			'type'  => 'number',
			'label' => __( 'Typical fix time (minutes)', 'fettlebox-core' ),
		),
		'_fb_warranty'       => array(
			'type'  => 'number',
			'label' => __( 'Warranty (months)', 'fettlebox-core' ),
		),
		'_fb_tools'          => array(
			'type'  => 'textarea',
			'label' => __( 'Tools needed', 'fettlebox-core' ),
			'desc'  => __( 'One per line.', 'fettlebox-core' ),
		),
		'_fb_steps'          => array(
			'type'  => 'textarea',
			'label' => __( 'Install steps', 'fettlebox-core' ),
			'desc'  => __( 'One step per line. Shown in the "Install guide" tab and linked from order emails.', 'fettlebox-core' ),
		),
		'_fb_safety'         => array(
			'type'  => 'text',
			'label' => __( 'Safety note', 'fettlebox-core' ),
		),
		'_fb_video'          => array(
			'type'  => 'url',
			'label' => __( 'Repair video URL', 'fettlebox-core' ),
		),
		'_fb_replace_months' => array(
			'type'  => 'number',
			'label' => __( 'Replace every (months)', 'fettlebox-core' ),
			'desc'  => __( 'For consumables such as filters. Customers can ask for a reminder at checkout. Leave empty for normal parts.', 'fettlebox-core' ),
		),
		'_fb_saved_kg'       => array(
			'type'  => 'number',
			'label' => __( 'Landfill saved per repair (kg)', 'fettlebox-core' ),
			'desc'  => __( 'Rough weight of the appliance a successful repair keeps in use. Feeds the impact counter.', 'fettlebox-core' ),
		),
	);
}

/**
 * Product data tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function fettlebox_core_product_tab( $tabs ) {
	$tabs['fettlebox_specs'] = array(
		'label'    => __( 'Part specs', 'fettlebox-core' ),
		'target'   => 'fettlebox_specs_panel',
		'class'    => array(),
		'priority' => 15,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'fettlebox_core_product_tab' );

/**
 * Product data panel.
 */
function fettlebox_core_product_panel() {
	global $post;
	echo '<div id="fettlebox_specs_panel" class="panel woocommerce_options_panel hidden">';
	echo '<div class="options_group">';
	foreach ( fettlebox_core_part_fields() as $key => $f ) {
		$value = get_post_meta( $post->ID, $key, true );
		$args  = array(
			'id'          => $key,
			'label'       => $f['label'],
			'value'       => $value,
			'desc_tip'    => ! empty( $f['desc'] ),
			'description' => isset( $f['desc'] ) ? $f['desc'] : '',
		);
		switch ( $f['type'] ) {
			case 'textarea':
				$args['rows']  = 4;
				$args['style'] = 'min-height:84px';
				woocommerce_wp_textarea_input( $args );
				break;
			case 'select':
				$args['options'] = array( '' => __( '— Choose —', 'fettlebox-core' ) ) + $f['options'];
				woocommerce_wp_select( $args );
				break;
			case 'checkbox':
				$args['cbvalue'] = 'yes';
				woocommerce_wp_checkbox( $args );
				break;
			case 'number':
				$args['type']              = 'number';
				$args['custom_attributes'] = array(
					'min'  => '0',
					'step' => '_fb_saved_kg' === $key ? '0.1' : '1',
				);
				woocommerce_wp_text_input( $args );
				break;
			default:
				$args['type'] = 'url' === $f['type'] ? 'url' : 'text';
				woocommerce_wp_text_input( $args );
		}
		if ( '_fb_kind' === $key || '_fb_minutes' === $key ) {
			echo '</div><div class="options_group">';
		}
	}
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'fettlebox_core_product_panel' );

/**
 * Save the fields (nonce is verified by WooCommerce before this action fires).
 *
 * @param WC_Product $product Product.
 */
function fettlebox_core_save_product_fields( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( fettlebox_core_part_fields() as $key => $f ) {
		if ( 'checkbox' === $f['type'] ) {
			$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
			continue;
		}
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		switch ( $f['type'] ) {
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'number':
				$value = '' === $raw ? '' : (string) max( 0, (float) $raw );
				break;
			case 'url':
				$value = esc_url_raw( $raw );
				break;
			case 'select':
				$value = array_key_exists( $raw, $f['options'] ) ? sanitize_key( $raw ) : '';
				break;
			default:
				$value = sanitize_text_field( $raw );
		}
		$product->update_meta_data( $key, $value );
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'fettlebox_core_save_product_fields' );

/**
 * Keep the normalised search indexes in step with the fields, however the
 * product is saved (admin, REST, CSV import, setup).
 *
 * @param WC_Product $product Product.
 */
function fettlebox_core_apply_indexes( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$models = array();
	foreach ( fettlebox_core_split_list( $product->get_meta( '_fb_models' ) ) as $m ) {
		$n = fettlebox_core_normalize( $m );
		if ( '' !== $n ) {
			$models[ $n ] = $n;
		}
	}
	$parts = array();
	$nums  = array_merge( array( $product->get_meta( '_fb_oem_part' ), $product->get_sku( 'edit' ) ), fettlebox_core_split_list( $product->get_meta( '_fb_replaces' ) ) );
	foreach ( $nums as $p ) {
		$n = fettlebox_core_normalize( $p );
		if ( '' !== $n ) {
			$parts[ $n ] = $n;
		}
	}
	$product->update_meta_data( '_fb_fit_index', $models ? '|' . implode( '|', $models ) . '|' : '' );
	$product->update_meta_data( '_fb_part_index', $parts ? '|' . implode( '|', $parts ) . '|' : '' );
	delete_transient( 'fettlebox_core_model_registry' );
}
add_action( 'woocommerce_before_product_object_save', 'fettlebox_core_apply_indexes' );

/**
 * Read all part specs for a product in one go.
 *
 * @param int $product_id Product ID.
 * @return array
 */
function fettlebox_core_specs( $product_id ) {
	$kinds = fettlebox_core_part_kinds();
	$diffs = fettlebox_core_difficulties();
	$kind  = (string) get_post_meta( $product_id, '_fb_kind', true );
	$diff  = (string) get_post_meta( $product_id, '_fb_difficulty', true );
	return array(
		'oem'            => (string) get_post_meta( $product_id, '_fb_oem_part', true ),
		'replaces'       => fettlebox_core_split_list( get_post_meta( $product_id, '_fb_replaces', true ) ),
		'models'         => fettlebox_core_split_list( get_post_meta( $product_id, '_fb_models', true ) ),
		'universal'      => 'yes' === get_post_meta( $product_id, '_fb_universal', true ),
		'kind'           => $kind,
		'kind_label'     => isset( $kinds[ $kind ] ) ? $kinds[ $kind ] : '',
		'difficulty'     => (int) $diff,
		'difficulty_lbl' => isset( $diffs[ $diff ] ) ? $diffs[ $diff ] : '',
		'minutes'        => (int) get_post_meta( $product_id, '_fb_minutes', true ),
		'warranty'       => (int) get_post_meta( $product_id, '_fb_warranty', true ),
		'tools'          => array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', (string) get_post_meta( $product_id, '_fb_tools', true ) ) ) ),
		'steps'          => array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', (string) get_post_meta( $product_id, '_fb_steps', true ) ) ) ),
		'safety'         => (string) get_post_meta( $product_id, '_fb_safety', true ),
		'video'          => (string) get_post_meta( $product_id, '_fb_video', true ),
		'replace_months' => (int) get_post_meta( $product_id, '_fb_replace_months', true ),
		'saved_kg'       => (float) get_post_meta( $product_id, '_fb_saved_kg', true ),
	);
}

/**
 * Admin product list columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function fettlebox_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'name' === $k ) {
			$new['fb_part'] = __( 'Part #', 'fettlebox-core' );
			$new['fb_fits'] = __( 'Fits', 'fettlebox-core' );
		}
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'fettlebox_core_product_columns', 20 );

/**
 * Column output.
 *
 * @param string $col     Column.
 * @param int    $post_id Product ID.
 */
function fettlebox_core_product_column( $col, $post_id ) {
	if ( 'fb_part' === $col ) {
		$oem = get_post_meta( $post_id, '_fb_oem_part', true );
		$k   = get_post_meta( $post_id, '_fb_kind', true );
		echo $oem ? '<code>' . esc_html( $oem ) . '</code>' : '<span aria-hidden="true">—</span>';
		if ( $k ) {
			$kinds = fettlebox_core_part_kinds();
			echo '<br><small>' . esc_html( isset( $kinds[ $k ] ) ? $kinds[ $k ] : $k ) . '</small>';
		}
	} elseif ( 'fb_fits' === $col ) {
		if ( 'yes' === get_post_meta( $post_id, '_fb_universal', true ) ) {
			esc_html_e( 'Universal', 'fettlebox-core' );
			return;
		}
		$models = fettlebox_core_split_list( get_post_meta( $post_id, '_fb_models', true ) );
		if ( ! $models ) {
			echo '<span style="color:#b32d2e">' . esc_html__( 'No models', 'fettlebox-core' ) . '</span>';
			return;
		}
		echo esc_html( implode( ', ', array_slice( $models, 0, 3 ) ) );
		if ( count( $models ) > 3 ) {
			/* translators: %d: number of extra models */
			echo ' <small>' . esc_html( sprintf( __( '+%d more', 'fettlebox-core' ), count( $models ) - 3 ) ) . '</small>';
		}
	}
}
add_action( 'manage_product_posts_custom_column', 'fettlebox_core_product_column', 10, 2 );

/**
 * Brand and part-type dropdowns on the product list.
 */
function fettlebox_core_admin_filters() {
	global $typenow;
	if ( 'product' !== $typenow ) {
		return;
	}
	foreach ( array( 'fb_brand', 'fb_part_type' ) as $tax ) {
		$t = get_taxonomy( $tax );
		if ( ! $t ) {
			continue;
		}
		wp_dropdown_categories(
			array(
				'show_option_all' => $t->labels->all_items,
				'taxonomy'        => $tax,
				'name'            => $tax,
				'value_field'     => 'slug',
				'selected'        => isset( $_GET[ $tax ] ) ? sanitize_title( wp_unslash( $_GET[ $tax ] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
				'hide_empty'      => false,
				'hide_if_empty'   => true,
			)
		);
	}
}
add_action( 'restrict_manage_posts', 'fettlebox_core_admin_filters', 20 );
