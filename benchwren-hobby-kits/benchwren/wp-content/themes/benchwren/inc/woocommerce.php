<?php
/**
 * WooCommerce integration: wrappers, catalogue filters, product page extras, cart & checkout touches.
 *
 * @package Benchwren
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
function benchwren_wc_breadcrumb_defaults() {
	return array(
		'delimiter'   => '<span class="sep" aria-hidden="true">/</span>',
		'wrap_before' => '<nav class="breadcrumbs woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'benchwren' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'benchwren' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'benchwren_wc_breadcrumb_defaults' );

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
		return '<span class="badge badge--sale">' . esc_html__( 'Sale', 'benchwren' ) . '</span>';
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
function benchwren_cart_fragment( $fragments ) {
	$count = benchwren_cart_count();
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . ( $count ? esc_html( $count ) : '' ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'benchwren_cart_fragment' );

/* ---------------------------------------------------------------------------
 * Catalogue filtering (skill level, build time, in stock)
 * Price (?min_price / ?max_price) and rating (?rating_filter) are native WooCommerce.
 * ------------------------------------------------------------------------- */

/**
 * Build-time buckets.
 *
 * @return array slug => [label, min, max]
 */
function benchwren_build_buckets() {
	return array(
		'quick'   => array( __( 'Under 4 hours', 'benchwren' ), 0, 3.99 ),
		'weekend' => array( __( '4–10 hours', 'benchwren' ), 4, 10 ),
		'project' => array( __( '10+ hours', 'benchwren' ), 10.01, 9999 ),
	);
}

/**
 * Price buckets (store currency).
 *
 * @return array slug => [label, min, max]
 */
function benchwren_price_buckets() {
	$fmt = static function ( $n ) {
		return wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) );
	};
	return apply_filters(
		'benchwren_price_buckets',
		array(
			'under-50' => array( sprintf( /* translators: %s: amount */ __( 'Under %s', 'benchwren' ), $fmt( 50 ) ), 0, 49.99 ),
			'50-100'   => array( $fmt( 50 ) . ' – ' . $fmt( 100 ), 50, 100 ),
			'100-150'  => array( $fmt( 100 ) . ' – ' . $fmt( 150 ), 100.01, 150 ),
			'150-plus' => array( sprintf( /* translators: %s: amount */ __( '%s and up', 'benchwren' ), $fmt( 150 ) ), 150.01, 999999 ),
		)
	);
}

/**
 * Selected values for a GET filter (comma lists or arrays).
 *
 * @param string $key Param.
 * @return array
 */
