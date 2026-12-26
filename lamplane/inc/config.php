<?php
/**
 * What makes this theme Lamplane: words, colours, photos, menus and artwork.
 *
 * @package Lamplane
 */

defined( 'ABSPATH' ) || exit;

/** Theme settings. */
function cbt_config() {
	$verify = '<!-- wp:heading --><h2 class="wp-block-heading">' . __( 'What we check', 'lamplane' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . __( 'Every therapist gives us the name of the body they are registered with and their number. We look that number up on the public register ourselves. The name, the status and the date all have to match before a tick appears.', 'lamplane' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">' . __( 'Why there is a date', 'lamplane' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . __( 'A registration can lapse. The tick shows the day we looked, and it disappears by itself after a year unless we check again. If a therapist changes their number, the tick goes until we have checked the new one.', 'lamplane' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">' . __( 'What a tick does not tell you', 'lamplane' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . __( 'It does not mean we recommend someone, or that they are right for you. Read their page, look at the room, and trust how the first session feels. You can always choose someone else.', 'lamplane' ) . '</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">' . __( 'Check it yourself', 'lamplane' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . __( 'Each profile shows the register and the number, so you can look them up too.', 'lamplane' ) . '</p><!-- /wp:paragraph -->';
	return array(
		'name'            => 'Lamplane',
		'tagline'         => __( 'Verified therapists, and the rooms they work in', 'lamplane' ),
		'seo_title'       => __( 'Find a verified therapist near you or online, and book a first session', 'lamplane' ),
		'seo_description' => __( 'A therapist directory with registration checks you can see. Choose by what you want help with, look at the room, compare fees and ask for a session.', 'lamplane' ),
		'schema'          => 'ProfessionalService',
		'preload'         => array( 'literata.woff2', 'nunito-sans.woff2' ),
		'slugs'           => array( 'listing' => 'therapists', 'topic' => 'help-with', 'place' => 'area' ),
		'names'           => array( __( 'Therapist', 'lamplane' ), __( 'Therapists', 'lamplane' ) ),
		'topics'          => array( __( 'Help with', 'lamplane' ), __( 'Help with', 'lamplane' ) ),
		'modes'           => array( 'person' => __( 'In person', 'lamplane' ), 'video' => __( 'Online', 'lamplane' ), 'phone' => __( 'Phone', 'lamplane' ) ),
		'words'           => array( 'provider' => __( 'therapist', 'lamplane' ), 'providers' => __( 'therapists', 'lamplane' ), 'visit' => __( 'session', 'lamplane' ), 'visits' => __( 'sessions', 'lamplane' ) ),
		'swap'            => array( 'provider' => 'therapist', 'providers' => 'therapists', 'visit' => 'session', 'visits' => 'sessions' ),
		'dashboard_label' => __( 'My sessions', 'lamplane' ),
		'archive_title'   => __( 'Find a therapist', 'lamplane' ),
		'archive_intro'   => __( 'Every photo is the room you would sit in, not a stock picture of a smile.', 'lamplane' ),
		'pages'           => array(
			'dashboard' => array( __( 'My sessions', 'lamplane' ), '[crb_dashboard]', 'my-sessions' ),
			'book'      => array( __( 'Ask for a session', 'lamplane' ), '[crb_book]', 'ask-for-a-session' ),
			'intake'    => array( __( 'Before your first session', 'lamplane' ), '[crb_intake]', 'before-your-session' ),
			'verify'    => array( __( 'What verified means here', 'lamplane' ), $verify, 'what-verified-means', __( 'A tick on Lamplane is a date, a number and a register you can check.', 'lamplane' ) ),
			'pricing'   => array( __( 'Session fees', 'lamplane' ), '[crb_pricing]', 'fees', __( 'What each therapist charges, including shorter first calls.', 'lamplane' ) ),
			'compare'   => array( __( 'Compare therapists', 'lamplane' ), '[crb_compare]', 'compare', __( 'Up to three people, side by side.', 'lamplane' ) ),
			'reviews'   => array( __( 'Reviews', 'lamplane' ), '[crb_reviews]', 'reviews', __( 'From people who finished a session. Names are never shown.', 'lamplane' ) ),
			'resources' => array( __( 'Help right now', 'lamplane' ), '[crb_resources]', 'help-right-now', __( 'If waiting for a session is not safe, start here.', 'lamplane' ) ),
			'apply'     => array( __( 'Join as a therapist', 'lamplane' ), '[crb_apply]', 'join-as-a-therapist', __( 'Tell us your register and number. We check it before your lamp goes on.', 'lamplane' ) ),
		),
		'menu_primary'    => array( 'catalogue' => __( 'Therapists', 'lamplane' ), 'verify' => __( 'What verified means', 'lamplane' ), 'pricing' => __( 'Fees', 'lamplane' ), 'resources' => __( 'Help right now', 'lamplane' ) ),
		'menu_footer'     => array( 'catalogue' => __( 'Therapists', 'lamplane' ), 'verify' => __( 'What verified means', 'lamplane' ), 'compare' => __( 'Compare', 'lamplane' ), 'pricing' => __( 'Fees', 'lamplane' ), 'reviews' => __( 'Reviews', 'lamplane' ), 'resources' => __( 'Help right now', 'lamplane' ), 'apply' => __( 'Join as a therapist', 'lamplane' ), 'blog' => __( 'Articles', 'lamplane' ) ),
		'colours'         => array(
			'accent' => array( __( 'Buttons and links', 'lamplane' ), '#4a4fa3' ),
			'lamp'   => array( __( 'Lamplight', 'lamplane' ), '#ffcf70' ),
			'dusk'   => array( __( 'Evening sky', 'lamplane' ), '#2b2f55' ),
		),
		'photos'          => array(
			'tea'     => array( 'tea', __( 'A steaming cup of tea beside a pale rose', 'lamplane' ) ),
			'peonies' => array( 'peonies', __( 'Pink peonies in a white vase', 'lamplane' ) ),
			'house'   => array( 'house', __( 'A small white house behind a picket fence in autumn', 'lamplane' ) ),
			'lamp'    => array( 'book-lamp', __( 'A bare bulb hanging below a stack of books', 'lamplane' ) ),
		),
		'text'            => array(
			'hero_title'   => array( __( 'Headline', 'lamplane' ), __( 'Someone on this street can help', 'lamplane' ) ),
			'hero_text'    => array( __( 'Introduction', 'lamplane' ), __( 'Choose what is on your mind. The lamps that stay lit are therapists who work with it, and each window is their real room.', 'lamplane' ), true ),
			'verify_title' => array( __( 'Verification heading', 'lamplane' ), __( 'A tick you can check yourself', 'lamplane' ) ),
			'verify_text'  => array( __( 'Verification text', 'lamplane' ), __( 'We look up every registration number on the public register, write down the date, and look again a year later. If nobody has looked, there is no tick.', 'lamplane' ), true ),
			'first_title'  => array( __( 'First session heading', 'lamplane' ), __( 'What a first session is like', 'lamplane' ) ),
			'faq'          => array(
				__( 'Questions, one per line as: Question | Answer', 'lamplane' ),
				__( "Do I have to know what is wrong? | No. \"I am not sure, but something is off\" is a fine place to begin.\nWho can read what I write? | Only you, until you choose to share it with your therapist. You can stop sharing or delete it whenever you like.\nWhat if we do not get on? | Say so, or simply book someone else. Good therapists expect it and will help you find a better fit.\nWill anyone else find out? | Reminder emails never name your therapist. Your therapist will explain, in your first session, the few situations where they may have to tell someone.\nHow do I pay? | You pay your therapist directly. Nothing is charged here.", 'lamplane' ),
				true,
			),
		),
	);
}

/** Logo: a lit window with a lamp shade. */
function cbt_mark() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="var(--mark,#2b2f55)" d="M6 46V22a18 18 0 0 1 36 0v24z"/><path fill="var(--lamp)" d="M11 41V22a13 13 0 0 1 26 0v19z"/><path fill="var(--mark,#2b2f55)" d="M23 9h2v8h5l5 11H13l5-11h5zM22.500 31h3v10h-3z"/></svg>';
}

/** Cover for a listing without a photo: a lit window. */
function cbt_cover( $seed ) {
	$walls = array( '#8a4b3c', '#2b2f55', '#5d6378', '#6d5a4e' );
	return '<svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="320" height="180" fill="' . $walls[ $seed % 4 ] . '"/><path fill="#ffcf70" d="M100 180V80a60 60 0 0 1 120 0v100z"/><path stroke="#1b1e3b" stroke-width="6" d="M160 20v160M100 100h120"/><path fill="#1b1e3b" opacity=".25" d="M' . ( 112 + $seed % 40 ) . ' 180v-36l10-20h24l10 20v36z"/></svg>';
}

/** What a therapist offers, as short keys the street can filter by. */
function cbt_lamp_keys( $id ) {
	$keys = wp_get_object_terms( $id, 'crb_topic', array( 'fields' => 'slugs' ) );
	$keys = is_wp_error( $keys ) ? array() : $keys;
	if ( in_array( 'video', (array) crb_meta( $id, 'modes', array() ), true ) ) {
		$keys[] = 'is-online';
	}
	foreach ( (array) crb_meta( $id, 'hours', array() ) as $day ) {
		foreach ( crb_parse_hours( $day ) as $range ) {
			if ( $range[1] > 18 * 60 ) {
				$keys[] = 'is-evening';
				break 2;
			}
		}
	}
	return $keys;
}
