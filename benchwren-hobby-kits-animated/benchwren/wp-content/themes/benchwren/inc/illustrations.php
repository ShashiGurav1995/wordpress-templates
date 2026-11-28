<?php
/**
 * Original SVG illustrations: category art, product fallbacks, hero scene.
 *
 * @package Benchwren
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Palette per art key: [background, mid, accent, ink].
 *
 * @param string $key Art key.
 * @return array
 */
function benchwren_art_palette( $key ) {
	$p = array(
		'gear'    => array( '#efe3cf', '#c99a62', '#e0562b', '#3b2a1a' ),
		'ship'    => array( '#dfe7e4', '#8a6a46', '#2f5d50', '#1d2a24' ),
		'mini'    => array( '#e7e1ef', '#7a6aa0', '#e0562b', '#2a2238' ),
		'hoop'    => array( '#f4e4dc', '#d9a274', '#c8553d', '#3a2420' ),
		'leather' => array( '#ecdccb', '#a5683a', '#2f5d50', '#3a2414' ),
		'jar'     => array( '#e1ecdf', '#7fa77a', '#2f5d50', '#1d2a24' ),
		'palette' => array( '#e3e9f1', '#5f86b8', '#e0562b', '#1f2a3a' ),
		'tools'   => array( '#ebe6dc', '#9c9488', '#c9a24a', '#23221f' ),
	);
	return isset( $p[ $key ] ) ? $p[ $key ] : $p['gear'];
}

/**
 * Object drawing per art key (centered around 200,250 on a 400x500 canvas).
 *
 * @param string $key Art key.
 * @param array  $c   Palette.
 * @return string
 */
