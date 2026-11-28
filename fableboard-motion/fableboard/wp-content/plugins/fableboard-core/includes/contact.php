<?php
/**
 * [fableboard_contact] — contact form saved to {prefix}fableboard_messages.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fableboard_contact_topics() {
	return array(
		'order'      => 'An order I placed',
		'recommend'  => 'Help choosing a game',
		'game-table' => 'Game Table or events',
		'gift-card'  => 'Gift cards',
		'makers'     => 'I make games (stockists)',
		'general'    => 'Something else',
	);
}

function fableboard_contact_message_statuses() {
	return array(
		'new'      => 'New',
		'read'     => 'Read',
		'replied'  => 'Replied',
		'archived' => 'Archived',
	);
}

function fableboard_handle_contact_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['fableboard_contact_submit'] ) ) {
		return;
	}
	$input = array(
		'name'         => fableboard_post( 'fb_name' ),
		'email'        => sanitize_email( fableboard_post( 'fb_email' ) ),
		'topic'        => sanitize_key( fableboard_post( 'fb_topic' ) ),
		'order_number' => fableboard_post( 'fb_order_number' ),
		'message'      => isset( $_POST['fb_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fb_message'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
	);
	if ( empty( $_POST['fableboard_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fableboard_nonce'] ) ), 'fableboard_contact' ) ) {
		fableboard_form_state( 'contact', array( 'Your session expired. Please send the form again.' ), $input );
		return;
	}
	if ( fableboard_is_spam() ) {
		fableboard_redirect_back( array( 'contact' => 'sent' ), 'contact-form' );
	}

	$errors = array();
	if ( strlen( $input['name'] ) < 2 ) {
		$errors[] = 'Please tell us your name.';
	}
	if ( ! is_email( $input['email'] ) ) {
		$errors[] = 'Please enter a valid email address so we can reply.';
	}
	if ( ! isset( fableboard_contact_topics()[ $input['topic'] ] ) ) {
		$input['topic'] = 'general';
	}
	if ( strlen( $input['message'] ) < 10 ) {
		$errors[] = 'Please write a short message (at least 10 characters).';
	} elseif ( strlen( $input['message'] ) > 4000 ) {
		$errors[] = 'Please keep the message under 4,000 characters.';
	}
	if ( ! $errors && fableboard_throttled( 'contact', 5 ) ) {
		$errors[] = 'Too many messages from your connection. Please wait a few minutes.';
	}
	if ( $errors ) {
		fableboard_form_state( 'contact', $errors, $input );
		return;
	}

	global $wpdb;
	$saved = $wpdb->insert(
		fableboard_table( 'messages' ),
		array_merge(
			$input,
			array(
				'order_number' => substr( $input['order_number'], 0, 40 ),
				'status'       => 'new',
				'created_at'   => current_time( 'mysql' ),
			)
		)
	);
	if ( ! $saved ) {
		fableboard_form_state( 'contact', array( 'We could not save your message. Please email us instead.' ), $input );
		return;
	}

	$topics = fableboard_contact_topics();
	$body   = '<p><b>' . esc_html( $input['name'] ) . '</b> &lt;' . esc_html( $input['email'] ) . '&gt; wrote about <b>' . esc_html( $topics[ $input['topic'] ] ) . '</b>'
		. ( $input['order_number'] ? ' (order ' . esc_html( $input['order_number'] ) . ')' : '' ) . ':</p>'
		. '<blockquote>' . nl2br( esc_html( $input['message'] ) ) . '</blockquote>'
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=fableboard-messages' ) ) . '">Open messages</a></p>';
	fableboard_mail( fableboard_store_email(), 'New message: ' . $topics[ $input['topic'] ], 'New contact message', $body, $input['email'] );

	fableboard_redirect_back( array( 'contact' => 'sent' ), 'contact-form' );
}
add_action( 'template_redirect', 'fableboard_handle_contact_post' );

function fableboard_contact_form() {
	$out = '<div class="fb-contact" id="contact-form">';
	if ( isset( $_GET['contact'] ) && 'sent' === $_GET['contact'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out .= '<div class="fb-alert fb-alert--success" role="status"><strong>Thanks, your message is on its way.</strong> We reply within one working day (Wednesday to Sunday).</div>';
	}
	$user  = wp_get_current_user();
	$topic = fableboard_old( 'contact', 'topic', isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : 'general' ); // phpcs:ignore WordPress.Security.NonceVerification

	$out .= fableboard_form_errors_html( 'contact' );
	$out .= '<form method="post" class="fb-form" novalidate>' . wp_nonce_field( 'fableboard_contact', 'fableboard_nonce', true, false ) . fableboard_honeypot_field();
	$out .= '<div class="fb-grid fb-grid--2">';
	$out .= '<p><label for="fbc_name">Name</label><input id="fbc_name" name="fb_name" required autocomplete="name" value="' . esc_attr( fableboard_old( 'contact', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$out .= '<p><label for="fbc_email">Email</label><input id="fbc_email" type="email" name="fb_email" required autocomplete="email" value="' . esc_attr( fableboard_old( 'contact', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$out .= '<p><label for="fbc_topic">What is it about?</label><select id="fbc_topic" name="fb_topic">';
	foreach ( fableboard_contact_topics() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( $topic, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="fbc_order">Order number <span class="fb-optional">(optional)</span></label><input id="fbc_order" name="fb_order_number" value="' . esc_attr( fableboard_old( 'contact', 'order_number' ) ) . '"></p>';
	$out .= '</div>';
	$out .= '<p><label for="fbc_message">Message</label><textarea id="fbc_message" name="fb_message" rows="6" required maxlength="4000">' . esc_textarea( fableboard_old( 'contact', 'message' ) ) . '</textarea></p>';
	$out .= '<button type="submit" class="button" name="fableboard_contact_submit" value="1">Send message</button>';
	$out .= '</form></div>';
	return $out;
}
add_shortcode( 'fableboard_contact', 'fableboard_contact_form' );
