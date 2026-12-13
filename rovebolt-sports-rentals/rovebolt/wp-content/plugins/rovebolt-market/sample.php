<?php
defined('ABSPATH') || exit;
WP_CLI::add_command('rovebolt sample',function(){
    if(get_option('blog_public') || get_option('rb_demo') || get_posts(['post_type'=>['rb_shop','rb_gear'],'numberposts'=>1,'post_status'=>'any'])) WP_CLI::error('Use an empty catalogue with indexing discouraged.');
    $shops=[];
    foreach([
        ['Miles Parker','I ride the Front Range most weekends. My garage has a mix of mountain and gravel bikes, plus a few sets for the courts.'],
        ['Elena Brooks','I spend summers on the water and winters on skis. My gear is available for local pickup around Denver.'],
        ['Sam Lane','I lend out the camping and climbing gear I use on trips across Colorado. Send a message about fit or pack size.'],
        ['Avery Chen','I share gear for golf, indoor workouts and racket sports. Happy to arrange pickup before work.']
    ] as $n=>[$name,$bio]){
        $user=wp_insert_user(['user_login'=>'rb_sample_'.($n+1),'display_name'=>$name,'user_pass'=>wp_generate_password(48),'user_email'=>'owner'.$n.'@rovebolt.test','role'=>'rb_owner']);
        if(is_wp_error($user)) WP_CLI::error($user->get_error_message());
        $id=wp_insert_post(['post_type'=>'rb_shop','post_status'=>'publish','post_title'=>$name,'post_content'=>$bio,'post_author'=>$user]);
        rb_set($id,['sample'=>1]);
        $shops[]=[$id,$user];
    }
    $items=[
        ['Full-Suspension Mountain Bike',0,0,2,48,'Medium trail bike with 29-inch wheels, hydraulic disc brakes and flat pedals. Includes a spare tube and mini pump.','The suspension felt smooth on the rocky trails around Golden.'],
        ['Paddle Board Duo',1,1,0,38,'Two wide all-around paddle boards with adjustable paddles, leashes and a carry bag for each board.','Both boards were ready for our weekend at the lake.'],
        ['Alpine 2-Person Tent',2,2,1,22,'A lightweight two-person dome tent with mesh inner, rain fly, poles, stakes and a footprint. Packs down into one bag.','The tent was clean and had plenty of space for our packs.'],
        ['Tennis Racket Set',3,3,0,16,'Two adult graphite rackets with medium grips, a tube of balls and a zippered carry case.','Fresh grips and an easy handoff right by the courts.'],
        ['All-Mountain Ski Package',1,4,3,42,'A pair of 170 cm all-mountain skis with bindings and adjustable poles. Boots are rented separately.','The size was perfect and the edges were in great shape.'],
        ['Golf Club Set & Stand Bag',3,5,4,34,'Right-handed driver, fairway wood, irons, pitching wedge and putter in a lightweight stand bag.','A solid set for an afternoon round.'],
        ['Climbing Shoes & Chalk Bag',2,6,1,12,'Neutral fit climbing shoes, US size 9, with a soft lined chalk bag and adjustable belt.','Shoes matched the listed size and looked almost new.'],
        ['Adjustable Dumbbell Pair',3,7,5,14,'Two adjustable dumbbells with storage trays. Each adjusts from 5 to 50 pounds.','The weights worked well in a small apartment.'],
        ['Solo Touring Kayak',1,1,3,36,'A ten-foot recreational kayak with an adjustable seat, storage hatch and two-piece paddle.','Everything was ready at the arranged pickup time.'],
        ['Gravel Adventure Bike',0,0,0,39,'Drop-bar gravel bike with a 54 cm frame, 40 mm tires and a frame bag.','Great ride on both paved paths and gravel.'],
        ['Pickleball Starter Set',0,3,2,10,'Two midweight paddles and three outdoor balls with a sling bag for local court days.','Great paddles for a first game with friends.'],
        ['65L Trekking Backpack',2,2,1,15,'Overnight pack with an adjustable torso, hip pockets and a removable rain cover.','The hip pockets made it easy to reach my phone.']
    ];
    foreach($items as $i=>[$title,$o,$s,$a,$price,$desc,$review]){
        [$shop,$user]=$shops[$o];
        $id=wp_insert_post(['post_type'=>'rb_gear','post_status'=>'publish','post_title'=>$title,'post_content'=>$desc,'post_author'=>$user]);
        rb_set($id,['shop'=>$shop,'sample'=>$i+1,'price'=>$price,'sport'=>RB_SPORTS[$s],'area'=>RB_AREAS[$a],'condition'=>RB_CONDITIONS[$i%3]]);
        $comments=[$review,['Clear directions and a quick pickup.','Easy to reach and flexible with the return.','Everything matched the listing.','The owner answered our questions quickly.'][$i%4],['Good rental. I wish pickup had been earlier.','Would gladly rent this again.','Good value for our weekend trip.'][$i%3]];
        foreach($comments as $j=>$text){
            $rid=wp_insert_post(['post_type'=>'rb_review','post_status'=>'publish','post_title'=>['Jo T.','Alex B.','Rae D.','Drew M.','Lou K.','Kate J.'][($i+$j)%6],'post_content'=>$text]);
            rb_set($rid,['gear'=>$id,'stars'=>$j===2 && $i%3===0?4:5,'sample'=>1]);
        }
    }
    update_option('rb_demo',1);
    WP_CLI::success('Created four sample owners and twelve listings.');
});
