<?php
/**
 * WooCommerce integration: layout, filters, cart drawer, free-shipping meter.
 *
 * @package Cairnwild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Drop empty price params ("Any budget" in the kit finder). WooCommerce treats an empty
 * max_price as 0, which would hide every product.
 */
function cairnwild_clean_price_params() {
	foreach ( array( 'min_price', 'max_price' ) as $key ) {
		if ( isset( $_GET[ $key ] ) && '' === trim( (string) wp_unslash( $_GET[ $key ] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			unset( $_GET[ $key ], $_REQUEST[ $key ] );
		}
	}
}
add_action( 'init', 'cairnwild_clean_price_params', 1 );

/* --------------------------------------------------------------------------
 * Layout tweaks
 * ------------------------------------------------------------------------ */
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Products per row on archives (sidebar layout).
 *
 * @return int
 */
function cairnwild_loop_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'cairnwild_loop_columns' );

/**
 * Products per page.
 *
 * @return int
 */
function cairnwild_per_page() {
	return 12;
}
add_filter( 'loop_shop_per_page', 'cairnwild_per_page' );

/**
 * Related products: 4 across.
 *
 * @param array $args Args.
 * @return array
 */
function cairnwild_related_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'cairnwild_related_args' );

/**
 * Sale badge copy.
 *
 * @return string
 */
