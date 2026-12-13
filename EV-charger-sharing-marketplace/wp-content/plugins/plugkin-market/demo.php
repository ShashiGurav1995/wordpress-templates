<?php
defined('ABSPATH') || exit;

function pkn_demo_hosts(){
    return [
        ['Rosa M.','2021','within an hour','I installed a wall charger when we bought our Bolt and it sits idle most days while we bike to work. Park in the left half of the driveway; the cable reaches either side.'],
        ['Dev P.','2022','within a few hours','Two chargers, two neighborhoods. I run a small design studio and share both spots on weekdays while I’m on site with clients.'],
        ['Hannah K.','2023','within an hour','Retired schoolteacher, early riser, coffee usually on. The garage door code arrives with your confirmation.'],
        ['Marcus T.','2022','within a day','We added a second circuit for the shop and now share the charger with neighbors. Please don’t block the alley gate.'],
        ['Priya S.','2024','within an hour','I live in the building and manage the residents’ lot. Visitors are welcome in the two marked bays during the day.'],
        ['Owen B.','2021','within a few hours','North Portland lifer. The charger is on a post by the back fence, well lit, with room for a truck.'],
        ['Lucia R.','2023','within an hour','We share our curbside charger in the evenings after my own car is full. Ring the bell if the cable is stuck in the holster.'],
        ['Theo W.','2022','within a day','The lot is behind my bike shop. DC fast for a quick top-up while you grab a coffee two doors down.'],
        ['Grace L.','2024','within a few hours','Our office installed solar carports in 2023. After hours and on weekends the bays are open to anyone on Wattperch.'],
        ['Sam O.','2023','within an hour','Driveway charger on a quiet street near the Mississippi shops. I work from home, so I’m usually around if you need anything.']
    ];
}

