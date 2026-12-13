<?php
/**
 * Admin product management: a "Sayhold bundle" tab in the product editor, list columns and quick filters.
 *
 * @package SayholdCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Field definitions for the bundle tab.
 *
 * @return array key => [ type, label, description, options ]
 */
function sayhold_product_field_defs() {
	return array(
		'enabled'       => array( 'checkbox', __( 'Personalised bundle', 'sayhold-core' ), __( 'Show the personaliser and create a Say page for each one sold.', 'sayhold-core' ) ),
		'shape'         => array( 'select', __( 'Preview shape', 'sayhold-core' ), __( 'How the live preview draws this piece.', 'sayhold-core' ), sayhold_preview_shapes() ),
		'material'      => array( 'text', __( 'Material', 'sayhold-core' ), __( 'For example: Oiled black walnut offcut.', 'sayhold-core' ) ),
		'size'          => array( 'text', __( 'Size', 'sayhold-core' ), __( 'For example: 15 × 15 × 2 cm.', 'sayhold-core' ) ),
		'studio'        => array( 'text', __( 'Made by (studio)', 'sayhold-core' ), __( 'The partner studio that makes it.', 'sayhold-core' ) ),
		'studio_place'  => array( 'text', __( 'Studio location', 'sayhold-core' ), __( 'Town or city of the studio.', 'sayhold-core' ) ),
		'lead_days'     => array( 'number', __( 'Production days', 'sayhold-core' ), __( 'Business days from approved proof to dispatch.', 'sayhold-core' ) ),
		'engrave_lines' => array( 'number', __( 'Engraving lines', 'sayhold-core' ), __( '0 to 3. Use 0 for pieces with no engraving.', 'sayhold-core' ) ),
		'engrave_chars' => array( 'number', __( 'Characters per line', 'sayhold-core' ), __( 'Maximum characters on each engraved line.', 'sayhold-core' ) ),
		'finishes'      => array( 'textarea', __( 'Finishes', 'sayhold-core' ), __( 'One per line as "Name | extra price", for example "Natural oil | 0" or "Charcoal stain | 6". The first one is the default.', 'sayhold-core' ) ),
		'tag'           => array( 'select', __( 'How it plays', 'sayhold-core' ), __( 'The tap tag fitted to the piece.', 'sayhold-core' ), array(
			'nfc'  => __( 'NFC tap tag and printed code', 'sayhold-core' ),
			'code' => __( 'Printed code only', 'sayhold-core' ),
		) ),
		'say_minutes'   => array( 'number', __( 'Included recording minutes', 'sayhold-core' ), __( 'Length of video or audio included on the Say page.', 'sayhold-core' ) ),
		'inbox'         => array( 'textarea', __( 'In the box (one per line)', 'sayhold-core' ), __( 'The physical half: what arrives in the parcel.', 'sayhold-core' ) ),
		'indigital'     => array( 'textarea', __( 'On the Say page (one per line)', 'sayhold-core' ), __( 'The digital half: what the tap opens.', 'sayhold-core' ) ),
		'eco'           => array( 'text', __( 'Materials and packaging note', 'sayhold-core' ), __( 'For example: FSC offcuts, plastic-free pack, recyclable tag.', 'sayhold-core' ) ),
	);
}

add_filter(
	'woocommerce_product_data_tabs',
	function ( $tabs ) {
		$tabs['sayhold'] = array(
			'label'    => __( 'Sayhold bundle', 'sayhold-core' ),
			'target'   => 'sayhold_bundle_data',
			'class'    => array(),
			'priority' => 21,
		);
		return $tabs;
	}
);

