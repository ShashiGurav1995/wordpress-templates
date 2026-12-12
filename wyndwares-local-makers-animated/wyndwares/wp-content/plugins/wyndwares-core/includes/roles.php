<?php
/**
 * User roles: buyer, maker, moderator. Keeps buyers and makers out of wp-admin.
 *
 * Buyers and makers do everything from the front-end dashboard. Moderators
 * get the marketplace screens in wp-admin and nothing else.
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capabilities for editing marketplace content types in wp-admin.
 *
 * @return string[]
 */
function wynd_item_caps() {
	return array(
		'edit_wynd_items',
		'edit_others_wynd_items',
		'edit_published_wynd_items',
		'edit_private_wynd_items',
		'publish_wynd_items',
		'read_private_wynd_items',
		'delete_wynd_items',
		'delete_others_wynd_items',
		'delete_published_wynd_items',
		'delete_private_wynd_items',
	);
}

/**
 * Create / refresh roles. Safe to call repeatedly.
 */
function wynd_add_roles() {
	remove_role( 'wynd_buyer' );
	remove_role( 'wynd_maker' );
	remove_role( 'wynd_moderator' );

	add_role(
		'wynd_buyer',
		__( 'Buyer', 'wyndwares-core' ),
		array( 'read' => true )
	);
	add_role(
		'wynd_maker',
		__( 'Maker', 'wyndwares-core' ),
		array(
			'read'      => true,
			'wynd_sell' => true,
		)
	);

	$mod = array(
		'read'              => true,
		'wynd_moderate'     => true,
		'moderate_comments' => true,
		'upload_files'      => true,
		'list_users'        => true,
	);
	foreach ( wynd_item_caps() as $cap ) {
		$mod[ $cap ] = true;
	}
	add_role( 'wynd_moderator', __( 'Marketplace moderator', 'wyndwares-core' ), $mod );

	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( array_merge( wynd_item_caps(), array( 'wynd_moderate', 'wynd_sell' ) ) as $cap ) {
			$admin->add_cap( $cap );
		}
	}
	update_option( 'wynd_roles_version', WYND_CORE_VERSION );
}

add_action(
	'init',
	function () {
		if ( WYND_CORE_VERSION !== get_option( 'wynd_roles_version' ) ) {
			wynd_add_roles();
		}
	},
	1
);

/**
 * Does this user belong in wp-admin?
 *
 * @param int $user_id User ID.
 * @return bool
 */
function wynd_user_uses_admin( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	return user_can( $user_id, 'edit_posts' ) || user_can( $user_id, 'wynd_moderate' );
}

/**
 * Send buyers and makers to their dashboard instead of wp-admin.
 */
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) || ! is_user_logged_in() ) {
			return;
		}
		global $pagenow;
		if ( 'admin-post.php' === $pagenow || 'async-upload.php' === $pagenow ) {
			return;
		}
		if ( ! wynd_user_uses_admin() ) {
			wp_safe_redirect( wynd_dashboard_url() );
			exit;
		}
	}
);

add_filter(
	'show_admin_bar',
	function ( $show ) {
		return ( is_user_logged_in() && ! wynd_user_uses_admin() ) ? false : $show;
	}
);

/**
 * After wp-login.php sign-in, buyers and makers land on their dashboard.
 */
add_filter(
	'login_redirect',
	function ( $redirect, $requested, $user ) {
		if ( $user instanceof WP_User && ! wynd_user_uses_admin( $user->ID ) ) {
			if ( ! $requested || false !== strpos( $requested, 'wp-admin' ) ) {
				return wynd_dashboard_url();
			}
		}
		return $redirect;
	},
	10,
	3
);
