<?php
/**
 * Original SVG illustrations: product fallbacks drawn per gear type, and headstocks for
 * the shop-by-instrument tiles. Flat shapes, rosewood ink, one accent colour each.
 *
 * @package Fretkeep
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Palette per art key: [background, main fill, accent].
 *
 * @param string $key Art key.
 * @return array
 */
function fretkeep_art_palette( $key ) {
	$p = array(
		'strings'  => array( '#e6efe7', '#e39a2d', '#b9bec3' ),
		'pick'     => array( '#f1e4cc', '#8c4a2f', '#e39a2d' ),
		'capo'     => array( '#dfe5ea', '#2a1b1f', '#e39a2d' ),
		'slide'    => array( '#e6efe7', '#cfe3e8', '#2a1b1f' ),
		'strap'    => array( '#efe0d6', '#6e2328', '#e39a2d' ),
		'tuner'    => array( '#e6efe7', '#2a1b1f', '#7fc48a' ),
		'cable'    => array( '#dfe5ea', '#2a1b1f', '#e39a2d' ),
		'power'    => array( '#f1e4cc', '#2a1b1f', '#e39a2d' ),
		'care'     => array( '#efe0d6', '#3b5b4a', '#e39a2d' ),
		'stand'    => array( '#e6efe7', '#2a1b1f', '#e39a2d' ),
		'bag'      => array( '#dfe5ea', '#2a1b1f', '#e39a2d' ),
		'electric' => array( '#e6efe7', '#e39a2d', '#b9bec3' ),
		'acoustic' => array( '#f1e4cc', '#c98b4b', '#b9bec3' ),
		'bass'     => array( '#dfe5ea', '#6e2328', '#b9bec3' ),
		'ukulele'  => array( '#efe0d6', '#d9a86c', '#b9bec3' ),
	);
	return isset( $p[ $key ] ) ? $p[ $key ] : $p['strings'];
}

/**
 * Colour from a choice or spec text (for straps and finishes), or ''.
 *
 * @param string $text Text such as "Oxblood".
 * @return string
 */
function fretkeep_finish_tint( $text ) {
	$text = strtolower( (string) $text );
	$map  = array(
		'oxblood'  => '#6e2328',
		'saddle'   => '#b5773f',
		'tan'      => '#b5773f',
		'black'    => '#2a1b1f',
		'chrome'   => '#9aa1a8',
		'tortoise' => '#8c4a2f',
	);
	foreach ( $map as $word => $hex ) {
		if ( preg_match( '/\b' . $word . '\b/', $text ) ) {
			return $hex;
		}
	}
	return '';
}

/**
 * The drawn object for an art key (viewBox 0 0 400 400).
 *
 * @param string $key Art key.
 * @param array  $c   Palette.
 * @return string
 */
