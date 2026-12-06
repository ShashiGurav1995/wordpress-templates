<?php
/**
 * Original blueprint-style SVG drawings of parts, used when a product has no
 * photo, plus the home-page exploded-view hero.
 *
 * @package Fettlebox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Line drawing for a part (inside a 400×300 box). Uses classes .ln (ink line),
 * .ac (orange accent fill), .lt (light fill), .th (thin line).
 *
 * @param string $key Part key.
 * @return string
 */
function fettlebox_part_drawing( $key ) {
	switch ( $key ) {
		case 'belt':
			return '<path class="ln w8" d="M120 105h160a42 42 0 0 1 0 84H120a42 42 0 0 1 0-84z"/><path class="th" stroke-dasharray="6 6" d="M120 117h160a30 30 0 0 1 0 60H120a30 30 0 0 1 0-60z"/><circle class="lt ln" cx="120" cy="147" r="24"/><circle class="ac" cx="120" cy="147" r="7"/><circle class="lt ln" cx="280" cy="147" r="34"/><circle class="ac" cx="280" cy="147" r="9"/>';
		case 'gasket':
			return '<circle class="ln w16" cx="200" cy="145" r="82"/><circle class="th" stroke-dasharray="5 6" cx="200" cy="145" r="64"/><circle class="th" cx="200" cy="145" r="100"/><rect class="ac" x="192" y="220" width="16" height="12" rx="3"/>';
		case 'wheel':
			return '<circle class="lt ln w8" cx="150" cy="145" r="52"/><circle class="ac" cx="150" cy="145" r="14"/><circle class="th" cx="150" cy="145" r="34"/><circle class="lt ln w8" cx="275" cy="160" r="38"/><circle class="ac" cx="275" cy="160" r="10"/><path class="ln" d="M150 145h-80M275 160h70"/>';
		case 'fuse':
			return '<rect class="lt ln" x="160" y="125" width="80" height="40" rx="10"/><path class="ln w4" d="M160 145H105M240 145h55"/><rect class="ac" x="80" y="133" width="28" height="24" rx="3"/><rect class="ac" x="292" y="133" width="28" height="24" rx="3"/><path class="th" d="M175 145h50"/>';
		case 'screen':
			return '<rect class="lt ln" x="120" y="70" width="160" height="170" rx="22"/><path class="th" d="M140 95h120M140 115h120M140 135h120M140 155h120M140 175h120M140 195h120M140 215h120M160 85v145M185 85v145M210 85v145M235 85v145M260 85v145"/><rect class="ac" x="170" y="52" width="60" height="22" rx="8"/>';
		case 'pump':
			return '<circle class="lt ln w6" cx="175" cy="150" r="58"/><path class="ln" d="M175 150l24-36M175 150l40 14M175 150l-6 42M175 150l-40-18M175 150l-12-44"/><circle class="ac" cx="175" cy="150" r="11"/><rect class="lt ln" x="225" y="120" width="90" height="60" rx="8"/><path class="ln w6" d="M150 95V60h-40"/><path class="th" d="M245 132v36M265 132v36M285 132v36"/>';
		case 'filter':
			return '<path class="lt ln" d="M150 80h100v150a50 14 0 0 1-100 0z"/><ellipse class="lt ln" cx="200" cy="80" rx="50" ry="14"/><path class="th" d="M162 98v128M175 99v132M188 100v134M200 100v134M212 100v134M225 99v132M238 98v128"/><rect class="ac" x="185" y="50" width="30" height="22" rx="4"/>';
		case 'icemaker':
			return '<rect class="lt ln" x="90" y="120" width="200" height="70" rx="10"/><path class="ln" d="M110 125a18 18 0 0 0 36 0M150 125a18 18 0 0 0 36 0M190 125a18 18 0 0 0 36 0M230 125a18 18 0 0 0 36 0"/><rect class="ac" x="290" y="110" width="40" height="90" rx="6"/><path class="ln w4" d="M100 105h180"/><path class="th" d="M300 200v30"/>';
		case 'bin':
			return '<path class="lt ln" d="M95 110h210l-16 100H111z"/><path class="th" d="M95 130h210"/><path class="ac" d="M95 110h210v10H95z"/><path class="th" d="M150 150h100"/>';
		case 'element':
			return '<path class="ln w8" d="M110 90v120h40V110h40v100h40V110h40v100h20"/><rect class="ac" x="96" y="70" width="28" height="22" rx="4"/><rect class="ac" x="276" y="198" width="28" height="22" rx="4"/>';
		case 'knob':
			return '<circle class="lt ln w6" cx="200" cy="140" r="62"/><circle class="th" cx="200" cy="140" r="46"/><path class="ln w6" d="M200 140V92"/><circle class="ac" cx="200" cy="92" r="7"/><path class="ln" d="M150 220h100"/><path class="lt ln" d="M190 220v-14h20v14"/>';
		case 'igniter':
			return '<rect class="lt ln" x="95" y="130" width="70" height="40" rx="6"/><path class="ln w8" d="M165 150h120"/><path class="ac" d="M200 142h80v16h-80z"/><path class="ln" d="M95 140c-30 0-30-40-60-40M95 160c-30 0-30 40-60 40"/>';
		case 'brush':
			return '<rect class="lt ln" x="90" y="125" width="220" height="44" rx="22"/><path class="th" d="M110 125l20 44M140 125l20 44M170 125l20 44M200 125l20 44M230 125l20 44M260 125l20 44"/><rect class="ac" x="70" y="132" width="22" height="30" rx="4"/><rect class="ac" x="308" y="132" width="22" height="30" rx="4"/>';
		case 'battery':
			return '<rect class="lt ln" x="110" y="100" width="170" height="100" rx="12"/><rect class="ac" x="280" y="130" width="20" height="40" rx="4"/><path class="ac" d="M135 125h28v50h-28zM172 125h28v50h-28zM209 125h28v50h-28z"/><path class="th" d="M246 125h20v50h-20z"/>';
		case 'cartridge':
			return '<rect class="lt ln" x="165" y="110" width="70" height="120" rx="10"/><rect class="ln" x="190" y="70" width="20" height="40" rx="3"/><path class="ac" d="M160 140h80v8h-80zM160 200h80v8h-80z"/><path class="th" d="M180 160v40M200 160v40M220 160v40"/>';
		case 'valve':
			return '<rect class="lt ln" x="175" y="70" width="40" height="160" rx="8"/><rect class="lt ln" x="160" y="120" width="70" height="50" rx="10"/><path class="ln w4" d="M215 90h70"/><circle class="ac" cx="292" cy="90" r="12"/><path class="ln" d="M195 230v25"/><rect class="ac" x="180" y="250" width="30" height="12" rx="3"/>';
		case 'blade':
			return '<path class="lt ln" d="M70 150l30-18h200l30 18-30 18H100z"/><circle class="ac" cx="200" cy="150" r="12"/><path class="ln" d="M100 132l-10-18M300 168l10 18"/><path class="th" d="M120 150h60M220 150h60"/>';
		case 'spool':
			return '<circle class="lt ln w6" cx="200" cy="145" r="62"/><circle class="th" cx="200" cy="145" r="48"/><circle class="th" cx="200" cy="145" r="36"/><circle class="ac" cx="200" cy="145" r="14"/><path class="ln" d="M262 140c30 0 40 20 70 20M138 150c-30 0-40-20-70-20"/>';
		case 'toolkit':
			return '<rect class="lt ln" x="80" y="90" width="240" height="130" rx="14"/><path class="ln w6" d="M110 110v90M140 110v90"/><rect class="ac" x="104" y="100" width="12" height="30" rx="3"/><rect class="ac" x="134" y="100" width="12" height="30" rx="3"/><path class="ln" d="M175 120l40 70M215 120l-40 70"/><circle class="th" cx="270" cy="155" r="26"/><path class="ln" d="M262 155h16"/>';
		default:
			return '<path class="lt ln w6" d="M155 82h90l45 78-45 78h-90l-45-78z"/><circle class="ac" cx="200" cy="160" r="34"/><circle class="lt" cx="200" cy="160" r="18"/>';
	}
}

