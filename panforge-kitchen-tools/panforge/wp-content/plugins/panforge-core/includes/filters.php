<?php
/**
 * Catalogue filtering: material, maker, induction-ready, in-stock (price + rating are native WooCommerce params).
 *
 * @package PanforgeCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Drop empty price/rating params early — WooCommerce treats max_price= as 0 and would hide everything.
 */
function panforge_core_clean_filter_params() {
	foreach ( array( 'min_price', 'max_price', 'rating_filter' ) as $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification
		if ( isset( $_GET[ $key ] ) && ! is_array( $_GET[ $key ] ) && '' === trim( (string) wp_unslash( $_GET[ $key ] ) ) ) {
			unset( $_GET[ $key ] );
		}
	}
}
add_action( 'init', 'panforge_core_clean_filter_params', 1 );

/**
 * Read a list param from the query string.
 *
 * @param string $key Param.
 * @return string[]
 */
function panforge_core_get_list_param( $key ) {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( empty( $_GET[ $key ] ) ) {
		return array();
	}
	$raw = wp_unslash( $_GET[ $key ] );
	// phpcs:enable
	$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Add Panforge filters to the main WooCommerce product query.
 *
 * @param WP_Query $q Query.
 */
function panforge_core_filter_product_query( $q ) {
	$tax_query = (array) $q->get( 'tax_query' );
	foreach ( array( 'pf_material', 'pf_maker' ) as $taxonomy ) {
		$terms = panforge_core_get_list_param( $taxonomy );
		if ( $terms ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $terms,
				// Materials and makers are "any of": carbon steel OR cast iron.
				'operator' => 'IN',
			);
		}
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['instock'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'outofstock' ),
			'operator' => 'NOT IN',
		);
	}
	$q->set( 'tax_query', $tax_query );

	if ( ! empty( $_GET['induction'] ) ) {
		$meta_query   = (array) $q->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_pf_induction',
			'value' => 'yes',
		);
		$q->set( 'meta_query', $meta_query );
	}
	// phpcs:enable
}
add_action( 'woocommerce_product_query', 'panforge_core_filter_product_query' );

/**
 * An exact SKU search jumps straight to the product (handy for reorders and restaurant buyers).
 */
function panforge_core_sku_search() {
	if ( ! is_search() || ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return;
	}
	$term = trim( get_search_query( false ) );
	$id   = $term ? wc_get_product_id_by_sku( $term ) : 0;
	if ( $id && 'publish' === get_post_status( $id ) ) {
		$parent = wp_get_post_parent_id( $id );
		wp_safe_redirect( get_permalink( $parent ? $parent : $id ) );
		exit;
	}
}
add_action( 'template_redirect', 'panforge_core_sku_search' );

