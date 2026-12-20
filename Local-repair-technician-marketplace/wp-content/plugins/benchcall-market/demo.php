<?php
defined('ABSPATH') || exit;

function bcl_demo_techs(){
    // name, since, reply time, specialty, certification, verified, bench neighborhood, illustrative completed jobs, bio
    return [
        ['Rosa M.','2019','within an hour','Phone and tablet glass, batteries and charging ports','CompTIA A+',1,'East Austin',412,'I started fixing phones for my cousins in high school and never stopped. I bring the tools to your table and show you every step, so nothing happens to your phone out of sight.'],
        ['Dev P.','2018','within a few hours','Laptop logic boards, batteries and data recovery','CompTIA A+',1,'North Loop',318,'Ten years at a computer repair counter, now on my own with a microscope bench in North Loop. I quote before I open anything, and your files stay where they are.'],
        ['Tomás G.','2016','within an hour','Washers, dryers and refrigerators','EPA Section 608 Universal',1,'Windsor Park',520,'Appliance tech for two of Austin’s big service companies before going independent. My van carries the parts that fail most, so most jobs finish on the first visit.'],
        ['Ike O.','2020','within a day','Amplifiers, receivers and vintage hi-fi','IPC J-STD-001 soldering',1,'Bouldin Creek',204,'Audio engineer by training, repair tech by obsession. Every unit that leaves my bench plays for an hour on test first.'],
        ['Mai T.','2021','within an hour','Game controllers, HDMI ports and console cleaning','IPC-7711/7721 rework',1,'Mueller',266,'I repair controllers for two local gaming cafés and for anyone tired of stick drift. Most fixes take less time than a match.'],
        ['Luca B.','2019','within a few hours','Mobile bike and e-bike tune-ups','Professional bicycle mechanic certificate',1,'Zilker',389,'Former shop mechanic with a fully fitted van. I come to your curb, tune the bike in about an hour and take the old parts away for recycling.'],
        ['June A.','2022','within a few hours','Watch batteries, straps and film camera service','AWCI CW21 watchmaker',1,'Clarksville',143,'Trained watchmaker with a soft spot for film cameras. Small jobs, done slowly and properly, with a pressure test after every watch battery.'],
        ['Sam R.','2021','within a day','Home espresso machines and grinders','NFPA 70E electrical safety',1,'South Congress',177,'Ex-café technician. I keep home espresso machines running like the day they were unboxed, and I’ll dial in your shot before I leave.'],
        ['Noor H.','2023','within a few hours','Android phones and older models','',0,'Hyde Park',158,'I fix the phones other shops turn away: older Samsung, Pixel and Motorola models. If a repair isn’t worth it, I’ll tell you before you pay for anything.']
    ];
}

