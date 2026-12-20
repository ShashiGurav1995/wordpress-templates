<?php
defined('ABSPATH') || exit;
/* Fictional sample workspace so the dashboard has something to show. Every person and company here is invented,
 * emails end in .invalid so nothing is ever sent, and none of it reaches public pages or structured data. */

function bw_demo_install($credfile=''){
    if(get_posts(['post_type'=>'bw_org','post_status'=>'private','meta_key'=>'_bw_sample','meta_value'=>1,'numberposts'=>1]))throw new RuntimeException('sample workspace already exists');
    $people=[
        'owner'=>['demo_owner','Dana Whitfield'],
        'admin'=>['demo_admin','Marcus Bell'],
        'estimator'=>['demo_estimator','Luis Ortega'],
        'viewer'=>['demo_viewer','Priya Raman'],
    ];
    $ids=[];$creds="Bidwren sample workspace logins (local only)\nLog in at ".bw_url('login')."\n\n";
    foreach($people as $role=>[$login,$name]){
        $pass=wp_generate_password(16,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$login.'@harborpine.invalid','user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'bw_member']);
        if(is_wp_error($uid))throw new RuntimeException($uid->get_error_message());
        $ids[$role]=$uid;
        $creds.=str_pad(BW_ROLES[$role][0],10)."$login  /  $pass\n";
    }
    $org=bw_create_org('Harbor & Pine Remodeling',$ids['owner'],'general',['phone'=>'(512) 555-0148','city'=>'Austin, TX','license'=>'TX RRP #NAT-F204518','work_days'=>['Mon','Tue','Wed','Thu','Fri'],'jobs_per_day'=>2,'lead_days'=>4,'team_size'=>'6-15']);
    bw_set($org,'sample',1);
    foreach(['admin','estimator','viewer'] as $r){update_user_meta($ids[$r],'bw_org',$org);update_user_meta($ids[$r],'bw_role',$r);}
    $now=bw_now();
    bw_set($org,'plan','crew');bw_set($org,'cycle','year');bw_set($org,'status','active');
    bw_set($org,'period_end',$now->modify('+7 months')->format('Y-m-d'));
    bw_set($org,'invoices',[['date'=>$now->modify('-5 months')->format('Y-m-d'),'plan'=>'crew','cycle'=>'year','amount'=>468,'number'=>'BW-'.$org.'-1','status'=>'Paid (test mode)']]);
    bw_set($org,'terms',"A 30% deposit confirms your start date. The balance is due when the work is complete. Changes to the scope are quoted separately before work begins.");
    $tpls=[];
    foreach(bw_posts('tpl',$org) as $t)$tpls[bw_meta($t,'key')]=$t;
    // [client, job template, size, state, days ago created, estimator role, discount, extra]
    $rows=[
        ['Hannah Okafor','interior-painting',1450,'accepted',38,'estimator',0,['start'=>-20]],
        ['Ruiz Family','deck-building',320,'accepted',30,'owner',500,['start'=>-6]],
        ['Gerald Pike','drywall-installation',720,'declined',27,'estimator',0,['reason'=>'Went with a crew that could start sooner.']],
        ['Mei-Ling Choi','interior-painting',980,'accepted',22,'estimator',0,['start'=>9]],
        ['Brookside HOA','fence-installation',260,'expired',48,'admin',0,[]],
        ['Tom & Ana Delgado','recessed-lighting',12,'accepted',16,'admin',0,['start'=>13]],
        ['Ashwin Patel','deck-building',280,'changes',12,'owner',0,['note'=>'Could you price pressure-treated boards instead of composite?']],
        ['Corinne Webb','drywall-installation',540,'viewed',9,'estimator',0,['expiring'=>2]],
        ['Lakeview Dental','interior-painting',3200,'viewed',6,'owner',750,[]],
        ['Sam Whitaker','fence-installation',180,'sent',4,'estimator',0,[]],
        ['Olivia Grant','recessed-lighting',6,'sent',2,'admin',0,[]],
        ['Noah Fischer','interior-painting',860,'draft',1,'estimator',0,[]],
        ['Jade Morrison','deck-building',240,'draft',0,'owner',0,[]],
    ];
    $events=[];
    foreach($rows as $i=>[$client,$key,$size,$state,$ago,$who,$discount,$extra]){
        $tpl=$tpls[$key]??null;
        if(!$tpl)continue;
        $created=$now->modify("-$ago days")->setTime(8+$i%7,12+$i*3);
        $num=bw_next_number($org);
        $lines=bw_template_lines($tpl,$size);
        $slug=sanitize_title($client);
        $meta=['number'=>$num,'client'=>$client,'email'=>$slug.'@example.invalid','phone'=>'(512) 555-01'.str_pad((string)(20+$i),2,'0'),
            'address'=>(120+$i*37).' '.['Barton Hills Dr','Elm Creek Ln','W 34th St','Shoal Creek Blvd','Cedar Bend','Riverside Dr'][$i%6].', Austin, TX',
            'job'=>$tpl->post_title,'tpl'=>$tpl->ID,'unit'=>bw_meta($tpl,'unit'),'measure'=>$size,'lines'=>$lines,'discount'=>$discount,'tax'=>8.25,'deposit'=>30,
            'notes'=>'Price includes daily cleanup and a final walkthrough.','state'=>$state,'token'=>wp_generate_password(32,false),
            'valid_until'=>$created->modify('+30 days')->format('Y-m-d'),'sample'=>1];
        if(!empty($extra['expiring']))$meta['valid_until']=$now->modify('+'.$extra['expiring'].' days')->format('Y-m-d');
        if($state==='expired')$meta['valid_until']=$now->modify('-3 days')->format('Y-m-d');
        $id=bw_insert('quote',$org,$num.' '.$client,$meta,['post_author'=>$ids[$who],'post_date'=>$created->format('Y-m-d H:i:s')]);
        $q=get_post($id);
        bw_set($q,'total',bw_quote_totals($q)['total']);
        $name=get_userdata($ids[$who])->display_name;
        $log=[[$created,'Created by '.$name]];
        $total=bw_money(bw_meta($q,'total'));
        if($state!=='draft'){
            $sent=$created->modify('+3 hours');
            bw_set($q,'sent_at',$sent->format('Y-m-d H:i:s'));
            $log[]=[$sent,'Sent to '.$meta['email']];
        }
        if(!in_array($state,['draft','sent'],true)){
            $viewed=$created->modify('+1 day +2 hours');
            bw_set($q,'viewed_at',$viewed->format('Y-m-d H:i:s'));
            $log[]=[$viewed,'Client opened the quote'];
            $events[]=[$viewed,'viewed',"$client opened $num ($total)",$id];
        }
        if($state==='accepted'){
            $acc=$created->modify('+'.(2+$i%3).' days +5 hours');
            $start=$now->modify(($extra['start']>0?'+':'').$extra['start'].' days');
            while(!in_array($start->format('D'),['Mon','Tue','Wed','Thu','Fri'],true))$start=$start->modify('+1 day');
            bw_set($q,'accepted_at',$acc->format('Y-m-d H:i:s'));
            bw_set($q,'signer',$client==='Ruiz Family'?'Elena Ruiz':($client==='Tom & Ana Delgado'?'Ana Delgado':$client));
            bw_set($q,'start',$start->format('Y-m-d'));
            if($start>$now && bw_take_slot($org,$start->format('Y-m-d')))bw_set($q,'start_held',1);
            $log[]=[$acc,'Accepted and signed by '.bw_meta($q,'signer').' with a start date of '.$start->format('D, M j')];
            $events[]=[$acc,'accepted',"$client accepted $num ($total) and picked ".$start->format('D, M j').' to start',$id];
        }
        if($state==='declined'){
            $d=$created->modify('+4 days');
            bw_set($q,'decline_reason',$extra['reason']);
            $log[]=[$d,'Declined by the client: '.$extra['reason']];
            $events[]=[$d,'declined',"$client declined $num",$id];
        }
        if($state==='changes'){
            $d=$created->modify('+2 days +3 hours');
            bw_set($q,'change_note',$extra['note']);
            $log[]=[$d,'Client asked for changes: '.$extra['note']];
            $events[]=[$d,'changes',"$client asked for changes to $num",$id];
        }
        if($state==='expired'){
            $log[]=[$now->modify('-2 days'),'Quote expired'];
            $events[]=[$now->modify('-2 days'),'expired',"$num for $client expired without an answer",$id];
        }
        if(!empty($extra['expiring'])){
            bw_set($q,'warned',1);
            $events[]=[$now->modify('-1 hour'),'expiring',"$num for $client expires ".bw_date_label($meta['valid_until'],'D, M j').'. Time to follow up.',$id];
        }
        foreach($log as [$t,$text])add_post_meta($id,'_bw_event',['t'=>$t->format('Y-m-d H:i:s'),'text'=>$text,'uid'=>0]);
    }
    $events[]=[$now->modify('-34 days'),'team','Priya Raman joined the workspace as Viewer',0];
    usort($events,fn($a,$b)=>$a[0]<=>$b[0]);
    foreach($events as [$t,$kind,$text,$qid]){
        $aid=bw_insert('alert',$org,$text,['kind'=>$kind,'quote'=>$qid]);
        wp_update_post(['ID'=>$aid,'post_date'=>$t->format('Y-m-d H:i:s'),'post_date_gmt'=>get_gmt_from_date($t->format('Y-m-d H:i:s'))]);
    }
    // The owner has seen everything except the last four alerts.
    $alerts=bw_posts('alert',$org,['fields'=>'ids','numberposts'=>5]);
    if(count($alerts)>4)update_user_meta($ids['owner'],'bw_seen_alert',$alerts[4]);
    $GLOBALS['bw_demo_creds']=$creds;
    if($credfile)file_put_contents($credfile,$creds,FILE_APPEND);
    return $org;
}

function bw_demo_org(){
    $o=get_posts(['post_type'=>'bw_org','post_status'=>'private','meta_key'=>'_bw_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
    return $o?(int)$o[0]:0;
}

// Deletes the sample workspace, its quotes, price book, alerts, held start dates and the four sample users.
function bw_demo_remove(){
    global $wpdb;
    $org=bw_demo_org();
    if(!$org)return false;
    require_once ABSPATH.'wp-admin/includes/user.php';
    $users=array_filter(bw_members($org),fn($u)=>str_ends_with($u->user_email,'@harborpine.invalid'));
    wp_delete_post($org,true);
    foreach($users as $u)wp_delete_user($u->ID);
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s",$wpdb->esc_like('bw_slot_'.$org.'_').'%'));
    foreach($wpdb->get_col($wpdb->prepare("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s AND option_value=%s",$wpdb->esc_like('bw_invite_').'%',(string)$org)) as $k)delete_option($k);
    return true;
}
