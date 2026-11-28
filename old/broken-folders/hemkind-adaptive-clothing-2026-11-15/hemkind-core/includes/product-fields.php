<?php
/**
 * "Adaptive details" product data panel, front-end tab and loop badge.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions: meta key => [label, type, description].
 *
 * @return array
 */
function hemkind_core_fields() {
	return array(
		'_hk_badge'        => array( __( 'Card badge', 'hemkind-core' ), 'text', __( 'Short label on product cards, e.g. “Best seller”, “New”, “Seated fit”.', 'hemkind-core' ) ),
		'_hk_ease'         => array( __( 'Dressing-ease score', 'hemkind-core' ), 'select', __( '1 = still needs effort, 5 = very easy to put on and take off.', 'hemkind-core' ) ),
		'_hk_seated'       => array( __( 'Cut for seated wear', 'hemkind-core' ), 'checkbox', __( 'Higher back rise, no back pockets/rivets, wheelchair-tested.', 'hemkind-core' ) ),
		'_hk_one_hand'     => array( __( 'One-handed fastening', 'hemkind-core' ), 'checkbox', __( 'Can be fastened and unfastened using one hand.', 'hemkind-core' ) ),
		'_hk_ot_reviewed'  => array( __( 'Reviewed by an occupational therapist', 'hemkind-core' ), 'checkbox', __( 'Only tick if a qualified OT has reviewed this design.', 'hemkind-core' ) ),
		'_hk_closure_note' => array( __( 'Closure details', 'hemkind-core' ), 'text', __( 'E.g. “Hidden magnets behind every button, 6 pairs”.', 'hemkind-core' ) ),
		'_hk_sensory'      => array( __( 'Sensory notes', 'hemkind-core' ), 'text', __( 'E.g. “Printed label, flat-lock seams, brushed cotton”.', 'hemkind-core' ) ),
		'_hk_care'         => array( __( 'Care', 'hemkind-core' ), 'text', __( 'E.g. “Machine wash 30°C, close magnets before washing”.', 'hemkind-core' ) ),
		'_hk_dressing_tip' => array( __( 'How to put it on (one step per line)', 'hemkind-core' ), 'textarea', __( 'Shown as numbered steps in the “Adaptive design” tab.', 'hemkind-core' ) ),
	);
}

/**
 * Normalised adaptive details for a product (used by the theme too).
 *
 * @param int $product_id Product ID.
 * @return array
 */
function hemkind_core_get_details( $product_id ) {
	$get = function ( $key ) use ( $product_id ) {
		return get_post_meta( $product_id, $key, true );
	};
	$tip = (string) $get( '_hk_dressing_tip' );
	return array(
		'badge'       => (string) $get( '_hk_badge' ),
		'ease'        => min( 5, absint( $get( '_hk_ease' ) ) ),
		'seated'      => 'yes' === $get( '_hk_seated' ),
		'one_hand'    => 'yes' === $get( '_hk_one_hand' ),
		'ot_reviewed' => 'yes' === $get( '_hk_ot_reviewed' ),
		'closure'     => (string) $get( '_hk_closure_note' ),
		'sensory'     => (string) $get( '_hk_sensory' ),
		'care'        => (string) $get( '_hk_care' ),
		'steps'       => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $tip ) ) ) ),
	);
}

/**
 * Add the "Adaptive details" tab to the product data box.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function hemkind_core_product_data_tab( $tabs ) {
	$tabs['hemkind_adaptive'] = array(
		'label'    => __( 'Adaptive details', 'hemkind-core' ),
		'target'   => 'hemkind_adaptive_data',
		'class'    => array(),
		'priority' => 25,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'hemkind_core_product_data_tab' );

/**
 * Render the panel.
 */
function hemkind_core_product_data_panel() {
	echo '<div id="hemkind_adaptive_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	foreach ( hemkind_core_fields() as $key => $field ) {
		$args = array(
			'id'          => $key,
			'label'       => $field[0],
			'description' => $field[2],
			'desc_tip'    => 'checkbox' !== $field[1],
		);
		switch ( $field[1] ) {
			case 'checkbox':
				woocommerce_wp_checkbox( $args );
				break;
			case 'select':
				$args['options'] = array(
					''  => __( 'Not rated', 'hemkind-core' ),
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				);
				woocommerce_wp_select( $args );
				break;
			case 'textarea':
				$args['rows'] = 4;
				woocommerce_wp_textarea_input( $args );
				break;
			default:
				woocommerce_wp_text_input( $args );
		}
	}
	echo '</div><p class="form-field"><em>' . esc_html__( 'Tip: assign “Shop by need” and “Adaptive features” in the sidebar boxes so this product appears in the right filters.', 'hemkind-core' ) . '</em></p></div>';
}
add_action( 'woocommerce_product_data_panels', 'hemkind_core_product_data_panel' );

/**
 * Save fields (nonce verified by WooCommerce before this hook fires).
 *
 * @param WC_Product $product Product.
 */
