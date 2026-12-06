<?php
/**
 * WooCommerce integration: wrappers, catalogue filters, product page extras, cart & checkout touches.
 *
 * @package Fretkeep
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
function fretkeep_wc_breadcrumb_defaults() {
	return array(
		'delimiter'   => '<span class="sep" aria-hidden="true">/</span>',
		'wrap_before' => '<nav class="breadcrumbs woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'fretkeep' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'fretkeep' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'fretkeep_wc_breadcrumb_defaults' );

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
		return '<span class="badge badge--sale">' . esc_html__( 'On sale', 'fretkeep' ) . '</span>';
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
function fretkeep_cart_fragment( $fragments ) {
	$count = fretkeep_cart_count();
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . ( $count ? esc_html( $count ) : '' ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'fretkeep_cart_fragment' );

/* ---------------------------------------------------------------------------
 * Catalogue filtering (instrument, type, price bucket, handmade, club, engraving, in stock)
 * Price (?min_price / ?max_price) and rating (?rating_filter) are native WooCommerce.
 * ------------------------------------------------------------------------- */

/**
 * Types offered in the shop filter.
 *
 * @return array slug => label
 */
function fretkeep_filter_kinds() {
	return array_diff_key( fretkeep_kinds(), array( 'bundle' => true ) );
}

/**
 * Price buckets (store currency).
 *
 * @return array slug => [label, min, max]
 */
function fretkeep_price_buckets() {
	$fmt = static function ( $n ) {
		return wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) );
	};
	return apply_filters(
		'fretkeep_price_buckets',
		array(
			'under-10' => array( sprintf( /* translators: %s: amount */ __( 'Under %s', 'fretkeep' ), $fmt( 10 ) ), 0, 9.99 ),
			'10-25'    => array( $fmt( 10 ) . ' – ' . $fmt( 25 ), 10, 25 ),
			'25-60'    => array( $fmt( 25 ) . ' – ' . $fmt( 60 ), 25.01, 60 ),
			'60-plus'  => array( sprintf( /* translators: %s: amount */ __( '%s and up', 'fretkeep' ), $fmt( 60 ) ), 60.01, 999999 ),
		)
	);
}

/**
 * Selected values for a GET filter (comma lists or arrays).
 *
 * @param string $key Param.
 * @return array
 */
function fretkeep_filter_values( $key ) {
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
function fretkeep_product_query( $q ) {
	$tax_query  = is_array( $q->get( 'tax_query' ) ) ? $q->get( 'tax_query' ) : array();
	$meta_query = is_array( $q->get( 'meta_query' ) ) ? $q->get( 'meta_query' ) : array();

	$instruments = array_values( array_intersect( fretkeep_filter_values( 'instrument' ), array_keys( fretkeep_instruments() ) ) );
	if ( $instruments && taxonomy_exists( 'fk_instrument' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'fk_instrument',
			'field'    => 'slug',
			'terms'    => $instruments,
		);
	}

	$kinds = array_values( array_intersect( fretkeep_filter_values( 'kind' ), array_keys( fretkeep_kinds() ) ) );
	if ( $kinds ) {
		$meta_query[] = array(
			'key'     => '_fk_kind',
			'value'   => $kinds,
			'compare' => 'IN',
		);
	}

	$prices = fretkeep_price_buckets();
	$price  = fretkeep_filter_values( 'price' );
	if ( $price && isset( $prices[ $price[0] ] ) ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => array( $prices[ $price[0] ][1], $prices[ $price[0] ][2] ),
			'type'    => 'DECIMAL(10,2)',
			'compare' => 'BETWEEN',
		);
	}

	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['maker'] ) ) {
		$meta_query[] = array(
			'key'     => '_fk_maker',
			'value'   => '',
			'compare' => '!=',
		);
	}
	if ( ! empty( $_GET['club'] ) ) {
		$meta_query[] = array(
			'key'   => '_fk_club',
			'value' => 'yes',
		);
	}
	if ( ! empty( $_GET['custom'] ) ) {
		$meta_query[] = array(
			'key'   => '_fk_custom',
			'value' => 'yes',
		);
	}
	if ( ! empty( $_GET['in_stock'] ) ) {
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
	}
	// phpcs:enable

	$q->set( 'tax_query', $tax_query );
	$q->set( 'meta_query', $meta_query );
}
add_action( 'woocommerce_product_query', 'fretkeep_product_query' );

