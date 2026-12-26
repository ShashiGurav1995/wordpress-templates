<?php
/**
 * What makes this theme Hourloom: words, colours, photos, menus and artwork.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;

/** Theme settings. */
function cbt_config() {
	return array(
		'name'            => 'Hourloom',
		'tagline'         => __( 'Classes and tutors that fit the week you have', 'hourloom' ),
		'seo_title'       => __( 'Class timetable and tutor scheduling: join small classes that fit your week', 'hourloom' ),
		'seo_description' => __( 'See the whole week, join a small class, or book a tutor one to one. Live seats, calendar export, lessons to keep and progress you can see.', 'hourloom' ),
		'needs'           => 'cbn_classes',
		'preload'         => array( 'darker-grotesque.woff2', 'figtree.woff2' ),
		'slugs'           => array( 'course' => 'courses', 'lesson' => 'lesson' ),
		'names'           => array( __( 'Course', 'hourloom' ), __( 'Courses', 'hourloom' ) ),
		'words'           => array( 'instructors' => 'tutors', 'instructor' => 'tutor' ),
		'dashboard_label' => __( 'My week', 'hourloom' ),
		'dashboard_tabs'  => array( 'classes', 'courses', 'bookings', 'messages', 'certificates', 'orders', 'profile' ),
		'teach_tabs'      => array( 'timetable', 'courses', 'learners', 'marking', 'sessions', 'tutors' ),
		'archive_title'   => __( 'Courses', 'hourloom' ),
		'archive_intro'   => __( 'Every course has lessons to keep and live classes to join.', 'hourloom' ),
		'pages'           => array(
			'dashboard'   => array( __( 'My week', 'hourloom' ), '[cbn_dashboard]', 'my-week' ),
			'timetable'   => array( __( 'Timetable', 'hourloom' ), '[cbn_timetable]', 'timetable', __( 'Every class this week, with the seats that are left.', 'hourloom' ) ),
			'booking'     => array( __( 'Book a tutor', 'hourloom' ), '[cbn_booking]', 'book-a-tutor', __( 'One to one, at a time your tutor has free.', 'hourloom' ) ),
			'pricing'     => array( __( 'Prices', 'hourloom' ), '[cbn_pricing]', 'prices', __( 'One payment opens every course and every class in it.', 'hourloom' ) ),
			'compare'     => array( __( 'Compare courses', 'hourloom' ), '[cbn_compare]', 'compare', __( 'Level, length, price and what you will be able to do.', 'hourloom' ) ),
			'reviews'     => array( __( 'Reviews', 'hourloom' ), '[cbn_reviews]', 'reviews', __( 'From people who joined the course.', 'hourloom' ) ),
			'tutor-apply' => array( __( 'Teach with us', 'hourloom' ), '[cbn_tutor_apply]', 'teach-with-us', __( 'Tell us what you teach. You set your own hours.', 'hourloom' ) ),
		),
		'menu_primary'    => array( 'timetable' => __( 'Timetable', 'hourloom' ), 'catalogue' => __( 'Courses', 'hourloom' ), 'booking' => __( 'Book a tutor', 'hourloom' ), 'pricing' => __( 'Prices', 'hourloom' ) ),
		'menu_footer'     => array( 'timetable' => __( 'Timetable', 'hourloom' ), 'catalogue' => __( 'Courses', 'hourloom' ), 'booking' => __( 'Book a tutor', 'hourloom' ), 'compare' => __( 'Compare', 'hourloom' ), 'pricing' => __( 'Prices', 'hourloom' ), 'reviews' => __( 'Reviews', 'hourloom' ), 'tutor-apply' => __( 'Teach with us', 'hourloom' ), 'blog' => __( 'Articles', 'hourloom' ) ),
		'colours'         => array(
			'accent' => array( __( 'Buttons and links', 'hourloom' ), '#22306b' ),
			'madder' => array( __( 'Red thread', 'hourloom' ), '#d1483a' ),
			'weld'   => array( __( 'Yellow thread', 'hourloom' ), '#e9b949' ),
		),
		'photos'          => array(
			'cloth'  => array( 'library', __( 'Long reading room with green lamps and readers at the tables', 'hourloom' ) ),
			'laptop' => array( 'laptop', __( 'A woman in glasses learning at a laptop with earphones in', 'hourloom' ) ),
			'stairs' => array( 'stairs', __( 'Someone climbing a curved wooden staircase', 'hourloom' ) ),
			'campus' => array( 'campus', __( 'Brick college building behind old trees', 'hourloom' ) ),
		),
		'text'            => array(
			'hero_title'  => array( __( 'Headline', 'hourloom' ), __( 'Your week has room in it', 'hourloom' ) ),
			'hero_text'   => array( __( 'Introduction', 'hourloom' ), __( 'Each thread is a course. Where it comes to the surface, there is a class that day. Pick one and join.', 'hourloom' ), true ),
			'soon_title'  => array( __( 'Next classes heading', 'hourloom' ), __( 'Next through the loom', 'hourloom' ) ),
			'tutor_title' => array( __( 'Tutor heading', 'hourloom' ), __( 'Tutors teach. The rest is done for them', 'hourloom' ) ),
			'faq'         => array(
				__( 'Questions, one per line as: Question | Answer', 'hourloom' ),
				__( "What if I miss a class? | The lessons stay in your course, and you can join the same class on another day if it has a seat.\nHow big are classes? | The timetable shows the seats for each one. When it is full, it is full.\nCan I have a tutor to myself? | Yes. Book a tutor shows the times each one has free.\nWhat if two classes overlap? | We will not let you join both. Leave one first, and its seat goes to someone else.\nCan I put classes in my own calendar? | Yes. My week has a button that adds them all.", 'hourloom' ),
				true,
			),
		),
	);
}

