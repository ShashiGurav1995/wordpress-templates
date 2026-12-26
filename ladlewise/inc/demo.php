<?php
/**
 * Sample content for the Ladlewise demo. Every profile is invented.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;

$cbt_note = __( 'This is a sample profile. Replace it with a real coach before you open.', 'ladlewise' );
$cbt_c    = function ( $name, $headline, $text, $about, $topics, $place, $photo, $alt, $fee, $days, $hours, $languages, $n ) use ( $cbt_note ) {
	$week = array_fill( 0, 7, '' );
	foreach ( $days as $day ) {
		$week[ $day ] = $hours;
	}
	return array(
		'title'   => $name,
		'excerpt' => $text,
		'about'   => array( $cbt_note, $about ),
		'topics'  => $topics,
		'place'   => $place,
		'photo'   => array( $photo, $alt ),
		'meta'    => array( 'headline' => $headline, 'services' => array( __( 'First chat', 'ladlewise' ) . ' | 20 | 0', __( 'Coaching session', 'ladlewise' ) . ' | 45 | ' . $fee, __( 'Quick check-in', 'ladlewise' ) . ' | 15 | ' . round( $fee / 3 ) ), 'hours' => $week, 'notice' => 12, 'modes' => 1 === $n % 2 ? array( 'video', 'phone' ) : array( 'video', 'person' ), 'languages' => $languages, 'form' => 1, 'reg_body' => __( 'Sample Register of Nutritionists', 'ladlewise' ), 'reg_number' => 'SAMPLE-' . ( 300 + $n ), 'verified' => wp_date( 'Y-m-d', time() - ( 15 + $n * 20 ) * DAY_IN_SECONDS ), 'included' => array( __( 'A habit list you both agree on', 'ladlewise' ), __( 'Private messages between sessions', 'ladlewise' ), __( 'A reminder before each session, if you want one', 'ladlewise' ) ) ),
	);
};
$cbt_h = array( __( 'Family meals', 'ladlewise' ), __( 'Busy weeks', 'ladlewise' ), __( 'Plant-based eating', 'ladlewise' ), __( 'Cooking from scratch', 'ladlewise' ), __( 'Shift work', 'ladlewise' ), __( 'Eating on a budget', 'ladlewise' ) );

return array(
	'settings' => array( 'currency' => 'USD' ),
	'forms'    => array(
		array( 'title' => __( 'Before we meet', 'ladlewise' ), 'fields' => array(
			__( 'What does an ordinary weekday look like for you?', 'ladlewise' ) . ' | long | |',
			__( 'What would you love to change first?', 'ladlewise' ) . ' | text | | required',
			__( 'Any allergies or foods you avoid?', 'ladlewise' ) . ' | text | | required',
			__( 'Who do you usually eat with?', 'ladlewise' ) . ' | choice | ' . __( 'On my own; With a partner; With children; It changes', 'ladlewise' ) . ' |',
			__( 'Has a doctor given you advice about food?', 'ladlewise' ) . ' | long | |',
		) ),
	),
	'listings' => array(
		$cbt_c( __( 'Meera Joshi', 'ladlewise' ), __( 'Big-flavour cooking on small evenings', 'ladlewise' ), __( 'For people who get home at seven and still want dinner.', 'ladlewise' ), __( 'We start with what is already in your cupboard. Lentils usually help.', 'ladlewise' ), array( $cbt_h[1], $cbt_h[3] ), __( 'Pune', 'ladlewise' ), 'curry', __( 'Chickpea curry and rice on a dark plate', 'ladlewise' ), 48, array( 1, 2, 4 ), '17:00-21:00', __( 'English, Hindi, Marathi', 'ladlewise' ), 1 ),
		$cbt_c( __( 'Theo Brandt', 'ladlewise' ), __( 'Breakfast, and why yours keeps vanishing', 'ladlewise' ), __( 'Gentle routines for mornings that get away from you.', 'ladlewise' ), __( 'One plate, one chair, ten minutes. We work outwards from there.', 'ladlewise' ), array( $cbt_h[1], $cbt_h[4] ), __( 'Berlin', 'ladlewise' ), 'toast', __( 'Toast with eggs and leaves on a wooden table', 'ladlewise' ), 55, array( 1, 3, 5 ), '07:00-12:00', __( 'English, German', 'ladlewise' ), 2 ),
		$cbt_c( __( 'Rosa Lindqvist', 'ladlewise' ), __( 'One pan, whole family', 'ladlewise' ), __( 'Meals children will sit down for, without a second dinner.', 'ladlewise' ), __( 'Nobody has to clear their plate. We make the table calmer first and the food follows.', 'ladlewise' ), array( $cbt_h[0], $cbt_h[5] ), __( 'Malmö', 'ladlewise' ), 'skillet', __( 'Fish and greens in a black skillet', 'ladlewise' ), 52, array( 2, 4, 6 ), '09:00-14:00', __( 'English, Swedish', 'ladlewise' ), 3 ),
		$cbt_c( __( 'Amara Diallo', 'ladlewise' ), __( 'More plants, no lectures', 'ladlewise' ), __( 'Add things before you take anything away.', 'ladlewise' ), __( 'You do not have to be vegan, or anything else. You just have to like dinner.', 'ladlewise' ), array( $cbt_h[2], $cbt_h[3] ), __( 'Lyon', 'ladlewise' ), 'bowl', __( 'Bowl of chickpeas, pomegranate and coconut', 'ladlewise' ), 50, array( 1, 2, 3 ), '10:00-13:00, 15:00-18:00', __( 'English, French', 'ladlewise' ), 4 ),
		$cbt_c( __( 'Ben Okoro', 'ladlewise' ), __( 'Eating well on nights and split shifts', 'ladlewise' ), __( 'For nurses, drivers, bakers and anyone whose lunch is at 3 am.', 'ladlewise' ), __( 'I worked nights for eight years. We plan around your rota, not against it.', 'ladlewise' ), array( $cbt_h[4], $cbt_h[5] ), __( 'Leeds', 'ladlewise' ), 'crate', __( 'Leeks, beets and greens in market crates', 'ladlewise' ), 45, array( 3, 4, 5, 0 ), '14:00-20:00', __( 'English', 'ladlewise' ), 5 ),
		$cbt_c( __( 'Lucía Ferrer', 'ladlewise' ), __( 'Eating with friends again', 'ladlewise' ), __( 'Shared tables, restaurants and other people\'s cooking.', 'ladlewise' ), __( 'Food is company. We bring that part back.', 'ladlewise' ), array( $cbt_h[0], $cbt_h[3] ), __( 'Valencia', 'ladlewise' ), 'board', __( 'Crackers, leaves and dips on a marble table', 'ladlewise' ), 50, array( 2, 3, 5 ), '11:00-14:00, 17:00-20:00', __( 'English, Spanish', 'ladlewise' ), 6 ),
	),
);
