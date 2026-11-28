<?php
/**
 * Template helpers: icons, brand, page lookup, catalogue defaults.
 *
 * @package Coverlore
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
function coverlore_icon( $name ) {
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
		'phone'    => '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 18.5h3"/>',
		'magnet'   => '<path d="M6 4v8a6 6 0 0012 0V4"/><path d="M6 8h3M15 8h3M9 4v8a3 3 0 006 0V4"/>',
		'pen'      => '<path d="M4 20l1.2-4.4L15.5 5.3a2 2 0 012.8 0l.4.4a2 2 0 010 2.8L8.4 18.8z"/><path d="M13.5 7.3l3.2 3.2"/>',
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
function coverlore_the_icon( $name ) {
	echo coverlore_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * The Coverlore mark: a phone case with its camera ring, circled by an orbit and a small peach moon.
 *
 * @param int $size Pixel size.
 * @return string
 */
function coverlore_logo_mark( $size = 40 ) {
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<rect x="5" y="5" width="41" height="41" rx="9" fill="#201e20"/>'
		. '<rect x="2" y="2" width="41" height="41" rx="9" fill="#cfcae8" stroke="#201e20" stroke-width="2.2"/>'
		. '<g class="bm-phone" transform="rotate(-12 22.5 23.5)">'
		. '<rect x="13.5" y="8.5" width="18" height="30" rx="5" fill="#f8f7f3" stroke="#201e20" stroke-width="2.2"/>'
		. '<rect x="16.4" y="11.4" width="8.6" height="8.6" rx="2.6" fill="#201e20"/>'
		. '<circle cx="18.85" cy="13.85" r="1.35" fill="#cfcae8"/><circle cx="22.55" cy="17.55" r="1.35" fill="#efb896"/>'
		. '<path d="M19.5 34.2h6" stroke="#201e20" stroke-width="1.8" stroke-linecap="round"/>'
		. '</g>'
		. '<g class="bm-orbit"><path d="M7.5 31.5c4.8 5.4 20.4 4.6 30-3.8" fill="none" stroke="#201e20" stroke-width="2" stroke-linecap="round" stroke-dasharray="5 3.4"/>'
		. '<path d="M36.6 6.2l1.5 3.9 3.9 1.5-3.9 1.5-1.5 3.9-1.5-3.9-3.9-1.5 3.9-1.5z" fill="#d9734e" stroke="#201e20" stroke-width="1.4" stroke-linejoin="round"/></g>'
		. '</svg>';
}

/**
 * Site brand (custom logo or mark + wordmark).
 */
function coverlore_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Coverlore';
	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s">%3$s<span class="brand-text" aria-hidden="true"><span class="brand-word"><span class="brand-word__a">Cover</span><span class="brand-word__b">lore</span></span><span class="brand-tag">%4$s</span></span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'coverlore' ), $site ) ),
		coverlore_logo_mark( 44 ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Phone cases · Accessories', 'coverlore' )
	);
}

/**
 * Page template map for key landing pages.
 *
 * @return array key => [template file, fallback slug]
 */
function coverlore_page_map() {
	return array(
		'booking' => array( 'page-templates/template-booking.php', 'case-studio' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'phone-case-prices' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'phone-case-reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare-phone-cases' ),
		'track'   => array( 'page-templates/template-track-order.php', 'track-order' ),
		'promise' => array( '', 'coverlore-promise' ),
	);
}

/**
 * URL of a key page, found by its template (falls back to slug).
 *
 * @param string $key Page key.
 * @return string
 */
function coverlore_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$map = coverlore_page_map();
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
 * Slugs match the categories created by Coverlore Core's setup tool.
 *
 * @return array slug => [name, short description, art key]
 */
function coverlore_default_categories() {
	return apply_filters(
		'coverlore_default_categories',
		array(
			'everyday-cases'    => array( __( 'Everyday cases', 'coverlore' ), __( 'Soft-touch, drop-tested to 10 ft, in colours worth showing.', 'coverlore' ), 'case' ),
			'custom-cases'      => array( __( 'Make it your own', 'coverlore' ), __( 'Initials, names and photos, printed in our studio.', 'coverlore' ), 'custom' ),
			'slim-clear'        => array( __( 'Slim & clear', 'coverlore' ), __( 'Barely-there cases that stay clear.', 'coverlore' ), 'clear' ),
			'rugged-cases'      => array( __( 'Rugged cases', 'coverlore' ), __( 'Drop-tested up to 20 ft.', 'coverlore' ), 'rugged' ),
			'wallets-folios'    => array( __( 'Wallets & folios', 'coverlore' ), __( 'Cards, cash and phone in one.', 'coverlore' ), 'wallet' ),
			'straps-charms'     => array( __( 'Straps & charms', 'coverlore' ), __( 'Little extras that clip on.', 'coverlore' ), 'strap' ),
			'chargers-magsafe'  => array( __( 'Chargers & MagSafe', 'coverlore' ), __( 'Snap-on charging and grips.', 'coverlore' ), 'charger' ),
			'screen-protection' => array( __( 'Screen protection', 'coverlore' ), __( 'Glass that goes on straight.', 'coverlore' ), 'screen' ),
		)
	);
}

