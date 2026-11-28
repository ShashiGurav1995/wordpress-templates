<?php
/**
 * Admin product management: a "Refill specs" tab in Product data and a "Refill" list column.
 *
 * @package BrimloopCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product formats (shared with the theme's format filter).
 *
 * @return array slug => label
 */
function brimloop_core_formats() {
	return apply_filters(
		'brimloop_core_formats',
		array(
			'spray'       => __( 'Ready-to-use spray', 'brimloop-core' ),
			'liquid'      => __( 'Ready-to-use liquid', 'brimloop-core' ),
			'concentrate' => __( 'Refill concentrate', 'brimloop-core' ),
			'tablet'      => __( 'Dissolving tablets', 'brimloop-core' ),
			'powder'      => __( 'Powder', 'brimloop-core' ),
			'bar'         => __( 'Solid bar', 'brimloop-core' ),
			'tool'        => __( 'Tool or accessory', 'brimloop-core' ),
			'kit'         => __( 'Starter kit', 'brimloop-core' ),
		)
	);
}

/**
 * Field definitions.
 *
 * @return array key => [label, type, description]
 */
function brimloop_core_refill_fields() {
	return array(
		'_bl_badge'          => array( __( 'Card badge', 'brimloop-core' ), 'text', __( 'Short label on product cards, for example Best seller, New or Refill ready.', 'brimloop-core' ) ),
		'_bl_format'         => array( __( 'Format', 'brimloop-core' ), 'select', __( 'Powers the format filter in the shop.', 'brimloop-core' ) ),
		'_bl_size'           => array( __( 'Size', 'brimloop-core' ), 'text', __( 'For example 16 fl oz / 473 ml', 'brimloop-core' ) ),
		'_bl_makes'          => array( __( 'Refills per pack', 'brimloop-core' ), 'number', __( 'How many full bottles one pack makes (for pouches, concentrates and tablets).', 'brimloop-core' ) ),
		'_bl_plastic_saved'  => array( __( 'Plastic saved per pack (g)', 'brimloop-core' ), 'number', __( 'Grams of single-use plastic avoided compared with buying new bottles. Only enter figures you can support.', 'brimloop-core' ) ),
		'_bl_surfaces'       => array( __( 'Works on (one per line)', 'brimloop-core' ), 'textarea', '' ),
		'_bl_ingredients'    => array( __( 'Key ingredients (one per line)', 'brimloop-core' ), 'textarea', '' ),
		'_bl_refillable'     => array( __( 'Refill subscription available', 'brimloop-core' ), 'checkbox', '' ),
	);
}

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function brimloop_core_product_tab( $tabs ) {
	$tabs['bl_refill'] = array(
		'label'    => __( 'Refill specs', 'brimloop-core' ),
		'target'   => 'bl_refill_data',
		'class'    => array(),
		'priority' => 21,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'brimloop_core_product_tab' );

/**
 * Render the panel.
 */
function brimloop_core_product_panel() {
	global $post;
	echo '<div id="bl_refill_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	foreach ( brimloop_core_refill_fields() as $key => $f ) {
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
			case 'select':
				$args['options'] = array( '' => __( '— Choose —', 'brimloop-core' ) ) + brimloop_core_formats();
				woocommerce_wp_select( $args );
				break;
			case 'number':
				$args['type']              = 'number';
				$args['custom_attributes'] = array(
					'min'  => '0',
					'step' => '1',
				);
				woocommerce_wp_text_input( $args );
				break;
			default:
				woocommerce_wp_text_input( $args );
		}
	}
	echo '</div><p class="form-field" style="color:#646970">' . esc_html__( 'Set the scent in the “Scents” box in the sidebar.', 'brimloop-core' ) . '</p></div>';
}
add_action( 'woocommerce_product_data_panels', 'brimloop_core_product_panel' );

/**
 * Save the fields.
 *
 * @param WC_Product $product Product.
 */
function brimloop_core_save_product_fields( $product ) {
	// Nonce is verified by WooCommerce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( brimloop_core_refill_fields() as $key => $f ) {
		switch ( $f[1] ) {
			case 'checkbox':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
				break;
			case 'textarea':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
				break;
			case 'select':
				$val = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : '';
				$product->update_meta_data( $key, isset( brimloop_core_formats()[ $val ] ) ? $val : '' );
				break;
			case 'number':
				$val = isset( $_POST[ $key ] ) ? wc_format_decimal( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				if ( '' === $val ) {
					$product->delete_meta_data( $key );
				} else {
					$product->update_meta_data( $key, max( 0, (int) $val ) );
				}
				break;
			default:
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'brimloop_core_save_product_fields' );

/**
 * "Refill" column in the products list.
 *
 * @param array $cols Columns.
 * @return array
 */
function brimloop_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'price' === $k ) {
			$new['bl_refill'] = __( 'Refill', 'brimloop-core' );
		}
	}
	if ( ! isset( $new['bl_refill'] ) ) {
		$new['bl_refill'] = __( 'Refill', 'brimloop-core' );
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'brimloop_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function brimloop_core_product_column( $col, $post_id ) {
	if ( 'bl_refill' !== $col ) {
		return;
	}
	$bits    = array();
	$formats = brimloop_core_formats();
	$format  = get_post_meta( $post_id, '_bl_format', true );
	$makes   = (int) get_post_meta( $post_id, '_bl_makes', true );
	if ( $format && isset( $formats[ $format ] ) ) {
		$bits[] = $formats[ $format ];
	}
	if ( $makes ) {
		/* translators: %s: number of bottles */
		$bits[] = sprintf( _n( 'makes %s bottle', 'makes %s bottles', $makes, 'brimloop-core' ), number_format_i18n( $makes ) );
	}
	if ( 'yes' === get_post_meta( $post_id, '_bl_refillable', true ) ) {
		$bits[] = __( 'subscribable', 'brimloop-core' );
	}
	echo $bits ? esc_html( implode( ' · ', $bits ) ) : '<span aria-hidden="true">–</span>';
}
add_action( 'manage_product_posts_custom_column', 'brimloop_core_product_column', 10, 2 );

/**
 * Filter products list by scent.
 */
function brimloop_core_scent_admin_filter() {
	global $typenow;
	if ( 'product' !== $typenow || ! taxonomy_exists( 'bl_scent' ) ) {
		return;
	}
	wp_dropdown_categories(
		array(
			'show_option_all' => __( 'All scents', 'brimloop-core' ),
			'taxonomy'        => 'bl_scent',
			'name'            => 'bl_scent',
			'value_field'     => 'slug',
			'selected'        => isset( $_GET['bl_scent'] ) ? sanitize_title( wp_unslash( $_GET['bl_scent'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
			'hide_empty'      => false,
		)
	);
}
add_action( 'restrict_manage_posts', 'brimloop_core_scent_admin_filter', 20 );
