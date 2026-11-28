<?php
/**
 * Shared helpers: form state, spam checks, redirects and branded email.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Errors and submitted values for a form that failed validation on this request. */
function mossmorrow_form_state( $form, $errors = null, $values = null ) {
	static $state = array();
	if ( null !== $errors ) {
		$state[ $form ] = array(
			'errors' => $errors,
			'values' => (array) $values,
		);
	}
	return isset( $state[ $form ] ) ? $state[ $form ] : array(
		'errors' => array(),
		'values' => array(),
	);
}

function mossmorrow_old( $form, $key, $default = '' ) {
	$state = mossmorrow_form_state( $form );
	return isset( $state['values'][ $key ] ) ? $state['values'][ $key ] : $default;
}

function mossmorrow_form_errors_html( $form ) {
	$state = mossmorrow_form_state( $form );
	if ( ! $state['errors'] ) {
		return '';
	}
	$html = '<div class="mm-alert mm-alert--error" role="alert"><strong>Please check the form:</strong><ul>';
	foreach ( $state['errors'] as $error ) {
		$html .= '<li>' . esc_html( $error ) . '</li>';
	}
	return $html . '</ul></div>';
}

function mossmorrow_notice_html( $text, $type = 'success' ) {
	return '<div class="mm-alert mm-alert--' . esc_attr( $type ) . '" role="status">' . wp_kses_post( $text ) . '</div>';
}

function mossmorrow_post( $key ) {
	return isset( $_POST[ $key ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

function mossmorrow_post_textarea( $key ) {
	return isset( $_POST[ $key ] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

/** Hidden honeypot field; bots fill every input, people never see this one. */
function mossmorrow_honeypot_field() {
	return '<p class="mm-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="mm_website" tabindex="-1" autocomplete="off"></label></p>';
}

function mossmorrow_is_spam() {
	return ! empty( $_POST['mm_website'] ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Per-IP throttle so a form can't be flooded: $max submissions per $window
 * seconds. Returns true when the limit is hit. Only the IP hash is stored.
 */
function mossmorrow_throttled( $form, $max = 5, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli';
	$key = 'mm_rl_' . $form . '_' . md5( $ip . wp_salt( 'nonce' ) );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return true;
	}
	set_transient( $key, $hit + 1, $window );
	return false;
}

/** Email wrapped in the WooCommerce email template so it matches order emails. */
function mossmorrow_mail( $to, $subject, $heading, $body_html, $reply_to = '' ) {
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( $reply_to && is_email( $reply_to ) ) {
		$headers[] = 'Reply-To: ' . $reply_to;
	}
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer = WC()->mailer();
		return $mailer->send( $to, $subject, $mailer->wrap_message( $heading, $body_html ), $headers );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body_html, $headers );
}

function mossmorrow_store_email() {
	$email = get_option( 'woocommerce_email_from_address' );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

/** Permalink of the published page with this slug, or a home URL fallback. */
function mossmorrow_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Redirect back to the page the form was posted from. wp_get_referer() returns
 * false when a form posts to its own page (the shortcode case), so use the raw
 * referer and validate it instead.
 */
function mossmorrow_redirect_back( $args, $fragment = '' ) {
	$url = wp_get_raw_referer();
	if ( ! $url && isset( $_SERVER['REQUEST_URI'] ) && 'admin-post.php' !== basename( (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) ) ) {
		$url = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	}
	$url = wp_validate_redirect( $url ? $url : '', home_url( '/' ) );
	$url = remove_query_arg( array( 'workshop', 'ref', 'contact', 'subscribed', 'applied' ), $url );
	$url = preg_replace( '/#.*$/', '', $url );
	wp_safe_redirect( add_query_arg( $args, $url ) . ( $fragment ? '#' . $fragment : '' ) );
	exit;
}

/** Status label + pill markup used on the front end and in wp-admin. */
function mossmorrow_status_pill( $status ) {
	$labels = array(
		'pending'    => 'Pending',
		'confirmed'  => 'Confirmed',
		'cancelled'  => 'Cancelled',
		'attended'   => 'Attended',
		'new'        => 'New',
		'read'       => 'Read',
		'replied'    => 'Replied',
		'reviewing'  => 'Reviewing',
		'approved'   => 'Approved',
		'declined'   => 'Declined',
		'subscribed' => 'Subscribed',
		'unsubscribed' => 'Unsubscribed',
		'open'       => 'Open',
		'closed'     => 'Closed',
	);
	$label = isset( $labels[ $status ] ) ? $labels[ $status ] : ucfirst( $status );
	return '<span class="mm-pill mm-pill--' . esc_attr( $status ) . '">' . esc_html( $label ) . '</span>';
}

/** Crafts used by makers, workshops and applications. */
function mossmorrow_crafts() {
	return array(
		'clay'    => 'Clay & ceramics',
		'wood'    => 'Wood & metal',
		'textile' => 'Textiles & weaving',
		'candle'  => 'Candles & scent',
		'paper'   => 'Paper & print',
		'glass'   => 'Glass',
		'other'   => 'Something else',
	);
}
