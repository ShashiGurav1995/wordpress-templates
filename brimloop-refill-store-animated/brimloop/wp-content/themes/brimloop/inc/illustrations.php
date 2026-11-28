<?php
/**
 * Original SVG illustrations: category art, product fallbacks, hero scene.
 *
 * @package Brimloop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Palette per art key: [background, body, label, ink].
 *
 * @param string $key Art key.
 * @return array
 */
function brimloop_art_palette( $key ) {
	$p = array(
		'spray'   => array( '#d9eeb6', '#f8f2dc', '#d7ff7a', '#173b36' ),
		'bath'    => array( '#d9e6e4', '#9bd0c4', '#f8f5eb', '#173b36' ),
		'laundry' => array( '#f4d6cc', '#e9997e', '#f8f5eb', '#173b36' ),
		'floor'   => array( '#e6eddc', '#b7cf68', '#f8f5eb', '#173b36' ),
		'soap'    => array( '#efe6d6', '#cfe3dc', '#efc2a8', '#173b36' ),
		'pouch'   => array( '#f8e6a4', '#f4eee1', '#d7ff7a', '#173b36' ),
		'kit'     => array( '#efc2a8', '#f8f2dc', '#d7ff7a', '#173b36' ),
		'brush'   => array( '#e2eed3', '#d9b48a', '#f9d765', '#173b36' ),
	);
	return isset( $p[ $key ] ) ? $p[ $key ] : $p['spray'];
}

/**
 * Object drawing per art key (on a 400x500 canvas, resting on y≈400).
 *
 * @param string $key Art key.
 * @param array  $c   Palette.
 * @return string
 */
