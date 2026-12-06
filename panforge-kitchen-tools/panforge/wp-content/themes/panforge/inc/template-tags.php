<?php
/**
 * Panforge template helpers: logo, icons, illustrations, page lookup, FAQ + schema.
 *
 * @package Panforge
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Panforge mark: a letter "P" whose bowl is a skillet seen from above and whose stem is the pan handle,
 * with a forge spark in the pan. Cast-iron tile, copper pan, brass spark.
 *
 * @return string SVG markup.
 */
function panforge_logo_mark() {
	return '<svg class="pf-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'
		. '<rect width="64" height="64" rx="16" fill="#22201d"/>'
		. '<rect x="14" y="20" width="9" height="33" rx="4.5" fill="#b8572b"/>'
		. '<circle cx="18.5" cy="47" r="1.9" fill="#22201d"/>'
		. '<circle cx="36" cy="27" r="14.5" fill="#b8572b"/>'
		. '<circle cx="36" cy="27" r="10.5" fill="#34302b"/>'
		. '<path d="M27.6 21.4a10.5 10.5 0 0 1 7-4.8" fill="none" stroke="#f3ece2" stroke-width="1.6" stroke-linecap="round" opacity=".55"/>'
		. '<path d="M36 19.5l1.9 5.6 5.6 1.9-5.6 1.9-1.9 5.6-1.9-5.6-5.6-1.9 5.6-1.9z" fill="#d9a441"/>'
		. '<circle cx="44.5" cy="17.5" r="1.3" fill="#d9a441"/>'
		. '<circle cx="47.5" cy="12.5" r=".9" fill="#d9a441" opacity=".7"/>'
		. '</svg>';
}

/**
 * Brand lockup (mark + wordmark). Uses the Custom Logo when one is uploaded.
 *
 * @param bool $link Wrap in a home link.
 */
