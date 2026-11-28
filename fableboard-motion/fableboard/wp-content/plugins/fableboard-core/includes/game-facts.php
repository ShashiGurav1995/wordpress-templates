<?php
/**
 * Game facts (players, play time, age) stored as product meta.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_game_fact_keys() {
	return array(
		'_fableboard_players'  => array( 'Players', 'Example: 2–4 players' ),
		'_fableboard_playtime' => array( 'Play time', 'Example: 45 min' ),
		'_fableboard_age'      => array( 'Suggested age', 'Example: Ages 10+' ),
	);
}

function fableboard_game_fields() {
	if ( ! function_exists( 'woocommerce_wp_text_input' ) ) {
		return;
	}
	echo '<div class="options_group">';
	foreach ( fableboard_game_fact_keys() as $key => $field ) {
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
	foreach ( array_keys( fableboard_game_fact_keys() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce verifies the product save nonce.
			update_post_meta( $id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'woocommerce_process_product_meta', 'fableboard_save_fields' );

/** "2–4 players · 45 min" for cards. Empty for products without facts (e.g. gift cards). */
function fableboard_game_meta_line( $product_id ) {
	$parts = array_filter(
		array(
			get_post_meta( $product_id, '_fableboard_players', true ),
			get_post_meta( $product_id, '_fableboard_playtime', true ),
		)
	);
	return implode( ' · ', $parts );
}

function fableboard_game_facts() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$facts = array();
	foreach ( fableboard_game_fact_keys() as $key => $field ) {
		$value = get_post_meta( $product->get_id(), $key, true );
		if ( $value ) {
			$facts[ $field[0] ] = $value;
		}
	}
	if ( ! $facts ) {
		return;
	}
	echo '<section class="fableboard-facts"><h2>At a glance</h2><ul>';
	foreach ( $facts as $label => $value ) {
		echo '<li><span>' . esc_html( $label ) . '</span><strong>' . esc_html( $value ) . '</strong></li>';
	}
	echo '</ul></section>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'fableboard_game_facts' );

/** Players · time line under the price on shop and category grids. */
function fableboard_loop_meta() {
	global $product;
	if ( $product ) {
		$line = fableboard_game_meta_line( $product->get_id() );
		if ( $line ) {
			echo '<p class="fb-loop-meta">' . esc_html( $line ) . '</p>';
		}
	}
}
add_action( 'woocommerce_after_shop_loop_item_title', 'fableboard_loop_meta', 4 );

/** Players column in the admin product list. */
function fableboard_product_columns( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'price' === $key ) {
			$out['fb_players'] = 'Players / time';
		}
	}
	return $out;
}
add_filter( 'manage_edit-product_columns', 'fableboard_product_columns', 20 );

function fableboard_product_column( $column, $post_id ) {
	if ( 'fb_players' === $column ) {
		$line = fableboard_game_meta_line( $post_id );
		echo $line ? esc_html( $line ) : '<span aria-hidden="true">—</span>';
	}
}
add_action( 'manage_product_posts_custom_column', 'fableboard_product_column', 10, 2 );
