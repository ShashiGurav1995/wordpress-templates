<?php
/**
 * Saved listings and makers ("hearts").
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Saved IDs for a user.
 *
 * @param int $user_id User.
 * @return int[]
 */
function wynd_saved_ids( $user_id = 0 ) {
	$user_id = $user_id ? $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return array();
	}
	return array_values( array_filter( array_map( 'intval', (array) get_user_meta( $user_id, '_wynd_saved', true ) ) ) );
}

/**
 * Is a post saved by the current user?
 *
 * @param int $post_id Post.
 * @return bool
 */
function wynd_is_saved( $post_id ) {
	return in_array( (int) $post_id, wynd_saved_ids(), true );
}

/**
 * Heart button markup.
 *
 * @param int $post_id Listing or maker ID.
 * @return string
 */
function wynd_save_button( $post_id ) {
	$saved = is_user_logged_in() && wynd_is_saved( $post_id );
	$label = $saved ? __( 'Remove from saved', 'wyndwares-core' ) : __( 'Save', 'wyndwares-core' );
	return '<button type="button" class="wynd-save' . ( $saved ? ' is-saved' : '' ) . '" data-wynd-save="' . esc_attr( $post_id ) . '" aria-pressed="' . ( $saved ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $label . ': ' . get_the_title( $post_id ) ) . '">'
		. '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 20.3s-7.5-4.6-9.3-9.2C1.5 7.9 3.6 4.5 7 4.5c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 3.4 0 5.5 3.4 4.3 6.6-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg></button>';
}

/**
 * AJAX toggle.
 */
add_action(
	'wp_ajax_wynd_save',
	function () {
		check_ajax_referer( 'wynd_save', 'nonce' );
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		if ( ! in_array( get_post_type( $id ), array( 'wynd_listing', 'wynd_maker' ), true ) ) {
			wp_send_json_error();
		}
		$ids = wynd_saved_ids();
		if ( in_array( $id, $ids, true ) ) {
			$ids   = array_values( array_diff( $ids, array( $id ) ) );
			$saved = false;
		} else {
			$ids[] = $id;
			$ids   = array_slice( array_unique( $ids ), -300 );
			$saved = true;
		}
		update_user_meta( get_current_user_id(), '_wynd_saved', $ids );
		wp_send_json_success(
			array(
				'saved' => $saved,
				'count' => count( $ids ),
			)
		);
	}
);

add_action(
	'wp_ajax_nopriv_wynd_save',
	function () {
		$ref = isset( $_POST['ref'] ) ? esc_url_raw( wp_unslash( $_POST['ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		wp_send_json_error( array( 'login' => wynd_login_url( $ref ) ) );
	}
);
