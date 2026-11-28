<?php
/**
 * Original inline SVG illustrations: phone cases, accessories and the hero scene.
 * Used wherever a product or category has no photo yet. No external images.
 *
 * @package Coverlore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Palette per art key: [background, case body, accent, ink].
 *
 * @param string $key Art key.
 * @return array
 */
function coverlore_art_palette( $key ) {
	$p = array(
		'case'    => array( '#eee7dd', '#f6e9de', '#b9db6b', '#201e20' ),
		'custom'  => array( '#efb896', '#f8f7f3', '#cfcae8', '#201e20' ),
		'clear'   => array( '#cfcae8', '#ffffff', '#b9db6b', '#201e20' ),
		'rugged'  => array( '#c7dc9a', '#9fb88a', '#efb896', '#201e20' ),
		'wallet'  => array( '#edd2b9', '#efb896', '#f8f7f3', '#201e20' ),
		'strap'   => array( '#d8d2eb', '#201e20', '#b9db6b', '#201e20' ),
		'charger' => array( '#e6e3df', '#f8f7f3', '#b9db6b', '#201e20' ),
		'screen'  => array( '#e7eee1', '#201e20', '#cfcae8', '#201e20' ),
	);
	return isset( $p[ $key ] ) ? $p[ $key ] : $p['case'];
}

/**
 * Case colour from a product's finish text, so cards are not all the same colour.
 *
 * @param string $finish Finish text, e.g. "Cherry and cream check".
 * @return string Hex colour or '' when nothing matches.
 */
function coverlore_finish_tint( $finish ) {
	$finish = strtolower( (string) $finish );
	$map    = array(
		'cherry'   => '#e99b9d',
		'lilac'    => '#c7c2e6',
		'lavender' => '#c7c2e6',
		'smoke'    => '#b9b5b8',
		'grey'     => '#b9b5b8',
		'moss'     => '#9fb88a',
		'green'    => '#9fb88a',
		'black'    => '#3a373a',
		'ink'      => '#3a373a',
		'espresso' => '#7a5640',
		'brown'    => '#7a5640',
		'peach'    => '#efb896',
		'lime'     => '#b9db6b',
		'cream'    => '#f6e9de',
		'butter'   => '#f6e9de',
	);
	foreach ( $map as $word => $hex ) {
		if ( false !== strpos( $finish, $word ) ) {
			return $hex;
		}
	}
	return '';
}

/**
 * The back of a phone case (shared by several keys).
 *
 * @param string $body  Fill.
 * @param string $ink   Stroke.
 * @param string $extra Extra markup drawn on the case.
 * @param bool   $ring  Draw the magnet ring.
 * @return string
 */
function coverlore_art_case_back( $body, $ink, $extra = '', $ring = true ) {
	$dark = '#3a373a' === $body || '#7a5640' === $body;
	$line = $dark ? '#f8f7f3' : $ink;
	return '<g transform="rotate(6 205 250)">'
		. '<rect x="118" y="66" width="174" height="350" rx="38" fill="' . $body . '" stroke="' . $ink . '" stroke-width="6"/>'
		. '<rect x="138" y="86" width="78" height="78" rx="26" fill="none" stroke="' . $line . '" stroke-width="5"/>'
		. '<circle cx="164" cy="112" r="13" fill="' . $ink . '"/><circle cx="192" cy="138" r="13" fill="' . $ink . '"/><circle cx="192" cy="112" r="5" fill="' . $line . '" opacity=".6"/>'
		. ( $ring ? '<circle cx="205" cy="262" r="50" fill="none" stroke="' . $line . '" stroke-width="3" stroke-dasharray="6 7" opacity=".45"/>' : '' )
		. $extra
		. '</g>';
}

/**
 * Object drawn on top of the art background.
 *
 * @param string $key Art key.
 * @param array  $c   Palette.
 * @return string
 */
