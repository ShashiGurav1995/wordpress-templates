<?php
/**
 * Buyer ↔ maker messaging.
 *
 * One private conversation (wynd_thread) per buyer + maker pair; messages
 * are comments of type "wynd_message" on it. Only the two participants and
 * moderators can read a conversation. Author 0 = system note (order
 * updates).
 *
 * @package WyndwaresCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find or create the conversation between a buyer and a maker.
 *
 * @param int $buyer      Buyer user.
 * @param int $maker_user Maker user.
 * @param int  $listing_id Listing the conversation is about (optional).
 * @param bool $create     Create the conversation when none exists.
 * @return int Thread ID (0 when none / on failure).
 */
function wynd_thread_for( $buyer, $maker_user, $listing_id = 0, $create = true ) {
	$buyer      = (int) $buyer;
	$maker_user = (int) $maker_user;
	if ( ! $buyer || ! $maker_user || $buyer === $maker_user ) {
		return 0;
	}
	$found = get_posts(
		array(
			'post_type'      => 'wynd_thread',
			'post_status'    => 'private',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'   => '_wynd_buyer',
					'value' => $buyer,
				),
				array(
					'key'   => '_wynd_maker_user',
					'value' => $maker_user,
				),
			),
		)
	);
	if ( $found ) {
		if ( $listing_id && $create ) {
			update_post_meta( $found[0], '_wynd_listing', (int) $listing_id );
		}
		return (int) $found[0];
	}
	if ( ! $create ) {
		return 0;
	}
	$maker = wynd_maker_id_for_user( $maker_user );
	$bu    = get_userdata( $buyer );
	$id    = wp_insert_post(
		array(
			'post_type'      => 'wynd_thread',
			'post_status'    => 'private',
			'post_title'     => ( $bu ? $bu->display_name : '#' . $buyer ) . ' ↔ ' . ( $maker ? get_the_title( $maker ) : '#' . $maker_user ),
			'comment_status' => 'open',
			'post_author'    => $buyer,
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_wynd_buyer', $buyer );
	update_post_meta( $id, '_wynd_maker_user', $maker_user );
	update_post_meta( $id, '_wynd_maker', $maker );
	update_post_meta( $id, '_wynd_listing', (int) $listing_id );
	update_post_meta( $id, '_wynd_last', time() );
	return (int) $id;
}

/**
 * Can a user read / post in a thread?
 *
 * @param int $thread_id Thread.
 * @param int $user_id   User.
 * @return bool
 */
function wynd_thread_member( $thread_id, $user_id ) {
	return in_array(
		(int) $user_id,
		array( (int) get_post_meta( $thread_id, '_wynd_buyer', true ), (int) get_post_meta( $thread_id, '_wynd_maker_user', true ) ),
		true
	) || user_can( $user_id, 'wynd_moderate' );
}

/**
 * The other participant.
 *
 * @param int $thread_id Thread.
 * @param int $user_id   Me.
 * @return int
 */
function wynd_thread_other( $thread_id, $user_id ) {
	$b = (int) get_post_meta( $thread_id, '_wynd_buyer', true );
	$m = (int) get_post_meta( $thread_id, '_wynd_maker_user', true );
	return (int) $user_id === $b ? $m : $b;
}

/**
 * Display name of a participant in a thread (shop name for makers).
 *
 * @param int $thread_id Thread.
 * @param int $user_id   Participant.
 * @return string
 */
function wynd_thread_name( $thread_id, $user_id ) {
	if ( (int) get_post_meta( $thread_id, '_wynd_maker_user', true ) === (int) $user_id ) {
		$m = (int) get_post_meta( $thread_id, '_wynd_maker', true );
		if ( $m ) {
			return get_the_title( $m );
		}
	}
	$u = get_userdata( $user_id );
	return $u ? $u->display_name : __( 'Member', 'wyndwares-core' );
}

/**
 * Add a message.
 *
 * @param int    $thread_id Thread.
 * @param int    $author    User (0 = system).
 * @param string $text      Text.
 * @return int Comment ID.
 */
function wynd_add_message( $thread_id, $author, $text ) {
	$text = trim( wp_strip_all_tags( $text ) );
	if ( '' === $text ) {
		return 0;
	}
	$u  = $author ? get_userdata( $author ) : null;
	$id = wp_insert_comment(
		array(
			'comment_post_ID'      => $thread_id,
			'comment_content'      => mb_substr( $text, 0, 4000 ),
			'comment_type'         => 'wynd_message',
			'user_id'              => (int) $author,
			'comment_author'       => $u ? $u->display_name : get_bloginfo( 'name' ),
			'comment_author_email' => $u ? $u->user_email : '',
			'comment_approved'     => 1,
		)
	);
	update_post_meta( $thread_id, '_wynd_last', time() );
	if ( $author ) {
		update_user_meta( $author, '_wynd_seen_' . $thread_id, time() );
	}
	return (int) $id;
}

/**
 * Messages in a thread, oldest first.
 *
 * @param int $thread_id Thread.
 * @return WP_Comment[]
 */
function wynd_thread_messages( $thread_id ) {
	return get_comments(
		array(
			'post_id' => $thread_id,
			'type'    => 'wynd_message',
			'status'  => 'approve',
			'orderby' => 'comment_ID',
			'order'   => 'ASC',
		)
	);
}

/**
 * Threads for a user, newest activity first.
 *
 * @param int $user_id User.
 * @return int[]
 */
function wynd_user_threads( $user_id ) {
	return get_posts(
		array(
			'post_type'      => 'wynd_thread',
			'post_status'    => 'private',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'meta_key'       => '_wynd_last', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array(
					'key'   => '_wynd_buyer',
					'value' => (int) $user_id,
				),
				array(
					'key'   => '_wynd_maker_user',
					'value' => (int) $user_id,
				),
			),
		)
	);
}

