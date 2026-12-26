<?php
/**
 * Kinporch's own blocks: logo, text size, porch, kinds of care and cost estimator.
 *
 * @package kinporch
 */

defined( 'ABSPATH' ) || exit;

function kinporch_blocks() {
	return array(
		'brand'    => array( __( 'Logo', 'kinporch' ), 'kinporch_brand' ),
		'textsize' => array( __( 'Text size', 'kinporch' ), 'kinporch_textsize' ),
		'porch'    => array( __( 'Porch', 'kinporch' ), 'kinporch_porch' ),
		'kinds'    => array( __( 'Kinds of care', 'kinporch' ), 'kinporch_kinds' ),
		'cost'     => array( __( 'Cost estimator', 'kinporch' ), 'kinporch_cost' ),
	);
}

function kinporch_textsize() {
	$o = '';
	foreach ( array( '100' => __( 'Normal text', 'kinporch' ), '115' => __( 'Large text', 'kinporch' ), '132' => __( 'Largest text', 'kinporch' ) ) as $k => $l ) {
		$o .= '<button type="button" data-size="' . $k . '" aria-pressed="' . ( '100' === $k ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $l ) . '">A</button>';
	}
	return '<div class="tsize" role="group" aria-label="' . esc_attr__( 'Text size', 'kinporch' ) . '">' . $o . '</div>';
}

function kinporch_porch() {
	$need = array( 'home-help' => __( 'help at home', 'kinporch' ), 'nursing-at-home' => __( 'a nurse who visits', 'kinporch' ), 'day-centre' => __( 'company in the daytime', 'kinporch' ), 'respite' => __( 'a short break for me', 'kinporch' ), 'assisted-living' => __( 'a place to live with support', 'kinporch' ), 'memory-care' => __( 'dementia care', 'kinporch' ), 'care-planning' => __( 'advice, because I am lost', 'kinporch' ) );
	$who  = array( __( 'my mother', 'kinporch' ), __( 'my father', 'kinporch' ), __( 'both my parents', 'kinporch' ), __( 'my partner', 'kinporch' ), __( 'a neighbour', 'kinporch' ), __( 'myself', 'kinporch' ) );
	$n = '';
	foreach ( $need as $slug => $l ) {
		if ( ! taxonomy_exists( 'fdc_service' ) || term_exists( $slug, 'fdc_service' ) ) {
			$n .= '<option value="' . esc_attr( $slug ) . '">' . esc_html( $l ) . '</option>';
		}
	}
	$w = '';
	foreach ( $who as $l ) {
		$w .= '<option>' . esc_html( $l ) . '</option>';
	}
	$c    = '<option value="">' . esc_html__( 'any city', 'kinporch' ) . '</option>';
	$list = array();
	if ( post_type_exists( 'fdc_provider' ) ) {
		foreach ( get_terms( array( 'taxonomy' => 'fdc_city', 'hide_empty' => true ) ) as $t ) {
			$c .= '<option value="' . esc_attr( $t->slug ) . '">' . esc_html( $t->name ) . '</option>';
		}
		foreach ( get_posts( array( 'post_type' => 'fdc_provider', 'numberposts' => 300 ) ) as $p ) {
			$s      = get_the_terms( $p->ID, 'fdc_service' );
			$t      = get_the_terms( $p->ID, 'fdc_city' );
			$list[] = array( $s ? wp_list_pluck( $s, 'slug' ) : array(), $t ? $t[0]->slug : '' );
		}
	}
	$boards = '';
	for ( $i = 0; $i <= 24; $i++ ) {
		$x       = $i * 60;
		$boards .= '<path d="M' . round( 720 + ( $x - 720 ) * .52 ) . ' 0 ' . $x . ' 96"/>';
	}
	return '<div class="porch" data-porch="' . esc_attr( wp_json_encode( $list ) ) . '">
	<svg class="porch__ceiling" viewBox="0 0 1440 96" preserveAspectRatio="none" aria-hidden="true" focusable="false">' . $boards . '</svg>
	<div class="porch__in"><form class="porch__form" action="' . esc_url( home_url( '/care/' ) ) . '"><h1 class="screen-reader-text">' . esc_html__( 'Find care for an older relative', 'kinporch' ) . '</h1>
		<p class="porch__say">' . esc_html__( 'I’m looking for', 'kinporch' ) . ' <span class="pick"><select name="service" aria-label="' . esc_attr__( 'Type of help', 'kinporch' ) . '">' . $n . '</select></span> ' . esc_html__( 'for', 'kinporch' ) . ' <span class="pick"><select data-who aria-label="' . esc_attr__( 'Who it is for', 'kinporch' ) . '">' . $w . '</select></span> ' . esc_html__( 'in', 'kinporch' ) . ' <span class="pick"><select name="city" aria-label="' . esc_attr__( 'City', 'kinporch' ) . '">' . $c . '</select></span></p>
		<p class="porch__go"><button class="kbtn">' . esc_html__( 'Show who can help', 'kinporch' ) . '</button><span class="porch__count" aria-live="polite"></span></p>
		<p class="porch__note">' . esc_html__( 'Free for families. You can look around without giving your name.', 'kinporch' ) . '</p></form>
	<svg class="porch__house" viewBox="0 0 460 560" aria-hidden="true" focusable="false">
		<rect class="wall" x="0" y="0" width="460" height="500"/><g class="clap">' . implode( '', array_map( function ( $y ) { return '<path d="M0 ' . $y . 'H460"/>'; }, range( 28, 476, 28 ) ) ) . '</g>
		<g class="window"><rect x="28" y="130" width="116" height="170"/><path d="M86 130v170M28 215h116"/></g>
		<g class="doorway"><rect class="inside" x="186" y="96" width="150" height="404"/><g class="door"><rect x="186" y="96" width="150" height="404"/><rect class="pane" x="206" y="118" width="110" height="120" rx="55"/><rect class="panel" x="206" y="270" width="110" height="90"/><rect class="panel" x="206" y="380" width="110" height="96"/><circle cx="320" cy="312" r="7"/></g><path class="frame" d="M178 500V88h166v412"/></g>
		<g class="lantern"><circle class="halo" cx="396" cy="172" r="118"/><path class="hook" d="M396 92v26M372 118h48l-8 14h-32Z"/><path class="glass" d="M378 132h36l8 62h-52Z"/><circle class="flame" cx="396" cy="166" r="10"/><path class="hook" d="M368 194h56v9h-56Z"/></g>
		<g class="chair"><path d="M44 340h12l10 104h64v12H56Z"/><path d="M52 392h78v10H54Z"/><path class="rock" d="M30 486q56 24 120 0"/><path class="rock" d="M66 452l-10 38M124 452l10 38"/></g>
		<g class="pot"><path d="M366 446h60l-8 54h-44Z"/><path class="leaf" d="M396 446c-6-40-34-46-44-44 6 26 24 40 44 44Zm0 0c4-50 30-62 46-60-4 34-22 54-46 60Zm0 0c-10-44 0-72 6-84 14 26 8 60-6 84Z"/></g>
		<path class="floor" d="M-20 500H480v60H-20z"/><path class="mat" d="M196 512h130l12 26H184Z"/>
	</svg></div></div>';
}

