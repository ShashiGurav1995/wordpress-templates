<?php
defined('ABSPATH') || exit;
if(!add_option('rl_samples',1)) return;
$hosts=[
    ['Theo Ellis','I run a pair of recording studios in Brooklyn. I’ll have the desk patched and ready when you arrive.'],
    ['Mina Park','Photographer and set designer. I host daylight shoots, lookbooks and small commercial productions.'],
    ['Leon Rivera','I play bass in a touring band and look after rehearsal rooms for local musicians.'],
    ['Avery Blake','Contemporary dance teacher with a soft spot for beautiful timber floors and afternoon rehearsals.'],
    ['Nadia Brooks','Audio editor and podcast producer. Ask me about remote guests or multitrack recording.'],
    ['James Lee','I build flexible, camera-ready sets for filmmakers and video creators.']
];
foreach($hosts as $n=>[$name,$bio]){
    $uid=wp_insert_user(['user_login'=>'rl_sample_'.wp_generate_password(10,false),'user_email'=>"sample$n@riffloft.invalid",
        'user_pass'=>wp_generate_password(48),'display_name'=>$name,'description'=>$bio,'role'=>'rl_host']);
    if(is_wp_error($uid)) wp_die('Sample user creation failed.');
    $users[]=$uid;
}
$items=[
    [0,'The Analog Room',0,'Williamsburg','Brooklyn',65,6,124,4,'Track vocals, layer guitars and mix a full session at a console surrounded by vintage instruments. The control room has a separate vocal corner.','Analog desk, electric guitars, studio monitors','3,10,11','Every guitar was tuned, and the room sounded great on our vocal takes.'],
    [62,'Daylight Loft Studio',1,'SoHo','Manhattan',85,12,86,2,'A neutral daylight studio with warm plaster walls, movable backdrops and room for a small crew. The soft morning light is ideal for portraits.','Seamless paper, softbox, two C-stands','2,8,4','The light stayed soft through our entire morning shoot.'],
    [43,'Backline Rehearsal Room',2,'Bushwick','Brooklyn',35,8,97,7,'Walk in with your band and plug straight into a full backline. There is floor space for extra keys and a seating area for breaks.','Five-piece kit, two guitar amps, bass rig, PA','3,7,10,11','Having the backline set up gave us more time to rehearse.'],
    [27,'Northlight Dance Loft',3,'Long Island City','Queens',55,18,68,1,'A light-filled room with a sprung floor, tall windows and a clear span for movement. Suitable for choreography, auditions and small classes.','Sprung wood floor, portable barre, Bluetooth audio','2,9,11','Our group could spread out and still see the mirror.'],
    [81,'Table Talk Studio',4,'Greenpoint','Brooklyn',45,4,71,4,'Settle in for an interview at a four-seat podcast table. Record separate tracks and take the raw files with you.','Four broadcast mics, headphones, recorder','3,10','The separate tracks made our edit much easier.'],
    [64,'Spectrum Set',5,'Chelsea','Manhattan',70,10,55,3,'Build a two-camera set with color-adjustable lighting and seamless paper. Blackout blinds let you keep the same look all day.','RGB panels, stands, backdrop rolls','8,4','We changed the mood of the set in minutes.'],
    [1,'Cedar Sound Studio',0,'DUMBO','Brooklyn',80,5,95,3,'Warm acoustic treatment and detailed monitors make this room a good fit for focused writing sessions and final mixes.','Nearfield monitors, MIDI keyboard, audio interface','3,6,10,11','I could hear every detail in my mix.'],
    [13,'Brickhouse Studio',2,'Williamsburg','Brooklyn',50,10,152,6,'A live room in a converted brick workshop. Work through a new arrangement or film a live session under the high factory windows.','Acoustic drums, stage piano, vocal mic, PA','2,7,6,10,11','Warm, lively sound and a great setup for our live video.'],
    [44,'Studio on Jackson',3,'Long Island City','Queens',60,24,54,6,'A spacious practice floor for full-company rehearsals. Use the sound system and rolling mirrors to refine your stage blocking.','Rolling mirrors, sprung floor, PA','9,11,4','Plenty of space to run the whole show.'],
    [5,'The Voice Booth',4,'Astoria','Queens',30,2,38,1,'Record narration, pickups or a solo show in a quiet, acoustically treated booth.','Condenser mic, pop filter, headphones','3,10','My narration came out clean on the first pass.'],
    [30,'Canal Practice Club',2,'Lower East Side','Manhattan',42,7,76,7,'An intimate practice room for loud guitars, small ensembles and songwriting afternoons.','Bass cabinet, combo amps, vocal mics','11,10,3','The guitar amps had just the sound we were after.'],
    [56,'Whitebox Stage',5,'Sunset Park','Brooklyn',95,15,61,2,'A dedicated production floor with a white cyclorama and overhead rigging for small campaigns.','Lighting grid, flags, diffusion panels','8,5,4','Load-in was straightforward and the cyc was spotless.'],
    [3,'Garden Room',0,'Park Slope','Brooklyn',58,4,42,4,'A relaxed production room overlooking a leafy courtyard. Bring your laptop or record on the in-house rig.','Studio workstation, guitars, monitor pair','2,3,11','A quiet space to finish writing.'],
    [22,'Motion Hall',3,'Harlem','Manhattan',52,20,71,5,'A polished floor with a mirrored wall, dimmable lights and space for partner work.','Sound system, mats, full-length mirrors','9,11','The sound carried to the very back of the room.'],
    [19,'Mercer Photo Loft',1,'SoHo','Manhattan',75,10,92,6,'A working photography loft with hardwood floors, a styling station and a choice of paper backgrounds.','Softboxes, dressing screen, steamer','2,8','The styling area was especially useful.'],
    [100,'Night Shift Audio',0,'Greenpoint','Brooklyn',72,4,67,4,'A low-lit control room with a choice of preamps for vocal tracking and beat production.','Outboard preamps, vocal chain, reference speakers','3,10,11','The host helped us dial in a beautiful vocal tone.']
];
foreach($items as $i=>[$image,$title,$n,$area,$city,$rate,$guests,$samples,$loss,$body,$gear,$extras,$review]){
    $type=['Recording','Photography','Rehearsal','Dance','Podcast','Video'][$n];
    $features=array_merge(array_slice(RL_FEATURES,0,2),array_map(fn($v)=>RL_FEATURES[$v],explode(',',$extras)));
    $points=$samples*5-$loss;
    $data=compact('image','type','area','city','rate','guests','features','gear','samples','points')+['open'=>8,'close'=>23];
    $id=wp_insert_post(['post_type'=>'rl_space','post_author'=>$users[$n],'post_title'=>$title,'post_content'=>$body,'post_status'=>'publish',
       'comment_status'=>'closed','menu_order'=>$i+1,'meta_input'=>['_rl_data'=>$data]]);
    wp_insert_comment(['comment_post_ID'=>$id,'comment_approved'=>1,'comment_author'=>['Sam','Andrea','Jamie','Tyler','Nora','Ana'][$n],
        'comment_content'=>$review,'comment_meta'=>['stars'=>5,'_sample'=>1]]);
}