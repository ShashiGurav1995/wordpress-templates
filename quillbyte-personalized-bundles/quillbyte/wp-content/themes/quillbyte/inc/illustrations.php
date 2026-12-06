<?php
/**
 * Original SVG illustrations used as product and post art until real photos are added.
 * Every illustration is split down the middle: the keepsake you hold on a foil half,
 * the phone that plays the digital half on a screen half.
 *
 * @package Quillbyte
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Left-half drawings (the physical keepsake), centred on x = 100.
 *
 * @param string $key Art key.
 * @return string
 */
function quillbyte_art_object( $key ) {
	$ink  = '#272554';
	$s    = ' stroke="' . $ink . '" stroke-width="4" stroke-linejoin="round" stroke-linecap="round"';
	$wave = '';
	for ( $i = 0; $i < 9; $i++ ) {
		$h     = 8 + 26 * abs( sin( $i * 0.9 + 0.4 ) );
		$wave .= '<rect x="' . ( 62 + $i * 9 ) . '" y="' . ( 190 - $h / 2 ) . '" width="5" height="' . $h . '" rx="2.5" fill="' . $ink . '"/>';
	}
	switch ( $key ) {
		case 'starmap':
			return '<rect x="40" y="110" width="120" height="160" fill="#fff"' . $s . '/>'
				. '<circle cx="100" cy="178" r="42" fill="' . $ink . '"/>'
				. '<g fill="#f0b43c"><circle cx="86" cy="160" r="2.5"/><circle cx="110" cy="168" r="2"/><circle cx="96" cy="190" r="2.5"/><circle cx="120" cy="188" r="1.8"/><circle cx="80" cy="198" r="1.6"/></g>'
				. '<path d="M86 160l24 8-14 22 24-2" stroke="#f0b43c" stroke-width="1.2" fill="none"/>'
				. '<rect x="70" y="236" width="60" height="5" rx="2.5" fill="' . $ink . '"/><rect x="80" y="248" width="40" height="4" rx="2" fill="' . $ink . '" opacity=".5"/>';
		case 'pet':
			return '<rect x="40" y="110" width="120" height="160" fill="#fff"' . $s . '/>'
				. '<rect x="52" y="122" width="96" height="112" fill="#f7d9c4"/>'
				. '<path d="M72 214c0-26 12-44 28-44s28 18 28 44z" fill="' . $ink . '"/>'
				. '<path d="M78 172l-6-26 20 14M122 172l6-26-20 14" fill="' . $ink . '"/>'
				. '<circle cx="92" cy="190" r="3" fill="#fff"/><circle cx="108" cy="190" r="3" fill="#fff"/><path d="M96 202h8l-4 4z" fill="#f0b43c"/>'
				. '<rect x="76" y="248" width="48" height="5" rx="2.5" fill="' . $ink . '"/>';
		case 'book':
			return '<path d="M48 118h92a8 8 0 018 8v142H56a8 8 0 01-8-8z" fill="#7c8bff"' . $s . '/>'
				. '<path d="M48 118v142a8 8 0 008 8" fill="none"' . $s . '/><path d="M60 118v150" stroke="' . $ink . '" stroke-width="3"/>'
				. '<circle cx="104" cy="170" r="22" fill="#f0b43c"/><path d="M94 172l6-12 4 8 4-8 6 12" fill="none" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/>'
				. '<rect x="78" y="212" width="52" height="6" rx="3" fill="#fff"/><rect x="86" y="226" width="36" height="4" rx="2" fill="#fff" opacity=".7"/>';
		case 'box':
			return '<path d="M36 170h128v86H36z" fill="#d9a35a"' . $s . '/>'
				. '<path d="M30 150h140v22H30z" fill="#e8b96f"' . $s . '/>'
				. '<path d="M70 200h60M78 214h44" stroke="' . $ink . '" stroke-width="3" stroke-linecap="round" opacity=".7"/>'
				. '<circle cx="100" cy="161" r="5" fill="#7c8bff" stroke="' . $ink . '" stroke-width="2"/>'
				. '<path d="M100 132c8 4 12 10 12 18M100 124c14 6 20 16 20 26" fill="none" stroke="#7c8bff" stroke-width="3" stroke-linecap="round"/>';
		case 'pen':
			return '<rect x="58" y="100" width="44" height="180" rx="22" fill="#e8b96f"' . $s . ' transform="rotate(-14 80 190)"/>'
				. '<g transform="rotate(26 120 190)"><rect x="112" y="110" width="16" height="120" rx="8" fill="' . $ink . '"/><path d="M112 230h16l-8 26z" fill="#f0b43c" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/><rect x="114" y="150" width="12" height="3" fill="#f0b43c"/></g>';
		case 'key':
			return '<circle cx="100" cy="118" r="18" fill="none"' . $s . '/>'
				. '<rect x="58" y="134" width="84" height="118" rx="20" fill="#e8b96f"' . $s . '/>'
				. '<circle cx="100" cy="152" r="6" fill="#fff" stroke="' . $ink . '" stroke-width="3"/>'
				. '<rect x="74" y="190" width="52" height="6" rx="3" fill="' . $ink . '"/><rect x="82" y="206" width="36" height="4" rx="2" fill="' . $ink . '" opacity=".55"/>'
				. '<path d="M128 228c6-4 8-10 8-16" fill="none" stroke="#7c8bff" stroke-width="3" stroke-linecap="round"/>';
		case 'card':
			return '<path d="M54 120l92-10v150l-92 10z" fill="#fff"' . $s . '/>'
				. '<path d="M54 120l-14 8v150l14-8" fill="#e8e5f2"' . $s . '/>'
				. '<g fill="#f0b43c"><rect x="76" y="140" width="8" height="8" rx="2" transform="rotate(20 80 144)"/><circle cx="118" cy="146" r="4"/><rect x="100" y="166" width="7" height="7" rx="2"/></g>'
				. '<g fill="#7c8bff"><circle cx="86" cy="170" r="3.5"/><rect x="124" y="174" width="7" height="7" rx="2" transform="rotate(-25 128 178)"/></g>'
				. '<rect x="72" y="208" width="56" height="6" rx="3" fill="' . $ink . '"/><rect x="78" y="222" width="40" height="4" rx="2" fill="' . $ink . '" opacity=".5"/>';
		case 'textile':
			return '<rect x="38" y="196" width="124" height="44" rx="12" fill="#c9d8c2"' . $s . '/>'
				. '<rect x="44" y="160" width="112" height="40" rx="12" fill="#f6e2d8"' . $s . '/>'
				. '<rect x="50" y="126" width="100" height="38" rx="12" fill="#fff"' . $s . '/>'
				. '<path d="M112 140h26M112 150h18" stroke="#f0b43c" stroke-width="3" stroke-dasharray="3 3" stroke-linecap="round"/>'
				. '<path d="M38 222h124" stroke="' . $ink . '" stroke-width="2" stroke-dasharray="4 5" opacity=".5"/>';
		case 'digital':
			return '<path d="M40 140h120v96H40z" fill="#fff"' . $s . '/>'
				. '<path d="M40 140l60 52 60-52" fill="none"' . $s . '/>'
				. '<circle cx="138" cy="132" r="16" fill="#f0b43c" stroke="' . $ink . '" stroke-width="3"/><path d="M131 132l5 5 9-10" fill="none" stroke="' . $ink . '" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>';
		case 'print':
		default:
			return '<rect x="40" y="110" width="120" height="160" fill="#fff"' . $s . '/>'
				. '<rect x="54" y="124" width="92" height="132" fill="none" stroke="' . $ink . '" stroke-width="1.5" opacity=".3"/>'
				. $wave
				. '<rect x="66" y="226" width="44" height="4" rx="2" fill="' . $ink . '"/>'
				. '<rect x="124" y="230" width="14" height="14" fill="' . $ink . '"/><rect x="128" y="234" width="6" height="6" fill="#fff"/>';
	}
}

