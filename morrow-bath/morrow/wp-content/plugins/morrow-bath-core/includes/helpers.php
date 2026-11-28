<?php
/**
 * Shared helpers: form state, spam checks, redirects and branded email.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Errors and submitted values for a form that failed validation on this request. */
function morrow_form_state( $form, $errors = null, $values = null ) {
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

function morrow_old( $form, $key, $default = '' ) {
	$state = morrow_form_state( $form );
	return isset( $state['values'][ $key ] ) ? $state['values'][ $key ] : $default;
}

function morrow_form_errors_html( $form ) {
	$state = morrow_form_state( $form );
	if ( ! $state['errors'] ) {
		return '';
	}
	$html = '<div class="mb-alert mb-alert--error" role="alert"><strong>Please check the form:</strong><ul>';
	foreach ( $state['errors'] as $error ) {
		$html .= '<li>' . esc_html( $error ) . '</li>';
	}
	return $html . '</ul></div>';
}

function morrow_post( $key ) {
	return isset( $_POST[ $key ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

/** Hidden honeypot field: bots fill every input, people never see this one. */
function morrow_honeypot_field() {
	return '<p class="mb-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="mb_website" tabindex="-1" autocomplete="off"></label></p>';
}

function morrow_is_spam() {
	return ! empty( $_POST['mb_website'] ); // phpcs:ignore WordPress.Security.NonceVerification
}

/** Per-IP throttle: true when $max submissions in $window seconds is exceeded. */
function morrow_throttled( $form, $max = 5, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli';
	$key = 'mb_rl_' . $form . '_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return true;
	}
	set_transient( $key, $hit + 1, $window );
	return false;
}

/** Email wrapped in the WooCommerce template so it matches the order emails. */
function morrow_mail( $to, $subject, $heading, $body_html, $reply_to = '' ) {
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

function morrow_store_email() {
	$email = get_option( 'woocommerce_email_from_address' );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

/** Permalink of the published page with this slug, or a home URL fallback. */
function morrow_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Redirect back to the page the form was on. wp_get_referer() returns false
 * when a form posts to its own page, so use the raw referer and validate it.
 */
function morrow_redirect_back( $args, $fragment = '' ) {
	$url = wp_get_raw_referer();
	if ( ! $url && isset( $_SERVER['REQUEST_URI'] ) && 'admin-post.php' !== basename( (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) ) ) {
		$url = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	}
	$url = wp_validate_redirect( $url ? $url : '', home_url( '/' ) );
	$url = remove_query_arg( array( 'consult', 'ref', 'contact', 'subscribed', 'reminder', 'session' ), $url );
	$url = preg_replace( '/#.*$/', '', $url );
	wp_safe_redirect( add_query_arg( $args, $url ) . ( $fragment ? '#' . $fragment : '' ) );
	exit;
}

function morrow_date_label( $date ) {
	return date_i18n( 'l j F Y', strtotime( $date . ' 12:00:00' ) );
}

function morrow_time_label( $slot ) {
	return date_i18n( 'g:i a', strtotime( '2000-01-01 ' . $slot ) );
}

/** Small key/value table for emails. */
function morrow_email_table( $rows ) {
	$html = '<table cellspacing="0" cellpadding="6" style="width:100%;border:1px solid #e5e5e5;margin:0 0 16px">';
	foreach ( $rows as $label => $value ) {
		$html .= '<tr><th style="text-align:left;border:1px solid #e5e5e5;width:32%">' . esc_html( $label ) . '</th><td style="border:1px solid #e5e5e5">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	return $html . '</table>';
}
