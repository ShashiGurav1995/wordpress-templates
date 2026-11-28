<?php
/**
 * WooCommerce integration for Crumbwright.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep WooCommerce's form/notice styles, drop its float layout (Crumbwright uses CSS grid).
 *
 * @param array $styles Styles.
 * @return array
 */
function crumbwright_wc_styles( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'crumbwright_wc_styles' );

add_filter(
	'loop_shop_per_page',
	static function () {
		return 12;
	}
);
add_filter(
	'loop_shop_columns',
	static function () {
		return 3;
	}
);
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Live cart count in the header.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function crumbwright_cart_fragments( $fragments ) {
	$fragments['span.cw-cart-count'] = '<span class="cw-cart-count">' . crumbwright_cart_count() . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'crumbwright_cart_fragments' );

/**
 * Breadcrumb markup.
 *
 * @return array
 */
function crumbwright_breadcrumb_defaults() {
	return array(
		'delimiter'   => ' <span aria-hidden="true">›</span> ',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'crumbwright' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'crumbwright' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'crumbwright_breadcrumb_defaults' );

/**
 * Illustrated placeholder instead of the grey WooCommerce one.
 *
 * @return string
 */
function crumbwright_placeholder_src() {
	return get_template_directory_uri() . '/assets/img/placeholder.svg';
}
add_filter( 'woocommerce_placeholder_img_src', 'crumbwright_placeholder_src' );

/**
 * Product pages without photos get department illustrations.
 *
 * @param string $html         Gallery HTML.
 * @param int    $thumbnail_id Attachment id.
 * @return string
 */
function crumbwright_single_illustration( $html, $thumbnail_id ) {
	global $product;
	if ( empty( $thumbnail_id ) && $product instanceof WC_Product ) {
		return '<div class="woocommerce-product-gallery__image--placeholder cw-illustrated-gallery">' . crumbwright_illustration( crumbwright_product_kind( $product ) ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'crumbwright_single_illustration', 10, 2 );

/**
 * Card/product media: photo or illustration.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function crumbwright_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) );
	}
	return crumbwright_illustration( crumbwright_product_kind( $product ) );
}

/**
 * Compare toggle button.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function crumbwright_compare_button( $product ) {
	return sprintf(
		'<button type="button" class="cw-compare-toggle" data-compare-id="%1$d" data-compare-name="%2$s" aria-pressed="false">%3$s<span>%4$s</span></button>',
		$product->get_id(),
		esc_attr( $product->get_name() ),
		crumbwright_icon( 'compare' ),
		esc_html__( 'Compare', 'crumbwright' )
	);
}

/**
 * Dietary pills (taxonomy registered by Crumbwright Core).
 *
 * @param int $product_id Product id.
 * @param int $limit      Max pills.
 * @return string
 */
function crumbwright_diet_pills( $product_id, $limit = 0 ) {
	if ( ! taxonomy_exists( 'cw_diet' ) ) {
		return '';
	}
	$terms = get_the_terms( $product_id, 'cw_diet' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	if ( $limit ) {
		$terms = array_slice( $terms, 0, $limit );
	}
	$out = '';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		$out .= '<a class="cw-pill cw-pill--' . esc_attr( $term->slug ) . '" href="' . esc_url( is_wp_error( $link ) ? '#' : $link ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return $out;
}

/**
 * Unit price HTML (from Crumbwright Core).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function crumbwright_unit_price( $product ) {
	return function_exists( 'crumbwright_core_unit_price' ) ? crumbwright_core_unit_price( $product ) : '';
}

/**
 * Single product: dietary pills + origin under the title.
 */
function crumbwright_single_meta_top() {
	global $product;
	$pills  = crumbwright_diet_pills( $product->get_id() );
	$origin = $product->get_meta( '_cw_origin' );
	if ( ! $pills && ! $origin ) {
		return;
	}
	echo '<div class="cw-product-top">';
	if ( $origin ) {
		echo '<p class="cw-origin">' . crumbwright_icon( 'pin' ) . esc_html( $origin ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $pills ) {
		echo '<div class="cw-pills">' . $pills . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'crumbwright_single_meta_top', 6 );

/**
 * Single product: spec chips + unit price after the price.
 */
function crumbwright_single_specs() {
	global $product;
	$unit  = crumbwright_unit_price( $product );
	$chips = array_filter(
		array(
			array( __( 'Key spec', 'crumbwright' ), $product->get_meta( '_cw_keyspec' ) ),
			array( __( 'Pack', 'crumbwright' ), $product->get_meta( '_cw_size' ) ),
			array( __( 'Shelf life', 'crumbwright' ), $product->get_meta( '_cw_shelf' ) ),
		),
		static function ( $c ) {
			return '' !== (string) $c[1];
		}
	);
	if ( $unit ) {
		echo '<p class="cw-unit-line">' . wp_kses_post( $unit ) . ' <span>' . esc_html__( '— compare fairly across pack sizes', 'crumbwright' ) . '</span></p>';
	}
	if ( $chips ) {
		echo '<dl class="cw-spec-chips">';
		foreach ( $chips as $c ) {
			echo '<div><dt>' . esc_html( $c[0] ) . '</dt><dd>' . esc_html( $c[1] ) . '</dd></div>';
		}
		echo '</dl>';
	}
}
add_action( 'woocommerce_single_product_summary', 'crumbwright_single_specs', 15 );

/**
 * Single product: bulk price tiers above the add-to-cart form.
 */
function crumbwright_single_bulk_tiers() {
	global $product;
	if ( ! function_exists( 'crumbwright_core_bulk_tiers' ) || ! crumbwright_core_bulk_eligible( $product ) || ! $product->is_type( 'simple' ) ) {
		return;
	}
	$price = (float) wc_get_price_to_display( $product );
	if ( $price <= 0 ) {
		return;
	}
	echo '<div class="cw-bulk"><p class="cw-bulk__title">' . crumbwright_icon( 'scale' ) . esc_html__( 'Baker’s bulk pricing — applied automatically', 'crumbwright' ) . '</p><ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<li><span>1+</span><strong>' . wp_kses_post( wc_price( $price ) ) . '</strong></li>';
	foreach ( array_reverse( crumbwright_core_bulk_tiers(), true ) as $min => $pct ) {
		/* translators: 1: quantity, 2: percent */
		echo '<li><span>' . esc_html( sprintf( __( '%1$d+ (−%2$s%%)', 'crumbwright' ), $min, number_format_i18n( $pct ) ) ) . '</span><strong>' . wp_kses_post( wc_price( $price * ( 1 - $pct / 100 ) ) ) . '</strong></li>';
	}
	echo '</ul></div>';
}
add_action( 'woocommerce_single_product_summary', 'crumbwright_single_bulk_tiers', 25 );

/**
 * Single product: compare + ask-a-chef actions and the trust list.
 */
function crumbwright_single_trust() {
	global $product;
	$threshold = crumbwright_mod( 'crumbwright_free_ship' );
	echo '<div class="cw-product-actions">' . crumbwright_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<a class="cw-btn cw-btn--ghost cw-btn--small" href="' . esc_url( crumbwright_page_url_by_template( 'page-templates/template-booking.php' ) ) . '">' . crumbwright_icon( 'chef' ) . esc_html__( 'Ask a pastry chef — free', 'crumbwright' ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<ul class="cw-product-trust">';
	if ( 'yes' === $product->get_meta( '_cw_heat' ) ) {
		echo '<li class="is-cool">' . crumbwright_icon( 'snow' ) . '<span><strong>' . esc_html__( 'Heat-safe shipping', 'crumbwright' ) . '</strong><br>' . esc_html__( 'Packed with a compostable cold pack May–September and shipped early in the week.', 'crumbwright' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	/* translators: %s: free shipping threshold */
	echo '<li>' . crumbwright_icon( 'truck' ) . '<span><strong>' . esc_html( sprintf( __( 'Free shipping over $%s', 'crumbwright' ), $threshold ) ) . '</strong><br>' . esc_html__( 'Weighed, sealed and shipped in 1–2 business days.', 'crumbwright' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( 'yes' === $product->get_meta( '_cw_restock' ) ) {
		echo '<li>' . crumbwright_icon( 'repeat' ) . '<span><strong>' . esc_html__( 'Pantry Restock & save 10%', 'crumbwright' ) . '</strong><br>' . esc_html__( 'Choose how often — skip or cancel any time.', 'crumbwright' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '<li>' . crumbwright_icon( 'shield' ) . '<span><strong>' . esc_html__( '30-day Bake-Happy Promise', 'crumbwright' ) . '</strong><br>' . esc_html__( 'Bloomed, damaged or just didn’t perform? We’ll replace or refund it.', 'crumbwright' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'crumbwright_single_trust', 35 );

/**
 * Related products: 4 across.
 *
 * @param array $args Args.
 * @return array
 */
function crumbwright_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'crumbwright_related_args' );

/**
 * Sale flash text.
 *
 * @return string
 */
function crumbwright_sale_flash() {
	return '<span class="onsale">' . esc_html__( 'Sale', 'crumbwright' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'crumbwright_sale_flash' );

/**
 * Free-shipping progress (cart + classic checkout).
 */
function crumbwright_free_ship_progress() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$threshold = (float) crumbwright_mod( 'crumbwright_free_ship' );
	if ( $threshold <= 0 ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="cw-ship-progress" role="status">';
	if ( $subtotal >= $threshold ) {
		echo '<p>' . crumbwright_icon( 'truck' ) . '<strong>' . esc_html__( 'You’ve unlocked free shipping.', 'crumbwright' ) . '</strong></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		/* translators: %s: amount left */
		echo '<p>' . crumbwright_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You’re <strong>%s</strong> away from free shipping.', 'crumbwright' ), wc_price( $threshold - $subtotal ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '<span class="cw-ship-progress__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart', 'crumbwright_free_ship_progress', 5 );
add_action( 'woocommerce_before_checkout_form', 'crumbwright_free_ship_progress', 5 );

/**
 * Small reassurance line above payment methods (classic checkout).
 */
function crumbwright_checkout_reassurance() {
	echo '<p class="cw-notice">' . crumbwright_icon( 'shield' ) . esc_html__( 'Secure checkout · Price per 100 g shown on every ingredient · 30-day Bake-Happy Promise', 'crumbwright' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_review_order_before_payment', 'crumbwright_checkout_reassurance' );

/**
 * Active catalogue filters read from the query string.
 *
 * @return array
 */
function crumbwright_current_filters() {
	// phpcs:disable WordPress.Security.NonceVerification
	$clean_list = static function ( $key ) {
		if ( empty( $_GET[ $key ] ) ) {
			return array();
		}
		$raw = wp_unslash( $_GET[ $key ] );
		$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
		return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
	};
	$num = static function ( $key ) {
		return isset( $_GET[ $key ] ) && ! is_array( $_GET[ $key ] ) && '' !== $_GET[ $key ] ? absint( $_GET[ $key ] ) : '';
	};
	$filters = array(
		'cw_diet'       => $clean_list( 'cw_diet' ),
		'cw_bake'       => $clean_list( 'cw_bake' ),
		'min_price'     => $num( 'min_price' ),
		'max_price'     => $num( 'max_price' ),
		'rating_filter' => isset( $_GET['rating_filter'] ) && ! is_array( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : '',
		'instock'       => ! empty( $_GET['instock'] ) ? '1' : '',
		'heatsafe'      => ! empty( $_GET['heatsafe'] ) ? '1' : '',
	);
	// phpcs:enable
	return $filters;
}

/**
 * Base URL for the current catalogue view (shop or taxonomy archive).
 *
 * @return string
 */
function crumbwright_catalogue_base_url() {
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
function crumbwright_active_filter_chips() {
	$filters = crumbwright_current_filters();
	$chips   = array();
	foreach ( array( 'cw_diet', 'cw_bake' ) as $tax ) {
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
		$chips[] = array( sprintf( __( 'Price: $%1$s – $%2$s', 'crumbwright' ), '' !== $filters['min_price'] ? $filters['min_price'] : '0', '' !== $filters['max_price'] ? $filters['max_price'] : '∞' ), remove_query_arg( array( 'min_price', 'max_price', 'paged' ) ) );
	}
	if ( $filters['rating_filter'] ) {
		/* translators: %s: minimum star rating */
		$chips[] = array( sprintf( __( '%s★ & up', 'crumbwright' ), (int) $filters['rating_filter'] ), remove_query_arg( array( 'rating_filter', 'paged' ) ) );
	}
	if ( $filters['instock'] ) {
		$chips[] = array( __( 'In stock', 'crumbwright' ), remove_query_arg( array( 'instock', 'paged' ) ) );
	}
	if ( $filters['heatsafe'] ) {
		$chips[] = array( __( 'Ships any weather', 'crumbwright' ), remove_query_arg( array( 'heatsafe', 'paged' ) ) );
	}
	if ( ! $chips ) {
		return;
	}
	echo '<div class="cw-chips" aria-label="' . esc_attr__( 'Active filters', 'crumbwright' ) . '">';
	foreach ( $chips as $chip ) {
		echo '<a class="cw-chip" href="' . esc_url( $chip[1] ) . '">' . esc_html( $chip[0] ) . ' <span aria-hidden="true">×</span><span class="screen-reader-text"> ' . esc_html__( '(remove filter)', 'crumbwright' ) . '</span></a>';
	}
	echo '<a class="cw-link-arrow" href="' . esc_url( crumbwright_catalogue_base_url() ) . '">' . esc_html__( 'Clear all', 'crumbwright' ) . '</a>';
	echo '</div>';
}

/**
 * Department header art + description on category archives.
 */
function crumbwright_archive_intro() {
	if ( ! is_product_category() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return;
	}
	echo '<div class="cw-archive-art" aria-hidden="true">' . crumbwright_category_media( $term ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_archive_description', 'crumbwright_archive_intro', 5 );

/**
 * Empty-cart suggestions.
 */
function crumbwright_empty_cart_links() {
	echo '<div class="cw-empty-cart"><p>' . esc_html__( 'Not sure where to start? Our three most-loved ingredients:', 'crumbwright' ) . '</p><ul class="cw-mini-list">';
	foreach ( crumbwright_products_by_sku( array( 'CW-CHO-70', 'CW-VAN-BEAN5', 'CW-FLR-BREAD' ) ) as $p ) {
		echo '<li><a href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a> — ' . wp_kses_post( $p->get_price_html() ) . '</li>';
	}
	echo '</ul></div>';
}
add_action( 'woocommerce_cart_is_empty', 'crumbwright_empty_cart_links', 20 );