add_action(
	'woocommerce_product_data_panels',
	function () {
		global $post;
		echo '<div id="sayhold_bundle_data" class="panel woocommerce_options_panel hidden">';
		echo '<p class="form-field" style="padding-right:20px;color:#50575e">' . esc_html__( 'Each sale has two halves: the piece we make and ship, and the Say page the tap tag opens. These fields drive the personaliser, the live preview, the product page and the order emails. Occasions and Say formats are set in the boxes on the right.', 'sayhold-core' ) . '</p>';
		foreach ( sayhold_product_field_defs() as $key => $def ) {
			$id    = '_sh_' . $key;
			$value = get_post_meta( $post->ID, $id, true );
			switch ( $def[0] ) {
				case 'checkbox':
					woocommerce_wp_checkbox(
						array(
							'id'          => $id,
							'label'       => $def[1],
							'description' => $def[2],
							'value'       => ( '' === $value ) ? 'yes' : $value,
						)
					);
					break;
				case 'select':
					woocommerce_wp_select(
						array(
							'id'          => $id,
							'label'       => $def[1],
							'description' => $def[2],
							'desc_tip'    => true,
							'options'     => $def[3],
						)
					);
					break;
				case 'textarea':
					woocommerce_wp_textarea_input(
						array(
							'id'          => $id,
							'label'       => $def[1],
							'description' => $def[2],
							'desc_tip'    => true,
							'rows'        => 4,
						)
					);
					break;
				case 'number':
					woocommerce_wp_text_input(
						array(
							'id'                => $id,
							'label'             => $def[1],
							'description'       => $def[2],
							'desc_tip'          => true,
							'type'              => 'number',
							'custom_attributes' => array(
								'min'  => 0,
								'step' => 1,
							),
						)
					);
					break;
				default:
					woocommerce_wp_text_input(
						array(
							'id'          => $id,
							'label'       => $def[1],
							'description' => $def[2],
							'desc_tip'    => true,
						)
					);
			}
		}
		echo '</div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// WooCommerce verifies the product edit nonce before this hook runs.
		foreach ( sayhold_product_field_defs() as $key => $def ) {
			$id = '_sh_' . $key;
			if ( 'checkbox' === $def[0] ) {
				$product->update_meta_data( $id, isset( $_POST[ $id ] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification
				continue;
			}
			if ( ! isset( $_POST[ $id ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
				continue;
			}
			$raw = wp_unslash( $_POST[ $id ] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
			switch ( $def[0] ) {
				case 'number':
					$val = (string) absint( $raw );
					break;
				case 'textarea':
					$val = sanitize_textarea_field( $raw );
					break;
				case 'select':
					$val = array_key_exists( $raw, $def[3] ) ? $raw : (string) key( $def[3] );
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			$product->update_meta_data( $id, $val );
		}
	}
);

/**
 * Product list columns: studio and production days.
 */
add_filter(
	'manage_edit-product_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'price' === $k ) {
				$new['sh_studio'] = __( 'Studio', 'sayhold-core' );
				$new['sh_lead']   = __( 'Makes in', 'sayhold-core' );
			}
		}
		return $new;
	},
	20
);

add_action(
	'manage_product_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'sh_studio' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_sh_studio', true ) );
		}
		if ( 'sh_lead' === $col ) {
			$d = (int) get_post_meta( $post_id, '_sh_lead_days', true );
			/* translators: %d: business days. */
			echo $d ? esc_html( sprintf( _n( '%d day', '%d days', $d, 'sayhold-core' ), $d ) ) : '—';
		}
	},
	10,
	2
);

/**
 * Filter the product list by occasion.
 */
add_action(
	'restrict_manage_posts',
	function ( $post_type ) {
		if ( 'product' !== $post_type ) {
			return;
		}
		$current = isset( $_GET['sh_occasion'] ) ? sanitize_title( wp_unslash( $_GET['sh_occasion'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$terms   = get_terms(
			array(
				'taxonomy'   => 'sh_occasion',
				'hide_empty' => false,
			)
		);
		if ( ! $terms || is_wp_error( $terms ) ) {
			return;
		}
		echo '<select name="sh_occasion"><option value="">' . esc_html__( 'All occasions', 'sayhold-core' ) . '</option>';
		foreach ( $terms as $t ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $t->slug ), selected( $current, $t->slug, false ), esc_html( $t->name ) );
		}
		echo '</select>';
	}
);
