<?php
defined('ABSPATH') || exit;
/* Sample data: Larkspur & Lane Coffee, a fictional business with three cafés in Portland, Oregon.
 * About 120 days of feedback tell one story: a mobile ordering app update 7 weeks ago broke checkout,
 * complaints about the app and wait times spiked, NPS fell, the team fixed it and is winning customers back.
 * Every person, business and comment here is made up. Dates are relative to the day the data is loaded. */

const CW_SAMPLE_PEOPLE=[
    ['demo_owner','Maya Chen','owner'],
    ['demo_admin','Theo Brooks','admin'],
    ['demo_analyst','Priya Raman','analyst'],
    ['demo_agent','Jordan Ellis','agent'],
    ['demo_viewer','Sam Ortiz','viewer'],
];
const CW_SAMPLE_LOCATIONS=['Alder Street','Division','Mississippi Ave'];
const CW_SAMPLE_FIRST=['Ava','Ben','Carmen','Dev','Elena','Felix','Grace','Hiro','Isla','Jamal','Kira','Liam','Mei','Noah','Olivia','Pablo','Quinn','Rosa','Sanjay','Tess','Uma','Victor','Wren','Xavier','Yara','Zoe','Amir','Bea','Cole','Dana','Eli','Fatima','Gus','Hana','Ian','June','Kai','Lena','Marco','Nadia'];
const CW_SAMPLE_LAST=['Alvarez','Bennett','Choi','Dawson','Esposito','Fischer','Gupta','Hale','Ibarra','Jensen','Kowalski','Lopez','Moreau','Nguyen','Okafor','Patel','Quintero','Reyes','Sato','Thompson','Usman','Vega','Walsh','Xu','Young','Zhang'];
const CW_SAMPLE_COMMENTS=[
    'promoter'=>[
        'Best oat latte in the neighborhood. The barista remembered my order!',
        'Friendly staff every single morning, and the cold brew is perfect.',
        'Love the cozy seating by the window. Great spot to work, the wifi is fast.',
        'The almond croissant is delicious and always fresh.',
        'Quick service even with a line out the door. Impressed.',
        'My favorite coffee in Portland. Consistent espresso and kind people.',
        'Got a free drink with my rewards points, nice touch.',
        'Spotless bathroom and tables, which matters to me with two kids.',
        'The new seasonal matcha is amazing.',
        'Warm, welcoming staff and the music is just right.',
        'Great breakfast sandwich and a fair price for the size.',
        'The barista was so helpful with gluten free options for my son.',
        'Coffee is excellent and the pastries are worth every penny.',
        'Always a pleasant start to my day. Thank you!',
        'Cappuccino was perfect, really good milk texture.',
        'Staff are patient with my endless questions about beans. Love it.',
        'Clean, bright and calm. Exactly what I want before work.',
    ],
    'promoter_app'=>[
        'Mobile order was ready the second I walked in. So easy.',
        'Thanks for fixing the app, ordering ahead works great again.',
        'The app is smooth now and my points showed up. Happy again.',
    ],
    'passive'=>[
        'Coffee is good but a bit pricey for a small latte.',
        'Nice place, though it gets loud and crowded at lunch.',
        'Decent drinks. The line was long but moved okay.',
        'Good espresso, the muffins were a little dry today.',
        'Would love more vegan food options on the menu.',
        'Fine overall. Hard to find a seat with an outlet.',
        'The rewards program is confusing, not sure how the points work.',
        'Latte was fine, the milk was a bit too hot.',
        'Solid spot. Prices went up again though.',
        'Good coffee, but the music is a bit loud in the afternoon.',
        'Tasty drinks, the tables could be cleaner on weekends.',
    ],
    'passive_app'=>[
        'Good coffee, the app is okay but slow to load sometimes.',
        'App works most of the time now. Still a little glitchy at checkout.',
    ],
    'detractor'=>[
        'Waited 15 minutes for a drip coffee. Way too slow.',
        'The cashier was rude when I asked about oat milk.',
        'My cappuccino was lukewarm and watery.',
        'Tables were sticky and the trash was overflowing.',
        'Overpriced for what you get. Seven dollars for a latte is not worth it.',
        'Bathroom was dirty and out of soap.',
        'Got the wrong drink twice this week.',
        'Sold out of croissants by 9am again. Disappointing.',
        'Music way too loud, I couldn\'t hear my friend.',
        'Staff ignored me at the counter for several minutes.',
    ],
    'detractor_app'=>[
        'The app crashed at checkout three times. Gave up and ordered at the counter.',
        'Mobile order said ready but it wasn\'t made for 20 minutes.',
        'The new app update logged me out and my rewards points are gone.',
        'Charged twice through the app for one order. I need a refund.',
        'Ordered ahead and still waited in line forever. What\'s the point of the app?',
        'App keeps showing an error on payment. So frustrating.',
        'Mobile orders pile up on the counter and nobody calls names. Slow and confusing.',
        'Since the update the app is useless. Please fix it.',
        'My mobile order was cold by the time anyone made it.',
        'Can\'t log in to the app after the update, lost all my stamps.',
    ],
];
const CW_SAMPLE_REPLIES=[
    'app'=>"Hi {name}, I'm sorry. Our ordering app update broke checkout and we've been fixing it all week. I've added a free drink to your account so your next one is on us. If anything still looks wrong, reply here and I'll sort it out myself.",
    'wait'=>"Hi {name}, thank you for telling us. Fifteen minutes is far too long and it shouldn't happen. We've added a second person on the bar from 7 to 9 at {loc}. I hope you'll give us another try.",
    'service'=>"Hi {name}, I'm sorry about how you were treated at {loc}. That isn't how we want anyone to feel. I've talked with the team, and I'd love to buy your next drink.",
    'clean'=>"Hi {name}, you're right and I'm sorry. We've added a cleaning check every hour at {loc}, with a sign-off sheet by the bar.",
    'price'=>"Hi {name}, thanks for being honest. Our prices went up with milk and bean costs this year. Our rewards program gives every 8th drink free, and I've added two stamps to get you started.",
    'default'=>"Hi {name}, thank you for taking the time to tell us. I'm sorry we let you down. I've shared this with the {loc} team, and we'd love the chance to make it right.",
];

