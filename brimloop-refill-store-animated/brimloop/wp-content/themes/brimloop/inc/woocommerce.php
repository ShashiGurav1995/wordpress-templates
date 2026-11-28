<?php
/**
 * WooCommerce integration: wrappers, catalogue filters, product page extras, cart & checkout touches.
 *
 * @package Brimloop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------------------
 * Layout wrappers
 * ------------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

add_action(
	'woocommerce_before_main_content',
	function () {
		echo '<div class="container shop-wrap">';
	},
	5
);
add_action(
	'woocommerce_after_main_content',
	function () {
		echo '</div>';
	},
	50
);

/**
 * Breadcrumb markup.
 *
 * @return array
 */
function brimloop_wc_breadcrumb_defaults() {
	return array(
		'delimiter'   => '<span class="sep" aria-hidden="true">/</span>',
		'wrap_before' => '<nav class="breadcrumbs woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'brimloop' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'brimloop' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'brimloop_wc_breadcrumb_defaults' );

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

add_filter(
	'woocommerce_sale_flash',
	function () {
		return '<span class="badge badge--sale">' . esc_html__( 'Save now', 'brimloop' ) . '</span>';
	}
);

/* ---------------------------------------------------------------------------
 * Header cart count fragment
 * ------------------------------------------------------------------------- */

/**
 * Keep the header cart count in sync after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function brimloop_cart_fragment( $fragments ) {
	$count = brimloop_cart_count();
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . ( $count ? esc_html( $count ) : '' ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'brimloop_cart_fragment' );

/* ---------------------------------------------------------------------------
 * Catalogue filtering (scent, format, price bucket, in stock)
 * Price (?min_price / ?max_price) and rating (?rating_filter) are native WooCommerce.
 * ------------------------------------------------------------------------- */

/**
 * Formats offered in the shop filter (tools and kits stay in their categories).
 *
 * @return array slug => label
 */
function brimloop_filter_formats() {
	$all = brimloop_formats();
	return array_intersect_key( $all, array_flip( array( 'spray', 'liquid', 'concentrate', 'tablet', 'powder', 'bar' ) ) );
}

/**
 * Price buckets (store currency).
 *
 * @return array slug => [label, min, max]
 */
function brimloop_price_buckets() {
	$fmt = static function ( $n ) {
		return wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) );
	};
	return apply_filters(
		'brimloop_price_buckets',
		array(
			'under-15' => array( sprintf( /* translators: %s: amount */ __( 'Under %s', 'brimloop' ), $fmt( 15 ) ), 0, 14.99 ),
			'15-30'    => array( $fmt( 15 ) . ' – ' . $fmt( 30 ), 15, 30 ),
			'30-50'    => array( $fmt( 30 ) . ' – ' . $fmt( 50 ), 30.01, 50 ),
			'50-plus'  => array( sprintf( /* translators: %s: amount */ __( '%s and up', 'brimloop' ), $fmt( 50 ) ), 50.01, 999999 ),
		)
	);
}

/**
 * Selected values for a GET filter (comma lists or arrays).
 *
 * @param string $key Param.
 * @return array
 */
function brimloop_filter_values( $key ) {
	if ( ! isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return array();
	}
	$raw = wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	$raw = is_array( $raw ) ? $raw : explode( ',', (string) $raw );
	return array_values( array_filter( array_map( 'sanitize_title', $raw ) ) );
}

/**
 * Apply custom filters to the product query.
 *
 * @param WP_Query $q Query.
 */
