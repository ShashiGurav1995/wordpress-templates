<?php
defined('ABSPATH') || exit;
function rb_import(){
    $data=[
        ['Step-free Gaudí highlights tour','Barcelona, Spain',0,58,180,6,'Elena Costa','I guide small groups around Barcelona’s modernist landmarks in English and Spanish.',[0,1,2],'The 1.5 km route has curb cuts, rest stops and an accessible restroom. Tower entry is excluded.','Follow the stories behind Casa Batlló and the Sagrada Família on a private exterior tour. We take an adapted taxi between stops.','Elena sent a map of the curb cuts before we met.','We had plenty of time to rest and take pictures.'],
        ['Wheelchair-accessible airport transfer','Lisbon, Portugal',1,42,60,4,'Tiago Silva','I drive an adapted van between Lisbon airport and city hotels.',[0,1,6],'The rear ramp is 82 cm wide. One wheelchair position with tie-downs is available. Confirm chair size before booking.','Meet at arrivals and ride directly to your hotel. Includes assistance with bags and up to 30 minutes of waiting.','The ramp fit my chair and Tiago knew our hotel entrance.','Easy to find at arrivals.'],
        ['Sea-view suite with roll-in shower','Mallorca, Spain',2,135,1440,2,'Clara Vidal','I welcome guests to our family-run seaside apartments.',[0,1,2,5],'A lift serves the suite. Doors are 90 cm wide and the shower has a fold-down seat. The terrace has a 2 cm lip.','Enjoy one night in a quiet twin suite facing the Mediterranean. Breakfast and a late checkout are included.','The shower seat and rails were exactly where I expected.','We loved the view over breakfast.'],
        ['Old town travel companion','Florence, Italy',3,65,180,2,'Giulia Rossi','I help travelers plan relaxed mornings around Florence’s historic center.',[1,5,6],'We avoid steps and crowds. Some stone paving is uneven. Non-medical assistance only.','Meet at your hotel for company on a café stop, market visit or museum trip. Tickets and meals are separate.','Giulia found a quiet spot for lunch.','We adjusted our route as the streets filled up.'],
        ['Manual wheelchair day rental','Mallorca, Spain',4,24,1440,5,'Luca Marin','I deliver adjustable wheelchairs to hotels around Palma.',[1,0],'Choose a 42 or 46 cm seat. Foldable frames have removable footrests. For paved surfaces only.','Arrange delivery and pickup at your hotel. Each reservation includes a seat cushion.','Delivery was right on time.','The folding frame fit our car.'],
        ['Custom accessible itinerary session','Lisbon, Portugal',5,35,45,3,'Inês Rocha','I research transport and step-free routes for first-time visitors.',[0,1,5,4],'Remote appointment by voice or video with captions. Written plans are available in large print.','Plan a day in Lisbon together, including transit connections and a backup route. Receive a written plan after the call.','The backup route saved a long detour.','The large-print directions were useful.'],
        ['Seine river sightseeing cruise','Paris, France',0,39,90,8,'Camille Petit','I tell stories of the bridges and buildings along the Seine.',[0,1,2,4],'Board via a gangway at least 95 cm wide, subject to river level. Ask for live audio description.','Float past the Eiffel Tower and Île de la Cité with a small group. Your fare includes a soft drink.','I could see the river from my chair.','The bridge stories were my favorite.'],
        ['Adaptive tandem kayaking','Bled, Slovenia',0,72,120,4,'Maja Novak','I organize guided paddles for pairs at Lake Bled.',[0,5],'Level dock with a transfer bench. Participants must transfer into a kayak. A quieter morning slot is available.','Paddle along the wooded shore with a guide. A tandem kayak, supportive seating and life jackets are included.','The quiet start was ideal.','Really appreciated the extra setup time.'],
        ['London riverside orientation','London, UK',3,46,120,3,'Olivia Jones','I offer orientation walks for blind and low-vision visitors.',[4,6,0],'Verbal navigation cues and optional sighted guiding. Service dogs are welcome.','Get to know the South Bank and learn landmarks between bridges, transport stops and nearby attractions.','Detailed landmarks helped me return on my own.','Loved the descriptions of Tower Bridge.'],
        ['Quiet courtyard hotel room','Paris, France',2,119,1440,2,'Luc Morel','I manage accessible guest rooms near the Luxembourg Gardens.',[0,1,2,5],'Ground-floor room with a step-free wet room, grab rails and blackout curtains. Bed height is 52 cm.','One night in a double room with courtyard views and a continental breakfast.','The curtains kept the room dark.','Plenty of turning space.'],
        ['Low-floor airport shuttle','Barcelona, Spain',1,28,75,8,'Hugo Torres','We run small shared transfers to central Barcelona.',[0,1,6],'Kneeling bus with ramp and two wheelchair spaces. Confirm the number of wheelchair positions needed.','Share a trip from the airport to one of three central hotels. One suitcase per guest is included.','The driver was easy to spot.','Boarding was quick and relaxed.'],
        ['Art gallery tour in BSL','London, UK',0,54,90,5,'Amelia Patel','I lead art discussions in British Sign Language.',[3,0,2],'This tour runs in BSL. A lift links gallery levels and folding stools are available.','Discuss three favorite paintings at the National Gallery in a small group. General admission is included.','The discussion brought each painting to life.','We had a great view of the signing throughout.'],
    ];
    $names=['Noah','Sofia','Mila','Leon','Ana','Owen','Amir','Liv','Lea','Paul','Sam','Nina'];
    foreach($data as $i=>$row){
        [$title,$city,$type,$price,$duration,$capacity,$host,$bio,$tags,$access,$description,$first,$second]=$row;
        $photo=$i+1;
        $existing=get_posts(['post_type'=>'rb_activity','post_status'=>'any','meta_query'=>[['key'=>'_rb_demo','value'=>1],['key'=>'_rb_photo','value'=>$photo]]]);
        if($existing){wp_update_post(['ID'=>$existing[0]->ID,'post_status'=>'publish']);continue;}
        $id=wp_insert_post(['post_type'=>'rb_activity','post_title'=>$title,'post_status'=>'publish','post_content'=>$description,'menu_order'=>$photo]);
        if(!$id)continue;
        $category=array_keys(rb_categories())[$type];
        $features=array_map(fn($n)=>rb_features()[$n],$tags);
        $days=in_array($i,[0,7,11])?[2,3,4,5,6,7]:range(1,7);
        $demo=1;
        foreach(compact('city','price','duration','capacity','host','bio','access','features','category','photo','days','demo') as $key=>$value)rb_set($id,$key,$value);
        rb_review_add($id,$names[$i],5,$first,true);
        rb_review_add($id,$names[($i+5)%12],$i%3===1?4:5,$second,true);
    }
}
