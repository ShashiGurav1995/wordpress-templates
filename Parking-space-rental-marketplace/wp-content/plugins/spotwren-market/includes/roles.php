<?php
/**
 * Driver and host roles.
 *
 * @package SpotwrenMarket
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add roles. Hosts get upload_files so listing photos can be attached.
 */
function spw_add_roles() {
	add_role( 'spw_driver', __( 'Driver', 'spotwren' ), array( 'read' => true ) );
	add_role(
		'spw_host',
		__( 'Host', 'spotwren' ),
		array(
			'read'         => true,
			'upload_files' => true,
		)
	);
	// Moderators work the review queue in wp-admin; they cannot change settings, plugins or users.
	add_role(
		'spw_moderator',
		__( 'Marketplace moderator', 'spotwren' ),
		array(
			'read'                 => true,
			'edit_posts'           => true,
			'edit_others_posts'    => true,
			'edit_published_posts' => true,
			'publish_posts'        => true,
			'delete_others_posts'  => true,
			'upload_files'         => true,
			'moderate_comments'    => true,
		)
	);
}

/**
 * Keep drivers and hosts out of wp-admin and hide the toolbar for them.
 */
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! is_user_logged_in() || current_user_can( 'edit_posts' ) ) {
			return;
		}
		$script = isset( $_SERVER['SCRIPT_NAME'] ) ? basename( sanitize_text_field( wp_unslash( $_SERVER['SCRIPT_NAME'] ) ) ) : '';
		if ( in_array( $script, array( 'admin-post.php', 'async-upload.php' ), true ) ) {
			return;
		}
		wp_safe_redirect( spw_page_url( 'account' ) );
		exit;
	}
);

add_filter(
	'show_admin_bar',
	function ( $show ) {
		return current_user_can( 'edit_posts' ) ? $show : false;
	}
);

/**
 * Hosts may only see their own uploads in the media modal.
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
 * Send people who log in through wp-login.php to their account.
 */
add_filter(
	'login_redirect',
	function ( $redirect, $requested, $user ) {
		if ( $user instanceof WP_User && ! user_can( $user, 'edit_posts' ) && ( ! $requested || false !== strpos( $requested, 'wp-admin' ) ) ) {
			return spw_page_url( 'account' );
		}
		return $redirect;
	},
	10,
	3
);

/**
 * Host profiles live at /host/{nicename}/.
 */
add_action(
	'init',
	function () {
		global $wp_rewrite;
		$wp_rewrite->author_base = 'host';
	}
);