function fretkeep_art_object( $key, $c ) {
	$ink = '#2a1b1f';
	$s   = 'stroke="' . $ink . '" stroke-width="6" stroke-linejoin="round" stroke-linecap="round"';
	switch ( $key ) {
		case 'pick':
			return '<path d="M232 318c-40-30-76-80-80-128-3-38 26-62 70-68s80 12 86 50c7 48-32 104-76 146z" fill="none" ' . $s . ' opacity=".35"/>'
				. '<path d="M196 330c-46-34-84-90-84-146 0-44 36-70 84-70s84 26 84 70c0 56-38 112-84 146z" fill="' . $c[1] . '" ' . $s . '/>'
				. '<ellipse cx="170" cy="170" rx="22" ry="12" fill="' . $c[2] . '" opacity=".45"/><ellipse cx="222" cy="214" rx="26" ry="10" fill="' . $c[2] . '" opacity=".35"/><ellipse cx="190" cy="262" rx="14" ry="8" fill="' . $c[2] . '" opacity=".4"/>';
		case 'capo':
			return '<rect x="84" y="196" width="232" height="38" rx="14" fill="' . $c[1] . '" ' . $s . '/>'
				. '<rect x="100" y="230" width="200" height="14" rx="6" fill="' . $c[2] . '"/>'
				. '<path d="M300 196c40-50 22-108-50-102L150 112" fill="none" stroke="' . $c[1] . '" stroke-width="26" stroke-linecap="round"/>'
				. '<circle cx="292" cy="170" r="16" fill="' . $c[2] . '" ' . $s . '/>'
				. '<path d="M84 280h232M84 300h232M84 320h232" stroke="#b9bec3" stroke-width="4"/>';
		case 'slide':
			return '<path d="M84 300h232M84 318h232M84 336h232" stroke="#b9bec3" stroke-width="4"/>'
				. '<rect x="160" y="70" width="80" height="240" rx="34" fill="' . $c[1] . '" ' . $s . '/>'
				. '<rect x="180" y="84" width="40" height="212" rx="20" fill="#fff" opacity=".55"/>'
				. '<path d="M174 100v160" stroke="#fff" stroke-width="8" stroke-linecap="round" opacity=".9"/>';
		case 'strap':
			return '<path d="M70 120c90-40 170 40 130 120s40 150 130 110" fill="none" stroke="' . $ink . '" stroke-width="64" stroke-linecap="round"/>'
				. '<path d="M70 120c90-40 170 40 130 120s40 150 130 110" fill="none" stroke="' . $c[1] . '" stroke-width="52" stroke-linecap="round"/>'
				. '<path d="M70 120c90-40 170 40 130 120s40 150 130 110" fill="none" stroke="' . $c[2] . '" stroke-width="3" stroke-dasharray="8 8" transform="translate(0 -16)"/>'
				. '<path d="M70 120c90-40 170 40 130 120s40 150 130 110" fill="none" stroke="' . $c[2] . '" stroke-width="3" stroke-dasharray="8 8" transform="translate(0 16)"/>'
				. '<circle cx="70" cy="120" r="9" fill="' . $ink . '"/><circle cx="330" cy="350" r="9" fill="' . $ink . '"/>';
		case 'tuner':
			return '<rect x="180" y="206" width="40" height="120" rx="10" fill="' . $c[1] . '" ' . $s . '/>'
				. '<path d="M168 300h64" stroke="' . $ink . '" stroke-width="18" stroke-linecap="round"/>'
				. '<rect x="110" y="76" width="180" height="140" rx="30" fill="' . $c[1] . '" ' . $s . '/>'
				. '<rect x="132" y="98" width="136" height="96" rx="14" fill="#1f2b25"/>'
				. '<path d="M150 176a50 50 0 01100 0" fill="none" stroke="#b9bec3" stroke-width="4" stroke-dasharray="3 9"/>'
				. '<path d="M200 176l0-58" stroke="' . $c[2] . '" stroke-width="6" stroke-linecap="round"/><circle cx="200" cy="176" r="7" fill="' . $c[2] . '"/>';
		case 'cable':
			return '<ellipse cx="200" cy="210" rx="110" ry="70" fill="none" stroke="' . $c[1] . '" stroke-width="16"/>'
				. '<ellipse cx="200" cy="200" rx="96" ry="58" fill="none" stroke="' . $c[1] . '" stroke-width="16"/>'
				. '<ellipse cx="200" cy="190" rx="82" ry="46" fill="none" stroke="' . $c[1] . '" stroke-width="16"/>'
				. '<path d="M300 236c30 30 40 60 30 90" fill="none" stroke="' . $c[1] . '" stroke-width="16" stroke-linecap="round"/>'
				. '<rect x="312" y="318" width="34" height="50" rx="6" fill="' . $c[2] . '" ' . $s . '/><path d="M329 368v22" ' . $s . '/>'
				. '<path d="M104 190c-30 10-40 40-34 70" fill="none" stroke="' . $c[1] . '" stroke-width="16" stroke-linecap="round"/>'
				. '<rect x="54" y="256" width="34" height="50" rx="6" fill="' . $c[2] . '" ' . $s . '/><path d="M71 306v22" ' . $s . '/>';
		case 'power':
			return '<rect x="90" y="140" width="220" height="130" rx="14" fill="' . $c[1] . '" ' . $s . '/>'
				. '<g fill="' . $c[2] . '"><circle cx="128" cy="236" r="10"/><circle cx="164" cy="236" r="10"/><circle cx="200" cy="236" r="10"/><circle cx="236" cy="236" r="10"/><circle cx="272" cy="236" r="10"/></g>'
				. '<circle cx="128" cy="176" r="6" fill="#7fc48a"/>'
				. '<path d="M310 200c40 0 40 70 0 100" fill="none" stroke="' . $ink . '" stroke-width="8" stroke-linecap="round"/>';
		case 'care':
			return '<path d="M90 300c40-20 120-20 150 0l-10 40H100z" fill="' . $c[2] . '" ' . $s . '/>'
				. '<path d="M170 70h50v34l20 26v170a12 12 0 01-12 12h-66a12 12 0 01-12-12V130l20-26z" fill="' . $c[1] . '" ' . $s . '/>'
				. '<rect x="150" y="170" width="90" height="70" rx="6" fill="#faf8f2"/>'
				. '<path d="M166 196h58M166 214h40" stroke="' . $ink . '" stroke-width="5" stroke-linecap="round"/>'
				. '<path d="M262 160c30 10 50 40 40 80" fill="none" stroke="' . $ink . '" stroke-width="6" stroke-linecap="round" stroke-dasharray="2 14"/>';
		case 'stand':
			return '<path d="M200 90L120 330M200 90l80 240M150 240h100" fill="none" stroke="' . $c[1] . '" stroke-width="16" stroke-linecap="round"/>'
				. '<path d="M130 236c0 22 30 22 30 0M240 236c0 22 30 22 30 0" fill="none" stroke="' . $c[2] . '" stroke-width="14" stroke-linecap="round"/>'
				. '<path d="M100 340h200" stroke="' . $ink . '" stroke-width="6" stroke-linecap="round"/>';
		case 'bag':
			return '<path d="M200 56c22 0 30 14 30 30v70c46 8 76 46 76 92 0 34-18 58-30 70 20 18 26 34 20 50-10 22-50 26-96 26s-86-4-96-26c-6-16 0-32 20-50-12-12-30-36-30-70 0-46 30-84 76-92V86c0-16 8-30 30-30z" fill="' . $c[1] . '" ' . $s . '/>'
				. '<path d="M200 70v300" stroke="' . $c[2] . '" stroke-width="4" stroke-dasharray="7 7"/>'
				. '<path d="M170 210c0-30 60-30 60 0" fill="none" stroke="' . $c[2] . '" stroke-width="10" stroke-linecap="round"/>';
		case 'electric':
		case 'acoustic':
		case 'bass':
		case 'ukulele':
			return fretkeep_art_headstock( $key, $c );
		case 'strings':
		default:
			return '<rect x="112" y="70" width="176" height="252" rx="10" fill="' . $c[1] . '" ' . $s . '/>'
				. '<path d="M112 116h176" ' . $s . '/>'
				. '<circle cx="200" cy="214" r="64" fill="#faf8f2" ' . $s . '/>'
				. '<circle cx="200" cy="214" r="50" fill="none" stroke="' . $c[2] . '" stroke-width="4"/>'
				. '<circle cx="200" cy="214" r="42" fill="none" stroke="' . $c[2] . '" stroke-width="4"/>'
				. '<circle cx="200" cy="214" r="34" fill="none" stroke="' . $c[2] . '" stroke-width="4"/>'
				. '<circle cx="234" cy="214" r="7" fill="' . $c[1] . '" stroke="' . $ink . '" stroke-width="3"/>'
				. '<path d="M140 296h120" stroke="' . $ink . '" stroke-width="6" stroke-linecap="round"/>';
	}
}

