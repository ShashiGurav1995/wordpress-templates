<?php
/**
 * WooCommerce integration for Seedlark.
 *
 * @package Seedlark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep WooCommerce's form/notice styles, drop its float layout (Seedlark uses CSS grid).
 *
 * @param array $styles Styles.
 * @return array
 */
function seedlark_wc_styles( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'seedlark_wc_styles' );

add_filter( 'loop_shop_per_page', static function () { return 12; } );
add_filter( 'loop_shop_columns', static function () { return 3; } );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Live cart count in the header.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function seedlark_cart_fragments( $fragments ) {
	$fragments['span.cart-count'] = '<span class="cart-count">' . seedlark_cart_count() . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'seedlark_cart_fragments' );

/**
 * Breadcrumb markup.
 *
 * @return array
 */
function seedlark_breadcrumb_defaults() {
	return array(
		'delimiter'   => ' <span aria-hidden="true">/</span> ',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'seedlark' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'seedlark' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'seedlark_breadcrumb_defaults' );

/**
 * Illustrated placeholder instead of the grey WooCommerce one.
 *
 * @return string
 */
function seedlark_placeholder_src() {
	return get_template_directory_uri() . '/assets/img/placeholder.svg';
}
add_filter( 'woocommerce_placeholder_img_src', 'seedlark_placeholder_src' );

/**
 * Product pages without photos get category-specific illustrations.
 *
 * @param string $html         Gallery HTML.
 * @param int    $thumbnail_id Attachment id.
 * @return string
 */
function seedlark_single_illustration( $html, $thumbnail_id ) {
	global $product;
	if ( empty( $thumbnail_id ) && $product instanceof WC_Product ) {
		return '<div class="woocommerce-product-gallery__image--placeholder sl-illustrated-gallery">' . seedlark_illustration( seedlark_product_kind( $product ) ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'seedlark_single_illustration', 10, 2 );

/**
 * Compare toggle button.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function seedlark_compare_button( $product ) {
	return sprintf(
		'<button type="button" class="sl-compare-toggle" data-compare-id="%1$d" data-compare-name="%2$s" aria-pressed="false">+ %3$s</button>',
		$product->get_id(),
		esc_attr( $product->get_name() ),
		esc_html__( 'Compare', 'seedlark' )
	);
}

/**
 * Certification pills (taxonomy registered by Seedlark Core).
 *
 * @param int $product_id Product id.
 * @param int $limit      Max pills.
 * @return string
 */
function seedlark_cert_pills( $product_id, $limit = 0 ) {
	if ( ! taxonomy_exists( 'sl_cert' ) ) {
		return '';
	}
	$terms = get_the_terms( $product_id, 'sl_cert' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	if ( $limit ) {
		$terms = array_slice( $terms, 0, $limit );
	}
	$out = '';
	foreach ( $terms as $term ) {
		$out .= '<a class="sl-pill" href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return $out;
}

/**
 * Single product: certification pills under the title.
 */
function seedlark_single_certs() {
	global $product;
	$pills = seedlark_cert_pills( $product->get_id() );
	if ( $pills ) {
		echo '<div class="sl-product-certs">' . $pills . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'woocommerce_single_product_summary', 'seedlark_single_certs', 6 );

/**
 * Single product: compare + consult actions and the trust list.
 */
function seedlark_single_trust() {
	global $product;
	$threshold = get_theme_mod( 'seedlark_free_ship', '49' );
	echo '<div class="sl-product-actions">' . seedlark_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<a class="sl-btn sl-btn--ghost sl-btn--small" href="' . esc_url( seedlark_page_url_by_template( 'page-templates/template-booking.php' ) ) . '">' . esc_html__( 'Ask a grower (free consult)', 'seedlark' ) . '</a></div>';
	echo '<ul class="sl-product-trust">';
	/* translators: %s: free shipping threshold */
	echo '<li>' . seedlark_icon( 'truck' ) . '<span><strong>' . esc_html( sprintf( __( 'Free shipping over $%s', 'seedlark' ), $threshold ) ) . '</strong><br>' . esc_html__( 'Ships in 1–2 business days in plastic-light, compostable packaging.', 'seedlark' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<li>' . seedlark_icon( 'repeat' ) . '<span><strong>' . esc_html__( 'Autoship & save 10%', 'seedlark' ) . '</strong><br>' . esc_html__( 'Pause, skip or cancel any time from your account.', 'seedlark' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<li>' . seedlark_icon( 'shield' ) . '<span><strong>' . esc_html__( '60-day Grow Guarantee', 'seedlark' ) . '</strong><br>' . esc_html__( 'Seeds didn’t sprout? We’ll replace or refund them.', 'seedlark' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'seedlark_single_trust', 35 );

/**
 * Related products: 4 across.
 *
 * @param array $args Args.
 * @return array
 */
function seedlark_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'seedlark_related_args' );

/**
 * Sale flash text.
 *
 * @return string
 */
function seedlark_sale_flash() {
	return '<span class="onsale">' . esc_html__( 'Sale', 'seedlark' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'seedlark_sale_flash' );

/**
 * Small reassurance line above payment methods (classic checkout).
 */
function seedlark_checkout_reassurance() {
	echo '<p class="sl-notice">' . esc_html__( 'Secure checkout · Every product is certified organic or OMRI-listed · 60-day Grow Guarantee', 'seedlark' ) . '</p>';
}
add_action( 'woocommerce_review_order_before_payment', 'seedlark_checkout_reassurance' );

/**
 * Active catalogue filters read from the query string.
 *
 * @return array
 */
function seedlark_current_filters() {
	// phpcs:disable WordPress.Security.NonceVerification
	$clean_list = static function ( $key ) {
		if ( empty( $_GET[ $key ] ) ) {
			return array();
		}
		$raw = wp_unslash( $_GET[ $key ] );
		$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
		return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
	};
	$filters = array(
		'sl_cert'       => $clean_list( 'sl_cert' ),
		'sl_garden'     => $clean_list( 'sl_garden' ),
		'min_price'     => isset( $_GET['min_price'] ) && '' !== $_GET['min_price'] ? absint( $_GET['min_price'] ) : '',
		'max_price'     => isset( $_GET['max_price'] ) && '' !== $_GET['max_price'] ? absint( $_GET['max_price'] ) : '',
		'rating_filter' => isset( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : '',
		'instock'       => ! empty( $_GET['instock'] ) ? '1' : '',
	);
	// phpcs:enable
	return $filters;
}

/**
 * Base URL for the current catalogue view (shop or taxonomy archive).
 *
 * @return string
 */
function seedlark_catalogue_base_url() {
	if ( is_product_taxonomy() ) {
		$link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return wc_get_page_permalink( 'shop' );
}

/**
 * Removable chips for active filters.
 */
function seedlark_active_filter_chips() {
	$filters = seedlark_current_filters();
	$chips   = array();
	foreach ( array( 'sl_cert', 'sl_garden' ) as $tax ) {
		foreach ( $filters[ $tax ] as $slug ) {
			$term   = taxonomy_exists( $tax ) ? get_term_by( 'slug', $slug, $tax ) : false;
			$remain = array_values( array_diff( $filters[ $tax ], array( $slug ) ) );
			$url    = remove_query_arg( array( $tax, 'paged' ) );
			if ( $remain ) {
				$url = add_query_arg( $tax, $remain, $url );
			}
			$chips[] = array( $term ? $term->name : $slug, $url );
		}
	}
	if ( '' !== $filters['min_price'] || '' !== $filters['max_price'] ) {
		/* translators: 1: min price, 2: max price */
		$chips[] = array( sprintf( __( 'Price: $%1$s – $%2$s', 'seedlark' ), '' !== $filters['min_price'] ? $filters['min_price'] : '0', '' !== $filters['max_price'] ? $filters['max_price'] : '∞' ), remove_query_arg( array( 'min_price', 'max_price', 'paged' ) ) );
	}
	if ( $filters['rating_filter'] ) {
		/* translators: %s: minimum star rating */
		$chips[] = array( sprintf( __( '%s★ & up', 'seedlark' ), (int) $filters['rating_filter'] ), remove_query_arg( array( 'rating_filter', 'paged' ) ) );
	}
	if ( $filters['instock'] ) {
		$chips[] = array( __( 'In stock', 'seedlark' ), remove_query_arg( array( 'instock', 'paged' ) ) );
	}
	if ( ! $chips ) {
		return;
	}
	echo '<div class="sl-chips" aria-label="' . esc_attr__( 'Active filters', 'seedlark' ) . '">';
	foreach ( $chips as $chip ) {
		echo '<a class="sl-chip" href="' . esc_url( $chip[1] ) . '">' . esc_html( $chip[0] ) . '<span class="screen-reader-text"> ' . esc_html__( '(remove filter)', 'seedlark' ) . '</span></a>';
	}
	echo '<a class="sl-link-arrow" href="' . esc_url( seedlark_catalogue_base_url() ) . '">' . esc_html__( 'Clear all', 'seedlark' ) . '</a>';
	echo '</div>';
}