function coverlore_art_object( $key, $c ) {
	list( $bg, $body, $accent, $ink ) = $c;
	$shadow = '<ellipse cx="205" cy="440" rx="118" ry="13" fill="' . $ink . '" opacity=".1"/>';
	switch ( $key ) {
		case 'custom':
			return $shadow . coverlore_art_case_back(
				$body,
				$ink,
				'<text x="205" y="300" text-anchor="middle" font-family="Georgia,\'Times New Roman\',serif" font-size="72" fill="' . $ink . '">A&amp;J</text>'
				. '<path d="M160 322h90" stroke="' . $ink . '" stroke-width="3" stroke-linecap="round"/>'
				. '<circle cx="262" cy="372" r="16" fill="' . $accent . '" stroke="' . $ink . '" stroke-width="3"/>',
				false
			);
		case 'clear':
			return $shadow
				. '<g transform="rotate(6 205 250)">'
				. '<rect x="126" y="74" width="158" height="334" rx="32" fill="#201e20"/>'
				. '<rect x="134" y="82" width="142" height="318" rx="26" fill="#b4d886"/><path d="M134 260l142-60v80L134 340z" fill="#f4c3a4"/><path d="M134 340l142-60v94a26 26 0 01-26 26H160a26 26 0 01-26-26z" fill="#d9d3ee"/>'
				. '<rect x="118" y="66" width="174" height="350" rx="38" fill="#ffffff" fill-opacity=".38" stroke="' . $ink . '" stroke-width="6"/>'
				. '<rect x="138" y="86" width="78" height="78" rx="26" fill="#ffffff" fill-opacity=".5" stroke="' . $ink . '" stroke-width="5"/>'
				. '<circle cx="164" cy="112" r="13" fill="' . $ink . '"/><circle cx="192" cy="138" r="13" fill="' . $ink . '"/>'
				. '<path d="M248 96c18 6 26 20 28 40" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".85"/>'
				. '</g>';
		case 'rugged':
			$corners = '<g fill="' . $accent . '" stroke="' . $ink . '" stroke-width="5">'
				. '<path d="M118 120V104a38 38 0 0138-38h18v26h-22a8 8 0 00-8 8v20z"/>'
				. '<path d="M292 120V104a38 38 0 00-38-38h-18v26h22a8 8 0 018 8v20z"/>'
				. '<path d="M118 362v16a38 38 0 0038 38h18v-26h-22a8 8 0 01-8-8v-20z"/>'
				. '<path d="M292 362v16a38 38 0 01-38 38h-18v-26h22a8 8 0 008-8v-20z"/></g>';
			$ridges = '<path d="M150 232h110M150 252h110M150 272h110M150 292h110" stroke="' . $ink . '" stroke-width="4" stroke-linecap="round" opacity=".35"/>';
			return $shadow . coverlore_art_case_back( $body, $ink, $ridges . $corners, false );
		case 'wallet':
			$card = '<rect x="150" y="230" width="112" height="132" rx="14" fill="' . $accent . '" stroke="' . $ink . '" stroke-width="5"/>'
				. '<rect x="164" y="214" width="84" height="54" rx="8" fill="#cfcae8" stroke="' . $ink . '" stroke-width="4"/>'
				. '<path d="M178 232h40" stroke="' . $ink . '" stroke-width="4" stroke-linecap="round"/>'
				. '<path d="M176 300a30 18 0 0060 0" fill="none" stroke="' . $ink . '" stroke-width="4" stroke-linecap="round"/>';
			return $shadow . coverlore_art_case_back( $body, $ink, $card, false );
		case 'strap':
			return $shadow
				. '<g transform="rotate(-8 205 220)">'
				. '<rect x="140" y="70" width="130" height="250" rx="28" fill="' . $body . '" stroke="' . $ink . '" stroke-width="6"/>'
				. '<rect x="156" y="88" width="56" height="56" rx="18" fill="none" stroke="#f8f7f3" stroke-width="4"/>'
				. '<circle cx="176" cy="108" r="9" fill="#f8f7f3"/><circle cx="196" cy="128" r="9" fill="#f8f7f3"/>'
				. '</g>'
				. '<path d="M212 318c-6 50 28 92 70 96s76-30 70-74-48-58-80-40" fill="none" stroke="' . $accent . '" stroke-width="14" stroke-linecap="round"/>'
				. '<path d="M212 318c-6 50 28 92 70 96s76-30 70-74-48-58-80-40" fill="none" stroke="' . $ink . '" stroke-width="3" stroke-dasharray="2 12" stroke-linecap="round"/>'
				. '<g stroke="' . $ink . '" stroke-width="3"><circle cx="118" cy="360" r="14" fill="#efb896"/><circle cx="146" cy="376" r="14" fill="#cfcae8"/><circle cx="176" cy="384" r="14" fill="#f8f7f3"/></g>'
				. '<text x="146" y="381" text-anchor="middle" font-family="Arial,sans-serif" font-weight="700" font-size="14" fill="' . $ink . '">C</text>';
		case 'charger':
			return $shadow
				. '<path d="M205 300c0 70-60 60-90 110" fill="none" stroke="' . $ink . '" stroke-width="10" stroke-linecap="round"/>'
				. '<circle cx="205" cy="230" r="98" fill="' . $body . '" stroke="' . $ink . '" stroke-width="6"/>'
				. '<circle cx="205" cy="230" r="70" fill="none" stroke="' . $accent . '" stroke-width="14"/>'
				. '<circle cx="205" cy="230" r="70" fill="none" stroke="' . $ink . '" stroke-width="3" stroke-dasharray="5 8"/>'
				. '<path d="M214 192l-30 46h22l-8 34 30-48h-22z" fill="' . $ink . '"/>';
		case 'screen':
			return $shadow
				. '<g transform="rotate(-5 205 250)">'
				. '<rect x="118" y="66" width="174" height="350" rx="38" fill="' . $body . '"/>'
				. '<rect x="128" y="76" width="154" height="330" rx="30" fill="' . $accent . '"/>'
				. '<rect x="182" y="88" width="46" height="14" rx="7" fill="' . $body . '"/>'
				. '<path d="M150 200l80-90M170 260l100-110" stroke="#fff" stroke-width="12" stroke-linecap="round" opacity=".6"/>'
				. '<rect x="104" y="52" width="202" height="378" rx="46" fill="none" stroke="' . $ink . '" stroke-width="4" stroke-dasharray="14 10"/>'
				. '</g>';
		case 'case':
		default:
			$spark = '<path d="M248 360l7 17 17 7-17 7-7 17-7-17-17-7 17-7z" fill="' . $accent . '" stroke="' . $ink . '" stroke-width="3" stroke-linejoin="round"/>';
			return $shadow . coverlore_art_case_back( $body, $ink, $spark );
	}
}

