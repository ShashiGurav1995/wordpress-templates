<?php
/**
 * Crumbwright template helpers: logo, icons, illustrations, page lookup, FAQ + schema.
 *
 * @package Crumbwright
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Crumbwright mark: an ear of wheat that curls into a "C", with a sugar sparkle in its open side.
 *
 * @return string SVG markup.
 */
function crumbwright_logo_mark() {
	return '<svg class="cw-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'
		. '<rect width="64" height="64" rx="18" fill="#3b241a"/>'
		. '<path d="M37.3 18.4C30 15 19 18 16.7 32c-1.6 10 6 17.6 15.5 17 4-.3 7-1.7 9.3-4" fill="none" stroke="#7a4a2c" stroke-width="1.6" stroke-linecap="round"/>'
		. '<ellipse cx="37.3" cy="18.4" rx="3.1" ry="5.4" transform="rotate(92 37.3 18.4)" fill="#f2c46d"/>'
		. '<ellipse cx="29.3" cy="17.7" rx="3.1" ry="5.4" transform="rotate(98 29.3 17.7)" fill="#d98b3a"/>'
		. '<ellipse cx="22" cy="21.1" rx="3.1" ry="5.4" transform="rotate(32 22 21.1)" fill="#f2c46d"/>'
		. '<ellipse cx="17.4" cy="27.7" rx="3.1" ry="5.4" transform="rotate(38 17.4 27.7)" fill="#d98b3a"/>'
		. '<ellipse cx="16.7" cy="35.7" rx="3.1" ry="5.4" transform="rotate(-28 16.7 35.7)" fill="#f2c46d"/>'
		. '<ellipse cx="20.1" cy="43" rx="3.1" ry="5.4" transform="rotate(-22 20.1 43)" fill="#d98b3a"/>'
		. '<ellipse cx="26.7" cy="47.6" rx="3.1" ry="5.4" transform="rotate(-88 26.7 47.6)" fill="#f2c46d"/>'
		. '<ellipse cx="34.7" cy="48.3" rx="3.1" ry="5.4" transform="rotate(-82 34.7 48.3)" fill="#d98b3a"/>'
		. '<path d="M41.5 45.5c2.2 1.6 4.6 2.2 7.4 1.6" fill="none" stroke="#f2c46d" stroke-width="1.8" stroke-linecap="round"/>'
		. '<path d="M40.4 15.6 47 10.8M39.6 13.4l3.6-6" stroke="#f2c46d" stroke-width="1.3" stroke-linecap="round"/>'
		. '<path d="M43.5 26.5l1.3 3.6 3.6 1.3-3.6 1.3-1.3 3.6-1.3-3.6-3.6-1.3 3.6-1.3z" fill="#fbf4e6"/>'
		. '</svg>';
}

/**
 * Brand lockup (mark + wordmark). Uses the Custom Logo when one is uploaded.
 *
 * @param bool $link Wrap in a home link.
 */