function panforge_brand( $link = true ) {
	if ( $link && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$name  = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Panforge';
	$inner = panforge_logo_mark()
		. '<span class="pf-brand__text"><span class="pf-brand__name">' . esc_html( $name ) . '</span>'
		. '<span class="pf-brand__tag">' . esc_html__( 'Specialty Kitchen Tools', 'panforge' ) . '</span></span>';
	if ( $link ) {
		echo '<a class="pf-brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $inner . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<span class="pf-brand">' . $inner . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Line icons.
 *
 * @param string $name Icon key.
 * @return string
 */
function panforge_icon( $name ) {
	$paths = array(
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'cart'      => '<path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.5L21 8H6"/><circle cx="10" cy="20.5" r="1.2"/><circle cx="17" cy="20.5" r="1.2"/>',
		'user'      => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'truck'     => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'spark'     => '<path d="M12 3l2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z"/>',
		'knife'     => '<path d="M3 15.5 15.5 3c2 2 2.5 5 .5 7.5L9.5 17z"/><path d="m9.5 17 2.5 2.5-2 2L7.5 19"/>',
		'blade'     => '<path d="M3 15.5 15.5 3c2 2 2.5 5 .5 7.5L9.5 17z"/><path d="m9.5 17 2.5 2.5-2 2L7.5 19"/>',
		'flame'     => '<path d="M12 22c4 0 7-2.8 7-7 0-4-3-6.5-4-10-2 2-2.5 4-2.5 5.5C11 9 10 7.5 10 5.5 7 8 5 11 5 15c0 4.2 3 7 7 7z"/>',
		'induction' => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>',
		'pan'       => '<circle cx="9.5" cy="12" r="6.5"/><path d="M16 12h6"/>',
		'shield'    => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'repeat'    => '<path d="M17 2l3 3-3 3"/><path d="M4 11V9a4 4 0 0 1 4-4h12"/><path d="M7 22l-3-3 3-3"/><path d="M20 13v2a4 4 0 0 1-4 4H4"/>',
		'calendar'  => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'filter'    => '<path d="M4 5h16l-6 7v6l-4 2v-8z"/>',
		'snow'      => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>',
		'scale'     => '<rect x="3" y="9" width="18" height="11" rx="2.5"/><path d="M7 9V6h10v3"/><circle cx="12" cy="14.5" r="2.5"/><path d="m12 14.5 1.4-1.4"/>',
		'pin'       => '<path d="M12 22s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
		'chef'      => '<path d="M7 14v6h10v-6"/><path d="M7 14a4 4 0 0 1-1-7.9A4.5 4.5 0 0 1 12 3a4.5 4.5 0 0 1 6 3.1A4 4 0 0 1 17 14z"/><path d="M7 17h10"/>',
		'star'      => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'compare'   => '<path d="M8 3v18M16 3v18"/><path d="M3 8h5M16 16h5"/>',
		'gift'      => '<rect x="3" y="9" width="18" height="12" rx="1"/><path d="M3 13h18M12 9v12"/><path d="M12 9c-2-4-6-4-6-1.5S9 9 12 9c3 0 6 .5 6-1.5S14 5 12 9z"/>',
	);
	$p = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['spark'];
	return '<svg class="pf-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Illustrated product art used when a product (or category) has no photo yet.
 *
 * @param string $kind knife|stone|skillet|sheet|board|gauge|pin|kettle|gift.
 * @param string $fit  slice (fill and crop, default) or meet (show whole artwork).
 * @return string
 */
function panforge_illustration( $kind, $fit = 'slice' ) {
	$ink = '#22201d';
	$bg  = array(
		'knife'   => '#e4e9e3',
		'stone'   => '#ece5d9',
		'skillet' => '#f2e2d5',
		'sheet'   => '#e8e5e0',
		'board'   => '#f1e6d3',
		'gauge'   => '#e1e8e7',
		'pin'     => '#f4ead6',
		'kettle'  => '#e4e7ec',
		'gift'    => '#f3ded2',
	);
	$art = array(
		'knife'   => '<g transform="rotate(-14 104 82)"><path d="M120 66H52c-10 0-18 4-22 8 20 18 50 22 90 22z" fill="#d7dce0" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/><path d="M58 72c10 4 20-2 30 2s20-2 30 2M48 80c14 4 26-2 38 2s22-2 34 2" fill="none" stroke="#a9b2ba" stroke-width="1.6"/><path d="M36 77c20 13 48 16 84 16" fill="none" stroke="#fff" stroke-width="2" opacity=".8"/><rect x="120" y="63" width="9" height="36" rx="2" fill="#9aa3ab" stroke="' . $ink . '" stroke-width="3"/><path d="M129 66h42c6 0 9 6 9 15s-3 15-9 15h-42z" fill="#8a5a33" stroke="' . $ink . '" stroke-width="3"/><circle cx="146" cy="81" r="3.2" fill="#d9a441"/><circle cx="163" cy="81" r="3.2" fill="#d9a441"/></g><g fill="#6f8f72"><ellipse cx="52" cy="126" rx="7" ry="3.5" transform="rotate(-20 52 126)"/><ellipse cx="66" cy="132" rx="6" ry="3" transform="rotate(25 66 132)"/><ellipse cx="80" cy="125" rx="5" ry="2.6" transform="rotate(-50 80 125)"/><ellipse cx="146" cy="130" rx="5" ry="2.6" transform="rotate(10 146 130)"/></g>',
		'stone'   => '<rect x="40" y="96" width="120" height="22" rx="5" fill="#a8743f" stroke="' . $ink . '" stroke-width="3"/><path d="M48 100h104M48 108h104" stroke="#8a5a33" stroke-width="1.5" opacity=".6"/><path d="M62 56h76l10 16H52z" fill="#f6f0e4" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/><rect x="52" y="72" width="96" height="12" fill="#efe7d6" stroke="' . $ink . '" stroke-width="3"/><rect x="52" y="84" width="96" height="13" fill="#6f8aa0" stroke="' . $ink . '" stroke-width="3"/><g fill="#8fb5cf"><path d="M80 44c0 4-3 6-5 6s-5-2-5-6 5-9 5-9 5 5 5 9z"/><path d="M128 40c0 3-2 5-4 5s-4-2-4-5 4-7 4-7 4 4 4 7z"/></g><path d="M74 63h18M108 63h20" stroke="#d6ccb8" stroke-width="2" stroke-linecap="round"/>',
		'skillet' => '<rect x="128" y="75" width="60" height="14" rx="7" fill="' . $ink . '"/><circle cx="178" cy="82" r="3.2" fill="#f2e2d5"/><circle cx="86" cy="82" r="50" fill="' . $ink . '"/><circle cx="86" cy="82" r="41" fill="#3c3631"/><path d="M52 64a41 41 0 0 1 22-20" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".18"/><path d="M68 70c6-14 30-14 36-4 8 4 10 20 0 26-8 12-30 10-36 0-8-4-8-18 0-22z" fill="#fbf8f2"/><circle cx="86" cy="80" r="11" fill="#d9a441"/><circle cx="82" cy="76" r="3" fill="#f3d28a"/><g fill="#6f8f72"><circle cx="110" cy="100" r="2"/><circle cx="62" cy="98" r="1.6"/><circle cx="104" cy="62" r="1.6"/></g>',
		'sheet'   => '<rect x="34" y="54" width="132" height="78" rx="9" fill="#b9bfc5" stroke="' . $ink . '" stroke-width="3"/><rect x="43" y="63" width="114" height="60" rx="5" fill="#d3d8dc"/><g fill="#c8955a" stroke="' . $ink . '" stroke-width="2"><circle cx="66" cy="80" r="11"/><circle cx="100" cy="80" r="11"/><circle cx="134" cy="80" r="11"/><circle cx="66" cy="107" r="11"/><circle cx="100" cy="107" r="11"/><circle cx="134" cy="107" r="11"/></g><g fill="' . $ink . '"><circle cx="63" cy="78" r="2"/><circle cx="69" cy="83" r="1.6"/><circle cx="97" cy="82" r="2"/><circle cx="104" cy="77" r="1.6"/><circle cx="131" cy="79" r="2"/><circle cx="137" cy="84" r="1.6"/><circle cx="62" cy="108" r="1.6"/><circle cx="70" cy="104" r="2"/><circle cx="98" cy="104" r="2"/><circle cx="103" cy="110" r="1.6"/><circle cx="131" cy="105" r="1.6"/><circle cx="137" cy="110" r="2"/></g>',
		'board'   => '<rect x="34" y="110" width="132" height="16" rx="4" fill="#a8743f" stroke="' . $ink . '" stroke-width="3"/><rect x="34" y="62" width="132" height="54" rx="6" fill="#dcb586" stroke="' . $ink . '" stroke-width="3"/><path d="M56 62v54M78 62v54M100 62v54M122 62v54M144 62v54M34 80h132M34 98h132" stroke="#c19760" stroke-width="1.5"/><rect x="42" y="68" width="116" height="42" rx="4" fill="none" stroke="#a8743f" stroke-width="2" opacity=".6"/><circle cx="84" cy="86" r="17" fill="#d1462f" stroke="' . $ink . '" stroke-width="3"/><circle cx="84" cy="86" r="11" fill="#e86a50"/><g fill="#f6d48a"><ellipse cx="80" cy="82" rx="2" ry="3"/><ellipse cx="89" cy="83" rx="2" ry="3"/><ellipse cx="84" cy="92" rx="2" ry="3"/></g><path d="M118 74l26 22" stroke="#d7dce0" stroke-width="6" stroke-linecap="round"/><path d="M144 96l10 8" stroke="#8a5a33" stroke-width="7" stroke-linecap="round"/>',
		'gauge'   => '<path d="M54 116c-6 14 8 26 34 24s42-12 38-26c-4-12-22-16-40-14s-28 4-32 16z" fill="#8a3b2a" stroke="' . $ink . '" stroke-width="3"/><path d="M60 114c8-6 26-8 40-6s22 6 22 10" fill="none" stroke="#f3e3cf" stroke-width="4" stroke-linecap="round"/><g transform="rotate(22 120 70)"><rect x="104" y="22" width="34" height="58" rx="12" fill="#d1462f" stroke="' . $ink . '" stroke-width="3"/><rect x="111" y="31" width="20" height="15" rx="3" fill="#e4efe8" stroke="' . $ink . '" stroke-width="2"/><text x="121" y="42.5" font-family="monospace" font-size="9" text-anchor="middle" fill="' . $ink . '">57°</text><circle cx="121" cy="62" r="5" fill="#f3ece2" stroke="' . $ink . '" stroke-width="2"/><rect x="119" y="80" width="4" height="56" fill="#c9ced3" stroke="' . $ink . '" stroke-width="1.5"/></g>',
		'pin'     => '<g fill="none" stroke="#e3b955" stroke-width="5" stroke-linecap="round"><path d="M72 120c8-10 20-10 28 0s20 10 28 0"/><path d="M68 112c10-12 24-12 32 0s22 12 32 0"/><path d="M76 128c8-8 18-8 24 0s18 8 24 0"/></g><g transform="rotate(-12 100 70)"><rect x="18" y="62" width="164" height="16" rx="8" fill="#e2c194" stroke="' . $ink . '" stroke-width="3"/><path d="M40 66v8M160 66v8" stroke="#b88a52" stroke-width="1.5"/></g><rect x="140" y="96" width="26" height="26" rx="3" fill="#f2d68d" stroke="' . $ink . '" stroke-width="2" stroke-dasharray="3 2"/><circle cx="153" cy="109" r="5" fill="#6f8f72"/><g fill="#fff"><circle cx="46" cy="110" r="2"/><circle cx="54" cy="124" r="1.5"/><circle cx="40" cy="128" r="2"/></g>',
		'kettle'  => '<path d="M38 64c8 14 12 36 34 50" fill="none" stroke="' . $ink . '" stroke-width="7" stroke-linecap="round"/><path d="M38 64c8 14 12 36 34 50" fill="none" stroke="#cfd4d8" stroke-width="3" stroke-linecap="round"/><path d="M66 132c-6-28 4-58 38-60 34 2 44 32 38 60z" fill="#cfd4d8" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/><ellipse cx="104" cy="72" rx="26" ry="6" fill="#b9bfc5" stroke="' . $ink . '" stroke-width="3"/><circle cx="104" cy="62" r="6" fill="#d9a441" stroke="' . $ink . '" stroke-width="2"/><path d="M140 84c22 0 24 36 2 38" fill="none" stroke="' . $ink . '" stroke-width="7" stroke-linecap="round"/><path d="M80 90c0 18 0 28 4 36" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".7"/><g fill="none" stroke="#9aa3ab" stroke-width="2.5" stroke-linecap="round"><path d="M32 52c-4-6 4-8 0-14"/><path d="M42 48c-4-6 4-8 0-14"/></g>',
		'gift'    => '<rect x="54" y="66" width="92" height="68" rx="4" fill="#b8572b" stroke="' . $ink . '" stroke-width="3"/><rect x="48" y="54" width="104" height="18" rx="3" fill="#cf6d3e" stroke="' . $ink . '" stroke-width="3"/><path d="M92 54h16v80H92z" fill="#6f8f72" stroke="' . $ink . '" stroke-width="2"/><path d="M100 54c-10-20-30-18-26-6 3 7 16 6 26 6zM100 54c10-20 30-18 26-6-3 7-16 6-26 6z" fill="#6f8f72" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/><rect x="62" y="86" width="24" height="16" rx="2" fill="#fbf8f2" stroke="' . $ink . '" stroke-width="2"/><path d="M66 94h14" stroke="' . $ink . '" stroke-width="1.5"/><path d="M118 92l3 8 8 3-8 3-3 8-3-8-8-3 8-3z" fill="#d9a441"/>',
	);
	$kind = isset( $art[ $kind ] ) ? $kind : 'knife';
	return '<svg class="pf-illus pf-illus--' . esc_attr( $kind ) . '" viewBox="0 0 200 160" preserveAspectRatio="xMidYMid ' . ( 'meet' === $fit ? 'meet' : 'slice' ) . '" role="img" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'
		. '<rect width="200" height="160" fill="' . esc_attr( $bg[ $kind ] ) . '"/>'
		. '<ellipse cx="100" cy="140" rx="68" ry="7" fill="' . $ink . '" opacity=".07"/>'
		. $art[ $kind ]
		. '</svg>';
}

/**
 * Category slug → illustration kind map.
 *
 * @return array
 */
function panforge_kind_map() {
	return (array) apply_filters(
		'panforge_kind_map',
		array(
			'knives'             => 'knife',
			'sharpening-storage' => 'stone',
			'cookware'           => 'skillet',
			'bakeware'           => 'sheet',
			'prep-tools'         => 'board',
			'measure'            => 'gauge',
			'pasta-dough'        => 'pin',
			'coffee-tea'         => 'kettle',
			'kits-gifts'         => 'gift',
		)
	);
}

/**
 * Category slug → illustration kind.
 *
 * @param string $slug Category slug.
 * @return string
 */
function panforge_category_kind( $slug ) {
	$map = panforge_kind_map();
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'knife';
}

/**
 * Product → illustration kind (first mapped category, walking up parents).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function panforge_product_kind( $product ) {
	$map   = panforge_kind_map();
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
	return 'knife';
}

/**
 * Permalink of the first page using a page template.
 *
 * @param string $template Template path.
 * @param string $fallback Fallback URL.
 * @return string
 */
function panforge_page_url_by_template( $template, $fallback = '' ) {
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
function panforge_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Shop URL with fallback.
 *
 * @return string
 */
function panforge_shop_url() {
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
function panforge_section_head( $eyebrow, $title, $link = '', $label = '' ) {
	echo '<div class="pf-section-head"><div>';
	if ( $eyebrow ) {
		echo '<p class="pf-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h2>' . esc_html( $title ) . '</h2></div>';
	if ( $link ) {
		echo '<a class="pf-link-arrow" href="' . esc_url( $link ) . '">' . esc_html( $label ? $label : __( 'See all', 'panforge' ) ) . ' ' . panforge_icon( 'arrow' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}

/**
 * Products by SKU (keeps the given order, skips missing).
 *
 * @param string[] $skus SKUs.
 * @return WC_Product[]
 */
function panforge_products_by_sku( $skus ) {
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
function panforge_faq( $items ) {
	if ( ! $items ) {
		return;
	}
	echo '<div class="pf-faq">';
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
	$has_seo = function_exists( 'panforge_core_has_seo_plugin' ) && panforge_core_has_seo_plugin();
	if ( ! $has_seo || apply_filters( 'panforge_force_faq_schema', false ) ) {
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
function panforge_posted_on() {
	echo '<p class="pf-meta">' . esc_html( get_the_date() ) . ' · ' . esc_html( get_the_author() ) . '</p>';
}

/**
 * Photo of a product (by SKU) with an illustration fallback — used by the home hero.
 *
 * @param string $sku  Product SKU.
 * @param string $kind Illustration kind when there is no photo.
 * @param string $size Image size.
 * @param string $fit  Illustration fit (slice|meet).
 * @return string
 */
function panforge_sku_media( $sku, $kind, $size = 'woocommerce_single', $fit = 'slice' ) {
	$products = panforge_products_by_sku( array( $sku ) );
	if ( $products && $products[0]->get_image_id() ) {
		return wp_get_attachment_image(
			$products[0]->get_image_id(),
			$size,
			false,
			array(
				'alt'           => '',
				'fetchpriority' => 'high',
				'sizes'         => '(max-width: 960px) 50vw, 600px',
			)
		);
	}
	return panforge_illustration( $kind, $fit );
}

/**
 * Category tile art: thumbnail if set, otherwise an illustration.
 *
 * @param WP_Term $term Category.
 * @return string
 */
function panforge_category_media( $term ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		return wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, array( 'alt' => '' ) );
	}
	return panforge_illustration( panforge_category_kind( $term->slug ) );
}