function pkn_demo_chargers(){
    // host, area, title, access, level, kw, connectors, rate, open, close, days, amenities, instant, policy, rating, count, description, photo, reviews
    return [
        [0,'Sellwood','Shaded driveway charger near Sellwood Park','Driveway','Level 2',7.2,['J1772'],3.25,7,22,'all',['Cable provided','Lit at night'],1,'Flexible',4.96,48,'A 7.2 kW wall charger beside our side steps, with space for one car on a level driveway under big maples. Most cars gain about 25 miles of range an hour. Sellwood Park and the Springwater trail are a five-minute walk.','charger0.webp',
            [['Avery N.',5,'Easy to find, and the cable easily reached my Ioniq’s port on the passenger side. I walked to the park and came back to a full top-up.'],['Jun H.',5,'Rosa replied in minutes and the spot was exactly as pictured.']]],
        [1,'Hawthorne','Side-yard wall charger off Hawthorne','Driveway','Level 2',7.7,['J1772'],3.50,8,21,'weekdays',['Cable provided'],0,'Flexible',4.91,36,'A wall-mounted J1772 charger by the side stairs of a craftsman house, two blocks south of Hawthorne Boulevard. Back in so the cable reaches front-port cars.','charger1.webp',
            [['Mira L.',5,'Charged while I worked from a café on Hawthorne. Dev’s notes were spot on.'],['Chris O.',4,'Great charger. The driveway is narrow, so take it slowly.']]],
        [2,'Laurelhurst','Private garage with NACS wall connector','Garage','Level 2',11.5,['NACS'],4.50,6,23,'all',['Covered','Lit at night','Step-free'],1,'Moderate',4.98,61,'Our garage has a 48-amp NACS wall connector. Teslas and newer cars with NACS ports charge at full speed. Bring your own J1772 adapter for older cars. Indoor and dry, which is a treat in a Portland winter.','charger2.webp',
            [['Kelsey R.',5,'Out of the rain and fast. Hannah even left a note with the best walking loop around Laurelhurst Park.'],['Bao T.',5,'Code worked first try. I’ll be back every week.']]],
        [3,'Alberta Arts','Brick garage driveway, Alberta Arts','Driveway','Level 2',6.6,['J1772'],2.75,9,20,'all',['Cable provided','Café nearby'],0,'Flexible',4.88,29,'A 6.6 kW charger mounted on our brick garage, facing a short driveway off a quiet side street. Alberta Street galleries and cafés are three blocks away.','charger3.webp',
            [['Imani W.',5,'Perfect for a Last Thursday evening. Easy parking.'],['Rob S.',4,'Slower than my home charger, but the price is right.']]],
        [4,'Pearl District','Residents’ lot bays in the Pearl','Private lot','Level 2',9.6,['J1772','NACS'],4.00,8,19,'weekdays',['Covered','Lit at night','Step-free','Wi-Fi'],1,'Moderate',4.9,40,'Two visitor bays in a gated residents’ lot with dual-head chargers, one J1772 and one NACS. The gate code arrives with your confirmation. Handy for an afternoon in the Pearl.','charger4.webp',
            [['Noor A.',5,'Covered, quiet and close to Powell’s.'],['Tyler J.',5,'Gate code worked, and the charger started straight away.']]],
        [5,'St. Johns','Back-lot post charger near the bridge','Private lot','Level 2',7.2,['J1772'],2.50,6,22,'all',['Lit at night','Cable provided'],1,'Flexible',4.85,22,'A post-mounted charger at the back of our lot with room for a pickup or van. It’s a short walk to the St. Johns Bridge and Cathedral Park.','charger5.webp',
            [['Dana P.',5,'Fit my Rivian without any trouble.'],['Leo M.',4,'Easy to reach, though the gravel is a bit bumpy.']]],
        [3,'Kenton','Shop-lot DC fast for quick top-ups','Private lot','DC fast',24,['CCS1'],9.00,8,18,'weekdays',['Step-free','Café nearby'],0,'Moderate',4.8,18,'A 24 kW DC wallbox behind the shop. Most CCS cars add 60–80 miles in an hour. Good for a quick top-up when a full Level 2 session would take too long.','charger6.webp',
            [['Sofia G.',5,'Took my Mach-E from 30 to 70 percent in an hour.'],['Ethan Q.',4,'Fast, and Marcus showed me where to park.']]],
        [6,'Division','Curbside charger on a quiet block off Division','Curbside','Level 2',7.2,['J1772','NACS'],3.00,17,24,'all',['Lit at night','Café nearby'],1,'Flexible',4.93,52,'A dual-head curbside pedestal on a quiet residential block, with Division Street restaurants a short walk away. Evenings only, after our own car is charged.','charger7.webp',
            [['Grant H.',5,'Booked dinner on Division and came back to a full battery.'],['Elle K.',5,'Lucia was lovely and the spot was free when I arrived.']]],
        [1,'Mt. Tabor','Hillside lot charger below Mt. Tabor','Private lot','Level 2',11.5,['NACS','J1772'],3.75,7,21,'weekends',['Lit at night'],0,'Flexible',4.87,27,'An 11.5 kW pedestal in a small lot at the foot of Mt. Tabor. Charge while you hike up to the reservoirs. Occasionally icy in winter, so take the drive slowly.','charger8.webp',
            [['Wes D.',5,'Hiked the summit loop and came back to 80 percent.'],['Amara C.',4,'Great spot, just a little tricky to find the first time.']]],
        [7,'Hollywood','50 kW DC fast behind the bike shop','Private lot','DC fast',50,['CCS1','CHAdeMO'],15.00,7,20,'all',['Lit at night','Step-free','Café nearby'],1,'Moderate',4.92,44,'A 50 kW DC fast charger with CCS1 and CHAdeMO cables, near the Hollywood transit center. Most cars go from 20 to 80 percent in 40–60 minutes. Book one hour and you’re back on the road.','charger9.webp',
            [['Hiro Y.',5,'One of the few CHAdeMO options for my older Leaf. Perfect.'],['Maya F.',5,'Fast, clean and right by the coffee shop.']]],
        [8,'Goose Hollow','Solar carport bays near Goose Hollow','Private lot','Level 2',7.2,['J1772'],2.25,18,23,'all',['Solar powered','Covered','Lit at night','Step-free'],1,'Flexible',4.89,33,'Covered bays under our office solar carports, open after hours and all weekend. On sunny days most of the energy comes straight from the roof. Close to Providence Park for evening games.','charger10.webp',
            [['Jonah B.',5,'Charged during a Timbers match. Covered spot, easy exit.'],['Lena V.',4,'Great price, and it’s quiet after hours.']]],
        [9,'Mississippi','Driveway charger steps from Mississippi Ave','Driveway','Level 2',7.2,['J1772'],3.00,8,22,'all',['Cable provided','Wi-Fi'],0,'Flexible',4.94,38,'A 7.2 kW charger at the top of a short, flat driveway. Sam works from home and can usually help if anything goes wrong. Mississippi Avenue shops are a four-minute walk.','charger11.webp',
            [['Quinn A.',5,'Sam helped me find my car’s charge port settings. Very kind.'],['Ravi P.',5,'Spotless and easy. My new go-to.']]]
    ];
}