function benchwren_art_object( $key, $c ) {
	list( $bg, $mid, $acc, $ink ) = $c;
	switch ( $key ) {
		case 'ship':
			return '<path d="M86 300h228l-30 52H118z" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M104 318h192M112 334h176" stroke="' . $ink . '" stroke-width="2" opacity=".35"/>'
				. '<path d="M200 300V112M150 300V156M252 300V150" stroke="' . $ink . '" stroke-width="5" stroke-linecap="round"/>'
				. '<path d="M204 124c40 18 50 60 44 104h-44zM154 166c30 16 36 48 32 82h-32zM256 160c30 14 36 44 32 76h-32z" fill="#fbf7ef" stroke="' . $ink . '" stroke-width="3"/>'
				. '<path d="M200 112l36 14-36 10z" fill="' . $acc . '"/>'
				. '<path d="M200 140L96 296M200 140l112 156" stroke="' . $ink . '" stroke-width="1.5" opacity=".5"/>'
				. '<path d="M60 372c30-10 60 10 90 0s60-10 90 0 60 10 100 0" stroke="' . $acc . '" stroke-width="5" fill="none" stroke-linecap="round"/>';
		case 'mini':
			return '<ellipse cx="180" cy="356" rx="74" ry="16" fill="' . $ink . '" opacity=".85"/>'
				. '<path d="M150 350c-4-40 0-80 10-110h40c10 30 14 70 10 110z" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<circle cx="180" cy="214" r="26" fill="#f2c9a8" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M152 206c4-26 52-30 56 0-10-8-46-8-56 0z" fill="' . $ink . '"/>'
				. '<path d="M208 252l52-70" stroke="' . $ink . '" stroke-width="6" stroke-linecap="round"/><path d="M256 168l14-10 6 6-10 14z" fill="#c9a24a"/>'
				. '<path d="M150 268h60" stroke="' . $acc . '" stroke-width="8"/>'
				. '<path d="M286 360l46-112" stroke="' . $ink . '" stroke-width="7" stroke-linecap="round"/><path d="M330 254l8-30 6 2-4 31z" fill="' . $acc . '"/>'
				. '<circle cx="298" cy="384" r="12" fill="' . $acc . '" stroke="' . $ink . '" stroke-width="3"/><circle cx="330" cy="384" r="12" fill="#2f5d50" stroke="' . $ink . '" stroke-width="3"/>';
		case 'hoop':
			return '<circle cx="200" cy="240" r="112" fill="#fbf7ef" stroke="' . $mid . '" stroke-width="16"/>'
				. '<circle cx="200" cy="240" r="122" fill="none" stroke="' . $ink . '" stroke-width="3"/>'
				. '<rect x="186" y="104" width="28" height="22" rx="4" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="3"/>'
				. '<path d="M200 300c-30-30-60-40-50-80 6-24 40-20 50 6 10-26 44-30 50-6 10 40-20 50-50 80z" fill="' . $acc . '"/>'
				. '<path d="M160 312c20-14 60-14 80 0" stroke="#2f5d50" stroke-width="5" fill="none" stroke-dasharray="6 6"/>'
				. '<path d="M140 196l8 8M252 196l8 8M134 268l10-4M256 266l10 4" stroke="#2f5d50" stroke-width="4" stroke-linecap="round"/>'
				. '<path d="M296 360c20 20 30 50 20 80" stroke="' . $acc . '" stroke-width="3" fill="none"/><path d="M290 344l14 20" stroke="' . $ink . '" stroke-width="3"/>';
		case 'leather':
			return '<rect x="104" y="176" width="192" height="140" rx="18" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="118" y="190" width="164" height="112" rx="12" fill="none" stroke="#fbf7ef" stroke-width="3" stroke-dasharray="7 7"/>'
				. '<path d="M104 236h192" stroke="' . $ink . '" stroke-width="3" opacity=".4"/>'
				. '<path d="M196 160h8v-34" stroke="' . $ink . '" stroke-width="4"/><path d="M120 360c40-20 120-20 170 0" stroke="' . $acc . '" stroke-width="4" fill="none"/>'
				. '<path d="M290 356l40-60" stroke="#9c9488" stroke-width="5" stroke-linecap="round"/><circle cx="330" cy="294" r="4" fill="' . $ink . '"/>'
				. '<rect x="76" y="352" width="44" height="26" rx="6" fill="#c9a24a" stroke="' . $ink . '" stroke-width="3"/>';
		case 'jar':
			return '<path d="M128 170h144v22c22 14 30 40 30 70v80c0 24-18 40-40 40H138c-22 0-40-16-40-40v-80c0-30 8-56 30-70z" fill="#fbf7ef" fill-opacity=".55" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="122" y="150" width="156" height="24" rx="6" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M100 330h200v14c0 22-16 38-38 38H138c-22 0-38-16-38-38z" fill="#8a6a46"/><path d="M100 312h200v20H100z" fill="#c9a24a" opacity=".8"/>'
				. '<path d="M160 312c-4-40 10-70 30-90M190 312c4-30 24-50 44-56M232 312c0-24 10-40 30-44" stroke="' . $acc . '" stroke-width="6" fill="none" stroke-linecap="round"/>'
				. '<ellipse cx="166" cy="246" rx="22" ry="12" fill="' . $mid . '" transform="rotate(-40 166 246)"/><ellipse cx="236" cy="262" rx="20" ry="11" fill="' . $mid . '" transform="rotate(30 236 262)"/>'
				. '<path d="M244 194c12 8 18 20 18 34" stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".8"/>';
		case 'palette':
			return '<path d="M200 140c80 0 140 46 140 104 0 40-34 46-58 40-20-5-34 8-28 28 6 24-14 46-54 46-82 0-140-50-140-110s60-108 140-108z" fill="#fbf7ef" stroke="' . $ink . '" stroke-width="4"/>'
				. '<circle cx="134" cy="226" r="18" fill="' . $acc . '"/><circle cx="178" cy="190" r="18" fill="#c9a24a"/><circle cx="234" cy="186" r="18" fill="' . $mid . '"/><circle cx="282" cy="214" r="18" fill="#2f5d50"/><circle cx="148" cy="282" r="18" fill="#7a6aa0"/>'
				. '<path d="M80 400l170-180" stroke="' . $ink . '" stroke-width="8" stroke-linecap="round"/><path d="M248 222l22-30 10 8-22 30z" fill="#c9a24a" stroke="' . $ink . '" stroke-width="3"/><path d="M272 190l12-20 8 6-10 20z" fill="' . $mid . '"/>';
		case 'tools':
			return '<rect x="84" y="300" width="232" height="70" rx="10" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M84 322h232" stroke="' . $ink . '" stroke-width="3" opacity=".4"/>'
				. '<path d="M126 290l40-160" stroke="' . $ink . '" stroke-width="10" stroke-linecap="round"/><path d="M164 132l6-26 8 2-4 28z" fill="#c9a24a"/>'
				. '<path d="M200 290V140" stroke="' . $ink . '" stroke-width="10" stroke-linecap="round"/><rect x="190" y="110" width="20" height="36" rx="3" fill="' . $acc . '" stroke="' . $ink . '" stroke-width="3"/>'
				. '<path d="M244 290l36-130m10 0l-36 130" stroke="' . $ink . '" stroke-width="6" stroke-linecap="round"/><circle cx="286" cy="150" r="10" fill="none" stroke="' . $ink . '" stroke-width="5"/>'
				. '<circle cx="146" cy="342" r="10" fill="' . $acc . '"/><circle cx="180" cy="342" r="10" fill="#2f5d50"/><circle cx="214" cy="342" r="10" fill="#c9a24a"/><circle cx="248" cy="342" r="10" fill="#fbf7ef"/>';
		case 'gear':
		default:
			$teeth = '';
			for ( $i = 0; $i < 12; $i++ ) {
				$teeth .= '<rect x="191" y="122" width="18" height="26" rx="3" transform="rotate(' . ( $i * 30 ) . ' 200 230)"/>';
			}
			$teeth2 = '';
			for ( $i = 0; $i < 8; $i++ ) {
				$teeth2 .= '<rect x="282" y="282" width="14" height="20" rx="3" transform="rotate(' . ( $i * 45 + 22 ) . ' 289 342)"/>';
			}
			return '<g fill="' . $mid . '" stroke="' . $ink . '" stroke-width="3">' . $teeth . '</g>'
				. '<circle cx="200" cy="230" r="88" fill="' . $mid . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<circle cx="200" cy="230" r="54" fill="' . $bg . '" stroke="' . $ink . '" stroke-width="3"/>'
				. '<path d="M200 176v108M146 230h108M162 192l76 76M238 192l-76 76" stroke="' . $mid . '" stroke-width="10"/>'
				. '<circle cx="200" cy="230" r="14" fill="' . $acc . '" stroke="' . $ink . '" stroke-width="3"/>'
				. '<g fill="#c9a24a" stroke="' . $ink . '" stroke-width="3">' . $teeth2 . '</g>'
				. '<circle cx="289" cy="342" r="44" fill="#c9a24a" stroke="' . $ink . '" stroke-width="4"/><circle cx="289" cy="342" r="10" fill="' . $ink . '"/>'
				. '<path d="M90 380h80" stroke="' . $acc . '" stroke-width="6" stroke-linecap="round"/>';
	}
}

