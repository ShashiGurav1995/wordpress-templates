<?php
defined('ABSPATH') || exit;

// business, name, base, since, reply, languages, disabled-led, credentials, credentials checked, story
function lvw_demo_providers(){
    $ins=fn($n)=>['insurance'=>'Hiscox, policy PL-'.$n];
    return [
        ['Kennet Rise Stays','Harriet C.','bath','2017','within a few hours','English',0,$ins('448210'),1,'Two garden flats below our Georgian terrace, rebuilt in 2017 after my dad’s stroke so the whole family could stay together. Everything is on one level, from the drop-off bay to the garden.'],
        ['Fellside Level Lodges','Owen D.','lake-district','2014','within a day','English',0,$ins('302177'),1,'Four timber lodges on the east shore of Windermere, linked by a level boardwalk to the water. Two are fully adapted, and we keep an all-terrain wheelchair for the lakeside paths.'],
        ['Porthmeor Access Cottages','Tamsin R.','cornwall','2019','within an hour','English',1,$ins('519034'),1,'I’m a wheelchair user and a St Ives local. Our cottage is the one I wished existed when I came home from rehab: flat from the car to the sea-view sofa.'],
        ['Kerbside Cabs London','Dev P.','london','2011','within an hour','English, Hindi, Gujarati',0,$ins('210988')+['phv'=>'Transport for London, operator 7712'],1,'Six purpose-built accessible taxis with side ramps and swivel seats. Every driver is trained in wheelchair securing and sighted guiding.'],
        ['Taff Valley Access Travel','Rhys M.','cardiff','2021','within a few hours','English, Welsh',0,$ins('604412')+['phv'=>'Cardiff Council, operator PH-0391'],0,'We meet you on the platform with a ramp, take your luggage, and drive you to your hotel in a rear-entry wheelchair-accessible car.'],
        ['Closewise Tours','Morag L.','edinburgh','2016','within a few hours','English',0,$ins('377120'),1,'Old Town walks that skip the steps. We spent a winter measuring every close and wynd off the Royal Mile so you don’t have to.'],
        ['Handshape Heritage','Ellie W.','york','2018','within a day','British Sign Language, English',1,$ins('451889'),1,'Deaf-led heritage tours in British Sign Language, with a spoken English interpreter when hearing friends come along.'],
        ['Sulis Described Walks','Nadia K.','bath','2020','within a few hours','English, French',0,$ins('588301'),1,'Audio-described walks through Roman and Georgian Bath, with replica objects to hold and a hearing loop on every tour.'],
        ['Sandwheel Cornwall','Kit B.','cornwall','2015','within an hour','English',0,$ins('266015')+['dbs'=>'Enhanced DBS 001784452291, issued 2025'],1,'Beach wheelchairs delivered to the sand at Newquay, Perranporth and St Ives, plus trained personal assistants for a full day by the sea.'],
        ['Prom & Roll Brighton','Sam A.','brighton','2013','within a few hours','English',0,$ins('190543'),1,'Mobility scooters and powerchairs to hire by the day, collected from our shop on the level seafront or delivered to your hotel.'],
        ['Hireworthy Mobility','Ade O.','london','2012','within an hour','English, Yoruba',0,$ins('233871'),1,'Folding scooters and travel wheelchairs delivered to hotels across zones 1 to 3, set up and explained in person.'],
        ['Guidewell Companions','Lena F.','london','2019','within a few hours','English, Polish',0,$ins('497762')+['dbs'=>'Enhanced DBS 001912337465, issued 2026'],1,'Trained sighted guides and travel companions for blind and partially sighted visitors. We describe as we go and we’re happy around guide dogs.'],
        ['Lakeline Adaptive Water','Joe H.','lake-district','2017','within a day','English',1,$ins('358640'),1,'A level-boarding launch on Windermere with space for two wheelchairs, skippered by a former adaptive rowing coach.'],
        ['Towpath Level Cruises','Priya S.','london','2016','within a day','English, Bengali',0,$ins('412265'),1,'A wide-beam boat on Regent’s Canal with a platform lift, an accessible toilet and a heated saloon.'],
        ['Waymark Access Planning','Callum J.','edinburgh','2020','within a day','English, basic BSL',1,$ins('639108'),1,'I’ve planned trips around my own power chair for fifteen years. I’ll build yours around your needs and check every link in the chain.'],
    ];
}

