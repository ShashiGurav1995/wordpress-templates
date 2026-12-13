<?php
/**
 * Search and filters for the parking archive.
 *
 * @package Spotwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitised filter values from the query string.
 *
 * @return array
 */
function spotwren_filters() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$g    = wp_unslash( $_GET );
	$mode = isset( $g['mode'] ) ? sanitize_key( $g['mode'] ) : '';
	$f    = array(
		'q'       => isset( $g['q'] ) ? sanitize_text_field( $g['q'] ) : '',
		'area'    => isset( $g['area'] ) ? sanitize_key( $g['area'] ) : '',
		'type'    => isset( $g['type'] ) ? sanitize_key( $g['type'] ) : '',
		'mode'    => function_exists( 'spw_modes' ) && isset( spw_modes()[ $mode ] ) ? $mode : '',
		'max'     => isset( $g['max'] ) ? max( 0, (float) $g['max'] ) : 0,
		'date'    => isset( $g['date'] ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $g['date'] ) ? $g['date'] : '',
		'feat'    => isset( $g['feat'] ) ? array_values( array_filter( array_map( 'sanitize_key', (array) $g['feat'] ) ) ) : array(),
		'instant' => ! empty( $g['instant'] ),
		'rating'  => isset( $g['rating'] ) ? min( 5, max( 0, (float) $g['rating'] ) ) : 0,
		'vehicle' => isset( $g['vehicle'] ) ? sanitize_key( $g['vehicle'] ) : '',
		'sort'    => isset( $g['sort'] ) ? sanitize_key( $g['sort'] ) : '',
	);
	// phpcs:enable
	if ( is_tax( 'spw_area' ) ) {
		$f['area'] = get_queried_object()->slug;
	}
	if ( is_tax( 'spw_type' ) ) {
		$f['type'] = get_queried_object()->slug;
	}
	return $f;
}

/**
 * Whether any filter beyond the base page is active (filtered views are noindex).
 *
 * @return bool
 */
function spotwren_is_filtered() {
	$f = spotwren_filters();
	unset( $f['sort'] );
	if ( is_tax( 'spw_area' ) ) {
		unset( $f['area'] );
	}
	if ( is_tax( 'spw_type' ) ) {
		unset( $f['type'] );
	}
	return (bool) array_filter( $f );
}

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! ( $q->is_post_type_archive( 'spw_space' ) || $q->is_tax( array( 'spw_area', 'spw_type' ) ) ) || ! function_exists( 'spw_modes' ) ) {
			return;
		}
		$f    = spotwren_filters();
		$tax  = array();
		$meta = array();
		if ( $f['q'] ) {
			$q->set( 's', $f['q'] );
		}
		if ( $f['area'] && ! $q->is_tax( 'spw_area' ) ) {
			$tax[] = array( 'taxonomy' => 'spw_area', 'field' => 'slug', 'terms' => $f['area'] );
		}
		if ( $f['type'] && ! $q->is_tax( 'spw_type' ) ) {
			$tax[] = array( 'taxonomy' => 'spw_type', 'field' => 'slug', 'terms' => $f['type'] );
		}
		foreach ( $f['feat'] as $feat ) {
			$tax[] = array( 'taxonomy' => 'spw_feature', 'field' => 'slug', 'terms' => $feat );
		}
		$key = $f['mode'] ? spw_modes()[ $f['mode'] ]['meta'] : '';
		if ( $key ) {
			$meta['rate'] = array( 'key' => $key, 'value' => 0, 'compare' => '>', 'type' => 'DECIMAL(10,2)' );
			if ( $f['max'] ) {
				$meta[] = array( 'key' => $key, 'value' => $f['max'], 'compare' => '<=', 'type' => 'DECIMAL(10,2)' );
			}
		}
		if ( ! $key && $f['max'] ) {
			$rates = array( 'relation' => 'OR' );
			foreach ( spw_modes() as $rate ) {
				$rates[] = array( 'key' => $rate['meta'], 'value' => array( 0.01, $f['max'] ), 'compare' => 'BETWEEN', 'type' => 'DECIMAL(10,2)' );
			}
			$meta[] = $rates;
		}
		if ( $f['instant'] ) {
			$meta[] = array( 'key' => '_spw_instant', 'value' => '1' );
		}
		if ( $f['rating'] ) {
			$meta[] = array( 'key' => '_spw_rating', 'value' => $f['rating'], 'compare' => '>=', 'type' => 'DECIMAL(3,2)' );
		}
		if ( $f['vehicle'] ) {
			$sizes = array_keys( spw_vehicle_sizes() );
			$pos   = array_search( $f['vehicle'], $sizes, true );
			if ( false !== $pos ) {
				$meta[] = array( 'key' => '_spw_vehicle', 'value' => array_slice( $sizes, $pos ), 'compare' => 'IN' );
			}
		}
		if ( $f['date'] ) {
			$full = spw_full_spaces_on( $f['date'], $f['mode'] );
			if ( $full ) {
				$q->set( 'post__not_in', $full );
			}
		}
		if ( $tax ) {
			$tax['relation'] = 'AND';
			$q->set( 'tax_query', $tax );
		}
		switch ( $f['sort'] ) {
			case 'price':
				$pk                = $key ? $key : '_spw_daily';
				$meta['sort_rate'] = array( 'key' => $pk, 'value' => 0, 'compare' => '>', 'type' => 'DECIMAL(10,2)' );
				$q->set( 'orderby', array( 'sort_rate' => 'ASC' ) );
				break;
			case 'rating':
				$meta['sort_rating'] = array( 'key' => '_spw_rating', 'type' => 'DECIMAL(3,2)' );
				$q->set( 'orderby', array( 'sort_rating' => 'DESC', 'date' => 'DESC' ) );
				break;
			case 'new':
				$q->set( 'orderby', 'date' );
				$q->set( 'order', 'DESC' );
				break;
			default:
				// Recommended: rating weight then recency.
				$meta['sort_reviews'] = array( 'key' => '_spw_reviews', 'type' => 'NUMERIC' );
				$q->set( 'orderby', array( 'sort_reviews' => 'DESC', 'date' => 'DESC' ) );
		}
		if ( $meta ) {
			$meta['relation'] = 'AND';
			$q->set( 'meta_query', $meta );
		}
	}
);

/**
 * Restrict native search on the parking archive to spaces.
 */
add_filter(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() && ! $q->get( 'post_type' ) && isset( $_GET['parking'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$q->set( 'post_type', 'spw_space' );
		}
		return $q;
	}
);

/** Preserve the visitor's search when opening a result from a card or map. */
function spotwren_booking_link( $url ) {
	if ( ! is_post_type_archive( 'spw_space' ) && ! is_tax( array( 'spw_area', 'spw_type' ) ) ) {
		return $url;
	}
	$filters = spotwren_filters();
	return add_query_arg( array_filter( array( 'mode' => $filters['mode'], 'date' => $filters['date'] ) ), $url );
}
