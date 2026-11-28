<?php
/**
 * Shared helpers.
 *
 * @package SeedlarkCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send a branded HTML email (WooCommerce template when available).
 *
 * @param string $to      Recipient.
 * @param string $subject Subject.
 * @param string $heading Email heading.
 * @param string $body    HTML body.
 * @return bool
 */
function seedlark_core_send_mail( $to, $subject, $heading, $body ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body );
		return (bool) $mailer->send( $to, $subject, $message );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * URL of the first page using a Seedlark page template.
 *
 * @param string $slug     booking|pricing|reviews|compare|order-status.
 * @param string $fallback Fallback.
 * @return string
 */
function seedlark_core_page_url( $slug, $fallback = '' ) {
	if ( function_exists( 'seedlark_page_url_by_template' ) ) {
		return seedlark_page_url_by_template( 'page-templates/template-' . $slug . '.php', $fallback );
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
function seedlark_core_stars( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	/* translators: %s: rating out of 5 */
	$label = sprintf( __( 'Rated %s out of 5', 'seedlark-core' ), number_format_i18n( $rating, 1 ) );
	return '<span class="sl-stars" style="--sl-rating:' . esc_attr( $rating ) . '" role="img" aria-label="' . esc_attr( $label ) . '">★★★★★</span>';
}

/**
 * Product illustration/thumbnail for plugin output.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function seedlark_core_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail' );
	}
	if ( function_exists( 'seedlark_illustration' ) && function_exists( 'seedlark_product_kind' ) ) {
		return seedlark_illustration( seedlark_product_kind( $product ) );
	}
	return $product->get_image( 'woocommerce_thumbnail' );
}

/**
 * Comma list of term names.
 *
 * @param int    $post_id  Post.
 * @param string $taxonomy Taxonomy.
 * @return string
 */
function seedlark_core_term_list( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}
