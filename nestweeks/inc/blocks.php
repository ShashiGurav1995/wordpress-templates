<?php
/**
 * Nestweeks' own blocks: logo, forty weeks, class planner and teacher faces.
 *
 * @package nestweeks
 */

defined( 'ABSPATH' ) || exit;

function nestweeks_blocks() {
	return array(
		'brand'   => array( __( 'Logo', 'nestweeks' ), 'nestweeks_brand' ),
		'weeks'   => array( __( 'Forty weeks', 'nestweeks' ), 'nestweeks_weeks' ),
		'planner' => array( __( 'Class planner', 'nestweeks' ), 'nestweeks_planner' ),
		'faces'   => array( __( 'Teacher faces', 'nestweeks' ), 'nestweeks_faces' ),
	);
}

function nestweeks_class_list() {
	$o = array();
	if ( ! post_type_exists( 'fdc_class' ) ) {
		return $o;
	}
	foreach ( get_posts( array( 'post_type' => 'fdc_class', 'numberposts' => 60, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $c ) {
		$d   = fdc_class_dates( $c->ID, 1 );
		$t   = get_the_terms( $c->ID, 'fdc_service' );
		$o[] = array( 'title' => html_entity_decode( $c->post_title, ENT_QUOTES ), 'url' => get_permalink( $c ), 'from' => (int) fdc_meta( $c->ID, 'from', 0 ), 'to' => (int) fdc_meta( $c->ID, 'to', 42 ), 'when' => $d[0]['label'] . ', ' . $d[0]['time'], 'left' => $d[0]['left'], 'price' => fdc_price( fdc_meta( $c->ID, 'price', '' ) ), 'type' => $t && ! is_wp_error( $t ) ? $t[0]->name : '', 'typeUrl' => $t && ! is_wp_error( $t ) ? get_term_link( $t[0] ) : '' );
	}
	return $o;
}

/** Forty circles, each a little bigger than the last, along a winding path. */
function nestweeks_weeks() {
	$svg = '';
	$pos = array();
	for ( $w = 1; $w <= 40; $w++ ) {
		$pos[ $w ] = 6 + 50 * pow( $w / 40, 1.25 );
	}
	// Lay circles out left to right, then right to left, like a path that folds back on itself.
	$rows  = array( array() );
	$y     = 6;
	$width = 620;
	$used  = 0;
	for ( $w = 1; $w <= 40; $w++ ) {
		if ( $used + 2 * $pos[ $w ] > $width ) {
			$rows[] = array();
			$used   = 0;
		}
		$rows[ count( $rows ) - 1 ][] = $w;
		$used += 2 * $pos[ $w ] + 11;
	}
	foreach ( $rows as $ri => $weeks ) {
		$sum = 0;
		foreach ( $weeks as $w ) {
			$sum += 2 * $pos[ $w ];
		}
		$gap = ( $width - $sum ) / max( 1, count( $weeks ) - 1 );
		$gap = min( $gap, 34 );
		$max = $pos[ end( $weeks ) ];
		$cx  = 0;
		$y  += $max;
		foreach ( $weeks as $w ) {
			$cx  += $pos[ $w ];
			$px   = $ri % 2 ? $width - $cx : $cx;
			$cx  += $pos[ $w ] + $gap;
			$tri  = $w < 14 ? 1 : ( $w < 28 ? 2 : 3 );
			$svg .= '<g class="wk t' . $tri . '" data-w="' . $w . '" style="--i:' . $w . '" transform="translate(' . round( $px + 10, 1 ) . ' ' . round( $y, 1 ) . ')"><circle r="' . round( $pos[ $w ], 1 ) . '"/>' . ( $pos[ $w ] > 14 ? '<text dy=".35em">' . $w . '</text>' : '' ) . '</g>';
		}
		$y += $max + 13;
	}
	return '<div class="weeks" data-weeks="' . esc_attr( wp_json_encode( array( 'classes' => nestweeks_class_list(), 'all' => home_url( '/timetable/' ) ) ) ) . '">
		<div class="weeks__copy"><h1>' . esc_html__( 'Classes for the week you are in', 'nestweeks' ) . '</h1><p class="lead">' . esc_html__( 'Enter your due date. We will show you where you are and which classes fit now.', 'nestweeks' ) . '</p>
			<form class="weeks__form"><p><label for="due">' . esc_html__( 'When is your baby due?', 'nestweeks' ) . '</label><input id="due" type="date" required></p><button class="nbtn">' . esc_html__( 'Show my week', 'nestweeks' ) . '</button><p class="weeks__err" role="alert" hidden></p></form>
			<p class="weeks__or">' . esc_html__( 'Not sure yet? Tap any circle. Your date stays on this device.', 'nestweeks' ) . '</p></div>
		<div class="weeks__map"><svg viewBox="0 0 640 ' . round( $y - 8 ) . '" aria-hidden="true" focusable="false">' . $svg . '</svg></div>
		<div class="weeks__out" aria-live="polite" hidden></div></div>';
}

/** One row per class type, with a bar from its earliest to its latest suitable week. */
function nestweeks_planner() {
	$types = array();
	foreach ( nestweeks_class_list() as $c ) {
		if ( ! $c['type'] || ! $c['from'] ) {
			continue;
		}
		$k = $c['type'];
		if ( ! isset( $types[ $k ] ) ) {
			$types[ $k ] = array( 'from' => $c['from'], 'to' => $c['to'], 'url' => $c['typeUrl'], 'n' => 0 );
		}
		$types[ $k ]['from'] = min( $types[ $k ]['from'], $c['from'] );
		$types[ $k ]['to']   = max( $types[ $k ]['to'], $c['to'] );
		++$types[ $k ]['n'];
	}
	uasort( $types, function ( $a, $b ) { return $a['from'] - $b['from']; } );
	$rows = '';
	$i    = 0;
	foreach ( $types as $name => $t ) {
		/* translators: 1: week 2: week */
		$weeks = sprintf( __( 'Weeks %1$d to %2$d', 'nestweeks' ), $t['from'], $t['to'] );
		$rows .= '<li style="--a:' . (int) $t['from'] . ';--b:' . (int) $t['to'] . ';--i:' . $i++ . '"><a href="' . esc_url( $t['url'] ) . '"><b>' . esc_html( $name ) . '</b><span>' . esc_html( $weeks ) . '</span></a></li>';
	}
	return $rows ? '<div class="planner" data-planner><div class="planner__scale" aria-hidden="true"><span style="--w:1">1</span><span style="--w:10">10</span><span style="--w:20">20</span><span style="--w:30">30</span><span style="--w:40">40</span></div><ol>' . $rows . '</ol><p class="planner__you" hidden><span></span></p></div>' : '';
}

function nestweeks_faces() {
	if ( ! post_type_exists( 'fdc_provider' ) ) {
		return '';
	}
	$o = '';
	foreach ( get_posts( array( 'post_type' => 'fdc_provider', 'numberposts' => 6, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $p ) {
		$o .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '" style="--tone:' . esc_attr( fdc_meta( $p->ID, 'colour', '#FFDF85' ) ) . '"><span class="face">' . fdc_photo( $p->ID, 'fdc-portrait', array( 'alt' => '' ) ) . '</span><b>' . esc_html( $p->post_title ) . '</b> ' . fdc_sample_tag( $p->ID ) . '<small>' . esc_html( fdc_meta( $p->ID, 'credential' ) ) . '</small></a></li>';
	}
	return $o ? '<ul class="faces">' . $o . '</ul>' : '';
}
