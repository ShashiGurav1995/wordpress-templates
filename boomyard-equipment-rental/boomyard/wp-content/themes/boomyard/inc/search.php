<?php
/**
 * Search and filters for the machine and pro archives.
 *
 * Listing archive query args: s, family, brand, condition[], min, max, viewing, instant,
 * quotes, operator, delivery, pickup, verified, city, sort.
 * Pro archive query args: s, skill, remote, onsite, dropoff, max, sort.
 *
 * @package Boomyard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a filter value from the query string.
 *
 * @param string $key Key.
 * @return mixed
 */
function boomyard_filter( $key ) {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! isset( $_GET[ $key ] ) ) {
		return '';
	}
	if ( is_array( $_GET[ $key ] ) ) {
		return array_map( 'sanitize_key', wp_unslash( $_GET[ $key ] ) );
	}
	return sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
	// phpcs:enable
}

/**
 * Which filters are set (for chips, noindex and "clear").
 *
 * @return array key => label.
 */
function boomyard_active_filters() {
	if ( ! boomyard_core_active() ) {
		return array();
	}
	$on  = array();
	$fam = boomyard_filter( 'family' );
	if ( $fam && ! is_tax( 'by_category' ) ) {
		$t = get_term_by( 'slug', $fam, 'by_category' );
		if ( $t ) {
			$on['family'] = $t->name;
		}
	}
	$brand = boomyard_filter( 'brand' );
	if ( $brand && ! is_tax( 'by_make' ) ) {
		$t = get_term_by( 'slug', $brand, 'by_make' );
		if ( $t ) {
			$on['brand'] = $t->name;
		}
	}
	$cond = (array) boomyard_filter( 'condition' );
	foreach ( array_filter( $cond ) as $c ) {
		if ( boomyard_condition_label( $c ) ) {
			$on[ 'condition:' . $c ] = boomyard_condition_label( $c );
		}
	}
	$min = (int) boomyard_filter( 'min' );
	$max = (int) boomyard_filter( 'max' );
	if ( $min || $max ) {
		if ( $min && $max ) {
			$on['price'] = boomyard_money( $min ) . '–' . boomyard_money( $max );
		} elseif ( $min ) {
			/* translators: %s: price */
			$on['price'] = sprintf( __( 'From %s', 'boomyard' ), boomyard_money( $min ) );
		} else {
			/* translators: %s: price */
			$on['price'] = sprintf( __( 'Up to %s', 'boomyard' ), boomyard_money( $max ) );
		}
	}
	$flags = array(
		'operator' => __( 'Operator available', 'boomyard' ),
		'viewing' => __( 'Yard inspection', 'boomyard' ),
		'instant'   => __( 'Instant booking', 'boomyard' ),
		'quotes'   => __( 'Long-term quotes', 'boomyard' ),
		'delivery'     => __( 'Site delivery', 'boomyard' ),
		'pickup'   => __( 'Yard pickup', 'boomyard' ),
		'verified' => __( 'Verified owners', 'boomyard' ),
		'remote'   => __( 'Remote', 'boomyard' ),
		'onsite'   => __( 'Comes to you', 'boomyard' ),
		'dropoff'  => __( 'Drop-off workshop', 'boomyard' ),
	);
	foreach ( $flags as $k => $label ) {
		if ( boomyard_filter( $k ) ) {
			$on[ $k ] = $label;
		}
	}
	$city = boomyard_filter( 'city' );
	if ( $city ) {
		$on['city'] = $city;
	}
	$skill = boomyard_filter( 'skill' );
	if ( $skill && ! is_tax( 'by_skill' ) ) {
		$t = get_term_by( 'slug', $skill, 'by_skill' );
		if ( $t ) {
			$on['skill'] = $t->name;
		}
	}
	return $on;
}

/**
 * URL with one filter removed.
 *
 * @param string $key Filter key (condition:excellent for one condition).
 * @return string
 */
