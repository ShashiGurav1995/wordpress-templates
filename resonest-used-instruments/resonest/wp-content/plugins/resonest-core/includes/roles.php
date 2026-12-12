<?php
/**
 * Roles: buyer, seller, pro and moderator. Members live on the front end.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create the marketplace roles and give admins the marketplace capabilities.
 */
function resonest_core_add_roles() {
	$base = array(
		'read'    => true,
		'rn_buy'  => true,
		'level_0' => true,
	);
	remove_role( 'rn_buyer' );
	remove_role( 'rn_seller' );
	remove_role( 'rn_pro' );
	remove_role( 'rn_moderator' );
	add_role( 'rn_buyer', __( 'Buyer', 'resonest-core' ), $base );
	add_role( 'rn_seller', __( 'Seller', 'resonest-core' ), $base + array( 'rn_sell' => true, 'upload_files' => true ) );
	add_role( 'rn_pro', __( 'Pro (service provider)', 'resonest-core' ), $base + array( 'rn_sell' => true, 'rn_provide' => true, 'upload_files' => true ) );
	add_role(
		'rn_moderator',
		__( 'Marketplace moderator', 'resonest-core' ),
		$base + array(
			'rn_moderate'         => true,
			'edit_posts'          => true,
			'edit_others_posts'   => true,
			'edit_published_posts'=> true,
			'publish_posts'       => true,
			'delete_others_posts' => true,
			'list_users'          => true,
			'upload_files'        => true,
		)
	);
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( array( 'rn_buy', 'rn_sell', 'rn_provide', 'rn_moderate' ) as $cap ) {
			$admin->add_cap( $cap );
		}
	}
	update_option( 'default_role', 'rn_buyer' );
	update_option( 'users_can_register', 1 );
}

/**
 * Member profile URLs live at /member/{nicename}/.
 */
function resonest_core_member_base() {
	global $wp_rewrite;
	$wp_rewrite->author_base = 'member';
}
add_action( 'init', 'resonest_core_member_base', 1 );

/**
 * Profile pages should exist for members with no blog posts: count their listings and services.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_author() ) {
			$q->set( 'post_type', array( 'rn_listing' ) );
			$q->set( 'posts_per_page', 12 );
		}
	}
);

/**
 * Keep marketplace members out of wp-admin; send them to their dashboard.
 */
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! is_user_logged_in() ) {
			return;
		}
		if ( current_user_can( 'edit_posts' ) || current_user_can( 'rn_moderate' ) ) {
			return;
		}
		$script = isset( $_SERVER['PHP_SELF'] ) ? basename( sanitize_text_field( wp_unslash( $_SERVER['PHP_SELF'] ) ) ) : '';
		if ( in_array( $script, array( 'admin-post.php', 'async-upload.php' ), true ) ) {
			return;
		}
		wp_safe_redirect( resonest_dashboard_url() );
		exit;
	}
);

/**
 * No toolbar for members.
 */
add_filter(
	'show_admin_bar',
	function ( $show ) {
		return ( current_user_can( 'edit_posts' ) || current_user_can( 'rn_moderate' ) ) ? $show : false;
	}
);

/**
 * Members can only see their own uploads in the media modal.
 */
add_filter(
	'ajax_query_attachments_args',
	function ( $query ) {
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			$query['author'] = get_current_user_id();
		}
		return $query;
	}
);

/**
 * Send members to their dashboard after a wp-login.php sign-in.
 */
add_filter(
	'login_redirect',
	function ( $to, $requested, $user ) {
		if ( $user instanceof WP_User && ! user_can( $user, 'edit_posts' ) && ! user_can( $user, 'rn_moderate' ) ) {
			return $requested && false === strpos( $requested, 'wp-admin' ) ? $requested : resonest_dashboard_url();
		}
		return $to;
	},
	10,
	3
);
