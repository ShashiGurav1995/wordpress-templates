<?php
defined('ABSPATH') || exit;

// company, contact, city, state, type, since, reply, certificates, jobs, story. Certificate numbers are marked SAMPLE so they can't be mistaken for real ones.
function tkl_demo_suppliers(){
    return [
        ['Fernfold Paperworks','Nadia P.','Portland','OR','Converter','2014','within a few hours',['FSC Chain of Custody','How2Recycle member'],412,'We fold, glue and print paper mailers on two machines in an old print shop in Southeast Portland. Every sheet we buy is FSC recycled kraft, and every mailer goes in the blue bin.'],
        ['Second Flute Corrugated','Marcus O.','Atlanta','GA','Converter','2009','within an hour',['FSC Chain of Custody','How2Recycle member'],863,'A family box plant running recycled-content board. We cut short runs other plants won’t touch, and we’ll help you shrink a box until it fits the product instead of the other way round.'],
        ['Pulpline Molders','Grace H.','Grand Rapids','MI','Manufacturer','2017','within a few hours',['BPI Certified Compostable','TÜV OK compost HOME'],295,'We mold recycled newsprint and sugarcane fiber into trays, carriers and clamshells. Our presses run on wet pulp, so there’s no plastic anywhere in the line.'],
        ['Amberline Glassworks','Owen T.','Toledo','OH','Distributor','2011','within a day',['How2Recycle member'],540,'Amber and flint glass jars and aluminium tins, warehoused in Toledo and shipped in recycled cartons. We screen print small runs in-house.'],
        ['Loop & Lid Returnables','Priya S.','Austin','TX','Manufacturer','2020','within an hour',['B Corp'],148,'Stainless steel containers built to be returned, washed and used again, hundreds of times. We also help brands set up the deposit and return loop.'],
        ['Gumstrip Supply','Diego R.','Denver','CO','Distributor','2016','within a few hours',['FSC Chain of Custody'],377,'Paper void fill, kraft wrap and paper tape for brands moving off bubble wrap and foam peanuts. Same-day dispatch from Denver.'],
        ['Kelpwise Films','Lena K.','Monterey','CA','Manufacturer','2022','within a day',['TÜV OK compost HOME'],41,'Plant-based films laminated into stand-up pouches that break down in a backyard compost heap. Made in small runs on the Monterey coast.'],
        ['Studio Tessellate','Ari B.','Brooklyn','NY','Design studio','2015','within a few hours',[],220,'A three-person packaging studio. We design unboxing experiences that use less material, and we prepare print-ready dielines for any supplier on Tuckleaf.'],
        ['Carbon Ledger Packaging','Jonah M.','Minneapolis','MN','Consultant','2018','within a day',['B Corp'],134,'We measure the footprint of your packaging, line by line, and show you which change saves the most for the least money.'],
    ];
}

