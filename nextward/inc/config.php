<?php
/**
 * What makes this theme Nextward: words, colours, photos, menus and artwork.
 *
 * @package Nextward
 */

defined( 'ABSPATH' ) || exit;

/** Theme settings. */
function cbt_config() {
	return array(
		'name'            => 'Nextward',
		'tagline'         => __( 'Clinic appointments and a queue you can leave the building for', 'nextward' ),
		'seo_title'       => __( 'Clinic appointment booking and live queue: book a time or take a number', 'nextward' ),
		'seo_description' => __( 'Book a clinic appointment online, or join the walk-in queue from home and watch your place move. Answer health questions before you arrive.', 'nextward' ),
		'schema'          => 'MedicalBusiness',
		'preload'         => array( 'barlow-condensed-700.woff2', 'barlow-400.woff2' ),
		'slugs'           => array( 'listing' => 'clinicians', 'topic' => 'care', 'place' => 'clinic' ),
		'names'           => array( __( 'Clinician', 'nextward' ), __( 'Clinicians', 'nextward' ) ),
		'topics'          => array( __( 'Type of care', 'nextward' ), __( 'Types of care', 'nextward' ) ),
		'words'           => array( 'provider' => __( 'clinician', 'nextward' ), 'providers' => __( 'clinicians', 'nextward' ), 'client' => __( 'patient', 'nextward' ), 'clients' => __( 'patients', 'nextward' ) ),
		'swap'            => array( 'provider' => 'clinician', 'providers' => 'clinicians' ),
		'dashboard_label' => __( 'My visits', 'nextward' ),
		'archive_title'   => __( 'Find a clinician', 'nextward' ),
		'archive_intro'   => __( 'Sort by soonest date to see who can help first.', 'nextward' ),
		'pages'           => array(
			'dashboard' => array( __( 'My visits', 'nextward' ), '[crb_dashboard]', 'my-visits' ),
			'queue'     => array( __( 'Walk-in queue', 'nextward' ), '[crb_queue]', 'walk-in-queue', __( 'Take a number from wherever you are. Come in when it is nearly your turn.', 'nextward' ) ),
			'book'      => array( __( 'Book an appointment', 'nextward' ), '[crb_book]', 'book' ),
			'pricing'   => array( __( 'Prices', 'nextward' ), '[crb_pricing]', 'prices', __( 'Every visit and what it costs. You pay at the clinic.', 'nextward' ) ),
			'compare'   => array( __( 'Compare clinicians', 'nextward' ), '[crb_compare]', 'compare', __( 'Soonest time, price, languages and registration, side by side.', 'nextward' ) ),
			'reviews'   => array( __( 'Patient reviews', 'nextward' ), '[crb_reviews]', 'reviews', __( 'Only people who finished a visit can write one, and names are never shown.', 'nextward' ) ),
			'apply'     => array( __( 'List your clinic', 'nextward' ), '[crb_apply]', 'list-your-clinic', __( 'Tell us who you are. We check your registration before you go live.', 'nextward' ) ),
			'resources' => array( __( 'Health information', 'nextward' ), '[crb_resources]', 'health-information', __( 'Trusted places to read more, and where to get help fast.', 'nextward' ) ),
		),
		'menu_primary'    => array( 'queue' => __( 'Walk-in queue', 'nextward' ), 'catalogue' => __( 'Clinicians', 'nextward' ), 'pricing' => __( 'Prices', 'nextward' ), 'resources' => __( 'Health information', 'nextward' ) ),
		'menu_footer'     => array( 'queue' => __( 'Walk-in queue', 'nextward' ), 'catalogue' => __( 'Clinicians', 'nextward' ), 'compare' => __( 'Compare', 'nextward' ), 'pricing' => __( 'Prices', 'nextward' ), 'reviews' => __( 'Reviews', 'nextward' ), 'resources' => __( 'Health information', 'nextward' ), 'apply' => __( 'List your clinic', 'nextward' ), 'blog' => __( 'Articles', 'nextward' ) ),
		'colours'         => array(
			'accent' => array( __( 'Buttons and links', 'nextward' ), '#00756b' ),
			'ticket' => array( __( 'Tickets', 'nextward' ), '#ff7a59' ),
			'board'  => array( __( 'Departure board', 'nextward' ), '#0a2322' ),
		),
		'photos'          => array(
			'home'      => array( 'home', __( 'Someone wrapped in a blanket, holding a mug of coffee at home', 'nextward' ) ),
			'breakfast' => array( 'breakfast', __( 'Croissants, a small coffee and daisies on a table', 'nextward' ) ),
			'walk'      => array( 'walk', __( 'A path through misty autumn woods', 'nextward' ) ),
			'room'      => array( 'room', __( 'A bright waiting room with a grey sofa and a round table', 'nextward' ) ),
			'phone'     => array( 'phone', __( 'A hand scrolling on a phone', 'nextward' ) ),
			'smile'     => array( 'smile', __( 'A woman in a blue shirt laughing in a sunny office', 'nextward' ) ),
		),
		'text'            => array(
			'hero_title'  => array( __( 'Headline', 'nextward' ), __( 'Wait somewhere nicer', 'nextward' ) ),
			'hero_text'   => array( __( 'Introduction', 'nextward' ), __( 'Take a number from home and watch the queue move. Your ticket counts down, so you know when to set off. Or book a time and skip the queue.', 'nextward' ), true ),
			'board_title' => array( __( 'Board heading', 'nextward' ), __( 'Next free times', 'nextward' ) ),
			'steps_title' => array( __( 'Visit heading', 'nextward' ), __( 'One visit, start to finish', 'nextward' ) ),
			'share_title' => array( __( 'Privacy heading', 'nextward' ), __( 'You decide what they see', 'nextward' ) ),
			'share_text'  => array( __( 'Privacy text', 'nextward' ), __( 'Your answers are encrypted when you save them. Nobody at the clinic can open them until you share, and you can stop sharing whenever you like. Every time someone looks, it is written down where you can read it.', 'nextward' ), true ),
			'faq'         => array(
				__( 'Questions, one per line as: Question | Answer', 'nextward' ),
				__( "Can I join the queue without an account? | Yes. Give a name to call and you get a ticket page straight away. Save its address if you close it.\nHow good is the waiting time? | It is an estimate, worked out from how long today's visits have really taken. Come back a little early.\nWhat if I miss my number? | Speak to the desk. They can add you again.\nDo I pay online? | No. Prices are listed here and you pay at the clinic.\nCan I cancel? | Yes, from My visits, up to the time you arrive. It frees the time for someone else.", 'nextward' ),
				true,
			),
		),
	);
}

/** Logo: a ticket with an arrow notch, pointing to what's next. */
function cbt_mark() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="var(--ticket)" d="M4 9h26l14 15-14 15H4v-9a6 6 0 0 0 0-12z"/><path fill="var(--mark,#10302e)" d="M15 32V16h4.500l6 9.300V16H30v16h-4.300l-6.200-9.600V32z"/></svg>';
}

/** Cover for a listing without a photo: a ticket stub. */
function cbt_cover( $seed ) {
	$tones = array( '#00756b', '#ff7a59', '#0f4f4a', '#7cc4b8' );
	return '<svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="320" height="180" fill="' . $tones[ $seed % 4 ] . '"/><g transform="rotate(' . ( $seed % 9 - 4 ) . ' 160 90)"><path fill="#fff" d="M50 40h220v36a14 14 0 0 0 0 28v36H50v-36a14 14 0 0 0 0-28z"/><path stroke="#10302e" stroke-width="3" stroke-dasharray="7 7" d="M206 48v84"/><path fill="#10302e" d="M76 66h100v9H76zM76 86h74v9H76zM76 106h88v9H76z"/></g></svg>';
}
