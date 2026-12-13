<?php
defined('ABSPATH') || exit;

// kitchen, maker, town, licence, licence number, since, reply time, pickup days, story
function lwk_demo_makers(){
    return [
        ['Quillmeadow Creamery','Ines V.','Millbrook','Licensed dairy plant','D-4418','2016','within a few hours',['Wed','Sat'],'Forty Jersey cows, one cave dug into the hillside behind the barn. We make three cheeses and age them slowly. Saturday pickups come with a taste of whatever is ready.'],
        ['Kettlewren Preserves','Martha O.','Kingston','Home processor (NY cottage food)','HP-22071','2019','within an hour',['Thu','Sat','Sun'],'I cook jam in small copper pans, never more than eight jars at a time, with fruit from orchards along Route 9W. Less sugar than most, so the fruit comes first.'],
        ['Sawkill Crock','Daniel K.','Woodstock','Article 20-C licensed kitchen','20C-731552','2020','within a day',['Fri','Sat'],'Ferments from cabbages grown two miles away. Everything sits in stoneware crocks for at least three weeks before it goes into a jar.'],
        ['Esopus Ember Sauce Co.','Rafa G.','New Paltz','Article 20-C licensed kitchen','20C-748210','2021','within a few hours',['Tue','Fri','Sat'],'We grow eleven kinds of chili on a quarter acre and ferment most of them. Our sauces are bright first and hot second.'],
        ['Bluestone Hive','June A.','Saugerties','Home processor (NY cottage food)','HP-19544','2015','within a day',['Sat','Sun'],'Thirty hives on old bluestone quarry land. We extract twice a year and never heat or fine-filter the honey.'],
        ['Ridgefall Sugarhouse','Tom B.','Catskill','Article 20-C licensed kitchen','20C-702118','2012','within a day',['Sat'],'Third-generation sugarmakers boiling sap over a wood-fired evaporator. The dark robust grade is the late-season syrup we cook with at home.'],
        ['Ledgewater Bakehouse','Priya N.','Beacon','Home processor (NY cottage food)','HP-24109','2022','within an hour',['Wed','Fri','Sat'],'A two-deck oven in a converted garage, a starter named Hudson, and loaves that ferment for 36 hours. Pickup is from the side door.'],
        ['Gullyrock Chocolate','Theo M.','Cold Spring','Home processor (NY cottage food)','HP-23366','2021','within a few hours',['Thu','Sat'],'Bean-to-bar chocolate roasted and stone-ground in our kitchen, one origin at a time. Bars are tempered by hand.'],
        ['Fennel & Fig Salumeria','Lucia R.','Hudson','USDA-inspected facility','Est. 47102','2018','within a few hours',['Fri','Sat'],'Heritage pork from Columbia County farms, cured the slow way in a USDA-inspected room behind our shop.'],
        ['Milltown Pickle Works','Sam O.','Poughkeepsie','Article 20-C licensed kitchen','20C-755901','2023','within an hour',['Wed','Sat'],'Brine-cured pickles the way my grandmother made them, from Kirby cucumbers picked the morning before they go in the barrel.']
    ];
}

