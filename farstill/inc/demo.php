<?php
/**
 * Sample content for the Farstill demo. Every place is invented.
 *
 * @package Farstill
 */

defined( 'ABSPATH' ) || exit;

$cbt_note = __( 'This is a sample retreat. Replace it with a real one before you open.', 'farstill' );
$cbt_r    = function ( $name, $headline, $text, $about, $level, $topics, $place, $photo, $alt, $price, $nights, $weeks, $places, $included, $n ) use ( $cbt_note ) {
	$dates = array();
	foreach ( $weeks as $week ) {
		$from    = strtotime( 'next friday', time() + $week * WEEK_IN_SECONDS );
		$dates[] = gmdate( 'Y-m-d', $from ) . ' | ' . gmdate( 'Y-m-d', $from + $nights * DAY_IN_SECONDS ) . ' | ' . $price . ' | ' . $places;
	}
	return array(
		'title'   => $name,
		'excerpt' => $text,
		'about'   => array( $cbt_note, $about ),
		'topics'  => $topics,
		'place'   => $place,
		'photo'   => array( $photo, $alt ),
		'meta'    => array( 'headline' => $headline, 'level' => $level, 'booking' => 'dates', 'dates' => $dates, 'included' => $included, 'form' => 1, 'languages' => __( 'English', 'farstill' ), 'reg_body' => __( 'Sample Tourism Board', 'farstill' ), 'reg_number' => 'SAMPLE-' . ( 700 + $n ), 'verified' => wp_date( 'Y-m-d', time() - ( 10 + $n * 17 ) * DAY_IN_SECONDS ) ),
	);
};
$cbt_x = array( __( 'Silence', 'farstill' ), __( 'Yoga', 'farstill' ), __( 'Walking', 'farstill' ), __( 'Swimming', 'farstill' ), __( 'Cooking together', 'farstill' ), __( 'Doing nothing', 'farstill' ) );
$cbt_w = array( __( 'North coast', 'farstill' ), __( 'The islands', 'farstill' ), __( 'Inland forest', 'farstill' ), __( 'Farm country', 'farstill' ) );

