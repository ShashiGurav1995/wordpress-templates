<?php
defined('ABSPATH') || exit;

function slk_demo_chefs(){
    // name, since, reply time, specialty, certificate, bio
    return [
        ['Marisol V.','2021','within an hour','Mexico City street food and family moles','Chicago food handler certificate','I grew up above my aunt’s fonda and still press tortillas by hand every morning. I cook in Pilsen most weekends and bring the comal, the salsas and the playlist.'],
        ['Giulia R.','2020','within a few hours','Fresh pasta from Emilia-Romagna','ServSafe Food Manager','Twelve years on the line in Bologna and Chicago, now cooking for small tables. Every sheet of pasta is rolled at your counter, so guests usually end up helping.'],
        ['Wen L.','2022','within an hour','Northern Chinese dumplings and noodles','Chicago food handler certificate','My grandmother taught me to pleat dumplings with one thumb. I teach small groups and leave everyone with a tray for the freezer.'],
        ['Javier O.','2021','within a day','Valencian paella over open flame','ServSafe Food Manager','I bring a 90 cm paella pan and a gas ring and cook outdoors, May to October. Indoors, I scale it down to a stovetop pan without losing the socarrat.'],
        ['Priya N.','2022','within a few hours','Punjabi home cooking','Chicago food handler certificate','Sunday lunch at my parents’ house meant twenty people and six dishes. I recreate that table, from dal makhani to fresh rotis, and I’m happy to cook it all vegetarian.'],
        ['Min-ji K.','2023','within an hour','Korean banchan and weekly meal prep','ServSafe Food Handler','I cook a week of Korean home food in your kitchen: banchan, a soup, a stew and rice bowls, labeled and stacked in your fridge before I leave.'],
        ['Selam T.','2021','within a few hours','Ethiopian vegan feasts','Chicago food handler certificate','My injera ferments for three days before it reaches your table. Most of my dishes are fasting dishes, which means they’re vegan by tradition.'],
        ['Darnell B.','2020','within a day','Low-and-slow barbecue and Southern sides','ServSafe Food Manager','I bring the smoker on a trailer and start before sunrise. Brisket, burnt ends, greens and my grandmother’s mac and cheese.'],
        ['Elena F.','2023','within an hour','Italian pastry and plated desserts','ServSafe Food Handler','Former pastry chef turned teacher. My classes are hands-on, small and a little messy, and everyone goes home with dessert.'],
        ['Kenji M.','2021','within a few hours','Ramen and seasonal Japanese tasting menus','ServSafe Food Manager','I spent six years in Fukuoka ramen shops before running a counter in the West Loop. At home I cook ramen nights and quiet tasting menus for up to eight.'],
        ['Nadia H.','2022','within an hour','Levantine mezze and grills','Chicago food handler certificate','Lebanese and Palestinian home cooking, all halal. I build big mezze tables that people pick at for hours, with fresh flatbread from a portable oven.']
    ];
}

