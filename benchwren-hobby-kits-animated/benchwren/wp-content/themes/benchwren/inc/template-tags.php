<?php
/**
 * Template helpers: icons, brand, page lookup, catalogue defaults.
 *
 * @package Benchwren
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
function benchwren_icon( $name ) {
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
		'pieces'   => '<path d="M4 4h6v2.2a1.8 1.8 0 103.6 0V4H20v6h-2.2a1.8 1.8 0 100 3.6H20V20H4z"/>',
		'video'    => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10.5l5-3v9l-5-3"/>',
		'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'leaf'     => '<path d="M5 19c0-8 5.5-13 15-14-1 9.5-6 15-14 15"/><path d="M5 19c3-4 6-6.5 9.5-8.5"/>',
		'wrench'   => '<path d="M14.5 6.5a4 4 0 015.2 5l-8.8 8.8a2.2 2.2 0 01-3.1-3.1l8.8-8.8z" transform="rotate(0)"/><path d="M14.5 6.5L18 3l3 3-3.5 3.5"/>',
		'gift'     => '<rect x="3.5" y="9" width="17" height="11.5" rx="1"/><path d="M2.5 9h19M12 9v11.5M12 9c-1.5-4-6-4-6-1.5S10 9 12 9zM12 9c1.5-4 6-4 6-1.5S14 9 12 9z"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'mail'     => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/>',
		'spark'    => '<path d="M12 3v5M12 16v5M3 12h5M16 12h5M6 6l3 3M15 15l3 3M18 6l-3 3M9 15l-3 3"/>',
		'columns'  => '<rect x="3.5" y="4" width="7" height="16" rx="1.5"/><rect x="13.5" y="4" width="7" height="16" rx="1.5"/>',
		'level'    => '<path d="M5 20v-5M10 20v-9M15 20V7M20 20V3"/>',
		'heart'    => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0112 7.4 4.3 4.3 0 0119.5 10c0 5.4-7.5 10-7.5 10z"/>',
		'pin'      => '<path d="M12 21s6.5-6 6.5-11a6.5 6.5 0 10-13 0c0 5 6.5 11 6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
		'refresh'  => '<path d="M20 12a8 8 0 11-2.4-5.7M20 4v5h-5"/>',
		'lock'     => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V7.5a4 4 0 018 0v3"/>',
		'brush'    => '<path d="M19.5 3.5l-9 9M9 13.5c-2.5 0-4 1.6-4 4 0 1.5-.8 2.6-2 3 3.5.6 8-.6 8-4.5"/>',
		'tag'      => '<path d="M3.5 12.3V4.6a1.1 1.1 0 011.1-1.1h7.7l8.2 8.2a1.1 1.1 0 010 1.6l-7.3 7.3a1.1 1.1 0 01-1.6 0z"/><circle cx="8.2" cy="8.2" r="1.5"/>',
		'notes'    => '<path d="M6 3.5h9l3.5 3.5v13.5H6z"/><path d="M15 3.5V7h3.5M9 11.5h6M9 15h6M9 18.5h3.5"/>',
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
function benchwren_the_icon( $name ) {
	echo benchwren_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

/**
 * The Benchwren mark: a faceted wren (like a model-kit build) perched on a workbench.
 *
 * @param int $size Pixel size.
 * @return string
 */
function benchwren_logo_mark( $size = 40 ) {
	return '<svg class="brand-mark" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false">'
		. '<g class="bm-bird">'
		. '<polygon class="bm-tail" points="7,9 15.5,25 19.5,21" fill="#c9a24a"/>'
		. '<polygon class="bm-back" points="15.5,25 19.5,21 28,17 31,26" fill="#e0562b"/>'
		. '<g class="bm-head"><polygon points="28,17 35.5,15.5 38.5,21 31,26" fill="#b5401c"/>'
		. '<polygon points="38,18.6 44,20.4 38.5,21.6" fill="#1d2a24"/>'
		. '<circle class="bm-eye" cx="34.4" cy="19" r="1.15" fill="#fbf7ef"/></g>'
		. '<polygon class="bm-belly" points="15.5,25 31,26 26.5,34.5 19,33" fill="#f1a27f"/>'
		. '<path class="bm-legs" d="M21.5 33.6l-.8 4.4M26.2 34.2l.9 3.8" stroke="#1d2a24" stroke-width="1.4" stroke-linecap="round"/>'
		. '</g>'
		. '<g class="bm-bench"><rect x="5" y="38" width="38" height="3.2" rx="1.6" fill="#1d2a24"/>'
		. '<rect x="9" y="40" width="3" height="6" rx="1" fill="#1d2a24"/><rect x="36" y="40" width="3" height="6" rx="1" fill="#1d2a24"/></g>'
		. '</svg>';
}