/** Logo: two threads crossing two threads, one over, one under. */
function cbt_mark() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="var(--mark,var(--accent))" d="M10 3h10v42H10zM28 3h10v42H28z"/><path fill="var(--madder)" d="M3 12h25v10H3zM38 12h7v10h-7z"/><path fill="var(--weld)" d="M3 27h7v10H3zM20 27h25v10H20z"/></svg>';
}

/** Cover for a course without a photo: a swatch of cloth. */
function cbt_cover( $seed ) {
	$c   = array( '#22306b', '#d1483a', '#e9b949', '#7fa8d9', '#4f7f63' );
	$out = '<svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="320" height="180" fill="#f5f6fa"/>';
	for ( $i = 0; $i < 8; $i++ ) {
		$out .= '<path fill="' . $c[ $seed % 5 ] . '" d="M' . ( $i * 42 - 4 ) . ' 0h30v180h-30z"/>';
	}
	for ( $r = 0; $r < 5; $r++ ) {
		for ( $i = 0; $i < 9; $i++ ) {
			if ( ( $i + $r ) % 2 ) {
				$out .= '<path fill="' . $c[ ( $seed + 1 + $r % 3 ) % 5 ] . '" d="M' . ( $i * 42 - 16 ) . ' ' . ( $r * 40 + 4 ) . 'h54v26h-54z"/>';
			}
		}
	}
	return $out . '</svg>';
}

/** Thread colour (0 to 5) for a course, by subject, the same everywhere on the site. */
function cbt_tone( $course_id ) {
	static $order = null;
	if ( null === $order ) {
		$terms = get_terms( array( 'taxonomy' => 'cbn_subject', 'hide_empty' => true ) );
		$order = is_wp_error( $terms ) ? array() : array_flip( wp_list_pluck( $terms, 'term_id' ) );
	}
	$terms = get_the_terms( $course_id, 'cbn_subject' );
	return $terms && ! is_wp_error( $terms ) && isset( $order[ $terms[0]->term_id ] ) ? $order[ $terms[0]->term_id ] % 6 : 0;
}