function slk_demo_menus(){
    $everyday=['Wed','Thu','Fri','Sat','Sun'];
    // chef, title, cuisine, format, price, group price, min, max, courses, lead, hours, diets, includes, services, days, areas, instant, policy, rating, count, about, dishes, photo, reviews
    return [
        [1,'Handmade pappardelle supper','Italian','Private dinner',85,72,2,10,4,5,3.5,['Vegetarian'],['Groceries included','Kitchen cleanup','Table service','Wine pairing available'],['Dinner'],['Thu','Fri','Sat'],['Logan Square','Wicker Park','Lincoln Park','West Loop','Lakeview'],1,'Moderate',4.97,58,
            'A four-course Emilia-Romagna dinner built around pappardelle rolled at your counter. Giulia arrives three hours before you sit down and leaves the kitchen cleaner than she found it.',
            "Crescentine with prosciutto and squacquerone\nPappardelle with slow-cooked beef and porcini ragù\nRoasted chicken with rosemary potatoes and bitter greens\nTorta di riso with Marsala cream",'dish0.webp',
            [['Hannah P.',5,'Giulia rolled the pasta with our kids and still served a perfect ragù. Best birthday dinner we’ve had at home.'],['Omar S.',5,'Exactly what the menu said, on time and spotless afterwards.']]],
        [0,'Pilsen taco night for a crowd','Mexican','Family-style feast',48,42,6,24,3,3,3,['Gluten-free','Dairy-free'],['Groceries included','Kitchen cleanup','Brings own cookware'],['Lunch','Dinner'],$everyday,['Pilsen','Bridgeport','West Loop','Hyde Park','Bronzeville'],1,'Flexible',4.94,71,
            'Hand-pressed tortillas, three fillings and a salsa bar for birthdays, game days and graduations. Corn tortillas make the whole spread gluten-free.',
            "Guacamole, totopos and pickled jalapeños\nTacos al pastor, chicken tinga and mushroom-poblano rajas\nSalsa bar: verde cruda, morita and pico de gallo\nArroz rojo and frijoles de la olla\nChurros with cajeta",'dish1.webp',
            [['Brianna T.',5,'Fed 22 people at my son’s graduation. The tortillas were the star.'],['Luis G.',5,'Marisol was fast, friendly and the al pastor was incredible.']]],
        [2,'Dumpling folding class','Chinese','Cooking class',65,55,4,12,3,4,2.5,['Vegetarian','Dairy-free'],['Groceries included','Recipe cards to keep','Brings own cookware'],['Lunch','Dinner'],['Fri','Sat','Sun'],['Bridgeport','Pilsen','Hyde Park','West Loop','Lakeview','Evanston'],0,'Flexible',4.96,44,
            'Learn three folds, from simple half-moons to pleated crescents. Then boil, pan-fry and eat your own work. Everyone takes home a frozen tray.',
            "Pork and chive dumplings, boiled\nShiitake and cabbage potstickers, pan-fried\nBlack vinegar and chili crisp dipping sauces\nSmashed cucumber salad",'dish2.webp',
            [['Aisha K.',5,'Wen is a patient teacher. Even my clumsy friends left with neat pleats.'],['Ryan M.',5,'Our team offsite was a hit, and the freezer bags were a nice touch.']]],
        [3,'Seafood paella in your backyard','Spanish','Family-style feast',70,60,8,24,3,7,4,['Gluten-free','Pescatarian','Dairy-free'],['Groceries included','Kitchen cleanup','Brings own cookware','Table service'],['Lunch','Dinner'],['Fri','Sat','Sun'],['Evanston','Rogers Park','Andersonville','Lakeview','Lincoln Park','Logan Square'],0,'Firm',4.92,37,
            'A 90 cm paella cooked over flame in your yard, with tapas while it simmers. Javier brings the pan, burner and paddles. In bad weather he cooks indoors on two stovetop pans.',
            "Pan con tomate, Manchego and marcona almonds\nGambas al ajillo\nSeafood paella with prawns, mussels and squid\nCrema catalana",'dish3.webp',
            [['Megan R.',5,'Watching the paella cook was half the fun. Perfect socarrat.'],['Dev A.',4,'Wonderful food. Book early, his summer weekends go fast.']]],
        [4,'Sunday Punjabi feast','Indian','Family-style feast',55,48,6,20,5,4,3.5,['Vegetarian','Gluten-free','Nut-free'],['Groceries included','Kitchen cleanup','Table service'],['Lunch','Dinner'],['Sat','Sun'],['Andersonville','Rogers Park','Lakeview','Evanston','Lincoln Park'],1,'Moderate',4.95,52,
            'The big Sunday lunch Priya grew up with: dals, sabzi, fresh rotis off the tawa and a pot of chai. She can make the whole table vegetarian or nut-free on request.',
            "Samosa chaat with tamarind and mint chutneys\nDal makhani and chana masala\nButter chicken or paneer makhani\nJeera rice and fresh rotis\nGajar halwa with cardamom",'dish4.webp',
            [['Sam W.',5,'Tasted like a family kitchen in Amritsar. Priya even taught my mom her roti trick.'],['Grace L.',5,'Generous portions, and the leftovers fed us for two days.']]],
        [5,'Weekly Korean meal prep','Korean','Weekly meal prep',38,34,2,6,6,3,4,['Dairy-free','Nut-free'],['Groceries included','Kitchen cleanup','Recipe cards to keep'],['Lunch'],['Mon','Tue','Wed'],['Lakeview','Lincoln Park','Wicker Park','Logan Square','Andersonville','West Loop'],1,'Flexible',4.98,29,
            'Six dishes for the week, cooked in your kitchen and packed in labeled containers. The price per guest covers five days of dinners for each person in your household.',
            "Three banchan: spinach namul, quick kimchi, braised potatoes\nBibimbap bowls with gochujang sauce\nDoenjang jjigae with tofu and zucchini\nSoy-braised chicken thighs\nSeaweed soup\nMulti-grain rice, portioned",'dish5.webp',
            [['Jordan F.',5,'Changed our weeknights. Everything was labeled with reheating notes.'],['Tasha N.',5,'Min-ji adjusts the spice for our kids without making it bland.']]],
        [6,'Ethiopian vegan feast with injera','Ethiopian','Family-style feast',52,45,4,16,4,5,3,['Vegan','Vegetarian','Dairy-free','Nut-free'],['Groceries included','Kitchen cleanup','Table service'],['Dinner'],['Thu','Fri','Sat'],['Rogers Park','Andersonville','Evanston','Lakeview','Hyde Park'],0,'Moderate',4.93,33,
            'A shared platter of fasting dishes on three-day injera, eaten by hand. Selam closes with a coffee ceremony: green beans roasted at the table and brewed in a jebena.',
            "Timatim salad with jalapeño\nMisir wot (spiced red lentils) and kik alicha\nGomen, tikil gomen and shiro\nFresh injera, plus gluten-free teff injera on request\nCoffee ceremony with popcorn",'dish6.webp',
            [['Chris O.',5,'The coffee ceremony made the night. Every dish was different and delicious.'],['Ana B.',5,'Vegan friends and meat lovers were equally happy.']]],
        [7,'Smoked brisket cookout','Southern & BBQ','Family-style feast',45,39,10,24,4,7,6,['Gluten-free'],['Groceries included','Brings own cookware','Kitchen cleanup'],['Lunch','Dinner'],['Sat','Sun'],['Bronzeville','Hyde Park','Bridgeport','Pilsen','West Loop'],0,'Firm',4.9,41,
            'A 14-hour brisket from Darnell’s trailer smoker, served on butcher paper with three sides and banana pudding. Needs a driveway or yard with room for the trailer.',
            "Smoked brisket and burnt ends\nBraised collard greens\nThree-cheese baked mac\nCornbread with honey butter\nBanana pudding",'dish7.webp',
            [['Tyrone J.',5,'Family reunion, 24 people, not a scrap left. Darnell is a pro.'],['Kate D.',4,'Fantastic brisket. Plan for the smoker smoke on your neighbors.']]],
        [8,'Tiramisu and Italian desserts class','Desserts & baking','Cooking class',60,52,3,10,3,3,2.5,['Vegetarian','Nut-free'],['Groceries included','Recipe cards to keep','Brings own cookware'],['Lunch','Dinner'],['Wed','Thu','Fri','Sat'],['Lincoln Park','Lakeview','Wicker Park','Logan Square','Andersonville','West Loop'],1,'Flexible',4.96,26,
            'A hands-on class for birthdays and bachelorette parties. Whip a classic tiramisu, pipe cannoli and make a quick affogato while the tiramisu sets.',
            "Classic tiramisu with mascarpone and espresso\nRicotta cannoli with orange and pistachio, or chocolate for nut-free groups\nAffogato with homemade biscotti",'dish8.webp',
            [['Priyanka D.',5,'Elena kept a group of eight tipsy friends on task. The tiramisu was perfect.'],['Ben H.',5,'Clear, fun and very tasty.']]],
        [9,'Tonkotsu ramen night','Japanese','Private dinner',75,null,2,8,3,5,3,['Dairy-free','Nut-free'],['Groceries included','Kitchen cleanup','Table service'],['Dinner'],['Thu','Fri','Sat'],['West Loop','Wicker Park','Logan Square','Lincoln Park','Pilsen'],0,'Moderate',4.97,39,
            'Kenji’s 18-hour pork broth arrives in his own stockpot. He finishes the noodles, chashu and eggs in your kitchen, and serves gyoza while you wait.',
            "Pan-fried gyoza\nTonkotsu ramen with chashu, ajitama egg, menma and scallion\nMatcha panna cotta",'dish10.webp',
            [['Felix Y.',5,'Better than most ramen shops in town, and in our dining room.'],['Maria C.',5,'The egg was perfect. Kenji explained every step.']]],
        [9,'Seven-course seasonal tasting menu','Japanese','Private dinner',165,null,2,8,7,10,4,['Pescatarian','Dairy-free'],['Groceries included','Kitchen cleanup','Table service','Wine pairing available'],['Dinner'],['Fri','Sat'],['West Loop','Lincoln Park','Lakeview','Wicker Park','Evanston'],0,'Firm',4.99,18,
            'A quiet, seasonal kaiseki-style dinner for special occasions. The menu changes monthly. Sake or wine pairing can be arranged with the chef.',
            "Sakizuke: chilled snack\nSuimono: clear dashi soup\nSashimi of the day\nYakimono: grilled fish\nNimono: simmered vegetables\nRice, miso soup and pickles\nSeasonal sweet",'dish11.webp',
            [['Elise R.',5,'Our anniversary dinner. Calm, precise and beautiful.'],['Noah K.',5,'Every course felt considered. Worth every dollar.']]],
        [10,'Levantine mezze table','Mediterranean','Family-style feast',58,50,6,20,4,4,3.5,['Halal','Vegetarian','Nut-free'],['Groceries included','Kitchen cleanup','Brings own cookware','Table service'],['Lunch','Dinner'],$everyday,['Evanston','Rogers Park','Andersonville','Lakeview','Lincoln Park','Logan Square'],1,'Moderate',4.94,46,
            'A long table of mezze, flatbread from Nadia’s portable oven and mixed grill. All meat is halal, and she can make the whole table vegetarian.',
            "Hummus, baba ghanoush, muhammara and labneh\nFattoush and tabbouleh\nFalafel with tahini\nMixed grill: chicken shish and kofta\nWarm flatbread with za’atar\nKnafeh",'dish9.webp',
            [['Zainab A.',5,'The flatbread straight from the oven was unforgettable.'],['Paul E.',5,'Nadia made our engagement party feel effortless.']]]
    ];
}

