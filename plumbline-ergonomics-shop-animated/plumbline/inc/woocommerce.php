<?php
/**
 * WooCommerce integration.
 *
 * @package Plumbline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Wrappers, defaults and housekeeping
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found', 10 );

/**
 * Open wrapper (single product only; the archive template has its own layout).
 */
function plumbline_wc_wrapper_start() {
	if ( is_product() ) {
		echo '<div class="container single-product-wrap">';
		woocommerce_breadcrumb();
	} else {
		echo '<div class="shop-archive">';
	}
}
add_action( 'woocommerce_before_main_content', 'plumbline_wc_wrapper_start', 10 );

/**
 * Close wrapper.
 */
function plumbline_wc_wrapper_end() {
	echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'plumbline_wc_wrapper_end', 10 );

/**
 * Breadcrumb separators.
 *
 * @param array $args Args.
 * @return array
 */
function plumbline_wc_breadcrumb_args( $args ) {
	$args['delimiter'] = ' <span aria-hidden="true">/</span> ';
	return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'plumbline_wc_breadcrumb_args' );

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

/**
 * Sale badge with percentage.
 *
 * @param string     $html    HTML.
 * @param WP_Post    $post    Post.
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_sale_flash( $html, $post, $product ) {
	return '<span class="onsale badge badge--sale">' . esc_html( plumbline_sale_label( $product ) ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'plumbline_sale_flash', 10, 3 );

/**
 * "Save 15%" label.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_sale_label( $product ) {
	if ( $product->is_type( 'simple' ) && $product->get_regular_price() && $product->get_sale_price() ) {
		$pct = round( 100 - ( (float) $product->get_sale_price() / (float) $product->get_regular_price() * 100 ) );
		/* translators: %d: percent */
		return sprintf( __( 'Save %d%%', 'plumbline' ), $pct );
	}
	return __( 'Sale', 'plumbline' );
}

/* -------------------------------------------------------------------------
 * Product helpers
 * ---------------------------------------------------------------------- */

/**
 * Illustration key for a product without photography.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_product_illustration_key( $product ) {
	$key = get_post_meta( $product->get_id(), '_pl_illustration', true );
	if ( $key ) {
		return $key;
	}
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return plumbline_illustration_for_category( $terms[0]->slug );
	}
	return 'chair';
}

/**
 * Background variant for illustration frames.
 *
 * @param string $key Illustration.
 * @return string
 */
function plumbline_frame_variant( $key ) {
	$map = array(
		'chair'    => 'brass',
		'desk'     => 'cobalt',
		'arm'      => 'sage',
		'keyboard' => 'cobalt',
		'mouse'    => 'clay',
		'footrest' => 'clay',
		'lamp'     => 'cobalt',
		'stand'    => 'sage',
		'cushion'  => 'brass',
		'mat'      => 'cobalt',
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : 'brass';
}

/**
 * Illustration frame markup for a product.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_product_illustration( $product ) {
	$key = plumbline_product_illustration_key( $product );
	return '<div class="illustration-frame illustration-frame--' . esc_attr( plumbline_frame_variant( $key ) ) . '">' . plumbline_illustration( $key, $product->get_name() ) . '</div>';
}

/**
 * Product media (photo or illustration).
 *
 * @param WC_Product $product Product.
 * @param string     $size    Image size.
 * @return string
 */
function plumbline_product_media( $product, $size = 'woocommerce_thumbnail' ) {
	if ( $product->get_image_id() ) {
		return $product->get_image( $size, array( 'loading' => 'lazy' ) );
	}
	return plumbline_product_illustration( $product );
}

/**
 * Fit range [min, max] in cm, or null.
 *
 * @param WC_Product $product Product.
 * @return array|null
 */
function plumbline_product_fit( $product ) {
	$min = (int) get_post_meta( $product->get_id(), '_pl_fit_min_cm', true );
	$max = (int) get_post_meta( $product->get_id(), '_pl_fit_max_cm', true );
	return ( $min && $max && $max > $min ) ? array( $min, $max ) : null;
}

/**
 * One-line fit/size summary for cards.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_product_fit_text( $product ) {
	$fit = plumbline_product_fit( $product );
	if ( $fit ) {
		/* translators: 1: min cm, 2: max cm */
		return sprintf( __( 'Fits people %1$d–%2$d cm', 'plumbline' ), $fit[0], $fit[1] );
	}
	$range = get_post_meta( $product->get_id(), '_pl_height_range', true );
	if ( $range ) {
		/* translators: %s: range */
		return sprintf( __( 'Adjusts %s', 'plumbline' ), $range );
	}
	$best = get_post_meta( $product->get_id(), '_pl_best_for', true );
	return $best ? $best : '';
}