// supplier, category, title, material, end, FSC, % recycled, size, unit, case pack, tiers, in stock, lead days, fulfil, parcel fee, print fee (0 = none), sample price (-1 = none), g CO2e per unit, specs, rating, count, description, photo, reviews
function tkl_demo_products(){
    return [
        [0,'mailers','Recycled kraft mailer envelope, 9 × 12 in','Kraft paper','recyclable',1,100,'9 × 12 in, 1.5 in gusset','mailer',100,[[100,0.89],[500,0.68],[1000,0.52],[5000,0.41]],18400,3,['parcel','freight'],14,120,0,18,"Paper weight: 120 gsm recycled kraft\nPeel-and-seal strip plus a second strip for returns\nPrints one or two colors, water-based ink",4.9,186,'A flat-pack paper mailer for apparel, books and anything that doesn’t need a box. A second adhesive strip lets customers send returns in the same mailer.','kraft-envelope.webp',
            [['Maya R., linen studio',5,'Switched from poly mailers and our customers noticed. Nadia sent samples the same week.'],['Tom W., bookshop',5,'Strong enough for hardbacks. The return strip is genuinely useful.']]],
        [0,'fill','Honeycomb paper wrap roll, 15 in × 250 ft','Kraft paper','recyclable',1,0,'15 in × 250 ft','roll',4,[[4,38],[24,31.5],[96,26.8]],640,2,['parcel','pickup'],18,0,8,0,"Expands to 3D honeycomb as it’s pulled\nNo tape needed: it grips itself\nFits standard 15 in dispensers",4.8,63,'Die-cut kraft paper that opens into a cushioning honeycomb when pulled. It replaces bubble wrap for glass, ceramics and candles.','honeycomb.webp',
            [['Jess L., candle maker',5,'Zero breakages in two months of shipping jars.'],['Rui C., ceramicist',4,'Takes a few tries to get the stretch right, then it’s great.']]],
        [1,'boxes','Recycled corrugated shipping box, 12 × 9 × 4 in','Recycled corrugated','recyclable',1,95,'12 × 9 × 4 in inside','box',25,[[100,1.45],[500,1.12],[1000,0.94],[5000,0.79]],12500,5,['parcel','freight','pickup'],22,180,0,95,"32 ECT single-wall, B flute\nShips flat in bundles of 25\nOne-color flexo print inside or out",4.9,241,'A crush-tested mailer box from 95% recycled board. Fits shoes, folded garments and most subscription kits.','shipping-box.webp',
            [['Kemi A., skincare brand',5,'Second Flute shaved half an inch off our old box and our shipping bill dropped.'],['Luis P., coffee roaster',5,'Consistent quality across three reorders.']]],
        [1,'boxes','Single-wall kraft cube box, 8 × 8 × 8 in','Recycled corrugated','recyclable',1,90,'8 × 8 × 8 in inside','box',25,[[50,1.1],[250,0.86],[1000,0.71]],3200,4,['parcel','pickup'],18,0,5,70,"32 ECT, C flute\nRegular slotted carton\nTape or gummed paper to close",4.7,58,'A plain kraft cube for gift sets and bundles. Low minimum, so you can test a size before committing.','cube-box.webp',
            [['Ann B., tea company',5,'Fifty boxes was exactly what we needed for a pop-up.'],['Will S., soap maker',4,'Solid box. I’d like a printed option.']]],
        [2,'food','Bagasse clamshell takeout box, 9 × 6 in','Sugarcane bagasse','industrial',0,0,'9 × 6 × 3 in','clamshell',250,[[250,0.42],[1000,0.31],[5000,0.24]],42000,6,['parcel','freight'],19,0,0,22,"Holds hot food up to 212 °F\nMicrowave safe, grease resistant\nNo added PFAS",4.8,129,'A sturdy takeout clamshell molded from sugarcane fiber. Certified for commercial composting, with no added PFAS.','bagasse.webp',
            [['Rosa D., food truck',5,'Holds up to wet curries without going soggy.'],['Ben K., cafe',5,'Our compost hauler accepts them, which was the whole point.']]],
        [2,'food','Molded fiber 2-cup carrier','Molded fiber','home',0,100,'2-cup, fits 8–20 oz cups','carrier',300,[[300,0.27],[1200,0.21],[6000,0.16]],900,4,['parcel','freight'],16,0,0,9,"Recycled newsprint fiber\nStacks 300 to a sleeve\nBreaks down in a home compost heap",4.7,44,'A drink carrier pressed from recycled newsprint. Customers can tear it up and drop it in their own compost.','cup-carrier.webp',
            [['Hana M., coffee bar',5,'Customers ask what it’s made of. Great conversation starter.'],['Eli G., juice shop',4,'Stock ran low once, but Grace told us in advance.']]],
        [2,'inserts','Recycled pulp 12-cell tray','Molded fiber','home',0,100,'12 cells, 2.1 in each','tray',150,[[150,0.34],[750,0.26],[3000,0.19]],9000,5,['parcel','freight'],16,0,0,12,"Fits 12 eggs, ornaments or small jars\nCustom cell sizes on request\nNo coatings or dyes",4.8,71,'A cell tray that holds small fragile items apart in transit. Home compostable and made from recycled pulp.','pulp-tray.webp',
            [['Sara N., bakery',5,'We use them for macaron gift boxes.'],['Paul F., farm stand',5,'Exactly as described, quick to ship.']]],
        [3,'jars','Amber glass jar with metal lid, 8 oz','Glass','recyclable',0,30,'8 oz, 70-400 neck','jar',24,[[48,1.35],[240,1.08],[1200,0.89]],7200,3,['parcel','freight'],24,250,6,160,"UV-filtering amber glass\nBlack metal lid with plastic-free liner\nScreen printing in one or two colors",4.9,152,'A heavy amber jar for creams, candles and dry goods. Glass is endlessly recyclable, and the lid liner is plastic-free.','amber-jar.webp',
            [['Ivy C., candle brand',5,'Zero breakage in a pallet shipment. Owen packs well.'],['Matt H., spice blender',5,'Screen print came out crisp.']]],
        [3,'jars','Aluminium screw-top tin, 4 oz','Aluminium','recyclable',0,70,'4 oz, 2.6 in diameter','tin',50,[[100,0.98],[500,0.79],[2000,0.64]],5000,3,['parcel','pickup'],16,150,4,48,"Seamless aluminium, food safe lining\nScrew-top lid\nLaser etching or one-color print",4.8,88,'A lightweight tin for balms, tea and spices. Aluminium is light to ship and recycles again and again.','tin.webp',
            [['Noor A., lip balm maker',5,'Lids thread perfectly every time.'],['Chris J., tea blender',4,'Great tin. Etching took an extra week.']]],
        [4,'reuse','Returnable stainless steel container, 24 oz','Stainless steel','reusable',0,0,'24 oz, 6.5 × 4.5 in','container',12,[[24,7.8],[120,6.9],[480,5.95]],1440,7,['parcel','pickup'],20,90,12,0,"18/8 stainless steel, dishwasher safe\nSilicone seal, leak-proof\nRated for 500+ wash cycles",4.9,97,'A leak-proof steel container for meal kits, refill stores and takeout loops. Charge a deposit, take it back, wash it, send it out again.','steel-container.webp',
            [['Dev R., meal kit company',5,'Priya helped us set up the deposit. Return rate is 91%.'],['Ella T., refill shop',5,'Built like a tank.']]],
        [5,'fill','Recycled kraft void-fill paper roll','Kraft paper','recyclable',1,100,'15 in × 1,500 ft','roll',2,[[2,42],[10,36],[40,31]],380,1,['parcel','pickup'],16,0,0,0,"50 gsm recycled kraft\nFits standard void-fill dispensers\nCrumples soft, no dust",4.7,66,'Plain recycled kraft for filling gaps in boxes. Replaces foam peanuts and air pillows.','void-fill.webp',
            [['Kat O., online bookshop',5,'Ships the next morning, every time.'],['Ray V., print studio',4,'Good paper. The core is a little loose.']]],
        [5,'fill','Kraft wrapping sheets, 24 × 36 in','Kraft paper','recyclable',1,100,'24 × 36 in','sheet',250,[[500,0.18],[2500,0.13],[10000,0.09]],60000,2,['parcel','freight'],18,0,0,6,"60 gsm recycled kraft\nPacked 250 to a bundle\nPrints one color on request",4.8,49,'Pre-cut kraft sheets for wrapping gifts, interleaving and lining boxes.','kraft-sheets.webp',
            [['Mina G., florist',5,'Right weight for wrapping stems.'],['Zach E., gift shop',5,'Half the price of our old supplier.']]],
        [6,'pouches','Home-compostable stand-up pouch, 6 × 9 in','Plant-based film','home',0,0,'6 × 9 × 3.5 in gusset','pouch',500,[[500,0.38],[2000,0.29],[10000,0.22]],26000,8,['parcel','freight'],22,300,0,14,"Kraft paper outer, plant-based inner film\nZip lock and tear notch\nPrinted in up to four colors",4.6,23,'A stand-up pouch with a zip that breaks down in a backyard compost heap within six months.','pouch.webp',
            [['Lou B., granola brand',5,'Finally a pouch that matches our label claims.'],['Ines F., coffee roaster',4,'Good barrier. We added a valve later.']]],
    ];
}

