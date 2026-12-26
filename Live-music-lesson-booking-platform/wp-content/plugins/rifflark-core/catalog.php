<?php
defined('ABSPATH') || exit;
$catalog=[
    ['Maya Bennett','Guitar','Acoustic guitar essentials','Acoustic, Folk, Pop',35,'Beginner',
    'Play a gentle fingerpicked accompaniment to a song you love. Bring an acoustic guitar and a tuner. We’ll work on clear notes, relaxed chord changes and playing in time.',
    'Tune your guitar to E A D G B E, from the thickest to the thinnest string. Pluck each open string with your thumb and listen until the note fades.',
    'Build E minor. Press the second fret of the A and D strings with your middle and ring fingers. Play all six strings one by one. If a note buzzes, move closer to the fret wire.',
    'Hold E minor and play the low E, G, B and high E strings in order. Count one, two, three, four. Repeat four times without stopping, then start the pattern on the A string.',
    'Which strings do you fret for this E minor shape?','A and D','B and high E','Low E and G','a',
    'Maya caught the tiny change in my wrist that finally made my chords ring out.','Alex R.',5],
    ['Eli Brooks','Piano','Jazz piano foundations','Jazz, Soul, Blues',42,'Intermediate',
    'Turn familiar triads into a jazz progression. We’ll find compact voicings on your keyboard and play a smooth ii–V–I in C.',
    'Find middle C and play D F A C above it together. Listen for the softness of this D minor seventh chord. Repeat slowly four times.',
    'Keep F under your finger. Change the other notes to make D F G B, a G seventh chord in inversion. Alternate the two chords, holding each for four beats.',
    'Resolve to C E G B. Play all three chords slowly. Try adding D, G and C in the left hand, one bass note per chord.',
    'Which chord resolves the ii–V–I in C major?','D minor seven','C major seven','G seven','b',
    'I came in knowing a few scales. Eli helped me hear how one chord leads into the next.','Sam K.',5],
    ['Hana Park','Singing','Find your singing voice','Pop, R&B, Indie',32,'Beginner',
    'Explore pitch and phrasing with a verse you know. We’ll use a comfortable range and learn where to breathe before a long phrase.',
    'Choose one short line from a familiar song. Speak it in rhythm at a conversational volume. Mark where you naturally pause.',
    'Hum the first note at a comfortable pitch. Slide gently up a small step and back down. Rest between repetitions.',
    'Sing the line on a soft “oo”, then with the original words. Take an easy breath at your marked pause. Record both versions and compare the endings.',
    'What is a good place to plan a breath?','Inside each vowel','After every note','At a natural phrase break','c',
    'Hana gave me a warm-up I can actually do before work. I feel much more at home singing now.','Jo T.',5],
    ['Theo Adams','Drums','Your first drum groove','Rock, Funk, Pop',28,'Beginner',
    'Get a steady rock beat going on a kit, a practice pad, or just your lap. Learn to count subdivisions while keeping a clear backbeat.',
    'Count “one and two and three and four and”. Tap your right hand on each syllable. Keep the eight taps evenly spaced.',
    'Keep tapping with your right hand and add your left hand on two and four. These are your snare hits. Slow down if your hands drift apart.',
    'Add a right foot tap on one and three for the kick drum. Loop four bars. Finish together on the next one.',
    'Where does the snare land in this groove?','Two and four','One and three','Every offbeat','a',
    'We built a full groove with a cushion and a pair of sticks before my kit even arrived.','Liv D.',4],
    ['Clara Rossi','Violin','A clear violin tone','Classical, Chamber',45,'Intermediate',
    'Shape a sustained sound with bow speed, contact point and smooth changes of direction. Bring a tuned violin, bow and rosin.',
    'Set the bow halfway between the bridge and fingerboard on the open D string. Use a mirror to check that the bow stays parallel to the bridge.',
    'Play four slow counts down and four up. Use equal lengths of bow for each beat. Listen for a change in volume near the tip.',
    'Repeat on the A string. Connect two bows on D to two bows on A. Aim for one continuous sound across the string crossing.',
    'What should your bow stay parallel to?','The strings','The bridge','The fingerboard','b',
    'The mirror exercise made the problem obvious. My long notes sound so much steadier.','Nora P.',5],
    ['Andre Lewis','Saxophone','Melody and improvisation','Jazz, Funk, Soul',40,'Intermediate',
    'Build a solo from a tiny melodic idea. Work with written notes on alto or tenor and leave space for an answer.',
    'Play written G, A and B at a steady pulse. Hold B for two counts, then take a full bar of silence. Repeat until the rhythm feels easy.',
    'Answer the phrase with B, A and G. Match the first rhythm exactly. Think of the two phrases as a question and a reply.',
    'Keep the same three notes and change only the rhythm of the reply. Record three different answers. Listen back and choose the most memorable one.',
    'What changes in the last exercise?','Instrument','Key signature','Rhythm of the reply','c',
    'Three notes were enough to get me playing my first solo. Andre made space for my ideas.','Miles S.',5],
    ['Ruby Lane','Guitar','Electric blues lead guitar','Blues, Rock',38,'Intermediate',
    'Build a short blues solo from a minor pentatonic box. We’ll work on a clean attack, rhythmic variation and resolution.',
    'Play frets five and eight on the high E string. Alternate your index and little fingers. Repeat on the B string.',
    'Play fret eight then five on high E, followed by eight then five on B. Keep a steady pulse and listen for unwanted open strings.',
    'End on fret five of the high E string, the note A. Repeat the phrase and leave two beats of silence before starting again.',
    'What note is fret five on the high E string?','A','E','C','a',
    'Ruby showed me how much better my solos sound with a little space between the phrases.','Ben J.',5]
];
foreach($catalog as $i=>$row){
    $data=array_combine(['teacher','instrument','title','style','rate','level','description','step1','step2','step3','question','a','b','c','answer','review','by','score'],$row);
    $data['image']=$i;
    $data['hours']=$i%2?'9,11,15,19':'10,14,17,20';
    $data['days']=$i%2?'2,3,4,5,6':'1,2,3,4,5,6';
    $id=wp_insert_post(['post_title'=>$data['title'],'post_content'=>$data['description'],'post_type'=>'rl_course','post_status'=>'publish','post_author'=>get_current_user_id()?:1,'comment_status'=>'closed']);
    unset($data['title'],$data['description']);
    update_post_meta($id,'_rl_data',$data);
}