/**
 * Devices (match the cl_device taxonomy terms from Coverlore Core).
 *
 * @return array slug => [label, blurb, swatch colour]
 */
function coverlore_devices() {
	return apply_filters(
		'coverlore_devices',
		array(
			'iphone-16-pro' => array( __( 'iPhone 16 Pro', 'coverlore' ), __( 'Cut for the camera control button and the bigger lens ring.', 'coverlore' ), '#cfcae8' ),
			'iphone-16'     => array( __( 'iPhone 16', 'coverlore' ), __( 'Every case, wallet and protector, made to measure.', 'coverlore' ), '#efb896' ),
			'galaxy-s25'    => array( __( 'Galaxy S25', 'coverlore' ), __( 'Raised camera lips and Qi2-ready magnet rings.', 'coverlore' ), '#b9db6b' ),
			'pixel-9'       => array( __( 'Pixel 9', 'coverlore' ), __( 'Shaped around the camera bar, clear to custom.', 'coverlore' ), '#eee7dd' ),
		)
	);
}

/**
 * Product styles (mirrors Coverlore Core).
 *
 * @return array slug => label
 */
function coverlore_styles() {
	if ( function_exists( 'coverlore_core_styles' ) ) {
		return coverlore_core_styles();
	}
	return array(
		'slim'     => __( 'Slim case', 'coverlore' ),
		'everyday' => __( 'Everyday protection', 'coverlore' ),
		'rugged'   => __( 'Rugged case', 'coverlore' ),
		'clear'    => __( 'Clear case', 'coverlore' ),
		'wallet'   => __( 'Wallet or folio', 'coverlore' ),
		'strap'    => __( 'Strap or charm', 'coverlore' ),
		'power'    => __( 'Charger or MagSafe', 'coverlore' ),
		'screen'   => __( 'Screen protector', 'coverlore' ),
		'bundle'   => __( 'Bundle', 'coverlore' ),
	);
}

/**
 * URL for a product category slug (shop fallback).
 *
 * @param string $slug Category slug.
 * @return string
 */
function coverlore_category_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return coverlore_shop_url();
}

/**
 * URL for a device archive (shop filter fallback).
 *
 * @param string $slug Device slug.
 * @return string
 */
