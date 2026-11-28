<?php
/**
 * Template helpers: icons, brand, page lookup, catalogue defaults.
 *
 * @package Brimloop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stroke icon set (24px grid, original drawings).
 *
 * @param string $name Icon key.
 * @return string SVG markup.
 */
function brimloop_icon( $name ) {
	$paths = array(
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
		'user'     => '<circle cx="12" cy="8.5" r="3.8"/><path d="M4.5 20c1.4-3.6 4.2-5.4 7.5-5.4s6.1 1.8 7.5 5.4"/>',
		'bag'      => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6.5a3 3 0 016 0V8"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'chevron'  => '<path d="M9 6l6 6-6 6"/>',
		'check'    => '<path d="M5 12.5l4.2 4.2L19 7"/>',
		'star'     => '<path d="M12 3.6l2.6 5.3 5.8.8-4.2 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.2-4.1 5.8-.8z"/>',
		'truck'    => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/>',
		'shield'   => '<path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6z"/><path d="M8.8 12l2.2 2.2 4.2-4.4"/>',
		'box'      => '<path d="M3.5 7.5L12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5L12 12l8.5-4.5M12 12v9"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'bottle'   => '<path d="M10 3h4v3l2 2.5V20a1 1 0 01-1 1H9a1 1 0 01-1-1V8.5L10 6z"/><path d="M8 12h8"/>',
		'drop'     => '<path d="M12 3.5s6 6.4 6 10.5a6 6 0 01-12 0c0-4.1 6-10.5 6-10.5z"/><path d="M9.5 14.5a2.6 2.6 0 002.5 2.5"/>',
		'recycle'  => '<path d="M7.5 9.5L10 5a2.2 2.2 0 013.8 0l1.5 2.6"/><path d="M17 11l2.3 4a2.2 2.2 0 01-1.9 3.3H14"/><path d="M10 18.3H6.6a2.2 2.2 0 01-1.9-3.3l1.5-2.6"/><path d="M13.5 7.8l1.8-.2.6-1.8M15.5 20.3L14 18.3l1.2-1.6M4.6 10.4l1.6 2 2-.4"/>',
		'video'    => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10.5l5-3v9l-5-3"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'leaf'     => '<path d="M5 19c0-8 5.5-13 15-14-1 9.5-6 15-14 15"/><path d="M5 19c3-4 6-6.5 9.5-8.5"/>',
		'home'     => '<path d="M4 11l8-6.5 8 6.5"/><path d="M6 9.5V20h12V9.5M10 20v-5h4v5"/>',
		'gift'     => '<rect x="3.5" y="9" width="17" height="11.5" rx="1"/><path d="M2.5 9h19M12 9v11.5M12 9c-1.5-4-6-4-6-1.5S10 9 12 9zM12 9c1.5-4 6-4 6-1.5S14 9 12 9z"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'mail'     => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
		'spark'    => '<path d="M12 3v5M12 16v5M3 12h5M16 12h5M6 6l3 3M15 15l3 3M18 6l-3 3M9 15l-3 3"/>',
		'columns'  => '<rect x="3.5" y="4" width="7" height="16" rx="1.5"/><rect x="13.5" y="4" width="7" height="16" rx="1.5"/>',
		'nose'     => '<path d="M4 15c3.5 0 4-3 6-3s2.5 3 6 3 4-3 4-3"/><path d="M4 9c3.5 0 4-3 6-3s2.5 3 6 3 4-3 4-3M4 21c3.5 0 4-3 6-3s2.5 3 6 3 4-3 4-3"/>',
		'heart'    => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0112 7.4 4.3 4.3 0 0119.5 10c0 5.4-7.5 10-7.5 10z"/>',
		'pin'      => '<path d="M12 21s6.5-6 6.5-11a6.5 6.5 0 10-13 0c0 5 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'refresh'  => '<path d="M20 12a8 8 0 11-2.4-5.7M20 4v5h-5"/>',
		'lock'     => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 018 0v3"/>',
		'tablet'   => '<circle cx="12" cy="12" r="7.5"/><path d="M8.5 12h7"/><path d="M5 5.5l1.2 1.2M18.8 18.8L17.6 17.6"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon-' . esc_attr( $name ) . '" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Echo an icon.
 *
 * @param string $name Icon key.
 */
function brimloop_the_icon( $name ) {
	echo brimloop_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * The Brimloop mark: a forever bottle wrapped in a refill loop, with a leaf at the brim.
 *
 * @param int $size Pixel size.
 * @return string
 */
function brimloop_logo_mark( $size = 40 ) {
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<rect x="1.5" y="1.5" width="45" height="45" rx="15" fill="#173b36"/>'
		. '<rect x="1.5" y="1.5" width="45" height="22" rx="15" fill="#ffffff" opacity=".06"/>'
		. '<g class="bm-loop"><circle cx="24" cy="26" r="14" fill="none" stroke="#f8f2dc" stroke-width="2.6" stroke-dasharray="72 16" stroke-linecap="round" transform="rotate(-62 24 26)"/>'
		. '<path d="M15.45 18.93l1.24-4.97-5.12-.11" fill="none" stroke="#f8f2dc" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></g>'
		. '<path d="M24 17.2s7.2 7.7 7.2 12.4a7.2 7.2 0 01-14.4 0c0-4.7 7.2-12.4 7.2-12.4z" fill="#d7ff7a"/>'
		. '<path d="M20.6 30a3.5 3.5 0 003.2 3.3" fill="none" stroke="#173b36" stroke-width="1.7" stroke-linecap="round"/>'
		. '<path class="bm-leaf" d="M24.6 12.6c-.4-3.8 1.9-6.6 5.9-7.3-.1 4-2.3 6.7-5.9 7.3z" fill="#9fd67f"/>'
		. '<path d="M24.6 12.6c1.2-1.8 2.6-3.2 4.3-4.4" fill="none" stroke="#173b36" stroke-width="1" stroke-linecap="round"/>'
		. '</svg>';
}

/**
 * Site brand (custom logo or mark + wordmark).
 */
function brimloop_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Brimloop';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word"><span class="brand-word__a">Brim</span><span class="brand-word__b">loop</span></span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'brimloop' ), $site ) ),
		brimloop_logo_mark( 44 ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Refill store · Zero waste', 'brimloop' )
	);
}

/**
 * Page template map for key landing pages.
 *
 * @return array key => [template file, fallback slug]
 */
function brimloop_page_map() {
	return array(
		'booking' => array( 'page-templates/template-booking.php', 'refill-consultation' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'refill-pricing' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'eco-cleaning-reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare-refills' ),
		'track'   => array( 'page-templates/template-track-order.php', 'track-order' ),
		'promise' => array( '', 'refill-promise' ),
	);
}

/**
 * URL of a key page, found by its template (falls back to slug).
 *
 * @param string $key Page key.
 * @return string
 */
function brimloop_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$map = brimloop_page_map();
	if ( ! isset( $map[ $key ] ) ) {
		return home_url( '/' );
	}
	list( $template, $slug ) = $map[ $key ];
	$url                     = '';

	if ( $template ) {
		$pages = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'       => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
				'suppress_filters' => false,
			)
		);
		if ( $pages ) {
			$url = get_permalink( $pages[0] );
		}
	}
	if ( ! $url ) {
		$page = get_page_by_path( $slug );
		$url  = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	}
	$cache[ $key ] = $url;
	return $url;
}

