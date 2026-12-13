<?php
defined('ABSPATH') || exit;
WP_CLI::add_command('bunkfern sample',function(){
    if(get_option('blog_public') || get_option('bf_demo') || get_posts(['post_type'=>'bf_room','post_status'=>'any','numberposts'=>1])) WP_CLI::error('Sample data requires an empty catalogue with search engine visibility disabled.');
    define('BF_INSTALL_SAMPLES',true);
    $hosts=[
        ['Maya Okafor','PhD student at Boston University','I have lived in Allston for four years and host one or two students each year. I keep the house calm on weeknights and love a shared Sunday breakfast.','within a few hours',['quiet','tidy']],
        ['Leo Brennan','Resident homeowner in Somerville','I teach high school science and rent out my top floor to graduate students. The house has a big garden, a friendly cat and a strict no-shoes rule.','within a day',['early','pets']],
        ['Priya Raman','Northeastern student on spring co-op','I am heading to a co-op placement in Seattle, so my rooms are free while I am away. My flatmates are easy-going and keen to meet you on a video call first.','within an hour',['social','tidy']],
        ['Ana Ruiz','Resident host in Jamaica Plain','We are a family of three living on the top two floors of our triple-decker. The garden-floor room has its own entrance and a shared veggie kitchen.','within a day',['veggie','pets']],
        ['Jonah Feld','MIT graduate student','I run a tidy two-bedroom flat in Cambridgeport. I study robotics, cook too much pasta and cycle everywhere.','within a few hours',['quiet','early']],
        ['Grace Liu','Berklee senior and house lead','Our Back Bay house is full of musicians. There are practice hours, a quiet floor and a shared calendar for the kitchen and laundry.','within an hour',['social','night']],
    ];
    $rooms=[
        [0,'Sunny private room two blocks from BU West','Allston','Boston University','Private room','Academic year',1150,1150,8,3,['quiet','tidy','smokefree'],['furnished','wifi','desk','transit'],1,1,'Large windows face the street, and there is a full-size bed, desk and wardrobe. The kitchen and two bathrooms are shared with three graduate students. The Green Line is a four-minute walk away.',30],
        [2,'Spring sublet with bay window near Northeastern','Fenway','Northeastern','Private room','Spring semester',1390,700,6,2,['social','night','smokefree'],['furnished','bills','wifi','laundry'],3,2,'My room has a bay window over a quiet side street, a queen bed and plenty of storage. Utilities and laundry are included. It’s a short walk to Northeastern and the Fens.',20],
        [1,'Quiet attic room with skylight in a resident home','Somerville','Tufts','Private room','12-month lease',1050,1050,12,1,['quiet','early','pets','veggie'],['bills','wifi','bike','desk'],7,3,'This top-floor room has a skylight, a reading nook and its own half bath. You will share the kitchen with me and my cat. There is covered bike storage and a bus to Tufts at the corner.',14],
        [5,'Shared bunk room in a music-friendly house','Back Bay','Berklee','Shared room','Academic year',780,400,9,5,['social','night'],['furnished','bills','wifi'],5,1,'A budget-friendly space in a shared twin bunk room with a lockable wardrobe for each person. The basement has a soundproofed practice room, with booking through the house calendar.',45],
        [4,'Ensuite room in Cambridgeport, walk to MIT','Cambridgeport','MIT','Ensuite room','Academic year',1620,1620,11,2,['quiet','tidy','early'],['furnished','ac','laundry','desk','wifi'],6,2,'A bright ensuite room with a double bed, standing desk and window air conditioning. The flat has in-unit laundry and a shared living room. You can walk to MIT along the river.',35],
        [3,'Garden-floor room in a Jamaica Plain triple-decker','Jamaica Plain','Northeastern','Private room','Fall semester',950,950,18,2,['veggie','pets','smokefree'],['bills','wifi','bike','transit'],9,3,'This room has its own entrance on the garden floor and a shared veggie kitchen. The Orange Line is a seven-minute walk away, with direct trains to Northeastern and Simmons.',60],
        [0,'Summer sublet studio in Brighton','Brighton','Boston University','Studio sublet','Summer sublet',1480,500,15,0,['quiet','smokefree'],['furnished','ac','wifi','transit'],2,1,'A compact furnished studio with a kitchenette, air conditioning and a desk by the window. It’s ideal for a summer research placement. The B line and the 57 bus are close by.',120],
        [2,'Bright room in a Mission Hill flat share','Mission Hill','Simmons','Private room','Academic year',1250,1250,7,3,['tidy','social','smokefree'],['wifi','laundry','desk','transit'],4,3,'A light-filled double room in a four-bedroom flat with in-unit laundry. It’s a short walk to Simmons, MassArt and the Longwood campuses. The kitchen is spotless thanks to our cleaning rota.',25],
        [5,'Desk-ready room with city views near Emerson','Back Bay','Emerson','Private room','12-month lease',1720,1720,10,2,['quiet','tidy'],['furnished','ac','desk','wifi','laundry'],8,2,'A fourth-floor room with a wide desk, ergonomic chair and city views. It sits on the quiet floor of our house, ten minutes’ walk from Emerson and the Common.',40],
    ];
    $reviews=[
        ['Exactly like the photos and the house is so calm during finals.',5,5,5,'stay'],
        ['The host answered every question before I signed. The room is great value for Allston.',5,4,5,'stay'],
        ['A friendly video call and an honest walkthrough of the noisy and quiet spots.',4,5,4,'viewing'],
        ['Good room, though the kitchen gets busy around 7 pm. The host is very fair about the deposit.',4,4,5,'stay'],
        ['Felt safe from the first message. They shared the address only after I accepted the viewing, which I liked.',5,5,5,'viewing'],
        ['Brilliant location and a lovely group of roommates.',5,5,4,'stay'],
        ['The room is a little smaller than I expected, but everything else was spot on.',4,3,5,'viewing'],
        ['The best sublet I have had in Boston. Clear house rules and fast replies.',5,5,5,'stay'],
    ];
    $names=['Hana K.','Diego M.','Sam W.','Amara N.','Lucas P.','Mei T.','Noah B.','Ines R.','Kofi A.','Zara H.'];
    $uids=[];
    foreach($hosts as $i=>[$name,$tagline,$about,$reply,$habits]){
        $uid=wp_insert_user(['user_login'=>'sample_host_'.($i+1),'user_pass'=>wp_generate_password(48),'role'=>'bf_host','display_name'=>$name,'first_name'=>$name,'user_email'=>'host'.($i+1).'@bunkfern.test','user_registered'=>gmdate('Y-m-d H:i:s',strtotime('-'.(8+$i*5).' months'))]);
        if(is_wp_error($uid)) WP_CLI::error($uid->get_error_message());
        foreach(['tagline'=>$tagline,'about'=>$about,'reply'=>$reply,'habits'=>$habits,'sample'=>1] as $k=>$v) update_user_meta($uid,'bf_'.$k,$v);
        $uids[]=$uid;
    }
    foreach($rooms as $i=>[$h,$title,$area,$campus,$type,$term,$rent,$deposit,$minutes,$housemates,$habits,$perks,$img,$common,$body,$avail]){
        $id=wp_insert_post(['post_type'=>'bf_room','post_status'=>'publish','post_title'=>$title,'post_content'=>$body,'post_author'=>$uids[$h]]);
        if(is_wp_error($id) || !$id) WP_CLI::error('Could not create a sample room.');
        bf_set($id,compact('area','campus','type','term','rent','deposit','minutes','housemates','habits','perks')+[
            'available'=>current_datetime()->modify("+$avail days")->format('Y-m-d'),
            'days'=>$i%2?[2,4,6]:[1,3,5,7],'start'=>$i%3?10:12,'end'=>$i%3?18:19,
            'sample'=>$img,'common'=>$common,'checked'=>1,
        ]);
        $n=[5,4,3,4,4,3,2,4,3][$i];
        for($j=0;$j<$n;$j++){
            [$text,$stars,$acc,$com,$kind]=$reviews[($i*3+$j)%count($reviews)];
            if($i===3 && $j===0) $stars=4;
            $r=wp_insert_post(['post_type'=>'bf_review','post_status'=>'publish','post_title'=>$names[($i+$j*3)%count($names)],'post_content'=>$text]);
            bf_set($r,['stars'=>$stars,'accuracy'=>$acc,'communication'=>$com,'kind'=>$kind,'room'=>$id]);
        }
    }
    update_option('bf_demo',1);
    flush_rewrite_rules();
    WP_CLI::success('Nine fictional Boston rooms from six sample hosts are ready.');
});
