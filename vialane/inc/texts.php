<?php
/**
 * Home page texts and photos, editable in Appearance > Customize > Home page.
 *
 * @package Vialane
 */

defined( 'ABSPATH' ) || exit;

return array(
	'hero'   => array(
		'title'  => __( 'Opening', 'vialane' ),
		'fields' => array(
			'hero_title' => array( 'Heading', 'Blood tests, priced lane by lane' ),
			'hero_text'  => array( 'Text', 'Vialane is a local diagnostic lab discovery portal. Compare prices, fasting rules and report times, then book a visit or home collection.', 'textarea' ),
			'hero_find'  => array( 'Search label', 'Which test do you need?' ),
			'hero_photo' => array( 'Photo', '', 'image' ),
		),
	),
	'rack'   => array(
		'title'  => __( 'Tube rack', 'vialane' ),
		'fields' => array(
			'rack_title' => array( 'Heading', 'Lift a tube' ),
			'rack_text'  => array( 'Text', 'The cap colour tells the lab what the tube is for. It can tell you which tests share one sample.', 'textarea' ),
		),
	),
	'basket' => array(
		'title'  => __( 'Price comparison', 'vialane' ),
		'fields' => array(
			'basket_title' => array( 'Heading', 'Add up the whole prescription' ),
			'basket_text'  => array( 'Text', 'The cheapest lab for one test is often not the cheapest for four. Tick your tests and the labs re-order by total.', 'textarea' ),
		),
	),
	'map'    => array(
		'title'  => __( 'Map', 'vialane' ),
		'fields' => array(
			'map_title' => array( 'Heading', 'Around your lanes' ),
			'map_note'  => array( 'Note', 'A sketch to show which side of town a lab is on. It is not to scale.' ),
		),
	),
	'fast'   => array(
		'title'  => __( 'Fasting planner', 'vialane' ),
		'fields' => array(
			'fast_title' => array( 'Heading', 'When should I stop eating?' ),
			'fast_text'  => array( 'Text', 'Choose your slot and how long the lab wants you to fast. Water is fine. Ask your doctor first if you take insulin or diabetes tablets.', 'textarea' ),
		),
	),
	'end'    => array(
		'title'  => __( 'Labs, closing and footer', 'vialane' ),
		'fields' => array(
			'labs_title' => array( 'Labs heading', 'Labs with open slots' ),
			'end_title'  => array( 'Closing heading', 'Run a lab? Fill the quiet hours.' ),
			'end_text'   => array( 'Closing text', 'Show your prices once and stop answering the same call. A flat monthly fee, no commission on tests.', 'textarea' ),
			'end_photo'  => array( 'Closing photo', '', 'image' ),
			'foot_note'  => array( 'Footer text', 'A local diagnostic lab discovery portal for patients, labs, clinics and care coordinators.', 'textarea' ),
			'foot_care'  => array( 'Footer note', 'We do not interpret reports. Ask the doctor who requested the test.' ),
		),
	),
);