function brimloop_art_object( $key, $c ) {
	list( $bg, $body, $label, $ink ) = $c;
	$shadow = '<ellipse cx="200" cy="404" rx="120" ry="12" fill="' . $ink . '" opacity=".08"/>';
	switch ( $key ) {
		case 'bath':
			return $shadow
				. '<rect x="142" y="170" width="116" height="232" rx="54" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="176" y="128" width="48" height="46" rx="8" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M182 128v-14h36v14" fill="#173b36"/>'
				. '<rect x="160" y="232" width="80" height="84" rx="6" fill="' . $label . '"/>'
				. '<text x="200" y="268" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="15" fill="' . $ink . '">BATH</text>'
				. '<text x="200" y="290" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="15" fill="' . $ink . '">RESET</text>'
				. '<g fill="#fff" stroke="' . $ink . '" stroke-width="3"><circle cx="292" cy="186" r="18"/><circle cx="316" cy="232" r="11"/><circle cx="282" cy="250" r="7"/></g>';
		case 'laundry':
			return $shadow
				. '<path d="M118 206h150l14 26v160a10 10 0 01-10 10H118a10 10 0 01-10-10V218a12 12 0 0110-12z" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M282 232c40 0 40 82 0 82" fill="none" stroke="' . $ink . '" stroke-width="12" stroke-linecap="round"/>'
				. '<rect x="140" y="170" width="54" height="40" rx="7" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="132" y="262" width="126" height="92" rx="6" fill="' . $label . '"/>'
				. '<text x="195" y="302" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="16" fill="' . $ink . '">SUNNY</text>'
				. '<text x="195" y="326" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="16" fill="' . $ink . '">LAUNDRY</text>'
				. '<circle cx="312" cy="140" r="30" fill="#f9d765" stroke="' . $ink . '" stroke-width="3"/>';
		case 'floor':
			return $shadow
				. '<path d="M258 92l-60 250" stroke="#a87c4f" stroke-width="10" stroke-linecap="round"/>'
				. '<path d="M156 342h96l14 26h-124z" fill="#f8f5eb" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M150 368c10 18 18 24 30 26M176 368c6 16 10 22 20 26M208 368c4 14 8 22 18 26M238 368c2 12 6 20 14 26" stroke="' . $ink . '" stroke-width="3" fill="none"/>'
				. '<path d="M92 270h120l-14 132H106z" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M98 270c0-40 108-40 108 0" fill="none" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M96 290h112" stroke="' . $ink . '" stroke-width="3" opacity=".4"/>'
				. '<g fill="#fff" stroke="' . $ink . '" stroke-width="3"><circle cx="128" cy="256" r="10"/><circle cx="160" cy="246" r="14"/><circle cx="190" cy="258" r="8"/></g>';
		case 'soap':
			return $shadow
				. '<rect x="144" y="196" width="112" height="206" rx="26" fill="' . $body . '" fill-opacity=".85" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M156 300h88v84a14 14 0 01-14 14h-60a14 14 0 01-14-14z" fill="#fff" opacity=".6"/>'
				. '<rect x="184" y="160" width="32" height="38" rx="5" fill="#d9b48a" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M192 160v-34h56v16h-12" fill="none" stroke="' . $ink . '" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>'
				. '<rect x="162" y="232" width="76" height="56" rx="5" fill="' . $label . '"/>'
				. '<text x="200" y="266" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="14" fill="' . $ink . '">HAND</text>'
				. '<g fill="#fff" stroke="' . $ink . '" stroke-width="3"><circle cx="268" cy="140" r="12"/><circle cx="290" cy="114" r="8"/></g>';
		case 'pouch':
			return $shadow
				. '<path d="M128 170h144l-6 210c-1 14-10 22-24 22h-84c-14 0-23-8-24-22z" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M128 170c20-12 124-12 144 0" fill="none" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="222" y="134" width="32" height="36" rx="6" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="146" y="226" width="108" height="98" rx="6" fill="' . $label . '"/>'
				. '<text x="200" y="266" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="16" fill="' . $ink . '">REFILL</text>'
				. '<path d="M178 290a22 22 0 1044 0" fill="none" stroke="' . $ink . '" stroke-width="4" stroke-linecap="round"/><path d="M222 290l-8-6M222 290l6-8" stroke="' . $ink . '" stroke-width="4" stroke-linecap="round"/>'
				. '<g fill="#fff" stroke="' . $ink . '" stroke-width="3"><circle cx="300" cy="300" r="22"/><path d="M288 300h24"/></g>';
		case 'kit':
			return '<ellipse cx="200" cy="410" rx="150" ry="12" fill="' . $ink . '" opacity=".08"/>'
				. '<rect x="100" y="216" width="56" height="150" rx="14" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4"/><rect x="114" y="190" width="28" height="28" rx="5" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="168" y="186" width="64" height="180" rx="16" fill="#9bd0c4" stroke="' . $ink . '" stroke-width="4"/><rect x="186" y="156" width="28" height="32" rx="5" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="244" y="230" width="56" height="136" rx="14" fill="#f4d3a2" stroke="' . $ink . '" stroke-width="4"/><rect x="258" y="206" width="28" height="26" rx="5" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<rect x="110" y="262" width="36" height="40" fill="' . $label . '"/><rect x="178" y="250" width="44" height="46" fill="#f8f5eb"/><rect x="254" y="272" width="36" height="36" fill="#f8f5eb"/>'
				. '<path d="M76 330h248l-14 76H90z" fill="#d9b48a" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M96 352h208M100 378h200" stroke="' . $ink . '" stroke-width="3" opacity=".35"/>';
		case 'brush':
			return $shadow
				. '<g transform="rotate(-28 200 260)"><rect x="186" y="96" width="28" height="170" rx="14" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<circle cx="200" cy="118" r="6" fill="' . $ink . '"/>'
				. '<rect x="156" y="262" width="88" height="52" rx="18" fill="#c99a62" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M164 314v26M178 314v30M192 314v30M206 314v30M220 314v30M234 314v26" stroke="#8a5a30" stroke-width="5" stroke-linecap="round"/></g>'
				. '<path d="M210 360h124l-10 40H200z" fill="' . $label . '" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M224 374h90M220 388h86" stroke="' . $ink . '" stroke-width="2" opacity=".4"/>';
		case 'spray':
		default:
			return $shadow
				. '<rect x="148" y="192" width="104" height="210" rx="24" fill="' . $body . '" stroke="' . $ink . '" stroke-width="4" transform="rotate(-4 200 300)"/>'
				. '<g transform="rotate(-4 200 300)"><rect x="176" y="150" width="48" height="44" rx="7" fill="#e3ba96" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M164 150h68l14-30h-62l-20 8z" fill="#173b36"/>'
				. '<path d="M196 150v22" stroke="#173b36" stroke-width="10" stroke-linecap="round"/>'
				. '<rect x="164" y="244" width="72" height="92" fill="' . $label . '"/>'
				. '<text x="200" y="284" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="14" fill="' . $ink . '">EVERYDAY</text>'
				. '<text x="200" y="304" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="14" fill="' . $ink . '">SURFACE</text></g>'
				. '<path d="M86 126c18-8 34-8 52 0M94 104c12-5 24-5 36 0M90 148c14-6 28-6 42 0" stroke="' . $ink . '" stroke-width="3" stroke-linecap="round" fill="none" opacity=".45"/>'
				. '<path d="M290 230c0-60 30-90 70-96-2 50-30 86-70 96z" fill="#34765f" stroke="' . $ink . '" stroke-width="3"/>'
				. '<path d="M290 230c14-30 30-52 56-74" stroke="' . $ink . '" stroke-width="2.5" fill="none"/>';
	}
}

/**
 * Product / category illustration.
 *
 * @param string $key   Art key.
 * @param string $label Accessible label (empty = decorative).
 * @param string $class Extra class.
 * @return string
 */
function brimloop_art( $key, $label = '', $class = '' ) {
	$c    = brimloop_art_palette( $key );
	$a11y = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true" focusable="false"';
	return '<svg class="bl-art ' . esc_attr( $class ) . '" viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" ' . $a11y . '>'
		. '<rect width="400" height="500" fill="' . $c[0] . '"/>'
		. '<path d="M-20 430c90-40 180-48 440-20v110H-20z" fill="#fff" opacity=".35"/>'
		. '<circle cx="336" cy="74" r="54" fill="#fff" opacity=".4"/>'
		. '<circle class="bl-art__sun" cx="336" cy="74" r="54" fill="#fff" opacity="0"/>'
		. '<g class="bl-art__obj">' . brimloop_art_object( $key, $c ) . '</g>'
		. '</svg>';
}

