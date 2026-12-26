<?php
/** Warmchair: vocabulary, logo and home page text. */
defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/inc/kit.php';
require_once get_template_directory() . '/inc/demo.php';

/** The opposite of a hot seat. */
function wmc_logo() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M12 24V13a9 9 0 0 1 9-9h6a9 9 0 0 1 9 9v11" fill="#ff6b1a" stroke="#19161f" stroke-width="4" stroke-linejoin="round"/><path d="M4 22a5 5 0 0 1 10 0v6h20v-6a5 5 0 0 1 10 0v15H4Z" fill="#ff6b1a" stroke="#19161f" stroke-width="4" stroke-linejoin="round"/><path d="M11 38v6M37 38v6" stroke="#19161f" stroke-width="5" stroke-linecap="round"/></svg>';
}

add_filter( 'lce_profile', function () {
	return array(
		'key'             => 'warmchair',
		'course'          => array( __( 'Question set', 'warmchair' ), __( 'Question sets', 'warmchair' ), 'question-sets' ),
		'provider'        => array( __( 'Interviewer', 'warmchair' ), __( 'Interviewers', 'warmchair' ), 'interviewers' ),
		'subject'         => array( __( 'Field', 'warmchair' ), __( 'Fields', 'warmchair' ), 'field' ),
		'level'           => array( __( 'Stage', 'warmchair' ), __( 'Stages', 'warmchair' ), 'stage' ),
		'place'           => array( __( 'Interview type', 'warmchair' ), __( 'Interview types', 'warmchair' ), 'type' ),
		'lesson'          => array( __( 'Lesson', 'warmchair' ), __( 'Lessons', 'warmchair' ) ),
		'booking'         => array( __( 'Mock interview', 'warmchair' ), __( 'Mock interviews', 'warmchair' ) ),
		'book_cta'        => __( 'Book a mock interview', 'warmchair' ),
		'enrol_cta'       => __( 'Get the full set', 'warmchair' ),
		'teach_cta'       => __( 'Become an interviewer', 'warmchair' ),
		'studio'          => __( 'Interviewer workspace', 'warmchair' ),
		'dashboard'       => __( 'My practice', 'warmchair' ),
		'modules'         => array( 'interview' ),
		'plans'           => "Two weeks | 12 | 14 | Every question set; Practice room history\nThree months | 29 | 90 | Every question set; Practice room history; Lessons and quizzes",
		'currency'        => 'USD',
		'catalogue_title' => __( 'Interview questions by field', 'warmchair' ),
		'provider_intro'  => __( 'People who’ve sat on the other side of the table. They’ll ask, listen and tell you the truth kindly.', 'warmchair' ),
		'intro'           => __( 'Practice interview simulator. Answer real interview questions out loud against the clock, listen back, mark yourself, or book a mock interview.', 'warmchair' ),
		'theme_color'     => '#19161f',
	);
} );

function wmc_texts() {
	return array(
		'h1'     => array( __( 'Headline', 'warmchair' ), __( 'Practise the interview before the interview', 'warmchair' ) ),
		'sets'   => array( __( 'Sets heading', 'warmchair' ), __( 'What are you going for?', 'warmchair' ) ),
		'star'   => array( __( 'Answer heading', 'warmchair' ), __( 'Take a good answer apart', 'warmchair' ) ),
		'star_sub' => array( __( 'Answer text', 'warmchair' ), __( 'This is the STAR method: situation, task, action, result. Press a part to find it. Notice how much of the answer is action.', 'warmchair' ) ),
		'room'   => array( __( 'Practice room heading', 'warmchair' ), __( 'What happens in the practice room', 'warmchair' ) ),
		'who'    => array( __( 'Interviewers heading', 'warmchair' ), __( 'Then try it on a person', 'warmchair' ) ),
		'vs'     => array( __( 'Comparison heading', 'warmchair' ), __( 'Which kind of practice do you need?', 'warmchair' ) ),
		'faq'    => array( __( 'Questions heading', 'warmchair' ), __( 'And do you have any questions for us?', 'warmchair' ) ),
		'footer' => array( __( 'Footer line', 'warmchair' ), __( 'A softer place to get your first bad answer out.', 'warmchair' ) ),
	);
}

function wmc_faq() {
	return array(
		array( __( 'How does the practice interview simulator work?', 'warmchair' ), __( 'Pick a question set and sit down. You get a few seconds to think, then answer out loud against the clock. Listen back, tick what you covered, and see which part to work on.', 'warmchair' ) ),
		array( __( 'Is my voice uploaded anywhere?', 'warmchair' ), __( 'No. Recordings are made and played inside your browser, and they’re gone when you leave the page.', 'warmchair' ) ),
		function_exists( 'lce_ai_ready' ) && lce_ai_ready() ? array( __( 'Is there AI feedback?', 'warmchair' ), __( 'Yes, if you want it. When you’re logged in and type an answer, it’s sent to our AI provider, which replies with one strength and one thing to change.', 'warmchair' ) ) : array( __( 'How do I get feedback on an answer?', 'warmchair' ), __( 'Type it in after you’ve said it. You’ll see whether it’s too short, too long, missing a number or full of “we”. For a proper opinion, book a mock interview with a person.', 'warmchair' ) ),
		array( __( 'How much should I practise?', 'warmchair' ), __( 'Little and often works best. Three questions a day for a week beats one long evening, because you hear your answers with fresh ears.', 'warmchair' ) ),
	);
}

function wmc_default_menu() {
	return array(
		array( __( 'Practice room', 'warmchair' ), wmc_link( 'simulator' ) ),
		array( __( 'Question sets', 'warmchair' ), wmc_archive() ),
		array( __( 'Interviewers', 'warmchair' ), wmc_archive( 'provider' ) ),
		array( __( 'Pricing', 'warmchair' ), wmc_link( 'pricing' ) ),
		array( __( 'Advice', 'warmchair' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ),
	);
}

function wmc_head_cta() {
	echo '<a class="btn" href="' . esc_url( wmc_link( 'simulator' ) ) . '">' . esc_html__( 'Sit down', 'warmchair' ) . '</a>';
}
