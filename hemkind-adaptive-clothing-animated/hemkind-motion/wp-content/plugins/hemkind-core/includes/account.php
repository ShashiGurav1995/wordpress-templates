<?php
/**
 * My Account → "Fit consultations": a customer's consultation requests and their status.
 *
 * @package HemkindCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the endpoint through WooCommerce (WC adds the rewrite rule for every query var).
 *
 * @param array $vars Query vars.
 * @return array
 */
function hemkind_core_account_query_vars( $vars ) {
	$vars['fit-consultations'] = 'fit-consultations';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'hemkind_core_account_query_vars' );

/**
 * Flush rewrites once after the endpoint is added (or its version changes).
 */
function hemkind_core_account_maybe_flush() {
	if ( '1' !== get_option( 'hemkind_account_endpoints' ) ) {
		flush_rewrite_rules( false );
		update_option( 'hemkind_account_endpoints', '1' );
	}
}
add_action( 'init', 'hemkind_core_account_maybe_flush', 99 );

/**
 * Menu item (after Orders).
 *
 * @param array $items Items.
 * @return array
 */
function hemkind_core_account_menu( $items ) {
	$out = array();
	foreach ( $items as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'orders' === $key ) {
			$out['fit-consultations'] = __( 'Fit consultations', 'hemkind-core' );
		}
	}
	if ( ! isset( $out['fit-consultations'] ) ) {
		$out['fit-consultations'] = __( 'Fit consultations', 'hemkind-core' );
	}
	return $out;
}
add_filter( 'woocommerce_account_menu_items', 'hemkind_core_account_menu' );

/**
 * Endpoint title.
 *
 * @return string
 */
function hemkind_core_account_title() {
	return __( 'Fit consultations', 'hemkind-core' );
}
add_filter( 'woocommerce_endpoint_fit-consultations_title', 'hemkind_core_account_title' );

/**
 * Bookings that belong to a user (by account or by the email they used).
 *
 * @param WP_User $user User.
 * @return WP_Post[]
 */
function hemkind_core_user_bookings( $user ) {
	return get_posts(
		array(
			'post_type'      => 'hk_booking',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array(
					'key'   => '_hk_user',
					'value' => (int) $user->ID,
				),
				array(
					'key'   => '_hk_email',
					'value' => $user->user_email,
				),
			),
		)
	);
}

/**
 * Endpoint content.
 */
function hemkind_core_account_content() {
	$user     = wp_get_current_user();
	$bookings = hemkind_core_user_bookings( $user );
	$slots    = hemkind_core_booking_options( 'slots' );
	$formats  = hemkind_core_booking_options( 'formats' );
	$statuses = hemkind_core_booking_options( 'statuses' );
	$book_url = get_page_by_path( 'fit-consultation' ) ? get_permalink( get_page_by_path( 'fit-consultation' ) ) : home_url( '/' );

	echo '<p>' . esc_html__( 'Free 20-minute calls with our fit team. We confirm the exact time by email within one business day.', 'hemkind-core' ) . '</p>';
	if ( ! $bookings ) {
		echo '<div class="woocommerce-info">' . esc_html__( 'You haven’t booked a consultation yet.', 'hemkind-core' ) . ' <a class="button" href="' . esc_url( $book_url ) . '">' . esc_html__( 'Book a free call', 'hemkind-core' ) . '</a></div>';
		return;
	}
	echo '<table class="woocommerce-orders-table shop_table shop_table_responsive hk-account-bookings"><thead><tr>';
	foreach ( array( __( 'Requested date', 'hemkind-core' ), __( 'Time window', 'hemkind-core' ), __( 'Format', 'hemkind-core' ), __( 'Status', 'hemkind-core' ), __( 'Confirmed time', 'hemkind-core' ) ) as $h ) {
		echo '<th scope="col">' . esc_html( $h ) . '</th>';
	}
	echo '</tr></thead><tbody>';
	foreach ( $bookings as $b ) {
		$date   = get_post_meta( $b->ID, '_hk_date', true );
		$slot   = get_post_meta( $b->ID, '_hk_slot', true );
		$format = get_post_meta( $b->ID, '_hk_format', true );
		$status = get_post_meta( $b->ID, '_hk_status', true );
		$time   = get_post_meta( $b->ID, '_hk_confirmed_time', true );
		$link   = get_post_meta( $b->ID, '_hk_link', true );
		$ts     = $date ? strtotime( $date ) : 0;
		echo '<tr>';
		echo '<td data-title="' . esc_attr__( 'Requested date', 'hemkind-core' ) . '">' . esc_html( $ts ? wp_date( get_option( 'date_format' ), $ts ) : '—' ) . '</td>';
		echo '<td data-title="' . esc_attr__( 'Time window', 'hemkind-core' ) . '">' . esc_html( isset( $slots[ $slot ] ) ? $slots[ $slot ] : '—' ) . '</td>';
		echo '<td data-title="' . esc_attr__( 'Format', 'hemkind-core' ) . '">' . esc_html( isset( $formats[ $format ] ) ? $formats[ $format ] : '—' ) . '</td>';
		echo '<td data-title="' . esc_attr__( 'Status', 'hemkind-core' ) . '"><mark class="order-status status-' . esc_attr( $status ) . '"><span>' . esc_html( isset( $statuses[ $status ] ) ? $statuses[ $status ] : '—' ) . '</span></mark></td>';
		echo '<td data-title="' . esc_attr__( 'Confirmed time', 'hemkind-core' ) . '">' . esc_html( $time ? $time : '—' ) . ( 'confirmed' === $status && $link ? '<br>' . wp_kses_post( make_clickable( esc_html( $link ) ) ) : '' ) . '</td>';
		echo '</tr>';
	}
	echo '</tbody></table><p><a class="button" href="' . esc_url( $book_url ) . '">' . esc_html__( 'Book another call', 'hemkind-core' ) . '</a></p>';
}
add_action( 'woocommerce_account_fit-consultations_endpoint', 'hemkind_core_account_content' );