/**
 * Right-half phone screen contents.
 *
 * @param string $kind wave|play|stars.
 * @return string
 */
function quillbyte_art_screen( $kind ) {
	$ink = '#272554';
	switch ( $kind ) {
		case 'stars':
			return '<g fill="#fff"><circle cx="276" cy="160" r="3"/><circle cx="310" cy="146" r="2.2"/><circle cx="328" cy="178" r="3"/><circle cx="292" cy="198" r="2"/><circle cx="318" cy="222" r="2.6"/><circle cx="272" cy="236" r="1.8"/></g>'
				. '<path d="M276 160l34-14 18 32-36 20 26 24" fill="none" stroke="#fff" stroke-width="1.4" opacity=".8"/>'
				. '<rect x="270" y="258" width="60" height="6" rx="3" fill="' . $ink . '"/>';
		case 'play':
			return '<circle cx="300" cy="190" r="30" fill="#fff"/><path d="M292 176l22 14-22 14z" fill="' . $ink . '"/>'
				. '<rect x="266" y="252" width="68" height="4" rx="2" fill="#fff" opacity=".6"/><rect x="266" y="252" width="30" height="4" rx="2" fill="' . $ink . '"/>';
		case 'wave':
		default:
			$bars = '';
			for ( $i = 0; $i < 11; $i++ ) {
				$h     = 10 + 54 * abs( sin( $i * 0.75 + 0.2 ) );
				$bars .= '<rect x="' . ( 264 + $i * 7 ) . '" y="' . ( 186 - $h / 2 ) . '" width="4" height="' . $h . '" rx="2" fill="#fff"/>';
			}
			return $bars . '<circle cx="300" cy="252" r="14" fill="' . $ink . '"/><path d="M296 245l10 7-10 7z" fill="#fff"/>';
	}
}

