<?php
/**
 * [mossmorrow_maker_application] — "Sell with us" form saved to {prefix}mm_applications.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function mossmorrow_application_submit() {
	if ( empty( $_POST['mm_apply_submit'] ) ) {
		return;
	}
	if ( empty( $_POST['mm_apply_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mm_apply_nonce'] ) ), 'mm_apply' ) ) {
		mossmorrow_form_state( 'apply', array( 'Your session expired. Please try again.' ), array() );
		return;
	}
	if ( mossmorrow_is_spam() ) {
		mossmorrow_redirect_back( array( 'applied' => 'yes' ), 'apply' );
	}
	$values = array(
		'studio'   => mossmorrow_post( 'mm_studio' ),
		'name'     => mossmorrow_post( 'mm_name' ),
		'email'    => sanitize_email( mossmorrow_post( 'mm_email' ) ),
		'craft'    => mossmorrow_post( 'mm_craft' ),
		'location' => mossmorrow_post( 'mm_location' ),
		'website'  => esc_url_raw( mossmorrow_post( 'mm_site' ) ),
		'about'    => mossmorrow_post_textarea( 'mm_about' ),
	);
	$errors = array();
	if ( strlen( $values['studio'] ) < 2 ) {
		$errors[] = 'Please add your studio or shop name.';
	}
	if ( strlen( $values['name'] ) < 2 ) {
		$errors[] = 'Please tell us your name.';
	}
	if ( ! is_email( $values['email'] ) ) {
		$errors[] = 'Please enter a valid email address.';
	}
	if ( ! array_key_exists( $values['craft'], mossmorrow_crafts() ) ) {
		$values['craft'] = 'other';
	}
	if ( strlen( $values['about'] ) < 40 ) {
		$errors[] = 'Tell us a little more about your work (a few sentences is perfect).';
	}
	if ( ! $errors && mossmorrow_throttled( 'apply', 3, 1800 ) ) {
		$errors[] = 'We have already received a few applications from you. Please wait a while before sending another.';
	}
	if ( $errors ) {
		mossmorrow_form_state( 'apply', $errors, $values );
		return;
	}
	global $wpdb;
	$wpdb->insert( mossmorrow_table( 'applications' ), $values + array( 'status' => 'new', 'created_at' => current_time( 'mysql' ) ) );
	$crafts = mossmorrow_crafts();
	mossmorrow_mail(
		$values['email'],
		'We received your Mossmorrow maker application',
		'Thanks for applying',
		'<p>Hi ' . esc_html( $values['name'] ) . ',</p><p>Thank you for telling us about ' . esc_html( $values['studio'] ) . '. Our curation team looks at every application and replies within two weeks.</p>'
	);
	mossmorrow_mail(
		mossmorrow_store_email(),
		'New maker application: ' . $values['studio'],
		'New maker application',
		'<p><strong>' . esc_html( $values['studio'] ) . '</strong> — ' . esc_html( $values['name'] ) . ' &lt;' . esc_html( $values['email'] ) . '&gt;</p><p>' . esc_html( $crafts[ $values['craft'] ] ) . ' · ' . esc_html( $values['location'] ) . ' · ' . esc_html( $values['website'] ) . '</p><blockquote>' . nl2br( esc_html( $values['about'] ) ) . '</blockquote>',
		$values['email']
	);
	mossmorrow_redirect_back( array( 'applied' => 'yes' ), 'apply' );
}
add_action( 'template_redirect', 'mossmorrow_application_submit' );

function mossmorrow_application_shortcode() {
	$html = '<div class="mm-apply" id="apply">';
	if ( isset( $_GET['applied'] ) && 'yes' === $_GET['applied'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		return $html . mossmorrow_notice_html( '<strong>Application received — thank you!</strong> We reply to every maker within two weeks.' ) . '</div>';
	}
	$html .= '<form method="post" class="mm-form">' . mossmorrow_form_errors_html( 'apply' ) . wp_nonce_field( 'mm_apply', 'mm_apply_nonce', true, false ) . mossmorrow_honeypot_field();
	$html .= '<p class="mm-field"><label for="mma-studio">Studio / shop name</label><input id="mma-studio" name="mm_studio" required value="' . esc_attr( mossmorrow_old( 'apply', 'studio' ) ) . '"></p>';
	$html .= '<p class="mm-field"><label for="mma-name">Your name</label><input id="mma-name" name="mm_name" required autocomplete="name" value="' . esc_attr( mossmorrow_old( 'apply', 'name' ) ) . '"></p>';
	$html .= '<p class="mm-field"><label for="mma-email">Email</label><input id="mma-email" type="email" name="mm_email" required autocomplete="email" value="' . esc_attr( mossmorrow_old( 'apply', 'email' ) ) . '"></p>';
	$html .= '<p class="mm-field"><label for="mma-craft">Your craft</label><select id="mma-craft" name="mm_craft">';
	foreach ( mossmorrow_crafts() as $key => $label ) {
		$html .= '<option value="' . esc_attr( $key ) . '"' . selected( mossmorrow_old( 'apply', 'craft' ), $key, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$html .= '</select></p>';
	$html .= '<p class="mm-field"><label for="mma-location">Where you make</label><input id="mma-location" name="mm_location" placeholder="Town, region" value="' . esc_attr( mossmorrow_old( 'apply', 'location' ) ) . '"></p>';
	$html .= '<p class="mm-field"><label for="mma-site">Website or Instagram <small>(optional)</small></label><input id="mma-site" type="url" name="mm_site" placeholder="https://" value="' . esc_attr( mossmorrow_old( 'apply', 'website' ) ) . '"></p>';
	$html .= '<p class="mm-field mm-field--wide"><label for="mma-about">About your work</label><textarea id="mma-about" name="mm_about" rows="6" required placeholder="What you make, how you make it, materials, how many pieces a month…">' . esc_textarea( mossmorrow_old( 'apply', 'about' ) ) . '</textarea></p>';
	$html .= '<p class="mm-field--wide"><button class="mm-btn" name="mm_apply_submit" value="1">Send application</button></p></form></div>';
	return $html;
}
add_shortcode( 'mossmorrow_maker_application', 'mossmorrow_application_shortcode' );