/**
 * Default categories (used for home tiles, illustrations and the finder).
 * Slugs match the categories created by Brimloop Core's setup tool.
 *
 * @return array slug => [name, short description, art key]
 */
function brimloop_default_categories() {
	return apply_filters(
		'brimloop_default_categories',
		array(
			'kitchen'           => array( __( 'Kitchen', 'brimloop' ), __( 'Surface spray, dish soap and solid dish blocks.', 'brimloop' ), 'spray' ),
			'bathroom'          => array( __( 'Bathroom', 'brimloop' ), __( 'Limescale-lifting sprays, glass cleaner and toilet tabs.', 'brimloop' ), 'bath' ),
			'laundry'           => array( __( 'Laundry', 'brimloop' ), __( 'Gentle liquid and powder with plastic-free refills.', 'brimloop' ), 'laundry' ),
			'floors-surfaces'   => array( __( 'Floors & surfaces', 'brimloop' ), __( 'Floor wash concentrate and wood & stone polish.', 'brimloop' ), 'floor' ),
			'hand-soap'         => array( __( 'Hand soap', 'brimloop' ), __( 'Foaming soap in glass, refilled from a tablet.', 'brimloop' ), 'soap' ),
			'refills'           => array( __( 'Refills', 'brimloop' ), __( 'Tablets, pouches and boxes for every bottle.', 'brimloop' ), 'pouch' ),
			'starter-kits'      => array( __( 'Starter kits', 'brimloop' ), __( 'Forever bottles plus first refills, gift-ready.', 'brimloop' ), 'kit' ),
			'tools-accessories' => array( __( 'Brushes & tools', 'brimloop' ), __( 'Coconut brushes and compostable cloths.', 'brimloop' ), 'brush' ),
		)
	);
}

