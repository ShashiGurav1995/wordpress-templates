<?php
/**
 * WooCommerce presentation layer.
 *
 * @package Lullhaven
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme support.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 600,
				'single_image_width'    => 900,
				'product_grid'          => array(
					'default_rows'    => 4,
					'min_rows'        => 1,
					'default_columns' => 3,
					'min_columns'     => 2,
					'max_columns'     => 4,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
);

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
add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/* --------------------------------------------------------------------------
 * Product cards
 * ------------------------------------------------------------------------ */

add_action(
	'woocommerce_before_shop_loop_item_title',
	function () {
		echo '<div class="lh-card__media">';
	},
	1
);
add_action(
	'woocommerce_before_shop_loop_item_title',
	function () {
		echo '</div>';
	},
	20
);

// Category eyebrow above the product title.
add_action(
	'woocommerce_shop_loop_item_title',
	function () {
		global $product;
		if ( ! $product ) {
			return;
		}
		$terms = get_the_terms( $product->get_id(), 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			echo '<span class="lh-card__cat">' . esc_html( $terms[0]->name ) . '</span>';
		}
	},
	5
);

// Group add-to-cart + compare.
add_action(
	'woocommerce_after_shop_loop_item',
	function () {
		echo '<div class="lh-card__actions">';
	},
	7
);
add_action(
	'woocommerce_after_shop_loop_item',
	function () {
		echo '</div>';
	},
	20
);

// Friendlier sale flash.
add_filter(
	'woocommerce_sale_flash',
	function ( $html, $post, $product ) {
		if ( $product && $product->is_type( 'simple' ) ) {
			$regular = (float) $product->get_regular_price();
			$sale    = (float) $product->get_sale_price();
			if ( $regular > 0 && $sale > 0 ) {
				/* translators: %d: percent */
				return '<span class="onsale">' . esc_html( sprintf( __( 'Save %d%%', 'lullhaven-motion' ), round( ( 1 - $sale / $regular ) * 100 ) ) ) . '</span>';
			}
		}
		return '<span class="onsale">' . esc_html__( 'Sale', 'lullhaven-motion' ) . '</span>';
	},
	10,
	3
);

/* --------------------------------------------------------------------------
 * Shop toolbar
 * ------------------------------------------------------------------------ */

