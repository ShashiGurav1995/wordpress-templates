<?php
/**
 * Content types: instrument listings, pro services and deals; families, brands and skills.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types, taxonomies and the "rejected" status.
 */
function resonest_register_content_types() {
	register_post_type(
		'rn_listing',
		array(
			'labels'          => array(
				'name'               => __( 'Listings', 'resonest-core' ),
				'singular_name'      => __( 'Listing', 'resonest-core' ),
				'add_new_item'       => __( 'Add listing', 'resonest-core' ),
				'edit_item'          => __( 'Edit listing', 'resonest-core' ),
				'search_items'       => __( 'Search listings', 'resonest-core' ),
				'not_found'          => __( 'No listings found.', 'resonest-core' ),
				'all_items'          => __( 'All listings', 'resonest-core' ),
				'menu_name'          => __( 'Listings', 'resonest-core' ),
			),
			'public'          => true,
			'has_archive'     => 'instruments',
			'rewrite'         => array(
				'slug'       => 'instrument',
				'with_front' => false,
			),
			'menu_icon'       => 'dashicons-format-audio',
			'menu_position'   => 25,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt' ),
			'show_in_rest'    => false,
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'rn_service',
		array(
			'labels'          => array(
				'name'          => __( 'Pro services', 'resonest-core' ),
				'singular_name' => __( 'Pro service', 'resonest-core' ),
				'add_new_item'  => __( 'Add pro service', 'resonest-core' ),
				'edit_item'     => __( 'Edit pro service', 'resonest-core' ),
				'all_items'     => __( 'All pro services', 'resonest-core' ),
				'not_found'     => __( 'No pro services found.', 'resonest-core' ),
			),
			'public'          => true,
			'has_archive'     => 'pros',
			'rewrite'         => array(
				'slug'       => 'pro-service',
				'with_front' => false,
			),
			'menu_icon'       => 'dashicons-hammer',
			'menu_position'   => 26,
			'supports'        => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt' ),
			'show_in_rest'    => false,
		)
	);

	register_post_type(
		'rn_deal',
		array(
			'labels'          => array(
				'name'          => __( 'Deals and bookings', 'resonest-core' ),
				'singular_name' => __( 'Deal', 'resonest-core' ),
				'edit_item'     => __( 'Deal', 'resonest-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'resonest',
			'supports'        => array( 'title', 'author' ),
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	register_taxonomy(
		'rn_family',
		array( 'rn_listing' ),
		array(
			'labels'            => array(
				'name'          => __( 'Instrument families', 'resonest-core' ),
				'singular_name' => __( 'Instrument family', 'resonest-core' ),
				'all_items'     => __( 'All families', 'resonest-core' ),
				'edit_item'     => __( 'Edit family', 'resonest-core' ),
				'add_new_item'  => __( 'Add family', 'resonest-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'         => 'used',
				'with_front'   => false,
				'hierarchical' => true,
			),
		)
	);

	register_taxonomy(
		'rn_brand',
		array( 'rn_listing' ),
		array(
			'labels'            => array(
				'name'          => __( 'Makers', 'resonest-core' ),
				'singular_name' => __( 'Maker', 'resonest-core' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'maker',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'rn_skill',
		array( 'rn_service' ),
		array(
			'labels'            => array(
				'name'          => __( 'Service types', 'resonest-core' ),
				'singular_name' => __( 'Service type', 'resonest-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'pros-for',
				'with_front' => false,
			),
		)
	);

	register_post_status(
		'rn_rejected',
		array(
			'label'                     => __( 'Changes requested', 'resonest-core' ),
			'public'                    => false,
			'internal'                  => false,
			'protected'                 => true,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			/* translators: %s: count */
			'label_count'               => _n_noop( 'Changes requested <span class="count">(%s)</span>', 'Changes requested <span class="count">(%s)</span>', 'resonest-core' ),
		)
	);

	add_image_size( 'rn-card', 600, 450, true );
	add_image_size( 'rn-large', 1200, 900, true );
}
add_action( 'init', 'resonest_register_content_types' );

/**
 * Count a listing view (once per visitor session, not for the owner or bots).
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_singular( 'rn_listing' ) ) {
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
		$cookie = 'rn_v' . $id;
		if ( isset( $_COOKIE[ $cookie ] ) ) {
			return;
		}
		update_post_meta( $id, '_rn_views', (int) get_post_meta( $id, '_rn_views', true ) + 1 );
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
function resonest_saved_ids( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	return $user_id ? array_map( 'absint', (array) get_user_meta( $user_id, '_rn_saved', true ) ) : array();
}

/**
 * How many members saved a listing.
 *
 * @param int $listing_id Listing ID.
 * @return int
 */
function resonest_save_count( $listing_id ) {
	return (int) get_post_meta( $listing_id, '_rn_saves', true );
}

/**
 * AJAX: save or unsave a listing.
 */
add_action(
	'wp_ajax_resonest_toggle_save',
	function () {
		check_ajax_referer( 'resonest_ajax', 'nonce' );
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		if ( ! $id || 'rn_listing' !== get_post_type( $id ) ) {
			wp_send_json_error( array( 'message' => __( 'That listing no longer exists.', 'resonest-core' ) ), 404 );
		}
		$saved = resonest_saved_ids();
		$count = resonest_save_count( $id );
		if ( in_array( $id, $saved, true ) ) {
			$saved = array_values( array_diff( $saved, array( $id ) ) );
			$on    = false;
			$count = max( 0, $count - 1 );
		} else {
			$saved[] = $id;
			$on      = true;
			++$count;
		}
		update_user_meta( get_current_user_id(), '_rn_saved', array_slice( array_unique( $saved ), -500 ) );
		update_post_meta( $id, '_rn_saves', $count );
		wp_send_json_success(
			array(
				'saved' => $on,
				'count' => $count,
			)
		);
	}
);
add_action(
	'wp_ajax_nopriv_resonest_toggle_save',
	function () {
		wp_send_json_error( array( 'login' => resonest_page_url( 'account' ) ), 401 );
	}
);
