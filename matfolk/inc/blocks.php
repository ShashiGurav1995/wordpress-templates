<?php
/**
 * Matfolk's own blocks: logo, studio floor and pace slider.
 *
 * @package matfolk
 */

defined( 'ABSPATH' ) || exit;

function matfolk_blocks() {
	return array(
		'brand' => array( __( 'Logo', 'matfolk' ), 'matfolk_brand' ),
		'floor' => array( __( 'Studio floor', 'matfolk' ), 'matfolk_floor' ),
		'pace'  => array( __( 'Pace slider', 'matfolk' ), 'matfolk_pace' ),
	);
}

/** Each mat is a real listing. Focus or hover widens it. */
function matfolk_floor() {
	if ( ! post_type_exists( 'fdc_provider' ) ) {
		return '';
	}
	$o = '';
	foreach ( get_posts( array( 'post_type' => 'fdc_provider', 'numberposts' => 7, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $i => $p ) {
		$t    = get_the_terms( $p->ID, 'fdc_service' );
		$slot = fdc_next_slots( $p->ID, 1 );
		$o   .= '<li class="mat" style="--mat:' . esc_attr( fdc_meta( $p->ID, 'colour', '#9CCFE2' ) ) . ';--i:' . (int) $i . '"><a href="' . esc_url( get_permalink( $p ) ) . '">
			<span class="mat__photo">' . fdc_photo( $p->ID, 'fdc-portrait', array( 'alt' => '', 'loading' => 'eager' ) ) . '</span>
			<span class="mat__text"><b>' . esc_html( $p->post_title ) . '</b>' . fdc_sample_tag( $p->ID ) . '<span>' . esc_html( $t && ! is_wp_error( $t ) ? implode( ', ', wp_list_pluck( $t, 'name' ) ) : '' ) . '</span><span class="mat__more">' . esc_html( fdc_place( $p->ID ) ) . ( $slot ? '<br>' . esc_html( sprintf( /* translators: %s: day and time */ __( 'Next free: %s', 'matfolk' ), $slot[0]['day'] . ', ' . $slot[0]['label'] ) ) : '' ) . '</span></span>
			<i class="mat__roll" aria-hidden="true"></i></a></li>';
	}
	return $o ? '<div class="floor bleed"><ul class="floor__mats">' . $o . '</ul></div>' : '';
}

function matfolk_pace() {
	$order = array( 'restorative', 'yin', 'hatha', 'iyengar', 'vinyasa', 'ashtanga' );
	$feel  = array(
		__( 'Lie down. Someone will bring you a blanket.', 'matfolk' ),
		__( 'Stay still for longer than you think you can.', 'matfolk' ),
		__( 'One pose at a time, with room to breathe.', 'matfolk' ),
		__( 'Slow, exact and harder than it looks.', 'matfolk' ),
		__( 'Keep moving. You will need a towel.', 'matfolk' ),
		__( 'The same strong sequence, every time.', 'matfolk' ),
	);
	$list = array();
	foreach ( $order as $i => $slug ) {
		$t = taxonomy_exists( 'fdc_service' ) ? get_term_by( 'slug', $slug, 'fdc_service' ) : null;
		if ( $t ) {
			$list[] = array( 'name' => preg_replace( '/ yoga$/i', '', $t->name ), 'feel' => $feel[ $i ], 'text' => $t->description, 'url' => get_term_link( $t ), 'n' => (int) $t->count );
		}
	}
	if ( ! $list ) {
		return '';
	}
	$mid = $list[ (int) floor( count( $list ) / 2 ) - 1 ];
	return '<div class="paceit" data-pace="' . esc_attr( wp_json_encode( $list ) ) . '"><h2><label for="pace">' . esc_html__( 'How much do you want to move today?', 'matfolk' ) . '</label></h2>
		<div class="paceit__bar"><span>' . esc_html__( 'Barely', 'matfolk' ) . '</span><input id="pace" type="range" min="0" max="' . ( count( $list ) - 1 ) . '" value="2" step="1"><span>' . esc_html__( 'A lot', 'matfolk' ) . '</span></div>
		<div class="paceit__out" aria-live="polite"><p class="paceit__name">' . esc_html( $mid['name'] ) . '</p><div><p class="paceit__feel">' . esc_html( $mid['feel'] ) . '</p><p class="paceit__text">' . esc_html( $mid['text'] ) . '</p><p><a class="paceit__go" href="' . esc_url( $mid['url'] ) . '">' . esc_html__( 'See teachers and prices', 'matfolk' ) . '</a></p></div></div></div>';
}
