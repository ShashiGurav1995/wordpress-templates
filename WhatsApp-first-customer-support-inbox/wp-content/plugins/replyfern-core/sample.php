<?php
defined('ABSPATH') || exit;
/* Sample workspace: Marigold Lane Salon & Spa, a fictional salon in Austin. Every time is relative to the moment it loads.
 * Phone numbers use the 555-01xx range, which is reserved for fiction. */

const RF_SAMPLE_PEOPLE=[
    'owner'=>['demo_owner','Nadia Brooks','owner'],
    'super'=>['demo_super','Omar Haddad','admin'],
    'leah'=>['demo_agent','Leah Park','agent'],
    'sam'=>['demo_agent2','Sam Ortiz','agent'],
    'viewer'=>['demo_viewer','Priya Shah','viewer'],
];

function rf_sample_remove(){
    foreach(get_posts(['post_type'=>'rf_org','post_status'=>'private','numberposts'=>-1,'fields'=>'ids','meta_query'=>[['key'=>'_rf_sample','value'=>'1']]]) as $org){
        $users=rf_members($org);
        wp_delete_post($org,true);
        require_once ABSPATH.'wp-admin/includes/user.php';
        foreach($users as $u)if(get_user_meta($u->ID,'rf_sample',true) || str_ends_with($u->user_email,'@marigold-lane.invalid'))wp_delete_user($u->ID);
    }
    foreach(RF_SAMPLE_PEOPLE as [$login])if($u=get_user_by('login',$login)){require_once ABSPATH.'wp-admin/includes/user.php';wp_delete_user($u->ID);}
}