function brimloop_product_query( $q ) {
	$tax_query  = is_array( $q->get( 'tax_query' ) ) ? $q->get( 'tax_query' ) : array();
	$meta_query = is_array( $q->get( 'meta_query' ) ) ? $q->get( 'meta_query' ) : array();

	$scents = array_values( array_diff( brimloop_filter_values( 'scent' ), array( 'any' ) ) );

	// Refill finder without JavaScript: ?have=kit|refills|bottles and ?room=… on the main shop page.
	$have = brimloop_filter_values( 'have' );
	$room = brimloop_filter_values( 'room' );
	$cat  = '';
	if ( $have && 'kit' === $have[0] ) {
		$cat    = 'starter-kits';
		$scents = array(); // Kits mix scents.
	} elseif ( $have && 'refills' === $have[0] ) {
		$cat = 'refills';
	} elseif ( $room ) {
		$targets = array(
			'kitchen'  => 'kitchen',
			'bathroom' => 'bathroom',
			'laundry'  => 'laundry',
			'floors'   => 'floors-surfaces',
			'hands'    => 'hand-soap',
		);
		$cat     = isset( $targets[ $room[0] ] ) ? $targets[ $room[0] ] : '';
	}
	if ( $cat && ! is_product_category() ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => array( $cat ),
		);
	}

	if ( $scents && taxonomy_exists( 'bl_scent' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'bl_scent',
			'field'    => 'slug',
			'terms'    => $scents,
		);
	}

	$formats = array_values( array_intersect( brimloop_filter_values( 'format' ), array_keys( brimloop_formats() ) ) );
	if ( $formats ) {
		$meta_query[] = array(
			'key'     => '_bl_format',
			'value'   => $formats,
			'compare' => 'IN',
		);
	}

	$prices = brimloop_price_buckets();
	$price  = brimloop_filter_values( 'price' );
	if ( $price && isset( $prices[ $price[0] ] ) ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => array( $prices[ $price[0] ][1], $prices[ $price[0] ][2] ),
			'type'    => 'DECIMAL(10,2)',
			'compare' => 'BETWEEN',
		);
	}

	if ( ! empty( $_GET['refillable'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$meta_query[] = array(
			'key'   => '_bl_refillable',
			'value' => 'yes',
		);
	}

	if ( ! empty( $_GET['in_stock'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
	}

	$q->set( 'tax_query', $tax_query );
	$q->set( 'meta_query', $meta_query );
}
add_action( 'woocommerce_product_query', 'brimloop_product_query' );

/**
 * Active filter chips data: [label, remove URL].
 *
 * @return array
 */
function brimloop_active_filters() {
	$chips  = array();
	$scents = brimloop_scents();
	foreach ( array_diff( brimloop_filter_values( 'scent' ), array( 'any' ) ) as $s ) {
		$rest    = array_diff( brimloop_filter_values( 'scent' ), array( $s ) );
		$chips[] = array( isset( $scents[ $s ] ) ? $scents[ $s ][0] : $s, $rest ? add_query_arg( 'scent', implode( ',', $rest ) ) : remove_query_arg( 'scent' ) );
	}
	$formats = brimloop_formats();
	foreach ( brimloop_filter_values( 'format' ) as $f ) {
		if ( isset( $formats[ $f ] ) ) {
			$rest    = array_diff( brimloop_filter_values( 'format' ), array( $f ) );
			$chips[] = array( $formats[ $f ], $rest ? add_query_arg( 'format', implode( ',', $rest ) ) : remove_query_arg( 'format' ) );
		}
	}
	$prices = brimloop_price_buckets();
	foreach ( array_slice( brimloop_filter_values( 'price' ), 0, 1 ) as $p ) {
		if ( isset( $prices[ $p ] ) ) {
			$chips[] = array( $prices[ $p ][0], remove_query_arg( 'price' ) );
		}
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) {
		$min     = isset( $_GET['min_price'] ) ? (float) $_GET['min_price'] : 0;
		$max     = isset( $_GET['max_price'] ) ? (float) $_GET['max_price'] : 0;
		$label   = $max ? wp_strip_all_tags( wc_price( $min ) . ' – ' . wc_price( $max ) ) : wp_strip_all_tags( wc_price( $min ) . '+' );
		$chips[] = array( $label, remove_query_arg( array( 'min_price', 'max_price' ) ) );
	}
	if ( ! empty( $_GET['rating_filter'] ) ) {
		$chips[] = array( __( '4★ & up', 'brimloop' ), remove_query_arg( 'rating_filter' ) );
	}
	if ( ! empty( $_GET['refillable'] ) ) {
		$chips[] = array( __( 'Refill subscription', 'brimloop' ), remove_query_arg( 'refillable' ) );
	}
	if ( ! empty( $_GET['in_stock'] ) ) {
		$chips[] = array( __( 'In stock', 'brimloop' ), remove_query_arg( 'in_stock' ) );
	}
	// phpcs:enable
	return $chips;
}

/* ---------------------------------------------------------------------------
 * Product image fallbacks: original SVG illustrations
 * ------------------------------------------------------------------------- */

/**
 * Loop / cart image fallback.
 *
 * @param string     $image   Image HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function brimloop_product_image_fallback( $image, $product ) {
	if ( doing_action( 'woocommerce_email_order_details' ) || ! $product instanceof WC_Product || $product->get_image_id() ) {
		return $image;
	}
	$parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	if ( $product->get_parent_id() && get_post_thumbnail_id( $parent_id ) ) {
		return $image;
	}
	return '<span class="product-art">' . brimloop_art( brimloop_product_art_key( $parent_id ), $product->get_name() ) . '</span>';
}
add_filter( 'woocommerce_product_get_image', 'brimloop_product_image_fallback', 10, 2 );

/**
 * Single product gallery fallback.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment ID.
 * @return string
 */
function brimloop_single_image_fallback( $html, $thumbnail_id ) {
	if ( $thumbnail_id ) {
		return $html;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}
	return '<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder product-art product-art--single">' . brimloop_art( brimloop_product_art_key( $product->get_id() ), $product->get_name() ) . '</div>';
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'brimloop_single_image_fallback', 10, 2 );

/* ---------------------------------------------------------------------------
 * Product cards
 * ------------------------------------------------------------------------- */

/**
 * Card meta line: format · makes · refill subscription.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function brimloop_card_meta( $product ) {
	$meta  = brimloop_item_meta( $product->get_id() );
	$parts = array();
	if ( $meta['size'] ) {
		$parts[] = brimloop_icon( 'bottle' ) . esc_html( $meta['size'] );
	}
	if ( $meta['makes'] ) {
		$parts[] = brimloop_icon( 'refresh' ) . esc_html( brimloop_format_makes( $meta['makes'] ) );
	}
	return $parts ? '<ul class="card-meta"><li>' . implode( '</li><li>', $parts ) . '</li></ul>' : '';
}

/**
 * Card badges: custom badge + scent swatch.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function brimloop_card_badges( $product_id ) {
	$meta = brimloop_item_meta( $product_id );
	$out  = '';
	if ( $meta['badge'] ) {
		$out .= '<span class="badge badge--accent">' . esc_html( $meta['badge'] ) . '</span>';
	}
	if ( $meta['scent'] ) {
		$scents = brimloop_scents();
		$color  = isset( $scents[ $meta['scent_slug'] ] ) ? $scents[ $meta['scent_slug'] ][2] : '#e6e2d6';
		$out   .= '<span class="badge badge--scent"><span class="swatch" style="background:' . esc_attr( $color ) . '"></span>' . esc_html( $meta['scent'] ) . '</span>';
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * Single product
 * ------------------------------------------------------------------------- */

/**
 * Category + scent eyebrow above the title.
 */
function brimloop_single_eyebrow() {
	global $product;
	$meta  = brimloop_item_meta( $product->get_id() );
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	echo '<p class="eyebrow product-eyebrow">';
	if ( $cat ) {
		echo '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	if ( $meta['scent'] ) {
		echo ( $cat ? ' · ' : '' ) . '<a href="' . esc_url( brimloop_scent_url( $meta['scent_slug'] ) ) . '">' . esc_html( $meta['scent'] ) . '</a>';
	}
	echo '</p>';
}
add_action( 'woocommerce_single_product_summary', 'brimloop_single_eyebrow', 4 );

/**
 * Refill stats strip under the short description.
 */
function brimloop_single_stats() {
	global $product;
	$meta  = brimloop_item_meta( $product->get_id() );
	$stats = array();
	if ( $meta['format_label'] ) {
		$stats[] = array( 'drop', __( 'Format', 'brimloop' ), $meta['format_label'] );
	}
	if ( $meta['size'] ) {
		$stats[] = array( 'bottle', __( 'Size', 'brimloop' ), $meta['size'] );
	}
	if ( $meta['makes'] ) {
		/* translators: %s: number of bottles */
		$stats[] = array( 'refresh', __( 'Makes', 'brimloop' ), sprintf( _n( '%s bottle', '%s bottles', $meta['makes'], 'brimloop' ), number_format_i18n( $meta['makes'] ) ) );
	}
	if ( $meta['saved'] ) {
		/* translators: %s: grams */
		$stats[] = array( 'leaf', __( 'Plastic saved', 'brimloop' ), sprintf( __( '%s g per pack', 'brimloop' ), number_format_i18n( $meta['saved'] ) ) );
	} elseif ( $meta['scent'] ) {
		$stats[] = array( 'nose', __( 'Scent', 'brimloop' ), $meta['scent'] );
	}
	if ( ! $stats ) {
		return;
	}
	echo '<dl class="spec-stats">';
	foreach ( $stats as $s ) {
		echo '<div class="spec-stat">' . brimloop_icon( $s[0] ) . '<dt>' . esc_html( $s[1] ) . '</dt><dd>' . esc_html( $s[2] ) . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</dl>';
}
add_action( 'woocommerce_single_product_summary', 'brimloop_single_stats', 25 );

/**
 * Promises under the add-to-cart button.
 */
function brimloop_single_promises() {
	global $product;
	$threshold = (int) brimloop_opt( 'free_ship' );
	$meta      = brimloop_item_meta( $product->get_id() );
	$items     = array(
		array( 'leaf', __( 'Plant-powered formula, never tested on animals', 'brimloop' ) ),
		array( 'recycle', __( 'Ships plastic-free. Empty pouches come back free', 'brimloop' ) ),
		array( 'heart', __( '30-day happy home promise, even if opened', 'brimloop' ) ),
	);
	if ( $meta['refillable'] ) {
		/* translators: %s: discount */
		array_unshift( $items, array( 'refresh', __( 'Add to Refill Club and save 15% on every delivery', 'brimloop' ) ) );
	}
	if ( $threshold ) {
		/* translators: %s: amount */
		array_unshift( $items, array( 'truck', sprintf( __( 'Free shipping over %s', 'brimloop' ), wp_strip_all_tags( wc_price( $threshold, array( 'decimals' => 0 ) ) ) ) ) );
	}
	echo '<ul class="promise-list">';
	foreach ( $items as $item ) {
		echo '<li>' . brimloop_icon( $item[0] ) . '<span>' . esc_html( $item[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
	echo '<p class="single-help"><a href="' . esc_url( brimloop_page_url( 'booking' ) ) . '">' . esc_html__( 'Not sure which refill suits your home? Book a free 30-minute call', 'brimloop' ) . ' ' . brimloop_icon( 'arrow' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'brimloop_single_promises', 35 );

/**
 * Product tabs: "What's inside" and "Refills & returns".
 *
 * @param array $tabs Tabs.
 * @return array
 */
function brimloop_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$meta = brimloop_item_meta( $product->get_id() );
	if ( $meta['ingredients'] || $meta['surfaces'] ) {
		$tabs['bl_inside'] = array(
			'title'    => __( 'What’s inside', 'brimloop' ),
			'priority' => 15,
			'callback' => 'brimloop_tab_inside',
		);
	}
	$tabs['bl_refills'] = array(
		'title'    => __( 'Refills & returns', 'brimloop' ),
		'priority' => 25,
		'callback' => 'brimloop_tab_refills',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'brimloop_product_tabs' );

/**
 * "What's inside" tab.
 */
function brimloop_tab_inside() {
	global $product;
	$meta = brimloop_item_meta( $product->get_id() );
	echo '<div class="tab-grid">';
	if ( $meta['ingredients'] ) {
		echo '<div><h2>' . esc_html__( 'Key ingredients', 'brimloop' ) . '</h2><ul class="check-list">';
		foreach ( $meta['ingredients'] as $line ) {
			echo '<li>' . brimloop_icon( 'check' ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul></div>';
	}
	echo '<div>';
	if ( $meta['surfaces'] ) {
		echo '<h2>' . esc_html__( 'Works on', 'brimloop' ) . '</h2><ul class="dash-list">';
		foreach ( $meta['surfaces'] as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
	if ( $meta['size'] ) {
		echo '<h2>' . esc_html__( 'Size', 'brimloop' ) . '</h2><p>' . esc_html( $meta['size'] ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * "Refills & returns" tab.
 */
function brimloop_tab_refills() {
	?>
	<div class="tab-grid">
		<div>
			<h2><?php esc_html_e( 'How refilling works', 'brimloop' ); ?></h2>
			<ol class="steps-mini">
				<li><?php esc_html_e( 'Keep your forever bottle. It is made to last for years.', 'brimloop' ); ?></li>
				<li><?php esc_html_e( 'Drop in a tablet with warm water, or pour in a pouch.', 'brimloop' ); ?></li>
				<li><?php esc_html_e( 'Post empty pouches back in the free mailer. We reuse or recycle them.', 'brimloop' ); ?></li>
			</ol>
			<p><a class="button button--ghost" href="<?php echo esc_url( brimloop_page_url( 'pricing' ) ); ?>"><?php brimloop_the_icon( 'refresh' ); ?> <?php esc_html_e( 'See Refill Club', 'brimloop' ); ?></a></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'The refill promise', 'brimloop' ); ?></h2>
			<ul class="check-list">
				<li><?php brimloop_the_icon( 'check' ); ?><?php esc_html_e( 'Bottle or trigger broke with normal use? We send a new one free.', 'brimloop' ); ?></li>
				<li><?php brimloop_the_icon( 'check' ); ?><?php esc_html_e( 'Not in love with it? Refund or swap within 30 days, even if opened.', 'brimloop' ); ?></li>
				<li><?php brimloop_the_icon( 'check' ); ?><?php esc_html_e( 'Every key ingredient listed in plain words.', 'brimloop' ); ?></li>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Sticky add-to-cart bar on mobile product pages.
 */
function brimloop_sticky_atc() {
	if ( ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	?>
	<div class="sticky-atc" data-sticky-atc hidden>
		<div class="sticky-atc__info">
			<span class="sticky-atc__title"><?php echo esc_html( $product->get_name() ); ?></span>
			<span class="sticky-atc__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		</div>
		<button class="button button--accent" type="button" data-sticky-atc-go><?php echo esc_html( $product->is_type( 'simple' ) ? __( 'Add to cart', 'brimloop' ) : __( 'Choose options', 'brimloop' ) ); ?></button>
	</div>
	<?php
}
add_action( 'wp_footer', 'brimloop_sticky_atc' );

/* ---------------------------------------------------------------------------
 * Cart & checkout
 * ------------------------------------------------------------------------- */

/**
 * Free-shipping progress bar.
 */
function brimloop_free_ship_bar() {
	$threshold = (float) brimloop_opt( 'free_ship' );
	if ( $threshold <= 0 || ! WC()->cart ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = max( 0, $threshold - $subtotal );
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="ship-bar" role="status">';
	if ( $left > 0 ) {
		/* translators: %s: amount left */
		echo '<p>' . brimloop_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You are %s away from free plastic-free shipping.', 'brimloop' ), '<strong>' . wc_price( $left ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p>' . brimloop_icon( 'check' ) . esc_html__( 'Your order ships free.', 'brimloop' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<span class="ship-bar__track"><span class="ship-bar__fill" style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'brimloop_free_ship_bar' );
add_action( 'woocommerce_before_checkout_form', 'brimloop_free_ship_bar', 5 );

/**
 * Secure checkout note before payment methods.
 */
function brimloop_secure_note() {
	echo '<p class="secure-note">' . brimloop_icon( 'lock' ) . esc_html__( 'Secure, encrypted checkout. We never store your card details.', 'brimloop' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_before_payment', 'brimloop_secure_note' );

/**
 * Empty-cart suggestions.
 */
function brimloop_empty_cart_extras() {
	echo '<div class="empty-cart-extras"><p>' . esc_html__( 'Not sure where to start? Most people begin with one of these:', 'brimloop' ) . '</p><div class="chip-row">';
	foreach ( array_slice( brimloop_default_categories(), 0, 5, true ) as $slug => $cat ) {
		echo '<a class="chip" href="' . esc_url( brimloop_category_url( $slug ) ) . '">' . esc_html( $cat[0] ) . '</a>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_cart_is_empty', 'brimloop_empty_cart_extras', 20 );

/**
 * Thank-you page: what happens next.
 *
 * @param int $order_id Order ID.
 */
function brimloop_thankyou_next( $order_id ) {
	if ( ! $order_id ) {
		return;
	}
	?>
	<section class="next-steps">
		<h2><?php esc_html_e( 'What happens next', 'brimloop' ); ?></h2>
		<ol class="steps-row">
			<li><?php brimloop_the_icon( 'box' ); ?><strong><?php esc_html_e( 'We pack it', 'brimloop' ); ?></strong><span><?php esc_html_e( 'By hand, in paper and card, within 1–2 working days.', 'brimloop' ); ?></span></li>
			<li><?php brimloop_the_icon( 'truck' ); ?><strong><?php esc_html_e( 'It ships', 'brimloop' ); ?></strong><span><?php esc_html_e( 'You get an email with your tracking link.', 'brimloop' ); ?></span></li>
			<li><?php brimloop_the_icon( 'recycle' ); ?><strong><?php esc_html_e( 'Refill, return, repeat', 'brimloop' ); ?></strong><span><?php esc_html_e( 'Keep the box: it is your free pouch return mailer.', 'brimloop' ); ?></span></li>
		</ol>
		<p class="button-row">
			<a class="button button--accent" href="<?php echo esc_url( brimloop_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Set up Refill Club', 'brimloop' ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( brimloop_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track this order', 'brimloop' ); ?></a>
		</p>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'brimloop_thankyou_next', 5 );
