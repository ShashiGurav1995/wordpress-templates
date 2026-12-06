<?php
/**
 * Template tags: brand, icons, garment illustrations and small helpers.
 *
 * @package Weftmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Weftmark mark: a woven "W" — warp threads crossed by a madder weft — with a saffron map-pin knot.
 *
 * @return string
 */
function weftmark_logo_mark() {
	return '<svg class="wm-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">'
		. '<rect width="64" height="64" rx="14" fill="#26305a"/>'
		. '<path d="M13 16l9 32 10-24 10 24 9-32" fill="none" stroke="#f5efe4" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<path d="M9 31h46" stroke="#b8452f" stroke-width="4" stroke-linecap="round" stroke-dasharray="7 5"/>'
		. '<circle cx="32" cy="13" r="5" fill="#e0a63a"/><circle cx="32" cy="13" r="1.8" fill="#26305a"/>'
		. '</svg>';
}

/**
 * Brand: custom logo if set, otherwise mark + wordmark.
 *
 * @param bool $link Wrap in a home link.
 */
function weftmark_brand( $link = true ) {
	if ( $link && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$inner = weftmark_logo_mark() . '<span class="wm-brand__text"><span class="wm-brand__name">Weftmark</span><span class="wm-brand__tag">' . esc_html__( 'regional fashion, traced', 'weftmark' ) . '</span></span>';
	if ( $link ) {
		echo '<a class="wm-brand" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . $inner . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<span class="wm-brand">' . $inner . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Inline line icons.
 *
 * @param string $name Icon key.
 * @return string
 */
function weftmark_icon( $name ) {
	$paths = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'bag'      => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'filter'   => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'pin'      => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'home'     => '<path d="M4 11 12 4l8 7"/><path d="M6 10v10h12V10"/><path d="M10 20v-5h4v5"/>',
		'needle'   => '<path d="M19 5 7 17"/><path d="M17.5 3.5a2 2 0 0 1 3 3"/><path d="M7 17c-2 0-4 1-4 3"/><path d="M14 4c-3 1-5 4-4 7"/>',
		'ruler'    => '<rect x="3" y="8" width="18" height="8" rx="1.5"/><path d="M7 8v3M11 8v4M15 8v3M19 8v2"/>',
		'truck'    => '<path d="M3 6h11v10H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
		'shield'   => '<path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		'repeat'   => '<path d="M17 2l3 3-3 3"/><path d="M4 11V9a4 4 0 0 1 4-4h12"/><path d="M7 22l-3-3 3-3"/><path d="M20 13v2a4 4 0 0 1-4 4H4"/>',
		'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>',
		'compare'  => '<path d="M8 4v16M16 4v16"/><path d="M4 8h4M16 16h4"/>',
		'loom'     => '<path d="M4 4v16M20 4v16"/><path d="M8 4v16M12 4v16M16 4v16" opacity=".5"/><path d="M4 9h16M4 15h16"/>',
		'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'gift'     => '<rect x="3" y="8" width="18" height="5" rx="1"/><path d="M5 13v8h14v-8M12 8v13"/><path d="M12 8C10 4 6 4 7 7c.5 1 3 1 5 1Zm0 0c2-4 6-4 5-1-.5 1-3 1-5 1Z"/>',
		'check'    => '<path d="m5 12 5 5 9-10"/>',
		'leaf'     => '<path d="M5 19c0-9 6-14 15-14 0 9-5 15-14 15"/><path d="M5 19 13 11"/>',
		'hand'     => '<path d="M8 13V5a1.5 1.5 0 0 1 3 0v6"/><path d="M11 11V4a1.5 1.5 0 0 1 3 0v7"/><path d="M14 11V5.5a1.5 1.5 0 0 1 3 0V14c0 4-2.5 7-6.5 7S5 18 4 15l-1-3a1.4 1.4 0 0 1 2.5-1.2L8 13"/>',
		'chat'     => '<path d="M4 5h16v11H9l-5 4V5Z"/>',
		'spark'    => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
		'scissors' => '<circle cx="6" cy="6" r="2.5"/><circle cx="6" cy="18" r="2.5"/><path d="M8 7.5 20 18M8 16.5 20 6"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="wm-icon wm-icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Palette slug → fill colour.
 *
 * @return array
 */
function weftmark_palette_colours() {
	return (array) apply_filters(
		'weftmark_palette_colours',
		array(
			'indigo'   => '#2b3a6b',
			'madder'   => '#b8452f',
			'ivory'    => '#ece2cc',
			'charcoal' => '#3a3a40',
			'saffron'  => '#e0a63a',
			'leaf'     => '#4f6b4a',
			'rose'     => '#c96a7a',
			'earth'    => '#8a5a3b',
		)
	);
}

/**
 * Is a hex colour light (needs dark motifs on top)?
 *
 * @param string $hex Colour.
 * @return bool
 */
function weftmark_is_light( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( 6 !== strlen( $hex ) ) {
		return false;
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	return ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) > 170;
}

/**
 * SVG <pattern> for a craft, drawn in $ink on transparent.
 *
 * @param string $id    Pattern id.
 * @param string $craft Craft slug.
 * @param string $ink   Motif colour.
 * @return string
 */
function weftmark_craft_pattern( $id, $craft, $ink ) {
	$ink = esc_attr( $ink );
	switch ( $craft ) {
		case 'ikat':
			$tile = '<path d="M16 2 30 16 16 30 2 16Z" fill="none" stroke="' . $ink . '" stroke-width="3" stroke-dasharray="5 2"/><path d="M16 10 22 16 16 22 10 16Z" fill="' . $ink . '"/>';
			$size = 32;
			break;
		case 'handloom':
			$tile = '<path d="M0 3h24M0 15h24" stroke="' . $ink . '" stroke-width="1.4"/><path d="M6 0v24M18 0v24" stroke="' . $ink . '" stroke-width=".8" opacity=".6"/>';
			$size = 24;
			break;
		case 'embroidery':
			$tile = '<g fill="none" stroke="' . $ink . '" stroke-width="1.6"><circle cx="14" cy="14" r="5"/><path d="M14 4v4M14 20v4M4 14h4M20 14h4"/></g><circle cx="14" cy="14" r="1.6" fill="' . $ink . '"/>';
			$size = 28;
			break;
		case 'bandhani':
			$tile = '<g fill="' . $ink . '"><circle cx="5" cy="5" r="1.8"/><circle cx="11" cy="5" r="1.8"/><circle cx="8" cy="10" r="1.8"/><circle cx="21" cy="17" r="1.8"/><circle cx="27" cy="17" r="1.8"/><circle cx="24" cy="22" r="1.8"/></g>';
			$size = 32;
			break;
		case 'brocade':
			$tile = '<path d="M18 0 36 18 18 36 0 18Z" fill="none" stroke="' . $ink . '" stroke-width="1.2"/><path d="M18 9c3 4 3 6 0 9-3-3-3-5 0-9Z" fill="' . $ink . '"/><circle cx="18" cy="26" r="1.5" fill="' . $ink . '"/>';
			$size = 36;
			break;
		case 'leather':
		case 'metalcraft':
			$tile = '<path d="M0 10h6M10 10h6M20 10h6" stroke="' . $ink . '" stroke-width="1.4" stroke-linecap="round"/>';
			$size = 30;
			break;
		case 'natural-dye':
		case 'block-print':
		default:
			$tile = '<g fill="' . $ink . '"><circle cx="15" cy="15" r="4.5"/><circle cx="15" cy="5" r="1.8"/><circle cx="15" cy="25" r="1.8"/><circle cx="5" cy="15" r="1.8"/><circle cx="25" cy="15" r="1.8"/></g>';
			$size = 30;
			break;
	}
	return '<pattern id="' . esc_attr( $id ) . '" width="' . $size . '" height="' . $size . '" patternUnits="userSpaceOnUse">' . $tile . '</pattern>';
}

/**
 * Garment silhouettes in a 400×500 box.
 *
 * @return array kind => path data
 */
function weftmark_garment_paths() {
	return array(
		'kurta'     => 'M140 72 176 58q24 22 48 0l36 14 62 64-24 28-30-26 4 290q-72 14-144 0l4-290-30 26-24-28Z',
		'dress'     => 'M158 70 180 58q20 26 40 0l22 12 10 82-18 10 4 40 76 232q-114 22-228 0l76-232 4-40-18-10Z',
		'shirt'     => 'M140 70 176 58 200 88 224 58 260 70 320 150 296 174 268 146 268 404H132V146l-28 28-24-24Z',
		'jacket'    => 'M138 68 178 56 200 110 222 56 262 68 316 140 304 388 276 392 270 172 268 410H132l-2-238-6 220-28-4-12-248Z',
		'saree'     => 'M96 110h208v300H96Z',
		'drape'     => 'M106 92h188l14 296-30 30-28-30-28 30-28-30-28 30-28-30-30 30Z',
		'footwear'  => 'M150 120q50-26 100 0 14 140-10 282-40 22-80 0-24-142-10-282Z',
		'accessory' => 'M150 270q50-90 100 0Z',
	);
}

/**
 * Extra line work per garment (drawn in $line over the fill).
 *
 * @param string $kind Kind.
 * @param string $line Line colour.
 * @param string $acc  Accent colour.
 * @return string
 */
function weftmark_garment_details( $kind, $line, $acc ) {
	$l = esc_attr( $line );
	$a = esc_attr( $acc );
	switch ( $kind ) {
		case 'kurta':
			return '<path d="M200 80v60" stroke="' . $l . '" stroke-width="3"/><path d="M134 360v60M266 360v60" stroke="' . $l . '" stroke-width="3"/><path d="M128 412q72 14 144 0" stroke="' . $a . '" stroke-width="10" fill="none"/>';
		case 'dress':
			return '<path d="M160 190q40 12 80 0" stroke="' . $a . '" stroke-width="9" fill="none"/><path d="M200 200v232" stroke="' . $l . '" stroke-width="2" opacity=".5"/>';
		case 'shirt':
			return '<path d="M200 88v316" stroke="' . $l . '" stroke-width="3"/><g fill="' . $l . '"><circle cx="210" cy="130" r="4"/><circle cx="210" cy="190" r="4"/><circle cx="210" cy="250" r="4"/><circle cx="210" cy="310" r="4"/></g><path d="M150 180h34v30h-34Z" fill="none" stroke="' . $l . '" stroke-width="3"/>';
		case 'jacket':
			return '<path d="M178 56 200 110v300M222 56 200 110" stroke="' . $l . '" stroke-width="3" fill="none"/><path d="M146 300h36M218 300h36" stroke="' . $a . '" stroke-width="6"/><path d="M132 404h136" stroke="' . $a . '" stroke-width="10"/>';
		case 'saree':
			return '<path d="M96 368h208" stroke="' . $a . '" stroke-width="22"/><path d="M96 352h208M96 384h208" stroke="' . $l . '" stroke-width="2"/><path d="M96 110l208 120V110Z" fill="' . $a . '" opacity=".55"/><path d="M96 170h208M96 230h208M96 290h208" stroke="' . $l . '" stroke-width="2" opacity=".35"/>';
		case 'drape':
			return '<path d="M84 92h232" stroke="' . $l . '" stroke-width="8" stroke-linecap="round"/><path d="M110 340h180" stroke="' . $a . '" stroke-width="14"/><path d="M120 400v22M150 400v22M180 400v22M220 400v22M250 400v22M280 400v22" stroke="' . $a . '" stroke-width="3" stroke-linecap="round"/>';
		case 'footwear':
			return '<path d="M150 200q50 30 100 0" stroke="' . $a . '" stroke-width="16" fill="none" stroke-linecap="round"/><path d="M200 214v70" stroke="' . $a . '" stroke-width="12" stroke-linecap="round"/><circle cx="200" cy="296" r="12" fill="' . $a . '"/><path d="M164 140q36-18 72 0" stroke="' . $l . '" stroke-width="2" stroke-dasharray="4 4" fill="none"/>';
		case 'accessory':
			return '<circle cx="200" cy="150" r="22" fill="none" stroke="' . $a . '" stroke-width="5"/><path d="M200 172v54" stroke="' . $a . '" stroke-width="5"/><circle cx="200" cy="230" r="14" fill="' . $a . '"/><g fill="' . $a . '"><circle cx="156" cy="292" r="7"/><circle cx="178" cy="300" r="7"/><circle cx="200" cy="304" r="7"/><circle cx="222" cy="300" r="7"/><circle cx="244" cy="292" r="7"/></g><path d="M150 270h100" stroke="' . $l . '" stroke-width="3"/>';
	}
	return '';
}

/**
 * Garment illustration.
 *
 * @param string $kind   Garment kind.
 * @param string $colour Fill colour.
 * @param string $craft  Craft slug for the surface pattern.
 * @param string $label  Accessible label ('' = decorative).
 * @param string $accent Accent colour.
 * @return string
 */
function weftmark_illustration( $kind, $colour = '#2b3a6b', $craft = 'block-print', $label = '', $accent = '#e0a63a' ) {
	static $n = 0;
	++$n;
	$paths = weftmark_garment_paths();
	$kind  = isset( $paths[ $kind ] ) ? $kind : 'kurta';
	$light = weftmark_is_light( $colour );
	$ink   = $light ? '#26305a' : '#f5efe4';
	$line  = $light ? '#26305a' : '#1d1b22';
	$bg    = $light ? '#dfe3ec' : '#f1e8d8';
	if ( $accent === $colour ) {
		$accent = $light ? '#b8452f' : '#e0a63a';
	}
	$pid   = 'wm-p' . $n;
	$a11y  = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true"';
	$svg   = '<svg class="wm-illus wm-illus--' . esc_attr( $kind ) . '" viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" ' . $a11y . ' focusable="false" xmlns="http://www.w3.org/2000/svg">';
	$svg  .= '<defs>' . weftmark_craft_pattern( $pid, $craft, $ink ) . weftmark_craft_pattern( $pid . 'b', 'handloom', '#26305a' ) . '</defs>';
	$svg  .= '<rect width="400" height="500" fill="' . esc_attr( $bg ) . '"/><rect width="400" height="500" fill="url(#' . $pid . 'b)" opacity=".05"/>';
	$svg  .= '<ellipse cx="200" cy="456" rx="150" ry="16" fill="#1d1b22" opacity=".08"/>';
	$d     = $paths[ $kind ];
	if ( 'footwear' === $kind ) {
		$svg .= '<g transform="translate(-62 0) rotate(-6 200 260)"><path d="' . $d . '" fill="' . esc_attr( $colour ) . '"/><path d="' . $d . '" fill="url(#' . $pid . ')" opacity=".35"/>' . weftmark_garment_details( $kind, $line, $accent ) . '</g>';
		$svg .= '<g transform="translate(62 14) rotate(6 200 260)"><path d="' . $d . '" fill="' . esc_attr( $colour ) . '"/><path d="' . $d . '" fill="url(#' . $pid . ')" opacity=".35"/>' . weftmark_garment_details( $kind, $line, $accent ) . '</g>';
	} elseif ( 'accessory' === $kind ) {
		$svg .= '<g transform="translate(-70 0)">' . weftmark_garment_details( $kind, $line, $colour ) . '<path d="M150 270q50-90 100 0Z" fill="' . esc_attr( $colour ) . '"/><path d="M150 270q50-90 100 0Z" fill="url(#' . $pid . ')" opacity=".45"/></g>';
		$svg .= '<g transform="translate(70 0)">' . weftmark_garment_details( $kind, $line, $colour ) . '<path d="M150 270q50-90 100 0Z" fill="' . esc_attr( $colour ) . '"/><path d="M150 270q50-90 100 0Z" fill="url(#' . $pid . ')" opacity=".45"/></g>';
	} else {
		$svg .= '<path d="' . $d . '" fill="' . esc_attr( $colour ) . '"/><path d="' . $d . '" fill="url(#' . $pid . ')" opacity=".42"/>' . weftmark_garment_details( $kind, $line, $accent );
	}
	$svg .= '</svg>';
	return $svg;
}

/**
 * Category slug → garment kind.
 *
 * @return array
 */
function weftmark_kind_map() {
	return (array) apply_filters(
		'weftmark_kind_map',
		array(
			'sarees'      => 'saree',
			'kurtas'      => 'kurta',
			'dresses'     => 'dress',
			'shirts'      => 'shirt',
			'drapes'      => 'drape',
			'jackets'     => 'jacket',
			'footwear'    => 'footwear',
			'accessories' => 'accessory',
		)
	);
}

/**
 * Garment kind for a product.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function weftmark_product_kind( $product ) {
	$map   = weftmark_kind_map();
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$terms = get_the_terms( $id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( isset( $map[ $term->slug ] ) ) {
				return $map[ $term->slug ];
			}
			if ( $term->parent ) {
				$parent = get_term( $term->parent, 'product_cat' );
				if ( $parent && ! is_wp_error( $parent ) && isset( $map[ $parent->slug ] ) ) {
					return $map[ $parent->slug ];
				}
			}
		}
	}
	return 'kurta';
}

/**
 * First term slug of a taxonomy for a product.
 *
 * @param int    $id       Product id.
 * @param string $taxonomy Taxonomy.
 * @param int    $index    Which term.
 * @return string
 */
function weftmark_term_slug( $id, $taxonomy, $index = 0 ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return '';
	}
	$terms = get_the_terms( $id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) || ! isset( $terms[ $index ] ) ) {
		return '';
	}
	return $terms[ $index ]->slug;
}

/**
 * Illustration for a product with no photo: garment shape by category, coloured by palette, patterned by craft.
 *
 * @param WC_Product $product Product.
 * @param bool       $label   Give it an accessible name.
 * @return string
 */
function weftmark_product_illustration( $product, $label = false ) {
	$id      = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$colours = weftmark_palette_colours();
	$first   = weftmark_term_slug( $id, 'wm_palette' );
	$second  = weftmark_term_slug( $id, 'wm_palette', 1 );
	$craft   = weftmark_term_slug( $id, 'wm_craft' );
	$fill    = isset( $colours[ $first ] ) ? $colours[ $first ] : '#2b3a6b';
	$accent  = isset( $colours[ $second ] ) ? $colours[ $second ] : '#e0a63a';
	return weftmark_illustration( weftmark_product_kind( $product ), $fill, $craft ? $craft : 'block-print', $label ? $product->get_name() : '', $accent );
}

/**
 * Region → swatch recipe (craft pattern, ground, motif).
 *
 * @return array
 */
function weftmark_region_recipes() {
	return (array) apply_filters(
		'weftmark_region_recipes',
		array(
			'kutch'       => array( 'block-print', '#b8452f', '#1d1b22' ),
			'bagru'       => array( 'block-print', '#2b3a6b', '#ece2cc' ),
			'pochampally' => array( 'ikat', '#c96a7a', '#26305a' ),
			'chanderi'    => array( 'brocade', '#ece2cc', '#c48f2c' ),
			'varanasi'    => array( 'brocade', '#7a2233', '#e0a63a' ),
			'lucknow'     => array( 'embroidery', '#f5efe4', '#9aa3b5' ),
			'bengal'      => array( 'handloom', '#4f6b4a', '#f5efe4' ),
			'kullu'       => array( 'handloom', '#3a3a40', '#e0a63a' ),
			'kolhapur'    => array( 'leather', '#8a5a3b', '#f5efe4' ),
			'odisha'      => array( 'ikat', '#e0a63a', '#7a2233' ),
		)
	);
}

/**
 * Square fabric swatch for a region.
 *
 * @param string $slug Region slug.
 * @return string
 */
function weftmark_region_swatch( $slug ) {
	static $n = 0;
	++$n;
	$recipes = weftmark_region_recipes();
	$r       = isset( $recipes[ $slug ] ) ? $recipes[ $slug ] : array( 'block-print', '#2b3a6b', '#f5efe4' );
	$pid     = 'wm-s' . $n;
	return '<svg class="wm-swatch" viewBox="0 0 120 120" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg"><defs>' . weftmark_craft_pattern( $pid, $r[0], $r[2] ) . '</defs>'
		. '<rect width="120" height="120" fill="' . esc_attr( $r[1] ) . '"/><rect width="120" height="120" fill="url(#' . $pid . ')" opacity=".85"/>'
		. '<path d="M0 104h120" stroke="' . esc_attr( $r[2] ) . '" stroke-width="6" opacity=".7"/><path d="M0 112h120" stroke="' . esc_attr( $r[2] ) . '" stroke-width="2" opacity=".7"/></svg>';
}

/**
 * Category tile/header media: term thumbnail or illustration.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function weftmark_category_media( $term ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		return wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, array( 'alt' => '' ) );
	}
	$map    = weftmark_kind_map();
	$kind   = isset( $map[ $term->slug ] ) ? $map[ $term->slug ] : 'kurta';
	$tints  = array(
		'saree'     => array( '#7a2233', 'brocade', '#e0a63a' ),
		'kurta'     => array( '#2b3a6b', 'block-print', '#b8452f' ),
		'dress'     => array( '#c96a7a', 'ikat', '#26305a' ),
		'shirt'     => array( '#4f6b4a', 'handloom', '#e0a63a' ),
		'drape'     => array( '#b8452f', 'bandhani', '#e0a63a' ),
		'jacket'    => array( '#3a3a40', 'handloom', '#b8452f' ),
		'footwear'  => array( '#8a5a3b', 'leather', '#e0a63a' ),
		'accessory' => array( '#c48f2c', 'metalcraft', '#26305a' ),
	);
	$t = isset( $tints[ $kind ] ) ? $tints[ $kind ] : $tints['kurta'];
	return weftmark_illustration( $kind, $t[0], $t[1], '', $t[2] );
}

/**
 * Permalink of the first page using a page template.
 *
 * @param string $template Template path.
 * @param string $fallback Fallback URL.
 * @return string
 */
function weftmark_page_url_by_template( $template, $fallback = '' ) {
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
 * Permalink of a page by slug.
 *
 * @param string $slug     Page path.
 * @param string $fallback Fallback.
 * @return string
 */
function weftmark_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	return $fallback ? $fallback : home_url( '/' );
}

/**
 * Cart item count.
 *
 * @return int
 */
function weftmark_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Shop URL with fallback.
 *
 * @return string
 */
function weftmark_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Booking page URL, optionally for a service.
 *
 * @param string $service Service slug.
 * @return string
 */
function weftmark_booking_url( $service = '' ) {
	$url = weftmark_page_url_by_template( 'page-templates/template-booking.php', home_url( '/book-a-fitting/' ) );
	return $service ? add_query_arg( 'service', $service, $url ) : $url;
}

/**
 * Section heading block.
 *
 * @param string $eyebrow Small label.
 * @param string $title   Title.
 * @param string $link    Optional "see all" URL.
 * @param string $label   Link label.
 */
function weftmark_section_head( $eyebrow, $title, $link = '', $label = '' ) {
	echo '<div class="wm-section-head"><div>';
	if ( $eyebrow ) {
		echo '<p class="wm-eyebrow">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h2>' . esc_html( $title ) . '</h2></div>';
	if ( $link ) {
		echo '<a class="wm-link-arrow" href="' . esc_url( $link ) . '">' . esc_html( $label ? $label : __( 'See all', 'weftmark' ) ) . ' ' . weftmark_icon( 'arrow' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}

/**
 * Products by SKU (keeps the given order, skips missing).
 *
 * @param string[] $skus SKUs.
 * @return WC_Product[]
 */
function weftmark_products_by_sku( $skus ) {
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
function weftmark_faq( $items ) {
	if ( ! $items ) {
		return;
	}
	echo '<div class="wm-faq">';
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
	$has_seo = function_exists( 'weftmark_core_has_seo_plugin' ) && weftmark_core_has_seo_plugin();
	if ( ! $has_seo || apply_filters( 'weftmark_force_faq_schema', false ) ) {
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
function weftmark_posted_on() {
	echo '<p class="wm-meta">' . esc_html( get_the_date() ) . ' · ' . esc_html( get_the_author() ) . '</p>';
}

/**
 * Journal card art when a post has no featured image.
 *
 * @param int $post_id Post id.
 * @return string
 */
function weftmark_post_art( $post_id ) {
	$recipes = array_keys( weftmark_region_recipes() );
	return weftmark_region_swatch( $recipes[ $post_id % count( $recipes ) ] );
}
