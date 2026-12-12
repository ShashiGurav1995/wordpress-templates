<?php
/**
 * Admin product management: a "Pair" tab in the product editor (what is in the box, what is
 * digital, lead time, personalisation options) and a summary column in the product list.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tab.
 */
add_filter(
	'woocommerce_product_data_tabs',
	function ( $tabs ) {
		$tabs['pairloom'] = array(
			'label'    => __( 'Pair contents', 'pairloom-core' ),
			'target'   => 'pairloom_pair_data',
			'class'    => array(),
			'priority' => 15,
		);
		return $tabs;
	}
);

/**
 * Panel.
 */
add_action(
	'woocommerce_product_data_panels',
	function () {
		global $post;
		$id = $post ? $post->ID : 0;
		echo '<div id="pairloom_pair_data" class="panel woocommerce_options_panel hidden">';

		echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'What is in the Pair', 'pairloom-core' ) . '</strong><br><span class="description">' . esc_html__( 'Shown on the product page, the comparison table and the order status page. One item per line.', 'pairloom-core' ) . '</span></p>';
		woocommerce_wp_textarea_input(
			array(
				'id'          => '_pl_physical',
				'label'       => __( 'Physical half', 'pairloom-core' ),
				'placeholder' => __( "A3 star map print on cotton paper\nOak frame, ready to hang", 'pairloom-core' ),
				'rows'        => 4,
				'style'       => 'height:7em',
			)
		);
		woocommerce_wp_textarea_input(
			array(
				'id'          => '_pl_digital',
				'label'       => __( 'Digital half', 'pairloom-core' ),
				'placeholder' => __( "60-second animated sky video (MP4)\nPrivate web page with a QR code", 'pairloom-core' ),
				'rows'        => 4,
				'style'       => 'height:7em',
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_digital_note',
				'label'       => __( 'Digital note', 'pairloom-core' ),
				'placeholder' => __( 'Plays on any phone. No app or account needed.', 'pairloom-core' ),
				'desc_tip'    => true,
				'description' => __( 'One short line under the digital half.', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'                => '_pl_lead_days',
				'label'             => __( 'Studio time (business days)', 'pairloom-core' ),
				'type'              => 'number',
				'custom_attributes' => array(
					'min'  => '0',
					'max'  => '30',
					'step' => '1',
				),
				'value'             => get_post_meta( $id, '_pl_lead_days', true ) !== '' ? get_post_meta( $id, '_pl_lead_days', true ) : 4,
				'desc_tip'          => true,
				'description'       => __( 'Used for the "ships by" date and the fast-dispatch filter.', 'pairloom-core' ),
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'          => '_pl_proof',
				'label'       => __( 'Free proof', 'pairloom-core' ),
				'description' => __( 'A designer sends a proof to approve before production.', 'pairloom-core' ),
				'value'       => get_post_meta( $id, '_pl_proof', true ) ? get_post_meta( $id, '_pl_proof', true ) : 'yes',
			)
		);
		echo '</div>';

		echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Personalisation', 'pairloom-core' ) . '</strong><br><span class="description">' . esc_html__( 'Fields the customer fills in on the product page. Products with any of these show "Personalise" instead of "Add to cart" in the catalogue.', 'pairloom-core' ) . '</span></p>';
		woocommerce_wp_checkbox(
			array(
				'id'          => '_pl_ask_name',
				'label'       => __( 'Ask for a name', 'pairloom-core' ),
				'description' => __( 'Required field.', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_name_label',
				'label'       => __( 'Name label', 'pairloom-core' ),
				'placeholder' => __( 'Name on the keepsake', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'                => '_pl_name_max',
				'label'             => __( 'Name max characters', 'pairloom-core' ),
				'type'              => 'number',
				'placeholder'       => '24',
				'custom_attributes' => array(
					'min' => '4',
					'max' => '80',
				),
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'    => '_pl_ask_date',
				'label' => __( 'Ask for a date', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_date_label',
				'label'       => __( 'Date label', 'pairloom-core' ),
				'placeholder' => __( 'Special date', 'pairloom-core' ),
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'    => '_pl_ask_message',
				'label' => __( 'Ask for a message', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_message_label',
				'label'       => __( 'Message label', 'pairloom-core' ),
				'placeholder' => __( 'Message', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'                => '_pl_message_max',
				'label'             => __( 'Message max characters', 'pairloom-core' ),
				'type'              => 'number',
				'placeholder'       => '160',
				'custom_attributes' => array(
					'min' => '20',
					'max' => '600',
				),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_styles',
				'label'       => __( 'Style choices', 'pairloom-core' ),
				'placeholder' => __( 'Spruce, Persimmon, Midnight', 'pairloom-core' ),
				'desc_tip'    => true,
				'description' => __( 'Comma-separated. Leave empty for no choice.', 'pairloom-core' ),
			)
		);
		echo '</div>';

		echo '<div class="options_group"><p class="form-field"><strong>' . esc_html__( 'Extras and delivery', 'pairloom-core' ) . '</strong></p>';
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_wrap_price',
				'label'       => __( 'Gift wrap price', 'pairloom-core' ) . ' (' . get_woocommerce_currency_symbol() . ')',
				'data_type'   => 'price',
				'placeholder' => '0',
				'desc_tip'    => true,
				'description' => __( 'Empty or 0 hides the option.', 'pairloom-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_pl_rush_price',
				'label'       => __( 'Rush studio price', 'pairloom-core' ) . ' (' . get_woocommerce_currency_symbol() . ')',
				'data_type'   => 'price',
				'placeholder' => '0',
				'desc_tip'    => true,
				'description' => __( 'Rush cuts studio time to 1 business day. Empty or 0 hides the option.', 'pairloom-core' ),
			)
		);
		woocommerce_wp_checkbox(
			array(
				'id'          => '_pl_schedule',
				'label'       => __( 'Scheduled digital delivery', 'pairloom-core' ),
				'description' => __( 'Let customers send the digital half to the recipient by email on a chosen date. Needs downloadable files on the General tab.', 'pairloom-core' ),
			)
		);
		echo '</div>';
		echo '</div>';
	}
);

/**
 * Save.
 */
add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification -- WooCommerce verifies the product save nonce.
		$text = array( '_pl_digital_note', '_pl_name_label', '_pl_date_label', '_pl_message_label', '_pl_styles' );
		foreach ( $text as $key ) {
			$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
		foreach ( array( '_pl_physical', '_pl_digital' ) as $key ) {
			$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '' );
		}
		foreach ( array( '_pl_lead_days', '_pl_name_max', '_pl_message_max' ) as $key ) {
			$value = isset( $_POST[ $key ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : '';
			$product->update_meta_data( $key, '' === $value ? '' : absint( $value ) );
		}
		foreach ( array( '_pl_wrap_price', '_pl_rush_price' ) as $key ) {
			$value = isset( $_POST[ $key ] ) ? wc_format_decimal( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : '';
			$product->update_meta_data( $key, $value );
		}
		foreach ( array( '_pl_proof', '_pl_ask_name', '_pl_ask_date', '_pl_ask_message', '_pl_schedule' ) as $key ) {
			$product->update_meta_data( $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
		}
		// phpcs:enable
	}
);

/**
 * Product list column: Pair summary.
 */
add_filter(
	'manage_edit-product_columns',
	function ( $cols ) {
		$new = array();
		foreach ( $cols as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'price' === $key ) {
				$new['pl_pair'] = __( 'Pair', 'pairloom-core' );
			}
		}
		if ( ! isset( $new['pl_pair'] ) ) {
			$new['pl_pair'] = __( 'Pair', 'pairloom-core' );
		}
		return $new;
	},
	20
);

add_action(
	'manage_product_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'pl_pair' !== $col ) {
			return;
		}
		$b = pairloom_bundle( $post_id );
		if ( ! $b ) {
			return;
		}
		printf(
			/* translators: 1: physical count, 2: digital count, 3: days */
			esc_html__( '%1$d physical · %2$d digital · %3$dd studio', 'pairloom-core' ),
			count( $b['physical'] ),
			count( $b['digital'] ),
			(int) $b['lead_days']
		);
		if ( pairloom_needs_personalising( $post_id ) ) {
			echo '<br><span style="color:#1e5b4a">' . esc_html__( 'Personalised', 'pairloom-core' ) . '</span>';
		}
		if ( $b['schedule'] ) {
			echo ' · <span style="color:#3557d6">' . esc_html__( 'Schedulable', 'pairloom-core' ) . '</span>';
		}
	},
	10,
	2
);
