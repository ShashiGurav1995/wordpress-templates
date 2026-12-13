<?php
defined('ABSPATH') || exit;
WP_CLI::add_command('furrowkin sample',function(){
    if(fk_posts('farm',['post_status'=>'any'])) WP_CLI::error('Sample setup requires an empty farm directory.');
    $farms=[
        ['Clover Bend Farm','Rhinebeck','We grow small batches of heirloom vegetables on the bend of the creek. Our favorite varieties make it back into the ground every spring.',['Wednesday','Saturday','Sunday'],'Red barn farm stand, 9 am to noon'],
        ['Orchard Hill','Red Hook','Three generations of our family tend these hillside orchards and berry rows. We pick for flavor and pack fruit by hand.',['Thursday','Friday','Saturday'],'Orchard gate, 10 am to 3 pm'],
        ['Willow Brook Farm','New Paltz','Our hens follow the cows across pasture. In the mornings we bake small batches of bread in the old dairy kitchen.',['Tuesday','Friday','Sunday'],'Farm shop, 8 am to 1 pm'],
        ['Meadowlark Apiary','Kingston','Our flower fields feed the bees from spring through fall. We cut bouquets in the cool of the morning and bottle honey by the season.',['Monday','Thursday','Saturday'],'Flower shed, 11 am to 4 pm']
    ];
    foreach($farms as $i=>[$name,$town,$story,$days,$pickup]){
        $uid=wp_insert_user(['user_login'=>'fk_example_'.$i,'user_email'=>'farm'.$i.'@furrowkin.invalid','user_pass'=>wp_generate_password(34),'role'=>'fk_seller','display_name'=>$name]);
        if(is_wp_error($uid)) WP_CLI::error($uid->get_error_message());
        $users[]=$uid;
        $ids[]=fk_create('farm',$name,$story,compact('town','pickup','days')+['image'=>'farm'.$i,'demo'=>1],0,'publish',$uid);
    }
    $items=[
        [0,'Heirloom Tomatoes',1,450,'lb','A colorful mix of ripe slicing tomatoes. Each pound includes a selection of red, gold or deep purple varieties.'],
        [1,'Sweet Strawberries',2,650,'pint','Hand-picked berries, packed in a single pint. Eat them fresh or fold them into a shortcake.'],
        [2,'Pasture-Raised Eggs',3,750,'dozen','A dozen brown and cream eggs from our mixed flock, packed in a paper carton.'],
        [0,'Rainbow Carrots',1,400,'bunch','Orange, purple and golden carrots with the greens still attached. Each bunch weighs about a pound.'],
        [2,'Country Sourdough',4,900,'loaf','A naturally leavened wheat loaf with a crisp crust and soft open crumb. Baked on pickup mornings.'],
        [3,'Wildflower Honey',5,1400,'jar','A twelve-ounce jar of golden honey from our flower fields. The floral notes change with every harvest.'],
        [0,'Butterhead Lettuce',1,350,'head','A whole head of delicate, buttery green leaves, cut early on pickup day.'],
        [3,'Field Zinnias',7,1800,'bouquet','Ten bright stems wrapped in kraft paper. Colors vary with the blooms in the field.'],
        [1,'Yellow Peaches',2,395,'lb','Fragrant yellow peaches from the hillside orchard. Two to four fruits per pound.'],
        [0,'Genovese Basil',6,300,'bunch','A generous bunch of tender basil, ready for pesto or a plate of sliced tomatoes.'],
        [0,'Sweet Corn',1,100,'ear','Sweet golden corn, sold in the husk by the ear. Picked on the morning of collection.'],
        [2,'Whole Milk',3,550,'quart','Pasteurized whole milk from our pasture herd. One quart in a glass bottle.'],
        [1,'Highbush Blueberries',2,600,'pint','Plump blueberries with a sweet-tart finish, sorted by hand into pints.'],
        [0,'Cherry Belle Radishes',1,325,'bunch','A crisp, peppery bunch of red radishes with edible green tops.'],
        [2,'Butter Croissant',4,425,'each','Flaky pastry made with cultured butter. Contains wheat, milk and egg.'],
        [3,'Fresh Lavender',7,850,'bunch','A bundle of freshly cut purple spikes for a vase or for drying.']
    ];
    foreach($items as $i=>[$f,$title,$cat,$cents,$unit,$body]){
        fk_create('produce',$title,$body,compact('cents','unit')+['image'=>'item'.$i,'category'=>FK_CATEGORIES[$cat],'demo'=>1],$ids[$f],'publish',$users[$f]);
    }
    foreach(['The tomatoes made the best sandwiches. Pickup took a minute.','Sweet berries and an extra tip about storing them.','The bread was still warm when we arrived.','Beautiful flowers. The bouquet lasted all week.'] as $i=>$body){
        fk_create('review','Farm pickup',$body,['stars'=>[5,5,4,5][$i],'demo'=>1],$ids[$i],'publish',1);
    }
    update_option('fk_demo_market',1);
    WP_CLI::success('Sample market ready.');
});
