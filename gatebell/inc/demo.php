<?php
/**
 * Sample content for a new site. Replace it with your own.
 *
 * @package Gatebell
 */

defined( 'ABSPATH' ) || exit;

$cbt_week = array( 1 => '15:30-17:30', 2 => '15:30-17:30', 3 => '08:00-08:45, 15:30-18:30', 4 => '15:30-17:30', 5 => '15:30-16:30' );

return array(
	'teachers' => array(
		array( 'name' => 'Mrs Lindqvist', 'headline' => 'Year 4 and reading (sample profile)', 'bio' => 'Sample teacher. Replace this with a real member of staff.', 'rate' => 0, 'slot' => 10, 'hours' => $cbt_week ),
		array( 'name' => 'Mr Osei', 'headline' => 'Maths and science (sample profile)', 'bio' => 'Sample teacher. Replace this with a real member of staff.', 'rate' => 0, 'slot' => 10, 'hours' => $cbt_week ),
		array( 'name' => 'Ms Farrow', 'headline' => 'Music and clubs (sample profile)', 'bio' => 'Sample teacher. Replace this with a real member of staff.', 'rate' => 0, 'slot' => 15, 'hours' => $cbt_week ),
	),
	'courses'  => array(
		array(
			'title' => 'Year 4 reading', 'excerpt' => 'One chapter a night, a few questions, and a story of your own by the end of term.', 'subject' => 'English', 'price' => 0, 'level' => 'beginner',
			'outcomes' => array( 'Read a chapter book from start to finish', 'Guess what a new word means from the words around it', 'Write a short story with a turning point' ),
			'faq'      => array( 'What if we miss a night? | Carry on from where you are. The class page always shows the next lesson.', 'Can I read to my child instead? | Yes. Listening counts, and so does taking turns.' ),
			'lessons'  => array(
				array( 'title' => 'Guess before you look it up', 'minutes' => 10, 'text' => array( 'When you meet a word you do not know, read to the end of the sentence. What would make sense there?', '"The fox slunk away, close to the ground, hoping no one had seen." You may not know "slunk", but you can tell the fox is moving quietly and does not want to be noticed.', 'Tonight, find one new word. Write your guess first, then check it.' ) ),
				array( 'title' => 'Turn a story around', 'minutes' => 20, 'type' => 'assignment', 'text' => array( 'Most good stories have a moment when everything changes. A door opens. A letter arrives. Someone tells the truth.', 'Write a story of about ten sentences with one moment like that. Hand it in here. You can type it, or ask a grown-up to help.' ) ),
				array( 'title' => 'Five-minute quiz', 'minutes' => 5, 'quiz' => array(
					array( 'You meet a word you do not know. What do you do first?', array( 'Read to the end of the sentence', 'Stop reading', 'Skip the page' ), 0, 'The rest of the sentence is full of clues.' ),
					array( '"Ravi trudged up the hill, his boots heavy with mud." How is Ravi moving?', array( 'Slowly, and it is hard work', 'Very fast', 'He is dancing' ), 0, 'Heavy boots and a hill tell you it is slow and tiring.' ),
				) ),
			),
		),
		array(
			'title' => 'Year 5 maths', 'teacher' => 1, 'excerpt' => 'Fractions you can see, times tables that stick, and a puzzle every Friday.', 'subject' => 'Maths', 'price' => 0, 'level' => 'intermediate',
			'outcomes' => array( 'Compare fractions with a picture', 'Find equal fractions', 'Explain how you got an answer' ),
			'lessons'  => array(
				array( 'title' => 'Which slice is bigger?', 'minutes' => 10, 'text' => array( 'Cut one pizza into 3 equal slices and another into 4. Which slice would you choose? The more slices you cut, the smaller each one gets. So 1/3 is bigger than 1/4.', 'Draw two bars of the same length. Split one into thirds and one into quarters, and colour one part of each. Now you can see it.' ) ),
				array( 'title' => 'Same amount, new name', 'minutes' => 10, 'text' => array( 'Fold a strip of paper in half and colour one half. Fold it again. Now 2 of the 4 parts are coloured. 1/2 and 2/4 are the same amount.', 'Multiply the top and bottom by the same number and the amount does not change.' ) ),
				array( 'title' => 'Friday puzzle', 'minutes' => 5, 'quiz' => array(
					array( 'Which is bigger?', array( '1/3', '1/4', 'They are the same' ), 0, 'Three slices of a pizza are each bigger than four slices of the same pizza.' ),
					array( 'Which one is equal to 1/2?', array( '3/6', '2/3', '1/4' ), 0, 'Multiply the top and bottom of 1/2 by 3 and you get 3/6.' ),
				) ),
			),
		),
		array(
			'title' => 'Phonics at home, for parents', 'excerpt' => 'How letter sounds work and what to do when your child is stuck on a word.', 'subject' => 'For families', 'price' => 0, 'level' => 'beginner',
			'outcomes' => array( 'Say letter sounds the way school does', 'Help without giving the answer', 'Keep practice short and happy' ),
			'lessons'  => array(
				array( 'title' => 'Sounds, not letter names', 'minutes' => 6, 'text' => array( 'Children learn the sound a letter makes before its name. Say "mmm", not "em" or "muh". Clean sounds are easier to join: c, a, t.', 'Some sounds use two letters, such as sh, ch and ai. Point to both letters together and say one sound.' ) ),
				array( 'title' => 'When they get stuck', 'minutes' => 5, 'text' => array( 'Count to five before you help. Many children get there on their own.', 'Then point under the word and ask for the first sound. If it is still hard, say the word, let them repeat it, and carry on. Ten happy minutes beat thirty tired ones.' ) ),
				array( 'title' => 'Quick check', 'minutes' => 2, 'quiz' => array(
					array( 'Your child is stuck. What comes first?', array( 'Wait five seconds', 'Say the word', 'Close the book' ), 0, 'A short wait gives them the chance to work it out.' ),
				) ),
			),
		),
		array(
			'title' => 'Science club', 'teacher' => 1, 'excerpt' => 'Kitchen-table experiments with a grown-up nearby. Wednesdays after school.', 'subject' => 'Clubs', 'price' => 25, 'level' => 'beginner',
			'outcomes' => array( 'Plan a fair test', 'Write down what really happened', 'Ask a better question next time' ),
			'lessons'  => array(
				array( 'title' => 'Change one thing', 'minutes' => 15, 'text' => array( 'In a fair test you change one thing and keep everything else the same. If you change two, you will not know which one mattered.', 'Try this with a grown-up: put the same amount of water in three cups. Leave one on a windowsill, one in a cupboard and one in the fridge. Which loses the most water by Friday?' ) ),
				array( 'title' => 'Quick check', 'minutes' => 3, 'quiz' => array(
					array( 'How many things do you change in a fair test?', array( 'One', 'Two', 'As many as you like' ), 0, 'Changing one thing lets you see what it does.' ),
				) ),
			),
		),
		array(
			'title' => 'Choir', 'teacher' => 2, 'excerpt' => 'Everyone can join. No auditions, lots of rounds, and one concert a term.', 'subject' => 'Clubs', 'price' => 25, 'level' => 'beginner',
			'outcomes' => array( 'Warm up your voice safely', 'Sing in a round', 'Stand on a stage with friends' ),
			'lessons'  => array(
				array( 'title' => 'Warm up like a siren', 'minutes' => 6, 'text' => array( 'Stand tall with loose knees. Breathe in as if you are smelling a flower.', 'Hum low, then slide up and down like a slow siren. Stop if your throat feels scratchy, and have some water.' ) ),
				array( 'title' => 'Quick check', 'minutes' => 2, 'quiz' => array(
					array( 'Your throat feels scratchy. What do you do?', array( 'Stop and drink some water', 'Sing louder', 'Whisper loudly' ), 0, 'A scratchy throat is asking for a rest.' ),
				) ),
			),
		),
		array(
			'title' => 'Coding club', 'teacher' => 2, 'excerpt' => 'Make a cat dance, then make a game. No computer needed for week one.', 'subject' => 'Clubs', 'price' => 30, 'level' => 'beginner',
			'outcomes' => array( 'Give exact instructions', 'Use a loop', 'Find and fix a bug' ),
			'lessons'  => array(
				array( 'title' => 'Program a grown-up', 'minutes' => 12, 'text' => array( 'Write instructions for making a jam sandwich. Ask a grown-up to do exactly what you wrote, and nothing else.', 'Did they put the jam on the outside of the jar? Computers are like that too. Fix your instructions and try again. That is called debugging.' ) ),
				array( 'title' => 'Quick check', 'minutes' => 2, 'quiz' => array(
					array( 'What is debugging?', array( 'Finding and fixing mistakes', 'Drawing insects', 'Turning the computer off' ), 0, 'Every programmer does it, every day.' ),
				) ),
			),
		),
	),
	'plans'    => array(
		array( 'title' => 'Family account', 'text' => 'For every family at the school.', 'price' => 0, 'days' => 3650, 'period' => '', 'perks' => array( 'Notices and permission slips', 'Attendance', 'Messages to teachers', 'All classes' ) ),
		array( 'title' => 'Clubs pass, one year', 'text' => 'Every club, all three terms.', 'price' => 150, 'days' => 365, 'period' => 'for 12 months', 'best' => true, 'perks' => array( 'Science, choir and coding clubs', 'Any club we add this year' ) ),
		array( 'title' => 'Clubs pass, one term', 'text' => 'Try them all this term.', 'price' => 60, 'days' => 120, 'period' => 'for one term', 'perks' => array( 'Science, choir and coding clubs' ) ),
	),
	'notices'  => array(
		array( 'title' => 'Winter coats, please', 'text' => 'Break time is outside unless it is raining hard. Please send a coat with a name in it. Lost property is by the office.', 'reply' => 'read' ),
		array( 'title' => 'Museum trip for Year 4', 'text' => 'We leave at 9:00 and are back by 15:00. Children need a packed lunch and comfortable shoes. Please tell us if your child can come.', 'reply' => 'permission', 'class' => 0 ),
		array( 'title' => 'New drop-off gate', 'text' => 'From Monday the north gate opens at 8:15. The south gate stays closed while the path is mended.', 'reply' => 'read' ),
		array( 'title' => 'Reading volunteers wanted', 'text' => 'Could you spare half an hour a week to listen to children read? Leave your name at the office.', 'reply' => '' ),
	),
	'events'   => array(
		array( 'title' => 'Parents\' evening', 'text' => '16:00 to 19:00. Book a time on the Meet a teacher page.', 'in' => 9 ),
		array( 'title' => 'Choir concert', 'text' => '18:00 in the hall. Everyone welcome.', 'in' => 16 ),
		array( 'title' => 'Non-uniform day', 'text' => 'Wear something green.', 'in' => 23 ),
		array( 'title' => 'School closed for staff training', 'text' => 'No breakfast club either.', 'in' => 31 ),
	),
);
