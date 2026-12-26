<?php
/**
 * Sample content for the Nextward demo. Every profile is invented.
 *
 * @package Nextward
 */

defined( 'ABSPATH' ) || exit;

$cbt_checked = wp_date( 'Y-m-d', time() - 40 * DAY_IN_SECONDS );
$cbt_reg     = function ( $n ) use ( $cbt_checked ) {
	return array( 'reg_body' => __( 'Sample Medical Council', 'nextward' ), 'reg_number' => 'SAMPLE-' . $n, 'verified' => $cbt_checked );
};
$cbt_week    = function ( $days, $hours ) {
	$out = array_fill( 0, 7, '' );
	foreach ( $days as $day ) {
		$out[ $day ] = $hours;
	}
	return $out;
};
$cbt_note = __( 'This is a sample profile. Replace it with a real clinician before you open.', 'nextward' );

return array(
	'settings' => array( 'currency' => 'USD' ),
	'forms'    => array(
		array( 'title' => __( 'Before your visit', 'nextward' ), 'fields' => array(
			__( 'What would you like help with?', 'nextward' ) . ' | long | | required',
			__( 'When did it start?', 'nextward' ) . ' | text | |',
			__( 'Do you take any medicines? List them here.', 'nextward' ) . ' | long | |',
			__( 'Any allergies?', 'nextward' ) . ' | text | | required',
			__( 'Do you need any of these?', 'nextward' ) . ' | multi | ' . __( 'Step-free access; An interpreter; A quiet place to wait; Someone with me', 'nextward' ) . ' |',
		) ),
	),
	'listings' => array(
		array( 'title' => __( 'Riverside Walk-in Clinic', 'nextward' ), 'excerpt' => __( 'Coughs, cuts, rashes and other things that should not wait a week.', 'nextward' ), 'about' => array( $cbt_note, __( 'Take a number from your phone and come in when it is nearly your turn. A nurse sees everyone first and brings in a doctor when needed.', 'nextward' ) ), 'topics' => array( __( 'General health', 'nextward' ) ), 'place' => __( 'Riverside', 'nextward' ), 'photo' => array( 'building', __( 'White clinic building with rows of shuttered windows', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Walk in, or book a same-day time', 'nextward' ), 'confirm' => 'instant', 'services' => array( __( 'Walk-in visit', 'nextward' ) . ' | 15 | 35', __( 'Wound care', 'nextward' ) . ' | 20 | 45' ), 'hours' => $cbt_week( array( 1, 2, 3, 4, 5, 6, 0 ), '08:00-12:00, 13:00-19:00' ), 'notice' => 1, 'modes' => array( 'person' ), 'languages' => __( 'English, Spanish', 'nextward' ), 'form' => 1, 'queue' => 'yes', 'queue_day' => wp_date( 'Y-m-d' ), 'avg' => 9, 'faq' => array( __( 'What can you not treat here? | Chest pain, trouble breathing, heavy bleeding and other emergencies. Call your local emergency number.', 'nextward' ) ) ) + $cbt_reg( '1001' ) ),
		array( 'title' => __( 'Dr Asha Menon', 'nextward' ), 'excerpt' => __( 'A family doctor for the long run, from check-ups to conditions that need a steady hand.', 'nextward' ), 'about' => array( $cbt_note, __( 'Bring your list of questions. Longer visits are there for when there is more than one.', 'nextward' ) ), 'topics' => array( __( 'General health', 'nextward' ), __( 'Long-term conditions', 'nextward' ) ), 'place' => __( 'Riverside', 'nextward' ), 'photo' => array( 'room', __( 'Bright consulting lounge with a grey sofa', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Family doctor', 'nextward' ), 'services' => array( __( 'Standard visit', 'nextward' ) . ' | 20 | 60', __( 'Longer visit', 'nextward' ) . ' | 40 | 105' ), 'hours' => $cbt_week( array( 1, 2, 4, 5 ), '09:00-12:30, 14:00-17:00' ), 'modes' => array( 'person', 'video' ), 'languages' => __( 'English, Malayalam, Hindi', 'nextward' ), 'form' => 1 ) + $cbt_reg( '1002' ) ),
		array( 'title' => __( 'Dr Tomás Rivera', 'nextward' ), 'excerpt' => __( 'Check-ups, vaccines and worried-parent questions, for ages 0 to 16.', 'nextward' ), 'about' => array( $cbt_note, __( 'There is no wrong question. If your child is anxious about the visit, say so in the form and we will take it slowly.', 'nextward' ) ), 'topics' => array( __( 'Children', 'nextward' ), __( 'Vaccines', 'nextward' ) ), 'place' => __( 'Hillside', 'nextward' ), 'photo' => array( 'breakfast', __( 'Croissants and daisies on a white table', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Children\'s doctor', 'nextward' ), 'services' => array( __( 'Child visit', 'nextward' ) . ' | 30 | 70', __( 'Vaccine visit', 'nextward' ) . ' | 15 | 30' ), 'hours' => $cbt_week( array( 1, 3, 5, 6 ), '09:30-13:00, 14:00-16:30' ), 'modes' => array( 'person' ), 'languages' => __( 'English, Spanish', 'nextward' ), 'form' => 1 ) + $cbt_reg( '1003' ) ),
		array( 'title' => __( 'Dr Wei Lin', 'nextward' ), 'excerpt' => __( 'Skin checks, eczema, acne and moles that have changed.', 'nextward' ), 'about' => array( $cbt_note, __( 'Clear photos help for video visits. For a mole check, book in person.', 'nextward' ) ), 'topics' => array( __( 'Skin', 'nextward' ) ), 'place' => __( 'Hillside', 'nextward' ), 'photo' => array( 'light', __( 'Pale room with paper lamps and a wooden shelf', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Skin specialist', 'nextward' ), 'services' => array( __( 'Skin visit', 'nextward' ) . ' | 25 | 95' ), 'hours' => $cbt_week( array( 2, 4 ), '10:00-13:00, 14:00-18:00' ), 'modes' => array( 'person', 'video' ), 'languages' => __( 'English, Mandarin', 'nextward' ), 'form' => 1 ) + $cbt_reg( '1004' ) ),
		array( 'title' => __( 'Dr Samuel Okafor', 'nextward' ), 'excerpt' => __( 'Blood pressure, palpitations and follow-up after hospital.', 'nextward' ), 'about' => array( $cbt_note, __( 'Bring any recent test results. We go through them together, in plain words.', 'nextward' ) ), 'topics' => array( __( 'Heart', 'nextward' ), __( 'Long-term conditions', 'nextward' ) ), 'place' => __( 'Riverside', 'nextward' ), 'photo' => array( 'leaves', __( 'Dark green leaves with raindrops', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Heart specialist', 'nextward' ), 'services' => array( __( 'First visit', 'nextward' ) . ' | 45 | 160', __( 'Follow-up', 'nextward' ) . ' | 20 | 80' ), 'hours' => $cbt_week( array( 3, 5 ), '09:00-13:00' ), 'notice' => 24, 'modes' => array( 'person' ), 'languages' => __( 'English, Igbo', 'nextward' ), 'form' => 1 ) + $cbt_reg( '1005' ) ),
		array( 'title' => __( 'Priya Nair, physiotherapist', 'nextward' ), 'excerpt' => __( 'Backs, knees, shoulders and getting moving again after an injury.', 'nextward' ), 'about' => array( $cbt_note, __( 'Wear something you can move in. You leave with a short plan, not a long lecture.', 'nextward' ) ), 'topics' => array( __( 'Joints and movement', 'nextward' ) ), 'place' => __( 'Station Road', 'nextward' ), 'photo' => array( 'walk', __( 'Woodland path covered in autumn leaves', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Physiotherapist', 'nextward' ), 'services' => array( __( 'First session', 'nextward' ) . ' | 45 | 75', __( 'Next session', 'nextward' ) . ' | 30 | 55' ), 'hours' => $cbt_week( array( 1, 2, 3, 4 ), '11:00-15:00, 16:00-20:00' ), 'modes' => array( 'person', 'video' ), 'languages' => __( 'English, Hindi', 'nextward' ), 'form' => 1 ) + $cbt_reg( '1006' ) ),
		array( 'title' => __( 'Station Road Blood Tests', 'nextward' ), 'excerpt' => __( 'Bring your form, take a number, and be on your way.', 'nextward' ), 'about' => array( $cbt_note, __( 'Some tests need you to fast. Check your form, or ask the person who gave it to you.', 'nextward' ) ), 'topics' => array( __( 'Tests', 'nextward' ), __( 'Vaccines', 'nextward' ) ), 'place' => __( 'Station Road', 'nextward' ), 'photo' => array( 'lab', __( 'Gloved hands filling a glass flask in a laboratory', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'Tests and vaccines', 'nextward' ), 'confirm' => 'instant', 'services' => array( __( 'Blood test', 'nextward' ) . ' | 10 | 25', __( 'Flu vaccine', 'nextward' ) . ' | 10 | 20' ), 'hours' => $cbt_week( array( 1, 2, 3, 4, 5, 6 ), '07:30-12:00' ), 'notice' => 1, 'modes' => array( 'person' ), 'languages' => __( 'English', 'nextward' ), 'queue' => 'yes', 'queue_day' => wp_date( 'Y-m-d' ), 'avg' => 5 ) + $cbt_reg( '1007' ) ),
		array( 'title' => __( 'Nurse phone line', 'nextward' ), 'excerpt' => __( 'Not sure who you need? Start with a ten-minute call.', 'nextward' ), 'about' => array( $cbt_note, __( 'A nurse listens, then tells you what to do next: rest, a visit here, or somewhere else.', 'nextward' ) ), 'topics' => array( __( 'General health', 'nextward' ) ), 'place' => __( 'By phone', 'nextward' ), 'photo' => array( 'phone', __( 'A hand scrolling on a phone', 'nextward' ) ),
			'meta' => array( 'headline' => __( 'A free ten-minute call', 'nextward' ), 'confirm' => 'instant', 'services' => array( __( 'Nurse call', 'nextward' ) . ' | 10 | 0' ), 'hours' => $cbt_week( array( 1, 2, 3, 4, 5, 6, 0 ), '08:00-20:00' ), 'notice' => 1, 'modes' => array( 'phone' ), 'languages' => __( 'English, Hindi, Spanish', 'nextward' ) ) + $cbt_reg( '1008' ) ),
	),
);
