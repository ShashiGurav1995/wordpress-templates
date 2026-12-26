<?php
/*
 * Sample content, loaded once on first activation. Every person here is fictional and uses an example.com address.
 * Sample units carry _cm_sample, which keeps them out of the sitemap and structured data. Delete them before launch.
 */
defined('ABSPATH') || exit;

$terms=[];
foreach([
    'cm_subject'=>['math'=>['Math','Number sense, fractions, ratios and problem solving, written by classroom maths teachers.'],
        'reading'=>['Reading & writing','Comprehension, phonics and writing practice for early and confident readers.'],
        'science'=>['Science','Lab sheets, diagrams and investigation write-ups for primary and middle school science.'],
        'esl'=>['English learning','Vocabulary, grammar and speaking practice for people learning English.'],
        'history'=>['History','Primary sources, timelines and evidence questions for history and social studies.'],
        'computing'=>['Computing','Unplugged and on-screen activities that teach sequencing, loops and logic.']],
    'cm_grade'=>['k-2'=>['Grades K–2',''],'3-5'=>['Grades 3–5',''],'6-8'=>['Grades 6–8',''],'adult'=>['Adult learners','']],
] as $tax=>$list){
    foreach($list as $slug=>[$name,$desc]){
        $t=term_exists($slug,$tax)?:wp_insert_term($name,$tax,['slug'=>$slug,'description'=>$desc]);
        if(!is_wp_error($t))$terms[$tax][$slug]=(int)$t['term_id'];
    }
}