/**
 * Render a product card (used by the shop loop and the home page).
 *
 * @param WC_Product $product Product.
 */
function plumbline_product_card( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$previous           = isset( $GLOBALS['product'] ) ? $GLOBALS['product'] : null;
	$GLOBALS['product'] = $product; // Needed by woocommerce_template_loop_add_to_cart().

	$id     = $product->get_id();
	$terms  = get_the_terms( $id, 'product_cat' );
	$cat    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	$rating = (float) $product->get_average_rating();
	$count  = (int) $product->get_review_count();
	$fit    = plumbline_product_fit_text( $product );
	$badge  = get_post_meta( $id, '_pl_badge', true );
	?>
	<article class="product-card">
		<a class="product-card__media" href="<?php echo esc_url( $product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true" style="view-transition-name:pl-p-<?php echo esc_attr( $id ); ?>">
			<?php echo plumbline_product_media( $product ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
		<div class="product-card__badges">
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="badge badge--sale"><?php echo esc_html( plumbline_sale_label( $product ) ); ?></span>
			<?php endif; ?>
			<?php if ( $badge ) : ?>
				<span class="badge"><?php echo esc_html( $badge ); ?></span>
			<?php elseif ( $product->is_featured() ) : ?>
				<span class="badge"><?php esc_html_e( 'Bestseller', 'plumbline' ); ?></span>
			<?php endif; ?>
			<?php if ( ! $product->is_in_stock() ) : ?>
				<span class="badge badge--brass"><?php esc_html_e( 'Back soon', 'plumbline' ); ?></span>
			<?php endif; ?>
		</div>
		<button type="button" class="compare-toggle" data-compare-id="<?php echo esc_attr( $id ); ?>" aria-pressed="false">
			<span class="box" aria-hidden="true"></span><span class="label"><?php esc_html_e( 'Compare', 'plumbline' ); ?></span>
			<span class="screen-reader-text"><?php echo esc_html( $product->get_name() ); ?></span>
		</button>
		<?php if ( $cat ) : ?>
			<span class="product-card__cat"><?php echo esc_html( $cat ); ?></span>
		<?php endif; ?>
		<h3 class="product-card__title"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<?php if ( $count ) : ?>
			<?php echo plumbline_stars( $rating, $count ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php endif; ?>
		<?php if ( $fit ) : ?>
			<span class="product-card__fit"><?php echo esc_html( $fit ); ?></span>
		<?php endif; ?>
		<div class="product-card__foot">
			<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</article>
	<?php
	$GLOBALS['product'] = $previous;
}

/**
 * Smaller add-to-cart button text.
 *
 * @param string     $text    Text.
 * @param WC_Product $product Product.
 * @return string
 */
function plumbline_loop_add_to_cart_text( $text, $product ) {
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return __( 'Add to cart', 'plumbline' );
	}
	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'plumbline_loop_add_to_cart_text', 10, 2 );

/* -------------------------------------------------------------------------
 * Image fallbacks
 * ---------------------------------------------------------------------- */

/**
 * Single product gallery: replace the grey placeholder with an illustration.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment id.
 * @return string
 */
function plumbline_single_placeholder( $html, $thumbnail_id ) {
	global $product;
	if ( ! $thumbnail_id && $product instanceof WC_Product && ! $product->get_gallery_image_ids() ) {
		return '<div class="woocommerce-product-gallery__image--placeholder">' . plumbline_product_illustration( $product ) . '</div>';
	}
	return $html;
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'plumbline_single_placeholder', 10, 2 );

/**
 * Cart/checkout thumbnails.
 *
 * @param string $thumb    HTML.
 * @param array  $item     Cart item.
 * @return string
 */
function plumbline_cart_thumbnail( $thumb, $item ) {
	if ( isset( $item['data'] ) && $item['data'] instanceof WC_Product && ! $item['data']->get_image_id() ) {
		$parent = $item['data']->get_parent_id() ? wc_get_product( $item['data']->get_parent_id() ) : $item['data'];
		if ( $parent && ! $parent->get_image_id() ) {
			return plumbline_product_illustration( $parent );
		}
	}
	return $thumb;
}
add_filter( 'woocommerce_cart_item_thumbnail', 'plumbline_cart_thumbnail', 10, 2 );

/* -------------------------------------------------------------------------
 * Single product enhancements
 * ---------------------------------------------------------------------- */

/**
 * Fit checker panel (needs _pl_fit_min_cm / _pl_fit_max_cm).
 */
function plumbline_fit_panel() {
	global $product;
	$fit = $product ? plumbline_product_fit( $product ) : null;
	if ( ! $fit ) {
		return;
	}
	$scale_min = 140;
	$scale_max = 210;
	$left      = max( 0, ( $fit[0] - $scale_min ) / ( $scale_max - $scale_min ) * 100 );
	$width     = min( 100 - $left, ( $fit[1] - $fit[0] ) / ( $scale_max - $scale_min ) * 100 );
	?>
	<div class="fit-panel" data-fit-min="<?php echo esc_attr( $fit[0] ); ?>" data-fit-max="<?php echo esc_attr( $fit[1] ); ?>" data-scale-min="<?php echo esc_attr( $scale_min ); ?>" data-scale-max="<?php echo esc_attr( $scale_max ); ?>">
		<div class="fit-panel__head">
			<?php esc_html_e( 'Will it fit me?', 'plumbline' ); ?>
			<span>
			<?php
			/* translators: 1: min, 2: max */
			printf( esc_html__( 'Designed for %1$d–%2$d cm', 'plumbline' ), (int) $fit[0], (int) $fit[1] );
			?>
			</span>
		</div>
		<div class="fit-scale" aria-hidden="true">
			<span class="fit-scale__range" style="left:<?php echo esc_attr( round( $left, 2 ) ); ?>%;width:<?php echo esc_attr( round( $width, 2 ) ); ?>%"></span>
			<span class="fit-scale__you" hidden></span>
		</div>
		<div class="fit-scale-labels" aria-hidden="true"><span><?php echo esc_html( $scale_min ); ?> cm</span><span><?php echo esc_html( $scale_max ); ?> cm</span></div>
		<div class="fit-check">
			<label class="screen-reader-text" for="fit-height"><?php esc_html_e( 'Your height', 'plumbline' ); ?></label>
			<input type="number" id="fit-height" inputmode="decimal" min="40" max="230" step="0.5" placeholder="<?php esc_attr_e( 'Your height', 'plumbline' ); ?>">
			<label class="screen-reader-text" for="fit-unit"><?php esc_html_e( 'Unit', 'plumbline' ); ?></label>
			<select id="fit-unit"><option value="cm">cm</option><option value="in">in</option></select>
			<button type="button" class="button button--ghost button--sm" data-fit-check><?php esc_html_e( 'Check fit', 'plumbline' ); ?></button>
		</div>
		<p class="fit-result" role="status" aria-live="polite"></p>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'plumbline_fit_panel', 25 );

/**
 * Trust promises under the add-to-cart button.
 */
function plumbline_trust_row() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$warranty = (int) get_post_meta( $product->get_id(), '_pl_warranty_years', true );
	$trial    = (int) get_post_meta( $product->get_id(), '_pl_trial_nights', true );
	?>
	<ul class="trust-row">
		<li><?php plumbline_the_icon( 'truck' ); ?><span><strong><?php esc_html_e( 'Free shipping', 'plumbline' ); ?></strong>
		<?php
		/* translators: %s: amount */
		printf( esc_html__( 'on orders over %s', 'plumbline' ), esc_html( plumbline_opt( 'free_shipping' ) ) );
		?>
		</span></li>
		<li><?php plumbline_the_icon( 'return' ); ?><span><strong>
		<?php
		if ( $trial ) {
			/* translators: %d: nights */
			printf( esc_html__( '%d-night home trial', 'plumbline' ), (int) $trial );
		} else {
			esc_html_e( '30-day free returns', 'plumbline' );
		}
		?>
		</strong><?php esc_html_e( 'Free pickup if it is not right', 'plumbline' ); ?></span></li>
		<li><?php plumbline_the_icon( 'shield' ); ?><span><strong>
		<?php
		if ( $warranty ) {
			/* translators: %d: years */
			printf( esc_html( _n( '%d-year warranty', '%d-year warranty', $warranty, 'plumbline' ) ), (int) $warranty );
		} else {
			esc_html_e( '2-year warranty', 'plumbline' );
		}
		?>
		</strong><?php esc_html_e( 'Spare parts for life', 'plumbline' ); ?></span></li>
		<li><?php plumbline_the_icon( 'lock' ); ?><span><strong><?php esc_html_e( 'Secure checkout', 'plumbline' ); ?></strong><?php esc_html_e( 'Cards, Apple Pay, Google Pay', 'plumbline' ); ?></span></li>
	</ul>
	<p class="pdp-book"><?php plumbline_the_icon( 'video' ); ?><span><?php esc_html_e( 'Not sure about sizing?', 'plumbline' ); ?> <a href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free 20-min fit session', 'plumbline' ); ?></a></span></p>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'plumbline_trust_row', 35 );

/**
 * Body-focus links in product meta.
 */
function plumbline_focus_meta() {
	global $product;
	if ( ! $product || ! taxonomy_exists( 'body_focus' ) ) {
		return;
	}
	$list = get_the_term_list( $product->get_id(), 'body_focus', '<span class="focus-meta">' . esc_html__( 'Helps with:', 'plumbline' ) . ' ', ', ', '</span>' );
	if ( $list && ! is_wp_error( $list ) ) {
		echo wp_kses_post( $list );
	}
}
add_action( 'woocommerce_product_meta_end', 'plumbline_focus_meta' );

/**
 * Mobile sticky add-to-cart bar.
 */
function plumbline_sticky_atc() {
	global $product;
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	?>
	<div class="sticky-atc" aria-hidden="true">
		<div class="sticky-atc__info">
			<strong><?php echo esc_html( $product->get_name() ); ?></strong>
			<span><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		</div>
		<button type="button" class="button button--primary" data-sticky-atc tabindex="-1"><?php echo esc_html( $product->is_type( 'simple' ) ? __( 'Add to cart', 'plumbline' ) : __( 'Choose options', 'plumbline' ) ); ?></button>
	</div>
	<?php
}
add_action( 'woocommerce_after_single_product', 'plumbline_sticky_atc' );

/**
 * Rename the attributes tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function plumbline_product_tabs( $tabs ) {
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title'] = __( 'Dimensions & options', 'plumbline' );
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'plumbline_product_tabs', 20 );

/* -------------------------------------------------------------------------
 * Header cart count
 * ---------------------------------------------------------------------- */

/**
 * Cart item count.
 *
 * @return int
 */
function plumbline_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * AJAX fragments.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function plumbline_cart_fragments( $fragments ) {
	$count                    = plumbline_cart_count();
	$fragments['.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . ( $count ? esc_html( $count ) : '' ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'plumbline_cart_fragments' );

/* -------------------------------------------------------------------------
 * Catalogue filtering (focus, stock)
 * ---------------------------------------------------------------------- */

/**
 * Apply theme filter params to the main product query.
 *
 * @param WP_Query $q Query.
 */
function plumbline_product_query( $q ) {
	// phpcs:disable WordPress.Security.NonceVerification -- read-only catalogue filters.
	if ( ! empty( $_GET['focus'] ) && taxonomy_exists( 'body_focus' ) ) {
		$focus     = array_filter( array_map( 'sanitize_title', (array) wp_unslash( $_GET['focus'] ) ) );
		$tax_query = (array) $q->get( 'tax_query' );
		if ( $focus ) {
			$tax_query[] = array(
				'taxonomy' => 'body_focus',
				'field'    => 'slug',
				'terms'    => $focus,
				'operator' => 'IN',
			);
			$q->set( 'tax_query', $tax_query );
		}
	}
	if ( ! empty( $_GET['in_stock'] ) ) {
		$meta_query   = (array) $q->get( 'meta_query' );
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
		$q->set( 'meta_query', $meta_query );
	}
	// phpcs:enable
}
add_action( 'woocommerce_product_query', 'plumbline_product_query' );

/**
 * Current filter state.
 *
 * @return array
 */
function plumbline_filter_state() {
	// phpcs:disable WordPress.Security.NonceVerification
	$state = array(
		'cat'      => isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : '',
		'focus'    => isset( $_GET['focus'] ) ? array_filter( array_map( 'sanitize_title', (array) wp_unslash( $_GET['focus'] ) ) ) : array(),
		'min'      => isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '',
		'max'      => isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '',
		'stock'    => ! empty( $_GET['in_stock'] ),
		'rating'   => isset( $_GET['rating_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rating_filter'] ) ) : '',
		's'        => get_search_query(),
		'orderby'  => isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : '',
	);
	// phpcs:enable
	if ( ! $state['cat'] && is_product_category() ) {
		$state['cat'] = get_queried_object()->slug;
	}
	if ( is_tax( 'body_focus' ) ) {
		$state['focus'][] = get_queried_object()->slug;
		$state['focus']   = array_unique( $state['focus'] );
	}
	return $state;
}

/**
 * Catalogue filter form.
 */
function plumbline_shop_filters() {
	$state = plumbline_filter_state();
	$cats  = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	$focus = taxonomy_exists( 'body_focus' ) ? get_terms(
		array(
			'taxonomy'   => 'body_focus',
			'hide_empty' => true,
		)
	) : array();
	?>
	<form class="filter-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search" aria-label="<?php esc_attr_e( 'Filter products', 'plumbline' ); ?>">
		<input type="hidden" name="post_type" value="product">
		<?php if ( $state['orderby'] ) : ?>
			<input type="hidden" name="orderby" value="<?php echo esc_attr( $state['orderby'] ); ?>">
		<?php endif; ?>

		<fieldset>
			<legend><?php esc_html_e( 'Search', 'plumbline' ); ?></legend>
			<label class="screen-reader-text" for="filter-s"><?php esc_html_e( 'Search products', 'plumbline' ); ?></label>
			<input type="search" id="filter-s" name="s" value="<?php echo esc_attr( $state['s'] ); ?>" placeholder="<?php esc_attr_e( 'Chair, desk, arm…', 'plumbline' ); ?>">
		</fieldset>

		<?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
		<fieldset>
			<legend><?php esc_html_e( 'Category', 'plumbline' ); ?></legend>
			<label class="check"><input type="radio" name="product_cat" value="" <?php checked( '', $state['cat'] ); ?>> <?php esc_html_e( 'All products', 'plumbline' ); ?></label>
			<?php foreach ( $cats as $term ) : ?>
				<label class="check"><input type="radio" name="product_cat" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( $term->slug, $state['cat'] ); ?>> <?php echo esc_html( $term->name ); ?> <span class="count"><?php echo esc_html( $term->count ); ?></span></label>
			<?php endforeach; ?>
		</fieldset>
		<?php endif; ?>

		<?php if ( $focus && ! is_wp_error( $focus ) ) : ?>
		<fieldset>
			<legend><?php esc_html_e( 'Where you feel it', 'plumbline' ); ?></legend>
			<?php foreach ( $focus as $term ) : ?>
				<label class="check"><input type="checkbox" name="focus[]" value="<?php echo esc_attr( $term->slug ); ?>" <?php checked( in_array( $term->slug, $state['focus'], true ) ); ?>> <?php echo esc_html( $term->name ); ?> <span class="count"><?php echo esc_html( $term->count ); ?></span></label>
			<?php endforeach; ?>
		</fieldset>
		<?php endif; ?>

		<fieldset>
			<legend><?php esc_html_e( 'Price', 'plumbline' ); ?></legend>
			<div class="price-inputs">
				<label><span class="screen-reader-text"><?php esc_html_e( 'Minimum price', 'plumbline' ); ?></span><input type="number" name="min_price" min="0" step="10" inputmode="numeric" value="<?php echo esc_attr( $state['min'] ); ?>" placeholder="<?php esc_attr_e( 'Min', 'plumbline' ); ?>"></label>
				<label><span class="screen-reader-text"><?php esc_html_e( 'Maximum price', 'plumbline' ); ?></span><input type="number" name="max_price" min="0" step="10" inputmode="numeric" value="<?php echo esc_attr( $state['max'] ); ?>" placeholder="<?php esc_attr_e( 'Max', 'plumbline' ); ?>"></label>
			</div>
		</fieldset>

		<fieldset>
			<legend><?php esc_html_e( 'Rating & availability', 'plumbline' ); ?></legend>
			<label class="check"><input type="checkbox" name="rating_filter" value="4,5" <?php checked( '4,5', $state['rating'] ); ?>> <?php echo plumbline_stars( 4 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( '& up', 'plumbline' ); ?></label>
			<label class="check"><input type="checkbox" name="in_stock" value="1" <?php checked( $state['stock'] ); ?>> <?php esc_html_e( 'In stock, ships this week', 'plumbline' ); ?></label>
		</fieldset>

		<div class="filter-actions">
			<button type="submit" class="button button--sm"><?php esc_html_e( 'Apply filters', 'plumbline' ); ?></button>
			<a href="<?php echo esc_url( plumbline_shop_url() ); ?>"><?php esc_html_e( 'Reset', 'plumbline' ); ?></a>
		</div>
	</form>
	<?php
	if ( is_active_sidebar( 'shop-filters' ) ) {
		dynamic_sidebar( 'shop-filters' );
	}
}

/**
 * Removable chips for active filters.
 */
function plumbline_active_filters() {
	// phpcs:disable WordPress.Security.NonceVerification
	$chips = array();
	$state = plumbline_filter_state();
	if ( ! empty( $_GET['product_cat'] ) ) {
		$term = get_term_by( 'slug', $state['cat'], 'product_cat' );
		if ( $term ) {
			$chips[] = array( $term->name, remove_query_arg( 'product_cat' ) );
		}
	}
	if ( ! empty( $_GET['focus'] ) ) {
		foreach ( (array) wp_unslash( $_GET['focus'] ) as $slug ) {
			$slug = sanitize_title( $slug );
			$term = taxonomy_exists( 'body_focus' ) ? get_term_by( 'slug', $slug, 'body_focus' ) : null;
			$rest = array_values( array_diff( $state['focus'], array( $slug ) ) );
			$url  = remove_query_arg( 'focus' );
			if ( $rest ) {
				$url = add_query_arg( 'focus', $rest, $url );
			}
			$chips[] = array( $term ? $term->name : $slug, $url );
		}
	}
	if ( $state['min'] || $state['max'] ) {
		$chips[] = array(
			trim( ( $state['min'] ? $state['min'] : '0' ) . ' – ' . ( $state['max'] ? $state['max'] : '∞' ) ),
			remove_query_arg( array( 'min_price', 'max_price' ) ),
		);
	}
	if ( $state['rating'] ) {
		$chips[] = array( __( '4★ & up', 'plumbline' ), remove_query_arg( 'rating_filter' ) );
	}
	if ( $state['stock'] ) {
		$chips[] = array( __( 'In stock', 'plumbline' ), remove_query_arg( 'in_stock' ) );
	}
	if ( $state['s'] ) {
		/* translators: %s: query */
		$chips[] = array( sprintf( __( '“%s”', 'plumbline' ), $state['s'] ), remove_query_arg( 's' ) );
	}
	// phpcs:enable
	if ( ! $chips ) {
		return;
	}
	echo '<div class="active-filters" aria-label="' . esc_attr__( 'Active filters', 'plumbline' ) . '">';
	foreach ( $chips as $chip ) {
		echo '<a class="chip is-active" href="' . esc_url( remove_query_arg( 'paged', $chip[1] ) ) . '">' . esc_html( $chip[0] ) . ' <span aria-hidden="true">×</span><span class="screen-reader-text">' . esc_html__( '(remove filter)', 'plumbline' ) . '</span></a>';
	}
	echo '<a class="chip" href="' . esc_url( plumbline_shop_url() ) . '">' . esc_html__( 'Clear all', 'plumbline' ) . '</a>';
	echo '</div>';
}

/**
 * Friendly empty state.
 */
function plumbline_no_products() {
	?>
	<div class="no-results-box">
		<h2><?php esc_html_e( 'Nothing matches those filters — yet.', 'plumbline' ); ?></h2>
		<p class="muted"><?php esc_html_e( 'Try removing a filter, or tell us about your setup and we will point you to the right piece.', 'plumbline' ); ?></p>
		<p>
			<a class="button button--ghost" href="<?php echo esc_url( plumbline_shop_url() ); ?>"><?php esc_html_e( 'See everything', 'plumbline' ); ?></a>
			<a class="button button--primary" href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>"><?php esc_html_e( 'Book a free fit session', 'plumbline' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'woocommerce_no_products_found', 'plumbline_no_products' );

/* -------------------------------------------------------------------------
 * Cart & checkout
 * ---------------------------------------------------------------------- */

/**
 * Free-shipping progress bar.
 */
function plumbline_shipping_progress() {
	if ( ! WC()->cart ) {
		return;
	}
	$threshold = (float) plumbline_opt( 'free_shipping_threshold' );
	if ( $threshold <= 0 ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$pct      = min( 100, $subtotal / $threshold * 100 );
	echo '<div class="ship-progress"><p>';
	if ( $subtotal >= $threshold ) {
		esc_html_e( 'Nice — your order ships free.', 'plumbline' );
	} else {
		/* translators: %s: amount remaining */
		printf( esc_html__( 'You are %s away from free shipping.', 'plumbline' ), wp_kses_post( wc_price( $threshold - $subtotal ) ) );
	}
	echo '</p><div class="track"><span class="fill" style="width:' . esc_attr( round( $pct, 1 ) ) . '%"></span></div></div>';
}
add_action( 'woocommerce_before_cart', 'plumbline_shipping_progress', 5 );

/**
 * Reassurance beneath the place-order button.
 */
function plumbline_checkout_assurance() {
	echo '<div class="checkout-assurance">';
	echo '<span>' . plumbline_icon( 'lock', 'icon--sm' ) . esc_html__( 'Encrypted, secure payment', 'plumbline' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	/* translators: %d: nights */
	echo '<span>' . plumbline_icon( 'return', 'icon--sm' ) . esc_html( sprintf( __( '%d-night home trial', 'plumbline' ), (int) plumbline_opt( 'trial_nights' ) ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<span>' . plumbline_icon( 'shield', 'icon--sm' ) . esc_html__( 'Warranty & spare parts for life', 'plumbline' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</div>';
}
add_action( 'woocommerce_review_order_after_submit', 'plumbline_checkout_assurance' );

/**
 * Thank-you page next steps.
 *
 * @param int $order_id Order id.
 */
function plumbline_thankyou_next( $order_id ) {
	if ( ! $order_id ) {
		return;
	}
	?>
	<div class="thankyou-next">
		<a href="<?php echo esc_url( plumbline_page_url( 'track' ) ); ?>">
			<?php plumbline_the_icon( 'truck' ); ?><strong><?php esc_html_e( 'Track this order', 'plumbline' ); ?></strong>
			<span class="muted"><?php esc_html_e( 'Use your order number and email any time.', 'plumbline' ); ?></span>
		</a>
		<a href="<?php echo esc_url( plumbline_page_url( 'booking' ) ); ?>">
			<?php plumbline_the_icon( 'video' ); ?><strong><?php esc_html_e( 'Book a free setup call', 'plumbline' ); ?></strong>
			<span class="muted"><?php esc_html_e( 'We will dial in heights once it arrives.', 'plumbline' ); ?></span>
		</a>
	</div>
	<?php
}
add_action( 'woocommerce_thankyou', 'plumbline_thankyou_next', 5 );
