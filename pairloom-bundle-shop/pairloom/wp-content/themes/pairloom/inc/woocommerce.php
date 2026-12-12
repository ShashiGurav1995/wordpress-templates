<?php
/**
 * WooCommerce integration: wrappers, shop filters, product page layout, cart badge, free
 * shipping progress and small UX tweaks.
 *
 * @package Pairloom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* --------------------------------------------------------------------------
 * Wrappers
 * ----------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<main id="main" class="pl-main pl-main--shop"><div class="pl-wrap">';
		if ( is_product() ) {
			pairloom_breadcrumbs();
		}
	},
	10
);
add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</div></main>';
	},
	10
);

/**
 * Lighter WooCommerce styles: keep layout and small-screen rules, the theme handles the look.
 */
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		unset( $styles['woocommerce-general'] );
		return $styles;
	}
);

/* --------------------------------------------------------------------------
 * Shop filters (GET): occ[], rcp[], fmt[], min_price, max_price, sale, fast
 * ----------------------------------------------------------------------- */

/**
 * Filter definitions.
 *
 * @return array param => [taxonomy, label]
 */
function pairloom_filter_taxonomies() {
	return array(
		'occ' => array( 'pl_occasion', __( 'Occasion', 'pairloom' ) ),
		'rcp' => array( 'pl_recipient', __( 'Who it is for', 'pairloom' ) ),
		'fmt' => array( 'pl_format', __( 'Digital half', 'pairloom' ) ),
	);
}

/**
 * Selected slugs for a filter param.
 *
 * @param string $param Param.
 * @return string[]
 */
function pairloom_filter_values( $param ) {
	// phpcs:ignore WordPress.Security.NonceVerification
	$raw = isset( $_GET[ $param ] ) ? wp_unslash( $_GET[ $param ] ) : array();
	$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Are any Pairloom filters active?
 *
 * @return bool
 */
function pairloom_filters_active() {
	foreach ( array_keys( pairloom_filter_taxonomies() ) as $param ) {
		if ( pairloom_filter_values( $param ) ) {
			return true;
		}
	}
	// phpcs:ignore WordPress.Security.NonceVerification
	return ! empty( $_GET['sale'] ) || ! empty( $_GET['fast'] ) || isset( $_GET['min_price'] ) || isset( $_GET['max_price'] );
}

add_action(
	'woocommerce_product_query',
	function ( $q ) {
		$tax_query = (array) $q->get( 'tax_query' );
		foreach ( pairloom_filter_taxonomies() as $param => $def ) {
			$values = pairloom_filter_values( $param );
			if ( $values ) {
				$tax_query[] = array(
					'taxonomy' => $def[0],
					'field'    => 'slug',
					'terms'    => $values,
					'operator' => 'IN',
				);
			}
		}
		$q->set( 'tax_query', $tax_query );

		// phpcs:disable WordPress.Security.NonceVerification
		if ( ! empty( $_GET['sale'] ) ) {
			$on_sale = wc_get_product_ids_on_sale();
			$q->set( 'post__in', $on_sale ? $on_sale : array( 0 ) );
		}
		if ( ! empty( $_GET['fast'] ) ) {
			$meta   = (array) $q->get( 'meta_query' );
			$meta[] = array(
				'key'     => '_pl_lead_days',
				'value'   => 3,
				'compare' => '<=',
				'type'    => 'NUMERIC',
			);
			$q->set( 'meta_query', $meta );
		}
		// phpcs:enable
	}
);

/**
 * URL of the current archive with one filter value removed (for chips).
 *
 * @param string $param Param.
 * @param string $value Value to remove ('' removes the whole param).
 * @return string
 */
function pairloom_filter_remove_url( $param, $value = '' ) {
	$args = $_GET; // phpcs:ignore WordPress.Security.NonceVerification
	unset( $args['paged'] );
	if ( '' === $value || ! isset( $args[ $param ] ) || ! is_array( $args[ $param ] ) ) {
		unset( $args[ $param ] );
	} else {
		$args[ $param ] = array_values( array_diff( array_map( 'sanitize_title', wp_unslash( $args[ $param ] ) ), array( $value ) ) );
	}
	return add_query_arg( map_deep( wp_unslash( $args ), 'sanitize_text_field' ), pairloom_archive_base_url() );
}

/**
 * Base URL of the current product archive without query args.
 *
 * @return string
 */
function pairloom_archive_base_url() {
	if ( is_product_taxonomy() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? wc_get_page_permalink( 'shop' ) : $link;
	}
	return wc_get_page_permalink( 'shop' );
}

/**
 * Noindex filtered and sorted listings (avoids thin duplicate pages in search).
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		// phpcs:ignore WordPress.Security.NonceVerification
		if ( ( is_shop() || is_product_taxonomy() ) && ( pairloom_filters_active() || isset( $_GET['orderby'] ) ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/* --------------------------------------------------------------------------
 * Loop
 * ----------------------------------------------------------------------- */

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
	'woocommerce_product_related_products_heading',
	function () {
		return __( 'Pairs that go with it', 'pairloom' );
	}
);

