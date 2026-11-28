<?php
/**
 * Seedlark template helpers: logo, icons, illustrations, FAQ + schema.
 *
 * @package Seedlark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seedlark mark: a lark whose body is a seed and whose wing is a leaf.
 *
 * @return string SVG markup.
 */
function seedlark_logo_mark() {
	return '<svg viewBox="0 0 64 64" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'
		. '<circle cx="32" cy="32" r="31" fill="#1f3b2d"/>'
		. '<path d="M33 19.5c.6-5.2 3.4-8.6 8.4-10.2.1 5.4-2.8 8.9-8.4 10.2z" fill="#7db955"/>'
		. '<path d="M33 19.6c-1.7-3.6-4.6-5.3-8.6-5.2 1 3.7 3.9 5.6 8.6 5.2z" fill="#a8d37f"/>'
		. '<path d="M33 19.4v3" stroke="#7db955" stroke-width="1.6" stroke-linecap="round"/>'
		. '<path d="M12.5 41.5c0-10.6 8.8-19.2 20.2-19.2 6.8 0 11.6 2.6 14.2 6.6l7.4-1.4-5.4 5.8c.6 1.8.8 3.8.8 5.8 0 9.8-8.4 15.4-19 15.4-10.4 0-18.2-4.6-18.2-13z" fill="#f4c76b"/>'
		. '<path d="M19.6 43.6c4.4-8.6 13.6-12.2 22.2-9.6-3.4 9-12.6 13.8-22.2 9.6z" fill="#7db955"/>'
		. '<path d="M19.6 43.6c6.8-3.4 13.6-6.6 22.2-9.6" stroke="#1f3b2d" stroke-width="1.3" fill="none" stroke-linecap="round"/>'
		. '<path d="M12.8 43.2 6.4 47.6l7.8.4" fill="#e0a325"/>'
		. '<circle cx="44.4" cy="31" r="2" fill="#1f3b2d"/>'
		. '<circle cx="45" cy="30.4" r=".6" fill="#fff"/>'
		. '</svg>';
}

/**
 * Full brand lockup (mark + wordmark). Uses the Custom Logo if one is uploaded.
 *
 * @param bool $link Wrap in a home link.
 */
