<?php
/**
 * WooCommerce integration: wrappers, catalogue filters, product page extras, cart & checkout touches.
 *
 * @package Coverlore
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
function coverlore_wc_breadcrumb_defaults() {
	return array(
		'delimiter'   => '<span class="sep" aria-hidden="true">/</span>',
		'wrap_before' => '<nav class="breadcrumbs woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'coverlore' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'coverlore' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'coverlore_wc_breadcrumb_defaults' );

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
		return '<span class="badge badge--sale">' . esc_html__( 'Save now', 'coverlore' ) . '</span>';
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
function coverlore_cart_fragment( $fragments ) {
	$count = coverlore_cart_count();
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . ( $count ? esc_html( $count ) : '' ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'coverlore_cart_fragment' );

/* ---------------------------------------------------------------------------
 * Catalogue filtering (device, style, price bucket, in stock)
 * Price (?min_price / ?max_price) and rating (?rating_filter) are native WooCommerce.
 * ------------------------------------------------------------------------- */

/**
 * Styles offered in the shop filter (screen protectors and bundles stay in their categories).
 *
 * @return array slug => label
 */
function coverlore_filter_styles() {
	$all = coverlore_styles();
	return array_intersect_key( $all, array_flip( array( 'slim', 'everyday', 'rugged', 'clear', 'wallet', 'strap', 'power' ) ) );
}

/**
 * Price buckets (store currency).
 *
 * @return array slug => [label, min, max]
 */
function coverlore_price_buckets() {
	$fmt = static function ( $n ) {
		return wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) );
	};
	return apply_filters(
		'coverlore_price_buckets',
		array(
			'under-25' => array( sprintf( /* translators: %s: amount */ __( 'Under %s', 'coverlore' ), $fmt( 25 ) ), 0, 24.99 ),
			'25-40'    => array( $fmt( 25 ) . ' – ' . $fmt( 40 ), 25, 40 ),
			'40-50'    => array( $fmt( 40 ) . ' – ' . $fmt( 50 ), 40.01, 50 ),
			'50-plus'  => array( sprintf( /* translators: %s: amount */ __( '%s and up', 'coverlore' ), $fmt( 50 ) ), 50.01, 999999 ),
		)
	);
}

/**
 * Selected values for a GET filter (comma lists or arrays).
 *
 * @param string $key Param.
 * @return array
 */
