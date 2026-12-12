<?php
/**
 * Listing search and filters on the listings archive, craft and
 * neighbourhood archives, and the makers directory.
 *
 * Query args (all optional):
 *   q         keyword
 *   craft     craft slug          area   neighbourhood slug
 *   kind      product|custom|workshop
 *   min, max  price range
 *   get       pickup|delivery|post (repeatable: get[]=…)
 *   rating    minimum average (e.g. 4)
 *   verified  1 = verified makers only
 *   sort      new|price-asc|price-desc|rating|soonest
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Active filters from the request, sanitised.
 *
 * @return array<string,mixed>
 */
function wynd_active_filters() {
	// phpcs:disable WordPress.Security.NonceVerification
	$g   = wp_unslash( $_GET );
	$get = isset( $g['get'] ) ? (array) $g['get'] : array();
	$f   = array(
		'q'        => isset( $g['q'] ) ? sanitize_text_field( $g['q'] ) : '',
		'craft'    => isset( $g['craft'] ) ? sanitize_title( $g['craft'] ) : '',
		'area'     => isset( $g['area'] ) ? sanitize_title( $g['area'] ) : '',
		'kind'     => isset( $g['kind'] ) && isset( wynd_kinds()[ $g['kind'] ] ) ? $g['kind'] : '',
		'min'      => isset( $g['min'] ) && '' !== $g['min'] ? max( 0, (float) $g['min'] ) : '',
		'max'      => isset( $g['max'] ) && '' !== $g['max'] ? max( 0, (float) $g['max'] ) : '',
		'get'      => array_values( array_intersect( array_keys( wynd_fulfilment_options() ), array_map( 'sanitize_key', $get ) ) ),
		'rating'   => isset( $g['rating'] ) ? min( 5, max( 0, (float) $g['rating'] ) ) : 0,
		'verified' => ! empty( $g['verified'] ) ? 1 : 0,
		'sort'     => isset( $g['sort'] ) ? sanitize_key( $g['sort'] ) : '',
	);
	// phpcs:enable
	return $f;
}

/**
 * Are any filters (beyond the base archive) applied? Used for noindex.
 *
 * @return bool
 */