/**
 * Full illustration.
 *
 * @param string $key   Art key (print, starmap, pet, book, box, pen, key, card, textile, digital).
 * @param string $label Accessible label (empty = decorative).
 * @param string $class Extra class.
 * @return string
 */
function quillbyte_art( $key = 'print', $label = '', $class = '' ) {
	$screens = array(
		'print'   => 'wave',
		'starmap' => 'stars',
		'pet'     => 'play',
		'book'    => 'wave',
		'box'     => 'play',
		'pen'     => 'wave',
		'key'     => 'wave',
		'card'    => 'play',
		'textile' => 'wave',
		'digital' => 'wave',
	);
	$key     = isset( $screens[ $key ] ) ? $key : 'print';
	$a11y    = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true" focusable="false"';
	return '<svg class="art art--' . esc_attr( $key ) . ' ' . esc_attr( $class ) . '" viewBox="0 0 400 400" preserveAspectRatio="xMidYMid slice" ' . $a11y . '>'
		. '<rect width="200" height="400" fill="#fbebc6"/><rect x="200" width="200" height="400" fill="#e3e6ff"/>'
		. '<path d="M200 24V376" stroke="#272554" stroke-width="2" stroke-dasharray="3 9" stroke-linecap="round" opacity=".3"/>'
		. quillbyte_art_object( $key )
		. '<rect x="242" y="92" width="116" height="216" rx="20" fill="#272554"/>'
		. '<rect x="250" y="104" width="100" height="192" rx="12" fill="#7c8bff"/>'
		. '<rect x="284" y="110" width="32" height="5" rx="2.5" fill="#272554"/>'
		. quillbyte_art_screen( $screens[ $key ] )
		. '</svg>';
}

/**
 * Art key for a product: by slug keywords first, then by category.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function quillbyte_product_art_key( $product_id ) {
	$slug = (string) get_post_field( 'post_name', $product_id );
	foreach ( array(
		'star'     => 'starmap',
		'pet'      => 'pet',
		'pen'      => 'pen',
		'keyring'  => 'key',
		'cushion'  => 'textile',
		'blanket'  => 'textile',
		'recipe'   => 'box',
		'guest'    => 'book',
		'tribute'  => 'card',
	) as $needle => $art ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $art;
		}
	}
	$cats = quillbyte_default_categories();
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			if ( isset( $cats[ $t->slug ] ) ) {
				return $cats[ $t->slug ][2];
			}
		}
	}
	return 'print';
}