// supplier, category, title, hourly rate, hours, modes, days, start hours, includes, rating, count, description, photo, private meeting details, reviews
function tkl_demo_services(){
    return [
        [7,'design','Unboxing design consult',120,1,['video'],['Tue','Wed','Thu'],[10,13,15],'A one-hour review of your current packaging and a written list of changes',4.9,58,'Bring your current box and a product. We look at what customers see, what they throw away and what you could drop, and send you a short written plan afterwards.','design-consult.webp','Video link: https://meet.example.com/tessellate-consult (sample)',
            [['Olive S., jewelry brand',5,'We cut two inserts and a sticker and the unboxing got better.'],['Femi O., candle brand',5,'Practical and honest.']]],
        [7,'design','Dieline and print file preparation',95,2,['video'],['Mon','Wed','Fri'],[9,13],'A print-ready dieline for one box, mailer or pouch, matched to a supplier on Tuckleaf',4.8,34,'We draw the dieline to your supplier’s specs, place your artwork and check bleeds and folds, so the first proof is right.','dieline.webp','Video link: https://meet.example.com/tessellate-dielines (sample)',
            [['Hugo P., chocolate maker',5,'The supplier approved the file first time.'],['Rina K., tea brand',4,'Fast work. One revision needed.']]],
        [8,'audit','Packaging footprint audit',140,2,['video','onsite'],['Mon','Tue','Thu'],[9,13],'A line-by-line footprint of your packaging and the three changes worth making first',4.9,41,'We weigh every component, map where it comes from and where it ends up, and rank the changes by the CO₂e and money they save.','audit.webp','Video link or site visit within 60 miles of Minneapolis. Details confirmed in the thread (sample)',
            [['Grant L., apparel brand',5,'The report paid for itself on the first change.'],['Joy W., pet food brand',5,'Clear numbers, no greenwash.']]],
        [1,'prototype','Box prototype fitting session',75,1,['onsite'],['Wed','Fri'],[10,11,14],'Three sample boxes cut to size while you watch, to take home',4.8,29,'Bring your product to the plant. We cut prototypes on our sample table until the fit is right, then quote the run.','prototype.webp','Second Flute Corrugated, sample room, loading dock B (sample address shared after confirming)',
            [['Tara N., ceramics studio',5,'Left with a box that fit perfectly.'],['Abe Y., hardware brand',4,'Useful. Bring several products if you have them.']]],
        [4,'switch','Plastic-free switch-over plan',85,1,['video'],['Tue','Thu'],[11,15,16],'A plan for moving one product line to reusable or plastic-free packaging, with costs',4.9,37,'We go through your current packaging, list plastic-free and reusable swaps with prices from suppliers here, and plan a test run.','switch-plan.webp','Video link: https://meet.example.com/loopandlid-plan (sample)',
            [['Sam G., refill store',5,'Priya’s plan saved us months of research.'],['Lia M., cosmetics brand',5,'Very clear about the cost of each option.']]],
    ];
}