add_action(
	'woocommerce_before_shop_loop',
	function () {
		echo '<div class="lh-shop-toolbar">';
		echo '<button type="button" class="lh-filter-toggle" aria-controls="lh-shop-filters" aria-expanded="false">' . lullhaven_icon( 'filter', 18 ) . esc_html__( 'Filter', 'lullhaven-motion' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	},
	18
);
add_action(
	'woocommerce_before_shop_loop',
	function () {
		echo '</div>';
	},
	35
);

/**
 * Filters panel for the shop sidebar.
 */
function lullhaven_shop_filters() {
	if ( function_exists( 'lhc_render_filters' ) ) {
		lhc_render_filters();
	} elseif ( is_active_sidebar( 'shop-filters' ) ) {
		dynamic_sidebar( 'shop-filters' );
	} else {
		echo '<h2 class="lh-filters__title">' . esc_html__( 'Categories', 'lullhaven-motion' ) . '</h2>';
		the_widget( 'WC_Widget_Product_Categories', array( 'count' => 1 ) );
	}
}

/* --------------------------------------------------------------------------
 * Free shipping progress
 * ------------------------------------------------------------------------ */

/**
 * Progress bar markup.
 *
 * @return string
 */
function lullhaven_free_shipping_bar() {
	$threshold = (float) lullhaven_mod( 'lh_free_ship_threshold' );
	if ( $threshold <= 0 || ! WC()->cart ) {
		return '';
	}
	$total = (float) WC()->cart->get_displayed_subtotal();
	if ( WC()->cart->display_prices_including_tax() ) {
		$total -= (float) WC()->cart->get_discount_tax();
	}
	$total -= (float) WC()->cart->get_discount_total();
	$left   = max( 0, $threshold - $total );
	$pct    = min( 100, $threshold ? round( ( $total / $threshold ) * 100 ) : 100 );
	$text   = $left > 0
		/* translators: %s: amount left */
		? sprintf( __( 'You’re %s away from free shipping', 'lullhaven-motion' ), '<strong>' . wc_price( $left ) . '</strong>' )
		: '<strong>' . esc_html__( 'You’ve unlocked free shipping!', 'lullhaven-motion' ) . '</strong>';
	return '<div class="lh-ship-bar' . ( $left > 0 ? '' : ' is-complete' ) . '"><p>' . lullhaven_icon( 'truck', 18 ) . '<span>' . wp_kses_post( $text ) . '</span></p><span class="lh-ship-bar__track" aria-hidden="true"><span style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}

add_action(
	'woocommerce_before_mini_cart',
	function () {
		if ( WC()->cart && ! WC()->cart->is_empty() ) {
			echo lullhaven_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
);
add_action(
	'woocommerce_before_cart_table',
	function () {
		echo lullhaven_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);
add_action(
	'woocommerce_review_order_before_payment',
	function () {
		echo lullhaven_free_shipping_bar(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);

/* --------------------------------------------------------------------------
 * Trust & reassurance
 * ------------------------------------------------------------------------ */

/**
 * Trust list items.
 *
 * @return array
 */
function lullhaven_trust_items() {
	$threshold = (int) lullhaven_mod( 'lh_free_ship_threshold' );
	$items     = array(
		array( 'shield', __( 'Safety passport', 'lullhaven-motion' ), __( 'Materials & standards on every product', 'lullhaven-motion' ) ),
		array( 'return', __( '60-day returns', 'lullhaven-motion' ), __( 'Unused items, no awkward questions', 'lullhaven-motion' ) ),
		array( 'chat', lullhaven_mod( 'lh_support_text' ), __( 'Chat, email or a free video consult', 'lullhaven-motion' ) ),
	);
	if ( $threshold > 0 ) {
		array_unshift(
			$items,
			/* translators: %s: threshold price */
			array( 'truck', __( 'Free shipping', 'lullhaven-motion' ), sprintf( __( 'On orders over %s', 'lullhaven-motion' ), wp_strip_all_tags( wc_price( $threshold, array( 'decimals' => 0 ) ) ) ) )
		);
	}
	return $items;
}

add_action(
	'woocommerce_single_product_summary',
	function () {
		echo '<ul class="lh-trust-list">';
		foreach ( lullhaven_trust_items() as $item ) {
			echo '<li>' . lullhaven_icon( $item[0], 20 ) . '<span><strong>' . esc_html( $item[1] ) . '</strong> ' . esc_html( $item[2] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul>';
	},
	38
);

add_action(
	'woocommerce_product_meta_end',
	function () {
		if ( function_exists( 'lhc_booking_page_url' ) ) {
			echo '<span class="lh-help-choose">' . esc_html__( 'Not sure it’s right for your home?', 'lullhaven-motion' ) . ' <a href="' . esc_url( lhc_booking_page_url() ) . '">' . esc_html__( 'Ask us on a free safety call', 'lullhaven-motion' ) . '</a></span>';
		}
	}
);

add_action(
	'woocommerce_review_order_after_submit',
	function () {
		echo '<p class="lh-secure-note">' . lullhaven_icon( 'lock', 16 ) . esc_html__( 'Secure, encrypted checkout. You’ll get an order confirmation email right away.', 'lullhaven-motion' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);

add_action(
	'woocommerce_after_cart_totals',
	function () {
		echo '<p class="lh-secure-note">' . lullhaven_icon( 'return', 16 ) . esc_html__( '60-day returns on unused items · Real humans 7 days a week', 'lullhaven-motion' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);

/* --------------------------------------------------------------------------
 * Header cart count fragment
 * ------------------------------------------------------------------------ */

/**
 * Cart count bubble.
 *
 * @return string
 */
function lullhaven_cart_count() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="lh-cart-count' . ( $count ? '' : ' is-empty' ) . '" data-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['span.lh-cart-count'] = lullhaven_cart_count();
		return $fragments;
	}
);

/**
 * Empty mini-cart message.
 */
add_action(
	'woocommerce_after_mini_cart',
	function () {
		if ( WC()->cart && WC()->cart->is_empty() ) {
			echo '<a class="button lh-btn lh-btn--primary lh-mini-empty-cta" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Start shopping', 'lullhaven-motion' ) . '</a>';
		}
	}
);

// Breadcrumbs are printed by the theme's woocommerce.php instead.
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
