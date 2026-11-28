<?php
/**
 * Game facts on products, and small WooCommerce store behaviours.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Game fact meta keys and labels.
 */
function fableboard_fact_fields() {
	return array(
		'_fableboard_players'  => array( __( 'Players', 'fableboard' ), __( 'Example: 2–4 players', 'fableboard' ) ),
		'_fableboard_playtime' => array( __( 'Play time', 'fableboard' ), __( 'Example: 45–60 min', 'fableboard' ) ),
		'_fableboard_age'      => array( __( 'Suggested age', 'fableboard' ), __( 'Example: Ages 10+', 'fableboard' ) ),
	);
}

function fableboard_game_fields() {
	if ( ! function_exists( 'woocommerce_wp_text_input' ) ) {
		return;
	}
	echo '<div class="options_group">';
	foreach ( fableboard_fact_fields() as $key => $field ) {
		woocommerce_wp_text_input(
			array(
				'id'          => $key,
				'label'       => $field[0],
				'description' => $field[1],
				'desc_tip'    => true,
			)
		);
	}
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'fableboard_game_fields' );

function fableboard_save_fields( $id ) {
	foreach ( array_keys( fableboard_fact_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verifies the product save nonce.
			update_post_meta( $id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore
		}
	}
}
add_action( 'woocommerce_process_product_meta', 'fableboard_save_fields' );

/**
 * Non-empty facts for a product.
 *
 * @param int|WC_Product $product
 * @return array<string,string> label => value
 */
function fableboard_product_facts( $product ) {
	$id    = is_object( $product ) ? $product->get_id() : (int) $product;
	$facts = array();
	foreach ( fableboard_fact_fields() as $key => $field ) {
		$value = get_post_meta( $id, $key, true );
		if ( '' !== (string) $value ) {
			$facts[ $field[0] ] = $value;
		}
	}
	return $facts;
}

/**
 * "At a glance" box on the single product page.
 */
function fableboard_game_facts() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$facts = fableboard_product_facts( $product );
	if ( ! $facts ) {
		return;
	}
	echo '<section class="fableboard-facts"><h2>' . esc_html__( 'At a glance', 'fableboard' ) . '</h2><ul>';
	foreach ( $facts as $label => $value ) {
		echo '<li><strong>' . esc_html( $label ) . '</strong><span>' . esc_html( $value ) . '</span></li>';
	}
	echo '</ul></section>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'fableboard_game_facts' );

/**
 * Players · play time under product titles in shop grids.
 */
function fableboard_loop_facts() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$facts = fableboard_product_facts( $product );
	unset( $facts[ __( 'Suggested age', 'fableboard' ) ] );
	if ( $facts ) {
		echo '<p class="fb-loop-facts">' . esc_html( implode( ' · ', $facts ) ) . '</p>';
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'fableboard_loop_facts', 6 );

/**
 * When free shipping qualifies, don't also offer the paid flat rate (WooCommerce would
 * otherwise pre-select whichever rate is listed first). Local pickup stays available.
 */
function fableboard_hide_paid_when_free( $rates ) {
	$has_free = false;
	foreach ( $rates as $rate ) {
		if ( 'free_shipping' === $rate->get_method_id() ) {
			$has_free = true;
			break;
		}
	}
	if ( ! $has_free ) {
		return $rates;
	}
	foreach ( $rates as $key => $rate ) {
		if ( 'flat_rate' === $rate->get_method_id() ) {
			unset( $rates[ $key ] );
		}
	}
	return $rates;
}
add_filter( 'woocommerce_package_rates', 'fableboard_hide_paid_when_free', 100 );

/**
 * Amount left until free shipping, or null when not applicable.
 */
function fableboard_free_shipping_remaining() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return null;
	}
	$threshold = (float) get_option( 'fableboard_free_shipping_min', 60 );
	if ( $threshold <= 0 ) {
		return null;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	return max( 0, $threshold - $subtotal );
}
