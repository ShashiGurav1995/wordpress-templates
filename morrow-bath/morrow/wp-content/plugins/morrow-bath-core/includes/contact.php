<?php
/**
 * [morrow_contact] — contact form stored in {prefix}morrow_messages and
 * emailed to the store address.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function morrow_contact_topics() {
	return array(
		'general'  => 'General question',
		'order'    => 'An order I placed',
		'refills'  => 'Refills and returns of empties',
		'products' => 'Ingredients or a product',
		'trade'    => 'Wholesale or press',
	);
}

function morrow_handle_contact_post() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['morrow_contact_submit'] ) ) {
		return;
	}
	$input = array(
		'name'         => morrow_post( 'mb_name' ),
		'email'        => morrow_post( 'mb_email' ),
		'topic'        => sanitize_key( morrow_post( 'mb_topic' ) ),
		'order_number' => morrow_post( 'mb_order_number' ),
		'message'      => isset( $_POST['mb_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mb_message'] ) ) : '',
	);
	if ( empty( $_POST['morrow_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['morrow_contact_nonce'] ) ), 'morrow_contact' ) ) {
		morrow_form_state( 'contact', array( 'Your session expired. Please send the form again.' ), $input );
		return;
	}
	if ( morrow_is_spam() ) {
		morrow_redirect_back( array( 'contact' => 'sent' ), 'contact-form' );
	}
	if ( morrow_throttled( 'contact', 4 ) ) {
		morrow_form_state( 'contact', array( 'Too many messages from your connection. Please wait a few minutes.' ), $input );
		return;
	}
	$errors = array();
	if ( strlen( $input['name'] ) < 2 ) {
		$errors[] = 'Please tell us your name.';
	}
	if ( ! is_email( $input['email'] ) ) {
		$errors[] = 'Please enter a valid email address so we can reply.';
	}
	if ( ! isset( morrow_contact_topics()[ $input['topic'] ] ) ) {
		$input['topic'] = 'general';
	}
	if ( strlen( $input['message'] ) < 10 ) {
		$errors[] = 'Please write a little more in your message.';
	} elseif ( strlen( $input['message'] ) > 4000 ) {
		$errors[] = 'Please keep your message under 4,000 characters.';
	}
	if ( $errors ) {
		morrow_form_state( 'contact', $errors, $input );
		return;
	}

	global $wpdb;
	$wpdb->insert(
		morrow_table( 'messages' ),
		array(
			'name'         => $input['name'],
			'email'        => sanitize_email( $input['email'] ),
			'topic'        => $input['topic'],
			'order_number' => substr( $input['order_number'], 0, 40 ),
			'message'      => $input['message'],
			'status'       => 'new',
			'created_at'   => current_time( 'mysql' ),
		)
	);
	$topics = morrow_contact_topics();
	$rows   = array(
		'From'  => $input['name'] . ' <' . $input['email'] . '>',
		'Topic' => $topics[ $input['topic'] ],
	);
	if ( $input['order_number'] ) {
		$rows['Order'] = $input['order_number'];
	}
	$rows['Message'] = $input['message'];
	morrow_mail( morrow_store_email(), 'New message: ' . $topics[ $input['topic'] ], 'New contact message', morrow_email_table( $rows ) . '<p><a href="' . esc_url( admin_url( 'admin.php?page=morrow-messages' ) ) . '">Open messages</a></p>', $input['email'] );
	morrow_redirect_back( array( 'contact' => 'sent' ), 'contact-form' );
}
add_action( 'template_redirect', 'morrow_handle_contact_post' );

function morrow_contact_form() {
	$user = wp_get_current_user();
	$out  = '<div class="mb-contact" id="contact-form">';
	if ( isset( $_GET['contact'] ) && 'sent' === $_GET['contact'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$out .= '<div class="mb-alert mb-alert--success" role="status"><strong>Thanks, your message is on its way.</strong> We reply within one working day.</div>';
	}
	$out .= morrow_form_errors_html( 'contact' );
	$out .= '<form method="post" class="mb-form" novalidate>' . wp_nonce_field( 'morrow_contact', 'morrow_contact_nonce', true, false ) . morrow_honeypot_field();
	$out .= '<div class="mb-grid">';
	$out .= '<p><label for="mbc_name">Name</label><input id="mbc_name" name="mb_name" required autocomplete="name" value="' . esc_attr( morrow_old( 'contact', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$out .= '<p><label for="mbc_email">Email</label><input id="mbc_email" type="email" name="mb_email" required autocomplete="email" value="' . esc_attr( morrow_old( 'contact', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$out .= '<p><label for="mbc_topic">Topic</label><select id="mbc_topic" name="mb_topic">';
	foreach ( morrow_contact_topics() as $key => $label ) {
		$out .= '<option value="' . esc_attr( $key ) . '"' . selected( morrow_old( 'contact', 'topic', 'general' ), $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$out .= '</select></p>';
	$out .= '<p><label for="mbc_order">Order number <span class="mb-optional">(optional)</span></label><input id="mbc_order" name="mb_order_number" value="' . esc_attr( morrow_old( 'contact', 'order_number' ) ) . '"></p>';
	$out .= '</div>';
	$out .= '<p><label for="mbc_message">Message</label><textarea id="mbc_message" name="mb_message" rows="6" required maxlength="4000">' . esc_textarea( morrow_old( 'contact', 'message' ) ) . '</textarea></p>';
	$out .= '<button type="submit" class="button" name="morrow_contact_submit" value="1">Send message</button></form></div>';
	return $out;
}
add_shortcode( 'morrow_contact', 'morrow_contact_form' );