function cairnwild_sale_flash() {
	return '<span class="onsale">' . esc_html__( 'Deal', 'cairnwild' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'cairnwild_sale_flash' );

/**
 * Breadcrumb styling.
 *
 * @param array $defaults Defaults.
 * @return array
 */
function cairnwild_breadcrumb_defaults( $defaults ) {
	$defaults['delimiter'] = '<span aria-hidden="true"> / </span>';
	$defaults['home']      = __( 'Home', 'cairnwild' );
	return $defaults;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'cairnwild_breadcrumb_defaults' );

/* --------------------------------------------------------------------------
 * Availability filters (?availability=in-stock|on-sale)
 * ------------------------------------------------------------------------ */

/**
 * Apply custom quick filters to the main product query.
 *
 * Price (?min_price / ?max_price) and rating (?rating_filter) are handled by WooCommerce core.
 *
 * @param WP_Query $q Query.
 */
function cairnwild_product_query( $q ) {
	$availability = isset( $_GET['availability'] ) ? sanitize_key( wp_unslash( $_GET['availability'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'in-stock' === $availability ) {
		$meta   = (array) $q->get( 'meta_query' );
		$meta[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
		$q->set( 'meta_query', $meta );
	} elseif ( 'on-sale' === $availability ) {
		$ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $ids ? array_map( 'absint', $ids ) : array( 0 ) );
	}
}
add_action( 'woocommerce_product_query', 'cairnwild_product_query' );

/**
 * Current archive URL with modified query args (keeps other filters, drops pagination).
 *
 * @param array $args Args to set; null removes a key.
 * @return string
 */
function cairnwild_filter_url( $args ) {
	global $wp;
	$path = preg_replace( '#/page/\d+/?$#', '', $wp->request );
	$base = user_trailingslashit( home_url( $path ) );
	$keep = array( 'min_price', 'max_price', 'rating_filter', 'availability', 'orderby', 's', 'post_type', 'product_cat' );
	$curr = array();
	foreach ( $keep as $key ) {
		if ( isset( $_GET[ $key ] ) && '' !== $_GET[ $key ] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$curr[ $key ] = sanitize_text_field( wp_unslash( $_GET[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
	foreach ( $args as $key => $value ) {
		if ( null === $value ) {
			unset( $curr[ $key ] );
		} else {
			$curr[ $key ] = $value;
		}
	}
	return $curr ? add_query_arg( array_map( 'rawurlencode', $curr ), $base ) : $base;
}

/**
 * Is a GET filter currently set to a value?
 *
 * @param string $key   Key.
 * @param string $value Value.
 * @return bool
 */
function cairnwild_filter_active( $key, $value ) {
	return isset( $_GET[ $key ] ) && (string) $value === (string) wp_unslash( $_GET[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Built-in filter sidebar (shown when the "Shop filters" widget area is empty).
 */
function cairnwild_shop_filters() {
	$current_term = is_product_category() ? get_queried_object() : null;
	?>
	<div class="filter-block">
		<h2><?php esc_html_e( 'Search within', 'cairnwild' ); ?></h2>
		<form class="filter-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="hidden" name="post_type" value="product">
			<?php if ( $current_term ) : ?>
				<input type="hidden" name="product_cat" value="<?php echo esc_attr( $current_term->slug ); ?>">
			<?php endif; ?>
			<label class="screen-reader-text" for="cw-filter-s"><?php esc_html_e( 'Keyword', 'cairnwild' ); ?></label>
			<input id="cw-filter-s" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'e.g. ultralight', 'cairnwild' ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'cairnwild' ); ?>"><?php cairnwild_icon( 'search' ); ?></button>
		</form>
	</div>

	<div class="filter-block">
		<h2><?php esc_html_e( 'Category', 'cairnwild' ); ?></h2>
		<ul>
			<li><a class="filter-link <?php echo is_shop() ? 'is-active' : ''; ?>" href="<?php echo esc_url( cairnwild_shop_url() ); ?>"><span class="label"><?php esc_html_e( 'All gear', 'cairnwild' ); ?></span></a></li>
			<?php
			$terms = get_terms(
				array(
					'taxonomy'   => 'product_cat',
					'parent'     => 0,
					'hide_empty' => true,
					'exclude'    => array( absint( get_option( 'default_product_cat' ) ) ),
				)
			);
			if ( ! is_wp_error( $terms ) ) {
				foreach ( $terms as $term ) {
					$active = $current_term && ( $current_term->term_id === $term->term_id || term_is_ancestor_of( $term, $current_term, 'product_cat' ) );
					printf(
						'<li><a class="filter-link %s" href="%s"><span class="label">%s</span><small>%d</small></a></li>',
						$active ? 'is-active' : '',
						esc_url( get_term_link( $term ) ),
						esc_html( $term->name ),
						absint( $term->count )
					);
				}
			}
			?>
		</ul>
	</div>

	<div class="filter-block">
		<h2><?php esc_html_e( 'Price', 'cairnwild' ); ?></h2>
		<ul>
			<?php
			$ranges = array(
				array( 0, 50, __( 'Under $50', 'cairnwild' ) ),
				array( 50, 150, __( '$50 – $150', 'cairnwild' ) ),
				array( 150, 300, __( '$150 – $300', 'cairnwild' ) ),
				array( 300, 5000, __( '$300 & up', 'cairnwild' ) ),
			);
			foreach ( $ranges as $r ) {
				$active = cairnwild_filter_active( 'min_price', $r[0] ) && cairnwild_filter_active( 'max_price', $r[1] );
				$url    = $active ? cairnwild_filter_url( array( 'min_price' => null, 'max_price' => null ) ) : cairnwild_filter_url( array( 'min_price' => (string) $r[0], 'max_price' => (string) $r[1] ) );
				printf( '<li><a class="filter-link %s" href="%s" rel="nofollow"><span class="label"><span class="box">%s</span>%s</span></a></li>', $active ? 'is-active' : '', esc_url( $url ), $active ? cairnwild_get_icon( 'check' ) : '', esc_html( $r[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</ul>
	</div>

	<div class="filter-block">
		<h2><?php esc_html_e( 'Rating & availability', 'cairnwild' ); ?></h2>
		<ul>
			<?php
			$toggles = array(
				array( 'rating_filter', '4,5', __( '4★ & up', 'cairnwild' ) ),
				array( 'availability', 'in-stock', __( 'In stock, ships today', 'cairnwild' ) ),
				array( 'availability', 'on-sale', __( 'Deals', 'cairnwild' ) ),
			);
			foreach ( $toggles as $t ) {
				$active = cairnwild_filter_active( $t[0], $t[1] );
				$url    = cairnwild_filter_url( array( $t[0] => $active ? null : $t[1] ) );
				printf( '<li><a class="filter-link %s" href="%s" rel="nofollow"><span class="label"><span class="box">%s</span>%s</span></a></li>', $active ? 'is-active' : '', esc_url( $url ), $active ? cairnwild_get_icon( 'check' ) : '', esc_html( $t[2] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</ul>
		<?php
		$any = false;
		foreach ( array( 'min_price', 'max_price', 'rating_filter', 'availability' ) as $k ) {
			$any = $any || isset( $_GET[ $k ] ); // phpcs:ignore WordPress.Security.NonceVerification
		}
		if ( $any ) {
			printf( '<a class="filter-clear" href="%s">%s</a>', esc_url( cairnwild_filter_url( array( 'min_price' => null, 'max_price' => null, 'rating_filter' => null, 'availability' => null ) ) ), esc_html__( 'Clear all filters', 'cairnwild' ) );
		}
		?>
	</div>

	<div class="filter-block">
		<h2><?php esc_html_e( 'Not sure?', 'cairnwild' ); ?></h2>
		<p class="muted" style="font-size:.9rem;margin:0 0 10px"><?php esc_html_e( 'Line up to four items side by side, or rent before you commit.', 'cairnwild' ); ?></p>
		<a class="text-link" href="<?php echo esc_url( cairnwild_page_link( 'compare' ) ); ?>"><?php esc_html_e( 'Compare gear', 'cairnwild' ); ?> <?php cairnwild_icon( 'arrow' ); ?></a>
	</div>
	<?php
}

/* --------------------------------------------------------------------------
 * Free-shipping meter + cart fragments
 * ------------------------------------------------------------------------ */

/**
 * Free-shipping progress meter markup.
 *
 * @return string
 */
function cairnwild_ship_meter() {
	$threshold = (float) cairnwild_opt( 'free_ship' );
	if ( $threshold <= 0 || ! WC()->cart ) {
		return '<div class="cw-ship-meter" hidden></div>';
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = max( 0, $threshold - $subtotal );
	$pct      = min( 100, $threshold ? ( $subtotal / $threshold ) * 100 : 100 );
	if ( $left > 0 ) {
		/* translators: %s: amount remaining */
		$msg = sprintf( __( 'You are %s away from free shipping.', 'cairnwild' ), '<strong>' . wc_price( $left ) . '</strong>' );
	} else {
		$msg = __( 'Nice! Your order ships free.', 'cairnwild' );
	}
	return '<div class="cw-ship-meter' . ( $left > 0 ? '' : ' is-complete' ) . '"><p>' . cairnwild_get_icon( 'truck' ) . '<span>' . wp_kses_post( $msg ) . '</span></p><div class="cw-ship-meter__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="' . esc_attr( round( $pct ) ) . '"><div class="cw-ship-meter__fill" style="width:' . esc_attr( round( $pct, 1 ) ) . '%"></div></div></div>';
}

/**
 * Show the meter on cart + checkout.
 */
function cairnwild_ship_meter_output() {
	echo cairnwild_ship_meter(); // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_before_cart', 'cairnwild_ship_meter_output', 5 );
add_action( 'woocommerce_before_checkout_form', 'cairnwild_ship_meter_output', 5 );

/**
 * AJAX cart fragments: header count + meter.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function cairnwild_cart_fragments( $fragments ) {
	$count                    = cairnwild_cart_count();
	$fragments['.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . esc_html( $count ) . '</span>';
	$fragments['.cw-drawer .cw-ship-meter'] = cairnwild_ship_meter();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'cairnwild_cart_fragments' );

/* --------------------------------------------------------------------------
 * Product page + checkout touches
 * ------------------------------------------------------------------------ */

/**
 * Purchase perks under add-to-cart.
 */
function cairnwild_buy_perks() {
	$threshold = (float) cairnwild_opt( 'free_ship' );
	echo '<ul class="buy-perks">';
	if ( $threshold > 0 ) {
		/* translators: %s: free shipping threshold */
		echo '<li>' . cairnwild_get_icon( 'truck' ) . wp_kses_post( sprintf( __( 'Free shipping over %s, same-day dispatch before 2 pm', 'cairnwild' ), wc_price( $threshold ) ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<li>' . cairnwild_get_icon( 'return' ) . esc_html__( '60-day trail-tested returns, even if you used it', 'cairnwild' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<li>' . cairnwild_get_icon( 'repair' ) . esc_html__( 'Lifetime repair help from our gear workshop', 'cairnwild' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</ul>';
}
add_action( 'woocommerce_after_add_to_cart_form', 'cairnwild_buy_perks', 30 );

/**
 * Cart → Checkout → Done progress steps.
 */
function cairnwild_checkout_steps() {
	$step = is_cart() ? 1 : ( is_order_received_page() ? 3 : 2 );
	$list = array( 1 => __( 'Cart', 'cairnwild' ), 2 => __( 'Checkout', 'cairnwild' ), 3 => __( 'Confirmation', 'cairnwild' ) );
	echo '<ol class="checkout-steps" aria-label="' . esc_attr__( 'Checkout progress', 'cairnwild' ) . '">';
	foreach ( $list as $n => $label ) {
		$class = $n < $step ? 'is-done' : ( $n === $step ? 'is-current' : '' );
		printf( '<li class="%s"%s><span>%d</span>%s</li>', esc_attr( $class ), $n === $step ? ' aria-current="step"' : '', absint( $n ), esc_html( $label ) );
	}
	echo '</ol>';
}

/**
 * Secure checkout reassurance.
 */
function cairnwild_secure_note() {
	echo '<p class="secure-note">' . cairnwild_get_icon( 'lock' ) . esc_html__( 'Secure, encrypted checkout. We never store your card details.', 'cairnwild' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_after_submit', 'cairnwild_secure_note' );
