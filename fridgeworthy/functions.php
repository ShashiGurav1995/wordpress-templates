<?php
/** Fridgeworthy: vocabulary, logo, sample artwork and home page text. */
defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/inc/kit.php';
require_once get_template_directory() . '/inc/art.php';
require_once get_template_directory() . '/inc/demo.php';

/** The highest honour. */
function frw_logo() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="3" width="32" height="42" rx="7" fill="#a5dccf" stroke="#1d2b3a" stroke-width="3.5"/><path d="M8 17h32" stroke="#1d2b3a" stroke-width="3.5"/><path d="M15 8v5M15 22v8" stroke="#1d2b3a" stroke-width="4" stroke-linecap="round"/><path d="M22 22h13v16H22Z" fill="#fff" stroke="#1d2b3a" stroke-width="2.5" transform="rotate(6 28 30)"/><circle cx="29" cy="23" r="4" fill="#ff5a4c" stroke="#1d2b3a" stroke-width="2.5"/></svg>';
}

add_filter( 'lce_profile', function () {
	return array(
		'key'             => 'fridgeworthy',
		'course'          => array( __( 'Brief', 'fridgeworthy' ), __( 'Briefs', 'fridgeworthy' ), 'briefs' ),
		'provider'        => array( __( 'Mentor', 'fridgeworthy' ), __( 'Mentors', 'fridgeworthy' ), 'mentors' ),
		'subject'         => array( __( 'Kind', 'fridgeworthy' ), __( 'Kinds', 'fridgeworthy' ), 'kind' ),
		'level'           => array( __( 'Difficulty', 'fridgeworthy' ), __( 'Difficulties', 'fridgeworthy' ), 'difficulty' ),
		'place'           => array( __( 'Time needed', 'fridgeworthy' ), __( 'Times needed', 'fridgeworthy' ), 'time' ),
		'lesson'          => array( __( 'Step', 'fridgeworthy' ), __( 'Steps', 'fridgeworthy' ) ),
		'booking'         => array( __( 'Mentor chat', 'fridgeworthy' ), __( 'Mentor chats', 'fridgeworthy' ) ),
		'book_cta'        => __( 'Book a mentor chat', 'fridgeworthy' ),
		'enrol_cta'       => __( 'Take this brief', 'fridgeworthy' ),
		'teach_cta'       => __( 'Set a brief', 'fridgeworthy' ),
		'studio'          => __( 'Mentor workspace', 'fridgeworthy' ),
		'dashboard'       => __( 'My bench', 'fridgeworthy' ),
		'modules'         => array( 'showcase' ),
		'plans'           => "Term | 15 | 120 | Every paid brief; Step-by-step help; Notes from mentors",
		'currency'        => 'USD',
		'catalogue_title' => __( 'Project briefs for students', 'fridgeworthy' ),
		'gallery_title'   => __( 'Everything on the door', 'fridgeworthy' ),
		'gallery_intro'   => __( 'Made by students, checked by a person before it goes up. Cheer for the ones you like and ask how they did it.', 'fridgeworthy' ),
		'provider_intro'  => __( 'People who make things for a living and remember their first wobbly one.', 'fridgeworthy' ),
		'intro'           => __( 'Student project showcase community. Pick a brief, make something, share how it went wrong and right, and get cheers and comments from other students.', 'fridgeworthy' ),
		'theme_color'     => '#1d2b3a',
	);
} );

function frw_texts() {
	return array(
		'h1'     => array( __( 'Headline (short words work best)', 'fridgeworthy' ), __( 'You made it. Put it up.', 'fridgeworthy' ) ),
		'sub'    => array( __( 'Line under the headline', 'fridgeworthy' ), __( 'Student projects of every kind, from the brilliant to the gloriously wonky.', 'fridgeworthy' ) ),
		'briefs' => array( __( 'Briefs heading', 'fridgeworthy' ), __( 'Need something to make?', 'fridgeworthy' ) ),
		'new'    => array( __( 'Projects heading', 'fridgeworthy' ), __( 'Fresh on the door', 'fridgeworthy' ) ),
		'how'    => array( __( 'How it works heading', 'fridgeworthy' ), __( 'From the floor to the fridge', 'fridgeworthy' ) ),
		'safe'   => array( __( 'Safety heading', 'fridgeworthy' ), __( 'For parents and teachers', 'fridgeworthy' ) ),
		'safe_sub' => array( __( 'Safety text', 'fridgeworthy' ), __( 'Projects are checked by a person before anyone else sees them. We ask students to use a first name or nickname and to leave out schools, addresses and faces. Every project has a report button, and only members can comment.', 'fridgeworthy' ) ),
		'vs'     => array( __( 'Comparison heading', 'fridgeworthy' ), __( 'Showcase, portfolio or social media?', 'fridgeworthy' ) ),
		'faq'    => array( __( 'Questions heading', 'fridgeworthy' ), __( 'Before you stick it up', 'fridgeworthy' ) ),
		'footer' => array( __( 'Footer line', 'fridgeworthy' ), __( 'A place for things students are proud of.', 'fridgeworthy' ) ),
	);
}

function frw_faq() {
	return array(
		array( __( 'What can I put in a student project showcase?', 'fridgeworthy' ), __( 'Anything you made: models, code, comics, experiments, films, clothes, songs, essays. It doesn’t have to be finished, and it doesn’t have to have worked.', 'fridgeworthy' ) ),
		array( __( 'Do I have to follow a brief?', 'fridgeworthy' ), __( 'No. Choose “My own idea” when you share. Briefs are there for days when you don’t know what to make.', 'fridgeworthy' ) ),
		array( __( 'How long does checking take?', 'fridgeworthy' ), __( 'It depends on how many are waiting. You can see “Being checked” next to your project until it goes up.', 'fridgeworthy' ) ),
		array( __( 'Can I take my project down?', 'fridgeworthy' ), __( 'Yes. Ask us and we’ll remove it. You can edit it yourself at any time.', 'fridgeworthy' ) ),
	);
}

function frw_default_menu() {
	$g = get_post_type_archive_link( 'lce_project' );
	return array(
		array( __( 'Projects', 'fridgeworthy' ), $g ? $g : home_url( '/' ) ),
		array( __( 'Briefs', 'fridgeworthy' ), frw_archive() ),
		array( __( 'Mentors', 'fridgeworthy' ), frw_archive( 'provider' ) ),
		array( __( 'Pricing', 'fridgeworthy' ), frw_link( 'pricing' ) ),
		array( __( 'Guides', 'fridgeworthy' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ),
	);
}

function frw_head_cta() {
	echo '<a class="btn" href="' . esc_url( frw_link( 'share' ) ) . '">' . esc_html__( 'Share a project', 'fridgeworthy' ) . '</a>';
}

/** A headline in letter magnets. Screen readers get the plain sentence. */
function frw_magnets( $text ) {
	$h = '<span class="screen-reader-text">' . esc_html( $text ) . '</span><span aria-hidden="true">';
	$i = 0;
	foreach ( explode( ' ', $text ) as $w ) {
		$h .= '<span class="w">';
		foreach ( preg_split( '//u', $w, -1, PREG_SPLIT_NO_EMPTY ) as $c ) {
			$h .= '<b style="--i:' . $i . ';--r:' . ( ( $i * 37 ) % 13 - 6 ) . 'deg" class="m' . ( ( $i * 3 ) % 5 ) . '">' . esc_html( $c ) . '</b>';
			$i++;
		}
		$h .= '</span> ';
	}
	return $h . '</span>';
}