/**
 * Full illustration.
 *
 * @param string $key   Art key.
 * @param string $label Accessible label (empty = decorative).
 * @param string $class Extra class.
 * @param string $tint  Optional case colour that overrides the palette.
 * @return string
 */
function coverlore_art( $key, $label = '', $class = '', $tint = '' ) {
	$c = coverlore_art_palette( $key );
	if ( $tint && in_array( $key, array( 'case', 'custom', 'rugged', 'wallet' ), true ) ) {
		$c[1] = $tint;
	}
	$a11y = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true" focusable="false"';
	return '<svg class="cl-art ' . esc_attr( $class ) . '" viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" ' . $a11y . '>'
		. '<rect width="400" height="500" fill="' . $c[0] . '"/>'
		. '<circle cx="330" cy="110" r="120" fill="#fff" opacity=".28"/>'
		. '<path d="M-20 440c110-30 260-34 440-6v86H-20z" fill="#fff" opacity=".3"/>'
		. coverlore_art_object( $key, $c )
		. '</svg>';
}

/**
 * Art key for a product (by its first matching category).
 *
 * @param int $product_id Product ID.
 * @return string
 */
function coverlore_product_art_key( $product_id ) {
	$defaults = coverlore_default_categories();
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
	$keys = array( 'case', 'custom', 'clear', 'rugged', 'wallet', 'strap', 'charger', 'screen' );
	return $keys[ $product_id % count( $keys ) ];
}

