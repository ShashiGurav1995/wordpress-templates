<?php
/**
 * WooCommerce integration for Weftmark.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keep WooCommerce's form/notice styles, drop its float layout (Weftmark uses CSS grid).
 *
 * @param array $styles Styles.
 * @return array
 */
function weftmark_wc_styles( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'weftmark_wc_styles' );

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
 * Live bag count in the header.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function weftmark_cart_fragments( $fragments ) {
	$fragments['span.wm-cart-count'] = '<span class="wm-cart-count">' . weftmark_cart_count() . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'weftmark_cart_fragments' );

/**
 * Breadcrumb markup.
 *
 * @return array
 */
function weftmark_breadcrumb_defaults() {
	return array(
		'delimiter'   => ' <span aria-hidden="true">/</span> ',
		'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'weftmark' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'weftmark' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'weftmark_breadcrumb_defaults' );

/**
 * Illustrated placeholder instead of the grey WooCommerce one.
 *
 * @return string
 */
function weftmark_placeholder_src() {
	return get_template_directory_uri() . '/assets/img/placeholder.svg';
}
add_filter( 'woocommerce_placeholder_img_src', 'weftmark_placeholder_src' );

/**
 * Product pages without photos get a garment illustration.
 *
 * @param string $html         Gallery HTML.
 * @param int    $thumbnail_id Attachment id.
 * @return string
 */
function weftmark_single_illustration( $html, $thumbnail_id ) {
	global $product;
	if ( empty( $thumbnail_id ) && $product instanceof WC_Product ) {
		return '<div class="woocommerce-product-gallery__image--placeholder wm-illustrated-gallery">' . weftmark_product_illustration( $product, true ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'weftmark_single_illustration', 10, 2 );

/**
 * Card/product media: photo or illustration.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function weftmark_product_media( $product ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) );
	}
	return weftmark_product_illustration( $product );
}

/**
 * Compare toggle button.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function weftmark_compare_button( $product ) {
	return sprintf(
		'<button type="button" class="wm-compare-toggle" data-compare-id="%1$d" data-compare-name="%2$s" aria-pressed="false">%3$s<span>%4$s</span></button>',
		$product->get_id(),
		esc_attr( $product->get_name() ),
		weftmark_icon( 'compare' ),
		esc_html__( 'Compare', 'weftmark' )
	);
}

/**
 * "Try at home" toggle (adds the piece to the Home Try-On box kept in the browser).
 *
 * @param WC_Product $product Product.
 * @param string     $extra   Extra classes.
 * @return string
 */
function weftmark_tryon_button( $product, $extra = '' ) {
	if ( ! function_exists( 'weftmark_core_is_tryon' ) || ! weftmark_core_is_tryon( $product ) || ! $product->is_in_stock() ) {
		return '';
	}
	return sprintf(
		'<button type="button" class="wm-tryon-toggle %5$s" data-tryon-id="%1$d" data-tryon-name="%2$s" aria-pressed="false">%3$s<span>%4$s</span></button>',
		$product->get_id(),
		esc_attr( $product->get_name() ),
		weftmark_icon( 'home' ),
		esc_html__( 'Try at home', 'weftmark' ),
		esc_attr( $extra )
	);
}

/**
 * Term links for a product.
 *
 * @param int    $product_id Product id.
 * @param string $taxonomy   Taxonomy.
 * @param string $class      Link class ('' = plain links joined with &).
 * @param int    $limit      Max terms.
 * @return string
 */
function weftmark_term_links( $product_id, $taxonomy, $class = '', $limit = 0 ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return '';
	}
	$terms = get_the_terms( $product_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	if ( $limit ) {
		$terms = array_slice( $terms, 0, $limit );
	}
	$out = array();
	foreach ( $terms as $term ) {
		$link  = get_term_link( $term );
		$out[] = '<a' . ( $class ? ' class="' . esc_attr( $class . ' ' . $class . '--' . $term->slug ) . '"' : '' ) . ' href="' . esc_url( is_wp_error( $link ) ? '#' : $link ) . '">' . esc_html( $term->name ) . '</a>';
	}
	return $class ? implode( '', $out ) : implode( ' &amp; ', $out );
}

/**
 * Single product: region, maker and craft pills under the title.
 */
function weftmark_single_meta_top() {
	global $product;
	$region = weftmark_term_links( $product->get_id(), 'wm_region' );
	$maker  = weftmark_term_links( $product->get_id(), 'wm_maker' );
	$crafts = weftmark_term_links( $product->get_id(), 'wm_craft', 'wm-pill' );
	$origin = $product->get_meta( '_wm_origin' );
	$badge  = $product->get_meta( '_wm_badge' );
	if ( ! $region && ! $maker && ! $crafts && ! $origin ) {
		return;
	}
	echo '<div class="wm-product-top">';
	if ( $badge ) {
		echo '<span class="wm-flag">' . esc_html( $badge ) . '</span>';
	}
	if ( $origin || $region ) {
		echo '<p class="wm-origin">' . weftmark_icon( 'pin' ) . '<span>' . esc_html( $origin ) . ( $region ? ' · ' . $region : '' ) . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $maker ) {
		echo '<p class="wm-maker-line">' . esc_html__( 'Made by', 'weftmark' ) . ' ' . $maker . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $crafts ) {
		echo '<div class="wm-pills">' . $crafts . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'weftmark_single_meta_top', 6 );

/**
 * Single product: spec chips after the price.
 */
function weftmark_single_specs() {
	global $product;
	$days  = function_exists( 'weftmark_core_days_label' ) ? weftmark_core_days_label( $product ) : '';
	$sizes = function_exists( 'weftmark_core_size_range' ) ? weftmark_core_size_range( $product ) : '';
	$chips = array_filter(
		array(
			array( __( 'Fabric', 'weftmark' ), $product->get_meta( '_wm_fabric' ) ),
			array( __( 'Fit', 'weftmark' ), $product->get_meta( '_wm_fit' ) ),
			array( __( 'Sizes', 'weftmark' ), $sizes ),
			array( __( 'Hand work', 'weftmark' ), $days ),
		),
		static function ( $c ) {
			return '' !== (string) $c[1];
		}
	);
	$flags = array();
	if ( 'yes' === $product->get_meta( '_wm_handmade' ) ) {
		$flags[] = '<span class="wm-flag wm-flag--hand">' . weftmark_icon( 'hand' ) . esc_html__( 'Handmade', 'weftmark' ) . '</span>';
	}
	if ( function_exists( 'weftmark_core_is_tryon' ) && weftmark_core_is_tryon( $product ) ) {
		$flags[] = '<span class="wm-flag wm-flag--tryon">' . weftmark_icon( 'home' ) . esc_html__( 'Home Try-On', 'weftmark' ) . '</span>';
	}
	if ( 'yes' === $product->get_meta( '_wm_tailor' ) ) {
		$flags[] = '<span class="wm-flag">' . weftmark_icon( 'needle' ) . esc_html__( 'Hem tailoring available', 'weftmark' ) . '</span>';
	}
	if ( $flags ) {
		echo '<p class="wm-flags">' . implode( '', $flags ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $chips ) {
		echo '<dl class="wm-spec-chips">';
		foreach ( $chips as $c ) {
			echo '<div><dt>' . esc_html( $c[0] ) . '</dt><dd>' . esc_html( $c[1] ) . '</dd></div>';
		}
		echo '</dl>';
	}
}
add_action( 'woocommerce_single_product_summary', 'weftmark_single_specs', 15 );

/**
 * Single product: wardrobe savings above the add-to-cart form.
 */
function weftmark_single_bundle_tiers() {
	global $product;
	if ( ! function_exists( 'weftmark_core_bundle_tiers' ) || ! weftmark_core_bundle_eligible( $product ) ) {
		return;
	}
	echo '<div class="wm-bundle"><p class="wm-bundle__title">' . weftmark_icon( 'spark' ) . esc_html__( 'Build a wardrobe — savings applied automatically', 'weftmark' ) . '</p><ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	foreach ( array_reverse( weftmark_core_bundle_tiers(), true ) as $min => $pct ) {
		/* translators: %d: number of different pieces */
		echo '<li><span>' . esc_html( sprintf( __( '%d different pieces', 'weftmark' ), $min ) ) . '</span><strong>' . esc_html( '−' . number_format_i18n( $pct ) . '%' ) . '</strong></li>';
	}
	echo '</ul></div>';
}
add_action( 'woocommerce_single_product_summary', 'weftmark_single_bundle_tiers', 25 );

/**
 * Size-guide button + dialog before the add-to-cart form.
 */
function weftmark_single_size_guide() {
	global $product;
	if ( ! $product instanceof WC_Product || ! function_exists( 'weftmark_core_size_chart_html' ) ) {
		return;
	}
	$chart = weftmark_core_size_chart_html( (string) $product->get_meta( '_wm_sizechart' ) );
	if ( ! $chart ) {
		return;
	}
	$fit = $product->get_meta( '_wm_fit' );
	echo '<p class="wm-size-link"><button type="button" class="wm-linkbtn" data-wm-dialog="wm-size-dialog">' . weftmark_icon( 'ruler' ) . esc_html__( 'Size guide', 'weftmark' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<a class="wm-linkbtn" href="' . esc_url( weftmark_booking_url( 'video-styling' ) ) . '">' . weftmark_icon( 'chat' ) . esc_html__( 'Free video fit call', 'weftmark' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<dialog class="wm-dialog" id="wm-size-dialog" aria-labelledby="wm-size-dialog-title"><div class="wm-dialog__head"><h2 id="wm-size-dialog-title">' . esc_html__( 'Size guide', 'weftmark' ) . '</h2><button type="button" class="wm-dialog__close" data-wm-close>' . weftmark_icon( 'close' ) . '<span class="screen-reader-text">' . esc_html__( 'Close', 'weftmark' ) . '</span></button></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $fit ) {
		echo '<p class="wm-small"><strong>' . esc_html__( 'This piece:', 'weftmark' ) . '</strong> ' . esc_html( $fit ) . '</p>';
	}
	echo $chart; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<p class="wm-small">' . esc_html__( 'Between sizes? Take the larger for kurtas and jackets, the smaller for wrap dresses — or order both in a free Home Try-On box.', 'weftmark' ) . '</p></dialog>';
}
add_action( 'woocommerce_before_add_to_cart_form', 'weftmark_single_size_guide', 5 );

/**
 * Single product: try-on + compare + fitting actions.
 */
function weftmark_single_actions() {
	global $product;
	echo '<div class="wm-product-actions">' . weftmark_tryon_button( $product, 'wm-btn wm-btn--ghost wm-btn--small' ) . weftmark_compare_button( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<a class="wm-linkbtn" href="' . esc_url( weftmark_booking_url( 'studio-fit' ) ) . '">' . weftmark_icon( 'calendar' ) . esc_html__( 'Book a studio fitting', 'weftmark' ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_single_product_summary', 'weftmark_single_actions', 32 );

/**
 * Single product: where the money goes + trust list.
 */
function weftmark_single_trust() {
	global $product;
	if ( function_exists( 'weftmark_core_breakdown_html' ) ) {
		$html = weftmark_core_breakdown_html( $product, true );
		if ( $html ) {
			echo '<div class="wm-breakdown"><p class="wm-breakdown__title">' . esc_html__( 'Where your money goes', 'weftmark' ) . ' <a href="' . esc_url( weftmark_page_url_by_template( 'page-templates/template-pricing.php' ) ) . '#breakdown">' . esc_html__( 'How we price', 'weftmark' ) . '</a></p>' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
	echo '<ul class="wm-product-trust">';
	/* translators: %s: free shipping threshold */
	echo '<li>' . weftmark_icon( 'truck' ) . '<span><strong>' . esc_html( sprintf( __( 'Free shipping over %s', 'weftmark' ), weftmark_free_ship_label() ) ) . '</strong><br>' . esc_html__( 'Hand-checked, folded in reusable muslin, shipped in 1–2 working days.', 'weftmark' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<li>' . weftmark_icon( 'repeat' ) . '<span><strong>' . esc_html__( 'Fair Fit Promise', 'weftmark' ) . '</strong><br>' . esc_html__( 'Free size exchange within 15 days — we collect the old one.', 'weftmark' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<li>' . weftmark_icon( 'shield' ) . '<span><strong>' . esc_html__( 'Cash or UPI on delivery', 'weftmark' ) . '</strong><br>' . esc_html__( 'Or pay by bank transfer — your choice at checkout.', 'weftmark' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'weftmark_single_trust', 35 );

/**
 * Related products: 4 across.
 *
 * @param array $args Args.
 * @return array
 */
function weftmark_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'weftmark_related_args' );

/**
 * Sale flash text.
 *
 * @return string
 */
function weftmark_sale_flash() {
	return '<span class="onsale">' . esc_html__( 'Sale', 'weftmark' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'weftmark_sale_flash' );

/**
 * Free-shipping progress (cart + classic checkout).
 */
function weftmark_free_ship_progress() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$threshold = (float) weftmark_mod( 'weftmark_free_ship' );
	if ( $threshold <= 0 ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="wm-ship-progress" role="status">';
	if ( $subtotal >= $threshold ) {
		echo '<p>' . weftmark_icon( 'truck' ) . '<strong>' . esc_html__( 'You’ve unlocked free shipping.', 'weftmark' ) . '</strong></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		/* translators: %s: amount left */
		echo '<p>' . weftmark_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You’re <strong>%s</strong> away from free shipping.', 'weftmark' ), wc_price( $threshold - $subtotal ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '<span class="wm-ship-progress__bar"><span style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart', 'weftmark_free_ship_progress', 5 );
add_action( 'woocommerce_before_checkout_form', 'weftmark_free_ship_progress', 5 );

/**
 * Reassurance line above payment methods (classic checkout).
 */
function weftmark_checkout_reassurance() {
	echo '<p class="wm-notice">' . weftmark_icon( 'shield' ) . esc_html__( 'Secure checkout · Free size exchange within 15 days · Every maker paid in full before the cloth leaves the loom', 'weftmark' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_review_order_before_payment', 'weftmark_checkout_reassurance' );

/**
 * Taxonomy filter groups shown in the sidebar.
 *
 * @return array taxonomy => label
 */
function weftmark_filter_groups() {
	return array(
		'wm_region'  => __( 'Region', 'weftmark' ),
		'wm_craft'   => __( 'Craft', 'weftmark' ),
		'wm_palette' => __( 'Colour', 'weftmark' ),
		'wm_maker'   => __( 'Maker', 'weftmark' ),
	);
}

/**
 * Active catalogue filters read from the query string.
 *
 * @return array
 */
function weftmark_current_filters() {
	// phpcs:disable WordPress.Security.NonceVerification
	$clean_list = static function ( $key ) {
		if ( empty( $_GET[ $key ] ) ) {
			return array();
		}
		$raw = wp_unslash( $_GET[ $key ] );
		$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
		return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
	};
	$num        = static function ( $key ) {
		return isset( $_GET[ $key ] ) && ! is_array( $_GET[ $key ] ) && '' !== $_GET[ $key ] ? absint( $_GET[ $key ] ) : '';
	};
	$filters    = array();
	foreach ( array_keys( weftmark_filter_groups() ) as $tax ) {
		$filters[ $tax ] = $clean_list( $tax );
	}
	$filters['filter_size']      = $clean_list( 'filter_size' );
	$filters['filter_shoe-size'] = $clean_list( 'filter_shoe-size' );
	$filters['min_price']        = $num( 'min_price' );
	$filters['max_price']        = $num( 'max_price' );
	$filters['rating_filter']    = isset( $_GET['rating_filter'] ) && ! is_array( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : '';
	$filters['instock']          = ! empty( $_GET['instock'] ) ? '1' : '';
	$filters['tryon']            = ! empty( $_GET['tryon'] ) ? '1' : '';
	// phpcs:enable
	return $filters;
}

/**
 * Base URL for the current catalogue view (shop or taxonomy archive).
 *
 * @return string
 */
function weftmark_catalogue_base_url() {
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
function weftmark_active_filter_chips() {
	$filters = weftmark_current_filters();
	$chips   = array();
	foreach ( array_keys( weftmark_filter_groups() ) as $tax ) {
		foreach ( $filters[ $tax ] as $slug ) {
			$term   = taxonomy_exists( $tax ) ? get_term_by( 'slug', $slug, $tax ) : false;
			$remain = array_values( array_diff( $filters[ $tax ], array( $slug ) ) );
			$url    = remove_query_arg( array( $tax, 'paged' ) );
			if ( $remain ) {
				$url = add_query_arg( $tax, implode( ',', $remain ), $url );
			}
			$chips[] = array( $term ? $term->name : $slug, $url );
		}
	}
	foreach ( array( 'size', 'shoe-size' ) as $attr ) {
		$key = 'filter_' . $attr;
		foreach ( $filters[ $key ] as $slug ) {
			$term   = taxonomy_exists( 'pa_' . $attr ) ? get_term_by( 'slug', $slug, 'pa_' . $attr ) : false;
			$remain = array_values( array_diff( $filters[ $key ], array( $slug ) ) );
			$url    = remove_query_arg( array( $key, 'query_type_' . $attr, 'paged' ) );
			if ( $remain ) {
				$url = add_query_arg(
					array(
						$key                  => implode( ',', $remain ),
						'query_type_' . $attr => 'or',
					),
					$url
				);
			}
			/* translators: %s: size name */
			$chips[] = array( sprintf( __( 'Size %s', 'weftmark' ), $term ? $term->name : strtoupper( $slug ) ), $url );
		}
	}
	if ( '' !== $filters['min_price'] || '' !== $filters['max_price'] ) {
		$min = '' !== $filters['min_price'] ? wp_strip_all_tags( wc_price( $filters['min_price'], array( 'decimals' => 0 ) ) ) : wp_strip_all_tags( wc_price( 0, array( 'decimals' => 0 ) ) );
		$max = '' !== $filters['max_price'] ? wp_strip_all_tags( wc_price( $filters['max_price'], array( 'decimals' => 0 ) ) ) : '∞';
		/* translators: 1: min price, 2: max price */
		$chips[] = array( html_entity_decode( sprintf( __( 'Price: %1$s – %2$s', 'weftmark' ), $min, $max ), ENT_QUOTES, 'UTF-8' ), remove_query_arg( array( 'min_price', 'max_price', 'paged' ) ) );
	}
	if ( $filters['rating_filter'] ) {
		/* translators: %s: minimum star rating */
		$chips[] = array( sprintf( __( '%s★ & up', 'weftmark' ), (int) $filters['rating_filter'] ), remove_query_arg( array( 'rating_filter', 'paged' ) ) );
	}
	if ( $filters['instock'] ) {
		$chips[] = array( __( 'In stock', 'weftmark' ), remove_query_arg( array( 'instock', 'paged' ) ) );
	}
	if ( $filters['tryon'] ) {
		$chips[] = array( __( 'Home Try-On', 'weftmark' ), remove_query_arg( array( 'tryon', 'paged' ) ) );
	}
	if ( ! $chips ) {
		return;
	}
	echo '<div class="wm-chips" aria-label="' . esc_attr__( 'Active filters', 'weftmark' ) . '">';
	foreach ( $chips as $chip ) {
		echo '<a class="wm-chip" href="' . esc_url( $chip[1] ) . '">' . esc_html( $chip[0] ) . ' <span aria-hidden="true">×</span><span class="screen-reader-text"> ' . esc_html__( '(remove filter)', 'weftmark' ) . '</span></a>';
	}
	echo '<a class="wm-link-arrow" href="' . esc_url( weftmark_catalogue_base_url() ) . '">' . esc_html__( 'Clear all', 'weftmark' ) . '</a>';
	echo '</div>';
}

/**
 * Archive header art: illustration for categories, a fabric swatch for regions.
 */
function weftmark_archive_intro() {
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return;
	}
	if ( is_product_category() ) {
		echo '<div class="wm-archive-art" aria-hidden="true">' . weftmark_category_media( $term ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} elseif ( is_tax( 'wm_region' ) ) {
		echo '<div class="wm-archive-art wm-archive-art--swatch" aria-hidden="true">' . weftmark_region_swatch( $term->slug ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'woocommerce_archive_description', 'weftmark_archive_intro', 5 );

/**
 * Empty-cart suggestions.
 */
function weftmark_empty_cart_links() {
	echo '<div class="wm-empty-cart"><p>' . esc_html__( 'Not sure where to start? Three pieces our customers come back for:', 'weftmark' ) . '</p><ul class="wm-mini-list">';
	foreach ( weftmark_products_by_sku( array( 'WM-KUR-DAB01', 'WM-DRP-AJR02', 'WM-FTW-KOL01' ) ) as $p ) {
		echo '<li><a href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a> — ' . wp_kses_post( $p->get_price_html() ) . '</li>';
	}
	echo '</ul><p><a class="wm-link-arrow" href="' . esc_url( weftmark_booking_url( 'home-tryon' ) ) . '">' . esc_html__( 'Or try up to four pieces at home, free', 'weftmark' ) . ' ' . weftmark_icon( 'arrow' ) . '</a></p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'woocommerce_cart_is_empty', 'weftmark_empty_cart_links', 20 );

/**
 * Size attributes offered in the filter sidebar.
 *
 * @return array attribute slug => label
 */
function weftmark_size_filters() {
	$out = array();
	foreach ( array(
		'size'      => __( 'Size', 'weftmark' ),
		'shoe-size' => __( 'Shoe size', 'weftmark' ),
	) as $attr => $label ) {
		if ( taxonomy_exists( 'pa_' . $attr ) ) {
			$out[ $attr ] = $label;
		}
	}
	return $out;
}