// provider, category, place, title, price, capacity, days, start hour, minutes, minimum, largest group, features, door cm, steps, bed cm, ramp kg,
// surface, access statement, may not suit, included, private meeting point, description, photo, rating, count, accurate %, access checked, reviews
function lvw_demo_services(){
    $all=LVW_DAYS;
    return [
        [0,'stays','bath','Step-free garden flat with ceiling hoist',118,1,$all,0,0,2,0,['step_free','wheelchair','roll_in_shower','hoist','toilet','dog','parking','charging'],92,0,52,0,
            'Level paving from the drop-off bay, 25 m',
            'A level drop-off bay outside, then a 25 m paved path to the flat. Every doorway is at least 92 cm wide. The bedroom has a ceiling track hoist over a profiling bed (52 cm, adjustable from 40 to 80 cm), and the wet room has a fold-down shower seat, grab rails and a raised toilet.',
            'Kitchen worktops are standard height. The garden slopes down to the lawn at 1:12.',
            'Hoist slings on request, shower chair, bed rails, carer’s fold-out bed',
            '14 Kennet Rise, Bath. The key safe code is sent the day before you arrive.',
            'A one-bedroom garden flat below a Georgian terrace, ten minutes by accessible taxi from Bath Spa station. Sleeps two, plus a fold-out bed for a carer.',
            'bath-flat.webp',4.9,46,96,1,[['Georgia M.',5,'yes','The hoist and bed were exactly as described. My husband slept better than he does at home.'],['Paul T.',5,'yes','Measured, honest and spotless. We’ve booked again for the spring.']]],
        [1,'stays','lake-district','Lakeside lodge with a level wet room',165,2,$all,0,0,2,0,['step_free','wheelchair','roll_in_shower','toilet','parking','quiet','charging'],90,0,55,0,
            'Level boardwalk from parking to lodge and lake, 40 m',
            'Parking bays next to each adapted lodge, then a level 40 m boardwalk to the door and on to the shore. Doors are 90 cm wide throughout, the open-plan living area has a 180 cm turning circle, and the wet room has a fold-down seat and lever taps. Beds are 55 cm high with space on both sides.',
            'There’s no hoist on site, but we can arrange one from a local hire company. The nearest Changing Places toilet is in Bowness, three miles away.',
            'Bed linen, towels, logs for the stove',
            'Fellside Level Lodges, east shore road, Windermere. Check in from 16:00 at lodge 1.',
            'Two adapted timber lodges on a quiet stretch of the Windermere shore, each sleeping four, with a deck over the water and a wood-burning stove.',
            'lake-lodge.webp',4.8,61,94,1,[['Anil S.',5,'yes','Rolling straight from the lodge onto the jetty with a coffee was the highlight of our year.'],['Rachel B.',4,'mostly','Lovely lodge. The boardwalk has a small lip at one joint, which they’ve promised to fix.']]],
        [2,'stays','cornwall','Harbour-view cottage with ground-floor living',135,1,$all,0,0,3,0,['step_free','wheelchair','roll_in_shower','toilet','dog','quiet'],85,0,58,0,
            'Short ramp at the front door, 1:15 over 2 m',
            'A 2 m ramp at 1:15 leads to an 85 cm front door with a flush threshold. The bedroom, wet room and living room are all on the ground floor. The wet room has a roll-in shower with a wall-mounted seat and a basin you can roll under.',
            'The streets around St Ives harbour are steep and cobbled. One reserved parking bay is 20 m from the door on level ground.',
            'Welcome hamper, beach wheelchair loan by arrangement',
            'Porthmeor Access Cottages, St Ives. Tamsin meets you at the parking bay.',
            'A fisherman’s cottage converted for step-free living, with harbour views from the bed and the sofa. Sleeps two.',
            'harbour-cottage.webp',5,33,98,1,[['Joanne K.',5,'yes','Tamsin thinks of everything. The roll-under basin and the view are both perfect.'],['Mike D.',5,'yes','Exactly as measured. We tested every door with our chair and it fitted with room to spare.']]],
        [3,'transfers','london','Accessible taxi transfer, Heathrow to central London',68,4,$all,0,0,1,0,['wheelchair','step_free','dog'],79,0,0,350,
            'Side-entry ramp, 79 cm door opening',
            'Purpose-built accessible taxis with a side ramp rated to 350 kg, a 79 cm door opening and 132 cm of headroom. Wheelchairs travel forward-facing with four-point restraints and a lap belt. A swivel seat helps anyone who prefers to transfer.',
            'Powered wheelchairs wider than 70 cm or longer than 120 cm may not fit. Tell us your chair’s size when you book.',
            'Meet and greet in arrivals, luggage help, child seats on request',
            'Your driver meets you in arrivals holding a Levelwend board and messages you when you land.',
            'A fixed-price transfer from any Heathrow terminal to central London, in a purpose-built accessible taxi for up to five passengers.',
            'london-cab.webp',4.9,128,97,1,[['Sunita R.',5,'yes','The driver secured my chair properly and checked twice. Fixed price, no surprises.'],['Owen G.',5,'yes','Waiting in arrivals despite a two-hour delay. Brilliant.']]],
        [4,'transfers','cardiff','Station ramp assistance and step-free transfer',45,3,$all,0,0,1,0,['wheelchair','step_free','dog','easy_read'],82,0,0,300,
            'Rear-entry ramp, 82 cm wide',
            'We meet you at the train door with a portable ramp, help with luggage along the platform, and drive you to your hotel in a rear-entry wheelchair-accessible car with an 82 cm ramp rated to 300 kg. Cardiff Central has lifts to every platform.',
            'One wheelchair per car. Scooters need to fold, or you’ll need to transfer to a seat.',
            'Platform meet, luggage help, journey to any Cardiff hotel',
            'We meet you at the train door. Send us your coach number on the day.',
            'For travellers arriving by train who want one person to handle the ramp, the bags and the drive to the hotel.',
            'rail-companion.webp',4.7,22,92,0,[['Beth L.',5,'yes','Rhys was on the platform before the doors opened. Made my first solo trip easy.'],['Tom A.',4,'mostly','Good service. The car was a different model from the one pictured but just as accessible.']]],
        [5,'tours','edinburgh','Step-free Royal Mile and Old Town walk',32,10,['Tue','Thu','Sat'],10,150,1,8,['step_free','wheelchair','loop','dog','toilet'],120,0,0,0,
            'Pavements and some smooth setts; the steepest stretch is 1:10 for 60 m',
            'The route stays on the Royal Mile and the flattest closes, with no steps anywhere. The narrowest point is a 120 cm gateway into Dunbar’s Close Garden. The guide wears a portable hearing loop, and we stop at two accessible toilets on the way.',
            'The Royal Mile slopes downhill all the way, so we walk down. We can book an accessible taxi back up. Some sections are setts, which feel bumpy in a manual chair.',
            'Guide, portable hearing loop, large-print map',
            'Outside St Giles’ Cathedral, by the Heart of Midlothian. The guide wears a yellow scarf.',
            'Two and a half hours of Old Town history at an easy pace, planned around ramps, dropped kerbs and rest stops.',
            'royal-mile.webp',4.9,87,95,1,[['Fiona W.',5,'yes','Morag knew every dropped kerb. I’ve never seen so much of Edinburgh in my chair.'],['Hugh P.',5,'mostly','Great tour. The setts were bumpier than I expected, but we were warned.']]],
        [6,'tours','york','BSL-led York Minster and Shambles tour',28,12,['Sat','Sun'],11,120,1,6,['bsl','step_free','wheelchair','easy_read','dog'],110,0,0,0,
            'Flagstones and smooth paving; level access through the Minster’s south door',
            'Led in British Sign Language by a Deaf guide. The Minster has step-free access through the south door, and the route through the Shambles avoids the narrowest passages. The narrowest point is 110 cm.',
            'The Minster tower and crypt aren’t included because both have steps. The Shambles can be crowded at weekends.',
            'Deaf guide, Minster entry, Easy Read route card',
            'Outside the south door of York Minster, by the Constantine statue.',
            'A two-hour tour of York’s medieval centre in BSL, from the Minster’s stained glass to the overhanging timbers of the Shambles. Hearing friends are welcome, and we bring an interpreter for groups that need one.',
            'york-bsl.webp',5,41,99,1,[['Deaf traveller, Leeds',5,'yes','A whole tour in BSL with no lag and no missed jokes. Ellie is a natural storyteller.'],['Marie H.',5,'yes','We’re a mixed Deaf and hearing family and everyone loved it.']]],
        [7,'tours','bath','Audio-described Roman Baths and Abbey walk',38,8,['Wed','Fri','Sun'],14,120,1,4,['audio','loop','dog','step_free','toilet'],90,0,0,0,
            'Level walkways inside the Baths, with a lift between floors',
            'The Roman Baths have lifts to every level and step-free walkways around the Great Bath. Our guide describes everything you pass, and you can handle replica coins, tiles and a curse tablet. A hearing loop runs throughout.',
            'The edge of the Great Bath is uneven stone. Wheelchair users can see it from the terrace above, which is level.',
            'Roman Baths entry, guide, replica objects, tactile map',
            'Abbey Churchyard, outside the Roman Baths entrance. Look for the green umbrella.',
            'An audio-described afternoon in Roman and Georgian Bath for blind and partially sighted visitors and the people they travel with.',
            'roman-baths.webp',4.8,29,96,1,[['Graham E.',5,'yes','Holding a replica curse tablet while Nadia described the inscription was unforgettable.'],['Ruth O.',4,'yes','Excellent describing. It was busy, but the loop kept everything clear.']]],
        [8,'equipment','cornwall','Beach wheelchair hire, delivered to the sand',25,4,$all,0,0,1,0,['wheelchair'],0,'',0,150,
            'Balloon tyres that float on soft sand',
            'Our beach wheelchairs have wide balloon tyres that float on soft sand, a reclining backrest and removable armrests for side transfers. We deliver to the top of the slipway at Newquay, Perranporth or St Ives and show you how it works. One floating model can go into shallow water.',
            'Beach wheelchairs need someone to push them. They take users up to 150 kg.',
            'Delivery and collection, sun canopy, cup holder',
            'We meet you at the beach car park you choose. Send us the beach and time.',
            'Day hire of a beach wheelchair with balloon tyres, so you can get onto the sand and down to the water with family or friends.',
            'beach-wheelchair.webp',4.9,74,97,1,[['Lucy N.',5,'yes','My son got to the water’s edge for the first time. Kit was kind and quick.'],['Darren F.',5,'yes','Delivered on time and easy to push on soft sand.']]],
        [9,'equipment','brighton','Seafront mobility scooter hire',22,6,$all,0,0,1,0,['step_free','charging'],0,0,0,136,
            'Level seafront promenade, 5 km',
            'Class 2 scooters for the pavement and promenade, with a top speed of 4 mph and a 15-mile range. The seafront is level from Hove Lawns to the Palace Pier, with dropped kerbs at every crossing. We charge the battery overnight and fit a basket.',
            'Scooters take users up to 136 kg, and you’ll need to transfer onto the seat.',
            'Fully charged battery, basket, rain cape, lock',
            'Collect from our shop in the seafront arches, or we deliver to your hotel lobby.',
            'Explore Brighton seafront at your own pace on a mobility scooter, by the day or the week.',
            'seafront-scooter.webp',4.7,58,93,1,[['Pat M.',5,'yes','Ran all day on one charge, from Hove to the Marina and back.'],['Ian R.',4,'mostly','Good scooter. One crossing near the pier had no dropped kerb, so we went round.']]],
        [10,'equipment','london','Folding scooter delivered to your London hotel',30,5,$all,0,0,1,0,['charging'],0,'',0,115,
            'Folds to 61 cm for taxis and lifts',
            'Lightweight folding scooters that fit in a taxi boot and a standard hotel lift. We deliver, unfold and show you the controls, then collect at the end. The lithium battery is approved for flights if you’re travelling on.',
            'Folding scooters are best on pavements. They aren’t suited to cobbles or grass. Users up to 115 kg.',
            'Delivery and collection in zones 1 to 3, charger, basket',
            'Delivered to your hotel reception at the time you choose.',
            'A folding mobility scooter brought to your hotel and set up for you, for a day or a fortnight in London.',
            'scooter-hire.webp',4.8,66,95,1,[['Carol S.',5,'yes','Folded into every black cab we took. Ade explained it twice, patiently.'],['Jim W.',5,'yes','Saved our London trip. My knees couldn’t have done the museums without it.']]],
        [1,'equipment','lake-district','All-terrain wheelchair for lakeside paths',35,3,$all,0,0,1,0,['wheelchair'],0,'',0,120,
            'Handles gravel, grass and forest tracks up to 1:6',
            'A powered all-terrain wheelchair on tracks, for the lakeside and woodland paths around Windermere. It climbs slopes up to 1:6 and handles gravel, grass and roots. We set it up at the lodge or the Bowness car park and give you route cards for three accessible paths.',
            'You need to be able to transfer onto the seat. It isn’t for use on roads.',
            'Fully charged battery, route cards, waterproof cover',
            'Collect from Fellside Level Lodges reception.',
            'Day hire of a tracked all-terrain wheelchair, so you can follow the lake shore and woodland paths that a standard chair can’t.',
            'lake-path.webp',4.9,37,97,1,[['Chris V.',5,'yes','Up a forest track to a viewpoint I last saw before my accident. Worth every penny.'],['Nina J.',5,'yes','Route cards were spot on about gradients.']]],
        [11,'assist','london','Sighted guide and companion for a day in London',24,2,$all,0,0,2,0,['audio','dog'],0,'',0,0,
            '',
            'Our guides are trained in sighted guiding and audio description. They meet you at your hotel or station, guide you on the Underground and buses, and describe sights, menus and signs as you go. Guide dogs are welcome, and we know the step-free Tube stations.',
            'Guides don’t provide personal care. For help with dressing or the toilet, book a personal assistant.',
            'Guide for the hours you book, route planning on the day',
            'Your guide meets you at your hotel or station. Agree the place in messages.',
            'A trained sighted guide for sightseeing, shopping or appointments, booked by the hour.',
            'sighted-guide.webp',5,52,98,1,[['Ahmed Y.',5,'yes','Lena described the Tate so well I could picture every room.'],['Kath B.',5,'yes','My guide dog liked her too.']]],
        [8,'assist','cornwall','Personal assistant for a supported beach day',26,2,$all,0,0,3,0,['wheelchair','toilet'],0,'',0,0,
            '',
            'A DBS-checked personal assistant trained in moving and handling, personal care and beach wheelchair use. They can help with transfers, pushing on sand, sun cream, eating and the toilet. We know which Cornish beaches have accessible toilets and Changing Places facilities.',
            'We don’t use hoists on the beach. Our assistants help with standing transfers and use a transfer board.',
            'Personal assistant, beach wheelchair, picnic blanket',
            'We meet you at the beach car park. Agree the beach in messages.',
            'A trained personal assistant for a day at the beach, so the people you travel with can relax too.',
            'beach-day.webp',4.9,24,96,1,[['Sarah P.',5,'yes','The first family holiday where I wasn’t the carer all day.'],['Neil C.',5,'yes','Professional and fun. Knew exactly which beach to choose.']]],
        [12,'activities','lake-district','Level-boarding boat trip on Windermere',30,8,['Mon','Wed','Sat'],13,90,1,6,['wheelchair','step_free','toilet','dog'],95,0,0,400,
            'Level pontoon boarding through a 95 cm gate',
            'Boarding is level from a floating pontoon through a 95 cm gate, with a ramp rated to 400 kg that adjusts to the water level. Two wheelchair spaces have tie-downs at the front of the cabin, with windows at seated eye level. There’s an accessible toilet on board.',
            'In strong wind we may shorten the trip or change the route. The cabin is heated, but the deck can be cold.',
            'Skipper, hot drinks, blankets, binoculars',
            'Lakeline pontoon, Bowness Bay, opposite the information centre.',
            'A 90-minute trip across Windermere to the islands and the wooded western shore, in a boat built so wheelchair users can take the helm too.',
            'windermere-boat.webp',4.9,44,97,1,[['Graham T.',5,'yes','I steered a boat for the first time in thirty years. Joe is a star.'],['Liz A.',5,'yes','Level boarding exactly as described, even with the water high.']]],
        [13,'activities','london','Accessible Regent’s Canal cruise',22,12,['Thu','Sat','Sun'],11,120,1,8,['wheelchair','step_free','toilet','loop','quiet'],90,0,0,300,
            'Platform lift from the towpath',
            'A wide-beam boat with a platform lift from the towpath, rated to 300 kg, and a 90 cm entrance. Inside are two wheelchair spaces by the windows, an accessible toilet and a hearing loop for the commentary. Sunday morning trips are quieter, with the commentary turned down.',
            'The towpath at Little Venice is shared with cyclists. We meet you at the gate and go down together.',
            'Two-hour cruise, commentary, tea and cake',
            'Little Venice, Warwick Crescent towpath gate. The crew wear green jackets.',
            'Two hours along Regent’s Canal from Little Venice to Camden, past the zoo and the houseboats, on a boat with a platform lift.',
            'canal-boat.webp',4.8,39,95,1,[['Ama K.',5,'yes','The quiet Sunday trip was perfect for my autistic daughter.'],['Bob H.',4,'yes','Lovely trip and cake. The lift is slow but very steady.']]],
        [14,'planning','edinburgh','Accessible trip plan with a disabled travel planner',85,2,['Mon','Tue','Wed','Thu','Fri'],0,0,1,0,['easy_read','bsl'],0,'',0,0,
            '',
            'An hour on video or phone with captions, or in BSL with an interpreter. Callum then sends a written plan in plain English or Easy Read, with step-free routes, accessible rooms he has checked, transfer firms, equipment hire and Changing Places toilets on the way.',
            'Plans cover the UK and Ireland. Callum doesn’t book on your behalf.',
            'One-hour call, written plan, a follow-up message a week before you travel',
            'A video call link is sent after confirmation.',
            'A personal accessible itinerary for a UK trip, planned by someone who travels with a power chair.',
            'trip-planning.webp',5,19,100,1,[['Jen R.',5,'yes','Callum found a hotel with a ceiling hoist I didn’t know existed.'],['Victor L.',5,'yes','The Easy Read plan meant my brother could follow the trip himself.']]],
    ];
}

