<?php
/**
 * Sample content for a new school. Replace it with your own.
 *
 * @package Hourloom
 */

defined( 'ABSPATH' ) || exit;

$cbt_hours = array( 1 => '10:00-12:00, 15:00-20:00', 2 => '10:00-12:00, 15:00-20:00', 3 => '15:00-20:00', 4 => '10:00-12:00, 15:00-20:00', 5 => '10:00-14:00', 6 => '09:00-13:00' );
$cbt_bio   = 'Sample tutor. Replace this with a real person and how they teach.';
$cbt_quiz  = function ( $q, $options, $why ) {
	return array( 'title' => 'Quick check', 'minutes' => 3, 'quiz' => array( array( $q, $options, 0, $why ) ) );
};

return array(
	'teachers' => array(
		array( 'name' => 'Nadia Petrov', 'headline' => 'Piano and listening (sample profile)', 'bio' => $cbt_bio, 'rate' => 38, 'slot' => 30, 'pay' => 30, 'hours' => $cbt_hours ),
		array( 'name' => 'Arjun Kapoor', 'headline' => 'Maths for people who left it behind (sample profile)', 'bio' => $cbt_bio, 'rate' => 32, 'slot' => 45, 'pay' => 28, 'hours' => $cbt_hours ),
		array( 'name' => 'Grace Oyelaran', 'headline' => 'Reading and writing (sample profile)', 'bio' => $cbt_bio, 'rate' => 30, 'slot' => 30, 'pay' => 28, 'hours' => $cbt_hours ),
		array( 'name' => 'Luca Bianchi', 'headline' => 'Photography and cooking (sample profile)', 'bio' => $cbt_bio, 'rate' => 35, 'slot' => 60, 'pay' => 30, 'hours' => $cbt_hours ),
	),
	'courses'  => array(
		array(
			'title' => 'Piano from the first note', 'photo' => array( 'piano-room', 'Upright piano beside a leather chair and tall plants' ), 'teacher' => 0, 'excerpt' => 'Two hands, simple chords, and a whole song by week eight.', 'subject' => 'Music', 'price' => 60, 'level' => 'beginner',
			'outcomes' => array( 'Find any note without counting up from C', 'Play a steady left hand under a melody', 'Practise ten minutes a day and hear the difference' ),
			'lessons'  => array(
				array( 'title' => 'Find C, find everything', 'minutes' => 8, 'text' => array( 'Look at the black keys. They come in groups of two and three. The white key just to the left of any group of two is C.', 'Find every C on your keyboard. Then find every F, which sits just to the left of each group of three.', 'With those two landmarks you never have to count along from the bottom again.' ) ),
				array( 'title' => 'Three chords, many songs', 'minutes' => 12, 'text' => array( 'Play C, E and G together. That is C major. Move the same shape so it starts on F, then on G.', 'Those three chords, C, F and G, sit under a very large number of songs. Play each one four times, slowly, and listen for the feeling of coming home when you return to C.' ) ),
				array( 'title' => 'Record thirty seconds', 'type' => 'assignment', 'minutes' => 15, 'text' => array( 'Record yourself playing C, F, G and C again, four beats each. Paste a link to the recording, and write one sentence about what you noticed when you listened back.' ) ),
				$cbt_quiz( 'Where is C on the keyboard?', array( 'Just left of a group of two black keys', 'Just left of a group of three black keys', 'Between two black keys' ), 'Groups of two mark C. Groups of three mark F.' ),
			),
		),
		array(
			'title' => 'Maths without the panic', 'photo' => array( 'notes', 'Someone highlighting notes in an open notebook' ), 'teacher' => 1, 'excerpt' => 'Fractions, percentages and algebra, starting from where you stopped.', 'subject' => 'Maths', 'price' => 45, 'level' => 'beginner',
			'outcomes' => array( 'Work out percentages in your head', 'Read an equation as a sentence', 'Check your own answers' ),
			'lessons'  => array(
				array( 'title' => 'Ten percent does most of the work', 'minutes' => 7, 'text' => array( 'To find 10 percent of a number, divide it by ten. Ten percent of 80 is 8.', 'Now build others from it. 20 percent is two lots of 8, which is 16. 5 percent is half of 8, which is 4. So 15 percent is 8 plus 4, which is 12.' ) ),
				array( 'title' => 'What the equals sign means', 'minutes' => 9, 'text' => array( 'An equals sign is a balance, not an instruction. In x + 5 = 12, both sides weigh the same.', 'Take 5 from each side and it still balances: x = 7. Put 7 back in the first line to check. 7 + 5 is 12.' ) ),
				$cbt_quiz( 'What is 15 percent of 80?', array( '12', '15', '8' ), 'Ten percent is 8 and five percent is 4. Together that is 12.' ),
			),
		),
		array(
			'title' => 'Slow reading club', 'photo' => array( 'library', 'Bronze bust in front of a long library reading room' ), 'teacher' => 2, 'excerpt' => 'One short book a month, read properly, talked about kindly.', 'subject' => 'Reading', 'price' => 0, 'level' => 'beginner',
			'outcomes' => array( 'Finish a book again', 'Mark a page so you can find the thought later', 'Disagree with a book out loud' ),
			'lessons'  => array(
				array( 'title' => 'Read with a pencil', 'minutes' => 6, 'text' => array( 'Put a small line beside anything that stops you, even if you cannot say why. Do not write notes yet.', 'At the end of the chapter, go back to your lines. Choose one and write a single sentence about it. That sentence is what you bring to the club.' ) ),
				array( 'title' => 'Three questions for any chapter', 'minutes' => 6, 'text' => array( 'What changed? Who wanted something? What did the writer leave out?', 'You will not always have an answer. A question you cannot answer is usually the best one to bring.' ) ),
				$cbt_quiz( 'What do you bring to the club?', array( 'One sentence about one marked line', 'A summary of every chapter', 'Nothing, just turn up having read reviews' ), 'One honest sentence starts a better conversation than a summary.' ),
			),
		),
		array(
			'title' => 'See before you shoot', 'photo' => array( 'camera', 'An old film camera with pink flowers behind it' ), 'teacher' => 3, 'excerpt' => 'Photography with whatever camera is in your pocket.', 'subject' => 'Photography', 'price' => 40, 'level' => 'beginner',
			'outcomes' => array( 'Use window light on a face', 'Choose what to leave out of the frame', 'Edit ten photos down to one' ),
			'lessons'  => array(
				array( 'title' => 'Turn towards the window', 'minutes' => 8, 'text' => array( 'Stand someone beside a window and turn off the lamps. Ask them to turn slowly while you watch the shadow under their nose.', 'When light falls across the face from one side, you see its shape. When it comes from straight behind you, the face goes flat. Take one photo of each and compare them.' ) ),
				array( 'title' => 'Ten down to one', 'type' => 'assignment', 'minutes' => 20, 'text' => array( 'Take ten photos of one ordinary object. Choose the best one. Paste a link to it and tell us why the other nine lost.' ) ),
				$cbt_quiz( 'Which light shows the shape of a face best?', array( 'Light from one side', 'Light from straight behind you', 'All the ceiling lamps' ), 'Side light makes shadows, and shadows show shape.' ),
			),
		),
		array(
			'title' => 'Four dinners you can keep', 'photo' => array( 'kitchen', 'Someone sprinkling salt over a plate of food' ), 'teacher' => 3, 'excerpt' => 'Learn four dishes well enough to stop looking at the recipe.', 'subject' => 'Cooking', 'price' => 35, 'level' => 'beginner',
			'outcomes' => array( 'Season as you go', 'Cook onions until they are sweet', 'Change a dish to suit what is in the fridge' ),
			'lessons'  => array(
				array( 'title' => 'Onions first, slowly', 'minutes' => 10, 'text' => array( 'Slice two onions. Put them in a wide pan with oil and a pinch of salt over a low heat.', 'Stir now and then. After about ten minutes they are soft. Keep going for another twenty or thirty and they turn golden and sweet. Most of this course starts here.' ) ),
				array( 'title' => 'Taste, then salt, then taste', 'minutes' => 6, 'text' => array( 'Take a spoonful before you add anything. Add a small pinch, stir, wait a moment, and taste again.', 'Stop when it tastes more like itself. If it tastes salty, you went one pinch too far, and a squeeze of lemon may help.' ) ),
			),
		),
		array(
			'title' => 'One true page', 'photo' => array( 'desk', 'Wooden desk with a leather notebook, rulers and an orange chair' ), 'teacher' => 2, 'excerpt' => 'Write one good page a week about something that happened.', 'subject' => 'Writing', 'price' => 45, 'level' => 'intermediate',
			'outcomes' => array( 'Start without warming up', 'Cut the first paragraph', 'Give feedback that helps' ),
			'lessons'  => array(
				array( 'title' => 'Begin in the middle', 'minutes' => 8, 'text' => array( 'Write about a time you waited for someone. Start at the moment you looked at the clock, not at breakfast.', 'Set a timer for eight minutes and do not stop to correct anything. When it rings, underline the sentence you would least like to lose. Next week you start from that one.' ) ),
				array( 'title' => 'Hand in a page', 'type' => 'assignment', 'minutes' => 30, 'text' => array( 'Paste your page here, 300 words or fewer. Your tutor will tell you where they leaned in and where they drifted.' ) ),
			),
		),
	),
	'plans'    => array(
		array( 'title' => 'One month', 'text' => 'Every course and every class', 'price' => 39, 'days' => 30, 'period' => '30 days', 'perks' => array( 'All courses', 'Join any class with a free seat', 'Message your tutors' ) ),
		array( 'title' => 'One term', 'text' => 'Twelve weeks, at your pace', 'price' => 99, 'days' => 84, 'period' => '12 weeks', 'best' => true, 'perks' => array( 'Everything in one month', 'Assignments marked by tutors', 'A certificate for each course you finish' ) ),
	),
	'classes'  => array(
		array( 0, 1, '18:00', 60, 6, 'Studio 1' ), array( 0, 4, '18:00', 60, 6, 'Studio 1' ), array( 0, 6, '10:00', 60, 6, 'Studio 1' ),
		array( 1, 2, '19:00', 75, 10, 'Online' ), array( 1, 4, '19:00', 75, 10, 'Online' ),
		array( 2, 3, '18:30', 60, 12, 'Reading room' ), array( 2, 0, '16:00', 60, 12, 'Reading room' ),
		array( 3, 6, '14:00', 120, 8, 'Meet by the gate' ), array( 3, 2, '18:00', 60, 8, 'Online' ),
		array( 4, 5, '18:00', 90, 6, 'Kitchen' ), array( 4, 3, '18:00', 90, 6, 'Kitchen' ),
		array( 5, 1, '19:30', 60, 8, 'Online' ), array( 5, 5, '12:30', 60, 8, 'Reading room' ),
	),
);
