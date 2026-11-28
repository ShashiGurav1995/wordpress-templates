<?php
/**
 * Admin product management: a "Kit specs" tab in Product data and a "Kit" list column.
 *
 * @package BenchwrenCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions.
 *
 * @return array key => [label, type, description]
 */
function benchwren_core_kit_fields() {
	return array(
		'_bw_designer'      => array( __( 'Designed by (studio)', 'benchwren-core' ), 'text', __( 'Shown above the product title and on cards.', 'benchwren-core' ) ),
		'_bw_build_hours'   => array( __( 'Build time (hours)', 'benchwren-core' ), 'number', __( 'Typical time for a first-timer. Powers the build-time filter.', 'benchwren-core' ) ),
		'_bw_pieces'        => array( __( 'Piece count', 'benchwren-core' ), 'number', '' ),
		'_bw_age'           => array( __( 'Recommended age', 'benchwren-core' ), 'text', __( 'For example 14+', 'benchwren-core' ) ),
		'_bw_finished_size' => array( __( 'Finished size', 'benchwren-core' ), 'text', __( 'For example 28 × 24 × 24 cm', 'benchwren-core' ) ),
		'_bw_in_box'        => array( __( 'In the box (one per line)', 'benchwren-core' ), 'textarea', '' ),
		'_bw_tools_needed'  => array( __( 'You will also need (one per line)', 'benchwren-core' ), 'textarea', '' ),
		'_bw_build_along'   => array( __( 'Includes a free build-along session', 'benchwren-core' ), 'checkbox', '' ),
	);
}

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function benchwren_core_product_tab( $tabs ) {
	$tabs['bw_kit'] = array(
		'label'    => __( 'Kit specs', 'benchwren-core' ),
		'target'   => 'bw_kit_data',
		'class'    => array(),
		'priority' => 21,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'benchwren_core_product_tab' );

/**
 * Render the panel.
 */
function benchwren_core_product_panel() {
	global $post;
	echo '<div id="bw_kit_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	foreach ( benchwren_core_kit_fields() as $key => $f ) {
		$value = get_post_meta( $post->ID, $key, true );
		$args  = array(
			'id'          => $key,
			'label'       => $f[0],
			'value'       => $value,
			'description' => $f[2],
			'desc_tip'    => (bool) $f[2],
		);
		switch ( $f[1] ) {
			case 'textarea':
				$args['rows']  = 5;
				$args['style'] = 'height:7em';
				woocommerce_wp_textarea_input( $args );
				break;
			case 'checkbox':
				$args['cbvalue'] = 'yes';
				woocommerce_wp_checkbox( $args );
				break;
			case 'number':
				$args['type']              = 'number';
				$args['custom_attributes'] = array(
					'min'  => '0',
					'step' => '_bw_build_hours' === $key ? '0.5' : '1',
				);
				woocommerce_wp_text_input( $args );
				break;
			default:
				woocommerce_wp_text_input( $args );
		}
	}
	echo '</div><p class="form-field" style="color:#646970">' . esc_html__( 'Set the skill level in the “Skill levels” box in the sidebar.', 'benchwren-core' ) . '</p></div>';
}
add_action( 'woocommerce_product_data_panels', 'benchwren_core_product_panel' );

/**
 * Save the fields.
 *
 * @param WC_Product $product Product.
 */
function benchwren_core_save_product_fields( $product ) {
	// Nonce is verified by WooCommerce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( benchwren_core_kit_fields() as $key => $f ) {
		switch ( $f[1] ) {
			case 'checkbox':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
				break;
			case 'textarea':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
				break;
			case 'number':
				$val = isset( $_POST[ $key ] ) ? wc_format_decimal( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				if ( '' === $val ) {
					$product->delete_meta_data( $key );
				} else {
					$product->update_meta_data( $key, max( 0, (float) $val ) );
				}
				break;
			default:
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'benchwren_core_save_product_fields' );

/**
 * "Kit" column in the products list.
 *
 * @param array $cols Columns.
 * @return array
 */
function benchwren_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'price' === $k ) {
			$new['bw_kit'] = __( 'Kit', 'benchwren-core' );
		}
	}
	if ( ! isset( $new['bw_kit'] ) ) {
		$new['bw_kit'] = __( 'Kit', 'benchwren-core' );
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'benchwren_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function benchwren_core_product_column( $col, $post_id ) {
	if ( 'bw_kit' !== $col ) {
		return;
	}
	$bits  = array();
	$hours = (float) get_post_meta( $post_id, '_bw_build_hours', true );
	$parts = (int) get_post_meta( $post_id, '_bw_pieces', true );
	if ( $hours ) {
		/* translators: %s: hours */
		$bits[] = sprintf( __( '%s h', 'benchwren-core' ), number_format_i18n( $hours, floor( $hours ) == $hours ? 0 : 1 ) ); // phpcs:ignore Universal.Operators.StrictComparisons
	}
	if ( $parts ) {
		/* translators: %s: pieces */
		$bits[] = sprintf( __( '%s pcs', 'benchwren-core' ), number_format_i18n( $parts ) );
	}
	if ( 'yes' === get_post_meta( $post_id, '_bw_build_along', true ) ) {
		$bits[] = __( 'build-along', 'benchwren-core' );
	}
	echo $bits ? esc_html( implode( ' · ', $bits ) ) : '<span aria-hidden="true">–</span>';
}
add_action( 'manage_product_posts_custom_column', 'benchwren_core_product_column', 10, 2 );

/**
 * Filter products list by skill level.
 */
function benchwren_core_skill_admin_filter() {
	global $typenow;
	if ( 'product' !== $typenow || ! taxonomy_exists( 'bw_skill' ) ) {
		return;
	}
	wp_dropdown_categories(
		array(
			'show_option_all' => __( 'All skill levels', 'benchwren-core' ),
			'taxonomy'        => 'bw_skill',
			'name'            => 'bw_skill',
			'value_field'     => 'slug',
			'selected'        => isset( $_GET['bw_skill'] ) ? sanitize_title( wp_unslash( $_GET['bw_skill'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
			'hide_empty'      => false,
		)
	);
}
add_action( 'restrict_manage_posts', 'benchwren_core_skill_admin_filter', 20 );