return array(
	'settings' => array( 'currency' => 'USD' ),
	'forms'    => array(
		array( 'title' => __( 'Before you travel', 'farstill' ), 'fields' => array(
			__( 'Any injuries or conditions the host should plan around?', 'farstill' ) . ' | long | |',
			__( 'Allergies, or foods you do not eat', 'farstill' ) . ' | text | | required',
			__( 'Would any of these help?', 'farstill' ) . ' | multi | ' . __( 'Ground-floor room; Quiet table; Gentler classes; A lift from the station', 'farstill' ) . ' |',
			__( 'Someone we can call in an emergency (name and number)', 'farstill' ) . ' | text | | required',
		) ),
	),
	'listings' => array(
		$cbt_r( __( 'Saltline', 'farstill' ), __( 'Four cliff-top rooms and no reception', 'farstill' ), __( 'Four rooms on a cliff. The nearest phone mast is behind a mountain.', 'farstill' ), __( 'Mornings are silent until ten. After that you may talk, though most people have stopped wanting to.', 'farstill' ), 'none', array( $cbt_x[0], $cbt_x[2] ), $cbt_w[0], 'cliff', __( 'Cliffs dropping into a blue sea', 'farstill' ), 640, 4, array( 5, 9, 14, 22 ), 6, array( __( 'Room with a sea view', 'farstill' ), __( 'All meals', 'farstill' ), __( 'A guided cliff walk each day', 'farstill' ) ), 1 ),
		$cbt_r( __( 'The Long Jetty', 'farstill' ), __( 'Wooden pavilions over warm water', 'farstill' ), __( 'Pavilions at the end of a jetty, with signal if you stand on the third plank.', 'farstill' ), __( 'Slow yoga at sunrise, a swim before lunch, and nothing on the timetable after four.', 'farstill' ), 'patchy', array( $cbt_x[1], $cbt_x[3] ), $cbt_w[1], 'dusk-pool', __( 'Thatched pavilions beside a pool over the sea at dusk', 'farstill' ), 1180, 6, array( 3, 8, 17 ), 12, array( __( 'Pavilion for one or two', 'farstill' ), __( 'Two classes a day', 'farstill' ), __( 'Breakfast and dinner', 'farstill' ) ), 2 ),
		$cbt_r( __( 'Palm Court', 'farstill' ), __( 'A soft landing, close to the airport', 'farstill' ), __( 'For a first retreat, or when you cannot quite switch off yet.', 'farstill' ), __( 'Full signal, a proper desk in every room, and a pool that stays open late. Nobody will ask what you are working on.', 'farstill' ), 'full', array( $cbt_x[3], $cbt_x[5] ), $cbt_w[1], 'palms', __( 'Hotel pool with palm trees and lit windows at dusk', 'farstill' ), 420, 3, array( 2, 4, 7, 10 ), 20, array( __( 'Room with a balcony', 'farstill' ), __( 'Pool and steam room', 'farstill' ), __( 'Breakfast', 'farstill' ) ), 3 ),
		$cbt_r( __( 'Pinebox', 'farstill' ), __( 'One bed, one window, one stove', 'farstill' ), __( 'A single cabin for a single person who has had enough.', 'farstill' ), __( 'Someone leaves food on the step at eight and at six. You will not see them unless you wave.', 'farstill' ), 'none', array( $cbt_x[0], $cbt_x[5] ), $cbt_w[2], 'cabin', __( 'Small wooden cabin room with a patchwork quilt', 'farstill' ), 380, 3, array( 4, 6, 11, 15 ), 1, array( __( 'The whole cabin', 'farstill' ), __( 'Two meals a day, left at the door', 'farstill' ), __( 'Firewood', 'farstill' ) ), 4 ),
		$cbt_r( __( 'Low Field', 'farstill' ), __( 'Work the garden, eat the garden', 'farstill' ), __( 'A working farm where the timetable is set by the vegetables.', 'farstill' ), __( 'Two hours in the field each morning if you want them, then a long lunch made from what you picked.', 'farstill' ), 'patchy', array( $cbt_x[4], $cbt_x[2] ), $cbt_w[3], 'farm', __( 'Fields and a tractor under an evening sky', 'farstill' ), 510, 4, array( 6, 12, 18 ), 10, array( __( 'Room in the farmhouse', 'farstill' ), __( 'All meals', 'farstill' ), __( 'A cooking lesson each evening', 'farstill' ) ), 5 ),
		$cbt_r( __( 'Marram', 'farstill' ), __( 'A long beach and a short timetable', 'farstill' ), __( 'Dune-top yoga, cold swims and hot soup.', 'farstill' ), __( 'Swimming is with a guide and never compulsory. The soup is.', 'farstill' ), 'patchy', array( $cbt_x[1], $cbt_x[3], $cbt_x[2] ), $cbt_w[0], 'dunes-coast', __( 'Long curved beach below grassy dunes', 'farstill' ), 560, 4, array( 7, 13, 20 ), 14, array( __( 'Shared or single room', 'farstill' ), __( 'All meals', 'farstill' ), __( 'Guided swims and wetsuit hire', 'farstill' ) ), 6 ),
		$cbt_r( __( 'Mistwood', 'farstill' ), __( 'Walk slowly, twice a day', 'farstill' ), __( 'Old forest, soft paths, and phones in a drawer by the door.', 'farstill' ), __( 'Signal gives out at the gate. We walk at the pace of the slowest person and stop for mushrooms.', 'farstill' ), 'none', array( $cbt_x[2], $cbt_x[0] ), $cbt_w[2], 'autumn', __( 'A path through misty autumn woods', 'farstill' ), 590, 5, array( 5, 10, 16, 24 ), 8, array( __( 'Single room', 'farstill' ), __( 'All meals', 'farstill' ), __( 'Two guided walks a day', 'farstill' ) ), 7 ),
	),
);