function lvw_demo_install(){
    if(lvw_posts('service',['post_status'=>'any','numberposts'=>1]))lvw_error('Load the samples on a site with no services.');
    if(get_template()!=='levelwend')lvw_error('Activate the Levelwend theme first.');
    if(get_option('blog_public'))lvw_error('Turn on “Discourage search engines” under Settings → Reading before loading sample data.');
    $providers=[];
    foreach(lvw_demo_providers() as $i=>[$business,$name,$base,$since,$reply,$languages,$led,$creds,$verified,$story]){
        $uid=wp_insert_user(['user_login'=>'demo_levelwend_'.$i,'user_email'=>'provider'.$i.'@levelwend.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($business).'-sample','role'=>'lvw_provider']);
        if(is_wp_error($uid))lvw_error($uid->get_error_message());
        foreach(compact('business','base','since','reply','languages','led','creds','verified','story')+['sample'=>1] as $k=>$v){
            if($v!=='' && $v!==0)update_user_meta($uid,'lvw_'.$k,$v);
        }
        $providers[$i]=$uid;
    }
    foreach(lvw_demo_services() as $n=>[$pi,$cat,$place,$title,$price,$cap,$days,$start,$minutes,$min,$max,$features,$door,$steps,$bed,$kg,$terrain,$statement,$limits,$includes,$meeting,$about,$photo,$rating,$count,$accurate,$checked,$reviews]){
        $id=wp_insert_post(['post_type'=>'lvw_service','post_status'=>'publish','post_author'=>$providers[$pi],'post_title'=>$title,'post_content'=>$about,
            'post_date'=>wp_date('Y-m-d H:i:s',time()-(17-$n)*86400)]);
        $fields=['cat'=>$cat,'place'=>$place,'price'=>$price,'cap'=>$cap,'days'=>$days,'start'=>$start,'duration'=>$minutes,'min'=>$min,'max'=>$max,'features'=>$features,
            'door_cm'=>$door,'steps'=>$steps,'bed_cm'=>$bed,'chair_kg'=>$kg,'terrain'=>$terrain,'statement'=>$statement,'limits'=>$limits,'includes'=>$includes,'meeting'=>$meeting,
            'photo'=>$photo,'approved'=>1,'sample'=>1,'sample_rating'=>$rating,'sample_count'=>max(0,$count-count($reviews)),'sample_accurate'=>$accurate];
        if($checked)$fields['access_checked']=wp_date('Y-m-d');
        foreach($fields as $k=>$v)lvw_set($id,$k,$v);
        foreach($reviews as $j=>[$who,$stars,$accuracy,$text]){
            $r=wp_insert_post(['post_type'=>'lvw_review','post_status'=>'publish','post_author'=>0,'post_parent'=>$id,'post_title'=>$who,'post_content'=>$text,
                'post_date'=>wp_date('Y-m-d H:i:s',time()-($n*3+$j*11+2)*86400)]);
            lvw_set($r,'stars',$stars);
            lvw_set($r,'accuracy',$accuracy);
            lvw_set($r,'sample',1);
        }
        // Some places are already taken on the next open dates, so calendars show a realistic mix.
        $p=get_post($id);
        $i=0;
        foreach(lvw_calendar($p,14) as $date=>$free){
            if($free<0)continue;
            $taken=[$cap,(int)ceil($cap/2),0,max(0,$cap-1),0,(int)floor($cap/3),0][$i++%7];
            if($taken)update_option(lvw_cap_key($id,$date),min($cap,$taken),false);
        }
    }
}

function lvw_demo_remove(){
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(lvw_posts('service',['post_status'=>'any','meta_key'=>'_lvw_sample','meta_value'=>1,'fields'=>'ids']) as $id)wp_delete_post($id,true);
    foreach(get_users(['meta_key'=>'lvw_sample','meta_value'=>1,'fields'=>'ID']) as $uid)wp_delete_user((int)$uid);
}