function bcl_demo_services(){
    $all_windows=array_keys(BCL_WINDOWS);
    // tech, title, category, price, multi price, callout, max devices, hours, lead days, warranty, modes, includes, windows, days, areas, instant, policy, rating, count, about, fixes, photo, reviews
    return [
        [0,'Same-day phone screen and battery replacement','Phones & tablets',129,109,15,4,1,0,180,['At your place','Drop-off at the bench'],['Free diagnosis','Parts included','Same-day fix','Data-safe handling','OEM-grade parts'],$all_windows,['Mon','Tue','Wed','Thu','Fri','Sat'],['East Austin','Downtown','Mueller','Windsor Park','Travis Heights','South Congress'],1,'Flexible',4.96,212,
            'Cracked glass, or a battery that’s flat by lunch? Rosa replaces screens and batteries at your kitchen table in about an hour, or at her East Austin bench while you grab a coffee. Your data stays on the phone, and you can watch every step.',
            "Screen replacement for recent iPhone and Galaxy models\nBattery replacement with a health check before and after\nCharging port cleaning or replacement\nRear camera glass\nWater damage cleaning and diagnosis",'phone1.webp',
            [['Alicia R.',5,'Fixed my screen at my desk during a lunch break, and showed me the battery health before and after.'],['Marcus D.',5,'Faster than the mall kiosk, cheaper too, and she was ten minutes early.']]],
        [8,'Android and older phone glass, ports and batteries','Phones & tablets',89,75,20,5,1.5,1,90,['Drop-off at the bench','Pickup & return'],['Free diagnosis','Parts included','Old parts recycled'],['Morning','Afternoon'],['Tue','Wed','Thu','Fri','Sat'],['Hyde Park','North Loop','Crestview','Mueller','Downtown'],0,'Moderate',4.88,64,
            'Samsung, Pixel, Motorola and the older phones other shops turn away. Noor sources parts for models up to eight years old and tells you up front when a repair isn’t worth the money.',
            "Screen and glass replacement\nUSB-C and micro-USB port replacement\nBattery replacement\nButton, speaker and microphone repair\nData transfer to a new phone",'phone2.webp',
            [['Ty B.',5,'My five-year-old Pixel works like new. Noor even found the original color back glass.'],['Rachel O.',4,'Good repair and honest advice. Pickup took a day longer than planned, but she kept me posted.']]],
        [1,'MacBook and PC laptop repair: batteries, keyboards, logic boards','Laptops & computers',149,129,25,3,2.5,1,180,['Drop-off at the bench','Pickup & return','Video diagnosis'],['Free diagnosis','Data-safe handling','OEM-grade parts','Old parts recycled'],['Morning','Afternoon'],['Mon','Tue','Wed','Thu','Fri'],['North Loop','Hyde Park','Crestview','Mueller','Windsor Park','Downtown'],0,'Moderate',4.93,141,
            'Board-level laptop repair from a microscope bench in North Loop. Dev diagnoses for free, quotes before touching anything, and never wipes your drive unless you ask.',
            "Battery and charging circuit repair\nKeyboard and trackpad replacement\nLiquid damage cleaning\nLogic board micro-soldering\nHinge and display cable repair",'laptop1.webp',
            [['Priya S.',5,'Two shops told me to buy a new laptop. Dev replaced one tiny chip and it boots again.'],['Owen T.',5,'Clear quote, fair price, and the video diagnosis saved me a trip.']]],
        [1,'Slow laptop rescue: SSD upgrade, cleanup and data recovery','Laptops & computers',99,85,25,5,2,0,90,['At your place','Drop-off at the bench','Pickup & return'],['Free diagnosis','Parts included','Same-day fix','Data-safe handling'],$all_windows,['Mon','Tue','Wed','Thu','Fri','Sat'],['North Loop','Hyde Park','Crestview','Clarksville','Downtown','Zilker'],1,'Flexible',4.95,98,
            'Turn a sluggish laptop into a quick one in an afternoon. Dev copies your old drive onto a new SSD, cleans the fan and heatsink, clears out startup junk and checks that your backups actually work.',
            "SSD upgrade with a full drive copy (SSD up to 1 TB included)\nFan and heatsink cleaning with new thermal paste\nMalware and startup cleanup\nData recovery from failing drives\nBackup setup you can test yourself",'laptop2.webp',
            [['Grace L.',5,'My 2017 laptop boots in ten seconds now. Everything was exactly where I left it.'],['Hector M.',5,'He recovered our wedding photos from a clicking drive. Can’t thank him enough.']]],
        [2,'Washer and dryer repair at home','Home appliances',119,99,39,3,2,0,90,['At your place'],['Free diagnosis','OEM-grade parts','Old parts recycled'],$all_windows,['Mon','Tue','Wed','Thu','Fri','Sat'],['Windsor Park','Mueller','East Austin','Crestview','Hyde Park','North Loop','Travis Heights'],1,'Moderate',4.91,188,
            'Front-loaders, top-loaders, gas and electric dryers. Tomás carries the pumps, belts and door locks that fail most, so most repairs finish on the first visit. The price covers labor; any part is quoted before he fits it.',
            "Won’t drain or won’t spin\nDoor lock and lid switch faults\nDryer not heating\nNoisy drum bearings and belts\nLeaks and error codes",'washer.webp',
            [['Dana W.',5,'Washer was full of water on a Sunday. Tomás came Monday morning and had the pump swapped in 40 minutes.'],['Chris N.',5,'Explained the error code, showed me the clogged filter and charged less than quoted.']]],
        [2,'Refrigerator and freezer repair','Home appliances',139,null,39,2,2,0,90,['At your place'],['Free diagnosis','OEM-grade parts','Old parts recycled'],['Morning','Afternoon'],['Mon','Tue','Wed','Thu','Fri'],['Windsor Park','Mueller','East Austin','Crestview','Hyde Park','North Loop'],0,'Moderate',4.89,97,
            'A warm fridge, a frozen salad drawer or a puddle on the floor. Tomás is EPA 608 certified for sealed-system work and recovers refrigerant properly. Labor price shown; parts are quoted first.',
            "Not cooling or over-freezing\nThermostat, fan and defrost faults\nIce maker and water line leaks\nDoor seal replacement\nSealed-system diagnosis and recharge",'fridge.webp',
            [['Lena K.',5,'Diagnosed a failed defrost heater in ten minutes and saved our groceries.'],['Paul E.',4,'Needed a second visit for the part, but he held the same price.']]],
        [3,'Receiver, amplifier and speaker repair','TV & audio',95,80,30,4,3,2,180,['Drop-off at the bench','Pickup & return'],['Free diagnosis','OEM-grade parts','Old parts recycled'],['Afternoon','Evening'],['Wed','Thu','Fri','Sat'],['Bouldin Creek','Zilker','South Congress','Travis Heights','Clarksville','Downtown'],0,'Firm',4.97,83,
            'Hum, crackle, one dead channel, or a receiver that clicks straight into protect mode. Ike works at component level and bench-tests every unit for an hour before you collect it.',
            "Dead channel and protect-mode faults\nScratchy volume controls and switches cleaned\nPower supply capacitor replacement\nSpeaker re-foaming and re-coning\nHDMI board faults on AV receivers",'amp.webp',
            [['Kofi A.',5,'My receiver had been in protect mode for a year. Ike found a shorted output transistor and it sounds great.'],['Megan R.',5,'Re-foamed my dad’s old speakers. They sound like they did in 1985.']]],
        [3,'Vintage hi-fi and tube amp restoration','TV & audio',240,null,30,2,6,5,365,['Drop-off at the bench','Pickup & return'],['Free diagnosis','Old parts recycled'],['Afternoon'],['Thu','Fri','Sat'],['Bouldin Creek','Zilker','South Congress','Travis Heights','Clarksville'],0,'Firm',4.99,41,
            'Bring a 1970s receiver or a tube amp back to spec. The price covers a full service: power supply recap, cleaning, bias and alignment. Rare parts are quoted before ordering.',
            "Power supply recap\nTube testing and replacement\nBias and alignment to factory spec\nDial and meter lamp replacement\nTurntable belt and cartridge service",'tube.webp',
            [['Elise R.',5,'A careful, patient restoration with before and after measurements.'],['Noah K.',5,'Worth every dollar. My tube amp is quieter than the day I bought it.']]],
        [4,'Game controller drift and console HDMI repair','Game consoles',49,39,15,6,1,0,90,['At your place','Drop-off at the bench','Pickup & return'],['Free diagnosis','Parts included','Same-day fix','Old parts recycled'],['Afternoon','Evening'],['Wed','Thu','Fri','Sat','Sun'],['Mueller','Windsor Park','East Austin','Hyde Park','North Loop','Downtown'],1,'Flexible',4.94,156,
            'Stick drift, sticky triggers or a console that won’t show a picture. Mai swaps joystick modules, offers Hall-effect upgrades and re-solders HDMI ports. Most controllers are done while you wait.',
            "Joystick drift: module replacement or Hall-effect upgrade\nTrigger and button repair\nHDMI port replacement\nOverheating: fan cleaning and new thermal paste\nDisc drive repair",'controller.webp',
            [['Jordan F.',5,'Fixed three drifting controllers in under an hour. The multi-device price helped.'],['Tasha N.',5,'Console HDMI port replaced same day. Clean soldering, she showed me under the scope.']]],
        [5,'Mobile bike and e-bike tune-up at your curb','Bikes & e-bikes',85,70,0,4,1.5,0,30,['At your place'],['Free diagnosis','Same-day fix','Old parts recycled'],$all_windows,['Tue','Wed','Thu','Fri','Sat','Sun'],['Zilker','Bouldin Creek','Clarksville','Travis Heights','South Congress','Downtown','East Austin'],1,'Flexible',4.95,230,
            'Luca’s van is a full workshop: stand, truing jig and e-bike diagnostic tools. He tunes your bike at the curb, so you skip the week-long queue at the shop. Wear parts are quoted before he fits them.',
            "Full tune-up: gears, brakes and wheels trued\nFlat repair and tubeless setup\nHydraulic brake bleed\nE-bike error codes and firmware checks\nChain, cassette and brake pad swaps",'bike.webp',
            [['Sam W.',5,'Tuned both our bikes in the driveway before the Saturday ride.'],['Ana B.',5,'Sorted an e-bike error code the shop said would take two weeks.']]],
        [6,'Watch battery, strap and film camera service','Watches & cameras',35,28,20,8,0.5,0,365,['Drop-off at the bench','Pickup & return'],['Parts included','Same-day fix','Old parts recycled'],['Morning','Afternoon'],['Mon','Tue','Wed','Thu','Fri','Sat'],['Clarksville','Downtown','Zilker','Bouldin Creek','Hyde Park'],1,'Flexible',4.98,119,
            'Small jobs, done properly. June pressure-tests water-resistant watches after every battery change, and services the shutters and light seals of film cameras.',
            "Watch battery with a water-resistance test\nStrap and bracelet sizing\nCrystal replacement\nFilm camera light seals\nShutter cleaning and speed test",'watch.webp',
            [['Felix Y.',5,'Batteries for four watches, all pressure-tested, done while I waited.'],['Maria C.',5,'My grandfather’s camera works again. June sent a roll of test shots with it.']]],
        [7,'Espresso machine descaling and repair','Coffee machines',110,95,30,3,2,1,90,['At your place','Drop-off at the bench','Pickup & return'],['Free diagnosis','Parts included','OEM-grade parts'],['Morning','Afternoon'],['Mon','Wed','Fri','Sat'],['South Congress','Travis Heights','Bouldin Creek','Zilker','Downtown','East Austin'],0,'Moderate',4.92,74,
            'Home espresso machines and grinders. Sam descales the boiler, replaces gaskets and pumps, and dials the machine back in with you before he leaves.',
            "Full descale and backflush\nGroup head gasket and shower screen\nPump and pressure switch replacement\nGrinder burr replacement\nLeak and steam wand repair",'espresso.webp',
            [['Brianna T.',5,'Machine was leaking from the group head. New gasket, descale and a lesson in dialing in.'],['Luis G.',5,'Pickup and return made it painless. Shots taste better than ever.']]]
    ];
}

