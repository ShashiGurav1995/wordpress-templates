<?php
/**
 * Admin product management: a "Case specs" tab in Product data and a "Case" list column.
 *
 * @package CoverloreCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product styles (shared with the theme's style filter).
 *
 * @return array slug => label
 */
function coverlore_core_styles() {
	return apply_filters(
		'coverlore_core_styles',
		array(
			'slim'     => __( 'Slim case', 'coverlore-core' ),
			'everyday' => __( 'Everyday protection', 'coverlore-core' ),
			'rugged'   => __( 'Rugged case', 'coverlore-core' ),
			'clear'    => __( 'Clear case', 'coverlore-core' ),
			'wallet'   => __( 'Wallet or folio', 'coverlore-core' ),
			'strap'    => __( 'Strap or charm', 'coverlore-core' ),
			'power'    => __( 'Charger or MagSafe', 'coverlore-core' ),
			'screen'   => __( 'Screen protector', 'coverlore-core' ),
			'bundle'   => __( 'Bundle', 'coverlore-core' ),
		)
	);
}

/**
 * Field definitions.
 *
 * @return array key => [label, type, description]
 */
function coverlore_core_case_fields() {
	return array(
		'_cl_badge'     => array( __( 'Card badge', 'coverlore-core' ), 'text', __( 'Short label on product cards, for example Best seller, New or Make it yours.', 'coverlore-core' ) ),
		'_cl_style'     => array( __( 'Style', 'coverlore-core' ), 'select', __( 'Powers the style filter in the shop.', 'coverlore-core' ) ),
		'_cl_finish'    => array( __( 'Colour and finish', 'coverlore-core' ), 'text', __( 'For example Buttercream, soft-touch matte.', 'coverlore-core' ) ),
		'_cl_drop'      => array( __( 'Drop protection (ft)', 'coverlore-core' ), 'number', __( 'Height the case has been drop-tested to. Leave empty for accessories. Only enter figures your testing supports.', 'coverlore-core' ) ),
		'_cl_recycled'  => array( __( 'Recycled content (%)', 'coverlore-core' ), 'number', __( 'Share of recycled or plant-based material by weight. Only enter figures your supplier can document.', 'coverlore-core' ) ),
		'_cl_features'  => array( __( 'Features (one per line)', 'coverlore-core' ), 'textarea', '' ),
		'_cl_materials' => array( __( 'Materials (one per line)', 'coverlore-core' ), 'textarea', '' ),
		'_cl_custom'    => array( __( 'Can be personalised (name, initials or photo)', 'coverlore-core' ), 'checkbox', '' ),
	);
}

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function coverlore_core_product_tab( $tabs ) {
	$tabs['cl_case'] = array(
		'label'    => __( 'Case specs', 'coverlore-core' ),
		'target'   => 'cl_case_data',
		'class'    => array(),
		'priority' => 21,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'coverlore_core_product_tab' );

/**
 * Render the panel.
 */
function coverlore_core_product_panel() {
	global $post;
	echo '<div id="cl_case_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	foreach ( coverlore_core_case_fields() as $key => $f ) {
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
				$args['options'] = array( '' => __( '— Choose —', 'coverlore-core' ) ) + coverlore_core_styles();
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
	echo '</div><p class="form-field" style="color:#646970">' . esc_html__( 'Set the device in the “Devices” box in the sidebar.', 'coverlore-core' ) . '</p></div>';
}
add_action( 'woocommerce_product_data_panels', 'coverlore_core_product_panel' );

/**
 * Save the fields.
 *
 * @param WC_Product $product Product.
 */
function coverlore_core_save_product_fields( $product ) {
	// Nonce is verified by WooCommerce before this hook fires.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( coverlore_core_case_fields() as $key => $f ) {
		switch ( $f[1] ) {
			case 'checkbox':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
				break;
			case 'textarea':
				$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
				break;
			case 'select':
				$val = isset( $_POST[ $key ] ) ? sanitize_key( wp_unslash( $_POST[ $key ] ) ) : '';
				$product->update_meta_data( $key, isset( coverlore_core_styles()[ $val ] ) ? $val : '' );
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
add_action( 'woocommerce_admin_process_product_object', 'coverlore_core_save_product_fields' );

/**
 * "Case" column in the products list.
 *
 * @param array $cols Columns.
 * @return array
 */
function coverlore_core_product_columns( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'price' === $k ) {
			$new['cl_case'] = __( 'Case', 'coverlore-core' );
		}
	}
	if ( ! isset( $new['cl_case'] ) ) {
		$new['cl_case'] = __( 'Case', 'coverlore-core' );
	}
	return $new;
}
add_filter( 'manage_edit-product_columns', 'coverlore_core_product_columns', 20 );

/**
 * Render the column.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function coverlore_core_product_column( $col, $post_id ) {
	if ( 'cl_case' !== $col ) {
		return;
	}
	$bits    = array();
	$styles = coverlore_core_styles();
	$style  = get_post_meta( $post_id, '_cl_style', true );
	$drop   = (int) get_post_meta( $post_id, '_cl_drop', true );
	if ( $style && isset( $styles[ $style ] ) ) {
		$bits[] = $styles[ $style ];
	}
	if ( $drop ) {
		/* translators: %s: drop height in feet */
		$bits[] = sprintf( __( '%s ft drop', 'coverlore-core' ), number_format_i18n( $drop ) );
	}
	if ( 'yes' === get_post_meta( $post_id, '_cl_custom', true ) ) {
		$bits[] = __( 'personalisable', 'coverlore-core' );
	}
	echo $bits ? esc_html( implode( ' · ', $bits ) ) : '<span aria-hidden="true">–</span>';
}
add_action( 'manage_product_posts_custom_column', 'coverlore_core_product_column', 10, 2 );

/**
 * Filter products list by device.
 */
function coverlore_core_device_admin_filter() {
	global $typenow;
	if ( 'product' !== $typenow || ! taxonomy_exists( 'cl_device' ) ) {
		return;
	}
	wp_dropdown_categories(
		array(
			'show_option_all' => __( 'All devices', 'coverlore-core' ),
			'taxonomy'        => 'cl_device',
			'name'            => 'cl_device',
			'value_field'     => 'slug',
			'selected'        => isset( $_GET['cl_device'] ) ? sanitize_title( wp_unslash( $_GET['cl_device'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
			'hide_empty'      => false,
		)
	);
}
add_action( 'restrict_manage_posts', 'coverlore_core_device_admin_filter', 20 );