function seedlark_brand( $link = true ) {
	if ( has_custom_logo() && $link ) {
		the_custom_logo();
		return;
	}
	$inner = seedlark_logo_mark()
		. '<span class="sl-brand__text"><span class="sl-brand__name">' . esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Seedlark' ) . '</span>'
		. '<span class="sl-brand__tag">' . esc_html__( 'Organic Garden Supply', 'seedlark' ) . '</span></span>';
	if ( $link ) {
		echo '<a class="sl-brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $inner . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<span class="sl-brand">' . $inner . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Line icons.
 *
 * @param string $name Icon key.
 * @return string
 */
function seedlark_icon( $name ) {
	$paths = array(
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'cart'    => '<path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.5L21 8H6"/><circle cx="10" cy="20.5" r="1.2"/><circle cx="17" cy="20.5" r="1.2"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'truck'   => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'leaf'    => '<path d="M5 19c0-8 5-14 15-15 0 10-6 15-14 15"/><path d="M5 19c3-4 6-7 10-9"/>',
		'shield'  => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'repeat'  => '<path d="M17 2l3 3-3 3"/><path d="M4 11V9a4 4 0 0 1 4-4h12"/><path d="M7 22l-3-3 3-3"/><path d="M20 13v2a4 4 0 0 1-4 4H4"/>',
		'calendar'=> '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'filter'  => '<path d="M4 5h16l-6 7v6l-4 2v-8z"/>',
		'box'     => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
	);
	$p = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['leaf'];
	return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Illustrated product art used when a product (or category) has no photo yet.
 *
 * @param string $kind soil|seeds|fertilizer|pest|tools|beds|box|default.
 * @return string
 */
function seedlark_illustration( $kind = 'default' ) {
	$bg = array(
		'soil'       => '#efe3d0',
		'seeds'      => '#e4f0d6',
		'fertilizer' => '#fbedc9',
		'pest'       => '#f6ddd5',
		'tools'      => '#e1ebe8',
		'beds'       => '#eae4d4',
		'box'        => '#f3ebdd',
		'default'    => '#e4f0d6',
	);
	$kind  = isset( $bg[ $kind ] ) ? $kind : 'default';
	$shade = '<ellipse cx="100" cy="140" rx="62" ry="7" fill="#1f3b2d" opacity=".09"/>';
	$sprig = '<path d="M100 92c0-13 8-21 19-23-1 12-8 20-19 23z" fill="#7db955"/><path d="M100 92c0-10-6-17-15-19 0 10 6 17 15 19z" fill="#3e6b48"/>';
	switch ( $kind ) {
		case 'soil':
			$art = $shade . '<path d="M58 34h84l-4 104H62z" fill="#8a5a3b"/><path d="M58 34h84v14H58z" fill="#6e452c"/><path d="M66 34l6-8 6 8 6-8 6 8 6-8 6 8 6-8 6 8 6-8 6 8 6-8 6 8z" fill="#6e452c"/><rect x="72" y="60" width="56" height="50" rx="8" fill="#fbf7ef"/>' . $sprig . '<rect x="80" y="98" width="40" height="5" rx="2" fill="#8a5a3b"/>';
			break;
		case 'seeds':
			$art = $shade . '<path d="M66 28h68v108H66z" fill="#fff"/><path d="M66 28l6 6 6-6 6 6 6-6 6 6 6-6 6 6 6-6 6 6 6-6 6 6v4H66z" fill="#d9573b"/><circle cx="100" cy="78" r="22" fill="#d9573b"/><path d="M90 58c4 4 6 4 10 0 4 4 6 4 10 0-2 6-6 8-10 8s-8-2-10-8z" fill="#3e6b48"/><circle cx="92" cy="74" r="4" fill="#fff" opacity=".45"/><rect x="76" y="110" width="48" height="6" rx="3" fill="#1f3b2d"/><rect x="84" y="121" width="32" height="4" rx="2" fill="#7db955"/>';
			break;
		case 'fertilizer':
			$art = $shade . '<path d="M74 52c0-8 6-12 14-12h24c8 0 14 4 14 12v80c0 4-3 6-6 6H80c-3 0-6-2-6-6z" fill="#3e6b48"/><rect x="88" y="26" width="24" height="16" rx="4" fill="#f4c76b"/><path d="M112 32h12c4 0 6 3 6 6v20" stroke="#3e6b48" stroke-width="6" fill="none" stroke-linecap="round"/><rect x="82" y="66" width="36" height="46" rx="6" fill="#fbf7ef"/><text x="100" y="86" text-anchor="middle" font-family="Georgia,serif" font-size="11" font-weight="700" fill="#1f3b2d">N-P-K</text><text x="100" y="102" text-anchor="middle" font-family="Georgia,serif" font-size="12" fill="#d9573b">4-4-4</text>';
			break;
		case 'pest':
			$art = $shade . '<rect x="78" y="70" width="40" height="66" rx="8" fill="#7db955"/><path d="M86 50h24l4 20H82z" fill="#1f3b2d"/><path d="M110 54h20l4 6h-24z" fill="#1f3b2d"/><path d="M96 50v-8h10" stroke="#1f3b2d" stroke-width="4" fill="none"/><ellipse cx="98" cy="104" rx="13" ry="11" fill="#d9573b"/><path d="M98 93v22" stroke="#1c231e" stroke-width="1.6"/><circle cx="92" cy="101" r="2.4" fill="#1c231e"/><circle cx="104" cy="108" r="2.4" fill="#1c231e"/><circle cx="98" cy="91" r="4.6" fill="#1c231e"/><path d="M138 58l10-4M138 62l12 0M138 66l10 4" stroke="#3e6b48" stroke-width="2" stroke-linecap="round" opacity=".7"/>';
			break;
		case 'tools':
			$art = $shade . '<g transform="rotate(-28 100 86)"><rect x="96" y="70" width="8" height="64" rx="4" fill="#8a5a3b"/><path d="M88 30c0-4 4-8 12-8s12 4 12 8v32c0 6-6 10-12 10s-12-4-12-10z" fill="#9fb4ad"/><rect x="94" y="66" width="12" height="10" rx="2" fill="#1f3b2d"/></g><g transform="rotate(28 100 86)"><rect x="96" y="70" width="8" height="64" rx="4" fill="#6e452c"/><path d="M86 30v28c0 6 6 10 14 10s14-4 14-10V30" stroke="#5f7871" stroke-width="5" fill="none"/><path d="M100 30v36" stroke="#5f7871" stroke-width="5"/><rect x="94" y="66" width="12" height="10" rx="2" fill="#1f3b2d"/></g>';
			break;
		case 'beds':
			$art = $shade . '<path d="M100 66c0-14 8-22 18-24-1 12-8 20-18 24zM70 70c0-12-6-18-14-20 0 10 6 17 14 20zM132 70c0-10 5-16 12-18 0 9-5 15-12 18z" fill="#7db955"/><path d="M100 66c0-10-6-16-14-18 0 9 6 15 14 18zM70 70c0-8 4-14 11-16 0 8-4 13-11 16z" fill="#3e6b48"/><circle cx="118" cy="62" r="6" fill="#d9573b"/><rect x="40" y="70" width="120" height="16" fill="#5b3a26"/><rect x="40" y="86" width="120" height="22" rx="2" fill="#b07a4f"/><rect x="40" y="108" width="120" height="22" rx="2" fill="#9a6842"/><rect x="40" y="86" width="10" height="44" fill="#7a5134"/><rect x="150" y="86" width="10" height="44" fill="#7a5134"/>';
			break;
		case 'box':
			$art = $shade . '<path d="M50 62l50-20 50 20v62l-50 18-50-18z" fill="#c9965f"/><path d="M50 62l50 20 50-20-50-20z" fill="#e2b886"/><path d="M100 82v60" stroke="#a87845" stroke-width="2"/><path d="M75 52l50 20" stroke="#fbf7ef" stroke-width="7"/><path d="M70 100c0-10 6-16 14-18-1 9-6 15-14 18z" fill="#3e6b48"/><path d="M70 100c0-8-5-12-11-14 0 7 5 12 11 14z" fill="#7db955"/>';
			break;
		default:
			$art = $shade . '<path d="M64 92h72l-8 46H72z" fill="#c4683f"/><rect x="60" y="86" width="80" height="12" rx="4" fill="#d9573b"/>' . str_replace( '92', '86', $sprig ) . '<path d="M100 86V64" stroke="#3e6b48" stroke-width="3"/><path d="M100 64c0-14 9-22 20-24-1 12-9 21-20 24zM100 70c0-10-7-17-16-18 0 10 7 16 16 18z" fill="#7db955"/>';
	}
	return '<svg viewBox="0 0 200 160" role="img" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice"><rect width="200" height="160" fill="' . esc_attr( $bg[ $kind ] ) . '"/>'
		. '<circle class="sl-art-glow" cx="168" cy="26" r="40" fill="#fff" opacity=".35"/><g class="sl-art">' . $art . '</g></svg>';
}

/**
 * Map a category slug to an illustration.
 *
 * @param string $slug Category slug.
 * @return string
 */
function seedlark_kind_from_slug( $slug ) {
	$map = array(
		'soil'       => 'soil',
		'compost'    => 'soil',
		'seed-start' => 'seeds',
		'seed'       => 'seeds',
		'fertiliz'   => 'fertilizer',
		'feed'       => 'fertilizer',
		'pest'       => 'pest',
		'tool'       => 'tools',
		'gear'       => 'tools',
		'bed'        => 'beds',
		'container'  => 'beds',
		'box'        => 'box',
		'kit'        => 'box',
		'plan'       => 'box',
	);
	foreach ( $map as $needle => $kind ) {
		if ( false !== strpos( (string) $slug, $needle ) ) {
			return $kind;
		}
	}
	return 'default';
}

/**
 * Illustration kind for a product (by its first category).
 *
 * @param WC_Product|int $product Product.
 * @return string
 */
function seedlark_product_kind( $product ) {
	$id    = is_object( $product ) ? $product->get_id() : (int) $product;
	$terms = get_the_terms( $id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$kind = seedlark_kind_from_slug( $term->slug );
			if ( 'default' !== $kind ) {
				return $kind;
			}
		}
	}
	return 'default';
}

/**
 * Find the URL of the first published page using a template.
 *
 * @param string $template Template path relative to theme.
 * @param string $fallback Fallback URL.
 * @return string
 */
function seedlark_page_url_by_template( $template, $fallback = '' ) {
	static $cache = array();
	if ( isset( $cache[ $template ] ) ) {
		return $cache[ $template ];
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $template, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	);
	$cache[ $template ] = $pages ? get_permalink( $pages[0] ) : ( $fallback ? $fallback : home_url( '/' ) );
	return $cache[ $template ];
}

/**
 * Accessible FAQ list + FAQPage JSON-LD.
 *
 * @param array  $items   Array of array( question, answer ).
 * @param string $heading Section heading.
 */
function seedlark_faq( $items, $heading = '' ) {
	if ( empty( $items ) ) {
		return;
	}
	$heading = $heading ? $heading : __( 'Frequently asked questions', 'seedlark' );
	$schema  = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(),
	);
	echo '<section class="sl-section"><div class="sl-container sl-faq"><span class="sl-eyebrow">' . esc_html__( 'Good to know', 'seedlark' ) . '</span><h2>' . esc_html( $heading ) . '</h2>';
	foreach ( $items as $item ) {
		echo '<details><summary>' . esc_html( $item[0] ) . '</summary><p>' . wp_kses_post( $item[1] ) . '</p></details>';
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $item[0] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $item[1] ),
			),
		);
	}
	echo '</div></section>';
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}

