<?php
/**
 * [mossmorrow_contact] — contact form saved to {prefix}mm_messages.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mossmorrow_contact_topics() {
	return array(
		'general'  => 'A general question',
		'order'    => 'An order I placed',
		'returns'  => 'Returns or exchanges',
		'workshop' => 'Workshops & private groups',
		'custom'   => 'A custom or commissioned piece',
		'press'    => 'Press & partnerships',
	);
}

function mossmorrow_contact_submit() {
	if ( empty( $_POST['mm_contact_submit'] ) ) {
		return;
	}
	if ( empty( $_POST['mm_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mm_contact_nonce'] ) ), 'mm_contact' ) ) {
		mossmorrow_form_state( 'contact', array( 'Your session expired. Please try again.' ), array() );
		return;
	}
	if ( mossmorrow_is_spam() ) {
		mossmorrow_redirect_back( array( 'contact' => 'sent' ), 'contact' );
	}
	$values = array(
		'name'    => mossmorrow_post( 'mm_name' ),
		'email'   => sanitize_email( mossmorrow_post( 'mm_email' ) ),
		'topic'   => mossmorrow_post( 'mm_topic' ),
		'order'   => mossmorrow_post( 'mm_order' ),
		'message' => mossmorrow_post_textarea( 'mm_message' ),
	);
	$errors = array();
	if ( strlen( $values['name'] ) < 2 ) {
		$errors[] = 'Please tell us your name.';
	}
	if ( ! is_email( $values['email'] ) ) {
		$errors[] = 'Please enter a valid email address.';
	}
	if ( ! array_key_exists( $values['topic'], mossmorrow_contact_topics() ) ) {
		$values['topic'] = 'general';
	}
	if ( strlen( $values['message'] ) < 10 ) {
		$errors[] = 'Please write a little more in your message.';
	}
	if ( ! $errors && mossmorrow_throttled( 'contact', 4, 600 ) ) {
		$errors[] = 'You have sent several messages in a short time. Please wait a few minutes.';
	}
	if ( $errors ) {
		mossmorrow_form_state( 'contact', $errors, $values );
		return;
	}
	global $wpdb;
	$wpdb->insert(
		mossmorrow_table( 'messages' ),
		array(
			'name'         => $values['name'],
			'email'        => $values['email'],
			'topic'        => $values['topic'],
			'order_number' => $values['order'],
			'message'      => $values['message'],
			'status'       => 'new',
			'created_at'   => current_time( 'mysql' ),
		)
	);
	$topics = mossmorrow_contact_topics();
	mossmorrow_mail(
		mossmorrow_store_email(),
		'New message: ' . $topics[ $values['topic'] ] . ' — ' . $values['name'],
		'New message from the website',
		'<p><strong>' . esc_html( $values['name'] ) . '</strong> &lt;' . esc_html( $values['email'] ) . '&gt;</p><p>Topic: ' . esc_html( $topics[ $values['topic'] ] ) . ( $values['order'] ? ' · Order ' . esc_html( $values['order'] ) : '' ) . '</p><blockquote>' . nl2br( esc_html( $values['message'] ) ) . '</blockquote>',
		$values['email']
	);
	mossmorrow_redirect_back( array( 'contact' => 'sent' ), 'contact' );
}
add_action( 'template_redirect', 'mossmorrow_contact_submit' );

function mossmorrow_contact_shortcode() {
	$html = '<div class="mm-contact" id="contact">';
	if ( isset( $_GET['contact'] ) && 'sent' === $_GET['contact'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$html .= mossmorrow_notice_html( '<strong>Thanks — your message is with us.</strong> A real person replies within one working day.' );
	}
	$user   = wp_get_current_user();
	$topic  = mossmorrow_old( 'contact', 'topic', isset( $_GET['topic'] ) ? sanitize_key( $_GET['topic'] ) : 'general' ); // phpcs:ignore WordPress.Security.NonceVerification
	$html  .= '<form method="post" class="mm-form">' . mossmorrow_form_errors_html( 'contact' ) . wp_nonce_field( 'mm_contact', 'mm_contact_nonce', true, false ) . mossmorrow_honeypot_field();
	$html  .= '<p class="mm-field"><label for="mmc-name">Name</label><input id="mmc-name" name="mm_name" required autocomplete="name" value="' . esc_attr( mossmorrow_old( 'contact', 'name', $user->exists() ? $user->display_name : '' ) ) . '"></p>';
	$html  .= '<p class="mm-field"><label for="mmc-email">Email</label><input id="mmc-email" type="email" name="mm_email" required autocomplete="email" value="' . esc_attr( mossmorrow_old( 'contact', 'email', $user->exists() ? $user->user_email : '' ) ) . '"></p>';
	$html  .= '<p class="mm-field"><label for="mmc-topic">What’s it about?</label><select id="mmc-topic" name="mm_topic">';
	foreach ( mossmorrow_contact_topics() as $key => $label ) {
		$html .= '<option value="' . esc_attr( $key ) . '"' . selected( $topic, $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$html .= '</select></p><p class="mm-field"><label for="mmc-order">Order number <small>(if you have one)</small></label><input id="mmc-order" name="mm_order" value="' . esc_attr( mossmorrow_old( 'contact', 'order' ) ) . '"></p>';
	$html .= '<p class="mm-field mm-field--wide"><label for="mmc-message">Message</label><textarea id="mmc-message" name="mm_message" rows="6" required>' . esc_textarea( mossmorrow_old( 'contact', 'message' ) ) . '</textarea></p>';
	$html .= '<p class="mm-field--wide"><button class="mm-btn" name="mm_contact_submit" value="1">Send message</button></p></form></div>';
	return $html;
}
add_shortcode( 'mossmorrow_contact', 'mossmorrow_contact_shortcode' );
