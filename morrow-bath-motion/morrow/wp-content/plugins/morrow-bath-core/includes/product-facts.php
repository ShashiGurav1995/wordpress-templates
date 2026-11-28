<?php
/**
 * Product facts: size, scent notes, key ingredients and the matching refill.
 * Edited in Product data → General, shown on the product page, in the shop
 * loop and on the home-page cards (via morrow_product_subtitle()).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_product_fact_fields() {
	return array(
		'_morrow_size'        => __( 'Size', 'morrow-bath-core' ),
		'_morrow_notes'       => __( 'Scent notes', 'morrow-bath-core' ),
		'_morrow_ingredients' => __( 'Key ingredients', 'morrow-bath-core' ),
		'_morrow_how'         => __( 'How to use', 'morrow-bath-core' ),
	);
}

/** "Warm citrus · 16 oz" style subtitle for cards. */
function morrow_product_subtitle( $product ) {
	$product = is_numeric( $product ) ? wc_get_product( $product ) : $product;
	if ( ! $product ) {
		return '';
	}
	$parts = array_filter(
		array(
			$product->get_meta( '_morrow_notes' ),
			$product->get_meta( '_morrow_size' ),
		)
	);
	return $parts ? implode( ' · ', $parts ) : __( 'Refillable bathroom care', 'morrow-bath-core' );
}

/* Admin fields. */
add_action(
	'woocommerce_product_options_general_product_data',
	function () {
		echo '<div class="options_group">';
		foreach ( morrow_product_fact_fields() as $key => $label ) {
			$args = array(
				'id'    => $key,
				'label' => $label,
			);
			if ( in_array( $key, array( '_morrow_ingredients', '_morrow_how' ), true ) ) {
				woocommerce_wp_textarea_input( $args );
			} else {
				woocommerce_wp_text_input( $args );
			}
		}
		woocommerce_wp_select(
			array(
				'id'      => '_morrow_refill_id',
				'label'   => __( 'Refill product', 'morrow-bath-core' ),
				'options' => morrow_refill_product_options(),
				'desc_tip' => true,
				'description' => __( 'Shown as “Refill it with …” on this product’s page.', 'morrow-bath-core' ),
			)
		);
		echo '</div>';
	}
);

function morrow_refill_product_options() {
	$opts = array( '' => __( '— None —', 'morrow-bath-core' ) );
	$ids  = wc_get_products(
		array(
			'limit'    => 50,
			'status'   => 'publish',
			'category' => array( 'refills' ),
			'return'   => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		$opts[ $id ] = get_the_title( $id );
	}
	return $opts;
}

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		foreach ( array_keys( morrow_product_fact_fields() ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				$product->update_meta_data( $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			}
		}
		if ( isset( $_POST['_morrow_refill_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$product->update_meta_data( '_morrow_refill_id', absint( $_POST['_morrow_refill_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}
);

/* Product page: facts list under the add-to-cart form. */
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! $product ) {
			return;
		}
		$rows = array();
		foreach ( array( '_morrow_size', '_morrow_notes' ) as $key ) {
			$val = $product->get_meta( $key );
			if ( $val ) {
				$rows[ morrow_product_fact_fields()[ $key ] ] = $val;
			}
		}
		$refill = (int) $product->get_meta( '_morrow_refill_id' );
		echo '<div class="mb-facts">';
		if ( $rows ) {
			echo '<dl>';
			foreach ( $rows as $label => $val ) {
				echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $val ) . '</dd></div>';
			}
			echo '</dl>';
		}
		if ( $refill && $refill !== $product->get_id() && 'publish' === get_post_status( $refill ) ) {
			$r = wc_get_product( $refill );
			if ( $r ) {
				echo '<a class="mb-refill-link" href="' . esc_url( get_permalink( $refill ) ) . '"><span>↻</span><span>' . esc_html__( 'Refill it with', 'morrow-bath-core' ) . ' <b>' . esc_html( $r->get_name() ) . '</b> · ' . wp_kses_post( $r->get_price_html() ) . '</span></a>';
			}
		}
		echo '<ul class="mb-promises"><li>' . esc_html__( 'Free US shipping over $50', 'morrow-bath-core' ) . '</li><li><a href="' . esc_url( morrow_page_url( 'return-your-empties' ) ) . '">' . esc_html__( 'Send the empties back for credit', 'morrow-bath-core' ) . '</a></li></ul>';
		echo '</div>';
	},
	35
);

/* Product tabs: ingredients and how-to. */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		if ( ! $product ) {
			return $tabs;
		}
		if ( $product->get_meta( '_morrow_ingredients' ) ) {
			$tabs['morrow_ingredients'] = array(
				'title'    => __( 'Ingredients', 'morrow-bath-core' ),
				'priority' => 15,
				'callback' => function () use ( $product ) {
					echo '<h2>' . esc_html__( 'What’s inside', 'morrow-bath-core' ) . '</h2>' . wp_kses_post( wpautop( $product->get_meta( '_morrow_ingredients' ) ) );
				},
			);
		}
		if ( $product->get_meta( '_morrow_how' ) ) {
			$tabs['morrow_how'] = array(
				'title'    => __( 'How to use', 'morrow-bath-core' ),
				'priority' => 16,
				'callback' => function () use ( $product ) {
					echo '<h2>' . esc_html__( 'How to use it', 'morrow-bath-core' ) . '</h2>' . wp_kses_post( wpautop( $product->get_meta( '_morrow_how' ) ) );
				},
			);
		}
		return $tabs;
	}
);

/* Shop loop: subtitle under the product name. */
add_action(
	'woocommerce_shop_loop_item_title',
	function () {
		global $product;
		if ( $product ) {
			echo '<span class="mb-loop-sub">' . esc_html( morrow_product_subtitle( $product ) ) . '</span>';
		}
	},
	11
);