function pkn_demo_install(){
    if(pkn_posts('charger',['post_status'=>'any','numberposts'=>1]))pkn_error('Load the samples on a site with no chargers listed.');
    if(get_template()!=='plugkin')pkn_error('Activate the Wattperch theme first.');
    if(get_option('blog_public'))pkn_error('Turn on “Discourage search engines” under Settings → Reading before loading sample listings.');
    $hosts=[];
    foreach(pkn_demo_hosts() as $i=>[$name,$since,$response,$bio]){
        $uid=wp_insert_user(['user_login'=>'demo_plugkin_'.$i,'user_email'=>'host'.$i.'@plugkin.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($name).'-sample','role'=>'pkn_host']);
        if(is_wp_error($uid))pkn_error($uid->get_error_message());
        update_user_meta($uid,'pkn_bio',$bio);
        update_user_meta($uid,'pkn_since',$since);
        update_user_meta($uid,'pkn_response',$response);
        update_user_meta($uid,'pkn_sample',1);
        $hosts[$i]=$uid;
    }
    $patterns=['all'=>PKN_DAYS,'weekdays'=>array_slice(PKN_DAYS,0,5),'weekends'=>['Fri','Sat','Sun']];
    foreach(pkn_demo_chargers() as $row){
        [$host,$area,$title,$access,$level,$kw,$connectors,$rate,$open,$close,$days,$amenities,$instant,$policy,$sample_rating,$sample_count,$about,$photo,$reviews]=$row;
        $id=pkn_save(['post_type'=>'pkn_charger','post_author'=>$hosts[$host],'post_title'=>$title,'post_content'=>$about,'post_status'=>'publish']);
        [$lat,$lng]=PKN_AREAS[$area];
        $days=$patterns[$days];
        $lat=round($lat+wp_rand(-25,25)/10000,4);
        $lng=round($lng+wp_rand(-25,25)/10000,4);
        $address='Sample listing. No real address.';
        $arrival='This is a fictional listing used to demonstrate the booking flow.';
        foreach(compact('area','access','level','kw','connectors','rate','open','close','days','amenities','instant','policy','sample_rating','sample_count','photo','lat','lng','address','arrival')+['sample'=>1,'approved'=>1] as $key=>$value)pkn_set($id,$key,$value);
        foreach($reviews as [$who,$stars,$text]){
            $review=pkn_save(['post_type'=>'pkn_review','post_parent'=>$id,'post_title'=>$who,'post_content'=>$text,'post_status'=>'publish']);
            pkn_set($review,'sample',1);
            pkn_set($review,'stars',$stars);
        }
    }
}
function pkn_demo_remove(){
    foreach(['charger','review','thread','report'] as $type){
        foreach(pkn_posts($type,['post_status'=>'any','meta_key'=>'_pkn_sample','meta_value'=>1,'fields'=>'ids']) as $id)wp_delete_post($id,true);
    }
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'pkn_sample','meta_value'=>1,'fields'=>'ID']) as $uid){
        foreach(pkn_host_chargers($uid,'any') as $c)wp_delete_post($c->ID,true);
        wp_delete_user((int)$uid);
    }
}

if(defined('WP_CLI') && WP_CLI){
    WP_CLI::add_command('plugkin demo',function(){
        try{pkn_demo_install();}catch(RuntimeException $e){WP_CLI::error($e->getMessage());}
        WP_CLI::success('Added 12 sample chargers from 10 fictional hosts.');
    });
}

add_action('admin_menu',function(){
    add_submenu_page('plugkin','Sample listings','Sample listings','manage_options','plugkin-samples',function(){
        $has=pkn_posts('charger',['post_status'=>'any','meta_key'=>'_pkn_sample','meta_value'=>1,'numberposts'=>1]);
        ?>
        <div class="wrap">
        <h1>Sample listings</h1>
        <p>Sample listings help you try the search, booking and moderation flows on a test site. They add 12 fictional chargers from 10 fictional hosts, with illustrative ratings. Their inboxes aren’t monitored, and every sample page asks search engines not to index it.</p>
        <p>Hosts and drivers can sign up from the site at any time. New hosts go to <strong>My account → Chargers</strong> to submit a listing for review.</p>
        <?php if($has):?>
        <p><a href="<?=esc_url(pkn_url('chargers'))?>">View the sample chargers</a>. Remove them before you open the site to real members.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('pkn_demo')?><input type="hidden" name="action" value="pkn_demo"><input type="hidden" name="op" value="remove"><?php submit_button('Remove sample listings','delete')?></form>
        <?php else:?>
        <p>Before you load them, activate the Wattperch theme and turn on “Discourage search engines” under Settings → Reading. The site must not have any chargers listed yet.</p>
        <form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>"><?php wp_nonce_field('pkn_demo')?><input type="hidden" name="action" value="pkn_demo"><input type="hidden" name="op" value="install"><?php submit_button('Load sample listings')?></form>
        <?php endif?>
        </div>
        <?php
    });
});
add_action('admin_post_pkn_demo',function(){
    if(!current_user_can('manage_options'))wp_die('Administrator access is required.');
    check_admin_referer('pkn_demo');
    try{
        if(($_POST['op']??'')==='remove')pkn_demo_remove();
        else pkn_demo_install();
    }catch(RuntimeException $e){wp_die(esc_html($e->getMessage()),'Wattperch',['back_link'=>true]);}
    wp_safe_redirect(admin_url('admin.php?page=plugkin-samples'));
    exit;
});
