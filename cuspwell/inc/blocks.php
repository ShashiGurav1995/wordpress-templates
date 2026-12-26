<?php
/**
 * Cuspwell's own blocks: logo, tooth finder and appointment card.
 *
 * @package cuspwell
 */

defined( 'ABSPATH' ) || exit;

function cuspwell_blocks() {
	return array(
		'brand' => array( __( 'Logo', 'cuspwell' ), 'cuspwell_brand' ),
		'arch'  => array( __( 'Tooth finder', 'cuspwell' ), 'cuspwell_arch' ),
		'card'  => array( __( 'Appointment card', 'cuspwell' ), 'cuspwell_card' ),
	);
}

/** Tooth positions along a dental arch, seen from above. Widths are true to life relative to each other. */
function cuspwell_teeth() {
	$kinds = array( 'wisdom', 'molar', 'molar', 'premolar', 'premolar', 'canine', 'incisor', 'incisor' );
	$names = array( __( 'wisdom tooth', 'cuspwell' ), __( 'second molar', 'cuspwell' ), __( 'first molar', 'cuspwell' ), __( 'second premolar', 'cuspwell' ), __( 'first premolar', 'cuspwell' ), __( 'canine', 'cuspwell' ), __( 'side front tooth', 'cuspwell' ), __( 'front tooth', 'cuspwell' ) );
	$wide  = array( 41, 45, 48, 32, 32, 34, 30, 38 );
	$deep  = array( 42, 45, 46, 38, 38, 33, 25, 25 );
	$order = array_merge( range( 0, 7 ), range( 7, 0 ) );
	$rx    = 186;
	$ry    = 232;
	$pts   = array();
	$len   = array( 0 );
	for ( $i = 0; $i <= 720; $i++ ) {
		$t      = M_PI * ( 0.015 + 0.970 * $i / 720 );
		$pts[]  = array( -$rx * cos( $t ), -$ry * sin( $t ), $t );
		$len[]  = $i ? end( $len ) + hypot( $pts[ $i ][0] - $pts[ $i - 1 ][0], $pts[ $i ][1] - $pts[ $i - 1 ][1] ) : 0;
	}
	array_shift( $len );
	$total = end( $len );
	$need  = array_sum( array_map( function ( $k ) use ( $wide ) { return $wide[ $k ]; }, $order ) );
	$gap   = ( $total - $need ) / 16;
	$out   = array();
	$at    = $gap / 2;
	foreach ( $order as $n => $k ) {
		$mid = $at + $wide[ $k ] / 2;
		$at += $wide[ $k ] + $gap;
		$i   = 0;
		while ( $i < 720 && $len[ $i ] < $mid ) {
			++$i;
		}
		$a     = rad2deg( atan2( $rx * sin( $pts[ $i ][2] ), 1 ) );
		$tan   = rad2deg( atan2( -$ry * cos( $pts[ $i ][2] ), $rx * sin( $pts[ $i ][2] ) ) );
		$side  = $n < 8 ? __( 'right', 'cuspwell' ) : __( 'left', 'cuspwell' );
		$out[] = array( 'x' => $pts[ $i ][0], 'y' => $pts[ $i ][1], 'r' => $tan, 'w' => $wide[ $k ], 'd' => $deep[ $k ], 'kind' => $kinds[ $k ], 'name' => $names[ $k ], 'side' => $side, 'n' => $n );
	}
	return $out;
}

function cuspwell_tooth_shape( $t ) {
	$w = $t['w'] / 2;
	$d = $t['d'] / 2;
	$r = 'incisor' === $t['kind'] ? 9 : ( 'canine' === $t['kind'] ? 15 : 14 );
	$s = '<rect class="t-body" x="' . -$w . '" y="' . -$d . '" width="' . 2 * $w . '" height="' . 2 * $d . '" rx="' . $r . '"/>';
	if ( in_array( $t['kind'], array( 'molar', 'wisdom' ), true ) ) {
		$s .= '<path class="t-line" d="M' . -$w * .55 . ' 0Q0 ' . -$d * .28 . ' ' . $w * .55 . ' 0M0 ' . -$d * .5 . 'Q' . $w * .16 . ' 0 0 ' . $d * .5 . '"/>';
	} elseif ( 'premolar' === $t['kind'] ) {
		$s .= '<path class="t-line" d="M' . -$w * .5 . ' 0Q0 ' . $d * .24 . ' ' . $w * .5 . ' 0"/>';
	}
	return $s;
}

