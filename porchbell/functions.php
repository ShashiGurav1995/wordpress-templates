<?php
/** Porchbell: vocabulary, logo, drawings and home page text. */
defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/inc/kit.php';
require_once get_template_directory() . '/inc/demo.php';

/** A bell on a porch bracket. */
function pbl_logo() {
	return '<svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M6 7h20" stroke="#1f3a5f" stroke-width="5" stroke-linecap="round"/><path d="M8 7v13" stroke="#1f3a5f" stroke-width="5" stroke-linecap="round"/><path d="M26 9c-7 0-10 6-10 13 0 7-2 9-4 12h28c-2-3-4-5-4-12 0-7-3-13-10-13Z" fill="#ffd84d" stroke="#1f3a5f" stroke-width="3.5" stroke-linejoin="round"/><circle cx="26" cy="39" r="4.5" fill="#c93f24" stroke="#1f3a5f" stroke-width="3"/></svg>';
}

add_filter( 'lce_profile', function () {
	return array(
		'key'             => 'porchbell',
		'course'          => array( __( 'Unit study', 'porchbell' ), __( 'Unit studies', 'porchbell' ), 'unit-studies' ),
		'provider'        => array( __( 'Tutor', 'porchbell' ), __( 'Tutors', 'porchbell' ), 'tutors' ),
		'subject'         => array( __( 'Subject', 'porchbell' ), __( 'Subjects', 'porchbell' ), 'subject' ),
		'level'           => array( __( 'Age', 'porchbell' ), __( 'Ages', 'porchbell' ), 'age' ),
		'place'           => array( __( 'Kind of lesson', 'porchbell' ), __( 'Kinds of lesson', 'porchbell' ), 'kind' ),
		'lesson'          => array( __( 'Lesson', 'porchbell' ), __( 'Lessons', 'porchbell' ) ),
		'booking'         => array( __( 'Tutor session', 'porchbell' ), __( 'Tutor sessions', 'porchbell' ) ),
		'book_cta'        => __( 'Book a tutor', 'porchbell' ),
		'enrol_cta'       => __( 'Get this unit', 'porchbell' ),
		'teach_cta'       => __( 'Teach or write units', 'porchbell' ),
		'studio'          => __( 'Teacher workspace', 'porchbell' ),
		'dashboard'       => __( 'Our school', 'porchbell' ),
		'modules'         => array( 'family' ),
		'plans'           => "Term | 29 | 120 | Every online unit study for four months; Quizzes and progress\nSchool year | 69 | 365 | Every online unit study for a year; Quizzes and progress; Certificates",
		'currency'        => 'USD',
		'catalogue_title' => __( 'Home-school unit studies', 'porchbell' ),
		'provider_intro'  => __( 'For the subject you’d rather not teach yourself.', 'porchbell' ),
		'intro'           => __( 'Home-school lesson planner for families. Plan each child’s week, spread unit studies over the days that suit you, tick lessons off and keep records.', 'porchbell' ),
		'theme_color'     => '#1f3a5f',
	);
} );

function pbl_texts() {
	return array(
		'h1'     => array( __( 'Headline', 'porchbell' ), __( 'School starts when you ring the bell', 'porchbell' ) ),
		'sub'    => array( __( 'Line under the headline', 'porchbell' ), __( 'Plan the week for every child at your table, then get on with the good part.', 'porchbell' ) ),
		'ages'   => array( __( 'Ages heading', 'porchbell' ), __( 'One table, four ages', 'porchbell' ) ),
		'ages_sub' => array( __( 'Ages text', 'porchbell' ), __( 'Teach everyone the same thing at once and change only what you ask of them. Pick an age to see how one loaf of bread stretches.', 'porchbell' ) ),
		'units'  => array( __( 'Unit studies heading', 'porchbell' ), __( 'Something for Monday', 'porchbell' ) ),
		'rec'    => array( __( 'Records heading', 'porchbell' ), __( 'Records that keep themselves', 'porchbell' ) ),
		'rec_sub' => array( __( 'Records text', 'porchbell' ), __( 'Tick a lesson and it’s logged: the date, the child, the subject and the minutes. Print a week or download the lot as a spreadsheet. What you need to keep depends on where you live, so check your local rules.', 'porchbell' ) ),
		'ways'   => array( __( 'Approaches heading', 'porchbell' ), __( 'Four ways to home-school, side by side', 'porchbell' ) ),
		'help'   => array( __( 'Tutors heading', 'porchbell' ), __( 'Hand over the hard one', 'porchbell' ) ),
		'faq'    => array( __( 'Questions heading', 'porchbell' ), __( 'Questions from other kitchens', 'porchbell' ) ),
		'footer' => array( __( 'Footer line', 'porchbell' ), __( 'Lesson planning for families who learn at home.', 'porchbell' ) ),
	);
}

