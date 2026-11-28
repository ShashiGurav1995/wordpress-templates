<?php
/**
 * Shared helpers: form state, spam checks, branded email and redirects.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Errors and submitted values for a form that failed validation on this request. */
function mmc_form_state( $form, $errors = null, $values = null ) {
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

function mmc_old( $form, $key, $default = '' ) {
	$state = mmc_form_state( $form );
	return isset( $state['values'][ $key ] ) ? $state['values'][ $key ] : $default;
}

function mmc_form_errors_html( $form ) {
	$state = mmc_form_state( $form );
	if ( ! $state['errors'] ) {
		return '';
	}
	$html = '<div class="mm-alert mm-alert--error" role="alert"><strong>Please check the form:</strong><ul>';
	foreach ( $state['errors'] as $error ) {
		$html .= '<li>' . esc_html( $error ) . '</li>';
	}
	return $html . '</ul></div>';
}

function mmc_post( $key ) {
	return isset( $_POST[ $key ] ) ? trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
}

/** Hidden honeypot field; bots fill every input, people never see this one. */
function mmc_honeypot_field() {
	return '<p class="mm-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="mm_website" tabindex="-1" autocomplete="off"></label></p>';
}

function mmc_is_spam() {
	return ! empty( $_POST['mm_website'] ); // phpcs:ignore WordPress.Security.NonceVerification
}

/** Per-IP throttle: true once $max submissions were made within $window seconds. */
function mmc_throttled( $form, $max = 5, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'cli';
	$key = 'mm_rl_' . $form . '_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return true;
	}
	set_transient( $key, $hit + 1, $window );
	return false;
}

/** Email wrapped in the WooCommerce template so it matches order emails. */
function mmc_mail( $to, $subject, $heading, $body_html, $reply_to = '' ) {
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

/** Where staff notifications go (Moss & Mutt → Settings, else the WooCommerce sender). */
function mmc_store_email() {
	$email = get_option( 'mmc_notify_email' );
	if ( ! is_email( $email ) ) {
		$email = get_option( 'woocommerce_email_from_address' );
	}
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}

/** Permalink of the published page with this slug, or a home URL fallback. */
function mmc_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Redirect back to the page a form was posted from.
 * wp_get_referer() returns false when a form posts to its own page, which is
 * exactly how the shortcode forms work, so use the raw referer and validate it.
 */
function mmc_redirect_back( $args, $fragment = '' ) {
	$url = wp_get_raw_referer();
	if ( ! $url && isset( $_SERVER['REQUEST_URI'] ) && 'admin-post.php' !== basename( wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) ) ) {
		$url = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	}
	$url = wp_validate_redirect( $url ? $url : '', home_url( '/' ) );
	$url = remove_query_arg( array( 'swap', 'ref', 'contact', 'subscribed' ), $url );
	$url = preg_replace( '/#.*$/', '', $url );
	wp_safe_redirect( add_query_arg( $args, $url ) . ( $fragment ? '#' . $fragment : '' ) );
	exit;
}

function mmc_date_label( $date ) {
	return date_i18n( 'l j F Y', strtotime( $date . ' 12:00:00' ) );
}

function mmc_time_label( $slot ) {
	return date_i18n( 'g:i a', strtotime( '2000-01-01 ' . $slot ) );
}

function mmc_pet_types() {
	return array(
		'dog'   => 'Dog',
		'cat'   => 'Cat',
		'both'  => 'Dog & cat',
		'other' => 'Another critter',
	);
}
