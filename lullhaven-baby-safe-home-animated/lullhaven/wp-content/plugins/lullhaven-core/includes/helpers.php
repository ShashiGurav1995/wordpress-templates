<?php
/**
 * Shared helpers.
 *
 * @package LullhavenCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is WooCommerce active?
 *
 * @return bool
 */
function lhc_wc_active() {
	return class_exists( 'WooCommerce' );
}

/**
 * Inline SVG icon set shared by plugin components (theme has its own richer set).
 *
 * @param string $name Icon name.
 * @return string
 */
function lhc_icon( $name ) {
	$icons = array(
		'shield' => '<path d="M12 3l7 3v5c0 4.5-3 8.3-7 10-4-1.7-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
		'check'  => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'x'      => '<path d="M6 6l12 12M18 6L6 18"/>',
		'leaf'   => '<path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14z"/><path d="M5 19l7-7"/>',
		'scale'  => '<path d="M12 4v16M5 20h14M6 8h12"/><path d="M6 8l-3 6h6L6 8zM18 8l-3 6h6l-3-6z"/>',
		'star'   => '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/>',
		'truck'  => '<path d="M3 6h11v9H3zM14 9h4l3 3v3h-7z"/><circle cx="7" cy="17" r="1.8"/><circle cx="17" cy="17" r="1.8"/>',
		'box'    => '<path d="M3 7.5L12 3l9 4.5v9L12 21l-9-4.5v-9z"/><path d="M3 7.5l9 4.5 9-4.5M12 12v9"/>',
		'home'   => '<path d="M4 11l8-7 8 7v9H4z"/><path d="M10 20v-5h4v5"/>',
		'cal'    => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'flask'  => '<path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4a2 2 0 0 0 1.8-3l-5-9V3"/><path d="M7.5 15h9"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="lh-ico lh-ico--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Star rating markup (accessible).
 *
 * @param float $rating Rating 0-5.
 * @param int   $count  Optional review count.
 * @return string
 */
function lhc_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$pct    = ( $rating / 5 ) * 100;
	/* translators: %s: rating out of 5 */
	$label = sprintf( __( 'Rated %s out of 5', 'lullhaven-core' ), number_format_i18n( $rating, 1 ) );
	$html  = '<span class="lh-stars" role="img" aria-label="' . esc_attr( $label ) . '"><span class="lh-stars__fill" style="width:' . esc_attr( round( $pct, 1 ) ) . '%"></span></span>';
	if ( $count ) {
		$html .= ' <span class="lh-stars__count">(' . esc_html( number_format_i18n( $count ) ) . ')</span>';
	}
	return $html;
}

/**
 * Find the first published page that contains a shortcode, cached in an option.
 *
 * @param string $shortcode Shortcode tag.
 * @param string $option    Option used as cache / admin override.
 * @return int Page ID or 0.
 */
function lhc_find_page_with_shortcode( $shortcode, $option ) {
	$page_id = (int) get_option( $option );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return $page_id;
	}
	global $wpdb;
	$like    = '%' . $wpdb->esc_like( '[' . $shortcode ) . '%';
	$page_id = (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY ID ASC LIMIT 1",
			$like
		)
	);
	if ( $page_id ) {
		update_option( $option, $page_id, false );
	}
	return $page_id;
}

/**
 * URL of the dynamic compare page.
 *
 * @return string
 */
function lhc_compare_page_url() {
	$id = lhc_find_page_with_shortcode( 'lullhaven_compare', 'lhc_compare_page_id' );
	return $id ? get_permalink( $id ) : home_url( '/compare/' );
}

/**
 * URL of the safety-consult booking page.
 *
 * @return string
 */
function lhc_booking_page_url() {
	$id = lhc_find_page_with_shortcode( 'lullhaven_booking', 'lhc_booking_page_id' );
	return $id ? get_permalink( $id ) : home_url( '/safety-consult/' );
}

/**
 * URL of the order status page.
 *
 * @return string
 */
function lhc_order_status_page_url() {
	$id = lhc_find_page_with_shortcode( 'lullhaven_order_status', 'lhc_order_status_page_id' );
	return $id ? get_permalink( $id ) : home_url( '/track-order/' );
}

/**
 * Clear cached page lookups when pages change.
 */
add_action(
	'save_post_page',
	function () {
		delete_option( 'lhc_compare_page_id' );
		delete_option( 'lhc_booking_page_id' );
		delete_option( 'lhc_order_status_page_id' );
	}
);

/**
 * Send a branded HTML email, wrapped in the WooCommerce email template when available.
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Heading shown in the email.
 * @param string $body    HTML body.
 * @return bool
 */
function lhc_send_mail( $to, $subject, $heading, $body ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body );
		return (bool) $mailer->send( $to, $subject, $message, "Content-Type: text/html\r\n" );
	}
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body, $headers );
}