/**
 * Unread count in a thread for a user.
 *
 * @param int $thread_id Thread.
 * @param int $user_id   User.
 * @return int
 */
function wynd_thread_unread( $thread_id, $user_id ) {
	$seen = (int) get_user_meta( $user_id, '_wynd_seen_' . $thread_id, true );
	$last = (int) get_post_meta( $thread_id, '_wynd_last', true );
	if ( $last <= $seen ) {
		return 0;
	}
	return (int) get_comments(
		array(
			'post_id'        => $thread_id,
			'type'           => 'wynd_message',
			'count'          => true,
			'author__not_in' => array( (int) $user_id ),
			'date_query'     => array(
				array(
					'after'  => gmdate( 'Y-m-d H:i:s', $seen ),
					'column' => 'comment_date_gmt',
				),
			),
		)
	);
}

/**
 * Total unread for a user (for the header badge).
 *
 * @param int $user_id User.
 * @return int
 */
function wynd_unread_total( $user_id ) {
	$n = 0;
	foreach ( wynd_user_threads( $user_id ) as $t ) {
		$n += wynd_thread_unread( $t, $user_id );
	}
	return $n;
}

/**
 * Send a message: "Ask the maker" from a listing or maker page, or a reply.
 */
function wynd_handle_message() {
	$thread_id  = isset( $_POST['thread_id'] ) ? absint( $_POST['thread_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$listing_id = isset( $_POST['listing_id'] ) ? absint( $_POST['listing_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$maker_id   = isset( $_POST['maker_id'] ) ? absint( $_POST['maker_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$back       = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if ( ! is_user_logged_in() ) {
		wp_safe_redirect( wynd_login_url( $back ) );
		exit;
	}
	check_admin_referer( 'wynd_message' );
	$me   = get_current_user_id();
	$text = wynd_post_textarea( 'message' );
	if ( mb_strlen( $text ) < 2 ) {
		wynd_flash( __( 'Please write a message.', 'wyndwares-core' ), 'error' );
		wynd_back();
	}

	// Simple flood control: max 20 messages per 10 minutes.
	$key  = 'wynd_msg_rate_' . $me;
	$sent = (int) get_transient( $key );
	if ( $sent >= 20 ) {
		wynd_flash( __( 'You’re sending messages very quickly. Please wait a few minutes.', 'wyndwares-core' ), 'error' );
		wynd_back();
	}
	set_transient( $key, $sent + 1, 10 * MINUTE_IN_SECONDS );

	if ( $thread_id ) {
		if ( 'wynd_thread' !== get_post_type( $thread_id ) || ! wynd_thread_member( $thread_id, $me ) ) {
			wp_die( esc_html__( 'You can’t post in this conversation.', 'wyndwares-core' ), 403 );
		}
	} else {
		if ( ! $maker_id && $listing_id ) {
			$maker_id = wynd_listing_maker( $listing_id );
		}
		$maker_user = $maker_id ? (int) get_post_field( 'post_author', $maker_id ) : 0;
		if ( ! $maker_user || 'publish' !== get_post_status( $maker_id ) ) {
			wynd_flash( __( 'That maker isn’t available right now.', 'wyndwares-core' ), 'error' );
			wynd_back();
		}
		if ( $maker_user === $me ) {
			wynd_flash( __( 'That’s your own shop!', 'wyndwares-core' ), 'error' );
			wynd_back();
		}
		$thread_id = wynd_thread_for( $me, $maker_user, $listing_id );
		if ( $listing_id ) {
			/* translators: %s: listing title */
			$text = sprintf( __( 'About “%s”:', 'wyndwares-core' ), get_the_title( $listing_id ) ) . "\n" . $text;
		}
	}

	wynd_add_message( $thread_id, $me, $text );

	$to = wynd_thread_other( $thread_id, $me );
	if ( $to && wynd_wants_email( $to, 'messages' ) ) {
		$from = wynd_thread_name( $thread_id, $me );
		wynd_mail(
			wynd_user_email( $to ),
			/* translators: %s: sender */
			sprintf( __( 'New message from %s', 'wyndwares-core' ), $from ),
			/* translators: %s: sender */
			sprintf( __( '%s sent you a message', 'wyndwares-core' ), $from ),
			wp_trim_words( $text, 60 ) . "\n\n" . __( 'Reply from your dashboard so the conversation stays in one place.', 'wyndwares-core' ),
			wynd_dashboard_url( 'messages', array( 'thread' => $thread_id ) ),
			__( 'Reply', 'wyndwares-core' )
		);
	}

	wynd_flash( __( 'Message sent.', 'wyndwares-core' ) );
	wp_safe_redirect( wynd_dashboard_url( 'messages', array( 'thread' => $thread_id ) ) . '#latest' );
	exit;
}
add_action( 'admin_post_wynd_message', 'wynd_handle_message' );
add_action( 'admin_post_nopriv_wynd_message', 'wynd_handle_message' );
