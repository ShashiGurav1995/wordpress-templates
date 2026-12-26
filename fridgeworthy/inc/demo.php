<?php
/** Sample projects, briefs and mentors. Everyone here is invented; replace them as real students join. */
defined( 'ABSPATH' ) || exit;

add_filter( 'lce_demo', function () {
	$who = function ( $t, $s, $tag, $about, $slots, $price ) {
		return array( 'title' => $t, 'subject' => $s, 'about' => '<p>' . $about . '</p>', 'meta' => array( 'tagline' => $tag, 'slots' => $slots, 'mins' => 20, 'session_price' => $price, 'meet' => 'https://example.com/meeting' ) );
	};
	$prov = array(
		'make' => $who( 'Sample mentor: making', 'Making', 'Builds props for theatre', 'If it has to stand up for two hours and look like marble, I’ve made it from foam. Bring photos of what’s wobbling.', "Tue 17:00, 17:30\nSat 10:00, 10:30", 0 ),
		'code' => $who( 'Sample mentor: games and code', 'Code', 'Makes small games', 'We’ll look at one bug or one idea. You’ll do the typing.', "Wed 17:00, 17:30\nSun 15:00", 10 ),
		'tell' => $who( 'Sample mentor: comics and stories', 'Comics', 'Draws a weekly strip', 'Stuck on an ending? Everyone is. Let’s find it.', "Mon 18:00\nThu 18:00, 18:30", 8 ),
	);
	$c   = array();
	$add = function ( $t, $x, $about, $s, $lvl, $time, $p, $price, $out, $need, $rows ) use ( &$c ) {
		$c[] = array( 'title' => $t, 'excerpt' => $x, 'about' => '<p>' . $about . '</p>', 'subject' => $s, 'level' => $lvl, 'place' => $time, 'provider' => $p, 'meta' => array( 'price' => $price, 'hours' => 4, 'format' => 'Online', 'award' => 'A place on the door', 'outcomes' => $out, 'requirements' => $need ), 'lessons' => array_map( function ( $r ) {
			return array( 'section' => $r[0], 'title' => $r[1], 'type' => $r[2], 'mins' => $r[3] );
		}, $rows ) );
	};
	$add( 'Cardboard arcade', 'Build a game people can play with their hands. No screens.', 'Invent a game with one clear way to win, then watch three people play it and fix what confuses them.', 'Making', 'Medium', 'A weekend', 'make', 6, "Make a game that works without you explaining it\nTest it on three people\nFix the first thing that breaks", "Boxes, tape, a marble or two", array( array( 'Plan', 'One rule, one way to win', 'text', 10 ), array( 'Build', 'Cardboard that holds weight', 'video', 14 ), array( 'Test', 'Say nothing and watch', 'text', 8 ), array( 'Test', 'Show us version two', 'assignment', 30 ) ) );
	$add( 'A game in one screen', 'One room, one character, one problem. Finish it.', 'Most first games never get finished because they’re too big. This one can’t be.', 'Code', 'Medium', 'Two weeks', 'code', 9, "Finish a game that fits on one screen\nMake it fun before you make it pretty\nLet someone else break it", "A computer and any free game maker", array( array( 'Small', 'Cut it until it’s possible', 'text', 9 ), array( 'Play', 'Move, jump, lose', 'video', 20 ), array( 'Play', 'Bug or feature?', 'quiz', 5 ) ) );
	$add( 'Six panels, no words', 'Tell a whole story without writing any of it.', 'Faces, hands and what’s left out do all the work.', 'Comics', 'Easy', 'One evening', 'tell', 4, "Tell a story without a single word\nShow feelings with hands and shoulders", "Paper and a pen you can’t rub out", array( array( 'Look', 'What changes between panels?', 'video', 9 ), array( 'Draw', 'Stick people are fine', 'text', 6 ), array( 'Draw', 'Post your six', 'assignment', 25 ) ) );
	$add( 'Measure something nobody measures', 'Find a tiny question near you and answer it with numbers.', 'How many people hold the door? Which stair creaks most? Pick one, collect data for a week, and draw what you found.', 'Science', 'Medium', 'One week', 'make', 5, "Answer a tiny question with real numbers\nDraw a graph a stranger understands\nSay what you still don’t know", "A notebook and curiosity", array( array( 'Ask', 'Questions small enough to answer', 'text', 8 ), array( 'Count', 'Fair counting', 'quiz', 6 ), array( 'Show', 'Your graph, explained', 'assignment', 20 ) ) );
	$add( 'Clay in motion', 'Ten seconds of stop-motion with clay, a phone and a lot of patience.', 'Ten seconds is about a hundred and twenty photos. You’ll learn to plan before you press.', 'Film', 'Hard', 'A weekend', 'tell', 8, "Animate ten seconds that make someone smile\nKeep a camera perfectly still\nAdd sound that does half the job", "A phone, clay, a lamp", array( array( 'Plan', 'Draw it first', 'text', 9 ), array( 'Shoot', 'Nothing moves but the clay', 'video', 13 ), array( 'Shoot', 'Post your film', 'assignment', 60 ) ) );
	$c[] = array(
		'title' => 'Your first wonky thing', 'excerpt' => 'A free brief for beginners: make something in an hour, then share it before you’re ready.', 'about' => '<p>The hardest part is showing it. So we’ll make something small, quickly, and put it up while it’s still wonky.</p>', 'subject' => 'Making', 'level' => 'Easy', 'place' => 'One evening', 'provider' => 'make',
		'meta' => array( 'price' => 0, 'hours' => 1, 'format' => 'Online', 'award' => 'A place on the door', 'outcomes' => "Finish something in one hour\nWrite about what went wrong\nShare before you feel ready", 'requirements' => 'Whatever is on the table' ),
		'lessons' => array(
			array( 'section' => 'Make', 'title' => 'Sixty minutes, three materials', 'mins' => 5, 'preview' => '1', 'text' => '<p>Look at the table in front of you. Pick three things. That’s your whole kit.</p><h2>The job</h2><p>Make something that solves a problem smaller than your hand. A stand for a phone. A house for a snail. A flag for your desk.</p><h2>The rule</h2><p>Set a timer for an hour. When it rings, stop, even if it’s falling over. Especially if it’s falling over.</p>' ),
			array( 'section' => 'Share', 'title' => 'Write the interesting part', 'mins' => 5, 'text' => '<p>Nobody needs “I made a phone stand”. They can see that. Tell them what they can’t see.</p><ul><li>What did you try first?</li><li>When did it go wrong?</li><li>What would you do with another hour?</li></ul><p>Three honest sentences are plenty.</p>' ),
			array( 'section' => 'Share', 'title' => 'Good comment, bad comment', 'type' => 'quiz', 'mins' => 3, 'text' => '', 'quiz' => array(
				array( 'q' => 'Which comment helps most?', 'options' => array( '“Nice!”', '“I like how the roof opens. How did you hinge it?”', '“Mine’s better.”' ), 'answer' => array( 1 ), 'explain' => 'It names one thing and asks a real question.' ),
				array( 'q' => 'Before you share, what should you leave out?', 'options' => array( 'Your full name and school', 'What went wrong', 'Your address', 'The materials' ), 'answer' => array( 0, 2 ), 'explain' => 'Keep private details private. Mistakes are welcome.' ),
			) ),
			array( 'section' => 'Share', 'title' => 'Tell us before you post it', 'type' => 'assignment', 'mins' => 10, 'text' => '<p>Send your three sentences here first. Then press “Share what you made” on the brief’s page.</p>' ),
		),
	);
	$pj = function ( $t, $x, $about, $s, $who, $with, $art, $brief = '' ) {
		return array( 'title' => $t, 'excerpt' => $x, 'about' => '<p>' . implode( '</p><p>', $about ) . '</p>', 'subject' => $s, 'brief' => $brief, 'meta' => array( 'maker' => $who . ' (sample)', 'made_with' => $with, 'art' => $art ) );
	};
	return array(
		'providers' => $prov,
		'courses'   => $c,
		'projects'  => array(
			$pj( 'Marble Mayhem arcade', 'A cardboard arcade machine that takes buttons instead of coins.', array( 'The first version had no slope, so the marble just sat there looking at me. I put a dictionary under the back legs and it worked, which is how I learned about gradients.', 'My brother found a way to cheat in four minutes. Version three has a lid.' ), 'Making', 'Priya', 'Two boxes, tape, a dictionary', 'arcade', 'Cardboard arcade' ),
			$pj( 'Forest in a jar', 'A sealed jar garden that’s been watering itself since spring.', array( 'I killed two of these before this one. Too much water both times. The trick was a layer of stones at the bottom and then leaving it alone, which is harder than it sounds.', 'I drew the inside of the glass every Sunday to see what changed.' ), 'Science', 'Tomasz', 'A jar, moss, stones', 'jar', 'Measure something nobody measures' ),
			$pj( 'Pigeon Has a Job', 'A three-panel comic about ambition.', array( 'I wanted to draw an eagle but it kept coming out as a pigeon. So now it’s about a pigeon.', 'Panel three took eleven goes because hands are impossible and so are wings.' ), 'Comics', 'Leila', 'Pen, coloured pencils', 'comic', 'Six panels, no words' ),
			$pj( 'Solar biscuit oven', 'It baked two biscuits in a pizza box, on the second sunny day.', array( 'The first day was cloudy and I made warm dough. On the second I lined the lid with foil and turned it every ten minutes to face the sun.', 'They were a bit pale. We ate them anyway.' ), 'Science', 'Sam', 'Pizza box, foil, cling film', 'oven' ),
			$pj( 'Midnight fox', 'Nine seconds of a clay fox deciding whether to cross the road.', array( 'A hundred and eight photos. I bumped the table at photo sixty and had to start again, so if the fox looks tired, he is.', 'The traffic noise is my mum’s hairdryer.' ), 'Film', 'Noor', 'Clay, phone, desk lamp', 'fox', 'Clay in motion' ),
			$pj( 'The marble staircase', 'Four ramps, one tub, and a lot of noise at breakfast.', array( 'It only works on carpet. On tiles the whole thing slides away from the wall, so I’m calling the carpet a design decision.' ), 'Making', 'Ben', 'Drainpipe offcuts, wood glue', 'marble' ),
			$pj( 'A year of weather, knitted', 'One row a day, coloured by temperature.', array( 'Blue is under five degrees and red is over twenty-five. You can see the week in June when I forgot and had to look it up.', 'It’s too long to wear.' ), 'Textiles', 'Ingrid', 'Wool, needles, a thermometer', 'scarf', 'Measure something nobody measures' ),
			$pj( 'Square Goes Home', 'A one-screen game where you’re a square and it’s late.', array( 'You can only jump three times. I added that because I couldn’t work out how to stop people jumping forever, and it turned out to be the whole game.' ), 'Code', 'Kofi', 'A free game maker', 'game', 'A game in one screen' ),
		),
		'posts'     => array(
			array( 'How to write about a project you made', 'Skip the summary. Tell people what surprised you.', '<p>Most project write-ups say what the thing is. The picture already does that.</p><h2>Start with the trouble</h2><p>“The marble just sat there” makes people read on. “This is my marble run” doesn’t.</p><h2>Name one decision</h2><p>Why cardboard and not wood? Why three jumps and not four? One real reason tells people how you think.</p><h2>End with what’s next</h2><p>If you had another weekend, what would you change? That’s the line teachers and admissions tutors remember.</p>' ),
			array( 'Running a class project showcase that isn’t a competition', 'Swap prizes for questions, and let unfinished work in.', '<p>Prizes make a few students proud and a lot of them careful. If you want people to try things, ask for something else.</p><ul><li>Give each visitor three slips of paper and ask them to leave a question, not a score.</li><li>Put half-finished work on the same wall as finished work.</li><li>Ask everyone to write one sentence about what went wrong.</li></ul>' ),
		),
	);
} );