function pbl_faq() {
	return array(
		array( __( 'How do I plan home-school lessons for more than one child?', 'porchbell' ), __( 'Add each child to the week planner. Give everyone the same topic where you can, then add separate lessons for reading and maths. Press a child’s name to see only their week.', 'porchbell' ) ),
		array( __( 'Is the lesson planner free?', 'porchbell' ), __( 'Yes. Planning, printing and downloading records cost nothing. You pay only for unit studies and tutors.', 'porchbell' ) ),
		array( __( 'How many hours a day should we do?', 'porchbell' ), __( 'It depends on ages and on your local rules. Many families find that a few focused hours go further at home than in a classroom. Start small and add.', 'porchbell' ) ),
		array( __( 'Who can see my children’s names?', 'porchbell' ), __( 'Only you, when you’re logged in. A nickname works just as well.', 'porchbell' ) ),
	);
}

function pbl_default_menu() {
	return array(
		array( __( 'Week planner', 'porchbell' ), pbl_link( 'family' ) ),
		array( __( 'Unit studies', 'porchbell' ), pbl_archive() ),
		array( __( 'Tutors', 'porchbell' ), pbl_archive( 'provider' ) ),
		array( __( 'Pricing', 'porchbell' ), pbl_link( 'pricing' ) ),
		array( __( 'Guides', 'porchbell' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ),
	);
}

function pbl_head_cta() {
	echo '<a class="btn" href="' . esc_url( pbl_link( 'family' ) ) . '">' . esc_html__( 'Plan our week', 'porchbell' ) . '</a>';
}

/** Things you'd find on the table, one per subject. Add your own with the porchbell_things filter. */
function pbl_thing( $slug ) {
	$o = 'stroke="#1f3a5f" stroke-width="3" stroke-linejoin="round" stroke-linecap="round"';
	$t = apply_filters( 'pbl_things', array(
		'maths'     => '<path d="M22 62V44c-8-4-6-18 8-18h52c14 0 16 14 8 18v18Z" fill="#e8a24e" ' . $o . '/><path d="M46 26v36M68 26v36" ' . $o . '/><path d="M34 34c-3 2-3 5-1 7M80 34c3 2 3 5 1 7" ' . $o . '/>',
		'nature'    => '<path d="M34 50c0-16 14-24 28-20l16-6-6 12c4 16-6 26-20 26-10 0-18-4-18-12Z" fill="#7db7e8" ' . $o . '/><path d="M44 48c6 6 16 4 20-4" ' . $o . '/><circle cx="64" cy="38" r="2" fill="#1f3a5f"/><path d="M34 50 18 58l18 2M18 72h80" ' . $o . '/>',
		'writing'   => '<path d="M20 28h62v38H20Z" fill="#fff" ' . $o . '/><path d="m20 28 31 22 31-22" ' . $o . '/><path d="m72 72 24-34 8 5-24 34-10 5Z" fill="#c93f24" ' . $o . '/>',
		'history'   => '<path d="M16 70 52 20l36 50Z" fill="#f0c25a" ' . $o . '/><path d="m52 20 10 50M40 37h24M30 52h46" ' . $o . '/><circle cx="92" cy="26" r="9" fill="#c93f24" ' . $o . '/>',
		'science'   => '<path d="M30 62a14 14 0 0 1 2-28 20 20 0 0 1 38-4 16 16 0 0 1 8 32Z" fill="#fff" ' . $o . '/><path d="m38 70-4 8M54 70l-4 8M70 70l-4 8" ' . $o . '/><circle cx="86" cy="26" r="10" fill="#ffd84d" ' . $o . '/>',
		'art'       => '<path d="M26 38h28v34H26Z" fill="#8fd0b0" ' . $o . '/><path d="M24 30h32v8H24Z" fill="#fff" ' . $o . '/><path d="M44 30 58 8M36 30 30 10" ' . $o . '/><path d="M68 72c0-16 24-16 24 0Z" fill="#c93f24" ' . $o . '/>',
		'for-parents' => '<path d="M28 34h42v24a14 14 0 0 1-14 14H42a14 14 0 0 1-14-14Z" fill="#c93f24" ' . $o . '/><path d="M70 40h8a8 8 0 0 1 0 18h-8M40 24c-4-4 4-6 0-12M56 24c-4-4 4-6 0-12M20 78h58" ' . $o . '/>',
	) );
	return '<svg class="thing" viewBox="0 0 110 84" fill="none" aria-hidden="true">' . ( isset( $t[ $slug ] ) ? $t[ $slug ] : $t['writing'] ) . '</svg>';
}
