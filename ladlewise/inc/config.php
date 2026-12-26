<?php
/**
 * What makes this theme Ladlewise: words, colours, photos, menus and artwork.
 *
 * @package Ladlewise
 */

defined( 'ABSPATH' ) || exit;

/** Theme settings. */
function cbt_config() {
	return array(
		'name'            => 'Ladlewise',
		'tagline'         => __( 'Nutrition coaching, one small habit at a time', 'ladlewise' ),
		'seo_title'       => __( 'Nutrition coach client portal: small food habits, no calorie counting', 'ladlewise' ),
		'seo_description' => __( 'Work with a nutrition coach on small, doable food habits. Book sessions, tick off your week and message your coach in one private place.', 'ladlewise' ),
		'habits'          => true,
		'preload'         => array( 'caprasimo.woff2', 'mulish.woff2' ),
		'slugs'           => array( 'listing' => 'coaches', 'topic' => 'help-with', 'place' => 'based-in' ),
		'names'           => array( __( 'Coach', 'ladlewise' ), __( 'Coaches', 'ladlewise' ) ),
		'topics'          => array( __( 'Help with', 'ladlewise' ), __( 'Help with', 'ladlewise' ) ),
		'words'           => array( 'provider' => __( 'coach', 'ladlewise' ), 'providers' => __( 'coaches', 'ladlewise' ), 'visit' => __( 'session', 'ladlewise' ), 'visits' => __( 'sessions', 'ladlewise' ) ),
		'swap'            => array( 'provider' => 'coach', 'providers' => 'coaches', 'visit' => 'session', 'visits' => 'sessions' ),
		'dashboard_label' => __( 'My kitchen table', 'ladlewise' ),
		'dashboard_tabs'  => array( 'habits', 'visits', 'messages', 'privacy', 'profile' ),
		'archive_title'   => __( 'Find a coach', 'ladlewise' ),
		'archive_intro'   => __( 'Start with the coach whose kitchen sounds most like yours.', 'ladlewise' ),
		'pages'           => array(
			'dashboard' => array( __( 'My kitchen table', 'ladlewise' ), '[crb_dashboard]', 'my-kitchen-table', __( 'Your habits, sessions and messages.', 'ladlewise' ) ),
			'desk'      => array( __( 'Coach desk', 'ladlewise' ), '[crb_desk]', 'coach-desk' ),
			'book'      => array( __( 'Book a session', 'ladlewise' ), '[crb_book]', 'book' ),
			'intake'    => array( __( 'Before we meet', 'ladlewise' ), '[crb_intake]', 'before-we-meet' ),
			'pricing'   => array( __( 'Prices', 'ladlewise' ), '[crb_pricing]', 'prices', __( 'The first chat with every coach is free.', 'ladlewise' ) ),
			'compare'   => array( __( 'Compare coaches', 'ladlewise' ), '[crb_compare]', 'compare', __( 'Two or three coaches, side by side.', 'ladlewise' ) ),
			'reviews'   => array( __( 'Reviews', 'ladlewise' ), '[crb_reviews]', 'reviews', __( 'From people who finished a session.', 'ladlewise' ) ),
			'resources' => array( __( 'Trusted reading', 'ladlewise' ), '[crb_resources]', 'trusted-reading', __( 'Health information from public organisations, and where to get help.', 'ladlewise' ) ),
			'apply'     => array( __( 'Coach with us', 'ladlewise' ), '[crb_apply]', 'coach-with-us', __( 'Tell us your qualification and where it is registered.', 'ladlewise' ) ),
		),
		'menu_primary'    => array( 'catalogue' => __( 'Coaches', 'ladlewise' ), 'pricing' => __( 'Prices', 'ladlewise' ), 'reviews' => __( 'Reviews', 'ladlewise' ), 'resources' => __( 'Trusted reading', 'ladlewise' ) ),
		'menu_footer'     => array( 'catalogue' => __( 'Coaches', 'ladlewise' ), 'compare' => __( 'Compare', 'ladlewise' ), 'pricing' => __( 'Prices', 'ladlewise' ), 'reviews' => __( 'Reviews', 'ladlewise' ), 'resources' => __( 'Trusted reading', 'ladlewise' ), 'apply' => __( 'Coach with us', 'ladlewise' ), 'blog' => __( 'Articles', 'ladlewise' ) ),
		'colours'         => array(
			'accent' => array( __( 'Buttons and links', 'ladlewise' ), '#7b1e4b' ),
			'carrot' => array( __( 'Carrot', 'ladlewise' ), '#f47b20' ),
			'leaf'   => array( __( 'Leaf', 'ladlewise' ), '#3f7d3a' ),
		),
		'photos'          => array(
			'market'   => array( 'market', __( 'Dozens of vegetables laid out on a dark table', 'ladlewise' ) ),
			'carrots'  => array( 'carrots', __( 'Carrots in a wooden crate', 'ladlewise' ) ),
			'greens'   => array( 'greens', __( 'Lettuce, courgettes and other greens', 'ladlewise' ) ),
			'berries'  => array( 'berries', __( 'Punnets of blueberries', 'ladlewise' ) ),
			'physalis' => array( 'physalis', __( 'Physalis fruit in a white bowl', 'ladlewise' ) ),
			'purple'   => array( 'purple', __( 'Bunches of purple carrots', 'ladlewise' ) ),
			'board'    => array( 'board', __( 'Crackers, leaves and dips on a marble table', 'ladlewise' ) ),
			'season'   => array( 'season', __( 'Someone sprinkling salt over a plate of pasta', 'ladlewise' ) ),
			'skillet'  => array( 'skillet', __( 'Fish and greens in a black skillet', 'ladlewise' ) ),
			'toast'    => array( 'toast', __( 'Toast with eggs and leaves on a wooden table', 'ladlewise' ) ),
		),
		'text'            => array(
			'hero_title'  => array( __( 'Headline', 'ladlewise' ), __( 'Fill your week, not a food diary', 'ladlewise' ) ),
			'hero_text'   => array( __( 'Introduction', 'ladlewise' ), __( 'Pick a few small habits. Each one fills a slice of your bowl. A coach helps you keep them.', 'ladlewise' ), true ),
			'never_title' => array( __( 'Promise heading', 'ladlewise' ), __( 'Things we will never ask you to do', 'ladlewise' ) ),
			'never'       => array( __( 'Promises, one per line', 'ladlewise' ), __( "Count calories\nStep on a scale\nPhotograph every meal\nCall a food bad\nStart again on Monday", 'ladlewise' ), true ),
			'table_title' => array( __( 'Portal heading', 'ladlewise' ), __( 'Everything on one kitchen table', 'ladlewise' ) ),
			'faq'         => array(
				__( 'Questions, one per line as: Question | Answer', 'ladlewise' ),
				__( "Is this a diet? | No. You and your coach choose small habits, such as eating breakfast sitting down. There is no meal plan to fail at.\nCan a coach treat a medical condition? | Coaches support everyday eating. If you have a condition, are pregnant or take medicines, talk to your doctor or a dietitian first.\nFood feels frightening or out of control. Is this for me? | You deserve proper care for that, and a habit tracker is not it. Please talk to a doctor or an eating disorder service first.\nWho sees my habits? | You and your coach. Nobody else.\nWhat happens if I miss a day? | Nothing. The circle stays empty and you carry on.", 'ladlewise' ),
				true,
			),
		),
	);
}

/** Logo: a ladle whose bowl is a smile. */
function cbt_mark() {
	return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="none" stroke="var(--accent)" stroke-width="5" stroke-linecap="round" d="M39 5c-6 0-7 4-7 9v14"/><path fill="var(--carrot)" d="M5 26h30a15 15 0 0 1-30 0z"/><path fill="var(--leaf)" d="M13 24c0-7 5-11 12-12 0 7-4 12-12 12z"/></svg>';
}

/** Cover for a listing without a photo: a bowl from above. */
function cbt_cover( $seed ) {
	$c = array( array( '#7b1e4b', '#f47b20' ), array( '#3f7d3a', '#ffd9b8' ), array( '#f47b20', '#7b1e4b' ), array( '#e9d3df', '#3f7d3a' ) );
	$c = $c[ $seed % 4 ];
	return '<svg viewBox="0 0 320 180" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="320" height="180" fill="' . $c[0] . '"/><circle cx="160" cy="90" r="74" fill="#fff"/><circle cx="160" cy="90" r="64" fill="' . $c[1] . '"/><path fill="' . $c[0] . '" transform="rotate(' . ( $seed % 360 ) . ' 160 90)" d="M160 90V26a64 64 0 0 1 60 42z"/></svg>';
}
