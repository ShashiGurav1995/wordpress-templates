<?php
defined('ABSPATH') || exit;
/* Fictional sample workspace so the app has something to show. Every person and business here is invented,
 * emails end in .invalid so nothing is ever sent, and none of it reaches public pages or structured data. */

const DS_SAMPLE_DOMAIN='brambleandbean.invalid';

function ds_demo_install($credfile=''){
    if(ds_demo_org())throw new RuntimeException('sample workspace already exists');
    // [login, name, role, team, shown on the credentials sheet]
    $people=[
        'owner'=>['demo_owner','Rosa Delgado','owner','Front of house',true],
        'admin'=>['demo_admin','Kenji Watanabe','admin','Bakery',true],
        'manager'=>['demo_manager','Amara Okafor','manager','Front of house',true],
        'member'=>['demo_member','Theo Lindqvist','member','Front of house',true],
        'marcus'=>['sample_marcus','Marcus Reed','manager','Kitchen',false],
        'priya'=>['sample_priya','Priya Shah','member','Kitchen',false],
        'diego'=>['sample_diego','Diego Alvarez','member','Kitchen',false],
        'lena'=>['sample_lena','Lena Fischer','member','Bakery',false],
        'hana'=>['sample_hana','Hana Kim','member','Front of house',false],
    ];
    $ids=[];$pins=[];
    $creds="Daysprig sample workspace logins (local only)\nLog in at ".ds_url('login')."\n\n";
    foreach($people as $key=>[$login,$name,$role,$team,$shown]){
        $pass=wp_generate_password(16,false);
        $uid=wp_insert_user(['user_login'=>$login,'user_email'=>$login.'@'.DS_SAMPLE_DOMAIN,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'ds_member']);
        if(is_wp_error($uid))throw new RuntimeException($uid->get_error_message());
        $ids[$key]=$uid;
        do{ $pin=str_pad((string)random_int(1000,9899),4,'0',STR_PAD_LEFT); }while(in_array($pin,$pins,true) || in_array($pin,['1111','1234','2222','4321','9999'],true));
        $pins[$key]=$pin;
        update_user_meta($uid,'ds_pin',wp_hash_password($pin));
        if($shown)$creds.=str_pad(DS_ROLES[$role][0],9)."$login  /  $pass   (kiosk PIN $pin)\n";
    }
    $org=ds_create_org('Bramble & Bean Café',$ids['owner'],'cafe',['city'=>'Portland, OR','team_size'=>'6-15',
        'teams'=>['Front of house','Kitchen','Bakery'],'start_time'=>'07:00','end_time'=>'15:30','grace'=>10,'max_off'=>2,'work_days'=>['Mon','Tue','Wed','Thu','Fri','Sat']]);
    ds_set($org,'sample',1);
    foreach($people as $key=>[$login,$name,$role,$team])
        foreach(['ds_org'=>$org,'ds_role'=>$role,'ds_team'=>$team] as $k=>$v)update_user_meta($ids[$key],$k,$v);
    $creds.="\nKiosk (shared tablet): ".home_url('/kiosk/'.ds_meta($org,'kiosk').'/')."\n";
    $now=ds_now();
    $y=(int)$now->format('Y');
    ds_set($org,'plan','grove');ds_set($org,'cycle','year');ds_set($org,'status','active');
    ds_set($org,'period_end',$now->modify('+8 months')->format('Y-m-d'));
    ds_set($org,'invoices',[['date'=>$now->modify('-4 months')->format('Y-m-d'),'plan'=>'grove','cycle'=>'year','people'=>9,'amount'=>ds_charge('grove','year',9),'number'=>'DS-'.$org.'-1','status'=>'Paid (test mode)']]);
    // Café holidays on top of the federal ones.
    $h=ds_holidays($org);
    $h[]=['date'=>$y.'-12-24','name'=>'Christmas Eve (closed)'];
    ds_set($org,'holidays',$h);
    $types=ds_types($org);
    $types['parental']=['label'=>'Parental','color'=>'rose','days'=>20,'paid'=>true,'approval'=>true,'icon'=>'baby'];
    ds_set($org,'types',$types);
    // Hana has two extra vacation days this year for covering the holiday market.
    update_user_meta($ids['hana'],'ds_adjust',[$y=>['vacation'=>2]]);

    // Nth work day from today: 0 is today (or the next work day), negative is in the past.
    $wd=function($n)use($org,$now){
        $d=$now->setTime(0,0);
        $step=$n<0?'-1 day':'+1 day';
        $left=abs($n);
        while(!ds_is_workday($org,$d->format('Y-m-d')))$d=$d->modify('+1 day');
        while($left>0){ $d=$d->modify($step); if(ds_is_workday($org,$d->format('Y-m-d')))$left--; }
        return $d;
    };
    $events=[];
    $mk=function($who,$type,$start,$len,$state,$opts=[])use($org,$ids,$people,$wd,&$events,$now){
        $s=$start instanceof DateTimeImmutable?$start:$wd($start);
        $e=$s;
        for($i=1;$i<$len;){ $e=$e->modify('+1 day'); if(ds_is_workday($org,$e->format('Y-m-d')))$i++; }
        if($e->format('Y')!==$s->format('Y'))$e=new DateTimeImmutable($s->format('Y').'-12-31',wp_timezone());
        $half=$opts['half']??'';
        $days=ds_leave_days($org,$s->format('Y-m-d'),$e->format('Y-m-d'),$half);
        if($days<=0)return 0;
        $uid=$ids[$who];$name=$people[$who][1];$t=ds_type($org,$type);
        $created=($opts['created']??$s->modify('-12 days'));
        if(!isset($opts['created']))$created=$created->setTime(9+crc32($who.$type)%8,(crc32($name)%50)+5);
        if($created>$now)$created=$now->modify('-1 hour');
        $id=ds_insert('leave',$org,$name.', '.$t['label'].', '.$s->format('Y-m-d'),['type'=>$type,'start'=>$s->format('Y-m-d'),'end'=>$e->format('Y-m-d'),'half'=>$half,'days'=>$days,
            'note'=>$opts['note']??'','state'=>$state,'year'=>(int)$s->format('Y'),'sample'=>1],['post_author'=>$uid,'post_date'=>$created->format('Y-m-d H:i:s')]);
        $range=ds_range_label($s->format('Y-m-d'),$e->format('Y-m-d'),$half);
        $log=[[$created,$t['approval']?'Requested by '.$name:'Requested and approved automatically ('.$t['label'].' leave doesn\'t need approval)']];
        if(!$t['approval'])$events[]=[$created,'logged',"$name is off: ".ds_days_label($days).' of '.$t['label'].", $range",'approvers',['member'=>$uid,'leave'=>$id]];
        else $events[]=[$created,'requested',"$name asked for ".ds_days_label($days).' of '.$t['label'].": $range",'approvers',['member'=>$uid,'leave'=>$id]];
        if($t['approval'] && in_array($state,['approved','declined','cancelled'],true)){
            $byKey=$opts['by']??($people[$who][3]==='Kitchen'?'marcus':($people[$who][3]==='Front of house'?'manager':'admin'));
            if($byKey===$who)$byKey='admin';
            $at=$created->modify('+'.(3+crc32($name)%20).' hours');
            if($at>$now)$at=$now->modify('-20 minutes');
            $by=$people[$byKey][1];
            $ok=$state!=='declined';
            ds_set($id,'decided_by',$ids[$byKey]);ds_set($id,'decided_at',$at->format('Y-m-d H:i:s'));
            if(!empty($opts['reason']))ds_set($id,'reason',$opts['reason']);
            $log[]=[$at,($ok?'Approved':'Declined').' by '.$by.(!empty($opts['reason'])?': '.$opts['reason']:'')];
            $events[]=[$at,$ok?'approved':'declined',"$by ".($ok?'approved':'declined').' your '.$t['label']." request for $range".(!empty($opts['reason'])?'. "'.$opts['reason'].'"':''),(string)$uid,['leave'=>$id]];
            if($state==='cancelled'){
                $c=$at->modify('+2 days');
                if($c>$now)$c=$now->modify('-10 minutes');
                $log[]=[$c,'Cancelled by '.$name];
                $events[]=[$c,'cancelled',"$name cancelled approved ".$t['label']." for $range",'approvers',['member'=>$uid,'leave'=>$id]];
            }
        }elseif(!$t['approval']){
            ds_set($id,'decided_at',$created->format('Y-m-d H:i:s'));
        }
        foreach($log as [$t2,$text])add_post_meta($id,'_ds_event',['t'=>$t2->format('Y-m-d H:i:s'),'text'=>$text,'uid'=>0]);
        return $id;
    };
    // Last year, so carry-over has something to work with.
    $ly=$y-1;
    $mk('owner','vacation',new DateTimeImmutable("$ly-07-14",wp_timezone()),10,'approved',['by'=>'admin','created'=>new DateTimeImmutable("$ly-06-02",wp_timezone())]);
    $mk('member','vacation',new DateTimeImmutable("$ly-08-04",wp_timezone()),12,'approved',['created'=>new DateTimeImmutable("$ly-06-20",wp_timezone())]);
    $mk('manager','vacation',new DateTimeImmutable("$ly-09-08",wp_timezone()),15,'approved',['by'=>'owner','created'=>new DateTimeImmutable("$ly-07-11",wp_timezone())]);
    // This year: one or more requests in every state.
    $mk('marcus','vacation',-34,5,'approved',['by'=>'owner','note'=>'Fishing trip, kitchen prep list is on the board']);
    $mk('diego','unpaid',-26,2,'approved',['note'=>'Citizenship ceremony and travel']);
    $mk('priya','personal',-21,1,'cancelled',['note'=>'Dentist']);
    $mk('member','sick',-16,2,'approved');
    $mk('admin','personal',-8,1,'approved',['half'=>'pm','by'=>'owner','note'=>'School recital']);
    $mk('lena','vacation',-2,5,'approved',['note'=>'Sister\'s wedding in Boise','created'=>$now->modify('-30 days')]);
    $mk('diego','sick',0,1,'approved',['created'=>$now->setTime(6,12)]);
    $mk('hana','personal',3,1,'pending',['note'=>'Moving apartments','created'=>$now->modify('-1 day')]);
    $mk('member','vacation',5,3,'pending',['note'=>'Visiting family for the holidays','created'=>$now->modify('-2 days')]);
    $mk('hana','vacation',8,2,'declined',['reason'=>'Two people are already off that week. Could you take the week after?','note'=>'Concert in Seattle','created'=>$now->modify('-5 days')]);
    $mk('priya','vacation',12,4,'pending',['note'=>'Trip to see my grandmother','created'=>$now->modify('-3 hours')]);
    $mk('manager','vacation',20,4,'approved',['by'=>'owner','created'=>$now->modify('-9 days')]);
    $mk('owner','vacation',24,5,'approved',['by'=>'admin','note'=>'Annual close-down week for me; Kenji has the keys','created'=>$now->modify('-20 days')]);

    // Timesheets for the last ten work days and today.
    $start=ds_minutes(ds_oset($org,'start_time','07:00'));
    $endm=ds_minutes(ds_oset($org,'end_time','15:30'));
    $late_people=['member'=>[-7,-2],'priya'=>[-4],'hana'=>[0]];
    for($n=-10;$n<=0;$n++){
        $d=$wd($n);$ymd=$d->format('Y-m-d');
        if($d>$now)continue;
        $off=[];
        foreach(ds_off_between($org,$ymd,$ymd) as $l)if(ds_meta($l,'half')==='')$off[]=(int)$l->post_author;
        foreach($ids as $key=>$uid){
            if(in_array($uid,$off,true))continue;
            $seed=crc32($key.$ymd);
            $in=$start-12+$seed%17;
            if(in_array($n,$late_people[$key]??[],true))$in=$start+14+$seed%16;
            if($key==='admin')$in=$start-60+$seed%10; // the baker starts early
            $out=$endm-5+($seed>>4)%25;
            if($key==='admin')$out=$endm-55+($seed>>4)%15;
            $hm=fn($m)=>sprintf('%02d:%02d',intdiv($m,60),$m%60);
            if($n===0){
                $nowm=(int)$now->format('G')*60+(int)$now->format('i');
                if($in>$nowm)continue;
                $outv=$nowm>=$out+20?$hm($out):'';
            }else $outv=$hm($out);
            $auto=($key==='diego' && $n===-3);
            if($auto)$outv=ds_oset($org,'end_time','15:30');
            $late=ds_is_late($org,$ymd,$hm($in));
            $id=ds_insert('day',$org,$people[$key][1].', '.$ymd,['date'=>$ymd,'in'=>$hm($in),'out'=>$outv,'break'=>30,'late'=>$late?1:0,'source'=>$seed%3===0?'kiosk':'web','auto_out'=>$auto?1:0,'sample'=>1],['post_author'=>$uid]);
            $at=$d->setTime(intdiv($in,60),$in%60);
            if($late)$events[]=[$at,'late',$people[$key][1].' clocked in '.($in-$start).' minutes late at '.ds_time_label($hm($in)),'approvers',['member'=>$uid,'link'=>'attendance']];
            if($auto){
                $events[]=[$d->setTime(23,59),'missed',$people[$key][1].' didn\'t clock out on '.$d->format('D, M j').'. The shift was closed at '.ds_time_label($outv).'.','approvers',['member'=>$uid,'link'=>'attendance']];
                $events[]=[$d->setTime(23,59),'missed','You didn\'t clock out on '.$d->format('D, M j').'. Daysprig closed the shift at '.ds_time_label($outv).'; ask an admin to fix it if that\'s wrong.',(string)$uid,['link'=>'attendance']];
            }
        }
    }
    $events[]=[$now->modify('-41 days'),'team','Hana Kim joined the workspace as Member','admins',[]];
    $events[]=[$now->modify('-4 months'),'billing','Plan changed to Grove, billed yearly by Rosa Delgado','billing',[]];
    usort($events,fn($a,$b)=>$a[0]<=>$b[0]);
    foreach($events as [$t,$kind,$text,$aud,$extra]){
        if($t>$now)$t=$now->modify('-5 minutes');
        $aid=ds_alert($org,$kind,$text,$aud,$extra);
        wp_update_post(['ID'=>$aid,'post_date'=>$t->format('Y-m-d H:i:s'),'post_date_gmt'=>get_gmt_from_date($t->format('Y-m-d H:i:s'))]);
    }
    // Everyone has seen everything except the newest few alerts.
    foreach($ids as $uid){
        $mine=ds_alerts($org,$uid,6);
        if(count($mine)>3)update_user_meta($uid,'ds_seen_alert',$mine[3]->ID);
    }
    $GLOBALS['ds_demo_creds']=$creds;
    if($credfile)file_put_contents($credfile,"\n".$creds,FILE_APPEND);
    return $org;
}

function ds_demo_org(){
    $o=get_posts(['post_type'=>'ds_org','post_status'=>'private','meta_key'=>'_ds_sample','meta_value'=>1,'numberposts'=>1,'fields'=>'ids']);
    return $o?(int)$o[0]:0;
}

// Deletes the sample workspace, its requests, timesheets, alerts and the nine sample users.
function ds_demo_remove(){
    $org=ds_demo_org();
    if(!$org)return false;
    require_once ABSPATH.'wp-admin/includes/user.php';
    $users=array_filter(ds_members($org),fn($u)=>str_ends_with($u->user_email,'@'.DS_SAMPLE_DOMAIN));
    wp_delete_post($org,true);
    foreach($users as $u)wp_delete_user($u->ID);
    return true;
}