function bcl_demo_install(){
    if(bcl_posts('service',['post_status'=>'any','numberposts'=>1]))bcl_error('Load the samples on a site with no listings yet.');
    if(get_template()!=='benchcall')bcl_error('Activate the Benchcall theme first.');
    if(get_option('blog_public'))bcl_error('Turn on “Discourage search engines” under Settings → Reading before loading sample listings.');
    $techs=[];
    foreach(bcl_demo_techs() as $i=>[$name,$since,$response,$specialty,$cert,$verified,$bench,$jobs,$bio]){
        $uid=wp_insert_user(['user_login'=>'demo_benchcall_'.$i,'user_email'=>'tech'.$i.'@benchcall.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-sample','role'=>'bcl_tech']);
        if(is_wp_error($uid))bcl_error($uid->get_error_message());
        foreach(['bio'=>$bio,'since'=>$since,'response'=>$response,'specialty'=>$specialty,'cert'=>$cert,'bench'=>$bench,'sample_jobs'=>$jobs,
            'bench_address'=>'Sample bench in '.$bench.'. A real technician’s workshop address appears here after booking.','sample'=>1] as $k=>$v)update_user_meta($uid,'bcl_'.$k,$v);
        if($verified)update_user_meta($uid,'bcl_verified',1);
        $techs[$i]=$uid;
    }
    foreach(bcl_demo_services() as $row){
        [$tech,$title,$category,$price,$multi_price,$callout,$max_items,$hours,$lead,$warranty,$modes,$includes,$windows,$days,$areas,$instant,$policy,$sample_rating,$sample_count,$about,$fixes,$photo,$reviews]=$row;
        $multi_price=(float)$multi_price;
        $id=bcl_save(['post_type'=>'bcl_service','post_author'=>$techs[$tech],'post_title'=>$title,'post_content'=>$about,'post_status'=>'publish']);
        foreach(compact('category','price','multi_price','callout','max_items','hours','lead','warranty','modes','includes','windows','days','areas','instant','policy','sample_rating','sample_count','fixes','photo')+['sample'=>1,'approved'=>1] as $key=>$value)bcl_set($id,$key,$value);
        foreach($reviews as [$who,$stars,$text]){
            $review=bcl_save(['post_type'=>'bcl_review','post_parent'=>$id,'post_title'=>$who,'post_content'=>$text,'post_status'=>'publish']);
            bcl_set($review,'sample',1);
            bcl_set($review,'stars',$stars);
        }
    }
}
function bcl_demo_remove(){
    foreach(['service','review'] as $type){
        foreach(bcl_posts($type,['post_status'=>'any','meta_key'=>'_bcl_sample','meta_value'=>1,'fields'=>'ids']) as $id)wp_delete_post($id,true);
    }
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'bcl_sample','meta_value'=>1,'fields'=>'ID']) as $uid){
        foreach(bcl_tech_services($uid,'any') as $s)wp_delete_post($s->ID,true);
        wp_delete_user((int)$uid);
    }
}

