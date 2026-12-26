<?php
/**
 * Sample content for the Lamplane demo. Every profile is invented.
 *
 * @package Lamplane
 */

defined( 'ABSPATH' ) || exit;

$cbt_note = __( 'This is a sample profile. Replace it with a real therapist before you open.', 'lamplane' );
$cbt_t    = function ( $name, $headline, $text, $about, $topics, $place, $photo, $alt, $services, $days, $hours, $modes, $languages, $n ) use ( $cbt_note ) {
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
		'meta'    => array( 'headline' => $headline, 'services' => $services, 'hours' => $week, 'gap' => 10, 'notice' => 24, 'modes' => $modes, 'languages' => $languages, 'form' => 1, 'reg_body' => __( 'Sample Register of Therapists', 'lamplane' ), 'reg_number' => 'SAMPLE-' . $n, 'verified' => wp_date( 'Y-m-d', time() - ( 20 + $n * 13 % 200 ) * DAY_IN_SECONDS ) ),
	);
};
$cbt_a = array( 'anxiety' => __( 'Anxiety', 'lamplane' ), 'couples' => __( 'Couples', 'lamplane' ), 'grief' => __( 'Grief', 'lamplane' ), 'mood' => __( 'Low mood', 'lamplane' ), 'work' => __( 'Work stress', 'lamplane' ), 'family' => __( 'Family', 'lamplane' ) );
$cbt_s = function ( $fee, $extra = '' ) {
	return array_values( array_filter( array( __( 'First call', 'lamplane' ) . ' | 20 | 0', __( 'Session', 'lamplane' ) . ' | 50 | ' . $fee, $extra ) ) );
};

return array(
	'settings' => array( 'currency' => 'USD' ),
	'forms'    => array(
		array( 'title' => __( 'Before your first session', 'lamplane' ), 'fields' => array(
			__( 'What made you look for help now?', 'lamplane' ) . ' | long | |',
			__( 'What would you like to be different?', 'lamplane' ) . ' | long | |',
			__( 'Have you had therapy before?', 'lamplane' ) . ' | yesno | |',
			__( 'Is there anything your therapist should know to make the room comfortable?', 'lamplane' ) . ' | text | |',
			__( 'What should we call you?', 'lamplane' ) . ' | text | | required',
		) ),
	),
	'listings' => array(
		$cbt_t( __( 'Ines Moreau', 'lamplane' ), __( 'Quiet, steady work with anxiety', 'lamplane' ), __( 'For minds that will not switch off at night.', 'lamplane' ), __( 'We go slowly. You learn a few things to do when worry arrives, and we get curious about what it is trying to protect.', 'lamplane' ), array( $cbt_a['anxiety'], $cbt_a['work'] ), __( 'Old Town', 'lamplane' ), 'lamp-sofa', __( 'Wood-panelled room with a brass lamp and a dark sofa', 'lamplane' ), $cbt_s( 90 ), array( 1, 2, 4 ), '12:00-20:00', array( 'person', 'video' ), __( 'English, French', 'lamplane' ), 1 ),
		$cbt_t( __( 'Daniel Osei', 'lamplane' ), __( 'For couples who keep having the same argument', 'lamplane' ), __( 'Two people, one sofa, and a way to talk again.', 'lamplane' ), __( 'I will not take sides. I will slow the argument down enough for you both to hear it.', 'lamplane' ), array( $cbt_a['couples'], $cbt_a['family'] ), __( 'Harbour', 'lamplane' ), 'red-room', __( 'Red-brick room with hanging lamps, a white sofa and patterned rugs', 'lamplane' ), $cbt_s( 120, __( 'Longer couples session', 'lamplane' ) . ' | 80 | 170' ), array( 2, 3, 5 ), '10:00-14:00, 16:00-20:00', array( 'person' ), __( 'English, Twi', 'lamplane' ), 2 ),
		$cbt_t( __( 'Ruth Adler', 'lamplane' ), __( 'Company for the long middle of grief', 'lamplane' ), __( 'After the casseroles stop coming and everyone else has moved on.', 'lamplane' ), __( 'There is no schedule for this. Some weeks we talk about them. Some weeks we talk about the boiler.', 'lamplane' ), array( $cbt_a['grief'], $cbt_a['mood'] ), __( 'Old Town', 'lamplane' ), 'panelled', __( 'Dark panelled room with a low table and a linen cushion', 'lamplane' ), $cbt_s( 85 ), array( 1, 3, 4 ), '09:30-15:30', array( 'person', 'phone' ), __( 'English, German', 'lamplane' ), 3 ),
		$cbt_t( __( 'Kavita Rao', 'lamplane' ), __( 'When work has followed you home', 'lamplane' ), __( 'Burnout, difficult managers, and what comes after a job ends.', 'lamplane' ), __( 'Practical and warm. We look at what is yours to change and what is not.', 'lamplane' ), array( $cbt_a['work'], $cbt_a['anxiety'] ), __( 'Online', 'lamplane' ), 'green-lamp', __( 'Deep green corner with a yellow reading lamp and an orange cushion', 'lamplane' ), $cbt_s( 95 ), array( 1, 2, 3, 4, 5 ), '17:00-21:00', array( 'video' ), __( 'English, Hindi, Kannada', 'lamplane' ), 4 ),
		$cbt_t( __( 'Tom Whelan', 'lamplane' ), __( 'Families, step-families and teenagers', 'lamplane' ), __( 'For the household where nobody finishes a sentence.', 'lamplane' ), __( 'Bring whoever will come. We can start with one of you.', 'lamplane' ), array( $cbt_a['family'], $cbt_a['couples'] ), __( 'Mill Lane', 'lamplane' ), 'window-seat', __( 'Brick room with green window frames, candles and a clock', 'lamplane' ), $cbt_s( 100 ), array( 2, 4, 6 ), '10:00-16:00', array( 'person' ), __( 'English', 'lamplane' ), 5 ),
		$cbt_t( __( 'Miriam Farah', 'lamplane' ), __( 'Low mood, and mornings that feel heavy', 'lamplane' ), __( 'You do not need a reason to feel like this to deserve help with it.', 'lamplane' ), __( 'We start with the smallest thing that is still possible, and build from there.', 'lamplane' ), array( $cbt_a['mood'], $cbt_a['grief'], $cbt_a['anxiety'] ), __( 'Harbour', 'lamplane' ), 'leather-chair', __( 'Light room with a leather chair, a piano and tall plants', 'lamplane' ), $cbt_s( 80 ), array( 1, 3, 5 ), '09:00-13:00, 14:00-17:00', array( 'person', 'video' ), __( 'English, Arabic', 'lamplane' ), 6 ),
		$cbt_t( __( 'Jonas Lind', 'lamplane' ), __( 'Therapy for people who dislike talking', 'lamplane' ), __( 'Silence is allowed here. So is walking about.', 'lamplane' ), __( 'If sitting face to face feels like too much, we can draw, write, or look out of the window first.', 'lamplane' ), array( $cbt_a['anxiety'], $cbt_a['mood'] ), __( 'Mill Lane', 'lamplane' ), 'bright-room', __( 'White room with a grey sofa and a round wooden table', 'lamplane' ), $cbt_s( 90 ), array( 3, 4, 5 ), '11:00-19:00', array( 'person', 'video' ), __( 'English, Swedish', 'lamplane' ), 7 ),
	),
);
