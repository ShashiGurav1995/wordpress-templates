<?php
/**
 * WooCommerce integration: catalogue layout, adaptive filters, product cards,
 * product-detail additions, cart progress and image fallbacks.
 *
 * @package Hemkind
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------------------
 * Catalogue layout
 * --------------------------------------------------------------------- */

add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	}
);
add_filter(
	'loop_shop_columns',
	function () {
		return 3;
	}
);
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/**
 * Toolbar wrapper around result count + ordering.
 */
function hemkind_toolbar_open() {
	echo '<div class="shop-toolbar">';
}
/**
 * Close toolbar.
 */
function hemkind_toolbar_close() {
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'hemkind_toolbar_open', 15 );
add_action( 'woocommerce_before_shop_loop', 'hemkind_toolbar_close', 35 );

/**
 * Wrap loop thumbnails for consistent aspect ratio and badge positioning.
 */
function hemkind_loop_thumb_open() {
	echo '<div class="hk-thumb">';
}
/**
 * Close thumb wrapper.
 */
function hemkind_loop_thumb_close() {
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'hemkind_loop_thumb_open', 5 );
add_action( 'woocommerce_before_shop_loop_item_title', 'hemkind_loop_thumb_close', 15 );

/**
 * Adaptive feature chips on product cards.
 *
 * @param WC_Product|null $product Product.
 * @param int             $limit   Max chips.
 */
function hemkind_feature_chips( $product = null, $limit = 2 ) {
	if ( ! $product instanceof WC_Product ) {
		$product = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
	}
	if ( ! $product instanceof WC_Product || ! taxonomy_exists( 'hk_feature' ) ) {
		return;
	}
	$terms = get_the_terms( $product->get_id(), 'hk_feature' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return;
	}
	echo '<ul class="hk-chips" aria-label="' . esc_attr__( 'Adaptive features', 'hemkind' ) . '">';
	foreach ( array_slice( $terms, 0, $limit ) as $term ) {
		echo '<li>' . esc_html( $term->name ) . '</li>';
	}
	echo '</ul>';
}
add_action( 'woocommerce_after_shop_loop_item_title', 'hemkind_feature_chips', 4 );

/**
 * Compare toggle button.
 *
 * @param WC_Product|null $product Product.
 */
function hemkind_compare_button( $product = null ) {
	if ( ! $product instanceof WC_Product ) {
		$product = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
	}
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	printf(
		'<button type="button" class="hk-compare-toggle" data-compare-id="%1$d" data-compare-name="%2$s" aria-pressed="false">%3$s<span>%4$s</span></button>',
		absint( $product->get_id() ),
		esc_attr( $product->get_name() ),
		hemkind_icon( 'compare' ), // phpcs:ignore WordPress.Security.EscapeOutput
		esc_html__( 'Compare', 'hemkind' )
	);
}
add_action( 'woocommerce_after_shop_loop_item', 'hemkind_compare_button', 15 );

/* ------------------------------------------------------------------------
 * Illustrated image fallbacks (used until real product photos are added)
 * --------------------------------------------------------------------- */

/**
 * Replace placeholder images with garment illustrations.
 *
 * @param string     $image       Image HTML.
 * @param WC_Product $product     Product.
 * @param string     $size        Size.
 * @param array      $attr        Attributes.
 * @param bool       $placeholder Whether placeholders are allowed.
 * @return string
 */
function hemkind_product_image_fallback( $image, $product, $size = '', $attr = array(), $placeholder = true ) {
	if ( ! $placeholder || ! $product instanceof WC_Product || $product->get_image_id() ) {
		return $image;
	}
	if ( $product->get_parent_id() ) {
		$parent = wc_get_product( $product->get_parent_id() );
		if ( $parent && $parent->get_image_id() ) {
			return $image;
		}
	}
	return '<span class="hk-product-art">' . hemkind_product_art( $product ) . '</span>';
}
add_filter( 'woocommerce_product_get_image', 'hemkind_product_image_fallback', 10, 5 );