function coverlore_filter_values( $key ) {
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
function coverlore_product_query( $q ) {
	$tax_query  = is_array( $q->get( 'tax_query' ) ) ? $q->get( 'tax_query' ) : array();
	$meta_query = is_array( $q->get( 'meta_query' ) ) ? $q->get( 'meta_query' ) : array();

	$devices = array_values( array_diff( coverlore_filter_values( 'device' ), array( 'any' ) ) );

	// Case finder without JavaScript: ?want=case|custom|extras plus ?device= and ?style= on the main shop page.
	$want       = coverlore_filter_values( 'want' );
	$cat        = '';
	$skip_style = false;
	if ( $want && 'extras' === $want[0] ) {
		$cat        = 'straps-charms';
		$devices    = array(); // Straps and charms fit every phone.
		$skip_style = true;
	} elseif ( $want && 'custom' === $want[0] ) {
		$cat        = 'custom-cases';
		$skip_style = true;
	}
	if ( $cat && ! is_product_category() ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => array( $cat ),
		);
	}

	if ( $devices && taxonomy_exists( 'cl_device' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'cl_device',
			'field'    => 'slug',
			'terms'    => $devices,
		);
	}

	$styles = $skip_style ? array() : array_values( array_intersect( coverlore_filter_values( 'style' ), array_keys( coverlore_styles() ) ) );
	if ( $styles ) {
		$meta_query[] = array(
			'key'     => '_cl_style',
			'value'   => $styles,
			'compare' => 'IN',
		);
	}

	$prices = coverlore_price_buckets();
	$price  = coverlore_filter_values( 'price' );
	if ( $price && isset( $prices[ $price[0] ] ) ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => array( $prices[ $price[0] ][1], $prices[ $price[0] ][2] ),
			'type'    => 'DECIMAL(10,2)',
			'compare' => 'BETWEEN',
		);
	}

	if ( ! empty( $_GET['custom'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$meta_query[] = array(
			'key'   => '_cl_custom',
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
add_action( 'woocommerce_product_query', 'coverlore_product_query' );

/**
 * Active filter chips data: [label, remove URL].
 *
 * @return array
 */
function coverlore_active_filters() {
	$chips  = array();
	$devices = coverlore_devices();
	foreach ( array_diff( coverlore_filter_values( 'device' ), array( 'any' ) ) as $s ) {
		$rest    = array_diff( coverlore_filter_values( 'device' ), array( $s ) );
		$chips[] = array( isset( $devices[ $s ] ) ? $devices[ $s ][0] : $s, $rest ? add_query_arg( 'device', implode( ',', $rest ) ) : remove_query_arg( 'device' ) );
	}
	$styles = coverlore_styles();
	foreach ( coverlore_filter_values( 'style' ) as $f ) {
		if ( isset( $styles[ $f ] ) ) {
			$rest    = array_diff( coverlore_filter_values( 'style' ), array( $f ) );
			$chips[] = array( $styles[ $f ], $rest ? add_query_arg( 'style', implode( ',', $rest ) ) : remove_query_arg( 'style' ) );
		}
	}
	$prices = coverlore_price_buckets();
	foreach ( array_slice( coverlore_filter_values( 'price' ), 0, 1 ) as $p ) {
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
		$chips[] = array( __( '4★ & up', 'coverlore' ), remove_query_arg( 'rating_filter' ) );
	}
	if ( ! empty( $_GET['custom'] ) ) {
		$chips[] = array( __( 'Can be personalised', 'coverlore' ), remove_query_arg( 'custom' ) );
	}
	if ( ! empty( $_GET['in_stock'] ) ) {
		$chips[] = array( __( 'In stock', 'coverlore' ), remove_query_arg( 'in_stock' ) );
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
function coverlore_product_image_fallback( $image, $product ) {
	if ( doing_action( 'woocommerce_email_order_details' ) || ! $product instanceof WC_Product || $product->get_image_id() ) {
		return $image;
	}
	$parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	if ( $product->get_parent_id() && get_post_thumbnail_id( $parent_id ) ) {
		return $image;
	}
	return '<span class="product-art">' . coverlore_art( coverlore_product_art_key( $parent_id ), $product->get_name(), '', coverlore_product_tint( $parent_id ) ) . '</span>';
}
add_filter( 'woocommerce_product_get_image', 'coverlore_product_image_fallback', 10, 2 );

/**
 * Single product gallery fallback.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment ID.
 * @return string
 */
function coverlore_single_image_fallback( $html, $thumbnail_id ) {
	if ( $thumbnail_id ) {
		return $html;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}
	return '<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder product-art product-art--single">' . coverlore_art( coverlore_product_art_key( $product->get_id() ), $product->get_name(), '', coverlore_product_tint( $product->get_id() ) ) . '</div>';
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'coverlore_single_image_fallback', 10, 2 );

/* ---------------------------------------------------------------------------
 * Product cards
 * ------------------------------------------------------------------------- */

/**
 * Card meta line: finish · drop protection.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function coverlore_card_meta( $product ) {
	$meta  = coverlore_item_meta( $product->get_id() );
	$parts = array();
	if ( $meta['finish'] ) {
		$parts[] = coverlore_icon( 'spark' ) . esc_html( $meta['finish'] );
	}
	if ( $meta['drop'] ) {
		$parts[] = coverlore_icon( 'shield' ) . esc_html( coverlore_style_drop( $meta['drop'] ) );
	}
	return $parts ? '<ul class="card-meta"><li>' . implode( '</li><li>', $parts ) . '</li></ul>' : '';
}

/**
 * Card badges: custom badge + device swatch.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function coverlore_card_badges( $product_id ) {
	$meta = coverlore_item_meta( $product_id );
	$out  = '';
	if ( $meta['badge'] ) {
		$out .= '<span class="badge badge--accent">' . esc_html( $meta['badge'] ) . '</span>';
	}
	if ( $meta['device'] ) {
		$devices = coverlore_devices();
		$color  = ( 1 === count( $meta['devices'] ) && isset( $devices[ $meta['device_slug'] ] ) ) ? $devices[ $meta['device_slug'] ][2] : '#ffffff';
		$out   .= '<span class="badge badge--device"><span class="swatch" style="background:' . esc_attr( $color ) . '"></span>' . esc_html( $meta['device'] ) . '</span>';
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * Single product
 * ------------------------------------------------------------------------- */

/**
 * Category + device eyebrow above the title.
 */
function coverlore_single_eyebrow() {
	global $product;
	$meta  = coverlore_item_meta( $product->get_id() );
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	echo '<p class="eyebrow product-eyebrow">';
	if ( $cat ) {
		echo '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	if ( $meta['device'] ) {
		echo ( $cat ? ' · ' : '' ) . '<a href="' . esc_url( coverlore_device_url( $meta['device_slug'] ) ) . '">' . esc_html( $meta['device'] ) . '</a>';
	}
	echo '</p>';
}
add_action( 'woocommerce_single_product_summary', 'coverlore_single_eyebrow', 4 );

/**
 * Case stats strip under the short description.
 */
function coverlore_single_stats() {
	global $product;
	$meta  = coverlore_item_meta( $product->get_id() );
	$stats = array();
	if ( $meta['style_label'] ) {
		$stats[] = array( 'phone', __( 'Style', 'coverlore' ), $meta['style_label'] );
	}
	if ( $meta['finish'] ) {
		$stats[] = array( 'spark', __( 'Finish', 'coverlore' ), $meta['finish'] );
	}
	if ( $meta['drop'] ) {
		/* translators: %s: drop height in feet */
		$stats[] = array( 'shield', __( 'Drop-tested', 'coverlore' ), sprintf( __( '%s ft', 'coverlore' ), number_format_i18n( $meta['drop'] ) ) );
	}
	if ( $meta['recycled'] ) {
		/* translators: %s: grams */
		$stats[] = array( 'recycle', __( 'Recycled', 'coverlore' ), sprintf( __( '%s%% recycled material', 'coverlore' ), number_format_i18n( $meta['recycled'] ) ) );
	} elseif ( $meta['device'] ) {
		$stats[] = array( 'phone', __( 'Fits', 'coverlore' ), $meta['device'] );
	}
	if ( ! $stats ) {
		return;
	}
	echo '<dl class="spec-stats">';
	foreach ( $stats as $s ) {
		echo '<div class="spec-stat">' . coverlore_icon( $s[0] ) . '<dt>' . esc_html( $s[1] ) . '</dt><dd>' . esc_html( $s[2] ) . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</dl>';
}
add_action( 'woocommerce_single_product_summary', 'coverlore_single_stats', 25 );

/**
 * Promises under the add-to-cart button.
 */
function coverlore_single_promises() {
	global $product;
	$threshold = (int) coverlore_opt( 'free_ship' );
	$meta      = coverlore_item_meta( $product->get_id() );
	$items     = array(
		array( 'phone', __( 'Wrong model? We swap it free within 30 days', 'coverlore' ) ),
		array( 'shield', __( 'One-year wear warranty on every case', 'coverlore' ) ),
		array( 'recycle', __( 'Send any old case back and we recycle it', 'coverlore' ) ),
	);
	if ( $meta['custom'] ) {
		array_unshift( $items, array( 'pen', __( 'Personalised in our studio and shipped in 3 working days', 'coverlore' ) ) );
	}
	if ( $threshold ) {
		/* translators: %s: amount */
		array_unshift( $items, array( 'truck', sprintf( __( 'Free shipping over %s', 'coverlore' ), wp_strip_all_tags( wc_price( $threshold, array( 'decimals' => 0 ) ) ) ) ) );
	}
	echo '<ul class="promise-list">';
	foreach ( $items as $item ) {
		echo '<li>' . coverlore_icon( $item[0] ) . '<span>' . esc_html( $item[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
	echo '<p class="single-help"><a href="' . esc_url( coverlore_page_url( 'booking' ) ) . '">' . esc_html__( 'Want something one-of-a-kind? Book a free 20-minute design session', 'coverlore' ) . ' ' . coverlore_icon( 'arrow' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'coverlore_single_promises', 35 );

/**
 * Product tabs: "Materials & features" and "Fit & returns".
 *
 * @param array $tabs Tabs.
 * @return array
 */
function coverlore_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$meta = coverlore_item_meta( $product->get_id() );
	if ( $meta['materials'] || $meta['features'] ) {
		$tabs['cl_inside'] = array(
			'title'    => __( 'Materials & features', 'coverlore' ),
			'priority' => 15,
			'callback' => 'coverlore_tab_inside',
		);
	}
	$tabs['cl_fit'] = array(
		'title'    => __( 'Fit & returns', 'coverlore' ),
		'priority' => 25,
		'callback' => 'coverlore_tab_fit',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'coverlore_product_tabs' );

/**
 * "What's inside" tab.
 */
function coverlore_tab_inside() {
	global $product;
	$meta = coverlore_item_meta( $product->get_id() );
	echo '<div class="tab-grid">';
	if ( $meta['materials'] ) {
		echo '<div><h2>' . esc_html__( 'Materials', 'coverlore' ) . '</h2><ul class="check-list">';
		foreach ( $meta['materials'] as $line ) {
			echo '<li>' . coverlore_icon( 'check' ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul></div>';
	}
	echo '<div>';
	if ( $meta['features'] ) {
		echo '<h2>' . esc_html__( 'Features', 'coverlore' ) . '</h2><ul class="dash-list">';
		foreach ( $meta['features'] as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
	if ( $meta['finish'] ) {
		echo '<h2>' . esc_html__( 'Colour & finish', 'coverlore' ) . '</h2><p>' . esc_html( $meta['finish'] ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * "Fit & returns" tab.
 */
function coverlore_tab_fit() {
	global $product;
	$meta = coverlore_item_meta( $product->get_id() );
	?>
	<div class="tab-grid">
		<div>
			<h2><?php esc_html_e( 'Check your fit', 'coverlore' ); ?></h2>
			<?php if ( $meta['devices'] ) : ?>
				<p><?php esc_html_e( 'Cut to measure for:', 'coverlore' ); ?></p>
				<div class="chip-row">
					<?php foreach ( $meta['devices'] as $coverlore_slug => $coverlore_name ) : ?>
						<a class="chip" href="<?php echo esc_url( coverlore_device_url( $coverlore_slug ) ); ?>"><?php echo esc_html( $coverlore_name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'Fits every phone. Straps and charms clip into any case with a strap tab, and magnetic accessories work with any MagSafe or Qi2 magnetic case.', 'coverlore' ); ?></p>
			<?php endif; ?>
			<ol class="steps-mini">
				<li><?php esc_html_e( 'Open Settings, then About (General, then About on iPhone).', 'coverlore' ); ?></li>
				<li><?php esc_html_e( 'Match the model name exactly: “Pro” and “Plus” sizes are different.', 'coverlore' ); ?></li>
				<li><?php esc_html_e( 'Still unsure? Book a free Case Studio call and we will check it with you.', 'coverlore' ); ?></li>
			</ol>
		</div>
		<div>
			<h2><?php esc_html_e( 'The Coverlore promise', 'coverlore' ); ?></h2>
			<ul class="check-list">
				<li><?php coverlore_the_icon( 'check' ); ?><?php esc_html_e( 'Wrong model? We swap it free within 30 days, personalised cases included.', 'coverlore' ); ?></li>
				<li><?php coverlore_the_icon( 'check' ); ?><?php esc_html_e( 'Seam lifted or print peeled in the first year? We replace it.', 'coverlore' ); ?></li>
				<li><?php coverlore_the_icon( 'check' ); ?><?php esc_html_e( 'Return anything unused within 30 days for a full refund.', 'coverlore' ); ?></li>
			</ul>
			<p><a class="button button--ghost" href="<?php echo esc_url( coverlore_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the full promise', 'coverlore' ); ?></a></p>
		</div>
	</div>
	<?php
}

/**
 * Sticky add-to-cart bar on mobile product pages.
 */
function coverlore_sticky_atc() {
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
		<button class="button button--accent" type="button" data-sticky-atc-go><?php echo esc_html( $product->is_type( 'simple' ) ? __( 'Add to cart', 'coverlore' ) : __( 'Choose options', 'coverlore' ) ); ?></button>
	</div>
	<?php
}
add_action( 'wp_footer', 'coverlore_sticky_atc' );

/* ---------------------------------------------------------------------------
 * Cart & checkout
 * ------------------------------------------------------------------------- */

/**
 * Free-shipping progress bar.
 */
function coverlore_free_ship_bar() {
	$threshold = (float) coverlore_opt( 'free_ship' );
	if ( $threshold <= 0 || ! WC()->cart ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = max( 0, $threshold - $subtotal );
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="ship-bar" role="status">';
	if ( $left > 0 ) {
		/* translators: %s: amount left */
		echo '<p>' . coverlore_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You are %s away from free tracked shipping.', 'coverlore' ), '<strong>' . wc_price( $left ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p>' . coverlore_icon( 'check' ) . esc_html__( 'Your order ships free.', 'coverlore' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<span class="ship-bar__track"><span class="ship-bar__fill" style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'coverlore_free_ship_bar' );
add_action( 'woocommerce_before_checkout_form', 'coverlore_free_ship_bar', 5 );

/**
 * Secure checkout note before payment methods.
 */
function coverlore_secure_note() {
	echo '<p class="secure-note">' . coverlore_icon( 'lock' ) . esc_html__( 'Secure, encrypted checkout. We never store your card details.', 'coverlore' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_before_payment', 'coverlore_secure_note' );

/**
 * Empty-cart suggestions.
 */
function coverlore_empty_cart_extras() {
	echo '<div class="empty-cart-extras"><p>' . esc_html__( 'Not sure where to start? Most people begin with one of these:', 'coverlore' ) . '</p><div class="chip-row">';
	foreach ( array_slice( coverlore_default_categories(), 0, 5, true ) as $slug => $cat ) {
		echo '<a class="chip" href="' . esc_url( coverlore_category_url( $slug ) ) . '">' . esc_html( $cat[0] ) . '</a>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_cart_is_empty', 'coverlore_empty_cart_extras', 20 );

/**
 * Thank-you page: what happens next.
 *
 * @param int $order_id Order ID.
 */
function coverlore_thankyou_next( $order_id ) {
	if ( ! $order_id ) {
		return;
	}
	?>
	<section class="next-steps">
		<h2><?php esc_html_e( 'What happens next', 'coverlore' ); ?></h2>
		<ol class="steps-row">
			<li><?php coverlore_the_icon( 'box' ); ?><strong><?php esc_html_e( 'We pack it', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Ready-made orders leave in 1 working day, personalised ones in 3.', 'coverlore' ); ?></span></li>
			<li><?php coverlore_the_icon( 'truck' ); ?><strong><?php esc_html_e( 'It ships', 'coverlore' ); ?></strong><span><?php esc_html_e( 'You get an email with your tracking link.', 'coverlore' ); ?></span></li>
			<li><?php coverlore_the_icon( 'phone' ); ?><strong><?php esc_html_e( 'Snap it on', 'coverlore' ); ?></strong><span><?php esc_html_e( 'Wrong fit? Reply to your order email for a free swap.', 'coverlore' ); ?></span></li>
		</ol>
		<p class="button-row">
			<a class="button button--accent" href="<?php echo esc_url( coverlore_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'Add an Upgrade Pass', 'coverlore' ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( coverlore_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track this order', 'coverlore' ); ?></a>
		</p>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'coverlore_thankyou_next', 5 );