/**
 * Scents (match the bl_scent taxonomy terms from Brimloop Core).
 *
 * @return array slug => [label, blurb, swatch colour]
 */
function brimloop_scents() {
	return apply_filters(
		'brimloop_scents',
		array(
			'lemon-leaf'      => array( __( 'Lemon leaf', 'brimloop' ), __( 'Bright and green, like zesting a lemon straight off the tree.', 'brimloop' ), '#f9d765' ),
			'mint-mineral'    => array( __( 'Mint & mineral', 'brimloop' ), __( 'Cool spearmint with a clean, stony freshness.', 'brimloop' ), '#9bd0c4' ),
			'bergamot-garden' => array( __( 'Bergamot garden', 'brimloop' ), __( 'Soft bergamot, eucalyptus and a little lavender.', 'brimloop' ), '#efc2a8' ),
			'fragrance-free'  => array( __( 'Fragrance-free', 'brimloop' ), __( 'Nothing added. Kind to sensitive noses and skin.', 'brimloop' ), '#e6e2d6' ),
		)
	);
}

/**
 * Product formats (mirrors Brimloop Core).
 *
 * @return array slug => label
 */
function brimloop_formats() {
	if ( function_exists( 'brimloop_core_formats' ) ) {
		return brimloop_core_formats();
	}
	return array(
		'spray'       => __( 'Ready-to-use spray', 'brimloop' ),
		'liquid'      => __( 'Ready-to-use liquid', 'brimloop' ),
		'concentrate' => __( 'Refill concentrate', 'brimloop' ),
		'tablet'      => __( 'Dissolving tablets', 'brimloop' ),
		'powder'      => __( 'Powder', 'brimloop' ),
		'bar'         => __( 'Solid bar', 'brimloop' ),
		'tool'        => __( 'Tool or accessory', 'brimloop' ),
		'kit'         => __( 'Starter kit', 'brimloop' ),
	);
}

/**
 * URL for a product category slug (shop fallback).
 *
 * @param string $slug Category slug.
 * @return string
 */
function brimloop_category_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return brimloop_shop_url();
}

/**
 * URL for a scent archive (shop filter fallback).
 *
 * @param string $slug Scent slug.
 * @return string
 */
