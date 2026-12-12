<?php
/**
 * Content types: listings, maker profiles, orders/bookings, message threads,
 * reports; craft and neighbourhood taxonomies.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register everything.
 */
function wynd_register_content_types() {
	$item_caps = array(
		'capability_type' => array( 'wynd_item', 'wynd_items' ),
		'map_meta_cap'    => true,
	);

	register_post_type(
		'wynd_listing',
		array_merge(
			$item_caps,
			array(
				'labels'        => array(
					'name'               => __( 'Listings', 'wyndwares-core' ),
					'singular_name'      => __( 'Listing', 'wyndwares-core' ),
					'add_new_item'       => __( 'Add listing', 'wyndwares-core' ),
					'edit_item'          => __( 'Edit listing', 'wyndwares-core' ),
					'search_items'       => __( 'Search listings', 'wyndwares-core' ),
					'not_found'          => __( 'No listings found.', 'wyndwares-core' ),
					'all_items'          => __( 'All listings', 'wyndwares-core' ),
					'menu_name'          => __( 'Marketplace', 'wyndwares-core' ),
					'archives'           => __( 'Handmade near you', 'wyndwares-core' ),
					'view_items'         => __( 'Browse listings', 'wyndwares-core' ),
				),
				'description'   => __( 'Handmade goods, made-to-order commissions and workshops from local makers.', 'wyndwares-core' ),
				'public'        => true,
				'has_archive'   => 'listings',
				'rewrite'       => array(
					'slug'       => 'listings',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-store',
				'menu_position' => 25,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author' ),
				'show_in_rest'  => true,
				'taxonomies'    => array( 'wynd_craft', 'wynd_area' ),
			)
		)
	);

	register_post_type(
		'wynd_maker',
		array_merge(
			$item_caps,
			array(
				'labels'       => array(
					'name'          => __( 'Makers', 'wyndwares-core' ),
					'singular_name' => __( 'Maker', 'wyndwares-core' ),
					'add_new_item'  => __( 'Add maker profile', 'wyndwares-core' ),
					'edit_item'     => __( 'Edit maker profile', 'wyndwares-core' ),
					'all_items'     => __( 'Maker profiles', 'wyndwares-core' ),
					'archives'      => __( 'Local makers', 'wyndwares-core' ),
				),
				'description'  => __( 'Independent makers selling on the marketplace.', 'wyndwares-core' ),
				'public'       => true,
				'has_archive'  => 'makers',
				'rewrite'      => array(
					'slug'       => 'makers',
					'with_front' => false,
				),
				'show_in_menu' => 'edit.php?post_type=wynd_listing',
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author' ),
				'show_in_rest' => true,
				'taxonomies'   => array( 'wynd_craft', 'wynd_area' ),
			)
		)
	);

	$private = array_merge(
		$item_caps,
		array(
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'edit.php?post_type=wynd_listing',
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'show_in_rest'        => false,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);

	register_post_type(
		'wynd_order',
		array_merge(
			$private,
			array(
				'labels'   => array(
					'name'          => __( 'Orders & bookings', 'wyndwares-core' ),
					'singular_name' => __( 'Order', 'wyndwares-core' ),
					'edit_item'     => __( 'Order details', 'wyndwares-core' ),
				),
				'supports' => array( 'title', 'author' ),
			)
		)
	);

	register_post_type(
		'wynd_thread',
		array_merge(
			$private,
			array(
				'labels'   => array(
					'name'          => __( 'Conversations', 'wyndwares-core' ),
					'singular_name' => __( 'Conversation', 'wyndwares-core' ),
				),
				'supports' => array( 'title' ),
			)
		)
	);

	register_post_type(
		'wynd_report',
		array_merge(
			$private,
			array(
				'labels'   => array(
					'name'          => __( 'Reports', 'wyndwares-core' ),
					'singular_name' => __( 'Report', 'wyndwares-core' ),
				),
				'supports' => array( 'title' ),
			)
		)
	);

	$tax_caps = array(
		'manage_terms' => 'wynd_moderate',
		'edit_terms'   => 'wynd_moderate',
		'delete_terms' => 'wynd_moderate',
		'assign_terms' => 'edit_wynd_items',
	);

	register_taxonomy(
		'wynd_craft',
		array( 'wynd_listing', 'wynd_maker' ),
		array(
			'labels'            => array(
				'name'          => __( 'Crafts', 'wyndwares-core' ),
				'singular_name' => __( 'Craft', 'wyndwares-core' ),
				'all_items'     => __( 'All crafts', 'wyndwares-core' ),
				'edit_item'     => __( 'Edit craft', 'wyndwares-core' ),
				'add_new_item'  => __( 'Add craft', 'wyndwares-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'handmade',
				'with_front' => false,
			),
			'capabilities'      => $tax_caps,
		)
	);

	register_taxonomy(
		'wynd_area',
		array( 'wynd_listing', 'wynd_maker' ),
		array(
			'labels'            => array(
				'name'          => __( 'Neighbourhoods', 'wyndwares-core' ),
				'singular_name' => __( 'Neighbourhood', 'wyndwares-core' ),
				'all_items'     => __( 'All neighbourhoods', 'wyndwares-core' ),
				'edit_item'     => __( 'Edit neighbourhood', 'wyndwares-core' ),
				'add_new_item'  => __( 'Add neighbourhood', 'wyndwares-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'near',
				'with_front' => false,
			),
			'capabilities'      => $tax_caps,
		)
	);
}
add_action( 'init', 'wynd_register_content_types', 5 );

/**
 * Keep derived, query-friendly meta in step whenever a listing is saved.
 *
 * - one boolean meta per fulfilment option (filterable without LIKE)
 * - next upcoming workshop session (sortable)
 * - maker's verified flag (filterable)
 * - neighbourhood inherited from the maker when none is set
 *
 * @param int $post_id Listing ID.
 */
function wynd_sync_listing_meta( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || 'wynd_listing' !== get_post_type( $post_id ) ) {
		return;
	}
	$fulfil = (array) get_post_meta( $post_id, '_wynd_fulfil', true );
	foreach ( array_keys( wynd_fulfilment_options() ) as $f ) {
		update_post_meta( $post_id, '_wynd_f_' . $f, in_array( $f, $fulfil, true ) ? 1 : 0 );
	}

	$maker = (int) get_post_meta( $post_id, '_wynd_maker', true );
	if ( ! $maker ) {
		$maker = wynd_maker_id_for_user( (int) get_post_field( 'post_author', $post_id ) );
		if ( $maker ) {
			update_post_meta( $post_id, '_wynd_maker', $maker );
		}
	}
	update_post_meta( $post_id, '_wynd_maker_verified', ( $maker && wynd_is_verified( $maker ) ) ? 1 : 0 );

	if ( $maker && ! wynd_post_area( $post_id ) ) {
		$areas = wp_get_object_terms( $maker, 'wynd_area', array( 'fields' => 'ids' ) );
		if ( $areas && ! is_wp_error( $areas ) ) {
			wp_set_object_terms( $post_id, $areas, 'wynd_area' );
		}
	}

	wynd_refresh_next_session( $post_id );

	if ( '' === get_post_meta( $post_id, '_wynd_rating_avg', true ) ) {
		update_post_meta( $post_id, '_wynd_rating_avg', 0 );
		update_post_meta( $post_id, '_wynd_rating_count', 0 );
	}
	if ( '' === get_post_meta( $post_id, '_wynd_price', true ) ) {
		update_post_meta( $post_id, '_wynd_price', 0 );
	}
}
add_action( 'save_post_wynd_listing', 'wynd_sync_listing_meta', 30 );

/**
 * Next upcoming session timestamp ("9999…" when none, so it sorts last).
 *
 * @param int $post_id Listing ID.
 */
function wynd_refresh_next_session( $post_id ) {
	$sessions = wynd_listing_sessions( $post_id );
	$next     = 9999999999;
	foreach ( $sessions as $s ) {
		if ( $s['left'] > 0 ) {
			$next = $s['ts'];
			break;
		}
	}
	update_post_meta( $post_id, '_wynd_next_session', $next );
}

/**
 * When a maker's verified flag or area changes, push it to their listings.
 *
 * @param int $maker_id Maker post ID.
 */
function wynd_sync_maker_listings( $maker_id ) {
	$ids = get_posts(
		array(
			'post_type'      => 'wynd_listing',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_wynd_maker', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $maker_id, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	$v = wynd_is_verified( $maker_id ) ? 1 : 0;
	foreach ( $ids as $id ) {
		update_post_meta( $id, '_wynd_maker_verified', $v );
	}
}

/**
 * Daily housekeeping: roll workshop "next session" forward.
 */
add_action(
	'wynd_daily',
	function () {
		$ids = get_posts(
			array(
				'post_type'      => 'wynd_listing',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_wynd_kind', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 'workshop', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		foreach ( $ids as $id ) {
			wynd_refresh_next_session( $id );
		}
	}
);

/**
 * Keep marketplace message / review comments out of the generic comment
 * lists (recent comments widget, comment feeds); they are rendered by the
 * marketplace itself.
 */
add_action(
	'pre_get_comments',
	function ( $q ) {
		if ( ! empty( $q->query_vars['type'] ) || ! empty( $q->query_vars['type__in'] ) ) {
			return;
		}
		if ( is_admin() && wynd_can_moderate() && isset( $_GET['comment_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$not = array_filter( (array) $q->query_vars['type__not_in'] );
		$q->query_vars['type__not_in'] = array_merge( $not, array( 'wynd_message' ) );
		if ( ! is_admin() ) {
			$q->query_vars['type__not_in'][] = 'wynd_review';
		}
	}
);

/**
 * Add review / message types to the admin comment type filter.
 */
add_filter(
	'admin_comment_types_dropdown',
	function ( $types ) {
		$types['wynd_review'] = __( 'Marketplace reviews', 'wyndwares-core' );
		return $types;
	}
);
