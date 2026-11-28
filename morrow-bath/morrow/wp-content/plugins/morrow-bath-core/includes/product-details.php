<?php
/**
 * Product refill details: size, scent, ingredients, how to refill and the
 * suggested refill interval (which also powers refill reminders).
 * Edited in Products → Edit → Product data → "Refill details".
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_product_fields() {
	return array(
		'_morrow_size'        => array( 'Size', 'text', 'e.g. 16 fl oz / 473 ml' ),
		'_morrow_scent'       => array( 'Scent', 'text', 'e.g. Warm citrus' ),
		'_morrow_refill_days' => array( 'Refill reminder (days)', 'number', 'How long one unit usually lasts. Leave empty for products that are not refilled (this hides the reminder form).' ),
		'_morrow_ingredients' => array( 'Key ingredients', 'textarea', 'Shown in the "Ingredients & refill" tab.' ),
		'_morrow_refill_how'  => array( 'How to refill', 'textarea', 'Refill steps and what to do with the empty.' ),
	);
}

/* ------------------------------------------------------------- Admin */

function morrow_product_data_tab( $tabs ) {
	$tabs['morrow_refill'] = array(
		'label'    => 'Refill details',
		'target'   => 'morrow_refill_data',
		'priority' => 25,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'morrow_product_data_tab' );

function morrow_product_data_panel() {
	global $post;
	echo '<div id="morrow_refill_data" class="panel woocommerce_options_panel"><div class="options_group">';
	foreach ( morrow_product_fields() as $key => $f ) {
		$args = array(
			'id'          => $key,
			'label'       => $f[0],
			'value'       => get_post_meta( $post->ID, $key, true ),
			'desc_tip'    => true,
			'description' => $f[2],
		);
		if ( 'textarea' === $f[1] ) {
			woocommerce_wp_textarea_input( $args + array( 'rows' => 4 ) );
		} else {
			woocommerce_wp_text_input(
				$args + array(
					'type'              => $f[1],
					'custom_attributes' => 'number' === $f[1] ? array( 'min' => 0, 'step' => 1 ) : array(),
				)
			);
		}
	}
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'morrow_product_data_panel' );

function morrow_product_save( $product ) {
	foreach ( morrow_product_fields() as $key => $f ) {
		if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verifies the product save nonce.
			continue;
		}
		$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification
		$value = 'textarea' === $f[1] ? sanitize_textarea_field( $raw ) : ( 'number' === $f[1] ? (string) absint( $raw ) : sanitize_text_field( $raw ) );
		if ( '' === $value || '0' === $value ) {
			$product->delete_meta_data( $key );
		} else {
			$product->update_meta_data( $key, $value );
		}
	}
}
add_action( 'woocommerce_admin_process_product_object', 'morrow_product_save' );

/* ------------------------------------------------------------- Front end */

/** "Warm citrus · 16 oz" line for cards and the product summary. */
function morrow_product_subtitle( $product_id ) {
	$parts = array_filter( array( get_post_meta( $product_id, '_morrow_scent', true ), get_post_meta( $product_id, '_morrow_size', true ) ) );
	return implode( ' · ', $parts );
}

function morrow_summary_subtitle() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$sub  = morrow_product_subtitle( $product->get_id() );
	$days = morrow_product_refill_days( $product->get_id() );
	if ( $sub || $days ) {
		echo '<p class="mb-product-meta">';
		if ( $sub ) {
			echo '<span>' . esc_html( $sub ) . '</span>';
		}
		if ( $days ) {
			echo '<span class="mb-refillable">↻ Refillable · lasts about ' . (int) $days . ' days</span>';
		}
		echo '</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'morrow_summary_subtitle', 7 );

function morrow_loop_subtitle() {
	global $product;
	if ( $product instanceof WC_Product ) {
		$sub = morrow_product_subtitle( $product->get_id() );
		if ( $sub ) {
			echo '<span class="mb-loop-meta">' . esc_html( $sub ) . '</span>';
		}
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'morrow_loop_subtitle', 5 );

function morrow_product_tab( $tabs ) {
	global $product;
	if ( $product instanceof WC_Product && ( get_post_meta( $product->get_id(), '_morrow_ingredients', true ) || get_post_meta( $product->get_id(), '_morrow_refill_how', true ) ) ) {
		$tabs['morrow_refill'] = array(
			'title'    => 'Ingredients & refill',
			'priority' => 15,
			'callback' => 'morrow_product_tab_content',
		);
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'morrow_product_tab' );

function morrow_product_tab_content() {
	global $product;
	$ing = get_post_meta( $product->get_id(), '_morrow_ingredients', true );
	$how = get_post_meta( $product->get_id(), '_morrow_refill_how', true );
	echo '<div class="mb-refill-tab">';
	if ( $ing ) {
		echo '<div><h2>Key ingredients</h2>' . wp_kses_post( wpautop( esc_html( $ing ) ) ) . '</div>';
	}
	if ( $how ) {
		echo '<div><h2>How to refill</h2>' . wp_kses_post( wpautop( esc_html( $how ) ) ) . '<p><a href="' . esc_url( morrow_page_url( 'refill-consultation' ) ) . '">Not sure where to start? Book a free routine reset →</a></p></div>';
	}
	echo '</div>';
}