function coverlore_device_url( $slug ) {
	if ( taxonomy_exists( 'cl_device' ) ) {
		$term = get_term_by( 'slug', $slug, 'cl_device' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return add_query_arg( 'device', $slug, coverlore_shop_url() );
}

/**
 * Shop URL with a safe fallback.
 *
 * @return string
 */
function coverlore_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * Case finder targets: the shop (filtered by phone and style), the custom collection and the extras.
 *
 * @return array
 */
function coverlore_quiz_targets() {
	return array(
		'devices' => array_keys( coverlore_devices() ),
		'custom'  => coverlore_category_url( 'custom-cases' ),
		'extras'  => coverlore_category_url( 'straps-charms' ),
		'shop'    => coverlore_shop_url(),
	);
}

/**
 * Case specs for a product (stored by Coverlore Core's product fields).
 *
 * @param int $product_id Product ID.
 * @return array
 */
function coverlore_item_meta( $product_id ) {
	$device      = '';
	$device_slug = '';
	$devices     = array();
	if ( taxonomy_exists( 'cl_device' ) ) {
		$terms = get_the_terms( $product_id, 'cl_device' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$devices     = wp_list_pluck( $terms, 'name', 'slug' );
			$device_slug = $terms[0]->slug;
			/* translators: %d: number of phone models */
			$device = 1 === count( $terms ) ? $terms[0]->name : sprintf( _n( 'Fits %d phone', 'Fits %d phones', count( $terms ), 'coverlore' ), count( $terms ) );
		}
	}
	$lines   = static function ( $text ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
	};
	$styles = coverlore_styles();
	$style  = (string) get_post_meta( $product_id, '_cl_style', true );
	return array(
		'device'        => $device,
		'device_slug'   => $device_slug,
		'devices'       => $devices,
		'style'       => $style,
		'style_label' => isset( $styles[ $style ] ) ? $styles[ $style ] : '',
		'finish'         => (string) get_post_meta( $product_id, '_cl_finish', true ),
		'drop'        => (int) get_post_meta( $product_id, '_cl_drop', true ),
		'recycled'        => (int) get_post_meta( $product_id, '_cl_recycled', true ),
		'badge'        => (string) get_post_meta( $product_id, '_cl_badge', true ),
		'features'     => $lines( get_post_meta( $product_id, '_cl_features', true ) ),
		'materials'  => $lines( get_post_meta( $product_id, '_cl_materials', true ) ),
		'custom'   => 'yes' === get_post_meta( $product_id, '_cl_custom', true ),
	);
}

/**
 * Human "drop-tested to N ft" label.
 *
 * @param int $n Feet.
 * @return string
 */
function coverlore_style_drop( $n ) {
	if ( $n <= 0 ) {
		return '';
	}
	/* translators: %s: drop height in feet */
	return sprintf( __( 'Drop-tested to %s ft', 'coverlore' ), number_format_i18n( $n ) );
}

/**
 * Star rating markup (decorative + text for screen readers).
 *
 * @param float $rating Rating 0–5.
 * @param int   $count  Review count (optional).
 * @return string
 */
function coverlore_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$out    = '<span class="stars" style="--rating:' . esc_attr( $rating ) . '" aria-hidden="true"></span>';
	/* translators: %s: rating out of 5 */
	$out .= '<span class="screen-reader-text">' . esc_html( sprintf( __( 'Rated %s out of 5', 'coverlore' ), number_format_i18n( $rating, 1 ) ) ) . '</span>';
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
function coverlore_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Primary menu fallback.
 */
function coverlore_menu_fallback() {
	$items = array(
		coverlore_shop_url()            => __( 'Shop', 'coverlore' ),
		coverlore_page_url( 'pricing' ) => __( 'Prices', 'coverlore' ),
		coverlore_page_url( 'compare' ) => __( 'Compare', 'coverlore' ),
		coverlore_page_url( 'reviews' ) => __( 'Reviews', 'coverlore' ),
		coverlore_page_url( 'booking' ) => __( 'Case Studio', 'coverlore' ),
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
function coverlore_footer_help_fallback() {
	$items = array(
		coverlore_page_url( 'track' )   => __( 'Track your order', 'coverlore' ),
		coverlore_page_url( 'promise' ) => __( 'Returns & warranty', 'coverlore' ),
		coverlore_page_url( 'booking' ) => __( 'Book a design session', 'coverlore' ),
		coverlore_page_url( 'pricing' ) => __( 'Prices & Upgrade Pass', 'coverlore' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Footer menu fallback (shop).
 */
function coverlore_footer_shop_fallback() {
	echo '<ul class="menu">';
	foreach ( array_slice( coverlore_default_categories(), 0, 6, true ) as $slug => $cat ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( coverlore_category_url( $slug ) ), esc_html( $cat[0] ) );
	}
	echo '</ul>';
}

/**
 * Render a Coverlore Core shortcode, or a friendly notice when the plugin is off.
 *
 * @param string $tag  Shortcode tag.
 * @param string $atts Raw attribute string.
 */
function coverlore_render_feature( $tag, $atts = '' ) {
	if ( shortcode_exists( $tag ) ) {
		echo do_shortcode( '[' . $tag . ( $atts ? ' ' . $atts : '' ) . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<div class="notice-card">' . esc_html__( 'Activate the Coverlore Core plugin (and WooCommerce) to switch this feature on.', 'coverlore' ) . '</div>';
}

/**
 * Newsletter form (posts to Coverlore Core when active).
 *
 * @param string $context Where the form appears.
 */
function coverlore_newsletter_form( $context = 'section' ) {
	$action = admin_url( 'admin-post.php' );
	$status = isset( $_GET['cl_news'] ) ? sanitize_key( wp_unslash( $_GET['cl_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="newsletter-form newsletter-form--<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( $action ); ?>">
		<input type="hidden" name="action" value="coverlore_subscribe">
		<?php wp_nonce_field( 'coverlore_subscribe', 'cl_news_nonce' ); ?>
		<input type="hidden" name="redirect" value="<?php echo esc_url( remove_query_arg( 'cl_news', coverlore_current_url() ) ); ?>">
		<label class="screen-reader-text" for="cl-news-<?php echo esc_attr( $context ); ?>"><?php esc_html_e( 'Email address', 'coverlore' ); ?></label>
		<span class="hp-field" aria-hidden="true"><input type="text" name="cl_website" tabindex="-1" autocomplete="off"></span>
		<input id="cl-news-<?php echo esc_attr( $context ); ?>" type="email" name="email" required placeholder="<?php esc_attr_e( 'Your email address', 'coverlore' ); ?>" autocomplete="email">
		<button class="button button--accent" type="submit"><?php esc_html_e( 'Sign me up', 'coverlore' ); ?></button>
	</form>
	<?php if ( 'ok' === $status ) : ?>
		<p class="form-note form-note--ok" role="status"><?php esc_html_e( 'You are on the list. Your 10% welcome code is on its way.', 'coverlore' ); ?></p>
	<?php elseif ( 'invalid' === $status ) : ?>
		<p class="form-note form-note--error" role="alert"><?php esc_html_e( 'That email address did not look right. Please try again.', 'coverlore' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Absolute URL of the current request.
 *
 * @return string
 */
function coverlore_current_url() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return set_url_scheme( 'http://' . $host . $uri );
}

/**
 * Post meta line.
 */
function coverlore_posted_on() {
	printf(
		'<p class="entry-meta"><time datetime="%1$s">%2$s</time> · %3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( __( '%d min read', 'coverlore' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ) )
	);
}
