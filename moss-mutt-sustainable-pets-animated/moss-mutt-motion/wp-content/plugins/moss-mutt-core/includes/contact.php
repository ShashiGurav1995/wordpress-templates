<?php
/**
 * [moss_contact] — contact form saved to {prefix}mm_messages.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mmc_contact_topics() {
	return array(
		'order'     => 'An order I placed',
		'returns'   => 'Returns or exchanges',
		'product'   => 'Help choosing a product',
		'materials' => 'Materials & sustainability',
		'rescue'    => 'Rescue partnerships',
		'wholesale' => 'Wholesale or makers',
		'general'   => 'Something else',
	);
}

function mmc_message_statuses() {
	return array(
		'new'      => 'New',
		'read'     => 'Read',
		'replied'  => 'Replied',
		'archived' => 'Archived',
	);
}

function mmc_handle_contact_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['mmc_contact_submit'] ) ) {
		return;
	}
	$input = array(
		'name'         => mmc_post( 'mm_name' ),
		'email'        => sanitize_email( mmc_post( 'mm_email' ) ),
		'topic'        => sanitize_key( mmc_post( 'mm_topic' ) ),
		'order_number' => mmc_post( 'mm_order_number' ),
		'message'      => isset( $_POST['mm_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mm_message'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification
	);
	if ( empty( $_POST['mmc_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mmc_nonce'] ) ), 'mmc_contact' ) ) {
		mmc_form_state( 'contact', array( 'Your session expired. Please send the form again.' ), $input );
		return;
	}
	if ( mmc_is_spam() ) {
		mmc_redirect_back( array( 'contact' => 'sent' ), 'contact-form' );
	}

	$errors = array();
	if ( strlen( $input['name'] ) < 2 ) {
		$errors[] = 'Please tell us your name.';
	}
	if ( ! is_email( $input['email'] ) ) {
		$errors[] = 'Please enter a valid email address so we can reply.';
	}
	if ( ! isset( mmc_contact_topics()[ $input['topic'] ] ) ) {
		$input['topic'] = 'general';
	}
	if ( strlen( $input['message'] ) < 10 ) {
		$errors[] = 'Please write a short message (at least 10 characters).';
	} elseif ( strlen( $input['message'] ) > 4000 ) {
		$errors[] = 'Please keep the message under 4,000 characters.';
	}
	if ( ! $errors && mmc_throttled( 'contact', 5 ) ) {
		$errors[] = 'Too many messages from your connection. Please wait a few minutes.';
	}
	if ( $errors ) {
		mmc_form_state( 'contact', $errors, $input );
		return;
	}

	global $wpdb;
	$saved = $wpdb->insert(
		mmc_table( 'messages' ),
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
		mmc_form_state( 'contact', array( 'We could not save your message. Please email us instead.' ), $input );
		return;
	}

	$topics = mmc_contact_topics();
	$body   = '<p><b>' . esc_html( $input['name'] ) . '</b> &lt;' . esc_html( $input['email'] ) . '&gt; wrote about <b>' . esc_html( $topics[ $input['topic'] ] ) . '</b>'
		. ( $input['order_number'] ? ' (order ' . esc_html( $input['order_number'] ) . ')' : '' ) . ':</p>'
		. '<blockquote>' . nl2br( esc_html( $input['message'] ) ) . '</blockquote>'
		. '<p><a href="' . esc_url( admin_url( 'admin.php?page=mmc-messages' ) ) . '">Open messages</a></p>';
	mmc_mail( mmc_store_email(), 'New message: ' . $topics[ $input['topic'] ], 'New contact message', $body, $input['email'] );

	mmc_redirect_back( array( 'contact' => 'sent' ), 'contact-form' );
}
add_action( 'template_redirect', 'mmc_handle_contact_post' );

function mmc_contact_form() {
	$out = '<div class="mm-contact" id="contact-form">';
	if ( isset( $_GET['contact'] ) && 'sent' === $_GET['contact'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out .= '<div class="mm-alert mm-alert--success" role="status"><strong>Thanks, your message is on its way.</strong> A real human replies within one working day.</div>';
	}
	$user  = wp_get_current_user();
	$topic = mmc_old( 'contact', 'topic', isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : 'general' ); // phpcs:ignore WordPress.Security.NonceVerification

	$out .= mmc_form_errors_html( 'contact' );
	$out .= '<form method="post" class="mm-form" novalidate>' . wp_nonce_field( 'mmc_contact', 'mmc_nonce', true, false ) . mmc_honeypot_field();
	$out .= '<div class="mm-grid mm-grid--2">';
	$out .= '<p><label for="mmc_name">Name</label><input id="mmc_name" name="mm_name" required autocomplete="name" value="' . esc_attr( mmc_old( 'contact', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$out .= '<p><label for="mmc_email">Email</label><input id="mmc_email" type="email" name="mm_email" required autocomplete="email" value="' . esc_attr( mmc_old( 'contact', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$out .= '<p><label for="mmc_topic">What is it about?</label><select id="mmc_topic" name="mm_topic">';
	foreach ( mmc_contact_topics() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( $topic, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="mmc_order">Order number <span class="mm-optional">(optional)</span></label><input id="mmc_order" name="mm_order_number" value="' . esc_attr( mmc_old( 'contact', 'order_number' ) ) . '"></p>';
	$out .= '</div>';
	$out .= '<p><label for="mmc_message">Message</label><textarea id="mmc_message" name="mm_message" rows="6" required maxlength="4000">' . esc_textarea( mmc_old( 'contact', 'message' ) ) . '</textarea></p>';
	$out .= '<button type="submit" class="button" name="mmc_contact_submit" value="1">Send message</button>';
	$out .= '</form></div>';
	return $out;
}
add_shortcode( 'moss_contact', 'mmc_contact_form' );