function boomyard_remove_filter_url( $key ) {
	if ( 0 === strpos( $key, 'condition:' ) ) {
		$keep = array_values( array_diff( (array) boomyard_filter( 'condition' ), array( substr( $key, 10 ) ) ) );
		$url  = remove_query_arg( array( 'condition', 'paged' ) );
		return $keep ? add_query_arg( 'condition', $keep, $url ) : $url;
	}
	if ( 'price' === $key ) {
		return remove_query_arg( array( 'min', 'max', 'paged' ) );
	}
	return remove_query_arg( array( $key, 'paged' ) );
}

/**
 * Is this a listing archive view (all, family or maker)?
 *
 * @param WP_Query $q Query.
 * @return bool
 */
function boomyard_is_listing_archive( $q ) {
	return $q->is_post_type_archive( 'by_listing' ) || $q->is_tax( 'by_category' ) || $q->is_tax( 'by_make' );
}

/**
 * Apply filters to the main archive queries.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() ) {
			return;
		}

		// Site search goes to machines unless asked otherwise.
		if ( $q->is_search() && ! $q->get( 'post_type' ) && boomyard_core_active() ) {
			$q->set( 'post_type', array( 'by_listing', 'by_service', 'post' ) );
		}

		if ( boomyard_is_listing_archive( $q ) ) {
			$q->set( 'post_type', 'by_listing' );
			$q->set( 'posts_per_page', 12 );
			$meta = array( 'relation' => 'AND' );
			$tax  = array( 'relation' => 'AND' );

			$meta['available'] = array(
				'relation' => 'OR',
				array( 'key' => '_by_paused', 'compare' => 'NOT EXISTS' ),
				array( 'key' => '_by_paused', 'value' => '1', 'compare' => '!=' ),
			);
			$fam = boomyard_filter( 'family' );
			if ( $fam ) {
				$tax[] = array( 'taxonomy' => 'by_category', 'field' => 'slug', 'terms' => $fam, 'include_children' => true );
			}
			$brand = boomyard_filter( 'brand' );
			if ( $brand ) {
				$tax[] = array( 'taxonomy' => 'by_make', 'field' => 'slug', 'terms' => $brand );
			}
			$cond = array_filter( (array) boomyard_filter( 'condition' ) );
			if ( $cond ) {
				$meta[] = array( 'key' => '_by_condition', 'value' => $cond, 'compare' => 'IN' );
			}
			$min = (int) boomyard_filter( 'min' );
			$max = (int) boomyard_filter( 'max' );
			if ( $min ) {
				$meta[] = array( 'key' => '_by_price', 'value' => $min, 'compare' => '>=', 'type' => 'NUMERIC' );
			}
			if ( $max ) {
				$meta[] = array( 'key' => '_by_price', 'value' => $max, 'compare' => '<=', 'type' => 'NUMERIC' );
			}
			foreach ( array( 'viewing', 'instant', 'quotes', 'operator' ) as $flag ) {
				if ( boomyard_filter( $flag ) ) {
					$meta[] = array( 'key' => '_by_' . $flag, 'value' => '1' );
				}
			}
			if ( boomyard_filter( 'delivery' ) ) {
				$meta[] = array( 'key' => '_by_fulfil', 'value' => array( 'both', 'delivery' ), 'compare' => 'IN' );
			}
			if ( boomyard_filter( 'pickup' ) ) {
				$meta[] = array( 'key' => '_by_fulfil', 'value' => array( 'both', 'pickup' ), 'compare' => 'IN' );
			}
			$city = boomyard_filter( 'city' );
			if ( $city ) {
				$meta[] = array( 'key' => '_by_city', 'value' => $city, 'compare' => 'LIKE' );
			}
			if ( boomyard_filter( 'verified' ) ) {
				$ids = get_users(
					array(
						'meta_key'   => '_by_verified', // phpcs:ignore WordPress.DB.SlowDBQuery
						'meta_value' => 'verified', // phpcs:ignore WordPress.DB.SlowDBQuery
						'fields'     => 'ID',
					)
				);
				$q->set( 'author__in', $ids ? array_map( 'intval', $ids ) : array( 0 ) );
			}

			switch ( boomyard_filter( 'sort' ) ) {
				case 'price-low':
					$meta['price_sort'] = array( 'key' => '_by_price', 'type' => 'NUMERIC' );
					$q->set( 'orderby', array( 'price_sort' => 'ASC' ) );
					break;
				case 'price-high':
					$meta['price_sort'] = array( 'key' => '_by_price', 'type' => 'NUMERIC' );
					$q->set( 'orderby', array( 'price_sort' => 'DESC' ) );
					break;
				case 'popular':
					$meta['views_sort'] = array(
						'relation' => 'OR',
						array( 'key' => '_by_views', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_by_views', 'type' => 'NUMERIC' ),
					);
					$q->set( 'meta_key', '_by_views' ); // phpcs:ignore WordPress.DB.SlowDBQuery
					$q->set( 'orderby', array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ) );
					unset( $meta['views_sort'] );
					break;
				default:
					$q->set( 'orderby', 'date' );
					$q->set( 'order', 'DESC' );
			}
			if ( count( $meta ) > 1 ) {
				$q->set( 'meta_query', $meta );
			}
			if ( count( $tax ) > 1 ) {
				$existing = (array) $q->get( 'tax_query' );
				$q->set( 'tax_query', array_merge( $tax, array_filter( $existing ) ) );
			}
			return;
		}

		if ( $q->is_post_type_archive( 'by_service' ) || $q->is_tax( 'by_skill' ) ) {
			$q->set( 'post_type', 'by_service' );
			$q->set( 'posts_per_page', 12 );
			$meta  = array( 'relation' => 'AND' );
			$skill = boomyard_filter( 'skill' );
			if ( $skill ) {
				$q->set( 'tax_query', array( array( 'taxonomy' => 'by_skill', 'field' => 'slug', 'terms' => $skill ) ) );
			}
			foreach ( array( 'remote', 'onsite', 'dropoff' ) as $flag ) {
				if ( boomyard_filter( $flag ) ) {
					$meta[] = array( 'key' => '_by_' . $flag, 'value' => '1' );
				}
			}
			$max = (int) boomyard_filter( 'max' );
			if ( $max ) {
				$meta[] = array( 'key' => '_by_from', 'value' => $max, 'compare' => '<=', 'type' => 'NUMERIC' );
			}
			if ( 'price-low' === boomyard_filter( 'sort' ) ) {
				$meta['from_sort'] = array( 'key' => '_by_from', 'type' => 'NUMERIC' );
				$q->set( 'orderby', array( 'from_sort' => 'ASC' ) );
			}
			if ( count( $meta ) > 1 ) {
				$q->set( 'meta_query', $meta );
			}
			return;
		}

		if ( $q->is_author() ) {
			$q->set( 'posts_per_page', 12 );
		}
	}
);

/**
 * Sort options for the listing archive.
 *
 * @return array
 */
function boomyard_sort_options() {
	return array(
		''           => __( 'Newest first', 'boomyard' ),
		'price-low'  => __( 'Price, low to high', 'boomyard' ),
		'price-high' => __( 'Price, high to low', 'boomyard' ),
		'popular'    => __( 'Most viewed', 'boomyard' ),
	);
}

/**
 * Hidden inputs that keep the current filters when another form is submitted.
 *
 * @param array $skip Keys to leave out.
 */
function boomyard_keep_filters( $skip = array() ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	foreach ( $_GET as $k => $v ) {
		$k = sanitize_key( $k );
		if ( in_array( $k, $skip, true ) || 'paged' === $k ) {
			continue;
		}
		foreach ( (array) $v as $one ) {
			printf( '<input type="hidden" name="%1$s" value="%2$s">', esc_attr( is_array( $v ) ? $k . '[]' : $k ), esc_attr( sanitize_text_field( wp_unslash( $one ) ) ) );
		}
	}
}