/**
 * Case colour for a product, from its finish.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function coverlore_product_tint( $product_id ) {
	return coverlore_finish_tint( get_post_meta( $product_id, '_cl_finish', true ) );
}

/**
 * Hero scene: a tilted custom case and a mini phone under an orbit, on a lavender arch.
 *
 * @return string
 */
function coverlore_hero_art() {
	return '<svg class="hero-art" viewBox="0 0 560 560" role="img" aria-label="' . esc_attr__( 'A cream Coverlore case with a lavender camera ring beside a small phone with a colourful screen, circled by an orbit line', 'coverlore' ) . '">'
		. '<defs><linearGradient id="cl-screen" x1="0" y1="0" x2="1" y2="1">'
		. '<stop offset="0" stop-color="#b4d886"/><stop offset=".42" stop-color="#b4d886"/><stop offset=".42" stop-color="#f4c3a4"/><stop offset=".64" stop-color="#f4c3a4"/><stop offset=".64" stop-color="#d9d3ee"/><stop offset="1" stop-color="#d9d3ee"/>'
		. '</linearGradient></defs>'
		. '<rect width="560" height="560" fill="#d6d0ec"/>'
		. '<circle class="ha-halo" cx="420" cy="230" r="215" fill="#e9d8bd"/>'
		// Orbit (back half).
		. '<ellipse cx="300" cy="330" rx="250" ry="78" fill="none" stroke="#201e20" stroke-width="3" stroke-dasharray="10 12" transform="rotate(-16 300 330)" opacity=".5"/>'
		// Big case.
		. '<g class="ha-case"><g transform="rotate(9 370 330)">'
		. '<rect x="262" y="118" width="226" height="430" rx="46" fill="#f6e9de" stroke="#201e20" stroke-width="7"/>'
		. '<rect x="286" y="144" width="88" height="88" rx="30" fill="none" stroke="#201e20" stroke-width="6"/>'
		. '<circle cx="330" cy="188" r="26" fill="#cfcae8" stroke="#201e20" stroke-width="5"/>'
		. '<circle cx="330" cy="188" r="9" fill="#201e20"/>'
		. '<circle cx="404" cy="420" r="44" fill="#b9db6b"/>'
		. '<circle cx="438" cy="318" r="15" fill="#efb896"/>'
		. '<text x="376" y="512" text-anchor="middle" font-family="Georgia,\'Times New Roman\',serif" font-size="30" fill="#201e20">coverlore</text>'
		. '</g></g>'
		// Mini phone with a strap.
		. '<g class="ha-phone"><g transform="rotate(-12 150 400)">'
		. '<rect x="74" y="262" width="150" height="262" rx="27" fill="#201e20"/>'
		. '<rect x="82" y="270" width="134" height="246" rx="21" fill="url(#cl-screen)"/>'
		. '<rect x="128" y="280" width="42" height="7" rx="3.5" fill="#201e20"/>'
		. '</g></g>'
		. '<path class="ha-strap" d="M120 520c-10 30 10 44 34 40" fill="none" stroke="#b9db6b" stroke-width="10" stroke-linecap="round"/>'
		// Orbit (front arc) and its moon.
		. '<path d="M66 412c80 40 260 34 420-36" fill="none" stroke="#201e20" stroke-width="3" stroke-linecap="round"/>'
		. '<circle class="ha-moon" cx="486" cy="376" r="14" fill="#efb896" stroke="#201e20" stroke-width="3"/>'
		// Sparkles.
		. '<path class="ha-spark" d="M96 120l8 20 20 8-20 8-8 20-8-20-20-8 20-8z" fill="#f8f7f3" stroke="#201e20" stroke-width="3" stroke-linejoin="round"/>'
		. '<path class="ha-spark ha-spark--2" d="M500 90l5 13 13 5-13 5-5 13-5-13-13-5 13-5z" fill="#b9db6b" stroke="#201e20" stroke-width="2.5" stroke-linejoin="round"/>'
		. '</svg>';
}
