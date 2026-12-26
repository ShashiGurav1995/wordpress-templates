<?php
/** Cardamemo: vocabulary, logo and home page text. */
defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/inc/kit.php';
require_once get_template_directory() . '/inc/demo.php';

/** A cardamom pod, dealt. */
function cdm_logo() {
	return '<svg viewBox="0 0 48 48" fill="none" aria-hidden="true"><rect x="17" y="6" width="25" height="34" rx="5" fill="#f5859c" stroke="#38211a" stroke-width="3.5" transform="rotate(11 30 23)"/><rect x="6" y="8" width="25" height="34" rx="5" fill="#fff" stroke="#38211a" stroke-width="3.5" transform="rotate(-6 18 25)"/><path d="M18 15c-7 6-8 14-1 21 8-6 9-14 1-21Z" fill="#7fae4c" stroke="#38211a" stroke-width="3" stroke-linejoin="round"/><path d="M18 19c-1 5-1 9-1 13" stroke="#38211a" stroke-width="2.5" stroke-linecap="round"/></svg>';
}

add_filter( 'lce_profile', function () {
	return array(
		'key'             => 'cardamemo',
		'course'          => array( __( 'Deck', 'cardamemo' ), __( 'Decks', 'cardamemo' ), 'decks' ),
		'provider'        => array( __( 'Deck maker', 'cardamemo' ), __( 'Deck makers', 'cardamemo' ), 'makers' ),
		'subject'         => array( __( 'Subject', 'cardamemo' ), __( 'Subjects', 'cardamemo' ), 'subject' ),
		'level'           => array( __( 'Level', 'cardamemo' ), __( 'Levels', 'cardamemo' ), 'level' ),
		'place'           => array( __( 'Exam', 'cardamemo' ), __( 'Exams', 'cardamemo' ), 'exam' ),
		'lesson'          => array( __( 'Lesson', 'cardamemo' ), __( 'Lessons', 'cardamemo' ) ),
		'booking'         => array( __( 'Tutor session', 'cardamemo' ), __( 'Tutor sessions', 'cardamemo' ) ),
		'book_cta'        => __( 'Book a tutor session', 'cardamemo' ),
		'enrol_cta'       => __( 'Get this deck', 'cardamemo' ),
		'teach_cta'       => __( 'Sell your decks', 'cardamemo' ),
		'studio'          => __( 'Maker workspace', 'cardamemo' ),
		'dashboard'       => __( 'Today', 'cardamemo' ),
		'modules'         => array( 'cards' ),
		'plans'           => "Month | 7 | 30 | Every deck; Lessons and quizzes\nExam season | 19 | 120 | Every deck for four months; Lessons and quizzes\nYear | 45 | 365 | Every deck for a year; Lessons and quizzes",
		'currency'        => 'USD',
		'catalogue_title' => __( 'Flashcard decks', 'cardamemo' ),
		'provider_intro'  => __( 'People who write short cards on purpose.', 'cardamemo' ),
		'intro'           => __( 'Digital flashcards with spaced repetition. Study ready-made decks or make your own; five boxes bring each card back just before you’d forget it.', 'cardamemo' ),
		'theme_color'     => '#38211a',
	);
} );

function cdm_texts() {
	return array(
		'h1'     => array( __( 'Headline', 'cardamemo' ), __( 'Learn it once. Meet it again just in time.', 'cardamemo' ) ),
		'sub'    => array( __( 'Line under the headline', 'cardamemo' ), __( 'Flashcards that know when to come back. Try one: turn it over, then say how you did.', 'cardamemo' ) ),
		'box'    => array( __( 'Boxes heading', 'cardamemo' ), __( 'Five boxes, one rule', 'cardamemo' ) ),
		'box_sub' => array( __( 'Boxes text', 'cardamemo' ), __( 'Get a card right and it moves one box along, so you see it less often. Miss it and it goes back to box one. That’s the whole system, and it means your time goes to the cards that need it.', 'cardamemo' ) ),
		'decks'  => array( __( 'Decks heading', 'cardamemo' ), __( 'Ready-made decks', 'cardamemo' ) ),
		'own'    => array( __( 'Own decks heading', 'cardamemo' ), __( 'Or write your own in a minute', 'cardamemo' ) ),
		'own_sub' => array( __( 'Own decks text', 'cardamemo' ), __( 'One card per line, with a bar between front and back. Type below and watch them deal.', 'cardamemo' ) ),
		'load'   => array( __( 'Workload heading', 'cardamemo' ), __( 'What will it ask of you?', 'cardamemo' ) ),
		'vs'     => array( __( 'Comparison heading', 'cardamemo' ), __( 'Spaced repetition or a long night before?', 'cardamemo' ) ),
		'faq'    => array( __( 'Questions heading', 'cardamemo' ), __( 'Turn these over', 'cardamemo' ) ),
		'footer' => array( __( 'Footer line', 'cardamemo' ), __( 'Small cards, long memory.', 'cardamemo' ) ),
	);
}

function cdm_faq() {
	return array(
		array( __( 'What is spaced repetition?', 'cardamemo' ), __( 'It means reviewing something at growing gaps instead of all at once. Each time you remember it after a gap, the next gap can be longer.', 'cardamemo' ) ),
		array( __( 'How often will I see a card?', 'cardamemo' ), __( 'After a day in box one, then about 3 days, 7, 16 and 35. Miss a card in any box and it starts again from box one.', 'cardamemo' ) ),
		array( __( 'Is it free?', 'cardamemo' ), __( 'Studying free decks and making your own costs nothing. Some ready-made decks are paid, and you can try eight cards from any of them first.', 'cardamemo' ) ),
		array( __( 'Can I bring cards from another app?', 'cardamemo' ), __( 'If it can export plain text with a tab between front and back, yes. Paste it into a new deck. Pictures and sound don’t come across.', 'cardamemo' ) ),
	);
}

function cdm_default_menu() {
	return array(
		array( __( 'Decks', 'cardamemo' ), cdm_archive() ),
		array( __( 'My decks', 'cardamemo' ), cdm_link( 'decks' ) ),
		array( __( 'Deck makers', 'cardamemo' ), cdm_archive( 'provider' ) ),
		array( __( 'Pricing', 'cardamemo' ), cdm_link( 'pricing' ) ),
		array( __( 'Guides', 'cardamemo' ), get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ),
	);
}

function cdm_head_cta() {
	echo '<a class="btn" href="' . esc_url( cdm_link( 'decks' ) ) . '">' . esc_html__( 'Make a deck', 'cardamemo' ) . '</a>';
}