$people=[];
$person=function($key,$name,$role,$meta=[]) use (&$people){
    $email=$key.'@example.com';
    $id=email_exists($email)?:wp_insert_user(['user_login'=>$key,'user_email'=>$email,'user_pass'=>wp_generate_password(24),'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>$role]);
    if(is_wp_error($id))return 0;
    update_user_meta($id,'_cm_sample',1);
    foreach($meta as $k=>$v)update_user_meta($id,'_cm_'.$k,$v);
    return $people[$key]=$id;
};
$person('marisol','Marisol Ventura','cm_teacher',['headline'=>'Grade 4 teacher, twelve years in the classroom','subjects'=>'Math, fractions, ratios',
    'bio'=>"I teach fourth grade in a busy public school, and I write worksheets the night before I need them, then fix them after my class shows me what didn't work. Every sheet here has been through at least two classes.\n\nIn a session we can go through a unit together, plan how to use it with your group, or work on fractions one to one.",
    'hours'=>['days'=>[2,4],'hours'=>[16,17]],'rate'=>2500,'hue'=>'12']);
$person('desmond','Desmond Okafor','cm_teacher',['headline'=>'Middle school science lead and former lab technician','subjects'=>'Science, investigations',
    'bio'=>"I run the science department at a middle school and spent six years as a lab technician before that. My lab sheets are built so students record what they saw before they explain it.\n\nBook a session for help with a write-up, a practical you're nervous about running, or exam revision.",
    'hours'=>['days'=>[1,3,5],'hours'=>[15,16,18]],'rate'=>3000,'hue'=>'160']);
$person('ingrid','Ingrid Halvorsen','cm_teacher',['headline'=>'English trainer for adults at work','subjects'=>'English learning, speaking',
    'bio'=>"I teach English to adults who need it for work: nurses, warehouse leads, engineers. My worksheets use the sentences people actually say on a shift, not textbook dialogues.\n\nSessions are relaxed speaking practice built around the unit you're working on.",
    'hours'=>['days'=>[1,2,3,4],'hours'=>[9,10,19]],'rate'=>2200,'hue'=>'265']);
$person('priya','Priya Raman','cm_teacher',['headline'=>'Computing teacher who starts away from the screen','subjects'=>'Computing, logic',
    'bio'=>"I teach computing in primary and lower secondary schools. Most of my lessons start with paper, cups and arrows on the floor, and only then move to a screen. Students who can trace a loop by hand rarely get lost later.",
    'hours'=>['days'=>[6],'hours'=>[10,11]],'rate'=>2000,'hue'=>'200']);
$person('tomasz','Tomasz Wierzbicki','cm_teacher',['headline'=>'History teacher who works from the archive','subjects'=>'History, primary sources',
    'bio'=>"I teach history to 11 to 14 year olds and volunteer at a county archive. My units put real kinds of document in front of students, a letter, a poster, a ledger, and ask what they can and can't prove.",
    'hours'=>[],'rate'=>0,'hue'=>'35']);
$person('hannah','Hannah Lowe','cm_teacher',['headline'=>'Literacy specialist for early readers','subjects'=>'Reading, phonics, writing',
    'bio'=>"I support children in kindergarten to grade 3 who are learning to read, and train teaching assistants in small-group reading. My sheets keep one skill per page and lots of white space.",
    'hours'=>['days'=>[3],'hours'=>[16]],'rate'=>1800,'hue'=>'330']);
$person('rowan','Rowan Pike','cm_moderator');
$person('sam','Sam Carter','subscriber',['role'=>'learner']);
$person('lena','Lena Fischer','subscriber',['role'=>'teacher','headline'=>'Year 2 teacher with a phonics reading scheme','subjects'=>'Reading, phonics',
    'bio'=>'I teach Year 2 and have built a set of decodable reading sheets over three years that my school now uses in every class. I would like to share them.','apply'=>['state'=>'waiting','at'=>time()-DAY_IN_SECONDS]]);
foreach(['avery'=>'Avery Brooks','jonah'=>'Jonah Mbeki','keiko'=>'Keiko Tanaka','luis'=>'Luis Ortega','noor'=>'Noor Haddad','beth'=>'Beth Ramsay'] as $k=>$n)$person($k,$n,'subscriber');

/* Units: [teacher, subject, grade, price in cents, summary, description, worksheets[[title, minutes, instructions, questions]]] */
$units=[
'Fractions on a number line'=>['marisol','math','3-5',600,'Place, compare and order fractions on a number line, from halves to eighths.',
"<p>Three worksheets that move from folding paper strips to placing and comparing fractions on a line. Each sheet opens with a worked example and ends with one question where students explain their thinking.</p><p>Use them in order over a week, or pull one out for a starter. Answers are checked as students hand in, and you read the written answers in your studio.</p>",[
 ['Halves and quarters',10,"<p>A number line from 0 to 1 can be split into equal parts. Two equal parts make <strong>halves</strong>. Four equal parts make <strong>quarters</strong>.</p><p>Worked example: the point halfway between 0 and 1 is ½. The point halfway between 0 and ½ is ¼.</p>",
  "? A line from 0 to 1 is split into 4 equal parts. What is the first mark after 0?\n* 1/2\n+ 1/4\n* 1/3\n\n? How many quarters make one whole?\n= 4|four\n\n? Which fraction sits exactly halfway between 0 and 1?\n+ 1/2\n* 1/4\n* 3/4\n\n? Is 2/4 the same point as 1/2?\n+ Yes\n* No"],
 ['Placing fractions',15,"<p>To place a fraction, look at the bottom number first. It tells you how many equal parts to split the whole into. The top number tells you how many of those parts to count from 0.</p>",
  "? A line is split into 8 equal parts. How many parts do you count from 0 to reach 3/8?\n= 3|three\n\n? Which fraction is closer to 1?\n* 1/8\n* 3/8\n+ 7/8\n\n? Write the fraction that is two parts after 0 on a line split into thirds.\n= 2/3\n\n? Explain how you would find 5/6 on a number line.\n~"],
 ['Comparing fractions',15,"<p>When two fractions have the same bottom number, the one with the bigger top number is further from 0. When the top numbers match, more parts means each part is smaller.</p>",
  "? Which is bigger, 3/5 or 2/5?\n+ 3/5\n* 2/5\n* They are equal\n\n? Which is bigger, 1/3 or 1/6?\n+ 1/3\n* 1/6\n\n? Put in order from smallest: 3/4, 1/4, 2/4. Write the smallest.\n= 1/4\n\n? Is 4/8 greater than, less than or equal to 1/2?\n* Greater than\n* Less than\n+ Equal to"],
]],
'Finding the main idea'=>['hannah','reading','3-5',0,'Short passages that teach readers to tell the main idea apart from the details.',
"<p>Each worksheet has one short passage and questions that ask what the passage is mostly about. Readers practise ignoring an interesting detail when it isn't the point.</p>",[
 ['What is it mostly about?',10,"<p><em>Read the passage.</em></p><blockquote>Honeybees work together in a hive. Some bees collect nectar from flowers. Others clean the hive or feed the young bees. One bee, the queen, lays all the eggs. Every bee has a job that helps the whole hive survive.</blockquote>",
  "? What is the passage mostly about?\n* How bees make honey\n+ How bees in a hive share the work\n* Why flowers have nectar\n\n? Who lays all the eggs?\n= the queen|queen|the queen bee|queen bee\n\n? Is \"some bees clean the hive\" a main idea or a detail?\n* Main idea\n+ Detail"],
 ['Details that support',12,"<blockquote>Our town library is more than a place for books. On Mondays there is a coding club. On Saturdays families can borrow board games. In winter, people come in just to stay warm and read the newspaper.</blockquote>",
  "? Which sentence states the main idea?\n+ Our town library is more than a place for books.\n* On Mondays there is a coding club.\n* People read the newspaper.\n\n? Name one detail that supports the main idea.\n~\n\n? On which day can families borrow board games?\n= saturday|saturdays"],
 ['Write your own',15,"<p>Choose a place you know well: your kitchen, a park, a bus. Write three sentences about it. One should be the main idea, and two should be details that support it.</p>",
  "? Write your three sentences. Underline nothing, just put the main idea first.\n~\n\n? A main idea usually tells you…\n+ what the whole text is about\n* the most exciting fact\n* the last thing that happens"],
]],
'States of matter lab sheets'=>['desmond','science','6-8',800,'Record, explain and predict changes between solid, liquid and gas with three lab sheets.',
"<p>Lab sheets for a melting ice investigation, particle diagrams and evaporation. Students record observations before they explain them, and the last sheet asks them to design a fair test.</p><p>Works with ice cubes, a thermometer and a warm room. No special equipment needed.</p>",[
 ['Particles in solids, liquids and gases',12,"<p>In a <strong>solid</strong>, particles are packed tightly and vibrate in place. In a <strong>liquid</strong>, they are close together but slide past each other. In a <strong>gas</strong>, they are far apart and move quickly in all directions.</p>",
  "? In which state are particles furthest apart?\n* Solid\n* Liquid\n+ Gas\n\n? Why can a liquid be poured but a solid cannot?\n+ Its particles can slide past each other\n* Its particles are bigger\n* It is always warmer\n\n? What happens to particles when a substance is heated?\n+ They move faster\n* They get smaller\n* They stop moving"],
 ['Melting ice investigation',20,"<p>Place an ice cube on a plate at room temperature. Record the time and what you see every two minutes for ten minutes.</p>",
  "? What is the name for a solid turning into a liquid?\n= melting|melt\n\n? At what temperature does pure ice melt, in degrees Celsius?\n= 0|0°c|0 c|zero\n\n? Describe what you observed at the start and after ten minutes.\n~"],
 ['Evaporation and fair tests',20,"<p>Two saucers of water are left out. One is by a sunny window, one is in a cupboard. After a day, the window saucer has less water.</p>",
  "? Which change of state took place?\n* Melting\n+ Evaporation\n* Freezing\n\n? To make this a fair test, which thing should be the same for both saucers?\n+ The amount of water at the start\n* The place they are kept\n* The time of year\n\n? Plan a fair test to find out whether wind speeds up evaporation.\n~"],
]],
'Everyday phrasal verbs at work'=>['ingrid','esl','adult',500,'Phrasal verbs people use on shift: fill in, hand over, run out of, and more.',
"<p>Three worksheets built from real workplace sentences. Each one introduces six phrasal verbs, shows them in short dialogues and ends with a speaking prompt you can use with a partner or in a session.</p>",[
 ['Starting a shift',10,"<p><strong>clock in</strong>: record that you started work. <strong>fill in for</strong>: do someone's job while they are away. <strong>hand over</strong>: give information to the next person.</p>",
  "? \"Can you ___ for Amir tomorrow? He's off sick.\"\n= fill in\n\n? Which phrase means \"give information to the next person\"?\n* clock in\n+ hand over\n* fill in\n\n? \"Don't forget to ___ when you arrive.\"\n= clock in"],
 ['When things go wrong',12,"<p><strong>run out of</strong>: have none left. <strong>break down</strong>: stop working (a machine). <strong>sort out</strong>: fix a problem.</p>",
  "? \"We've ___ gloves. Can you order more?\"\n= run out of\n\n? \"The scanner has broken ___ again.\"\n= down\n\n? Which sentence is correct?\n+ Can you sort it out?\n* Can you sort out it?\n* Can you out sort it?"],
 ['Speaking practice',15,"<p>Think of a problem that happened at your work or school this month. Use at least three phrasal verbs from this unit to describe it.</p>",
  "? Write what happened, using three phrasal verbs.\n~\n\n? \"Hand over\" is closest in meaning to…\n+ pass on\n* pick up\n* put off"],
]],
'Unplugged loops'=>['priya','computing','3-5',0,'Learn repeat loops with arrows, cups and paper before touching a screen.',
"<p>Students write instructions as arrows, spot patterns and replace them with a loop. Print the grid pages or use the questions online.</p>",[
 ['Spot the pattern',10,"<p>A robot follows arrows: → → → → means \"move right four times\". We can write this as <code>repeat 4 [→]</code>.</p>",
  "? Write → → → using a loop.\n= repeat 3 [→]|repeat 3[→]\n\n? How many steps does repeat 5 [↑] make?\n= 5|five\n\n? Which is shorter to write?\n* → → → → → →\n+ repeat 6 [→]"],
 ['Loops inside instructions',12,"<p>Loops can repeat more than one step. <code>repeat 2 [→ ↓]</code> means → ↓ → ↓.</p>",
  "? What does repeat 2 [↑ →] expand to?\n+ ↑ → ↑ →\n* ↑ ↑ → →\n* ↑ → →\n\n? How many arrows are in repeat 3 [→ ↓]?\n= 6|six\n\n? Draw a square path using one loop. Write it here.\n~"],
 ['Debug the robot',12,"<p>A program should draw a staircase going up and right three times: ↑ → ↑ → ↑ →. Someone wrote <code>repeat 3 [→]</code>.</p>",
  "? What is wrong with repeat 3 [→]?\n+ It never moves up\n* It repeats too many times\n* Nothing is wrong\n\n? Write the corrected program.\n= repeat 3 [↑ →]|repeat 3[↑ →]|repeat 3 [↑→]"],
]],
'Reading a primary source'=>['tomasz','history','6-8',700,'Question a letter, a poster and a ledger: who made it, why, and what it can prove.',
"<p>Three source sheets based on the kinds of document found in local archives. Students practise the questions historians ask: who made this, when, for whom, and what it can and can't tell us.</p>",[
 ['Who made it and why?',15,"<p>A <strong>primary source</strong> was made at the time being studied. A <strong>secondary source</strong> was made later, by someone looking back.</p><blockquote>An 1851 letter from a mill worker to her sister, describing twelve-hour days and asking for news from home.</blockquote>",
  "? Is the letter a primary or a secondary source?\n+ Primary\n* Secondary\n\n? A school textbook written in 2015 about mills is a…\n* primary source\n+ secondary source\n\n? Who was the letter written for?\n= her sister|sister|the writer's sister"],
 ['Posters and purpose',15,"<p>Posters were made to persuade. Imagine a 1915 recruiting poster showing a smiling soldier and the words \"Your friends are already there\".</p>",
  "? What was the poster mainly trying to do?\n* Report the news\n+ Persuade people to join up\n* Record soldiers' names\n\n? What might the poster leave out?\n~\n\n? Is a poster good evidence of how people felt about the war?\n* Yes, it shows exactly what everyone felt\n+ It shows what the makers wanted people to feel"],
 ['What can a ledger prove?',15,"<p>A shop ledger from 1890 lists each customer, what they bought and whether they paid.</p>",
  "? Which question could the ledger answer?\n+ What did people buy most often?\n* Why did people move to the town?\n* What did customers think of the shopkeeper?\n\n? Write one thing the ledger cannot tell us, and say why.\n~"],
]],
'Ratio tables'=>['marisol','math','6-8',600,'Build ratio tables to scale recipes, compare prices and solve missing-value problems.',
"<p>Students build ratio tables by doubling, halving and adding columns, then use them for recipes and best-buy questions.</p>",[
 ['Building a ratio table',12,"<p>A recipe uses 2 cups of flour for every 3 eggs. A ratio table keeps the two amounts in step: 2 : 3, 4 : 6, 6 : 9.</p>",
  "? Flour to eggs is 2 : 3. How many eggs go with 8 cups of flour?\n= 12|twelve\n\n? Which pair is NOT in the ratio 2 : 3?\n* 10 : 15\n+ 6 : 8\n* 4 : 6\n\n? How many cups of flour go with 15 eggs?\n= 10|ten"],
 ['Best buy',15,"<p>Shop A sells 3 notebooks for $4.50. Shop B sells 5 notebooks for $7.00.</p>",
  "? What is the price of one notebook at Shop A, in dollars?\n= 1.50|1.5|$1.50\n\n? Which shop is cheaper per notebook?\n* Shop A\n+ Shop B\n\n? Explain how a ratio table helped you decide.\n~"],
 ['Missing values',15,"<p>Fill in the missing number so both columns stay in the same ratio.</p>",
  "? 4 : 10 = 6 : ?\n= 15\n\n? 3 : 7 = ? : 28\n= 12\n\n? A map uses 1 cm for 5 km. How many km is 7 cm?\n= 35|35 km"],
]],
'Sight-word sentences'=>['hannah','reading','k-2',400,'Read and build short sentences with the first fifty sight words.',
"<p>Each sheet practises a small group of sight words in sentences children can read on their own. Big type and lots of space for small hands.</p>",[
 ['The, and, is',8,"<p>Read: <strong>The cat is big. The dog is small. The cat and the dog play.</strong></p>",
  "? Which word joins \"the cat\" and \"the dog\"?\n+ and\n* is\n* the\n\n? Finish the sentence: The sun ___ hot.\n= is\n\n? How many times does \"the\" appear in \"The cat and the dog play\"?\n= 2|two"],
 ['I, can, see',8,"<p>Read: <strong>I can see a red bus. I can see a tree. Can you see it?</strong></p>",
  "? What colour is the bus?\n= red\n\n? Finish: I ___ see a bird.\n= can\n\n? Which word is a question?\n+ Can you see it?\n* I can see a tree."],
 ['Build a sentence',10,"<p>Put the words in order to make a sentence: <strong>see / I / dog / a / can</strong></p>",
  "? Which order is correct?\n+ I can see a dog.\n* Dog a can I see.\n* Can I dog see a.\n\n? Write your own sentence using \"I can\".\n~"],
]],
];

$unit_ids=[];$i=0;
foreach($units as $title=>[$t,$subject,$grade,$price,$intro,$about,$sheets]){
    $teacher=$people[$t]??0;if(!$teacher)continue;
    $uid=wp_insert_post(['post_type'=>'cm_unit','post_title'=>$title,'post_content'=>$about,'post_excerpt'=>$intro,'post_status'=>'publish','post_author'=>$teacher,'post_date'=>gmdate('Y-m-d H:i:s',time()-($i+1)*5*DAY_IN_SECONDS)]);
    $i++;
    if(!$uid)continue;
    $unit_ids[$title]=$uid;
    update_post_meta($uid,'_cm_price',$price);update_post_meta($uid,'_cm_intro',$intro);update_post_meta($uid,'_cm_sample',1);
    wp_set_object_terms($uid,[$terms['cm_subject'][$subject]],'cm_subject');
    wp_set_object_terms($uid,[$terms['cm_grade'][$grade]],'cm_grade');
    foreach($sheets as $n=>[$st,$min,$body,$qs]){
        $sid=wp_insert_post(['post_type'=>'cm_sheet','post_parent'=>$uid,'post_title'=>$st,'post_content'=>$body,'post_status'=>'publish','post_author'=>$teacher,'menu_order'=>$n+1]);
        if(!$sid)continue;
        cm_save_questions($sid,$qs);
        update_post_meta($sid,'_cm_minutes',$min);
        if($n===0&&$price)update_post_meta($sid,'_cm_preview',1);
    }
}

/* A unit waiting in the moderators' queue. */
$pending=wp_insert_post(['post_type'=>'cm_unit','post_title'=>'Food chains and energy','post_excerpt'=>'Who eats whom: build food chains and follow the energy from the sun.','post_content'=>'<p>Two worksheets on producers, consumers and arrows that show where energy goes.</p>','post_status'=>'pending','post_author'=>$people['desmond']]);
if($pending){
    update_post_meta($pending,'_cm_price',500);update_post_meta($pending,'_cm_intro','Who eats whom: build food chains and follow the energy from the sun.');update_post_meta($pending,'_cm_sample',1);
    wp_set_object_terms($pending,[$terms['cm_subject']['science']],'cm_subject');wp_set_object_terms($pending,[$terms['cm_grade']['3-5']],'cm_grade');
    $s=wp_insert_post(['post_type'=>'cm_sheet','post_parent'=>$pending,'post_title'=>'Producers and consumers','post_content'=>'<p>A producer makes its own food using sunlight. A consumer eats other living things.</p>','post_status'=>'draft','post_author'=>$people['desmond'],'menu_order'=>1]);
    cm_save_questions($s,"? Which is a producer?\n+ Grass\n* Rabbit\n* Fox\n\n? In grass → rabbit → fox, what does the arrow show?\n+ The direction energy moves\n* Which animal is bigger");
    update_post_meta($s,'_cm_minutes',10);
}

/* Reviews. Each reviewer gets the unit and a completed first worksheet, the same rule a real review needs. */
$reviews=[
 ['Fractions on a number line','avery',5,'Grade 3 teacher','Used the first two sheets with my intervention group. The paper-strip example finally made quarters click for two of my students who had been stuck for weeks.'],
 ['Fractions on a number line','keiko',5,'Parent','My daughter did one sheet a night. The hints after a wrong answer are short and kind, and she liked seeing the progress bar fill up.'],
 ['Fractions on a number line','luis',4,'Grade 4 teacher','Clear and well paced. I would like one more sheet on mixed numbers, but the comparing sheet is the best I have found.'],
 ['States of matter lab sheets','jonah',5,'Science teacher','The melting ice sheet worked with thirty students and no prep beyond ice cubes. Students record before they explain, which is exactly the habit I want.'],
 ['States of matter lab sheets','noor',4,'Homeschooling parent','Good structure. We did the evaporation test over a weekend. The fair test question made my son think harder than I expected.'],
 ['Everyday phrasal verbs at work','beth',5,'Adult learner','I work in a hospital kitchen and these are the words my supervisors really use. I booked a session with Ingrid after the second sheet.'],
 ['Everyday phrasal verbs at work','luis',4,'ESL tutor','Practical sentences, not textbook ones. My evening class asked for more units like this.'],
 ['Reading a primary source','avery',5,'History teacher','The ledger sheet started the best class discussion I had all term about what evidence can and cannot prove.'],
 ['Ratio tables','keiko',4,'Parent','The best-buy sheet is very real-world. My son now checks prices at the shop.'],
 ['Finding the main idea','noor',5,'Reading tutor','Short passages, one skill per sheet. I use the bees passage as a warm-up with every new student.'],
 ['Finding the main idea','jonah',4,'Grade 4 teacher','Simple and effective. The write-your-own sheet works well as homework.'],
 ['Unplugged loops','beth',5,'Teaching assistant','We did the arrows on the playground with chalk first. Brilliant way in before Scratch.'],
 ['Sight-word sentences','keiko',5,'Parent','Large type and very little on the page. My five-year-old reads the first sheet on her own now.'],
];
foreach($reviews as $k=>[$unit,$who,$stars,$role,$text]){
    $u=$unit_ids[$unit]??0;$r=$people[$who]??0;if(!$u||!$r)continue;
    $first=cm_sheets($u)[0]??null;
    if($first){$p=cm_progress($r);$p[$first->ID]=['marks'=>[],'given'=>[],'right'=>1,'auto'=>1,'passed'=>true,'best'=>1,'tries'=>1,'at'=>time()-($k+3)*DAY_IN_SECONDS];update_user_meta($r,'_cm_progress',$p);}
    $key=cm_price($u)?cm_mkey('owned'):'_cm_enrolled';
    update_user_meta($r,$key,array_values(array_unique(array_merge((array)(get_user_meta($r,$key,true)?:[]),[$u]))));
    if(!cm_claim('cm_rev_'.$u.'_'.$r,1))continue;
    $id=wp_insert_post(['post_type'=>'cm_review','post_parent'=>$u,'post_author'=>$r,'post_status'=>'publish','post_title'=>'Review of '.$unit,'post_content'=>$text,'post_date'=>gmdate('Y-m-d H:i:s',time()-($k+2)*DAY_IN_SECONDS)]);
    if($id){update_post_meta($id,'_cm_stars',$stars);update_post_meta($id,'_cm_role',$role);update_post_meta($id,'_cm_sample',1);}
}
foreach($unit_ids as $u)cm_update_rating($u);

/* Sam, the sample learner: one bought unit in progress, one free unit, a written answer waiting for marking and a session. */
$sam=$people['sam'];
$frac=$unit_ids['Fractions on a number line'];
update_user_meta($sam,cm_mkey('owned'),[$frac]);
update_user_meta($sam,'_cm_enrolled',[$unit_ids['Unplugged loops']]);
$fs=cm_sheets($frac);$ls=cm_sheets($unit_ids['Unplugged loops']);
update_user_meta($sam,'_cm_progress',[
    $fs[0]->ID=>['marks'=>[1,1,1,1],'given'=>['1','4','0','0'],'right'=>4,'auto'=>4,'passed'=>true,'best'=>4,'tries'=>1,'at'=>time()-3*DAY_IN_SECONDS],
    $fs[1]->ID=>['marks'=>[1,1,1,'p'],'given'=>['3','2','2/3','Split the line into 6 equal parts and count 5 of them from 0.'],'right'=>3,'auto'=>3,'passed'=>true,'best'=>3,'tries'=>2,'at'=>time()-DAY_IN_SECONDS],
    $ls[0]->ID=>['marks'=>[1,1,0],'given'=>['repeat 3 [→]','5','0'],'right'=>2,'auto'=>3,'passed'=>false,'best'=>2,'tries'=>1,'at'=>time()-2*DAY_IN_SECONDS],
]);
$sub=wp_insert_post(['post_type'=>'cm_submission','post_parent'=>$fs[1]->ID,'post_author'=>$sam,'post_status'=>'publish','post_title'=>'Placing fractions by Sam Carter',
    'post_content'=>"Q: Explain how you would find 5/6 on a number line.\nA: Split the line into 6 equal parts and count 5 of them from 0."]);
if($sub){update_post_meta($sub,'_cm_state','waiting');update_post_meta($sub,'_cm_unit',$frac);update_post_meta($sub,'_cm_teacher',$people['marisol']);}
$slots=cm_slots($people['desmond']);
if($slots){
    $b=wp_insert_post(['post_type'=>'cm_booking','post_author'=>$sam,'post_status'=>'publish','post_title'=>'Session with Desmond Okafor','post_content'=>'Help with the melting ice write-up, please.']);
    foreach(['teacher'=>$people['desmond'],'start'=>$slots[min(2,count($slots)-1)],'state'=>'confirmed','held_at'=>time(),'amount'=>cm_rate($people['desmond']),'paid'=>cm_mode(),'sample'=>1] as $k=>$v)update_post_meta($b,'_cm_'.$k,$v);
    cm_claim(cm_slot_key($people['desmond'],cm_meta($b,'start')),$b);
}
/* Earnings history for Marisol, so the studio's earnings panel has data. */
foreach([[600,12],[600,9],[600,6],[2500,4],[600,2],[600,1]] as [$amount,$days]){
    add_user_meta($people['marisol'],'_cm_sale',['amount'=>$amount,'share'=>(int)round($amount*CM_SHARE),'kind'=>$amount===2500?'session':'unit','label'=>$amount===2500?'30-minute session':'Fractions on a number line','at'=>time()-$days*DAY_IN_SECONDS,'mode'=>cm_mode(),'buyer'=>0,'sample'=>1]);
}
