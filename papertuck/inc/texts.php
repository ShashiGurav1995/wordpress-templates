<?php
/**
 * Home page texts and photos, editable in Appearance > Customize > Home page.
 *
 * @package Papertuck
 */

defined( 'ABSPATH' ) || exit;

return array(
	'hero'   => array(
		'title'  => __( 'Opening', 'papertuck' ),
		'fields' => array(
			'hero_title' => array( 'Heading', 'Every paper the claim needs, before they ask' ),
			'hero_text'  => array( 'Text', 'Papertuck is a health insurance document organizer. Pick your situation, tick what you have and see what is missing. Keep the papers in encrypted folders, and ask a claims helper to check them.', 'textarea' ),
			'hero_cta'   => array( 'Button', 'Start a folder' ),
			'hero_cta2'  => array( 'Second link', 'Book a claims helper' ),
		),
	),
	'family' => array(
		'title'  => __( 'Folders', 'papertuck' ),
		'fields' => array(
			'folders_title' => array( 'Heading', 'Six folders hold a family’s paperwork' ),
			'folders_text'  => array( 'Text', 'Take a photo of a paper and choose its folder. If it has an end date, we email you 30 days before.', 'textarea' ),
			'folders_photo' => array( 'Photo', '', 'image' ),
		),
	),
	'clock'  => array(
		'title'  => __( 'Time limits', 'papertuck' ),
		'fields' => array(
			'clock_title' => array( 'Heading', 'At the hospital desk, the insurer is on a clock' ),
			'clock_text'  => array( 'Text', 'Under the 2024 rules from India’s insurance regulator, a cashless request has to be answered fast. Complete papers mean there is no reason to wait.', 'textarea' ),
			'clock_1'     => array( 'First limit', '1 hour' ),
			'clock_1t'    => array( 'First limit text', 'to decide on a cashless request' ),
			'clock_2'     => array( 'Second limit', '3 hours' ),
			'clock_2t'    => array( 'Second limit text', 'for final approval once the hospital asks to discharge you' ),
			'clock_src'   => array( 'Source line', 'Source: IRDAI Master Circular on Health Insurance Business, 29 May 2024' ),
		),
	),
	'share'  => array(
		'title'  => __( 'Sharing', 'papertuck' ),
		'fields' => array(
			'share_title' => array( 'Heading', 'Share one paper, not the drawer' ),
			'share_text'  => array( 'Text', 'Attach a bill to a booking and your helper can open that bill. The rest stays closed. Every time staff open a file, the portal writes it down.', 'textarea' ),
		),
	),
	'end'    => array(
		'title'  => __( 'Helpers, closing and footer', 'papertuck' ),
		'fields' => array(
			'people_title' => array( 'Helpers heading', 'People who read the small print with you' ),
			'end_title'    => array( 'Closing heading', 'Do it once, on a quiet Sunday' ),
			'end_text'     => array( 'Closing text', 'Health cards first, then the latest policy. The rest can wait for next week.', 'textarea' ),
			'end_photo'    => array( 'Closing photo', '', 'image' ),
			'foot_note'    => array( 'Footer text', 'A health insurance document organizer for patients, families, clinics and claims helpers. We do not sell insurance.', 'textarea' ),
			'foot_care'    => array( 'Footer note', 'Checklists are general. Your own policy decides what is covered.' ),
		),
	),
);