function cw_sample_pick($arr){ return $arr[mt_rand(0,count($arr)-1)]; }

function cw_sample_install(){
    global $wpdb;
    mt_srand(20261219);
    $now=cw_now();
    $start=$now->setTime(0,0)->modify('-119 days');
    $creds="Sample workspace: Larkspur & Lane Coffee (fictional)\nLog in at ".cw_url('login')."\n\n";
    $uids=[];
    foreach(CW_SAMPLE_PEOPLE as [$login,$name,$role]){
        $pass=wp_generate_password(14,false);
        $email=strtolower(strtok($name,' ')).'@larkspur-lane.invalid';
        $u=get_user_by('login',$login);
        if($u){wp_set_password($pass,$u->ID);$uid=$u->ID;}
        else $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'cw_member']);
        if(is_wp_error($uid))continue;
        $uids[$role]=(int)$uid;
        $creds.=str_pad(CW_ROLES[$role][0],9).' '.$login.' / '.$pass."\n";
    }
    update_option('cw_sample_users',array_values($uids),false);
    $org=cw_create_org('Larkspur & Lane Coffee',$uids['owner'],'hospitality',['locations'=>CW_SAMPLE_LOCATIONS,'reply_sign'=>'Maya Chen, owner, Larkspur & Lane Coffee']);
    wp_update_post(['ID'=>$org,'post_date'=>$start->modify('-6 days')->format('Y-m-d 09:00:00')]);
    update_option('cw_sample_org',$org,false);
    foreach($uids as $role=>$uid){
        update_user_meta($uid,'cw_org',$org);
        update_user_meta($uid,'cw_role',$role);
    }
    // Topics: the hospitality presets, with the app topic renamed for this business.
    $topics=cw_topics($org);
    foreach($topics as $k=>$t)if($t['name']==='App & website')$topics[$k]=['name'=>'Mobile ordering app','color'=>'#5B5BD6','words'=>['app','mobile order*','ordered ahead','order ahead','checkout','login','log in','crash*','glitch*','update','stamps']];
    cw_set($org,'topics',$topics);
    $app=array_search('Mobile ordering app',array_column($topics,'name'),true);
    $appkey=array_keys($topics)[$app];
    $rules=[
        ['id'=>'r1','type'=>'detractor','value'=>6,'words'=>'','topic'=>'','window'=>7,'email'=>1,'on'=>1,'last'=>''],
        ['id'=>'r2','type'=>'keyword','value'=>0,'words'=>'refund, allergic, sick, lawyer, unsafe, charged twice','topic'=>'','window'=>7,'email'=>1,'on'=>1,'last'=>''],
        ['id'=>'r3','type'=>'topic_spike','value'=>8,'words'=>'','topic'=>$appkey,'window'=>7,'email'=>1,'on'=>1,'last'=>$now->modify('-20 hours')->format('Y-m-d H:i:s')],
        ['id'=>'r4','type'=>'nps_below','value'=>25,'words'=>'','topic'=>'','window'=>14,'email'=>0,'on'=>1,'last'=>$now->modify('-21 hours')->format('Y-m-d H:i:s')],
    ];
    cw_set($org,'rules',$rules);
    // Billing: the trial ended, they've paid for Growth monthly for three months.
    cw_set($org,'plan','growth');cw_set($org,'cycle','month');cw_set($org,'status','active');
    cw_set($org,'period_end',$now->modify('+12 days')->format('Y-m-d'));
    $inv=[];
    for($i=0;$i<3;$i++)$inv[]=['date'=>$now->modify('-'.(18+30*$i).' days')->format('Y-m-d'),'plan'=>'growth','cycle'=>'month','amount'=>39,'number'=>'CW-'.$org.'-'.(3-$i),'status'=>'Paid (test mode)'];
    cw_set($org,'invoices',$inv);
    cw_set($org,'trial_ends',$start->modify('+8 days')->format('Y-m-d'));
    // Surveys.
    $surveys=[];
    foreach(CW_SAMPLE_LOCATIONS as $loc){
        $surveys[$loc]=cw_insert('survey',$org,'Receipt QR – '.$loc,['kind'=>'nps','question'=>'How likely are you to recommend Larkspur & Lane to a friend?','followup'=>'What\'s the main reason for your score?',
            'thanks'=>'Thank you! Maya and the team read every comment.','location'=>$loc,'channel'=>'survey','ask_email'=>1,'active'=>1,'token'=>cw_token(20)],['post_author'=>$uids['analyst'],'post_date'=>$start->format('Y-m-d 08:00:00')]);
    }
    $mobile=cw_insert('survey',$org,'Mobile order follow-up',['kind'=>'csat','question'=>'How satisfied were you with your mobile order today?','followup'=>'Anything we could do better?',
        'thanks'=>'Thanks for ordering ahead with us.','location'=>'','channel'=>'survey','ask_email'=>1,'active'=>1,'token'=>cw_token(20)],['post_author'=>$uids['analyst'],'post_date'=>$start->format('Y-m-d 08:10:00')]);
    // Feedback, day by day.
    $team=[$uids['agent'],$uids['agent'],$uids['admin'],$uids['analyst']];
    $names=[$uids['owner']=>'Maya Chen',$uids['admin']=>'Theo Brooks',$uids['analyst']=>'Priya Raman',$uids['agent']=>'Jordan Ellis'];
    $counts=[];$alerts=[];
    $incident=[69,92];
    for($d=0;$d<120;$d++){
        $day=$start->modify('+'.$d.' days');
        $dow=(int)$day->format('N');
        $n=mt_rand(3,6)+($dow>=6?2:0)+($d>=$incident[0] && $d<=$incident[1]?1:0);
        if($d===119)$n=min($n,(int)floor((int)$now->format('G')/2)+2);
        for($k=0;$k<$n;$k++){
            $in=$d>=$incident[0] && $d<=$incident[1];
            $after=$d>$incident[1];
            $loc=cw_sample_pick(CW_SAMPLE_LOCATIONS);
            $ch=mt_rand(1,100);
            if($ch<=58){$kind='nps';$channel='survey';$survey=$surveys[$loc];}
            elseif($ch<=80){$kind='csat';$channel='survey';$survey=$mobile;}
            elseif($ch<=92){$kind='csat';$channel='review';$survey=0;}
            else{$kind='text';$channel=mt_rand(0,1)?'card':'inperson';$survey=0;}
            // Odds of each segment shift with the story; Mississippi Ave runs a little warmer, Division a little cooler.
            $p=[58,27];
            if($in)$p=[36,26];
            if($after)$p=[46+min(10,(int)(($d-$incident[1])/3)),28];
            if($loc==='Mississippi Ave')$p[0]+=5;
            if($loc==='Division')$p[0]-=4;
            $r=mt_rand(1,100);
            $seg=$r<=$p[0]?'promoter':($r<=$p[0]+$p[1]?'passive':'detractor');
            $score=null;
            if($kind==='nps')$score=match($seg){'promoter'=>mt_rand(9,10),'passive'=>mt_rand(7,8),default=>mt_rand(0,10)<3?mt_rand(0,3):mt_rand(4,6)};
            if($kind==='csat')$score=match($seg){'promoter'=>5,'passive'=>mt_rand(3,4),default=>mt_rand(1,2)};
            $appish=$in?($seg==='detractor'?75:($seg==='passive'?40:0)):($after?($seg==='promoter'?12:20):($kind==='csat' && $channel==='survey'?10:3));
            if($kind==='csat' && $channel==='survey' && $in)$appish=min(95,$appish+15);
            $pool=$seg.(mt_rand(1,100)<=$appish && isset(CW_SAMPLE_COMMENTS[$seg.'_app'])?'_app':'');
            if($seg==='promoter' && $pool==='promoter_app' && !$after && mt_rand(0,1))$pool='promoter';
            $comment=($kind==='text' || mt_rand(1,100)<=($seg==='detractor'?88:62))?cw_sample_pick(CW_SAMPLE_COMMENTS[$pool]):'';
            if($pool==='promoter_app' && str_contains($comment,'fixing') && !$after)$comment=CW_SAMPLE_COMMENTS['promoter_app'][0];
            if($kind==='text' && $comment==='')$comment=cw_sample_pick(CW_SAMPLE_COMMENTS['passive']);
            $named=$channel==='review' || mt_rand(1,100)<=45;
            $first=cw_sample_pick(CW_SAMPLE_FIRST);$last=cw_sample_pick(CW_SAMPLE_LAST);
            $cname=$named?($channel==='review'?$first.' '.substr($last,0,1).'.':$first.' '.$last):'';
            $cemail=($named && $channel==='survey' && mt_rand(1,100)<=70)?strtolower($first.'.'.$last).'@customer.invalid':'';
            $created=$day->setTime(mt_rand(6,17),mt_rand(0,59),mt_rand(0,59));
            if($created>$now)$created=$now->modify('-'.mt_rand(5,90).' minutes');
            $counts[]=compact('kind','score','comment','channel','loc','survey','cname','cemail','created','seg','d','pool');
        }
    }
    // One urgent comment, handled well, three weeks ago.
    $counts[]=['kind'=>'nps','score'=>0,'comment'=>'My daughter had an allergic reaction. The banana muffin was labeled nut free but the barista said it is baked next to the walnut ones.','channel'=>'survey','loc'=>'Division','survey'=>$surveys['Division'],
        'cname'=>'Renee Watson','cemail'=>'renee.watson@customer.invalid','created'=>$now->modify('-22 days')->setTime(10,14),'seg'=>'detractor','d'=>97,'pool'=>'detractor','urgent'=>1];
    usort($counts,fn($a,$b)=>$a['created']<=>$b['created']);
    $table=cw_table();
    $nowts=$now->getTimestamp();
    foreach($counts as $c){
        $a=cw_analyze($c['comment'],$c['kind'],$c['score'],$topics);
        $ts=$c['created']->getTimestamp();
        $age=($nowts-$ts)/86400;
        $events=[['t'=>$c['created']->format('Y-m-d H:i:s'),'text'=>$c['survey']?'Received from Survey "'.cw_name($c['survey']).'"':($c['channel']==='review'?'Imported from google-reviews-export.csv':'Added by hand'),'uid'=>$c['survey']?0:($c['channel']==='review'?$uids['analyst']:$uids['agent']),'who'=>$c['survey']?'Chimewell':'']];
        $status='new';$assignee=0;$first=null;$closed=null;$reply='';
        $low=$c['seg']==='detractor';
        $hasc=$c['comment']!=='';
        $dt=fn($h)=>wp_date('Y-m-d H:i:s',(int)min($nowts-60,$ts+$h*3600));
        if($age>9 || ($age>2 && mt_rand(1,100)<=55)){
            $status=($low && $age<16 && mt_rand(1,100)<=18)?'progress':'closed';
            if(!$hasc && !$low)$status='closed';
        }elseif($age>0.4){
            $status=cw_sample_pick(['new','triaged','triaged','progress']);
        }
        if($status!=='new'){
            $who=$low?cw_sample_pick($team):($hasc?cw_sample_pick([$uids['agent'],$uids['analyst'],0]):0);
            $fh=$low?mt_rand(1,14)+mt_rand(0,59)/60:mt_rand(3,40);
            $first=$dt($fh);
            if($who){$assignee=$who;$events[]=['t'=>$first,'text'=>'Assigned to '.$names[$who],'uid'=>$uids['admin'],'who'=>''];}
            $events[]=['t'=>$first,'text'=>'Moved from New to '.($status==='closed'?'Triaged':CW_STATUSES[$status]),'uid'=>$who?:$uids['analyst'],'who'=>''];
            if($low && $hasc && in_array($status,['closed','progress'],true) && ($c['cemail'] || $c['cname'])){
                $tk=str_contains($c['pool'],'app')?'app':'default';
                if($tk==='default'){
                    foreach(['wait'=>['wait','slow','line'],'service'=>['rude','ignored','cashier'],'clean'=>['sticky','dirty','bathroom','trash'],'price'=>['overpriced','dollars','pricey']] as $key=>$ws)if(cw_match_words($c['comment'],$ws)){$tk=$key;break;}
                }
                $reply=strtr(CW_SAMPLE_REPLIES[$tk],['{name}'=>strtok($c['cname']?:'there',' '),'{loc}'=>$c['loc']]);
                $rt=$dt($fh+mt_rand(1,10));
                $events[]=['t'=>$rt,'text'=>($c['cemail']?'Replied to the customer by email':'Reply saved (no email on file, so contact the customer another way)').': "'.wp_trim_words($reply,24,'…').'"','uid'=>$who?:$uids['owner'],'who'=>''];
            }
            if($status==='closed'){
                $closed=$dt($fh+mt_rand(2,40));
                $events[]=['t'=>$closed,'text'=>'Moved from '.($reply?'In progress':'Triaged').' to Closed','uid'=>$who?:$uids['analyst'],'who'=>''];
            }
        }
        $priority=($low && $c['score']!==null && $c['score']<=3) || !empty($c['urgent'])?1:0;
        if(!empty($c['urgent'])){
            $assignee=$uids['admin'];$status='closed';$first=$dt(0.4);$closed=$dt(26);
            $reply="Hi Renee, thank you for telling us right away, and I'm so sorry. Is your daughter okay? We've pulled the label and now bake nut-free items on a separate day with separate trays. I'd like to call you; my number is in this email.";
            $events=[$events[0],['t'=>$first,'text'=>'Assigned to Theo Brooks','uid'=>$uids['owner'],'who'=>''],['t'=>$first,'text'=>'Marked urgent','uid'=>$uids['owner'],'who'=>''],
                ['t'=>$dt(1.2),'text'=>'Replied to the customer by email: "'.wp_trim_words($reply,24,'…').'"','uid'=>$uids['admin'],'who'=>''],
                ['t'=>$dt(3),'text'=>'Note: Called Renee. Daughter is fine, mild reaction. Refunded and sent a gift card. Changed the label at all three cafés.','uid'=>$uids['admin'],'who'=>''],
                ['t'=>$closed,'text'=>'Moved from In progress to Closed','uid'=>$uids['admin'],'who'=>'']];
        }
        $wpdb->insert($table,['org'=>$org,'survey'=>(int)$c['survey'],'kind'=>$c['kind'],'score'=>$c['score'],'sentiment'=>$a['sentiment'],'polarity'=>$a['polarity'],
            'topics'=>$a['topics']?','.implode(',',$a['topics']).',':'','channel'=>$c['channel'],'location'=>$c['loc'],'status'=>$status,'priority'=>$priority,'assignee'=>$assignee,
            'cust_name'=>$c['cname'],'cust_email'=>$c['cemail'],'comment'=>$c['comment'],'reply'=>$reply,'created'=>$c['created']->format('Y-m-d H:i:s'),
            'first_touch'=>$first,'closed_at'=>$closed,'author'=>$c['survey']?0:$uids['agent'],'events'=>wp_json_encode($events)]);
        $id=(int)$wpdb->insert_id;
        if($c['survey'])cw_set($c['survey'],'responses',(int)cw_meta($c['survey'],'responses')+1);
        // Alerts for the last three weeks of low scores and urgent words, as the rules would have raised them.
        if($age<=21 && $low && $c['score']!==null){
            $who=$c['cname']?:'A customer';
            $alerts[]=[$c['created']->modify('+1 minute')->format('Y-m-d H:i:s'),'rule',$who.' gave '.$c['score'].($c['kind']==='nps'?'/10':'/5').' at '.$c['loc'].': "'.wp_trim_words($c['comment']?:'No comment',14,'…').'"','triage',$id];
        }
        if($c['comment'] && $age<=40 && ($hit=cw_match_words($c['comment'],array_map('trim',explode(',',$rules[1]['words']))))){
            $alerts[]=[$c['created']->modify('+1 minute')->format('Y-m-d H:i:s'),'rule','Urgent word "'.$hit.'" in feedback from '.($c['cname']?:'a customer').' at '.$c['loc'].': "'.wp_trim_words($c['comment'],14,'…').'"','triage',$id];
        }
        if($assignee===$uids['agent'] && $age<=10)$alerts[]=[$first?:$c['created']->format('Y-m-d H:i:s'),'assigned','Theo Brooks assigned you feedback'.($c['cname']?' from '.$c['cname']:'').': "'.wp_trim_words($c['comment']?:'No comment',12,'…').'"',(string)$uids['agent'],$id];
    }
    $alerts[]=[$start->modify('+'.($incident[0]+3).' days')->format('Y-m-d 15:05:00'),'rule','"Mobile ordering app" came up 11 times in the last 7 days.','triage',0];
    $alerts[]=[$start->modify('+'.($incident[0]+12).' days')->format('Y-m-d 16:05:00'),'rule','NPS is 4 over the last 14 days, below your line of 25 (61 responses).','triage',0];
    $alerts[]=[$start->modify('+2 days')->format('Y-m-d 10:12:00'),'team','Theo Brooks joined the workspace as Admin.','admins',0];
    $alerts[]=[$start->modify('+2 days')->format('Y-m-d 11:40:00'),'team','Priya Raman joined the workspace as Analyst.','admins',0];
    $alerts[]=[$start->modify('+3 days')->format('Y-m-d 09:02:00'),'team','Jordan Ellis joined the workspace as Agent.','admins',0];
    $alerts[]=[$now->modify('-78 days')->format('Y-m-d 09:00:00'),'billing','The workspace moved to Growth (monthly).','billing',0];
    usort($alerts,fn($a,$b)=>strcmp($a[0],$b[0]));
    $ids=[];
    foreach($alerts as [$at,$kind,$text,$aud,$item]){
        $ids[]=cw_insert('alert',$org,$text,['kind'=>$kind,'aud'=>$aud,'item'=>$item],['post_date'=>$at]);
    }
    // Everyone has read all but the last few days.
    $cut=0;
    foreach($alerts as $i=>$al)if($al[0]<$now->modify('-2 days')->format('Y-m-d H:i:s'))$cut=$ids[$i];
    foreach($uids as $uid)update_user_meta($uid,'cw_seen_alert',$cut);
    $pending=cw_pending_invites($org);
    $token=cw_token(24);
    $pending[$token]=['email'=>'lucia@larkspur-lane.invalid','role'=>'agent','by'=>$uids['admin'],'at'=>$now->modify('-1 day')->format('Y-m-d H:i:s')];
    cw_set($org,'invites',$pending);
    update_option('cw_invite_'.$token,$org,false);
    set_transient('cw_swept_'.$org,1,5*MINUTE_IN_SECONDS);
    $creds.="\nSurvey links (open them in a private window to answer as a customer):\n";
    foreach(array_merge(array_values($surveys),[$mobile]) as $s)$creds.=cw_name($s).': '.cw_survey_url($s)."\n";
    $GLOBALS['cw_sample_creds']=$creds;
    return $org;
}

function cw_sample_remove(){
    require_once ABSPATH.'wp-admin/includes/user.php';
    $org=(int)get_option('cw_sample_org');
    if($org && get_post_type($org)==='cw_org')wp_delete_post($org,true);
    foreach((array)get_option('cw_sample_users',[]) as $uid)if($uid && get_userdata($uid))wp_delete_user((int)$uid);
    delete_option('cw_sample_org');
    delete_option('cw_sample_users');
}
