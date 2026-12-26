<?php
/**
 * What makes this theme Gatebell: words, colours, menus and artwork.
 *
 * @package Gatebell
 */

defined( 'ABSPATH' ) || exit;

/** Theme settings. */
function cbt_config() {
	return array(
		'name'            => 'Gatebell',
		'tagline'         => __( 'School and parent communication portal', 'gatebell' ),
		'seo_title'       => __( 'School-parent communication portal for notices and messages', 'gatebell' ),
		'seo_description' => __( 'One place for school notices, permission slips, attendance, homework and messages. Parents see their own children. Teachers write once.', 'gatebell' ),
		'preload'         => array( 'lexend.woff2' ),
		'parents'         => true,
		'slugs'           => array( 'course' => 'classes' ),
		'names'           => array( __( 'Class', 'gatebell' ), __( 'Classes', 'gatebell' ) ),
		'words'           => array( 'an instructor' => 'a teacher', 'instructors' => 'teachers', 'instructor' => 'teacher', 'courses' => 'classes', 'course' => 'class', 'learners' => 'students', 'learner' => 'student' ),
		'dashboard_label' => __( 'My school', 'gatebell' ),
		'dashboard_tabs'  => array( 'family', 'courses', 'messages', 'bookings', 'certificates', 'orders', 'profile' ),
		'teach_tabs'      => array( 'courses', 'attendance', 'marking', 'learners', 'sessions' ),
		'archive_title'   => __( 'Classes and clubs', 'gatebell' ),
		'archive_intro'   => __( 'Lessons, homework and quizzes for every class, plus the clubs children can join.', 'gatebell' ),
		'pages'           => array(
			'dashboard' => array( __( 'My school', 'gatebell' ), '[cbn_dashboard]', 'my-school' ),
			'board'     => array( __( 'Notice board', 'gatebell' ), '[cbn_board]', 'notice-board', __( 'Whole-school notices are open to everyone. Log in to see the ones for your classes.', 'gatebell' ) ),
			'booking'   => array( __( 'Book a meeting with a teacher', 'gatebell' ), '[cbn_booking]', 'meet-a-teacher', __( 'For parents\' evening, or any other week.', 'gatebell' ) ),
			'pricing'   => array( __( 'Clubs and fees', 'gatebell' ), '[cbn_pricing]', 'clubs-and-fees', __( 'Classes and messages are free for families. Passes cover the clubs.', 'gatebell' ) ),
			'compare'   => array( __( 'Compare classes and clubs', 'gatebell' ), '[cbn_compare]', 'compare', __( 'Check time, level and cost side by side.', 'gatebell' ) ),
			'reviews'   => array( __( 'What families say', 'gatebell' ), '[cbn_reviews]', 'reviews', __( 'Written by people in the class.', 'gatebell' ) ),
			'teach'     => array( __( 'Staff room', 'gatebell' ), '[cbn_teach]', 'staff-room' ),
		),
		'menu_primary'    => array( 'board' => __( 'Notices', 'gatebell' ), 'catalogue' => __( 'Classes', 'gatebell' ), 'booking' => __( 'Meet a teacher', 'gatebell' ), 'pricing' => __( 'Clubs and fees', 'gatebell' ) ),
		'menu_footer'     => array( 'board' => __( 'Notice board', 'gatebell' ), 'catalogue' => __( 'Classes and clubs', 'gatebell' ), 'booking' => __( 'Meet a teacher', 'gatebell' ), 'pricing' => __( 'Clubs and fees', 'gatebell' ), 'compare' => __( 'Compare', 'gatebell' ), 'reviews' => __( 'What families say', 'gatebell' ), 'teach' => __( 'Staff room', 'gatebell' ), 'blog' => __( 'Newsletter', 'gatebell' ) ),
		'colours'         => array(
			'accent' => array( __( 'School colour', 'gatebell' ), '#7a1734' ),
			'brass'  => array( __( 'Bell', 'gatebell' ), '#e3a72f' ),
			'sky'    => array( __( 'Paper blue', 'gatebell' ), '#c9e2f2' ),
		),
		'text'            => array(
			'hero_title'  => array( __( 'Headline', 'gatebell' ), __( 'Hear from school before the bag is unpacked', 'gatebell' ) ),
			'hero_text'   => array( __( 'Introduction', 'gatebell' ), __( 'Notices, permission slips, attendance and messages from every teacher, in one place for the whole family.', 'gatebell' ), true ),
			'bell'        => array( __( 'Words under the bell', 'gatebell' ), __( 'Ring the bell to move through a school day', 'gatebell' ) ),
			'role_title'  => array( __( 'Roles heading', 'gatebell' ), __( 'A different front door for each person', 'gatebell' ) ),
			'class_title' => array( __( 'Classes heading', 'gatebell' ), __( 'Classes and clubs', 'gatebell' ) ),
			'ways_title'  => array( __( 'Comparison heading', 'gatebell' ), __( 'Paper, group chat or Gatebell', 'gatebell' ) ),
			'meet_title'  => array( __( 'Meetings heading', 'gatebell' ), __( 'Parents\' evening without the queue', 'gatebell' ) ),
			'faq'         => array(
				__( 'Questions, one per line as: Question | Answer', 'gatebell' ),
				__( "How do I link my child? | The school gives you a 10-character family code. Type it on your Family page once, and your child's classes, attendance and notices appear.\nWho can see my child's attendance? | Their teacher, the school office and the parents or carers linked to them.\nCan parents message each other? | No. Messages go between families and the teachers of their own classes.\nCan two parents follow the same child? | Yes. Each parent makes an account and uses the same family code.\nI have three children here. Do I need three accounts? | No. Add each child to your one account.", 'gatebell' ),
				true,
			),
		),
	);
}

/** Exercise-book colours. */
function cbt_book( $id ) {
	$sets = array( array( '#7a1734', '#5e0f26' ), array( '#2a5fa8', '#1e4882' ), array( '#2a7a4b', '#1d5c37' ), array( '#96560a', '#764206' ), array( '#5a4a9c', '#443780' ) );
	return $sets[ $id % 5 ];
}

/** Class artwork: ruled paper and a pencil line. */
function cbt_cover( $id ) {
	$book = cbt_book( $id );
	$out  = '<svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><path fill="' . $book[0] . '" d="M0 0h320v180H0z"/><g stroke="#fff" stroke-opacity=".28" stroke-width="1.500">';
	for ( $y = 24; $y < 180; $y += 22 ) {
		$out .= '<path d="M0 ' . $y . 'h320"/>';
	}
	$path = 'M30 ' . ( 80 + $id % 30 );
	for ( $i = 0; $i < 7; $i++ ) {
		$path .= ' q18 ' . ( ( $i + $id ) % 2 ? -1 : 1 ) * ( 30 + ( $id * ( $i + 2 ) * 7 ) % 40 ) . ' 37 0';
	}
	return $out . '</g><path d="M52 0v180" stroke="#fff" stroke-opacity=".5" stroke-width="2"/><path d="' . $path . '" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

/** Logo mark: a bell in a gate arch. */
function cbt_mark() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="none" stroke="var(--gate,var(--accent))" stroke-width="5" stroke-linecap="round" d="M5 45V23a19 19 0 0 1 38 0v22"/><path fill="var(--brass)" d="M24 13c-6 0-9 5-9 11 0 5-1 7-4 9v2h26v-2c-3-2-4-4-4-9 0-6-3-11-9-11z"/><circle cx="24" cy="39" r="3.500" fill="var(--brass)"/></svg>';
}
