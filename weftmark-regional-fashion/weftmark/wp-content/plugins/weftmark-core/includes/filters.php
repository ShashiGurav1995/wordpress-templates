<?php
/**
 * Catalogue filtering: region, maker, craft, colour, Home Try-On and in-stock.
 * Price and rating are native WooCommerce params; sizes use WooCommerce's own
 * layered-nav params (filter_size / filter_shoe-size with query_type_*=or).
 *
 * @package WeftmarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Taxonomies exposed as catalogue filters.
 *
 * @return string[]
 */
function weftmark_core_filter_taxonomies() {
	return array( 'wm_region', 'wm_craft', 'wm_palette', 'wm_maker' );
}

/**
 * Drop empty price/rating/size params early — WooCommerce treats max_price= as 0 and would hide everything.
 */
function weftmark_core_clean_filter_params() {
	// phpcs:disable WordPress.Security.NonceVerification
	foreach ( array( 'min_price', 'max_price', 'rating_filter', 'filter_size', 'filter_shoe-size' ) as $key ) {
		if ( isset( $_GET[ $key ] ) && ! is_array( $_GET[ $key ] ) && '' === trim( (string) wp_unslash( $_GET[ $key ] ) ) ) {
			unset( $_GET[ $key ] );
		}
	}
	// Checkbox arrays (filter_size[]=m&filter_size[]=l) → the comma list WooCommerce expects.
	foreach ( array( 'filter_size', 'filter_shoe-size' ) as $key ) {
		if ( isset( $_GET[ $key ] ) && is_array( $_GET[ $key ] ) ) {
			$vals = array_filter( array_map( 'sanitize_title', wp_unslash( $_GET[ $key ] ) ) );
			if ( $vals ) {
				$_GET[ $key ]                                   = implode( ',', $vals );
				$_GET[ 'query_type_' . substr( $key, 7 ) ] = 'or';
			} else {
				unset( $_GET[ $key ] );
			}
		}
	}
	// phpcs:enable
}
add_action( 'init', 'weftmark_core_clean_filter_params', 1 );

/**
 * Read a list param from the query string.
 *
 * @param string $key Param.
 * @return string[]
 */
function weftmark_core_get_list_param( $key ) {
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
 * Add Weftmark filters to the main WooCommerce product query.
 *
 * @param WP_Query $q Query.
 */
function weftmark_core_filter_product_query( $q ) {
	$tax_query = (array) $q->get( 'tax_query' );
	foreach ( weftmark_core_filter_taxonomies() as $taxonomy ) {
		$terms = weftmark_core_get_list_param( $taxonomy );
		if ( $terms ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $terms,
				'operator' => 'IN', // "Any of": Kutch OR Bagru.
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

	if ( ! empty( $_GET['tryon'] ) ) {
		$meta_query   = (array) $q->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_wm_tryon',
			'value' => 'yes',
		);
		$q->set( 'meta_query', $meta_query );
	}
	// phpcs:enable
}
add_action( 'woocommerce_product_query', 'weftmark_core_filter_product_query' );

/**
 * An exact SKU search jumps straight to the product (handy for reorders and stylists).
 */
function weftmark_core_sku_search() {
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
add_action( 'template_redirect', 'weftmark_core_sku_search' );

/**
 * Product search also matches region, craft and maker names ("ikat", "kutch").
 *
 * @param string   $search Search SQL.
 * @param WP_Query $q      Query.
 * @return string
 */
function weftmark_core_search_taxonomies( $search, $q ) {
	global $wpdb;
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() || '' === $search ) {
		return $search;
	}
	$term = trim( (string) $q->get( 's' ) );
	if ( strlen( $term ) < 3 ) {
		return $search;
	}
	$taxes = array( 'wm_region', 'wm_craft', 'wm_maker' );
	$ids   = get_terms(
		array(
			'taxonomy'   => $taxes,
			'name__like' => $term,
			'fields'     => 'ids',
			'hide_empty' => true,
		)
	);
	if ( ! $ids || is_wp_error( $ids ) ) {
		return $search;
	}
	$objects = get_objects_in_term( $ids, $taxes );
	if ( ! $objects || is_wp_error( $objects ) ) {
		return $search;
	}
	$in = implode( ',', array_map( 'absint', $objects ) );
	// Wrap WordPress's own search clause: (its match) OR (tagged with a matching region/craft/maker).
	return preg_replace( '/^\s*AND\s*/', ' AND ( ', $search, 1 ) . " OR {$wpdb->posts}.ID IN ({$in}) )";
}
add_filter( 'posts_search', 'weftmark_core_search_taxonomies', 20, 2 );