function wynd_has_filters() {
	$f = wynd_active_filters();
	unset( $f['sort'] );
	foreach ( $f as $v ) {
		if ( ! empty( $v ) ) {
			return true;
		}
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	return ! empty( $_GET['sort'] );
}

/**
 * Apply filters to a listing query.
 *
 * @param WP_Query $q Query.
 * @param array    $f Filters.
 */
function wynd_apply_listing_filters( $q, $f ) {
	$meta = array( 'relation' => 'AND' );
	$tax  = array( 'relation' => 'AND' );

	if ( $f['q'] ) {
		$q->set( 's', $f['q'] );
	}
	if ( $f['craft'] && ! $q->is_tax( 'wynd_craft' ) ) {
		$tax[] = array(
			'taxonomy' => 'wynd_craft',
			'field'    => 'slug',
			'terms'    => $f['craft'],
		);
	}
	if ( $f['area'] && ! $q->is_tax( 'wynd_area' ) ) {
		$tax[] = array(
			'taxonomy' => 'wynd_area',
			'field'    => 'slug',
			'terms'    => $f['area'],
		);
	}
	if ( $f['kind'] ) {
		$meta[] = array(
			'key'   => '_wynd_kind',
			'value' => $f['kind'],
		);
	}
	if ( '' !== $f['min'] ) {
		$meta[] = array(
			'key'     => '_wynd_price',
			'value'   => $f['min'],
			'compare' => '>=',
			'type'    => 'DECIMAL(10,2)',
		);
	}
	if ( '' !== $f['max'] && $f['max'] > 0 ) {
		$meta[] = array(
			'key'     => '_wynd_price',
			'value'   => $f['max'],
			'compare' => '<=',
			'type'    => 'DECIMAL(10,2)',
		);
	}
	if ( $f['get'] ) {
		$any = array( 'relation' => 'OR' );
		foreach ( $f['get'] as $g ) {
			$any[] = array(
				'key'   => '_wynd_f_' . $g,
				'value' => '1',
			);
		}
		$meta[] = $any;
	}
	if ( $f['rating'] > 0 ) {
		$meta[] = array(
			'key'     => '_wynd_rating_avg',
			'value'   => $f['rating'],
			'compare' => '>=',
			'type'    => 'DECIMAL(3,2)',
		);
	}
	if ( $f['verified'] ) {
		$meta[] = array(
			'key'   => '_wynd_maker_verified',
			'value' => '1',
		);
	}

	switch ( $f['sort'] ) {
		case 'price-asc':
		case 'price-desc':
			$meta['price_clause'] = array(
				'key'  => '_wynd_price',
				'type' => 'DECIMAL(10,2)',
			);
			$q->set( 'orderby', array( 'price_clause' => 'price-asc' === $f['sort'] ? 'ASC' : 'DESC' ) );
			break;
		case 'rating':
			$meta['rating_clause'] = array(
				'key'  => '_wynd_rating_avg',
				'type' => 'DECIMAL(3,2)',
			);
			$meta['count_clause']  = array(
				'key'  => '_wynd_rating_count',
				'type' => 'NUMERIC',
			);
			$q->set(
				'orderby',
				array(
					'rating_clause' => 'DESC',
					'count_clause'  => 'DESC',
				)
			);
			break;
		case 'soonest':
			$meta['next_clause'] = array(
				'key'  => '_wynd_next_session',
				'type' => 'NUMERIC',
			);
			$q->set( 'orderby', array( 'next_clause' => 'ASC' ) );
			break;
		default:
			if ( 'workshop' === $f['kind'] ) {
				$meta['next_clause'] = array(
					'key'  => '_wynd_next_session',
					'type' => 'NUMERIC',
				);
				$q->set( 'orderby', array( 'next_clause' => 'ASC' ) );
			} else {
				$q->set(
					'orderby',
					array(
						'menu_order' => 'ASC',
						'date'       => 'DESC',
					)
				);
			}
	}

	if ( count( $meta ) > 1 ) {
		$q->set( 'meta_query', $meta );
	}
	if ( count( $tax ) > 1 ) {
		$existing = $q->get( 'tax_query' );
		$q->set( 'tax_query', $existing ? array_merge( array( 'relation' => 'AND' ), array( $existing ), array_slice( $tax, 1 ) ) : $tax );
	}
}

/**
 * Hook filters into the main archive queries.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}
		if ( $q->is_post_type_archive( 'wynd_listing' ) || $q->is_tax( array( 'wynd_craft', 'wynd_area' ) ) ) {
			if ( $q->is_tax() ) {
				$q->set( 'post_type', 'wynd_listing' );
			}
			$q->set( 'posts_per_page', 12 );
			wynd_apply_listing_filters( $q, wynd_active_filters() );
		} elseif ( $q->is_post_type_archive( 'wynd_maker' ) ) {
			$f   = wynd_active_filters();
			$tax = array();
			foreach ( array(
				'craft' => 'wynd_craft',
				'area'  => 'wynd_area',
			) as $k => $tx ) {
				if ( $f[ $k ] ) {
					$tax[] = array(
						'taxonomy' => $tx,
						'field'    => 'slug',
						'terms'    => $f[ $k ],
					);
				}
			}
			if ( $tax ) {
				$q->set( 'tax_query', $tax );
			}
			if ( $f['q'] ) {
				$q->set( 's', $f['q'] );
			}
			if ( $f['verified'] ) {
				$q->set(
					'meta_query',
					array(
						array(
							'key'   => '_wynd_verified',
							'value' => '1',
						),
					)
				);
			}
			$q->set( 'posts_per_page', 12 );
			$q->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				)
			);
		} elseif ( $q->is_search() && ! $q->get( 'post_type' ) ) {
			$q->set( 'post_type', array( 'wynd_listing', 'wynd_maker', 'post', 'page' ) );
		}
	}
);

/**
 * A plain WP_Query for listings, with filters (used by shortcodes / blocks).
 *
 * @param array $args    WP_Query args.
 * @param array $filters Filters (same keys as wynd_active_filters()).
 * @return WP_Query
 */
function wynd_listing_query( $args = array(), $filters = array() ) {
	$q = new WP_Query();
	$q->query_vars = wp_parse_args(
		$args,
		array(
			'post_type'           => 'wynd_listing',
			'post_status'         => 'publish',
			'posts_per_page'      => 8,
			'ignore_sticky_posts' => true,
		)
	);
	if ( $filters ) {
		wynd_apply_listing_filters( $q, wp_parse_args( $filters, array_fill_keys( array( 'q', 'craft', 'area', 'kind', 'min', 'max', 'sort' ), '' ) + array( 'get' => array(), 'rating' => 0, 'verified' => 0 ) ) );
	}
	$q->get_posts();
	return $q;
}