add_filter(
	'woocommerce_sale_flash',
	function ( $html, $post, $product ) {
		if ( $product && $product->is_on_sale() && $product->get_regular_price() && $product->get_sale_price() ) {
			$pct = round( ( 1 - (float) $product->get_sale_price() / (float) $product->get_regular_price() ) * 100 );
			/* translators: %d: percent */
			return '<span class="onsale">' . esc_html( sprintf( __( '%d%% off', 'pairloom' ), $pct ) ) . '</span>';
		}
		return '<span class="onsale">' . esc_html__( 'Sale', 'pairloom' ) . '</span>';
	},
	10,
	3
);

/* --------------------------------------------------------------------------
 * Single product
 * ----------------------------------------------------------------------- */

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		$cats = wc_get_product_category_list( $product->get_id(), ', ' );
		if ( $cats ) {
			echo '<p class="pl-eyebrow pl-product-cats">' . wp_kses_post( $cats ) . '</p>';
		}
	},
	4
);

/**
 * "What is in the Pair" box.
 */
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! function_exists( 'pairloom_bundle' ) ) {
			return;
		}
		$b = pairloom_bundle( $product );
		if ( ! $b || ( ! $b['physical'] && ! $b['digital'] ) ) {
			return;
		}
		?>
		<div class="pl-pairbox" aria-label="<?php esc_attr_e( 'What is in the Pair', 'pairloom' ); ?>">
			<div class="pl-pairbox__half pl-pairbox__half--hold">
				<p class="pl-pairbox__label"><?php pairloom_the_icon( 'box', 16 ); ?> <?php esc_html_e( 'To hold', 'pairloom' ); ?></p>
				<ul><?php foreach ( $b['physical'] as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
			</div>
			<div class="pl-pairbox__half pl-pairbox__half--play">
				<p class="pl-pairbox__label"><?php pairloom_the_icon( 'play', 16 ); ?> <?php esc_html_e( 'To play', 'pairloom' ); ?></p>
				<ul><?php foreach ( $b['digital'] as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
				<?php if ( $b['digital_note'] ) : ?>
					<p class="pl-pairbox__note"><?php echo esc_html( $b['digital_note'] ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	},
	22
);

/**
 * Trust list under the buy button.
 */
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		$b = function_exists( 'pairloom_bundle' ) ? pairloom_bundle( $product ) : array();
		echo '<ul class="pl-trust">';
		if ( $b && $b['proof'] ) {
			echo '<li>' . pairloom_icon( 'pen', 18 ) . esc_html__( 'Free proof to approve before we make it', 'pairloom' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<li>' . pairloom_icon( 'truck', 18 ) . esc_html__( 'Free US shipping over $75 · tracked', 'pairloom' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<li>' . pairloom_icon( 'refresh', 18 ) . esc_html__( 'Remade free if we got anything wrong', 'pairloom' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</ul>';
		if ( $product->get_sku() ) {
			echo '<p class="pl-sku">' . esc_html__( 'SKU', 'pairloom' ) . ': ' . esc_html( $product->get_sku() ) . '</p>';
		}
	},
	45
);

/**
 * Tabs: rename and add FAQ.
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		if ( isset( $tabs['description'] ) ) {
			$tabs['description']['title'] = __( 'The story', 'pairloom' );
		}
		unset( $tabs['additional_information'] );
		if ( function_exists( 'pairloom_faqs' ) ) {
			$tabs['pl_faq'] = array(
				'title'    => __( 'Questions', 'pairloom' ),
				'priority' => 40,
				'callback' => function () {
					echo pairloom_faq_html( array_merge( pairloom_faqs( 'ordering' ), pairloom_faqs( 'shipping' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				},
			);
		}
		return $tabs;
	},
	30
);

add_filter(
	'woocommerce_product_description_heading',
	'__return_empty_string'
);

/* --------------------------------------------------------------------------
 * Header cart badge
 * ----------------------------------------------------------------------- */

/**
 * Cart count markup.
 *
 * @return string
 */
function pairloom_cart_count_html() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="pl-cart-count" data-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['span.pl-cart-count'] = pairloom_cart_count_html();
		return $fragments;
	}
);

