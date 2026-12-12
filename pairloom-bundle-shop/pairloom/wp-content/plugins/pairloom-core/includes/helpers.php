<?php
/**
 * Shared helpers.
 *
 * @package PairloomCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is WooCommerce loaded?
 *
 * @return bool
 */
function pairloom_has_wc() {
	return class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' );
}

/**
 * Split a textarea value into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function pairloom_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/**
 * Bundle ("Pair") settings for a product, with defaults.
 *
 * @param WC_Product|int $product Product or ID.
 * @return array Empty array when the product does not exist.
 */
function pairloom_bundle( $product ) {
	if ( ! pairloom_has_wc() ) {
		return array();
	}
	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}
	if ( ! $product instanceof WC_Product ) {
		return array();
	}
	$id  = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$get = function ( $key, $default = '' ) use ( $id ) {
		$value = get_post_meta( $id, $key, true );
		return ( '' === $value || false === $value ) ? $default : $value;
	};

	return array(
		'physical'     => pairloom_lines( $get( '_pl_physical' ) ),
		'digital'      => pairloom_lines( $get( '_pl_digital' ) ),
		'digital_note' => (string) $get( '_pl_digital_note' ),
		'lead_days'    => absint( $get( '_pl_lead_days', 4 ) ),
		'proof'        => 'yes' === $get( '_pl_proof', 'yes' ),
		'ask_name'     => 'yes' === $get( '_pl_ask_name', 'no' ),
		'name_label'   => (string) $get( '_pl_name_label', __( 'Name on the keepsake', 'pairloom-core' ) ),
		'name_max'     => max( 4, absint( $get( '_pl_name_max', 24 ) ) ),
		'ask_date'     => 'yes' === $get( '_pl_ask_date', 'no' ),
		'date_label'   => (string) $get( '_pl_date_label', __( 'Special date', 'pairloom-core' ) ),
		'ask_message'  => 'yes' === $get( '_pl_ask_message', 'no' ),
		'message_max'  => max( 20, absint( $get( '_pl_message_max', 160 ) ) ),
		'message_label' => (string) $get( '_pl_message_label', __( 'Message', 'pairloom-core' ) ),
		'styles'       => array_values( array_filter( array_map( 'trim', explode( ',', (string) $get( '_pl_styles' ) ) ) ) ),
		'wrap_price'   => (float) $get( '_pl_wrap_price', 0 ),
		'rush_price'   => (float) $get( '_pl_rush_price', 0 ),
		'schedule'     => 'yes' === $get( '_pl_schedule', 'no' ),
	);
}

/**
 * Does the product ask for any personalisation before it can be added to the cart?
 *
 * @param WC_Product|int $product Product.
 * @return bool
 */
function pairloom_needs_personalising( $product ) {
	$b = pairloom_bundle( $product );
	return $b && ( $b['ask_name'] || $b['ask_date'] || $b['ask_message'] || $b['styles'] );
}

/**
 * Add business days (Mon–Fri) to today and return a timestamp in the site timezone.
 *
 * @param int $days Business days.
 * @return int
 */
function pairloom_business_days_from_now( $days ) {
	$date = new DateTime( 'now', wp_timezone() );
	$days = absint( $days );
	while ( $days > 0 ) {
		$date->modify( '+1 day' );
		if ( (int) $date->format( 'N' ) < 6 ) {
			--$days;
		}
	}
	return $date->getTimestamp();
}

/**
 * Human "ships by" date for a lead time.
 *
 * @param int $lead_days Business days.
 * @return string
 */
function pairloom_ship_by_label( $lead_days ) {
	return wp_date( 'D j M', pairloom_business_days_from_now( max( 1, (int) $lead_days ) ) );
}

/**
 * URL of a page created by setup (order_status, booking, compare, reviews, pricing, how).
 *
 * @param string $key Page key.
 * @return string
 */
function pairloom_page_url( $key ) {
	$id = (int) get_option( 'pairloom_page_' . $key );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id );
	}
	return home_url( '/' );
}

/**
 * Order journey steps shown on the status page, in emails and in My Account.
 *
 * @return array key => [label, description]
 */
function pairloom_order_steps() {
	return array(
		'placed'    => array( __( 'Order placed', 'pairloom-core' ), __( 'We have your order and personalisation details.', 'pairloom-core' ) ),
		'proof'     => array( __( 'Proof sent', 'pairloom-core' ), __( 'A designer sends a free digital proof for you to approve.', 'pairloom-core' ) ),
		'studio'    => array( __( 'In the studio', 'pairloom-core' ), __( 'Your keepsake is printed, engraved or bound by hand.', 'pairloom-core' ) ),
		'shipped'   => array( __( 'Shipped', 'pairloom-core' ), __( 'On its way, with tracking.', 'pairloom-core' ) ),
		'delivered' => array( __( 'Delivered', 'pairloom-core' ), __( 'Unwrapped, and the digital half ready to play.', 'pairloom-core' ) ),
	);
}

/**
 * Index of the current step (0-based) for an order, or -1 when the order is not active.
 *
 * @param WC_Order $order Order.
 * @return int
 */
function pairloom_order_step_index( $order ) {
	$map = array(
		'pending'     => 0,
		'on-hold'     => 0,
		'processing'  => 0,
		'pl-proofing' => 1,
		'pl-crafting' => 2,
		'pl-shipped'  => 3,
		'completed'   => 4,
	);
	$status = $order->get_status();
	return isset( $map[ $status ] ) ? $map[ $status ] : -1;
}

/**
 * Personalisation data stored on an order line item.
 *
 * @param WC_Order_Item_Product $item Item.
 * @return array
 */
function pairloom_item_data( $item ) {
	$data = $item->get_meta( '_pl_data' );
	return is_array( $data ) ? $data : array();
}

/**
 * Published product IDs, best average rating first.
 *
 * @param int $limit How many.
 * @return int[]
 */
function pairloom_top_rated_ids( $limit = 8 ) {
	return array_map(
		'intval',
		get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'fields'         => 'ids',
				'meta_key'       => '_wc_average_rating', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => array(
					'meta_value_num' => 'DESC',
					'menu_order'     => 'ASC',
				),
			)
		)
	);
}

/**
 * Simple per-IP rate limit.
 *
 * @param string $bucket  Bucket name.
 * @param int    $max     Max hits.
 * @param int    $window  Seconds.
 * @return bool True when the request is allowed.
 */
function pairloom_rate_ok( $bucket, $max = 10, $window = 600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'pl_rl_' . md5( $bucket . '|' . $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= $max ) {
		return false;
	}
	set_transient( $key, $hit + 1, $window );
	return true;
}

/**
 * Send an email in the WooCommerce branded wrapper when available, plain wp_mail otherwise.
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Heading.
 * @param string $html    Body HTML.
 * @param array  $headers Extra headers.
 * @return bool
 */
function pairloom_mail( $to, $subject, $heading, $html, $headers = array() ) {
	if ( pairloom_has_wc() && function_exists( 'WC' ) ) {
		$mailer = WC()->mailer();
		$body   = $mailer->wrap_message( $heading, $html );
		$email  = new WC_Email();
		$body   = $email->style_inline( $body );
		return $mailer->send( $to, $subject, $body, $headers );
	}
	$headers[] = 'Content-Type: text/html; charset=UTF-8';
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $html, $headers );
}