function crumbwright_brand( $link = true ) {
	if ( $link && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name  = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Crumbwright';
	$inner = crumbwright_logo_mark()
		. '<span class="cw-brand__text"><span class="cw-brand__name">' . esc_html( $name ) . '</span>'
		. '<span class="cw-brand__tag">' . esc_html__( 'Specialty Baking Pantry', 'crumbwright' ) . '</span></span>';
	if ( $link ) {
		echo '<a class="cw-brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $inner . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<span class="cw-brand">' . $inner . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Line icons.
 *
 * @param string $name Icon key.
 * @return string
 */
function crumbwright_icon( $name ) {
	$paths = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'cart'      => '<path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.5L21 8H6"/><circle cx="10" cy="20.5" r="1.2"/><circle cx="17" cy="20.5" r="1.2"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'truck'     => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'wheat'     => '<path d="M12 22V8"/><path d="M12 8c-2-1-3-3-3-5 2 0 3 1.5 3 3.5M12 8c2-1 3-3 3-5-2 0-3 1.5-3 3.5"/><path d="M12 13c-2.5-.5-4-2.5-4-4.5 2.2 0 4 1.6 4 4M12 13c2.5-.5 4-2.5 4-4.5-2.2 0-4 1.6-4 4M12 18c-2.5-.5-4-2.5-4-4.5 2.2 0 4 1.6 4 4M12 18c2.5-.5 4-2.5 4-4.5-2.2 0-4 1.6-4 4"/>',
		'shield'    => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'repeat'    => '<path d="M17 2l3 3-3 3"/><path d="M4 11V9a4 4 0 0 1 4-4h12"/><path d="M7 22l-3-3 3-3"/><path d="M20 13v2a4 4 0 0 1-4 4H4"/>',
		'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'filter'    => '<path d="M4 5h16l-6 7v6l-4 2v-8z"/>',
		'snow'      => '<path d="M12 2v20M4.5 6.5l15 11M19.5 6.5l-15 11"/><path d="M9.5 3.5 12 5l2.5-1.5M9.5 20.5 12 19l2.5 1.5"/>',
		'scale'     => '<path d="M12 4v16M5 20h14"/><path d="M6 8h12"/><path d="M6 8l-3 6a3 3 0 0 0 6 0zM18 8l-3 6a3 3 0 0 0 6 0z"/>',
		'pin'       => '<path d="M12 22s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'chef'      => '<path d="M7 14v6h10v-6"/><path d="M7 14a4 4 0 0 1-1-7.9A4.5 4.5 0 0 1 12 3a4.5 4.5 0 0 1 6 3.1A4 4 0 0 1 17 14z"/><path d="M7 17h10"/>',
		'star'      => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'compare'   => '<path d="M8 3v18M16 3v18"/><path d="M3 8h5M16 16h5"/>',
		'gift'      => '<rect x="3" y="9" width="18" height="12" rx="1"/><path d="M3 13h18M12 9v12"/><path d="M12 9c-2-4-6-4-6-1.5S9 9 12 9c3 0 6 .5 6-1.5S14 5 12 9z"/>',
	);
	$p = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['wheat'];
	return '<svg class="cw-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Illustrated product art used when a product (or category) has no photo yet.
 *
 * @param string $kind sack|tin|bar|bottle|jar|pouch|shaker|tub|box.
 * @param string $fit  slice (fill and crop, default) or meet (show whole artwork).
 * @return string
 */
function crumbwright_illustration( $kind, $fit = 'slice' ) {
	$bg = array(
		'sack'   => '#f3e3c3',
		'tin'    => '#efe1cf',
		'bar'    => '#ecd6c6',
		'bottle' => '#f1e6cf',
		'jar'    => '#f6e8d2',
		'pouch'  => '#e6ecd5',
		'shaker' => '#f6dde3',
		'tub'    => '#e9e4f0',
		'box'    => '#f3dccb',
	);
	$art = array(
		'sack'   => '<path d="M70 54c-6 18-12 46-6 70 2 8 10 12 36 12s34-4 36-12c6-24 0-52-6-70z" fill="#fffaf1" stroke="#3b241a" stroke-width="3"/><path d="M72 54c8-6 48-6 56 0l-6-14c-12-4-32-4-44 0z" fill="#ead6b0" stroke="#3b241a" stroke-width="3" stroke-linejoin="round"/><path d="M80 44c4 4 36 4 40 0" stroke="#c8743a" stroke-width="4" stroke-linecap="round" fill="none"/><rect x="78" y="80" width="44" height="34" rx="6" fill="#f2c46d"/><path d="M100 108V86M100 92c-4-1-6-4-6-7 3 0 6 2 6 5M100 92c4-1 6-4 6-7-3 0-6 2-6 5M100 100c-4-1-6-4-6-7 3 0 6 2 6 5M100 100c4-1 6-4 6-7-3 0-6 2-6 5" stroke="#3b241a" stroke-width="2" fill="none" stroke-linecap="round"/><circle cx="56" cy="128" r="3" fill="#fffaf1"/><circle cx="148" cy="130" r="2" fill="#fffaf1"/><circle cx="142" cy="122" r="3" fill="#fffaf1"/>',
		'tin'    => '<ellipse cx="100" cy="46" rx="34" ry="9" fill="#c8743a" stroke="#3b241a" stroke-width="3"/><path d="M66 46v76c0 6 15 10 34 10s34-4 34-10V46" fill="#d98b3a" stroke="#3b241a" stroke-width="3"/><path d="M66 70c0 5 15 9 34 9s34-4 34-9v34c0 5-15 9-34 9s-34-4-34-9z" fill="#fbf4e6" stroke="#3b241a" stroke-width="2"/><path d="M88 96c0-8 5-12 12-12s12 4 12 12" fill="#f2c46d" stroke="#3b241a" stroke-width="2"/><path d="M84 96h32" stroke="#3b241a" stroke-width="2"/><circle cx="96" cy="80" r="2" fill="#3b241a"/><circle cx="104" cy="78" r="1.6" fill="#3b241a"/>',
		'bar'    => '<g transform="rotate(-12 100 90)"><rect x="52" y="44" width="96" height="84" rx="6" fill="#5a3322" stroke="#3b241a" stroke-width="3"/><path d="M84 44v84M116 44v84M52 72h96M52 100h96" stroke="#3b241a" stroke-width="2.5" opacity=".7"/><path d="M52 92h96v30a6 6 0 0 1-6 6H58a6 6 0 0 1-6-6z" fill="#f2c46d" stroke="#3b241a" stroke-width="3"/><path d="M60 92l8 8 8-8 8 8 8-8 8 8 8-8 8 8 8-8 8 8 8-8 8 8" fill="none" stroke="#3b241a" stroke-width="2"/><text x="100" y="120" font-family="Georgia,serif" font-size="13" text-anchor="middle" fill="#3b241a">70%</text></g><circle cx="150" cy="126" r="6" fill="#5a3322"/><circle cx="160" cy="116" r="4" fill="#5a3322"/>',
		'bottle' => '<rect x="88" y="34" width="24" height="16" rx="3" fill="#3b241a"/><path d="M86 50h28v10c10 6 14 14 14 24v40a8 8 0 0 1-8 8H80a8 8 0 0 1-8-8V84c0-10 4-18 14-24z" fill="#a4552a" stroke="#3b241a" stroke-width="3"/><rect x="78" y="88" width="44" height="30" rx="4" fill="#fbf4e6" stroke="#3b241a" stroke-width="2"/><path d="M90 104c6-8 14-8 20 0" stroke="#3b241a" stroke-width="2" fill="none"/><path d="M136 132c4-30 8-62 22-90" stroke="#3b241a" stroke-width="5" stroke-linecap="round" fill="none"/><path d="M136 132c4-30 8-62 22-90" stroke="#5a3322" stroke-width="2" stroke-linecap="round" fill="none"/><path d="M158 42c2-4 6-4 6-1" stroke="#3b241a" stroke-width="2" fill="none"/>',
		'jar'    => '<rect x="70" y="38" width="60" height="14" rx="4" fill="#c8743a" stroke="#3b241a" stroke-width="3"/><path d="M66 56c0-3 2-4 4-4h60c2 0 4 1 4 4v68a10 10 0 0 1-10 10H76a10 10 0 0 1-10-10z" fill="#fffaf1" fill-opacity=".7" stroke="#3b241a" stroke-width="3"/><path d="M70 84h60v38a8 8 0 0 1-8 8H78a8 8 0 0 1-8-8z" fill="#b27a4b"/><g fill="#fbf4e6"><rect x="80" y="92" width="6" height="6" rx="1" transform="rotate(20 83 95)"/><rect x="98" y="100" width="6" height="6" rx="1" transform="rotate(-15 101 103)"/><rect x="114" y="90" width="6" height="6" rx="1" transform="rotate(35 117 93)"/><rect x="88" y="112" width="6" height="6" rx="1"/><rect x="110" y="114" width="6" height="6" rx="1" transform="rotate(10 113 117)"/></g><path d="M78 64v14" stroke="#fff" stroke-width="4" stroke-linecap="round" opacity=".8"/>',
		'pouch'  => '<path d="M68 42h64l6 84a8 8 0 0 1-8 8H70a8 8 0 0 1-8-8z" fill="#8aa05a" stroke="#3b241a" stroke-width="3" stroke-linejoin="round"/><path d="M68 42h64v10H68z" fill="#6f8648" stroke="#3b241a" stroke-width="3"/><ellipse cx="100" cy="98" rx="22" ry="20" fill="#fbf4e6" stroke="#3b241a" stroke-width="2"/><path d="M92 92c2-8 14-8 16 0 2 10-6 16-8 16s-10-6-8-16z" fill="#c9a26a" stroke="#3b241a" stroke-width="2"/><path d="M100 86v20" stroke="#3b241a" stroke-width="1.5"/><path d="M76 122h48" stroke="#3b241a" stroke-width="2" opacity=".5"/>',
		'shaker' => '<path d="M76 38h48l4 14H72z" fill="#c2415d" stroke="#3b241a" stroke-width="3" stroke-linejoin="round"/><circle cx="90" cy="45" r="1.8" fill="#3b241a"/><circle cx="100" cy="45" r="1.8" fill="#3b241a"/><circle cx="110" cy="45" r="1.8" fill="#3b241a"/><rect x="70" y="52" width="60" height="80" rx="10" fill="#fffaf1" stroke="#3b241a" stroke-width="3"/><g stroke-linecap="round" stroke-width="4"><path d="M82 72l6 4" stroke="#c2415d"/><path d="M104 66l-4 6" stroke="#8aa05a"/><path d="M116 80l6-2" stroke="#f2c46d"/><path d="M86 96l-2 7" stroke="#6aa3c9"/><path d="M106 92l6 4" stroke="#c2415d"/><path d="M96 112l7-1" stroke="#f2c46d"/><path d="M116 108l-3 6" stroke="#8aa05a"/><path d="M84 120l6 2" stroke="#6aa3c9"/></g>',
		'tub'    => '<ellipse cx="100" cy="58" rx="40" ry="10" fill="#fbf4e6" stroke="#3b241a" stroke-width="3"/><path d="M60 58l6 64c1 8 16 12 34 12s33-4 34-12l6-64" fill="#fffaf1" stroke="#3b241a" stroke-width="3"/><path d="M58 52c0-6 18-10 42-10s42 4 42 10v6c0 6-18 10-42 10s-42-4-42-10z" fill="#7a68a6" stroke="#3b241a" stroke-width="3"/><rect x="74" y="84" width="52" height="28" rx="5" fill="#e9e4f0" stroke="#3b241a" stroke-width="2"/><path d="M84 98h32M84 104h20" stroke="#3b241a" stroke-width="2" stroke-linecap="round"/>',
		'box'    => '<rect x="56" y="64" width="88" height="68" rx="4" fill="#c8743a" stroke="#3b241a" stroke-width="3"/><rect x="50" y="52" width="100" height="18" rx="3" fill="#d98b3a" stroke="#3b241a" stroke-width="3"/><path d="M92 52h16v80H92z" fill="#c2415d" stroke="#3b241a" stroke-width="2"/><path d="M100 52c-10-20-30-18-26-6 3 7 16 6 26 6zM100 52c10-20 30-18 26-6-3 7-16 6-26 6z" fill="#c2415d" stroke="#3b241a" stroke-width="3" stroke-linejoin="round"/><rect x="64" y="84" width="22" height="16" rx="2" fill="#fbf4e6" stroke="#3b241a" stroke-width="2"/>',
	);
	$kind = isset( $art[ $kind ] ) ? $kind : 'sack';
	return '<svg class="cw-illus cw-illus--' . esc_attr( $kind ) . '" viewBox="0 0 200 160" preserveAspectRatio="xMidYMid ' . ( 'meet' === $fit ? 'meet' : 'slice' ) . '" role="img" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'
		. '<rect width="200" height="160" fill="' . esc_attr( $bg[ $kind ] ) . '"/>'
		. '<ellipse cx="100" cy="138" rx="64" ry="8" fill="#3b241a" opacity=".08"/>'
		. $art[ $kind ]
		. '</svg>';
}

/**
 * Category slug → illustration kind map.
 *
 * @return array
 */
function crumbwright_kind_map() {
	return (array) apply_filters(
		'crumbwright_kind_map',
		array(
			'flours-grains'      => 'sack',
			'leaveners-cultures' => 'tin',
			'chocolate-cocoa'    => 'bar',
			'vanilla-extracts'   => 'bottle',
			'sugars-syrups'      => 'jar',
			'nuts-pastes'        => 'pouch',
			'decorating'         => 'shaker',
			'pastry-essentials'  => 'tub',
			'baking-kits'        => 'box',
		)
	);
}

/**
 * Category slug → illustration kind.
 *
 * @param string $slug Category slug.
 * @return string
 */
function crumbwright_category_kind( $slug ) {
	$map = crumbwright_kind_map();
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'sack';
}

/**
 * Product → illustration kind (first mapped category, walking up parents).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function crumbwright_product_kind( $product ) {
	$map   = crumbwright_kind_map();
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$terms = get_the_terms( $id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( isset( $map[ $term->slug ] ) ) {
				return $map[ $term->slug ];
			}
			foreach ( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'product_cat' );
				if ( $ancestor && ! is_wp_error( $ancestor ) && isset( $map[ $ancestor->slug ] ) ) {
					return $map[ $ancestor->slug ];
				}
			}
		}
	}
	return 'sack';
}

/**
 * Permalink of the first page using a page template.
 *
 * @param string $template Template path.
 * @param string $fallback Fallback URL.
 * @return string
 */
function crumbwright_page_url_by_template( $template, $fallback = '' ) {
	static $cache = array();
	if ( ! isset( $cache[ $template ] ) ) {
		$ids                = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$cache[ $template ] = $ids ? get_permalink( $ids[0] ) : '';
	}
	if ( $cache[ $template ] ) {
		return $cache[ $template ];
	}
	return $fallback ? $fallback : home_url( '/' );
}

/**
 * Cart item count.
 *
 * @return int
 */
function crumbwright_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Shop URL with fallback.
 *
 * @return string
 */
function crumbwright_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Section heading block.
 *
 * @param string $eyebrow Small label.
 * @param string $title   Title.
 * @param string $link    Optional "see all" URL.
 * @param string $label   Link label.
 */
function crumbwright_section_head( $eyebrow, $title, $link = '', $label = '' ) {
	echo '<div class="cw-section-head"><div>';
	if ( $eyebrow ) {
		echo '<p class="cw-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h2>' . esc_html( $title ) . '</h2></div>';
	if ( $link ) {
		echo '<a class="cw-link-arrow" href="' . esc_url( $link ) . '">' . esc_html( $label ? $label : __( 'See all', 'crumbwright' ) ) . ' ' . crumbwright_icon( 'arrow' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}

/**
 * Products by SKU (keeps the given order, skips missing).
 *
 * @param string[] $skus SKUs.
 * @return WC_Product[]
 */
function crumbwright_products_by_sku( $skus ) {
	$out = array();
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return $out;
	}
	foreach ( $skus as $sku ) {
		$id = wc_get_product_id_by_sku( $sku );
		$p  = $id ? wc_get_product( $id ) : null;
		if ( $p && 'publish' === $p->get_status() ) {
			$out[] = $p;
		}
	}
	return $out;
}

/**
 * Accessible FAQ list with FAQPage schema.
 *
 * @param array $items question => answer.
 */
function crumbwright_faq( $items ) {
	if ( ! $items ) {
		return;
	}
	echo '<div class="cw-faq">';
	$entities = array();
	foreach ( $items as $q => $a ) {
		echo '<details><summary>' . esc_html( $q ) . '</summary><div><p>' . esc_html( $a ) . '</p></div></details>';
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $q,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $a,
			),
		);
	}
	echo '</div>';
	$has_seo = function_exists( 'crumbwright_core_has_seo_plugin' ) && crumbwright_core_has_seo_plugin();
	if ( ! $has_seo || apply_filters( 'crumbwright_force_faq_schema', false ) ) {
		$schema = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $entities,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
	}
}

/**
 * Posted-on line for journal posts.
 */
function crumbwright_posted_on() {
	echo '<p class="cw-meta">' . esc_html( get_the_date() ) . ' · ' . esc_html( get_the_author() ) . '</p>';
}

/**
 * Category tile art: thumbnail if set, otherwise an illustration.
 *
 * @param WP_Term $term Category.
 * @return string
 */
function crumbwright_category_media( $term ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		return wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, array( 'alt' => '' ) );
	}
	return crumbwright_illustration( crumbwright_category_kind( $term->slug ) );
}