/**
 * Full illustration (kit card or tile).
 *
 * @param string $key   Art key.
 * @param string $label Accessible label (empty = decorative).
 * @param string $class Extra class.
 * @return string
 */
function benchwren_kit_art( $key, $label = '', $class = '' ) {
	$c   = benchwren_art_palette( $key );
	$uid = 'g' . substr( md5( $key . $label . wp_rand() ), 0, 6 );
	$a11y = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true" focusable="false"';
	return '<svg class="kit-art ' . esc_attr( $class ) . '" viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" ' . $a11y . '>'
		. '<defs><pattern id="' . $uid . '" width="25" height="25" patternUnits="userSpaceOnUse"><path d="M25 0H0v25" fill="none" stroke="' . $c[3] . '" stroke-opacity=".07" stroke-width="1"/></pattern></defs>'
		. '<rect width="400" height="500" fill="' . $c[0] . '"/><rect width="400" height="500" fill="url(#' . $uid . ')"/>'
		. '<circle cx="330" cy="70" r="120" fill="#fff" opacity=".28"/>'
		. '<g class="kit-art__obj">' . benchwren_art_object( $key, $c ) . '</g>'
		. '<rect x="24" y="440" width="96" height="10" rx="5" fill="' . $c[3] . '" opacity=".14"/>'
		. '</svg>';
}

/**
 * Art key for a product (by its first matching category).
 *
 * @param int $product_id Product ID.
 * @return string
 */
function benchwren_product_art_key( $product_id ) {
	$defaults = benchwren_default_categories();
	$terms    = get_the_terms( $product_id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( isset( $defaults[ $term->slug ] ) ) {
				return $defaults[ $term->slug ][2];
			}
			if ( $term->parent ) {
				$parent = get_term( $term->parent, 'product_cat' );
				if ( $parent && ! is_wp_error( $parent ) && isset( $defaults[ $parent->slug ] ) ) {
					return $defaults[ $parent->slug ][2];
				}
			}
		}
	}
	$keys = array( 'gear', 'ship', 'mini', 'hoop', 'leather', 'jar', 'palette', 'tools' );
	return $keys[ $product_id % count( $keys ) ];
}