function brimloop_scent_url( $slug ) {
	if ( taxonomy_exists( 'bl_scent' ) ) {
		$term = get_term_by( 'slug', $slug, 'bl_scent' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return add_query_arg( 'scent', $slug, brimloop_shop_url() );
}

/**
 * Shop URL with a safe fallback.
 *
 * @return string
 */
function brimloop_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * Refill finder map: room → category.
 *
 * @return array
 */
function brimloop_quiz_targets() {
	$cats = array();
	foreach ( array(
		'kitchen'  => 'kitchen',
		'bathroom' => 'bathroom',
		'laundry'  => 'laundry',
		'floors'   => 'floors-surfaces',
		'hands'    => 'hand-soap',
		'whole'    => 'starter-kits',
	) as $answer => $slug ) {
		$cats[ $answer ] = brimloop_category_url( $slug );
	}
	return array(
		'categories' => $cats,
		'scents'     => array_keys( brimloop_scents() ),
		'refills'    => brimloop_category_url( 'refills' ),
		'shop'       => brimloop_shop_url(),
	);
}

/**
 * Refill specs for a product (stored by Brimloop Core's product fields).
 *
 * @param int $product_id Product ID.
 * @return array
 */
function brimloop_item_meta( $product_id ) {
	$scent      = '';
	$scent_slug = '';
	if ( taxonomy_exists( 'bl_scent' ) ) {
		$terms = get_the_terms( $product_id, 'bl_scent' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$scent      = $terms[0]->name;
			$scent_slug = $terms[0]->slug;
		}
	}
	$lines   = static function ( $text ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
	};
	$formats = brimloop_formats();
	$format  = (string) get_post_meta( $product_id, '_bl_format', true );
	return array(
		'scent'        => $scent,
		'scent_slug'   => $scent_slug,
		'format'       => $format,
		'format_label' => isset( $formats[ $format ] ) ? $formats[ $format ] : '',
		'size'         => (string) get_post_meta( $product_id, '_bl_size', true ),
		'makes'        => (int) get_post_meta( $product_id, '_bl_makes', true ),
		'saved'        => (int) get_post_meta( $product_id, '_bl_plastic_saved', true ),
		'badge'        => (string) get_post_meta( $product_id, '_bl_badge', true ),
		'surfaces'     => $lines( get_post_meta( $product_id, '_bl_surfaces', true ) ),
		'ingredients'  => $lines( get_post_meta( $product_id, '_bl_ingredients', true ) ),
		'refillable'   => 'yes' === get_post_meta( $product_id, '_bl_refillable', true ),
	);
}

/**
 * Human "makes N bottles" label.
 *
 * @param int $n Bottles.
 * @return string
 */
function brimloop_format_makes( $n ) {
	if ( $n <= 0 ) {
		return '';
	}
	/* translators: %s: number of bottles */
	return sprintf( _n( 'Makes %s bottle', 'Makes %s bottles', $n, 'brimloop' ), number_format_i18n( $n ) );
}

/**
 * Star rating markup (decorative + text for screen readers).
 *
 * @param float $rating Rating 0–5.
 * @param int   $count  Review count (optional).
 * @return string
 */
function brimloop_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$out    = '<span class="stars" style="--rating:' . esc_attr( $rating ) . '" aria-hidden="true"></span>';
	/* translators: %s: rating out of 5 */
	$out .= '<span class="screen-reader-text">' . esc_html( sprintf( __( 'Rated %s out of 5', 'brimloop' ), number_format_i18n( $rating, 1 ) ) ) . '</span>';
	if ( $count ) {
		$out .= '<span class="stars-count">(' . esc_html( number_format_i18n( $count ) ) . ')</span>';
	}
	return '<span class="rating">' . $out . '</span>';
}

/**
 * Cart item count.
 *
 * @return int
 */
function brimloop_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Primary menu fallback.
 */
function brimloop_menu_fallback() {
	$items = array(
		brimloop_shop_url()            => __( 'Shop', 'brimloop' ),
		brimloop_page_url( 'pricing' ) => __( 'Refill Club', 'brimloop' ),
		brimloop_page_url( 'compare' ) => __( 'Compare', 'brimloop' ),
		brimloop_page_url( 'reviews' ) => __( 'Reviews', 'brimloop' ),
		brimloop_page_url( 'booking' ) => __( 'Free consult', 'brimloop' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer menu fallback (help).
 */
function brimloop_footer_help_fallback() {
	$items = array(
		brimloop_page_url( 'track' )   => __( 'Track your order', 'brimloop' ),
		brimloop_page_url( 'promise' ) => __( 'Refill promise & returns', 'brimloop' ),
		brimloop_page_url( 'booking' ) => __( 'Book a free consultation', 'brimloop' ),
		brimloop_page_url( 'pricing' ) => __( 'Pricing & Refill Club', 'brimloop' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer legal links: privacy, terms and returns (only pages that are published).
 */
function brimloop_legal_links() {
	$links = array();
	$ids   = array(
		(int) get_option( 'wp_page_for_privacy_policy' ) => __( 'Privacy', 'brimloop' ),
		function_exists( 'wc_terms_and_conditions_page_id' ) ? (int) wc_terms_and_conditions_page_id() : 0 => __( 'Terms', 'brimloop' ),
		(int) get_option( 'woocommerce_refund_returns_page_id' ) => __( 'Returns', 'brimloop' ),
	);
	foreach ( $ids as $id => $label ) {
		if ( $id && 'publish' === get_post_status( $id ) ) {
			$links[] = sprintf( '<a href="%1$s">%2$s</a>', esc_url( get_permalink( $id ) ), esc_html( $label ) );
		}
	}
	if ( $links ) {
		printf( '<nav class="footer-legal" aria-label="%1$s">%2$s</nav>', esc_attr__( 'Legal', 'brimloop' ), implode( '', $links ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Footer menu fallback (shop).
 */
function brimloop_footer_shop_fallback() {
	echo '<ul class="menu">';
	foreach ( array_slice( brimloop_default_categories(), 0, 6, true ) as $slug => $cat ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( brimloop_category_url( $slug ) ), esc_html( $cat[0] ) );
	}
	echo '</ul>';
}

/**
 * Render a Brimloop Core shortcode, or a friendly notice when the plugin is off.
 *
 * @param string $tag  Shortcode tag.
 * @param string $atts Raw attribute string.
 */
function brimloop_render_feature( $tag, $atts = '' ) {
	if ( shortcode_exists( $tag ) ) {
		echo do_shortcode( '[' . $tag . ( $atts ? ' ' . $atts : '' ) . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<div class="notice-card">' . esc_html__( 'Activate the Brimloop Core plugin (and WooCommerce) to switch this feature on.', 'brimloop' ) . '</div>';
}

/**
 * Newsletter form (posts to Brimloop Core when active).
 *
 * @param string $context Where the form appears.
 */
function brimloop_newsletter_form( $context = 'section' ) {
	$action = admin_url( 'admin-post.php' );
	$status = isset( $_GET['bl_news'] ) ? sanitize_key( wp_unslash( $_GET['bl_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="newsletter-form newsletter-form--<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( $action ); ?>">
		<input type="hidden" name="action" value="brimloop_subscribe">
		<?php wp_nonce_field( 'brimloop_subscribe', 'bl_news_nonce' ); ?>
		<input type="hidden" name="redirect" value="<?php echo esc_url( remove_query_arg( 'bl_news', brimloop_current_url() ) ); ?>">
		<label class="screen-reader-text" for="bl-news-<?php echo esc_attr( $context ); ?>"><?php esc_html_e( 'Email address', 'brimloop' ); ?></label>
		<span class="hp-field" aria-hidden="true"><input type="text" name="bl_website" tabindex="-1" autocomplete="off"></span>
		<input id="bl-news-<?php echo esc_attr( $context ); ?>" type="email" name="email" required placeholder="<?php esc_attr_e( 'Your email address', 'brimloop' ); ?>" autocomplete="email">
		<button class="button button--accent" type="submit"><?php esc_html_e( 'Sign me up', 'brimloop' ); ?></button>
	</form>
	<?php if ( 'ok' === $status ) : ?>
		<p class="form-note form-note--ok" role="status"><?php esc_html_e( 'You are on the list. Your 15% welcome code is on its way.', 'brimloop' ); ?></p>
	<?php elseif ( 'invalid' === $status ) : ?>
		<p class="form-note form-note--error" role="alert"><?php esc_html_e( 'That email address did not look right. Please try again.', 'brimloop' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Absolute URL of the current request.
 *
 * @return string
 */
function brimloop_current_url() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return set_url_scheme( 'http://' . $host . $uri );
}

/**
 * Post meta line.
 */
function brimloop_posted_on() {
	printf(
		'<p class="entry-meta"><time datetime="%1$s">%2$s</time> · %3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( __( '%d min read', 'brimloop' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ) )
	);
}