/**
 * Site brand (custom logo or mark + wordmark).
 */
function benchwren_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$word = trim( (string) benchwren_opt( 'brand_word' ) );
	$word = '' !== $word ? $word : 'Benchwren';
	$tag  = trim( (string) benchwren_opt( 'brand_tagline' ) );
	$site = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : $word;

	// Two-tone wordmark: "Bench" + "wren" (or the whole word if it doesn't start with "Bench").
	if ( 0 === stripos( $word, 'bench' ) && strlen( $word ) > 5 ) {
		$word_html = '<span class="brand-word__a">' . esc_html( substr( $word, 0, 5 ) ) . '</span><span class="brand-word__b">' . esc_html( substr( $word, 5 ) ) . '</span>';
	} else {
		$word_html = '<span class="brand-word__a">' . esc_html( $word ) . '</span>';
	}

	printf(
		'<a class="brand" href="%1$s" rel="home" aria-label="%2$s"><span class="brand-badge" aria-hidden="true">%3$s</span><span class="brand-text" aria-hidden="true"><span class="brand-word">%4$s</span>%5$s</span></a>',
		esc_url( home_url( '/' ) ),
		/* translators: %s: site name */
		esc_attr( sprintf( __( '%s home', 'benchwren' ), $site ) ),
		benchwren_logo_mark( 34 ), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		$word_html, // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
		'' !== $tag ? '<span class="brand-tag">' . esc_html( $tag ) . '</span>' : ''
	);
}

/**
 * Icon for a primary-menu link, guessed from its URL and label.
 *
 * @param string $url   Link URL.
 * @param string $label Link label.
 * @return string Icon key.
 */
function benchwren_nav_icon_for( $url, $label ) {
	// Only look at the part of the URL after the site root (the domain/folder may contain "kits" etc.).
	$path = (string) wp_parse_url( $url, PHP_URL_PATH ) . ' ' . (string) wp_parse_url( $url, PHP_URL_QUERY );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' !== $base && 0 === strpos( $path, $base ) ) {
		$path = substr( $path, strlen( $base ) );
	}
	$hay = strtolower( $path . ' ' . $label );
	$map = array(
		'build-along|booking|session' => 'video',
		'pricing|price|club'          => 'tag',
		'compare'                     => 'columns',
		'review'                      => 'star',
		'build-notes|blog|journal'    => 'notes',
		'track'                       => 'truck',
		'promise'                     => 'shield',
		'shop|kits|product'           => 'bag',
	);
	foreach ( $map as $pattern => $icon ) {
		if ( preg_match( '/' . $pattern . '/', $hay ) ) {
			return $icon;
		}
	}
	return 'spark';
}

/**
 * Wrap primary-menu labels with an icon and a label span.
 *
 * @param string   $title Menu item title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @param int      $depth Depth.
 * @return string
 */
function benchwren_nav_item_title( $title, $item, $args, $depth ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || $depth > 0 ) {
		return $title;
	}
	return '<span class="nav-ico">' . benchwren_icon( benchwren_nav_icon_for( $item->url, wp_strip_all_tags( $title ) ) ) . '</span><span class="nav-label">' . $title . '</span>';
}
add_filter( 'nav_menu_item_title', 'benchwren_nav_item_title', 10, 4 );

/**
 * Page template map for key landing pages.
 *
 * @return array key => [template file, fallback slug]
 */
