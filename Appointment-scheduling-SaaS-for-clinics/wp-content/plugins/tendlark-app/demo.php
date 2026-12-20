<?php
/* Fictional sample clinic for demos. Everything is flagged as a sample, kept out of structured data and sitemaps, and patients flagged as samples never get email. */
defined('ABSPATH') || exit;

function tl_demo_load(){
    if(tl_has_samples())return 'Sample data is already loaded.';
    mt_srand(4127);
    $ids=['ws'=>[],'users'=>[],'reviews'=>[]];
    $tz='America/New_York';
    $owner_pass=wp_generate_password(16,false);
    $team=[
        ['Maya Okafor','maya','owner',1,'Clinical director and physiotherapist',[1=>[480,960],2=>[480,960],3=>[480,960],4=>[480,960]]],
        ['Grace Ellery','grace','admin',0,'Practice manager',null],
        ['Leo Martins','leo','frontdesk',0,'Front desk',null],
        ['Sam Whitlock','sam','practitioner',1,'Physiotherapist',[2=>[600,1140],3=>[600,1140],4=>[600,1140],5=>[540,1020],6=>[540,780]]],
        ['Aiko Tanaka','aiko','practitioner',1,'Sports massage therapist',[1=>[720,1140],3=>[720,1140],5=>[540,1020],6=>[540,780]]],
    ];
    $creds=[];
    $users=[];
    foreach($team as $i=>[$name,$key,$role,$bookable,$title,$hours]){
        $pass=wp_generate_password(16,false);
        $email=$key.'@harbourside-physio.example';
        $uid=wp_insert_user(['user_login'=>'sample_'.$key,'user_email'=>$email,'user_pass'=>$pass,'display_name'=>$name,'first_name'=>strtok($name,' '),'role'=>'tl_member']);
        if(is_wp_error($uid))return 'Couldn\'t create sample users: '.$uid->get_error_message();
        update_user_meta($uid,'tl_sample',1);
        $users[$key]=$uid;
        $ids['users'][]=$uid;
        $creds[]=str_pad(TL_ROLES[$role],13).$email.'  '.$pass;
    }
    $ws=wp_insert_post(['post_type'=>'tl_workspace','post_status'=>'publish','post_title'=>'Harbourside Physio & Rehab','post_name'=>'harbourside-physio','post_author'=>$users['maya']]);
    $ids['ws'][]=$ws;
    foreach(['tz'=>$tz,'specialty'=>'physiotherapy','plan'=>'clinic','cycle'=>'month','status'=>'trialing','trial_end'=>time()+9*DAY_IN_SECONDS,
        'hours'=>[0=>null,1=>[480,1140],2=>[480,1140],3=>[480,1140],4=>[480,1140],5=>[480,1080],6=>[540,780]],
        'lead'=>120,'horizon'=>30,'buffer'=>0,'cutoff'=>24,'approval'=>'0','booking_on'=>'1','sample'=>1,
        'phone'=>'(207) 555-0142','address'=>'18 Wharf Lane, Harbour District'] as $k=>$v)tl_set($ws,$k,$v);
    foreach($team as $i=>[$name,$key,$role,$bookable,$title,$hours]){
        $uid=$users[$key];
        update_user_meta($uid,'tl_ws',$ws);update_user_meta($uid,'tl_role',$role);update_user_meta($uid,'tl_bookable',$bookable);
        update_user_meta($uid,'tl_title',$title);update_user_meta($uid,'tl_color',TL_COLORS[$i]);
        if($hours){$h=array_fill(0,7,null);foreach($hours as $d=>$v)$h[$d]=$v;update_user_meta($uid,'tl_hours',$h);}
    }
    $svc=[];
    foreach([
        ['Initial assessment',60,95,TL_COLORS[0],[],'A full assessment of your injury or pain, a diagnosis and a plan.'],
        ['Follow-up treatment',30,65,TL_COLORS[1],['maya','sam'],'Hands-on treatment and exercise progressions.'],
        ['Sports massage',45,70,TL_COLORS[2],['aiko'],'Deep tissue work for training load and recovery.'],
        ['Clinical Pilates (1:1)',45,60,TL_COLORS[3],['sam'],'Guided rehab Pilates on the reformer.'],
        ['Video check-in',15,40,TL_COLORS[4],['maya','sam'],'A short video call to review your exercises.'],
    ] as $i=>[$t,$d,$p,$c,$who,$desc]){
        $id=wp_insert_post(['post_type'=>'tl_service','post_status'=>'publish','post_parent'=>$ws,'post_title'=>$t,'post_content'=>$desc,'menu_order'=>$i]);
        tl_set($id,'duration',$d);tl_set($id,'price',$p);tl_set($id,'color',$c);tl_set($id,'online','1');tl_set($id,'sample',1);
        tl_set($id,'staff',array_map(fn($k)=>$users[$k],$who));
        $svc[]=$id;
    }
    $wsp=get_post($ws);
    $patients=[];
    foreach(['Ava Thompson','Noah Bennett','Isla Moreno','Ethan Clarke','Zara Ahmed','Lucas Ferreira','Mia Kowalski','Oliver Grant','Chloe Nguyen','Arjun Mehta','Ruby Sinclair','Mateo Rossi',
        'Hana Sato','Felix Lindqvist','Amara Osei','Theo Walsh','Layla Haddad','Jonah Price','Sofia Castillo','Ben Adeyemi','Nora Fitzgerald','Kai Robinson','Elena Petrova','Dev Kapoor'] as $n){
        $email=strtolower(str_replace(' ','.',$n)).'@patient.example';
        $phone='(207) 555-01'.str_pad((string)mt_rand(0,99),2,'0',STR_PAD_LEFT);
        $patients[]=tl_create_patient($wsp,$n,$email,$phone,true);
    }
    // Fill each practitioner's days with appointments: three weeks back, ten days ahead.
    $now=time();
    $today=wp_date('Y-m-d',$now,new DateTimeZone($tz));
    $bookable=['maya','sam','aiko'];
    $made=0;
    for($off=-21;$off<=10;$off++){
        $ymd=tl_shift_date($today,$off);
        foreach($bookable as $key){
            $uid=$users[$key];
            $mine=array_values(array_filter($svc,function($s)use($uid){$st=(array)tl_meta($s,'staff',[]);return !$st||in_array($uid,array_map('intval',$st),true);}));
            $day=tl_day_start($ymd,$wsp);
            $wd=(int)wp_date('w',$day+43200,new DateTimeZone($tz));
            $hours=tl_staff_hours($uid,$wsp)[$wd]??null;
            if(!$hours)continue;
            $fill=$off<0?.72:($off<4?.62:.38);
            $t=(new DateTimeImmutable($ymd.' 00:00',new DateTimeZone($tz)))->modify('+'.$hours[0].' minutes')->getTimestamp();
            $close=(new DateTimeImmutable($ymd.' 00:00',new DateTimeZone($tz)))->modify('+'.$hours[1].' minutes')->getTimestamp();
            while($t<$close){
                $s=$mine[mt_rand(0,count($mine)-1)];
                $dur=(int)tl_meta($s,'duration')*60;
                if($t+$dur>$close)break;
                if(mt_rand(1,100)/100>$fill){$t+=($dur>=3600?1800:$dur);continue;}
                $end=$t+$dur;
                if($end<=$now){$r=mt_rand(1,100);$status=$r<=82?'completed':($r<=90?'no_show':'cancelled');}
                elseif($t<=$now){$status='checked_in';}
                else{$r=mt_rand(1,100);$status=$r<=8?'requested':($r<=14?'cancelled':'confirmed');}
                $pid=$patients[mt_rand(0,count($patients)-1)];
                $id=wp_insert_post(['post_type'=>'tl_appt','post_status'=>'publish','post_parent'=>$ws,'post_title'=>get_the_title($s).' with '.get_the_title($pid),'post_author'=>$users['leo'],
                    'post_date'=>wp_date('Y-m-d H:i:s',$t-mt_rand(2,9)*DAY_IN_SECONDS)]);
                foreach(['start'=>$t,'end'=>$end,'staff'=>$uid,'service'=>$s,'patient'=>$pid,'status'=>$status,'source'=>$status==='requested'||mt_rand(1,100)<=46?'online':'staff',
                    'price'=>(float)tl_meta($s,'price'),'token'=>wp_generate_password(32,false),'sample'=>1,'reminded'=>$t<$now+DAY_IN_SECONDS?$now:''] as $k=>$v)if($v!=='')tl_set($id,$k,$v);
                if($status!=='cancelled')tl_lock($id,$uid,$t,$end);
                $made++;
                $t=$end;
            }
        }
    }
    // A few alerts so the bell has something in it.
    $next=tl_appts($wsp,['from'=>$now,'to'=>$now+3*DAY_IN_SECONDS,'status'=>['confirmed','requested'],'limit'=>4]);
    global $wpdb;
    $alert=function($uids,$kind,$msg,$url,$ago)use($wpdb,$ws){foreach($uids as $u)$wpdb->insert(tl_tables()['alerts'],['ws'=>$ws,'user_id'=>$u,'kind'=>$kind,'msg'=>$msg,'url'=>$url,'created'=>time()-$ago,'seen'=>0]);};
    $desk=[$users['maya'],$users['grace'],$users['leo']];
    foreach($next as $i=>$a){
        $v=tl_appt_view($a);
        $alert(array_unique(array_merge($desk,[$v['staff']])),$v['status']==='requested'?'booked':'booked',($v['status']==='requested'?'Online request: ':'Online booking: ').get_the_title($v['patient']).', '.get_the_title($v['service']).', '.tl_fmt($v['start'],$wsp),tl_app_url('calendar',['date'=>tl_fmt($v['start'],$wsp,'Y-m-d'),'open'=>$a->ID]),($i+1)*2900);
    }
    $alert($desk,'no_show','No-show yesterday: Oliver Grant, Follow-up treatment',tl_app_url('appointments',['status'=>'no_show']),26*3600);
    $alert([$users['maya'],$users['grace']],'billing','Your trial of the Clinic plan ends in 9 days.',tl_app_url('billing'),5*3600);
    // Sample reviews of Tendlark itself, from fictional clinics.
    foreach([
        [5,'Dana Whitfield','Owner','Northgate Family Dental','dental','We stopped playing phone tag. Patients book the check-up slot they want at 11pm, and the front desk starts the day with a full, confirmed calendar.'],
        [5,'Marcus Lee','Practice manager','Ridgeline Chiropractic','chiropractic','Roles were the selling point. Our associates see their own day, the desk sees everything, and only I can touch billing. Setup took an afternoon.'],
        [4,'Ines Carvalho','Counsellor','Quiet Harbour Counselling','counselling','Simple and calm, which is what my clients need. I would love SMS reminders, but email reminders already cut my missed sessions.'],
        [5,'Tom Brennan','Physiotherapist','Brennan Sports Physio','physiotherapy','Dragging an appointment to another physio when someone calls in sick is the feature I didn\'t know I needed. The patient gets the update automatically.'],
        [4,'Priya Raman','Front desk lead','Elm Street Family Practice','family-practice','The alerts tell me about online bookings and cancellations as they happen, so the waiting list actually gets used.'],
        [5,'Hollis Grant','Owner','Grant Physio & Pilates','physiotherapy','Moving off a spreadsheet was painless. We started on Starter and went to Clinic when we hired, with nothing to migrate.'],
    ] as $i=>[$stars,$who,$role,$clinic,$spec,$quote]){
        $id=wp_insert_post(['post_type'=>'tl_review','post_status'=>'publish','post_title'=>$who,'post_content'=>$quote,'post_date'=>wp_date('Y-m-d H:i:s',time()-($i*9+3)*DAY_IN_SECONDS)]);
        foreach(['stars'=>$stars,'role'=>$role,'clinic'=>$clinic,'specialty'=>$spec,'sample'=>1] as $k=>$v)tl_set($id,$k,$v);
        $ids['reviews'][]=$id;
    }
    update_option('tl_sample_ids',$ids,false);
    $file=getenv('USERPROFILE')?rtrim(getenv('USERPROFILE'),'\\/').'/tendlark-local-admin.txt':'';
    if($file&&is_writable(dirname($file))){
        $old=is_file($file)?preg_replace('/\n?--- Sample clinic logins[\s\S]*$/','',file_get_contents($file)):'';
        file_put_contents($file,rtrim($old)."\n\n--- Sample clinic logins (Harbourside Physio & Rehab), log in at /login/ ---\n".implode("\n",$creds)."\n");
    }
    return 'Sample data loaded: '.$made.' appointments.'.($file?' Sample logins were written to '.$file.'.':'');
}
function tl_demo_remove(){
    $ids=get_option('tl_sample_ids');
    if(!$ids)return;
    require_once ABSPATH.'wp-admin/includes/user.php';
    foreach($ids['ws']??[] as $id)wp_delete_post($id,true);
    foreach($ids['reviews']??[] as $id)wp_delete_post($id,true);
    foreach($ids['users']??[] as $id)wp_delete_user($id);
    delete_option('tl_sample_ids');
}