/**
 * Headstock and the top of the neck for an instrument.
 *
 * @param string $key electric|acoustic|bass|ukulele.
 * @param array  $c   Palette.
 * @return string
 */
function fretkeep_art_headstock( $key, $c ) {
	$ink  = '#2a1b1f';
	$s    = 'stroke="' . $ink . '" stroke-width="6" stroke-linejoin="round"';
	$neck = '<rect x="170" y="230" width="60" height="190" fill="#3b2228" ' . $s . '/>'
		. '<path d="M170 286h60M170 340h60M170 390h60" stroke="#b9bec3" stroke-width="4"/>'
		. '<circle cx="200" cy="313" r="6" fill="#faf8f2"/><circle cx="200" cy="365" r="6" fill="#faf8f2"/>'
		. '<rect x="166" y="224" width="68" height="10" fill="#faf8f2" ' . $s . '/>';
	$out  = '';
	switch ( $key ) {
		case 'electric':
			$out .= '<path d="M178 228c-6-60-4-120 10-160 10-28 40-34 64-22 20 10 20 30 8 44-16 18-22 60-24 138z" fill="' . $c[1] . '" ' . $s . '/>';
			foreach ( array( 86, 112, 138, 164, 190 ) as $y ) {
				$out .= '<circle cx="250" cy="' . $y . '" r="11" fill="' . $c[2] . '" ' . $s . '/>';
			}
			$lines = array( 186, 194, 202, 210, 218 );
			break;
		case 'bass':
			$out .= '<path d="M176 228c-8-70-6-140 14-180 12-22 46-24 64-8 14 12 12 30 2 42-18 22-24 70-24 146z" fill="' . $c[1] . '" ' . $s . '/>';
			foreach ( array( 80, 118, 156, 194 ) as $y ) {
				$out .= '<rect x="238" y="' . ( $y - 12 ) . '" width="34" height="24" rx="8" fill="' . $c[2] . '" ' . $s . '/>';
			}
			$lines = array( 186, 198, 210, 222 );
			break;
		case 'ukulele':
			$out .= '<path d="M174 228l-8-96c0-14 10-22 34-22s34 8 34 22l-8 96z" fill="' . $c[1] . '" ' . $s . '/>';
			foreach ( array( 150, 196 ) as $y ) {
				$out .= '<circle cx="146" cy="' . $y . '" r="12" fill="' . $c[2] . '" ' . $s . '/><circle cx="254" cy="' . $y . '" r="12" fill="' . $c[2] . '" ' . $s . '/>';
			}
			$lines = array( 186, 196, 204, 214 );
			break;
		case 'acoustic':
		default:
			$out .= '<path d="M172 228l-10-150c0-18 12-28 38-28s38 10 38 28l-10 150z" fill="' . $c[1] . '" ' . $s . '/>';
			foreach ( array( 100, 146, 192 ) as $y ) {
				$out .= '<circle cx="138" cy="' . $y . '" r="12" fill="' . $c[2] . '" ' . $s . '/><circle cx="262" cy="' . $y . '" r="12" fill="' . $c[2] . '" ' . $s . '/>';
			}
			$lines = array( 182, 189, 196, 204, 211, 218 );
	}
	$strings = '';
	foreach ( $lines as $x ) {
		$strings .= '<path d="M' . $x . ' 120V420" stroke="#e6e9ec" stroke-width="2"/>';
	}
	return $neck . $out . $strings;
}