function slk_demo_install(){
    if(slk_posts('menu',['post_status'=>'any','numberposts'=>1]))slk_error('Load the samples on a site with no menus listed.');
    if(get_template()!=='supperlark')slk_error('Activate the Supperlark theme first.');
    if(get_option('blog_public'))slk_error('Turn on “Discourage search engines” under Settings → Reading before loading sample menus.');
    $chefs=[];
    foreach(slk_demo_chefs() as $i=>[$name,$since,$response,$specialty,$cert,$bio]){
        $uid=wp_insert_user(['user_login'=>'demo_supperlark_'.$i,'user_email'=>'chef'.$i.'@supperlark.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-sample','role'=>'slk_chef']);
        if(is_wp_error($uid))slk_error($uid->get_error_message());
        foreach(['bio'=>$bio,'since'=>$since,'response'=>$response,'specialty'=>$specialty,'cert'=>$cert,'verified'=>1,'sample'=>1] as $k=>$v)update_user_meta($uid,'slk_'.$k,$v);
        $chefs[$i]=$uid;
    }
    foreach(slk_demo_menus() as $row){
        [$chef,$title,$cuisine,$format,$price,$group_price,$min_guests,$max_guests,$courses,$lead,$hours,$diets,$includes,$services,$days,$areas,$instant,$policy,$sample_rating,$sample_count,$about,$dishes,$photo,$reviews]=$row;
        $group_price=(float)$group_price;
        $id=slk_save(['post_type'=>'slk_menu','post_author'=>$chefs[$chef],'post_title'=>$title,'post_content'=>$about,'post_status'=>'publish']);
        foreach(compact('cuisine','format','price','group_price','min_guests','max_guests','courses','lead','hours','diets','includes','services','days','areas','instant','policy','sample_rating','sample_count','dishes','photo')+['sample'=>1,'approved'=>1] as $key=>$value)slk_set($id,$key,$value);
        foreach($reviews as [$who,$stars,$text]){
            $review=slk_save(['post_type'=>'slk_review','post_parent'=>$id,'post_title'=>$who,'post_content'=>$text,'post_status'=>'publish']);
            slk_set($review,'sample',1);
            slk_set($review,'stars',$stars);
        }
    }
}
function slk_demo_remove(){
    foreach(['menu','review'] as $type){
        foreach(slk_posts($type,['post_status'=>'any','meta_key'=>'_slk_sample','meta_value'=>1,'fields'=>'ids']) as $id)wp_delete_post($id,true);
    }
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'slk_sample','meta_value'=>1,'fields'=>'ID']) as $uid){
        foreach(slk_chef_menus($uid,'any') as $m)wp_delete_post($m->ID,true);
        foreach(slk_posts('thread',['post_status'=>'any','meta_key'=>'_slk_chef','meta_value'=>$uid,'fields'=>'ids']) as $t)wp_delete_post($t,true);
        wp_delete_user((int)$uid);
    }
}