function cuspwell_arch() {
	$want = array( 'check-up-and-cleaning', 'filling', 'root-canal', 'crown', 'tooth-removal', 'implant', 'braces-and-aligners', 'whitening', 'gum-care' );
	$svc  = array();
	foreach ( $want as $slug ) {
		$t = taxonomy_exists( 'fdc_service' ) ? get_term_by( 'slug', $slug, 'fdc_service' ) : null;
		if ( $t ) {
			$svc[ $slug ] = array( 'name' => $t->name, 'url' => get_term_link( $t ), 'price' => fdc_price( get_term_meta( $t->term_id, 'fdc_low', true ) ) . ' – ' . fdc_price( get_term_meta( $t->term_id, 'fdc_high', true ) ) );
		}
	}
	$teeth = cuspwell_teeth();
	$svg   = '';
	$opts  = '';
	foreach ( array( 'upper' => __( 'Upper', 'cuspwell' ), 'lower' => __( 'Lower', 'cuspwell' ) ) as $jaw => $label ) {
		$svg .= '<g class="jaw jaw--' . $jaw . '" transform="translate(240 ' . ( 'upper' === $jaw ? 274 : 366 ) . ')' . ( 'lower' === $jaw ? ' scale(1 -1)' : '' ) . '"><path class="gum" d="M-219 -8C-222 -160 -150 -264 0 -264S222 -160 219 -8C217 24 156 24 153 -10 149 -122 108 -198 0 -198S-149 -122 -153 -10C-156 24 -217 24 -219 -8Z"/>';
		foreach ( $teeth as $t ) {
			$name = $label . ' ' . $t['side'] . ' ' . $t['name'];
			$id   = $jaw . '-' . $t['n'];
			$svg .= '<g class="tooth" data-id="' . esc_attr( $id ) . '" data-kind="' . esc_attr( $t['kind'] ) . '" data-name="' . esc_attr( $name ) . '" style="--i:' . (int) $t['n'] . '" transform="translate(' . round( $t['x'], 1 ) . ' ' . round( $t['y'], 1 ) . ') rotate(' . round( $t['r'], 1 ) . ')"><g class="t-in">' . cuspwell_tooth_shape( $t ) . '</g></g>';
			$opts .= '<option value="' . esc_attr( $id ) . '">' . esc_html( $name ) . '</option>';
		}
		$svg .= '</g>';
	}
	$signs = array( 'check' => __( 'Just a check-up', 'cuspwell' ), 'cold' => __( 'Sharp with cold', 'cuspwell' ), 'ache' => __( 'Throbbing ache', 'cuspwell' ), 'chip' => __( 'Chipped or broken', 'cuspwell' ), 'gums' => __( 'Bleeding gums', 'cuspwell' ), 'gap' => __( 'Missing tooth', 'cuspwell' ), 'look' => __( 'How it looks', 'cuspwell' ) );
	$chips = '';
	foreach ( $signs as $k => $l ) {
		$chips .= '<label><input type="radio" name="arch-sign" value="' . esc_attr( $k ) . '"><span>' . esc_html( $l ) . '</span></label>';
	}
	$urgent = sprintf( /* translators: %s: emergency number */ __( 'If your face is swelling, you have a fever, or you find it hard to breathe or swallow, call %s now.', 'cuspwell' ), cuspwell_word( 'emergency' ) );
	return '<div class="arch" data-arch="' . esc_attr( wp_json_encode( array( 'services' => $svc, 'urgent' => $urgent, 'find' => home_url( '/dentists/' ) ) ) ) . '">
		<div class="arch__map"><svg viewBox="0 0 480 640" aria-hidden="true" focusable="false">' . $svg . '</svg>
			<div class="arch__out" aria-live="polite"><p class="arch__hint">' . esc_html__( 'Tap a tooth, or choose below', 'cuspwell' ) . '</p></div></div>
		<div class="arch__ask"><p class="arch__sel"><label for="arch-tooth">' . esc_html__( 'Which tooth?', 'cuspwell' ) . '</label><select id="arch-tooth"><option value="">' . esc_html__( 'Not sure', 'cuspwell' ) . '</option>' . $opts . '</select></p>
			<fieldset><legend>' . esc_html__( 'What is going on?', 'cuspwell' ) . '</legend><div class="arch__chips">' . $chips . '</div></fieldset></div></div>';
}

function cuspwell_card() {
	$steps = array( __( 'You send a request', 'cuspwell' ), __( 'The clinic confirms your time', 'cuspwell' ), __( 'You get a reminder', 'cuspwell' ), __( 'You take a seat', 'cuspwell' ) );
	$li    = '';
	foreach ( $steps as $s ) {
		$li .= '<li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.500 4.500 4.500L19 7.500"/></svg>' . esc_html( $s ) . '</li>';
	}
	return '<div class="acard" data-acard><div class="acard__paper"><p class="acard__title">' . esc_html__( 'Appointment', 'cuspwell' ) . '</p><ol>' . $li . '</ol>
		<div class="acard__share"><label class="acard__switch"><input type="checkbox" role="switch"><span></span>' . esc_html__( 'Share health details', 'cuspwell' ) . '</label>
		<div class="acard__note" aria-live="polite"><p data-off>' . esc_html__( 'The clinic sees your name, contact details and time. Nothing else.', 'cuspwell' ) . '</p><p data-on hidden>' . esc_html__( 'The clinic also sees: “Penicillin allergy. Nervous about needles.”', 'cuspwell' ) . '</p></div></div></div></div>';
}
