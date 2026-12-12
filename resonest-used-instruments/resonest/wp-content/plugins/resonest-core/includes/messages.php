<?php
/**
 * Messaging: one thread per item and pair of members, with deal events posted into the thread.
 *
 * @package ResonestCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Thread key for an item and two members.
 *
 * @param int $object_id Listing or service ID (0 for a profile message).
 * @param int $a         User ID.
 * @param int $b         User ID.
 * @return string
 */
function resonest_thread_key( $object_id, $a, $b ) {
	return sprintf( 'o%d-%d-%d', (int) $object_id, min( $a, $b ), max( $a, $b ) );
}

/**
 * Do these two members have an accepted deal? Then contact details are no longer hidden.
 *
 * @param int $a User ID.
 * @param int $b User ID.
 * @return bool
 */
function resonest_have_deal( $a, $b ) {
	$q = new WP_Query(
		array(
			'post_type'      => 'rn_deal',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'AND',
				array(
					'key'     => '_rn_status',
					'value'   => array( 'accepted', 'paid', 'shipped', 'completed' ),
					'compare' => 'IN',
				),
				array(
					'relation' => 'OR',
					array(
						'relation' => 'AND',
						array( 'key' => '_rn_buyer', 'value' => $a ),
						array( 'key' => '_rn_seller', 'value' => $b ),
					),
					array(
						'relation' => 'AND',
						array( 'key' => '_rn_buyer', 'value' => $b ),
						array( 'key' => '_rn_seller', 'value' => $a ),
					),
				),
			),
		)
	);
	return (bool) $q->posts;
}

/**
 * Hide email addresses, phone numbers and links before a deal is agreed.
 *
 * @param string $body Text.
 * @return string
 */