/**
 * Primary menu fallback: product categories + key pages.
 */
function seedlark_menu_fallback() {
	echo '<ul>';
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	echo '<li><a href="' . esc_url( $shop ) . '">' . esc_html__( 'Shop all', 'seedlark' ) . '</a></li>';
	foreach ( seedlark_top_categories( 7 ) as $cat ) {
		echo '<li><a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '<li class="sl-nav__highlight"><a href="' . esc_url( seedlark_page_url_by_template( 'page-templates/template-pricing.php', $shop ) ) . '">' . esc_html__( 'Autoship & Save', 'seedlark' ) . '</a></li>';
	echo '<li><a href="' . esc_url( seedlark_page_url_by_template( 'page-templates/template-booking.php', $shop ) ) . '">' . esc_html__( 'Book a garden consult', 'seedlark' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Top-level product categories (excluding Uncategorized).
 *
 * @param int $limit Max.
 * @return WP_Term[]
 */
function seedlark_top_categories( $limit = 8 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => false,
			'number'     => $limit + 1,
			'orderby'    => 'menu_order',
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	return array_slice( $terms, 0, $limit );
}

/**
 * Cart item count.
 *
 * @return int
 */
function seedlark_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Pagination for blog archives.
 */
function seedlark_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'plain',
			'prev_text' => '←',
			'next_text' => '→',
		)
	);
	if ( $links ) {
		echo '<nav class="sl-pagination" aria-label="' . esc_attr__( 'Posts', 'seedlark' ) . '">' . wp_kses_post( $links ) . '</nav>';
	}
}