/**
 * Human label for a part key.
 *
 * @param string $key Key.
 * @return string
 */
function fettlebox_part_label( $key ) {
	$labels = array(
		'belt'      => __( 'Drive belt', 'fettlebox' ),
		'gasket'    => __( 'Gasket', 'fettlebox' ),
		'wheel'     => __( 'Roller', 'fettlebox' ),
		'fuse'      => __( 'Thermal fuse', 'fettlebox' ),
		'screen'    => __( 'Lint screen', 'fettlebox' ),
		'pump'      => __( 'Pump', 'fettlebox' ),
		'filter'    => __( 'Filter', 'fettlebox' ),
		'icemaker'  => __( 'Ice maker', 'fettlebox' ),
		'bin'       => __( 'Door bin', 'fettlebox' ),
		'element'   => __( 'Element', 'fettlebox' ),
		'knob'      => __( 'Knob', 'fettlebox' ),
		'igniter'   => __( 'Igniter', 'fettlebox' ),
		'brush'     => __( 'Brush roll', 'fettlebox' ),
		'battery'   => __( 'Battery', 'fettlebox' ),
		'cartridge' => __( 'Cartridge', 'fettlebox' ),
		'valve'     => __( 'Fill valve', 'fettlebox' ),
		'blade'     => __( 'Blade', 'fettlebox' ),
		'spool'     => __( 'Spool', 'fettlebox' ),
		'toolkit'   => __( 'Toolkit', 'fettlebox' ),
	);
	return isset( $labels[ $key ] ) ? $labels[ $key ] : __( 'Part', 'fettlebox' );
}

