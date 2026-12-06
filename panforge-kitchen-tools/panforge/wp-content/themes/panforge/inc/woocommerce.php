<?php
/**
 * WooCommerce integration for Panforge.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep WooCommerce's form/notice styles, drop its float layout (Panforge uses CSS grid).
 *
 * @param array $styles Styles.
 * @return array
 */
function panforge_wc_styles( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'panforge_wc_styles' );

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
function panforge_cart_fragments( $fragments ) {
	$fragments['span.pf-cart-count'] = '<span class="pf-cart-count">' . panforge_cart_count() . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'panforge_cart_fragments' );

/**
 * Breadcrumb markup.
 *
 * @return array
 */
function panforge_breadcrumb_defaults() {
	return array(
		'delimiter'   => ' <span aria-hidden="true">›</span> ',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'panforge' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'panforge' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'panforge_breadcrumb_defaults' );

/**
 * Illustrated placeholder instead of the grey WooCommerce one.
 *
 * @return string
 */
function panforge_placeholder_src() {
	return get_template_directory_uri() . '/assets/img/placeholder.svg';
}
add_filter( 'woocommerce_placeholder_img_src', 'panforge_placeholder_src' );

/**
 * Product pages without photos get department illustrations.
 *
 * @param string $html         Gallery HTML.
 * @param int    $thumbnail_id Attachment id.
 * @return string
 */
function panforge_single_illustration( $html, $thumbnail_id ) {
	global $product;
	if ( empty( $thumbnail_id ) && $product instanceof WC_Product ) {
		return '<div class="woocommerce-product-gallery__image--placeholder pf-illustrated-gallery">' . panforge_illustration( panforge_product_kind( $product ) ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'panforge_single_illustration', 10, 2 );

/**
 * Card/product media: photo or illustration.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function panforge_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) );
	}
	return panforge_illustration( panforge_product_kind( $product ) );
}

/**
 * Compare toggle button.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function panforge_compare_button( $product ) {
	return sprintf(
		'<button type="button" class="pf-compare-toggle" data-compare-id="%1$d" data-compare-name="%2$s" aria-pressed="false">%3$s<span>%4$s</span></button>',
		$product->get_id(),
		esc_attr( $product->get_name() ),
		panforge_icon( 'compare' ),
		esc_html__( 'Compare', 'panforge' )
	);
}

/**
 * Material pills (taxonomy registered by Panforge Core).
 *
 * @param int $product_id Product id.
 * @param int $limit      Max pills.
 * @return string
 */
function panforge_diet_pills( $product_id, $limit = 0 ) {
	if ( ! taxonomy_exists( 'pf_material' ) ) {
		return '';
	}
	$terms = get_the_terms( $product_id, 'pf_material' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	if ( $limit ) {
		$terms = array_slice( $terms, 0, $limit );
	}
	$out = '';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		$out .= '<a class="pf-pill pf-pill--' . esc_attr( $term->slug ) . '" href="' . esc_url( is_wp_error( $link ) ? '#' : $link ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return $out;
}

/**
 * Maker link(s) for a product.
 *
 * @param int $product_id Product id.
 * @return string
 */
function panforge_maker_links( $product_id ) {
	if ( ! taxonomy_exists( 'pf_maker' ) ) {
		return '';
	}
	$terms = get_the_terms( $product_id, 'pf_maker' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$out = array();
	foreach ( $terms as $term ) {
		$link  = get_term_link( $term );
		$out[] = '<a href="' . esc_url( is_wp_error( $link ) ? '#' : $link ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return implode( ' &amp; ', $out );
}

/**
 * Weight HTML (from Panforge Core).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function panforge_weight( $product ) {
	return function_exists( 'panforge_core_weight' ) ? panforge_core_weight( $product ) : '';
}

/**
 * Single product: maker, made-in and material pills under the title.
 */
function panforge_single_meta_top() {
	global $product;
	$pills  = panforge_diet_pills( $product->get_id() );
	$maker  = panforge_maker_links( $product->get_id() );
	$origin = $product->get_meta( '_pf_origin' );
	if ( ! $pills && ! $origin && ! $maker ) {
		return;
	}
	echo '<div class="pf-product-top">';
	if ( $maker || $origin ) {
		echo '<p class="pf-origin">' . panforge_icon( 'pin' ) . ( $maker ? '<span>' . esc_html__( 'Made by', 'panforge' ) . ' ' . $maker . '</span>' : '' ) . ( $origin ? '<span class="pf-origin__place">' . esc_html( $origin ) . '</span>' : '' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $pills ) {
		echo '<div class="pf-pills">' . $pills . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'panforge_single_meta_top', 6 );

/**
 * Single product: spec sheet after the price.
 */
function panforge_single_specs() {
	global $product;
	$weight = wp_strip_all_tags( html_entity_decode( panforge_weight( $product ) ) );
	$chips  = array_filter(
		array(
			array( __( 'Key spec', 'panforge' ), $product->get_meta( '_pf_keyspec' ) ),
			array( __( 'Size', 'panforge' ), $product->get_meta( '_pf_size' ) ),
			array( __( 'Weight', 'panforge' ), $weight ),
			array( __( 'Heat & oven', 'panforge' ), $product->get_meta( '_pf_heatsrc' ) ),
			array( __( 'Warranty', 'panforge' ), $product->get_meta( '_pf_warranty' ) ),
		),
		static function ( $c ) {
			return '' !== (string) $c[1];
		}
	);
	$flags = array();
	if ( 'yes' === $product->get_meta( '_pf_induction' ) ) {
		$flags[] = '<span class="pf-flag pf-flag--induction">' . panforge_icon( 'induction' ) . esc_html__( 'Induction-ready', 'panforge' ) . '</span>';
	}
	if ( 'yes' === $product->get_meta( '_pf_sharpen' ) ) {
		$flags[] = '<span class="pf-flag pf-flag--sharpen">' . panforge_icon( 'spark' ) . esc_html__( 'Free sharpening for life', 'panforge' ) . '</span>';
	}
	if ( 'yes' === $product->get_meta( '_pf_engrave' ) ) {
		$flags[] = '<span class="pf-flag">' . panforge_icon( 'gift' ) . esc_html__( 'Engraving available', 'panforge' ) . '</span>';
	}
	if ( $flags ) {
		echo '<p class="pf-flags">' . implode( '', $flags ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $chips ) {
		echo '<dl class="pf-spec-chips">';
		foreach ( $chips as $c ) {
			echo '<div><dt>' . esc_html( $c[0] ) . '</dt><dd>' . esc_html( $c[1] ) . '</dd></div>';
		}
		echo '</dl>';
	}
}
add_action( 'woocommerce_single_product_summary', 'panforge_single_specs', 15 );

/**
 * Single product: build-a-kit tiers above the add-to-cart form.
 */
function panforge_single_bulk_tiers() {
	global $product;
	if ( ! function_exists( 'panforge_core_bulk_tiers' ) || ! panforge_core_bulk_eligible( $product ) ) {
		return;
	}
	echo '<div class="pf-bulk"><p class="pf-bulk__title">' . panforge_icon( 'spark' ) . esc_html__( 'Build a kit — savings applied automatically', 'panforge' ) . '</p><ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	foreach ( array_reverse( panforge_core_bulk_tiers(), true ) as $min => $pct ) {
		/* translators: 1: number of different tools */
		echo '<li><span>' . esc_html( sprintf( __( '%d different tools', 'panforge' ), $min ) ) . '</span><strong>' . esc_html( '−' . number_format_i18n( $pct ) . '%' ) . '</strong></li>';
	}
	echo '</ul></div>';
}
add_action( 'woocommerce_single_product_summary', 'panforge_single_bulk_tiers', 25 );

/**
 * Single product: compare + consult actions and the trust list.
 */
function panforge_single_trust() {
	global $product;
	$threshold = panforge_mod( 'panforge_free_ship' );
	echo '<div class="pf-product-actions">' . panforge_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<a class="pf-btn pf-btn--ghost pf-btn--small" href="' . esc_url( add_query_arg( 'service', 'kit-consult', panforge_page_url_by_template( 'page-templates/template-booking.php' ) ) ) . '">' . panforge_icon( 'chef' ) . esc_html__( 'Not sure? Free kit consult', 'panforge' ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<ul class="pf-product-trust">';
	if ( 'yes' === $product->get_meta( '_pf_blade' ) ) {
		echo '<li class="is-edge">' . panforge_icon( 'blade' ) . '<span><strong>' . esc_html__( 'Ships blade-safe', 'panforge' ) . '</strong><br>' . esc_html__( 'Fitted blade guard, plain outer box, adult (18+) signature on delivery.', 'panforge' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	/* translators: %s: free shipping threshold */
	echo '<li>' . panforge_icon( 'truck' ) . '<span><strong>' . esc_html( sprintf( __( 'Free shipping over $%s', 'panforge' ), $threshold ) ) . '</strong><br>' . esc_html__( 'Edge-checked, packed and shipped in 1–2 business days.', 'panforge' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( 'yes' === $product->get_meta( '_pf_sharpen' ) ) {
		echo '<li>' . panforge_icon( 'repeat' ) . '<span><strong>' . esc_html__( 'Free sharpening for life', 'panforge' ) . '</strong><br>' . esc_html__( 'Post it in with our prepaid sleeve or drop it at the workshop.', 'panforge' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '<li>' . panforge_icon( 'shield' ) . '<span><strong>' . esc_html__( 'Forged-for-Life Promise', 'panforge' ) . '</strong><br>' . esc_html__( '60-day returns even after cooking with it; defects covered for life.', 'panforge' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'panforge_single_trust', 35 );

/**
 * Related products: 4 across.
 *
 * @param array $args Args.
 * @return array
 */
function panforge_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'panforge_related_args' );

/**
 * Sale flash text.
 *
 * @return string
 */
function panforge_sale_flash() {
	return '<span class="onsale">' . esc_html__( 'Sale', 'panforge' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'panforge_sale_flash' );

/**
 * Free-shipping progress (cart + classic checkout).
 */
function panforge_free_ship_progress() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$threshold = (float) panforge_mod( 'panforge_free_ship' );
	if ( $threshold <= 0 ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="pf-ship-progress" role="status">';
	if ( $subtotal >= $threshold ) {
		echo '<p>' . panforge_icon( 'truck' ) . '<strong>' . esc_html__( 'You’ve unlocked free shipping.', 'panforge' ) . '</strong></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		/* translators: %s: amount left */
		echo '<p>' . panforge_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You’re <strong>%s</strong> away from free shipping.', 'panforge' ), wc_price( $threshold - $subtotal ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '<span class="pf-ship-progress__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart', 'panforge_free_ship_progress', 5 );
add_action( 'woocommerce_before_checkout_form', 'panforge_free_ship_progress', 5 );

/**
 * Small reassurance line above payment methods (classic checkout).
 */
function panforge_checkout_reassurance() {
	echo '<p class="pf-notice">' . panforge_icon( 'shield' ) . esc_html__( 'Secure checkout · Free sharpening for life on every knife · 60-day Forged-for-Life returns', 'panforge' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_review_order_before_payment', 'panforge_checkout_reassurance' );

/**
 * Active catalogue filters read from the query string.
 *
 * @return array
 */
function panforge_current_filters() {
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
		'pf_material'       => $clean_list( 'pf_material' ),
		'pf_maker'       => $clean_list( 'pf_maker' ),
		'min_price'     => $num( 'min_price' ),
		'max_price'     => $num( 'max_price' ),
		'rating_filter' => isset( $_GET['rating_filter'] ) && ! is_array( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : '',
		'instock'       => ! empty( $_GET['instock'] ) ? '1' : '',
		'induction'     => ! empty( $_GET['induction'] ) ? '1' : '',
	);
	// phpcs:enable
	return $filters;
}

/**
 * Base URL for the current catalogue view (shop or taxonomy archive).
 *
 * @return string
 */
function panforge_catalogue_base_url() {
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
function panforge_active_filter_chips() {
	$filters = panforge_current_filters();
	$chips   = array();
	foreach ( array( 'pf_material', 'pf_maker' ) as $tax ) {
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
		$chips[] = array( sprintf( __( 'Price: $%1$s – $%2$s', 'panforge' ), '' !== $filters['min_price'] ? $filters['min_price'] : '0', '' !== $filters['max_price'] ? $filters['max_price'] : '∞' ), remove_query_arg( array( 'min_price', 'max_price', 'paged' ) ) );
	}
	if ( $filters['rating_filter'] ) {
		/* translators: %s: minimum star rating */
		$chips[] = array( sprintf( __( '%s★ & up', 'panforge' ), (int) $filters['rating_filter'] ), remove_query_arg( array( 'rating_filter', 'paged' ) ) );
	}
	if ( $filters['instock'] ) {
		$chips[] = array( __( 'In stock', 'panforge' ), remove_query_arg( array( 'instock', 'paged' ) ) );
	}
	if ( $filters['induction'] ) {
		$chips[] = array( __( 'Works on induction', 'panforge' ), remove_query_arg( array( 'induction', 'paged' ) ) );
	}
	if ( ! $chips ) {
		return;
	}
	echo '<div class="pf-chips" aria-label="' . esc_attr__( 'Active filters', 'panforge' ) . '">';
	foreach ( $chips as $chip ) {
		echo '<a class="pf-chip" href="' . esc_url( $chip[1] ) . '">' . esc_html( $chip[0] ) . ' <span aria-hidden="true">×</span><span class="screen-reader-text"> ' . esc_html__( '(remove filter)', 'panforge' ) . '</span></a>';
	}
	echo '<a class="pf-link-arrow" href="' . esc_url( panforge_catalogue_base_url() ) . '">' . esc_html__( 'Clear all', 'panforge' ) . '</a>';
	echo '</div>';
}

/**
 * Department header art + description on category archives.
 */
function panforge_archive_intro() {
	if ( ! is_product_category() ) {
		return;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return;
	}
	echo '<div class="pf-archive-art" aria-hidden="true">' . panforge_category_media( $term ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_archive_description', 'panforge_archive_intro', 5 );

/**
 * Empty-cart suggestions.
 */
function panforge_empty_cart_links() {
	echo '<div class="pf-empty-cart"><p>' . esc_html__( 'Not sure where to start? The three tools cooks buy first:', 'panforge' ) . '</p><ul class="pf-mini-list">';
	foreach ( panforge_products_by_sku( array( 'PF-KNF-GYU210', 'PF-PAN-CS28', 'PF-MSR-THERM' ) ) as $p ) {
		echo '<li><a href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a> — ' . wp_kses_post( $p->get_price_html() ) . '</li>';
	}
	echo '</ul></div>';
}
add_action( 'woocommerce_cart_is_empty', 'panforge_empty_cart_links', 20 );