/**
 * Active filter chips data: [label, remove URL].
 *
 * @return array
 */
function fretkeep_active_filters() {
	$chips = array();
	$lists = array(
		'instrument' => array_map(
			static function ( $i ) {
				return $i[0];
			},
			fretkeep_instruments()
		),
		'kind'       => fretkeep_kinds(),
	);
	foreach ( $lists as $param => $labels ) {
		foreach ( fretkeep_filter_values( $param ) as $v ) {
			if ( isset( $labels[ $v ] ) ) {
				$rest    = array_diff( fretkeep_filter_values( $param ), array( $v ) );
				$chips[] = array( $labels[ $v ], $rest ? add_query_arg( $param, implode( ',', $rest ) ) : remove_query_arg( $param ) );
			}
		}
	}
	$prices = fretkeep_price_buckets();
	foreach ( array_slice( fretkeep_filter_values( 'price' ), 0, 1 ) as $p ) {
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
	$flags = array(
		'rating_filter' => __( '4★ and up', 'fretkeep' ),
		'maker'         => __( 'Handmade by independent makers', 'fretkeep' ),
		'club'          => __( 'In the Restring Club', 'fretkeep' ),
		'custom'        => __( 'Can be engraved', 'fretkeep' ),
		'in_stock'      => __( 'In stock', 'fretkeep' ),
	);
	foreach ( $flags as $param => $label ) {
		if ( ! empty( $_GET[ $param ] ) ) {
			$chips[] = array( $label, remove_query_arg( $param ) );
		}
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
function fretkeep_product_image_fallback( $image, $product ) {
	if ( doing_action( 'woocommerce_email_order_details' ) || ! $product instanceof WC_Product || $product->get_image_id() ) {
		return $image;
	}
	$parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	if ( $product->get_parent_id() && get_post_thumbnail_id( $parent_id ) ) {
		return $image;
	}
	return '<span class="product-art">' . fretkeep_art( fretkeep_product_art_key( $parent_id ), $product->get_name(), '', fretkeep_product_tint( $parent_id ) ) . '</span>';
}
add_filter( 'woocommerce_product_get_image', 'fretkeep_product_image_fallback', 10, 2 );

/**
 * Single product gallery fallback.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment ID.
 * @return string
 */
function fretkeep_single_image_fallback( $html, $thumbnail_id ) {
	if ( $thumbnail_id ) {
		return $html;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}
	return '<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder product-art product-art--single">' . fretkeep_art( fretkeep_product_art_key( $product->get_id() ), $product->get_name(), '', fretkeep_product_tint( $product->get_id() ) ) . '</div>';
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'fretkeep_single_image_fallback', 10, 2 );

/* ---------------------------------------------------------------------------
 * Product cards
 * ------------------------------------------------------------------------- */

/**
 * Card spec line: headline spec, plus how many gauges or sizes there are.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function fretkeep_card_meta( $product ) {
	$meta  = fretkeep_item_meta( $product->get_id() );
	$parts = array();
	if ( $meta['spec'] ) {
		$parts[] = esc_html( $meta['spec'] );
	}
	if ( count( $meta['choices'] ) > 1 && $meta['choice_label'] ) {
		/* translators: 1: count, 2: choice name such as gauges */
		$parts[] = esc_html( sprintf( __( '%1$d %2$s options', 'fretkeep' ), count( $meta['choices'] ), strtolower( $meta['choice_label'] ) ) );
	}
	if ( $meta['maker'] ) {
		/* translators: %s: maker name */
		$parts[] = fretkeep_icon( 'hand' ) . esc_html( sprintf( __( 'Made by %s', 'fretkeep' ), $meta['maker'] ) );
	}
	return $parts ? '<ul class="card-meta"><li>' . implode( '</li><li>', $parts ) . '</li></ul>' : '';
}

/**
 * Card badges: custom badge + Restring Club tag.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function fretkeep_card_badges( $product_id ) {
	$meta = fretkeep_item_meta( $product_id );
	$out  = '';
	if ( $meta['badge'] ) {
		$out .= '<span class="badge badge--accent">' . esc_html( $meta['badge'] ) . '</span>';
	}
	if ( $meta['club'] && function_exists( 'fretkeep_core_club_discount' ) && fretkeep_core_club_discount() > 0 ) {
		/* translators: %s: discount percent */
		$out .= '<span class="badge badge--club">' . esc_html( sprintf( __( 'Club %s%% off', 'fretkeep' ), number_format_i18n( fretkeep_core_club_discount() ) ) ) . '</span>';
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * Single product
 * ------------------------------------------------------------------------- */

/**
 * Category and instrument links above the title.
 */
function fretkeep_single_context() {
	global $product;
	$meta  = fretkeep_item_meta( $product->get_id() );
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$links = array();
	if ( $cat ) {
		$links[] = '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	if ( $meta['instruments'] && count( $meta['instruments'] ) < 4 ) {
		foreach ( $meta['instruments'] as $slug => $name ) {
			$links[] = '<a href="' . esc_url( fretkeep_instrument_url( $slug ) ) . '">' . esc_html( $name ) . '</a>';
		}
	}
	if ( $links ) {
		echo '<p class="product-context">' . implode( ' <span aria-hidden="true">/</span> ', $links ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_single_product_summary', 'fretkeep_single_context', 4 );

/**
 * Spec sheet under the short description: printed like the back of a string packet.
 */
function fretkeep_single_stats() {
	global $product;
	$meta  = fretkeep_item_meta( $product->get_id() );
	$stats = array();
	if ( $meta['kind_label'] ) {
		$stats[] = array( __( 'Type', 'fretkeep' ), $meta['kind_label'] );
	}
	if ( $meta['spec'] ) {
		$stats[] = array( __( 'Spec', 'fretkeep' ), $meta['spec'] );
	}
	if ( $meta['instrument'] ) {
		$stats[] = array( __( 'Made for', 'fretkeep' ), $meta['instrument'] );
	}
	if ( $meta['choices'] && $meta['choice_label'] ) {
		$stats[] = array( $meta['choice_label'], implode( ', ', $meta['choices'] ) );
	}
	if ( $meta['maker'] ) {
		$stats[] = array( __( 'Made by', 'fretkeep' ), $meta['maker'] );
	}
	if ( ! $stats ) {
		return;
	}
	echo '<dl class="spec-sheet">';
	foreach ( $stats as $s ) {
		echo '<div><dt>' . esc_html( $s[0] ) . '</dt><dd>' . esc_html( $s[1] ) . '</dd></div>';
	}
	echo '</dl>';
}
add_action( 'woocommerce_single_product_summary', 'fretkeep_single_stats', 25 );

/**
 * Promises under the add-to-cart button.
 */
function fretkeep_single_promises() {
	global $product;
	$threshold = (int) fretkeep_opt( 'free_ship' );
	$meta      = fretkeep_item_meta( $product->get_id() );
	$items     = array(
		array( 'refresh', __( '60-day returns, even on opened string sets', 'fretkeep' ) ),
	);
	if ( $threshold ) {
		/* translators: %s: amount */
		array_unshift( $items, array( 'truck', sprintf( __( 'Free tracked shipping over %s', 'fretkeep' ), wp_strip_all_tags( wc_price( $threshold, array( 'decimals' => 0 ) ) ) ) ) );
	}
	if ( $meta['custom'] ) {
		$items[] = array( 'pen', __( 'Engraved or stamped by hand, ships in 3 working days', 'fretkeep' ) );
	}
	if ( 'strap' === $meta['kind'] && $meta['maker'] ) {
		$items[] = array( 'wrench', __( 'Free strap repairs for life', 'fretkeep' ) );
	}
	if ( 'cable' === $meta['kind'] ) {
		$items[] = array( 'shield', __( 'Lifetime guarantee: if it crackles, we replace it', 'fretkeep' ) );
	}
	if ( 'strings' === $meta['kind'] ) {
		$items[] = array( 'recycle', __( 'Post your old strings back and we recycle them', 'fretkeep' ) );
	}
	echo '<ul class="promise-list">';
	foreach ( $items as $item ) {
		echo '<li>' . fretkeep_icon( $item[0] ) . '<span>' . esc_html( $item[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
	echo '<p class="single-help">' . fretkeep_icon( 'video' ) . '<a href="' . esc_url( add_query_arg( 'service', 'consult', fretkeep_page_url( 'booking' ) ) ) . '">' . esc_html__( 'Not sure which gauge or size? Book a free 15-minute video consult', 'fretkeep' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'fretkeep_single_promises', 35 );

/**
 * Product tabs: "Materials & features" and "Fit & returns".
 *
 * @param array $tabs Tabs.
 * @return array
 */
function fretkeep_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$meta = fretkeep_item_meta( $product->get_id() );
	if ( $meta['materials'] || $meta['features'] ) {
		$tabs['fk_inside'] = array(
			'title'    => __( 'Materials & features', 'fretkeep' ),
			'priority' => 15,
			'callback' => 'fretkeep_tab_inside',
		);
	}
	$tabs['fk_fit'] = array(
		'title'    => 'strings' === $meta['kind'] ? __( 'Choosing a gauge', 'fretkeep' ) : __( 'Fit & returns', 'fretkeep' ),
		'priority' => 25,
		'callback' => 'fretkeep_tab_fit',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'fretkeep_product_tabs' );

/**
 * "Materials & features" tab.
 */
function fretkeep_tab_inside() {
	global $product;
	$meta = fretkeep_item_meta( $product->get_id() );
	echo '<div class="tab-grid">';
	if ( $meta['features'] ) {
		echo '<div><h2>' . esc_html__( 'Features', 'fretkeep' ) . '</h2><ul class="check-list">';
		foreach ( $meta['features'] as $line ) {
			echo '<li>' . fretkeep_icon( 'check' ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul></div>';
	}
	if ( $meta['materials'] ) {
		echo '<div><h2>' . esc_html__( 'Materials and specs', 'fretkeep' ) . '</h2><ul class="dash-list">';
		foreach ( $meta['materials'] as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
		if ( $meta['maker'] ) {
			/* translators: %s: maker name */
			echo '<p>' . esc_html( sprintf( __( 'Made by hand by %s. We buy directly from the workshop, and they set their own price.', 'fretkeep' ), $meta['maker'] ) ) . '</p>';
		}
		echo '</div>';
	}
	echo '</div>';
}

/**
 * "Choosing a gauge" / "Fit & returns" tab.
 */
function fretkeep_tab_fit() {
	global $product;
	$meta = fretkeep_item_meta( $product->get_id() );
	?>
	<div class="tab-grid">
		<div>
			<?php if ( 'strings' === $meta['kind'] ) : ?>
				<h2><?php esc_html_e( 'Which gauge?', 'fretkeep' ); ?></h2>
				<ul class="dash-list">
					<li><?php esc_html_e( 'Stay with the gauge you have now unless something bothers you. A new gauge can change how the guitar plays.', 'fretkeep' ); ?></li>
					<li><?php esc_html_e( 'Lighter: easier bends and chords, a little thinner in tone.', 'fretkeep' ); ?></li>
					<li><?php esc_html_e( 'Heavier: fuller tone and steadier tuning, more finger effort.', 'fretkeep' ); ?></li>
					<li><?php esc_html_e( 'Jumping more than one step? A quick setup keeps the action and intonation right.', 'fretkeep' ); ?></li>
				</ul>
			<?php else : ?>
				<h2><?php esc_html_e( 'Will it fit?', 'fretkeep' ); ?></h2>
				<?php if ( $meta['instrument'] ) : ?>
					<?php /* translators: %s: instruments */ ?>
					<p><?php echo esc_html( sprintf( __( 'Made for: %s.', 'fretkeep' ), $meta['instrument'] ) ); ?></p>
				<?php endif; ?>
				<?php if ( $meta['choices'] ) : ?>
					<p><?php esc_html_e( 'Pick the option that matches your instrument above. If you choose the wrong one, we swap it free within 60 days.', 'fretkeep' ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
			<p><a class="button button--ghost" href="<?php echo esc_url( add_query_arg( 'service', 'consult', fretkeep_page_url( 'booking' ) ) ); ?>"><?php esc_html_e( 'Ask the Setup Bench', 'fretkeep' ); ?></a></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'The Fretkeep promise', 'fretkeep' ); ?></h2>
			<ul class="check-list">
				<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'Return anything within 60 days, including opened string sets.', 'fretkeep' ); ?></li>
				<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'Wrong gauge or size? We swap it free.', 'fretkeep' ); ?></li>
				<li><?php fretkeep_the_icon( 'check' ); ?><?php esc_html_e( 'Cables guaranteed for life, straps repaired for life.', 'fretkeep' ); ?></li>
			</ul>
			<p><a class="text-link" href="<?php echo esc_url( fretkeep_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the full promise', 'fretkeep' ); ?></a></p>
		</div>
	</div>
	<?php
}

/**
 * Sticky add-to-cart bar on mobile product pages.
 */
function fretkeep_sticky_atc() {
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
		<button class="button button--accent" type="button" data-sticky-atc-go><?php echo esc_html( $product->is_type( 'simple' ) ? __( 'Add to cart', 'fretkeep' ) : __( 'Choose options', 'fretkeep' ) ); ?></button>
	</div>
	<?php
}
add_action( 'wp_footer', 'fretkeep_sticky_atc' );

/* ---------------------------------------------------------------------------
 * Cart & checkout
 * ------------------------------------------------------------------------- */

/**
 * Free-shipping progress bar.
 */
function fretkeep_free_ship_bar() {
	$threshold = (float) fretkeep_opt( 'free_ship' );
	if ( $threshold <= 0 || ! WC()->cart ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = max( 0, $threshold - $subtotal );
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="ship-bar" role="status">';
	if ( $left > 0 ) {
		/* translators: %s: amount left */
		echo '<p>' . fretkeep_icon( 'truck' ) . wp_kses_post( sprintf( __( 'Add %s more for free tracked shipping.', 'fretkeep' ), '<strong>' . wc_price( $left ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p>' . fretkeep_icon( 'check' ) . esc_html__( 'Your order ships free.', 'fretkeep' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<span class="ship-bar__track"><span class="ship-bar__fill" style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'fretkeep_free_ship_bar' );
add_action( 'woocommerce_before_checkout_form', 'fretkeep_free_ship_bar', 5 );

/**
 * Secure checkout note before payment methods.
 */
function fretkeep_secure_note() {
	echo '<p class="secure-note">' . fretkeep_icon( 'lock' ) . esc_html__( 'Secure, encrypted checkout. We never store your card details.', 'fretkeep' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_before_payment', 'fretkeep_secure_note' );

/**
 * Empty-cart suggestions.
 */
function fretkeep_empty_cart_extras() {
	echo '<div class="empty-cart-extras"><p>' . esc_html__( 'Your cart is empty. Most players start with strings and picks:', 'fretkeep' ) . '</p><div class="chip-row">';
	foreach ( array_slice( fretkeep_default_categories(), 0, 5, true ) as $slug => $cat ) {
		echo '<a class="chip" href="' . esc_url( fretkeep_category_url( $slug ) ) . '">' . esc_html( $cat[0] ) . '</a>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_cart_is_empty', 'fretkeep_empty_cart_extras', 20 );

/**
 * Thank-you page: what happens next.
 *
 * @param int $order_id Order ID.
 */
function fretkeep_thankyou_next( $order_id ) {
	if ( ! $order_id ) {
		return;
	}
	?>
	<section class="next-steps">
		<h2><?php esc_html_e( 'What happens next', 'fretkeep' ); ?></h2>
		<ol class="steps-row">
			<li><?php fretkeep_the_icon( 'box' ); ?><strong><?php esc_html_e( 'We pack it', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'Most orders leave within 1 working day. Engraved items take 3.', 'fretkeep' ); ?></span></li>
			<li><?php fretkeep_the_icon( 'truck' ); ?><strong><?php esc_html_e( 'It ships', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'You get an email with your tracking link.', 'fretkeep' ); ?></span></li>
			<li><?php fretkeep_the_icon( 'note' ); ?><strong><?php esc_html_e( 'You play', 'fretkeep' ); ?></strong><span><?php esc_html_e( 'Wrong gauge or size? Reply to your order email for a free swap.', 'fretkeep' ); ?></span></li>
		</ol>
		<p class="button-row">
			<a class="button button--ghost" href="<?php echo esc_url( fretkeep_page_url( 'track' ) ); ?>"><?php esc_html_e( 'Track this order', 'fretkeep' ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( fretkeep_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a setup', 'fretkeep' ); ?></a>
		</p>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'fretkeep_thankyou_next', 5 );