function benchwren_page_map() {
	return array(
		'booking' => array( 'page-templates/template-booking.php', 'build-along-sessions' ),
		'pricing' => array( 'page-templates/template-pricing.php', 'hobby-kit-pricing' ),
		'reviews' => array( 'page-templates/template-reviews.php', 'hobby-kit-reviews' ),
		'compare' => array( 'page-templates/template-compare.php', 'compare-hobby-kits' ),
		'track'   => array( 'page-templates/template-track-order.php', 'track-order' ),
		'promise' => array( '', 'bench-promise' ),
	);
}

/**
 * URL of a key page, found by its template (falls back to slug).
 *
 * @param string $key Page key.
 * @return string
 */
function benchwren_page_url( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$map = benchwren_page_map();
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
 * Default kit categories (used for home tiles, illustrations and quiz).
 * Slugs match the categories created by Benchwren Core's setup tool.
 *
 * @return array slug => [name, short description, art key]
 */
function benchwren_default_categories() {
	return apply_filters(
		'benchwren_default_categories',
		array(
			'mechanical-wood-models' => array( __( 'Mechanical wood models', 'benchwren' ), __( 'Laser-cut birch kits with gears that really turn.', 'benchwren' ), 'gear' ),
			'ship-scale-models'      => array( __( 'Ships & scale models', 'benchwren' ), __( 'Plank-on-frame hulls, rigging and brass fittings.', 'benchwren' ), 'ship' ),
			'miniature-painting'     => array( __( 'Miniature painting', 'benchwren' ), __( 'Sculpted figures, curated paints and fine brushes.', 'benchwren' ), 'mini' ),
			'embroidery-stitch'      => array( __( 'Embroidery & stitch', 'benchwren' ), __( 'Printed linen, hand-dyed threads and a beech hoop.', 'benchwren' ), 'hoop' ),
			'leathercraft'           => array( __( 'Leathercraft', 'benchwren' ), __( 'Veg-tan leather, pre-punched panels and waxed thread.', 'benchwren' ), 'leather' ),
			'terrariums-botanicals'  => array( __( 'Terrariums & botanicals', 'benchwren' ), __( 'Glass, mosses and layered substrates for small worlds.', 'benchwren' ), 'jar' ),
			'watercolour-ink'        => array( __( 'Watercolour & ink', 'benchwren' ), __( 'Pan paints, cotton paper and guided projects.', 'benchwren' ), 'palette' ),
			'refills-tools'          => array( __( 'Refills & tools', 'benchwren' ), __( 'Spare parts, paints, blades and bench tools.', 'benchwren' ), 'tools' ),
		)
	);
}

/**
 * Skill levels (match the bw_skill taxonomy terms from Benchwren Core).
 *
 * @return array slug => [label, blurb, time]
 */
function benchwren_skill_levels() {
	return apply_filters(
		'benchwren_skill_levels',
		array(
			'first-build'    => array( __( 'First build', 'benchwren' ), __( 'Never built a kit? Numbered parts, picture-led steps and a free build-along video.', 'benchwren' ), __( '2–6 hours', 'benchwren' ) ),
			'weekend-maker'  => array( __( 'Weekend maker', 'benchwren' ), __( 'You have a few builds behind you and want finer detail and a bigger finished piece.', 'benchwren' ), __( '6–15 hours', 'benchwren' ) ),
			'master-bench'   => array( __( 'Master bench', 'benchwren' ), __( 'Heirloom projects with hundreds of parts, rigging, weathering and real patience.', 'benchwren' ), __( '15+ hours', 'benchwren' ) ),
		)
	);
}

/**
 * URL for a product category slug (shop fallback).
 *
 * @param string $slug Category slug.
 * @return string
 */
function benchwren_category_url( $slug ) {
	if ( taxonomy_exists( 'product_cat' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return benchwren_shop_url();
}

/**
 * URL for a skill level archive (shop filter fallback).
 *
 * @param string $slug Skill slug.
 * @return string
 */
function benchwren_skill_url( $slug ) {
	if ( taxonomy_exists( 'bw_skill' ) ) {
		$term = get_term_by( 'slug', $slug, 'bw_skill' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
	}
	return add_query_arg( 'skill', $slug, benchwren_shop_url() );
}

/**
 * Shop URL with a safe fallback.
 *
 * @return string
 */
function benchwren_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/shop/' );
}

/**
 * Kit finder quiz map: interest → category, time → skill.
 *
 * @return array
 */
function benchwren_quiz_targets() {
	$cats = array();
	foreach ( array(
		'mechanical' => 'mechanical-wood-models',
		'ships'      => 'ship-scale-models',
		'paint'      => 'miniature-painting',
		'stitch'     => 'embroidery-stitch',
		'leather'    => 'leathercraft',
		'living'     => 'terrariums-botanicals',
		'art'        => 'watercolour-ink',
	) as $answer => $slug ) {
		$cats[ $answer ] = benchwren_category_url( $slug );
	}
	return array(
		'categories' => $cats,
		'skills'     => array_keys( benchwren_skill_levels() ),
		'shop'       => benchwren_shop_url(),
	);
}

/**
 * Kit specs for a product (stored by Benchwren Core's product fields).
 *
 * @param int $product_id Product ID.
 * @return array
 */
function benchwren_kit_meta( $product_id ) {
	$skill      = '';
	$skill_slug = '';
	if ( taxonomy_exists( 'bw_skill' ) ) {
		$terms = get_the_terms( $product_id, 'bw_skill' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$skill      = $terms[0]->name;
			$skill_slug = $terms[0]->slug;
		}
	}
	$lines = static function ( $text ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
	};
	return array(
		'skill'      => $skill,
		'skill_slug' => $skill_slug,
		'hours'      => (float) get_post_meta( $product_id, '_bw_build_hours', true ),
		'pieces'     => (int) get_post_meta( $product_id, '_bw_pieces', true ),
		'age'        => (string) get_post_meta( $product_id, '_bw_age', true ),
		'size'       => (string) get_post_meta( $product_id, '_bw_finished_size', true ),
		'designer'   => (string) get_post_meta( $product_id, '_bw_designer', true ),
		'in_box'     => $lines( get_post_meta( $product_id, '_bw_in_box', true ) ),
		'tools'      => $lines( get_post_meta( $product_id, '_bw_tools_needed', true ) ),
		'session'    => 'yes' === get_post_meta( $product_id, '_bw_build_along', true ),
	);
}

/**
 * Human build time, e.g. "8 hrs".
 *
 * @param float $hours Hours.
 * @return string
 */
function benchwren_format_hours( $hours ) {
	if ( $hours <= 0 ) {
		return '';
	}
	/* translators: %s: number of hours */
	return sprintf( _n( '%s hr', '%s hrs', (int) ceil( $hours ), 'benchwren' ), number_format_i18n( $hours, floor( $hours ) == $hours ? 0 : 1 ) ); // phpcs:ignore Universal.Operators.StrictComparisons
}

/**
 * Star rating markup (decorative + text for screen readers).
 *
 * @param float $rating Rating 0–5.
 * @param int   $count  Review count (optional).
 * @return string
 */
function benchwren_stars( $rating, $count = 0 ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$out    = '<span class="stars" style="--rating:' . esc_attr( $rating ) . '" aria-hidden="true"></span>';
	/* translators: %s: rating out of 5 */
	$out .= '<span class="screen-reader-text">' . esc_html( sprintf( __( 'Rated %s out of 5', 'benchwren' ), number_format_i18n( $rating, 1 ) ) ) . '</span>';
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
function benchwren_cart_count() {
	if ( function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/**
 * Primary menu fallback.
 */
function benchwren_menu_fallback() {
	$items = array(
		benchwren_shop_url()            => __( 'Shop kits', 'benchwren' ),
		benchwren_page_url( 'booking' ) => __( 'Build-along', 'benchwren' ),
		benchwren_page_url( 'pricing' ) => __( 'Pricing', 'benchwren' ),
		benchwren_page_url( 'compare' ) => __( 'Compare', 'benchwren' ),
		benchwren_page_url( 'reviews' ) => __( 'Reviews', 'benchwren' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li class="menu-item"><a href="%1$s"><span class="nav-ico">%3$s</span><span class="nav-label">%2$s</span></a></li>',
			esc_url( $url ),
			esc_html( $label ),
			benchwren_icon( benchwren_nav_icon_for( $url, $label ) ) // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		);
	}
	echo '</ul>';
}

/**
 * Footer menu fallback (help).
 */
function benchwren_footer_help_fallback() {
	$items = array(
		benchwren_page_url( 'track' )   => __( 'Track your order', 'benchwren' ),
		benchwren_page_url( 'promise' ) => __( 'Bench promise & spare parts', 'benchwren' ),
		benchwren_page_url( 'booking' ) => __( 'Book a build-along', 'benchwren' ),
		benchwren_page_url( 'pricing' ) => __( 'Pricing & Bench Club', 'benchwren' ),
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
function benchwren_footer_shop_fallback() {
	echo '<ul class="menu">';
	foreach ( array_slice( benchwren_default_categories(), 0, 6, true ) as $slug => $cat ) {
		printf( '<li class="menu-item"><a href="%1$s">%2$s</a></li>', esc_url( benchwren_category_url( $slug ) ), esc_html( $cat[0] ) );
	}
	echo '</ul>';
}

/**
 * Render a Benchwren Core shortcode, or a friendly notice when the plugin is off.
 *
 * @param string $tag  Shortcode tag.
 * @param string $atts Raw attribute string.
 */
function benchwren_render_feature( $tag, $atts = '' ) {
	if ( shortcode_exists( $tag ) ) {
		echo do_shortcode( '[' . $tag . ( $atts ? ' ' . $atts : '' ) . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<div class="notice-card">' . esc_html__( 'Activate the Benchwren Core plugin (and WooCommerce) to switch this feature on.', 'benchwren' ) . '</div>';
}

/**
 * Newsletter form (posts to Benchwren Core when active).
 *
 * @param string $context Where the form appears.
 */
function benchwren_newsletter_form( $context = 'section' ) {
	$action = admin_url( 'admin-post.php' );
	$status = isset( $_GET['bw_news'] ) ? sanitize_key( wp_unslash( $_GET['bw_news'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="newsletter-form newsletter-form--<?php echo esc_attr( $context ); ?>" method="post" action="<?php echo esc_url( $action ); ?>">
		<input type="hidden" name="action" value="benchwren_subscribe">
		<?php wp_nonce_field( 'benchwren_subscribe', 'bw_news_nonce' ); ?>
		<input type="hidden" name="redirect" value="<?php echo esc_url( remove_query_arg( 'bw_news', benchwren_current_url() ) ); ?>">
		<label class="screen-reader-text" for="bw-news-<?php echo esc_attr( $context ); ?>"><?php esc_html_e( 'Email address', 'benchwren' ); ?></label>
		<span class="hp-field" aria-hidden="true"><input type="text" name="bw_website" tabindex="-1" autocomplete="off"></span>
		<input id="bw-news-<?php echo esc_attr( $context ); ?>" type="email" name="email" required placeholder="<?php esc_attr_e( 'you@example.com', 'benchwren' ); ?>" autocomplete="email">
		<button class="button button--accent" type="submit"><?php esc_html_e( 'Join', 'benchwren' ); ?></button>
	</form>
	<?php if ( 'ok' === $status ) : ?>
		<p class="form-note form-note--ok" role="status"><?php esc_html_e( 'You are on the list. Check your inbox for the free first-build guide.', 'benchwren' ); ?></p>
	<?php elseif ( 'invalid' === $status ) : ?>
		<p class="form-note form-note--error" role="alert"><?php esc_html_e( 'That email address did not look right. Please try again.', 'benchwren' ); ?></p>
	<?php endif; ?>
	<?php
}

/**
 * Absolute URL of the current request.
 *
 * @return string
 */
function benchwren_current_url() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : wp_parse_url( home_url(), PHP_URL_HOST );
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	return set_url_scheme( 'http://' . $host . $uri );
}

/**
 * Post meta line.
 */
function benchwren_posted_on() {
	printf(
		'<p class="entry-meta"><time datetime="%1$s">%2$s</time> · %3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %d: minutes */
		esc_html( sprintf( __( '%d min read', 'benchwren' ), max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) ) ) )
	);
}
