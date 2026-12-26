<?php
/** Sample classes and experts. Everyone here is invented; replace them with the people who teach for you. */
defined( 'ABSPATH' ) || exit;

add_filter( 'lce_demo', function () {
	$at  = function ( $days, $time ) {
		return wp_date( 'Y-m-d', time() + $days * DAY_IN_SECONDS ) . ' ' . $time;
	};
	$who = function ( $t, $s, $known, $tag, $about, $slots, $price ) {
		return array( 'title' => $t, 'subject' => $s, 'about' => '<p>' . $about . '</p>', 'meta' => array( 'known' => $known, 'tagline' => $tag, 'slots' => $slots, 'mins' => 45, 'session_price' => $price, 'meet' => 'https://example.com/meeting' ) );
	};
	$prov = array(
		'odile' => $who( 'Odile (sample)', 'Pastry', 'Forty years of croissants', 'Pastry chef, early riser, strong opinions on butter', 'Ran a small bakery on a steep street. Teaches slowly, repeats herself on purpose, and will ask what your kitchen smells like.', "Tue 09:00, 10:00\nThu 09:00", 60 ),
		'teo'   => $who( 'Teo (sample)', 'Photography', 'Portraits by window light', 'Photographer who owns one lens', 'Has photographed fishermen, ministers and a great many brides, nearly all of them next to a window.', "Mon 15:00, 16:00\nFri 15:00", 55 ),
		'nkem'  => $who( 'Nkem (sample)', 'Speaking', 'Speeches without slides', 'Speechwriter and former shy person', 'Wrote speeches for other people for twenty years, then started giving them. Believes the pause does most of the work.', "Wed 17:00, 18:00\nSat 11:00", 70 ),
		'ruth'  => $who( 'Ruth (sample)', 'Violin', 'Practice that isn’t punishment', 'Orchestral violinist, second desk', 'Played second violin for three decades and loved it. Teaches people who gave up at twelve.', "Mon 10:00\nWed 10:00, 11:00", 50 ),
		'ivo'   => $who( 'Ivo (sample)', 'Writing', 'Short stories, long walks', 'Writer who cuts more than he keeps', 'Four thin books and one enormous drawer of rejected pages, which he’ll show you.', "Tue 19:00\nThu 19:00, 20:00", 45 ),
	);
	$c   = array();
	$add = function ( $t, $x, $about, $s, $for, $p, $price, $dur, $h, $live, $out, $need, $rows ) use ( &$c ) {
		$c[] = array( 'title' => $t, 'excerpt' => $x, 'about' => '<p>' . $about . '</p>', 'subject' => $s, 'level' => $for, 'place' => 'English', 'provider' => $p, 'meta' => array( 'price' => $price, 'duration' => $dur, 'hours' => $h, 'format' => 'Online', 'award' => 'Certificate of completion', 'live' => $live, 'live_link' => 'https://example.com/live', 'outcomes' => $out, 'requirements' => $need ), 'lessons' => array_map( function ( $r, $i ) {
			return array( 'section' => $r[0], 'title' => $r[1], 'type' => $r[2], 'mins' => $r[3], 'preview' => $i ? '0' : '1' );
		}, $rows, array_keys( $rows ) ) );
	};
	$add( 'Butter, folded twice', 'Laminated dough from a pastry chef who’s made it every morning for forty years.', 'You’ll make one batch over a weekend. Odile talks through what your hands should feel at each stage, and what to do when the butter breaks, because it will.', 'Pastry', 'Home bakers', 'odile', 45, '2 evenings', 4, $at( 9, '18:00' ) . ' | Bring your broken dough', "Tell by touch when dough is ready\nFold without tearing\nRescue butter that’s gone too warm", "A rolling pin and a cold kitchen", array( array( 'Dough', 'Cold hands, slow start', 'video', 18 ), array( 'Dough', 'The first fold', 'video', 22 ), array( 'Bake', 'Colour is flavour', 'video', 16 ), array( 'Bake', 'Send me your layers', 'assignment', 30 ) ) );
	$add( 'One window, one face', 'Portraits with no lights, no assistant and no excuses.', 'Teo photographs the same person at the same window five times across a day, and explains every small move.', 'Photography', 'Anyone with a camera', 'teo', 39, '1 evening', 3, $at( 16, '19:30' ) . ' | We look at your portraits', "See where light is coming from\nPut a nervous person at ease\nPick the one frame out of fifty", "Any camera, including your phone", array( array( 'Light', 'Walk round the room first', 'video', 15 ), array( 'Light', 'Morning, noon, dusk', 'video', 20 ), array( 'People', 'What to say while you shoot', 'text', 10 ), array( 'People', 'Choose one', 'quiz', 6 ) ) );
	$add( 'Speak without slides', 'Structure, silence and one story you can tell anywhere.', 'By the end you’ll have a five-minute talk that needs nothing but you.', 'Speaking', 'Anyone who presents', 'nkem', 49, '3 evenings', 5, $at( 23, '18:30' ) . ' | Three brave volunteers', "Open without thanking anybody\nUse a pause on purpose\nBuild a talk around one story", "Somewhere you can talk out loud", array( array( 'Shape', 'Begin in the middle', 'video', 17 ), array( 'Shape', 'One story, three beats', 'text', 14 ), array( 'Sound', 'The pause', 'video', 12 ), array( 'Sound', 'Record two minutes', 'assignment', 20 ) ) );
	$add( 'Practise like a grown-up', 'Fifteen good minutes a day on the violin, for people who come back to it.', 'No scales for the sake of scales. Ruth gives you a routine that gets music back under your fingers.', 'Violin', 'Returning players', 'ruth', 42, '4 weeks', 8, $at( 30, '17:00' ) . ' | Slow practice, together', "Plan a fifteen-minute practice\nFix one bar at a time\nPlay for a friend without apologising", "A violin in playing order", array( array( 'Begin', 'Tune, breathe, one long note', 'video', 11 ), array( 'Begin', 'The one-bar rule', 'video', 14 ), array( 'Grow', 'A month on one page', 'text', 9 ) ) );
	$add( 'Cut the first page', 'How a short story gets good: by losing the part you worked hardest on.', 'Ivo edits one of his own failed stories in front of you, sentence by sentence.', 'Writing', 'People with a draft', 'ivo', 35, '2 evenings', 4, $at( 37, '20:00' ) . ' | Your first lines, read aloud', "Find where your story starts\nCut a third without losing anything\nEnd before the end", "One finished draft of any length", array( array( 'Cut', 'Where does it start?', 'video', 16 ), array( 'Cut', 'Kill the weather', 'text', 12 ), array( 'Keep', 'Spot the living sentence', 'quiz', 8 ), array( 'Keep', 'Send me page one', 'assignment', 25 ) ) );
	$c[] = array(
		'title' => 'Reach the back row', 'excerpt' => 'A free half hour on being heard, for anyone who’s ever been told to speak up.', 'about' => '<p>See how a class works before you buy one. Two chapters to read, a short quiz, and a small job to send in.</p>', 'subject' => 'Speaking', 'level' => 'Everyone', 'place' => 'English', 'provider' => 'nkem',
		'meta' => array( 'price' => 0, 'duration' => 'Half an hour', 'hours' => 1, 'format' => 'Online', 'award' => 'Certificate of completion', 'outcomes' => "Be heard without shouting\nSlow down when nerves speed you up" ),
		'lessons' => array(
			array( 'section' => 'Act one', 'title' => 'Talk to the clock at the back', 'mins' => 6, 'preview' => '1', 'text' => '<p>Most people who can’t be heard aren’t too quiet. They’re talking to the front row.</p><p>Stand up. Pick something at the far end of the room, a clock or a door handle. Say good morning to it. Now say good morning to your own shoes. Hear the difference? You didn’t shout. You aimed.</p><h2>Try it</h2><ol><li>Read one paragraph aloud to your shoes.</li><li>Read it again to the far wall.</li><li>Read it a third time to the wall, but quieter. Keep aiming.</li></ol><p>That third one is the voice you want.</p>' ),
			array( 'section' => 'Act one', 'title' => 'Full stops are free', 'mins' => 5, 'text' => '<p>Nerves make us join sentences together. The cure is dull and it works: stop at every full stop, close your mouth, and breathe in through your nose.</p><p>It’ll feel like an age. To the audience it feels like confidence.</p>' ),
			array( 'section' => 'Act two', 'title' => 'Quick check', 'type' => 'quiz', 'mins' => 3, 'text' => '', 'quiz' => array(
				array( 'q' => 'People at the back can’t hear you. What do you change first?', 'options' => array( 'Shout', 'Where you’re aiming your voice', 'Stand closer to the microphone and whisper' ), 'answer' => array( 1 ), 'explain' => 'Aim at the far wall and your voice follows.' ),
				array( 'q' => 'You notice you’re rushing. What helps?', 'options' => array( 'Stop at the full stop and breathe', 'Skip a paragraph', 'Apologise' ), 'answer' => array( 0 ), 'explain' => 'One closed-mouth breath resets your speed.' ),
			) ),
			array( 'section' => 'Act two', 'title' => 'Thirty seconds to the wall', 'type' => 'assignment', 'mins' => 10, 'text' => '<p>Record thirty seconds of yourself talking to the far wall about something you had for breakfast. Listen back once. Then write down one thing you liked and one you’d change.</p>' ),
		),
	);
	return array(
		'providers' => $prov,
		'courses'   => $c,
		'posts'     => array(
			array( 'How to get the most from an online masterclass', 'Watch once with your hands free, then again with them full.', '<p>It’s easy to watch a masterclass the way you watch a film, and to remember about as much.</p><h2>Watch it through once</h2><p>No notes. You’re looking for the moment that surprises you.</p><h2>Then do one thing</h2><p>Pick the smallest thing the expert did that you’ve never tried. Do it the same day, badly.</p><h2>Watch again with a question</h2><p>Now you’ll notice what you missed, because your hands know why it matters.</p><h2>Ask</h2><p>Be specific. “How do I get better?” gets a shrug. “Why did you wait before the second fold?” gets a proper answer.</p>' ),
			array( 'Masterclass or course: which should you buy first?', 'If you can’t yet do it badly, take a course. If you can, watch a master.', '<p>A masterclass assumes you can already have a go. It shows you how somebody good makes decisions. If you’ve never held a camera, start with a course that covers the buttons.</p><p>Once you can do the thing badly, a masterclass is the quickest way to find out what “good” looks like from the inside.</p>' ),
		),
	);
} );