function hemkind_core_save_product( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	foreach ( hemkind_core_fields() as $key => $field ) {
		if ( 'checkbox' === $field[1] ) {
			$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
			continue;
		}
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = 'textarea' === $field[1] ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
		if ( '_hk_ease' === $key ) {
			$value = '' === $value ? '' : (string) min( 5, max( 1, absint( $value ) ) );
		}
		$product->update_meta_data( $key, $value );
	}
	// phpcs:enable
}
add_action( 'woocommerce_admin_process_product_object', 'hemkind_core_save_product' );

/**
 * Front-end "Adaptive design" tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function hemkind_core_product_tab( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$d = hemkind_core_get_details( $product->get_id() );
	if ( $d['ease'] || $d['closure'] || $d['sensory'] || $d['care'] || $d['steps'] || $d['seated'] || $d['one_hand'] ) {
		$tabs['hemkind_adaptive'] = array(
			'title'    => __( 'Adaptive design', 'hemkind-core' ),
			'priority' => 15,
			'callback' => 'hemkind_core_product_tab_content',
		);
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'hemkind_core_product_tab' );

/**
 * Tab content.
 */
function hemkind_core_product_tab_content() {
	global $product;
	$d     = hemkind_core_get_details( $product->get_id() );
	$items = array();
	if ( $d['closure'] ) {
		$items[ __( 'Closures', 'hemkind-core' ) ] = $d['closure'];
	}
	if ( $d['ease'] ) {
		/* translators: %d: score */
		$items[ __( 'Dressing ease', 'hemkind-core' ) ] = sprintf( __( '%d out of 5', 'hemkind-core' ), $d['ease'] );
	}
	$items[ __( 'Seated fit', 'hemkind-core' ) ]           = $d['seated'] ? __( 'Cut and tested for wheelchair users', 'hemkind-core' ) : __( 'Standard cut', 'hemkind-core' );
	$items[ __( 'One-handed fastening', 'hemkind-core' ) ] = $d['one_hand'] ? __( 'Yes', 'hemkind-core' ) : __( 'No', 'hemkind-core' );
	if ( $d['sensory'] ) {
		$items[ __( 'Sensory comfort', 'hemkind-core' ) ] = $d['sensory'];
	}
	if ( $d['care'] ) {
		$items[ __( 'Care', 'hemkind-core' ) ] = $d['care'];
	}

	echo '<div class="hk-adaptive-tab"><h2>' . esc_html__( 'How this piece makes dressing easier', 'hemkind-core' ) . '</h2>';
	if ( $d['ot_reviewed'] ) {
		echo '<p><strong>' . esc_html__( 'Reviewed by an occupational therapist.', 'hemkind-core' ) . '</strong></p>';
	}
	echo '<div class="hk-detail-grid">';
	foreach ( $items as $label => $value ) {
		echo '<div class="hk-detail"><strong>' . esc_html( $label ) . '</strong>' . esc_html( $value ) . '</div>';
	}
	echo '</div>';
	if ( $d['steps'] ) {
		echo '<h3>' . esc_html__( 'How to put it on', 'hemkind-core' ) . '</h3><ol class="hk-steps-list">';
		foreach ( $d['steps'] as $step ) {
			echo '<li>' . esc_html( $step ) . '</li>';
		}
		echo '</ol>';
	}
	echo '<p><em>' . esc_html__( 'Everyone’s body and routine is different. If you’re unsure, book a free fit consultation and we’ll help you choose.', 'hemkind-core' ) . '</em></p></div>';
}

/**
 * Badge on catalogue cards (inside the theme's .hk-thumb wrapper).
 */
function hemkind_core_loop_badge() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$badge = get_post_meta( $product->get_id(), '_hk_badge', true );
	if ( $badge ) {
		echo '<span class="hk-badge">' . esc_html( $badge ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'hemkind_core_loop_badge', 9 );

/**
 * Expose adaptive attributes as additionalProperty in WooCommerce product structured data.
 *
 * @param array      $markup  Markup.
 * @param WC_Product $product Product.
 * @return array
 */
function hemkind_core_structured_data( $markup, $product ) {
	$d     = hemkind_core_get_details( $product->get_id() );
	$props = array();
	if ( $d['ease'] ) {
		$props[] = array( '@type' => 'PropertyValue', 'name' => 'Dressing ease', 'value' => $d['ease'], 'maxValue' => 5 );
	}
	if ( $d['closure'] ) {
		$props[] = array( '@type' => 'PropertyValue', 'name' => 'Closures', 'value' => $d['closure'] );
	}
	$features = get_the_terms( $product->get_id(), 'hk_feature' );
	if ( $features && ! is_wp_error( $features ) ) {
		$props[] = array( '@type' => 'PropertyValue', 'name' => 'Adaptive features', 'value' => implode( ', ', wp_list_pluck( $features, 'name' ) ) );
	}
	if ( $props ) {
		$markup['additionalProperty'] = $props;
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'hemkind_core_structured_data', 10, 2 );
