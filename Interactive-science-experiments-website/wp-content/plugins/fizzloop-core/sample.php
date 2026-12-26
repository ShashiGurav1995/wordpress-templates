<?php
defined('ABSPATH') || exit;
$items=[
    ['Fizzing Volcano','volcano','Chemistry','Matter and light','Beginner',5,
    'Make a model volcano fizz. Find out why doubling one ingredient doesn’t always make twice as much gas.',
    'Start with 3 acid units and 5 baking soda units. Predict what happens when you double just the baking soda. Then try changing the acid.',
    'The gas is carbon dioxide. In this model one acid unit reacts with one baking soda unit to make one gas unit. The smaller supply limits the reaction. This models foaming, not the geology of real volcanoes.',
    'Which gas makes this model volcano fizz?','Oxygen','Carbon dioxide','Helium','b','Look for the gas named in the explanation below your results.',
    'You mix 7 acid units with 4 baking soda units. How many units of baking soda remain?','0','3','4','a','Each acid unit can use up one baking soda unit.'],
    ['Light Up a Circuit','circuit','Physics','Energy and motion','Beginner',7,
    'Turn the dial on a virtual battery. See how voltage and resistance change the current through a lamp.',
    'Keep voltage at 6 V. Compare the current at 3 Ω and 6 Ω. What changes when you double resistance?',
    'In this ideal circuit the lamp acts as a fixed resistor. Current in amperes equals voltage divided by resistance. The glow illustrates power, which equals voltage times current.',
    'At a fixed voltage, what happens to current when resistance doubles?','It doubles','It stays the same','It halves','c','Try dividing six volts by three ohms, then by six ohms.',
    'A lamp draws 2 A at 6 V. How much power does it use?','3 W','12 W','8 W','b','Multiply voltage by current.'],
    ['Moon in Orbit','orbit','Astronomy','Space and flight','Intermediate',8,
    'Move a small moon closer to or farther from a planet and compare the time it takes to complete one orbit.',
    'Use one Earth mass. Compare the time for a circular orbit at 100,000 km and 200,000 km from the planet’s center.',
    'A more distant moon travels a longer path at a lower orbital speed around the same planet. The orbital period scales with the radius raised to the power 1.5. We ignore the mass of the moon. Distances are compressed and time is accelerated.',
    'Around the same planet, which circular orbit takes longer?','The wider orbit','The smaller orbit','Both take equal time','a','Think about both the distance traveled and the speed.',
    'What happens to the period if the orbital radius increases fourfold at the same planet mass?','It doubles','It quadruples','It increases eightfold','c','Multiply four by the square root of four.'],
    ['Rainbow in a Prism','prism','Optics','Matter and light','Beginner',5,
    'Pass a beam of light through a prism. Discover why white light can spread into a rainbow of colors.',
    'Compare white light with red light. Then change the dispersion setting. Which end of the spectrum bends more?',
    'White light combines many wavelengths. In ordinary optical glass, violet light bends more than red light. The display exaggerates the angles and represents the continuous spectrum with seven sample rays.',
    'Which color bends more in this prism?','Red','Violet','Both bend equally','b','Compare the two outer rays of the white beam.',
    'What happens if only a single red wavelength enters the prism?','It bends without splitting into a rainbow','It becomes white','It splits into seven colors','a','A prism separates the wavelengths already in the light.'],
    ['Rocket Launch','launch','Physics','Space and flight','Intermediate',8,
    'Launch a toy rocket across a level field. Explore how speed and launch angle affect landing distance.',
    'Keep the launch speed constant. Compare angles of 30°, 45° and 60°. Which flight goes farthest?',
    'After its initial push the toy follows a curved path under gravity. A high angle buys more time in the air but less horizontal speed. With no drag or thrust and equal launch and landing heights, 45° maximizes the range.',
    'Which angle gives the longest flight distance in this model?','30°','60°','45°','c','Look for a balance between horizontal and vertical speeds.',
    'Which other angle gives the same range as 25° at the same initial speed?','50°','65°','75°','b','Complementary angles add up to 90°.'],
    ['Pendulum Playground','swing','Physics','Energy and motion','Beginner',6,
    'Time a swinging pendulum and discover which matters more for its rhythm, the mass or the length.',
    'Try a length of 1 m. Double the mass. Then change the length to 4 m. Predict which trial will give a longer swing.',
    'For small swings, the period is approximately 2π times the square root of length divided by gravitational acceleration. Mass drops out of the equation. Here we assume a small angle and no friction.',
    'Which change slows the pendulum down?','A longer string','A heavier bob','A shorter string','a','Compare the seconds per swing for two different lengths.',
    'How does the period change when the length is multiplied by four?','It halves','It quadruples','It doubles','c','The square root of four is two.']
];
$keys=['title','model','subject','path','level','minutes','description','prompt','concept'];
foreach(['','plus_'] as $prefix) foreach(['question','a','b','c','correct','hint'] as $k) $keys[]=$prefix.$k;
foreach($items as $row){
    $d=array_combine($keys,$row);
    $id=wp_insert_post(['post_type'=>'fz_lab','post_status'=>'publish','post_title'=>$d['title'],'post_content'=>$d['description'],'post_author'=>get_current_user_id()?:1,'comment_status'=>'closed']);
    unset($d['title'],$d['description']);
    update_post_meta($id,'_fz_lab',$d);
}
