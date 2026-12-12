<?php
/**
 * Content types: instrument listings, pro services and deals; families, brands and skills.
 *
 * @package BoomyardCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types, taxonomies and the "rejected" status.
 */
function boomyard_register_content_types() {
	register_post_type(
		'by_listing',
		array(
			'labels'          => array(
				'name'               => __( 'Equipment', 'boomyard-core' ),
				'singular_name'      => __( 'Equipment listing', 'boomyard-core' ),
				'add_new_item'       => __( 'Add listing', 'boomyard-core' ),
				'edit_item'          => __( 'Edit listing', 'boomyard-core' ),
				'search_items'       => __( 'Search listings', 'boomyard-core' ),
				'not_found'          => __( 'No listings found.', 'boomyard-core' ),
				'all_items'          => __( 'All listings', 'boomyard-core' ),
				'menu_name'          => __( 'Equipment', 'boomyard-core' ),
			),
			'public'          => true,
			'has_archive'     => 'equipment',
			'rewrite'         => array(
				'slug'       => 'rent',
				'with_front' => false,
			),
			'menu_icon'       => 'dashicons-admin-tools',
			'menu_position'   => 25,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt' ),
			'show_in_rest'    => false,
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'by_service',
		array(
			'labels'          => array(
				'name'          => __( 'Operator and site services', 'boomyard-core' ),
				'singular_name' => __( 'Service', 'boomyard-core' ),
				'add_new_item'  => __( 'Add service', 'boomyard-core' ),
				'edit_item'     => __( 'Edit service', 'boomyard-core' ),
				'all_items'     => __( 'All services', 'boomyard-core' ),
				'not_found'     => __( 'No services found.', 'boomyard-core' ),
			),
			'public'          => true,
			'has_archive'     => 'operators',
			'rewrite'         => array(
				'slug'       => 'service',
				'with_front' => false,
			),
			'menu_icon'       => 'dashicons-hammer',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt' ),
			'show_in_rest'    => false,
		)
	);

	register_post_type(
		'by_deal',
		array(
			'labels'          => array(
				'name'          => __( 'Bookings and quotes', 'boomyard-core' ),
				'singular_name' => __( 'Booking', 'boomyard-core' ),
				'edit_item'     => __( 'Booking', 'boomyard-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'boomyard',
			'supports'        => array( 'title', 'author' ),
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	register_taxonomy(
		'by_category',
		array( 'by_listing' ),
		array(
			'labels'            => array(
				'name'          => __( 'Equipment categories', 'boomyard-core' ),
				'singular_name' => __( 'Equipment category', 'boomyard-core' ),
				'all_items'     => __( 'All categories', 'boomyard-core' ),
				'edit_item'     => __( 'Edit category', 'boomyard-core' ),
				'add_new_item'  => __( 'Add category', 'boomyard-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'         => 'hire',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);

	register_taxonomy(
		'by_make',
		array( 'by_listing' ),
		array(
			'labels'            => array(
				'name'          => __( 'Makes', 'boomyard-core' ),
				'singular_name' => __( 'Make', 'boomyard-core' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'make',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'by_skill',
		array( 'by_service' ),
		array(
			'labels'            => array(
				'name'          => __( 'Service types', 'boomyard-core' ),
				'singular_name' => __( 'Service type', 'boomyard-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'operators-for',
				'with_front' => false,
			),
		)
	);

	register_post_status(
		'by_rejected',
		array(
			'label'                     => __( 'Changes requested', 'boomyard-core' ),
			'public'                    => false,
			'internal'                  => false,
			'protected'                 => true,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: count */
			'label_count'               => _n_noop( 'Changes requested <span class="count">(%s)</span>', 'Changes requested <span class="count">(%s)</span>', 'boomyard-core' ),
		)
	);

	add_image_size( 'by-card', 600, 450, true );
	add_image_size( 'by-large', 1200, 900, true );
}
add_action( 'init', 'boomyard_register_content_types' );

/**
 * Count a listing view (once per visitor session, not for the owner or bots).
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular( 'by_listing' ) ) {
			return;
		}
		$id = get_queried_object_id();
		if ( (int) get_post_field( 'post_author', $id ) === get_current_user_id() ) {
			return;
		}
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		if ( '' === $ua || preg_match( '/bot|crawl|spider|slurp/i', $ua ) ) {
			return;
		}
		$cookie = 'by_v' . $id;
		if ( isset( $_COOKIE[ $cookie ] ) ) {
			return;
		}
		update_post_meta( $id, '_by_views', (int) get_post_meta( $id, '_by_views', true ) + 1 );
		if ( ! headers_sent() ) {
			setcookie( $cookie, '1', time() + 6 * HOUR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
	}
);

/**
 * Saved (favourite) listings for a user.
 *
 * @param int $user_id User ID.
 * @return int[]
 */
function boomyard_saved_ids( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	return $user_id ? array_map( 'absint', (array) get_user_meta( $user_id, '_by_saved', true ) ) : array();
}

/**
 * How many members saved a listing.
 *
 * @param int $listing_id Listing ID.
 * @return int
 */
function boomyard_save_count( $listing_id ) {
	return (int) get_post_meta( $listing_id, '_by_saves', true );
}

/**
 * AJAX: save or unsave a listing.
 */
add_action(
	'wp_ajax_boomyard_toggle_save',
	function () {
		check_ajax_referer( 'boomyard_ajax', 'nonce' );
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		if ( ! $id || 'by_listing' !== get_post_type( $id ) ) {
			wp_send_json_error( array( 'message' => __( 'That listing no longer exists.', 'boomyard-core' ) ), 404 );
		}
		$saved = boomyard_saved_ids();
		$count = boomyard_save_count( $id );
		if ( in_array( $id, $saved, true ) ) {
			$saved = array_values( array_diff( $saved, array( $id ) ) );
			$on    = false;
			$count = max( 0, $count - 1 );
		} else {
			$saved[] = $id;
			$on      = true;
			++$count;
		}
		update_user_meta( get_current_user_id(), '_by_saved', array_slice( array_unique( $saved ), -500 ) );
		update_post_meta( $id, '_by_saves', $count );
		wp_send_json_success(
			array(
				'saved' => $on,
				'count' => $count,
			)
		);
	}
);
add_action(
	'wp_ajax_nopriv_boomyard_toggle_save',
	function () {
		wp_send_json_error( array( 'login' => boomyard_page_url( 'account' ) ), 401 );
	}
);