/**
 * Art key for a product (by its first matching category).
 *
 * @param int $product_id Product ID.
 * @return string
 */
function brimloop_product_art_key( $product_id ) {
	$defaults = brimloop_default_categories();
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
	$keys = array( 'spray', 'bath', 'laundry', 'floor', 'soap', 'pouch', 'kit', 'brush' );
	return $keys[ $product_id % count( $keys ) ];
}

/**
 * Hero scene: a sunny windowsill with forever bottles, a refill pouch and a houseplant.
 *
 * @return string
 */
function brimloop_hero_art() {
	return '<svg class="hero-art" viewBox="0 0 560 560" role="img" aria-label="' . esc_attr__( 'Brimloop forever bottles and a refill pouch on a sunny windowsill beside a houseplant', 'brimloop' ) . '">'
		. '<rect width="560" height="560" rx="28" fill="#b6d9b6"/>'
		. '<circle class="ha-sun" cx="430" cy="128" r="78" fill="#f9d765"/>'
		. '<path d="M-40 420c120-80 330-110 640-60v240H-40z" fill="#91c999"/>'
		. '<rect x="0" y="470" width="560" height="90" fill="#efc2a8"/><path d="M0 470h560" stroke="#173b36" stroke-width="4"/>'
		// Plant (leaves sway from the stem).
		. '<g class="ha-plant"><path d="M436 470V250" stroke="#235848" stroke-width="8" stroke-linecap="round"/>'
		. '<path class="ha-leaf" d="M436 380c-70-10-96-60-92-118 58 8 92 50 92 118z" fill="#34765f" stroke="#173b36" stroke-width="3"/>'
		. '<path class="ha-leaf ha-leaf--2" d="M436 330c50-20 92-70 86-130-56 20-88 66-86 130z" fill="#1e624d" stroke="#173b36" stroke-width="3"/>'
		. '<path class="ha-leaf ha-leaf--3" d="M436 264c-36-18-52-56-44-96 40 14 56 52 44 96z" fill="#34765f" stroke="#173b36" stroke-width="3"/></g>'
		. '<path d="M396 470l8-60h64l8 60z" fill="#e3ba96" stroke="#173b36" stroke-width="4"/>'
		// Tall bottle (bobs; label liquid level rises on load).
		. '<g class="ha-bottle"><g transform="rotate(-6 170 360)"><rect x="104" y="196" width="128" height="276" rx="28" fill="#f8f2dc" stroke="#173b36" stroke-width="4"/>'
		. '<rect x="138" y="146" width="62" height="54" rx="9" fill="#e3ba96" stroke="#173b36" stroke-width="4"/>'
		. '<path d="M126 146h88l18-36h-80l-26 10z" fill="#173b36"/><path d="M160 146v26" stroke="#173b36" stroke-width="12" stroke-linecap="round"/>'
		. '<rect x="124" y="260" width="88" height="112" fill="#d7ff7a"/>'
		. '<text x="168" y="306" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="15" fill="#173b36">MULTI</text>'
		. '<text x="168" y="328" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="15" fill="#173b36">SURFACE</text></g></g>'
		// Small bottle.
		. '<g class="ha-bottle ha-bottle--2"><g transform="rotate(7 292 410)"><rect x="244" y="290" width="102" height="180" rx="24" fill="#f4d3a2" stroke="#173b36" stroke-width="4"/>'
		. '<rect x="276" y="252" width="40" height="40" rx="8" fill="#e3ba96" stroke="#173b36" stroke-width="4"/>'
		. '<path d="M286 252v-26h44v12" fill="none" stroke="#173b36" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>'
		. '<rect x="258" y="330" width="74" height="78" fill="#f4eee1"/>'
		. '<text x="295" y="364" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="13" fill="#173b36">DISH</text>'
		. '<text x="295" y="384" text-anchor="middle" font-family="Arial,sans-serif" font-weight="800" font-size="13" fill="#173b36">SOAP</text></g></g>'
		// Refill tablets dish.
		. '<ellipse cx="80" cy="470" rx="48" ry="12" fill="#f8f5eb" stroke="#173b36" stroke-width="4"/>'
		. '<g class="ha-tabs" fill="#fff" stroke="#173b36" stroke-width="3"><circle cx="64" cy="458" r="12"/><circle cx="92" cy="456" r="12"/></g>'
		// Fizz from the refill tablets (hidden in the static design).
		. '<g class="ha-fizz" fill="#fffdf8" stroke="#173b36" stroke-width="2"><circle cx="70" cy="440" r="5"/><circle cx="88" cy="440" r="3.5"/><circle cx="78" cy="440" r="4"/><circle cx="96" cy="440" r="3"/></g>'
		// Sparkles.
		. '<path class="ha-spark" d="M70 120v26M57 133h26" stroke="#173b36" stroke-width="3" stroke-linecap="round"/>'
		. '<path class="ha-spark ha-spark--2" d="M500 300v20M490 310h20" stroke="#173b36" stroke-width="3" stroke-linecap="round"/>'
		. '</svg>';
}
