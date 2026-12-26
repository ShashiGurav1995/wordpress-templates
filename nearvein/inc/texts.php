<?php
/**
 * Home page texts and photos, editable in Appearance > Customize > Home page.
 *
 * @package Nearvein
 */

defined( 'ABSPATH' ) || exit;

return array(
	'hero'  => array(
		'title'  => __( 'Opening', 'nearvein' ),
		'fields' => array(
			'hero_title' => array( 'Heading', 'Someone near you needs your blood group' ),
			'hero_text'  => array( 'Text', 'Nearvein coordinates blood donation between donors, blood centres and drives nearby. Book a slot, answer the screening questions in private and get a reminder when you can give again.', 'textarea' ),
			'hero_cta'   => array( 'Button', 'Book a donation slot' ),
			'hero_cta2'  => array( 'Second link', 'Check if I can donate' ),
			'hero_photo' => array( 'Photo', '', 'image' ),
		),
	),
	'match' => array(
		'title'  => __( 'Group finder', 'nearvein' ),
		'fields' => array(
			'match_title' => array( 'Heading', 'Tap your group. Watch where it can go.' ),
			'match_note'  => array( 'Note', 'Red cells, ABO and Rh D groups only. The lab cross-matches every unit before a transfusion.', 'textarea' ),
		),
	),
	'needs' => array(
		'title'  => __( 'Needs and drives', 'nearvein' ),
		'fields' => array(
			'needs_title'  => array( 'Needs heading', 'Needed this week' ),
			'needs_text'   => array( 'Needs text', 'Only blood centres can post here. A need leaves the board when its date passes.', 'textarea' ),
			'drives_title' => array( 'Drives heading', 'Drives coming up' ),
		),
	),
	'date'  => array(
		'title'  => __( 'Date check', 'nearvein' ),
		'fields' => array(
			'date_title' => array( 'Heading', 'When can I give again?' ),
			'date_text'  => array( 'Text', 'Enter your last whole blood donation. The gap in India is 90 days for men and 120 days for women.', 'textarea' ),
			'gap_m'      => array( 'Gap for men, in days', '90' ),
			'gap_f'      => array( 'Gap for women, in days', '120' ),
			'date_photo' => array( 'Photo', '', 'image' ),
		),
	),
	'end'   => array(
		'title'  => __( 'Visit, closing and footer', 'nearvein' ),
		'fields' => array(
			'visit_title' => array( 'Visit heading', 'About an hour, door to door' ),
			'end_title'   => array( 'Closing heading', 'Bring a drive to your building' ),
			'end_text'    => array( 'Closing text', 'A society hall, a college lobby or an office floor will do. We match you with a licensed blood centre.', 'textarea' ),
			'end_photo'   => array( 'Closing photo', '', 'image' ),
			'foot_note'   => array( 'Footer text', 'A blood donation coordination website for donors, blood centres, hospitals and the people who run drives.', 'textarea' ),
			'foot_care'   => array( 'Footer safety note', 'Not an emergency service. For urgent blood, call the hospital blood centre directly.' ),
		),
	),
);
