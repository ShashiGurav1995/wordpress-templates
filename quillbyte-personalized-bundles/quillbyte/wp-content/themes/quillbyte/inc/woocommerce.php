<?php
/**
 * WooCommerce integration: wrappers, catalogue filters, cards, product page, cart, checkout and thank-you.
 *
 * @package Quillbyte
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
function quillbyte_wc_breadcrumb_defaults() {
	return array(
		'delimiter'   => '<span class="sep" aria-hidden="true">/</span>',
		'wrap_before' => '<nav class="breadcrumbs woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'quillbyte' ) . '">',
		'wrap_after'  => '</nav>',
		'before'      => '',
		'after'       => '',
		'home'        => _x( 'Home', 'breadcrumb', 'quillbyte' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'quillbyte_wc_breadcrumb_defaults' );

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
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	}
);
add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['posts_per_page'] = 3;
		$args['columns']        = 3;
		return $args;
	}
);
add_filter(
	'woocommerce_sale_flash',
	function () {
		return '<span class="badge badge--sale">' . esc_html__( 'On sale', 'quillbyte' ) . '</span>';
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
function quillbyte_cart_fragment( $fragments ) {
	$count                        = quillbyte_cart_count();
	$fragments['span.cart-count'] = '<span class="cart-count" data-count="' . esc_attr( $count ) . '">' . ( $count ? esc_html( $count ) : '' ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'quillbyte_cart_fragment' );

/* ---------------------------------------------------------------------------
 * Catalogue filtering: occasion, format, price bucket, scheduled delivery, proof, in stock.
 * Price (?min_price / ?max_price) and rating (?rating_filter) are native WooCommerce.
 * ------------------------------------------------------------------------- */

/**
 * Price buckets (store currency).
 *
 * @return array slug => [label, min, max]
 */
function quillbyte_price_buckets() {
	return apply_filters(
		'quillbyte_price_buckets',
		array(
			/* translators: %s: amount */
			'under-30' => array( sprintf( __( 'Under %s', 'quillbyte' ), quillbyte_money( 30 ) ), 0, 29.99 ),
			'30-60'    => array( quillbyte_money( 30 ) . ' to ' . quillbyte_money( 60 ), 30, 60 ),
			'60-120'   => array( quillbyte_money( 60 ) . ' to ' . quillbyte_money( 120 ), 60.01, 120 ),
			/* translators: %s: amount */
			'120-plus' => array( sprintf( __( '%s and up', 'quillbyte' ), quillbyte_money( 120 ) ), 120.01, 999999 ),
		)
	);
}

/**
 * Yes/no filters shown as checkboxes.
 *
 * @return array param => label
 */
function quillbyte_filter_flags() {
	return array(
		'schedule' => __( 'Digital half can be sent on the day', 'quillbyte' ),
		'proof'    => __( 'Free proof before making', 'quillbyte' ),
		'in_stock' => __( 'Ready to order now', 'quillbyte' ),
	);
}

/**
 * Selected values for a GET filter (comma lists or arrays).
 *
 * @param string $key Param.
 * @return array
 */
