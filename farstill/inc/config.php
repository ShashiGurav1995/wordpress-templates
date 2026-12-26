<?php
/**
 * What makes this theme Farstill: words, colours, photos, menus and artwork.
 *
 * @package Farstill
 */

defined( 'ABSPATH' ) || exit;

/** Theme settings. */
function cbt_config() {
	return array(
		'name'            => 'Farstill',
		'tagline'         => __( 'Retreats, sorted by how quiet they are', 'farstill' ),
		'seo_title'       => __( 'Find a wellness retreat by how quiet it is, with real dates and prices', 'farstill' ),
		'seo_description' => __( 'A wellness retreat directory you can sort by phone signal, activity, month and price. See places left, compare retreats and send a booking request.', 'farstill' ),
		'schema'          => 'LodgingBusiness',
		'preload'         => array( 'jost.woff2' ),
		'slugs'           => array( 'listing' => 'retreats', 'topic' => 'come-for', 'place' => 'where' ),
		'names'           => array( __( 'Retreat', 'farstill' ), __( 'Retreats', 'farstill' ) ),
		'topics'          => array( __( 'Come for', 'farstill' ), __( 'Come for', 'farstill' ) ),
		'modes'           => array(),
		'levels'          => array( 'full' => __( 'Full signal', 'farstill' ), 'patchy' => __( 'Patchy signal', 'farstill' ), 'none' => __( 'No signal', 'farstill' ) ),
		'level_label'     => __( 'Phone signal', 'farstill' ),
		'words'           => array( 'provider' => __( 'retreat', 'farstill' ), 'providers' => __( 'retreats', 'farstill' ), 'client' => __( 'guest', 'farstill' ), 'clients' => __( 'guests', 'farstill' ), 'visit' => __( 'stay', 'farstill' ), 'visits' => __( 'stays', 'farstill' ) ),
		'swap'            => array( 'provider' => 'host', 'providers' => 'hosts', 'visit' => 'stay', 'visits' => 'stays', 'Next free' => 'Next dates', 'Registration' => 'Licence', 'registration' => 'licence', 'Registered with' => 'Licensed by', 'practice' => 'retreat' ),
		'dashboard_label' => __( 'My stays', 'farstill' ),
		'archive_title'   => __( 'All retreats', 'farstill' ),
		'archive_intro'   => __( 'Sort by soonest date, or start with how reachable you want to be.', 'farstill' ),
		'pages'           => array(
			'dashboard' => array( __( 'My stays', 'farstill' ), '[crb_dashboard]', 'my-stays' ),
			'desk'      => array( __( 'Host desk', 'farstill' ), '[crb_desk]', 'host-desk' ),
			'book'      => array( __( 'Ask for a place', 'farstill' ), '[crb_book]', 'ask-for-a-place' ),
			'intake'    => array( __( 'Before you travel', 'farstill' ), '[crb_intake]', 'before-you-travel' ),
			'pricing'   => array( __( 'Dates and prices', 'farstill' ), '[crb_pricing]', 'dates-and-prices', __( 'Every date on the site, with the price for one person.', 'farstill' ) ),
			'compare'   => array( __( 'Compare retreats', 'farstill' ), '[crb_compare]', 'compare', __( 'Signal, dates, price and what you come for, side by side.', 'farstill' ) ),
			'reviews'   => array( __( 'Guest reviews', 'farstill' ), '[crb_reviews]', 'reviews', __( 'Written only by people who have been and come back.', 'farstill' ) ),
			'resources' => array( __( 'Before you go', 'farstill' ), '[crb_resources]', 'before-you-go', __( 'Health information worth reading first.', 'farstill' ) ),
			'apply'     => array( __( 'List your retreat', 'farstill' ), '[crb_apply]', 'list-your-retreat', __( 'Tell us where you are and who licenses you.', 'farstill' ) ),
		),
		'menu_primary'    => array( 'catalogue' => __( 'Retreats', 'farstill' ), 'pricing' => __( 'Dates and prices', 'farstill' ), 'compare' => __( 'Compare', 'farstill' ), 'reviews' => __( 'Reviews', 'farstill' ) ),
		'menu_footer'     => array( 'catalogue' => __( 'Retreats', 'farstill' ), 'pricing' => __( 'Dates and prices', 'farstill' ), 'compare' => __( 'Compare', 'farstill' ), 'reviews' => __( 'Reviews', 'farstill' ), 'resources' => __( 'Before you go', 'farstill' ), 'apply' => __( 'List your retreat', 'farstill' ), 'blog' => __( 'Articles', 'farstill' ) ),
		'colours'         => array(
			'accent' => array( __( 'Buttons and links', 'farstill' ), '#0d5a68' ),
			'rose'   => array( __( 'Evening light', 'farstill' ), '#d98c7a' ),
			'deep'   => array( __( 'Deep water', 'farstill' ), '#0d3b44' ),
		),
		'photos'          => array(
			'full'     => array( 'palms', __( 'Hotel pool with palm trees and lit windows at dusk', 'farstill' ) ),
			'patchy'   => array( 'dusk-pool', __( 'Thatched pavilions beside a pool over the sea at dusk', 'farstill' ) ),
			'none'     => array( 'sea', __( 'Wide green sea seen from a wooded hill', 'farstill' ) ),
			'mushroom' => array( 'mushroom', __( 'One red mushroom in deep moss', 'farstill' ) ),
			'friends'  => array( 'friends', __( 'Four friends arm in arm, facing a low sun', 'farstill' ) ),
			'h1'       => array( 'cliff', __( 'Cliffs dropping into a blue sea', 'farstill' ) ),
			'h2'       => array( 'edge', __( 'Someone resting at the edge of a pool above the sea', 'farstill' ) ),
			'h3'       => array( 'farm', __( 'Fields and a tractor under an evening sky', 'farstill' ) ),
			'h4'       => array( 'dunes-coast', __( 'Long curved beach below grassy dunes', 'farstill' ) ),
		),
		'text'            => array(
			'hero_title'    => array( __( 'Headline', 'farstill' ), __( 'How quiet do you need it?', 'farstill' ) ),
			'hero_text'     => array( __( 'Introduction', 'farstill' ), __( 'Move the slider. Every retreat here tells you honestly whether your phone will work.', 'farstill' ) ),
			'horizon_title' => array( __( 'Horizon heading', 'farstill' ), __( 'Look at the far line', 'farstill' ) ),
			'dates_title'   => array( __( 'Dates heading', 'farstill' ), __( 'When could you go?', 'farstill' ) ),
			'care_title'    => array( __( 'Health questions heading', 'farstill' ), __( 'Hosts ask before you travel, not when you arrive', 'farstill' ) ),
			'care_text'     => array( __( 'Health questions text', 'farstill' ), __( 'Injuries, allergies, pregnancy, medicines: write it once, at home. Your answers are encrypted, and the host reads them only if you say so. Take them back at any time.', 'farstill' ), true ),
			'faq'           => array(
				__( 'Questions, one per line as: Question | Answer', 'farstill' ),
				__( "What if there is an emergency at home? | Ask the host for a number your family can call, and how often it is checked. Do this before you book somewhere with no signal.\nIs a retreat a treatment? | No. Rest can help, but a retreat does not replace medical or mental health care. If you are unwell, speak to your doctor before you book.\nWhen do I pay? | You ask for a place first. The host replies and tells you how to pay them. Nothing is charged here.\nCan I come alone? | Yes. Most listings suit people travelling alone, and you can ask in your request.\nCan I cancel? | You can cancel a request from My stays. After you have paid, the host's own terms apply, so read them first.", 'farstill' ),
				true,
			),
		),
	);
}

