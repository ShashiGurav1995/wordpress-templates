<?php
/**
 * Shared helpers.
 *
 * @package CrumbwrightCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send a branded HTML email (WooCommerce wrapper when available).
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Email heading.
 * @param string $body    HTML body.
 * @return bool
 */
function crumbwright_core_send_mail( $to, $subject, $heading, $body ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body );
		return (bool) $mailer->send( $to, $subject, $message );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * URL of the first page using a Crumbwright page template.
 *
 * @param string $slug     booking|pricing|reviews|compare|order-status.
 * @param string $fallback Fallback URL.
 * @return string
 */
function crumbwright_core_page_url( $slug, $fallback = '' ) {
	if ( function_exists( 'crumbwright_page_url_by_template' ) ) {
		return crumbwright_page_url_by_template( 'page-templates/template-' . $slug . '.php', $fallback );
	}
	$ids = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 'page-templates/template-' . $slug . '.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? get_permalink( $ids[0] ) : ( $fallback ? $fallback : home_url( '/' ) );
}

/**
 * CSS-only star rating.
 *
 * @param float $rating 0–5.
 * @return string
 */
function crumbwright_core_stars( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	/* translators: %s: rating out of 5 */
	$label = sprintf( __( 'Rated %s out of 5', 'crumbwright-core' ), number_format_i18n( $rating, 1 ) );
	return '<span class="cw-stars" style="--cw-rating:' . esc_attr( $rating ) . '" role="img" aria-label="' . esc_attr( $label ) . '">★★★★★</span>';
}

/**
 * Product photo, or the theme's illustration when there is no photo.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function crumbwright_core_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail' );
	}
	if ( function_exists( 'crumbwright_illustration' ) && function_exists( 'crumbwright_product_kind' ) ) {
		return crumbwright_illustration( crumbwright_product_kind( $product ) );
	}
	return $product->get_image( 'woocommerce_thumbnail' );
}

/**
 * Comma list of term names.
 *
 * @param int    $post_id  Post id.
 * @param string $taxonomy Taxonomy.
 * @return string
 */
function crumbwright_core_term_list( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}

/**
 * Price per 100 g (or per 100 ml) — the number bakers actually compare.
 *
 * @param WC_Product $product Product.
 * @param bool       $html    Return formatted HTML (true) or a float (false).
 * @return string|float Empty string / 0 when the product has no net weight.
 */
function crumbwright_core_unit_price( $product, $html = true ) {
	$grams = (float) $product->get_meta( '_cw_net_grams' );
	$price = (float) wc_get_price_to_display( $product );
	if ( $grams <= 0 || $price <= 0 ) {
		return $html ? '' : 0;
	}
	$per = $price / $grams * 100;
	if ( ! $html ) {
		return $per;
	}
	$unit = 'ml' === $product->get_meta( '_cw_unit' ) ? __( '100 ml', 'crumbwright-core' ) : __( '100 g', 'crumbwright-core' );
	return '<span class="cw-unit-price">' . wp_kses_post( wc_price( $per ) ) . ' / ' . esc_html( $unit ) . '</span>';
}

/**
 * Is it "warm season" for cold-pack shipping? Northern-hemisphere default (May–September), filterable.
 *
 * @return bool
 */
function crumbwright_core_is_warm_season() {
	$months = (array) apply_filters( 'crumbwright_warm_months', array( 5, 6, 7, 8, 9 ) );
	return in_array( (int) wp_date( 'n' ), array_map( 'intval', $months ), true );
}

/**
 * Storage options for the storage field.
 *
 * @return array
 */
function crumbwright_core_storage_options() {
	return array(
		''        => __( 'Not set', 'crumbwright-core' ),
		'pantry'  => __( 'Cool, dry pantry', 'crumbwright-core' ),
		'airtight'=> __( 'Airtight, away from light', 'crumbwright-core' ),
		'cool'    => __( 'Cool (15–18 °C), away from odours', 'crumbwright-core' ),
		'fridge'  => __( 'Refrigerate after opening', 'crumbwright-core' ),
		'freezer' => __( 'Freezer for long-term storage', 'crumbwright-core' ),
	);
}