/* --------------------------------------------------------------------------
 * Cart: free shipping progress
 * ----------------------------------------------------------------------- */

/**
 * Free-shipping threshold from the US zone (falls back to 75).
 *
 * @return float
 */
function pairloom_free_shipping_min() {
	$cached = wp_cache_get( 'pl_free_min', 'pairloom' );
	if ( false !== $cached ) {
		return (float) $cached;
	}
	$min = 75.0;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
			foreach ( $zone['shipping_methods'] as $m ) {
				if ( 'free_shipping' === $m->id && 'yes' === $m->enabled && ! empty( $m->min_amount ) ) {
					$min = (float) $m->min_amount;
					break 2;
				}
			}
		}
	}
	wp_cache_set( 'pl_free_min', $min, 'pairloom' );
	return $min;
}

/**
 * Progress bar.
 */
function pairloom_free_shipping_bar() {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return;
	}
	$min   = pairloom_free_shipping_min();
	$total = (float) WC()->cart->get_displayed_subtotal() - (float) WC()->cart->get_discount_total();
	$pct   = $min > 0 ? min( 100, round( $total / $min * 100 ) ) : 100;
	echo '<div class="pl-ship-bar" role="status">';
	if ( $total >= $min ) {
		echo '<p>' . pairloom_icon( 'check', 18 ) . esc_html__( 'Your order ships free in the US.', 'pairloom' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		/* translators: %s: amount */
		echo '<p>' . pairloom_icon( 'truck', 18 ) . wp_kses_post( sprintf( __( 'Add %s more for free US shipping.', 'pairloom' ), '<strong>' . wc_price( $min - $total ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<span class="pl-ship-bar__track"><span style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'pairloom_free_shipping_bar' );
add_action( 'woocommerce_checkout_before_order_review_heading', 'pairloom_free_shipping_bar' );

/**
 * Team discount hint in the cart.
 */
add_action(
	'woocommerce_after_cart_table',
	function () {
		if ( ! function_exists( 'pairloom_volume_tiers' ) || ! WC()->cart ) {
			return;
		}
		$qty   = WC()->cart->get_cart_contents_count();
		$tiers = array_reverse( pairloom_volume_tiers(), true );
		foreach ( $tiers as $min => $pct ) {
			if ( $qty < $min ) {
				/* translators: 1: Pairs needed, 2: percent */
				echo '<p class="pl-team-hint">' . pairloom_icon( 'gift', 18 ) . esc_html( sprintf( __( 'Gifting a team? Add %1$d more Pairs and %2$d%% comes off automatically.', 'pairloom' ), $min - $qty, $pct ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
				break;
			}
		}
	}
);

/* --------------------------------------------------------------------------
 * Checkout & account touches
 * ----------------------------------------------------------------------- */

add_action(
	'woocommerce_review_order_after_payment',
	function () {
		echo '<p class="pl-secure">' . pairloom_icon( 'lock', 16 ) . esc_html__( 'Secure checkout. You approve a free proof before anything is made.', 'pairloom' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
);

/**
 * My Account: add a "Track an order" link.
 */
add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		unset( $items['downloads'] );
		$new = array();
		foreach ( $items as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'orders' === $key ) {
				$new['downloads'] = __( 'Digital halves', 'pairloom' );
			}
		}
		return $new;
	}
);

/**
 * Product search shows products only.
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_search() && empty( $q->get( 'post_type' ) ) && ! empty( $_GET['post_type'] ) && 'product' === $_GET['post_type'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q->set( 'post_type', 'product' );
		}
	}
);