function rf_sample_load(){
    rf_sample_remove();
    $now=time();
    $at=fn($min)=>get_date_from_gmt(gmdate('Y-m-d H:i:s',$now-(int)round($min*60)));
    $creds=[];$U=[];
    foreach(RF_SAMPLE_PEOPLE as $key=>[$login,$name,$role]){
        $pass=wp_generate_password(14,false,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$login.'@marigold-lane.invalid','user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'rf_member']);
        if(is_wp_error($uid))return 'Could not create '.$login.': '.$uid->get_error_message();
        update_user_meta($uid,'rf_sample',1);
        $U[$key]=$uid;
        $creds[]=[$role,$login,$pass,$name];
    }
    $org=rf_create_org('Marigold Lane Salon & Spa',$U['owner'],'6-15');
    rf_set($org,'sample',1);
    foreach($U as $key=>$uid){update_user_meta($uid,'rf_org',$org);update_user_meta($uid,'rf_role',RF_SAMPLE_PEOPLE[$key][2]);}
    rf_set($org,'plan','scale');rf_set($org,'cycle','year');rf_set($org,'status','active');
    rf_set($org,'period_end',rf_now()->modify('+9 months')->format('Y-m-d'));
    rf_set($org,'invoices',[
        ['date'=>rf_now()->modify('-3 months')->format('Y-m-d'),'plan'=>'scale','cycle'=>'year','amount'=>rf_charge('scale','year'),'number'=>'RF-'.$org.'-2','status'=>'Paid (test mode)'],
        ['date'=>rf_now()->modify('-4 months')->format('Y-m-d'),'plan'=>'growth','cycle'=>'month','amount'=>rf_charge('growth','month'),'number'=>'RF-'.$org.'-1','status'=>'Paid (test mode)'],
    ]);
    rf_set($org,'inboxes',[
        'Bookings'=>['color'=>'fern','about'=>'New appointments, changes and cancellations.','auto'=>1,'keywords'=>'book, booking, appointment, reschedule, cancel, slot, availability, saturday, sunday'],
        'Products & orders'=>['color'=>'amber','about'=>'Retail products, gift cards and click-and-collect.','auto'=>0,'keywords'=>'order, buy, stock, shampoo, mask, gift card, delivery, collect'],
        'Questions'=>['color'=>'violet','about'=>'Prices, parking, aftercare and everything else.','auto'=>0,'keywords'=>''],
    ]);
    rf_set($org,'numbers',['n1'=>['label'=>'Front desk','phone'=>'+15125550142','inbox'=>'Questions','status'=>'test','added'=>$at(60*24*120)]]);
    rf_set($org,'hours',['days'=>[2,3,4,5,6],'open'=>'09:00','close'=>'19:00']);
    rf_set($org,'away_msg','Thanks for messaging Marigold Lane. We\'re closed right now and open Tuesday to Saturday, 9 am to 7 pm. We\'ll reply first thing. To book online any time: marigold-lane.invalid/book');
    rf_set($org,'sla',15);
    $R=[
        ['/hi','Greeting','Hi {name}, thanks for messaging Marigold Lane. This is {agent}. How can I help?'],
        ['/hours','Opening hours','We\'re open Tuesday to Saturday, 9 am to 7 pm, and closed Sunday and Monday.'],
        ['/book','Booking link','You can see every open slot and book here: marigold-lane.invalid/book. Or tell me the day and time you\'d like and I\'ll check for you.'],
        ['/prices','Price list','Cuts start at $55, color from $95 and a gloss is $40. The full price list is here: marigold-lane.invalid/prices'],
        ['/aftercare','Color aftercare','For the first 48 hours, skip washing and use lukewarm water after that. A sulfate-free shampoo keeps the color longer. Any questions, message us here.'],
        ['/parking','Parking','There\'s free parking behind the building, entrance on Laurel Street, and two-hour street parking on Marigold Lane.'],
        ['/late','Running late','No problem, thanks for letting us know. If you\'re more than 15 minutes late we may need to shorten the service or move you to the next free slot.'],
        ['/thanks','Closing','Glad we could help, {name}. Message us here any time.'],
    ];
    $replies=[];
    foreach($R as $i=>[$s,$t,$x])$replies['q'.($i+1)]=['short'=>$s,'title'=>$t,'text'=>$x,'by'=>$U['super'],'uses'=>[41,23,57,38,19,12,9,44][$i]];
    rf_set($org,'replies',$replies);
    rf_set($org,'templates',[
        't1'=>['name'=>'appointment_reminder','category'=>'utility','lang'=>'en','body'=>'Hi {{1}}, a reminder of your {{2}} at Marigold Lane on {{3}}. Reply YES to confirm, or message us here to change it.','samples'=>['Mei','cut and gloss','Friday at 2 pm'],'status'=>'approved','at'=>$at(60*24*90),'by'=>$U['super'],'note'=>''],
        't2'=>['name'=>'follow_up','category'=>'utility','lang'=>'en','body'=>'Hi {{1}}, it\'s {{2}} from Marigold Lane following up on your message. Reply here and we\'ll pick it up.','samples'=>['Daniel','Sam'],'status'=>'approved','at'=>$at(60*24*90),'by'=>$U['super'],'note'=>''],
        't3'=>['name'=>'booking_confirmed','category'=>'utility','lang'=>'en','body'=>'You\'re booked, {{1}}: {{2}} on {{3}} with {{4}}. See you then.','samples'=>['Emily','balayage','Saturday at 10 am','Mia'],'status'=>'approved','at'=>$at(60*24*80),'by'=>$U['owner'],'note'=>''],
        't4'=>['name'=>'spring_color_offer','category'=>'marketing','lang'=>'en','body'=>'Hi {{1}}, spring color week is here: 15% off any color service booked by Sunday. Reply BOOK and we\'ll find you a slot. Reply STOP to opt out.','samples'=>['Kevin'],'status'=>'approved','at'=>$at(60*24*30),'by'=>$U['owner'],'note'=>''],
        't5'=>['name'=>'gift_card_launch','category'=>'marketing','lang'=>'en','body'=>'Hi {{1}}, Marigold Lane gift cards are here, from $25, sent by WhatsApp in a minute. Reply GIFT to get one. Reply STOP to opt out.','samples'=>['Rosa'],'status'=>'pending','at'=>$at(60*5),'by'=>$U['super'],'note'=>'test'],
        't6'=>['name'=>'leave_a_review','category'=>'utility','lang'=>'en','body'=>'Thanks for visiting, {{1}}! Leave us a review and get 10% off your next visit.','samples'=>['Grace'],'status'=>'rejected','at'=>$at(60*24*12),'by'=>$U['super'],'note'=>'Offers belong in a marketing template, not a utility one.'],
    ]);
    rf_set($org,'seq',20);

    /* Conversations: [name, phone, inbox, assignee key, status, priority, tags, messages, extras]
     * A message is [minutes ago, dir, text, author key, extra]. Dirs: in, out, note, sys, auto. */
    $C=[
        ['Ana Ruiz','+15125550101','Bookings','', 'open','normal','new client',[
            [3,'in','Hi! Do you have anything Saturday morning for a cut and gloss?'],
        ],['route'=>'saturday']],
        ['Marcus Bell','+15125550102','Questions','', 'open','normal','',[
            [38,'in','Hello, is there parking near you? I\'m driving in from the airport for my 2 pm.'],
        ]],
        ['Jade Thompson','+15125550103','Bookings','leah','open','normal','reschedule',[
            [60*22+40,'in','Hi, I need to move my Thursday color to next week. Is Tuesday or Wednesday after 4 possible?'],
            [60*22+31,'out','Hi Jade, this is Leah. Let me check with Mia, she does your color. I\'ll come back to you today.','leah'],
            [60*20,'note','@Leah Mia can do Wednesday at 4:30. Don\'t forget to tell Jade before the window closes.','super'],
        ],['window_alert'=>1]],
        ['Daniel Okoro','+15125550104','Products & orders','sam','open','normal','order, stock',[
            [60*24*3+90,'in','Do you have the Kerasilk repair mask in the big size? I can pick it up this week.'],
            [60*24*3+82,'out','Hi Daniel, we\'re out of the large size, more arrives Thursday. I\'ll message you when it\'s in.','sam'],
            [60*24*3+80,'in','Great, thank you!'],
            [60*24*3+79,'out','You\'re welcome!','sam'],
            [60*3,'note','Stock arrived this morning. The window has closed, so use the follow_up template.','super'],
        ]],
        ['Emily Chen','+15125550105','Bookings','leah','pending','normal','balayage',[
            [60*5+20,'in','Hiii, how much is a balayage and how long does it take? Thinking of booking for my sister\'s wedding.'],
            [60*5+12,'out','Hi Emily! Balayage starts at $180 and takes about 3 hours. We have Saturday at 10 am or the Friday before at 1 pm. Which suits you?','leah',['qr'=>'q4']],
            [60*5+11,'sys','Leah Park set this to waiting on the customer','leah'],
        ]],
        ['Rosa Martinez','+15125550106','Questions','leah','resolved','normal','aftercare',[
            [60*28,'in','I had my color done yesterday. When can I wash my hair?'],
            [60*27+54,'out','For the first 48 hours, skip washing and use lukewarm water after that. A sulfate-free shampoo keeps the color longer. Any questions, message us here.','leah',['qr'=>'q5']],
            [60*27+50,'in','Perfect, thank you so much'],
            [60*27+49,'sys','Leah Park resolved this','leah'],
            [60*27+49,'out','How did we do? Reply with a number from 1 (poor) to 5 (great).','',['kind'=>'csat']],
            [60*27+40,'in','5'],
            [60*27+40,'sys','Rated 5 out of 5'],
        ],['csat'=>5]],
        ['Tom Hughes','+15125550107','Questions','sam','resolved','normal','prices',[
            [60*30,'in','How much for a men\'s cut and beard trim?'],
            [60*29+50,'out','Hi Tom, a cut is $45 and a beard trim $20, or $60 together. Want me to book you in?','sam'],
            [60*29+30,'in','Not yet, will let you know'],
            [60*29+29,'sys','Sam Ortiz resolved this','sam'],
            [60*29+29,'out','How did we do? Reply with a number from 1 (poor) to 5 (great).','',['kind'=>'csat']],
            [60*29+20,'in','4'],
            [60*29+20,'sys','Rated 4 out of 5'],
        ],['csat'=>4]],
        ['Grace Lee','+15125550108','Questions','super','resolved','high','complaint, color',[
            [60*50,'in','My toner has gone brassy after 4 days. Not happy honestly.'],
            [60*49+5,'out','I\'m sorry Grace, that shouldn\'t happen. Can you send a photo in daylight? We\'ll fix it free of charge.','super'],
            [60*49,'in','[Photo]'],
            [60*48,'out','Thank you. Mia can redo the toner Thursday at 11 am, free. Does that work?','super'],
            [60*47,'in','Ok fine'],
            [60*46,'sys','Omar Haddad resolved this','super'],
            [60*46,'out','How did we do? Reply with a number from 1 (poor) to 5 (great).','',['kind'=>'csat']],
            [60*45,'in','2'],
            [60*45,'sys','Rated 2 out of 5'],
        ],['csat'=>2]],
        ['Kevin Price','+15125550109','Questions','owner','resolved','normal','',[
            [60*24*6,'out','Hi Kevin, spring color week is here: 15% off any color service booked by Sunday. Reply BOOK and we\'ll find you a slot. Reply STOP to opt out.','owner',['tpl'=>'spring_color_offer']],
            [60*24*6-30,'in','STOP'],
            [60*24*6-30,'sys','The customer opted out of marketing messages. Marketing templates are blocked for this contact'],
            [60*24*6-40,'sys','Nadia Brooks resolved this','owner'],
        ],['opted_out'=>1,'no_wait'=>1]],
        ['+1 512 555 0177','+15125550177','Questions','','spam','normal','',[
            [60*9,'in','Earn $500 a day from home!!! Click the link to start now'],
            [60*8,'sys','Omar Haddad marked this as spam','super'],
        ],['no_wait'=>1]],
        ['Olivia Brown','+15125550111','Bookings','super','open','high','bridal, refund',[
            [60*2+15,'in','Hi, we had to cancel the bridal trial on Friday because of a family emergency. Can we get the deposit back?'],
            [60*2+6,'out','Hi Olivia, I\'m sorry to hear that. I\'ll check with Nadia about the deposit and get back to you today.','super'],
            [60*2,'note','@Nadia can we refund the $50 deposit? Cancelled 3 days ahead, family emergency.','super'],
            [7,'in','Thanks Omar. Also could we move it rather than refund, if that\'s easier?'],
        ]],
        ['Hannah Wright','+15125550112','Questions','leah','open','normal','gift card',[
            [60*13,'in','Hey, do you sell gift cards? It\'s my mum\'s birthday on Saturday'],
            [60*13,'auto','Thanks for messaging Marigold Lane. We\'re closed right now and open Tuesday to Saturday, 9 am to 7 pm. We\'ll reply first thing. To book online any time: marigold-lane.invalid/book'],
            [60*2+40,'out','Morning Hannah, yes! Gift cards come in any amount from $25. I can send one by WhatsApp or you can collect it at the desk. Which would you like?','leah'],
            [60*2+10,'in','By WhatsApp please, $75'],
            [60*1+55,'out','Lovely. I\'ve sent the payment link by email. The card arrives here as soon as it\'s paid.','leah'],
        ]],
        ['Lucas Silva','+15125550113','Bookings','sam','open','normal','',[
            [26,'in','Can I book a fade for tomorrow?'],
            [26,'sys','Assigned to Sam Ortiz automatically'],
            [24,'out','Hi Lucas, this is Sam. Tomorrow we have 11:30 am or 3 pm. Which one?','sam'],
            [10,'in','3 pm please. Is it with you?'],
        ],['route'=>'book']],
        ['Mei Tanaka','+15125550114','Bookings','leah','resolved','normal','',[
            [60*24*4,'out','Hi Mei, a reminder of your cut and gloss at Marigold Lane on Friday at 2 pm. Reply YES to confirm, or message us here to change it.','leah',['tpl'=>'appointment_reminder']],
            [60*24*4-50,'in','YES'],
            [60*24*4-45,'out','Thank you Mei, see you Friday!','leah'],
            [60*24*4-44,'sys','Leah Park resolved this','leah'],
            [60*24*4-44,'out','How did we do? Reply with a number from 1 (poor) to 5 (great).','',['kind'=>'csat']],
            [60*24*4-30,'in','5'],
            [60*24*4-30,'sys','Rated 5 out of 5'],
        ],['csat'=>5]],
    ];
    // Earlier conversations from the past two weeks, so the reports have something to show.
    mt_srand(20261);
    $first=['Ava','Noah','Isla','Ethan','Zoe','Liam','Nora','Owen','Ruby','Leo','Maya','Finn','Elena','Jack','Chloe','Ben'];
    $last=['Adams','Baker','Cruz','Diaz','Evans','Foster','Gray','Hall','Ingram','James','Khan','Lopez','Moore','Novak','Patel','Reyes'];
    $asks=[['Bookings','Can I get a trim on Friday afternoon?','Friday we have 3:30 pm or 5 pm. Shall I book one?','3:30 please'],['Questions','What time do you open on Saturday?','We open at 9 am on Saturday and close at 7 pm.','Thanks'],['Products & orders','Is the curl cream back in stock?','Yes, it arrived yesterday. Want me to keep one at the desk?','Yes please'],['Bookings','I need to cancel tomorrow, sorry','No problem, I\'ve cancelled it. Want to pick another day?','I\'ll book online, thanks'],['Questions','Do you do eyebrow tinting?','We do, $25 and about 20 minutes.','Great']];
    $agents=['leah','sam','super','leah','sam'];
    for($i=0;$i<16;$i++){
        $a=$asks[$i%5];$ag=$agents[mt_rand(0,4)];
        $start=60*24*mt_rand(1,13)+mt_rand(60,600);
        $resp=[2,3,4,6,8,11,14,19,27,45][mt_rand(0,9)];
        $C[]=[$first[$i].' '.$last[$i],'+151255502'.str_pad((string)$i,2,'0',STR_PAD_LEFT),$a[0],$ag,'resolved','normal','',[
            [$start,'in',$a[1]],
            [$start-$resp,'out',$a[2],$ag],
            [$start-$resp-6,'in',$a[3]],
            [$start-$resp-8,'sys',RF_SAMPLE_PEOPLE[$ag][1].' resolved this',$ag],
            [$start-$resp-8,'out','How did we do? Reply with a number from 1 (poor) to 5 (great).','',['kind'=>'csat']],
            [$start-$resp-20,'in',(string)[5,5,4,5,3,4,5][mt_rand(0,6)]],
        ],['csat_auto'=>1,'history'=>1]];
    }

    foreach($C as $row){
        [$name,$phone,$inbox,$who,$status,$prio,$tags,$msgs]=$row;
        $x=$row[8]??[];
        $cid=rf_insert('contact',$org,$name,['phone'=>$phone,'created'=>$at($msgs[0][0]+5),'source'=>'WhatsApp','tags'=>empty($x['history'])?$tags:'']);
        if(!empty($x['opted_out']))rf_set($cid,'opted_out',$at($msgs[1][0]));
        if($name==='Grace Lee')rf_set($cid,'notes','Regular since 2023. Prefers Mia for color.');
        $list=[];$id=0;$last_in='';$last_at='';$wait='';$resp=[];$res=[];$csat=0;
        foreach($msgs as $m){
            [$min,$dir,$text]=$m;
            $by=isset($m[3]) && $m[3]!==''?$U[$m[3]]:0;
            $t=$at($min);
            if(!empty($x['csat_auto']) && $dir==='in' && preg_match('/^[1-5]$/',$text)){$csat=(int)$text;}
            if(!empty($x['csat_auto']) && $dir==='in' && $csat)$list[]=['id'=>++$id,'t'=>$t,'dir'=>'in','text'=>$text,'by'=>0];
            $entry=['id'=>++$id,'t'=>$t,'dir'=>$dir,'text'=>$text,'by'=>$by]+($m[4]??[]);
            if(!empty($x['csat_auto']) && $dir==='in' && $csat){$list[]=['id'=>++$id,'t'=>$t,'dir'=>'sys','text'=>'Rated '.$csat.' out of 5','by'=>0];continue;}
            if(in_array($dir,['out','auto'],true))$entry['status']=$min>30?'read':($min>3?'delivered':'test');
            $list[]=$entry;
            if($dir==='in'){$last_in=$t;if(!$wait)$wait=$t;}
            if(in_array($dir,['in','out','auto'],true))$last_at=$t;
            if($dir==='out' && $by){
                if($wait)$resp[]=['t'=>$t,'s'=>max(30,rf_ts($t)-rf_ts($wait)),'by'=>$by];
                $wait='';
            }
            if($dir==='sys' && str_contains($text,'resolved this'))$res[]=['t'=>$t,'by'=>$by];
        }
        $conv=rf_insert('conv',$org,$name,['contact'=>$cid,'number'=>'n1','inbox'=>$inbox,'assignee'=>$who?$U[$who]:0,'status'=>$status,'priority'=>$prio,'tags'=>empty($x['history'])?$tags:'',
            'msgs'=>$list,'last_in'=>$last_in,'last_at'=>$last_at,'opened_at'=>$list[0]['t'],'resp'=>$resp,'res_log'=>$res],['post_content'=>wp_slash(mb_substr($msgs[count($msgs)-1][2],0,300))]);
        if($status==='open' && $wait && empty($x['no_wait']))rf_set($conv,'wait_since',$wait);
        if($status==='pending')rf_set($conv,'pending_since',$list[count($list)-1]['t']);
        if(!empty($x['csat']))$csat=$x['csat'];
        if($csat){rf_set($conv,'csat',$csat);rf_set($conv,'csat_at',$list[count($list)-1]['t']);}
        if($who && $status!=='open')rf_mark_seen($conv,$U[$who]);
        if($who && $status==='open' && end($list)['dir']!=='in')rf_mark_seen($conv,$U[$who]);
        if($last_in && rf_window_left($conv)>0 && rf_window_left($conv)<RF_WINDOW_WARN*HOUR_IN_SECONDS && !empty($x['window_alert'])){
            rf_set($conv,'window_alerted',$last_in);
            rf_alert($org,'window','The reply window with '.$name.' closes in '.rf_duration(rf_window_left($conv)).'. After that you can only send an approved template.',(string)$U[$who],['conv'=>$conv]);
        }
        if($name==='Marcus Bell'){
            rf_set($conv,'sla_alerted',1);
            rf_alert($org,'sla','Marcus Bell has waited 23 minutes for a reply, past the 15 minutes target.','supervisors',['conv'=>$conv]);
        }
        if($name==='Ana Ruiz')rf_alert($org,'new','Ana Ruiz messaged Bookings: "Hi! Do you have anything Saturday morning for a cut and gloss?"','agents',['conv'=>$conv]);
        if($name==='Olivia Brown'){
            rf_alert($org,'mention','Omar Haddad mentioned you on Olivia Brown: "@Nadia can we refund the $50 deposit? Cancelled 3 days ahead, family emergency."',(string)$U['owner'],['conv'=>$conv]);
            rf_alert($org,'customer','Olivia Brown replied: "Thanks Omar. Also could we move it rather than refund, if that\'s easier?"',(string)$U['super'],['conv'=>$conv]);
        }
        if($name==='Lucas Silva')rf_alert($org,'customer','Lucas Silva replied: "3 pm please. Is it with you?"',(string)$U['sam'],['conv'=>$conv]);
        if($name==='Jade Thompson')rf_alert($org,'mention','Omar Haddad mentioned you on Jade Thompson: "@Leah Mia can do Wednesday at 4:30."',(string)$U['leah'],['conv'=>$conv]);
        if($name==='Grace Lee')rf_alert($org,'csat','Grace Lee rated your help 2 out of 5.',(string)$U['super'],['conv'=>$conv]);
        // Backdate the posts so lists sort as they would have.
        global $wpdb;
        $wpdb->update($wpdb->posts,['post_date'=>$list[0]['t'],'post_date_gmt'=>get_gmt_from_date($list[0]['t']),'post_modified'=>$last_at,'post_modified_gmt'=>get_gmt_from_date($last_at)],['ID'=>$conv]);
        clean_post_cache($conv);
    }
    // Two contacts who haven't written yet.
    rf_insert('contact',$org,'Isabel Moreno',['phone'=>'+15125550131','email'=>'isabel@example.invalid','created'=>$at(60*24*2),'source'=>'Added by Nadia Brooks','tags'=>'bridal party','notes'=>'Bridal party of 5, wedding on the 14th. Wants a trial in two weeks.']);
    rf_insert('contact',$org,'Chris Walker',['phone'=>'+15125550132','created'=>$at(60*24*9),'source'=>'Added by Omar Haddad','tags'=>'']);
    rf_alert($org,'template','The template leave_a_review was rejected: Offers belong in a marketing template, not a utility one.',(string)$U['super']);
    rf_alert($org,'team','Priya Shah joined the workspace as Viewer.','admins');
    update_user_meta($U['viewer'],'rf_seen_alert',0);
    $GLOBALS['rf_sample_creds']="Sample workspace logins (Marigold Lane Salon & Spa)\n".implode("\n",array_map(fn($c)=>str_pad(RF_ROLES[$c[0]][0],12).$c[1].'  '.$c[2].'  ('.$c[3].')',$creds))."\n";
    return $creds;
}
function rf_sample_install(){
    $r=rf_sample_load();
    if(is_string($r))throw new RuntimeException($r);
    return $r;
}