function resonest_mask_contact( $body ) {
	$hidden = __( '[contact details hidden until you agree a deal]', 'resonest-core' );
	$body   = preg_replace( '/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $hidden, $body );
	$body   = preg_replace( '/(?:\+?\d[\s().-]?){8,}\d/', $hidden, $body );
	$body   = preg_replace( '#\b(?:https?://|www\.)\S+#i', $hidden, $body );
	return $body;
}

/**
 * Store a message and notify the recipient.
 *
 * @param int    $from      Sender.
 * @param int    $to        Recipient.
 * @param int    $object_id Item ID.
 * @param string $body      Text.
 * @param int    $deal_id   Deal ID.
 * @param string $kind      text|event.
 * @return int|false Message ID.
 */
function resonest_send_message( $from, $to, $object_id, $body, $deal_id = 0, $kind = 'text' ) {
	global $wpdb;
	$body = trim( (string) $body );
	if ( '' === $body || ! get_userdata( $to ) || (int) $from === (int) $to ) {
		return false;
	}
	if ( 'text' === $kind && ! resonest_have_deal( $from, $to ) ) {
		$body = resonest_mask_contact( $body );
	}
	$thread = resonest_thread_key( $object_id, $from, $to );

	// Typical reply time: if the last message in this thread came from the other person, measure the gap.
	if ( 'text' === $kind ) {
		$last = $wpdb->get_row( $wpdb->prepare( 'SELECT sender_id, created_at FROM ' . resonest_table( 'messages' ) . " WHERE thread = %s AND kind = 'text' ORDER BY id DESC LIMIT 1", $thread ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
		if ( $last && (int) $last->sender_id === (int) $to ) {
			$gap = max( 0.05, ( time() - strtotime( $last->created_at . ' UTC' ) ) / HOUR_IN_SECONDS );
			$old = (float) get_user_meta( $from, '_rn_reply_hours', true );
			update_user_meta( $from, '_rn_reply_hours', round( $old > 0 ? ( $old * 0.8 + min( $gap, 96 ) * 0.2 ) : min( $gap, 96 ), 2 ) );
		}
	}

	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		resonest_table( 'messages' ),
		array(
			'thread'       => $thread,
			'object_id'    => (int) $object_id,
			'deal_id'      => (int) $deal_id,
			'sender_id'    => (int) $from,
			'recipient_id' => (int) $to,
			'body'         => mb_substr( $body, 0, 4000 ),
			'kind'         => $kind,
			'created_at'   => current_time( 'mysql', true ),
		)
	);
	$id = (int) $wpdb->insert_id;

	if ( 'text' === $kind ) {
		$prefs = (array) get_user_meta( $to, '_rn_notify', true );
		$key   = 'rn_mail_' . md5( $thread . $to );
		if ( ( ! isset( $prefs['messages'] ) || $prefs['messages'] ) && ! get_transient( $key ) ) {
			set_transient( $key, 1, 20 * MINUTE_IN_SECONDS );
			resonest_mail(
				$to,
				/* translators: %s: sender name */
				sprintf( __( 'New message from %s', 'resonest-core' ), resonest_member_name( $from ) ),
				/* translators: %s: sender name */
				sprintf( __( '%s sent you a message', 'resonest-core' ), resonest_member_name( $from ) ),
				array( $object_id ? get_the_title( $object_id ) : '', wp_trim_words( $body, 40, '…' ) ),
				array( __( 'Reply on Resonest', 'resonest-core' ), resonest_dashboard_url( 'messages', array( 'thread' => $thread ) ) )
			);
		}
	}
	do_action( 'resonest_message_sent', $id, $from, $to, $object_id, $deal_id );
	return $id;
}

/**
 * Handle the message form (from a listing, a service, a profile or a thread).
 */
function resonest_handle_send_message() {
	$uid = get_current_user_id();
	if ( ! $uid ) {
		resonest_notice( __( 'Sign in to send a message.', 'resonest-core' ), 'error' );
		wp_safe_redirect( resonest_page_url( 'account', array( 'redirect_to' => wp_get_referer() ) ) );
		exit;
	}
	if ( ! isset( $_POST['rn_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rn_nonce'] ) ), 'resonest_message' ) ) {
		resonest_notice( __( 'The form expired. Copy your message and try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( ! resonest_rate_ok( 'message', 30, 10 * MINUTE_IN_SECONDS ) ) {
		resonest_notice( __( 'You are sending messages very quickly. Wait a few minutes and try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$to     = isset( $_POST['to'] ) ? absint( $_POST['to'] ) : 0;
	$object = isset( $_POST['object_id'] ) ? absint( $_POST['object_id'] ) : 0;
	$body   = isset( $_POST['body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['body'] ) ) : '';
	if ( $object && ! in_array( get_post_type( $object ), array( 'rn_listing', 'rn_service' ), true ) ) {
		$object = 0;
	}
	if ( $object && ! $to ) {
		$to = (int) get_post_field( 'post_author', $object );
	}
	if ( ! $to || $to === $uid ) {
		resonest_notice( __( 'You cannot message yourself.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( get_user_meta( $to, '_rn_suspended', true ) ) {
		resonest_notice( __( 'This member is not available right now.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	if ( mb_strlen( $body ) < 2 ) {
		resonest_notice( __( 'Write a message first.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$id = resonest_send_message( $uid, $to, $object, $body );
	if ( ! $id ) {
		resonest_notice( __( 'The message was not sent. Try again.', 'resonest-core' ), 'error' );
		resonest_back();
	}
	$thread = resonest_thread_key( $object, $uid, $to );
	if ( ! empty( $_POST['stay'] ) ) {
		resonest_notice( __( 'Message sent. You will find the conversation under Messages in your dashboard.', 'resonest-core' ) );
		resonest_back();
	}
	wp_safe_redirect( resonest_dashboard_url( 'messages', array( 'thread' => $thread ) ) . '#rn-latest' );
	exit;
}
add_action( 'admin_post_resonest_message', 'resonest_handle_send_message' );
add_action( 'admin_post_nopriv_resonest_message', 'resonest_handle_send_message' );

/**
 * Unread message count.
 *
 * @param int $user_id User ID.
 * @return int
 */
function resonest_unread_count( $user_id = 0 ) {
	global $wpdb;
	$user_id = $user_id ? $user_id : get_current_user_id();
	if ( ! $user_id ) {
		return 0;
	}
	return (int) $wpdb->get_var( $wpdb->prepare( 'SELECT COUNT(*) FROM ' . resonest_table( 'messages' ) . ' WHERE recipient_id = %d AND read_at IS NULL', $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
}

/**
 * Threads for a member, newest first.
 *
 * @param int $user_id User ID.
 * @return array
 */
function resonest_threads( $user_id ) {
	global $wpdb;
	$t = resonest_table( 'messages' );
	// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $wpdb->get_results(
		$wpdb->prepare(
			"SELECT m.*, (SELECT COUNT(*) FROM $t u WHERE u.thread = m.thread AND u.recipient_id = %d AND u.read_at IS NULL) AS unread
			FROM $t m
			INNER JOIN (SELECT thread, MAX(id) AS last_id FROM $t WHERE sender_id = %d OR recipient_id = %d GROUP BY thread) x ON x.last_id = m.id
			ORDER BY m.id DESC LIMIT 100",
			$user_id,
			$user_id,
			$user_id
		)
	);
	// phpcs:enable
}

/**
 * Messages in a thread the member belongs to.
 *
 * @param string $thread  Thread key.
 * @param int    $user_id Member.
 * @param int    $after   Only messages after this ID.
 * @return array
 */
function resonest_thread_messages( $thread, $user_id, $after = 0 ) {
	global $wpdb;
	if ( ! preg_match( '/^o(\d+)-(\d+)-(\d+)$/', $thread, $m ) || ( (int) $m[2] !== (int) $user_id && (int) $m[3] !== (int) $user_id ) ) {
		return array();
	}
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . resonest_table( 'messages' ) . ' WHERE thread = %s AND id > %d ORDER BY id ASC LIMIT 300', $thread, $after ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
}

/**
 * Mark a thread read for a member.
 *
 * @param string $thread  Thread key.
 * @param int    $user_id Member.
 */
function resonest_mark_read( $thread, $user_id ) {
	global $wpdb;
	$wpdb->query( $wpdb->prepare( 'UPDATE ' . resonest_table( 'messages' ) . ' SET read_at = %s WHERE thread = %s AND recipient_id = %d AND read_at IS NULL', current_time( 'mysql', true ), $thread, $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
}

/**
 * Other member in a thread.
 *
 * @param string $thread  Thread key.
 * @param int    $user_id Me.
 * @return array object_id, other.
 */
function resonest_thread_parts( $thread, $user_id ) {
	if ( ! preg_match( '/^o(\d+)-(\d+)-(\d+)$/', $thread, $m ) ) {
		return array( 0, 0 );
	}
	return array( (int) $m[1], (int) $m[2] === (int) $user_id ? (int) $m[3] : (int) $m[2] );
}

/**
 * Render messages as list items.
 *
 * @param array $messages Rows.
 * @param int   $user_id  Me.
 * @return string
 */
function resonest_render_messages( $messages, $user_id ) {
	$html = '';
	foreach ( $messages as $msg ) {
		$mine  = (int) $msg->sender_id === (int) $user_id;
		$class = 'event' === $msg->kind ? 'rn-msg rn-msg--event' : ( $mine ? 'rn-msg rn-msg--mine' : 'rn-msg' );
		$html .= sprintf(
			'<li class="%1$s" data-id="%2$d"><div class="rn-msg__body">%3$s</div><span class="rn-msg__meta">%4$s</span></li>',
			esc_attr( $class ),
			(int) $msg->id,
			wpautop( esc_html( $msg->body ) ),
			esc_html( ( 'event' === $msg->kind ? '' : ( $mine ? __( 'You', 'resonest-core' ) : resonest_member_name( $msg->sender_id ) ) . ', ' ) . resonest_ago( $msg->created_at ) )
		);
	}
	return $html;
}

/**
 * AJAX: unread count for the header badge, and new messages for an open thread.
 */
add_action(
	'wp_ajax_resonest_poll',
	function () {
		check_ajax_referer( 'resonest_ajax', 'nonce' );
		$uid    = get_current_user_id();
		$thread = isset( $_POST['thread'] ) ? sanitize_text_field( wp_unslash( $_POST['thread'] ) ) : '';
		$after  = isset( $_POST['after'] ) ? absint( $_POST['after'] ) : 0;
		$out    = array( 'unread' => resonest_unread_count( $uid ) );
		if ( $thread ) {
			$rows = resonest_thread_messages( $thread, $uid, $after );
			if ( $rows ) {
				resonest_mark_read( $thread, $uid );
				$out['html'] = resonest_render_messages( $rows, $uid );
				$out['last'] = (int) end( $rows )->id;
			}
		}
		wp_send_json_success( $out );
	}
);

/**
 * A short message form (used on listings, services and profiles).
 *
 * @param int    $to          Recipient.
 * @param int    $object_id   Item.
 * @param string $placeholder Placeholder text.
 * @param bool   $stay        Stay on the page after sending.
 */
function resonest_message_form( $to, $object_id = 0, $placeholder = '', $stay = false ) {
	if ( ! is_user_logged_in() ) {
		printf(
			'<p><a class="rn-btn rn-btn--wide" href="%1$s">%2$s</a></p>',
			esc_url( resonest_page_url( 'account', array( 'redirect_to' => get_permalink() ) ) ),
			esc_html__( 'Sign in to message', 'resonest-core' )
		);
		return;
	}
	if ( (int) $to === get_current_user_id() ) {
		return;
	}
	$uid = wp_unique_id( 'rn-msg-' );
	?>
	<form class="rn-form rn-msgform" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="resonest_message">
		<input type="hidden" name="to" value="<?php echo esc_attr( $to ); ?>">
		<input type="hidden" name="object_id" value="<?php echo esc_attr( $object_id ); ?>">
		<?php if ( $stay ) : ?><input type="hidden" name="stay" value="1"><?php endif; ?>
		<?php wp_nonce_field( 'resonest_message', 'rn_nonce' ); ?>
		<label for="<?php echo esc_attr( $uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Message', 'resonest-core' ); ?></label>
		<textarea id="<?php echo esc_attr( $uid ); ?>" name="body" rows="3" required maxlength="2000" placeholder="<?php echo esc_attr( $placeholder ); ?>"></textarea>
		<button class="rn-btn rn-btn--wide" type="submit"><?php esc_html_e( 'Send message', 'resonest-core' ); ?></button>
	</form>
	<?php
}