if(defined('WP_CLI') && WP_CLI){
    WP_CLI::add_command('benchcall demo',function(){
        try{bcl_demo_install();}catch(RuntimeException $e){WP_CLI::error($e->getMessage());}
        WP_CLI::success('Added 12 sample listings from 9 fictional technicians.');
    });
}

add_action('admin_menu',function(){
    add_submenu_page('benchcall','Sample listings','Sample listings','manage_options','benchcall-samples',function(){
        $has=bcl_posts('service',['post_status'=>'any','meta_key'=>'_bcl_sample','meta_value'=>1,'numberposts'=>1]);
        ?>
        <div class="wrap">
        <h1>Sample listings</h1>
        <p>Sample listings let you try search, booking, quotes, repair confirmation and moderation on a test site. They add 12 fictional repair listings from 9 fictional technicians, with illustrative ratings and job counts. Their inboxes aren’t monitored, and every sample page asks search engines not to index it.</p>
        <p>Customers and technicians can sign up from the site at any time. New technicians complete their profile, then submit a listing for review under <strong>My account → My listings</strong>.</p>
        <?php if($has):?>
        <p><a href="<?=esc_url(bcl_url('repairs'))?>">View the sample listings</a>. Remove them before you open the site to real members.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('bcl_demo')?><input type="hidden" name="action" value="bcl_demo"><input type="hidden" name="op" value="remove"><?php submit_button('Remove sample listings','delete')?></form>
        <?php else:?>
        <p>Before you load them, activate the Benchcall theme and turn on “Discourage search engines” under Settings → Reading. The site must not have any listings yet.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('bcl_demo')?><input type="hidden" name="action" value="bcl_demo"><input type="hidden" name="op" value="install"><?php submit_button('Load sample listings')?></form>
        <?php endif?>
        </div>
        <?php
    });
});
add_action('admin_post_bcl_demo',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('bcl_demo');
    try{
        if(($_POST['op']??'')==='remove')bcl_demo_remove();
        else bcl_demo_install();
    }catch(RuntimeException $e){wp_die(esc_html($e->getMessage()),'Benchcall',['back_link'=>true]);}
    wp_safe_redirect(admin_url('admin.php?page=benchcall-samples'));
    exit;
});