function quillbyte_filter_values( $key ) {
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
function quillbyte_product_query( $q ) {
	$tax_query  = is_array( $q->get( 'tax_query' ) ) ? $q->get( 'tax_query' ) : array();
	$meta_query = is_array( $q->get( 'meta_query' ) ) ? $q->get( 'meta_query' ) : array();

	$occasions = array_values( array_intersect( quillbyte_filter_values( 'occasion' ), array_keys( quillbyte_occasions() ) ) );
	if ( $occasions && taxonomy_exists( 'qb_occasion' ) ) {
		$tax_query[] = array(
			'taxonomy' => 'qb_occasion',
			'field'    => 'slug',
			'terms'    => $occasions,
		);
	}

	$formats = array_values( array_intersect( quillbyte_filter_values( 'format' ), array_keys( quillbyte_formats() ) ) );
	if ( $formats ) {
		$meta_query[] = array(
			'key'     => '_qb_format',
			'value'   => $formats,
			'compare' => 'IN',
		);
	}

	$prices = quillbyte_price_buckets();
	$price  = quillbyte_filter_values( 'price' );
	if ( $price && isset( $prices[ $price[0] ] ) ) {
		$meta_query[] = array(
			'key'     => '_price',
			'value'   => array( $prices[ $price[0] ][1], $prices[ $price[0] ][2] ),
			'type'    => 'DECIMAL(10,2)',
			'compare' => 'BETWEEN',
		);
	}

	// phpcs:disable WordPress.Security.NonceVerification
	if ( ! empty( $_GET['schedule'] ) ) {
		$meta_query[] = array(
			'key'     => '_qb_play',
			'value'   => '',
			'compare' => '!=',
		);
	}
	if ( ! empty( $_GET['proof'] ) ) {
		$meta_query[] = array(
			'key'   => '_qb_proof',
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
add_action( 'woocommerce_product_query', 'quillbyte_product_query' );

/**
 * Active filter chips: [label, remove URL].
 *
 * @return array
 */
function quillbyte_active_filters() {
	$chips = array();
	$lists = array(
		'occasion' => wp_list_pluck( quillbyte_occasions(), 0 ),
		'format'   => wp_list_pluck( quillbyte_formats(), 0 ),
	);
	foreach ( $lists as $param => $labels ) {
		$values = quillbyte_filter_values( $param );
		foreach ( $values as $v ) {
			if ( isset( $labels[ $v ] ) ) {
				$rest    = array_diff( $values, array( $v ) );
				$chips[] = array( $labels[ $v ], $rest ? add_query_arg( $param, implode( ',', $rest ) ) : remove_query_arg( $param ) );
			}
		}
	}
	$prices = quillbyte_price_buckets();
	foreach ( array_slice( quillbyte_filter_values( 'price' ), 0, 1 ) as $p ) {
		if ( isset( $prices[ $p ] ) ) {
			$chips[] = array( $prices[ $p ][0], remove_query_arg( 'price' ) );
		}
	}
	// phpcs:disable WordPress.Security.NonceVerification
	if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) {
		$min     = isset( $_GET['min_price'] ) ? (float) $_GET['min_price'] : 0;
		$max     = isset( $_GET['max_price'] ) ? (float) $_GET['max_price'] : 0;
		$label   = $max ? quillbyte_money( $min ) . ' to ' . quillbyte_money( $max ) : quillbyte_money( $min ) . '+';
		$chips[] = array( $label, remove_query_arg( array( 'min_price', 'max_price' ) ) );
	}
	$flags = array_merge( array( 'rating_filter' => __( '4 stars and up', 'quillbyte' ) ), quillbyte_filter_flags() );
	foreach ( $flags as $param => $label ) {
		if ( ! empty( $_GET[ $param ] ) ) {
			$chips[] = array( $label, remove_query_arg( $param ) );
		}
	}
	// phpcs:enable
	return $chips;
}

/**
 * Recipient name carried from the home page personaliser (?for=).
 *
 * @return string
 */
function quillbyte_shopping_for() {
	if ( empty( $_GET['for'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return '';
	}
	$name = sanitize_text_field( wp_unslash( $_GET['for'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	return function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 30 ) : substr( $name, 0, 30 );
}

/**
 * Carry ?for= into product links so the personaliser starts with the name filled in.
 *
 * @param string  $link Permalink.
 * @param WP_Post $post Post.
 * @return string
 */
function quillbyte_product_link_for( $link, $post ) {
	if ( is_admin() || 'product' !== $post->post_type || wp_doing_ajax() ) {
		return $link;
	}
	$for = quillbyte_shopping_for();
	return $for ? add_query_arg( 'for', rawurlencode( $for ), $link ) : $link;
}
add_filter( 'post_type_link', 'quillbyte_product_link_for', 10, 2 );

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
function quillbyte_product_image_fallback( $image, $product ) {
	if ( doing_action( 'woocommerce_email_order_details' ) || ! $product instanceof WC_Product || $product->get_image_id() ) {
		return $image;
	}
	$parent_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	if ( $product->get_parent_id() && get_post_thumbnail_id( $parent_id ) ) {
		return $image;
	}
	return '<span class="product-art">' . quillbyte_art( quillbyte_product_art_key( $parent_id ), $product->get_name() ) . '</span>';
}
add_filter( 'woocommerce_product_get_image', 'quillbyte_product_image_fallback', 10, 2 );

/**
 * Single product gallery fallback.
 *
 * @param string $html         HTML.
 * @param int    $thumbnail_id Attachment ID.
 * @return string
 */
function quillbyte_single_image_fallback( $html, $thumbnail_id ) {
	if ( $thumbnail_id ) {
		return $html;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}
	return '<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder product-art product-art--single">' . quillbyte_art( quillbyte_product_art_key( $product->get_id() ), $product->get_name() ) . '</div>';
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'quillbyte_single_image_fallback', 10, 2 );

/* ---------------------------------------------------------------------------
 * Product cards
 * ------------------------------------------------------------------------- */

/**
 * When the bundle can be ready, in words.
 *
 * @param array $meta Item meta.
 * @return string
 */
function quillbyte_ready_text( $meta ) {
	if ( 'digital' === $meta['format'] ) {
		return $meta['proof'] ? __( 'Digital files in 1 to 2 days', 'quillbyte' ) : __( 'Instant digital delivery', 'quillbyte' );
	}
	if ( $meta['days'] ) {
		/* translators: %d: working days */
		return sprintf( _n( 'Made in %d working day', 'Made in %d working days', $meta['days'], 'quillbyte' ), $meta['days'] );
	}
	return '';
}

/**
 * Card badges: shop badge and format.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function quillbyte_card_badges( $product_id ) {
	$meta = quillbyte_item_meta( $product_id );
	$out  = '';
	if ( $meta['badge'] ) {
		$out .= '<span class="badge badge--foil">' . esc_html( $meta['badge'] ) . '</span>';
	}
	if ( $meta['format_label'] ) {
		$out .= '<span class="badge badge--format badge--' . esc_attr( $meta['format'] ) . '">' . esc_html( $meta['format_label'] ) . '</span>';
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * Single product
 * ------------------------------------------------------------------------- */

/**
 * Category and occasion links above the title.
 */
function quillbyte_single_context() {
	global $product;
	$meta  = quillbyte_item_meta( $product->get_id() );
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	$links = array();
	if ( $terms && ! is_wp_error( $terms ) ) {
		$links[] = '<a href="' . esc_url( get_term_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a>';
	}
	foreach ( array_slice( $meta['occasions'], 0, 2, true ) as $slug => $name ) {
		$links[] = '<a href="' . esc_url( quillbyte_occasion_url( $slug ) ) . '">' . esc_html( $name ) . '</a>';
	}
	if ( $links ) {
		echo '<p class="product-context">' . implode( ' <span aria-hidden="true">/</span> ', $links ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_single_product_summary', 'quillbyte_single_context', 4 );

/**
 * The two halves, plus format and making time, under the short description.
 */
function quillbyte_single_halves() {
	global $product;
	$meta = quillbyte_item_meta( $product->get_id() );
	echo quillbyte_halves( $meta, 'halves--single' ); // phpcs:ignore WordPress.Security.EscapeOutput
	$bits = array();
	if ( $meta['format_label'] ) {
		$bits[] = quillbyte_icon( 'box' ) . esc_html( $meta['format_label'] );
	}
	$ready = quillbyte_ready_text( $meta );
	if ( $ready ) {
		$bits[] = quillbyte_icon( 'clock' ) . esc_html( $ready );
	}
	if ( $meta['studio'] ) {
		/* translators: %s: studio name */
		$bits[] = quillbyte_icon( 'hand' ) . esc_html( sprintf( __( 'Made by %s', 'quillbyte' ), $meta['studio'] ) );
	}
	if ( $bits ) {
		echo '<ul class="fact-row"><li>' . implode( '</li><li>', $bits ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_single_product_summary', 'quillbyte_single_halves', 25 );

/**
 * Live preview card under the gallery: updates as the buyer types.
 */
function quillbyte_single_preview() {
	global $product;
	if ( ! $product instanceof WC_Product || ! function_exists( 'quillbyte_core_is_personal' ) || ! quillbyte_core_is_personal( $product ) ) {
		return;
	}
	$meta = quillbyte_item_meta( $product->get_id() );
	$for  = quillbyte_shopping_for();
	?>
	<figure class="proof-card" data-proof-card aria-live="polite">
		<figcaption><?php esc_html_e( 'How your words will sit', 'quillbyte' ); ?></figcaption>
		<div class="proof-card__paper">
			<?php if ( $meta['ask_name'] ) : ?>
				<p class="proof-card__name" data-qb-out-name data-empty="<?php esc_attr_e( 'Their name', 'quillbyte' ); ?>"><?php echo esc_html( $for ? $for : __( 'Their name', 'quillbyte' ) ); ?></p>
			<?php endif; ?>
			<?php if ( $meta['ask_date'] ) : ?>
				<p class="proof-card__date" data-qb-out-date data-empty="<?php esc_attr_e( 'The date', 'quillbyte' ); ?>"><?php esc_html_e( 'The date', 'quillbyte' ); ?></p>
			<?php endif; ?>
			<?php if ( $meta['ask_message'] ) : ?>
				<p class="proof-card__message" data-qb-out-message data-empty="<?php esc_attr_e( 'Your message appears here, line breaks and all.', 'quillbyte' ); ?>"><?php esc_html_e( 'Your message appears here, line breaks and all.', 'quillbyte' ); ?></p>
			<?php endif; ?>
			<?php if ( $meta['play'] ) : ?>
				<p class="proof-card__play"><?php quillbyte_the_icon( 'play' ); ?><span><?php echo esc_html( $meta['play'] ); ?></span></p>
			<?php endif; ?>
		</div>
		<p class="proof-card__note">
			<?php
			echo esc_html(
				$meta['proof']
					? __( 'A rough guide only. A designer lays out your real proof and emails it for approval before anything is made.', 'quillbyte' )
					: __( 'A rough guide only. The studio sets your words in the final design.', 'quillbyte' )
			);
			?>
		</p>
	</figure>
	<?php
}
add_action( 'woocommerce_before_single_product_summary', 'quillbyte_single_preview', 30 );

/**
 * Promises under the add-to-cart button.
 */
function quillbyte_single_promises() {
	global $product;
	$threshold = (int) quillbyte_opt( 'free_ship' );
	$meta      = quillbyte_item_meta( $product->get_id() );
	$items     = array();
	if ( $threshold && 'digital' !== $meta['format'] ) {
		/* translators: %s: amount */
		$items[] = array( 'truck', sprintf( __( 'Free tracked delivery over %s', 'quillbyte' ), quillbyte_money( $threshold ) ) );
	}
	if ( $meta['proof'] ) {
		$items[] = array( 'pen', __( 'Free proof: nothing is made until you approve it', 'quillbyte' ) );
	}
	if ( $meta['play'] ) {
		$items[] = array( 'calendar', __( 'Send the digital half today or schedule it for the day', 'quillbyte' ) );
	}
	$items[] = array( 'refresh', __( 'Our typo? We reprint it free', 'quillbyte' ) );
	echo '<ul class="promise-list">';
	foreach ( $items as $item ) {
		echo '<li>' . quillbyte_icon( $item[0] ) . '<span>' . esc_html( $item[1] ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
	echo '<p class="single-help">' . quillbyte_icon( 'video' ) . '<a href="' . esc_url( add_query_arg( 'session', 'design', quillbyte_page_url( 'booking' ) ) ) . '">' . esc_html__( 'Want help with the words? Book a free 20-minute design call', 'quillbyte' ) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'quillbyte_single_promises', 35 );

/**
 * Product tabs: "What's in the bundle" and "Proofs & delivery".
 *
 * @param array $tabs Tabs.
 * @return array
 */
function quillbyte_product_tabs( $tabs ) {
	global $product;
	if ( ! $product ) {
		return $tabs;
	}
	$meta = quillbyte_item_meta( $product->get_id() );
	if ( $meta['features'] || $meta['materials'] || $meta['files'] ) {
		$tabs['qb_inside'] = array(
			'title'    => __( 'What is in the bundle', 'quillbyte' ),
			'priority' => 15,
			'callback' => 'quillbyte_tab_inside',
		);
	}
	$tabs['qb_making'] = array(
		'title'    => __( 'Proofs & delivery', 'quillbyte' ),
		'priority' => 25,
		'callback' => 'quillbyte_tab_making',
	);
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'quillbyte_product_tabs' );

/**
 * "What is in the bundle" tab.
 */
function quillbyte_tab_inside() {
	global $product;
	$meta = quillbyte_item_meta( $product->get_id() );
	echo '<div class="tab-grid">';
	if ( $meta['features'] || $meta['materials'] ) {
		echo '<div class="tab-half tab-half--hold"><h2>' . esc_html__( 'The half you hold', 'quillbyte' ) . '</h2>';
		if ( $meta['features'] ) {
			echo '<ul class="check-list">';
			foreach ( $meta['features'] as $line ) {
				echo '<li>' . quillbyte_icon( 'check' ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		if ( $meta['materials'] ) {
			echo '<h3>' . esc_html__( 'Materials and sizes', 'quillbyte' ) . '</h3><ul class="dash-list">';
			foreach ( $meta['materials'] as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul>';
		}
		echo '</div>';
	}
	if ( $meta['files'] || $meta['play'] ) {
		echo '<div class="tab-half tab-half--play"><h2>' . esc_html__( 'The half you play', 'quillbyte' ) . '</h2>';
		if ( $meta['play'] ) {
			echo '<p>' . esc_html( $meta['play'] ) . '</p>';
		}
		if ( $meta['files'] ) {
			echo '<ul class="file-list">';
			foreach ( $meta['files'] as $line ) {
				echo '<li>' . quillbyte_icon( 'phone' ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		echo '<p class="muted">' . esc_html__( 'Files stay in your account to download again whenever you like.', 'quillbyte' ) . '</p></div>';
	}
	echo '</div>';
}

/**
 * "Proofs & delivery" tab.
 */
function quillbyte_tab_making() {
	global $product;
	$meta = quillbyte_item_meta( $product->get_id() );
	?>
	<div class="tab-grid">
		<div>
			<h2><?php esc_html_e( 'From order to doorstep', 'quillbyte' ); ?></h2>
			<ol class="numbered-list">
				<li><?php esc_html_e( 'You personalise and pay. The order confirmation lists exactly what you typed.', 'quillbyte' ); ?></li>
				<?php if ( $meta['proof'] ) : ?>
					<li><?php esc_html_e( 'Within 1 working day a designer emails a proof. Approve it, or ask for changes as many times as you need.', 'quillbyte' ); ?></li>
				<?php endif; ?>
				<?php if ( 'digital' !== $meta['format'] ) : ?>
					<?php /* translators: %d: working days */ ?>
					<li><?php echo esc_html( sprintf( __( 'The studio makes it by hand in about %d working days.', 'quillbyte' ), max( 1, $meta['days'] ) ) ); ?></li>
					<li><?php esc_html_e( 'It ships tracked. You get the tracking link by email and on your order status page.', 'quillbyte' ); ?></li>
				<?php endif; ?>
				<li><?php esc_html_e( 'The digital half arrives by email, now or on the date you choose.', 'quillbyte' ); ?></li>
			</ol>
			<p><a class="button button--ghost" href="<?php echo esc_url( quillbyte_page_url( 'status' ) ); ?>"><?php esc_html_e( 'See how order status works', 'quillbyte' ); ?></a></p>
		</div>
		<div>
			<h2><?php esc_html_e( 'The Quillbyte promise', 'quillbyte' ); ?></h2>
			<ul class="check-list">
				<li><?php quillbyte_the_icon( 'check' ); ?><?php esc_html_e( 'If we make a mistake, we reprint and resend free.', 'quillbyte' ); ?></li>
				<li><?php quillbyte_the_icon( 'check' ); ?><?php esc_html_e( 'Damaged in the post? Send a photo and we remake it.', 'quillbyte' ); ?></li>
				<li><?php quillbyte_the_icon( 'check' ); ?><?php esc_html_e( 'Digital files and playable pages stay online for at least 10 years.', 'quillbyte' ); ?></li>
			</ul>
			<p><a class="text-link" href="<?php echo esc_url( quillbyte_page_url( 'promise' ) ); ?>"><?php esc_html_e( 'Read the full promise', 'quillbyte' ); ?></a></p>
		</div>
	</div>
	<?php
}

/**
 * Sticky add-to-cart bar on small screens.
 */
function quillbyte_sticky_atc() {
	if ( ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	$personal = function_exists( 'quillbyte_core_needs_input' ) && quillbyte_core_needs_input( $product );
	?>
	<div class="sticky-atc" data-sticky-atc hidden>
		<div class="sticky-atc__info">
			<span class="sticky-atc__title"><?php echo esc_html( $product->get_name() ); ?></span>
			<span class="sticky-atc__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		</div>
		<button class="button button--foil" type="button" data-sticky-atc-go><?php echo esc_html( $personal ? __( 'Personalise', 'quillbyte' ) : __( 'Add to cart', 'quillbyte' ) ); ?></button>
	</div>
	<?php
}
add_action( 'wp_footer', 'quillbyte_sticky_atc' );

/* ---------------------------------------------------------------------------
 * Cart & checkout
 * ------------------------------------------------------------------------- */

/**
 * Free-delivery progress bar (only when something in the cart ships).
 */
function quillbyte_free_ship_bar() {
	$threshold = (float) quillbyte_opt( 'free_ship' );
	if ( $threshold <= 0 || ! WC()->cart || ! WC()->cart->needs_shipping() ) {
		return;
	}
	$subtotal = (float) WC()->cart->get_displayed_subtotal();
	$left     = max( 0, $threshold - $subtotal );
	$pct      = min( 100, round( $subtotal / $threshold * 100 ) );
	echo '<div class="ship-bar" role="status">';
	if ( $left > 0 ) {
		/* translators: %s: amount left */
		echo '<p>' . quillbyte_icon( 'truck' ) . wp_kses_post( sprintf( __( 'Add %s more for free tracked delivery.', 'quillbyte' ), '<strong>' . wc_price( $left ) . '</strong>' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		echo '<p>' . quillbyte_icon( 'check' ) . esc_html__( 'Your keepsakes ship free.', 'quillbyte' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<span class="ship-bar__track"><span class="ship-bar__fill" style="width:' . esc_attr( $pct ) . '%"></span></span></div>';
}
add_action( 'woocommerce_before_cart_table', 'quillbyte_free_ship_bar' );
add_action( 'woocommerce_before_checkout_form', 'quillbyte_free_ship_bar', 5 );

/**
 * Reminder above the cart table: personalisation is printed exactly as typed.
 */
function quillbyte_cart_check_note() {
	if ( ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( ! empty( $item['qb_name'] ) || ! empty( $item['qb_message'] ) ) {
			echo '<p class="check-note">' . quillbyte_icon( 'pen' ) . esc_html__( 'Check the names, dates and messages below. They are printed exactly as typed. To change one, remove the line and personalise it again.', 'quillbyte' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			return;
		}
	}
}
add_action( 'woocommerce_before_cart_table', 'quillbyte_cart_check_note', 15 );

/**
 * Secure checkout note before payment methods.
 */
function quillbyte_secure_note() {
	echo '<p class="secure-note">' . quillbyte_icon( 'lock' ) . esc_html__( 'Secure, encrypted checkout. We never store your card details.', 'quillbyte' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_review_order_before_payment', 'quillbyte_secure_note' );

/**
 * Empty-cart suggestions.
 */
function quillbyte_empty_cart_extras() {
	echo '<div class="empty-cart-extras"><p>' . esc_html__( 'Your cart is empty. Start with the occasion:', 'quillbyte' ) . '</p><div class="chip-row">';
	foreach ( quillbyte_occasions() as $slug => $occ ) {
		echo '<a class="chip" href="' . esc_url( quillbyte_occasion_url( $slug ) ) . '">' . quillbyte_icon( $occ[2] ) . esc_html( $occ[0] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div></div>';
}
add_action( 'woocommerce_cart_is_empty', 'quillbyte_empty_cart_extras', 20 );

/**
 * Thank-you page: what happens next, tailored to the order.
 *
 * @param int $order_id Order ID.
 */
function quillbyte_thankyou_next( $order_id ) {
	$order = $order_id ? wc_get_order( $order_id ) : null;
	if ( ! $order ) {
		return;
	}
	$proof   = function_exists( 'quillbyte_core_order_wants_proof' ) && quillbyte_core_order_wants_proof( $order );
	$ships   = function_exists( 'quillbyte_core_order_ships' ) ? quillbyte_core_order_ships( $order ) : $order->has_shipping_address();
	$status  = function_exists( 'quillbyte_core_order_link' ) ? quillbyte_core_order_link( $order ) : quillbyte_page_url( 'status' );
	$steps   = array();
	if ( $proof ) {
		$steps[] = array( 'pen', __( 'Check your proof', 'quillbyte' ), __( 'A designer emails it within 1 working day. Nothing is made until you approve it.', 'quillbyte' ) );
	}
	if ( $ships ) {
		$steps[] = array( 'hand', __( 'The studio makes it', 'quillbyte' ), __( 'Printed, bound or engraved by hand, then packed in a gift box.', 'quillbyte' ) );
		$steps[] = array( 'truck', __( 'It ships tracked', 'quillbyte' ), __( 'You get the tracking link by email and on your order page.', 'quillbyte' ) );
	}
	$steps[] = array( 'phone', __( 'The digital half arrives', 'quillbyte' ), __( 'By email, straight away or on the date you scheduled. You get a copy either way.', 'quillbyte' ) );
	?>
	<section class="next-steps">
		<h2><?php esc_html_e( 'What happens next', 'quillbyte' ); ?></h2>
		<ol class="steps-row">
			<?php foreach ( $steps as $step ) : ?>
				<li><?php quillbyte_the_icon( $step[0] ); ?><strong><?php echo esc_html( $step[1] ); ?></strong><span><?php echo esc_html( $step[2] ); ?></span></li>
			<?php endforeach; ?>
		</ol>
		<p class="button-row">
			<a class="button button--ink" href="<?php echo esc_url( $status ); ?>"><?php esc_html_e( 'Follow this order', 'quillbyte' ); ?></a>
			<a class="button button--ghost" href="<?php echo esc_url( quillbyte_shop_url() ); ?>"><?php esc_html_e( 'Keep shopping', 'quillbyte' ); ?></a>
		</p>
	</section>
	<?php
}
add_action( 'woocommerce_thankyou', 'quillbyte_thankyou_next', 5 );
