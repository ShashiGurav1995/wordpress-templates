<?php
/** Houselights: vocabulary, logo, cast and home page text. */
defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/inc/kit.php';
require_once get_template_directory() . '/inc/demo.php';

/** A stage lamp and its pool of light. */
function hsl_logo() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M19 17 5 43h38L29 17Z" fill="#ffedc2"/><path d="M14 4h20l-3 14H17Z" fill="#ff9e8a"/><path d="M24 4V0" stroke="#ff9e8a" stroke-width="4"/><ellipse cx="24" cy="42" rx="19" ry="4.5" fill="#fff"/></svg>';
}

add_filter( 'lce_profile', function () {
	return array(
		'key'             => 'houselights',
		'course'          => array( __( 'Class', 'houselights' ), __( 'Classes', 'houselights' ), 'classes' ),
		'provider'        => array( __( 'Expert', 'houselights' ), __( 'Experts', 'houselights' ), 'experts' ),
		'subject'         => array( __( 'Craft', 'houselights' ), __( 'Crafts', 'houselights' ), 'craft' ),
		'level'           => array( __( 'For', 'houselights' ), __( 'Audiences', 'houselights' ), 'for' ),
		'place'           => array( __( 'Language', 'houselights' ), __( 'Languages', 'houselights' ), 'language' ),
		'lesson'          => array( __( 'Chapter', 'houselights' ), __( 'Chapters', 'houselights' ) ),
		'booking'         => array( __( 'Private session', 'houselights' ), __( 'Private sessions', 'houselights' ) ),
		'book_cta'        => __( 'Book a private session', 'houselights' ),
		'enrol_cta'       => __( 'Take your seat', 'houselights' ),
		'teach_cta'       => __( 'Teach a class', 'houselights' ),
		'studio'          => __( 'Stage door', 'houselights' ),
		'dashboard'       => __( 'My classes', 'houselights' ),
		'modules'         => array( 'live' ),
		'plans'           => "Month | 18 | 30 | Every online class; Live sessions; Questions to the experts\nSeason | 95 | 180 | Every online class for six months; Live sessions; Certificates\nYear | 160 | 365 | Every online class for a year; Live sessions; Certificates",
		'currency'        => 'USD',
		'catalogue_title' => __( 'Masterclasses taught by working experts', 'houselights' ),
		'provider_intro'  => __( 'People who still do the work they teach.', 'houselights' ),
		'intro'           => __( 'Expert-led online masterclasses in cooking, music, photography, writing and speaking. Watch the class, join live sessions and ask the expert yourself.', 'houselights' ),
		'theme_color'     => '#072a32',
	);
} );

function hsl_texts() {
	return array(
		'h1'     => array( __( 'Headline', 'houselights' ), __( 'The lights go down. Someone brilliant starts talking.', 'houselights' ) ),
		'sub'    => array( __( 'Line under the headline', 'houselights' ), __( 'Classes from people who still do the work, with live sessions where you can ask them anything.', 'houselights' ) ),
		'live'   => array( __( 'Live heading', 'houselights' ), __( 'Live this month', 'houselights' ) ),
		'bills'  => array( __( 'Classes heading', 'houselights' ), __( 'Now showing', 'houselights' ) ),
		'acts'   => array( __( 'How it works heading', 'houselights' ), __( 'Every class has three acts', 'houselights' ) ),
		'vs'     => array( __( 'Comparison heading', 'houselights' ), __( 'Masterclass, course or private coach?', 'houselights' ) ),
		'pass'   => array( __( 'Passes heading', 'houselights' ), __( 'Season tickets', 'houselights' ) ),
		'teach'  => array( __( 'Experts heading', 'houselights' ), __( 'You’ve done this for years. Come and show us.', 'houselights' ) ),
		'teach_sub' => array( __( 'Experts text', 'houselights' ), __( 'Add chapters, set your price, schedule live sessions and answer questions from one place.', 'houselights' ) ),
		'faq'    => array( __( 'Questions heading', 'houselights' ), __( 'Before the curtain', 'houselights' ) ),
		'footer' => array( __( 'Footer line', 'houselights' ), __( 'Classes from people who still do the work.', 'houselights' ) ),
	);
}

function hsl_faq() {
	return array(
		array( __( 'What makes an expert-led masterclass different from a course?', 'houselights' ), __( 'A course covers a subject from start to finish. A masterclass shows how one expert works, what they notice and why they choose what they do. You learn judgement as well as steps.', 'houselights' ) ),
		array( __( 'Can I ask the expert questions?', 'houselights' ), __( 'Yes. Every chapter has a place to ask once you’ve joined the class, and many classes have live sessions.', 'houselights' ) ),
		array( __( 'What if I miss a live session?', 'houselights' ), __( 'The chapters are always there. Whether a live session is recorded is up to the expert, and it’s stated on the class page.', 'houselights' ) ),
		array( __( 'Should I buy one class or a pass?', 'houselights' ), __( 'If you want one class, buy it and keep it. If you’re likely to take three or more this season, a pass costs less.', 'houselights' ) ),
	);
}

function hsl_default_menu() {
	return array(
		array( __( 'Classes', 'houselights' ), hsl_archive() ),
		array( __( 'Experts', 'houselights' ), hsl_archive( 'provider' ) ),
		array( __( 'Compare', 'houselights' ), hsl_link( 'compare' ) ),
		array( __( 'Pricing', 'houselights' ), hsl_link( 'pricing' ) ),
		array( __( 'Journal', 'houselights' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ),
	);
}

function hsl_head_cta() {
	echo '<a class="btn" href="' . esc_url( hsl_link( 'pricing' ) ) . '">' . esc_html__( 'Get a pass', 'houselights' ) . '</a>';
}

/** Someone on stage, with the thing they're known for. */
function hsl_figure( $slug ) {
	$prop = apply_filters( 'hsl_props', array(
		'pastry'      => '<path class="p" d="M62 62c-14-2-20-20-8-28 0-14 18-18 26-10 8-8 26-4 26 10 12 8 6 26-8 28v12H62Z"/><path class="q" d="M62 74h36"/>',
		'photography' => '<path class="p" d="M50 176h16l6-10h20l6 10h16v42H50Z"/><circle class="q" cx="82" cy="197" r="13"/>',
		'speaking'    => '<path class="q" d="M122 260V150"/><rect class="p" x="112" y="118" width="20" height="36" rx="10"/><path class="q" d="M102 262h40"/>',
		'violin'      => '<g transform="rotate(38 96 172)"><path class="p" d="M80 172c0-10 6-12 4-20-3-12 26-12 24 0-2 8 4 10 4 20 0 8-6 10-4 20 3 18-28 18-26 0 2-10-2-12-2-20Z"/><path class="q" d="M96 144V96M86 178h20"/></g><path class="q" d="m40 150 104 44"/>',
		'writing'     => '<path class="p" d="M44 188h72l10 44H34Z"/><path class="q" d="M52 200h56M50 210h60M48 220h64M58 188v-26h44v26"/>',
	) );
	return '<svg class="fig" viewBox="0 0 160 270" aria-hidden="true"><path class="b" d="M22 270c-2-66 6-106 40-112h36c34 6 42 46 40 112Z"/><path class="b" d="M66 128h28v36H66Z"/><circle class="h" cx="80" cy="96" r="36"/>' . ( isset( $prop[ $slug ] ) ? $prop[ $slug ] : '' ) . '</svg>';
}
