<?php
/**
 * Home page texts and photos, editable in Appearance > Customize > Home page.
 *
 * @package Limbary
 */

defined( 'ABSPATH' ) || exit;

return array(
	'hero'  => array(
		'title'  => __( 'Opening', 'limbary' ),
		'fields' => array(
			'hero_title' => array( 'Heading', 'See the movement before you try it' ),
			'hero_text'  => array( 'Text', 'Limbary is a rehabilitation exercise content library. Every exercise moves, shows the joint angle and tells you when to stop. Build a plan at home, then have a physiotherapist check it.', 'textarea' ),
			'hero_cta'   => array( 'Button', 'Browse exercises' ),
			'hero_cta2'  => array( 'Second link', 'Book a physiotherapist' ),
		),
	),
	'body'  => array(
		'title'  => __( 'Body map', 'limbary' ),
		'fields' => array(
			'body_title' => array( 'Heading', 'Where does it hurt, or feel weak?' ),
			'body_text'  => array( 'Text', 'Tap a joint to pull its shelf.', 'textarea' ),
		),
	),
	'bands' => array(
		'title'  => __( 'Resistance bands', 'limbary' ),
		'fields' => array(
			'bands_title' => array( 'Heading', 'Pick a band by colour' ),
			'bands_text'  => array( 'Text', 'Many makers use this order, from easy to hard. Move up when you can finish every set with good form, two sessions in a row.', 'textarea' ),
			'bands_photo' => array( 'Photo', '', 'image' ),
		),
	),
	'plan'  => array(
		'title'  => __( 'Plan', 'limbary' ),
		'fields' => array(
			'plan_title' => array( 'Heading', 'Three exercises you will do beat ten you will not' ),
			'plan_text'  => array( 'Text', 'Add exercises to a plan, put them in order and start the timer. Print the plan, share it by link or save it to your account.', 'textarea' ),
		),
	),
	'end'   => array(
		'title'  => __( 'Physiotherapists, clinics and footer', 'limbary' ),
		'fields' => array(
			'people_title' => array( 'Physiotherapists heading', 'Someone to check your form' ),
			'end_title'    => array( 'Clinics heading', 'For clinics tired of photocopies' ),
			'end_text'     => array( 'Clinics text', 'Pick exercises during the visit and send one link. Patients book, message and fill in intake forms in the same place.', 'textarea' ),
			'end_photo'    => array( 'Clinics photo', '', 'image' ),
			'foot_note'    => array( 'Footer text', 'A rehabilitation exercise content library for patients, physiotherapists, clinics and care coordinators.', 'textarea' ),
			'foot_care'    => array( 'Footer safety note', 'General information, not a diagnosis. Stop if you feel sharp pain. In an emergency call 112 in India.' ),
		),
	),
);