// maker, cat, title, unit, oz, price, batch, made days ago, batch size, left, wholesale, case, fulfil, dietary, ingredients, allergens, keeps, rating, count, description, photo, reviews
function lwk_demo_products(){
    $vegan=['Vegan','Gluten-free','Dairy-free','Nut-free'];
    return [
        [0,'cheese','Clothbound cheddar, aged 12 months','8 oz wedge',8,16,'B-24',9,60,22,11.5,12,['pickup','delivery','ship'],['Gluten-free'],'Pasteurized cow’s milk, cultures, salt, animal rennet','Milk','4 weeks refrigerated',4.9,64,'Bandaged in muslin and turned by hand for a year in our cave. Sharp and nutty with a crumbly, crystalline center. Cut to order on pickup days.','cheddar.webp',
            [['Hannah L.',5,'The best cheddar I’ve bought in the valley. Ines cut the wedge while I waited.'],['Marco D.',5,'Our shop sells out of this every week.']]],
        [0,'cheese','Ash-ripened goat cheese buttons','Pack of 3, 6 oz',6,13,'C-09',5,40,9,0,0,['pickup','delivery'],['Gluten-free'],'Pasteurized goat’s milk, vegetable ash, cultures, salt, rennet','Milk','3 weeks refrigerated',4.8,31,'Small fresh goat cheeses rolled in vegetable ash and ripened for ten days, so the rind is soft and the center still bright.','chevre.webp',
            [['Grace P.',5,'Lemony and creamy. Lovely on the cheese board.'],['Omar S.',4,'Delicious. I wish the pack were bigger.']]],
        [1,'preserves','Low-sugar raspberry jam','8 oz jar',8,9,'R-31',20,72,34,6,12,['pickup','ship'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Raspberries, cane sugar, lemon juice, pectin','','12 months sealed',4.9,88,'Hudson Valley raspberries cooked in eight-jar batches with about half the sugar of a standard jam. Each jar is labeled by hand with its batch date.','raspberry-jam.webp',
            [['Aisha K.',5,'Tastes like fresh raspberries, not candy.'],['Ben W.',5,'Shipped quickly and arrived well packed.']]],
        [1,'preserves','Seasonal jam sampler','4 × 4 oz jars',16,24,'S-07',12,30,4,0,0,['pickup','ship'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Strawberry rhubarb, sour cherry, peach ginger and blackberry jams: fruit, cane sugar, lemon juice, pectin','','12 months sealed',5,27,'Four small jars from this season’s batches. A good way to find a favorite, and an easy gift.','jam-sampler.webp',
            [['Lena M.',5,'Peach ginger is a revelation.'],['Chris T.',5,'Bought three for holiday gifts.']]],
        [2,'heat','Napa cabbage kimchi','16 oz jar',16,12,'K-40',8,48,19,8,6,['pickup','delivery'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Napa cabbage, daikon, scallion, garlic, ginger, gochugaru, sea salt, rice flour','','2 months refrigerated',4.8,52,'Vegan kimchi with a clean, bright heat. Fermented for three weeks, then jarred while it’s still crunchy.','kimchi.webp',
            [['Jae P.',5,'Close to my mother’s. That’s high praise.'],['Nina R.',4,'Great flavor. Spicier than I expected, in a good way.']]],
        [2,'heat','Caraway sauerkraut','24 oz jar',24,11,'SK-18',30,36,27,7.5,6,['pickup','delivery'],['Vegan','Gluten-free','Dairy-free','Nut-free','Organic ingredients'],'Organic green cabbage, sea salt, caraway seed','','3 months refrigerated',4.7,23,'Six weeks in the crock with toasted caraway. Tangy, crisp and raw, so it’s still alive when it reaches your table.','sauerkraut.webp',
            [['Pete G.',5,'Crunchy, sour and not too salty.'],['Maya F.',4,'Perfect with the Fennel & Fig salami.']]],
        [3,'heat','Mango habanero hot sauce','5 oz bottle',5,10,'MH-12',14,120,41,6.5,12,['pickup','delivery','ship'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Mango, habanero, carrot, apple cider vinegar, garlic, lime juice, salt','','12 months unopened',4.9,97,'Our best seller. Fruity first, with a habanero heat that builds and then fades. Made from peppers grown on our farm.','mango-habanero.webp',
            [['Derek H.',5,'I put this on everything.'],['Sofia L.',5,'Perfect balance of sweet and heat.']]],
        [3,'heat','Fermented hot sauce trio','3 × 5 oz bottles',15,27,'T-05',21,50,6,0,0,['pickup','ship'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Green: jalapeño, tomatillo. Red: fresno, garlic. Orange: habanero, carrot. All with salt and vinegar','','12 months unopened',4.8,40,'Three lacto-fermented sauces from mild to hot. Each one ferments for a month before blending.','hot-trio.webp',
            [['Leo B.',5,'The green one is incredible on eggs.'],['Kim A.',4,'Great gift set.']]],
        [4,'sweet','Raw wildflower honey','12 oz jar',12,14,'Summer 2026',60,200,63,9.5,12,['pickup','delivery','ship'],['Gluten-free','Dairy-free','Nut-free'],'Raw, unfiltered wildflower honey','Not for infants under one year','Keeps indefinitely. It may crystallize','4.9',112,'Summer honey from hives on clover, basswood and goldenrod. Raw and unfiltered, so expect it to crystallize. Warm the jar gently to loosen it.','honey.webp',
            [['Ruth C.',5,'Floral and deep. Nothing like supermarket honey.'],['Ade O.',5,'Helped my allergies, or at least I like to think so.']]],
        [5,'sweet','Dark robust maple syrup','16 oz bottle',16,18,'Spring 2026',230,300,118,12,12,['pickup','ship'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Pure maple syrup','','Refrigerate after opening',4.9,76,'Late-season Grade A dark robust syrup, boiled over wood. Strong caramel flavor for baking, glazing and pancakes.','maple.webp',
            [['Tess N.',5,'Deep, smoky flavor. We use it in everything.'],['Vic R.',5,'Arrived fast and well packed.']]],
        [6,'bakery','Country sourdough loaf','28 oz loaf',28,11,'FB-51',1,30,12,8,6,['pickup'],['Vegan','Dairy-free','Nut-free'],'Organic bread flour, whole wheat, rye, water, sea salt, sourdough starter','Wheat','Best within 4 days',5,58,'A 36-hour ferment, baked dark. Open crumb, thick crust, gently sour. Pick it up warm on bake days.','sourdough.webp',
            [['Elle J.',5,'The crust shatters perfectly. Worth the drive.'],['Max P.',5,'Still great toasted five days later.']]],
        [7,'chocolate','72% dark chocolate bar','2.5 oz bar',2.5,9,'CH-66',25,160,74,5.75,12,['pickup','ship'],['Vegan','Gluten-free','Dairy-free'],'Cacao beans, cane sugar, cocoa butter','Made in a kitchen that handles tree nuts','9 months',4.8,45,'Single-origin cacao from Tumaco, Colombia, roasted and stone-ground for three days. Notes of red fruit and toasted bread.','chocolate.webp',
            [['Ivy W.',5,'Smooth and fruity. Not bitter at all.'],['Sam K.',4,'Lovely bar. A bit pricey, but worth it.']]],
        [8,'cured','Fennel salami (finocchiona)','6 oz stick',6,17,'F-14',45,80,15,12.5,10,['pickup','delivery','ship'],['Gluten-free','Dairy-free'],'Pork, sea salt, fennel seed, black pepper, garlic, red wine, cultures, celery powder','','3 months refrigerated',4.9,39,'Tuscan-style salami with toasted fennel and a slow 45-day cure. Slice it thin.','salami.webp',
            [['Gio F.',5,'Tastes like Florence.'],['Dana R.',5,'Gone in one evening.']]],
        [9,'pantry','Garlic dill half-sours','32 oz jar',32,13,'P-22',10,40,3,9,6,['pickup','delivery'],['Vegan','Gluten-free','Dairy-free','Nut-free'],'Kirby cucumbers, water, sea salt, garlic, dill, mustard seed, black peppercorn','Mustard','6 weeks refrigerated',4.7,34,'New York deli half-sours: five days in brine, so they stay bright green and snappy. Kept cold from barrel to jar.','half-sours.webp',
            [['Mel G.',5,'Just like the Lower East Side.'],['Joe S.',4,'Great crunch, very garlicky.']]]
    ];
}

// maker, cat, title, price a seat, seats, days, start hour, minutes, includes, rating, count, description, photo, address, reviews
function lwk_demo_tastings(){
    return [
        [0,'cheese','Cheese cave walk and tasting',35,10,['Sat'],11,90,'Five cheeses, a cider pairing and a walk through the aging cave',4.9,42,'Walk through the milking barn and into the cave where our cheddar ages, then taste five cheeses at different ages with a local cider.','cave-tasting.webp','Quillmeadow Creamery, farm gate on Shunpike Road. Park by the red barn.',
            [['Rita M.',5,'Ines explained everything, and the cave smell is unforgettable.'],['Jon E.',5,'A perfect Saturday morning.']]],
        [6,'bakery','Sourdough starter class',65,8,['Sun'],10,180,'Your own starter, a shaped loaf to bake at home, and lunch',5,26,'Learn to feed and keep a starter, mix and fold a dough, and shape a loaf. You go home with a jar of starter and a loaf ready for your oven.','starter-class.webp','Ledgewater Bakehouse, side door of the garage at the end of the driveway.',
            [['Kara D.',5,'My first loaf at home actually worked!'],['Tim L.',5,'Priya is a patient, funny teacher.']]],
        [2,'heat','Kraut and kimchi fermentation workshop',55,12,['Sat'],14,150,'Two jars to take home and a tasting of six ferments',4.8,19,'Salt, pack and start two ferments of your own, then taste six of ours at different ages.','ferment-class.webp','Sawkill Crock kitchen, the barn behind the farmhouse. Sign in at the porch.',
            [['Luis A.',5,'Hands-on and fun. My kimchi is bubbling away.'],['Beth K.',4,'Great class. Bring an apron.']]],
        [8,'cured','Charcuterie and honey pairing night',48,14,['Fri'],18,120,'Six cured meats, three local honeys and a glass of cider',4.9,21,'An evening at the salumeria pairing our salami and coppa with honeys from Bluestone Hive. Small group, long table.','pairing.webp','Fennel & Fig Salumeria, back room. Enter from the alley gate.',
            [['Nora V.',5,'The honey and coppa combination was a surprise.'],['Abe J.',5,'Great company and generous portions.']]]
    ];
}

function lwk_demo_install(){
    if(lwk_posts('item',['post_status'=>'any','numberposts'=>1]))lwk_error('Load the samples on a site with no listings.');
    if(get_template()!=='larderwick')lwk_error('Activate the Larderwick theme first.');
    if(get_option('blog_public'))lwk_error('Turn on “Discourage search engines” under Settings → Reading before loading sample data.');
    $makers=[];
    foreach(lwk_demo_makers() as $i=>[$kitchen,$name,$town,$licence,$no,$since,$reply,$days,$story]){
        $uid=wp_insert_user(['user_login'=>'demo_larderwick_'.$i,'user_email'=>'maker'.$i.'@larderwick.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($kitchen).'-sample','role'=>'lwk_maker']);
        if(is_wp_error($uid))lwk_error($uid->get_error_message());
        foreach(['kitchen'=>$kitchen,'town'=>$town,'licence'=>$licence,'licence_no'=>$no,'since'=>$since,'reply'=>$reply,'days'=>$days,'story'=>$story,'verified'=>$i===9?'':1,'sample'=>1] as $k=>$v){
            if($v!=='')update_user_meta($uid,'lwk_'.$k,$v);
        }
        $makers[$i]=$uid;
    }
    $now=lwk_now();
    $add=function($m,$title,$about,$fields,$photo,$rating,$count,$reviews) use ($makers){
        $id=wp_insert_post(['post_type'=>'lwk_item','post_status'=>'publish','post_author'=>$makers[$m],'post_title'=>$title,'post_content'=>$about]);
        foreach($fields+['photo'=>$photo,'town'=>lwk_umeta($makers[$m],'town'),'approved'=>1,'sample'=>1,'sample_rating'=>$rating,'sample_count'=>max(0,$count-count($reviews))] as $k=>$v)lwk_set($id,$k,$v);
        foreach($reviews as [$who,$stars,$text]){
            $r=wp_insert_post(['post_type'=>'lwk_review','post_status'=>'publish','post_author'=>0,'post_parent'=>$id,'post_title'=>$who,'post_content'=>$text]);
            lwk_set($r,'stars',$stars);
            lwk_set($r,'sample',1);
        }
        return $id;
    };
    foreach(lwk_demo_products() as [$m,$cat,$title,$unit,$oz,$price,$batch,$ago,$size,$left,$ws,$case,$fulfil,$diet,$ingredients,$allergens,$keeps,$rating,$count,$about,$photo,$reviews]){
        $id=$add($m,$title,$about,['kind'=>'product','cat'=>$cat,'unit'=>$unit,'oz'=>$oz,'price'=>$price,'batch'=>$batch,'made'=>$now->modify('-'.$ago.' days')->format('Y-m-d'),
            'batch_size'=>$size,'wholesale'=>$ws,'case_qty'=>$case,'fulfil'=>$fulfil,'dietary'=>$diet,'ingredients'=>$ingredients,'allergens'=>$allergens,'keeps'=>$keeps],$photo,(float)$rating,$count,$reviews);
        update_post_meta($id,'_lwk_left',$left);
    }
    foreach(lwk_demo_tastings() as [$m,$cat,$title,$price,$seats,$days,$start,$minutes,$includes,$rating,$count,$about,$photo,$address,$reviews]){
        $id=$add($m,$title,$about,['kind'=>'tasting','cat'=>$cat,'price'=>$price,'seats'=>$seats,'days'=>$days,'start'=>$start,'duration'=>$minutes,'includes'=>$includes,'address'=>$address,'dietary'=>[]],$photo,(float)$rating,$count,$reviews);
        // Some seats are already taken on the next sessions, so the calendar shows a realistic mix.
        $i=0;
        foreach(array_keys(lwk_sessions(get_post($id),3)) as $date)update_option(lwk_seat_key($id,$date),[$seats-2,(int)($seats/2),3][$i++],false);
    }
}

function lwk_demo_remove(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/user.php';
    $items=lwk_posts('item',['post_status'=>'any','meta_key'=>'_lwk_sample','meta_value'=>1,'fields'=>'ids']);
    foreach($items as $id){
        foreach(get_posts(['post_type'=>['lwk_review','lwk_thread','lwk_report'],'post_status'=>'any','post_parent'=>$id,'numberposts'=>-1,'fields'=>'ids']) as $child)wp_delete_post($child,true);
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('lwk_seats_'.$id.'_').'%'));
        wp_delete_post($id,true);
    }
    foreach(get_users(['meta_key'=>'lwk_sample','meta_value'=>1,'fields'=>'ID']) as $uid)wp_delete_user((int)$uid);
}
