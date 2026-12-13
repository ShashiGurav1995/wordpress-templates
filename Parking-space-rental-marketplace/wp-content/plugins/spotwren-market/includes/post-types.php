<?php
/**
 * Space post type, taxonomies and meta.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the spw_space post type and its taxonomies.
 */
function spw_register_content_types() {
	// Taxonomies first, so /parking/area/... rules are matched before the space permalink rules.
	register_taxonomy(
		'spw_area',
		'spw_space',
		array(
			'labels'            => array(
				'name'          => __( 'Areas', 'spotwren' ),
				'singular_name' => __( 'Area', 'spotwren' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'parking/area', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'spw_type',
		'spw_space',
		array(
			'labels'            => array(
				'name'          => __( 'Space types', 'spotwren' ),
				'singular_name' => __( 'Space type', 'spotwren' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'parking/type', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'spw_feature',
		'spw_space',
		array(
			'labels'             => array(
				'name'          => __( 'Features', 'spotwren' ),
				'singular_name' => __( 'Feature', 'spotwren' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'hierarchical'       => true,
			'show_in_rest'       => true,
			'publicly_queryable' => false,
			'rewrite'            => false,
		)
	);

	register_post_type(
		'spw_space',
		array(
			'labels'          => array(
				'name'               => __( 'Spaces', 'spotwren' ),
				'singular_name'      => __( 'Space', 'spotwren' ),
				'add_new_item'       => __( 'Add space', 'spotwren' ),
				'edit_item'          => __( 'Edit space', 'spotwren' ),
				'all_items'          => __( 'All spaces', 'spotwren' ),
				'search_items'       => __( 'Search spaces', 'spotwren' ),
				'not_found'          => __( 'No spaces found.', 'spotwren' ),
				'menu_name'          => __( 'Parkluma spaces', 'spotwren' ),
			),
			'public'          => true,
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-car',
			'menu_position'   => 25,
			'has_archive'     => 'parking',
			'rewrite'         => array( 'slug' => 'parking', 'with_front' => false ),
			'supports'        => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt' ),
			'capability_type' => 'post',
		)
	);

	$meta = array(
		'_spw_hourly'   => 'number',
		'_spw_daily'    => 'number',
		'_spw_monthly'  => 'number',
		'_spw_capacity' => 'integer',
		'_spw_rating'   => 'number',
		'_spw_reviews'  => 'integer',
		'_spw_instant'  => 'boolean',
		'_spw_lat'      => 'number',
		'_spw_lng'      => 'number',
	);
	foreach ( $meta as $key => $type ) {
		register_post_meta(
			'spw_space',
			$key,
			array(
				'type'          => $type,
				'single'        => true,
				'show_in_rest'  => false,
				'auth_callback' => function () {
					return current_user_can( 'edit_others_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'spw_register_content_types' );

/**
 * Space summary used by cards, map pins and comparison.
 *
 * @param int $id Space ID.
 * @return array
 */
function spw_space_data( $id ) {
	$area  = spw_space_area( $id );
	$type  = spw_space_type( $id );
	$feats = get_the_terms( $id, 'spw_feature' );
	$alat  = $area && isset( spw_areas()[ $area->slug ] ) ? spw_areas()[ $area->slug ]['lat'] : 41.8837;
	$alng  = $area && isset( spw_areas()[ $area->slug ] ) ? spw_areas()[ $area->slug ]['lng'] : -87.6290;
	$lat   = (float) get_post_meta( $id, '_spw_lat', true );
	$lng   = (float) get_post_meta( $id, '_spw_lng', true );
	return array(
		'id'       => $id,
		'title'    => get_the_title( $id ),
		'url'      => get_permalink( $id ),
		'area'     => $area ? $area->name : '',
		'areaSlug' => $area ? $area->slug : '',
		'type'     => $type ? $type->name : '',
		'rates'    => spw_rates( $id ),
		'rating'   => (float) get_post_meta( $id, '_spw_rating', true ),
		'reviews'  => (int) get_post_meta( $id, '_spw_reviews', true ),
		'instant'  => (bool) get_post_meta( $id, '_spw_instant', true ),
		'capacity' => max( 1, (int) get_post_meta( $id, '_spw_capacity', true ) ),
		'vehicle'  => spw_vehicle_sizes()[ get_post_meta( $id, '_spw_vehicle', true ) ] ?? '',
		'features' => $feats && ! is_wp_error( $feats ) ? wp_list_pluck( $feats, 'name' ) : array(),
		'lat'      => $lat ? $lat : $alat,
		'lng'      => $lng ? $lng : $alng,
		'cross'    => (string) get_post_meta( $id, '_spw_cross', true ),
		'policy'   => spw_policies()[ get_post_meta( $id, '_spw_cancel', true ) ]['label'] ?? '',
		'access'   => (string) get_post_meta( $id, '_spw_access', true ),
		'host'     => (int) get_post_field( 'post_author', $id ),
		'image'    => get_the_post_thumbnail_url( $id, 'spw-card' ),
	);
}

/**
 * Every space carries rating, review and rate meta so meta-based sorting never drops it.
 */
add_action(
	'save_post_spw_space',
	function ( $id ) {
		foreach ( array( '_spw_rating', '_spw_reviews', '_spw_hourly', '_spw_daily', '_spw_monthly', '_spw_instant' ) as $k ) {
			if ( ! metadata_exists( 'post', $id, $k ) ) {
				update_post_meta( $id, $k, 0 );
			}
		}
	},
	20
);

/**
 * Edits by a host send a published space back to moderation.
 */
add_filter(
	'wp_insert_post_data',
	function ( $data, $postarr ) {
		if ( 'spw_space' === $data['post_type'] && 'publish' === $data['post_status'] && ! current_user_can( 'publish_posts' ) ) {
			$data['post_status'] = 'pending';
		}
		return $data;
	},
	10,
	2
);
