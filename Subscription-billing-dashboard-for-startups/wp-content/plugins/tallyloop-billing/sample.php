<?php
defined('ABSPATH') || exit;
/* Fictional sample workspace so the dashboard has something to show. Every person and company here is invented,
 * emails end in .invalid so nothing is ever sent, and none of it reaches public pages or structured data. */

function tl_sample_org(){
    $o=get_posts(['post_type'=>'tl_org','post_status'=>'private','numberposts'=>1,'fields'=>'ids','meta_key'=>'_tl_sample','meta_value'=>1]);
    return $o?$o[0]:0;
}

function tl_sample_install(){
    if(tl_sample_org())throw new RuntimeException('sample workspace already exists');
    $people=[
        'owner'=>['demo_owner','Ines Moreau'],
        'admin'=>['demo_admin','Kofi Mensah'],
        'finance'=>['demo_finance','Rachel Kim'],
        'viewer'=>['demo_viewer','Theo Lindqvist'],
    ];
    $ids=[];$creds="Tallyloop sample workspace logins (local only)\nLog in at ".tl_url('login')."\n\n";
    foreach($people as $role=>[$login,$name]){
        $pass=wp_generate_password(16,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$login.'@quillstack.invalid','user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'tl_member']);
        if(is_wp_error($uid))throw new RuntimeException($uid->get_error_message());
        $ids[$role]=$uid;
        $creds.=str_pad(TL_ROLES[$role][0],9)."$login  /  $pass\n";
    }
    $GLOBALS['tl_sample_creds']=$creds;
    $org=tl_create_org('Quillstack Labs',$ids['owner'],'saas',['stage'=>'growing','website'=>'https://quillstack.invalid','address'=>"1550 Wynkoop St, Suite 400\nDenver, CO 80202",'tax'=>0]);
    tl_set($org,'sample',1);
    foreach(['admin','finance','viewer'] as $r){update_user_meta($ids[$r],'tl_org',$org);update_user_meta($ids[$r],'tl_role',$r);}
    $now=tl_now();$today=tl_today();
    tl_set($org,'plan','growth');tl_set($org,'cycle','year');tl_set($org,'status','active');
    tl_set($org,'period_end',$now->modify('+5 months')->format('Y-m-d'));
    tl_set($org,'invoices',[['date'=>$now->modify('-7 months')->format('Y-m-d'),'plan'=>'growth','cycle'=>'year','amount'=>564,'number'=>'TL-'.$org.'-1','status'=>'Paid (test mode)']]);
    // Replace the starter plans with Quillstack's own catalog.
    foreach(tl_posts('plan',$org,['fields'=>'ids']) as $pid)wp_delete_post($pid,true);
    $plans=[];
    foreach(['starter'=>['Starter',29,'month',14,'One workspace, up to 3 editors.'],'team'=>['Team',12,'month',14,'Priced per seat.'],
        'teamy'=>['Team yearly',120,'year',14,'Priced per seat, two months free.'],'biz'=>['Business',399,'month',0,'SSO, audit log and a named contact.']] as $k=>[$label,$price,$interval,$trial,$desc]){
        $plans[$k]=get_post(tl_insert('plan',$org,$label,['price'=>$price,'interval'=>$interval,'trial_days'=>$trial,'desc'=>$desc,'active'=>1],['post_author'=>$ids['owner']]));
    }
    // A few movements always land in the current month, whatever day the sample is loaded, so the dashboard's
    // "Why MRR moved" panel shows expansion, contraction and churn as well as new revenue.
    $mrel=fn($days)=>'-'.min($days,max(0,(int)$now->format('j')-1)).' days';
    // [customer, country, plan, seats, started (relative), test card, events [relative date, type, value], special]
    $rows=[
        ['Larkspur Health','United States','biz',1,'-11 months -12 days','ok',[],''],
        ['Fernhill Studio','United Kingdom','team',8,'-11 months -2 days','ok',[['-6 months','qty',12],['-2 months -3 days','qty',15]],''],
        ['Copperline Freight','United States','teamy',25,'-10 months -20 days','ok',[],''],
        ['Nimbus Tutoring','Canada','starter',1,'-10 months -5 days','ok',[['-5 months','cancel','Too expensive']],''],
        ['Orchard & Vale','United States','team',5,'-9 months -4 days','fails',[],'failing'],
        ['Tidewater Legal','United States','biz',1,'-9 months -1 day','ok',[],''],
        ['Pinecrest Realty','United States','team',10,'-8 months -16 days','ok',[['-4 months','qty',6],[$mrel(6),'qty',5]],''],
        ['Bluebird Bakery Co.','United States','starter',1,'-8 months -9 days','ok',[],''],
        ['Harbor Mutual Aid','United States','team',4,'-7 months -2 days','none',[],'link'],
        ['Kestrel Robotics','Germany','teamy',40,'-7 months -11 days','ok',[],''],
        ['Saltmarsh Media','United Kingdom','team',6,'-6 months -18 days','ok',[['-25 days','pause',0]],''],
        ['Juniper Dental Group','United States','biz',1,'-6 months -3 days','ok',[],''],
        ['Atlas Climbing Gym','United States','starter',1,'-5 months -21 days','fails',[['-36 days','fail_churn',0]],''],
        ['Wren & Wool','Australia','team',3,'-5 months -1 day','ok',[['-30 days','qty',7]],''],
        ['Meridian Clinics','United States','biz',1,'-4 months -15 days','ok',[],''],
        ['Foxglove Agency','Netherlands','team',9,'-4 months -2 days','ok',[[$mrel(4),'cancel','Switched to another product']],''],
        ['Cobalt Analytics','United States','teamy',15,'-3 months -19 days','ok',[],''],
        ['Rivergate Schools','United States','team',20,'-3 months -6 days','ok',[[$mrel(9),'qty',26]],''],
        ['Sunday Ceramics','United States','starter',1,'-2 months -10 days','ok',[],'recovered'],
        ['Quarry Lane Coffee','United States','starter',1,'-2 months -17 days','ok',[],'ending'],
        ['Northfield Vet','Canada','team',5,'-2 months -6 days','fails',[],'last_try'],
        ['Elmstead Architects','United Kingdom','team',7,'-1 month -15 days','ok',[],''],
        ['Brightwater Labs','United States','biz',1,'-1 month -1 day','ok',[],''],
        ['Lumen Yoga Collective','United States','starter',1,'-20 days','ok',[],''],
        ['Marlow Logistics','United States','teamy',12,'-12 days','ok',[],''],
        ['Haverly Insurance','United States','biz',1,'-8 days','ok',[],''],
        ['Tandem Bikes','United States','team',4,'-10 days','ok',[],'trial'],
        ['Gilded Fern Florals','United States','team',6,'-5 days','ok',[],'trial'],
        ['Paperkite Press','United Kingdom','starter',1,'-3 days','none',[],'trial'],
    ];
    $who=[$ids['owner'],$ids['admin'],$ids['finance']];
    $alerts=[];
    foreach($rows as $i=>[$name,$country,$pk,$qty,$ago,$card,$events,$special]){
        $plan=$plans[$pk];
        $start=$now->modify($ago)->setTime(9+$i%8,5+$i);
        $slug=sanitize_title($name);
        $cust=tl_insert('customer',$org,$name,['email'=>'billing@'.$slug.'.invalid','company'=>$name,'country'=>$country,'card'=>$card,'sample'=>1],
            ['post_author'=>$who[$i%3],'post_date'=>$start->format('Y-m-d H:i:s')]);
        $sid=tl_insert('sub',$org,$name.', '.tl_name($plan->ID),['customer'=>$cust,'qty'=>$qty,'discount'=>$pk==='biz' && $i%2?10:0,'started'=>$start->format('Y-m-d'),'mrr'=>0,'sample'=>1],
            ['post_author'=>$who[$i%3],'post_date'=>$start->format('Y-m-d H:i:s')]);
        $sub=get_post($sid);
        tl_snapshot_plan($sub,$plan);
        tl_history($sub,'Started by '.get_userdata($who[$i%3])->display_name);
        $interval=tl_meta($plan,'interval');
        if($special==='trial'){
            tl_set($sub,'status','trialing');
            tl_set($sub,'period_start',$start->format('Y-m-d'));
            tl_set($sub,'period_end',$start->modify('+14 days')->format('Y-m-d'));
            $alerts[]=[$start,'new','New subscription: '.$name.', '.tl_name($plan->ID).' (trial)',$sid];
            continue;
        }
        // Walk the subscription's life, recording each MRR movement on the day it happened.
        tl_set($sub,'status','active');
        tl_apply_mrr($sub,$start->format('Y-m-d H:i:s'));
        $end_of_life=null;
        foreach($events as [$rel,$type,$val]){
            $at=$now->modify($rel)->setTime(11,20);
            $stamp=$at->format('Y-m-d H:i:s');
            if($type==='qty'){
                $old=(int)tl_meta($sub,'qty');
                tl_set($sub,'qty',$val);
                tl_apply_mrr($sub,$stamp);
                tl_history($sub,'Changed by '.get_userdata($ids['finance'])->display_name.': '.tl_name($plan->ID).' x'.$old.' to x'.$val);
                $alerts[]=[$at,'new',$name.' '.($val>$old?'added':'removed').' '.abs($val-$old).' seats',$sid];
            }elseif($type==='pause'){
                tl_set($sub,'status','paused');tl_set($sub,'paused_at',$at->format('Y-m-d'));
                tl_apply_mrr($sub,$stamp);
                tl_history($sub,'Paused by '.get_userdata($ids['admin'])->display_name);
                $alerts[]=[$at,'paused',$name.', '.tl_name($plan->ID).' paused',$sid];
                $end_of_life=$at;
            }else{
                tl_set($sub,'status','canceled');tl_set($sub,'canceled_at',$at->format('Y-m-d'));
                tl_set($sub,'cancel_reason',$type==='cancel'?$val:'Payment failed after every retry');
                tl_set($sub,'involuntary',$type==='fail_churn'?1:0);
                tl_apply_mrr($sub,$stamp);
                tl_history($sub,'Canceled: '.($type==='cancel'?$val:'Payment failed after every retry'));
                $alerts[]=[$at,$type==='cancel'?'canceled':'churned',$type==='cancel'?$name.', '.tl_name($plan->ID).' canceled ('.$val.')':$name.' churned after failed payments',$sid];
                $end_of_life=$at;
            }
        }
        // Periods from the start date; invoices for the last 100 days.
        $p=$start->setTime(0,0);
        $last=null;
        while(true){
            $next=$p->modify('+1 '.$interval);
            $stop=$end_of_life?$end_of_life->setTime(0,0):$now;
            if($p>$stop)break;
            if($p>=$now->modify('-100 days')->setTime(0,0) || ($next>$now && !$end_of_life))$last=tl_sample_invoice($sub,$p,$next,$now);
            if($next>$now)break;
            $p=$next;
        }
        tl_set($sub,'period_start',$p->format('Y-m-d'));
        tl_set($sub,'period_end',$p->modify('+1 '.$interval)->format('Y-m-d'));
        if($last && $special==='failing'){
            tl_sample_fail($last,2,$now->modify('+1 day'));
            tl_set($sub,'status','past_due');
            $alerts[]=[$now->modify('-4 days')->setTime(6,2),'failed','Payment failed: '.$name.', '.tl_money(tl_meta($last,'total')).' ('.tl_meta($last,'number').'). Retrying '.tl_date_label($now->modify('-1 day')->format('Y-m-d')),$last->ID];
        }elseif($last && $special==='last_try'){
            tl_sample_fail($last,3,$now->modify('+1 day'));
            tl_set($sub,'status','past_due');
            $alerts[]=[$now->modify('-6 days')->setTime(6,1),'failed','Payment failed: '.$name.', '.tl_money(tl_meta($last,'total')).' ('.tl_meta($last,'number').')',$last->ID];
        }elseif($last && $special==='link'){
            tl_set($last,'status','open');delete_post_meta($last->ID,'_tl_paid_at');
            tl_set($last,'due',tl_date(tl_meta($last,'issued'))->modify('+7 days')->format('Y-m-d'));
            tl_set($last,'attempts',0);
            tl_history($last,'Invoice emailed to billing@'.$slug.'.invalid');
        }elseif($last && $special==='recovered'){
            tl_set($last,'recovered',1);tl_set($last,'paid_by','link');tl_set($last,'attempts',2);
            tl_set($last,'paid_at',$now->modify('-3 days')->setTime(14,12)->format('Y-m-d H:i:s'));
            tl_history($last,'The card was declined. Next try '.tl_date_label(tl_date(tl_meta($last,'issued'))->modify('+3 days')->format('Y-m-d'),'D, M j'));
            tl_history($last,'Paid by the customer through the pay link');
            tl_set($cust,'card','ok');
            $alerts[]=[$now->modify('-10 days')->setTime(6,3),'failed','Payment failed: '.$name.', '.tl_money(tl_meta($last,'total')).' ('.tl_meta($last,'number').')',$last->ID];
            $alerts[]=[$now->modify('-3 days')->setTime(14,12),'recovered','Recovered '.tl_money(tl_meta($last,'total')).' from '.$name.' ('.tl_meta($last,'number').')',$last->ID];
        }elseif($special==='ending'){
            tl_set($sub,'cancel_at_end',1);tl_set($sub,'cancel_reason','Not using it enough');
            tl_history($sub,'Set to cancel on '.tl_date_label(tl_meta($sub,'period_end'),'M j, Y').' by '.get_userdata($ids['admin'])->display_name.' (Not using it enough)');
        }
        if(tl_meta($sub,'status')==='canceled' && tl_meta($sub,'involuntary')){
            $f=tl_posts('invoice',$org,['numberposts'=>1,'meta_query'=>[['key'=>'_tl_sub','value'=>$sid]]]);
            if($f){ tl_sample_fail($f[0],4,null); tl_set($f[0],'status','uncollectible'); tl_history($f[0],'Marked uncollectible after the last retry'); }
        }
        if(!$events && $special==='' && $start>$now->modify('-40 days'))$alerts[]=[$start,'new','New subscription: '.$name.', '.tl_name($plan->ID).' ('.tl_money(tl_sub_amount($sub)).')',$sid];
    }
    $alerts[]=[$now->modify('-9 days')->setTime(10,0),'team','Theo Lindqvist joined the workspace as Viewer',0];
    $alerts[]=[$now->modify('-1 day')->setTime(7,0),'trial','Tandem Bikes, Team trial ends '.tl_date_label($now->modify('+4 days')->format('Y-m-d'),'D, M j').'. Card on file.',0];
    usort($alerts,fn($a,$b)=>$a[0]<=>$b[0]);
    foreach($alerts as [$at,$kind,$text,$ref])tl_insert('alert',$org,$text,['kind'=>$kind,'ref'=>(int)$ref],['post_date'=>$at->format('Y-m-d H:i:s')]);
    // The owner has read everything older than a week.
    $seen=tl_posts('alert',$org,['fields'=>'ids','numberposts'=>1,'date_query'=>[['before'=>$now->modify('-7 days')->format('Y-m-d H:i:s')]]]);
    if($seen)update_user_meta($ids['owner'],'tl_seen_alert',$seen[0]);
    foreach(tl_posts('sub',$org,['meta_query'=>[['key'=>'_tl_status','value'=>'trialing']]]) as $s)if(tl_meta($s,'period_end')<=$now->modify('+3 days')->format('Y-m-d'))tl_set($s,'trial_warned',1);
    if($credfile=getenv('TL_SAMPLE_CREDS'))file_put_contents($credfile,$creds,FILE_APPEND);
    return $org;
}
function tl_sample_invoice($sub,$from,$to,$now){
    $issued=$from->setTime(6,0);
    if($issued>$now)return null;
    $inv=tl_invoice_create($sub,$from->format('Y-m-d'),$to->format('Y-m-d'));
    if(!$inv)return null;
    wp_update_post(['ID'=>$inv->ID,'post_date'=>$issued->format('Y-m-d H:i:s'),'post_date_gmt'=>get_gmt_from_date($issued->format('Y-m-d H:i:s'))]);
    tl_set($inv,'issued',$from->format('Y-m-d'));tl_set($inv,'due',$from->format('Y-m-d'));
    tl_set($inv,'status','paid');tl_set($inv,'paid_by','card');tl_set($inv,'attempts',1);tl_set($inv,'sample',1);
    tl_set($inv,'paid_at',$issued->modify('+2 minutes')->format('Y-m-d H:i:s'));
    tl_history($inv,'Paid automatically by card');
    return get_post($inv->ID);
}
function tl_sample_fail($inv,$attempts,$next){
    tl_set($inv,'status','failed');tl_set($inv,'attempts',$attempts);
    delete_post_meta($inv->ID,'_tl_paid_at');
    tl_set($inv,'fail_reason','The card was declined');
    if($next)tl_set($inv,'next_retry',$next->format('Y-m-d'));
    delete_post_meta($inv->ID,'_tl_event');
    $issued=tl_date(tl_meta($inv,'issued'));
    $days=[0,3,5,7];
    for($i=0;$i<$attempts;$i++)tl_history($inv,'The card was declined'.($i<$attempts-1 || $next?'. Next try '.tl_date_label($issued->modify('+'.$days[min(3,$i+1)].' days')->format('Y-m-d'),'D, M j'):'. No retries left'));
}

function tl_sample_remove(){
    $org=tl_sample_org();
    if(!$org)return;
    require_once ABSPATH.'wp-admin/includes/user.php';
    $users=tl_members($org);
    wp_delete_post($org,true);
    foreach($users as $u)if(str_ends_with($u->user_email,'@quillstack.invalid'))wp_delete_user($u->ID);
}