/**
 * Single product gallery fallback.
 *
 * @param string $html          HTML.
 * @param int    $attachment_id Attachment.
 * @return string
 */
function hemkind_single_image_fallback( $html, $attachment_id ) {
	global $product;
	if ( ! $attachment_id && $product instanceof WC_Product ) {
		return '<div class="woocommerce-product-gallery__image--placeholder hk-single-art">' . hemkind_product_art( $product ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'hemkind_single_image_fallback', 10, 2 );

/* ------------------------------------------------------------------------
 * Product detail
 * --------------------------------------------------------------------- */

/**
 * "Designed for" + adaptive features under the price.
 */
function hemkind_single_adaptive_summary() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$needs    = taxonomy_exists( 'hk_need' ) ? get_the_terms( $product->get_id(), 'hk_need' ) : false;
	$features = taxonomy_exists( 'hk_feature' ) ? get_the_terms( $product->get_id(), 'hk_feature' ) : false;
	$details  = function_exists( 'hemkind_core_get_details' ) ? hemkind_core_get_details( $product->get_id() ) : array();

	if ( ! $needs && ! $features && empty( $details['ease'] ) ) {
		return;
	}
	echo '<div class="hk-adaptive-summary">';
	if ( ! empty( $details['ease'] ) ) {
		$ease = (int) $details['ease'];
		echo '<div class="hk-ease"><span class="hk-ease-label">' . esc_html__( 'Dressing ease', 'hemkind' ) . '</span><span class="hk-ease-meter" role="img" aria-label="' . esc_attr( sprintf( /* translators: %d: score */ __( 'Dressing ease %d out of 5', 'hemkind' ), $ease ) ) . '">';
		for ( $i = 1; $i <= 5; $i++ ) {
			echo '<i class="' . ( $i <= $ease ? 'on' : '' ) . '"></i>';
		}
		echo '</span><b>' . esc_html( $ease ) . '/5</b></div>';
	}
	if ( $needs && ! is_wp_error( $needs ) ) {
		echo '<p class="hk-summary-row"><span>' . esc_html__( 'Designed for', 'hemkind' ) . '</span>';
		foreach ( $needs as $term ) {
			echo '<a class="hk-chip-link" href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
		}
		echo '</p>';
	}
	if ( $features && ! is_wp_error( $features ) ) {
		echo '<ul class="hk-feature-list">';
		foreach ( $features as $term ) {
			echo '<li>' . hemkind_icon( 'check' ) . esc_html( $term->name ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'hemkind_single_adaptive_summary', 15 );

/**
 * Reassurance panel below the add-to-cart button.
 */
function hemkind_single_assurance() {
	global $product;
	$days = (int) hemkind_option( 'hemkind_return_days' );
	echo '<div class="hk-assurance">';
	echo '<div class="hk-assurance-actions">';
	hemkind_compare_button( $product );
	echo '<a class="hk-text-link" href="' . esc_url( hemkind_url( 'booking' ) ) . '">' . hemkind_icon( 'video' ) . esc_html__( 'Not sure about fit? Book a free call', 'hemkind' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div><ul>';
	/* translators: %d: days */
	echo '<li>' . hemkind_icon( 'return' ) . esc_html( sprintf( __( '%d-day try-at-home returns, free', 'hemkind' ), $days ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<li>' . hemkind_icon( 'truck' ) . esc_html__( 'Ships in 1–2 business days', 'hemkind' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<li>' . hemkind_icon( 'ruler' ) . esc_html__( 'Seated and standing measurements in the size guide', 'hemkind' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</ul></div>';
}
add_action( 'woocommerce_single_product_summary', 'hemkind_single_assurance', 35 );

/* ------------------------------------------------------------------------
 * Cart & checkout
 * --------------------------------------------------------------------- */

/**
 * Free-shipping progress bar (classic cart/checkout and mini-cart).
 */
function hemkind_free_shipping_bar() {
	if ( ! WC()->cart ) {
		return;
	}
	$threshold = (float) hemkind_option( 'hemkind_free_shipping' );
	if ( $threshold <= 0 ) {
		return;
	}
	$subtotal  = (float) WC()->cart->get_displayed_subtotal();
	$member    = function_exists( 'hemkind_core_is_circle_member' ) && hemkind_core_is_circle_member();
	$remaining = $member ? 0 : max( 0, $threshold - $subtotal );
	$percent   = $member ? 100 : min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="hk-ship-progress">';
	if ( $member ) {
		echo '<p>' . hemkind_icon( 'check' ) . esc_html__( 'Hemkind Circle member: your order ships free.', 'hemkind' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( $remaining > 0 ) {
		/* translators: %s: amount */
		echo '<p>' . hemkind_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You are %s away from free delivery.', 'hemkind' ), '<strong>' . wc_price( $remaining ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p>' . hemkind_icon( 'check' ) . esc_html__( 'Your order ships free.', 'hemkind' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<div class="hk-ship-track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . esc_attr( $percent ) . '" aria-label="' . esc_attr__( 'Progress to free delivery', 'hemkind' ) . '"><span style="width:' . esc_attr( $percent ) . '%"></span></div></div>';
}
add_action( 'woocommerce_before_cart', 'hemkind_free_shipping_bar', 5 );
add_action( 'woocommerce_before_checkout_form', 'hemkind_free_shipping_bar', 4 );
add_action( 'woocommerce_before_mini_cart_contents', 'hemkind_free_shipping_bar' );

/**
 * Trust row under the checkout payment box.
 */
function hemkind_checkout_trust() {
	echo '<ul class="hk-checkout-trust"><li>' . hemkind_icon( 'shield' ) . esc_html__( 'Secure, encrypted payment', 'hemkind' ) . '</li><li>' . hemkind_icon( 'return' ) . esc_html__( 'Free returns', 'hemkind' ) . '</li><li>' . hemkind_icon( 'chat' ) . esc_html( hemkind_option( 'hemkind_support_phone' ) ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_after_payment', 'hemkind_checkout_trust' );

/**
 * Keep the header cart count in sync after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function hemkind_cart_fragments( $fragments ) {
	$fragments['span.cart-count'] = '<span class="cart-count" aria-hidden="true">' . esc_html( hemkind_cart_count() ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'hemkind_cart_fragments' );

/* ------------------------------------------------------------------------
 * Adaptive filtering (?hk_need[]=…&hk_feature[]=…&hk_size[]=…)
 * --------------------------------------------------------------------- */

/**
 * Filter keys mapped to taxonomies and match operators.
 *
 * @return array
 */
function hemkind_filter_map() {
	return array(
		'hk_need'    => array( 'hk_need', 'IN' ),
		'hk_feature' => array( 'hk_feature', 'AND' ),
		'hk_size'    => array( 'pa_size', 'IN' ),
	);
}

/**
 * Selected slugs for a filter key.
 *
 * @param string $key Query key.
 * @return array
 */
function hemkind_selected( $key ) {
	if ( empty( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return array();
	}
	$raw = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification,WordPress.Security.ValidatedSanitizedInput
	$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Add adaptive filters to the main product query.
 *
 * @param array $tax_query Tax query.
 * @return array
 */
function hemkind_filter_tax_query( $tax_query ) {
	foreach ( hemkind_filter_map() as $key => $config ) {
		$slugs = hemkind_selected( $key );
		if ( $slugs && taxonomy_exists( $config[0] ) ) {
			$tax_query[] = array(
				'taxonomy' => $config[0],
				'field'    => 'slug',
				'terms'    => $slugs,
				'operator' => $config[1],
			);
		}
	}
	return $tax_query;
}
add_filter( 'woocommerce_product_query_tax_query', 'hemkind_filter_tax_query' );

/**
 * Drop empty price/sort params (an empty max_price would otherwise be read as 0 by WooCommerce).
 */
function hemkind_clean_filter_url() {
	$empty = array();
	foreach ( array( 'min_price', 'max_price', 'orderby' ) as $key ) {
		if ( isset( $_GET[ $key ] ) && '' === $_GET[ $key ] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$empty[] = $key;
		}
	}
	if ( $empty ) {
		wp_safe_redirect( remove_query_arg( $empty ) );
		exit;
	}
}
add_action( 'template_redirect', 'hemkind_clean_filter_url', 1 );

/**
 * Whether a price filter is set.
 *
 * @return bool
 */
function hemkind_has_price_filter() {
	return ! empty( $_GET['min_price'] ) || ! empty( $_GET['max_price'] ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Base URL for the current catalogue view (filters submit here).
 *
 * @return string
 */
function hemkind_archive_url() {
	if ( is_product_taxonomy() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? hemkind_shop_url() : $link;
	}
	return hemkind_shop_url();
}

/**
 * Whether any adaptive or price filter is active.
 *
 * @return bool
 */
function hemkind_has_filters() {
	foreach ( array_keys( hemkind_filter_map() ) as $key ) {
		if ( hemkind_selected( $key ) ) {
			return true;
		}
	}
	return hemkind_has_price_filter();
}

/**
 * Removable chips for active filters.
 */
function hemkind_active_filters() {
	if ( ! hemkind_has_filters() ) {
		return;
	}
	echo '<div class="hk-active-filters" aria-label="' . esc_attr__( 'Active filters', 'hemkind' ) . '">';
	foreach ( hemkind_filter_map() as $key => $config ) {
		$selected = hemkind_selected( $key );
		foreach ( $selected as $slug ) {
			$term  = taxonomy_exists( $config[0] ) ? get_term_by( 'slug', $slug, $config[0] ) : false;
			$label = $term ? $term->name : $slug;
			$rest  = array_values( array_diff( $selected, array( $slug ) ) );
			$url   = remove_query_arg( array( $key, 'paged' ) );
			if ( $rest ) {
				$url = add_query_arg( $key, $rest, $url );
			}
			/* translators: %s: filter name */
			printf( '<a class="hk-active-chip" href="%s" aria-label="%s">%s %s</a>', esc_url( $url ), esc_attr( sprintf( __( 'Remove filter: %s', 'hemkind' ), $label ) ), esc_html( $label ), hemkind_icon( 'close' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
	if ( hemkind_has_price_filter() ) {
		printf( '<a class="hk-active-chip" href="%s">%s %s</a>', esc_url( remove_query_arg( array( 'min_price', 'max_price', 'paged' ) ) ), esc_html__( 'Price range', 'hemkind' ), hemkind_icon( 'close' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	printf( '<a class="hk-clear-filters" href="%s">%s</a>', esc_url( hemkind_archive_url() ), esc_html__( 'Clear all', 'hemkind' ) );
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'hemkind_active_filters', 40 );

/**
 * Friendlier empty state.
 */
function hemkind_no_products() {
	echo '<div class="hk-empty"><h2>' . esc_html__( 'Nothing matches all of those filters yet.', 'hemkind' ) . '</h2><p>' . esc_html__( 'Try removing a filter, or tell us what you need — our fit team can often suggest an alternative or a simple alteration.', 'hemkind' ) . '</p><p><a class="button button--dark" href="' . esc_url( hemkind_archive_url() ) . '">' . esc_html__( 'Clear filters', 'hemkind' ) . '</a> <a class="button" href="' . esc_url( hemkind_url( 'booking' ) ) . '">' . esc_html__( 'Ask the fit team', 'hemkind' ) . '</a></p></div>';
}
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found' );
add_action( 'woocommerce_no_products_found', 'hemkind_no_products' );
