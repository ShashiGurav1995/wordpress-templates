<?php
/**
 * Shared helpers.
 *
 * @package PanforgeCore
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
function panforge_core_send_mail( $to, $subject, $heading, $body ) {
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$mailer  = WC()->mailer();
		$message = $mailer->wrap_message( $heading, $body );
		return (bool) $mailer->send( $to, $subject, $message );
	}
	return wp_mail( $to, $subject, '<h2>' . esc_html( $heading ) . '</h2>' . $body, array( 'Content-Type: text/html; charset=UTF-8' ) );
}

/**
 * URL of the first page using a Panforge page template.
 *
 * @param string $slug     booking|pricing|reviews|compare|order-status.
 * @param string $fallback Fallback URL.
 * @return string
 */
function panforge_core_page_url( $slug, $fallback = '' ) {
	if ( function_exists( 'panforge_page_url_by_template' ) ) {
		return panforge_page_url_by_template( 'page-templates/template-' . $slug . '.php', $fallback );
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
function panforge_core_stars( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	/* translators: %s: rating out of 5 */
	$label = sprintf( __( 'Rated %s out of 5', 'panforge-core' ), number_format_i18n( $rating, 1 ) );
	return '<span class="pf-stars" style="--pf-rating:' . esc_attr( $rating ) . '" role="img" aria-label="' . esc_attr( $label ) . '">★★★★★</span>';
}

/**
 * Product photo, or the theme's illustration when there is no photo.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function panforge_core_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail' );
	}
	if ( function_exists( 'panforge_illustration' ) && function_exists( 'panforge_product_kind' ) ) {
		return panforge_illustration( panforge_product_kind( $product ) );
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
function panforge_core_term_list( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	return implode( ', ', wp_list_pluck( $terms, 'name' ) );
}

/**
 * Weight in hand — the number cooks compare between knives and pans.
 *
 * @param WC_Product $product Product.
 * @param bool       $html    Return formatted HTML (true) or grams as a float (false).
 * @return string|float Empty string / 0 when no weight is set.
 */
function panforge_core_weight( $product, $html = true ) {
	$grams = (float) $product->get_meta( '_pf_weight' );
	if ( $grams <= 0 ) {
		return $html ? '' : 0;
	}
	if ( ! $html ) {
		return $grams;
	}
	$label = $grams >= 1000
		/* translators: %s: kilograms */
		? sprintf( __( '%s kg', 'panforge-core' ), number_format_i18n( $grams / 1000, 2 ) )
		/* translators: %s: grams */
		: sprintf( __( '%s g', 'panforge-core' ), number_format_i18n( $grams ) );
	return '<span class="pf-weight" title="' . esc_attr__( 'Weight in hand', 'panforge-core' ) . '">' . esc_html( $label ) . '</span>';
}

/**
 * Is this product a sharp-edged tool (knives, mandolines, graters)?
 *
 * @param WC_Product $product Product or variation.
 * @return bool
 */
function panforge_core_is_blade( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return false;
	}
	$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	return $parent && 'yes' === $parent->get_meta( '_pf_blade' );
}

/**
 * Care options for the care field.
 *
 * @return array
 */
function panforge_core_care_options() {
	return array(
		''           => __( 'Not set', 'panforge-core' ),
		'handwash'   => __( 'Hand wash, dry straight away', 'panforge-core' ),
		'dishwasher' => __( 'Dishwasher safe', 'panforge-core' ),
		'season'     => __( 'Hand wash, dry on the hob, wipe with oil', 'panforge-core' ),
		'wood'       => __( 'Hand wash; oil the wood monthly', 'panforge-core' ),
		'hone'       => __( 'Hand wash; hone weekly, sharpen yearly', 'panforge-core' ),
		'wipe'       => __( 'Wipe clean; keep electronics dry', 'panforge-core' ),
	);
}