if(defined('WP_CLI') && WP_CLI){
    WP_CLI::add_command('supperlark demo',function(){
        try{slk_demo_install();}catch(RuntimeException $e){WP_CLI::error($e->getMessage());}
        WP_CLI::success('Added 12 sample menus from 11 fictional chefs.');
    });
}

add_action('admin_menu',function(){
    add_submenu_page('supperlark','Sample menus','Sample menus','manage_options','supperlark-samples',function(){
        $has=slk_posts('menu',['post_status'=>'any','meta_key'=>'_slk_sample','meta_value'=>1,'numberposts'=>1]);
        ?>
        <div class="wrap">
        <h1>Sample menus</h1>
        <p>Sample menus let you try search, booking, quotes and moderation on a test site. They add 12 fictional menus from 11 fictional chefs, with illustrative ratings. Their inboxes aren’t monitored, and every sample page asks search engines not to index it.</p>
        <p>Guests and chefs can sign up from the site at any time. New chefs complete their profile, then submit a menu for review under <strong>My account → My menus</strong>.</p>
        <?php if($has):?>
        <p><a href="<?=esc_url(slk_url('chefs'))?>">View the sample menus</a>. Remove them before you open the site to real members.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('slk_demo')?><input type="hidden" name="action" value="slk_demo"><input type="hidden" name="op" value="remove"><?php submit_button('Remove sample menus','delete')?></form>
        <?php else:?>
        <p>Before you load them, activate the Supperlark theme and turn on “Discourage search engines” under Settings → Reading. The site must not have any menus listed yet.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('slk_demo')?><input type="hidden" name="action" value="slk_demo"><input type="hidden" name="op" value="install"><?php submit_button('Load sample menus')?></form>
        <?php endif?>
        </div>
        <?php
    });
});
add_action('admin_post_slk_demo',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('slk_demo');
    try{
        if(($_POST['op']??'')==='remove')slk_demo_remove();
        else slk_demo_install();
    }catch(RuntimeException $e){wp_die(esc_html($e->getMessage()),'Supperlark',['back_link'=>true]);}
    wp_safe_redirect(admin_url('admin.php?page=supperlark-samples'));
    exit;
});