/**
 * An illustration.
 *
 * @param string $key   Art key.
 * @param string $label Accessible label (empty = decorative).
 * @param string $class Extra class.
 * @param string $tint  Optional main colour that overrides the palette.
 * @return string
 */
function fretkeep_art( $key, $label = '', $class = '', $tint = '' ) {
	$c = fretkeep_art_palette( $key );
	if ( $tint ) {
		$c[1] = $tint;
	}
	$a11y = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true" focusable="false"';
	return '<svg class="fk-art ' . esc_attr( $class ) . '" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid slice" ' . $a11y . '>'
		. '<rect width="400" height="400" fill="' . $c[0] . '"/>'
		. '<circle cx="62" cy="62" r="7" fill="#2a1b1f" opacity=".08"/><circle cx="338" cy="338" r="7" fill="#2a1b1f" opacity=".08"/>'
		. fretkeep_art_object( $key, $c )
		. '</svg>';
}

/**
 * Art key for a product: from its gear type, then its category.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function fretkeep_product_art_key( $product_id ) {
	$by_kind = array(
		'strings' => 'strings',
		'picks'   => 'pick',
		'capo'    => 'capo',
		'slide'   => 'slide',
		'strap'   => 'strap',
		'tuner'   => 'tuner',
		'cable'   => 'cable',
		'power'   => 'power',
		'care'    => 'care',
		'stand'   => 'stand',
		'bag'     => 'bag',
		'bundle'  => 'strings',
	);
	$kind = (string) get_post_meta( $product_id, '_fk_kind', true );
	if ( isset( $by_kind[ $kind ] ) ) {
		return $by_kind[ $kind ];
	}
	$cats  = fretkeep_default_categories();
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( isset( $cats[ $term->slug ] ) ) {
				return $cats[ $term->slug ][2];
			}
		}
	}
	return 'strings';
}

/**
 * Main colour for a product's illustration, taken from its first colour choice.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function fretkeep_product_tint( $product_id ) {
	$choices = fretkeep_lines( get_post_meta( $product_id, '_fk_choices', true ) );
	return $choices ? fretkeep_finish_tint( $choices[0] ) : '';
}