/**
 * Full blueprint card for a part.
 *
 * @param string $key   Part key.
 * @param string $code  Part number shown on the drawing.
 * @param string $class Extra class.
 * @return string
 */
function fettlebox_part_art( $key, $code = '', $class = '' ) {
	static $n = 0;
	++$n;
	$pid   = 'fbgrid' . $n;
	$label = strtoupper( fettlebox_part_label( $key ) );
	$svg   = '<svg class="part-art ' . esc_attr( $class ) . '" viewBox="0 0 400 300" role="img" aria-label="' . esc_attr( fettlebox_part_label( $key ) ) . '">';
	$svg  .= '<defs><pattern id="' . $pid . '" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M20 0H0v20" fill="none" stroke="var(--grid,#cfdbe6)" stroke-width="1"/></pattern></defs>';
	$svg  .= '<rect width="400" height="300" fill="var(--blue-l,#e9eff5)"/><rect width="400" height="300" fill="url(#' . $pid . ')"/>';
	$svg  .= '<g class="drawing">' . fettlebox_part_drawing( $key ) . '</g>';
	$svg  .= '<g class="caption"><path d="M16 262h368" stroke="var(--ink,#1b1f23)" stroke-width="1"/><text x="16" y="284">' . esc_html( $label ) . '</text>';
	if ( $code ) {
		$svg .= '<text x="384" y="284" text-anchor="end">' . esc_html( $code ) . '</text>';
	}
	$svg .= '</g></svg>';
	return $svg;
}

/**
 * Part key for a product: explicit _fb_art meta, else guessed from part type / name.
 *
 * @param int $product_id Product.
 * @return string
 */
function fettlebox_product_art_key( $product_id ) {
	$k = (string) get_post_meta( $product_id, '_fb_art', true );
	if ( $k ) {
		return $k;
	}
	$hay = strtolower( get_the_title( $product_id ) );
	$t   = taxonomy_exists( 'fb_part_type' ) ? wp_get_post_terms( $product_id, 'fb_part_type', array( 'fields' => 'names' ) ) : array();
	if ( ! is_wp_error( $t ) && $t ) {
		$hay .= ' ' . strtolower( implode( ' ', $t ) );
	}
	$map = array(
		'belt'      => 'belt',
		'gasket'    => 'gasket',
		'seal'      => 'gasket',
		'roller'    => 'wheel',
		'wheel'     => 'wheel',
		'fuse'      => 'fuse',
		'thermostat' => 'fuse',
		'lint'      => 'screen',
		'pump'      => 'pump',
		'filter'    => 'filter',
		'ice'       => 'icemaker',
		'bin'       => 'bin',
		'shelf'     => 'bin',
		'element'   => 'element',
		'knob'      => 'knob',
		'igniter'   => 'igniter',
		'brush'     => 'brush',
		'battery'   => 'battery',
		'cartridge' => 'cartridge',
		'valve'     => 'valve',
		'blade'     => 'blade',
		'spool'     => 'spool',
		'tool'      => 'toolkit',
	);
	foreach ( $map as $needle => $key ) {
		if ( false !== strpos( $hay, $needle ) ) {
			return $key;
		}
	}
	return 'part';
}

