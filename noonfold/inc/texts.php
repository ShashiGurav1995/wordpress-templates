<?php
/**
 * Home page texts and photos, editable in Appearance > Customize > Home page.
 *
 * @package Noonfold
 */

defined( 'ABSPATH' ) || exit;

return array(
	'hero'    => array(
		'title'  => __( 'Opening', 'noonfold' ),
		'fields' => array(
			'hero_title' => array( 'Heading', 'Wellness that folds into the working day' ),
			'hero_text'  => array( 'Text', 'Noonfold is a corporate wellness program portal. People book a stretch break, a counsellor or a physiotherapist between meetings. HR sees totals, never names.', 'textarea' ),
			'hero_cta'   => array( 'Button', 'See programmes' ),
			'hero_cta2'  => array( 'Second link', 'Plan one for your company' ),
			'day_hint'   => array( 'Hint under the day', 'Drag the sun to see what fits at each hour.' ),
		),
	),
	'goals'   => array(
		'title'  => __( 'Programmes', 'noonfold' ),
		'fields' => array(
			'goals_title' => array( 'Heading', 'Sessions people can fit in' ),
			'goals_text'  => array( 'Text', 'Every programme shows how many minutes it takes and when it usually starts.', 'textarea' ),
		),
	),
	'privacy' => array(
		'title'  => __( 'What HR sees', 'noonfold' ),
		'fields' => array(
			'seen_title'  => array( 'Heading', 'What your employer sees, and what stays folded away' ),
			'seen_text'   => array( 'Text', 'People use a programme when they trust it. The line is fixed in the software, not in a policy document.', 'textarea' ),
			'seen_open'   => array( 'HR sees (one per line)', "Sessions offered and places filled\nAttendance totals for groups of ten or more\nWhich hours fill up first\nWhat the programme costs", 'textarea' ),
			'seen_closed' => array( 'HR never sees (one per line)', "Who booked\nWhy they booked\nIntake answers\nMessages with a provider", 'textarea' ),
		),
	),
	'cost'    => array(
		'title'  => __( 'Cost estimate', 'noonfold' ),
		'fields' => array(
			'cost_title'  => array( 'Heading', 'What would it cost for your team?' ),
			'cost_text'   => array( 'Text', 'Move the slider to your headcount. Employees never pay.', 'textarea' ),
			'plan1_name'  => array( 'Plan 1 name', 'Starter' ),
			'plan1_price' => array( 'Plan 1 price per person', '99' ),
			'plan1_text'  => array( 'Plan 1 includes', '2 group sessions a week, 2 private sessions per person' ),
			'plan2_name'  => array( 'Plan 2 name', 'Working week' ),
			'plan2_price' => array( 'Plan 2 price per person', '179' ),
			'plan2_text'  => array( 'Plan 2 includes', '5 group sessions a week, 6 private sessions per person' ),
			'plan3_name'  => array( 'Plan 3 name', 'Every shift' ),
			'plan3_price' => array( 'Plan 3 price per person', '249' ),
			'plan3_text'  => array( 'Plan 3 includes', '10 group sessions a week, nights and weekends' ),
		),
	),
	'end'     => array(
		'title'  => __( 'Providers, closing and footer', 'noonfold' ),
		'fields' => array(
			'people_title' => array( 'Providers heading', 'People who come to your office, or your screen' ),
			'end_title'    => array( 'Closing heading', 'Start with one gap in the calendar' ),
			'end_text'     => array( 'Closing text', 'Send your headcount and shifts. A coordinator drafts the first quarter with you.', 'textarea' ),
			'end_photo'    => array( 'Closing photo', '', 'image' ),
			'foot_note'    => array( 'Footer text', 'A corporate wellness program portal for employees, providers, clinics and the coordinators who connect them.', 'textarea' ),
			'foot_care'    => array( 'Footer safety note', 'Not an emergency service. In danger, call 112 in India or your local number.' ),
		),
	),
);