function tkl_demo_install(){
    if(tkl_posts('item',['post_status'=>'any','numberposts'=>1]))tkl_error('Load the samples on a site with no listings.');
    if(get_template()!=='tuckleaf')tkl_error('Activate the Tuckleaf theme first.');
    if(get_option('blog_public'))tkl_error('Turn on “Discourage search engines” under Settings → Reading before loading sample data.');
    $suppliers=[];
    foreach(tkl_demo_suppliers() as $i=>[$company,$name,$city,$state,$type,$since,$reply,$certs,$jobs,$story]){
        $uid=wp_insert_user(['user_login'=>'demo_tuckleaf_'.$i,'user_email'=>'supplier'.$i.'@tuckleaf.invalid','user_pass'=>wp_generate_password(40),
            'display_name'=>$name,'nickname'=>$name,'user_nicename'=>sanitize_title($company).'-sample','role'=>'tkl_supplier']);
        if(is_wp_error($uid))tkl_error($uid->get_error_message());
        $numbers=[];
        foreach($certs as $n=>$c)$numbers[$c]='SAMPLE-'.strtoupper(substr(preg_replace('/[^A-Za-z]/','',$c),0,3)).'-'.(1040+$i*37+$n);
        // Kelpwise is left unchecked so the moderation queue has a certificate to look at.
        foreach(['company'=>$company,'city'=>$city,'state'=>$state,'type'=>$type,'since'=>$since,'reply'=>$reply,'certs'=>$certs,'cert_no'=>$numbers,
            'story'=>$story,'verified'=>$i===6?'':1,'sample_jobs'=>$jobs,'sample'=>1] as $k=>$v){
            if($v!=='' && $v!==[])update_user_meta($uid,'tkl_'.$k,$v);
        }
        $suppliers[$i]=$uid;
    }
    $add=function($s,$title,$about,$fields,$photo,$rating,$count,$reviews) use ($suppliers){
        $id=wp_insert_post(['post_type'=>'tkl_item','post_status'=>'publish','post_author'=>$suppliers[$s],'post_title'=>$title,'post_content'=>$about]);
        foreach($fields+['photo'=>$photo,'approved'=>1,'sample'=>1,'sample_rating'=>$rating,'sample_count'=>max(0,$count-count($reviews))] as $k=>$v)tkl_set($id,$k,$v);
        foreach($reviews as $n=>[$who,$stars,$text]){
            $r=wp_insert_post(['post_type'=>'tkl_review','post_status'=>'publish','post_author'=>0,'post_parent'=>$id,'post_title'=>$who,'post_content'=>$text,
                'post_date'=>tkl_now()->modify('-'.(6+$n*11+$s*3).' days')->format('Y-m-d H:i:s')]);
            tkl_set($r,'stars',$stars);
            tkl_set($r,'sample',1);
        }
        return $id;
    };
    foreach(tkl_demo_products() as [$s,$cat,$title,$material,$end,$fsc,$recycled,$size,$unit,$case,$tiers,$left,$lead,$fulfil,$ship,$print,$sample,$co2,$specs,$rating,$count,$about,$photo,$reviews]){
        $id=$add($s,$title,$about,['kind'=>'product','cat'=>$cat,'material'=>$material,'end'=>$end,'fsc'=>$fsc,'recycled'=>$recycled,'size'=>$size,'unit'=>$unit,
            'case_pack'=>$case,'tiers'=>$tiers,'lead'=>$lead,'fulfil'=>$fulfil,'ship_fee'=>$ship,'print'=>$print?1:0,'print_fee'=>$print,'sample_price'=>$sample,'co2'=>$co2,'specs'=>$specs],
            $photo,(float)$rating,$count,$reviews);
        update_post_meta($id,'_tkl_left',$left);
    }
    foreach(tkl_demo_services() as [$s,$cat,$title,$rate,$length,$modes,$days,$starts,$includes,$rating,$count,$about,$photo,$meet,$reviews]){
        $id=$add($s,$title,$about,['kind'=>'service','cat'=>$cat,'rate'=>$rate,'length'=>$length,'mode'=>$modes,'days'=>$days,'starts'=>$starts,'includes'=>$includes,'meet'=>$meet],
            $photo,(float)$rating,$count,$reviews);
        // Some upcoming times are already taken, so the calendar shows a realistic mix.
        $n=0;
        foreach(tkl_slots(get_post($id),4) as $date=>$row){
            foreach(array_keys($row) as $k=>$h){
                if(($n+$k)%3===0)for($x=$h;$x<$h+$length;$x++)add_option(tkl_slot_key($suppliers[$s],$date,$x),'sample','',false);
            }
            $n++;
        }
    }
}

function tkl_demo_remove(){
    global $wpdb;
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(tkl_posts('item',['post_status'=>'any','meta_key'=>'_tkl_sample','meta_value'=>1,'fields'=>'ids']) as $id)wp_delete_post($id,true);
    foreach(get_users(['meta_key'=>'tkl_sample','meta_value'=>1,'fields'=>'ID']) as $uid){
        $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",$wpdb->esc_like('tkl_slot_'.$uid.'_').'%','tkl\_sample\_%\_'.(int)$uid));
        wp_delete_user((int)$uid);
    }
    wp_cache_flush();
}