/**
 * Home hero: exploded view of a washer drive, with numbered callouts.
 *
 * @return string
 */
function fettlebox_hero_art() {
	ob_start();
	?>
	<svg class="hero-art" viewBox="0 0 560 520" role="img" aria-labelledby="hero-art-title">
		<title id="hero-art-title"><?php esc_html_e( 'Exploded diagram of a washing machine drive: drum, belt, motor pulley and a fit-checked part tag', 'fettlebox' ); ?></title>
		<defs>
			<pattern id="hero-grid" width="24" height="24" patternUnits="userSpaceOnUse"><path d="M24 0H0v24" fill="none" stroke="var(--grid-d,#c3d2e0)" stroke-width="1"/></pattern>
		</defs>
		<rect x="0" y="0" width="560" height="520" rx="28" fill="var(--blue-l,#e9eff5)"/>
		<rect x="0" y="0" width="560" height="520" rx="28" fill="url(#hero-grid)"/>
		<g class="drawing">
			<!-- cabinet outline -->
			<rect class="th" x="64" y="56" width="300" height="360" rx="18" stroke-dasharray="7 7"/>
			<!-- drum -->
			<circle class="lt ln w6" cx="214" cy="200" r="112"/>
			<circle class="th" cx="214" cy="200" r="86"/>
			<circle class="th" cx="214" cy="200" r="60" stroke-dasharray="4 6"/>
			<path class="th" d="M214 88v224M102 200h224"/>
			<circle class="ac" cx="214" cy="200" r="16"/>
			<!-- belt -->
			<path class="ln w8 belt-path" d="M214 140c60 0 100 54 120 140l70 52c18 12 18 40-6 46-20 6-40-6-46-20l-52-90c-20-40-50-48-86-48"/>
			<!-- motor -->
			<rect class="lt ln" x="372" y="352" width="120" height="78" rx="12"/>
			<circle class="lt ln w6" cx="384" cy="352" r="20"/>
			<circle class="ac" cx="384" cy="352" r="6"/>
			<path class="th" d="M398 368v48M422 368v48M446 368v48M470 368v48"/>
		</g>
		<!-- callouts -->
		<g class="callouts">
			<g class="callout"><circle cx="78" cy="90" r="15"/><text x="78" y="95">1</text><path d="M93 96l60 30"/></g>
			<g class="callout"><circle cx="470" cy="236" r="15"/><text x="470" y="241">2</text><path d="M455 242l-80 40"/></g>
			<g class="callout"><circle cx="506" cy="320" r="15"/><text x="506" y="325">3</text><path d="M492 328l-34 24"/></g>
		</g>
		<!-- part tag -->
		<g class="tag" transform="translate(300 52)">
			<rect width="220" height="96" rx="12" fill="var(--card,#fff)" stroke="var(--ink,#1b1f23)" stroke-width="2"/>
			<circle cx="22" cy="22" r="6" fill="none" stroke="var(--ink,#1b1f23)" stroke-width="2"/>
			<text class="tag-k" x="40" y="28"><?php esc_html_e( 'PART 2 · DRIVE BELT', 'fettlebox' ); ?></text>
			<text class="tag-n" x="18" y="58">AW-8541</text>
			<g transform="translate(18 68)"><rect width="132" height="20" rx="10" fill="var(--ok-l,#e3f1e8)"/><path d="m9 10 3.5 3.5 6-7" stroke="var(--ok,#2e7d4f)" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/><text class="tag-ok" x="26" y="14"><?php esc_html_e( 'Fits AWT-5200', 'fettlebox' ); ?></text></g>
		</g>
	</svg>
	<?php
	return ob_get_clean();
}