/**
 * Hero scene: an open kit box with sorted parts trays, a booklet and a finished wren model.
 * Motion edition: parts are wrapped in classed groups (ha-*) so they can animate
 * without disturbing their SVG transform attributes.
 *
 * @return string
 */
function benchwren_hero_art() {
	$wren = '<polygon points="7,9 15.5,25 19.5,21" fill="#c9a24a" stroke="#1d2a24" stroke-width=".6" class="ha-wren-tail"/>'
		. '<polygon points="15.5,25 19.5,21 28,17 31,26" fill="#e0562b" stroke="#1d2a24" stroke-width=".6"/>'
		. '<g class="ha-wren-head"><polygon points="28,17 35.5,15.5 38.5,21 31,26" fill="#b5401c" stroke="#1d2a24" stroke-width=".6"/><polygon points="38,18.6 44,20.4 38.5,21.6" fill="#1d2a24"/><circle cx="34.4" cy="19" r="1.1" fill="#fbf7ef"/></g>'
		. '<polygon points="15.5,25 31,26 26.5,34.5 19,33" fill="#f1a27f" stroke="#1d2a24" stroke-width=".6"/>'
		. '<path d="M21.5 33.6l-.8 4.4M26.2 34.2l.9 3.8" stroke="#1d2a24" stroke-width="1.2"/>';

	$label = esc_attr__( 'An open Benchwren kit box with numbered parts trays, a build booklet and a finished model', 'benchwren' );

	return '<svg class="hero-art" viewBox="0 0 560 520" role="img" aria-label="' . $label . '">'
		. '<defs><pattern id="bwmat" width="28" height="28" patternUnits="userSpaceOnUse"><path d="M28 0H0v28" fill="none" stroke="#fbf7ef" stroke-opacity=".18"/></pattern></defs>'
		. '<g class="ha-mat"><rect x="10" y="40" width="540" height="460" rx="28" fill="#2f5d50"/><rect x="10" y="40" width="540" height="460" rx="28" fill="url(#bwmat)"/></g>'
		// Box base with trays.
		. '<g class="ha-box"><rect x="70" y="250" width="300" height="200" rx="10" fill="#c99a62" stroke="#1d2a24" stroke-width="4"/>'
		. '<rect x="86" y="266" width="130" height="80" rx="6" fill="#efe3cf" stroke="#1d2a24" stroke-width="3"/>'
		. '<rect x="226" y="266" width="128" height="80" rx="6" fill="#efe3cf" stroke="#1d2a24" stroke-width="3"/>'
		. '<rect x="86" y="356" width="268" height="80" rx="6" fill="#efe3cf" stroke="#1d2a24" stroke-width="3"/>'
		. '<g class="ha-gear ha-gear--a"><circle cx="122" cy="306" r="22" fill="#c99a62" stroke="#3b2a1a" stroke-width="2" stroke-dasharray="5 3"/><path d="M122 288v36M104 306h36" stroke="#3b2a1a" stroke-width="2"/><circle cx="122" cy="306" r="5" fill="#3b2a1a"/></g>'
		. '<g class="ha-gear ha-gear--b"><circle cx="157" cy="294" r="14" fill="#c99a62" stroke="#3b2a1a" stroke-width="2" stroke-dasharray="4 3"/><path d="M157 283v22M146 294h22" stroke="#3b2a1a" stroke-width="2"/><circle cx="157" cy="294" r="3" fill="#3b2a1a"/></g>'
		. '<g class="ha-gear ha-gear--c"><circle cx="182" cy="322" r="9" fill="#c99a62" stroke="#3b2a1a" stroke-width="2" stroke-dasharray="3 3"/><circle cx="182" cy="322" r="2.5" fill="#3b2a1a"/></g>'
		. '<g class="ha-parts" stroke="#1d2a24" stroke-width="3" stroke-linecap="round"><path d="M244 284h40"/><path d="M244 300h56"/><path d="M244 316h32"/><path d="M244 332h48"/></g>'
		. '<g fill="#e0562b"><rect class="ha-pill" x="306" y="280" width="34" height="10" rx="5"/><rect class="ha-pill ha-pill--2" x="306" y="300" width="22" height="10" rx="5"/></g>'
		. '<circle class="ha-paint" cx="112" cy="396" r="12" fill="#2f5d50"/><circle class="ha-paint ha-paint--2" cx="146" cy="396" r="12" fill="#c9a24a"/><circle class="ha-paint ha-paint--3" cx="180" cy="396" r="12" fill="#e0562b"/>'
		. '<g stroke="#1d2a24" stroke-width="3" stroke-linecap="round"><path d="M216 380l120 0M216 396l90 0M216 412l110 0"/></g>'
		. '<g class="ha-tags" font-family="Arial,sans-serif" font-size="11" font-weight="700" fill="#fbf7ef"><rect x="88" y="268" width="22" height="16" rx="3" fill="#1d2a24"/><text x="99" y="280" text-anchor="middle">A1</text>'
		. '<rect x="228" y="268" width="22" height="16" rx="3" fill="#1d2a24"/><text x="239" y="280" text-anchor="middle">B2</text>'
		. '<rect x="88" y="358" width="22" height="16" rx="3" fill="#1d2a24"/><text x="99" y="370" text-anchor="middle">C3</text></g></g>'
		// Box lid (opens on load).
		. '<g class="ha-lid"><g transform="rotate(-8 170 150)"><rect x="40" y="80" width="250" height="150" rx="10" fill="#efe3cf" stroke="#1d2a24" stroke-width="4"/>'
		. '<rect x="58" y="98" width="214" height="114" rx="6" fill="none" stroke="#c9a24a" stroke-width="3"/>'
		. '<text x="165" y="150" text-anchor="middle" font-family="Georgia,serif" font-size="26" fill="#1d2a24">BENCHWREN</text>'
		. '<text x="165" y="180" text-anchor="middle" font-family="Arial,sans-serif" font-size="12" letter-spacing="3" fill="#b5401c">NO. 07 · ORRERY</text></g></g>'
		// Booklet with a turning page.
		. '<g class="ha-book"><g transform="rotate(6 450 180)"><rect x="390" y="90" width="130" height="170" rx="6" fill="#fbf7ef" stroke="#1d2a24" stroke-width="4"/>'
		. '<rect x="406" y="108" width="98" height="60" rx="4" fill="#e7e1ef"/><path d="M420 150l20-22 18 16 14-10 20 16" stroke="#7a6aa0" stroke-width="3" fill="none"/>'
		. '<path d="M406 186h98M406 202h80M406 218h90M406 234h60" stroke="#1d2a24" stroke-width="3" opacity=".35" stroke-linecap="round"/>'
		. '<circle cx="496" cy="236" r="12" fill="#e0562b"/><text x="496" y="241" text-anchor="middle" font-family="Arial" font-size="13" font-weight="700" fill="#fff">1</text>'
		. '<g class="ha-page"><rect x="392" y="92" width="126" height="166" rx="5" fill="#f4ede0" stroke="#1d2a24" stroke-width="2"/><path d="M406 120h90M406 136h70M406 152h84" stroke="#1d2a24" stroke-width="3" opacity=".25" stroke-linecap="round"/></g></g></g>'
		// Finished faceted wren model on its stand.
		. '<g class="ha-wren"><g transform="translate(392 300) scale(2.6)"><g class="ha-wren-bird">' . $wren . '</g><rect x="8" y="38" width="32" height="5" rx="2" fill="#c99a62" stroke="#1d2a24" stroke-width=".6"/></g></g>'
		// Ruler with a measuring marker, and a craft knife.
		. '<g class="ha-ruler"><rect x="60" y="468" width="300" height="18" rx="3" fill="#c9a24a" stroke="#1d2a24" stroke-width="3"/>'
		. '<path d="M80 468v8M110 468v12M140 468v8M170 468v12M200 468v8M230 468v12M260 468v8M290 468v12M320 468v8" stroke="#1d2a24" stroke-width="2"/>'
		. '<rect class="ha-measure" x="62" y="464" width="4" height="26" rx="2" fill="#e0562b"/></g>'
		. '<g class="ha-knife"><path d="M400 470l110-30" stroke="#1d2a24" stroke-width="8" stroke-linecap="round"/><path d="M506 441l26-10-2 8z" fill="#cfd5d2" stroke="#1d2a24" stroke-width="2"/></g>'
		. '<g class="ha-spark"><circle cx="520" cy="30" r="8" fill="#e0562b"/><path d="M478 20l10 10M498 6v14" stroke="#c9a24a" stroke-width="4" stroke-linecap="round"/></g>'
		. '</svg>';
}