function kinporch_kinds() {
	$when = array(
		'home-help'       => __( 'Daily tasks are getting harder, but home still works.', 'kinporch' ),
		'nursing-at-home' => __( 'There is something medical to do, such as after a hospital stay.', 'kinporch' ),
		'day-centre'      => __( 'They are alone too much, or you need the daytime for work.', 'kinporch' ),
		'respite'         => __( 'You are the carer and you need to stop for a while.', 'kinporch' ),
		'assisted-living' => __( 'Help is needed most days, and evenings are lonely.', 'kinporch' ),
		'memory-care'     => __( 'Dementia makes home unsafe, even with help.', 'kinporch' ),
		'care-planning'   => __( 'You do not know where to start, or the family disagrees.', 'kinporch' ),
	);
	$o = '';
	foreach ( $when as $slug => $w ) {
		$t = taxonomy_exists( 'fdc_service' ) ? get_term_by( 'slug', $slug, 'fdc_service' ) : null;
		if ( $t ) {
			$o .= '<li><a href="' . esc_url( get_term_link( $t ) ) . '"><h3>' . esc_html( $t->name ) . '</h3><p>' . esc_html( $t->description ) . '</p><p class="kinds__when"><b>' . esc_html__( 'Often right when', 'kinporch' ) . '</b> ' . esc_html( $w ) . '</p><p class="kinds__price">' . esc_html( fdc_range( $t->term_id ) ) . '</p></a></li>';
		}
	}
	return $o ? '<ul class="kinds__list">' . $o . '</ul>' : '';
}

function kinporch_cost() {
	$get  = function ( $slug, $k, $d ) {
		$t = taxonomy_exists( 'fdc_service' ) ? get_term_by( 'slug', $slug, 'fdc_service' ) : null;
		$v = $t ? (float) get_term_meta( $t->term_id, 'fdc_' . $k, true ) : 0;
		return $v ? $v : $d;
	};
	$lo   = $get( 'home-help', 'low', 28 );
	$hi   = $get( 'home-help', 'high', 42 );
	$rate = round( ( $lo + $hi ) / 2 );
	$cfg  = array( 'cur' => function_exists( 'fdc_setting' ) ? fdc_setting( 'currency' ) : '$', 'low' => $get( 'assisted-living', 'low', 3500 ), 'high' => $get( 'assisted-living', 'high', 7500 ) );
	$row  = function ( $id, $label, $min, $max, $v, $step = 1 ) {
		return '<p><label for="c-' . $id . '">' . esc_html( $label ) . '</label><output for="c-' . $id . '"></output><input id="c-' . $id . '" type="range" min="' . $min . '" max="' . $max . '" step="' . $step . '" value="' . $v . '"></p>';
	};
	return '<div class="cost" data-cost="' . esc_attr( wp_json_encode( $cfg ) ) . '"><form onsubmit="return false">' . $row( 'h', __( 'Hours a day', 'kinporch' ), 1, 24, 4 ) . $row( 'd', __( 'Days a week', 'kinporch' ), 1, 7, 5 ) . $row( 'r', __( 'Price an hour', 'kinporch' ), max( 1, floor( $lo * .6 ) ), ceil( $hi * 1.7 ), $rate ) . '</form>
		<div class="cost__bars"><div class="cost__row"><b>' . esc_html__( 'Help at home', 'kinporch' ) . '</b><span data-home aria-live="polite"></span><i class="cost__bar"><u data-bar></u></i></div><div class="cost__row"><b>' . esc_html__( 'Assisted living', 'kinporch' ) . '</b><span data-al></span><i class="cost__bar cost__bar--al"><u data-albar></u></i></div></div><p class="cost__say" data-say></p><p class="cost__fine">' . esc_html__( 'An estimate for a month, using usual prices. Ask each service for its own.', 'kinporch' ) . '</p></div>';
}
