<?php
defined('ABSPATH') || exit;
/* Sample workspace: Larkspur Linen Service, a fictional commercial laundry in Sacramento, California.
 * Times are relative to the moment the sample is loaded. Every sample record is flagged so it can be removed in one go. */

function sw_sample_loaded(){ return (int)get_option('sw_sample_org'); }

// Steps starting with "!" are marked as warnings.
function sw_sample_content($title,$summary,$when,$steps,$tags=''){
    return ['v'=>0,'title'=>$title,'summary'=>$summary,'when'=>$when,'tags'=>$tags,
        'steps'=>array_map(fn($s)=>str_starts_with($s,'!')?['t'=>substr($s,1),'w'=>1]:['t'=>$s,'w'=>0],$steps)];
}

function sw_sample_load(){
    if(sw_sample_loaded())return null;
    $people=[
        'dana'=>['demo_owner','Dana Whitfield','dana@larkspur.invalid','owner',1],
        'luis'=>['demo_manager','Luis Ferreira','luis@larkspur.invalid','admin',1],
        'aisha'=>['demo_editor','Aisha Karim','aisha@larkspur.invalid','editor',1],
        'tom'=>['demo_member','Tom Nguyen','tom@larkspur.invalid','member',1],
        'keisha'=>['sample_keisha','Keisha Brown','keisha@larkspur.invalid','editor',0],
        'grace'=>['sample_grace','Grace Liu','grace@larkspur.invalid','member',0],
        'ben'=>['sample_ben','Ben Ortega','ben@larkspur.invalid','member',0],
        'sam'=>['sample_sam','Sam Patel','sam@larkspur.invalid','member',0],
    ];
    foreach($people as [$login,,$email]){
        if(username_exists($login) || email_exists($email))return 'A user called '.$login.' or '.$email.' already exists. Remove it first.';
    }
    $creds=[];$u=[];
    foreach($people as $k=>[$login,$name,$email,$role,$show]){
        $pass=wp_generate_password(14,false,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'sw_member']);
        if(is_wp_error($uid))return $uid->get_error_message();
        update_user_meta($uid,'sw_sample',1);
        $u[$k]=$uid;
        if($show)$creds[]=[$role,$login,$pass,$name];
    }
    $org=sw_create_org('Larkspur Linen Service',$u['dana'],'51-200');
    update_option('sw_sample_org',$org,false);
    sw_set($org,'sample',1);
    foreach($people as $k=>$p){update_user_meta($u[$k],'sw_org',$org);update_user_meta($u[$k],'sw_role',$p[3]);}
    sw_set($org,'spaces',[
        'Plant floor'=>['color'=>'orange','lead'=>$u['aisha'],'about'=>'Washers, dryers, ironers and folding. Start-up, shutdown and cleaning.'],
        'Delivery routes'=>['color'=>'blue','lead'=>$u['luis'],'about'=>'Loading, routes, drivers and the end of the day.'],
        'Customer service'=>['color'=>'plum','lead'=>$u['keisha'],'about'=>'Accounts, missed pickups, claims and the phones.'],
        'Safety'=>['color'=>'rose','lead'=>$u['dana'],'about'=>'Spills, lockout, inspections and what to do when someone is hurt.'],
        'Office & HR'=>['color'=>'teal','lead'=>$u['luis'],'about'=>'Schedules, breaks, onboarding and policies.'],
    ]);
    sw_set($org,'interval',180);
    sw_set($org,'review_required',1);
    sw_set($org,'color','#C2410C');
    // A paid Business workspace, so read-and-sign, reminders and share links are all on.
    $start=sw_now()->modify('-40 days');
    sw_set($org,'plan','business');sw_set($org,'cycle','month');sw_set($org,'status','active');
    sw_set($org,'period_end',sw_now()->modify('+20 days')->format('Y-m-d'));
    sw_set($org,'invoices',[['date'=>$start->modify('+30 days')->format('Y-m-d'),'plan'=>'business','cycle'=>'month','amount'=>129,'number'=>'SW-'.$org.'-2','status'=>'Paid (test mode)'],['date'=>$start->format('Y-m-d'),'plan'=>'business','cycle'=>'month','amount'=>129,'number'=>'SW-'.$org.'-1','status'=>'Paid (test mode)']]);

    $at=fn($days)=>sw_now()->modify('-'.(int)round($days*1440).' minutes')->format('Y-m-d H:i:s');
    $ev=function($doc,$days,$text,$uid,$kind='event')use($at){ add_post_meta($doc,'_sw_event',['t'=>$at($days),'text'=>$text,'uid'=>(int)$uid,'kind'=>$kind]); };
    $all=array_values($u);

    /* Each document: settings, published versions oldest first as [content, by, reviewer, days ago, change note],
     * then an optional working copy, required reading, signatures (person => version signed), flags and extras. */
    $washer=sw_sample_content('Tunnel washer start-up checklist','Get the tunnel washer running safely and on the right formula before the first soiled carts come off the trucks.','Every morning at 5:30, by the first operator on the plant floor.',[
        'Check the floor around the load conveyor is dry and clear of carts and bags.',
        'Open the steam and water supply valves in the order on the yellow tag: water first, then steam.',
        '!Confirm the chemical drums are connected and above the red line. Never top up a drum while the pump is running.',
        'Switch on the main panel and wait for the controller to finish its self-test (about 90 seconds).',
        'Select the formula for the first load on the schedule. Hospital linen runs formula 4, restaurant linen formula 7.',
        'Run one empty cycle and check the temperature reaches 160 °F in the second module.',
        'Write the start time, temperature and your initials in the washer log.',
        '!Anything outside range: stop, lock the panel and call the shift lead before the first load.'],'washer, start-up, morning');
    $spill=sw_sample_content('Chemical spill response','What to do in the first ten minutes after a chemical spill on the plant floor or in the dock.','Any spill of detergent, bleach, sour or softener larger than a coffee cup.',[
        '!Stop work in the area and keep people back at least 10 feet.',
        'If the chemical touched skin or eyes, rinse at the nearest eyewash station for 15 minutes.',
        'Check the label or the safety data sheet binder at the dock door for the product.',
        'Put on gloves, goggles and an apron from the red spill cabinet.',
        'Surround the spill with absorbent socks, then cover it with pads, working from the outside in.',
        '!Never mix chlorine bleach with sour or acid cleaners. They release chlorine gas.',
        'Bag the used pads, label the bag with the product name and put it in the hazardous waste bin.',
        'Tell the shift lead and log the spill in the incident sheet before the end of the shift.'],'chemicals, spill, PPE');
    $loto=sw_sample_content('Lockout/tagout for flatwork ironers','How to make an ironer safe before clearing a jam, cleaning the rolls or changing a ribbon.','Before any hand goes past the feed guard.',[
        'Tell everyone working the ironer that you are locking it out.',
        'Stop the ironer with the normal stop button and let the rolls cool to the temperature on the panel.',
        '!Switch off the main disconnect and put your own lock and tag on it. One lock per person.',
        'Close and lock the gas valve.',
        'Press start to prove the machine won\'t run.',
        'Do the work.',
        'Check every tool and rag is out, then remove only your own lock.'],'ironer, lockout, safety');
    $truck=sw_sample_content('Route-day truck loading','Load the trucks so clean linen arrives dry, in stop order, and nothing shifts on the road.','Every route day, loading starts at 4:00 for the 5:30 departures.',[
        'Pull the route sheet for your truck from the dispatch board.',
        'Load carts in reverse stop order, last stop at the front of the box.',
        'Keep clean and soiled carts apart. Soiled bags go on the right-hand side only.',
        'Strap every cart row with two straps.',
        'Sign the load sheet and leave it on the dispatch board.'],'trucks, routes, loading');
    $truck2=$truck;
    $truck2['steps']=[['t'=>'Pull the route sheet for your truck from the dispatch board.','w'=>0],['t'=>'Load carts in reverse stop order, last stop at the front of the box.','w'=>0],['t'=>'Keep clean and soiled carts apart. Soiled bags go on the right-hand side only.','w'=>0],['t'=>'Strap every cart row with two straps.','w'=>0],['t'=>'Push each strapped row by hand. If a cart rocks, re-strap it before closing the door.','w'=>1],['t'=>'Check the lift gate is up and latched before you pull out.','w'=>1],['t'=>'Sign the load sheet and leave it on the dispatch board.','w'=>0]];
    $sorting=sw_sample_content('Soiled linen sorting','Sort soiled linen by customer and formula, and catch sharps and foreign objects before they reach the washer.','Whenever soiled carts come off a truck.',[
        '!Wear cut-resistant gloves and a gown. Never reach into a bag you can\'t see into.',
        'Weigh each customer\'s bags and write the weight on the sort sheet.',
        'Sort into towels, bed linen, table linen and kitchen rags.',
        'Pull out anything that isn\'t linen: pens, phones, sharps, cutlery. Sharps go straight into the yellow box.',
        'Keep heavily stained linen apart for formula 9.'],'sorting, soil, sharps');
    $missed=sw_sample_content('Missed customer pickup','What to do when a customer calls because their soiled linen wasn\'t picked up.','A customer calls or emails about a missed pickup.',[
        'Apologize and check the route sheet to see if the stop was skipped or the customer wasn\'t ready.',
        'If we skipped it, book a same-day pickup with dispatch.',
        'Log the call in the customer account.'],'customers, routes');
    $missed2=$missed;
    $missed2['steps'][]=['t'=>'Offer a credit for one delivery.','w'=>0];
    $driver=sw_sample_content('New driver first week','What a new route driver does in their first five days, and who signs off each day.','The first week of every new driver, including temps.',[
        'Day 1: ride along on Route 2 with a senior driver. Read and sign the truck loading and cash procedures.',
        'Day 2: load the truck under supervision. Practice the lift gate ten times.',
        'Day 3: drive Route 2 with the senior driver as passenger.',
        '!Day 4: pre-trip inspection on your own, checked by the route lead before you leave the yard.',
        'Day 5: drive the route alone. Ten-minute check-in with Luis at the end of the day.'],'drivers, onboarding');
    $claim=sw_sample_content('Damaged-goods claim','How to handle a customer\'s claim that we damaged or lost their linen.','A customer reports torn, stained, shrunk or missing items.',[
        'Ask for the item count and photos. Never argue on the first call.',
        'Check the customer\'s weight log and sort sheets for the dates they give.',
        'If the item is ours to replace, raise a credit up to $150 yourself. Above that, ask Dana.',
        'Reply in writing within two working days, even if the answer is no.'],'claims, customers');
    $forklift=sw_sample_content('Forklift pre-shift inspection','The checks every forklift driver makes before the first lift of the shift.','Start of every shift, for each forklift you drive.',[
        'Walk round: tires, forks, chains and mast, looking for cracks and leaks.',
        'Check the propane tank is secure and the valve doesn\'t hiss.',
        'Test the horn, lights, brakes and steering.',
        '!Any fault: take the key out, hang the red "Do not use" tag and tell the shift lead.',
        'Sign the inspection card in the holder on the mast.'],'forklift, inspection');
    $holiday=sw_sample_content('Holiday schedule 2026','Which days the plant runs on holidays in 2026 and how route days move.','Read before booking time off around a public holiday.',[
        'The plant runs a short shift on Memorial Day, July 4 and Labor Day.',
        'Thanksgiving and Christmas Day are closed. Routes move to the next day.',
        'Time off around a holiday needs four weeks\' notice.'],'holidays, schedule');
    $jam=sw_sample_content('Clearing an ironer jam','How to clear linen wrapped round the ironer rolls without getting burned or caught.','The ironer stops with a jam alarm, or linen wraps round a roll.',[
        '!Lock out the ironer first. Follow the lockout/tagout procedure.',
        'Let the rolls cool for 15 minutes.',
        'Cut the wrapped linen along the roll with the hook knife, never with scissors.'],'ironer, jam');
    $codes=sw_sample_content('Customer account codes','What the codes on route sheets and invoices mean.','Look it up when a route sheet or invoice has a code you don\'t know.',[
        'H: hospital or clinic. Always formula 4, always separate carts.',
        'R: restaurant. Table linen, aprons and kitchen rags.',
        'S: hotel or short-stay rental. Bed linen and towels.',
        'G: gym or spa. Towels only.',
        'A star after the code means the customer pays on delivery.',
        'COD-HOLD means don\'t deliver until the account is paid. Call Keisha.'],'codes, accounts, reference');
    $cash=sw_sample_content('Driver end-of-day cash and tickets','How drivers hand in cash, checks and signed delivery tickets at the end of a route.','When you get back to the yard, before you go home.',[
        'Count cash and checks in the cab and write the totals on the envelope.',
        'Put signed delivery tickets in stop order with the envelope.',
        'Drop the envelope in the safe slot by dispatch. Never leave it on the desk.',
        '!If the cash doesn\'t match the tickets, write the difference on the envelope and text Luis before you leave.'],'cash, drivers, end of day');
    $cash1=$cash;$cash1['steps']=array_slice($cash['steps'],0,3);
    $cash2=$cash1;$cash2['steps'][2]['t']='Drop the envelope in the safe slot by dispatch.';
    $fire=sw_sample_content('Fire extinguisher monthly check','The monthly check of every extinguisher in the plant, the dock and the office.','The first Monday of every month.',[
        'Walk the extinguisher map. There are 14: 9 on the plant floor, 3 in the dock, 2 in the office.',
        'Check each one is on its hook, not blocked, and the gauge needle is in the green.',
        'Check the pin and tamper seal are in place.',
        '!A needle out of the green or a missing seal: take it out of service and call the service company.',
        'Initial and date the tag on each extinguisher.'],'fire, inspection');
    $breaks=sw_sample_content('Breaks and meal periods','When breaks are taken on each shift and how to record them, in line with California rules.','Every shift, for every hourly employee.',[
        'A 10-minute paid rest break for every 4 hours worked.',
        'A 30-minute unpaid meal break before the end of the fifth hour.',
        'Clock out and back in for meal breaks. Rest breaks aren\'t clocked.',
        'If work stops you taking a break, tell your lead the same day so we can pay the premium.'],'breaks, HR, policy');

    $docs=[
        ['c'=>$washer,'space'=>'Plant floor','type'=>'checklist','owner'=>'aisha','author'=>'aisha','interval'=>90,
            'vers'=>[[$washer,'aisha','luis',300,''],[$washer,'aisha','luis',190,'Added the temperature check in module 2.'],[$washer,'aisha','dana',110,'Formula numbers changed with the new chemical supplier.'],[$washer,'aisha','luis',20,'Drums must be topped up with the pump off, after a near miss on the dock.']],
            'reads'=>'all','ack_v'=>4,'acks'=>['dana'=>4,'luis'=>4,'aisha'=>4,'keisha'=>4,'grace'=>4,'ben'=>4,'tom'=>3,'sam'=>3],'views'=>212],
        ['c'=>$spill,'space'=>'Safety','type'=>'procedure','owner'=>'dana','author'=>'dana','interval'=>180,
            'vers'=>[[$spill,'dana','luis',240,''],[$spill,'dana','luis',60,'Added the warning about mixing bleach with sour.']],
            'reads'=>'all','ack_v'=>2,'acks'=>['dana'=>2,'luis'=>2,'aisha'=>2,'keisha'=>2,'grace'=>2,'ben'=>2,'sam'=>2,'tom'=>1],'views'=>148],
        ['c'=>$loto,'space'=>'Safety','type'=>'procedure','owner'=>'dana','author'=>'luis','interval'=>180,
            'vers'=>[[$loto,'luis','dana',520,''],[$loto,'luis','dana',380,'One lock per person.'],[$loto,'dana','luis',200,'Added the gas valve.']],
            'reads'=>['aisha','grace','tom','sam'],'ack_v'=>3,'acks'=>['aisha'=>3,'grace'=>3,'tom'=>3,'sam'=>3],'views'=>96,'stale'=>1],
        ['c'=>$truck,'space'=>'Delivery routes','type'=>'procedure','owner'=>'luis','author'=>'luis','interval'=>180,
            'vers'=>[[$truck,'luis','dana',400,''],[$truck,'luis','dana',260,'Soiled bags on the right-hand side only.'],[$truck,'ben','luis',150,'Two straps per row.']],
            'work'=>[$truck2,'luis','review','Added the push test and the lift gate check after two carts tipped on Route 4.','dana',0.4],
            'reads'=>['luis','ben','tom','sam'],'ack_v'=>3,'acks'=>['luis'=>3,'ben'=>3,'tom'=>3,'sam'=>3],'views'=>133],
        ['c'=>$sorting,'space'=>'Plant floor','type'=>'procedure','owner'=>'aisha','author'=>'grace','interval'=>180,
            'vers'=>[],'work'=>[$sorting,'grace','review','First version, written from how we sort on the early shift.','aisha',1.2],'views'=>4],
        ['c'=>$missed,'space'=>'Customer service','type'=>'procedure','owner'=>'keisha','author'=>'keisha','interval'=>365,
            'vers'=>[[$missed,'keisha','luis',90,'']],
            'work'=>[$missed2,'keisha','changes','Offer a credit when we missed the stop.','luis',2,'A credit for every missed pickup is too generous. Only when the route sheet shows we skipped the stop, and cap it at one delivery a month.'],'views'=>41],
        ['c'=>$driver,'space'=>'Delivery routes','type'=>'checklist','owner'=>'luis','author'=>'luis','interval'=>180,
            'vers'=>[[$driver,'luis','dana',130,''],[$driver,'luis','dana',35,'Pre-trip inspection on day 4 is checked by the route lead.']],
            'reads'=>['ben','tom'],'ack_v'=>2,'acks'=>['ben'=>2],'views'=>37],
        ['c'=>$claim,'space'=>'Customer service','type'=>'procedure','owner'=>'keisha','author'=>'keisha','interval'=>180,
            'vers'=>[[$claim,'keisha','dana',171,'']],'views'=>58],
        ['c'=>$forklift,'space'=>'Plant floor','type'=>'checklist','owner'=>'aisha','author'=>'aisha','interval'=>180,
            'vers'=>[[$forklift,'aisha','dana',160,'']],
            'flags'=>[['tom',3,'Forklift 2 has been electric since March. The propane check doesn\'t apply to it and there\'s nothing about the battery charge.']],'views'=>77],
        ['c'=>$holiday,'space'=>'Office & HR','type'=>'policy','owner'=>'luis','author'=>'luis','interval'=>365,
            'vers'=>[[$holiday,'luis','dana',330,'']],'archived'=>25,'views'=>64],
        ['c'=>$jam,'space'=>'Plant floor','type'=>'procedure','owner'=>'aisha','author'=>'aisha','interval'=>180,
            'vers'=>[],'work'=>[$jam,'aisha','draft','','',0.2],'views'=>2],
        ['c'=>$codes,'space'=>'Customer service','type'=>'reference','owner'=>'keisha','author'=>'keisha','interval'=>365,
            'vers'=>[[$codes,'keisha','luis',70,'']],'share'=>1,'views'=>189],
        ['c'=>$cash,'space'=>'Delivery routes','type'=>'procedure','owner'=>'luis','author'=>'luis','interval'=>180,
            'vers'=>[[$cash1,'luis','dana',410,''],[$cash2,'luis','dana',230,'Envelopes go in the safe slot.'],[$cash,'luis','dana',12,'Never leave the envelope on the desk. Text Luis if the cash doesn\'t match.']],
            'reads'=>['ben','tom','sam'],'ack_v'=>3,'acks'=>['ben'=>3,'tom'=>2,'sam'=>2],'views'=>88],
        ['c'=>$fire,'space'=>'Safety','type'=>'checklist','owner'=>'dana','author'=>'dana','interval'=>30,
            'vers'=>[[$fire,'dana','luis',190,''],[$fire,'dana','luis',10,'Map updated: 14 extinguishers after the dock extension.']],'views'=>52],
        ['c'=>$breaks,'space'=>'Office & HR','type'=>'policy','owner'=>'luis','author'=>'luis','interval'=>365,
            'vers'=>[[$breaks,'luis','dana',280,''],[$breaks,'luis','dana',45,'Premium pay when a break is missed.']],
            'reads'=>'all','ack_v'=>2,'acks'=>['dana'=>2,'luis'=>2,'aisha'=>2,'keisha'=>2,'grace'=>2,'ben'=>2,'tom'=>2,'sam'=>2],'views'=>120],
    ];
    $ids=[];
    foreach($docs as $i=>$d){
        $vers=$d['vers'];
        $first=$vers?$vers[0][3]:($d['work'][5]??1);
        $created=$at($first+1);
        $title=$vers?end($vers)[0]['title']:$d['c']['title'];
        $id=sw_insert('doc',$org,$title,['space'=>$d['space'],'type'=>$d['type'],'owner'=>$u[$d['owner']],'author'=>$u[$d['author']],'interval'=>$d['interval'],'created'=>$created,'views'=>$d['views'],'sample'=>1],
            ['post_date'=>$created,'post_date_gmt'=>get_gmt_from_date($created),'post_author'=>$u[$d['author']]]);
        $ids[$i]=$id;
        $ev($id,$first+1,'Started as a draft',$u[$d['author']]);
        $live=null;$old=[];
        foreach($vers as $n=>[$c,$by,$rev,$ago,$note]){
            if($live)array_unshift($old,$live);
            $live=$c;$live['v']=$n+1;$live['by']=$u[$by];$live['rev']=$u[$rev];$live['at']=$at($ago);$live['note']=$note;
            $ev($id,$ago+0.3,'Sent for review to '.$people[$rev][1],$u[$by],'submitted');
            $ev($id,$ago,'Published version '.($n+1).($note?': '.$note:''),$u[$rev],'published');
        }
        if($live){
            sw_set($id,'live',$live);
            sw_set($id,'versions',$old);
            $last=end($vers)[3];
            sw_set($id,'reviewed_at',$at($last));
            $due=sw_now()->modify('-'.$last.' days')->modify('+'.$d['interval'].' days')->format('Y-m-d');
            sw_set($id,'review_due',$due);
            wp_update_post(['ID'=>$id,'post_content'=>wp_slash(sw_plain($live))]);
        }
        if(!empty($d['work'])){
            [$c,$by,$state,$note,$rev,$ago]=$d['work']+[6=>''];
            sw_set($id,'work',$c);
            sw_set($id,'work_by',$u[$by]);
            sw_set($id,'work_state',$state);
            sw_set($id,'work_note',$note);
            if($rev)sw_set($id,'reviewer',$u[$rev]);
            if(!$live)wp_update_post(['ID'=>$id,'post_content'=>wp_slash(sw_plain($c))]);
            if($state!=='draft'){
                sw_set($id,'submitted_at',$at($ago));
                $ev($id,$ago,'Sent for review to '.$people[$rev][1],$u[$by],'submitted');
                sw_alert($org,'review',$people[$by][1].' sent '.$c['title'].' for review.',(string)$u[$rev],['doc'=>$id]);
            }else $ev($id,$ago,'Edited the draft',$u[$by]);
            if($state==='changes'){
                $msg=$d['work'][6];
                sw_set($id,'review_note',['text'=>$msg,'by'=>$u[$rev],'at'=>$at($ago-1)]);
                $ev($id,$ago-1,'Asked for changes: "'.$msg.'"',$u[$rev],'returned');
                sw_alert($org,'changes',$people[$rev][1].' asked for changes to '.$c['title'].': "'.$msg.'"',(string)$u[$by],['doc'=>$id]);
            }
        }
        if(!empty($d['reads'])){
            sw_set($id,'reads_on',1);
            sw_set($id,'readers',$d['reads']==='all'?[]:array_map(fn($k)=>$u[$k],$d['reads']));
            sw_set($id,'ack_v',$d['ack_v']);
            $acks=[];
            foreach($d['acks'] as $k=>$v)$acks[$u[$k]]=['v'=>$v,'at'=>$at(max(0.5,$vers[$v-1][3]-1-($u[$k]%5)*0.7))];
            sw_set($id,'acks',$acks);
            $ev($id,end($vers)[3]-0.1,'Made required reading'.($d['reads']==='all'?' for everyone':' for '.count($d['reads']).' people'),$u[$d['owner']]);
            foreach($d['reads']==='all'?array_keys($people):$d['reads'] as $k)if(($d['acks'][$k]??0)<$d['ack_v'])sw_alert($org,'read',$title.' changed. Read it and sign that you have.',(string)$u[$k],['doc'=>$id]);
        }
        foreach($d['flags']??[] as [$who,$ago,$note]){
            sw_set($id,'flags',[['uid'=>$u[$who],'at'=>$at($ago),'note'=>$note,'open'=>1]]);
            $ev($id,$ago,'Flagged as out of date: "'.$note.'"',$u[$who],'flagged');
            sw_alert($org,'flag',$people[$who][1].' flagged '.$title.' as out of date: "'.$note.'"',(string)$u[$d['owner']],['doc'=>$id]);
        }
        if(!empty($d['share'])){
            sw_set($id,'token',sw_token(32));
            sw_set($id,'share_on',1);
            $ev($id,30,'Turned on the share link',$u[$d['owner']],'shared');
        }
        if(!empty($d['archived'])){
            sw_set($id,'archived',$at($d['archived']));
            $ev($id,$d['archived'],'Archived. It no longer shows in the library or on reading lists',$u['luis'],'archived');
        }
        if(!empty($d['stale'])){
            sw_set($id,'due_notified','over:'.sw_meta($id,'review_due'));
            $ev($id,20,'Review date passed',0,'stale');
            sw_alert($org,'stale',$title.' passed its review date. Check it\'s still right and publish a new version, or confirm it as is.',(string)$u[$d['owner']],['doc'=>$id]);
        }
    }
    // The damaged-goods claim is due in 9 days, so its owner already has the reminder.
    sw_set($ids[7],'due_notified','soon:'.sw_meta($ids[7],'review_due'));
    sw_alert($org,'due',sw_name($ids[7]).' is due for review on '.sw_date_label(sw_meta($ids[7],'review_due'),'M j').'.',(string)$u['keisha'],['doc'=>$ids[7]]);
    add_post_meta($ids[0],'_sw_event',['t'=>$at(6),'text'=>'Can we add a photo of the yellow valve tag? New starters keep asking which valve is which.','uid'=>$u['grace'],'kind'=>'note']);
    sw_alert($org,'team','Sam Patel joined the workspace as Member.','admins');
    return $creds;
}

function sw_sample_remove(){
    $org=sw_sample_loaded();
    if($org && get_post_type($org)==='sw_org')wp_delete_post($org,true);
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach(get_users(['meta_key'=>'sw_sample','meta_value'=>1,'fields'=>'ID']) as $uid)wp_delete_user((int)$uid);
    delete_option('sw_sample_org');
}