function benchwren_filter_values( $key ) {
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
function benchwren_product_query( $q ) {
	$tax_query  = is_array( $q->get( 'tax_query' ) ) ? $q->get( 'tax_query' ) : array();
	$meta_query = is_array( $q->get( 'meta_query' ) ) ? $q->get( 'meta_query' ) : array();

	$skills = benchwren_filter_values( 'skill' );
	if ( $skills && taxonomy_exists( 'bw_skill' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'bw_skill',
			'field'    => 'slug',
			'terms'    => $skills,
		);
	}

	$buckets = benchwren_build_buckets();
	$builds  = array_intersect( benchwren_filter_values( 'build' ), array_keys( $buckets ) );
	if ( $builds ) {
		$or = array( 'relation' => 'OR' );
		foreach ( $builds as $b ) {
			$or[] = array(
				'key'     => '_bw_build_hours',
				'value'   => array( $buckets[ $b ][1], $buckets[ $b ][2] ),
				'type'    => 'DECIMAL(10,2)',
				'compare' => 'BETWEEN',
			);
		}
		$meta_query[] = $or;
	}

	$prices = benchwren_price_buckets();
	$price  = benchwren_filter_values( 'price' );
	if ( $price && isset( $prices[ $price[0] ] ) ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => array( $prices[ $price[0] ][1], $prices[ $price[0] ][2] ),
			'type'    => 'DECIMAL(10,2)',
			'compare' => 'BETWEEN',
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
add_action( 'woocommerce_product_query', 'benchwren_product_query' );

/**
 * Active filter chips data: [label, remove URL].
 *
 * @return array
 */
function benchwren_active_filters() {
	$chips  = array();
	$levels = benchwren_skill_levels();
	foreach ( benchwren_filter_values( 'skill' ) as $s ) {
		$rest    = array_diff( benchwren_filter_values( 'skill' ), array( $s ) );
		$chips[] = array( isset( $levels[ $s ] ) ? $levels[ $s ][0] : $s, $rest ? add_query_arg( 'skill', implode( ',', $rest ) ) : remove_query_arg( 'skill' ) );
	}
	$buckets = benchwren_build_buckets();
	foreach ( benchwren_filter_values( 'build' ) as $b ) {
		if ( isset( $buckets[ $b ] ) ) {
			$rest    = array_diff( benchwren_filter_values( 'build' ), array( $b ) );
			$chips[] = array( $buckets[ $b ][0], $rest ? add_query_arg( 'build', implode( ',', $rest ) ) : remove_query_arg( 'build' ) );
		}
	}
	$prices = benchwren_price_buckets();
	foreach ( array_slice( benchwren_filter_values( 'price' ), 0, 1 ) as $p ) {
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
		$chips[] = array( __( '4★ & up', 'benchwren' ), remove_query_arg( 'rating_filter' ) );
	}
	if ( ! empty( $_GET['in_stock'] ) ) {
		$chips[] = array( __( 'In stock', 'benchwren' ), remove_query_arg( 'in_stock' ) );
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
function benchwren_product_image_fallback( $image, $product ) {
	if ( doing_action( 'woocommerce_email_order_details' ) || ! $product instanceof WC_Product || $product->get_image_id() ) {
		return $image;
	}
	$parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	if ( $product->get_parent_id() && get_post_thumbnail_id( $parent_id ) ) {
		return $image;
	}
	return '<span class="product-art">' . benchwren_kit_art( benchwren_product_art_key( $parent_id ), $product->get_name() ) . '</span>';
}
add_filter( 'woocommerce_product_get_image', 'benchwren_product_image_fallback', 10, 2 );

/**
 * Single product gallery fallback.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment ID.
 * @return string
 */
function benchwren_single_image_fallback( $html, $thumbnail_id ) {
	if ( $thumbnail_id ) {
		return $html;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}
	return '<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder product-art product-art--single">' . benchwren_kit_art( benchwren_product_art_key( $product->get_id() ), $product->get_name() ) . '</div>';
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'benchwren_single_image_fallback', 10, 2 );

/* ---------------------------------------------------------------------------
 * Product cards
 * ------------------------------------------------------------------------- */

/**
 * Card meta line: skill · build time · pieces.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function benchwren_card_meta( $product ) {
	$meta  = benchwren_kit_meta( $product->get_id() );
	$parts = array();
	if ( $meta['hours'] ) {
		$parts[] = benchwren_icon( 'clock' ) . esc_html( benchwren_format_hours( $meta['hours'] ) );
	}
	if ( $meta['pieces'] ) {
		/* translators: %s: piece count */
		$parts[] = benchwren_icon( 'pieces' ) . esc_html( sprintf( __( '%s pcs', 'benchwren' ), number_format_i18n( $meta['pieces'] ) ) );
	}
	if ( $meta['session'] ) {
		$parts[] = benchwren_icon( 'video' ) . esc_html__( 'Build-along', 'benchwren' );
	}
	return $parts ? '<ul class="card-meta"><li>' . implode( '</li><li>', $parts ) . '</li></ul>' : '';
}

/**
 * Skill badge.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function benchwren_skill_badge( $product_id ) {
	$meta = benchwren_kit_meta( $product_id );
	if ( ! $meta['skill'] ) {
		return '';
	}
	return '<span class="badge badge--skill badge--' . esc_attr( $meta['skill_slug'] ) . '">' . benchwren_icon( 'level' ) . esc_html( $meta['skill'] ) . '</span>';
}

/* ---------------------------------------------------------------------------
 * Single product
 * ------------------------------------------------------------------------- */

/**
 * Designer eyebrow above the title.
 */
function benchwren_single_eyebrow() {
	global $product;
	$meta  = benchwren_kit_meta( $product->get_id() );
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	echo '<p class="eyebrow product-eyebrow">';
	if ( $cat ) {
		echo '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	if ( $meta['designer'] ) {
		/* translators: %s: studio name */
		echo ( $cat ? ' · ' : '' ) . esc_html( sprintf( __( 'Designed by %s', 'benchwren' ), $meta['designer'] ) );
	}
	echo '</p>';
}
add_action( 'woocommerce_single_product_summary', 'benchwren_single_eyebrow', 4 );

/**
 * Kit stats strip under the short description.
 */
function benchwren_single_stats() {
	global $product;
	$meta  = benchwren_kit_meta( $product->get_id() );
	$stats = array();
	if ( $meta['skill'] ) {
		$stats[] = array( 'level', __( 'Skill', 'benchwren' ), $meta['skill'] );
	}
	if ( $meta['hours'] ) {
		$stats[] = array( 'clock', __( 'Build time', 'benchwren' ), benchwren_format_hours( $meta['hours'] ) );
	}
	if ( $meta['pieces'] ) {
		$stats[] = array( 'pieces', __( 'Pieces', 'benchwren' ), number_format_i18n( $meta['pieces'] ) );
	}
	if ( $meta['age'] ) {
		$stats[] = array( 'user', __( 'Age', 'benchwren' ), $meta['age'] );
	}
	if ( ! $stats ) {
		return;
	}
	echo '<dl class="kit-stats">';
	foreach ( $stats as $s ) {
		echo '<div class="kit-stat">' . benchwren_icon( $s[0] ) . '<dt>' . esc_html( $s[1] ) . '</dt><dd>' . esc_html( $s[2] ) . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</dl>';
}
add_action( 'woocommerce_single_product_summary', 'benchwren_single_stats', 25 );

/**
 * Promises under the add-to-cart button.
 */
function benchwren_single_promises() {
	$threshold = (int) benchwren_opt( 'free_ship' );
	$items     = array(
		array( 'box', __( 'Numbered parts bags, pre-sorted and counted twice', 'benchwren' ) ),
		array( 'video', __( 'Free live build-along session with this kit', 'benchwren' ) ),
		array( 'shield', __( 'Lost or broken a part? Free replacement, for life', 'benchwren' ) ),
	);
	if ( $threshold ) {
		/* translators: %s: amount */
		array_unshift( $items, array( 'truck', sprintf( __( 'Free shipping over %s', 'benchwren' ), wp_strip_all_tags( wc_price( $threshold, array( 'decimals' => 0 ) ) ) ) ) );
	}
	echo '<ul class="promise-list">';
	foreach ( $items as $item ) {
		echo '<li>' . benchwren_icon( $item[0] ) . '<span>' . esc_html( $item[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
	echo '<p class="single-help"><a href="' . esc_url( benchwren_page_url( 'booking' ) ) . '">' . esc_html__( 'Not sure about the skill level? Book a build-along first', 'benchwren' ) . ' ' . benchwren_icon( 'arrow' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'benchwren_single_promises', 35 );

/**
 * Product tabs: "In the box" and "Build-along".
 *
 * @param array $tabs Tabs.
 * @return array
 */
function benchwren_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$meta = benchwren_kit_meta( $product->get_id() );
	if ( $meta['in_box'] || $meta['tools'] || $meta['size'] ) {
		$tabs['bw_box'] = array(
			'title'    => __( 'In the box', 'benchwren' ),
			'priority' => 15,
			'callback' => 'benchwren_tab_in_box',
		);
	}
	$tabs['bw_help'] = array(
		'title'    => __( 'Build-along & help', 'benchwren' ),
		'priority' => 25,
		'callback' => 'benchwren_tab_help',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'benchwren_product_tabs' );

/**
 * "In the box" tab.
 */
function benchwren_tab_in_box() {
	global $product;
	$meta = benchwren_kit_meta( $product->get_id() );
	echo '<div class="tab-grid">';
	if ( $meta['in_box'] ) {
		echo '<div><h2>' . esc_html__( 'What is in the box', 'benchwren' ) . '</h2><ul class="check-list">';
		foreach ( $meta['in_box'] as $line ) {
			echo '<li>' . benchwren_icon( 'check' ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul></div>';
	}
	echo '<div>';
	if ( $meta['tools'] ) {
		echo '<h2>' . esc_html__( 'You will also need', 'benchwren' ) . '</h2><ul class="dash-list">';
		foreach ( $meta['tools'] as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
	if ( $meta['size'] ) {
		echo '<h2>' . esc_html__( 'Finished size', 'benchwren' ) . '</h2><p>' . esc_html( $meta['size'] ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * "Build-along & help" tab.
 */
function benchwren_tab_help() {
	?>
	<div class="tab-grid">
		<div>
			<h2><?php esc_html_e( 'Build it with us', 'benchwren' ); ?></h2>
			<p><?php esc_html_e( 'Every kit comes with a free seat at a live online build-along. A designer walks through the tricky steps, and you can ask questions on camera or in chat. Prefer company? Join an in-studio bench night.', 'benchwren' ); ?></p>
			<p><a class="button button--ghost" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php benchwren_the_icon( 'calendar' ); ?> <?php esc_html_e( 'See session times', 'benchwren' ); ?></a></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'The bench promise', 'benchwren' ); ?></h2>
			<ul class="check-list">
				<li><?php benchwren_the_icon( 'check' ); ?><?php esc_html_e( 'Missing or broken parts replaced free for the life of the kit.', 'benchwren' ); ?></li>
				<li><?php benchwren_the_icon( 'check' ); ?><?php esc_html_e( 'Stuck on a step? Send a photo and a maker replies within one working day.', 'benchwren' ); ?></li>
				<li><?php benchwren_the_icon( 'check' ); ?><?php esc_html_e( '30-day returns on unopened kits.', 'benchwren' ); ?></li>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Sticky add-to-cart bar on mobile product pages.
 */
function benchwren_sticky_atc() {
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
		<button class="button button--accent" type="button" data-sticky-atc-go><?php echo esc_html( $product->is_type( 'simple' ) ? __( 'Add to cart', 'benchwren' ) : __( 'Choose options', 'benchwren' ) ); ?></button>
	</div>
	<?php
}
add_action( 'wp_footer', 'benchwren_sticky_atc' );

/* ---------------------------------------------------------------------------
 * Cart & checkout
 * ------------------------------------------------------------------------- */

/**
 * Free-shipping progress bar.
 */
function benchwren_free_ship_bar() {
	$threshold = (float) benchwren_opt( 'free_ship' );
	if ( $threshold <= 0 || ! WC()->cart ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = max( 0, $threshold - $subtotal );
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="ship-bar" role="status">';
	if ( $left > 0 ) {
		/* translators: %s: amount left */
		echo '<p>' . benchwren_icon( 'truck' ) . wp_kses_post( sprintf( __( 'You are %s away from free shipping.', 'benchwren' ), '<strong>' . wc_price( $left ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p>' . benchwren_icon( 'check' ) . esc_html__( 'Your order ships free.', 'benchwren' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<span class="ship-bar__track"><span class="ship-bar__fill" style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'benchwren_free_ship_bar' );
add_action( 'woocommerce_before_checkout_form', 'benchwren_free_ship_bar', 5 );

/**
 * Secure checkout note before payment methods.
 */
function benchwren_secure_note() {
	echo '<p class="secure-note">' . benchwren_icon( 'lock' ) . esc_html__( 'Secure, encrypted checkout. We never store your card details.', 'benchwren' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_before_payment', 'benchwren_secure_note' );

/**
 * Empty-cart suggestions.
 */
function benchwren_empty_cart_extras() {
	echo '<div class="empty-cart-extras"><p>' . esc_html__( 'Not sure where to start? Try one of these:', 'benchwren' ) . '</p><div class="chip-row">';
	foreach ( array_slice( benchwren_default_categories(), 0, 5, true ) as $slug => $cat ) {
		echo '<a class="chip" href="' . esc_url( benchwren_category_url( $slug ) ) . '">' . esc_html( $cat[0] ) . '</a>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_cart_is_empty', 'benchwren_empty_cart_extras', 20 );

/**
 * Thank-you page: what happens next.
 *
 * @param int $order_id Order ID.
 */
function benchwren_thankyou_next( $order_id ) {
	if ( ! $order_id ) {
		return;
	}
	?>
	<section class="next-steps">
		<h2><?php esc_html_e( 'What happens next', 'benchwren' ); ?></h2>
		<ol class="steps-row">
			<li><?php benchwren_the_icon( 'box' ); ?><strong><?php esc_html_e( 'We pack it', 'benchwren' ); ?></strong><span><?php esc_html_e( 'Parts are counted and packed within 1–2 working days.', 'benchwren' ); ?></span></li>
			<li><?php benchwren_the_icon( 'truck' ); ?><strong><?php esc_html_e( 'It ships', 'benchwren' ); ?></strong><span><?php esc_html_e( 'You get an email with your tracking link.', 'benchwren' ); ?></span></li>
			<li><?php benchwren_the_icon( 'video' ); ?><strong><?php esc_html_e( 'Book your build-along', 'benchwren' ); ?></strong><span><?php esc_html_e( 'Pick a live session that suits your evening.', 'benchwren' ); ?></span></li>
		</ol>
		<p class="button-row">
			<a class="button button--accent" href="<?php echo esc_url( benchwren_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a build-along', 'benchwren' ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( benchwren_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track this order', 'benchwren' ); ?></a>
		</p>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'benchwren_thankyou_next', 5 );