/** Logo: a low sun over one still line. */
function cbt_mark() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="var(--mark-sun,var(--rose))" d="M11 27a13 13 0 0 1 26 0z"/><path fill="var(--mark,var(--deep))" d="M2 30h44v3H2zM13 38h22v2.500H13z"/></svg>';
}

/** Cover for a listing without a photo: sea, sky, one line. */
function cbt_cover( $seed ) {
	$sky = array( '#e7eceb', '#f0d2c9', '#a9c8cb', '#d98c7a' );
	return '<svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="320" height="180" fill="' . $sky[ $seed % 4 ] . '"/><circle cx="' . ( 80 + $seed % 160 ) . '" cy="96" r="34" fill="#fafcfb"/><path fill="#0d3b44" d="M0 96h320v84H0z"/></svg>';
}

add_filter(
	'crb_compare_rows',
	function ( $rows ) {
		return array( __( 'Phone signal', 'farstill' ) => 'cbt_signal_html' ) + $rows;
	}
);
add_filter(
	'crb_listing_facts',
	function ( $facts, $id ) {
		$levels = cbt_get( 'levels' );
		$level  = crb_meta( $id, 'level' );
		return isset( $levels[ $level ] ) ? array( __( 'Phone signal', 'farstill' ) => $levels[ $level ] ) + $facts : $facts;
	},
	10,
	2
);

/** Signal bars with words. */
function cbt_signal_html( $id ) {
	$levels = cbt_get( 'levels' );
	$level  = crb_meta( $id, 'level' );
	return isset( $levels[ $level ] ) ? '<span class="fs-signal is-' . esc_attr( $level ) . '"><i aria-hidden="true"><b></b><b></b><b></b><b></b></i>' . esc_html( $levels[ $level ] ) . '</span>' : '';
}

/** Every date still open, soonest first. */
function cbt_all_dates( $listings ) {
	$out = array();
	foreach ( $listings as $post ) {
		foreach ( crb_dates( $post->ID ) as $date ) {
			if ( $date['taken'] < $date['places'] ) {
				$out[] = $date + array( 'post' => $post );
			}
		}
	}
	usort( $out, function ( $a, $b ) { return strcmp( $a['from'], $b['from'] ); } );
	return $out;
}
